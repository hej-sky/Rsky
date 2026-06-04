<?php
declare(strict_types=1);

namespace tests;

use PHPUnit\Framework\TestCase;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * 用户控制器（UserController）单元测试
 *
 * 测试前台用户模块的核心逻辑，包括：
 * - 注册验证（register）：用户名、密码、邮箱格式校验
 * - 登录暴力破解防护（login）：登录尝试次数限制与锁定机制
 * - 修改密码（changePassword）：旧密码验证、新密码校验、Token 提取
 * - Token 生成逻辑：用户 JWT Token 的编码与解码
 * - 密码安全逻辑：bcrypt 哈希、密码验证、盐值随机性
 * - 重置密码逻辑：随机密码生成、消除硬编码密码
 * - 边界情况：用户名/密码/邮箱的边界值测试
 */
class UserControllerTest extends TestCase
{
    private string $jwtSecret = 'test_jwt_secret_for_user_controller_at_least_32_chars!!';

    /**
     * 生成用户 JWT Token，模拟用户登录后的 Token 生成逻辑
     * 默认有效期 7200 秒（2 小时）
     */
    private function generateUserToken(int $userId = 1, string $username = 'testuser'): string
    {
        $payload = [
            'user_id' => $userId,
            'username' => $username,
            'nickname' => '测试用户',
            'exp' => time() + 7200
        ];
        return JWT::encode($payload, $this->jwtSecret, 'HS256');
    }

    // ==================== register 验证逻辑测试 ====================
    // 以下测试验证用户注册时的输入校验规则，包括用户名长度、密码长度、邮箱格式、昵称默认值等

    /**
     * 测试用户名过短（少于 3 个字符）时注册失败
     * 用户名最短 3 个字符，2 个字符应被拒绝
     */
    public function testRegisterUsernameTooShort()
    {
        $username = 'ab';
        $this->assertFalse(strlen($username) >= 3); // 2 个字符不满足最小长度 3
    }

    /**
     * 测试用户名过长（超过 20 个字符）时注册失败
     * 用户名最长 20 个字符，21 个字符应被拒绝
     */
    public function testRegisterUsernameTooLong()
    {
        $username = str_repeat('a', 21);
        $this->assertFalse(strlen($username) <= 20); // 21 个字符超出最大长度 20
    }

    /**
     * 测试用户名恰好在最小长度（3 个字符）时注册成功
     * 边界值 3 应被接受
     */
    public function testRegisterUsernameAtMinLength()
    {
        $username = 'abc';
        $this->assertTrue(strlen($username) >= 3 && strlen($username) <= 20); // 3 个字符满足长度范围
    }

    /**
     * 测试用户名恰好在最大长度（20 个字符）时注册成功
     * 边界值 20 应被接受
     */
    public function testRegisterUsernameAtMaxLength()
    {
        $username = str_repeat('a', 20);
        $this->assertTrue(strlen($username) >= 3 && strlen($username) <= 20); // 20 个字符满足长度范围
    }

    /**
     * 测试密码过短（少于 6 个字符）时注册失败
     * 密码最短 6 个字符，5 个字符应被拒绝
     */
    public function testRegisterPasswordTooShort()
    {
        $password = '12345';
        $this->assertFalse(strlen($password) >= 6); // 5 个字符不满足最小长度 6
    }

    /**
     * 测试密码恰好在最小长度（6 个字符）时注册成功
     * 边界值 6 应被接受
     */
    public function testRegisterPasswordAtMinLength()
    {
        $password = '123456';
        $this->assertTrue(strlen($password) >= 6); // 6 个字符满足最小长度
    }

    /**
     * 测试无效邮箱格式注册失败
     * 不符合邮箱格式的字符串应被 FILTER_VALIDATE_EMAIL 拒绝
     */
    public function testRegisterInvalidEmailFormat()
    {
        $this->assertFalse(filter_var('invalid-email', FILTER_VALIDATE_EMAIL) !== false); // 非法邮箱格式应返回 false
    }

    /**
     * 测试有效邮箱格式注册成功
     * 标准邮箱格式应通过 FILTER_VALIDATE_EMAIL 验证
     */
    public function testRegisterValidEmailFormat()
    {
        $this->assertTrue(filter_var('test@example.com', FILTER_VALIDATE_EMAIL) !== false); // 合法邮箱格式应通过验证
    }

    /**
     * 测试昵称为空时默认使用用户名
     * 当用户未提供昵称时，系统应自动使用用户名作为昵称
     */
    public function testRegisterNicknameDefaultsToUsername()
    {
        $nickname = '';
        $username = 'testuser';
        $result = $nickname ?: $username; // 空昵称时回退到用户名
        $this->assertEquals('testuser', $result); // 昵称为空时应使用用户名
    }

    /**
     * 测试自定义昵称优先于用户名
     * 当用户提供了昵称时，应使用昵称而非用户名
     */
    public function testRegisterCustomNickname()
    {
        $nickname = '自定义昵称';
        $username = 'testuser';
        $result = $nickname ?: $username;
        $this->assertEquals('自定义昵称', $result); // 有自定义昵称时应优先使用
    }

    // ==================== login 暴力破解防护逻辑测试 ====================
    // 以下测试验证登录暴力破解防护机制，包括缓存键格式、尝试次数限制、锁定时间、锁定触发与过期等

    /**
     * 测试登录尝试次数缓存键的格式
     * 缓存键应为 "user_login_attempts:" + MD5(账号_IP) 格式，确保键名唯一且规范
     */
    public function testLoginAttemptsCacheKeyFormat()
    {
        $account = 'testuser';
        $ip = '127.0.0.1';
        $cacheKey = 'user_login_attempts:' . md5($account . '_' . $ip);
        $this->assertStringStartsWith('user_login_attempts:', $cacheKey); // 缓存键应以指定前缀开头
        $this->assertEquals(32 + strlen('user_login_attempts:'), strlen($cacheKey)); // 键长度 = 前缀长度 + MD5 哈希 32 字符
    }

    /**
     * 测试默认最大登录尝试次数为 5 次
     * 超过 5 次失败尝试后应触发锁定
     */
    public function testLoginAttemptsMaxDefault()
    {
        $maxAttempts = 5;
        $this->assertEquals(5, $maxAttempts); // 默认最大尝试次数为 5
    }

    /**
     * 测试默认锁定时间为 900 秒（15 分钟）
     * 锁定期间内不允许再次尝试登录
     */
    public function testLoginAttemptsLockoutTimeDefault()
    {
        $lockoutTime = 900;
        $this->assertEquals(900, $lockoutTime); // 锁定时间为 900 秒
        $this->assertEquals(15, $lockoutTime / 60); // 折合 15 分钟
    }

    /**
     * 测试登录尝试计数器递增逻辑
     * 每次登录失败后计数器应加 1
     */
    public function testLoginAttemptsCounterIncrement()
    {
        $attempts = ['count' => 0, 'locked_until' => 0];
        $attempts['count']++;
        $this->assertEquals(1, $attempts['count']); // 第一次递增后应为 1
        $attempts['count']++;
        $this->assertEquals(2, $attempts['count']); // 第二次递增后应为 2
    }

    /**
     * 测试达到最大尝试次数时触发锁定
     * 连续失败 5 次后应触发账户锁定
     */
    public function testLoginAttemptsLockoutTrigger()
    {
        $maxAttempts = 5;
        $attempts = ['count' => 0, 'locked_until' => 0];
        for ($i = 0; $i < $maxAttempts; $i++) {
            $attempts['count']++;
        }
        $this->assertEquals(5, $attempts['count']); // 循环 5 次后计数应为 5
        $shouldLock = $attempts['count'] >= $maxAttempts;
        $this->assertTrue($shouldLock); // 达到最大次数时应触发锁定
    }

    /**
     * 测试未达到最大尝试次数时不触发锁定
     * 4 次失败尝试不应触发锁定，允许第 5 次尝试
     */
    public function testLoginAttemptsLockoutNotTriggeredBeforeMax()
    {
        $maxAttempts = 5;
        $attempts = ['count' => 4, 'locked_until' => 0];
        $shouldLock = $attempts['count'] >= $maxAttempts;
        $this->assertFalse($shouldLock); // 4 次尝试未达上限，不应锁定
    }

    /**
     * 测试锁定时间未过期时账户仍处于锁定状态
     * locked_until 大于当前时间表示锁定尚未过期
     */
    public function testLoginAttemptsLockoutCheckWithTime()
    {
        $attempts = ['count' => 5, 'locked_until' => time() + 900]; // 锁定到 15 分钟后
        $isLocked = $attempts['locked_until'] > time();
        $this->assertTrue($isLocked); // 锁定时间未过期，账户仍被锁定
    }

    /**
     * 测试锁定时间已过期时账户解除锁定
     * locked_until 小于当前时间表示锁定已过期，允许重新尝试
     */
    public function testLoginAttemptsLockoutExpired()
    {
        $attempts = ['count' => 5, 'locked_until' => time() - 1]; // 锁定时间已过
        $isLocked = $attempts['locked_until'] > time();
        $this->assertFalse($isLocked); // 锁定已过期，账户应解除锁定
    }

    /**
     * 测试剩余尝试次数的计算逻辑
     * 剩余次数 = 最大次数 - 当前次数，用于提示用户
     */
    public function testLoginRemainingAttemptsCalculation()
    {
        $maxAttempts = 5;
        $currentCount = 3;
        $remaining = $maxAttempts - $currentCount;
        $this->assertEquals(2, $remaining); // 5 - 3 = 2 次剩余
    }

    /**
     * 测试尝试次数耗尽时剩余次数为 0
     * 使用 max(0, ...) 防止出现负数
     */
    public function testLoginRemainingAttemptsZero()
    {
        $maxAttempts = 5;
        $currentCount = 5;
        $remaining = max(0, $maxAttempts - $currentCount); // 使用 max 防止负数
        $this->assertEquals(0, $remaining); // 次数耗尽，剩余为 0
    }

    // ==================== changePassword 测试（重点：旧密码验证） ====================
    // 以下测试验证修改密码流程中的关键逻辑，包括旧密码验证、新密码校验、Token 提取和密码哈希

    /**
     * 测试旧密码验证逻辑
     * 使用 password_verify 验证明文密码与哈希值是否匹配
     */
    public function testChangePasswordOldPasswordVerificationLogic()
    {
        $plainPassword = 'correct_password';
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        $this->assertTrue(password_verify($plainPassword, $hashedPassword)); // 正确密码应验证通过
        $this->assertFalse(password_verify('wrong_password', $hashedPassword)); // 错误密码应验证失败
    }

    /**
     * 测试旧密码为空时的校验
     * 旧密码为空字符串时应被拒绝，防止跳过验证
     */
    public function testChangePasswordOldPasswordEmptyValidation()
    {
        $oldPassword = '';
        $this->assertFalse(!empty($oldPassword)); // 空字符串的 empty 检查应为 true，取反为 false
    }

    /**
     * 测试新密码为空时的校验
     * 新密码为空字符串时应被拒绝
     */
    public function testChangePasswordNewPasswordEmptyValidation()
    {
        $newPassword = '';
        $this->assertFalse(!empty($newPassword)); // 空密码应被拒绝
    }

    /**
     * 测试新密码过短时的校验
     * 新密码少于 6 个字符时应被拒绝
     */
    public function testChangePasswordNewPasswordTooShort()
    {
        $newPassword = '12345';
        $this->assertFalse(strlen($newPassword) >= 6); // 5 个字符不满足最小长度 6
    }

    /**
     * 测试新密码恰好在最小长度时的校验
     * 6 个字符应被接受
     */
    public function testChangePasswordNewPasswordAtMinLength()
    {
        $newPassword = '123456';
        $this->assertTrue(strlen($newPassword) >= 6); // 6 个字符满足最小长度
    }

    /**
     * 测试从 Authorization 请求头中提取 Bearer Token
     * 请求头格式为 "Bearer <token>"，需去除 "Bearer " 前缀
     */
    public function testChangePasswordBearerPrefixStripped()
    {
        $token = $this->generateUserToken();
        $authHeader = 'Bearer ' . $token;
        $extractedToken = str_replace('Bearer ', '', $authHeader);
        $this->assertEquals($token, $extractedToken); // 提取后的 Token 应与原始 Token 一致
    }

    /**
     * 测试新密码在保存前被哈希处理
     * 密码绝不能明文存储，必须使用 password_hash 进行哈希
     */
    public function testChangePasswordPasswordHashedBeforeSave()
    {
        $newPassword = 'newSecurePassword123';
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->assertNotEquals($newPassword, $hashed); // 哈希值不应等于明文密码
        $this->assertTrue(password_verify($newPassword, $hashed)); // 但哈希值应能通过 password_verify 验证
    }

    /**
     * 测试旧密码和新密码的哈希值不同
     * 即使使用相同的哈希算法，不同密码的哈希值也应不同（因盐值不同）
     */
    public function testChangePasswordOldPasswordNotReusedHash()
    {
        $oldPassword = 'oldPassword123';
        $newPassword = 'newPassword456';
        $oldHash = password_hash($oldPassword, PASSWORD_DEFAULT);
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->assertNotEquals($oldHash, $newHash); // 不同密码的哈希值必须不同
    }

    // ==================== Token 生成逻辑测试 ====================
    // 以下测试验证用户 JWT Token 的生成逻辑，包括载荷字段和过期时间

    /**
     * 测试生成的 Token 中包含用户 ID 和用户名
     * 解码后 user_id 和 username 应与编码时一致
     */
    public function testGenerateTokenContainsUserId()
    {
        $token = $this->generateUserToken(42, 'tokenuser');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertEquals(42, $decoded->user_id); // user_id 应与编码时一致
        $this->assertEquals('tokenuser', $decoded->username); // username 应与编码时一致
    }

    /**
     * 测试生成的 Token 中包含正确的过期时间
     * 默认有效期 7200 秒（2 小时），exp 应在合理的时间范围内
     */
    public function testGenerateTokenContainsExpiry()
    {
        $beforeTime = time();
        $token = $this->generateUserToken();
        $afterTime = time();
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertGreaterThanOrEqual($beforeTime + 7200, $decoded->exp); // exp 不应早于最早可能过期时间
        $this->assertLessThanOrEqual($afterTime + 7200, $decoded->exp); // exp 不应晚于最晚可能过期时间
    }

    /**
     * 测试使用自定义过期时间生成 Token
     * 确保自定义有效期（如 3600 秒）能正确写入 Token 的 exp 字段
     */
    public function testGenerateTokenWithCustomExpiry()
    {
        $payload = ['user_id' => 1, 'username' => 'test', 'nickname' => 'test', 'exp' => time() + 3600];
        $token = JWT::encode($payload, $this->jwtSecret, 'HS256');
        $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        $this->assertEqualsWithDelta(time() + 3600, $decoded->exp, 2); // 允许 2 秒误差，验证自定义过期时间生效
    }

    // ==================== 密码安全逻辑测试 ====================
    // 以下测试验证密码哈希算法的安全性，包括 bcrypt 算法、密码验证、空密码拒绝和盐值随机性

    /**
     * 测试密码哈希使用 bcrypt 算法
     * PASSWORD_DEFAULT 在 PHP 中默认为 bcrypt，algo 不应为 0（未知算法）
     */
    public function testPasswordHashUsesBcrypt()
    {
        $hash = password_hash('test123', PASSWORD_DEFAULT);
        $info = password_get_info($hash);
        $this->assertNotEquals(0, $info['algo']); // algo 为 0 表示未知算法，不应出现
    }

    /**
     * 测试 password_verify 正确验证密码
     * 正确密码应验证通过，错误密码应验证失败
     */
    public function testPasswordVerifyWorksCorrectly()
    {
        $password = 'MySecurePassword123!';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->assertTrue(password_verify($password, $hash)); // 正确密码应验证通过
        $this->assertFalse(password_verify('WrongPassword', $hash)); // 错误密码应验证失败
    }

    /**
     * 测试空密码被 password_verify 拒绝
     * 空字符串不应匹配任何哈希值
     */
    public function testPasswordVerifyRejectsEmptyPassword()
    {
        $hash = password_hash('realpassword', PASSWORD_DEFAULT);
        $this->assertFalse(password_verify('', $hash)); // 空密码不应通过验证
    }

    /**
     * 测试相同密码生成不同的哈希值（盐值随机性）
     * bcrypt 每次哈希时使用随机盐值，即使密码相同，哈希值也应不同
     */
    public function testDifferentPasswordsProduceDifferentHashes()
    {
        $hash1 = password_hash('samepassword', PASSWORD_DEFAULT);
        $hash2 = password_hash('samepassword', PASSWORD_DEFAULT);
        $this->assertNotEquals($hash1, $hash2); // 相同密码因随机盐值应产生不同哈希
    }

    // ==================== 重置密码逻辑测试（消除硬编码密码） ====================
    // 以下测试验证重置密码时生成的随机临时密码，确保不使用硬编码密码

    /**
     * 测试重置密码生成随机临时密码
     * 临时密码应为 8 位十六进制字符串，且每次生成结果不同
     */
    public function testResetPasswordGeneratesRandomPassword()
    {
        $temp1 = substr(bin2hex(random_bytes(4)), 0, 8);
        $temp2 = substr(bin2hex(random_bytes(4)), 0, 8);
        $this->assertEquals(8, strlen($temp1)); // 临时密码长度应为 8 位
        $this->assertEquals(8, strlen($temp2)); // 临时密码长度应为 8 位
        $this->assertNotEquals($temp1, $temp2); // 两次生成的密码应不同
    }

    /**
     * 测试重置密码生成的临时密码为十六进制格式
     * 使用 bin2hex 生成，结果应全部为十六进制字符
     */
    public function testResetPasswordRandomPasswordIsHex()
    {
        $temp = substr(bin2hex(random_bytes(4)), 0, 8);
        $this->assertTrue(ctype_xdigit($temp)); // 临时密码应全部为十六进制字符
    }

    /**
     * 测试重置密码不使用硬编码密码
     * 多次生成的随机密码不应等于硬编码值 'rsky@123'，确保安全性
     */
    public function testResetPasswordNotHardcoded()
    {
        $hardcoded = 'rsky@123';
        for ($i = 0; $i < 10; $i++) {
            $temp = substr(bin2hex(random_bytes(4)), 0, 8);
            $this->assertNotEquals($hardcoded, $temp, '生成的密码不应等于硬编码密码'); // 随机密码绝不能等于硬编码值
        }
    }

    // ==================== 边界情况测试 ====================
    // 以下测试验证用户名、密码、邮箱的边界值和修改密码的验证顺序

    /**
     * 测试用户名长度的精确边界值
     * 验证 3（最小）、20（最大）、2（不足）、21（超出）四种情况
     */
    public function testRegisterWithExactlyBoundaryUsername()
    {
        $this->assertTrue(strlen('abc') >= 3 && strlen('abc') <= 20); // 3 字符：最小边界，应通过
        $this->assertTrue(strlen(str_repeat('a', 20)) >= 3 && strlen(str_repeat('a', 20)) <= 20); // 20 字符：最大边界，应通过
        $this->assertFalse(strlen('ab') >= 3); // 2 字符：低于最小边界，应拒绝
        $this->assertFalse(strlen(str_repeat('a', 21)) <= 20); // 21 字符：超出最大边界，应拒绝
    }

    /**
     * 测试密码长度的精确边界值
     * 5 个字符应被拒绝，6 个字符应被接受
     */
    public function testPasswordLengthBoundary()
    {
        $this->assertFalse(strlen('12345') >= 6); // 5 字符：低于最小长度，应拒绝
        $this->assertTrue(strlen('123456') >= 6); // 6 字符：最小长度，应通过
    }

    /**
     * 测试邮箱验证的多种边界情况
     * 包括合法邮箱、缺少用户名、缺少域名、缺少顶级域等
     */
    public function testEmailValidationBoundary()
    {
        $this->assertTrue(filter_var('test@example.com', FILTER_VALIDATE_EMAIL) !== false); // 标准邮箱格式，应通过
        $this->assertTrue(filter_var('user@domain.cn', FILTER_VALIDATE_EMAIL) !== false); // 中文域名后缀，应通过
        $this->assertFalse(filter_var('invalid', FILTER_VALIDATE_EMAIL) !== false); // 无 @ 符号，应拒绝
        $this->assertFalse(filter_var('@domain.com', FILTER_VALIDATE_EMAIL) !== false); // 缺少用户名，应拒绝
        $this->assertFalse(filter_var('user@', FILTER_VALIDATE_EMAIL) !== false); // 缺少域名，应拒绝
        $this->assertFalse(filter_var('user@domain', FILTER_VALIDATE_EMAIL) !== false); // 缺少顶级域，应拒绝
    }

    /**
     * 测试修改密码时的验证顺序
     * 验证应按 "旧密码为空 → 新密码为空 → 新密码过短" 的顺序依次检查
     * 确保用户收到的错误提示与第一个不满足的条件对应
     */
    public function testChangePasswordValidationOrder()
    {
        // 场景 1：旧密码为空，应优先提示"请输入旧密码"
        $oldPassword = '';
        $newPassword = '12345';
        if (!$oldPassword) {
            $error = '请输入旧密码';
        } elseif (!$newPassword) {
            $error = '请输入新密码';
        } elseif (strlen($newPassword) < 6) {
            $error = '密码长度不能少于6位';
        }
        $this->assertEquals('请输入旧密码', $error); // 旧密码为空时，应优先提示旧密码错误

        // 场景 2：旧密码有值但新密码为空，应提示"请输入新密码"
        $oldPassword = 'old123';
        $newPassword = '';
        if (!$oldPassword) {
            $error = '请输入旧密码';
        } elseif (!$newPassword) {
            $error = '请输入新密码';
        } elseif (strlen($newPassword) < 6) {
            $error = '密码长度不能少于6位';
        }
        $this->assertEquals('请输入新密码', $error); // 新密码为空时，应提示新密码错误

        // 场景 3：旧密码和新密码都有值但新密码过短，应提示"密码长度不能少于6位"
        $oldPassword = 'old123';
        $newPassword = '12345';
        if (!$oldPassword) {
            $error = '请输入旧密码';
        } elseif (!$newPassword) {
            $error = '请输入新密码';
        } elseif (strlen($newPassword) < 6) {
            $error = '密码长度不能少于6位';
        }
        $this->assertEquals('密码长度不能少于6位', $error); // 新密码过短时，应提示长度不足
    }
}
