<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 规范分析差距模型
 *
 * 对应表 governance_standard_gaps，记录一次规范分析（分析批次）产出的差距条目。
 *
 * 说明：
 * - analysis_id 对应 governance_standard_gaps.analysis_id（int unsigned），
 *   由 GovernanceAnalyzerService 使用秒级时间戳生成，避免超出列长度。
 * - 该表只有 create_time，没有 update_time。
 */
class GovernanceStandardGaps extends Model
{
    protected $name = 'governance_standard_gaps';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;

    // 差距类型常量
    const TYPE_EXISTING_CONVENTION = 0; // 现有惯例
    const TYPE_EXISTING_DOCUMENT = 1;   // 现有成文
    const TYPE_MISSING_ITEM = 2;        // 缺失项
    const TYPE_CONFLICT = 3;            // 冲突项

    /**
     * 获取类型文本
     */
    public function getTypeTextAttr($value, $data)
    {
        $typeMap = [
            self::TYPE_EXISTING_CONVENTION => '现有惯例',
            self::TYPE_EXISTING_DOCUMENT => '现有成文',
            self::TYPE_MISSING_ITEM => '缺失项',
            self::TYPE_CONFLICT => '冲突项',
        ];
        return $typeMap[$data['type']] ?? '未知';
    }
}