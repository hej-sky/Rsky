<?php

namespace app\model;

use think\Model;

/**
 * 管理员模型
 *
 * 修复 P0-3: 使用 visible 白名单替代 hidden 黑名单
 * 未来新增字段默认为不输出，避免敏感字段泄露
 */
class Admin extends Model
{
    protected $name = 'admin';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    /**
     * 修复 P0-3: 对外可见字段白名单（替代 hidden 黑名单）
     * 任何 toArray()/toJson() 调用只会返回以下字段，未来新增字段默认为不输出
     */
    protected $visible = [
        'id',
        'username',
        'nickname',
        'email',
        'mobile',
        'avatar',
        'role_id',
        'status',
        'last_login_time',
        'last_login_ip',
        'create_time',
        'update_time',
        'status_text',
        'role',
    ];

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
