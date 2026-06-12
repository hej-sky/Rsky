<?php
declare (strict_types = 1);

namespace app\service;

use app\model\Menu;
use app\model\Permission;
use think\facade\Cache;

/**
 * 权限检查服务
 * 
 * 负责 RBAC 权限检查的所有业务逻辑
 * 支持菜单级和操作级（按钮级）权限检查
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
     * 获取角色允许访问的 API 前缀列表（菜单级权限）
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

    /**
     * 获取角色拥有的操作级权限（按钮级权限）
     * @param array $permissionIds 角色拥有的权限ID列表
     * @return array 返回权限编码数组，如 ['admin:list', 'admin:add', 'admin:edit']
     */
    public function getOperationPermissions(array $permissionIds): array
    {
        $cacheKey = 'operation_permissions:' . implode(',', $permissionIds);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) return $cached;

        // 查询 permission 表中 type='button' 且 status=1 的记录
        $permissions = Permission::where('status', 1)
            ->where('type', 'button')
            ->whereIn('id', $permissionIds)
            ->column('code');
        
        Cache::set($cacheKey, $permissions, 300);
        return $permissions;
    }

    /**
     * 检查角色是否拥有指定操作权限
     * @param array $permissionIds 角色拥有的权限ID列表
     * @param string $permissionCode 需要检查的权限编码，如 'admin:add'
     * @return bool
     */
    public function hasOperationPermission(array $permissionIds, string $permissionCode): bool
    {
        $operationPerms = $this->getOperationPermissions($permissionIds);
        return in_array($permissionCode, $operationPerms);
    }

    /**
     * 根据路由路径推断需要的操作权限编码
     * @param string $routePath 路由路径，如 'admin/add'
     * @param string $method HTTP方法，如 'POST'
     * @return string|null 返回权限编码，如 'admin:add'，如果不需要操作权限则返回null
     */
    public function getRequiredOperationPermission(string $routePath, string $method = 'GET'): ?string
    {
        // GET 请求通常只需要菜单权限，不需要操作权限
        if (strtoupper($method) === 'GET') {
            return null;
        }

        // 解析路由路径，提取模块和操作
        // 例如: admin/add -> admin:add, admin/edit/1 -> admin:edit
        $parts = explode('/', $routePath);
        if (count($parts) < 2) {
            return null;
        }

        $module = $parts[0];
        $action = $parts[1];

        // 定义操作映射关系
        $actionMap = [
            'add' => 'add',
            'edit' => 'edit',
            'delete' => 'delete',
            'save' => 'save',
            'saveConfig' => 'saveConfig',
            'password' => 'password',
            'resetPassword' => 'resetPassword',
            'changePassword' => 'changePassword',
            'updateStatus' => 'updateStatus',
            'updateSort' => 'updateSort',
            'setPermission' => 'setPermission',
            'setModulePermission' => 'setModulePermission',
            'install' => 'install',
            'uninstall' => 'uninstall',
            'generate' => 'generate',
            'check' => 'check',
            'batchCheck' => 'batchCheck',
            'batchDelete' => 'batchDelete',
            'batchSet' => 'batchSet',
            'batchMoveCategory' => 'batchMoveCategory',
            'reply' => 'reply',
            'sync' => 'sync',
            'send' => 'send',
            'upload' => 'upload',
            'bind' => 'bind',
            'unbind' => 'unbind',
            'assign-group' => 'assignGroup',
            'remove-group' => 'removeGroup',
        ];

        // 检查是否是已知的操作类型
        if (isset($actionMap[$action])) {
            return $module . ':' . $actionMap[$action];
        }

        // 对于其他 POST 请求，返回模块:操作
        return $module . ':' . $action;
    }

    /**
     * 获取所有权限的树形结构（用于前端权限选择）
     * @return array
     */
    public function getPermissionTree(): array
    {
        $cacheKey = 'permission_tree';
        $cached = Cache::get($cacheKey);
        if ($cached !== null) return $cached;

        // 获取所有菜单权限（type='menu'）
        $menuPermissions = Permission::where('status', 1)
            ->where('type', 'menu')
            ->order('sort', 'asc')
            ->select()
            ->toArray();

        // 获取所有操作权限（type='button'）
        $buttonPermissions = Permission::where('status', 1)
            ->where('type', 'button')
            ->order('sort', 'asc')
            ->select()
            ->toArray();

        // 构建按钮权限按 parent_id 分组的映射
        $buttonMap = [];
        foreach ($buttonPermissions as $btn) {
            $buttonMap[$btn['parent_id']][] = $btn;
        }

        // 构建树形结构
        $tree = [];
        foreach ($menuPermissions as $menu) {
            $node = [
                'id' => $menu['id'],
                'name' => $menu['name'],
                'code' => $menu['code'],
                'type' => 'menu',
                'parent_id' => $menu['parent_id'],
                'sort' => $menu['sort'],
                'children' => []
            ];

            // 添加该菜单下的操作权限
            if (isset($buttonMap[$menu['id']])) {
                foreach ($buttonMap[$menu['id']] as $btn) {
                    $node['children'][] = [
                        'id' => $btn['id'],
                        'name' => $btn['name'],
                        'code' => $btn['code'],
                        'type' => 'button',
                        'parent_id' => $btn['parent_id'],
                        'sort' => $btn['sort'],
                        'children' => []
                    ];
                }
            }

            $tree[] = $node;
        }

        Cache::set($cacheKey, $tree, 300);
        return $tree;
    }

    /**
     * 清除权限相关缓存
     */
    public function clearPermissionCache(): void
    {
        // 清除所有权限相关缓存
        Cache::delete('permission_tree');
        // 清除所有角色的 API 前缀缓存
        $keys = Cache::getKeysByPrefix('permission_api_prefixes:');
        foreach ($keys as $key) {
            Cache::delete($key);
        }
        // 清除所有角色的操作权限缓存
        $keys = Cache::getKeysByPrefix('operation_permissions:');
        foreach ($keys as $key) {
            Cache::delete($key);
        }
    }

    protected function loadConfig(): array
    {
        $configPath = config_path() . self::CONFIG_PATH;
        if (!file_exists($configPath)) return [];
        $content = file_get_contents($configPath);
        return $content ? (json_decode($content, true) ?: []) : [];
    }
}
