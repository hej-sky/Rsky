<?php
// +----------------------------------------------------------------------
// | 会话设置
// +----------------------------------------------------------------------

return [
    // session name
    'name'           => 'PHPSESSID',
    // SESSION_ID的提交变量,解决flash上传跨域
    'var_session_id' => '',
    // 驱动方式 支持file cache
    // SESSION_DRIVER=redis 时走缓存驱动（type=cache）：
    // 此前 store=null 会跟随 CACHE_DRIVER —— 当 CACHE_DRIVER=file 时会话实际落回
    // File 缓存，与 SESSION_DRIVER=redis 的预期不符（多机部署时会出现会话不同步）。
    // 现显式指定 auto_redis 存储（Redis 可用时落 Redis，故障时自动降级 File）。
    'type'           => env('SESSION_DRIVER', 'file') === 'redis' ? 'cache' : env('SESSION_DRIVER', 'file'),
    // 存储连接标识 当type使用cache的时候有效
    'store'          => env('SESSION_DRIVER', 'file') === 'redis' ? 'auto_redis' : null,
    // 过期时间
    'expire'         => env('SESSION_EXPIRE', 1440),
    // 前缀
    'prefix'         => '',
];
