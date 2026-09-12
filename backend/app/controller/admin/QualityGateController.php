<?php

namespace app\controller\admin;

use app\service\QualityGateService;

/**
 * 质量门禁控制器
 *
 * 提供质量门禁检查的 API 接口。
 */
class QualityGateController extends BaseController
{
    /**
     * 执行质量门禁检查
     *
     * @return \think\Response 返回检查结果
     */
    public function execute()
    {
        $scope = request()->post('scope', 'all');

        $service = new QualityGateService();
        $result = $service->execute([
            'scope' => $scope,
        ]);

        return $this->success($result, '检查完成');
    }

    /**
     * 获取检查结果
     *
     * @return \think\Response 返回检查结果
     */
    public function getResult()
    {
        $scope = request()->get('scope', 'all');

        $service = new QualityGateService();
        $result = $service->execute([
            'scope' => $scope,
        ]);

        return $this->success($result);
    }

    /**
     * 保存检查报告
     *
     * @return \think\Response 返回保存结果
     */
    public function saveReport()
    {
        $scope = request()->post('scope', 'all');

        $service = new QualityGateService();
        $result = $service->execute([
            'scope' => $scope,
        ]);

        $reportId = $service->saveReport($result, $this->getAdminId());

        return $this->success([
            'report_id' => $reportId,
            'overall_result' => $result['overall_result'],
            'overall_result_text' => $result['overall_result_text'],
        ], '报告已保存');
    }
}