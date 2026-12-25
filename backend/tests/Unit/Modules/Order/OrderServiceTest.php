<?php
declare(strict_types=1);

namespace app\tests\Unit\Modules\Order;

use PHPUnit\Framework\TestCase;
use app\modules\order\backend\service\OrderService;
use app\modules\order\backend\model\Product;
use app\modules\order\backend\model\OrderInfo;
use app\modules\order\backend\model\OrderItem;
use app\modules\order\backend\model\OrderPayment;
use think\facade\Db;

/**
 * OrderService 单元测试
 * 
 * 覆盖所有分支逻辑，包括成功路径和各种失败场景
 */
class OrderServiceTest extends TestCase
{
    /**
     * 测试生成订单号
     */
    public function testGenerateOrderNo(): void
    {
        $orderNo = OrderService::generateOrderNo();
        
        // 验证长度：14位时间 + 6位随机数 = 20位
        $this->assertEquals(20, strlen($orderNo), '订单号长度应为20位');
        
        // 验证格式：前14位是数字（时间戳），后6位是数字（随机数）
        $this->assertMatchesRegularExpression('/^\d{20}$/', $orderNo, '订单号应为20位数字');
        
        // 验证唯一性：生成100个订单号，检查是否有重复
        $orderNos = [];
        for ($i = 0; $i < 100; $i++) {
            $orderNos[] = OrderService::generateOrderNo();
            usleep(1000); // 1ms延迟，确保时间戳不同
        }
        $uniqueNos = array_unique($orderNos);
        $this->assertCount(100, $uniqueNos, '100个订单号应全部唯一');
    }

    /**
     * 测试创建订单 - 成功场景
     */
    public function testCreateOrderSuccess(): void
    {
        // 准备测试数据
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'original_price' => 150.00,
            'stock' => 50,
            'sold' => 0,
            'status' => 1,
        ]);

        $items = [
            ['product_id' => $product->id, 'quantity' => 2]
        ];
        $contact = [
            'name' => '测试用户',
            'phone' => '13800138000',
            'address' => '测试地址'
        ];

        // 执行创建订单
        $result = OrderService::createOrder($items, 1, 'test_openid', $contact);

        // 验证结果
        $this->assertEquals(200, $result['code'], '创建订单应返回200');
        $this->assertEquals('订单创建成功', $result['message']);
        $this->assertArrayHasKey('order_id', $result['data']);
        $this->assertArrayHasKey('order_no', $result['data']);
        $this->assertArrayHasKey('total_amount', $result['data']);
        $this->assertEquals(200.00, $result['data']['total_amount'], '总金额应为200元');

        // 验证订单记录
        $order = OrderInfo::find($result['data']['order_id']);
        $this->assertNotNull($order, '订单记录应存在');
        $this->assertEquals(OrderInfo::STATUS_PENDING, $order->status, '订单状态应为待支付');
        $this->assertEquals(200.00, $order->total_amount, '订单总金额应为200元');
        $this->assertEquals(200.00, $order->pay_amount, '实付金额应为200元');
        $this->assertEquals('测试用户', $order->contact_name);
        $this->assertEquals('13800138000', $order->contact_phone);

        // 验证订单明细
        $orderItems = OrderItem::where('order_id', $order->id)->select();
        $this->assertCount(1, $orderItems, '应有1条订单明细');
        $this->assertEquals($product->id, $orderItems[0]->product_id);
        $this->assertEquals(2, $orderItems[0]->quantity);
        $this->assertEquals(100.00, $orderItems[0]->price);
        $this->assertEquals(200.00, $orderItems[0]->subtotal);

        // 验证库存扣减
        $product->refresh();
        $this->assertEquals(48, $product->stock, '库存应扣减2件');
        $this->assertEquals(2, $product->sold, '已售应增加2件');

        // 清理测试数据
        $this->cleanupTestData($order->id, $product->id);
    }

    /**
     * 测试创建订单 - 空商品列表
     */
    public function testCreateOrderWithEmptyItems(): void
    {
        $result = OrderService::createOrder([], 1, 'test_openid', []);
        
        $this->assertEquals(400, $result['code'], '空商品列表应返回400');
        $this->assertEquals('商品列表不能为空', $result['message']);
    }

    /**
     * 测试创建订单 - 商品不存在
     */
    public function testCreateOrderWithNonExistentProduct(): void
    {
        $items = [
            ['product_id' => 99999, 'quantity' => 1]
        ];
        $contact = ['name' => '测试', 'phone' => '13800138000'];

        $result = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $this->assertEquals(400, $result['code'], '商品不存在应返回400');
        $this->assertStringContainsString('商品不存在', $result['message']);
    }

    /**
     * 测试创建订单 - 商品已下架
     */
    public function testCreateOrderWithOfflineProduct(): void
    {
        $product = Product::create([
            'name' => '已下架商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 0, // 下架状态
        ]);

        $items = [
            ['product_id' => $product->id, 'quantity' => 1]
        ];
        $contact = ['name' => '测试', 'phone' => '13800138000'];

        $result = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $this->assertEquals(400, $result['code'], '商品已下架应返回400');
        $this->assertStringContainsString('已下架', $result['message']);

        // 清理
        $product->delete();
    }

    /**
     * 测试创建订单 - 库存不足
     */
    public function testCreateOrderWithInsufficientStock(): void
    {
        $product = Product::create([
            'name' => '库存不足商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 5,
            'status' => 1,
        ]);

        $items = [
            ['product_id' => $product->id, 'quantity' => 10] // 请求10件，但只有5件
        ];
        $contact = ['name' => '测试', 'phone' => '13800138000'];

        $result = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $this->assertEquals(400, $result['code'], '库存不足应返回400');
        $this->assertStringContainsString('库存不足', $result['message']);

        // 清理
        $product->delete();
    }

    /**
     * 测试创建订单 - 多商品
     */
    public function testCreateOrderWithMultipleProducts(): void
    {
        $product1 = Product::create([
            'name' => '商品A',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $product2 = Product::create([
            'name' => '商品B',
            'category' => '测试',
            'price' => 50.00,
            'stock' => 30,
            'status' => 1,
        ]);

        $items = [
            ['product_id' => $product1->id, 'quantity' => 2],
            ['product_id' => $product2->id, 'quantity' => 3]
        ];
        $contact = ['name' => '测试', 'phone' => '13800138000', 'address' => '地址'];

        $result = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $this->assertEquals(200, $result['code'], '多商品订单应创建成功');
        $this->assertEquals(350.00, $result['data']['total_amount'], '总金额应为350元(100*2+50*3)');

        // 验证订单明细
        $order = OrderInfo::find($result['data']['order_id']);
        $orderItems = OrderItem::where('order_id', $order->id)->select();
        $this->assertCount(2, $orderItems, '应有2条订单明细');

        // 清理
        $this->cleanupTestData($order->id, [$product1->id, $product2->id]);
    }

    /**
     * 测试处理支付成功 - 成功场景
     */
    public function testHandlePaySuccessSuccess(): void
    {
        // 创建测试订单
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];
        $createResult = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];
        $totalAmount = $createResult['data']['total_amount'];

        // 模拟支付回调
        $notifyData = [
            'return_code' => 'SUCCESS',
            'result_code' => 'SUCCESS',
            'out_trade_no' => $orderNo,
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => (int)($totalAmount * 100), // 转换为分
            'time_end' => date('YmdHis'),
        ];

        $result = OrderService::handlePaySuccess($notifyData);
        
        $this->assertEquals(200, $result['code'], '支付处理应成功');
        $this->assertEquals('支付处理成功', $result['message']);

        // 验证订单状态
        $order = OrderInfo::find($orderId);
        $this->assertEquals(OrderInfo::STATUS_PAID, $order->status, '订单状态应为已支付');
        $this->assertNotNull($order->pay_time, '支付时间应已记录');

        // 验证支付记录
        $payment = OrderPayment::where('order_id', $orderId)->find();
        $this->assertNotNull($payment, '支付记录应存在');
        $this->assertEquals(OrderPayment::STATUS_SUCCESS, $payment->status, '支付状态应为成功');
        $this->assertEquals($notifyData['transaction_id'], $payment->transaction_id, '交易流水号应一致');
        $this->assertEquals($totalAmount, $payment->pay_amount, '支付金额应一致');
        $this->assertNotNull($payment->pay_time, '支付时间应已记录');

        // 清理
        $this->cleanupTestData($orderId, $product->id);
    }

    /**
     * 测试处理支付成功 - 订单不存在
     */
    public function testHandlePaySuccessWithNonExistentOrder(): void
    {
        $notifyData = [
            'out_trade_no' => 'NON_EXISTENT_ORDER_NO',
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => 10000,
        ];

        $result = OrderService::handlePaySuccess($notifyData);
        
        $this->assertEquals(400, $result['code'], '订单不存在应返回400');
        $this->assertEquals('订单不存在', $result['message']);
    }

    /**
     * 测试处理支付成功 - 订单号不能为空
     */
    public function testHandlePaySuccessWithEmptyOrderNo(): void
    {
        $notifyData = [
            'out_trade_no' => '',
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => 10000,
        ];

        $result = OrderService::handlePaySuccess($notifyData);
        
        $this->assertEquals(400, $result['code'], '订单号为空应返回400');
        $this->assertEquals('订单号不能为空', $result['message']);
    }

    /**
     * 测试处理支付成功 - 幂等处理（已支付订单）
     */
    public function testHandlePaySuccessIdempotent(): void
    {
        // 创建并支付订单
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];
        $createResult = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];
        $totalAmount = $createResult['data']['total_amount'];

        $notifyData = [
            'out_trade_no' => $orderNo,
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => (int)($totalAmount * 100),
        ];

        // 第一次支付成功处理
        $result1 = OrderService::handlePaySuccess($notifyData);
        $this->assertEquals(200, $result1['code'], '第一次支付处理应成功');

        // 第二次支付成功处理（幂等）
        $result2 = OrderService::handlePaySuccess($notifyData);
        $this->assertEquals(200, $result2['code'], '第二次支付处理应返回成功');
        $this->assertEquals('订单已处理', $result2['message'], '应返回"订单已处理"');

        // 验证订单状态未变
        $order = OrderInfo::find($orderId);
        $this->assertEquals(OrderInfo::STATUS_PAID, $order->status, '订单状态应保持已支付');

        // 验证支付记录未重复
        $paymentCount = OrderPayment::where('order_id', $orderId)->count();
        $this->assertEquals(1, $paymentCount, '支付记录应只有1条');

        // 清理
        $this->cleanupTestData($orderId, $product->id);
    }

    /**
     * 测试处理支付成功 - 金额不一致
     */
    public function testHandlePaySuccessWithAmountMismatch(): void
    {
        // 创建订单
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];
        $createResult = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];

        // 模拟金额不一致的回调（订单100元，回调50元）
        $notifyData = [
            'out_trade_no' => $orderNo,
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => 5000, // 50元，与订单100元不一致
        ];

        $result = OrderService::handlePaySuccess($notifyData);
        
        $this->assertEquals(400, $result['code'], '金额不一致应返回400');
        $this->assertEquals('支付金额不一致', $result['message']);

        // 验证订单状态未变
        $order = OrderInfo::find($orderId);
        $this->assertEquals(OrderInfo::STATUS_PENDING, $order->status, '订单状态应保持待支付');

        // 验证未创建支付记录
        $paymentCount = OrderPayment::where('order_id', $orderId)->count();
        $this->assertEquals(0, $paymentCount, '不应创建支付记录');

        // 清理
        $this->cleanupTestData($orderId, $product->id);
    }

    /**
     * 测试处理支付成功 - 订单状态异常（非待支付）
     */
    public function testHandlePaySuccessWithInvalidStatus(): void
    {
        // 创建订单
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];
        $createResult = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];
        $totalAmount = $createResult['data']['total_amount'];

        // 手动将订单状态改为已取消
        $order = OrderInfo::find($orderId);
        $order->status = OrderInfo::STATUS_CANCELLED;
        $order->save();

        // 尝试处理支付成功
        $notifyData = [
            'out_trade_no' => $orderNo,
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => (int)($totalAmount * 100),
        ];

        $result = OrderService::handlePaySuccess($notifyData);
        
        $this->assertEquals(400, $result['code'], '订单状态异常应返回400');
        $this->assertStringContainsString('订单状态异常', $result['message']);

        // 清理
        $this->cleanupTestData($orderId, $product->id);
    }

    /**
     * 测试取消订单 - 成功场景
     */
    public function testCancelOrderSuccess(): void
    {
        // 创建订单
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 2]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];
        $createResult = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $orderId = $createResult['data']['order_id'];

        // 取消订单
        $result = OrderService::cancelOrder($orderId);
        
        $this->assertEquals(200, $result['code'], '取消订单应成功');
        $this->assertEquals('订单已取消', $result['message']);

        // 验证订单状态
        $order = OrderInfo::find($orderId);
        $this->assertEquals(OrderInfo::STATUS_CANCELLED, $order->status, '订单状态应为已取消');

        // 验证库存恢复
        $product->refresh();
        $this->assertEquals(50, $product->stock, '库存应恢复');
        $this->assertEquals(0, $product->sold, '已售应恢复为0');

        // 清理
        $this->cleanupTestData($orderId, $product->id);
    }

    /**
     * 测试取消订单 - 订单不存在
     */
    public function testCancelOrderWithNonExistentOrder(): void
    {
        $result = OrderService::cancelOrder(99999);
        
        $this->assertEquals(400, $result['code'], '订单不存在应返回400');
        $this->assertEquals('订单不存在', $result['message']);
    }

    /**
     * 测试取消订单 - 非待支付状态
     */
    public function testCancelOrderWithInvalidStatus(): void
    {
        // 创建并支付订单
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 50,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];
        $createResult = OrderService::createOrder($items, 1, 'test_openid', $contact);
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];
        $totalAmount = $createResult['data']['total_amount'];

        // 先支付订单
        $notifyData = [
            'out_trade_no' => $orderNo,
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => (int)($totalAmount * 100),
        ];
        OrderService::handlePaySuccess($notifyData);

        // 尝试取消已支付订单
        $result = OrderService::cancelOrder($orderId);
        
        $this->assertEquals(400, $result['code'], '已支付订单不能取消应返回400');
        $this->assertEquals('仅待支付订单可取消', $result['message']);

        // 清理
        $this->cleanupTestData($orderId, $product->id);
    }

    /**
     * 测试关闭超时订单
     */
    public function testCloseTimeoutOrders(): void
    {
        // 创建3个订单：1个超时，2个未超时
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 100,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];

        $orderIds = [];
        try {
            // 创建订单1（手动修改创建时间为31分钟前）
            $result1 = OrderService::createOrder($items, 1, 'test_openid', $contact);
            $order1 = OrderInfo::find($result1['data']['order_id']);
            $orderIds[] = $order1->id;
            $order1->create_time = date('Y-m-d H:i:s', time() - 31 * 60);
            $order1->save();

            // 创建订单2（手动修改创建时间为29分钟前）
            $result2 = OrderService::createOrder($items, 1, 'test_openid', $contact);
            $order2 = OrderInfo::find($result2['data']['order_id']);
            $orderIds[] = $order2->id;
            $order2->create_time = date('Y-m-d H:i:s', time() - 29 * 60);
            $order2->save();

            // 创建订单3（当前时间）
            $result3 = OrderService::createOrder($items, 1, 'test_openid', $contact);
            $order3 = OrderInfo::find($result3['data']['order_id']);
            $orderIds[] = $order3->id;

            // 关闭超时订单（30分钟）
            $result = OrderService::closeTimeoutOrders(30);

            $this->assertEquals(200, $result['code'], '关闭超时订单应成功');
            $this->assertEquals(1, $result['data']['closed_count'], '应关闭1个订单');

            // 验证订单1已关闭
            $order1->refresh();
            $this->assertEquals(OrderInfo::STATUS_CLOSED, $order1->status, '订单1应已关闭');

            // 验证订单2未关闭
            $order2->refresh();
            $this->assertEquals(OrderInfo::STATUS_PENDING, $order2->status, '订单2应保持待支付');

            // 验证订单3未关闭
            $order3->refresh();
            $this->assertEquals(OrderInfo::STATUS_PENDING, $order3->status, '订单3应保持待支付');

            // 验证库存恢复（只有订单1的库存恢复：100-3+1=98）
            $product->refresh();
            $this->assertEquals(98, $product->stock, '库存应恢复1件(100-3+1=98)');
            $this->assertEquals(2, $product->sold, '已售应为2件(订单2和订单3仍在)');
        } finally {
            // 断言失败时同样清理，避免超时的待支付订单污染后续测试运行
            $this->cleanupTestData($orderIds, $product->id);
        }
    }

    /**
     * 测试获取订单统计
     */
    public function testGetStatistics(): void
    {
        // 创建测试数据
        $product = Product::create([
            'name' => '测试商品',
            'category' => '测试',
            'price' => 100.00,
            'stock' => 100,
            'status' => 1,
        ]);

        $items = [['product_id' => $product->id, 'quantity' => 1]];
        $contact = ['name' => '测试', 'phone' => '13800138000'];

        // 创建3个订单
        $result1 = OrderService::createOrder($items, 1, 'test_openid', $contact);
        $result2 = OrderService::createOrder($items, 1, 'test_openid', $contact);
        $result3 = OrderService::createOrder($items, 1, 'test_openid', $contact);

        // 支付订单1
        $orderNo1 = $result1['data']['order_no'];
        $totalAmount1 = $result1['data']['total_amount'];
        $notifyData = [
            'out_trade_no' => $orderNo1,
            'transaction_id' => 'TEST_TX_' . time(),
            'total_fee' => (int)($totalAmount1 * 100),
        ];
        OrderService::handlePaySuccess($notifyData);

        // 取消订单2
        OrderService::cancelOrder($result2['data']['order_id']);

        // 获取统计
        $result = OrderService::getStatistics();
        
        $this->assertEquals(200, $result['code'], '获取统计应成功');
        $this->assertArrayHasKey('total_orders', $result['data']);
        $this->assertArrayHasKey('pending_orders', $result['data']);
        $this->assertArrayHasKey('paid_orders', $result['data']);
        $this->assertArrayHasKey('cancelled_orders', $result['data']);
        $this->assertArrayHasKey('refunded_orders', $result['data']);
        $this->assertArrayHasKey('closed_orders', $result['data']);
        $this->assertArrayHasKey('total_paid_amount', $result['data']);
        $this->assertArrayHasKey('today_orders', $result['data']);
        $this->assertArrayHasKey('today_amount', $result['data']);

        // 验证统计数据
        $this->assertGreaterThanOrEqual(3, $result['data']['total_orders'], '总订单数应>=3');
        $this->assertGreaterThanOrEqual(1, $result['data']['pending_orders'], '待支付订单应>=1');
        $this->assertGreaterThanOrEqual(1, $result['data']['paid_orders'], '已支付订单应>=1');
        $this->assertGreaterThanOrEqual(1, $result['data']['cancelled_orders'], '已取消订单应>=1');
        $this->assertGreaterThanOrEqual(100.00, $result['data']['total_paid_amount'], '已支付总金额应>=100');

        // 清理
        $this->cleanupTestData(
            [$result1['data']['order_id'], $result2['data']['order_id'], $result3['data']['order_id']],
            $product->id
        );
    }

    /**
     * 清理测试数据
     */
    private function cleanupTestData($orderIds, $productIds): void
    {
        if (!is_array($orderIds)) {
            $orderIds = [$orderIds];
        }
        if (!is_array($productIds)) {
            $productIds = [$productIds];
        }

        foreach ($orderIds as $orderId) {
            OrderPayment::where('order_id', $orderId)->delete();
            OrderItem::where('order_id', $orderId)->delete();
            OrderInfo::where('id', $orderId)->delete();
        }

        foreach ($productIds as $productId) {
            Product::where('id', $productId)->delete();
        }
    }
}
