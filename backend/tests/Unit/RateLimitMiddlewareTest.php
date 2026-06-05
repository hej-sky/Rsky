<?php

declare(strict_types=1);

namespace app\tests\Unit;

use PHPUnit\Framework\TestCase;
use think\facade\Cache;
use think\Request;
use app\middleware\RateLimit;

/**
 * 限流中间件单元测试
 *
 * 覆盖场景：
 * - 正常请求通过
 * - 超限返回 429
 * - 429 响应包含 Retry-After / X-RateLimit-* 头
 * - 正常响应包含 X-RateLimit-Remaining 头
 */
class RateLimitMiddlewareTest extends TestCase
{
    private RateLimit $rateLimit;

    private const TEST_PATH = 'test/rate-limit-unit';
    private const TEST_WINDOW = 5;
    private const TEST_MAX = 5;

    protected function setUp(): void
    {
        parent::setUp();
        $this->rateLimit = new RateLimit();
        // 清除测试路径的限流计数
        $cacheKey = $this->buildCacheKey();
        Cache::delete($cacheKey);
    }

    protected function tearDown(): void
    {
        $cacheKey = $this->buildCacheKey();
        Cache::delete($cacheKey);
        parent::tearDown();
    }

    // ========================================================================
    // 辅助方法
    // ========================================================================

    /**
     * 创建模拟请求
     */
    private function createMockRequest(string $method, string $path): Request
    {
        $request = new Request();
        $request->setMethod($method);
        $request->setPathinfo($path);
        $request->withServer(array_merge($_SERVER, [
            'REMOTE_ADDR' => '127.0.0.1',
            'REQUEST_URI' => '/' . $path,
        ]));
        return $request;
    }

    /**
     * 构建与 RateLimit 中间件一致的缓存 key
     */
    private function buildCacheKey(): string
    {
        $ip = '127.0.0.1';
        $path = '/' . self::TEST_PATH;
        return "ratelimit:ip:{$ip}:{$path}:" . floor(time() / self::TEST_WINDOW);
    }

    // ========================================================================
    // 测试
    // ========================================================================

    public function testRequestsUnderLimitPass(): void
    {
        $passCount = 0;
        for ($i = 0; $i < self::TEST_MAX; $i++) {
            $request = $this->createMockRequest('GET', self::TEST_PATH);
            $response = $this->rateLimit->handle(
                $request,
                fn($req) => json(['code' => 200]),
                (string)self::TEST_MAX,
                (string)self::TEST_WINDOW
            );
            $data = json_decode($response->getContent(), true);
            if ($data['code'] === 200) {
                $passCount++;
            }
        }
        $this->assertSame(self::TEST_MAX, $passCount);
    }

    public function testOverLimitRequestReturns429(): void
    {
        // 先消耗完配额
        for ($i = 0; $i < self::TEST_MAX; $i++) {
            $request = $this->createMockRequest('GET', self::TEST_PATH);
            $this->rateLimit->handle(
                $request,
                fn($req) => json(['code' => 200]),
                (string)self::TEST_MAX,
                (string)self::TEST_WINDOW
            );
        }

        // 超限请求
        $request = $this->createMockRequest('GET', self::TEST_PATH);
        $response = $this->rateLimit->handle(
            $request,
            fn($req) => json(['code' => 200]),
            (string)self::TEST_MAX,
            (string)self::TEST_WINDOW
        );
        $data = json_decode($response->getContent(), true);
        $this->assertSame(429, $data['code']);
    }

    public function test429ResponseContainsRetryAfterHeader(): void
    {
        // 消耗完配额
        for ($i = 0; $i < self::TEST_MAX; $i++) {
            $request = $this->createMockRequest('GET', self::TEST_PATH);
            $this->rateLimit->handle(
                $request,
                fn($req) => json(['code' => 200]),
                (string)self::TEST_MAX,
                (string)self::TEST_WINDOW
            );
        }

        $request = $this->createMockRequest('GET', self::TEST_PATH);
        $response = $this->rateLimit->handle(
            $request,
            fn($req) => json(['code' => 200]),
            (string)self::TEST_MAX,
            (string)self::TEST_WINDOW
        );

        $this->assertNotEmpty($response->getHeader('Retry-After'));
        $this->assertNotEmpty($response->getHeader('X-RateLimit-Limit'));
        $this->assertSame('0', $response->getHeader('X-RateLimit-Remaining'));
    }

    public function testNormalResponseContainsRateLimitHeaders(): void
    {
        // 清除计数
        Cache::delete($this->buildCacheKey());

        $request = $this->createMockRequest('GET', self::TEST_PATH);
        $response = $this->rateLimit->handle(
            $request,
            fn($req) => json(['code' => 200]),
            (string)self::TEST_MAX,
            (string)self::TEST_WINDOW
        );

        $this->assertNotEmpty($response->getHeader('X-RateLimit-Remaining'));
        $this->assertNotEmpty($response->getHeader('X-RateLimit-Limit'));
    }
}
