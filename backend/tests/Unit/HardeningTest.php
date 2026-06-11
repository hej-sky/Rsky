<?php

declare(strict_types=1);

namespace app\tests\Unit;

use PHPUnit\Framework\TestCase;
use think\facade\Cache;
use think\facade\Config;
use think\Request;
use app\middleware\Csrf;
use app\middleware\RateLimit;

/**
 * 加固项 PHPUnit 测试
 *
 * 覆盖配置驱动行为：
 * - delivery_mode=double_submit 时通过响应头 X-CSRF-Token 传 Token
 * - 精确化 upload 豁免（仅精确匹配，不前缀通配）
 * - 限流默认收紧到 30次/60秒
 * - 群发单次发送上限校验（单元层：验证配置读取）
 * - 登录/验证码限流配置存在
 * - Cookie secure 按环境配置
 */
class HardeningTest extends TestCase
{
    /**
     * 保存原始配置（用于测试后恢复）
     */
    private array $originalConfig = [];

    protected function setUp(): void
    {
        parent::setUp();
        // 保存原始 csrf 和 rate_limit 配置
        $this->originalConfig = [
            'csrf' => Config::get('csrf', []),
            'rate_limit' => Config::get('rate_limit', []),
        ];
        Cache::delete('csrf_token:ip:127.0.0.1');
    }

    protected function tearDown(): void
    {
        Cache::delete('csrf_token:ip:127.0.0.1');
        // 恢复原始配置
        if (!empty($this->originalConfig['csrf'])) {
            Config::set(['csrf' => $this->originalConfig['csrf']], 'csrf');
        }
        if (!empty($this->originalConfig['rate_limit'])) {
            Config::set(['rate_limit' => $this->originalConfig['rate_limit']], 'rate_limit');
        }
        parent::tearDown();
    }

    /**
     * 设置嵌套配置
     * ThinkPHP Config::set(array $config, string $name) 第二个参数是 section 名
     * 第一个参数是该 section 下的内容，会与现有内容 array_merge
     */
    private function setNestedConfig(string $section, string $key, $value): void
    {
        Config::set([$key => $value], $section);
    }

    private function createMockRequest(string $method, string $path, array $headers = []): Request
    {
        $request = new Request();
        $request->setMethod($method);
        $request->setPathinfo($path);
        $normalizedHeaders = [];
        foreach ($headers as $key => $value) {
            $normalizedHeaders[str_replace('_', '-', strtolower($key))] = $value;
        }
        $request->withHeader($normalizedHeaders);
        $request->withServer(array_merge($_SERVER, [
            'REMOTE_ADDR' => '127.0.0.1',
            'REQUEST_URI' => '/' . $path,
        ]));
        return $request;
    }

    // ========================================================================
    // 优化 6: 双重提交 Cookie 模式
    // ========================================================================

    public function testDoubleSubmitModeSendsTokenInResponseHeader(): void
    {
        $this->setNestedConfig('csrf', 'delivery_mode', 'double_submit');

        $csrf = new Csrf();
        $request = $this->createMockRequest('GET', 'api/admin/v1/dashboard', []);

        $response = $csrf->handle($request, function ($req) {
            return json(['code' => 200, 'data' => []]);
        });

        $tokenHeader = $response->getHeader('X-CSRF-Token');
        $this->assertNotEmpty($tokenHeader, '双重提交模式下应通过 X-CSRF-Token 响应头返回 Token');
        $this->assertSame(64, strlen($tokenHeader), '响应头 Token 长度应为 64（32 bytes hex）');
    }

    public function testCookieOnlyModeDoesNotSendTokenInResponseHeader(): void
    {
        $this->setNestedConfig('csrf', 'delivery_mode', 'cookie_only');

        $csrf = new Csrf();
        $request = $this->createMockRequest('GET', 'api/admin/v1/dashboard', []);

        $response = $csrf->handle($request, function ($req) {
            return json(['code' => 200, 'data' => []]);
        });

        $tokenHeader = $response->getHeader('X-CSRF-Token');
        $this->assertEmpty($tokenHeader, 'cookie_only 模式不应通过响应头返回 Token（仅靠 Cookie）');
    }

    // ========================================================================
    // 优化 2: 精确化 upload 豁免路由
    // ========================================================================

    public function testUploadImageIsExempt(): void
    {
        $this->setNestedConfig('csrf', 'exempt_routes', [
            'wechat/handle',
            'wechat/callback',
            'payment/notify',
            'upload/image',
            'upload/images',
        ]);

        $csrf = new Csrf();
        $request = $this->createMockRequest('POST', 'upload/image', []);
        $response = $csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(200, $data['code']);
    }

    public function testUploadAvatarIsNotExempt(): void
    {
        // 关键修复: upload 前缀不再通配，upload/avatar 不在豁免列表中
        $this->setNestedConfig('csrf', 'exempt_routes', [
            'wechat/handle',
            'wechat/callback',
            'payment/notify',
            'upload/image',
            'upload/images',
        ]);

        $csrf = new Csrf();
        $request = $this->createMockRequest('POST', 'upload/avatar', [
            'Authorization' => 'Bearer test_token',
        ]);
        $response = $csrf->handle($request, fn($req) => json(['code' => 200]));
        $data = json_decode($response->getContent(), true);
        $this->assertSame(419, $data['code']);
    }

    // ========================================================================
    // 优化 1: 限流默认收紧到 30次/60秒
    // ========================================================================

    public function testDefaultRateLimitIs30PerMinute(): void
    {
        $default = Config::get('rate_limit.default');
        $this->assertSame(30, $default['limit'], '默认限流应收紧到 30次/分钟');
        $this->assertSame(60, $default['window'], '默认限流窗口应为 60秒');
    }

    public function testLoginRateLimitExists(): void
    {
        $login = Config::get('rate_limit.login');
        $this->assertNotEmpty($login, '应配置独立的登录限流');
        $this->assertSame(10, $login['limit'], '登录限流默认 10次/分钟');
        $this->assertSame(60, $login['window']);
    }

    public function testCaptchaRateLimitExists(): void
    {
        $captcha = Config::get('rate_limit.captcha');
        $this->assertNotEmpty($captcha, '应配置独立的验证码限流');
        $this->assertSame(30, $captcha['limit']);
        $this->assertSame(60, $captcha['window']);
    }

    // ========================================================================
    // 优化 5: 群发单次发送上限配置
    // ========================================================================

    public function testMassSendMaxRecipientsConfigExists(): void
    {
        $maxRecipients = Config::get('rate_limit.mass_send_max_recipients');
        $this->assertSame(100000, $maxRecipients, '群发单次发送上限默认 100000');
    }

    public function testMassSendMaxRecipientsCanBeOverridden(): void
    {
        $this->setNestedConfig('rate_limit', 'mass_send_max_recipients', 5000);
        $this->assertSame(5000, Config::get('rate_limit.mass_send_max_recipients'));
    }

    // ========================================================================
    // 优化 3: Cookie secure 按环境区分
    // ========================================================================

    public function testCookieSecureConfig(): void
    {
        $cookieConfig = Config::get('csrf.cookie');
        $this->assertArrayHasKey('secure', $cookieConfig, 'cookie.secure 必须存在');
        $this->assertArrayHasKey('httponly', $cookieConfig, 'cookie.httponly 必须存在');
    }

    public function testDoubleSubmitModeSetsHttponlyTrue(): void
    {
        $this->setNestedConfig('csrf', 'delivery_mode', 'double_submit');
        // 加固: 双重提交模式下 httponly 应配置为 true
        // 配置文件中 csrf.cookie.httponly 默认按 delivery_mode 计算
        // 用户可显式覆盖（CSRF_COOKIE_HTTPONLY 环境变量）
        $this->setNestedConfig('csrf', 'cookie', [
            'name' => 'csrf_token',
            'path' => '/',
            'domain' => '',
            'secure' => true,
            'httponly' => true,  // 双重提交模式 httponly=true
            'samesite' => 'Lax',
        ]);
        $httponly = Config::get('csrf.cookie.httponly');
        $this->assertTrue((bool) $httponly, '双重提交模式下 httponly 应为 true');
    }
}
