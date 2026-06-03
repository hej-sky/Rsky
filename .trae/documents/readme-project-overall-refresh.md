# 整体更新 readme 项目计划

## 概述

由于 RskyCMS 项目在重构后发生了大量变化（插件、目录结构、框架架构），需要对 `backend/public/readme` 中的项目介绍站点进行**整体重新生成**。所有 HTML 页面和 Markdown 文档都需要基于**当前最新**的项目状态重写。

## 当前 readme 项目结构

```
backend/public/readme/
├── index.html              # 首页（产品介绍）
├── about.html              # 综合介绍
├── admin.html              # Admin 子项目介绍
├── backend.html            # Backend 子项目介绍
├── frontend.html           # Frontend 子项目介绍
├── docs/
│   ├── guide.md/.html      # 综合使用指南
│   ├── backend.md/.html    # Backend 使用文档
│   ├── admin.md/.html      # Admin 使用文档
│   ├── frontend.md/.html   # Frontend 使用文档
│   └── tools.md/.html      # 工具集使用指南
├── assets/
│   ├── css/                # element-plus.css, highlight-github.min.css, style.css
│   └── js/                 # vue.global.js, element-plus.full.js, marked.min.js, highlight.*.js, icons-vue.js
```

## 重构前后的关键变化

### 一、目录结构变化

**重构前（旧 readme）**：
```
项目根/
├── backend/
├── frontend/   # 前台
├── admin/      # 后台
└── tool/       # 工具集
```

**重构后（当前）**：
```
项目根/
├── backend/                  # PHP 后端
│   ├── app/                  # 应用目录
│   ├── modules/              # 插件目录
│   │   ├── advert/           # 广告
│   │   ├── codegen/          # 代码生成器
│   │   ├── content/          # 内容
│   │   ├── customapi/        # 万能API
│   │   ├── friendlink/       # 友情链接
│   │   ├── guestbook/        # 留言板
│   │   ├── page/             # 单页
│   │   ├── tag/              # 标签
│   │   └── wechat/           # 微信
│   ├── public/               # 公共目录（入口）
│   │   ├── admin/            # 后台构建产物
│   │   ├── admin-cdn/        # 后台无构建版
│   │   ├── admin-layui/      # 后台 Layui 版
│   │   ├── app/              # 前台构建产物
│   │   ├── page/             # 前台无构建版
│   │   ├── page-jquery/      # 前台 jQuery 版
│   │   ├── h5/               # 微信H5
│   │   ├── readme/           # 项目介绍站（当前正在重构）
│   │   └── static/           # 静态资源
│   ├── route/                # 路由配置
│   └── config/               # 配置
├── admin/                    # 后台源码（Vue 3 + Vite + TS）
├── frontend/                 # 前台源码（Vue 3 + Vite + TS）
└── tool/                     # 工具集
    ├── rename_cms/           # CMS 名称批量替换
    ├── start-dev/            # 开发环境启动
    ├── build-deploy/         # 打包部署
    ├── mock-wechat/          # Mock 微信授权
    ├── phpunit-tests/        # 单元测试
    ├── api-tests/            # Postman 接口测试
    ├── api-docs/             # 接口文档
    ├── sql-converter/        # SQL 转换
    └── tests/                # 测试脚本
```

### 二、插件模块变化

**重构前（readme 提到的插件）**：
- wechat, advert, tag, friendlink, guestbook, content, page（7 个核心 + 提到 feedback、survey 但未实现）

**重构后（当前真实模块）**：
- wechat, advert, tag, friendlink, guestbook, content, page, **codegen, customapi**（共 9 个模块）

新增了两个非常重要的模块：
- **codegen**：代码生成器（基于数据库表一键生成完整 CRUD 模块，含前后端代码）
- **customapi**：万能 API（通过 SQL 规则自定义 API 端点，零代码对外提供数据接口）

### 三、静态资源方案变化

**重构前（readme 提到 7 种方案）**：
- 后台：admin、admin-cdn、admin-layui
- 前台：app、page、page-jquery、wechat

**重构后（实际 7 种 + h5）**：
- 后台：admin、admin-cdn、admin-layui
- 前台：app、page、page-jquery
- 移动：h5（独立微信H5）
- 当前 `wechat` 静态资源目录已**不存在**（被 h5 替代）

### 四、技术栈与版本要求变化

- PHP 版本要求从 8.0+ 升级为 **8.2+**（PHP 8.0/8.1 不再支持）
- 路由前缀环境变量化（`ROUTE_PREFIX_ADMIN`、`ROUTE_PREFIX_FRONT`）
- 新增 JWT 认证 + 登录保护（5次失败锁定 900 秒）
- 新增自定义 API 输出规则系统（`api_rules`）
- 新增内容访问权限控制（`content_access`）
- 新增内容权限中间件（`ContentAccessCheck`）

### 五、新增内容

- 内容访问权限控制（content-access）
- 通用模块配置（`ModuleConfigTrait`）
- 自定义 API 规则系统
- 代码生成器（含前后端代码生成、字段注入）
- 万能 API 规则（SQL 模板、字段配置、缓存、权限验证）
- 会员组管理（user-group）
- 测试系统（PHPUnit + 自定义测试脚本）

## 实施方案

### 1. 顶层 HTML 页面重写（5 个）

#### 1.1 index.html — 首页
- 顶部 Hero：项目名 + 副标题 + 快速开始按钮
- 核心特性（4-6 张卡片）
- **9 个插件模块**介绍（新增 codegen、customapi）
- **7 种前端方案**对比（admin / admin-cdn / admin-layui / app / page / page-jquery / h5）
- 三大子项目卡片（Backend / Admin / Frontend）
- 技术栈标签
- 快速开始（3 步：composer install → 配置 .env → 启动）
- Footer

#### 1.2 about.html — 综合介绍
- 项目定位与目标
- 整体架构图（Backend/Admin/Frontend + 6 种静态资源方案）
- **9 个插件模块**详细列表
- 核心特性详解
- 前后端分离静态资源方案对比表
- UI 主题支持
- 部署架构说明
- 跨平台支持（Windows/Linux/macOS）
- PHP 8.2+ 版本要求说明
- 安全特性

#### 1.3 backend.html — Backend 介绍
- 项目概述（ThinkPHP 8 + PHP 8.2+）
- 技术栈表
- 核心特性卡片
- 9 个插件模块列表
- 路由系统（手动 + 自动）
- 中间件列表
- API 设计风格
- 数据库迁移机制
- JWT 认证机制
- 性能优化建议

#### 1.4 admin.html — Admin 介绍
- 项目概述
- 技术栈
- 三种后台方案对比（admin / admin-cdn / admin-layui）
- 核心功能模块
- 自动路由生成
- 权限管理（RBAC）
- 主题系统
- 演示截图区

#### 1.5 frontend.html — Frontend 介绍
- 项目概述
- 技术栈
- 用户功能
- 内容展示功能
- 四种前台方案对比（app / page / page-jquery / h5）
- 自动路由生成
- 多模块展示

### 2. docs/ 文档重写（5 对 MD+HTML）

#### 2.1 guide.md/.html — 综合使用指南
- 项目概述
- **真实**的完整部署流程（基于当前目录结构）
  - 环境准备：PHP 8.2+、MySQL 5.7+、Node.js 18+、Composer 2.0+
  - 后端部署：cd backend → composer install → 复制 .env.production 为 .env → 修改配置 → 数据库初始化 → 启动 php think run
  - 前台部署：cd frontend → npm install → 配置 .env → npm run dev（开发）→ npm run build（生产）
  - 后台部署：cd admin → 同上
- 静态资源方案（直接用 backend/public/admin、backend/public/app、backend/public/page 等构建产物或 CDN 版）
- Nginx 配置示例（**4 个独立 server 块**：api、admin、frontend、page）
- 生产环境优化
- 数据库迁移
- 常用命令汇总

#### 2.2 backend.md/.html — Backend 使用文档
- 环境要求（PHP 8.2+）
- 安装部署
- 数据库配置
- 插件模块安装
- 路由系统
- 中间件
- 9 个插件模块的开发指南
- JWT 配置
- CORS 配置
- 缓存管理
- 调试与日志

#### 2.3 admin.md/.html — Admin 使用文档
- 环境要求
- 三种方案选择（admin / admin-cdn / admin-layui）
- 安装依赖
- 配置 API 地址
- 目录结构
- 自动路由机制
- 状态管理
- API 封装
- 权限管理
- 主题系统
- 构建与部署

#### 2.4 frontend.md/.html — Frontend 使用文档
- 环境要求
- 四种方案选择（app / page / page-jquery / h5）
- 安装依赖
- 配置 API 地址
- 目录结构
- 自动路由机制
- 用户中心
- 内容展示
- 搜索与筛选
- 多端适配
- 构建与部署

#### 2.5 tools.md/.html — 工具集使用文档
- **8 个工具**（与 tool/ 目录实际一致）：
  1. **rename_cms**：CMS 名称批量替换（Python + Bat）
  2. **start-dev**：开发环境一键启动（Bat + Python + Shell）
  3. **build-deploy**：前端打包部署（PowerShell）
  4. **mock-wechat**：Mock 微信授权测试
  5. **phpunit-tests**：PHPUnit 单元测试
  6. **api-tests**：Postman 接口测试集合
  7. **api-docs**：API 文档生成工具
  8. **sql-converter**：MySQL 5.7 → 5.5 SQL 格式转换
  9. **tests**：全量检查脚本（PowerShell）

### 3. assets 资源

保持现有的 assets 资源（vue.global.js、element-plus.full.js、icons-vue.js、marked.min.js、highlight 套件），无需重新打包。

### 4. 复用现有 UI 模式

- 头部导航 + 移动端汉堡菜单
- Hero 区域
- Section + Container 布局
- el-card / el-table / el-tag / el-tabs 组件
- Project Card + Feature Card
- Footer with 链接

## 关键设计决策

1. **基础信息保持**：保持 MIT 协议、版权、GitHub/Gitee 链接等基础信息
2. **强调 PHP 8.2+**：项目最低版本要求已升级
3. **明确 9 个插件模块**：新增 codegen、customapi 详细介绍
4. **真实目录结构**：基于 backend/public 实际目录写文档
5. **真实工具集**：基于 tool/ 实际子目录写文档
6. **真实 API 前缀**：使用 `api/admin/v1` 和 `api/v1`
7. **CSS/JS 资源复用**：不重新打包，复用现有 assets
8. **中文为主**：所有内容使用中文（与项目其他文档一致）

## 验证步骤

1. 通过浏览器打开 `http://localhost:8000/readme/index.html`
2. 逐页检查：首页 → 综合介绍 → Backend → Admin → Frontend → 文档
3. 检查所有内部链接是否有效
4. 检查代码高亮、表格、卡片等 UI 组件是否正常显示
5. 检查响应式布局（移动端适配）
