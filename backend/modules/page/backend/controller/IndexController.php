<?php

namespace app\modules\page\backend\controller;

use app\modules\page\model\Page as PageModel;
use app\model\Module;
use app\controller\index\BaseController;

class IndexController extends BaseController
{
    protected string $notFoundMessage = '页面不存在';

    /**
     * 检查模块是否安装
     */
    protected function checkModuleInstalled()
    {
        $module = Module::where('code', 'page')->find();
        if (!$module || !$module->is_installed) {
            throw new \think\exception\HttpException(403, '单页模块已卸载，此功能暂时不可用');
        }
        return true;
    }

    public function all()
    {
        $this->checkModuleInstalled();
        $pages = PageModel::where('status', 1)->order('catid', 'desc')->select();
        return $this->success($pages);
    }

    public function detail($id)
    {
        $this->checkModuleInstalled();
        if (is_numeric($id)) {
            return $this->error($this->notFoundMessage);
        }
        $page = PageModel::where('slug', $id)->find();
        if (!$page) {
            return $this->error($this->notFoundMessage);
        }
        return $this->success($page);
    }

    public function list()
    {
        $this->checkModuleInstalled();
        $pages = PageModel::where('status', 1)->order('catid', 'desc')->select();
        return $this->success($pages);
    }
}
