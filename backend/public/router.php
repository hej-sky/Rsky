<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2019 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
// $Id$

// =====================================================================
// 开发服务器路由配置
// ---------------------------------------------------------------------
// 原理：
//   - PHP 内置服务器会先检查请求的物理文件是否存在
//   - 如果存在，return false 让服务器直接返回静态文件
//   - 如果不存在，将请求转发给 index.php 由 ThinkPHP 路由处理
//
// 特殊处理：
//   - /site/* 路径：即使物理文件存在，也必须走 ThinkPHP 路由
//     （因为这些是 Think 模板文件，需要控制器渲染后才能输出）
//   - /page/* 和 /page-jquery/* 路径：作为静态文件直接返回
//     （这些是纯 HTML 页面，不需要后端渲染）
// =====================================================================

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// /site/* 路径必须走 ThinkPHP 路由（模板需要控制器渲染）
if (strpos($requestUri, '/site') === 0) {
    // PHP 内置服务器会在存在物理文件时把 SCRIPT_NAME 解析为该文件、剩余部分放入 PATH_INFO。
    // 例如 /site/about/team 命中 about/index.html 后：SCRIPT_NAME=/site/about/index.html、PATH_INFO=/team，
    // 导致 ThinkPHP 算出的 pathinfo 变成 site/about/index.html/team 而 404。
    // 这里统一重置为入口脚本，让 ThinkPHP 直接从 REQUEST_URI 解析真实路径。
    $_SERVER["SCRIPT_NAME"] = '/index.php';
    $_SERVER["SCRIPT_FILENAME"] = __DIR__ . '/index.php';
    unset($_SERVER["PATH_INFO"]);
    $_SERVER["PATH_INFO"] = '';
    require __DIR__ . "/index.php";
    return;
}

// 其他路径：如果物理文件存在则直接返回，否则走 ThinkPHP 路由
if (is_file($_SERVER["DOCUMENT_ROOT"] . $_SERVER["SCRIPT_NAME"])) {
    return false;
} else {
    $_SERVER["SCRIPT_FILENAME"] = __DIR__ . '/index.php';
    require __DIR__ . "/index.php";
}
