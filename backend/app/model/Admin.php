<?php

namespace app\model;

use think\Model;

class Admin extends Model
{
    protected $name = 'admin';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    protected $hidden = ['password'];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '正常'];
        return $status[$data['status']] ?? '未知';
    }

    public function setPasswordAttr($value)
    {
        if (empty($value)) {
            return $value;
        }
        if (password_get_info($value)['algo'] === 0) {
            return password_hash($value, PASSWORD_DEFAULT);
        }
        return $value;
    }

    public function checkPassword($password): bool
    {
        return password_verify($password, $this->password);
    }
}
