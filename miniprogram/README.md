# RskyCMS 微信小程序端

基于 uni-app + Vue3 + uView Pro + 无界微前端的微信小程序项目，与 RskyCMS 后端 miniapp 模块配合使用。

## 技术栈

| 技术 | 版本 | 说明 |
|------|------|------|
| uni-app | 4.66（vue3） | 跨平台框架，编译为微信小程序/H5/App |
| Vue | 3.4+ | 前端框架 |
| uView Pro | 0.6.5 | UI 组件库，80+ 组件，easycom 自动引入 |
| wujie | 1.0.x | 微前端框架，H5 端嵌入子应用 |
| Vite | 5.x | 构建工具 |
| sass | 1.63.2 | CSS 预处理器（版本锁定，不可随意升级） |

## 快速开始

### 1. 安装依赖

```bash
npm install
```

> 注意：sass 版本已锁定为 `1.63.2`，sass-loader 为 `10.4.1`，过高或过低会导致编译异常。

### 2. 配置 AppID

编辑 `src/manifest.json`，替换 `mp-weixin.appid` 为你的小程序 AppID：

```json
{
  "mp-weixin": {
    "appid": "你的小程序AppID"
  }
}
```

### 3. 配置后端 API 地址

编辑 `src/utils/api.js`，修改 `BASE_URL`：

```javascript
const BASE_URL = 'https://你的域名/api/v1/miniapp'
```

### 4. 启动开发

```bash
# H5 模式（浏览器预览，端口 5175）
npm run dev:h5

# 微信小程序模式（需微信开发者工具）
npm run dev:mp-weixin
```

### 5. 构建

```bash
# 构建 H5
npm run build:h5

# 构建微信小程序
npm run build:mp-weixin
```

## 项目结构

```
miniprogram/
├── src/                              # 源码目录
│   ├── pages/                        # 页面
│   │   ├── index/index.vue           # 首页（页面导航 + 快捷入口）
│   │   ├── pages/pages.vue           # 页面列表（展示后台配置的所有页面）
│   │   └── webview/webview.vue       # H5 容器（条件编译：小程序用 web-view，H5 用 wujie）
│   ├── components/
│   │   └── page-card/page-card.vue   # 页面卡片组件（图标 + 标题 + 类型标签）
│   ├── utils/
│   │   ├── api.js                    # 请求封装（自动携带 token、错误处理、401 重定向）
│   │   ├── auth.js                   # 登录态管理（ensureLogin/getCurrentUser/logout）
│   │   └── share.js                  # 分享消息工厂（useShareMessage）
│   ├── App.vue                       # 根组件（生命周期 + uView Pro 基础样式）
│   ├── main.js                       # 入口（createSSRApp + 注册 uView Pro）
│   ├── pages.json                    # 路由配置 + tabBar + easycom 规则
│   ├── manifest.json                 # uni-app 项目配置（AppID、平台设置）
│   ├── uni.scss                      # 全局 SCSS 变量（引入 uView Pro 主题）
│   └── index.html                    # H5 入口 HTML
├── package.json                      # 依赖管理
├── vite.config.js                    # Vite 配置（uni 插件 + 端口）
└── README.md                         # 本文件
```

## 页面说明

### 首页（pages/index/index）

小程序入口页面，展示：
- 顶部 Logo 和站点名称
- 快捷功能入口（页面列表等）
- 底部 tabBar 导航

### 页面列表（pages/pages/pages）

展示后台配置的所有启用页面，以卡片列表形式呈现。每个卡片包含：
- 页面图标
- 页面标题
- 页面类型标签（原生/单页/内容/自定义）
- 点击跳转到对应页面或 webview

### H5 容器（pages/webview/webview）

核心页面，使用条件编译实现双模式 H5 嵌入：

```vue
<!-- #ifdef H5 -->
<!-- H5 端：使用无界微前端 wujie 组件 -->
<WujieVue :url="webviewUrl" :name="appName" />
<!-- #endif -->

<!-- #ifndef H5 -->
<!-- 小程序端：使用原生 web-view 组件 -->
<web-view :src="webviewUrl" />
<!-- #endif -->
```

| 目标平台 | 嵌入方式 | 优势 |
|----------|----------|------|
| 微信小程序 | 原生 `<web-view>` | 小程序环境不支持 wujie，使用原生组件 |
| H5 浏览器 | 无界微前端（wujie） | 支持子应用 keepalive、样式隔离、更好的用户体验 |

## 工具模块

### api.js — 请求封装

基于 `uni.request` 封装，功能：
- 自动携带 JWT Token（从 `uni.getStorageSync('token')` 读取）
- 统一错误处理（code !== 0 时提示错误信息）
- 401 自动跳转登录（清除本地 token，跳转到首页触发登录流程）
- 支持 GET/POST 方法

```javascript
import { get, post } from '@/utils/api'

// GET 请求
const data = await get('/pages')

// POST 请求
const result = await post('/login', { code: 'xxx' })
```

### auth.js — 登录态管理

```javascript
import { ensureLogin, getCurrentUser, isLoggedIn, logout } from '@/utils/auth'

// 确保已登录（未登录则自动调用 wx.login）
await ensureLogin()

// 获取当前用户信息
const user = getCurrentUser()

// 检查是否已登录
if (isLoggedIn()) { ... }

// 退出登录
logout()
```

### share.js — 分享消息工厂

为页面提供 `onShareAppMessage` 的工厂函数：

```javascript
import { useShareMessage } from '@/utils/share'

// 在页面 setup 中使用
const { onShareAppMessage } = useShareMessage({
  title: '分享标题',
  path: '/pages/webview/webview?url=xxx',
  imageUrl: 'https://example.com/share.jpg'
})
```

## uView Pro 配置

### easycom 自动引入

`pages.json` 中已配置 easycom 规则，无需手动 import 组件即可直接使用：

```json
{
  "easycom": {
    "autoscan": true,
    "custom": {
      "^u-(.*)": "uview-pro/components/u-$1/u-$1.vue"
    }
  }
}
```

### 使用示例

```vue
<template>
  <u-button type="primary" @click="handleClick">按钮</u-button>
  <u-input v-model="value" placeholder="请输入" />
  <u-toast ref="uToast" />
</template>
```

### 全局样式

- `uni.scss` 引入 uView Pro 主题变量：`@import 'uview-pro/theme.scss';`
- `App.vue` 引入 uView Pro 基础样式：`@import "uview-pro/index.scss";`

## tabBar 配置

当前 tabBar 包含两个标签页：

| 标签 | 页面路径 | 图标 |
|------|---------|------|
| 首页 | pages/index/index | tab-home.png / tab-home-active.png |
| 页面 | pages/pages/pages | tab-pages.png / tab-pages-active.png |

> tabBar 图标文件需放置在 `src/static/` 目录下。当前使用占位配置，需替换为实际图标文件。

## 微信小程序发布

### 1. 构建

```bash
npm run build:mp-weixin
```

### 2. 上传

1. 打开微信开发者工具，导入 `dist/build/mp-weixin` 目录
2. 点击「上传」按钮，填写版本号和备注
3. 在微信公众平台提交审核

### 3. 业务域名配置

在微信小程序后台 > 开发管理 > 开发设置 > 业务域名中添加你的前端域名（必须 HTTPS）。

## 常见问题

### Q: sass 编译报错？

A: 确认 sass 版本为 `1.63.2`，sass-loader 为 `10.4.1`。删除 `node_modules` 后重新 `npm install`。

### Q: uView Pro 组件不显示？

A: 检查 `pages.json` 中的 easycom 配置是否正确，修改后需重启开发服务器。

### Q: web-view 页面空白？

A: 检查 URL 是否为 HTTPS，且域名已添加到微信小程序后台的业务域名列表中。

### Q: 登录失败？

A: 检查 `src/utils/api.js` 中的 `BASE_URL` 是否正确，以及后台 miniapp 模块的 AppID/AppSecret 配置是否与微信小程序后台一致。

### Q: H5 模式端口冲突？

A: 修改 `vite.config.js` 中的 `server.port` 配置，默认为 5175。
