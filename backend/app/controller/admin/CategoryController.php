<?php

namespace app\controller\admin;

use app\model\Category;
use think\facade\Request;

class CategoryController extends BaseController
{
    protected $modelName = Category::class;
    protected $notFoundMessage = '分类不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'name|description'],
            ['field' => 'status']
        ], [['sort', 'asc'], ['id', 'asc']]);
        return $this->success($data);
    }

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

    public function detail($id)
    {
        $category = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($category);
    }

    public function add()
    {
        $data = Request::only(['name', 'parent_id', 'description', 'thumb', 'sort', 'status', 'seo_title', 'seo_keywords', 'seo_description']);

        if (empty($data['name'])) {
            return $this->error('分类名称不能为空');
        }

        if (!isset($data['parent_id'])) {
            $data['parent_id'] = 0;
        }

        if (!isset($data['sort'])) {
            $data['sort'] = 0;
        }

        if (!isset($data['status'])) {
            $data['status'] = 1;
        }

        $category = Category::create($data);
        return $this->success($category, '添加成功');
    }

    public function edit($id)
    {
        $category = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = Request::only(['name', 'parent_id', 'description', 'thumb', 'sort', 'status', 'seo_title', 'seo_keywords', 'seo_description']);

        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            return $this->error('不能将自己设置为父级分类');
        }

        $category->save($data);
        return $this->success($category, '编辑成功');
    }

    public function delete($id)
    {
        $category = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        $hasChildren = Category::where('parent_id', $id)->count();
        if ($hasChildren) {
            return $this->error('请先删除子分类');
        }

        $category->delete();
        return $this->success(null, '删除成功');
    }
}
