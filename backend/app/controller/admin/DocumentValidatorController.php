<?php

namespace app\controller\admin;

use app\service\DocumentValidatorService;

/**
 * 文档校验器控制器
 *
 * 提供文档校验的 API 接口。
 */
class DocumentValidatorController extends BaseController
{
    /**
     * 执行文档校验
     *
     * 注意：方法名不能为 validate()，会与 ThinkPHP 控制器基类的 validate() 签名冲突。
     *
     * @return \think\Response 返回校验结果
     */
    public function validateDocs()
    {
        $service = new DocumentValidatorService();
        $report = $service->validate();

        return $this->success($report, '校验完成');
    }

    /**
     * 获取校验报告
     *
     * @return \think\Response 返回校验报告
     */
    public function getReport()
    {
        $reportId = (int)request()->get('report_id', 0);

        $service = new DocumentValidatorService();
        $report = $service->getReport($reportId);

        return $this->success($report);
    }
}