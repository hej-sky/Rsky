<?php

namespace app\modules\advert\controller;

use app\modules\advert\model\AdvertPosition as AdvertPositionModel;
use think\facade\Request;

class AdvertPositionController extends \app\controller\BaseController
{
    public function list()
    {
        $data = $this->listQuery(AdvertPositionModel::class, [
            ['field' => 'name', 'type' => 'keyword'],
            ['field' => 'status'],
        ], [['sort', 'asc'], ['id', 'desc']]);

        return $this->success($data);
    }

    public function all()
    {
        $list = AdvertPositionModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    public function detail($id)
    {
        $model = $this->findModelOrFail(AdvertPositionModel::class, $id, '广告位不存在');
        return $this->success($model);
    }

    public function add()
    {
        $data = Request::post();

        if (empty($data['name']) || empty($data['slug'])) {
            return $this->error('名称和标识不能为空');
        }

        $exists = AdvertPositionModel::where('slug', $data['slug'])->find();
        if ($exists) {
            return $this->error('标识已存在');
        }

        $model = AdvertPositionModel::create($data);
        return $this->success($model, '添加成功');
    }

    public function edit($id)
    {
        $model = $this->findModelOrFail(AdvertPositionModel::class, $id, '广告位不存在');

        $data = Request::post();

        if (empty($data['name']) || empty($data['slug'])) {
            return $this->error('名称和标识不能为空');
        }

        $exists = AdvertPositionModel::where('slug', $data['slug'])->where('id', '<>', $id)->find();
        if ($exists) {
            return $this->error('标识已存在');
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    public function delete($id)
    {
        $model = $this->findModelOrFail(AdvertPositionModel::class, $id, '广告位不存在');

        $model->delete();
        return $this->success(null, '删除成功');
    }
}
