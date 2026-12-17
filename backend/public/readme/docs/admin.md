# RskyCMS Admin 使用文档

> 三大后台管理方案: Vue 3 完整 SPA / Vue 3 CDN 无构建 / Layui 传统 jQuery 完整使用指南

## 一、概述

RskyCMS 提供 **3 套** 后台管理前端方案，覆盖从现代工程化到传统虚拟主机的所有部署场景：

| 方案 | 目录 | 技术栈 | 构建 | 部署难度 |
| :--- | :--- | :--- | :--- | :--- |
| 完整 SPA | `admin/` | Vue 3 + Vite + TypeScript + Element Plus 2.14 + Pinia | 需要 npm | 中 |
| 无构建 CDN | `admin-cdn/` | Vue 3 (CDN) + Element Plus (CDN) | 不需要 | 低 |
| 传统方案 | `admin-layui/` | Layui 2.9 + jQuery (CDN) | 不需要 | 低 |

所有方案使用统一的后端 API（`/api/admin/v1`），业务数据完全兼容。

---

## 二、环境要求

### 2.1 通用要求

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| 后端 API | RskyCMS Backend 1.0+ | 必须先启动 `backend/` 服务 |
| 浏览器 | Chrome 100+ / Edge 100+ / Firefox 100+ / Safari 15+ | 现代浏览器 |

### 2.2 完整 SPA 方案额外要求

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| Node.js | >= 18.0.0 (推荐 20 LTS) | 构建工具运行时 |
| npm | >= 8.0.0 | 或使用 pnpm / yarn |
| 磁盘 | >= 500 MB | `node_modules` 占用 |

### 2.3 CDN 方案 / Layui 方案

- 仅需任意静态文件服务器（已由后端提供）
- 需保证浏览器可访问外网（CDN 依赖）

---

## 三、方案选择

### 3.1 方案对比

| 维度 | 完整 SPA (admin/) | CDN 方案 (admin-cdn/) | Layui 方案 (admin-layui/) |
| :--- | :--- | :--- | :--- |
| 用户体验 | 最优 | 良好 | 一般 |
| 包体积 | 优化后 ~1MB | ~2MB（含 CDN 缓存） | ~500KB |
| 首屏速度 | 快（构建产物） | 慢（CDN 加载） | 快 |
| 主题切换 | 支持 8 套主题 | 单一主题 | 单一主题 |
| TypeScript | 支持 | 不支持 | 不支持 |
| 调试体验 | SourceMap + HMR | 浏览器原生 | 浏览器原生 |
| 上手成本 | 中（需懂 Vite） | 低 | 极低 |
| 服务器要求 | 任意静态托管 | 任意静态托管 | 任意静态托管 |

### 3.2 完整 SPA 方案 (admin/)

**适用场景**: 生产环境、现代浏览器、追求最佳体验、需要主题切换、长期维护

**核心优势**:
- 完整 SPA 单页应用
- TypeScript 强类型保障
- 8 套主题预设（含 3 套暗色）
- 路由自动扫描（`import.meta.glob`）
- Pinia 状态管理 + 自动持久化
- 组合式 API 复用业务逻辑
- 完整 dev 工具链（HMR、SourceMap、调试日志）

**入口**: `backend/public/admin/index.html`

**构建产物位置**: `backend/public/admin/`

### 3.3 无构建方案 (admin-cdn/)

**适用场景**: 共享虚拟主机、无法安装 Node.js 环境、快速验证、原型演示

**核心优势**:
- 无需 npm install
- 无需 build
- 直接上传文件即可
- 零构建配置
- 维护简单

**入口**: `backend/public/admin-cdn/login.html`

**页面总数**: 55 个 HTML 页面

### 3.4 Layui 方案 (admin-layui/)

**适用场景**: 传统项目迁移、保守技术栈、jQuery 维护团队、IE 兼容需求

**核心优势**:
- 学习成本极低
- 兼容性好
- iframe 多页签体验
- 团队熟悉度高

**入口**: `backend/public/admin-layui/login.html`

**页面总数**: 55 个 HTML 页面

---

## 四、admin/ 完整 SPA 方案

### 4.1 安装依赖

```bash
cd admin
npm install
```

国内镜像加速：

```bash
npm config set registry https://registry.npmmirror.com
npm install
```

### 4.2 开发模式

```bash
# 默认开发环境
npm run dev
# 访问 http://localhost:5173/admin/

# 测试环境
npm run dev:test

# 预览构建结果
npm run preview
npm run preview:prod
```

### 4.3 生产构建

```bash
# 开发环境构建（含调试信息）
npm run build

# 测试环境构建
npm run build:test

# 生产环境构建（移除 console）
npm run build:prod
```

**输出位置**: `admin/dist/`

**部署到后端**:

```bash
# 清理旧文件
rm -rf ../backend/public/admin/*

# 拷贝构建产物
cp -r dist/* ../backend/public/admin/
```

### 4.4 环境变量配置

#### `.env.development`（开发环境）

```env
# 路由前缀
VITE_ROUTE_PREFIX=api/admin/v1
# API 基础 URL（开发环境使用相对路径，通过 Vite 代理转发）
VITE_BASE_PATH=/admin/
VITE_API_BASE_URL=/api/admin/v1
# 代理目标地址
VITE_PROXY_TARGET=http://localhost:8000
# 应用环境
VITE_APP_ENV=development
# 前端路由调试日志开关
VITE_ENABLE_ROUTE_LOG=true
# 前端请求错误日志开关
VITE_ENABLE_REQUEST_LOG=true
# 前端调试工具开关
VITE_ENABLE_DEBUG_TOOL=true
# 生产打包时是否移除所有 console 日志
VITE_DROP_CONSOLE=false
```

#### `.env.production`（生产环境）

```env
VITE_ROUTE_PREFIX=api/admin/v1
VITE_BASE_PATH=/admin/
VITE_API_BASE_URL=https://cms.rsky.cn/api/admin/v1
VITE_PROXY_TARGET=https://cms.rsky.cn
VITE_APP_ENV=production
VITE_ENABLE_ROUTE_LOG=false
VITE_ENABLE_REQUEST_LOG=false
VITE_ENABLE_DEBUG_TOOL=false
VITE_DROP_CONSOLE=true
```

### 4.5 目录结构

```
admin/
├── public/                        # 静态资源（不被 Vite 处理）
├── src/
│   ├── api/                       # API 封装
│   │   ├── access.ts              # 权限/角色/菜单/用户 API
│   │   ├── content.ts             # 内容/分类/栏目 API
│   │   ├── index.ts               # 通用 API
│   │   └── module.ts              # 业务模块 API
│   ├── components/                # 全局组件
│   │   ├── Tabs.vue               # 多标签页组件
│   │   ├── ThemeSwitcher.vue      # 主题切换器
│   │   ├── NotificationCenter.vue # 通知中心
│   │   ├── GlobalSearch.vue       # 全局搜索
│   │   ├── FullscreenToggle.vue   # 全屏切换
│   │   ├── UploadFile.vue         # 文件上传
│   │   └── UploadImage.vue        # 图片上传
│   ├── composables/               # 组合式函数
│   │   ├── useFormPage.ts         # 表单页面通用逻辑
│   │   ├── useListPage.ts         # 列表页面通用逻辑
│   │   ├── useWechatConfig.ts     # 微信配置组合函数
│   │   └── useWechatPlugin.ts     # 微信插件状态检查
│   ├── config/                    # 配置文件
│   │   ├── index.ts               # 全局配置（API 地址等）
│   │   └── routeMappings.json     # 自动路由特殊映射
│   ├── router/                    # 路由
│   │   ├── auto-routes.ts         # 自动路由生成器
│   │   └── index.ts               # 路由入口（含守卫）
│   ├── stores/                    # Pinia 状态管理
│   │   ├── index.ts               # Store 初始化
│   │   ├── user.ts                # 用户 Store
│   │   └── settings.ts            # 偏好设置 Store
│   ├── theme/                     # 主题系统
│   │   └── index.ts               # 8 套主题预设
│   ├── types/                     # TypeScript 类型
│   │   ├── access.ts              # 权限类型
│   │   ├── api.ts                 # API 类型
│   │   ├── content.ts             # 内容类型
│   │   └── axios.d.ts             # Axios 类型扩展
│   ├── utils/                     # 工具
│   │   ├── request.ts             # Axios 封装
│   │   └── errorCode.ts           # 错误码常量
│   ├── views/                     # 页面
│   │   ├── modules/               # 模块页面（自动路由）
│   │   │   ├── advert/            # 广告模块（3 个页面）
│   │   │   ├── codegen/           # 代码生成（2 个页面）
│   │   │   ├── content/           # 内容模块（5 个页面 + 2 个子组件）
│   │   │   ├── customapi/         # 自定义 API（2 个页面）
│   │   │   ├── demo/              # 演示模块
│   │   │   ├── friendlink/        # 友情链接（3 个页面）
│   │   │   ├── guestbook/         # 留言模块（2 个页面）
│   │   │   ├── page/              # 单页模块（2 个页面）
│   │   │   ├── tag/               # 标签模块（2 个页面）
│   │   │   ├── user/              # 用户组（2 个页面）
│   │   │   ├── wechat/            # 微信模块（10 个页面）
│   │   │   ├── miniapp/           # 小程序模块（5 个页面）
│   │   │   └── ModuleConfig.vue   # 共享模块配置组件
│   │   ├── AdminList.vue          # 管理员列表
│   │   ├── AdminProfile.vue       # 管理员资料
│   │   ├── CategoryList.vue       # 分类列表
│   │   ├── ConfigList.vue         # 系统配置
│   │   ├── ContentList.vue        # 内容列表
│   │   ├── Dashboard.vue          # 仪表盘
│   │   ├── ErrorPage.vue          # 错误页（404/500）
│   │   ├── Layout.vue             # 主布局
│   │   ├── Login.vue              # 登录页
│   │   ├── MenuList.vue           # 菜单管理
│   │   ├── ModuleList.vue         # 模块管理
│   │   ├── NavList.vue            # 栏目管理
│   │   ├── PageList.vue           # 单页列表
│   │   ├── RoleList.vue           # 角色管理
│   │   └── UserList.vue           # 用户列表
│   ├── App.vue
│   ├── main.ts
│   └── vite-env.d.ts
├── .env.development
├── .env.production
├── admin.env
├── index.html
├── package.json
├── tsconfig.json
├── tsconfig.node.json
└── vite.config.ts
```

### 4.6 路由系统

#### 自动路由

系统通过 `import.meta.glob` 扫描 `src/views/modules/` 下的所有 `.vue` 文件，按命名约定自动生成路由：

| 文件命名 | 生成路径 | 示例 |
| :--- | :--- | :--- |
| `{Module}List.vue` | `/module/{module}/list` | `TagList.vue` -> `/module/tag/list` |
| `{Module}Add.vue` | `/module/{module}/add` | `TagAdd.vue` -> `/module/tag/add` |
| `{Module}Edit.vue` | `/module/{module}/edit` | `TagEdit.vue` -> `/module/tag/edit` |
| `{Module}Config.vue` | `/module/{module}/config` | `ContentConfig.vue` -> `/module/content/config` |
| `{Module}Detail.vue` | `/module/{module}/detail/:id` | `ContentDetail.vue` -> `/module/content/detail/:id` |
| `CategoryList.vue` (子模块) | `/module/{module}/category/list` | `CategoryList.vue` -> `/module/content/category/list` |

#### 特殊映射

当组件命名或路径不符合默认约定时，通过 `src/config/routeMappings.json` 配置：

```json
{
  "special_routes": {
    "WechatConfig": "config",
    "WechatGroupList": "groups",
    "WechatSceneList": "scenes",
    "WechatMessageList": "messages",
    "WechatUserList": "users",
    "WechatMenuList": "menu",
    "WechatMaterialList": "material",
    "AutoReplyList": "auto-reply",
    "WechatDiagnostics": "diagnostics",
    "MassSendList": "mass-send",
    "MassSend": "mass-send",
    "ApiRuleList": "api-rules",
    "CustomApiRuleList": "list"
  },
  "shared_components": {
    "ModuleConfig": "config-base"
  }
}
```

#### 手动路由

基础页面（登录、布局、错误页等）在 `src/router/index.ts` 中手动定义：

```typescript
// 登录页面
{ path: '/login', name: 'Login', component: () => import('../views/Login.vue'), meta: { title: '登录', public: true } }

// 主布局
{ path: '/', component: () => import('../views/Layout.vue'), redirect: '/dashboard', children: [
  { path: 'dashboard', component: () => import('../views/Dashboard.vue'), meta: { title: '仪表盘' } },
  { path: 'admin/list', component: () => import('../views/AdminList.vue'), meta: { title: '管理员管理' } },
  // ... 管理员、角色、菜单、用户等基础页面
]}

// 错误页
{ path: '/404', component: () => import('../views/ErrorPage.vue'), meta: { public: true } }
{ path: '/500', component: () => import('../views/ErrorPage.vue'), meta: { public: true } }
```

#### 路由守卫

全局前置守卫处理权限验证：

```typescript
router.beforeEach(async (to, _from, next) => {
  // 公开页面直接放行
  if (to.meta.public) { next(); return }
  // 检查本地 Token
  const token = localStorage.getItem('token')
  if (!token) { next('/login'); return }
  // 验证 Token 有效性（带缓存）
  // ...
})
```

### 4.7 状态管理（Pinia）

#### user Store

管理用户 Token 和用户信息：

```typescript
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useUserStore = defineStore('user', () => {
  const token = ref(localStorage.getItem('token') || '')
  const userInfo = ref<any>(null)

  const setToken = (newToken: string) => {
    token.value = newToken
    localStorage.setItem('token', newToken)
  }
  const setUserInfo = (info: any) => { userInfo.value = info }
  const logout = () => {
    token.value = ''
    userInfo.value = null
    localStorage.removeItem('token')
  }

  return { token, userInfo, setToken, setUserInfo, logout }
})
```

#### settings Store

管理主题、布局等用户偏好，自动持久化到 `localStorage`（key=`rskycms_settings`）：

```typescript
export interface AppSettings {
  themeName: string           // 当前主题
  layoutMode: 'side' | 'top' | 'mix'  // 布局模式
  sidebarCollapsed: boolean   // 侧边栏是否折叠
  showTagsView: boolean       // 是否显示标签页
  fixedHeader: boolean        // 是否固定头部
  showBreadcrumb: boolean     // 是否显示面包屑
  showLogo: boolean           // 是否显示 Logo
  fontSize: number            // 字体大小
  animationEnabled: boolean   // 是否启用动画
}
```

### 4.8 API 封装

`src/utils/request.ts` 基于 Axios 封装，统一处理：

- 请求拦截器：自动注入 `Authorization: Bearer <token>`
- 响应拦截器：统一处理业务状态码
- 401 自动登出
- 微信服务错误特殊处理（跳转配置页）
- HTTP 状态码统一错误提示

```typescript
const request = axios.create({
  baseURL: config.api.baseURL,
  timeout: REQUEST_TIMEOUT
})
```

微信服务错误自动弹窗并跳转：

```typescript
function handleWechatError(message: string): void {
  ElMessageBox.alert(message || '微信公众号服务未配置', '提示', {
    confirmButtonText: '前往配置',
    callback: () => router.push('/wechat-config'),
  })
}
```

### 4.9 主题系统

#### 8 套预设主题

`src/theme/index.ts` 内置 8 套主题（5 亮色 + 3 暗色）：

| 主题名 | 标签 | 模式 |
| :--- | :--- | :--- |
| `default` | 默认蓝紫 | 亮色 |
| `tech-blue` | 科技蓝 | 亮色 |
| `fresh-green` | 清新绿 | 亮色 |
| `warm-orange` | 活力橙 | 亮色 |
| `elegant-red` | 中国红 | 亮色 |
| `dark` | 暗黑模式 | 暗色 |
| `dark-blue` | 深蓝暗黑 | 暗色 |
| `dark-green` | 深绿暗黑 | 暗色 |

#### CSS 变量驱动

通过修改 `--rs-*` 自定义变量和 `--el-*` Element Plus 变量实现即时切换：

```typescript
root.style.setProperty('--rs-primary', c.primary)
root.style.setProperty('--rs-sidebar-bg', c.sidebarBg)
// ... 30+ 个变量
if (preset.mode === 'dark') root.classList.add('dark')
```

#### 持久化

主题选择自动写入 `localStorage`，下次访问自动恢复。

### 4.10 权限管理

#### RBAC 流程

1. 用户登录获取 Token
2. 前端根据角色加载可见菜单
3. 路由守卫检查 Token 有效性
4. 按钮级别通过指令控制（`v-permission`）

#### 菜单与 API 路径映射

后端菜单 API 返回的 `path` 字段直接对应前端路由，确保多端一致。

### 4.11 组合式函数（Composables）

| 函数 | 用途 |
| :--- | :--- |
| `useFormPage` | 封装表单页面通用逻辑（提交、重置、验证） |
| `useListPage` | 封装列表页面通用逻辑（分页、搜索、加载） |
| `useWechatConfig` | 读取微信服务配置状态 |
| `useWechatPlugin` | 微信插件可用性检查 |

### 4.12 常用业务模块

#### 内容管理

- 路径：`/module/content/list`
- 功能：CRUD、富文本编辑（`@vueup/vue-quill`）、分类/标签关联、状态管理
- 子页面：分类管理、API 规则、配置中心、内容配置

#### 广告管理

- 路径：`/module/advert/list`
- 功能：广告位管理、广告内容管理、图片/链接广告

#### 标签管理

- 路径：`/module/tag/list`
- 功能：标签 CRUD、批量替换、内容关联

#### 友情链接

- 路径：`/module/friendlink/list`
- 功能：分类管理、链接 CRUD、排序、状态

#### 留言管理

- 路径：`/module/guestbook/list`
- 功能：审核、批量操作、状态管理

#### 单页面管理

- 路径：`/module/page/list`
- 功能：独立页面（关于我们、联系方式）富文本编辑

#### 微信管理

微信模块包含 10 个子页面：

| 页面 | 路径 | 功能 |
| :--- | :--- | :--- |
| 基础配置 | `/module/wechat/config` | 公众号接入配置 |
| 分组管理 | `/module/wechat/groups` | 用户分组 |
| 场景管理 | `/module/wechat/scenes` | 渠道场景 |
| 消息管理 | `/module/wechat/messages` | 消息记录 |
| 用户管理 | `/module/wechat/users` | 粉丝列表、同步 |
| 菜单管理 | `/module/wechat/menu` | 自定义菜单 |
| 素材管理 | `/module/wechat/material` | 永久/临时素材 |
| 自动回复 | `/module/wechat/auto-reply` | 关注/默认/关键词回复 |
| 群发管理 | `/module/wechat/mass-send` | 群发任务 |
| 诊断工具 | `/module/wechat/diagnostics` | 接口调试 |

---

## 五、admin-cdn/ 无构建方案

### 5.1 部署

直接将 `backend/public/admin-cdn/` 整个目录部署到任意静态服务器：

```bash
# 部署到后端静态目录（已默认包含）
ls backend/public/admin-cdn/
```

**修改 API 地址**：

编辑 `js/config.js`：

```javascript
window.RskyCMSAdmin = window.RskyCMSAdmin || {};

RskyCMSAdmin.config = {
  apiBaseURL: 'https://your-domain.com/api/admin/v1',  // 修改为实际 API 地址
  routePrefix: '/api/admin/v1'
};
```

### 5.2 目录结构

```
admin-cdn/
├── libs/                            # 第三方库（Vue / Element Plus）
│   ├── vue.global.prod.js
│   ├── element-plus/
│   │   ├── index.css
│   │   └── index.full.js
│   └── element-plus-icons/
│       └── index.iife.min.js
├── js/                              # 公共 JS
│   ├── config.js                    # 全局配置
│   ├── store.js                     # 状态管理（Token、用户信息）
│   ├── request.js                   # fetch 封装
│   ├── layout.js                    # 布局组件
│   ├── page-helper.js               # 页面辅助函数
│   └── locale-zh.js                 # 中文本地化
├── css/
│   └── style.css                    # 自定义样式
├── login.html                       # 登录页
├── index.html                       # 仪表盘（首页）
└── [44 个其他业务页面].html
```

### 5.3 公共模块

| 模块 | 职责 |
| :--- | :--- |
| `js/config.js` | API 地址、路由前缀等全局配置 |
| `js/store.js` | Token / userInfo 持久化（localStorage） |
| `js/request.js` | 基于 fetch 的 HTTP 封装，统一错误处理 |
| `js/layout.js` | 主布局组件（侧边栏 + 顶部 + 多标签） |
| `js/page-helper.js` | 列表/表单页面通用工具函数 |
| `js/locale-zh.js` | Element Plus 中文语言包 |

### 5.4 入口流程

1. 访问 `login.html`，输入账号密码
2. 成功后跳转 `index.html`（仪表盘）
3. 左侧菜单通过 `js/layout.js` 渲染
4. 业务页面通过 fetch 调用 API（自动带 Token）
5. 401 自动清除 Token 并跳回登录

### 5.5 页面列表（共 46 个）

**基础页（2）**: `login.html`, `index.html`

**系统管理（8）**: `admin-list.html`, `admin-profile.html`, `role-list.html`, `menu-list.html`, `config-list.html`, `module-list.html`, `nav-list.html`, `user-group-list.html`, `user-list.html`

**内容模块（5）**: `content-list.html`, `content-category-list.html`, `content-config.html`, `content-api-rules.html`, `content-api-rule-form.html`

**业务模块（13）**: `category-list.html`, `tag-list.html`, `tag-config.html`, `page-list.html`, `page-config.html`, `friendlink-list.html`, `friendlink-category-list.html`, `friendlink-config.html`, `guestbook-list.html`, `guestbook-config.html`, `advert-list.html`, `advert-position-list.html`, `advert-config.html`

**代码生成（2）**: `codegen-list.html`, `codegen-add.html`

**自定义 API（2）**: `customapi-list.html`, `customapi-form.html`

**模块配置（1）**: `module-config-base.html`

**微信模块（12）**: `wechat-config.html`, `wechat-config-base.html`, `wechat-user-list.html`, `wechat-group-list.html`, `wechat-scene-list.html`, `wechat-message-list.html`, `wechat-menu.html`, `wechat-material-list.html`, `wechat-auto-reply-list.html`, `wechat-mass-send.html`, `wechat-mass-send-list.html`, `wechat-diagnostics.html`

### 5.6 自定义修改

- **修改主题**: 编辑 `css/style.css`
- **修改菜单**: 编辑 `js/layout.js` 中的菜单配置
- **新增页面**: 复制现有页面模板，调用 `RskyCMSAdmin.request` 即可

---

## 六、admin-layui/ 传统方案

### 6.1 部署

直接将 `backend/public/admin-layui/` 整个目录部署到任意静态服务器：

**修改 API 地址**：

编辑 `js/config.js`：

```javascript
window.RskyCMSAdmin = window.RskyCMSAdmin || {};

RskyCMSAdmin.config = {
  apiBaseURL: 'https://your-domain.com/api/admin/v1',
  routePrefix: '/api/admin/v1',
  siteName: 'RskyCMS',
  version: '1.0.0'
};
```

### 6.2 目录结构

```
admin-layui/
├── lib/                             # 第三方库（CDN 加载）
│   ├── layui/                      # Layui 2.9（CDN）
│   ├── jquery/                     # jQuery 3.x（CDN）
│   └── bootstrap/                   # Bootstrap（CDN）
├── js/                              # 公共 JS
│   ├── config.js                   # 全局配置
│   ├── store.js                    # 状态管理
│   ├── request.js                  # jQuery Ajax 封装
│   └── admin.js                    # 主框架逻辑
├── css/
│   └── admin.css                   # 自定义样式
├── index.html                      # 主框架（侧边栏 + 标签页）
├── login.html                      # 登录页
└── views/                          # 子页面（42 个）
    └── dashboard.html              # 仪表盘
    └── ... 其他业务页面
```

### 6.3 公共模块

| 模块 | 职责 |
| :--- | :--- |
| `js/config.js` | API 地址、站点名、版本号等 |
| `js/store.js` | Token / userInfo 持久化（localStorage） |
| `js/request.js` | 基于 jQuery `$.ajax` 的 HTTP 封装 |
| `js/admin.js` | 主框架逻辑（菜单渲染、Tab 切换、退出登录） |

### 6.4 主框架

`index.html` 使用 Layui 的 layout 布局：

- 头部：Logo + 折叠按钮 + 用户菜单
- 左侧：侧边栏菜单（树形）
- 主体：Layui Tab 标签页（支持关闭）
- 子页面通过 **iframe** 嵌入到 Tab 内容区

这种结构便于：
- 多页面同时操作
- 独立刷新单个子页
- 减少状态污染

### 6.5 入口流程

1. 访问 `login.html`
2. 登录成功跳转到 `index.html`
3. 侧边栏菜单由 `js/admin.js` 动态渲染
4. 点击菜单项添加 Tab，通过 iframe 加载 `views/{page}.html`
5. 关闭 Tab 销毁对应 iframe

### 6.6 页面列表（共 44 个）

**基础页（2）**: `login.html`, `index.html`

**系统管理（8）**: `admin-list.html`, `admin-profile.html`, `role-list.html`, `menu-list.html`, `config-list.html`, `module-list.html`, `nav-list.html`, `user-group-list.html`, `user-list.html`

**内容模块（5）**: `content-list.html`, `content-category-list.html`, `content-config.html`, `content-api-rules.html`, `content-api-rule-form.html`

**业务模块（13）**: `category-list.html`, `tag-list.html`, `tag-config.html`, `page-list.html`, `page-config.html`, `friendlink-list.html`, `friendlink-category-list.html`, `friendlink-config.html`, `guestbook-list.html`, `guestbook-config.html`, `advert-list.html`, `advert-position-list.html`, `advert-config.html`

**仪表盘（1）**: `dashboard.html`

**代码生成（2）**: `codegen-list.html`, `codegen-add.html`

**自定义 API（2）**: `customapi-list.html`, `customapi-form.html`

**微信模块（12）**: `wechat-config.html`, `wechat-config-base.html`, `wechat-user-list.html`, `wechat-group-list.html`, `wechat-scene-list.html`, `wechat-message-list.html`, `wechat-menu.html`, `wechat-material-list.html`, `wechat-auto-reply-list.html`, `wechat-mass-send.html`, `wechat-mass-send-list.html`, `wechat-diagnostics.html`

### 6.7 自定义修改

- **修改主题**: 编辑 `css/admin.css`
- **修改菜单**: 编辑 `js/admin.js`
- **新增子页**: 复制 `views/` 下现有模板，调用 `RskyCMSAdmin.request` 即可

---

## 七、API 接口约定

### 7.1 接口前缀

所有后台 API 统一前缀：

```
/api/admin/v1/
```

### 7.2 认证方式

- **方式**: Bearer Token (JWT)
- **Header**: `Authorization: Bearer <token>`
- **登录端点**: `POST /api/admin/v1/auth/login`
- **用户信息**: `GET /api/admin/v1/auth/info`

### 7.3 统一响应格式

```json
{
  "code": 200,
  "data": { /* 业务数据 */ },
  "msg": "success"
}
```

| 字段 | 类型 | 说明 |
| :--- | :--- | :--- |
| `code` | number | 业务状态码，200 或 0 表示成功 |
| `data` | object/array | 业务数据 |
| `msg` | string | 提示信息（错误时为错误消息） |
| `type` | string | 错误类型（特殊错误如微信未配置） |

### 7.4 关键端点

| 端点 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/auth/login` | POST | 登录 |
| `/auth/logout` | POST | 登出 |
| `/auth/info` | GET | 当前用户信息 |
| `/admin/list` | POST | 管理员列表 |
| `/admin/add` | POST | 添加管理员 |
| `/admin/edit/{id}` | POST | 编辑管理员 |
| `/admin/delete/{id}` | POST | 删除管理员 |
| `/role/list` | POST | 角色列表 |
| `/menu/list` | POST | 菜单树 |
| `/content/list` | POST | 内容列表 |
| `/module/list` | POST | 模块列表 |
| `/wechat/*` | POST | 微信相关接口 |

---

## 八、构建与部署

### 8.1 开发环境

```bash
# 1. 启动后端
cd backend
php -S 0.0.0.0:8000 -t public

# 2. 启动 admin 开发服务器
cd admin
npm run dev
# 访问 http://localhost:5173/admin/
```

### 8.2 测试环境

```bash
# 构建测试版本
cd admin
npm run build:test
# 部署到测试服务器 backend/public/admin/
```

### 8.3 生产环境

```bash
# 1. 构建生产版本
cd admin
npm run build:prod

# 2. 部署到生产
# 将 dist/* 拷贝到生产服务器 backend/public/admin/
rsync -avz dist/ user@server:/path/to/backend/public/admin/

# 3. 配置 Nginx
# 参考以下 Nginx 配置
```

### 8.4 Nginx 配置参考

```nginx
server {
    listen 80;
    server_name your-domain.com;

    # 完整 SPA 后台
    location /admin/ {
        alias /path/to/rsky-cms/backend/public/admin/;
        index index.html;
        try_files $uri $uri/ /admin/index.html;

        location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
            expires 30d;
            add_header Cache-Control "public, immutable";
        }
    }

    # CDN 方案后台
    location /admin-cdn/ {
        alias /path/to/rsky-cms/backend/public/admin-cdn/;
        index login.html;
    }

    # Layui 方案后台
    location /admin-layui/ {
        alias /path/to/rsky-cms/backend/public/admin-layui/;
        index login.html;
    }

    # API 反向代理
    location /api/admin/ {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    }
}
```

### 8.5 Docker 部署

```dockerfile
FROM node:20-alpine AS builder
WORKDIR /app
COPY admin/package*.json ./
RUN npm install
COPY admin/ ./
RUN npm run build:prod

FROM nginx:alpine
COPY --from=builder /app/dist/ /usr/share/nginx/html/admin/
COPY backend/public/admin-cdn /usr/share/nginx/html/admin-cdn/
COPY backend/public/admin-layui /usr/share/nginx/html/admin-layui/
```

---

## 九、常见问题

### 9.1 完整 SPA 开发环境跨域问题

**问题**: 开发环境请求后端 API 出现 CORS 错误。

**解决**: `vite.config.ts` 已内置代理：

```typescript
server: {
  port: 5173,
  proxy: {
    '/api/admin/v1': {
      target: env.VITE_PROXY_TARGET || 'http://localhost:8000',
      changeOrigin: true
    }
  }
}
```

确认 `.env.development` 中 `VITE_API_BASE_URL` 使用相对路径 `/api/admin/v1`。

### 9.2 刷新页面 404

**问题**: 生产环境刷新页面出现 404。

**解决**: Nginx 必须配置 `try_files` 让所有路由指向 `index.html`：

```nginx
location /admin/ {
    try_files $uri $uri/ /admin/index.html;
}
```

### 9.3 登录后跳转回登录页

**问题**: 输入正确账号密码登录后仍被重定向到登录页。

**排查步骤**:
1. 检查后端 `.env` 中 `JWT_SECRET` 配置
2. 浏览器控制台查看 Token 是否正确存储
3. 检查 `/auth/info` 接口是否正常返回
4. 确认 CORS 配置允许前端域名
5. 查看 `VITE_API_BASE_URL` 是否与后端地址一致

### 9.4 自动路由页面不显示

**问题**: `views/modules/` 下新增页面无法访问。

**排查步骤**:
1. 检查文件命名是否符合规范（大驼峰 + 功能词）
2. **重启开发服务器**（自动扫描仅在启动时执行）
3. 查看 `VITE_ENABLE_ROUTE_LOG=true` 时的路由注册日志
4. 检查 TypeScript 编译错误
5. 特殊路径需配置 `src/config/routeMappings.json`

### 9.5 构建后静态资源 404

**问题**: 构建后页面空白，控制台报 404。

**解决**: 检查 `.env.production` 中 `VITE_BASE_PATH` 与实际部署路径一致：

```env
VITE_BASE_PATH=/admin/   # 末尾必须包含斜杠
```

### 9.6 Element Plus 图标不显示

**问题**: 图标组件未渲染。

**解决**: `main.ts` 已全局注册所有 Element Plus 图标，也可按需导入：

```typescript
// 按需导入
import { Document, Setting, User } from '@element-plus/icons-vue'
```

### 9.7 CDN 方案页面空白

**问题**: `admin-cdn/` 页面打开后空白。

**排查步骤**:
1. 检查浏览器控制台是否有 404（CDN 资源未加载）
2. 确认外网可访问 `cdn.jsdelivr.net`
3. 检查 `js/config.js` 中 `apiBaseURL` 是否正确
4. 确认 `libs/` 目录完整（vue, element-plus, icons）

### 9.8 Layui 方案 Tab 不工作

**问题**: 点击菜单无反应或 Tab 无法关闭。

**解决**: 确保 `index.html` 中正确引入：

```html
<script src="https://cdn.jsdelivr.net/npm/layui@2.9.21/dist/layui.js"></script>
<script src="js/admin.js"></script>
```

并保证 `js/admin.js` 中 `layui.element` 模块正确初始化。

### 9.9 主题切换不生效

**问题**: 切换主题后界面无变化。

**解决**:
1. 确认 `src/theme/index.ts` 中存在对应主题预设
2. 检查 `applyThemeToDocument` 是否被调用
3. 清除 `localStorage` 中的 `rskycms_settings` 后重试
4. 检查 CSS 变量是否被组件正确引用

### 9.10 微信接口提示未配置

**问题**: 调用微信相关接口提示"微信公众号服务未配置"。

**解决**:
1. 进入 `/module/wechat/config` 填写公众号 AppID/AppSecret
2. 启用"微信公众号服务"总开关
3. 后端 `.env` 配置 `WECHAT_APP_ID` 和 `WECHAT_APP_SECRET`
4. 重启后端服务

---

## 十、技术栈总览

### 10.1 完整 SPA 方案 (admin/)

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 框架 | Vue | ^3.5.47 |
| 语言 | TypeScript | ^6.0.3 |
| 构建工具 | Vite | ^8.4.3 |
| UI 组件库 | Element Plus | ^2.14.9 |
| 图标库 | @element-plus/icons-vue | ^2.3.2 |
| 路由 | Vue Router | ^5.7.1 |
| 状态管理 | Pinia | ^4.1.0 |
| 状态管理（替代） | zustand-vue | ^1.0.0-beta.24 |
| HTTP 请求 | Axios | ^1.22.0 |
| 富文本编辑器 | @vueup/vue-quill | ^1.5.5 |
| 安全净化 | DOMPurify | ^3.5.1 |
| 进度条 / 二维码 | nprogress / qrcode | ^0.2.0 / ^1.5.4 |

### 10.2 CDN 方案 (admin-cdn/)

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 框架 | Vue | 3.x (CDN) |
| UI 组件库 | Element Plus | 2.x (CDN) |
| 图标库 | element-plus-icons | 2.x (CDN) |
| HTTP 请求 | fetch API | 浏览器原生 |
| Markdown 渲染 | marked | 最新版 |

### 10.3 Layui 方案 (admin-layui/)

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| UI 框架 | Layui | 2.9.21 (CDN) |
| JavaScript 库 | jQuery | 3.x (CDN) |
| CSS 框架 | Bootstrap | 5.x (CDN) |
| HTTP 请求 | jQuery Ajax | - |
| 布局 | iframe 多标签 | - |

---

## 十一、版本历史

| 版本 | 日期 | 变更 |
| :--- | :--- | :--- |
| 1.0.0 | 2024-12 | 首版发布，三大后台方案同时提供 |
| 1.1.0 | 2025-03 | 完整 SPA 引入 8 套主题、组合式函数 |
| 1.2.0 | 2025-06 | 自动路由扫描、routeMappings 特殊映射 |

---

**RskyCMS Admin** - 一套代码，三种体验，灵活部署
