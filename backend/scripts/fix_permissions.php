<?php
/**
 * RskyCMS 权限初始化修复脚本
 * 功能：修复权限迁移后角色缺少按钮权限的问题
 * 使用方法：cd backend && php scripts/fix_permissions.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 颜色输出函数
function success($msg) { echo "\033[32m✓ $msg\033[0m\n"; }
function error($msg) { echo "\033[31m✗ $msg\033[0m\n"; }
function warning($msg) { echo "\033[33m⚠ $msg\033[0m\n"; }
function info($msg) { echo "\033[36mℹ $msg\033[0m\n"; }
function line() { echo str_repeat('-', 70) . "\n"; }

echo "\n";
line();
echo "RskyCMS 权限初始化修复\n";
line();
echo "\n";

// 检查是否在正确的目录
if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
    error("请在 backend 目录下执行此脚本");
    exit(1);
}

// 加载 ThinkPHP
require __DIR__ . '/../vendor/autoload.php';

// 初始化应用
$app = new \think\App();
$app->initialize();

// 获取数据库配置
$dbConfig = config('database.connections.mysql');
$host = $dbConfig['hostname'] ?? '127.0.0.1';
$port = $dbConfig['hostport'] ?? '3306';
$user = $dbConfig['username'] ?? 'root';
$pass = $dbConfig['password'] ?? '';
$dbname = $dbConfig['database'] ?? '';

try {
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    success("数据库连接成功");
} catch (PDOException $e) {
    error("数据库连接失败：" . $e->getMessage());
    exit(1);
}

// 步骤1：检查权限表数据
echo "\n步骤 1: 检查权限表数据\n";
line();

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM permission");
    $permCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($permCount == 0) {
        error("权限表为空，请先执行数据库迁移脚本");
        exit(1);
    }
    
    success("权限表已有 {$permCount} 条记录");
    
    // 统计菜单权限和按钮权限
    $stmt = $pdo->query("SELECT type, COUNT(*) as count FROM permission WHERE status = 1 GROUP BY type");
    $typeCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($typeCounts as $typeCount) {
        $type = $typeCount['type'] === 'menu' ? '菜单权限' : '按钮权限';
        info("  {$type}：{$typeCount['count']} 条");
    }
    
} catch (PDOException $e) {
    error("检查权限表失败：" . $e->getMessage());
    exit(1);
}

// 步骤2：检查角色权限配置
echo "\n步骤 2: 检查角色权限配置\n";
line();

try {
    $stmt = $pdo->query("SELECT id, name, permission_ids FROM role ORDER BY id");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($roles)) {
        error("角色表为空");
        exit(1);
    }
    
    foreach ($roles as $role) {
        $roleId = $role['id'];
        $roleName = $role['name'];
        $permissionIds = $role['permission_ids'];
        
        if ($permissionIds === '*') {
            info("角色 [{$roleName}] (ID={$roleId})：所有权限 (*)");
        } elseif (empty($permissionIds)) {
            warning("角色 [{$roleName}] (ID={$roleId})：无权限");
        } else {
            $count = count(explode(',', $permissionIds));
            info("角色 [{$roleName}] (ID={$roleId})：{$count} 个权限");
        }
    }
    
} catch (PDOException $e) {
    error("检查角色表失败：" . $e->getMessage());
    exit(1);
}

// 步骤3：获取所有权限ID
echo "\n步骤 3: 获取所有权限ID\n";
line();

try {
    $stmt = $pdo->query("SELECT id FROM permission WHERE status = 1 ORDER BY id");
    $allPermissionIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($allPermissionIds)) {
        error("没有可用的权限记录");
        exit(1);
    }
    
    success("获取到 " . count($allPermissionIds) . " 个权限ID");
    info("权限ID范围：" . min($allPermissionIds) . " - " . max($allPermissionIds));
    
} catch (PDOException $e) {
    error("获取权限ID失败：" . $e->getMessage());
    exit(1);
}

// 步骤4：修复超级管理员权限
echo "\n步骤 4: 修复超级管理员权限\n";
line();

try {
    $permissionIdsStr = implode(',', $allPermissionIds);
    
    // 更新超级管理员角色（ID=1 或名称包含"超级"）
    $stmt = $pdo->prepare("UPDATE role SET permission_ids = ? WHERE id = 1 OR name LIKE '%超级%'");
    $stmt->execute([$permissionIdsStr]);
    
    $updatedCount = $stmt->rowCount();
    
    if ($updatedCount > 0) {
        success("已为 {$updatedCount} 个超级管理员角色分配所有权限");
        success("权限数量：" . count($allPermissionIds) . " 个");
    } else {
        warning("未找到超级管理员角色");
    }
    
} catch (PDOException $e) {
    error("修复权限失败：" . $e->getMessage());
    exit(1);
}

// 步骤5：修复其他角色权限（可选）
echo "\n步骤 5: 修复其他角色权限\n";
line();

try {
    // 获取所有菜单权限ID（用于普通角色）
    $stmt = $pdo->query("SELECT id FROM permission WHERE status = 1 AND type = 'menu' ORDER BY id");
    $menuPermissionIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!empty($menuPermissionIds)) {
        $menuPermissionIdsStr = implode(',', $menuPermissionIds);
        
        // 更新非超级管理员角色
        $stmt = $pdo->prepare("UPDATE role SET permission_ids = ? WHERE id != 1 AND name NOT LIKE '%超级%' AND permission_ids IS NOT NULL AND permission_ids != ''");
        $stmt->execute([$menuPermissionIdsStr]);
        
        $updatedCount = $stmt->rowCount();
        
        if ($updatedCount > 0) {
            success("已为 {$updatedCount} 个普通角色分配菜单权限");
            success("菜单权限数量：" . count($menuPermissionIds) . " 个");
            warning("注意：普通角色需要手动分配按钮权限");
        } else {
            info("没有需要更新的普通角色");
        }
    }
    
} catch (PDOException $e) {
    warning("修复普通角色权限失败：" . $e->getMessage());
}

// 步骤6：验证修复结果
echo "\n步骤 6: 验证修复结果\n";
line();

try {
    $stmt = $pdo->query("SELECT id, name, permission_ids FROM role ORDER BY id");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($roles as $role) {
        $roleName = $role['name'];
        $permissionIds = $role['permission_ids'];
        
        if ($permissionIds === '*') {
            success("角色 [{$roleName}] 拥有所有权限 (*)");
        } else {
            $count = count(explode(',', $permissionIds));
            success("角色 [{$roleName}] 拥有 {$count} 个权限");
        }
    }
    
} catch (PDOException $e) {
    error("验证失败：" . $e->getMessage());
}

// 步骤7：清理缓存
echo "\n步骤 7: 清理系统缓存\n";
line();

try {
    $runtimePath = __DIR__ . '/../runtime';
    if (is_dir($runtimePath)) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($runtimePath, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        
        $deletedCount = 0;
        foreach ($files as $fileinfo) {
            $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
            if (@$todo($fileinfo->getRealPath())) {
                $deletedCount++;
            }
        }
        
        success("缓存清理完成（删除 {$deletedCount} 个文件）");
    }
} catch (Exception $e) {
    warning("缓存清理失败：" . $e->getMessage());
}

// 完成
echo "\n";
line();
success("权限修复完成！");
line();
echo "\n";
info("后续步骤：");
echo "1. 重新登录后台管理系统\n";
echo "2. 检查各页面的按钮是否正常显示\n";
echo "3. 如需调整权限，进入 系统管理 -> 角色管理 -> 编辑角色 -> 权限\n";
echo "\n";
