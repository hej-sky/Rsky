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

// 其他路径：如果物理文件存在则自行输出（带缓存校验头），否则走 ThinkPHP 路由
$docRoot = str_replace('\\', '/', realpath(__DIR__));
$staticPath = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$realPath = realpath($docRoot . $staticPath);

// 目录请求（如 /admin-cdn/）交给内置服务器处理目录索引
if ($realPath !== false && is_dir($realPath)) {
    return false;
}

if ($realPath !== false && is_file($realPath)) {
    $realUnix = str_replace('\\', '/', $realPath);
    $inRoot = strpos($realUnix, $docRoot . '/') === 0;
    $ext = strtolower(pathinfo($realUnix, PATHINFO_EXTENSION));
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // 越出站点根目录的路径不直接输出，交给 ThinkPHP 路由
    if (!$inRoot) {
        $_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
        require __DIR__ . '/index.php';
        return;
    }

    // PHP 脚本交给内置服务器执行；带 Range 的请求交回内置服务器处理分段；非 GET/HEAD 不自行输出
    if ($ext === 'php' || !empty($_SERVER['HTTP_RANGE']) || ($method !== 'GET' && $method !== 'HEAD')) {
        return false;
    }

    $mimeMap = [
        'html' => 'text/html; charset=UTF-8', 'htm' => 'text/html; charset=UTF-8',
        'css' => 'text/css; charset=UTF-8', 'js' => 'application/javascript; charset=UTF-8',
        'mjs' => 'application/javascript; charset=UTF-8', 'json' => 'application/json; charset=UTF-8',
        'map' => 'application/json', 'txt' => 'text/plain; charset=UTF-8',
        'xml' => 'application/xml', 'svg' => 'image/svg+xml',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'webp' => 'image/webp', 'bmp' => 'image/bmp', 'ico' => 'image/x-icon',
        'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'otf' => 'font/otf',
        'eot' => 'application/vnd.ms-fontobject', 'wasm' => 'application/wasm',
        'mp3' => 'audio/mpeg', 'mp4' => 'video/mp4', 'webm' => 'video/webm',
        'md' => 'text/markdown; charset=UTF-8', 'csv' => 'text/csv; charset=UTF-8',
    ];
    $mime = $mimeMap[$ext] ?? 'application/octet-stream';

    $mtime = filemtime($realPath);
    $size = filesize($realPath);
    $etag = '"' . dechex($mtime) . '-' . dechex($size) . '"';
    $lastModified = gmdate('D, d M Y H:i:s', $mtime) . ' GMT';

    /* 静态文件带 ETag/Last-Modified：同一次开发会话内浏览器只需 304 协商，
     * 不再重复下载 element-plus 等数 MB 的大文件，避免多 iframe 页签下的连接/缓冲压力 */
    // 带 hash 的构建产物（chunks/*.js）与版本化目录的库（vue/3.5.34/）内容不变、URL 永久有效，
    // 直接让浏览器长期缓存且不再发协商请求：多页签 iframe 场景下重复打开页面几乎零静态请求，
    // 避免 Windows 下 PHP 内置服务器高频建连导致 net::ERR_NO_BUFFER_SPACE。
    // views/*.js、shims、config/layout/style 等未带 hash 的文件保持 no-cache，改完刷新即生效。
    $isImmutable = strpos($requestUri, '/admin-cdn/js/admin-port/chunks/') === 0
        || strpos($requestUri, '/static/libs/vue/') === 0;
    header('Cache-Control: ' . ($isImmutable ? 'public, max-age=31536000, immutable' : 'no-cache'));
    header('ETag: ' . $etag);
    header('Last-Modified: ' . $lastModified);

    $notModified = false;
    $ifNoneMatch = $_SERVER['HTTP_IF_NONE_MATCH'] ?? '';
    $ifModifiedSince = $_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? '';
    if ($ifNoneMatch !== '') {
        $notModified = trim($ifNoneMatch) === $etag;
    } elseif ($ifModifiedSince !== '') {
        $since = strtotime($ifModifiedSince);
        $notModified = $since !== false && $since >= $mtime;
    }

    if ($notModified) {
        http_response_code(304);
        return;
    }

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . $size);
    if ($method === 'HEAD') {
        return;
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    readfile($realPath);
    return;
}

$_SERVER["SCRIPT_FILENAME"] = __DIR__ . '/index.php';
require __DIR__ . "/index.php";
