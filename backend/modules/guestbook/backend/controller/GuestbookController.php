<?php

namespace app\modules\guestbook\backend\controller;

use app\modules\guestbook\model\Guestbook;
/**
 * 留言管理控制器
 */
class GuestbookController extends \app\BaseController
{
    protected string $modelName = Guestbook::class;
    protected string $notFoundMessage = '留言不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'name|title|bookmsg'],
            ['field' => 'ischeck']
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    public function frontList()
    {
        $page = request()->get('page', 1);
        $limit = request()->get('limit', 10);

        $list = Guestbook::where('ischeck', 1)
            ->order('id', 'desc')
            ->paginate(['page' => $page, 'list_rows' => $limit]);

        return $this->success(['list' => $list->items(), 'total' => $list->total()]);
    }

    public function detail($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($guestbook);
    }

    public function add()
    {
        $data = request()->post();
        if (empty($data['bookmsg'])) {
            return $this->error('留言内容不能为空');
        }
        $data['booktime'] = time();
        $data['ip'] = request()->ip();
        $data['ischeck'] = 0;
        $data['isread'] = 0;
        $guestbook = Guestbook::create($data);
        return $this->success($guestbook, '留言提交成功，等待审核');
    }

    public function edit($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->post();
        $guestbook->save($data);
        return $this->success($guestbook, '编辑成功');
    }

    public function delete($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $guestbook->delete();
        return $this->success(null, '删除成功');
    }

    public function check($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $ischeck = request()->post('ischeck', 1);
        $guestbook->ischeck = $ischeck;
        $guestbook->save();
        return $this->success(null, $ischeck ? '审核通过' : '取消审核');
    }

    public function batchCheck()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要操作的留言');
        }
        Guestbook::where('id', 'in', $ids)->update(['ischeck' => 1]);
        return $this->success(null, '批量审核成功');
    }

    public function batchSetStatus()
    {
        $ids = request()->post('ids', []);
        $ischeck = request()->post('ischeck', 0);
        if (empty($ids)) {
            return $this->error('请选择要操作的留言');
        }
        Guestbook::where('id', 'in', $ids)->update(['ischeck' => $ischeck]);
        return $this->success(null, '操作成功');
    }

    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的留言');
        }
        Guestbook::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

    /**
     * 获取模块配置
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/guestbook/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'guestbook',
            'name' => '留言管理',
            'description' => '留言管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'ChatDotRound',
            'sort' => 70,
            'config' => [
                'frontend_domain' => 'http://localhost',
                'list_path' => '/guestbook/'
            ]
        ]);
    }

    /**
     * 保存模块配置
     */
    public function saveConfig()
    {
        $data = request()->post();
        $moduleJsonPath = root_path() . 'modules/guestbook/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            if (isset($data['name'])) $moduleData['name'] = $data['name'];
            if (isset($data['description'])) $moduleData['description'] = $data['description'];
            if (isset($data['author'])) $moduleData['author'] = $data['author'];
            if (isset($data['icon'])) $moduleData['icon'] = $data['icon'];
            if (isset($data['sort'])) $moduleData['sort'] = (int)$data['sort'];
            if (!isset($moduleData['config'])) $moduleData['config'] = [];
            if (isset($data['frontend_domain'])) $moduleData['config']['frontend_domain'] = $data['frontend_domain'];
            if (isset($data['list_path'])) $moduleData['config']['list_path'] = $data['list_path'];
            if (file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return $this->success(null, '配置保存成功');
            }
            return $this->error('配置保存失败');
        }
        return $this->error('模块配置文件不存在');
    }
}
