<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信发布管理控制器
 *
 * 提供草稿发布、发布状态查询、发布记录列表、已发布文章删除等功能。
 * 所有发布操作均记录到本地 wechat_publish 表。
 */
class WechatPublishController extends \app\BaseController
{
    /**
     * 获取发布记录列表
     *
     * 接收参数: offset(偏移量), count(数量)
     * 同时从微信API和本地表查询数据并合并返回。
     */
    public function list()
    {
        try {
            $offset = (int) request()->param('offset', 0);
            $count = (int) request()->param('count', 20);
            if ($count > 100) {
                $count = 100;
            }

            // 从微信API获取已发布列表
            $wechatApi = WechatApi::getInstance();
            $wechatResult = $wechatApi->getPublishedList($offset, $count);

            // 从本地表获取发布记录列表
            $localList = Db::name('wechat_publish')
                ->order('id', 'desc')
                ->limit($count)
                ->select()
                ->toArray();

            $apiItems = [];
            if (($wechatResult['errcode'] ?? 0) === 0 && isset($wechatResult['data']['item'])) {
                $apiItems = $wechatResult['data']['item'];
            }

            return $this->success([
                'wechat_total' => $wechatResult['data']['total_count'] ?? 0,
                'wechat_list' => $apiItems,
                'local_total' => count($localList),
                'local_list' => $localList,
            ]);
        } catch (\Exception $e) {
            Log::error('获取发布记录列表异常: ' . $e->getMessage());
            return $this->error('获取发布记录列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 发布草稿
     *
     * 接收参数: draft_id(本地草稿ID) 或 media_id(微信草稿ID)
     * 如果是 draft_id，先查询本地草稿获取 media_id。
     * 调用微信API发布草稿后，保存发布记录到本地。
     */
    public function publish()
    {
        try {
            $draftId = (int) request()->param('draft_id', 0);
            $mediaId = request()->param('media_id', '');

            // 如果提供的是 draft_id，先查询本地草稿获取 media_id
            if (empty($mediaId) && $draftId > 0) {
                $draft = Db::name('wechat_draft')->find($draftId);
                if (!$draft || empty($draft['media_id'])) {
                    return $this->error('草稿不存在或无media_id');
                }
                $mediaId = $draft['media_id'];
            }

            if (empty($mediaId)) {
                return $this->error('请提供draft_id或media_id参数');
            }

            // 调用微信API发布草稿
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->publishAll($mediaId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('发布失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $publishId = $result['data']['publish_id'] ?? '';
            $articleId = $result['data']['article_id'] ?? '';

            // 保存发布记录到本地
            $publishData = [
                'draft_id' => $draftId,
                'article_id' => $articleId,
                'media_id' => $mediaId,
                'title' => '',
                'status' => 0, // 0-待发布/发布中
                'publish_time' => date('Y-m-d H:i:s'),
                'create_time' => date('Y-m-d H:i:s'),
            ];

            // 如果有draft_id，获取草稿标题
            if ($draftId > 0) {
                $draft = Db::name('wechat_draft')->find($draftId);
                if ($draft) {
                    $publishData['title'] = $draft['title'] ?? '';
                }
            }

            $localId = Db::name('wechat_publish')->insertGetId($publishData);

            return $this->success([
                'publish_id' => $publishId,
                'article_id' => $articleId,
                'local_id' => $localId,
            ], '发布请求已提交');
        } catch (\Exception $e) {
            Log::error('发布草稿异常: ' . $e->getMessage());
            return $this->error('发布草稿失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取发布状态
     *
     * 接收参数: publish_id(微信发布的publish_id)
     * 调用微信API查询发布状态后，更新本地记录状态并返回。
     * 返回状态: 0-成功, 1-发布中, 2-失败, 3-已删除, 4-已删除(原稿), 5-审核失败, 6-待审核
     */
    public function getStatus()
    {
        try {
            $publishId = request()->param('publish_id', '');
            if (empty($publishId)) {
                return $this->error('publish_id不能为空');
            }

            // 调用微信API获取发布状态
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getPublishStatus($publishId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('查询发布状态失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $publishData = $result['data'] ?? [];
            $publishStatus = $publishData['publish_status'] ?? -1;
            $statusText = $this->getPublishStatusText($publishStatus);

            // 映射为本地状态
            $localStatus = $this->mapPublishStatusToLocal($publishStatus);

            // 更新本地记录状态
            if ($localStatus !== null) {
                Db::name('wechat_publish')
                    ->where(function ($query) use ($publishId) {
                        $query->where('id', $publishId)
                            ->whereOr('article_id', $publishId);
                    })
                    ->update([
                        'status' => $localStatus,
                        'update_time' => date('Y-m-d H:i:s'),
                    ]);
            }

            return $this->success([
                'publish_id' => $publishId,
                'publish_status' => $publishStatus,
                'publish_status_text' => $statusText,
                'article_id' => $publishData['article_id'] ?? '',
                'local_status' => $localStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('获取发布状态异常: ' . $e->getMessage());
            return $this->error('获取发布状态失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除已发布文章
     *
     * 接收参数: article_id(微信已发布文章ID)
     * 调用微信API删除已发布文章后，更新本地记录状态。
     */
    public function delete()
    {
        try {
            $articleId = request()->param('article_id', '');
            if (empty($articleId)) {
                return $this->error('article_id不能为空');
            }

            // 调用微信API删除已发布文章
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->deletePublished($articleId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('删除已发布文章失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 更新本地记录状态
            Db::name('wechat_publish')
                ->where('article_id', $articleId)
                ->update([
                    'status' => 2, // 2-已删除/发布失败
                    'update_time' => date('Y-m-d H:i:s'),
                ]);

            return $this->success(null, '已发布文章删除成功');
        } catch (\Exception $e) {
            Log::error('删除已发布文章异常: ' . $e->getMessage());
            return $this->error('删除已发布文章失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取发布状态友好文本
     *
     * @param int $status 微信API返回的发布状态码
     * @return string 友好文本
     */
    protected function getPublishStatusText(int $status): string
    {
        $statusMap = [
            0 => '成功',
            1 => '发布中',
            2 => '失败',
            3 => '已删除',
            4 => '已删除（原稿）',
            5 => '审核失败',
            6 => '待审核',
        ];
        return $statusMap[$status] ?? '未知状态(' . $status . ')';
    }

    /**
     * 将微信发布状态映射为本地状态码
     *
     * @param int $status 微信API返回的发布状态
     * @return int|null 本地状态码 (0-待发布, 1-已发布, 2-失败)
     */
    protected function mapPublishStatusToLocal(int $status): ?int
    {
        $map = [
            0 => 1,   // 成功 -> 已发布
            1 => 0,   // 发布中 -> 待发布/发布中
            2 => 2,   // 失败 -> 发布失败
            3 => 2,   // 已删除 -> 发布失败
            4 => 2,   // 已删除（原稿） -> 发布失败
            5 => 2,   // 审核失败 -> 发布失败
            6 => 0,   // 待审核 -> 待发布/发布中
        ];
        return $map[$status] ?? null;
    }
}
