<?php
declare (strict_types = 1);

namespace tests;

use app\model\GovernanceReport;
use app\model\GovernanceQualityGateItem;
use think\test\TestCase;

/**
 * 质量门禁接口测试类
 *
 * 测试质量门禁检查、报告生成、基线对比等功能。
 */
class QualityGateTest extends TestCase
{
    protected $reportModel;
    protected $itemModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->reportModel = new GovernanceReport();
        $this->itemModel = new GovernanceQualityGateItem();
    }

    /**
     * 测试执行质量门禁检查
     */
    public function testExecuteQualityGate()
    {
        $service = new \app\service\QualityGateService();
        $result = $service->execute([
            'scope' => 'all',
        ]);

        $this->assertArrayHasKey('check_time', $result);
        $this->assertArrayHasKey('scope', $result);
        $this->assertArrayHasKey('results', $result);
        $this->assertArrayHasKey('overall_result', $result);
    }

    /**
     * 测试检查项完整性
     */
    public function testCheckItems()
    {
        $service = new \app\service\QualityGateService();
        $result = $service->execute();

        $expectedItems = [
            'standard_compliance',
            'static_check',
            'high_risk_vulnerabilities',
            'documentation_consistency',
            'regression_verification',
        ];

        foreach ($expectedItems as $item) {
            $this->assertArrayHasKey($item, $result['results']);
        }
    }

    /**
     * 测试保存检查报告
     */
    public function testSaveReport()
    {
        $service = new \app\service\QualityGateService();
        $result = $service->execute();

        $reportId = $service->saveReport($result, 1);

        $this->assertGreaterThan(0, $reportId);

        $report = GovernanceReport::find($reportId);
        $this->assertNotEmpty($report);
        $this->assertEquals($result['overall_result'], $report->overall_result);
    }

    /**
     * 测试获取报告列表
     */
    public function testGetReportList()
    {
        $service = new \app\service\QualityGateService();

        // 创建测试报告
        $result = $service->execute();
        $service->saveReport($result, 1);

        $list = $service->getReportList();

        $this->assertArrayHasKey('total', $list);
        $this->assertArrayHasKey('items', $list);
        $this->assertGreaterThanOrEqual(1, $list['total']);
    }

    /**
     * 测试获取报告详情
     */
    public function testGetReportDetail()
    {
        $service = new \app\service\QualityGateService();

        // 创建测试报告
        $result = $service->execute();
        $reportId = $service->saveReport($result, 1);

        $detail = $service->getReportDetail($reportId);

        $this->assertArrayHasKey('report', $detail);
        $this->assertArrayHasKey('items', $detail);
        $this->assertEquals($reportId, $detail['report']->id);
    }

    /**
     * 测试基线对比
     */
    public function testCompareWithBaseline()
    {
        $service = new \app\service\QualityGateService();

        // 创建测试报告
        $result1 = $service->execute();
        $reportId1 = $service->saveReport($result1, 1);

        // 等待一段时间后创建第二份报告
        sleep(1);

        $result2 = $service->execute();
        $reportId2 = $service->saveReport($result2, 1);

        $compare = $service->compareWithBaseline($reportId2);

        $this->assertArrayHasKey('current', $compare);
        $this->assertArrayHasKey('previous', $compare);
        $this->assertArrayHasKey('trend', $compare);
    }

    /**
     * 测试总体结论判定
     */
    public function testDetermineOverallResult()
    {
        $service = new \app\service\QualityGateService();

        // 测试全部通过
        $results = [
            'standard_compliance' => ['result' => 0],
            'static_check' => ['result' => 0],
            'high_risk_vulnerabilities' => ['result' => 0],
            'documentation_consistency' => ['result' => 0],
            'regression_verification' => ['result' => 0],
        ];

        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('determineOverallResult');
        $method->setAccessible(true);
        $result = $method->invoke($service, $results);

        $this->assertEquals(0, $result); // 通过
    }

    /**
     * 测试高风险漏洞导致失败
     */
    public function testHighRiskVulnerabilitiesFail()
    {
        $service = new \app\service\QualityGateService();

        // 测试高风险漏洞不通过
        $results = [
            'standard_compliance' => ['result' => 0],
            'static_check' => ['result' => 0],
            'high_risk_vulnerabilities' => ['result' => 1],
            'documentation_consistency' => ['result' => 0],
            'regression_verification' => ['result' => 0],
        ];

        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('determineOverallResult');
        $method->setAccessible(true);
        $result = $method->invoke($service, $results);

        $this->assertEquals(2, $result); // 失败
    }

    /**
     * 测试删除报告
     */
    public function testDeleteReport()
    {
        $service = new \app\service\QualityGateService();

        // 创建测试报告
        $result = $service->execute();
        $reportId = $service->saveReport($result, 1);

        $report = GovernanceReport::find($reportId);
        $report->delete();

        $deleted = GovernanceReport::find($reportId);
        $this->assertNull($deleted);
    }

    /**
     * 测试规范符合性检查
     */
    public function testStandardCompliance()
    {
        $service = new \app\service\QualityGateService();

        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('checkStandardCompliance');
        $method->setAccessible(true);
        $result = $method->invoke($service, 'all');

        $this->assertArrayHasKey('name', $result);
        $this->assertArrayHasKey('total', $result);
        $this->assertArrayHasKey('compliant', $result);
        $this->assertArrayHasKey('pass_rate', $result);
        $this->assertArrayHasKey('result', $result);
    }
}