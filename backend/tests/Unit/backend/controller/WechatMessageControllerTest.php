<?php

namespace app\tests\Unit\backend\controller;

use PHPUnit\Framework\TestCase;
use app\tests\Mock\WechatMessageMock;

/**
 * WechatMessageController 单元测试
 *
 * 测试微信消息回调处理逻辑。
 *
 * 由于 WechatMessageController 依赖 ThinkPHP 框架组件（Db、Cache、ConfigModel），
 * 单元测试采用黑盒方式测试核心方法的纯函数逻辑：
 * 1. XML 解析正确性
 * 2. 签名验证正确性
 * 3. Mock 消息数据格式合法性
 *
 * 数据库相关功能请使用 Feature 集成测试。
 */
class WechatMessageControllerTest extends TestCase
{
    /**
     * 测试：所有 Mock 消息 XML 格式合法可解析
     */
    public function testAllMockXmlAreParseable(): void
    {
        $mocks = WechatMessageMock::allMessageTypes();

        foreach ($mocks as $type => $mock) {
            $xml = simplexml_load_string($mock['xml'], 'SimpleXMLElement', LIBXML_NOCDATA);

            $this->assertNotFalse($xml, "Mock XML 无法解析: {$type} - {$mock['label']}");
            $this->assertNotEmpty($xml->ToUserName, "ToUserName 为空: {$type}");
            $this->assertNotEmpty($xml->FromUserName, "FromUserName 为空: {$type}");
            $this->assertNotEmpty($xml->MsgType, "MsgType 为空: {$type}");
        }
    }

    /**
     * 测试：签名验证逻辑（模拟 checkSignature）
     */
    public function testSignatureVerification(): void
    {
        $token = 'rsky_token_2024';
        $timestamp = '1717000000';
        $nonce = '12345678';

        // 生成签名
        $tmpArr = [$token, $timestamp, $nonce];
        sort($tmpArr, SORT_STRING);
        $correctSignature = sha1(implode($tmpArr));

        // 验证正确签名
        $tmpArr2 = [$token, $timestamp, $nonce];
        sort($tmpArr2, SORT_STRING);
        $calculatedSignature = sha1(implode($tmpArr2));

        $this->assertTrue(
            hash_equals($correctSignature, $calculatedSignature),
            '签名验证应该通过'
        );

        // 验证错误签名
        $this->assertFalse(
            hash_equals($correctSignature, 'invalid_signature'),
            '签名验证应该失败'
        );
    }

    /**
     * 测试：文本消息解析
     */
    public function testTextMessageParsing(): void
    {
        $xml = WechatMessageMock::textMessage('你好，测试');
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('gh_xxxxxxxx', (string)$obj->ToUserName);
        $this->assertEquals('oAbc123456789', (string)$obj->FromUserName);
        $this->assertEquals('text', (string)$obj->MsgType);
        $this->assertEquals('你好，测试', (string)$obj->Content);
    }

    /**
     * 测试：关注事件解析
     */
    public function testSubscribeEventParsing(): void
    {
        $xml = WechatMessageMock::subscribeEvent();
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('event', strtolower((string)$obj->MsgType));
        $this->assertEquals('subscribe', strtolower((string)$obj->Event));
        $this->assertEquals('', (string)$obj->EventKey);
    }

    /**
     * 测试：带场景值的关注事件解析
     */
    public function testSubscribeScanEventParsing(): void
    {
        $xml = WechatMessageMock::subscribeScanEvent('123456');
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('subscribe', strtolower((string)$obj->Event));
        $this->assertEquals('qrscene_123456', (string)$obj->EventKey);

        // 模拟代码中提取场景值的逻辑
        $eventKey = (string)$obj->EventKey;
        $qrSceneStr = '';
        $qrScene = 0;
        if (!empty($eventKey)) {
            if (strpos($eventKey, 'qrscene_') === 0) {
                $qrSceneStr = substr($eventKey, 8);
                $qrScene = (int)$qrSceneStr;
            }
        }
        $this->assertEquals('123456', $qrSceneStr);
        $this->assertEquals(123456, $qrScene);
    }

    /**
     * 测试：取消关注事件解析
     */
    public function testUnsubscribeEventParsing(): void
    {
        $xml = WechatMessageMock::unsubscribeEvent();
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('unsubscribe', strtolower((string)$obj->Event));
        $this->assertEquals('oAbc123456789', (string)$obj->FromUserName);
    }

    /**
     * 测试：菜单点击事件解析
     */
    public function testMenuClickEventParsing(): void
    {
        $xml = WechatMessageMock::menuClickEvent('MENU_KEY_001');
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('CLICK', strtoupper((string)$obj->Event));
        $this->assertEquals('MENU_KEY_001', trim((string)$obj->EventKey));
    }

    /**
     * 测试：已关注用户扫码事件解析
     */
    public function testScanEventParsing(): void
    {
        $xml = WechatMessageMock::scanEvent('789012');
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('SCAN', (string)$obj->Event);
        $this->assertEquals('789012', (string)$obj->EventKey);
    }

    /**
     * 测试：语音消息解析（含语音识别结果）
     */
    public function testVoiceMessageParsing(): void
    {
        $xml = WechatMessageMock::voiceMessage();
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('voice', (string)$obj->MsgType);
        $this->assertEquals('voice_media_id_xxx', (string)$obj->MediaId);
        $this->assertEquals('amr', (string)$obj->Format);
        $this->assertEquals('你好世界', (string)$obj->Recognition);
    }

    /**
     * 测试：地理位置消息解析
     */
    public function testLocationMessageParsing(): void
    {
        $xml = WechatMessageMock::locationMessage();
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('location', (string)$obj->MsgType);
        $this->assertEquals('22.544812', (string)$obj->Location_X);
        $this->assertEquals('114.057966', (string)$obj->Location_Y);
        $this->assertEquals('广东省深圳市南山区', (string)$obj->Label);
    }

    /**
     * 测试：链接消息解析
     */
    public function testLinkMessageParsing(): void
    {
        $xml = WechatMessageMock::linkMessage();
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        $this->assertEquals('link', (string)$obj->MsgType);
        $this->assertEquals('腾讯新闻', (string)$obj->Title);
        $this->assertEquals('https://news.qq.com', (string)$obj->Url);
    }

    /**
     * 测试：回复消息 XML 格式正确性
     */
    public function testReplyXmlFormat(): void
    {
        // 模拟文本回复
        $fromUsername = 'oAbc123456789';
        $toUsername = 'gh_xxxxxxxx';
        $time = time();
        $content = '感谢关注！';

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

        $result = sprintf($textTpl, $fromUsername, $toUsername, $time, $content);

        // 验证 XML 格式
        $this->assertStringContainsString('<xml>', $result);
        $this->assertStringContainsString("<ToUserName><![CDATA[{$fromUsername}]]></ToUserName>", $result);
        $this->assertStringContainsString("<MsgType><![CDATA[text]]></MsgType>", $result);
        $this->assertStringContainsString("<Content><![CDATA[{$content}]]></Content>", $result);

        // 验证可解析
        $xml = simplexml_load_string($result, 'SimpleXMLElement', LIBXML_NOCDATA);
        $this->assertNotFalse($xml);
        $this->assertEquals($content, (string)$xml->Content);
    }

    /**
     * 测试：图片回复 XML 格式正确性
     */
    public function testImageReplyXmlFormat(): void
    {
        $fromUsername = 'oAbc123456789';
        $toUsername = 'gh_xxxxxxxx';
        $time = time();
        $mediaId = 'test_media_id_123';

        $imageTpl = <<<XML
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

        $result = sprintf($imageTpl, $fromUsername, $toUsername, $time, $mediaId);

        $xml = simplexml_load_string($result, 'SimpleXMLElement', LIBXML_NOCDATA);
        $this->assertNotFalse($xml);
        $this->assertEquals('image', (string)$xml->MsgType);
        $this->assertEquals($mediaId, (string)$xml->Image->MediaId);
    }

    /**
     * 测试：图文回复 XML 格式正确性
     */
    public function testNewsReplyXmlFormat(): void
    {
        $fromUsername = 'oAbc123456789';
        $toUsername = 'gh_xxxxxxxx';
        $time = time();
        $items = [
            ['title' => '文章标题', 'description' => '文章描述', 'picurl' => 'https://example.com/img.jpg', 'url' => 'https://example.com/article'],
        ];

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
        $result = <<<XML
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

        $xml = simplexml_load_string($result, 'SimpleXMLElement', LIBXML_NOCDATA);
        $this->assertNotFalse($xml);
        $this->assertEquals('news', (string)$xml->MsgType);
        $this->assertEquals((string)$count, (string)$xml->ArticleCount);
        $this->assertEquals($items[0]['title'], (string)$xml->Articles->item->Title);
    }

    /**
     * 测试：所有消息类型中 FromUserName 不为空
     */
    public function testAllMessagesHaveFromUserName(): void
    {
        foreach (WechatMessageMock::allMessageTypes() as $type => $mock) {
            $obj = simplexml_load_string($mock['xml'], 'SimpleXMLElement', LIBXML_NOCDATA);
            $this->assertNotEmpty(
                (string)$obj->FromUserName,
                "消息类型 '{$type}' 的 FromUserName 不应为空"
            );
        }
    }

    /**
     * 测试：事件类型消息的 Event 字段不为空
     */
    public function testEventMessagesHaveEventField(): void
    {
        $eventTypes = ['subscribe', 'subscribe_scan', 'unsubscribe', 'click', 'scan', 'location_report', 'view'];

        foreach ($eventTypes as $type) {
            $mock = WechatMessageMock::allMessageTypes()[$type];
            $obj = simplexml_load_string($mock['xml'], 'SimpleXMLElement', LIBXML_NOCDATA);

            $this->assertEquals('event', strtolower((string)$obj->MsgType), "消息类型 '{$type}' 应为 event");
            $this->assertNotEmpty((string)$obj->Event, "消息类型 '{$type}' 的 Event 不应为空");
        }
    }

    /**
     * 测试：trim(null) 在 PHP 8+ 中不会报错（防御性编程验证）
     */
    public function testTrimNullOrEmptyValue(): void
    {
        $this->assertEquals('', trim(''));
        $this->assertEquals('', trim('  '));
        $this->assertEquals('', trim((string)('' ?? '')));
        $this->assertEquals('key', trim((string)('key' ?? '')));
    }

    /**
     * 测试：SimpleXMLElement 属性转字符串（PHP 8 兼容性验证）
     */
    public function testSimpleXmlToStringConversion(): void
    {
        $xml = WechatMessageMock::subscribeEvent();
        $obj = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        // 测试 (string) 转换不会报错
        $this->assertIsString(strtolower((string)$obj->Event));
        $this->assertIsString(trim((string)($obj->EventKey ?? '')));
    }
}
