<?php

namespace app\modules\friendlink\controller;

use app\modules\friendlink\model\FriendlinkCategory as FriendlinkCategoryModel;
use think\facade\Request;

class FriendlinkCategoryController extends \app\controller\BaseController
{
    public function list()
    {
        $data = $this->listQuery(FriendlinkCategoryModel::class, [
            ['field' => 'status'],
        ], [['sort', 'asc'], ['id', 'desc']]);

        return $this->success($data);
    }

    public function all()
    {
        $list = FriendlinkCategoryModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    public function detail($id)
    {
        $model = $this->findModelOrFail(FriendlinkCategoryModel::class, $id, '分类不存在');
        return $this->success($model);
    }

    public function add()
    {
        $data = Request::post();

        if (empty($data['name'])) {
            return $this->error('名称不能为空');
        }

        $model = FriendlinkCategoryModel::create($data);
        return $this->success($model, '添加成功');
    }

    public function edit($id)
    {
        $model = $this->findModelOrFail(FriendlinkCategoryModel::class, $id, '分类不存在');

        $data = Request::post();

        if (empty($data['name'])) {
            return $this->error('名称不能为空');
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    public function delete($id)
    {
        $model = $this->findModelOrFail(FriendlinkCategoryModel::class, $id, '分类不存在');

        $model->delete();
        return $this->success(null, '删除成功');
    }
}
