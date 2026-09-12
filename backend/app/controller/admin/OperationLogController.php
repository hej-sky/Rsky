<?php

namespace app\controller\admin;

use app\service\OperationLogService;
use think\App;
use think\Request;

/**
 * 操作日志控制器
 * 
 * 提供后台操作日志的查询、详情、清理等功能
 */
class OperationLogController extends BaseController
{
    protected OperationLogService $service;
    
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->service = new OperationLogService();
    }
    
    /**
     * 获取日志列表
     * 
     * @param Request $request
     * @return \think\response\Json
     */
    public function list(Request $request)
    {
        $params = $request->param();
        
        // 分页参数
        $page = (int)($params['page'] ?? 1);
        $limit = (int)($params['limit'] ?? 10);
        
        // 筛选参数
        $filters = [
            'page' => $page,
            'limit' => $limit,
            'admin_id' => $params['admin_id'] ?? null,
            'admin_name' => $params['admin_name'] ?? null,
            'operation_type' => $params['operation_type'] ?? null,
            'module' => $params['module'] ?? null,
            'status' => $params['status'] ?? null,
            'start_time' => $params['start_time'] ?? null,
            'end_time' => $params['end_time'] ?? null,
        ];
        
        $result = $this->service->getList($filters);
        
        return $this->success($result);
    }
    
    /**
     * 获取日志详情
     * 
     * @param int $id 日志ID
     * @return \think\response\Json
     */
    public function detail(int $id)
    {
        $detail = $this->service->getDetail($id);
        
        if (!$detail) {
            return $this->error('日志不存在');
        }
        
        return $this->success($detail);
    }
    
    /**
     * 清理旧日志
     * 
     * @param Request $request
     * @return \think\response\Json
     */
    public function clean(Request $request)
    {
        $days = (int)($request->param('days', 30));
        
        if ($days < 1) {
            return $this->error('保留天数必须大于0');
        }
        
        $deleted = $this->service->clean($days);
        
        return $this->success([
            'deleted_count' => $deleted,
            'days' => $days
        ], "成功清理 {$deleted} 条 {$days} 天前的日志");
    }
    
    /**
     * 获取统计信息
     * 
     * @return \think\response\Json
     */
    public function stats()
    {
        $stats = $this->service->getStats();
        
        return $this->success($stats);
    }
    
    /**
     * 获取模块列表
     * 
     * @return \think\response\Json
     */
    public function modules()
    {
        $modules = $this->service->getModules();
        
        return $this->success($modules);
    }
    
    /**
     * 获取操作类型列表
     * 
     * @return \think\response\Json
     */
    public function operationTypes()
    {
        $types = $this->service->getOperationTypes();
        
        return $this->success($types);
    }
}
