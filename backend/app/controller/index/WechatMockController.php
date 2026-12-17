<?php

namespace app\controller\index;

use app\model\User;
use Firebase\JWT\JWT;
/**
 * Mock 微信授权控制器
 * 
 * 用于本地模拟微信授权回调测试，无需真实的微信公众号配置
 * 
 * 环境要求:
 * - 仅在开发/测试环境启用（MOCK_ENABLED=true, MOCK_WECHAT=true）
 * - 生产环境必须关闭，否则会有安全风险
 * 
 * 使用方法：
 * 1. 浏览器访问: http://localhost:8000/api/v1/wechat/mock-login
 * 2. 或直接 POST: curl -X POST http://localhost:8000/api/v1/wechat/mock-login -d '{"openid":"test_openid_001","nickname":"测试用户"}'
 * 
 * @package app\controller\index
 */
class WechatMockController extends BaseController
{
    /**
     * 检查 Mock 功能是否启用
     * 
     * 仅允许在开发/测试环境使用，生产环境必须关闭
     * 
     * @throws \Exception 当 Mock 功能未启用时抛出异常
     */
    protected function checkMockEnabled(): void
    {
        // 安全(2026-12-17): 生产环境硬关闭，防止误配 APP_DEBUG/MOCK_ENABLED 后任意签发 JWT
        if (env('APP_ENV', 'production') === 'production') {
            throw new \Exception('生产环境禁止使用 Mock 登录');
        }
        if (!env('MOCK_ENABLED', false) || !env('MOCK_WECHAT', false)) {
            throw new \Exception('Mock 功能未启用，请在 .env 文件中设置 MOCK_ENABLED=true 和 MOCK_WECHAT=true');
        }
    }

    /**
     * Mock 微信登录
     * 
     * 模拟微信授权回调流程，直接返回 JWT Token 和用户信息
     * 
     * 参数说明:
     * - openid: 微信用户唯一标识（默认自动生成）
     * - unionid: 微信开放平台统一标识（可选）
     * - nickname: 用户昵称（默认自动生成）
     * - avatar: 用户头像URL（可选）
     * 
     * @return \think\Response
     */
    public function mockLogin()
    {
        $this->checkMockEnabled();
        
        // 获取 mock 参数（支持 GET 和 POST）
        $openid = request()->param('openid', 'mock_openid_' . date('YmdHis'));
        $unionid = request()->param('unionid', '');
        $nickname = request()->param('nickname', '微信用户' . substr($openid, -4));
        $avatar = request()->param('avatar', '');
        $sex = request()->param('sex', 0);
        
        // 查找或创建用户
        $user = User::where('openid', $openid)->find();
        
        if (!$user) {
            // 创建新用户
            $user = User::create([
                'username' => 'wechat_' . substr($openid, 0, 8),
                'password' => '',
                'nickname' => $nickname,
                'avatar' => $avatar,
                'openid' => $openid,
                'unionid' => $unionid,
                'status' => 1
            ]);
            
            $isNewUser = true;
        } else {
            // 更新用户信息
            $user->nickname = $nickname;
            $user->avatar = $avatar ?: $user->avatar;
            if ($unionid && empty($user->unionid)) {
                $user->unionid = $unionid;
            }
            $user->save();
            
            $isNewUser = false;
        }
        
        // 生成 JWT Token
        $jwtSecret = env('JWT_SECRET');
        $jwtExpire = (int) env('JWT_EXPIRE', 7200);
        $payload = [
            'user_id' => $user->id,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'exp' => time() + $jwtExpire
        ];
        $token = JWT::encode($payload, $jwtSecret, 'HS256');
        
        return $this->success([
            'token' => $token,
            'user' => $user,
            'is_new_user' => $isNewUser,
            'mock_info' => [
                'openid' => $openid,
                'unionid' => $unionid,
                'nickname' => $nickname,
            ]
        ], $isNewUser ? '新用户注册成功' : '登录成功');
    }

    /**
     * Mock 微信授权回调（模拟完整流程）
     * 
     * 模拟微信 OAuth2.0 回调，包含 access_token 和 user_info
     * 与 WechatController::callback() 方法逻辑完全一致
     * 
     * 参数说明:
     * - openid: 微信用户唯一标识（默认自动生成）
     * - unionid: 微信开放平台统一标识（可选）
     * - nickname: 用户昵称（默认"Mock用户"）
     * - sex: 性别 0=未知 1=男 2=女（默认0）
     * - avatar: 用户头像URL（可选）
     * 
     * @return \think\Response
     */
    public function mockCallback()
    {
        $this->checkMockEnabled();
        
        // 模拟微信回调参数
        $mockAccessToken = [
            'access_token' => 'mock_access_token_' . time(),
            'expires_in' => 7200,
            'refresh_token' => 'mock_refresh_token_' . time(),
            'openid' => request()->param('openid', 'mock_openid_' . date('Ymd')),
            'scope' => 'snsapi_userinfo',
            'unionid' => request()->param('unionid', ''),
        ];
        
        // 模拟用户信息
        $mockUserInfo = [
            'openid' => $mockAccessToken['openid'],
            'nickname' => request()->param('nickname', 'Mock用户'),
            'sex' => request()->param('sex', 0),
            'language' => 'zh_CN',
            'city' => '北京',
            'province' => '北京',
            'country' => '中国',
            'headimgurl' => request()->param('avatar', ''),
            'unionid' => $mockAccessToken['unionid'],
        ];
        
        // 生成 JWT Token（与 WechatController::callback 相同逻辑）
        $openid = $mockAccessToken['openid'];
        $unionid = $mockAccessToken['unionid'] ?? '';
        
        $user = User::where('openid', $openid)->find();
        if (!$user) {
            $user = User::create([
                'username' => 'wechat_' . substr($openid, 0, 8),
                'password' => '',
                'nickname' => $mockUserInfo['nickname'] ?? '微信用户',
                'avatar' => $mockUserInfo['headimgurl'] ?? '',
                'openid' => $openid,
                'unionid' => $unionid,
                'status' => 1
            ]);
        }
        
        $jwtSecret = env('JWT_SECRET');
        $jwtExpire = (int) env('JWT_EXPIRE', 7200);
        $payload = [
            'user_id' => $user->id,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'exp' => time() + $jwtExpire
        ];
        $token = JWT::encode($payload, $jwtSecret, 'HS256');
        
        return $this->success([
            'token' => $token,
            'user' => $user,
            'mock_access_token' => $mockAccessToken,
            'mock_user_info' => $mockUserInfo,
        ], 'Mock 登录成功');
    }
}
