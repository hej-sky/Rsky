<?php
declare (strict_types = 1);

namespace tests\e2e;

use app\model\GovernanceDefect;
use think\test\TestCase;

/**
 * 缺陷修复端到端测试
 *
 * 验证从缺陷发现到修复验证的完整流程。
 */
class DefectE2eTest extends TestCase
{
    /**
     * 测试缺陷可创建并确认
     */
    public function testDefectCanBeCreatedAndConfirmed()
    {
        // 1. 创建缺陷
        $defect = GovernanceDefect::create([
            'code' => 'E2E-DEF-001',
            'title' => '测试缺陷',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象',
            'severity' => 1,
            'status' => 0, // 待确认
            'creator_id' => 1,
        ]);

        $this->assertEquals(0, $defect->status);

        // 2. 确认缺陷
        $defect->status = 1; // 已确认
        $defect->confirm_time = date('Y-m-d H:i:s');
        $defect->save();

        $updated = GovernanceDefect::find($defect->id);
        $this->assertEquals(1, $updated->status);
    }

    /**
     * 测试修复验证可记录对照结果
     */
    public function testFixVerificationRecordsResults()
    {
        // 1. 创建缺陷并确认
        $defect = GovernanceDefect::create([
            'code' => 'E2E-DEF-VERIFY',
            'title' => '修复验证测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象',
            'severity' => 1,
            'status' => 3, // 待验证
            'creator_id' => 1,
        ]);

        // 2. 执行修复验证
        $service = new \app\service\DefectVerifyService();
        $result = $service->verify($defect->id, [
            'before_result' => '修复前结果',
            'after_result' => '修复后结果',
            'verify_steps' => '验证步骤',
            'verifier' => 1,
        ]);

        $this->assertTrue($result['success']);

        // 3. 验证缺陷状态已更新
        $updated = GovernanceDefect::find($defect->id);
        $this->assertEquals(4, $updated->status); // 已修复
    }

    /**
     * 测试缺陷状态可正确流转
     */
    public function testDefectStatusFlow()
    {
        $defect = GovernanceDefect::create([
            'code' => 'E2E-DEF-FLOW',
            'title' => '状态流转测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象',
            'severity' => 1,
            'status' => 0,
            'creator_id' => 1,
        ]);

        // 待确认 → 已确认
        $defect->status = 1;
        $defect->confirm_time = date('Y-m-d H:i:s');
        $defect->save();
        $this->assertEquals(1, GovernanceDefect::find($defect->id)->status);

        // 已确认 → 修复中
        $defect->status = 2;
        $defect->save();
        $this->assertEquals(2, GovernanceDefect::find($defect->id)->status);

        // 修复中 → 待验证
        $defect->status = 3;
        $defect->save();
        $this->assertEquals(3, GovernanceDefect::find($defect->id)->status);

        // 待验证 → 已修复
        $defect->status = 4;
        $defect->fix_time = date('Y-m-d H:i:s');
        $defect->save();
        $this->assertEquals(4, GovernanceDefect::find($defect->id)->status);
    }

    /**
     * 测试修复最小化约束
     */
    public function testMinimalFixConstraint()
    {
        // 创建缺陷
        $defect = GovernanceDefect::create([
            'code' => 'E2E-DEF-MINIMAL',
            'title' => '最小化修复测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象',
            'severity' => 1,
            'status' => 0,
            'creator_id' => 1,
        ]);

        // 验证修复建议存在
        $defect->suggestion = '最小化修改方案';
        $defect->save();

        $updated = GovernanceDefect::find($defect->id);
        $this->assertEquals('最小化修改方案', $updated->suggestion);
    }

    /**
     * 测试修复可回退
     */
    public function testFixCanBeRolledBack()
    {
        // 1. 创建缺陷并修复
        $defect = GovernanceDefect::create([
            'code' => 'E2E-DEF-ROLLBACK',
            'title' => '回退测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象',
            'severity' => 1,
            'status' => 4, // 已修复
            'creator_id' => 1,
        ]);

        // 2. 回退修复
        $service = new \app\service\DefectVerifyService();
        $result = $service->rollback($defect->id, '修复引入新问题');

        $this->assertTrue($result['success']);

        // 3. 验证状态已回退
        $updated = GovernanceDefect::find($defect->id);
        $this->assertEquals(5, $updated->status); // 已回退
    }

    /**
     * 测试完整流程：缺陷发现 → 确认 → 修复 → 验证
     */
    public function testCompleteWorkflow()
    {
        // Step 1: 发现缺陷
        $defect = GovernanceDefect::create([
            'code' => 'E2E-DEF-FULL',
            'title' => '完整流程测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象',
            'severity' => 1,
            'status' => 0,
            'creator_id' => 1,
        ]);

        // Step 2: 确认缺陷
        $defect->status = 1;
        $defect->confirm_time = date('Y-m-d H:i:s');
        $defect->save();

        // Step 3: 修复中
        $defect->status = 2;
        $defect->save();

        // Step 4: 待验证
        $defect->status = 3;
        $defect->save();

        // Step 5: 修复验证
        $service = new \app\service\DefectVerifyService();
        $result = $service->verify($defect->id, [
            'before_result' => '修复前',
            'after_result' => '修复后',
            'verify_steps' => '验证步骤',
            'verifier' => 1,
        ]);

        $this->assertTrue($result['success']);
    }
}