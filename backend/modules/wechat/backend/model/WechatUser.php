<?php

namespace app\modules\wechat\model;

use think\Model;

class WechatUser extends Model
{
    protected $name = 'wechat_user';

    /**
     * 关联系统用户
     */
    public function user()
    {
        return $this->belongsTo(\app\model\User::class, 'user_id', 'id');
    }

    /**
     * 绑定系统用户
     */
    public static function bindUser(int $wechatUserId, int $userId)
    {
        $wechatUser = self::find($wechatUserId);
        if (!$wechatUser) {
            return ['error' => '粉丝记录不存在'];
        }

        $user = \app\model\User::find($userId);
        if (!$user) {
            return ['error' => '用户不存在'];
        }

        // 双向关联
        $wechatUser->user_id = $userId;
        $wechatUser->save();

        $user->wechat_user_id = $wechatUserId;
        $user->save();

        // 同步openid和unionid到user表
        if (empty($user->openid)) {
            $user->openid = $wechatUser->openid;
            $user->save();
        }
        if (empty($user->unionid) && !empty($wechatUser->unionid)) {
            $user->unionid = $wechatUser->unionid;
            $user->save();
        }

        return ['success' => true];
    }

    /**
     * 解除与系统用户的绑定
     */
    public static function unbindUser(int $wechatUserId)
    {
        $wechatUser = self::find($wechatUserId);
        if (!$wechatUser) {
            return false;
        }

        if ($wechatUser->user_id) {
            $user = \app\model\User::find($wechatUser->user_id);
            if ($user) {
                $user->wechat_user_id = null;
                $user->save();
            }
        }

        $wechatUser->user_id = null;
        return $wechatUser->save();
    }

    public function getSexTextAttr($value, $data)
    {
        $sex = [0 => '未知', 1 => '男', 2 => '女'];
        return $sex[$data['sex']] ?? '未知';
    }

    public function getStatusTextAttr($value, $data)
    {
        return ($data['status'] ?? 0) == 1 ? '已关注' : '已取消';
    }

    public function getSubscribeTimeAttr($value)
    {
        if (empty($value)) {
            return '-';
        }
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('Y-m-d H:i:s');
        }
        if (is_numeric($value)) {
            return date('Y-m-d H:i:s', $value);
        }
        return $value;
    }
}