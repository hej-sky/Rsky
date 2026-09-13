<?php
declare (strict_types = 1);

namespace app\middleware;

use app\model\Admin;
use app\service\PermissionService;
use app\constants\SystemConstants;
use think\facade\Cache;
use think\Request;

/**
 * 权限检查中间件
 * 
 * 业务逻辑已委托给 PermissionService
 */
class PermissionCheck
{
    protected PermissionService $permissionService;

    public function __construct() { $this->permissionService = new PermissionService(); }

    public function handle(Request $request, \Closure $next)
    {
        $adminId = $request->admin_id ?? 0;
        if (!$adminId) return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);

        // 性能优化：60 秒缓存 admin+role 查询，避免每个 API 请求都查库
        // （权限/角色变更最迟 PERM_ADMIN_CACHE_TTL 秒后生效）
        $cacheKey = 'perm_admin_' . $adminId;
        $admin = Cache::remember($cacheKey, function () use ($adminId) {
            return Admin::with('role')->find($adminId);
        }, SystemConstants::PERM_ADMIN_CACHE_TTL);
        if (!$admin) {
            // admin 不存在（如被删除）时清理缓存，避免后续请求命中空值
            Cache::delete($cacheKey);
            return json(['code' => 401, 'message' => '账号不存在', 'data' => null], 401);
        }
        // 超级管理员拥有所有权限，直接放行
        if ($admin->id === SystemConstants::SUPER_ADMIN_ID) {
            $request->admin = $admin;
            return $next($request);
        }

        $role = $admin->role;
        if (!$role) return json(['code' => 403, 'message' => '未分配角色，请联系管理员', 'data' => null], 403);
        if ($role->status != 1) return json(['code' => 403, 'message' => '角色已禁用，请联系管理员', 'data' => null], 403);
        if ($role->permission_ids === '*') { $request->admin = $admin; return $next($request); }

        $routePath = $this->getRoutePath($request);
        if ($this->permissionService->isPublicRoute($routePath)) { $request->admin = $admin; return $next($request); }
        
        // 检查菜单级权限
        if (!$this->checkPermission($role, $routePath)) {
            return json(['code' => 403, 'message' => '无权限访问', 'data' => null], 403);
        }
        
        // 检查操作级权限（针对 POST/PUT/DELETE 等写操作）
        if (!$this->checkOperationPermission($role, $routePath, $request->method())) {
            return json(['code' => 403, 'message' => '无操作权限，请联系管理员分配权限', 'data' => null], 403);
        }

        $request->admin = $admin;
        return $next($request);
    }

    protected function getRoutePath(Request $request): string
    {
        $path = $request->path();
        $prefix = config('route-prefix.admin.prefix', 'api/admin/v1');
        if (strpos($path, $prefix . '/') === 0) $path = substr($path, strlen($prefix) + 1);
        return preg_replace('/\/\d+(?=\/|$)/', '', $path);
    }

    protected function checkPermission($role, string $routePath): bool
    {
        if (empty($role->permission_ids)) return false;
        $permissionIds = array_filter(array_map('intval', explode(',', $role->permission_ids)));
        if (empty($permissionIds)) return false;
        $allowedApiPrefixes = $this->permissionService->getAllowedApiPrefixes($permissionIds);
        foreach ($allowedApiPrefixes as $prefix) {
            if ($routePath === $prefix || strpos($routePath, $prefix . '/') === 0) return true;
        }
        return false;
    }

    /**
     * 检查操作级权限（按钮级权限）
     * 针对 POST/PUT/DELETE 等写操作进行权限验证
     */
    protected function checkOperationPermission($role, string $routePath, string $method): bool
    {
        // GET 请求只需要菜单权限，不需要操作权限
        if (strtoupper($method) === 'GET') {
            return true;
        }

        // 获取该路由需要的操作权限编码
        $requiredPermission = $this->permissionService->getRequiredOperationPermission($routePath, $method);
        
        // 如果不需要操作权限（如某些特殊的 POST 请求），直接通过
        if ($requiredPermission === null) {
            return true;
        }

        // 检查角色是否拥有该操作权限
        if (empty($role->permission_ids)) return false;
        $permissionIds = array_filter(array_map('intval', explode(',', $role->permission_ids)));
        if (empty($permissionIds)) return false;

        return $this->permissionService->hasOperationPermission($permissionIds, $requiredPermission);
    }
}
