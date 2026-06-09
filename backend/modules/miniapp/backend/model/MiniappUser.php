<?php

namespace app\modules\miniapp\backend\model;

use think\Model;

/**
 * 小程序用户模型
 *
 * 存储通过 wx.login 登录的小程序用户信息。
 * session_key 仅服务端使用，绝不返回给前端（安全要求）。
 * unionid 字段预留，未来可通过 unionid 与现有 wechat 模块用户打通。
 */
class MiniappUser extends Model
{
    protected $name = 'miniapp_user';

    // 自动写入时间戳
    protected $autoWriteTimestamp = true;

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '正常'];
        return $status[$data['status']] ?? '未知';
    }

    /**
     * 获取性别文本
     */
    public function getGenderTextAttr($value, $data)
    {
        $genders = [0 => '未知', 1 => '男', 2 => '女'];
        return $genders[$data['gender']] ?? '未知';
    }
}
