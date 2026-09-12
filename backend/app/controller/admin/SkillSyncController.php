<?php

namespace app\controller\admin;

use app\service\SkillSyncService;

/**
 * 技能文件同步控制器
 *
 * 提供技能文件同步的 API 接口。
 */
class SkillSyncController extends BaseController
{
    /**
     * 执行技能文件同步
     *
     * @return \think\Response 返回同步结果
     */
    public function sync()
    {
        $dryRun = (bool)request()->post('dry_run', false);

        $service = new SkillSyncService();
        $report = $service->sync([
            'dry_run' => $dryRun,
        ]);

        return $this->success($report, $dryRun ? '试运行完成' : '同步完成');
    }

    /**
     * 获取同步报告
     *
     * @return \think\Response 返回同步报告
     */
    public function getReport()
    {
        $reportId = (int)request()->get('report_id', 0);

        $service = new SkillSyncService();
        $report = $service->getReport($reportId);

        return $this->success($report);
    }
}