<?php

namespace app\middleware;

use think\Request;
use app\model\User;
use app\model\ContentAccessControl;

/**
 * 内容访问权限验证中间件
 * 
 * 功能说明:
 * 1. 在访问内容前验证用户的访问权限
 * 2. 根据权限配置决定是否放行请求
 * 3. 无权限时返回相应的错误提示或预览信息
 * 
 * 使用场景:
 * - 前端API接口需要验证用户是否有权限访问内容时
 * - 需要支持内容预览功能时
 */
class ContentAccessCheck
{
    /**
     * 处理请求
     * 
     * 中间件核心方法，在请求到达控制器前执行权限检查
     * 
     * @param Request $request 请求对象
     * @param \Closure $next 下一个中间件或控制器
     * @return mixed 响应对象
     */
    public function handle(Request $request, \Closure $next)
    {
        // ==========================================
        // 1. 获取请求参数，确定要访问的内容
        // ==========================================
        
        // 从请求参数中获取内容类型（content/page），默认为content
        $contentType = $request->param('content_type', 'content');
        
        // 获取目标ID（内容ID或单页ID），从多种可能的参数名中获取
        $targetId = $request->param('id', 0);
        if (!$targetId) {
            $targetId = $request->param('target_id', 0);
        }
        
        // 获取目标类型（category/content/page），默认为content
        $targetType = $request->param('target_type', 'content');
        
        // ==========================================
        // 2. 如果没有目标ID，说明不是访问具体内容，直接放行
        // ==========================================
        if (!$targetId) {
            return $next($request);
        }
        
        // ==========================================
        // 3. 查询该内容的权限配置
        // ==========================================
        $accessControl = ContentAccessControl::where('content_type', $contentType)
            ->where('target_id', $targetId)
            ->where('target_type', $targetType)
            ->find();
        
        // ==========================================
        // 4. 没有配置权限规则，默认为公开内容，直接放行
        // ==========================================
        if (!$accessControl) {
            return $next($request);
        }
        
        // ==========================================
        // 5. 免费公开内容，直接放行
        // ==========================================
        if ($accessControl->access_type === 'free') {
            return $next($request);
        }
        
        // ==========================================
        // 6. 需要权限验证，获取当前登录用户
        // ==========================================
        
        // 从请求中获取userId（由认证中间件注入）
        // 注意：userId字段需要在用户登录中间件中设置
        $userId = $request->userId ?? 0;
        
        // 如果请求中没有userId，尝试从session获取
        if (!$userId) {
            $userId = session('user_id', 0);
        }
        
        // ==========================================
        // 7. 未登录用户处理
        // ==========================================
        if (!$userId) {
            // 检查是否允许游客预览
            if ($accessControl->allow_guest_preview && $accessControl->preview_length > 0) {
                // 允许预览，返回预览信息
                return json([
                    'code' => 401,
                    'msg' => '需要登录才能完整访问此内容',
                    'data' => [
                        'need_login' => true,
                        'preview' => [
                            'allowed' => true,
                            'length' => $accessControl->preview_length,
                            'message' => '您可以预览部分内容，登录后即可完整访问'
                        ]
                    ]
                ]);
            }
            
            // 不允许预览，返回需要登录的提示
            return json([
                'code' => 401,
                'msg' => '需要登录才能访问此内容',
                'data' => [
                    'need_login' => true,
                    'preview' => [
                        'allowed' => false
                    ]
                ]
            ]);
        }
        
        // ==========================================
        // 8. 获取用户信息并验证账户状态
        // ==========================================
        $user = User::find($userId);
        
        // 用户不存在或账户状态异常
        if (!$user || $user->status != 1) {
            return json([
                'code' => 403,
                'msg' => '账户状态异常，无法访问此内容',
                'data' => [
                    'user_status' => $user ? $user->status : 'not_found'
                ]
            ]);
        }
        
        // ==========================================
        // 9. 根据访问类型检查权限
        // ==========================================
        $hasAccess = false;
        $reason = '';
        
        switch ($accessControl->access_type) {
            case 'member':
                // 所有会员可访问（只要登录且状态正常即可）
                $hasAccess = true;
                $reason = '会员内容';
                break;
                
            case 'group':
                // 指定会员组可访问
                // 获取允许的会员组ID列表
                $groupIds = $accessControl->access_value_arr;
                
                // 遍历检查组，检查用户是否属于任一允许的组
                foreach ($groupIds as $groupId) {
                    // 调用用户模型的isInGroup方法检查组关系和有效期
                    if ($user->isInGroup((int)$groupId)) {
                        $hasAccess = true;
                        $reason = '会员组权限';
                        break;
                    }
                }
                
                // 如果不允许访问，检查是否允许预览
                if (!$hasAccess && $accessControl->allow_guest_preview && $accessControl->preview_length > 0) {
                    return json([
                        'code' => 403,
                        'msg' => '您没有权限访问此内容',
                        'data' => [
                            'has_access' => false,
                            'access_type' => 'group',
                            'required_groups' => $groupIds,
                            'preview' => [
                                'allowed' => true,
                                'length' => $accessControl->preview_length
                            ]
                        ]
                    ]);
                }
                
                if (!$hasAccess) {
                    $reason = '不在允许的会员组中';
                }
                break;
                
            case 'user':
                // 指定用户可访问
                // 获取允许的用户ID列表
                $allowedUserIds = $accessControl->access_value_arr;
                
                // 检查当前用户是否在允许列表中
                if (in_array($userId, $allowedUserIds)) {
                    $hasAccess = true;
                    $reason = '指定用户权限';
                } else {
                    $reason = '不在允许的用户列表中';
                }
                break;
                
            default:
                // 未知的访问类型，默认不允许访问
                $hasAccess = false;
                $reason = '未知权限类型';
                break;
        }
        
        // ==========================================
        // 10. 根据权限检查结果决定是否放行
        // ==========================================
        if (!$hasAccess) {
            return json([
                'code' => 403,
                'msg' => '无权限访问此内容',
                'data' => [
                    'has_access' => false,
                    'reason' => $reason,
                    'access_type' => $accessControl->access_type,
                    'preview' => [
                        'allowed' => $accessControl->allow_guest_preview && $accessControl->preview_length > 0,
                        'length' => $accessControl->preview_length
                    ]
                ]
            ]);
        }
        
        // ==========================================
        // 11. 权限验证通过，将用户信息注入请求，继续执行
        // ==========================================
        $request->user = $user;
        $request->accessInfo = [
            'content_type' => $contentType,
            'target_id' => $targetId,
            'target_type' => $targetType,
            'access_type' => $accessControl->access_type
        ];
        
        // 执行下一个中间件或控制器
        return $next($request);
    }
}
