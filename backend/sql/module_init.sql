/*
MySQL Backup
Database: cms_rsky_cn
Backup Time: 2026-06-02 21:00:29
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `cms_rsky_cn`.`admin`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`config`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`content_access_control`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`menu`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`module`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`module_permission`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`nav`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`permission`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`role`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`user`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`user_group`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`user_group_relation`;
CREATE TABLE `admin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码',
  `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
  `mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
  `phone` varchar(20) NOT NULL DEFAULT '' COMMENT '备用手机号',
  `role_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '角色ID',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `username` (`username`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='管理员表';
CREATE TABLE `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置分组',
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置键',
  `value` text COLLATE utf8mb4_unicode_ci COMMENT '配置值',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '配置描述',
  `type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'text' COMMENT '类型 text|number|boolean|array',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `group_key` (`group`,`key`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='系统配置表';
CREATE TABLE `content_access_control` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '配置ID',
  `content_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '内容类型 content=内容模块 page=单页模块',
  `target_id` int(11) NOT NULL COMMENT '目标ID，内容ID或单页ID',
  `target_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '目标类型 category=栏目 content=内容 page=单页',
  `access_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'free' COMMENT '访问类型 free=免费公开 member=所有会员 group=指定会员组 user=指定用户',
  `access_value` text COLLATE utf8mb4_unicode_ci COMMENT '访问配置值，JSON格式存储会员组ID列表或用户ID列表',
  `allow_guest_preview` tinyint(1) DEFAULT '0' COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int(11) DEFAULT '0' COMMENT '预览长度（字符数），0表示不允许预览',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_content_target` (`content_type`,`target_id`,`target_type`) USING BTREE,
  KEY `idx_content_type` (`content_type`) USING BTREE,
  KEY `idx_target_id` (`target_id`) USING BTREE,
  KEY `idx_target_type` (`target_type`) USING BTREE,
  KEY `idx_access_type` (`access_type`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='内容访问权限配置表';
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '菜单名称',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '图标',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '路由路径',
  `component` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '组件路径',
  `parent_id` int(11) DEFAULT '0' COMMENT '父级ID',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1显示 0隐藏',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='菜单表';
CREATE TABLE `module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块代码',
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块名称',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '模块描述',
  `version` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '1.0.0' COMMENT '模块版本',
  `author` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'RskyCMS' COMMENT '作者',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '图标',
  `is_system` tinyint(1) DEFAULT '0' COMMENT '是否系统模块',
  `is_installed` tinyint(1) DEFAULT '0' COMMENT '是否已安装',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `install_time` datetime DEFAULT NULL COMMENT '安装时间',
  `uninstall_time` datetime DEFAULT NULL COMMENT '卸载时间',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `code` (`code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='模块表';
CREATE TABLE `nav` (
  `catid` smallint(6) NOT NULL AUTO_INCREMENT,
  `catname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `parentid` smallint(6) NOT NULL DEFAULT '0',
  `arrparentid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `arrchildid` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `catdir` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `catimg` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `type` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `listorder` smallint(6) NOT NULL DEFAULT '0',
  `display` tinyint(3) unsigned NOT NULL DEFAULT '1',
  `pclink` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `subtitle` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '副标题',
  `category_urlrule` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'URL规则',
  `category_template` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `show_template` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_keywords` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_description` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `target` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '打开方式 0当前窗口 1新窗口',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`catid`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
CREATE TABLE `permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限名称',
  `code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限代码',
  `type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'menu' COMMENT '类型 menu|button',
  `parent_id` int(11) DEFAULT '0' COMMENT '父级ID',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `code` (`code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='权限表';
CREATE TABLE `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '角色名称',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '描述',
  `permission_ids` text COLLATE utf8mb4_unicode_ci COMMENT '权限ID列表，逗号分隔',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='角色表';
CREATE TABLE `module_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL COMMENT '角色ID',
  `module_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块代码',
  `can_install` tinyint(1) NOT NULL DEFAULT '0' COMMENT '允许安装 1是 0否',
  `can_uninstall` tinyint(1) NOT NULL DEFAULT '0' COMMENT '允许卸载 1是 0否',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `role_module` (`role_id`,`module_code`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='模块操作权限表';
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '用户ID',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '用户名',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码',
  `nickname` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '昵称',
  `realname` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '真实姓名',
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '邮箱',
  `mobile` varchar(18) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '手机号',
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '手机号2',
  `tel` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '电话',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '头像',
  `openid` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '微信openid',
  `unionid` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '微信unionid',
  `wechat_user_id` int(10) unsigned DEFAULT NULL COMMENT '关联微信粉丝ID',
  `uniacid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '公众号ID',
  `default_group_id` int(11) DEFAULT NULL COMMENT '默认会员组ID',
  `vip` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'VIP等级',
  `vip_expire_time` datetime DEFAULT NULL COMMENT 'VIP过期时间',
  `gender` tinyint(1) NOT NULL DEFAULT '0' COMMENT '性别 0未知 1男 2女',
  `birthyear` smallint(6) unsigned NOT NULL DEFAULT '0' COMMENT '出生年',
  `birthmonth` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '出生月',
  `birthday` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '出生日',
  `idcard` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '身份证号',
  `studentid` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '学号',
  `grade` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '年级',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '地址',
  `zipcode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '邮编',
  `nationality` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '国籍',
  `resideprovince` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住省份',
  `residecity` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住城市',
  `residedist` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住区县',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '最后登录IP',
  `create_time` timestamp NULL DEFAULT NULL COMMENT '创建时间',
  `update_time` timestamp NULL DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `mobile` (`mobile`) USING BTREE,
  UNIQUE KEY `email` (`email`) USING BTREE,
  UNIQUE KEY `openid` (`openid`) USING BTREE,
  KEY `idx_wechat_user_id` (`wechat_user_id`) USING BTREE,
  KEY `idx_uniacid` (`uniacid`) USING BTREE,
  KEY `idx_default_group_id` (`default_group_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='用户表';
CREATE TABLE `user_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '会员组ID',
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '会员组名称',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '会员组描述',
  `level` int(11) DEFAULT '0' COMMENT '会员等级，数字越大权限越高',
  `price` decimal(10,2) DEFAULT '0.00' COMMENT '会员价格（元）',
  `duration_days` int(11) DEFAULT '0' COMMENT '有效期天数，0表示永久',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `idx_status` (`status`) USING BTREE,
  KEY `idx_level` (`level`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='会员组表';
CREATE TABLE `user_group_relation` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '关联ID',
  `user_id` int(11) NOT NULL COMMENT '用户ID',
  `group_id` int(11) NOT NULL COMMENT '会员组ID',
  `expire_time` datetime DEFAULT NULL COMMENT '过期时间，NULL表示永久有效',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_user_group` (`user_id`,`group_id`) USING BTREE,
  KEY `idx_user_id` (`user_id`) USING BTREE,
  KEY `idx_group_id` (`group_id`) USING BTREE,
  KEY `idx_expire_time` (`expire_time`) USING BTREE,
  CONSTRAINT `fk_ugr_group` FOREIGN KEY (`group_id`) REFERENCES `user_group` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ugr_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='用户会员组关联表';
BEGIN;
LOCK TABLES `cms_rsky_cn`.`admin` WRITE;
DELETE FROM `cms_rsky_cn`.`admin`;
INSERT INTO `cms_rsky_cn`.`admin` (`id`,`username`,`nickname`,`password`,`email`,`mobile`,`phone`,`role_id`,`status`,`last_login_time`,`last_login_ip`,`create_time`,`update_time`) VALUES (1, 'admin', '超级管理员', '$2y$12$XeEd6N8h7P8UmVc4wsNfIuqFe9xkj6pErj7LfWR2FJRIKPZeqKp9e', '', '', '', 1, 1, NULL, '', '2026-05-26 20:08:28', '2026-05-26 20:08:28')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`config` WRITE;
DELETE FROM `cms_rsky_cn`.`config`;
INSERT INTO `cms_rsky_cn`.`config` (`id`,`group`,`key`,`value`,`description`,`type`,`sort`,`create_time`,`update_time`) VALUES (1, 'cms', 'site_name', 'RskyCMS', '网站名称', 'text', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, 'cms', 'site_logo', '', '网站Logo', 'text', 2, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, 'cms', 'site_keywords', '', '网站关键词', 'text', 3, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, 'cms', 'site_description', 'RskyCMS', '网站描述', 'text', 4, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, 'cms', 'site_copyright', 'RskyCMS', '版权信息', 'text', 5, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(6, 'cms', 'admin_email', '', '管理员邮箱', 'text', 6, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(7, 'cms', 'icp', '', 'ICP备案号', 'text', 7, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(8, 'cms', 'upload_type', 'local', '上传方式', 'select', 8, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(9, 'cms', 'upload_max_size', '10', '上传大小限制(MB)', 'number', 9, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(10, 'cms', 'upload_allow_ext', 'jpg,jpeg,png,gif,bmp,webp,svg', '允许上传类型', 'text', 10, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(11, 'cms', 'admin_ui_type', 'element', '后台UI主题', 'select', 11, '2026-05-26 20:08:28', '2026-05-26 20:08:28')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`content_access_control` WRITE;
DELETE FROM `cms_rsky_cn`.`content_access_control`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`menu` WRITE;
DELETE FROM `cms_rsky_cn`.`menu`;
INSERT INTO `cms_rsky_cn`.`menu` (`id`,`name`,`icon`,`path`,`component`,`parent_id`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '仪表盘', 'House', '/dashboard', 'Dashboard', 0, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, '系统管理', 'Setting', '', '', 0, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, '管理员管理', '', '/admin/list', 'AdminList', 2, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, '角色管理', '', '/role/list', 'RoleList', 2, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, '菜单管理', '', '/menu/list', 'MenuList', 2, 3, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(6, '前端导航', 'Navigation', '/nav/list', 'NavList', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(7, '模块管理', 'Grid', '', '', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(8, '模块列表', 'Grid', '/module/list', 'ModuleList', 7, 0, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(9, '系统配置', '', '/config/list', 'ConfigList', 2, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(10, '用户管理', 'User', '/system/user', 'UserList', 0, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`module` WRITE;
DELETE FROM `cms_rsky_cn`.`module`;
INSERT INTO `cms_rsky_cn`.`module` (`id`,`code`,`name`,`description`,`version`,`author`,`icon`,`is_system`,`is_installed`,`status`,`sort`,`install_time`,`uninstall_time`,`create_time`,`update_time`) VALUES (1, 'customapi', '万能API接口', '自定义SQL查询API接口插件，支持通过配置SQL模板动态返回数据库数据', '1.0.0', 'RskyCMS', 'Connection', 0, 0, 1, 11, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(2, 'codegen', '代码生成器', '通过可视化配置自动生成CRUD代码和页面', '1.0.0', 'RskyCMS', 'MagicStick', 0, 0, 1, 12, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(3, 'tag', '标签管理', '全局自定义标签管理模块，用于管理站点全局变量（如电话号码、邮箱、公司名称、地址等），支持通过 [tag:slug] 占位符在内容中自动替换', '1.0.0', 'RskyCMS', 'Goods', 0, 0, 1, 13, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(4, 'advert', '广告管理', '广告管理模块，支持多广告位、图片/文字/自定义HTML三种广告类型，提供广告位管理、广告内容管理、点击统计与排序功能', '1.1.0', 'RskyCMS', 'Ad', 0, 0, 1, 14, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(5, 'friendlink', '友情链接', '友情链接管理模块，提供链接分类管理、友链增删改查、LOGO上传、排序及按分类自动分组展示功能', '1.0.0', 'RskyCMS', 'Link', 0, 0, 1, 15, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(6, 'guestbook', '留言管理', '留言管理模块，提供用户提交留言、后台审核管理、留言回复、联系方式记录及IP防刷机制', '1.0.0', 'RskyCMS', 'Setting', 0, 0, 1, 16, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(7, 'page', '单页面管理', '单页面管理模块，提供关于我们/联系方式等独立页面的增删改查、SEO优化、内容编辑及访问权限控制', '1.0.0', 'RskyCMS', 'Document', 0, 0, 1, 17, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(8, 'content', '内容管理', '内容管理模块，提供文章/新闻等内容的增删改查、栏目管理、API输出规则、会员组访问权限控制及UUID/Slug防爬取机制', '1.0.0', 'RskyCMS', 'Document', 0, 0, 1, 18, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20'),(9, 'wechat', '微信管理', '微信公众号管理模块，提供微信配置、OAuth授权登录、自定义菜单、素材管理、自动回复、粉丝管理、群发消息及场景二维码功能', '1.0.0', 'RskyCMS', 'Tickets', 0, 0, 1, 19, NULL, NULL, '2026-06-02 20:56:20', '2026-06-02 20:56:20')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`nav` WRITE;
DELETE FROM `cms_rsky_cn`.`nav`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`permission` WRITE;
DELETE FROM `cms_rsky_cn`.`permission`;
INSERT INTO `cms_rsky_cn`.`permission` (`id`,`name`,`code`,`type`,`parent_id`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '系统管理', 'system', 'menu', 0, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, '管理员管理', 'admin:list', 'menu', 1, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, '角色管理', 'role:list', 'menu', 1, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, '权限管理', 'permission:list', 'menu', 1, 3, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, '菜单管理', 'menu:list', 'menu', 1, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`role` WRITE;
DELETE FROM `cms_rsky_cn`.`role`;
INSERT INTO `cms_rsky_cn`.`role` (`id`,`name`,`description`,`permission_ids`,`status`,`create_time`,`update_time`) VALUES (1, '超级管理员', '拥有所有权限', '*', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`user` WRITE;
DELETE FROM `cms_rsky_cn`.`user`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`user_group` WRITE;
DELETE FROM `cms_rsky_cn`.`user_group`;
INSERT INTO `cms_rsky_cn`.`user_group` (`id`,`name`,`description`,`level`,`price`,`duration_days`,`status`,`sort`,`create_time`,`update_time`) VALUES (1, '免费会员', '所有注册用户默认组', 0, 0.00, 0, 1, 0, '2026-05-28 22:38:44', '2026-05-28 22:38:44'),(2, '普通会员', '付费普通会员', 10, 99.00, 365, 1, 1, '2026-05-28 22:38:44', '2026-05-28 22:38:44'),(3, '高级会员', '付费高级会员', 20, 199.00, 365, 1, 2, '2026-05-28 22:38:44', '2026-05-28 22:38:44'),(4, 'VIP会员', 'VIP尊享会员', 30, 399.00, 365, 1, 3, '2026-05-28 22:38:44', '2026-05-28 22:38:44')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`user_group_relation` WRITE;
DELETE FROM `cms_rsky_cn`.`user_group_relation`;
UNLOCK TABLES;
COMMIT;
