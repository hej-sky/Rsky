<?php
// +----------------------------------------------------------------------
// | Cookie 设置
// +----------------------------------------------------------------------
// 修复 P1-31: Cookie 安全加固
//  - secure: 生产环境启用（仅 HTTPS 传输）
//  - httponly: 启用（JavaScript 不可读取，防 XSS 窃取）
//  - samesite: Lax（防止 CSRF 跨站请求）
return [
    // cookie 保存时间（0 = 浏览器关闭即失效）
    'expire'    => 0,
    // cookie 保存路径
    'path'      => '/',
    // cookie 有效域名
    'domain'    => '',
    // 修复 P1-31: 生产环境启用安全传输（HTTPS only）
    'secure'    => env('APP_ENV', 'production') === 'production',
    // 修复 P1-31: 启用 httponly（防 XSS 窃取 Cookie）
    'httponly'  => true,
    // 是否使用 setcookie
    'setcookie' => true,
    // 修复 P1-31: Lax 模式防止 CSRF（Strict 太严格，部分场景可用性差）
    'samesite'  => 'Lax',
];
