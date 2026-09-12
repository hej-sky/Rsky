-- -------------------------------------------------
-- 迁移脚本：governance_defects（缺陷清单表）
-- 创建时间：2026-09-12
-- 用途：存储缺陷记录，支持状态流转、修复验证
-- -------------------------------------------------

CREATE TABLE `governance_defects` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL COMMENT '缺陷编号（如：DEF-001）',
  `title` varchar(200) NOT NULL COMMENT '缺陷标题',
  `location` varchar(500) NOT NULL COMMENT '代码位置（文件路径:行号）',
  `phenomenon` text NOT NULL COMMENT '现象描述',
  `impact` text COMMENT '影响范围',
  `suggestion` text COMMENT '修复建议',
  `module` varchar(100) NOT NULL COMMENT '所属模块',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态:0待确认,1已确认,2修复中,3待验证,4已修复,5已回退,6关闭',
  `severity` tinyint(1) NOT NULL DEFAULT 2 COMMENT '严重程度:0低,1中,2高,3紧急',
  `creator_id` int(10) UNSIGNED NOT NULL COMMENT '创建人',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `confirm_time` datetime DEFAULT NULL COMMENT '确认时间',
  `fix_time` datetime DEFAULT NULL COMMENT '修复时间',
  `verify_time` datetime DEFAULT NULL COMMENT '验证时间',
  `close_time` datetime DEFAULT NULL COMMENT '关闭时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`),
  KEY `idx_status` (`status`),
  KEY `idx_severity` (`severity`),
  KEY `idx_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='缺陷清单表';