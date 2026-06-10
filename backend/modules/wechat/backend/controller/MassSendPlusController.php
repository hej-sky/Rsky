<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 高级群发控制器
 *
 * 处理按标签群发、按OpenID群发、图文/视频/语音群发、预览、状态查询、撤销等高级群发功能。
 * 已有的 MassSendController 处理基础群发，此控制器提供增强版的高级功能。
 */
class MassSendPlusController extends \app\BaseController
{
    /**
     * 支持的群发消息类型
     */
    protected array $allowedMsgTypes = ['text', 'image', 'voice', 'mpvideo', 'mpnews', 'wxcard'];

    /**
     * 按标签群发
     *
     * 接收参数: tag_id, msg_type, content, title(图文标题), media_id(图文media_id)
     * 调用 WechatApi::sendMassByTag 发送消息到指定标签用户。
     * 群发结果记录到 wechat_mass_send 表。
     */
    public function sendByTag()
    {
        try {
            $tagId = (int) request()->post('tag_id', 0);
            $msgType = request()->post('msg_type', '');
            $content = request()->post('content', '');
            $title = request()->post('title', '');
            $mediaId = request()->post('media_id', '');

            if ($tagId <= 0) {
                return $this->error('tag_id不能为空');
            }

            if (empty($msgType)) {
                return $this->error('msg_type不能为空');
            }

            if (!in_array($msgType, $this->allowedMsgTypes)) {
                return $this->error('不支持的消息类型，仅支持 ' . implode('/', $this->allowedMsgTypes));
            }

            // 构建消息数据
            $data = $this->buildMassData($msgType, $content, $title, $mediaId);
            if (!$data) {
                return $this->error('消息数据构建失败，请检查参数');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendMassByTag($tagId, $msgType, $data);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('按标签群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $msgId = $result['data']['msg_id'] ?? 0;
            $msgStatus = $result['data']['msg_status'] ?? '';

            // 记录到本地表
            $this->saveMassRecord([
                'title' => $title ?: '标签群发',
                'msg_type' => $msgType,
                'content' => is_string($content) ? mb_substr($content, 0, 500) : '',
                'media_id' => $mediaId,
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'tag_id' => $tagId,
                'is_to_all' => 0,
                'send_time' => date('Y-m-d H:i:s'),
                'status' => 0, // 0-待发送/发送中
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'tag_id' => $tagId,
            ], '按标签群发成功');
        } catch (\Exception $e) {
            Log::error('按标签群发异常: ' . $e->getMessage());
            return $this->error('按标签群发失败: ' . $e->getMessage());
        }
    }

    /**
     * 按OpenID列表群发
     *
     * 接收参数: openid_list(数组或逗号分隔字符串), msg_type, content, media_id
     * 调用 WechatApi::sendMassByOpenid 发送消息到指定用户列表。
     * 群发结果记录到 wechat_mass_send 表。
     */
    public function sendByOpenid()
    {
        try {
            $openidList = request()->post('openid_list', '');
            $msgType = request()->post('msg_type', '');
            $content = request()->post('content', '');
            $title = request()->post('title', '');
            $mediaId = request()->post('media_id', '');

            if (empty($openidList)) {
                return $this->error('openid_list不能为空');
            }

            if (empty($msgType)) {
                return $this->error('msg_type不能为空');
            }

            // 支持数组或逗号分隔字符串
            if (is_string($openidList)) {
                $openidList = array_filter(array_map('trim', explode(',', $openidList)));
            }
            if (!is_array($openidList) || empty($openidList)) {
                return $this->error('openid_list格式错误');
            }

            if (count($openidList) > 10000) {
                return $this->error('单次群发最多支持10000个用户');
            }

            if (!in_array($msgType, $this->allowedMsgTypes)) {
                return $this->error('不支持的消息类型');
            }

            // 构建消息数据
            $data = $this->buildMassData($msgType, $content, $title, $mediaId);
            if (!$data) {
                return $this->error('消息数据构建失败，请检查参数');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendMassByOpenid($openidList, $msgType, $data);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('按OpenID群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $msgId = $result['data']['msg_id'] ?? 0;
            $msgStatus = $result['data']['msg_status'] ?? '';

            // 记录到本地表
            $this->saveMassRecord([
                'title' => $title ?: 'OpenID群发',
                'msg_type' => $msgType,
                'content' => is_string($content) ? mb_substr($content, 0, 500) : '',
                'media_id' => $mediaId,
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'tag_id' => 0,
                'is_to_all' => 0,
                'send_time' => date('Y-m-d H:i:s'),
                'status' => 0,
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'user_count' => count($openidList),
            ], '按OpenID群发成功');
        } catch (\Exception $e) {
            Log::error('按OpenID群发异常: ' . $e->getMessage());
            return $this->error('按OpenID群发失败: ' . $e->getMessage());
        }
    }

    /**
     * 群发图文消息
     *
     * 接收参数: tag_id 或 is_to_all, articles(图文数组)
     * 需要先创建草稿并发布，然后调用群发API。
     * 返回 msg_id 和 msg_data_id。
     */
    public function sendNews()
    {
        try {
            $tagId = request()->post('tag_id', 0);
            $isToAll = (int) request()->post('is_to_all', 0);
            $articles = request()->post('articles', []);
            $title = request()->post('title', '图文群发');

            if (empty($articles) || !is_array($articles)) {
                return $this->error('articles不能为空');
            }

            // 先创建草稿
            $wechatApi = WechatApi::getInstance();
            $draftResult = $wechatApi->addDraft($articles);

            if (($draftResult['errcode'] ?? 0) !== 0) {
                return $this->error('创建草稿失败: ' . ($draftResult['errmsg'] ?? '未知错误'));
            }

            $draftMediaId = $draftResult['data']['media_id'] ?? '';
            if (empty($draftMediaId)) {
                return $this->error('草稿media_id获取失败');
            }

            // 构建图文消息数据
            $data = ['media_id' => $draftMediaId];

            // 执行群发
            if ($tagId > 0) {
                $result = $wechatApi->sendMassByTag((int) $tagId, 'mpnews', $data);
            } else {
                $result = $wechatApi->sendMassToAll('mpnews', $data);
            }

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('图文群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $msgId = $result['data']['msg_id'] ?? 0;
            $msgStatus = $result['data']['msg_status'] ?? '';
            $msgDataId = $draftResult['data']['media_id'] ?? '';

            // 记录到本地表
            $this->saveMassRecord([
                'title' => $title,
                'msg_type' => 'mpnews',
                'content' => json_encode($articles, JSON_UNESCAPED_UNICODE),
                'media_id' => $draftMediaId,
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'tag_id' => $tagId,
                'is_to_all' => $isToAll,
                'send_time' => date('Y-m-d H:i:s'),
                'status' => 0,
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'msg_data_id' => $msgDataId,
                'draft_media_id' => $draftMediaId,
            ], '图文群发成功');
        } catch (\Exception $e) {
            Log::error('群发图文异常: ' . $e->getMessage());
            return $this->error('群发图文失败: ' . $e->getMessage());
        }
    }

    /**
     * 群发视频消息
     *
     * 接收参数: tag_id 或 is_to_all, media_id
     * 视频需要先上传到永久素材，然后调用群发API。
     * 返回 msg_id。
     */
    public function sendVideo()
    {
        try {
            $tagId = request()->post('tag_id', 0);
            $isToAll = (int) request()->post('is_to_all', 0);
            $mediaId = request()->post('media_id', '');
            $title = request()->post('title', '视频群发');

            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $data = ['media_id' => $mediaId];

            $wechatApi = WechatApi::getInstance();

            // 执行群发
            if ($tagId > 0) {
                $result = $wechatApi->sendMassByTag((int) $tagId, 'mpvideo', $data);
            } else {
                $result = $wechatApi->sendMassToAll('mpvideo', $data);
            }

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('视频群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $msgId = $result['data']['msg_id'] ?? 0;
            $msgStatus = $result['data']['msg_status'] ?? '';

            // 记录到本地表
            $this->saveMassRecord([
                'title' => $title,
                'msg_type' => 'mpvideo',
                'content' => '',
                'media_id' => $mediaId,
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'tag_id' => $tagId,
                'is_to_all' => $isToAll,
                'send_time' => date('Y-m-d H:i:s'),
                'status' => 0,
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
            ], '视频群发成功');
        } catch (\Exception $e) {
            Log::error('群发视频异常: ' . $e->getMessage());
            return $this->error('群发视频失败: ' . $e->getMessage());
        }
    }

    /**
     * 群发语音消息
     *
     * 接收参数: tag_id 或 is_to_all, media_id
     * 调用群发API发送语音消息。
     * 返回 msg_id。
     */
    public function sendVoice()
    {
        try {
            $tagId = request()->post('tag_id', 0);
            $isToAll = (int) request()->post('is_to_all', 0);
            $mediaId = request()->post('media_id', '');
            $title = request()->post('title', '语音群发');

            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $data = ['media_id' => $mediaId];

            $wechatApi = WechatApi::getInstance();

            // 执行群发
            if ($tagId > 0) {
                $result = $wechatApi->sendMassByTag((int) $tagId, 'mpvoice', $data);
            } else {
                $result = $wechatApi->sendMassToAll('mpvoice', $data);
            }

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('语音群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $msgId = $result['data']['msg_id'] ?? 0;
            $msgStatus = $result['data']['msg_status'] ?? '';

            // 记录到本地表
            $this->saveMassRecord([
                'title' => $title,
                'msg_type' => 'mpvoice',
                'content' => '',
                'media_id' => $mediaId,
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
                'tag_id' => $tagId,
                'is_to_all' => $isToAll,
                'send_time' => date('Y-m-d H:i:s'),
                'status' => 0,
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'msg_id' => $msgId,
                'msg_status' => $msgStatus,
            ], '语音群发成功');
        } catch (\Exception $e) {
            Log::error('群发语音异常: ' . $e->getMessage());
            return $this->error('群发语音失败: ' . $e->getMessage());
        }
    }

    /**
     * 预览群发（发送给指定用户）
     *
     * 接收参数: preview_openid, msg_type, content, media_id
     * 调用 WechatApi::previewMass 将消息预览发送给指定用户。
     * 用于在正式群发前确认消息格式和内容。
     */
    public function preview()
    {
        try {
            $previewOpenid = request()->post('preview_openid', '');
            $msgType = request()->post('msg_type', '');
            $content = request()->post('content', '');
            $title = request()->post('title', '');
            $mediaId = request()->post('media_id', '');

            if (empty($previewOpenid)) {
                return $this->error('preview_openid不能为空');
            }

            if (empty($msgType)) {
                return $this->error('msg_type不能为空');
            }

            if (!in_array($msgType, $this->allowedMsgTypes)) {
                return $this->error('不支持的消息类型');
            }

            // 构建消息数据
            $data = $this->buildMassData($msgType, $content, $title, $mediaId);
            if (!$data) {
                return $this->error('消息数据构建失败，请检查参数');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->previewMass($previewOpenid, $msgType, $data);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('预览群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success([
                'openid' => $previewOpenid,
                'msg_type' => $msgType,
            ], '预览发送成功');
        } catch (\Exception $e) {
            Log::error('预览群发异常: ' . $e->getMessage());
            return $this->error('预览群发失败: ' . $e->getMessage());
        }
    }

    /**
     * 查询群发状态
     *
     * 接收参数: msg_id
     * 调用 WechatApi::getMassStatus 获取群发任务的执行状态。
     * 返回状态: sending(发送中), success(发送成功), failed(发送失败)。
     */
    public function getStatus()
    {
        try {
            $msgId = request()->get('msg_id', '');
            if (empty($msgId)) {
                return $this->error('msg_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getMassStatus($msgId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('查询群发状态失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $data = $result['data'] ?? [];
            $status = $data['msg_status'] ?? '';
            $statusText = $this->getStatusText($status);

            // 更新本地记录状态
            $localStatus = $this->mapApiStatusToLocal($status);
            if ($localStatus !== null) {
                Db::name('wechat_mass_send')
                    ->where('msg_id', $msgId)
                    ->update([
                        'msg_status' => $status,
                        'status' => $localStatus,
                        'update_time' => date('Y-m-d H:i:s'),
                    ]);
            }

            return $this->success([
                'msg_id' => $msgId,
                'msg_status' => $status,
                'msg_status_text' => $statusText,
                'total_count' => $data['total_count'] ?? 0,
                'filter_count' => $data['filter_count'] ?? 0,
                'sent_count' => $data['sent_count'] ?? 0,
                'error_count' => $data['error_count'] ?? 0,
            ]);
        } catch (\Exception $e) {
            Log::error('查询群发状态异常: ' . $e->getMessage());
            return $this->error('查询群发状态失败: ' . $e->getMessage());
        }
    }

    /**
     * 撤销群发（仅图文消息支持）
     *
     * 接收参数: msg_id, article_idx(文章在图文中的位置，默认0)
     * 调用 WechatApi::cancelMass 撤销已发送的群发消息。
     * 成功后更新本地 wechat_mass_send.status = 3 (已撤销)。
     */
    public function cancel()
    {
        try {
            $msgId = request()->post('msg_id', '');
            $articleIdx = (int) request()->post('article_idx', 0);

            if (empty($msgId)) {
                return $this->error('msg_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->cancelMass($msgId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('撤销群发失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 更新本地状态为已撤销 (status=3)
            Db::name('wechat_mass_send')
                ->where('msg_id', $msgId)
                ->update([
                    'status' => 3, // 3-已撤销
                    'msg_status' => 'cancel',
                    'update_time' => date('Y-m-d H:i:s'),
                ]);

            return $this->success(null, '撤销群发成功');
        } catch (\Exception $e) {
            Log::error('撤销群发异常: ' . $e->getMessage());
            return $this->error('撤销群发失败: ' . $e->getMessage());
        }
    }

    /**
     * 构建群发消息数据
     *
     * @param string $msgType 消息类型
     * @param string $content 文本内容
     * @param string $title 标题（图文用）
     * @param string $mediaId 素材media_id
     * @return array|null 消息数据数组
     */
    protected function buildMassData(string $msgType, string $content, string $title, string $mediaId): ?array
    {
        switch ($msgType) {
            case 'text':
                if (empty($content)) {
                    return null;
                }
                return ['content' => $content];

            case 'image':
                if (empty($mediaId)) {
                    return null;
                }
                return ['media_id' => $mediaId];

            case 'voice':
                if (empty($mediaId)) {
                    return null;
                }
                return ['media_id' => $mediaId];

            case 'mpnews':
                if (empty($mediaId)) {
                    return null;
                }
                return ['media_id' => $mediaId];

            case 'mpvideo':
                if (empty($mediaId)) {
                    return null;
                }
                return ['media_id' => $mediaId];

            case 'wxcard':
                if (empty($mediaId)) {
                    return null;
                }
                return ['media_id' => $mediaId];

            default:
                return null;
        }
    }

    /**
     * 保存群发记录到本地表
     *
     * @param array $data 群发记录数据
     */
    protected function saveMassRecord(array $data): void
    {
        $id = Db::name('wechat_mass_send')->insertGetId($data);
        Log::info('群发记录已保存，ID: ' . $id . ', msg_id: ' . ($data['msg_id'] ?? ''));
    }

    /**
     * 获取群发状态的友好文本
     *
     * @param string $status API返回的状态码
     * @return string 友好文本
     */
    protected function getStatusText(string $status): string
    {
        $statusMap = [
            'sending' => '发送中',
            'success' => '发送成功',
            'failed' => '发送失败',
            'cancel' => '已撤销',
        ];
        return $statusMap[$status] ?? '未知状态(' . $status . ')';
    }

    /**
     * 将API状态映射为本地状态码
     *
     * @param string $status API返回的状态
     * @return int|null 本地状态码 (0-发送中, 1-成功, 2-失败, 3-已撤销)
     */
    protected function mapApiStatusToLocal(string $status): ?int
    {
        $map = [
            'sending' => 0,  // 发送中
            'success' => 1,  // 发送成功
            'failed' => 2,   // 发送失败
            'cancel' => 3,   // 已撤销
        ];
        return $map[$status] ?? null;
    }
}
