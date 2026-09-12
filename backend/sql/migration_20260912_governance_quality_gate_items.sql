-- -------------------------------------------------
-- 迁移脚本：governance_quality_gate_items（质量门禁检查项表）
-- 创建时间：2026-09-12
-- 用途：存储门禁检查项结果，记录逐项检查结果
-- -------------------------------------------------

CREATE TABLE `governance_quality_gate_items` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` int(10) UNSIGNED NOT NULL COMMENT '报告ID',
  `item_name` varchar(200) NOT NULL COMMENT '检查项名称',
  `item_code` varchar(50) NOT NULL COMMENT '检查项编码',
  `result` tinyint(1) NOT NULL DEFAULT 0 COMMENT '检查结果：0通过,1不通过',
  `evidence` text COMMENT '证据',
  `fix_suggestion` text COMMENT '整改建议',
  `check_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_id` (`report_id`),
  KEY `idx_result` (`result`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='质量门禁检查项表';