<?php

declare(strict_types=1);

namespace app\library\Storage;

use Qiniu\Auth;
use Qiniu\Storage\BucketManager;
use Qiniu\Storage\UploadManager;
use Qiniu\Zone;
use think\facade\Log;

/**
 * 七牛云存储驱动
 *
 * 用途：把 PHP 接收到的临时文件 PUT 到七牛对象存储，URL 通过 CDN 域名对外暴露。
 *
 * 依赖：composer require qiniu/php-sdk
 *
 * 区域映射（区域代号 -> 七牛 SDK Zone）：
 *  - z0  华东
 *  - z1  华北
 *  - z2  华南
 *  - na0 北美
 *  - as0 东南亚
 *
 * URL 拼接：必须配置 qiniu_cdn_domain（如 http://cdn.example.com），
 *          否则无法拼出可访问的 URL。
 */
class QiniuDriver implements StorageDriverInterface
{
    /** @var array<string,string> */
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function put(string $localFilePath, string $key): array
    {
        if (!is_file($localFilePath) || !is_readable($localFilePath)) {
            throw new StorageException("本地文件不可读: {$localFilePath}");
        }

        $accessKey = $this->requireConfig('access_key');
        $secretKey = $this->requireConfig('secret_key');
        $bucket    = $this->requireConfig('bucket');

        try {
            $auth      = new Auth($accessKey, $secretKey);
            // 简单上传策略：限定 bucket + 1 小时过期
            $policy    = [
                'scope'      => $bucket,
                'deadline'   => time() + 3600,
                'returnBody' => '{"key":"$(key)","hash":"$(etag)","fsize":$(fsize)}',
            ];
            $token     = $auth->uploadToken($bucket, null, 3600, $policy);
            $zone      = $this->resolveZone();
            $uploadMgr = new UploadManager($zone);

            // 第三个参数 false=不用「覆盖上传」语义
            // 第四个参数 ''=无额外变量
            list($ret, $err) = $uploadMgr->putFile($token, $key, $localFilePath);
        } catch (\Throwable $e) {
            Log::error('七牛驱动异常', [
                'bucket' => $bucket,
                'key'    => $key,
                'error'  => $e->getMessage(),
            ]);
            throw new StorageException('七牛上传失败: ' . $e->getMessage());
        }

        if ($err !== null) {
            Log::error('七牛上传返回错误', [
                'bucket' => $bucket,
                'key'    => $key,
                'error'  => $err->message(),
                'code'   => $err->code(),
            ]);
            throw new StorageException('七牛上传失败: ' . $err->message());
        }

        return [
            'key' => $key,
            'url' => $this->getUrl($key),
        ];
    }

    public function delete(string $key): bool
    {
        $accessKey = $this->requireConfig('access_key');
        $secretKey = $this->requireConfig('secret_key');
        $bucket    = $this->requireConfig('bucket');

        try {
            $auth       = new Auth($accessKey, $secretKey);
            $bucketMgr  = new BucketManager($auth);
            $err        = $bucketMgr->delete($bucket, $key);
        } catch (\Throwable $e) {
            Log::warning('七牛删除失败（视为已删除）', [
                'bucket' => $bucket,
                'key'    => $key,
                'error'  => $e->getMessage(),
            ]);
            return true;
        }

        if ($err !== null) {
            // 七牛的 612 表示资源不存在，视为已删除
            if ($err->code() === 612) {
                return true;
            }
            Log::warning('七牛删除失败（视为已删除）', [
                'bucket' => $bucket,
                'key'    => $key,
                'code'   => $err->code(),
                'error'  => $err->message(),
            ]);
        }
        return true;
    }

    public function getUrl(string $key): string
    {
        $key = ltrim($key, '/');
        $cdn = trim((string) ($this->config['cdn_domain'] ?? ''));
        if ($cdn === '') {
            throw new StorageException('七牛配置缺失：qiniu_cdn_domain（用于拼访问 URL）');
        }
        return rtrim($cdn, '/') . '/' . $key;
    }

    public function exists(string $key): bool
    {
        $accessKey = $this->requireConfig('access_key');
        $secretKey = $this->requireConfig('secret_key');
        $bucket    = $this->requireConfig('bucket');

        try {
            $auth      = new Auth($accessKey, $secretKey);
            $bucketMgr = new BucketManager($auth);
            list($ret, $err) = $bucketMgr->stat($bucket, $key);
            if ($err === null) {
                return true;
            }
            // 612 = 资源不存在
            return $err->code() === 612 ? false : true;
        } catch (\Throwable $e) {
            Log::warning('七牛 exists 检查失败', [
                'bucket' => $bucket,
                'key'    => $key,
                'error'  => $e->getMessage(),
            ]);
            return false;
        }
    }

    // ------------------ private helpers ------------------

    /**
     * 把区域代号转成七牛 SDK 的 Zone 对象
     * 七牛 SDK 8.x 用 Zone::zone0() 静态工厂；7.x 用 Zone::Z0_xxx()
     * 优先静态工厂，回退到旧 API，避免版本不兼容
     */
    private function resolveZone(): ?Zone
    {
        $region = (string) ($this->config['region'] ?? 'z0');
        // 8.x 风格（qiniu/php-sdk 8+ 用 Zone::zone0() / zoneHuabei()）
        if (class_exists(Zone::class)) {
            $factoryMap = [
                'z0'  => ['zone0',     'zoneHuadong'],
                'z1'  => ['zone1',     'zoneHuabei'],
                'z2'  => ['zone2',     'zoneHuanan'],
                'na0' => ['zoneNa0',   'zoneBeimei'],
                'as0' => ['zoneAs0',   'zoneXinjiapo'],
            ];
            if (isset($factoryMap[$region])) {
                foreach ($factoryMap[$region] as $method) {
                    if (method_exists(Zone::class, $method)) {
                        return Zone::$method();
                    }
                }
            }
        }
        // 不传 zone 时，七牛 SDK 内部会自动从 token 推断
        return null;
    }

    private function requireConfig(string $key): string
    {
        $val = trim((string) ($this->config[$key] ?? ''));
        if ($val === '') {
            throw new StorageException("七牛配置缺失: {$key}");
        }
        return $val;
    }
}
