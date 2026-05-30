<?php

namespace app\modules\friendlink\model;

use think\Model;

class Friendlink extends Model
{
    protected $name = 'friendlink';
    protected $autoWriteTimestamp = false;

    public function category()
    {
        return $this->belongsTo(\app\modules\friendlink\model\FriendlinkCategory::class, 'category_id');
    }

    public static function getByCategory(int $categoryId)
    {
        return self::where('category_id', $categoryId)
            ->where('status', 1)
            ->order('sort', 'asc')
            ->select();
    }

    public static function getAllEnabled()
    {
        return self::where('status', 1)->order('sort', 'asc')->select();
    }
}
