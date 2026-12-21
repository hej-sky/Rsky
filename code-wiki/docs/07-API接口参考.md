# API 接口参考

本文档详细说明 RskyCMS 前后端分离架构中的主要 API 接口。

---

## 一、路由前缀与命名约定

| 作用域 | 默认前缀 | 可配置项 | 说明 |
|--------|---------|---------|------|
| 前台接口 | `api/v1` | `ROUTE_PREFIX_FRONTEND` | 面向前台展示系统和小程序的公开接口 |
| 后台接口 | `api/admin/v1` | `ROUTE_PREFIX_ADMIN` | 面向管理后台的权限控制接口 |

> 前后缀可在 `backend/.env` 中通过 `ROUTE_PREFIX_FRONTEND` 和 `ROUTE_PREFIX_ADMIN` 自定义。

### 命名约定

- **列表**：`GET /{resource}/list`
- **详情**：`GET /{resource}/detail/:id`
- **新增**：`POST /{resource}/add`
- **编辑**：`POST /{resource}/edit/:id`
- **删除**：`POST /{resource}/delete/:id`
- **配置**：`GET /{resource}/config`（读取）、`POST /{resource}/config`（保存）

### 统一响应格式

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [],
    "total": 0
  }
}
```

| 字段 | 类型 | 说明 |
|------|------|------|
| `code` | number | 业务状态码，200 表示成功，401 未登录，403 无权限，500 服务端错误 |
| `message` | string | 状态描述 |
| `data` | object \| array \| null | 业务数据 |

---

## 二、公开接口（无需鉴权）

### 2.1 管理员登录

```
POST /api/admin/v1/auth/login
Content-Type: application/json

{
  "username": "admin",
  "password": "your_password",
  "captcha": "abcd"
}
```

**响应**：

```json
{
  "code": 200,
  "message": "登录成功",
  "data": {
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6...",
    "admin": {
      "id": 1,
      "username": "admin",
      "nickname": "超级管理员",
      "avatar": "..."
    }
  }
}
```

> ⚠️ **限流保护**：登录接口受 `rate_limit.login` 配置限制（默认 10 次/60 秒），防止暴力破解。

### 2.2 图形验证码

```
GET /api/admin/v1/captcha
```

返回图像二进制数据或 base64 图像，具体取决于配置。

### 2.3 前台用户登录

```
POST /api/v1/user/login
Content-Type: application/json

{
  "username": "user@example.com",
  "password": "your_password"
}
```

### 2.4 前台用户注册

```
POST /api/v1/user/register
Content-Type: application/json

{
  "username": "newuser",
  "password": "your_password",
  "email": "user@example.com",
  "mobile": "13800000000"
}
```

### 2.5 系统配置查询

```
GET /api/v1/config/all
GET /api/v1/config/list
GET /api/v1/config/getValue?key=site_name
```

### 2.6 导航与栏目查询

```
GET /api/v1/nav/all
GET /api/v1/nav/tree
GET /api/v1/category/all
GET /api/v1/category/tree
```

---

## 三、需要鉴权的接口

所有需要鉴权的接口必须在请求头中携带：

```
Authorization: Bearer <JWT_TOKEN>
X-CSRF-Token: <csrf_token_value>   // 写操作必需
```

### 3.1 获取当前管理员信息

```
GET /api/admin/v1/auth/info
Authorization: Bearer <token>
```

### 3.2 管理员退出

```
POST /api/admin/v1/auth/logout
```

### 3.3 CSRF Token 获取

```
GET /api/admin/v1/csrf-token
Authorization: Bearer <token>
```

**响应**：

```json
{
  "code": 200,
  "message": "success",
  "data": { "token": "csrf_token_value" }
}
```

> ⚠️ **写操作必须**：所有 `POST / PUT / DELETE` 请求除了 Bearer Token 外，还需在请求头 `X-CSRF-Token` 中携带此 token。

---

## 四、管理员管理接口

### 4.1 管理员列表

```
GET /api/admin/v1/admin/list?page=1&limit=10&keyword=
```

### 4.2 管理员详情

```
GET /api/admin/v1/admin/detail/:id
```

### 4.3 新增管理员

```
POST /api/admin/v1/admin/add

{
  "username": "new_admin",
  "password": "password123",
  "nickname": "新管理员",
  "role_id": 2
}
```

### 4.4 编辑管理员

```
POST /api/admin/v1/admin/edit/:id

{
  "nickname": "更新后的昵称",
  "role_id": 3,
  "status": 1
}
```

### 4.5 删除管理员

```
POST /api/admin/v1/admin/delete/:id
```

### 4.6 个人资料

```
GET /api/admin/v1/admin/profile
POST /api/admin/v1/admin/password
```

---

## 五、角色与权限接口

### 5.1 角色列表

```
GET /api/admin/v1/role/list
GET /api/admin/v1/role/all
```

### 5.2 角色 CRUD

```
GET  /api/admin/v1/role/detail/:id
POST /api/admin/v1/role/add
POST /api/admin/v1/role/edit/:id
POST /api/admin/v1/role/delete/:id
```

### 5.3 权限分配

```
GET  /api/admin/v1/role/permission/:id
POST /api/admin/v1/role/permission/:id

{
  "menu_ids": [1, 2, 3, 5, 8],
  "permission_codes": ["content:edit", "content:delete"]
}
```

---

## 六、内容模块接口

### 6.1 内容列表（前台公开）

```
GET /api/v1/content/list?category_id=1&page=1&limit=10&keyword=
```

### 6.2 内容详情（前台公开）

```
GET /api/v1/content/detail/:id
GET /api/v1/content/getConfig
```

### 6.3 内容管理（后台）

```
GET  /api/admin/v1/content/list
GET  /api/admin/v1/content/detail/:id
POST /api/admin/v1/content/add
POST /api/admin/v1/content/edit/:id
POST /api/admin/v1/content/delete/:id
POST /api/admin/v1/content/saveConfig
```

### 6.4 内容权限检查（根据 slug 检查会员组权限）

```
GET /api/v1/content/:slug/check-access
```

---

## 七、单页模块接口

```
GET  /api/v1/page/all
GET  /api/v1/page/list
GET  /api/v1/page/detail/:id
GET  /api/v1/page/:slug/check-access

// 后台
GET  /api/admin/v1/page/list
POST /api/admin/v1/page/add
POST /api/admin/v1/page/edit/:id
POST /api/admin/v1/page/delete/:id
GET  /api/admin/v1/page/getConfig
POST /api/admin/v1/page/saveConfig
```

---

## 八、友情链接模块接口

```
GET  /api/v1/friendlink/all
GET  /api/v1/friendlink/list
GET  /api/v1/friendlink/detail/:id

// 后台
GET  /api/admin/v1/friendlink/list
POST /api/admin/v1/friendlink/add
POST /api/admin/v1/friendlink/edit/:id
POST /api/admin/v1/friendlink/delete/:id
```

---

## 九、标签模块接口

```
GET  /api/v1/tag/all
GET  /api/v1/tag/detail/:id
GET  /api/v1/tag/map
GET  /api/v1/tag/getConfig
POST /api/v1/tag/saveConfig
```

---

## 十、留言模块接口

```
POST /api/v1/guestbook/add          // 前台提交
GET  /api/v1/guestbook/frontList    // 前台列表
GET  /api/v1/guestbook/getConfig
POST /api/v1/guestbook/saveConfig

// 后台管理
GET  /api/admin/v1/guestbook/list
POST /api/admin/v1/guestbook/reply/:id
POST /api/admin/v1/guestbook/delete/:id
POST /api/admin/v1/guestbook/saveConfig
```

---

## 十一、广告模块接口

```
GET  /api/v1/advert/all
GET  /api/v1/advert/detail/:id
GET  /api/v1/advert/position
GET  /api/v1/advert/position/:slug
GET  /api/v1/advert/byPosition
POST /api/v1/advert/click/:id         // 点击记录

// 后台
GET  /api/admin/v1/advert/list
POST /api/admin/v1/advert/add
POST /api/admin/v1/advert/edit/:id
POST /api/admin/v1/advert/delete/:id
```

---

## 十二、用户模块接口

### 12.1 用户列表（后台）

```
GET /api/admin/v1/user/list?page=1&limit=10&keyword=
GET /api/admin/v1/user/detail/:id
POST /api/admin/v1/user/add
POST /api/admin/v1/user/edit/:id
POST /api/admin/v1/user/delete/:id
POST /api/admin/v1/user/changePassword/:id
POST /api/admin/v1/user/resetPassword/:id
```

### 12.2 用户与微信粉丝关联

```
GET  /api/admin/v1/user/search-fans?keyword=
GET  /api/admin/v1/user/:id/wechat-fan
POST /api/admin/v1/user/:id/bind-fan
POST /api/admin/v1/user/:id/unbind-fan
POST /api/admin/v1/user/bindWechat/:id
POST /api/admin/v1/user/unbindWechat/:id
```

### 12.3 用户会员组管理

```
POST /api/admin/v1/user/:id/assign-group
POST /api/admin/v1/user/:id/remove-group
GET  /api/admin/v1/user/:id/groups
GET  /api/admin/v1/user/:id/vip-status
```

### 12.4 会员组管理

```
GET  /api/admin/v1/user-group/list
GET  /api/admin/v1/user-group/all
GET  /api/admin/v1/user-group/stats
GET  /api/admin/v1/user-group/detail/:id
POST /api/admin/v1/user-group/add
POST /api/admin/v1/user-group/edit/:id
POST /api/admin/v1/user-group/delete/:id
POST /api/admin/v1/user-group/update-status/:id
POST /api/admin/v1/user-group/update-sort/:id
```

### 12.5 前台个人中心

```
GET  /api/v1/user/info
POST /api/v1/user/update
POST /api/v1/user/changePassword
```

---

## 十三、内容访问权限接口

```
GET  /api/admin/v1/content-access/list
GET  /api/admin/v1/content-access/get/:contentType/:targetId
GET  /api/admin/v1/content-access/stats
GET  /api/admin/v1/content-access/check?contentType=content&targetId=1
POST /api/admin/v1/content-access/save
POST /api/admin/v1/content-access/batch-set
POST /api/admin/v1/content-access/delete/:contentType/:targetId
POST /api/admin/v1/content-access/batch-delete
```

---

## 十四、导航与菜单接口

### 14.1 前台导航

```
GET /api/v1/nav/all
GET /api/v1/nav/tree
GET /api/v1/nav/allWithChildren
```

### 14.2 后台菜单

```
GET /api/admin/v1/menu/tree                    // 完整树
GET /api/admin/v1/menu/authorizedTree          // 按当前角色过滤
GET /api/admin/v1/menu/list
GET /api/admin/v1/menu/detail/:id
POST /api/admin/v1/menu/add
POST /api/admin/v1/menu/edit/:id
POST /api/admin/v1/menu/delete/:id
POST /api/admin/v1/menu/updateSort
```

---

## 十五、微信公众号模块接口

### 15.1 微信消息回调（无需鉴权，但限流）

```
GET  /wechat/handle?signature=...&timestamp=...&nonce=...&echostr=...
POST /wechat/handle   // 接收用户消息
```

> ⚠️ **限流保护**：微信回调接口受 `rate_limit.wechat_handle` 配置限制（默认 30 次/60 秒）。

### 15.2 微信授权流程

```
GET /api/v1/wechat/authorize?redirect_uri=...
GET /api/v1/wechat/callback?code=...&state=...
GET /api/v1/wechat/getConfig
GET /api/v1/wechat/jssdk-config?url=...
```

### 15.3 微信用户管理（后台）

```
GET  /api/admin/v1/wechatuser/list
GET  /api/admin/v1/wechatuser/detail/:id
POST /api/admin/v1/wechatuser/sync
POST /api/admin/v1/wechatuser/bind
POST /api/admin/v1/wechatuser/unbind
GET  /api/admin/v1/wechatuser/search-users
GET  /api/admin/v1/wechatuser/search-fans
```

### 15.4 微信分组管理

```
GET  /api/admin/v1/wechat/group/list
GET  /api/admin/v1/wechat/group/detail/:id
POST /api/admin/v1/wechat/group/add
POST /api/admin/v1/wechat/group/edit/:id
POST /api/admin/v1/wechat/group/delete/:id
```

### 15.5 微信菜单管理

```
GET  /api/admin/v1/wechat/menu/list
POST /api/admin/v1/wechat/menu/add
POST /api/admin/v1/wechat/menu/edit/:id
POST /api/admin/v1/wechat/menu/delete/:id
POST /api/admin/v1/wechat/menu/sync
```

### 15.6 自动回复规则

```
GET  /api/admin/v1/wechatautoreply/list
GET  /api/admin/v1/wechatautoreply/all
GET  /api/admin/v1/wechatautoreply/detail/:id
POST /api/admin/v1/wechatautoreply/add
POST /api/admin/v1/wechatautoreply/edit/:id
POST /api/admin/v1/wechatautoreply/delete/:id
```

### 15.7 素材管理

```
GET  /api/admin/v1/wechat/material/list
POST /api/admin/v1/wechat/material/upload
POST /api/admin/v1/wechat/material/delete/:id
POST /api/admin/v1/wechat/material/sync
```

### 15.8 群发消息

```
GET  /api/admin/v1/masssend/list
POST /api/admin/v1/masssend/add
POST /api/admin/v1/masssend/edit/:id
POST /api/admin/v1/masssend/delete/:id
POST /api/admin/v1/masssend/send
```

> ⚠️ **限流保护**：群发接口受 `rate_limit.mass_send` 配置限制（默认 5 次/60 秒）。

### 15.9 客服消息

```
POST /api/admin/v1/wechat/custom/send
POST /api/admin/v1/wechat/custom/sendText
POST /api/admin/v1/wechat/custom/sendImage
POST /api/admin/v1/wechat/custom/sendVoice
POST /api/admin/v1/wechat/custom/sendVideo
POST /api/admin/v1/wechat/custom/sendNews
POST /api/admin/v1/wechat/custom/sendTyping
GET  /api/admin/v1/wechat/custom/messages
```

> ⚠️ **限流保护**：客服消息接口受 `rate_limit.custom_message` 配置限制（默认 20 次/60 秒）。

### 15.10 模板消息

```
GET  /api/admin/v1/wechat/template/list
POST /api/admin/v1/wechat/template/send
GET  /api/admin/v1/wechat/template/sendLog
POST /api/admin/v1/wechat/template/add
POST /api/admin/v1/wechat/template/edit/:id
POST /api/admin/v1/wechat/template/delete
POST /api/admin/v1/wechat/template/setIndustry
GET  /api/admin/v1/wechat/template/industry
```

> ⚠️ **限流保护**：模板消息发送接口受 `rate_limit.template_send` 配置限制（默认 10 次/60 秒）。

---

## 十六、模块管理接口

```
GET  /api/admin/v1/module/list           // 已安装模块
POST /api/admin/v1/module/install/:code  // 安装模块
POST /api/admin/v1/module/uninstall/:code
POST /api/admin/v1/module/sync           // 同步模块清单
GET  /api/admin/v1/module/detail/:code
```

---

## 十七、万能 API 接口

```
GET /api/v1/custom-api/:rule_key
```

> 根据后台配置的自定义 SQL 规则返回数据。规则由管理员定义，支持参数绑定。

---

## 十八、微信小程序接口

```
GET  /api/v1/miniapp/public-config   // 小程序公开配置（需 miniapp 模块已安装）
POST /api/v1/miniapp/login           // 小程序登录
POST /api/v1/miniapp/update          // 更新用户信息
GET  /api/v1/miniapp/pages           // 小程序页面列表
GET  /api/v1/miniapp/page/:id        // 页面详情
GET  /api/v1/miniapp/share-config    // 分享配置
GET  /api/v1/miniapp/webview-resolve // WebView 路径解析
```

---

## 十九、文件上传接口

### 19.1 单图上传

```
POST /api/admin/v1/upload/image
Content-Type: multipart/form-data

file: <binary>
```

### 19.2 多图上传

```
POST /api/admin/v1/upload/images
Content-Type: multipart/form-data

files[]: <binary>
files[]: <binary>
```

**响应**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "url": "/uploads/2025/01/15/abc123.jpg",
    "path": "2025/01/15/abc123.jpg"
  }
}
```

---

## 二十、分页与搜索参数约定

所有列表接口统一支持以下查询参数：

| 参数 | 类型 | 必填 | 默认值 | 说明 |
|------|------|------|--------|------|
| `page` | integer | 否 | 1 | 当前页码 |
| `limit` | integer | 否 | 10 | 每页条数，最大 100 |
| `keyword` | string | 否 | - | 模糊搜索关键词 |
| `order` | string | 否 | `id desc` | 排序字段和方向 |

**标准列表响应**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      { "id": 1, "title": "...", ... }
    ],
    "total": 100,
    "page": 1,
    "limit": 10
  }
}
```

---

## 二十一、错误码速查

| HTTP 状态码 | 业务 code | 说明 |
|------------|----------|------|
| 200 | 200 | 成功 |
| 400 | 400 | 参数错误 / 请求格式错误 |
| 401 | 401 | 未登录 / Token 无效 / Token 过期 |
| 403 | 403 | 无权限 / 模块未安装 / CSRF 校验失败 |
| 404 | 404 | 资源不存在 |
| 429 | 429 | 请求过于频繁（触发限流） |
| 500 | 500 | 服务端错误 |

---

## 二十二、前端请求工具（request.ts）

### 基础用法

```typescript
import request from '@/utils/request'

// GET
const res = await request.get('/admin/v1/content/list', {
  params: { page: 1, limit: 10 }
})

// POST
await request.post('/admin/v1/content/add', {
  title: '新文章',
  category_id: 1
})
```

### 请求拦截器

1. **自动添加 Authorization**：从 `localStorage.token` 读取并设置 `Authorization: Bearer xxx`
2. **自动添加 CSRF Token**：写操作时自动附加 `X-CSRF-Token` 请求头
3. **请求日志**：开发环境下打印请求详情（受 `VITE_ENABLE_REQUEST_LOG` 控制）

### 响应拦截器

1. **统一错误处理**：401 自动跳登录页，403 提示无权限
2. **响应日志**：开发环境下打印响应详情
3. **自动解包**：默认返回 `res.data`，可通过配置关闭

---

## 二十三、操作日志接口（后台）

```
GET  /api/admin/v1/operation-log/list            // 日志列表
GET  /api/admin/v1/operation-log/detail/:id      // 日志详情
POST /api/admin/v1/operation-log/clean           // 清理旧日志
GET  /api/admin/v1/operation-log/stats           // 统计
GET  /api/admin/v1/operation-log/modules         // 模块下拉
GET  /api/admin/v1/operation-log/operationTypes  // 操作类型下拉
```

---

## 二十四、规范治理接口（后台）

> 均以 `/api/admin/v1/governance/` 为前缀；页面位于 `admin/src/views/modules/governance/`，菜单入口已内置（menu id 61–67）。

| 分组 | 接口 |
|------|------|
| 规范标准 | `standards/list`、`standards/detail/:id`、`standards/add`、`standards/edit/:id`、`standards/delete/:id`、`standards/update-status/:id`、`standards/check-code-unique` |
| 规范分析 | `standards/analyze`（POST）、`standards/gaps`（GET）、`standards/gaps/save`（POST）、`standards/sync-skills`（POST，同步技能文件）、`standards/sync-report`（GET）、`standards/validate-docs`（POST，校验文档）、`standards/validation-report`（GET） |
| 缺陷 | `defects/list`、`defects/detail/:id`、`defects/add`、`defects/edit/:id`、`defects/delete/:id`、`defects/update-status/:id`、`defects/:id/verify`、`defects/:id/records`、`defects/:id/rollback`、`defects/stats` |
| 漏洞 | `vulnerabilities/list`、`detail/:id`、`add`、`edit/:id`、`delete/:id`、`update-status/:id`、`high-risk-count`；`vulnerabilities/detect-secrets`、`secrets`、`secrets/save`、`detect-sql-injection`、`detect-xss`、`detect-csrf`、`full-scan` |
| 交付门禁 | `delivery/gate`（POST 执行门禁）、`delivery/gate-result`（GET）、`delivery/gate/save`、`delivery/reports`、`delivery/reports/:id`、`delivery/reports/delete/:id`、`delivery/reports/:id/compare`、`delivery/trend` |

---

## 二十五、订单系统接口

```
# 前台（/api/v1）
POST /api/v1/order/index/notify            // 微信支付回调（PaymentNotify 中间件验签，限流 30 次/60 秒）

# 后台（/api/admin/v1）
GET  /api/admin/v1/order/getConfig         // 读取支付配置
POST /api/admin/v1/order/saveConfig        // 保存支付配置
GET  /api/admin/v1/order/list              // 订单列表
GET  /api/admin/v1/order/detail/:id        // 订单详情
POST /api/admin/v1/order/cancel/:id        // 取消订单
POST /api/admin/v1/order/refund/:id        // 退款
GET  /api/admin/v1/order/statistics        // 订单统计
```

> 订单模块需先安装启用（`order` 依赖 `wechat`），表结构见 `06-数据库设计.md`。

---

## 二十六、模块配置通用接口

```
GET  /api/admin/v1/module/config/:code     // 读取 modules/{code}/module.json
POST /api/admin/v1/module/config/:code     // 写入 modules/{code}/module.json
```

模块自定义配置（以各自控制器为准，如 `/advert/getConfig`、`/advert/saveConfig`、`/wechat/getConfig` 等）。

---

## 二十七、Postman 快速模板

可将以下变量设置到 Postman 环境中：

| 变量名 | 示例值 | 说明 |
|--------|--------|------|
| `{{baseURL}}` | `http://localhost:8000` | 后端 API 地址 |
| `{{adminToken}}` | `eyJhbGciOi...` | 管理员登录后的 JWT |
| `{{csrfToken}}` | `abc123xyz...` | CSRF Token（登录后调用 `/csrf-token` 获取） |

**请求头预设**：

```
Content-Type: application/json
Authorization: Bearer {{adminToken}}
X-CSRF-Token: {{csrfToken}}
```

