<?php
declare(strict_types=1);

namespace app\modules\order\backend\controller;

use app\modules\order\backend\model\OrderInfo as OrderInfoModel;
use app\modules\order\backend\service\OrderService;
use app\modules\order\backend\service\WechatPayService;
use app\library\ModuleConfigTrait;

/**
 * 订单管理控制器（后台）
 *
 * 提供订单列表、详情、取消、退款、统计等功能
 *
 * @package app\modules\order\backend\controller
 */
class OrderController extends \app\BaseController
{
    use ModuleConfigTrait;

    /**
     * 模型类名
     * @var string
     */
    protected string $modelName = OrderInfoModel::class;

    /**
     * 资源不存在时的提示消息
     * @var string
     */
    protected string $notFoundMessage = '订单不存在';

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
            ]
        ];
    }

    /**
     * 获取订单列表
     *
     * 支持按状态、订单号、时间范围筛选，关联查询明细和支付记录
     *
     * @return \think\Response
     */
    public function list()
    {
        $page = (int) request()->get('page', 1);
        $limit = (int) request()->get('limit', 10);
        $status = request()->get('status');
        $orderNo = request()->get('order_no');
        $startTime = request()->get('start_time');
        $endTime = request()->get('end_time');

        $query = OrderInfoModel::with(['items', 'payment']);

        // 按状态筛选
        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        // 按订单号搜索
        if ($orderNo !== null && $orderNo !== '') {
            $query->where('order_no', 'like', '%' . $orderNo . '%');
        }

        // 按时间范围筛选
        if ($startTime !== null && $startTime !== '') {
            $query->where('create_time', '>=', $startTime);
        }
        if ($endTime !== null && $endTime !== '') {
            $query->where('create_time', '<=', $endTime . ' 23:59:59');
        }

        $query->order('id', 'desc');

        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    /**
     * 获取订单详情
     *
     * 关联查询订单明细和支付记录
     *
     * @param int $id 订单ID
     * @return \think\Response
     */
    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage, ['items', 'payment']);
        return $this->success($model);
    }

    /**
     * 取消订单
     *
     * @param int $id 订单ID
     * @return \think\Response
     */
    public function cancel($id)
    {
        $order = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        if ($order->status != OrderInfoModel::STATUS_PENDING) {
            return $this->error('只有待支付订单才能取消');
        }

        $result = OrderService::cancelOrder($id);
        if ($result['code'] === 200) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    /**
     * 退款
     *
     * @param int $id 订单ID
     * @return \think\Response
     */
    public function refund($id)
    {
        $order = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        if ($order->status != OrderInfoModel::STATUS_PAID) {
            return $this->error('只有已支付订单才能退款');
        }

        // 调用微信退款接口（金额：元转分）
        $refundNo = 'RF' . date('YmdHis') . mt_rand(100000, 999999);
        $totalAmount = (int) round((float) $order->pay_amount * 100);
        $refundResult = WechatPayService::refund(
            $order->order_no,
            $refundNo,
            $totalAmount,
            $totalAmount
        );

        if ($refundResult['code'] !== 200) {
            return $this->error($refundResult['message'] ?? '退款申请失败');
        }

        // 更新订单状态为已退款
        $order->status = OrderInfoModel::STATUS_REFUNDED;
        $order->save();

        return $this->success(null, '退款成功');
    }

    /**
     * 订单统计
     *
     * @return \think\Response
     */
    public function statistics()
    {
        $data = OrderService::getStatistics();
        return $this->success($data);
    }
}
