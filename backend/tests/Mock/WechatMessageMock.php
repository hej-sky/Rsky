<?php

namespace app\tests\Mock;

/**
 * 微信回调消息 Mock 数据
 *
 * 提供各类微信推送消息的 XML 格式测试数据，用于本地调试和单元测试。
 * 可直接将这些 XML 通过 curl/Postman 发送到微信回调 URL。
 */
class WechatMessageMock
{
    /**
     * 微信服务器签名验证参数
     */
    public static function signatureParams(): array
    {
        $token = 'rsky_token_2024';
        $timestamp = time();
        $nonce = '12345678';
        $echostr = '1234567890abcdef';

        // 生成签名
        $tmpArr = [$token, $timestamp, $nonce];
        sort($tmpArr, SORT_STRING);
        $tmpStr = sha1(implode($tmpArr));

        return [
            'signature' => $tmpStr,
            'timestamp' => (string)$timestamp,
            'nonce' => $nonce,
            'echostr' => $echostr,
        ];
    }

    /**
     * 1. 文本消息
     * 用户向公众号发送文本消息
     */
    public static function textMessage(string $content = '你好'): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000000</CreateTime>
<MsgType><![CDATA[text]]></MsgType>
<Content><![CDATA[{$content}]]></Content>
<MsgId>2412345678901234567</MsgId>
</xml>
XML;
    }

    /**
     * 2. 图片消息
     * 用户向公众号发送图片
     */
    public static function imageMessage(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000001</CreateTime>
<MsgType><![CDATA[image]]></MsgType>
<PicUrl><![CDATA[https://mmbiz.qpic.cn/mmbiz_jpg/xxxx/0]]></PicUrl>
<MediaId><![CDATA[media_id_xxxxxxxx]]></MediaId>
<MsgId>2412345678901234568</MsgId>
</xml>
XML;
    }

    /**
     * 3. 语音消息（含识别结果）
     */
    public static function voiceMessage(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000002</CreateTime>
<MsgType><![CDATA[voice]]></MsgType>
<MediaId><![CDATA[voice_media_id_xxx]]></MediaId>
<Format><![CDATA[amr]]></Format>
<MsgId>2412345678901234569</MsgId>
<Recognition><![CDATA[你好世界]]></Recognition>
</xml>
XML;
    }

    /**
     * 4. 视频消息
     */
    public static function videoMessage(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000003</CreateTime>
<MsgType><![CDATA[video]]></MsgType>
<MediaId><![CDATA[video_media_id_xxx]]></MediaId>
<ThumbMediaId><![CDATA[thumb_media_id_xxx]]></ThumbMediaId>
<Description><![CDATA[测试视频]]></Description>
<MsgId>2412345678901234570</MsgId>
</xml>
XML;
    }

    /**
     * 5. 小视频消息
     */
    public static function shortVideoMessage(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000004</CreateTime>
<MsgType><![CDATA[shortvideo]]></MsgType>
<MediaId><![CDATA[shortvideo_media_id]]></MediaId>
<ThumbMediaId><![CDATA[thumb_media_id_xxx]]></ThumbMediaId>
<MsgId>2412345678901234571</MsgId>
</xml>
XML;
    }

    /**
     * 6. 地理位置消息
     */
    public static function locationMessage(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000005</CreateTime>
<MsgType><![CDATA[location]]></MsgType>
<Location_X>22.544812</Location_X>
<Location_Y>114.057966</Location_Y>
<Scale>16</Scale>
<Label><![CDATA[广东省深圳市南山区]]></Label>
<MsgId>2412345678901234572</MsgId>
</xml>
XML;
    }

    /**
     * 7. 链接消息
     */
    public static function linkMessage(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000006</CreateTime>
<MsgType><![CDATA[link]]></MsgType>
<Title><![CDATA[腾讯新闻]]></Title>
<Description><![CDATA[这是一条链接消息]]></Description>
<Url><![CDATA[https://news.qq.com]]></Url>
<MsgId>2412345678901234573</MsgId>
</xml>
XML;
    }

    /**
     * 8. 关注事件（普通关注）
     */
    public static function subscribeEvent(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000010</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[subscribe]]></Event>
<EventKey><![CDATA[]]></EventKey>
</xml>
XML;
    }

    /**
     * 9. 带场景值的关注事件（扫码二维码关注）
     */
    public static function subscribeScanEvent(string $sceneStr = '123456'): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc987654321]]></FromUserName>
<CreateTime>1717000011</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[subscribe]]></Event>
<EventKey><![CDATA[qrscene_{$sceneStr}]]></EventKey>
<Ticket><![CDATA[gQHi8DwAAAAAAAAAAS5odHRwOi8vd2VpeGluLnFxLmNvbS9xLzAyX2FiY2Q]]></Ticket>
</xml>
XML;
    }

    /**
     * 10. 取消关注事件
     */
    public static function unsubscribeEvent(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000020</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[unsubscribe]]></Event>
<EventKey><![CDATA[]]></EventKey>
</xml>
XML;
    }

    /**
     * 11. 菜单点击事件（CLICK）
     */
    public static function menuClickEvent(string $eventKey = 'MENU_KEY_001'): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000030</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[CLICK]]></Event>
<EventKey><![CDATA[{$eventKey}]]></EventKey>
</xml>
XML;
    }

    /**
     * 12. 已关注用户扫码事件（SCAN）
     */
    public static function scanEvent(string $sceneStr = '789012'): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000040</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[SCAN]]></Event>
<EventKey><![CDATA[{$sceneStr}]]></EventKey>
<Ticket><![CDATA[gQHi8DwAAAAAAAAAAS5odHRwOi8vd2VpeGluLnFxLmNvbS9xLzAyX2FiY2Q]]></Ticket>
</xml>
XML;
    }

    /**
     * 13. 上报地理位置事件（LOCATION）
     */
    public static function locationReportEvent(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000050</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[LOCATION]]></Event>
<Latitude>22.544812</Latitude>
<Longitude>114.057966</Longitude>
<Precision>30.000000</Precision>
</xml>
XML;
    }

    /**
     * 14. 菜单跳转链接事件（VIEW）
     */
    public static function menuViewEvent(): string
    {
        return <<<XML
<xml>
<ToUserName><![CDATA[gh_xxxxxxxx]]></ToUserName>
<FromUserName><![CDATA[oAbc123456789]]></FromUserName>
<CreateTime>1717000060</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[VIEW]]></Event>
<EventKey><![CDATA[https://www.example.com]]></EventKey>
<MenuId>123456789</MenuId>
</xml>
XML;
    }

    /**
     * 获取所有消息类型的汇总列表（方便遍历测试）
     */
    public static function allMessageTypes(): array
    {
        return [
            'text' => ['label' => '文本消息', 'xml' => self::textMessage()],
            'image' => ['label' => '图片消息', 'xml' => self::imageMessage()],
            'voice' => ['label' => '语音消息', 'xml' => self::voiceMessage()],
            'video' => ['label' => '视频消息', 'xml' => self::videoMessage()],
            'shortvideo' => ['label' => '小视频消息', 'xml' => self::shortVideoMessage()],
            'location' => ['label' => '地理位置消息', 'xml' => self::locationMessage()],
            'link' => ['label' => '链接消息', 'xml' => self::linkMessage()],
            'subscribe' => ['label' => '关注事件', 'xml' => self::subscribeEvent()],
            'subscribe_scan' => ['label' => '扫码关注事件', 'xml' => self::subscribeScanEvent()],
            'unsubscribe' => ['label' => '取消关注事件', 'xml' => self::unsubscribeEvent()],
            'click' => ['label' => '菜单点击事件', 'xml' => self::menuClickEvent()],
            'scan' => ['label' => '已关注扫码事件', 'xml' => self::scanEvent()],
            'location_report' => ['label' => '上报位置事件', 'xml' => self::locationReportEvent()],
            'view' => ['label' => '菜单跳转事件', 'xml' => self::menuViewEvent()],
        ];
    }
}
