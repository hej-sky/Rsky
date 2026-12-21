<?php
declare (strict_types = 1);

namespace app\middleware;

use think\Request;
use think\facade\Cache;
use think\facade\Config;

/**
 * CSRF 防护中间件
 *
 * 实现机制：
 * 1. GET 请求：生成 csrf_token 写入 Cache，通过 Cookie 返回给前端
 * 2. POST/PUT/DELETE/PATCH 请求：校验请求头 X-CSRF-Token 与 Cache 中值一致
 * 3. 校验使用 hash_equals 防止时序攻击
 * 4. 豁免白名单（如微信回调、外部 API 接入）
 * 5. 客户端标识支持 JWT Token、Session ID、IP 三级回退
 *
 * 配置文件：config/csrf.php
 * 环境变量：CSRF_ENABLED / CSRF_TOKEN_TTL
 *
 * 注意：当前架构以 JWT 为鉴权主体，本中间件提供纵深防御
 *   - JWT 防止凭证泄露后被外部使用
 *   - CSRF 防止已认证用户在不知情情况下被诱导发起请求
 */
class Csrf
{
    /**
     * Cache 存储 key 前缀
     */
    protected string $cacheKeyPrefix;

    /**
     * Token 有效期（秒）
     */
    protected int $tokenTtl;

    /**
     * 豁免路由（不进行 CSRF 校验）
     */
    protected array $exemptRoutes;

    /**
     * 安全 HTTP 方法（不需要 CSRF 校验）
     */
    protected array $safeMethods;

    /**
     * Cookie 配置
     */
    protected array $cookieConfig;

    /**
     * Token 传递模式
     * - cookie_only: 仅依赖 Cookie
     * - double_submit: 双重提交 Cookie（响应头 + Cookie）
     */
    protected string $deliveryMode;

    public function __construct()
    {
        $config = Config::get('csrf', []);
        $this->cacheKeyPrefix = $config['cache_key_prefix'] ?? 'csrf_token:';
        $this->tokenTtl = $config['token_ttl'] ?? 7200;
        $this->exemptRoutes = $config['exempt_routes'] ?? [
            'wechat/handle',
            'wechat/callback',
            'payment/notify',
            'upload/image',
            'upload/images',
            'upload/file',
            'upload/video',
            'upload/audio',
        ];
        $this->safeMethods = $config['safe_methods'] ?? ['GET', 'HEAD', 'OPTIONS'];
        $this->cookieConfig = $config['cookie'] ?? [
            'name' => 'csrf_token',
            'path' => '/',
            'domain' => '',
            'secure' => false,
            'httponly' => false,
            'samesite' => 'Lax',
        ];
        $this->deliveryMode = $config['delivery_mode'] ?? 'cookie_only';
    }

    public function handle(Request $request, \Closure $next)
    {
        // 配置中可关闭 CSRF（如开发环境调试 API）
        $config = Config::get('csrf', []);
        if (!($config['enabled'] ?? true)) {
            return $next($request);
        }

        $method = strtoupper($request->method());

        // 安全方法：确保有 CSRF token 并设置 Cookie
        if (in_array($method, $this->safeMethods, true)) {
            return $this->ensureToken($request, $next);
        }

        // 写操作进行 CSRF 校验
        $path = $request->pathinfo();
        // 安全加固(2026-12-19)：豁免路由改为精确匹配。
        // 原用 str_starts_with 前缀匹配，攻击者可构造如 wechat/handle/../system/clearCache 之类的路径
        // 命中豁免前缀从而绕过 CSRF 校验；配置注释亦明确要求「精确匹配，不使用前缀通配」。
        if (in_array($path, $this->exemptRoutes, true)) {
            return $next($request);
        }

        // 获取客户端标识
        $identity = $this->getIdentity($request);

        $clientToken = $request->header('X-CSRF-Token', '');
        if (empty($clientToken)) {
            return json([
                'code' => 419,
                'message' => 'CSRF Token 缺失，请刷新页面后重试',
                'data' => null,
            ], 419);
        }

        $serverToken = Cache::get($this->cacheKeyPrefix . $identity);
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
     * 为 GET 请求确保 Cache 中有 csrf_token，并通过 Cookie 和响应头返回给前端
     */
    protected function ensureToken(Request $request, \Closure $next)
    {
        $identity = $this->getIdentity($request);
        $existing = Cache::get($this->cacheKeyPrefix . $identity);

        if (empty($existing)) {
            $existing = bin2hex(random_bytes(32));
            Cache::set($this->cacheKeyPrefix . $identity, $existing, $this->tokenTtl);
        }

        // 通过 Cookie 将 CSRF Token 返回给前端
        // CLI 模式下（如测试脚本）无法设置 Cookie，跳过
        if (PHP_SAPI !== 'cli') {
            $secure = $this->cookieConfig['secure'] ?? false;
            if (is_string($secure)) {
                $secure = filter_var($secure, FILTER_VALIDATE_BOOLEAN);
            }
            setcookie($this->cookieConfig['name'] ?? 'csrf_token', $existing, [
                'expires'  => time() + $this->tokenTtl,
                'path'     => $this->cookieConfig['path'] ?? '/',
                'domain'   => $this->cookieConfig['domain'] ?? '',
                'secure'   => (bool) $secure,
                'httponly'  => $this->cookieConfig['httponly'] ?? false,
                'samesite'  => $this->cookieConfig['samesite'] ?? 'Lax',
            ]);
        }

        // 双重提交 Cookie 模式：额外通过响应头 X-CSRF-Token 传 Token 给前端
        // 优势: Cookie 可设为 httponly=true（防 XSS 窃取），前端从响应头读取
        $response = $next($request);
        if ($this->deliveryMode === 'double_submit' && method_exists($response, 'header')) {
            $response->header(['X-CSRF-Token' => $existing]);
        }
        return $response;
    }

    /**
     * 获取客户端标识（支持 JWT、Session、IP 三级回退）
     *
     * 优先级：
     * 1. JWT Token hash — 绑定已认证用户，JWT 变化时自动刷新
     * 2. Session ID — 兼容传统 session 场景
     * 3. IP 地址 — 兜底方案，仅提供基础隔离
     */
    protected function getIdentity(Request $request): string
    {
        // 优先从 JWT Token 获取标识
        $authHeader = $request->header('Authorization', '');
        if (str_starts_with($authHeader, 'Bearer ')) {
            return 'jwt:' . md5(substr($authHeader, 7));
        }

        // 其次从 X-Session-Id 或 PHPSESSID cookie 获取
        $sessionId = $request->header('X-Session-Id', $request->cookie('PHPSESSID', ''));
        if (!empty($sessionId)) {
            return 'sid:' . $sessionId;
        }

        // 最后用 IP 地址
        return 'ip:' . $request->ip();
    }

    /**
     * 获取指定标识的 CSRF Token（不存在则自动创建）
     * 供 GET /csrf-token 接口调用
     */
    public static function getToken(string $identity): string
    {
        $cacheKeyPrefix = Config::get('csrf.cache_key_prefix', 'csrf_token:');
        $tokenTtl = Config::get('csrf.token_ttl', 7200);

        $existing = Cache::get($cacheKeyPrefix . $identity);
        if (empty($existing)) {
            $existing = bin2hex(random_bytes(32));
            Cache::set($cacheKeyPrefix . $identity, $existing, $tokenTtl);
        }
        return $existing;
    }
}
