<?php
namespace app\modules\codegen\model;

use think\Model;

class CodegenField extends Model
{
    protected $name = 'code_generator_field';
    protected $autoWriteTimestamp = false;

    public function getFormOptionsAttr($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setFormOptionsAttr($value)
    {
        return is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
    }
}
