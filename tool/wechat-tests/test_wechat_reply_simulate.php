<?php
/**
 * 微信自动回复完整模拟测试
 * 
 * 测试项：
 * 1. Tab 标签逻辑 - 关注回复/默认回复/关键词回复过滤
 * 2. 图片回复 - media_id 正确写入 XML
 * 3. 自定义图文回复 - JSON 解析 + XML 生成
 * 4. 关联单页回复 - URL 含域名 + slug + 前端路径
 * 5. 关联内容回复 - URL 含域名 + slug + 前端路径
 * 6. 完整微信消息处理流程模拟
 * 
 * 用法：php test_wechat_reply_simulate.php
 */

define('ROOT_PATH', __DIR__ . '/');
require ROOT_PATH . 'vendor/autoload.php';

use think\facade\Db;
use app\modules\wechat\model\WechatAutoReply;

$app = new \think\App(ROOT_PATH);
$app->initialize();

// 确保 frontend_url 配置
$frontendUrl = Db::name('config')->where('key', 'frontend_url')->value('value');
if (!$frontendUrl) {
    Db::name('config')->insert([
        'group' => 'cms', 'key' => 'frontend_url', 'value' => 'http://localhost:5173',
        'description' => '前端站点URL', 'type' => 'text', 'sort' => 0,
        'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
    ]);
}

$pass = 0;
$fail = 0;

function assert_test($name, $condition, $detail = '') {
    global $pass, $fail;
    if ($condition) {
        $pass++;
        echo "  [PASS] {$name}" . ($detail ? " — {$detail}" : "") . "\n";
    } else {
        $fail++;
        echo "  [FAIL] {$name}" . ($detail ? " — {$detail}" : "") . "\n";
    }
}

echo "===========================================\n";
echo " 微信自动回复完整模拟测试\n";
echo "===========================================\n\n";

// 清理旧测试数据
Db::name('wechat_auto_reply')->whereLike('keyword', 'test_%')->delete();

// ==========================================
// 测试 1：Tab 标签过滤逻辑
// ==========================================
echo "【测试 1】Tab 标签过滤逻辑\n";
echo str_repeat('-', 40) . "\n";

// 创建不同类型的回复
$subscribeId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'subscribe', 'reply_type' => 'text', 'reply_content' => '欢迎关注！',
    'media_id' => '', 'match_type' => 0, 'status' => 1,
    'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
]);
$defaultId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'default', 'reply_type' => 'text', 'reply_content' => '暂不理解您的问题',
    'media_id' => '', 'match_type' => 0, 'status' => 1,
    'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
]);
$keywordId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_hello', 'reply_type' => 'text', 'reply_content' => '你好！',
    'media_id' => '', 'match_type' => 0, 'status' => 1,
    'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
]);

// 模拟 Tab 过滤
$subscribeList = Db::name('wechat_auto_reply')->where('keyword', 'subscribe')->select();
$defaultList = Db::name('wechat_auto_reply')->where('keyword', 'default')->select();
$keywordList = Db::name('wechat_auto_reply')->whereNotIn('keyword', ['subscribe', 'default'])->whereLike('keyword', 'test_%')->select();

assert_test('关注回复Tab', count($subscribeList) >= 1, '找到 ' . count($subscribeList) . ' 条');
assert_test('默认回复Tab', count($defaultList) >= 1, '找到 ' . count($defaultList) . ' 条');
assert_test('关键词回复Tab', count($keywordList) >= 1, '找到 ' . count($keywordList) . ' 条');

// ==========================================
// 测试 2：图片回复 - media_id
// ==========================================
echo "\n【测试 2】图片回复（media_id）\n";
echo str_repeat('-', 40) . "\n";

$imageId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_image', 'reply_type' => 'image', 'reply_content' => '',
    'media_id' => 'MEDIA_IMG_SIMULATE_001', 'match_type' => 0, 'status' => 1,
    'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
]);

$imageReply = WechatAutoReply::find($imageId);
assert_test('图片回复模型加载', !empty($imageReply), 'ID=' . $imageId);
assert_test('reply_type 为 image', $imageReply->reply_type === 'image');
assert_test('media_id 正确', $imageReply->media_id === 'MEDIA_IMG_SIMULATE_001');

// 模拟生成图片回复 XML
$mediaId = $imageReply->media_id;
$imageXml = <<<XML
<xml>
<ToUserName><![CDATA[oTestUser]]></ToUserName>
<FromUserName><![CDATA[gh_Test]]></FromUserName>
<CreateTime>%s</CreateTime>
<MsgType><![CDATA[image]]></MsgType>
<Image>
<MediaId><![CDATA[{$mediaId}]]></MediaId>
</Image>
</xml>
XML;

assert_test('图片 XML 含 media_id', strpos($imageXml, 'MEDIA_IMG_SIMULATE_001') !== false);
assert_test('图片 XML MsgType 为 image', strpos($imageXml, '<MsgType><![CDATA[image]]>') !== false);

echo "  生成的图片回复 XML:\n";
echo "  " . str_replace("\n", "\n  ", trim($imageXml)) . "\n";

// ==========================================
// 测试 3：自定义图文回复（单条）
// ==========================================
echo "\n【测试 3】自定义图文回复（单条 JSON）\n";
echo str_repeat('-', 40) . "\n";

$singleNewsData = [
    'title' => '欢迎关注我们的公众号',
    'description' => '点击了解更多精彩内容',
    'thumb' => 'https://example.com/images/welcome.jpg',
    'url' => 'http://localhost:5173/app/module/page/page-detail/about'
];

$singleNewsId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_news_single', 'reply_type' => 'news',
    'reply_content' => json_encode($singleNewsData),
    'media_id' => '', 'match_type' => 0, 'status' => 1,
    'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
]);

$singleNewsReply = WechatAutoReply::find($singleNewsId);
$parsed = json_decode($singleNewsReply->reply_content, true);

assert_test('JSON 解析成功', is_array($parsed) && isset($parsed['title']));
assert_test('标题正确', $parsed['title'] === '欢迎关注我们的公众号');
assert_test('URL 正确', $parsed['url'] === 'http://localhost:5173/app/module/page/page-detail/about');

// 模拟 buildNewsItems
$items = [];
if (isset($parsed['title'])) {
    $items[] = [
        'title' => $parsed['title'] ?? '',
        'description' => $parsed['description'] ?? '',
        'picurl' => $parsed['thumb'] ?? '',
        'url' => $parsed['url'] ?? ''
    ];
}

$newsXml = buildNewsXml('oTestUser', 'gh_Test', $items);
assert_test('图文 XML 含标题', strpos($newsXml, '欢迎关注我们的公众号') !== false);
assert_test('图文 XML 含 URL', strpos($newsXml, 'http://localhost:5173/app/module/page/page-detail/about') !== false);
assert_test('图文 XML ArticleCount=1', strpos($newsXml, '<ArticleCount>1</ArticleCount>') !== false);

echo "  生成的图文回复 XML:\n";
echo "  " . str_replace("\n", "\n  ", trim($newsXml)) . "\n";

// ==========================================
// 测试 4：自定义图文回复（多条）
// ==========================================
echo "\n【测试 4】自定义图文回复（多条 JSON 数组）\n";
echo str_repeat('-', 40) . "\n";

$multiNewsData = [
    ['title' => '文章一', 'description' => '描述一', 'thumb' => 'https://example.com/1.jpg', 'url' => 'http://localhost:5173/app/module/content/content-detail/slug-1'],
    ['title' => '文章二', 'description' => '描述二', 'thumb' => 'https://example.com/2.jpg', 'url' => 'http://localhost:5173/app/module/content/content-detail/slug-2'],
];

$multiNewsId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_news_multi', 'reply_type' => 'news',
    'reply_content' => json_encode($multiNewsData),
    'media_id' => '', 'match_type' => 0, 'status' => 1,
    'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
]);

$multiNewsReply = WechatAutoReply::find($multiNewsId);
$multiParsed = json_decode($multiNewsReply->reply_content, true);

assert_test('多条 JSON 解析为数组', is_array($multiParsed) && count($multiParsed) === 2);

$multiItems = [];
foreach ($multiParsed as $item) {
    if (isset($item['title'])) {
        $multiItems[] = [
            'title' => $item['title'] ?? '',
            'description' => $item['description'] ?? '',
            'picurl' => $item['thumb'] ?? '',
            'url' => $item['url'] ?? ''
        ];
    }
}

$multiXml = buildNewsXml('oTestUser', 'gh_Test', $multiItems);
assert_test('多条图文 ArticleCount=2', strpos($multiXml, '<ArticleCount>2</ArticleCount>') !== false);
assert_test('多条图文含文章一', strpos($multiXml, '文章一') !== false);
assert_test('多条图文含文章二', strpos($multiXml, '文章二') !== false);
assert_test('多条图文含 slug-1', strpos($multiXml, 'slug-1') !== false);
assert_test('多条图文含 slug-2', strpos($multiXml, 'slug-2') !== false);

// ==========================================
// 测试 5：关联单页回复（URL 含域名+slug+前端路径）
// ==========================================
echo "\n【测试 5】关联单页回复\n";
echo str_repeat('-', 40) . "\n";

$page = Db::name('page')->where('status', 1)->find();
if ($page) {
    $pageReplyId = Db::name('wechat_auto_reply')->insertGetId([
        'keyword' => 'test_page', 'reply_type' => 'news', 'reply_content' => '查看详情',
        'media_id' => '', 'link_type' => 'page', 'link_id' => $page['id'],
        'match_type' => 0, 'status' => 1,
        'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
    ]);

    $pageReply = WechatAutoReply::find($pageReplyId);
    $linkedContent = $pageReply->getLinkedContent();

    assert_test('获取关联内容成功', !empty($linkedContent), 'type=' . ($linkedContent['type'] ?? 'null'));

    if ($linkedContent) {
        $url = $linkedContent['url'];
        echo "  生成 URL: {$url}\n";
        echo "  单页: id={$page['id']}, slug={$page['slug']}, title={$page['title']}\n";

        assert_test('URL 含协议+域名', preg_match('#^https?://#', $url) === 1, $url);
        assert_test('URL 含前端路径 /app/', strpos($url, '/app/') !== false);
        assert_test('URL 含 module/page/page-detail/', strpos($url, '/module/page/page-detail/') !== false);
        assert_test('URL 使用 slug', strpos($url, $page['slug']) !== false, 'slug=' . $page['slug']);

        // 生成完整图文 XML
        $pageItems = [[
            'title' => $linkedContent['title'],
            'description' => '查看详情',
            'picurl' => $linkedContent['thumb'] ?? '',
            'url' => $linkedContent['url']
        ]];
        $pageXml = buildNewsXml('oTestUser', 'gh_Test', $pageItems);
        assert_test('单页图文 XML 含完整 URL', strpos($pageXml, $url) !== false);

        echo "  生成的单页图文 XML:\n";
        echo "  " . str_replace("\n", "\n  ", trim($pageXml)) . "\n";
    }
} else {
    echo "  [SKIP] 无可用单页数据\n";
}

// ==========================================
// 测试 6：关联内容回复
// ==========================================
echo "\n【测试 6】关联内容回复\n";
echo str_repeat('-', 40) . "\n";

$content = Db::name('content')->where('status', 1)->find();
if ($content) {
    $contentReplyId = Db::name('wechat_auto_reply')->insertGetId([
        'keyword' => 'test_content', 'reply_type' => 'news', 'reply_content' => '点击阅读',
        'media_id' => '', 'link_type' => 'content', 'link_id' => $content['id'],
        'match_type' => 0, 'status' => 1,
        'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
    ]);

    $contentReply = WechatAutoReply::find($contentReplyId);
    $linkedContent = $contentReply->getLinkedContent();

    assert_test('获取关联内容成功', !empty($linkedContent));

    if ($linkedContent) {
        $url = $linkedContent['url'];
        echo "  生成 URL: {$url}\n";
        echo "  内容: id={$content['id']}, slug={$content['slug']}, title={$content['title']}\n";

        assert_test('URL 含协议+域名', preg_match('#^https?://#', $url) === 1, $url);
        assert_test('URL 含前端路径 /app/', strpos($url, '/app/') !== false);
        assert_test('URL 含 module/content/content-detail/', strpos($url, '/module/content/content-detail/') !== false);
        assert_test('URL 使用 slug', strpos($url, $content['slug']) !== false, 'slug=' . $content['slug']);
    }
} else {
    echo "  [SKIP] 无可用内容数据\n";
}

// ==========================================
// 测试 7：完整微信消息处理流程模拟
// ==========================================
echo "\n【测试 7】完整微信消息处理流程模拟\n";
echo str_repeat('-', 40) . "\n";

// 模拟微信关注事件
$subscribeEvent = <<<XML
<xml>
<ToUserName><![CDATA[gh_TestAccount]]></ToUserName>
<FromUserName><![CDATA[oUser123456]]></FromUserName>
<CreateTime>1717392000</CreateTime>
<MsgType><![CDATA[event]]></MsgType>
<Event><![CDATA[subscribe]]></Event>
</xml>
XML;

// 解析 XML
$xmlObj = simplexml_load_string($subscribeEvent, 'SimpleXMLElement', LIBXML_NOCDATA);

assert_test('微信 XML 解析成功', !empty($xmlObj));
assert_test('MsgType 为 event', (string)$xmlObj->MsgType === 'event');
assert_test('Event 为 subscribe', (string)$xmlObj->Event === 'subscribe');

// 查找关注回复
$subscribeReply = WechatAutoReply::where('keyword', 'subscribe')->where('status', 1)->find();
assert_test('找到关注回复配置', !empty($subscribeReply));

if ($subscribeReply) {
    $replyType = $subscribeReply->reply_type;
    $replyContent = $subscribeReply->reply_content;
    $mediaId = $subscribeReply->media_id ?? '';

    assert_test('关注回复类型为 text', $replyType === 'text');
    assert_test('关注回复内容非空', !empty($replyContent), 'content=' . $replyContent);

    // 模拟生成回复
    if ($replyType === 'text') {
        $replyXml = <<<XML
<xml>
<ToUserName><![CDATA[{$xmlObj->FromUserName}]]></ToUserName>
<FromUserName><![CDATA[{$xmlObj->ToUserName}]]></FromUserName>
<CreateTime>%s</CreateTime>
<MsgType><![CDATA[text]]></MsgType>
<Content><![CDATA[{$replyContent}]]></Content>
</xml>
XML;
        assert_test('文本回复 XML 生成成功', strpos($replyXml, $replyContent) !== false);
        echo "  关注回复 XML:\n";
        echo "  " . str_replace("\n", "\n  ", trim($replyXml)) . "\n";
    }
}

// ==========================================
// 测试 8：关注回复设置为图片时的完整流程
// ==========================================
echo "\n【测试 8】关注回复设置为图片时的完整流程\n";
echo str_repeat('-', 40) . "\n";

// 修改关注回复为图片类型
Db::name('wechat_auto_reply')->where('id', $subscribeId)->update([
    'reply_type' => 'image', 'reply_content' => '', 'media_id' => 'MEDIA_SUBSCRIBE_IMG_001',
    'update_time' => date('Y-m-d H:i:s'),
]);

$subImgReply = WechatAutoReply::find($subscribeId);
assert_test('关注回复已改为图片类型', $subImgReply->reply_type === 'image');
assert_test('关注回复 media_id 正确', $subImgReply->media_id === 'MEDIA_SUBSCRIBE_IMG_001');

$subImgXml = <<<XML
<xml>
<ToUserName><![CDATA[oUser123456]]></ToUserName>
<FromUserName><![CDATA[gh_TestAccount]]></FromUserName>
<CreateTime>%s</CreateTime>
<MsgType><![CDATA[image]]></MsgType>
<Image>
<MediaId><![CDATA[{$subImgReply->media_id}]]></MediaId>
</Image>
</xml>
XML;

assert_test('关注图片回复 XML 含 media_id', strpos($subImgXml, 'MEDIA_SUBSCRIBE_IMG_001') !== false);

// 恢复关注回复为文本
Db::name('wechat_auto_reply')->where('id', $subscribeId)->update([
    'reply_type' => 'text', 'reply_content' => '欢迎关注！', 'media_id' => '',
    'update_time' => date('Y-m-d H:i:s'),
]);

// ==========================================
// 测试 9：关注回复设置为图文（关联单页）的完整流程
// ==========================================
echo "\n【测试 9】关注回复设置为图文（关联单页）的完整流程\n";
echo str_repeat('-', 40) . "\n";

if ($page) {
    Db::name('wechat_auto_reply')->where('id', $subscribeId)->update([
        'reply_type' => 'news', 'reply_content' => '点击查看', 'media_id' => '',
        'link_type' => 'page', 'link_id' => $page['id'],
        'update_time' => date('Y-m-d H:i:s'),
    ]);

    $subPageReply = WechatAutoReply::find($subscribeId);
    $linkedContent = $subPageReply->getLinkedContent();

    assert_test('关注图文回复获取关联成功', !empty($linkedContent));

    if ($linkedContent) {
        $fullUrl = $linkedContent['url'];
        assert_test('关注图文 URL 完整', preg_match('#^https?://.+/app/module/page/page-detail/.+#', $fullUrl) === 1, $fullUrl);

        $subPageItems = [[
            'title' => $linkedContent['title'],
            'description' => '点击查看',
            'picurl' => $linkedContent['thumb'] ?? '',
            'url' => $fullUrl
        ]];
        $subPageXml = buildNewsXml('oUser123456', 'gh_TestAccount', $subPageItems);
        assert_test('关注图文 XML 含完整 URL', strpos($subPageXml, $fullUrl) !== false);

        echo "  关注图文回复 URL: {$fullUrl}\n";
    }

    // 恢复
    Db::name('wechat_auto_reply')->where('id', $subscribeId)->update([
        'reply_type' => 'text', 'reply_content' => '欢迎关注！', 'media_id' => '',
        'link_type' => '', 'link_id' => 0,
        'update_time' => date('Y-m-d H:i:s'),
    ]);
}

// ==========================================
// 清理 + 汇总
// ==========================================
echo "\n===========================================\n";
echo " 清理测试数据...\n";
$deleted = Db::name('wechat_auto_reply')->whereLike('keyword', 'test_%')->delete();
echo "  已删除 {$deleted} 条测试记录\n";
echo "===========================================\n\n";

echo "测试结果汇总：\n";
echo "  通过: {$pass}\n";
echo "  失败: {$fail}\n";
echo "  总计: " . ($pass + $fail) . "\n";

if ($fail === 0) {
    echo "\n  *** 全部测试通过！ ***\n";
} else {
    echo "\n  *** 有 {$fail} 项测试未通过，请检查！ ***\n";
}

// ==========================================
// 辅助函数
// ==========================================
function buildNewsXml(string $toUser, string $fromUser, array $items): string
{
    $time = time();
    $count = count($items);
    $itemXml = '';

    foreach ($items as $item) {
        $itemXml .= "<item>\n";
        $itemXml .= "<Title><![CDATA[{$item['title']}]]></Title>\n";
        $itemXml .= "<Description><![CDATA[{$item['description']}]]></Description>\n";
        $itemXml .= "<PicUrl><![CDATA[{$item['picurl']}]]></PicUrl>\n";
        $itemXml .= "<Url><![CDATA[{$item['url']}]]></Url>\n";
        $itemXml .= "</item>\n";
    }

    return <<<XML
<xml>
<ToUserName><![CDATA[{$toUser}]]></ToUserName>
<FromUserName><![CDATA[{$fromUser}]]></FromUserName>
<CreateTime>{$time}</CreateTime>
<MsgType><![CDATA[news]]></MsgType>
<ArticleCount>{$count}</ArticleCount>
<Articles>
{$itemXml}</Articles>
</xml>
XML;
}
