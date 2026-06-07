-- ============================================
-- 微信公众号模块 v2.0.0 数据库升级脚本
-- 执行日期: 2026-06-04
-- 说明: 包含标签管理、模板消息、草稿箱、发布记录等功能
-- ============================================

-- 1. 在 wechat_message 表添加 openid 字段
ALTER TABLE `wechat_message` ADD COLUMN `openid` varchar(100) NOT NULL DEFAULT '' COMMENT '发送者openid' AFTER `from_username`;
ALTER TABLE `wechat_message` ADD INDEX `idx_openid` (`openid`);

-- 2. 创建 wechat_tag 表（用户标签）
CREATE TABLE IF NOT EXISTS `wechat_tag` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `tag_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '微信标签ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '标签名称',
  `count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '粉丝数量',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `tag_id`(`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信用户标签表';

-- 3. 创建 wechat_template 表（模板消息）
CREATE TABLE IF NOT EXISTS `wechat_template` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `template_id` varchar(100) NOT NULL DEFAULT '' COMMENT '模板ID',
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '模板标题',
  `content` text NOT NULL COMMENT '模板内容',
  `example` text NOT NULL COMMENT '使用示例',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `template_id`(`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信模板消息表';

-- 4. 创建 wechat_template_log 表（模板发送记录）
CREATE TABLE IF NOT EXISTS `wechat_template_log` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `openid` varchar(100) NOT NULL DEFAULT '' COMMENT '接收者openid',
  `template_id` varchar(100) NOT NULL DEFAULT '' COMMENT '模板ID',
  `data` text NOT NULL COMMENT '模板数据',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `msgid` varchar(50) NOT NULL DEFAULT '' COMMENT '消息ID',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '状态 0待发送 1成功 2失败',
  `error` varchar(255) NOT NULL DEFAULT '' COMMENT '错误信息',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `openid`(`openid`),
  INDEX `template_id`(`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信模板发送记录表';

-- 5. 创建 wechat_draft 表（草稿箱）
CREATE TABLE IF NOT EXISTS `wechat_draft` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '标题',
  `author` varchar(50) NOT NULL DEFAULT '' COMMENT '作者',
  `content` longtext NOT NULL COMMENT '正文内容',
  `thumb_media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '封面素材ID',
  `digest` varchar(500) NOT NULL DEFAULT '' COMMENT '摘要',
  `show_cover` tinyint NOT NULL DEFAULT 1 COMMENT '是否显示封面 0否 1是',
  `content_source_url` varchar(500) NOT NULL DEFAULT '' COMMENT '原文链接',
  `need_open_comment` tinyint NOT NULL DEFAULT 0 COMMENT '是否打开评论 0否 1是',
  `only_fans_can_comment` tinyint NOT NULL DEFAULT 0 COMMENT '是否粉丝可评论 0否 1是',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信草稿media_id',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信草稿表';

-- 6. 创建 wechat_publish 表（发布记录）
CREATE TABLE IF NOT EXISTS `wechat_publish` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `draft_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '草稿ID',
  `article_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信文章ID',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '素材media_id',
  `title` varchar(200) NOT NULL DEFAULT '' COMMENT '标题',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '状态 0待发布 1已发布 2发布失败',
  `publish_time` datetime DEFAULT NULL COMMENT '发布时间',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `draft_id`(`draft_id`),
  INDEX `article_id`(`article_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信发布记录表';

-- 7. 在 wechat_mass_send 表添加字段
ALTER TABLE `wechat_mass_send` ADD COLUMN `tag_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '按标签群发' AFTER `status`;
ALTER TABLE `wechat_mass_send` ADD COLUMN `openids` text COMMENT '按openid列表' AFTER `tag_id`;
ALTER TABLE `wechat_mass_send` ADD COLUMN `msg_data_id` varchar(100) NOT NULL DEFAULT '' COMMENT '消息数据ID' AFTER `openids`;
ALTER TABLE `wechat_mass_send` ADD COLUMN `msg_index` int NOT NULL DEFAULT 0 COMMENT '文章在图文中的位置' AFTER `msg_data_id`;
ALTER TABLE `wechat_mass_send` ADD COLUMN `preview_openid` varchar(100) NOT NULL DEFAULT '' COMMENT '预览openid' AFTER `msg_index`;
ALTER TABLE `wechat_mass_send` ADD COLUMN `is_to_all` tinyint NOT NULL DEFAULT 1 COMMENT '是否群发给所有人 0否 1是' AFTER `preview_openid`;

-- 8. 在 wechat_user 表添加字段
ALTER TABLE `wechat_user` ADD COLUMN `subscribe_scene` varchar(50) NOT NULL DEFAULT '' COMMENT '关注场景' AFTER `status`;
ALTER TABLE `wechat_user` ADD COLUMN `qr_scene` varchar(100) NOT NULL DEFAULT '' COMMENT '扫码场景值' AFTER `subscribe_scene`;
ALTER TABLE `wechat_user` ADD COLUMN `qr_scene_str` varchar(100) NOT NULL DEFAULT '' COMMENT '扫码场景值字符串' AFTER `qr_scene`;

-- 9. 在 wechat_scene 表添加字段
ALTER TABLE `wechat_scene` ADD COLUMN `is_permanent` tinyint NOT NULL DEFAULT 0 COMMENT '是否永久二维码 0临时 1永久' AFTER `status`;
ALTER TABLE `wechat_scene` ADD COLUMN `scene_str` varchar(100) NOT NULL DEFAULT '' COMMENT '场景字符串' AFTER `scene_id`;

-- 10. 在 wechat_menu 表添加字段（支持 view_limited/miniprogram 类型）
ALTER TABLE `wechat_menu` ADD COLUMN `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '素材media_id（view_limited类型）' AFTER `url`;
ALTER TABLE `wechat_menu` ADD COLUMN `appid` varchar(100) NOT NULL DEFAULT '' COMMENT '小程序appid（miniprogram类型）' AFTER `media_id`;
ALTER TABLE `wechat_menu` ADD COLUMN `pagepath` varchar(200) NOT NULL DEFAULT '' COMMENT '小程序页面路径（miniprogram类型）' AFTER `appid`;
