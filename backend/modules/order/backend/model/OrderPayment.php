<?php
declare(strict_types=1);

namespace app\modules\order\backend\model;

use think\Model;

/**
 * 订单支付记录模型
 *
 * @package app\modules\order\backend\model
 */
class OrderPayment extends Model
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'order_payment';

    /**
     * 是否自动写入时间戳
     * @var bool
     */
    protected $autoWriteTimestamp = true;

    const STATUS_PENDING  = 0; // 待支付
    const STATUS_SUCCESS  = 1; // 成功
    const STATUS_FAILED   = 2; // 失败
    const STATUS_REFUNDED = 3; // 已退款

    /**
     * 状态映射
     * @var array
     */
    public static array $statusMap = [
        self::STATUS_PENDING  => '待支付',
        self::STATUS_SUCCESS  => '成功',
        self::STATUS_FAILED   => '失败',
        self::STATUS_REFUNDED => '已退款',
    ];

    /**
     * 关联订单
     *
     * @return \think\model\relation\BelongsTo
     */
    public function order(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(OrderInfo::class, 'order_id');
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
     * 获取支付金额（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getPayAmountAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }
}
