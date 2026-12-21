<?php

namespace app\modules\wechat\backend\controller;

use app\model\Config as ConfigModel;
use app\modules\wechat\backend\service\WechatApi;
use app\modules\wechat\model\WechatAutoReply;
use app\modules\wechat\model\WechatUser;
use think\facade\Db;
use think\facade\Log;

class WechatMessageController extends \app\BaseController
{
    protected string $token = '';
    protected string $appid = '';
    protected string $appsecret = '';
    protected string $encodingAesKey = '';

    public function __construct()
    {
        $this->token = ConfigModel::getValue('wechat_token', '');
        $this->appid = ConfigModel::getValue('wechat_appid', '');
        $this->appsecret = ConfigModel::getValue('wechat_appsecret', '');
        $this->encodingAesKey = ConfigModel::getValue('wechat_encoding_aes_key', '');
    }

    public function index()
    {
        // 安全加固(2026-12-19)：微信服务器配置验证(GET+echostr)与消息推送(POST)均为公开回调，
        // 必须对每一次回调验签，否则任何人可伪造 XML 消息写入 wechat_message / wechat_user。
        // token 未配置时验签形同虚设，直接拒绝。
        if (empty($this->token)) {
            Log::warning('Wechat callback rejected: token not configured');
            echo 'error';
            exit;
        }
        if (!$this->checkSignature()) {
            Log::warning('Wechat callback rejected: signature mismatch');
            echo 'error';
            exit;
        }

        if (isset($_GET['echostr'])) {
            // 验签已通过，直接回显 echostr 完成服务器配置验证
            echo is_string($_GET['echostr']) ? $_GET['echostr'] : '';
            exit;
        }

        $this->responseMsg();
    }

    protected function valid()
    {
        if ($this->checkSignature()) {
            echo is_string($_GET['echostr']) ? $_GET['echostr'] : '';
            exit;
        } else {
            echo 'error';
            exit;
        }
    }

    protected function checkSignature(): bool
    {
        $signature = $_GET['signature'] ?? '';
        $timestamp = $_GET['timestamp'] ?? '';
        $nonce = $_GET['nonce'] ?? '';

        // 参数必须为字符串，避免数组等异常类型导致 hash_equals 抛 TypeError
        if (!is_string($signature) || !is_string($timestamp) || !is_string($nonce)) {
            return false;
        }
        // 缺少任一参数直接拒绝
        if ($signature === '' || $timestamp === '' || $nonce === '') {
            return false;
        }

        $tmpArr = [$this->token, $timestamp, $nonce];
        sort($tmpArr, SORT_STRING);
        $tmpStr = implode($tmpArr);
        $tmpStr = sha1($tmpStr);

        return hash_equals($tmpStr, $signature);
    }

    protected function responseMsg()
    {
        $postStr = file_get_contents('php://input');

        if (empty($postStr)) {
            echo '';
            return;
        }

        Log::info('Wechat Message Received: ' . $postStr);

        $postObj = simplexml_load_string($postStr, 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$postObj) {
            echo '';
            return;
        }

        $msgType = trim($postObj->MsgType);
        $openid = trim($postObj->FromUserName);
        
        // 保存消息记录（所有消息类型）
        $this->saveMessage($postObj, $msgType);

        switch ($msgType) {
            case 'text':
                $result = $this->handleText($postObj);
                break;
            case 'image':
                $result = $this->handleImage($postObj);
                break;
            case 'voice':
                $result = $this->handleVoice($postObj);
                break;
            case 'video':
                $result = $this->handleVideo($postObj);
                break;
            case 'shortvideo':
                $result = $this->handleShortVideo($postObj);
                break;
            case 'location':
                $result = $this->handleLocation($postObj);
                break;
            case 'link':
                $result = $this->handleLink($postObj);
                break;
            case 'event':
                $result = $this->handleEvent($postObj);
                break;
            default:
                $result = $this->getDefaultReply();
                break;
        }

        echo $result;
    }
    
    /**
     * 保存消息记录
     */
    protected function saveMessage($postObj, string $msgType): void
    {
        try {
            $data = [
                'openid' => trim($postObj->FromUserName ?? ''),
                'from_username' => trim($postObj->FromUserName ?? ''),
                'to_username' => trim($postObj->ToUserName ?? ''),
                'msg_type' => $msgType,
                'content' => '',
                'media_id' => '',
                'msg_id' => trim($postObj->MsgId ?? ''),
                'status' => 1,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ];
            
            switch ($msgType) {
                case 'text':
                    $data['content'] = trim($postObj->Content ?? '');
                    break;
                case 'image':
                    $data['media_id'] = trim($postObj->MediaId ?? '');
                    $data['content'] = trim($postObj->PicUrl ?? '');
                    break;
                case 'voice':
                    $data['media_id'] = trim($postObj->MediaId ?? '');
                    $data['recognition'] = trim($postObj->Recognition ?? '');
                    $data['content'] = trim($postObj->Recognition ?? '');
                    break;
                case 'video':
                    $data['media_id'] = trim($postObj->MediaId ?? '');
                    $data['thumb_media_id'] = trim($postObj->ThumbMediaId ?? '');
                    $data['content'] = trim($postObj->Description ?? '');
                    break;
                case 'shortvideo':
                    $data['media_id'] = trim($postObj->MediaId ?? '');
                    $data['thumb_media_id'] = trim($postObj->ThumbMediaId ?? '');
                    $data['content'] = trim($postObj->Description ?? '');
                    break;
                case 'location':
                    $data['location_x'] = trim($postObj->Location_X ?? '');
                    $data['location_y'] = trim($postObj->Location_Y ?? '');
                    $data['precision'] = trim($postObj->Precision ?? '');
                    $data['label'] = trim($postObj->Label ?? '');
                    $data['content'] = '地理位置: ' . trim($postObj->Label ?? '');
                    break;
                case 'link':
                    $data['title'] = trim($postObj->Title ?? '');
                    $data['description'] = trim($postObj->Description ?? '');
                    $data['url'] = trim($postObj->Url ?? '');
                    $data['content'] = '链接: ' . trim($postObj->Title ?? '');
                    break;
                case 'event':
                    $event = trim($postObj->Event ?? '');
                    $data['content'] = '事件: ' . $event;
                    if ($event === 'CLICK') {
                        $data['content'] .= ' | 按钮KEY: ' . trim($postObj->EventKey ?? '');
                    } elseif ($event === 'VIEW') {
                        $data['content'] .= ' | 链接: ' . trim($postObj->EventKey ?? '');
                    } elseif ($event === 'SCAN') {
                        $data['content'] .= ' | 场景值: ' . trim($postObj->EventKey ?? '');
                    } elseif ($event === 'LOCATION') {
                        $data['location_x'] = trim($postObj->Latitude ?? '');
                        $data['location_y'] = trim($postObj->Longitude ?? '');
                        $data['precision'] = trim($postObj->Precision ?? '');
                        $data['content'] .= ' | 纬度: ' . trim($postObj->Latitude ?? '') . ' 经度: ' . trim($postObj->Longitude ?? '');
                    }
                    break;
            }
            
            Db::name('wechat_message')->insert($data);
            Log::info('Message saved: ' . json_encode($data, JSON_UNESCAPED_UNICODE));
        } catch (\Exception $e) {
            Log::error('Save message failed: ' . $e->getMessage());
        }
    }

    /**
     * 处理关注事件
     */
    protected function handleSubscribe(string $openid, string $eventKey = ''): void
    {
        try {
            $apiResult = WechatApi::getInstance()->getUserInfo($openid);
            $userInfo = ($apiResult['errcode'] ?? 0) === 0 ? ($apiResult['data'] ?? $apiResult) : null;
            if ($userInfo) {
                // 处理带场景值的关注
                $qrScene = '';
                $qrSceneStr = '';
                if (!empty($eventKey)) {
                    // 场景值格式: qrscene_123456 或直接是场景值
                    if (strpos($eventKey, 'qrscene_') === 0) {
                        $qrSceneStr = substr($eventKey, 8);
                        $qrScene = (int)$qrSceneStr;
                    } else {
                        $qrSceneStr = $eventKey;
                        $qrScene = (int)$eventKey;
                    }
                }
                $this->saveWechatUser($userInfo, $qrScene, $qrSceneStr);
            }
        } catch (\Exception $e) {
            Log::error('Wechat Subscribe Error: ' . $e->getMessage());
        }
    }

    /**
     * 处理扫码事件（已关注用户扫码）
     */
    protected function handleScanEvent($postObj): string
    {
        $openid = trim($postObj->FromUserName);
        $eventKey = trim($postObj->EventKey ?? '');
        
        try {
            // 扫码也更新用户信息
            $apiResult = WechatApi::getInstance()->getUserInfo($openid);
            $userInfo = ($apiResult['errcode'] ?? 0) === 0 ? ($apiResult['data'] ?? $apiResult) : null;
            if ($userInfo) {
                $qrScene = (int)$eventKey;
                $qrSceneStr = $eventKey;
                $this->saveWechatUser($userInfo, $qrScene, $qrSceneStr);
            }
            
            Log::info('Wechat SCAN event: openid=' . $openid . ', EventKey=' . $eventKey);
            
            // 匹配场景值对应的自动回复
            if (!empty($eventKey)) {
                $reply = WechatAutoReply::where('keyword', $eventKey)->where('status', 1)->find();
                if ($reply) {
                    return $this->createReplyFromModel($postObj, $reply);
                }
            }
        } catch (\Exception $e) {
            Log::error('Wechat SCAN Error: ' . $e->getMessage());
        }

        return $this->getDefaultReply($postObj);
    }

    /**
     * 处理上报地理位置事件
     */
    protected function handleLocationEvent($postObj): string
    {
        $openid = trim($postObj->FromUserName);
        $latitude = trim($postObj->Latitude ?? '');
        $longitude = trim($postObj->Longitude ?? '');
        $precision = trim($postObj->Precision ?? '');

        try {
            Log::info('Wechat LOCATION event: openid=' . $openid . ', lat=' . $latitude . ', lng=' . $longitude . ', precision=' . $precision);
            
            // 更新用户的地理位置信息
            $user = \app\modules\wechat\model\WechatUser::where('openid', $openid)->find();
            if ($user) {
                $user->city = $this->getCityFromLocation($latitude, $longitude);
                $user->save();
            }
        } catch (\Exception $e) {
            Log::error('Wechat LOCATION event Error: ' . $e->getMessage());
        }

        return '';
    }

    /**
     * 根据经纬度获取城市（简化实现，可扩展为调用地理编码API）
     */
    protected function getCityFromLocation(string $latitude, string $longitude): string
    {
        // 此处可扩展为调用高德/百度/腾讯地理编码API
        // 当前返回空字符串，保留后续扩展
        return '';
    }

    protected function handleText($postObj): string
    {
        $keyword = trim($postObj->Content);
        return $this->matchKeyword($keyword, $postObj);
    }

    protected function handleImage($postObj): string
    {
        return $this->getDefaultReply($postObj);
    }

    /**
     * 处理语音消息
     */
    protected function handleVoice($postObj): string
    {
        $mediaId = trim($postObj->MediaId ?? '');
        $format = trim($postObj->Format ?? '');
        $recognition = trim($postObj->Recognition ?? '');

        Log::info('Voice message: MediaId=' . $mediaId . ', Format=' . $format . ', Recognition=' . $recognition);

        // 如果有语音识别结果，尝试匹配关键词
        if (!empty($recognition)) {
            return $this->matchKeyword($recognition, $postObj);
        }

        return $this->getDefaultReply($postObj);
    }

    /**
     * 处理视频消息
     */
    protected function handleVideo($postObj): string
    {
        $mediaId = trim($postObj->MediaId ?? '');
        $thumbMediaId = trim($postObj->ThumbMediaId ?? '');
        $description = trim($postObj->Description ?? '');

        Log::info('Video message: MediaId=' . $mediaId . ', ThumbMediaId=' . $thumbMediaId);

        return $this->getDefaultReply($postObj);
    }

    /**
     * 处理小视频消息
     */
    protected function handleShortVideo($postObj): string
    {
        $mediaId = trim($postObj->MediaId ?? '');
        $thumbMediaId = trim($postObj->ThumbMediaId ?? '');

        Log::info('ShortVideo message: MediaId=' . $mediaId . ', ThumbMediaId=' . $thumbMediaId);

        return $this->getDefaultReply($postObj);
    }

    /**
     * 处理地理位置消息
     */
    protected function handleLocation($postObj): string
    {
        $locationX = trim($postObj->Location_X ?? '');
        $locationY = trim($postObj->Location_Y ?? '');
        $precision = trim($postObj->Precision ?? '');
        $label = trim($postObj->Label ?? '');

        Log::info('Location message: X=' . $locationX . ', Y=' . $locationY . ', Precision=' . $precision . ', Label=' . $label);

        return $this->getDefaultReply($postObj);
    }

    /**
     * 处理链接消息
     */
    protected function handleLink($postObj): string
    {
        $title = trim($postObj->Title ?? '');
        $description = trim($postObj->Description ?? '');
        $url = trim($postObj->Url ?? '');

        Log::info('Link message: Title=' . $title . ', Url=' . $url);

        return $this->getDefaultReply($postObj);
    }

    protected function handleEvent($postObj): string
    {
        $event = strtolower((string)$postObj->Event);

        switch ($event) {
            case 'subscribe':
                return $this->handleSubscribeEvent($postObj);
            case 'unsubscribe':
                $this->handleUnsubscribeEvent($postObj);
                return '';
            case 'click':
                return $this->handleClickEvent($postObj);
            case 'scan':
                return $this->handleScanEvent($postObj);
            case 'location':
                return $this->handleLocationEvent($postObj);
            default:
                return '';
        }
    }

    protected function handleSubscribeEvent($postObj): string
    {
        $openid = trim($postObj->FromUserName);
        $eventKey = trim($postObj->EventKey ?? '');
        
        // 传递EventKey用于处理带场景值的关注
        $this->handleSubscribe($openid, $eventKey);

        $reply = WechatAutoReply::where('keyword', 'subscribe')->where('status', 1)->find();
        if ($reply) {
            return $this->createReplyFromModel($postObj, $reply);
        }

        return $this->createReply($postObj, 'text', '感谢您的关注！');
    }

    protected function handleUnsubscribeEvent($postObj): void
    {
        $openid = trim($postObj->FromUserName);
        try {
            $user = \app\modules\wechat\model\WechatUser::where('openid', $openid)->find();
            if ($user) {
                $user->status = 0;
                $user->unsubscribe_time = date('Y-m-d H:i:s');
                $user->save();
            }
        } catch (\Exception $e) {
            Log::error('Wechat Unsubscribe Error: ' . $e->getMessage());
        }
    }

    protected function handleClickEvent($postObj): string
    {
        $eventKey = trim((string)($postObj->EventKey ?? ''));
        return $this->matchKeyword($eventKey, $postObj);
    }

    protected function matchKeyword(string $keyword, $postObj): string
    {
        $exactMatch = WechatAutoReply::where('keyword', $keyword)
            ->where('match_type', 0)
            ->where('status', 1)
            ->find();

        if ($exactMatch) {
            return $this->createReplyFromModel($postObj, $exactMatch);
        }

        $fuzzyReplies = WechatAutoReply::where('match_type', 1)
            ->where('status', 1)
            ->select();

        foreach ($fuzzyReplies as $reply) {
            if (strpos($keyword, $reply->keyword) !== false) {
                return $this->createReplyFromModel($postObj, $reply);
            }
        }

        $defaultReply = WechatAutoReply::where('keyword', 'default')
            ->where('status', 1)
            ->find();

        if ($defaultReply) {
            return $this->createReplyFromModel($postObj, $defaultReply);
        }

        return '';
    }

    protected function getDefaultReply($postObj = null): string
    {
        $defaultReply = WechatAutoReply::where('keyword', 'default')
            ->where('status', 1)
            ->find();

        if ($defaultReply && $postObj) {
            return $this->createReplyFromModel($postObj, $defaultReply);
        }

        return '';
    }

    protected function createReplyFromModel($postObj, WechatAutoReply $reply): string
    {
        $replyType = $reply->reply_type;
        $replyContent = $reply->reply_content;
        $mediaId = $reply->media_id ?? '';

        if ($replyType === 'news' || (!empty($reply->link_type) && !empty($reply->link_id))) {
            $newsItems = $this->buildNewsItems($reply);
            if (!empty($newsItems)) {
                return $this->createNewsReply(
                    $postObj->FromUserName,
                    $postObj->ToUserName,
                    time(),
                    $newsItems
                );
            }
        }

        if ($replyType === 'image' && !empty($mediaId)) {
            return $this->createImageReply(
                $postObj->FromUserName,
                $postObj->ToUserName,
                time(),
                $mediaId
            );
        }

        return $this->createReply($postObj, $replyType, $replyContent);
    }

    protected function buildNewsItems(WechatAutoReply $reply): array
    {
        $items = [];

        // 关联内容/单页
        if (!empty($reply->link_type) && !empty($reply->link_id)) {
            $linkedContent = $reply->getLinkedContent();
            if ($linkedContent) {
                $items[] = [
                    'title' => $linkedContent['title'] ?? $reply->reply_content,
                    'description' => $reply->reply_content ?: ($linkedContent['title'] ?? ''),
                    'picurl' => $linkedContent['thumb'] ?? '',
                    'url' => $linkedContent['url'] ?? ''
                ];
                return $items;
            }
        }

        // 自定义图文（JSON 格式存储在 reply_content 中）
        if ($reply->reply_type === 'news' && $reply->reply_content) {
            $customNews = json_decode($reply->reply_content, true);
            if (is_array($customNews) && !empty($customNews)) {
                // 支持单个图文或多图文数组
                if (isset($customNews['title'])) {
                    // 单条图文
                    $items[] = [
                        'title' => $customNews['title'] ?? '',
                        'description' => $customNews['description'] ?? '',
                        'picurl' => $customNews['thumb'] ?? '',
                        'url' => $customNews['url'] ?? ''
                    ];
                } elseif (is_array($customNews)) {
                    // 多条图文
                    foreach ($customNews as $newsItem) {
                        if (isset($newsItem['title'])) {
                            $items[] = [
                                'title' => $newsItem['title'] ?? '',
                                'description' => $newsItem['description'] ?? '',
                                'picurl' => $newsItem['thumb'] ?? '',
                                'url' => $newsItem['url'] ?? ''
                            ];
                        }
                    }
                }
                return $items;
            }

            // 兼容旧格式：纯文本作为标题
            $items[] = [
                'title' => $reply->reply_content,
                'description' => '',
                'picurl' => '',
                'url' => ''
            ];
        }

        return $items;
    }

    protected function createReply($postObj, string $type, string $content): string
    {
        $fromUsername = $postObj->FromUserName;
        $toUsername = $postObj->ToUserName;
        $time = time();

        switch ($type) {
            case 'text':
                return $this->createTextReply($fromUsername, $toUsername, $time, $content);
            case 'image':
                return $this->createImageReply($fromUsername, $toUsername, $time, $content);
            default:
                return $this->createTextReply($fromUsername, $toUsername, $time, $content);
        }
    }

    protected function createTextReply(string $fromUsername, string $toUsername, int $time, string $content): string
    {
        $textTpl = <<<XML
<xml>
<ToUserName><![CDATA[%s]]></ToUserName>
<FromUserName><![CDATA[%s]]></FromUserName>
<CreateTime>%s</CreateTime>
<MsgType><![CDATA[text]]></MsgType>
<Content><![CDATA[%s]]></Content>
<FuncFlag>0</FuncFlag>
</xml>
XML;

        return sprintf($textTpl, $fromUsername, $toUsername, $time, $content);
    }

    protected function createImageReply(string $fromUsername, string $toUsername, int $time, string $mediaId): string
    {
        $textTpl = <<<XML
<xml>
<ToUserName><![CDATA[%s]]></ToUserName>
<FromUserName><![CDATA[%s]]></FromUserName>
<CreateTime>%s</CreateTime>
<MsgType><![CDATA[image]]></MsgType>
<Image>
<MediaId><![CDATA[%s]]></MediaId>
</Image>
</xml>
XML;

        return sprintf($textTpl, $fromUsername, $toUsername, $time, $mediaId);
    }

    protected function createNewsReply(string $fromUsername, string $toUsername, int $time, array $items): string
    {
        $itemXml = '';
        foreach ($items as $item) {
            $itemXml .= <<<ITEM
<item>
<Title><![CDATA[{$item['title']}]]></Title>
<Description><![CDATA[{$item['description']}]]></Description>
<PicUrl><![CDATA[{$item['picurl']}]]></PicUrl>
<Url><![CDATA[{$item['url']}]]></Url>
</item>

ITEM;
        }

        $count = count($items);
        $xml = <<<XML
<xml>
<ToUserName><![CDATA[{$fromUsername}]]></ToUserName>
<FromUserName><![CDATA[{$toUsername}]]></FromUserName>
<CreateTime>{$time}</CreateTime>
<MsgType><![CDATA[news]]></MsgType>
<ArticleCount>{$count}</ArticleCount>
<Articles>
{$itemXml}</Articles>
</xml>
XML;

        return $xml;
    }

    protected function saveWechatUser(array $userInfo, $qrScene = '', $qrSceneStr = ''): void
    {
        $openid = $userInfo['openid'] ?? '';
        if (empty($openid)) {
            return;
        }

        $exists = \app\modules\wechat\model\WechatUser::where('openid', $openid)->find();

        $nickname = $userInfo['nickname'] ?? '';
        if (empty($nickname)) {
            $nickname = '微信用户_' . substr($openid, 0, 6);
        }

        $data = [
            'openid' => $openid,
            'unionid' => $userInfo['unionid'] ?? '',
            'nickname' => $nickname,
            'sex' => $userInfo['sex'] ?? 0,
            'city' => $userInfo['city'] ?? '',
            'country' => $userInfo['country'] ?? '',
            'province' => $userInfo['province'] ?? '',
            'language' => $userInfo['language'] ?? '',
            'headimgurl' => $userInfo['headimgurl'] ?? '',
            'subscribe_time' => date('Y-m-d H:i:s', $userInfo['subscribe_time'] ?? time()),
            'subscribe_scene' => $userInfo['subscribe_scene'] ?? '',
            'status' => 1,
            'tagid_list' => is_array($userInfo['tagid_list'] ?? '') ? implode(',', $userInfo['tagid_list']) : ($userInfo['tagid_list'] ?? ''),
        ];

        // 处理场景值（带场景值关注或扫码）
        if ($qrScene !== '') {
            $data['qr_scene'] = $qrScene;
        }
        if ($qrSceneStr !== '') {
            $data['qr_scene_str'] = $qrSceneStr;
        }

        if ($exists) {
            $exists->save($data);
        } else {
            \app\modules\wechat\model\WechatUser::create($data);
        }
    }

    public function list()
    {
        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 10);
            $keyword = request()->get('keyword', '');
            $type = request()->get('type', '');

            // 复用查询条件，避免重复构建
            $query = Db::name('wechat_message')
                ->when($keyword, function ($q) use ($keyword) {
                    $q->whereLike('content', '%' . $keyword . '%');
                })
                ->when($type, function ($q) use ($type) {
                    $q->where('msg_type', $type);
                });

            $total = (clone $query)->count();

            $list = $query->order('id', 'desc')
                ->page($page, $limit)
                ->select()
                ->toArray();

            foreach ($list as &$item) {
                $item['type'] = $item['msg_type'];
                $item['from_username'] = $item['from_username'] ?? '';
                $item['content'] = $item['content'] ?? '';
            }

            return $this->success([
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'limit' => $limit
            ]);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 客服消息回复
     * 通过微信客服消息接口向用户发送回复内容
     */
    public function reply()
    {
        try {
            $openid = request()->post('openid', '');
            $msgType = request()->post('msg_type', 'text');
            $content = request()->post('content', '');
            $mediaId = request()->post('media_id', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($content) && empty($mediaId)) {
                return $this->error('回复内容不能为空');
            }

            // 构建客服消息数据
            $msgData = [];
            switch ($msgType) {
                case 'text':
                    $msgData = ['text' => ['content' => $content]];
                    break;
                case 'image':
                    if (empty($mediaId)) {
                        return $this->error('图片素材的media_id不能为空');
                    }
                    $msgData = ['image' => ['media_id' => $mediaId]];
                    break;
                case 'voice':
                    if (empty($mediaId)) {
                        return $this->error('语音素材的media_id不能为空');
                    }
                    $msgData = ['voice' => ['media_id' => $mediaId]];
                    break;
                case 'video':
                    if (empty($mediaId)) {
                        return $this->error('视频素材的media_id不能为空');
                    }
                    $msgData = ['video' => [
                        'media_id' => $mediaId,
                        'title' => request()->post('title', ''),
                        'description' => request()->post('description', ''),
                    ]];
                    break;
                case 'music':
                    $msgData = ['music' => [
                        'title' => request()->post('title', ''),
                        'description' => request()->post('description', ''),
                        'musicurl' => request()->post('musicurl', ''),
                        'hqmusicurl' => request()->post('hqmusicurl', ''),
                        'thumb_media_id' => request()->post('thumb_media_id', ''),
                    ]];
                    break;
                case 'news':
                    // 图文消息需要 articles 数组
                    $articles = request()->post('articles', []);
                    if (empty($articles)) {
                        return $this->error('图文消息的articles不能为空');
                    }
                    $msgData = ['news' => ['articles' => $articles]];
                    break;
                default:
                    return $this->error('不支持的消息类型: ' . $msgType);
            }

            // 发送客服消息
            $result = WechatApi::getInstance()->sendCustomMessage($openid, $msgType, $msgData);

            if ($result['errcode'] === 0) {
                // 记录回复消息到数据库
                Db::name('wechat_message')->insert([
                    'openid' => $openid,
                    'from_username' => $this->appid,
                    'to_username' => $openid,
                    'msg_type' => 'reply_' . $msgType,
                    'content' => $content ?: '[客服消息]',
                    'media_id' => $mediaId,
                    'status' => 1,
                    'create_time' => date('Y-m-d H:i:s'),
                    'update_time' => date('Y-m-d H:i:s'),
                ]);

                return $this->success(null, '回复成功');
            }

            return $this->error('回复失败: ' . ($result['errmsg'] ?? '未知错误'));
        } catch (\Exception $e) {
            Log::error('客服回复异常: ' . $e->getMessage());
            return $this->error('回复失败: ' . $e->getMessage());
        }
    }
}
