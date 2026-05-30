<?php

namespace app\modules\tag\model;

use think\Model;
use think\facade\Cache;

class Tag extends Model
{
    protected $name = 'tag';
    protected $autoWriteTimestamp = false;

    public static function getBySlug(string $slug)
    {
        return self::where('slug', $slug)->where('status', 1)->find();
    }

    public static function getValueBySlug(string $slug): string
    {
        $tag = self::getBySlug($slug);
        return $tag ? ($tag->value ?? '') : '';
    }

    public static function getAll()
    {
        return self::where('status', 1)->order('sort', 'asc')->select();
    }

    public static function getAllAsMap(): array
    {
        $cacheKey = 'tag_map';
        $cacheTime = 3600;
        
        $map = Cache::get($cacheKey);
        if ($map === null || $map === false) {
            $tags = self::where('status', 1)->select();
            $map = [];
            foreach ($tags as $tag) {
                $map[$tag->slug] = $tag->value ?? '';
            }
            Cache::set($cacheKey, $map, $cacheTime);
        }
        
        return $map;
    }

    public static function replaceAll(string $content): string
    {
        if (empty($content)) {
            return $content;
        }
        
        $tagMap = self::getAllAsMap();
        if (empty($tagMap)) {
            return $content;
        }
        
        $patterns = [];
        $replacements = [];
        
        foreach ($tagMap as $slug => $value) {
            $patterns[] = '/\{' . preg_quote($slug, '/') . '\}/';
            $replacements[] = $value;
        }
        
        return preg_replace($patterns, $replacements, $content);
    }

    public static function clearCache()
    {
        Cache::delete('tag_map');
    }
}
