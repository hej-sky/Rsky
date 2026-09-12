-- -------------------------------------------------
-- 迁移脚本：governance_defect_verify_records（缺陷验证记录表）
-- 创建时间：2026-09-12
-- 用途：存储修复验证记录，记录修复前后的对照结果
-- -------------------------------------------------

CREATE TABLE `governance_defect_verify_records` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `defect_id` int(10) UNSIGNED NOT NULL COMMENT '缺陷ID',
  `before_result` text COMMENT '修复前结果',
  `after_result` text COMMENT '修复后结果',
  `verify_steps` text COMMENT '验证步骤',
  `verifier` int(10) UNSIGNED NOT NULL COMMENT '验证人',
  `verify_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_defect_id` (`defect_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='缺陷验证记录表';