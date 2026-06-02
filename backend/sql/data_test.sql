/*
MySQL Backup
Database: cms_rsky_cn
Backup Time: 2026-06-02 21:32:11
*/

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `cms_rsky_cn`.`admin`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`advert`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`advert_position`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`api_custom_rules`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`api_output_rules`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`category`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`code_generator`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`code_generator_field`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`code_generator_injection`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`config`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`content`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`content_access_control`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`friendlink`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`friendlink_category`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`guestbook`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`menu`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`module`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`nav`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`page`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`permission`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`role`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`tag`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`user`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`user_group`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`user_group_relation`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_auto_reply`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_group`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_mass_send`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_material`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_menu`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_message`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_scene`;
DROP TABLE IF EXISTS `cms_rsky_cn`.`wechat_user`;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='管理员表';
CREATE TABLE `advert` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `position_id` int(11) NOT NULL DEFAULT '0' COMMENT '广告位ID',
  `title` varchar(100) NOT NULL COMMENT '广告标题',
  `type` varchar(20) NOT NULL DEFAULT 'image' COMMENT '广告类型 image/text/code',
  `content` text COMMENT '广告内容',
  `link` varchar(255) DEFAULT NULL COMMENT '跳转链接',
  `target` varchar(20) DEFAULT '_blank' COMMENT '打开方式',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `clicks` int(11) DEFAULT '0' COMMENT '点击次数',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `start_time` int(10) unsigned DEFAULT '0' COMMENT '开始时间',
  `end_time` int(10) unsigned DEFAULT '0' COMMENT '结束时间',
  `description` varchar(255) DEFAULT NULL COMMENT '广告描述',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `position_id` (`position_id`),
  KEY `status` (`status`),
  KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='广告表';
CREATE TABLE `advert_position` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '广告位名称',
  `slug` varchar(50) NOT NULL COMMENT '广告位标识',
  `width` int(11) DEFAULT '0' COMMENT '宽度',
  `height` int(11) DEFAULT '0' COMMENT '高度',
  `description` varchar(255) DEFAULT NULL COMMENT '广告位描述',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='广告位表';
CREATE TABLE `api_custom_rules` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '接口名称',
  `rule_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '接口标识键',
  `sql_template` text COLLATE utf8mb4_unicode_ci COMMENT 'SQL模板，支持{{param}}动态参数',
  `cache_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否启用缓存 1启用 0不启用',
  `cache_ttl` int(11) NOT NULL DEFAULT '300' COMMENT '缓存有效期(秒)',
  `max_rows` int(11) NOT NULL DEFAULT '1000' COMMENT '最大返回行数',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '接口描述',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_rule_key` (`rule_key`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='自定义API接口规则表';
CREATE TABLE `api_output_rules` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则名称',
  `rule_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则标识键',
  `table_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'content' COMMENT '关联数据表名',
  `output_fields` text COLLATE utf8mb4_unicode_ci COMMENT '列表输出字段配置(JSON)',
  `detail_fields` text COLLATE utf8mb4_unicode_ci COMMENT '详情输出字段配置(JSON)',
  `filter_conditions` text COLLATE utf8mb4_unicode_ci COMMENT '过滤条件配置(JSON)',
  `order_rule` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'id DESC' COMMENT '排序规则',
  `page_size` int(11) NOT NULL DEFAULT '10' COMMENT '每页条数',
  `max_page_size` int(11) NOT NULL DEFAULT '100' COMMENT '最大每页条数',
  `allow_detail` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否允许详情查询 1允许 0不允许',
  `enable_cache` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否启用缓存 1启用 0不启用',
  `cache_ttl` int(11) NOT NULL DEFAULT '300' COMMENT '缓存有效期(秒)',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '规则描述',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_rule_key` (`rule_key`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='API输出规则表';
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '分类名称',
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '分类别名',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '分类描述',
  `parent_id` int(11) NOT NULL DEFAULT '0' COMMENT '父级ID，0表示顶级',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='内容分类表';
CREATE TABLE `code_generator` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name_zh` varchar(100) NOT NULL COMMENT '插件中文名',
  `name_en` varchar(100) NOT NULL COMMENT '插件英文名(目录名)',
  `description` varchar(500) DEFAULT '' COMMENT '描述',
  `icon` varchar(50) DEFAULT '' COMMENT '图标',
  `table_name` varchar(100) NOT NULL COMMENT '数据表名',
  `table_comment` varchar(200) DEFAULT '' COMMENT '表注释',
  `search_fields` varchar(500) DEFAULT '' COMMENT '可搜索字段(逗号分隔)',
  `status` tinyint(1) DEFAULT '0' COMMENT '状态: 0=未生成, 1=已生成, 2=已卸载',
  `sort` int(5) DEFAULT '0' COMMENT '排序',
  `backup_path` varchar(500) DEFAULT '' COMMENT '备份目录路径',
  `generate_time` datetime DEFAULT NULL COMMENT '代码生成时间',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_en` (`name_en`),
  UNIQUE KEY `table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='代码生成配置表';
CREATE TABLE `code_generator_field` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `generator_id` int(10) unsigned NOT NULL COMMENT '所属生成器ID',
  `field_name` varchar(100) NOT NULL COMMENT '字段名',
  `field_type` varchar(50) NOT NULL DEFAULT 'varchar' COMMENT '数据库字段类型',
  `field_length` varchar(50) DEFAULT '255' COMMENT '字段长度/值',
  `field_default` varchar(200) DEFAULT '' COMMENT '默认值',
  `is_null` tinyint(1) DEFAULT '1' COMMENT '是否允许为空',
  `field_comment` varchar(200) DEFAULT '' COMMENT '字段注释',
  `is_primary` tinyint(1) DEFAULT '0' COMMENT '是否主键',
  `is_auto_increment` tinyint(1) DEFAULT '0' COMMENT '是否自增',
  `is_searchable` tinyint(1) DEFAULT '0' COMMENT '是否可搜索',
  `form_type` varchar(50) DEFAULT 'text' COMMENT '表单类型: text,textarea,number,date,datetime,select,radio,checkbox,image,file,other',
  `form_options` text COMMENT '表单选项(JSON格式,用于下拉/单选/多选)',
  `is_required` tinyint(1) DEFAULT '0' COMMENT '表单是否必填',
  `is_list_column` tinyint(1) DEFAULT '1' COMMENT '是否在列表显示',
  `list_width` varchar(20) DEFAULT '' COMMENT '列表列宽',
  `sort` int(5) DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`),
  KEY `generator_id` (`generator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='代码生成字段配置表';
CREATE TABLE `code_generator_injection` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `generator_id` int(10) unsigned NOT NULL COMMENT '所属生成器ID',
  `file_path` varchar(500) NOT NULL COMMENT '文件路径(相对项目根目录)',
  `file_type` varchar(20) NOT NULL COMMENT '文件类型: created=新建, modified=修改',
  `injection_type` varchar(50) DEFAULT '' COMMENT '注入类型: controller,model,sql,vue,route,config',
  `marker` varchar(100) DEFAULT '' COMMENT '注入标记: CODEGEN-START:xxx',
  `backup_file` varchar(500) DEFAULT '' COMMENT '备份文件路径(仅modified类型)',
  `line_start` int(10) DEFAULT '0' COMMENT '注入起始行号',
  `line_end` int(10) DEFAULT '0' COMMENT '注入结束行号',
  `file_hash` varchar(64) DEFAULT '' COMMENT '文件内容哈希(用于检测手动修改)',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `generator_id` (`generator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='代码生成注入记录表';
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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='系统配置表';
CREATE TABLE `content` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint(5) unsigned NOT NULL DEFAULT '0',
  `userid` mediumint(8) unsigned NOT NULL DEFAULT '0',
  `username` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nickname` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `color` char(9) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `inputtime` int(10) unsigned NOT NULL DEFAULT '0',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  `keywords` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `click` mediumint(8) unsigned NOT NULL DEFAULT '0',
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `copyfrom` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `thumb` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `url` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `flag` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '1置顶,2头条,3特荐,4推荐,5热点,6幻灯,7跳转',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `system` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `listorder` tinyint(3) unsigned NOT NULL DEFAULT '1',
  `groupids_view` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '可见会员组ID列表，逗号分隔，0表示公开',
  `readpoint` smallint(5) unsigned NOT NULL DEFAULT '0' COMMENT '阅读收费',
  `is_push` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '是否百度推送',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_uuid` (`uuid`) USING BTREE,
  UNIQUE KEY `uk_slug` (`slug`) USING BTREE,
  KEY `status` (`status`,`listorder`) USING BTREE,
  KEY `catid` (`catid`,`status`) USING BTREE,
  KEY `userid` (`userid`,`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='内容表';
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
CREATE TABLE `friendlink` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `name` varchar(100) NOT NULL COMMENT '链接名称',
  `url` varchar(255) NOT NULL COMMENT '链接地址',
  `logo` varchar(255) DEFAULT NULL COMMENT '链接LOGO',
  `target` varchar(20) DEFAULT '_blank' COMMENT '打开方式',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='友情链接表';
CREATE TABLE `friendlink_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '分类名称',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='友情链接分类表';
CREATE TABLE `guestbook` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL DEFAULT '' COMMENT '主题',
  `booktime` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '添加时间',
  `name` varchar(30) NOT NULL DEFAULT '' COMMENT '名字',
  `grade` varchar(50) NOT NULL COMMENT '年级',
  `intention_time` varchar(50) DEFAULT NULL COMMENT '意向时间',
  `email` varchar(40) NOT NULL DEFAULT '' COMMENT '留言人电子邮箱',
  `mobile` varchar(11) NOT NULL DEFAULT '' COMMENT '留言人电话',
  `qq` varchar(11) NOT NULL DEFAULT '' COMMENT '留言人qq',
  `address` varchar(100) NOT NULL DEFAULT '' COMMENT '留言人地址',
  `bookmsg` text COMMENT '内容',
  `ip` varchar(20) NOT NULL DEFAULT '' COMMENT 'ip地址',
  `ischeck` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否审核',
  `isread` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否读过',
  `ispc` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1电脑,0手机',
  `replyid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '回复的id',
  `catid` tinyint(4) DEFAULT NULL COMMENT '栏目',
  `resourceid` int(11) DEFAULT NULL COMMENT '详情页面',
  `orientation` varchar(50) DEFAULT NULL COMMENT '页面位置',
  `site` varchar(200) DEFAULT NULL COMMENT '留言网址',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_booktime` (`booktime`) USING BTREE,
  KEY `index_ischeck` (`ischeck`) USING BTREE,
  KEY `index_replyid` (`replyid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='留言表';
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
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='菜单表';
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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
CREATE TABLE `page` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint(5) unsigned NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pagedir` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `keywords` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  `access_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'free' COMMENT '访问类型 free=免费 member=会员 group=指定组 user=指定用户',
  `access_group_ids` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '可访问的会员组ID列表，逗号分隔',
  `access_user_ids` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '可访问的用户ID列表，逗号分隔',
  `allow_guest_preview` tinyint(1) DEFAULT '0' COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int(11) DEFAULT '0' COMMENT '预览长度（字符数）',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_uuid` (`uuid`) USING BTREE,
  UNIQUE KEY `uk_slug` (`slug`) USING BTREE,
  KEY `catid` (`catid`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='单页面表';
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='角色表';
CREATE TABLE `tag` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '标签名称',
  `slug` varchar(50) NOT NULL COMMENT '标签别名',
  `description` varchar(255) DEFAULT NULL COMMENT '标签描述',
  `value` text COMMENT '标签值',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='标签表';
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='用户表';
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
CREATE TABLE `wechat_auto_reply` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `keyword` varchar(100) NOT NULL DEFAULT '' COMMENT '关键词',
  `match_type` tinyint(4) NOT NULL DEFAULT '0' COMMENT '匹配类型 0精确匹配 1模糊匹配',
  `reply_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '回复类型 text image news',
  `reply_content` text NOT NULL COMMENT '回复内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '媒体ID',
  `link_type` varchar(20) NOT NULL DEFAULT '' COMMENT '关联类型: content=内容详情, page=单页内容, nav=导航路径',
  `link_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '关联记录ID',
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `keyword` (`keyword`),
  KEY `status` (`status`),
  KEY `idx_link_type` (`link_type`),
  KEY `idx_link_id` (`link_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='自动回复规则表';
CREATE TABLE `wechat_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '分组名称',
  `count` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '粉丝数量',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信粉丝分组表';
CREATE TABLE `wechat_mass_send` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '消息标题',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型 text image news',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `send_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '发送时间',
  `status` tinyint(4) NOT NULL DEFAULT '0' COMMENT '状态 0未发送 1已发送 2发送中 3发送失败',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `msg_type` (`msg_type`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信群发消息记录表';
CREATE TABLE `wechat_material` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '素材标题',
  `type` varchar(20) NOT NULL DEFAULT 'image' COMMENT '素材类型',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '素材地址',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `thumb_url` varchar(255) NOT NULL DEFAULT '' COMMENT '缩略图地址',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '素材描述',
  `width` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '宽度',
  `height` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '高度',
  `duration` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '时长(秒)',
  `file_size` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '文件大小',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `media_id` (`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信素材表';
CREATE TABLE `wechat_menu` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '上级菜单ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '菜单名称',
  `type` varchar(20) NOT NULL DEFAULT 'click' COMMENT '菜单类型',
  `key` varchar(100) NOT NULL DEFAULT '' COMMENT '菜单KEY',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信菜单表';
CREATE TABLE `wechat_message` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `from_username` varchar(100) NOT NULL DEFAULT '' COMMENT '发送者用户名',
  `to_username` varchar(100) NOT NULL DEFAULT '' COMMENT '接收者用户名',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '媒体ID',
  `msg_id` varchar(50) NOT NULL DEFAULT '' COMMENT '消息ID',
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '状态 1已读 0未读',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `from_username` (`from_username`),
  KEY `msg_type` (`msg_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信消息表';
CREATE TABLE `wechat_scene` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '场景值',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '场景描述',
  `qr_code` varchar(255) NOT NULL DEFAULT '' COMMENT '二维码链接',
  `scan_count` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '扫码次数',
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `scene_id` (`scene_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信场景表';
CREATE TABLE `wechat_user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `user_id` int(11) DEFAULT NULL COMMENT '关联系统用户ID',
  `openid` varchar(100) NOT NULL DEFAULT '' COMMENT '用户OpenID',
  `unionid` varchar(100) NOT NULL DEFAULT '' COMMENT '用户UnionID',
  `nickname` varchar(100) NOT NULL DEFAULT '' COMMENT '昵称',
  `sex` tinyint(4) NOT NULL DEFAULT '0' COMMENT '性别 0未知 1男 2女',
  `city` varchar(50) NOT NULL DEFAULT '' COMMENT '城市',
  `country` varchar(50) NOT NULL DEFAULT '' COMMENT '国家',
  `province` varchar(50) NOT NULL DEFAULT '' COMMENT '省份',
  `language` varchar(50) NOT NULL DEFAULT '' COMMENT '语言',
  `headimgurl` varchar(500) NOT NULL DEFAULT '' COMMENT '头像地址',
  `subscribe_time` varchar(50) NOT NULL DEFAULT '' COMMENT '关注时间',
  `unsubscribe_time` varchar(50) NOT NULL DEFAULT '' COMMENT '取消关注时间',
  `remark` varchar(200) NOT NULL DEFAULT '' COMMENT '备注',
  `tagid_list` varchar(255) NOT NULL DEFAULT '' COMMENT '标签ID列表',
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '状态 1已关注 0已取消',
  `acid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '子公众号ID',
  `uniacid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '公众号ID',
  `groupid` varchar(60) NOT NULL DEFAULT '' COMMENT '粉丝分组ID',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `update_time` datetime NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `openid` (`openid`) USING BTREE,
  KEY `idx_user_id` (`user_id`) USING BTREE,
  KEY `idx_uniacid` (`uniacid`) USING BTREE,
  KEY `idx_ac` (`acid`) USING BTREE,
  KEY `idx_update_time` (`update_time`) USING BTREE,
  KEY `idx_nickname` (`nickname`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信粉丝表';
BEGIN;
LOCK TABLES `cms_rsky_cn`.`admin` WRITE;
DELETE FROM `cms_rsky_cn`.`admin`;
INSERT INTO `cms_rsky_cn`.`admin` (`id`,`username`,`nickname`,`password`,`email`,`mobile`,`phone`,`role_id`,`status`,`last_login_time`,`last_login_ip`,`create_time`,`update_time`) VALUES (1, 'admin', '超级管理员', '$2y$12$XeEd6N8h7P8UmVc4wsNfIuqFe9xkj6pErj7LfWR2FJRIKPZeqKp9e', '', '', '', 1, 1, NULL, '', '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, 'badboy', '随心所欲', '$2y$12$/4G4.Er9fiLLviSZjNU2CuAPFiYTKLWiuEfwbrOS2oOBwa6no6RdG', '', '', '', 2, 1, NULL, '', '2026-06-02 21:11:49', '2026-06-02 21:11:49')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`advert` WRITE;
DELETE FROM `cms_rsky_cn`.`advert`;
INSERT INTO `cms_rsky_cn`.`advert` (`id`,`position_id`,`title`,`type`,`content`,`link`,`target`,`sort`,`clicks`,`status`,`start_time`,`end_time`,`description`,`create_time`,`update_time`) VALUES (1, 1, '头部logo', 'image', '', '', '_blank', 1, 0, 1, 0, 0, '头部logo', '2026-06-02 21:15:32', '2026-06-02 21:21:29'),(2, 1, '尾部logo', 'image', '', '', '_blank', 0, 0, 1, 1780243200, 1782748800, '尾部logo', '2026-06-02 21:18:20', '2026-06-02 21:21:51')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`advert_position` WRITE;
DELETE FROM `cms_rsky_cn`.`advert_position`;
INSERT INTO `cms_rsky_cn`.`advert_position` (`id`,`name`,`slug`,`width`,`height`,`description`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, 'Logo', 'site_logo', 0, 0, 'Logo', 1, 1, '2026-06-02 21:01:20', '2026-06-02 21:17:07'),(2, 'Banner', 'site_banner', 0, 0, 'Banner', 2, 1, '2026-06-02 21:16:41', '2026-06-02 21:17:14')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`api_custom_rules` WRITE;
DELETE FROM `cms_rsky_cn`.`api_custom_rules`;
INSERT INTO `cms_rsky_cn`.`api_custom_rules` (`id`,`name`,`rule_key`,`sql_template`,`cache_enabled`,`cache_ttl`,`max_rows`,`status`,`sort`,`description`,`create_time`,`update_time`) VALUES (1, 'demo', 'rskydemo', 'SELECT value FROM content WHERE id= {{id|1}} ORDER BY id DESC', 0, 300, 1000, 1, 1, '测试接口', '2026-06-02 21:30:19', '2026-06-02 21:30:19'),(2, 'demo（副本）', 'rskydemo-copy', 'SELECT value FROM content WHERE id= {{id|1}} ORDER BY id DESC', 0, 300, 1000, 0, 1, '测试接口', '2026-06-02 21:30:19', '2026-06-02 21:30:19')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`api_output_rules` WRITE;
DELETE FROM `cms_rsky_cn`.`api_output_rules`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`category` WRITE;
DELETE FROM `cms_rsky_cn`.`category`;
INSERT INTO `cms_rsky_cn`.`category` (`id`,`name`,`slug`,`description`,`parent_id`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '站内资讯', '', '站内资讯', 0, 1, 1, '2026-06-02 21:24:18', '2026-06-02 21:24:18')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`code_generator` WRITE;
DELETE FROM `cms_rsky_cn`.`code_generator`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`code_generator_field` WRITE;
DELETE FROM `cms_rsky_cn`.`code_generator_field`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`code_generator_injection` WRITE;
DELETE FROM `cms_rsky_cn`.`code_generator_injection`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`config` WRITE;
DELETE FROM `cms_rsky_cn`.`config`;
INSERT INTO `cms_rsky_cn`.`config` (`id`,`group`,`key`,`value`,`description`,`type`,`sort`,`create_time`,`update_time`) VALUES (1, 'cms', 'site_name', 'RskyCMS', '网站名称', 'text', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, 'cms', 'site_logo', '', '网站Logo', 'text', 2, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, 'cms', 'site_keywords', '', '网站关键词', 'text', 3, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, 'cms', 'site_description', 'RskyCMS', '网站描述', 'text', 4, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, 'cms', 'site_copyright', 'RskyCMS', '版权信息', 'text', 5, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(6, 'cms', 'admin_email', '', '管理员邮箱', 'text', 6, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(7, 'cms', 'icp', '', 'ICP备案号', 'text', 7, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(8, 'cms', 'upload_type', 'local', '上传方式', 'select', 8, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(9, 'cms', 'upload_max_size', '10', '上传大小限制(MB)', 'number', 9, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(10, 'cms', 'upload_allow_ext', 'jpg,jpeg,png,gif,bmp,webp,svg', '允许上传类型', 'text', 10, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(11, 'cms', 'admin_ui_type', 'element', '后台UI主题', 'select', 11, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(17, 'wechat', 'wechat_appid', 'wx0501eb4ac50b4b3c', 'AppID', 'text', 1, '2026-06-02 21:01:38', '2026-06-02 21:26:54'),(18, 'wechat', 'wechat_appsecret', 'b8f7a52e4d774558eb99fe2e46966ab7', 'AppSecret', 'text', 2, '2026-06-02 21:01:38', '2026-06-02 21:26:54'),(19, 'wechat', 'wechat_token', 'rskycms_token_2026', 'Token', 'text', 3, '2026-06-02 21:01:38', '2026-06-02 21:26:54'),(20, 'wechat', 'wechat_aes_key', '', 'EncodingAESKey', 'text', 4, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(21, 'wechat', 'wechat_enabled', '0', '启用微信登录', 'boolean', 5, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(22, 'wechat', 'wechat_service_enabled', '0', '', 'text', 0, '2026-06-02 21:26:54', '2026-06-02 21:26:54'),(23, 'wechat', 'wechat_login_enabled', '0', '', 'text', 0, '2026-06-02 21:26:54', '2026-06-02 21:26:54'),(24, 'wechat', 'wechat_web_auth_enabled', '0', '', 'text', 0, '2026-06-02 21:26:54', '2026-06-02 21:26:54'),(25, 'wechat', 'wechat_encoding_aes_key', '', '', 'text', 0, '2026-06-02 21:26:54', '2026-06-02 21:26:54'),(26, 'wechat', 'wechat_auth_scope', 'snsapi_userinfo', '', 'text', 0, '2026-06-02 21:26:54', '2026-06-02 21:26:54')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`content` WRITE;
DELETE FROM `cms_rsky_cn`.`content`;
INSERT INTO `cms_rsky_cn`.`content` (`id`,`uuid`,`slug`,`catid`,`userid`,`username`,`nickname`,`title`,`seo_title`,`color`,`inputtime`,`updatetime`,`keywords`,`description`,`click`,`content`,`copyfrom`,`thumb`,`url`,`flag`,`status`,`system`,`listorder`,`groupids_view`,`readpoint`,`is_push`) VALUES (1, '6fe802209450a36be634a3731f957be2', '6529991d', 1, 0, '', '', '新站上线', '新站上线', '', 1780406698, 1780406698, '', '新站上线', 0, '<p>新站上线</p>', '', '', '', '1,2,3,4,5', 1, 0, 1, '0', 0, 0)
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`content_access_control` WRITE;
DELETE FROM `cms_rsky_cn`.`content_access_control`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`friendlink` WRITE;
DELETE FROM `cms_rsky_cn`.`friendlink`;
INSERT INTO `cms_rsky_cn`.`friendlink` (`id`,`category_id`,`name`,`url`,`logo`,`target`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, 1, 'RskyCMS', 'https://cms.rsky.cn', '', '_blank', 1, 1, '2026-06-02 21:23:05', '2026-06-02 21:23:05')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`friendlink_category` WRITE;
DELETE FROM `cms_rsky_cn`.`friendlink_category`;
INSERT INTO `cms_rsky_cn`.`friendlink_category` (`id`,`name`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '首页友情链接', 1, 1, '2026-06-02 21:22:29', '2026-06-02 21:22:29')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`guestbook` WRITE;
DELETE FROM `cms_rsky_cn`.`guestbook`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`menu` WRITE;
DELETE FROM `cms_rsky_cn`.`menu`;
INSERT INTO `cms_rsky_cn`.`menu` (`id`,`name`,`icon`,`path`,`component`,`parent_id`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '仪表盘', 'House', '/dashboard', 'Dashboard', 0, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, '系统管理', 'Setting', '', '', 0, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, '管理员管理', '', '/admin/list', 'AdminList', 2, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, '角色管理', '', '/role/list', 'RoleList', 2, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, '菜单管理', '', '/menu/list', 'MenuList', 2, 3, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(6, '前端导航', 'Navigation', '/nav/list', 'NavList', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(7, '模块管理', 'Grid', '', '', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(8, '模块列表', 'Grid', '/module/list', 'ModuleList', 7, 0, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(9, '系统配置', '', '/config/list', 'ConfigList', 2, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(10, '用户管理', 'User', '/system/user', 'UserList', 0, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(11, '万能API接口', 'Connection', '/module/customapi/list', 'CustomApiRuleList', 0, 11, 1, '2026-06-02 21:01:09', '2026-06-02 21:01:09'),(12, '接口管理', NULL, '/module/customapi/list', 'CustomApiRuleList', 11, 1, 1, '2026-06-02 21:01:09', '2026-06-02 21:01:09'),(13, '代码生成器', 'MagicStick', '/module/codegen/list', 'CodegenList', 0, 12, 1, '2026-06-02 21:01:13', '2026-06-02 21:01:13'),(14, '代码生成器', NULL, '/module/codegen/list', 'CodegenList', 13, 1, 1, '2026-06-02 21:01:13', '2026-06-02 21:01:13'),(15, '添加生成配置', NULL, '/module/codegen/add', 'CodegenAdd', 13, 2, 1, '2026-06-02 21:01:13', '2026-06-02 21:01:13'),(16, '标签管理', 'Goods', '/module/tag/config', 'ModuleConfig', 0, 13, 1, '2026-06-02 21:01:16', '2026-06-02 21:01:16'),(17, '模块配置', NULL, '/module/tag/config', 'ModuleConfig', 16, 0, 1, '2026-06-02 21:01:16', '2026-06-02 21:01:16'),(18, '标签管理', NULL, '/module/tag/list', 'TagList', 16, 0, 1, '2026-06-02 21:01:16', '2026-06-02 21:01:16'),(19, '广告管理', 'Ad', '/module/advert/config', 'ModuleConfig', 0, 14, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20'),(20, '模块配置', NULL, '/module/advert/config', 'ModuleConfig', 19, 0, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20'),(21, '广告位管理', NULL, '/module/advert/position/list', 'AdvertPositionList', 19, 0, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20'),(22, '广告列表', NULL, '/module/advert/list', 'AdvertList', 19, 0, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20'),(23, '友情链接', 'Link', '/module/friendlink/config', 'ModuleConfig', 0, 15, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24'),(24, '模块配置', NULL, '/module/friendlink/config', 'ModuleConfig', 23, 0, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24'),(25, '分类管理', NULL, '/module/friendlink/category/list', 'FriendlinkCategoryList', 23, 0, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24'),(26, '链接管理', NULL, '/module/friendlink/list', 'FriendlinkList', 23, 0, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24'),(27, '留言管理', 'Setting', '/module/guestbook/config', 'ModuleConfig', 0, 16, 1, '2026-06-02 21:01:27', '2026-06-02 21:01:27'),(28, '模块配置', NULL, '/module/guestbook/config', 'ModuleConfig', 27, 0, 1, '2026-06-02 21:01:27', '2026-06-02 21:01:27'),(29, '留言列表', NULL, '/module/guestbook/list', 'GuestbookList', 27, 0, 1, '2026-06-02 21:01:27', '2026-06-02 21:01:27'),(30, '单页面管理', 'Document', '/module/page/config', 'ModuleConfig', 0, 17, 1, '2026-06-02 21:01:31', '2026-06-02 21:01:31'),(31, '模块配置', NULL, '/module/page/config', 'ModuleConfig', 30, 0, 1, '2026-06-02 21:01:31', '2026-06-02 21:01:31'),(32, '单页面列表', NULL, '/module/page/list', 'PageList', 30, 1, 1, '2026-06-02 21:01:31', '2026-06-02 21:01:31'),(33, '内容管理', 'Document', '/module/content/config', 'ModuleConfig', 0, 18, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34'),(34, '模块配置', NULL, '/module/content/config', 'ModuleConfig', 33, 0, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34'),(35, '内容列表', NULL, '/module/content/list', 'ContentList', 33, 1, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34'),(36, '分类管理', NULL, '/module/content/category/list', 'CategoryList', 33, 2, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34'),(37, '接口规则', NULL, '/module/content/api-rules', 'ApiRuleList', 33, 3, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34'),(38, '微信管理', 'Tickets', '/module/wechat/config-base', 'ModuleConfig', 0, 19, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(39, '模块配置', NULL, '/module/wechat/config-base', 'ModuleConfig', 38, 0, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(40, '微信配置', NULL, '/module/wechat/config', 'WechatConfig', 38, 1, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(41, '分组管理', NULL, '/module/wechat/groups', 'WechatGroupList', 38, 2, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(42, '微信菜单', NULL, '/module/wechat/menu', 'WechatMenuList', 38, 3, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(43, '消息回复', NULL, '/module/wechat/auto-reply', 'AutoReplyList', 38, 4, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(44, '消息管理', NULL, '/module/wechat/messages', 'WechatMessageList', 38, 5, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(45, '微信场景', NULL, '/module/wechat/scenes', 'WechatSceneList', 38, 6, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(46, '素材管理', NULL, '/module/wechat/material', 'WechatMaterialList', 38, 7, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(47, '高级群发', NULL, '/module/wechat/mass-send', 'MassSendList', 38, 8, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38'),(48, '粉丝管理', NULL, '/module/wechat/users', 'WechatUserList', 38, 9, 1, '2026-06-02 21:01:38', '2026-06-02 21:01:38')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`module` WRITE;
DELETE FROM `cms_rsky_cn`.`module`;
INSERT INTO `cms_rsky_cn`.`module` (`id`,`code`,`name`,`description`,`version`,`author`,`icon`,`is_system`,`is_installed`,`status`,`sort`,`install_time`,`uninstall_time`,`create_time`,`update_time`) VALUES (1, 'customapi', '万能API接口', '自定义SQL查询API接口插件，支持通过配置SQL模板动态返回数据库数据', '1.0.0', 'RskyCMS', 'Connection', 0, 1, 1, 11, '2026-06-02 21:01:09', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:09'),(2, 'codegen', '代码生成器', '通过可视化配置自动生成CRUD代码和页面', '1.0.0', 'RskyCMS', 'MagicStick', 0, 1, 1, 12, '2026-06-02 21:01:13', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:13'),(3, 'tag', '标签管理', '全局自定义标签管理模块，用于管理站点全局变量（如电话号码、邮箱、公司名称、地址等），支持通过 [tag:slug] 占位符在内容中自动替换', '1.0.0', 'RskyCMS', 'Goods', 0, 1, 1, 13, '2026-06-02 21:01:16', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:16'),(4, 'advert', '广告管理', '广告管理模块，支持多广告位、图片/文字/自定义HTML三种广告类型，提供广告位管理、广告内容管理、点击统计与排序功能', '1.1.0', 'RskyCMS', 'Ad', 0, 1, 1, 14, '2026-06-02 21:01:20', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:20'),(5, 'friendlink', '友情链接', '友情链接管理模块，提供链接分类管理、友链增删改查、LOGO上传、排序及按分类自动分组展示功能', '1.0.0', 'RskyCMS', 'Link', 0, 1, 1, 15, '2026-06-02 21:01:24', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:24'),(6, 'guestbook', '留言管理', '留言管理模块，提供用户提交留言、后台审核管理、留言回复、联系方式记录及IP防刷机制', '1.0.0', 'RskyCMS', 'Setting', 0, 1, 1, 16, '2026-06-02 21:01:27', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:27'),(7, 'page', '单页面管理', '单页面管理模块，提供关于我们/联系方式等独立页面的增删改查、SEO优化、内容编辑及访问权限控制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 17, '2026-06-02 21:01:31', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:31'),(8, 'content', '内容管理', '内容管理模块，提供文章/新闻等内容的增删改查、栏目管理、API输出规则、会员组访问权限控制及UUID/Slug防爬取机制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 18, '2026-06-02 21:01:34', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:34'),(9, 'wechat', '微信管理', '微信公众号管理模块，提供微信配置、OAuth授权登录、自定义菜单、素材管理、自动回复、粉丝管理、群发消息及场景二维码功能', '1.0.0', 'RskyCMS', 'Tickets', 0, 1, 1, 19, '2026-06-02 21:01:38', NULL, '2026-06-02 20:56:20', '2026-06-02 21:01:38')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`nav` WRITE;
DELETE FROM `cms_rsky_cn`.`nav`;
INSERT INTO `cms_rsky_cn`.`nav` (`catid`,`catname`,`parentid`,`arrparentid`,`arrchildid`,`catdir`,`catimg`,`type`,`listorder`,`display`,`pclink`,`subtitle`,`category_urlrule`,`category_template`,`show_template`,`seo_title`,`seo_keywords`,`seo_description`,`target`,`create_time`) VALUES (1, '关于我们', 0, '0', '', '/about', '', 1, 0, 1, '', '关于我们', 0, '', '', '关于我们', '关于我们', '关于我们', 0, '2026-06-02 21:13:55')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`page` WRITE;
DELETE FROM `cms_rsky_cn`.`page`;
INSERT INTO `cms_rsky_cn`.`page` (`id`,`uuid`,`slug`,`catid`,`status`,`title`,`pagedir`,`keywords`,`description`,`content`,`updatetime`,`access_type`,`access_group_ids`,`access_user_ids`,`allow_guest_preview`,`preview_length`) VALUES (1, '108a049dae926536045e97af22053968', 'cda5e391', 1, 1, '关于我们', 'about', '关于我们', '关于我们', '<p>关于我们</p>', 1780406625, 'free', '', '', 0, 0)
;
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
INSERT INTO `cms_rsky_cn`.`role` (`id`,`name`,`description`,`permission_ids`,`status`,`create_time`,`update_time`) VALUES (1, '超级管理员', '拥有所有权限', '*', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, '开发者', '开发者', NULL, 1, '2026-06-02 21:11:29', '2026-06-02 21:11:29')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`tag` WRITE;
DELETE FROM `cms_rsky_cn`.`tag`;
INSERT INTO `cms_rsky_cn`.`tag` (`id`,`name`,`slug`,`description`,`value`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '网站名称', 'site_name', 'RskyCMS', 'RskyCMS', 1, 1, '2026-06-02 21:15:02', '2026-06-02 21:15:02')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`user` WRITE;
DELETE FROM `cms_rsky_cn`.`user`;
INSERT INTO `cms_rsky_cn`.`user` (`id`,`username`,`password`,`nickname`,`realname`,`email`,`mobile`,`phone`,`tel`,`avatar`,`openid`,`unionid`,`wechat_user_id`,`uniacid`,`default_group_id`,`vip`,`vip_expire_time`,`gender`,`birthyear`,`birthmonth`,`birthday`,`idcard`,`studentid`,`grade`,`address`,`zipcode`,`nationality`,`resideprovince`,`residecity`,`residedist`,`status`,`last_login_time`,`last_login_ip`,`create_time`,`update_time`) VALUES (1, 'badboy', '$2y$12$3Kh1ClQNnUNk8AZIvWoC8eum4iCQ3zl3TCVodvneVn0TuALM/A9FC', '随心所欲', '', 'hejmail@qq.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, 0, 0, 0, 0, '', '', '', '', '', '', '', '', '', 1, '2026-06-02 21:12:43', '127.0.0.1', '2026-06-02 21:12:31', '2026-06-02 21:12:44')
;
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
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_auto_reply` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_auto_reply`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_group` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_group`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_mass_send` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_mass_send`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_material` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_material`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_menu` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_menu`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_message` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_message`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_scene` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_scene`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`wechat_user` WRITE;
DELETE FROM `cms_rsky_cn`.`wechat_user`;
UNLOCK TABLES;
COMMIT;
