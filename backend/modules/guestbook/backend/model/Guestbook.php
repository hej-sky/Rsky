<?php

namespace app\modules\guestbook\model;

use think\Model;

class Guestbook extends Model
{
    protected $name = 'guestbook';
    protected $autoWriteTimestamp = false;

    public function getIscheckTextAttr($value, $data)
    {
        return $data['ischeck'] == 1 ? '已审核' : '未审核';
    }

    public function getIsreadTextAttr($value, $data)
    {
        return $data['isread'] == 1 ? '已读' : '未读';
    }

    public function getBooktimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', $value) : '';
    }
}
