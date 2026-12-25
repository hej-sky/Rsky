<?php
declare(strict_types=1);

namespace app\tests\Unit;

use PHPUnit\Framework\TestCase;
use app\library\FrontendDomain;
use think\facade\Env;

/**
 * FrontendDomain 单元测试
 *
 * 验证「URL 统一方案」的约定：
 * - 公开基址只来自配置/环境变量（模块覆盖 > 全局配置 > APP_URL > 当前请求 host），不再从 Origin/Referer 推断
 * - 前台地址统一用 frontendUrl() 拼接（自动带 FRONTEND_BASE_PATH，默认 /app）
 * - 代码内不写死域名/端口
 */
class FrontendDomainTest extends TestCase
{
    private mixed $origAppUrl = null;
    private mixed $origBasePath = null;

    protected function setUp(): void
    {
        parent::setUp();
        // 保留原始 null 语义：未配置的变量若被写回空串，会覆盖 env($name, $default) 的默认值
        $this->origAppUrl = Env::get('APP_URL');
        $this->origBasePath = Env::get('FRONTEND_BASE_PATH');
    }

    protected function tearDown(): void
    {
        Env::set('APP_URL', $this->origAppUrl);
        Env::set('FRONTEND_BASE_PATH', $this->origBasePath);
        parent::tearDown();
    }

    /** 私有的解析方法通过反射调用 */
    private function callProtected(string $method, ...$args)
    {
        $ref = new \ReflectionMethod(FrontendDomain::class, $method);
        $ref->setAccessible(true);
        return $ref->invoke(null, ...$args);
    }

    public function testAppUrlEnvIsUsedAsPublicOrigin(): void
    {
        Env::set('APP_URL', 'https://cms.example.test/');
        $this->assertSame('https://cms.example.test', $this->callProtected('resolveFromEnv'));
    }

    public function testInvalidOrEmptyAppUrlIsIgnored(): void
    {
        Env::set('APP_URL', '');
        $this->assertSame('', $this->callProtected('resolveFromEnv'));

        Env::set('APP_URL', 'ftp://cms.example.test');
        $this->assertSame('', $this->callProtected('resolveFromEnv'));
    }

    public function testBasePathFollowsEnv(): void
    {
        Env::set('FRONTEND_BASE_PATH', '/app');
        $this->assertSame('/app', FrontendDomain::basePath(), '默认与 frontend 的 VITE_BASE_PATH 一致');

        Env::set('FRONTEND_BASE_PATH', '/h5/');
        $this->assertSame('/h5', FrontendDomain::basePath(), '配置值去掉首尾斜杠后作为 basePath');

        Env::set('FRONTEND_BASE_PATH', '/');
        $this->assertSame('', FrontendDomain::basePath(), '根路径时返回空串');

        Env::set('FRONTEND_BASE_PATH', '');
        $this->assertSame('', FrontendDomain::basePath(), '显式留空 = 站点根');
    }

    public function testFrontendUrlIncludesBasePath(): void
    {
        $expected = rtrim(FrontendDomain::resolve('content'), '/') . '/app/content/abc12345';
        $this->assertSame($expected, FrontendDomain::frontendUrl('content/abc12345', 'content'));

        // 传入首部斜杠也应得到相同结果
        $this->assertSame(
            FrontendDomain::frontendUrl('page/about', 'page'),
            FrontendDomain::frontendUrl('/page/about', 'page')
        );
    }

    public function testFrontendUrlKeepsRelativeWhenNoOriginConfigured(): void
    {
        Env::set('APP_URL', '');
        $url = FrontendDomain::frontendUrl('content/abc');
        // 无任何基址时退化为根相对路径（以 /app 开头），不出现写死域名或端口
        $this->assertStringStartsWith('/', $url);
        $this->assertStringContainsString('/app/content/abc', $url);
    }

    public function testOriginAndRefererHeadersAreNoLongerUsed(): void
    {
        // 已移除「从 Origin/Referer 推断」这一级（它会让开发期链接带 Vite 端口）
        $this->assertFalse(
            method_exists(FrontendDomain::class, 'resolveFromRequestHeaders'),
            '不应存在 resolveFromRequestHeaders()，域名不来自请求头'
        );

        $ref = new \ReflectionClass(FrontendDomain::class);
        $source = (string) file_get_contents($ref->getFileName());
        $this->assertStringNotContainsString("Request::header('origin'", $source);
        $this->assertStringNotContainsString("Request::header('referer'", $source);
    }

    public function testNoHardCodedHostInLibrary(): void
    {
        $ref = new \ReflectionClass(FrontendDomain::class);
        // 去掉注释再检查，避免示例注释造成误报
        $code = '';
        foreach (file($ref->getFileName()) ?: [] as $line) {
            $trim = ltrim($line);
            if (str_starts_with($trim, '*') || str_starts_with($trim, '//') || str_starts_with($trim, '/*')) {
                continue;
            }
            $code .= $line;
        }
        $this->assertStringNotContainsString('localhost', $code);
        $this->assertStringNotContainsString('127.0.0.1', $code);
    }
}