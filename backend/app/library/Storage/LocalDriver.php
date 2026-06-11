<?php

declare(strict_types=1);

namespace app\library\Storage;

use think\facade\Filesystem;

/**
 * 本地磁盘驱动
 *
 * 用途：保留项目原有 `Filesystem::disk('public')` 写入能力，
 *       行为与未重构前 100% 一致（写入 public/storage，URL 走 /storage）。
 *
 * 适用场景：开发环境、单机部署、对带宽/容灾没要求的小型站点。
 */
class LocalDriver implements StorageDriverInterface
{
    public function put(string $localFilePath, string $key): array
    {
        if (!is_file($localFilePath) || !is_readable($localFilePath)) {
            throw new StorageException("本地文件不可读: {$localFilePath}");
        }

        // 拆分 key 为 "目录" 和 "文件名" 两段
        // 例如 "images/20260608/abc.jpg" -> dir="images/20260608", name="abc.jpg"
        $key = ltrim($key, '/');
        $dir = dirname($key);
        $name = basename($key);

        // 通过流写入（更稳，避免一次读取大文件占用内存）
        $stream = fopen($localFilePath, 'rb');
        if ($stream === false) {
            throw new StorageException("无法打开本地文件: {$localFilePath}");
        }

        try {
            // ThinkPHP Filesystem 在 'public' 磁盘下，putFileAs(dir, stream, name)
            // 会把流写入到 public/storage/{dir}/{name}
            $savedPath = Filesystem::disk('public')->putFileAs(
                $dir === '.' ? '' : $dir,
                $stream,
                $name
            );
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        // 兼容 putFileAs 在部分版本下返回含前缀的结果，统一剔除多余斜杠
        $savedKey = ltrim(str_replace('\\', '/', (string) $savedPath), '/');
        // putFileAs 有时会返回带磁盘根前缀的路径，这里统一只保留相对 key
        $prefix = 'storage/';
        if (str_starts_with($savedKey, $prefix)) {
            $savedKey = substr($savedKey, strlen($prefix));
        }

        return [
            'key' => $savedKey,
            'url' => $this->getUrl($savedKey),
        ];
    }

    public function delete(string $key): bool
    {
        $key = ltrim($key, '/');
        try {
            return Filesystem::disk('public')->delete($key);
        } catch (\Throwable $e) {
            // 本地文件不存在视作"已删除"，调用方继续即可
            return true;
        }
    }

    public function getUrl(string $key): string
    {
        $key = ltrim($key, '/');
        $diskUrl = (string) Filesystem::getDiskConfig('public', 'url');
        // 去掉 diskUrl 末尾的 /，去掉 key 开头的 /，再拼
        return rtrim($diskUrl, '/') . '/' . $key;
    }

    public function exists(string $key): bool
    {
        $key = ltrim($key, '/');
        return Filesystem::disk('public')->has($key);
    }
}
