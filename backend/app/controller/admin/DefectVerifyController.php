<?php

namespace app\controller\admin;

use app\service\DefectVerifyService;

/**
 * 缺陷验证控制器
 *
 * 提供修复验证的 API 接口。
 */
class DefectVerifyController extends BaseController
{
    /**
     * 执行修复验证
     *
     * @param int $id 缺陷ID
     * @return \think\Response 返回验证结果
     */
    public function verify($id)
    {
        $data = request()->only(['before_result', 'after_result', 'verify_steps', 'verifier']);

        if (empty($data['before_result'])) {
            return $this->error('修复前结果不能为空');
        }
        if (empty($data['after_result'])) {
            return $this->error('修复后结果不能为空');
        }
        if (empty($data['verify_steps'])) {
            return $this->error('验证步骤不能为空');
        }

        $data['verifier'] = $data['verifier'] ?? $this->getAdminId();

        $service = new DefectVerifyService();
        $result = $service->verify($id, $data);

        if ($result['success']) {
            return $this->success($result, '验证通过');
        } else {
            return $this->error($result['message']);
        }
    }

    /**
     * 获取验证记录
     *
     * @param int $id 缺陷ID
     * @return \think\Response 返回验证记录列表
     */
    public function getRecords($id)
    {
        $service = new DefectVerifyService();
        $records = $service->getRecords($id);

        return $this->success($records);
    }

    /**
     * 回退修复
     *
     * @param int $id 缺陷ID
     * @return \think\Response 返回回退结果
     */
    public function rollback($id)
    {
        $reason = request()->post('reason', '');

        if (empty($reason)) {
            return $this->error('回退原因不能为空');
        }

        $service = new DefectVerifyService();
        $result = $service->rollback($id, $reason);

        if ($result['success']) {
            return $this->success($result, '已回退');
        } else {
            return $this->error($result['message']);
        }
    }
}