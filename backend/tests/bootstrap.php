<?php
/**
 * PHPUnit 测试引导文件
 *
 * 初始化 ThinkPHP 应用环境，供单元测试使用
 */
require __DIR__ . '/../vendor/autoload.php';

// 初始化 ThinkPHP 应用
$app = new \think\App(__DIR__ . '/..');
$app->initialize();
