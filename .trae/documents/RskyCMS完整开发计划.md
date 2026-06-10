# RskyCMS 完整开发计划

## 项目概述

**项目名称**: RskyCMS
**项目描述**: 基于 ThinkPHP 8 + Vue 3 的前后端分离 CMS 内容管理系统
**版本**: 1.0.0
**技术栈**:
- 后端: ThinkPHP 8, PHP 8.0+, MySQL 8.0+, Redis
- 管理后台: Vue 3, TypeScript, Element Plus, Pinia, Vue Router
- 前台展示: Vue CDN 版 / jQuery 版（均部署在 backend/public 下）
- 移动端: H5 页面（部署在 backend/public/h5 下）
- CDN 管理后台: Vue CDN 版（部署在 backend/public/admin-cdn 下）
- 认证: JWT (JSON Web Token)

---

## 一、系统架构

### 1.1 目录结构

```
rsky-cms/
├── backend/                        # 后端项目 (ThinkPHP 8)
│   ├── app/
│   │   ├── controller/            # 控制器层
│   │   │   ├── admin/             # 后台管理控制器
│   │   │   └── index/             # 前台控制器
│   │   ├── model/                 # 模型层
│   │   ├── middleware/            # 中间件（Auth, Cors, ModuleCheck）
│   │   ├── service/               # 服务层（ModuleService, ModuleLoader）
│   │   ├── command/               # 命令行
│   │   └── common.php             # 公共函数
│   ├── config/                    # 配置文件
│   │   └── route-prefix.php       # 路由前缀配置（api/v1, api/admin/v1）
│   ├── route/                     # 路由配置
│   ├── public/                    # 公开入口
│   │   ├── admin-cdn/             # CDN 版管理后台（Vue CDN）
│   │   ├── admin-layui/           # Layui 版管理后台
│   │   ├── page/                  # 前台展示（Vue CDN 版）
│   │   ├── page-jquery/           # 前台展示（jQuery 版）
│   │   ├── h5/                    # 移动端 H5 页面
│   │   └── static/                # 静态资源
│   ├── modules/                   # 插件模块
│   │   ├── {module}/              # 各模块
│   │   │   ├── backend/           # 模块后端
│   │   │   │   ├── controller/    # 模块控制器
│   │   │   │   ├── model/         # 模块模型
│   │   │   │   ├── sql/           # 数据库脚本
│   │   │   │   ├── middleware/    # 模块中间件（可选）
│   │   │   │   ├── service/       # 模块服务（可选）
│   │   │   │   └── command/       # 模块命令（可选）
│   │   │   ├── README.md
│   │   │   └── module.json        # 模块配置
│   │   ├── advert/                # 广告管理
│   │   ├── codegen/               # 代码生成器
│   │   ├── content/               # 内容管理
│   │   ├── feedback/              # 信息反馈
│   │   ├── friendlink/            # 友情链接
│   │   ├── guestbook/             # 留言管理
│   │   ├── page/                  # 单页管理
│   │   ├── survey/                # 问卷调查
│   │   ├── tag/                   # 标签管理
│   │   └── wechat/                # 微信管理
│   ├── sql/                       # 数据库脚本
│   │   ├── init.sql               # 初始化 SQL
│   │   └── cms_rsky_cn.sql        # 完整数据库备份
│   └── .env                       # 环境配置
├── admin/                         # 管理后台项目 (Vue 3 + Vite)
│   └── src/views/modules/         # 模块后台管理页面
│       ├── advert/                # 广告管理
│       ├── codegen/               # 代码生成器
│       ├── feedback/              # 信息反馈
│       ├── friendlink/            # 友情链接
│       ├── guestbook/             # 留言管理
│       ├── survey/                # 问卷调查
│       ├── tag/                   # 标签管理
│       └── wechat/                # 微信管理
├── frontend/                      # 前端展示项目 (Vue 3 + Vite)
│   └── src/views/modules/         # 模块前台展示页面
│       ├── advert/                # 广告展示
│       ├── content/               # 内容展示
│       ├── feedback/              # 反馈展示
│       ├── friendlink/            # 友情链接展示
│       ├── guestbook/             # 留言板
│       ├── page/                  # 单页展示
│       ├── survey/                # 问卷展示
│       └── tag/                   # 标签展示
└── database/                      # 数据库脚本（归档）
```

### 1.2 系统架构图

```
┌─────────────────────────────────────────────────────────┐
│                      客户端层                           │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐    │
│  │  管理后台    │  │  前台展示   │  │   移动端    │    │
│  │  (admin/)   │  │  (page/)   │  │   (h5/)    │    │
│  │  Vue3+Vite  │  │  Vue CDN   │  │    H5      │    │
│  └──────┬──────┘  └──────┬──────┘  └──────┬──────┘    │
│  ┌─────────────┐  ┌─────────────┐                      │
│  │ CDN管理后台  │  │ jQuery前台  │                      │
│  │(admin-cdn/) │  │(page-jquery)│                      │
│  │  Vue CDN    │  │  jQuery     │                      │
│  └──────┬──────┘  └──────┬──────┘                      │
└─────────┼────────────────┼────────────────┼───────────┘
          │                │                │
          ▼                ▼                ▼
┌─────────────────────────────────────────────────────────┐
│                      API 网关层                         │
│       Cors 中间件 | Auth(JWT) 中间件 | ModuleCheck     │
│              路由前缀: api/v1 / api/admin/v1            │
└─────────────────────────┬───────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────┐
│                      业务逻辑层                         │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐  │
│  │ 内容管理 │  │ 用户管理 │  │ 权限管理 │  │ 模块管理 │  │
│  │Controller│  │Controller│  │Controller│  │Service  │  │
│  └────┬────┘  └────┬────┘  └────┬────┘  └────┬────┘  │
│       │            │            │            │        │
│  ┌────▼────┐  ┌────▼────┐  ┌────▼────┐  ┌────▼────┐  │
│  │ Service │  │ Service │  │ Service │  │ Loader  │  │
│  └────┬────┘  └────┬────┘  └────┬────┘  └────┬────┘  │
└───────┼────────────┼────────────┼────────────┼───────┘
        │            │            │            │
        ▼            ▼            ▼            ▼
┌─────────────────────────────────────────────────────────┐
│                      数据访问层                         │
│  ┌─────────────────────────────────────────────────┐   │
│  │                    Model 层                      │   │
│  │  Content | Category | User | Admin | Role ...  │   │
│  └─────────────────────────────────────────────────┘   │
└─────────────────────────┬───────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────┐
│                      数据存储层                         │
│     ┌─────────────┐      ┌─────────────┐              │
│     │    MySQL    │      │    Redis    │              │
│     │  (主数据库)  │      │   (缓存)    │              │
│     └─────────────┘      └─────────────┘              │
└─────────────────────────────────────────────────────────┘
```

---

## 二、数据库设计

### 2.1 核心数据表

#### 系统核心表（init.sql 初始化）

| 表名 | 引擎 | 说明 | 主要字段 |
|------|------|------|----------|
| admin | InnoDB | 管理员表 | id, username, password, nickname, email, phone, role_id, status, last_login_time, last_login_ip, create_time, update_time |
| role | InnoDB | 角色表 | id, name, description, permission_ids, status, create_time, update_time |
| permission | InnoDB | 权限表 | id, name, code, type, parent_id, sort, status, create_time, update_time |
| menu | InnoDB | 菜单表 | id, name, icon, path, component, parent_id, sort, status, create_time, update_time |
| nav | MyISAM | 栏目导航表 | catid, catname, parentid, arrparentid, arrchildid, catdir, catimg, type, listorder, display, pclink, subtitle, category_urlrule, category_template, show_template, seo_title, seo_keywords, seo_description |
| user | InnoDB | 前台用户表 | id, username, password, nickname, email, phone, avatar, openid, unionid, status, last_login_time, last_login_ip, create_time, update_time |
| config | InnoDB | 系统配置表 | id, group, key, value, description, type, sort, create_time, update_time |
| page | MyISAM | 单页表 | id, catid, status, title, pagedir, keywords, description, content, updatetime |
| category | InnoDB | 内容分类表 | id, name, slug, description, parent_id, sort, status, create_time, update_time |
| content | MyISAM | 内容表 | id, catid, userid, username, nickname, title, seo_title, color, inputtime, updatetime, keywords, description, click, content, copyfrom, thumb, url, flag, status, system, listorder, groupids_view, readpoint, is_push |
| module | InnoDB | 模块表 | id, code, name, description, version, author, icon, is_system, is_installed, status, sort, install_time, uninstall_time, create_time, update_time |

#### 模块扩展表（各模块 install.sql 创建）

| 表名 | 所属模块 | 说明 |
|------|----------|------|
| code_generator | codegen | 代码生成配置表 |
| code_generator_field | codegen | 字段配置表 |
| code_generator_injection | codegen | 注入记录表 |
| tag | tag | 标签表 |
| feedback202605 | feedback | 信息反馈表 |
| guestbook | guestbook | 留言表 |
| friendlink | friendlink | 友情链接表 |
| friendlink_category | friendlink | 友情链接分类表 |
| advert | advert | 广告表 |
| advert_position | advert | 广告位表 |
| survey | survey | 问卷调查表 |
| wechat_group | wechat | 微信粉丝分组表 |
| wechat_menu | wechat | 微信菜单表 |
| wechat_message | wechat | 微信消息表 |
| wechat_scene | wechat | 微信场景表 |
| wechat_material | wechat | 微信素材表 |
| wechat_user | wechat | 微信粉丝表 |
| wechat_auto_reply | wechat | 自动回复规则表 |

### 2.2 核心表详细设计

#### 2.2.1 管理员表 (admin)

> **注意**: init.sql 保持原有结构（含 email, phone, last_login_time, last_login_ip 字段），cms_rsky_cn.sql 中结构为简化版（id, username, password, nickname, avatar, role_id, status, create_time, update_time）。以 init.sql 为准。

```sql
CREATE TABLE `admin` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码',
  `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
  `phone` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
  `role_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '角色ID',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';
```

#### 2.2.2 角色表 (role)

```sql
CREATE TABLE `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '角色名称',
  `description` varchar(255) NULL DEFAULT NULL COMMENT '描述',
  `permission_ids` text NULL COMMENT '权限ID列表，逗号分隔，*表示全部权限',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='角色表';
```

#### 2.2.3 权限表 (permission)

> 权限为树形结构，通过 `type` 区分菜单权限和按钮权限，通过 `parent_id` 构建层级关系。使用 `code` 作为权限标识（非 slug），`parent_id` 表示父级（非 pid）。

```sql
CREATE TABLE `permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '权限名称',
  `code` varchar(100) NOT NULL COMMENT '权限代码',
  `type` varchar(20) NULL DEFAULT 'menu' COMMENT '类型 menu|button',
  `parent_id` int(11) NULL DEFAULT 0 COMMENT '父级ID',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='权限表';
```

#### 2.2.4 菜单表 (menu)

> 菜单通过 `parent_id` 构建树形结构，`path` 为路由路径，`component` 为组件名，`icon` 为图标标识。

```sql
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '菜单名称',
  `icon` varchar(50) NULL DEFAULT NULL COMMENT '图标',
  `path` varchar(255) NULL DEFAULT NULL COMMENT '路由路径',
  `component` varchar(255) NULL DEFAULT NULL COMMENT '组件路径',
  `parent_id` int(11) NULL DEFAULT 0 COMMENT '父级ID',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1显示 0隐藏',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='菜单表';
```

#### 2.2.5 栏目导航表 (nav)

> nav 表使用 MyISAM 引擎，主键为 `catid`（非 id），包含 SEO 和模板相关字段。

```sql
CREATE TABLE `nav` (
  `catid` smallint(6) NOT NULL AUTO_INCREMENT,
  `catname` varchar(50) NOT NULL DEFAULT '',
  `parentid` smallint(6) NOT NULL DEFAULT 0,
  `arrparentid` varchar(255) NOT NULL DEFAULT '',
  `arrchildid` longtext NOT NULL,
  `catdir` varchar(30) NOT NULL DEFAULT '',
  `catimg` varchar(150) NOT NULL DEFAULT '',
  `type` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `listorder` smallint(6) NOT NULL DEFAULT 0,
  `display` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `pclink` varchar(100) NOT NULL DEFAULT '',
  `subtitle` varchar(60) NOT NULL DEFAULT '' COMMENT '副标题',
  `category_urlrule` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'URL规则',
  `category_template` varchar(30) NOT NULL DEFAULT '',
  `show_template` varchar(30) NOT NULL DEFAULT '',
  `seo_title` varchar(100) NOT NULL DEFAULT '',
  `seo_keywords` varchar(200) NOT NULL DEFAULT '',
  `seo_description` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`catid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COMMENT='栏目导航表';
```

#### 2.2.6 前台用户表 (user)

> user 表包含微信相关字段（openid, unionid），openid 有唯一索引。

```sql
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL COMMENT '用户名',
  `password` varchar(255) NOT NULL COMMENT '密码',
  `nickname` varchar(50) NULL DEFAULT NULL COMMENT '昵称',
  `email` varchar(100) NULL DEFAULT NULL COMMENT '邮箱',
  `phone` varchar(20) NULL DEFAULT NULL COMMENT '手机号',
  `avatar` varchar(255) NULL DEFAULT NULL COMMENT '头像',
  `openid` varchar(100) NULL DEFAULT NULL COMMENT '微信openid',
  `unionid` varchar(100) NULL DEFAULT NULL COMMENT '微信unionid',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime NULL DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) NULL DEFAULT NULL COMMENT '最后登录IP',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `username` (`username`),
  UNIQUE INDEX `email` (`email`),
  UNIQUE INDEX `openid` (`openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';
```

#### 2.2.7 系统配置表 (config)

> 配置分组使用 `cms`（非 basic/upload），type 支持 `select` 类型。

```sql
CREATE TABLE `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group` varchar(50) NOT NULL COMMENT '配置分组',
  `key` varchar(100) NOT NULL COMMENT '配置键',
  `value` text NULL COMMENT '配置值',
  `description` varchar(255) NULL DEFAULT NULL COMMENT '配置描述',
  `type` varchar(20) NULL DEFAULT 'text' COMMENT '类型 text|number|boolean|array|select',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `group_key` (`group`, `key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统配置表';
```

#### 2.2.8 单页表 (page)

> page 表使用 MyISAM 引擎，包含 status 和 keywords 字段，主键为 id（非 catid）。

```sql
CREATE TABLE `page` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `catid` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `title` varchar(160) NOT NULL DEFAULT '',
  `pagedir` varchar(30) NOT NULL DEFAULT '',
  `keywords` varchar(60) NOT NULL DEFAULT '',
  `description` varchar(255) NOT NULL DEFAULT '',
  `content` text NOT NULL,
  `updatetime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `catid` (`catid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COMMENT='单页表';
```

#### 2.2.9 内容分类表 (category)

> category 表包含 `slug` 字段用于分类别名。

```sql
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '分类名称',
  `slug` varchar(100) NULL DEFAULT '' COMMENT '分类别名',
  `description` varchar(255) NULL DEFAULT NULL COMMENT '分类描述',
  `parent_id` int(11) NOT NULL DEFAULT 0 COMMENT '父级ID，0表示顶级',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='内容分类表';
```

#### 2.2.10 内容表 (content)

> content 表使用 MyISAM 引擎，包含丰富的内容属性字段，flag 字段支持多种标记。

```sql
CREATE TABLE `content` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `catid` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `userid` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `username` varchar(20) NOT NULL DEFAULT '',
  `nickname` varchar(30) NOT NULL DEFAULT '',
  `title` varchar(180) NOT NULL DEFAULT '',
  `seo_title` varchar(200) NOT NULL DEFAULT '',
  `color` char(9) NOT NULL DEFAULT '',
  `inputtime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `updatetime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `keywords` varchar(100) NOT NULL DEFAULT '',
  `description` varchar(255) NOT NULL DEFAULT '',
  `click` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `content` longtext NOT NULL,
  `copyfrom` varchar(50) NOT NULL DEFAULT '',
  `thumb` varchar(100) NOT NULL DEFAULT '',
  `url` varchar(100) NOT NULL DEFAULT '',
  `flag` varchar(12) NOT NULL DEFAULT '' COMMENT '1置顶,2头条,3特荐,4推荐,5热点,6幻灯,7跳转',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `system` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `listorder` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `groupids_view` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT '阅读权限',
  `readpoint` smallint(5) UNSIGNED NOT NULL DEFAULT 0 COMMENT '阅读收费',
  `is_push` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT '是否百度推送',
  PRIMARY KEY (`id`),
  INDEX `status` (`status`, `listorder`),
  INDEX `catid` (`catid`, `status`),
  INDEX `userid` (`userid`, `status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COMMENT='内容表';
```

#### 2.2.11 模块表 (module)

> module 表包含 icon, is_system, install_time, uninstall_time 等字段，无 config 和 is_enabled 字段。

```sql
CREATE TABLE `module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL COMMENT '模块代码',
  `name` varchar(50) NOT NULL COMMENT '模块名称',
  `description` varchar(255) NULL DEFAULT NULL COMMENT '模块描述',
  `version` varchar(20) NULL DEFAULT '1.0.0' COMMENT '模块版本',
  `author` varchar(50) NULL DEFAULT 'RskyCMS' COMMENT '作者',
  `icon` varchar(50) NULL DEFAULT '' COMMENT '图标',
  `is_system` tinyint(1) NULL DEFAULT 0 COMMENT '是否系统模块',
  `is_installed` tinyint(1) NULL DEFAULT 0 COMMENT '是否已安装',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `install_time` datetime NULL DEFAULT NULL COMMENT '安装时间',
  `uninstall_time` datetime NULL DEFAULT NULL COMMENT '卸载时间',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE INDEX `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='模块表';
```

---

## 三、后端开发规范

### 3.1 路由规范

系统采用**混合路由模式**：手动路由 + 自动路由。

#### 路由前缀

路由前缀通过 `config/route-prefix.php` 配置，支持环境变量覆盖：

- **前台接口**: `api/v1`（可通过 `ROUTE_PREFIX_FRONTEND` 环境变量配置）
- **后台管理接口**: `api/admin/v1`（可通过 `ROUTE_PREFIX_ADMIN` 环境变量配置）

```php
// config/route-prefix.php
return [
    'frontend' => [
        'prefix' => env('ROUTE_PREFIX_FRONTEND', 'api/v1'),
        'enabled' => true,
    ],
    'admin' => [
        'prefix' => env('ROUTE_PREFIX_ADMIN', 'api/admin/v1'),
        'enabled' => true,
    ],
];
```

#### 自动路由系统

后端使用 `AutoRouteService` 实现控制器方法的自动路由注册，基于 PHP 反射机制扫描控制器类和方法。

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

**模块配置接口**：
每个模块都应该实现 `getConfig()` 和 `saveConfig()` 方法，用于读取/写入 `modules/{模块}/module.json` 文件。

**手动路由**：
以下情况需要在 `backend/route/app.php` 中手动定义路由：
- 特殊接口（微信回调等）
- 需要复杂参数绑定的接口
- 系统核心接口

### 3.2 控制器规范

所有控制器需继承 `BaseController`，提供统一的响应格式和辅助方法。

```php
<?php

namespace app\controller;

use app\model\User as UserModel;
use think\facade\Request;

class UserController extends BaseController
{
    protected $modelName = UserModel::class;
    protected $notFoundMessage = '用户不存在';

    // 列表查询
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'username|nickname'],
            ['field' => 'status']
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    // 详情
    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    // 新增
    public function add()
    {
        $data = Request::post();
        $model = $this->modelName::create($data);
        return $this->success($model, '添加成功');
    }

    // 编辑
    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = Request::post();
        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    // 删除
    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->delete();
        return $this->success(null, '删除成功');
    }
}
```

### 3.3 模型规范

```php
<?php

namespace app\model;

use think\Model;

class User extends Model
{
    protected $name = 'user';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    protected $hidden = ['password'];

    // 自动密码哈希
    public function setPasswordAttr($value)
    {
        if (empty($value)) return $value;
        if (password_get_info($value)['algo'] === 0) {
            return password_hash($value, PASSWORD_DEFAULT);
        }
        return $value;
    }

    // 密码验证
    public function checkPassword($password): bool
    {
        return password_verify($password, $this->password);
    }
}
```

### 3.4 中间件规范

系统共有三个核心中间件：

#### 3.4.1 JWT 认证中间件 (Auth)

- 从 `Authorization` 请求头获取 Bearer Token
- 支持 Token 黑名单机制（通过 Redis 缓存已登出的 Token）
- 验证管理员账户状态（防止被禁用/删除的账户继续使用 Token）
- JWT 密钥长度校验（至少 32 位）

```php
<?php

namespace app\middleware;

use app\model\Admin;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;
use think\Request;

class Auth
{
    public function handle(Request $request, \Closure $next)
    {
        $token = $request->header('Authorization');
        if (!$token) {
            return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            // 检查 token 是否在黑名单中
            if (Cache::get('token_blacklist:' . md5($token))) {
                return json(['code' => 401, 'message' => '登录已过期，请重新登录', 'data' => null], 401);
            }

            $key = env('JWT_SECRET');
            if (empty($key) || strlen($key) < 32) {
                return json(['code' => 401, 'message' => '系统安全配置错误', 'data' => null], 401);
            }

            $decoded = JWT::decode($token, new Key($key, 'HS256'));

            // 验证管理员账户状态
            $admin = Admin::find($decoded->admin_id);
            if (!$admin || $admin->status != 1) {
                return json(['code' => 401, 'message' => '账号已被禁用或删除', 'data' => null], 401);
            }

            $request->admin_id = $decoded->admin_id;
            $request->admin = (array)$decoded;
        } catch (\Firebase\JWT\ExpiredException $e) {
            return json(['code' => 401, 'message' => '登录已过期，请重新登录', 'data' => null], 401);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return json(['code' => 401, 'message' => '登录验证失败', 'data' => null], 401);
        } catch (\Exception $e) {
            return json(['code' => 401, 'message' => '登录已过期', 'data' => null], 401);
        }

        return $next($request);
    }
}
```

#### 3.4.2 CORS 跨域中间件 (Cors)

- 支持通过环境变量配置允许的域名列表
- 支持 Debug 模式日志
- 区分同源请求和跨域请求

```php
<?php

namespace app\middleware;

use think\Request;
use think\Response;

class Cors
{
    public function handle(Request $request, \Closure $next)
    {
        if ($request->method(true) === 'OPTIONS') {
            return $this->handlePreflight($request);
        }

        $response = $next($request);
        return $this->addCorsHeaders($request, $response);
    }

    protected function addCorsHeaders(Request $request, Response $response): Response
    {
        $allowedOrigins = array_map('trim', explode(',', env('CORS_ORIGINS', '*')));
        $origin = $request->header('origin', '');

        if (empty($origin)) {
            $response->header([
                'Access-Control-Allow-Methods' => env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,PATCH,OPTIONS'),
                'Access-Control-Allow-Headers' => env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With'),
                'Access-Control-Max-Age' => env('CORS_MAX_AGE', '86400'),
            ]);
            return $response;
        }

        if (in_array('*', $allowedOrigins)) {
            $response->header(['Access-Control-Allow-Origin' => '*']);
        } elseif (in_array($origin, $allowedOrigins)) {
            $response->header([
                'Access-Control-Allow-Origin' => $origin,
                'Access-Control-Allow-Credentials' => env('CORS_ALLOW_CREDENTIALS', 'true'),
            ]);
        }

        $response->header([
            'Access-Control-Allow-Methods' => env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,PATCH,OPTIONS'),
            'Access-Control-Allow-Headers' => env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With'),
            'Access-Control-Max-Age' => env('CORS_MAX_AGE', '86400'),
        ]);

        return $response;
    }
}
```

#### 3.4.3 模块检查中间件 (ModuleCheck)

- 检查请求路径中是否包含模块相关路由
- 验证模块是否已安装且状态为启用
- 未安装或已禁用返回 403 错误

```php
<?php

namespace app\middleware;

use app\model\Module as ModuleModel;
use think\Request;

class ModuleCheck
{
    protected $moduleRoutes = [
        'feedback' => 'feedback',
        'guestbook' => 'guestbook',
        'tag' => 'tag',
        'advert' => 'advert',
        'friendlink' => 'friendlink',
        'wechat' => 'wechat',
        'masssend' => 'wechat',
        'wechatautoreply' => 'wechat',
        'wechatuser' => 'wechat',
    ];

    public function handle(Request $request, \Closure $next)
    {
        $path = $request->pathinfo();
        $moduleCode = $this->extractModuleCode($path);

        if ($moduleCode && isset($this->moduleRoutes[$moduleCode])) {
            $actualModuleCode = $this->moduleRoutes[$moduleCode];
            $module = ModuleModel::where('code', $actualModuleCode)->find();

            if (!$module || !$module->is_installed) {
                return json([
                    'code' => 403,
                    'message' => '模块未安装或未启用',
                    'data' => ['module' => $actualModuleCode]
                ], 403);
            }

            if ($module->status != 1) {
                return json([
                    'code' => 403,
                    'message' => '模块已禁用',
                    'data' => ['module' => $actualModuleCode]
                ], 403);
            }
        }

        return $next($request);
    }
}
```

### 3.5 API 响应格式

统一响应格式，`code` 为 `200` 或 `0` 均表示成功：

```json
{
    "code": 200,
    "message": "success",
    "data": {
        "list": [],
        "total": 100,
        "page": 1,
        "limit": 10
    }
}
```

错误响应：

```json
{
    "code": 400,
    "message": "错误描述",
    "data": null
}
```

---

## 四、前端开发规范

### 4.1 前端项目结构

项目不存在独立的 `frontend/` 目录。前端资源部署在 `backend/public/` 下：

| 目录 | 技术栈 | 说明 |
|------|--------|------|
| `backend/public/page/` | Vue 3 CDN + Element Plus | 前台展示（Vue CDN 版） |
| `backend/public/page-jquery/` | jQuery + Bootstrap | 前台展示（jQuery 版） |
| `backend/public/h5/` | 原生 H5 | 移动端页面 |
| `backend/public/admin-cdn/` | Vue 3 CDN + Element Plus | CDN 版管理后台 |
| `backend/public/admin-layui/` | Layui | Layui 版管理后台 |
| `admin/` | Vue 3 + Vite + TypeScript | 管理后台（独立项目） |

### 4.2 管理后台 (admin/)

管理后台为独立 Vue 3 项目，使用 Vite 构建：

```
admin/
├── src/
│   ├── components/       # 公共组件
│   ├── composables/      # 组合式函数
│   ├── config/           # 配置
│   ├── constants/        # 常量
│   ├── router/           # 路由
│   ├── stores/           # Pinia 状态管理
│   ├── types/            # TypeScript 类型
│   ├── utils/            # 工具函数（request.ts 等）
│   └── views/            # 页面视图
│       ├── modules/      # 模块页面
│       │   ├── advert/   # 广告管理
│       │   ├── feedback/ # 信息反馈
│       │   ├── friendlink/ # 友情链接
│       │   ├── guestbook/ # 留言管理
│       │   ├── survey/   # 问卷调查
│       │   ├── tag/      # 标签管理
│       │   └── wechat/   # 微信管理
│       └── ...           # 系统管理页面
├── .env.development      # 开发环境配置
├── .env.production       # 生产环境配置
└── vite.config.ts        # Vite 配置
```

### 4.3 API 请求封装

```typescript
// request.ts
import axios, { AxiosInstance, AxiosResponse } from 'axios'
import { ElMessage } from 'element-plus'

const service: AxiosInstance = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  timeout: 30000,
  headers: {
    'Content-Type': 'application/json'
  }
})

// 请求拦截器
service.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// 响应拦截器
service.interceptors.response.use(
  (response: AxiosResponse) => {
    const res = response.data
    // code 为 200 或 0 均表示成功
    if (res.code !== 200 && res.code !== 0) {
      ElMessage.error(res.message || '请求失败')
      if (res.code === 401) {
        localStorage.removeItem('token')
        window.location.href = '/login'
      }
      return Promise.reject(new Error(res.message || '请求失败'))
    }
    return res
  },
  (error) => {
    ElMessage.error(error.message || '网络错误')
    return Promise.reject(error)
  }
)

export default service
```

---

## 五、插件模块系统

### 5.1 模块目录结构

```
backend/modules/{module_code}/
├── backend/
│   ├── controller/           # 模块控制器
│   ├── model/                # 模块模型
│   ├── sql/
│   │   ├── install.sql       # 安装脚本
│   │   └── uninstall.sql     # 卸载脚本
│   ├── middleware/            # 模块中间件（可选，如 wechat/WechatApiCheck）
│   ├── service/              # 模块服务（可选，如 tag/TagService）
│   └── command/              # 模块命令（可选，如 wechat/WechatMenuDebug）
├── README.md                 # 模块说明
└── module.json               # 模块配置
```

### 5.2 模块自动加载

模块使用 PSR-4 自动加载，注册到 `app\modules\` 命名空间，在 `composer.json` 中配置：

```json
{
    "autoload": {
        "psr-4": {
            "app\\": "app",
            "app\\modules\\advert\\": "modules/advert/backend/",
            "app\\modules\\codegen\\": "modules/codegen/backend/",
            "app\\modules\\feedback\\": "modules/feedback/backend/",
            "app\\modules\\friendlink\\": "modules/friendlink/backend/",
            "app\\modules\\guestbook\\": "modules/guestbook/backend/",
            "app\\modules\\survey\\": "modules/survey/backend/",
            "app\\modules\\tag\\": "modules/tag/backend/",
            "app\\modules\\wechat\\": "modules/wechat/backend/"
        }
    }
}
```

### 5.3 module.json 规范

```json
{
    "code": "feedback",
    "name": "信息反馈管理",
    "description": "试听课程信息反馈管理模块",
    "version": "1.0.0",
    "author": "RskyCMS",
    "icon": "ChatDotRound",
    "is_system": false,
    "sort": 39,
    "dependencies": [],
    "config": {
        "frontend_domain": "http://localhost:5173",
        "detail_path": "/feedback/show/"
    },
    "menus": [
        {
            "name": "模块配置",
            "path": "/module/feedback/config",
            "component": "FeedbackConfig"
        },
        {
            "name": "信息反馈列表",
            "path": "/module/feedback/list",
            "component": "FeedbackList"
        },
        {
            "name": "添加信息反馈",
            "path": "/module/feedback/add",
            "component": "FeedbackAdd"
        }
    ]
}
```

### 5.4 已安装模块清单

| 模块代码 | 模块名称 | 图标 | 排序 | 控制器 | 模型 |
|----------|----------|------|------|--------|------|
| codegen | 代码生成器 | SetUp | 10 | CodegenController | Codegen, CodegenField, CodegenInjection |
| wechat | 微信管理 | Tickets | 28 | WechatController, WechatUserController, WechatMenuController, WechatMessageController, WechatAutoReplyController, WechatGroupController, WechatSceneController, WechatMaterialController, MassSendController, WechatMenuDebugController | WechatUser, WechatAutoReply, WechatGroup |
| feedback | 信息反馈管理 | ChatDotRound | 39 | FeedbackController | Feedback |
| guestbook | 留言管理 | Setting | 25 | GuestbookController | Guestbook |
| friendlink | 友情链接 | Link | 21 | FriendlinkCategoryController, FriendlinkController | Friendlink, FriendlinkCategory |
| advert | 友情链接 | Link | 21 | AdvertController, AdvertPositionController | Advert, AdvertPosition |
| tag | 标签管理 | Goods | 14 | TagController | Tag |
| survey | 问卷调查 | Document | 40 | SurveyController | Survey |

### 5.5 模块服务层

#### ModuleService

负责模块的安装、卸载、同步、备份等操作：

- `getAvailableModules()`: 获取所有可用模块（扫描目录 + 数据库状态）
- `syncModules()`: 同步模块到数据库
- `getModuleInfo($code)`: 获取模块详细信息
- `install($code)`: 安装模块（执行 SQL + 创建菜单 + 更新状态）
- `uninstall($code, $keepData)`: 卸载模块（备份表 + 执行 SQL + 移除菜单 + 更新状态）

#### ModuleLoader

负责模块的扫描、加载、解析：

- `discoverModules()`: 扫描模块目录，发现所有可用模块
- `loadModuleConfig($code)`: 加载模块配置（module.json）
- `executeSql($code, $type)`: 执行模块 SQL 文件
- `parseSql($sql)`: 解析 SQL 文件
- `syncModulesToDb()`: 同步模块到数据库
- `getModuleTableNames($code)`: 从 install.sql 提取表名
- `backupModuleTables($code)`: 备份模块所有表

### 5.6 模块中间件

#### WechatApiCheck（微信模块专用）

微信模块提供 `WechatApiCheck` 中间件，用于验证微信 API 调用前的配置状态：

- 检查微信公众号服务是否启用（`wechat_service_enabled`）
- 检查 AppID 和 AppSecret 是否已配置
- 仅对特定 API 路由生效（菜单同步、素材同步、素材上传、场景生成、群发）

```php
<?php

namespace app\modules\wechat\middleware;

use app\model\Config as ConfigModel;
use Closure;
use think\Request;
use think\Response;

class WechatApiCheck
{
    protected static array $apiRoutes = [
        'wechat/menu/sync',
        'wechat/material/sync',
        'wechat/material/upload',
        'wechat/scene/generate',
        'masssend/send',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->pathinfo();

        foreach (self::$apiRoutes as $route) {
            if (str_starts_with($path, $route) || $path === $route) {
                $serviceEnabled = ConfigModel::getValue('wechat_service_enabled', '0') === '1';
                $appid = ConfigModel::getValue('wechat_appid', '');
                $appsecret = ConfigModel::getValue('wechat_appsecret', '');

                if (!$serviceEnabled) {
                    return json([
                        'code' => 400,
                        'message' => '微信公众号服务未启用，请先在系统配置中启用',
                        'data' => null,
                        'type' => 'wechat_service_disabled'
                    ]);
                }

                if (empty($appid) || empty($appsecret)) {
                    return json([
                        'code' => 400,
                        'message' => '请先在微信配置中填写 AppID 和 AppSecret',
                        'data' => null,
                        'type' => 'wechat_config_missing'
                    ]);
                }

                break;
            }
        }

        return $next($request);
    }
}
```

### 5.7 安装/卸载脚本

#### install.sql 示例
```sql
-- {模块名称}模块安装 SQL

CREATE TABLE IF NOT EXISTS `{table_name}` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL COMMENT '标题',
  `content` text NOT NULL COMMENT '内容',
  `status` tinyint DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='{模块名称}表';
```

#### uninstall.sql 示例
```sql
-- {模块名称}模块卸载 SQL

DROP TABLE IF EXISTS `{table_name}`;
```

---

## 六、代码生成器（Codegen）

### 6.1 概述

代码生成器是 RskyCMS 的核心开发工具，通过可视化配置自动生成完整的 CRUD 代码和页面，支持零侵入安装与卸载。详细文档见 `.trae/documents/代码生成插件详细文档.md`。

### 6.2 插件目录结构

```
backend/modules/codegen/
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

### 6.3 生成代码目标位置

以 `news` 模块为例：

| 目标 | 路径 | 文件 |
|------|------|------|
| 后端模块 | `backend/modules/news/` | Controller + Model + SQL + module.json |
| 后台页面 | `admin/src/views/modules/news/` | List.vue + Add.vue |
| 前台页面 | `frontend/src/views/modules/news/` | NewsList.vue + NewsDetail.vue |

### 6.4 API 接口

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

### 6.5 字段表单类型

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

### 6.6 零侵入设计

| 层级 | 策略 | 说明 |
|------|------|------|
| 第一层 | 零侵入设计 | 动态读取配置替代硬编码，生成文件独立存放 |
| 第二层 | 基础设施依赖 | 复用 AutoRouteService、import.meta.glob 等自动机制 |
| 第三层 | 精准注入标记 | 所有生成代码带 `// [CODEGEN-MODULE: xxx]` 标记 |
| 第四层 | 完整备份还原 | BackupService 创建 manifest.json 追踪所有变更 |

卸载清理范围：
1. `backend/modules/{name}/` 目录
2. `admin/src/views/modules/{name}/` 目录
3. `frontend/src/views/modules/{name}/` 目录
4. 数据库表（可选）
5. module / menu / injection 表记录
6. 路由缓存

### 6.7 使用流程

1. 进入后台「代码生成器」列表页
2. 点击「添加代码生成器」，配置模块信息和字段
3. 点击「预览」确认代码内容
4. 点击「生成」执行代码生成
5. 刷新后台页面，左侧菜单出现新模块
6. 卸载时点击「卸载」，选择是否保留数据

---

## 七、功能模块清单

### 7.1 系统管理模块

| 功能 | 说明 | 控制器 | 模型 |
|------|------|--------|------|
| 管理员管理 | CRUD管理员账号 | AdminController | Admin |
| 角色管理 | 角色权限配置 | RoleController | Role |
| 权限管理 | 权限节点配置（树形） | - | Permission |
| 菜单管理 | 后台菜单配置（树形） | MenuController | Menu |
| 系统配置 | 网站配置项管理 | ConfigController | Config |
| 模块管理 | 模块安装/卸载/同步 | ModuleController | Module |

### 7.2 内容管理模块

| 功能 | 说明 | 控制器 | 模型 |
|------|------|--------|------|
| 栏目导航 | 栏目树形管理 | NavController | Nav |
| 分类管理 | 树形分类管理 | CategoryController | Category |
| 内容管理 | 内容CRUD | ContentController | Content |
| 单页管理 | 单页面管理 | PageController | Page |

### 7.3 用户管理模块

| 功能 | 说明 | 控制器 | 模型 |
|------|------|--------|------|
| 会员管理 | 前台会员CRUD | UserController | User |
| 微信绑定 | 绑定和解绑 | UserController | User |

### 7.4 插件模块

| 模块 | 功能 | 控制器 |
|------|------|--------|
| codegen | 代码生成器 | CodegenController |
| tag | 标签管理 | TagController |
| feedback | 信息反馈 | FeedbackController |
| guestbook | 留言管理 | GuestbookController |
| friendlink | 分类+链接 | FriendlinkCategoryController, FriendlinkController |
| advert | 广告位+广告 | AdvertController, AdvertPositionController |
| survey | 问卷调查 | SurveyController |
| wechat | 微信管理 | WechatController, WechatUserController, WechatMenuController, WechatMessageController, WechatAutoReplyController, WechatGroupController, WechatSceneController, WechatMaterialController, MassSendController |

---

## 八、安全规范

### 8.1 密码安全
- 密码使用 `password_hash()` 哈希存储（PASSWORD_DEFAULT 算法）
- 登录错误次数限制（5次/15分钟，LOGIN_MAX_ATTEMPTS / LOGIN_LOCKOUT_TIME）
- 密码策略符合 OWASP 推荐标准（最小8位，含特殊字符、数字、大写字母）

### 8.2 JWT 安全
- JWT 密钥至少 32 位
- 支持 Token 黑名单机制（登出后 Token 失效）
- 验证管理员账户状态（防止被禁用/删除的账户继续使用 Token）

### 8.3 SQL 注入防护
- 使用 ThinkPHP ORM 查询
- 不使用字符串拼接 SQL
- 必填字段服务器端验证

### 8.4 XSS 防护
- 富文本编辑器输出时转义
- 使用 `htmlspecialchars()` 处理输出

### 8.5 CSRF 防护
- API 使用 Token 认证
- 敏感操作需要二次验证

### 8.6 文件上传安全
- 限制文件类型（白名单）
- 限制文件大小
- 文件名随机化
- 上传目录不可执行

---

## 九、部署指南

### 9.1 环境要求

| 组件 | 版本要求 |
|------|----------|
| PHP | 8.0+ |
| MySQL | 8.0+ |
| Redis | 6.0+（可选，缓存驱动默认 file） |
| Nginx | 1.20+ |
| Node.js | 18+（仅管理后台构建需要） |

### 9.2 目录权限

```
backend/runtime/          - 777 (写日志、缓存)
backend/public/           - 755 (只读上传)
backend/public/static/    - 755 (静态资源)
admin/dist/               - 755 (管理后台构建产物)
```

### 9.3 Nginx 配置

```nginx
server {
    listen 80;
    server_name cms.example.com;
    root /var/www/rsky-cms/backend/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # 前台静态资源
    location /static/ {
        expires 30d;
    }

    # 管理后台（Vue3 独立项目）
    location /admin/ {
        alias /var/www/rsky-cms/admin/dist/;
        try_files $uri $uri/ /admin/index.html;
    }
}
```

---

## 十、开发流程

### 10.1 数据库设计流程
1. 分析需求确定实体
2. 设计数据表结构
3. 编写安装/卸载 SQL
4. 创建 Model 模型文件
5. 添加模型访问器和方法

### 10.2 后端开发流程
1. 创建 Controller 控制器
2. 实现 CRUD 接口
3. 配置路由（注意路由前缀 api/v1 或 api/admin/v1）
4. 添加中间件认证
5. 测试接口

### 10.3 前端开发流程
1. 创建 Vue 组件
2. 配置路由
3. 实现数据绑定
4. 添加表单验证
5. 集成 API 调用

### 10.4 插件开发流程
1. 创建模块目录结构（modules/{code}/backend/controller/, model/, sql/）
2. 编写 module.json 配置
3. 创建数据库脚本（install.sql, uninstall.sql）
4. 开发后端代码（Controller, Model, 可选 Service/Middleware/Command）
5. 在 composer.json 中注册 PSR-4 命名空间
6. 测试安装/卸载

---

## 十一、附录

### 11.1 配置文件说明

| 文件 | 说明 |
|------|------|
| `.env` | 环境变量（数据库、Redis、JWT密钥、CORS、路由前缀等） |
| `config/app.php` | 应用配置 |
| `config/database.php` | 数据库配置 |
| `config/cache.php` | 缓存配置 |
| `config/cors.php` | CORS 配置 |
| `config/route-prefix.php` | 路由前缀配置 |
| `config/route.php` | 路由配置 |
| `config/middleware.php` | 中间件配置 |

### 11.2 环境变量示例

```env
# 应用调试模式
APP_DEBUG = true
APP_ENV = local

# 数据库配置
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = rsky_cms_cn
DB_USER = root
DB_PASS = root
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =

# Redis配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0

# 缓存和会话配置
CACHE_DRIVER = file
SESSION_DRIVER = file
SESSION_EXPIRE = 7200

# JWT配置
JWT_SECRET = your_jwt_secret_key_generate_with_openssl_rand
JWT_EXPIRE = 7200

# CORS配置
CORS_ORIGINS = http://localhost:8000,http://localhost:5173,http://localhost:5174
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With
CORS_ALLOW_CREDENTIALS = true
CORS_MAX_AGE = 86400

# 登录配置
LOGIN_MAX_ATTEMPTS = 5
LOGIN_LOCKOUT_TIME = 900

# 密码策略
PASSWORD_MIN_LENGTH = 8
PASSWORD_REQUIRE_SPECIAL = true
PASSWORD_REQUIRE_NUMBER = true
PASSWORD_REQUIRE_UPPERCASE = true

# 路由前缀配置
ROUTE_PREFIX_FRONTEND = api/v1
ROUTE_PREFIX_ADMIN = api/admin/v1

# 微信配置
WECHAT_APPID = your_wechat_test_appid
WECHAT_APPSECRET = your_wechat_test_appsecret
WECHAT_TOKEN = your_wechat_token
WECHAT_ENCODING_AES_KEY = your_wechat_encoding_aes_key
```

### 11.3 状态码规范

| 状态码 | 说明 |
|--------|------|
| 200 / 0 | 成功 |
| 400 | 请求参数错误 |
| 401 | 未登录/认证失败 |
| 403 | 无权限访问/模块未安装 |
| 404 | 资源不存在 |
| 500 | 服务器错误 |

### 11.4 响应格式

成功响应：

```json
{
    "code": 200,
    "message": "success",
    "data": {
        "list": [],
        "total": 100,
        "page": 1,
        "limit": 10
    }
}
```

错误响应：

```json
{
    "code": 400,
    "message": "错误描述",
    "data": null
}
```

模块检查失败响应：

```json
{
    "code": 403,
    "message": "模块未安装或未启用",
    "data": {
        "module": "wechat",
        "installed": false,
        "tip": "请联系管理员安装该模块"
    }
}
```
