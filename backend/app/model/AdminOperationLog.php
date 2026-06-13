<?php

namespace app\model;

use think\Model;

/**
 * 后台操作日志模型
 * 
 * 记录后台管理人员的所有操作，包括登录、添加、编辑、删除、配置等操作
 */
class AdminOperationLog extends Model
{
    protected $name = 'admin_operation_log';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false; // 日志不需要更新时间
    
    // 操作类型常量
    const TYPE_LOGIN = 'login';
    const TYPE_LOGOUT = 'logout';
    const TYPE_ADD = 'add';
    const TYPE_EDIT = 'edit';
    const TYPE_DELETE = 'delete';
    const TYPE_CONFIG = 'config';
    const TYPE_OTHER = 'other';
    
    /**
     * 操作类型映射
     */
    protected static $typeMap = [
        self::TYPE_LOGIN => '登录',
        self::TYPE_LOGOUT => '退出',
        self::TYPE_ADD => '添加',
        self::TYPE_EDIT => '编辑',
        self::TYPE_DELETE => '删除',
        self::TYPE_CONFIG => '配置',
        self::TYPE_OTHER => '其他',
    ];
    
    /**
     * 获取操作类型映射
     */
    public static function getTypeMap(): array
    {
        return self::$typeMap;
    }
    
    /**
     * 获取操作类型文本
     */
    public function getOperationTypeTextAttr($value, $data)
    {
        return self::$typeMap[$data['operation_type']] ?? '未知';
    }
    
    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        return $data['status'] == 1 ? '成功' : '失败';
    }
    
    /**
     * 关联管理员
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
    
    /**
     * 根据URL解析操作类型
     */
    public static function parseOperationType(string $url, string $method): string
    {
        // 登录/退出
        if (strpos($url, '/login') !== false) {
            return self::TYPE_LOGIN;
        }
        if (strpos($url, '/logout') !== false) {
            return self::TYPE_LOGOUT;
        }
        
        // 根据URL路径判断
        if (preg_match('/\/(add|create)/i', $url)) {
            return self::TYPE_ADD;
        }
        if (preg_match('/\/(edit|update|modify)/i', $url)) {
            return self::TYPE_EDIT;
        }
        if (preg_match('/\/(delete|remove|destroy)/i', $url)) {
            return self::TYPE_DELETE;
        }
        if (preg_match('/\/(config|save|setting)/i', $url)) {
            return self::TYPE_CONFIG;
        }
        
        // 根据HTTP方法判断
        if ($method === 'POST') {
            return self::TYPE_ADD;
        }
        if ($method === 'PUT' || $method === 'PATCH') {
            return self::TYPE_EDIT;
        }
        if ($method === 'DELETE') {
            return self::TYPE_DELETE;
        }
        
        return self::TYPE_OTHER;
    }
    
    /**
     * 根据URL解析模块名
     */
    public static function parseModule(string $url): string
    {
        // 移除开头的斜杠
        $url = ltrim($url, '/');
        
        // 获取第一段作为模块名
        $parts = explode('/', $url);
        if (empty($parts)) {
            return 'unknown';
        }
        
        $module = $parts[0];
        
        // 特殊处理：admin/auth 模块
        if ($module === 'admin' && isset($parts[1]) && $parts[1] === 'auth') {
            return 'auth';
        }
        
        return $module;
    }
    
    /**
     * 根据URL解析操作动作
     */
    public static function parseAction(string $url): string
    {
        // 移除开头的斜杠
        $url = ltrim($url, '/');
        
        // 获取路径中的动作部分
        $parts = explode('/', $url);
        if (count($parts) < 2) {
            return 'list';
        }
        
        // 返回最后一段作为动作
        return end($parts);
    }
}
