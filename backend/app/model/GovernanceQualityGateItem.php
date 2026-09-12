<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 质量门禁检查项模型
 *
 * 用于存储门禁检查项结果，记录逐项检查结果。
 */
class GovernanceQualityGateItem extends Model
{
    protected $name = 'governance_quality_gate_items';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'check_time';
    protected $updateTime = false;

    // 检查结果常量
    const RESULT_PASS = 0;
    const RESULT_FAIL = 1;

    /**
     * 获取结果文本
     */
    public function getResultTextAttr($value, $data)
    {
        $resultMap = [
            self::RESULT_PASS => '通过',
            self::RESULT_FAIL => '不通过',
        ];
        return $resultMap[$data['result']] ?? '未知';
    }
}