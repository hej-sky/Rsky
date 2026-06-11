<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;

/**
 * 微信客服消息控制器
 *
 * 提供微信客服消息的发送与查询功能，包括：
 * - 发送多类型客服消息（文本、图片、语音、视频、音乐、图文）
 * - 快捷发送各类消息
 * - 发送正在输入状态
 * - 查询客服会话记录
 *
 * @package app\modules\wechat\backend\controller
 */
class WechatCustomController extends \app\BaseController
{
    /**
     * 发送客服消息（支持text/image/voice/video/music/news）
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - msg_type (必填): 消息类型 text/image/voice/video/music/news
     * - content (文本消息必填): 文本内容
     * - media_id (图片/语音/视频消息必填): 媒体文件ID
     * - thumb_media_id (音乐/视频消息必填): 缩略图媒体ID
     * - title (可选): 标题（音乐/视频/图文消息使用）
     * - description (可选): 描述（音乐/视频/图文消息使用）
     * - url (可选): 链接地址（音乐/图文消息使用）
     * - hq_url (可选): 高品质音乐链接
     * - articles (图文消息): 图文数组，每项包含 title, description, url, picurl
     */
    public function sendMessage()
    {
        try {
            $openid = request()->post('openid', '');
            $msgType = request()->post('msg_type', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($msgType)) {
                return $this->error('消息类型不能为空');
            }

            // 根据消息类型构造消息体
            $messageData = match (strtolower($msgType)) {
                'text' => $this->buildTextMessage(),
                'image' => $this->buildImageMessage(),
                'voice' => $this->buildVoiceMessage(),
                'video' => $this->buildVideoMessage(),
                'music' => $this->buildMusicMessage(),
                'news' => $this->buildNewsMessage(),
                default => null,
            };

            if ($messageData === null) {
                return $this->error('不支持的消息类型: ' . $msgType);
            }

            // 调用微信API发送客服消息
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendCustomMessage($openid, $msgType, $messageData);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '发送成功');
        } catch (\Exception $e) {
            return $this->error('发送客服消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 构造文本消息体
     */
    protected function buildTextMessage(): array
    {
        $content = request()->post('content', '');
        if (empty($content)) {
            return [];
        }
        return ['text' => ['content' => $content]];
    }

    /**
     * 构造图片消息体
     */
    protected function buildImageMessage(): array
    {
        $mediaId = request()->post('media_id', '');
        if (empty($mediaId)) {
            return [];
        }
        return ['image' => ['media_id' => $mediaId]];
    }

    /**
     * 构造语音消息体
     */
    protected function buildVoiceMessage(): array
    {
        $mediaId = request()->post('media_id', '');
        if (empty($mediaId)) {
            return [];
        }
        return ['voice' => ['media_id' => $mediaId]];
    }

    /**
     * 构造视频消息体
     */
    protected function buildVideoMessage(): array
    {
        $mediaId = request()->post('media_id', '');
        $thumbMediaId = request()->post('thumb_media_id', '');
        $title = request()->post('title', '');
        $description = request()->post('description', '');

        if (empty($mediaId) || empty($thumbMediaId)) {
            return [];
        }

        return ['video' => [
            'media_id' => $mediaId,
            'thumb_media_id' => $thumbMediaId,
            'title' => $title,
            'description' => $description,
        ]];
    }

    /**
     * 构造音乐消息体
     */
    protected function buildMusicMessage(): array
    {
        $title = request()->post('title', '');
        $description = request()->post('description', '');
        $musicUrl = request()->post('url', '');
        $hqMusicUrl = request()->post('hq_url', '');
        $thumbMediaId = request()->post('thumb_media_id', '');

        if (empty($musicUrl) || empty($thumbMediaId)) {
            return [];
        }

        return ['music' => [
            'title' => $title,
            'description' => $description,
            'musicurl' => $musicUrl,
            'hqmusicurl' => $hqMusicUrl ?: $musicUrl,
            'thumb_media_id' => $thumbMediaId,
        ]];
    }

    /**
     * 构造图文消息体
     */
    protected function buildNewsMessage(): array
    {
        $articles = request()->post('articles', []);

        // 如果 articles 为空，尝试从单个字段构造
        if (empty($articles)) {
            $title = request()->post('title', '');
            $description = request()->post('description', '');
            $url = request()->post('url', '');
            $picUrl = request()->post('pic_url', '');

            if (empty($title) || empty($url)) {
                return [];
            }

            $articles = [[
                'title' => $title,
                'description' => $description,
                'url' => $url,
                'picurl' => $picUrl,
            ]];
        }

        // 确保是数组且不超过8条
        if (!is_array($articles)) {
            return [];
        }
        $articles = array_slice($articles, 0, 8);

        return ['news' => ['articles' => $articles]];
    }

    /**
     * 快捷发送文本消息
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - content (必填): 文本内容
     */
    public function sendText()
    {
        try {
            $openid = request()->post('openid', '');
            $content = request()->post('content', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($content)) {
                return $this->error('文本内容不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendCustomMessage($openid, 'text', [
                'text' => ['content' => $content],
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '文本消息发送成功');
        } catch (\Exception $e) {
            return $this->error('发送文本消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 快捷发送图片消息
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - media_id (必填): 图片媒体文件ID
     */
    public function sendImage()
    {
        try {
            $openid = request()->post('openid', '');
            $mediaId = request()->post('media_id', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendCustomMessage($openid, 'image', [
                'image' => ['media_id' => $mediaId],
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '图片消息发送成功');
        } catch (\Exception $e) {
            return $this->error('发送图片消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 快捷发送语音消息
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - media_id (必填): 语音媒体文件ID
     */
    public function sendVoice()
    {
        try {
            $openid = request()->post('openid', '');
            $mediaId = request()->post('media_id', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendCustomMessage($openid, 'voice', [
                'voice' => ['media_id' => $mediaId],
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '语音消息发送成功');
        } catch (\Exception $e) {
            return $this->error('发送语音消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 快捷发送视频消息
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - media_id (必填): 视频媒体文件ID
     * - thumb_media_id (必填): 缩略图媒体ID
     * - title (可选): 视频标题
     * - description (可选): 视频描述
     */
    public function sendVideo()
    {
        try {
            $openid = request()->post('openid', '');
            $mediaId = request()->post('media_id', '');
            $thumbMediaId = request()->post('thumb_media_id', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }
            if (empty($thumbMediaId)) {
                return $this->error('thumb_media_id不能为空');
            }

            $title = request()->post('title', '');
            $description = request()->post('description', '');

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendCustomMessage($openid, 'video', [
                'video' => [
                    'media_id' => $mediaId,
                    'thumb_media_id' => $thumbMediaId,
                    'title' => $title,
                    'description' => $description,
                ],
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '视频消息发送成功');
        } catch (\Exception $e) {
            return $this->error('发送视频消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 快捷发送图文消息
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - articles (必填): 图文数组，每项包含 title, description, url, picurl
     *   格式: [{"title":"标题","description":"描述","url":"链接","picurl":"图片URL"}]
     */
    public function sendNews()
    {
        try {
            $openid = request()->post('openid', '');
            $articles = request()->post('articles', []);

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($articles)) {
                return $this->error('图文列表不能为空');
            }

            if (!is_array($articles)) {
                return $this->error('articles参数格式错误');
            }

            // 最多8条图文
            $articles = array_slice($articles, 0, 8);

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendCustomMessage($openid, 'news', [
                'news' => ['articles' => $articles],
            ]);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '图文消息发送成功');
        } catch (\Exception $e) {
            return $this->error('发送图文消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 发送正在输入状态
     *
     * 接收参数:
     * - openid (必填): 用户openid
     */
    public function sendTyping()
    {
        try {
            $openid = request()->post('openid', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendTyping($openid);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '输入状态发送成功');
        } catch (\Exception $e) {
            return $this->error('发送输入状态异常: ' . $e->getMessage());
        }
    }

    /**
     * 获取客服会话记录
     *
     * 从 wechat_message 表查询客服消息历史记录
     *
     * 接收参数:
     * - page (可选): 页码，默认1
     * - limit (可选): 每页数量，默认20
     * - openid (可选): 按用户openid筛选
     * - msg_type (可选): 按消息类型筛选
     * - keyword (可选): 搜索关键词
     */
    public function getMessageList()
    {
        try {
            $page = (int) request()->get('page', 1);
            $limit = (int) request()->get('limit', 20);
            $openid = request()->get('openid', '');
            $msgType = request()->get('msg_type', '');
            $keyword = request()->get('keyword', '');

            $query = Db::name('wechat_message');

            // 注意：wechat_message 表无 msgtype/direction 字段区分消息方向
            // 如需区分用户消息/客服回复，需添加方向字段

            if ($openid) {
                $query->where('from_username', $openid);
            }
            if ($msgType) {
                $query->where('msg_type', $msgType);
            }
            if ($keyword) {
                $query->whereLike('content', '%' . $keyword . '%');
            }

            $total = $query->count();
            $list = $query->order('create_time', 'desc')
                ->page($page, $limit)
                ->select()
                ->toArray();

            return $this->success([
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
            ]);
        } catch (\Exception $e) {
            return $this->error('获取会话记录失败: ' . $e->getMessage());
        }
    }
}
