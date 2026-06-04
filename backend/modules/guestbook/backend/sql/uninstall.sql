-- 留言管理模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `guestbook`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'guestbook';
DELETE FROM `menu` WHERE `path` LIKE '/module/guestbook/%' OR `path` = '/module/guestbook';
DELETE FROM `config` WHERE `group` = 'guestbook' OR `key` LIKE 'guestbook_%';
