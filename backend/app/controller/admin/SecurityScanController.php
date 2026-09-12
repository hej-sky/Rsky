<?php

namespace app\controller\admin;

use app\service\SecurityScanService;

/**
 * 安全扫描控制器
 *
 * 提供敏感信息检测、漏洞扫描的 API 接口。
 */
class SecurityScanController extends BaseController
{
    /**
     * 执行敏感信息检测
     *
     * @return \think\Response 返回检测结果
     */
    public function detectSecrets()
    {
        $service = new SecurityScanService();
        $result = $service->detectSecrets();

        return $this->success($result, '检测完成');
    }

    /**
     * 获取敏感信息检测结果
     *
     * @return \think\Response 返回检测结果列表
     */
    public function getSecretFindings()
    {
        $status = (int)request()->get('status', -1);

        $service = new SecurityScanService();
        $findings = $service->getFindings($status);

        return $this->success([
            'total' => count($findings),
            'items' => $findings,
        ]);
    }

    /**
     * 保存敏感信息检测结果
     *
     * @return \think\Response 返回保存结果
     */
    public function saveSecretFindings()
    {
        $findings = request()->post('findings/a', []);

        if (empty($findings)) {
            return $this->error('检测结果不能为空');
        }

        $service = new SecurityScanService();
        $count = $service->saveFindings($findings);

        return $this->success(['count' => $count], '保存成功');
    }

    /**
     * 执行 SQL 注入扫描
     *
     * @return \think\Response 返回扫描结果
     */
    public function detectSqlInjection()
    {
        $service = new SecurityScanService();
        $result = $service->detectSqlInjection();

        return $this->success([
            'total' => count($result),
            'items' => $result,
        ]);
    }

    /**
     * 执行 XSS 扫描
     *
     * @return \think\Response 返回扫描结果
     */
    public function detectXss()
    {
        $service = new SecurityScanService();
        $result = $service->detectXss();

        return $this->success([
            'total' => count($result),
            'items' => $result,
        ]);
    }

    /**
     * 执行 CSRF 扫描
     *
     * @return \think\Response 返回扫描结果
     */
    public function detectCsrf()
    {
        $service = new SecurityScanService();
        $result = $service->detectCsrf();

        return $this->success([
            'total' => count($result),
            'items' => $result,
        ]);
    }

    /**
     * 执行全量安全扫描
     *
     * @return \think\Response 返回扫描结果
     */
    public function fullScan()
    {
        $service = new SecurityScanService();
        $result = $service->fullScan();

        return $this->success($result, '全量扫描完成');
    }
}