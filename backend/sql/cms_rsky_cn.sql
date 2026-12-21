/*
 Navicat Premium Dump SQL

 Source Server         : cms_rsky_cn
 Source Server Type    : MySQL
 Source Server Version : 50740 (5.7.40-log)
 Source Host           : 182.92.64.75:3306
 Source Schema         : cms_rsky_cn

 Target Server Type    : MySQL
 Target Server Version : 50740 (5.7.40-log)
 File Encoding         : 65001

 Date: 13/09/2026 12:57:02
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
) ENGINE = InnoDB AUTO_INCREMENT = 97 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '后台操作日志表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of admin_operation_log
-- ----------------------------
INSERT INTO `admin_operation_log` VALUES (72, 1, 'Unknown', 'other', 'admin', 'info', '/api/admin/v1/auth/info', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:01');
INSERT INTO `admin_operation_log` VALUES (73, 1, 'Unknown', 'other', 'admin', 'tree', '/api/admin/v1/menu/tree', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:02');
INSERT INTO `admin_operation_log` VALUES (74, 1, 'Unknown', 'other', 'admin', 'authorizedtree', '/api/admin/v1/menu/authorizedTree', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:02');
INSERT INTO `admin_operation_log` VALUES (75, 1, 'Unknown', 'other', 'admin', 'stats', '/api/admin/v1/dashboard/stats', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:02');
INSERT INTO `admin_operation_log` VALUES (76, 1, 'Unknown', 'other', 'admin', 'tree', '/api/admin/v1/menu/tree', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:02');
INSERT INTO `admin_operation_log` VALUES (77, 1, 'Unknown', 'add', 'admin', 'clearcache', '/api/admin/v1/system/clearCache', 'POST', '[]', '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:05');
INSERT INTO `admin_operation_log` VALUES (78, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/admin/list?page=1&limit=10&keyword=', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:07');
INSERT INTO `admin_operation_log` VALUES (79, 1, 'Unknown', 'other', 'admin', 'all', '/api/admin/v1/role/all', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:07');
INSERT INTO `admin_operation_log` VALUES (80, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/role/list?page=1&limit=10', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:07');
INSERT INTO `admin_operation_log` VALUES (81, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/config/list', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:08');
INSERT INTO `admin_operation_log` VALUES (82, 1, 'Unknown', 'other', 'admin', 'operationtypes', '/api/admin/v1/operation-log/operationTypes', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:09');
INSERT INTO `admin_operation_log` VALUES (83, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/operation-log/list?page=1&limit=20&admin_name=&operation_type=&module=&start_time=&end_time=', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:09');
INSERT INTO `admin_operation_log` VALUES (84, 1, 'Unknown', 'other', 'admin', 'modules', '/api/admin/v1/operation-log/modules', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:09');
INSERT INTO `admin_operation_log` VALUES (85, 1, 'Unknown', 'other', 'admin', 'stats', '/api/admin/v1/operation-log/stats', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:09');
INSERT INTO `admin_operation_log` VALUES (86, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/module/list', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:23');
INSERT INTO `admin_operation_log` VALUES (87, 1, 'Unknown', 'other', 'admin', 'available', '/api/admin/v1/module/available', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:23');
INSERT INTO `admin_operation_log` VALUES (88, 1, 'Unknown', 'other', 'admin', 'permissions', '/api/admin/v1/module/permissions', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:23');
INSERT INTO `admin_operation_log` VALUES (89, 1, 'Unknown', 'other', 'admin', 'all', '/api/admin/v1/module/all', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:23');
INSERT INTO `admin_operation_log` VALUES (90, 1, 'Unknown', 'other', 'admin', 'tree', '/api/admin/v1/nav/tree', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:23');
INSERT INTO `admin_operation_log` VALUES (91, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/module/list', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:24');
INSERT INTO `admin_operation_log` VALUES (92, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/user/list?page=1&limit=10&keyword=', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:24');
INSERT INTO `admin_operation_log` VALUES (93, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/menu/list', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:26');
INSERT INTO `admin_operation_log` VALUES (94, 1, 'Unknown', 'add', 'admin', 'clean', '/api/admin/v1/operation-log/clean', 'POST', '{\"days\":30}', '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:36');
INSERT INTO `admin_operation_log` VALUES (95, 1, 'Unknown', 'other', 'admin', 'list', '/api/admin/v1/operation-log/list?page=1&limit=20&admin_name=&operation_type=&module=&start_time=&end_time=', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:36');
INSERT INTO `admin_operation_log` VALUES (96, 1, 'Unknown', 'other', 'admin', 'stats', '/api/admin/v1/operation-log/stats', 'GET', NULL, '120.245.24.228', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 1, NULL, '2026-09-13 11:30:36');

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
INSERT INTO `api_custom_rules` VALUES (1, 'demo', 'rskydemo', 'SELECT title FROM content WHERE id= {{id|1}} ORDER BY id DESC', 0, 300, 1000, 1, 1, '测试接口', '2026-06-02 21:30:19', '2026-06-14 00:00:38');
INSERT INTO `api_custom_rules` VALUES (2, 'demo（副本）', 'rskydemo-copy', 'SELECT title FROM content WHERE id= {{id|1}} ORDER BY id DESC', 0, 300, 1000, 0, 1, '测试接口', '2026-06-02 21:30:19', '2026-06-14 00:00:50');

-- ----------------------------
-- Table structure for api_output_rules
-- ----------------------------
DROP TABLE IF EXISTS `api_output_rules`;
CREATE TABLE `api_output_rules`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则名称',
  `rule_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '规则标识键',
  `table_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'content' COMMENT '关联数据表名',
  `field_mode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'whitelist' COMMENT '字段选择模式 whitelist=白名单 blacklist=黑名单',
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
INSERT INTO `config` VALUES (4, 'cms', 'site_description', 'RskyCMS内容管理系统，使用ThinkPHP+Vue(及Vue相关组件)+原生JS+CDN引入（Vue、Jquery）开发', '网站描述', 'text', 4, '2026-05-26 20:08:28', '2026-06-02 21:52:22');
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
INSERT INTO `config` VALUES (64, 'cms', 'frontend_domain', '', '全局前端域名（前台站点对外访问地址，不含末尾斜杠；留空 = 使用 backend/.env 的 APP_URL 或当前请求域名）', 'text', 25, '2026-12-20 01:30:00', '2026-12-20 01:30:00');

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
-- Table structure for governance_baselines
-- ----------------------------
DROP TABLE IF EXISTS `governance_baselines`;
CREATE TABLE `governance_baselines`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` int(10) UNSIGNED NOT NULL COMMENT '报告ID',
  `metrics` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '质量指标（JSON格式）',
  `trend` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '趋势数据（JSON格式）',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_report_id`(`report_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '质量基线表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_baselines
-- ----------------------------

-- ----------------------------
-- Table structure for governance_defect_verify_records
-- ----------------------------
DROP TABLE IF EXISTS `governance_defect_verify_records`;
CREATE TABLE `governance_defect_verify_records`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `defect_id` int(10) UNSIGNED NOT NULL COMMENT '缺陷ID',
  `before_result` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '修复前结果',
  `after_result` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '修复后结果',
  `verify_steps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '验证步骤',
  `verifier` int(10) UNSIGNED NOT NULL COMMENT '验证人',
  `verify_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_defect_id`(`defect_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '缺陷验证记录表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_defect_verify_records
-- ----------------------------

-- ----------------------------
-- Table structure for governance_defects
-- ----------------------------
DROP TABLE IF EXISTS `governance_defects`;
CREATE TABLE `governance_defects`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '缺陷编号（如：DEF-001）',
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '缺陷标题',
  `location` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '代码位置（文件路径:行号）',
  `phenomenon` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '现象描述',
  `impact` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '影响范围',
  `suggestion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '修复建议',
  `module` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '所属模块',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态:0待确认,1已确认,2修复中,3待验证,4已修复,5已回退,6关闭',
  `severity` tinyint(1) NOT NULL DEFAULT 2 COMMENT '严重程度:0低,1中,2高,3紧急',
  `creator_id` int(10) UNSIGNED NOT NULL COMMENT '创建人',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `confirm_time` datetime NULL DEFAULT NULL COMMENT '确认时间',
  `fix_time` datetime NULL DEFAULT NULL COMMENT '修复时间',
  `verify_time` datetime NULL DEFAULT NULL COMMENT '验证时间',
  `close_time` datetime NULL DEFAULT NULL COMMENT '关闭时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_code`(`code`) USING BTREE,
  INDEX `idx_status`(`status`) USING BTREE,
  INDEX `idx_severity`(`severity`) USING BTREE,
  INDEX `idx_module`(`module`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '缺陷清单表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_defects
-- ----------------------------

-- ----------------------------
-- Table structure for governance_quality_gate_items
-- ----------------------------
DROP TABLE IF EXISTS `governance_quality_gate_items`;
CREATE TABLE `governance_quality_gate_items`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` int(10) UNSIGNED NOT NULL COMMENT '报告ID',
  `item_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '检查项名称',
  `item_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '检查项编码',
  `result` tinyint(1) NOT NULL DEFAULT 0 COMMENT '检查结果：0通过,1不通过',
  `evidence` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '证据',
  `fix_suggestion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '整改建议',
  `check_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_report_id`(`report_id`) USING BTREE,
  INDEX `idx_result`(`result`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '质量门禁检查项表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_quality_gate_items
-- ----------------------------

-- ----------------------------
-- Table structure for governance_reports
-- ----------------------------
DROP TABLE IF EXISTS `governance_reports`;
CREATE TABLE `governance_reports`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '报告编号（如：RPT-001）',
  `scope` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'all' COMMENT '检查范围',
  `check_time` datetime NOT NULL COMMENT '检查时间',
  `overall_result` tinyint(1) NOT NULL DEFAULT 0 COMMENT '总体结论：0通过,1有条件通过,2失败',
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '检查摘要',
  `check_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '检查详情（JSON格式）',
  `baseline_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '基线数据（JSON格式）',
  `creator_id` int(10) UNSIGNED NOT NULL COMMENT '创建人',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_code`(`code`) USING BTREE,
  INDEX `idx_overall_result`(`overall_result`) USING BTREE,
  INDEX `idx_check_time`(`check_time`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '交付检查报告表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_reports
-- ----------------------------

-- ----------------------------
-- Table structure for governance_secret_detections
-- ----------------------------
DROP TABLE IF EXISTS `governance_secret_detections`;
CREATE TABLE `governance_secret_detections`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '文件路径',
  `secret_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '敏感信息类型：secret_key/password/app_secret',
  `line_number` int(10) UNSIGNED NOT NULL COMMENT '行号',
  `matched_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '匹配内容',
  `suggestion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '处理建议',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态：0待处理,1已移除,2误报',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_secret_type`(`secret_type`) USING BTREE,
  INDEX `idx_status`(`status`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '敏感信息检测表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_secret_detections
-- ----------------------------

-- ----------------------------
-- Table structure for governance_standard_gaps
-- ----------------------------
DROP TABLE IF EXISTS `governance_standard_gaps`;
CREATE TABLE `governance_standard_gaps`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `analysis_id` int(10) UNSIGNED NOT NULL COMMENT '分析批次ID',
  `type` tinyint(1) NOT NULL COMMENT '类型：0现有惯例,1现有成文,2缺失项,3冲突项',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '差距描述',
  `location` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '代码位置（文件路径:行号）',
  `evidence` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '证据（代码片段）',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_analysis_id`(`analysis_id`) USING BTREE,
  INDEX `idx_type`(`type`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '规范分析差距表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_standard_gaps
-- ----------------------------

-- ----------------------------
-- Table structure for governance_standards
-- ----------------------------
DROP TABLE IF EXISTS `governance_standards`;
CREATE TABLE `governance_standards`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '条款编号（如：PSR-001）',
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '条款标题',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '条款内容',
  `scope` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'all' COMMENT '适用范围：all/backend/frontend/database',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态：0待确认,1生效,2废弃',
  `positive_example` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '正面示例（代码片段）',
  `negative_example` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '反面示例（代码片段）',
  `rationale` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '条款依据（如：PSR-12规范）',
  `creator_id` int(10) UNSIGNED NOT NULL COMMENT '创建人',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `discard_time` datetime NULL DEFAULT NULL COMMENT '废弃时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_code`(`code`) USING BTREE,
  INDEX `idx_status`(`status`) USING BTREE,
  INDEX `idx_scope`(`scope`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '规范条款表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_standards
-- ----------------------------
INSERT INTO `governance_standards` VALUES (1, 'PSR-001', 'PHP文件必须使用<?php标签', '所有PHP文件必须使用完整的<?php标签，禁止使用短标签<?。文件编码必须为UTF-8 without BOM。', 'backend', 1, '<?php\nnamespace appmodel;', '<? echo \"Hello\";', 'PSR-12: 通用代码编码规范', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (2, 'PSR-002', '命名空间声明后必须有一个空行', '命名空间声明后必须有一个空行，use导入语句块后也必须有一个空行。', 'backend', 1, '<?php\nnamespace appmodel;\n\nuse thinkModel;', '<?php\nnamespace appmodel;\nuse thinkModel;', 'PSR-12: 命名空间和use导入', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (3, 'PSR-003', '类名必须使用StudlyCaps驼峰式', '类名必须使用首字母大写的驼峰式命名。接口名必须以Interface结尾。', 'backend', 1, 'class GovernanceStandard extends Model', 'class governance_standard', 'PSR-4: 自动加载规范', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (4, 'PSR-004', '方法名必须使用camelCase驼峰式', '方法名必须使用首字母小写的驼峰式命名。', 'backend', 1, 'public function listQuery()', 'public function list_query()', 'PSR-12: 方法命名', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (5, 'PSR-005', '常量必须全部大写', '类中常量必须全部大写，单词间用下划线分隔。', 'backend', 1, 'const SUPER_ADMIN_ID = 1;', 'const superAdminId = 1;', 'PSR-12: 常量命名', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (6, 'DOC-001', '文档必须与代码同步更新', '当代码发生变更时，相关文档必须同步更新。文档中的路径、命令、端口等引用必须与代码现状一致。', 'all', 1, '代码修改后同步更新README.md', '代码已更新但文档仍使用旧路径', '项目规范治理要求', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (7, 'SEC-001', '禁止硬编码敏感信息', '禁止在代码中硬编码密码、密钥、AppSecret等敏感信息。必须使用环境变量或配置中心。', 'backend', 1, 'env(\'DB_PASSWORD\')', '$password = \'123456\';', '安全漏洞检查要求', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);
INSERT INTO `governance_standards` VALUES (8, 'SEC-002', '用户输入必须过滤', '所有用户输入必须经过过滤和验证，防止SQL注入、XSS等攻击。', 'backend', 1, 'input(\'param.name/s\')', '$_GET[\'name\']', 'OWASP安全规范', 1, '2026-09-13 11:25:07', '2026-09-13 11:25:07', NULL);

-- ----------------------------
-- Table structure for governance_vulnerabilities
-- ----------------------------
DROP TABLE IF EXISTS `governance_vulnerabilities`;
CREATE TABLE `governance_vulnerabilities`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '漏洞编号（如：VUL-001）',
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '漏洞标题',
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '漏洞类别：sql_injection/xss/csrf/auth_bypass/upload/sensitive_info/deserialization/weak_password',
  `risk_level` tinyint(1) NOT NULL DEFAULT 1 COMMENT '风险等级：0低,1中,2高',
  `location` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '代码位置（文件路径:行号）',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '漏洞描述',
  `impact` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '影响范围',
  `suggestion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '修复建议',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态：0待修复,1已修复,2误报,3暂缓',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '误报/暂缓原因',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fix_time` datetime NULL DEFAULT NULL COMMENT '修复时间',
  `verify_time` datetime NULL DEFAULT NULL COMMENT '验证时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_code`(`code`) USING BTREE,
  INDEX `idx_risk_level`(`risk_level`) USING BTREE,
  INDEX `idx_status`(`status`) USING BTREE,
  INDEX `idx_category`(`category`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '漏洞清单表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of governance_vulnerabilities
-- ----------------------------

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
) ENGINE = InnoDB AUTO_INCREMENT = 68 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '菜单表' ROW_FORMAT = DYNAMIC;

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
INSERT INTO `menu` VALUES (56, '操作日志', '', '/operation-log/list', 'OperationLogList', 2, 5, 1, '2026-06-13 00:19:09', '2026-06-13 23:58:34');
INSERT INTO `menu` VALUES (57, '微信小程序', 'Cellphone', '/module/miniapp/config', 'MiniappConfig', 0, 50, 1, '2026-06-13 23:58:55', '2026-06-13 23:58:55');
INSERT INTO `menu` VALUES (58, '模块配置', NULL, '/module/miniapp/config', 'MiniappConfig', 57, 0, 1, '2026-06-13 23:58:55', '2026-06-13 23:58:55');
INSERT INTO `menu` VALUES (59, '页面列表', NULL, '/module/miniapp/pages', 'MiniappPageList', 57, 1, 1, '2026-06-13 23:58:55', '2026-06-13 23:58:55');
INSERT INTO `menu` VALUES (60, '会员组管理', NULL, '/module/user/group/list', 'UserGroupList', 2, 6, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (61, '规范治理', 'DataAnalysis', NULL, '', 0, 60, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (62, '规范标准', NULL, '/module/governance/standard/list', 'StandardList', 61, 1, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (63, '缺陷管理', NULL, '/module/governance/defect/list', 'DefectList', 61, 2, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (64, '漏洞管理', NULL, '/module/governance/vulnerability/list', 'VulnerabilityList', 61, 3, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (65, '规范分析', NULL, '/module/governance/analysis-page', 'AnalysisPage', 61, 4, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (66, '质量门禁', NULL, '/module/governance/quality-gate', 'QualityGate', 61, 5, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');
INSERT INTO `menu` VALUES (67, '交付报告', NULL, '/module/governance/report/list', 'ReportList', 61, 6, 1, '2026-12-19 22:00:00', '2026-12-19 22:00:00');

-- ----------------------------
-- Table structure for miniapp_page
-- ----------------------------
DROP TABLE IF EXISTS `miniapp_page`;
CREATE TABLE `miniapp_page`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '小程序端显示标题',
  `native_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '原生页面路径（如 pages/pages/pages）',
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '图标 URL',
  `webview_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT 'H5来源类型 null=纯原生 page=单页 content=内容 custom=自定义',
  `webview_target_id` int(11) UNSIGNED NULL DEFAULT NULL COMMENT '关联单页/内容主键（webview_type=page|content时使用）',
  `webview_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '自定义URL（webview_type=custom时手动输入）',
  `webview_url_cached` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '缓存完整URL（含域名），减少运行时拼接',
  `sort` int(11) NOT NULL DEFAULT 0 COMMENT '排序（越小越靠前）',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `share_title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '分享标题（为空时使用title）',
  `share_image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '分享图片URL（为空时使用icon）',
  `share_desc` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '分享描述',
  `require_login` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否需要登录 0否 1是',
  `create_time` datetime NULL DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_status_sort`(`status`, `sort`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '小程序页面配置表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of miniapp_page
-- ----------------------------

-- ----------------------------
-- Table structure for miniapp_user
-- ----------------------------
DROP TABLE IF EXISTS `miniapp_user`;
CREATE TABLE `miniapp_user`  (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `openid` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '小程序openid',
  `unionid` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '跨端unionid（关联公众号wechat模块预留）',
  `nickname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '昵称',
  `avatar_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '头像URL',
  `gender` tinyint(1) NOT NULL DEFAULT 0 COMMENT '性别 0未知 1男 2女',
  `country` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '国家',
  `province` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '省份',
  `city` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '城市',
  `language` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '语言',
  `session_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '微信session_key（仅服务端使用，绝不返回前端）',
  `first_visit_time` datetime NULL DEFAULT NULL COMMENT '首次访问时间',
  `last_visit_time` datetime NULL DEFAULT NULL COMMENT '最后访问时间',
  `visit_count` int(11) NOT NULL DEFAULT 0 COMMENT '访问次数',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `create_time` datetime NULL DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime NULL DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_openid`(`openid`) USING BTREE,
  INDEX `idx_unionid`(`unionid`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '小程序用户表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of miniapp_user
-- ----------------------------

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
) ENGINE = InnoDB AUTO_INCREMENT = 12 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '模块表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of module
-- ----------------------------
INSERT INTO `module` VALUES (1, 'customapi', '万能API接口', '自定义SQL查询API接口插件，支持通过配置SQL模板动态返回数据库数据', '1.0.0', 'RskyCMS', 'Connection', 0, 1, 1, 11, '2026-06-02 21:01:09', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (2, 'codegen', '代码生成器', '通过可视化配置自动生成CRUD代码和页面', '1.0.0', 'RskyCMS', 'MagicStick', 0, 1, 1, 12, '2026-06-02 21:01:13', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (3, 'tag', '标签管理', '全局自定义标签管理模块，用于管理站点全局变量（如电话号码、邮箱、公司名称、地址等），支持通过 [tag:slug] 占位符在内容中自动替换', '1.0.0', 'RskyCMS', 'Goods', 0, 1, 1, 13, '2026-06-02 21:01:16', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (4, 'advert', '广告管理', '广告管理模块，支持多广告位、图片/文字/自定义HTML三种广告类型，提供广告位管理、广告内容管理、点击统计与排序功能', '1.1.0', 'RskyCMS', 'Ad', 0, 1, 1, 14, '2026-06-02 21:01:20', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (5, 'friendlink', '友情链接', '友情链接管理模块，提供链接分类管理、友链增删改查、LOGO上传、排序及按分类自动分组展示功能', '1.0.0', 'RskyCMS', 'Link', 0, 1, 1, 15, '2026-06-02 21:01:24', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (6, 'guestbook', '留言管理', '留言管理模块，提供用户提交留言、后台审核管理、留言回复、联系方式记录及IP防刷机制', '1.0.0', 'RskyCMS', 'Setting', 0, 1, 1, 16, '2026-06-02 21:01:27', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (7, 'page', '单页面管理', '单页面管理模块，提供关于我们/联系方式等独立页面的增删改查、SEO优化、内容编辑及访问权限控制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 17, '2026-06-02 21:01:31', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (8, 'content', '内容管理', '内容管理模块，提供文章/新闻等内容的增删改查、栏目管理、API输出规则、会员组访问权限控制及UUID/Slug防爬取机制', '1.0.0', 'RskyCMS', 'Document', 0, 1, 1, 18, '2026-06-02 21:01:34', NULL, '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (9, 'wechat', '微信管理', '微信公众号管理模块，提供微信配置、OAuth授权登录、自定义菜单、素材管理、自动回复、粉丝管理、群发消息、场景二维码、客服消息、模板消息、用户标签、草稿箱、发布管理及数据统计等全功能支持', '2.0.0', 'RskyCMS', 'Tickets', 0, 1, 1, 19, '2026-06-04 21:24:46', '2026-06-04 21:23:32', '2026-06-02 20:56:20', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (10, 'miniapp', '微信小程序', '微信小程序模块，提供页面配置、用户管理、分享功能，支持 uni-app + Vue3 + uView Pro + 无界微前端', '1.0.0', 'RskyCMS', 'Cellphone', 0, 1, 1, 50, '2026-06-13 23:58:55', NULL, '2026-06-13 23:58:50', '2026-06-13 23:59:01');
INSERT INTO `module` VALUES (11, 'order', '订单系统', '商品管理、订单管理、微信支付一体化模块', '1.0.0', 'RskyCMS', 'ShoppingCart', 0, 0, 1, 22, NULL, NULL, '2026-12-19 22:55:00', '2026-12-19 22:55:00');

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
) ENGINE = InnoDB AUTO_INCREMENT = 283 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = '权限表' ROW_FORMAT = DYNAMIC;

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
-- Records of permission（2026-12-19 补齐：规范治理 / 订单 菜单级 + 按钮级权限）
-- ----------------------------
INSERT INTO `permission` VALUES (242, '规范标准', 'governance-standards:list', 'list', 'governance/standards', 'governance-standards', 'menu', 0, 61, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (243, '缺陷管理', 'governance-defects:list', 'list', 'governance/defects', 'governance-defects', 'menu', 0, 62, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (244, '漏洞管理', 'governance-vulnerabilities:list', 'list', 'governance/vulnerabilities', 'governance-vulnerabilities', 'menu', 0, 63, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (245, '规范分析', 'governance-analyzer:list', 'list', 'governance/standards/analyze', 'governance-analyzer', 'menu', 0, 64, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (246, '质量门禁', 'governance-quality-gate:list', 'list', 'governance/delivery/gate', 'governance-quality-gate', 'menu', 0, 65, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (247, '交付报告', 'governance-reports:list', 'list', 'governance/delivery/reports', 'governance-reports', 'menu', 0, 66, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (248, '订单管理', 'order:list', 'list', 'order/list', 'order', 'menu', 0, 22, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (249, '商品管理', 'order-product:list', 'list', 'orderproduct/list', 'order-product', 'menu', 0, 23, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (250, '支付配置', 'order-config:list', 'list', 'order/getConfig', 'order-config', 'menu', 0, 24, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (251, '新增规范条款', 'governance-standards:add', 'add', 'governance/standards/add', 'governance-standards', 'button', 242, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (252, '编辑规范条款', 'governance-standards:edit', 'edit', 'governance/standards/edit', 'governance-standards', 'button', 242, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (253, '删除规范条款', 'governance-standards:delete', 'delete', 'governance/standards/delete', 'governance-standards', 'button', 242, 3, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (254, '规范条款状态', 'governance-standards:updateStatus', 'config', 'governance/standards/update-status', 'governance-standards', 'button', 242, 4, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (255, '规范分析', 'governance-standards:analyze', 'config', 'governance/standards/analyze', 'governance-standards', 'button', 245, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (256, '保存规范差距', 'governance-standards:save', 'config', 'governance/standards/gaps/save', 'governance-standards', 'button', 245, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (257, '同步技能文件', 'governance-standards:syncSkills', 'config', 'governance/standards/sync-skills', 'governance-standards', 'button', 245, 3, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (258, '校验文档', 'governance-standards:validateDocs', 'config', 'governance/standards/validate-docs', 'governance-standards', 'button', 245, 4, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (259, '新增缺陷', 'governance-defects:add', 'add', 'governance/defects/add', 'governance-defects', 'button', 243, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (260, '编辑缺陷', 'governance-defects:edit', 'edit', 'governance/defects/edit', 'governance-defects', 'button', 243, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (261, '删除缺陷', 'governance-defects:delete', 'delete', 'governance/defects/delete', 'governance-defects', 'button', 243, 3, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (262, '缺陷状态流转', 'governance-defects:updateStatus', 'config', 'governance/defects/update-status', 'governance-defects', 'button', 243, 4, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (263, '验证缺陷', 'governance-defects:verify', 'config', 'governance/defects/verify', 'governance-defects', 'button', 243, 5, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (264, '回退缺陷验证', 'governance-defects:rollback', 'config', 'governance/defects/rollback', 'governance-defects', 'button', 243, 6, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (265, '新增漏洞', 'governance-vulnerabilities:add', 'add', 'governance/vulnerabilities/add', 'governance-vulnerabilities', 'button', 244, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (266, '编辑漏洞', 'governance-vulnerabilities:edit', 'edit', 'governance/vulnerabilities/edit', 'governance-vulnerabilities', 'button', 244, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (267, '删除漏洞', 'governance-vulnerabilities:delete', 'delete', 'governance/vulnerabilities/delete', 'governance-vulnerabilities', 'button', 244, 3, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (268, '漏洞状态', 'governance-vulnerabilities:updateStatus', 'config', 'governance/vulnerabilities/update-status', 'governance-vulnerabilities', 'button', 244, 4, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (269, '敏感信息检测', 'governance-vulnerabilities:detectSecrets', 'config', 'governance/vulnerabilities/detect-secrets', 'governance-vulnerabilities', 'button', 244, 5, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (270, '保存敏感信息结果', 'governance-vulnerabilities:save', 'config', 'governance/vulnerabilities/secrets/save', 'governance-vulnerabilities', 'button', 244, 6, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (271, '全量安全扫描', 'governance-vulnerabilities:fullScan', 'config', 'governance/vulnerabilities/full-scan', 'governance-vulnerabilities', 'button', 244, 7, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (272, '执行质量门禁', 'governance-delivery:gate', 'config', 'governance/delivery/gate', 'governance-delivery', 'button', 246, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (273, '保存门禁报告', 'governance-delivery:save', 'config', 'governance/delivery/gate/save', 'governance-delivery', 'button', 246, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (274, '查看交付报告', 'governance-delivery:reports', 'config', 'governance/delivery/reports', 'governance-delivery', 'button', 247, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (275, '删除交付报告', 'governance-delivery:delete', 'delete', 'governance/delivery/reports/delete', 'governance-delivery', 'button', 247, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (276, '取消订单', 'order:cancel', 'config', 'order/cancel', 'order', 'button', 248, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (277, '订单退款', 'order:refund', 'config', 'order/refund', 'order', 'button', 248, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (278, '新增商品', 'order-product:add', 'add', 'orderproduct/add', 'order-product', 'button', 249, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (279, '编辑商品', 'order-product:edit', 'edit', 'orderproduct/edit', 'order-product', 'button', 249, 2, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (280, '删除商品', 'order-product:delete', 'delete', 'orderproduct/delete', 'order-product', 'button', 249, 3, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (281, '商品上下架', 'order-product:updateStatus', 'config', 'orderproduct/updateStatus', 'order-product', 'button', 249, 4, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');
INSERT INTO `permission` VALUES (282, '保存支付配置', 'order:saveConfig', 'config', 'order/saveConfig', 'order', 'button', 250, 1, 1, '2026-12-19 22:55:00', '2026-12-19 22:55:00');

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
INSERT INTO `role` VALUES (2, '开发者', '开发者', '1,5,9,10,6,8,12,14,15,18,21,22,25,26,29,32,35,36,37,40,41,42,43,44,45,46,47,48,60,61,62,63,64,65,66,67,242,243,244,245,246,247,248,249,250,251,252,253,254,255,256,257,258,259,260,261,262,263,264,265,266,267,268,269,270,271,272,273,274,275,276,277,278,279,280,281,282', 1, '2026-06-02 21:11:29', '2026-12-19 22:00:00');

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
) ENGINE = InnoDB AUTO_INCREMENT = 1001 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '微信消息表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of wechat_message
-- ----------------------------
INSERT INTO `wechat_message` VALUES (1, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-15 23:34:00', '2026-06-15 23:34:00');
INSERT INTO `wechat_message` VALUES (2, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-23 21:31:41', '2026-06-23 21:31:41');
INSERT INTO `wechat_message` VALUES (3, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-23 22:01:44', '2026-06-23 22:01:44');
INSERT INTO `wechat_message` VALUES (4, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-24 21:05:31', '2026-06-24 21:05:31');
INSERT INTO `wechat_message` VALUES (5, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-24 21:35:33', '2026-06-24 21:35:33');
INSERT INTO `wechat_message` VALUES (6, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-24 22:05:34', '2026-06-24 22:05:34');
INSERT INTO `wechat_message` VALUES (7, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-24 23:04:50', '2026-06-24 23:04:50');
INSERT INTO `wechat_message` VALUES (8, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-24 23:34:51', '2026-06-24 23:34:51');
INSERT INTO `wechat_message` VALUES (9, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 09:31:03', '2026-06-25 09:31:03');
INSERT INTO `wechat_message` VALUES (10, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 10:01:05', '2026-06-25 10:01:05');
INSERT INTO `wechat_message` VALUES (11, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 10:31:06', '2026-06-25 10:31:06');
INSERT INTO `wechat_message` VALUES (12, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 11:01:09', '2026-06-25 11:01:09');
INSERT INTO `wechat_message` VALUES (13, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 20:32:12', '2026-06-25 20:32:12');
INSERT INTO `wechat_message` VALUES (14, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 21:02:14', '2026-06-25 21:02:14');
INSERT INTO `wechat_message` VALUES (15, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 21:32:16', '2026-06-25 21:32:16');
INSERT INTO `wechat_message` VALUES (16, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 22:02:17', '2026-06-25 22:02:17');
INSERT INTO `wechat_message` VALUES (17, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 22:32:20', '2026-06-25 22:32:20');
INSERT INTO `wechat_message` VALUES (18, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 23:02:22', '2026-06-25 23:02:22');
INSERT INTO `wechat_message` VALUES (19, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-25 23:32:23', '2026-06-25 23:32:23');
INSERT INTO `wechat_message` VALUES (20, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-26 23:44:46', '2026-06-26 23:44:46');
INSERT INTO `wechat_message` VALUES (21, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-29 14:34:39', '2026-06-29 14:34:39');
INSERT INTO `wechat_message` VALUES (22, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-29 15:04:45', '2026-06-29 15:04:45');
INSERT INTO `wechat_message` VALUES (23, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-29 22:13:30', '2026-06-29 22:13:30');
INSERT INTO `wechat_message` VALUES (24, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-29 22:33:32', '2026-06-29 22:33:32');
INSERT INTO `wechat_message` VALUES (25, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-29 23:03:34', '2026-06-29 23:03:34');
INSERT INTO `wechat_message` VALUES (26, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-29 23:33:36', '2026-06-29 23:33:36');
INSERT INTO `wechat_message` VALUES (27, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-30 09:10:41', '2026-06-30 09:10:41');
INSERT INTO `wechat_message` VALUES (28, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-30 21:31:05', '2026-06-30 21:31:05');
INSERT INTO `wechat_message` VALUES (29, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-30 22:01:11', '2026-06-30 22:01:11');
INSERT INTO `wechat_message` VALUES (30, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-30 22:19:16', '2026-06-30 22:19:16');
INSERT INTO `wechat_message` VALUES (31, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-30 23:01:18', '2026-06-30 23:01:18');
INSERT INTO `wechat_message` VALUES (32, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-06-30 23:31:20', '2026-06-30 23:31:20');
INSERT INTO `wechat_message` VALUES (33, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 09:01:26', '2026-07-01 09:01:26');
INSERT INTO `wechat_message` VALUES (34, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: CLICK | 按钮KEY: default_key', '', '', 1, '2026-07-01 09:02:33', '2026-07-01 09:02:33');
INSERT INTO `wechat_message` VALUES (35, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 09:31:28', '2026-07-01 09:31:28');
INSERT INTO `wechat_message` VALUES (36, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 10:01:30', '2026-07-01 10:01:30');
INSERT INTO `wechat_message` VALUES (37, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 10:31:32', '2026-07-01 10:31:32');
INSERT INTO `wechat_message` VALUES (38, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 11:01:35', '2026-07-01 11:01:35');
INSERT INTO `wechat_message` VALUES (39, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 13:31:38', '2026-07-01 13:31:38');
INSERT INTO `wechat_message` VALUES (40, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 14:01:40', '2026-07-01 14:01:40');
INSERT INTO `wechat_message` VALUES (41, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 14:31:42', '2026-07-01 14:31:42');
INSERT INTO `wechat_message` VALUES (42, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 15:01:44', '2026-07-01 15:01:44');
INSERT INTO `wechat_message` VALUES (43, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 20:01:49', '2026-07-01 20:01:49');
INSERT INTO `wechat_message` VALUES (44, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 20:31:51', '2026-07-01 20:31:51');
INSERT INTO `wechat_message` VALUES (45, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 21:01:42', '2026-07-01 21:01:42');
INSERT INTO `wechat_message` VALUES (46, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 21:33:04', '2026-07-01 21:33:04');
INSERT INTO `wechat_message` VALUES (47, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 22:01:09', '2026-07-01 22:01:09');
INSERT INTO `wechat_message` VALUES (48, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 22:01:15', '2026-07-01 22:01:15');
INSERT INTO `wechat_message` VALUES (49, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 22:31:17', '2026-07-01 22:31:17');
INSERT INTO `wechat_message` VALUES (50, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-01 23:01:19', '2026-07-01 23:01:19');
INSERT INTO `wechat_message` VALUES (51, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 09:31:30', '2026-07-02 09:31:30');
INSERT INTO `wechat_message` VALUES (52, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 10:01:32', '2026-07-02 10:01:32');
INSERT INTO `wechat_message` VALUES (53, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 10:31:29', '2026-07-02 10:31:29');
INSERT INTO `wechat_message` VALUES (54, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 10:31:33', '2026-07-02 10:31:33');
INSERT INTO `wechat_message` VALUES (55, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 11:01:18', '2026-07-02 11:01:18');
INSERT INTO `wechat_message` VALUES (56, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 11:31:38', '2026-07-02 11:31:38');
INSERT INTO `wechat_message` VALUES (57, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 13:31:41', '2026-07-02 13:31:41');
INSERT INTO `wechat_message` VALUES (58, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 14:01:43', '2026-07-02 14:01:43');
INSERT INTO `wechat_message` VALUES (59, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 14:31:45', '2026-07-02 14:31:45');
INSERT INTO `wechat_message` VALUES (60, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 15:01:46', '2026-07-02 15:01:46');
INSERT INTO `wechat_message` VALUES (61, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 15:31:50', '2026-07-02 15:31:50');
INSERT INTO `wechat_message` VALUES (62, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 20:01:53', '2026-07-02 20:01:53');
INSERT INTO `wechat_message` VALUES (63, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 20:31:55', '2026-07-02 20:31:55');
INSERT INTO `wechat_message` VALUES (64, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 20:35:57', '2026-07-02 20:35:57');
INSERT INTO `wechat_message` VALUES (65, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 21:01:19', '2026-07-02 21:01:19');
INSERT INTO `wechat_message` VALUES (66, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 21:05:06', '2026-07-02 21:05:06');
INSERT INTO `wechat_message` VALUES (67, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 21:31:11', '2026-07-02 21:31:11');
INSERT INTO `wechat_message` VALUES (68, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 22:01:30', '2026-07-02 22:01:30');
INSERT INTO `wechat_message` VALUES (69, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-02 22:31:33', '2026-07-02 22:31:33');
INSERT INTO `wechat_message` VALUES (70, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 09:01:45', '2026-07-03 09:01:45');
INSERT INTO `wechat_message` VALUES (71, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 09:28:09', '2026-07-03 09:28:09');
INSERT INTO `wechat_message` VALUES (72, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 09:31:47', '2026-07-03 09:31:47');
INSERT INTO `wechat_message` VALUES (73, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 10:01:18', '2026-07-03 10:01:18');
INSERT INTO `wechat_message` VALUES (74, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 10:30:48', '2026-07-03 10:30:48');
INSERT INTO `wechat_message` VALUES (75, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 10:31:50', '2026-07-03 10:31:50');
INSERT INTO `wechat_message` VALUES (76, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 11:01:53', '2026-07-03 11:01:53');
INSERT INTO `wechat_message` VALUES (77, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 11:04:42', '2026-07-03 11:04:42');
INSERT INTO `wechat_message` VALUES (78, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 13:31:57', '2026-07-03 13:31:57');
INSERT INTO `wechat_message` VALUES (79, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 14:02:00', '2026-07-03 14:02:00');
INSERT INTO `wechat_message` VALUES (80, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 14:31:02', '2026-07-03 14:31:02');
INSERT INTO `wechat_message` VALUES (81, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 15:01:04', '2026-07-03 15:01:04');
INSERT INTO `wechat_message` VALUES (82, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 15:31:07', '2026-07-03 15:31:07');
INSERT INTO `wechat_message` VALUES (83, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 20:01:13', '2026-07-03 20:01:13');
INSERT INTO `wechat_message` VALUES (84, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 20:05:08', '2026-07-03 20:05:08');
INSERT INTO `wechat_message` VALUES (85, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 20:31:11', '2026-07-03 20:31:11');
INSERT INTO `wechat_message` VALUES (86, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 21:01:15', '2026-07-03 21:01:15');
INSERT INTO `wechat_message` VALUES (87, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 21:01:17', '2026-07-03 21:01:17');
INSERT INTO `wechat_message` VALUES (88, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 21:31:19', '2026-07-03 21:31:19');
INSERT INTO `wechat_message` VALUES (89, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 22:01:21', '2026-07-03 22:01:21');
INSERT INTO `wechat_message` VALUES (90, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 22:01:22', '2026-07-03 22:01:22');
INSERT INTO `wechat_message` VALUES (91, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-03 22:31:17', '2026-07-03 22:31:17');
INSERT INTO `wechat_message` VALUES (92, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 09:01:10', '2026-07-06 09:01:10');
INSERT INTO `wechat_message` VALUES (93, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 09:31:12', '2026-07-06 09:31:12');
INSERT INTO `wechat_message` VALUES (94, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 10:01:14', '2026-07-06 10:01:14');
INSERT INTO `wechat_message` VALUES (95, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 10:31:19', '2026-07-06 10:31:19');
INSERT INTO `wechat_message` VALUES (96, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 11:01:23', '2026-07-06 11:01:23');
INSERT INTO `wechat_message` VALUES (97, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 11:31:25', '2026-07-06 11:31:25');
INSERT INTO `wechat_message` VALUES (98, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 13:31:28', '2026-07-06 13:31:28');
INSERT INTO `wechat_message` VALUES (99, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 13:31:37', '2026-07-06 13:31:37');
INSERT INTO `wechat_message` VALUES (100, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 14:00:57', '2026-07-06 14:00:57');
INSERT INTO `wechat_message` VALUES (101, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 14:01:30', '2026-07-06 14:01:30');
INSERT INTO `wechat_message` VALUES (102, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 14:31:16', '2026-07-06 14:31:16');
INSERT INTO `wechat_message` VALUES (103, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 14:31:32', '2026-07-06 14:31:32');
INSERT INTO `wechat_message` VALUES (104, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 15:01:34', '2026-07-06 15:01:34');
INSERT INTO `wechat_message` VALUES (105, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 15:01:36', '2026-07-06 15:01:36');
INSERT INTO `wechat_message` VALUES (106, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 15:31:37', '2026-07-06 15:31:37');
INSERT INTO `wechat_message` VALUES (107, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 20:02:01', '2026-07-06 20:02:01');
INSERT INTO `wechat_message` VALUES (108, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 20:02:01', '2026-07-06 20:02:01');
INSERT INTO `wechat_message` VALUES (109, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 20:31:27', '2026-07-06 20:31:27');
INSERT INTO `wechat_message` VALUES (110, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 20:31:28', '2026-07-06 20:31:28');
INSERT INTO `wechat_message` VALUES (111, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 21:01:03', '2026-07-06 21:01:03');
INSERT INTO `wechat_message` VALUES (112, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 21:31:07', '2026-07-06 21:31:07');
INSERT INTO `wechat_message` VALUES (113, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 21:31:07', '2026-07-06 21:31:07');
INSERT INTO `wechat_message` VALUES (114, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 22:01:10', '2026-07-06 22:01:10');
INSERT INTO `wechat_message` VALUES (115, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 22:01:11', '2026-07-06 22:01:11');
INSERT INTO `wechat_message` VALUES (116, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 22:31:15', '2026-07-06 22:31:15');
INSERT INTO `wechat_message` VALUES (117, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 22:31:15', '2026-07-06 22:31:15');
INSERT INTO `wechat_message` VALUES (118, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-06 22:31:16', '2026-07-06 22:31:16');
INSERT INTO `wechat_message` VALUES (119, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 09:01:24', '2026-07-07 09:01:24');
INSERT INTO `wechat_message` VALUES (120, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 09:01:25', '2026-07-07 09:01:25');
INSERT INTO `wechat_message` VALUES (121, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 09:31:28', '2026-07-07 09:31:28');
INSERT INTO `wechat_message` VALUES (122, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 09:31:29', '2026-07-07 09:31:29');
INSERT INTO `wechat_message` VALUES (123, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 09:31:29', '2026-07-07 09:31:29');
INSERT INTO `wechat_message` VALUES (124, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 10:01:34', '2026-07-07 10:01:34');
INSERT INTO `wechat_message` VALUES (125, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 10:01:35', '2026-07-07 10:01:35');
INSERT INTO `wechat_message` VALUES (126, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 10:31:40', '2026-07-07 10:31:40');
INSERT INTO `wechat_message` VALUES (127, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 10:31:40', '2026-07-07 10:31:40');
INSERT INTO `wechat_message` VALUES (128, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 11:01:45', '2026-07-07 11:01:45');
INSERT INTO `wechat_message` VALUES (129, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 11:01:45', '2026-07-07 11:01:45');
INSERT INTO `wechat_message` VALUES (130, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 11:31:51', '2026-07-07 11:31:51');
INSERT INTO `wechat_message` VALUES (131, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 11:31:51', '2026-07-07 11:31:51');
INSERT INTO `wechat_message` VALUES (132, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 11:31:52', '2026-07-07 11:31:52');
INSERT INTO `wechat_message` VALUES (133, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 13:31:56', '2026-07-07 13:31:56');
INSERT INTO `wechat_message` VALUES (134, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 13:31:56', '2026-07-07 13:31:56');
INSERT INTO `wechat_message` VALUES (135, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 13:31:57', '2026-07-07 13:31:57');
INSERT INTO `wechat_message` VALUES (136, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 14:01:02', '2026-07-07 14:01:02');
INSERT INTO `wechat_message` VALUES (137, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 14:31:08', '2026-07-07 14:31:08');
INSERT INTO `wechat_message` VALUES (138, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 20:01:08', '2026-07-07 20:01:08');
INSERT INTO `wechat_message` VALUES (139, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 20:01:08', '2026-07-07 20:01:08');
INSERT INTO `wechat_message` VALUES (140, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 20:31:13', '2026-07-07 20:31:13');
INSERT INTO `wechat_message` VALUES (141, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 20:31:14', '2026-07-07 20:31:14');
INSERT INTO `wechat_message` VALUES (142, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 20:31:15', '2026-07-07 20:31:15');
INSERT INTO `wechat_message` VALUES (143, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 21:01:19', '2026-07-07 21:01:19');
INSERT INTO `wechat_message` VALUES (144, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 21:01:21', '2026-07-07 21:01:21');
INSERT INTO `wechat_message` VALUES (145, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 21:01:21', '2026-07-07 21:01:21');
INSERT INTO `wechat_message` VALUES (146, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 21:31:26', '2026-07-07 21:31:26');
INSERT INTO `wechat_message` VALUES (147, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 21:31:26', '2026-07-07 21:31:26');
INSERT INTO `wechat_message` VALUES (148, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 22:01:31', '2026-07-07 22:01:31');
INSERT INTO `wechat_message` VALUES (149, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 22:01:32', '2026-07-07 22:01:32');
INSERT INTO `wechat_message` VALUES (150, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 22:31:37', '2026-07-07 22:31:37');
INSERT INTO `wechat_message` VALUES (151, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 22:31:37', '2026-07-07 22:31:37');
INSERT INTO `wechat_message` VALUES (152, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-07 22:31:38', '2026-07-07 22:31:38');
INSERT INTO `wechat_message` VALUES (153, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 09:01:44', '2026-07-08 09:01:44');
INSERT INTO `wechat_message` VALUES (154, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 09:01:44', '2026-07-08 09:01:44');
INSERT INTO `wechat_message` VALUES (155, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 09:01:45', '2026-07-08 09:01:45');
INSERT INTO `wechat_message` VALUES (156, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 09:31:49', '2026-07-08 09:31:49');
INSERT INTO `wechat_message` VALUES (157, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 09:31:50', '2026-07-08 09:31:50');
INSERT INTO `wechat_message` VALUES (158, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 10:01:55', '2026-07-08 10:01:55');
INSERT INTO `wechat_message` VALUES (159, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 10:01:56', '2026-07-08 10:01:56');
INSERT INTO `wechat_message` VALUES (160, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 10:32:01', '2026-07-08 10:32:01');
INSERT INTO `wechat_message` VALUES (161, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:01:07', '2026-07-08 11:01:07');
INSERT INTO `wechat_message` VALUES (162, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:01:08', '2026-07-08 11:01:08');
INSERT INTO `wechat_message` VALUES (163, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:01:09', '2026-07-08 11:01:09');
INSERT INTO `wechat_message` VALUES (164, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:31:13', '2026-07-08 11:31:13');
INSERT INTO `wechat_message` VALUES (165, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:31:14', '2026-07-08 11:31:14');
INSERT INTO `wechat_message` VALUES (166, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:31:14', '2026-07-08 11:31:14');
INSERT INTO `wechat_message` VALUES (167, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 11:31:14', '2026-07-08 11:31:14');
INSERT INTO `wechat_message` VALUES (168, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 13:31:19', '2026-07-08 13:31:19');
INSERT INTO `wechat_message` VALUES (169, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 13:31:19', '2026-07-08 13:31:19');
INSERT INTO `wechat_message` VALUES (170, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 13:31:20', '2026-07-08 13:31:20');
INSERT INTO `wechat_message` VALUES (171, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 14:01:24', '2026-07-08 14:01:24');
INSERT INTO `wechat_message` VALUES (172, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 14:01:25', '2026-07-08 14:01:25');
INSERT INTO `wechat_message` VALUES (173, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 14:31:31', '2026-07-08 14:31:31');
INSERT INTO `wechat_message` VALUES (174, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 14:31:31', '2026-07-08 14:31:31');
INSERT INTO `wechat_message` VALUES (175, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 15:01:37', '2026-07-08 15:01:37');
INSERT INTO `wechat_message` VALUES (176, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 15:01:37', '2026-07-08 15:01:37');
INSERT INTO `wechat_message` VALUES (177, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 15:01:37', '2026-07-08 15:01:37');
INSERT INTO `wechat_message` VALUES (178, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 15:31:42', '2026-07-08 15:31:42');
INSERT INTO `wechat_message` VALUES (179, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 20:00:50', '2026-07-08 20:00:50');
INSERT INTO `wechat_message` VALUES (180, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 20:00:50', '2026-07-08 20:00:50');
INSERT INTO `wechat_message` VALUES (181, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 20:01:54', '2026-07-08 20:01:54');
INSERT INTO `wechat_message` VALUES (182, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 20:31:10', '2026-07-08 20:31:10');
INSERT INTO `wechat_message` VALUES (183, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 21:01:11', '2026-07-08 21:01:11');
INSERT INTO `wechat_message` VALUES (184, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 21:31:11', '2026-07-08 21:31:11');
INSERT INTO `wechat_message` VALUES (185, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 22:01:12', '2026-07-08 22:01:12');
INSERT INTO `wechat_message` VALUES (186, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-08 22:31:14', '2026-07-08 22:31:14');
INSERT INTO `wechat_message` VALUES (187, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 09:01:47', '2026-07-09 09:01:47');
INSERT INTO `wechat_message` VALUES (188, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 09:31:49', '2026-07-09 09:31:49');
INSERT INTO `wechat_message` VALUES (189, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 10:01:50', '2026-07-09 10:01:50');
INSERT INTO `wechat_message` VALUES (190, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 10:31:53', '2026-07-09 10:31:53');
INSERT INTO `wechat_message` VALUES (191, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 11:01:55', '2026-07-09 11:01:55');
INSERT INTO `wechat_message` VALUES (192, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 11:31:57', '2026-07-09 11:31:57');
INSERT INTO `wechat_message` VALUES (193, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 13:32:00', '2026-07-09 13:32:00');
INSERT INTO `wechat_message` VALUES (194, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 14:01:02', '2026-07-09 14:01:02');
INSERT INTO `wechat_message` VALUES (195, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 14:31:05', '2026-07-09 14:31:05');
INSERT INTO `wechat_message` VALUES (196, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 15:01:07', '2026-07-09 15:01:07');
INSERT INTO `wechat_message` VALUES (197, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 15:31:13', '2026-07-09 15:31:13');
INSERT INTO `wechat_message` VALUES (198, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 20:01:17', '2026-07-09 20:01:17');
INSERT INTO `wechat_message` VALUES (199, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 20:31:19', '2026-07-09 20:31:19');
INSERT INTO `wechat_message` VALUES (200, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 21:01:22', '2026-07-09 21:01:22');
INSERT INTO `wechat_message` VALUES (201, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 21:31:24', '2026-07-09 21:31:24');
INSERT INTO `wechat_message` VALUES (202, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 22:01:27', '2026-07-09 22:01:27');
INSERT INTO `wechat_message` VALUES (203, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-09 22:31:29', '2026-07-09 22:31:29');
INSERT INTO `wechat_message` VALUES (204, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 09:01:37', '2026-07-10 09:01:37');
INSERT INTO `wechat_message` VALUES (205, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 09:31:38', '2026-07-10 09:31:38');
INSERT INTO `wechat_message` VALUES (206, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 10:01:40', '2026-07-10 10:01:40');
INSERT INTO `wechat_message` VALUES (207, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 10:31:42', '2026-07-10 10:31:42');
INSERT INTO `wechat_message` VALUES (208, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 11:01:44', '2026-07-10 11:01:44');
INSERT INTO `wechat_message` VALUES (209, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 11:31:48', '2026-07-10 11:31:48');
INSERT INTO `wechat_message` VALUES (210, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 13:31:51', '2026-07-10 13:31:51');
INSERT INTO `wechat_message` VALUES (211, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 14:01:53', '2026-07-10 14:01:53');
INSERT INTO `wechat_message` VALUES (212, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 14:31:56', '2026-07-10 14:31:56');
INSERT INTO `wechat_message` VALUES (213, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 15:01:58', '2026-07-10 15:01:58');
INSERT INTO `wechat_message` VALUES (214, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 15:32:01', '2026-07-10 15:32:01');
INSERT INTO `wechat_message` VALUES (215, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 20:01:05', '2026-07-10 20:01:05');
INSERT INTO `wechat_message` VALUES (216, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 20:31:07', '2026-07-10 20:31:07');
INSERT INTO `wechat_message` VALUES (217, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 21:01:09', '2026-07-10 21:01:09');
INSERT INTO `wechat_message` VALUES (218, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 21:31:12', '2026-07-10 21:31:12');
INSERT INTO `wechat_message` VALUES (219, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 22:01:15', '2026-07-10 22:01:15');
INSERT INTO `wechat_message` VALUES (220, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-10 22:31:17', '2026-07-10 22:31:17');
INSERT INTO `wechat_message` VALUES (221, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 09:01:33', '2026-07-13 09:01:33');
INSERT INTO `wechat_message` VALUES (222, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 09:01:58', '2026-07-13 09:01:58');
INSERT INTO `wechat_message` VALUES (223, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 09:32:01', '2026-07-13 09:32:01');
INSERT INTO `wechat_message` VALUES (224, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 10:00:47', '2026-07-13 10:00:47');
INSERT INTO `wechat_message` VALUES (225, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 10:01:03', '2026-07-13 10:01:03');
INSERT INTO `wechat_message` VALUES (226, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 10:30:52', '2026-07-13 10:30:52');
INSERT INTO `wechat_message` VALUES (227, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 11:01:11', '2026-07-13 11:01:11');
INSERT INTO `wechat_message` VALUES (228, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 11:01:39', '2026-07-13 11:01:39');
INSERT INTO `wechat_message` VALUES (229, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 11:30:52', '2026-07-13 11:30:52');
INSERT INTO `wechat_message` VALUES (230, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 13:31:19', '2026-07-13 13:31:19');
INSERT INTO `wechat_message` VALUES (231, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 14:01:40', '2026-07-13 14:01:40');
INSERT INTO `wechat_message` VALUES (232, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 14:31:43', '2026-07-13 14:31:43');
INSERT INTO `wechat_message` VALUES (233, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 15:01:20', '2026-07-13 15:01:20');
INSERT INTO `wechat_message` VALUES (234, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 15:01:46', '2026-07-13 15:01:46');
INSERT INTO `wechat_message` VALUES (235, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 15:31:26', '2026-07-13 15:31:26');
INSERT INTO `wechat_message` VALUES (236, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 20:01:54', '2026-07-13 20:01:54');
INSERT INTO `wechat_message` VALUES (237, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 20:31:56', '2026-07-13 20:31:56');
INSERT INTO `wechat_message` VALUES (238, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 21:01:58', '2026-07-13 21:01:58');
INSERT INTO `wechat_message` VALUES (239, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 21:32:00', '2026-07-13 21:32:00');
INSERT INTO `wechat_message` VALUES (240, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 22:01:03', '2026-07-13 22:01:03');
INSERT INTO `wechat_message` VALUES (241, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-13 22:21:07', '2026-07-13 22:21:07');
INSERT INTO `wechat_message` VALUES (242, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 09:01:23', '2026-07-14 09:01:23');
INSERT INTO `wechat_message` VALUES (243, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 09:31:25', '2026-07-14 09:31:25');
INSERT INTO `wechat_message` VALUES (244, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 10:01:27', '2026-07-14 10:01:27');
INSERT INTO `wechat_message` VALUES (245, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 10:31:30', '2026-07-14 10:31:30');
INSERT INTO `wechat_message` VALUES (246, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 11:01:47', '2026-07-14 11:01:47');
INSERT INTO `wechat_message` VALUES (247, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 11:31:50', '2026-07-14 11:31:50');
INSERT INTO `wechat_message` VALUES (248, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 13:31:53', '2026-07-14 13:31:53');
INSERT INTO `wechat_message` VALUES (249, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 14:01:56', '2026-07-14 14:01:56');
INSERT INTO `wechat_message` VALUES (250, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 14:31:58', '2026-07-14 14:31:58');
INSERT INTO `wechat_message` VALUES (251, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 15:02:00', '2026-07-14 15:02:00');
INSERT INTO `wechat_message` VALUES (252, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 15:31:03', '2026-07-14 15:31:03');
INSERT INTO `wechat_message` VALUES (253, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 20:01:10', '2026-07-14 20:01:10');
INSERT INTO `wechat_message` VALUES (254, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 20:31:12', '2026-07-14 20:31:12');
INSERT INTO `wechat_message` VALUES (255, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 21:01:16', '2026-07-14 21:01:16');
INSERT INTO `wechat_message` VALUES (256, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 21:31:18', '2026-07-14 21:31:18');
INSERT INTO `wechat_message` VALUES (257, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 22:01:21', '2026-07-14 22:01:21');
INSERT INTO `wechat_message` VALUES (258, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 22:31:23', '2026-07-14 22:31:23');
INSERT INTO `wechat_message` VALUES (259, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-14 23:10:26', '2026-07-14 23:10:26');
INSERT INTO `wechat_message` VALUES (260, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 09:01:35', '2026-07-15 09:01:35');
INSERT INTO `wechat_message` VALUES (261, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 09:31:37', '2026-07-15 09:31:37');
INSERT INTO `wechat_message` VALUES (262, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 10:01:39', '2026-07-15 10:01:39');
INSERT INTO `wechat_message` VALUES (263, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 10:31:41', '2026-07-15 10:31:41');
INSERT INTO `wechat_message` VALUES (264, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 11:01:45', '2026-07-15 11:01:45');
INSERT INTO `wechat_message` VALUES (265, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 11:31:47', '2026-07-15 11:31:47');
INSERT INTO `wechat_message` VALUES (266, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 13:31:50', '2026-07-15 13:31:50');
INSERT INTO `wechat_message` VALUES (267, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 14:01:53', '2026-07-15 14:01:53');
INSERT INTO `wechat_message` VALUES (268, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 14:31:55', '2026-07-15 14:31:55');
INSERT INTO `wechat_message` VALUES (269, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 15:01:58', '2026-07-15 15:01:58');
INSERT INTO `wechat_message` VALUES (270, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 15:32:02', '2026-07-15 15:32:02');
INSERT INTO `wechat_message` VALUES (271, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 20:01:06', '2026-07-15 20:01:06');
INSERT INTO `wechat_message` VALUES (272, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 20:31:08', '2026-07-15 20:31:08');
INSERT INTO `wechat_message` VALUES (273, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 21:01:11', '2026-07-15 21:01:11');
INSERT INTO `wechat_message` VALUES (274, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 21:31:14', '2026-07-15 21:31:14');
INSERT INTO `wechat_message` VALUES (275, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 22:01:17', '2026-07-15 22:01:17');
INSERT INTO `wechat_message` VALUES (276, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-15 22:31:19', '2026-07-15 22:31:19');
INSERT INTO `wechat_message` VALUES (277, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 09:01:41', '2026-07-16 09:01:41');
INSERT INTO `wechat_message` VALUES (278, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 09:31:43', '2026-07-16 09:31:43');
INSERT INTO `wechat_message` VALUES (279, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 10:01:46', '2026-07-16 10:01:46');
INSERT INTO `wechat_message` VALUES (280, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 10:31:48', '2026-07-16 10:31:48');
INSERT INTO `wechat_message` VALUES (281, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 11:01:52', '2026-07-16 11:01:52');
INSERT INTO `wechat_message` VALUES (282, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 11:31:55', '2026-07-16 11:31:55');
INSERT INTO `wechat_message` VALUES (283, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 13:31:58', '2026-07-16 13:31:58');
INSERT INTO `wechat_message` VALUES (284, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 14:02:00', '2026-07-16 14:02:00');
INSERT INTO `wechat_message` VALUES (285, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 14:31:03', '2026-07-16 14:31:03');
INSERT INTO `wechat_message` VALUES (286, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 15:01:05', '2026-07-16 15:01:05');
INSERT INTO `wechat_message` VALUES (287, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 15:31:12', '2026-07-16 15:31:12');
INSERT INTO `wechat_message` VALUES (288, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 20:01:17', '2026-07-16 20:01:17');
INSERT INTO `wechat_message` VALUES (289, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 20:31:19', '2026-07-16 20:31:19');
INSERT INTO `wechat_message` VALUES (290, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 21:01:21', '2026-07-16 21:01:21');
INSERT INTO `wechat_message` VALUES (291, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 21:31:25', '2026-07-16 21:31:25');
INSERT INTO `wechat_message` VALUES (292, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 22:01:28', '2026-07-16 22:01:28');
INSERT INTO `wechat_message` VALUES (293, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-16 22:31:30', '2026-07-16 22:31:30');
INSERT INTO `wechat_message` VALUES (294, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 09:01:41', '2026-07-17 09:01:41');
INSERT INTO `wechat_message` VALUES (295, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 09:31:42', '2026-07-17 09:31:42');
INSERT INTO `wechat_message` VALUES (296, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 10:01:45', '2026-07-17 10:01:45');
INSERT INTO `wechat_message` VALUES (297, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 10:31:47', '2026-07-17 10:31:47');
INSERT INTO `wechat_message` VALUES (298, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 11:01:50', '2026-07-17 11:01:50');
INSERT INTO `wechat_message` VALUES (299, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 11:31:52', '2026-07-17 11:31:52');
INSERT INTO `wechat_message` VALUES (300, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 13:31:55', '2026-07-17 13:31:55');
INSERT INTO `wechat_message` VALUES (301, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 14:01:57', '2026-07-17 14:01:57');
INSERT INTO `wechat_message` VALUES (302, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 14:31:59', '2026-07-17 14:31:59');
INSERT INTO `wechat_message` VALUES (303, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 15:01:03', '2026-07-17 15:01:03');
INSERT INTO `wechat_message` VALUES (304, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 15:31:07', '2026-07-17 15:31:07');
INSERT INTO `wechat_message` VALUES (305, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 20:01:11', '2026-07-17 20:01:11');
INSERT INTO `wechat_message` VALUES (306, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 20:31:13', '2026-07-17 20:31:13');
INSERT INTO `wechat_message` VALUES (307, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 21:00:16', '2026-07-17 21:00:16');
INSERT INTO `wechat_message` VALUES (308, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 22:01:23', '2026-07-17 22:01:23');
INSERT INTO `wechat_message` VALUES (309, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-17 22:31:25', '2026-07-17 22:31:25');
INSERT INTO `wechat_message` VALUES (310, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 09:01:07', '2026-07-20 09:01:07');
INSERT INTO `wechat_message` VALUES (311, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 09:31:09', '2026-07-20 09:31:09');
INSERT INTO `wechat_message` VALUES (312, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 10:01:11', '2026-07-20 10:01:11');
INSERT INTO `wechat_message` VALUES (313, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 10:31:16', '2026-07-20 10:31:16');
INSERT INTO `wechat_message` VALUES (314, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 11:01:35', '2026-07-20 11:01:35');
INSERT INTO `wechat_message` VALUES (315, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 11:31:06', '2026-07-20 11:31:06');
INSERT INTO `wechat_message` VALUES (316, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 13:31:48', '2026-07-20 13:31:48');
INSERT INTO `wechat_message` VALUES (317, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 14:01:46', '2026-07-20 14:01:46');
INSERT INTO `wechat_message` VALUES (318, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 14:31:48', '2026-07-20 14:31:48');
INSERT INTO `wechat_message` VALUES (319, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 15:01:23', '2026-07-20 15:01:23');
INSERT INTO `wechat_message` VALUES (320, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 15:31:25', '2026-07-20 15:31:25');
INSERT INTO `wechat_message` VALUES (321, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 20:01:53', '2026-07-20 20:01:53');
INSERT INTO `wechat_message` VALUES (322, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 20:31:56', '2026-07-20 20:31:56');
INSERT INTO `wechat_message` VALUES (323, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 21:01:59', '2026-07-20 21:01:59');
INSERT INTO `wechat_message` VALUES (324, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 21:32:02', '2026-07-20 21:32:02');
INSERT INTO `wechat_message` VALUES (325, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 22:01:08', '2026-07-20 22:01:08');
INSERT INTO `wechat_message` VALUES (326, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-20 22:31:34', '2026-07-20 22:31:34');
INSERT INTO `wechat_message` VALUES (327, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 09:01:36', '2026-07-21 09:01:36');
INSERT INTO `wechat_message` VALUES (328, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 09:31:38', '2026-07-21 09:31:38');
INSERT INTO `wechat_message` VALUES (329, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 10:01:40', '2026-07-21 10:01:40');
INSERT INTO `wechat_message` VALUES (330, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 10:31:43', '2026-07-21 10:31:43');
INSERT INTO `wechat_message` VALUES (331, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 11:01:48', '2026-07-21 11:01:48');
INSERT INTO `wechat_message` VALUES (332, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 11:31:51', '2026-07-21 11:31:51');
INSERT INTO `wechat_message` VALUES (333, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 13:31:54', '2026-07-21 13:31:54');
INSERT INTO `wechat_message` VALUES (334, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 14:01:57', '2026-07-21 14:01:57');
INSERT INTO `wechat_message` VALUES (335, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 14:31:59', '2026-07-21 14:31:59');
INSERT INTO `wechat_message` VALUES (336, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 15:01:02', '2026-07-21 15:01:02');
INSERT INTO `wechat_message` VALUES (337, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 15:31:06', '2026-07-21 15:31:06');
INSERT INTO `wechat_message` VALUES (338, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 20:01:10', '2026-07-21 20:01:10');
INSERT INTO `wechat_message` VALUES (339, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 20:31:13', '2026-07-21 20:31:13');
INSERT INTO `wechat_message` VALUES (340, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 21:01:28', '2026-07-21 21:01:28');
INSERT INTO `wechat_message` VALUES (341, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 21:31:30', '2026-07-21 21:31:30');
INSERT INTO `wechat_message` VALUES (342, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 22:01:33', '2026-07-21 22:01:33');
INSERT INTO `wechat_message` VALUES (343, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-21 22:31:28', '2026-07-21 22:31:28');
INSERT INTO `wechat_message` VALUES (344, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 09:01:34', '2026-07-22 09:01:34');
INSERT INTO `wechat_message` VALUES (345, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 09:31:36', '2026-07-22 09:31:36');
INSERT INTO `wechat_message` VALUES (346, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 10:01:38', '2026-07-22 10:01:38');
INSERT INTO `wechat_message` VALUES (347, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 10:31:41', '2026-07-22 10:31:41');
INSERT INTO `wechat_message` VALUES (348, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 11:01:44', '2026-07-22 11:01:44');
INSERT INTO `wechat_message` VALUES (349, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 11:20:47', '2026-07-22 11:20:47');
INSERT INTO `wechat_message` VALUES (350, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 13:31:54', '2026-07-22 13:31:54');
INSERT INTO `wechat_message` VALUES (351, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 14:01:56', '2026-07-22 14:01:56');
INSERT INTO `wechat_message` VALUES (352, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 14:31:58', '2026-07-22 14:31:58');
INSERT INTO `wechat_message` VALUES (353, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 15:01:03', '2026-07-22 15:01:03');
INSERT INTO `wechat_message` VALUES (354, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 15:31:06', '2026-07-22 15:31:06');
INSERT INTO `wechat_message` VALUES (355, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 20:01:10', '2026-07-22 20:01:10');
INSERT INTO `wechat_message` VALUES (356, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 20:31:12', '2026-07-22 20:31:12');
INSERT INTO `wechat_message` VALUES (357, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 21:01:15', '2026-07-22 21:01:15');
INSERT INTO `wechat_message` VALUES (358, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 21:31:18', '2026-07-22 21:31:18');
INSERT INTO `wechat_message` VALUES (359, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 22:01:21', '2026-07-22 22:01:21');
INSERT INTO `wechat_message` VALUES (360, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-22 22:31:23', '2026-07-22 22:31:23');
INSERT INTO `wechat_message` VALUES (361, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 09:01:34', '2026-07-23 09:01:34');
INSERT INTO `wechat_message` VALUES (362, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 09:31:35', '2026-07-23 09:31:35');
INSERT INTO `wechat_message` VALUES (363, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 10:01:37', '2026-07-23 10:01:37');
INSERT INTO `wechat_message` VALUES (364, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 10:31:41', '2026-07-23 10:31:41');
INSERT INTO `wechat_message` VALUES (365, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 11:01:44', '2026-07-23 11:01:44');
INSERT INTO `wechat_message` VALUES (366, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 11:31:47', '2026-07-23 11:31:47');
INSERT INTO `wechat_message` VALUES (367, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 13:31:50', '2026-07-23 13:31:50');
INSERT INTO `wechat_message` VALUES (368, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 14:01:52', '2026-07-23 14:01:52');
INSERT INTO `wechat_message` VALUES (369, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 14:31:54', '2026-07-23 14:31:54');
INSERT INTO `wechat_message` VALUES (370, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 15:01:57', '2026-07-23 15:01:57');
INSERT INTO `wechat_message` VALUES (371, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 15:32:00', '2026-07-23 15:32:00');
INSERT INTO `wechat_message` VALUES (372, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 20:01:05', '2026-07-23 20:01:05');
INSERT INTO `wechat_message` VALUES (373, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 20:31:07', '2026-07-23 20:31:07');
INSERT INTO `wechat_message` VALUES (374, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 21:00:10', '2026-07-23 21:00:10');
INSERT INTO `wechat_message` VALUES (375, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 21:01:11', '2026-07-23 21:01:11');
INSERT INTO `wechat_message` VALUES (376, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 22:01:18', '2026-07-23 22:01:18');
INSERT INTO `wechat_message` VALUES (377, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-23 22:31:20', '2026-07-23 22:31:20');
INSERT INTO `wechat_message` VALUES (378, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 09:01:32', '2026-07-24 09:01:32');
INSERT INTO `wechat_message` VALUES (379, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 09:31:34', '2026-07-24 09:31:34');
INSERT INTO `wechat_message` VALUES (380, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 10:01:36', '2026-07-24 10:01:36');
INSERT INTO `wechat_message` VALUES (381, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 10:31:38', '2026-07-24 10:31:38');
INSERT INTO `wechat_message` VALUES (382, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 11:01:42', '2026-07-24 11:01:42');
INSERT INTO `wechat_message` VALUES (383, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 11:31:44', '2026-07-24 11:31:44');
INSERT INTO `wechat_message` VALUES (384, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 13:31:49', '2026-07-24 13:31:49');
INSERT INTO `wechat_message` VALUES (385, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 14:01:51', '2026-07-24 14:01:51');
INSERT INTO `wechat_message` VALUES (386, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 14:31:54', '2026-07-24 14:31:54');
INSERT INTO `wechat_message` VALUES (387, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 15:01:56', '2026-07-24 15:01:56');
INSERT INTO `wechat_message` VALUES (388, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 15:31:59', '2026-07-24 15:31:59');
INSERT INTO `wechat_message` VALUES (389, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 20:01:04', '2026-07-24 20:01:04');
INSERT INTO `wechat_message` VALUES (390, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 20:31:06', '2026-07-24 20:31:06');
INSERT INTO `wechat_message` VALUES (391, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 21:01:08', '2026-07-24 21:01:08');
INSERT INTO `wechat_message` VALUES (392, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 21:31:10', '2026-07-24 21:31:10');
INSERT INTO `wechat_message` VALUES (393, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 22:01:46', '2026-07-24 22:01:46');
INSERT INTO `wechat_message` VALUES (394, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-24 22:31:48', '2026-07-24 22:31:48');
INSERT INTO `wechat_message` VALUES (395, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 09:01:05', '2026-07-27 09:01:05');
INSERT INTO `wechat_message` VALUES (396, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 09:31:08', '2026-07-27 09:31:08');
INSERT INTO `wechat_message` VALUES (397, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 10:01:10', '2026-07-27 10:01:10');
INSERT INTO `wechat_message` VALUES (398, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 10:31:13', '2026-07-27 10:31:13');
INSERT INTO `wechat_message` VALUES (399, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 11:01:16', '2026-07-27 11:01:16');
INSERT INTO `wechat_message` VALUES (400, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 11:31:18', '2026-07-27 11:31:18');
INSERT INTO `wechat_message` VALUES (401, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 13:31:21', '2026-07-27 13:31:21');
INSERT INTO `wechat_message` VALUES (402, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 14:01:24', '2026-07-27 14:01:24');
INSERT INTO `wechat_message` VALUES (403, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 14:31:26', '2026-07-27 14:31:26');
INSERT INTO `wechat_message` VALUES (404, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 15:01:28', '2026-07-27 15:01:28');
INSERT INTO `wechat_message` VALUES (405, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 15:31:32', '2026-07-27 15:31:32');
INSERT INTO `wechat_message` VALUES (406, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 20:01:36', '2026-07-27 20:01:36');
INSERT INTO `wechat_message` VALUES (407, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 20:31:39', '2026-07-27 20:31:39');
INSERT INTO `wechat_message` VALUES (408, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 21:01:41', '2026-07-27 21:01:41');
INSERT INTO `wechat_message` VALUES (409, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 21:31:43', '2026-07-27 21:31:43');
INSERT INTO `wechat_message` VALUES (410, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 22:01:47', '2026-07-27 22:01:47');
INSERT INTO `wechat_message` VALUES (411, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-27 22:31:48', '2026-07-27 22:31:48');
INSERT INTO `wechat_message` VALUES (412, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 09:02:01', '2026-07-28 09:02:01');
INSERT INTO `wechat_message` VALUES (413, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 09:31:06', '2026-07-28 09:31:06');
INSERT INTO `wechat_message` VALUES (414, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 10:01:09', '2026-07-28 10:01:09');
INSERT INTO `wechat_message` VALUES (415, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 10:31:13', '2026-07-28 10:31:13');
INSERT INTO `wechat_message` VALUES (416, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 11:01:15', '2026-07-28 11:01:15');
INSERT INTO `wechat_message` VALUES (417, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 11:31:18', '2026-07-28 11:31:18');
INSERT INTO `wechat_message` VALUES (418, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 13:31:22', '2026-07-28 13:31:22');
INSERT INTO `wechat_message` VALUES (419, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 14:01:24', '2026-07-28 14:01:24');
INSERT INTO `wechat_message` VALUES (420, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 14:31:26', '2026-07-28 14:31:26');
INSERT INTO `wechat_message` VALUES (421, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 15:01:29', '2026-07-28 15:01:29');
INSERT INTO `wechat_message` VALUES (422, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 15:31:32', '2026-07-28 15:31:32');
INSERT INTO `wechat_message` VALUES (423, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 20:01:36', '2026-07-28 20:01:36');
INSERT INTO `wechat_message` VALUES (424, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 20:31:38', '2026-07-28 20:31:38');
INSERT INTO `wechat_message` VALUES (425, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 21:01:41', '2026-07-28 21:01:41');
INSERT INTO `wechat_message` VALUES (426, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 21:31:43', '2026-07-28 21:31:43');
INSERT INTO `wechat_message` VALUES (427, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 22:01:46', '2026-07-28 22:01:46');
INSERT INTO `wechat_message` VALUES (428, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-28 22:31:48', '2026-07-28 22:31:48');
INSERT INTO `wechat_message` VALUES (429, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 09:02:01', '2026-07-29 09:02:01');
INSERT INTO `wechat_message` VALUES (430, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 09:11:03', '2026-07-29 09:11:03');
INSERT INTO `wechat_message` VALUES (431, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 10:01:11', '2026-07-29 10:01:11');
INSERT INTO `wechat_message` VALUES (432, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 10:31:12', '2026-07-29 10:31:12');
INSERT INTO `wechat_message` VALUES (433, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 11:01:15', '2026-07-29 11:01:15');
INSERT INTO `wechat_message` VALUES (434, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 11:31:17', '2026-07-29 11:31:17');
INSERT INTO `wechat_message` VALUES (435, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 13:31:20', '2026-07-29 13:31:20');
INSERT INTO `wechat_message` VALUES (436, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 14:01:23', '2026-07-29 14:01:23');
INSERT INTO `wechat_message` VALUES (437, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 14:31:25', '2026-07-29 14:31:25');
INSERT INTO `wechat_message` VALUES (438, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 15:01:27', '2026-07-29 15:01:27');
INSERT INTO `wechat_message` VALUES (439, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 15:31:31', '2026-07-29 15:31:31');
INSERT INTO `wechat_message` VALUES (440, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 20:01:35', '2026-07-29 20:01:35');
INSERT INTO `wechat_message` VALUES (441, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 20:31:38', '2026-07-29 20:31:38');
INSERT INTO `wechat_message` VALUES (442, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 21:01:40', '2026-07-29 21:01:40');
INSERT INTO `wechat_message` VALUES (443, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 21:31:42', '2026-07-29 21:31:42');
INSERT INTO `wechat_message` VALUES (444, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 22:01:45', '2026-07-29 22:01:45');
INSERT INTO `wechat_message` VALUES (445, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-29 22:31:47', '2026-07-29 22:31:47');
INSERT INTO `wechat_message` VALUES (446, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 09:01:58', '2026-07-30 09:01:58');
INSERT INTO `wechat_message` VALUES (447, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 09:32:00', '2026-07-30 09:32:00');
INSERT INTO `wechat_message` VALUES (448, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 10:01:02', '2026-07-30 10:01:02');
INSERT INTO `wechat_message` VALUES (449, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 10:31:05', '2026-07-30 10:31:05');
INSERT INTO `wechat_message` VALUES (450, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 11:01:08', '2026-07-30 11:01:08');
INSERT INTO `wechat_message` VALUES (451, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 11:31:11', '2026-07-30 11:31:11');
INSERT INTO `wechat_message` VALUES (452, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 13:31:14', '2026-07-30 13:31:14');
INSERT INTO `wechat_message` VALUES (453, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 14:01:17', '2026-07-30 14:01:17');
INSERT INTO `wechat_message` VALUES (454, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 14:31:19', '2026-07-30 14:31:19');
INSERT INTO `wechat_message` VALUES (455, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 15:01:21', '2026-07-30 15:01:21');
INSERT INTO `wechat_message` VALUES (456, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 15:31:25', '2026-07-30 15:31:25');
INSERT INTO `wechat_message` VALUES (457, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 20:01:29', '2026-07-30 20:01:29');
INSERT INTO `wechat_message` VALUES (458, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 20:31:31', '2026-07-30 20:31:31');
INSERT INTO `wechat_message` VALUES (459, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 21:01:34', '2026-07-30 21:01:34');
INSERT INTO `wechat_message` VALUES (460, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 21:31:36', '2026-07-30 21:31:36');
INSERT INTO `wechat_message` VALUES (461, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 22:01:39', '2026-07-30 22:01:39');
INSERT INTO `wechat_message` VALUES (462, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-30 22:31:41', '2026-07-30 22:31:41');
INSERT INTO `wechat_message` VALUES (463, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 00:20:46', '2026-07-31 00:20:46');
INSERT INTO `wechat_message` VALUES (464, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 09:01:54', '2026-07-31 09:01:54');
INSERT INTO `wechat_message` VALUES (465, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 09:31:56', '2026-07-31 09:31:56');
INSERT INTO `wechat_message` VALUES (466, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 10:01:58', '2026-07-31 10:01:58');
INSERT INTO `wechat_message` VALUES (467, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 10:32:01', '2026-07-31 10:32:01');
INSERT INTO `wechat_message` VALUES (468, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 11:01:04', '2026-07-31 11:01:04');
INSERT INTO `wechat_message` VALUES (469, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 11:31:06', '2026-07-31 11:31:06');
INSERT INTO `wechat_message` VALUES (470, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 13:31:09', '2026-07-31 13:31:09');
INSERT INTO `wechat_message` VALUES (471, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 14:01:12', '2026-07-31 14:01:12');
INSERT INTO `wechat_message` VALUES (472, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 14:31:14', '2026-07-31 14:31:14');
INSERT INTO `wechat_message` VALUES (473, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 15:01:17', '2026-07-31 15:01:17');
INSERT INTO `wechat_message` VALUES (474, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 15:31:20', '2026-07-31 15:31:20');
INSERT INTO `wechat_message` VALUES (475, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 20:01:24', '2026-07-31 20:01:24');
INSERT INTO `wechat_message` VALUES (476, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 20:31:26', '2026-07-31 20:31:26');
INSERT INTO `wechat_message` VALUES (477, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 21:01:28', '2026-07-31 21:01:28');
INSERT INTO `wechat_message` VALUES (478, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 21:31:31', '2026-07-31 21:31:31');
INSERT INTO `wechat_message` VALUES (479, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 22:01:33', '2026-07-31 22:01:33');
INSERT INTO `wechat_message` VALUES (480, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-07-31 22:31:35', '2026-07-31 22:31:35');
INSERT INTO `wechat_message` VALUES (481, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 09:01:31', '2026-08-03 09:01:31');
INSERT INTO `wechat_message` VALUES (482, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 09:31:33', '2026-08-03 09:31:33');
INSERT INTO `wechat_message` VALUES (483, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 10:01:35', '2026-08-03 10:01:35');
INSERT INTO `wechat_message` VALUES (484, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 10:31:37', '2026-08-03 10:31:37');
INSERT INTO `wechat_message` VALUES (485, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 11:01:40', '2026-08-03 11:01:40');
INSERT INTO `wechat_message` VALUES (486, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 11:31:43', '2026-08-03 11:31:43');
INSERT INTO `wechat_message` VALUES (487, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 13:31:46', '2026-08-03 13:31:46');
INSERT INTO `wechat_message` VALUES (488, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 14:01:49', '2026-08-03 14:01:49');
INSERT INTO `wechat_message` VALUES (489, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 14:31:51', '2026-08-03 14:31:51');
INSERT INTO `wechat_message` VALUES (490, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 15:01:53', '2026-08-03 15:01:53');
INSERT INTO `wechat_message` VALUES (491, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 15:31:56', '2026-08-03 15:31:56');
INSERT INTO `wechat_message` VALUES (492, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 20:02:00', '2026-08-03 20:02:00');
INSERT INTO `wechat_message` VALUES (493, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 20:31:03', '2026-08-03 20:31:03');
INSERT INTO `wechat_message` VALUES (494, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 21:01:05', '2026-08-03 21:01:05');
INSERT INTO `wechat_message` VALUES (495, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 21:31:07', '2026-08-03 21:31:07');
INSERT INTO `wechat_message` VALUES (496, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 22:01:10', '2026-08-03 22:01:10');
INSERT INTO `wechat_message` VALUES (497, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-03 22:31:12', '2026-08-03 22:31:12');
INSERT INTO `wechat_message` VALUES (498, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 09:02:01', '2026-08-04 09:02:01');
INSERT INTO `wechat_message` VALUES (499, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 09:31:03', '2026-08-04 09:31:03');
INSERT INTO `wechat_message` VALUES (500, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 10:01:05', '2026-08-04 10:01:05');
INSERT INTO `wechat_message` VALUES (501, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 10:31:07', '2026-08-04 10:31:07');
INSERT INTO `wechat_message` VALUES (502, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 11:01:11', '2026-08-04 11:01:11');
INSERT INTO `wechat_message` VALUES (503, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 11:31:13', '2026-08-04 11:31:13');
INSERT INTO `wechat_message` VALUES (504, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 13:31:16', '2026-08-04 13:31:16');
INSERT INTO `wechat_message` VALUES (505, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 14:01:19', '2026-08-04 14:01:19');
INSERT INTO `wechat_message` VALUES (506, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 14:31:21', '2026-08-04 14:31:21');
INSERT INTO `wechat_message` VALUES (507, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 15:01:24', '2026-08-04 15:01:24');
INSERT INTO `wechat_message` VALUES (508, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 15:31:27', '2026-08-04 15:31:27');
INSERT INTO `wechat_message` VALUES (509, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 20:01:31', '2026-08-04 20:01:31');
INSERT INTO `wechat_message` VALUES (510, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 20:31:33', '2026-08-04 20:31:33');
INSERT INTO `wechat_message` VALUES (511, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 21:01:35', '2026-08-04 21:01:35');
INSERT INTO `wechat_message` VALUES (512, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 21:31:38', '2026-08-04 21:31:38');
INSERT INTO `wechat_message` VALUES (513, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 22:01:41', '2026-08-04 22:01:41');
INSERT INTO `wechat_message` VALUES (514, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-04 22:31:43', '2026-08-04 22:31:43');
INSERT INTO `wechat_message` VALUES (515, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 09:01:53', '2026-08-05 09:01:53');
INSERT INTO `wechat_message` VALUES (516, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 09:31:55', '2026-08-05 09:31:55');
INSERT INTO `wechat_message` VALUES (517, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 10:01:57', '2026-08-05 10:01:57');
INSERT INTO `wechat_message` VALUES (518, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 10:32:00', '2026-08-05 10:32:00');
INSERT INTO `wechat_message` VALUES (519, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 11:01:03', '2026-08-05 11:01:03');
INSERT INTO `wechat_message` VALUES (520, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 11:31:06', '2026-08-05 11:31:06');
INSERT INTO `wechat_message` VALUES (521, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 13:31:09', '2026-08-05 13:31:09');
INSERT INTO `wechat_message` VALUES (522, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 14:01:12', '2026-08-05 14:01:12');
INSERT INTO `wechat_message` VALUES (523, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 14:31:14', '2026-08-05 14:31:14');
INSERT INTO `wechat_message` VALUES (524, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 15:01:17', '2026-08-05 15:01:17');
INSERT INTO `wechat_message` VALUES (525, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 15:31:20', '2026-08-05 15:31:20');
INSERT INTO `wechat_message` VALUES (526, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 20:00:24', '2026-08-05 20:00:24');
INSERT INTO `wechat_message` VALUES (527, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 20:01:27', '2026-08-05 20:01:27');
INSERT INTO `wechat_message` VALUES (528, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 20:31:29', '2026-08-05 20:31:29');
INSERT INTO `wechat_message` VALUES (529, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 21:01:31', '2026-08-05 21:01:31');
INSERT INTO `wechat_message` VALUES (530, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 21:31:33', '2026-08-05 21:31:33');
INSERT INTO `wechat_message` VALUES (531, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 22:01:36', '2026-08-05 22:01:36');
INSERT INTO `wechat_message` VALUES (532, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 22:31:39', '2026-08-05 22:31:39');
INSERT INTO `wechat_message` VALUES (533, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-05 23:10:42', '2026-08-05 23:10:42');
INSERT INTO `wechat_message` VALUES (534, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 09:01:51', '2026-08-06 09:01:51');
INSERT INTO `wechat_message` VALUES (535, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 09:31:54', '2026-08-06 09:31:54');
INSERT INTO `wechat_message` VALUES (536, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 10:01:56', '2026-08-06 10:01:56');
INSERT INTO `wechat_message` VALUES (537, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 10:31:37', '2026-08-06 10:31:37');
INSERT INTO `wechat_message` VALUES (538, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 11:01:40', '2026-08-06 11:01:40');
INSERT INTO `wechat_message` VALUES (539, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 11:31:42', '2026-08-06 11:31:42');
INSERT INTO `wechat_message` VALUES (540, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 13:31:46', '2026-08-06 13:31:46');
INSERT INTO `wechat_message` VALUES (541, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 14:01:53', '2026-08-06 14:01:53');
INSERT INTO `wechat_message` VALUES (542, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 14:31:16', '2026-08-06 14:31:16');
INSERT INTO `wechat_message` VALUES (543, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 15:01:45', '2026-08-06 15:01:45');
INSERT INTO `wechat_message` VALUES (544, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 15:31:11', '2026-08-06 15:31:11');
INSERT INTO `wechat_message` VALUES (545, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 20:01:58', '2026-08-06 20:01:58');
INSERT INTO `wechat_message` VALUES (546, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 20:32:00', '2026-08-06 20:32:00');
INSERT INTO `wechat_message` VALUES (547, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 21:01:02', '2026-08-06 21:01:02');
INSERT INTO `wechat_message` VALUES (548, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 21:31:05', '2026-08-06 21:31:05');
INSERT INTO `wechat_message` VALUES (549, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 22:01:08', '2026-08-06 22:01:08');
INSERT INTO `wechat_message` VALUES (550, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-06 22:31:11', '2026-08-06 22:31:11');
INSERT INTO `wechat_message` VALUES (551, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 09:01:23', '2026-08-07 09:01:23');
INSERT INTO `wechat_message` VALUES (552, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 09:31:26', '2026-08-07 09:31:26');
INSERT INTO `wechat_message` VALUES (553, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 10:01:28', '2026-08-07 10:01:28');
INSERT INTO `wechat_message` VALUES (554, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 10:31:30', '2026-08-07 10:31:30');
INSERT INTO `wechat_message` VALUES (555, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 11:01:34', '2026-08-07 11:01:34');
INSERT INTO `wechat_message` VALUES (556, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 11:31:09', '2026-08-07 11:31:09');
INSERT INTO `wechat_message` VALUES (557, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 13:31:13', '2026-08-07 13:31:13');
INSERT INTO `wechat_message` VALUES (558, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 14:01:14', '2026-08-07 14:01:14');
INSERT INTO `wechat_message` VALUES (559, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 14:31:17', '2026-08-07 14:31:17');
INSERT INTO `wechat_message` VALUES (560, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 15:01:19', '2026-08-07 15:01:19');
INSERT INTO `wechat_message` VALUES (561, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 15:31:22', '2026-08-07 15:31:22');
INSERT INTO `wechat_message` VALUES (562, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 20:00:26', '2026-08-07 20:00:26');
INSERT INTO `wechat_message` VALUES (563, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 20:01:28', '2026-08-07 20:01:28');
INSERT INTO `wechat_message` VALUES (564, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 20:31:30', '2026-08-07 20:31:30');
INSERT INTO `wechat_message` VALUES (565, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 21:01:32', '2026-08-07 21:01:32');
INSERT INTO `wechat_message` VALUES (566, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 21:31:34', '2026-08-07 21:31:34');
INSERT INTO `wechat_message` VALUES (567, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 22:01:37', '2026-08-07 22:01:37');
INSERT INTO `wechat_message` VALUES (568, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-07 22:31:39', '2026-08-07 22:31:39');
INSERT INTO `wechat_message` VALUES (569, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 09:01:21', '2026-08-10 09:01:21');
INSERT INTO `wechat_message` VALUES (570, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 09:31:23', '2026-08-10 09:31:23');
INSERT INTO `wechat_message` VALUES (571, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 10:01:25', '2026-08-10 10:01:25');
INSERT INTO `wechat_message` VALUES (572, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 10:31:27', '2026-08-10 10:31:27');
INSERT INTO `wechat_message` VALUES (573, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 11:01:31', '2026-08-10 11:01:31');
INSERT INTO `wechat_message` VALUES (574, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 11:31:33', '2026-08-10 11:31:33');
INSERT INTO `wechat_message` VALUES (575, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 13:31:36', '2026-08-10 13:31:36');
INSERT INTO `wechat_message` VALUES (576, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 14:01:38', '2026-08-10 14:01:38');
INSERT INTO `wechat_message` VALUES (577, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 14:31:40', '2026-08-10 14:31:40');
INSERT INTO `wechat_message` VALUES (578, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 15:01:42', '2026-08-10 15:01:42');
INSERT INTO `wechat_message` VALUES (579, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 15:31:45', '2026-08-10 15:31:45');
INSERT INTO `wechat_message` VALUES (580, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 20:01:49', '2026-08-10 20:01:49');
INSERT INTO `wechat_message` VALUES (581, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 20:31:51', '2026-08-10 20:31:51');
INSERT INTO `wechat_message` VALUES (582, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 21:01:53', '2026-08-10 21:01:53');
INSERT INTO `wechat_message` VALUES (583, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 21:31:55', '2026-08-10 21:31:55');
INSERT INTO `wechat_message` VALUES (584, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 22:02:00', '2026-08-10 22:02:00');
INSERT INTO `wechat_message` VALUES (585, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-10 22:31:02', '2026-08-10 22:31:02');
INSERT INTO `wechat_message` VALUES (586, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 09:01:11', '2026-08-11 09:01:11');
INSERT INTO `wechat_message` VALUES (587, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 09:10:13', '2026-08-11 09:10:13');
INSERT INTO `wechat_message` VALUES (588, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 10:01:20', '2026-08-11 10:01:20');
INSERT INTO `wechat_message` VALUES (589, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 10:31:22', '2026-08-11 10:31:22');
INSERT INTO `wechat_message` VALUES (590, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 11:01:26', '2026-08-11 11:01:26');
INSERT INTO `wechat_message` VALUES (591, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 11:31:29', '2026-08-11 11:31:29');
INSERT INTO `wechat_message` VALUES (592, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 13:31:32', '2026-08-11 13:31:32');
INSERT INTO `wechat_message` VALUES (593, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 14:01:34', '2026-08-11 14:01:34');
INSERT INTO `wechat_message` VALUES (594, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 14:31:36', '2026-08-11 14:31:36');
INSERT INTO `wechat_message` VALUES (595, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 15:01:38', '2026-08-11 15:01:38');
INSERT INTO `wechat_message` VALUES (596, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 15:31:41', '2026-08-11 15:31:41');
INSERT INTO `wechat_message` VALUES (597, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 20:01:46', '2026-08-11 20:01:46');
INSERT INTO `wechat_message` VALUES (598, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 20:31:48', '2026-08-11 20:31:48');
INSERT INTO `wechat_message` VALUES (599, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 21:01:50', '2026-08-11 21:01:50');
INSERT INTO `wechat_message` VALUES (600, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 21:31:52', '2026-08-11 21:31:52');
INSERT INTO `wechat_message` VALUES (601, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 22:01:55', '2026-08-11 22:01:55');
INSERT INTO `wechat_message` VALUES (602, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-11 22:31:57', '2026-08-11 22:31:57');
INSERT INTO `wechat_message` VALUES (603, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 09:01:06', '2026-08-12 09:01:06');
INSERT INTO `wechat_message` VALUES (604, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 09:31:08', '2026-08-12 09:31:08');
INSERT INTO `wechat_message` VALUES (605, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 10:01:10', '2026-08-12 10:01:10');
INSERT INTO `wechat_message` VALUES (606, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 10:31:12', '2026-08-12 10:31:12');
INSERT INTO `wechat_message` VALUES (607, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 11:01:15', '2026-08-12 11:01:15');
INSERT INTO `wechat_message` VALUES (608, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 11:31:18', '2026-08-12 11:31:18');
INSERT INTO `wechat_message` VALUES (609, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 13:31:22', '2026-08-12 13:31:22');
INSERT INTO `wechat_message` VALUES (610, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 14:01:23', '2026-08-12 14:01:23');
INSERT INTO `wechat_message` VALUES (611, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 14:31:26', '2026-08-12 14:31:26');
INSERT INTO `wechat_message` VALUES (612, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 15:01:28', '2026-08-12 15:01:28');
INSERT INTO `wechat_message` VALUES (613, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 15:31:31', '2026-08-12 15:31:31');
INSERT INTO `wechat_message` VALUES (614, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 20:01:35', '2026-08-12 20:01:35');
INSERT INTO `wechat_message` VALUES (615, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 20:31:37', '2026-08-12 20:31:37');
INSERT INTO `wechat_message` VALUES (616, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 21:01:39', '2026-08-12 21:01:39');
INSERT INTO `wechat_message` VALUES (617, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 21:31:41', '2026-08-12 21:31:41');
INSERT INTO `wechat_message` VALUES (618, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 22:01:44', '2026-08-12 22:01:44');
INSERT INTO `wechat_message` VALUES (619, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-12 22:31:46', '2026-08-12 22:31:46');
INSERT INTO `wechat_message` VALUES (620, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 09:01:56', '2026-08-13 09:01:56');
INSERT INTO `wechat_message` VALUES (621, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 09:31:58', '2026-08-13 09:31:58');
INSERT INTO `wechat_message` VALUES (622, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 10:02:00', '2026-08-13 10:02:00');
INSERT INTO `wechat_message` VALUES (623, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 10:31:02', '2026-08-13 10:31:02');
INSERT INTO `wechat_message` VALUES (624, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 11:01:05', '2026-08-13 11:01:05');
INSERT INTO `wechat_message` VALUES (625, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 11:31:08', '2026-08-13 11:31:08');
INSERT INTO `wechat_message` VALUES (626, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 13:31:11', '2026-08-13 13:31:11');
INSERT INTO `wechat_message` VALUES (627, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 14:01:14', '2026-08-13 14:01:14');
INSERT INTO `wechat_message` VALUES (628, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 14:31:16', '2026-08-13 14:31:16');
INSERT INTO `wechat_message` VALUES (629, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 15:01:18', '2026-08-13 15:01:18');
INSERT INTO `wechat_message` VALUES (630, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 15:31:21', '2026-08-13 15:31:21');
INSERT INTO `wechat_message` VALUES (631, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 20:01:25', '2026-08-13 20:01:25');
INSERT INTO `wechat_message` VALUES (632, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 20:31:27', '2026-08-13 20:31:27');
INSERT INTO `wechat_message` VALUES (633, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 21:01:29', '2026-08-13 21:01:29');
INSERT INTO `wechat_message` VALUES (634, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 21:31:31', '2026-08-13 21:31:31');
INSERT INTO `wechat_message` VALUES (635, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 22:01:34', '2026-08-13 22:01:34');
INSERT INTO `wechat_message` VALUES (636, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-13 22:31:36', '2026-08-13 22:31:36');
INSERT INTO `wechat_message` VALUES (637, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 09:01:45', '2026-08-14 09:01:45');
INSERT INTO `wechat_message` VALUES (638, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 09:10:47', '2026-08-14 09:10:47');
INSERT INTO `wechat_message` VALUES (639, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 10:01:54', '2026-08-14 10:01:54');
INSERT INTO `wechat_message` VALUES (640, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 10:31:56', '2026-08-14 10:31:56');
INSERT INTO `wechat_message` VALUES (641, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 11:01:58', '2026-08-14 11:01:58');
INSERT INTO `wechat_message` VALUES (642, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 11:32:00', '2026-08-14 11:32:00');
INSERT INTO `wechat_message` VALUES (643, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 13:31:03', '2026-08-14 13:31:03');
INSERT INTO `wechat_message` VALUES (644, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 14:01:05', '2026-08-14 14:01:05');
INSERT INTO `wechat_message` VALUES (645, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 14:31:07', '2026-08-14 14:31:07');
INSERT INTO `wechat_message` VALUES (646, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 15:01:11', '2026-08-14 15:01:11');
INSERT INTO `wechat_message` VALUES (647, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 15:31:14', '2026-08-14 15:31:14');
INSERT INTO `wechat_message` VALUES (648, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 20:01:18', '2026-08-14 20:01:18');
INSERT INTO `wechat_message` VALUES (649, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 20:31:20', '2026-08-14 20:31:20');
INSERT INTO `wechat_message` VALUES (650, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 21:01:22', '2026-08-14 21:01:22');
INSERT INTO `wechat_message` VALUES (651, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 21:31:24', '2026-08-14 21:31:24');
INSERT INTO `wechat_message` VALUES (652, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 22:01:27', '2026-08-14 22:01:27');
INSERT INTO `wechat_message` VALUES (653, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-14 22:31:29', '2026-08-14 22:31:29');
INSERT INTO `wechat_message` VALUES (654, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 09:01:49', '2026-08-17 09:01:49');
INSERT INTO `wechat_message` VALUES (655, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 09:31:51', '2026-08-17 09:31:51');
INSERT INTO `wechat_message` VALUES (656, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 10:01:53', '2026-08-17 10:01:53');
INSERT INTO `wechat_message` VALUES (657, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 10:31:55', '2026-08-17 10:31:55');
INSERT INTO `wechat_message` VALUES (658, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 11:01:58', '2026-08-17 11:01:58');
INSERT INTO `wechat_message` VALUES (659, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 11:32:00', '2026-08-17 11:32:00');
INSERT INTO `wechat_message` VALUES (660, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 13:31:04', '2026-08-17 13:31:04');
INSERT INTO `wechat_message` VALUES (661, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 14:01:06', '2026-08-17 14:01:06');
INSERT INTO `wechat_message` VALUES (662, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 14:31:08', '2026-08-17 14:31:08');
INSERT INTO `wechat_message` VALUES (663, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 15:01:10', '2026-08-17 15:01:10');
INSERT INTO `wechat_message` VALUES (664, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 15:31:15', '2026-08-17 15:31:15');
INSERT INTO `wechat_message` VALUES (665, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 20:01:18', '2026-08-17 20:01:18');
INSERT INTO `wechat_message` VALUES (666, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 20:31:20', '2026-08-17 20:31:20');
INSERT INTO `wechat_message` VALUES (667, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 21:01:22', '2026-08-17 21:01:22');
INSERT INTO `wechat_message` VALUES (668, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 21:31:24', '2026-08-17 21:31:24');
INSERT INTO `wechat_message` VALUES (669, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 22:01:27', '2026-08-17 22:01:27');
INSERT INTO `wechat_message` VALUES (670, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-17 22:31:29', '2026-08-17 22:31:29');
INSERT INTO `wechat_message` VALUES (671, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 09:01:39', '2026-08-18 09:01:39');
INSERT INTO `wechat_message` VALUES (672, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 09:31:41', '2026-08-18 09:31:41');
INSERT INTO `wechat_message` VALUES (673, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 10:01:43', '2026-08-18 10:01:43');
INSERT INTO `wechat_message` VALUES (674, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 10:31:45', '2026-08-18 10:31:45');
INSERT INTO `wechat_message` VALUES (675, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 11:01:48', '2026-08-18 11:01:48');
INSERT INTO `wechat_message` VALUES (676, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 11:31:51', '2026-08-18 11:31:51');
INSERT INTO `wechat_message` VALUES (677, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 13:31:54', '2026-08-18 13:31:54');
INSERT INTO `wechat_message` VALUES (678, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 14:01:56', '2026-08-18 14:01:56');
INSERT INTO `wechat_message` VALUES (679, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 14:31:58', '2026-08-18 14:31:58');
INSERT INTO `wechat_message` VALUES (680, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 15:02:00', '2026-08-18 15:02:00');
INSERT INTO `wechat_message` VALUES (681, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 15:31:04', '2026-08-18 15:31:04');
INSERT INTO `wechat_message` VALUES (682, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 20:01:08', '2026-08-18 20:01:08');
INSERT INTO `wechat_message` VALUES (683, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 20:31:10', '2026-08-18 20:31:10');
INSERT INTO `wechat_message` VALUES (684, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 21:01:12', '2026-08-18 21:01:12');
INSERT INTO `wechat_message` VALUES (685, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 21:31:14', '2026-08-18 21:31:14');
INSERT INTO `wechat_message` VALUES (686, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 22:01:17', '2026-08-18 22:01:17');
INSERT INTO `wechat_message` VALUES (687, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-18 22:31:19', '2026-08-18 22:31:19');
INSERT INTO `wechat_message` VALUES (688, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 09:01:28', '2026-08-19 09:01:28');
INSERT INTO `wechat_message` VALUES (689, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 09:31:30', '2026-08-19 09:31:30');
INSERT INTO `wechat_message` VALUES (690, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 10:01:32', '2026-08-19 10:01:32');
INSERT INTO `wechat_message` VALUES (691, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 10:31:34', '2026-08-19 10:31:34');
INSERT INTO `wechat_message` VALUES (692, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 11:01:37', '2026-08-19 11:01:37');
INSERT INTO `wechat_message` VALUES (693, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 11:31:39', '2026-08-19 11:31:39');
INSERT INTO `wechat_message` VALUES (694, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 13:31:42', '2026-08-19 13:31:42');
INSERT INTO `wechat_message` VALUES (695, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 14:01:44', '2026-08-19 14:01:44');
INSERT INTO `wechat_message` VALUES (696, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 14:31:47', '2026-08-19 14:31:47');
INSERT INTO `wechat_message` VALUES (697, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 15:01:49', '2026-08-19 15:01:49');
INSERT INTO `wechat_message` VALUES (698, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 15:31:52', '2026-08-19 15:31:52');
INSERT INTO `wechat_message` VALUES (699, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 20:01:56', '2026-08-19 20:01:56');
INSERT INTO `wechat_message` VALUES (700, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 20:31:58', '2026-08-19 20:31:58');
INSERT INTO `wechat_message` VALUES (701, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 21:02:01', '2026-08-19 21:02:01');
INSERT INTO `wechat_message` VALUES (702, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 21:31:03', '2026-08-19 21:31:03');
INSERT INTO `wechat_message` VALUES (703, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 22:01:06', '2026-08-19 22:01:06');
INSERT INTO `wechat_message` VALUES (704, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 22:31:09', '2026-08-19 22:31:09');
INSERT INTO `wechat_message` VALUES (705, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-19 22:31:10', '2026-08-19 22:31:10');
INSERT INTO `wechat_message` VALUES (706, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 09:01:18', '2026-08-20 09:01:18');
INSERT INTO `wechat_message` VALUES (707, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 09:31:20', '2026-08-20 09:31:20');
INSERT INTO `wechat_message` VALUES (708, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 10:01:22', '2026-08-20 10:01:22');
INSERT INTO `wechat_message` VALUES (709, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 10:31:25', '2026-08-20 10:31:25');
INSERT INTO `wechat_message` VALUES (710, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 11:01:28', '2026-08-20 11:01:28');
INSERT INTO `wechat_message` VALUES (711, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 11:31:30', '2026-08-20 11:31:30');
INSERT INTO `wechat_message` VALUES (712, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 13:31:33', '2026-08-20 13:31:33');
INSERT INTO `wechat_message` VALUES (713, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 14:01:35', '2026-08-20 14:01:35');
INSERT INTO `wechat_message` VALUES (714, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 14:31:37', '2026-08-20 14:31:37');
INSERT INTO `wechat_message` VALUES (715, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 15:01:39', '2026-08-20 15:01:39');
INSERT INTO `wechat_message` VALUES (716, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 15:31:42', '2026-08-20 15:31:42');
INSERT INTO `wechat_message` VALUES (717, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 20:01:46', '2026-08-20 20:01:46');
INSERT INTO `wechat_message` VALUES (718, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 20:31:48', '2026-08-20 20:31:48');
INSERT INTO `wechat_message` VALUES (719, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 21:01:50', '2026-08-20 21:01:50');
INSERT INTO `wechat_message` VALUES (720, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 21:31:52', '2026-08-20 21:31:52');
INSERT INTO `wechat_message` VALUES (721, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 22:01:55', '2026-08-20 22:01:55');
INSERT INTO `wechat_message` VALUES (722, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 22:31:57', '2026-08-20 22:31:57');
INSERT INTO `wechat_message` VALUES (723, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-20 23:21:01', '2026-08-20 23:21:01');
INSERT INTO `wechat_message` VALUES (724, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 09:01:09', '2026-08-21 09:01:09');
INSERT INTO `wechat_message` VALUES (725, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 09:31:10', '2026-08-21 09:31:10');
INSERT INTO `wechat_message` VALUES (726, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 10:01:13', '2026-08-21 10:01:13');
INSERT INTO `wechat_message` VALUES (727, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 10:31:15', '2026-08-21 10:31:15');
INSERT INTO `wechat_message` VALUES (728, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 11:01:18', '2026-08-21 11:01:18');
INSERT INTO `wechat_message` VALUES (729, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 11:31:21', '2026-08-21 11:31:21');
INSERT INTO `wechat_message` VALUES (730, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 13:31:24', '2026-08-21 13:31:24');
INSERT INTO `wechat_message` VALUES (731, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 14:01:26', '2026-08-21 14:01:26');
INSERT INTO `wechat_message` VALUES (732, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 14:31:28', '2026-08-21 14:31:28');
INSERT INTO `wechat_message` VALUES (733, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 15:01:30', '2026-08-21 15:01:30');
INSERT INTO `wechat_message` VALUES (734, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 15:31:33', '2026-08-21 15:31:33');
INSERT INTO `wechat_message` VALUES (735, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 20:00:38', '2026-08-21 20:00:38');
INSERT INTO `wechat_message` VALUES (736, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 20:01:40', '2026-08-21 20:01:40');
INSERT INTO `wechat_message` VALUES (737, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 20:31:42', '2026-08-21 20:31:42');
INSERT INTO `wechat_message` VALUES (738, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 21:01:44', '2026-08-21 21:01:44');
INSERT INTO `wechat_message` VALUES (739, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 21:31:46', '2026-08-21 21:31:46');
INSERT INTO `wechat_message` VALUES (740, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 22:01:49', '2026-08-21 22:01:49');
INSERT INTO `wechat_message` VALUES (741, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-21 22:31:51', '2026-08-21 22:31:51');
INSERT INTO `wechat_message` VALUES (742, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 09:01:13', '2026-08-24 09:01:13');
INSERT INTO `wechat_message` VALUES (743, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 09:31:16', '2026-08-24 09:31:16');
INSERT INTO `wechat_message` VALUES (744, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 10:01:20', '2026-08-24 10:01:20');
INSERT INTO `wechat_message` VALUES (745, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 10:10:22', '2026-08-24 10:10:22');
INSERT INTO `wechat_message` VALUES (746, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 11:01:28', '2026-08-24 11:01:28');
INSERT INTO `wechat_message` VALUES (747, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 11:31:31', '2026-08-24 11:31:31');
INSERT INTO `wechat_message` VALUES (748, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 13:31:34', '2026-08-24 13:31:34');
INSERT INTO `wechat_message` VALUES (749, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 14:01:36', '2026-08-24 14:01:36');
INSERT INTO `wechat_message` VALUES (750, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 14:31:39', '2026-08-24 14:31:39');
INSERT INTO `wechat_message` VALUES (751, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 15:01:41', '2026-08-24 15:01:41');
INSERT INTO `wechat_message` VALUES (752, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 15:31:44', '2026-08-24 15:31:44');
INSERT INTO `wechat_message` VALUES (753, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 20:01:48', '2026-08-24 20:01:48');
INSERT INTO `wechat_message` VALUES (754, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 20:31:50', '2026-08-24 20:31:50');
INSERT INTO `wechat_message` VALUES (755, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 21:01:52', '2026-08-24 21:01:52');
INSERT INTO `wechat_message` VALUES (756, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 21:31:54', '2026-08-24 21:31:54');
INSERT INTO `wechat_message` VALUES (757, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 22:01:57', '2026-08-24 22:01:57');
INSERT INTO `wechat_message` VALUES (758, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-24 22:31:59', '2026-08-24 22:31:59');
INSERT INTO `wechat_message` VALUES (759, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 09:01:08', '2026-08-25 09:01:08');
INSERT INTO `wechat_message` VALUES (760, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 09:31:10', '2026-08-25 09:31:10');
INSERT INTO `wechat_message` VALUES (761, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 10:01:12', '2026-08-25 10:01:12');
INSERT INTO `wechat_message` VALUES (762, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 10:31:14', '2026-08-25 10:31:14');
INSERT INTO `wechat_message` VALUES (763, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 11:01:17', '2026-08-25 11:01:17');
INSERT INTO `wechat_message` VALUES (764, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 11:31:20', '2026-08-25 11:31:20');
INSERT INTO `wechat_message` VALUES (765, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 13:31:23', '2026-08-25 13:31:23');
INSERT INTO `wechat_message` VALUES (766, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 14:01:25', '2026-08-25 14:01:25');
INSERT INTO `wechat_message` VALUES (767, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 14:31:27', '2026-08-25 14:31:27');
INSERT INTO `wechat_message` VALUES (768, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 15:01:29', '2026-08-25 15:01:29');
INSERT INTO `wechat_message` VALUES (769, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 15:31:32', '2026-08-25 15:31:32');
INSERT INTO `wechat_message` VALUES (770, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 20:01:36', '2026-08-25 20:01:36');
INSERT INTO `wechat_message` VALUES (771, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 20:31:38', '2026-08-25 20:31:38');
INSERT INTO `wechat_message` VALUES (772, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 21:01:40', '2026-08-25 21:01:40');
INSERT INTO `wechat_message` VALUES (773, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 21:31:42', '2026-08-25 21:31:42');
INSERT INTO `wechat_message` VALUES (774, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 22:01:45', '2026-08-25 22:01:45');
INSERT INTO `wechat_message` VALUES (775, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-25 22:31:47', '2026-08-25 22:31:47');
INSERT INTO `wechat_message` VALUES (776, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 09:01:56', '2026-08-26 09:01:56');
INSERT INTO `wechat_message` VALUES (777, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 09:31:58', '2026-08-26 09:31:58');
INSERT INTO `wechat_message` VALUES (778, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 10:02:00', '2026-08-26 10:02:00');
INSERT INTO `wechat_message` VALUES (779, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 10:31:02', '2026-08-26 10:31:02');
INSERT INTO `wechat_message` VALUES (780, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 11:01:05', '2026-08-26 11:01:05');
INSERT INTO `wechat_message` VALUES (781, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 11:31:07', '2026-08-26 11:31:07');
INSERT INTO `wechat_message` VALUES (782, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 13:31:10', '2026-08-26 13:31:10');
INSERT INTO `wechat_message` VALUES (783, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 14:01:12', '2026-08-26 14:01:12');
INSERT INTO `wechat_message` VALUES (784, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 14:31:14', '2026-08-26 14:31:14');
INSERT INTO `wechat_message` VALUES (785, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 15:01:17', '2026-08-26 15:01:17');
INSERT INTO `wechat_message` VALUES (786, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 15:31:20', '2026-08-26 15:31:20');
INSERT INTO `wechat_message` VALUES (787, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 20:01:24', '2026-08-26 20:01:24');
INSERT INTO `wechat_message` VALUES (788, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 20:31:26', '2026-08-26 20:31:26');
INSERT INTO `wechat_message` VALUES (789, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 21:01:28', '2026-08-26 21:01:28');
INSERT INTO `wechat_message` VALUES (790, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 21:31:30', '2026-08-26 21:31:30');
INSERT INTO `wechat_message` VALUES (791, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 22:01:33', '2026-08-26 22:01:33');
INSERT INTO `wechat_message` VALUES (792, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 22:31:35', '2026-08-26 22:31:35');
INSERT INTO `wechat_message` VALUES (793, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-26 23:20:39', '2026-08-26 23:20:39');
INSERT INTO `wechat_message` VALUES (794, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 09:01:47', '2026-08-27 09:01:47');
INSERT INTO `wechat_message` VALUES (795, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 09:31:49', '2026-08-27 09:31:49');
INSERT INTO `wechat_message` VALUES (796, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 10:01:51', '2026-08-27 10:01:51');
INSERT INTO `wechat_message` VALUES (797, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 10:31:53', '2026-08-27 10:31:53');
INSERT INTO `wechat_message` VALUES (798, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 11:01:56', '2026-08-27 11:01:56');
INSERT INTO `wechat_message` VALUES (799, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 11:31:58', '2026-08-27 11:31:58');
INSERT INTO `wechat_message` VALUES (800, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 13:32:01', '2026-08-27 13:32:01');
INSERT INTO `wechat_message` VALUES (801, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 14:01:03', '2026-08-27 14:01:03');
INSERT INTO `wechat_message` VALUES (802, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 14:31:05', '2026-08-27 14:31:05');
INSERT INTO `wechat_message` VALUES (803, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 15:01:08', '2026-08-27 15:01:08');
INSERT INTO `wechat_message` VALUES (804, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 15:31:11', '2026-08-27 15:31:11');
INSERT INTO `wechat_message` VALUES (805, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 20:01:16', '2026-08-27 20:01:16');
INSERT INTO `wechat_message` VALUES (806, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 20:31:18', '2026-08-27 20:31:18');
INSERT INTO `wechat_message` VALUES (807, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 21:01:20', '2026-08-27 21:01:20');
INSERT INTO `wechat_message` VALUES (808, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 21:31:22', '2026-08-27 21:31:22');
INSERT INTO `wechat_message` VALUES (809, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 22:01:25', '2026-08-27 22:01:25');
INSERT INTO `wechat_message` VALUES (810, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-27 22:31:27', '2026-08-27 22:31:27');
INSERT INTO `wechat_message` VALUES (811, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 09:01:36', '2026-08-28 09:01:36');
INSERT INTO `wechat_message` VALUES (812, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 09:31:38', '2026-08-28 09:31:38');
INSERT INTO `wechat_message` VALUES (813, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 10:01:40', '2026-08-28 10:01:40');
INSERT INTO `wechat_message` VALUES (814, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 10:31:42', '2026-08-28 10:31:42');
INSERT INTO `wechat_message` VALUES (815, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 11:01:45', '2026-08-28 11:01:45');
INSERT INTO `wechat_message` VALUES (816, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 11:31:47', '2026-08-28 11:31:47');
INSERT INTO `wechat_message` VALUES (817, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 13:31:50', '2026-08-28 13:31:50');
INSERT INTO `wechat_message` VALUES (818, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 14:01:52', '2026-08-28 14:01:52');
INSERT INTO `wechat_message` VALUES (819, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 14:31:54', '2026-08-28 14:31:54');
INSERT INTO `wechat_message` VALUES (820, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 15:01:56', '2026-08-28 15:01:56');
INSERT INTO `wechat_message` VALUES (821, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 15:32:00', '2026-08-28 15:32:00');
INSERT INTO `wechat_message` VALUES (822, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 20:01:04', '2026-08-28 20:01:04');
INSERT INTO `wechat_message` VALUES (823, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 20:31:06', '2026-08-28 20:31:06');
INSERT INTO `wechat_message` VALUES (824, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 21:01:08', '2026-08-28 21:01:08');
INSERT INTO `wechat_message` VALUES (825, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 21:31:10', '2026-08-28 21:31:10');
INSERT INTO `wechat_message` VALUES (826, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 22:01:13', '2026-08-28 22:01:13');
INSERT INTO `wechat_message` VALUES (827, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-28 22:31:15', '2026-08-28 22:31:15');
INSERT INTO `wechat_message` VALUES (828, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 00:00:34', '2026-08-31 00:00:34');
INSERT INTO `wechat_message` VALUES (829, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 09:01:41', '2026-08-31 09:01:41');
INSERT INTO `wechat_message` VALUES (830, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 09:31:43', '2026-08-31 09:31:43');
INSERT INTO `wechat_message` VALUES (831, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 10:01:45', '2026-08-31 10:01:45');
INSERT INTO `wechat_message` VALUES (832, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 10:10:48', '2026-08-31 10:10:48');
INSERT INTO `wechat_message` VALUES (833, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 11:01:54', '2026-08-31 11:01:54');
INSERT INTO `wechat_message` VALUES (834, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 11:31:56', '2026-08-31 11:31:56');
INSERT INTO `wechat_message` VALUES (835, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 13:32:00', '2026-08-31 13:32:00');
INSERT INTO `wechat_message` VALUES (836, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 14:01:02', '2026-08-31 14:01:02');
INSERT INTO `wechat_message` VALUES (837, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 14:31:04', '2026-08-31 14:31:04');
INSERT INTO `wechat_message` VALUES (838, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 15:01:07', '2026-08-31 15:01:07');
INSERT INTO `wechat_message` VALUES (839, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 15:31:10', '2026-08-31 15:31:10');
INSERT INTO `wechat_message` VALUES (840, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 20:01:14', '2026-08-31 20:01:14');
INSERT INTO `wechat_message` VALUES (841, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 20:31:16', '2026-08-31 20:31:16');
INSERT INTO `wechat_message` VALUES (842, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 21:01:18', '2026-08-31 21:01:18');
INSERT INTO `wechat_message` VALUES (843, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 21:31:20', '2026-08-31 21:31:20');
INSERT INTO `wechat_message` VALUES (844, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 22:01:23', '2026-08-31 22:01:23');
INSERT INTO `wechat_message` VALUES (845, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-08-31 22:31:25', '2026-08-31 22:31:25');
INSERT INTO `wechat_message` VALUES (846, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 09:01:33', '2026-09-01 09:01:33');
INSERT INTO `wechat_message` VALUES (847, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 09:31:36', '2026-09-01 09:31:36');
INSERT INTO `wechat_message` VALUES (848, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 10:01:38', '2026-09-01 10:01:38');
INSERT INTO `wechat_message` VALUES (849, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 10:31:41', '2026-09-01 10:31:41');
INSERT INTO `wechat_message` VALUES (850, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 11:01:45', '2026-09-01 11:01:45');
INSERT INTO `wechat_message` VALUES (851, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 11:31:48', '2026-09-01 11:31:48');
INSERT INTO `wechat_message` VALUES (852, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 13:31:51', '2026-09-01 13:31:51');
INSERT INTO `wechat_message` VALUES (853, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 14:01:52', '2026-09-01 14:01:52');
INSERT INTO `wechat_message` VALUES (854, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 14:31:55', '2026-09-01 14:31:55');
INSERT INTO `wechat_message` VALUES (855, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 15:01:57', '2026-09-01 15:01:57');
INSERT INTO `wechat_message` VALUES (856, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 15:32:00', '2026-09-01 15:32:00');
INSERT INTO `wechat_message` VALUES (857, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 20:00:05', '2026-09-01 20:00:05');
INSERT INTO `wechat_message` VALUES (858, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 20:01:07', '2026-09-01 20:01:07');
INSERT INTO `wechat_message` VALUES (859, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 20:31:36', '2026-09-01 20:31:36');
INSERT INTO `wechat_message` VALUES (860, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 21:01:38', '2026-09-01 21:01:38');
INSERT INTO `wechat_message` VALUES (861, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 21:31:40', '2026-09-01 21:31:40');
INSERT INTO `wechat_message` VALUES (862, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 22:01:43', '2026-09-01 22:01:43');
INSERT INTO `wechat_message` VALUES (863, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-01 22:31:45', '2026-09-01 22:31:45');
INSERT INTO `wechat_message` VALUES (864, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 09:01:55', '2026-09-02 09:01:55');
INSERT INTO `wechat_message` VALUES (865, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 09:10:57', '2026-09-02 09:10:57');
INSERT INTO `wechat_message` VALUES (866, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 10:01:03', '2026-09-02 10:01:03');
INSERT INTO `wechat_message` VALUES (867, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 10:31:06', '2026-09-02 10:31:06');
INSERT INTO `wechat_message` VALUES (868, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 11:01:08', '2026-09-02 11:01:08');
INSERT INTO `wechat_message` VALUES (869, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 11:31:12', '2026-09-02 11:31:12');
INSERT INTO `wechat_message` VALUES (870, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 13:31:15', '2026-09-02 13:31:15');
INSERT INTO `wechat_message` VALUES (871, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 14:01:17', '2026-09-02 14:01:17');
INSERT INTO `wechat_message` VALUES (872, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 14:31:20', '2026-09-02 14:31:20');
INSERT INTO `wechat_message` VALUES (873, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 15:01:22', '2026-09-02 15:01:22');
INSERT INTO `wechat_message` VALUES (874, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 15:31:25', '2026-09-02 15:31:25');
INSERT INTO `wechat_message` VALUES (875, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 20:01:29', '2026-09-02 20:01:29');
INSERT INTO `wechat_message` VALUES (876, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 20:31:31', '2026-09-02 20:31:31');
INSERT INTO `wechat_message` VALUES (877, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 21:01:33', '2026-09-02 21:01:33');
INSERT INTO `wechat_message` VALUES (878, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 21:31:35', '2026-09-02 21:31:35');
INSERT INTO `wechat_message` VALUES (879, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 22:01:38', '2026-09-02 22:01:38');
INSERT INTO `wechat_message` VALUES (880, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-02 22:31:40', '2026-09-02 22:31:40');
INSERT INTO `wechat_message` VALUES (881, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 09:01:50', '2026-09-03 09:01:50');
INSERT INTO `wechat_message` VALUES (882, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 09:31:52', '2026-09-03 09:31:52');
INSERT INTO `wechat_message` VALUES (883, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 10:01:54', '2026-09-03 10:01:54');
INSERT INTO `wechat_message` VALUES (884, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 10:31:56', '2026-09-03 10:31:56');
INSERT INTO `wechat_message` VALUES (885, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 11:01:59', '2026-09-03 11:01:59');
INSERT INTO `wechat_message` VALUES (886, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 11:32:01', '2026-09-03 11:32:01');
INSERT INTO `wechat_message` VALUES (887, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 13:31:04', '2026-09-03 13:31:04');
INSERT INTO `wechat_message` VALUES (888, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 14:01:06', '2026-09-03 14:01:06');
INSERT INTO `wechat_message` VALUES (889, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 14:31:09', '2026-09-03 14:31:09');
INSERT INTO `wechat_message` VALUES (890, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 15:01:11', '2026-09-03 15:01:11');
INSERT INTO `wechat_message` VALUES (891, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 15:31:14', '2026-09-03 15:31:14');
INSERT INTO `wechat_message` VALUES (892, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 20:01:19', '2026-09-03 20:01:19');
INSERT INTO `wechat_message` VALUES (893, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 20:31:21', '2026-09-03 20:31:21');
INSERT INTO `wechat_message` VALUES (894, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 20:50:24', '2026-09-03 20:50:24');
INSERT INTO `wechat_message` VALUES (895, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 21:31:30', '2026-09-03 21:31:30');
INSERT INTO `wechat_message` VALUES (896, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 22:01:32', '2026-09-03 22:01:32');
INSERT INTO `wechat_message` VALUES (897, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-03 22:31:34', '2026-09-03 22:31:34');
INSERT INTO `wechat_message` VALUES (898, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 09:01:43', '2026-09-04 09:01:43');
INSERT INTO `wechat_message` VALUES (899, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 09:31:45', '2026-09-04 09:31:45');
INSERT INTO `wechat_message` VALUES (900, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 10:01:47', '2026-09-04 10:01:47');
INSERT INTO `wechat_message` VALUES (901, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 10:31:49', '2026-09-04 10:31:49');
INSERT INTO `wechat_message` VALUES (902, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 11:01:53', '2026-09-04 11:01:53');
INSERT INTO `wechat_message` VALUES (903, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 11:31:55', '2026-09-04 11:31:55');
INSERT INTO `wechat_message` VALUES (904, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 13:31:58', '2026-09-04 13:31:58');
INSERT INTO `wechat_message` VALUES (905, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 14:02:00', '2026-09-04 14:02:00');
INSERT INTO `wechat_message` VALUES (906, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 14:31:02', '2026-09-04 14:31:02');
INSERT INTO `wechat_message` VALUES (907, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 15:01:04', '2026-09-04 15:01:04');
INSERT INTO `wechat_message` VALUES (908, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 15:31:07', '2026-09-04 15:31:07');
INSERT INTO `wechat_message` VALUES (909, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 20:01:11', '2026-09-04 20:01:11');
INSERT INTO `wechat_message` VALUES (910, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 20:30:14', '2026-09-04 20:30:14');
INSERT INTO `wechat_message` VALUES (911, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 20:31:15', '2026-09-04 20:31:15');
INSERT INTO `wechat_message` VALUES (912, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 20:40:17', '2026-09-04 20:40:17');
INSERT INTO `wechat_message` VALUES (913, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 21:31:23', '2026-09-04 21:31:23');
INSERT INTO `wechat_message` VALUES (914, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 22:01:25', '2026-09-04 22:01:25');
INSERT INTO `wechat_message` VALUES (915, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-04 22:31:27', '2026-09-04 22:31:27');
INSERT INTO `wechat_message` VALUES (916, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 09:01:06', '2026-09-07 09:01:06');
INSERT INTO `wechat_message` VALUES (917, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 09:31:08', '2026-09-07 09:31:08');
INSERT INTO `wechat_message` VALUES (918, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 10:01:10', '2026-09-07 10:01:10');
INSERT INTO `wechat_message` VALUES (919, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 10:31:13', '2026-09-07 10:31:13');
INSERT INTO `wechat_message` VALUES (920, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 11:01:16', '2026-09-07 11:01:16');
INSERT INTO `wechat_message` VALUES (921, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 11:31:18', '2026-09-07 11:31:18');
INSERT INTO `wechat_message` VALUES (922, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 13:31:21', '2026-09-07 13:31:21');
INSERT INTO `wechat_message` VALUES (923, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 14:01:23', '2026-09-07 14:01:23');
INSERT INTO `wechat_message` VALUES (924, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 14:31:27', '2026-09-07 14:31:27');
INSERT INTO `wechat_message` VALUES (925, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 15:01:30', '2026-09-07 15:01:30');
INSERT INTO `wechat_message` VALUES (926, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 15:31:32', '2026-09-07 15:31:32');
INSERT INTO `wechat_message` VALUES (927, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 20:01:37', '2026-09-07 20:01:37');
INSERT INTO `wechat_message` VALUES (928, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 20:31:39', '2026-09-07 20:31:39');
INSERT INTO `wechat_message` VALUES (929, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 21:01:41', '2026-09-07 21:01:41');
INSERT INTO `wechat_message` VALUES (930, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 21:31:43', '2026-09-07 21:31:43');
INSERT INTO `wechat_message` VALUES (931, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 22:01:46', '2026-09-07 22:01:46');
INSERT INTO `wechat_message` VALUES (932, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-07 22:31:48', '2026-09-07 22:31:48');
INSERT INTO `wechat_message` VALUES (933, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 09:01:57', '2026-09-08 09:01:57');
INSERT INTO `wechat_message` VALUES (934, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 09:31:58', '2026-09-08 09:31:58');
INSERT INTO `wechat_message` VALUES (935, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 10:02:01', '2026-09-08 10:02:01');
INSERT INTO `wechat_message` VALUES (936, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 10:31:03', '2026-09-08 10:31:03');
INSERT INTO `wechat_message` VALUES (937, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 11:01:06', '2026-09-08 11:01:06');
INSERT INTO `wechat_message` VALUES (938, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 11:31:08', '2026-09-08 11:31:08');
INSERT INTO `wechat_message` VALUES (939, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 13:31:11', '2026-09-08 13:31:11');
INSERT INTO `wechat_message` VALUES (940, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 14:01:13', '2026-09-08 14:01:13');
INSERT INTO `wechat_message` VALUES (941, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 14:31:15', '2026-09-08 14:31:15');
INSERT INTO `wechat_message` VALUES (942, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 15:01:17', '2026-09-08 15:01:17');
INSERT INTO `wechat_message` VALUES (943, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 15:31:20', '2026-09-08 15:31:20');
INSERT INTO `wechat_message` VALUES (944, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 20:01:24', '2026-09-08 20:01:24');
INSERT INTO `wechat_message` VALUES (945, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 20:31:26', '2026-09-08 20:31:26');
INSERT INTO `wechat_message` VALUES (946, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 21:01:28', '2026-09-08 21:01:28');
INSERT INTO `wechat_message` VALUES (947, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 21:31:30', '2026-09-08 21:31:30');
INSERT INTO `wechat_message` VALUES (948, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 22:01:33', '2026-09-08 22:01:33');
INSERT INTO `wechat_message` VALUES (949, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-08 22:31:35', '2026-09-08 22:31:35');
INSERT INTO `wechat_message` VALUES (950, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 09:01:45', '2026-09-09 09:01:45');
INSERT INTO `wechat_message` VALUES (951, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 09:31:47', '2026-09-09 09:31:47');
INSERT INTO `wechat_message` VALUES (952, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 10:01:49', '2026-09-09 10:01:49');
INSERT INTO `wechat_message` VALUES (953, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 10:31:51', '2026-09-09 10:31:51');
INSERT INTO `wechat_message` VALUES (954, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 11:01:54', '2026-09-09 11:01:54');
INSERT INTO `wechat_message` VALUES (955, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 11:31:56', '2026-09-09 11:31:56');
INSERT INTO `wechat_message` VALUES (956, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 13:32:00', '2026-09-09 13:32:00');
INSERT INTO `wechat_message` VALUES (957, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 14:01:02', '2026-09-09 14:01:02');
INSERT INTO `wechat_message` VALUES (958, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 14:31:04', '2026-09-09 14:31:04');
INSERT INTO `wechat_message` VALUES (959, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 15:01:06', '2026-09-09 15:01:06');
INSERT INTO `wechat_message` VALUES (960, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 15:31:09', '2026-09-09 15:31:09');
INSERT INTO `wechat_message` VALUES (961, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 20:01:13', '2026-09-09 20:01:13');
INSERT INTO `wechat_message` VALUES (962, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 20:31:15', '2026-09-09 20:31:15');
INSERT INTO `wechat_message` VALUES (963, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 21:01:18', '2026-09-09 21:01:18');
INSERT INTO `wechat_message` VALUES (964, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 21:31:20', '2026-09-09 21:31:20');
INSERT INTO `wechat_message` VALUES (965, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 22:01:23', '2026-09-09 22:01:23');
INSERT INTO `wechat_message` VALUES (966, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-09 22:31:26', '2026-09-09 22:31:26');
INSERT INTO `wechat_message` VALUES (967, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 09:01:36', '2026-09-10 09:01:36');
INSERT INTO `wechat_message` VALUES (968, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 09:31:38', '2026-09-10 09:31:38');
INSERT INTO `wechat_message` VALUES (969, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 10:01:40', '2026-09-10 10:01:40');
INSERT INTO `wechat_message` VALUES (970, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 10:31:42', '2026-09-10 10:31:42');
INSERT INTO `wechat_message` VALUES (971, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 11:01:45', '2026-09-10 11:01:45');
INSERT INTO `wechat_message` VALUES (972, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 11:31:48', '2026-09-10 11:31:48');
INSERT INTO `wechat_message` VALUES (973, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 13:31:51', '2026-09-10 13:31:51');
INSERT INTO `wechat_message` VALUES (974, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 14:01:53', '2026-09-10 14:01:53');
INSERT INTO `wechat_message` VALUES (975, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 14:31:55', '2026-09-10 14:31:55');
INSERT INTO `wechat_message` VALUES (976, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 15:01:57', '2026-09-10 15:01:57');
INSERT INTO `wechat_message` VALUES (977, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 15:32:00', '2026-09-10 15:32:00');
INSERT INTO `wechat_message` VALUES (978, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 20:01:05', '2026-09-10 20:01:05');
INSERT INTO `wechat_message` VALUES (979, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 20:31:07', '2026-09-10 20:31:07');
INSERT INTO `wechat_message` VALUES (980, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 21:01:09', '2026-09-10 21:01:09');
INSERT INTO `wechat_message` VALUES (981, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 21:31:11', '2026-09-10 21:31:11');
INSERT INTO `wechat_message` VALUES (982, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 22:01:14', '2026-09-10 22:01:14');
INSERT INTO `wechat_message` VALUES (983, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-10 22:31:16', '2026-09-10 22:31:16');
INSERT INTO `wechat_message` VALUES (984, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 09:01:25', '2026-09-11 09:01:25');
INSERT INTO `wechat_message` VALUES (985, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 09:30:28', '2026-09-11 09:30:28');
INSERT INTO `wechat_message` VALUES (986, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 09:31:30', '2026-09-11 09:31:30');
INSERT INTO `wechat_message` VALUES (987, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 10:31:36', '2026-09-11 10:31:36');
INSERT INTO `wechat_message` VALUES (988, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 11:01:40', '2026-09-11 11:01:40');
INSERT INTO `wechat_message` VALUES (989, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 11:31:42', '2026-09-11 11:31:42');
INSERT INTO `wechat_message` VALUES (990, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 13:31:45', '2026-09-11 13:31:45');
INSERT INTO `wechat_message` VALUES (991, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 14:01:47', '2026-09-11 14:01:47');
INSERT INTO `wechat_message` VALUES (992, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 14:31:49', '2026-09-11 14:31:49');
INSERT INTO `wechat_message` VALUES (993, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 15:01:52', '2026-09-11 15:01:52');
INSERT INTO `wechat_message` VALUES (994, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 15:31:55', '2026-09-11 15:31:55');
INSERT INTO `wechat_message` VALUES (995, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 20:01:59', '2026-09-11 20:01:59');
INSERT INTO `wechat_message` VALUES (996, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 20:32:01', '2026-09-11 20:32:01');
INSERT INTO `wechat_message` VALUES (997, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 21:01:03', '2026-09-11 21:01:03');
INSERT INTO `wechat_message` VALUES (998, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 21:31:05', '2026-09-11 21:31:05');
INSERT INTO `wechat_message` VALUES (999, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 22:01:08', '2026-09-11 22:01:08');
INSERT INTO `wechat_message` VALUES (1000, 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'oOd-q2EwyzPvVod7Pzcem4nPy340', 'gh_ed477385fda2', 'event', '事件: TEMPLATESENDJOBFINISH', '', '', 1, '2026-09-11 22:31:10', '2026-09-11 22:31:10');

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
