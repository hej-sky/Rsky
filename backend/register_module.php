#!/usr/bin/env php
<?php

// 简单的模块注册脚本
define('APP_DEBUG', true);
define('IS_CLI', true);

// 加载 ThinkPHP 引导文件
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

// 初始化应用
$app->console = true;
$http = new think\Http($app);
$app->initialize();

echo "开始注册模块...\n";

try {
    // 注册 content 模块
    $contentModule = \app\model\Module::where('code', 'content')->find();
    if (!$contentModule) {
        $contentModule = new \app\model\Module();
        $contentModule->code = 'content';
        $contentModule->name = '内容管理';
        $contentModule->description = '内容管理模块，用于管理文章、新闻等内容发布';
        $contentModule->version = '1.0.0';
        $contentModule->author = 'RskyCMS';
        $contentModule->icon = 'Document';
        $contentModule->is_system = 1;
        $contentModule->sort = 11;
        $contentModule->is_installed = 1;
        $contentModule->status = 1;
        $contentModule->create_time = time();
        $contentModule->update_time = time();
        $contentModule->save();
        echo "✓ content 模块注册成功\n";
    } else {
        $contentModule->is_installed = 1;
        $contentModule->status = 1;
        $contentModule->save();
        echo "✓ content 模块已更新\n";
    }

    // 注册 page 模块
    $pageModule = \app\model\Module::where('code', 'page')->find();
    if (!$pageModule) {
        $pageModule = new \app\model\Module();
        $pageModule->code = 'page';
        $pageModule->name = '单页管理';
        $pageModule->description = '单页管理模块，用于管理网站的单页面内容';
        $pageModule->version = '1.0.0';
        $pageModule->author = 'RskyCMS';
        $pageModule->icon = 'File';
        $pageModule->is_system = 1;
        $pageModule->sort = 10;
        $pageModule->is_installed = 1;
        $pageModule->status = 1;
        $pageModule->create_time = time();
        $pageModule->update_time = time();
        $pageModule->save();
        echo "✓ page 模块注册成功\n";
    } else {
        $pageModule->is_installed = 1;
        $pageModule->status = 1;
        $pageModule->save();
        echo "✓ page 模块已更新\n";
    }

    echo "\n所有模块注册完成！\n";
} catch (\Exception $e) {
    echo "✗ 注册失败: " . $e->getMessage() . "\n";
    echo "文件: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
