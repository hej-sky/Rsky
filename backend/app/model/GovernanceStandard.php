<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 规范条款模型
 *
 * 用于存储项目开发规范条款数据，支持状态管理、条款唯一性校验。
 */
class GovernanceStandard extends Model
{
    protected $name = 'governance_standards';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    // 状态常量
    const STATUS_PENDING = 0;  // 待确认
    const STATUS_ACTIVE = 1;   // 生效
    const STATUS_DISCARDED = 2; // 废弃

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        $statusMap = [
            self::STATUS_PENDING => '待确认',
            self::STATUS_ACTIVE => '生效',
            self::STATUS_DISCARDED => '废弃',
        ];
        return $statusMap[$data['status']] ?? '未知';
    }
}