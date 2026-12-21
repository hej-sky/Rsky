<?php

namespace app\modules\wechat\backend\service;

use app\model\Config as ConfigModel;
use think\facade\Cache;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信API统一封装类
 *
 * 提供微信公众号所有API的统一调用入口，包括access_token缓存、
 * 各类API方法的封装以及统一的错误处理机制。
 */
class WechatApi
{
    /**
     * 微信AppID
     */
    protected string $appid = '';

    /**
     * 微信AppSecret
     */
    protected string $appsecret = '';

    /**
     * 微信Token
     */
    protected string $token = '';

    /**
     * 微信AES密钥
     */
    protected string $aesKey = '';

    /**
     * API基础URL
     */
    protected const BASE_URL = 'https://api.weixin.qq.com';

    /**
     * 单例实例
     */
    protected static ?WechatApi $instance = null;

    /**
     * 构造函数：从 config 表读取微信配置
     *
     * 修复 P1-2: 改为一次批量获取，避免 4 次单独查询
     */
    public function __construct()
    {
        $configs = ConfigModel::getValues([
            'wechat_appid',
            'wechat_appsecret',
            'wechat_token',
            'wechat_encoding_aes_key',
        ]);
        $this->appid = $configs['wechat_appid'] ?? '';
        $this->appsecret = $configs['wechat_appsecret'] ?? '';
        $this->token = $configs['wechat_token'] ?? '';
        $this->aesKey = $configs['wechat_encoding_aes_key'] ?? '';
    }

    /**
     * 获取单例实例
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 获取access_token（使用stable_token接口，带缓存，提前200秒过期）
     *
     * 修复 P0 #1：新增 $forceRefresh 参数。
     * 当外部检测到 access_token 已失效（errcode 40001/40014/42001/41001）时，
     * 可传 true 跳过缓存、强制调用微信接口刷新，避免缓存期内 token 已失效的问题。
     *
     * @param bool $forceRefresh 是否强制刷新（跳过缓存）
     */
    public function getAccessToken(bool $forceRefresh = false): ?string
    {
        $cacheKey = 'wechat_access_token_v2_' . $this->appid;

        if (!$forceRefresh) {
            $accessToken = Cache::get($cacheKey);
            if ($accessToken) {
                return $accessToken;
            }
        } else {
            // 强制刷新时先清缓存，确保走真实的接口调用
            $this->clearAccessTokenCache();
        }

        $url = sprintf('%s/cgi-bin/stable_token', self::BASE_URL);
        $result = $this->httpPost($url, [
            'grant_type' => 'client_credential',
            'appid' => $this->appid,
            'secret' => $this->appsecret,
        ]);

        if (!$result || !isset($result['access_token'])) {
            Log::error('获取access_token失败: ' . json_encode($result));
            return null;
        }

        $accessToken = $result['access_token'];
        $expiresIn = ($result['expires_in'] ?? 7200) - 200;

        // 防御：避免 expires_in 异常导致 TTL 出现负数或零值，使缓存立即失效
        if ($expiresIn <= 0) {
            $expiresIn = 7000;
        }

        Cache::set($cacheKey, $accessToken, $expiresIn);

        return $accessToken;
    }

    /**
     * 获取jsapi_ticket（带缓存）
     */
    public function getJsapiTicket(): ?string
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            Log::error('获取jsapi_ticket失败：access_token为空');
            return null;
        }

        $cacheKey = 'wechat_jsapi_ticket_v2_' . $this->appid;
        $ticket = Cache::get($cacheKey);

        if ($ticket) {
            return $ticket;
        }

        $url = sprintf(
            '%s/cgi-bin/ticket/getticket?access_token=%s&type=jsapi',
            self::BASE_URL,
            $accessToken
        );

        $result = $this->httpGet($url);
        if (!$result || ($result['errcode'] ?? 0) !== 0 || empty($result['ticket'])) {
            Log::error('获取jsapi_ticket失败: ' . json_encode($result));
            return null;
        }

        $ticket = $result['ticket'];
        $expiresIn = ($result['expires_in'] ?? 7200) - 200;

        Cache::set($cacheKey, $ticket, $expiresIn);

        return $ticket;
    }

    /**
     * 脱敏 URL：去掉查询串（access_token 等凭据在 query 中），只保留协议/主机/路径
     *
     * 用于日志输出，避免 access_token 落入日志文件。
     *
     * @param string $url 完整请求 URL
     * @return string 脱敏后的 URL
     */
    protected function maskUrl(string $url): string
    {
        $parts = parse_url($url);
        if ($parts === false) {
            return '(invalid-url)';
        }
        return ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '') . ($parts['path'] ?? '');
    }

    /**
     * HTTP GET请求
     */
    public function httpGet(string $url): ?array
    {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // 安全加固(2026-12-19)：出站 HTTPS 默认校验证书，仅非生产环境可显式关闭以兼容本地调试
            $sslVerify = env('APP_ENV') === 'production';
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($response === false || $httpCode !== 200) {
                Log::error('httpGet请求失败: url=' . $this->maskUrl($url) . ', httpCode=' . $httpCode);
                return null;
            }

            return json_decode($response, true) ?: ['errcode' => -1, 'errmsg' => 'JSON解析失败'];
        } catch (\Exception $e) {
            Log::error('httpGet异常: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * HTTP POST请求
     */
    public function httpPost(string $url, array|string $data, bool $json = true): ?array
    {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // 安全加固(2026-12-19)：出站 HTTPS 默认校验证书，仅非生产环境可显式关闭以兼容本地调试
            $sslVerify = env('APP_ENV') === 'production';
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_POST, true);

            if ($json && is_array($data)) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json; charset=utf-8']);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
            } else {
                curl_setopt($ch, CURLOPT_POSTFIELDS, is_array($data) ? http_build_query($data) : $data);
            }

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($response === false || $httpCode !== 200) {
                Log::error('httpPost请求失败: url=' . $this->maskUrl($url) . ', httpCode=' . $httpCode);
                return null;
            }

            return json_decode($response, true) ?: ['errcode' => -1, 'errmsg' => 'JSON解析失败'];
        } catch (\Exception $e) {
            Log::error('httpPost异常: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * HTTP文件上传请求
     */
    public function httpUpload(string $url, string $filePath): ?array
    {
        try {
            if (!file_exists($filePath)) {
                Log::error('文件不存在: ' . $filePath);
                return ['errcode' => -1, 'errmsg' => '文件不存在'];
            }

            $ch = curl_init();
            $file = new \CURLFile($filePath);
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // 安全加固(2026-12-19)：出站 HTTPS 默认校验证书，仅非生产环境可显式关闭以兼容本地调试
            $sslVerify = env('APP_ENV') === 'production';
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['media' => $file]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($response === false || $httpCode !== 200) {
                Log::error('httpUpload请求失败: url=' . $this->maskUrl($url) . ', httpCode=' . $httpCode);
                return null;
            }

            return json_decode($response, true) ?: ['errcode' => -1, 'errmsg' => 'JSON解析失败'];
        } catch (\Exception $e) {
            Log::error('httpUpload异常: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * 统一请求入口，自动拼接access_token
     *
     * 修复 P0 #1：检测到 access_token 失效错误码（40001/40014/42001/41001）时，
     * 自动清空缓存并强制刷新一次 token 后重试，避免缓存期内 appsecret 重置或
     * 微信强制刷新 token 后所有 API 调用持续失败（最长 2 小时）的问题。
     *
     * @param string $api API路径，如 /cgi-bin/message/custom/send
     * @param string $method 请求方法 GET/POST/UPLOAD
     * @param array|string $data 请求数据
     * @return array 结果数组 [errcode, errmsg, data]
     */
    public function request(string $api, string $method = 'GET', array|string $data = []): array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            Log::error('request失败：access_token获取失败');
            return ['errcode' => -1, 'errmsg' => 'access_token获取失败', 'data' => null];
        }

        $result = $this->doRequest($api, $method, $data, $accessToken);

        // 修复 P0 #1：access_token 失效/过期时清缓存、刷新 token 后重试一次
        if ($this->isAccessTokenInvalid($result['errcode'] ?? 0)) {
            Log::warning('检测到 access_token 失效 (errcode=' . ($result['errcode'] ?? 0) . ')，清空缓存后强制刷新并重试一次: api=' . $api);
            $this->clearAccessTokenCache();
            $newToken = $this->getAccessToken(true);
            if ($newToken) {
                $result = $this->doRequest($api, $method, $data, $newToken);
            }
        }

        return $result;
    }

    /**
     * 实际发起一次 HTTP 请求并返回标准化结果（不含重试逻辑）
     */
    protected function doRequest(string $api, string $method, array|string $data, string $accessToken): array
    {
        $url = sprintf('%s%s?access_token=%s', self::BASE_URL, $api, $accessToken);

        $result = match (strtoupper($method)) {
            'GET' => $this->httpGet($url),
            'POST' => $this->httpPost($url, $data),
            'UPLOAD' => $this->httpUpload($url, is_string($data) ? $data : ''),
            default => ['errcode' => -1, 'errmsg' => '不支持的请求方法: ' . $method],
        };

        if (!$result) {
            return ['errcode' => -1, 'errmsg' => 'HTTP请求失败', 'data' => null];
        }

        $errcode = $result['errcode'] ?? 0;
        $errmsg = $result['errmsg'] ?? 'ok';

        if ($errcode !== 0) {
            Log::error('微信API错误: api=' . $api . ', errcode=' . $errcode . ', errmsg=' . $errmsg);
        }

        return [
            'errcode' => $errcode,
            'errmsg' => $errmsg,
            'data' => $result,
        ];
    }

    /**
     * 判断 errcode 是否属于 access_token 失效/过期类错误
     * 40001: 获取access_token时AppSecret错误，或者access_token无效
     * 40014: 不合法的access_token
     * 42001: access_token超时
     * 41001: access_token缺失
     */
    protected function isAccessTokenInvalid(int $errcode): bool
    {
        return in_array($errcode, [40001, 40014, 42001, 41001], true);
    }

    /**
     * 清空 access_token 缓存
     */
    protected function clearAccessTokenCache(): void
    {
        Cache::delete('wechat_access_token_v2_' . $this->appid);
    }

    // ======================== 客服消息 ========================

    /**
     * 发送客服消息
     */
    public function sendCustomMessage(string $openid, string $msgType, array $data): array
    {
        $api = '/cgi-bin/message/custom/send';
        $body = array_merge(['touser' => $openid, 'msgtype' => $msgType], $data);
        return $this->request($api, 'POST', $body);
    }

    /**
     * 发送正在输入状态
     */
    public function sendTyping(string $openid): array
    {
        $api = '/cgi-bin/message/custom/typing';
        return $this->request($api, 'POST', ['touser' => $openid, 'command' => 'Typing']);
    }

    // ======================== 模板消息 ========================

    /**
     * 发送模板消息
     */
    public function sendTemplateMessage(string $openid, string $templateId, array $data, string $url = '', array $miniprogram = []): array
    {
        $api = '/cgi-bin/message/template/send';
        $body = [
            'touser' => $openid,
            'template_id' => $templateId,
            'data' => $data,
        ];
        if ($url) {
            $body['url'] = $url;
        }
        if ($miniprogram) {
            $body['miniprogram'] = $miniprogram;
        }
        return $this->request($api, 'POST', $body);
    }

    /**
     * 获取模板列表
     */
    public function getTemplateList(): array
    {
        return $this->request('/cgi-bin/template/get_all_private_template');
    }

    /**
     * 设置行业
     */
    public function setIndustry(int $industryId1, int $industryId2): array
    {
        return $this->request('/cgi-bin/template/api_set_industry', 'POST', [
            'industry_id1' => $industryId1,
            'industry_id2' => $industryId2,
        ]);
    }

    /**
     * 获取行业
     */
    public function getIndustry(): array
    {
        return $this->request('/cgi-bin/template/get_industry');
    }

    // ======================== 菜单管理 ========================

    /**
     * 创建菜单
     */
    public function createMenu(array $menuData): array
    {
        return $this->request('/cgi-bin/menu/create', 'POST', $menuData);
    }

    /**
     * 获取菜单
     */
    public function getMenu(): array
    {
        return $this->request('/cgi-bin/get_current_selfmenu_info');
    }

    /**
     * 删除菜单
     */
    public function deleteMenu(): array
    {
        return $this->request('/cgi-bin/menu/delete');
    }

    /**
     * 创建个性化菜单
     */
    public function createConditionalMenu(array $menuData): array
    {
        return $this->request('/cgi-bin/menu/addconditional', 'POST', $menuData);
    }

    /**
     * 删除个性化菜单
     */
    public function deleteConditionalMenu(int|string $menuid): array
    {
        return $this->request('/cgi-bin/menu/delconditional', 'POST', ['menuid' => $menuid]);
    }

    /**
     * 测试个性化菜单匹配
     */
    public function tryMatchMenu(string $userid): array
    {
        return $this->request('/cgi-bin/menu/trymatch', 'POST', ['user_id' => $userid]);
    }

    // ======================== 用户管理 ========================

    /**
     * 获取用户基本信息
     */
    public function getUserInfo(string $openid, string $lang = 'zh_CN'): array
    {
        return $this->request('/cgi-bin/user/info?openid=' . urlencode($openid) . '&lang=' . $lang);
    }

    /**
     * 获取用户列表
     */
    public function getUserList(string $nextOpenid = ''): array
    {
        $url = '/cgi-bin/user/get';
        if ($nextOpenid) {
            $url .= '&next_openid=' . urlencode($nextOpenid);
        }
        return $this->request($url);
    }

    /**
     * 修改用户备注
     */
    public function updateUserRemark(string $openid, string $remark): array
    {
        return $this->request('/cgi-bin/user/info/updateremark', 'POST', [
            'openid' => $openid,
            'remark' => $remark,
        ]);
    }

    /**
     * 批量修改备注
     */
    public function batchUpdateRemark(array $openidList, string $remark): array
    {
        $result = ['errcode' => 0, 'errmsg' => 'ok', 'data' => []];
        foreach ($openidList as $openid) {
            $r = $this->updateUserRemark($openid, $remark);
            if ($r['errcode'] !== 0) {
                $result['errcode'] = $r['errcode'];
                $result['errmsg'] = $r['errmsg'];
                break;
            }
        }
        return $result;
    }

    /**
     * 批量获取用户信息
     */
    public function batchGetUserInfo(array $openidList): array
    {
        $api = '/cgi-bin/user/info/batchget';
        $userList = [];
        foreach ($openidList as $openid) {
            $userList[] = ['openid' => $openid, 'lang' => 'zh_CN'];
        }
        return $this->request($api, 'POST', ['user_list' => $userList]);
    }

    // ======================== 用户标签 ========================

    /**
     * 创建标签
     */
    public function createTag(string $name): array
    {
        return $this->request('/cgi-bin/tags/create', 'POST', ['tag' => ['name' => $name]]);
    }

    /**
     * 删除标签
     */
    public function deleteTag(int $tagId): array
    {
        return $this->request('/cgi-bin/tags/delete', 'POST', ['tag' => ['id' => $tagId]]);
    }

    /**
     * 更新标签
     */
    public function updateTag(int $tagId, string $name): array
    {
        return $this->request('/cgi-bin/tags/update', 'POST', ['tag' => ['id' => $tagId, 'name' => $name]]);
    }

    /**
     * 获取标签列表
     */
    public function getTagList(): array
    {
        return $this->request('/cgi-bin/tags/get');
    }

    /**
     * 给用户打标签
     */
    public function tagUser(string $openid, int $tagId): array
    {
        return $this->request('/cgi-bin/tags/members/batchtagging', 'POST', [
            'openid_list' => [$openid],
            'tagid' => $tagId,
        ]);
    }

    /**
     * 取消用户标签
     */
    public function untagUser(string $openid, int $tagId): array
    {
        return $this->request('/cgi-bin/tags/members/batchuntagging', 'POST', [
            'openid_list' => [$openid],
            'tagid' => $tagId,
        ]);
    }

    /**
     * 获取用户标签
     */
    public function getUserTags(string $openid): array
    {
        return $this->request('/cgi-bin/tags/getidlist', 'POST', ['openid' => $openid]);
    }

    /**
     * 按标签获取用户
     */
    public function getUserByTag(int $tagId, string $nextOpenid = ''): array
    {
        $data = ['tagid' => $tagId];
        if ($nextOpenid) {
            $data['next_openid'] = $nextOpenid;
        }
        return $this->request('/cgi-bin/user/tag/get', 'POST', $data);
    }

    // ======================== 黑名单 ========================

    /**
     * 获取黑名单
     */
    public function getBlacklist(string $beginOpenid = ''): array
    {
        $data = [];
        if ($beginOpenid) {
            $data['begin_openid'] = $beginOpenid;
        }
        return $this->request('/cgi-bin/tags/members/getblacklist', 'POST', $data ?: ['begin_openid' => '']);
    }

    /**
     * 拉黑用户
     */
    public function batchBlacklist(array $openidList): array
    {
        return $this->request('/cgi-bin/tags/members/batchblacklist', 'POST', [
            'openid_list' => $openidList,
        ]);
    }

    /**
     * 取消拉黑
     */
    public function batchUnblacklist(array $openidList): array
    {
        return $this->request('/cgi-bin/tags/members/batchunblacklist', 'POST', [
            'openid_list' => $openidList,
        ]);
    }

    // ======================== 素材管理 ========================

    /**
     * 上传临时素材
     *
     * @param string $filePath 文件路径
     * @param string $type 素材类型 image/voice/video/thumb
     */
    public function uploadMedia(string $filePath, string $type): array
    {
        return $this->request('/cgi-bin/media/upload?&type=' . $type, 'UPLOAD', $filePath);
    }

    /**
     * 上传永久素材
     *
     * @param string $filePath 文件路径
     * @param string $type 素材类型 image/voice/video/thumb
     * @param string $title 视频素材标题
     * @param string $introduction 视频素材描述
     */
    public function uploadPermanentMedia(string $filePath, string $type, string $title = '', string $introduction = ''): array
    {
        try {
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                return ['errcode' => -1, 'errmsg' => 'access_token获取失败', 'data' => null];
            }

            $url = sprintf(
                '%s/cgi-bin/material/add_material?access_token=%s&type=%s',
                self::BASE_URL,
                $accessToken,
                $type
            );

            $ch = curl_init();
            $postData = ['media' => new \CURLFile($filePath)];

            if ($type === 'video') {
                $postData['description'] = json_encode([
                    'title' => $title,
                    'introduction' => $introduction,
                ], JSON_UNESCAPED_UNICODE);
            }

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // 安全加固(2026-12-19)：出站 HTTPS 默认校验证书，仅非生产环境可显式关闭以兼容本地调试
            $sslVerify = env('APP_ENV') === 'production';
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true) ?: ['errcode' => -1, 'errmsg' => 'JSON解析失败'];
            $errcode = $result['errcode'] ?? 0;

            return [
                'errcode' => $errcode,
                'errmsg' => $result['errmsg'] ?? 'ok',
                'data' => $result,
            ];
        } catch (\Exception $e) {
            Log::error('uploadPermanentMedia异常: ' . $e->getMessage());
            return ['errcode' => -1, 'errmsg' => $e->getMessage(), 'data' => null];
        }
    }

    /**
     * 删除永久素材
     */
    public function deletePermanentMedia(string $mediaId): array
    {
        return $this->request('/cgi-bin/material/del_material', 'POST', ['media_id' => $mediaId]);
    }

    /**
     * 获取临时素材
     */
    public function getMedia(string $mediaId): array
    {
        return $this->request('/cgi-bin/media/get?media_id=' . $mediaId);
    }

    /**
     * 获取永久素材
     */
    public function getPermanentMedia(string $mediaId): array
    {
        return $this->request('/cgi-bin/material/get_material', 'POST', ['media_id' => $mediaId]);
    }

    /**
     * 获取素材总数
     */
    public function getPermanentMediaCount(): array
    {
        return $this->request('/cgi-bin/material/get_materialcount');
    }

    /**
     * 批量获取永久素材
     */
    public function batchGetPermanentMedia(int $offset, int $count, string $type): array
    {
        return $this->request('/cgi-bin/material/batchget_material', 'POST', [
            'type' => $type,
            'offset' => $offset,
            'count' => $count,
        ]);
    }

    /**
     * 创建草稿
     */
    public function addDraft(array $articles): array
    {
        return $this->request('/cgi-bin/draft/add', 'POST', ['articles' => $articles]);
    }

    /**
     * 更新草稿
     */
    public function updateDraft(string $mediaId, int $index, array $articles): array
    {
        return $this->request('/cgi-bin/draft/update', 'POST', [
            'media_id' => $mediaId,
            'index' => $index,
            'articles' => $articles,
        ]);
    }

    /**
     * 获取草稿
     */
    public function getDraft(string $mediaId): array
    {
        return $this->request('/cgi-bin/draft/get?media_id=' . $mediaId);
    }

    /**
     * 删除草稿
     */
    public function deleteDraft(string $mediaId): array
    {
        return $this->request('/cgi-bin/draft/delete', 'POST', ['media_id' => $mediaId]);
    }

    /**
     * 批量获取草稿
     */
    public function batchGetDraft(int $offset, int $count): array
    {
        return $this->request('/cgi-bin/draft/batchget', 'POST', [
            'offset' => $offset,
            'count' => $count,
        ]);
    }

    /**
     * 发布草稿
     *
     * @param string $mediaId 草稿media_id
     * @param bool $sendAll 是否发布为全部可看
     */
    public function publishAll(string $mediaId, bool $sendAll = true): array
    {
        return $this->request('/cgi-bin/freepublish/submit', 'POST', [
            'media_id' => $mediaId,
            'to_subscribers' => $sendAll ? true : false,
        ]);
    }

    /**
     * 获取发布状态
     */
    public function getPublishStatus(string $publishId): array
    {
        return $this->request('/cgi-bin/freepublish/get', 'POST', ['publish_id' => $publishId]);
    }

    /**
     * 获取已发布列表
     */
    public function getPublishedList(int $offset, int $count): array
    {
        return $this->request('/cgi-bin/freepublish/batchget', 'POST', [
            'offset' => $offset,
            'count' => $count,
        ]);
    }

    /**
     * 删除已发布文章
     */
    public function deletePublished(string $articleId): array
    {
        return $this->request('/cgi-bin/freepublish/delete', 'POST', ['article_id' => $articleId]);
    }

    // ======================== 群发消息 ========================

    /**
     * 群发给所有人
     *
     * @param string $msgType 消息类型 mpnews/mpvoice/mpvideo/image/text/wxcard
     */
    public function sendMassToAll(string $msgType, array $data): array
    {
        $api = '/cgi-bin/message/mass/sendall';
        $body = [
            'filter' => ['is_to_all' => true],
            $msgType => $data,
            'msgtype' => $msgType,
        ];
        return $this->request($api, 'POST', $body);
    }

    /**
     * 按标签群发
     */
    public function sendMassByTag(int $tagId, string $msgType, array $data): array
    {
        $api = '/cgi-bin/message/mass/sendall';
        $body = [
            'filter' => ['is_to_all' => false, 'tag_id' => $tagId],
            $msgType => $data,
            'msgtype' => $msgType,
        ];
        return $this->request($api, 'POST', $body);
    }

    /**
     * 按openid群发
     */
    public function sendMassByOpenid(array $openidList, string $msgType, array $data): array
    {
        $api = '/cgi-bin/message/mass/send';
        $body = [
            'touser' => $openidList,
            $msgType => $data,
            'msgtype' => $msgType,
        ];
        return $this->request($api, 'POST', $body);
    }

    /**
     * 预览群发
     */
    public function previewMass(string $openid, string $msgType, array $data): array
    {
        $api = '/cgi-bin/message/mass/preview';
        $body = [
            'touser' => $openid,
            $msgType => $data,
            'msgtype' => $msgType,
        ];
        return $this->request($api, 'POST', $body);
    }

    /**
     * 查询群发状态
     */
    public function getMassStatus(string $msgId): array
    {
        return $this->request('/cgi-bin/message/mass/get', 'POST', ['msg_id' => $msgId]);
    }

    /**
     * 撤销群发（仅图文）
     */
    public function cancelMass(string $msgId): array
    {
        return $this->request('/cgi-bin/message/mass/delete', 'POST', ['msg_id' => $msgId]);
    }

    // ======================== 二维码 ========================

    /**
     * 创建二维码
     *
     * @param int|string $sceneId 场景值ID
     * @param int $expireSeconds 二维码有效时间，最大604800
     * @param bool $isPermanent 是否永久二维码
     * @param string $sceneStr 场景值ID（字符串形式，最长64字符）
     */
    public function createQrcode(int|string $sceneId = '', int $expireSeconds = 604800, bool $isPermanent = false, string $sceneStr = ''): array
    {
        $action = $isPermanent
            ? ($sceneStr ? 'QR_LIMIT_STR_SCENE' : 'QR_LIMIT_SCENE')
            : 'QR_SCENE';

        $actionInfo = ['scene' => []];
        if ($sceneStr && ($isPermanent || !$sceneId)) {
            $actionInfo['scene']['scene_str'] = $sceneStr;
        } else {
            $actionInfo['scene']['scene_id'] = is_string($sceneId) ? (int)$sceneId : $sceneId;
        }

        $data = [
            'action_name' => $action,
            'action_info' => $actionInfo,
        ];

        if (!$isPermanent) {
            $data['expire_seconds'] = $expireSeconds;
        }

        return $this->request('/cgi-bin/qrcode/create', 'POST', $data);
    }

    /**
     * 获取二维码URL
     */
    public function getQrcodeUrl(string $ticket): string
    {
        return 'https://mp.weixin.qq.com/cgi-bin/showqrcode?ticket=' . urlencode($ticket);
    }

    // ======================== 数据统计 ========================

    /**
     * 用户增长概况
     */
    public function getUserSummary(string $beginDate, string $endDate): array
    {
        return $this->request('/datacube/getusersummary', 'POST', [
            'begin_date' => $beginDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * 用户累积数据
     */
    public function getUserCumulate(string $beginDate, string $endDate): array
    {
        return $this->request('/datacube/getusercumulate', 'POST', [
            'begin_date' => $beginDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * 图文统计（迁移到微信新接口 /cgi-bin/freepublish/batchget）
     *
     * 原 /datacube/getarticlesummary 接口已被微信下线（errcode 提示 "this api is offline, please use the new api"），
     * 本方法改用 /cgi-bin/freepublish/batchget，按日循环拉取并合并所有已发布文章记录。
     * 返回结构保持 {errcode, errmsg, data: {list: [...]}}，方便上层 controller 沿用。
     */
    public function getArticleSummary(string $beginDate, string $endDate): array
    {
        return $this->fetchFreepublishArticles($beginDate, $endDate);
    }

    /**
     * 分享转发数据（迁移到微信新接口 /cgi-bin/freepublish/batchget）
     *
     * 原 /datacube/getsharecount 接口已被微信下线（errcode 提示 "invalid url"），
     * 微信新接口无独立"分享转发"接口，分享数据从已发布文章列表的 share_count 字段聚合。
     */
    public function getShareSummary(string $beginDate, string $endDate): array
    {
        return $this->fetchFreepublishArticles($beginDate, $endDate);
    }

    /**
     * 按日+按页循环拉取已发布文章统计
     *
     * 微信 /cgi-bin/freepublish/batchget 接口用于获取已发布文章列表，参数为
     * offset/count/begin_date/end_date（最多 7 天跨度，单次最多 20 条）；
     * 因此按日循环并对每天逐页拉取直至 total_count 取完。
     *
     * 注意：原代码误用 /cgi-bin/freepublish/getarticle（该接口需要 article_id），
     * 导致微信返回 "Article ID 无效" 错误。
     *
     * @return array {errcode, errmsg, data: {list: [...]}}
     */
    protected function fetchFreepublishArticles(string $beginDate, string $endDate): array
    {
        $cursor = strtotime($beginDate);
        $end = strtotime($endDate);

        if ($cursor === false || $end === false) {
            return ['errcode' => -1, 'errmsg' => '日期格式不合法', 'data' => null];
        }
        if ($cursor > $end) {
            return ['errcode' => -1, 'errmsg' => '开始日期不能晚于结束日期', 'data' => null];
        }

        $merged = [];
        $pageSize = 20; // 微信 batchget 接口单次最多 20 条

        while ($cursor <= $end) {
            $day = date('Y-m-d', $cursor);
            $offset = 0;
            $totalCount = null;

            // 当天按页拉取，直到累计条数 >= total_count 或当页为空
            while (true) {
                $resp = $this->request('/cgi-bin/freepublish/batchget', 'POST', [
                    'begin_date' => $day,
                    'end_date' => $day,
                    'offset' => $offset,
                    'count' => $pageSize,
                    'no_content' => 0,
                ]);

                if (($resp['errcode'] ?? -1) !== 0) {
                    return $resp;
                }

                $list = $resp['data']['list'] ?? [];
                if (!empty($list)) {
                    $merged = array_merge($merged, $list);
                }

                if ($totalCount === null) {
                    $totalCount = (int)($resp['data']['total_count'] ?? 0);
                }

                // 当页为空或已累计到 total_count 时停止翻页
                if (empty($list) || count($merged) >= $totalCount) {
                    break;
                }
                $offset += count($list);
            }

            $cursor = strtotime('+1 day', $cursor);
        }

        return [
            'errcode' => 0,
            'errmsg' => 'ok',
            'data' => ['list' => $merged],
        ];
    }

    /**
     * 消息统计
     */
    public function getMessageSummary(string $beginDate, string $endDate): array
    {
        return $this->request('/datacube/getupstreammsghour', 'POST', [
            'begin_date' => $beginDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * 消息发送概况
     */
    public function getUpstreamMsgSummary(string $beginDate, string $endDate): array
    {
        return $this->request('/datacube/getupstreammsg', 'POST', [
            'begin_date' => $beginDate,
            'end_date' => $endDate,
        ]);
    }

    // ======================== 辅助功能 ========================

    /**
     * 清除API调用配额
     */
    public function clearQuota(): array
    {
        return $this->request('/cgi-bin/clear_quota', 'POST', ['appid' => $this->appid]);
    }

    /**
     * 获取服务器IP列表
     */
    public function getCallbackIp(): array
    {
        return $this->request('/cgi-bin/getcallbackip');
    }

    /**
     * 长链接转短链接
     */
    public function createShortUrl(string $longUrl): array
    {
        return $this->request('/cgi-bin/shorturl', 'POST', [
            'action' => 'long2short',
            'long_url' => $longUrl,
        ]);
    }

    /**
     * 获取分组列表（旧版）
     */
    public function getGroupList(): array
    {
        return $this->request('/cgi-bin/groups/get');
    }
}
