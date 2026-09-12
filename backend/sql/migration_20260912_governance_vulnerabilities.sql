-- -------------------------------------------------
-- 迁移脚本：governance_vulnerabilities（漏洞清单表）
-- 创建时间：2026-09-12
-- 用途：存储漏洞记录，支持风险分级、状态管理
-- -------------------------------------------------

CREATE TABLE `governance_vulnerabilities` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL COMMENT '漏洞编号（如：VUL-001）',
  `title` varchar(200) NOT NULL COMMENT '漏洞标题',
  `category` varchar(50) NOT NULL COMMENT '漏洞类别：sql_injection/xss/csrf/auth_bypass/upload/sensitive_info/deserialization/weak_password',
  `risk_level` tinyint(1) NOT NULL DEFAULT 1 COMMENT '风险等级：0低,1中,2高',
  `location` varchar(500) NOT NULL COMMENT '代码位置（文件路径:行号）',
  `description` text NOT NULL COMMENT '漏洞描述',
  `impact` text COMMENT '影响范围',
  `suggestion` text COMMENT '修复建议',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态：0待修复,1已修复,2误报,3暂缓',
  `reason` text COMMENT '误报/暂缓原因',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fix_time` datetime DEFAULT NULL COMMENT '修复时间',
  `verify_time` datetime DEFAULT NULL COMMENT '验证时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`),
  KEY `idx_risk_level` (`risk_level`),
  KEY `idx_status` (`status`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='漏洞清单表';