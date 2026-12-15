<?php

namespace app\modules\content\backend\controller;

use app\modules\content\model\Category as CategoryModel;
use app\model\Module;
use app\controller\index\BaseController;

class CategoryController extends BaseController
{
    /**
     * 检查模块是否安装
     */
    protected function checkModuleInstalled()
    {
        $module = Module::where('code', 'content')->find();
        if (!$module || !$module->is_installed) {
            throw new \think\exception\HttpException(403, '内容管理模块已卸载，此功能暂时不可用');
        }
        return true;
    }

    public function all()
    {
        $this->checkModuleInstalled();
        $categories = CategoryModel::where('status', 1)->order('listorder', 'asc')->select();
        return $this->success($categories);
    }

    public function tree()
    {
        $this->checkModuleInstalled();
        $categories = CategoryModel::where('status', 1)->order('listorder', 'asc')->select()->toArray();
        $tree = $this->buildTree($categories);
        return $this->success($tree);
    }

    // buildTree() 由 app\library\TreeBuilderTrait 统一提供。
    // 历史实现在此重复定义且签名与父类不兼容（PHP 8 会直接 Fatal error），已移除。
}
