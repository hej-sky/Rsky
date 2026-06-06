# 完善 page（Vue 3 CDN + Element Plus）项目计划 — 复刻 frontend 全部业务功能

## 概述

将 `backend/public/page` 项目补全，使其功能与 `frontend/`（Vue 3 + Vite + Element Plus + TypeScript）项目的用户端业务功能完全对齐。两个项目共享同一套后端 API（`api/v1`，前台用户端接口），仅需补全前端页面。所有 HTML 关键位置添加中文注释。

## 当前状态分析

### page 项目（已完成 50%）

* **已有 11 个 HTML 页面**：index、login、register、user-center、content-list、content-detail、page-list、page-detail、guestbook、404、test-guestbook

* **公共 JS 模块**（已有）：
  * `js/config.js` — API 基础URL（`/api/v1`）
  * `js/api.js` — fetch 封装（基于原生 fetch + Promise）
  * `js/store.js` — Token/UserInfo 状态管理（基于 Vue reactive）
  * `js/layout.js` — 头部/底部 Vue 组件、菜单树加载

* **公共 UI 库**（已有）：
  * `/static/libs/vue/3.5.34/vue.global.prod.js`、`libs/element-plus/index.full.js`、`libs/element-plus-icons/index.iife.min.js`、`libs/element-plus/index.css`

* **缺失页面**（frontend 已有、page 项目缺失）：
  1. `tag-list.html` — 标签云（按 frontend TagList.vue 复刻）
  2. `friendlink-list.html` — 友情链接（按 FriendlinkList.vue 复刻）
  3. `advert-list.html` — 广告展示（按 AdvertList.vue 复刻）
  4. `feedback-list.html` — 留言/反馈列表（仅用户端查看，不含提交，与 frontend Guestbook.vue 配套展示）
  5. `search.html` — 搜索结果页（搜索内容+单页，frontend 中由 ContentList tag 筛选触达；显式搜索页未实现，但为提升体验新增）
  6. `profile.html` — 扩展个人资料页（与 frontend UserCenter 高级版对齐，含修改密码、会员组状态）
  7. `custom-api.html` — 万能 API 调用展示页（页面化呈现 frontend customapi Demo 的核心示例）

## 实施方案

### 1.1 复用的现有基础设施

* API 基础URL配置（`js/config.js`）
* 请求封装（`js/api.js`，已支持 `get`/`post`，按需扩展 `put`/`del`）
* 状态管理（`js/store.js`，已支持 login/logout/updateUserInfo/fetchUserInfo）
* 头部/底部组件（`js/layout.js` 中的 `HeaderComponent` 和 `FooterComponent`）
* 站点配置加载（`js/layout.js` 中的 `loadConfig`）
* 导航菜单加载（`js/layout.js` 中的 `loadNavTree`）

### 1.2 需新增的 7 个页面

| 页面 | 功能说明 | 主要 API | 对应 frontend 文件 |
|------|---------|---------|------------------|
| `tag-list.html` | 标签云：所有标签 + 热门标签（按 count 排序），点击跳转到 content-list 带 tag 参数 | `GET /tag/all` | `modules/tag/TagList.vue` |
| `friendlink-list.html` | 友情链接网格：logo/名称/描述，新标签页打开链接 | `GET /friendlink/all` | `modules/friendlink/FriendlinkList.vue` |
| `advert-list.html` | 广告展示：支持 image/text/custom 三种类型，点击记录并跳转 | `GET /advert/all`、`POST /advert/click/:id` | `modules/advert/AdvertList.vue` |
| `feedback-list.html` | 用户端留言列表（仅查看、不能提交；提交用 guestbook.html） | `GET /guestbook/frontList` | 配合 `Guestbook.vue` 补充 |
| `search.html` | 搜索结果：URL 参数 `?keyword=xxx`，搜索内容/单页 | `GET /content/list?keyword=`、`GET /page/all?keyword=` | 前端无对应文件（新增） |
| `profile.html` | 完整个人资料：编辑昵称/邮箱/手机/性别/生日 + 修改密码 + 会员组状态 | `POST /user/update`、`POST /user/change-password`、`GET /user/groups` | `UserCenter.vue` 高级版 |
| `custom-api.html` | 万能 API 调用示例：分类内容、关键词搜索、JOIN 查询等，复制即用 | `GET /custom-api/:rule_key` | `modules/customapi/CustomApiDemo.vue` 简化版 |

### 1.3 不创建的页面

* 插件 demo 入口页（DemoIndex 等）— 按用户要求不创建
* 各插件独立 demo 子页面（AdvertDemo/ContentDemo/PageDemo 等）— 不创建

### 1.4 各页面设计要点

#### tag-list.html
- 顶部标题"标签云" + 描述
- 卡片：所有标签（按 id 分配不同 type 颜色）+ 热门标签 Top 10
- 点击标签跳转到 `content-list.html?tag=xxx`

#### friendlink-list.html
- 网格布局（auto-fill minmax 250px）
- 每项含 logo/名称/描述，hover 效果
- `target="_blank"` 打开链接

#### advert-list.html
- 网格布局（auto-fill minmax 300px）
- 三种类型渲染分支：`image`（图片+overlay 标题）、`text`（标题+描述+链接图标）、`custom`（v-html 渲染）
- 点击时：先 `POST /advert/click/:id`，再 `window.open(advert.link)`

#### feedback-list.html
- 仅展示已审核的留言（不暴露表单）
- 与 guestbook.html 互补：guestbook 用于提交，feedback-list 用于浏览

#### search.html
- URL 参数 `?keyword=xxx`
- 顶部搜索框（可重新输入搜索）
- 标签页切换：内容 / 单页
- 显示分页

#### profile.html
- 用户资料卡片：头像、用户名、昵称、邮箱、手机、性别、生日
- 三个按钮：编辑资料、修改密码、退出登录
- 弹窗表单
- 修改密码：旧密码 + 新密码 + 确认密码
- API: `POST /user/change-password`

#### custom-api.html
- 三个示例场景：
  1. 通过 `latest-news` 规则获取最新内容
  2. 通过 `category-articles` 规则按分类查询
  3. 通过 `search-articles` 规则关键词搜索
- 每个场景含：规则键名输入、参数输入、调用按钮、结果表格展示
- 提供复制按钮（复制 fetch 代码片段）

### 1.5 js/api.js 增强

当前 `js/api.js` 仅支持 `get`/`post`，新增 `put`/`del` 方法（向后兼容，不影响现有页面）。

## 关键设计决策

1. **API 路径**：与 frontend 共享 `api/v1` 前缀
2. **UI 框架**：复用 Element Plus CDN
3. **认证**：复用 `RskyCMS.store`（已支持 localStorage 持久化）
4. **布局**：复用 `RskyCMS.layout.HeaderComponent` 和 `FooterComponent`
5. **新增页面**遵循现有模式：HTML + Vue 3 setup() + 公共模块
6. **关键位置添加中文注释**：页面用途、API 端点、变量、函数、业务逻辑

## 验证步骤

1. 启动后端服务 `php think run`
2. 访问 `http://localhost:8000/page/index.html`
3. 逐页测试：登录、内容浏览、标签、友链、广告、留言、用户中心、搜索、万能API
4. 对比 frontend 项目，确认所有业务功能一致
