-- -------------------------------------------------
-- 迁移脚本：governance_standard_gaps（规范分析差距表）
-- 创建时间：2026-09-12
-- 用途：存储规范分析的差距清单
-- -------------------------------------------------

CREATE TABLE `governance_standard_gaps` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `analysis_id` int(10) UNSIGNED NOT NULL COMMENT '分析批次ID',
  `type` tinyint(1) NOT NULL COMMENT '类型：0现有惯例,1现有成文,2缺失项,3冲突项',
  `description` text NOT NULL COMMENT '差距描述',
  `location` varchar(500) NOT NULL COMMENT '代码位置（文件路径:行号）',
  `evidence` text COMMENT '证据（代码片段）',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_analysis_id` (`analysis_id`),
  KEY `idx_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='规范分析差距表';