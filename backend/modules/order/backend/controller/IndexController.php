<?php
declare(strict_types=1);

namespace app\modules\order\backend\controller;

use app\modules\order\backend\model\Product as ProductModel;
use app\modules\order\backend\model\OrderInfo as OrderInfoModel;
use app\modules\order\backend\model\OrderPayment;
use app\modules\order\backend\service\OrderService;
use app\modules\order\backend\service\WechatPayService;
use app\library\ModuleConfigTrait;

/**
 * 前台公开接口控制器
 *
 * 提供前台商品展示、下单、支付、回调等功能
 *
 * @package app\modules\order\backend\controller
 */
class IndexController extends \app\BaseController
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
            ]
        ];
    }

    /**
     * 前台商品列表（仅上架的）
     *
     * @return \think\Response
     */
    public function productList()
    {
        $page = (int) request()->get('page', 1);
        $limit = (int) request()->get('limit', 10);
        $category = request()->get('category');

        $query = ProductModel::where('status', 1);

        // 按分类筛选
        if ($category !== null && $category !== '') {
            $query->where('category', $category);
        }

        $query->order('sort', 'asc')->order('id', 'desc');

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
     * 前台商品详情
     *
     * @param int $id 商品ID
     * @return \think\Response
     */
    public function productDetail($id)
    {
        $model = ProductModel::where('status', 1)->find($id);
        if (!$model) {
            return $this->error('商品不存在或已下架');
        }
        return $this->success($model);
    }

    /**
     * 创建订单
     *
     * POST 请求，参数: items数组、contact信息
     *
     * @return \think\Response
     */
    public function createOrder()
    {
        $data = request()->post();

        if (empty($data['items']) || !is_array($data['items'])) {
            return $this->error('请选择商品');
        }

        if (empty($data['contact_name'])) {
            return $this->error('请填写联系人姓名');
        }

        if (empty($data['contact_phone'])) {
            return $this->error('请填写联系电话');
        }

        // 校验商品项格式
        foreach ($data['items'] as $item) {
            if (empty($item['product_id']) || empty($item['quantity']) || $item['quantity'] < 1) {
                return $this->error('商品信息不完整');
            }
        }

        // 获取当前用户信息（如已登录）
        $userId = (int) (request()->user_id ?? 0);
        $openid = request()->openid ?? '';

        $contact = [
            'name' => $data['contact_name'],
            'phone' => $data['contact_phone'],
            'address' => $data['contact_address'] ?? '',
        ];

        try {
            $result = OrderService::createOrder($data['items'], $userId, $openid, $contact);
            if ($result['code'] !== 200) {
                return $this->error($result['message']);
            }
            return $this->success($result['data'], $result['message']);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 发起支付
     *
     * POST 请求，参数: pay_method, openid
     *
     * @param int $id 订单ID
     * @return \think\Response
     */
    public function payOrder($id)
    {
        $order = OrderInfoModel::find($id);
        if (!$order) {
            return $this->error('订单不存在');
        }

        if ($order->status != OrderInfoModel::STATUS_PENDING) {
            return $this->error('订单状态异常，无法支付');
        }

        $data = request()->post();
        $payMethod = $data['pay_method'] ?? 'jsapi';
        $openid = $data['openid'] ?? '';

        // 根据支付方式确定 trade_type
        $tradeTypeMap = [
            'jsapi'  => 'JSAPI',
            'h5'     => 'MWEB',
            'native' => 'NATIVE',
        ];
        $tradeType = $tradeTypeMap[$payMethod] ?? 'JSAPI';

        // JSAPI支付必须传openid
        if ($tradeType === 'JSAPI' && empty($openid)) {
            return $this->error('JSAPI支付需要提供openid');
        }

        // 金额转换为分（数据库存元，微信要求分）
        $amount = (int) round((float) $order->pay_amount * 100);
        $description = '订单支付-' . $order->order_no;

        $result = WechatPayService::unifiedOrder(
            $order->order_no,
            $amount,
            $description,
            $openid,
            $tradeType
        );

        if ($result['code'] !== 200) {
            return $this->error($result['message'] ?? '发起支付失败');
        }

        // 创建支付记录
        OrderPayment::create([
            'order_id' => $order->id,
            'order_no' => $order->order_no,
            'pay_method' => $payMethod,
            'pay_amount' => $order->pay_amount,
            'status' => 0,
        ]);

        return $this->success($result['data']);
    }

    /**
     * 微信支付回调（无需登录）
     *
     * POST 请求，由微信服务器调用
     *
     * @return \think\Response
     */
    public function payNotify()
    {
        // 中间件已验签，直接获取验签后的数据
        $notifyData = request()->notifyData ?? null;
        if (!$notifyData) {
            return json(['code' => 'FAIL', 'message' => '无有效回调数据']);
        }

        try {
            $result = OrderService::handlePaySuccess($notifyData);
            if ($result['code'] === 200) {
                return json(['code' => 'SUCCESS', 'message' => '成功']);
            }
            return json(['code' => 'FAIL', 'message' => $result['message'] ?? '处理失败']);
        } catch (\Exception $e) {
            return json(['code' => 'FAIL', 'message' => $e->getMessage()]);
        }
    }

    /**
     * 查询订单支付状态
     *
     * @param int $id 订单ID
     * @return \think\Response
     */
    public function orderStatus($id)
    {
        $order = OrderInfoModel::find($id);
        if (!$order) {
            return $this->error('订单不存在');
        }

        $statusMap = [
            OrderInfoModel::STATUS_PENDING => '待支付',
            OrderInfoModel::STATUS_PAID => '已支付',
            OrderInfoModel::STATUS_CANCELLED => '已取消',
            OrderInfoModel::STATUS_REFUNDED => '已退款',
            OrderInfoModel::STATUS_CLOSED => '已关闭',
        ];

        return $this->success([
            'order_id' => $order->id,
            'order_no' => $order->order_no,
            'status' => $order->status,
            'status_text' => $statusMap[$order->status] ?? '未知',
        ]);
    }
}
