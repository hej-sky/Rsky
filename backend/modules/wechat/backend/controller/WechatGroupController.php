<?php

namespace app\modules\wechat\controller;

use app\modules\wechat\model\WechatGroup;
use think\facade\Request;
use think\facade\Db;

class WechatGroupController extends \app\controller\BaseController
{
    public function list()
    {
        try {
            $page = Request::param('page', 1);
            $limit = Request::param('limit', 10);

            $result = WechatGroup::getList($page, $limit);
            return $this->success($result);
        } catch (\think\exception\DbException $e) {
            $errorMsg = $e->getMessage();
            if (strpos($errorMsg, "doesn't exist") !== false || strpos($errorMsg, '不存在') !== false) {
                return $this->error('数据库表 wechat_group 不存在，请先安装微信模块');
            }
            return $this->error('数据库错误: ' . $errorMsg);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function add()
    {
        $data = Request::post();

        if (empty($data['name'])) {
            return $this->error('分组名称不能为空');
        }

        try {
            $group = WechatGroup::createGroup($data);
            return $this->success($group, '添加成功');
        } catch (\Exception $e) {
            return $this->error('添加失败: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = Request::post();

        if (empty($data['name'])) {
            return $this->error('分组名称不能为空');
        }

        try {
            $group = WechatGroup::updateGroup($id, $data);
            if ($group) {
                return $this->success($group, '更新成功');
            }
            return $this->error('分组不存在');
        } catch (\Exception $e) {
            return $this->error('更新失败: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $result = WechatGroup::deleteGroup($id);
            if ($result) {
                return $this->success(null, '删除成功');
            }
            return $this->error('删除失败');
        } catch (\Exception $e) {
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }
}
