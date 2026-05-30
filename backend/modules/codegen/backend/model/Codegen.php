<?php
namespace app\modules\codegen\model;

use think\Model;

class Codegen extends Model
{
    protected $name = 'code_generator';
    protected $autoWriteTimestamp = 'datetime';
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public function fields()
    {
        return $this->hasMany(CodegenField::class, 'generator_id', 'id')->order('sort', 'asc');
    }

    public function injections()
    {
        return $this->hasMany(CodegenInjection::class, 'generator_id', 'id');
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusMap = [0 => '未生成', 1 => '已生成', 2 => '已卸载'];
        return $statusMap[$data['status']] ?? '未知';
    }
}
