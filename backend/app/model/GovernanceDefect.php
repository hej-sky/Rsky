<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 缺陷清单模型
 *
 * 用于存储缺陷记录，支持状态流转、修复验证。
 */
class GovernanceDefect extends Model
{
    protected $name = 'governance_defects';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    // 状态常量
    const STATUS_PENDING = 0;    // 待确认
    const STATUS_CONFIRMED = 1;  // 已确认
    const STATUS_FIXING = 2;     // 修复中
    const STATUS_PENDING_VERIFY = 3; // 待验证
    const STATUS_FIXED = 4;      // 已修复
    const STATUS_ROLLED_BACK = 5; // 已回退
    const STATUS_CLOSED = 6;     // 关闭

    // 严重程度常量
    const SEVERITY_LOW = 0;
    const SEVERITY_MEDIUM = 1;
    const SEVERITY_HIGH = 2;
    const SEVERITY_URGENT = 3;

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        $statusMap = [
            self::STATUS_PENDING => '待确认',
            self::STATUS_CONFIRMED => '已确认',
            self::STATUS_FIXING => '修复中',
            self::STATUS_PENDING_VERIFY => '待验证',
            self::STATUS_FIXED => '已修复',
            self::STATUS_ROLLED_BACK => '已回退',
            self::STATUS_CLOSED => '关闭',
        ];
        return $statusMap[$data['status']] ?? '未知';
    }

    /**
     * 获取严重程度文本
     */
    public function getSeverityTextAttr($value, $data)
    {
        $severityMap = [
            self::SEVERITY_LOW => '低',
            self::SEVERITY_MEDIUM => '中',
            self::SEVERITY_HIGH => '高',
            self::SEVERITY_URGENT => '紧急',
        ];
        return $severityMap[$data['severity']] ?? '未知';
    }
}