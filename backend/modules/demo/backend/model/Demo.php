<?php

// [CODEGEN-MODULE: demo]
namespace app\modules\demo\model;

use think\Model;

class Demo extends Model
{
    protected $name = 'rsky_demo';
    protected $autoWriteTimestamp = 'datetime';
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
}