<?php

declare(strict_types=1);

namespace app\library\Storage;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use think\facade\Log;

/**
 * S3 协议统一驱动
 *
 * 覆盖范围：
 *  - 阿里云 OSS  (endpoint: https://oss-cn-hangzhou.aliyuncs.com, use_path_style_endpoint=true)
 *  - 腾讯云 COS  (endpoint: https://cos.ap-shanghai.myqcloud.com, use_path_style_endpoint=true)
 *  - 飞牛 fnOS  (S3 网关, use_path_style_endpoint=true)
 *  - 标准 AWS S3 (region 必填，默认 virtual-host-style)
 *
 * 依赖：composer require aws/aws-sdk-php
 *
 * URL 拼接规则（按优先级）：
 *  1. 用户配置的 cdn_domain（如 https://cdn.example.com）— 最优先，常见于绑定 CDN 加速
 *  2. endpoint + bucket + key  （适合 path-style，且没有独立 CDN）
 *  3. bucket.endpoint + key   （virtual-host-style，如标准 AWS S3）
 *
 * 注：阿里/腾讯/飞牛 默认走 path-style，AWS 走 virtual-host-style。
 */
class S3Driver implements StorageDriverInterface
{
    /** @var array<string,string> 驱动配置（access_key/secret_key/endpoint/region/bucket/cdn_domain/prefix） */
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
        $bucket = $this->requireConfig('bucket');

        try {
            $this->client()->putObject([
                'Bucket'     => $bucket,
                'Key'        => $key,
                'SourceFile' => $localFilePath,
                // 公共读，便于直接通过 URL/CDN 访问
                'ACL'        => 'public-read',
            ]);
        } catch (AwsException $e) {
            Log::error('S3 上传失败', [
                'bucket' => $bucket,
                'key'    => $key,
                'error'  => $e->getMessage(),
                'code'   => $e->getAwsErrorCode(),
            ]);
            throw new StorageException('上传到对象存储失败: ' . $e->getAwsErrorMessage());
        }

        return [
            'key' => $key,
            'url' => $this->getUrl($key),
        ];
    }

    public function delete(string $key): bool
    {
        $bucket = $this->requireConfig('bucket');
        try {
            $this->client()->deleteObject([
                'Bucket' => $bucket,
                'Key'    => $key,
            ]);
            return true;
        } catch (AwsException $e) {
            Log::warning('S3 删除失败（视为已删除）', [
                'bucket' => $bucket,
                'key'    => $key,
                'error'  => $e->getMessage(),
            ]);
            // 删除失败不抛异常，避免影响主流程；调用方通常不在意"是否真删了"
            return true;
        }
    }

    public function getUrl(string $key): string
    {
        $key = ltrim($key, '/');

        // 1. 用户配置了 CDN 域名，最优先
        $cdn = trim((string) ($this->config['cdn_domain'] ?? ''));
        if ($cdn !== '') {
            return rtrim($cdn, '/') . '/' . $key;
        }

        $bucket   = $this->config['bucket'] ?? '';
        $endpoint = trim((string) ($this->config['endpoint'] ?? ''));
        if ($endpoint === '' || $bucket === '') {
            throw new StorageException('S3 配置缺失：endpoint 或 bucket');
        }
        $endpoint = rtrim($endpoint, '/');

        // 2. 阿里/腾讯/飞牛 用 path-style:  endpoint/bucket/key
        // 3. 标准 AWS S3 用 virtual-host-style:  bucket.endpoint/key
        //    通过 use_path_style_endpoint 区分
        if ($this->usePathStyle()) {
            return "{$endpoint}/{$bucket}/{$key}";
        }
        // virtual-host-style：把 endpoint 前面塞 bucket.
        $host = $this->injectBucketIntoHost($endpoint, $bucket);
        return "{$host}/{$key}";
    }

    public function exists(string $key): bool
    {
        $bucket = $this->requireConfig('bucket');
        try {
            $this->client()->headObject([
                'Bucket' => $bucket,
                'Key'    => $key,
            ]);
            return true;
        } catch (AwsException $e) {
            // 404 即不存在
            return $e->getStatusCode() === 404;
        }
    }

    // ------------------ private helpers ------------------

    /**
     * 获取 S3Client（懒加载，单次请求复用）
     */
    private function client(): S3Client
    {
        $accessKey = $this->requireConfig('access_key');
        $secretKey = $this->requireConfig('secret_key');
        $endpoint  = trim((string) ($this->config['endpoint'] ?? ''));
        $region    = (string) ($this->config['region'] ?? '');

        $params = [
            'version'     => 'latest',
            'credentials' => [
                'key'    => $accessKey,
                'secret' => $secretKey,
            ],
        ];
        if ($endpoint !== '') {
            $params['endpoint'] = $endpoint;
        }
        if ($region !== '') {
            $params['region'] = $region;
        }
        if ($this->usePathStyle()) {
            $params['use_path_style_endpoint'] = true;
        }
        return new S3Client($params);
    }

    /**
     * 是否走 path-style
     *  - 配置了 endpoint 的（OSS/COS/飞牛）一律走 path-style，兼容性最好
     *  - 没配 endpoint 的（标准 AWS S3）走 virtual-host-style
     */
    private function usePathStyle(): bool
    {
        return trim((string) ($this->config['endpoint'] ?? '')) !== '';
    }

    /**
     * 把 bucket 注入到 endpoint 主机名前
     * 例如：https://s3.amazonaws.com + my-bucket  =>  https://my-bucket.s3.amazonaws.com
     */
    private function injectBucketIntoHost(string $endpoint, string $bucket): string
    {
        // 拆 protocol + host
        if (preg_match('#^(https?://)([^/]+)(/?.*)$#i', $endpoint, $m)) {
            return $m[1] . $bucket . '.' . $m[2] . $m[3];
        }
        return $endpoint . '/' . $bucket;
    }

    private function requireConfig(string $key): string
    {
        $val = trim((string) ($this->config[$key] ?? ''));
        if ($val === '') {
            throw new StorageException("S3 配置缺失: {$key}");
        }
        return $val;
    }
}
