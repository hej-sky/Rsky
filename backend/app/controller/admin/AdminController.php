<?php

namespace app\controller\admin;

use app\model\Admin;
use app\model\Role;
use think\facade\Request;

class AdminController extends BaseController
{
    protected $modelName = Admin::class;
    protected $notFoundMessage = '管理员不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'username|nickname|email|mobile'],
            ['field' => 'status']
        ], [['id', 'desc']], ['role']);
        return $this->success($data);
    }

    public function detail($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage, ['role']);
        return $this->success($admin);
    }

    public function add()
    {
        $data = Request::only(['username', 'password', 'nickname', 'email', 'mobile', 'role_id']);

        if (empty($data['username'])) {
            return $this->error('用户名不能为空');
        }
        if (empty($data['password'])) {
            return $this->error('密码不能为空');
        }
        if (strlen($data['password']) < 6) {
            return $this->error('密码长度不能少于6位');
        }

        $exists = Admin::where('username', $data['username'])->find();
        if ($exists) {
            return $this->error('用户名已存在');
        }

        if (!empty($data['role_id'])) {
            $role = Role::where('id', $data['role_id'])->where('status', 1)->find();
            if (!$role) {
                return $this->error('所选角色不存在或已禁用');
            }
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['status'] = 1;
        $admin = Admin::create($data);
        return $this->success($admin, '添加成功');
    }

    public function edit($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = Request::only(['username', 'nickname', 'email', 'mobile', 'role_id', 'password']);

        if (isset($data['username']) && $data['username'] !== $admin->username) {
            $exists = Admin::where('username', $data['username'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('用户名已存在');
            }
        }

        if (isset($data['role_id']) && !empty($data['role_id'])) {
            $role = Role::where('id', $data['role_id'])->where('status', 1)->find();
            if (!$role) {
                return $this->error('所选角色不存在或已禁用');
            }
        }

        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                return $this->error('密码长度不能少于6位');
            }
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }

        $admin->save($data);
        return $this->success($admin, '编辑成功');
    }

    public function delete($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == 1) {
            return $this->error('超级管理员不能删除');
        }
        $admin->delete();
        return $this->success(null, '删除成功');
    }

    public function profile()
    {
        $adminId = $this->getAdminId();
        if (!$adminId) {
            return $this->error('请先登录');
        }
        $admin = Admin::find($adminId);
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        return $this->success($admin);
    }

    public function password()
    {
        $adminId = $this->getAdminId();
        if (!$adminId) {
            return $this->error('请先登录');
        }
        $admin = Admin::find($adminId);
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        $oldPassword = Request::post('old_password', '');
        $newPassword = Request::post('new_password', '');
        if (!$oldPassword || !$newPassword) {
            return $this->error('请填写完整的密码信息');
        }
        $rawAdmin = Admin::find($adminId)->hidden([]);
        if (!password_verify($oldPassword, $rawAdmin->password)) {
            return $this->error('原密码错误');
        }
        if (strlen($newPassword) < 6) {
            return $this->error('新密码长度不能少于6位');
        }
        $admin->password = password_hash($newPassword, PASSWORD_DEFAULT);
        $admin->save();
        return $this->success(null, '密码修改成功');
    }

    public function changePassword($id)
    {
        $currentAdminId = $this->getAdminId();
        if (!$currentAdminId) {
            return $this->error('请先登录');
        }
        if ($currentAdminId != 1) {
            return $this->error('仅超级管理员可修改其他管理员密码');
        }
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == 1) {
            return $this->error('超级管理员请使用修改密码功能');
        }
        $newPassword = Request::post('new_password', '');
        if (!$newPassword) {
            return $this->error('新密码不能为空');
        }
        if (strlen($newPassword) < 6) {
            return $this->error('新密码长度不能少于6位');
        }
        $admin->password = password_hash($newPassword, PASSWORD_DEFAULT);
        $admin->save();
        return $this->success(null, '密码修改成功');
    }

    public function resetPassword($id)
    {
        $currentAdminId = $this->getAdminId();
        if (!$currentAdminId) {
            return $this->error('请先登录');
        }
        if ($currentAdminId != 1) {
            return $this->error('仅超级管理员可重置其他管理员密码');
        }
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == 1) {
            return $this->error('超级管理员请使用修改密码功能');
        }
        $admin->password = password_hash('rsky@123', PASSWORD_DEFAULT);
        $admin->save();
        return $this->success(null, '密码已重置为默认密码');
    }

    public function updateStatus($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == 1) {
            return $this->error('超级管理员不能修改状态');
        }
        $status = (int)Request::post('status', 0);
        $admin->status = $status;
        $admin->save();
        return $this->success(null, '状态修改成功');
    }
}
