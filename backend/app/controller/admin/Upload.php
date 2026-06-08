<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\library\Storage\StorageException;
use app\library\Storage\StorageFactory;
use think\facade\Log;

/**
 * 文件上传控制器
 *
 * 修复 P0-2: 使用 finfo 真实探测 MIME 类型，不依赖客户端声明
 * 修复 P0-2: 禁止 SVG 上传（SVG 可包含 XSS payload，难以完全净化）
 * 修复 P2: 使用 random_bytes 生成文件名，避免 microtime 可预测
 * 修复: 完善错误日志记录
 *
 * 重构：上传落盘改为通过 StorageFactory 统一抽象，支持 local/oss/cos/qiniu/s3。
 *       文件安全校验（白名单 MIME、扩展名校验、getimagesize 真实图片探测、SVG 黑名单）
 *       完整保留在控制器层，驱动层只负责搬运文件，不参与安全决策。
 */
class Upload extends BaseController
{
    /**
     * 允许的真实 MIME 类型（基于 finfo 探测结果）
     * 修复 P0-2: 白名单而非黑名单，更安全
     */
    protected array $allowedRealMimes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/bmp',
        'image/webp',
    ];

    /**
     * 扩展名到 MIME 的映射
     */
    protected array $extToMime = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'bmp'  => 'image/bmp',
        'webp' => 'image/webp',
    ];

    /**
     * 单张图片上传
     */
    public function image()
    {
        $file = request()->file('file');
        if (!$file) {
            $file = request()->file('image');
        }
        if (!$file) {
            return $this->error('请选择要上传的图片');
        }

        // 安全校验（白名单 + 真实 MIME + 真实图片 + SVG 黑名单）
        $check = $this->validateImageFile($file);
        if ($check !== true) {
            return $this->error($check);
        }

        $ext        = strtolower($file->getOriginalExtension());
        $tmpPath    = $file->getPathname();
        $key        = $this->generateKey($ext);

        try {
            $driver = StorageFactory::create();
            $result = $driver->put($tmpPath, $key);

            return $this->success([
                'url'      => $result['url'],
                'path'     => $result['key'],
                'filename' => $file->getOriginalName(),
                'size'     => $file->getSize(),
                'ext'      => $ext,
                'driver'   => StorageFactory::detectType(),
            ], '上传成功');
        } catch (StorageException $e) {
            Log::error('Upload: 存储后端失败', [
                'driver' => StorageFactory::detectType(),
                'error'  => $e->getMessage(),
                'key'    => $key,
            ]);
            return $this->error('上传失败：' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Upload: 上传失败', ['error' => $e->getMessage()]);
            return $this->error('上传失败，请稍后重试');
        }
    }

    /**
     * 批量图片上传
     */
    public function images()
    {
        $files = request()->file('files');
        if (empty($files) || !is_array($files)) {
            return $this->error('请选择要上传的图片');
        }

        $results = [];
        $errors  = [];

        foreach ($files as $key => $file) {
            if (!$file || !$file->isValid()) {
                $errors[] = "第 " . ($key + 1) . " 个文件无效";
                continue;
            }

            $check = $this->validateImageFile($file, $key);
            if ($check !== true) {
                $errors[] = $check;
                continue;
            }

            $ext     = strtolower($file->getOriginalExtension());
            $tmpPath = $file->getPathname();
            $objectKey = $this->generateKey($ext);

            try {
                $driver = StorageFactory::create();
                $result = $driver->put($tmpPath, $objectKey);
                $results[] = [
                    'url'      => $result['url'],
                    'path'     => $result['key'],
                    'filename' => $file->getOriginalName(),
                    'size'     => @filesize($tmpPath) ?: 0,
                    'ext'      => $ext,
                ];
            } catch (StorageException $e) {
                Log::error('Upload: 批量上传存储失败', [
                    'index'  => $key,
                    'driver' => StorageFactory::detectType(),
                    'error'  => $e->getMessage(),
                ]);
                $errors[] = "第 " . ($key + 1) . " 个文件上传失败：" . $e->getMessage();
            } catch (\Exception $e) {
                Log::error('Upload: 批量上传失败', ['index' => $key, 'error' => $e->getMessage()]);
                $errors[] = "第 " . ($key + 1) . " 个文件上传失败";
            }
        }

        if (empty($results) && !empty($errors)) {
            return $this->error(implode('; ', $errors));
        }

        return $this->success([
            'success' => $results,
            'errors'  => $errors,
            'total'   => count($results),
            'failed'  => count($errors),
            'driver'  => StorageFactory::detectType(),
        ], '上传完成');
    }

    /**
     * 对一个上传文件做完整的安全校验
     *
     * 返回 true 表示通过；返回 string 表示错误信息（直接给前端展示）。
     * 校验项：临时文件可读、文件大小、扩展名白名单、finfo 真实 MIME、
     *        扩展名与 MIME 一致、getimagesize 真实图片、SVG 黑名单。
     *
     * @param mixed $file ThinkPHP UploadedFile
     * @param int   $index 批量场景下文件序号，错误信息中携带
     */
    protected function validateImageFile($file, int $index = -1): bool|string
    {
        $prefix = $index >= 0 ? "第 " . ($index + 1) . " 个文件" : "文件";

        $tmpPath = $file->getPathname();
        if (!is_file($tmpPath) || !is_readable($tmpPath)) {
            Log::error('Upload: 临时文件不可访问', [
                'tmp_path' => $tmpPath,
                'upload_tmp_dir' => ini_get('upload_tmp_dir'),
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
                'filename' => $file->getOriginalName(),
                'error' => $file->getError(),
            ]);
            $hint = $this->explainUploadError($file->getError());
            return $prefix . ($hint ?: '临时文件丢失，请重试或检查 PHP 上传配置（upload_tmp_dir/upload_max_filesize）');
        }

        $maxSize = (int) env('UPLOAD_MAX_SIZE', 10485760);
        $allowTypes = array_map('trim', explode(',', env('UPLOAD_ALLOW_TYPES', 'jpg,jpeg,png,gif,bmp,webp')));

        // 修复 P0-2: 禁止 SVG 上传
        if (in_array('svg', $allowTypes, true)) {
            $allowTypes = array_filter($allowTypes, fn($t) => $t !== 'svg');
            if ($index < 0) {
                Log::warning('Upload: SVG 上传已被禁用（安全风险）');
            }
        }

        $fileSize = @filesize($tmpPath);
        if ($fileSize === false) {
            Log::error('Upload: 获取文件大小失败', ['tmp_path' => $tmpPath]);
            return $prefix . '获取文件大小失败，请重试';
        }
        if ($fileSize > $maxSize) {
            return $prefix . '大小超过限制，最大允许 ' . round($maxSize / 1048576, 2) . ' MB';
        }

        $ext = strtolower($file->getOriginalExtension());
        if (!in_array($ext, $allowTypes, true)) {
            return $prefix . '类型不支持，仅允许: ' . implode(', ', $allowTypes);
        }

        // 修复 P0-2: 真实 MIME 探测（不信任客户端声明）
        $realMime = $this->detectRealMime($tmpPath);
        if (!in_array($realMime, $this->allowedRealMimes, true)) {
            Log::warning('Upload: 文件实际 MIME 类型不被允许', [
                'claimed_ext' => $ext,
                'real_mime'    => $realMime,
                'filename'     => $file->getOriginalName(),
            ]);
            return $prefix . '实际类型不被允许，仅支持图片文件';
        }

        // 扩展名与真实 MIME 必须一致
        if (isset($this->extToMime[$ext]) && $this->extToMime[$ext] !== $realMime) {
            return $prefix . '扩展名与实际内容不匹配';
        }

        // getimagesize 确认是真实图片
        $imageInfo = @getimagesize($tmpPath);
        if ($imageInfo === false) {
            return $prefix . '不是有效的图片';
        }

        return true;
    }

    /**
     * 生成远端 key：{prefix}{date}/{random}.{ext}
     * - prefix 来自 StorageFactory::getPrefix()（cms 配置中可改）
     * - date 格式 Ymd，按天分目录，便于 CDN 缓存预热 / 备份
     * - random 16 hex chars（random_bytes），不可预测
     */
    protected function generateKey(string $ext): string
    {
        $randomName = bin2hex(random_bytes(16));
        return StorageFactory::getPrefix() . date('Ymd') . '/' . $randomName . '.' . $ext;
    }

    /**
     * 使用 finfo 真实探测文件的 MIME 类型
     * 修复 P0-2: 不依赖客户端声明的 MIME，而是从文件内容真实读取
     */
    protected function detectRealMime(string $filePath): string
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            return 'unknown';
        }
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $filePath);
            finfo_close($finfo);
            if ($mime !== false) {
                return $mime;
            }
        }
        if (function_exists('mime_content_type')) {
            $mime = mime_content_type($filePath);
            if ($mime !== false) {
                return $mime;
            }
        }
        return 'unknown';
    }

    /**
     * 把 PHP 上传错误码翻译成中文提示
     *
     * UPLOAD_ERR_* 错误码常量：
     *  - 0 UPLOAD_ERR_OK         成功
     *  - 1 UPLOAD_ERR_INI_SIZE   超过 upload_max_filesize
     *  - 2 UPLOAD_ERR_FORM_SIZE  超过表单 MAX_FILE_SIZE
     *  - 3 UPLOAD_ERR_PARTIAL    只有部分被上传
     *  - 4 UPLOAD_ERR_NO_FILE    没有文件被上传
     *  - 6 UPLOAD_ERR_NO_TMP_DIR 缺少临时文件夹
     *  - 7 UPLOAD_ERR_CANT_WRITE 写入磁盘失败
     *  - 8 UPLOAD_ERR_EXTENSION  PHP 扩展终止了上传
     */
    protected function explainUploadError(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE   => '文件超过 PHP upload_max_filesize 限制（当前: ' . ini_get('upload_max_filesize') . '）',
            UPLOAD_ERR_FORM_SIZE  => '文件超过表单 MAX_FILE_SIZE 限制',
            UPLOAD_ERR_PARTIAL    => '文件只上传了一部分，请重试',
            UPLOAD_ERR_NO_FILE    => '没有文件被上传',
            UPLOAD_ERR_NO_TMP_DIR => 'PHP 缺少临时文件夹（请检查 upload_tmp_dir 配置）',
            UPLOAD_ERR_CANT_WRITE => '文件写入磁盘失败（请检查目录权限）',
            UPLOAD_ERR_EXTENSION  => 'PHP 扩展终止了上传',
            default => '',
        };
    }
}
