<?php

namespace app\middleware;

use app\model\AdminOperationLog;
use app\service\OperationLogService;
use think\Request;
use think\Response;

/**
 * 操作日志中间件
 * 
 * 自动记录后台管理人员的操作日志
 * 在请求完成后异步记录日志，不影响业务性能
 */
class OperationLog
{
    /**
     * 排除的路由（不记录日志）
     */
    protected $excludeRoutes = [
        'admin/auth/login',
        'admin/auth/logout',
        'admin/auth/captcha',
        'admin/auth/info',
    ];
    
    /**
     * 排除的HTTP方法
     */
    protected $excludeMethods = [
        'OPTIONS',
    ];
    
    /**
     * 处理请求
     * 
     * @param Request $request
     * @param \Closure $next
     * @return Response
     */
    public function handle(Request $request, \Closure $next): Response
    {
        // 执行请求
        $response = $next($request);
        
        // 判断是否需要记录日志
        if ($this->shouldLog($request, $response)) {
            // 在响应发送后记录日志（不影响响应速度）
            register_shutdown_function(function () use ($request, $response) {
                $this->recordLog($request, $response);
            });
        }
        
        return $response;
    }
    
    /**
     * 判断是否需要记录日志
     * 
     * @param Request $request
     * @param Response $response
     * @return bool
     */
    protected function shouldLog(Request $request, Response $response): bool
    {
        // 排除OPTIONS请求
        if (in_array($request->method(), $this->excludeMethods)) {
            return false;
        }
        
        // 获取当前路由
        $routePath = $this->getRoutePath($request);
        
        // 排除特定路由
        foreach ($this->excludeRoutes as $excludeRoute) {
            if (strpos($routePath, $excludeRoute) !== false) {
                return false;
            }
        }
        
        // 只记录后台管理路由（以admin/开头）
        if (strpos($routePath, 'admin/') !== 0) {
            return false;
        }
        
        // 只记录有管理员ID的请求
        if (empty($request->admin_id)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * 记录操作日志
     * 
     * @param Request $request
     * @param Response $response
     * @return void
     */
    protected function recordLog(Request $request, Response $response): void
    {
        try {
            $routePath = $this->getRoutePath($request);
            $method = $request->method();
            
            // 解析操作类型、模块、动作
            $operationType = AdminOperationLog::parseOperationType($routePath, $method);
            $module = AdminOperationLog::parseModule($routePath);
            $action = AdminOperationLog::parseAction($routePath);
            
            // 获取请求数据（排除敏感字段）
            $requestData = $this->getRequestData($request);
            
            // 判断操作结果
            $statusCode = $response->getCode();
            $status = ($statusCode >= 200 && $statusCode < 300) ? 1 : 0;
            $errorMessage = $status === 0 ? $response->getData()['message'] ?? 'Unknown error' : null;
            
            // 记录日志
            $logService = new OperationLogService();
            $logService->log([
                'admin_id' => $request->admin_id ?? 0,
                'admin_name' => $request->admin_name ?? 'Unknown',
                'operation_type' => $operationType,
                'module' => $module,
                'action' => $action,
                'request_url' => $request->url(),
                'request_method' => $method,
                'request_data' => $requestData,
                'ip' => $request->ip(),
                'user_agent' => $request->header('user-agent', ''),
                'status' => $status,
                'error_message' => $errorMessage,
            ]);
        } catch (\Exception $e) {
            // 日志记录失败不影响业务
            error_log('Operation log record failed: ' . $e->getMessage());
        }
    }
    
    /**
     * 获取路由路径
     * 
     * @param Request $request
     * @return string
     */
    protected function getRoutePath(Request $request): string
    {
        // 优先使用路由变量
        $controller = $request->controller();
        $action = $request->action();
        
        if ($controller && $action) {
            // 转换控制器名为小写短横线格式
            $controllerName = $this->camelToSnake($controller);
            return strtolower($controllerName . '/' . $action);
        }
        
        // 降级使用URL路径
        $path = $request->pathinfo();
        return ltrim($path, '/');
    }
    
    /**
     * 驼峰转下划线
     * 
     * @param string $string
     * @return string
     */
    protected function camelToSnake(string $string): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $string));
    }
    
    /**
     * 获取请求数据（排除敏感字段）
     * 
     * @param Request $request
     * @return string|null
     */
    protected function getRequestData(Request $request): ?string
    {
        // 排除敏感字段
        $excludeFields = [
            'password',
            'password_confirmation',
            'old_password',
            'new_password',
            'token',
            'access_token',
            'refresh_token',
        ];
        
        $data = $request->param();
        
        // 过滤敏感字段
        foreach ($excludeFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '***';
            }
        }
        
        // 如果是GET请求，不记录参数
        if ($request->method() === 'GET') {
            return null;
        }
        
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
