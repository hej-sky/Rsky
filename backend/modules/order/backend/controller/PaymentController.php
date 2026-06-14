<?php
declare(strict_types=1);

namespace app\modules\order\backend\controller;

use app\modules\order\backend\model\OrderPayment as OrderPaymentModel;
use app\library\ModuleConfigTrait;

/**
 * 支付配置控制器（后台）
 *
 * 提供支付配置读写、支付记录查询等功能
 *
 * @package app\modules\order\backend\controller
 */
class PaymentController extends \app\BaseController
{
    use ModuleConfigTrait;

    /**
     * 构造方法
     *
     * @param \think\App $app 应用实例
     */
    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'order';
        $this->defaultConfig = [
            'name'        => '订单系统',
            'description' => '商品管理、订单管理、微信支付一体化模块',
            'version'     => '1.0.0',
            'author'      => 'RskyCMS',
            'icon'        => 'ShoppingCart',
            'sort'        => 22,
            'config'      => [
                'frontend_domain' => 'http://localhost',
                'detail_path' => '/h5/order/detail.html?id=',
                'mch_id' => '',
                'mch_key' => '',
                'cert_path' => '',
                'key_path' => '',
                'pay_notify_url' => '',
                'order_timeout_minutes' => 30,
            ]
        ];
    }

    /**
     * 支付记录列表
     *
     * @return \think\Response
     */
    public function paymentList()
    {
        $page = (int) request()->get('page', 1);
        $limit = (int) request()->get('limit', 10);
        $status = request()->get('status');
        $orderNo = request()->get('order_no');

        $query = OrderPaymentModel::order('id', 'desc');

        // 按支付状态筛选
        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        // 按订单号搜索
        if ($orderNo !== null && $orderNo !== '') {
            $query->where('order_no', 'like', '%' . $orderNo . '%');
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }
}
