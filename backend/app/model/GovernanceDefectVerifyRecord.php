<?php
declare (strict_types = 1);

namespace app\model;

use think\Model;

/**
 * 缺陷修复验证记录模型
 *
 * 对应表 governance_defect_verify_records，保存每次修复验证的前后对照结果。
 *
 * 说明：该表以 verify_time 作为记录时间（NOT NULL DEFAULT CURRENT_TIMESTAMP），
 * 没有独立的 create_time / update_time，因此关闭自动更新时间。
 */
class GovernanceDefectVerifyRecord extends Model
{
    protected $name = 'governance_defect_verify_records';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'verify_time';
    protected $updateTime = false;
}