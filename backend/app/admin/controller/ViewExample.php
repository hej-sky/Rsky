<?php
namespace app\admin\controller;

use app\BaseController;

/**
 * 后台视图模板使用示例控制器
 * 
 * 演示如何在后台管理中使用 ThinkPHP 原生视图模板
 */
class ViewExample extends BaseController
{
    /**
     * 首页 - 展示后台视图模板的基本使用
     * 模板位置: view/admin/view_example/index.php
     */
    public function index()
    {
        // 传递示例数据
        $data = [
            'title' => '后台视图模板示例',
            'description' => '这是一个演示如何在 ThinkPHP 后台管理中使用原生视图模板的示例页面。',
            'features' => [
                '支持传递数据到模板',
                '使用原生 PHP 模板引擎',
                '无需前端构建工具',
                '轻量级、易部署'
            ],
            'module' => '后台管理模块',
            'time' => date('Y-m-d H:i:s')
        ];

        // 注：使用绝对路径调用 view()，避免受 config/view.php 中 view_path 配置影响
        // 引擎检测到传入的是绝对路径且文件存在，会直接 include 该模板
        return view(__DIR__ . '/../../../view/admin/view_example/index.php', $data);
    }
}
