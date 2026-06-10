-- 友情链接模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `friendlink`;
DROP TABLE IF EXISTS `friendlink_category`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'friendlink';
DELETE FROM `menu` WHERE `path` LIKE '/module/friendlink/%' OR `path` = '/module/friendlink';
DELETE FROM `config` WHERE `group` = 'friendlink' OR `key` LIKE 'friendlink_%';
