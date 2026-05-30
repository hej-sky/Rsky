<?php

namespace app\modules\wechat\controller;

use think\facade\Db;
use think\facade\Request;

class WechatMenuDebugController extends \app\controller\BaseController
{
    public function test()
    {
        $results = [];

        try {
            $results['database'] = $this->testDatabaseConnection();
        } catch (\Exception $e) {
            $results['database'] = [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ];
        }

        try {
            $results['table_exists'] = $this->checkTableExists('wechat_menu');
        } catch (\Exception $e) {
            $results['table_exists'] = [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ];
        }

        try {
            $results['all_wechat_tables'] = $this->checkAllWechatTables();
        } catch (\Exception $e) {
            $results['all_wechat_tables'] = [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ];
        }

        try {
            $results['query_test'] = $this->testQuery();
        } catch (\Exception $e) {
            $results['query_test'] = [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ];
        }

        try {
            $results['menu_list_original'] = $this->testOriginalListMethod();
        } catch (\Exception $e) {
            $results['menu_list_original'] = [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ];
        }

        try {
            $results['menu_list_fixed'] = $this->testFixedListMethod();
        } catch (\Exception $e) {
            $results['menu_list_fixed'] = [
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ];
        }

        return $this->success($results);
    }

    private function testDatabaseConnection()
    {
        $dbName = Db::query('SELECT DATABASE() as db_name');
        return [
            'success' => true,
            'database_name' => $dbName[0]['db_name'] ?? 'unknown',
            'message' => 'Database connection successful'
        ];
    }

    private function checkTableExists($tableName)
    {
        $dbPrefix = env('DB_PREFIX', '');
        $fullTableName = $dbPrefix . $tableName;

        $exists = Db::query("SHOW TABLES LIKE '{$fullTableName}'");

        return [
            'success' => true,
            'table_name' => $fullTableName,
            'raw_table_name' => $tableName,
            'exists' => !empty($exists),
            'prefix_used' => $dbPrefix
        ];
    }

    private function checkAllWechatTables()
    {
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

        $dbPrefix = env('DB_PREFIX', '');
        $results = [];

        foreach ($tables as $table) {
            $fullTableName = $dbPrefix . $table;
            try {
                $exists = Db::query("SHOW TABLES LIKE '{$fullTableName}'");
                $results[$table] = [
                    'full_name' => $fullTableName,
                    'exists' => !empty($exists)
                ];
            } catch (\Exception $e) {
                $results[$table] = [
                    'full_name' => $fullTableName,
                    'exists' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    private function testQuery()
    {
        $dbPrefix = env('DB_PREFIX', '');
        $fullTableName = $dbPrefix . 'wechat_menu';

        $count = Db::query("SELECT COUNT(*) as count FROM `{$fullTableName}`");

        return [
            'success' => true,
            'table' => $fullTableName,
            'count' => $count[0]['count'] ?? 0
        ];
    }

    private function testOriginalListMethod()
    {
        $dbPrefix = env('DB_PREFIX', '');

        $query = Db::name('wechat_menu');
        $list = $query->order('sort', 'asc')->select();

        if ($list->isEmpty()) {
            return [
                'success' => true,
                'method' => 'original',
                'result' => 'empty',
                'count' => 0
            ];
        }

        $listArray = $list->toArray();

        foreach ($listArray as &$item) {
            if ($item['parent_id'] > 0) {
                $parent = Db::name('wechat_menu')->find($item['parent_id']);
                $item['parent_name'] = $parent ? $parent['name'] : '';
            } else {
                $item['parent_name'] = '顶级菜单';
            }
        }

        return [
            'success' => true,
            'method' => 'original',
            'result' => 'success',
            'count' => count($listArray),
            'data' => $listArray
        ];
    }

    private function testFixedListMethod()
    {
        $dbPrefix = env('DB_PREFIX', '');

        try {
            $list = Db::name('wechat_menu')->order('sort', 'asc')->select();

            if ($list->isEmpty()) {
                return [
                    'success' => true,
                    'method' => 'fixed',
                    'result' => 'empty',
                    'count' => 0,
                    'data' => [
                        'list' => [],
                        'total' => 0
                    ]
                ];
            }

            $listArray = $list->toArray();

            foreach ($listArray as &$item) {
                if ($item['parent_id'] > 0) {
                    $parent = Db::name('wechat_menu')->find($item['parent_id']);
                    $item['parent_name'] = $parent ? $parent['name'] : '';
                } else {
                    $item['parent_name'] = '顶级菜单';
                }
            }

            return [
                'success' => true,
                'method' => 'fixed',
                'result' => 'success',
                'count' => count($listArray),
                'data' => [
                    'list' => $listArray,
                    'total' => count($listArray)
                ]
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'method' => 'fixed',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ];
        }
    }
}
