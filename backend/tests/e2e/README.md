# 微信分享 E2E 测试

使用 **jsdom** 模拟微信浏览器环境，验证微信 JSSDK 分享功能是否正确触发。

## 目标

- 模拟 `navigator.userAgent` 为 `MicroMessenger/...`，让 `Wechat.isInWechatBrowser()` 返回 `true`
- 桩 `window.wx`（jweixin 提供的 API），记录 `updateAppMessageShareData` / `updateTimelineShareData` 等调用
- 桩 `window.fetch`，让 `/wechat/jssdk-config` 返回预置的 JSSDK 配置
- 加载 `backend/public/static/libs/wechat/wechat.js` 和 `wechat-share-init.js`
- 触发 `Wechat.share()` / `RskyWechatShare.setData()`
- 断言 `wx.*` 被调用了正确的参数

## 覆盖点

| 测试 | 验证目标 |
|------|----------|
| `isInWechatBrowser` | UA 含 `micromessenger` 时返回 `true` |
| `Wechat.init` 拉取 JSSDK 配置 | 调用 `/wechat/jssdk-config?url=<entryUrl>` |
| **P0 #4 修复：entryUrl 跟踪** | SPA 路由切换后，签名 URL 仍是入口 URL，不是 `window.location.href` |
| `Wechat.share` 触发分享 | `wx.updateAppMessageShareData` 和 `wx.updateTimelineShareData` 被以正确参数调用 |
| `Wechat.share` 默认值 | 不传参数时用 `document.title` 和 `window.location.href` 兜底 |
| `Wechat.share` 非微信环境 | UA 不含 `micromessenger` 时 `wx.update*` 不会被调用 |
| `RskyWechatShare.setData` 合并数据 | meta 标签 + 运行时参数 + 默认值 三者正确合并 |
| `RskyWechatShare.setData` 优先级 | 运行时 > meta > 默认 |
| `RskyWechatShare.init` 自动初始化 | DOMContentLoaded 时自动调用 |

## 运行

```bash
cd backend/tests/e2e
npm install      # 安装 jsdom
npm test         # 运行全部测试
```

输出示例：

```
TAP version 13
ok 1 - wechat.js: UA 含 micromessenger 时 isInWechatBrowser() 返回 true
ok 2 - wechat.js: Wechat.init 拉取 JSSDK 配置时使用 entryUrl
ok 3 - wechat.js: SPA 路由切换后签名 URL 保持为 entryUrl (P0 #4 修复)
ok 4 - wechat.js: Wechat.share 调用 wx.updateAppMessageShareData 携带正确参数
ok 5 - wechat.js: Wechat.share 调用 wx.updateTimelineShareData 携带正确参数
ok 6 - wechat.js: Wechat.share 不传参数时使用默认值
ok 7 - wechat.js: 非微信环境下 Wechat.share 不调用 wx.update*
ok 8 - wechat-share-init.js: 读取 meta 标签 wechat-share-*
ok 9 - wechat-share-init.js: setData 合并默认值 + meta + 运行时
ok 10 - wechat-share-init.js: 运行时参数优先级高于 meta
# tests 20
# pass 20
# fail 0
```

## 可视化手动验证

`wechat-share-demo.html` 是一个独立可运行的演示页。打开方式：

1. **微信开发者工具**：导入 `wechat-share-demo.html`，会自动模拟微信浏览器
2. **Chrome**：打开 DevTools → 设备模式 → 设置 UA 为 `Mozilla/5.0 ... MicroMessenger/8.0 ...`
3. **真机微信**：把这个文件部署到内网后，用微信扫描访问

页面会：
- 实时显示当前 UA 模拟状态
- 提供"调用 Wechat.share"按钮
- 弹窗展示 `wx.updateAppMessageShareData` 收到的完整参数
- 用一个虚假的"分享卡片"展示最终用户看到的标题/描述/链接/封面

## 与 PHP 单元测试的关系

| 测试 | 位置 | 工具 | 关注点 |
|------|------|------|--------|
| **PHP 单元测试** | `backend/tests/Unit/backend/service/WechatApiRetryTest.php` | PHPUnit | 后端 access_token 重试逻辑 |
| **E2E 测试（本文档）** | `backend/tests/e2e/wechat-share.test.mjs` | jsdom + node:test | 前端分享 API 触发、签名 URL、合并数据 |
| **手动测试** | `backend/tests/e2e/wechat-share-demo.html` | 浏览器 | 可视化确认分享数据 |
