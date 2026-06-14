<?php
/**
 * RskyCMS 一键部署脚本
 * 功能：执行数据库迁移、清理缓存、重置权限
 * 使用方法：cd backend && php scripts/deploy.php
 */

// 设置错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 颜色输出函数
function success($msg) { echo "\033[32m✓ $msg\033[0m\n"; }
function error($msg) { echo "\033[31m✗ $msg\033[0m\n"; }
function warning($msg) { echo "\033[33m⚠ $msg\033[0m\n"; }
function info($msg) { echo "\033[36mℹ $msg\033[0m\n"; }
function line() { echo str_repeat('-', 60) . "\n"; }

echo "\n";
line();
echo "RskyCMS 权限细化与操作日志 - 一键部署脚本\n";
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

if (empty($dbname)) {
    error("数据库配置为空，请检查 config/database.php");
    exit(1);
}

info("数据库信息：{$user}@{$host}:{$port}/{$dbname}");
echo "\n";

// 步骤1：检查数据库连接
line();
echo "步骤 1/5: 检查数据库连接\n";
line();

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    success("数据库连接成功");
} catch (PDOException $e) {
    error("数据库连接失败：" . $e->getMessage());
    exit(1);
}

// 步骤2：执行权限迁移脚本
echo "\n";
line();
echo "步骤 2/5: 执行权限迁移脚本\n";
line();

$permissionSql = __DIR__ . '/../sql/fix_permission_init_20260612.sql';
if (!file_exists($permissionSql)) {
    error("权限迁移脚本不存在：{$permissionSql}");
    exit(1);
}

try {
    $sql = file_get_contents($permissionSql);
    $pdo->exec("USE `{$dbname}`");
    
    // 分割 SQL 语句
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $executed = 0;
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        $pdo->exec($statement);
        $executed++;
    }
    
    success("权限迁移脚本执行成功（{$executed} 条语句）");
} catch (PDOException $e) {
    error("权限迁移脚本执行失败：" . $e->getMessage());
    warning("如果表已存在，可以忽略此错误");
}

// 步骤3：执行操作日志迁移脚本
echo "\n";
line();
echo "步骤 3/5: 执行操作日志迁移脚本\n";
line();

$logSql = __DIR__ . '/../sql/fix_permission_init_20260612.sql';
if (!file_exists($logSql)) {
    error("操作日志迁移脚本不存在：{$logSql}");
    exit(1);
}

try {
    $sql = file_get_contents($logSql);
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $executed = 0;
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        $pdo->exec($statement);
        $executed++;
    }
    
    success("操作日志迁移脚本执行成功（{$executed} 条语句）");
} catch (PDOException $e) {
    error("操作日志迁移脚本执行失败：" . $e->getMessage());
    warning("如果表已存在，可以忽略此错误");
}

// 步骤4：清理缓存
echo "\n";
line();
echo "步骤 4/5: 清理系统缓存\n";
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
        
        // 删除空目录
        @rmdir($runtimePath);
        
        success("缓存清理完成（删除 {$deletedCount} 个文件）");
    } else {
        warning("runtime 目录不存在");
    }
} catch (Exception $e) {
    warning("缓存清理失败：" . $e->getMessage());
}

// 步骤5：验证部署结果
echo "\n";
line();
echo "步骤 5/5: 验证部署结果\n";
line();

try {
    // 检查 permission 表
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM permission WHERE type = 'button'");
    $buttonCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($buttonCount > 0) {
        success("权限表已更新（{$buttonCount} 条操作权限）");
    } else {
        warning("权限表中没有操作权限记录");
    }
    
    // 检查 admin_operation_log 表
    $stmt = $pdo->query("SHOW TABLES LIKE 'admin_operation_log'");
    if ($stmt->rowCount() > 0) {
        success("操作日志表已创建");
        
        // 检查表结构
        $stmt = $pdo->query("DESCRIBE admin_operation_log");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        success("操作日志表字段：" . implode(', ', array_slice($columns, 0, 5)) . '...');
    } else {
        error("操作日志表未创建");
    }
    
    // 检查 menu 表中的操作日志菜单
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM menu WHERE name = '操作日志'");
    $menuCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($menuCount > 0) {
        success("操作日志菜单已添加");
    } else {
        warning("操作日志菜单未添加，请手动添加");
    }
    
} catch (PDOException $e) {
    error("验证失败：" . $e->getMessage());
}

// 部署完成
echo "\n";
line();
success("部署完成！");
line();
echo "\n";
info("后续步骤：");
echo "1. 登录后台管理系统\n";
echo "2. 进入 系统管理 -> 角色管理\n";
echo "3. 为各角色重新分配权限（包括操作权限）\n";
echo "4. 进入 系统管理 -> 操作日志 查看日志功能\n";
echo "\n";
info("如需测试权限控制，请运行：php tests/Integration/test_permission.php");
echo "\n";
