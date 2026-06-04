-- 标签管理模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `tag`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'tag';
DELETE FROM `menu` WHERE `path` LIKE '/module/tag/%' OR `path` = '/module/tag';
DELETE FROM `config` WHERE `group` = 'tag' OR `key` LIKE 'tag_%';
