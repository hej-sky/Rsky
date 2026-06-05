<?php

namespace app\controller\admin;

use think\facade\Filesystem;
use think\facade\Log;

/**
 * 文件上传控制器
 *
 * 修复 P0-2: 使用 finfo 真实探测 MIME 类型，不依赖客户端声明
 * 修复 P0-2: 禁止 SVG 上传（SVG 可包含 XSS payload，难以完全净化）
 * 修复 P2: 使用 random_bytes 生成文件名，避免 microtime 可预测
 * 修复: 完善错误日志记录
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
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'bmp' => 'image/bmp',
        'webp' => 'image/webp',
    ];

    public function image()
    {
        $file = request()->file('file');
        if (!$file) {
            $file = request()->file('image');
        }
        if (!$file) {
            return $this->error('请选择要上传的图片');
        }

        $maxSize = (int) env('UPLOAD_MAX_SIZE', 10485760);
        $allowTypes = array_map('trim', explode(',', env('UPLOAD_ALLOW_TYPES', 'jpg,jpeg,png,gif,bmp,webp')));

        // 修复 P0-2: 禁止 SVG 上传（SVG 可包含 XSS payload 形成 WebShell 风险）
        if (in_array('svg', $allowTypes, true)) {
            $allowTypes = array_filter($allowTypes, fn($t) => $t !== 'svg');
            Log::warning('Upload: SVG 上传已被禁用（安全风险）');
        }

        // 修复：先检查上传临时文件是否可访问。
        // 现象：SplFileInfo::getSize() 抛 "stat failed" 通常是文件被提前清理、
        //       upload_max_filesize 限制、或 PHP 临时目录被回收导致。
        $tmpPath = $file->getPathname();
        if (!is_file($tmpPath) || !is_readable($tmpPath)) {
            Log::error('Upload: 临时文件不可访问', [
                'tmp_path' => $tmpPath,
                'upload_tmp_dir' => ini_get('upload_tmp_dir'),
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
                'max_file_uploads' => ini_get('max_file_uploads'),
                'filename' => $file->getOriginalName(),
                'error' => $file->getError(),
            ]);
            $hint = $this->explainUploadError($file->getError());
            return $this->error($hint ?: '上传的临时文件丢失，请重试或检查 PHP 上传配置（upload_tmp_dir/upload_max_filesize）');
        }

        $fileSize = @filesize($tmpPath);
        if ($fileSize === false) {
            Log::error('Upload: 获取文件大小失败', ['tmp_path' => $tmpPath]);
            return $this->error('获取文件大小失败，请重试');
        }
        if ($fileSize > $maxSize) {
            return $this->error('文件大小超过限制，最大允许 ' . round($maxSize / 1048576, 2) . ' MB');
        }

        $ext = strtolower($file->getOriginalExtension());
        if (!in_array($ext, $allowTypes, true)) {
            return $this->error('不支持的文件类型，仅允许: ' . implode(', ', $allowTypes));
        }

        // 修复 P0-2: 使用 finfo 真实探测 MIME（不信任客户端声明）
        $realMime = $this->detectRealMime($tmpPath);
        if (!in_array($realMime, $this->allowedRealMimes, true)) {
            Log::warning('Upload: 文件实际 MIME 类型不被允许', [
                'claimed_ext' => $ext,
                'real_mime' => $realMime,
                'filename' => $file->getOriginalName(),
            ]);
            return $this->error('文件实际类型不被允许，仅支持图片文件');
        }

        // 验证声明的扩展名与真实 MIME 是否一致
        if (isset($this->extToMime[$ext]) && $this->extToMime[$ext] !== $realMime) {
            return $this->error('文件扩展名与实际内容不匹配');
        }

        // 进一步验证：使用 getimagesize 确认是真实图片
        $imageInfo = @getimagesize($tmpPath);
        if ($imageInfo === false) {
            return $this->error('文件不是有效的图片');
        }

        try {
            // 修复 P2: 使用 random_bytes 生成不可预测的文件名
            $randomName = bin2hex(random_bytes(16));
            $savePath = Filesystem::disk('public')->putFile('images', $file, function () use ($randomName) {
                return date('Ymd') . '/' . $randomName;
            });

            $url = Filesystem::getDiskConfig('public', 'url') . '/' . $savePath;

            return $this->success([
                'url' => $url,
                'path' => $savePath,
                'filename' => $file->getOriginalName(),
                'size' => $file->getSize(),
                'ext' => $ext,
            ], '上传成功');
        } catch (\Exception $e) {
            Log::error('Upload: 上传失败', ['error' => $e->getMessage()]);
            return $this->error('上传失败，请稍后重试');
        }
    }

    public function images()
    {
        $files = request()->file('files');

        if (empty($files) || !is_array($files)) {
            return $this->error('请选择要上传的图片');
        }

        $maxSize = (int) env('UPLOAD_MAX_SIZE', 10485760);
        $allowTypes = array_map('trim', explode(',', env('UPLOAD_ALLOW_TYPES', 'jpg,jpeg,png,gif,bmp,webp')));

        // 修复 P0-2: 禁止 SVG 上传
        if (in_array('svg', $allowTypes, true)) {
            $allowTypes = array_filter($allowTypes, fn($t) => $t !== 'svg');
        }

        $results = [];
        $errors = [];

        foreach ($files as $key => $file) {
            if (!$file || !$file->isValid()) {
                $errors[] = "第 " . ($key + 1) . " 个文件无效";
                continue;
            }

            $tmpPath = $file->getPathname();
            if (!is_file($tmpPath) || !is_readable($tmpPath)) {
                $hint = $this->explainUploadError($file->getError());
                $errors[] = "第 " . ($key + 1) . " 个文件" . ($hint ?: '临时文件丢失，请重试');
                continue;
            }

            $fileSize = @filesize($tmpPath);
            if ($fileSize === false) {
                $errors[] = "第 " . ($key + 1) . " 个文件读取失败";
                continue;
            }
            if ($fileSize > $maxSize) {
                $errors[] = "第 " . ($key + 1) . " 个文件大小超过限制";
                continue;
            }

            $ext = strtolower($file->getOriginalExtension());
            if (!in_array($ext, $allowTypes, true)) {
                $errors[] = "第 " . ($key + 1) . " 个文件类型不支持";
                continue;
            }

            // 修复 P0-2: 使用 finfo 真实探测 MIME
            $realMime = $this->detectRealMime($tmpPath);
            if (!in_array($realMime, $this->allowedRealMimes, true)) {
                $errors[] = "第 " . ($key + 1) . " 个文件实际类型不被允许";
                continue;
            }

            if (isset($this->extToMime[$ext]) && $this->extToMime[$ext] !== $realMime) {
                $errors[] = "第 " . ($key + 1) . " 个文件扩展名与实际内容不匹配";
                continue;
            }

            // 进一步验证：是真实图片
            $imageInfo = @getimagesize($tmpPath);
            if ($imageInfo === false) {
                $errors[] = "第 " . ($key + 1) . " 个文件不是有效的图片";
                continue;
            }

            try {
                // 修复 P2: 使用 random_bytes 生成不可预测的文件名
                $randomName = bin2hex(random_bytes(16));
                $savePath = Filesystem::disk('public')->putFile('images', $file, function () use ($randomName) {
                    return date('Ymd') . '/' . $randomName;
                });

                $url = Filesystem::getDiskConfig('public', 'url') . '/' . $savePath;

                $results[] = [
                    'url' => $url,
                    'path' => $savePath,
                    'filename' => $file->getOriginalName(),
                    'size' => $fileSize,
                    'ext' => $ext,
                ];
            } catch (\Exception $e) {
                Log::error('Upload: 批量上传失败', ['error' => $e->getMessage()]);
                $errors[] = "第 " . ($key + 1) . " 个文件上传失败";
            }
        }

        if (empty($results) && !empty($errors)) {
            return $this->error(implode('; ', $errors));
        }

        return $this->success([
            'success' => $results,
            'errors' => $errors,
            'total' => count($results),
            'failed' => count($errors),
        ], '上传完成');
    }

    /**
     * 使用 finfo 真实探测文件的 MIME 类型
     * 修复 P0-2: 不依赖客户端声明的 MIME，而是从文件内容真实读取
     *
     * @param string $filePath 临时文件路径
     * @return string 实际 MIME 类型
     */
    protected function detectRealMime(string $filePath): string
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            return 'unknown';
        }

        // 优先使用 finfo（PHP 内置，最可靠）
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $filePath);
            finfo_close($finfo);
            if ($mime !== false) {
                return $mime;
            }
        }

        // 降级到 mime_content_type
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
            UPLOAD_ERR_INI_SIZE => '文件超过 PHP upload_max_filesize 限制（当前: ' . ini_get('upload_max_filesize') . '）',
            UPLOAD_ERR_FORM_SIZE => '文件超过表单 MAX_FILE_SIZE 限制',
            UPLOAD_ERR_PARTIAL => '文件只上传了一部分，请重试',
            UPLOAD_ERR_NO_FILE => '没有文件被上传',
            UPLOAD_ERR_NO_TMP_DIR => 'PHP 缺少临时文件夹（请检查 upload_tmp_dir 配置）',
            UPLOAD_ERR_CANT_WRITE => '文件写入磁盘失败（请检查目录权限）',
            UPLOAD_ERR_EXTENSION => 'PHP 扩展终止了上传',
            default => '',
        };
    }
}
