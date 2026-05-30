<?php

namespace app\model;

use think\Model;

class Permission extends Model
{
    protected $name = 'permission';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
}
