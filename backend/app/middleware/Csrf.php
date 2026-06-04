<?php
declare (strict_types = 1);

namespace app\middleware;

use think\Request;
use think\facade\Cache;

/**
 * CSRF 防护中间件
 *
 * 修复 P1-1: 后台写接口增加 CSRF 防护
 *
 * 实现机制：
 * 1. GET 请求：生成 csrf_token 写入 session，响应头返回（前端保存到 meta 标签）
 * 2. POST/PUT/DELETE/PATCH 请求：校验请求头 X-CSRF-Token 与 session 中值一致
 * 3. 校验使用 hash_equals 防止时序攻击
 * 4. 豁免白名单（如微信回调、外部 API 接入）
 *
 * 注意：当前架构以 JWT 为鉴权主体，本中间件提供纵深防御
 *   - JWT 防止凭证泄露后被外部使用
 *   - CSRF 防止已认证用户在不知情情况下被诱导发起请求
 */
class Csrf
{
    /**
     * 存储 key 前缀
     */
    protected const SESSION_KEY = 'csrf_token:';

    /**
     * Token 有效期（秒）
     */
    protected const TOKEN_TTL = 7200;

    /**
     * 豁免路由（不进行 CSRF 校验）
     * 例如：微信回调、第三方支付回调、文件上传等
     */
    protected array $exemptRoutes = [
        'wechat/handle',
        'wechat/callback',
        'payment/notify',
        'upload',
    ];

    /**
     * 不需要 CSRF 校验的 HTTP 方法
     */
    protected array $safeMethods = ['GET', 'HEAD', 'OPTIONS'];

    public function handle(Request $request, \Closure $next)
    {
        $method = strtoupper($request->method());

        // 安全方法直接放行
        if (in_array($method, $this->safeMethods, true)) {
            return $this->ensureToken($request, $next);
        }

        // 写操作进行 CSRF 校验
        $path = $request->pathinfo();
        foreach ($this->exemptRoutes as $exempt) {
            if (str_starts_with($path, $exempt)) {
                return $next($request);
            }
        }

        $clientToken = $request->header('X-CSRF-Token', '');
        if (empty($clientToken)) {
            return json([
                'code' => 419,
                'message' => 'CSRF Token 缺失，请刷新页面后重试',
                'data' => null,
            ], 419);
        }

        $sessionId = $request->header('X-Session-Id', $request->cookie('PHPSESSID', ''));
        if (empty($sessionId)) {
            return json([
                'code' => 419,
                'message' => 'Session 缺失，请刷新页面后重试',
                'data' => null,
            ], 419);
        }

        $serverToken = Cache::get(self::SESSION_KEY . $sessionId);
        if (empty($serverToken)) {
            return json([
                'code' => 419,
                'message' => 'CSRF Token 已过期，请刷新页面后重试',
                'data' => null,
            ], 419);
        }

        // 使用 hash_equals 防止时序攻击
        if (!hash_equals($serverToken, $clientToken)) {
            return json([
                'code' => 419,
                'message' => 'CSRF Token 校验失败',
                'data' => null,
            ], 419);
        }

        return $next($request);
    }

    /**
     * 为 GET 请求确保 session 中有 csrf_token
     */
    protected function ensureToken(Request $request, \Closure $next)
    {
        $sessionId = $request->cookie('PHPSESSID', '');
        if (!empty($sessionId)) {
            $existing = Cache::get(self::SESSION_KEY . $sessionId);
            if (empty($existing)) {
                $token = bin2hex(random_bytes(32));
                Cache::set(self::SESSION_KEY . $sessionId, $token, self::TOKEN_TTL);
            }
        }

        return $next($request);
    }

    /**
     * 获取当前 Session 的 CSRF Token
     * 供 GET /csrf-token 接口调用
     */
    public static function getToken(string $sessionId): string
    {
        $existing = Cache::get(self::SESSION_KEY . $sessionId);
        if (empty($existing)) {
            $existing = bin2hex(random_bytes(32));
            Cache::set(self::SESSION_KEY . $sessionId, $existing, self::TOKEN_TTL);
        }
        return $existing;
    }
}
