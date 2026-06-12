/*
 Navicat Premium Dump SQL

 Source Server         : 127.0.0.1_localhost
 Source Server Type    : MySQL
 Source Server Version : 50744 (5.7.44-log)
 Source Host           : localhost:3306
 Source Schema         : cms_rsky_cn

 Target Server Type    : MySQL
 Target Server Version : 50744 (5.7.44-log)
 File Encoding         : 65001

 Date: 13/06/2026 00:20:23
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for admin
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '昵称',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '密码',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '邮箱',
  `mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '手机号',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '备用手机号',
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '角色ID',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `last_login_time` datetime NULL DEFAULT NULL COMMENT '最后登录时间',
  `last_login_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '管理员表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of admin
-- ----------------------------
INSERT INTO `admin` VALUES (1, 'admin', '超级管理员', '$2y$12$AiZzBU3YtECAl2qedIqHPOGcH5D0tNqzNy/PzB.W1nM.wb2KeXJhS', '', '', '', 1, 1, NULL, '', '2026-05-26 20:08:28', '2026-06-02 22:37:53');
INSERT INTO `admin` VALUES (2, 'badboy', '随心所欲', '$2y$12$Ztc/7q9Zh7Rr4azPcDc5aOqs8caSFmEduHPi5ZcN7.L1a2Y0fG5DO', '', '', '', 2, 1, NULL, '', '2026-06-02 21:11:49', '2026-06-04 21:11:21');

-- ----------------------------
-- Table structure for admin_operation_log
-- ----------------------------
DROP TABLE IF EXISTS `admin_operation_log`;
CREATE TABLE `admin_operation_log`  (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '日志ID',
  `admin_id` int(11) NOT NULL COMMENT '操作人ID',
  `admin_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '操作人姓名',
  `operation_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '操作类型：login/logout/add/edit/delete/config/other',
  `module` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '操作模块',
  `action` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '操作动作',
  `request_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '请求URL',
  `request_method` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '请求方法',
  `request_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '请求数据（JSON）',
  `ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'IP地址',
  `user_agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '用户代理',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '操作结果 1成功 0失败',
  `error_message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '错误信息',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '操作时间',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_admin_id`(`admin_id`) USING BTREE,
  INDEX `idx_operation_type`(`operation_type`) USING BTREE,
  INDEX `idx_module`(`module`) USING BTREE,
  INDEX `idx_create_time`(`create_time`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '后台操作日志表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of admin_operation_log
-- ----------------------------
INSERT INTO `admin_operation_log` VALUES (1, 1, 'Unknown', 'other', 'admin', 'tree', '/api/admin/v1/menu/tree', 'GET', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 1, NULL, '2026-06-13 00:15:37');

-- ----------------------------
-- Table structure for advert
-- ----------------------------
DROP TABLE IF EXISTS `advert`;
CREATE TABLE `advert`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `position_id` int(11) NOT NULL DEFAULT 0 COMMENT '广告位ID',
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '广告标题',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'image' COMMENT '广告类型 image/text/code',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '广告内容',
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '跳转链接',
  `target` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '_blank' COMMENT '打开方式',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `clicks` int(11) NULL DEFAULT 0 COMMENT '点击次数',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `start_time` int(10) UNSIGNED NULL DEFAULT 0 COMMENT '开始时间',
  `end_time` int(10) UNSIGNED NULL DEFAULT 0 COMMENT '结束时间',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '广告描述',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `position_id`(`position_id`) USING BTREE,
  INDEX `status`(`status`) USING BTREE,
  INDEX `type`(`type`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '广告表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of advert
-- ----------------------------
INSERT INTO `advert` VALUES (1, 1, '头部logo', 'image', '', '', '_blank', 1, 0, 1, 0, 0, '头部logo', '2026-06-02 21:15:32', '2026-06-02 21:21:29');
INSERT INTO `advert` VALUES (2, 1, '尾部logo', 'image', '', '', '_blank', 0, 0, 1, 1780243200, 1782748800, '尾部logo', '2026-06-02 21:18:20', '2026-06-02 21:21:51');

-- ----------------------------
-- Table structure for advert_position
-- ----------------------------
DROP TABLE IF EXISTS `advert_position`;
CREATE TABLE `advert_position`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '广告位名称',
  `slug` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '广告位标识',
  `width` int(11) NULL DEFAULT 0 COMMENT '宽度',
  `height` int(11) NULL DEFAULT 0 COMMENT '高度',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '广告位描述',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `slug`(`slug`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '广告位表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of advert_position
-- ----------------------------
INSERT INTO `advert_position` VALUES (1, 'Logo', 'site_logo', 0, 0, 'Logo', 1, 1, '2026-06-02 21:01:20', '2026-06-02 21:17:07');
INSERT INTO `advert_position` VALUES (2, 'Banner', 'site_banner', 0, 0, 'Banner', 2, 1, '2026-06-02 21:16:41', '2026-06-02 21:17:14');

-- ----------------------------
-- Table structure for api_custom_rules
-- ----------------------------
DROP TABLE IF EXISTS `api_custom_rules`;
CREATE TABLE `api_custom_rules`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '接口名称',
  `rule_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '接口标识键',
  `sql_template` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT 'SQL模板，支持{{param}}动态参数',
  `cache_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否启用缓存 1启用 0不启用',
  `cache_ttl` int(11) NOT NULL DEFAULT 300 COMMENT '缓存有效期(秒)',
  `max_rows` int(11) NOT NULL DEFAULT 1000 COMMENT '最大返回行数',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '接口描述',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_rule_key`(`rule_key`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '自定义API接口规则表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of api_custom_rules
-- ----------------------------
INSERT INTO `api_custom_rules` VALUES (1, 'demo', 'rskydemo', 'SELECT value FROM content WHERE id= {{id|1}} ORDER BY id DESC', 0, 300, 1000, 1, 1, '测试接口', '2026-06-02 21:30:19', '2026-06-02 21:30:19');
INSERT INTO `api_custom_rules` VALUES (2, 'demo（副本）', 'rskydemo-copy', 'SELECT value FROM content WHERE id= {{id|1}} ORDER BY id DESC', 0, 300, 1000, 0, 1, '测试接口', '2026-06-02 21:30:19', '2026-06-02 21:30:19');

-- ----------------------------
-- Table structure for api_output_rules
-- ----------------------------
DROP TABLE IF EXISTS `api_output_rules`;
CREATE TABLE `api_output_rules`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则名称',
  `rule_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则标识键',
  `table_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'content' COMMENT '关联数据表名',
  `output_fields` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '列表输出字段配置(JSON)',
  `detail_fields` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '详情输出字段配置(JSON)',
  `filter_conditions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '过滤条件配置(JSON)',
  `order_rule` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'id DESC' COMMENT '排序规则',
  `page_size` int(11) NOT NULL DEFAULT 10 COMMENT '每页条数',
  `max_page_size` int(11) NOT NULL DEFAULT 100 COMMENT '最大每页条数',
  `allow_detail` tinyint(1) NOT NULL DEFAULT 1 COMMENT '是否允许详情查询 1允许 0不允许',
  `enable_cache` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否启用缓存 1启用 0不启用',
  `cache_ttl` int(11) NOT NULL DEFAULT 300 COMMENT '缓存有效期(秒)',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '规则描述',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_rule_key`(`rule_key`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'API输出规则表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of api_output_rules
-- ----------------------------

-- ----------------------------
-- Table structure for category
-- ----------------------------
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '分类名称',
  `slug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT '' COMMENT '分类别名',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '分类描述',
  `parent_id` int(11) NOT NULL DEFAULT 0 COMMENT '父级ID，0表示顶级',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '内容分类表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of category
-- ----------------------------
INSERT INTO `category` VALUES (1, '站内资讯', '', '站内资讯', 0, 1, 1, '2026-06-02 21:24:18', '2026-06-02 21:24:18');

-- ----------------------------
-- Table structure for code_generator
-- ----------------------------
DROP TABLE IF EXISTS `code_generator`;
CREATE TABLE `code_generator`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_zh` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '插件中文名',
  `name_en` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '插件英文名(目录名)',
  `description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '描述',
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '图标',
  `table_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '数据表名',
  `table_comment` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '表注释',
  `search_fields` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '可搜索字段(逗号分隔)',
  `status` tinyint(1) NULL DEFAULT 0 COMMENT '状态: 0=未生成, 1=已生成, 2=已卸载',
  `sort` int(5) NULL DEFAULT 0 COMMENT '排序',
  `backup_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '备份目录路径',
  `generate_time` datetime NULL DEFAULT NULL COMMENT '代码生成时间',
  `create_time` datetime NULL DEFAULT NULL,
  `update_time` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `name_en`(`name_en`) USING BTREE,
  UNIQUE INDEX `table_name`(`table_name`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '代码生成配置表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of code_generator
-- ----------------------------

-- ----------------------------
-- Table structure for code_generator_field
-- ----------------------------
DROP TABLE IF EXISTS `code_generator_field`;
CREATE TABLE `code_generator_field`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `generator_id` int(10) UNSIGNED NOT NULL COMMENT '所属生成器ID',
  `field_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '字段名',
  `field_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'varchar' COMMENT '数据库字段类型',
  `field_length` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '255' COMMENT '字段长度/值',
  `field_default` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '默认值',
  `is_null` tinyint(1) NULL DEFAULT 1 COMMENT '是否允许为空',
  `field_comment` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '字段注释',
  `is_primary` tinyint(1) NULL DEFAULT 0 COMMENT '是否主键',
  `is_auto_increment` tinyint(1) NULL DEFAULT 0 COMMENT '是否自增',
  `is_searchable` tinyint(1) NULL DEFAULT 0 COMMENT '是否可搜索',
  `form_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'text' COMMENT '表单类型: text,textarea,number,date,datetime,select,radio,checkbox,image,file,other',
  `form_options` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '表单选项(JSON格式,用于下拉/单选/多选)',
  `is_required` tinyint(1) NULL DEFAULT 0 COMMENT '表单是否必填',
  `is_list_column` tinyint(1) NULL DEFAULT 1 COMMENT '是否在列表显示',
  `list_width` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '列表列宽',
  `sort` int(5) NULL DEFAULT 0 COMMENT '排序',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `generator_id`(`generator_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '代码生成字段配置表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of code_generator_field
-- ----------------------------

-- ----------------------------
-- Table structure for code_generator_injection
-- ----------------------------
DROP TABLE IF EXISTS `code_generator_injection`;
CREATE TABLE `code_generator_injection`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `generator_id` int(10) UNSIGNED NOT NULL COMMENT '所属生成器ID',
  `file_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '文件路径(相对项目根目录)',
  `file_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '文件类型: created=新建, modified=修改',
  `injection_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '注入类型: controller,model,sql,vue,route,config',
  `marker` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '注入标记: CODEGEN-START:xxx',
  `backup_file` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '备份文件路径(仅modified类型)',
  `line_start` int(10) NULL DEFAULT 0 COMMENT '注入起始行号',
  `line_end` int(10) NULL DEFAULT 0 COMMENT '注入结束行号',
  `file_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '' COMMENT '文件内容哈希(用于检测手动修改)',
  `create_time` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `generator_id`(`generator_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '代码生成注入记录表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of code_generator_injection
-- ----------------------------

-- ----------------------------
-- Table structure for config
-- ----------------------------
DROP TABLE IF EXISTS `config`;
CREATE TABLE `config`  (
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
  UNIQUE INDEX `group_key`(`group`, `key`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 77 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '系统配置表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of config
-- ----------------------------
INSERT INTO `config` VALUES (1, 'cms', 'site_name', 'RskyCMS', '网站名称', 'text', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `config` VALUES (2, 'cms', 'site_logo', '', '网站Logo', 'text', 2, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `config` VALUES (3, 'cms', 'site_keywords', 'RskyCMS', '网站关键词', 'text', 3, '2026-05-26 20:08:28', '2026-06-02 21:52:22');
INSERT INTO `config` VALUES (4, 'cms', 'site_description', 'RskyCMS内容管理系统，全部由AI生成，历时一个月，使用ThinkPHP+Vue(及Vue相关组件)+原生JS+CDN引入（Vue、Jquery）开发', '网站描述', 'text', 4, '2026-05-26 20:08:28', '2026-06-02 21:52:22');
INSERT INTO `config` VALUES (5, 'cms', 'site_copyright', 'Rsky', '版权信息', 'text', 5, '2026-05-26 20:08:28', '2026-06-02 21:52:22');
INSERT INTO `config` VALUES (6, 'cms', 'admin_email', 'hejmail@qq.com', '管理员邮箱', 'text', 6, '2026-05-26 20:08:28', '2026-06-02 21:52:22');
INSERT INTO `config` VALUES (7, 'cms', 'icp', '京ICP备10039013号-1', 'ICP备案号', 'text', 7, '2026-05-26 20:08:28', '2026-06-02 21:52:22');
INSERT INTO `config` VALUES (8, 'cms', 'upload_type', 'local', '存储驱动: local=本地 / oss=阿里云OSS / cos=腾讯云COS / qiniu=七牛云 / s3=标准S3/飞牛', 'select', 8, '2026-05-26 20:08:28', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (9, 'cms', 'upload_max_size', '10', '上传大小限制(MB)', 'number', 9, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `config` VALUES (10, 'cms', 'upload_allow_ext', 'jpg,jpeg,png,gif,bmp,webp', '允许的文件扩展名（逗号分隔），不含 svg', 'text', 10, '2026-05-26 20:08:28', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (11, 'cms', 'admin_ui_type', 'element', '后台UI主题', 'select', 11, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `config` VALUES (43, 'wechat', 'wechat_appid', 'wx0501eb4ac50b4b3c', 'AppID', 'text', 1, '2026-06-04 21:24:46', '2026-06-04 22:13:27');
INSERT INTO `config` VALUES (44, 'wechat', 'wechat_appsecret', 'b8f7a52e4d774558eb99fe2e46966ab7', 'AppSecret', 'text', 2, '2026-06-04 21:24:46', '2026-06-04 22:13:27');
INSERT INTO `config` VALUES (45, 'wechat', 'wechat_token', 'rskycms_token_2026', 'Token', 'text', 3, '2026-06-04 21:24:46', '2026-06-04 22:13:27');
INSERT INTO `config` VALUES (46, 'wechat', 'wechat_encoding_aes_key', '', 'EncodingAESKey', 'text', 4, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `config` VALUES (47, 'wechat', 'wechat_service_enabled', '0', '启用微信公众号服务（总开关）', 'boolean', 5, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `config` VALUES (48, 'wechat', 'wechat_login_enabled', '0', '启用微信快捷登录', 'boolean', 6, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `config` VALUES (49, 'wechat', 'wechat_web_auth_enabled', '0', '启用网页授权', 'boolean', 7, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `config` VALUES (50, 'wechat', 'wechat_auth_scope', 'snsapi_userinfo', '网页授权Scope', 'text', 8, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `config` VALUES (51, 'cms', 'storage_access_key', '', 'S3 协议 AccessKey（阿里 OSS / 腾讯 COS / 标准 S3 / 飞牛 共用）', 'text', 12, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (52, 'cms', 'storage_secret_key', '', 'S3 协议 SecretKey（同上）', 'password', 13, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (53, 'cms', 'storage_endpoint', '', 'S3 协议 Endpoint；阿里/腾讯/飞牛 必填（如 https://oss-cn-hangzhou.aliyuncs.com），标准 AWS 留空', 'text', 14, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (54, 'cms', 'storage_region', '', 'S3 协议 Region；标准 AWS 必填（如 us-east-1），其他可选', 'text', 15, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (55, 'cms', 'storage_bucket', '', 'S3 协议 Bucket / 存储桶名称', 'text', 16, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (56, 'cms', 'storage_cdn_domain', '', 'S3 协议 CDN 加速域名（选填，配置后 URL 优先使用此域名）', 'text', 17, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (57, 'cms', 'storage_prefix', 'images/', 'S3 协议 路径前缀（默认 images/，按天分目录）', 'text', 18, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (58, 'cms', 'qiniu_access_key', '', '七牛云 AccessKey', 'text', 19, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (59, 'cms', 'qiniu_secret_key', '', '七牛云 SecretKey', 'password', 20, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (60, 'cms', 'qiniu_bucket', '', '七牛云 存储桶名称', 'text', 21, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (61, 'cms', 'qiniu_region', 'z0', '七牛云 区域代号: z0=华东 / z1=华北 / z2=华南 / na0=北美 / as0=东南亚', 'select', 22, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (62, 'cms', 'qiniu_cdn_domain', '', '七牛云 CDN 加速域名（必填，否则无法生成可访问 URL）', 'text', 23, '2026-06-08 20:28:23', '2026-06-08 20:28:23');
INSERT INTO `config` VALUES (63, 'cms', 'qiniu_prefix', 'images/', '七牛云 路径前缀（默认 images/）', 'text', 24, '2026-06-08 20:28:23', '2026-06-08 20:28:23');

-- ----------------------------
-- Table structure for content
-- ----------------------------
DROP TABLE IF EXISTS `content`;
CREATE TABLE `content`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` char(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `userid` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nickname` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `title` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `seo_title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `color` char(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `inputtime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `updatetime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `keywords` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `click` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `copyfrom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `thumb` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `url` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `flag` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '1置顶,2头条,3特荐,4推荐,5热点,6幻灯,7跳转',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `system` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `listorder` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `groupids_view` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0' COMMENT '可见会员组ID列表，逗号分隔，0表示公开',
  `readpoint` smallint(5) UNSIGNED NOT NULL DEFAULT 0 COMMENT '阅读收费',
  `is_push` tinyint(3) UNSIGNED NOT NULL DEFAULT 0 COMMENT '是否百度推送',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_uuid`(`uuid`) USING BTREE,
  UNIQUE INDEX `uk_slug`(`slug`) USING BTREE,
  INDEX `status`(`status`, `listorder`) USING BTREE,
  INDEX `catid`(`catid`, `status`) USING BTREE,
  INDEX `userid`(`userid`, `status`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '内容表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of content
-- ----------------------------
INSERT INTO `content` VALUES (1, '6fe802209450a36be634a3731f957be2', '6529991d', 1, 0, '', '', '新站上线', '新站上线', '', 1780406698, 1780667492, '', '新站上线', 0, '<p>新站上线</p>', '', '', '', '1,2,3,4,5', 1, 0, 1, '0', 0, 0);

-- ----------------------------
-- Table structure for content_access_control
-- ----------------------------
DROP TABLE IF EXISTS `content_access_control`;
CREATE TABLE `content_access_control`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '配置ID',
  `content_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '内容类型 content=内容模块 page=单页模块',
  `target_id` int(11) NOT NULL COMMENT '目标ID，内容ID或单页ID',
  `target_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '目标类型 category=栏目 content=内容 page=单页',
  `access_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'free' COMMENT '访问类型 free=免费公开 member=所有会员 group=指定会员组 user=指定用户',
  `access_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '访问配置值，JSON格式存储会员组ID列表或用户ID列表',
  `allow_guest_preview` tinyint(1) NULL DEFAULT 0 COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int(11) NULL DEFAULT 0 COMMENT '预览长度（字符数），0表示不允许预览',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_content_target`(`content_type`, `target_id`, `target_type`) USING BTREE,
  INDEX `idx_content_type`(`content_type`) USING BTREE,
  INDEX `idx_target_id`(`target_id`) USING BTREE,
  INDEX `idx_target_type`(`target_type`) USING BTREE,
  INDEX `idx_access_type`(`access_type`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '内容访问权限配置表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of content_access_control
-- ----------------------------
INSERT INTO `content_access_control` VALUES (1, 'content', 1, 'content', 'member', '[]', 1, 200, '2026-06-05 21:28:22', '2026-06-05 21:51:33');
INSERT INTO `content_access_control` VALUES (2, 'page', 1, 'page', 'member', '[]', 1, 200, '2026-06-05 21:45:51', '2026-06-05 21:54:12');

-- ----------------------------
-- Table structure for friendlink
-- ----------------------------
DROP TABLE IF EXISTS `friendlink`;
CREATE TABLE `friendlink`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL DEFAULT 0 COMMENT '分类ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '链接名称',
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '链接地址',
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '链接LOGO',
  `target` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '_blank' COMMENT '打开方式',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `category_id`(`category_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '友情链接表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of friendlink
-- ----------------------------
INSERT INTO `friendlink` VALUES (1, 1, 'RskyCMS', 'https://cms.rsky.cn', '', '_blank', 1, 1, '2026-06-02 21:23:05', '2026-06-02 21:23:05');

-- ----------------------------
-- Table structure for friendlink_category
-- ----------------------------
DROP TABLE IF EXISTS `friendlink_category`;
CREATE TABLE `friendlink_category`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '分类名称',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '友情链接分类表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of friendlink_category
-- ----------------------------
INSERT INTO `friendlink_category` VALUES (1, '首页友情链接', 1, 1, '2026-06-02 21:22:29', '2026-06-02 21:22:29');

-- ----------------------------
-- Table structure for guestbook
-- ----------------------------
DROP TABLE IF EXISTS `guestbook`;
CREATE TABLE `guestbook`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '主题',
  `booktime` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '添加时间',
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '名字',
  `grade` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '年级',
  `intention_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '意向时间',
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '留言人电子邮箱',
  `mobile` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '留言人电话',
  `qq` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '留言人qq',
  `address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '留言人地址',
  `bookmsg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '内容',
  `ip` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT 'ip地址',
  `ischeck` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否审核',
  `isread` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否读过',
  `ispc` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1电脑,0手机',
  `replyid` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '回复的id',
  `catid` tinyint(4) NULL DEFAULT NULL COMMENT '栏目',
  `resourceid` int(11) NULL DEFAULT NULL COMMENT '详情页面',
  `orientation` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '页面位置',
  `site` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '留言网址',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `index_booktime`(`booktime`) USING BTREE,
  INDEX `index_ischeck`(`ischeck`) USING BTREE,
  INDEX `index_replyid`(`replyid`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '留言表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of guestbook
-- ----------------------------

-- ----------------------------
-- Table structure for menu
-- ----------------------------
DROP TABLE IF EXISTS `menu`;
CREATE TABLE `menu`  (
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
) ENGINE = InnoDB AUTO_INCREMENT = 57 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '菜单表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of menu
-- ----------------------------
INSERT INTO `menu` VALUES (1, '仪表盘', 'House', '/dashboard', 'Dashboard', 0, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (2, '系统管理', 'Setting', '', '', 0, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (3, '管理员管理', '', '/admin/list', 'AdminList', 2, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (4, '角色管理', '', '/role/list', 'RoleList', 2, 2, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (5, '菜单管理', '', '/menu/list', 'MenuList', 2, 3, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (6, '前端导航', 'Navigation', '/nav/list', 'NavList', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (7, '模块管理', 'Grid', '', '', 0, 5, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (8, '模块列表', 'Grid', '/module/list', 'ModuleList', 7, 0, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (9, '系统配置', '', '/config/list', 'ConfigList', 2, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (10, '用户管理', 'User', '/system/user', 'UserList', 0, 4, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `menu` VALUES (11, '万能API接口', 'Connection', '/module/customapi/list', 'CustomApiRuleList', 0, 11, 1, '2026-06-02 21:01:09', '2026-06-02 21:01:09');
INSERT INTO `menu` VALUES (12, '接口管理', NULL, '/module/customapi/list', 'CustomApiRuleList', 11, 1, 1, '2026-06-02 21:01:09', '2026-06-02 21:01:09');
INSERT INTO `menu` VALUES (13, '代码生成器', 'MagicStick', '/module/codegen/list', 'CodegenList', 0, 12, 1, '2026-06-02 21:01:13', '2026-06-02 21:01:13');
INSERT INTO `menu` VALUES (14, '代码生成器', NULL, '/module/codegen/list', 'CodegenList', 13, 1, 1, '2026-06-02 21:01:13', '2026-06-02 21:01:13');
INSERT INTO `menu` VALUES (15, '添加生成配置', NULL, '/module/codegen/add', 'CodegenAdd', 13, 2, 1, '2026-06-02 21:01:13', '2026-06-02 21:01:13');
INSERT INTO `menu` VALUES (16, '标签管理', 'Goods', '/module/tag/config', 'ModuleConfig', 0, 13, 1, '2026-06-02 21:01:16', '2026-06-02 21:01:16');
INSERT INTO `menu` VALUES (17, '模块配置', NULL, '/module/tag/config', 'ModuleConfig', 16, 0, 1, '2026-06-02 21:01:16', '2026-06-02 21:01:16');
INSERT INTO `menu` VALUES (18, '标签管理', NULL, '/module/tag/list', 'TagList', 16, 0, 1, '2026-06-02 21:01:16', '2026-06-02 21:01:16');
INSERT INTO `menu` VALUES (19, '广告管理', 'Ad', '/module/advert/config', 'ModuleConfig', 0, 14, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20');
INSERT INTO `menu` VALUES (20, '模块配置', NULL, '/module/advert/config', 'ModuleConfig', 19, 0, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20');
INSERT INTO `menu` VALUES (21, '广告位管理', NULL, '/module/advert/position/list', 'AdvertPositionList', 19, 0, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20');
INSERT INTO `menu` VALUES (22, '广告列表', NULL, '/module/advert/list', 'AdvertList', 19, 0, 1, '2026-06-02 21:01:20', '2026-06-02 21:01:20');
INSERT INTO `menu` VALUES (23, '友情链接', 'Link', '/module/friendlink/config', 'ModuleConfig', 0, 15, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24');
INSERT INTO `menu` VALUES (24, '模块配置', NULL, '/module/friendlink/config', 'ModuleConfig', 23, 0, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24');
INSERT INTO `menu` VALUES (25, '分类管理', NULL, '/module/friendlink/category/list', 'FriendlinkCategoryList', 23, 0, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24');
INSERT INTO `menu` VALUES (26, '链接管理', NULL, '/module/friendlink/list', 'FriendlinkList', 23, 0, 1, '2026-06-02 21:01:24', '2026-06-02 21:01:24');
INSERT INTO `menu` VALUES (27, '留言管理', 'Setting', '/module/guestbook/config', 'ModuleConfig', 0, 16, 1, '2026-06-02 21:01:27', '2026-06-02 21:01:27');
INSERT INTO `menu` VALUES (28, '模块配置', NULL, '/module/guestbook/config', 'ModuleConfig', 27, 0, 1, '2026-06-02 21:01:27', '2026-06-02 21:01:27');
INSERT INTO `menu` VALUES (29, '留言列表', NULL, '/module/guestbook/list', 'GuestbookList', 27, 0, 1, '2026-06-02 21:01:27', '2026-06-02 21:01:27');
INSERT INTO `menu` VALUES (30, '单页面管理', 'Document', '/module/page/config', 'ModuleConfig', 0, 17, 1, '2026-06-02 21:01:31', '2026-06-02 21:01:31');
INSERT INTO `menu` VALUES (31, '模块配置', NULL, '/module/page/config', 'ModuleConfig', 30, 0, 1, '2026-06-02 21:01:31', '2026-06-02 21:01:31');
INSERT INTO `menu` VALUES (32, '单页面列表', NULL, '/module/page/list', 'PageList', 30, 1, 1, '2026-06-02 21:01:31', '2026-06-02 21:01:31');
INSERT INTO `menu` VALUES (33, '内容管理', 'Document', '/module/content/config', 'ModuleConfig', 0, 18, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34');
INSERT INTO `menu` VALUES (34, '模块配置', NULL, '/module/content/config', 'ModuleConfig', 33, 0, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34');
INSERT INTO `menu` VALUES (35, '内容列表', NULL, '/module/content/list', 'ContentList', 33, 1, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34');
INSERT INTO `menu` VALUES (36, '分类管理', NULL, '/module/content/category/list', 'CategoryList', 33, 2, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34');
INSERT INTO `menu` VALUES (37, '接口规则', NULL, '/module/content/api-rules', 'ApiRuleList', 33, 3, 1, '2026-06-02 21:01:34', '2026-06-02 21:01:34');
INSERT INTO `menu` VALUES (38, '微信管理', 'Tickets', '/module/wechat/config-base', 'ModuleConfig', 0, 19, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (39, '模块配置', NULL, '/module/wechat/config-base', 'ModuleConfig', 38, 0, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (40, '微信配置', NULL, '/module/wechat/config', 'WechatConfig', 38, 1, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (41, '分组管理', NULL, '/module/wechat/groups', 'WechatGroupList', 38, 2, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (42, '微信菜单', NULL, '/module/wechat/menu', 'WechatMenuList', 38, 3, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (43, '消息回复', NULL, '/module/wechat/auto-reply', 'AutoReplyList', 38, 4, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (44, '消息管理', NULL, '/module/wechat/messages', 'WechatMessageList', 38, 5, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (45, '微信场景', NULL, '/module/wechat/scenes', 'WechatSceneList', 38, 6, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (46, '素材管理', NULL, '/module/wechat/material', 'WechatMaterialList', 38, 7, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (47, '高级群发', NULL, '/module/wechat/mass-send', 'MassSendList', 38, 8, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (48, '粉丝管理', NULL, '/module/wechat/users', 'WechatUserList', 38, 9, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (49, '客服消息', NULL, '/module/wechat/custom', 'WechatCustom', 38, 10, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (50, '模板消息', NULL, '/module/wechat/template', 'WechatTemplate', 38, 11, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (51, '标签管理', NULL, '/module/wechat/tags', 'WechatTagList', 38, 12, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (52, '草稿箱', NULL, '/module/wechat/drafts', 'WechatDraftList', 38, 13, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (53, '发布管理', NULL, '/module/wechat/publishes', 'WechatPublishList', 38, 14, 1, '2026-06-04 21:24:46', '2026-06-04 22:09:17');
INSERT INTO `menu` VALUES (54, '数据统计', NULL, '/module/wechat/stats', 'WechatStats', 38, 15, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (55, '辅助工具', NULL, '/module/wechat/helper', 'WechatHelper', 38, 16, 1, '2026-06-04 21:24:46', '2026-06-04 21:24:46');
INSERT INTO `menu` VALUES (56, '操作日志', 'Document', '/operation-log/list', 'OperationLogList', 2, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');

-- ----------------------------
-- Table structure for module
-- ----------------------------
DROP TABLE IF EXISTS `module`;
CREATE TABLE `module`  (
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
  UNIQUE INDEX `code`(`code`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '模块表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of module
-- ----------------------------
INSERT INTO `module` VALUES (1, 'customapi', '万能API接口', '自定义SQL查询API接口插件，支持通过配置SQL模板动态返回数据库数据', '1.0.0', 'RskyCMS', 'Connection', 0, 1, 1, 11, '2026-06-02 21:01:09', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (2, 'codegen', '代码生成器', '通过可视化配置自动生成CRUD代码和页面', '1.0.0', 'RskyCMS', 'MagicStick', 0, 1, 1, 12, '2026-06-02 21:01:13', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (3, 'tag', '标签管理', '全局自定义标签管理模块，用于管理站点全局变量（如电话号码、邮箱、公司名称、地址等），支持通过 [tag:slug] 占位符在内容中自动替换', '1.0.0', 'RskyCMS', 'Goods', 0, 1, 1, 13, '2026-06-02 21:01:16', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (4, 'advert', '广告管理', '广告管理模块，支持多广告位、图片/文字/自定义HTML三种广告类型，提供广告位管理、广告内容管理、点击统计与排序功能', '1.1.0', 'RskyCMS', 'Ad', 0, 1, 1, 14, '2026-06-02 21:01:20', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (5, 'friendlink', '友情链接', '友情链接管理模块，提供链接分类管理、友链增删改查、LOGO上传、排序及按分类自动分组展示功能', '1.0.0', 'RskyCMS', 'Link', 0, 1, 1, 15, '2026-06-02 21:01:24', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (6, 'guestbook', '留言管理', '留言管理模块，提供用户提交留言、后台审核管理、留言回复、联系方式记录及IP防刷机制', '1.0.0', 'RskyCMS', 'Setting', 0, 1, 1, 16, '2026-06-02 21:01:27', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (7, 'page', '单页面管理', '单页面管理模块，提供关于我们/联系方式等独立页面的增删改查、SEO优化、内容编辑及访问权限控制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 17, '2026-06-02 21:01:31', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (8, 'content', '内容管理', '内容管理模块，提供文章/新闻等内容的增删改查、栏目管理、API输出规则、会员组访问权限控制及UUID/Slug防爬取机制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 18, '2026-06-02 21:01:34', NULL, '2026-06-02 20:56:20', '2026-06-02 21:49:57');
INSERT INTO `module` VALUES (9, 'wechat', '微信管理', '微信公众号管理模块，提供微信配置、OAuth授权登录、自定义菜单、素材管理、自动回复、粉丝管理、群发消息及场景二维码功能', '1.0.0', 'RskyCMS', 'Tickets', 0, 1, 1, 19, '2026-06-04 21:24:46', '2026-06-04 21:23:32', '2026-06-02 20:56:20', '2026-06-04 21:24:46');

-- ----------------------------
-- Table structure for module_permission
-- ----------------------------
DROP TABLE IF EXISTS `module_permission`;
CREATE TABLE `module_permission`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL COMMENT '角色ID',
  `module_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '模块代码',
  `can_install` tinyint(1) NOT NULL DEFAULT 0 COMMENT '允许安装 1是 0否',
  `can_uninstall` tinyint(1) NOT NULL DEFAULT 0 COMMENT '允许卸载 1是 0否',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `role_module`(`role_id`, `module_code`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '模块操作权限表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of module_permission
-- ----------------------------
INSERT INTO `module_permission` VALUES (1, 2, 'customapi', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (2, 2, 'codegen', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (3, 2, 'tag', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (4, 2, 'advert', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (5, 2, 'friendlink', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (6, 2, 'guestbook', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (7, 2, 'page', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (8, 2, 'content', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');
INSERT INTO `module_permission` VALUES (9, 2, 'wechat', 1, 0, '2026-06-04 21:06:42', '2026-06-04 21:06:42');

-- ----------------------------
-- Table structure for nav
-- ----------------------------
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
) ENGINE = MyISAM AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of nav
-- ----------------------------
INSERT INTO `nav` VALUES (1, '关于我们', 0, '0', '', '/about', '', 1, 0, 1, '', '关于我们', 0, '', '', '关于我们', '关于我们', '关于我们', 0, '2026-06-02 21:13:55');

-- ----------------------------
-- Table structure for page
-- ----------------------------
DROP TABLE IF EXISTS `page`;
CREATE TABLE `page`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` char(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pagedir` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `keywords` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `updatetime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `access_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'free' COMMENT '访问类型 free=免费 member=会员 group=指定组 user=指定用户',
  `access_group_ids` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT '' COMMENT '可访问的会员组ID列表，逗号分隔',
  `access_user_ids` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT '' COMMENT '可访问的用户ID列表，逗号分隔',
  `allow_guest_preview` tinyint(1) NULL DEFAULT 0 COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int(11) NULL DEFAULT 0 COMMENT '预览长度（字符数）',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_uuid`(`uuid`) USING BTREE,
  UNIQUE INDEX `uk_slug`(`slug`) USING BTREE,
  INDEX `catid`(`catid`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '单页面表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of page
-- ----------------------------
INSERT INTO `page` VALUES (1, '108a049dae926536045e97af22053968', 'cda5e391', 1, 1, '关于我们', 'about', '关于我们', '关于我们', '<p>关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们关于我们</p>', 1780667197, 'free', '', '', 0, 0);

-- ----------------------------
-- Table structure for permission
-- ----------------------------
DROP TABLE IF EXISTS `permission`;
CREATE TABLE `permission`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限名称',
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限代码',
  `action` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'list' COMMENT '操作类型：list/add/edit/delete/config',
  `route_pattern` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '路由匹配模式，如 admin/add',
  `module_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '所属模块代码',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'menu' COMMENT '类型 menu=菜单 button=操作按钮',
  `parent_id` int(11) NULL DEFAULT 0 COMMENT '父级ID',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `code`(`code`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 242 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '权限表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of permission
-- ----------------------------
INSERT INTO `permission` VALUES (1, '系统管理', 'system', 'list', NULL, NULL, 'menu', 0, 1, 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `permission` VALUES (2, '管理员管理', 'admin:list', 'list', 'admin/list', 'admin', 'menu', 1, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (3, '角色管理', 'role:list', 'list', 'role/list', 'role', 'menu', 1, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (4, '菜单管理', 'menu:list', 'list', 'menu/list', 'menu', 'menu', 1, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (5, '系统配置', 'config:list', 'list', 'config/list', 'config', 'menu', 1, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (10, '添加管理员', 'admin:add', 'add', 'admin/add', 'admin', 'button', 2, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (11, '编辑管理员', 'admin:edit', 'edit', 'admin/edit', 'admin', 'button', 2, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (12, '删除管理员', 'admin:delete', 'delete', 'admin/delete', 'admin', 'button', 2, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (13, '修改密码', 'admin:password', 'config', 'admin/password', 'admin', 'button', 2, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (14, '重置密码', 'admin:resetPassword', 'config', 'admin/resetPassword', 'admin', 'button', 2, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (15, '更新状态', 'admin:updateStatus', 'config', 'admin/updateStatus', 'admin', 'button', 2, 6, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (20, '添加角色', 'role:add', 'add', 'role/add', 'role', 'button', 3, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (21, '编辑角色', 'role:edit', 'edit', 'role/edit', 'role', 'button', 3, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (22, '删除角色', 'role:delete', 'delete', 'role/delete', 'role', 'button', 3, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (23, '设置权限', 'role:setPermission', 'config', 'role/permission', 'role', 'button', 3, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (24, '设置模块权限', 'role:setModulePermission', 'config', 'role/modulePermission', 'role', 'button', 3, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (30, '添加菜单', 'menu:add', 'add', 'menu/add', 'menu', 'button', 4, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (31, '编辑菜单', 'menu:edit', 'edit', 'menu/edit', 'menu', 'button', 4, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (32, '删除菜单', 'menu:delete', 'delete', 'menu/delete', 'menu', 'button', 4, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (33, '更新排序', 'menu:updateSort', 'config', 'menu/updateSort', 'menu', 'button', 4, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (40, '保存配置', 'config:save', 'config', 'config/save', 'config', 'button', 5, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (50, '用户管理', 'user:list', 'list', 'user/list', 'user', 'menu', 0, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (51, '添加用户', 'user:add', 'add', 'user/add', 'user', 'button', 50, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (52, '编辑用户', 'user:edit', 'edit', 'user/edit', 'user', 'button', 50, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (53, '删除用户', 'user:delete', 'delete', 'user/delete', 'user', 'button', 50, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (54, '修改密码', 'user:password', 'config', 'user/changePassword', 'user', 'button', 50, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (55, '重置密码', 'user:resetPassword', 'config', 'user/resetPassword', 'user', 'button', 50, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (56, '绑定微信', 'user:bindWechat', 'config', 'user/bindWechat', 'user', 'button', 50, 6, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (57, '解绑微信', 'user:unbindWechat', 'config', 'user/unbindWechat', 'user', 'button', 50, 7, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (58, '分配会员组', 'user:assignGroup', 'config', 'user/assign-group', 'user', 'button', 50, 8, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (59, '移除会员组', 'user:removeGroup', 'config', 'user/remove-group', 'user', 'button', 50, 9, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (60, '会员组管理', 'user-group:list', 'list', 'user-group/list', 'user-group', 'menu', 0, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (61, '添加会员组', 'user-group:add', 'add', 'user-group/add', 'user-group', 'button', 60, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (62, '编辑会员组', 'user-group:edit', 'edit', 'user-group/edit', 'user-group', 'button', 60, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (63, '删除会员组', 'user-group:delete', 'delete', 'user-group/delete', 'user-group', 'button', 60, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (64, '批量删除', 'user-group:batchDelete', 'delete', 'user-group/batch-delete', 'user-group', 'button', 60, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (65, '更新状态', 'user-group:updateStatus', 'config', 'user-group/update-status', 'user-group', 'button', 60, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (70, '分类管理', 'category:list', 'list', 'category/list', 'category', 'menu', 0, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (71, '添加分类', 'category:add', 'add', 'category/add', 'category', 'button', 70, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (72, '编辑分类', 'category:edit', 'edit', 'category/edit', 'category', 'button', 70, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (73, '删除分类', 'category:delete', 'delete', 'category/delete', 'category', 'button', 70, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (80, '导航管理', 'nav:list', 'list', 'nav/list', 'nav', 'menu', 0, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (81, '添加导航', 'nav:add', 'add', 'nav/add', 'nav', 'button', 80, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (82, '编辑导航', 'nav:edit', 'edit', 'nav/edit', 'nav', 'button', 80, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (83, '删除导航', 'nav:delete', 'delete', 'nav/delete', 'nav', 'button', 80, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (90, '模块管理', 'module:list', 'list', 'module/list', 'module', 'menu', 0, 6, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (91, '安装模块', 'module:install', 'config', 'module/install', 'module', 'button', 90, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (92, '卸载模块', 'module:uninstall', 'config', 'module/uninstall', 'module', 'button', 90, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (93, '保存模块配置', 'module:saveConfig', 'config', 'module/config', 'module', 'button', 90, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (100, '内容管理', 'content:list', 'list', 'content/list', 'content', 'menu', 0, 10, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (101, '添加内容', 'content:add', 'add', 'content/add', 'content', 'button', 100, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (102, '编辑内容', 'content:edit', 'edit', 'content/edit', 'content', 'button', 100, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (103, '删除内容', 'content:delete', 'delete', 'content/delete', 'content', 'button', 100, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (104, '批量删除', 'content:batchDelete', 'delete', 'content/batchDelete', 'content', 'button', 100, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (105, '批量移动分类', 'content:batchMoveCategory', 'config', 'content/batchMoveCategory', 'content', 'button', 100, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (106, '保存内容配置', 'content:saveConfig', 'config', 'content/saveConfig', 'content', 'button', 100, 6, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (110, '单页管理', 'page:list', 'list', 'page/list', 'page', 'menu', 0, 11, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (111, '添加单页', 'page:add', 'add', 'page/add', 'page', 'button', 110, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (112, '编辑单页', 'page:edit', 'edit', 'page/edit', 'page', 'button', 110, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (113, '删除单页', 'page:delete', 'delete', 'page/delete', 'page', 'button', 110, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (114, '保存单页配置', 'page:saveConfig', 'config', 'page/saveConfig', 'page', 'button', 110, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (120, '标签管理', 'tag:list', 'list', 'tag/list', 'tag', 'menu', 0, 12, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (121, '添加标签', 'tag:add', 'add', 'tag/add', 'tag', 'button', 120, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (122, '编辑标签', 'tag:edit', 'edit', 'tag/edit', 'tag', 'button', 120, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (123, '删除标签', 'tag:delete', 'delete', 'tag/delete', 'tag', 'button', 120, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (124, '保存标签配置', 'tag:saveConfig', 'config', 'tag/saveConfig', 'tag', 'button', 120, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (130, '广告管理', 'advert:list', 'list', 'advert/list', 'advert', 'menu', 0, 13, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (131, '添加广告', 'advert:add', 'add', 'advert/add', 'advert', 'button', 130, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (132, '编辑广告', 'advert:edit', 'edit', 'advert/edit', 'advert', 'button', 130, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (133, '删除广告', 'advert:delete', 'delete', 'advert/delete', 'advert', 'button', 130, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (134, '保存广告配置', 'advert:saveConfig', 'config', 'advert/saveConfig', 'advert', 'button', 130, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (135, '广告位管理', 'advert-position:list', 'list', 'advert/position/list', 'advert-position', 'menu', 130, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (136, '添加广告位', 'advert-position:add', 'add', 'advert/position/add', 'advert-position', 'button', 135, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (137, '编辑广告位', 'advert-position:edit', 'edit', 'advert/position/edit', 'advert-position', 'button', 135, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (138, '删除广告位', 'advert-position:delete', 'delete', 'advert/position/delete', 'advert-position', 'button', 135, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (140, '友情链接管理', 'friendlink:list', 'list', 'friendlink/list', 'friendlink', 'menu', 0, 14, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (141, '添加友情链接', 'friendlink:add', 'add', 'friendlink/add', 'friendlink', 'button', 140, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (142, '编辑友情链接', 'friendlink:edit', 'edit', 'friendlink/edit', 'friendlink', 'button', 140, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (143, '删除友情链接', 'friendlink:delete', 'delete', 'friendlink/delete', 'friendlink', 'button', 140, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (144, '保存友情链接配置', 'friendlink:saveConfig', 'config', 'friendlink/saveConfig', 'friendlink', 'button', 140, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (145, '友情链接分类', 'friendlink-category:list', 'list', 'friendlinkcategory/list', 'friendlink-category', 'menu', 140, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (146, '添加友情链接分类', 'friendlink-category:add', 'add', 'friendlinkcategory/add', 'friendlink-category', 'button', 145, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (147, '编辑友情链接分类', 'friendlink-category:edit', 'edit', 'friendlinkcategory/edit', 'friendlink-category', 'button', 145, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (148, '删除友情链接分类', 'friendlink-category:delete', 'delete', 'friendlinkcategory/delete', 'friendlink-category', 'button', 145, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (150, '留言管理', 'guestbook:list', 'list', 'guestbook/list', 'guestbook', 'menu', 0, 15, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (151, '编辑留言', 'guestbook:edit', 'edit', 'guestbook/edit', 'guestbook', 'button', 150, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (152, '删除留言', 'guestbook:delete', 'delete', 'guestbook/delete', 'guestbook', 'button', 150, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (153, '审核留言', 'guestbook:check', 'config', 'guestbook/check', 'guestbook', 'button', 150, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (154, '批量审核', 'guestbook:batchCheck', 'config', 'guestbook/batchCheck', 'guestbook', 'button', 150, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (155, '批量删除', 'guestbook:batchDelete', 'delete', 'guestbook/batchDelete', 'guestbook', 'button', 150, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (156, '保存留言配置', 'guestbook:saveConfig', 'config', 'guestbook/saveConfig', 'guestbook', 'button', 150, 6, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (160, '微信管理', 'wechat:list', 'list', 'wechat/config', 'wechat', 'menu', 0, 20, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (161, '保存微信配置', 'wechat:saveSettings', 'config', 'wechat/saveSettings', 'wechat', 'button', 160, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (162, '自动回复管理', 'wechat-autoreply:list', 'list', 'wechatautoreply/list', 'wechat-autoreply', 'menu', 160, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (163, '添加自动回复', 'wechat-autoreply:add', 'add', 'wechatautoreply/add', 'wechat-autoreply', 'button', 162, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (164, '编辑自动回复', 'wechat-autoreply:edit', 'edit', 'wechatautoreply/edit', 'wechat-autoreply', 'button', 162, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (165, '删除自动回复', 'wechat-autoreply:delete', 'delete', 'wechatautoreply/delete', 'wechat-autoreply', 'button', 162, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (166, '微信用户管理', 'wechatuser:list', 'list', 'wechatuser/list', 'wechatuser', 'menu', 160, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (167, '同步微信用户', 'wechatuser:sync', 'config', 'wechatuser/sync', 'wechatuser', 'button', 166, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (168, '微信分组管理', 'wechat-group:list', 'list', 'wechat/group/list', 'wechat-group', 'menu', 160, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (169, '添加微信分组', 'wechat-group:add', 'add', 'wechat/group/add', 'wechat-group', 'button', 168, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (170, '编辑微信分组', 'wechat-group:edit', 'edit', 'wechat/group/edit', 'wechat-group', 'button', 168, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (171, '删除微信分组', 'wechat-group:delete', 'delete', 'wechat/group/delete', 'wechat-group', 'button', 168, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (172, '微信菜单管理', 'wechat-menu:list', 'list', 'wechat/menu/list', 'wechat-menu', 'menu', 160, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (173, '添加微信菜单', 'wechat-menu:add', 'add', 'wechat/menu/add', 'wechat-menu', 'button', 172, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (174, '编辑微信菜单', 'wechat-menu:edit', 'edit', 'wechat/menu/edit', 'wechat-menu', 'button', 172, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (175, '删除微信菜单', 'wechat-menu:delete', 'delete', 'wechat/menu/delete', 'wechat-menu', 'button', 172, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (176, '同步微信菜单', 'wechat-menu:sync', 'config', 'wechat/menu/sync', 'wechat-menu', 'button', 172, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (177, '微信消息管理', 'wechat-message:list', 'list', 'wechat/message/list', 'wechat-message', 'menu', 160, 6, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (178, '回复微信消息', 'wechat-message:reply', 'config', 'wechat/message/reply', 'wechat-message', 'button', 177, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (179, '微信素材管理', 'wechat-material:list', 'list', 'wechat/material/list', 'wechat-material', 'menu', 160, 7, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (180, '上传微信素材', 'wechat-material:upload', 'config', 'wechat/material/upload', 'wechat-material', 'button', 179, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (181, '删除微信素材', 'wechat-material:delete', 'delete', 'wechat/material/delete', 'wechat-material', 'button', 179, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (182, '微信群发管理', 'masssend:list', 'list', 'masssend/list', 'masssend', 'menu', 160, 8, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (183, '添加微信群发', 'masssend:add', 'add', 'masssend/add', 'masssend', 'button', 182, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (184, '编辑微信群发', 'masssend:edit', 'edit', 'masssend/edit', 'masssend', 'button', 182, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (185, '删除微信群发', 'masssend:delete', 'delete', 'masssend/delete', 'masssend', 'button', 182, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (186, '发送微信群发', 'masssend:send', 'config', 'masssend/send', 'masssend', 'button', 182, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (190, '小程序管理', 'miniapp:list', 'list', 'miniappconfig/getConfig', 'miniapp', 'menu', 0, 21, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (191, '保存小程序配置', 'miniapp:saveConfig', 'config', 'miniappconfig/saveConfig', 'miniapp', 'button', 190, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (192, '小程序页面管理', 'miniapp-page:list', 'list', 'miniapppage/list', 'miniapp-page', 'menu', 190, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (193, '添加小程序页面', 'miniapp-page:add', 'add', 'miniapppage/add', 'miniapp-page', 'button', 192, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (194, '编辑小程序页面', 'miniapp-page:edit', 'edit', 'miniapppage/edit', 'miniapp-page', 'button', 192, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (195, '删除小程序页面', 'miniapp-page:delete', 'delete', 'miniapppage/delete', 'miniapp-page', 'button', 192, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (196, '小程序用户管理', 'miniapp-user:list', 'list', 'miniappuser/list', 'miniapp-user', 'menu', 190, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (197, '删除小程序用户', 'miniapp-user:delete', 'delete', 'miniappuser/delete', 'miniapp-user', 'button', 196, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (200, '代码生成', 'codegen:list', 'list', 'codegen/list', 'codegen', 'menu', 0, 30, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (201, '添加代码生成', 'codegen:add', 'add', 'codegen/add', 'codegen', 'button', 200, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (202, '编辑代码生成', 'codegen:edit', 'edit', 'codegen/edit', 'codegen', 'button', 200, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (203, '删除代码生成', 'codegen:delete', 'delete', 'codegen/delete', 'codegen', 'button', 200, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (204, '生成代码', 'codegen:generate', 'config', 'codegen/generate', 'codegen', 'button', 200, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (205, '卸载代码', 'codegen:uninstall', 'config', 'codegen/uninstall', 'codegen', 'button', 200, 5, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (210, '万能API管理', 'custom-api-rule:list', 'list', 'custom-api-rule/list', 'custom-api-rule', 'menu', 0, 31, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (211, '添加万能API', 'custom-api-rule:add', 'add', 'custom-api-rule/add', 'custom-api-rule', 'button', 210, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (212, '编辑万能API', 'custom-api-rule:edit', 'edit', 'custom-api-rule/edit', 'custom-api-rule', 'button', 210, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (213, '删除万能API', 'custom-api-rule:delete', 'delete', 'custom-api-rule/delete', 'custom-api-rule', 'button', 210, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (214, '切换状态', 'custom-api-rule:toggleStatus', 'config', 'custom-api-rule/toggleStatus', 'custom-api-rule', 'button', 210, 4, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (220, '内容访问控制', 'content-access:list', 'list', 'content-access/list', 'content-access', 'menu', 0, 10, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (221, '保存访问控制', 'content-access:save', 'config', 'content-access/save', 'content-access', 'button', 220, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (222, '删除访问控制', 'content-access:delete', 'delete', 'content-access/delete', 'content-access', 'button', 220, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (223, '批量设置', 'content-access:batchSet', 'config', 'content-access/batch-set', 'content-access', 'button', 220, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (230, 'API输出规则', 'content-api-rules:list', 'list', 'content/api-rules', 'content-api-rules', 'menu', 0, 10, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (231, '添加API输出规则', 'content-api-rules:add', 'add', 'content/api-rules/add', 'content-api-rules', 'button', 230, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (232, '编辑API输出规则', 'content-api-rules:edit', 'edit', 'content/api-rules/edit', 'content-api-rules', 'button', 230, 2, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (233, '删除API输出规则', 'content-api-rules:delete', 'delete', 'content/api-rules/delete', 'content-api-rules', 'button', 230, 3, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (240, '操作日志', 'operation-log:list', 'list', 'operation-log/list', 'operation-log', 'menu', 0, 50, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');
INSERT INTO `permission` VALUES (241, '清理操作日志', 'operation-log:clean', 'config', 'operation-log/clean', 'operation-log', 'button', 240, 1, 1, '2026-06-13 00:19:09', '2026-06-13 00:19:09');

-- ----------------------------
-- Table structure for role
-- ----------------------------
DROP TABLE IF EXISTS `role`;
CREATE TABLE `role`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '角色名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '描述',
  `permission_ids` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '权限ID列表，逗号分隔',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '角色表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of role
-- ----------------------------
INSERT INTO `role` VALUES (1, '超级管理员', '拥有所有权限', '*', 1, '2026-05-26 20:08:28', '2026-05-26 20:08:28');
INSERT INTO `role` VALUES (2, '开发者', '开发者', '1,5,9,10,6,8,12,14,15,18,21,22,25,26,29,32,35,36,37,40,41,42,43,44,45,46,47,48', 1, '2026-06-02 21:11:29', '2026-06-04 21:11:05');

-- ----------------------------
-- Table structure for tag
-- ----------------------------
DROP TABLE IF EXISTS `tag`;
CREATE TABLE `tag`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '标签名称',
  `slug` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '标签别名',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '标签描述',
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '标签值',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `slug`(`slug`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '标签表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of tag
-- ----------------------------
INSERT INTO `tag` VALUES (1, '网站名称', 'site_name', 'RskyCMS', 'RskyCMS', 1, 1, '2026-06-02 21:15:02', '2026-06-02 21:15:02');

-- ----------------------------
-- Table structure for user
-- ----------------------------
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user`  (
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
  `create_time` timestamp NULL DEFAULT NULL COMMENT '创建时间',
  `update_time` timestamp NULL DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `mobile`(`mobile`) USING BTREE,
  UNIQUE INDEX `email`(`email`) USING BTREE,
  UNIQUE INDEX `openid`(`openid`) USING BTREE,
  INDEX `idx_wechat_user_id`(`wechat_user_id`) USING BTREE,
  INDEX `idx_uniacid`(`uniacid`) USING BTREE,
  INDEX `idx_default_group_id`(`default_group_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '用户表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of user
-- ----------------------------
INSERT INTO `user` VALUES (1, 'badboy', '$2y$12$3Kh1ClQNnUNk8AZIvWoC8eum4iCQ3zl3TCVodvneVn0TuALM/A9FC', '随心所欲', '', 'hejmail@qq.com', NULL, NULL, NULL, NULL, 'oOd-q2EwyzPvVod7Pzcem4nPy340', NULL, 1, 0, NULL, 0, NULL, 0, 0, 0, 0, '', '', '', '', '', '', '', '', '', 1, '2026-06-02 21:12:43', '127.0.0.1', '2026-06-02 21:12:31', '2026-06-02 21:51:08');

-- ----------------------------
-- Table structure for user_group
-- ----------------------------
DROP TABLE IF EXISTS `user_group`;
CREATE TABLE `user_group`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '会员组ID',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '会员组名称',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT '' COMMENT '会员组描述',
  `level` int(11) NULL DEFAULT 0 COMMENT '会员等级，数字越大权限越高',
  `price` decimal(10, 2) NULL DEFAULT 0.00 COMMENT '会员价格（元）',
  `duration_days` int(11) NULL DEFAULT 0 COMMENT '有效期天数，0表示永久',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `sort` int(11) NULL DEFAULT 0 COMMENT '排序',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_status`(`status`) USING BTREE,
  INDEX `idx_level`(`level`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '会员组表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of user_group
-- ----------------------------
INSERT INTO `user_group` VALUES (1, '免费会员', '所有注册用户默认组', 0, 0.00, 0, 1, 0, '2026-05-28 22:38:44', '2026-05-28 22:38:44');
INSERT INTO `user_group` VALUES (2, '普通会员', '付费普通会员', 10, 99.00, 365, 1, 1, '2026-05-28 22:38:44', '2026-05-28 22:38:44');
INSERT INTO `user_group` VALUES (3, '高级会员', '付费高级会员', 20, 199.00, 365, 1, 2, '2026-05-28 22:38:44', '2026-05-28 22:38:44');
INSERT INTO `user_group` VALUES (4, 'VIP会员', 'VIP尊享会员', 30, 399.00, 365, 1, 3, '2026-05-28 22:38:44', '2026-05-28 22:38:44');

-- ----------------------------
-- Table structure for user_group_relation
-- ----------------------------
DROP TABLE IF EXISTS `user_group_relation`;
CREATE TABLE `user_group_relation`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '关联ID',
  `user_id` int(11) NOT NULL COMMENT '用户ID',
  `group_id` int(11) NOT NULL COMMENT '会员组ID',
  `expire_time` datetime NULL DEFAULT NULL COMMENT '过期时间，NULL表示永久有效',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_user_group`(`user_id`, `group_id`) USING BTREE,
  INDEX `idx_user_id`(`user_id`) USING BTREE,
  INDEX `idx_group_id`(`group_id`) USING BTREE,
  INDEX `idx_expire_time`(`expire_time`) USING BTREE,
  CONSTRAINT `fk_ugr_group` FOREIGN KEY (`group_id`) REFERENCES `user_group` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ugr_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '用户会员组关联表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of user_group_relation
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_auto_reply
-- ----------------------------
DROP TABLE IF EXISTS `wechat_auto_reply`;
CREATE TABLE `wechat_auto_reply`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `keyword` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关键词',
  `match_type` tinyint(4) NOT NULL DEFAULT 0 COMMENT '匹配类型 0精确匹配 1模糊匹配',
  `reply_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'text' COMMENT '回复类型 text image news',
  `reply_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '回复内容',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '媒体ID',
  `link_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关联类型: content=内容详情, page=单页内容, nav=导航路径',
  `link_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '关联记录ID',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `keyword`(`keyword`) USING BTREE,
  INDEX `status`(`status`) USING BTREE,
  INDEX `idx_link_type`(`link_type`) USING BTREE,
  INDEX `idx_link_id`(`link_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '自动回复规则表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_auto_reply
-- ----------------------------
INSERT INTO `wechat_auto_reply` VALUES (1, 'subscribe', 0, 'text', '欢迎关注！', '', '', 0, 1, '2026-06-04 22:14:26', '2026-06-04 22:14:26');

-- ----------------------------
-- Table structure for wechat_draft
-- ----------------------------
DROP TABLE IF EXISTS `wechat_draft`;
CREATE TABLE `wechat_draft`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '标题',
  `author` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '作者',
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '正文内容',
  `thumb_media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '封面素材ID',
  `digest` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '摘要',
  `show_cover` tinyint(4) NOT NULL DEFAULT 1 COMMENT '是否显示封面 0否 1是',
  `content_source_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '原文链接',
  `need_open_comment` tinyint(4) NOT NULL DEFAULT 0 COMMENT '是否打开评论 0否 1是',
  `only_fans_can_comment` tinyint(4) NOT NULL DEFAULT 0 COMMENT '是否粉丝可评论 0否 1是',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '微信草稿media_id',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信草稿表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_draft
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_group
-- ----------------------------
DROP TABLE IF EXISTS `wechat_group`;
CREATE TABLE `wechat_group`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '分组名称',
  `count` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '粉丝数量',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信粉丝分组表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_group
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_mass_send
-- ----------------------------
DROP TABLE IF EXISTS `wechat_mass_send`;
CREATE TABLE `wechat_mass_send`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '消息标题',
  `msg_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'text' COMMENT '消息类型 text image news mpnews',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `send_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '发送时间',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '状态 0未发送 1已发送 2发送中 3发送失败 4已撤销',
  `tag_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '按标签群发',
  `openids` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '按openid列表（逗号分隔）',
  `msg_data_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '消息数据ID',
  `msg_index` int(11) NOT NULL DEFAULT 0 COMMENT '文章在图文中的位置',
  `preview_openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '预览openid',
  `is_to_all` tinyint(4) NOT NULL DEFAULT 1 COMMENT '是否群发给所有人 0否 1是',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `msg_type`(`msg_type`) USING BTREE,
  INDEX `status`(`status`) USING BTREE,
  INDEX `tag_id`(`tag_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信群发消息记录表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_mass_send
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_material
-- ----------------------------
DROP TABLE IF EXISTS `wechat_material`;
CREATE TABLE `wechat_material`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '素材标题',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'image' COMMENT '素材类型',
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '素材地址',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `thumb_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '缩略图地址',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '素材描述',
  `width` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '宽度',
  `height` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '高度',
  `duration` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '时长(秒)',
  `file_size` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '文件大小',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `type`(`type`) USING BTREE,
  INDEX `media_id`(`media_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信素材表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_material
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_menu
-- ----------------------------
DROP TABLE IF EXISTS `wechat_menu`;
CREATE TABLE `wechat_menu`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '上级菜单ID',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '菜单名称',
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'click' COMMENT '菜单类型',
  `key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '菜单KEY',
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '跳转链接',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '素材media_id',
  `appid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '小程序appid',
  `pagepath` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '小程序页面路径',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信菜单表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_menu
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_message
-- ----------------------------
DROP TABLE IF EXISTS `wechat_message`;
CREATE TABLE `wechat_message`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `from_username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '发送者用户名',
  `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '发送者openid',
  `to_username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '接收者用户名',
  `msg_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'text' COMMENT '消息类型',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '媒体ID',
  `msg_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '消息ID',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1已读 0未读',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `from_username`(`from_username`) USING BTREE,
  INDEX `msg_type`(`msg_type`) USING BTREE,
  INDEX `idx_openid`(`openid`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信消息表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_message
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_publish
-- ----------------------------
DROP TABLE IF EXISTS `wechat_publish`;
CREATE TABLE `wechat_publish`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `draft_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '草稿ID',
  `article_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '微信文章ID',
  `media_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '素材media_id',
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '标题',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '状态 0待发布 1已发布 2发布失败',
  `publish_time` datetime NULL DEFAULT NULL COMMENT '发布时间',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `draft_id`(`draft_id`) USING BTREE,
  INDEX `article_id`(`article_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信发布记录表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_publish
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_scene
-- ----------------------------
DROP TABLE IF EXISTS `wechat_scene`;
CREATE TABLE `wechat_scene`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '场景值',
  `scene_str` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '场景字符串',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '场景描述',
  `qr_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '二维码链接',
  `scan_count` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '扫码次数',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `is_permanent` tinyint(4) NOT NULL DEFAULT 0 COMMENT '是否永久二维码 0临时 1永久',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `scene_id`(`scene_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信场景表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_scene
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_tag
-- ----------------------------
DROP TABLE IF EXISTS `wechat_tag`;
CREATE TABLE `wechat_tag`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tag_id` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '微信标签ID',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '标签名称',
  `count` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '粉丝数量',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `tag_id`(`tag_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信用户标签表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_tag
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_template
-- ----------------------------
DROP TABLE IF EXISTS `wechat_template`;
CREATE TABLE `wechat_template`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `template_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '模板ID',
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '模板标题',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '模板内容',
  `example` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '使用示例',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `template_id`(`template_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信模板消息表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_template
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_template_log
-- ----------------------------
DROP TABLE IF EXISTS `wechat_template_log`;
CREATE TABLE `wechat_template_log`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '接收者openid',
  `template_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '模板ID',
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '模板数据',
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '跳转链接',
  `msgid` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '消息ID',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '状态 0待发送 1成功 2失败',
  `error` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '错误信息',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `openid`(`openid`) USING BTREE,
  INDEX `template_id`(`template_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信模板发送记录表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_template_log
-- ----------------------------

-- ----------------------------
-- Table structure for wechat_user
-- ----------------------------
DROP TABLE IF EXISTS `wechat_user`;
CREATE TABLE `wechat_user`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `user_id` int(11) NULL DEFAULT NULL COMMENT '关联系统用户ID',
  `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户OpenID',
  `unionid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户UnionID',
  `nickname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '昵称',
  `sex` tinyint(4) NOT NULL DEFAULT 0 COMMENT '性别 0未知 1男 2女',
  `city` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '城市',
  `country` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '国家',
  `province` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '省份',
  `language` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '语言',
  `headimgurl` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '头像地址',
  `subscribe_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关注时间',
  `unsubscribe_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '取消关注时间',
  `remark` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '备注',
  `tagid_list` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '标签ID列表',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1已关注 0已取消',
  `subscribe_scene` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关注场景',
  `qr_scene` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '扫码场景值',
  `qr_scene_str` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '扫码场景值字符串',
  `acid` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '子公众号ID',
  `uniacid` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '公众号ID',
  `groupid` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '粉丝分组ID',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `update_time` datetime NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `openid`(`openid`) USING BTREE,
  INDEX `idx_user_id`(`user_id`) USING BTREE,
  INDEX `idx_uniacid`(`uniacid`) USING BTREE,
  INDEX `idx_ac`(`acid`) USING BTREE,
  INDEX `idx_update_time`(`update_time`) USING BTREE,
  INDEX `idx_nickname`(`nickname`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信粉丝表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_user
-- ----------------------------

SET FOREIGN_KEY_CHECKS = 1;
