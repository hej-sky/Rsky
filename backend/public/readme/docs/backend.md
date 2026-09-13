# RskyCMS Backend 使用文档

> 基于 ThinkPHP 8 + PHP 8.2+ 的后端 API 服务完整使用手册

## 一、环境要求

### 1.1 基础环境

| 环境 | 版本 | 说明 |
| :--- | :--- | :--- |
| **PHP** | **>= 8.2** | **硬性要求**，PHP 8.0 / 8.1 已停止支持 |
| MySQL | >= 5.7（推荐 8.0+） | 关系型数据库，字符集 `utf8mb4` |
| Composer | >= 2.0 | PHP 依赖管理工具 |
| 扩展 | PDO、MBString、OpenSSL、JSON、cURL、ZIP、fileinfo、tokenizer、xml | 必须启用的 PHP 扩展 |

### 1.2 推荐运行环境

- 操作系统：Ubuntu 22.04 LTS / CentOS Stream 9 / Debian 12 / Windows 11
- 内存：≥ 2 GB
- 磁盘：≥ 10 GB
- PHP OPcache：**必须开启**
- Web 服务器：Nginx 1.18+ 或 Apache 2.4+

## 二、技术栈

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 语言 | PHP | >= 8.2 |
| 框架 | ThinkPHP | ^8.0 |
| ORM | think-orm | ^3.0 / ^4.0 |
| 认证 | firebase/php-jwt | ^6.0 / ^7.0 |
| 跨域 | topthink/think-cors | ^1.0 |
| 多应用 | topthink/think-multi-app | ^1.1 |
| 数据库 | MySQL / MariaDB | 5.7+ / 10.2+（推荐 8.0+） |

## 三、安装部署

### 3.1 源码部署

```bash
# 1. 拉取代码
git clone https://gitee.com/your-repo/rsky-cms.git
cd rsky-cms/backend

# 2. 安装 Composer 依赖
composer install

# 国内镜像加速（可选）
composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/
composer install
```

### 3.2 环境配置

```bash
# 复制环境变量模板
cp .env.production .env
# 或开发环境
cp .env.development .env
```

`.env` 关键变量说明：

```env
# 应用配置
APP_DEBUG = true            # 调试模式，生产环境必须设为 false
APP_ENV = development       # development / production
DEFAULT_LANG = zh-cn

# 数据库
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = cms_rsky_cn
DB_USER = your_db_user
DB_PASS = your_strong_db_password
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =

# Redis（可选，推荐）
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0
REDIS_TIMEOUT = 0
REDIS_POOL = 5

# 缓存 / 会话
CACHE_DRIVER = redis         # file / redis
SESSION_DRIVER = redis
SESSION_EXPIRE = 7200

# JWT
JWT_SECRET = your_jwt_secret_key
JWT_EXPIRE = 7200

# 登录保护：5 次失败锁定 900 秒
LOGIN_MAX_ATTEMPTS = 5
LOGIN_LOCKOUT_TIME = 900

# 密码策略
PASSWORD_MIN_LENGTH = 6
PASSWORD_REQUIRE_SPECIAL = false
PASSWORD_REQUIRE_NUMBER = false
PASSWORD_REQUIRE_UPPERCASE = false

# CORS
CORS_ORIGINS = http://localhost:5173,http://localhost:5174
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With
CORS_ALLOW_CREDENTIALS = true
CORS_MAX_AGE = 86400

# 上传
UPLOAD_MAX_SIZE = 10485760
UPLOAD_ALLOW_TYPES = jpg,jpeg,png,gif,bmp,webp,svg

# 微信
WECHAT_APPID = your_appid
WECHAT_APPSECRET = your_appsecret
WECHAT_TOKEN = your_token
WECHAT_ENCODING_AES_KEY = your_aes_key
WECHAT_AUTH_SCOPE = snsapi_userinfo

# 路由前缀
ROUTE_PREFIX_FRONTEND = api/v1
ROUTE_PREFIX_ADMIN = api/admin/v1

# Mock（生产环境必须关闭）
MOCK_ENABLED = false
MOCK_WECHAT = false
```

### 3.3 启动开发服务

```bash
# 默认 8000 端口
php think run

# 指定端口
php think run -p 8000
```

启动后访问入口：

| 入口 | URL |
| :--- | :--- |
| 后台管理 | `http://localhost:8000/admin/` |
| 前台展示 | `http://localhost:8000/app/` |
| 后台 API | `http://localhost:8000/api/admin/v1/` |
| 前台 API | `http://localhost:8000/api/v1/` |

默认管理员账号：

| 字段 | 值 |
| :--- | :--- |
| 用户名 | `admin` |
| 密码 | `admin123` |

## 四、目录结构

```
backend/
├── app/                          # 应用核心
│   ├── BaseController.php         # 全局基础控制器
│   ├── Request.php                # 自定义 Request
│   ├── ExceptionHandle.php        # 全局异常处理
│   ├── common.php                 # 公共函数
│   ├── middleware.php             # 全局中间件注册
│   ├── console.php                # 控制台命令注册
│   ├── service.php                # 服务注册
│   ├── provider.php               # 服务提供者
│   ├── middleware/                # 全局中间件（5 个）
│   │   ├── Auth.php               #       JWT 认证
│   │   ├── PermissionCheck.php    #       RBAC 权限
│   │   ├── ModuleCheck.php        #       模块启用检查
│   │   ├── Cors.php               #       跨域处理
│   │   └── ContentAccessCheck.php #       内容访问权限
│   ├── controller/                # 框架级控制器
│   │   ├── admin/                 #   后台管理控制器（28 个）
│   │   │   ├── Auth.php           #       登录 / 登出 / 信息
│   │   │   ├── BaseController.php
│   │   │   ├── AdminController.php
│   │   │   ├── CaptchaController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── ConfigController.php
│   │   │   ├── ContentAccessController.php
│   │   │   ├── Dashboard.php
│   │   │   ├── MenuController.php
│   │   │   ├── ModuleController.php
│   │   │   ├── NavController.php
│   │   │   ├── RoleController.php
│   │   │   ├── SystemController.php
│   │   │   ├── Upload.php
│   │   │   ├── UserController.php
│   │   │   ├── UserGroupController.php
│   │   │   ├── OperationLogController.php   # 操作日志
│   │   │   ├── ShareUrlController.php       # 分享链接
│   │   │   └── (治理模块控制器 × 11)         # 见「质量治理模块」章节
│   │   └── index/                 #   前台基础控制器（7 个）
│   ├── admin/                     # 后台视图层（按需启用）
│   ├── index/                     # 前台视图层
│   ├── model/                     # 系统级 Model（20 个，含治理模块 6 个）
│   ├── service/                   # 系统级 Service（14 个）
│   │   ├── AuthService.php
│   │   ├── AutoRouteService.php   #   自动路由核心
│   │   ├── ContentAccessService.php
│   │   ├── JwtService.php
│   │   ├── ModuleLoader.php
│   │   ├── ModuleService.php
│   │   ├── OperationLogService.php
│   │   ├── PermissionService.php
│   │   └── (治理模块 Service × 6)  # 见「质量治理模块」章节
│   ├── repository/                # 数据访问层
│   ├── library/                   # Trait / 工具库
│   ├── dto/                       # 数据传输对象
│   ├── command/                   # 自定义命令
│   └── constants/                 # 常量（SystemConstants.php 等）
│
├── config/                        # 配置目录
│   ├── app.php
│   ├── database.php
│   ├── cors.php
│   ├── route.php
│   ├── route-prefix.php           # 路由前缀
│   ├── route-permissions.json     # 路由-权限映射
│   ├── cache.php / log.php / session.php
│   └── ...
│
├── modules/                       # 插件模块（11 个）
│   ├── content/      page/        # 内置
│   ├── advert/       tag/         friendlink/
│   ├── guestbook/    wechat/
│   ├── codegen/      customapi/
│   ├── miniapp/      order/       # 小程序 / 订单（NEW）
│
├── sql/                           # 数据库脚本
│   ├── init.sql                   # 主库初始化
│   └── migration_*.sql            # 治理模块等增量迁移（9 个）
│
├── public/                        # Web 入口
│   ├── index.php                  # 入口文件
│   ├── admin/                     # Admin 静态资源
│   ├── admin-cdn/                 # Admin CDN 版
│   ├── admin-layui/               # Admin Layui 版
│   ├── app/                       # 前台 SPA 构建版
│   ├── page/                      # 前台（Vue3 无构建）
│   ├── page-jquery/               # 前台（jQuery）
│   ├── h5/                        # 微信 H5
│   ├── static/                    # 公共静态资源
│   └── readme/                    # 项目文档站点
│
├── runtime/                       # 运行时（runtime 缓存、日志）
├── .env.production                # 生产环境模板
├── .env.development               # 开发环境模板
└── composer.json
```

## 五、11 个插件模块

Backend 内置 2 个 + 扩展 9 个，共 **11 个插件模块**，全部位于 `backend/modules/` 下。**每个模块自带 `module.json` 元数据 + `install.sql` / `uninstall.sql` 迁移脚本**。

### 5.1 内置模块（不可卸载）

| 模块 | 路径 | 控制器数 | 功能 |
| :--- | :--- | :---: | :--- |
| **content** 内容管理 | `modules/content/` | 5 | 文章 CRUD、分类、API 输出规则、访问控制 |
| **page** 单页管理 | `modules/page/` | 2 | 单页面 CRUD、访问控制 |

### 5.2 扩展模块（按需安装）

| 模块 | 路径 | 控制器数 | 功能 |
| :--- | :--- | :---: | :--- |
| **wechat** 微信公众号 | `modules/wechat/` | 10 | 菜单 / 自动回复 / 素材 / 群发 / 场景码 / 粉丝 |
| **miniapp** 微信小程序 | `modules/miniapp/` | 6 | 小程序配置 / 页面 / 分享 / 用户 / Webview（NEW） |
| **order** 订单系统 | `modules/order/` | 4 | 商品 / 订单 / 支付管理（NEW） |
| **advert** 广告 | `modules/advert/` | 2 | 广告位 + 广告内容 + 点击统计 |
| **tag** 标签 | `modules/tag/` | 1 | 全局标签 CRUD、批量替换 |
| **friendlink** 友情链接 | `modules/friendlink/` | 2 | 友情链接 + 友链分类 |
| **guestbook** 留言板 | `modules/guestbook/` | 1 | 留言提交 + 后台审核 |
| **codegen** 代码生成器 | `modules/codegen/` | 1 | 一键生成完整 CRUD 模块（含备份服务） |
| **customapi** 万能 API | `modules/customapi/` | 2 | SQL 规则自定义 API 输出 |

### 5.3 content 模块（5 个控制器）

```
modules/content/backend/controller/
├── AdminController.php            # 内容管理（list/add/edit/delete/batch…）
├── CategoryController.php         # 分类管理
├── IndexController.php            # 前台内容 API
├── ApiOutputController.php        # API 输出规则
└── ApiOutputRuleController.php    # 输出规则配置
```

### 5.4 page 模块（2 个控制器）

```
modules/page/backend/controller/
├── AdminController.php            # 后台单页 CRUD
└── IndexController.php            # 前台单页 API
```

### 5.5 wechat 模块（10 个控制器 + 1 中间件 + 1 命令）

```
modules/wechat/backend/
├── controller/
│   ├── WechatController.php            # 配置 / 设置 / 数据库检查
│   ├── WechatMenuController.php        # 自定义菜单
│   ├── WechatMenuDebugController.php   # 菜单调试
│   ├── WechatAutoReplyController.php   # 自动回复
│   ├── WechatUserController.php        # 粉丝
│   ├── WechatGroupController.php       # 分组
│   ├── WechatMaterialController.php    # 素材
│   ├── WechatMessageController.php     # 消息 / 回复
│   ├── WechatSceneController.php       # 场景二维码
│   └── MassSendController.php          # 高级群发
├── middleware/
│   └── WechatApiCheck.php              # 微信 API 前置环境检查
└── command/
    └── WechatMenuDebug.php             # CLI 菜单调试
```

### 5.6 advert 模块（2 个控制器）

```
modules/advert/backend/controller/
├── AdvertController.php            # 广告内容 CRUD + 点击统计
└── AdvertPositionController.php    # 广告位 CRUD
```

### 5.7 tag / friendlink / guestbook / codegen / customapi

- **tag**：`TagController.php` — 标签增删改查 + 替换
- **friendlink**：`FriendlinkController.php` + `FriendlinkCategoryController.php`
- **guestbook**：`GuestbookController.php` — 提交 + 审核 + 批量操作
- **codegen**：`CodegenController.php` + `CodegenService.php` + `BackupService.php` + `BackendGenerator.php` / `FrontendGenerator.php` / `SqlGenerator.php`
- **customapi**：`CustomApiController.php` + `CustomApiRuleController.php`

### 5.8 miniapp / order 模块（NEW）

- **miniapp**（6 控制器）：`MiniappConfigController.php`（小程序配置）、`MiniappPageController.php`（页面配置）、`MiniappShareController.php`（分享）、`MiniappUserController.php`（用户）、`MiniappWebviewController.php`（Webview）、`IndexController.php`
- **order**（4 控制器）：`ProductController.php`（商品）、`OrderController.php`（订单）、`PaymentController.php`（支付）、`IndexController.php`

## 五·补、质量治理模块（内置，43+ 接口）

质量治理是 Backend 内置的核心业务模块（非插件），围绕研发交付过程提供 6 大治理能力，涉及 **11 个后台控制器、6 个 Service、6 个 Model、9 张数据表**，迁移脚本位于 `backend/sql/migration_20260912_governance_*.sql`。

| 能力 | 控制器 | Service | 数据表 |
| :--- | :--- | :--- | :--- |
| 规范治理 | GovernanceStandardController | GovernanceAnalyzerService | governance_standards、governance_standard_gaps |
| 缺陷管理 | GovernanceDefectController / DefectVerifyController | DefectVerifyService | governance_defects、governance_defect_verify_records |
| 漏洞检查 | GovernanceVulnerabilityController / SecurityScanController | SecurityScanService | governance_vulnerabilities、governance_secret_detections |
| 质量门禁 | QualityGateController | QualityGateService | governance_quality_gate_items |
| 交付报告 | DeliveryReportController | GovernanceAnalyzerService | governance_reports |
| 工具同步 | SkillSyncController / DocumentValidatorController / GovernanceAnalyzerController / ShareUrlController | SkillSyncService / DocumentValidatorService | — |

## 六、路由系统

Backend 采用 **手动路由 + 自动路由** 的混合模式。

### 6.1 手动路由

```php
// backend/route/app.php
// 用于微信回调、特殊业务接口等
Route::get('wechat/handle', 'wechat/WechatServer/index');
```

### 6.2 自动路由（AutoRouteService）

```php
// app/service/AutoRouteService.php
class AutoRouteService
{
    public static function registerCachedRoutes(string $scope, ?string $modulePath = null): void
    {
        // 1. 使用 glob 扫描 modules/*/backend/controller/ 下的控制器
        // 2. 使用 ReflectionClass 反射获取方法
        // 3. 根据方法名自动推断 HTTP 方法 + 路由路径
        // 4. 默认走 ModuleCheck 中间件
    }
}
```

#### 方法命名规范

| 方法名 | HTTP | 路由路径 | 说明 |
| :--- | :--- | :--- | :--- |
| `list()` | GET | `/{module}/{ctrl}/list` | 分页列表 |
| `all()` | GET | `/{module}/{ctrl}/all` | 全量数据 |
| `detail($id)` | GET | `/{module}/{ctrl}/detail/:id` | 详情 |
| `tree()` | GET | `/{module}/{ctrl}/tree` | 树形数据 |
| `add()` / `save()` | POST | `/{module}/{ctrl}/add` | 新增 |
| `edit($id)` / `update($id)` | POST | `/{module}/{ctrl}/edit/:id` | 编辑 |
| `delete($id)` / `remove($id)` | POST | `/{module}/{ctrl}/delete/:id` | 删除 |
| `getConfig()` | GET | `/{module}/{ctrl}/config` | 读模块配置 |
| `saveConfig()` | POST | `/{module}/{ctrl}/config` | 写模块配置 |
| `batchDelete()` | POST | `/{module}/{ctrl}/batch-delete` | 批量删除 |
| `batchCheck()` | POST | `/{module}/{ctrl}/batch-check` | 批量审核 |

#### 关键词 → HTTP 方法自动推断

```php
const HTTP_METHOD_RULES = [
    'GET'    => ['list', 'all', 'detail', 'get', 'show', 'info', 'view', 'tree', 'count', 'export'],
    'POST'   => ['add', 'save', 'create', 'check', 'approve', 'reject', 'submit', 'import', 'sync'],
    'PUT'    => ['edit', 'update', 'modify'],
    'DELETE' => ['delete', 'remove', 'destroy', 'batchdelete'],
];
```

#### 路由缓存

- 缓存键：`auto_routes_cache_{scope}`
- TTL：86400 秒（24 小时）
- 调试模式下不读取缓存
- 缓存文件位置：`runtime/route_cache_*.php`

### 6.3 路由前缀（环境变量）

| 变量 | 默认值 | 用途 |
| :--- | :--- | :--- |
| `ROUTE_PREFIX_FRONTEND` | `api/v1` | 前台 API |
| `ROUTE_PREFIX_ADMIN` | `api/admin/v1` | 后台 API |
| `ROUTE_PREFIX_H5` | （按需配置） | 微信 H5 API（默认与前台共用 `api/v1`） |

实际配置在 `config/route-prefix.php`：

```php
return [
    'frontend' => [
        'prefix'  => env('ROUTE_PREFIX_FRONTEND', 'api/v1'),
        'enabled' => true,
    ],
    'admin' => [
        'prefix'  => env('ROUTE_PREFIX_ADMIN', 'api/admin/v1'),
        'enabled' => true,
    ],
];
```

## 七、中间件（共 8 个）

| 中间件 | 类 | 作用 | 应用范围 |
| :--- | :--- | :--- | :--- |
| **RateLimit** | `app\middleware\RateLimit` | 接口限流（滑动窗口计数） | 全局 API（Redis 计数） |
| **Auth** | `app\middleware\Auth` | JWT 验证 + 管理员状态检查 + Token 黑名单 | 后台需登录接口（`api/admin/v1/*`） |
| **Csrf** | `app\middleware\Csrf` | CSRF Token 校验（写操作防护） | 后台写操作接口 |
| **PermissionCheck** | `app\middleware\PermissionCheck` | RBAC 权限校验（admin+role 查询 60 秒缓存） | 后台受控接口 |
| **OperationLog** | `app\middleware\OperationLog` | 操作日志审计（写库记录） | 后台写操作接口 |
| **ModuleCheck** | `app\middleware\ModuleCheck` | 模块安装 / 启用检查 | 模块化业务接口（guestbook 等） |
| **Cors** | `app\middleware\Cors` | 跨域处理（白名单读取 `.env`） | **全局**（`app/middleware.php` 注册） |
| **ContentAccessCheck** | `app\middleware\ContentAccessCheck` | 内容访问权限校验 | content / page 受限内容接口 |
| **WechatApiCheck** | `modules\wechat\backend\middleware\WechatApiCheck` | 微信 API 前置环境检查 | 微信菜单 / 素材 / 群发等接口 |

后台 API 中间件链：`RateLimit → Auth → Csrf → PermissionCheck → OperationLog`。

### 7.1 Auth 中间件示例

```php
namespace app\middleware;

class Auth
{
    public function handle(Request $request, \Closure $next)
    {
        $token = $request->header('Authorization');
        if (!$token) return json(['code' => 401, 'message' => '未登录'], 401);

        $token = str_replace('Bearer ', '', $token);
        try {
            $decoded = $this->authService->verifyToken($token);
            $request->admin_id = $decoded->admin_id;
        } catch (\Firebase\JWT\ExpiredException $e) {
            return json(['code' => 401, 'message' => '登录已过期'], 401);
        }
        return $next($request);
    }
}
```

## 八、JWT 认证

### 8.1 依赖

```json
"firebase/php-jwt": "^6.0"
```

### 8.2 配置

```env
JWT_SECRET = your_jwt_secret_key   # 用 openssl rand -base64 48 生成
JWT_EXPIRE = 7200                   # Token 有效期（秒）
```

### 8.3 登录流程

1. 客户端 `POST /api/admin/v1/auth/login` 提交账号 + 密码 + 验证码
2. 后端校验失败次数，超限返回 `423 Locked`
3. 校验通过后使用 `firebase/php-jwt` 签发 Token，写入黑名单缓存
4. 后续请求在 Header 中携带 `Authorization: Bearer <token>`
5. `Auth` 中间件实时校验 Token 合法性、有效期、黑名单状态

### 8.4 登录失败保护

```env
LOGIN_MAX_ATTEMPTS = 5
LOGIN_LOCKOUT_TIME = 900   # 锁定 900 秒（15 分钟）
```

### 8.5 登录响应示例

```json
{
  "code": 0,
  "msg": "success",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOi...",
    "expires_in": 7200,
    "admin": { "id": 1, "username": "admin", "role": "super" }
  }
}
```

## 九、CORS 跨域

`.env` 关键配置：

```env
CORS_ORIGINS = http://localhost:5173,http://localhost:5174,http://cms.rsky.com
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With
CORS_ALLOW_CREDENTIALS = true
CORS_MAX_AGE = 86400
```

- `Cors` 中间件位于 `app/middleware/Cors.php`
- 在 `app/middleware.php` 中**全局注册**（最先执行）
- `Access-Control-Allow-Origin` 会回显请求源，避免 `*` 与 `Credentials` 冲突
- 处理 `OPTIONS` 预检请求直接返回 204

## 十、数据库

### 10.1 连接配置

```env
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = cms_rsky_cn
DB_USER = your_db_user
DB_PASS = your_strong_db_password
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =
```

### 10.2 模块迁移机制

每个模块自带三件套：

| 文件 | 作用 |
| :--- | :--- |
| `module.json` | 模块元数据（name / version / tables / config / menus） |
| `install.sql` | 模块安装时执行（DDL + 初始 DML 同文件） |
| `uninstall.sql` | 卸载时清理（`DROP TABLE` + 关联清理） |

### 10.3 模块安装 / 卸载命令

```bash
# 安装
php think module:install content
php think module:install page
php think module:install advert
php think module:install tag
php think module:install friendlink
php think module:install guestbook
php think module:install wechat
php think module:install codegen
php think module:install customapi

# 卸载（系统模块不可卸载）
php think module:uninstall advert

# 同步（扫描 modules/ 目录并更新模块表）
php think module:sync

# 查看模块
php think module:list
```

### 10.4 install.sql 示例

```sql
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `advert_position`;
CREATE TABLE `advert_position` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '广告位名称',
  `code` varchar(50) NOT NULL COMMENT '调用代码',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
```

## 十一、缓存与清理

### 11.1 缓存类型

| 驱动 | 配置 | 适用 |
| :--- | :--- | :--- |
| file | `CACHE_DRIVER = file` | 单机 / 开发 |
| redis | `CACHE_DRIVER = redis` | 生产 / 集群 |

### 11.2 清理命令

```bash
# 清理所有运行时缓存
php think clear

# 单独清理路由缓存
php think route:clear

# 清理字段缓存
php think optimize:schema
```

## 十二、调试与日志

### 12.1 调试模式

```env
APP_DEBUG = true   # 开发环境
APP_DEBUG = false  # 生产环境（必须）
```

### 12.2 日志

```env
LOG_CHANNEL = file
LOG_LEVEL = warning
LOG_MAX_FILES = 30
```

- 日志文件位于 `runtime/log/`
- `LOG_LEVEL` 可选：`debug` / `info` / `notice` / `warning` / `error`
- 生产环境推荐 `warning` 或 `error`

### 12.3 路由日志

```env
ROUTE_LOG_ENABLED = false  # 是否记录路由请求日志
```

## 十三、API 设计规范

### 13.1 统一响应格式

```json
{
  "code": 0,
  "msg": "success",
  "data": {}
}
```

| 字段 | 类型 | 说明 |
| :--- | :--- | :--- |
| `code` | int | 业务状态码（`0` = 成功） |
| `msg` | string | 提示信息 |
| `data` | object / array / null | 业务数据 |

### 13.2 状态码

| 状态码 | 含义 |
| :--- | :--- |
| `0` | 成功 |
| `1` | 业务错误（msg 中带具体原因） |
| `401` | 未登录（Token 无效或过期） |
| `403` | 无权限 |
| `404` | 资源不存在 |
| `423` | 账号被锁定（登录失败过多） |
| `500` | 服务器内部错误 |

### 13.3 分页响应

```json
{
  "code": 0,
  "msg": "success",
  "data": {
    "list": [],
    "total": 100,
    "page": 1,
    "size": 10
  }
}
```

## 十四、安全清单

1. **生产环境必须关闭 `APP_DEBUG`**
2. **数据库使用专用用户**，禁止 root
3. **JWT 密钥使用强随机字符串**（`openssl rand -base64 48`），定期更换
4. **登录失败保护**：5 次失败锁定 900 秒
5. **密码策略**：`PASSWORD_MIN_LENGTH` 起步 6 位，生产建议 8 位 + 大写 + 数字 + 特殊字符
6. **CORS 白名单**：精确配置 `CORS_ORIGINS`，避免 `*` 与 `Credentials` 同时使用
7. **RBAC 权限校验**：路由 - 权限映射存储在 `config/route-permissions.json`
8. **SQL 注入防护**：使用 ThinkORM 参数绑定，禁止拼接 SQL
9. **XSS 过滤**：前端展示时对内容做 HTML 转义
10. **文件上传限制**：`UPLOAD_MAX_SIZE` + `UPLOAD_ALLOW_TYPES` 双重控制
11. **HTTPS**：生产环境强制 HTTPS，保护 Token 传输
12. **CSRF 防护**：写操作接口强制 CSRF Token 校验（`Csrf` 中间件）
13. **接口限流**：`RateLimit` 中间件滑动窗口限流，防止暴力破解与滥用
14. **操作审计**：`OperationLog` 中间件记录后台写操作，`AdminOperationLog` 表可追溯

## 十五、性能优化

| 维度 | 措施 | 命令 / 配置 |
| :--- | :--- | :--- |
| PHP OPcache | 开启字节码缓存 | `opcache.enable=1` |
| 路由缓存 | 编译为单一 PHP 文件 | `php think route:cache` |
| Composer 优化 | 权威类映射 | `composer install -o` |
| 字段缓存 | 缓存数据库表结构 | `php think optimize:schema` |
| Redis 缓存 | 缓存热点配置 / 字典 | `CACHE_DRIVER = redis` |
| 权限查询缓存 | PermissionCheck admin+role 查询 60 秒缓存（变更自动失效） | 内置 |
| 前端路由守卫 | 本地 JWT 解码校验，导航零网络阻塞 | admin/src/router/index.ts |
| 菜单预加载 | hover 菜单预取路由 chunk，gzip 预压缩 | Layout.vue / vite.config.ts |
| API 并行化 | 页面初始化请求 Promise.all 并行 | 各列表页 |
| 模块按需 | 禁用未使用模块 | `DISABLED_MODULES` |
| MySQL 索引 | 业务关键字段加索引 | `EXPLAIN` 分析慢查询 |
| OPcache 推荐配置 | `memory_consumption=128`、`max_accelerated_files=20000` | `php.ini` |

## 十六、Nginx 部署

```nginx
server {
    listen 80;
    server_name api.example.com;
    root /path/to/rsky-cms/backend/public;
    index index.php;

    access_log /var/log/nginx/rsky-cms-access.log;
    error_log  /var/log/nginx/rsky-cms-error.log;

    # ThinkPHP URL 重写
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP 处理
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;

        fastcgi_connect_timeout 300;
        fastcgi_send_timeout    300;
        fastcgi_read_timeout    300;
    }

    # 静态资源缓存
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }

    # 禁止访问敏感目录
    location ~ ^/(app|config|extend|runtime|vendor)/ {
        deny all;
    }

    location ~ /\. { deny all; }
}
```

## 十七、命令行工具

```bash
# 启动开发服务
php think run
php think run -p 8000

# 缓存
php think clear
php think route:cache
php think route:clear
php think optimize:schema

# 路由
php think route:list

# 模块
php think module:install  <code>
php think module:uninstall <code>
php think module:sync
php think module:list

# 创建控制器 / 模型
php think make:controller XxxController
php think make:model Xxx
```

## 十八、常见问题

### 18.1 数据库连接失败

```bash
# 1. 确认 MySQL 服务
systemctl status mysql    # Linux
net start MySQL80         # Windows

# 2. 检查 .env 配置
DB_HOST = 127.0.0.1
DB_NAME = cms_rsky_cn

# 3. 测试连接
mysql -h 127.0.0.1 -u root -p -P 3306
```

### 18.2 权限错误（runtime / uploads）

```bash
chmod -R 775 runtime/ public/uploads/
chown -R www-data:www-data runtime/ public/uploads/
```

### 18.3 模块加载失败

```bash
# 1. 确认模块已安装
php think module:list

# 2. 安装 / 重新同步
php think module:install <code>
php think module:sync

# 3. 清缓存
php think clear
composer dump-autoload
```

### 18.4 CORS 错误

确认 `.env` 中 `CORS_ORIGINS` 包含前端地址，且未与 `CORS_ALLOW_CREDENTIALS = true` 同时使用 `*`。

### 18.5 Token 过期 / 黑名单

```bash
# 清理缓存中的 Token 黑名单
php think clear
# 或通过后台系统管理 → 清除缓存
```

## 十九、插件开发规范

### 19.1 模块目录结构

```
modules/{module_code}/
├── backend/
│   ├── controller/          # 控制器
│   ├── model/               # 模型
│   ├── service/             # 服务层（可选）
│   ├── middleware/          # 中间件（可选）
│   ├── command/             # CLI 命令（可选）
│   └── sql/
│       ├── install.sql
│       └── uninstall.sql
├── module.json
└── README.md
```

### 19.2 module.json

```json
{
  "code": "tag",
  "name": "标签管理",
  "description": "全局自定义标签管理模块",
  "version": "1.0.0",
  "author": "RskyCMS",
  "icon": "Goods",
  "is_system": false,
  "sort": 14,
  "dependencies": [],
  "menus": [
    { "name": "标签管理", "path": "/module/tag/list", "component": "TagList" }
  ],
  "config": {}
}
```

### 19.3 控制器示例

```php
<?php
declare(strict_types=1);

namespace app\modules\tag\backend\controller;

use app\BaseController;
use app\modules\tag\model\Tag;
use think\Response;

class TagController extends BaseController
{
    public function list(): Response
    {
        $page = (int) $this->request->param('page', 1);
        $size = (int) $this->request->param('size', 10);
        $list = Tag::where('status', 1)
            ->order('sort', 'desc')
            ->paginate(['list_rows' => $size, 'page' => $page]);
        return $this->success([
            'list'  => $list->items(),
            'total' => $list->total(),
            'page'  => $page,
            'size'  => $size,
        ]);
    }
}
```

### 19.4 编码规范

- 遵循 **PSR-2 / PSR-12**
- 严格类型声明 `declare(strict_types=1);`
- 类名 **PascalCase**，方法名 **camelCase**，表名 **snake_case**
- 公共方法必须加 PHPDoc
- 控制器继承 `app\BaseController`，使用 `$this->success()` / `$this->error()` 返回

---

**RskyCMS Backend** — 现代化、插件化、高性能的内容管理与质量治理系统后端
