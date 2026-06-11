<?php

declare(strict_types=1);

namespace app\library\Storage;

/**
 * 存储驱动统一接口
 *
 * 目的：让 UploadController 不用关心具体是 local/oss/cos/s3/qiniu 中哪一种，
 * 全部通过这套接口上传 / 删除 / 拼 URL。
 *
 * 设计要点：
 *  - put() 接收本地临时文件路径 + 目标 key，返回 ['key' => ..., 'url' => ...]
 *    其中 url 是**对外可访问**的完整 URL（CDN 域名 / 本地 url 段 / 拼接出来的 endpoint URL）
 *  - key 由调用方生成（统一格式 `{prefix}{date}/{random}.{ext}`），
 *    驱动层不关心命名规范
 *  - 失败抛 StorageException，由调用方捕获并转 API 错误
 */
interface StorageDriverInterface
{
    /**
     * 上传本地文件到存储后端
     *
     * @param string $localFilePath PHP 上传临时文件绝对路径
     * @param string $key           远端 key，例如 "images/20260608/abc.jpg"
     * @return array{key:string,url:string} 远端 key + 完整公网 URL
     * @throws StorageException
     */
    public function put(string $localFilePath, string $key): array;

    /**
     * 删除远端文件
     *
     * @param string $key 远端 key
     * @return bool true=已删除或本来就不存在；false=删除失败
     * @throws StorageException
     */
    public function delete(string $key): bool;

    /**
     * 根据 key 拼出可访问的公网 URL
     */
    public function getUrl(string $key): string;

    /**
     * 检查远端文件是否存在
     */
    public function exists(string $key): bool;
}
