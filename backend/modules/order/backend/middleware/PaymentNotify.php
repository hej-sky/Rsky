<?php
declare(strict_types=1);

namespace app\modules\order\backend\middleware;

use app\modules\order\backend\service\WechatPayService;
use Closure;
use think\Request;
use think\Response;

/**
 * 支付回调验签中间件
 *
 * 仅应用于支付回调路由，验证微信请求签名合法性，
 * 将验签后数据注入 $request->notifyData
 *
 * @package app\modules\order\backend\middleware
 */
class PaymentNotify
{
    /**
     * 处理请求
     *
     * @param Request $request 请求对象
     * @param Closure $next 下一个中间件
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $body = file_get_contents('php://input');

        // 调用微信支付服务验证签名
        $result = WechatPayService::verifyNotify($body);

        if ($result['code'] !== 200) {
            return json(['code' => 'FAIL', 'message' => $result['message'] ?? '签名验证失败'], 403);
        }

        // 将验签后的数据注入请求对象
        $request->notifyData = $result['data'];

        return $next($request);
    }
}
