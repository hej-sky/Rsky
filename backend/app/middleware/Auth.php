<?php

namespace app\middleware;

use app\model\Admin;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;
use think\Request;

class Auth
{
    public function handle(Request $request, \Closure $next)
    {
        $token = $request->header('Authorization');
        if (!$token) {
            return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            // 检查 token 是否在黑名单中（已登出的 token）
            if (Cache::get('token_blacklist:' . md5($token))) {
                return json(['code' => 401, 'message' => '登录已过期，请重新登录', 'data' => null], 401);
            }

            $key = env('JWT_SECRET');
            if (empty($key) || strlen($key) < 32) {
                return json(['code' => 401, 'message' => '系统安全配置错误', 'data' => null], 401);
            }

            $decoded = JWT::decode($token, new Key($key, 'HS256'));

            // 验证管理员账户状态（防止被禁用/删除的账户继续使用 token）
            $admin = Admin::find($decoded->admin_id);
            if (!$admin || $admin->status != 1) {
                return json(['code' => 401, 'message' => '账号已被禁用或删除', 'data' => null], 401);
            }

            $request->admin_id = $decoded->admin_id;
            $request->admin = (array)$decoded;
        } catch (\Firebase\JWT\ExpiredException $e) {
            return json(['code' => 401, 'message' => '登录已过期，请重新登录', 'data' => null], 401);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return json(['code' => 401, 'message' => '登录验证失败', 'data' => null], 401);
        } catch (\Exception $e) {
            return json(['code' => 401, 'message' => '登录已过期', 'data' => null], 401);
        }

        return $next($request);
    }
}