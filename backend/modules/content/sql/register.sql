-- 插入 content 模块记录
INSERT INTO `module` (`code`, `name`, `description`, `version`, `author`, `icon`, `is_system`, `sort`, `is_installed`, `status`, `create_time`, `update_time`)
VALUES ('content', '内容管理', '内容管理模块，用于管理文章、新闻等内容发布', '1.0.0', 'RskyCMS', 'Document', 1, 11, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP())
ON DUPLICATE KEY UPDATE 
  `name` = VALUES(`name`),
  `description` = VALUES(`description`),
  `version` = VALUES(`version`),
  `is_installed` = 1,
  `status` = 1;

-- 插入 page 模块记录
INSERT INTO `module` (`code`, `name`, `description`, `version`, `author`, `icon`, `is_system`, `sort`, `is_installed`, `status`, `create_time`, `update_time`)
VALUES ('page', '单页管理', '单页管理模块，用于管理网站的单页面内容', '1.0.0', 'RskyCMS', 'File', 1, 10, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP())
ON DUPLICATE KEY UPDATE 
  `name` = VALUES(`name`),
  `description` = VALUES(`description`),
  `version` = VALUES(`version`),
  `is_installed` = 1,
  `status` = 1;
