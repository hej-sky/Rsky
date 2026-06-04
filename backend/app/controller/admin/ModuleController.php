<?php

namespace app\controller\admin;

use app\model\Module as ModuleModel;
use app\service\ModuleService;
class ModuleController extends BaseController
{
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

        try {
            $result = ModuleService::uninstall($code, $keepData);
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

    public function getConfig($code)
    {
        $moduleJsonPath = root_path() . 'modules/' . $code . '/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->error('模块配置文件不存在');
    }

    public function saveConfig($code)
    {
        $data = request()->post();
        
        $moduleJsonPath = root_path() . 'modules/' . $code . '/module.json';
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
