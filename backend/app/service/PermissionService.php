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
        // 使用 tag 标记缓存，便于批量清理
        Cache::tag('permission')->set($cacheKey, $prefixes, 300);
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
        
        // 使用 tag 标记缓存，便于批量清理
        Cache::tag('permission')->set($cacheKey, $permissions, 300);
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

        // 解析路由路径（去掉空段与纯数字 ID 段），提取模块和动作
        // 支持两类路由：
        //   两段：admin/add              -> admin:add
        //   嵌套：advert/position/add    -> advert-position:add
        //         wechat/menu/sync       -> wechat-menu:sync
        //         governance/standards/add -> governance-standards:add
        //         governance/defects/1/verify -> governance-defects:verify（数字段已剔除）
        $segments = array_values(array_filter(
            array_map('trim', explode('/', trim($routePath, '/'))),
            static fn($seg) => $seg !== '' && !ctype_digit($seg)
        ));
        $count = count($segments);
        if ($count < 2) {
            return null;
        }

        $actionRaw = $segments[$count - 1];

        // 模块代码：平铺路由取第一段；嵌套路由（三段及以上）取前两段用连字符连接，与现有权限记录命名一致
        // （advert-position / wechat-menu / content-api-rules 等）
        $module = $count === 2 ? $segments[0] : $segments[0] . '-' . $segments[1];
        $module = $this->normalizeOperationModule($module);

        $action = $this->normalizeOperationAction($actionRaw);
        if ($action === null) {
            return null;
        }

        return $module . ':' . $action;
    }

    /**
     * 规范化操作权限的模块代码（修正历史遗留的缩写/合并命名）
     *
     * @param string $module 路由推断出的模块名
     * @return string 对齐 permission.module_code 的模块代码
     */
    protected function normalizeOperationModule(string $module): string
    {
        // 路由前缀与 permission 表 module_code 不一致的历史别名
        $moduleMap = [
            'friendlinkcategory' => 'friendlink-category',
            'wechatautoreply' => 'wechat-autoreply',
            'miniappconfig' => 'miniapp',
            'miniapppage' => 'miniapp-page',
            'miniappuser' => 'miniapp-user',
            'orderproduct' => 'order-product',
        ];
        return $moduleMap[$module] ?? $module;
    }

    /**
     * 规范化操作权限的动作名（对齐 permission.code 中的 action 部分）
     *
     * @param string $action 路由末段动作（可能带连字符或历史别名）
     * @return string|null 规范化后的 action；空值返回 null
     */
    protected function normalizeOperationAction(string $action): ?string
    {
        if ($action === '') {
            return null;
        }

        // 历史别名：路由段与权限编码动作不一致的情况
        $actionMap = [
            'permission' => 'setPermission',
            'modulePermission' => 'setModulePermission',
            'changePassword' => 'password',
            'config' => 'saveConfig',
            'update-status' => 'updateStatus',
            'update-sort' => 'updateSort',
            'reset-password' => 'resetPassword',
            'change-password' => 'password',
            'batch-delete' => 'batchDelete',
            'batch-set' => 'batchSet',
            'batch-check' => 'batchCheck',
            'batch-move-category' => 'batchMoveCategory',
            'toggle-status' => 'toggleStatus',
            'assign-group' => 'assignGroup',
            'remove-group' => 'removeGroup',
            'check-code-unique' => 'checkCodeUnique',
            'set-permission' => 'setPermission',
            'set-module-permission' => 'setModulePermission',
            'delete-all' => 'deleteAll',
            'try-match' => 'tryMatch',
            'fetch' => 'fetch',
        ];
        if (isset($actionMap[$action])) {
            return $actionMap[$action];
        }

        // 其余连字符动作统一转小驼峰：detect-secrets -> detectSecrets
        if (strpos($action, '-') !== false) {
            return lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $action))));
        }

        return $action;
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

        // 使用 tag 标记缓存，便于批量清理
        Cache::tag('permission')->set($cacheKey, $tree, 300);
        return $tree;
    }

    /**
     * 清除权限相关缓存
     */
    public function clearPermissionCache(): void
    {
        // 使用 Cache Tag 批量清理所有权限相关缓存
        Cache::tag('permission')->clear();
    }

    protected function loadConfig(): array
    {
        $configPath = config_path() . self::CONFIG_PATH;
        if (!file_exists($configPath)) return [];
        $content = file_get_contents($configPath);
        return $content ? (json_decode($content, true) ?: []) : [];
    }
}
