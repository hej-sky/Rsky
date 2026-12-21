<?php

/**
 * 解析 CORS_ORIGINS 环境变量为数组
 *
 * 修复 P1-36:
 * 1. 增加 CORS 冲突检测：`*` + credentials=true 是非法组合（W3C 规范禁止）
 *    检测到冲突时记录到日志并强制去除 `*` 或关闭 credentials
 * 2. 校验 origin 格式（必须是 http(s):// 开头的 URL）
 * 3. 过滤空值、注释行、明显的 dev 地址（生产环境）
 *
 * 返回：array origin 列表
 */

/**
 * 校验单个 origin 字符串是否合法
 */
function isValidCorsOrigin(string $origin): bool
{
    if (empty($origin)) return false;
    if ($origin === '*') return true;
    // 必须是 http:// 或 https:// 开头
    return (bool) preg_match('#^https?://[^\s]+$#i', $origin);
}

/**
 * 修复 P1-36: 检测 `*` + credentials 冲突
 * W3C 规范：Access-Control-Allow-Origin: * 与 credentials 一起使用是非法的
 */
function detectCorsConflict(array $origins, bool $credentials): ?string
{
    $hasWildcard = in_array('*', $origins, true);
    if ($hasWildcard && $credentials) {
        return '检测到 CORS 冲突：Access-Control-Allow-Origin: * 与 allow_credentials=true 不兼容（W3C 规范禁止）';
    }
    return null;
}

/**
 * 修复 P1-36: 解析并校验 CORS_ORIGINS
 *
 * @param string $envValue CORS_ORIGINS 原始字符串（逗号分隔）
 * @param bool   $isProduction 是否生产环境（生产环境过滤 dev 地址）
 * @return array 解析后的 origin 数组
 */
function parseCorsOrigins($envValue, bool $isProduction = false): array
{
    if (empty($envValue)) {
        // 未配置 CORS_ORIGINS 时回退到 APP_URL（同样来自环境变量，代码内不写死域名/端口）
        $fallback = trim((string) env('APP_URL', ''));
        if ($fallback !== '' && isValidCorsOrigin($fallback)) {
            return [rtrim($fallback, '/')];
        }
        // 再无配置：仅同源请求（不带 Origin）可用，跨域请求将被拒绝
        return [];
    }

    $envValue = trim((string) $envValue);
    if ($envValue === '*') {
        return ['*'];
    }

    $origins = array_filter(array_map('trim', explode(',', $envValue)), function ($o) {
        return !empty($o);
    });

    // 修复 P1-36: 过滤无效格式
    $origins = array_values(array_filter($origins, function ($o) {
        return isValidCorsOrigin($o);
    }));

    // 修复 P1-36: 生产环境过滤 dev 地址（避免误暴露到生产）
    if ($isProduction) {
        $origins = array_values(array_filter($origins, function ($o) {
            // 拒绝 localhost / 127.0.0.1 / 私有 IP
            if ($o === '*') return true;
            $lower = strtolower($o);
            if (strpos($lower, 'localhost') !== false) return false;
            if (strpos($lower, '127.0.0.1') !== false) return false;
            if (preg_match('#^https?://10\.|^https?://192\.168\.|^https?://172\.(1[6-9]|2\d|3[01])\.#i', $o)) {
                return false;
            }
            return true;
        }));
    }

    return array_values($origins);
}

$origins = parseCorsOrigins(env('CORS_ORIGINS', ''), env('APP_ENV', 'production') === 'production');
$allowCredentials = (bool) env('CORS_ALLOW_CREDENTIALS', true);

// 修复 P1-36: 检测冲突并自动降级
$conflict = detectCorsConflict($origins, $allowCredentials);
if ($conflict !== null) {
    // 记录到运行时日志（生产环境强制降级，避免浏览器直接拒绝）
    try {
        \think\facade\Log::warning($conflict, [
            'origins' => $origins,
            'allow_credentials' => $allowCredentials,
        ]);
    } catch (\Throwable $e) {
        // 忽略日志错误
    }
    // 降级策略：关闭 credentials
    $allowCredentials = false;
}

return [
    'paths'                     => [],
    'origin'                    => $origins,
    'allow_credentials'         => $allowCredentials,
    'allow_methods'             => array_map('trim', explode(',', env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,OPTIONS'))),
    'allow_headers'             => array_map('trim', explode(',', env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With,X-CSRF-Token'))),
    'exposed_headers'           => ['X-RateLimit-Limit', 'X-RateLimit-Remaining'],
    'max_age'                   => env('CORS_MAX_AGE', 3600),
    'supports_credentials'      => $allowCredentials,
];
