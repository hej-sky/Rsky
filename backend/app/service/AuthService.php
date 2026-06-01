<?php
declare (strict_types = 1);

namespace app\service;

use app\model\Admin;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;

/**
 * 认证服务
 * 
 * 负责管理员认证相关的所有业务逻辑
 */
class AuthService
{
    const TOKEN_BLACKLIST_PREFIX = 'token_blacklist:';

    /**
     * 生成 JWT Token
     */
    public function generateToken(Admin $admin, int $expire = 86400): string
    {
        $key = env('JWT_SECRET');
        if (empty($key) || strlen($key) < 32) throw new \RuntimeException('系统安全配置错误：JWT_SECRET 未设置或长度不足');
        $payload = ['admin_id' => $admin->id, 'username' => $admin->username, 'role_id' => $admin->role_id ?? null, 'iat' => time(), 'exp' => time() + $expire];
        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * 验证 JWT Token
     */
    public function verifyToken(string $token): object
    {
        if (Cache::get(self::TOKEN_BLACKLIST_PREFIX . md5($token))) throw new \RuntimeException('登录已过期，请重新登录');
        $key = env('JWT_SECRET');
        if (empty($key) || strlen($key) < 32) throw new \RuntimeException('系统安全配置错误');
        return JWT::decode($token, new Key($key, 'HS256'));
    }

    /**
     * 将 Token 加入黑名单
     */
    public function blacklistToken(string $token, int $ttl = 86400): void
    {
        Cache::set(self::TOKEN_BLACKLIST_PREFIX . md5($token), true, $ttl);
    }

    /**
     * 验证管理员账户状态
     */
    public function verifyAdminStatus(int $adminId): ?Admin
    {
        $admin = Admin::find($adminId);
        return ($admin && $admin->status == 1) ? $admin : null;
    }
}
