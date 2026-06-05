<?php

declare(strict_types=1);

namespace app\tests\Unit;

use PHPUnit\Framework\TestCase;
use think\facade\Cache;
use think\Request;
use app\middleware\Csrf;

/**
 * CSRF 防护中间件单元测试
 *
 * 覆盖场景：
 * - 身份识别（JWT / Session / IP 三级回退）
 * - Token 生成与 Cache 存储
 * - 写操作 CSRF 校验（缺失 / 正确 / 错误 / 过期）
 * - 豁免路由（微信回调等）
 * - GET 请求放行 + Token 生成
 * - hash_equals 防时序攻击
 * - 跨用户 Token 隔离
 */
class CsrfMiddlewareTest extends TestCase
{
    private Csrf $csrf;

    private string $testIdentity;

    protected function setUp(): void
    {
        parent::setUp();
        $this->csrf = new Csrf();
        $this->testIdentity = 'jwt:' . md5('test_jwt_token_123');
        Cache::delete('csrf_token:' . $this->testIdentity);
    }

    protected function tearDown(): void
    {
        Cache::delete('csrf_token:' . $this->testIdentity);
        Cache::delete('csrf_token:' . 'jwt:' . md5('user_a_token'));
        Cache::delete('csrf_token:' . 'jwt:' . md5('user_b_token'));
        parent::tearDown();
    }

    // ========================================================================
    // 辅助方法
    // ========================================================================

    /**
     * 创建模拟请求
     */
    private function createMockRequest(
        string $method,
        string $path,
        array $headers = [],
        array $cookies = []
    ): Request {
        $request = new Request();
        $request->setMethod($method);
        $request->setPathinfo($path);

        // 设置 headers（ThinkPHP header 名小写，用 - 分隔）
        $normalizedHeaders = [];
        foreach ($headers as $key => $value) {
            $normalizedHeaders[str_replace('_', '-', strtolower($key))] = $value;
        }
        $request->withHeader($normalizedHeaders);

        if (!empty($cookies)) {
            $request->withCookie($cookies);
        }

        $request->withServer(array_merge($_SERVER, [
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTPS' => '',
            'REQUEST_URI' => '/' . $path,
        ]));

        return $request;
    }

    /**
     * 通过反射调用 getIdentity 方法
     */
    private function invokeGetIdentity(Request $request): string
    {
        $reflection = new \ReflectionClass($this->csrf);
        $method = $reflection->getMethod('getIdentity');
        $method->setAccessible(true);
        return $method->invoke($this->csrf, $request);
    }

    // ========================================================================
    // 测试 1: 身份识别
    // ========================================================================

    public function testIdentityFromJwt(): void
    {
        $request = $this->createMockRequest('GET', 'api/admin/v1/test', [
            'Authorization' => 'Bearer test_jwt_token_123',
        ]);
        $identity = $this->invokeGetIdentity($request);
        $this->assertSame('jwt:' . md5('test_jwt_token_123'), $identity);
    }

    public function testIdentityFromSession(): void
    {
        $request = $this->createMockRequest('GET', 'api/admin/v1/test', [], ['PHPSESSID' => 'sess_abc123']);
        $identity = $this->invokeGetIdentity($request);
        $this->assertSame('sid:sess_abc123', $identity);
    }

    public function testIdentityFallbackToIp(): void
    {
        $request = $this->createMockRequest('GET', 'api/admin/v1/test');
        $identity = $this->invokeGetIdentity($request);
        $this->assertStringStartsWith('ip:', $identity);
    }

    // ========================================================================
    // 测试 2: Token 生成与存储
    // ========================================================================

    public function testTokenGeneration(): void
    {
        $token = Csrf::getToken($this->testIdentity);
        $this->assertNotEmpty($token);
        $this->assertSame(64, strlen($token)); // 32 bytes hex = 64 chars
    }

    public function testTokenStoredInCache(): void
    {
        $token = Csrf::getToken($this->testIdentity);
        $cached = Cache::get('csrf_token:' . $this->testIdentity);
        $this->assertSame($token, $cached);
    }

    public function testTokenConsistentOnRepeatCall(): void
    {
        $token1 = Csrf::getToken($this->testIdentity);
        $token2 = Csrf::getToken($this->testIdentity);
        $this->assertSame($token1, $token2);
    }

    // ========================================================================
    // 测试 3: 写操作 CSRF 校验
    // ========================================================================

    public function testPostWithoutCsrfTokenReturns419(): void
    {
        $request = $this->createMockRequest('POST', 'api/admin/v1/wechat/saveSettings', [
            'Authorization' => 'Bearer test_jwt_token_123',
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(419, $data['code']);
    }

    public function testPostWithValidCsrfTokenPasses(): void
    {
        $token = Csrf::getToken($this->testIdentity);
        $request = $this->createMockRequest('POST', 'api/admin/v1/wechat/saveSettings', [
            'Authorization' => 'Bearer test_jwt_token_123',
            'X-CSRF-Token' => $token,
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(200, $data['code']);
    }

    public function testPostWithInvalidCsrfTokenReturns419(): void
    {
        $request = $this->createMockRequest('POST', 'api/admin/v1/wechat/saveSettings', [
            'Authorization' => 'Bearer test_jwt_token_123',
            'X-CSRF-Token' => 'invalid_token_value',
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(419, $data['code']);
    }

    public function testPostWithExpiredCsrfTokenReturns419(): void
    {
        $token = Csrf::getToken($this->testIdentity);
        Cache::delete('csrf_token:' . $this->testIdentity);

        $request = $this->createMockRequest('POST', 'api/admin/v1/wechat/saveSettings', [
            'Authorization' => 'Bearer test_jwt_token_123',
            'X-CSRF-Token' => $token,
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(419, $data['code']);
    }

    // ========================================================================
    // 测试 4: 豁免路由
    // ========================================================================

    public function testWechatHandleExemptFromCsrf(): void
    {
        $request = $this->createMockRequest('POST', 'wechat/handle');
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(200, $data['code']);
    }

    public function testWechatCallbackExemptFromCsrf(): void
    {
        $request = $this->createMockRequest('GET', 'wechat/callback');
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(200, $data['code']);
    }

    // ========================================================================
    // 测试 5: GET 请求放行
    // ========================================================================

    public function testGetRequestPassesAndGeneratesToken(): void
    {
        $request = $this->createMockRequest('GET', 'api/admin/v1/wechat/config', [
            'Authorization' => 'Bearer test_jwt_token_123',
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(200, $data['code']);

        // GET 后 Cache 中应有 token
        $cached = Cache::get('csrf_token:' . $this->testIdentity);
        $this->assertNotEmpty($cached);
    }

    // ========================================================================
    // 测试 6: 安全特性
    // ========================================================================

    public function testCaseSensitiveTokenComparison(): void
    {
        $token = Csrf::getToken($this->testIdentity);
        $request = $this->createMockRequest('POST', 'api/admin/v1/wechat/saveSettings', [
            'Authorization' => 'Bearer test_jwt_token_123',
            'X-CSRF-Token' => strtoupper($token),
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(419, $data['code']);
    }

    // ========================================================================
    // 测试 7: 跨用户 Token 隔离
    // ========================================================================

    public function testCrossUserTokenIsolation(): void
    {
        $identity1 = 'jwt:' . md5('user_a_token');
        $identity2 = 'jwt:' . md5('user_b_token');
        Cache::delete('csrf_token:' . $identity1);
        Cache::delete('csrf_token:' . $identity2);

        $token1 = Csrf::getToken($identity1);
        $token2 = Csrf::getToken($identity2);

        $this->assertNotSame($token1, $token2);

        // 用户 A 的 Token 不能用于用户 B 的请求
        $request = $this->createMockRequest('POST', 'api/admin/v1/test', [
            'Authorization' => 'Bearer user_b_token',
            'X-CSRF-Token' => $token1,
        ]);
        $response = $this->csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(419, $data['code']);

        Cache::delete('csrf_token:' . $identity1);
        Cache::delete('csrf_token:' . $identity2);
    }
}
