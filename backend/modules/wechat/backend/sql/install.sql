-- 微信管理模块安装 SQL

-- 微信粉丝分组表
CREATE TABLE IF NOT EXISTS `wechat_group` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '分组名称',
  `count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '粉丝数量',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信粉丝分组表';

-- 微信菜单表
CREATE TABLE IF NOT EXISTS `wechat_menu` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '上级菜单ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '菜单名称',
  `type` varchar(20) NOT NULL DEFAULT 'click' COMMENT '菜单类型',
  `key` varchar(100) NOT NULL DEFAULT '' COMMENT '菜单KEY',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '跳转链接',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '素材media_id（view_limited类型）',
  `appid` varchar(100) NOT NULL DEFAULT '' COMMENT '小程序appid（miniprogram类型）',
  `pagepath` varchar(200) NOT NULL DEFAULT '' COMMENT '小程序页面路径（miniprogram类型）',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信菜单表';

-- 微信消息表（v2.0.0）
CREATE TABLE IF NOT EXISTS `wechat_message` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `from_username` varchar(100) NOT NULL DEFAULT '' COMMENT '发送者用户名',
  `openid` varchar(100) NOT NULL DEFAULT '' COMMENT '发送者openid',
  `to_username` varchar(100) NOT NULL DEFAULT '' COMMENT '接收者用户名',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '媒体ID',
  `msg_id` varchar(50) NOT NULL DEFAULT '' COMMENT '消息ID',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1已读 0未读',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `from_username`(`from_username`),
  INDEX `msg_type`(`msg_type`),
  INDEX `idx_openid`(`openid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信消息表';

-- 微信场景表（v2.0.0）
CREATE TABLE IF NOT EXISTS `wechat_scene` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '场景值',
  `scene_str` varchar(100) NOT NULL DEFAULT '' COMMENT '场景字符串',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '场景描述',
  `qr_code` varchar(255) NOT NULL DEFAULT '' COMMENT '二维码链接',
  `scan_count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '扫码次数',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `is_permanent` tinyint NOT NULL DEFAULT 0 COMMENT '是否永久二维码 0临时 1永久',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `scene_id`(`scene_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信场景表';

-- 微信素材表
CREATE TABLE IF NOT EXISTS `wechat_material` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '素材标题',
  `type` varchar(20) NOT NULL DEFAULT 'image' COMMENT '素材类型',
  `url` varchar(255) NOT NULL DEFAULT '' COMMENT '素材地址',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `thumb_url` varchar(255) NOT NULL DEFAULT '' COMMENT '缩略图地址',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '素材描述',
  `width` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '宽度',
  `height` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '高度',
  `duration` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '时长(秒)',
  `file_size` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '文件大小',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `type`(`type`),
  INDEX `media_id`(`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信素材表';

-- 微信粉丝表（v2.0.0）
CREATE TABLE IF NOT EXISTS `wechat_user` (
 `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
 `user_id` int(11) NULL DEFAULT NULL COMMENT '关联系统用户ID',
 `openid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户OpenID',
 `unionid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '用户UnionID',
 `nickname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '昵称',
 `sex` tinyint(4) NOT NULL DEFAULT 0 COMMENT '性别 0未知 1男 2女',
 `city` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '城市',
 `country` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '国家',
 `province` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '省份',
 `language` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '语言',
 `headimgurl` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '头像地址',
 `subscribe_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关注时间',
 `unsubscribe_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '取消关注时间',
 `remark` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '备注',
 `tagid_list` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '标签ID列表',
 `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '状态 1已关注 0已取消',
 `subscribe_scene` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '关注场景',
 `qr_scene` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '扫码场景值',
 `qr_scene_str` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '扫码场景值字符串',
 `acid` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '子公众号ID',
 `uniacid` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '公众号ID',
 `groupid` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '粉丝分组ID',
 `create_time` datetime NOT NULL COMMENT '创建时间',
 `update_time` datetime NOT NULL COMMENT '更新时间',
 PRIMARY KEY (`id`) USING BTREE,
 UNIQUE INDEX `openid`(`openid`) USING BTREE,
 INDEX `idx_user_id`(`user_id`) USING BTREE,
 INDEX `idx_uniacid`(`uniacid`) USING BTREE,
 INDEX `idx_ac`(`acid`) USING BTREE,
 INDEX `idx_update_time`(`update_time`) USING BTREE,
 INDEX `idx_nickname`(`nickname`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信粉丝表';

-- 自动回复规则表
CREATE TABLE IF NOT EXISTS `wechat_auto_reply` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `keyword` varchar(100) NOT NULL DEFAULT '' COMMENT '关键词',
  `match_type` tinyint NOT NULL DEFAULT 0 COMMENT '匹配类型 0精确匹配 1模糊匹配',
  `reply_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '回复类型 text image news',
  `reply_content` text NOT NULL COMMENT '回复内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '媒体ID',
  `link_type` varchar(20) NOT NULL DEFAULT '' COMMENT '关联类型: content=内容详情, page=单页内容, nav=导航路径',
  `link_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '关联记录ID',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `keyword`(`keyword`),
  INDEX `status`(`status`),
  INDEX `idx_link_type`(`link_type`),
  INDEX `idx_link_id`(`link_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='自动回复规则表';

-- 群发消息记录表（v2.0.0）
CREATE TABLE IF NOT EXISTS `wechat_mass_send` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '消息标题',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型 text image news mpnews',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `send_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '发送时间',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '状态 0未发送 1已发送 2发送中 3发送失败 4已撤销',
  `tag_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '按标签群发',
  `openids` text COMMENT '按openid列表（逗号分隔）',
  `msg_data_id` varchar(100) NOT NULL DEFAULT '' COMMENT '消息数据ID',
  `msg_index` int NOT NULL DEFAULT 0 COMMENT '文章在图文中的位置',
  `preview_openid` varchar(100) NOT NULL DEFAULT '' COMMENT '预览openid',
  `is_to_all` tinyint NOT NULL DEFAULT 1 COMMENT '是否群发给所有人 0否 1是',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `msg_type`(`msg_type`),
  INDEX `status`(`status`),
  INDEX `tag_id`(`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信群发消息记录表';

-- v2.0.0 新增表

-- 微信用户标签表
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

-- 微信模板消息表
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

-- 微信模板发送记录表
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

-- 微信草稿表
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

-- 微信发布记录表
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

-- 初始化微信配置数据（v2.0.0）
INSERT IGNORE INTO `config` (`group`, `key`, `value`, `description`, `type`, `sort`, `create_time`, `update_time`) VALUES
('wechat', 'wechat_appid', '', 'AppID', 'text', 1, NOW(), NOW()),
('wechat', 'wechat_appsecret', '', 'AppSecret', 'text', 2, NOW(), NOW()),
('wechat', 'wechat_token', '', 'Token', 'text', 3, NOW(), NOW()),
('wechat', 'wechat_encoding_aes_key', '', 'EncodingAESKey', 'text', 4, NOW(), NOW()),
('wechat', 'wechat_service_enabled', '0', '启用微信公众号服务（总开关）', 'boolean', 5, NOW(), NOW()),
('wechat', 'wechat_login_enabled', '0', '启用微信快捷登录', 'boolean', 6, NOW(), NOW()),
('wechat', 'wechat_web_auth_enabled', '0', '启用网页授权', 'boolean', 7, NOW(), NOW()),
('wechat', 'wechat_auth_scope', 'snsapi_userinfo', '网页授权Scope', 'text', 8, NOW(), NOW());
