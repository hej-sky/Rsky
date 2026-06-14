# 订单系统插件（Order System Plugin）

> 轻量级商品订单管理系统，支持微信支付集成

## 📋 目录

- [功能特性](#功能特性)
- [系统架构](#系统架构)
- [快速开始](#快速开始)
- [配置说明](#配置说明)
- [API 接口文档](#api-接口文档)
- [数据库设计](#数据库设计)
- [业务流程](#业务流程)
- [前端页面](#前端页面)
- [测试指南](#测试指南)
- [常见问题](#常见问题)
- [更新日志](#更新日志)

---

## 功能特性

### 核心功能

✅ **商品管理**
- 商品 CRUD（创建、读取、更新、删除）
- 商品分类管理
- 库存管理（自动扣减、防超卖）
- 商品上下架控制
- 商品排序

✅ **订单管理**
- 多商品订单创建
- 订单状态流转（待支付 → 已支付 → 已退款/已取消/已关闭）
- 订单超时自动关闭
- 订单取消与库存恢复
- 订单统计报表

✅ **支付集成**
- 微信支付 JSAPI 支付
- 微信支付 H5 支付
- 微信支付 Native 扫码支付
- 支付回调验签
- 支付记录管理
- 退款支持（需配置证书）

✅ **安全特性**
- 支付回调签名验证
- 订单金额校验
- 幂等性处理（防止重复支付）
- 事务安全（数据库事务）
- 防超卖机制（行锁 + 条件更新）

---

## 系统架构

### 目录结构

```
backend/modules/order/
├── backend/
│   ├── controller/
│   │   ├── ProductController.php      # 商品管理控制器（后台）
│   │   ├── OrderController.php        # 订单管理控制器（后台）
│   │   ├── PaymentController.php      # 支付配置控制器（后台）
│   │   └── IndexController.php        # 前台接口控制器（公开）
│   ├── model/
│   │   ├── Product.php                # 商品模型
│   │   ├── OrderInfo.php              # 订单主表模型
│   │   ├── OrderItem.php              # 订单明细模型
│   │   └── OrderPayment.php           # 支付记录模型
│   ├── service/
│   │   ├── OrderService.php           # 订单核心服务
│   │   └── WechatPayService.php       # 微信支付服务
│   ├── middleware/
│   │   └── PaymentNotify.php          # 支付回调验签中间件
│   ├── sql/
│   │   ├── install.sql                # 安装 SQL
│   │   └── uninstall.sql              # 卸载 SQL
│   └── test/
│       ├── OrderServiceTest.php       # OrderService 单元测试
│       ├── WechatPayServiceTest.php   # WechatPayService 单元测试
│       └── OrderIntegrationTest.php   # 集成测试
├── module.json                        # 模块配置文件
└── README.md                          # 本文档

admin/src/views/modules/order/
├── ProductList.vue                    # 商品管理页面
├── OrderList.vue                      # 订单管理页面
├── OrderDetail.vue                    # 订单详情页面
└── PaymentConfig.vue                  # 支付配置页面

frontend/src/views/modules/order/
└── ProductList.vue                    # 前台商品列表

backend/public/h5/order/
├── index.html                         # H5 商品列表页
├── detail.html                        # H5 商品详情页
├── order.html                         # H5 下单确认页
└── pay.html                           # H5 支付页面

backend/public/page/
└── order.html                         # PC 端商品展示和下单页面

backend/test/Mock/
├── order_mock_test.php                # Mock 测试脚本
└── order_integration_test.php         # 集成测试脚本
```

### 技术栈

**后端**
- PHP 8.2+
- ThinkPHP 8.x
- MySQL 5.7+
- 微信支付 API V2

**前端**
- Vue 3 + TypeScript
- Element Plus
- Bootstrap 5（H5 页面）
- Axios

---

## 快速开始

### 1. 安装数据库表

```bash
cd backend
mysql -h 127.0.0.1 -u root -p your_database < modules/order/backend/sql/install.sql
```

或使用 PHP 脚本：

```bash
php think migrate:run
```

### 2. 注册 PSR-4 自动加载

编辑 `backend/composer.json`，在 `autoload.psr-4` 中添加：

```json
{
    "autoload": {
        "psr-4": {
            "app\\modules\\order\\backend\\controller\\": "modules/order/backend/controller/",
            "app\\modules\\order\\backend\\model\\": "modules/order/backend/model/",
            "app\\modules\\order\\backend\\service\\": "modules/order/backend/service/",
            "app\\modules\\order\\backend\\middleware\\": "modules/order/backend/middleware/",
            "app\\modules\\order\\controller\\": "modules/order/backend/controller/",
            "app\\modules\\order\\model\\": "modules/order/backend/model/",
            "app\\modules\\order\\service\\": "modules/order/backend/service/",
            "app\\modules\\order\\middleware\\": "modules/order/backend/middleware/"
        }
    }
}
```

执行：

```bash
composer dump-autoload
```

### 3. 注册路由

编辑 `backend/route/app.php`，添加订单系统路由（参考已添加的路由代码）。

### 4. 配置微信支付

登录管理后台，进入 **订单系统 → 支付配置**，填写：

- 商户号（mch_id）
- 商户密钥（mch_key）
- 证书路径（cert_path）- 退款时需要
- 证书私钥路径（key_path）- 退款时需要
- 支付回调地址（pay_notify_url）
- 订单超时时间（order_timeout_minutes）

### 5. 访问系统

- **管理后台**：`http://your-domain.com/admin/#/module/order/product/list`
- **H5 商城**：`http://your-domain.com/h5/order/index.html`
- **PC 商城**：`http://your-domain.com/page/order.html`

---

## 配置说明

### module.json 配置

```json
{
    "code": "order",
    "name": "订单系统",
    "description": "商品管理、订单管理、微信支付一体化模块",
    "version": "1.0.0",
    "author": "RskyCMS",
    "icon": "ShoppingCart",
    "sort": 22,
    "config": {
        "frontend_domain": "http://localhost",
        "detail_path": "/h5/order/detail.html?id=",
        "mch_id": "",
        "mch_key": "",
        "cert_path": "",
        "key_path": "",
        "pay_notify_url": "",
        "order_timeout_minutes": 30
    },
    "menus": [
        {
            "name": "模块配置",
            "path": "/module/order/config",
            "component": "PaymentConfig",
            "sort": 0
        },
        {
            "name": "商品管理",
            "path": "/module/order/product/list",
            "component": "ProductList",
            "sort": 1
        },
        {
            "name": "订单管理",
            "path": "/module/order/list",
            "component": "OrderList",
            "sort": 2
        }
    ]
}
```

### 配置项说明

| 配置项 | 类型 | 默认值 | 说明 |
|--------|------|--------|------|
| frontend_domain | string | http://localhost | 前台域名 |
| detail_path | string | /h5/order/detail.html?id= | 商品详情页路径 |
| mch_id | string | - | 微信支付商户号 |
| mch_key | string | - | 商户支付密钥（32位） |
| cert_path | string | - | 商户证书绝对路径 |
| key_path | string | - | 商户证书私钥路径 |
| pay_notify_url | string | - | 支付回调地址（必须 HTTPS） |
| order_timeout_minutes | int | 30 | 订单超时时间（分钟） |

---

## API 接口文档

### 后台接口（需登录）

#### 商品管理

**获取商品列表**
```
GET /api/admin/v1/orderproduct/list
```

参数：
- `page` (int) - 页码，默认 1
- `limit` (int) - 每页数量，默认 10
- `keyword` (string) - 搜索关键词
- `category` (string) - 分类筛选
- `status` (int) - 状态筛选（1=上架，0=下架）

响应：
```json
{
    "code": 200,
    "data": {
        "list": [...],
        "total": 100
    },
    "message": "获取成功"
}
```

**创建商品**
```
POST /api/admin/v1/orderproduct/add
```

参数：
- `name` (string, 必填) - 商品名称
- `category` (string) - 分类
- `cover` (string) - 封面图
- `images` (string) - 商品图片 JSON 数组
- `description` (string) - 商品描述
- `price` (decimal, 必填) - 售价
- `original_price` (decimal) - 原价
- `stock` (int, 必填) - 库存
- `sort` (int) - 排序权重
- `status` (int) - 状态（1=上架，0=下架）

**更新商品**
```
POST /api/admin/v1/orderproduct/edit/{id}
```

**删除商品**
```
POST /api/admin/v1/orderproduct/delete/{id}
```

**更新商品状态**
```
POST /api/admin/v1/orderproduct/updateStatus/{id}
```

参数：
- `status` (int, 必填) - 状态（1=上架，0=下架）

#### 订单管理

**获取订单列表**
```
GET /api/admin/v1/order/list
```

参数：
- `page` (int) - 页码
- `limit` (int) - 每页数量
- `status` (int) - 状态筛选
- `order_no` (string) - 订单号搜索
- `start_time` (string) - 开始时间
- `end_time` (string) - 结束时间

**获取订单详情**
```
GET /api/admin/v1/order/detail/{id}
```

**取消订单**
```
POST /api/admin/v1/order/cancel/{id}
```

**退款**
```
POST /api/admin/v1/order/refund/{id}
```

**获取订单统计**
```
GET /api/admin/v1/order/statistics
```

响应：
```json
{
    "code": 200,
    "data": {
        "total_orders": 100,
        "pending_orders": 10,
        "paid_orders": 80,
        "cancelled_orders": 5,
        "refunded_orders": 3,
        "closed_orders": 2,
        "total_paid_amount": 50000.00,
        "today_orders": 5,
        "today_amount": 2500.00
    },
    "message": "获取统计成功"
}
```

### 前台接口（公开）

**获取商品列表**
```
GET /api/v1/orderindex/products
```

参数：
- `page` (int) - 页码
- `limit` (int) - 每页数量
- `category` (string) - 分类筛选

**获取商品详情**
```
GET /api/v1/orderindex/product/{id}
```

**创建订单**
```
POST /api/v1/orderindex/create
```

参数：
```json
{
    "items": [
        {"product_id": 1, "quantity": 2},
        {"product_id": 3, "quantity": 1}
    ],
    "contact_name": "张三",
    "contact_phone": "13800138000",
    "contact_address": "北京市朝阳区xxx"
}
```

响应：
```json
{
    "code": 200,
    "data": {
        "order_id": 1,
        "order_no": "20260614143025123456",
        "total_amount": 299.00
    },
    "message": "订单创建成功"
}
```

**发起支付**
```
POST /api/v1/orderindex/pay/{id}
```

参数：
```json
{
    "pay_method": "jsapi",  // jsapi|h5|native
    "openid": "oXXXX"       // JSAPI 支付必填
}
```

JSAPI 响应：
```json
{
    "code": 200,
    "data": {
        "pay_params": {
            "appId": "wx...",
            "timeStamp": "1234567890",
            "nonceStr": "xxx",
            "package": "prepay_id=xxx",
            "signType": "MD5",
            "paySign": "xxx"
        }
    },
    "message": "下单成功"
}
```

H5 响应：
```json
{
    "code": 200,
    "data": {
        "mweb_url": "https://wx.tenpay.com/cgi-bin/mmpayweb-bin/checkmweb?..."
    },
    "message": "下单成功"
}
```

Native 响应：
```json
{
    "code": 200,
    "data": {
        "code_url": "weixin://wxpay/bizpayurl?..."
    },
    "message": "下单成功"
}
```

**查询支付状态**
```
GET /api/v1/orderindex/status/{id}
```

响应：
```json
{
    "code": 200,
    "data": {
        "order_id": 1,
        "order_no": "20260614143025123456",
        "status": 1,
        "status_text": "已支付"
    },
    "message": "获取成功"
}
```

### 支付回调接口

**微信支付回调**
```
POST /order/index/notify
```

请求体（XML）：
```xml
<xml>
    <return_code>SUCCESS</return_code>
    <result_code>SUCCESS</result_code>
    <out_trade_no>20260614143025123456</out_trade_no>
    <transaction_id>4200001234567890</transaction_id>
    <total_fee>29900</total_fee>
    <sign>xxx</sign>
</xml>
```

响应（成功）：
```json
{
    "code": "SUCCESS",
    "message": "成功"
}
```

响应（失败）：
```json
{
    "code": "FAIL",
    "message": "支付金额不一致"
}
```

---

## 数据库设计

### 表结构

#### 1. order_product（商品表）

| 字段 | 类型 | 说明 |
|------|------|------|
| id | int | 主键 |
| name | varchar(200) | 商品名称 |
| category | varchar(50) | 分类 |
| cover | varchar(500) | 封面图 |
| images | text | 商品图片 JSON 数组 |
| description | text | 商品描述 |
| price | decimal(10,2) | 售价 |
| original_price | decimal(10,2) | 原价 |
| stock | int | 库存数量 |
| sold | int | 已售数量 |
| sort | int | 排序权重 |
| status | tinyint(1) | 状态（1=上架，0=下架） |
| create_time | datetime | 创建时间 |
| update_time | datetime | 更新时间 |

#### 2. order_info（订单主表）

| 字段 | 类型 | 说明 |
|------|------|------|
| id | int | 主键 |
| order_no | varchar(32) | 订单号（唯一） |
| user_id | int | 用户 ID |
| openid | varchar(64) | 微信 openid |
| total_amount | decimal(10,2) | 订单总金额 |
| pay_amount | decimal(10,2) | 实付金额 |
| status | tinyint | 订单状态 |
| pay_time | datetime | 支付时间 |
| cancel_time | datetime | 取消时间 |
| remark | varchar(500) | 备注 |
| contact_name | varchar(50) | 联系人姓名 |
| contact_phone | varchar(20) | 联系电话 |
| contact_address | varchar(255) | 联系地址 |
| create_time | datetime | 创建时间 |
| update_time | datetime | 更新时间 |

**订单状态**
- 0 - 待支付
- 1 - 已支付
- 2 - 已取消
- 3 - 已退款
- 4 - 已关闭

#### 3. order_item（订单明细表）

| 字段 | 类型 | 说明 |
|------|------|------|
| id | int | 主键 |
| order_id | int | 订单 ID |
| product_id | int | 商品 ID |
| product_name | varchar(200) | 商品名称（快照） |
| product_cover | varchar(500) | 商品封面（快照） |
| price | decimal(10,2) | 单价（快照） |
| quantity | int | 数量 |
| subtotal | decimal(10,2) | 小计 |
| create_time | datetime | 创建时间 |

#### 4. order_payment（支付记录表）

| 字段 | 类型 | 说明 |
|------|------|------|
| id | int | 主键 |
| order_id | int | 订单 ID |
| order_no | varchar(32) | 订单号 |
| transaction_id | varchar(64) | 微信支付流水号 |
| pay_method | varchar(20) | 支付方式（jsapi/h5/native） |
| pay_amount | decimal(10,2) | 支付金额 |
| status | tinyint | 支付状态 |
| pay_time | datetime | 支付成功时间 |
| callback_data | text | 回调原始数据 |
| create_time | datetime | 创建时间 |
| update_time | datetime | 更新时间 |

**支付状态**
- 0 - 待支付
- 1 - 成功
- 2 - 失败
- 3 - 已退款

### 索引设计

```sql
-- order_product
INDEX status (status)
INDEX category (category)

-- order_info
UNIQUE INDEX order_no (order_no)
INDEX user_id (user_id)
INDEX openid (openid)
INDEX status (status)
INDEX create_time (create_time)

-- order_item
INDEX order_id (order_id)
INDEX product_id (product_id)

-- order_payment
INDEX order_id (order_id)
INDEX order_no (order_no)
INDEX transaction_id (transaction_id)
INDEX status (status)
```

---

## 业务流程

### 订单创建流程

```
用户选择商品
    ↓
设置购买数量
    ↓
填写联系信息
    ↓
提交订单
    ↓
OrderService::createOrder()
    ├─ 校验商品列表非空
    ├─ 开启事务
    ├─ 遍历商品：
    │   ├─ 加行锁查询商品 lock(true)
    │   ├─ 校验商品存在
    │   ├─ 校验商品上架状态
    │   ├─ 校验库存充足
    │   ├─ 计算小计 = price × quantity
    │   └─ 累加总金额
    ├─ 生成唯一订单号（20位）
    ├─ 创建订单主记录
    ├─ 创建订单明细（含商品快照）
    ├─ 扣减库存（条件更新防超卖）
    └─ 提交事务
    ↓
返回订单信息
```

### 支付流程

```
用户发起支付
    ↓
WechatPayService::unifiedOrder()
    ├─ 构造统一下单参数
    ├─ 生成签名
    ├─ 发送请求到微信
    └─ 解析响应
    ↓
返回支付参数
    ├─ JSAPI: pay_params
    ├─ H5: mweb_url
    └─ Native: code_url
    ↓
用户完成支付
    ↓
微信发送回调
    ↓
PaymentNotify 中间件
    ├─ 读取原始请求体
    ├─ 验证签名
    └─ 注入验签数据
    ↓
OrderService::handlePaySuccess()
    ├─ 提取回调数据
    ├─ 开启事务
    ├─ 加行锁查询订单
    ├─ 幂等处理（已支付直接返回）
    ├─ 校验订单状态
    ├─ 金额校验（元转分对比）
    ├─ 更新订单状态为已支付
    ├─ 创建支付记录
    └─ 提交事务
    ↓
返回成功响应
```

### 订单状态流转

```
待支付(0)
    ├─ 用户支付 → 已支付(1)
    ├─ 用户取消 → 已取消(2)
    └─ 超时关闭 → 已关闭(4)

已支付(1)
    └─ 申请退款 → 已退款(3)
```

---

## 前端页面

### 管理后台（Admin）

#### ProductList.vue - 商品管理

功能：
- 商品列表展示（表格）
- 搜索筛选（关键词、分类、状态）
- 新增商品（弹窗表单）
- 编辑商品
- 上下架切换
- 删除商品

#### OrderList.vue - 订单管理

功能：
- 订单统计卡片（今日订单、今日金额、待支付、总金额）
- 订单列表展示
- 状态标签（不同颜色）
- 搜索筛选（订单号、状态、日期范围）
- 取消订单（待支付时显示）
- 退款（已支付时显示）

#### OrderDetail.vue - 订单详情

功能：
- 订单信息展示
- 商品列表展示
- 联系人信息
- 支付信息
- 操作按钮（取消、退款）

#### PaymentConfig.vue - 支付配置

功能：
- 商户号配置
- 支付密钥配置
- 证书路径配置
- 回调地址配置
- 超时时间配置

### 前台 H5 页面

#### index.html - 商品列表页

功能：
- 2列商品卡片网格
- 滚动加载更多
- 点击跳转详情页

#### detail.html - 商品详情页

功能：
- 商品大图展示
- 价格信息（原价划线）
- 库存显示
- 数量选择器
- 立即购买按钮

#### order.html - 下单确认页

功能：
- 商品信息确认
- 联系信息表单
- 金额汇总
- 提交订单

#### pay.html - 支付页面

功能：
- 支付方式选择（JSAPI/H5/Native）
- 二维码展示（Native）
- 支付状态轮询
- 支付成功提示

### PC 端页面

#### order.html - PC 端商城

功能：
- 商品网格卡片
- 商品详情弹窗
- 购物车功能
- 下单流程
- 支付功能

---

## 测试指南

### 单元测试

**OrderService 测试**
```bash
cd backend
php vendor/bin/phpunit modules/order/backend/test/OrderServiceTest.php
```

测试用例：
- ✅ 生成订单号（长度、格式、唯一性）
- ✅ 创建订单（成功、空商品、商品不存在、已下架、库存不足、多商品）
- ✅ 处理支付成功（成功、订单不存在、订单号为空、幂等处理、金额不一致、状态异常）
- ✅ 取消订单（成功、订单不存在、非待支付状态）
- ✅ 关闭超时订单
- ✅ 获取订单统计

**WechatPayService 测试**
```bash
php vendor/bin/phpunit modules/order/backend/test/WechatPayServiceTest.php
```

测试用例：
- ✅ 生成随机字符串
- ✅ 数组转 XML
- ✅ XML 转数组
- ✅ 生成签名
- ✅ 验证签名
- ✅ 构建 JSAPI 支付参数

### 集成测试

```bash
php test/Mock/order_integration_test.php
```

测试场景：
1. 完整下单到支付流程（14个步骤）
2. 多商品订单
3. 订单取消流程
4. 订单超时关闭
5. 签名验证

### Mock 测试

```bash
php test/Mock/order_mock_test.php
```

测试用例（23个）：
- 创建测试商品
- 创建订单
- 支付回调处理
- 订单状态更新
- 支付记录创建
- 幂等处理
- 金额不一致拦截
- 签名验证
- XML 转换
- 订单号唯一性
- 订单统计
- 库存扣减防超卖

---

## 常见问题

### Q1: 支付回调收不到通知？

**排查步骤：**
1. 检查回调地址是否可外网访问
2. 检查服务器防火墙是否放行 443/80 端口
3. 检查 Nginx 是否正确转发 POST 请求
4. 检查回调地址是否配置了 HTTPS
5. 检查微信商户平台是否配置了正确的支付授权目录
6. 查看后端日志：`runtime/log/` 目录

### Q2: 订单创建失败，提示"库存不足"？

**原因：**
- 商品库存不足
- 并发下单导致库存扣减失败

**解决方案：**
- 增加商品库存
- 减少购买数量
- 重试下单

### Q3: 支付失败，提示"JSAPI 支付需要 openid"？

**原因：**
- JSAPI 支付必须传 openid

**解决方案：**
- 前端通过微信授权获取用户 openid
- 或使用 H5 支付或 Native 支付

### Q4: 退款失败，提示"退款需要配置证书"？

**原因：**
- 退款需要商户证书

**解决方案：**
1. 登录微信商户平台
2. 下载商户证书
3. 上传证书到服务器
4. 在支付配置中填写证书路径

### Q5: 超时订单未自动关闭？

**排查步骤：**
1. 检查定时任务是否配置：`crontab -l`
2. 手动执行测试：`php think order:close-timeout`
3. 检查超时时间配置是否正确
4. 查看后端日志是否有异常

**配置定时任务：**
```bash
# 每5分钟执行一次
*/5 * * * * cd /path/to/backend && php think order:close-timeout
```

### Q6: 如何与现有微信模块共用 AppID？

**说明：**
- 订单模块的支付配置独立管理商户号和密钥
- AppID 自动从微信模块配置读取
- 无需重复配置 AppID

### Q7: 如何扩展商品字段？

**步骤：**
1. 在 `order_product` 表添加字段
2. 在 `ProductController::add/edit` 的 `Request::only()` 白名单中添加新字段名
3. 在前端表单中添加对应字段

### Q8: 如何修改订单号生成规则？

**说明：**
- 修改 `OrderService::generateOrderNo()` 方法
- 当前规则：14位时间戳 + 6位随机数 = 20位
- 注意保持唯一性，建议长度不超过32位

---

## 更新日志

### v1.0.0 (2026-06-14)

**新增功能：**
- ✅ 商品管理（CRUD、上下架、分类）
- ✅ 订单管理（创建、支付、取消、退款）
- ✅ 微信支付集成（JSAPI、H5、Native）
- ✅ 支付回调验签
- ✅ 订单超时自动关闭
- ✅ 订单统计报表
- ✅ 管理后台页面
- ✅ 前台 H5 页面
- ✅ PC 端商城页面
- ✅ 单元测试（40个测试用例）
- ✅ 集成测试（5个测试场景）
- ✅ Mock 测试（23个测试用例）

**修复问题：**
- ✅ 修复 `pay_time` 字段类型错误（time() → date()）
- ✅ 修复 `pay_method` 字段名错误（pay_type → pay_method）

**技术改进：**
- ✅ 使用行锁防超卖
- ✅ 使用事务保证数据一致性
- ✅ 使用幂等处理防止重复支付
- ✅ 使用条件更新防止超卖
- ✅ 使用快照机制保证订单历史准确性

---

## 许可证

MIT License

---

## 联系方式

如有问题或建议，请联系开发团队。
