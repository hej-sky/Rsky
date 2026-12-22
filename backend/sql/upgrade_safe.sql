-- ============================================================
-- CMS 安全增量升级脚本（幂等 / 非破坏性）
-- ============================================================
-- 用途：在【已运行且已有业务数据】的数据库上，安全补齐缺失的字段。
--       本脚本只做“新增缺失字段”，绝不 DROP 表、不修改/删除已有字段与数据。
--       可重复执行：字段已存在会自动跳过，表不存在也会安全跳过。
--
-- 与初始化脚本的区别：
--   * cms_rsky_cn.sql 等 dump 文件含 DROP TABLE，仅用于【空库初始化】，
--     严禁直接导入已有数据的库（否则会清空全部数据）。
--   * 本脚本用于【存量库升级】，可在生产库上放心执行。
--
-- 适用：MySQL 5.7+ / MariaDB
-- 执行：mysql -u用户名 -p 数据库名 < backend/sql/upgrade_safe.sql
-- ============================================================

SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- 辅助存储过程：仅当【表存在且字段不存在】时才新增该字段
-- ------------------------------------------------------------
DROP PROCEDURE IF EXISTS `_cms_add_column`;
DELIMITER $$
CREATE PROCEDURE `_cms_add_column`(
    IN `p_table` VARCHAR(64),
    IN `p_column` VARCHAR(64),
    IN `p_definition` TEXT
)
BEGIN
    IF EXISTS (
        SELECT 1 FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_table
    ) AND NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_table AND COLUMN_NAME = p_column
    ) THEN
        SET @cms_ddl = CONCAT('ALTER TABLE `', p_table, '` ADD COLUMN `', p_column, '` ', p_definition);
        PREPARE cms_stmt FROM @cms_ddl;
        EXECUTE cms_stmt;
        DEALLOCATE PREPARE cms_stmt;
    END IF;
END$$
DELIMITER ;

-- ------------------------------------------------------------
-- 1) api_output_rules：补充字段选择模式（白名单/黑名单）
-- ------------------------------------------------------------
CALL `_cms_add_column`('api_output_rules', 'field_mode',
    "varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'whitelist' COMMENT '字段选择模式 whitelist=白名单 blacklist=黑名单'");

-- ------------------------------------------------------------
-- 2) permission：补充按钮级操作权限字段
-- ------------------------------------------------------------
CALL `_cms_add_column`('permission', 'action',
    "varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'list' COMMENT '操作类型：list/add/edit/delete/config'");
CALL `_cms_add_column`('permission', 'route_pattern',
    "varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '路由匹配模式，如 admin/add'");
CALL `_cms_add_column`('permission', 'module_code',
    "varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '所属模块代码'");

-- ------------------------------------------------------------
-- 3) wechat_menu：补充小程序菜单字段
-- ------------------------------------------------------------
CALL `_cms_add_column`('wechat_menu', 'media_id',
    "varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '素材media_id'");
CALL `_cms_add_column`('wechat_menu', 'appid',
    "varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '小程序appid'");
CALL `_cms_add_column`('wechat_menu', 'pagepath',
    "varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT '小程序页面路径'");

-- ------------------------------------------------------------
-- 清理辅助存储过程
-- ------------------------------------------------------------
DROP PROCEDURE IF EXISTS `_cms_add_column`;