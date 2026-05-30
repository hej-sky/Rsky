<?php

namespace app\modules\wechat\middleware;

use app\model\Config as ConfigModel;
use Closure;
use think\Request;
use think\Response;

class WechatApiCheck
{
    protected static array $apiRoutes = [
        'wechat/menu/sync',
        'wechat/material/sync',
        'wechat/material/upload',
        'wechat/scene/generate',
        'masssend/send',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->pathinfo();

        foreach (self::$apiRoutes as $route) {
            if (str_starts_with($path, $route) || $path === $route) {
                $serviceEnabled = ConfigModel::getValue('wechat_service_enabled', '0') === '1';
                $appid = ConfigModel::getValue('wechat_appid', '');
                $appsecret = ConfigModel::getValue('wechat_appsecret', '');

                if (!$serviceEnabled) {
                    return json([
                        'code' => 400,
                        'message' => '微信公众号服务未启用，请先在系统配置中启用',
                        'data' => null,
                        'type' => 'wechat_service_disabled'
                    ]);
                }

                if (empty($appid) || empty($appsecret)) {
                    return json([
                        'code' => 400,
                        'message' => '请先在微信配置中填写 AppID 和 AppSecret',
                        'data' => null,
                        'type' => 'wechat_config_missing'
                    ]);
                }

                break;
            }
        }

        return $next($request);
    }
}
