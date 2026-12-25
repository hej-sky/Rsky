<?php

namespace app\service;

use app\library\QueryHelper;
use app\model\AdminOperationLog;

/**
 * 操作日志服务
 * 
 * 提供操作日志的记录、查询、清理等功能
 */
class OperationLogService
{
    /**
     * 记录操作日志
     * 
     * @param array $data 日志数据
     * @return bool
     */
    public function log(array $data): bool
    {
        try {
            $log = new AdminOperationLog();
            $log->admin_id = $data['admin_id'] ?? 0;
            $log->admin_name = $data['admin_name'] ?? 'Unknown';
            $log->operation_type = $data['operation_type'] ?? AdminOperationLog::TYPE_OTHER;
            $log->module = $data['module'] ?? 'unknown';
            $log->action = $data['action'] ?? 'unknown';
            $log->request_url = $data['request_url'] ?? '';
            $log->request_method = $data['request_method'] ?? 'GET';
            $log->request_data = $data['request_data'] ?? null;
            $log->ip = $data['ip'] ?? '';
            $log->user_agent = $data['user_agent'] ?? '';
            $log->status = $data['status'] ?? 1;
            $log->error_message = $data['error_message'] ?? null;
            
            return $log->save();
        } catch (\Exception $e) {
            // 日志记录失败不应影响业务流程
            return false;
        }
    }
    
    /**
     * 获取日志列表
     * 
     * @param array $params 查询参数
     * @return array
     */
    public function getList(array $params): array
    {
        // 与 PaginatorTrait 保持一致的分页边界，避免非法 limit 导致大结果集查询
        $page = max(1, (int)($params['page'] ?? 1));
        $limit = max(1, min(100, (int)($params['limit'] ?? 10)));

        $query = AdminOperationLog::order('create_time', 'desc');
        
        // 筛选条件
        if (!empty($params['admin_id'])) {
            $query->where('admin_id', $params['admin_id']);
        }
        
        if (!empty($params['admin_name'])) {
            // 转义 % 与 _，避免用户输入被当作 LIKE 通配符放大查询范围
            $query->where('admin_name', 'like', QueryHelper::contains((string) $params['admin_name']));
        }
        
        if (!empty($params['operation_type'])) {
            $query->where('operation_type', $params['operation_type']);
        }
        
        if (!empty($params['module'])) {
            $query->where('module', $params['module']);
        }
        
        if (!empty($params['status'])) {
            $query->where('status', $params['status']);
        }
        
        if (!empty($params['start_time'])) {
            $query->where('create_time', '>=', $params['start_time']);
        }
        
        if (!empty($params['end_time'])) {
            $query->where('create_time', '<=', $params['end_time']);
        }
        
        $total = $query->count();
        $list = $query->page($page, $limit)->select()->toArray();
        
        // 添加操作类型文本和状态文本
        foreach ($list as &$item) {
            $item['operation_type_text'] = AdminOperationLog::getTypeMap()[$item['operation_type']] ?? '未知';
            $item['status_text'] = $item['status'] == 1 ? '成功' : '失败';
        }
        
        return [
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit
        ];
    }
    
    /**
     * 获取日志详情
     * 
     * @param int $id 日志ID
     * @return array|null
     */
    public function getDetail(int $id): ?array
    {
        $log = AdminOperationLog::find($id);
        if (!$log) {
            return null;
        }
        
        $data = $log->toArray();
        $data['operation_type_text'] = AdminOperationLog::getTypeMap()[$data['operation_type']] ?? '未知';
        $data['status_text'] = $data['status'] == 1 ? '成功' : '失败';
        
        // 解析请求数据JSON
        if (!empty($data['request_data'])) {
            $data['request_data_array'] = json_decode($data['request_data'], true);
        }
        
        return $data;
    }
    
    /**
     * 清理旧日志
     * 
     * @param int $days 保留天数，默认30天
     * @return int 删除的记录数
     */
    public function clean(int $days = 30): int
    {
        $cutoffTime = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        return AdminOperationLog::where('create_time', '<', $cutoffTime)->delete();
    }
    
    /**
     * 获取统计信息
     * 
     * @return array
     */
    public function getStats(): array
    {
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        
        return [
            'total' => AdminOperationLog::count(),
            'today' => AdminOperationLog::whereDay('create_time', $today)->count(),
            'yesterday' => AdminOperationLog::whereDay('create_time', $yesterday)->count(),
            'success' => AdminOperationLog::where('status', 1)->count(),
            'failed' => AdminOperationLog::where('status', 0)->count(),
        ];
    }
    
    /**
     * 获取所有模块列表
     * 
     * @return array
     */
    public function getModules(): array
    {
        return AdminOperationLog::distinct(true)->column('module');
    }
    
    /**
     * 获取所有操作类型
     * 
     * @return array
     */
    public function getOperationTypes(): array
    {
        return AdminOperationLog::getTypeMap();
    }
}
