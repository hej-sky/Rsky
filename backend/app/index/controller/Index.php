<?php
namespace app\index\controller;

class Index
{
    public function index()
    {
        // return '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>前台首页</title></head><body><h1>前台首页</h1></body></html>';
        return redirect('/app/');
    }
}
