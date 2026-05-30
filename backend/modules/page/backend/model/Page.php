<?php

namespace app\modules\page\model;

use think\Model;

class Page extends Model
{
    protected $name = 'page';
    protected $autoWriteTimestamp = false;

    protected static function onBeforeInsert($model)
    {
        $uuid = bin2hex(random_bytes(16));
        $model->uuid = $uuid;
        $model->slug = substr(md5($uuid), 0, 8);
    }

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '启用'];
        return $status[$data['status']] ?? '未知';
    }

    public function getUpdatetimeAttr($value)
    {
        if (!$value) {
            return '';
        }
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('Y-m-d H:i:s');
        }
        return date('Y-m-d H:i:s', $value);
    }
}
