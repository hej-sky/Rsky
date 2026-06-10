-- 广告管理模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据，避免重装时出现状态不一致
-- 表结构清理
DROP TABLE IF EXISTS `advert`;
DROP TABLE IF EXISTS `advert_position`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'advert';
DELETE FROM `menu` WHERE `path` LIKE '/module/advert/%' OR `path` = '/module/advert';
DELETE FROM `config` WHERE `group` = 'advert' OR `key` LIKE 'advert_%';
