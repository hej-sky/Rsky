<?php
declare (strict_types = 1);

namespace app\service;

use app\model\GovernanceDefect;
use app\model\GovernanceDefectVerifyRecord;
use think\Service;

/**
 * 缺陷验证服务
 *
 * 负责修复验证流程，记录修复前后的对照结果。
 */
class DefectVerifyService extends Service
{
    /**
     * 执行修复验证
     *
     * @param int $defectId 缺陷ID
     * @param array $data 验证数据
     * @return array 验证结果
     */
    public function verify(int $defectId, array $data): array
    {
        $defect = GovernanceDefect::find($defectId);
        if (!$defect) {
            return [
                'success' => false,
                'message' => '缺陷记录不存在',
            ];
        }

        // 校验状态：只有待验证状态的缺陷才能进行验证
        if ($defect->status != GovernanceDefect::STATUS_PENDING_VERIFY) {
            return [
                'success' => false,
                'message' => '当前状态不允许进行验证',
            ];
        }

        // 创建验证记录
        $record = new GovernanceDefectVerifyRecord();
        $record->defect_id = $defectId;
        $record->before_result = $data['before_result'] ?? '';
        $record->after_result = $data['after_result'] ?? '';
        $record->verify_steps = $data['verify_steps'] ?? '';
        $record->verifier = $data['verifier'] ?? 0;
        $record->save();

        // 更新缺陷状态
        $defect->status = GovernanceDefect::STATUS_FIXED;
        $defect->verify_time = date('Y-m-d H:i:s');
        $defect->save();

        return [
            'success' => true,
            'message' => '验证通过',
            'record_id' => $record->id,
        ];
    }

    /**
     * 获取验证记录
     *
     * @param int $defectId 缺陷ID
     * @return array 验证记录列表
     */
    public function getRecords(int $defectId): array
    {
        $records = GovernanceDefectVerifyRecord::where('defect_id', $defectId)
            ->order('verify_time', 'desc')
            ->select();

        return [
            'defect_id' => $defectId,
            'total' => count($records),
            'records' => $records,
        ];
    }

    /**
     * 回退修复
     *
     * 将已修复的缺陷回退到修复中状态。
     *
     * @param int $defectId 缺陷ID
     * @param string $reason 回退原因
     * @return array 回退结果
     */
    public function rollback(int $defectId, string $reason): array
    {
        $defect = GovernanceDefect::find($defectId);
        if (!$defect) {
            return [
                'success' => false,
                'message' => '缺陷记录不存在',
            ];
        }

        // 校验状态：只有已修复状态的缺陷才能回退
        if ($defect->status != GovernanceDefect::STATUS_FIXED) {
            return [
                'success' => false,
                'message' => '当前状态不允许回退',
            ];
        }

        $defect->status = GovernanceDefect::STATUS_ROLLED_BACK;
        $defect->save();

        return [
            'success' => true,
            'message' => '已回退',
            'reason' => $reason,
        ];
    }
}