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
| [README.md](./README.md) | 项目介绍、功能概览、快速开始、更新日志 |
| [DEPLOY.md](./DEPLOY.md) | 三个子项目的独立部署、Nginx/PHP-FPM 配置、Docker 参考模板、部署检查清单 |
| [CHANGELOG.md](./CHANGELOG.md) | 完整版本修改记录（更新历史，按版本倒序） |
| [docs/配置说明.md](./docs/配置说明.md) | 环境变量（数据库/Redis/JWT/上传/CORS/微信等）全量说明 |
| [docs/数据库表结构.md](./docs/数据库表结构.md) | 全部数据表结构（核心/广告/微信/订单/小程序/权限日志） |
| [docs/Redis缓存.md](./docs/Redis缓存.md) | 智能缓存驱动（AutoRedis）：自动降级、连接池、应用场景 |
| [docs/功能特性.md](./docs/功能特性.md) | 功能完整明细：内容管理、代码生成器、安全特性、插件模块、规范治理、前端展示 |
| [docs/项目结构.md](./docs/项目结构.md) | 完整目录树与关键路径速查 |
| [docs/自动路由.md](./docs/自动路由.md) | 前后端自动路由原理与新增模块页面步骤 |
| [docs/打包部署.md](./docs/打包部署.md) | 一键打包脚本与产物部署流程（环境细则见 DEPLOY.md） |
| [docs/VbenAdmin后台接入.md](./docs/VbenAdmin后台接入.md) | Vben Admin 新后台源码、接口契约、开发与部署说明（`/vben-admin/`） |
| [docs/项目审查报告-2026-12-19.md](./docs/项目审查报告-2026-12-19.md) | 项目体检报告：安全与 Bug 修复、缺失功能、Admin UI 完善、测试结果 |
| [tool/tests/README.md](./tool/tests/README.md) | 全量检查 `full-check.ps1` + 文档 / Skill 校验 `check-docs.py` |
| [code-wiki/](./code-wiki/README.md) | 代码级说明：架构、后端核心模块、前端架构、插件系统、数据库、API、安全、部署、类与函数速查 |
| [skills/](./skills/README.md) | 项目开发 Skill / 架构图 / 专项实施文档（随仓库同步） |
| [code-wiki/11-工程约束与待办](./code-wiki/docs/11-工程约束与待办.md) | 依赖升级约束、安全整改、工程质量建议（阶段性报告已本地留存） |
| [tool/README.md](./tool/README.md) | 开发/测试/部署/维护工具说明（含后端运维脚本、批量复制工具） |
| [tool/dev-launcher/README.md](./tool/dev-launcher/README.md) | 交互式开发管理器：勾选启动/重启/停止、安装依赖、打包选中、备份、一键升级，含编译产物 dev-manager.exe 使用说明 |
| [skills/documents/](./skills/documents/) | 权限细化、操作日志、验证清单等专项实施文档（自 .trae 同步） |

## 项目结构

```
RskyCMS/
├── backend/           # 后端项目 (ThinkPHP 8.x，app/modules 插件模块、public 前后端分离静态资源)
├── admin/             # 后台管理系统源文件 (Vue 3 + Element Plus)
├── VbenAdmin/         # 新后台管理系统源文件 (Vue 3 + Vben Admin + Ant Design Vue，pnpm monorepo)
├── frontend/          # 前端展示系统源文件 (Vue 3 + Element Plus)
├── miniprogram/       # 微信小程序端（uni-app + Vue 3）
├── docs/              # 项目主题文档（配置说明 / 数据库 / 缓存 / 功能特性 / 项目结构 / 自动路由 / 打包部署）
├── skills/            # 项目开发 Skill 与专项文档（随仓库同步）
├── code-wiki/         # 代码级文档（架构 / 模块 / API / 安全 / 部署 / 工程约束）
├── tool/              # 开发、测试、部署、维护工具集（dev-launcher 开发管理器、start-dev、build-deploy 等）
├── start-all.vbs / start-all.bat   # 开发管理器双击入口
├── dev-manager.exe    # 开发管理器编译产物（双击直接运行 GUI，已入库随仓库分发）
├── batch_copy.bat     # 批量复制备份工具（双击运行，目标目录不存在时自动创建）
├── DEPLOY.md          # 部署文档
├── CHANGELOG.md       # 版本修改记录
└── README.md
```

> 完整目录树（含插件模块、public 各静态资源方案、tool 子目录明细）与关键路径速查见 [docs/项目结构.md](./docs/项目结构.md)。

## 自动路由系统

项目采用**混合路由模式**：手动路由 + 自动路由。前端基于 Vite `import.meta.glob` 扫描 `.vue` 文件自动生成路由，后端基于 PHP ReflectionClass 反射扫描控制器自动注册，支持模块化开发零路由配置。

> 新增模块页面的完整步骤与命名规范见 [docs/自动路由.md](./docs/自动路由.md)。

## 功能特性

- **后台管理**：管理员、角色、菜单、前台栏目、用户（微信关联）、系统配置
- **内容管理**：单页面、分类（无限子类）、内容（批量操作/缩略图/SEO）
- **模块化插件**：代码生成器、微信公众号、广告、标签、友链、留言、内容、单页、订单（微信支付）、小程序
- **安全**：JWT 认证、登录保护、CORS、SQL 注入/XSS/CSRF 防护、路由鉴权、敏感配置隔离
- **规范治理**：规范条款、代码扫描分析、缺陷清单、漏洞扫描、质量门禁、交付报告
- **前端展示**：动态导航、内容列表/详情、留言板、用户系统、标签云、广告、万能 API

> 完整功能明细（含代码生成器、12 项安全特性、10 个插件模块、规范治理、UI 主题与前后端分离静态资源模块）见 [docs/功能特性.md](./docs/功能特性.md)。

## 快速开始

### 环境要求

| 组件 | 最低版本 | 推荐版本 |
|------|---------|---------|
| PHP | 8.0+ | 8.2+ |
| MySQL | 5.7+ | 8.0+ |
| Node.js | 22.22.2+（或 24.15+） | 22.22.2+ |
| NPM | 10+ | 10+ |

> Node 版本要求来自测试依赖（jsdom 31 / nopt 10 的 `engines`）。仓库根目录有 `.nvmrc`（`22.22.2`），三个子项目 `package.json` 均声明了 `engines.node`；低于该版本 `npm install` 会出现 `EBADENGINE` 警告（仅警告，不影响安装）。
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

> `.env` 为本地配置（已在 `.gitignore` 中），`.env.development` / `.env.production` 用于分层覆盖；模板见 `backend/.example.env`。全量参数说明见 [docs/配置说明.md](./docs/配置说明.md)。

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

`dev-manager.exe` 是开发管理器的**编译产物**（PowerShell + WinForms 打包为单文件，已随仓库入库）——**无需安装环境、不受执行策略限制，双击即可运行**；也可用 `start-all.vbs`（零 cmd 闪现）或 `start-all.bat`（兼容入口）启动同一 GUI。

双击打开 GUI 启动器，功能一览：

- **服务管理**：勾选启动 / 停止 / 重启服务（后端 8000、后台 5173、前台 5174），支持一键全部启动/停止，日志实时滚动显示在右侧并支持清屏
- **查看日志**：标准输出 / 错误日志双文件弹窗选择打开
- **备份产物**：robocopy 全项目备份，目标盘不可用时弹窗换址（可保存为默认地址）
- **安装依赖**：对勾选服务执行 `depsInstall`（依赖目录已存在则跳过），独立窗口可见进度
- **打包选中**：按勾选服务执行 `build:prod` 生产构建，配置 `deployTo` 后自动部署产物
- **一键升级**：composer / npm 依赖升级，启动窗口模式切换（后台/最小化/可见）
- **快捷键**：`Q` 退出（有服务运行时弹窗选择）、`X` 停止服务并直接退出；关闭窗口时按服务运行状态弹窗确认

> **版本与更新**：当前 v1.2.22（随 [CHANGELOG.md](./CHANGELOG.md) 更新）。代码更新后重新编译：先关闭运行中的管理器，再执行 `tool/dev-launcher/build-exe.ps1`（首次自动安装 ps2exe 编译器）。个人配置 `dev-config.json`（根目录或 `tool/dev-launcher/` 内）不入库、缺失自动生成。完整说明见 [开发管理器文档](./tool/dev-launcher/README.md)。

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
| 后台地址 | http://localhost:8000/admin/ | 8000 |
| 后台管理（Vue CDN版） | http://localhost:8000/admin-cdn/ | 8000 |
| 后台管理（Layui版） | http://localhost:8000/admin-layui/ | 8000 |
| 后台管理（Vben Admin版） | http://localhost:8000/vben-admin/ | 8000 |
| 前端地址 | http://localhost:8000/app/ | 8000 |
| 前端展示（Vue CDN版） | http://localhost:8000/page/ | 8000 |
| 前端展示（jQuery版） | http://localhost:8000/page-jquery/ | 8000 |
| 微信端页面 | http://localhost:8000/wechat/ | 8000 |
| 前台原生视图 | http://localhost:8000/web/ | 8000 |
| 后台原生视图 | http://localhost:8000/manage/ | 8000 |
| 小程序H5（打包版） | http://localhost:8000/h5-mini/ | 8000 |
| 项目文档站（README） | http://localhost:8000/readme/ | 8000 |
| 微信分享测试页 | http://localhost:8000/h5/ | 8000 |
| 前端API | http://localhost:8000/api/v1/ | 8000 |
| 后台API | http://localhost:8000/api/admin/v1/ | 8000 |

### 开发环境地址

| 服务 | 地址 | 端口 |
|------|------|------|
| API | http://localhost:8000 | 8000 |
| element-plus后台 | http://localhost:5173 | 5173 |
| 前端 | http://localhost:5174 | 5174 |
| 小程序H5 | http://localhost:5175 | 5175 |
| vben-admin后台 | http://localhost:5666/vben-admin/ | 5666 |

## 配置说明

所有配置集中在 `backend/.env`（数据库、Redis、JWT、日志、上传、CORS、登录保护、密码策略、微信、路由前缀等），微信参数也可在后台“系统配置”页面维护。

> 全量环境变量模板与逐项说明见 [docs/配置说明.md](./docs/配置说明.md)。

## 默认账号

- 管理员：admin
- 密码：admin123

> **安全提示**：首次登录后请立即修改管理员密码！

## 数据库表结构

数据库共含核心表（管理员/角色/权限/菜单/栏目/用户/配置/单页/分类/内容/模块/留言/标签）、广告、友链、微信、订单、小程序、权限与日志等 30+ 张表，完整初始化脚本见 `backend/sql/cms_rsky_cn.sql`。

> 全部表结构分组说明见 [docs/数据库表结构.md](./docs/数据库表结构.md)。

## Redis 智能缓存系统

采用智能缓存驱动（AutoRedis）：Redis 可用时提供高性能缓存，不可用时自动降级 File 缓存，支持连接池、标签缓存与路由缓存。

> 核心特性、配置示例、应用场景与降级机制详见 [docs/Redis缓存.md](./docs/Redis缓存.md)。

## 打包部署

项目提供一键打包部署脚本 `tool/build-deploy/build-and-deploy.ps1`：构建 admin / frontend 生产产物并自动同步到 `backend/public` 对应目录，前端构建额外生成 `.gz` 预压缩文件。

> 执行流程与部署目标明细见 [docs/打包部署.md](./docs/打包部署.md)；服务器环境部署（Nginx/PHP-FPM/Docker）见 [DEPLOY.md](./DEPLOY.md)。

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

后端运维脚本（数据库部署、权限修复/初始化、uuid/slug 回填、上传驱动初始化）、批量复制工具、API 测试集合、Mock 微信授权、SQL 兼容转换、项目改名等工具的说明统一维护在 [`tool/README.md`](./tool/README.md)。

## 更新日志

完整的版本修改记录已单独维护：见 [CHANGELOG.md](./CHANGELOG.md)。

## 许可证

MIT License
---
