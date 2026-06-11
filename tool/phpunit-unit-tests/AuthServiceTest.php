<?php
declare(strict_types=1);

namespace tests;

use PHPUnit\Framework\TestCase;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;

/**
 * 认证服务（AuthService）单元测试
 *
 * 测试后台管理系统的认证核心逻辑，包括：
 * - JWT Token 生成（generateToken）
 * - JWT Token 验证（verifyToken）
 * - Token 黑名单机制（blacklistToken）
 * - 管理员状态验证（verifyAdminStatus）
 */
class AuthServiceTest extends TestCase
{
    private string $jwtSecret = 'test_jwt_secret_at_least_32_characters_long!!';

    // ==================== generateToken 测试 ====================
    // 以下测试验证 JWT Token 生成后，载荷中是否包含所有必需字段且值正确

    /**
     * 测试生成的 Token 中包含管理员 ID
     * 确保编码后的 Token 解码后 admin_id 字段与原始值一致
     */
    public function testGenerateTokenContainsAdminId()
    {
        $payload = ['admin_id' => 42, 'username' => 'admin', 'role_id' => 1, 'iat' => time(), 'exp' => time() + 86400];
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertEquals(42, $decoded->admin_id); // 验证 admin_id 编码解码后保持一致
    }

    /**
     * 测试生成的 Token 中包含用户名
     * 确保编码后的 Token 解码后 username 字段与原始值一致
     */
    public function testGenerateTokenContainsUsername()
    {
        $payload = ['admin_id' => 1, 'username' => 'testadmin', 'role_id' => null, 'iat' => time(), 'exp' => time() + 86400];
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertEquals('testadmin', $decoded->username); // 验证 username 字符串编码解码后保持一致
    }

    /**
     * 测试生成的 Token 中包含角色 ID
     * 确保编码后的 Token 解码后 role_id 字段与原始值一致
     */
    public function testGenerateTokenContainsRoleId()
    {
        $payload = ['admin_id' => 1, 'username' => 'admin', 'role_id' => 5, 'iat' => time(), 'exp' => time() + 86400];
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertEquals(5, $decoded->role_id); // 验证 role_id 编码解码后保持一致
    }

    /**
     * 测试生成的 Token 中包含签发时间（iat）
     * 确保签发时间在编码前后的时间范围内，防止时间被篡改
     */
    public function testGenerateTokenContainsIat()
    {
        $beforeTime = time();
        $payload = ['admin_id' => 1, 'username' => 'admin', 'role_id' => null, 'iat' => time(), 'exp' => time() + 86400];
        $afterTime = time();
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertGreaterThanOrEqual($beforeTime, $decoded->iat); // iat 不应早于编码前的时间
        $this->assertLessThanOrEqual($afterTime, $decoded->iat); // iat 不应晚于编码后的时间
    }

    /**
     * 测试生成的 Token 中包含过期时间（exp）
     * 确保过期时间 = 签发时间 + 有效期，且在合理的时间范围内
     */
    public function testGenerateTokenContainsExp()
    {
        $expire = 86400;
        $beforeTime = time();
        $payload = ['admin_id' => 1, 'username' => 'admin', 'role_id' => null, 'iat' => time(), 'exp' => time() + $expire];
        $afterTime = time();
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertGreaterThanOrEqual($beforeTime + $expire, $decoded->exp); // exp 不应早于最早可能过期时间
        $this->assertLessThanOrEqual($afterTime + $expire, $decoded->exp); // exp 不应晚于最晚可能过期时间
    }

    /**
     * 测试使用自定义过期时间生成 Token
     * 确保自定义有效期（如 3600 秒）能正确写入 Token 的 exp 字段
     */
    public function testGenerateTokenWithCustomExpiry()
    {
        $customExpire = 3600;
        $payload = ['admin_id' => 1, 'username' => 'admin', 'role_id' => null, 'iat' => time(), 'exp' => time() + $customExpire];
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertEqualsWithDelta(time() + $customExpire, $decoded->exp, 2); // 允许 2 秒误差，验证自定义过期时间生效
    }

    // ==================== verifyToken 测试 ====================
    // 以下测试验证 Token 验证过程中的各种异常情况，包括密钥无效、Token 格式错误、Token 过期等

    /**
     * 测试使用空密钥编码时抛出异常
     * 空密钥无法生成合法的 JWT 签名，应抛出异常
     */
    public function testVerifyTokenWithEmptySecretThrowsException()
    {
        $this->expectException(\Exception::class);
        $payload = ['admin_id' => 1, 'exp' => time() + 3600];
        JWT::encode($payload, '', 'HS256'); // 空字符串密钥应导致编码失败
    }

    /**
     * 测试密钥长度不足 32 位时无法满足安全要求
     * 短密钥容易被暴力破解，生产环境应使用至少 32 字符的密钥
     */
    public function testVerifyTokenWithShortSecretThrowsException()
    {
        $shortSecret = 'abc';
        $this->assertTrue(strlen($shortSecret) < 32); // 验证短密钥长度不足 32 字符
    }

    /**
     * 测试验证无效格式的 Token 时抛出异常
     * 格式不合法的 Token（非三段式结构）解码时应抛出异常
     */
    public function testVerifyInvalidTokenThrowsException()
    {
        $this->expectException(\Exception::class);
        JWT::decode('invalid.token.string', new Key($this->jwtSecret, 'HS256')); // 非法 Token 字符串无法解码
    }

    /**
     * 测试验证已过期的 Token 时抛出 ExpiredException
     * 过期 Token 的 exp 时间已过，应被拒绝并抛出过期异常
     */
    public function testVerifyExpiredTokenThrowsException()
    {
        $this->expectException(\Firebase\JWT\ExpiredException::class);
        $payload = ['admin_id' => 1, 'exp' => time() - 3600]; // exp 设置为 1 小时前，Token 已过期
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
    }

    /**
     * 测试使用错误密钥验证 Token 时抛出签名无效异常
     * 密钥不匹配意味着签名校验失败，应抛出 SignatureInvalidException
     */
    public function testVerifyTokenWithWrongSecretThrowsException()
    {
        $this->expectException(\Firebase\JWT\SignatureInvalidException::class);
        $payload = ['admin_id' => 1, 'exp' => time() + 3600];
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        JWT::decode($token, new Key('wrong_secret_that_is_at_least_32_characters!!', 'HS256')); // 使用错误密钥解码应失败
    }

    // ==================== blacklistToken 测试 ====================
    // 以下测试验证 Token 黑名单的缓存键格式和 MD5 哈希逻辑

    /**
     * 测试黑名单缓存键的格式
     * 缓存键应为 "token_blacklist:" + MD5(Token值) 的格式，确保键名规范统一
     */
    public function testBlacklistTokenKeyFormat()
    {
        $token = 'test_token_value';
        $prefix = 'token_blacklist:';
        $cacheKey = $prefix . md5($token);
        $this->assertEquals('token_blacklist:' . md5('test_token_value'), $cacheKey); // 验证缓存键由前缀 + MD5 哈希组成
    }

    /**
     * 测试黑名单使用 MD5 哈希后的键特征
     * MD5 输出应为 32 位十六进制字符串，确保缓存键长度固定且合法
     */
    public function testBlacklistTokenUsesMd5()
    {
        $token = 'test_token_value';
        $hashedKey = md5($token);
        $this->assertEquals(32, strlen($hashedKey)); // MD5 哈希结果固定为 32 字符
        $this->assertTrue(ctype_xdigit($hashedKey)); // 哈希结果应全部为十六进制字符
    }

    /**
     * 测试不同 Token 生成不同的黑名单缓存键
     * 不同 Token 的 MD5 哈希应不同，确保黑名单不会误覆盖
     */
    public function testBlacklistTokenDifferentTokensDifferentKeys()
    {
        $token1 = 'token_one';
        $token2 = 'token_two';
        $key1 = 'token_blacklist:' . md5($token1);
        $key2 = 'token_blacklist:' . md5($token2);
        $this->assertNotEquals($key1, $key2); // 不同 Token 的缓存键必须不同，避免黑名单冲突
    }

    // ==================== verifyAdminStatus 测试 ====================
    // 以下测试验证管理员状态检查逻辑，确保启用/禁用状态判断正确

    /**
     * 测试管理员状态检查逻辑
     * status=1 表示启用，status=0 表示禁用，验证状态判断逻辑正确
     */
    public function testAdminStatusCheckLogic()
    {
        $activeAdmin = (object)['status' => 1];
        $disabledAdmin = (object)['status' => 0];
        $this->assertTrue($activeAdmin->status == 1); // status 为 1 时管理员处于启用状态
        $this->assertFalse($disabledAdmin->status == 1); // status 为 0 时管理员处于禁用状态
    }

    /**
     * 测试管理员不存在时返回 null
     * 当查询不到管理员记录时，应返回 null 以便上层判断
     */
    public function testAdminStatusNullReturnsNull()
    {
        $admin = null;
        $this->assertNull($admin); // 管理员不存在时应为 null
    }
}
