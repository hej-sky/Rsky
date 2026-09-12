<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 交付检查报告模型
 *
 * 用于存储交付检查报告，记录检查时间、范围、结论。
 */
class GovernanceReport extends Model
{
    protected $name = 'governance_reports';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    // 总体结论常量
    const RESULT_PASS = 0;           // 通过
    const RESULT_CONDITIONAL = 1;    // 有条件通过
    const RESULT_FAIL = 2;           // 失败

    /**
     * 获取总体结论文本
     */
    public function getOverallResultTextAttr($value, $data)
    {
        $resultMap = [
            self::RESULT_PASS => '通过',
            self::RESULT_CONDITIONAL => '有条件通过',
            self::RESULT_FAIL => '失败',
        ];
        return $resultMap[$data['overall_result']] ?? '未知';
    }
}