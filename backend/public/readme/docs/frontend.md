# RskyCMS Frontend 使用文档

> 四套前台展示方案（Vue 3 SPA / Vue 3 CDN / jQuery + Bootstrap / 微信 H5）+ 独立 uni-app 小程序端 完整使用指南

---

## 一、概述

RskyCMS 前端由 **4 套** 前台展示方案组成，另有独立 uni-app 小程序端，可按部署环境、技术栈偏好与功能复杂度自由选择：

| 方案 | 目录 | 技术栈 | 构建 | 适用场景 |
| :--- | :--- | :--- | :--- | :--- |
| `app` | `backend/public/app/` | Vue 3 + TS + Vite + Element Plus + Pinia | 需要 | 生产环境、现代浏览器、复杂交互 |
| `page` | `backend/public/page/` | Vue 3 + Element Plus（CDN） | 无需 | 共享虚拟主机、无 Node 环境 |
| `page-jquery` | `backend/public/page-jquery/` | jQuery 3.7 + Bootstrap 5.3.3 | 无需 | 传统项目、保守技术栈 |
| `h5` | `backend/public/h5/` | 微信 H5 适配 + JSSDK | 无需 | 微信公众号内置浏览器 |
| `miniapp` | `miniprogram/`（uni-app 源码） | 微信小程序（uView Pro + 无界，与 Backend API 直连） | 需 HBuilderX / CLI | 独立小程序端 |

四套前台方案共用同一套后端 API（`/api/v1/...`），UI 风格、用户体系、内容模型完全一致，可单独部署也可并存。

---

## 二、环境要求

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| Node.js | >= 18.0.0（推荐 20 LTS） | 仅 `app` 方案需要 |
| npm | >= 9.0.0（或 pnpm / yarn） | 仅 `app` 方案需要 |
| 后端 API | RskyCMS Backend 已启动 | 四套方案都需要 |
| 浏览器 | Chrome 90+ / Edge 90+ / Safari 14+ / Firefox 88+ | `h5` 仅微信内置浏览器 |

> 仅 `app` 方案需要 Node.js 与构建流程；`page` / `page-jquery` / `h5` 均为纯静态 HTML + JS，可直接上传到任意 Web 服务器。

---

## 三、方案选型指南

### 3.1 `app` 方案（Vue 3 SPA）

- **入口目录**：[frontend/](file:///d:/gitee/rsky-cms/frontend/)（源码）→ 构建输出到 [backend/public/app/](file:///d:/gitee/rsky-cms/backend/public/app/)
- **技术栈**：Vue 3.5.47 + TypeScript 6.0.3 + Vite 8.4.3 + Element Plus 2.14.9 + Pinia 4.1.0 + Vue Router 5.7.1 + axios 1.22
- **特性**：自动路由、会员组权限、组件化、热更新、代码分割、首屏 Loading、骨架屏
- **何时选**：生产部署、SEO 要求不高、需要复杂交互（搜索、筛选、评论）

### 3.2 `page` 方案（Vue 3 CDN）

- **入口目录**：[backend/public/page/](file:///d:/gitee/rsky-cms/backend/public/page/)（20 个 HTML 页面）
- **技术栈**：Vue 3.5 global + Element Plus（CDN）+ Element Plus Icons
- **特性**：零构建、文件即页面、复制即用、支持 ES Module 加载
- **何时选**：共享虚拟主机、无 Node 环境、希望页面级独立部署

### 3.3 `page-jquery` 方案（jQuery + Bootstrap）

- **入口目录**：[backend/public/page-jquery/](file:///d:/gitee/rsky-cms/backend/public/page-jquery/)（19 个 HTML 页面）
- **技术栈**：jQuery 3.7.0 + Bootstrap 5.3.3 + jQuery Deferred 异步封装
- **特性**：无 SPA 框架、纯 DOM 操作、学习成本最低、兼容性极佳
- **何时选**：维护老项目、团队不熟悉 Vue、追求极致首屏速度

### 3.4 `h5` 方案（微信 H5）

- **入口目录**：[backend/public/h5/](file:///d:/gitee/rsky-cms/backend/public/h5/)
- **技术栈**：微信 JSSDK + 自定义 H5 适配层
- **特性**：OAuth 2.0 授权、JS-SDK 分享、扫码、支付等微信原生能力
- **何时选**：在微信公众号内置浏览器访问、依赖微信用户体系

### 3.5 `miniapp` 方案（微信小程序）

- **入口目录**：[backend/public/miniapp/](file:///d:/gitee/rsky-cms/backend/public/miniapp/)
- **技术栈**：微信小程序（与 Backend API 直连）
- **特性**：小程序配置管理、页面路由映射、分享统计、用户管理、Webview 嵌入 H5
- **何时选**：微信小程序场景、需要小程序全生命周期管理

> 五套方案都通过 `/api/v1/...` 与后端通信，认证使用统一的 JWT Token 体系。

---

## 四、`app` 完整 SPA 方案

### 4.1 安装依赖

```bash
cd d:\gitee\rsky-cms\frontend
npm install
```

如使用国内镜像加速：

```bash
npm config set registry https://registry.npmmirror.com
npm install
```

### 4.2 开发模式

```bash
npm run dev        # 默认开发环境（端口 5174，已配置 /api/v1 代理）
npm run dev:test   # 测试环境
```

访问 `http://localhost:5174/app/`。

### 4.3 生产构建

```bash
npm run build       # 输出到 backend/public/app/，开发模式配置
npm run build:test  # 测试环境构建
npm run build:prod  # 生产环境构建（推荐）
```

构建产物全部输出到 `backend/public/app/`，由后端统一托管。

### 4.4 环境变量

`.env.development`（开发环境）：

```env
VITE_ROUTE_PREFIX=api/v1
VITE_BASE_PATH=/app/
VITE_API_BASE_URL=http://localhost:8000/api/v1
VITE_PROXY_TARGET=http://localhost:8000
VITE_APP_ENV=development
VITE_ENABLE_ROUTE_LOG=true
VITE_ENABLE_REQUEST_LOG=true
VITE_ENABLE_DEBUG_TOOL=true
VITE_DROP_CONSOLE=false
```

`.env.production`（生产环境）：

```env
VITE_ROUTE_PREFIX=api/v1
VITE_BASE_PATH=/app/
VITE_API_BASE_URL=https://cms.rsky.cn/api/v1
VITE_PROXY_TARGET=https://cms.rsky.cn
VITE_APP_ENV=production
VITE_ENABLE_ROUTE_LOG=false
VITE_ENABLE_REQUEST_LOG=false
VITE_ENABLE_DEBUG_TOOL=false
VITE_DROP_CONSOLE=true
```

### 4.5 目录结构

```text
frontend/
├── .env.development         # 开发环境变量
├── .env.production          # 生产环境变量
├── index.html               # Vite HTML 入口
├── package.json             # 依赖与脚本
├── tsconfig.json            # TypeScript 配置
├── tsconfig.node.json
├── vite.config.ts           # Vite 构建配置（含 /api/v1 代理）
├── vitest.config.ts         # 单元测试配置
├── frontend.env
├── README.md
└── src/
    ├── api/                 # API 模块
    │   ├── content/
    │   │   └── output.ts    # 内容规则输出接口
    │   └── customapi/
    │       └── index.ts     # 万能 API 调用封装
    ├── components/
    │   └── AppLayout.vue    # 全站布局（Header / Footer / 导航 / Demo中心）
    ├── composables/
    │   └── useWechatShare.ts # 微信 JSSDK 分享组合式函数
    ├── config/
    │   └── index.ts         # 运行时配置（API baseURL 等）
    ├── router/
    │   ├── auto-routes.ts   # import.meta.glob 自动路由生成器
    │   ├── debug.ts         # 路由调试工具
    │   └── index.ts         # 路由入口（含 accessGuard、微信分享）
    ├── stores/
    │   ├── index.ts         # Pinia 初始化
    │   └── user.ts          # 用户状态（zustand-vue 实现）
    ├── tests/               # 单元测试
    │   ├── access.test.ts
    │   ├── accessGuard.test.ts
    │   ├── request.test.ts
    │   ├── router.test.ts
    │   └── wechat-share-test.html
    ├── types/
    │   └── access.ts        # AccessType / UserGroup 等类型
    ├── utils/
    │   ├── request.ts       # axios 封装（拦截器 + 401 跳转）
    │   ├── access.ts        # 权限工具函数（12 个方法）
    │   ├── accessGuard.ts   # 路由守卫：会员组权限前置检查
    │   └── tag.ts           # 标签工具
    ├── views/
    │   ├── components/
    │   │   ├── NavDropdown.vue  # 权限感知下拉导航
    │   │   └── NavSubMenu.vue   # 权限过滤的子菜单（🔒 标记）
    │   ├── modules/             # 自动路由模块目录
    │   │   ├── advert/          # 广告模块
    │   │   │   ├── AdvertList.vue
    │   │   │   ├── README.md
    │   │   │   └── demo/AdvertDemo.vue
    │   │   ├── codegen/         # 代码生成器示例
    │   │   │   └── demo/CodegenDemo.vue
    │   │   ├── content/         # 内容模块
    │   │   │   ├── ContentList.vue
    │   │   │   ├── ContentDetail.vue
    │   │   │   └── demo/ContentDemo.vue
    │   │   ├── customapi/       # 万能 API 模块
    │   │   │   ├── CustomApiDemo.vue
    │   │   │   └── demo/CustomApiAdvancedDemo.vue
    │   │   ├── demo/            # Demo 中心
    │   │   │   └── DemoIndex.vue
    │   │   ├── friendlink/      # 友情链接
    │   │   │   ├── FriendlinkList.vue
    │   │   │   └── demo/FriendlinkDemo.vue
    │   │   ├── guestbook/       # 留言板
    │   │   │   ├── Guestbook.vue
    │   │   │   └── demo/GuestbookDemo.vue
    │   │   ├── page/            # 单页
    │   │   │   ├── PageList.vue
    │   │   │   ├── PageDetail.vue
    │   │   │   └── demo/PageDemo.vue
    │   │   ├── tag/             # 标签
    │   │   │   ├── TagList.vue
    │   │   │   └── demo/TagDemo.vue
    │   │   └── wechat/          # 微信插件示例
    │   │       └── demo/WechatDemo.vue
    │   │   ├── miniapp/           # 小程序模块
    │   │   │   ├── MiniappConfig.vue
    │   │   │   ├── MiniappPage.vue
    │   │   │   ├── MiniappShare.vue
    │   │   │   ├── MiniappUser.vue
    │   │   │   ├── MiniappWebview.vue
    │   │   │   └── demo/MiniappDemo.vue
    │   ├── Home.vue             # 首页
    │   ├── Login.vue            # 登录
    │   ├── Register.vue         # 注册
    │   ├── UserCenter.vue       # 用户中心
    │   ├── NotFound.vue         # 404 页面
    │   └── RouteTest.vue        # 路由测试页（开发环境）
    ├── App.vue                  # 根组件（<router-view/>）
    ├── main.ts                  # 应用入口（注册 Vue / Pinia / Element Plus / Router）
    └── vite-env.d.ts            # Vite 环境变量类型声明
```

### 4.6 路由系统

#### 4.6.1 混合路由（手动 + 自动）

`src/router/index.ts` 合并了两类路由：

- **手动路由**（`manualRoutes`）：登录、注册、用户中心、单页/内容简写别名
- **自动路由**（`generateAutoRoutes`）：通过 `import.meta.glob('../views/**/*.vue')` 扫描生成

`src/router/auto-routes.ts` 核心实现：

- 扫描 `views/*.vue` → 根级路由（`Home.vue` → `/`，`NotFound.vue` → `/:pathMatch(.*)*`）
- 扫描 `views/modules/**/*.vue` → `/module/{code}/{component-name}` 形式路由
- 详情页（文件名含 `Detail` / `View` / `Show`）自动追加 `/:id`
- 支持 `excludeFiles` 排除已手动注册的页面
- 支持 `specialRoutes` 自定义覆盖

#### 4.6.2 命名规范

| 文件位置 | 生成路径 | 示例 |
| :--- | :--- | :--- |
| `views/Home.vue` | `/` | 首页 |
| `views/Login.vue` | `/login` | 登录（手动注册） |
| `views/Register.vue` | `/register` | 注册（手动注册） |
| `views/UserCenter.vue` | `/user` | 用户中心（手动注册） |
| `views/modules/content/ContentList.vue` | `/module/content/content-list` | 内容列表 |
| `views/modules/content/ContentDetail.vue` | `/module/content/content-detail/:id` | 内容详情（自动追加 :id） |
| `views/modules/page/PageList.vue` | `/module/page/page-list` | 单页列表 |
| `views/modules/page/PageDetail.vue` | `/module/page/page-detail/:id` | 单页详情（自动追加 :id） |
| `views/modules/guestbook/Guestbook.vue` | `/module/guestbook/guestbook` | 留言板 |

#### 4.6.3 路由别名

```ts
// src/router/index.ts
{ path: '/page/:slug',    redirect: to => `/module/page/page-detail/${to.params.slug}` }
{ path: '/content/:slug', redirect: to => `/module/content/content-detail/${to.params.slug}` }
```

#### 4.6.4 路由守卫

`accessGuard` 在 `beforeEach` 钩子中执行：

1. 内容详情页跳转前调用 `/content/:id/check-access`
2. 单页详情页跳转前调用 `/page/:id/check-access`
3. 需要登录的页面（`meta.requiresAuth`）未登录时重定向到 `/login`
4. 需要会员组的页面检查 `userStore.membershipInfo`
5. 检查结果以 5 分钟 TTL 缓存在 `accessCache` Map 中

### 4.7 会员组权限系统

#### 4.7.1 访问类型

`src/types/access.ts` 定义了 4 种访问类型：

```ts
enum AccessType {
  FREE   = 'free',     // 免费公开：所有用户可访问
  MEMBER = 'member',   // 所有会员：登录用户可访问，未登录可预览
  GROUP  = 'group',    // 指定会员组：仅指定会员组可访问，无权限显示 🔒
  USER   = 'user'      // 指定用户：仅指定 userId 可访问
}
```

#### 4.7.2 前端组件权限表现

| 场景 | 有权限 | 可预览 | 无权限 |
| :--- | :--- | :--- | :--- |
| 内容列表 | 正常显示 | 显示预览 | 🔒 标记 + 提示 |
| 内容详情 | 完整内容 | 预览 + 登录按钮 | 错误提示 |
| 单页详情 | 完整页面 | 预览 + 升级按钮 | 错误提示 |
| 导航菜单 | 正常显示 | 🔒 标记 80% 透明度 | 🔒 标记 60% 透明度 |

#### 4.7.3 权限工具函数

`src/utils/access.ts` 导出 12 个工具方法：

- `getAccessTypeTagType` / `getAccessTypeText`：Element Plus 标签颜色与中文文本
- `canAccessContent` / `canPreviewContent`：内容权限判断
- `canAccessPage` / `canPreviewPage`：单页权限判断
- `filterContentsByAccess`：批量过滤内容列表
- `formatAccessReason` / `getAccessButtonText`：用户提示
- ...

`src/stores/user.ts`（zustand-vue 实现）提供：

- `fetchMembershipInfo()`：拉取会员组信息并写入 localStorage
- `checkContentAccess(id)` / `checkPageAccess(id)`：直接调用后端权限检查接口

### 4.8 用户系统

#### 4.8.1 注册 / 登录

- 路由：`/register`、`/login`
- 状态：`useUserStore` 中的 `login(username, password)` 与 `register(data)`
- Token 持久化：`localStorage.setItem('user_token', token)`
- 用户信息：`localStorage.setItem('user_info', JSON.stringify(userInfo))`

#### 4.8.2 用户中心

- 路由：`/user`（`meta.requiresAuth: true`）
- 功能：查看 / 修改个人资料、修改密码
- 关键 API：`/user/info`、`/user/update`、`/user/password`

#### 4.8.3 401 自动跳转

`src/utils/request.ts` 响应拦截器检测到 401 时清空 token 并跳转 `/login`：

```ts
if (status === 401) {
  localStorage.removeItem('user_token')
  localStorage.removeItem('user_info')
  localStorage.removeItem('wechat_user_info')
  localStorage.removeItem('membership_info')
  ElMessage.warning('登录已过期，请重新登录')
  window.location.href = '/login'
  return Promise.reject(error)
}
```

### 4.9 内容展示

| 路由 | 组件 | 说明 |
| :--- | :--- | :--- |
| `/module/content/content-list` | `ContentList.vue` | 分类筛选、分页、权限预览 |
| `/module/content/content-detail/:id` | `ContentDetail.vue` | 详情 + 标签 + 权限检查 |
| `/module/page/page-list` | `PageList.vue` | 单页列表 |
| `/module/page/page-detail/:id` | `PageDetail.vue` | 单页详情 + 权限检查 |
| `/module/tag/tag-list` | `TagList.vue` | 标签列表 |
| `/module/advert/advert-list` | `AdvertList.vue` | 广告位列表 |
| `/module/friendlink/friendlink-list` | `FriendlinkList.vue` | 友情链接 |
| `/module/guestbook/guestbook` | `Guestbook.vue` | 留言板 |
| `/module/customapi/custom-api-demo` | `CustomApiDemo.vue` | 万能 API 基础示例 |
| `/module/customapi/custom-api-advanced-demo` | `CustomApiAdvancedDemo.vue` | 万能 API 进阶示例 |

#### 4.9.1 万能 API 接入示例

`src/api/customapi/index.ts` 提供了对后端万能 API 规则的统一封装：

```ts
import { getCustomApiData } from '@/api/customapi'

// 后台配置的 SQL 规则 key + 运行时参数
const res = await getCustomApiData('latest-content', { status: 1, page: 1, limit: 10 })
console.log(res.data.list, res.data.total)
```

#### 4.9.2 内容规则 API

`src/api/content/output.ts` 提供按规则获取内容：

```ts
import { getContent, getContentByRule, getContentDetailByRule } from '@/api/content/output'

// 列表
const list = await getContentByRule('news', { page: 1, limit: 10 })

// 详情
const detail = await getContentDetailByRule('news', 42, 'title,content')

// RESTful 风格（id 存在则自动走详情接口）
const data = await getContent('news', 42)
```

### 4.10 Demo 中心

`AppLayout.vue` 顶部导航内置「Demo 中心」下拉菜单，聚合了所有 9 个模块的演示页：

| 模块 | 演示路径 |
| :--- | :--- |
| 广告模块 | `/module/advert/advert-demo` |
| 内容模块 | `/module/content/content-demo` |
| 万能 API | `/module/customapi/custom-api-advanced-demo` |
| 友情链接 | `/module/friendlink/friendlink-demo` |
| 留言模块 | `/module/guestbook/guestbook-demo` |
| 单页模块 | `/module/page/page-demo` |
| 标签模块 | `/module/tag/tag-demo` |
| 微信插件 | `/module/wechat/wechat-demo` |
| 小程序模块 | `/module/miniapp/miniapp-demo` |
| 代码生成器 | `/module/codegen/codegen-demo` |
| 全部 Demo | `/module/demo/demo-index` |

### 4.11 微信分享

`src/composables/useWechatShare.ts` 封装了：

- `isWechatBrowser()`：判断 UA 中是否包含 `micromessenger`
- `loadJssdkScript()`：动态加载 `https://res.wx.qq.com/open/js/jweixin-1.6.0.js`
- `init()`：调用 `/wechat/jssdk-config` 获取签名配置 wx.config
- 路由变化时（`router.afterEach`）自动调用 `updateShare` 刷新分享内容
- 签名 7 分钟过期后自动重试（`MAX_RETRY = 2`、`RETRY_DELAY = 3000`）

仅在微信浏览器内才会真正加载与执行 JSSDK。

### 4.12 单元测试

`src/tests/` 包含 4 个 Vitest 测试文件：

- `access.test.ts`：权限工具函数单测
- `accessGuard.test.ts`：路由守卫单测
- `request.test.ts`：axios 封装单测
- `router.test.ts`：自动路由生成单测

运行命令：

```bash
npm test           # 监听模式
npm run test:run   # 单次运行
npm run test:coverage  # 生成覆盖率
```

---

## 五、`page` 无构建方案（Vue 3 CDN）

### 5.1 部署

直接将 [backend/public/page/](file:///d:/gitee/rsky-cms/backend/public/page/) 整个目录上传到任意 Web 服务器或虚拟主机即可，无需任何构建步骤。

部署后修改 [`js/config.js`](file:///d:/gitee/rsky-cms/backend/public/page/js/config.js#L1-L6) 中的 API 地址：

```js
window.RskyCMS = window.RskyCMS || {};
RskyCMS.config = {
  apiBaseURL: 'https://your-domain.com/api/v1',  // 修改为实际后端地址
  siteName: 'RskyCMS'
};
```

### 5.2 目录结构

```text
backend/public/page/
├── css/
│   └── style.css                  # 自定义样式
├── js/                            # 公共脚本
│   ├── config.js                  # 全局配置（apiBaseURL、siteName）
│   ├── api.js                     # fetch + Promise.race 超时封装
│   ├── store.js                   # Vue.reactive 状态 + 登录/注册/登出
│   └── layout.js                  # HeaderComponent / FooterComponent / 导航构建
├── libs/                          # 第三方 CDN 资源（已下载到本地）
│   ├── vue.global.prod.js         # Vue 3.5 生产版
│   ├── element-plus/
│   │   ├── index.css
│   │   └── index.full.js
│   └── element-plus-icons/
│       └── index.iife.min.js
├── 404.html                       # 错误页
├── advert-list.html               # 广告位列表
├── content-detail.html            # 内容详情
├── content-list.html              # 内容列表
├── custom-api.html                # 万能 API 示例
├── feedback-list.html             # 反馈列表
├── friendlink-list.html           # 友情链接
├── guestbook.html                 # 留言板
├── index.html                     # 首页
├── login.html                     # 登录
├── page-detail.html               # 单页详情
├── page-list.html                 # 单页列表
├── profile.html                   # 个人资料
├── register.html                  # 注册
├── search.html                    # 搜索结果
├── tag-list.html                  # 标签列表
├── test-guestbook.html            # 留言板测试页
└── user-center.html               # 用户中心
```

### 5.3 公共模块

#### 5.3.1 [`js/config.js`](file:///d:/gitee/rsky-cms/backend/public/page/js/config.js)

全局配置：`apiBaseURL`、`siteName`。每个 HTML 页面按依赖顺序引入。

#### 5.3.2 [`js/api.js`](file:///d:/gitee/rsky-cms/backend/public/page/js/api.js)

基于 `fetch` + `Promise.race` 实现的统一请求封装：

- 自动从 `localStorage` 读取 `user_token` 并附加 `Authorization: Bearer <token>`
- GET 请求参数拼接到 URL，非 GET 请求体序列化为 JSON
- 内置 10 秒超时（`setTimeout + reject`）
- 业务码 `code !== 200 && code !== 0` 时调用 `ElementPlus.ElMessage.error`
- 暴露 `RskyCMS.api.get / post / put / del`

#### 5.3.3 [`js/store.js`](file:///d:/gitee/rsky-cms/backend/public/page/js/store.js)

基于 `Vue.reactive` 的全局状态：

- `state.token` / `state.userInfo` / `state.wechatUserInfo` / `state.isLoggedIn`
- `login(username, password)` / `register(data)` / `logout()` / `fetchUserInfo()` / `updateUserInfo(data)`
- 自动持久化到 `localStorage`（`user_token`、`user_info`、`wechat_user_info`）

#### 5.3.4 [`js/layout.js`](file:///d:/gitee/rsky-cms/backend/public/page/js/layout.js)

提供两个 Vue 组件 + 工具方法：

- `RskyCMS.layout.HeaderComponent`：Header（站点名 + 导航 + 登录/用户中心/退出）
- `RskyCMS.layout.FooterComponent`：Footer（站点名 + 版权）
- `getNavUrl(item)`：根据导航项 `type` 拼接 URL（type=1 单页 / type=2 外链 / 否则分类列表）
- `getNavTargetAttr(item)`：根据 `target` 返回 `target="_blank"` 属性
- `isCurrentPage(page)`：判断当前路径是否匹配
- `buildLevel1Nav(items)`：递归生成 el-dropdown 多级导航 HTML
- `loadConfig()`：调用 `/config/list?group=cms` 加载站点配置
- `loadNavTree()`：调用 `/nav/tree` 加载导航树

### 5.4 页面列表（20 个）

| 页面 | 说明 |
| :--- | :--- |
| `index.html` | 首页（Banner + 最新内容） |
| `login.html` | 登录 |
| `register.html` | 注册 |
| `user-center.html` | 用户中心 |
| `profile.html` | 个人资料 |
| `content-list.html` | 内容列表（按 catid 过滤） |
| `content-detail.html` | 内容详情（按 slug） |
| `page-list.html` | 单页列表 |
| `page-detail.html` | 单页详情（按 slug） |
| `tag-list.html` | 标签列表 |
| `search.html` | 搜索结果 |
| `guestbook.html` | 留言板 |
| `feedback-list.html` | 我的反馈 |
| `friendlink-list.html` | 友情链接 |
| `advert-list.html` | 广告位 |
| `custom-api.html` | 万能 API 示例 |
| `test-guestbook.html` | 留言板测试 |
| `404.html` | 错误页 |

### 5.5 微信授权集成

`page` 方案内建了微信授权相关能力（详见 `index.html` 等）：

- 仅在 `navigator.userAgent` 包含 `micromessenger` 时显示「微信授权登录」按钮
- 通过 `/wechat/web-auth-url` 接口获取授权 URL（scope 由后端下发，不在前端硬编码）
- 区分 `snsapi_base`（静默授权）与 `snsapi_userinfo`（弹窗授权）
- 微信登录按钮仅在开启 `wechat_web_auth_enabled` 时出现

---

## 六、`page-jquery` 传统方案（jQuery + Bootstrap）

### 6.1 部署

直接上传 [backend/public/page-jquery/](file:///d:/gitee/rsky-cms/backend/public/page-jquery/) 目录。修改 [`js/config.js`](file:///d:/gitee/rsky-cms/backend/public/page-jquery/js/config.js#L1-L9)：

```js
window.RskyCMS = window.RskyCMS || {};
RskyCMS.config = {
  apiBaseURL: '/api/v1',          // 推荐使用相对路径，便于反向代理
  timeout: 10000,
  tokenKey: 'user_token',
  userInfoKey: 'user_info',
  wechatUserInfoKey: 'wechat_user_info'
};
```

### 6.2 目录结构

```text
backend/public/page-jquery/
├── css/
│   └── style.css                  # 自定义样式
├── js/                            # 公共脚本
│   ├── config.js                  # 全局配置
│   ├── ajax.js                    # jQuery.ajax + Deferred 封装
│   └── common.js                  # 渲染/分页/Toast/Header/Footer
├── lib/                           # 第三方库（已下载到本地）
│   ├── jQuery/
│   │   └── 3.7.0/jquery.min.js
│   └── bootstrap/
│       └── 5.3.3/
│           ├── css/bootstrap.min.css
│           └── js/bootstrap.bundle.min.js
├── 404.html
├── advert-list.html
├── content.html                   # 内容列表（与 page 方案命名差异）
├── content-detail.html
├── custom-api.html
├── feedback-list.html
├── friendlink-list.html
├── guestbook.html
├── index.html
├── login.html
├── page-detail.html
├── page-list.html
├── profile.html
├── register.html
├── search.html
├── tag-list.html
└── user.html                      # 用户中心
```

### 6.3 公共模块

#### 6.3.1 [`js/ajax.js`](file:///d:/gitee/rsky-cms/backend/public/page-jquery/js/ajax.js)

基于 `$.Deferred` + `$.ajax` 的请求封装：

- 自动附加 `Authorization: Bearer <token>` 请求头
- `application/json` 默认 Content-Type
- 业务码 `code !== 200 && code !== 0` → 红色 Toast 并 reject
- HTTP 401 → 清除 token + 跳转 `login.html`（1.5s 延迟）
- HTTP 403 → 静默 reject（用于游客态）
- HTTP 404 / 500 / timeout → 不同提示文案
- 暴露 `RskyCMS.ajax.get / post / put / del / getToken / setToken / clearToken / isLoggedIn / showMessage`

#### 6.3.2 [`js/common.js`](file:///d:/gitee/rsky-cms/backend/public/page-jquery/js/common.js)

提供以下公共方法：

| 方法 | 用途 |
| :--- | :--- |
| `getUserInfo / setUserInfo / getWechatUserInfo / setWechatUserInfo` | 用户信息读写 |
| `logout()` | 清空 token + 跳登录 |
| `formatTime / formatDateTime` | 时间格式化 |
| `renderPagination(container, pagination, callback)` | 渲染 Bootstrap 分页 |
| `loadSiteConfig(callback)` | 拉取站点配置 |
| `renderHeader(container, siteName, activeNav)` | 拉取 `/nav/tree` 并渲染头部 |
| `renderFooter(container, siteName, copyright)` | 渲染底部 |
| `getQueryParam(name)` | 解析 URL 参数 |
| `showLoading / showEmpty / showError(container, msg)` | 占位渲染 |
| `buildNavHtml(items, level)` / `getNavUrl(item)` | 多级导航构建（最多 3 级） |

### 6.4 页面列表（19 个）

| 页面 | 说明 |
| :--- | :--- |
| `index.html` | 首页（Banner + 最新 6 条） |
| `login.html` | 登录 |
| `register.html` | 注册 |
| `user.html` | 用户中心 |
| `profile.html` | 个人资料 |
| `content.html` | 内容列表（注意不是 `content-list.html`） |
| `content-detail.html` | 内容详情 |
| `page-list.html` | 单页列表 |
| `page-detail.html` | 单页详情 |
| `tag-list.html` | 标签列表 |
| `search.html` | 搜索结果 |
| `guestbook.html` | 留言板 |
| `feedback-list.html` | 我的反馈 |
| `friendlink-list.html` | 友情链接 |
| `advert-list.html` | 广告位 |
| `custom-api.html` | 万能 API 示例 |
| `404.html` | 错误页 |

### 6.5 典型页面初始化

```js
$(function () {
  var ajax = RskyCMS.ajax;
  var common = RskyCMS.common;
  var siteConfig = { siteName: 'RskyCMS', siteDescription: '', siteCopyright: '' };

  common.loadSiteConfig(function (cfg) {
    siteConfig = cfg;
    document.title = siteConfig.siteName;
    common.renderHeader($('#siteHeader'), siteConfig.siteName, 'home');
    common.renderFooter($('#siteFooter'), siteConfig.siteName, siteConfig.siteCopyright);
  });

  ajax.get('/content/list', { limit: 6, status: 1 })
    .done(function (res) {
      var list = res.data.list || [];
      // 渲染卡片列表
    })
    .fail(function () { common.showEmpty($('#contentList'), '加载失败'); });
});
```

---

## 七、`h5` 微信 H5 方案

### 7.1 当前状态

[backend/public/h5/](file:///d:/gitee/rsky-cms/backend/public/h5/) 目录目前仅包含占位 `index.html` 与 `.gitkeep`，是后续微信公众号 H5 项目的扩展位。

> 微信 H5 完整功能（OAuth 2.0、JSSDK 分享、支付）将由 `app` 方案中的 `src/composables/useWechatShare.ts` 统一承担，可在任意前端方案中复用相关能力。

### 7.2 微信授权流程（推荐实现）

1. 用户在微信公众号内点击 H5 链接
2. 微信浏览器自动携带 `code` 跳转到后端 `/wechat/callback`
3. 后端用 `code + AppID + AppSecret` 换取 `openid` 并签发 JWT
4. 前端从 URL 中读取 token，写入 `localStorage('user_token')`
5. 后续接口统一走 `/api/h5/v1/...` 路径前缀

### 7.3 接口前缀

| 方案 | 前缀 | 说明 |
| :--- | :--- | :--- |
| 普通前端 | `/api/v1/...` | 完整 RskyCMS 前台 API |
| H5 微信 | `/api/h5/v1/...` | 微信定制接口（自动注入 openid） |

### 7.4 Mock 工具

项目自带 `tool/mock-wechat/` 目录（详见 backend 部分文档），可模拟微信 JSSDK 与授权回调，便于本地调试。

---

## 八、API 接口约定

### 8.1 接口前缀

| 端 | 前缀 |
| :--- | :--- |
| 前台 | `/api/v1/` |
| 后台 | `/api/admin/v1/` |
| H5 微信 | `/api/h5/v1/` |

### 8.2 统一响应格式

```json
{
  "code": 200,
  "data": { /* 业务数据 */ },
  "msg": "success"
}
```

- 成功：`code === 200` 或 `code === 0`
- 失败：非 200/0，前端统一 Toast 提示 `msg` 字段

### 8.3 认证方式

#### 8.3.1 JWT Bearer Token

```
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

- Token 存于 `localStorage['user_token']`
- 用户信息存于 `localStorage['user_info']`
- 401 时清空本地状态并跳转登录

#### 8.3.2 微信 openid 登录

仅 `h5` 方案：

- 后端通过 `openid` 自动识别微信用户
- 同一微信用户在多个公众号之间通过 `unionid` 关联

### 8.4 关键接口

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/auth/login` | POST | 用户名密码登录 |
| `/api/v1/auth/register` | POST | 用户注册 |
| `/api/v1/user/info` | GET | 当前用户信息 |
| `/api/v1/user/update` | POST | 修改个人资料 |
| `/api/v1/user/password` | POST | 修改密码 |
| `/api/v1/user/:id/groups` | GET | 用户的会员组 |
| `/api/v1/content/:slug/check-access` | GET | 内容访问权限检查 |
| `/api/v1/page/:slug/check-access` | GET | 单页访问权限检查 |
| `/api/v1/nav/tree` | GET | 导航树 |
| `/api/v1/config/list?group=cms` | GET | 站点配置 |
| `/api/v1/content/list` | GET | 内容列表（按模块规则） |
| `/api/v1/content/detail/:id` | GET | 内容详情 |
| `/api/v1/guestbook/add` | POST | 提交留言 |
| `/api/v1/guestbook/frontList` | GET | 前台留言列表 |
| `/api/v1/custom-api/:ruleKey` | GET | 万能 API（带 SQL 规则） |
| `/api/v1/wechat/jssdk-config` | GET | JSSDK 签名配置 |
| `/api/v1/wechat/web-auth-url` | GET | 网页授权 URL |

---

## 九、构建与部署

### 9.1 开发环境

```bash
# 1. 启动后端
cd backend && php think run      # 或使用 php -S

# 2. 启动 app 前端
cd frontend
npm install
npm run dev                       # http://localhost:5174/app/

# 3. 直接打开 page / page-jquery
http://localhost:8000/page/
http://localhost:8000/page-jquery/
```

### 9.2 生产环境

#### 9.2.1 构建 app 方案

```bash
cd frontend
npm run build:prod
# 产物自动写入 ../backend/public/app/
```

#### 9.2.2 上传四套方案

```bash
# 整体上传 backend/public/ 目录
rsync -avz backend/public/ user@server:/var/www/rsky-cms/public/
```

#### 9.2.3 Nginx 配置示例

```nginx
server {
    listen 80;
    server_name cms.example.com;

    # app SPA（需要 try_files 处理 history 路由）
    location /app/ {
        alias /var/www/rsky-cms/public/app/;
        index index.html;
        try_files $uri $uri/ /app/index.html;

        location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
            expires 30d;
            add_header Cache-Control "public, immutable";
        }
    }

    # page / page-jquery / h5 直接 alias 即可
    location /page/        { alias /var/www/rsky-cms/public/page/;        index index.html; }
    location /page-jquery/ { alias /var/www/rsky-cms/public/page-jquery/; index index.html; }
    location /h5/          { alias /var/www/rsky-cms/public/h5/;          index index.html; }

    # API 反向代理
    location /api/ {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    }
}
```

> `app` 方案使用了 Vue Router 的 `createWebHistory`，必须配置 `try_files`；`page` / `page-jquery` / `h5` 都是多页 HTML，无需 SPA fallback。

---

## 十、多端适配

### 10.1 桌面端

- `app`：`AppLayout.vue` 使用 `max-width: 1200px` 居中布局
- `page` / `page-jquery`：标准响应式（Bootstrap 5 栅格、Element Plus 24 栅格）

### 10.2 移动端

- `app`：`@media (max-width: 768px)` 切换为汉堡菜单
- `page`：`mobile-toggle` 元素展开折叠导航
- `page-jquery`：内置 Bootstrap 5 响应式（`.col-12 .col-sm-6 .col-md-4`）

### 10.3 微信公众号

- 仅在 `navigator.userAgent` 包含 `micromessenger` 时加载 JSSDK
- 调用 `/wechat/jssdk-config` 获取 `appId / timestamp / nonceStr / signature`
- 使用 `wx.config` 注入权限，配置 7 分钟过期自动重试
- 路由变化时自动 `wx.updateAppMessageShareData` / `wx.updateTimelineShareData`

---

## 十一、常见问题

### 1. 启动开发服务器后页面空白

**原因**：访问路径不对，Vite 配置的 `base` 是 `/app/`，必须带上前缀。

**解决**：访问 `http://localhost:5174/app/`，而不是 `http://localhost:5174/`。

### 2. 开发环境接口 404

**原因**：未配置 `VITE_PROXY_TARGET` 或后端未启动。

**解决**：

1. 确认后端运行在 `http://localhost:8000`
2. 检查 [vite.config.ts](file:///d:/gitee/rsky-cms/frontend/vite.config.ts) 中的 `server.proxy` 配置
3. 检查 `.env.development` 中 `VITE_PROXY_TARGET` 是否正确

### 3. 生产环境刷新页面 404

**原因**：Vue Router 使用 History 模式，服务器未配置 SPA fallback。

**解决**：Nginx 增加 `try_files $uri $uri/ /app/index.html;`（仅 `app` 方案需要）。

### 4. 登录后用户信息显示「未登录」

**排查步骤**：

1. 浏览器控制台查看 `localStorage.getItem('user_token')` 是否有值
2. Network 面板检查 `/api/v1/user/info` 是否返回 200
3. 检查 `useUserStore.isLoggedIn` 计算属性

### 5. 自动路由不生效

**原因**：新建的 `.vue` 文件命名不符合大驼峰规范，或存在 TypeScript 编译错误。

**解决**：

1. 文件名必须 PascalCase：`AdvertList.vue` 而不是 `advert-list.vue`
2. 重启 `npm run dev`
3. 开启 `VITE_ENABLE_ROUTE_LOG=true` 查看 `[AutoRoute]` 日志
4. 浏览器控制台执行 `getAvailableRoutes()` 查看所有路由

### 6. Element Plus 组件样式丢失

**原因**：未引入 `element-plus/dist/index.css`。

**解决**：确认 [main.ts](file:///d:/gitee/rsky-cms/frontend/src/main.ts#L11) 中有：

```ts
import 'element-plus/dist/index.css'
```

### 7. 微信浏览器内不显示微信登录按钮

**原因**：前端硬编码或后端开关未开启。

**解决**：

1. 后台 → 微信配置 → 启用 `wechat_service_enabled`
2. 后台 → 微信配置 → 启用 `wechat_login_enabled` 或 `wechat_web_auth_enabled`
3. 前端逻辑（[page/index.html](file:///d:/gitee/rsky-cms/backend/public/page/index.html)）：仅当 `isWechat && wechatEnabled && wechatLoginEnabled && !isLoggedIn` 时显示
4. 浏览器 UA 必须包含 `micromessenger`

### 8. 权限检查接口报 403

**原因**：用户未登录或 Token 过期。

**解决**：

- 已登录用户走 `/api/v1/content/:id/check-access`
- 未登录用户走 `/api/v1/content/:id/check-access`，后端会返回 `needLogin: true`
- 前端 `accessGuard` 根据 `needLogin` 自动跳转 `/login`

### 9. 微信 JSSDK 签名失败

**排查**：

1. 后台 → 微信配置 → AppID / AppSecret 是否正确
2. 后台 → 公众号后台 → 「JS接口安全域名」是否配置为当前域名
3. 前端 URL 必须与签名时使用的 URL 完全一致（包括 `#` 后的参数）
4. 签名 7 分钟过期，`useWechatShare.ts` 内部会自动重试

### 10. `page-jquery` 方案 401 后无反应

**原因**：旧版 `ajax.js` 未做 401 跳转。

**解决**：确认使用 [js/ajax.js](file:///d:/gitee/rsky-cms/backend/public/page-jquery/js/ajax.js#L84-L93) 最新版本，401 状态会清除 token 并 1.5s 后跳转到 `login.html`。

---

## 十二、技术栈汇总

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 框架（app） | Vue | ^3.5.47 |
| 语言（app） | TypeScript | ^6.0.3 |
| 构建工具（app） | Vite | ^8.4.3 |
| 框架（page） | Vue（CDN） | 3.5.x |
| UI 组件（app/page） | Element Plus | ^2.14.9 |
| UI 组件（page-jquery） | Bootstrap | 5.3.3 |
| 图标 | @element-plus/icons-vue | ^2.3.2 |
| 路由 | Vue Router | ^5.7.1 |
| 状态管理（app） | zustand-vue | ^1.0.0-beta.24 |
| 状态管理（app） | Pinia | ^4.1.0 |
| HTTP | Axios | ^1.22.0 |
| 安全净化 | DOMPurify | ^3.5.1 |
| jQuery（page-jquery） | jQuery | 3.7.0 |
| 微信 | JSSDK | 1.6.0 |
| 小程序端 | uni-app + uView Pro | 3.0 / 0.6.x |
| 测试（app） | Vitest | ^5.1.2 |

---

**RskyCMS Frontend** - 一套后端，四种前台，按需选择。
