<?php
namespace app\admin\controller;

class Index
{
    public function index()
    {
        // return '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>后台管理</title></head><body><h1>后台管理首页</h1></body></html>';
        // 跳转到默认的后台管理页面
        return redirect('/admin/');
    }
}
