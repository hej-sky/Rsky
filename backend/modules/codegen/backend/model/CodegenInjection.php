<?php
namespace app\modules\codegen\model;

use think\Model;

class CodegenInjection extends Model
{
    protected $name = 'code_generator_injection';
    protected $autoWriteTimestamp = 'datetime';
    protected $createTime = 'create_time';
    protected $updateTime = false;
}
