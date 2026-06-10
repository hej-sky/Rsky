<?php
/**
 * 微信关注回复 URL 生成测试脚本
 * 
 * 用法：在 backend 目录下运行
 *   php test_wechat_reply_url.php
 */

// 定义应用根目录
define('ROOT_PATH', __DIR__ . '/');
define('APP_PATH', ROOT_PATH . 'app/');

require ROOT_PATH . 'vendor/autoload.php';

use think\facade\Db;

// 初始化 ThinkPHP 应用
$app = new \think\App(ROOT_PATH);
$app->initialize();

echo "===========================================\n";
echo " 微信关注回复 URL 生成测试\n";
echo "===========================================\n\n";

// 检查/设置测试配置
$frontendUrl = Db::name('config')->where('key', 'frontend_url')->value('value');
if (!$frontendUrl) {
    Db::name('config')->insert([
        'group' => 'cms',
        'key' => 'frontend_url',
        'value' => 'http://localhost:5173',
        'description' => '前端站点URL',
        'type' => 'text',
        'sort' => 0,
        'create_time' => date('Y-m-d H:i:s'),
        'update_time' => date('Y-m-d H:i:s'),
    ]);
    echo "【提示】已自动创建 frontend_url 配置，值为 http://localhost:5173\n";
    echo "       如需修改，请在 config 表中更新 frontend_url\n\n";
} else {
    echo "【当前 frontend_url】{$frontendUrl}\n\n";
}

// 1. 查看当前关注回复配置
echo "【1】当前关注回复配置：\n";
$subscribeReply = Db::name('wechat_auto_reply')
    ->where('keyword', 'subscribe')
    ->find();

if (!$subscribeReply) {
    echo "  未设置关注回复\n";
    exit;
}

echo "  ID:          {$subscribeReply['id']}\n";
echo "  关键词:      {$subscribeReply['keyword']}\n";
echo "  回复类型:    {$subscribeReply['reply_type']}\n";
echo "  回复内容:    {$subscribeReply['reply_content']}\n";
echo "  关联类型:    " . ($subscribeReply['link_type'] ?: '(无)') . "\n";
echo "  关联记录ID:  {$subscribeReply['link_id']}\n";
echo "  状态:        " . ($subscribeReply['status'] == 1 ? '启用' : '禁用') . "\n\n";

if (empty($subscribeReply['link_type']) || empty($subscribeReply['link_id'])) {
    echo "  提示：未关联内容/单页，无需测试 URL 生成\n";
    exit;
}

// 2. 加载模型
use app\modules\wechat\model\WechatAutoReply;

$reply = WechatAutoReply::find($subscribeReply['id']);
if (!$reply) {
    echo "  模型加载失败\n";
    exit;
}

// 3. 测试 URL 生成
echo "【2】生成的 URL 结果：\n\n";

$linkedContent = $reply->getLinkedContent();

if ($linkedContent) {
    echo "  类型:    {$linkedContent['type']}\n";
    echo "  标题:    {$linkedContent['title']}\n";
    echo "  Slug:    " . ($linkedContent['slug'] ?? '(无)') . "\n";
    echo "  URL:     {$linkedContent['url']}\n";
    echo "  缩略图:  " . ($linkedContent['thumb'] ?: '(无)') . "\n";
} else {
    echo "  关联内容获取失败（记录可能已被删除）\n";
}

echo "\n【3】模拟微信图文 XML 输出：\n\n";

if ($linkedContent && in_array($linkedContent['type'], ['page', 'content'])) {
    $picUrl = $linkedContent['thumb'] ?? '';
    $title = $linkedContent['title'] ?? '';
    $url = $linkedContent['url'] ?? '';
    
    $itemXml = "<item>
<Title><![CDATA[{$title}]]></Title>
<Description><![CDATA[{$title}]]></Description>
<PicUrl><![CDATA[{$picUrl}]]></PicUrl>
<Url><![CDATA[{$url}]]></Url>
</item>";

    $newsXml = "<xml>
<ToUserName><![CDATA[oAbCdEfGhIjK]]></ToUserName>
<FromUserName><![CDATA[gh_xxxxx]]></FromUserName>
<CreateTime>" . time() . "</CreateTime>
<MsgType><![CDATA[news]]></MsgType>
<ArticleCount>1</ArticleCount>
<Articles>
{$itemXml}</Articles>
</xml>";

    echo $newsXml;
} else {
    echo "  (非单页/内容关联，不输出 XML)\n";
}

echo "\n\n===========================================\n";
echo " 测试完成\n";
echo "===========================================\n";
