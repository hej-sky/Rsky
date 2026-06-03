# 完善admin-cdn项目计划 — 复刻admin全部功能

## 概述

将 `backend/public/admin-cdn`（Vue 3 CDN + Element Plus）项目补全，使其功能与主 `admin/`（Vue 3 + Vite + Element Plus + TypeScript）项目完全对齐。项目共享同一套后端 API（`api/admin/v1`），仅需补全前端页面。

## 当前状态分析

### admin-cdn（已完成）

* **已有 34 个 HTML 页面**：登录、仪表盘、管理员管理/资料、角色、菜单、系统配置、模块管理、分类、栏目、内容、单页、用户、广告(3)、友链(3)、留言(2)、标签、微信(12)

* **缺失页面**（已全部补齐）：

  1. `content-config.html` — 内容模块配置
  2. `content-category-list.html` — 内容分类管理
  3. `content-api-rules.html` — API输出规则列表
  4. `content-api-rule-form.html` — API输出规则表单
  5. `page-config.html` — 单页模块配置
  6. `tag-config.html` — 标签模块配置
  7. `codegen-list.html` — 代码生成器列表
  8. `codegen-add.html` — 代码生成器添加/编辑
  9. `customapi-list.html` — 万能API规则列表
  10. `customapi-form.html` — 万能API规则表单
  11. `user-group-list.html` — 会员组管理
  12. `module-config-base.html` — 通用模块配置页

* **已更新**：`js/layout.js` 中的 `PATH_FILE_MAP` 和 `BREADCRUMB_MAP`

## 实施方案

### 1.1 更新 `js/layout.js` — PATH_FILE_MAP 和 BREADCRUMB_MAP

新增映射：

```
'/module/content/config': 'content-config.html'
'/module/content/category/list': 'content-category-list.html'
'/module/content/api-rules': 'content-api-rules.html'
'/module/content/api-rules/form': 'content-api-rule-form.html'
'/module/page/config': 'page-config.html'
'/module/tag/config': 'tag-config.html'
'/module/codegen/list': 'codegen-list.html'
'/module/codegen/add': 'codegen-add.html'
'/module/customapi/list': 'customapi-list.html'
'/module/customapi/form': 'customapi-form.html'
'/module/user/groups': 'user-group-list.html'
'/module/config-base': 'module-config-base.html'
```

### 1.2 新建 12 个 HTML 页面

每个页面遵循 admin-cdn 现有模式：

* 引入 Vue 3 CDN + Element Plus CDN + 公共 JS 模块

* 使用 `store.checkAuth()` + `layout.injectLayout()` 注入布局

* 在 `contentContainer` 中挂载 Vue 应用

* API 调用使用 `RskyCMSAdmin.request`

| 文件                           | 功能        | 对应API                                                                             | 参考Vue页面                  |
| ---------------------------- | --------- | --------------------------------------------------------------------------------- | ------------------------ |
| `content-config.html`        | 内容模块配置    | GET/POST `/content/getConfig`, `/content/saveConfig`                              | ContentConfig.vue        |
| `content-category-list.html` | 内容分类CRUD  | GET/POST `/category/*`                                                           | content/CategoryList.vue |
| `content-api-rules.html`     | API输出规则列表 | GET `/content/api-rules`, POST toggleStatus/copy/delete                           | ApiRuleList.vue          |
| `content-api-rule-form.html` | API输出规则表单 | GET/POST `/content/api-rules/add`, `/content/api-rules/edit/:id`, GET tableFields | ApiRuleForm.vue          |
| `page-config.html`           | 单页模块配置    | GET/POST `/page/getConfig`, `/page/saveConfig`                                    | PageConfig.vue           |
| `tag-config.html`            | 标签模块配置    | GET/POST `/tag/getConfig`, `/tag/saveConfig`                                      | TagConfig.vue            |
| `codegen-list.html`          | 代码生成列表    | GET `/codegen/list`, POST generate/uninstall/cleanup/delete                       | CodegenList.vue          |
| `codegen-add.html`           | 代码生成表单    | GET/POST `/codegen/add`, `/codegen/edit/:id`                                      | CodegenAdd.vue           |
| `customapi-list.html`        | 万能API规则列表 | GET `/custom-api-rule/list`, POST toggleStatus/copy/delete                        | CustomApiRuleList.vue    |
| `customapi-form.html`        | 万能API规则表单 | GET/POST `/custom-api-rule/add`, `/edit/:id`, GET getTableList/getTableFields     | CustomApiRuleForm.vue    |
| `user-group-list.html`       | 会员组管理     | GET/POST `/user-group/*`                                                          | UserGroupList.vue        |
| `module-config-base.html`    | 通用模块配置    | GET/POST `/module/config/:code`                                                   | ModuleConfig.vue         |

## 关键设计决策

1. **API 路径**：共享同一套后端 API，API 路径与 admin Vue 项目一致
2. **UI 框架**：使用 Element Plus 组件
3. **页面架构**：每页独立 HTML + Vue 3 CDN 应用，通过 `window.location.href` 跳转
4. **通用逻辑**：复用已有的 `page-helper.js`、`request.js`、`store.js`、`layout.js`
5. **模块配置页**：使用通用 `module-config-base.html`，通过 URL 参数 `?code=xxx` 区分不同模块

## 验证步骤

1. 启动后端服务 `php think run`
2. 访问 `http://localhost:8000/admin-cdn/login.html` 登录，逐页检查功能
3. 对比 admin Vue 项目，确认所有页面功能对齐
