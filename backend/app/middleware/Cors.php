<?php

namespace app\middleware;

use think\Request;
use think\Response;
use think\facade\Log;

class Cors
{
    public function handle(Request $request, \Closure $next)
    {
        if ($request->method(true) === 'OPTIONS') {
            return $this->handlePreflight($request);
        }

        $response = $next($request);

        return $this->addCorsHeaders($request, $response);
    }

    protected function handlePreflight(Request $request): Response
    {
        $response = response('', 200);
        return $this->addCorsHeaders($request, $response);
    }

    protected function addCorsHeaders(Request $request, Response $response): Response
    {
        $allowedOrigins = array_map('trim', explode(',', env('CORS_ORIGINS', '*')));
        $origin = $request->header('origin') ?? '';
        $method = $request->method();
        $isDebug = env('APP_DEBUG', false);
        
        if ($isDebug) {
            Log::debug('[CORS Debug]', ['origin' => $origin, 'method' => $method, 'allowed_origins' => $allowedOrigins]);
        }

        // 安全检查：生产环境禁止使用通配符 *
        if (!$isDebug && in_array('*', $allowedOrigins)) {
            Log::warning('[CORS Security] 生产环境禁止使用通配符 * 作为 CORS_ORIGINS，请在 .env 中配置具体的域名列表');
            // 生产环境下移除通配符，强制要求显式配置
            $allowedOrigins = array_filter($allowedOrigins, fn($o) => $o !== '*');
            if (empty($allowedOrigins)) {
                Log::error('[CORS Security] CORS_ORIGINS 配置为空，跨域请求将被拒绝');
                return $response;
            }
        }

        // 构建CORS响应头
        $corsHeaders = [
            'Access-Control-Allow-Methods' => env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,PATCH,OPTIONS'),
            'Access-Control-Allow-Headers' => env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With'),
            'Access-Control-Max-Age' => env('CORS_MAX_AGE', '86400'),
        ];

        // 如果没有 Origin 头（如同源请求），添加通配符
        if (empty($origin)) {
            if ($isDebug) {
                Log::debug('[CORS Debug] No origin header, using wildcard');
            }
            $corsHeaders['Access-Control-Allow-Origin'] = '*';
        } elseif (in_array('*', $allowedOrigins)) {
            // 通配符配置（仅开发环境）
            $corsHeaders['Access-Control-Allow-Origin'] = '*';
            if ($isDebug) {
                Log::debug('[CORS Debug] Using wildcard origin');
            }
        } elseif (in_array($origin, $allowedOrigins)) {
            // 匹配的源
            $corsHeaders['Access-Control-Allow-Origin'] = $origin;
            $corsHeaders['Access-Control-Allow-Credentials'] = env('CORS_ALLOW_CREDENTIALS', 'true');
            if ($isDebug) {
                Log::debug('[CORS Debug] Origin allowed', ['origin' => $origin]);
            }
        } else {
            // 源不允许，仍然返回响应但不带CORS头
            if ($isDebug) {
                Log::warning('[CORS Debug] Origin not allowed', ['origin' => $origin]);
            }
            return $response;
        }

        // 一次性设置所有CORS响应头
        $response->header($corsHeaders);

        return $response;
    }
}