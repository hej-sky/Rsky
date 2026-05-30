<?php

namespace app\modules\content\model;

use think\Model;

class Content extends Model
{
    protected $name = 'content';
    protected $autoWriteTimestamp = false;

    protected static function onBeforeInsert($model)
    {
        $uuid = bin2hex(random_bytes(16));
        $model->uuid = $uuid;
        $model->slug = substr(md5($uuid), 0, 8);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'catid');
    }

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '草稿', 1 => '发布'];
        return $status[$data['status']] ?? '未知';
    }

    public function getFlagListAttr($value, $data)
    {
        if (empty($data['flag'])) {
            return [];
        }
        return explode(',', $data['flag']);
    }

    public function setFlagAttr($value)
    {
        if (is_array($value)) {
            return implode(',', $value);
        }
        return $value;
    }

    public function getInputtimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', $value) : '';
    }

    public function getUpdatetimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', $value) : '';
    }
}
