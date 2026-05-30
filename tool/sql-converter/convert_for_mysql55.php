<?php
/**
 * SQL转换工具 - MySQL 5.7 -> MySQL 5.5.62
 * 
 * 自动处理不兼容的语法:
 * 1. DEFAULT CURRENT_TIMESTAMP -> 移除 (MySQL 5.5不支持)
 * 2. ON UPDATE CURRENT_TIMESTAMP -> 移除
 * 3. 同时出现 DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP -> 整段移除
 * 
 * 使用方法:
 *   php convert_for_mysql55.php [input.sql] [output.sql]
 *   默认: 输入=当前目录qingzaodushu.sql, 输出=out_mysql55.sql
 * 
 * # 默认转换 (输入 in.sql, 输出 out_mysql55.sql)
 * php backend/sql/convert_for_mysql55.php
 * # 自定义输入输出
 * php backend/sql/convert_for_mysql55.php 输入文件.sql 输出文件.sql
 */

$defaultInput = __DIR__ . '/in.sql';
$defaultOutput = __DIR__ . '/out_mysql55.sql';

$inputFile = $argv[1] ?? $defaultInput;
$outputFile = $argv[2] ?? $defaultOutput;

if (!file_exists($inputFile)) {
    die("错误: 找不到输入文件 {$inputFile}\n");
}

$sql = file_get_contents($inputFile);
$originalLen = strlen($sql);

// 处理 datetime 字段的 CURRENT_TIMESTAMP (MySQL 5.5不支持)
// 情况1: DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
$pattern1 = '/DEFAULT CURRENT_TIMESTAMP\s+ON UPDATE CURRENT_TIMESTAMP/i';
$count1 = preg_match_all($pattern1, $sql, $matches);
$sql = preg_replace($pattern1, '', $sql);

// 情况2: DEFAULT CURRENT_TIMESTAMP (单独出现)
$pattern2 = '/DEFAULT\s+CURRENT_TIMESTAMP(?!\s+ON UPDATE)/i';
$count2 = preg_match_all($pattern2, $sql, $matches);
$sql = preg_replace($pattern2, '', $sql);

// 清理多余的空格 (每行内多个连续空格变一个,保留换行)
$lines = explode("\n", $sql);
$lines = array_map(function($line) {
    return preg_replace('/  +/', ' ', $line);
}, $lines);
$sql = implode("\n", $lines);

// 清理逗号前可能的多余空格
$sql = preg_replace('/\s+,/', ',', $sql);

$removed = $originalLen - strlen($sql);

// 写入输出文件
file_put_contents($outputFile, $sql);

echo "转换完成!\n";
echo "  输入文件: {$inputFile}\n";
echo "  输出文件: {$outputFile}\n";
echo "  原始大小: " . number_format($originalLen) . " 字节\n";
echo "  输出大小: " . number_format(strlen($sql)) . " 字节\n";
echo "  移除内容: {$count1}处 DEFAULT+ON UPDATE, {$count2}处单独DEFAULT\n";
echo "\nMySQL 5.5兼容性说明:\n";
echo "  - datetime 字段不再有默认值,插入时需手动设置或使用触发器\n";
echo "  - 建议在应用层设置 create_time/update_time\n";
