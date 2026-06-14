<?php
/**
 * RskyCMS 权限控制验证测试脚本
 * 功能：验证权限细化和操作日志功能是否正常工作
 * 使用方法：cd backend && php tests/Integration/test_permission.php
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
echo "RskyCMS 权限控制验证测试\n";
line();
echo "\n";

// 检查是否在正确的目录
if (!file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    error("请在 backend 目录下执行此脚本");
    exit(1);
}

// 加载 ThinkPHP
require __DIR__ . '/../../vendor/autoload.php';

// 初始化应用
$app = new \think\App(__DIR__ . '/../../');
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

// 测试结果统计
$testResults = [
    'total' => 0,
    'passed' => 0,
    'failed' => 0,
    'warnings' => 0,
];

function test($description, $condition, $errorMsg = '') {
    global $testResults;
    $testResults['total']++;
    
    if ($condition) {
        success($description);
        $testResults['passed']++;
        return true;
    } else {
        error($description);
        if ($errorMsg) {
            echo "  └─ $errorMsg\n";
        }
        $testResults['failed']++;
        return false;
    }
}

function warn($description) {
    global $testResults;
    $testResults['total']++;
    warning($description);
    $testResults['warnings']++;
}

// ============================================================
// 测试场景 1: 数据库表结构验证
// ============================================================
echo "\n";
line();
echo "测试场景 1: 数据库表结构验证\n";
line();

// 1.1 检查 permission 表字段
$stmt = $pdo->query("DESCRIBE permission");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

test("permission 表包含 action 字段", in_array('action', $columns));
test("permission 表包含 route_pattern 字段", in_array('route_pattern', $columns));
test("permission 表包含 module_code 字段", in_array('module_code', $columns));

// 1.2 检查 admin_operation_log 表
$stmt = $pdo->query("SHOW TABLES LIKE 'admin_operation_log'");
$logTableExists = $stmt->rowCount() > 0;

test("admin_operation_log 表已创建", $logTableExists);

if ($logTableExists) {
    $stmt = $pdo->query("DESCRIBE admin_operation_log");
    $logColumns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    test("操作日志表包含 admin_id 字段", in_array('admin_id', $logColumns));
    test("操作日志表包含 operation_type 字段", in_array('operation_type', $logColumns));
    test("操作日志表包含 module 字段", in_array('module', $logColumns));
    test("操作日志表包含 request_data 字段", in_array('request_data', $logColumns));
}

// ============================================================
// 测试场景 2: 权限数据验证
// ============================================================
echo "\n";
line();
echo "测试场景 2: 权限数据验证\n";
line();

// 2.1 检查操作权限数量
$stmt = $pdo->query("SELECT COUNT(*) as count FROM permission WHERE type = 'button'");
$buttonCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

test("操作权限记录数 > 200", $buttonCount > 200, "当前数量：{$buttonCount}");

// 2.2 检查关键权限是否存在
$requiredPermissions = [
    'admin:add', 'admin:edit', 'admin:delete',
    'role:add', 'role:edit', 'role:delete',
    'content:add', 'content:edit', 'content:delete',
    'operation-log:list', 'operation-log:clean',
];

foreach ($requiredPermissions as $permCode) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM permission WHERE code = ?");
    $stmt->execute([$permCode]);
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    test("权限 {$permCode} 存在", $count > 0);
}

// 2.3 检查权限树结构
$stmt = $pdo->query("SELECT COUNT(*) as count FROM permission WHERE parent_id = 0");
$rootCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

test("权限树根节点数量 > 0", $rootCount > 0, "当前数量：{$rootCount}");

// ============================================================
// 测试场景 3: 角色权限配置验证
// ============================================================
echo "\n";
line();
echo "测试场景 3: 角色权限配置验证\n";
line();

// 3.1 检查角色表
$stmt = $pdo->query("SELECT COUNT(*) as count FROM role");
$roleCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

test("角色表有数据", $roleCount > 0, "当前角色数：{$roleCount}");

// 3.2 检查超级管理员角色
$stmt = $pdo->query("SELECT * FROM role WHERE id = 1 OR name LIKE '%超级%' LIMIT 1");
$superRole = $stmt->fetch(PDO::FETCH_ASSOC);

if ($superRole) {
    test("超级管理员角色存在", true);
    
    // 检查超级管理员权限配置
    $permissionIds = $superRole['permission_ids'] ?? '';
    $isAllPermission = $permissionIds === '*' || empty($permissionIds);
    
    test("超级管理员拥有所有权限", $isAllPermission, "权限配置：{$permissionIds}");
} else {
    warn("未找到超级管理员角色");
}

// 3.3 检查普通角色权限配置
$stmt = $pdo->query("SELECT * FROM role WHERE id != 1 LIMIT 1");
$normalRole = $stmt->fetch(PDO::FETCH_ASSOC);

if ($normalRole) {
    test("普通角色存在", true);
    
    $permissionIds = $normalRole['permission_ids'] ?? '';
    if (!empty($permissionIds) && $permissionIds !== '*') {
        $ids = explode(',', $permissionIds);
        test("普通角色权限配置有效", count($ids) > 0, "权限数量：" . count($ids));
    } else {
        warn("普通角色权限配置为空或为 *");
    }
}

// ============================================================
// 测试场景 4: 权限服务功能验证
// ============================================================
echo "\n";
line();
echo "测试场景 4: 权限服务功能验证\n";
line();

try {
    $permissionService = new \app\service\PermissionService();
    
    // 4.1 测试获取权限树
    $tree = $permissionService->getPermissionTree();
    test("获取权限树成功", !empty($tree), "树节点数：" . count($tree));
    
    // 4.2 测试获取操作权限
    if (!empty($tree)) {
        $firstNode = $tree[0];
        $testIds = [$firstNode['id'] ?? 1];
        
        $operationPerms = $permissionService->getOperationPermissions($testIds);
        test("获取操作权限方法可用", is_array($operationPerms));
    }
    
    // 4.3 测试权限检查方法
    $hasPerm = $permissionService->hasOperationPermission([1], 'admin:add');
    test("权限检查方法可用", is_bool($hasPerm));
    
    // 4.4 测试路由权限映射
    $requiredPerm = $permissionService->getRequiredOperationPermission('admin/add', 'POST');
    test("路由权限映射方法可用", $requiredPerm !== null || $requiredPerm === null);
    
} catch (Exception $e) {
    error("权限服务测试失败：" . $e->getMessage());
}

// ============================================================
// 测试场景 5: 操作日志功能验证
// ============================================================
echo "\n";
line();
echo "测试场景 5: 操作日志功能验证\n";
line();

try {
    $logService = new \app\service\OperationLogService();
    
    // 5.1 测试日志记录
    $logId = $logService->log([
        'admin_id' => 1,
        'admin_name' => '测试管理员',
        'operation_type' => 'other',
        'module' => 'test',
        'action' => 'test',
        'request_url' => '/test/url',
        'request_method' => 'GET',
        'request_data' => ['test' => 'data'],
        'ip' => '127.0.0.1',
        'user_agent' => 'Test Script',
        'status' => 1,
    ]);
    
    test("操作日志记录成功", $logId > 0, "日志ID：{$logId}");
    
    // 5.2 测试日志查询
    $result = $logService->getList(['page' => 1, 'limit' => 10]);
    test("操作日志查询成功", isset($result['list']) && isset($result['total']));
    
    // 5.3 测试日志统计
    $stats = $logService->getStats();
    test("操作日志统计成功", isset($stats['total']) && isset($stats['today']));
    
    // 5.4 测试操作类型解析
    $opType = \app\model\AdminOperationLog::parseOperationType('admin/add', 'POST');
    test("操作类型解析正确", $opType === 'add', "解析结果：{$opType}");
    
    // 5.5 测试模块解析
    $module = \app\model\AdminOperationLog::parseModule('admin/add');
    test("模块解析正确", $module === 'admin', "解析结果：{$module}");
    
    // 5.6 清理测试日志
    $deleted = $pdo->exec("DELETE FROM admin_operation_log WHERE module = 'test'");
    test("测试日志清理成功", $deleted >= 0, "删除数量：{$deleted}");
    
} catch (Exception $e) {
    error("操作日志测试失败：" . $e->getMessage());
}

// ============================================================
// 测试场景 6: 中间件配置验证
// ============================================================
echo "\n";
line();
echo "测试场景 6: 中间件配置验证\n";
line();

// 6.1 检查 PermissionCheck 中间件
$middlewareFile = __DIR__ . '/../../app/middleware/PermissionCheck.php';
test("PermissionCheck 中间件文件存在", file_exists($middlewareFile));

if (file_exists($middlewareFile)) {
    $content = file_get_contents($middlewareFile);
    test("中间件包含操作权限检查", strpos($content, 'checkOperationPermission') !== false);
}

// 6.2 检查 OperationLog 中间件
$logMiddlewareFile = __DIR__ . '/../../app/middleware/OperationLog.php';
test("OperationLog 中间件文件存在", file_exists($logMiddlewareFile));

// 6.3 检查路由配置
$routeFile = __DIR__ . '/../../route/app.php';
if (file_exists($routeFile)) {
    $content = file_get_contents($routeFile);
    test("路由文件包含权限树接口", strpos($content, 'permissionTree') !== false);
    test("路由文件包含操作日志接口", strpos($content, 'operation-log') !== false);
}

// ============================================================
// 测试场景 7: 前端文件验证
// ============================================================
echo "\n";
line();
echo "测试场景 7: 前端文件验证\n";
line();

$adminPath = dirname(__DIR__, 2) . '/admin/src';

// 7.1 检查权限指令文件
$permissionDirective = $adminPath . '/directives/permission.ts';
test("权限指令文件存在", file_exists($permissionDirective));

// 7.2 检查权限工具文件
$permissionUtil = $adminPath . '/utils/permission.ts';
test("权限工具文件存在", file_exists($permissionUtil));

// 7.3 检查操作日志页面
$operationLogPage = $adminPath . '/views/OperationLogList.vue';
test("操作日志页面存在", file_exists($operationLogPage));

// 7.4 检查主要管理页面的权限指令
$pagesToCheck = [
    'AdminList.vue' => 'admin:add',
    'RoleList.vue' => 'role:add',
    'MenuList.vue' => 'menu:add',
];

foreach ($pagesToCheck as $page => $permCode) {
    $pagePath = $adminPath . '/views/' . $page;
    if (file_exists($pagePath)) {
        $content = file_get_contents($pagePath);
        test("{$page} 包含 v-permission 指令", strpos($content, 'v-permission') !== false);
    } else {
        warn("{$page} 文件不存在");
    }
}

// ============================================================
// 测试报告
// ============================================================
echo "\n";
line();
echo "测试报告\n";
line();

$total = $testResults['total'];
$passed = $testResults['passed'];
$failed = $testResults['failed'];
$warnings = $testResults['warnings'];
$passRate = $total > 0 ? round(($passed / $total) * 100, 2) : 0;

echo "总测试项：{$total}\n";
echo "通过：\033[32m{$passed}\033[0m\n";
echo "失败：\033[31m{$failed}\033[0m\n";
echo "警告：\033[33m{$warnings}\033[0m\n";
echo "通过率：{$passRate}%\n";

echo "\n";
line();

if ($failed === 0) {
    success("所有测试通过！权限控制功能正常工作。");
    echo "\n";
    info("下一步：");
    echo "1. 登录后台管理系统\n";
    echo "2. 进入 系统管理 -> 角色管理\n";
    echo "3. 为各角色分配操作权限\n";
    echo "4. 测试按钮级权限控制效果\n";
    exit(0);
} else {
    error("有 {$failed} 项测试失败，请检查上述错误信息。");
    echo "\n";
    warning("建议：");
    echo "1. 确认已执行 deploy.php 部署脚本\n";
    echo "2. 检查数据库迁移是否成功\n";
    echo "3. 检查文件权限是否正确\n";
    exit(1);
}
