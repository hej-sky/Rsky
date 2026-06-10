<?php
define('ROOT_PATH', __DIR__ . '/');
require ROOT_PATH . 'vendor/autoload.php';
use think\facade\Db;
$app = new \think\App(ROOT_PATH);
$app->initialize();

$list = Db::name('wechat_auto_reply')->select();
echo "全部自动回复记录 (" . count($list) . " 条):\n";
foreach ($list as $item) {
    echo "  id={$item['id']} keyword={$item['keyword']} type={$item['reply_type']} status={$item['status']} media_id=" . ($item['media_id'] ?? '') . " link_type=" . ($item['link_type'] ?? '') . " link_id=" . ($item['link_id'] ?? '') . "\n";
}

echo "\nkeyword=subscribe 过滤:\n";
$sub = Db::name('wechat_auto_reply')->where('keyword', 'subscribe')->select();
echo "  找到 " . count($sub) . " 条\n";

echo "\nkeyword=default 过滤:\n";
$def = Db::name('wechat_auto_reply')->where('keyword', 'default')->select();
echo "  找到 " . count($def) . " 条\n";
