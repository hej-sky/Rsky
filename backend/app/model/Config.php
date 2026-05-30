<?php

namespace app\model;

use think\Model;

class Config extends Model
{
    protected $name = 'config';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public static function getValue(string $key, $default = null)
    {
        $config = self::where('key', $key)->find();
        return $config ? $config->value : $default;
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
        return true;
    }

    public static function getByGroup(string $group)
    {
        return self::where('group', $group)->order('sort', 'asc')->select();
    }
}
