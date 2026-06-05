<?php

namespace app\modules\wechat\backend\controller;

use app\model\Config as ConfigModel;
use think\facade\Db;
class MassSendController extends \app\BaseController
{
    /**
     * 微信公众号 AppID
     */
    protected string $appid;

    /**
     * 微信公众号 AppSecret
     */
    protected string $appsecret;

    /**
     * 微信公众号 Token
     */
    protected string $token;

    public function __construct()
    {
        $this->appid = ConfigModel::getValue('wechat_appid', '');
        $this->appsecret = ConfigModel::getValue('wechat_appsecret', '');
        $this->token = ConfigModel::getValue('wechat_token', '');
    }

    public function list()
    {
        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 10);

            $total = Db::name('wechat_mass_send')->count();
            $list = Db::name('wechat_mass_send')->order('id', 'desc')->page($page, $limit)->select();

            $list = $list->toArray();
            $typeMap = ['text' => '文本', 'image' => '图片', 'news' => '图文'];
            foreach ($list as &$item) {
                $item['msg_type_text'] = $typeMap[$item['msg_type']] ?? $item['msg_type'];
            }

            return $this->success([
                'list' => $list,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $data = request()->post();
            
            $allowedFields = ['title', 'msg_type', 'content', 'media_id', 'send_time', 'status'];
            $insertData = [];
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $insertData[$field] = $data[$field];
                }
            }
            
            if (empty($insertData['send_time']) || $insertData['send_time'] === '') {
                $insertData['send_time'] = date('Y-m-d H:i:s');
            }
            
            $insertData['create_time'] = date('Y-m-d H:i:s');
            $insertData['status'] = $insertData['status'] ?? 0;
            
            $id = Db::name('wechat_mass_send')->insertGetId($insertData);
            return $this->success(['id' => $id], '添加成功');
        } catch (\Exception $e) {
            return $this->error('添加失败: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $data = request()->post();
            Db::name('wechat_mass_send')->where('id', $id)->update($data);
            return $this->success(null, '编辑成功');
        } catch (\Exception $e) {
            return $this->error('编辑失败: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Db::name('wechat_mass_send')->where('id', $id)->delete();
            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }

    public function send()
    {
        $msgType = request()->post('msg_type', 'text');
        $content = request()->post('content', '');

        if (empty($content)) {
            return $this->error('发送内容不能为空');
        }

        // 加固: 业务层单次群发上限校验，防止单次群发过大
        // 配置项: rate_limit.mass_send_max_recipients（默认 100000）
        $maxRecipients = (int) \think\facade\Config::get('rate_limit.mass_send_max_recipients', 100000);

        // 统计预计接收用户数（按 tag 群发时使用 tag 人数，全员群发时取关注用户总数）
        $estimatedRecipients = $this->estimateRecipients($msgType);
        if ($estimatedRecipients > $maxRecipients) {
            return $this->error("单次群发接收用户数 {$estimatedRecipients} 超过系统限制 {$maxRecipients}，请缩小群发范围或分批发送");
        }

        if ($msgType === 'text') {
            return $this->sendTextMessage($content);
        } elseif ($msgType === 'image') {
            $mediaId = request()->post('media_id', '');
            return $this->sendImageMessage($mediaId);
        }

        return $this->error('不支持的消息类型');
    }

    /**
     * 估算群发接收用户数
     *
     * - 按 tag 群发：使用 tag 下的用户数
     * - 全员群发：使用关注用户总数
     * - 估算失败时返回 0（不阻断发送，由后续限流兜底）
     *
     * @param string $msgType 消息类型
     * @return int 预计接收用户数
     */
    protected function estimateRecipients(string $msgType): int
    {
        try {
            $tagId = request()->post('tag_id', '');
            if (!empty($tagId)) {
                // 按 tag 群发：统计 tag 下用户数
                return (int) Db::name('wechat_tag_user')
                    ->where('tag_id', $tagId)
                    ->count();
            }
            // 全员群发：取关注用户总数
            return (int) Db::name('wechat_user')
                ->where('subscribe', 1)
                ->count();
        } catch (\Exception $e) {
            // 估算失败时返回 0（不阻断），由中间件限流兜底
            return 0;
        }
    }

    protected function sendTextMessage(string $content): array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return $this->error('获取access_token失败');
        }

        $url = sprintf(
            'https://api.weixin.qq.com/cgi-bin/message/mass/sendall?access_token=%s',
            $accessToken
        );

        $postData = [
            'filter' => [
                'is_to_all' => true
            ],
            'text' => [
                'content' => $content
            ],
            'msgtype' => 'text'
        ];

        $response = $this->httpPost($url, json_encode($postData));
        $result = json_decode($response, true);

        if (isset($result['errcode']) && $result['errcode'] !== 0) {
            return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
        }

        return $this->success([
            'msg_id' => $result['msg_id'] ?? 0,
            'msg_status' => $result['msg_status'] ?? ''
        ], '发送成功');
    }

    protected function sendImageMessage(string $mediaId): array
    {
        if (empty($mediaId)) {
            return $this->error('media_id不能为空');
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return $this->error('获取access_token失败');
        }

        $url = sprintf(
            'https://api.weixin.qq.com/cgi-bin/message/mass/sendall?access_token=%s',
            $accessToken
        );

        $postData = [
            'filter' => [
                'is_to_all' => true
            ],
            'image' => [
                'media_id' => $mediaId
            ],
            'msgtype' => 'image'
        ];

        $response = $this->httpPost($url, json_encode($postData));
        $result = json_decode($response, true);

        if (isset($result['errcode']) && $result['errcode'] !== 0) {
            return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
        }

        return $this->success([
            'msg_id' => $result['msg_id'] ?? 0,
            'msg_status' => $result['msg_status'] ?? ''
        ], '发送成功');
    }

    protected function getAccessToken(): ?string
    {
        $cacheKey = 'wechat_access_token_stable';
        $token = \think\facade\Cache::get($cacheKey);

        if ($token) {
            return $token;
        }

        $url = 'https://api.weixin.qq.com/cgi-bin/stable_token';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'grant_type' => 'client_credential',
            'appid' => $this->appid,
            'secret' => $this->appsecret,
        ], JSON_UNESCAPED_UNICODE));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json; charset=utf-8']);
        $response = curl_exec($ch);
        curl_close($ch);

        if (!$response) {
            return null;
        }

        $data = json_decode($response, true);
        if (isset($data['access_token'])) {
            $token = $data['access_token'];
            $expiresIn = $data['expires_in'] ?? 7200;
            \think\facade\Cache::set($cacheKey, $token, $expiresIn - 300);
            return $token;
        }

        return null;
    }

    protected function httpPost(string $url, string $data): string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return $response ?: '';
    }
}
