<?php

namespace app\modules\tag\service;

use app\modules\tag\model\Tag;

class TagService
{
    public static function replaceTags(string $content): string
    {
        return Tag::replaceAll($content);
    }

    public static function getTagMap(): array
    {
        return Tag::getAllAsMap();
    }

    public static function getTagValue(string $slug): string
    {
        return Tag::getValueBySlug($slug);
    }

    public static function clearCache(): void
    {
        Tag::clearCache();
    }

    public static function getAllTags()
    {
        return Tag::getAll();
    }
}
