<?php
declare(strict_types=1);

namespace tests;

use app\modules\codegen\service\BackupService;
use app\modules\codegen\service\CodegenService;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

/**
 * 备份服务（BackupService）单元测试
 *
 * 主要覆盖：
 * - 模块目录路径计算
 * - 备份清单结构（manifest.json 字段完整性）
 * - 辅助逻辑（toPascalCase 等）
 *
 * 由于 BackupService 强依赖数据库与文件系统，
 * 业务集成流程的测试在 feature 阶段完成；
 * 本文件专注于可独立单测的纯函数与边界条件。
 */
class BackupServiceTest extends TestCase
{
    private BackupService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new BackupService();
    }

    // ==================== 模块代码路径相关 ====================

    /**
     * 测试通过反射访问私有 isDirEmpty 方法
     * 确保空目录判定逻辑可被测试
     */
    public function testIsDirEmptyReturnsTrueForEmptyDir(): void
    {
        $tmpDir = sys_get_temp_dir() . '/test_empty_' . uniqid();
        mkdir($tmpDir);
        try {
            $method = new ReflectionMethod($this->service, 'isDirEmpty');
            $method->setAccessible(true);
            $this->assertTrue($method->invoke($this->service, $tmpDir));
        } finally {
            rmdir($tmpDir);
        }
    }

    /**
     * 测试非空目录返回 false
     */
    public function testIsDirEmptyReturnsFalseForNonEmptyDir(): void
    {
        $tmpDir = sys_get_temp_dir() . '/test_nonempty_' . uniqid();
        mkdir($tmpDir);
        file_put_contents($tmpDir . '/placeholder.txt', 'content');
        try {
            $method = new ReflectionMethod($this->service, 'isDirEmpty');
            $method->setAccessible(true);
            $this->assertFalse($method->invoke($this->service, $tmpDir));
        } finally {
            unlink($tmpDir . '/placeholder.txt');
            rmdir($tmpDir);
        }
    }

    /**
     * 测试不存在的目录返回 false（不抛异常）
     */
    public function testIsDirEmptyReturnsFalseForMissingDir(): void
    {
        $method = new ReflectionMethod($this->service, 'isDirEmpty');
        $method->setAccessible(true);
        // 不存在路径应返回 false（避免误删上游目录）
        $this->assertFalse($method->invoke($this->service, '/non/existent/path/' . uniqid()));
    }

    // ==================== 工具方法：deleteDirectory ====================

    /**
     * 测试递归删除目录
     */
    public function testDeleteDirectoryRecursively(): void
    {
        $tmpDir = sys_get_temp_dir() . '/test_recursive_' . uniqid();
        mkdir($tmpDir);
        mkdir($tmpDir . '/sub');
        file_put_contents($tmpDir . '/file.txt', 'content');
        file_put_contents($tmpDir . '/sub/inner.txt', 'inner');

        $method = new ReflectionMethod($this->service, 'deleteDirectory');
        $method->setAccessible(true);
        $result = $method->invoke($this->service, $tmpDir);

        $this->assertTrue($result);
        $this->assertDirectoryDoesNotExist($tmpDir);
    }

    /**
     * 测试删除目录在路径不存在时返回 false（而非抛异常）
     */
    public function testDeleteDirectoryReturnsFalseForMissingPath(): void
    {
        $method = new ReflectionMethod($this->service, 'deleteDirectory');
        $method->setAccessible(true);
        $this->assertFalse($method->invoke($this->service, '/non/existent/' . uniqid()));
    }

    // ==================== removeInjectionMarkers ====================

    /**
     * 测试清除注入标记
     *
     * 验证 [CODEGEN-START:module]...[CODEGEN-END:module] 段被完整移除
     */
    public function testRemoveInjectionMarkersStripsCodeBlock(): void
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'codegen_test_');
        $content = "<?php\n" .
            "// 头部保留\n" .
            "[CODEGEN-START:myModule]\n" .
            "// 自动注入\n" .
            "echo 'hi';\n" .
            "[CODEGEN-END:myModule]\n" .
            "// 尾部保留\n";
        file_put_contents($tmpFile, $content);

        $result = $this->service->removeInjectionMarkers($tmpFile, 'myModule');

        $this->assertTrue($result);
        $newContent = file_get_contents($tmpFile);
        $this->assertStringContainsString('// 头部保留', $newContent);
        $this->assertStringContainsString('// 尾部保留', $newContent);
        $this->assertStringNotContainsString('[CODEGEN-START:myModule]', $newContent);
        $this->assertStringNotContainsString('[CODEGEN-END:myModule]', $newContent);
        $this->assertStringNotContainsString("echo 'hi';", $newContent);

        unlink($tmpFile);
    }

    /**
     * 测试不存在的文件清除标记返回 false
     */
    public function testRemoveInjectionMarkersReturnsFalseForMissingFile(): void
    {
        $missingFile = sys_get_temp_dir() . '/missing_' . uniqid() . '.php';
        $this->assertFalse($this->service->removeInjectionMarkers($missingFile, 'any'));
    }

    /**
     * 测试无注入标记时原内容保持不变
     */
    public function testRemoveInjectionMarkersNoopWhenNoMarkers(): void
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'codegen_test_');
        $original = "<?php\necho 'no markers';\n";
        file_put_contents($tmpFile, $original);

        $this->service->removeInjectionMarkers($tmpFile, 'anyModule');

        $this->assertEquals($original, file_get_contents($tmpFile));
        unlink($tmpFile);
    }
}
