<?php

// [CODEGEN-MODULE: demo]
namespace app\modules\demo\controller;

use thinkacade\Request;
use thinkacade\Db;

class DemoController extends \app\controller\BaseController
{
    /**
     * 获取测试列表
     */
    public function list()
    {
        $page = (int) Request::param('page', 1);
        $limit = (int) Request::param('limit', 10);
        $keyword = Request::param('keyword', '');

        $query = Db::name('rsky_demo');

        if ($keyword !== '') {
            $escapedKeyword = str_replace(['%', '_'], ['\%', '\_'], $keyword);
            $query->where(function ($q) use ($escapedKeyword) {
                $q->where('id', 'like', '%' . $escapedKeyword . '%');
            });
        }



        $total = $query->count();
        $list = $query->order('id', 'desc')->page($page, $limit)->select()->toArray();

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    /**
     * 获取测试详情
     */
    public function detail($id)
    {
        $row = Db::name('rsky_demo')->where('id', $id)->find();
        if (!$row) {
            return $this->error('测试不存在');
        }
        return $this->success($row);
    }

    /**
     * 添加测试
     */
    public function add()
    {
        $data = Request::post();
        $data['create_time'] = date('Y-m-d H:i:s');
        $data['update_time'] = date('Y-m-d H:i:s');
        $result = Db::name('rsky_demo')->insertGetId($data);
        if ($result) {
            return $this->success($result, '添加成功');
        }
        return $this->error('添加失败');
    }

    /**
     * 编辑测试
     */
    public function edit($id)
    {
        $row = Db::name('rsky_demo')->where('id', $id)->find();
        if (!$row) {
            return $this->error('测试不存在');
        }
        $data = Request::post();
        $data['update_time'] = date('Y-m-d H:i:s');
        $result = Db::name('rsky_demo')->where('id', $id)->update($data);
        if ($result !== false) {
            return $this->success(null, '编辑成功');
        }
        return $this->error('编辑失败');
    }

    /**
     * 删除测试
     */
    public function delete($id)
    {
        $row = Db::name('rsky_demo')->where('id', $id)->find();
        if (!$row) {
            return $this->error('测试不存在');
        }
        $result = Db::name('rsky_demo')->where('id', $id)->delete();
        if ($result) {
            return $this->success(null, '删除成功');
        }
        return $this->error('删除失败');
    }

    /**
     * 获取模块配置
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/demo/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'demo',
            'name' => '测试',
            'description' => '测试',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => '',
            'sort' => 100,
        ]);
    }

    /**
     * 保存模块配置
     */
    public function saveConfig()
    {
        $data = Request::post();
        $moduleJsonPath = root_path() . 'modules/demo/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            if (isset($data['name'])) $moduleData['name'] = $data['name'];
            if (isset($data['description'])) $moduleData['description'] = $data['description'];
            if (isset($data['author'])) $moduleData['author'] = $data['author'];
            if (isset($data['icon'])) $moduleData['icon'] = $data['icon'];
            if (isset($data['sort'])) $moduleData['sort'] = (int)$data['sort'];
            if (file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return $this->success(null, '配置保存成功');
            }
            return $this->error('配置保存失败');
        }
        return $this->error('模块配置文件不存在');
    }
}