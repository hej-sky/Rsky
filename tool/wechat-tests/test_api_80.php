<?php
$ch = curl_init();

// 先登录获取 token
curl_setopt($ch, CURLOPT_URL, 'http://localhost/api/admin/v1/auth/login');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['username'=>'admin','password'=>'admin123']));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$resp = curl_exec($ch);
$data = json_decode($resp, true);
$token = $data['data']['token'] ?? '';
echo "Login: " . substr($resp, 0, 200) . "\n";
echo "Token: " . ($token ? substr($token, 0, 30) . '...' : 'EMPTY') . "\n\n";

if ($token) {
    // 测试 subscribe
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/api/admin/v1/wechatautoreply/list?keyword=subscribe&page=1&limit=10');
    curl_setopt($ch, CURLOPT_POST, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, null);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    $resp2 = curl_exec($ch);
    echo "subscribe list:\n" . $resp2 . "\n\n";

    // 测试 default
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/api/admin/v1/wechatautoreply/list?keyword=default&page=1&limit=10');
    $resp3 = curl_exec($ch);
    echo "default list:\n" . $resp3 . "\n\n";

    // 测试全部
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/api/admin/v1/wechatautoreply/list?page=1&limit=10');
    $resp4 = curl_exec($ch);
    echo "all list:\n" . $resp4 . "\n";
}
