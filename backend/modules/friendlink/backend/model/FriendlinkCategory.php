<?php

namespace app\modules\friendlink\model;

use think\Model;

class FriendlinkCategory extends Model
{
    protected $name = 'friendlink_category';
    protected $autoWriteTimestamp = false;

    public static function getAll()
    {
        return self::where('status', 1)->order('sort', 'asc')->select();
    }
}
