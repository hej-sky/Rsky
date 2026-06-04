<?php
/**
 * 微信消息加解密与路由跳转测试脚本
 * 独立运行，不依赖ThinkPHP框架
 *
 * 使用方法: php test_wechat_message.php
 *
 * 包含测试用例：
 * 1. 签名验证
 * 2. AES消息加解密
 * 3. XML消息解析
 * 4. 关注事件处理
 * 5. 扫码事件处理
 * 6. 菜单点击事件
 * 7. 消息类型识别
 * 8. 路由匹配验证
 */

// ==================== 输出辅助函数 ====================

function printSuccess(string $msg): void
{
    echo "\033[32m✓ $msg\033[0m\n";
}

function printFail(string $msg): void
{
    echo "\033[31m✗ $msg\033[0m\n";
}

function printSection(string $title): void
{
    echo "\n\033[1;33m=== $title ===\033[0m\n";
}

function printInfo(string $msg): void
{
    echo "\033[36m  ℹ $msg\033[0m\n";
}

// ==================== 全局测试统计 ====================
$testResults = ['total' => 0, 'passed' => 0, 'failed' => 0];

function runTest(string $name, callable $testFn, array &$results): void
{
    $results['total']++;
    try {
        $result = $testFn();
        if ($result === true) {
            $results['passed']++;
            printSuccess($name);
        } else {
            $results['failed']++;
            printFail("$name - 返回: " . var_export($result, true));
        }
    } catch (Throwable $e) {
        $results['failed']++;
        printFail("$name - 异常: {$e->getMessage()}");
    }
}

// ==================== 微信加密工具类 ====================

/**
 * 微信消息加密解密类
 * 基于微信官方规范: AES-256-CBC, IV = key前16字节, PKCS7 Padding
 */
class WechatCrypt
{
    private string $aesKey;
    private string $token;
    private string $appId;

    public function __construct(string $token, string $encodingAesKey, string $appId)
    {
        $this->token = $token;
        $this->appId = $appId;
        $this->aesKey = base64_decode($encodingAesKey . '=');
    }

    /**
     * 验证签名
     */
    public function verifySignature(string $signature, string $timestamp, string $nonce): bool
    {
        $tmpArr = [$this->token, $timestamp, $nonce];
        sort($tmpArr, SORT_STRING);
        $tmpStr = implode($tmpArr);
        $tmpStr = sha1($tmpStr);

        return hash_equals($tmpStr, $signature);
    }

    /**
     * AES 加密
     */
    public function encrypt(string $text): string
    {
        // PKCS7 Padding
        $blockSize = 32;
        $text = $this->getRandomStr(16) . pack('N', strlen($text)) . $text . $this->appId;
        $amount = $blockSize - (strlen($text) % $blockSize);
        $text .= str_repeat(chr($amount), $amount);

        $iv = substr($this->aesKey, 0, 16);
        $encrypted = openssl_encrypt($text, 'AES-256-CBC', $this->aesKey, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

        if ($encrypted === false) {
            throw new RuntimeException('AES encryption failed');
        }

        return base64_encode($encrypted);
    }

    /**
     * AES 解密
     */
    public function decrypt(string $encrypted): string
    {
        $iv = substr($this->aesKey, 0, 16);
        $decrypted = openssl_decrypt(base64_decode($encrypted), 'AES-256-CBC', $this->aesKey, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

        if ($decrypted === false) {
            throw new RuntimeException('AES decryption failed');
        }

        // Remove PKCS7 padding
        $pad = ord(substr($decrypted, -1));
        if ($pad < 1 || $pad > 32) {
            throw new RuntimeException('Invalid PKCS7 padding');
        }
        $decrypted = substr($decrypted, 0, -$pad);

        // Remove random string (16 bytes) + content length (4 bytes)
        $contentLen = unpack('N', substr($decrypted, 16, 4))[1];
        $content = substr($decrypted, 20, $contentLen);
        $appIdFromMsg = substr($decrypted, 20 + $contentLen);

        if ($appIdFromMsg !== $this->appId) {
            throw new RuntimeException("AppId mismatch: expected {$this->appId}, got $appIdFromMsg");
        }

        return $content;
    }

    /**
     * 生成16位随机字符串
     */
    private function getRandomStr(int $length): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            $str .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $str;
    }
}

// ==================== 路由匹配工具类 ====================

/**
 * 简易路由匹配器
 * 模拟 ThinkPHP 路由规则
 */
class RouteMatcher
{
    private array $routes = [];

    public function addRule(string $pattern, string $target): void
    {
        $this->routes[] = ['pattern' => $pattern, 'target' => $target];
    }

    public function match(string $url): ?array
    {
        foreach ($this->routes as $route) {
            // 将 ThinkPHP 风格路由转换为正则
            $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route['pattern']);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $url, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return ['target' => $route['target'], 'params' => $params];
            }
        }
        return null;
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}

// ==================== 测试1: 签名验证 ====================

printSection('测试 1: 签名验证');

runTest('有效签名验证通过', function () {
    $token = 'weixin_token_2024';
    $timestamp = '1700000000';
    $nonce = 'abc123xyz';

    // 计算正确签名
    $tmpArr = [$token, $timestamp, $nonce];
    sort($tmpArr, SORT_STRING);
    $correctSignature = sha1(implode($tmpArr));

    $crypt = new WechatCrypt($token, 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq', 'wx1234567890abcdef');
    return $crypt->verifySignature($correctSignature, $timestamp, $nonce);
}, $testResults);

runTest('无效签名验证失败', function () {
    $crypt = new WechatCrypt('my_token', 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq', 'wx1234567890abcdef');
    return !$crypt->verifySignature('invalid_signature_abc123', '1700000000', 'abc123xyz');
}, $testResults);

runTest('签名算法与微信官方一致', function () {
    $token = 'testtoken';
    $timestamp = '1234567890';
    $nonce = 'abcdef';

    $tmpArr = [$token, $timestamp, $nonce];
    sort($tmpArr, SORT_STRING);
    $expected = sha1(implode($tmpArr));

    $crypt = new WechatCrypt($token, 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq', 'wx1234567890abcdef');
    return $crypt->verifySignature($expected, $timestamp, $nonce);
}, $testResults);

// ==================== 测试2: AES消息加解密 ====================

printSection('测试 2: AES消息加解密');

runTest('加密后能成功解密', function () {
    $token = 'test_token';
    $aesKey = 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq';
    $appId = 'wx1234567890abcdef';

    $crypt = new WechatCrypt($token, $aesKey, $appId);
    $original = 'Hello WeChat World!';

    $encrypted = $crypt->encrypt($original);
    $decrypted = $crypt->decrypt($encrypted);

    return $decrypted === $original;
}, $testResults);

runTest('加密内容包含中文', function () {
    $token = 'test_token';
    $aesKey = 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq';
    $appId = 'wx1234567890abcdef';

    $crypt = new WechatCrypt($token, $aesKey, $appId);
    $original = '你好，微信世界！这是一条中文测试消息。';

    $encrypted = $crypt->encrypt($original);
    $decrypted = $crypt->decrypt($encrypted);

    return $decrypted === $original;
}, $testResults);

runTest('加密内容包含XML消息', function () {
    $token = 'test_token';
    $aesKey = 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq';
    $appId = 'wx1234567890abcdef';

    $crypt = new WechatCrypt($token, $aesKey, $appId);
    $original = '<xml><ToUserName><![CDATA[gh_123456]]></ToUserName><FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName><CreateTime>1700000000</CreateTime><MsgType><![CDATA[text]]></MsgType><Content><![CDATA[测试消息]]></Content></xml>';

    $encrypted = $crypt->encrypt($original);
    $decrypted = $crypt->decrypt($encrypted);

    return $decrypted === $original;
}, $testResults);

runTest('加密输出为Base64编码', function () {
    $token = 'test_token';
    $aesKey = 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq';
    $appId = 'wx1234567890abcdef';

    $crypt = new WechatCrypt($token, $aesKey, $appId);
    $encrypted = $crypt->encrypt('test');

    // Base64 应该只包含特定字符
    return preg_match('/^[A-Za-z0-9+\/=]+$/', $encrypted) === 1;
}, $testResults);

runTest('多次加密输出不同（包含随机串）', function () {
    $token = 'test_token';
    $aesKey = 'rIPxBQ7x43yZ7f2B1pLqm8K7d6P3vX9cR2nM5tG8hWq';
    $appId = 'wx1234567890abcdef';

    $crypt = new WechatCrypt($token, $aesKey, $appId);
    $e1 = $crypt->encrypt('same content');
    $e2 = $crypt->encrypt('same content');

    // 由于包含随机字符串，相同内容加密后应该不同
    return $e1 !== $e2;
}, $testResults);

// ==================== 测试3: XML消息解析 ====================

printSection('测试 3: XML消息解析');

runTest('解析文本消息', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[text]]></MsgType>
<Content><![CDATA[你好]]></Content>
<MsgId>1234567890</MsgId>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'text'
        && (string)$obj->FromUserName === 'oAbCdEfGhIjK'
        && (string)$obj->Content === '你好';
}, $testResults);

runTest('解析图片消息', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[image]]></MsgType>
<PicUrl><![CDATA[https://example.com/image.jpg]]></PicUrl>
<MediaId><![CDATA[media_id_123]]></MediaId>
<MsgId>1234567890</MsgId>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'image'
        && (string)$obj->PicUrl === 'https://example.com/image.jpg'
        && (string)$obj->MediaId === 'media_id_123';
}, $testResults);

runTest('解析语音消息', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[voice]]></MsgType>
<MediaId><![CDATA[voice_media_id]]></MediaId>
<Format><![CDATA[amr]]></Format>
<Recognition><![CDATA[你好微信]]></Recognition>
<MsgId>1234567890</MsgId>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'voice'
        && (string)$obj->Format === 'amr'
        && (string)$obj->Recognition === '你好微信';
}, $testResults);

runTest('解析视频消息', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[video]]></MsgType>
<MediaId><![CDATA[video_media_id]]></MediaId>
<ThumbMediaId><![CDATA[thumb_media_id]]></ThumbMediaId>
<Description><![CDATA[这是一个视频]]></Description>
<MsgId>1234567890</MsgId>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'video'
        && (string)$obj->ThumbMediaId === 'thumb_media_id'
        && (string)$obj->Description === '这是一个视频';
}, $testResults);

runTest('解析链接消息', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[link]]></MsgType>
<Title><![CDATA[文章标题]]></Title>
<Description><![CDATA[文章描述]]></Description>
<Url><![CDATA[https://example.com/article]]></Url>
<MsgId>1234567890</MsgId>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'link'
        && (string)$obj->Title === '文章标题'
        && (string)$obj->Url === 'https://example.com/article';
}, $testResults);

// ==================== 测试4: 关注事件处理 ====================

printSection('测试 4: 关注事件处理');

runTest('解析关注事件XML', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[subscribe]]></Event>
<EventKey><![CDATA[]]></EventKey>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'event'
        && strtolower((string)$obj->Event) === 'subscribe';
}, $testResults);

runTest('解析带场景值的关注事件', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[subscribe]]></Event>
<EventKey><![CDATA[qrscene_123456]]></EventKey>
<Ticket><![CDATA[ticket_value]]></Ticket>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    $eventKey = (string)$obj->EventKey;

    // 验证 qrscene_ 前缀处理
    if (str_starts_with($eventKey, 'qrscene_')) {
        $sceneStr = substr($eventKey, 8);
        $scene = (int)$sceneStr;
        return $scene === 123456 && $sceneStr === '123456';
    }

    return false;
}, $testResults);

runTest('关注事件场景值为字符串', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[subscribe]]></Event>
<EventKey><![CDATA[qrscene_abc_campaign]]></EventKey>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    $eventKey = (string)$obj->EventKey;

    if (str_starts_with($eventKey, 'qrscene_')) {
        $sceneStr = substr($eventKey, 8);
        return $sceneStr === 'abc_campaign';
    }

    return false;
}, $testResults);

// ==================== 测试5: 扫码事件处理 ====================

printSection('测试 5: 扫码事件处理');

runTest('解析扫码事件XML', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[SCAN]]></Event>
<EventKey><![CDATA[123456]]></EventKey>
<Ticket><![CDATA[ticket_value]]></Ticket>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'event'
        && strtolower((string)$obj->Event) === 'scan'
        && (string)$obj->EventKey === '123456';
}, $testResults);

runTest('扫码事件提取场景值', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[SCAN]]></Event>
<EventKey><![CDATA[abc_promotion]]></EventKey>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    $eventKey = trim((string)$obj->EventKey);

    // 模拟 WechatMessageController::handleScanEvent 逻辑
    $qrScene = (int)$eventKey;
    $qrSceneStr = $eventKey;

    return $qrSceneStr === 'abc_promotion';
}, $testResults);

// ==================== 测试6: 菜单点击事件 ====================

printSection('测试 6: 菜单点击事件');

runTest('解析菜单点击事件XML', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[CLICK]]></Event>
<EventKey><![CDATA[MENU_ABOUT]]></EventKey>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'event'
        && strtolower((string)$obj->Event) === 'click'
        && (string)$obj->EventKey === 'MENU_ABOUT';
}, $testResults);

runTest('菜单点击事件提取EventKey', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[CLICK]]></Event>
<EventKey><![CDATA[V1001_TODAY_MUSIC]]></EventKey>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    $eventKey = trim((string)$obj->EventKey);

    // 模拟 WechatMessageController::handleClickEvent 逻辑
    return $eventKey === 'V1001_TODAY_MUSIC';
}, $testResults);

runTest('解析VIEW类型菜单事件', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[VIEW]]></Event>
<EventKey><![CDATA[https://example.com/page]]></EventKey>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$obj) {
        return false;
    }

    return (string)$obj->MsgType === 'event'
        && strtolower((string)$obj->Event) === 'view'
        && (string)$obj->EventKey === 'https://example.com/page';
}, $testResults);

// ==================== 测试7: 消息类型识别 ====================

printSection('测试 7: 消息类型识别');

$validTypes = ['text', 'image', 'voice', 'video', 'shortvideo', 'location', 'link', 'event'];
foreach ($validTypes as $type) {
    runTest("识别消息类型: $type", function () use ($type) {
        $content = '';
        switch ($type) {
            case 'text': $content = '<Content><![CDATA[hello]]></Content>'; break;
            case 'image': $content = '<MediaId><![CDATA[media_123]]></MediaId>'; break;
            case 'voice': $content = '<Format><![CDATA[amr]]></Format>'; break;
            case 'video': $content = '<ThumbMediaId><![CDATA[thumb_123]]></ThumbMediaId>'; break;
            case 'shortvideo': $content = '<ThumbMediaId><![CDATA[thumb_123]]></ThumbMediaId>'; break;
            case 'location': $content = '<Location_X><![CDATA[39.9042]]></Location_X>'; break;
            case 'link': $content = '<Url><![CDATA[https://example.com]]></Url>'; break;
            case 'event': $content = '<Event><![CDATA[subscribe]]></Event>'; break;
        }

        $xml = "<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[{$type}]]></MsgType>
{$content}
</xml>";

        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
        return $obj && (string)$obj->MsgType === $type;
    }, $testResults);
}

runTest('识别未知消息类型', function () {
    $xml = <<<XML
<xml>
<ToUserName><![CDATA[gh_123456]]></ToUserName>
<FromUserName><![CDATA[oAbCdEfGhIjK]]></FromUserName>
<CreateTime>1700000000</CreateTime>
<MsgType><![CDATA[unknown_type]]></MsgType>
</xml>
XML;

    $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    $msgType = $obj ? (string)$obj->MsgType : '';

    // 未知类型不在标准列表中
    return !in_array($msgType, ['text', 'image', 'voice', 'video', 'event', 'link', 'location']);
}, $testResults);

// ==================== 测试8: 路由匹配验证 ====================

printSection('测试 8: 路由匹配验证');

runTest('基础路由匹配', function () {
    $matcher = new RouteMatcher();
    $matcher->addRule('/wechat/message', 'wechat/WechatMessage/index');

    $result = $matcher->match('/wechat/message');

    return $result !== null && $result['target'] === 'wechat/WechatMessage/index';
}, $testResults);

runTest('带参数路由匹配', function () {
    $matcher = new RouteMatcher();
    $matcher->addRule('/wechat/message/{id}', 'wechat/WechatMessage/detail');

    $result = $matcher->match('/wechat/message/12345');

    return $result !== null
        && $result['target'] === 'wechat/WechatMessage/detail'
        && ($result['params']['id'] ?? null) === '12345';
}, $testResults);

runTest('多参数路由匹配', function () {
    $matcher = new RouteMatcher();
    $matcher->addRule('/wechat/{module}/{action}/{id}', 'wechat/dynamic');

    $result = $matcher->match('/wechat/message/detail/999');

    return $result !== null
        && ($result['params']['module'] ?? null) === 'message'
        && ($result['params']['action'] ?? null) === 'detail'
        && ($result['params']['id'] ?? null) === '999';
}, $testResults);

runTest('路由匹配顺序（优先精确匹配）', function () {
    $matcher = new RouteMatcher();
    $matcher->addRule('/wechat/message/subscribe', 'wechat/WechatMessage/subscribe');
    $matcher->addRule('/wechat/message/{action}', 'wechat/WechatMessage/dynamic');

    // 应该匹配第一个精确规则
    $result = $matcher->match('/wechat/message/subscribe');

    return $result !== null
        && $result['target'] === 'wechat/WechatMessage/subscribe';
}, $testResults);

runTest('不匹配的路由返回null', function () {
    $matcher = new RouteMatcher();
    $matcher->addRule('/wechat/message', 'wechat/WechatMessage/index');

    $result = $matcher->match('/nonexistent/path');

    return $result === null;
}, $testResults);

runTest('模拟 ThinkPHP 路由规则', function () {
    $matcher = new RouteMatcher();
    // 模拟项目中实际的路由规则
    $matcher->addRule('/wechat/message/index', 'wechat/WechatMessage/index');
    $matcher->addRule('/wechat/message/list', 'wechat/WechatMessage/list');
    $matcher->addRule('/wechat/message/reply', 'wechat/WechatMessage/reply');
    $matcher->addRule('/wechat/user/{openid}', 'wechat/WechatUser/detail');
    $matcher->addRule('/wechat/scene/{id}', 'wechat/WechatScene/detail');

    $tests = [
        ['/wechat/message/index', 'wechat/WechatMessage/index'],
        ['/wechat/message/list', 'wechat/WechatMessage/list'],
        ['/wechat/message/reply', 'wechat/WechatMessage/reply'],
        ['/wechat/user/oAbCdEfGhIjK', 'wechat/WechatUser/detail'],
        ['/wechat/scene/123', 'wechat/WechatScene/detail'],
    ];

    foreach ($tests as [$url, $expected]) {
        $result = $matcher->match($url);
        if ($result === null || $result['target'] !== $expected) {
            return false;
        }
    }

    return true;
}, $testResults);

// ==================== 总结 ====================

printSection('测试总结');
$total = $testResults['total'];
$passed = $testResults['passed'];
$failed = $testResults['failed'];

$passRate = $total > 0 ? round(($passed / $total) * 100, 1) : 0;

echo "\n";
echo "  总测试数: \033[1m{$total}\033[0m\n";
echo "  通过:     \033[32m{$passed}\033[0m\n";
echo "  失败:     \033[31m{$failed}\033[0m\n";
echo "  通过率:   \033[1;33m{$passRate}%\033[0m\n";

if ($failed === 0) {
    echo "\n  \033[32m🎉 所有测试通过！\033[0m\n\n";
} else {
    echo "\n  \033[31m⚠ 有 {$failed} 个测试失败，请检查上方详情。\033[0m\n\n";
}

exit($failed > 0 ? 1 : 0);
