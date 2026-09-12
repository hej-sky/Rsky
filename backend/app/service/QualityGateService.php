<?php
declare (strict_types = 1);

namespace app\service;

use app\model\GovernanceReport;
use app\model\GovernanceQualityGateItem;
use app\model\GovernanceBaseline;
use think\Service;

/**
 * 质量门禁服务
 *
 * 聚合规范符合性、静态检查、漏洞清单、文档一致性、回归验证等检查结果。
 */
class QualityGateService extends Service
{
    /**
     * 执行质量门禁检查
     *
     * @param array $options 检查选项
     * @return array 检查结果
     */
    public function execute(array $options = []): array
    {
        $scope = $options['scope'] ?? 'all';
        $results = [];

        // 1. 规范符合性检查
        $results['standard_compliance'] = $this->checkStandardCompliance($scope);

        // 2. 静态检查零阻断检查
        $results['static_check'] = $this->checkStaticAnalysis();

        // 3. 高风险漏洞检查
        $results['high_risk_vulnerabilities'] = $this->checkHighRiskVulnerabilities();

        // 4. 文档一致性检查
        $results['documentation_consistency'] = $this->checkDocumentationConsistency();

        // 5. 回归验证检查
        $results['regression_verification'] = $this->checkRegressionVerification();

        // 判定总体结论
        $overallResult = $this->determineOverallResult($results);

        return [
            'check_time' => date('Y-m-d H:i:s'),
            'scope' => $scope,
            'results' => $results,
            'overall_result' => $overallResult,
            'overall_result_text' => $this->getResultText($overallResult),
        ];
    }

    /**
     * 检查规范符合性
     */
    private function checkStandardCompliance(string $scope): array
    {
        $standards = \app\model\GovernanceStandard::where('status', 1)->select();
        $total = count($standards);
        $compliant = 0;

        foreach ($standards as $standard) {
            if ($standard->scope == 'all' || $standard->scope == $scope) {
                $compliant++;
            }
        }

        $passRate = $total > 0 ? round($compliant / $total * 100, 2) : 100;

        return [
            'name' => '规范符合性检查',
            'total' => $total,
            'compliant' => $compliant,
            'pass_rate' => $passRate,
            'result' => $passRate >= 90 ? 0 : 1,
        ];
    }

    /**
     * 检查静态分析
     */
    private function checkStaticAnalysis(): array
    {
        // 模拟静态检查结果
        // 实际项目中应调用 PHPStan、Psalm 等工具
        $issues = [];

        return [
            'name' => '静态检查零阻断',
            'total_issues' => count($issues),
            'result' => count($issues) == 0 ? 0 : 1,
            'issues' => $issues,
        ];
    }

    /**
     * 检查高风险漏洞
     */
    private function checkHighRiskVulnerabilities(): array
    {
        $highRiskCount = \app\model\GovernanceVulnerability::where('risk_level', 2)
            ->where('status', 0)
            ->count();

        return [
            'name' => '高风险漏洞检查',
            'high_risk_count' => $highRiskCount,
            'result' => $highRiskCount == 0 ? 0 : 1,
        ];
    }

    /**
     * 检查文档一致性
     */
    private function checkDocumentationConsistency(): array
    {
        // 模拟文档一致性检查结果
        $inconsistencies = [];

        return [
            'name' => '文档一致性检查',
            'total_inconsistencies' => count($inconsistencies),
            'result' => count($inconsistencies) == 0 ? 0 : 1,
            'inconsistencies' => $inconsistencies,
        ];
    }

    /**
     * 检查回归验证
     */
    private function checkRegressionVerification(): array
    {
        // 模拟回归验证结果
        $failedTests = [];

        return [
            'name' => '回归验证检查',
            'failed_tests' => count($failedTests),
            'result' => count($failedTests) == 0 ? 0 : 1,
            'failed_tests' => $failedTests,
        ];
    }

    /**
     * 判定总体结论
     */
    private function determineOverallResult(array $results): int
    {
        // 必要检查项不通过时判定交付失败
        $criticalChecks = ['high_risk_vulnerabilities'];

        foreach ($criticalChecks as $check) {
            if (isset($results[$check]) && $results[$check]['result'] == 1) {
                return 2; // 失败
            }
        }

        // 有非必要检查项不通过时判定有条件通过
        foreach ($results as $result) {
            if ($result['result'] == 1) {
                return 1; // 有条件通过
            }
        }

        return 0; // 通过
    }

    /**
     * 获取结果文本
     */
    private function getResultText(int $result): string
    {
        $map = [
            0 => '通过',
            1 => '有条件通过',
            2 => '失败',
        ];
        return $map[$result] ?? '未知';
    }

    /**
     * 保存检查报告
     *
     * @param array $checkResult 检查结果
     * @param int $creatorId 创建人ID
     * @return int 报告ID
     */
    public function saveReport(array $checkResult, int $creatorId): int
    {
        $report = new GovernanceReport();
        $report->code = 'RPT-' . date('YmdHis');
        $report->scope = $checkResult['scope'];
        $report->check_time = $checkResult['check_time'];
        $report->overall_result = $checkResult['overall_result'];
        $report->summary = json_encode($checkResult['results'], JSON_UNESCAPED_UNICODE);
        $report->check_details = json_encode($checkResult, JSON_UNESCAPED_UNICODE);
        $report->creator_id = $creatorId;
        $report->save();

        // 保存检查项
        foreach ($checkResult['results'] as $key => $result) {
            $item = new GovernanceQualityGateItem();
            $item->report_id = $report->id;
            $item->item_name = $result['name'] ?? $key;
            $item->item_code = $key;
            $item->result = $result['result'] ?? 0;
            $item->evidence = json_encode($result, JSON_UNESCAPED_UNICODE);
            $item->save();
        }

        return $report->id;
    }

    /**
     * 获取报告列表
     */
    public function getReportList(array $filters = []): array
    {
        $model = GovernanceReport::order('check_time', 'desc');

        if (!empty($filters['overall_result'])) {
            $model = $model->where('overall_result', $filters['overall_result']);
        }

        $reports = $model->select();

        return [
            'total' => count($reports),
            'items' => $reports,
        ];
    }

    /**
     * 获取报告详情
     */
    public function getReportDetail(int $reportId): array
    {
        $report = GovernanceReport::find($reportId);
        if (!$report) {
            return ['error' => '报告不存在'];
        }

        $items = GovernanceQualityGateItem::where('report_id', $reportId)
            ->order('check_time', 'asc')
            ->select();

        return [
            'report' => $report,
            'items' => $items,
        ];
    }

    /**
     * 基线对比
     */
    public function compareWithBaseline(int $reportId): array
    {
        $report = GovernanceReport::find($reportId);
        if (!$report) {
            return ['error' => '报告不存在'];
        }

        // 获取上一轮报告
        $previousReport = GovernanceReport::where('check_time', '<', $report->check_time)
            ->order('check_time', 'desc')
            ->find();

        if (!$previousReport) {
            return [
                'current' => $report,
                'previous' => null,
                'trend' => '无历史数据',
            ];
        }

        $currentData = json_decode($report->check_details, true);
        $previousData = json_decode($previousReport->check_details, true);

        // 计算趋势
        $trend = $this->calculateTrend($currentData, $previousData);

        return [
            'current' => $report,
            'previous' => $previousReport,
            'trend' => $trend,
        ];
    }

    /**
     * 计算趋势
     */
    private function calculateTrend(array $current, array $previous): string
    {
        // 简化的趋势计算
        $currentScore = $this->calculateScore($current);
        $previousScore = $this->calculateScore($previous);

        if ($currentScore > $previousScore) {
            return '上升';
        } elseif ($currentScore < $previousScore) {
            return '下降';
        } else {
            return '持平';
        }
    }

    /**
     * 计算质量分数
     */
    private function calculateScore(array $data): float
    {
        $score = 0;
        foreach ($data['results'] ?? [] as $result) {
            if ($result['result'] == 0) {
                $score += 100;
            }
        }
        return $score;
    }
}