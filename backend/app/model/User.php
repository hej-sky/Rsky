<?php

namespace app\model;

use think\Model;

class User extends Model
{
    protected $name = 'user';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    protected $hidden = ['password'];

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

    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '正常'];
        return $status[$data['status']] ?? '未知';
    }

    public function getSexTextAttr($value, $data)
    {
        $sex = [0 => '未知', 1 => '男', 2 => '女'];
        return $sex[$data['sex']] ?? '未知';
    }

    public function getIsWechatBoundAttr($value, $data)
    {
        return !empty($data['openid']);
    }

    public static function findByOpenid(string $openid)
    {
        return self::where('openid', $openid)->find();
    }

    public static function bindWechat(int $userId, string $openid, string $unionid = '')
    {
        $user = self::find($userId);
        if (!$user) {
            return false;
        }
        $user->openid = $openid;
        if ($unionid) {
            $user->unionid = $unionid;
        }
        return $user->save();
    }

    public static function unbindWechat(int $userId)
    {
        $user = self::find($userId);
        if (!$user) {
            return false;
        }
        $user->openid = '';
        $user->unionid = '';
        return $user->save();
    }

    /**
     * 通过unionid查找用户
     */
    public static function findByUnionid(string $unionid)
    {
        if (empty($unionid)) {
            return null;
        }
        return self::where('unionid', $unionid)->find();
    }

    /**
     * 关联微信粉丝记录
     */
    public function wechatUser()
    {
        return $this->belongsTo(\app\modules\wechat\model\WechatUser::class, 'wechat_user_id', 'id');
    }

    /**
     * 绑定微信粉丝
     */
    public static function bindWechatFan(int $userId, int $wechatUserId)
    {
        $user = self::find($userId);
        if (!$user) {
            return ['error' => '用户不存在'];
        }

        $wechatUser = \app\modules\wechat\model\WechatUser::find($wechatUserId);
        if (!$wechatUser) {
            return ['error' => '粉丝记录不存在'];
        }

        // 双向关联
        $user->wechat_user_id = $wechatUserId;
        $user->save();

        $wechatUser->user_id = $userId;
        $wechatUser->save();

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
     * 解除微信粉丝绑定
     */
    public static function unbindWechatFan(int $userId)
    {
        $user = self::find($userId);
        if (!$user) {
            return false;
        }

        if ($user->wechat_user_id) {
            $wechatUser = \app\modules\wechat\model\WechatUser::find($user->wechat_user_id);
            if ($wechatUser) {
                $wechatUser->user_id = null;
                $wechatUser->save();
            }
        }

        $user->wechat_user_id = null;
        return $user->save();
    }

    /**
     * 关联会员组（多对多）
     * 
     * 通过user_group_relation中间表与UserGroup表建立多对多关系
     * 
     * @return \think\model\relation\BelongsToMany
     */
    public function groups()
    {
        return $this->belongsToMany(
            UserGroup::class,              // 关联模型
            'user_group_relation',         // 中间表名称
            'group_id',                    // 中间表的外键（关联user_group表）
            'user_id'                      // 中间表的主键（关联本表）
        );
    }

    /**
     * 关联会员组关系记录
     * 
     * 获取该用户的所有会员组关系记录（包括已过期的）
     * 
     * @return \think\model\relation\HasMany
     */
    public function groupRelations()
    {
        return $this->hasMany(UserGroupRelation::class, 'user_id', 'id');
    }

    /**
     * 检查用户是否属于指定会员组
     * 
     * 通过UserGroupRelation模型验证用户是否在指定组中且未过期
     * 
     * @param int $groupId 会员组ID
     * @return bool true表示属于该组且未过期，false表示不属于或已过期
     */
    public function isInGroup(int $groupId): bool
    {
        // 调用UserGroupRelation的静态方法进行验证
        return UserGroupRelation::isUserInGroup($this->id, $groupId);
    }

    /**
     * 获取用户当前有效的会员组列表
     * 
     * 查询用户所有未过期的会员组，按等级排序
     * 
     * @return array 有效会员组列表
     */
    public function getValidGroups(): array
    {
        // 使用UserGroupRelation获取用户的有效会员组
        $groups = UserGroupRelation::getUserValidGroups($this->id);
        return $groups->toArray();
    }

    /**
     * 获取用户的最高等级会员组
     * 
     * 如果用户属于多个会员组，返回等级最高的那个
     * 
     * @return UserGroup|null 最高等级的会员组或null
     */
    public function getHighestGroup()
    {
        return UserGroupRelation::getUserHighestGroup($this->id);
    }

    /**
     * 为用户分配会员组
     * 
     * 便捷方法，调用UserGroupRelation进行分配
     * 
     * @param int $groupId 会员组ID
     * @param string|null $expireTime 过期时间，null表示永久
     * @return array 操作结果
     */
    public function assignToGroup(int $groupId, ?string $expireTime = null): array
    {
        return UserGroupRelation::assignUserToGroup($this->id, $groupId, $expireTime);
    }

    /**
     * 从会员组中移除用户
     * 
     * @param int $groupId 会员组ID
     * @return bool 操作是否成功
     */
    public function removeFromGroup(int $groupId): bool
    {
        return UserGroupRelation::removeUserFromGroup($this->id, $groupId);
    }

    /**
     * 检查用户是否有权限访问指定内容
     * 
     * 核心权限验证方法，根据内容权限配置判断用户是否有权访问
     * 
     * @param string $contentType 内容类型（content/page）
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型（category/content/page）
     * @return bool true表示有权限，false表示无权限
     */
    public function canAccessContent(string $contentType, int $targetId, string $targetType = 'content'): bool
    {
        // 调用ContentAccessControl的权限检查方法
        $result = ContentAccessControl::checkAccess(
            $contentType,
            $targetId,
            $targetType,
            $this->id
        );
        
        // 返回检查结果
        return $result['allowed'];
    }

    /**
     * 获取内容访问权限详情
     * 
     * 返回详细的权限信息，包括是否允许、原因、预览信息等
     * 
     * @param string $contentType 内容类型
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型
     * @return array 权限详情
     */
    public function getContentAccessDetail(string $contentType, int $targetId, string $targetType = 'content'): array
    {
        return ContentAccessControl::checkAccess(
            $contentType,
            $targetId,
            $targetType,
            $this->id
        );
    }

    /**
     * 检查用户是否为VIP（有任何有效会员组）
     * 
     * @return bool true表示是VIP，false表示不是
     */
    public function isVip(): bool
    {
        // 获取有效会员组数量
        $groups = $this->getValidGroups();
        return !empty($groups);
    }

    /**
     * 获取用户的VIP状态文本
     * 
     * @return string VIP状态描述
     */
    public function getVipStatusText(): string
    {
        if (!$this->isVip()) {
            return '非会员';
        }
        
        $highestGroup = $this->getHighestGroup();
        if (!$highestGroup) {
            return '非会员';
        }
        
        return $highestGroup->name . ' (等级' . $highestGroup->level . ')';
    }
}
