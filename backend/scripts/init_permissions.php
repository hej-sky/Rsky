<?php
/**
 * RskyCMS 权限初始化脚本
 * 功能：为所有角色初始化完整的权限配置（包括菜单权限和操作权限）
 * 使用方法：cd backend && php scripts/init_permissions.php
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
echo "RskyCMS 权限初始化脚本\n";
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
} catch (PDOException $e) {
    error("数据库连接失败：" . $e->getMessage());
    exit(1);
}

// 步骤1：获取所有权限ID
echo "步骤 1: 获取所有权限ID\n";
line();

try {
    $stmt = $pdo->query("SELECT id FROM permission WHERE status = 1 ORDER BY id");
    $allPermission = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($allPermission)) {
        error("权限表为空，请先执行 deploy.php");
        exit(1);
    }
    
    $allPermissionIds = implode(',', $allPermission);
    success("获取到 " . count($allPermission) . " 个权限");
    
} catch (PDOException $e) {
    error("获取权限失败：" . $e->getMessage());
    exit(1);
}

// 步骤2：获取所有角色
echo "\n步骤 2: 获取所有角色\n";
line();

try {
    $stmt = $pdo->query("SELECT id, name, permission_ids FROM role ORDER BY id");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($roles)) {
        error("角色表为空");
        exit(1);
    }
    
    success("获取到 " . count($roles) . " 个角色");
    
} catch (PDOException $e) {
    error("获取角色失败：" . $e->getMessage());
    exit(1);
}

// 步骤3：更新角色权限
echo "\n步骤 3: 更新角色权限\n";
line();

$updatedCount = 0;
foreach ($roles as $role) {
    $roleId = $role['id'];
    $roleName = $role['name'];
    $oldPermissions = $role['permission_ids'];
    
    try {
        // 超级管理员设置为 '*'
        if ($roleId == 1 || stripos($roleName, '超级') !== false) {
            $newPermissions = '*';
        } else {
            // 其他角色分配所有权限
            $newPermissions = $allPermissionIds;
        }
        
        // 检查是否需要更新
        if ($oldPermissions === $newPermissions) {
            info("角色 [{$roleName}] 权限未变化，跳过");
            continue;
        }
        
        // 更新权限
        $stmt = $pdo->prepare("UPDATE role SET permission_ids = ? WHERE id = ?");
        $stmt->execute([$newPermissions, $roleId]);
        
        $updatedCount++;
        
        if ($newPermissions === '*') {
            success("角色 [{$roleName}] 已设置为超级管理员权限 (*)");
        } else {
            $permCount = count(explode(',', $newPermissions));
            success("角色 [{$roleName}] 已分配 {$permCount} 个权限");
        }
        
    } catch (PDOException $e) {
        error("更新角色 [{$roleName}] 失败：" . $e->getMessage());
    }
}

// 步骤4：清理缓存
echo "\n步骤 4: 清理缓存\n";
line();

try {
    // 清理 ThinkPHP 缓存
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

// 步骤5：验证结果
echo "\n步骤 5: 验证结果\n";
line();

try {
    $stmt = $pdo->query("SELECT id, name, permission_ids FROM role ORDER BY id");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($roles as $role) {
        $roleId = $role['id'];
        $roleName = $role['name'];
        $permissions = $role['permission_ids'];
        
        if ($permissions === '*') {
            success("角色 [{$roleName}] 拥有所有权限 (*)");
        } else {
            $permCount = count(explode(',', $permissions));
            success("角色 [{$roleName}] 拥有 {$permCount} 个权限");
        }
    }
    
} catch (PDOException $e) {
    error("验证失败：" . $e->getMessage());
}

// 完成
echo "\n";
line();
success("权限初始化完成！");
line();
echo "\n";
info("后续步骤：");
echo "1. 重新登录后台管理系统\n";
echo "2. 检查各页面的按钮是否正常显示\n";
echo "3. 如需调整权限，进入 系统管理 -> 角色管理\n";
echo "\n";
