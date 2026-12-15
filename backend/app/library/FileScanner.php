<?php
declare (strict_types = 1);

namespace app\library;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * 文件扫描工具
 *
 * PHP 原生 glob() 不支持双星号通配（globstar），
 * 之前规范分析/安全扫描里用 glob(目录 + 双星号 + 斜杠 + 星号 + .php)
 * 实际只能匹配到字面量路径，导致扫描结果恒为空。这里统一用 SPL 递归实现。
 *
 * 用法：
 *   FileScanner::files($dir, ['php']);
 *   FileScanner::files($dir);            // 不限扩展名
 */
final class FileScanner
{
    /**
     * 递归列出目录下的文件（返回绝对路径数组，已排序）
     *
     * @param string        $dir        目录
     * @param string[]      $extensions 扩展名白名单（小写、不含点），空数组表示不过滤
     * @param string[]      $excludeDirs 需要跳过的目录名（如 vendor、node_modules）
     * @return string[]
     */
    public static function files(string $dir, array $extensions = [], array $excludeDirs = ['vendor', 'node_modules', 'runtime', '.git']): array
    {
        if (!is_dir($dir)) {
            return [];
        }

        $extensions = array_map(static fn ($ext) => strtolower(ltrim($ext, '.')), $extensions);
        $result = [];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }

            $path = $file->getPathname();
            $relative = str_replace('\\', '/', $path);

            // 跳过 vendor / node_modules 等目录
            foreach ($excludeDirs as $dirName) {
                if (strpos($relative, '/' . $dirName . '/') !== false) {
                    continue 2;
                }
            }

            if ($extensions && !in_array(strtolower($file->getExtension()), $extensions, true)) {
                continue;
            }

            $result[] = $path;
        }

        sort($result);

        return $result;
    }
}