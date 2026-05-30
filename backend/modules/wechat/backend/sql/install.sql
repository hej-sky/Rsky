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
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信菜单表';

-- 微信消息表
CREATE TABLE IF NOT EXISTS `wechat_message` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `from_username` varchar(100) NOT NULL DEFAULT '' COMMENT '发送者用户名',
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
  INDEX `msg_type`(`msg_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信消息表';

-- 微信场景表
CREATE TABLE IF NOT EXISTS `wechat_scene` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '场景值',
  `description` varchar(255) NOT NULL DEFAULT '' COMMENT '场景描述',
  `qr_code` varchar(255) NOT NULL DEFAULT '' COMMENT '二维码链接',
  `scan_count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '扫码次数',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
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

-- 微信粉丝表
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

-- 群发消息记录表
CREATE TABLE IF NOT EXISTS `wechat_mass_send` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '消息标题',
  `msg_type` varchar(20) NOT NULL DEFAULT 'text' COMMENT '消息类型 text image news',
  `content` text NOT NULL COMMENT '消息内容',
  `media_id` varchar(100) NOT NULL DEFAULT '' COMMENT '微信媒体ID',
  `send_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '发送时间',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '状态 0未发送 1已发送 2发送中 3发送失败',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `msg_type`(`msg_type`),
  INDEX `status`(`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='微信群发消息记录表';

-- 初始化微信配置数据
INSERT IGNORE INTO `config` (`group`, `key`, `value`, `description`, `type`, `sort`, `create_time`, `update_time`) VALUES
('wechat', 'wechat_appid', '', 'AppID', 'text', 1, NOW(), NOW()),
('wechat', 'wechat_appsecret', '', 'AppSecret', 'text', 2, NOW(), NOW()),
('wechat', 'wechat_token', '', 'Token', 'text', 3, NOW(), NOW()),
('wechat', 'wechat_aes_key', '', 'EncodingAESKey', 'text', 4, NOW(), NOW()),
('wechat', 'wechat_enabled', '0', '启用微信登录', 'boolean', 5, NOW(), NOW());
