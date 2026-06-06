# Page 目录 CDN 版本实施计划

## 目标

在项目根目录新建 `page/` 目录，使用 Vue 3 + Element Plus CDN 引入方式，每个页面为独立的 `.html` 文件，页面内使用 Vue 语法，以静态页面展示方式复刻 `backend/public/page/` 的全部功能和 UI。

## 技术方案

### 第三方依赖（下载到本地）

所有第三方库文件下载保存到 `page/libs/` 目录。

| 库                  | 本地路径                                        |
| ------------------ | ------------------------------------------- |
| Vue 3              | `/static/libs/vue/3.5.34/vue.global.prod.js`                   |
| Element Plus JS    | `libs/element-plus/index.full.js`           |
| Element Plus CSS   | `libs/element-plus/index.css`               |
| Element Plus Icons | `libs/element-plus-icons/index.iife.min.js` |

> 不需要 Vue Router，页面通过普通超链接跳转。

### 核心替代方案

| 原项目技术               | CDN 版替代                                 |
| ------------------- | --------------------------------------- |
| Vite 构建             | 无需构建，直接浏览器加载                            |
| TypeScript          | 纯 JavaScript                            |
| Axios               | 原生 `fetch` API 封装                       |
| Pinia              | Vue 3 `reactive` API                    |
| SFC (.vue 文件)       | HTML 内直接写 Vue 模板 + `<script>` 中 setup() |
| Vue Router          | 普通超链接跳转 + URL 参数传递                      |
| ES Module import    | `<script>` 标签按顺序加载                      |

### 路由方案

**不使用 Vue Router**，每个页面是独立的 HTML 文件：

* 页面跳转：`<a href="content-detail.html?id=123">`

* 获取参数：`const urlParams = new URLSearchParams(window.location.search); const id = urlParams.get('id');`

* 返回上一页：`history.back()`

## 目录结构

```
page/
├── libs/                       # 第三方库（本地保存）
│   ├── vue.global.prod.js
│   ├── element-plus/
│   │   ├── index.full.js
│   │   └── index.css
│   └── element-plus-icons/
│       └── index.iife.min.js
├── css/
│   └── style.css               # 全局自定义样式
├── js/
│   ├── config.js               # RskyCMS.config - API 基础 URL 等配置
│   ├── api.js                  # RskyCMS.api - fetch 封装
│   ├── store.js                # RskyCMS.store - 用户状态管理
│   └── layout.js               # 动态插入 Header/Footer 的辅助函数
├── index.html                  # 首页
├── login.html                  # 登录页
├── register.html               # 注册页
├── user-center.html            # 用户中心
├── content-list.html           # 内容列表
├── content-detail.html         # 内容详情
├── page-detail.html            # 单页详情
├── guestbook.html              # 留言板
├── feedback-list.html          # 反馈列表
├── feedback-view.html          # 反馈详情
└── 404.html                    # 404 页面
```

> **注意**：`feedback-list.html`、`feedback-view.html` 属于信息反馈模块的页面，可能不应归入核心前端 CDN，建议后续考虑移至模块专属目录。

## 实施步骤

### 步骤 1：创建目录结构、下载第三方库

* 创建 `page/`、`page/libs/`、`page/libs/element-plus/`、`page/libs/element-plus-icons/`、`page/css/`、`page/js/` 目录

* 从 `backend/public/page/libs/` 或项目已有的第三方库目录复制已下载的第三方库文件

### 步骤 2：编写 css/style.css

* 提取所有页面共用的样式（header、footer、main 布局等）

### 步骤 3：编写 js/config.js

* 全局 `RskyCMS.config` 对象，包含 `apiBaseURL`（默认 `http://localhost:8000/api/v1`）

> **注意**：`apiBaseURL` 应为前端 API 基础路径 `/api/v1`，不应包含多余的路径段。

### 步骤 4：编写 js/api.js

* 全局 `RskyCMS.api` 对象，`get(url, params)` 和 `post(url, data)` 方法

* 自动拼接 baseURL，响应拦截，403 静默处理，超时 10 秒

### 步骤 5：编写 js/store.js

* 全局 `RskyCMS.store` 对象，`state`（token, userInfo, isLoggedIn）

* `setToken`, `setUser`, `logout`, `fetchUserInfo`, `updateUserInfo`, `login`, `register` 方法

### 步骤 6：编写 js/layout.js

* 提供 `injectHeader(app)` 和 `injectFooter(app)` 辅助函数

* 自动加载导航树、站点配置、登录状态

* 在页面初始化时调用，将 header/footer 插入到指定位置

### 步骤 7：编写各页面 HTML 文件

每个 HTML 文件结构：

```html
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8" />
  <title>RskyCMS - 页面名</title>
  <link rel="stylesheet" href="libs/element-plus/index.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div id="app">
    <!-- Header 占位 -->
    <div id="header-placeholder"></div>
    
    <!-- 页面主要内容 -->
    <main class="rsky-main">
      <el-card v-for="item in list" :key="item.id" @click="goTo('content-detail.html?id=' + item.id)">
        <h4>{{ item.title }}</h4>
      </el-card>
    </main>
    
    <!-- Footer 占位 -->
    <div id="footer-placeholder"></div>
  </div>

  <script src="/static/libs/vue/3.5.34/vue.global.prod.js"></script>
  <script src="libs/element-plus/index.full.js"></script>
  <script src="libs/element-plus-icons/index.iife.min.js"></script>
  <script src="js/config.js"></script>
  <script src="js/api.js"></script>
  <script src="js/store.js"></script>
  <script src="js/layout.js"></script>
  <script>
    const { createApp, ref, onMounted } = Vue;
    
    createApp({
      setup() {
        // 页面逻辑
      }
    }).use(ElementPlus).mount('#app');
  </script>
</body>
</html>
```

各页面功能：

* `index.html` - 首页（Banner + 最新内容 + 微信登录）

* `login.html` - 登录页

* `register.html` - 注册页

* `user-center.html` - 用户中心

* `content-list.html` - 内容列表（分类筛选 + 分页）

* `content-detail.html` - 内容详情（URL 参数 `?id=xxx`）

* `page-detail.html` - 单页详情（URL 参数 `?id=xxx`）

* `guestbook.html` - 留言板

* `feedback-list.html` - 反馈列表

* `feedback-view.html` - 反馈详情（URL 参数 `?id=xxx`）

* `404.html` - 404 页面

### 步骤 8：验证和测试

* 使用 HTTP 服务器启动 `page/` 目录

* 逐页验证所有功能

## 关键设计决策

1. **无 Vue Router**：每个 HTML 文件独立运行，通过超链接跳转
2. **URL 参数传递**：`?id=123` 格式，`URLSearchParams` 解析
3. **全局命名空间**：`RskyCMS.config`, `RskyCMS.api`, `RskyCMS.store`, `RskyCMS.layout`
4. **Header/Footer 复用**：通过 `layout.js` 动态注入
5. **fetch 替代 axios**：原生 fetch，零依赖
6. **Vue Composition API**：直接在 `<script>` 中使用 `createApp`, `setup()`, `ref`, `onMounted` 等

## API 端点对照表

| 模块   | 端点                           | 使用页面                                               |
| ---- | ---------------------------- | -------------------------------------------------- |
| 用户登录 | `POST /user/login`           | login.html                                         |
| 用户注册 | `POST /user/register`        | register.html                                      |
| 用户信息 | `GET /user/info`             | user-center.html                                   |
| 更新用户 | `POST /user/update`          | user-center.html                                   |
| 内容列表 | `GET /content/list`          | index.html, content-list.html, content-detail.html |
| 内容详情 | `GET /content/detail/:id`    | content-detail.html                                |
| 单页详情 | `GET /page/detail/:id`       | page-detail.html                                   |
| 分类列表 | `GET /category/all`          | content-list.html                                  |
| 导航树  | `GET /nav/tree`              | header 组件                                          |
| 站点配置 | `GET /config/list?group=cms` | header, index.html, 404.html, feedback-list.html   |
| 留言列表 | `GET /guestbook/frontList`   | guestbook.html                                     |
| 提交留言 | `POST /guestbook/add`        | guestbook.html                                     |
| 反馈列表 | `GET /feedback/list`         | feedback-list.html                                 |
| 反馈详情 | `GET /feedback/show/:id`     | feedback-view\.html                                |
| 微信配置 | `GET /wechat/config`         | index.html, login.html                             |
| 微信授权 | `GET /wechat/authorize`      | index.html, login.html                             |
| 微信回调 | `GET /wechat/callback`       | index.html, login.html                             |

