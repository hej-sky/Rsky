-- content 模块 - module 表注册脚本
-- 修复 P1-40: 历史上此文件同时注册了 content + page 两个模块，但 page 是独立模块。
-- 修复后：本文件只注册 content 模块，page 的注册由 page 模块自己的 register.sql 负责。
-- 修复 P1-40: ON DUPLICATE KEY UPDATE 增加 status/update_time 字段，避免与 module.json 状态不一致
INSERT INTO `module` (`code`, `name`, `description`, `version`, `author`, `icon`, `is_system`, `sort`, `is_installed`, `status`, `create_time`, `update_time`)
VALUES ('content', '内容管理', '内容管理模块，用于管理文章、新闻等内容发布', '1.0.0', 'RskyCMS', 'Document', 1, 11, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP())
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `description` = VALUES(`description`),
  `version` = VALUES(`version`),
  `is_system` = VALUES(`is_system`),
  `sort` = VALUES(`sort`),
  `is_installed` = 1,
  `status` = 1,
  `update_time` = UNIX_TIMESTAMP();
