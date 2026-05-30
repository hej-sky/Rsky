<?php

namespace app\modules\advert\model;

use think\Model;

class AdvertPosition extends Model
{
    protected $name = 'advert_position';
    protected $autoWriteTimestamp = false;

    public static function getBySlug(string $slug)
    {
        return self::where('slug', $slug)->find();
    }

    public static function getAll()
    {
        return self::where('status', 1)->order('sort', 'asc')->select();
    }
}
