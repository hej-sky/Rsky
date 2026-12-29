<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\constants\SystemConstants;
use app\model\Admin;
use app\service\AuthService;
use app\service\JwtService;
use think\App;
use think\facade\Cache;

/**
 * 后台认证控制器
 *
 * 负责后台管理员的登录、登出、获取当前登录信息等认证相关操作。
 * JWT 令牌的生成与验证统一委托给 JwtService / AuthService，
 * 控制器只负责 HTTP 入参校验、业务流程编排和响应格式化。
 *
 * 安全特性：
 * - 登录暴力破解防护（基于缓存计数 + 锁定）
 * - 密码使用 password_hash / password_verify 单向哈希
 * - 登出时将 Token 加入黑名单，防止 Token 被复用
 * - JWT_SECRET 长度校验（>= 32 字符）由 JwtService 统一处理
 */
class Auth extends BaseController
{
    /**
     * JwtService 实例（统一 JWT 编解码）
     */
    private JwtService $jwtService;

    /**
     * AuthService 实例（统一认证业务逻辑，含 Token 黑名单）
     */
    private AuthService $authService;

    /**
     * 构造方法：初始化 JWT 与认证服务
     */
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->jwtService = new JwtService();
        $this->authService = new AuthService();
    }

    /**
     * 生成登录失败次数的缓存键
     *
     * @param string $username 用户名
     * @return string 缓存键名
     */
    protected function getLoginCacheKey(string $username): string
    {
        return 'login_attempts:' . md5($username);
    }

    /**
     * 检查登录尝试次数是否已超限
     *
     * @param string $username 用户名
     * @return array{allowed:bool, message?:string, remaining?:int}
     */
    protected function checkLoginAttempts(string $username): array
    {
        $maxAttempts = (int) env('LOGIN_MAX_ATTEMPTS', SystemConstants::LOGIN_MAX_ATTEMPTS);
        $lockoutTime = (int) env('LOGIN_LOCKOUT_TIME', SystemConstants::LOGIN_LOCKOUT_TIME);
        $cacheKey = $this->getLoginCacheKey($username);

        $attempts = Cache::get($cacheKey, ['count' => 0, 'locked_until' => 0]);

        if ($attempts['locked_until'] > time()) {
            $remainingTime = $attempts['locked_until'] - time();
            return [
                'allowed' => false,
                'message' => "登录失败次数过多，请 {$remainingTime} 秒后重试",
                'remaining' => $remainingTime
            ];
        }

        if ($attempts['count'] >= $maxAttempts) {
            $attempts = ['count' => 0, 'locked_until' => 0];
            Cache::set($cacheKey, $attempts, $lockoutTime);
        }

        return ['allowed' => true];
    }

    /**
     * 记录一次登录失败尝试
     *
     * @param string $username 用户名
     * @return void
     */
    protected function recordFailedAttempt(string $username): void
    {
        $maxAttempts = (int) env('LOGIN_MAX_ATTEMPTS', SystemConstants::LOGIN_MAX_ATTEMPTS);
        $lockoutTime = (int) env('LOGIN_LOCKOUT_TIME', SystemConstants::LOGIN_LOCKOUT_TIME);
        $cacheKey = $this->getLoginCacheKey($username);

        $attempts = Cache::get($cacheKey, ['count' => 0, 'locked_until' => 0]);
        $attempts['count']++;

        if ($attempts['count'] >= $maxAttempts) {
            $attempts['locked_until'] = time() + $lockoutTime;
        }

        Cache::set($cacheKey, $attempts, $lockoutTime);
    }

    /**
     * 清除登录失败记录
     *
     * @param string $username 用户名
     * @return void
     */
    protected function clearLoginAttempts(string $username): void
    {
        $cacheKey = $this->getLoginCacheKey($username);
        Cache::delete($cacheKey);
    }

    /**
     * 管理员登录
     *
     * 流程：
     * 1. 校验账号、密码、验证码非空
     * 2. 校验验证码正确
     * 3. 检查登录失败次数（暴力破解防护）
     * 4. 查询管理员（支持用户名/邮箱/手机号登录）
     * 5. 校验账号状态和密码
     * 6. 生成 JWT Token 并返回
     *
     * @return \think\Response 登录结果
     */
    public function login()
    {
        $account = request()->post('username');
        $password = request()->post('password');
        $captcha = request()->post('captcha');

        if (!$account || !$password) {
            return $this->error('账号和密码不能为空');
        }

        if (!$captcha) {
            return $this->error('验证码不能为空');
        }

        // 兼容图形验证码（/admin/ 等）与 Vben Admin 的滑块验证凭证
        if (
            !\app\controller\index\CaptchaController::verify($captcha)
            && !CaptchaController::verifySlider($captcha)
        ) {
            return $this->error('验证码错误');
        }

        $checkResult = $this->checkLoginAttempts($account);
        if (!$checkResult['allowed']) {
            return $this->error($checkResult['message']);
        }

        // 支持用户名、邮箱、手机号三种方式登录
        $admin = Admin::where('username', $account)->find();
        if (!$admin) {
            $admin = Admin::where('email', $account)->find();
        }
        if (!$admin) {
            $admin = Admin::where('mobile', $account)->find();
        }

        if (!$admin) {
            $this->recordFailedAttempt($account);
            return $this->error('账号或密码错误');
        }

        if ($admin->status != 1) {
            return $this->error('账号已禁用');
        }

        if (!password_verify($password, $admin->password)) {
            $this->recordFailedAttempt($account);
            $attempts = Cache::get($this->getLoginCacheKey($account), ['count' => 0]);
            $remaining = (int) env('LOGIN_MAX_ATTEMPTS', SystemConstants::LOGIN_MAX_ATTEMPTS) - $attempts['count'];
            return $this->error("账号或密码错误，剩余尝试次数: {$remaining}");
        }

        $this->clearLoginAttempts($account);

        // 使用 JwtService 统一生成 Token（内部会校验 JWT_SECRET 长度）
        try {
            $token = $this->jwtService->generateAdminToken(
                $admin->id,
                $admin->username,
                $admin->role_id ?? null,
                (int) env('JWT_EXPIRE', SystemConstants::JWT_DEFAULT_EXPIRE)
            );
        } catch (\RuntimeException $e) {
            // JWT_SECRET 未配置或长度不足
            return $this->error('系统安全配置错误，请联系管理员');
        }

        $admin->hidden(['password']);

        return $this->success(['token' => $token, 'user' => $admin], '登录成功');
    }

    /**
     * 管理员登出
     *
     * 将当前 Token 加入黑名单，防止 Token 被复用。
     * 即使 Token 加入黑名单失败也不影响登出（用户侧已清除）。
     *
     * @return \think\Response 登出结果
     */
    public function logout()
    {
        $token = request()->header('Authorization');
        if ($token) {
            $token = str_starts_with($token, 'Bearer ') ? substr($token, 7) : $token;
            try {
                $decoded = $this->jwtService->verifyToken($token);
                $ttl = (isset($decoded->exp) ? $decoded->exp : time() + SystemConstants::JWT_DEFAULT_EXPIRE) - time();
                if ($ttl > 0) {
                    $this->authService->blacklistToken($token, $ttl);
                }
            } catch (\Exception $e) {
                // Token 已过期或无效，无需加入黑名单，登出仍然成功
            }
        }
        return $this->success(null, '退出成功');
    }

    /**
     * 获取当前登录管理员信息（含权限编码列表）
     *
     * 流程：
     * 1. 从请求上下文获取管理员 ID（Auth 中间件注入）
     * 2. 查询管理员及其角色关联
     * 3. 根据角色权限生成权限编码列表
     * 4. 返回管理员信息和权限编码
     *
     * @return \think\Response 管理员信息
     */
    public function info()
    {
        $adminId = $this->getAdminId();
        if (!$adminId) {
            return $this->error('未登录', 401);
        }
        $admin = Admin::with('role')->find($adminId);
        if (!$admin) {
            return $this->error('管理员不存在', 404);
        }
        $admin->hidden(['password']);

        // 获取用户权限编码列表
        $permissions = [];
        if ($admin->role) {
            if ($admin->role->permission_ids === '*') {
                // 超级管理员拥有所有权限
                $permissions = ['*'];
            } elseif (!empty($admin->role->permission_ids)) {
                // 获取角色拥有的权限ID列表
                $permissionIds = array_filter(array_map('intval', explode(',', $admin->role->permission_ids)));
                if (!empty($permissionIds)) {
                    // 使用 PermissionService 获取操作权限编码
                    $permissionService = new \app\service\PermissionService();
                    $permissions = $permissionService->getOperationPermissions($permissionIds);

                    // 同时获取菜单权限编码
                    $menuPermissions = \app\model\Permission::where('status', 1)
                        ->where('type', 'menu')
                        ->whereIn('id', $permissionIds)
                        ->column('code');

                    // 合并菜单权限和操作权限
                    $permissions = array_unique(array_merge($permissions, $menuPermissions));
                    $permissions = array_values($permissions);
                }
            }
        }

        $data = $admin->toArray();
        $data['permissions'] = $permissions;

        return $this->success($data);
    }
}
