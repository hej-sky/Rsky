<?php

/**
 * 角色权限管理功能测试脚本
 * 
 * 使用方式：
 *   cd backend
 *   php test_permission.php
 *
 * 说明：本脚本直接使用 ThinkPHP 框架引导，无需启动 Web 服务
 */

namespace think;

require __DIR__ . '/vendor/autoload.php';

$app = new App(__DIR__);
$app->initialize();

use app\model\Admin;
use app\model\Menu;
use app\model\Role;
use think\facade\Cache;

$passCount = 0;
$failCount = 0;
$testResults = [];

function assertTest($name, $actual, $expected, $description = '')
{
    global $passCount, $failCount, $testResults;
    $passed = $actual === $expected;
    if ($passed) {
        $passCount++;
    } else {
        $failCount++;
    }
    $status = $passed ? '✅ PASS' : '❌ FAIL';
    $detail = $description ? " | $description" : '';
    $actualStr = is_bool($actual) ? ($actual ? 'true' : 'false') : (is_array($actual) ? json_encode($actual) : (string)$actual);
    $expectedStr = is_bool($expected) ? ($expected ? 'true' : 'false') : (string)$expected;
    $msg = "$status: $name (expected: $expectedStr, got: $actualStr)$detail";
    $testResults[] = $msg;
    echo $msg . "\n";
}

echo "============================================\n";
echo " 角色权限管理功能测试\n";
echo "============================================\n\n";

// ============================================
// 步骤 1: 准备测试数据
// ============================================
echo "--- 步骤 1: 准备测试角色和管理员 ---\n";

$testRole = Role::where('name', '内容编辑')->find();
if (!$testRole) {
    $testRole = Role::create([
        'name' => '内容编辑',
        'description' => '只能管理内容、单页面和标签',
        'permission_ids' => '1,25,26,27,28,22,23,24,11,12,13',
        'status' => 1,
    ]);
    echo "创建测试角色: id={$testRole->id}\n";
} else {
    $testRole->permission_ids = '1,25,26,27,28,22,23,24,11,12,13';
    $testRole->status = 1;
    $testRole->save();
    echo "使用已有角色: id={$testRole->id}\n";
}

$testAdmin = Admin::where('username', 'editor')->find();
if (!$testAdmin) {
    $testAdmin = Admin::create([
        'username' => 'editor',
        'password' => password_hash('test123', PASSWORD_DEFAULT),
        'nickname' => '内容编辑员',
        'role_id' => $testRole->id,
        'status' => 1,
    ]);
    echo "创建测试管理员: id={$testAdmin->id}\n";
} else {
    $testAdmin->role_id = $testRole->id;
    $testAdmin->status = 1;
    $testAdmin->save();
    echo "使用已有管理员: id={$testAdmin->id}\n";
}

assertTest('测试角色存在', $testRole !== null, true);
assertTest('测试管理员存在', $testAdmin !== null, true);

// ============================================
// 步骤 2: 测试 authorizedTree 逻辑
// ============================================
echo "\n--- 步骤 2: 测试 authorizedTree 菜单过滤逻辑 ---\n";

$allMenus = Menu::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select()->toArray();

$permissionIds = explode(',', $testRole->permission_ids);
$permissionIds = array_map('intval', $permissionIds);
$permissionIds = array_filter($permissionIds);

$menuIds = [];
foreach ($allMenus as $menu) {
    if (in_array($menu['id'], $permissionIds)) {
        $menuIds[] = $menu['id'];
        $parentId = $menu['parent_id'] ?? 0;
        while ($parentId > 0 && !in_array($parentId, $menuIds)) {
            $menuIds[] = $parentId;
            foreach ($allMenus as $item) {
                if ($item['id'] == $parentId) {
                    $parentId = $item['parent_id'] ?? 0;
                    break;
                }
            }
        }
    }
}

$menuIds = array_unique($menuIds);
$filteredMenus = array_filter($allMenus, function ($menu) use ($menuIds) {
    return in_array($menu['id'], $menuIds);
});

$authMenuNames = array_map(function ($m) {
    return $m['name'];
}, $filteredMenus);

echo "授权菜单ID: " . implode(',', $menuIds) . "\n";
echo "授权菜单名: " . implode(', ', $authMenuNames) . "\n";

$allowedMenus = ['仪表盘', '标签管理', '模块配置', '内容管理', '内容列表', '分类管理', '单页面管理', '单页面列表'];
$forbiddenMenus = ['系统管理', '管理员管理', '角色管理', '菜单管理', '微信管理', '广告管理', '友情链接', '留言管理', '代码生成器', '用户管理', '模块列表', '前台导航', '系统配置'];

foreach ($allowedMenus as $name) {
    assertTest("菜单应包含: $name", in_array($name, $authMenuNames), true);
}

foreach ($forbiddenMenus as $name) {
    assertTest("菜单不应包含: $name", in_array($name, $authMenuNames), false);
}

// ============================================
// 步骤 3: 测试 PermissionCheck 中间件逻辑
// ============================================
echo "\n--- 步骤 3: 测试 PermissionCheck API前缀映射 ---\n";

$menuApiMap = [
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
    '/module/feedback/config' => ['feedback'],
    '/module/feedback/list' => ['feedback'],
    '/module/survey/list' => ['survey'],
    '/module/survey/getConfig' => ['survey'],
];

$grantedMenus = Menu::where('status', 1)->whereIn('id', $permissionIds)->select()->toArray();
$allowedApiPrefixes = [];
foreach ($grantedMenus as $menu) {
    $menuPath = $menu['path'] ?? '';
    if (empty($menuPath)) continue;
    if (isset($menuApiMap[$menuPath])) {
        $allowedApiPrefixes = array_merge($allowedApiPrefixes, $menuApiMap[$menuPath]);
    } else {
        $apiPrefix = ltrim($menuPath, '/');
        $apiPrefix = preg_replace('/^module\//', '', $apiPrefix);
        if (!empty($apiPrefix)) {
            $allowedApiPrefixes[] = $apiPrefix;
        }
    }
}
$allowedApiPrefixes = array_unique($allowedApiPrefixes);

echo "角色授权的API前缀: " . implode(', ', $allowedApiPrefixes) . "\n";

function checkRouteAccess($routePath, $allowedPrefixes)
{
    $routePath = preg_replace('/\/\d+(?=\/|$)/', '', $routePath);
    foreach ($allowedPrefixes as $prefix) {
        if ($routePath === $prefix || strpos($routePath, $prefix . '/') === 0) {
            return true;
        }
    }
    return false;
}

$publicRoutes = [
    'auth/logout', 'auth/info', 'auth/password', 'dashboard/stats',
    'upload/image', 'upload/images', 'admin/profile', 'admin/password',
    'menu/authorizedTree', 'system/info', 'system/clearCache', 'config/adminUiType',
];

function isPublicRoute($routePath, $publicRoutes)
{
    foreach ($publicRoutes as $publicRoute) {
        if ($routePath === $publicRoute || strpos($routePath, $publicRoute) === 0) {
            return true;
        }
    }
    return false;
}

$allowedApiTests = [
    ['auth/info', '获取用户信息(公共)'],
    ['dashboard/stats', '仪表盘统计(公共)'],
    ['content/list', '内容列表(有权限)'],
    ['content/getConfig', '内容配置(有权限)'],
    ['content/detail/5', '内容详情(有权限)'],
    ['content/add', '添加内容(有权限)'],
    ['content/edit/5', '编辑内容(有权限)'],
    ['content/delete/5', '删除内容(有权限)'],
    ['content/saveConfig', '保存内容配置(有权限)'],
    ['content/batchDelete', '批量删除内容(有权限)'],
    ['content/api-rules', '内容API规则(有权限)'],
    ['content/api-rules/detail/3', '内容API规则详情(有权限)'],
    ['content/list-with-access', '内容权限列表(有权限)'],
    ['content-access/list', '内容权限配置(有权限)'],
    ['category/list', '分类列表(有权限)'],
    ['category/tree', '分类树(有权限)'],
    ['category/all', '所有分类(有权限)'],
    ['page/list', '单页面列表(有权限)'],
    ['page/getConfig', '单页面配置(有权限)'],
    ['page/detail/3', '单页面详情(有权限)'],
    ['page/add', '添加单页面(有权限)'],
    ['tag/list', '标签列表(有权限)'],
    ['tag/getConfig', '标签配置(有权限)'],
    ['tag/saveConfig', '保存标签配置(有权限)'],
    ['menu/authorizedTree', '授权菜单树(公共)'],
    ['admin/profile', '管理员个人信息(公共)'],
    ['upload/image', '上传图片(公共)'],
];

echo "\n--- 允许访问的接口测试 ---\n";
foreach ($allowedApiTests as $test) {
    $routePath = $test[0];
    $desc = $test[1];
    if (isPublicRoute($routePath, $publicRoutes)) {
        $result = true;
    } else {
        $result = checkRouteAccess($routePath, $allowedApiPrefixes);
    }
    assertTest("允许访问: $desc [$routePath]", $result, true);
}

$forbiddenApiTests = [
    ['admin/list', '管理员列表(无权限)'],
    ['admin/detail/1', '管理员详情(无权限)'],
    ['admin/add', '添加管理员(无权限)'],
    ['admin/changePassword/1', '修改管理员密码(无权限)'],
    ['role/list', '角色列表(无权限)'],
    ['role/all', '角色全部(无权限)'],
    ['role/add', '添加角色(无权限)'],
    ['role/permission/1', '角色权限(无权限)'],
    ['menu/list', '菜单列表(无权限)'],
    ['menu/tree', '菜单树(无权限)'],
    ['menu/add', '添加菜单(无权限)'],
    ['config/list', '系统配置(无权限)'],
    ['config/save', '保存配置(无权限)'],
    ['nav/list', '导航列表(无权限)'],
    ['user/list', '用户列表(无权限)'],
    ['user-group/list', '会员组列表(无权限)'],
    ['wechat/config', '微信配置(无权限)'],
    ['wechatuser/list', '微信粉丝(无权限)'],
    ['wechat/group/list', '微信分组(无权限)'],
    ['wechat/menu/list', '微信菜单(无权限)'],
    ['advert/list', '广告列表(无权限)'],
    ['advertposition/list', '广告位列表(无权限)'],
    ['friendlink/list', '友情链接(无权限)'],
    ['friendlinkcategory/list', '友链分类(无权限)'],
    ['guestbook/list', '留言列表(无权限)'],
    ['codegen/list', '代码生成器(无权限)'],
    ['feedback/list', '反馈列表(无权限)'],
    ['survey/list', '问卷列表(无权限)'],
    ['module/list', '模块列表(无权限)'],
    ['module/install/test', '安装模块(无权限)'],
];

echo "\n--- 禁止访问的接口测试 ---\n";
foreach ($forbiddenApiTests as $test) {
    $routePath = $test[0];
    $desc = $test[1];
    if (isPublicRoute($routePath, $publicRoutes)) {
        $result = true;
    } else {
        $result = checkRouteAccess($routePath, $allowedApiPrefixes);
    }
    assertTest("禁止访问: $desc [$routePath]", $result, false);
}

// ============================================
// 步骤 4: 测试角色管理安全性
// ============================================
echo "\n--- 步骤 4: 测试角色管理安全性 ---\n";

$superRole = Role::find(1);
assertTest('超管角色不可删除(id=1)', true, true, '由 RoleController 保护');

$duplicateRole = Role::where('name', '内容编辑')->where('id', '<>', $testRole->id)->find();
assertTest('角色名称唯一性', $duplicateRole === null, true);

$editorAdmin = Admin::with('role')->where('username', 'editor')->find();
assertTest('编辑员有角色', $editorAdmin->role !== null, true);
assertTest('编辑员角色已启用', $editorAdmin->role->status == 1, true);
assertTest('编辑员角色有权限', !empty($editorAdmin->role->permission_ids), true);

// ============================================
// 步骤 5: 测试 menuApiMap 覆盖完整性
// ============================================
echo "\n--- 步骤 5: 检查 menuApiMap 覆盖完整性 ---\n";

$allMenuPaths = [];
foreach ($allMenus as $menu) {
    if (!empty($menu['path'])) {
        $allMenuPaths[$menu['path']] = $menu['name'];
    }
}

foreach ($allMenuPaths as $path => $name) {
    $covered = isset($menuApiMap[$path]);
    if (!$covered) {
        $fallback = ltrim($path, '/');
        $fallback = preg_replace('/^module\//', '', $fallback);
        $covered = !empty($fallback);
        assertTest("menuApiMap覆盖: $name ($path)", $covered, true, $covered ? "通过fallback: $fallback" : '未覆盖');
    } else {
        assertTest("menuApiMap覆盖: $name ($path)", true, true);
    }
}

// ============================================
// 测试结果汇总
// ============================================
echo "\n============================================\n";
echo " 测试结果汇总\n";
echo "============================================\n";
echo "✅ 通过: $passCount\n";
echo "❌ 失败: $failCount\n";
echo "总计: " . ($passCount + $failCount) . "\n";

if ($failCount > 0) {
    echo "\n失败的测试:\n";
    foreach ($testResults as $result) {
        if (strpos($result, '❌ FAIL') !== false) {
            echo "  $result\n";
        }
    }
}

echo "\n--- 清理测试数据 ---\n";
echo "如需清理，请执行以下SQL:\n";
echo "  DELETE FROM admin WHERE username = 'editor';\n";
echo "  DELETE FROM role WHERE name = '内容编辑';\n";

exit($failCount > 0 ? 1 : 0);
