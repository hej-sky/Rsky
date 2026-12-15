<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 敏感信息检测结果模型
 *
 * 对应表 governance_secret_detections，记录密钥扫描命中的文件、行号与处理状态。
 */
class GovernanceSecretDetection extends Model
{
    protected $name = 'governance_secret_detections';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    // 处理状态常量
    const STATUS_PENDING = 0;  // 待处理
    const STATUS_REMOVED = 1;  // 已移除
    const STATUS_FALSE_POSITIVE = 2; // 误报

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        $statusMap = [
            self::STATUS_PENDING => '待处理',
            self::STATUS_REMOVED => '已移除',
            self::STATUS_FALSE_POSITIVE => '误报',
        ];
        return $statusMap[$data['status']] ?? '未知';
    }
}