<?php

declare(strict_types=1);

namespace app\middleware;

use Closure;
use think\facade\Cache;
use think\Request;
use think\Response;

/**
 * 限流中间件
 *
 * 修复 P1-32: 增加 API 限流防护，避免：
 * - 暴力破解登录
 * - 高频爬虫
 * - 业务接口被刷导致 CPU/带宽打满
 *
 * 策略：滑动窗口/固定窗口计数器（基于 Cache）
 * - 默认 60 秒内允许 60 次请求
 * - 可通过参数覆盖默认值
 * - 按 IP + 路由 分别计数
 *
 * 使用：
 *   Route::group('api/v1', function () {
 *       // ...
 *   })->middleware(\app\middleware\RateLimit::class, ['limit' => 60, 'window' => 60]);
 */
class RateLimit
{
    /**
     * 默认限制：60 秒内最多 60 次
     */
    public function handle(Request $request, Closure $next, string $limit = '60', string $window = '60'): Response
    {
        $limit = (int) $limit;
        $window = (int) $window;

        // 修复 P1-32: 客户端标识（优先 user_id，否则 IP）
        $userId = $request->user_id ?? null;
        $ip = $request->ip();
        $path = '/' . ltrim($request->pathinfo(), '/');

        $identity = $userId ? "u:{$userId}" : "ip:{$ip}";
        $cacheKey = "ratelimit:{$identity}:{$path}:" . floor(time() / $window);

        // 修复 P1-32: 原子自增（Cache::inc 默认带锁）
        try {
            $current = Cache::inc($cacheKey);
        } catch (\Throwable $e) {
            // Cache 故障时降级为放行（fail-open），不阻塞业务
            return $next($request);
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
        // 透传剩余配额（需 Response 支持 header）
        if (method_exists($response, 'header')) {
            $response->header([
                'X-RateLimit-Limit' => (string) $limit,
                'X-RateLimit-Remaining' => (string) max(0, $limit - $current),
            ]);
        }
        return $response;
    }
}
