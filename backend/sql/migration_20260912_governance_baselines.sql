-- -------------------------------------------------
-- 迁移脚本：governance_baselines（质量基线表）
-- 创建时间：2026-09-12
-- 用途：存储质量基线数据，支持趋势分析
-- -------------------------------------------------

CREATE TABLE `governance_baselines` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` int(10) UNSIGNED NOT NULL COMMENT '报告ID',
  `metrics` text COMMENT '质量指标（JSON格式）',
  `trend` text COMMENT '趋势数据（JSON格式）',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_id` (`report_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='质量基线表';