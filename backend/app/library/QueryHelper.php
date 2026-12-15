<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 查询条件辅助工具
 *
 * 集中处理 LIKE 模糊查询中用户输入的转义，避免各控制器重复实现，
 * 也避免因遗漏转义导致 `%`、`_` 被当作通配符（查询范围被放大）。
 *
 * 使用示例：
 *   $keyword = QueryHelper::escapeLike((string) request()->get('keyword'));
 *   $query->where('title', 'like', '%' . $keyword . '%');
 *
 * 或直接使用：
 *   $query->where('title', 'like', QueryHelper::contains($keyword));
 */
final class QueryHelper
{
    /**
     * 转义 LIKE 通配符
     *
     * MySQL 默认以反斜杠作为 LIKE 的转义字符，因此需要依次转义：
     * 1. 反斜杠本身（必须先处理，否则会二次转义后续结果）
     * 2. `%` 任意长度通配符
     * 3. `_` 单字符通配符
     *
     * @param string $value 用户原始输入
     * @return string 可直接拼接到 LIKE 模式中的安全字符串
     */
    public static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $value);
    }

    /**
     * 构造"包含"匹配的 LIKE 模式（%keyword%）
     *
     * @param string $value 用户原始输入
     * @return string 形如 `%安全关键词%` 的匹配模式
     */
    public static function contains(string $value): string
    {
        return '%' . self::escapeLike($value) . '%';
    }
}