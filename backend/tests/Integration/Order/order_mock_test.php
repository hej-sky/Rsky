<?php
/**
 * 订单系统 Mock 测试脚本
 *
 * 测试支付回调逻辑，包括：
 * 1. 正常支付回调处理
 * 2. 幂等处理（重复回调）
 * 3. 金额不一致拦截
 * 4. 订单状态验证
 *
 * 运行方式：cd backend && php tests/Integration/Order/order_mock_test.php
 */

declare(strict_types=1);

// 引导 ThinkPHP 应用
require __DIR__ . '/../../../vendor/autoload.php';

use think\App;
use app\modules\order\backend\model\Product;
use app\modules\order\backend\model\OrderInfo;
use app\modules\order\backend\model\OrderItem;
use app\modules\order\backend\model\OrderPayment;
use app\modules\order\backend\service\OrderService;
use app\modules\order\backend\service\WechatPayService;
use think\facade\Db;

// 初始化应用
$app = new App(dirname(__DIR__, 3) . '/');
$app->initialize();

echo "===========================================\n";
echo "订单系统 Mock 测试\n";
echo "===========================================\n\n";

// 测试计数器
$testPassed = 0;
$testFailed = 0;

/**
 * 辅助函数：输出测试结果
 */
function testResult(string $testName, bool $passed, string $message = '')
{
    global $testPassed, $testFailed;
    if ($passed) {
        echo "✓ {$testName}\n";
        if ($message) echo "  {$message}\n";
        $testPassed++;
    } else {
        echo "✗ {$testName}\n";
        if ($message) echo "  {$message}\n";
        $testFailed++;
    }
    echo "\n";
}

/**
 * 辅助函数：清理测试数据
 */
function cleanupTestData()
{
    echo "清理测试数据...\n";
    Db::execute("DELETE FROM order_payment WHERE order_no LIKE 'MOCK_%'");
    Db::execute("DELETE FROM order_item WHERE order_id IN (SELECT id FROM order_info WHERE order_no LIKE 'MOCK_%')");
    Db::execute("DELETE FROM order_info WHERE order_no LIKE 'MOCK_%'");
    Db::execute("DELETE FROM order_product WHERE name LIKE '测试商品%'");
    echo "清理完成\n\n";
}

// 开始测试
try {
    // 清理旧测试数据
    cleanupTestData();

    // ===========================================
    // 测试 1: 创建测试商品
    // ===========================================
    echo "【测试 1】创建测试商品\n";
    $product1 = Product::create([
        'name' => '测试商品A',
        'category' => '测试',
        'price' => 100.00,
        'original_price' => 150.00,
        'stock' => 50,
        'sold' => 0,
        'status' => 1,
    ]);

    $product2 = Product::create([
        'name' => '测试商品B',
        'category' => '测试',
        'price' => 50.00,
        'original_price' => 80.00,
        'stock' => 30,
        'sold' => 0,
        'status' => 1,
    ]);

    testResult(
        '创建测试商品',
        $product1->id > 0 && $product2->id > 0,
        "商品A ID: {$product1->id}, 商品B ID: {$product2->id}"
    );

    // ===========================================
    // 测试 2: 创建订单
    // ===========================================
    echo "【测试 2】创建订单\n";
    $orderNo = 'MOCK_' . date('YmdHis') . rand(1000, 9999);
    $totalAmount = 250.00; // 100*2 + 50*1

    $order = OrderInfo::create([
        'order_no' => $orderNo,
        'user_id' => 1,
        'openid' => 'mock_openid_123',
        'total_amount' => $totalAmount,
        'pay_amount' => $totalAmount,
        'status' => OrderInfo::STATUS_PENDING,
        'contact_name' => '测试用户',
        'contact_phone' => '13800138000',
        'contact_address' => '测试地址',
    ]);

    // 创建订单明细
    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product1->id,
        'product_name' => $product1->name,
        'product_cover' => $product1->cover,
        'price' => $product1->price,
        'quantity' => 2,
        'subtotal' => 200.00,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product2->id,
        'product_name' => $product2->name,
        'product_cover' => $product2->cover,
        'price' => $product2->price,
        'quantity' => 1,
        'subtotal' => 50.00,
    ]);

    testResult(
        '创建订单',
        $order->id > 0,
        "订单ID: {$order->id}, 订单号: {$orderNo}, 金额: {$totalAmount}元"
    );

    // ===========================================
    // 测试 3: 模拟正常支付回调
    // ===========================================
    echo "【测试 3】模拟正常支付回调\n";
    $transactionId = 'MOCK_TX_' . date('YmdHis') . rand(1000, 9999);
    $totalFee = (int) round($totalAmount * 100); // 转换为分

    $notifyData = [
        'return_code' => 'SUCCESS',
        'result_code' => 'SUCCESS',
        'out_trade_no' => $orderNo,
        'transaction_id' => $transactionId,
        'total_fee' => $totalFee,
        'time_end' => date('YmdHis'),
    ];

    $result = OrderService::handlePaySuccess($notifyData);

    testResult(
        '支付回调处理成功',
        $result['code'] === 200,
        "返回消息: {$result['message']}"
    );

    // 验证订单状态
    $orderAfterPay = OrderInfo::find($order->id);
    testResult(
        '订单状态更新为已支付',
        $orderAfterPay->status == OrderInfo::STATUS_PAID,
        "当前状态: {$orderAfterPay->status} (期望: 1)"
    );

    // 验证支付时间
    testResult(
        '支付时间已记录',
        !empty($orderAfterPay->pay_time),
        "支付时间: {$orderAfterPay->pay_time}"
    );

    // 验证支付记录
    $payment = OrderPayment::where('order_id', $order->id)->find();
    testResult(
        '支付记录已创建',
        $payment !== null && $payment->status == OrderPayment::STATUS_SUCCESS,
        "支付记录ID: {$payment->id}, 状态: {$payment->status}"
    );

    testResult(
        '支付流水号已记录',
        $payment->transaction_id === $transactionId,
        "流水号: {$payment->transaction_id}"
    );

    // ===========================================
    // 测试 4: 幂等处理（重复回调）
    // ===========================================
    echo "【测试 4】幂等处理（重复回调）\n";
    $result2 = OrderService::handlePaySuccess($notifyData);

    testResult(
        '重复回调返回成功',
        $result2['code'] === 200,
        "返回消息: {$result2['message']} (期望: 订单已处理)"
    );

    // 验证订单状态未变
    $orderAfterSecond = OrderInfo::find($order->id);
    testResult(
        '订单状态保持已支付',
        $orderAfterSecond->status == OrderInfo::STATUS_PAID,
        "当前状态: {$orderAfterSecond->status}"
    );

    // 验证支付记录未重复
    $paymentCount = OrderPayment::where('order_id', $order->id)->count();
    testResult(
        '支付记录未重复',
        $paymentCount === 1,
        "支付记录数: {$paymentCount} (期望: 1)"
    );

    // ===========================================
    // 测试 5: 金额不一致拦截
    // ===========================================
    echo "【测试 5】金额不一致拦截\n";

    // 创建新订单
    $orderNo2 = 'MOCK_' . date('YmdHis') . rand(1000, 9999);
    $order2 = OrderInfo::create([
        'order_no' => $orderNo2,
        'user_id' => 1,
        'openid' => 'mock_openid_123',
        'total_amount' => 100.00,
        'pay_amount' => 100.00,
        'status' => OrderInfo::STATUS_PENDING,
        'contact_name' => '测试用户',
        'contact_phone' => '13800138000',
    ]);

    // 模拟金额不一致的回调（订单100元，回调50元）
    $wrongNotifyData = [
        'return_code' => 'SUCCESS',
        'result_code' => 'SUCCESS',
        'out_trade_no' => $orderNo2,
        'transaction_id' => 'MOCK_WRONG_' . rand(1000, 9999),
        'total_fee' => 5000, // 50元，与订单100元不一致
    ];

    $result3 = OrderService::handlePaySuccess($wrongNotifyData);

    testResult(
        '金额不一致被拦截',
        $result3['code'] === 400,
        "返回消息: {$result3['message']} (期望: 支付金额不一致)"
    );

    // 验证订单状态未变
    $order2After = OrderInfo::find($order2->id);
    testResult(
        '订单状态保持待支付',
        $order2After->status == OrderInfo::STATUS_PENDING,
        "当前状态: {$order2After->status} (期望: 0)"
    );

    // 验证未创建支付记录
    $paymentCount2 = OrderPayment::where('order_id', $order2->id)->count();
    testResult(
        '未创建支付记录',
        $paymentCount2 === 0,
        "支付记录数: {$paymentCount2} (期望: 0)"
    );

    // ===========================================
    // 测试 6: 签名验证
    // ===========================================
    echo "【测试 6】签名验证\n";

    // 模拟签名生成
    $testParams = [
        'appid' => 'wx123456',
        'mch_id' => '1234567890',
        'nonce_str' => 'abc123',
        'out_trade_no' => 'TEST001',
        'total_fee' => 10000,
    ];

    $mchKey = 'test_mch_key_1234567890123456';
    $sign = WechatPayService::generateSign($testParams, $mchKey);

    testResult(
        '签名生成成功',
        strlen($sign) === 32 && preg_match('/^[A-F0-9]{32}$/', $sign),
        "签名: {$sign}"
    );

    // 验证签名一致性
    $sign2 = WechatPayService::generateSign($testParams, $mchKey);
    testResult(
        '签名结果一致',
        $sign === $sign2,
        "两次签名相同: {$sign}"
    );

    // ===========================================
    // 测试 7: XML 转换
    // ===========================================
    echo "【测试 7】XML 转换\n";

    $testData = [
        'return_code' => 'SUCCESS',
        'result_code' => 'SUCCESS',
        'out_trade_no' => 'TEST001',
        'total_fee' => 10000,
    ];

    // 使用反射调用 protected 方法
    $reflection = new \ReflectionClass(WechatPayService::class);
    $arrayToXmlMethod = $reflection->getMethod('arrayToXml');
    $arrayToXmlMethod->setAccessible(true);
    $xmlToArrayMethod = $reflection->getMethod('xmlToArray');
    $xmlToArrayMethod->setAccessible(true);

    $xml = $arrayToXmlMethod->invoke(null, $testData);
    $parsedData = $xmlToArrayMethod->invoke(null, $xml);

    testResult(
        '数组转XML成功',
        strpos($xml, '<xml>') !== false && strpos($xml, '<return_code>') !== false,
        "XML长度: " . strlen($xml)
    );

    testResult(
        'XML转数组成功',
        $parsedData['return_code'] === 'SUCCESS' && $parsedData['total_fee'] == 10000,
        "解析结果: return_code={$parsedData['return_code']}, total_fee={$parsedData['total_fee']}"
    );

    // ===========================================
    // 测试 8: 订单号唯一性
    // ===========================================
    echo "【测试 8】订单号唯一性\n";

    $orderNos = [];
    for ($i = 0; $i < 100; $i++) {
        $orderNos[] = OrderService::generateOrderNo();
        usleep(1000); // 1ms 延迟
    }

    $uniqueNos = array_unique($orderNos);
    testResult(
        '生成100个唯一订单号',
        count($uniqueNos) === 100,
        "唯一数: " . count($uniqueNos) . " / 100"
    );

    // ===========================================
    // 测试 9: 订单统计
    // ===========================================
    echo "【测试 9】订单统计\n";

    $stats = OrderService::getStatistics();

    testResult(
        '获取订单统计成功',
        $stats['code'] === 200,
        "返回消息: {$stats['message']}"
    );

    testResult(
        '统计数据包含必要字段',
        isset($stats['data']['total_orders']) &&
        isset($stats['data']['paid_orders']) &&
        isset($stats['data']['total_paid_amount']),
        "总订单数: {$stats['data']['total_orders']}, 已支付: {$stats['data']['paid_orders']}, 总金额: {$stats['data']['total_paid_amount']}"
    );

    // ===========================================
    // 测试 10: 库存扣减防超卖
    // ===========================================
    echo "【测试 10】库存扣减防超卖\n";

    // 创建库存为1的商品
    $lowStockProduct = Product::create([
        'name' => '测试商品C(库存1)',
        'category' => '测试',
        'price' => 10.00,
        'stock' => 1,
        'sold' => 0,
        'status' => 1,
    ]);

    // 第一次扣减成功
    $decResult1 = $lowStockProduct->decStock(1);
    testResult(
        '扣减1件库存成功',
        $decResult1 === true,
        "扣减结果: " . ($decResult1 ? '成功' : '失败')
    );

    // 刷新模型
    $lowStockProduct = Product::find($lowStockProduct->id);

    // 第二次扣减失败（库存不足）
    $decResult2 = $lowStockProduct->decStock(1);
    testResult(
        '库存不足时扣减失败',
        $decResult2 === false,
        "扣减结果: " . ($decResult2 ? '成功' : '失败') . " (期望: 失败)"
    );

    // 验证库存和已售
    $finalProduct = Product::find($lowStockProduct->id);
    testResult(
        '库存和已售数量正确',
        $finalProduct->stock == 0 && $finalProduct->sold == 1,
        "库存: {$finalProduct->stock}, 已售: {$finalProduct->sold}"
    );

    // ===========================================
    // 清理测试数据
    // ===========================================
    cleanupTestData();

    // ===========================================
    // 输出测试总结
    // ===========================================
    echo "===========================================\n";
    echo "测试总结\n";
    echo "===========================================\n";
    echo "通过: {$testPassed}\n";
    echo "失败: {$testFailed}\n";
    echo "总计: " . ($testPassed + $testFailed) . "\n";
    echo "===========================================\n";

    if ($testFailed > 0) {
        echo "\n❌ 部分测试失败，请检查代码\n";
        exit(1);
    } else {
        echo "\n✅ 所有测试通过！\n";
        exit(0);
    }

} catch (Exception $e) {
    echo "\n❌ 测试异常: " . $e->getMessage() . "\n";
    echo "文件: " . $e->getFile() . "\n";
    echo "行号: " . $e->getLine() . "\n";
    echo "堆栈:\n" . $e->getTraceAsString() . "\n";
    cleanupTestData();
    exit(1);
}
