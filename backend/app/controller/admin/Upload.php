<?php

namespace app\controller\admin;

use think\facade\Filesystem;
use think\facade\Request;

class Upload extends BaseController
{
    public function image()
    {
        $file = Request::file('file');

        if (!$file) {
            $file = Request::file('image');
        }

        if (!$file) {
            return $this->error('请选择要上传的图片');
        }

        $maxSize = (int) env('UPLOAD_MAX_SIZE', 10485760);
        $allowTypes = array_map('trim', explode(',', env('UPLOAD_ALLOW_TYPES', 'jpg,jpeg,png,gif,bmp,webp,svg')));

        if ($file->getSize() > $maxSize) {
            return $this->error('文件大小超过限制，最大允许 ' . round($maxSize / 1048576, 2) . ' MB');
        }

        $ext = strtolower($file->getOriginalExtension());
        if (!in_array($ext, $allowTypes)) {
            return $this->error('不支持的文件类型，仅允许: ' . implode(', ', $allowTypes));
        }

        if ($ext === 'svg') {
            $tempFile = $file->getRealPath();
            $svgContent = file_get_contents($tempFile);
            $cleanedSvg = $this->sanitizeSvg($svgContent);
            file_put_contents($tempFile, $cleanedSvg);
        }

        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
        ];

        $mime = $file->getOriginalMime();
        if (isset($mimeTypes[$ext]) && $mime !== $mimeTypes[$ext]) {
            return $this->error('文件类型与扩展名不匹配');
        }

        try {
            $savePath = Filesystem::disk('public')->putFile('images', $file, function () use ($file) {
                return date('Ymd') . '/' . md5((string) microtime(true) . $file->getPathname());
            });

            $url = Filesystem::getDiskConfig('public', 'url') . '/' . $savePath;

            return $this->success([
                'url' => $url,
                'path' => $savePath,
                'filename' => $file->getOriginalName(),
                'size' => $file->getSize(),
                'ext' => $ext
            ], '上传成功');
        } catch (\Exception $e) {
            return $this->error('上传失败，请稍后重试');
        }
    }

    public function images()
    {
        $files = Request::file('files');

        if (empty($files) || !is_array($files)) {
            return $this->error('请选择要上传的图片');
        }

        $maxSize = (int) env('UPLOAD_MAX_SIZE', 10485760);
        $allowTypes = array_map('trim', explode(',', env('UPLOAD_ALLOW_TYPES', 'jpg,jpeg,png,gif,bmp,webp,svg')));

        $results = [];
        $errors = [];

        foreach ($files as $key => $file) {
            if (!$file || !$file->isValid()) {
                $errors[] = "第 " . ($key + 1) . " 个文件无效";
                continue;
            }

            if ($file->getSize() > $maxSize) {
                $errors[] = "第 " . ($key + 1) . " 个文件大小超过限制";
                continue;
            }

            $ext = strtolower($file->getOriginalExtension());
            if (!in_array($ext, $allowTypes)) {
                $errors[] = "第 " . ($key + 1) . " 个文件类型不支持";
                continue;
            }

            if ($ext === 'svg') {
                $tempFile = $file->getRealPath();
                $svgContent = file_get_contents($tempFile);
                $cleanedSvg = $this->sanitizeSvg($svgContent);
                file_put_contents($tempFile, $cleanedSvg);
            }

            try {
                $savePath = Filesystem::disk('public')->putFile('images', $file, function () use ($file) {
                    return date('Ymd') . '/' . md5((string) microtime(true) . $file->getPathname());
                });

                $url = Filesystem::getDiskConfig('public', 'url') . '/' . $savePath;

                $results[] = [
                    'url' => $url,
                    'path' => $savePath,
                    'filename' => $file->getOriginalName(),
                    'size' => $file->getSize(),
                    'ext' => $ext
                ];
            } catch (\Exception $e) {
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
            'failed' => count($errors)
        ], '上传完成');
    }

    protected function sanitizeSvg(string $content): string
    {
        $content = preg_replace('/<!DOCTYPE[^>]*>/i', '', $content);

        $dangerousTags = ['script', 'object', 'embed', 'link', 'meta', 'iframe', 'form', 'input', 'applet', 'base'];
        foreach ($dangerousTags as $tag) {
            $content = preg_replace('/<' . $tag . '\b[^>]*>.*?<\/' . $tag . '>/is', '', $content);
            $content = preg_replace('/<' . $tag . '\b[^>]*\/?>/is', '', $content);
        }

        $content = preg_replace('/\s+on\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $content);

        $content = preg_replace('/javascript\s*:/i', '', $content);

        $content = preg_replace('/\s+href\s*=\s*(?:"|&quot;)data\s*:[^"]*?(?:script|javascript)/i', '', $content);
        $content = preg_replace('/\s+href\s*=\s*(?:\'|&#39;)data\s*:[^\'\'\'"]*?(?:script|javascript)/i', '', $content);

        $content = preg_replace('/expression\s*\(/i', '', $content);
        $content = preg_replace('/url\s*\(\s*(?:javascript|data)\s*:/i', 'url(', $content);

        return $content;
    }
}
