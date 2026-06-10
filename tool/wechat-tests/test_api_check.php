<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/admin/v1/auth/login');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['username'=>'admin','password'=>'admin123']));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$resp = curl_exec($ch);
$data = json_decode($resp, true);
$token = $data['data']['token'] ?? '';
echo "Token: " . substr($token, 0, 20) . "...\n";

// 测试 subscribe
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/admin/v1/wechatautoreply/list?keyword=subscribe&page=1&limit=10');
curl_setopt($ch, CURLOPT_POST, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, null);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token, 'Content-Type: application/json']);
$resp2 = curl_exec($ch);
echo "\nsubscribe list:\n" . $resp2 . "\n";

// 测试 default
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/admin/v1/wechatautoreply/list?keyword=default&page=1&limit=10');
$resp3 = curl_exec($ch);
echo "\ndefault list:\n" . $resp3 . "\n";

// 测试 keyword tab (不带 keyword 过滤)
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/admin/v1/wechatautoreply/list?page=1&limit=10');
$resp4 = curl_exec($ch);
echo "\nall list:\n" . $resp4 . "\n";

curl_close($ch);
