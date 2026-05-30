<?php

/**
 * 历史数据刷入 uuid/slug 一次性脚本
 * 
 * 使用方法：php script/backfill_uuid_slug.php
 * 
 * 功能：为 content、page 表中已有的数据
 *       批量生成 uuid 和 slug 字段值
 */

require __DIR__ . '/../vendor/autoload.php';

use think\facade\Db;

$app = new think\App();
$app->initialize();

$tables = [
    ['table' => 'content',    'pk' => 'id'],
    ['table' => 'page',       'pk' => 'id'],
];

foreach ($tables as $t) {
    $tableName = $t['table'];
    $pk = $t['pk'];
    
    echo "Processing table: {$tableName}... ";
    
    $rows = Db::table($tableName)
        ->where('uuid', '')
        ->field($pk)
        ->select();
    
    $count = count($rows);
    if ($count === 0) {
        echo "No data to backfill.\n";
        continue;
    }
    
    $success = 0;
    foreach ($rows as $row) {
        $uuid = bin2hex(random_bytes(16));
        $slug = substr(md5($uuid), 0, 8);
        
        try {
            Db::table($tableName)
                ->where($pk, $row[$pk])
                ->update([
                    'uuid' => $uuid,
                    'slug' => $slug
                ]);
            $success++;
        } catch (\Exception $e) {
            echo "\n  Error updating {$tableName} id={$row[$pk]}: {$e->getMessage()}";
        }
    }
    
    echo "{$success}/{$count} updated.\n";
}

echo "\nBackfill completed!\n";
