<?php
declare (strict_types = 1);

namespace tests\e2e;

use app\model\GovernanceReport;
use think\test\TestCase;

/**
 * 交付检查端到端测试
 *
 * 验证从门禁执行到报告生成的完整流程。
 */
class DeliveryE2eTest extends TestCase
{
    /**
     * 测试质量门禁可执行各项检查
     */
    public function testQualityGateExecutesAllChecks()
    {
        // 1. 执行质量门禁
        $service = new \app\service\QualityGateService();
        $result = $service->execute(['scope' => 'all']);

        // 2. 验证检查项完整性
        $expectedChecks = [
            'standard_compliance',
            'static_check',
            'high_risk_vulnerabilities',
            'documentation_consistency',
            'regression_verification',
        ];

        foreach ($expectedChecks as $check) {
            $this->assertArrayHasKey($check, $result['results']);
        }
    }

    /**
     * 测试报告可生成并包含完整要素
     */
    public function testReportGenerationHasCompleteElements()
    {
        // 1. 执行质量门禁
        $service = new \app\service\QualityGateService();
        $result = $service->execute(['scope' => 'all']);

        // 2. 保存报告
        $reportId = $service->saveReport($result, 1);

        // 3. 验证报告要素
        $report = GovernanceReport::find($reportId);
        $this->assertNotEmpty($report->code);
        $this->assertNotEmpty($report->check_time);
        $this->assertNotEmpty($report->overall_result);
        $this->assertNotEmpty($report->summary);
        $this->assertNotEmpty($report->check_details);
    }

    /**
     * 测试基线对比可展示趋势
     */
    public function testBaselineComparisonShowsTrend()
    {
        $service = new \app\service\QualityGateService();

        // 1. 创建第一份报告
        $result1 = $service->execute(['scope' => 'all']);
        $reportId1 = $service->saveReport($result1, 1);

        // 2. 等待一段时间后创建第二份报告
        sleep(1);

        $result2 = $service->execute(['scope' => 'all']);
        $reportId2 = $service->saveReport($result2, 1);

        // 3. 执行基线对比
        $compare = $service->compareWithBaseline($reportId2);

        $this->assertArrayHasKey('current', $compare);
        $this->assertArrayHasKey('previous', $compare);
        $this->assertArrayHasKey('trend', $compare);
    }

    /**
     * 测试整改闭环流程可用
     */
    public function testRemediationLoopWorks()
    {
        $service = new \app\service\QualityGateService();

        // 1. 执行质量门禁（有条件通过）
        $result = $service->execute(['scope' => 'all']);

        // 2. 保存报告
        $reportId = $service->saveReport($result, 1);

        // 3. 验证报告状态
        $report = GovernanceReport::find($reportId);
        $this->assertNotEmpty($report->overall_result);

        // 4. 验证整改建议存在
        $this->assertNotEmpty($report->summary);
    }

    /**
     * 测试报告列表查询
     */
    public function testReportListQuery()
    {
        $service = new \app\service\QualityGateService();

        // 创建测试报告
        $result = $service->execute(['scope' => 'all']);
        $service->saveReport($result, 1);

        // 查询报告列表
        $list = $service->getReportList();

        $this->assertArrayHasKey('total', $list);
        $this->assertArrayHasKey('items', $list);
        $this->assertGreaterThanOrEqual(1, $list['total']);
    }

    /**
     * 测试报告详情查询
     */
    public function testReportDetailQuery()
    {
        $service = new \app\service\QualityGateService();

        // 创建测试报告
        $result = $service->execute(['scope' => 'all']);
        $reportId = $service->saveReport($result, 1);

        // 查询报告详情
        $detail = $service->getReportDetail($reportId);

        $this->assertArrayHasKey('report', $detail);
        $this->assertArrayHasKey('items', $detail);
        $this->assertEquals($reportId, $detail['report']->id);
    }

    /**
     * 测试总体结论判定
     */
    public function testOverallResultDetermination()
    {
        $service = new \app\service\QualityGateService();

        // 测试全部通过
        $result = $service->execute(['scope' => 'all']);
        $this->assertContains($result['overall_result'], [0, 1, 2]);
    }

    /**
     * 测试完整流程：门禁执行 → 报告生成 → 基线对比
     */
    public function testCompleteWorkflow()
    {
        $service = new \app\service\QualityGateService();

        // Step 1: 执行质量门禁
        $result = $service->execute(['scope' => 'all']);

        // Step 2: 生成报告
        $reportId = $service->saveReport($result, 1);

        // Step 3: 验证报告
        $report = GovernanceReport::find($reportId);
        $this->assertNotEmpty($report);

        // Step 4: 基线对比
        $compare = $service->compareWithBaseline($reportId);
        $this->assertArrayHasKey('trend', $compare);
    }
}