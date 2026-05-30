<?php

namespace app\model;

use think\Model;

class Role extends Model
{
    protected $name = 'role';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public function admins()
    {
        return $this->hasMany(Admin::class, 'role_id');
    }

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '正常'];
        return $status[$data['status']] ?? '未知';
    }

    public function getPermissionsAttr($value, $data)
    {
        if (empty($data['permission_ids']) || $data['permission_ids'] === '*') {
            return $data['permission_ids'] === '*' ? ['*'] : [];
        }
        return explode(',', $data['permission_ids']);
    }
}
