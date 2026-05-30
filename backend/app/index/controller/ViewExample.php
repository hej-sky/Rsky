<?php
namespace app\index\controller;

use app\controller\BaseController;

/**
 * 前台视图模板使用示例控制器
 * 
 * 演示如何在前台展示中使用 ThinkPHP 原生视图模板
 */
class ViewExample extends BaseController
{
    /**
     * 首页 - 展示前台视图模板的基本使用
     * 模板位置: view/index/view_example/index.php
     */
    public function index()
    {
        // 传递示例数据
        $data = [
            'title' => '前台视图模板示例',
            'description' => '这是一个演示如何在 ThinkPHP 前台展示中使用原生视图模板的示例页面。',
            'features' => [
                '轻量级，无需前端构建工具',
                'SEO 友好，服务器端渲染',
                '快速部署，简单维护',
                '支持完整 PHP 功能'
            ],
            'module' => '前台展示模块',
            'time' => date('Y-m-d H:i:s')
        ];
        
        return view('index/view_example/index', $data);
    }
}
