-- -------------------------------------------------
-- 迁移脚本：governance_reports（交付检查报告表）
-- 创建时间：2026-09-12
-- 用途：存储交付检查报告，记录检查时间、范围、结论
-- -------------------------------------------------

CREATE TABLE `governance_reports` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL COMMENT '报告编号（如：RPT-001）',
  `scope` varchar(100) NOT NULL DEFAULT 'all' COMMENT '检查范围',
  `check_time` datetime NOT NULL COMMENT '检查时间',
  `overall_result` tinyint(1) NOT NULL DEFAULT 0 COMMENT '总体结论：0通过,1有条件通过,2失败',
  `summary` text COMMENT '检查摘要',
  `check_details` text COMMENT '检查详情（JSON格式）',
  `baseline_data` text COMMENT '基线数据（JSON格式）',
  `creator_id` int(10) UNSIGNED NOT NULL COMMENT '创建人',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`),
  KEY `idx_overall_result` (`overall_result`),
  KEY `idx_check_time` (`check_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='交付检查报告表';