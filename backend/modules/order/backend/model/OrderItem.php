<?php
declare(strict_types=1);

namespace app\modules\order\backend\model;

use think\Model;

/**
 * 订单明细模型
 *
 * @package app\modules\order\backend\model
 */
class OrderItem extends Model
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'order_item';

    /**
     * 是否自动写入时间戳
     * @var bool
     */
    protected $autoWriteTimestamp = false;

    /**
     * 创建时间字段（关闭）
     * @var bool|string
     */
    protected $createTime = false;

    /**
     * 更新时间字段（关闭）
     * @var bool|string
     */
    protected $updateTime = false;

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
     * 获取单价（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getPriceAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }

    /**
     * 获取小计（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getSubtotalAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }
}
