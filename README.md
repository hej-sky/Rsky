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
| [CHANGELOG.md](./CHANGELOG.md) | 完整版本修改记录（更新历史，按版本倒序） |
| [code-wiki/](./code-wiki/README.md) | 代码级说明：架构、后端核心模块、前端架构、插件系统、数据库、API、安全、部署、类与函数速查 |
| [skills/](./skills/README.md) | 项目开发 Skill / 架构图 / 专项实施文档（随仓库同步） |
| [code-wiki/11-工程约束与待办](./code-wiki/docs/11-工程约束与待办.md) | 依赖升级约束、安全整改、工程质量建议（阶段性报告已本地留存） |
| [tool/README.md](./tool/README.md) | 开发/测试/部署/维护工具说明 |
| [tool/dev-launcher/README.md](./tool/dev-launcher/README.md) | 交互式开发管理器：勾选启动/重启/停止、打包选中、备份、一键升级，含编译产物 dev-manager.exe 使用说明 |
| [skills/documents/](./skills/documents/) | 权限细化、操作日志、验证清单等专项实施文档（自 .trae 同步） |

## 项目结构

```
RskyCMS/
├── backend/           # 后端项目 (ThinkPHP 8.x)
│   ├── app/           # 应用目录（controller / service / model / middleware 等）
│   ├── modules/        # 插件模块目录
│   │   ├── advert/      # 广告管理插件
│   │   ├── codegen/     # 代码生成器插件
│   │   ├── content/     # 内容管理插件（单页+内容）
│   │   ├── customapi/   # 万能API接口插件
│   │   ├── friendlink/  # 友情链接插件
│   │   ├── guestbook/   # 留言管理插件
│   │   ├── miniapp/     # 微信小程序插件
│   │   ├── order/       # 订单系统插件
│   │   ├── page/        # 单页插件
│   │   ├── tag/         # 标签管理插件
│   │   └── wechat/      # 微信管理插件
│   ├── config/        # 配置文件
│   ├── route/         # 路由定义
│   ├── sql/           # 数据库脚本（cms_rsky_cn.sql / init.sql 等）
│   ├── view/          # 视图模板
│   └── public/        # 入口目录（包含前后端分离静态资源）
│       ├── admin/       # 后台管理（Vite + Vue 3 打包版）
│       ├── admin-cdn/   # 后台管理（Vue 3 + CDN 引入）
│       ├── admin-layui/ # 后台管理（Layui + CDN 引入）
│       ├── app/         # 前端展示（Vite + Vue 3 打包版）
│       ├── page/        # 前端展示（Vue 3 + CDN 引入）
│       ├── page-jquery/ # 前端展示（jQuery + Bootstrap CDN 引入）
│       ├── site/        # 前端展示（Think 模板引擎渲染）
│       ├── h5/          # 微信端 H5 工具页
│       ├── h5-mini/     # 小程序 H5 打包产物（构建生成，不入库）
│       └── readme/      # 项目内文档站
├── admin/             # 后台管理系统源文件 (Vue 3 + Element Plus)
├── frontend/          # 前端展示系统源文件 (Vue 3 + Element Plus)
│   └── src/
│       └── views/
│           └── modules/   # 插件前端组件目录（与后端插件对应）
├── miniprogram/       # 微信小程序端（uni-app + Vue 3，vite.config.js / .env）
├── skills/            # 项目开发 Skill 与专项文档（随仓库同步）
│   ├── rskycms-skill.md        # 项目开发 Skill 主体
│   ├── architecture-mindmap.*  # 架构思维导图
│   └── documents/              # 专项实施文档（权限、日志、验证清单）
├── start-all.bat      # 开发管理器双击入口（启动/停止/升级/打包/备份）
├── start-all.vbs      # 无黑窗启动入口（内部转调 dev-manager.ps1 GUI）
├── dev-manager.exe    # 开发管理器编译产物（双击直接运行 GUI，已入库随仓库分发）
├── batch_copy.bat     # 批量复制备份工具（双击运行，目标目录不存在时自动创建）
├── code-wiki/         # 代码级文档（架构 / 模块 / API / 安全 / 部署 / 工程约束）
├── tool/              # 开发、测试、部署、维护工具集
│   ├── dev-launcher/      # 开发管理器核心（dev-manager.ps1 + dev-config.json）
│   ├── start-dev/         # 一键启动开发环境（start-dev.py / .bat / .sh，旧）
│   ├── build-deploy/      # 一键打包部署（build-and-deploy.ps1）
│   ├── api-tests/         # Postman 接口集合
│   ├── phpunit-tests/     # 插件集成测试
│   ├── phpunit-unit-tests/# 纯单元测试
│   ├── wechat-tests/      # 微信插件测试脚本
│   ├── mock-wechat/       # 本地模拟微信授权
│   ├── rename_cms/        # 项目改名工具
│   ├── sql-converter/     # MySQL 5.7 → 5.5 兼容转换
│   └── tests/             # 全量检查脚本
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

双击项目根目录的 `start-all.vbs`（推荐，零 cmd 闪现；`start-all.bat` 为兼容入口；也可直接双击编译产物 `dev-manager.exe`，已入库无需安装），打开 GUI 启动器，可勾选启动后端、后台、前台，按端口停止服务，重启选中服务，查看日志、备份（支持目标盘不可用时弹窗换址）、按勾选服务打包（build:prod 并可自动部署）和一键升级依赖，日志均实时显示在右侧并支持一键清屏。关闭窗口时会按服务运行状态弹窗选择“退出并停服务 / 仅退出 / 取消”；快捷键 Q 退出、X 停服务直接退出。默认端口 8000 / 5173 / 5174。个人配置在 `tool/dev-launcher/dev-config.json`（不入库，缺失自动生成），详见 [开发管理器文档](./tool/dev-launcher/README.md)。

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
| batch_copy.bat（根目录） | 批量复制目录工具，自动排除指定文件夹，创建时间戳目录；目标目录不存在时自动创建（盘符无效才报错） |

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

完整的版本修改记录已单独维护：见 [CHANGELOG.md](./CHANGELOG.md)。

## 许可证

MIT License
---
