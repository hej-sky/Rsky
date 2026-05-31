<?php

namespace app\modules\wechat\controller;

use app\model\Config as ConfigModel;
use app\modules\wechat\model\WechatAutoReply;
use think\facade\Db;
use think\facade\Log;
use think\facade\Cache;
use think\facade\Request;

class WechatMessageController extends \app\controller\BaseController
{
    protected $token;
    protected $appid;
    protected $appsecret;
    protected $encodingAesKey;

    public function __construct()
    {
        $this->token = ConfigModel::getValue('wechat_token', '');
        $this->appid = ConfigModel::getValue('wechat_appid', '');
        $this->appsecret = ConfigModel::getValue('wechat_appsecret', '');
        $this->encodingAesKey = ConfigModel::getValue('wechat_aes_key', '');
    }

    public function index()
    {
        if (isset($_GET['echostr'])) {
            $this->valid();
        } else {
            $this->responseMsg();
        }
    }

    protected function valid()
    {
        $echoStr = $_GET['echostr'];
        if ($this->checkSignature()) {
            echo $echoStr;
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

        $tmpArr = [$this->token, $timestamp, $nonce];
        sort($tmpArr, SORT_STRING);
        $tmpStr = implode($tmpArr);
        $tmpStr = sha1($tmpStr);

        return $tmpStr === $signature;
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
        $this->handleSubscribe($openid);
        
        $this->saveMessage($postObj, $msgType);

        switch ($msgType) {
            case 'text':
                $result = $this->handleText($postObj);
                break;
            case 'image':
                $result = $this->handleImage($postObj);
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
    
    protected function saveMessage($postObj, string $msgType): void
    {
        try {
            $data = [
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
                case 'event':
                    $event = trim($postObj->Event ?? '');
                    $data['content'] = '事件: ' . $event;
                    if ($event === 'CLICK') {
                        $data['content'] .= ' | 按钮KEY: ' . trim($postObj->EventKey ?? '');
                    } elseif ($event === 'VIEW') {
                        $data['content'] .= ' | 链接: ' . trim($postObj->EventKey ?? '');
                    }
                    break;
            }
            
            Db::name('wechat_message')->insert($data);
            Log::info('Message saved: ' . json_encode($data, JSON_UNESCAPED_UNICODE));
        } catch (\Exception $e) {
            Log::error('Save message failed: ' . $e->getMessage());
        }
    }

    protected function handleSubscribe(string $openid): void
    {
        try {
            $userInfo = $this->getWechatUserInfo($openid);
            if ($userInfo) {
                $this->saveWechatUser($userInfo);
            }
        } catch (\Exception $e) {
            Log::error('Wechat Subscribe Error: ' . $e->getMessage());
        }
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

    protected function handleEvent($postObj): string
    {
        $event = strtolower($postObj->Event);

        switch ($event) {
            case 'subscribe':
                return $this->handleSubscribeEvent($postObj);
            case 'unsubscribe':
                $this->handleUnsubscribeEvent($postObj);
                return '';
            case 'click':
                return $this->handleClickEvent($postObj);
            default:
                return '';
        }
    }

    protected function handleSubscribeEvent($postObj): string
    {
        $openid = trim($postObj->FromUserName);
        $this->handleSubscribe($openid);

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
        $eventKey = trim($postObj->EventKey);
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

        return $this->createReply($postObj, $replyType, $replyContent);
    }

    protected function buildNewsItems(WechatAutoReply $reply): array
    {
        $items = [];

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

        if ($reply->reply_type === 'news' && $reply->reply_content) {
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

    protected function getWechatUserInfo(string $openid): ?array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return null;
        }

        $url = sprintf(
            'https://api.weixin.qq.com/cgi-bin/user/info?access_token=%s&openid=%s&lang=zh_CN',
            $accessToken,
            $openid
        );

        $response = @file_get_contents($url);
        if (!$response) {
            return null;
        }

        $data = json_decode($response, true);
        if (isset($data['errcode']) && $data['errcode'] !== 0) {
            return null;
        }

        return $data;
    }

    protected function getAccessToken(): ?string
    {
        $cacheKey = 'wechat_access_token';
        $token = Cache::get($cacheKey);

        if ($token) {
            return $token;
        }

        $url = sprintf(
            'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=%s&secret=%s',
            $this->appid,
            $this->appsecret
        );

        $response = @file_get_contents($url);
        if (!$response) {
            return null;
        }

        $data = json_decode($response, true);
        if (isset($data['access_token'])) {
            $token = $data['access_token'];
            $expiresIn = $data['expires_in'] ?? 7200;
            Cache::set($cacheKey, $token, $expiresIn - 300);
            return $token;
        }

        return null;
    }

    protected function saveWechatUser(array $userInfo): void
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
            'status' => 1,
            'tagid_list' => is_array($userInfo['tagid_list'] ?? '') ? implode(',', $userInfo['tagid_list']) : ($userInfo['tagid_list'] ?? ''),
        ];

        if ($exists) {
            $exists->save($data);
        } else {
            \app\modules\wechat\model\WechatUser::create($data);
        }
    }

    public function list()
    {
        try {
            $page = Request::get('page', 1);
            $limit = Request::get('limit', 10);
            $keyword = Request::get('keyword', '');
            $type = Request::get('type', '');

            $query = Db::name('wechat_message');
            if ($keyword) {
                $query = $query->whereLike('content', '%' . $keyword . '%');
            }
            if ($type) {
                $query = $query->where('msg_type', $type);
            }

            $total = Db::name('wechat_message')
                ->when($keyword, function ($q) use ($keyword) {
                    $q->whereLike('content', '%' . $keyword . '%');
                })
                ->when($type, function ($q) use ($type) {
                    $q->where('msg_type', $type);
                })
                ->count();

            $list = Db::name('wechat_message')
                ->when($keyword, function ($q) use ($keyword) {
                    $q->whereLike('content', '%' . $keyword . '%');
                })
                ->when($type, function ($q) use ($type) {
                    $q->where('msg_type', $type);
                })
                ->order('id', 'desc')
                ->page($page, $limit)
                ->select();

            $list = $list->toArray();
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

    public function reply()
    {
        try {
            $data = Request::post();
            return $this->success($data, '回复成功');
        } catch (\Exception $e) {
            return $this->error('回复失败: ' . $e->getMessage());
        }
    }
}
