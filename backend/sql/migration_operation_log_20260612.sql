-- ============================================================
-- RskyCMS 操作日志数据库迁移脚本
-- 执行时间：2026-06-12
-- 说明：创建后台操作日志表，记录所有后台人员的操作记录
-- ============================================================

SET NAMES utf8mb4;

-- ============================================================
-- 1. 创建操作日志表
-- ============================================================

CREATE TABLE IF NOT EXISTS `admin_operation_log` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '日志ID',
  `admin_id` int(11) NOT NULL COMMENT '操作人ID',
  `admin_name` varchar(50) NOT NULL COMMENT '操作人姓名',
  `operation_type` varchar(20) NOT NULL COMMENT '操作类型：login/logout/add/edit/delete/config/other',
  `module` varchar(50) NOT NULL COMMENT '操作模块',
  `action` varchar(50) NOT NULL COMMENT '操作动作',
  `request_url` varchar(255) NOT NULL COMMENT '请求URL',
  `request_method` varchar(10) NOT NULL COMMENT '请求方法',
  `request_data` text DEFAULT NULL COMMENT '请求数据（JSON）',
  `ip` varchar(50) NOT NULL COMMENT 'IP地址',
  `user_agent` varchar(255) DEFAULT '' COMMENT '用户代理',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '操作结果 1成功 0失败',
  `error_message` varchar(255) DEFAULT NULL COMMENT '错误信息',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '操作时间',
  PRIMARY KEY (`id`),
  INDEX `idx_admin_id` (`admin_id`),
  INDEX `idx_operation_type` (`operation_type`),
  INDEX `idx_module` (`module`),
  INDEX `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='后台操作日志表';

-- ============================================================
-- 2. 插入示例数据（可选）
-- ============================================================

-- 可以插入一些示例数据用于测试
-- INSERT INTO `admin_operation_log` (`admin_id`, `admin_name`, `operation_type`, `module`, `action`, `request_url`, `request_method`, `request_data`, `ip`, `user_agent`, `status`, `error_message`, `create_time`) VALUES
-- (1, 'admin', 'login', 'auth', 'login', '/admin/auth/login', 'POST', '{"username":"admin"}', '127.0.0.1', 'Mozilla/5.0', 1, NULL, NOW());
