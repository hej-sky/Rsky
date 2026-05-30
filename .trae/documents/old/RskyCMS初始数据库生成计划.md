# RskyCMS 初始数据库生成计划

## 一、需求分析

基于 `cms_rsky_cn.sql` 数据库结构，生成一份初始库 SQL 文件，要求：

1. **以 cms_rsky_cn.sql 为准**：所有表结构与 `cms_rsky_cn.sql` 保持一致
2. **管理员表除外**：admin 表保持原有结构（包含 email、phone、last_login_time、last_login_ip 等字段）
3. **基础数据**：只初始化系统运行必需的最少数据
4. **排序连贯**：所有 `sort` 字段连续、无间断

## 二、表结构分析

### 核心基础表（需要包含）

| 表名 | 说明 | 是否需要初始数据 |
|------|------|-----------------|
| `admin` | 管理员表（保持原有结构） | ✅ 需要（1个默认管理员） |
| `role` | 角色表 | ✅ 需要（1个超级管理员角色） |
| `permission` | 权限表 | ✅ 需要（9条基础权限） |
| `menu` | 后台菜单表 | ✅ 需要（基础菜单，不含插件菜单） |
| `nav` | 前台栏目表 | ❌ 不需要（用户自行创建） |
| `user` | 前台用户表 | ❌ 不需要（空表即可） |
| `config` | 系统配置表 | ✅ 需要（基础系统配置） |
| `page` | 单页面表 | ❌ 不需要（用户自行创建） |
| `category` | 分类表 | ❌ 不需要（用户自行创建） |
| `content` | 内容表 | ❌ 不需要（用户自行创建） |
| `module` | 模块表 | ❌ 不需要（安装插件时自动注册） |

### 插件表（排除）

以下表属于插件，由插件安装时通过 `backend/modules/{plugin}/backend/sql/install.sql` 创建：

- `guestbook` - 留言表
- `tag` - 标签表
- `advert`, `advert_position` - 广告表
- `friendlink`, `friendlink_category` - 友情链接表
- `feedback` - 反馈表
- `survey` - 问卷调查表
- `wechat_*` 系列表 - 微信相关表

### 插件菜单分析

**结论：插件菜单不需要包含在初始库中。**

理由：
1. `ModuleService::install()` 方法在安装插件时会自动调用 `createModuleMenu()` 创建菜单
2. 插件菜单是通过 `ModuleService::getModuleMenuPaths()` 和 `getModuleMenuComponents()` 动态生成的
3. 初始库中包含"模块管理"这个父菜单即可，插件菜单由安装流程自动创建

## 三、表结构详情

### 1. 管理员表 `admin`（保持原有结构）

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

### 2. 角色表 `role`

```sql
CREATE TABLE `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '角色名称',
  `description` varchar(255) NULL DEFAULT NULL COMMENT '描述',
  `permission_ids` text NULL COMMENT '权限ID列表，逗号分隔',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='角色表';
```

### 3. 权限表 `permission`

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='权限表';
```

### 4. 菜单表 `menu`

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='菜单表';
```

### 5. 前台栏目表 `nav`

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 6. 前台用户表 `user`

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户表';
```

### 7. 系统配置表 `config`

```sql
CREATE TABLE `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group` varchar(50) NOT NULL COMMENT '配置分组',
  `key` varchar(100) NOT NULL COMMENT '配置键',
  `value` text NULL COMMENT '配置值',
  `description` varchar(255) NULL DEFAULT NULL COMMENT '配置描述',
  `type` varchar(20) NULL DEFAULT 'text' COMMENT '类型 text|number|boolean|array',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `group_key` (`group`, `key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统配置表';
```

### 8. 单页面表 `page`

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
```

### 9. 分类表 `category`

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='内容分类表';
```

### 10. 内容表 `content`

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 11. 模块表 `module`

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='模块表';
```

## 四、初始数据设计

### 1. 权限表 `permission`

基础权限（9条）：

| id | name | code | type | parent_id | sort |
|----|------|------|------|-----------|------|
| 1 | 系统管理 | system | menu | 0 | 1 |
| 2 | 管理员管理 | admin:list | menu | 1 | 1 |
| 3 | 角色管理 | role:list | menu | 1 | 2 |
| 4 | 权限管理 | permission:list | menu | 1 | 3 |
| 5 | 菜单管理 | menu:list | menu | 1 | 4 |
| 6 | 内容管理 | content | menu | 0 | 2 |
| 7 | 分类管理 | category:list | menu | 6 | 1 |
| 8 | 内容列表 | content:list | menu | 6 | 2 |
| 9 | 单页面管理 | page:list | menu | 6 | 3 |

**说明**：权限为树形结构，通过 `parent_id` 建立父子关系。

### 2. 角色表 `role`

| id | name | description | permission_ids | status |
|----|------|-------------|----------------|--------|
| 1 | 超级管理员 | 拥有所有权限 | * | 1 |

`permission_ids = '*'` 表示拥有所有权限。

### 3. 管理员表 `admin`

| id | username | password | nickname | role_id | status |
|----|----------|----------|----------|---------|--------|
| 1 | admin | password_hash('admin123') | 超级管理员 | 1 | 1 |

密码使用 PHP `password_hash('admin123', PASSWORD_DEFAULT)` 生成，当前固定值：
```
$2y$12$XeEd6N8h7P8UmVc4wsNfIuqFe9xkj6pErj7LfWR2FJRIKPZeqKp9e
```

### 4. 菜单表 `menu`

菜单按功能模块分组，`sort` 连续编号：

| id | name | icon | path | component | parent_id | sort |
|----|------|------|------|-----------|-----------|------|
| 1 | 仪表盘 | House | /dashboard | Dashboard | 0 | 1 |
| 2 | 系统管理 | Setting | | | 0 | 2 |
| 3 | 管理员管理 | | /admin/list | AdminList | 2 | 1 |
| 4 | 角色管理 | | /role/list | RoleList | 2 | 2 |
| 5 | 菜单管理 | | /menu/list | MenuList | 2 | 3 |
| 6 | 内容管理 | Document | | | 0 | 3 |
| 7 | 单页面管理 | | /page/list | PageList | 6 | 1 |
| 8 | 分类管理 | | /category/list | CategoryList | 6 | 2 |
| 9 | 内容管理 | | /content/list | ContentList | 6 | 3 |
| 10 | 模块管理 | Grid | | | 0 | 5 |
| 11 | 模块列表 | Grid | /module/list | ModuleList | 10 | 0 |
| 12 | 系统配置 | | /config/list | ConfigList | 2 | 4 |
| 13 | 用户管理 | User | /system/user | UserList | 0 | 4 |

**说明**：
- `sort` 在同一 `parent_id` 层级内连续编号
- 插件菜单不在此初始库中，由 `ModuleService::install()` 在安装时自动创建

### 5. 配置表 `config`

系统基础配置，按 `group` 分组，`sort` 连续编号：

| id | group | key | value | description | type | sort |
|----|-------|-----|-------|-------------|------|------|
| 1 | cms | site_name | RskyCMS | 网站名称 | text | 1 |
| 2 | cms | site_logo | | 网站Logo | text | 2 |
| 3 | cms | site_keywords | | 网站关键词 | text | 3 |
| 4 | cms | site_description | RskyCMS | 网站描述 | text | 4 |
| 5 | cms | site_copyright | RskyCMS | 版权信息 | text | 5 |
| 6 | cms | admin_email | | 管理员邮箱 | text | 6 |
| 7 | cms | icp | | ICP备案号 | text | 7 |
| 8 | cms | upload_type | local | 上传方式 | select | 8 |
| 9 | cms | upload_max_size | 10 | 上传大小限制(MB) | number | 9 |
| 10 | cms | upload_allow_ext | jpg,jpeg,png,gif,bmp,webp,svg | 允许上传类型 | text | 10 |
| 11 | cms | admin_ui_type | element | 后台UI主题 | select | 11 |

## 五、实施步骤

### 步骤 1：生成 `init.sql` 文件

在 `d:\gitee\rsky-cms\backend\sql\init.sql` 创建初始数据库文件。

文件结构：

```sql
-- RskyCMS 初始数据库
-- 版本: v1.0.0
-- 说明: 以 cms_rsky_cn.sql 为准，不包含管理员表数据
-- 使用方法: mysql -u root -p database_name < backend/sql/init.sql

-- 1. 创建核心表
-- 1.1 admin 表（保持原有结构）
-- 1.2 role 表
-- 1.3 permission 表
-- 1.4 menu 表
-- 1.5 nav 表
-- 1.6 user 表
-- 1.7 config 表
-- 1.8 page 表
-- 1.9 category 表
-- 1.10 content 表
-- 1.11 module 表

-- 2. 清空基础数据（确保可重复执行）
DELETE FROM `role`;
DELETE FROM `permission`;
DELETE FROM `menu`;
DELETE FROM `config`;

-- 3. 插入基础数据
-- 3.1 权限数据（9条基础权限）
-- 3.2 角色数据（1条：超级管理员）
-- 3.3 管理员数据（1条：admin/admin123）
-- 3.4 菜单数据（13条基础菜单）
-- 3.5 配置数据（11条基础配置）
```

### 步骤 2：密码处理

管理员密码 `admin123` 需要通过 PHP 的 `password_hash` 生成哈希值。

生成命令：
```bash
php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
```

生成的哈希值示例（每次运行会不同，使用固定值以便测试）：
```
$2y$12$XeEd6N8h7P8UmVc4wsNfIuqFe9xkj6pErj7LfWR2FJRIKPZeqKp9e
```

### 步骤 3：表结构参考

表结构以 `cms_rsky_cn.sql` 为准，管理员表除外保持原有结构。

## 六、验证方案

1. 执行 `mysql -u root -p database_name < backend/sql/init.sql`
2. 验证：
   - `SELECT COUNT(*) FROM admin` → 应为 1
   - `SELECT COUNT(*) FROM role` → 应为 1
   - `SELECT COUNT(*) FROM permission` → 应为 9
   - `SELECT COUNT(*) FROM menu` → 应为 13
   - `SELECT COUNT(*) FROM config` → 应为 11
   - 使用 admin/admin123 登录应成功

## 七、注意事项

1. 所有表结构以 `cms_rsky_cn.sql` 为准，管理员表除外保持原有结构
2. `module` 表结构需要包含，但不插入数据（插件安装时自动注册）
3. `nav`、`category`、`content`、`page`、`user` 表结构需要包含，但不插入数据
4. 所有 `sort` 字段按逻辑连续，不同表独立编号
5. `permission_ids` 使用 `'*'` 表示超级管理员拥有所有权限
6. `menu` 表新增 `icon` 字段，使用 Element Plus 图标名
7. `permission` 表新增 `type` 和 `parent_id` 字段，支持树形权限结构
8. `config` 表 group 字段统一使用 `cms` 分组
9. `content` 和 `page`、`nav` 表使用 MyISAM 引擎
10. `admin` 表保持 InnoDB 引擎，包含 email、phone、last_login_time、last_login_ip 字段
