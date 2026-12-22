<?php

namespace app\model;

use think\Model;
use think\facade\Cache;

/**
 * 配置模型
 *
 * 修复 P1-2: 增加批量获取方法 + 进程内缓存
 * 修复 P1-2: 避免每个 getValue 调用都查询数据库
 */
class Config extends Model
{
    protected $name = 'config';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    /**
     * 进程内缓存，避免同一请求内多次查询相同 key
     */
    protected static array $valueCache = [];

    /**
     * 缓存有效期（秒）
     */
    protected const CACHE_TTL = 60;

    /**
     * 获取单个配置值
     * 修复 P1-2: 加进程内缓存 + Cache 包装
     */
    public static function getValue(string $key, $default = null)
    {
        // 进程内缓存（命中）
        if (array_key_exists($key, self::$valueCache)) {
            return self::$valueCache[$key];
        }

        // 二级缓存（Cache 框架，避免跨请求重复查询）
        $cacheKey = 'config_value_' . $key;
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            // 命中缓存：__NULL__ 是 null 值的占位符，必须转回 null（与 getValues 口径一致，
            // 否则未配置的 key 会返回字符串 '__NULL__'）
            $value = $cached === '__NULL__' ? null : $cached;
            self::$valueCache[$key] = $value;
            return $value;
        }

        $config = self::where('key', $key)->find();
        $value = $config ? $config->value : $default;
        // 缓存值（包括默认值 null 的处理：使用占位符）
        Cache::set($cacheKey, $value ?? '__NULL__', self::CACHE_TTL);
        self::$valueCache[$key] = $value;

        return $value;
    }

    /**
     * 修复 P1-2: 批量获取多个配置值（一次数据库查询）
     *
     * @param array $keys 配置 key 列表
     * @return array 关联数组 [key => value]
     */
    public static function getValues(array $keys): array
    {
        $result = [];
        $missing = [];

        // 先从进程内缓存取
        foreach ($keys as $key) {
            if (array_key_exists($key, self::$valueCache)) {
                $result[$key] = self::$valueCache[$key];
            } else {
                $missing[] = $key;
            }
        }

        if (empty($missing)) {
            return $result;
        }

        // 再从 Cache 取
        $cacheMiss = [];
        foreach ($missing as $key) {
            $cacheKey = 'config_value_' . $key;
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                $value = $cached === '__NULL__' ? null : $cached;
                $result[$key] = $value;
                self::$valueCache[$key] = $value;
            } else {
                $cacheMiss[] = $key;
            }
        }

        if (empty($cacheMiss)) {
            return $result;
        }

        // 最后查数据库（一次 whereIn）
        $configs = self::whereIn('key', $cacheMiss)->column('value', 'key');
        foreach ($cacheMiss as $key) {
            $value = $configs[$key] ?? null;
            $result[$key] = $value;
            self::$valueCache[$key] = $value;
            Cache::set('config_value_' . $key, $value ?? '__NULL__', self::CACHE_TTL);
        }

        return $result;
    }

    public static function setValue(string $group, string $key, $value)
    {
        $config = self::where('key', $key)->find();
        if ($config) {
            $config->value = $value;
            $config->save();
        } else {
            self::create([
                'group' => $group,
                'key' => $key,
                'value' => $value,
                'description' => '',
                'type' => 'text',
                'sort' => 0
            ]);
        }

        // 清除缓存
        self::$valueCache = [];
        Cache::delete('config_value_' . $key);

        return true;
    }

    /**
     * 清除单个配置项的缓存（Cache + 进程内）
     *
     * 供直接写 config 表、未走 setValue 的入口（如后台配置批量保存）调用，
     * 避免保存后最长 CACHE_TTL 秒内读到旧值。
     */
    public static function forgetValue(string $key): void
    {
        unset(self::$valueCache[$key]);
        Cache::delete('config_value_' . $key);
    }

    public static function getByGroup(string $group)
    {
        return self::where('group', $group)->order('sort', 'asc')->select();
    }

    /**
     * 清除所有配置缓存
     */
    public static function clearCache(): void
    {
        self::$valueCache = [];
        // Cache::clear() 太激进，由调用方按需清理
    }
}
