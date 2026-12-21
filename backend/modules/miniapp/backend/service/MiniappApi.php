<?php

namespace app\modules\miniapp\service;

use think\facade\Log;

/**
 * 微信小程序 API 封装类
 *
 * 提供微信小程序后端接口的统一调用入口，目前主要封装：
 * - jscode2session：通过 code 换取 openid / session_key / unionid
 *
 * 与 wechat 模块的 WechatApi 独立，避免耦合。
 * AppID/AppSecret 从 miniapp 模块配置中读取（module.json config 字段）。
 */
class MiniappApi
{
    /**
     * 微信小程序 AppID
     */
    protected string $appid = '';

    /**
     * 微信小程序 AppSecret
     */
    protected string $appsecret = '';

    /**
     * 微信 API 基础 URL
     */
    protected const BASE_URL = 'https://api.weixin.qq.com';

    /**
     * 构造函数：从 miniapp 模块配置读取 AppID/AppSecret
     *
     * @param string $appid     小程序 AppID
     * @param string $appsecret 小程序 AppSecret
     */
    public function __construct(string $appid = '', string $appsecret = '')
    {
        $this->appid = $appid;
        $this->appsecret = $appsecret;
    }

    /**
     * 通过 code 换取 session_key 和 openid
     *
     * 微信小程序登录流程：
     * 1. 小程序端调用 wx.login() 获取 code
     * 2. 将 code 发送到后端本接口
     * 3. 后端用 code 调用微信 jscode2session 接口
     * 4. 微信返回 openid / session_key / unionid（可选）
     * 5. 后端生成自定义 token 返回给小程序端
     *
     * @param string $code 小程序登录凭证（wx.login 返回的 code）
     * @return array|null 成功返回 ['openid'=>..., 'session_key'=>..., 'unionid'=>...]，失败返回 null
     */
    public function jscode2session(string $code): ?array
    {
        if (empty($this->appid) || empty($this->appsecret)) {
            Log::error('MiniappApi: AppID 或 AppSecret 未配置');
            return null;
        }

        $url = sprintf(
            '%s/sns/jscode2session?appid=%s&secret=%s&js_code=%s&grant_type=authorization_code',
            self::BASE_URL,
            urlencode($this->appid),
            urlencode($this->appsecret),
            urlencode($code)
        );

        $result = $this->httpGet($url);

        if (!$result) {
            Log::error('MiniappApi: jscode2session 请求失败');
            return null;
        }

        // 检查微信返回的错误码
        if (isset($result['errcode']) && $result['errcode'] !== 0) {
            Log::error('MiniappApi: jscode2session 错误 - errcode=' . $result['errcode'] . ', errmsg=' . ($result['errmsg'] ?? ''));
            return null;
        }

        if (empty($result['openid']) || empty($result['session_key'])) {
            Log::error('MiniappApi: jscode2session 返回数据不完整 - ' . json_encode($result));
            return null;
        }

        return [
            'openid'      => $result['openid'],
            'session_key' => $result['session_key'],
            'unionid'     => $result['unionid'] ?? null,
        ];
    }

    /**
     * HTTP GET 请求
     *
     * @param string $url 请求 URL
     * @return array|null 解码后的 JSON 数组，失败返回 null
     */
    protected function httpGet(string $url): ?array
    {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // 安全加固(2026-12-19)：生产环境校验证书，防御中间人攻击
            $sslVerify = env('APP_ENV') === 'production';
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $sslVerify);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $sslVerify ? 2 : 0);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($response === false || $httpCode !== 200) {
                // 安全：日志不记录完整 URL（query 中含 appsecret / js_code 等凭据）
                Log::error('MiniappApi: httpGet 请求失败 - path=' . parse_url($url, PHP_URL_PATH) . ', httpCode=' . $httpCode);
                return null;
            }

            return json_decode($response, true) ?: ['errcode' => -1, 'errmsg' => 'JSON解析失败'];
        } catch (\Exception $e) {
            Log::error('MiniappApi: httpGet 异常 - ' . $e->getMessage());
            return null;
        }
    }
}
