<?php

namespace app\modules\miniapp\controller;

use app\modules\miniapp\model\MiniappUser;
use app\modules\miniapp\model\MiniappPage;
use app\modules\miniapp\service\MiniappApi;
use app\controller\admin\BaseController;
use app\controller\index\BaseController as IndexBaseController;
use app\library\ModuleConfigTrait;
use think\facade\Log;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * 小程序用户控制器
 *
 * 提供两套接口：
 * 1. 后台管理（api/admin/v1/miniappuser/*）：用户列表、详情、状态管理
 * 2. 前台公开（api/v1/miniappuser/*）：小程序登录、资料更新
 *
 * 登录流程：
 * 1. 小程序端调用 uni.login() 获取 code
 * 2. 将 code 发送到 /api/v1/miniappuser/login
 * 3. 后端调用微信 jscode2session 接口换取 openid/session_key
 * 4. UPSERT 到 miniapp_user 表，生成 JWT token 返回
 */
class MiniappUserController extends BaseController
{
    use ModuleConfigTrait;

    protected string $modelName = MiniappUser::class;
    protected string $notFoundMessage = '用户不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'miniapp';
        $this->defaultConfig = [
            'config' => [
                'miniapp_appid'     => '',
                'miniapp_appsecret' => '',
            ]
        ];
    }

    // ======================== 后台管理接口 ========================

    /**
     * 获取用户列表（后台管理）
     *
     * 支持按关键词（昵称/openid）和状态筛选
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'nickname|openid'],
            ['field' => 'status']
        ], [['id', 'desc']]);

        // 安全处理：列表中不返回 session_key
        if (isset($data['list'])) {
            foreach ($data['list'] as &$item) {
                unset($item['session_key']);
            }
        }

        return $this->success($data);
    }

    /**
     * 获取用户详情（后台管理）
     */
    public function detail($id)
    {
        $user = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $userArr = $user->toArray();
        // 安全处理：详情中不返回 session_key
        unset($userArr['session_key']);
        return $this->success($userArr);
    }

    /**
     * 更新用户状态（启用/禁用）
     */
    public function updateStatus($id)
    {
        $user = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $status = request()->post('status', 0);
        $user->save(['status' => (int)$status]);
        return $this->success(null, '状态更新成功');
    }

    /**
     * 删除用户
     */
    public function delete($id)
    {
        $user = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $user->delete();
        return $this->success(null, '删除成功');
    }

    // ======================== 前台公开接口 ========================

    /**
     * 小程序登录（前台公开）
     *
     * 流程：code → jscode2session → UPSERT 用户 → 生成 JWT token
     *
     * @return \think\response\Json 包含 token 和用户信息
     */
    public function login()
    {
        $code = request()->post('code', '');
        if (empty($code)) {
            return $this->error('登录凭证不能为空');
        }

        // 读取模块配置中的 AppID/AppSecret
        $config = $this->getConfigData();
        $appid = $config['miniapp_appid'] ?? '';
        $appsecret = $config['miniapp_appsecret'] ?? '';

        if (empty($appid) || empty($appsecret)) {
            return $this->error('小程序未配置 AppID 或 AppSecret');
        }

        // 调用微信 jscode2session 接口
        $api = new MiniappApi($appid, $appsecret);
        $result = $api->jscode2session($code);

        if (!$result) {
            return $this->error('微信登录失败，请重试');
        }

        $openid = $result['openid'];
        $sessionKey = $result['session_key'];
        $unionid = $result['unionid'] ?? null;

        // UPSERT 用户：存在则更新，不存在则创建
        $user = MiniappUser::where('openid', $openid)->find();
        $now = date('Y-m-d H:i:s');

        if ($user) {
            // 已有用户：更新 session_key 和访问信息
            $user->session_key = $sessionKey;
            $user->last_visit_time = $now;
            $user->visit_count = ($user->visit_count ?? 0) + 1;
            if ($unionid) {
                $user->unionid = $unionid;
            }
            $user->save();
        } else {
            // 新用户：创建记录
            $user = MiniappUser::create([
                'openid'          => $openid,
                'unionid'         => $unionid,
                'session_key'     => $sessionKey,
                'first_visit_time' => $now,
                'last_visit_time'  => $now,
                'visit_count'     => 1,
                'status'          => 1,
            ]);
        }

        // 生成 JWT token（30天有效期）
        // 安全：JWT_SECRET 缺失/过短时拒绝签发（与 IndexController::login 保持一致）
        $jwtSecret = env('JWT_SECRET', '');
        if ($jwtSecret === '' || strlen($jwtSecret) < 16) {
            Log::error('JWT_SECRET 未配置或长度不足，拒绝签发小程序 token');
            return $this->error('服务安全配置未完成，请联系管理员');
        }

        $token = $this->generateToken($user->id, $openid);

        $userArr = $user->toArray();
        // 安全处理：绝不返回 session_key 给前端
        unset($userArr['session_key']);

        return $this->success([
            'token' => $token,
            'user'  => $userArr,
        ], '登录成功');
    }

    /**
     * 更新用户资料（前台公开）
     *
     * 小程序端获取用户信息后调用此接口更新昵称/头像等
     * 需要携带 JWT token 进行身份验证
     */
    public function update()
    {
        // 从 JWT token 中解析用户 ID
        $userId = $this->getUserIdFromToken();
        if (!$userId) {
            return $this->error('未登录或登录已过期');
        }

        $user = MiniappUser::find($userId);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 白名单过滤，仅允许更新以下字段
        $data = request()->only(['nickname', 'avatar_url', 'gender', 'country', 'province', 'city', 'language']);
        if (empty($data)) {
            return $this->error('没有需要更新的数据');
        }

        $user->save($data);

        $userArr = $user->toArray();
        unset($userArr['session_key']);

        return $this->success($userArr, '更新成功');
    }

    // ======================== 辅助方法 ========================

    /**
     * 生成 JWT token
     *
     * @param int    $userId 用户 ID
     * @param string $openid 微信 openid
     * @return string JWT token 字符串
     */
    protected function generateToken(int $userId, string $openid): string
    {
        // 安全：移除弱默认密钥回退（rsky-cms-default-secret 可预测，能伪造任意用户 token）
        $jwtSecret = env('JWT_SECRET', '');
        if ($jwtSecret === '' || strlen($jwtSecret) < 16) {
            throw new \RuntimeException('JWT_SECRET 未配置或长度不足（至少16位）');
        }
        $payload = [
            'user_id' => $userId,
            'openid'  => $openid,
            'type'    => 'miniapp',
            'iat'     => time(),
            'exp'     => time() + 86400 * 30, // 30天有效期
        ];
        return JWT::encode($payload, $jwtSecret, 'HS256');
    }

    /**
     * 从 JWT token 中解析用户 ID
     *
     * @return int 用户 ID，无效 token 返回 0
     */
    protected function getUserIdFromToken(): int
    {
        $token = request()->header('Authorization', '');
        $token = str_replace('Bearer ', '', $token);
        if (empty($token)) return 0;

        try {
            $jwtSecret = env('JWT_SECRET', '');
            // 安全：与签发端保持一致，密钥缺失/过短时视为无效 token（不再使用弱默认密钥）
            if ($jwtSecret === '' || strlen($jwtSecret) < 16) {
                return 0;
            }
            $decoded = JWT::decode($token, new Key($jwtSecret, 'HS256'));
            return (int)($decoded->user_id ?? 0);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * 获取模块配置数据（内部使用，不经过接口响应）
     *
     * @return array 配置数组
     */
    protected function getConfigData(): array
    {
        $moduleJsonPath = root_path() . 'modules/' . $this->moduleCode . '/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $moduleData['config'] ?? [];
        }
        return $this->defaultConfig['config'] ?? [];
    }
}
