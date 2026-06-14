<?php
declare(strict_types=1);

namespace app\modules\order\backend\model;

use think\Model;

/**
 * 商品模型
 *
 * @package app\modules\order\backend\model
 */
class Product extends Model
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'order_product';

    /**
     * 是否自动写入时间戳
     * @var bool
     */
    protected $autoWriteTimestamp = true;

    /**
     * 库存扣减（防超卖）
     *
     * @param int $quantity 扣减数量
     * @return bool 是否扣减成功
     */
    public function decStock(int $quantity): bool
    {
        return $this->where('id', $this->id)
            ->where('stock', '>=', $quantity)
            ->dec('stock', $quantity)
            ->inc('sold', $quantity)
            ->update() > 0;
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
        return ($data['status'] ?? 0) == 1 ? '上架' : '下架';
    }

    /**
     * 获取价格（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getPriceAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }

    /**
     * 获取原价（元）（访问器）
     *
     * @param mixed $value
     * @return string
     */
    public function getOriginalPriceAttr($value): string
    {
        return $value !== null ? number_format((float) $value, 2, '.', '') : '0.00';
    }
}
