-- 广告管理模块安装 SQL

DROP TABLE IF EXISTS `advert`;
CREATE TABLE `advert` (
  `id` int NOT NULL AUTO_INCREMENT,
  `position_id` int NOT NULL DEFAULT 0 COMMENT '广告位ID',
  `title` varchar(100) CHARACTER SET utf8mb4 NOT NULL COMMENT '广告标题',
  `type` varchar(20) CHARACTER SET utf8mb4 NOT NULL DEFAULT 'image' COMMENT '广告类型 image/text/code',
  `content` text CHARACTER SET utf8mb4 NULL COMMENT '广告内容',
  `link` varchar(255) CHARACTER SET utf8mb4 NULL DEFAULT NULL COMMENT '跳转链接',
  `target` varchar(20) CHARACTER SET utf8mb4 NULL DEFAULT '_blank' COMMENT '打开方式',
  `sort` int NULL DEFAULT 0 COMMENT '排序',
  `clicks` int NULL DEFAULT 0 COMMENT '点击次数',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `start_time` int UNSIGNED DEFAULT 0 COMMENT '开始时间',
  `end_time` int UNSIGNED DEFAULT 0 COMMENT '结束时间',
  `description` varchar(255) CHARACTER SET utf8mb4 NULL DEFAULT NULL COMMENT '广告描述',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `position_id` (`position_id`),
  INDEX `status` (`status`),
  INDEX `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='广告表';

DROP TABLE IF EXISTS `advert_position`;
CREATE TABLE `advert_position` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 NOT NULL COMMENT '广告位名称',
  `slug` varchar(50) CHARACTER SET utf8mb4 NOT NULL COMMENT '广告位标识',
  `width` int NULL DEFAULT 0 COMMENT '宽度',
  `height` int NULL DEFAULT 0 COMMENT '高度',
  `description` varchar(255) CHARACTER SET utf8mb4 NULL DEFAULT NULL COMMENT '广告位描述',
  `sort` int NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='广告位表';

-- 创建默认广告位（站点广告）
INSERT INTO `advert_position` (`name`, `slug`, `width`, `height`, `description`, `sort`, `status`)
VALUES ('站点广告', 'site_default', 0, 0, '系统默认广告位', 0, 1);
