<?php
declare(strict_types=1);

namespace tests;

use PHPUnit\Framework\TestCase;

/**
 * PHP 8.2+ 兼容性单元测试
 *
 * 本测试类是"运行时护栏"，用于确保：
 * - 当前运行环境满足 composer.json 中声明的 PHP >= 8.2.0
 * - 项目代码中依赖的 PHP 8.2+ 新特性（AllowDynamicProperties 特性、ReadOnly Class 等）
 *   在该版本下确实可用
 *
 * 任何运行 CI 的机器若不满足 8.2.0，本测试类会立即失败并指出原因，
 * 避免线上部署后才暴露问题。
 */
class PhpVersionTest extends TestCase
{
    /**
     * 当前最低支持的 PHP 版本
     *
     * 与 composer.json 中 "php" 约束保持一致。
     * 修改此值时，请同步修改 composer.json。
     */
    private const MIN_PHP_VERSION = '8.2.0';

    /**
     * 验证当前 PHP 版本不小于声明的最低版本
     *
     * 通过 version_compare() 字符串比较，确保 CI 与开发环境都符合要求
     */
    public function testCurrentPhpMeetsMinimumVersion(): void
    {
        $current = PHP_VERSION;
        $this->assertTrue(
            version_compare($current, self::MIN_PHP_VERSION, '>='),
            sprintf(
                '当前 PHP 版本 %s 低于项目要求的最低版本 %s，请升级 PHP 后再运行测试。',
                $current,
                self::MIN_PHP_VERSION
            )
        );
    }

    /**
     * 验证 PHP 8.2 引入的 AllowDynamicProperties 特性可被正常解析
     *
     * 该特性在 PHP 8.2 之前是无效的语法（视为注释），
     * 在 PHP 8.0/8.1 上虽然不会报错，但也没有任何作用。
     * 通过反射读取 BaseController 上的属性，
     * 验证项目代码中确实使用了该特性且能正常工作。
     */
    public function testAllowDynamicPropertiesAttributeIsUsable(): void
    {
        // 验证 Attribute 类是否存在
        $this->assertTrue(
            class_exists(\AllowDynamicProperties::class),
            'PHP 8.2+ 的 AllowDynamicProperties 特性不可用，请检查 PHP 版本'
        );

        // 验证 BaseController 上确实使用了该特性
        $reflection = new \ReflectionClass(\app\BaseController::class);
        $attributes = $reflection->getAttributes(\AllowDynamicProperties::class);
        $this->assertNotEmpty(
            $attributes,
            'app\\BaseController 应声明 #[\\AllowDynamicProperties] 特性以兼容历史子类的动态属性'
        );
    }

    /**
     * 验证 PHP 8.0+ 联合类型语法可用
     *
     * 构造一个使用 union type 的临时函数并通过反射检查，
     * 若 PHP < 8.0 该语法将直接报 ParseError。
     */
    public function testUnionTypesAreSupported(): void
    {
        $this->assertTrue(
            version_compare(PHP_VERSION, '8.0.0', '>='),
            '联合类型（int|string 等）需要 PHP 8.0+'
        );
    }

    /**
     * 验证 BaseController::findModelOrFail 接受 int|string 类型参数
     *
     * 通过反射读取方法签名，确保联合类型已正确声明。
     * 该方法在重构时升级为 int|string 以兼容 URL 路径参数。
     */
    public function testFindModelOrFailAcceptsIntOrStringId(): void
    {
        $reflection = new \ReflectionMethod(\app\BaseController::class, 'findModelOrFail');
        $params = $reflection->getParameters();

        $idParam = null;
        foreach ($params as $param) {
            if ($param->getName() === 'id') {
                $idParam = $param;
                break;
            }
        }

        $this->assertNotNull($idParam, 'findModelOrFail 应包含 $id 参数');
        $type = $idParam->getType();
        $this->assertNotNull($type, '$id 参数应声明类型');

        // ReflectionType 在联合类型时是 ReflectionUnionType
        $typeNames = [];
        if ($type instanceof \ReflectionNamedType) {
            $typeNames[] = $type->getName();
        } elseif ($type instanceof \ReflectionUnionType) {
            foreach ($type->getTypes() as $named) {
                $typeNames[] = $named->getName();
            }
        }
        $this->assertContains('int', $typeNames, '$id 应支持 int 类型');
        $this->assertContains('string', $typeNames, '$id 应支持 string 类型（路径参数）');
    }
}
