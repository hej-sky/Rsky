<?php
declare(strict_types=1);

namespace app\modules\order\backend\service;

use app\modules\order\backend\model\OrderInfo;
use app\modules\order\backend\model\OrderItem;
use app\modules\order\backend\model\OrderPayment;
use app\modules\order\backend\model\Product;
use think\facade\Db;
use think\facade\Log;

/**
 * 订单服务
 *
 * 核心订单业务逻辑，包含创建订单、支付回调、取消订单、关闭超时订单、统计等
 *
 * @package app\modules\order\backend\service
 */
class OrderService
{
    /**
     * 生成唯一订单号
     *
     * 格式：年月日时分秒 + 6位随机数，共20位
     *
     * @return string
     */
    public static function generateOrderNo(): string
    {
        return date('YmdHis') . str_pad((string) mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * 创建订单
     *
     * 事务处理：创建订单主记录 + 明细 + 扣库存
     *
     * @param array   $items   商品列表，每项含 product_id 和 quantity
     * @param int     $userId  用户ID
     * @param string  $openid  微信openid
     * @param array   $contact 联系信息
     * @return array  ['code' => int, 'data' => array, 'message' => string]
     */
    public static function createOrder(array $items, int $userId, string $openid, array $contact): array
    {
        if (empty($items)) {
            return ['code' => 400, 'data' => [], 'message' => '商品列表不能为空'];
        }

        Db::startTrans();
        try {
            $totalAmount = 0;
            $orderItems = [];

            // 校验商品并计算金额
            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $quantity  = (int) ($item['quantity'] ?? 0);

                if ($productId <= 0 || $quantity <= 0) {
                    Db::rollback();
                    return ['code' => 400, 'data' => [], 'message' => '商品参数错误'];
                }

                $product = Product::where('id', $productId)->lock(true)->find();
                if (!$product) {
                    Db::rollback();
                    return ['code' => 400, 'data' => [], 'message' => '商品不存在(ID:' . $productId . ')'];
                }

                if ($product->status != 1) {
                    Db::rollback();
                    return ['code' => 400, 'data' => [], 'message' => '商品已下架(' . $product->name . ')'];
                }

                if ($product->stock < $quantity) {
                    Db::rollback();
                    return ['code' => 400, 'data' => [], 'message' => '库存不足(' . $product->name . ')'];
                }

                $subtotal = round((float) $product->price * $quantity, 2);
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'product_id'    => $productId,
                    'product_name'  => $product->name,
                    'product_cover' => $product->cover ?? '',
                    'price'         => $product->price,
                    'quantity'      => $quantity,
                    'subtotal'      => $subtotal,
                ];
            }

            $totalAmount = round($totalAmount, 2);
            $orderNo = self::generateOrderNo();

            // 创建订单主记录
            $order = OrderInfo::create([
                'order_no'     => $orderNo,
                'user_id'      => $userId,
                'openid'       => $openid,
                'contact_name' => $contact['name'] ?? '',
                'contact_phone'=> $contact['phone'] ?? '',
                'contact_address' => $contact['address'] ?? '',
                'total_amount' => $totalAmount,
                'pay_amount'   => $totalAmount,
                'status'       => OrderInfo::STATUS_PENDING,
            ]);

            // 创建订单明细
            foreach ($orderItems as $orderItem) {
                $orderItem['order_id'] = $order->id;
                OrderItem::create($orderItem);
            }

            // 扣减库存（防超卖）
            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $quantity  = (int) ($item['quantity'] ?? 0);
                $product = Product::find($productId);
                if (!$product->decStock($quantity)) {
                    Db::rollback();
                    return ['code' => 400, 'data' => [], 'message' => '库存扣减失败，请重试'];
                }
            }

            Db::commit();

            Log::info('[OrderService] 创建订单成功: ' . $orderNo);

            return [
                'code'    => 200,
                'data'    => [
                    'order_id'  => $order->id,
                    'order_no'  => $orderNo,
                    'total_amount' => $totalAmount,
                ],
                'message' => '订单创建成功',
            ];
        } catch (\Exception $e) {
            Db::rollback();
            Log::error('[OrderService] 创建订单异常: ' . $e->getMessage());
            return ['code' => 500, 'data' => [], 'message' => '订单创建失败: ' . $e->getMessage()];
        }
    }

    /**
     * 处理支付成功回调
     *
     * 验证金额、更新订单状态、记录支付流水
     *
     * @param array $notifyData 回调数据，含 out_trade_no、total_fee、transaction_id 等
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function handlePaySuccess(array $notifyData): array
    {
        $orderNo = $notifyData['out_trade_no'] ?? '';
        $totalFee = (int) ($notifyData['total_fee'] ?? 0); // 微信回调金额单位为分
        $transactionId = $notifyData['transaction_id'] ?? '';

        if (empty($orderNo)) {
            return ['code' => 400, 'data' => [], 'message' => '订单号不能为空'];
        }

        Db::startTrans();
        try {
            $order = OrderInfo::where('order_no', $orderNo)->lock(true)->find();
            if (!$order) {
                Db::rollback();
                Log::warning('[OrderService] 支付回调订单不存在: ' . $orderNo);
                return ['code' => 400, 'data' => [], 'message' => '订单不存在'];
            }

            // 幂等处理：已支付订单直接返回成功
            if ($order->status == OrderInfo::STATUS_PAID) {
                Db::commit();
                return ['code' => 200, 'data' => [], 'message' => '订单已处理'];
            }

            // 校验订单状态
            if ($order->status != OrderInfo::STATUS_PENDING) {
                Db::rollback();
                return ['code' => 400, 'data' => [], 'message' => '订单状态异常，当前状态: ' . (OrderInfo::$statusMap[$order->status] ?? '未知')];
            }

            // 验证金额一致性（数据库存元，回调为分）
            $orderAmountFen = (int) round((float) $order->pay_amount * 100);
            if ($orderAmountFen !== $totalFee) {
                Db::rollback();
                Log::error('[OrderService] 支付金额不一致: 订单=' . $orderAmountFen . '分, 回调=' . $totalFee . '分, 订单号=' . $orderNo);
                return ['code' => 400, 'data' => [], 'message' => '支付金额不一致'];
            }

            // 更新订单状态
            $order->status = OrderInfo::STATUS_PAID;
            $order->pay_time = date('Y-m-d H:i:s');
            $order->save();

            // 记录支付流水（必须包含 order_no 字段）
            OrderPayment::create([
                'order_id'       => $order->id,
                'order_no'       => $orderNo,
                'transaction_id' => $transactionId,
                'pay_amount'     => $order->pay_amount,
                'pay_method'     => 'wechat',
                'status'         => OrderPayment::STATUS_SUCCESS,
                'pay_time'       => date('Y-m-d H:i:s'),
            ]);

            Db::commit();

            Log::info('[OrderService] 支付成功: ' . $orderNo . ', 交易号: ' . $transactionId);

            return ['code' => 200, 'data' => [], 'message' => '支付处理成功'];
        } catch (\Exception $e) {
            Db::rollback();
            Log::error('[OrderService] 支付回调处理异常: ' . $e->getMessage());
            return ['code' => 500, 'data' => [], 'message' => '支付处理失败: ' . $e->getMessage()];
        }
    }

    /**
     * 取消订单
     *
     * 仅待支付订单可取消，取消后恢复库存
     *
     * @param int $orderId 订单ID
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function cancelOrder(int $orderId): array
    {
        Db::startTrans();
        try {
            $order = OrderInfo::where('id', $orderId)->lock(true)->find();
            if (!$order) {
                Db::rollback();
                return ['code' => 400, 'data' => [], 'message' => '订单不存在'];
            }

            if ($order->status != OrderInfo::STATUS_PENDING) {
                Db::rollback();
                return ['code' => 400, 'data' => [], 'message' => '仅待支付订单可取消'];
            }

            // 恢复库存
            $items = OrderItem::where('order_id', $orderId)->select();
            foreach ($items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->where('id', $product->id)
                        ->inc('stock', $item->quantity)
                        ->dec('sold', $item->quantity)
                        ->update();
                }
            }

            // 更新订单状态
            $order->status = OrderInfo::STATUS_CANCELLED;
            $order->save();

            Db::commit();

            Log::info('[OrderService] 订单取消成功: ' . $order->order_no);

            return ['code' => 200, 'data' => [], 'message' => '订单已取消'];
        } catch (\Exception $e) {
            Db::rollback();
            Log::error('[OrderService] 取消订单异常: ' . $e->getMessage());
            return ['code' => 500, 'data' => [], 'message' => '取消订单失败: ' . $e->getMessage()];
        }
    }

    /**
     * 关闭超时订单
     *
     * 将超过指定时间仍未支付的订单关闭，并恢复库存
     *
     * @param int $timeoutMinutes 超时时间（分钟），默认30分钟
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function closeTimeoutOrders(int $timeoutMinutes = 30): array
    {
        $timeoutTime = date('Y-m-d H:i:s', time() - $timeoutMinutes * 60);
        $closedCount = 0;

        Db::startTrans();
        try {
            // 查询超时未支付订单
            $orders = OrderInfo::where('status', OrderInfo::STATUS_PENDING)
                ->where('create_time', '<=', $timeoutTime)
                ->lock(true)
                ->select();

            foreach ($orders as $order) {
                // 恢复库存
                $items = OrderItem::where('order_id', $order->id)->select();
                foreach ($items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->where('id', $product->id)
                            ->inc('stock', $item->quantity)
                            ->dec('sold', $item->quantity)
                            ->update();
                    }
                }

                // 关闭订单
                $order->status = OrderInfo::STATUS_CLOSED;
                $order->save();
                $closedCount++;
            }

            Db::commit();

            if ($closedCount > 0) {
                Log::info('[OrderService] 关闭超时订单: ' . $closedCount . '条');
            }

            return [
                'code'    => 200,
                'data'    => ['closed_count' => $closedCount],
                'message' => '关闭超时订单完成',
            ];
        } catch (\Exception $e) {
            Db::rollback();
            Log::error('[OrderService] 关闭超时订单异常: ' . $e->getMessage());
            return ['code' => 500, 'data' => [], 'message' => '关闭超时订单失败: ' . $e->getMessage()];
        }
    }

    /**
     * 获取订单统计
     *
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function getStatistics(): array
    {
        try {
            $totalOrders   = OrderInfo::count();
            $pendingOrders = OrderInfo::where('status', OrderInfo::STATUS_PENDING)->count();
            $paidOrders    = OrderInfo::where('status', OrderInfo::STATUS_PAID)->count();
            $cancelledOrders = OrderInfo::where('status', OrderInfo::STATUS_CANCELLED)->count();
            $refundedOrders  = OrderInfo::where('status', OrderInfo::STATUS_REFUNDED)->count();
            $closedOrders    = OrderInfo::where('status', OrderInfo::STATUS_CLOSED)->count();

            // 已支付订单总金额
            $totalPaidAmount = OrderInfo::where('status', OrderInfo::STATUS_PAID)
                ->sum('pay_amount');
            $totalPaidAmount = round((float) $totalPaidAmount, 2);

            // 今日数据
            $todayStart = strtotime(date('Y-m-d'));
            $todayOrders = OrderInfo::where('create_time', '>=', date('Y-m-d H:i:s', $todayStart))->count();
            $todayAmount = OrderInfo::where('status', OrderInfo::STATUS_PAID)
                ->where('pay_time', '>=', date('Y-m-d H:i:s', $todayStart))
                ->sum('pay_amount');
            $todayAmount = round((float) $todayAmount, 2);

            return [
                'code'    => 200,
                'data'    => [
                    'total_orders'     => $totalOrders,
                    'pending_orders'   => $pendingOrders,
                    'paid_orders'      => $paidOrders,
                    'cancelled_orders' => $cancelledOrders,
                    'refunded_orders'  => $refundedOrders,
                    'closed_orders'    => $closedOrders,
                    'total_paid_amount'=> $totalPaidAmount,
                    'today_orders'     => $todayOrders,
                    'today_amount'     => $todayAmount,
                ],
                'message' => '获取统计成功',
            ];
        } catch (\Exception $e) {
            Log::error('[OrderService] 获取统计异常: ' . $e->getMessage());
            return ['code' => 500, 'data' => [], 'message' => '获取统计失败: ' . $e->getMessage()];
        }
    }
}
