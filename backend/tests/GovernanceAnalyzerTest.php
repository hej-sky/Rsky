<?php
declare (strict_types = 1);

namespace tests;

use app\service\GovernanceAnalyzerService;
use think\test\TestCase;

/**
 * 规范分析器测试类
 *
 * 测试规范分析器的分析、差距清单输出、性能等功能。
 */
class GovernanceAnalyzerTest extends TestCase
{
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GovernanceAnalyzerService();
    }

    /**
     * 测试执行规范分析
     */
    public function testAnalyze()
    {
        $result = $this->service->analyze([
            'scope' => 'all',
            'incremental' => false,
        ]);

        $this->assertArrayHasKey('analysis_id', $result);
        $this->assertArrayHasKey('scope', $result);
        $this->assertArrayHasKey('total_gaps', $result);
        $this->assertArrayHasKey('duration', $result);
        $this->assertArrayHasKey('gaps', $result);
    }

    /**
     * 测试分析范围筛选
     */
    public function testAnalyzeWithScope()
    {
        $result = $this->service->analyze([
            'scope' => 'backend',
        ]);

        $this->assertEquals('backend', $result['scope']);
    }

    /**
     * 测试增量扫描
     */
    public function testIncrementalScan()
    {
        $result = $this->service->analyze([
            'incremental' => true,
        ]);

        $this->assertArrayHasKey('analysis_id', $result);
    }

    /**
     * 测试差距清单输出
     */
    public function testGapsOutput()
    {
        $result = $this->service->analyze();

        $this->assertIsArray($result['gaps']);

        // 检查每个差距的结构
        foreach ($result['gaps'] as $gap) {
            $this->assertArrayHasKey('type', $gap);
            $this->assertArrayHasKey('description', $gap);
            $this->assertArrayHasKey('location', $gap);
            $this->assertArrayHasKey('evidence', $gap);
        }
    }

    /**
     * 测试性能：全量分析应在 10 分钟内完成
     */
    public function testAnalyzePerformance()
    {
        $startTime = microtime(true);
        $this->service->analyze();
        $endTime = microtime(true);

        $duration = $endTime - $startTime;
        $this->assertLessThan(600, $duration, '全量分析应在 10 分钟内完成');
    }

    /**
     * 测试差距类型分类
     */
    public function testGapTypes()
    {
        $result = $this->service->analyze();

        $typeCounts = [
            0 => 0, // 现有惯例
            1 => 0, // 现有成文
            2 => 0, // 缺失项
            3 => 0, // 冲突项
        ];

        foreach ($result['gaps'] as $gap) {
            $typeCounts[$gap['type']]++;
        }

        // 至少应该有一种类型的差距
        $this->assertGreaterThan(0, array_sum($typeCounts));
    }

    /**
     * 测试保存差距清单
     */
    public function testSaveGaps()
    {
        $analysisResult = $this->service->analyze();

        $count = $this->service->saveGaps($analysisResult);

        $this->assertIsInt($count);
    }

    /**
     * 测试扫描 PHP 命名规范
     */
    public function testScanPhpNamingConvention()
    {
        // 使用反射调用私有方法
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('scanPhpNamingConvention');
        $method->setAccessible(true);

        $gaps = $method->invoke($this->service);

        $this->assertIsArray($gaps);
    }

    /**
     * 测试扫描 PSR-12 合规性
     */
    public function testScanPsr12Compliance()
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('scanPsr12Compliance');
        $method->setAccessible(true);

        $gaps = $method->invoke($this->service);

        $this->assertIsArray($gaps);
    }

    /**
     * 测试扫描文档一致性
     */
    public function testScanDocumentationConsistency()
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('scanDocumentationConsistency');
        $method->setAccessible(true);

        $gaps = $method->invoke($this->service);

        $this->assertIsArray($gaps);
    }
}