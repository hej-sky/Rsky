<?php

namespace app\controller\admin;

use app\model\Nav;
use app\library\QueryHelper;

class NavController extends BaseController
{
    protected string $modelName = Nav::class;
    protected string $notFoundMessage = '栏目不存在';

    public function list()
    {
        $page = request()->get('page', 1);
        $limit = request()->get('limit', 10);
        $keyword = request()->get('keyword', '');
        $status = request()->get('status', '');

        $query = Nav::order('listorder', 'asc')->order('catid', 'asc');

        if ($keyword) {
            $escapedKeyword = QueryHelper::escapeLike($keyword);
            $query->whereLike('catname|subtitle', '%' . $escapedKeyword . '%');
        }
        if ($status !== '') {
            $query->where('display', $status);
        }

        $data = $this->paginateQuery($query, (int) $page, (int) $limit);
        return $this->success($data);
    }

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

    public function detail($id)
    {
        $nav = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($nav);
    }

    public function add()
    {
        $data = request()->only(['catname', 'catdir', 'subtitle', 'parentid', 'listorder', 'display', 'type', 'target', 'catimg', 'pclink', 'link', 'icon', 'image', 'description', 'seo_title', 'seo_keywords', 'seo_description']);

        if (empty($data['catname'])) {
            return $this->error('栏目名称不能为空');
        }

        if (!isset($data['parentid'])) {
            $data['parentid'] = 0;
        }

        if (!isset($data['listorder'])) {
            $data['listorder'] = 0;
        }

        if (!isset($data['display'])) {
            $data['display'] = 1;
        }

        if (!isset($data['type'])) {
            $data['type'] = 0;
        }

        $nav = Nav::create($data);

        Nav::updateArrParentId($nav->catid);

        return $this->success($nav, '添加成功');
    }

    public function edit($id)
    {
        $nav = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['catname', 'catdir', 'subtitle', 'parentid', 'listorder', 'display', 'type', 'target', 'catimg', 'pclink', 'link', 'icon', 'image', 'description', 'seo_title', 'seo_keywords', 'seo_description']);

        if (isset($data['parentid']) && $data['parentid'] == $id) {
            return $this->error('不能将自己设置为父级栏目');
        }

        $oldParentId = $nav->parentid;

        $nav->save($data);

        if (isset($data['parentid']) && $data['parentid'] != $oldParentId) {
            Nav::updateArrParentId($nav->catid);
        }

        return $this->success($nav, '编辑成功');
    }

    public function delete($id)
    {
        $nav = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        $hasChildren = Nav::where('parentid', $id)->count();
        if ($hasChildren) {
            return $this->error('请先删除子栏目');
        }

        $parentId = $nav->parentid;
        $nav->delete();

        Nav::updateArrChildId($parentId);

        return $this->success(null, '删除成功');
    }
}
