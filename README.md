# RskyCMS 内容管理系统

## 项目介绍

RskyCMS 是一个功能完善的内容管理系统，采用前后端分离架构，支持插件化扩展。

### 技术栈

- 后端：PHP 8.2+ + ThinkPHP 8.x + MySQL 5.7+
- 后台管理：Vite + Vue 3 + Element Plus（默认）
- 前端展示：Vite + Vue 3 + Element Plus

### 跨平台支持

- ✅ Windows 10/11
- ✅ Linux (Ubuntu/Debian/CentOS)
- ✅ macOS

## 文档索引

| 文档 | 内容 |
|---|---|
| [README.md](./README.md) | 项目介绍、功能列表、快速开始、目录结构、更新日志 |
| [DEPLOY.md](./DEPLOY.md) | 三个子项目的独立部署、Nginx/PHP-FPM 配置、Docker 参考模板、部署检查清单 |
| [code-wiki/](./code-wiki/README.md) | 代码级说明：架构、后端核心模块、前端架构、插件系统、数据库、API、安全、部署、类与函数速查 |
| [skills/](./skills/README.md) | 项目开发 Skill / 架构图 / 专项实施文档（随仓库同步） |
| [code-wiki/11-工程约束与待办](./code-wiki/docs/11-工程约束与待办.md) | 依赖升级约束、安全整改、工程质量建议（阶段性报告已本地留存） |
| [tool/README.md](./tool/README.md) | 开发/测试/部署/维护工具说明 |
| [tool/dev-launcher/README.md](./tool/dev-launcher/README.md) | 交互式开发管理器：单项/多项启动、端口自定义、停止服务、一键升级 |
| [skills/documents/](./skills/documents/) | 权限细化、操作日志、验证清单等专项实施文档（自 .trae 同步） |

## 项目结构

```
RskyCMS/
├── backend/           # 后端项目 (ThinkPHP 8.x)
│   ├── app/           # 应用目录
│   │   ├── controller/  # API控制器
│   │   ├── admin/       # 后台应用控制器
│   │   │   └── controller/
│   │   │       ├── Index.php      # 后台入口（跳转）
│   │   │       └── ViewExample.php# 视图示例控制器
│   │   ├── index/       # 前台应用控制器
│   │   │   └── controller/
│   │   │       ├── Index.php      # 前台入口（跳转）
│   │   │       └── ViewExample.php# 视图示例控制器
│   │   ├── model/       # 核心模型
│   │   ├── service/     # 核心服务
│   │   └── middleware/   # 核心中间件
│   ├── modules/        # 插件模块目录
│   │   ├── advert/      # 广告管理插件
│   │   ├── codegen/     # 代码生成器插件
│   │   ├── content/     # 内容管理插件（单页+内容）
│   │   ├── customapi/   # 万能API接口插件
│   │   ├── friendlink/   # 友情链接插件
│   │   ├── guestbook/    # 留言管理插件
│   │   ├── miniapp/     # 微信小程序插件
│   │   ├── order/       # 订单系统插件
│   │   ├── page/        # 单页插件
│   │   ├── tag/          # 标签管理插件
│   │   └── wechat/      # 微信管理插件
│   ├── config/        # 配置文件
│   ├── route/         # 路由定义
│   ├── view/          # 视图模板
│   │   ├── admin/       # 后台视图
│   │   │   └── view_example/# 后台视图示例
│   │   └── index/       # 前台视图
│   │       └── view_example/# 前台视图示例
│   └── public/        # 入口目录（包含前后端分离静态资源）
│       ├── admin/       # 后台管理（Vite + Vue 3 打包版）
│       ├── admin-cdn/   # 后台管理（Vue 3 + CDN 引入）
│       ├── admin-layui/ # 后台管理（Layui + CDN 引入）
│       ├── app/         # 前端展示（Vite + Vue 3 打包版）
│       ├── page/        # 前端展示（Vue 3 + CDN 引入）
│       ├── page-jquery/# 前端展示（jQuery + CDN 引入）
│       └── wechat/      # 微信端页面
├── admin/             # 后台管理系统源文件 (Vue 3 + Element Plus)
├── frontend/          # 前端展示系统源文件 (Vue 3 + Element Plus)
│   └── src/
│       └── views/
│           └── modules/   # 插件前端组件目录
│               ├── advert/     # 广告插件
│               ├── codegen/    # 代码生成器插件
│               ├── content/    # 内容插件
│               ├── customapi/  # 万能API插件
│               ├── friendlink/ # 友情连接插件
│               ├── guestbook/ # 留言板插件
│               ├── page/      # 单页插件
│               ├── tag/       # 标签插件
│               └── wechat/    # 微信插件
├── .trae/            # IDE 配置和文档
│   ├── documents/    # 专项实施文档（权限、日志、验证清单）
│   └── skills/       # 自定义技能
├── docs/              # 阶段性审查/优化报告（本地保留，不入库）
│   ├── optimization-plan.md       # 历次优化方案
│   └── project-audit-2026-12.md   # 2026-12 全量审查报告
├── code-wiki/         # 代码级文档（架构 / 模块 / API / 安全 / 部署）
├── tool/              # 开发、测试、部署、维护工具集
│   ├── start-dev/         # 一键启动开发环境（start-dev.py / .bat / .sh）
│   ├── build-deploy/      # 一键打包部署（build-and-deploy.ps1）
│   ├── api-tests/         # Postman 接口集合
│   ├── phpunit-tests/     # 插件集成测试
│   ├── phpunit-unit-tests/# 纯单元测试
│   ├── wechat-tests/      # 微信插件测试脚本
│   ├── mock-wechat/       # 本地模拟微信授权
│   ├── rename_cms/        # 项目改名工具
│   ├── sql-converter/     # MySQL 5.7 → 5.5 兼容转换
│   └── tests/             # 全量检查脚本
├── miniprogram/       # 微信小程序端
├── DEPLOY.md          # 部署文档
└── README.md
```

### 关键路径速查

| 内容 | 路径 |
| --- | --- |
| 数据库完整初始化脚本 | `backend/sql/cms_rsky_cn.sql` |
| 数据库结构脚本（不含数据） | `backend/sql/init.sql` |
| 环境变量模板 | `backend/.example.env` |
| 后端入口 | `backend/public/index.php` |
| 路由定义 | `backend/route/app.php` |
| 插件目录 | `backend/modules/{module}/backend/{controller,model,service}` |
| 前台插件组件 | `frontend/src/views/modules/{module}/` |
| 后台插件页面 | `admin/src/views/modules/{module}/` |
| 规范治理页面 | `admin/src/views/modules/governance/` |
| 规范治理接口 | `backend/app/controller/admin/Governance*.php` |

## 自动路由系统

项目采用**混合路由模式**：手动路由 + 自动路由。

### 核心特性

- **前端自动路由**：基于 Vite `import.meta.glob` 扫描 `.vue` 文件，按照文件命名约定自动生成路由
- **后端自动路由**：基于 PHP ReflectionClass 反射机制扫描控制器类和方法，按照方法命名约定自动生成路由
- **共享组件路由**：支持放在根目录的共享组件，可在路由配置中手动注册

### 新增模块页面步骤

**前端**：
1. 在 `admin/src/views/modules/` 目录下创建模块文件夹（如 `views/modules/exam/`）
2. 在模块文件夹中新建 `.vue` 页面组件（如 `ExamList.vue`, `ExamAdd.vue`）
3. 遵循命名规范：`{模块名Pascal}{功能}.vue`
4. 路由自动生成并注册

**后端**：
1. 在 `backend/modules/{模块名}/backend/controller/` 目录下创建控制器文件
2. 控制器中遵循命名规范（`list()`, `detail()`, `add()`, `edit()`, `delete()` 等）
3. 添加 `getConfig()` 和 `saveConfig()` 方法用于模块配置
4. 路由自动注册（24小时缓存）

### 详细文档

- [code-wiki/docs/05-插件系统.md](code-wiki/docs/05-插件系统.md) - 插件系统、自动路由、代码生成器完整文档

---

## 功能特性

### 基本功能

1. **管理员管理** - 新增、修改、删除、状态管理、个人信息修改
2. **角色管理** - 新增、修改、删除、权限设置
3. **菜单管理** - 排序、分类、无限子类、名称、链接（内链/外链）、状态
4. **前台栏目管理** - 排序、分类、无限子类、名称、副标题、链接（内链/外链）、状态
5. **用户管理** - 注册、登录、微信OpenID关联、微信粉丝关联、个人信息管理
6. **系统配置** - CMS基本配置、微信配置（快捷登录/网页授权独立开关）

### 内容管理

1. **单页面管理** - 新增、修改、删除、SEO设置
2. **分类管理** - 新增、修改、删除、列表直接修改排序、无限子类
3. **内容管理** - 新增、修改、删除、批量操作（删除/移动分类/属性标记）、缩略图、SEO

### 模块管理

1. **模块安装/卸载** - 支持插件化安装和卸载
2. **模块启用/禁用** - 灵活控制模块状态

### 代码生成器

- 可视化配置自动生成 CRUD 代码和页面
- 支持 11 种字段表单类型
- 零侵入设计，路由自动注册
- 完整卸载还原
- 详细文档：[code-wiki/docs/05-插件系统.md](code-wiki/docs/05-插件系统.md)

### 安全特性

1. **JWT 认证** - 基于 JSON Web Token 的无状态认证机制
2. **登录保护** - 登录失败次数限制、账号锁定机制
3. **CORS 跨域** - 可配置的跨域资源共享策略
4. **批量赋值防护** - 控制器使用 `Request::only()` 白名单过滤输入字段
5. **SQL 注入防护** - ORM 参数绑定 + LIKE 通配符转义
6. **XSS 防护** - 输出转义 + 前端输入过滤
7. **CSRF 防护** - Token 验证机制
8. **密码安全** - `password_hash` 哈希存储、最小长度策略
9. **路由鉴权** - 敏感接口统一通过 Auth 中间件保护
10. **错误信息脱敏** - 生产环境不暴露内部错误详情
11. **上传安全** - 文件类型白名单、大小限制、需登录鉴权
12. **敏感配置隔离** - 前台配置接口自动剥离 `password` 类型与密钥类配置项

### 插件模块

| 插件         | 功能说明                               |
| ---------- | ---------------------------------- |
| codegen    | 代码生成器（可视化配置自动生成CRUD代码和页面，零侵入安装卸载） |
| wechat     | 微信公众号管理（消息处理、自动回复Tab分类管理、粉丝管理、群发消息、素材管理、快捷登录/网页授权独立控制） |
| advert     | 广告管理（广告位管理、广告投放）                   |
| tag        | 标签管理（内容标签关联、标签云展示）                 |
| friendlink | 友情链接管理（分类管理、链接管理）                  |
| guestbook  | 留言管理（前台留言提交、后台审核回复）                |
| content    | 内容管理（分类管理、内容管理）                    |
| page       | 单页管理（单页面创建、内容管理）                   |
| order      | 订单系统（商品管理、订单管理、微信支付一体化）           |
| miniapp    | 微信小程序（页面配置、用户管理、分享功能、支持uni-app + Vue3） |

### 规范治理（后台）

| 能力 | 说明 |
| --- | --- |
| 规范条款 | 条款编号、适用范围、正/反示例、状态管理 |
| 规范分析 | 扫描代码/路由/插件结构，对比成文规范生成差距清单 |
| 缺陷清单 | 缺陷登记、状态流转、修复验证记录、回退 |
| 漏洞与密钥扫描 | 敏感信息、SQL 注入、XSS、CSRF 检测 |
| 质量门禁 | 聚合规范符合性、静态检查、高危漏洞、文档一致性、回归验证 |
| 交付报告 | 门禁历史、基线对比、趋势统计 |

> 治理页面位于后台项目 `admin/src/views/modules/governance/`，路由由后台自动路由生成（`/module/governance/*`）；首次使用需在「菜单管理」中挂载菜单入口。

### 前端展示功能

1. **动态栏目导航** - 根据后台栏目配置动态渲染导航菜单，支持多级栏目
2. **内容列表** - 分类筛选、分页展示、缩略图显示
3. **内容详情** - 完整内容展示、相关内容推荐、SEO优化
4. **单页面展示** - 页面内容渲染、SEO优化
5. **留言板** - 留言提交、留言列表展示、管理员回复
6. **用户系统** - 注册、登录、用户中心、微信快捷登录、网页授权
7. **标签云** - 标签展示、内容关联、分类筛选
8. **广告展示** - 广告位展示、图片广告、文字广告、自定义广告
9. **合作伙伴** - 友情连接展示、分类管理
10. **万能API接口** - 自定义SQL查询、动态参数、安全拦截、数据返回

### UI主题支持

| 主题               | 技术栈                  | 开发端口 | 说明        |
| ---------------- | -------------------- | ---- | --------- |
| 后台管理（Element Plus） | Vue 3 + Element Plus | 5173 | 功能完善，推荐使用 |
| 前台展示（Element Plus） | Vue 3 + Element Plus | 5174 | 前台展示站点 |

### 前后端分离静态资源模块

项目在 `backend/public` 目录下提供多种前后端分离的静态资源方案：

**管理后台模块：**
| 模块名称 | 技术栈 | 访问路径 | 说明 |
| ------- | ------ | ------- | ---- |
| admin | Vite + Vue 3 + Element Plus 打包版 | /admin/ | 完整功能的后台管理，推荐使用 |
| admin-cdn | Vue 3 + Element Plus CDN 引入 | /admin-cdn/ | 无需构建，直接使用 CDN 资源的轻量级后台 |
| admin-layui | Layui CDN 引入 | /admin-layui/ | 基于 Layui 的传统风格后台 |

**前端展示模块：**
| 模块名称 | 技术栈 | 访问路径 | 说明 |
| ------- | ------ | ------- | ---- |
| app | Vite + Vue 3 + Element Plus 打包版 | /app/ | 完整功能的前台展示，推荐使用 |
| page | Vue 3 + Element Plus CDN 引入 | /page/ | 无需构建，直接使用 CDN 资源的轻量级前台 |
| page-jquery | jQuery + Bootstrap CDN 引入 | /page-jquery/ | 基于 jQuery 的传统风格前台 |
| wechat | 自定义微信端 | /wechat/ | 微信公众号专属页面（反馈、调研、等级测试等） |

## 快速开始

### 环境要求

| 组件 | 最低版本 | 推荐版本 |
|------|---------|---------|
| PHP | 8.0+ | 8.2+ |
| MySQL | 5.7+ | 8.0+ |
| Node.js | 16+ | 18+ |
| NPM | 8+ | 9+ |
| Composer | 2.0+ | 最新 |

### 1. 数据库配置

```bash
# 新建数据库后导入完整初始化脚本（含基础数据、菜单、权限）
mysql -u root -p cms_rsky_cn < backend/sql/cms_rsky_cn.sql

# 如需不同库名，先改 SQL 文件头部或使用命令行指定库
```

1. 创建数据库，导入 `backend/sql/cms_rsky_cn.sql`（仅需表结构时用 `backend/sql/init.sql`）
2. 复制 `backend/.example.env` 为 `backend/.env`
3. 修改 `backend/.env` 文件配置数据库连接、JWT 密钥等参数

> `.env` 为本地配置（已在 `.gitignore` 中），`.env.development` / `.env.production` 用于分层覆盖；模板见 `backend/.example.env`。

### 2. 安装依赖

**后端依赖：**
```bash
cd backend
composer install
```

**前端依赖：**
```bash
cd admin && npm install
cd ../frontend && npm install
```

### 3. 快速启动（推荐）

**方式〇：交互式开发管理器（最推荐，Windows）**

双击项目根目录的 `start-all.bat`，打开交互式菜单，可单独/组合启动后端、后台、前台，自定义端口，按端口停止服务，一键升级依赖。默认端口 8000 / 5173 / 5174。配置见 `tool/dev-launcher/dev-config.json`，详见 [开发管理器文档](./tool/dev-launcher/README.md)。

**其它启动脚本**：`tool/start-dev/` 下也保留了固定三服务启动脚本（Python / Bat / Shell），可自动同时拉起后端（8000）、后台（5173）、前台（5174）：

#### 方式一：跨平台 Python 脚本（推荐）

```bash
cd tool/start-dev
# Windows / Linux / macOS 通用
python start-dev.py
```

#### 方式二：Windows 批处理脚本

```bat
cd tool\start-dev
start-dev.bat
```

#### 方式三：Linux/macOS Shell 脚本

```bash
cd tool/start-dev
bash start-dev.sh
```

#### 方式四：手动启动（调试用）

**后端启动：**
```bash
cd backend
php think run -p 8000
```

**后台管理启动：**
```bash
cd admin
npm run dev
```

**前端展示启动：**
```bash
cd frontend
npm run dev
```

### 4. 访问地址

| 服务 | 地址 | 端口 |
|------|------|------|
| 后端 API | http://localhost:8000 | 8000 |
| 后台管理（Vite打包版） | http://localhost:8000/admin/ | 8000 |
| 后台管理（Vue CDN版） | http://localhost:8000/admin-cdn/ | 8000 |
| 后台管理（Layui版） | http://localhost:8000/admin-layui/ | 8000 |
| 前端展示（Vite打包版） | http://localhost:8000/app/ | 8000 |
| 前端展示（Vue CDN版） | http://localhost:8000/page/ | 8000 |
| 前端展示（jQuery版） | http://localhost:8000/page-jquery/ | 8000 |
| 微信端页面 | http://localhost:8000/wechat/ | 8000 |
| 前台原生视图 | http://localhost:8000/web/ | 8000 |
| 后台原生视图 | http://localhost:8000/manage/ | 8000 |
| 前台API | http://localhost:8000/api/v1/ | 8000 |
| 后台API | http://localhost:8000/api/admin/v1/ | 8000 |

### 开发环境地址

| 服务 | 地址 | 端口 |
|------|------|------|
| 后端 API | http://localhost:8000 | 8000 |
| 后台管理开发 | http://localhost:5173 | 5173 |
| 前端展示开发 | http://localhost:5174 | 5174 |

## 配置说明

### 环境变量配置

在 `backend/.env` 中配置以下主要参数：

```env
# 应用调试模式
APP_DEBUG = true
# 应用环境
APP_ENV = local

# 数据库配置
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = db_name
DB_USER = your_db_user
DB_PASS = your_db_password
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =
DB_DSN =

# Redis配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0
REDIS_TIMEOUT = 0
REDIS_POOL = 5

# 缓存和会话配置
CACHE_DRIVER = file
SESSION_DRIVER = file
SESSION_EXPIRE = 7200

# JWT配置
JWT_SECRET = your_strong_random_secret_key_here
JWT_EXPIRE = 7200

# 日志配置
LOG_CHANNEL = file
LOG_LEVEL = debug
LOG_MAX_FILES = 30

# 上传配置
UPLOAD_MAX_SIZE = 10485760
UPLOAD_ALLOW_TYPES = jpg,jpeg,png,gif,bmp,webp,svg

# CORS配置
CORS_ORIGINS = https://admin.yourdomain.com,https://www.yourdomain.com
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With
CORS_ALLOW_CREDENTIALS = true
CORS_MAX_AGE = 86400

# 登录配置
LOGIN_MAX_ATTEMPTS = 5
LOGIN_LOCKOUT_TIME = 900

# 默认语言
DEFAULT_LANG = zh-cn

# 密码策略
PASSWORD_MIN_LENGTH = 6
PASSWORD_REQUIRE_SPECIAL = false
PASSWORD_REQUIRE_NUMBER = false
PASSWORD_REQUIRE_UPPERCASE = false

# 微信配置
WECHAT_APPID = your_wechat_dev_appid
WECHAT_APPSECRET = your_wechat_dev_appsecret
WECHAT_TOKEN = your_wechat_dev_token
WECHAT_ENCODING_AES_KEY = your_wechat_dev_encoding_aes_key

# 路由前缀配置（新路径方案）
ROUTE_PREFIX_FRONTEND = api/v1
ROUTE_PREFIX_ADMIN = api/admin/v1
```

### 微信配置

1. 在后台管理系统"系统配置"页面配置微信公众平台相关参数
2. 在微信公众平台设置服务器地址和网页授权域名

## 默认账号

- 管理员：admin
- 密码：admin123

> **安全提示**：首次登录后请立即修改管理员密码！

## 数据库表结构

### 核心表

| 表名         | 说明    |
| ---------- | ----- |
| admin      | 管理员表  |
| role       | 角色表   |
| permission | 权限表   |
| menu       | 菜单表   |
| nav        | 前台栏目表 |
| user       | 用户表   |
| config     | 配置表   |
| page       | 单页面表  |
| category   | 分类表   |
| content    | 内容表   |
| module     | 模块表   |
| guestbook  | 留言表   |
| tag        | 标签表   |

### 广告相关表

| 表名               | 说明    |
| ---------------- | ----- |
| advert\_position | 广告位表  |
| advert           | 广告表   |
| plugin\_ad       | 插件广告表 |

### 友情链接表

| 表名                   | 说明      |
| -------------------- | ------- |
| friendlink\_category | 友情链接分类表 |
| friendlink           | 友情链接表   |

### 微信相关表

| 表名                  | 说明      |
| ------------------- | ------- |
| wechat\_auto\_reply | 自动回复表   |
| mass\_send          | 群发消息表   |
| wechat\_group       | 微信粉丝分组表 |
| wechat\_material    | 微信素材表   |
| wechat\_menu        | 微信菜单表   |
| wechat\_message     | 微信消息表   |
| wechat\_scene       | 微信场景表   |
| wechat\_user        | 微信粉丝表   |

### 订单相关表

| 表名                  | 说明      |
| ------------------- | ------- |
| order\_info         | 订单信息表   |
| order\_item         | 订单商品项表  |
| order\_payment      | 订单支付记录表 |
| product             | 商品信息表   |

### 小程序相关表

| 表名                  | 说明      |
| ------------------- | ------- |
| miniapp\_page       | 小程序页面表  |
| miniapp\_user       | 小程序用户表  |

### 权限与日志表

| 表名                    | 说明      |
| ------------------- | ------- |
| permission            | 权限表（细化到按钮级别） |
| admin\_operation\_log | 管理员操作日志表 |

## Redis 智能缓存系统

RskyCMS 采用智能 Redis 缓存驱动（AutoRedis），自动在 Redis 可用时提供高性能缓存，不可用时自动降级到 File 缓存，确保系统高可用性。

### 核心特性

| 特性 | 说明 |
|------|------|
| **自动降级** | Redis 连接失败（超时2秒）时自动切换到 File 缓存 |
| **零侵入设计** | 应用代码只需调用 `Cache::get/set/delete` |
| **连接池** | 支持 Redis 连接池配置，提高并发性能 |
| **标签缓存** | 支持 Tag 机制，便于批量清理 |
| **路由缓存** | 自动路由扫描结果缓存24小时 |

### 配置示例

```env
# Redis 配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0

# 缓存驱动（auto_redis / redis / file）
CACHE_DRIVER = auto_redis

# 会话驱动（redis / file）
SESSION_DRIVER = redis
```

### 缓存应用场景

| 场景 | 说明 |
|------|------|
| **路由缓存** | 自动路由扫描结果，大幅提升启动速度 |
| **权限缓存** | API 权限前缀列表缓存 |
| **模块缓存** | 模块路由检查缓存 |
| **API输出缓存** | API 输出规则结果缓存 |
| **登录限制** | 登录失败次数限制 |
| **验证码** | 图形验证码缓存 |
| **Token黑名单** | JWT Token 黑名单管理 |

### 降级机制

```
Redis 可用 → 高性能 Redis 缓存
     ↓（连接超时2秒）
Redis 不可用 → 自动降级到 File 缓存
     ↓（Redis 恢复后）
自动切换回 Redis 缓存
```

### 环境推荐配置

| 环境 | CACHE_DRIVER | SESSION_DRIVER |
|------|--------------|----------------|
| **开发环境** | `auto_redis` | `file` |
| **生产环境** | `auto_redis` | `redis` |
| **无 Redis** | `file` | `file` |

## 打包部署

项目提供一键打包部署脚本，用于将前端构建产物自动部署到后端 `public` 目录。

### 一键打包脚本

| 脚本文件 | 功能说明 |
|---------|---------|
| `tool/build-deploy/build-and-deploy.ps1` | Windows PowerShell 脚本，一键构建并部署 admin 和 frontend |

#### 使用方法

```powershell
cd tool\build-deploy
.\build-and-deploy.ps1
```

#### 脚本执行流程

1. 使用 `npm run build:prod` 构建 admin 项目
2. 使用 `npm run build:prod` 构建 frontend 项目
3. 验证构建输出目录是否存在
4. 清空 `backend/public/admin` 和 `backend/public/app` 目录
5. 将构建产物分别复制到对应目录

#### 部署目标

| 项目 | 构建输出目录 | 部署目标目录 |
|------|-------------|-------------|
| admin | `admin/dist/` | `backend/public/admin/` |
| frontend | `frontend/dist/` | `backend/public/app/` |

> **注意**：脚本会先清空目标目录再复制文件，请确保目标目录无重要数据。

前端生产构建会额外生成 `.gz` 预压缩文件（配合 Nginx `gzip_static on;`），静态资源目录为 `static/`。

## 开发启动脚本说明

启动脚本位于 `tool/start-dev/`，均使用相对路径，可在任意位置运行：

| 脚本文件 | 适用平台 | 说明 |
|---------|---------|------|
| `tool/start-dev/start-dev.py` | Windows / Linux / macOS | 跨平台 Python 脚本（推荐），自动检测操作系统 |
| `tool/start-dev/start-dev.bat` | Windows | 批处理脚本，使用 `%~dp0` 获取脚本目录 |
| `tool/start-dev/start-dev.sh` | Linux / macOS | Shell 脚本，使用 `dirname` 获取脚本目录 |

### 跨平台脚本特性

- **自动检测操作系统**：使用 Python `platform.system()` 判断 Windows/Linux/macOS
- **相对路径支持**：自动获取脚本所在目录，无需硬编码路径
- **服务管理**：支持按 Ctrl+C 停止所有服务
- **新窗口启动**：Windows 下自动打开新命令窗口

## 工具脚本

项目提供以下实用脚本：

### 运维脚本（backend/script）

| 脚本文件 | 功能说明 | 使用命令 |
|---------|---------|---------|
| `backend/scripts/deploy.php` | 一键部署（数据库迁移、缓存清理、权限重置） | `cd backend && php scripts/deploy.php` |
| `backend/scripts/fix_permissions.php` | 权限数据修复 | `php scripts/fix_permissions.php` |
| `backend/scripts/init_permissions.php` | 权限初始化 | `php scripts/init_permissions.php` |
| `backend/script/backfill_uuid_slug.php` | 为历史内容回填 uuid / slug | `php script/backfill_uuid_slug.php` |
| `backend/script/seed_upload_drivers.php` | 初始化上传驱动配置 | `php script/seed_upload_drivers.php` |

> 更多工具说明见 [`tool/README.md`](./tool/README.md)（含 API 测试集合、Mock 微信授权、SQL 兼容转换、项目改名等）。
### 批量复制工具

| 工具文件 | 功能说明 |
|---------|---------|
| batch_copy.bat（根目录） | 批量复制目录工具，自动排除指定文件夹，创建时间戳目录 |

#### 使用说明

双击运行项目根目录的 `batch_copy.bat` 脚本，按提示输入目录路径：

```
========================================
  Batch Copy Tool
========================================

[INFO] Current time: 2026-05-26 14:30:25

Enter source directory [default: 脚本所在的项目根目录]: 
Enter target directory [default: W:\RskyCMS]: 

[INFO] Starting copy...
[INFO] From: D:\gitee\rsky-cms
[INFO] To: W:\RskyCMS\20260526_143025
[INFO] Excluded folders: .git, .idea, node_modules, .cargo, .backup, .arts, .codeartsdoer, .screenshots, .security, .tool, .trae, .loomy-browser-downloads
```

**主要功能**：
- 支持自定义源目录和目标目录（带默认值）
- 自动在目标目录创建时间戳文件夹（格式：`yyyyMMdd_HHmmss`）
- 自动排除以下文件夹：`.git`、`.idea`、`node_modules`、`.cargo`、`.backup`、`.arts`、`.codeartsdoer`、`.screenshots`、`.security`、`.tool`、`.trae`、`.loomy-browser-downloads
- 显示详细执行日志和进度
- 复制完成后等待用户确认才关闭窗口

## 更新日志

### v3.9.3 (2026-12-16)

**小程序 H5 工作流完善：**

- 打包任务新增 `deployTo`：H5 打包成功后自动同步到 `backend/public/h5-mini` 由后端托管；`manifest.json` 配置 `h5.router.base` 与部署路径一致，避免资源根路径引用导致白屏
- 管理器新增第 4 项服务「小程序H5(开发)」（端口 5175，热重载）：`manifest.json` 配置 devServer 将 `/api` 代理到后端 8000，开发无跨域
- `api.js` API 地址按平台默认化：H5 走同源 `/api/v1`（免配置），小程序支持 `.env` 覆盖（见 `.env.example`）
- Sass 弃用告警治理：`vite.config.js` 用 `silenceDeprecations + quietDeps` 消除刷屏告警（uview-pro 仍用 `@import`，上游迁移后移除），H5 / 微信小程序双目标构建告警归零

### v3.9.2 (2026-12-16)

**开发工具增强：**

- 新增交互式开发管理器：根目录 `start-all.bat` + `tool/dev-launcher/`（PowerShell 5.1，无第三方依赖）
  - 单项/多项启动、按端口停止、一键升级依赖、启动前环境/依赖/端口预检
  - 端口与启动/升级命令可在 `dev-config.json` 自定义，菜单内也可改，支持一键恢复默认
  - 菜单 G「备份/复制项目」整合了 batch_copy 功能，源目录/目标目录/排除项均可配置（基于 robocopy）
- `tool/batch_copy.bat` 移至项目根目录，默认源目录改为脚本自定位（不再写死绝对路径）
- 补充开发管理器文档 `tool/dev-launcher/README.md`，同步更新 README / tool/README 引用

### v3.9.1 (2026-12-15)

**依赖升级到最新（admin / frontend / miniprogram）：**

- 构建链：Vite 5 → **8.4.3**（Rolldown 内核）、`@vitejs/plugin-vue` 6.1.1、`vue-tsc` 3.4.1
- 框架：Vue 3.5.47、Pinia 2 → **4.1.0**、vue-router 4 → **5.7.1**、Element Plus 2.14.9
- 工程：unplugin-auto-import 21.1.0、unplugin-vue-components 32.1.0、rollup-plugin-visualizer 7.3.0
- TypeScript 使用 **6.0.3**（7.x 原生版与 vue-tsc 3 尚不兼容：`typescript/lib/tsc` 不再导出）
- 小程序：uni-app 全家桶 → `3.0.0-5030920261208003`（官方 vue3 通道）、uview-pro 0.6.24、wujie 2.1.1
- 适配改动：
  - `tsconfig.json` 移除已废弃的 `baseUrl`（TS 6 起 paths 相对 tsconfig 解析）
  - 移除 `manualChunks` 强制分包，交给 Vite/Rolldown 自动拆分（避免库之间循环依赖触发 TDZ）
  - 修复 `webview.vue` 中 `defineOptions()` 引用 setup 局部变量的问题（改用普通 `<script>` 模块级变量中转）
- 验证：admin/frontend `vue-tsc` 0 错误、两端生产构建通过、frontend Vitest 91/91、小程序 `build:mp-weixin` 通过

### v3.9.0 (2026-12-15)

**后台 UI 现代化与首屏性能优化：**

- 视觉系统升级：统一设计令牌（圆角/阴影/间距），侧边栏、顶栏、标签页、卡片、表格、表单整体重绘
- 侧边栏：品牌区 + 菜单分组标题 + 渐变激活胶囊 + 底部收起按钮；折叠态图标居中
- 顶栏：轻玻璃质感、面包屑支持多级菜单、用户信息胶囊化
- 标签页：白底卡片 + 主色指示条，悬停/关闭交互更清晰
- 页面切换加入淡入位移动画；新增全局回到顶部；保留 8 套主题与暗黑模式
- 登录页表单升级为悬浮卡片式布局

**加载与性能：**

- 修复 `import * as ElementPlusIconsVue` 全量引入（改为菜单图标白名单，图标块 165KB → 37KB）
- 修复 `manualChunks` 把所有 Element Plus 组件强制打进首屏的问题（首屏元素库 929KB → 按需拆分）
- 移除 360KB 的 `theme-chalk/index.css` 全量样式，改为按需组件样式 + 函数式组件样式
- 首屏 JS+CSS 由约 1.74MB（gzip ≈ 473KB）降至约 258KB（gzip ≈ 81KB）
- 路由空闲预取常用菜单 chunk；KeepAlive 增加 `max` 上限；NProgress 异常兜底
- `index.html` 增加品牌化首屏占位与错误提示，避免白屏等待
- 分包策略回归 Rollup 自动拆分，消除手动分包导致的 TDZ 初始化错误

### v3.8.1 (2026-12-15)

**与远程合并后的复核与治理模块整改（详见 [工程约束与待办](code-wiki/docs/11-工程约束与待办.md)）：**

- 逐文件比对合并后差异，确认远程新增内容未被覆盖，保留上一轮全部修复
- 治理模块可运行化：修正 Service 错误基类、补齐 3 个缺失模型、修复批次 ID 溢出
- 新增 `app\library\ProjectRoot` 与 `app\library\FileScanner`，修复治理扫描路径与递归扫描
- 治理页面/接口从 `frontend` 迁入 `admin`，URL 改为 `/governance/*`，修复页面调用与列表数据字段
- 新增 `frontend/src/utils/navigation.ts` 打破 `request ↔ router` 循环依赖
- 前台 `request` 类型与运行时对齐；补全 `ContentItem` 字段
- 质量闸门：`admin` / `frontend` 的 `vue-tsc` 均为 0 条错误，`vitest` 91/91 通过，`php -l` 全量通过

### v3.8.0 (2026-12)

**全量审查与缺陷修复（阶段性报告本地留存，要点见 [工程约束与待办](code-wiki/docs/11-工程约束与待办.md)）：**

- 修复后台三级菜单渲染崩溃（`v-if` 与 `v-for` 同元素导致引用未定义变量）
- 修复单页列表「删除」按钮调用未定义方法
- 修复权限指令使用非法 `activated` 钩子导致 KeepAlive 恢复后不再校验
- 修复小程序配置页 placeholder 恒空（解构了 composable 未返回的字段）
- 收敛安全暴露面：前台配置接口过滤 `type=password` 与密钥类配置，后台 `config/all|getValue` 移入鉴权组
- 新增 `QueryHelper` 统一 LIKE 转义（含反斜杠），替换 11 处重复实现，代码生成器模板同步更新
- 分页 `limit` 钳制为 1–100，防全表扫描
- 8 个模块配置页重复的域名提示/预览逻辑收敛到 `useGlobalFrontendDomain` composable
- 移除调试路由 `/test`、`/demo`
- 新增 `backend/.example.env` 环境变量模板
- 文档同步：修正 README 目录树/数据库路径/脚本位置，重写 DEPLOY 的 Nginx 与构建说明，新增文档索引
- 类型收敛：admin `vue-tsc` 错误 40 → 27；前端响应拦截器增加空 header 容错

### v3.7.0 (2026-06)

**权限管理细化到按钮级别：**

- 权限系统从菜单级细化到按钮级，支持 add/edit/delete 等操作权限控制
- 新增 `PermissionCheck` 中间件，基于路由前缀匹配进行权限校验
- 新增 `PermissionService` 权限服务类，提供统一权限校验方法
- 角色权限配置支持树形结构展示，菜单权限下展开操作权限
- 前端按钮级权限控制指令 `v-permission="'module:action'"`

**操作日志功能：**

- 新增 `admin_operation_log` 表，记录后台人员所有操作日志
- 新增 `OperationLogController` 操作日志控制器
- 新增 `AdminOperationLog` 模型
- 日志记录包括登录、查看、添加、编辑、删除等全部操作
- 日志查询接口：列表、详情、清理旧日志
- 前端日志列表页面，支持筛选条件（操作人、操作类型、时间范围）

**订单系统插件（Order）：**

- 新增订单系统模块，商品管理、订单管理、微信支付一体化
- 商品管理（Product）：商品列表、详情、添加、编辑、删除
- 订单管理（Order）：订单列表、详情、状态管理
- 微信支付（WechatPayService）：签名生成、XML转换、回调验证
- 支付回调中间件（PaymentNotify）：处理支付结果回调
- 订单超时自动关闭功能
- 依赖 wechat 模块

**微信小程序插件（Miniapp）：**

- 新增微信小程序模块，提供页面配置、用户管理、分享功能
- 支持 uni-app + Vue3 + uView Pro + 无界微前端
- 小程序页面管理（MiniappPage）：页面列表、配置
- 小程序用户管理（MiniappUser）：用户信息、OpenID关联
- 小程序配置管理：appid、appsecret 等参数配置

**测试体系重构：**

- 统一测试目录结构：`tests/Unit`（单元测试）、`tests/Integration`（集成测试）
- 新增订单模块单元测试：OrderServiceTest、WechatPayServiceTest、OrderIntegrationTest
- 新增集成测试：订单集成测试、权限集成测试
- 更新 PHPUnit 配置，支持 Unit 和 Integration 测试套件
- 测试文件整理到 `tests/` 目录，删除旧的 `test/` 目录

**运维脚本整理：**

- 新增 `scripts/` 目录，集中管理运维脚本
- `deploy.php`：一键部署（数据库迁移、缓存清理、权限重置）
- `fix_permissions.php`：权限修复脚本
- `init_permissions.php`：权限初始化脚本
- 所有脚本路径引用已更新，支持在 `backend/` 目录下执行

### v3.6.0 (2026-05)

**微信快捷登录与网页授权功能拆分：**

- 新增 `wechat_web_auth_enabled` 配置项，微信快捷登录与网页授权独立控制
- 三个独立开关：启用微信公众号服务、启用微信快捷登录、启用网页授权
- 快捷登录只显示按钮不自动跳转，网页授权才自动跳转授权页
- 非微信浏览器不显示微信登录按钮
- 前端 scope 参数从后端配置获取，不再硬编码
- `authorize()` 接口新增 `purpose` 参数区分 login/auth 用途

**消息回复Tab分类管理：**

- 自动回复页面重构为Tab分类：关注回复/关键词回复/默认回复
- 关注回复和默认回复采用卡片式展示，关键词回复采用表格展示
- 编辑对话框自动根据类型隐藏无关字段

**图文回复News XML生成逻辑补全：**

- `link_type` 和 `link_id` 关联内容在回复中真正生效
- 新增 `createReplyFromModel()`、`buildNewsItems()`、`createNewsReply()` 方法
- 关联内容返回数据新增 `thumb` 缩略图字段

**用户管理关联微信粉丝：**

- 用户列表新增"关联微信"/"查看微信"按钮
- 新增微信粉丝详情对话框和关联粉丝搜索对话框
- 新增 `useWechatPlugin.ts` composable 检查微信插件状态
- 按钮显示条件：微信插件已安装 && 微信服务已启用

**静态HTML页面同步更新：**

- page/、page-jquery/ 目录下的 index.html 和 login.html 同步更新微信逻辑
- wechat.js 新增 `authScope` 配置和 `loadAuthConfig()` 方法

### v3.5.0 (2026-05)

**代码生成器插件（Codegen）：**

- 新增代码生成器模块，支持可视化配置自动生成 CRUD 代码和页面
- 支持 11 种字段表单类型：text/textarea/number/date/datetime/select/radio/checkbox/image/file/other
- 自动生成后端代码：Controller（8个标准方法）+ Model + SQL + module.json
- 自动生成 admin 后台页面：List.vue（搜索+分页+增删改查）+ Add.vue（添加/编辑）
- 自动生成 frontend 前台页面：{PascalName}List.vue（卡片布局+分页）+ {PascalName}Detail.vue（详情展示）
- 零侵入设计：路由自动注册，无需修改现有路由文件
- 完整卸载还原：备份→生成→注入→记录，卸载时精准清理
- 四层防护策略：零侵入设计→基础设施依赖→精准注入标记→完整备份还原
- 9 个 API 接口：list/detail/add/edit/delete/generate/uninstall/preview/cleanup
- 前台页面支持模块卸载检测（403→友好提示）
- 前台页面自带 header/footer，无布局组件依赖

**环境变量分层配置：**

- 后端：`.env`（基础）→ `.env.development` → `.env.production`
- admin：`.env`（基础）→ `.env.development` → `.env.production`
- frontend：`.env`（基础）→ `.env.development` → `.env.production`
- 三个独立开关：`VITE_ENABLE_ROUTE_LOG`、`VITE_ENABLE_REQUEST_LOG`、`VITE_ENABLE_DEBUG_TOOL`

**通用组件和 Composable：**

- 新增 admin 通用组件：UploadImage.vue（图片上传）、UploadFile.vue（文件上传）
- 新增 admin Composable：useListPage.ts（列表页通用逻辑）、useFormPage.ts（表单页通用逻辑）

### v3.4.0 (2026-05)

**插件系统重构 - 前端插件化：**

- 将单页功能(page)和内容管理(content)拆分为独立插件
- 为所有插件创建前端 Vue 3 组件
- 新增前端插件目录 `frontend/src/views/modules/`
- 插件列表：
  - `advert` - 广告插件（AdvertList.vue）
  - `content` - 内容插件（ContentList.vue, ContentDetail.vue）
  - `customapi` - 万能API插件（CustomApiDemo.vue）
  - `friendlink` - 友情连接插件（FriendlinkList.vue）
  - `guestbook` - 留言板插件（Guestbook.vue）
  - `page` - 单页插件（PageList.vue, PageDetail.vue）
  - `tag` - 标签插件（TagList.vue）
- 所有插件前端组件都支持模块卸载检测
- 更新路由配置，指向模块化组件目录
- 后端 ModuleCheck 中间件添加 page 和 content 模块支持
- 更新 ModuleService 添加新模块菜单路径和组件映射

**文档更新：**

- README.md 补充新的前端插件目录结构
- README.md 更新插件模块列表
- README.md 补充前端展示功能列表
- 更新插件开发规范文档

### v3.3.0 (2026-05)

**安全加固：**

- 修复上传接口未鉴权漏洞：upload 路由移至 Auth 中间件保护区域
- 修复微信配置接口公开访问风险：wechat 路由移至 Auth 中间件保护区域
- 修复登录用户名枚举漏洞：统一返回"用户名或密码错误"提示
- 修复批量赋值漏洞：所有控制器改用 `Request::only()` 白名单过滤
- 修复 SQL LIKE 注入风险：搜索关键词转义 `%` 和 `_` 通配符
- 修复 AdminController 编辑密码无法修改的 bug
- 修复 ExceptionHandle `isAjax` 判断过于宽泛（移除 `isGet` 判断）
- 修复 Upload 控制器暴露内部错误信息
- 修复 CaptchaController 硬编码字体路径，优先使用项目字体
- 生产环境 `.env` 配置修正：关闭调试模式、日志级别调整为 warning

**代码优化：**

- 消除 BaseController 三重代码重复：admin/index BaseController 继承公共 `app\controller\BaseController`
- 统一 API 响应格式：`common.php` 中 `msg` 字段统一为 `message`
- ModuleService 统一各模块菜单配置

**文档更新：**

- README.md 更新插件开发规范文档
- README.md 新增安全特性章节
- DEPLOY.md 修正生产环境配置说明

### v3.2.0 (2026-05)

**文档完善与静态资源模块说明：**

- 完善根目录 README.md，添加前后端分离静态资源模块说明
- 更新 backend/README.md，详细介绍 public 目录下各静态资源模块
- 补充访问地址列表，完整列出所有可用的前端/后台访问入口
- 整理项目结构，清晰说明多种技术栈的前端方案

### v3.1.0 (2026-05)

**插件文件整理：**

- 插件文件统一归类到 `modules/{plugin}/backend/` 目录
- 插件控制器移至 `backend/modules/{plugin}/backend/controller/`
- 插件模型移至 `backend/modules/{plugin}/backend/model/`
- 插件中间件移至 `backend/modules/{plugin}/backend/middleware/`
- 插件命令移至 `backend/modules/{plugin}/backend/command/`
- 插件服务移至 `backend/modules/{plugin}/backend/service/`
- 所有插件文件使用统一的命名空间 `app\modules\{plugin}\*`
- 新增诊断工具：`backend/public/diagnose_module.php`

**维护工具：**

- `diagnose_module.php` - 模块诊断工具
- `test_plugin_structure.php` - 插件结构验证工具
- `plugin_structure_report.php` - 项目结构报告工具

**启动脚本：**

- 新增跨平台启动脚本 `start-dev.py`
- 更新 `start-dev.bat` 使用相对路径 `%~dp0`
- 更新 `start-dev.sh` 使用相对路径 `dirname`

**相关文档**：

- [code-wiki/docs/05-插件系统.md](code-wiki/docs/05-插件系统.md) - 插件开发标准规范

### v3.0.0 (2026-05)

**完善功能：**

- 管理员管理完善：增加状态管理、个人信息修改、密码修改
- 角色管理完善：增加权限关联、排序
- 菜单管理完善：增加内链/外链类型、排序、图标
- 前台栏目管理完善：增加副标题、链接类型、SEO设置、无限子类
- 用户管理完善：增加微信OpenID关联（绑定/解绑）
- 系统配置完善：增加分组管理、动态配置
- 单页面管理完善：增加SEO设置
- 分类管理完善：增加列表直接修改排序、无限子类
- 内容管理完善：增加批量操作（删除/移动分类/属性标记）
- 模块管理完善：增加安装/卸载/同步功能
- 留言管理完善：增加审核、批量操作
- 数据库脚本完善：根据现有数据结构重新生成完整的database.sql

**前端展示完善：**

- 动态栏目导航：根据后台栏目配置动态渲染
- 内容列表：分类筛选、分页、缩略图
- 内容详情：完整展示、相关推荐、SEO
- 单页面展示：内容渲染、SEO
- 留言板：提交、列表、管理员回复
- UI美化：统一配色、响应式布局、动画效果

**后台UI美化：**

- 统一渐变配色方案
- 优化卡片、表格、按钮样式
- 优化侧边栏菜单
- 优化弹窗样式

**文档完善：**

- 新增部署文档 DEPLOY.md
- 完善说明文档
- 更新数据库表结构文档

### v2.0.0 (2026-05)

- 前台用户注册与登录系统
- 微信公众号功能
- 后台配置管理功能

## 许可证

MIT License


内容由AI生成

---
AIGC:
  Label: "1"
  ContentProducer: 001191340100MA8QP9WJ5400000
  ProduceID: 1be6aa43-23fe-437e-a7c2-5d6a1d0a9041:a7f01e12-747d-4837-8bb7-91c24a5886c5
  ReservedCode1: ""
  ContentPropagator: 001191340100MA8QP9WJ5400000
  PropagateID: 1be6aa43-23fe-437e-a7c2-5d6a1d0a9041:a7f01e12-747d-4837-8bb7-91c24a5886c5
  ReservedCode2: ""
---
