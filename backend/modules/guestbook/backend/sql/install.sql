-- 留言管理模块安装 SQL
DROP TABLE IF EXISTS `guestbook`;
CREATE TABLE `guestbook`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(150) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT '主题',
  `booktime` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '添加时间',
  `name` varchar(30) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT '名字',
  `grade` varchar(50) CHARACTER SET utf8mb4 NOT NULL COMMENT '年级',
  `intention_time` varchar(50) CHARACTER SET utf8mb4 NULL DEFAULT NULL COMMENT '意向时间',
  `email` varchar(40) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT '留言人电子邮箱',
  `mobile` varchar(11) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT '留言人电话',
  `qq` varchar(11) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT '留言人qq',
  `address` varchar(100) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT '留言人地址',
  `bookmsg` text CHARACTER SET utf8mb4 NULL COMMENT '内容',
  `ip` varchar(20) CHARACTER SET utf8mb4 NOT NULL DEFAULT '' COMMENT 'ip地址',
  `ischeck` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否审核',
  `isread` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否读过',
  `ispc` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1电脑,0手机',
  `replyid` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '回复的id',
  `catid` tinyint NULL DEFAULT NULL COMMENT '栏目',
  `resourceid` int NULL DEFAULT NULL COMMENT '详情页面',
  `orientation` varchar(50) CHARACTER SET utf8mb4 NULL DEFAULT NULL COMMENT '页面位置',
  `site` varchar(200) CHARACTER SET utf8mb4 NULL DEFAULT NULL COMMENT '留言网址',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `index_booktime`(`booktime`) USING BTREE,
  INDEX `index_ischeck`(`ischeck`) USING BTREE,
  INDEX `index_replyid`(`replyid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='留言表';
