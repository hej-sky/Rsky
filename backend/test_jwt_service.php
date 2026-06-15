<?php
/**
 * JwtService 本地测试脚本
 * 
 * 用于验证 JWT 生成和解码逻辑
 */

require __DIR__ . '/vendor/autoload.php';

// 初始化 ThinkPHP 应用
$app = new \think\App(__DIR__);
$app->initialize();

use app\service\JwtService;

// 设置测试用的 JWT_SECRET（至少 32 位）
putenv('JWT_SECRET=test_secret_key_for_jwt_service_testing_123456');
putenv('JWT_EXPIRE=7200');

echo "=== JwtService 本地测试 ===\n\n";

try {
    $jwtService = new JwtService();
    
    // 测试 1：生成管理员 Token
    echo "【测试 1】生成管理员 Token\n";
    $adminToken = $jwtService->generateAdminToken(
        adminId: 1,
        username: 'admin',
        roleId: 1,
        expire: 86400
    );
    echo "✓ 管理员 Token 生成成功\n";
    echo "Token: " . substr($adminToken, 0, 50) . "...\n\n";
    
    // 测试 2：验证管理员 Token
    echo "【测试 2】验证管理员 Token\n";
    $decodedAdmin = $jwtService->verifyToken($adminToken);
    echo "✓ Token 验证成功\n";
    echo "解码后的 Payload:\n";
    echo "  - admin_id: " . $decodedAdmin->admin_id . "\n";
    echo "  - username: " . $decodedAdmin->username . "\n";
    echo "  - role_id: " . $decodedAdmin->role_id . "\n";
    echo "  - iat: " . date('Y-m-d H:i:s', $decodedAdmin->iat) . "\n";
    echo "  - exp: " . date('Y-m-d H:i:s', $decodedAdmin->exp) . "\n\n";
    
    // 测试 3：生成用户 Token
    echo "【测试 3】生成前台用户 Token\n";
    $userToken = $jwtService->generateUserToken(
        userId: 100,
        username: 'testuser',
        nickname: '测试用户',
        expire: 7200
    );
    echo "✓ 用户 Token 生成成功\n";
    echo "Token: " . substr($userToken, 0, 50) . "...\n\n";
    
    // 测试 4：验证用户 Token
    echo "【测试 4】验证前台用户 Token\n";
    $decodedUser = $jwtService->verifyToken($userToken);
    echo "✓ Token 验证成功\n";
    echo "解码后的 Payload:\n";
    echo "  - user_id: " . $decodedUser->user_id . "\n";
    echo "  - username: " . $decodedUser->username . "\n";
    echo "  - nickname: " . $decodedUser->nickname . "\n";
    echo "  - exp: " . date('Y-m-d H:i:s', $decodedUser->exp) . "\n\n";
    
    // 测试 5：测试过期 Token
    echo "【测试 5】测试过期 Token（应抛出异常）\n";
    try {
        $expiredToken = $jwtService->generateAdminToken(
            adminId: 2,
            username: 'expired_admin',
            roleId: null,
            expire: -1000 // 负数表示已过期
        );
        $jwtService->verifyToken($expiredToken);
        echo "✗ 测试失败：过期 Token 应该抛出异常\n";
    } catch (\Exception $e) {
        echo "✓ 正确捕获异常：" . $e->getMessage() . "\n\n";
    }
    
    // 测试 6：测试无效 Token
    echo "【测试 6】测试无效 Token（应抛出异常）\n";
    try {
        $jwtService->verifyToken('invalid.token.here');
        echo "✗ 测试失败：无效 Token 应该抛出异常\n";
    } catch (\Exception $e) {
        echo "✓ 正确捕获异常：" . $e->getMessage() . "\n\n";
    }
    
    echo "=== 所有测试完成 ===\n";
    
} catch (\Exception $e) {
    echo "✗ 测试过程中发生错误：" . $e->getMessage() . "\n";
    echo "堆栈跟踪:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
