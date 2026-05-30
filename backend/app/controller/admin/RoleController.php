<?php

namespace app\controller\admin;

use app\model\Admin;
use app\model\Menu;
use app\model\Role;
use think\facade\Request;

class RoleController extends BaseController
{
    protected $modelName = Role::class;
    protected $notFoundMessage = '角色不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [], [['id', 'desc']]);
        return $this->success($data);
    }

    public function all()
    {
        $roles = Role::where('status', 1)->select();
        return $this->success($roles);
    }

    public function detail($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($role);
    }

    public function add()
    {
        $data = Request::only(['name', 'description', 'status', 'permission_ids']);

        if (empty($data['name'])) {
            return $this->error('角色名称不能为空');
        }

        $exists = Role::where('name', $data['name'])->find();
        if ($exists) {
            return $this->error('角色名称已存在');
        }

        if (isset($data['permission_ids']) && !empty($data['permission_ids']) && $data['permission_ids'] !== '*') {
            $invalidIds = $this->validatePermissionIds($data['permission_ids']);
            if (!empty($invalidIds)) {
                return $this->error('权限ID无效: ' . implode(',', $invalidIds));
            }
        }

        $role = Role::create($data);
        return $this->success($role, '添加成功');
    }

    public function edit($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        if ($role->id == 1) {
            return $this->error('超级管理员角色不能修改');
        }

        $data = Request::only(['name', 'description', 'status', 'permission_ids']);

        if (isset($data['name']) && empty($data['name'])) {
            return $this->error('角色名称不能为空');
        }

        if (isset($data['name']) && $data['name'] !== $role->name) {
            $exists = Role::where('name', $data['name'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('角色名称已存在');
            }
        }

        if (isset($data['permission_ids']) && !empty($data['permission_ids']) && $data['permission_ids'] !== '*') {
            $invalidIds = $this->validatePermissionIds($data['permission_ids']);
            if (!empty($invalidIds)) {
                return $this->error('权限ID无效: ' . implode(',', $invalidIds));
            }
        }

        $role->save($data);
        return $this->success($role, '编辑成功');
    }

    public function delete($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($role->id == 1) {
            return $this->error('超级管理员角色不能删除');
        }

        $adminCount = Admin::where('role_id', $id)->count();
        if ($adminCount > 0) {
            return $this->error("该角色下有 {$adminCount} 个管理员，请先解除关联后再删除");
        }

        $role->delete();
        return $this->success(null, '删除成功');
    }

    public function setPermission($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($role->id == 1) {
            return $this->error('超级管理员角色权限不需要设置');
        }
        $permission_ids = Request::post('permission_ids', '');

        if (!empty($permission_ids) && $permission_ids !== '*') {
            $invalidIds = $this->validatePermissionIds($permission_ids);
            if (!empty($invalidIds)) {
                return $this->error('权限ID无效: ' . implode(',', $invalidIds));
            }
        }

        $role->permission_ids = $permission_ids;
        $role->save();
        return $this->success($role, '权限设置成功');
    }

    public function getPermission($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $permission_ids = $role->permission_ids;
        $permissions = [];
        if ($permission_ids === '*') {
            $permissions = ['*'];
        } elseif ($permission_ids) {
            $permissions = explode(',', $permission_ids);
        }
        return $this->success(['role_id' => $id, 'permission_ids' => $permissions]);
    }

    protected function validatePermissionIds($permissionIds)
    {
        if (empty($permissionIds) || $permissionIds === '*') {
            return [];
        }

        $ids = explode(',', $permissionIds);
        $ids = array_map('intval', $ids);
        $ids = array_filter($ids);

        if (empty($ids)) {
            return [];
        }

        $validIds = Menu::whereIn('id', $ids)->column('id');
        $invalidIds = array_diff($ids, $validIds);
        return array_values($invalidIds);
    }
}
