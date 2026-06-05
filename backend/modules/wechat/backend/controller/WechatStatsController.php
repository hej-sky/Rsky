<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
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
            $result = $wechatApi->getUserSummary($beginDate, $endDate);

            if ($result['errcode'] !== 0) {
                return $this->error('获取用户增长概况失败: ' . $result['errmsg']);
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
            $result = $wechatApi->getUserCumulate($beginDate, $endDate);

            if ($result['errcode'] !== 0) {
                return $this->error('获取用户累积数据失败: ' . $result['errmsg']);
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
     * 调用 WechatApi::getArticleSummary()，内部已迁移到 /cgi-bin/freepublish/getarticle 新接口。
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
            $result = $wechatApi->getArticleSummary($beginDate, $endDate);

            if ($result['errcode'] !== 0) {
                return $this->error('获取图文群发统计失败: ' . $result['errmsg']);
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
            $result = $wechatApi->request('/datacube/getarticletotal', 'POST', [
                'begin_date' => $beginDate,
                'end_date' => $endDate,
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('获取图文总统计失败: ' . $result['errmsg']);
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
            $result = $wechatApi->getUpstreamMsgSummary($beginDate, $endDate);

            if ($result['errcode'] !== 0) {
                return $this->error('获取消息发送概况失败: ' . $result['errmsg']);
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
            $result = $wechatApi->request('/datacube/getupstreammsgdist', 'POST', [
                'begin_date' => $beginDate,
                'end_date' => $endDate,
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('获取消息发送分布失败: ' . $result['errmsg']);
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
            $result = $wechatApi->getMessageSummary($beginDate, $endDate);

            if ($result['errcode'] !== 0) {
                return $this->error('获取消息分时汇总失败: ' . $result['errmsg']);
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
            $result = $wechatApi->request('/datacube/getinterfacesummary', 'POST', [
                'begin_date' => $beginDate,
                'end_date' => $endDate,
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('获取接口分析数据失败: ' . $result['errmsg']);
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
     * 调用 WechatApi::getShareSummary()，内部已迁移到 /cgi-bin/freepublish/getarticle 新接口。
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
            $result = $wechatApi->getShareSummary($beginDate, $endDate);

            if ($result['errcode'] !== 0) {
                return $this->error('获取分享转发数据失败: ' . $result['errmsg']);
            }

            return $this->success([
                'list' => $result['data']['list'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::error('获取分享转发数据异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }
}
