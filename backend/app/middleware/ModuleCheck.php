<?php

namespace app\middleware;

use app\model\Module as ModuleModel;
use app\service\ModuleLoader;
use think\Request;
use think\facade\Cache;
use think\facade\Db;

class ModuleCheck
{
    protected function getModuleRoutes(): array
    {
        $cacheKey = 'module_check_routes';
        $routes = Cache::get($cacheKey);
        if ($routes !== null) {
            return $routes;
        }

        $routes = [];
        $modules = Db::name('module')->where('is_installed', 1)->column('code');
        foreach ($modules as $code) {
            $routes[$code] = $code;
        }

        $specialMappings = $this->getSpecialMappings();
        $routes = array_merge($routes, $specialMappings);

        Cache::set($cacheKey, $routes, 3600);
        return $routes;
    }

    protected function getSpecialMappings(): array
    {
        $cacheKey = 'module_check_special_mappings';
        $mappings = Cache::get($cacheKey);
        if ($mappings !== null) {
            return $mappings;
        }

        $mappings = [];
        ModuleLoader::init();
        $modules = ModuleLoader::discoverModules();
        foreach ($modules as $code => $config) {
            if (!empty($config['route_aliases']) && is_array($config['route_aliases'])) {
                foreach ($config['route_aliases'] as $alias => $target) {
                    $mappings[$alias] = $target;
                }
            }
        }

        Cache::set($cacheKey, $mappings, 3600);
        return $mappings;
    }

    public static function clearCache()
    {
        Cache::delete('module_check_routes');
        Cache::delete('module_check_special_mappings');
    }

    public function handle(Request $request, \Closure $next)
    {
        $path = $request->pathinfo();
        $moduleRoutes = $this->getModuleRoutes();
        $moduleCode = $this->extractModuleCode($path, $moduleRoutes);

        if ($moduleCode && isset($moduleRoutes[$moduleCode])) {
            $actualModuleCode = $moduleRoutes[$moduleCode];

            $module = ModuleModel::where('code', $actualModuleCode)->find();

            if (!$module || !$module->is_installed) {
                return \think\Response::create([
                    'code' => 403,
                    'message' => '模块未安装或未启用',
                    'data' => [
                        'module' => $actualModuleCode,
                        'installed' => $module ? (bool)$module->is_installed : false,
                        'tip' => '请联系管理员安装该模块'
                    ]
                ], 'json', 403);
            }

            if ($module->status != 1) {
                return \think\Response::create([
                    'code' => 403,
                    'message' => '模块已禁用',
                    'data' => [
                        'module' => $actualModuleCode,
                        'status' => $module->status,
                        'tip' => '请联系管理员启用该模块'
                    ]
                ], 'json', 403);
            }
        }

        return $next($request);
    }

    protected function extractModuleCode(string $path, array $moduleRoutes): ?string
    {
        $parts = explode('/', trim($path, '/'));

        foreach ($parts as $part) {
            if (isset($moduleRoutes[$part])) {
                return $part;
            }
        }

        return null;
    }
}
