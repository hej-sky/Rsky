-- =============================================================
-- 上传设置迁移脚本
-- 目的：初始化 upload_type 字段 + 五个驱动的配置项 + frontend_domain
-- 适用：rsky-cms backend (ThinkPHP 8 + MySQL 5.7+)
-- 创建：2026-06-08
-- 用法：在 MySQL 客户端执行（已选好目标库）
--   mysql -uroot -p cms_rsky_cn < migration_upload_drivers_20260608.sql
--
-- 特性：完全幂等（可多次执行）
--  - INSERT ... ON DUPLICATE KEY UPDATE：基于 (group, key) 唯一索引
--  - 已有记录不会重复插入，只会更新 description/sort
--  - 上传类型字段描述同步更新
-- =============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. 修复已有记录的描述
-- ============================================================

-- upload_type 描述升级：明确 5 个可选值
UPDATE `config`
   SET `description` = '存储驱动: local=本地 / oss=阿里云OSS / cos=腾讯云COS / qiniu=七牛云 / s3=标准S3/飞牛',
       `type`        = 'select'
 WHERE `group` = 'cms' AND `key` = 'upload_type';

-- upload_allow_ext 修复 P0-2: 移除 svg（SVG 可包含 XSS payload）
UPDATE `config`
   SET `value`       = 'jpg,jpeg,png,gif,bmp,webp',
       `description` = '允许的文件扩展名（逗号分隔），不含 svg'
 WHERE `group` = 'cms' AND `key` = 'upload_allow_ext';

-- ============================================================
-- 2. 新增 S3 协议配置（OSS / COS / 标准 S3 共用）
-- ============================================================

INSERT INTO `config` (`group`, `key`, `value`, `description`, `type`, `sort`) VALUES
('cms', 'storage_access_key', '', 'S3 协议 AccessKey（阿里 OSS / 腾讯 COS / 标准 S3 / 飞牛 共用）', 'text', 12),
('cms', 'storage_secret_key', '', 'S3 协议 SecretKey（同上）', 'password', 13),
('cms', 'storage_endpoint',   '', 'S3 协议 Endpoint；阿里/腾讯/飞牛 必填（如 https://oss-cn-hangzhou.aliyuncs.com），标准 AWS 留空', 'text', 14),
('cms', 'storage_region',     '', 'S3 协议 Region；标准 AWS 必填（如 us-east-1），其他可选', 'text', 15),
('cms', 'storage_bucket',     '', 'S3 协议 Bucket / 存储桶名称', 'text', 16),
('cms', 'storage_cdn_domain', '', 'S3 协议 CDN 加速域名（选填，配置后 URL 优先使用此域名）', 'text', 17),
('cms', 'storage_prefix',     'images/', 'S3 协议 路径前缀（默认 images/，按天分目录）', 'text', 18)
ON DUPLICATE KEY UPDATE
    `description` = VALUES(`description`),
    `type`        = VALUES(`type`),
    `sort`        = VALUES(`sort`);
-- 注意：value 字段不被 ON DUPLICATE KEY UPDATE 覆盖，保留管理员已配置的密钥

-- ============================================================
-- 3. 新增七牛云配置
-- ============================================================

INSERT INTO `config` (`group`, `key`, `value`, `description`, `type`, `sort`) VALUES
('cms', 'qiniu_access_key', '', '七牛云 AccessKey',  'text',     19),
('cms', 'qiniu_secret_key', '', '七牛云 SecretKey',  'password', 20),
('cms', 'qiniu_bucket',     '', '七牛云 存储桶名称', 'text',     21),
('cms', 'qiniu_region',     'z0', '七牛云 区域代号: z0=华东 / z1=华北 / z2=华南 / na0=北美 / as0=东南亚', 'select', 22),
('cms', 'qiniu_cdn_domain', '', '七牛云 CDN 加速域名（必填，否则无法生成可访问 URL）', 'text', 23),
('cms', 'qiniu_prefix',     'images/', '七牛云 路径前缀（默认 images/）', 'text', 24)
ON DUPLICATE KEY UPDATE
    `description` = VALUES(`description`),
    `type`        = VALUES(`type`),
    `sort`        = VALUES(`sort`);

-- ============================================================
-- 4. 验证：列出 cms 组的全部配置
-- ============================================================

SELECT `id`, `key`, LEFT(`value`, 30) AS value_preview, `type`, `sort`, `description`
  FROM `config`
 WHERE `group` = 'cms'
 ORDER BY `sort` ASC, `id` ASC;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- 执行完后预期：
--   - upload_type 描述更新为 5 个驱动选项
--   - upload_allow_ext 移除 svg
--   - storage_* 新增 7 条记录（id 自增，sort 12-18）
--   - qiniu_*  新增 6 条记录（sort 19-24）
--   - 所有 value 留空，等待管理员在 /config/list 页填写
-- =============================================================
