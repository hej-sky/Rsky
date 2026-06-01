<?php
declare (strict_types = 1);

namespace app\middleware;

use app\service\AuthService;
use think\Request;

/**
 * 管理员认证中间件
 * 
 * 业务逻辑已委托给 AuthService
 */
class Auth
{
    protected AuthService $authService;

    public function __construct() { $this->authService = new AuthService(); }

    public function handle(Request $request, \Closure $next)
    {
        $token = $request->header('Authorization');
        if (!$token) return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);

        $token = str_replace('Bearer ', '', $token);

        try {
            $decoded = $this->authService->verifyToken($token);
            $admin = $this->authService->verifyAdminStatus($decoded->admin_id);
            if (!$admin) return json(['code' => 401, 'message' => '账号已被禁用或删除', 'data' => null], 401);
            $request->admin_id = $decoded->admin_id;
            $request->admin = (array)$decoded;
        } catch (\Firebase\JWT\ExpiredException $e) {
            return json(['code' => 401, 'message' => '登录已过期，请重新登录', 'data' => null], 401);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return json(['code' => 401, 'message' => '登录验证失败', 'data' => null], 401);
        } catch (\RuntimeException $e) {
            return json(['code' => 401, 'message' => $e->getMessage(), 'data' => null], 401);
        } catch (\Exception $e) {
            return json(['code' => 401, 'message' => '登录已过期', 'data' => null], 401);
        }

        return $next($request);
    }
}
