<?php

namespace app\model;

use think\Model;

/**
 * 会员组模型
 * 
 * 功能说明:
 * 1. 管理会员组的基本信息（名称、价格、有效期等）
 * 2. 维护会员等级体系
 * 3. 关联用户和权限配置
 */
class UserGroup extends Model
{
    // 设置数据表名称
    protected $name = 'user_group';
    
    // 开启自动写入时间戳
    protected $autoWriteTimestamp = true;
    
    // 设置创建时间字段
    protected $createTime = 'create_time';
    
    // 设置更新时间字段
    protected $updateTime = 'update_time';

    /**
     * 追加到 toArray() / JSON 输出的计算字段
     * 前端列表（/admin/ 与 admin-layui）需要 level_text、price_format、
     * duration_text、status_text、user_count 这几个展示字段
     */
    protected $append = ['level_text', 'price_format', 'duration_text', 'status_text', 'user_count'];

    /**
     * 获取状态文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        // 定义状态映射表
        $status = [
            0 => '禁用',
            1 => '启用'
        ];
        // 返回对应的状态文本，找不到则返回'未知'
        return $status[$data['status']] ?? '未知';
    }

    /**
     * 获取格式化价格
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 格式化后的价格字符串（如 ¥99.00）
     */
    public function getPriceFormatAttr($value, $data)
    {
        // 使用number_format保留两位小数，并添加货币符号
        return '¥' . number_format($data['price'], 2);
    }

    /**
     * 获取有效期文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 有效期描述
     */
    public function getDurationTextAttr($value, $data)
    {
        // duration_days为0表示永久有效
        if (empty($data['duration_days']) || $data['duration_days'] == 0) {
            return '永久有效';
        }
        // 否则返回天数描述
        return $data['duration_days'] . '天';
    }

    /**
     * 获取会员等级文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 等级描述
     */
    public function getLevelTextAttr($value, $data)
    {
        $level = $data['level'] ?? 0;
        
        if ($level == 0) {
            return '免费';
        } elseif ($level < 10) {
            return '初级';
        } elseif ($level < 20) {
            return '普通';
        } elseif ($level < 30) {
            return '高级';
        } else {
            return 'VIP';
        }
    }

    /**
     * 关联用户（多对多）
     * 
     * 通过user_group_relation中间表与User表建立多对多关系
     * 一个会员组可以包含多个用户，一个用户也可以属于多个会员组
     * 
     * @return \think\model\relation\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(
            User::class,              // 关联模型
            'user_group_relation',    // 中间表名称
            'user_id',                // 中间表的外键（关联user表）
            'group_id'                // 中间表的主键（关联本表）
        );
    }

    /**
     * 关联会员组关系记录
     * 
     * 获取所有属于这个会员组的关系记录
     * 
     * @return \think\model\relation\HasMany
     */
    public function relations()
    {
        return $this->hasMany(UserGroupRelation::class, 'group_id', 'id');
    }

    /**
     * 获取会员组的用户数量
     * 
     * @return int 用户数量
     */
    public function getUserCountAttr($value, $data)
    {
        // 统计该会员组下的有效用户数量（未过期的）
        return UserGroupRelation::where('group_id', $data['id'])
            ->where(function($query) {
                $query->whereNull('expire_time')
                      ->whereOr('expire_time', '>', date('Y-m-d H:i:s'));
            })
            ->count();
    }

    /**
     * 检查会员组是否有用户
     * 
     * @return bool true表示有用户，false表示无用户
     */
    public function hasUsers(): bool
    {
        return $this->getUserCountAttr(null, $this->getData()) > 0;
    }

    /**
     * 获取有效的会员组列表（仅启用状态）
     * 
     * 静态方法，用于查询所有启用的会员组
     * 
     * @return \think\Collection 会员组列表
     */
    public static function getValidGroups()
    {
        return self::where('status', 1)
            ->order('level', 'asc')    // 按等级升序
            ->order('sort', 'asc')     // 再按排序升序
            ->select();
    }

    /**
     * 根据等级获取会员组
     * 
     * @param int $level 会员等级
     * @return UserGroup|null 会员组对象或null
     */
    public static function findByLevel(int $level)
    {
        return self::where('level', $level)
            ->where('status', 1)
            ->find();
    }

    /**
     * 获取比当前会员组等级高的所有会员组
     * 
     * @return \think\Collection 高级会员组列表
     */
    public function getHigherLevelGroups()
    {
        return self::where('level', '>', $this->level)
            ->where('status', 1)
            ->order('level', 'asc')
            ->select();
    }

    /**
     * 获取比当前会员组等级低的所有会员组
     * 
     * @return \think\Collection 低级会员组列表
     */
    public function getLowerLevelGroups()
    {
        return self::where('level', '<', $this->level)
            ->where('status', 1)
            ->order('level', 'desc')
            ->select();
    }
}
