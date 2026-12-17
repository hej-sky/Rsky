<?php
/**
 * CSRF 防护配置
 *
 * 可根据环境切换配置（如开发环境可关闭 CSRF 以便 API 调试）
 * 环境变量覆盖优先级：.env > config/csrf.php > 默认值
 *
 * 双重提交 Cookie 模式 (Double Submit Cookie)：
 * - Token 通过响应头 X-CSRF-Token 返回给前端（推荐）
 * - 同时通过 Cookie 设置（httponly=true，防 XSS 窃取）
 * - 前端 JS 读取响应头 X-CSRF-Token，放入请求头 X-CSRF-Token 发送
 * - 后端比对：客户端请求头 Token == 服务端 Cache 中 Token
 */
return [
    // 是否启用 CSRF 防护（生产环境必须开启）
    'enabled' => (bool) env('CSRF_ENABLED', true),

    // Token 有效期（秒）
    'token_ttl' => (int) env('CSRF_TOKEN_TTL', 7200),

    // Cache 存储 key 前缀
    'cache_key_prefix' => 'csrf_token:',

    // 豁免路由（不进行 CSRF 校验）
    // 微信回调、第三方支付回调等外部接入接口必须豁免
    // 注意: 使用精确匹配，不使用前缀通配，避免误伤其他 upload/* 接口
    'exempt_routes' => [
        'wechat/handle',
        'wechat/callback',
        'payment/notify',
        // 上传接口使用 multipart/form-data，CSRF Token 难以放入请求头
        // 仅豁免已知图片上传路径，其他 upload/* 路径仍受 CSRF 保护
        'upload/image',
        'upload/images',
        'upload/file',
        'upload/video',
        'upload/audio',
    ],

    // 安全 HTTP 方法（不需要 CSRF 校验）
    'safe_methods' => ['GET', 'HEAD', 'OPTIONS'],

    // 加固: Token 传递模式
    // - 'double_submit': 双重提交 Cookie（推荐，httponly 可设为 true）
    //   Token 通过响应头 X-CSRF-Token 传给前端，前端从响应头读取
    // - 'cookie_only': 仅依赖 Cookie（默认，前端从 document.cookie 读取）
    //   兼容旧前端，但 httponly 必须为 false
    'delivery_mode' => env('CSRF_DELIVERY_MODE', 'cookie_only'),

    // Cookie 配置
    'cookie' => [
        'name'     => 'csrf_token',   // Cookie 名称
        'path'     => '/',            // Cookie 路径
        'domain'   => '',             // Cookie 域名（空=当前域）
        // 加固: 生产环境强制启用 HTTPS only
        // 通过 CSRF_COOKIE_SECURE=true 显式控制，反向代理环境下不再依赖 isSsl() 推断
        'secure'   => env('CSRF_COOKIE_SECURE', env('APP_ENV', 'production') === 'production'),
        // 加固: 双重提交 Cookie 模式下 httponly 可设为 true（防 XSS 窃取）
        // cookie_only 模式下必须为 false（前端 JS 需读取 document.cookie）
        'httponly'  => env('CSRF_COOKIE_HTTPONLY', env('CSRF_DELIVERY_MODE', 'cookie_only') === 'double_submit'),
        'samesite'  => 'Lax',         // Lax 防止 CSRF 跨站请求
    ],
];

