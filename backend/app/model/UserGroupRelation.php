<?php

namespace app\model;

use think\Model;

/**
 * 用户会员组关联模型
 * 
 * 功能说明:
 * 1. 维护用户与会员组之间的多对多关系
 * 2. 管理会员有效期
 * 3. 提供权限验证辅助方法
 */
class UserGroupRelation extends Model
{
    // 设置数据表名称
    protected $name = 'user_group_relation';
    
    // 开启自动写入时间戳
    protected $autoWriteTimestamp = true;
    
    // 设置创建时间字段
    protected $createTime = 'create_time';
    
    // 设置更新时间字段
    protected $updateTime = 'update_time';

    /**
     * 检查会员资格是否已过期
     * 
     * 判断逻辑:
     * - 如果expire_time为空，表示永久有效，返回false（未过期）
     * - 如果expire_time小于当前时间，表示已过期，返回true
     * 
     * @return bool true表示已过期，false表示未过期或永久有效
     */
    public function isExpired(): bool
    {
        // expire_time为空表示永久有效
        if (empty($this->expire_time)) {
            return false;
        }
        
        // 将过期时间转换为时间戳，与当前时间比较
        return strtotime($this->expire_time) < time();
    }

    /**
     * 获取过期状态文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 过期状态描述
     */
    public function getExpireStatusAttr($value, $data)
    {
        // expire_time为空表示永久有效
        if (empty($data['expire_time'])) {
            return '永久有效';
        }
        
        // 判断是否过期
        return strtotime($data['expire_time']) < time() ? '已过期' : '有效';
    }

    /**
     * 获取剩余天数
     * 
     * 计算从当前时间到过期时间的天数差
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 剩余天数描述
     */
    public function getRemainingDaysAttr($value, $data)
    {
        // 永久有效
        if (empty($data['expire_time'])) {
            return '∞';
        }
        
        // 已过期
        if (strtotime($data['expire_time']) < time()) {
            return '已过期';
        }
        
        // 计算剩余天数
        $remaining = strtotime($data['expire_time']) - time();
        $days = ceil($remaining / 86400); // 86400秒 = 1天
        
        return $days . '天';
    }

    /**
     * 关联用户模型
     * 
     * 获取该关联记录对应的用户信息
     * 
     * @return \think\model\relation\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * 关联会员组模型
     * 
     * 获取该关联记录对应的会员组信息
     * 
     * @return \think\model\relation\BelongsTo
     */
    public function group()
    {
        return $this->belongsTo(UserGroup::class, 'group_id', 'id');
    }

    /**
     * 为用户分配会员组
     * 
     * 静态方法，用于快速创建用户和会员组的关联关系
     * 
     * @param int $userId 用户ID
     * @param int $groupId 会员组ID
     * @param string|null $expireTime 过期时间，格式Y-m-d H:i:s，null表示永久
     * @return array 操作结果 ['success' => bool, 'message' => string]
     */
    public static function assignUserToGroup(int $userId, int $groupId, ?string $expireTime = null): array
    {
        // 检查用户是否存在
        $user = User::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => '用户不存在'];
        }
        
        // 检查会员组是否存在
        $group = UserGroup::find($groupId);
        if (!$group) {
            return ['success' => false, 'message' => '会员组不存在'];
        }
        
        // 检查会员组是否启用
        if ($group->status != 1) {
            return ['success' => false, 'message' => '会员组已禁用'];
        }
        
        // 检查是否已存在关联
        $existing = self::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->find();
        
        if ($existing) {
            // 更新过期时间
            $existing->expire_time = $expireTime;
            $existing->save();
            return ['success' => true, 'message' => '更新会员组有效期成功'];
        }
        
        // 创建新关联
        self::create([
            'user_id' => $userId,
            'group_id' => $groupId,
            'expire_time' => $expireTime
        ]);
        
        return ['success' => true, 'message' => '分配会员组成功'];
    }

    /**
     * 移除用户的会员组
     * 
     * 静态方法，用于删除用户和会员组的关联关系
     * 
     * @param int $userId 用户ID
     * @param int $groupId 会员组ID
     * @return bool 操作是否成功
     */
    public static function removeUserFromGroup(int $userId, int $groupId): bool
    {
        // 查找关联记录
        $relation = self::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->find();
        
        if (!$relation) {
            return false;
        }
        
        // 删除关联
        $relation->delete();
        return true;
    }

    /**
     * 获取用户的有效会员组列表
     * 
     * 静态方法，查询指定用户所有未过期的会员组
     * 
     * @param int $userId 用户ID
     * @return \think\Collection 有效会员组列表
     */
    public static function getUserValidGroups(int $userId)
    {
        // 查询用户的会员组关联，过滤已过期的
        $relations = self::where('user_id', $userId)
            ->where(function($query) {
                $query->whereNull('expire_time')
                      ->whereOr('expire_time', '>', date('Y-m-d H:i:s'));
            })
            ->with('group')  // 预加载会员组信息
            ->select();
        
        // 提取会员组对象
        $groups = [];
        foreach ($relations as $relation) {
            if ($relation->group) {
                $groups[] = $relation->group;
            }
        }
        
        return collect($groups);
    }

    /**
     * 检查用户是否属于指定会员组
     * 
     * 静态方法，用于权限验证
     * 
     * @param int $userId 用户ID
     * @param int $groupId 会员组ID
     * @return bool true表示属于该组且未过期，false表示不属于或已过期
     */
    public static function isUserInGroup(int $userId, int $groupId): bool
    {
        // 查找关联记录
        $relation = self::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->find();
        
        // 不存在关联
        if (!$relation) {
            return false;
        }
        
        // 检查是否过期
        return !$relation->isExpired();
    }

    /**
     * 获取用户的最高等级会员组
     * 
     * 如果用户属于多个会员组，返回等级最高的那个
     * 
     * @param int $userId 用户ID
     * @return UserGroup|null 最高等级的会员组或null
     */
    public static function getUserHighestGroup(int $userId)
    {
        // 获取用户所有有效会员组
        $groups = self::getUserValidGroups($userId);
        
        if ($groups->isEmpty()) {
            return null;
        }
        
        // 将collection转为数组，然后按level排序
        $groupArray = $groups->toArray();
        if (empty($groupArray)) {
            return null;
        }
        
        // 按level降序排序
        usort($groupArray, function($a, $b) {
            return ($b['level'] ?? 0) - ($a['level'] ?? 0);
        });
        
        // 返回等级最高的会员组
        $highestGroupData = $groupArray[0];
        
        // 查找并返回完整的UserGroup对象
        return UserGroup::find($highestGroupData['id']);
    }

    /**
     * 批量更新过期会员组
     * 
     * 定时任务使用，清理已过期的会员组关联
     * 
     * @return int 清理的关联数量
     */
    public static function cleanExpiredRelations(): int
    {
        // 这里不直接删除，而是标记或记录日志
        // 实际使用时可根据需求调整
        $count = self::where('expire_time', '<', date('Y-m-d H:i:s'))
            ->where('expire_time', '<>', null)
            ->count();
        
        // 可选：删除已过期的关联
        // self::where('expire_time', '<', date('Y-m-d H:i:s'))
        //     ->where('expire_time', '<>', null)
        //     ->delete();
        
        return $count;
    }
}
