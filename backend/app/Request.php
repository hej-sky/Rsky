<?php
namespace app;

use think\facade\Config;

// 应用请求对象类
class Request extends \think\Request
{
    /**
     * 获取路由配置
     * @param string|null $name 配置名称
     * @return mixed
     */
    public function config(?string $name = null)
    {
        $routeConfig = Config::get('route');
        if (is_null($name)) {
            return $routeConfig;
        }
        return $routeConfig[$name] ?? null;
    }
}
