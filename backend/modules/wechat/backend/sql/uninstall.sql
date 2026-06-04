-- 微信管理模块卸载 SQL v2.0.0
-- 基础表
DROP TABLE IF EXISTS `wechat_group`;
DROP TABLE IF EXISTS `wechat_menu`;
DROP TABLE IF EXISTS `wechat_message`;
DROP TABLE IF EXISTS `wechat_scene`;
DROP TABLE IF EXISTS `wechat_material`;
DROP TABLE IF EXISTS `wechat_user`;
DROP TABLE IF EXISTS `wechat_auto_reply`;
DROP TABLE IF EXISTS `wechat_mass_send`;
-- v2.0.0 新增表
DROP TABLE IF EXISTS `wechat_tag`;
DROP TABLE IF EXISTS `wechat_template`;
DROP TABLE IF EXISTS `wechat_template_log`;
DROP TABLE IF EXISTS `wechat_draft`;
DROP TABLE IF EXISTS `wechat_publish`;

-- 清理微信配置数据
DELETE FROM `config` WHERE `group` = 'wechat';
