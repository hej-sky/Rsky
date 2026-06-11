-- 内容管理模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
-- 修复 P2-7: 同时清理 content_access_control 中 content_type=content/page 的记录
DROP TABLE IF EXISTS `content`;
DROP TABLE IF EXISTS `category`;
DROP TABLE IF EXISTS `api_output_rules`;
-- 关联数据清理：访问控制表中 content/page 类型记录
DELETE FROM `content_access_control` WHERE `content_type` IN ('content', 'page');
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'content';
DELETE FROM `menu` WHERE `path` LIKE '/module/content/%' OR `path` = '/module/content';
DELETE FROM `config` WHERE `group` = 'content' OR `key` LIKE 'content_%';
