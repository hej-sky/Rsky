<?php

namespace app\controller\admin;

use app\model\Config as ConfigModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;
use think\facade\Request;

class Auth extends BaseController
{
    protected function getLoginCacheKey(string $username): string
    {
        return 'login_attempts:' . md5($username);
    }

    protected function checkLoginAttempts(string $username): array
    {
        $maxAttempts = (int) env('LOGIN_MAX_ATTEMPTS', 5);
        $lockoutTime = (int) env('LOGIN_LOCKOUT_TIME', 900);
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

    protected function recordFailedAttempt(string $username): void
    {
        $maxAttempts = (int) env('LOGIN_MAX_ATTEMPTS', 5);
        $lockoutTime = (int) env('LOGIN_LOCKOUT_TIME', 900);
        $cacheKey = $this->getLoginCacheKey($username);

        $attempts = Cache::get($cacheKey, ['count' => 0, 'locked_until' => 0]);
        $attempts['count']++;

        if ($attempts['count'] >= $maxAttempts) {
            $attempts['locked_until'] = time() + $lockoutTime;
        }

        Cache::set($cacheKey, $attempts, $lockoutTime);
    }

    protected function clearLoginAttempts(string $username): void
    {
        $cacheKey = $this->getLoginCacheKey($username);
        Cache::delete($cacheKey);
    }

    public function login()
    {
        $account = Request::post('username');
        $password = Request::post('password');
        $captcha = Request::post('captcha');

        if (!$account || !$password) {
            return $this->error('账号和密码不能为空');
        }

        if (!$captcha) {
            return $this->error('验证码不能为空');
        }

        if (!\app\controller\index\CaptchaController::verify($captcha)) {
            return $this->error('验证码错误');
        }

        $checkResult = $this->checkLoginAttempts($account);
        if (!$checkResult['allowed']) {
            return $this->error($checkResult['message']);
        }

        $admin = \app\model\Admin::where('username', $account)->find();
        if (!$admin) {
            $admin = \app\model\Admin::where('email', $account)->find();
        }
        if (!$admin) {
            $admin = \app\model\Admin::where('mobile', $account)->find();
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
            $remaining = (int) env('LOGIN_MAX_ATTEMPTS', 5) - $attempts['count'];
            return $this->error("账号或密码错误，剩余尝试次数: {$remaining}");
        }

        $this->clearLoginAttempts($account);

        $jwtSecret = env('JWT_SECRET');
        if (empty($jwtSecret)) {
            return $this->error('系统安全配置错误，请联系管理员');
        }

        $jwtExpire = (int) env('JWT_EXPIRE', 7200);
        $payload = [
            'admin_id' => $admin->id,
            'username' => $admin->username,
            'nickname' => $admin->nickname,
            'exp' => time() + $jwtExpire
        ];
        $token = JWT::encode($payload, $jwtSecret, 'HS256');

        $admin->hidden(['password']);

        return $this->success(['token' => $token, 'user' => $admin], '登录成功');
    }

    public function logout()
    {
        $token = Request::header('Authorization');
        if ($token) {
            $token = str_replace('Bearer ', '', $token);
            try {
                $jwtSecret = env('JWT_SECRET');
                $decoded = JWT::decode($token, new Key($jwtSecret, 'HS256'));
                $ttl = (isset($decoded->exp) ? $decoded->exp : time() + 7200) - time();
                if ($ttl > 0) {
                    Cache::set('token_blacklist:' . md5($token), true, $ttl);
                }
            } catch (\Exception $e) {
            }
        }
        return $this->success(null, '退出成功');
    }

    public function info()
    {
        $adminId = $this->getAdminId();
        $admin = \app\model\Admin::with('role')->find($adminId);
        $admin->hidden(['password']);
        return $this->success($admin);
    }
}
