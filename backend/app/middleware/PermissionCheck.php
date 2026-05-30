<?php

namespace app\middleware;

use app\model\Admin;
use app\model\Menu;
use think\facade\Cache;
use think\Request;

class PermissionCheck
{
    protected $publicRoutes = [
        'auth/logout',
        'auth/info',
        'auth/password',
        'dashboard/stats',
        'upload/image',
        'upload/images',
        'admin/profile',
        'admin/password',
        'menu/authorizedTree',
        'system/info',
        'system/clearCache',
        'config/adminUiType',
    ];

    protected $menuApiMap = [
        '/dashboard' => ['dashboard'],
        '/admin/list' => ['admin'],
        '/role/list' => ['role'],
        '/menu/list' => ['menu'],
        '/config/list' => ['config'],
        '/nav/list' => ['nav'],
        '/system/user' => ['user', 'user-group'],
        '/module/list' => ['module'],
        '/module/tag/config' => ['tag'],
        '/module/tag/list' => ['tag'],
        '/module/advert/config' => ['advert'],
        '/module/advert/list' => ['advert'],
        '/module/advert/position/list' => ['advert', 'advertposition'],
        '/module/friendlink/config' => ['friendlink', 'friendlinkcategory'],
        '/module/friendlink/list' => ['friendlink'],
        '/module/friendlink/category/list' => ['friendlinkcategory'],
        '/module/page/config' => ['page', 'content-access'],
        '/module/page/list' => ['page', 'content-access'],
        '/module/content/config' => ['content', 'content-access'],
        '/module/content/list' => ['content', 'content-access'],
        '/module/content/category/list' => ['content', 'category', 'content-access'],
        '/module/wechat/config-base' => ['wechat'],
        '/module/wechat/config' => ['wechat'],
        '/module/wechat/groups' => ['wechat/group', 'wechatuser'],
        '/module/wechat/menu' => ['wechat/menu'],
        '/module/wechat/auto-reply' => ['wechatautoreply'],
        '/module/wechat/messages' => ['wechat/message'],
        '/module/wechat/scenes' => ['wechat/scene'],
        '/module/wechat/material' => ['wechat/material'],
        '/module/wechat/mass-send' => ['masssend'],
        '/module/wechat/users' => ['wechatuser'],
        '/module/guestbook/config' => ['guestbook'],
        '/module/guestbook/list' => ['guestbook'],
        '/module/codegen/list' => ['codegen'],
        '/module/codegen/add' => ['codegen'],
    ];

    public function handle(Request $request, \Closure $next)
    {
        $adminId = $request->admin_id ?? 0;
        if (!$adminId) {
            return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);
        }

        $admin = Admin::with('role')->find($adminId);
        if (!$admin) {
            return json(['code' => 401, 'message' => '账号不存在', 'data' => null], 401);
        }

        if ($admin->id == 1) {
            $request->admin = $admin;
            return $next($request);
        }

        $role = $admin->role;
        if (!$role) {
            return json(['code' => 403, 'message' => '未分配角色，请联系管理员', 'data' => null], 403);
        }

        if ($role->status != 1) {
            return json(['code' => 403, 'message' => '角色已禁用，请联系管理员', 'data' => null], 403);
        }

        if ($role->permission_ids === '*') {
            $request->admin = $admin;
            return $next($request);
        }

        $routePath = $this->getRoutePath($request);
        if ($this->isPublicRoute($routePath)) {
            $request->admin = $admin;
            return $next($request);
        }

        if (!$this->checkPermission($role, $routePath)) {
            return json(['code' => 403, 'message' => '无权限访问', 'data' => null], 403);
        }

        $request->admin = $admin;
        return $next($request);
    }

    protected function getRoutePath(Request $request)
    {
        $path = $request->path();
        $prefix = config('route-prefix.admin.prefix', 'api/admin/v1');
        if (strpos($path, $prefix . '/') === 0) {
            $path = substr($path, strlen($prefix) + 1);
        }
        $path = preg_replace('/\/\d+(?=\/|$)/', '', $path);
        return $path;
    }

    protected function isPublicRoute($routePath)
    {
        foreach ($this->publicRoutes as $publicRoute) {
            if ($routePath === $publicRoute || strpos($routePath, $publicRoute) === 0) {
                return true;
            }
        }
        return false;
    }

    protected function checkPermission($role, $routePath)
    {
        if (empty($role->permission_ids)) {
            return false;
        }

        $permissionIds = explode(',', $role->permission_ids);
        $permissionIds = array_map('intval', $permissionIds);
        $permissionIds = array_filter($permissionIds);

        if (empty($permissionIds)) {
            return false;
        }

        $allowedApiPrefixes = $this->getAllowedApiPrefixes($permissionIds);

        foreach ($allowedApiPrefixes as $prefix) {
            if ($routePath === $prefix || strpos($routePath, $prefix . '/') === 0) {
                return true;
            }
        }

        return false;
    }

    protected function getAllowedApiPrefixes($permissionIds)
    {
        $cacheKey = 'permission_api_prefixes:' . implode(',', $permissionIds);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        $menus = Menu::where('status', 1)->whereIn('id', $permissionIds)->select()->toArray();
        $prefixes = [];
        foreach ($menus as $menu) {
            $menuPath = $menu['path'] ?? '';
            if (empty($menuPath)) {
                continue;
            }

            if (isset($this->menuApiMap[$menuPath])) {
                $prefixes = array_merge($prefixes, $this->menuApiMap[$menuPath]);
            } else {
                $apiPrefix = ltrim($menuPath, '/');
                $apiPrefix = preg_replace('/^module\//', '', $apiPrefix);
                if (!empty($apiPrefix)) {
                    $prefixes[] = $apiPrefix;
                }
            }
        }

        $prefixes = array_unique($prefixes);
        $prefixes = array_values($prefixes);

        Cache::set($cacheKey, $prefixes, 300);

        return $prefixes;
    }
}
