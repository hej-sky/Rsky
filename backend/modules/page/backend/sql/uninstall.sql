-- 单页面管理模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `page`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'page';
DELETE FROM `menu` WHERE `path` LIKE '/module/page/%' OR `path` = '/module/page';
DELETE FROM `config` WHERE `group` = 'page' OR `key` LIKE 'page_%';
