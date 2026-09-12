<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 质量基线模型
 *
 * 用于存储质量基线数据，支持趋势分析。
 */
class GovernanceBaseline extends Model
{
    protected $name = 'governance_baselines';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false;
}