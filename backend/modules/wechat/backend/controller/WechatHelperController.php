<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;
use app\model\Config as ConfigModel;

/**
 * 微信辅助功能控制器
 *
 * 提供API配额管理、服务器IP获取、长链转短链、健康检查等辅助功能。
 */
class WechatHelperController extends \app\BaseController
{
    /**
     * 清除API调用配额
     *
     * 当公众号接口调用达到上限时，可以调用此方法清除配额。
     */
    public function clearQuota()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->clearQuota();

            if ($result['errcode'] !== 0) {
                return $this->error('清除API配额失败: ' . $result['errmsg']);
            }

            return $this->success(null, 'API调用配额已清除');
        } catch (\Exception $e) {
            Log::error('清除API配额异常: ' . $e->getMessage());
            return $this->error('清除配额失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取微信服务器IP列表
     *
     * 返回微信回调服务器IP地址列表，可用于配置防火墙白名单。
     */
    public function getCallbackIp()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getCallbackIp();

            if ($result['errcode'] !== 0) {
                return $this->error('获取微信服务器IP失败: ' . $result['errmsg']);
            }

            $ipList = $result['data']['ip_list'] ?? [];

            return $this->success([
                'ip_list' => $ipList,
                'total' => count($ipList),
            ]);
        } catch (\Exception $e) {
            Log::error('获取微信服务器IP异常: ' . $e->getMessage());
            return $this->error('获取IP列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 长链接转短链接
     *
     * 接收参数: long_url(需要转换的长链接)
     * 返回转换后的短链接。
     */
    public function createShortUrl()
    {
        try {
            $longUrl = request()->param('long_url', '');

            if (empty($longUrl)) {
                return $this->error('long_url参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->createShortUrl($longUrl);

            if ($result['errcode'] !== 0) {
                return $this->error('长链接转短链接失败: ' . $result['errmsg']);
            }

            return $this->success([
                'short_url' => $result['data']['short_url'] ?? '',
                'long_url' => $longUrl,
            ]);
        } catch (\Exception $e) {
            Log::error('长链接转短链接异常: ' . $e->getMessage());
            return $this->error('转换失败: ' . $e->getMessage());
        }
    }

    /**
     * 微信API健康检查
     *
     * 检查项：
     * 1. access_token获取是否正常
     * 2. API调用配额状态
     * 3. 公众号配置完整性（AppID、AppSecret、Token）
     * 返回整体健康状态报告。
     */
    public function checkHealth()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $report = [
                'status' => 'healthy',
                'checks' => [],
                'timestamp' => date('Y-m-d H:i:s'),
            ];

            // 检查1：公众号配置完整性
            $configCheck = $this->checkConfig();
            $report['checks']['config'] = $configCheck;
            if ($configCheck['status'] === 'error') {
                $report['status'] = 'unhealthy';
            }

            // 检查2：access_token获取
            $tokenCheck = $this->checkAccessToken($wechatApi);
            $report['checks']['access_token'] = $tokenCheck;
            if ($tokenCheck['status'] === 'error') {
                $report['status'] = 'degraded';
            }

            // 检查3：API调用配额
            $quotaCheck = $this->checkQuota($wechatApi);
            $report['checks']['quota'] = $quotaCheck;

            return $this->success($report);
        } catch (\Exception $e) {
            Log::error('微信API健康检查异常: ' . $e->getMessage());
            return $this->error('健康检查失败: ' . $e->getMessage());
        }
    }

    /**
     * 检查公众号配置完整性
     */
    protected function checkConfig(): array
    {
        $appid = ConfigModel::getValue('wechat_appid', '');
        $appsecret = ConfigModel::getValue('wechat_appsecret', '');
        $token = ConfigModel::getValue('wechat_token', '');

        $missing = [];
        if (empty($appid)) {
            $missing[] = 'appid';
        }
        if (empty($appsecret)) {
            $missing[] = 'appsecret';
        }
        if (empty($token)) {
            $missing[] = 'token';
        }

        if (!empty($missing)) {
            return [
                'status' => 'error',
                'message' => '缺少配置项: ' . implode(', ', $missing),
                'missing_fields' => $missing,
            ];
        }

        return [
            'status' => 'ok',
            'message' => '配置完整',
        ];
    }

    /**
     * 检查access_token获取状态
     */
    protected function checkAccessToken(WechatApi $wechatApi): array
    {
        $token = $wechatApi->getAccessToken();

        if ($token) {
            return [
                'status' => 'ok',
                'message' => 'access_token获取正常',
                'token_length' => strlen($token),
            ];
        }

        return [
            'status' => 'error',
            'message' => 'access_token获取失败',
        ];
    }

    /**
     * 检查API调用配额状态
     */
    protected function checkQuota(WechatApi $wechatApi): array
    {
        $result = $wechatApi->getCallbackIp();

        if ($result['errcode'] === 0) {
            return [
                'status' => 'ok',
                'message' => 'API调用正常',
            ];
        }

        $errmsg = $result['errmsg'] ?? '未知错误';
        $status = (strpos($errmsg, 'freq') !== false || strpos($errmsg, 'quota') !== false)
            ? 'warning'
            : 'error';

        return [
            'status' => $status,
            'message' => 'API调用异常: ' . $errmsg,
        ];
    }
}
