<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 项目根目录路径工具
 *
 * ThinkPHP 的 app()->getRootPath() 指向的是 **后端目录**（backend/），
 * 而规范治理、文档校验、技能同步等能力需要访问 **仓库根目录**（backend 的上一级），
 * 例如 backend/app、docs/、README.md、.trae/skills/。
 *
 * 直接拼接 'backend/app/' 会得到 backend/backend/app，导致扫描结果永远为空。
 * 统一通过本类获取，避免各处重复写 dirname() 且再次踩坑。
 *
 * 用法：
 *   ProjectRoot::path('backend/app/')   // → D:/repo/backend/app/
 *   ProjectRoot::path('docs/')          // → D:/repo/docs/
 *   ProjectRoot::path()                 // → D:/repo/
 */
final class ProjectRoot
{
    /**
     * 获取仓库根目录（带末尾目录分隔符）
     */
    public static function path(string $relative = ''): string
    {
        static $root = null;

        if ($root === null) {
            $backendRoot = rtrim(app()->getRootPath(), '/\\');
            $root = dirname($backendRoot) . DIRECTORY_SEPARATOR;
        }

        return $relative === '' ? $root : $root . ltrim($relative, '/\\');
    }

    /**
     * 把绝对路径转换为相对仓库根目录的展示路径
     */
    public static function relative(string $absolutePath): string
    {
        return str_replace(self::path(), '', $absolutePath);
    }
}