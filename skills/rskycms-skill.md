---
name: rskycms
description: "RskyCMS（基于 ThinkPHP 8 + Vue 3 + Element Plus 的内容管理系统）的项目开发规则与规范。Use this skill when working on RskyCMS project, developing plugins, modifying routes, configuring themes, or following project conventions."
---

# RskyCMS 项目开发规范

## 1. 项目概述

RskyCMS 是一款采用前后端分离架构、插件化扩展的 CMS 系统。

| 端 | 技术栈 |
|---|---|
| 后端 | **PHP 8.2+** · ThinkPHP 8.x · MySQL 5.7+ |
| 后台 | Vite · Vue 3 · TypeScript · Element Plus · Pinia · Vue Router |
| 前台 | Vite · Vue 3 · TypeScript · Element Plus |
| 静态页 | Vue CDN 版 · jQuery 版 · H5 移动端 |

### 1.1 目录结构

```
rsky-cms/
├── backend/                          # ThinkPHP 8.x 后端
│   ├── app/                          # 应用代码（controller / model / middleware / service / library）
│   ├── config/                       # 配置（含 route-prefix.php、cors.php、route-permissions.json）
│   ├── route/app.php                 # 路由（混合模式：手动+自动）
│   ├── modules/                      # 11 个插件模块
│   │   ├── advert/    content/    customapi/    friendlink/
│   │   ├── guestbook/ miniapp/   order/       page/
│   │   ├── tag/          wechat/
│   │   └── codegen/                 # 代码生成器
│   ├── sql/                          # 数据库脚本（cms_rsky_cn.sql / init.sql 等）
│   ├── tests/                        # PHPUnit 单元 / 集成测试
│   └── public/                       # 入口目录
│       ├── admin/      app/         # admin/frontend 构建产物
│       ├── page/       page-jquery/ # 前台静态页（Vue CDN / jQuery）
│       ├── h5/                      # 移动端 H5
│       ├── admin-cdn/               # CDN 版管理后台
│       └── vben-admin/              # Vben Admin 新后台打包产物（/vben-admin/）
├── admin/                            # 后台前端（Vue 3 + TS + Element Plus）
├── VbenAdmin/                        # 新后台（Vben Admin + Ant Design Vue，pnpm monorepo，5666）
├── frontend/                         # 前台前端（Vue 3 + TS + Element Plus）
├── miniprogram/                      # 微信小程序端（uni-app + Vue 3）
├── tool/                             # 开发管理器（dev-launcher）、打包部署、测试脚本（tests/）
├── docs/                             # 主题文档（配置 / 数据库 / 路由 / 功能特性 / 阶段报告）
├── code-wiki/                        # 代码级技术文档（架构 / 后端 / 前端 / 插件 / API / 安全 / 部署）
└── skills/                           # 项目 Skill 与文档（根目录，随仓库同步）
    ├── rskycms-skill.md              # ← 当前文件所在
    ├── rskycms.skil / rskycms-config.json
    ├── vue3-ts-dev-rules/SKILL.md    # Vue 3 + TS 通用前端规范
    ├── architecture-mindmap.md/.mmd  # 架构思维导图
    └── documents/                    # 详细技术文档（权限 / 日志 / 验证清单 / 文档校验）
```

### 1.2 内置模块（11 个）

| 模块代码 | 名称 | 说明 |
|---------|------|------|
| `codegen` | 代码生成器 | 可视化 CRUD 生成，零侵入安装卸载 |
| `wechat` | 微信管理 | 公众号自动回复、粉丝、群发、素材、菜单、场景 |
| `content` | 内容管理 | 分类 + 内容（含自定义接口输出） |
| `page` | 单页管理 | 单页创建与管理 |
| `tag` | 标签管理 | 内容标签关联、标签地图 |
| `advert` | 广告管理 | 广告位 + 广告投放 |
| `friendlink` | 友情链接 | 分类 + 链接管理 |
| `guestbook` | 留言管理 | 前台提交 + 后台审核 |
| `customapi` | 万能 API | 自定义接口输出规则 |
| `order` | 订单系统 | 商品管理、订单管理、微信支付一体化 |
| `miniapp` | 微信小程序 | 页面配置、用户管理、分享功能 |

### 1.3 权限管理（按钮级）

权限系统从菜单级细化到按钮级，支持 add/edit/delete 等操作权限控制：

| 组件 | 位置 | 说明 |
|------|------|------|
| `PermissionCheck` | `app/middleware/PermissionCheck.php` | 权限校验中间件，基于路由前缀匹配 |
| `PermissionService` | `app/service/PermissionService.php` | 统一权限校验方法 |
| `Permission` | `app/model/Permission.php` | 权限模型 |
| `ModulePermission` | `app/model/ModulePermission.php` | 模块权限模型 |

**权限编码规范**：`模块名:操作`（如 `admin:add`、`content:edit`、`order:delete`）

### 1.4 操作日志

| 组件 | 位置 | 说明 |
|------|------|------|
| `AdminOperationLog` | `app/model/AdminOperationLog.php` | 操作日志模型 |
| `OperationLogController` | `app/controller/admin/OperationLogController.php` | 日志控制器 |

**日志接口**：
- `GET /api/admin/v1/operation-log/list` - 日志列表
- `GET /api/admin/v1/operation-log/detail/:id` - 日志详情
- `POST /api/admin/v1/operation-log/clean` - 清理旧日志

### 1.5 测试与运维

| 目录 | 说明 |
|------|------|
| `tests/Unit/` | 单元测试（无数据库依赖） |
| `tests/Integration/` | 集成测试（模块协作测试） |
| `scripts/` | 运维脚本（deploy.php、fix_permissions.php、init_permissions.php） |

---

## 2. 硬性约束

> 这些是项目不可违反的硬性规则，新代码必须严格遵守。

### 2.1 PHP 8.2+ 兼容

- 最低版本：**PHP 8.2**（8.0/8.1 已停止支持）
- `composer.json` 已锁定 `php >= 8.2.0`、`phpunit ^11.0`（PHPUnit 12 要求 PHP 8.4+，与项目最低版本冲突）
- 所有控制器类的属性**必须显式声明类型**，禁止动态属性（PHP 8.2 已废弃 `Creation of dynamic property`）
- `app\BaseController` 使用 `#[\AllowDynamicProperties]` 作为临时兜底；新增子类应逐步显式声明属性
- 优先使用 `int|string` 联合类型和 `readonly` 修饰符
- 避免三元表达式两分支返回相同值的"恒真"模式
- 命名空间下使用全局属性类时必须 `use \AllowDynamicProperties;`（**带前导反斜杠**），否则解析为命名空间内的别名

**升级 PHP 8.2 后必须执行**：

```bash
php -v                                    # 验证版本
cd backend && composer dump-autoload      # 重新生成自动加载
rm -rf runtime                            # 清理 TP 缓存（PowerShell: Remove-Item -Recurse -Force runtime）
./vendor/bin/phpunit tests/PhpVersionTest.php   # 兼容性验证
```

### 2.2 JWT 与认证

- **强制**：所有 JWT 操作必须通过 `JwtService`（`app/service/JwtService.php`），**禁止**在控制器直接调用 `Firebase\JWT\JWT`
- `JwtService` 内部校验 `JWT_SECRET` 长度 >= 32 字符，不满足抛出 `\RuntimeException`
- Token 黑名单由 `AuthService` 管理，登出时调用 `blacklistToken()` 加入黑名单
- 密码使用 `password_hash` / `password_verify` 单向哈希，**禁止**明文存储或可逆加密
- 超级管理员 ID 使用 `SystemConstants::SUPER_ADMIN_ID`，**禁止硬编码 `1`**
- 登录暴力破解防护：默认 5 次失败后锁定 900 秒（可通过 env 配置）

### 2.3 路由与命名

- 路由前缀：前台 `api/v1`（`ROUTE_PREFIX_FRONTEND`）、后台 `api/admin/v1`（`ROUTE_PREFIX_ADMIN`）
- 前端菜单的 `path` 必须与路由生成的最终路径完全一致
- 前端组件跳转插件 Demo 统一使用 `<router-link>`，不要用 `<a>`（自动处理 base URL）
- 后端方法命名严格遵循自动路由约定（见 §3.2）
- `CORS_ORIGINS=*` 与 `CORS_ALLOW_CREDENTIALS=true` **不可同时使用**
- 生产环境 `CORS_ORIGINS` 禁止使用通配符 `*`，必须显式配置域名列表

### 2.4 视图与模板

- 后台分页组件必须使用 Element Plus 中文模式分页
- 非前后端分离的页面统一以 `/site` 前缀访问
- 模板文件位于 `public/site/`，使用 `.html` 后缀 + Think 模板引擎标签（`{$var}`、`{foreach}`、`{include file='…'}`）
- `public/site/.htaccess` 已禁止直接访问 `.php` / `.html`
- `config/view.php` 必须设置 `'type' => 'Think'`、`'view_suffix' => 'html'`
- 前端 Vue CDN 页存放在 `public/page/`，jQuery 页存放在 `public/page-jquery/`
- 路由注册时**具体路由在前、通用路由在后**；带参数的路由必须以 `$` 结尾精确匹配

### 2.5 模块安装

模块安装 / 卸载 SQL **必须使用 `Db::execute()`**，不要使用 PDO 原生事务（DDL 会触发 `no active transaction` 错误）

### 2.6 安全防护

- **环境配置**：`.env` 文件不提交 git（`.gitignore` 已忽略），仅提交 `.env.example` 模板
- **JWT_SECRET**：必须使用强随机密钥（>= 32 字符），生成命令 `php -r "echo bin2hex(random_bytes(32));"`
- **文件上传**：白名单 MIME + `finfo` 真实探测 + `getimagesize` 真实图片校验 + 禁止 SVG（可含 XSS）
- **文件名**：使用 `random_bytes` 生成，**禁止** `microtime`（可预测）
- **CSRF 防护**：写操作必须携带 `X-CSRF-Token`，使用 `hash_equals` 防时序攻击
- **接口限流**：登录 10 次/60 秒、验证码 30 次/60 秒、微信回调 30 次/60 秒
- **SQL 注入**：使用 ThinkPHP 查询构建器或参数绑定，**禁止**拼接 SQL
- **动态标识符**：表名 / 字段名等无法参数绑定的标识符，必须先做格式校验（`/^[A-Za-z0-9_]+$/`）并命中白名单（参考 `CustomApiRule::getTableFields()`）；`SHOW COLUMNS` 等语句同样禁止直接拼请求参数
- **文件路径参数**：下载 / 写入接口**禁止**直接使用请求传入的保存路径；文件名只取 `basename` 净化、强制落在应用 `runtime/` 白名单目录内、拒绝 `php/php3/phtml/phar/html/htm/js/svg` 等可执行或脚本扩展名（参考 `WechatMaterialPlusController::download()`）
- **批量操作**：`ids` 参数必须校验为数组并逐项 `intval` 过滤正整数后再 `whereIn`，空数组直接拒绝
- **上传扩展名**：即使配置写了 `svg`，`Upload` 控制器也会将其剔除（SVG 可内嵌脚本）
- **XSS 防护**：前端输出使用 Vue 自动转义，**禁止** `v-html` 渲染用户输入（富文本须经 `applySanitize` / `sanitizeHtml` 净化）
- **敏感信息**：禁止在代码、日志、响应中泄露密码 / 密钥 / Token
- **越权检查**：超级管理员判断统一使用 `SystemConstants::SUPER_ADMIN_ID`，避免各处硬编码 `1` 漏改

### 2.7 代码注释（强制）

| 维度 | 要求 |
|------|------|
| 语言 | **中文**（与用户沟通语言一致） |
| 类 | 顶部必须有中文功能说明 + 继承关系 / 核心特性 |
| 方法 | 必须有中文注释（功能 / 参数 / 返回值） |
| 行内 | 复杂逻辑、关键安全代码必须有"为什么"型中文注释 |
| 测试 | 测试类 / 方法 / 分组必须有中文注释说明测试意图 |
| 移除 | **严禁移除任何已有注释**，即使已不适用也应修改而非删除 |

---

## 3. 自动路由系统

> 项目采用**手动路由 + 自动路由**混合模式。

### 3.1 前端自动路由

- 基于 Vite `import.meta.glob` 扫描 `.vue` 文件
- **扫描目录**：`admin/src/views/modules/` 与 `frontend/src/views/modules/`
- **命名约定**：`{模块名Pascal}{功能}.vue` → `/module/{模块代码}/{功能路径}`
- **排除子组件**：被页面引用的表单 / 弹窗 / 展示型子组件（如 `ApiRuleForm`、`CustomApiRuleForm`、`UserGroupAssignDialog`、`GapTable`、`FieldConfigEditor`、`FilterConfigEditor`）必须登记到 `admin/src/router/auto-routes.ts` 的 `excludeFiles`，否则会被扫描成幽灵路由（空页面）
- **编辑页传参**：只有确认路由带 `:id` 时才用 `route.params.id`；一般 Add 页路径为 `/module/{code}/add`（不带参数），编辑态统一用 `?id=` 查询参数（参考 `modules/demo/Add.vue`：`router.push('/module/demo/add?id=' + row.id)` + `route.query.id`）
- **路由跳转路径必须与自动路由生成的一致**：`/module/{code}/...`，不要出现 `/order/list`、`/wechat-config` 之类旧短路径

| 文件名 | 路由 |
|--------|------|
| `ContentList.vue` | `/module/content/list` |
| `ContentDetail.vue` | `/module/content/detail/:id` |
| `AdvertPositionList.vue` | `/module/advert/position/list` |
| `WechatGroupList.vue` | `/module/wechat/groups`（通过 `SPECIAL_ROUTE_MAPPINGS` 映射） |

- **特殊映射**：不符合命名约定的组件，在 `auto-routes.ts` 的 `SPECIAL_ROUTE_MAPPINGS`（来自 `routeMappings.json`）中配置
- **共享组件**：放在 `views/modules/` 根目录的组件（如 `ModuleConfig.vue`）需在 `index.ts` 手动注册

### 3.2 后端自动路由

- 基于 PHP `ReflectionClass` 扫描控制器方法

| 方法 | HTTP | 路由 |
|------|------|------|
| `list()` | GET | `/{模块}/list` |
| `detail($id)` | GET | `/{模块}/detail/:id` |
| `add()` | POST | `/{模块}/add` |
| `edit($id)` | POST | `/{模块}/edit/:id` |
| `delete($id)` | POST | `/{模块}/delete/:id` |
| `getConfig()` | GET | `/{模块}/getConfig` |
| `saveConfig()` | POST | `/{模块}/saveConfig` |

- **核心文件**：`backend/app/service/AutoRouteService.php`、`backend/app/library/RouteHelper.php`
- **路由缓存**：生产 24h，开发可关闭

### 3.3 通用模块配置接口

```
GET  api/admin/v1/module/config/:code    # 读取 modules/{code}/module.json
POST api/admin/v1/module/config/:code    # 写入 modules/{code}/module.json
```

---

## 4. 后端开发规范

### 4.1 控制器

- 全部继承 `app\controller\BaseController`
- 命名：`{Name}Controller.php`（首字母大写 + `Controller` 后缀）
- 标准 CRUD 方法：`list` / `detail` / `add` / `edit` / `delete`
- 配置方法：`getConfig` / `saveConfig`
- 响应统一通过 `BaseController` 的 `success()` / `error()` Trait 方法
- 列表查询统一使用 `listQuery()` 方法
- 属性必须显式声明（PHP 8.2+）

### 4.2 中间件

| 中间件 | 位置 | 用途 |
|--------|------|------|
| Auth | `app/middleware/Auth.php` | JWT 认证 |
| Cors | `app/middleware/Cors.php` | 跨域处理（生产环境禁止通配符 *） |
| ModuleCheck | `app/middleware/ModuleCheck.php` | 模块启用检查 |
| PermissionCheck | `app/middleware/PermissionCheck.php` | 权限校验（菜单级 + 按钮级） |
| ContentAccessCheck | `app/middleware/ContentAccessCheck.php` | 内容访问控制 |
| Csrf | `app/middleware/Csrf.php` | CSRF 防护（hash_equals 防时序攻击） |
| RateLimit | `app/middleware/RateLimit.php` | 接口限流（固定窗口计数器） |
| OperationLog | `app/middleware/OperationLog.php` | 操作日志记录 |
| WechatApiCheck | `modules/wechat/backend/middleware/WechatApiCheck.php` | 微信 API 配置检查 |
| PaymentNotify | `modules/order/backend/middleware/PaymentNotify.php` | 微信支付回调签名验证 |

### 4.3 服务层

| 服务 | 位置 | 用途 |
|------|------|------|
| ModuleService | `app/service/ModuleService.php` | 模块管理（安装 / 卸载 / 同步） |
| ModuleLoader | `app/service/ModuleLoader.php` | 模块加载 |
| AutoRouteService | `app/service/AutoRouteService.php` | 自动路由生成 |
| AuthService | `app/service/AuthService.php` | 认证服务（含 Token 黑名单） |
| JwtService | `app/service/JwtService.php` | JWT 统一服务（生成 / 验证 / 解码 Token） |
| PermissionService | `app/service/PermissionService.php` | 权限服务（菜单级 + 按钮级） |
| ContentAccessService | `app/service/ContentAccessService.php` | 内容访问控制 |
| OperationLogService | `app/service/OperationLogService.php` | 操作日志服务 |

### 4.3.1 系统常量

| 常量 | 位置 | 用途 |
|------|------|------|
| SystemConstants | `app/constants/SystemConstants.php` | 系统常量集中管理（超级管理员 ID、分页、JWT、登录策略等） |

**使用规范**：
- 超级管理员 ID：使用 `SystemConstants::SUPER_ADMIN_ID`，**禁止硬编码 `1`**
- 超级管理员角色 ID：使用 `SystemConstants::SUPER_ADMIN_ROLE_ID`
- JWT 默认有效期：使用 `SystemConstants::JWT_DEFAULT_EXPIRE`
- 登录策略：使用 `SystemConstants::LOGIN_MAX_ATTEMPTS` / `LOGIN_LOCKOUT_TIME`
- 密码长度：使用 `SystemConstants::PASSWORD_MIN_LENGTH`

### 4.3.2 JWT 使用规范

**强制**：所有 JWT 令牌的生成与验证必须通过 `JwtService`，**禁止**在控制器中直接调用 `Firebase\JWT\JWT`。

```php
// ✅ 正确：使用 JwtService
$jwtService = new \app\service\JwtService();
$token = $jwtService->generateAdminToken($adminId, $username, $roleId);
$decoded = $jwtService->decodeFromRequest(); // 从请求头提取并解码

// ❌ 错误：直接调用 JWT 类
$token = \Firebase\JWT\JWT::encode($payload, $jwtSecret, 'HS256');
$decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($jwtSecret, 'HS256'));
```

`JwtService` 提供：
- `generateAdminToken()` - 生成管理员 Token
- `generateUserToken()` - 生成前台用户 Token
- `verifyToken()` - 验证并解码 Token
- `decodeFromRequest()` - 从请求头提取并解码 Token（自动去除 Bearer 前缀）
- `getSecret()` - 获取密钥并校验最小长度（>= 32 字符）

### 4.4 模块目录结构

```
backend/modules/{code}/
├── backend/
│   ├── controller/         # 控制器
│   ├── model/              # 模型
│   ├── service/            # 服务层（可选）
│   ├── middleware/         # 中间件（可选）
│   ├── command/            # 命令行（可选）
│   └── sql/
│       ├── install.sql     # 安装 SQL
│       └── uninstall.sql   # 卸载 SQL
├── sql/register.sql        # 菜单注册 / 权限初始化（可选）
├── module.json             # 模块配置
└── README.md               # 模块说明
```

### 4.5 module.json 配置

```json
{
  "code": "{code}",
  "name": "{模块名称}",
  "description": "{模块描述}",
  "version": "1.0.0",
  "author": "RskyCMS",
  "icon": "{Element Plus 图标名}",
  "is_system": false,
  "sort": 10,
  "dependencies": [],
  "config": {
    "frontend_domain": "",
    "detail_path": "/{code}/show/"
  },
  "menus": [
    {"name": "模块配置", "path": "/module/{code}/config-base", "component": "ModuleConfig"},
    {"name": "列表管理", "path": "/module/{code}/list", "component": "{Code}List", "sort": 1}
  ]
}
```

### 4.6 数据库规范

- 表名 / 字段名：小写 + 下划线（如 `user_name`）
- 主键：`id` INT 自增
- 时间字段：`create_time` / `update_time`（DATETIME）
- 状态字段：`status` TINYINT（1 启用 / 0 禁用）
- 字符集：utf8mb4

#### 密码管理

- 存储：`password_hash($pwd, PASSWORD_DEFAULT)`
- 验证：`password_verify($pwd, $hash)`
- 模型 Mutator 需通过 `password_get_info()` 防重复哈希

#### UUID + Slug 防爬取

`content`、`page` 等模块采用 `uuid`（CHAR(32)）+ `slug`（VARCHAR(8)）双字段机制：

- `uuid`：内部数据关联、数据迁移、防枚举
- `slug`：对外分享链接（取 `md5(uuid)` 前 8 位）
- 模型 `onBeforeInsert` 事件自动生成
- 历史数据刷入：`php script/backfill_uuid_slug.php`

---

## 5. 前端开发规范

### 5.1 admin / frontend 通用

- 使用 `<script setup lang="ts">` 语法
- 组件名 PascalCase（如 `AdminList.vue`）
- 模块页面放在 `views/modules/{模块代码}/` 目录
- 路径别名 `@` → `src`
- API 请求统一使用 `@/utils/request.ts`
- 状态管理使用 Pinia
- 组件目录：`components/` · 业务复用 `composables/`
- 全局功能组件（见 §6.4）按需 import，不做全局注册

### 5.2 后台页面规范

- 列表容器使用 `.page`，查询区 `.query-area`，分页区 `.pagination-area`
- 弹窗使用 `el-dialog`，宽度 500px，开启 `destroy-on-close`
- 表单验证使用 `FormRules`
- 颜色**必须使用 CSS 变量（`--rs-*` 前缀）**，禁止硬编码
- 移动端隐藏文字标签使用 `.hide-on-mobile` 类

---

## 6. 主题与 UI 架构

### 6.1 主题系统

- **核心文件**：`admin/src/theme/index.ts`（主题定义 + CSS 变量应用引擎）
- **设置 Store**：`admin/src/stores/settings.ts`（Pinia）
- **CSS 变量前缀**：统一 `--rs-`
- **暗黑模式**：通过 `html.dark` 类名切换，同时覆盖 Element Plus 暗黑变量
- **持久化**：用户偏好保存到 `localStorage`，键名 `rskycms_settings`
- **预设主题（8 套）**：

| 主题 | 标签 | 模式 | 主色 |
|------|------|------|------|
| `default` | 默认蓝紫 | light | #667eea |
| `tech-blue` | 科技蓝 | light | #409eff |
| `fresh-green` | 清新绿 | light | #67c23a |
| `warm-orange` | 活力橙 | light | #e6a23c |
| `elegant-red` | 中国红 | light | #f56c6c |
| `dark` | 暗黑模式 | dark | #667eea |
| `dark-blue` | 深蓝暗黑 | dark | #409eff |
| `dark-green` | 深绿暗黑 | dark | #67c23a |

- **常用变量**：`--rs-primary`、`--rs-primary-light/dark`、`--rs-sidebar-bg/text/active-*`、`--rs-header-bg/text`、`--rs-main-bg`、`--rs-card-bg`、`--rs-text-primary/regular/secondary/placeholder`、`--rs-border/-light`、`--rs-shadow`、`--rs-dialog-header-bg/text`

### 6.1.1 布局模式与偏好设置抽屉（2026-12 新增）

`stores/settings.ts` 的 `AppSettings` 共 9 个字段：`themeName` / `layoutMode` / `sidebarCollapsed` / `showTagsView` / `fixedHeader` / `showBreadcrumb` / `showLogo` / `fontSize` / `animationEnabled`。

| layoutMode | 英文名 | 结构 |
|---|---|---|
| `side` | 侧边菜单（默认） | 左侧 Logo + 菜单，顶栏面包屑 |
| `top` | 顶部菜单 | 顶栏横向一级菜单，无侧边栏，独立面包屑行 |
| `mix` | 混合菜单 | 顶栏横向一级菜单 + 左侧显示当前一级菜单的子菜单 |

- 移动端（<768px）**强制回退 `side` 抽屉布局**（`effectiveLayoutMode`），不受 `layoutMode` 影响
- 偏好设置入口：顶栏齿轮按钮 → `SettingsDrawer.vue`（布局三卡预览 / 主题预设 / 界面开关 / 字号 12–18px / 重置）；布局类名写在 `el-container`：`layout-side | layout-top | layout-mix`
- `App.vue` 监听 `fontSize` / `animationEnabled`，写入 `--rs-font-size` 和 `html.rs-no-animation`（关闭过渡动画）；`html.dark` 暗黑模式不变
- 新增全局组件或布局模式时，同步更新：`settings.ts`、`Layout.vue`、`SettingsDrawer.vue`、`styles/index.css`、本文件与 `rskycms-config.json`

### 6.2 响应式断点

| 断点 | 宽度 | 布局策略 |
|------|------|---------|
| 桌面 | ≥1200px | 完整布局，侧边栏常驻 |
| 中屏 | 992-1199px | 缩小间距，侧边栏常驻 |
| 平板 | 768-991px | 侧边栏默认折叠，隐藏文字 |
| 移动端 | <768px | 侧边栏抽屉式，隐藏面包屑 |

- 移动端侧边栏：`position: fixed` + `transform: translateX(-100%)`
- 移动端检测：`window.innerWidth < 768`（在 Layout 中通过 `isMobile` ref 管理）
- 对话框移动端宽度：92%（≤768px）/ 96%（≤480px）

### 6.3 性能优化

- 菜单数据缓存到 `sessionStorage`（键名 `rskycms_menu_tree`）
- Element Plus 图标按需 import，移除全局 `app.component()` 批量注册
- 所有页面组件使用 `() => import()` 动态导入
- Layout 中使用 `Map` 缓存已解析的图标组件引用

### 6.4 全局功能组件

| 组件 | 路径 | 功能 |
|------|------|------|
| ThemeSwitcher | `components/ThemeSwitcher.vue` | 明暗模式 + 主题色切换 |
| SettingsDrawer | `components/SettingsDrawer.vue` | 偏好设置抽屉（布局模式 / 主题 / 开关 / 字号） |
| MenuItem | `components/MenuItem.vue` | 递归菜单项（侧边/顶部菜单共用；`item` / `depth` / `indexPrefix` props，`@prefetch` 事件） |
| GlobalSearch | `components/GlobalSearch.vue` | Ctrl+K 全局搜索 |
| NotificationCenter | `components/NotificationCenter.vue` | 通知中心 + 未读标记 |
| FullscreenToggle | `components/FullscreenToggle.vue` | 全屏切换 |
| Tabs | `components/Tabs.vue` | 多标签页管理（关闭其他 / 全部） |
| BrandLogo | `components/BrandLogo.vue` | 品牌 SVG Logo |
| ShareQrcodeDialog | `components/ShareQrcodeDialog.vue` | 内容 / 单页分享二维码弹窗 |
| UploadImage / UploadFile | `components/UploadImage.vue` / `UploadFile.vue` | 图片 / 文件上传 |
| VirtualList | `components/VirtualList.vue` | 虚拟列表 |
| ParticleBackground | `components/ParticleBackground.vue` | 登录页粒子背景 |
| ErrorPage | `views/ErrorPage.vue` | 404 / 500 统一错误页 |

---

## 7. 开发流程与常用任务

### 7.1 新增管理页面

1. 后端：Controller + Model（如需配置页加 `getConfig` / `saveConfig`）
2. 路由自动注册（无需手改 `route/app.php`，除非是核心手动路由）
3. 前台：在 `admin/src/views/modules/{code}/` 新建 `{Code}List.vue` / `{Code}Add.vue`
4. 在 `module.json` 添加菜单，并在 `backend/sql/cms_rsky_cn.sql` 的 `menu` 表与 `backend/config/route-permissions.json` 的 `menu_api_map` 补对应项（否则菜单不可见 / 非超管角色无法访问）
5. 若新页面是子组件非独立路由，加入 `auto-routes.ts` 的 `excludeFiles`（见 §3.1）
6. 同步更新 `docs/自动路由.md`、`docs/项目结构.md` 与本文件

### 7.2 新增模块

1. `backend/modules/{code}/` 创建目录，编写 `module.json`
2. 创建 `install.sql` / `uninstall.sql`，实现 Controller / Model
3. 前端在 `admin/src/views/modules/{code}/` 创建页面（路由自动注册）
4. 通过「代码生成器」可视化生成完整 CRUD（推荐方式）

### 7.3 添加共享组件路由

1. 组件放在 `admin/src/views/modules/` 根目录
2. 在 `admin/src/router/index.ts` 的"共享组件路由"区域手动注册

### 7.4 添加插件 Demo

- 后端演示：在 `admin/src/views/modules/{code}/demo/` 生成 `{Plugin}Demo.vue` + `api.ts` + `types.ts` + `README.md`（中文注释）
- 前端跳转统一使用 `<router-link>`，不用 `<a>`

### 7.5 文档与 Skill 同步（强制）

代码变更提交前，必须同步更新受影响文档并运行校验：

1. 改菜单 / 路由：`backend/sql/cms_rsky_cn.sql`、`backend/config/route-permissions.json`、`admin/src/config/routeMappings.json`、`docs/自动路由.md`
2. 改表结构：`backend/sql/cms_rsky_cn.sql`、`docs/数据库表结构.md`、`code-wiki/docs/06-数据库设计.md`
3. 改界面 / 组件：`docs/功能特性.md`、`code-wiki/docs/04-前端架构.md`、本文件 §6、`skills/architecture-mindmap.*`
4. 改安全策略：本文件 §2.6、`code-wiki/docs/08-安全机制.md`
5. 改开发管理器：`tool/dev-launcher/README.md`、`usage.md`、根 `README.md` 版本号
6. 改版本：`CHANGELOG.md` 顶部新增条目（按版本倒序）
7. 校验：`python tool/tests/check-docs.py`（链接 / 路径 / 模块计数 / 命令 / JSON 一致性），失败必须修到全绿

> 校验脚本覆盖：Markdown 链接可解析、文档引用的关键路径存在、模块数量与 `backend/modules/` 一致、`package.json` 脚本命令存在、skill JSON / mmd 基础结构有效。

---

## 8. 注意事项

1. **安全第一**：禁止在代码中泄露密码 / 密钥 / Token
2. **兼容性**：保持 API 向后兼容
3. **性能**：注意 N+1 查询，合理使用关联预加载
4. **错误处理**：合理处理异常，提供友好提示
5. **代码复用**：提取公共组件和函数，避免重复
6. **CORS**：`CORS_ORIGINS=*` 与 `CORS_ALLOW_CREDENTIALS=true` 不可同时使用
7. **路由缓存**：生产 24h，部署后必须清除
8. **命名规范**：前端组件 / 后端方法严格遵循命名约定，确保自动路由正确生成
9. **菜单缓存**：`sessionStorage:rskycms_menu_tree`，退出登录时清除
10. **图标按需**：不要全局注册 Element Plus 图标
11. **主题适配**：新增页面必须使用 CSS 变量而非硬编码颜色
12. **vue-i18n**：避免循环依赖，动态 import 替代静态 import
13. **Element Plus 中文**：通过 `<el-config-provider :locale="zhCn">` 注入（**不要**用 `app.provide`，不会自动注入到组件）

---

### 9.1 快速命令（含类型检查）

```bash
# 后端测试（需本地 MySQL 已导入 cms_rsky_cn.sql）
cd backend && ./vendor/bin/phpunit --testdox

# 后台 / 前台：类型检查 + 测试 + 生产构建
cd admin && npm run typecheck && npm run build:prod
cd frontend && npm run typecheck && npm run test:run && npm run build:prod

# 文档与 Skill 一致性校验（无需安装依赖）
python tool/tests/check-docs.py
```

## 9. 详细文档索引

> 本文件是项目规范的**总览与速查**。涉及具体实现的细节请参考 `code-wiki/` 与 `docs/` 下的完整文档。

| 主题 | 文档 |
|------|------|
| 项目总览与导航 | `code-wiki/README.md` |
| 系统架构设计 | `code-wiki/docs/02-系统架构设计.md` |
| 后端核心模块 | `code-wiki/docs/03-后端核心模块.md` |
| 前端架构 | `code-wiki/docs/04-前端架构.md` |
| 插件系统（含代码生成器+微信JSSDK） | `code-wiki/docs/05-插件系统.md` |
| 数据库设计 | `code-wiki/docs/06-数据库设计.md` |
| API 接口参考 | `code-wiki/docs/07-API接口参考.md` |
| 安全机制 | `code-wiki/docs/08-安全机制.md` |
| 部署与运行 | `code-wiki/docs/09-部署与运行.md` |
| 关键类与函数速查 | `code-wiki/docs/10-关键类与函数速查.md` |
| 工程约束与待办 | `code-wiki/docs/11-工程约束与待办.md` |
| 配置说明 / 数据库表 / 缓存 / 功能特性 | `docs/配置说明.md` / `docs/数据库表结构.md` / `docs/Redis缓存.md` / `docs/功能特性.md` |
| 项目结构 / 自动路由 / 打包部署 | `docs/项目结构.md` / `docs/自动路由.md` / `docs/打包部署.md` |
| 开发管理器 | `tool/dev-launcher/README.md` / `tool/dev-launcher/usage.md` |
| 文档校验工具 | `tool/tests/check-docs.py`（说明见 `tool/tests/README.md`） |
| 阶段审查报告（本地） | `docs/项目审查报告-2026-12-19.md` |
