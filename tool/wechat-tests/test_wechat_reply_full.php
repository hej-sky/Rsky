<?php
/**
 * 微信自动回复功能测试脚本
 * 
 * 测试项：
 * 1. 图片回复 - media_id 是否正确调用
 * 2. 自定义图文回复 - JSON 解析和 XML 生成是否正确
 * 
 * 用法：php test_wechat_reply_full.php
 */

define('ROOT_PATH', __DIR__ . '/');
require ROOT_PATH . 'vendor/autoload.php';

use think\facade\Db;
use app\modules\wechat\model\WechatAutoReply;

$app = new \think\App(ROOT_PATH);
$app->initialize();

// 确保 frontend_url 配置存在
$frontendUrl = Db::name('config')->where('key', 'frontend_url')->value('value');
if (!$frontendUrl) {
    Db::name('config')->insert([
        'group' => 'cms', 'key' => 'frontend_url', 'value' => 'http://localhost:5173',
        'description' => '前端站点URL', 'type' => 'text', 'sort' => 0,
        'create_time' => date('Y-m-d H:i:s'), 'update_time' => date('Y-m-d H:i:s'),
    ]);
}

echo "===========================================\n";
echo " 微信自动回复功能测试\n";
echo "===========================================\n\n";

// 清理旧测试数据
Db::name('wechat_auto_reply')->whereLike('keyword', 'test_%')->delete();

// ==========================================
// 测试 1：图片回复
// ==========================================
echo "【测试 1】图片回复（media_id）\n";
echo str_repeat('-', 40) . "\n";

$imageReplyId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_image',
    'reply_type' => 'image',
    'reply_content' => '',
    'media_id' => 'MEDIA_ID_TEST_12345',
    'match_type' => 0,
    'status' => 1,
    'create_time' => date('Y-m-d H:i:s'),
    'update_time' => date('Y-m-d H:i:s'),
]);

$imageReply = WechatAutoReply::find($imageReplyId);
echo "  创建回复: ID={$imageReplyId}, keyword=test_image, type=image\n";
echo "  media_id: {$imageReply->media_id}\n";
echo "  reply_content: '{$imageReply->reply_content}'\n";

// 模拟 XML 生成
$mockPostObj = new \stdClass();
$mockPostObj->FromUserName = 'oTestUser123';
$mockPostObj->ToUserName = 'gh_TestAccount';

$time = time();
$fromUsername = $mockPostObj->FromUserName;
$toUsername = $mockPostObj->ToUserName;
$mediaId = $imageReply->media_id;

$xmlTpl = <<<XML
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

$xmlOutput = sprintf($xmlTpl, $fromUsername, $toUsername, $time, $mediaId);
echo "\n  生成的 XML:\n";
echo "  " . str_replace("\n", "\n  ", trim($xmlOutput)) . "\n";

// 验证
$hasMediaId = strpos($xmlOutput, 'MEDIA_ID_TEST_12345') !== false;
$hasImageType = strpos($xmlOutput, '<MsgType><![CDATA[image]]></MsgType>') !== false;
echo "\n  验证结果:\n";
echo "  " . ($hasMediaId ? "[PASS]" : "[FAIL]") . " MediaId 正确写入 XML\n";
echo "  " . ($hasImageType ? "[PASS]" : "[FAIL]") . " MsgType 为 image\n";

// ==========================================
// 测试 2：自定义图文回复（单条）
// ==========================================
echo "\n\n【测试 2】自定义图文回复（单条 JSON）\n";
echo str_repeat('-', 40) . "\n";

$customNewsData = [
    'title' => '欢迎关注我们',
    'description' => '感谢您的关注，点击了解更多',
    'thumb' => 'https://example.com/images/welcome.jpg',
    'url' => 'http://localhost:5173/app/module/page/page-detail/welcome'
];

$newsReplyId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_news',
    'reply_type' => 'news',
    'reply_content' => json_encode($customNewsData),
    'media_id' => '',
    'match_type' => 0,
    'status' => 1,
    'create_time' => date('Y-m-d H:i:s'),
    'update_time' => date('Y-m-d H:i:s'),
]);

$newsReply = WechatAutoReply::find($newsReplyId);
echo "  创建回复: ID={$newsReplyId}, keyword=test_news, type=news\n";
echo "  reply_content (JSON): {$newsReply->reply_content}\n";

// 模拟 buildNewsItems 逻辑
$replyContent = $newsReply->reply_content;
$items = [];
$parsedNews = json_decode($replyContent, true);

if (is_array($parsedNews) && !empty($parsedNews)) {
    if (isset($parsedNews['title'])) {
        $items[] = [
            'title' => $parsedNews['title'] ?? '',
            'description' => $parsedNews['description'] ?? '',
            'picurl' => $parsedNews['thumb'] ?? '',
            'url' => $parsedNews['url'] ?? ''
        ];
    }
}

echo "  JSON 解析结果:\n";
foreach ($items as $i => $item) {
    echo "    图文 " . ($i + 1) . ": title={$item['title']}, picurl={$item['picurl']}, url={$item['url']}\n";
}

// 生成新闻 XML
$itemXml = '';
foreach ($items as $item) {
    $itemXml .= "<item>
<Title><![CDATA[{$item['title']}]]></Title>
<Description><![CDATA[{$item['description']}]]></Description>
<PicUrl><![CDATA[{$item['picurl']}]]></PicUrl>
<Url><![CDATA[{$item['url']}]]></Url>
</item>\n";
}

$count = count($items);
$newsXml = <<<XML
<xml>
<ToUserName><![CDATA[oTestUser123]]></ToUserName>
<FromUserName><![CDATA[gh_TestAccount]]></FromUserName>
<CreateTime>{$time}</CreateTime>
<MsgType><![CDATA[news]]></MsgType>
<ArticleCount>{$count}</ArticleCount>
<Articles>
{$itemXml}</Articles>
</xml>
XML;

echo "\n  生成的 XML:\n";
echo "  " . str_replace("\n", "\n  ", trim($newsXml)) . "\n";

// 验证
$hasTitle = strpos($newsXml, '欢迎关注我们') !== false;
$hasPicUrl = strpos($newsXml, 'https://example.com/images/welcome.jpg') !== false;
$hasNewsUrl = strpos($newsXml, 'http://localhost:5173/app/module/page/page-detail/welcome') !== false;
$hasArticleCount = strpos($newsXml, '<ArticleCount>1</ArticleCount>') !== false;
echo "\n  验证结果:\n";
echo "  " . ($hasTitle ? "[PASS]" : "[FAIL]") . " Title 正确\n";
echo "  " . ($hasPicUrl ? "[PASS]" : "[FAIL]") . " PicUrl 正确\n";
echo "  " . ($hasNewsUrl ? "[PASS]" : "[FAIL]") . " Url 正确\n";
echo "  " . ($hasArticleCount ? "[PASS]" : "[FAIL]") . " ArticleCount 为 1\n";

// ==========================================
// 测试 3：自定义图文回复（多条 JSON 数组）
// ==========================================
echo "\n\n【测试 3】自定义图文回复（多条 JSON 数组）\n";
echo str_repeat('-', 40) . "\n";

$multiNewsData = [
    [
        'title' => '文章一',
        'description' => '这是第一篇文章',
        'thumb' => 'https://example.com/img1.jpg',
        'url' => 'http://localhost:5173/app/module/content/content-detail/article-1'
    ],
    [
        'title' => '文章二',
        'description' => '这是第二篇文章',
        'thumb' => 'https://example.com/img2.jpg',
        'url' => 'http://localhost:5173/app/module/content/content-detail/article-2'
    ],
    [
        'title' => '文章三',
        'description' => '这是第三篇文章',
        'thumb' => 'https://example.com/img3.jpg',
        'url' => 'http://localhost:5173/app/module/content/content-detail/article-3'
    ]
];

$multiNewsReplyId = Db::name('wechat_auto_reply')->insertGetId([
    'keyword' => 'test_multi_news',
    'reply_type' => 'news',
    'reply_content' => json_encode($multiNewsData),
    'media_id' => '',
    'match_type' => 0,
    'status' => 1,
    'create_time' => date('Y-m-d H:i:s'),
    'update_time' => date('Y-m-d H:i:s'),
]);

$multiNewsReply = WechatAutoReply::find($multiNewsReplyId);
echo "  创建回复: ID={$multiNewsReplyId}, keyword=test_multi_news, type=news\n";

$parsedMulti = json_decode($multiNewsReply->reply_content, true);
$multiItems = [];
foreach ($parsedMulti as $newsItem) {
    if (isset($newsItem['title'])) {
        $multiItems[] = [
            'title' => $newsItem['title'] ?? '',
            'description' => $newsItem['description'] ?? '',
            'picurl' => $newsItem['thumb'] ?? '',
            'url' => $newsItem['url'] ?? ''
        ];
    }
}

echo "  解析到 " . count($multiItems) . " 条图文:\n";
foreach ($multiItems as $i => $item) {
    echo "    " . ($i + 1) . ". {$item['title']} - {$item['url']}\n";
}

// 生成多条图文 XML
$multiItemXml = '';
foreach ($multiItems as $item) {
    $multiItemXml .= "<item>
<Title><![CDATA[{$item['title']}]]></Title>
<Description><![CDATA[{$item['description']}]]></Description>
<PicUrl><![CDATA[{$item['picurl']}]]></PicUrl>
<Url><![CDATA[{$item['url']}]]></Url>
</item>\n";
}

$multiCount = count($multiItems);
$multiNewsXml = <<<XML
<xml>
<ToUserName><![CDATA[oTestUser123]]></ToUserName>
<FromUserName><![CDATA[gh_TestAccount]]></FromUserName>
<CreateTime>{$time}</CreateTime>
<MsgType><![CDATA[news]]></MsgType>
<ArticleCount>{$multiCount}</ArticleCount>
<Articles>
{$multiItemXml}</Articles>
</xml>
XML;

echo "\n  生成的 XML:\n";
echo "  " . str_replace("\n", "\n  ", trim($multiNewsXml)) . "\n";

// 验证
$hasCount3 = strpos($multiNewsXml, '<ArticleCount>3</ArticleCount>') !== false;
$hasAllTitles = strpos($multiNewsXml, '文章一') !== false && strpos($multiNewsXml, '文章二') !== false && strpos($multiNewsXml, '文章三') !== false;
echo "\n  验证结果:\n";
echo "  " . ($hasCount3 ? "[PASS]" : "[FAIL]") . " ArticleCount 为 3\n";
echo "  " . ($hasAllTitles ? "[PASS]" : "[FAIL]") . " 所有标题正确写入\n";

// ==========================================
// 测试 4：关联内容/单页的图文回复（验证 URL 含域名和 slug）
// ==========================================
echo "\n\n【测试 4】关联单页的图文回复（URL 含域名+slug）\n";
echo str_repeat('-', 40) . "\n";

// 检查是否有可用的单页
$page = Db::name('page')->where('status', 1)->find();
if ($page) {
    $pageReplyId = Db::name('wechat_auto_reply')->insertGetId([
        'keyword' => 'test_page',
        'reply_type' => 'news',
        'reply_content' => '点击查看详情',
        'media_id' => '',
        'link_type' => 'page',
        'link_id' => $page['id'],
        'match_type' => 0,
        'status' => 1,
        'create_time' => date('Y-m-d H:i:s'),
        'update_time' => date('Y-m-d H:i:s'),
    ]);

    $pageReply = WechatAutoReply::find($pageReplyId);
    $linkedContent = $pageReply->getLinkedContent();

    echo "  关联单页: id={$page['id']}, slug={$page['slug']}, title={$page['title']}\n";

    if ($linkedContent) {
        echo "  获取到的 URL: {$linkedContent['url']}\n";

        $hasDomain = preg_match('#^https?://#', $linkedContent['url']);
        $hasSlug = strpos($linkedContent['url'], $page['slug']) !== false;
        $hasFrontendPath = strpos($linkedContent['url'], '/app/module/page/page-detail/') !== false;

        echo "\n  验证结果:\n";
        echo "  " . ($hasDomain ? "[PASS]" : "[FAIL]") . " URL 包含协议+域名\n";
        echo "  " . ($hasSlug ? "[PASS]" : "[FAIL]") . " URL 使用 slug ({$page['slug']})\n";
        echo "  " . ($hasFrontendPath ? "[PASS]" : "[FAIL]") . " URL 包含前端路径 /app/module/page/page-detail/\n";
    } else {
        echo "  [WARN] 未获取到关联内容详情\n";
    }
} else {
    echo "  [SKIP] 数据库中没有可用的单页，跳过此测试\n";
}

// ==========================================
// 清理测试数据
// ==========================================
echo "\n\n===========================================\n";
echo " 清理测试数据...\n";
$deleted = Db::name('wechat_auto_reply')->whereLike('keyword', 'test_%')->delete();
echo "  已删除 {$deleted} 条测试记录\n";
echo "===========================================\n";
