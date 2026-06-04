<?php
declare (strict_types = 1);

namespace app\service;

use app\model\Menu;
use think\facade\Cache;

/**
 * 权限检查服务
 * 
 * 负责 RBAC 权限检查的所有业务逻辑
 */
class PermissionService
{
    const CONFIG_PATH = 'route-permissions.json';

    public function getPublicRoutes(): array { $config = $this->loadConfig(); return $config['public_routes'] ?? []; }
    public function getMenuApiMap(): array { $config = $this->loadConfig(); return $config['menu_api_map'] ?? []; }

    public function isPublicRoute(string $routePath): bool
    {
        foreach ($this->getPublicRoutes() as $publicRoute) {
            // 修复 P1-33: 之前 strpos === 0 模糊匹配，存在越权风险
            // 例如 publicRoute='auth/logout'，routePath='auth/logoutabc' 也会匹配
            // 修复：要求精确匹配，或前缀后必须跟 '/' 分隔符
            if ($routePath === $publicRoute) return true;
            if (strpos($routePath, $publicRoute . '/') === 0) return true;
        }
        return false;
    }

    /**
     * 获取角色允许访问的 API 前缀列表
     */
    public function getAllowedApiPrefixes(array $permissionIds): array
    {
        $cacheKey = 'permission_api_prefixes:' . implode(',', $permissionIds);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) return $cached;
        
        $menus = Menu::where('status', 1)->whereIn('id', $permissionIds)->select()->toArray();
        $prefixes = [];
        $menuApiMap = $this->getMenuApiMap();
        
        foreach ($menus as $menu) {
            $menuPath = $menu['path'] ?? '';
            if (empty($menuPath)) continue;
            if (isset($menuApiMap[$menuPath])) {
                $prefixes = array_merge($prefixes, $menuApiMap[$menuPath]);
            } else {
                $apiPrefix = preg_replace('/^module\//', '', ltrim($menuPath, '/'));
                if (!empty($apiPrefix)) $prefixes[] = $apiPrefix;
            }
        }
        $prefixes = array_values(array_unique($prefixes));
        Cache::set($cacheKey, $prefixes, 300);
        return $prefixes;
    }

    protected function loadConfig(): array
    {
        $configPath = config_path() . self::CONFIG_PATH;
        if (!file_exists($configPath)) return [];
        $content = file_get_contents($configPath);
        return $content ? (json_decode($content, true) ?: []) : [];
    }
}
