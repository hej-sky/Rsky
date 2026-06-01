# 全项目API接口文档计划

## 需求概述

整理 RSky CMS 项目所有API接口，包括路由位置、控制器/模型位置、入参、返回值、调用路径等，输出为一份完整的 `.md` 文档，供任何前端开发者使用原生 JS、jQuery、Ajax、Axios、Fetch 等任意方式自由调用。

## 现有系统分析

### 技术栈

* **后端**：ThinkPHP 8 + MySQL，路由文件 `backend/route/app.php`

* **管理后台**：Vue3 + Element Plus + TypeScript，路径 `admin/`

* **前台**：Vue3 + Element Plus + TypeScript，路径 `frontend/`

* **路由前缀**：前台 `api/v1`，后台 `api/admin/v1`

### 路由注册机制

1. **手动路由**：在 `route/app.php` 中显式定义（特殊接口、需模块验证的接口等）
2. **自动路由**：通过 `AutoRouteService` 自动扫描控制器并注册（模块后台CRUD接口）
3. **模块检查**：部分接口使用 `checkModule()` 函数验证模块是否安装启用

### 自动路由命名规则

* 控制器 `AdminController` → 路由 `content`（去掉Controller后缀，转小写）

* 方法 `list()` → `GET api/v1/content/list`

* 方法 `add()` → `POST api/v1/content/add`

* 方法 `edit($id)` → `POST api/v1/content/edit/:id`

* 方法 `delete($id)` → `POST api/v1/content/delete/:id`

### 后台自动路由规则

* 驼峰转短横线：`WechatAutoReply` → `wechat-auto-reply`

* 方法名映射：`list` → `list`，`getAll` → `get-all`

## 文档结构设计

文档分为以下几个部分：

### 1. 基础说明

* 路由前缀说明（前台/后台）

* 认证方式（Token 获取、Header 设置）

* 统一响应格式

* HTTP 方法约定（GET 查询，POST 增删改）

### 2. 公开接口（无需登录）

* 验证码

* 用户注册/登录

* 系统配置读取

* 分类/导航列表

* 微信授权/JSSDK

### 3. 前台用户接口（需登录）

* 用户信息/更新/修改密码

### 4. 后台管理接口（需登录 + 权限）

按模块分组：

* 系统管理（管理员、角色、菜单、系统配置）

* 用户管理（用户CRUD、会员组、内容权限）

* 内容模块（内容CRUD、权限配置、API输出规则）

* 单页模块（单页CRUD、权限配置）

* 标签模块（标签CRUD）

* 广告模块（广告+广告位CRUD）

* 友情链接（分类+链接CRUD）

* 留言模块（留言CRUD、审核）

* 微信模块（配置、用户、菜单、消息、素材、群发、自动回复、分组、场景码）

* 代码生成器（CRUD、生成、预览）

* 万能API（规则管理）

* 模块管理（安装、卸载、配置）

### 5. 万能API自定义接口

* 自定义SQL接口调用方式

* 参数绑定说明

* 调用示例

### 6. 自动路由说明

* 自动路由生成规则

* 如何扩展自定义模块接口

### 7. 调用示例

每种调用方式各提供完整示例：

* 原生 Fetch API

* Axios

* jQuery Ajax

* 原生 XMLHttpRequest

* 原生 JavaScript（封装函数）

## 实施步骤

### 第1步：创建文档文件

在 `tool/` 目录下创建 `api-docs/RSky_CMS_API_Documentation.md`

### 第2步：编写基础说明章节

* 路由前缀、认证方式、响应格式、HTTP方法约定

### 第3步：整理并编写所有手动路由接口文档

逐个分析 `route/app.php` 中的手动路由，提取：

* 路由路径（GET/POST）

* 控制器路径

* 入参（路径参数、Query参数、Body参数）

* 返回值结构

* 是否需要登录/权限

* 是否需要模块检查

### 第4步：整理自动路由接口

根据 AutoRouteService 机制和模块控制器文件，列出自动生成的路由规则

### 第5步：编写调用示例

提供 Fetch、Axios、jQuery Ajax、XMLHttpRequest、原生JS 五种调用方式的完整示例

### 第6步：编写万能API调用说明

* 自定义SQL接口的调用方式

* 参数绑定规则

* 速率限制说明

* 错误处理

## 文件清单

### 新增文件

1. `tool/api-docs/RSky_CMS_API_Documentation.md` — 完整API接口文档

### 参考文件

* `backend/route/app.php` — 所有手动路由定义

* `backend/app/service/AutoRouteService.php` — 自动路由生成逻辑

* `backend/app/controller/**/*.php` — 核心控制器

* `backend/modules/*/controller/*.php` — 模块控制器

* `frontend/src/api/**/*.ts` — 前台API调用定义

* `admin/src/composables/*.ts` — 后台API调用定义

## 文档格式规范

每个接口条目包含：

````markdown
### 接口名称

- **路由**：`GET api/v1/xxx/yyy`
- **控制器**：`app\controller\index\XxxController/yyy`
- **模型**：`app\model\Xxx`
- **鉴权**：无需登录 / 需登录 / 需登录+权限
- **模块检查**：无 / content / page / ...

**入参**：

| 参数 | 类型 | 必填 | 位置 | 说明 |
|------|------|------|------|------|
| id | int | 是 | Path | 记录ID |
| keyword | string | 否 | Query | 搜索关键词 |

**返回值**：

```json
{
  "code": 200,
  "message": "success",
  "data": { ... }
}
````

**调用示例**：

```javascript
// Axios 示例
axios.get('/api/v1/xxx/yyy', { params: { keyword: 'test' } })
  .then(res => console.log(res.data));
```

```

## 注意事项

1. **路由前缀**：文档中所有路由路径都包含完整前缀（`api/v1/` 或 `api/admin/v1/`）
2. **自动路由**：自动路由接口数量众多，文档中以规则说明+示例为主，不逐个列出
3. **微信模块**：微信模块接口最多最复杂，需要重点整理
4. **模块依赖**：标注每个接口依赖的模块，方便开发者判断是否需要安装对应模块
5. **Base URL**：调用示例使用 `http://localhost:8000` 作为默认 Base URL
6. **中文注释**：文档中所有说明使用中文
```

