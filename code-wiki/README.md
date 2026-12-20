# RskyCMS Code Wiki

> 这是 RskyCMS 内容管理系统的完整代码文档。本文档涵盖项目架构、模块设计、关键类与函数、依赖关系、运行方式等核心信息。

---

## 📑 文档导航

| 文档 | 说明 |
|------|------|
| [01-项目总览与快速开始](#-项目总览) | 项目介绍、技术栈、快速启动 |
| [02-系统架构设计](./docs/02-系统架构设计.md) | 前后端分离架构、模块分层、请求流转 |
| [03-后端核心模块](./docs/03-后端核心模块.md) | 控制器、服务层、模型、中间件详解 |
| [04-前端架构](./docs/04-前端架构.md) | 后台管理、前台展示、路由系统、状态管理 |
| [05-插件系统](./docs/05-插件系统.md) | 模块插件机制、自动路由、模块加载器 |
| [06-数据库设计](./docs/06-数据库设计.md) | 核心表结构、表关联、模块表设计 |
| [07-API 接口参考](./docs/07-API接口参考.md) | 接口规范、鉴权流程、完整 API 列表 |
| [08-安全机制](./docs/08-安全机制.md) | JWT、CSRF、限流、SQL 注入防护 |
| [09-部署与运行](./docs/09-部署与运行.md) | 环境要求、部署步骤、Nginx 配置 |
| [10-关键类与函数速查](./docs/10-关键类与函数速查.md) | 核心类、服务、中间件、前端工具速查 |
| [11-工程约束与待办](./docs/11-工程约束与待办.md) | 依赖升级约束、安全整改、工程质量建议 |

---

## 🏗️ 项目总览

### 什么是 RskyCMS

RskyCMS 是一个功能完善的**前后端分离**内容管理系统，采用**插件化架构**设计，支持灵活的模块安装与卸载。

### 核心特性

- ✅ **前后端分离**：后端 API + 前端 SPA，支持多种静态资源部署方式
- ✅ **插件化架构**：11 个独立模块（微信、广告、标签、友情链接、留言、内容、单页、万能API、代码生成器、小程序、订单）
- ✅ **自动路由**：基于反射的后端自动路由 + 基于文件系统的前端自动路由
- ✅ **多端支持**：后台管理、前台展示、Vue CDN 版、jQuery 版、微信端、小程序
- ✅ **安全加固**：JWT 认证、CSRF 防护、SQL 注入防护、XSS 防护、登录限流
- ✅ **微信生态**：微信公众号管理、粉丝管理、群发消息、自动回复、微信快捷登录
- ✅ **代码生成器**：可视化配置，自动生成 CRUD 代码和页面

### 技术栈

#### 后端（Backend）
| 技术 | 版本 | 用途 |
|------|------|------|
| PHP | 8.2+ | 编程语言 |
| ThinkPHP | 8.x | Web 框架 |
| MySQL | 5.7+ / 8.0+ | 关系型数据库 |
| Redis | 可选 | 缓存、Session |
| Firebase PHP-JWT | ^7.0 | JWT 认证 |
| Predis | ^3.4 | Redis 客户端 |

#### 后台管理（Admin）
| 技术 | 版本 | 用途 |
|------|------|------|
| Vue | 3.x | 渐进式框架 |
| Element Plus | latest | UI 组件库 |
| Vite | latest | 构建工具 |
| Pinia | latest | 状态管理 |
| Vue Router | 4.x | 路由管理 |
| Axios | latest | HTTP 客户端 |
| TypeScript | latest | 类型系统 |

#### 前台展示（Frontend）
| 技术 | 版本 | 用途 |
|------|------|------|
| Vue | 3.x | 渐进式框架 |
| Element Plus | latest | UI 组件库 |
| Vite | latest | 构建工具 |
| Pinia | latest | 状态管理 |
| Vue Router | 4.x | 路由管理 |
| Axios | latest | HTTP 客户端 |
| TypeScript | latest | 类型系统 |

#### 微信小程序（Miniprogram）
| 技术 | 用途 |
|------|------|
| Vue 3 | 页面框架 |
| uni-app 风格路由 | 跨端路由 |

### 项目版本

- 文档基线：v3.9.x（2026-12-19 校对；版本记录见 [CHANGELOG](../CHANGELOG.md)）
- 许可协议：MIT License

---

## 📁 目录结构

```
rsky-cms/
├── backend/                    # 后端项目（ThinkPHP 8.x）
│   ├── app/                    # 应用代码
│   │   ├── controller/         # 核心控制器（admin/index）
│   │   ├── model/              # 核心模型
│   │   ├── service/            # 核心服务层
│   │   ├── middleware/         # 核心中间件
│   │   ├── dto/                # 数据传输对象
│   │   ├── library/            # 通用类库
│   │   ├── command/            # CLI 命令
│   │   └── common.php          # 全局函数
│   ├── modules/                # 插件模块目录（11个独立模块）
│   │   ├── wechat/             # 微信管理模块
│   │   ├── content/            # 内容管理模块
│   │   ├── page/               # 单页管理模块
│   │   ├── advert/             # 广告管理模块
│   │   ├── tag/                # 标签管理模块
│   │   ├── friendlink/         # 友情链接模块
│   │   ├── guestbook/          # 留言管理模块
│   │   ├── codegen/            # 代码生成器模块
│   │   ├── customapi/          # 万能API接口模块
│   │   ├── miniapp/            # 小程序管理模块
│   │   └── .../                # 其他模块
│   ├── config/                 # 配置文件
│   ├── route/                  # 路由定义
│   ├── public/                 # 入口与静态资源
│   │   ├── index.php           # 应用入口
│   │   ├── admin/              # 后台 SPA 打包产物
│   │   ├── admin-cdn/          # 后台 Vue CDN 版
│   │   ├── admin-layui/        # 后台 Layui 版
│   │   ├── page/               # 前台 Vue CDN 版
│   │   ├── page-jquery/        # 前台 jQuery 版
│   │   ├── site/               # 原生模板渲染页
│   │   └── h5/                 # 微信端 H5
│   └── sql/                    # 数据库脚本
├── admin/                      # 后台管理前端（Vue 3 + Element Plus）
│   └── src/
│       ├── views/              # 页面组件
│       │   ├── modules/        # 模块页面（与后端插件对应）
│       │   └── Layout.vue      # 主布局
│       ├── router/             # 路由配置
│       ├── stores/             # Pinia 状态管理
│       ├── composables/        # 组合式函数
│       ├── components/         # 通用组件
│       └── utils/              # 工具函数
├── frontend/                   # 前台展示前端（Vue 3 + Element Plus）
│   └── src/
│       ├── views/              # 页面组件
│       │   ├── modules/        # 模块展示页面
│       │   └── Home.vue        # 首页
│       ├── router/             # 路由配置
│       ├── stores/             # Pinia 状态管理
│       └── utils/              # 工具函数
├── miniprogram/                # 微信小程序项目
│   └── src/
│       ├── pages/              # 小程序页面
│       └── components/         # 小程序组件
├── tool/dev-launcher/          # 开发管理器核心（交互式：启动/停止/安装依赖/升级/打包/备份/子站导航）
├── tool/tests/                 # 全量检查 full-check.ps1 + 文档/Skill 校验 check-docs.py
├── tool/start-dev/             # 跨平台开发启动脚本（start-dev.py / .bat / .sh，旧）
├── tool/build-deploy/          # 一键构建并部署到 backend/public
├── skills/                     # 项目开发 Skill 与专项实施文档（随仓库同步）
├── docs/                       # 项目主题文档（配置/数据库/缓存/功能特性/自动路由/审查报告）
├── code-wiki/                  # 代码级文档（本文档所在目录）
└── README.md                   # 项目说明
```

---

## 🚀 快速开始

### 环境要求

| 组件 | 最低版本 | 推荐版本 |
|------|---------|---------|
| PHP | 8.2 | 8.2+ |
| MySQL | 5.7 | 8.0 |
| Node.js | 22.22.2 | 22.22.2+ |
| NPM | 8 | 9+ |
| Composer | 2.0 | latest |

### 一键启动（推荐）

Windows 推荐直接双击项目根目录 `dev-manager.exe`（或 `start-all.vbs`）打开**开发管理器 GUI**：勾选服务后「启动选中」/「启动全部」，支持安装依赖、升级、打包、备份与子站导航（详见 [tool/dev-launcher/README.md](../tool/dev-launcher/README.md)）。

旧版跨平台启动脚本：

```bash
cd tool/start-dev
python start-dev.py
```

### 手动启动

**步骤 1：配置数据库**

```bash
# 导入数据库（完整初始化：建表 + 基础数据 + 菜单/权限）
mysql -u root -p < backend/sql/cms_rsky_cn.sql

# 复制并编辑环境配置
cd backend
cp .example.env .env
# 编辑 .env 配置数据库连接、JWT 密钥等（JWT_SECRET 至少 32 位）
```

**步骤 2：安装后端依赖**

```bash
cd backend
composer install
```

**步骤 3：安装前端依赖并启动**

```bash
# 后台管理
cd admin
npm install
npm run dev        # 开发模式，默认端口 5173

# 前台展示（新终端）
cd ../frontend
npm install
npm run dev        # 开发模式，默认端口 5174
```

**步骤 4：启动后端 API**

```bash
cd backend
php think run -p 8000    # 启动 PHP 内置服务器
```

### 访问地址

| 服务 | 地址 | 说明 |
|------|------|------|
| 后端 API | http://localhost:8000 | 所有 API 入口 |
| 后台管理开发 | http://localhost:5173 | Vue 3 + Element Plus |
| 前台展示开发 | http://localhost:5174 | Vue 3 + Element Plus |
| 后台（打包版） | http://localhost:8000/admin/ | 生产环境访问 |
| 前台（打包版） | http://localhost:8000/ | 生产环境访问 |
| 后台 API | http://localhost:8000/api/admin/v1 | 需 JWT 鉴权 |
| 前台 API | http://localhost:8000/api/v1 | 公开/登录接口 |

### 默认账号

- **管理员**：`admin`
- **密码**：`admin123`

> ⚠️ **安全提示**：首次登录后请立即修改管理员密码！

---

## 📚 详细文档

请继续阅读以下文档了解各模块详情：

1. **[系统架构设计](./docs/02-系统架构设计.md)** — 了解系统整体架构与请求流转
2. **[后端核心模块](./docs/03-后端核心模块.md)** — 后端架构、控制器、服务层详解
3. **[前端架构](./docs/04-前端架构.md)** — 后台管理和前台展示的前端架构
4. **[插件系统](./docs/05-插件系统.md)** — 如何开发和使用插件模块
5. **[数据库设计](./docs/06-数据库设计.md)** — 核心表结构与关联关系
6. **[API 接口参考](./docs/07-API接口参考.md)** — RESTful API 规范与完整调用示例
7. **[安全机制](./docs/08-安全机制.md)** — JWT、CSRF、限流等安全措施
8. **[部署与运行](./docs/09-部署与运行.md)** — 生产环境部署指南
9. **[关键类与函数速查](./docs/10-关键类与函数速查.md)** — 常用类与核心函数速查表
10. **[工程约束与待办](./docs/11-工程约束与待办.md)** — 依赖约束、安全整改、排期建议

---

## 🔧 开发规范

### 命名规范

| 类型 | 规范 | 示例 |
|------|------|------|
| 控制器 | `{模块名}Controller`，驼峰命名 | `WechatController`, `ContentController` |
| 模型 | `{模型名}`，与表名对应 | `Admin`, `User`, `Module` |
| 服务 | `{功能}Service`，大写开头 | `ModuleService`, `AuthService` |
| 中间件 | `{功能}`，简短描述 | `Auth`, `Csrf`, `ModuleCheck` |
| 路由方法 | `list`, `detail`, `add`, `edit`, `delete` | 自动路由映射 |
| 前端页面 | `{模块}{功能}.vue`，帕斯卡命名 | `ContentList.vue`, `WechatConfig.vue` |

### 目录约定

- 核心控制器位于 `backend/app/controller/{admin,index}/`
- 模块控制器位于 `backend/modules/{模块名}/backend/controller/`
- 后台页面位于 `admin/src/views/modules/{模块名}/`
- 前台页面位于 `frontend/src/views/modules/{模块名}/`
- 模块 SQL 安装脚本位于 `backend/modules/{模块名}/backend/sql/install.sql`

### Git 提交规范

```
feat:     新功能
fix:      修复 bug
docs:     文档更新
style:    代码格式调整（不影响功能）
refactor: 代码重构（非功能变更）
test:     测试相关
chore:    构建/工具链调整
```

---

## 📖 更多信息

- 项目 README：[README.md](../README.md)
- 部署文档：[DEPLOY.md](../DEPLOY.md)
- 开发文档：`code-wiki/` 目录下包含完整技术文档

---

*本文档最后更新：2026-12-19（v3.9.x 文档与 Skill 同步校对）*
