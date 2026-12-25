<?php

namespace tests;

use PHPUnit\Framework\TestCase;

/**
 * 插件控制器测试
 */
class PluginControllerTest extends TestCase
{
    /**
     * 测试 Content 插件的 IndexController
     */
    public function testContentIndexControllerExists()
    {
        $controllerClass = '\\app\\modules\\content\\backend\\controller\\IndexController';
        $this->assertTrue(
            class_exists($controllerClass),
            "Content IndexController 类应该存在"
        );
    }

    /**
     * 测试 Content 插件的 AdminController
     */
    public function testContentAdminControllerExists()
    {
        $controllerClass = '\\app\\modules\\content\\backend\\controller\\AdminController';
        $this->assertTrue(
            class_exists($controllerClass),
            "Content AdminController 类应该存在"
        );
    }

    /**
     * 测试 Content 插件的 ApiOutputController（原分类控制器已合并）
     */
    public function testContentCategoryControllerExists()
    {
        $controllerClass = '\\app\\modules\\content\\backend\\controller\\ApiOutputController';
        $this->assertTrue(
            class_exists($controllerClass),
            "Content ApiOutputController 类应该存在"
        );
    }

    /**
     * 测试 Page 插件的 IndexController
     */
    public function testPageIndexControllerExists()
    {
        $controllerClass = '\\app\\modules\\page\\backend\\controller\\IndexController';
        $this->assertTrue(
            class_exists($controllerClass),
            "Page IndexController 类应该存在"
        );
    }

    /**
     * 测试 Page 插件的 AdminController
     */
    public function testPageAdminControllerExists()
    {
        $controllerClass = '\\app\\modules\\page\\backend\\controller\\AdminController';
        $this->assertTrue(
            class_exists($controllerClass),
            "Page AdminController 类应该存在"
        );
    }

    /**
     * 测试 checkModule 函数存在
     */
    public function testCheckModuleFunctionExists()
    {
        // 加载路由文件以访问 checkModule 函数
        $routeFile = dirname(__DIR__, 2) . '/backend/route/app.php';
        if (file_exists($routeFile)) {
            // 路由文件会被自动加载
            // 这个测试验证路由文件中定义了 checkModule
            $content = file_get_contents($routeFile);
            $this->assertStringContainsString("function checkModule", $content, "路由文件应该定义 checkModule 函数");
        }
    }

    /**
     * 测试 Content 模型存在
     */
    public function testContentModelExists()
    {
        $modelClass = '\\app\\modules\\content\\model\\Content';
        $this->assertTrue(
            class_exists($modelClass),
            "Content 模型类应该存在"
        );
    }

    /**
     * 测试 Category 模型存在
     */
    public function testContentCategoryModelExists()
    {
        $modelClass = '\\app\\modules\\content\\model\\Category';
        $this->assertTrue(
            class_exists($modelClass),
            "Content Category 模型类应该存在"
        );
    }

    /**
     * 测试 Page 模型存在
     */
    public function testPageModelExists()
    {
        $modelClass = '\\app\\modules\\page\\model\\Page';
        $this->assertTrue(
            class_exists($modelClass),
            "Page 模型类应该存在"
        );
    }
}
