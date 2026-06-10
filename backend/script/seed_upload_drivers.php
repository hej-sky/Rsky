<?php

/**
 * 上传设置配置项初始化脚本（PHP 版 seeder）
 *
 * 与 SQL 迁移脚本 backend/sql/migration_upload_drivers_20260608.sql 功能等价，
 * 优点：不需要登录 MySQL，不需要切换数据库，直接 php 执行即可。
 *
 * 使用方法（在 backend 目录下）：
 *   php script/seed_upload_drivers.php
 *
 * 特性：完全幂等
 *  - 已有 config 记录不会重复插入
 *  - description / type / sort 会被同步为最新版本（向后兼容）
 *  - 管理员已填写的 value（密钥等）**不会被覆盖**（用 getValue 判空 + setValue 写入）
 *
 * 原理：用 Config::getValue 探测每条记录是否存在，存在的跳过 value，
 *        不存在的新建。所有元数据（description/type/sort）走 ensureConfig()。
 */

require __DIR__ . '/../vendor/autoload.php';

use app\model\Config;
use think\facade\Db;

$app = new think\App();
$app->initialize();

echo "=== 上传设置配置项初始化 ===\n\n";

/**
 * 确保某条 config 记录存在并具有期望的 description/type/sort。
 * - 不存在：插入新行（value 用传入的 defaultValue 或空字符串）
 * - 已存在：若 value 为空且提供了 defaultValue，则用 defaultValue 填充；
 *          description/type/sort 总是同步为最新版本
 *
 * 注：默认会跳过已有 value 的记录（避免覆盖管理员已填的密钥）。
 *
 * @param string $group         分组
 * @param string $key           键
 * @param string $description   描述
 * @param string $type          类型 (text|select|number|password)
 * @param int    $sort          排序
 * @param string $defaultValue  默认 value（仅在记录不存在或 value 为空时使用）
 * @return string  'inserted' | 'updated' | 'skipped'
 */
function ensureConfig(
    string $group,
    string $key,
    string $description,
    string $type,
    int $sort,
    string $defaultValue = ''
): string {
    $existing = Config::where('group', $group)->where('key', $key)->find();
    if ($existing) {
        // 已存在：value 留空时填充默认值（仅当 defaultValue 非空），同时同步元数据
        $changed = false;
        if (trim((string) $existing->value) === '' && $defaultValue !== '') {
            $existing->value = $defaultValue;
            $changed = true;
        }
        if ($existing->description !== $description) {
            $existing->description = $description;
            $changed = true;
        }
        if ($existing->type !== $type) {
            $existing->type = $type;
            $changed = true;
        }
        if ((int) $existing->sort !== $sort) {
            $existing->sort = $sort;
            $changed = true;
        }
        if ($changed) {
            $existing->save();
            Config::clearCache();
            return 'updated';
        }
        return 'skipped';
    }
    // 不存在：插入
    Config::create([
        'group'       => $group,
        'key'         => $key,
        'value'       => $defaultValue,
        'description' => $description,
        'type'        => $type,
        'sort'        => $sort,
    ]);
    Config::clearCache();
    return 'inserted';
}

// ============================================================
// 1) 修复已有记录
// ============================================================

$uploadType = Config::where('group', 'cms')->where('key', 'upload_type')->find();
if ($uploadType) {
    $newDesc = '存储驱动: local=本地 / oss=阿里云OSS / cos=腾讯云COS / qiniu=七牛云 / s3=标准S3/飞牛';
    if ($uploadType->description !== $newDesc) {
        $uploadType->description = $newDesc;
        $uploadType->type = 'select';
        $uploadType->save();
        Config::clearCache();
        echo "[updated] upload_type 描述已升级\n";
    } else {
        echo "[skipped] upload_type 描述已是最新\n";
    }
} else {
    echo "[warning] upload_type 不存在，请先执行 sql/init.sql\n";
}

$allowExt = Config::where('group', 'cms')->where('key', 'upload_allow_ext')->find();
if ($allowExt) {
    $safeExt = 'jpg,jpeg,png,gif,bmp,webp';
    if ($allowExt->value !== $safeExt) {
        $allowExt->value = $safeExt;
        $allowExt->description = '允许的文件扩展名（逗号分隔），不含 svg';
        $allowExt->save();
        Config::clearCache();
        echo "[updated] upload_allow_ext: 移除 svg（P0-2 修复）\n";
    } else {
        echo "[skipped] upload_allow_ext 已是安全值\n";
    }
}

// ============================================================
// 2) S3 协议配置（OSS / COS / S3）
// ============================================================

echo "\n--- S3 协议配置 ---\n";

$s3Configs = [
    ['storage_access_key', 'S3 协议 AccessKey（阿里 OSS / 腾讯 COS / 标准 S3 / 飞牛 共用）', 'text',     12, ''],
    ['storage_secret_key', 'S3 协议 SecretKey（同上）',                                       'password', 13, ''],
    ['storage_endpoint',   'S3 协议 Endpoint；阿里/腾讯/飞牛 必填，标准 AWS 留空',            'text',     14, ''],
    ['storage_region',     'S3 协议 Region；标准 AWS 必填',                                   'text',     15, ''],
    ['storage_bucket',     'S3 协议 Bucket / 存储桶名称',                                     'text',     16, ''],
    ['storage_cdn_domain', 'S3 协议 CDN 加速域名（选填，配置后 URL 优先使用此域名）',         'text',     17, ''],
    ['storage_prefix',     'S3 协议 路径前缀（默认 images/，按天分目录）',                   'text',     18, 'images/'],
];

foreach ($s3Configs as [$key, $desc, $type, $sort, $default]) {
    $result = ensureConfig('cms', $key, $desc, $type, $sort, $default);
    echo "[{$result}] storage.{$key}\n";
}

// ============================================================
// 3) 七牛云配置
// ============================================================

echo "\n--- 七牛云配置 ---\n";

$qiniuConfigs = [
    ['qiniu_access_key', '七牛云 AccessKey',                                                                  'text',     19, ''],
    ['qiniu_secret_key', '七牛云 SecretKey',                                                                  'password', 20, ''],
    ['qiniu_bucket',     '七牛云 存储桶名称',                                                                 'text',     21, ''],
    ['qiniu_region',     '七牛云 区域代号: z0=华东 / z1=华北 / z2=华南 / na0=北美 / as0=东南亚',              'select',   22, 'z0'],
    ['qiniu_cdn_domain', '七牛云 CDN 加速域名（必填，否则无法生成可访问 URL）',                              'text',     23, ''],
    ['qiniu_prefix',     '七牛云 路径前缀（默认 images/）',                                                    'text',     24, 'images/'],
];

foreach ($qiniuConfigs as [$key, $desc, $type, $sort, $default]) {
    $result = ensureConfig('cms', $key, $desc, $type, $sort, $default);
    echo "[{$result}] qiniu.{$key}\n";
}

// ============================================================
// 4) 验证：列出 cms 组全部配置
// ============================================================

echo "\n=== 当前 cms 组配置一览 ===\n";
$rows = Db::name('config')->where('group', 'cms')->order('sort asc, id asc')->select();
printf("%-4s %-22s %-30s %-10s %-5s %s\n", 'ID', 'KEY', 'VALUE (前 28 字符)', 'TYPE', 'SORT', 'DESCRIPTION');
echo str_repeat('-', 120) . "\n";
foreach ($rows as $row) {
    $value = mb_substr((string) $row['value'], 0, 28);
    printf("%-4d %-22s %-30s %-10s %-5d %s\n",
        $row['id'],
        $row['key'],
        $value ?: '(空)',
        $row['type'],
        $row['sort'],
        mb_substr((string) $row['description'], 0, 50)
    );
}

echo "\n=== 初始化完成 ===\n";
echo "下一步：到「系统配置 → 上传设置」切换 driver 并填写对应配置。\n";
