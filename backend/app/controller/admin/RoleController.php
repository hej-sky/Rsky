<?php

namespace app\controller\admin;

use app\constants\SystemConstants;
use app\model\Admin;
use app\model\Menu;
use app\model\Module as ModuleModel;
use app\model\ModulePermission;
use app\model\Permission;
use app\model\Role;
use app\service\PermissionService;
use think\facade\Cache;
class RoleController extends BaseController
{
    protected string $modelName = Role::class;
    protected string $notFoundMessage = '角色不存在';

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
        $data = request()->only(['name', 'description', 'status', 'permission_ids']);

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

        if ($role->id == SystemConstants::SUPER_ADMIN_ROLE_ID) {
            return $this->error('超级管理员角色不能修改');
        }

        $data = request()->only(['name', 'description', 'status', 'permission_ids']);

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
        $this->clearRoleAdminCache($id);
        return $this->success($role, '编辑成功');
    }

    public function delete($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($role->id == SystemConstants::SUPER_ADMIN_ROLE_ID) {
            return $this->error('超级管理员角色不能删除');
        }

        $adminCount = Admin::where('role_id', $id)->count();
        if ($adminCount > 0) {
            return $this->error("该角色下有 {$adminCount} 个管理员，请先解除关联后再删除");
        }

        ModulePermission::where('role_id', $id)->delete();
        $role->delete();
        return $this->success(null, '删除成功');
    }

    public function setPermission($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($role->id == SystemConstants::SUPER_ADMIN_ROLE_ID) {
            return $this->error('超级管理员角色权限不需要设置');
        }
        $permission_ids = request()->post('permission_ids', '');

        if (!empty($permission_ids) && $permission_ids !== '*') {
            $invalidIds = $this->validatePermissionIds($permission_ids);
            if (!empty($invalidIds)) {
                return $this->error('权限ID无效: ' . implode(',', $invalidIds));
            }
        }

        $role->permission_ids = $permission_ids;
        $role->save();
        $this->clearRoleAdminCache($id);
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

    /**
     * 获取角色的模块操作权限
     */
    public function getModulePermission($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        $modules = ModuleModel::order('sort', 'asc')->order('id', 'asc')->select()->toArray();
        $permissions = ModulePermission::getRolePermissions((int) $id);

        // 将权限按 module_code 索引
        $permMap = [];
        foreach ($permissions as $perm) {
            $permMap[$perm['module_code']] = $perm;
        }

        // 合并模块列表和权限
        $result = [];
        foreach ($modules as $module) {
            $perm = $permMap[$module['code']] ?? null;
            $result[] = [
                'module_code' => $module['code'],
                'module_name' => $module['name'],
                'is_system' => $module['is_system'],
                'is_installed' => $module['is_installed'],
                'can_install' => $perm ? (bool) $perm['can_install'] : false,
                'can_uninstall' => $perm ? (bool) $perm['can_uninstall'] : false,
            ];
        }

        return $this->success($result);
    }

    /**
     * 设置角色的模块操作权限
     */
    public function setModulePermission($id)
    {
        $role = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($role->id == SystemConstants::SUPER_ADMIN_ROLE_ID) {
            return $this->error('超级管理员角色权限不需要设置');
        }

        $permissions = request()->post('permissions', []);
        if (!is_array($permissions)) {
            return $this->error('参数格式错误');
        }

        // 验证 module_code 是否存在
        $validCodes = ModuleModel::column('code');
        $filteredPermissions = [];
        foreach ($permissions as $perm) {
            if (empty($perm['module_code']) || !in_array($perm['module_code'], $validCodes)) {
                continue;
            }
            $filteredPermissions[] = [
                'module_code' => $perm['module_code'],
                'can_install' => (int) ($perm['can_install'] ?? 0),
                'can_uninstall' => (int) ($perm['can_uninstall'] ?? 0),
            ];
        }

        ModulePermission::setRolePermissions((int) $id, $filteredPermissions);
        $this->clearRoleAdminCache($id);
        return $this->success(null, '模块权限设置成功');
    }

    /**
     * 获取权限树（菜单权限+操作权限）
     */
    public function getPermissionTree()
    {
        $permissionService = new PermissionService();
        $tree = $permissionService->getPermissionTree();
        return $this->success($tree);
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

        // 同时验证 menu 表和 permission 表中的 ID
        $validMenuIds = Menu::whereIn('id', $ids)->column('id');
        $validPermissionIds = Permission::whereIn('id', $ids)->column('id');
        $validIds = array_unique(array_merge($validMenuIds, $validPermissionIds));
        $invalidIds = array_diff($ids, $validIds);
        return array_values($invalidIds);
    }

    protected function clearRoleAdminCache(int $roleId): void
    {
        $adminIds = Admin::where('role_id', $roleId)->column('id');
        foreach ($adminIds as $adminId) {
            Cache::delete('perm_admin_' . $adminId);
        }
    }
}
