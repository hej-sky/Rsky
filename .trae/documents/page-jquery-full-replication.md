# 完善 page-jquery（jQuery + Bootstrap 5.3.3）项目计划 — 复刻 frontend 全部业务功能

## 概述

将 `backend/public/page-jquery` 项目补全，使其功能与 `frontend/`（Vue 3 + Vite + Element Plus + TypeScript）项目的用户端业务功能完全对齐。两个项目共享同一套后端 API（`api/v1`）。每页独立 HTML 文件，通过 `location.href` 跳转。所有 HTML/JS 关键位置添加中文注释。

## 当前状态分析

### page-jquery 项目（已完成 50%）

* **已有 8 个 HTML 页面**：index、login、register、user、content、content-detail、page-detail、guestbook、404

* **公共 JS 模块**（已有）：
  * `js/config.js` — API 基础URL（`/api/v1`）、token 键、用户信息键
  * `js/ajax.js` — jQuery `$.Deferred` + `$.ajax` 封装，含 token 自动注入、401 跳转登录
  * `js/common.js` — `loadSiteConfig`、`renderHeader`、`renderFooter`、`renderPagination`、`showEmpty`、`showLoading`、`showError`、`formatTime`、`getQueryParam`、`setUserInfo`、`getUserInfo`、`setWechatUserInfo`、`getWechatUserInfo`、`showMessage`

* **公共 UI 库**（已有）：
  * `lib/jQuery/3.7.0/jquery.min.js`
  * `lib/bootstrap/5.3.3/css/bootstrap.min.css`、`lib/bootstrap/5.3.3/js/bootstrap.bundle.min.js`

* **缺失页面**（frontend 已有、page-jquery 项目缺失）：
  1. `page-list.html` — 单页列表（与 page 项目对应，page-jquery 缺）
  2. `tag-list.html` — 标签云
  3. `friendlink-list.html` — 友情链接
  4. `advert-list.html` — 广告展示
  5. `feedback-list.html` — 留言/反馈列表
  6. `search.html` — 搜索结果页
  7. `profile.html` — 完整个人资料
  8. `custom-api.html` — 万能 API 调用展示页

## 实施方案

### 1.1 复用的现有基础设施

* API 基础URL配置（`js/config.js`）
* jQuery Ajax 封装（`js/ajax.js`，已支持 get/post/put/del/getToken/setToken/isLoggedIn/showMessage）
* 通用函数（`js/common.js` 中的所有工具函数）
* Bootstrap 5.3.3 + jQuery 3.7.0

### 1.2 需新增的 8 个页面

| 页面 | 功能说明 | 主要 API | 对应 frontend 文件 |
|------|---------|---------|------------------|
| `page-list.html` | 单页列表：标题、描述、更新时间，点击进入详情 | `GET /page/all` | `modules/page/PageList.vue` |
| `tag-list.html` | 标签云：所有标签 + 热门标签，点击跳转带 tag 参数 | `GET /tag/all` | `modules/tag/TagList.vue` |
| `friendlink-list.html` | 友情链接：logo/名称/描述网格布局 | `GET /friendlink/all` | `modules/friendlink/FriendlinkList.vue` |
| `advert-list.html` | 广告展示：三种类型（image/text/custom） | `GET /advert/all`、`POST /advert/click/:id` | `modules/advert/AdvertList.vue` |
| `feedback-list.html` | 用户端留言列表（仅查看） | `GET /guestbook/frontList` | 配合 `Guestbook.vue` |
| `search.html` | 搜索结果：内容+单页，URL `?keyword=xxx` | `GET /content/list?keyword=`、`GET /page/all?keyword=` | 前端无对应（新增） |
| `profile.html` | 完整个人资料：基本信息+修改密码+会员组状态 | `POST /user/update`、`POST /user/change-password` | `UserCenter.vue` |
| `custom-api.html` | 万能 API 调用示例 | `GET /custom-api/:rule_key` | `CustomApiDemo.vue` 简化版 |

### 1.3 不创建的页面

* 插件 demo 入口页 — 按用户要求不创建
* 各插件独立 demo 子页面 — 不创建

### 1.4 各页面设计要点

#### page-list.html
- 简洁列表样式：标题、描述、更新时间
- 点击跳转 `page-detail.html?slug=xxx`
- 面包屑：首页 > 单页列表

#### tag-list.html
- 所有标签：使用 Bootstrap `badge` + 不同颜色（按 id 分配）
- 热门标签 Top 10：使用 `badge bg-warning`
- 点击跳转 `content.html?tag=xxx`

#### friendlink-list.html
- Bootstrap `row` + `col` 网格（`col-12 col-sm-6 col-md-4`）
- 每项含 logo/占位符、名称、描述
- `target="_blank"` 打开链接

#### advert-list.html
- 网格布局（`row` + `col-md-4`）
- 三种类型渲染：
  - image：`<img>` + 渐变 overlay 标题
  - text：标题+描述+箭头图标
  - custom：直接渲染 `v-html` 风格（jQuery 用 `.html()`）
- 点击：`$.post('/advert/click/'+id)` 后 `window.open(advert.link)`

#### feedback-list.html
- 仅展示已审核留言
- 与 guestbook.html 互补

#### search.html
- URL 参数 `?keyword=xxx`
- 顶部搜索框（`form-inline`）
- 标签页切换：Bootstrap Nav tabs（内容 / 单页）
- 分页：复用 `common.renderPagination`

#### profile.html
- Bootstrap card：头像、用户名、昵称、邮箱、手机、性别、生日
- 三个按钮：编辑资料、修改密码、退出登录
- 弹窗：使用 Bootstrap Modal
- 修改密码：旧密码 + 新密码 + 确认密码

#### custom-api.html
- 三个示例：latest-news、category-articles、search-articles
- 每个示例含：规则键名输入、参数输入、调用按钮、结果表格
- 提供"复制代码"按钮

### 1.5 js/common.js 增强

按需扩展：
- `getQueryParam(name)` — 已有，确认行为
- `setUserInfo/getUserInfo` — 已有，确认
- 新增 `setQueryParam`（可选）

## 关键设计决策

1. **API 路径**：与 frontend 共享 `api/v1` 前缀
2. **UI 框架**：使用 Bootstrap 5.3.3 + 原生 jQuery
3. **认证**：复用 `RskyCMS.ajax` 的 token 机制
4. **布局**：复用 `RskyCMS.common.renderHeader` / `renderFooter`
5. **页面结构**：独立 HTML 文件，`$(function() { ... })` 中编写业务逻辑
6. **关键位置添加中文注释**：页面用途、API 端点、函数说明、业务逻辑

## 验证步骤

1. 启动后端服务 `php think run`
2. 访问 `http://localhost:8000/page-jquery/index.html`
3. 逐页测试：登录、内容、单页、标签、友链、广告、留言、用户中心、搜索、万能API
4. 对比 frontend 项目，确认所有业务功能一致
