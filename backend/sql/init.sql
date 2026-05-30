-- ============================================================
-- RskyCMS 初始数据库
-- 版本: v1.0.0
-- 说明: 核心初始化脚本，不包含插件表，以 cms_rsky_cn.sql 为准
-- 使用方法: mysql -u root -p database_name < backend/sql/init.sql
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. 创建核心基础表
-- ============================================================

-- 1.1 管理员表（保持原有结构，不随 cms_rsky_cn.sql 变更）
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码',
  `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
  `mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
  `role_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '角色ID',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';

-- 1.2 角色表
DROP TABLE IF EXISTS `role`;
CREATE TABLE `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '角色名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '描述',
  `permission_ids` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '权限ID列表，逗号分隔',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='角色表' ROW_FORMAT=DYNAMIC;

-- 1.3 权限表
DROP TABLE IF EXISTS `permission`;
CREATE TABLE `permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限名称',
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限代码',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'menu' COMMENT '类型 menu|button',
  `parent_id` int(11) NULL DEFAULT 0 COMMENT '父级ID',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `code` (`code`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='权限表' ROW_FORMAT=DYNAMIC;

-- 1.4 菜单表
DROP TABLE IF EXISTS `menu`;
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '菜单名称',
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '图标',
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '路由路径',
  `component` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '组件路径',
  `parent_id` int(11) NULL DEFAULT 0 COMMENT '父级ID',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1显示 0隐藏',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='菜单表' ROW_FORMAT=DYNAMIC;

-- 1.5 前台栏目表（系统核心栏目，不随内容插件）
DROP TABLE IF EXISTS `nav`;
CREATE TABLE `nav`  (
  `catid` smallint(6) NOT NULL AUTO_INCREMENT,
  `catname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `parentid` smallint(6) NOT NULL DEFAULT 0,
  `arrparentid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `arrchildid` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `catdir` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `catimg` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `type` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `listorder` smallint(6) NOT NULL DEFAULT 0,
  `display` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `pclink` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `subtitle` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '副标题',
  `category_urlrule` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'URL规则',
  `category_template` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `show_template` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_keywords` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_description` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `target` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT '打开方式 0当前窗口 1新窗口',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`catid`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- 1.6 前台用户表
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
 `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '用户ID',
 `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '用户名',
 `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码',
 `nickname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '昵称',
 `realname` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '真实姓名',
 `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '邮箱',
 `mobile` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '手机号',
 `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '手机号2',
 `tel` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '电话',
 `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '头像',
 `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '微信openid',
 `unionid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '微信unionid',
 `wechat_user_id` int(10) UNSIGNED NULL DEFAULT NULL COMMENT '关联微信粉丝ID',
 `uniacid` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '公众号ID',
 `default_group_id` int(11) NULL DEFAULT NULL COMMENT '默认会员组ID',
 `vip` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'VIP等级',
 `vip_expire_time` datetime NULL DEFAULT NULL COMMENT 'VIP过期时间',
 `gender` tinyint(1) NOT NULL DEFAULT 0 COMMENT '性别 0未知 1男 2女',
 `birthyear` smallint(6) UNSIGNED NOT NULL DEFAULT 0 COMMENT '出生年',
 `birthmonth` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT '出生月',
 `birthday` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT '出生日',
 `idcard` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '身份证号',
 `studentid` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '学号',
 `grade` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '年级',
 `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '地址',
 `zipcode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '邮编',
 `nationality` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '国籍',
 `resideprovince` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住省份',
 `residecity` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住城市',
 `residedist` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住区县',
 `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
 `last_login_time` datetime NULL DEFAULT NULL COMMENT '最后登录时间',
 `last_login_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '最后登录IP',
 `create_time` timestamp NULL COMMENT '创建时间',
 `update_time` timestamp NULL COMMENT '更新时间',
 PRIMARY KEY (`id`) USING BTREE,
 UNIQUE INDEX `mobile`(`mobile`),
 UNIQUE INDEX `email`(`email`),
 UNIQUE INDEX `openid`(`openid`),
 INDEX `idx_wechat_user_id`(`wechat_user_id`),
 INDEX `idx_uniacid`(`uniacid`),
 INDEX `idx_default_group_id`(`default_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户表' ROW_FORMAT=DYNAMIC;

-- 1.7 系统配置表
DROP TABLE IF EXISTS `config`;
CREATE TABLE `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置分组',
  `key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置键',
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '配置值',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '配置描述',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'text' COMMENT '类型 text|number|boolean|array',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `group_key` (`group`, `key`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统配置表' ROW_FORMAT=DYNAMIC;

-- 1.8 模块表（系统核心表，管理所有插件模块）
DROP TABLE IF EXISTS `module`;
CREATE TABLE `module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块代码',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '模块描述',
  `version` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT '1.0.0' COMMENT '模块版本',
  `author` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'RskyCMS' COMMENT '作者',
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT '' COMMENT '图标',
  `is_system` tinyint(1) NULL DEFAULT 0 COMMENT '是否系统模块',
  `is_installed` tinyint(1) NULL DEFAULT 0 COMMENT '是否已安装',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `install_time` datetime NULL DEFAULT NULL COMMENT '安装时间',
  `uninstall_time` datetime NULL DEFAULT NULL COMMENT '卸载时间',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `code` (`code`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='模块表' ROW_FORMAT=DYNAMIC;

-- ============================================================
-- 2. 清空基础数据（确保可重复执行）
-- ============================================================

DELETE FROM `role`;
DELETE FROM `permission`;
DELETE FROM `menu`;
DELETE FROM `config`;

-- ============================================================
-- 3. 插入基础数据
-- ============================================================

-- 3.1 权限数据（基础系统权限，插件权限由插件安装时添加）
INSERT INTO `permission` (`id`, `name`, `code`, `type`, `parent_id`, `sort`, `status`) VALUES
(1, '系统管理', 'system', 'menu', 0, 1, 1),
(2, '管理员管理', 'admin:list', 'menu', 1, 1, 1),
(3, '角色管理', 'role:list', 'menu', 1, 2, 1),
(4, '权限管理', 'permission:list', 'menu', 1, 3, 1),
(5, '菜单管理', 'menu:list', 'menu', 1, 4, 1);

-- 3.2 角色数据
INSERT INTO `role` (`id`, `name`, `description`, `permission_ids`, `status`) VALUES
(1, '超级管理员', '拥有所有权限', '*', 1);

-- 3.3 管理员数据（1条：admin/admin123）
-- 密码使用 password_hash('admin123', PASSWORD_DEFAULT) 生成
INSERT INTO `admin` (`id`, `username`, `nickname`, `password`, `email`, `mobile`, `role_id`, `status`) VALUES
(1, 'admin', '超级管理员', '$2y$12$XeEd6N8h7P8UmVc4wsNfIuqFe9xkj6pErj7LfWR2FJRIKPZeqKp9e', '', '', 1, 1);

-- 3.4 菜单数据（基础系统菜单，插件菜单由插件安装时添加）
INSERT INTO `menu` (`id`, `name`, `icon`, `path`, `component`, `parent_id`, `sort`, `status`) VALUES
(1, '仪表盘', 'House', '/dashboard', 'Dashboard', 0, 1, 1),
(2, '系统管理', 'Setting', '', '', 0, 2, 1),
(3, '管理员管理', '', '/admin/list', 'AdminList', 2, 1, 1),
(4, '角色管理', '', '/role/list', 'RoleList', 2, 2, 1),
(5, '菜单管理', '', '/menu/list', 'MenuList', 2, 3, 1),
(6, '前台导航', 'Navigation', '/nav/list', 'NavList', 2, 5, 1),
(7, '模块管理', 'Grid', '', '', 0, 5, 1),
(8, '模块列表', 'Grid', '/module/list', 'ModuleList', 5, 0, 1),
(9, '系统配置', '', '/config/list', 'ConfigList', 2, 4, 1),
(10, '用户管理', 'User', '/system/user', 'UserList', 0, 4, 1);

-- 3.5 配置数据
INSERT INTO `config` (`id`, `group`, `key`, `value`, `description`, `type`, `sort`) VALUES
(1, 'cms', 'site_name', 'RskyCMS', '网站名称', 'text', 1),
(2, 'cms', 'site_logo', '', '网站Logo', 'text', 2),
(3, 'cms', 'site_keywords', '', '网站关键词', 'text', 3),
(4, 'cms', 'site_description', 'RskyCMS', '网站描述', 'text', 4),
(5, 'cms', 'site_copyright', 'RskyCMS', '版权信息', 'text', 5),
(6, 'cms', 'admin_email', '', '管理员邮箱', 'text', 6),
(7, 'cms', 'icp', '', 'ICP备案号', 'text', 7),
(8, 'cms', 'upload_type', 'local', '上传方式', 'select', 8),
(9, 'cms', 'upload_max_size', '10', '上传大小限制(MB)', 'number', 9),
(10, 'cms', 'upload_allow_ext', 'jpg,jpeg,png,gif,bmp,webp,svg', '允许上传类型', 'text', 10),
(11, 'cms', 'admin_ui_type', 'element', '后台UI主题', 'select', 11);

-- ============================================================
-- 初始化完成
-- ============================================================

SET FOREIGN_KEY_CHECKS = 1;
