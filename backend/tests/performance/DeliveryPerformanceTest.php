<?php
declare (strict_types = 1);

namespace tests\performance;

use think\test\TestCase;

/**
 * 交付检查性能测试
 *
 * 测试质量门禁在大规模项目下的性能表现。
 */
class DeliveryPerformanceTest extends TestCase
{
    /**
     * 测试单次门禁检查时间 <= 3 分钟
     */
    public function testSingleGateCheckTime()
    {
        $service = new \app\service\QualityGateService();

        $startTime = microtime(true);
        $result = $service->execute(['scope' => 'all']);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 单次门禁检查应在 3 分钟内完成
        $this->assertLessThan(180, $duration, "单次门禁检查耗时 {$duration} 秒，超过 3 分钟限制");
    }

    /**
     * 测试报告生成时间 <= 30 秒
     */
    public function testReportGenerationTime()
    {
        $service = new \app\service\QualityGateService();

        // 执行质量门禁
        $result = $service->execute(['scope' => 'all']);

        $startTime = microtime(true);
        $reportId = $service->saveReport($result, 1);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 报告生成应在 30 秒内完成
        $this->assertLessThan(30, $duration, "报告生成耗时 {$duration} 秒，超过 30 秒限制");
    }

    /**
     * 测试内存占用 <= 256MB
     */
    public function testMemoryUsage()
    {
        $service = new \app\service\QualityGateService();

        $initialMemory = memory_get_peak_usage(true);
        $result = $service->execute(['scope' => 'all']);
        $peakMemory = memory_get_peak_usage(true);

        // 内存占用应小于 256MB
        $this->assertLessThan(256 * 1024 * 1024, $peakMemory, "内存占用 {$peakMemory} 字节，超过 256MB 限制");
    }

    /**
     * 测试批量报告查询性能
     */
    public function testBatchReportQueryPerformance()
    {
        $service = new \app\service\QualityGateService();

        // 创建多份报告
        for ($i = 0; $i < 10; $i++) {
            $result = $service->execute(['scope' => 'all']);
            $service->saveReport($result, 1);
        }

        $startTime = microtime(true);
        $list = $service->getReportList();
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 批量查询应在 5 秒内完成
        $this->assertLessThan(5, $duration, "批量报告查询耗时 {$duration} 秒");
    }

    /**
     * 测试基线对比性能
     */
    public function testBaselineComparisonPerformance()
    {
        $service = new \app\service\QualityGateService();

        // 创建两份报告
        $result1 = $service->execute(['scope' => 'all']);
        $reportId1 = $service->saveReport($result1, 1);

        sleep(1);

        $result2 = $service->execute(['scope' => 'all']);
        $reportId2 = $service->saveReport($result2, 1);

        $startTime = microtime(true);
        $compare = $service->compareWithBaseline($reportId2);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 基线对比应在 10 秒内完成
        $this->assertLessThan(10, $duration, "基线对比耗时 {$duration} 秒");
    }

    /**
     * 测试报告详情查询性能
     */
    public function testReportDetailQueryPerformance()
    {
        $service = new \app\service\QualityGateService();

        // 创建报告
        $result = $service->execute(['scope' => 'all']);
        $reportId = $service->saveReport($result, 1);

        $startTime = microtime(true);
        $detail = $service->getReportDetail($reportId);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 详情查询应在 3 秒内完成
        $this->assertLessThan(3, $duration, "报告详情查询耗时 {$duration} 秒");
    }

    /**
     * 测试并发门禁检查性能
     */
    public function testConcurrentGateCheckPerformance()
    {
        $concurrency = 5;
        $results = [];

        $startTime = microtime(true);

        for ($i = 0; $i < $concurrency; $i++) {
            $service = new \app\service\QualityGateService();
            $results[] = $service->execute(['scope' => 'all']);
        }

        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 并发检查应在 10 分钟内完成
        $this->assertLessThan(600, $duration, "并发门禁检查耗时 {$duration} 秒");
    }

    /**
     * 测试长时间运行稳定性
     */
    public function testLongRunStability()
    {
        $iterations = 20;
        $maxMemory = 0;

        for ($i = 0; $i < $iterations; $i++) {
            $service = new \app\service\QualityGateService();
            $result = $service->execute(['scope' => 'all']);

            $memory = memory_get_peak_usage(true);
            if ($memory > $maxMemory) {
                $maxMemory = $memory;
            }

            // 每次迭代后清理
            gc_collect_cycles();
        }

        // 长时间运行内存占用应小于 512MB
        $this->assertLessThan(512 * 1024 * 1024, $maxMemory, "长时间运行内存占用 {$maxMemory} 字节");
    }
}