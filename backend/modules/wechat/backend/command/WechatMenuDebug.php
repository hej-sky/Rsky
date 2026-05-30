<?php

namespace app\modules\wechat\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;
use think\facade\Db;

class WechatMenuDebug extends \think\console\Command
{
    protected function configure()
    {
        $this->setName('wechat:debug')
            ->setDescription('Debug wechat menu table and API');
    }

    protected function execute(Input $input, Output $output)
    {
        $output->writeln("=== 微信菜单调试工具 ===\n");

        $output->writeln("1. 测试数据库连接...");
        try {
            $result = Db::query('SELECT DATABASE() as db_name');
            $dbName = $result[0]['db_name'] ?? 'unknown';
            $output->writeln("   ✓ 数据库连接成功: {$dbName}");
        } catch (\Exception $e) {
            $output->writeln("   ✗ 数据库连接失败: " . $e->getMessage());
            $output->writeln("   文件: " . $e->getFile() . ":" . $e->getLine());
            return;
        }

        $output->writeln("\n2. 检查数据库表前缀...");
        $prefix = env('DB_PREFIX', '');
        $output->writeln("   表前缀: '" . ($prefix ?: '(空)') . "'");

        $output->writeln("\n3. 检查微信相关表是否存在...");
        $tables = [
            'wechat_group',
            'wechat_menu',
            'wechat_message',
            'wechat_scene',
            'wechat_material',
            'wechat_user',
            'wechat_auto_reply',
            'config'
        ];

        $missingTables = [];
        foreach ($tables as $table) {
            $fullTableName = $prefix . $table;
            try {
                $exists = Db::query("SHOW TABLES LIKE '{$fullTableName}'");
                if (!empty($exists)) {
                    $output->writeln("   ✓ {$fullTableName} 存在");
                } else {
                    $output->writeln("   ✗ {$fullTableName} 不存在");
                    $missingTables[] = $table;
                }
            } catch (\Exception $e) {
                $output->writeln("   ✗ {$fullTableName} 检查失败: " . $e->getMessage());
            }
        }

        if (empty($missingTables)) {
            $output->writeln("\n4. 测试查询 wechat_menu 表...");
            try {
                $count = Db::name('wechat_menu')->count();
                $output->writeln("   ✓ 查询成功，共有 {$count} 条记录");

                if ($count > 0) {
                    $output->writeln("\n5. 测试原始 list 方法...");
                    $list = Db::name('wechat_menu')->order('sort', 'asc')->select();
                    $output->writeln("   ✓ 查询成功，共 " . count($list) . " 条记录");

                    $listArray = $list->toArray();
                    foreach ($listArray as &$item) {
                        if ($item['parent_id'] > 0) {
                            $parent = Db::name('wechat_menu')->find($item['parent_id']);
                            $item['parent_name'] = $parent ? $parent['name'] : '';
                        } else {
                            $item['parent_name'] = '顶级菜单';
                        }
                    }
                    $output->writeln("   ✓ 数据格式化成功");
                }
            } catch (\Exception $e) {
                $output->writeln("   ✗ 查询失败: " . $e->getMessage());
                $output->writeln("   文件: " . $e->getFile() . ":" . $e->getLine());
            }
        } else {
            $output->writeln("\n   缺少以下表: " . implode(', ', $missingTables));
            $output->writeln("   请执行安装 SQL: backend/modules/wechat/backend/sql/install.sql");
        }

        $output->writeln("\n=== 调试完成 ===");
    }
}
