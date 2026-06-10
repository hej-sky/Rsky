<?php

declare(strict_types=1);

namespace app\middleware;

use Closure;
use think\facade\Cache;
use think\facade\Config;
use think\Request;
use think\Response;

/**
 * 限流中间件
 *
 * 增加 API 限流防护，避免：
 * - 暴力破解登录
 * - 高频爬虫
 * - 业务接口被刷导致 CPU/带宽打满
 *
 * 策略：固定窗口计数器（基于 Cache）
 * - 默认 60 秒内允许 60 次请求（可通过 config/rate_limit.php 配置）
 * - 可通过路由参数覆盖默认值
 * - 按 IP + 路由 分别计数
 *
 * 配置文件：config/rate_limit.php
 * 环境变量：RATE_LIMIT_ENABLED / RATE_LIMIT_DEFAULT_LIMIT / RATE_LIMIT_DEFAULT_WINDOW
 */
class RateLimit
{
    public function handle(Request $request, Closure $next, string $limit = '0', string $window = '0'): Response
    {
        $config = Config::get('rate_limit', []);

        // 配置中可关闭限流（如开发环境调试）
        if (!($config['enabled'] ?? true)) {
            return $next($request);
        }

        // 路由参数优先，未指定则使用配置中的默认值
        $defaultLimit = $config['default']['limit'] ?? 60;
        $defaultWindow = $config['default']['window'] ?? 60;
        $limit = (int)($limit > 0 ? $limit : $defaultLimit);
        $window = (int)($window > 0 ? $window : $defaultWindow);

        // 客户端标识（优先 user_id，否则 IP）
        $userId = $request->user_id ?? null;
        $ip = $request->ip();
        $path = '/' . ltrim($request->pathinfo(), '/');

        $identity = $userId ? "u:{$userId}" : "ip:{$ip}";
        $cacheKey = "ratelimit:{$identity}:{$path}:" . floor(time() / $window);

        // 原子自增（Cache::inc 默认带锁）
        try {
            $current = Cache::inc($cacheKey);
        } catch (\Throwable $e) {
            // Cache 故障时根据配置决定降级策略
            $failOpen = $config['fail_open'] ?? true;
            if ($failOpen) {
                return $next($request);
            }
            return json([
                'code' => 503,
                'message' => '服务暂时不可用，请稍后再试',
                'data' => null,
            ], 503);
        }

        if ($current === 1) {
            // 第一次写入需要设置过期
            Cache::set($cacheKey, 1, $window);
        }

        if ($current > $limit) {
            return json([
                'code' => 429,
                'message' => '请求过于频繁，请稍后再试',
                'data' => [
                    'retry_after' => $window,
                    'limit' => $limit,
                ],
            ], 429)->header([
                'Retry-After' => (string) $window,
                'X-RateLimit-Limit' => (string) $limit,
                'X-RateLimit-Remaining' => '0',
            ]);
        }

        $response = $next($request);
        // 透传剩余配额
        if (method_exists($response, 'header')) {
            $response->header([
                'X-RateLimit-Limit' => (string) $limit,
                'X-RateLimit-Remaining' => (string) max(0, $limit - $current),
            ]);
        }
        return $response;
    }
}
