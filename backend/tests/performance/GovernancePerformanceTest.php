<?php
declare (strict_types = 1);

namespace tests\performance;

use think\test\TestCase;

/**
 * 规范分析性能测试
 *
 * 测试规范分析器在大规模代码库下的性能表现。
 */
class GovernancePerformanceTest extends TestCase
{
    /**
     * 测试全量分析时间 <= 10 分钟
     */
    public function testFullAnalysisTime()
    {
        $service = new \app\service\GovernanceAnalyzerService();

        $startTime = microtime(true);
        $result = $service->analyze(['scope' => 'all']);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 全量分析应在 10 分钟内完成
        $this->assertLessThan(600, $duration, "全量分析耗时 {$duration} 秒，超过 10 分钟限制");
    }

    /**
     * 测试增量分析时间 <= 1 分钟
     */
    public function testIncrementalAnalysisTime()
    {
        $service = new \app\service\GovernanceAnalyzerService();

        $startTime = microtime(true);
        $result = $service->analyze(['scope' => 'all', 'incremental' => true]);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 增量分析应在 1 分钟内完成
        $this->assertLessThan(60, $duration, "增量分析耗时 {$duration} 秒，超过 1 分钟限制");
    }

    /**
     * 测试内存占用 <= 512MB
     */
    public function testMemoryUsage()
    {
        $service = new \app\service\GovernanceAnalyzerService();

        $initialMemory = memory_get_peak_usage(true);
        $result = $service->analyze(['scope' => 'all']);
        $peakMemory = memory_get_peak_usage(true);

        $memoryUsed = $peakMemory - $initialMemory;

        // 内存占用应小于 512MB
        $this->assertLessThan(512 * 1024 * 1024, $peakMemory, "内存占用 {$peakMemory} 字节，超过 512MB 限制");
    }

    /**
     * 测试 CPU 占用 <= 80%
     */
    public function testCpuUsage()
    {
        $service = new \app\service\GovernanceAnalyzerService();

        $startTime = microtime(true);
        $startCpu = $this->getCpuUsage();

        $result = $service->analyze(['scope' => 'all']);

        $endTime = microtime(true);
        $endCpu = $this->getCpuUsage();

        $elapsedTime = $endTime - $startTime;
        $cpuTime = $endCpu - $startCpu;

        $cpuUsage = ($cpuTime / $elapsedTime) * 100;

        // CPU 占用应小于 80%
        $this->assertLessThan(80, $cpuUsage, "CPU 占用 {$cpuUsage}%，超过 80% 限制");
    }

    /**
     * 获取 CPU 使用时间
     */
    private function getCpuUsage(): float
    {
        if (function_exists('getrusage')) {
            $ru = getrusage();
            return $ru['ru_utime.tv_sec'] + $ru['ru_utime.tv_usec'] / 1000000 +
                   $ru['ru_stime.tv_sec'] + $ru['ru_stime.tv_usec'] / 1000000;
        }
        return 0;
    }

    /**
     * 测试大规模代码库分析性能
     */
    public function testLargeCodebaseAnalysis()
    {
        $service = new \app\service\GovernanceAnalyzerService();

        $startTime = microtime(true);
        $result = $service->analyze(['scope' => 'all']);
        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        // 验证分析完成
        $this->assertArrayHasKey('analysis_id', $result);
        $this->assertArrayHasKey('gaps', $result);

        // 性能基准：全量分析应在 10 分钟内完成
        $this->assertLessThan(600, $duration, "大规模代码库分析耗时 {$duration} 秒");
    }

    /**
     * 测试分析性能稳定性
     */
    public function testAnalysisPerformanceStability()
    {
        $durations = [];

        for ($i = 0; $i < 5; $i++) {
            $service = new \app\service\GovernanceAnalyzerService();

            $startTime = microtime(true);
            $service->analyze(['scope' => 'all']);
            $endTime = microtime(true);

            $durations[] = $endTime - $startTime;
        }

        // 计算性能波动
        $avg = array_sum($durations) / count($durations);
        $maxDeviation = max(array_map(function($d) use ($avg) {
            return abs($d - $avg) / $avg;
        }, $durations));

        // 性能波动应小于 50%
        $this->assertLessThan(0.5, $maxDeviation, "性能波动过大，超过 50%");
    }
}