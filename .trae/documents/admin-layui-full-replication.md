# 完善admin-layui项目计划 — 复刻admin全部功能

## 概述

将 `backend/public/admin-layui`（Layui 2.9 + jQuery）项目补全，使其功能与主 `admin/`（Vue 3 + Vite + Element Plus + TypeScript）项目完全对齐。项目共享同一套后端 API（`api/admin/v1`），仅需补全前端页面。

## 当前状态分析

### admin-layui（已完成）

* **已有 4 个文件**：`login.html`、`index.html`（主框架）、`views/dashboard.html`、`views/content-list.html`

* **缺失 39 个 views/ 子页面**（已全部补齐）

* **已更新**：`js/admin.js` 中的 `PATH_FILE_MAP` 和 `BREADCRUMB_MAP`

## 实施方案

### 1. 更新 `js/admin.js` — PATH_FILE_MAP 和 BREADCRUMB_MAP

新增映射（路径前缀为 `views/`）：

```
'/module/content/config': 'views/content-config.html'
'/module/content/category/list': 'views/content-category-list.html'
'/module/content/api-rules': 'views/content-api-rules.html'
'/module/content/api-rules/form': 'views/content-api-rule-form.html'
'/module/page/config': 'views/page-config.html'
'/module/tag/config': 'views/tag-config.html'
'/module/codegen/list': 'views/codegen-list.html'
'/module/codegen/add': 'views/codegen-add.html'
'/module/customapi/list': 'views/customapi-list.html'
'/module/customapi/form': 'views/customapi-form.html'
'/module/user/groups': 'views/user-group-list.html'
```

### 2. 新建 39 个 views/ 子页面

每个页面遵循 admin-layui 现有模式：

* 引入 Layui CDN + 公共 JS 模块

* 使用 `layui.use()` 加载模块

* 表格使用 `layui.table.render()`

* 表单使用 `layui.form`

* 弹窗使用 `layer.open()`

* API 调用使用 `RskyCMSAdmin.request`

按功能分组：

**系统管理（6个）**

| 文件                         | 功能    |
| -------------------------- | ----- |
| `views/admin-list.html`    | 管理员管理 |
| `views/admin-profile.html` | 管理员资料 |
| `views/role-list.html`     | 角色管理  |
| `views/menu-list.html`     | 菜单管理  |
| `views/config-list.html`   | 系统配置  |
| `views/module-list.html`   | 模块管理  |

**内容管理（4个）**

| 文件                         | 功能     |
| -------------------------- | ------ |
| `views/category-list.html` | 分类管理   |
| `views/nav-list.html`      | 前台栏目管理 |
| `views/page-list.html`     | 单页管理   |
| `views/user-list.html`     | 用户管理   |

**广告模块（3个）**

| 文件                                | 功能    |
| --------------------------------- | ----- |
| `views/advert-list.html`          | 广告管理  |
| `views/advert-config.html`        | 广告配置  |
| `views/advert-position-list.html` | 广告位管理 |

**友情链接模块（3个）**

| 文件                                    | 功能   |
| ------------------------------------- | ---- |
| `views/friendlink-list.html`          | 友情链接 |
| `views/friendlink-config.html`        | 友链配置 |
| `views/friendlink-category-list.html` | 友链分类 |

**留言模块（2个）**

| 文件                            | 功能   |
| ----------------------------- | ---- |
| `views/guestbook-list.html`   | 留言管理 |
| `views/guestbook-config.html` | 留言配置 |

**标签模块（2个）**

| 文件                      | 功能   |
| ----------------------- | ---- |
| `views/tag-list.html`   | 标签管理 |
| `views/tag-config.html` | 标签配置 |

**内容模块（4个）**

| 文件                                 | 功能        |
| ---------------------------------- | --------- |
| `views/content-config.html`        | 内容模块配置    |
| `views/content-category-list.html` | 内容分类管理    |
| `views/content-api-rules.html`     | API输出规则   |
| `views/content-api-rule-form.html` | API输出规则表单 |

**单页模块（1个）**

| 文件                       | 功能     |
| ------------------------ | ------ |
| `views/page-config.html` | 单页模块配置 |

**代码生成模块（2个）**

| 文件                        | 功能     |
| ------------------------- | ------ |
| `views/codegen-list.html` | 代码生成列表 |
| `views/codegen-add.html`  | 代码生成添加 |

**万能API模块（2个）**

| 文件                          | 功能        |
| --------------------------- | --------- |
| `views/customapi-list.html` | 万能API规则   |
| `views/customapi-form.html` | 万能API规则表单 |

**会员组（1个）**

| 文件                           | 功能    |
| ---------------------------- | ----- |
| `views/user-group-list.html` | 会员组管理 |

**微信模块（12个）**

| 文件                                  | 功能     |
| ----------------------------------- | ------ |
| `views/wechat-config.html`          | 微信配置   |
| `views/wechat-config-base.html`     | 微信基础配置 |
| `views/wechat-auto-reply-list.html` | 自动回复   |
| `views/wechat-user-list.html`       | 微信用户   |
| `views/wechat-group-list.html`      | 微信分组   |
| `views/wechat-menu.html`            | 微信菜单   |
| `views/wechat-message-list.html`    | 微信消息   |
| `views/wechat-scene-list.html`      | 场景二维码  |
| `views/wechat-material-list.html`   | 素材管理   |
| `views/wechat-mass-send-list.html`  | 群发记录   |
| `views/wechat-mass-send.html`       | 群发消息   |
| `views/wechat-diagnostics.html`     | 诊断工具   |

## 关键设计决策

1. **API 路径**：共享同一套后端 API，API 路径与 admin Vue 项目一致
2. **UI 框架**：使用 Layui 2.9 组件
3. **页面架构**：每页独立 HTML，通过 iframe 嵌入主框架 Tab 标签页
4. **通用逻辑**：复用已有的 `request.js`、`store.js`、`admin.js`

## 验证步骤

1. 启动后端服务 `php think run`
2. 访问 `http://localhost:8000/admin-layui/login.html` 登录，逐页检查功能
3. 对比 admin Vue 项目，确认所有页面功能对齐
