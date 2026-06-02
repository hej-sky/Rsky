/*
MySQL Backup
Database: cms_rsky_cn
Backup Time: 2026-06-01 10:39:38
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
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '昵称',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '密码',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '邮箱',
  `mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '手机号',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '备用手机号',
  `role_id` int unsigned NOT NULL DEFAULT '0' COMMENT '角色ID',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `username` (`username`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC COMMENT='管理员表';
CREATE TABLE `advert` (
  `id` int NOT NULL AUTO_INCREMENT,
  `position_id` int NOT NULL DEFAULT '0' COMMENT '广告位ID',
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '广告标题',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'image' COMMENT '广告类型 image/text/code',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci COMMENT '广告内容',
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '跳转链接',
  `target` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '_blank' COMMENT '打开方式',
  `sort` int DEFAULT '0' COMMENT '排序',
  `clicks` int DEFAULT '0' COMMENT '点击次数',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `start_time` int unsigned DEFAULT '0' COMMENT '开始时间',
  `end_time` int unsigned DEFAULT '0' COMMENT '结束时间',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '广告描述',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `position_id` (`position_id`),
  KEY `status` (`status`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='广告表';
CREATE TABLE `advert_position` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '广告位名称',
  `slug` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '广告位标识',
  `width` int DEFAULT '0' COMMENT '宽度',
  `height` int DEFAULT '0' COMMENT '高度',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '广告位描述',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='广告位表';
CREATE TABLE `api_custom_rules` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '接口名称',
  `rule_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '接口标识键',
  `sql_template` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'SQL模板，支持{{param}}动态参数',
  `cache_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否启用缓存 1启用 0不启用',
  `cache_ttl` int NOT NULL DEFAULT '300' COMMENT '缓存有效期(秒)',
  `max_rows` int NOT NULL DEFAULT '1000' COMMENT '最大返回行数',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `sort` int NOT NULL DEFAULT '0' COMMENT '排序',
  `description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '接口描述',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_rule_key` (`rule_key`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='自定义API接口规则表';
CREATE TABLE `api_output_rules` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则名称',
  `rule_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则标识键',
  `table_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'content' COMMENT '关联数据表名',
  `output_fields` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '列表输出字段配置(JSON)',
  `detail_fields` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '详情输出字段配置(JSON)',
  `filter_conditions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '过滤条件配置(JSON)',
  `order_rule` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'id DESC' COMMENT '排序规则',
  `page_size` int NOT NULL DEFAULT '10' COMMENT '每页条数',
  `max_page_size` int NOT NULL DEFAULT '100' COMMENT '最大每页条数',
  `allow_detail` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否允许详情查询 1允许 0不允许',
  `enable_cache` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否启用缓存 1启用 0不启用',
  `cache_ttl` int NOT NULL DEFAULT '300' COMMENT '缓存有效期(秒)',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `sort` int NOT NULL DEFAULT '0' COMMENT '排序',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '规则描述',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_rule_key` (`rule_key`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='API输出规则表';
CREATE TABLE `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '分类名称',
  `slug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '分类别名',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '分类描述',
  `parent_id` int NOT NULL DEFAULT '0' COMMENT '父级ID，0表示顶级',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='内容分类表';
CREATE TABLE `code_generator` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name_zh` varchar(100) NOT NULL COMMENT '插件中文名',
  `name_en` varchar(100) NOT NULL COMMENT '插件英文名(目录名)',
  `description` varchar(500) DEFAULT '' COMMENT '描述',
  `icon` varchar(50) DEFAULT '' COMMENT '图标',
  `table_name` varchar(100) NOT NULL COMMENT '数据表名',
  `table_comment` varchar(200) DEFAULT '' COMMENT '表注释',
  `search_fields` varchar(500) DEFAULT '' COMMENT '可搜索字段(逗号分隔)',
  `status` tinyint(1) DEFAULT '0' COMMENT '状态: 0=未生成, 1=已生成, 2=已卸载',
  `sort` int DEFAULT '0' COMMENT '排序',
  `backup_path` varchar(500) DEFAULT '' COMMENT '备份目录路径',
  `generate_time` datetime DEFAULT NULL COMMENT '代码生成时间',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_en` (`name_en`),
  UNIQUE KEY `table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='代码生成配置表';
CREATE TABLE `code_generator_field` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `generator_id` int unsigned NOT NULL COMMENT '所属生成器ID',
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
  `sort` int DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`),
  KEY `generator_id` (`generator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='代码生成字段配置表';
CREATE TABLE `code_generator_injection` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `generator_id` int unsigned NOT NULL COMMENT '所属生成器ID',
  `file_path` varchar(500) NOT NULL COMMENT '文件路径(相对项目根目录)',
  `file_type` varchar(20) NOT NULL COMMENT '文件类型: created=新建, modified=修改',
  `injection_type` varchar(50) DEFAULT '' COMMENT '注入类型: controller,model,sql,vue,route,config',
  `marker` varchar(100) DEFAULT '' COMMENT '注入标记: CODEGEN-START:xxx',
  `backup_file` varchar(500) DEFAULT '' COMMENT '备份文件路径(仅modified类型)',
  `line_start` int DEFAULT '0' COMMENT '注入起始行号',
  `line_end` int DEFAULT '0' COMMENT '注入结束行号',
  `file_hash` varchar(64) DEFAULT '' COMMENT '文件内容哈希(用于检测手动修改)',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `generator_id` (`generator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='代码生成注入记录表';
CREATE TABLE `config` (
  `id` int NOT NULL AUTO_INCREMENT,
  `group` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置分组',
  `key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置键',
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '配置值',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '配置描述',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'text' COMMENT '类型 text|number|boolean|array',
  `sort` int DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `group_key` (`group`,`key`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='系统配置表';
CREATE TABLE `content` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint unsigned NOT NULL DEFAULT '0',
  `userid` mediumint unsigned NOT NULL DEFAULT '0',
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nickname` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `title` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `color` char(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `inputtime` int unsigned NOT NULL DEFAULT '0',
  `updatetime` int unsigned NOT NULL DEFAULT '0',
  `keywords` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `click` mediumint unsigned NOT NULL DEFAULT '0',
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `copyfrom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `thumb` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `url` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `flag` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '1置顶,2头条,3特荐,4推荐,5热点,6幻灯,7跳转',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `system` tinyint unsigned NOT NULL DEFAULT '0',
  `listorder` tinyint unsigned NOT NULL DEFAULT '1',
  `groupids_view` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '可见会员组ID列表，逗号分隔，0表示公开',
  `readpoint` smallint unsigned NOT NULL DEFAULT '0' COMMENT '阅读收费',
  `is_push` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '是否百度推送',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_uuid` (`uuid`) USING BTREE,
  UNIQUE KEY `uk_slug` (`slug`) USING BTREE,
  KEY `status` (`status`,`listorder`) USING BTREE,
  KEY `catid` (`catid`,`status`) USING BTREE,
  KEY `userid` (`userid`,`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='内容表';
CREATE TABLE `content_access_control` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT '配置ID',
  `content_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '内容类型 content=内容模块 page=单页模块',
  `target_id` int NOT NULL COMMENT '目标ID，内容ID或单页ID',
  `target_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '目标类型 category=栏目 content=内容 page=单页',
  `access_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'free' COMMENT '访问类型 free=免费公开 member=所有会员 group=指定会员组 user=指定用户',
  `access_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '访问配置值，JSON格式存储会员组ID列表或用户ID列表',
  `allow_guest_preview` tinyint(1) DEFAULT '0' COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int DEFAULT '0' COMMENT '预览长度（字符数），0表示不允许预览',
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
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL DEFAULT '0' COMMENT '分类ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '链接名称',
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '链接地址',
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '链接LOGO',
  `target` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '_blank' COMMENT '打开方式',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='友情链接表';
CREATE TABLE `friendlink_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '分类名称',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='友情链接分类表';
CREATE TABLE `guestbook` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '主题',
  `booktime` int unsigned NOT NULL DEFAULT '0' COMMENT '添加时间',
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '名字',
  `grade` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '年级',
  `intention_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '意向时间',
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '留言人电子邮箱',
  `mobile` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '留言人电话',
  `qq` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '留言人qq',
  `address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '留言人地址',
  `bookmsg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci COMMENT '内容',
  `ip` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT 'ip地址',
  `ischeck` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否审核',
  `isread` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否读过',
  `ispc` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1电脑,0手机',
  `replyid` int unsigned NOT NULL DEFAULT '0' COMMENT '回复的id',
  `catid` tinyint DEFAULT NULL COMMENT '栏目',
  `resourceid` int DEFAULT NULL COMMENT '详情页面',
  `orientation` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '页面位置',
  `site` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '留言网址',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `index_booktime` (`booktime`) USING BTREE,
  KEY `index_ischeck` (`ischeck`) USING BTREE,
  KEY `index_replyid` (`replyid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='留言表';
CREATE TABLE `menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '菜单名称',
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '图标',
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '路由路径',
  `component` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '组件路径',
  `parent_id` int DEFAULT '0' COMMENT '父级ID',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1显示 0隐藏',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='菜单表';
CREATE TABLE `module` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块代码',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '模块描述',
  `version` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1.0.0' COMMENT '模块版本',
  `author` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'RskyCMS' COMMENT '作者',
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '图标',
  `is_system` tinyint(1) DEFAULT '0' COMMENT '是否系统模块',
  `is_installed` tinyint(1) DEFAULT '0' COMMENT '是否已安装',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态',
  `sort` int DEFAULT '0' COMMENT '排序',
  `install_time` datetime DEFAULT NULL COMMENT '安装时间',
  `uninstall_time` datetime DEFAULT NULL COMMENT '卸载时间',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `code` (`code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='模块表';
CREATE TABLE `nav` (
  `catid` smallint NOT NULL AUTO_INCREMENT,
  `catname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `parentid` smallint NOT NULL DEFAULT '0',
  `arrparentid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `arrchildid` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `catdir` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `catimg` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `type` tinyint unsigned NOT NULL DEFAULT '0',
  `listorder` smallint NOT NULL DEFAULT '0',
  `display` tinyint unsigned NOT NULL DEFAULT '1',
  `pclink` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `subtitle` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '副标题',
  `category_urlrule` tinyint unsigned NOT NULL DEFAULT '0' COMMENT 'URL规则',
  `category_template` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `show_template` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_keywords` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_description` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `target` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '打开方式 0当前窗口 1新窗口',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`catid`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
CREATE TABLE `page` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint unsigned NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pagedir` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `keywords` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `updatetime` int unsigned NOT NULL DEFAULT '0',
  `access_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'free' COMMENT '访问类型 free=免费 member=会员 group=指定组 user=指定用户',
  `access_group_ids` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '可访问的会员组ID列表，逗号分隔',
  `access_user_ids` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '可访问的用户ID列表，逗号分隔',
  `allow_guest_preview` tinyint(1) DEFAULT '0' COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int DEFAULT '0' COMMENT '预览长度（字符数）',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_uuid` (`uuid`) USING BTREE,
  UNIQUE KEY `uk_slug` (`slug`) USING BTREE,
  KEY `catid` (`catid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='单页面表';
CREATE TABLE `permission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限名称',
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限代码',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'menu' COMMENT '类型 menu|button',
  `parent_id` int DEFAULT '0' COMMENT '父级ID',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `code` (`code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='权限表';
CREATE TABLE `role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '角色名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '描述',
  `permission_ids` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '权限ID列表，逗号分隔',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='角色表';
CREATE TABLE `tag` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '标签名称',
  `slug` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '标签别名',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT '标签描述',
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci COMMENT '标签值',
  `sort` int DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='标签表';
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT '用户ID',
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '用户名',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码',
  `nickname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '昵称',
  `realname` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '真实姓名',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '邮箱',
  `mobile` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '手机号',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '手机号2',
  `tel` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '电话',
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '头像',
  `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '微信openid',
  `unionid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '微信unionid',
  `wechat_user_id` int unsigned DEFAULT NULL COMMENT '关联微信粉丝ID',
  `uniacid` int unsigned NOT NULL DEFAULT '0' COMMENT '公众号ID',
  `default_group_id` int DEFAULT NULL COMMENT '默认会员组ID',
  `vip` tinyint unsigned NOT NULL DEFAULT '0' COMMENT 'VIP等级',
  `vip_expire_time` datetime DEFAULT NULL COMMENT 'VIP过期时间',
  `gender` tinyint(1) NOT NULL DEFAULT '0' COMMENT '性别 0未知 1男 2女',
  `birthyear` smallint unsigned NOT NULL DEFAULT '0' COMMENT '出生年',
  `birthmonth` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '出生月',
  `birthday` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '出生日',
  `idcard` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '身份证号',
  `studentid` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '学号',
  `grade` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '年级',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '地址',
  `zipcode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '邮编',
  `nationality` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '国籍',
  `resideprovince` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住省份',
  `residecity` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住城市',
  `residedist` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '居住区县',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '最后登录IP',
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
  `id` int NOT NULL AUTO_INCREMENT COMMENT '会员组ID',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '会员组名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '会员组描述',
  `level` int DEFAULT '0' COMMENT '会员等级，数字越大权限越高',
  `price` decimal(10,2) DEFAULT '0.00' COMMENT '会员价格（元）',
  `duration_days` int DEFAULT '0' COMMENT '有效期天数，0表示永久',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `sort` int DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `idx_status` (`status`) USING BTREE,
  KEY `idx_level` (`level`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC COMMENT='会员组表';
CREATE TABLE `user_group_relation` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT '关联ID',
  `user_id` int NOT NULL COMMENT '用户ID',
  `group_id` int NOT NULL COMMENT '会员组ID',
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
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `keyword` varchar(100) NOT NULL DEFAULT '' COMMENT '关键词',
  `match_type` tinyint NOT NULL DEFAULT '0' COMMENT '匹配类型 0精确匹配 1模糊匹配',
  `reply_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '回复类型 text image news',
  `reply_content` text NOT NULL COMMENT '回复内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '媒体ID',
  `link_type` varchar(20) NOT NULL DEFAULT '' COMMENT '关联类型: content=内容详情, page=单页内容, nav=导航路径',
  `link_id` int unsigned NOT NULL DEFAULT '0' COMMENT '关联记录ID',
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `keyword` (`keyword`),
  KEY `status` (`status`),
  KEY `idx_link_type` (`link_type`),
  KEY `idx_link_id` (`link_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='自动回复规则表';
CREATE TABLE `wechat_group` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '分组名称',
  `count` int unsigned NOT NULL DEFAULT '0' COMMENT '粉丝数量',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信粉丝分组表';
CREATE TABLE `wechat_mass_send` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '消息标题',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型 text image news',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `send_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '发送时间',
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '状态 0未发送 1已发送 2发送中 3发送失败',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `msg_type` (`msg_type`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信群发消息记录表';
CREATE TABLE `wechat_material` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '素材标题',
  `type` varchar(20) NOT NULL DEFAULT 'image' COMMENT '素材类型',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '素材地址',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `thumb_url` varchar(255) NOT NULL DEFAULT '' COMMENT '缩略图地址',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '素材描述',
  `width` int unsigned NOT NULL DEFAULT '0' COMMENT '宽度',
  `height` int unsigned NOT NULL DEFAULT '0' COMMENT '高度',
  `duration` int unsigned NOT NULL DEFAULT '0' COMMENT '时长(秒)',
  `file_size` int unsigned NOT NULL DEFAULT '0' COMMENT '文件大小',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `media_id` (`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信素材表';
CREATE TABLE `wechat_menu` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned NOT NULL DEFAULT '0' COMMENT '上级菜单ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '菜单名称',
  `type` varchar(20) NOT NULL DEFAULT 'click' COMMENT '菜单类型',
  `key` varchar(100) NOT NULL DEFAULT '' COMMENT '菜单KEY',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `sort` int NOT NULL DEFAULT '0' COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信菜单表';
CREATE TABLE `wechat_message` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `from_username` varchar(100) NOT NULL DEFAULT '' COMMENT '发送者用户名',
  `to_username` varchar(100) NOT NULL DEFAULT '' COMMENT '接收者用户名',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '媒体ID',
  `msg_id` varchar(50) NOT NULL DEFAULT '' COMMENT '消息ID',
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '状态 1已读 0未读',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `from_username` (`from_username`),
  KEY `msg_type` (`msg_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信消息表';
CREATE TABLE `wechat_scene` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_id` int unsigned NOT NULL DEFAULT '0' COMMENT '场景值',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '场景描述',
  `qr_code` varchar(255) NOT NULL DEFAULT '' COMMENT '二维码链接',
  `scan_count` int unsigned NOT NULL DEFAULT '0' COMMENT '扫码次数',
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `scene_id` (`scene_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信场景表';
CREATE TABLE `wechat_user` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `user_id` int DEFAULT NULL COMMENT '关联系统用户ID',
  `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户OpenID',
  `unionid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户UnionID',
  `nickname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '昵称',
  `sex` tinyint NOT NULL DEFAULT '0' COMMENT '性别 0未知 1男 2女',
  `city` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '城市',
  `country` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '国家',
  `province` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '省份',
  `language` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '语言',
  `headimgurl` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '头像地址',
  `subscribe_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关注时间',
  `unsubscribe_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '取消关注时间',
  `remark` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '备注',
  `tagid_list` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '标签ID列表',
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '状态 1已关注 0已取消',
  `acid` int unsigned NOT NULL DEFAULT '0' COMMENT '子公众号ID',
  `uniacid` int unsigned NOT NULL DEFAULT '0' COMMENT '公众号ID',
  `groupid` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '粉丝分组ID',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `update_time` datetime NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `openid` (`openid`) USING BTREE,
  KEY `idx_user_id` (`user_id`) USING BTREE,
  KEY `idx_uniacid` (`uniacid`) USING BTREE,
  KEY `idx_ac` (`acid`) USING BTREE,
  KEY `idx_update_time` (`update_time`) USING BTREE,
  KEY `idx_nickname` (`nickname`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='微信粉丝表';
BEGIN;
LOCK TABLES `cms_rsky_cn`.`admin` WRITE;
DELETE FROM `cms_rsky_cn`.`admin`;
INSERT INTO `cms_rsky_cn`.`admin` (`id`,`username`,`nickname`,`password`,`email`,`mobile`,`phone`,`role_id`,`status`,`last_login_time`,`last_login_ip`,`create_time`,`update_time`) VALUES (1, 'admin', '超级管理员', '$2y$12$XeEd6N8h7P8UmVc4wsNfIuqFe9xkj6pErj7LfWR2FJRIKPZeqKp9e', '', '', '', 1, 1, NULL, '', '2026-05-26 20:08:28', '2026-05-26 20:08:28')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`advert` WRITE;
DELETE FROM `cms_rsky_cn`.`advert`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`advert_position` WRITE;
DELETE FROM `cms_rsky_cn`.`advert_position`;
INSERT INTO `cms_rsky_cn`.`advert_position` (`id`,`name`,`slug`,`width`,`height`,`description`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '站点广告', 'site_default', 0, 0, '系统默认广告位', 0, 1, '2026-06-01 08:24:17', '2026-06-01 08:24:17')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`api_custom_rules` WRITE;
DELETE FROM `cms_rsky_cn`.`api_custom_rules`;
INSERT INTO `cms_rsky_cn`.`api_custom_rules` (`id`,`name`,`rule_key`,`sql_template`,`cache_enabled`,`cache_ttl`,`max_rows`,`status`,`sort`,`description`,`create_time`,`update_time`) VALUES (1, '最新内容列表', 'latest-content', 'SELECT id, catid, title, thumb, inputtime FROM content WHERE status = {{status|1}} ORDER BY id DESC', 0, 300, 100, 1, 1, '获取最新内容列表，支持status参数过滤', '2026-06-01 08:58:09', '2026-06-01 08:58:09'),(2, '分类内容查询', 'category-content', 'SELECT c.id, c.title, c.thumb, c.inputtime, cat.name as category_name FROM content c LEFT JOIN category cat ON c.catid = cat.id WHERE c.catid = {{catid}} AND c.status = {{status|1}} ORDER BY c.id DESC', 1, 600, 50, 1, 2, '按分类ID查询内容，catid为必填参数', '2026-06-01 08:58:09', '2026-06-01 08:58:09'),(3, '内容搜索', 'search-content', 'SELECT id, title, thumb, inputtime FROM content WHERE title LIKE {{keyword}} AND status = 1 ORDER BY id DESC', 0, 300, 20, 1, 3, '按标题关键词搜索内容，keyword为必填参数', '2026-06-01 08:58:09', '2026-06-01 08:58:09')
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
INSERT INTO `cms_rsky_cn`.`category` (`id`,`name`,`slug`,`description`,`parent_id`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '新闻动态', 'news', '新闻动态分类', 0, 1, 1, '2026-06-01 08:59:07', '2026-06-01 08:59:07'),(2, '产品中心', 'product', '产品中心分类', 0, 2, 1, '2026-06-01 08:59:07', '2026-06-01 08:59:07'),(3, '技术文章', 'tech', '技术文章分类', 0, 3, 1, '2026-06-01 08:59:07', '2026-06-01 08:59:07')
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
INSERT INTO `cms_rsky_cn`.`config` (`id`,`group`,`key`,`value`,`description`,`type`,`sort`,`create_time`,`update_time`) VALUES (1, 'cms', 'site_name', 'RskyCMS', '网站名称', 'text', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, 'cms', 'site_logo', '', '网站Logo', 'text', 2, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, 'cms', 'site_keywords', '', '网站关键词', 'text', 3, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, 'cms', 'site_description', 'RskyCMS', '网站描述', 'text', 4, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, 'cms', 'site_copyright', 'RskyCMS', '版权信息', 'text', 5, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(6, 'cms', 'admin_email', '', '管理员邮箱', 'text', 6, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(7, 'cms', 'icp', '', 'ICP备案号', 'text', 7, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(8, 'cms', 'upload_type', 'local', '上传方式', 'select', 8, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(9, 'cms', 'upload_max_size', '10', '上传大小限制(MB)', 'number', 9, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(10, 'cms', 'upload_allow_ext', 'jpg,jpeg,png,gif,bmp,webp,svg', '允许上传类型', 'text', 10, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(11, 'cms', 'admin_ui_type', 'element', '后台UI主题', 'select', 11, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(17, 'wechat', 'wechat_appid', '', 'AppID', 'text', 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(18, 'wechat', 'wechat_appsecret', '', 'AppSecret', 'text', 2, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(19, 'wechat', 'wechat_token', '', 'Token', 'text', 3, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(20, 'wechat', 'wechat_aes_key', '', 'EncodingAESKey', 'text', 4, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(21, 'wechat', 'wechat_enabled', '0', '启用微信登录', 'boolean', 5, '2026-06-01 08:24:37', '2026-06-01 08:24:37')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`content` WRITE;
DELETE FROM `cms_rsky_cn`.`content`;
INSERT INTO `cms_rsky_cn`.`content` (`id`,`uuid`,`slug`,`catid`,`userid`,`username`,`nickname`,`title`,`seo_title`,`color`,`inputtime`,`updatetime`,`keywords`,`description`,`click`,`content`,`copyfrom`,`thumb`,`url`,`flag`,`status`,`system`,`listorder`,`groupids_view`,`readpoint`,`is_push`) VALUES (1, '5a105e8b9d40e1329780d62ea2265d8a', 't1', 1, 1, 'admin', '管理员', 'RskyCMS正式发布', '', '', 1780271947, 1780271947, 'CMS', 'RskyCMS内容管理系统正式发布', 128, '<p>RskyCMS是一款轻量级内容管理系统</p>', '本站', '/uploads/demo1.jpg', '', '2', 1, 0, 1, '0', 0, 0),(2, 'ad0234829205b9033196ba818f7a872b', 't2', 1, 1, 'admin', '管理员', 'ThinkPHP8最佳实践指南', '', '', 1780268347, 1780268347, 'ThinkPHP', 'ThinkPHP8开发最佳实践', 256, '<p>本文介绍ThinkPHP8的开发最佳实践</p>', '本站', '/uploads/demo2.jpg', '', '4', 1, 0, 2, '0', 0, 0),(3, '8ad8757baa8564dc136c1e07507f4a98', 't3', 2, 1, 'admin', '管理员', '企业官网建站方案', '', '', 1780189147, 1780189147, '建站', '企业官网建站方案介绍', 89, '<p>企业官网建站方案详细介绍</p>', '本站', '/uploads/demo3.jpg', '', '', 1, 0, 3, '0', 0, 0),(4, '86985e105f79b95d6bc918fb45ec7727', 't4', 3, 1, 'admin', '管理员', 'Vue3组合式API入门教程', '', '', 1780102747, 1780102747, 'Vue3', 'Vue3组合式API入门教程', 512, '<p>Vue3组合式API入门教程</p>', '转载', '/uploads/demo4.jpg', '', '3', 1, 0, 4, '0', 0, 0),(5, 'e3d704f3542b44a621ebed70dc0efe13', 't5', 1, 1, 'admin', '管理员', '插件化架构设计思路', '', '', 1780016347, 1780016347, '插件化', '插件化架构设计思路分享', 67, '<p>插件化架构设计思路</p>', '本站', '', '', '', 0, 0, 5, '0', 0, 0)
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
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`friendlink_category` WRITE;
DELETE FROM `cms_rsky_cn`.`friendlink_category`;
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
INSERT INTO `cms_rsky_cn`.`menu` (`id`,`name`,`icon`,`path`,`component`,`parent_id`,`sort`,`status`,`create_time`,`update_time`) VALUES (1, '仪表盘', 'House', '/dashboard', 'Dashboard', 0, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(2, '系统管理', 'Setting', '', '', 0, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(3, '管理员管理', '', '/admin/list', 'AdminList', 2, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(4, '角色管理', '', '/role/list', 'RoleList', 2, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(5, '菜单管理', '', '/menu/list', 'MenuList', 2, 3, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(6, '前端导航', 'Navigation', '/nav/list', 'NavList', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(7, '模块管理', 'Grid', '', '', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(8, '模块列表', 'Grid', '/module/list', 'ModuleList', 7, 0, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(9, '系统配置', '', '/config/list', 'ConfigList', 2, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(10, '用户管理', 'User', '/system/user', 'UserList', 0, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28'),(11, '标签管理', 'Goods', '/module/tag/config', 'ModuleConfig', 0, 11, 1, '2026-06-01 08:24:12', '2026-06-01 08:24:12'),(12, '模块配置', NULL, '/module/tag/config', 'ModuleConfig', 11, 0, 1, '2026-06-01 08:24:12', '2026-06-01 08:24:12'),(13, '标签管理', NULL, '/module/tag/list', 'TagList', 11, 0, 1, '2026-06-01 08:24:12', '2026-06-01 08:24:12'),(14, '广告管理', 'Ad', '/module/advert/config', 'ModuleConfig', 0, 12, 1, '2026-06-01 08:24:17', '2026-06-01 08:24:17'),(15, '模块配置', NULL, '/module/advert/config', 'ModuleConfig', 14, 0, 1, '2026-06-01 08:24:17', '2026-06-01 08:24:17'),(16, '广告位管理', NULL, '/module/advert/position/list', 'AdvertPositionList', 14, 0, 1, '2026-06-01 08:24:17', '2026-06-01 08:24:17'),(17, '广告列表', NULL, '/module/advert/list', 'AdvertList', 14, 0, 1, '2026-06-01 08:24:17', '2026-06-01 08:24:17'),(18, '友情链接', 'Link', '/module/friendlink/config', 'ModuleConfig', 0, 13, 1, '2026-06-01 08:24:20', '2026-06-01 08:24:20'),(19, '模块配置', NULL, '/module/friendlink/config', 'ModuleConfig', 18, 0, 1, '2026-06-01 08:24:20', '2026-06-01 08:24:20'),(20, '分类管理', NULL, '/module/friendlink/category/list', 'FriendlinkCategoryList', 18, 0, 1, '2026-06-01 08:24:20', '2026-06-01 08:24:20'),(21, '链接管理', NULL, '/module/friendlink/list', 'FriendlinkList', 18, 0, 1, '2026-06-01 08:24:20', '2026-06-01 08:24:20'),(22, '单页面管理', 'Document', '/module/page/config', 'ModuleConfig', 0, 14, 1, '2026-06-01 08:24:24', '2026-06-01 08:24:24'),(23, '模块配置', NULL, '/module/page/config', 'ModuleConfig', 22, 0, 1, '2026-06-01 08:24:24', '2026-06-01 08:24:24'),(24, '单页面列表', NULL, '/module/page/list', 'PageList', 22, 1, 1, '2026-06-01 08:24:24', '2026-06-01 08:24:24'),(25, '内容管理', 'Document', '/module/content/config', 'ModuleConfig', 0, 15, 1, '2026-06-01 08:24:29', '2026-06-01 08:24:29'),(26, '模块配置', NULL, '/module/content/config', 'ModuleConfig', 25, 0, 1, '2026-06-01 08:24:29', '2026-06-01 08:24:29'),(27, '内容列表', NULL, '/module/content/list', 'ContentList', 25, 1, 1, '2026-06-01 08:24:29', '2026-06-01 08:24:29'),(28, '分类管理', NULL, '/module/content/category/list', 'CategoryList', 25, 2, 1, '2026-06-01 08:24:29', '2026-06-01 08:24:29'),(29, '接口规则', NULL, '/module/content/api-rules', 'ApiRuleList', 25, 3, 1, '2026-06-01 08:24:29', '2026-06-01 08:24:29'),(30, '留言管理', 'Setting', '/module/guestbook/config', 'ModuleConfig', 0, 16, 1, '2026-06-01 08:24:33', '2026-06-01 08:24:33'),(31, '模块配置', NULL, '/module/guestbook/config', 'ModuleConfig', 30, 0, 1, '2026-06-01 08:24:33', '2026-06-01 08:24:33'),(32, '留言列表', NULL, '/module/guestbook/list', 'GuestbookList', 30, 0, 1, '2026-06-01 08:24:33', '2026-06-01 08:24:33'),(33, '微信管理', 'Tickets', '/module/wechat/config-base', 'ModuleConfig', 0, 17, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(34, '模块配置', NULL, '/module/wechat/config-base', 'ModuleConfig', 33, 0, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(35, '微信配置', NULL, '/module/wechat/config', 'WechatConfig', 33, 1, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(36, '分组管理', NULL, '/module/wechat/groups', 'WechatGroupList', 33, 2, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(37, '微信菜单', NULL, '/module/wechat/menu', 'WechatMenuList', 33, 3, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(38, '消息回复', NULL, '/module/wechat/auto-reply', 'AutoReplyList', 33, 4, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(39, '消息管理', NULL, '/module/wechat/messages', 'WechatMessageList', 33, 5, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(40, '微信场景', NULL, '/module/wechat/scenes', 'WechatSceneList', 33, 6, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(41, '素材管理', NULL, '/module/wechat/material', 'WechatMaterialList', 33, 7, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(42, '高级群发', NULL, '/module/wechat/mass-send', 'MassSendList', 33, 8, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(43, '粉丝管理', NULL, '/module/wechat/users', 'WechatUserList', 33, 9, 1, '2026-06-01 08:24:37', '2026-06-01 08:24:37'),(44, '代码生成器', 'MagicStick', '/module/codegen/list', 'CodegenList', 0, 18, 1, '2026-06-01 08:24:41', '2026-06-01 08:24:41'),(45, '代码生成器', NULL, '/module/codegen/list', 'CodegenList', 44, 1, 1, '2026-06-01 08:24:41', '2026-06-01 08:24:41'),(46, '添加生成配置', NULL, '/module/codegen/add', 'CodegenAdd', 44, 2, 1, '2026-06-01 08:24:41', '2026-06-01 08:24:41')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`module` WRITE;
DELETE FROM `cms_rsky_cn`.`module`;
INSERT INTO `cms_rsky_cn`.`module` (`id`,`code`,`name`,`description`,`version`,`author`,`icon`,`is_system`,`is_installed`,`status`,`sort`,`install_time`,`uninstall_time`,`create_time`,`update_time`) VALUES (1, 'advert', '广告管理', '广告管理模块，支持多广告位、图片/文字/自定义HTML三种广告类型，提供广告位管理、广告内容管理、点击统计与排序功能', '1.1.0', 'RskyCMS', 'Ad', 0, 1, 1, 12, '2026-06-01 08:24:17', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:17'),(2, 'codegen', '代码生成器', '通过可视化配置自动生成完整模块的后端代码（Model/Controller/Service/SQL）和前端代码（Vue组件/API封装），支持预览/卸载/备份恢复', '1.0.0', 'RskyCMS', 'MagicStick', 0, 1, 1, 18, '2026-06-01 08:24:41', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:41'),(3, 'content', '内容管理', '内容管理模块，提供文章/新闻等内容的增删改查、栏目管理、API输出规则、会员组访问权限控制及UUID/Slug防爬取机制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 15, '2026-06-01 08:24:29', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:29'),(4, 'friendlink', '友情链接', '友情链接管理模块，提供链接分类管理、友链增删改查、LOGO上传、排序及按分类自动分组展示功能', '1.0.0', 'RskyCMS', 'Link', 0, 1, 1, 13, '2026-06-01 08:24:20', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:20'),(5, 'guestbook', '留言管理', '留言管理模块，提供用户提交留言、后台审核管理、留言回复、联系方式记录及IP防刷机制', '1.0.0', 'RskyCMS', 'Setting', 0, 1, 1, 16, '2026-06-01 08:24:33', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:33'),(6, 'page', '单页面管理', '单页面管理模块，提供关于我们/联系方式等独立页面的增删改查、SEO优化、内容编辑及访问权限控制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 14, '2026-06-01 08:24:24', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:24'),(7, 'tag', '标签管理', '全局自定义标签管理模块，用于管理站点全局变量（如电话号码、邮箱、公司名称、地址等），支持通过 [tag:slug] 占位符在内容中自动替换', '1.0.0', 'RskyCMS', 'Goods', 0, 1, 1, 11, '2026-06-01 08:24:12', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:12'),(8, 'wechat', '微信管理', '微信公众号管理模块，提供微信配置、OAuth授权登录、自定义菜单、素材管理、自动回复、粉丝管理、群发消息及场景二维码功能', '1.0.0', 'RskyCMS', 'Tickets', 0, 1, 1, 17, '2026-06-01 08:24:37', NULL, '2026-06-01 08:24:09', '2026-06-01 08:24:37')
;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`nav` WRITE;
DELETE FROM `cms_rsky_cn`.`nav`;
UNLOCK TABLES;
COMMIT;
BEGIN;
LOCK TABLES `cms_rsky_cn`.`page` WRITE;
DELETE FROM `cms_rsky_cn`.`page`;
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
LOCK TABLES `cms_rsky_cn`.`tag` WRITE;
DELETE FROM `cms_rsky_cn`.`tag`;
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
