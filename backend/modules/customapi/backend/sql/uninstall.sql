-- 万能 API 接口模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `api_custom_rules`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'customapi';
DELETE FROM `menu` WHERE `path` LIKE '/module/customapi/%' OR `path` = '/module/customapi';
DELETE FROM `config` WHERE `group` = 'customapi' OR `key` LIKE 'customapi_%';
