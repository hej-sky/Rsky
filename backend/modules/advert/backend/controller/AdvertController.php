<?php

namespace app\modules\advert\controller;

use app\modules\advert\model\Advert as AdvertModel;
use app\modules\advert\model\AdvertPosition;
use think\facade\Request;

/**
 * 广告管理控制器
 */
class AdvertController extends \app\controller\BaseController
{
    protected $modelName = AdvertModel::class;
    protected $notFoundMessage = '广告不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title'],
            ['field' => 'position_id'],
            ['field' => 'status'],
            ['field' => 'type']
        ], [['sort', 'asc'], ['id', 'desc']], ['position']);
        return $this->success($data);
    }

    public function all()
    {
        $list = AdvertModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    public function add()
    {
        $data = Request::post();

        if (empty($data['title']) || empty($data['position_id'])) {
            return $this->error('标题和广告位不能为空');
        }

        if (!isset($data['type'])) {
            $data['type'] = 'image';
        }
        if (!isset($data['status'])) {
            $data['status'] = 1;
        }
        if (!isset($data['sort'])) {
            $data['sort'] = 0;
        }

        if (!empty($data['start_time'])) {
            $data['start_time'] = is_numeric($data['start_time']) ? $data['start_time'] : strtotime($data['start_time']);
        } else {
            $data['start_time'] = 0;
        }
        if (!empty($data['end_time'])) {
            $data['end_time'] = is_numeric($data['end_time']) ? $data['end_time'] : strtotime($data['end_time']);
        } else {
            $data['end_time'] = 0;
        }
        if (!empty($data['link']) && !str_starts_with($data['link'], 'http://') && !str_starts_with($data['link'], 'https://')) {
            $data['link'] = 'http://' . $data['link'];
        }

        $model = AdvertModel::create($data);
        return $this->success($model, '添加成功');
    }

    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = Request::post();

        if (empty($data['title']) || empty($data['position_id'])) {
            return $this->error('标题和广告位不能为空');
        }

        if (!empty($data['start_time'])) {
            $data['start_time'] = is_numeric($data['start_time']) ? $data['start_time'] : strtotime($data['start_time']);
        } else {
            $data['start_time'] = 0;
        }
        if (!empty($data['end_time'])) {
            $data['end_time'] = is_numeric($data['end_time']) ? $data['end_time'] : strtotime($data['end_time']);
        } else {
            $data['end_time'] = 0;
        }
        if (!empty($data['link']) && !str_starts_with($data['link'], 'http://') && !str_starts_with($data['link'], 'https://')) {
            $data['link'] = 'http://' . $data['link'];
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->delete();
        return $this->success(null, '删除成功');
    }

    public function click($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->incrementClicks();
        return $this->success(null, '点击成功');
    }

    public function position()
    {
        $slug = Request::param('slug', '');
        $type = Request::param('type', '');
        if (empty($slug)) {
            return $this->error('广告位标识不能为空');
        }
        $result = AdvertModel::getBySlug($slug, $type ?: null);
        if (!$result) {
            return $this->error('广告位不存在或已禁用');
        }
        return $this->success($result);
    }

    public function getByPosition()
    {
        $positionId = Request::param('position_id', 0);
        $type = Request::param('type', '');
        if (!$positionId) {
            return $this->error('广告位ID不能为空');
        }
        $position = AdvertPosition::find($positionId);
        if (!$position) {
            return $this->error('广告位不存在');
        }
        $adverts = AdvertModel::getActiveList($positionId, $type ?: null);
        return $this->success(['position' => $position, 'adverts' => $adverts]);
    }

    /**
     * 获取模块配置
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/advert/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'advert',
            'name' => '广告管理',
            'description' => '广告管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Picture',
            'sort' => 50,
            'config' => ['frontend_domain' => 'http://localhost']
        ]);
    }

    /**
     * 保存模块配置
     */
    public function saveConfig()
    {
        $data = Request::post();
        $moduleJsonPath = root_path() . 'modules/advert/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            if (isset($data['name'])) $moduleData['name'] = $data['name'];
            if (isset($data['description'])) $moduleData['description'] = $data['description'];
            if (isset($data['author'])) $moduleData['author'] = $data['author'];
            if (isset($data['icon'])) $moduleData['icon'] = $data['icon'];
            if (isset($data['sort'])) $moduleData['sort'] = (int)$data['sort'];
            if (!isset($moduleData['config'])) $moduleData['config'] = [];
            if (isset($data['frontend_domain'])) $moduleData['config']['frontend_domain'] = $data['frontend_domain'];
            if (file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return $this->success(null, '配置保存成功');
            }
            return $this->error('配置保存失败');
        }
        return $this->error('模块配置文件不存在');
    }
}
