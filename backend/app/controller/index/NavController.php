<?php

namespace app\controller\index;

use app\model\Nav;
use think\facade\Request;

class NavController extends BaseController
{
    public function all()
    {
        $navs = Nav::where('display', 1)->order('listorder', 'asc')->order('catid', 'asc')->select();
        return $this->success($navs);
    }

    public function allWithChildren()
    {
        $navs = Nav::order('listorder', 'asc')->order('catid', 'asc')->select()->toArray();
        $tree = $this->buildTree($navs, 0);
        return $this->success($tree);
    }

    public function tree()
    {
        $navs = Nav::where('display', 1)->order('listorder', 'asc')->order('catid', 'asc')->select()->toArray();
        $tree = $this->buildTree($navs, 0);
        return $this->success($tree);
    }
}
