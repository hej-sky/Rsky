<?php

namespace app\controller\admin;

use app\constants\SystemConstants;
use app\model\GovernanceDefect;

/**
 * 缺陷清单管理控制器
 *
 * 负责后台缺陷清单的增删改查、状态控制、修复验证等操作。
 * 继承自 BaseController，复用通用的模型查询与响应方法。
 *
 * 安全规则：
 * - 缺陷编号（code）必须唯一
 * - 状态流转需符合业务规则
 * - 修复验证需记录操作日志
 */
class GovernanceDefectController extends BaseController
{
    protected string $modelName = GovernanceDefect::class;
    protected string $notFoundMessage = '缺陷记录不存在';

    /**
     * 获取缺陷清单列表
     *
     * 支持按关键词（标题、缺陷编号）、状态、严重程度、所属模块进行筛选。
     *
     * @return \think\Response 成功时返回分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|code|location'],
            ['field' => 'status'],
            ['field' => 'severity'],
            ['field' => 'module']
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取缺陷清单详情
     *
     * @param int $id 缺陷ID
     * @return \think\Response 成功时返回缺陷详情，不存在时返回错误
     */
    public function detail($id)
    {
        $defect = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($defect);
    }

    /**
     * 添加缺陷记录
     *
     * 验证缺陷编号唯一性后创建新记录。
     *
     * @return \think\Response 成功时返回新建的缺陷数据，失败时返回错误信息
     */
    public function add()
    {
        $data = request()->only(['code', 'title', 'location', 'phenomenon', 'impact', 'suggestion', 'module', 'severity']);

        if (empty($data['code'])) {
            return $this->error('缺陷编号不能为空');
        }
        if (empty($data['title'])) {
            return $this->error('缺陷标题不能为空');
        }
        if (empty($data['location'])) {
            return $this->error('代码位置不能为空');
        }
        if (empty($data['phenomenon'])) {
            return $this->error('现象描述不能为空');
        }
        if (empty($data['module'])) {
            return $this->error('所属模块不能为空');
        }

        // 校验缺陷编号唯一性
        $exists = GovernanceDefect::where('code', $data['code'])->find();
        if ($exists) {
            return $this->error('缺陷编号已存在');
        }

        $data['creator_id'] = $this->getAdminId() ?? SystemConstants::SUPER_ADMIN_ID;
        $data['status'] = 0; // 新增缺陷默认待确认

        $defect = GovernanceDefect::create($data);
        return $this->success($defect, '添加成功');
    }

    /**
     * 编辑缺陷记录
     *
     * 支持修改缺陷的标题、位置、现象、影响、建议、模块、严重程度等。
     * 缺陷编号不可修改。
     *
     * @param int $id 缺陷ID
     * @return \think\Response 成功时返回更新后的缺陷数据，失败时返回错误信息
     */
    public function edit($id)
    {
        $defect = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['title', 'location', 'phenomenon', 'impact', 'suggestion', 'module', 'severity']);

        if (empty($data['title'])) {
            return $this->error('缺陷标题不能为空');
        }
        if (empty($data['location'])) {
            return $this->error('代码位置不能为空');
        }
        if (empty($data['phenomenon'])) {
            return $this->error('现象描述不能为空');
        }
        if (empty($data['module'])) {
            return $this->error('所属模块不能为空');
        }

        $defect->save($data);
        return $this->success($defect, '编辑成功');
    }

    /**
     * 删除缺陷记录
     *
     * @param int $id 缺陷ID
     * @return \think\Response 成功时返回删除成功提示，失败时返回错误信息
     */
    public function delete($id)
    {
        $defect = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $defect->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 修改缺陷状态
     *
     * 支持状态流转：待确认→已确认→修复中→待验证→已修复→关闭
     * 支持回退：已修复→已回退
     *
     * @param int $id 缺陷ID
     * @return \think\Response 成功时返回状态修改成功提示，失败时返回错误信息
     */
    public function updateStatus($id)
    {
        $defect = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $status = (int)request()->post('status', 0);

        // 校验状态值
        if (!in_array($status, [0, 1, 2, 3, 4, 5, 6])) {
            return $this->error('无效的状态值');
        }

        // 校验状态流转
        if (!$this->isValidStatusTransition($defect->status, $status)) {
            return $this->error('无效的状态流转');
        }

        $defect->status = $status;

        // 设置时间字段
        switch ($status) {
            case 1: // 已确认
                $defect->confirm_time = date('Y-m-d H:i:s');
                break;
            case 4: // 已修复
                $defect->fix_time = date('Y-m-d H:i:s');
                break;
            case 6: // 关闭
                $defect->close_time = date('Y-m-d H:i:s');
                break;
        }

        $defect->save();
        return $this->success(null, '状态修改成功');
    }

    /**
     * 校验状态流转是否有效
     */
    private function isValidStatusTransition(int $fromStatus, int $toStatus): bool
    {
        $validTransitions = [
            0 => [1],           // 待确认 → 已确认
            1 => [2, 6],        // 已确认 → 修复中/关闭
            2 => [3],           // 修复中 → 待验证
            3 => [4, 5],        // 待验证 → 已修复/已回退
            4 => [5, 6],        // 已修复 → 已回退/关闭
            5 => [2, 6],        // 已回退 → 修复中/关闭
            6 => [],            // 关闭 → 无
        ];

        return in_array($toStatus, $validTransitions[$fromStatus] ?? []);
    }

    /**
     * 获取缺陷统计
     *
     * 按状态、严重程度、所属模块聚合，供治理看板使用。
     *
     * @return \think\Response 统计结果
     */
    public function getStats()
    {
        $total = GovernanceDefect::count();
        // 未关闭（已修复=4、关闭=6 之外）视为处理中
        $open = GovernanceDefect::whereNotIn('status', [4, 6])->count();
        $fixed = GovernanceDefect::where('status', 4)->count();

        $statusStats = GovernanceDefect::field('status, COUNT(*) AS count')
            ->group('status')
            ->select()
            ->toArray();

        $severityStats = GovernanceDefect::field('severity, COUNT(*) AS count')
            ->group('severity')
            ->select()
            ->toArray();

        $moduleStats = GovernanceDefect::field('module, COUNT(*) AS count')
            ->group('module')
            ->order('count', 'desc')
            ->limit(10)
            ->select()
            ->toArray();

        return $this->success([
            'total' => $total,
            'open' => $open,
            'fixed' => $fixed,
            'by_status' => $statusStats,
            'by_severity' => $severityStats,
            'by_module' => $moduleStats,
        ]);
    }

    public function checkCodeUnique()
    {
        $code = request()->get('code', '');
        if (empty($code)) {
            return $this->success(['is_unique' => true]);
        }

        $exists = GovernanceDefect::where('code', $code)->find();
        return $this->success(['is_unique' => $exists ? false : true]);
    }
}