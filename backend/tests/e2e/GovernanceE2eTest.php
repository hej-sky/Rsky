<?php
declare (strict_types = 1);

namespace tests\e2e;

use app\model\GovernanceStandard;
use app\model\GovernanceStandardGaps;
use think\test\TestCase;

/**
 * 规范治理端到端测试
 *
 * 验证从规范分析到条款成文到技能文件同步的完整流程。
 */
class GovernanceE2eTest extends TestCase
{
    /**
     * 测试规范分析可生成差距清单
     */
    public function testAnalyzeGeneratesGaps()
    {
        // 1. 创建规范条款
        $standard = GovernanceStandard::create([
            'code' => 'E2E-STD-001',
            'title' => '测试规范',
            'content' => '测试内容',
            'scope' => 'backend',
            'status' => 1,
            'creator_id' => 1,
        ]);

        // 2. 执行规范分析
        $service = new \app\service\GovernanceAnalyzerService();
        $result = $service->analyze(['scope' => 'all']);

        // 3. 验证差距清单已生成
        $this->assertArrayHasKey('gaps', $result);
        $this->assertIsArray($result['gaps']);
    }

    /**
     * 测试规范条款可创建、审核、生效
     */
    public function testStandardLifecycle()
    {
        // 1. 创建规范条款
        $standard = GovernanceStandard::create([
            'code' => 'E2E-STD-LIFE',
            'title' => '生命周期测试',
            'content' => '测试内容',
            'scope' => 'backend',
            'status' => 0, // 待确认
            'creator_id' => 1,
        ]);

        $this->assertEquals(0, $standard->status);

        // 2. 审核通过
        $standard->status = 1; // 生效
        $standard->save();

        $updated = GovernanceStandard::find($standard->id);
        $this->assertEquals(1, $updated->status);

        // 3. 验证条款可查询
        $found = GovernanceStandard::where('code', 'E2E-STD-LIFE')->find();
        $this->assertNotEmpty($found);
    }

    /**
     * 测试技能文件同步可检测差异
     */
    public function testSkillSyncDetectsDifferences()
    {
        // 1. 创建规范条款
        $standard = GovernanceStandard::create([
            'code' => 'E2E-SKILL-001',
            'title' => '技能同步测试',
            'content' => '测试内容',
            'scope' => 'backend',
            'status' => 1,
            'creator_id' => 1,
        ]);

        // 2. 执行技能文件同步
        $service = new \app\service\SkillSyncService();
        $report = $service->sync(['dry_run' => true]);

        // 3. 验证差异报告已生成
        $this->assertArrayHasKey('changes', $report);
    }

    /**
     * 测试文档校验可发现不一致项
     */
    public function testDocumentValidationFindsInconsistencies()
    {
        // 1. 执行文档校验
        $service = new \app\service\DocumentValidatorService();
        $report = $service->validate();

        // 2. 验证校验报告已生成
        $this->assertArrayHasKey('issues', $report);
        $this->assertArrayHasKey('total_issues', $report);
    }

    /**
     * 测试完整流程：规范分析 → 条款成文 → 技能同步
     */
    public function testCompleteWorkflow()
    {
        // Step 1: 执行规范分析
        $analyzerService = new \app\service\GovernanceAnalyzerService();
        $analysisResult = $analyzerService->analyze(['scope' => 'all']);

        $this->assertArrayHasKey('gaps', $analysisResult);

        // Step 2: 根据分析结果创建规范条款
        foreach ($analysisResult['gaps'] as $gap) {
            $standard = GovernanceStandard::create([
                'code' => 'GAP-' . substr(md5($gap['description']), 0, 8),
                'title' => $gap['description'],
                'content' => $gap['description'],
                'scope' => 'backend',
                'status' => 1,
                'creator_id' => 1,
            ]);
            $this->assertNotEmpty($standard->id);
        }

        // Step 3: 执行技能文件同步
        $syncService = new \app\service\SkillSyncService();
        $syncReport = $syncService->sync(['dry_run' => true]);

        $this->assertArrayHasKey('changes', $syncReport);
    }

    /**
     * 测试规范条款唯一性约束
     */
    public function testStandardCodeUnique()
    {
        $this->expectException(\Exception::class);

        GovernanceStandard::create([
            'code' => 'DUPLICATE-CODE',
            'title' => '重复测试1',
            'content' => '测试内容',
            'scope' => 'backend',
            'status' => 1,
            'creator_id' => 1,
        ]);

        GovernanceStandard::create([
            'code' => 'DUPLICATE-CODE',
            'title' => '重复测试2',
            'content' => '测试内容',
            'scope' => 'backend',
            'status' => 1,
            'creator_id' => 1,
        ]);
    }

    /**
     * 测试规范条款状态流转
     */
    public function testStandardStatusTransition()
    {
        $standard = GovernanceStandard::create([
            'code' => 'STATUS-TRANSITION',
            'title' => '状态流转测试',
            'content' => '测试内容',
            'scope' => 'backend',
            'status' => 0,
            'creator_id' => 1,
        ]);

        // 待确认 → 生效
        $standard->status = 1;
        $standard->save();
        $this->assertEquals(1, GovernanceStandard::find($standard->id)->status);

        // 生效 → 废弃
        $standard->status = 2;
        $standard->discard_time = date('Y-m-d H:i:s');
        $standard->save();
        $this->assertEquals(2, GovernanceStandard::find($standard->id)->status);
    }
}