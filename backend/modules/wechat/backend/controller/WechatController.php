<?php

namespace app\modules\wechat\backend\controller;

use app\model\Config as ConfigModel;
use app\model\User;
use app\modules\wechat\backend\service\WechatApi;
use app\modules\wechat\model\WechatUser;
use Firebase\JWT\JWT;
use think\facade\Cache;
use think\facade\Log;

/**
 * 微信管理控制器
 * 
 * 提供微信授权登录、配置管理、数据库检查、JSSDK配置等功能
 * 
 * @package app\modules\wechat\backend\controller
 */
class WechatController extends \app\BaseController
{
    protected string $appid = '';
    protected string $appsecret = '';
    protected string $token = '';
    protected string $encodingAesKey = '';
    protected bool $wechatServiceEnabled = false;
    protected bool $wechatLoginEnabled = false;
    protected bool $wechatWebAuthEnabled = false;
    protected string $wechatAuthScope = 'snsapi_userinfo';

    public function __construct()
    {
        // 修复 P1-2: 改为一次批量获取 8 个配置，避免 8 次单独查询
        $configs = ConfigModel::getValues([
            'wechat_appid',
            'wechat_appsecret',
            'wechat_token',
            'wechat_encoding_aes_key',
            'wechat_service_enabled',
            'wechat_login_enabled',
            'wechat_web_auth_enabled',
            'wechat_auth_scope',
        ]);
        $this->appid = $configs['wechat_appid'] ?? '';
        $this->appsecret = $configs['wechat_appsecret'] ?? '';
        $this->token = $configs['wechat_token'] ?? '';
        $this->encodingAesKey = $configs['wechat_encoding_aes_key'] ?? '';
        $this->wechatServiceEnabled = ($configs['wechat_service_enabled'] ?? '0') === '1';
        $this->wechatLoginEnabled = ($configs['wechat_login_enabled'] ?? '0') === '1';
        $this->wechatWebAuthEnabled = ($configs['wechat_web_auth_enabled'] ?? '0') === '1';
        $this->wechatAuthScope = $configs['wechat_auth_scope'] ?? 'snsapi_userinfo';
    }

    public function authorize()
    {
        if (!$this->wechatServiceEnabled) {
            return $this->error('微信公众号服务未启用。请在后台开启微信公众号服务。');
        }

        $purpose = request()->get('purpose', 'login');
        if ($purpose === 'login' && !$this->wechatLoginEnabled) {
            return $this->error('微信快捷登录未启用。请在后台开启微信快捷登录。');
        }
        if ($purpose === 'auth' && !$this->wechatWebAuthEnabled) {
            return $this->error('微信网页授权未启用。请在后台开启网页授权。');
        }
        if (!$this->wechatLoginEnabled && !$this->wechatWebAuthEnabled) {
            return $this->error('微信快捷登录和网页授权均未启用。');
        }

        if (empty($this->appid)) {
            return $this->error('微信AppID未配置。请在后台配置微信AppID。');
        }

        if (empty($this->appsecret)) {
            return $this->error('微信AppSecret未配置。请在后台配置微信AppSecret。');
        }

        $redirectUri = request()->get('redirect_uri', '');
        if (empty($redirectUri)) {
            return $this->error('redirect_uri不能为空');
        }

        $state = md5(uniqid((string)mt_rand(), true));

        session('wechat_oauth_state', $state);

        $scope = request()->get('scope', $this->wechatAuthScope ?: 'snsapi_userinfo');
        if (!in_array($scope, ['snsapi_base', 'snsapi_userinfo'])) {
            $scope = $this->wechatAuthScope ?: 'snsapi_userinfo';
        }

        $url = sprintf(
            'https://open.weixin.qq.com/connect/oauth2/authorize?appid=%s&redirect_uri=%s&response_type=code&scope=%s&state=%s#wechat_redirect',
            $this->appid,
            urlencode($redirectUri),
            $scope,
            $state
        );

        return $this->success([
            'url' => $url,
            'appid' => $this->appid,
            'redirect_uri' => $redirectUri,
            'scope' => $scope
        ]);
    }

    public function callback()
    {
        if (!$this->wechatServiceEnabled) {
            return $this->error('微信公众号服务未启用');
        }

        $code = request()->get('code');
        $state = request()->get('state');

        if (!$code) {
            return $this->error('授权码不能为空');
        }

        $savedState = session('wechat_oauth_state');
        // 先清除 session，防止重放攻击
        session('wechat_oauth_state', null);

        // 安全加固(2026-12-19)：原判断 $savedState && ... 在 session 无 state 时会直接跳过校验，
        // 攻击者可不带 state 或伪造 state 直接触发回调，造成账号绑定劫持。
        // 现在要求 session 与回调的 state 都必须存在且严格相等，并用 hash_equals 防时序攻击。
        if (empty($savedState) || empty($state) || !is_string($savedState) || !is_string($state)
            || !hash_equals($savedState, $state)) {
            return $this->error('state验证失败');
        }

        $accessToken = $this->getAccessToken($code);
        if (!$accessToken) {
            return $this->error('获取access_token失败');
        }

        $openid = $accessToken['openid'] ?? '';
        $unionid = $accessToken['unionid'] ?? '';

        // 检查是否允许写入粉丝表
        $canWriteFan = $this->canWriteFanTable();
        if (!$canWriteFan['ok']) {
            // 服务未启用或配置不正确，只处理用户登录，不写入粉丝表
            $userInfo = $this->getUserInfo($accessToken['access_token'], $openid);
            if (!$userInfo) {
                if ($openid) {
                    $result = $this->findOrCreateUserByOpenid($openid, $unionid, false);
                } else {
                    return $this->error('获取用户信息失败');
                }
            } else {
                $result = $this->findOrCreateUserByWechatInfo($userInfo, $openid, $unionid, false);
            }
        } else {
            $userInfo = $this->getUserInfo($accessToken['access_token'], $openid);
            if (!$userInfo) {
                if ($openid) {
                    $result = $this->findOrCreateUserByOpenid($openid, $unionid, true);
                } else {
                    return $this->error('获取用户信息失败');
                }
            } else {
                $result = $this->findOrCreateUserByWechatInfo($userInfo, $openid, $unionid, true);
            }
        }

        $user = $result['user'];
        $wechatUser = $result['wechat_user'];

        $jwtSecret = env('JWT_SECRET');
        if (empty($jwtSecret)) {
            Log::error('JWT_SECRET未配置');
            return $this->error('JWT_SECRET未配置，请联系管理员');
        }

        try {
            $jwtExpire = (int) env('JWT_EXPIRE', 7200);
            $payload = [
                'user_id' => $user->id,
                'username' => $user->username,
                'nickname' => $user->nickname,
                'exp' => time() + $jwtExpire
            ];
            $token = JWT::encode($payload, $jwtSecret, 'HS256');
        } catch (\Exception $e) {
            Log::error('JWT生成失败: ' . $e->getMessage());
            return $this->error('登录失败，JWT生成异常');
        }

        return $this->success([
            'token' => $token,
            'user' => $user,
            'wechat_user' => $wechatUser
        ], '登录成功');
    }

    protected function getAccessToken(string $code): ?array
    {
        $url = sprintf(
            'https://api.weixin.qq.com/sns/oauth2/access_token?appid=%s&secret=%s&code=%s&grant_type=authorization_code',
            $this->appid,
            $this->appsecret,
            $code
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // 安全加固(2026-12-19)：生产环境校验证书，防御中间人攻击
        $sslVerify = env('APP_ENV') === 'production';
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response === false) {
            Log::error('微信授权access_token请求失败');
            return null;
        }

        $data = json_decode($response, true);
        if (!$data || (isset($data['errcode']) && $data['errcode'] !== 0)) {
            Log::error('微信授权access_token错误: ' . json_encode($data));
            return null;
        }

        return $data;
    }

    /**
     * 检查是否允许写入粉丝表
     * 需要满足：插件已安装、已配置公众号信息、配置正确、已启用微信服务
     */
    protected function canWriteFanTable(): array
    {
        // 1. 检查微信服务是否启用
        if (!$this->wechatServiceEnabled) {
            return ['ok' => false, 'reason' => '微信公众号服务未启用'];
        }

        // 2. 检查公众号配置是否存在
        if (empty($this->appid) || empty($this->appsecret)) {
            return ['ok' => false, 'reason' => '微信公众号AppID或AppSecret未配置'];
        }

        // 3. 检查模块是否已安装
        $module = \app\model\Module::where('code', 'wechat')->where('is_installed', 1)->find();
        if (!$module) {
            return ['ok' => false, 'reason' => '微信插件未安装'];
        }

        // 4. 验证公众号配置是否正确（尝试获取access_token）
        $accessToken = WechatApi::getInstance()->getAccessToken();
        if (!$accessToken) {
            return ['ok' => false, 'reason' => '微信公众号配置不正确，无法获取access_token'];
        }

        return ['ok' => true];
    }

    protected function getUserInfo(string $accessToken, string $openid): ?array
    {
        $url = sprintf(
            'https://api.weixin.qq.com/sns/userinfo?access_token=%s&openid=%s&lang=zh_CN',
            $accessToken,
            $openid
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // 安全加固(2026-12-19)：生产环境校验证书，防御中间人攻击
        $sslVerify = env('APP_ENV') === 'production';
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response === false) {
            Log::error('微信用户信息请求失败');
            return null;
        }

        $data = json_decode($response, true);
        if (!$data || (isset($data['errcode']) && $data['errcode'] !== 0)) {
            Log::error('微信用户信息错误: ' . json_encode($data));
            return null;
        }

        return $data;
    }

    protected function findOrCreateUserByOpenid(string $openid, string $unionid = '', bool $writeFan = true): array
    {
        // 优先通过unionid查找（跨openid场景）
        if (!empty($unionid)) {
            $user = User::findByUnionid($unionid);
            if ($user) {
                // 找到用户，更新openid（可能是新的openid）
                if (empty($user->openid)) {
                    $user->openid = $openid;
                    $user->save();
                }
                $wechatUser = null;
                if ($writeFan) {
                    $wechatUser = WechatUser::where('openid', $openid)->find();
                    if (!$wechatUser) {
                        $wechatUser = $this->createWechatUser($openid, $unionid, []);
                    }
                    // 确保双向关联
                    $this->ensureRelation($user, $wechatUser);
                }
                return ['user' => $user, 'wechat_user' => $wechatUser];
            }
        }

        // 通过openid查找
        $user = User::where('openid', $openid)->find();
        $wechatUser = $writeFan ? WechatUser::where('openid', $openid)->find() : null;

        if ($user) {
            // 用户已存在，关联wechat_user
            if ($writeFan && !$wechatUser) {
                $wechatUser = $this->createWechatUser($openid, $unionid, []);
                $this->ensureRelation($user, $wechatUser);
            }
            return ['user' => $user, 'wechat_user' => $wechatUser];
        }

        // wechat_user已存在但user不存在
        if ($writeFan && $wechatUser) {
            $user = User::create([
                'username' => 'wechat_' . substr($openid, 0, 8),
                'password' => '',
                'nickname' => $wechatUser->nickname ?: '微信用户',
                'avatar' => $wechatUser->headimgurl ?? '',
                'openid' => $openid,
                'unionid' => $unionid ?: $wechatUser->unionid,
                'status' => 1
            ]);
            $this->ensureRelation($user, $wechatUser);
            return ['user' => $user, 'wechat_user' => $wechatUser];
        }

        // 都不存在，创建用户和粉丝记录
        $user = User::create([
            'username' => 'wechat_' . substr($openid, 0, 8),
            'password' => '',
            'nickname' => '微信用户',
            'openid' => $openid,
            'unionid' => $unionid,
            'status' => 1
        ]);

        $wechatUser = null;
        if ($writeFan) {
            $wechatUser = $this->createWechatUser($openid, $unionid, []);
            $this->ensureRelation($user, $wechatUser);
        }

        return ['user' => $user, 'wechat_user' => $wechatUser];
    }

    protected function findOrCreateUserByWechatInfo(array $wechatInfo, string $openid, string $unionid = '', bool $writeFan = true): array
    {
        // 优先通过unionid查找
        $effectiveUnionid = $unionid ?: ($wechatInfo['unionid'] ?? '');
        if (!empty($effectiveUnionid)) {
            $user = User::findByUnionid($effectiveUnionid);
            if ($user) {
                // 找到用户，更新信息
                $user->nickname = $wechatInfo['nickname'] ?? $user->nickname;
                $user->avatar = $wechatInfo['headimgurl'] ?? $user->avatar;
                if (empty($user->openid)) {
                    $user->openid = $openid;
                }
                if (empty($user->unionid)) {
                    $user->unionid = $effectiveUnionid;
                }
                $user->save();

                $wechatUser = null;
                if ($writeFan) {
                    $wechatUser = WechatUser::where('openid', $openid)->find();
                    if (!$wechatUser) {
                        $wechatUser = $this->createWechatUser($openid, $effectiveUnionid, $wechatInfo);
                    } else {
                        $this->updateWechatUser($wechatUser, $wechatInfo);
                    }
                    $this->ensureRelation($user, $wechatUser);
                }
                return ['user' => $user, 'wechat_user' => $wechatUser];
            }
        }

        // 通过openid查找
        $user = User::where('openid', $openid)->find();
        $wechatUser = $writeFan ? WechatUser::where('openid', $openid)->find() : null;

        if ($user) {
            $user->nickname = $wechatInfo['nickname'] ?? $user->nickname;
            $user->avatar = $wechatInfo['headimgurl'] ?? $user->avatar;
            $user->save();

            if ($writeFan) {
                if (!$wechatUser) {
                    $wechatUser = $this->createWechatUser($openid, $effectiveUnionid, $wechatInfo);
                } else {
                    $this->updateWechatUser($wechatUser, $wechatInfo);
                }

                $this->ensureRelation($user, $wechatUser);
            }
            return ['user' => $user, 'wechat_user' => $wechatUser];
        }

        // wechat_user已存在但user不存在
        if ($writeFan && $wechatUser) {
            $user = User::create([
                'username' => 'wechat_' . substr($openid, 0, 8),
                'password' => '',
                'nickname' => $wechatInfo['nickname'] ?? '微信用户',
                'avatar' => $wechatInfo['headimgurl'] ?? '',
                'openid' => $openid,
                'unionid' => $effectiveUnionid ?: ($wechatUser->unionid ?? ''),
                'status' => 1
            ]);
            $this->updateWechatUser($wechatUser, $wechatInfo);
            $this->ensureRelation($user, $wechatUser);
            return ['user' => $user, 'wechat_user' => $wechatUser];
        }

        // 都不存在，创建用户和粉丝记录
        $user = User::create([
            'username' => 'wechat_' . substr($openid, 0, 8),
            'password' => '',
            'nickname' => $wechatInfo['nickname'] ?? '微信用户',
            'avatar' => $wechatInfo['headimgurl'] ?? '',
            'openid' => $openid,
            'unionid' => $effectiveUnionid,
            'status' => 1
        ]);

        $wechatUser = null;
        if ($writeFan) {
            $wechatUser = $this->createWechatUser($openid, $effectiveUnionid, $wechatInfo);
            $this->ensureRelation($user, $wechatUser);
        }

        return ['user' => $user, 'wechat_user' => $wechatUser];
    }

    /**
     * 确保用户和粉丝记录双向关联
     */
    protected function ensureRelation($user, $wechatUser): void
    {
        if ($wechatUser->user_id != $user->id) {
            $wechatUser->user_id = $user->id;
            $wechatUser->save();
        }
        if ($user->wechat_user_id != $wechatUser->id) {
            $user->wechat_user_id = $wechatUser->id;
            $user->save();
        }
    }

    protected function createWechatUser(string $openid, string $unionid, array $wechatInfo): WechatUser
    {
        return WechatUser::create([
            'openid' => $openid,
            'unionid' => $unionid,
            'nickname' => $wechatInfo['nickname'] ?? '',
            'sex' => $wechatInfo['sex'] ?? 0,
            'language' => $wechatInfo['language'] ?? '',
            'city' => $wechatInfo['city'] ?? '',
            'province' => $wechatInfo['province'] ?? '',
            'country' => $wechatInfo['country'] ?? '',
            'headimgurl' => $wechatInfo['headimgurl'] ?? '',
            'subscribe_time' => isset($wechatInfo['subscribe_time']) ? date('Y-m-d H:i:s', $wechatInfo['subscribe_time']) : date('Y-m-d H:i:s'),
            'subscribe' => isset($wechatInfo['subscribe']) ? $wechatInfo['subscribe'] : 1,
            'remark' => $wechatInfo['remark'] ?? '',
            'groupid' => $wechatInfo['groupid'] ?? 0,
            'tagid_list' => isset($wechatInfo['tagid_list']) ? json_encode($wechatInfo['tagid_list']) : '',
            'status' => 1
        ]);
    }

    protected function updateWechatUser(WechatUser $wechatUser, array $wechatInfo): void
    {
        $wechatUser->nickname = $wechatInfo['nickname'] ?? $wechatUser->nickname;
        $wechatUser->sex = $wechatInfo['sex'] ?? $wechatUser->sex;
        $wechatUser->language = $wechatInfo['language'] ?? $wechatUser->language;
        $wechatUser->city = $wechatInfo['city'] ?? $wechatUser->city;
        $wechatUser->province = $wechatInfo['province'] ?? $wechatUser->province;
        $wechatUser->country = $wechatInfo['country'] ?? $wechatUser->country;
        $wechatUser->headimgurl = $wechatInfo['headimgurl'] ?? $wechatUser->headimgurl;

        if (isset($wechatInfo['subscribe_time'])) {
            $wechatUser->subscribe_time = $wechatInfo['subscribe_time'];
        }
        if (isset($wechatInfo['subscribe'])) {
            $wechatUser->subscribe = $wechatInfo['subscribe'];
        }

        $wechatUser->save();
    }

    public function getConfig()
    {
        return $this->success([
            'enabled' => $this->wechatServiceEnabled,
            'appid' => !empty($this->appid),
            'wechat_service_enabled' => $this->wechatServiceEnabled,
            'wechat_login_enabled' => $this->wechatLoginEnabled,
            'wechat_web_auth_enabled' => $this->wechatWebAuthEnabled,
            'wechat_auth_scope' => $this->wechatAuthScope,
        ]);
    }

    public function getSettings()
    {
        $settings = [
            'wechat_service_enabled' => ConfigModel::getValue('wechat_service_enabled', '0'),
            'wechat_login_enabled' => ConfigModel::getValue('wechat_login_enabled', '0'),
            'wechat_web_auth_enabled' => ConfigModel::getValue('wechat_web_auth_enabled', '0'),
            'wechat_appid' => ConfigModel::getValue('wechat_appid', ''),
            'wechat_appsecret' => ConfigModel::getValue('wechat_appsecret', ''),
            'wechat_token' => ConfigModel::getValue('wechat_token', ''),
            'wechat_encoding_aes_key' => ConfigModel::getValue('wechat_encoding_aes_key', ''),
            'wechat_auth_scope' => ConfigModel::getValue('wechat_auth_scope', 'snsapi_userinfo'),
        ];
        return $this->success($settings);
    }

    public function saveSettings()
    {
        $data = request()->post();

        if (isset($data['wechat_service_enabled'])) {
            ConfigModel::setValue('wechat', 'wechat_service_enabled', $data['wechat_service_enabled']);
        }
        if (isset($data['wechat_login_enabled'])) {
            ConfigModel::setValue('wechat', 'wechat_login_enabled', $data['wechat_login_enabled']);
        }
        if (isset($data['wechat_web_auth_enabled'])) {
            ConfigModel::setValue('wechat', 'wechat_web_auth_enabled', $data['wechat_web_auth_enabled']);
        }
        if (isset($data['wechat_appid'])) {
            ConfigModel::setValue('wechat', 'wechat_appid', $data['wechat_appid']);
        }
        if (isset($data['wechat_appsecret'])) {
            ConfigModel::setValue('wechat', 'wechat_appsecret', $data['wechat_appsecret']);
        }
        if (isset($data['wechat_token'])) {
            ConfigModel::setValue('wechat', 'wechat_token', $data['wechat_token']);
        }
        if (isset($data['wechat_encoding_aes_key'])) {
            ConfigModel::setValue('wechat', 'wechat_encoding_aes_key', $data['wechat_encoding_aes_key']);
        }
        if (isset($data['wechat_auth_scope'])) {
            ConfigModel::setValue('wechat', 'wechat_auth_scope', $data['wechat_auth_scope']);
        }

        return $this->success(null, '保存成功');
    }

    public function checkDatabase()
    {
        $requiredTables = [
            'wechat_group',
            'wechat_menu',
            'wechat_message',
            'wechat_scene',
            'wechat_material',
            'wechat_user',
            'wechat_auto_reply',
            'wechat_mass_send',
            'wechat_tag',
            'wechat_template',
            'wechat_draft',
            'wechat_publish'
        ];

        $db = \think\facade\Db::query('SELECT DATABASE() as db_name');
        $dbName = $db[0]['db_name'] ?? 'unknown';

        $results = [];
        foreach ($requiredTables as $table) {
            try {
                // 表名来自内部固定清单（非用户输入），直接拼接即可；
                // 注意 ThinkPHP 的 query 占位符绑定在 SHOW TABLES LIKE 上会报 1064 语法错误
                $exists = \think\facade\Db::query("SHOW TABLES LIKE '" . $table . "'");
                $results[$table] = [
                    'exists' => !empty($exists),
                    'count' => 0
                ];
                if ($results[$table]['exists']) {
                    $countResult = \think\facade\Db::name($table)->count();
                    $results[$table]['count'] = $countResult;
                }
            } catch (\Exception $e) {
                $results[$table] = [
                    'exists' => false,
                    'count' => 0,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $this->success([
            'database' => $dbName,
            'tables' => $results
        ]);
    }

    /**
     * 获取微信JSSDK配置
     * 
     * @return \think\Response
     */
    public function getJssdkConfig()
    {
        if (!$this->wechatServiceEnabled) {
            return $this->error('微信公众号服务未启用');
        }

        if (empty($this->appid) || empty($this->appsecret)) {
            return $this->error('微信AppID或AppSecret未配置');
        }

        $url = request()->get('url', '');
        if (empty($url)) {
            return $this->error('URL参数不能为空');
        }

        try {
            $accessToken = WechatApi::getInstance()->getAccessToken();
            if (!$accessToken) {
                return $this->error('获取access_token失败');
            }

            $jsapiTicket = WechatApi::getInstance()->getJsapiTicket();
            if (!$jsapiTicket) {
                return $this->error('获取jsapi_ticket失败');
            }

            $timestamp = time();
            $nonceStr = $this->createNonceStr();
            $signature = $this->createSignature($jsapiTicket, $nonceStr, $timestamp, $url);

            $config = [
                'appId' => $this->appid,
                'timestamp' => $timestamp,
                'nonceStr' => $nonceStr,
                'signature' => $signature,
                'jsApiList' => [
                    'updateAppMessageShareData',
                    'updateTimelineShareData',
                    'onMenuShareTimeline',
                    'onMenuShareAppMessage',
                    'onMenuShareQQ',
                    'onMenuShareWeibo',
                    'onMenuShareQZone',
                    'chooseImage',
                    'previewImage',
                    'uploadImage',
                    'downloadImage',
                    'getLocalImgData',
                    'startRecord',
                    'stopRecord',
                    'onVoiceRecordEnd',
                    'playVoice',
                    'pauseVoice',
                    'stopVoice',
                    'onVoicePlayEnd',
                    'uploadVoice',
                    'downloadVoice',
                    'translateVoice',
                    'scanQRCode',
                    'openLocation',
                    'getLocation',
                    'hideOptionMenu',
                    'showOptionMenu',
                    'hideMenuItems',
                    'showMenuItems',
                    'hideAllNonBaseMenuItem',
                    'showAllNonBaseMenuItem',
                    'closeWindow'
                ]
            ];

            return $this->success($config);
        } catch (\Exception $e) {
            return $this->error('获取JSSDK配置失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成随机字符串
     * 
     * @param int $length
     * @return string
     */
    protected function createNonceStr(int $length = 16): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            $str .= $chars[mt_rand(0, strlen($chars) - 1)];
        }
        return $str;
    }

    /**
     * 生成签名
     * 
     * @param string $ticket
     * @param string $nonceStr
     * @param int $timestamp
     * @param string $url
     * @return string
     */
    protected function createSignature(string $ticket, string $nonceStr, int $timestamp, string $url): string
    {
        $string = sprintf(
            'jsapi_ticket=%s&noncestr=%s&timestamp=%s&url=%s',
            $ticket,
            $nonceStr,
            $timestamp,
            $url
        );

        return sha1($string);
    }
}
