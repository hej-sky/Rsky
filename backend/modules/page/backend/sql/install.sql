-- 单页面管理模块安装 SQL

CREATE TABLE IF NOT EXISTS `page` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(32) NOT NULL DEFAULT '' COMMENT '全局唯一标识(32位)',
  `slug` VARCHAR(8) NOT NULL DEFAULT '' COMMENT '短链接标识(8位短哈希)',
  `catid` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态 1正常 0禁用',
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pagedir` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `keywords` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `updatetime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `access_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'free' COMMENT '访问类型 free=免费 member=会员 group=指定组 user=指定用户',
  `access_group_ids` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '可访问的会员组ID列表，逗号分隔',
  `access_user_ids` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '可访问的用户ID列表，逗号分隔',
  `allow_guest_preview` tinyint(1) DEFAULT 0 COMMENT '是否允许游客预览 0否 1是',
  `preview_length` int(11) DEFAULT 0 COMMENT '预览长度（字符数）',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_uuid` (`uuid`) USING BTREE,
  UNIQUE INDEX `uk_slug` (`slug`) USING BTREE,
  INDEX `catid` (`catid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='单页面表';
