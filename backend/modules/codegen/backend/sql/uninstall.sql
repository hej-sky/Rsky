-- 代码生成模块卸载 SQL
-- 修复 P0-16: 卸载时清理 module/config/menu 表中的本模块数据
DROP TABLE IF EXISTS `code_generator_injection`;
DROP TABLE IF EXISTS `code_generator_field`;
DROP TABLE IF EXISTS `code_generator`;
-- 元数据清理
DELETE FROM `module` WHERE `code` = 'codegen';
DELETE FROM `menu` WHERE `path` LIKE '/module/codegen/%' OR `path` = '/module/codegen';
DELETE FROM `config` WHERE `group` = 'codegen' OR `key` LIKE 'codegen_%';
