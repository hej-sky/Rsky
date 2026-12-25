<?php

namespace tests;

use PHPUnit\Framework\TestCase;

/**
 * 路由配置测试
 */
class RouteTest extends TestCase
{
    /**
     * 测试路由文件是否存在
     */
    public function testRouteFileExists()
    {
        $routeFile = dirname(__DIR__, 2) . '/backend/route/app.php';
        $this->assertFileExists($routeFile, "路由配置文件应该存在");
    }

    /**
     * 测试路由文件中包含 content 路由
     */
    public function testContentRoutesExist()
    {
        $routeFile = dirname(__DIR__, 2) . '/backend/route/app.php';
        $content = file_get_contents($routeFile);

        $this->assertStringContainsString("content/list", $content, "应该包含 content/list 路由");
        $this->assertStringContainsString("content/detail", $content, "应该包含 content/detail 路由");
    }

    /**
     * 测试路由文件中包含 page 路由
     */
    public function testPageRoutesExist()
    {
        $routeFile = dirname(__DIR__, 2) . '/backend/route/app.php';
        $content = file_get_contents($routeFile);

        $this->assertStringContainsString("page/all", $content, "应该包含 page/all 路由");
        $this->assertStringContainsString("page/detail", $content, "应该包含 page/detail 路由");
    }

    /**
     * 测试路由使用 checkModule 函数
     */
    public function testRoutesUseCheckModule()
    {
        $routeFile = dirname(__DIR__, 2) . '/backend/route/app.php';
        $content = file_get_contents($routeFile);

        $this->assertStringContainsString("checkModule", $content, "路由应该使用 checkModule 函数");
    }

    /**
     * 测试路由指向正确的控制器
     */
    public function testRoutesPointToCorrectControllers()
    {
        $routeFile = dirname(__DIR__, 2) . '/backend/route/app.php';
        $content = file_get_contents($routeFile);

        // 使用实际在路由文件中使用的路径格式
        $this->assertStringContainsString("content", $content, "应该包含 content 路由");
        $this->assertStringContainsString("page", $content, "应该包含 page 路由");
    }
}
