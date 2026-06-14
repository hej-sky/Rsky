-- 订单系统模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `order_item`;
DROP TABLE IF EXISTS `order_payment`;
DROP TABLE IF EXISTS `order_info`;
DROP TABLE IF EXISTS `order_product`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'order';
DELETE FROM `menu` WHERE `path` LIKE '/module/order/%' OR `path` = '/module/order';
DELETE FROM `config` WHERE `group` = 'order' OR `key` LIKE 'order_%';
