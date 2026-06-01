<?php
declare (strict_types = 1);

namespace app\middleware;

use app\model\Admin;
use app\service\PermissionService;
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

        $admin = Admin::with('role')->find($adminId);
        if (!$admin) return json(['code' => 401, 'message' => '账号不存在', 'data' => null], 401);
        if ($admin->id == 1) { $request->admin = $admin; return $next($request); }

        $role = $admin->role;
        if (!$role) return json(['code' => 403, 'message' => '未分配角色，请联系管理员', 'data' => null], 403);
        if ($role->status != 1) return json(['code' => 403, 'message' => '角色已禁用，请联系管理员', 'data' => null], 403);
        if ($role->permission_ids === '*') { $request->admin = $admin; return $next($request); }

        $routePath = $this->getRoutePath($request);
        if ($this->permissionService->isPublicRoute($routePath)) { $request->admin = $admin; return $next($request); }
        if (!$this->checkPermission($role, $routePath)) return json(['code' => 403, 'message' => '无权限访问', 'data' => null], 403);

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
}
