<?php

namespace app\model;

use think\Model;

class Menu extends Model
{
    protected $name = 'menu';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '隐藏', 1 => '显示'];
        return $status[$data['status']] ?? '未知';
    }

    public function getTypeTextAttr($value, $data)
    {
        $types = ['inner' => '内链', 'outer' => '外链'];
        return $types[$data['type']] ?? '内链';
    }
}
