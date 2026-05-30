<?php

namespace app\modules\friendlink\controller;

use app\modules\friendlink\model\Friendlink as FriendlinkModel;
use think\facade\Request;

/**
 * 友情链接管理控制器
 */
class FriendlinkController extends \app\controller\BaseController
{
    public function list()
    {
        $data = $this->listQuery(FriendlinkModel::class, [
            ['field' => 'name', 'type' => 'keyword'],
            ['field' => 'category_id'],
            ['field' => 'status'],
        ], [['sort', 'asc'], ['id', 'desc']]);

        return $this->success($data);
    }

    public function all()
    {
        $list = FriendlinkModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    public function detail($id)
    {
        $model = $this->findModelOrFail(FriendlinkModel::class, $id, '链接不存在');
        return $this->success($model);
    }

    public function add()
    {
        $data = Request::post();
        if (empty($data['name']) || empty($data['url'])) {
            return $this->error('名称和链接地址不能为空');
        }
        $model = FriendlinkModel::create($data);
        return $this->success($model, '添加成功');
    }

    public function edit($id)
    {
        $model = $this->findModelOrFail(FriendlinkModel::class, $id, '链接不存在');
        $data = Request::post();
        if (empty($data['name']) || empty($data['url'])) {
            return $this->error('名称和链接地址不能为空');
        }
        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    public function delete($id)
    {
        $model = $this->findModelOrFail(FriendlinkModel::class, $id, '链接不存在');
        $model->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 获取模块配置
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/friendlink/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'friendlink',
            'name' => '友情链接管理',
            'description' => '友情链接管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Link',
            'sort' => 60,
            'config' => ['frontend_domain' => 'http://localhost']
        ]);
    }

    /**
     * 保存模块配置
     */
    public function saveConfig()
    {
        $data = Request::post();
        $moduleJsonPath = root_path() . 'modules/friendlink/module.json';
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
