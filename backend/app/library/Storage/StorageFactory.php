<?php

declare(strict_types=1);

namespace app\library\Storage;

use app\model\Config;

/**
 * 存储驱动工厂
 *
 * 根据 cms 配置组中的 upload_type 字段返回对应的存储驱动实例。
 *
 * 配置 key 约定（cms 组）：
 *  - upload_type              : 'local' | 'oss' | 'cos' | 'qiniu' | 's3'
 *  - storage_access_key       : S3 协议通用 AccessKey
 *  - storage_secret_key       : S3 协议通用 SecretKey
 *  - storage_endpoint         : S3 协议 endpoint（OSS/COS/飞牛必填，AWS 选填）
 *  - storage_region           : AWS 必填，其他 S3 选填
 *  - storage_bucket           : S3 协议 bucket
 *  - storage_cdn_domain       : 选填，CDN 域名（最高优先级）
 *  - storage_prefix           : 选填，路径前缀，默认 'images/'
 *  - qiniu_access_key         : 七牛 AccessKey
 *  - qiniu_secret_key         : 七牛 SecretKey
 *  - qiniu_bucket             : 七牛存储桶
 *  - qiniu_region             : 七牛区域代号：z0/z1/z2/na0/as0
 *  - qiniu_cdn_domain         : 七牛 CDN 域名（必填，否则无法生成 URL）
 *  - qiniu_prefix             : 七牛路径前缀，默认 'images/'
 *
 * 使用方式：
 *   $driver = StorageFactory::create();
 *   $result = $driver->put($tmpPath, 'images/20260608/abc.jpg');
 *
 * 也支持显式指定类型（用于测试 / 多存储场景）：
 *   $driver = StorageFactory::create('qiniu');
 */
class StorageFactory
{
    /** 驱动类型常量 */
    public const TYPE_LOCAL  = 'local';
    public const TYPE_OSS    = 'oss';
    public const TYPE_COS    = 'cos';
    public const TYPE_QINIU  = 'qiniu';
    public const TYPE_S3     = 's3';

    /** 一次请求内 driver 单例缓存，避免重复构造 */
    private static array $instanceCache = [];

    /**
     * 创建存储驱动实例
     *
     * @param string|null $type 显式指定驱动类型；null=从配置读取
     * @return StorageDriverInterface
     * @throws StorageException 配置缺失或驱动未安装
     */
    public static function create(?string $type = null): StorageDriverInterface
    {
        $type = $type ?? self::detectType();

        $cacheKey = $type . ':' . self::configFingerprint();
        if (isset(self::$instanceCache[$cacheKey])) {
            return self::$instanceCache[$cacheKey];
        }

        $driver = match ($type) {
            self::TYPE_LOCAL => new LocalDriver([]),
            self::TYPE_OSS, self::TYPE_COS, self::TYPE_S3 => new S3Driver(self::loadS3Config()),
            self::TYPE_QINIU => new QiniuDriver(self::loadQiniuConfig()),
            default => throw new StorageException("未知的存储驱动类型: {$type}"),
        };

        return self::$instanceCache[$cacheKey] = $driver;
    }

    /**
     * 读取驱动类型，缺省回退 local
     */
    public static function detectType(): string
    {
        $val = Config::getValue('upload_type', self::TYPE_LOCAL);
        return is_string($val) && $val !== '' ? $val : self::TYPE_LOCAL;
    }

    /**
     * 加载 S3 协议驱动的配置（OSS/COS/S3 共用）
     */
    public static function loadS3Config(): array
    {
        $values = Config::getValues([
            'storage_access_key',
            'storage_secret_key',
            'storage_endpoint',
            'storage_region',
            'storage_bucket',
            'storage_cdn_domain',
            'storage_prefix',
        ]);
        return [
            'access_key' => (string) ($values['storage_access_key'] ?? ''),
            'secret_key' => (string) ($values['storage_secret_key'] ?? ''),
            'endpoint'   => (string) ($values['storage_endpoint'] ?? ''),
            'region'     => (string) ($values['storage_region'] ?? ''),
            'bucket'     => (string) ($values['storage_bucket'] ?? ''),
            'cdn_domain' => (string) ($values['storage_cdn_domain'] ?? ''),
            'prefix'     => (string) ($values['storage_prefix'] ?? 'images/'),
        ];
    }

    /**
     * 当前激活驱动的路径前缀（用于控制器生成 key）
     * - 缺省回退 'images/'
     * - 阿里/腾讯/S3 读 storage_prefix
     * - 七牛读 qiniu_prefix
     * - 本地固定 'images/'
     */
    public static function getPrefix(): string
    {
        $type = self::detectType();
        $prefix = '';
        if (in_array($type, [self::TYPE_OSS, self::TYPE_COS, self::TYPE_S3], true)) {
            $prefix = (string) (self::loadS3Config()['prefix'] ?? '');
        } elseif ($type === self::TYPE_QINIU) {
            $prefix = (string) (self::loadQiniuConfig()['prefix'] ?? '');
        }
        $prefix = trim($prefix);
        if ($prefix === '') {
            $prefix = 'images/';
        }
        // 统一末尾带 /
        return rtrim($prefix, '/') . '/';
    }

    /**
     * 加载七牛驱动的配置
     */
    public static function loadQiniuConfig(): array
    {
        $values = Config::getValues([
            'qiniu_access_key',
            'qiniu_secret_key',
            'qiniu_bucket',
            'qiniu_region',
            'qiniu_cdn_domain',
            'qiniu_prefix',
        ]);
        return [
            'access_key' => (string) ($values['qiniu_access_key'] ?? ''),
            'secret_key' => (string) ($values['qiniu_secret_key'] ?? ''),
            'bucket'     => (string) ($values['qiniu_bucket'] ?? ''),
            'region'     => (string) ($values['qiniu_region'] ?? 'z0'),
            'cdn_domain' => (string) ($values['qiniu_cdn_domain'] ?? ''),
            'prefix'     => (string) ($values['qiniu_prefix'] ?? 'images/'),
        ];
    }

    /**
     * 生成一次请求内的配置指纹（用于 instanceCache 区分）
     * 同一请求内 config 不会变，所以简单 md5 即可
     */
    private static function configFingerprint(): string
    {
        return md5(serialize(self::loadS3Config() + self::loadQiniuConfig()));
    }

    /**
     * 测试 / 特殊场景：清除单例缓存
     */
    public static function flush(): void
    {
        self::$instanceCache = [];
    }
}
