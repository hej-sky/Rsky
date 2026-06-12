-- ============================================================
-- RskyCMS 权限细化数据库迁移脚本
-- 执行时间：2026-06-12
-- 说明：为权限管理细化增加操作级权限支持
-- ============================================================

SET NAMES utf8mb4;

-- ============================================================
-- 1. 修改 permission 表结构
-- ============================================================

-- 添加操作类型字段
ALTER TABLE `permission` 
ADD COLUMN `action` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'list' COMMENT '操作类型：list/add/edit/delete/config' AFTER `code`;

-- 添加路由匹配模式字段
ALTER TABLE `permission` 
ADD COLUMN `route_pattern` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '路由匹配模式，如 admin/add' AFTER `action`;

-- 添加模块代码字段（关联模块）
ALTER TABLE `permission` 
ADD COLUMN `module_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '所属模块代码' AFTER `route_pattern`;

-- 修改 type 字段注释，增加 button 类型说明
ALTER TABLE `permission` 
MODIFY COLUMN `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'menu' COMMENT '类型 menu=菜单 button=操作按钮';

-- ============================================================
-- 2. 清空旧权限数据（保留ID=1的系统管理菜单）
-- ============================================================
DELETE FROM `permission` WHERE `id` > 1;

-- ============================================================
-- 3. 插入新的权限数据
-- ============================================================

-- 系统管理菜单权限（parent_id=0）
INSERT INTO `permission` (`id`, `name`, `code`, `action`, `route_pattern`, `module_code`, `type`, `parent_id`, `sort`, `status`, `create_time`, `update_time`) VALUES
(1, '系统管理', 'system', 'list', NULL, NULL, 'menu', 0, 1, 1, NOW(), NOW()),
(2, '管理员管理', 'admin:list', 'list', 'admin/list', 'admin', 'menu', 1, 1, 1, NOW(), NOW()),
(3, '角色管理', 'role:list', 'list', 'role/list', 'role', 'menu', 1, 2, 1, NOW(), NOW()),
(4, '菜单管理', 'menu:list', 'list', 'menu/list', 'menu', 'menu', 1, 3, 1, NOW(), NOW()),
(5, '系统配置', 'config:list', 'list', 'config/list', 'config', 'menu', 1, 4, 1, NOW(), NOW()),

-- 管理员操作权限（parent_id=2）
(10, '添加管理员', 'admin:add', 'add', 'admin/add', 'admin', 'button', 2, 1, 1, NOW(), NOW()),
(11, '编辑管理员', 'admin:edit', 'edit', 'admin/edit', 'admin', 'button', 2, 2, 1, NOW(), NOW()),
(12, '删除管理员', 'admin:delete', 'delete', 'admin/delete', 'admin', 'button', 2, 3, 1, NOW(), NOW()),
(13, '修改密码', 'admin:password', 'config', 'admin/password', 'admin', 'button', 2, 4, 1, NOW(), NOW()),
(14, '重置密码', 'admin:resetPassword', 'config', 'admin/resetPassword', 'admin', 'button', 2, 5, 1, NOW(), NOW()),
(15, '更新状态', 'admin:updateStatus', 'config', 'admin/updateStatus', 'admin', 'button', 2, 6, 1, NOW(), NOW()),

-- 角色操作权限（parent_id=3）
(20, '添加角色', 'role:add', 'add', 'role/add', 'role', 'button', 3, 1, 1, NOW(), NOW()),
(21, '编辑角色', 'role:edit', 'edit', 'role/edit', 'role', 'button', 3, 2, 1, NOW(), NOW()),
(22, '删除角色', 'role:delete', 'delete', 'role/delete', 'role', 'button', 3, 3, 1, NOW(), NOW()),
(23, '设置权限', 'role:setPermission', 'config', 'role/permission', 'role', 'button', 3, 4, 1, NOW(), NOW()),
(24, '设置模块权限', 'role:setModulePermission', 'config', 'role/modulePermission', 'role', 'button', 3, 5, 1, NOW(), NOW()),

-- 菜单操作权限（parent_id=4）
(30, '添加菜单', 'menu:add', 'add', 'menu/add', 'menu', 'button', 4, 1, 1, NOW(), NOW()),
(31, '编辑菜单', 'menu:edit', 'edit', 'menu/edit', 'menu', 'button', 4, 2, 1, NOW(), NOW()),
(32, '删除菜单', 'menu:delete', 'delete', 'menu/delete', 'menu', 'button', 4, 3, 1, NOW(), NOW()),
(33, '更新排序', 'menu:updateSort', 'config', 'menu/updateSort', 'menu', 'button', 4, 4, 1, NOW(), NOW()),

-- 系统配置操作权限（parent_id=5）
(40, '保存配置', 'config:save', 'config', 'config/save', 'config', 'button', 5, 1, 1, NOW(), NOW()),

-- 用户管理菜单权限（parent_id=0）
(50, '用户管理', 'user:list', 'list', 'user/list', 'user', 'menu', 0, 2, 1, NOW(), NOW()),

-- 用户操作权限（parent_id=50）
(51, '添加用户', 'user:add', 'add', 'user/add', 'user', 'button', 50, 1, 1, NOW(), NOW()),
(52, '编辑用户', 'user:edit', 'edit', 'user/edit', 'user', 'button', 50, 2, 1, NOW(), NOW()),
(53, '删除用户', 'user:delete', 'delete', 'user/delete', 'user', 'button', 50, 3, 1, NOW(), NOW()),
(54, '修改密码', 'user:password', 'config', 'user/changePassword', 'user', 'button', 50, 4, 1, NOW(), NOW()),
(55, '重置密码', 'user:resetPassword', 'config', 'user/resetPassword', 'user', 'button', 50, 5, 1, NOW(), NOW()),
(56, '绑定微信', 'user:bindWechat', 'config', 'user/bindWechat', 'user', 'button', 50, 6, 1, NOW(), NOW()),
(57, '解绑微信', 'user:unbindWechat', 'config', 'user/unbindWechat', 'user', 'button', 50, 7, 1, NOW(), NOW()),
(58, '分配会员组', 'user:assignGroup', 'config', 'user/assign-group', 'user', 'button', 50, 8, 1, NOW(), NOW()),
(59, '移除会员组', 'user:removeGroup', 'config', 'user/remove-group', 'user', 'button', 50, 9, 1, NOW(), NOW()),

-- 会员组管理菜单权限（parent_id=0）
(60, '会员组管理', 'user-group:list', 'list', 'user-group/list', 'user-group', 'menu', 0, 3, 1, NOW(), NOW()),

-- 会员组操作权限（parent_id=60）
(61, '添加会员组', 'user-group:add', 'add', 'user-group/add', 'user-group', 'button', 60, 1, 1, NOW(), NOW()),
(62, '编辑会员组', 'user-group:edit', 'edit', 'user-group/edit', 'user-group', 'button', 60, 2, 1, NOW(), NOW()),
(63, '删除会员组', 'user-group:delete', 'delete', 'user-group/delete', 'user-group', 'button', 60, 3, 1, NOW(), NOW()),
(64, '批量删除', 'user-group:batchDelete', 'delete', 'user-group/batch-delete', 'user-group', 'button', 60, 4, 1, NOW(), NOW()),
(65, '更新状态', 'user-group:updateStatus', 'config', 'user-group/update-status', 'user-group', 'button', 60, 5, 1, NOW(), NOW()),

-- 分类管理菜单权限（parent_id=0）
(70, '分类管理', 'category:list', 'list', 'category/list', 'category', 'menu', 0, 4, 1, NOW(), NOW()),

-- 分类操作权限（parent_id=70）
(71, '添加分类', 'category:add', 'add', 'category/add', 'category', 'button', 70, 1, 1, NOW(), NOW()),
(72, '编辑分类', 'category:edit', 'edit', 'category/edit', 'category', 'button', 70, 2, 1, NOW(), NOW()),
(73, '删除分类', 'category:delete', 'delete', 'category/delete', 'category', 'button', 70, 3, 1, NOW(), NOW()),

-- 导航管理菜单权限（parent_id=0）
(80, '导航管理', 'nav:list', 'list', 'nav/list', 'nav', 'menu', 0, 5, 1, NOW(), NOW()),

-- 导航操作权限（parent_id=80）
(81, '添加导航', 'nav:add', 'add', 'nav/add', 'nav', 'button', 80, 1, 1, NOW(), NOW()),
(82, '编辑导航', 'nav:edit', 'edit', 'nav/edit', 'nav', 'button', 80, 2, 1, NOW(), NOW()),
(83, '删除导航', 'nav:delete', 'delete', 'nav/delete', 'nav', 'button', 80, 3, 1, NOW(), NOW()),

-- 模块管理菜单权限（parent_id=0）
(90, '模块管理', 'module:list', 'list', 'module/list', 'module', 'menu', 0, 6, 1, NOW(), NOW()),

-- 模块操作权限（parent_id=90）
(91, '安装模块', 'module:install', 'config', 'module/install', 'module', 'button', 90, 1, 1, NOW(), NOW()),
(92, '卸载模块', 'module:uninstall', 'config', 'module/uninstall', 'module', 'button', 90, 2, 1, NOW(), NOW()),
(93, '保存模块配置', 'module:saveConfig', 'config', 'module/config', 'module', 'button', 90, 3, 1, NOW(), NOW()),

-- 内容模块菜单权限（parent_id=0）
(100, '内容管理', 'content:list', 'list', 'content/list', 'content', 'menu', 0, 10, 1, NOW(), NOW()),

-- 内容操作权限（parent_id=100）
(101, '添加内容', 'content:add', 'add', 'content/add', 'content', 'button', 100, 1, 1, NOW(), NOW()),
(102, '编辑内容', 'content:edit', 'edit', 'content/edit', 'content', 'button', 100, 2, 1, NOW(), NOW()),
(103, '删除内容', 'content:delete', 'delete', 'content/delete', 'content', 'button', 100, 3, 1, NOW(), NOW()),
(104, '批量删除', 'content:batchDelete', 'delete', 'content/batchDelete', 'content', 'button', 100, 4, 1, NOW(), NOW()),
(105, '批量移动分类', 'content:batchMoveCategory', 'config', 'content/batchMoveCategory', 'content', 'button', 100, 5, 1, NOW(), NOW()),
(106, '保存内容配置', 'content:saveConfig', 'config', 'content/saveConfig', 'content', 'button', 100, 6, 1, NOW(), NOW()),

-- 单页模块菜单权限（parent_id=0）
(110, '单页管理', 'page:list', 'list', 'page/list', 'page', 'menu', 0, 11, 1, NOW(), NOW()),

-- 单页操作权限（parent_id=110）
(111, '添加单页', 'page:add', 'add', 'page/add', 'page', 'button', 110, 1, 1, NOW(), NOW()),
(112, '编辑单页', 'page:edit', 'edit', 'page/edit', 'page', 'button', 110, 2, 1, NOW(), NOW()),
(113, '删除单页', 'page:delete', 'delete', 'page/delete', 'page', 'button', 110, 3, 1, NOW(), NOW()),
(114, '保存单页配置', 'page:saveConfig', 'config', 'page/saveConfig', 'page', 'button', 110, 4, 1, NOW(), NOW()),

-- 标签模块菜单权限（parent_id=0）
(120, '标签管理', 'tag:list', 'list', 'tag/list', 'tag', 'menu', 0, 12, 1, NOW(), NOW()),

-- 标签操作权限（parent_id=120）
(121, '添加标签', 'tag:add', 'add', 'tag/add', 'tag', 'button', 120, 1, 1, NOW(), NOW()),
(122, '编辑标签', 'tag:edit', 'edit', 'tag/edit', 'tag', 'button', 120, 2, 1, NOW(), NOW()),
(123, '删除标签', 'tag:delete', 'delete', 'tag/delete', 'tag', 'button', 120, 3, 1, NOW(), NOW()),
(124, '保存标签配置', 'tag:saveConfig', 'config', 'tag/saveConfig', 'tag', 'button', 120, 4, 1, NOW(), NOW()),

-- 广告模块菜单权限（parent_id=0）
(130, '广告管理', 'advert:list', 'list', 'advert/list', 'advert', 'menu', 0, 13, 1, NOW(), NOW()),

-- 广告操作权限（parent_id=130）
(131, '添加广告', 'advert:add', 'add', 'advert/add', 'advert', 'button', 130, 1, 1, NOW(), NOW()),
(132, '编辑广告', 'advert:edit', 'edit', 'advert/edit', 'advert', 'button', 130, 2, 1, NOW(), NOW()),
(133, '删除广告', 'advert:delete', 'delete', 'advert/delete', 'advert', 'button', 130, 3, 1, NOW(), NOW()),
(134, '保存广告配置', 'advert:saveConfig', 'config', 'advert/saveConfig', 'advert', 'button', 130, 4, 1, NOW(), NOW()),

-- 广告位菜单权限（parent_id=130）
(135, '广告位管理', 'advert-position:list', 'list', 'advert/position/list', 'advert-position', 'menu', 130, 5, 1, NOW(), NOW()),
(136, '添加广告位', 'advert-position:add', 'add', 'advert/position/add', 'advert-position', 'button', 135, 1, 1, NOW(), NOW()),
(137, '编辑广告位', 'advert-position:edit', 'edit', 'advert/position/edit', 'advert-position', 'button', 135, 2, 1, NOW(), NOW()),
(138, '删除广告位', 'advert-position:delete', 'delete', 'advert/position/delete', 'advert-position', 'button', 135, 3, 1, NOW(), NOW()),

-- 友情链接菜单权限（parent_id=0）
(140, '友情链接管理', 'friendlink:list', 'list', 'friendlink/list', 'friendlink', 'menu', 0, 14, 1, NOW(), NOW()),

-- 友情链接操作权限（parent_id=140）
(141, '添加友情链接', 'friendlink:add', 'add', 'friendlink/add', 'friendlink', 'button', 140, 1, 1, NOW(), NOW()),
(142, '编辑友情链接', 'friendlink:edit', 'edit', 'friendlink/edit', 'friendlink', 'button', 140, 2, 1, NOW(), NOW()),
(143, '删除友情链接', 'friendlink:delete', 'delete', 'friendlink/delete', 'friendlink', 'button', 140, 3, 1, NOW(), NOW()),
(144, '保存友情链接配置', 'friendlink:saveConfig', 'config', 'friendlink/saveConfig', 'friendlink', 'button', 140, 4, 1, NOW(), NOW()),

-- 友情链接分类菜单权限（parent_id=140）
(145, '友情链接分类', 'friendlink-category:list', 'list', 'friendlinkcategory/list', 'friendlink-category', 'menu', 140, 5, 1, NOW(), NOW()),
(146, '添加友情链接分类', 'friendlink-category:add', 'add', 'friendlinkcategory/add', 'friendlink-category', 'button', 145, 1, 1, NOW(), NOW()),
(147, '编辑友情链接分类', 'friendlink-category:edit', 'edit', 'friendlinkcategory/edit', 'friendlink-category', 'button', 145, 2, 1, NOW(), NOW()),
(148, '删除友情链接分类', 'friendlink-category:delete', 'delete', 'friendlinkcategory/delete', 'friendlink-category', 'button', 145, 3, 1, NOW(), NOW()),

-- 留言模块菜单权限（parent_id=0）
(150, '留言管理', 'guestbook:list', 'list', 'guestbook/list', 'guestbook', 'menu', 0, 15, 1, NOW(), NOW()),

-- 留言操作权限（parent_id=150）
(151, '编辑留言', 'guestbook:edit', 'edit', 'guestbook/edit', 'guestbook', 'button', 150, 1, 1, NOW(), NOW()),
(152, '删除留言', 'guestbook:delete', 'delete', 'guestbook/delete', 'guestbook', 'button', 150, 2, 1, NOW(), NOW()),
(153, '审核留言', 'guestbook:check', 'config', 'guestbook/check', 'guestbook', 'button', 150, 3, 1, NOW(), NOW()),
(154, '批量审核', 'guestbook:batchCheck', 'config', 'guestbook/batchCheck', 'guestbook', 'button', 150, 4, 1, NOW(), NOW()),
(155, '批量删除', 'guestbook:batchDelete', 'delete', 'guestbook/batchDelete', 'guestbook', 'button', 150, 5, 1, NOW(), NOW()),
(156, '保存留言配置', 'guestbook:saveConfig', 'config', 'guestbook/saveConfig', 'guestbook', 'button', 150, 6, 1, NOW(), NOW()),

-- 微信模块菜单权限（parent_id=0）
(160, '微信管理', 'wechat:list', 'list', 'wechat/config', 'wechat', 'menu', 0, 20, 1, NOW(), NOW()),

-- 微信操作权限（parent_id=160）
(161, '保存微信配置', 'wechat:saveSettings', 'config', 'wechat/saveSettings', 'wechat', 'button', 160, 1, 1, NOW(), NOW()),

-- 微信自动回复菜单权限（parent_id=160）
(162, '自动回复管理', 'wechat-autoreply:list', 'list', 'wechatautoreply/list', 'wechat-autoreply', 'menu', 160, 2, 1, NOW(), NOW()),
(163, '添加自动回复', 'wechat-autoreply:add', 'add', 'wechatautoreply/add', 'wechat-autoreply', 'button', 162, 1, 1, NOW(), NOW()),
(164, '编辑自动回复', 'wechat-autoreply:edit', 'edit', 'wechatautoreply/edit', 'wechat-autoreply', 'button', 162, 2, 1, NOW(), NOW()),
(165, '删除自动回复', 'wechat-autoreply:delete', 'delete', 'wechatautoreply/delete', 'wechat-autoreply', 'button', 162, 3, 1, NOW(), NOW()),

-- 微信用户菜单权限（parent_id=160）
(166, '微信用户管理', 'wechatuser:list', 'list', 'wechatuser/list', 'wechatuser', 'menu', 160, 3, 1, NOW(), NOW()),
(167, '同步微信用户', 'wechatuser:sync', 'config', 'wechatuser/sync', 'wechatuser', 'button', 166, 1, 1, NOW(), NOW()),

-- 微信分组菜单权限（parent_id=160）
(168, '微信分组管理', 'wechat-group:list', 'list', 'wechat/group/list', 'wechat-group', 'menu', 160, 4, 1, NOW(), NOW()),
(169, '添加微信分组', 'wechat-group:add', 'add', 'wechat/group/add', 'wechat-group', 'button', 168, 1, 1, NOW(), NOW()),
(170, '编辑微信分组', 'wechat-group:edit', 'edit', 'wechat/group/edit', 'wechat-group', 'button', 168, 2, 1, NOW(), NOW()),
(171, '删除微信分组', 'wechat-group:delete', 'delete', 'wechat/group/delete', 'wechat-group', 'button', 168, 3, 1, NOW(), NOW()),

-- 微信菜单权限（parent_id=160）
(172, '微信菜单管理', 'wechat-menu:list', 'list', 'wechat/menu/list', 'wechat-menu', 'menu', 160, 5, 1, NOW(), NOW()),
(173, '添加微信菜单', 'wechat-menu:add', 'add', 'wechat/menu/add', 'wechat-menu', 'button', 172, 1, 1, NOW(), NOW()),
(174, '编辑微信菜单', 'wechat-menu:edit', 'edit', 'wechat/menu/edit', 'wechat-menu', 'button', 172, 2, 1, NOW(), NOW()),
(175, '删除微信菜单', 'wechat-menu:delete', 'delete', 'wechat/menu/delete', 'wechat-menu', 'button', 172, 3, 1, NOW(), NOW()),
(176, '同步微信菜单', 'wechat-menu:sync', 'config', 'wechat/menu/sync', 'wechat-menu', 'button', 172, 4, 1, NOW(), NOW()),

-- 微信消息菜单权限（parent_id=160）
(177, '微信消息管理', 'wechat-message:list', 'list', 'wechat/message/list', 'wechat-message', 'menu', 160, 6, 1, NOW(), NOW()),
(178, '回复微信消息', 'wechat-message:reply', 'config', 'wechat/message/reply', 'wechat-message', 'button', 177, 1, 1, NOW(), NOW()),

-- 微信素材菜单权限（parent_id=160）
(179, '微信素材管理', 'wechat-material:list', 'list', 'wechat/material/list', 'wechat-material', 'menu', 160, 7, 1, NOW(), NOW()),
(180, '上传微信素材', 'wechat-material:upload', 'config', 'wechat/material/upload', 'wechat-material', 'button', 179, 1, 1, NOW(), NOW()),
(181, '删除微信素材', 'wechat-material:delete', 'delete', 'wechat/material/delete', 'wechat-material', 'button', 179, 2, 1, NOW(), NOW()),

-- 微信群发菜单权限（parent_id=160）
(182, '微信群发管理', 'masssend:list', 'list', 'masssend/list', 'masssend', 'menu', 160, 8, 1, NOW(), NOW()),
(183, '添加微信群发', 'masssend:add', 'add', 'masssend/add', 'masssend', 'button', 182, 1, 1, NOW(), NOW()),
(184, '编辑微信群发', 'masssend:edit', 'edit', 'masssend/edit', 'masssend', 'button', 182, 2, 1, NOW(), NOW()),
(185, '删除微信群发', 'masssend:delete', 'delete', 'masssend/delete', 'masssend', 'button', 182, 3, 1, NOW(), NOW()),
(186, '发送微信群发', 'masssend:send', 'config', 'masssend/send', 'masssend', 'button', 182, 4, 1, NOW(), NOW()),

-- 小程序模块菜单权限（parent_id=0）
(190, '小程序管理', 'miniapp:list', 'list', 'miniappconfig/getConfig', 'miniapp', 'menu', 0, 21, 1, NOW(), NOW()),

-- 小程序操作权限（parent_id=190）
(191, '保存小程序配置', 'miniapp:saveConfig', 'config', 'miniappconfig/saveConfig', 'miniapp', 'button', 190, 1, 1, NOW(), NOW()),

-- 小程序页面菜单权限（parent_id=190）
(192, '小程序页面管理', 'miniapp-page:list', 'list', 'miniapppage/list', 'miniapp-page', 'menu', 190, 2, 1, NOW(), NOW()),
(193, '添加小程序页面', 'miniapp-page:add', 'add', 'miniapppage/add', 'miniapp-page', 'button', 192, 1, 1, NOW(), NOW()),
(194, '编辑小程序页面', 'miniapp-page:edit', 'edit', 'miniapppage/edit', 'miniapp-page', 'button', 192, 2, 1, NOW(), NOW()),
(195, '删除小程序页面', 'miniapp-page:delete', 'delete', 'miniapppage/delete', 'miniapp-page', 'button', 192, 3, 1, NOW(), NOW()),

-- 小程序用户菜单权限（parent_id=190）
(196, '小程序用户管理', 'miniapp-user:list', 'list', 'miniappuser/list', 'miniapp-user', 'menu', 190, 3, 1, NOW(), NOW()),
(197, '删除小程序用户', 'miniapp-user:delete', 'delete', 'miniappuser/delete', 'miniapp-user', 'button', 196, 1, 1, NOW(), NOW()),

-- 代码生成模块菜单权限（parent_id=0）
(200, '代码生成', 'codegen:list', 'list', 'codegen/list', 'codegen', 'menu', 0, 30, 1, NOW(), NOW()),

-- 代码生成操作权限（parent_id=200）
(201, '添加代码生成', 'codegen:add', 'add', 'codegen/add', 'codegen', 'button', 200, 1, 1, NOW(), NOW()),
(202, '编辑代码生成', 'codegen:edit', 'edit', 'codegen/edit', 'codegen', 'button', 200, 2, 1, NOW(), NOW()),
(203, '删除代码生成', 'codegen:delete', 'delete', 'codegen/delete', 'codegen', 'button', 200, 3, 1, NOW(), NOW()),
(204, '生成代码', 'codegen:generate', 'config', 'codegen/generate', 'codegen', 'button', 200, 4, 1, NOW(), NOW()),
(205, '卸载代码', 'codegen:uninstall', 'config', 'codegen/uninstall', 'codegen', 'button', 200, 5, 1, NOW(), NOW()),

-- 万能API模块菜单权限（parent_id=0）
(210, '万能API管理', 'custom-api-rule:list', 'list', 'custom-api-rule/list', 'custom-api-rule', 'menu', 0, 31, 1, NOW(), NOW()),

-- 万能API操作权限（parent_id=210）
(211, '添加万能API', 'custom-api-rule:add', 'add', 'custom-api-rule/add', 'custom-api-rule', 'button', 210, 1, 1, NOW(), NOW()),
(212, '编辑万能API', 'custom-api-rule:edit', 'edit', 'custom-api-rule/edit', 'custom-api-rule', 'button', 210, 2, 1, NOW(), NOW()),
(213, '删除万能API', 'custom-api-rule:delete', 'delete', 'custom-api-rule/delete', 'custom-api-rule', 'button', 210, 3, 1, NOW(), NOW()),
(214, '切换状态', 'custom-api-rule:toggleStatus', 'config', 'custom-api-rule/toggleStatus', 'custom-api-rule', 'button', 210, 4, 1, NOW(), NOW()),

-- 内容访问控制菜单权限（parent_id=0）
(220, '内容访问控制', 'content-access:list', 'list', 'content-access/list', 'content-access', 'menu', 0, 10, 1, NOW(), NOW()),

-- 内容访问控制操作权限（parent_id=220）
(221, '保存访问控制', 'content-access:save', 'config', 'content-access/save', 'content-access', 'button', 220, 1, 1, NOW(), NOW()),
(222, '删除访问控制', 'content-access:delete', 'delete', 'content-access/delete', 'content-access', 'button', 220, 2, 1, NOW(), NOW()),
(223, '批量设置', 'content-access:batchSet', 'config', 'content-access/batch-set', 'content-access', 'button', 220, 3, 1, NOW(), NOW()),

-- API输出规则菜单权限（parent_id=0）
(230, 'API输出规则', 'content-api-rules:list', 'list', 'content/api-rules', 'content-api-rules', 'menu', 0, 10, 1, NOW(), NOW()),

-- API输出规则操作权限（parent_id=230）
(231, '添加API输出规则', 'content-api-rules:add', 'add', 'content/api-rules/add', 'content-api-rules', 'button', 230, 1, 1, NOW(), NOW()),
(232, '编辑API输出规则', 'content-api-rules:edit', 'edit', 'content/api-rules/edit', 'content-api-rules', 'button', 230, 2, 1, NOW(), NOW()),
(233, '删除API输出规则', 'content-api-rules:delete', 'delete', 'content/api-rules/delete', 'content-api-rules', 'button', 230, 3, 1, NOW(), NOW()),

-- 操作日志菜单权限（parent_id=0）
(240, '操作日志', 'operation-log:list', 'list', 'operation-log/list', 'operation-log', 'menu', 0, 50, 1, NOW(), NOW()),

-- 操作日志操作权限（parent_id=240）
(241, '清理操作日志', 'operation-log:clean', 'config', 'operation-log/clean', 'operation-log', 'button', 240, 1, 1, NOW(), NOW());

-- ============================================================
-- 4. 更新菜单表，添加操作日志菜单
-- ============================================================
INSERT INTO `menu` (`name`, `icon`, `path`, `component`, `parent_id`, `sort`, `status`, `create_time`, `update_time`) VALUES
('操作日志', 'Document', '/operation-log/list', 'OperationLogList', 2, 5, 1, NOW(), NOW());

-- ============================================================
-- 5. 更新 route-permissions.json 配置
-- ============================================================
-- 注意：此部分需要在PHP代码中更新配置文件
-- 将在后端改造阶段完成
