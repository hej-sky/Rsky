# 微信小程序插件（miniapp）实施计划

## 一、目标概述

基于现有 RskyCMS 插件架构，**零入侵**地新增 `miniapp` 插件：

- 后端：模块化、可卸载（标准 `modules/{code}/` 目录结构）
- 复用现有：`Page` / `Content` 模型的 slug、`FrontendDomain::resolve()` 域名解析、`ModuleConfigTrait` 配置读写、`AutoRouteService` 自动路由
- 不修改：`page` / `content` / `customapi` / `wechat` 任何已有文件
- 小程序端：**uni-app + Vue3 + uView Pro + 无界微前端** 完整源码

## 二、技术栈

| 层面 | 技术 | 说明 |
|------|------|------|
| **宿主框架** | uni-app + Vue3 | 一套代码编译微信小程序/H5/App |
| **UI 框架** | uView Pro | 基于 Vue3 彻底重构的 uni-app UI 框架，80+ 组件，多端适配 |
| **H5 容器** | 无界微前端 (`wujie`) | H5 编译目标下嵌入 RskyCMS 前台 H5 页面，支持 props 通信、保活、预加载 |
| **小程序 H5 容器** | 原生 `<web-view>` | 微信小程序编译目标下用原生组件（无界是 H5 技术无法在小程序运行） |
| **后端** | ThinkPHP 8 插件 | 标准模块结构，零入侵 |
| **后台前端** | Vue3 + Element Plus | admin 项目，与现有模块一致 |

### 2.1 降级策略说明

**不是出错降级，而是编译时自动适配**：

| 编译目标 | H5 容器技术 | 原因 |
|---------|-----------|------|
| H5 | 无界微前端 (`wujie`) | 支持子应用保活、props 通信、预加载，体验更好 |
| 微信小程序 | 原生 `<web-view>` | 无界基于 WebComponent + iframe，小程序环境不支持，必须用原生组件 |

代码层面通过 uni-app **条件编译**实现：
```vue
<!-- #ifdef H5 -->
<view id="wujie-container" />  <!-- H5端用无界 -->
<!-- #endif -->
<!-- #ifndef H5 -->
<web-view :src="h5Url" />      <!-- 小程序端用原生web-view -->
<!-- #endif -->
```

### 2.2 uView Pro 集成方式

- 安装：`npm i uview-pro`
- 入口注册：`main.js` 中 `app.use(uviewPro)`
- 全局样式：`uni.scss` 中引入 uView Pro 主题变量
- 组件使用：`<u-navbar>` / `<u-list>` / `<u-cell>` / `<u-card>` / `<u-button>` 等

### 2.3 无界微前端集成方式

- 安装：`npm i wujie`
- RskyCMS 前台（已存在的 H5 站点）直接作为**无界子应用**，零修改
- 主应用通过 `Wujie` 实例加载子应用，传递 props（token、userId、pageId）
- 支持子应用保活（`alive: true`），切换页面不重新加载

## 三、关键能力矩阵

| 能力 | 实现位置 | 调用方 |
|------|---------|--------|
| 页面配置 CRUD | 后端 `MiniappPageController` + 表 `rsky_miniapp_page` | 后台 |
| webview URL 三种来源（单页/内容/自定义） | 后端自动拼接并缓存 `webview_url_cached` | 小程序端 |
| 小程序用户体系 | 后端 `MiniappUserController` + `MiniappApi::jscode2session` + 表 `rsky_miniapp_user` | 小程序端 |
| 页面级分享元数据 | 后端 `MiniappShareController::config`，字段 `share_title/image/desc` | 小程序端 `onShareAppMessage` |
| 模块配置（AppID/Secret） | `module.json` + `MiniappConfigController` + `ModuleConfigTrait` | 后台 |
| 无界 H5 嵌入 | 小程序 `pages/webview/webview.vue` + 后端 `MiniappWebviewController::resolve` | H5 编译目标 |
| 原生 web-view 嵌入 | 小程序 `pages/webview/webview.vue` 条件编译 | 小程序编译目标 |

## 四、文件清单

### 4.1 后端模块（11 个新文件 + 2 个编辑）

```
backend/modules/miniapp/
├── module.json                                    # 新建：模块声明
└── backend/
    ├── sql/
    │   ├── install.sql                            # 新建：建表 rsky_miniapp_page / rsky_miniapp_user
    │   └── uninstall.sql                          # 新建：删表
    ├── model/
    │   ├── MiniappPage.php                        # 新建：页面模型
    │   └── MiniappUser.php                        # 新建：小程序用户模型
    ├── service/
    │   └── MiniappApi.php                         # 新建：封装 jscode2session
    └── controller/
        ├── IndexController.php                    # 新建：前台公开 API 统一入口（extends index\BaseController）
        ├── MiniappConfigController.php            # 新建：getConfig/saveConfig（AppID/Secret）
        ├── MiniappPageController.php              # 新建：页面 CRUD
        ├── MiniappUserController.php              # 新建：小程序登录
        ├── MiniappShareController.php             # 新建：分享元数据
        └── MiniappWebviewController.php           # 新建：webview URL 动态解析 + 无界配置
```

> **IndexController** 是前台公开 API 的统一入口，继承 `index\BaseController`（无需鉴权），
> 内部转发调用其他控制器的公开方法，避免小程序端直接访问后台控制器。

**编辑：**
- `backend/composer.json` —— 在 `autoload.psr-4` 末尾追加 `miniapp` 模块命名空间
- `admin/src/config/routeMappings.json` —— 在 `special_routes` 中追加 `MiniappConfig: "config"`

### 4.2 后台前端（3 个新文件）

```
admin/src/views/modules/miniapp/
├── MiniappConfig.vue                              # 新建：模块配置页（AppID/AppSecret/无界域名白名单）
├── MiniappPageList.vue                            # 新建：页面列表
└── MiniappPageConfig.vue                          # 新建：页面配置弹窗（webview 来源选择 + 分享元数据）
```

### 4.3 小程序端（uni-app + Vue3 + uView Pro + 无界，约 16 个新文件）

```
miniprogram/
├── package.json                                   # 新建：npm 依赖（uview-pro、wujie）
├── vite.config.js                                 # 新建：vite 配置（uni-app vue3 模式）
├── index.html                                     # 新建：H5 入口
├── App.vue                                        # 新建：根组件（globalData、登录态）
├── main.js                                        # 新建：入口（createSSRApp + uView Pro 注册）
├── pages.json                                     # 新建：页面路由 + tabBar
├── manifest.json                                  # 新建：uni-app 应用配置（小程序 AppID）
├── uni.scss                                       # 新建：全局 SCSS 变量（uView Pro 主题）
├── README.md                                      # 新建：HBuilderX / vue-cli 打开指引
├── utils/
│   ├── api.js                                     # 新建：uni.request 封装（自动加 token、错误处理）
│   ├── auth.js                                    # 新建：uni.login + token 管理
│   └── share.js                                   # 新建：onShareAppMessage 工厂（页面级分享元数据）
├── pages/
│   ├── index/index.vue                            # 新建：启动页/首页（uView Pro 布局）
│   ├── pages/pages.vue                            # 新建：页面列表（u-list / u-cell / page-card）
│   └── webview/webview.vue                        # 新建：H5 容器（条件编译：H5→wujie / 小程序→web-view）
├── components/
│   └── page-card/
│       └── page-card.vue                          # 新建：页面卡片组件（u-card）
└── static/
    └── logo.png                                   # 新建：占位 logo
```

## 五、数据库表设计

### 5.1 `rsky_miniapp_page`（页面配置表）

| 字段 | 类型 | 说明 |
|------|------|------|
| `id` | int PK | 主键 |
| `title` | varchar(100) | 小程序端显示标题 |
| `native_path` | varchar(255) | 原生页面路径（如 `pages/pages/pages`） |
| `icon` | varchar(255) | 图标 URL |
| `webview_type` | varchar(20) NULL | `null`=纯原生 / `page`=单页 / `content`=内容 / `custom`=自定义 |
| `webview_target_id` | int NULL | 关联单页/内容主键 |
| `webview_url` | text NULL | `custom` 时手动输入；其他类型由后端生成 |
| `webview_url_cached` | text NULL | 缓存完整 URL（含域名），减少运行时拼接 |
| `sort` | int | 排序 |
| `status` | tinyint | 1启用 0禁用 |
| `share_title` | varchar(100) NULL | 分享标题 |
| `share_image` | varchar(500) NULL | 分享图片 URL |
| `share_desc` | varchar(255) NULL | 分享描述 |
| `require_login` | tinyint(1) | 是否需要登录 |
| `create_time` | datetime | 创建时间 |
| `update_time` | datetime | 更新时间 |

### 5.2 `rsky_miniapp_user`（小程序用户表）

| 字段 | 类型 | 说明 |
|------|------|------|
| `id` | int PK | 主键 |
| `openid` | varchar(64) UNIQUE | 小程序 openid |
| `unionid` | varchar(64) NULL | 跨端 unionid（关联公众号 wechat 模块预留） |
| `nickname` | varchar(100) | 昵称 |
| `avatar_url` | varchar(500) | 头像 |
| `gender` | tinyint | 性别 0未知 1男 2女 |
| `country` | varchar(50) | 国家 |
| `province` | varchar(50) | 省份 |
| `city` | varchar(50) | 城市 |
| `language` | varchar(20) | 语言 |
| `session_key` | varchar(100) | 微信 session_key（仅服务端使用，绝不返回前端） |
| `first_visit_time` | datetime | 首次访问时间 |
| `last_visit_time` | datetime | 最后访问时间 |
| `visit_count` | int | 访问次数 |
| `status` | tinyint(1) | 1正常 0禁用 |
| `create_time` | datetime | 创建时间 |
| `update_time` | datetime | 更新时间 |

## 六、API 设计

### 6.1 后台（`api/admin/v1/`，需鉴权）

| 路由 | 方法 | 方法名 | 说明 |
|------|------|--------|------|
| `miniappconfig/getConfig` | GET | `getConfig` | 读取 AppID/Secret 等 |
| `miniappconfig/saveConfig` | POST | `saveConfig` | 保存配置 |
| `miniapppage/list` | GET | `list` | 页面列表（含分页、搜索） |
| `miniapppage/detail/:id` | GET | `detail` | 页面详情 |
| `miniapppage/add` | POST | `add` | 新增（自动拼接 webview_url_cached） |
| `miniapppage/edit/:id` | POST | `edit` | 编辑（重新拼接缓存） |
| `miniapppage/delete/:id` | POST | `delete` | 删除 |
| `miniapppage/batchDelete` | POST | `batchDelete` | 批量删除 |
| `miniapppage/updateStatus/:id` | POST | `updateStatus` | 启用/禁用 |

### 6.2 前台（`api/v1/`，小程序端调用，无鉴权但限流）

| 路由 | 方法 | 方法名 | 说明 |
|------|------|--------|------|
| `miniapppage/pages` | GET | `pages` | 拉取所有启用的页面 |
| `miniapppage/page/:id` | GET | `page` | 单页面详情（带完整 webview_url） |
| `miniappwebview/resolve` | GET | `resolve` | 动态解析 webview URL + 无界配置 |
| `miniappshare/config` | GET | `config` | 分享元数据，参数 `?page_id=X` |
| `miniappuser/login` | POST | `login` | jscode2session，返回自定义 token |
| `miniappuser/update` | POST | `update` | 更新用户资料 |
| `miniappconfig/public` | GET | `public` | 公开配置（miniapp_name、版本号） |

## 七、关键逻辑实现要点

### 7.1 webview URL 拼接（MiniappPageController::add / edit）

```php
// 关键代码：三种 webview 来源 → 完整 URL
// webview_type 决定拼接策略，零入侵地复用现有 Page/Content 模型的 slug
$cachedUrl = match ($data['webview_type']) {
    'page'    => self::buildUrlForPage($data['webview_target_id']),
    'content' => self::buildUrlForContent($data['webview_target_id']),
    'custom'  => $data['webview_url'],
    default   => null,  // 纯原生页
};
$data['webview_url_cached'] = $cachedUrl;
```

复用 `app\library\FrontendDomain::resolve($moduleCode)` —— 单页/内容各自走自己的域名 fallback。

### 7.2 无界微前端配置（MiniappWebviewController::resolve）

```php
// 关键代码：返回 wujie 加载所需的 URL + 配置
// H5 编译目标用 wujie 嵌入，小程序编译目标用原生 web-view
public function resolve()
{
    $pageId = request()->param('page_id', 0);
    $page = MiniappPage::find($pageId);
    if (!$page) {
        return $this->error('页面不存在');
    }

    // 读取模块配置，判断是否启用无界
    $config = $this->getConfig();
    $useWujie = ($config['use_wujie'] ?? false)
        && in_array($page->webview_type, ['page', 'content']);

    return $this->success([
        'url'      => $page->webview_url_cached,
        'useWujie' => $useWujie,
        'pageId'   => $page->id,
        'title'    => $page->title,
    ]);
}
```

### 7.3 小程序登录（MiniappUserController::login）

```php
// 关键代码：code → openid/unionid/session_key
$result = MiniappApi::jscode2session($code);
// UPSERT 到 miniapp_user 表，更新 last_visit_time/visit_count
// 用 session_key 生成 30 天有效的 JWT 返回给小程序
```

### 7.4 分享元数据（MiniappShareController::config）

```php
// 关键代码：返回小程序 onShareAppMessage 所需字段
return $this->success([
    'title'    => $page->share_title  ?: $page->title,
    'imageUrl' => $page->share_image  ?: $page->icon,
    'desc'     => $page->share_desc   ?: '',
    'path'     => "/pages/webview/webview?id={$pageId}",
]);
```

### 7.5 小程序端核心逻辑

**`utils/auth.js`**：管理 `uni.login` 流程 + token 持久化
```javascript
// 关键代码：uni.login → 后端 jscode2session → token 存储
export async function ensureLogin() {
  let token = uni.getStorageSync('miniapp_token')
  if (token) return token
  const [err, loginRes] = await uni.login({ provider: 'weixin' })
  if (err) throw err
  const res = await api.post('/miniappuser/login', { code: loginRes.code })
  token = res.data.token
  uni.setStorageSync('miniapp_token', token)
  return token
}
```

**`utils/api.js`**：统一 `uni.request` 封装
```javascript
// 关键代码：统一 baseURL、自动加 token、错误处理
const BASE_URL = ''  // 由 manifest.json 或运行时配置注入
export function request(method, url, data = {}) {
  const token = uni.getStorageSync('miniapp_token')
  return new Promise((resolve, reject) => {
    uni.request({
      url: BASE_URL + url,
      method,
      data,
      header: { 'Authorization': token ? `Bearer ${token}` : '' },
      success: (res) => {
        if (res.statusCode === 200 && res.data.code === 0) {
          resolve(res.data)
        } else {
          uni.showToast({ title: res.data.msg || '请求失败', icon: 'none' })
          reject(res.data)
        }
      },
      fail: reject
    })
  })
}
```

**`utils/share.js`**：页面级分享元数据工厂
```javascript
// 关键代码：根据 pageId 异步拉取分享元数据
// 黑名单页面不挂载 onShareAppMessage，确保分享按钮不出现
export function useShareMessage(getPageId) {
  return {
    async onShareAppMessage() {
      const pageId = typeof getPageId === 'function' ? getPageId() : getPageId
      const res = await api.get(`/miniappshare/config?page_id=${pageId}`)
      return {
        title: res.data.title,
        path: res.data.path,
        imageUrl: res.data.imageUrl
      }
    }
  }
}
```

**`pages/webview/webview.vue`**（核心页面，条件编译）：
```vue
<template>
  <view class="webview-container">
    <!-- #ifdef H5 -->
    <!-- H5端：使用无界微前端嵌入 RskyCMS 前台 H5 页面 -->
    <u-loading-page v-if="loading" loading-text="正在加载页面..." />
    <view v-else id="wujie-container" :style="{ height: windowHeight + 'px' }" />
    <!-- #endif -->

    <!-- #ifndef H5 -->
    <!-- 小程序端：使用原生 web-view 组件 -->
    <web-view :src="h5Url" />
    <!-- #endif -->
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { onLoad } from '@dcloudio/uni-app'
import { request } from '@/utils/api'
import { useShareMessage } from '@/utils/share'

// #ifdef H5
import { startApp } from 'wujie'
// #endif

const loading = ref(true)
const h5Url = ref('')
const pageId = ref('')
const windowHeight = ref(0)

onLoad(async (query) => {
  pageId.value = query.id
  // 关键代码：从后端获取 webview URL 和无界配置
  const res = await request('GET', `/miniappwebview/resolve?page_id=${query.id}`)
  h5Url.value = res.data.url

  // #ifdef H5
  // 关键代码：H5端初始化无界子应用
  if (res.data.useWujie) {
    initWujie(res.data)
  }
  // #endif

  loading.value = false
})

// #ifdef H5
// 关键代码：无界子应用初始化
function initWujie(config) {
  const token = uni.getStorageSync('miniapp_token')
  const sysInfo = uni.getSystemInfoSync()
  windowHeight.value = sysInfo.windowHeight

  startApp({
    name: `miniapp-page-${pageId.value}`,
    url: config.url,
    el: '#wujie-container',
    props: {
      // 向 H5 子应用传递数据（零修改 RskyCMS 前台）
      token,
      pageId: pageId.value,
      platform: 'miniapp',
    },
    alive: true,  // 子应用保活，切换不重新加载
    sync: true,   // URL 同步
  })
}
// #endif

// 关键代码：页面级分享（复用工具函数）
defineOptions(useShareMessage(() => pageId.value))
</script>
```

**`pages/pages/pages.vue`**（uView Pro 页面列表）：
```vue
<template>
  <view class="page-list-container">
    <u-navbar title="页面列表" :border="true" :placeholder="true" />
    <u-list @scrolltolower="loadMore">
      <u-list-item v-for="item in pageList" :key="item.id">
        <page-card
          :title="item.title"
          :icon="item.icon"
          :webview-type="item.webview_type"
          :require-login="item.require_login"
          @click="goToPage(item)"
        />
      </u-list-item>
    </u-list>
    <u-loadmore :status="loadStatus" />
  </view>
</template>

<script setup>
import { ref } from 'vue'
import { onLoad } from '@dcloudio/uni-app'
import { request } from '@/utils/api'
import { ensureLogin } from '@/utils/auth'
import PageCard from '@/components/page-card/page-card.vue'

const pageList = ref([])
const loadStatus = ref('loadmore')

onLoad(async () => {
  await ensureLogin()
  await loadPages()
})

async function loadPages() {
  loadStatus.value = 'loading'
  const res = await request('GET', '/miniapppage/pages')
  pageList.value = res.data
  loadStatus.value = 'nomore'
}

function goToPage(item) {
  // 关键代码：跳转到 webview 页（H5 容器）
  uni.navigateTo({ url: `/pages/webview/webview?id=${item.id}` })
}
</script>
```

**`pages/index/index.vue`**（首页）：
```vue
<template>
  <view class="index-container">
    <u-navbar title="首页" :border="false" />
    <view class="welcome-section">
      <u-icon name="home" size="60" color="#007AFF" />
      <text class="welcome-text">{{ appName }}</text>
    </view>
    <u-button type="primary" @click="goToPages" class="enter-btn">
      进入页面
    </u-button>
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { ensureLogin } from '@/utils/auth'
import { request } from '@/utils/api'

const appName = ref('')

onMounted(async () => {
  await ensureLogin()
  const res = await request('GET', '/miniappconfig/public')
  appName.value = res.data.miniapp_name || '微信小程序'
})

function goToPages() {
  uni.navigateTo({ url: '/pages/pages/pages' })
}
</script>
```

## 八、与现有模块的复用关系

| 复用点 | 现有实现 | 本插件用法 |
|--------|---------|-----------|
| 模块配置读写 | `app\library\ModuleConfigTrait` | `MiniappConfigController` 直接 `use` |
| 前台域名解析 | `app\library\FrontendDomain::resolve()` | 拼接 webview URL 时调用 |
| 自动路由 | `AutoRouteService` 扫描控制器 | 5 个控制器零配置自动注册 |
| Page slug 访问 | `Page::where('slug', ...)->find()` | `buildUrlForPage()` 中复用 |
| Content slug 访问 | `Content::where('slug', ...)->find()` | `buildUrlForContent()` 中复用 |
| 列表查询+分页 | `BaseController::listQuery()` | `MiniappPageController::list()` 复用 |
| 响应统一封装 | `BaseController::success()/error()` | 所有控制器继承 |
| JWT 生成 | `firebase/php-jwt` | 小程序用户登录 token |

**不修改任何已有文件**（除 `composer.json` 加 PSR-4、`routeMappings.json` 加 1 行）。

## 九、UI 设计要点

### 9.1 后台 MiniappPageConfig.vue（核心交互）

新增/编辑页面时，「H5 来源」用 `el-radio-group`：
- **纯原生页** —— 隐藏 webview 配置
- **单页** —— 弹出 `el-select` 拉取 Page 列表（`/api/admin/v1/page/list`）
- **内容** —— 弹出 `el-select` 拉取 Content 列表（`/api/admin/v1/content/list`）
- **自定义 URL** —— 显示 `el-input` 让用户输入完整 URL

「分享设置」分组：标题/图片（UploadImage 上传）/描述。

### 9.2 后台 MiniappConfig.vue（模块配置）

- AppID / AppSecret 输入框
- 无界微前端开关（`use_wujie`）
- 业务域名清单展示（提示管理员在小程序后台配置）

### 9.3 小程序端页面布局

- 首页：uView Pro `<u-navbar>` + `<u-icon>` + `<u-button>`
- 页面列表：`<u-list>` + `<u-list-item>` + `<page-card>` 组件
- webview 页：条件编译（H5→无界 / 小程序→web-view）
- page-card 组件：`<u-card>` 封装，显示标题/图标/webview类型标签

## 十、验证步骤

### 10.1 后端编译/语法

```powershell
cd d:\gitee\rsky-cms\backend
composer dump-autoload
php -l modules/miniapp/backend/controller/MiniappConfigController.php
# (其他 4 个控制器同样检查)
```

### 10.2 后台前端构建

```powershell
cd d:\gitee\rsky-cms\admin
npm run build
```

### 10.3 安装/功能验证

1. 后台 → 模块管理 → 看到「微信小程序」模块 → 点击安装
2. 检查 `rsky_miniapp_page` 和 `rsky_miniapp_user` 两张表已创建
3. 后台 → 微信小程序 → 模块配置 → 填写 AppID/AppSecret → 保存
4. 后台 → 微信小程序 → 页面列表 → 新增页面：
   - 选「单页」→ 从下拉选一个 page → 保存 → 数据库 `webview_url_cached` 自动填充
   - 选「自定义」→ 输入 `https://example.com` → 保存
5. 用 postman 调 `GET /api/v1/miniapppage/pages` → 返回启用页面数组，含完整 URL

### 10.4 uni-app 编译验证

```bash
cd miniprogram
npm install
npm run dev:mp-weixin    # 微信小程序
# 编译产物在 unpackage/dist/dev/mp-weixin/，用微信开发者工具打开
```

### 10.5 零入侵验证

```powershell
cd d:\gitee\rsky-cms
git status
# 应仅新增文件（backend/modules/miniapp/ + miniprogram/ + admin/src/views/modules/miniapp/）
# 编辑文件：backend/composer.json、admin/src/config/routeMappings.json
# 绝不应有 page/content/customapi/wechat 已有文件被修改
```

## 十一、风险与注意事项

1. **微信小程序后台域名白名单** —— 管理员需在「微信公众平台 → 小程序后台 → 开发设置 → 业务域名」中配置 webview 允许的 H5 域名
2. **session_key 存储** —— 仅服务端使用，**绝不返回给小程序端**
3. **token 设计** —— 使用 `firebase/php-jwt`，30 天过期，小程序端存 `uni.setStorageSync`
4. **无界仅 H5 可用** —— 小程序端用 `<web-view>` 降级，这是编译时自动适配不是错误
5. **AutoRouteService 缓存** —— 新增控制器后需 `php think clear` 清路由缓存
6. **uView Pro justify 属性** —— 微信小程序不支持 `<u-row justify>` 的 flex 布局，需用其他方式

## 十二、模块菜单

```json
"menus": [
  { "name": "模块配置", "path": "/module/miniapp/config", "component": "MiniappConfig", "sort": 0 },
  { "name": "页面列表", "path": "/module/miniapp/pages", "component": "MiniappPageList", "sort": 1 }
]
```

`MiniappPageConfig` 复用为编辑弹窗，不单独占菜单。

## 十三、实施顺序

1. 后端模型 + SQL（4 文件：2 model + install.sql + uninstall.sql）
2. 后端 service（1 文件：MiniappApi.php）
3. 后端 6 个控制器（含 IndexController 公开 API 统一入口）
4. 更新 `composer.json` + `routeMappings.json`
5. 后台 3 个 Vue 组件
6. 小程序项目骨架（package.json + vite.config.js + index.html + App.vue + main.js + pages.json + manifest.json + uni.scss）
7. 小程序 3 个 utils（api.js / auth.js / share.js）
8. 小程序 3 个 .vue 页面（index / pages / webview）
9. 小程序 1 个 .vue 组件（page-card）
10. 模块 `module.json`
11. 构建验证 + 安装验证 + 零入侵验证

## 十四、实施进度

| 步骤 | 状态 | 说明 |
|------|------|------|
| 1. 后端模型 + SQL | ✅ 已完成 | MiniappPage.php / MiniappUser.php / install.sql / uninstall.sql |
| 2. 后端 service | ✅ 已完成 | MiniappApi.php（jscode2session 封装） |
| 3. 后端 6 个控制器 | ✅ 已完成 | IndexController + 5 个业务控制器 |
| 4. composer.json + routeMappings.json | ✅ 已完成 | PSR-4 命名空间 + special_routes 映射 |
| 5. 后台 3 个 Vue 组件 | ✅ 已完成 | MiniappConfig / MiniappPageList / MiniappPageConfig（import 已修复为 request） |
| 6. 小程序项目骨架 | ✅ 已完成 | package.json / vite.config.js / App.vue / main.js / pages.json / manifest.json / uni.scss |
| 7. 小程序 3 个 utils | ✅ 已完成 | api.js / auth.js / share.js |
| 8. 小程序 3 个 .vue 页面 | ✅ 已完成 | index / pages / webview |
| 9. 小程序 1 个 .vue 组件 | ✅ 已完成 | page-card |
| 10. 模块 module.json | ✅ 已完成 | 菜单声明 + 配置字段 |
| 11. 构建验证 | ✅ 已通过 | admin build 成功 + composer dump-autoload 成功 + 9 个 PHP 文件语法检查通过 + 零入侵验证通过 |
