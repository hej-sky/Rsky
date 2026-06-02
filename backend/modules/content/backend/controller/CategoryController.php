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

    protected function buildTree($data, $parentId = 0, $childrenKey = 'children')
    {
        $tree = [];
        foreach ($data as $item) {
            if ($item['parent_id'] == $parentId) {
                $children = $this->buildTree($data, $item['id'], $childrenKey);
                if ($children) {
                    $item[$childrenKey] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }
}
