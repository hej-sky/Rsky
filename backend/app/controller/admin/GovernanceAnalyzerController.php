<?php

namespace app\controller\admin;

use app\service\GovernanceAnalyzerService;

/**
 * 规范分析器控制器
 *
 * 提供规范分析的 API 接口，扫描代码结构、路由、插件约定，生成差距清单。
 */
class GovernanceAnalyzerController extends BaseController
{
    /**
     * 执行规范分析
     *
     * @return \think\Response 返回分析结果
     */
    public function analyze()
    {
        $scope = request()->post('scope', 'all');
        $incremental = (bool)request()->post('incremental', false);

        $service = new GovernanceAnalyzerService();
        $result = $service->analyze([
            'scope' => $scope,
            'incremental' => $incremental,
        ]);

        return $this->success($result, '分析完成');
    }

    /**
     * 获取差距清单
     *
     * @return \think\Response 返回差距清单
     */
    public function gaps()
    {
        $analysisId = request()->get('analysis_id', '');
        $type = request()->get('type', '');

        $model = new \app\model\GovernanceStandardGaps();

        if (!empty($analysisId)) {
            $model = $model->where('analysis_id', $analysisId);
        }

        if ($type !== '') {
            $model = $model->where('type', $type);
        }

        $gaps = $model->order('create_time', 'desc')->select();

        return $this->success([
            'total' => count($gaps),
            'items' => $gaps,
        ]);
    }

    /**
     * 保存差距清单
     *
     * @return \think\Response 返回保存结果
     */
    public function saveGaps()
    {
        $analysisId = request()->post('analysis_id', '');
        $gaps = request()->post('gaps/a', []);

        if (empty($analysisId)) {
            return $this->error('分析批次ID不能为空');
        }

        if (empty($gaps)) {
            return $this->error('差距清单不能为空');
        }

        $service = new GovernanceAnalyzerService();
        $count = $service->saveGaps([
            'analysis_id' => $analysisId,
            'gaps' => $gaps,
        ]);

        return $this->success(['count' => $count], '保存成功');
    }
}