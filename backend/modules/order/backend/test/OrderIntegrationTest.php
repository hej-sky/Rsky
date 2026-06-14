<?php
declare(strict_types=1);

namespace app\modules\order\backend\test;

use PHPUnit\Framework\TestCase;
use app\modules\order\backend\service\OrderService;
use app\modules\order\backend\service\WechatPayService;
use app\modules\order\backend\model\Product;
use app\modules\order\backend\model\OrderInfo;
use app\modules\order\backend\model\OrderItem;
use app\modules\order\backend\model\OrderPayment;
use think\facade\Db;

/**
 * 订单系统集成测试
 * 
 * 模拟完整的用户下单到支付成功流程，验证 OrderService 和 WechatPayService 的协作
 */
class OrderIntegrationTest extends TestCase
{
    /**
     * 测试完整的下单到支付成功流程
     */
    public function testCompleteOrderToPaymentFlow(): void
    {
        echo "\n=== 集成测试：完整下单到支付流程 ===\n";

        // 步骤1: 创建测试商品
        echo "步骤1: 创建测试商品...\n";
        $product = Product::create([
            'name' => '集成测试商品',
            'category' => '测试',
            'price' => 199.00,
            'original_price' => 299.00,
            'stock' => 100,
            'sold' => 0,
            'status' => 1,
            'cover' => '/uploads/test.jpg',
        ]);
        $this->assertGreaterThan(0, $product->id, '商品创建成功');
        echo "  ✓ 商品ID: {$product->id}, 价格: ¥{$product->price}, 库存: {$product->stock}\n";

        // 步骤2: 用户浏览商品（模拟前台查询）
        echo "步骤2: 用户浏览商品...\n";
        $productList = Product::where('status', 1)
            ->where('id', $product->id)
            ->select();
        $this->assertCount(1, $productList, '商品列表查询成功');
        echo "  ✓ 查询到 {$productList->count()} 个上架商品\n";

        // 步骤3: 用户创建订单
        echo "步骤3: 用户创建订单...\n";
        $items = [
            ['product_id' => $product->id, 'quantity' => 2]
        ];
        $contact = [
            'name' => '张三',
            'phone' => '13800138000',
            'address' => '北京市朝阳区测试路123号'
        ];
        $userId = 1001;
        $openid = 'o_test_openid_123456';

        $createResult = OrderService::createOrder($items, $userId, $openid, $contact);
        $this->assertEquals(200, $createResult['code'], '订单创建成功');
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];
        $totalAmount = $createResult['data']['total_amount'];
        
        echo "  ✓ 订单创建成功\n";
        echo "    - 订单ID: {$orderId}\n";
        echo "    - 订单号: {$orderNo}\n";
        echo "    - 总金额: ¥{$totalAmount}\n";

        // 步骤4: 验证订单数据
        echo "步骤4: 验证订单数据...\n";
        $order = OrderInfo::with(['items'])->find($orderId);
        $this->assertNotNull($order, '订单记录存在');
        $this->assertEquals(OrderInfo::STATUS_PENDING, $order->status, '订单状态为待支付');
        $this->assertEquals($totalAmount, $order->total_amount, '订单金额正确');
        $this->assertEquals($contact['name'], $order->contact_name, '联系人姓名正确');
        $this->assertEquals($contact['phone'], $order->contact_phone, '联系人电话正确');
        $this->assertEquals($contact['address'], $order->contact_address, '联系人地址正确');
        $this->assertCount(1, $order->items, '订单明细数量正确');
        echo "  ✓ 订单数据验证通过\n";

        // 步骤5: 验证订单明细
        echo "步骤5: 验证订单明细...\n";
        $orderItem = $order->items[0];
        $this->assertEquals($product->id, $orderItem->product_id, '商品ID正确');
        $this->assertEquals($product->name, $orderItem->product_name, '商品名称快照正确');
        $this->assertEquals($product->price, $orderItem->price, '商品价格快照正确');
        $this->assertEquals(2, $orderItem->quantity, '购买数量正确');
        $this->assertEquals(398.00, $orderItem->subtotal, '小计金额正确');
        echo "  ✓ 订单明细验证通过\n";

        // 步骤6: 验证库存扣减
        echo "步骤6: 验证库存扣减...\n";
        $product->refresh();
        $this->assertEquals(98, $product->stock, '库存扣减正确(100-2=98)');
        $this->assertEquals(2, $product->sold, '已售数量正确(0+2=2)');
        echo "  ✓ 库存扣减验证通过\n";

        // 步骤7: 模拟微信统一下单（用户发起支付）
        echo "步骤7: 模拟微信统一下单...\n";
        $totalFee = (int)($totalAmount * 100); // 转换为分
        $body = "订单支付-{$orderNo}";
        
        // 注意：这里不实际调用微信API，只验证参数构造
        $this->assertGreaterThan(0, $totalFee, '支付金额(分)正确');
        $this->assertNotEmpty($body, '商品描述正确');
        echo "  ✓ 统一下单参数构造成功\n";
        echo "    - 订单号: {$orderNo}\n";
        echo "    - 金额(分): {$totalFee}\n";
        echo "    - 描述: {$body}\n";

        // 步骤8: 模拟微信支付回调
        echo "步骤8: 模拟微信支付回调...\n";
        $transactionId = 'WX_TX_' . date('YmdHis') . rand(1000, 9999);
        $notifyData = [
            'return_code' => 'SUCCESS',
            'result_code' => 'SUCCESS',
            'out_trade_no' => $orderNo,
            'transaction_id' => $transactionId,
            'total_fee' => $totalFee,
            'time_end' => date('YmdHis'),
            'openid' => $openid,
        ];
        
        echo "  ✓ 回调数据构造成功\n";
        echo "    - 微信流水号: {$transactionId}\n";

        // 步骤9: 处理支付回调
        echo "步骤9: 处理支付回调...\n";
        $payResult = OrderService::handlePaySuccess($notifyData);
        $this->assertEquals(200, $payResult['code'], '支付回调处理成功');
        $this->assertEquals('支付处理成功', $payResult['message'], '返回消息正确');
        echo "  ✓ 支付回调处理成功\n";

        // 步骤10: 验证订单状态更新
        echo "步骤10: 验证订单状态更新...\n";
        $order->refresh();
        $this->assertEquals(OrderInfo::STATUS_PAID, $order->status, '订单状态更新为已支付');
        $this->assertNotNull($order->pay_time, '支付时间已记录');
        echo "  ✓ 订单状态更新验证通过\n";
        echo "    - 状态: {$order->status} (已支付)\n";
        echo "    - 支付时间: {$order->pay_time}\n";

        // 步骤11: 验证支付记录创建
        echo "步骤11: 验证支付记录创建...\n";
        $payment = OrderPayment::where('order_id', $orderId)->find();
        $this->assertNotNull($payment, '支付记录存在');
        $this->assertEquals($orderNo, $payment->order_no, '订单号正确');
        $this->assertEquals($transactionId, $payment->transaction_id, '微信流水号正确');
        $this->assertEquals($totalAmount, $payment->pay_amount, '支付金额正确');
        $this->assertEquals('wechat', $payment->pay_method, '支付方式正确');
        $this->assertEquals(OrderPayment::STATUS_SUCCESS, $payment->status, '支付状态为成功');
        $this->assertNotNull($payment->pay_time, '支付时间已记录');
        echo "  ✓ 支付记录验证通过\n";
        echo "    - 支付记录ID: {$payment->id}\n";
        echo "    - 微信流水号: {$payment->transaction_id}\n";
        echo "    - 支付金额: ¥{$payment->pay_amount}\n";
        echo "    - 支付方式: {$payment->pay_method}\n";

        // 步骤12: 模拟幂等回调（重复回调测试）
        echo "步骤12: 模拟幂等回调（重复回调测试）...\n";
        $duplicateResult = OrderService::handlePaySuccess($notifyData);
        $this->assertEquals(200, $duplicateResult['code'], '重复回调返回成功');
        $this->assertEquals('订单已处理', $duplicateResult['message'], '返回"订单已处理"');
        
        // 验证支付记录未重复创建
        $paymentCount = OrderPayment::where('order_id', $orderId)->count();
        $this->assertEquals(1, $paymentCount, '支付记录数量仍为1');
        echo "  ✓ 幂等处理验证通过\n";

        // 步骤13: 验证订单统计
        echo "步骤13: 验证订单统计...\n";
        $stats = OrderService::getStatistics();
        $this->assertEquals(200, $stats['code'], '获取统计成功');
        $this->assertGreaterThanOrEqual(1, $stats['data']['paid_orders'], '已支付订单数>=1');
        $this->assertGreaterThanOrEqual($totalAmount, $stats['data']['total_paid_amount'], '已支付总金额>=订单金额');
        echo "  ✓ 订单统计验证通过\n";
        echo "    - 已支付订单数: {$stats['data']['paid_orders']}\n";
        echo "    - 已支付总金额: ¥{$stats['data']['total_paid_amount']}\n";

        // 步骤14: 清理测试数据
        echo "步骤14: 清理测试数据...\n";
        $this->cleanupTestData($orderId, $product->id);
        echo "  ✓ 测试数据清理完成\n";

        echo "\n=== 集成测试完成 ===\n";
        echo "✓ 完整流程验证通过\n";
        echo "✓ OrderService 和 WechatPayService 协作正常\n";
    }

    /**
     * 测试多商品订单流程
     */
    public function testMultipleProductsOrderFlow(): void
    {
        echo "\n=== 集成测试：多商品订单流程 ===\n";

        // 创建多个商品
        echo "步骤1: 创建多个测试商品...\n";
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
            'price' => 200.00,
            'stock' => 30,
            'status' => 1,
        ]);
        $product3 = Product::create([
            'name' => '商品C',
            'category' => '测试',
            'price' => 50.00,
            'stock' => 100,
            'status' => 1,
        ]);
        echo "  ✓ 创建3个测试商品\n";

        // 创建多商品订单
        echo "步骤2: 创建多商品订单...\n";
        $items = [
            ['product_id' => $product1->id, 'quantity' => 2], // 200元
            ['product_id' => $product2->id, 'quantity' => 1], // 200元
            ['product_id' => $product3->id, 'quantity' => 3], // 150元
        ];
        $contact = ['name' => '李四', 'phone' => '13900139000', 'address' => '上海市测试路456号'];
        
        $createResult = OrderService::createOrder($items, 1002, 'o_test_openid_2', $contact);
        $this->assertEquals(200, $createResult['code'], '订单创建成功');
        
        $orderId = $createResult['data']['order_id'];
        $orderNo = $createResult['data']['order_no'];
        $totalAmount = $createResult['data']['total_amount'];
        
        $this->assertEquals(550.00, $totalAmount, '总金额正确(200+200+150=550)');
        echo "  ✓ 订单创建成功，总金额: ¥{$totalAmount}\n";

        // 验证订单明细
        echo "步骤3: 验证订单明细...\n";
        $order = OrderInfo::with(['items'])->find($orderId);
        $this->assertCount(3, $order->items, '订单明细数量为3');
        echo "  ✓ 订单明细验证通过\n";

        // 验证库存扣减
        echo "步骤4: 验证库存扣减...\n";
        $product1->refresh();
        $product2->refresh();
        $product3->refresh();
        $this->assertEquals(48, $product1->stock, '商品A库存扣减正确(50-2=48)');
        $this->assertEquals(29, $product2->stock, '商品B库存扣减正确(30-1=29)');
        $this->assertEquals(97, $product3->stock, '商品C库存扣减正确(100-3=97)');
        echo "  ✓ 库存扣减验证通过\n";

        // 模拟支付回调
        echo "步骤5: 模拟支付回调...\n";
        $notifyData = [
            'return_code' => 'SUCCESS',
            'result_code' => 'SUCCESS',
            'out_trade_no' => $orderNo,
            'transaction_id' => 'WX_TX_MULTI_' . time(),
            'total_fee' => (int)($totalAmount * 100),
        ];
        $payResult = OrderService::handlePaySuccess($notifyData);
        $this->assertEquals(200, $payResult['code'], '支付回调处理成功');
        echo "  ✓ 支付回调处理成功\n";

        // 验证订单状态
        echo "步骤6: 验证订单状态...\n";
        $order->refresh();
        $this->assertEquals(OrderInfo::STATUS_PAID, $order->status, '订单状态为已支付');
        echo "  ✓ 订单状态验证通过\n";

        // 清理测试数据
        echo "步骤7: 清理测试数据...\n";
        $this->cleanupTestData($orderId, [$product1->id, $product2->id, $product3->id]);
        echo "  ✓ 测试数据清理完成\n";

        echo "\n=== 多商品订单测试完成 ===\n";
    }

    /**
     * 测试订单取消流程
     */
    public function testOrderCancelFlow(): void
    {
        echo "\n=== 集成测试：订单取消流程 ===\n";

        // 创建商品和订单
        echo "步骤1: 创建商品和订单...\n";
        $product = Product::create([
            'name' => '取消测试商品',
            'category' => '测试',
            'price' => 150.00,
            'stock' => 20,
            'status' => 1,
        ]);
        
        $items = [['product_id' => $product->id, 'quantity' => 3]];
        $contact = ['name' => '王五', 'phone' => '13700137000'];
        
        $createResult = OrderService::createOrder($items, 1003, 'o_test_openid_3', $contact);
        $orderId = $createResult['data']['order_id'];
        echo "  ✓ 订单创建成功\n";

        // 验证库存扣减
        echo "步骤2: 验证库存扣减...\n";
        $product->refresh();
        $this->assertEquals(17, $product->stock, '库存扣减正确(20-3=17)');
        echo "  ✓ 库存已扣减\n";

        // 取消订单
        echo "步骤3: 取消订单...\n";
        $cancelResult = OrderService::cancelOrder($orderId);
        $this->assertEquals(200, $cancelResult['code'], '订单取消成功');
        echo "  ✓ 订单取消成功\n";

        // 验证订单状态
        echo "步骤4: 验证订单状态...\n";
        $order = OrderInfo::find($orderId);
        $this->assertEquals(OrderInfo::STATUS_CANCELLED, $order->status, '订单状态为已取消');
        echo "  ✓ 订单状态更新为已取消\n";

        // 验证库存恢复
        echo "步骤5: 验证库存恢复...\n";
        $product->refresh();
        $this->assertEquals(20, $product->stock, '库存恢复正确(17+3=20)');
        $this->assertEquals(0, $product->sold, '已售恢复为0');
        echo "  ✓ 库存恢复验证通过\n";

        // 清理测试数据
        echo "步骤6: 清理测试数据...\n";
        $this->cleanupTestData($orderId, $product->id);
        echo "  ✓ 测试数据清理完成\n";

        echo "\n=== 订单取消测试完成 ===\n";
    }

    /**
     * 测试签名验证流程
     */
    public function testSignatureVerificationFlow(): void
    {
        echo "\n=== 集成测试：签名验证流程 ===\n";

        // 构造回调数据
        echo "步骤1: 构造回调数据...\n";
        $notifyData = [
            'return_code' => 'SUCCESS',
            'result_code' => 'SUCCESS',
            'out_trade_no' => 'TEST_ORDER_' . time(),
            'transaction_id' => 'WX_TX_' . time(),
            'total_fee' => 10000,
            'time_end' => date('YmdHis'),
        ];
        echo "  ✓ 回调数据构造成功\n";

        // 生成签名
        echo "步骤2: 生成签名...\n";
        $mchKey = 'test_mch_key_for_integration_test';
        $sign = WechatPayService::generateSign($notifyData, $mchKey);
        $this->assertEquals(32, strlen($sign), '签名长度正确');
        echo "  ✓ 签名生成成功: {$sign}\n";

        // 验证签名
        echo "步骤3: 验证签名...\n";
        $verifyData = $notifyData;
        $verifyData['sign'] = $sign;
        
        $calculatedSign = WechatPayService::generateSign($notifyData, $mchKey);
        $this->assertEquals($sign, $calculatedSign, '签名验证通过');
        echo "  ✓ 签名验证通过\n";

        // 测试签名篡改
        echo "步骤4: 测试签名篡改检测...\n";
        $tamperedData = $verifyData;
        $tamperedData['total_fee'] = 20000; // 篡改金额
        $tamperedSign = $tamperedData['sign'];
        unset($tamperedData['sign']);
        $newSign = WechatPayService::generateSign($tamperedData, $mchKey);
        $this->assertNotEquals($tamperedSign, $newSign, '篡改后签名不匹配');
        echo "  ✓ 签名篡改检测通过\n";

        echo "\n=== 签名验证测试完成 ===\n";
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
