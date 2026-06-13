-- ============================================================
-- RskyCMS 权限初始化修复脚本
-- 执行时间：2026-06-12
-- 说明：修复权限迁移后角色缺少按钮权限的问题
-- ============================================================

SET NAMES utf8mb4;

-- ============================================================
-- 1. 更新超级管理员角色（ID=1），分配所有权限
-- ============================================================

-- 获取所有权限ID并分配给超级管理员
UPDATE `role` 
SET `permission_ids` = (
    SELECT GROUP_CONCAT(DISTINCT id ORDER BY id SEPARATOR ',')
    FROM (
        SELECT id FROM `permission` WHERE status = 1
        UNION
        SELECT id FROM `menu` WHERE status = 1
    ) AS all_ids
)
WHERE `id` = 1 OR `name` LIKE '%超级%';

-- ============================================================
-- 2. 更新其他角色，分配所有菜单权限（不含按钮权限）
-- 注意：如果需要给其他角色也分配按钮权限，请手动在后台配置
-- ============================================================

-- 为其他角色分配菜单权限（parent_id=0 的菜单及其子菜单）
UPDATE `role` r
SET r.`permission_ids` = (
    SELECT GROUP_CONCAT(DISTINCT id ORDER BY id SEPARATOR ',')
    FROM (
        SELECT m.id FROM `menu` m WHERE m.status = 1
    ) AS menu_ids
)
WHERE r.`id` != 1 
  AND r.`name` NOT LIKE '%超级%'
  AND r.`permission_ids` IS NOT NULL
  AND r.`permission_ids` != '';

-- ============================================================
-- 3. 验证结果
-- ============================================================

-- 查看角色权限配置
SELECT 
    r.id,
    r.name,
    CASE 
        WHEN r.permission_ids = '*' THEN '所有权限 (*)'
        WHEN LENGTH(r.permission_ids) > 100 THEN CONCAT('已分配 ', (LENGTH(r.permission_ids) - LENGTH(REPLACE(r.permission_ids, ',', '')) + 1), ' 个权限')
        ELSE CONCAT('权限ID: ', r.permission_ids)
    END AS permission_info
FROM `role` r
ORDER BY r.id;

-- 查看权限统计
SELECT 
    type,
    COUNT(*) as count
FROM `permission`
WHERE status = 1
GROUP BY type;
