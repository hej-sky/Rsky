<?php

namespace app\controller\admin;

use app\model\Admin;
use app\model\Module as ModuleModel;
use app\model\ModulePermission;
use app\service\ModuleService;
use app\constants\SystemConstants;
class ModuleController extends BaseController
{
    /**
     * 检查当前管理员是否有指定模块的操作权限
     * 超级管理员(id=1)和全权限角色(permission_ids="*")跳过检查
     */
    protected function checkModulePermission(string $code, string $action): bool
    {
        $adminId = $this->getAdminId();
        if ($adminId === SystemConstants::SUPER_ADMIN_ID) {
            return true;
        }

        $admin = Admin::with('role')->find($adminId);
        if (!$admin || !$admin->role) {
            return false;
        }

        if ($admin->role->permission_ids === '*') {
            return true;
        }

        return ModulePermission::checkPermission($admin->role_id, $code, $action);
    }

    /**
     * 获取当前管理员对各模块的操作权限
     */
    public function permissions()
    {
        $adminId = $this->getAdminId();
        $isAdmin = $adminId === SystemConstants::SUPER_ADMIN_ID;

        if ($isAdmin) {
            $modules = ModuleModel::column('code');
            $permissions = [];
            foreach ($modules as $code) {
                $permissions[$code] = ['can_install' => true, 'can_uninstall' => true];
            }
            return $this->success($permissions);
        }

        $admin = Admin::with('role')->find($adminId);
        if (!$admin || !$admin->role) {
            return $this->success([]);
        }

        if ($admin->role->permission_ids === '*') {
            $modules = ModuleModel::column('code');
            $permissions = [];
            foreach ($modules as $code) {
                $permissions[$code] = ['can_install' => true, 'can_uninstall' => true];
            }
            return $this->success($permissions);
        }

        $modulePermissions = ModulePermission::where('role_id', $admin->role_id)->select();
        $permissions = [];
        foreach ($modulePermissions as $mp) {
            $permissions[$mp->module_code] = [
                'can_install' => (bool) $mp->can_install,
                'can_uninstall' => (bool) $mp->can_uninstall,
            ];
        }
        return $this->success($permissions);
    }
    public function list()
    {
        $modules = ModuleModel::where('is_installed', 1)->order('sort', 'asc')->order('id', 'asc')->select();
        return $this->success($modules);
    }

    public function all()
    {
        $modules = ModuleModel::order('sort', 'asc')->order('id', 'asc')->select();
        return $this->success($modules);
    }

    public function available()
    {
        $available = ModuleService::getAvailableModules();
        return $this->success($available);
    }

    public function detail($code)
    {
        $module = ModuleModel::where('code', $code)->find();
        if (!$module) {
            $module = ModuleService::getModuleInfo($code);
            if (!$module) {
                return $this->error('模块不存在');
            }
        }
        return $this->success($module);
    }

    public function install($code)
    {
        if (!$this->checkModulePermission($code, 'install')) {
            return $this->error('您没有安装该模块的权限');
        }

        $existing = ModuleModel::where('code', $code)->find();
        if ($existing && $existing->is_installed) {
            return $this->error('模块已安装');
        }

        try {
            $result = ModuleService::install($code);
            if ($result) {
                return $this->success(null, '安装成功');
            }
            return $this->error('安装失败');
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage());
        } catch (\Exception $e) {
            return $this->error('安装失败: ' . $e->getMessage());
        }
    }

    public function uninstall($code)
    {
        if (!$this->checkModulePermission($code, 'uninstall')) {
            return $this->error('您没有卸载该模块的权限');
        }

        $module = ModuleModel::where('code', $code)->find();
        if (!$module) {
            return $this->error('模块不存在');
        }
        if (!$module->is_installed) {
            return $this->error('模块未安装');
        }
        if ($module->is_system) {
            return $this->error('系统模块不能卸载');
        }

        $keepData = (bool) request()->post('keepData', false);
        $backup = (bool) request()->post('backup', false);

        try {
            $result = ModuleService::uninstall($code, $keepData, $backup);
            if ($result) {
                return $this->success(null, '卸载成功');
            }
            return $this->error('卸载失败');
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage());
        } catch (\Exception $e) {
            return $this->error('卸载失败: ' . $e->getMessage());
        }
    }

    public function sync()
    {
        $result = ModuleService::syncModules();
        return $this->success($result, '同步成功');
    }

    /**
     * 安全(2026-12-17): 校验模块 code 并解析 module.json 真实路径，防止路径穿越。
     * 仅允许 [a-z0-9_]，且 realpath 必须位于 modules/ 目录之内。
     *
     * @return string|null 合法路径；不合法返回 null
     */
    private function resolveModuleJsonPath($code): ?string
    {
        if (!is_string($code) || !preg_match('/^[a-z0-9_]+$/i', $code)) {
            return null;
        }
        $modulesRoot = realpath(root_path() . 'modules');
        if ($modulesRoot === false) {
            return null;
        }
        $candidate = $modulesRoot . DIRECTORY_SEPARATOR . $code . DIRECTORY_SEPARATOR . 'module.json';
        $real = realpath($candidate);
        // 文件可能尚不存在时 realpath 返回 false，此时退回到校验父目录
        if ($real === false) {
            $realDir = realpath(dirname($candidate));
            if ($realDir === false || strpos($realDir . DIRECTORY_SEPARATOR, $modulesRoot . DIRECTORY_SEPARATOR) !== 0) {
                return null;
            }
            return $candidate;
        }
        if (strpos($real, $modulesRoot . DIRECTORY_SEPARATOR) !== 0) {
            return null;
        }
        return $real;
    }

    public function getConfig($code)
    {
        $moduleJsonPath = $this->resolveModuleJsonPath($code);
        if ($moduleJsonPath === null) {
            return $this->error('模块标识不合法');
        }
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->error('模块配置文件不存在');
    }

    public function saveConfig($code)
    {
        $data = request()->post();

        $moduleJsonPath = $this->resolveModuleJsonPath($code);
        if ($moduleJsonPath === null) {
            return $this->error('模块标识不合法');
        }
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            
            if (isset($data['name'])) {
                $moduleData['name'] = $data['name'];
            }
            if (isset($data['description'])) {
                $moduleData['description'] = $data['description'];
            }
            if (isset($data['author'])) {
                $moduleData['author'] = $data['author'];
            }
            if (isset($data['icon'])) {
                $moduleData['icon'] = $data['icon'];
            }
            if (isset($data['sort'])) {
                $moduleData['sort'] = (int)$data['sort'];
            }
            if (!isset($moduleData['config'])) {
                $moduleData['config'] = [];
            }
            if (isset($data['frontend_domain'])) {
                $moduleData['config']['frontend_domain'] = $data['frontend_domain'];
            }
            if (isset($data['detail_path'])) {
                $moduleData['config']['detail_path'] = $data['detail_path'];
            }
            
            if (file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return $this->success(null, '配置保存成功');
            }
            return $this->error('配置保存失败');
        }
        return $this->error('模块配置文件不存在');
    }

    public function refreshAfterInstall()
    {
        try {
            $cacheDir = runtime_path() . 'cache';
            if (is_dir($cacheDir)) {
                $this->deleteDirectory($cacheDir);
            }

            $routeCacheFile = runtime_path() . 'route.php';
            if (file_exists($routeCacheFile)) {
                @unlink($routeCacheFile);
            }

            return $this->success(null, '缓存已清除，请刷新页面查看新菜单');
        } catch (\Exception $e) {
            return $this->error('清除缓存失败: ' . $e->getMessage());
        }
    }

    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            is_dir($path) ? $this->deleteDirectory($path) : @unlink($path);
        }
        @rmdir($dir);
    }
}
