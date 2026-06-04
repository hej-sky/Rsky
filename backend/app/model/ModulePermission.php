<?php

namespace app\model;

use think\Model;

class ModulePermission extends Model
{
    protected $name = 'module_permission';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    /**
     * 检查指定角色是否有某模块的操作权限
     */
    public static function checkPermission(int $roleId, string $moduleCode, string $action): bool
    {
        $record = self::where('role_id', $roleId)
            ->where('module_code', $moduleCode)
            ->find();

        if (!$record) {
            return false;
        }

        if ($action === 'install') {
            return (bool) $record->can_install;
        }

        if ($action === 'uninstall') {
            return (bool) $record->can_uninstall;
        }

        return false;
    }

    /**
     * 获取指定角色的所有模块权限
     */
    public static function getRolePermissions(int $roleId): array
    {
        return self::where('role_id', $roleId)->select()->toArray();
    }

    /**
     * 批量设置角色的模块权限
     */
    public static function setRolePermissions(int $roleId, array $permissions): void
    {
        self::startTrans();
        try {
            // 先删除该角色的所有模块权限
            self::where('role_id', $roleId)->delete();

            // 批量插入新权限
            foreach ($permissions as $perm) {
                if (empty($perm['module_code'])) {
                    continue;
                }
                self::create([
                    'role_id' => $roleId,
                    'module_code' => $perm['module_code'],
                    'can_install' => (int) ($perm['can_install'] ?? 0),
                    'can_uninstall' => (int) ($perm['can_uninstall'] ?? 0),
                ]);
            }

            self::commit();
        } catch (\Exception $e) {
            self::rollback();
            throw $e;
        }
    }
}
