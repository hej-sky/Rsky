# RSky CMS 前台 API 接口文档

## 目录

- [1. 基础说明](#1-基础说明)
  - [1.1 接口基础信息](#11-接口基础信息)
  - [1.2 统一响应格式](#12-统一响应格式)
  - [1.3 错误响应](#13-错误响应)
  - [1.4 鉴权说明](#14-鉴权说明)
  - [1.5 模块检查](#15-模块检查)
- [2. 公开接口（无需登录）](#2-公开接口无需登录)
  - [2.1 验证码](#21-验证码)
  - [2.2 用户注册](#22-用户注册)
  - [2.3 用户登录](#23-用户登录)
  - [2.4 系统配置列表](#24-系统配置列表)
  - [2.5 系统配置全部](#25-系统配置全部)
  - [2.6 获取单个配置值](#26-获取单个配置值)
  - [2.7 分类-全部列表](#27-分类-全部列表)
  - [2.8 分类-树形结构](#28-分类-树形结构)
  - [2.9 分类-含子分类](#29-分类-含子分类)
  - [2.10 导航-全部列表](#210-导航-全部列表)
  - [2.11 导航-含子导航](#211-导航-含子导航)
  - [2.12 导航-树形结构](#212-导航-树形结构)
  - [2.13 内容列表](#213-内容列表)
  - [2.14 内容详情](#214-内容详情)
  - [2.15 内容全部](#215-内容全部)
  - [2.16 内容API输出](#216-内容api输出)
  - [2.17 万能API接口](#217-万能api接口)
  - [2.18 单页全部](#218-单页全部)
  - [2.19 单页详情](#219-单页详情)
  - [2.20 单页列表](#220-单页列表)
  - [2.21 标签全部](#221-标签全部)
  - [2.22 标签详情](#222-标签详情)
  - [2.23 标签地图](#223-标签地图)
  - [2.24 广告详情](#224-广告详情)
  - [2.25 广告位列表](#225-广告位列表)
  - [2.26 按位置获取广告](#226-按位置获取广告)
  - [2.27 广告点击统计](#227-广告点击统计)
  - [2.28 友情链接分类](#228-友情链接分类)
  - [2.29 友情链接列表/全部/详情](#229-友情链接列表全部详情)
  - [2.30 留言提交](#230-留言提交)
  - [2.31 留言前台列表](#231-留言前台列表)
  - [2.32 微信授权](#232-微信授权)
  - [2.33 微信回调](#233-微信回调)
  - [2.34 微信JSSDK配置](#234-微信jssdk配置)
- [3. 前台用户接口（需登录）](#3-前台用户接口需登录)
  - [3.1 获取用户信息](#31-获取用户信息)
  - [3.2 更新用户信息](#32-更新用户信息)
  - [3.3 修改密码](#33-修改密码)
- [4. 自动路由规则](#4-自动路由规则)
- [5. 万能API调用说明](#5-万能api调用说明)
  - [5.1 概述](#51-概述)
  - [5.2 调用方式](#52-调用方式)
  - [5.3 参数绑定](#53-参数绑定)
  - [5.4 安全机制](#54-安全机制)
  - [5.5 错误码](#55-错误码)
- [6. 五种调用方式示例](#6-五种调用方式示例)
  - [6.1 Fetch API](#61-fetch-api)
  - [6.2 Axios](#62-axios)
  - [6.3 jQuery Ajax](#63-jquery-ajax)
  - [6.4 XMLHttpRequest](#64-xmlhttprequest)
  - [6.5 原生JavaScript封装函数](#65-原生javascript封装函数)

---

## 1. 基础说明

### 1.1 接口基础信息

| 项目 | 说明 |
|------|------|
| Base URL | `http://localhost:8000` |
| 前台路由前缀 | `api/v1` |
| 数据格式 | JSON |
| 字符编码 | UTF-8 |

### 1.2 统一响应格式

所有接口均返回统一的 JSON 格式：

```json
{
  "code": 200,
  "message": "success",
  "data": { ... }
}
```

| 字段 | 类型 | 说明 |
|------|------|------|
| code | int | 状态码，200 表示成功 |
| message | string | 响应消息 |
| data | mixed | 响应数据，失败时为 null |

### 1.3 错误响应

```json
{
  "code": 400,
  "message": "错误信息",
  "data": null
}
```

| 错误码 | 说明 |
|--------|------|
| 400 | 请求参数错误 |
| 401 | 未登录或登录已过期 |
| 403 | 无权限访问（含模块未安装） |
| 404 | 资源不存在 |
| 429 | 请求过于频繁 |

### 1.4 鉴权说明

需要登录的接口必须在请求 Header 中携带 Token：

```
Authorization: Bearer {token}
```

Token 在用户注册或登录成功后返回。

### 1.5 模块检查

部分接口依赖特定模块，当模块未安装或未启用时，将返回：

```json
{
  "code": 403,
  "message": "模块未安装或未启用",
  "data": {
    "module": "xxx",
    "installed": false,
    "tip": "请联系管理员安装该模块"
  }
}
```

---

## 2. 公开接口（无需登录）

### 2.1 验证码

获取图形验证码，用于注册和登录等需要验证码的场景。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/captcha` |
| 控制器 | `app\controller\index\CaptchaController::generate` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "captcha_id": "6128a3e7f9b04d5e9c1e2f3a4b5c6d7e",
    "captcha_src": "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAA..."
  }
}
```

| 字段 | 类型 | 说明 |
|------|------|------|
| data.captcha_id | string | 验证码唯一标识，提交时需携带 |
| data.captcha_src | string | 验证码图片 Base64 编码，可直接用于 `<img>` 标签的 `src` |

**调用示例：**

```bash
curl http://localhost:8000/api/v1/captcha
```

---

### 2.2 用户注册

注册新用户账号。

| 项目 | 说明 |
|------|------|
| 接口地址 | `POST api/v1/user/register` |
| 控制器 | `app\controller\index\UserController::register` |
| 是否需登录 | 否 |

**请求参数（Body - JSON）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| username | string | 是 | 用户名 |
| password | string | 是 | 密码 |
| email | string | 否 | 邮箱 |
| phone | string | 否 | 手机号 |
| captcha_id | string | 是 | 验证码ID，从验证码接口获取 |
| captcha_code | string | 是 | 验证码内容 |

**响应示例：**

```json
{
  "code": 200,
  "message": "注册成功",
  "data": {
    "id": 1,
    "username": "testuser",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
  }
}
```

**调用示例：**

```bash
curl -X POST http://localhost:8000/api/v1/user/register \
  -H "Content-Type: application/json" \
  -d '{
    "username": "testuser",
    "password": "123456",
    "email": "test@example.com",
    "captcha_id": "6128a3e7f9b04d5e9c1e2f3a4b5c6d7e",
    "captcha_code": "abcd"
  }'
```

---

### 2.3 用户登录

用户登录获取 Token。

| 项目 | 说明 |
|------|------|
| 接口地址 | `POST api/v1/user/login` |
| 控制器 | `app\controller\index\UserController::login` |
| 是否需登录 | 否 |

**请求参数（Body - JSON）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| username | string | 是 | 用户名 |
| password | string | 是 | 密码 |
| captcha_id | string | 是 | 验证码ID |
| captcha_code | string | 是 | 验证码内容 |

**响应示例：**

```json
{
  "code": 200,
  "message": "登录成功",
  "data": {
    "id": 1,
    "username": "testuser",
    "nickname": "测试用户",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
  }
}
```

**调用示例：**

```bash
curl -X POST http://localhost:8000/api/v1/user/login \
  -H "Content-Type: application/json" \
  -d '{
    "username": "testuser",
    "password": "123456",
    "captcha_id": "6128a3e7f9b04d5e9c1e2f3a4b5c6d7e",
    "captcha_code": "abcd"
  }'
```

---

### 2.4 系统配置列表

获取指定分组的系统配置项列表。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/config/list` |
| 控制器 | `app\controller\index\ConfigController::list` |
| 是否需登录 | 否 |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| group | string | 否 | 配置分组名称，不传则返回全部 |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "site_name",
      "title": "站点名称",
      "value": "RSky CMS",
      "group": "basic",
      "type": "text",
      "sort": 0
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/config/list?group=basic
```

---

### 2.5 系统配置全部

获取所有系统配置项。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/config/all` |
| 控制器 | `app\controller\index\ConfigController::all` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "site_name",
      "title": "站点名称",
      "value": "RSky CMS",
      "group": "basic",
      "type": "text",
      "sort": 0
    },
    {
      "id": 2,
      "name": "site_description",
      "title": "站点描述",
      "value": "一款轻量级CMS系统",
      "group": "basic",
      "type": "textarea",
      "sort": 1
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/config/all
```

---

### 2.6 获取单个配置值

根据配置项名称获取对应的配置值。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/config/getValue` |
| 控制器 | `app\controller\index\ConfigController::getValue` |
| 是否需登录 | 否 |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| name | string | 是 | 配置项名称 |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": "RSky CMS"
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/config/getValue?name=site_name
```

---

### 2.7 分类-全部列表

获取所有分类的平铺列表。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/category/all` |
| 控制器 | `app\controller\index\CategoryController::all` |
| 是否需登录 | 否 |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| status | int | 否 | 状态筛选，默认 1（启用） |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "技术文章",
      "slug": "tech",
      "parent_id": 0,
      "sort": 0,
      "status": 1
    },
    {
      "id": 2,
      "name": "生活随笔",
      "slug": "life",
      "parent_id": 0,
      "sort": 1,
      "status": 1
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/category/all?status=1
```

---

### 2.8 分类-树形结构

获取分类的树形结构数据。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/category/tree` |
| 控制器 | `app\controller\index\CategoryController::tree` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "技术文章",
      "slug": "tech",
      "children": [
        {
          "id": 3,
          "name": "PHP",
          "slug": "php",
          "children": []
        }
      ]
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/category/tree
```

---

### 2.9 分类-含子分类

获取所有分类及其子分类列表。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/category/allWithChildren` |
| 控制器 | `app\controller\index\CategoryController::allWithChildren` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "技术文章",
      "slug": "tech",
      "children": [
        {
          "id": 3,
          "name": "PHP",
          "slug": "php",
          "children": []
        }
      ]
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/category/allWithChildren
```

---

### 2.10 导航-全部列表

获取所有导航项的平铺列表。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/nav/all` |
| 控制器 | `app\controller\index\NavController::all` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "首页",
      "slug": "home",
      "parent_id": 0,
      "sort": 0,
      "url": "/",
      "target": "_self"
    },
    {
      "id": 2,
      "name": "关于我们",
      "slug": "about",
      "parent_id": 0,
      "sort": 1,
      "url": "/about",
      "target": "_self"
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/nav/all
```

---

### 2.11 导航-含子导航

获取所有导航项及其子导航列表。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/nav/allWithChildren` |
| 控制器 | `app\controller\index\NavController::allWithChildren` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "首页",
      "slug": "home",
      "children": []
    },
    {
      "id": 2,
      "name": "产品中心",
      "slug": "products",
      "children": [
        {
          "id": 3,
          "name": "产品A",
          "slug": "product-a",
          "children": []
        }
      ]
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/nav/allWithChildren
```

---

### 2.12 导航-树形结构

获取导航的树形结构数据。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/nav/tree` |
| 控制器 | `app\controller\index\NavController::tree` |
| 是否需登录 | 否 |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "首页",
      "slug": "home",
      "children": []
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/nav/tree
```

---

### 2.13 内容列表

获取内容文章的分页列表，需 content 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/content/list` |
| 控制器 | `app\modules\content\controller\IndexController::list` |
| 是否需登录 | 否 |
| 模块依赖 | content |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| page | int | 否 | 页码，默认 1 |
| limit | int | 否 | 每页条数，默认 10 |
| catid | int | 否 | 分类ID |
| keyword | string | 否 | 搜索关键词 |
| status | int | 否 | 状态，默认 1 |
| flag | string | 否 | 内容标识 |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      {
        "id": 1,
        "catid": 1,
        "title": "文章标题",
        "thumb": "/uploads/2026/01/image.jpg",
        "inputtime": "2026-01-15 10:30:00"
      }
    ],
    "total": 100,
    "page": 1,
    "limit": 10
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/content/list?catid=1&limit=5
```

---

### 2.14 内容详情

根据 slug 标识获取内容详情，需 content 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/content/detail/:id` |
| 控制器 | `app\modules\content\controller\IndexController::detail` |
| 是否需登录 | 否 |
| 模块依赖 | content |

**请求参数（Path）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| id | string | 是 | slug 标识，**注意：不支持数字ID** |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "catid": 1,
    "title": "文章标题",
    "content": "<p>文章内容HTML</p>",
    "category": {
      "id": 1,
      "name": "技术文章",
      "slug": "tech"
    }
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/content/detail/my-article-slug
```

---

### 2.15 内容全部

获取所有内容文章，需 content 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/content/all` |
| 控制器 | `app\modules\content\controller\IndexController::all` |
| 是否需登录 | 否 |
| 模块依赖 | content |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "catid": 1,
      "title": "文章标题"
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/content/all
```

---

### 2.16 内容API输出

根据后台配置的输出规则获取内容数据，需 content 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/content/output/:rule_key` |
| 控制器 | `app\modules\content\controller\ApiOutputController::output` |
| 是否需登录 | 否 |
| 模块依赖 | content |

**请求参数：**

| 参数 | 位置 | 类型 | 必填 | 说明 |
|------|------|------|------|------|
| rule_key | Path | string | 是 | 输出规则标识 |
| page | Query | int | 否 | 页码 |
| limit | Query | int | 否 | 每页条数 |
| id | Query | int | 否 | 内容ID，传 id 则查详情 |

**响应示例（列表模式）：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      {
        "id": 1,
        "title": "文章标题"
      }
    ],
    "total": 100,
    "page": 1,
    "limit": 10
  }
}
```

**响应示例（详情模式，传 id 时）：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "title": "文章标题",
    "content": "<p>文章内容</p>"
  }
}
```

**调用示例：**

```bash
# 列表模式
curl http://localhost:8000/api/v1/content/output/latest-news?page=1&limit=5

# 详情模式
curl http://localhost:8000/api/v1/content/output/latest-news?id=1
```

---

### 2.17 万能API接口

通过后台配置的 SQL 模板直接查询数据库数据，无需额外开发后端接口，需 customapi 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/custom-api/:rule_key` |
| 控制器 | `app\modules\customapi\controller\CustomApiController::output` |
| 是否需登录 | 否 |
| 模块依赖 | customapi |
| 速率限制 | 同一IP同一接口 60 秒 60 次 |

**请求参数：**

| 参数 | 位置 | 类型 | 必填 | 说明 |
|------|------|------|------|------|
| rule_key | Path | string | 是 | 接口标识，只允许字母、数字、中划线 |
| 其他参数 | Query | string | 视配置 | 根据 SQL 模板中 `{{param}}` 定义的动态参数 |

**参数语法说明：**

| 语法 | 说明 | 示例 |
|------|------|------|
| `{{param}}` | 必填参数 | `{{keyword}}` |
| `{{param\|default}}` | 可选参数，带默认值 | `{{page\|1}}` |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      {
        "id": 1,
        "title": "文章标题"
      }
    ],
    "total": 50,
    "truncated": false,
    "max_rows": 1000
  }
}
```

| 字段 | 类型 | 说明 |
|------|------|------|
| data.list | array | 查询结果列表 |
| data.total | int | 结果总数 |
| data.truncated | bool | 结果是否被截断（超出最大行数时为 true） |
| data.max_rows | int | 最大返回行数限制 |

**调用示例：**

```bash
curl http://localhost:8000/api/v1/custom-api/article-list?keyword=PHP&page=1
```

> 更多详细信息请参考 [第5章 万能API调用说明](#5-万能api调用说明)

---

### 2.18 单页全部

获取所有单页数据，需 page 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/page/all` |
| 控制器 | `app\modules\page\controller\IndexController::all` |
| 是否需登录 | 否 |
| 模块依赖 | page |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "catid": 1,
      "title": "关于我们",
      "slug": "about",
      "content": "<p>关于我们的内容</p>"
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/page/all
```

---

### 2.19 单页详情

根据 slug 标识获取单页详情，需 page 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/page/detail/:id` |
| 控制器 | `app\modules\page\controller\IndexController::detail` |
| 是否需登录 | 否 |
| 模块依赖 | page |

**请求参数（Path）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| id | string | 是 | slug 标识，**不支持数字ID** |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "catid": 1,
    "title": "关于我们",
    "content": "<p>关于我们的内容</p>"
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/page/detail/about
```

---

### 2.20 单页列表

获取单页列表（不含内容字段），需 page 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/page/list` |
| 控制器 | `app\modules\page\controller\IndexController::list` |
| 是否需登录 | 否 |
| 模块依赖 | page |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "catid": 1,
      "title": "关于我们",
      "slug": "about"
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/page/list
```

---

### 2.21 标签全部

获取所有标签，需 tag 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/tag/all` |
| 控制器 | `app\modules\tag\controller\TagController::all` |
| 是否需登录 | 否 |
| 模块依赖 | tag |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "PHP",
      "slug": "php"
    },
    {
      "id": 2,
      "name": "MySQL",
      "slug": "mysql"
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/tag/all
```

---

### 2.22 标签详情

根据ID获取标签详情，需 tag 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/tag/detail/:id` |
| 控制器 | `app\modules\tag\controller\TagController::detail` |
| 是否需登录 | 否 |
| 模块依赖 | tag |

**请求参数（Path）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| id | int | 是 | 标签ID |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "name": "PHP",
    "slug": "php"
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/tag/detail/1
```

---

### 2.23 标签地图

获取标签地图数据，需 tag 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/tag/map` |
| 控制器 | `app\modules\tag\controller\TagController::getTagMap` |
| 是否需登录 | 否 |
| 模块依赖 | tag |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "PHP": 15,
    "MySQL": 12,
    "JavaScript": 20
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/tag/map
```

---

### 2.24 广告详情

根据ID获取广告详情，需 advert 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/advert/detail/:id` |
| 控制器 | `app\modules\advert\controller\AdvertController::detail` |
| 是否需登录 | 否 |
| 模块依赖 | advert |

**请求参数（Path）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| id | int | 是 | 广告ID |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "title": "首页横幅广告",
    "image": "/uploads/advert/banner.jpg",
    "url": "https://example.com"
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/advert/detail/1
```

---

### 2.25 广告位列表

获取广告位及其广告列表，需 advert 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/advert/position` 或 `GET api/v1/advert/position/:slug` |
| 控制器 | `app\modules\advert\controller\AdvertController::position` |
| 是否需登录 | 否 |
| 模块依赖 | advert |

**请求参数（Path）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| slug | string | 否 | 广告位标识，不传则返回所有广告位 |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "首页横幅",
      "slug": "home-banner",
      "ads": [
        {
          "id": 1,
          "title": "广告1",
          "image": "/uploads/advert/ad1.jpg",
          "url": "https://example.com"
        }
      ]
    }
  ]
}
```

**调用示例：**

```bash
# 获取所有广告位
curl http://localhost:8000/api/v1/advert/position

# 获取指定广告位
curl http://localhost:8000/api/v1/advert/position/home-banner
```

---

### 2.26 按位置获取广告

根据广告位标识获取该位置下的所有广告，需 advert 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/advert/byPosition` |
| 控制器 | `app\modules\advert\controller\AdvertController::getByPosition` |
| 是否需登录 | 否 |
| 模块依赖 | advert |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| position | string | 是 | 广告位标识 |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "title": "广告1",
      "image": "/uploads/advert/ad1.jpg",
      "url": "https://example.com"
    },
    {
      "id": 2,
      "title": "广告2",
      "image": "/uploads/advert/ad2.jpg",
      "url": "https://example.org"
    }
  ]
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/advert/byPosition?position=home-banner
```

---

### 2.27 广告点击统计

记录广告点击次数，需 advert 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `POST api/v1/advert/click/:id` |
| 控制器 | `app\modules\advert\controller\AdvertController::click` |
| 是否需登录 | 否 |
| 模块依赖 | advert |

**请求参数（Path）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| id | int | 是 | 广告ID |

**响应示例：**

```json
{
  "code": 200,
  "message": "success"
}
```

**调用示例：**

```bash
curl -X POST http://localhost:8000/api/v1/advert/click/1
```

---

### 2.28 友情链接分类

获取友情链接分类列表或详情，需 friendlink 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/friendlinkcategory/all` 或 `GET api/v1/friendlinkcategory/detail/:id` |
| 控制器 | `app\modules\friendlink\controller\FriendlinkCategoryController` |
| 是否需登录 | 否 |
| 模块依赖 | friendlink |

**请求参数：**

| 接口 | 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|------|
| all | 无 | - | - | 获取全部分类 |
| detail/:id | id | int | 是 | 分类ID |

**响应示例（all）：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "合作伙伴",
      "slug": "partner"
    }
  ]
}
```

**调用示例：**

```bash
# 全部分类
curl http://localhost:8000/api/v1/friendlinkcategory/all

# 分类详情
curl http://localhost:8000/api/v1/friendlinkcategory/detail/1
```

---

### 2.29 友情链接列表/全部/详情

获取友情链接数据，需 friendlink 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/friendlink/list` 或 `GET api/v1/friendlink/all` 或 `GET api/v1/friendlink/detail/:id` |
| 控制器 | `app\modules\friendlink\controller\FriendlinkController` |
| 是否需登录 | 否 |
| 模块依赖 | friendlink |

**请求参数：**

| 接口 | 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|------|
| list | 无 | - | - | 分页列表 |
| all | 无 | - | - | 全部数据 |
| detail/:id | id | int | 是 | 友情链接ID |

**响应示例（all）：**

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "name": "示例网站",
      "url": "https://example.com",
      "logo": "/uploads/friendlink/logo.png"
    }
  ]
}
```

**调用示例：**

```bash
# 列表
curl http://localhost:8000/api/v1/friendlink/list

# 全部
curl http://localhost:8000/api/v1/friendlink/all

# 详情
curl http://localhost:8000/api/v1/friendlink/detail/1
```

---

### 2.30 留言提交

提交留言信息，需 guestbook 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `POST api/v1/guestbook/add` |
| 控制器 | `app\modules\guestbook\controller\GuestbookController::add` |
| 是否需登录 | 否 |
| 模块依赖 | guestbook |

**请求参数（Body - JSON）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| bookmsg | string | 是 | 留言内容 |
| name | string | 否 | 留言人姓名 |
| title | string | 否 | 留言标题 |
| contact | string | 否 | 联系方式 |

**响应示例：**

```json
{
  "code": 200,
  "message": "留言提交成功，等待审核",
  "data": {
    "id": 1,
    "name": "张三",
    "bookmsg": "这是一条留言"
  }
}
```

**调用示例：**

```bash
curl -X POST http://localhost:8000/api/v1/guestbook/add \
  -H "Content-Type: application/json" \
  -d '{
    "name": "张三",
    "title": "咨询",
    "bookmsg": "这是一条留言",
    "contact": "zhangsan@example.com"
  }'
```

---

### 2.31 留言前台列表

获取已审核通过的留言列表，需 guestbook 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/guestbook/frontList` |
| 控制器 | `app\modules\guestbook\controller\GuestbookController::frontList` |
| 是否需登录 | 否 |
| 模块依赖 | guestbook |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| page | int | 否 | 页码，默认 1 |
| limit | int | 否 | 每页条数，默认 10 |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      {
        "id": 1,
        "name": "张三",
        "title": "咨询",
        "bookmsg": "这是一条留言",
        "booktime": "2026-01-15 10:30:00"
      }
    ],
    "total": 50
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/guestbook/frontList?page=1&limit=10
```

---

### 2.32 微信授权

重定向到微信授权页面，需 wechat 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET wechat/authorize` |
| 控制器 | `app\modules\wechat\controller\WechatController::authorize` |
| 是否需登录 | 否 |
| 路由前缀 | 无（在路由组外） |

**请求参数：** 无

**说明：** 此接口会直接重定向到微信授权页面，不会返回 JSON 数据。

**调用示例：**

```bash
# 浏览器直接访问
http://localhost:8000/wechat/authorize
```

---

### 2.33 微信回调

微信授权回调地址，需 wechat 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET wechat/callback` |
| 控制器 | `app\modules\wechat\controller\WechatController::callback` |
| 是否需登录 | 否 |
| 路由前缀 | 无（在路由组外） |

**请求参数：** 由微信授权服务器自动携带 code 和 state 参数

**说明：** 此接口由微信授权服务器回调，处理授权结果。

---

### 2.34 微信JSSDK配置

获取微信 JSSDK 签名配置，需 wechat 模块。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/wechat/jssdk-config` |
| 控制器 | `app\modules\wechat\controller\WechatController::getJssdkConfig` |
| 是否需登录 | 否 |
| 模块依赖 | wechat |

**请求参数（Query）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| url | string | 是 | 当前页面完整URL |

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "appId": "wx1234567890abcdef",
    "timestamp": 1704067200,
    "nonceStr": "abc123",
    "signature": "sha1-signature-string"
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/wechat/jssdk-config?url=https://example.com/page
```

---

## 3. 前台用户接口（需登录）

以下接口均需在请求 Header 中携带 Token：

```
Authorization: Bearer {token}
```

### 3.1 获取用户信息

获取当前登录用户的详细信息。

| 项目 | 说明 |
|------|------|
| 接口地址 | `GET api/v1/user/info` |
| 控制器 | `app\controller\index\UserController::info` |
| 是否需登录 | **是** |

**请求参数：** 无

**响应示例：**

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "username": "testuser",
    "nickname": "测试用户",
    "email": "test@example.com",
    "phone": "13800138000",
    "avatar": "/uploads/avatar/1.jpg"
  }
}
```

**调用示例：**

```bash
curl http://localhost:8000/api/v1/user/info \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

---

### 3.2 更新用户信息

更新当前登录用户的个人信息。

| 项目 | 说明 |
|------|------|
| 接口地址 | `POST api/v1/user/update` |
| 控制器 | `app\controller\index\UserController::update` |
| 是否需登录 | **是** |

**请求参数（Body - JSON）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| nickname | string | 否 | 昵称 |
| email | string | 否 | 邮箱 |
| phone | string | 否 | 手机号 |
| avatar | string | 否 | 头像URL |

**响应示例：**

```json
{
  "code": 200,
  "message": "更新成功",
  "data": {
    "id": 1,
    "username": "testuser",
    "nickname": "新昵称",
    "email": "new@example.com",
    "phone": "13800138001",
    "avatar": "/uploads/avatar/1.jpg"
  }
}
```

**调用示例：**

```bash
curl -X POST http://localhost:8000/api/v1/user/update \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "nickname": "新昵称",
    "email": "new@example.com"
  }'
```

---

### 3.3 修改密码

修改当前登录用户的密码。

| 项目 | 说明 |
|------|------|
| 接口地址 | `POST api/v1/user/changePassword` |
| 控制器 | `app\controller\index\UserController::changePassword` |
| 是否需登录 | **是** |

**请求参数（Body - JSON）：**

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| old_password | string | 是 | 原密码 |
| new_password | string | 是 | 新密码 |
| confirm_password | string | 是 | 确认新密码 |

**响应示例：**

```json
{
  "code": 200,
  "message": "密码修改成功"
}
```

**调用示例：**

```bash
curl -X POST http://localhost:8000/api/v1/user/changePassword \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "old_password": "123456",
    "new_password": "654321",
    "confirm_password": "654321"
  }'
```

---

## 4. 自动路由规则

AutoRouteService 会自动扫描模块控制器并注册路由，规则如下：

### 控制器名转换

- 去掉 `Controller` 后缀
- 驼峰命名转短横线命名

| 控制器名 | 路由路径 |
|----------|---------|
| `WechatAutoReplyController` | `wechat-auto-reply` |
| `FriendlinkCategoryController` | `friendlink-category` |
| `AdvertController` | `advert` |

### 方法名转换

- 驼峰命名转短横线命名

| 方法名 | 路由路径 |
|--------|---------|
| `getAll` | `get-all` |
| `getList` | `get-list` |
| `saveConfig` | `save-config` |

### HTTP 方法映射

| HTTP 方法 | 常见方法名 | 路由示例 |
|-----------|-----------|---------|
| GET | `list`, `detail`, `all`, `getConfig` | `/list`, `/detail/:id`, `/all`, `/get-config` |
| POST | `add`, `edit`, `delete`, `saveConfig` | `/add`, `/edit/:id`, `/delete/:id`, `/save-config` |

### 后台路由中间件

后台路由（`api/admin/v1`）自动添加以下中间件：

- **Auth** - 用户身份验证
- **PermissionCheck** - 权限检查

---

## 5. 万能API调用说明

### 5.1 概述

万能API接口允许通过后台配置的 SQL 模板直接查询数据库数据，无需额外开发后端接口。管理员在后台创建接口规则，定义 SQL 模板和参数，前端即可通过统一的接口地址调用。

### 5.2 调用方式

```
GET /api/v1/custom-api/{rule_key}?param1=value1&param2=value2
```

| 部分 | 说明 |
|------|------|
| rule_key | 接口标识，只允许字母、数字、中划线 |
| param1, param2 | 动态参数，根据 SQL 模板中定义的参数名传递 |

### 5.3 参数绑定

SQL 模板中使用占位符定义参数：

| 语法 | 说明 | 示例 |
|------|------|------|
| `{{param}}` | 必填参数，调用时必须传递 | `SELECT * FROM article WHERE title LIKE '%{{keyword}}%'` |
| `{{param\|default}}` | 可选参数，带默认值，不传时使用默认值 | `SELECT * FROM article LIMIT {{limit\|10}}` |

**安全机制：**

- 只有 SQL 模板中声明的参数才会被传递（参数白名单机制）
- 参数使用 PDO 参数绑定，防止 SQL 注入

### 5.4 安全机制

| 安全措施 | 说明 |
|----------|------|
| 语句限制 | 只允许 SELECT 语句 |
| 危险关键字拦截 | 禁止 SLEEP、BENCHMARK、INTO OUTFILE 等关键字 |
| 敏感表保护 | 禁止查询 admin、config、role、permission 等敏感表 |
| 多语句禁止 | 禁止多语句执行 |
| 速率限制 | 同一IP同一接口 60 秒 60 次请求 |
| 敏感字段脱敏 | password、salt、token 等字段自动脱敏 |
| 行数限制 | 最大返回行数限制（默认 1000，最大 5000） |

### 5.5 错误码

| 错误码 | 说明 |
|--------|------|
| 429 | 请求过于频繁，触发速率限制 |
| 403 | 模块未安装或接口标识格式不合法 |
| 200（code 非 200） | 缺少必填参数或 SQL 执行失败 |

---

## 6. 五种调用方式示例

以下示例使用三个典型接口进行演示：

| 接口 | 类型 | 说明 |
|------|------|------|
| `GET api/v1/content/list?catid=1&limit=5` | 公开GET | 内容列表查询 |
| `POST api/v1/user/login` | 公开POST | 用户登录 |
| `GET api/v1/user/info` | 需登录GET | 获取用户信息 |

### 6.1 Fetch API

```javascript
const BASE_URL = 'http://localhost:8000/api/v1';

// 示例1：GET 公开接口 - 内容列表
async function getContentList() {
  const response = await fetch(`${BASE_URL}/content/list?catid=1&limit=5`);
  const result = await response.json();
  if (result.code === 200) {
    console.log('内容列表:', result.data);
  } else {
    console.error('请求失败:', result.message);
  }
}

// 示例2：POST 公开接口 - 用户登录
async function login(username, password, captchaId, captchaCode) {
  const response = await fetch(`${BASE_URL}/user/login`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      username: username,
      password: password,
      captcha_id: captchaId,
      captcha_code: captchaCode
    })
  });
  const result = await response.json();
  if (result.code === 200) {
    console.log('登录成功，Token:', result.data.token);
    localStorage.setItem('token', result.data.token);
  } else {
    console.error('登录失败:', result.message);
  }
}

// 示例3：GET 需登录接口 - 获取用户信息
async function getUserInfo() {
  const token = localStorage.getItem('token');
  const response = await fetch(`${BASE_URL}/user/info`, {
    method: 'GET',
    headers: {
      'Authorization': `Bearer ${token}`
    }
  });
  const result = await response.json();
  if (result.code === 200) {
    console.log('用户信息:', result.data);
  } else if (result.code === 401) {
    console.error('未登录或登录已过期');
  } else {
    console.error('请求失败:', result.message);
  }
}
```

### 6.2 Axios

```javascript
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api/v1',
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json'
  }
});

api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

api.interceptors.response.use(
  (response) => {
    const result = response.data;
    if (result.code === 200) {
      return result.data;
    } else {
      return Promise.reject(new Error(result.message));
    }
  },
  (error) => {
    if (error.response && error.response.status === 401) {
      console.error('未登录或登录已过期');
      localStorage.removeItem('token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

// 示例1：GET 公开接口 - 内容列表
async function getContentList() {
  try {
    const data = await api.get('/content/list', {
      params: { catid: 1, limit: 5 }
    });
    console.log('内容列表:', data);
  } catch (error) {
    console.error('请求失败:', error.message);
  }
}

// 示例2：POST 公开接口 - 用户登录
async function login(username, password, captchaId, captchaCode) {
  try {
    const data = await api.post('/user/login', {
      username: username,
      password: password,
      captcha_id: captchaId,
      captcha_code: captchaCode
    });
    console.log('登录成功，Token:', data.token);
    localStorage.setItem('token', data.token);
  } catch (error) {
    console.error('登录失败:', error.message);
  }
}

// 示例3：GET 需登录接口 - 获取用户信息
async function getUserInfo() {
  try {
    const data = await api.get('/user/info');
    console.log('用户信息:', data);
  } catch (error) {
    console.error('请求失败:', error.message);
  }
}
```

### 6.3 jQuery Ajax

```javascript
var BASE_URL = 'http://localhost:8000/api/v1';

// 示例1：GET 公开接口 - 内容列表
function getContentList() {
  $.ajax({
    url: BASE_URL + '/content/list',
    type: 'GET',
    data: { catid: 1, limit: 5 },
    dataType: 'json',
    success: function (result) {
      if (result.code === 200) {
        console.log('内容列表:', result.data);
      } else {
        console.error('请求失败:', result.message);
      }
    },
    error: function (xhr, status, error) {
      console.error('网络错误:', error);
    }
  });
}

// 示例2：POST 公开接口 - 用户登录
function login(username, password, captchaId, captchaCode) {
  $.ajax({
    url: BASE_URL + '/user/login',
    type: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({
      username: username,
      password: password,
      captcha_id: captchaId,
      captcha_code: captchaCode
    }),
    dataType: 'json',
    success: function (result) {
      if (result.code === 200) {
        console.log('登录成功，Token:', result.data.token);
        localStorage.setItem('token', result.data.token);
      } else {
        console.error('登录失败:', result.message);
      }
    },
    error: function (xhr, status, error) {
      console.error('网络错误:', error);
    }
  });
}

// 示例3：GET 需登录接口 - 获取用户信息
function getUserInfo() {
  var token = localStorage.getItem('token');
  $.ajax({
    url: BASE_URL + '/user/info',
    type: 'GET',
    dataType: 'json',
    beforeSend: function (xhr) {
      xhr.setRequestHeader('Authorization', 'Bearer ' + token);
    },
    success: function (result) {
      if (result.code === 200) {
        console.log('用户信息:', result.data);
      } else if (result.code === 401) {
        console.error('未登录或登录已过期');
      } else {
        console.error('请求失败:', result.message);
      }
    },
    error: function (xhr, status, error) {
      console.error('网络错误:', error);
    }
  });
}
```

### 6.4 XMLHttpRequest

```javascript
var BASE_URL = 'http://localhost:8000/api/v1';

// 示例1：GET 公开接口 - 内容列表
function getContentList() {
  var xhr = new XMLHttpRequest();
  xhr.open('GET', BASE_URL + '/content/list?catid=1&limit=5', true);
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        var result = JSON.parse(xhr.responseText);
        if (result.code === 200) {
          console.log('内容列表:', result.data);
        } else {
          console.error('请求失败:', result.message);
        }
      } else {
        console.error('网络错误，状态码:', xhr.status);
      }
    }
  };
  xhr.send();
}

// 示例2：POST 公开接口 - 用户登录
function login(username, password, captchaId, captchaCode) {
  var xhr = new XMLHttpRequest();
  xhr.open('POST', BASE_URL + '/user/login', true);
  xhr.setRequestHeader('Content-Type', 'application/json');
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        var result = JSON.parse(xhr.responseText);
        if (result.code === 200) {
          console.log('登录成功，Token:', result.data.token);
          localStorage.setItem('token', result.data.token);
        } else {
          console.error('登录失败:', result.message);
        }
      } else {
        console.error('网络错误，状态码:', xhr.status);
      }
    }
  };
  xhr.send(JSON.stringify({
    username: username,
    password: password,
    captcha_id: captchaId,
    captcha_code: captchaCode
  }));
}

// 示例3：GET 需登录接口 - 获取用户信息
function getUserInfo() {
  var token = localStorage.getItem('token');
  var xhr = new XMLHttpRequest();
  xhr.open('GET', BASE_URL + '/user/info', true);
  xhr.setRequestHeader('Authorization', 'Bearer ' + token);
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        var result = JSON.parse(xhr.responseText);
        if (result.code === 200) {
          console.log('用户信息:', result.data);
        } else if (result.code === 401) {
          console.error('未登录或登录已过期');
        } else {
          console.error('请求失败:', result.message);
        }
      } else {
        console.error('网络错误，状态码:', xhr.status);
      }
    }
  };
  xhr.send();
}
```

### 6.5 原生JavaScript封装函数

```javascript
var RSkyAPI = (function () {
  var BASE_URL = 'http://localhost:8000/api/v1';

  function getToken() {
    return localStorage.getItem('rsky_token');
  }

  function setToken(token) {
    localStorage.setItem('rsky_token', token);
  }

  function removeToken() {
    localStorage.removeItem('rsky_token');
  }

  function request(options) {
    var method = options.method || 'GET';
    var url = BASE_URL + options.url;
    var data = options.data || null;
    var requireAuth = options.requireAuth || false;

    return new Promise(function (resolve, reject) {
      var xhr = new XMLHttpRequest();
      xhr.open(method, url, true);
      xhr.setRequestHeader('Content-Type', 'application/json');

      if (requireAuth) {
        var token = getToken();
        if (!token) {
          reject({ code: 401, message: '未登录，请先登录' });
          return;
        }
        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
      }

      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
          if (xhr.status === 200) {
            var result = JSON.parse(xhr.responseText);
            if (result.code === 200) {
              resolve(result.data);
            } else {
              reject(result);
            }
          } else if (xhr.status === 401) {
            removeToken();
            reject({ code: 401, message: '登录已过期，请重新登录' });
          } else if (xhr.status === 429) {
            reject({ code: 429, message: '请求过于频繁，请稍后再试' });
          } else {
            reject({ code: xhr.status, message: '网络请求失败' });
          }
        }
      };

      xhr.onerror = function () {
        reject({ code: 0, message: '网络连接失败' });
      };

      if (data && method !== 'GET') {
        xhr.send(JSON.stringify(data));
      } else {
        xhr.send();
      }
    });
  }

  function get(url, params, requireAuth) {
    var queryString = '';
    if (params) {
      var parts = [];
      for (var key in params) {
        if (params.hasOwnProperty(key) && params[key] !== undefined && params[key] !== null) {
          parts.push(encodeURIComponent(key) + '=' + encodeURIComponent(params[key]));
        }
      }
      if (parts.length > 0) {
        queryString = '?' + parts.join('&');
      }
    }
    return request({
      method: 'GET',
      url: url + queryString,
      requireAuth: requireAuth || false
    });
  }

  function post(url, data, requireAuth) {
    return request({
      method: 'POST',
      url: url,
      data: data,
      requireAuth: requireAuth || false
    });
  }

  return {
    get: get,
    post: post,
    getToken: getToken,
    setToken: setToken,
    removeToken: removeToken
  };
})();

// 示例1：GET 公开接口 - 内容列表
RSkyAPI.get('/content/list', { catid: 1, limit: 5 })
  .then(function (data) {
    console.log('内容列表:', data);
  })
  .catch(function (error) {
    console.error('请求失败:', error.message);
  });

// 示例2：POST 公开接口 - 用户登录
RSkyAPI.post('/user/login', {
  username: 'testuser',
  password: '123456',
  captcha_id: '6128a3e7f9b04d5e9c1e2f3a4b5c6d7e',
  captcha_code: 'abcd'
})
  .then(function (data) {
    console.log('登录成功，Token:', data.token);
    RSkyAPI.setToken(data.token);
  })
  .catch(function (error) {
    console.error('登录失败:', error.message);
  });

// 示例3：GET 需登录接口 - 获取用户信息
RSkyAPI.get('/user/info', null, true)
  .then(function (data) {
    console.log('用户信息:', data);
  })
  .catch(function (error) {
    console.error('请求失败:', error.message);
    if (error.code === 401) {
      window.location.href = '/login';
    }
  });
```
