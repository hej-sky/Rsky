<?php

namespace app\controller\admin;

use app\constants\SystemConstants;
use app\model\GovernanceStandard;

/**
 * 规范条款管理控制器
 *
 * 负责后台规范条款的增删改查、状态控制等操作。
 * 继承自 BaseController，复用通用的模型查询与响应方法。
 *
 * 安全规则：
 * - 条款编号（code）必须唯一
 * - 状态变更需记录操作日志
 */
class GovernanceStandardController extends BaseController
{
    protected string $modelName = GovernanceStandard::class;
    protected string $notFoundMessage = '规范条款不存在';

    /**
     * 获取规范条款列表
     *
     * 支持按关键词（标题、条款编号）和状态、适用范围进行筛选。
     *
     * @return \think\Response 成功时返回分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|code'],
            ['field' => 'status'],
            ['field' => 'scope']
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取规范条款详情
     *
     * @param int $id 条款ID
     * @return \think\Response 成功时返回条款详情，不存在时返回错误
     */
    public function detail($id)
    {
        $standard = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($standard);
    }

    /**
     * 添加规范条款
     *
     * 验证条款编号唯一性后创建新条款。
     *
     * @return \think\Response 成功时返回新建的条款数据，失败时返回错误信息
     */
    public function add()
    {
        $data = request()->only(['code', 'title', 'content', 'scope', 'positive_example', 'negative_example', 'rationale']);

        if (empty($data['code'])) {
            return $this->error('条款编号不能为空');
        }
        if (empty($data['title'])) {
            return $this->error('条款标题不能为空');
        }
        if (empty($data['content'])) {
            return $this->error('条款内容不能为空');
        }

        // 校验条款编号唯一性
        $exists = GovernanceStandard::where('code', $data['code'])->find();
        if ($exists) {
            return $this->error('条款编号已存在');
        }

        $data['creator_id'] = $this->getAdminId() ?? SystemConstants::SUPER_ADMIN_ID;
        $data['status'] = 0; // 新增条款默认待确认

        $standard = GovernanceStandard::create($data);
        return $this->success($standard, '添加成功');
    }

    /**
     * 编辑规范条款
     *
     * 支持修改条款的标题、内容、适用范围、示例等。
     * 条款编号不可修改。
     *
     * @param int $id 条款ID
     * @return \think\Response 成功时返回更新后的条款数据，失败时返回错误信息
     */
    public function edit($id)
    {
        $standard = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['title', 'content', 'scope', 'positive_example', 'negative_example', 'rationale', 'status']);

        if (empty($data['title'])) {
            return $this->error('条款标题不能为空');
        }
        if (empty($data['content'])) {
            return $this->error('条款内容不能为空');
        }

        $standard->save($data);
        return $this->success($standard, '编辑成功');
    }

    /**
     * 删除规范条款
     *
     * @param int $id 条款ID
     * @return \think\Response 成功时返回删除成功提示，失败时返回错误信息
     */
    public function delete($id)
    {
        $standard = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $standard->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 修改规范条款状态
     *
     * 支持待确认、生效、废弃三种状态切换。
     *
     * @param int $id 条款ID
     * @return \think\Response 成功时返回状态修改成功提示，失败时返回错误信息
     */
    public function updateStatus($id)
    {
        $standard = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $status = (int)request()->post('status', 0);

        if (!in_array($status, [0, 1, 2])) {
            return $this->error('无效的状态值');
        }

        $standard->status = $status;
        if ($status == 2) {
            $standard->discard_time = date('Y-m-d H:i:s');
        }
        $standard->save();
        return $this->success(null, '状态修改成功');
    }

    /**
     * 校验条款编号唯一性
     *
     * 用于前端表单实时校验。
     *
     * @return \think\Response 返回校验结果
     */
    public function checkCodeUnique()
    {
        $code = request()->get('code', '');
        if (empty($code)) {
            return $this->success(['is_unique' => true]);
        }

        $exists = GovernanceStandard::where('code', $code)->find();
        return $this->success(['is_unique' => $exists ? false : true]);
    }
}