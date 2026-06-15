<?php
declare (strict_types = 1);

namespace app\service;

use app\model\Admin;
use think\facade\Cache;

/**
 * 认证服务
 * 
 * 负责管理员认证相关的所有业务逻辑
 * JWT 令牌生成/验证已委托给 JwtService
 */
class AuthService
{
    const TOKEN_BLACKLIST_PREFIX = 'token_blacklist:';

    /**
     * JWT 服务实例
     */
    private JwtService $jwtService;

    public function __construct()
    {
        $this->jwtService = new JwtService();
    }

    /**
     * 生成管理员 JWT Token
     *
     * @param Admin $admin  管理员模型实例
     * @param int   $expire 有效期（秒），默认 86400（24 小时）
     * @return string JWT Token 字符串
     */
    public function generateToken(Admin $admin, int $expire = 86400): string
    {
        return $this->jwtService->generateAdminToken(
            $admin->id,
            $admin->username,
            $admin->role_id ?? null,
            $expire
        );
    }

    /**
     * 验证 JWT Token（含黑名单检查）
     *
     * @param string $token JWT Token 字符串
     * @return object 解码后的 payload 对象
     * @throws \RuntimeException Token 已被吊销、无效或过期时抛出
     */
    public function verifyToken(string $token): object
    {
        // 检查 Token 是否已被加入黑名单（如用户主动登出）
        if (Cache::get(self::TOKEN_BLACKLIST_PREFIX . md5($token))) {
            throw new \RuntimeException('登录已过期，请重新登录');
        }
        return $this->jwtService->verifyToken($token);
    }

    /**
     * 将 Token 加入黑名单
     *
     * @param string $token JWT Token 字符串
     * @param int    $ttl   黑名单保留时间（秒），默认 86400（24 小时）
     */
    public function blacklistToken(string $token, int $ttl = 86400): void
    {
        Cache::set(self::TOKEN_BLACKLIST_PREFIX . md5($token), true, $ttl);
    }

    /**
     * 验证管理员账户状态
     *
     * @param int $adminId 管理员 ID
     * @return Admin|null 管理员存在且状态正常时返回模型实例，否则返回 null
     */
    public function verifyAdminStatus(int $adminId): ?Admin
    {
        $admin = Admin::find($adminId);
        return ($admin && $admin->status == 1) ? $admin : null;
    }
}
