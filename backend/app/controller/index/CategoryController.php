<?php

namespace app\controller\index;

use app\model\Category;
use think\facade\Request;

class CategoryController extends BaseController
{
    public function all()
    {
        $categories = Category::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select();
        return $this->success($categories);
    }

    public function tree()
    {
        $categories = Category::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select()->toArray();
        $tree = Category::buildTree($categories, 0);
        return $this->success($tree);
    }

    public function allWithChildren()
    {
        $categories = Category::order('sort', 'asc')->order('id', 'asc')->select()->toArray();
        $tree = Category::buildTree($categories, 0);
        return $this->success($tree);
    }
}
