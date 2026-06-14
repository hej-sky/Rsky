# RskyCMS Backend

RskyCMS 内容管理系统后端服务，基于 ThinkPHP 8 + PHP 8 构建的 RESTful API 服务。

## 主要功能

### 系统核心
- **用户认证**：JWT 登录、权限验证、会话管理
- **管理员管理**：管理员列表、角色分配、权限控制
- **菜单管理**：动态菜单、权限菜单、路由配置
- **系统配置**：全局配置、模块配置

### 内容管理
- **文章管理**：文章增删改查、分类关联、标签管理
- **分类管理**：多级分类、排序、状态控制
- **单页面管理**：静态页面、富文本编辑

### 用户管理
- **用户列表**：用户查询、状态管理
- **角色管理**：角色定义、权限分配

### 原生视图页面（新增）
- **前台视图**：基于 ThinkPHP 原生视图引擎的前台展示页面
- **后台视图**：基于 ThinkPHP 原生视图引擎的后台管理页面
- **双轨并行**：与 Vue 前后端分离项目共存，共享同一数据层

### 业务模块
| 模块 | 功能 |
| :--- | :--- |
| **codegen** | 代码生成器（可视化配置自动生成CRUD代码和页面，零侵入安装卸载） |
| **advert** | 广告管理、广告位管理 |
| **customapi** | 万能API接口（自定义SQL查询、动态参数、安全拦截） |
| **tag** | 标签管理、标签关联 |
| **friendlink** | 友情链接、分类管理 |
| **guestbook** | 留言管理、审核功能 |
| **wechat** | 微信用户、自动回复、素材管理、菜单管理 |
| **content** | 内容管理、分类管理 |
| **page** | 单页管理、页面内容 |
| **order** | 订单系统（商品管理、订单管理、微信支付一体化） |
| **miniapp** | 微信小程序（页面配置、用户管理、分享功能） |

### 权限管理
- **按钮级权限控制**：权限细化到 add/edit/delete 操作级别
- **权限中间件**：`PermissionCheck` 基于路由前缀匹配校验
- **权限服务**：`PermissionService` 提供统一权限校验方法
- **角色权限配置**：树形结构展示，菜单权限下展开操作权限

### 操作日志
- **操作记录**：记录后台人员所有操作（登录、查看、添加、编辑、删除）
- **日志模型**：`AdminOperationLog` 存储操作日志
- **日志控制器**：`OperationLogController` 提供日志查询接口
- **日志接口**：列表、详情、清理旧日志

## 技术栈

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 语言 | PHP | >= 8.0.0 |
| 框架 | ThinkPHP | ^8.0 |
| ORM | think-orm | ^3.0\|^4.0 |
| 认证 | JWT | ^7.0 |
| 数据库 | MySQL | >= 5.7 |

## 快速开始

### 环境要求

- PHP >= 8.0.0
- MySQL >= 5.7
- Composer >= 2.0

### 安装依赖

```bash
cd backend
composer install
```

### 配置数据库

复制 `.example.env` 并重命名为 `.env`，配置数据库连接：

```env
APP_DEBUG = true
APP_ENV = development

[DATABASE]
TYPE = mysql
HOSTNAME = localhost
DATABASE = rskycms
USERNAME = root
PASSWORD = your_password
HOSTPORT = 3306
CHARSET = utf8mb4
PREFIX = rsky_
```

### 数据库迁移

```bash
# 执行数据库初始化脚本（需手动执行 sql/install.sql）
# 或使用模块安装命令
php think module:install advert
php think module:install tag
php think module:install friendlink
php think module:install guestbook
php think module:install wechat
```

### 启动服务

```bash
# 开发模式
php think run

# 指定端口
php think run -p 8000
```

访问 http://localhost:8000/api/admin/v1 查看 API 服务。

## 目录结构

```
backend/
├── app/                     # 应用目录
│   ├── controller/          # 控制器目录
│   │   ├── admin/           # 后台管理控制器
│   │   ├── index/           # 前台用户控制器
│   │   └── BaseController.php        # 共享控制器基类
│   ├── admin/               # 后台应用控制器
│   │   └── controller/
│   │       ├── Index.php          # 后台入口（跳转）
│   │       └── ViewExample.php    # 视图示例控制器（新增）
│   ├── index/               # 前台应用控制器
│   │   └── controller/
│   │       ├── Index.php          # 前台入口（跳转）
│   │       └── ViewExample.php    # 视图示例控制器（新增）
│   ├── middleware/          # 中间件
│   ├── model/               # 核心模型
│   ├── service/             # 核心服务
│   ├── AppService.php       # 应用服务
│   ├── BaseController.php   # 控制器基类
│   ├── ExceptionHandle.php  # 异常处理
│   ├── Request.php          # 请求基类
│   └── common.php           # 公共函数
├── config/                  # 配置文件
│   ├── app.php              # 应用配置
│   ├── database.php         # 数据库配置
│   ├── middleware.php       # 中间件配置
│   ├── route.php            # 路由配置
│   ├── route-prefix.php     # 路由前缀配置
│   └── view.php             # 视图配置
├── modules/                 # 业务模块
│   ├── advert/              # 广告模块
│   ├── codegen/             # 代码生成器模块
│   ├── friendlink/          # 友情链接模块
│   ├── guestbook/           # 留言模块
│   ├── miniapp/             # 微信小程序模块
│   ├── order/               # 订单系统模块
│   ├── tag/                 # 标签模块
│   └── wechat/              # 微信模块
├── tests/                   # 测试目录
│   ├── Unit/                # 单元测试（无数据库依赖）
│   │   └── Modules/Order/   # 订单模块单元测试
│   ├── Integration/         # 集成测试（模块协作测试）
│   │   ├── Order/           # 订单集成测试
│   │   └── test_permission.php # 权限集成测试
│   └── README.md            # 测试说明文档
├── scripts/                 # 运维脚本目录
│   ├── deploy.php           # 一键部署（数据库迁移、缓存清理）
│   ├── fix_permissions.php  # 权限修复脚本
│   ├── init_permissions.php # 权限初始化脚本
│   └── README.md            # 脚本说明文档
├── public/                  # 公共目录
│   ├── index.php            # 入口文件
│   ├── router.php           # 路由入口
│   ├── static/              # 静态资源
│   │   ├── lib/             # 第三方库
│   │   └── view/            # 视图静态资源
│   ├── admin/               # 后台管理（Vite + Vue 3 + Element Plus 打包版）
│   ├── admin-cdn/           # 后台管理（Vue 3 + Element Plus CDN 引入）
│   ├── admin-layui/         # 后台管理（Layui CDN 引入）
│   ├── app/                 # 前端展示（Vite + Vue 3 + Element Plus 打包版）
│   ├── page/                # 前端展示（Vue 3 + Element Plus CDN 引入）
│   ├── page-jquery/         # 前端展示（jQuery + Bootstrap CDN 引入）
│   └── wechat/              # 微信端页面
├── route/                   # 路由定义
│   └── app.php              # 路由配置
├── view/                    # 视图模板
│   ├── admin/               # 后台视图
│   │   └── view_example/    # 后台视图示例（新增）
│   │       └── index.php    # 视图示例模板
│   └── index/               # 前台视图
│       └── view_example/    # 前台视图示例（新增）
│           └── index.php    # 视图示例模板
├── .env                     # 环境变量
├── composer.json            # Composer 配置
└── think                    # ThinkPHP 命令行工具
```

## 自动路由系统

后端采用**混合路由模式**：手动路由 + 自动路由。

### 自动路由服务

后端使用 `AutoRouteService` 实现控制器方法的自动路由注册，基于 PHP ReflectionClass 反射机制扫描控制器类和方法。

**控制器方法命名规范**：

| 方法名 | HTTP 方法 | 路由路径 | 说明 |
|-------|----------|---------|------|
| `list()` | GET | `/{模块}/list` | 列表查询 |
| `detail($id)` | GET | `/{模块}/detail/:id` | 详情查询 |
| `add()` | POST | `/{模块}/add` | 新增 |
| `edit($id)` | POST | `/{模块}/edit/:id` | 编辑 |
| `delete($id)` | POST | `/{模块}/delete/:id` | 删除 |
| `getConfig()` | GET | `/{模块}/getConfig` | 获取模块配置 |
| `saveConfig()` | POST | `/{模块}/saveConfig` | 保存模块配置 |

**文件位置**：
- `app/service/AutoRouteService.php` - 自动路由服务类
- `app/library/RouteHelper.php` - 路由配置助手类
- `route/app.php` - 路由配置文件（含自动路由注册）

**模块配置接口**：
每个模块都应该实现 `getConfig()` 和 `saveConfig()` 方法，用于读取/写入 `modules/{模块}/module.json` 文件。

**手动路由**：
以下情况需要在 `backend/route/app.php` 中手动定义路由：
- 特殊接口（微信回调等）
- 需要复杂参数绑定的接口
- 系统核心接口

**路由缓存**：
生产环境启用路由缓存（有效期24小时），开发环境可关闭缓存以提高调试效率。

**详细文档**：
- [插件系统文档](../code-wiki/docs/05-插件系统.md) - 包含自动路由和插件开发标准规范

## Redis 智能缓存系统

### 概述

RskyCMS 采用智能 Redis 缓存驱动（AutoRedis），自动在 Redis 可用时提供高性能缓存，不可用时自动降级到 File 缓存，确保系统高可用性。

### 核心特性

| 特性 | 说明 |
|------|------|
| **自动降级** | Redis 连接失败（超时2秒）时自动切换到 File 缓存，无需人工干预 |
| **零侵入设计** | 应用代码只需调用 `Cache::get/set/delete`，无需关心底层驱动 |
| **连接池** | 支持 Redis 连接池配置，提高并发性能 |
| **自动序列化** | 数据自动序列化/反序列化，支持任意 PHP 数据类型 |
| **标签缓存** | 支持 Tag 机制，便于批量清理相关缓存 |
| **路由缓存** | 自动路由扫描结果缓存24小时，大幅提升启动速度 |

### 驱动配置

```php
// config/cache.php
return [
    'default' => env('CACHE_DRIVER', 'auto_redis'),  // 默认使用 AutoRedis
    
    'stores' => [
        'file' => [
            'type' => 'File',
            'path' => runtime_path() . 'cache',
            'expire' => 0,
        ],
        
        'redis' => [
            'type'       => 'redis',
            'host'       => env('REDIS_HOST', '127.0.0.1'),
            'port'       => env('REDIS_PORT', 6379),
            'password'   => env('REDIS_PASSWORD', null),
            'select'     => env('REDIS_SELECT', 0),
            'prefix'     => 'rskycms:',
            'expire'     => 7200,
        ],
        
        'auto_redis' => [
            'type'            => '\\rskycms\\cache\\AutoRedis',
            'host'            => env('REDIS_HOST', '127.0.0.1'),
            'port'            => env('REDIS_PORT', 6379),
            'password'        => env('REDIS_PASSWORD', null),
            'select'          => env('REDIS_SELECT', 0),
            'prefix'          => 'rskycms:',
            'expire'          => 7200,
            'connect_timeout' => 2,  // 连接超时2秒，超时自动降级到 File
        ],
    ],
];
```

### 环境变量配置

```env
# Redis 配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0
REDIS_TIMEOUT = 0
REDIS_POOL = 5

# 缓存驱动（auto_redis / redis / file）
CACHE_DRIVER = auto_redis

# 会话驱动（redis / file）
SESSION_DRIVER = redis
SESSION_EXPIRE = 7200
```

### 降级机制

AutoRedis 驱动内置了智能降级逻辑：

```
请求缓存
    ↓
检查 Redis 连接
    ↓
├─ 可用 → 使用 Redis 缓存（高性能）
│         ├─ 读取: Cache::get($key)
│         ├─ 写入: Cache::set($key, $value, $ttl)
│         └─ 删除: Cache::delete($key)
│
└─ 不可用 → 自动降级到 File 缓存（高可用）
            ├─ 数据存储在 runtime/cache/ 目录
            ├─ 无需额外配置
            └─ Redis 恢复后自动切换回 Redis
```

### 应用场景

| 场景 | 缓存 Key 前缀 | 说明 |
|------|---------------|------|
| **路由缓存** | `autoroute_admin:` / `autoroute_frontend:` | 自动路由扫描结果，有效期24小时 |
| **权限缓存** | `permission_api_prefixes:` | API 权限前缀列表 |
| **模块缓存** | `module_check_routes` | 模块路由检查缓存 |
| **标签缓存** | `tag_map:*` | 标签映射关系 |
| **API输出缓存** | `api_output:*` | API 输出规则结果缓存 |
| **登录限制** | `login_attempts:*` | 登录失败次数限制 |
| **验证码** | `captcha:*` | 图形验证码 |
| **Token黑名单** | `token_blacklist:*` | JWT Token 黑名单 |

### 缓存管理

通过系统管理接口可以清理特定类型的缓存：

```bash
# 清理登录相关缓存（登录尝试、验证码、Token黑名单）
POST /api/admin/v1/system/clear-cache?type=login

# 清理系统缓存（权限、路由、模块检查等）
POST /api/admin/v1/system/clear-cache?type=system

# 清理全部缓存
POST /api/admin/v1/system/clear-cache?type=all
```

### 性能优化建议

| 环境 | CACHE_DRIVER | SESSION_DRIVER | 说明 |
|------|--------------|----------------|------|
| **开发环境** | `auto_redis` | `file` | Redis 可用时高性能，不可用时自动降级 |
| **生产环境** | `auto_redis` | `redis` | 推荐配置，Redis 提供最佳性能 |
| **无 Redis** | `file` | `file` | 纯文件缓存，适合单机低并发 |

### 注意事项

1. **生产环境必须关闭 APP_DEBUG**：调试模式下不会读取路由缓存，影响性能
2. **Redis 密码**：如果 Redis 设置了密码，务必在 `.env` 中配置 `REDIS_PASSWORD`
3. **缓存清理**：代码更新后建议清理缓存，避免旧缓存导致异常
4. **会话安全**：生产环境建议使用 `SESSION_DRIVER = redis`，避免多服务器会话不同步

## 模块系统

### 模块结构

```
modules/{module_name}/
├── backend/                 # 后端代码
│   ├── controller/          # 控制器
│   ├── model/               # 模型
│   ├── service/             # 服务（可选）
│   ├── middleware/          # 中间件（可选）
│   ├── command/             # 命令行（可选）
│   └── sql/                 # 数据库脚本
│       ├── install.sql      # 安装脚本
│       └── uninstall.sql    # 卸载脚本
├── sql/                     # 模块注册SQL（可选）
│   └── register.sql         # 模块菜单注册、权限初始化等SQL
├── module.json              # 模块配置
└── README.md                # 模块说明
```

### 模块配置示例

```json
{
  "name": "advert",
  "title": "广告管理",
  "description": "广告管理模块",
  "version": "1.0.0",
  "author": "RskyCMS",
  "dependencies": [],
  "menu": [
    {
      "name": "广告管理",
      "path": "/module/advert/list",
      "icon": "Advertisement"
    }
  ]
}
```

## 代码生成器（Codegen）

代码生成器是 RskyCMS 的核心开发工具，通过可视化配置自动生成完整的 CRUD 代码和页面，支持零侵入安装与卸载。

### 插件目录结构

```
modules/codegen/
├── module.json                              # 模块配置
├── backend/
│   ├── controller/CodegenController.php     # API 控制器（9个接口）
│   ├── model/
│   │   ├── Codegen.php                      # 代码生成配置模型
│   │   ├── CodegenField.php                 # 字段配置模型
│   │   └── CodegenInjection.php             # 注入记录模型
│   ├── service/
│   │   ├── CodegenService.php               # 核心业务逻辑（生成/卸载）
│   │   └── BackupService.php                # 备份还原服务
│   ├── generator/
│   │   ├── SqlGenerator.php                 # SQL 生成器
│   │   ├── BackendGenerator.php             # 后端代码生成器
│   │   └── FrontendGenerator.php            # 前端代码生成器
│   └── sql/
│       ├── install.sql                      # 安装 SQL（3张表）
│       └── uninstall.sql                    # 卸载 SQL
```

### 生成代码目标位置

以 `news` 模块为例：

| 目标 | 路径 | 文件 |
|------|------|------|
| 后端模块 | `modules/news/` | Controller + Model + SQL + module.json |
| 后台页面 | `../admin/src/views/modules/news/` | List.vue + Add.vue |
| 前台页面 | `../frontend/src/views/modules/news/` | NewsList.vue + NewsDetail.vue |

### API 接口

前缀：`/api/admin/v1/codegen/`

| 接口 | 方法 | 说明 |
|------|------|------|
| /list | GET | 配置列表（分页+搜索） |
| /detail/:id | GET | 配置详情（含字段列表） |
| /add | POST | 新增配置 |
| /edit/:id | POST | 编辑配置 |
| /delete/:id | POST | 删除配置（仅未生成状态） |
| /generate/:id | POST | 执行代码生成 |
| /uninstall/:id | POST | 卸载模块（keepData 参数可选保留数据） |
| /preview/:id | GET | 预览将生成的代码 |
| /cleanup/:id | POST | 清理模块目录 |
| /backup-list/:id | GET | 获取备份文件列表 |

### 字段表单类型

| form_type | 后台组件 | 前台展示 |
|-----------|---------|---------|
| text | el-input | 文本 |
| textarea | el-input textarea | 独立区块 |
| number | el-input-number | 文本 |
| date | el-date-picker | 文本 |
| datetime | el-date-picker | 文本 |
| select | el-select | 选项映射 |
| radio | el-radio-group | 选项映射 |
| checkbox | el-checkbox-group | 文本 |
| image | UploadImage | el-image |
| file | UploadFile | 下载链接 |
| other | UploadFile | 下载链接 |

### 零侵入设计

- **路由自动注册**：后端 AutoRouteService + 前端 import.meta.glob，无需修改路由文件
- **四层防护**：零侵入设计 → 基础设施依赖 → 精准注入标记 → 完整备份还原
- **卸载清理**：删除 backend/modules/{name}/ + admin/src/views/modules/{name}/ + frontend/src/views/modules/{name}/ + 数据库表 + 记录

### 使用流程

1. 进入后台「代码生成器」列表页
2. 点击「添加代码生成器」，配置模块信息和字段
3. 点击「预览」确认代码内容
4. 点击「生成」执行代码生成
5. 刷新后台页面，左侧菜单出现新模块
6. 卸载时点击「卸载」，选择是否保留数据

### 详细文档

- [code-wiki/docs/05-插件系统.md](../code-wiki/docs/05-插件系统.md) - 代码生成器完整文档
- `modules/codegen/README.md`

## 前后端分离静态资源模块

项目在 `public/` 目录下提供多种前后端分离的静态资源方案，可直接访问无需构建：

### 管理后台模块

| 模块名称 | 访问路径 | 技术栈 | 说明 |
| ------- | ------- | ------ | ---- |
| admin | `/admin/` | Vite + Vue 3 + Element Plus 打包版 | 完整功能的后台管理，推荐使用 |
| admin-cdn | `/admin-cdn/` | Vue 3 + Element Plus CDN 引入 | 无需构建，直接使用 CDN 资源的轻量级后台 |
| admin-layui | `/admin-layui/` | Layui CDN 引入 | 基于 Layui 的传统风格后台 |

### 前端展示模块

| 模块名称 | 访问路径 | 技术栈 | 说明 |
| ------- | ------- | ------ | ---- |
| app | `/app/` | Vite + Vue 3 + Element Plus 打包版 | 完整功能的前台展示，推荐使用 |
| page | `/page/` | Vue 3 + Element Plus CDN 引入 | 无需构建，直接使用 CDN 资源的轻量级前台 |
| page-jquery | `/page-jquery/` | jQuery + Bootstrap CDN 引入 | 基于 jQuery 的传统风格前台 |
| wechat | `/wechat/` | 自定义微信端 | 微信公众号专属页面（反馈、调研、等级测试等） |

## 原生视图页面

### 原生视图跳转入口

| 页面名称 | 访问地址 | 控制器 | 说明 |
| :--- | :--- | :--- | :--- |
| 前台入口 | `/web/` | `app\index\controller\Index` | 跳转到前台应用 |
| 后台入口 | `/manage/` | `app\admin\controller\Index` | 跳转到后台管理 |

### 视图模板示例

项目提供视图模板使用示例，演示如何在 ThinkPHP 中使用原生 PHP 模板：

| 示例类型 | URL | 说明 |
| :--- | :--- | :--- |
| 后台示例 | `/admin/view-example/index` | 演示后台视图模板的基本使用 |
| 前台示例 | `/view-example/index` | 演示前台视图模板的基本使用 |

#### 后台视图示例
- **控制器**：`app\admin\controller\ViewExample`
- **模板位置**：`view/admin/view_example/index.php`
- **功能**：展示后台模板使用，包含数据传递、循环展示等特性

#### 前台视图示例
- **控制器**：`app\index\controller\ViewExample`
- **模板位置**：`view/index/view_example/index.php`
- **功能**：展示前台模板使用，包含响应式设计、导航链接等特性

## API 接口测试

项目提供 Postman 接口测试集合，覆盖所有 API 接口和原生视图页面。

### 文件说明

| 文件 | 说明 |
| :--- | :--- |
| `RSky_CMS_API_Tests.postman_collection.json` | Postman 接口测试集合 |

### 导入方式

1. 打开 Postman，点击 **Import**
2. 选择 `RSky_CMS_API_Tests.postman_collection.json` 文件
3. 导入成功后即可使用

### 测试用例分组

| 分组 | 说明 |
| :--- | :--- |
| 前台视图页面 | 首页、测试页、内容列表/详情、分类页、单页详情等 |
| 后台视图页面 | 登录页、后台首页、内容/分类/页面/用户管理等 |
| 前台API接口 `/api/v1/` | 用户模块、内容模块、分类模块、单页模块、配置模块、验证码 |
| 后台API接口 `/api/admin/v1/` | 认证模块、管理员管理、菜单管理、内容管理、分类管理、单页管理、用户管理、系统配置、上传、仪表盘 |

### 环境变量

导入后需在 Postman 中配置以下变量：

| 变量名 | 默认值 | 说明 |
| :--- | :--- | :--- |
| `base_url` | `http://localhost:8000` | 后端 API 地址 |
| `admin_token` | 空 | 管理员 JWT Token |
| `user_token` | 空 | 用户 JWT Token |

### 使用步骤

1. 启动后端服务：`php think run -p 8000`
2. 通过 `/api/admin/v1/auth/login` 登录获取管理员 Token
3. 将 Token 填入 `admin_token` 变量
4. 选择对应请求点击 **Send** 即可测试

## API 接口约定

### 基础路径

| API类型 | 路径前缀 | 说明 |
| :--- | :--- | :--- |
| 前台API | `/api/v1` | 供前端Vue应用调用 |
| 后台API | `/api/admin/v1` | 供后台管理应用调用 |

### 认证方式

使用 JWT Token 认证，请求头格式：

```
Authorization: Bearer <token>
```

### 响应格式

```json
{
  "code": 200,
  "message": "success",
  "data": {}
}
```

| 状态码 | 说明 |
| :--- | :--- |
| 0 / 200 | 成功 |
| 401 | 未授权 |
| 403 | 无权限 |
| 404 | 资源不存在 |
| 500 | 服务器错误 |

### 分页响应

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [],
    "total": 100,
    "page": 1,
    "size": 10
  }
}
```

## 核心接口

### 前台API接口（`/api/v1/`）

| 接口 | 方法 | 描述 |
| :--- | :--- | :--- |
| `/api/v1/user/register` | POST | 用户注册 |
| `/api/v1/user/login` | POST | 用户登录 |
| `/api/v1/user/info` | GET | 获取用户信息 |
| `/api/v1/content/list` | GET | 内容列表 |
| `/api/v1/content/detail/:id` | GET | 内容详情 |
| `/api/v1/category/all` | GET | 分类列表 |
| `/api/v1/page/all` | GET | 单页列表 |

### 后台API接口（`/api/admin/v1/`）

| 接口 | 方法 | 描述 |
| :--- | :--- | :--- |
| `/api/admin/v1/auth/login` | POST | 管理员登录 |
| `/api/admin/v1/auth/logout` | POST | 管理员退出 |
| `/api/admin/v1/auth/info` | GET | 获取管理员信息 |
| `/api/admin/v1/admin/list` | GET | 管理员列表 |
| `/api/admin/v1/admin/add` | POST | 添加管理员 |
| `/api/admin/v1/admin/edit/:id` | POST | 编辑管理员 |
| `/api/admin/v1/admin/delete/:id` | POST | 删除管理员 |
| `/api/admin/v1/menu/tree` | GET | 获取菜单树 |
| `/api/admin/v1/menu/list` | GET | 菜单列表 |
| `/api/admin/v1/menu/add` | POST | 添加菜单 |
| `/api/admin/v1/menu/edit/:id` | POST | 编辑菜单 |
| `/api/admin/v1/menu/delete/:id` | POST | 删除菜单 |

## 开发规范

### 命名规范

- 控制器类名：`XxxController.php`（大驼峰）
- 模型类名：`Xxx.php`（大驼峰）
- 方法名：`getList()`（小驼峰）
- 数据库表名：`rsky_xxx_xxx`（下划线分隔）

### 代码风格

- 遵循 PSR-2 命名规范
- 方法添加 PHPDoc 注释
- 使用类型声明
- 异常处理使用 try-catch

### 安全规范

- 防止 SQL 注入（使用 ORM）
- 防止 XSS 攻击（输出过滤）
- 密码使用 BCrypt 加密
- Token 使用 JWT

## 命令行工具

```bash
# 启动开发服务器
php think run

# 清除缓存
php think clear

# 查看路由列表
php think route:list

# 安装模块
php think module:install <module_name>

# 卸载模块
php think module:uninstall <module_name>
```

## 常见问题

### 1. 数据库连接失败

检查 `.env` 文件中的数据库配置，确保 MySQL 服务正常运行。

### 2. 权限错误

检查 `public/` 目录权限，确保 PHP 有读写权限。

### 3. 模块加载失败

检查 `modules/{module_name}/module.json` 配置是否正确，执行 `php think clear` 清除缓存。

### 4. CORS 错误

确保 `config/cors.php` 配置正确，允许前端域名访问。

### 5. 视图渲染错误

确保视图文件存在于 `view/` 目录下，检查模板语法是否正确。

## License

Apache-2.0 License

---

**RskyCMS** - 现代化内容管理系统