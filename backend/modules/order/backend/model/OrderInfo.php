<?php
declare(strict_types=1);

namespace app\modules\order\backend\model;

use think\Model;

/**
 * 订单模型
 *
 * @package app\modules\order\backend\model
 */
class OrderInfo extends Model
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'order_info';

    /**
     * 是否自动写入时间戳
     * @var bool
     */
    protected $autoWriteTimestamp = true;

    const STATUS_PENDING   = 0; // 待支付
    const STATUS_PAID      = 1; // 已支付
    const STATUS_CANCELLED = 2; // 已取消
    const STATUS_REFUNDED  = 3; // 已退款
    const STATUS_CLOSED    = 4; // 已关闭

    /**
     * 状态映射
     * @var array
     */
    public static array $statusMap = [
        self::STATUS_PENDING   => '待支付',
        self::STATUS_PAID      => '已支付',
        self::STATUS_CANCELLED => '已取消',
        self::STATUS_REFUNDED  => '已退款',
        self::STATUS_CLOSED    => '已关闭',
    ];

    /**
     * 关联订单明细
     *
     * @return \think\model\relation\HasMany
     */
    public function items(): \think\model\relation\HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * 关联支付记录
     *
     * @return \think\model\relation\HasOne
     */
    public function payment(): \think\model\relation\HasOne
    {
        return $this->hasOne(OrderPayment::class, 'order_id');
    }

    /**
     * 获取状态文本（访问器）
     *
     * @param mixed $value
     * @param array $data
     * @return string
     */
    public function getStatusTextAttr($value, array $data): string
    {
        return self::$statusMap[$data['status'] ?? 0] ?? '未知';
    }

    /**
     * 获取总金额（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getTotalAmountAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }

    /**
     * 获取实付金额（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getPayAmountAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }
}
