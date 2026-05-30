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
        $origin = $request->header('origin', '');
        $method = $request->method();
        
        if (env('APP_DEBUG', false)) {
            Log::debug('[CORS Debug]', ['origin' => $origin, 'method' => $method, 'allowed_origins' => $allowedOrigins]);
        }

        // 如果没有 Origin 头（如同源请求），直接放行
        if (empty($origin)) {
            if (env('APP_DEBUG', false)) {
                Log::debug('[CORS Debug] No origin header, skipping CORS check');
            }
            // 对于同源请求，添加基本的响应头
            $response->header([
                'Access-Control-Allow-Methods' => env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,PATCH,OPTIONS'),
                'Access-Control-Allow-Headers' => env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With'),
                'Access-Control-Max-Age' => env('CORS_MAX_AGE', '86400'),
            ]);
            return $response;
        }

        if (in_array('*', $allowedOrigins)) {
            $response->header([
                'Access-Control-Allow-Origin' => '*',
            ]);
            if (env('APP_DEBUG', false)) {
                Log::debug('[CORS Debug] Using wildcard origin');
            }
        } elseif (in_array($origin, $allowedOrigins)) {
            $response->header([
                'Access-Control-Allow-Origin' => $origin,
                'Access-Control-Allow-Credentials' => env('CORS_ALLOW_CREDENTIALS', 'true'),
            ]);
            if (env('APP_DEBUG', false)) {
                Log::debug('[CORS Debug] Origin allowed', ['origin' => $origin]);
            }
        } else {
            if (env('APP_DEBUG', false)) {
                Log::warning('[CORS Debug] Origin not allowed', ['origin' => $origin]);
            }
            return $response;
        }

        $response->header([
            'Access-Control-Allow-Methods' => env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,PATCH,OPTIONS'),
            'Access-Control-Allow-Headers' => env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With'),
            'Access-Control-Max-Age' => env('CORS_MAX_AGE', '86400'),
        ]);

        return $response;
    }
}