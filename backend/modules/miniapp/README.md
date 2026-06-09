# 微信小程序模块

RskyCMS 微信小程序插件，基于 uni-app + Vue3 + uView Pro + 无界微前端架构，提供小程序端完整功能，包括用户登录、页面管理、H5 页面嵌入、分享等。

## 模块信息

- 模块代码: `miniapp`
- 版本: `1.0.0`
- 作者: `RskyCMS`
- 类型: `功能模块`

## 功能特性

1. 微信小程序用户系统（wx.login + openid/unionid + JWT 鉴权）
2. 页面管理（后台配置小程序展示页面，支持原生/单页/内容/自定义 URL 四种类型）
3. H5 页面嵌入（小程序端 web-view / H5 端无界微前端双模式）
4. 页面级分享元数据（标题/描述/图片，支持自定义和默认值）
5. 模块配置（AppID/AppSecret/无界开关/前端域名）
6. 用户管理（小程序用户列表、状态管理、删除）

## 安装说明

### 1. 安装模块

在管理后台 **模块管理** 中找到「微信小程序」模块，点击安装。安装过程会自动创建以下数据表：

- `rsky_miniapp_page` — 小程序页面配置表
- `rsky_miniapp_user` — 小程序用户表

### 2. 配置模块

安装后进入 **微信小程序 > 小程序配置**，填写以下配置：

| 配置项 | 说明 | 必填 |
|--------|------|------|
| AppID | 微信小程序 AppID | 是 |
| AppSecret | 微信小程序 AppSecret | 是 |
| 启用无界微前端 | H5 模式是否使用 wujie 嵌入（默认关闭） | 否 |
| 前端域名 | RskyCMS 前端访问域名（如 https://rsky.com） | 是 |

### 3. 配置小程序项目

#### 3.1 安装依赖

```bash
cd miniprogram
npm install
```

#### 3.2 配置 AppID

编辑 `miniprogram/src/manifest.json`，将 `mp-weixin.appid` 替换为你的小程序 AppID：

```json
{
  "mp-weixin": {
    "appid": "你的小程序AppID"
  }
}
```

#### 3.3 配置后端 API 地址

编辑 `miniprogram/src/utils/api.js`，修改 `BASE_URL` 为你的后端地址：

```javascript
const BASE_URL = 'https://你的域名/api/v1/miniapp'
```

## 预览与调试

### H5 模式预览

```bash
cd miniprogram
npm run dev:h5
```

浏览器访问 `http://localhost:5175/`，可直接查看页面效果。H5 模式下无界微前端功能可用。

### 微信小程序预览

1. 编译小程序代码：

```bash
cd miniprogram
npm run dev:mp-weixin
```

2. 打开**微信开发者工具**，导入 `miniprogram/dist/dev/mp-weixin` 目录

3. 在微信开发者工具中预览、调试、上传

### 真机扫码预览

在微信开发者工具中点击「预览」按钮，生成二维码，用微信扫码在手机上预览。

## 页面管理

### 页面类型说明

| 类型 | 说明 | URL 生成规则 |
|------|------|-------------|
| 原生页面 | 小程序内置页面（首页/页面列表） | 不需要 URL |
| 单页 | 关联 RskyCMS 单页管理模块的页面 | `{前端域名}/page/{单页路径}` |
| 内容 | 关联 RskyCMS 内容管理模块的文章 | `{前端域名}/content/{内容ID}` |
| 自定义 URL | 手动输入完整 URL | 直接使用输入的 URL |

### 页面配置字段

| 字段 | 说明 | 必填 |
|------|------|------|
| 标题 | 页面显示标题 | 是 |
| 图标 | 页面图标（uView Pro 图标名） | 否 |
| 排序 | 显示排序（越小越靠前） | 否 |
| H5 来源 | 原生/单页/内容/自定义 URL | 是 |
| 关联单页 | H5 来源为「单页」时选择 | 条件必填 |
| 关联内容 | H5 来源为「内容」时选择 | 条件必填 |
| 自定义 URL | H5 来源为「自定义 URL」时填写 | 条件必填 |
| 分享标题 | 分享卡片标题（留空使用页面标题） | 否 |
| 分享描述 | 分享卡片描述 | 否 |
| 分享图片 | 分享卡片缩略图 URL | 否 |
| 状态 | 启用/禁用 | 是 |

### URL 缓存机制

页面保存时，系统会根据 H5 来源类型自动计算完整 URL 并缓存到 `webview_url_cached` 字段，避免运行时重复拼接。缓存规则：

- **单页**：`{前端域名}/page/{单页路径}`
- **内容**：`{前端域名}/content/{内容ID}`
- **自定义 URL**：直接使用输入值
- **原生**：留空

> 前端域名来自模块配置中的 `frontend_domain` 字段，通过 `FrontendDomain::resolve()` 四级域名回退机制获取。

## 用户系统

### 登录流程

1. 小程序调用 `wx.login()` 获取 `code`
2. 将 `code` 发送到后端 `/api/v1/miniapp/login` 接口
3. 后端调用微信 `jscode2session` API 获取 `openid`/`unionid`/`session_key`
4. 后端生成 JWT Token（有效期 30 天）返回给小程序
5. 小程序将 Token 存储到本地，后续请求自动携带

### 用户数据

小程序用户表 `rsky_miniapp_user` 存储以下信息：

| 字段 | 说明 |
|------|------|
| openid | 微信小程序用户唯一标识 |
| unionid | 微信开放平台统一标识（需绑定开放平台） |
| session_key | 会话密钥（用于数据解密） |
| nickname | 昵称 |
| avatar_url | 头像 URL |
| phone | 手机号 |
| status | 状态（1正常 0禁用） |

### 用户信息更新

小程序端可通过 `/api/v1/miniapp/update` 接口更新用户昵称、头像、手机号等信息。

## 分享功能

### 分享元数据

每个页面可配置独立的分享元数据：

- **分享标题**：分享卡片标题，留空则使用页面标题
- **分享描述**：分享卡片描述文字
- **分享图片**：分享卡片缩略图 URL

### 分享配置获取

小程序端通过 `/api/v1/miniapp/share-config?page_id=xxx` 接口获取指定页面的分享配置。

### 默认分享配置

当页面未配置分享元数据时，使用以下默认值：

- 标题：站点名称（来自全局配置）
- 描述：站点描述
- 图片：站点 Logo

## H5 页面嵌入

### 双模式架构

小程序采用条件编译实现双模式 H5 页面嵌入：

| 目标平台 | 嵌入方式 | 说明 |
|----------|----------|------|
| 微信小程序 | 原生 `<web-view>` 组件 | 小程序环境不支持 wujie，使用原生组件 |
| H5 浏览器 | 无界微前端（wujie） | 更好的用户体验，支持子应用 keepalive |

### WebView 页面

小程序端通过 `pages/webview/webview` 页面加载 H5 内容：

1. 页面接收 `url` 参数（来自后台配置的 `webview_url_cached`）
2. 小程序端使用 `<web-view :src="url">` 加载
3. H5 端使用 wujie 的 `WujieVue` 组件加载（支持 keepalive）

### 无界微前端配置

在模块配置中启用「无界微前端」后，H5 端会使用 wujie 加载子应用。配置项：

- **启用无界微前端**：开关控制
- **前端域名**：子应用地址来源

## API 接口

### 前台接口（无需鉴权）

| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/v1/miniapp/public-config` | GET | 获取公开配置（AppID 等） |
| `/api/v1/miniapp/pages` | GET | 获取启用的页面列表 |
| `/api/v1/miniapp/page/:id` | GET | 获取页面详情 |
| `/api/v1/miniapp/login` | POST | 小程序登录（code 换 token） |
| `/api/v1/miniapp/update` | POST | 更新用户信息（需 token） |
| `/api/v1/miniapp/share-config` | GET | 获取分享配置 |
| `/api/v1/miniapp/webview-resolve` | GET | 解析 WebView URL |

### 后台接口（需管理员鉴权）

#### 模块配置

| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/miniappconfig/getConfig` | GET | 获取模块配置 |
| `/api/admin/v1/miniappconfig/saveConfig` | POST | 保存模块配置 |

#### 页面管理

| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/miniapppage/list` | GET | 页面列表 |
| `/api/admin/v1/miniapppage/detail/:id` | GET | 页面详情 |
| `/api/admin/v1/miniapppage/add` | POST | 新增页面 |
| `/api/admin/v1/miniapppage/edit/:id` | POST | 编辑页面 |
| `/api/admin/v1/miniapppage/delete/:id` | POST | 删除页面 |
| `/api/admin/v1/miniapppage/batchDelete` | POST | 批量删除页面 |
| `/api/admin/v1/miniapppage/updateStatus/:id` | POST | 更新页面状态 |

#### 用户管理

| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/miniappuser/list` | GET | 用户列表 |
| `/api/admin/v1/miniappuser/detail/:id` | GET | 用户详情 |
| `/api/admin/v1/miniappuser/updateStatus/:id` | POST | 更新用户状态 |
| `/api/admin/v1/miniappuser/delete/:id` | POST | 删除用户 |

## 数据库表结构

### rsky_miniapp_page

| 字段 | 类型 | 说明 |
|------|------|------|
| id | int | 主键 ID |
| title | varchar(100) | 页面标题 |
| icon | varchar(50) | 图标名称 |
| sort | int | 排序 |
| webview_type | varchar(20) | H5 来源类型（native/page/content/custom） |
| webview_url_cached | varchar(500) | 缓存的完整 URL |
| share_title | varchar(100) | 分享标题 |
| share_desc | varchar(255) | 分享描述 |
| share_image_url | varchar(500) | 分享图片 URL |
| status | tinyint | 状态（1启用 0禁用） |
| create_time | datetime | 创建时间 |
| update_time | datetime | 更新时间 |

### rsky_miniapp_user

| 字段 | 类型 | 说明 |
|------|------|------|
| id | int | 主键 ID |
| openid | varchar(100) | 微信 openid |
| unionid | varchar(100) | 微信 unionid |
| session_key | varchar(100) | 会话密钥 |
| nickname | varchar(100) | 昵称 |
| avatar_url | varchar(500) | 头像 URL |
| phone | varchar(20) | 手机号 |
| status | tinyint | 状态（1正常 0禁用） |
| create_time | datetime | 创建时间 |
| update_time | datetime | 更新时间 |

## 小程序项目结构

```
miniprogram/
├── src/
│   ├── pages/
│   │   ├── index/index.vue       # 首页（页面导航）
│   │   ├── pages/pages.vue       # 页面列表
│   │   └── webview/webview.vue   # H5 容器（条件编译）
│   ├── components/
│   │   └── page-card/page-card.vue  # 页面卡片组件
│   ├── utils/
│   │   ├── api.js                # 请求封装（自动 token）
│   │   ├── auth.js               # 登录态管理
│   │   └── share.js              # 分享消息工厂
│   ├── App.vue                   # 根组件
│   ├── main.js                   # 入口（注册 uView Pro）
│   ├── pages.json                # 路由 + tabBar + easycom
│   ├── manifest.json             # uni-app 配置
│   ├── uni.scss                  # 全局 SCSS（uView Pro 主题）
│   └── index.html                # H5 入口
├── package.json
└── vite.config.js
```

## 技术栈

| 技术 | 版本 | 说明 |
|------|------|------|
| uni-app | 4.66 | 跨平台框架（Vue3 模式） |
| Vue | 3.4+ | 前端框架 |
| uView Pro | 0.6.5 | UI 组件库（80+ 组件，easycom 自动引入） |
| wujie | 1.0.x | 微前端框架（H5 端使用） |
| Vite | 5.x | 构建工具 |
| sass | 1.63.2 | CSS 预处理器 |

## 注意事项

1. **AppID 和 AppSecret** 必须与微信小程序后台配置一致，否则登录接口会失败
2. **前端域名** 必须是 HTTPS 协议，小程序 web-view 组件要求 URL 必须在小程序后台的业务域名列表中
3. **业务域名配置**：在微信小程序后台 > 开发管理 > 开发设置 > 业务域名中添加你的前端域名
4. **sass 版本锁定**：uView Pro 要求 sass 版本为 `1.63.2`，sass-loader 版本为 `10.4.1`，过高或过低会导致编译异常
5. **easycom 配置**：`pages.json` 中的 easycom 规则修改后需要重新编译项目
6. **条件编译**：webview 页面使用 `<!-- #ifdef H5 -->` / `<!-- #ifndef H5 -->` 区分平台，不要删除这些注释
7. **JWT Token 有效期**：默认 30 天，过期后需要重新登录
8. **webview_url_cached**：页面保存时自动计算并缓存，修改前端域名后需要重新编辑保存相关页面

## 菜单结构

- 微信小程序
  - 小程序配置
  - 页面管理
  - 用户管理
