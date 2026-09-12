-- -------------------------------------------------
-- 迁移脚本：governance_secret_detections（敏感信息检测表）
-- 创建时间：2026-09-12
-- 用途：存储敏感信息检测结果，支持密钥/密码/AppSecret检测
-- -------------------------------------------------

CREATE TABLE `governance_secret_detections` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_path` varchar(500) NOT NULL COMMENT '文件路径',
  `secret_type` varchar(50) NOT NULL COMMENT '敏感信息类型：secret_key/password/app_secret',
  `line_number` int(10) UNSIGNED NOT NULL COMMENT '行号',
  `matched_content` text COMMENT '匹配内容',
  `suggestion` text COMMENT '处理建议',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态：0待处理,1已移除,2误报',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_secret_type` (`secret_type`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='敏感信息检测表';