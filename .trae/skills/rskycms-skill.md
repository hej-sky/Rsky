---
name: "rskycms-skill"
description: "RskyCMS 项目开发规则和技能指南。Invoke when working on RskyCMS project, developing plugins, modifying routes, or following project conventions."
---

# RskyCMS 项目开发规则

## 项目概述

RskyCMS 是一个功能完善的内容管理系统，采用前后端分离架构，支持插件化扩展。

**技术栈**：
- 后端：**PHP 8.2+（强制要求，PHP 8.0/8.1 不再受支持）** + ThinkPHP 8.x + MySQL 5.7+
- 后台管理：Vite + Vue 3 + TypeScript + Element Plus + Pinia + Vue Router
- 前台展示：Vite + Vue 3 + Element Plus + 自动路由系统

> **PHP 8.2 兼容性约束**（已审计）：
> - 所有控制器类必须显式声明属性，禁止使用动态属性（PHP 8.2 已废弃 `Creation of dynamic property`）
> - 推荐使用联合类型（如 `int|string`）和 readonly 修饰符
> - 三元表达式避免出现两分支返回相同值的"恒真"模式（无意义且易被静态分析告警）
> - `app\BaseController` 已使用 `#[AllowDynamicProperties]` 特性作为临时兜底，子类应逐步显式声明属性

### PHP 8.2 升级路径

对于需要从 PHP 8.0/8.1 升级到 8.2+ 的部署环境：

| 操作系统 | 升级命令 |
|----------|---------|
| **CentOS / RHEL** | `yum install epel-release yum-utils && yum install http://rpms.remirepo.net/enterprise/remi-release-7.rpm && yum-config-manager --enable remi-php82 && yum update php*` |
| **Ubuntu / Debian** | `add-apt-repository ppa:ondrej/php && apt update && apt install php8.2 php8.2-{cli,fpm,mysql,xml,mbstring,curl,gd,bcmath,zip}` |
| **宝塔面板** | 软件商店 → PHP 8.2 → 一键安装，切换默认版本 |
| **1Panel** | 应用商店 → PHP 8.2 → 安装并设为默认 |
| **Docker** | 基础镜像改为 `php:8.2-fpm-alpine` 或 `php:8.2-cli` |

**升级后必须执行**：
```bash
# 1. 验证 PHP 版本
php -v   # 应显示 PHP 8.2.x 或更高

# 2. 重新生成 Composer 自动加载
cd backend
composer dump-autoload

# 3. 清理 ThinkPHP 运行时缓存
Remove-Item -Recurse -Force runtime  # Windows
# 或：rm -rf runtime                    # Linux/macOS

# 4. 运行 PHP 8.2 兼容性测试
./vendor/bin/phpunit tests/PhpVersionTest.php
```

### PHP 8.2 + PHPUnit ^11.0 配套锁定

`backend/composer.json` 中版本约束（**严禁修改**）：

| 依赖 | 约束 | 原因 |
|------|------|------|
| `php` | `>=8.2.0` | 项目最低 PHP 版本 |
| `phpunit/phpunit` | `^11.0` | PHPUnit 12 要求 PHP 8.4+，与项目最低 8.2 冲突；^11.0 兼容 8.2+ |

**升级 PHPUnit 后的验证流程**：
```bash
# 1. 重新解析依赖（保留现有 vendor 缓存）
cd backend
composer update --no-interaction

# 2. 确认 PHPUnit 已降级/升级到 ^11.0 系列
./vendor/bin/phpunit --version
# 期望输出: PHPUnit 11.5.x ...

# 3. 运行完整测试套件
./vendor/bin/phpunit --testdox
# 期望: Tests: 113+, Assertions: 180+, 0 failures, 0 errors
```

**PHPUnit 与 PHP 版本兼容矩阵**（关键）：

| PHPUnit 版本 | 最低 PHP | 适用本项目？ |
|--------------|---------|------------|
| 10.x | 8.1 | 否（项目 8.2+ 仍可，但官方已不再为 ^10 推主线） |
| 11.x | 8.2 | **是**（当前锁定） |
| 12.x | 8.4 | 否（与项目最低 8.2 冲突） |

**常见错误与处理**：

| 报错 | 原因 | 修复 |
|------|------|------|
| `This version of PHPUnit requires PHP >= 8.4.1` | composer 解析到了 PHPUnit 12 | 修改 composer.json 中 `phpunit/phpunit` 为 `^11.0` 后重跑 `composer update` |
| `Class "AllowDynamicProperties" not found` | 命名空间下未用 `use \AllowDynamicProperties;` | 在 BaseController 顶部添加 `use \AllowDynamicProperties;` + `#[AllowDynamicProperties]` |
| `Creation of dynamic property ... is deprecated` | PHP 8.2 动态属性废弃 | 显式声明所有属性类型；或保留 `#[AllowDynamicProperties]` 临时兜底 |

**项目结构**：
```
RskyCMS/
├── backend/           # ThinkPHP 8.x 后端
│   ├── app/           # 应用代码
│   ├── config/        # 配置文件
│   ├── route/         # 路由定义
│   ├── modules/        # 插件模块（7个）
│   │   ├── advert/      # 广告管理插件
│   │   ├── content/     # 内容管理插件
│   │   ├── friendlink/  # 友情链接插件
│   │   ├── guestbook/   # 留言管理插件
│   │   ├── page/        # 单页管理插件
│   │   ├── tag/         # 标签管理插件
│   │   └── wechat/      # 微信管理插件
│   ├── sql/           # 数据库脚本
│   │   ├── init.sql   # 初始化 SQL
│   │   └── cms_rsky_cn.sql # 完整数据库备份
│   └── public/        # 入口目录
│       ├── admin/       # admin 构建产物部署目录
│       ├── app/         # 前台构建产物部署目录
│       ├── page/        # 前台页面（Vue CDN 版）
│       ├── page-jquery/ # 前台页面（jQuery 版）
│       ├── h5/          # 移动端 H5 页面
│       └── admin-cdn/   # CDN 版管理后台
├── admin/             # Vue 3 + Element Plus 后台管理前端
├── frontend/          # Vue 3 + Element Plus 前台展示前端
└── README.md          # 项目说明文档
```

## 自动路由系统

项目采用**混合路由模式**：手动路由 + 自动路由。

### 前端自动路由

**工作原理**：基于 Vite `import.meta.glob` 扫描 `.vue` 文件，按照文件命名约定自动生成路由。

**admin 后台**：
- 扫描目录：`admin/src/views/modules/`
- 文件命名：`{模块名Pascal}{功能}.vue`
- 生成路由：`/module/{模块代码}/{功能路径}`

**frontend 前台**：
- 扫描目录：`frontend/src/views/modules/`
- 文件命名：`{模块名Pascal}{功能}.vue`
- 生成路由：`/module/{模块代码}/{功能路径}`

**命名示例**：
- `ContentList.vue` -> `/module/content/list`
- `ContentDetail.vue` -> `/module/content/detail/:id`
- `ContentConfig.vue` -> `/module/content/config`

**特殊映射**：
不符合命名规范的组件需要在 `auto-routes.ts` 的 `SPECIAL_ROUTE_MAPPINGS` 中配置。

**共享组件**：
放在根目录的共享组件（如 `ModuleConfig.vue`）需要手动注册路由。

**文件位置**：
- `admin/src/router/auto-routes.ts` - 后台自动路由生成器
- `admin/src/router/index.ts` - 后台路由入口（含手动路由和共享组件路由）
- `frontend/src/router/auto-routes.ts` - 前台自动路由生成器
- `frontend/src/router/index.ts` - 前台路由入口

### 后端自动路由

**工作原理**：基于 PHP ReflectionClass 反射机制扫描控制器类和方法，按照方法命名约定自动生成路由。

**方法命名规范**：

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
- `backend/app/service/AutoRouteService.php` - 自动路由服务类
- `backend/app/library/RouteHelper.php` - 路由配置助手类
- `backend/route/app.php` - 后端路由配置（混合模式）

**路由缓存**：
生产环境启用路由缓存（有效期24小时），开发环境可关闭缓存。

## 后端开发规范 (ThinkPHP 8.x)

### 1. 目录结构

```
backend/
├── app/
│   ├── controller/    # 控制器（admin/、index/ 子目录）
│   ├── model/         # 模型
│   ├── middleware/    # 中间件（Auth、Cors、ModuleCheck）
│   ├── service/       # 服务层（ModuleService、ModuleLoader、AutoRouteService）
│   ├── library/       # 助手类（RouteHelper）
│   ├── command/       # 命令行
│   ├── BaseController.php
│   └── ExceptionHandle.php
├── config/            # 配置文件（含 route-prefix.php、cors.php）
├── route/             # 路由定义（app.php）
├── modules/           # 插件模块（7个）
├── sql/               # 数据库脚本
├── public/            # 入口目录
└── extend/            # 扩展类库
```

### 2. 控制器规范

- 所有控制器继承 `app\controller\BaseController`
- 控制器命名：首字母大写 + Controller 后缀（如：`AdminController`）
- 标准 CRUD 方法：`list`, `detail`, `add`, `edit`, `delete`
- 模块配置方法：`getConfig`, `saveConfig`
- 统一使用 JSON 响应格式

### 3. 路由规范

- 路由定义在 `route/app.php`
- 采用混合模式：手动路由 + 自动路由
- 路由前缀：
  - 前台 API：`api/v1`（环境变量 `ROUTE_PREFIX_FRONTEND`）
  - 后台 API：`api/admin/v1`（环境变量 `ROUTE_PREFIX_ADMIN`）
- 模块配置接口：每个模块实现 `getConfig()` 和 `saveConfig()` 方法
- 通用模块配置接口：
  - `GET  api/admin/v1/module/config/:code` - 读取 `modules/{code}/module.json`
  - `POST api/admin/v1/module/config/:code` - 写入 `modules/{code}/module.json`

### 4. 中间件

| 中间件 | 位置 | 说明 |
|--------|------|------|
| Auth | `app/middleware/Auth.php` | JWT 认证中间件 |
| Cors | `app/middleware/Cors.php` | 跨域处理中间件 |
| ModuleCheck | `app/middleware/ModuleCheck.php` | 模块启用检查中间件 |
| WechatApiCheck | `modules/wechat/middleware/WechatApiCheck.php` | 微信 API 配置检查中间件 |

### 5. 服务层

| 服务 | 位置 | 说明 |
|------|------|------|
| ModuleService | `app/service/ModuleService.php` | 模块管理服务 |
| ModuleLoader | `app/service/ModuleLoader.php` | 模块加载服务 |
| AutoRouteService | `app/service/AutoRouteService.php` | 自动路由服务 |

## 主题系统与UI架构

### 主题系统

后台管理采用 CSS 变量驱动的主题系统，支持 8 套预设主题和明暗模式切换。

**核心文件**：
- `admin/src/theme/index.ts` - 主题定义与应用引擎
- `admin/src/stores/settings.ts` - 用户偏好设置 Store（Pinia）

**预设主题**：

| 主题名 | 标签 | 模式 | 主色 |
|--------|------|------|------|
| default | 默认蓝紫 | light | #667eea |
| tech-blue | 科技蓝 | light | #409eff |
| fresh-green | 清新绿 | light | #67c23a |
| warm-orange | 活力橙 | light | #e6a23c |
| elegant-red | 中国红 | light | #f56c6c |
| dark | 暗黑模式 | dark | #667eea |
| dark-blue | 深蓝暗黑 | dark | #409eff |
| dark-green | 深绿暗黑 | dark | #67c23a |

**CSS 变量命名规范**：
所有主题色通过 `--rs-*` 前缀的 CSS 变量控制，切换主题即时生效：

| 变量 | 用途 |
|------|------|
| `--rs-primary` | 主题色 |
| `--rs-primary-light` | 主题色浅色（透明度） |
| `--rs-primary-dark` | 主题色深色 |
| `--rs-sidebar-bg` | 侧边栏背景色 |
| `--rs-sidebar-text` | 侧边栏文字色 |
| `--rs-sidebar-active-bg` | 侧边栏激活项背景色 |
| `--rs-sidebar-active-text` | 侧边栏激活项文字色 |
| `--rs-sidebar-hover-bg` | 侧边栏悬停背景色 |
| `--rs-header-bg` | 顶部导航栏背景色 |
| `--rs-header-text` | 顶部导航栏文字色 |
| `--rs-main-bg` | 主内容区背景色 |
| `--rs-card-bg` | 卡片背景色 |
| `--rs-text-primary` | 主要文字色 |
| `--rs-text-regular` | 常规文字色 |
| `--rs-text-secondary` | 次要文字色 |
| `--rs-text-placeholder` | 占位文字色 |
| `--rs-border` | 边框色 |
| `--rs-border-light` | 浅色边框 |
| `--rs-shadow` | 阴影色 |
| `--rs-dialog-header-bg` | 对话框头部背景（支持渐变） |
| `--rs-dialog-header-text` | 对话框头部文字色 |

**暗黑模式**：
通过 `html.dark` 类名切换，同时覆盖 Element Plus 的暗黑模式 CSS 变量（`--el-bg-color`、`--el-text-color-*`、`--el-border-color-*` 等）。

**用户偏好持久化**：
用户设置（主题、侧边栏状态、布局模式等）自动保存到 `localStorage`，键名为 `rskycms_settings`。

### 响应式设计

后台管理支持完整的响应式适配，断点如下：

| 断点 | 宽度范围 | 布局策略 |
|------|---------|---------|
| 大屏桌面 | ≥1200px | 完整布局，侧边栏常驻 |
| 中屏 | 992px-1199px | 缩小间距，侧边栏常驻 |
| 平板 | 768px-991px | 侧边栏默认折叠，隐藏文字标签 |
| 移动端 | <768px | 侧边栏改为抽屉式弹出，隐藏面包屑，简化头部 |

**移动端关键实现**：
- 侧边栏使用 `position: fixed` + `transform: translateX(-100%)` 实现抽屉效果
- 半透明遮罩层覆盖主内容区
- `isMobile` 状态通过 `window.innerWidth < 768` 检测，监听 `resize` 事件动态更新
- 小屏幕下隐藏文字标签（`.hide-on-mobile` 类）
- 对话框在移动端自适应宽度（92%/96%）
- 分页组件自动换行居中

### 全局功能组件

| 组件 | 文件 | 功能 |
|------|------|------|
| ThemeSwitcher | `components/ThemeSwitcher.vue` | 明暗模式切换 + 主题色选择面板 |
| GlobalSearch | `components/GlobalSearch.vue` | Ctrl+K 全局搜索菜单和页面 |
| NotificationCenter | `components/NotificationCenter.vue` | 通知消息列表 + 未读标记 |
| FullscreenToggle | `components/FullscreenToggle.vue` | 全屏/退出全屏切换 |
| Tabs | `components/Tabs.vue` | 多标签页管理（关闭/关闭其他/关闭全部） |
| ErrorPage | `views/ErrorPage.vue` | 404/500 统一错误页面 |

### 登录页面设计

采用左右分栏布局：
- **左侧品牌展示区**：深色渐变背景 + 网格纹理 + 流动光球动画 + 产品特性卡片
- **右侧登录表单区**：纯白背景 + 圆角输入框 + 聚焦光晕效果
- **移动端**（≤768px）：隐藏左侧品牌区，右侧全屏显示 + 顶部小 Logo

### 性能优化

- **菜单数据缓存**：菜单树缓存到 `sessionStorage`（键名 `rskycms_menu_tree`），避免重复请求
- **图标按需引用**：移除全局 `app.component()` 批量注册图标，改为组件内按需 import
- **路由懒加载**：所有页面组件使用 `() => import()` 动态导入
- **图标缓存**：Layout 中使用 `Map` 缓存已解析的图标组件引用

## 前端开发规范 (Vue 3 + TypeScript)

### 1. 目录结构 (admin/)

```
admin/
├── src/
│   ├── components/     # 组件
│   │   ├── Tabs.vue          # 标签页管理
│   │   ├── ThemeSwitcher.vue # 主题切换器
│   │   ├── GlobalSearch.vue  # 全局搜索
│   │   ├── NotificationCenter.vue # 通知中心
│   │   └── FullscreenToggle.vue   # 全屏切换
│   ├── composables/    # 组合式函数
│   ├── config/         # 前端配置
│   ├── constants/      # 常量定义
│   ├── theme/          # 主题系统
│   │   └── index.ts          # 主题定义 + CSS变量应用引擎
│   ├── views/          # 页面
│   │   ├── Layout.vue        # 主布局（响应式 + 主题感知）
│   │   ├── Login.vue         # 登录页（左右分栏）
│   │   ├── Dashboard.vue     # 仪表盘（响应式网格）
│   │   ├── ErrorPage.vue     # 错误页面（404/500）
│   │   └── modules/          # 模块页面（自动生成路由）
│   ├── router/         # 路由
│   │   ├── auto-routes.ts    # 自动路由生成器
│   │   └── index.ts          # 路由配置入口（含404/500路由）
│   ├── stores/         # Pinia 状态管理
│   │   ├── user.ts           # 用户状态
│   │   ├── settings.ts       # 偏好设置（主题/布局/侧边栏）
│   │   └── index.ts          # Store 入口
│   ├── types/          # TypeScript 类型定义
│   └── utils/          # 工具函数
└── ...
```

### 2. Vue 组件规范

- 使用 `<script setup lang="ts">` 语法
- 组件文件：PascalCase 命名（如：`AdminList.vue`）
- 模块页面放在 `views/modules/{模块代码}/` 目录下
- 遵循命名规范：`{模块名Pascal}{功能}.vue`

### 3. 路由规范

- 采用混合模式：手动路由 + 自动路由
- 自动路由通过 `import.meta.glob` 扫描生成
- 共享组件路由（如 `ModuleConfig.vue`）需要手动注册
- 路由守卫处理权限验证

## 插件模块开发规范

### 1. 模块目录结构

```
modules/{code}/
├── backend/
│   ├── controller/          # 控制器目录
│   ├── model/               # 模型目录
│   ├── service/             # 服务层目录（可选）
│   ├── middleware/          # 中间件目录（可选）
│   ├── command/             # 命令行目录（可选）
│   └── sql/
│       ├── install.sql      # 安装SQL
│       └── uninstall.sql    # 卸载SQL
├── sql/                     # 模块注册SQL（可选）
│   └── register.sql         # 模块菜单注册、权限初始化等SQL
├── module.json              # 模块配置文件
└── README.md                # 模块说明文档
```

### 2. 新增模块步骤

**后端**：
1. 在 `backend/modules/` 创建模块目录
2. 编写 `module.json` 配置文件
3. 创建数据库脚本（`install.sql`、`uninstall.sql`）
4. 实现后端代码（controller、model）
5. 控制器添加 `getConfig()` 和 `saveConfig()` 方法
6. 路由自动注册（无需手动添加）

**前端**：
1. 在 `admin/src/views/modules/` 创建模块文件夹
2. 在模块文件夹中新建 `.vue` 页面组件
3. 遵循命名规范：`{模块名Pascal}{功能}.vue`
4. 路由自动生成并注册

**如有特殊组件命名**：
在 `admin/src/router/auto-routes.ts` 的 `SPECIAL_ROUTE_MAPPINGS` 中添加映射。

### 3. module.json 配置

```json
{
  "code": "{code}",
  "name": "{模块名称}",
  "description": "{模块描述}",
  "version": "1.0.0",
  "author": "RskyCMS",
  "icon": "{Element Plus图标名}",
  "is_system": false,
  "sort": 10,
  "dependencies": [],
  "config": {
    "frontend_domain": "http://localhost:5174",
    "detail_path": "/{code}/show/"
  },
  "menus": [
    {
      "name": "模块配置",
      "path": "/module/{code}/config-base",
      "component": "ModuleConfig"
    },
    {
      "name": "列表管理",
      "path": "/module/{code}/list",
      "component": "{Code}List",
      "sort": 1
    }
  ]
}
```

### 4. 内置模块（8个）

| 模块代码 | 模块名称 | 说明 |
|---------|---------|------|
| codegen | 代码生成器 | 可视化配置自动生成CRUD代码和页面，零侵入安装卸载 |
| wechat | 微信管理 | 微信公众号管理（自动回复、粉丝管理、群发消息、素材管理、菜单管理） |
| advert | 广告管理 | 广告位管理、广告投放 |
| content | 内容管理 | 分类管理、内容管理 |
| page | 单页管理 | 单页创建、内容管理 |
| tag | 标签管理 | 内容标签关联、标签地图 |
| friendlink | 友情链接 | 分类管理、链接管理 |
| guestbook | 留言管理 | 前台留言提交、后台审核回复 |

## 数据库设计规范

### 1. 命名规范

- 表名：小写，下划线分隔（如：`admin`, `user_profile`）
- 字段名：小写，下划线分隔（如：`user_name`, `create_time`）
- 主键：`id`（自增 INT）
- 时间字段：`create_time`, `update_time`（DATETIME）
- 状态字段：`status`（TINYINT，1启用/0禁用）
- 字符集：utf8mb4

### 2. UUID + Slug 防爬取机制

内容管理、单页、问卷调查、信息反馈等模块使用自增 ID 作为主键，为防止顺序遍历爬取数据，引入 UUID + Slug 双字段机制。

**适用模块**：

| 模块 | 数据表 | uuid 字段 | slug 字段 |
|------|--------|-----------|-----------|
| 内容管理 | `content` | ✅ | ✅ |
| 单页模块 | `page` | ✅ | ✅ |

**字段说明**：

| 字段 | 类型 | 说明 | 用途 |
|------|------|------|------|
| `uuid` | CHAR(32) | 全局唯一标识（32位无横杠hex） | 内部数据关联、数据迁移、防枚举 |
| `slug` | VARCHAR(8) | 8位短哈希 | 对外分享链接，URL友好 |

**生成逻辑**（模型 `onBeforeInsert` 事件自动生成）：

```php
protected static function onBeforeInsert($model)
{
    $uuid = bin2hex(random_bytes(16));  // 32位随机hex
    $model->uuid = $uuid;
    $model->slug = substr(md5($uuid), 0, 8); // 取前8位作为短码
}
```

**查询方式**：

```php
// 按 ID 查询（向后兼容）
Content::where('id', 1)->find();

// 按 slug 查询（对外分享链接）
Content::where('slug', 'a3f7b1c2')->find();

// 按 uuid 查询（内部关联）
Content::where('uuid', 'a3f7b1c2d3e4f5a6b7c8d9e0f1a2b3c4')->find();
```

**数据库迁移**：
- 已有数据库执行：`sql/migrate_add_uuid_slug.sql`
- 历史数据刷入：`php script/backfill_uuid_slug.php`

### 3. 密码管理

**管理员密码管理**：

| 功能 | 接口 | 权限 | 说明 |
|------|------|------|------|
| 修改自身密码 | `POST admin/password` | 所有管理员 | 需验证旧密码 |
| 修改其他管理员密码 | `POST admin/changePassword/:id` | 仅超级管理员(id=1) | 设置新密码 |
| 重置其他管理员密码 | `POST admin/resetPassword/:id` | 仅超级管理员(id=1) | 生成8位随机密码并返回 |

**会员密码管理**：

| 功能 | 接口 | 权限 | 说明 |
|------|------|------|------|
| 修改会员密码 | `POST user/changePassword/:id` | 管理员 | 设置新密码 |
| 重置会员密码 | `POST user/resetPassword/:id` | 管理员 | 生成8位随机密码并返回 |
| 前台修改密码 | `POST /api/v1/user/changePassword` | 登录用户 | 必须验证旧密码 |

**密码加密方案**：
- 存储使用 `password_hash($password, PASSWORD_DEFAULT)` (bcrypt)
- 验证使用 `password_verify($password, $hash)`
- 模型 Mutator `setPasswordAttr` 使用 `password_get_info()` 防止重复哈希
- 新增管理员/会员时必须手动调用 `password_hash()` 后再写入数据库

**前端请求认证**：
- `frontend/src/utils/request.ts` — 请求拦截器自动携带 `Authorization: Bearer <token>`
- 401 响应自动清除本地状态并跳转登录页
- `backend/public/page/js/api.js` — Vue CDN 版已内置 token 携带
- `backend/public/page-jquery/js/ajax.js` — jQuery 版已内置 token 携带

### 4. 核心表结构

- `admin`：管理员表
- `role`：角色表
- `menu`：后台菜单表
- `user`：用户表
- `config`：配置表
- `module`：模块表
- `content`：内容表
- `category`：分类表
- 各模块专用表（如 `advert`, `wechat_user` 等）

## 代码注释规范（强制要求）

### 核心原则

**新增、修改、优化代码时必须添加中文注释，严禁移除已有注释。**

### 注释语言

- **所有注释必须使用中文**，禁止使用英文注释
- 注释语言与用户沟通语言保持一致

### 类级注释

- 每个类上方必须有中文功能说明，描述类的职责和核心特性
- 说明类的继承关系和主要依赖

```php
/**
 * 前台用户控制器
 * 
 * 负责用户注册、登录、信息修改、密码管理等操作
 * 内置暴力破解防护机制（登录失败次数限制）
 */
class UserController extends BaseController
```

### 方法级注释

- 每个方法上方必须有中文注释
- 说明方法功能、参数含义（类型）、返回值

```php
/**
 * 检查登录尝试次数，防止暴力破解
 * 
 * 根据账号和IP组合生成缓存键，检查是否超过最大失败次数
 * 如果已锁定，返回剩余锁定时间
 * 
 * @param string $account 登录账号（用户名/邮箱/手机号）
 * @return array 包含 allowed(是否允许登录)、message(提示信息)、remaining(剩余时间)
 */
protected function checkLoginAttempts(string $account): array
```

### 行内注释

- 对复杂逻辑行，在右侧或上方添加中文解释
- 注释说明"为什么"而不是"做了什么"
- 关键安全逻辑必须添加注释说明原因

```php
// 使用 md5 组合账号和IP，防止攻击者切换IP绕过限制
$cacheKey = 'user_login_attempts:' . md5($account . '_' . request()->ip());

// 账号不存在时统一返回"账号或密码错误"，防止通过响应差异枚举有效账号
if (!$user) {
    $this->recordFailedAttempt($account);
    return $this->error('账号或密码错误');
}
```

### 测试代码注释

- 每个测试类上方说明测试目标模块
- 每个测试方法上方说明测试意图
- 每个测试分组添加区域说明注释
- 关键断言行添加注释说明为什么这样断言

### 禁止移除注释

- **任何情况下不得移除已有注释**
- 即使注释内容已不适用，也应修改而非删除
- 重构代码时保留并更新相关注释
- 代码审查时检查注释完整性

### 注释检查清单

在提交代码前，确认以下检查项：

1. 新增的类是否有中文功能说明？
2. 新增的方法是否有中文注释（功能、参数、返回值）？
3. 修改的代码是否同步更新了相关注释？
4. 关键安全逻辑是否有注释说明原因？
5. 是否移除了任何已有注释？（严禁）
6. 测试代码是否有中文注释说明测试意图？

## 开发流程

1. 分析需求，确定需要修改的文件
2. 遵循现有代码风格和架构模式
3. 修改后端 API（如需）
4. 实现前端页面（如需）
5. 测试功能完整性
6. 检查代码是否符合规范
7. 完成开发

## 常见任务处理

### 新增管理页面
1. 创建后端 Controller、Model
2. 控制器添加 `getConfig()` 和 `saveConfig()` 方法（如果需要配置页）
3. 路由自动注册（无需手动添加）
4. 创建 admin 前端 Vue 页面（遵循命名规范）
5. 添加菜单配置

### 新增模块
1. 在 `backend/modules/` 创建模块目录
2. 编写 module.json
3. 创建数据库脚本
4. 实现后端代码（controller、model）
5. 控制器添加 `getConfig()` 和 `saveConfig()` 方法
6. 在 `admin/src/views/modules/` 创建前端页面
7. 遵循命名规范，路由自动生成

### 添加共享组件路由
1. 组件放在 `admin/src/views/modules/` 根目录
2. 在 `admin/src/router/index.ts` 的"共享组件路由"区域手动注册

## 注意事项

1. **安全第一**：不要在代码中泄露敏感信息（密码、密钥等）
2. **兼容性**：保持 API 向后兼容
3. **性能**：注意 N+1 查询问题，合理使用关联预加载
4. **错误处理**：合理处理异常，提供友好的错误提示
5. **代码复用**：提取公共组件和函数，避免重复代码
6. **文档**：复杂功能添加必要的注释说明
7. **CORS 安全**：`CORS_ORIGINS=*` 与 `CORS_ALLOW_CREDENTIALS=true` 不能同时使用
8. **路由前缀**：前台 API 使用 `api/v1`，后台 API 使用 `api/admin/v1`
9. **路由缓存**：生产环境缓存24小时，部署后需清除缓存
10. **命名规范**：前端组件和后端方法严格遵循命名规范，确保自动路由正确生成

## 代码生成器（Codegen）

### 概述

代码生成器是 RskyCMS 的核心开发工具，通过可视化配置自动生成完整的 CRUD 代码和页面，支持零侵入安装与卸载。详细文档见 `.trae/documents/代码生成插件详细文档.md`。

### 插件目录结构

```
backend/modules/codegen/
├── module.json                              # 模块配置
├── backend/
│   ├── controller/CodegenController.php     # API 控制器（9个接口）
│   ├── model/Codegen.php, CodegenField.php, CodegenInjection.php
│   ├── service/CodegenService.php, BackupService.php
│   ├── generator/SqlGenerator.php, BackendGenerator.php, FrontendGenerator.php
│   └── sql/install.sql, uninstall.sql
```

### 生成代码目标位置

以 `news` 模块为例：

| 目标 | 路径 | 文件 |
|------|------|------|
| 后端模块 | `backend/modules/news/` | Controller + Model + SQL + module.json |
| 后台页面 | `admin/src/views/modules/news/` | List.vue + Add.vue |
| 前台页面 | `frontend/src/views/modules/news/` | NewsList.vue + NewsDetail.vue |

### API 接口（前缀 /api/admin/v1/codegen/）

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

- 后端路由：AutoRouteService 自动扫描注册，无需修改路由文件
- 前端路由：import.meta.glob 自动扫描，文件创建即注册
- 卸载：删除文件后路由自动消失，无需手动清理
- 备份：通过 codegen_injection 表追踪所有生成文件
- 卸载清理范围：backend/modules/{name}/ + admin/src/views/modules/{name}/ + frontend/src/views/modules/{name}/ + 数据库表 + module/menu/injection 记录

### 使用流程

1. 进入后台「代码生成器」列表页
2. 点击「添加代码生成器」，配置模块信息和字段
3. 点击「预览」确认代码内容
4. 点击「生成」执行代码生成
5. 刷新后台页面，左侧菜单出现新模块
6. 卸载时点击「卸载」，选择是否保留数据

---

## 内容管理插件 - 自定义接口输出

内容管理插件（content）提供自定义接口输出功能，允许通过后台配置规则，灵活输出数据库字段数据。

### 核心文件

| 文件 | 说明 |
|------|------|
| `backend/modules/content/backend/model/ApiOutputRule.php` | 规则模型：缓存管理、字段解析、格式化 |
| `backend/modules/content/backend/controller/ApiOutputController.php` | 前台统一API输出接口 |
| `backend/modules/content/backend/controller/ApiOutputRuleController.php` | 后台规则管理接口 |
| `admin/src/views/modules/content/ApiRuleList.vue` | 后台规则列表页 |
| `admin/src/views/modules/content/ApiRuleForm.vue` | 后台规则表单页 |
| `admin/src/views/modules/content/components/FieldConfigEditor.vue` | 字段配置编辑器 |
| `admin/src/views/modules/content/components/FilterConfigEditor.vue` | 过滤条件编辑器 |
| `frontend/src/api/content/output.ts` | 前端API封装 |

### 前台接口（无需鉴权）

| 接口 | 说明 |
|------|------|
| `GET /api/v1/content/output/{rule_key}` | 列表查询或详情查询（带id参数） |
| `GET /api/v1/content/output/{rule_key}/{id}` | 详情查询（RESTful风格） |

### 后台接口（需JWT鉴权）

| 接口 | 说明 |
|------|------|
| `GET /api/admin/v1/content/api-rules` | 规则列表 |
| `GET /api/admin/v1/content/api-rules/detail/:id` | 规则详情 |
| `POST /api/admin/v1/content/api-rules/add` | 创建规则 |
| `POST /api/admin/v1/content/api-rules/edit/:id` | 更新规则 |
| `POST /api/admin/v1/content/api-rules/delete/:id` | 删除规则 |
| `POST /api/admin/v1/content/api-rules/toggleStatus/:id` | 切换规则状态 |
| `POST /api/admin/v1/content/api-rules/copy/:id` | 复制规则 |
| `GET /api/admin/v1/content/api-rules/tableFields` | 获取数据表字段列表 |

### 字段配置格式

```json
{
  "mode": "whitelist",
  "fields": [
    {"field": "id"},
    {"field": "title", "alias": "articleTitle"},
    {"field": "inputtime", "alias": "publishDate", "type": "date", "format": "Y-m-d"}
  ],
  "relations": [
    {"relation": "category", "fields": ["name", "slug"]}
  ]
}
```

### 过滤条件格式

```json
{
  "status": 1,
  "catid": "{{catid}}",
  "flag": {"like": "%{{flag}}%"}
}
```

### 敏感字段黑名单

`password, secret, token, api_key, salt` 永远不输出。

### 相关文档

- [详细实施记录](../documents/内容管理插件-自定义接口输出功能实施记录.md)
- [Postman 集合](../documents/内容管理插件-自定义接口输出-Postman集合.json)
