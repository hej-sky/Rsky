<?php
return [
    // 前端项目路由前缀 - 新路径方案：/api/v1/
    'frontend' => [
        'prefix' => env('ROUTE_PREFIX_FRONTEND', 'api/v1'),
        'enabled' => true,
    ],
    
    // 后台管理路由前缀 - 新路径方案：/api/admin/v1/
    'admin' => [
        'prefix' => env('ROUTE_PREFIX_ADMIN', 'api/admin/v1'),
        'enabled' => true,
    ],
];
