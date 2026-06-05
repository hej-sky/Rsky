<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Cache;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信数据统计控制器
 *
 * 提供微信公众号数据Cube统计API的封装，包括用户增长、图文统计、
 * 消息统计、接口分析、分享转发等数据统计功能。
 */
class WechatStatsController extends \app\BaseController
{
    /**
     * 将微信 API 错误信息转换为更友好的中文提示
     *
     * 微信服务端错误通常带 rid/hint 等调试信息，对终端用户不友好。
     * 这里把常见的错误（如每日配额超限、AccessToken 失效）翻译成中文。
     */
    private function friendlyError(string $errmsg, string $default = '微信接口调用失败'): string
    {
        $msg = trim($errmsg);
        // 移除 rid/hint 等调试后缀，避免直接暴露给最终用户
        $msg = preg_replace('/\s*rid:\s*[a-z0-9-]+/i', '', $msg);
        $msg = preg_replace('/\s*hint:\s*\[[^\]]*\]/i', '', $msg);
        $msg = trim($msg);

        if (preg_match('/quota|daily.*limit|reach.*max/i', $msg)) {
            return '今日微信接口调用次数已达上限，请明天再试或联系公众号管理员调整配额';
        }
        if (stripos($msg, 'invalid credential') !== false || stripos($msg, 'access_token') !== false) {
            return '微信 AccessToken 已失效，请重新授权公众号';
        }
        if (stripos($msg, 'api is offline') !== false) {
            return '该微信接口已下线，请使用新接口（请联系开发人员更新）';
        }
        if (stripos($msg, 'article id') !== false) {
            return '微信返回的文章数据无效（可能尚未发布或已删除）';
        }

        // 未识别的错误：返回基础提示 + 清理后的原文（不含 rid/hint）
        return $default . ($msg ? '：' . $msg : '');
    }

    /**
     * 带缓存的统计接口调用
     *
     * 微信数据统计接口的每日 API 配额有限（同一公众号每天只能调用有限次数），
     * 测试号配额尤其紧张（约为正式号的 1/10）。
     * 此方法给所有统计接口加一层 Redis 缓存：
     * - 成功结果缓存 30 分钟（统计类数据准实时性要求不高，30 分钟内的重复请求可走缓存）
     * - 配额超限（quota limit）错误缓存 5 分钟（避免短时间重复请求加重微信负担）
     * - 其他错误不缓存（便于问题排查）
     *
     * @param string $cacheKey 缓存键
     * @param callable $callback 实际调用微信 API 的回调函数，返回微信原始响应数组
     * @return array 微信原始响应数组（带 errcode/errmsg/data 字段）
     */
    private function cachedStatsCall(string $cacheKey, callable $callback): array
    {
        // 尝试读取缓存
        $cached = Cache::get($cacheKey);
        if ($cached !== null && is_array($cached)) {
            // 命中缓存：标记 _from_cache=true，方便上层排查
            $cached['_from_cache'] = true;
            return $cached;
        }

        // 未命中：实际调用微信 API
        $result = $callback();

        if (!is_array($result)) {
            return is_array($result) ? $result : ['errcode' => -1, 'errmsg' => '微信接口返回数据格式异常', 'data' => null];
        }

        $errcode = $result['errcode'] ?? -1;
        if ($errcode === 0) {
            // 成功：缓存 30 分钟
            Cache::set($cacheKey, $result, 1800);
        } elseif (preg_match('/quota|daily.*limit|reach.*max/i', $result['errmsg'] ?? '')) {
            // 配额超限：缓存 5 分钟，避免雪崩式请求
            Cache::set($cacheKey, $result, 300);
        }
        // 其他错误：不缓存

        return $result;
    }

    /**
     * 生成缓存键
     */
    private function statsCacheKey(string $method, string $beginDate, string $endDate): string
    {
        return 'wechat_stats:' . $method . ':' . $beginDate . ':' . $endDate;
    }

    /**
     * 用户增长概况
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 返回每日新增/取消关注用户数。
     */
    public function getUserSummary()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('userSummary', $beginDate, $endDate),
                fn() => $wechatApi->getUserSummary($beginDate, $endDate)
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取用户增长概况失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取用户增长概况异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 用户累积数据
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 返回累积用户数。
     */
    public function getUserCumulate()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('userCumulate', $beginDate, $endDate),
                fn() => $wechatApi->getUserCumulate($beginDate, $endDate)
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取用户累积数据失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取用户累积数据异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 图文群发统计
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 调用 WechatApi::getArticleSummary()，内部已迁移到 /cgi-bin/freepublish/batchget 新接口。
     * 返回已发布文章列表（含每篇文章的阅读/分享/收藏等数据）。
     */
    public function getArticleSummary()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('articleSummary', $beginDate, $endDate),
                fn() => $wechatApi->getArticleSummary($beginDate, $endDate)
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取图文群发统计失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取图文群发统计异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 图文总统计（7日数据）
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 调用API /datacube/getarticletotal
     * 返回图文统计汇总。
     */
    public function getArticleTotal()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();

            // WechatApi中未直接封装此方法，使用request直接调用
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('articleTotal', $beginDate, $endDate),
                fn() => $wechatApi->request('/datacube/getarticletotal', 'POST', [
                    'begin_date' => $beginDate,
                    'end_date' => $endDate,
                ])
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取图文总统计失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取图文总统计异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 消息发送概况
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 调用 WechatApi::getUpstreamMsgSummary($beginDate, $endDate)
     * 返回每日消息发送数。
     */
    public function getUpstreamMsg()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('upstreamMsg', $beginDate, $endDate),
                fn() => $wechatApi->getUpstreamMsgSummary($beginDate, $endDate)
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取消息发送概况失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取消息发送概况异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 消息发送分布
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 返回消息按小时分布。
     */
    public function getUpstreamMsgDist()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();

            // WechatApi中未直接封装此方法，使用request直接调用
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('upstreamMsgDist', $beginDate, $endDate),
                fn() => $wechatApi->request('/datacube/getupstreammsgdist', 'POST', [
                    'begin_date' => $beginDate,
                    'end_date' => $endDate,
                ])
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取消息发送分布失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取消息发送分布异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 消息分时汇总
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 返回按小时统计消息数。
     */
    public function getUpstreamMsgHour()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();

            // WechatApi中getMessageSummary实际调用的是getupstreammsghour
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('upstreamMsgHour', $beginDate, $endDate),
                fn() => $wechatApi->getMessageSummary($beginDate, $endDate)
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取消息分时汇总失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取消息分时汇总异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 接口分析数据
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 调用API /datacube/getinterfacesummary
     * 返回接口调用频次。
     */
    public function getInterfaceSummary()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();

            // WechatApi中未直接封装此方法，使用request直接调用
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('interfaceSummary', $beginDate, $endDate),
                fn() => $wechatApi->request('/datacube/getinterfacesummary', 'POST', [
                    'begin_date' => $beginDate,
                    'end_date' => $endDate,
                ])
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取接口分析数据失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取接口分析数据异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 分享转发数据
     *
     * 接收参数: begin_date(YYYY-MM-DD), end_date(YYYY-MM-DD)
     * 调用 WechatApi::getShareSummary()，内部已迁移到 /cgi-bin/freepublish/batchget 新接口。
     * 返回分享次数和人数（来自每条已发布文章记录的 share_count/share_user_count）。
     */
    public function getShareSummary()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');

            if (empty($beginDate) || empty($endDate)) {
                return $this->error('begin_date和end_date参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $this->cachedStatsCall(
                $this->statsCacheKey('shareSummary', $beginDate, $endDate),
                fn() => $wechatApi->getShareSummary($beginDate, $endDate)
            );

            if ($result['errcode'] !== 0) {
                return $this->error($this->friendlyError($result['errmsg'] ?? '', '获取分享转发数据失败'));
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取分享转发数据异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 清除统计接口缓存
     *
     * 不传参：清除所有微信统计数据缓存
     * 传 begin_date + end_date：仅清除该日期范围的缓存
     */
    public function clearCache()
    {
        try {
            $beginDate = request()->param('begin_date', '');
            $endDate = request()->param('end_date', '');
            $method = request()->param('method', '');

            // 所有支持的统计方法
            $methods = ['userSummary', 'userCumulate', 'articleSummary', 'articleTotal',
                'upstreamMsg', 'upstreamMsgDist', 'upstreamMsgHour',
                'interfaceSummary', 'shareSummary'];

            $cleared = 0;

            if (!empty($beginDate) && !empty($endDate) && in_array($method, $methods, true)) {
                // 单个方法+日期范围
                Cache::delete($this->statsCacheKey($method, $beginDate, $endDate));
                $cleared = 1;
            } else {
                // 清除全部
                foreach ($methods as $m) {
                    $pattern = 'wechat_stats:' . $m . ':*';
                    // Redis 模式匹配删除
                    try {
                        $deleted = Cache::delete($pattern);
                        if (is_int($deleted)) {
                            $cleared += $deleted;
                        } else {
                            $cleared++;
                        }
                    } catch (\Throwable $e) {
                        // 单个删除失败不影响整体
                        Log::warning('清除缓存失败: ' . $pattern . ', ' . $e->getMessage());
                    }
                }
            }

            return $this->success(['cleared' => $cleared], '缓存已清除');
        } catch (\Exception $e) {
            Log::error('清除统计缓存异常: ' . $e->getMessage());
            return $this->error('清除缓存失败: ' . $e->getMessage());
        }
    }
}
