-- 微信管理模块卸载 SQL
DROP TABLE IF EXISTS `wechat_group`;
DROP TABLE IF EXISTS `wechat_menu`;
DROP TABLE IF EXISTS `wechat_message`;
DROP TABLE IF EXISTS `wechat_scene`;
DROP TABLE IF EXISTS `wechat_material`;
DROP TABLE IF EXISTS `wechat_user`;
DROP TABLE IF EXISTS `wechat_mass_send`;
DROP TABLE IF EXISTS `wechat_auto_reply`;

-- 清理微信配置数据
DELETE FROM `config` WHERE `group` = 'wechat';
