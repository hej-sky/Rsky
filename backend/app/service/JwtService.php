<?php
declare (strict_types = 1);

namespace app\service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * JWT 统一服务
 *
 * 为管理员（Admin）和前台用户（User）提供统一的 JWT 令牌生成与验证，
 * 消除各控制器中重复的 JWT 编解码逻辑。
 */
class JwtService
{
    /**
     * 为管理员生成 JWT Token
     *
     * @param int    $adminId  管理员 ID
     * @param string $username 管理员用户名
     * @param int|null $roleId 角色 ID
     * @param int    $expire   有效期（秒），默认 86400（24 小时）
     * @return string JWT Token 字符串
     * @throws \RuntimeException JWT_SECRET 未配置或长度不足时抛出
     */
    public function generateAdminToken(int $adminId, string $username, ?int $roleId = null, int $expire = 86400): string
    {
        $key = $this->getSecret();
        $payload = [
            'admin_id' => $adminId,
            'username' => $username,
            'role_id'  => $roleId,
            'iat'      => time(),
            'exp'      => time() + $expire,
        ];
        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * 为前台用户生成 JWT Token
     *
     * @param int    $userId   用户 ID
     * @param string $username 用户名
     * @param string $nickname 昵称
     * @param int    $expire   有效期（秒），默认读取 JWT_EXPIRE 环境变量
     * @return string JWT Token 字符串
     * @throws \RuntimeException JWT_SECRET 未配置或长度不足时抛出
     */
    public function generateUserToken(int $userId, string $username, string $nickname, int $expire = 0): string
    {
        $key = $this->getSecret();
        if ($expire <= 0) {
            $expire = (int) env('JWT_EXPIRE', 7200);
        }
        $payload = [
            'user_id'  => $userId,
            'username' => $username,
            'nickname' => $nickname,
            'exp'      => time() + $expire,
        ];
        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * 验证并解码 JWT Token
     *
     * @param string $token JWT Token 字符串（不含 Bearer 前缀）
     * @return object 解码后的 payload 对象
     * @throws \RuntimeException Token 无效、过期或 JWT_SECRET 配置异常时抛出
     */
    public function verifyToken(string $token): object
    {
        $key = $this->getSecret();
        return JWT::decode($token, new Key($key, 'HS256'));
    }

    /**
     * 从请求头中提取并解码 JWT Token
     *
     * 自动去除 "Bearer " 前缀，解码后返回 payload。
     * 适用于控制器中需要快速获取当前登录用户信息的场景。
     *
     * @return object 解码后的 payload 对象
     * @throws \RuntimeException 未登录、Token 无效或过期时抛出
     */
    public function decodeFromRequest(): object
    {
        $authHeader = request()->header('Authorization', '');
        if (empty($authHeader)) {
            throw new \RuntimeException('未登录');
        }
        $token = str_starts_with($authHeader, 'Bearer ')
            ? substr($authHeader, 7)
            : $authHeader;
        $decoded = $this->verifyToken($token);

        // 安全(2026-12-17): 前台 token 仅验签不够——禁用/删除的用户仍可凭旧 token 访问。
        // 每次解码追加用户状态校验（status=1 正常），确保禁用立即生效。
        if (isset($decoded->user_id)) {
            $user = \app\model\User::find($decoded->user_id);
            if (!$user || (int)$user->status !== 1) {
                throw new \RuntimeException('账号已被禁用或不存在');
            }
        }
        return $decoded;
    }

    /**
     * 获取 JWT 密钥并校验最小长度
     *
     * @return string 密钥字符串
     * @throws \RuntimeException 密钥未设置或长度不足 32 位时抛出
     */
    private function getSecret(): string
    {
        $key = env('JWT_SECRET');
        if (empty($key) || strlen($key) < 32) {
            throw new \RuntimeException('系统安全配置错误：JWT_SECRET 未设置或长度不足');
        }
        return $key;
    }
}
