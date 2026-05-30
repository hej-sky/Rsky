<?php

namespace app\modules\content\controller;

use app\modules\content\model\Content as ContentModel;
use app\model\Module;
use app\controller\index\BaseController;
use think\facade\Request;

class IndexController extends BaseController
{
    protected $notFoundMessage = '内容不存在';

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

    public function list()
    {
        $this->checkModuleInstalled();
        $page = (int)Request::get('page', 1);
        $limit = (int)Request::get('limit', 10);
        $catid = Request::get('catid', '');
        $keyword = Request::get('keyword', '');
        $status = Request::get('status', 1);
        $flag = Request::get('flag', '');

        $query = ContentModel::where('status', $status)->order('listorder', 'asc')->order('id', 'desc');

        if ($catid !== '') {
            $query->where('catid', $catid);
        }
        if ($keyword) {
            $escapedKeyword = str_replace(['%', '_'], ['\%', '\_'], $keyword);
            $query->where('title', 'like', '%' . $escapedKeyword . '%');
        }
        if ($flag) {
            $escapedFlag = str_replace(['%', '_'], ['\%', '\_'], $flag);
            $query->where('flag', 'like', '%' . $escapedFlag . '%');
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select();
        return $this->success(['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    public function detail($id)
    {
        $this->checkModuleInstalled();
        if (is_numeric($id)) {
            return $this->error($this->notFoundMessage);
        }
        $content = ContentModel::with('category')->where('slug', $id)->find();
        if (!$content) {
            return $this->error($this->notFoundMessage);
        }
        return $this->success($content);
    }

    public function all()
    {
        $this->checkModuleInstalled();
        $contents = ContentModel::where('status', 1)->order('listorder', 'asc')->order('id', 'desc')->select();
        return $this->success($contents);
    }
}
