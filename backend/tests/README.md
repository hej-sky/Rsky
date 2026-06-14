# RskyCMS 后端测试说明文档

## 目录结构

```
tests/
├── bootstrap.php                          # 测试启动引导文件（PHPUnit 入口）
├── README.md                              # 本文件：完整测试说明
├── ModuleUninstallBackupTest.php          # 模块卸载备份功能集成测试
│
├── Mock/                                  # Mock 数据与桩
│   └── WechatMessageMock.php              # 微信 14 种推送消息 Mock 数据
│
├── Traits/                                # 测试辅助 Trait
│   └── DatabaseCleanerTrait.php           # 数据库清理工具
│
├── Unit/                                  # 单元测试（不依赖数据库，速度快）
│   ├── backend/
│   │   ├── controller/
│   │   │   ├── WechatControllerTest.php          # 微信控制器测试
│   │   │   └── WechatMessageControllerTest.php   # 微信消息控制器测试
│   │   └── service/
│   │       └── WechatApiRetryTest.php            # ⭐ WechatApi token 自动重试测试
│   ├── Modules/
│   │   └── Order/
│   │       ├── OrderIntegrationTest.php          # 订单系统集成测试
│   │       ├── OrderServiceTest.php              # 订单服务单元测试
│   │       └── WechatPayServiceTest.php          # 微信支付服务单元测试
│   ├── CsrfMiddlewareTest.php             # CSRF 中间件测试
│   ├── HardeningTest.php                  # 安全加固功能测试
│   └── RateLimitMiddlewareTest.php        # 频率限制中间件测试
│
├── Integration/                           # 集成测试（验证模块间协作）
│   ├── test_permission.php                # 权限细化与操作日志测试
│   └── Order/
│       ├── order_integration_test.php     # 订单到支付成功流程集成测试
│       └── order_mock_test.php            # 支付回调逻辑测试
│
└── e2e/                                   # 端到端测试（jsdom 模拟浏览器）
    ├── README.md                          # E2E 测试详细说明
    ├── package.json                       # Node.js 依赖配置
    ├── package-lock.json                  # 依赖锁定文件
    ├── debug.mjs                          # 调试工具脚本
    ├── wechat-share.test.mjs              # ⭐ 微信分享 E2E 测试（13 个测试）
    ├── wechat-page-integration.test.mjs   # ⭐ Vue CDN 页面集成测试（7 个测试）
    └── wechat-share-demo.html             # 可视化手动验证页面
```

---

## 一、单元测试（PHPUnit）

### 1.1 WechatApi Token 自动重试测试

**文件**: `Unit/backend/service/WechatApiRetryTest.php`

**测试数量**: 18 个测试，31 个断言

**覆盖内容**:

| 测试方法 | 验证内容 | 重要性 |
|---------|---------|--------|
| `testIsAccessTokenInvalidReturnsTrueFor40001` | errcode=40001（access_token 失效）应识别为 token 失效 | P0 |
| `testIsAccessTokenInvalidReturnsTrueFor40014` | errcode=40014（非法 access_token）应触发重试 | P0 |
| `testIsAccessTokenInvalidReturnsTrueFor42001` | errcode=42001（access_token 超时）应触发重试 | P0 |
| `testIsAccessTokenInvalidReturnsTrueFor41001` | errcode=41001（access_token 缺失）应触发重试 | P0 |
| `testIsAccessTokenInvalidReturnsFalseForSuccess` | errcode=0 不应触发重试 | 正确性 |
| `testIsAccessTokenInvalidReturnsFalseForOtherErrorCodes` | 40003/45009 等非 token 错误不误判 | 安全性 |
| `testCacheTtlFallsBackTo7000WhenExpiresInIsZero` | expires_in=0 回退到 7000s | 防御性 |
| `testCacheTtlFallsBackTo7000WhenExpiresInIsNegative` | expires_in 为负数回退到 7000s | 防御性 |
| `testCacheTtlFallsBackTo7000WhenExpiresInIsMissing` | expires_in 缺失回退到 7000s | 防御性 |
| `testCacheTtlNormalCalculation` | expires_in=7200 正常计算 TTL | 正确性 |
| `testCacheTtlWhenExpiresInIsSmallButPositive` | 小 expires_in 正常计算 | 边界值 |
| `testForceRefreshClearsCacheBeforeFetching` | forceRefresh=true 清空缓存并重新获取 | P0 修复 |
| `testGetAccessTokenReturnsCachedValueWithoutHittingApi` | 缓存命中时不调用 API | 性能 |
| **`testRequestRetriesOnInvalidTokenError`** | **40001 → 清缓存 → 刷新 token → 重试成功** | **核心** |
| `testRequestDoesNotRetryOnNonTokenError` | 非 token 错误不触发重试 | 正确性 |
| **`testRequestRetriesAtMostOnce`** | **只重试一次，防止无限循环** | **核心** |
| `testRequestRetainsOriginalErrorWhenTokenRefreshFails` | token 刷新失败保留原错误 | 容错性 |
| `testCacheKeyFormatIsCorrect` | 缓存 key 格式正确 | 正确性 |

**测试原理**:
1. 使用 `WechatApiStub` 子类跳过父类构造函数（避免读数据库）
2. 桩 `httpPost` / `httpGet` 拦截所有网络请求
3. 使用唯一测试 appid（`unit_test_wechat_appid_4f8e2c1a`）隔离生产缓存
4. `setUp` / `tearDown` 中清理测试缓存，避免污染

**运行方式**:
```bash
cd backend
php vendor/bin/phpunit tests/Unit/backend/service/WechatApiRetryTest.php
```

---

### 1.2 其他单元测试

| 文件 | 测试数量 | 关注点 |
|------|---------|--------|
| `Unit/CsrfMiddlewareTest.php` | - | CSRF Token 生成、验证、失效处理 |
| `Unit/HardeningTest.php` | - | 安全加固功能（HTTP 头、XSS 防护等） |
| `Unit/RateLimitMiddlewareTest.php` | - | API 频率限制（窗口、计数、拒绝策略） |
| `Unit/backend/controller/WechatControllerTest.php` | - | 微信授权回调、JSSDK 配置接口 |
| `Unit/backend/controller/WechatMessageControllerTest.php` | - | 微信消息接收、解析、回复 |

---

## 二、端到端测试（E2E - jsdom）

### 2.1 微信分享 E2E 测试

**文件**: `e2e/wechat-share.test.mjs`

**测试数量**: 13 个测试

**运行方式**:
```bash
cd backend/tests/e2e
npm install
npm test                    # 运行全部 E2E 测试
npm test:verbose            # 详细输出模式
```

**覆盖内容**:

| 序号 | 测试名称 | 验证内容 | 状态 |
|------|---------|---------|------|
| 1 | `isInWechatBrowser: UA 含 micromessenger 时返回 true` | UA 检测正确识别微信 | ✅ |
| 2 | `isInWechatBrowser: UA 不含 micromessenger 时返回 false` | 非微信 UA 正确识别 | ✅ |
| 3 | `Wechat.init 拉取 JSSDK 配置时使用 entryUrl` | 签名 URL = 入口 URL | ✅ |
| 4 | **`P0 #4 修复：SPA 路由切换后签名 URL 仍为 entryUrl`** | **history.pushState 后签名 URL 不变** | ✅ |
| 5 | `Wechat.share 触发 wx.updateAppMessageShareData 和 updateTimelineShareData` | 分享参数正确 | ✅ |
| 6 | `Wechat.share 不传参数时使用默认值` | document.title / location.href 兜底 | ✅ |
| 7 | `非微信环境下 Wechat.share 不调用 wx.update*` | 非微信环境静默跳过 | ✅ |
| 8 | `wechat-share-init.js: 读取 meta 标签 wechat-share-*` | meta 标签驱动分享 | ✅ |
| 9 | `wechat-share-init.js: setData 合并默认值 + meta + 运行时` | 三者优先级正确 | ✅ |
| 10 | `wechat-share-init.js: 运行时参数优先级高于 meta` | 运行时覆盖 meta | ✅ |
| 11 | `wechat-share-init.js: 缺省时使用默认值` | document.title / share-default.png | ✅ |
| 12 | `wechat-share-init.js: 非微信环境 setData 不调用 wx.update*` | 非微信环境不触发 | ✅ |
| 13 | **`综合场景：完整分享链路`** | **init → setData → wx.update* 端到端** | ✅ |

**测试原理**:
1. 使用 `JSDOM` 模拟浏览器环境（document、window、navigator 等）
2. 通过 `Object.defineProperty` 覆盖 `navigator.userAgent` 模拟微信 UA
3. 桩 `window.wx` 记录所有 jweixin API 调用
4. 桩 `window.fetch` 拦截 `/wechat/jssdk-config` 请求
5. 拦截 `<script>` 标签加载，模拟 jweixin 脚本加载完成
6. 使用 `vm.createContext` 创建隔离上下文，避免全局污染

---

### 2.2 Vue CDN 页面集成测试

**文件**: `e2e/wechat-page-integration.test.mjs`

**测试数量**: 7 个测试

**运行方式**:
```bash
cd backend/tests/e2e
npm test -- wechat-page-integration.test.mjs
```

**覆盖内容**:

| 序号 | 测试名称 | 验证内容 | 对应页面 |
|------|---------|---------|---------|
| 1 | `Vue CDN 页面：初始化时 Wechat.init 正确调用` | 自动初始化成功 | 全部 page/ 页面 |
| 2 | `Vue CDN 页面：内容详情加载后 setData 使用内容数据` | 内容标题/描述/封面正确注入 | content-detail.html |
| 3 | `Vue CDN 页面：无封面图时使用默认封面` | thumb 为空时兜底 | content-detail.html |
| 4 | `Vue CDN 页面：内容数据优先于 meta 默认值` | 运行时数据覆盖 meta | 全部 page/ 页面 |
| 5 | **`Vue CDN 页面：SPA 路由切换后签名 URL 仍为 entryUrl`** | **history.pushState 后签名不变** | SPA 场景 |
| 6 | `Vue CDN 页面：非微信环境下 setData 不触发 wx.update*` | 非微信环境静默跳过 | 全部 page/ 页面 |
| 7 | **`Vue CDN 页面：完整分享链路`** | **init → 内容加载 → setData → 分享** | content-detail.html |

**测试原理**:
1. 模拟 `content-detail.html` 页面的完整生命周期
2. 模拟 Vue 组件 `onMounted` → `loadDetail` → `setData` 流程
3. 验证内容数据（title、description、thumb）正确注入微信分享
4. 与 `wechat-share.test.mjs` 区别：关注"页面级集成"而非"库级单元"

---

### 2.3 可视化手动验证页面

**文件**: `e2e/wechat-share-demo.html`

这是一个**独立的 HTML 页面**，用于在真实环境中手动验证分享功能。

**打开方式**:

| 方式 | 步骤 | 适用场景 |
|------|------|---------|
| **微信开发者工具** | 导入 `wechat-share-demo.html`，自动模拟微信浏览器 | 开发调试 |
| **Chrome 浏览器** | DevTools → 设备模式 → 设置 UA 包含 `MicroMessenger` | 快速验证 |
| **真机微信** | 部署到服务器后，用微信扫码访问 | 最终确认 |

**页面功能**:
- 实时显示 UA 模拟状态（是否识别为微信）
- 手动输入分享数据（标题、描述、链接、封面）
- 一键触发 `Wechat.share()` / `RskyWechatShare.setData()`
- 实时日志显示所有 `wx.*` 调用记录
- 可视化分享卡片预览（展示最终用户看到的样子）

---

## 三、Mock 数据

### 3.1 微信消息 Mock

**文件**: `Mock/WechatMessageMock.php`

**功能**: 提供 14 种微信推送消息的 Mock 数据，用于单元测试微信消息处理逻辑。

**支持的 14 种消息类型**:
1. 文本消息（Text）
2. 图片消息（Image）
3. 语音消息（Voice）
4. 视频消息（Video）
5. 小视频消息（ShortVideo）
6. 地理位置消息（Location）
7. 链接消息（Link）
8. 关注事件（Subscribe）
9. 取消关注事件（Unsubscribe）
10. 扫码事件（Scan）
11. 上报地理位置事件（Location Event）
12. 自定义菜单事件（Menu Click）
13. 自定义菜单 View 事件（Menu View）
14. 模板消息回调事件（Template Send Job Finish）

---

## 五、运行全部测试

### 5.1 一键运行

```bash
cd backend

# 1. 运行 PHPUnit 单元测试
php vendor/bin/phpunit

# 2. 运行 E2E 测试
cd tests/e2e && npm test
```

### 5.2 指定运行

```bash
# 只运行微信相关测试
cd backend
php vendor/bin/phpunit --filter=WechatApi

# 只运行某个测试文件
php vendor/bin/phpunit tests/Unit/backend/service/WechatApiRetryTest.php

# 只运行某个 E2E 测试文件
cd tests/e2e
npm test -- wechat-share.test.mjs
npm test -- wechat-page-integration.test.mjs
```

### 5.3 运行集成测试

```bash
cd backend

# 运行全部集成测试
php vendor/bin/phpunit --testsuite=Integration

# 运行订单集成测试
php vendor/bin/phpunit tests/Integration/Order/

# 运行单个集成测试文件
php vendor/bin/phpunit tests/Integration/Order/order_integration_test.php
php vendor/bin/phpunit tests/Integration/Order/order_mock_test.php
php vendor/bin/phpunit tests/Integration/test_permission.php
```

### 5.4 运行结果示例

**PHPUnit**:
```
PHPUnit 11.5.55 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.31
Configuration: D:\gitee\rsky-cms\backend\phpunit.xml

..................                                                18 / 18 (100%)

Time: 00:00.130, Memory: 10.00 MB

OK (18 tests, 31 assertions)
```

**E2E (jsdom)**:
```
✔ isInWechatBrowser: UA 含 micromessenger 时返回 true (68.7ms)
✔ isInWechatBrowser: UA 不含 micromessenger 时返回 false (8.4ms)
✔ Wechat.init 拉取 JSSDK 配置时使用 entryUrl (34.4ms)
✔ P0 #4 修复：SPA 路由切换后签名 URL 仍为 entryUrl (61.4ms)
✔ Wechat.share 触发 wx.updateAppMessageShareData 和 updateTimelineShareData (93.3ms)
✔ Wechat.share 不传参数时使用 document.title 和 location.href 作为默认值 (93.2ms)
✔ 非微信环境下 Wechat.share 不调用 wx.update* (92.9ms)
✔ wechat-share-init.js: 读取 meta 标签 wechat-share-* (108.7ms)
✔ wechat-share-init.js: setData 合并默认值 + meta + 运行时（运行时优先） (93.1ms)
✔ wechat-share-init.js: 运行时参数优先级高于 meta (92.9ms)
✔ wechat-share-init.js: 缺省时使用默认值（document.title + location.href + 默认 logo） (124.2ms)
✔ wechat-share-init.js: 非微信环境 setData 不调用 wx.update* (31.4ms)

┌─────────── 微信分享预览（Vue CDN 页面） ───────────┐
│ 标题:   Vue 集成测试文章
│ 描述:   这是完整的微信分享集成测试
│ 链接:   https://test.example.com/content-detail.html?slug=integration-test
│ 封面:   https://cdn.example.com/integration-test-cover.jpg
│ 签名URL: https://test.example.com/content-detail.html?slug=integration-test
└──────────────────────────────────────────────────┘

✔ Vue CDN 页面：完整分享链路 - 从 init 到 setData 到 wx.update* (95.2ms)

ℹ tests 20
ℹ suites 0
ℹ pass 20
ℹ fail 0
```

---

## 六、测试体系概览

```
┌─────────────────────────────────────────────────────────────┐
│                     RskyCMS 测试体系                         │
├──────────────┬──────────────────────────────────────────────┤
│ 单元测试      │ WechatApiRetryTest.php（18 个测试）            │
│ (PHPUnit)    │ OrderServiceTest.php / WechatPayServiceTest.php │
│              │ 验证 access_token 过期自动重试、订单服务逻辑     │
├──────────────┼──────────────────────────────────────────────┤
│ 集成测试      │ order_integration_test.php / order_mock_test.php │
│ (PHPUnit)    │ 验证订单到支付流程、支付回调处理                  │
├──────────────┼──────────────────────────────────────────────┤
│ E2E 测试      │ wechat-share.test.mjs（13 个测试）             │
│ (jsdom)      │ 验证微信分享 API 触发、签名 URL、数据合并        │
├──────────────┼──────────────────────────────────────────────┤
│ 页面集成测试  │ wechat-page-integration.test.mjs（7 个测试）   │
│ (jsdom)      │ 模拟 Vue CDN 页面完整生命周期                    │
├──────────────┼──────────────────────────────────────────────┤
│ 手动验证      │ wechat-share-demo.html                        │
│ (浏览器)     │ 可视化调试页面                                  │
└──────────────┴──────────────────────────────────────────────┘
```

## 七、常见问题

### Q1: 测试失败 `Cache 不可用，跳过此测试`
**原因**: 测试环境 ThinkPHP Cache 未正确初始化（如没有运行 `bootstrap.php`）。
**解决**: 确保运行 `php vendor/bin/phpunit` 而非直接 `php WechatApiRetryTest.php`。

### Q2: E2E 测试报 `Cannot find module 'jsdom'`
**原因**: 未安装 E2E 测试依赖。
**解决**: `cd backend/tests/e2e && npm install`

### Q3: 如何添加新的测试用例？
- **后端逻辑** → 添加到 `Unit/` 目录下，使用 PHPUnit
- **前端交互** → 添加到 `e2e/` 目录下，使用 jsdom + node:test
- **新页面分享** → 添加到 `wechat-page-integration.test.mjs`

### Q4: 如何调试 E2E 测试？
1. 在测试文件中添加 `console.log()` 打印中间状态
2. 运行 `npm test` 查看输出
3. 使用 `debug.mjs` 进行快速原型调试
