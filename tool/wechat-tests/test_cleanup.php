<?php
define('ROOT_PATH', __DIR__ . '/');
require ROOT_PATH . 'vendor/autoload.php';
use think\facade\Db;
$app = new \think\App(ROOT_PATH);
$app->initialize();

// 删除测试产生的重复记录
Db::name('wechat_auto_reply')->where('id', 'in', [8,9,16,17])->delete();

$list = Db::name('wechat_auto_reply')->select();
echo "清理后记录 (" . count($list) . " 条):\n";
foreach ($list as $item) {
    echo "  id={$item['id']} keyword={$item['keyword']} type={$item['reply_type']} link_type=" . ($item['link_type'] ?? '') . " link_id=" . ($item['link_id'] ?? '') . "\n";
}
