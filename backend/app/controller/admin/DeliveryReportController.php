<?php

namespace app\controller\admin;

use app\service\QualityGateService;

/**
 * 交付检查报告控制器
 *
 * 提供交付检查报告的 API 接口。
 */
class DeliveryReportController extends BaseController
{
    protected string $modelName = \app\model\GovernanceReport::class;
    protected string $notFoundMessage = '报告不存在';

    /**
     * 获取报告列表
     *
     * @return \think\Response 返回报告列表
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'code'],
            ['field' => 'overall_result'],
        ], [['check_time', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取报告详情
     *
     * @param int $id 报告ID
     * @return \think\Response 返回报告详情
     */
    public function detail($id)
    {
        $service = new QualityGateService();
        $detail = $service->getReportDetail($id);

        if (isset($detail['error'])) {
            return $this->error($detail['error']);
        }

        return $this->success($detail);
    }

    /**
     * 删除报告
     *
     * @param int $id 报告ID
     * @return \think\Response 返回删除结果
     */
    public function delete($id)
    {
        $report = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $report->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 基线对比
     *
     * @param int $id 报告ID
     * @return \think\Response 返回对比结果
     */
    public function compare($id)
    {
        $service = new QualityGateService();
        $result = $service->compareWithBaseline($id);

        if (isset($result['error'])) {
            return $this->error($result['error']);
        }

        return $this->success($result);
    }

    /**
     * 获取质量趋势
     *
     * @return \think\Response 返回趋势数据
     */
    public function getTrend()
    {
        $reports = \app\model\GovernanceReport::order('check_time', 'asc')
            ->limit(30)
            ->select();

        $trendData = [];
        foreach ($reports as $report) {
            $trendData[] = [
                'time' => $report->check_time,
                'score' => $this->calculateScore($report),
                'result' => $report->overall_result,
            ];
        }

        return $this->success([
            'trend' => $trendData,
        ]);
    }

    /**
     * 计算质量分数
     */
    private function calculateScore($report): float
    {
        $items = \app\model\GovernanceQualityGateItem::where('report_id', $report->id)
            ->select();

        $total = count($items);
        $pass = $items->where('result', 0)->count();

        return $total > 0 ? round($pass / $total * 100, 2) : 100;
    }
}