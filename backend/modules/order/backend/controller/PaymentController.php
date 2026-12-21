<?php
declare(strict_types=1);

namespace app\modules\order\backend\controller;

use app\modules\order\backend\model\OrderPayment as OrderPaymentModel;
use app\model\Config as ConfigModel;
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
                'frontend_domain' => '',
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

    /**
     * 支付配置表单键 => Config 表键映射
     *
     * Config 表键与 WechatPayService::getConfig() 读取的键保持一致，
     * 确保后台保存后支付服务能立即读到正确参数。
     */
    protected array $payConfigKeyMap = [
        // 微信支付
        'wechat_enabled'      => 'order_wechat_enabled',
        'wechat_appid'        => 'wechat_appid',            // 全局键，WechatPayService 直接读取
        'wechat_mchid'        => 'order_wechat_mch_id',
        'wechat_apikey'       => 'order_wechat_mch_key',    // V2 API 密钥
        'wechat_apiv3_key'    => 'order_wechat_apiv3_key',
        'wechat_serial_no'    => 'order_wechat_serial_no',
        'wechat_private_key'  => 'order_wechat_private_key',
        // 支付宝
        'alipay_enabled'      => 'order_alipay_enabled',
        'alipay_appid'        => 'order_alipay_appid',
        'alipay_private_key'  => 'order_alipay_private_key',
        'alipay_public_key'   => 'order_alipay_public_key',
        'alipay_sign_type'    => 'order_alipay_sign_type',
        // 通用
        'order_timeout'       => 'order_timeout_minutes',
    ];

    /**
     * 获取支付配置
     *
     * @return \think\Response
     */
    public function getPayConfig()
    {
        $keys = array_values($this->payConfigKeyMap);
        $stored = ConfigModel::getValues($keys);

        $data = [];
        foreach ($this->payConfigKeyMap as $formKey => $configKey) {
            $value = $stored[$configKey] ?? '';
            // 布尔开关：兼容历史存储的 '1'/'0'/'true'/'false'
            if (str_ends_with($formKey, '_enabled')) {
                $data[$formKey] = in_array((string) $value, ['1', 'true', 'on'], true);
            } elseif ($formKey === 'order_timeout') {
                $data[$formKey] = (int) ($value ?: 30);
            } else {
                $data[$formKey] = (string) $value;
            }
        }

        return $this->success($data);
    }

    /**
     * 保存支付配置
     *
     * 仅接受已知键，防止任意写入 Config 表
     *
     * @return \think\Response
     */
    public function savePayConfig()
    {
        $data = request()->post();
        if (empty($data) || !is_array($data)) {
            return $this->error('无有效数据');
        }

        $saved = 0;
        foreach ($this->payConfigKeyMap as $formKey => $configKey) {
            if (!array_key_exists($formKey, $data)) {
                continue;
            }
            $value = $data[$formKey];
            // 布尔开关统一存 '1'/'0'；其余强转字符串
            if (str_ends_with($formKey, '_enabled')) {
                $value = ($value === true || $value === 'true' || $value === 1 || $value === '1') ? '1' : '0';
            } else {
                $value = is_scalar($value) ? (string) $value : '';
            }
            ConfigModel::setValue('order', $configKey, $value);
            $saved++;
        }

        if ($saved === 0) {
            return $this->error('未包含任何有效配置项');
        }

        ConfigModel::clearCache();
        return $this->success(null, '配置保存成功');
    }
}
