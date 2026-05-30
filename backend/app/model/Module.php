<?php

namespace app\model;

use think\Model;

class Module extends Model
{
    protected $name = 'module';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public static function getByCode(string $code)
    {
        return self::where('code', $code)->find();
    }

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '启用'];
        return $status[$data['status']] ?? '未知';
    }

    public function getIsInstalledTextAttr($value, $data)
    {
        return $data['is_installed'] ? '已安装' : '未安装';
    }
}
