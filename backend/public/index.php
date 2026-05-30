<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2019 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

use think\App;

// [ 应用入口文件 ]

require __DIR__ . '/../vendor/autoload.php';

// 加载开发环境配置
$envFile = __DIR__ . '/../.env.development';
if (file_exists($envFile)) {
    $dotenv = \Dotenv\Dotenv::createImmutable(dirname($envFile));
    $dotenv->load();
}

// 执行HTTP应用并响应
$app = new App(dirname(__DIR__) . '/');

$app->initialize();

$http = $app->http;

$routePath = $http->getRoutePath();
if (is_dir($routePath)) {
    $files = glob($routePath . '*.php');
    foreach ($files as $file) {
        include $file;
    }
}

$http->setRoutePath('');

$response = $http->run();

$response->send();

$http->end($response);
