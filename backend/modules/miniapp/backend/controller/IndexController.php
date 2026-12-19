<?php

namespace app\modules\miniapp\controller;

use app\modules\miniapp\model\MiniappPage;
use app\modules\miniapp\model\MiniappUser;
use app\modules\miniapp\service\MiniappApi;
use app\model\Module;
use app\controller\index\BaseController;
use app\library\ModuleConfigTrait;
use think\facade\Log;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * 小程序前台公开接口控制器
 *
 * 提供小程序端调用的公开 API，无需后台鉴权：
 * - 页面列表/详情：拉取小程序页面配置
 * - 公开配置：获取小程序名称等非敏感信息
 * - 用户登录：wx.login → jscode2session → JWT token
 * - 用户资料更新
 * - 分享元数据
 * - webview URL 动态解析
 *
 * 所有方法在执行前会检查 miniapp 模块是否已安装
 */
class IndexController extends BaseController
{
    use ModuleConfigTrait;

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'miniapp';
        $this->defaultConfig = [
            'config' => [
                'miniapp_appid'     => '',
                'miniapp_appsecret' => '',
                'miniapp_name'      => '',
                'use_wujie'         => false,
                'frontend_domain'   => '',
            ]
        ];
    }

    /**
     * 检查模块是否安装
     */
    protected function checkModuleInstalled(): bool
    {
        $module = Module::where('code', 'miniapp')->find();
        if (!$module || !$module->is_installed) {
            throw new \think\exception\HttpException(403, '小程序模块已卸载，此功能暂时不可用');
        }
        return true;
    }

    /**
     * 获取公开配置（非敏感信息）
     *
     * 仅返回小程序名称和版本号，不返回 AppID/AppSecret
     */
    public function publicConfig()
    {
        $this->checkModuleInstalled();
        $config = $this->getConfigData();
        return $this->success([
            'miniapp_name' => $config['miniapp_name'] ?? '微信小程序',
            'version'      => '1.0.0',
        ]);
    }

    /**
     * 获取所有启用的页面（小程序首页调用）
     *
     * 返回所有 status=1 的页面，按 sort 升序排列
     * 不返回 session_key 等敏感字段
     */
    public function pages()
    {
        $this->checkModuleInstalled();
        $pages = MiniappPage::where('status', 1)
            ->order('sort', 'asc')
            ->order('id', 'desc')
            ->select()
            ->toArray();

        // 安全处理：移除缓存 URL 中的敏感信息（仅返回必要字段）
        $result = array_map(function ($page) {
            return [
                'id'              => $page['id'],
                'title'           => $page['title'],
                'native_path'     => $page['native_path'],
                'icon'            => $page['icon'],
                'webview_type'    => $page['webview_type'],
                'webview_url_cached' => $page['webview_url_cached'],
                'require_login'   => $page['require_login'],
                'share_title'     => $page['share_title'],
                'share_image'     => $page['share_image'],
                'share_desc'      => $page['share_desc'],
            ];
        }, $pages);

        return $this->success($result);
    }

    /**
     * 获取单页面详情
     */
    public function page($id)
    {
        $this->checkModuleInstalled();
        $page = MiniappPage::where('status', 1)->find($id);
        if (!$page) {
            return $this->error('页面不存在或已禁用');
        }
        return $this->success($page);
    }

    /**
     * 小程序登录
     *
     * 流程：code → jscode2session → UPSERT 用户 → JWT token
     */
    public function login()
    {
        $this->checkModuleInstalled();

        $code = request()->post('code', '');
        if (empty($code)) {
            return $this->error('登录凭证不能为空');
        }

        $config = $this->getConfigData();
        $appid = $config['miniapp_appid'] ?? '';
        $appsecret = $config['miniapp_appsecret'] ?? '';

        if (empty($appid) || empty($appsecret)) {
            return $this->error('小程序未配置 AppID 或 AppSecret');
        }

        $api = new MiniappApi($appid, $appsecret);
        $result = $api->jscode2session($code);

        if (!$result) {
            return $this->error('微信登录失败，请重试');
        }

        $openid = $result['openid'];
        $sessionKey = $result['session_key'];
        $unionid = $result['unionid'] ?? null;

        // UPSERT 用户
        $user = MiniappUser::where('openid', $openid)->find();
        $now = date('Y-m-d H:i:s');

        if ($user) {
            $user->session_key = $sessionKey;
            $user->last_visit_time = $now;
            $user->visit_count = ($user->visit_count ?? 0) + 1;
            if ($unionid) $user->unionid = $unionid;
            $user->save();
        } else {
            $user = MiniappUser::create([
                'openid'           => $openid,
                'unionid'          => $unionid,
                'session_key'      => $sessionKey,
                'first_visit_time' => $now,
                'last_visit_time'  => $now,
                'visit_count'      => 1,
                'status'           => 1,
            ]);
        }

        // 安全加固(2026-12-19)：签发前校验 JWT_SECRET，避免弱默认密钥或配置缺失导致可伪造 token
        $jwtSecret = env('JWT_SECRET', '');
        if ($jwtSecret === '' || strlen($jwtSecret) < 16) {
            Log::error('JWT_SECRET 未配置或长度不足，拒绝签发小程序 token');
            return $this->error('服务安全配置未完成，请联系管理员');
        }

        // 生成 JWT token
        $token = $this->generateToken($user->id, $openid);

        $userArr = $user->toArray();
        unset($userArr['session_key']);

        return $this->success([
            'token' => $token,
            'user'  => $userArr,
        ], '登录成功');
    }

    /**
     * 更新用户资料
     */
    public function update()
    {
        $this->checkModuleInstalled();

        $userId = $this->getUserIdFromToken();
        if (!$userId) {
            return $this->error('未登录或登录已过期');
        }

        $user = MiniappUser::find($userId);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $data = request()->only(['nickname', 'avatar_url', 'gender', 'country', 'province', 'city', 'language']);
        if (empty($data)) {
            return $this->error('没有需要更新的数据');
        }

        $user->save($data);

        $userArr = $user->toArray();
        unset($userArr['session_key']);

        return $this->success($userArr, '更新成功');
    }

    /**
     * 获取分享元数据
     */
    public function shareConfig()
    {
        $this->checkModuleInstalled();

        $pageId = request()->param('page_id', 0);
        if ($pageId <= 0) {
            return $this->error('页面ID不能为空');
        }

        $page = MiniappPage::where('status', 1)->find($pageId);
        if (!$page) {
            return $this->error('页面不存在或已禁用');
        }

        return $this->success([
            'title'    => $page->share_title ?: $page->title,
            'imageUrl' => $page->share_image ?: $page->icon,
            'desc'     => $page->share_desc ?: '',
            'path'     => '/pages/webview/webview?id=' . $page->id,
        ]);
    }

    /**
     * 动态解析 webview URL
     */
    public function webviewResolve()
    {
        $this->checkModuleInstalled();

        $pageId = request()->param('page_id', 0);
        if ($pageId <= 0) {
            return $this->error('页面ID不能为空');
        }

        $page = MiniappPage::where('status', 1)->find($pageId);
        if (!$page) {
            return $this->error('页面不存在或已禁用');
        }

        if (empty($page->webview_type)) {
            return $this->error('该页面为原生页，无需 webview');
        }

        $config = $this->getConfigData();
        $useWujie = ($config['use_wujie'] ?? false)
            && in_array($page->webview_type, ['page', 'content']);

        return $this->success([
            'url'      => $page->webview_url_cached,
            'useWujie' => $useWujie,
            'pageId'   => $page->id,
            'title'    => $page->title,
        ]);
    }

    // ======================== 辅助方法 ========================

    protected function generateToken(int $userId, string $openid): string
    {
        // 安全加固(2026-12-19)：移除弱默认密钥回退。未配置 JWT_SECRET 时签发可预测的 token，
        // 攻击者可伪造任意用户身份。改为缺失时抛异常，由调用方明确失败。
        $jwtSecret = env('JWT_SECRET', '');
        if ($jwtSecret === '' || strlen($jwtSecret) < 16) {
            throw new \RuntimeException('JWT_SECRET 未配置或长度不足（至少16位）');
        }
        $payload = [
            'user_id' => $userId,
            'openid'  => $openid,
            'type'    => 'miniapp',
            'iat'     => time(),
            'exp'     => time() + 86400 * 30,
        ];
        return JWT::encode($payload, $jwtSecret, 'HS256');
    }

    protected function getUserIdFromToken(): int
    {
        $token = request()->header('Authorization', '');
        $token = str_replace('Bearer ', '', $token);
        if (empty($token)) return 0;

        $jwtSecret = env('JWT_SECRET', '');
        if ($jwtSecret === '' || strlen($jwtSecret) < 16) {
            return 0;
        }
        try {
            $decoded = JWT::decode($token, new Key($jwtSecret, 'HS256'));
            return (int)($decoded->user_id ?? 0);
        } catch (\Exception $e) {
            return 0;
        }
    }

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
