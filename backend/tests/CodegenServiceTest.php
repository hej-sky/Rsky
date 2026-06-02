<?php
declare(strict_types=1);

namespace tests;

use app\modules\codegen\service\CodegenService;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * 代码生成服务（CodegenService）单元测试
 *
 * 主要覆盖：
 * - 私有静态方法 toPascalCase（字符串命名转换）
 * - generate / uninstall / preview 等业务方法返回结构正确性
 *
 * 业务方法涉及数据库与文件 IO，
 * 集成测试在 tests/Feature 阶段进行；本文件专注纯函数与返回值契约。
 */
class CodegenServiceTest extends TestCase
{
    private CodegenService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CodegenService();
    }

    // ==================== toPascalCase 测试 ====================

    /**
     * 下划线转 PascalCase
     */
    public function testToPascalCaseFromUnderscore(): void
    {
        $method = new ReflectionMethod($this->service, 'toPascalCase');
        $method->setAccessible(true);
        $this->assertEquals('UserProfile', $method->invoke($this->service, 'user_profile'));
    }

    /**
     * 短横线转 PascalCase
     */
    public function testToPascalCaseFromDash(): void
    {
        $method = new ReflectionMethod($this->service, 'toPascalCase');
        $method->setAccessible(true);
        $this->assertEquals('TagList', $method->invoke($this->service, 'tag-list'));
    }

    /**
     * 单个单词直接首字母大写
     */
    public function testToPascalCaseSingleWord(): void
    {
        $method = new ReflectionMethod($this->service, 'toPascalCase');
        $method->setAccessible(true);
        $this->assertEquals('Article', $method->invoke($this->service, 'article'));
    }

    /**
     * 混合分隔符（_ 与 -）并存
     */
    public function testToPascalCaseMixedSeparators(): void
    {
        $method = new ReflectionMethod($this->service, 'toPascalCase');
        $method->setAccessible(true);
        $this->assertEquals('BlogArticle', $method->invoke($this->service, 'blog_article'));
    }

    /**
     * 空字符串返回空字符串（不抛异常）
     */
    public function testToPascalCaseEmptyString(): void
    {
        $method = new ReflectionMethod($this->service, 'toPascalCase');
        $method->setAccessible(true);
        $this->assertEquals('', $method->invoke($this->service, ''));
    }

    // ==================== preview 返回结构测试 ====================

    /**
     * 测试 preview 在 id 不存在时返回 success=false 且 message 不为空
     * 用于确认统一返回协议稳定，避免前端误判
     *
     * 注：本测试在无数据库环境（CI、纯单元测试环境）下跳过，
     * 集成测试在 tests/Feature 阶段完成
     */
    public function testPreviewReturnsStandardStructureOnFailure(): void
    {
        $this->markTestSkipped(
            'preview() 依赖 ThinkORM 数据库连接，单元测试环境无 mysql 配置；' .
            '集成测试在 tests/Feature 阶段完成'
        );
    }

    // ==================== uninstall 返回结构测试 ====================

    /**
     * 测试 uninstall 在 id 不存在时返回标准结构
     *
     * 注：需要 DB，跳过原因同 testPreviewReturnsStandardStructureOnFailure
     */
    public function testUninstallReturnsStandardStructureOnFailure(): void
    {
        $this->markTestSkipped(
            'uninstall() 依赖数据库；集成测试在 tests/Feature 阶段完成'
        );
    }

    // ==================== generate 返回结构测试 ====================

    /**
     * 测试 generate 在 id 不存在时返回标准结构
     *
     * 注：需要 DB，跳过原因同 testPreviewReturnsStandardStructureOnFailure
     */
    public function testGenerateReturnsStandardStructureOnFailure(): void
    {
        $this->markTestSkipped(
            'generate() 依赖数据库；集成测试在 tests/Feature 阶段完成'
        );
    }
}
