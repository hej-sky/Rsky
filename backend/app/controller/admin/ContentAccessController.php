<?php

namespace app\controller\admin;

use app\model\ContentAccessControl;
use app\model\UserGroup;
use app\model\User;
use think\facade\Request;

/**
 * 内容访问权限配置控制器
 * 
 * 功能说明:
 * 1. 管理内容/单页的访问权限规则
 * 2. 批量设置内容权限
 * 3. 检查用户访问权限
 */
class ContentAccessController extends BaseController
{
    /**
     * 设置模型类
     * 
     * @var string
     */
    protected $modelName = ContentAccessControl::class;
    
    /**
     * 设置未找到时的错误提示
     * 
     * @var string
     */
    protected $notFoundMessage = '权限配置不存在';

    /**
     * 获取内容权限配置列表
     * 
     * 支持按内容类型、访问类型筛选
     * 
     * @return \think\Response
     */
    public function list()
    {
        // 构建查询条件
        $data = $this->listQuery($this->modelName, [
            // 按内容类型筛选
            ['field' => 'content_type'],
            // 按目标类型筛选
            ['field' => 'target_type'],
            // 按访问类型筛选
            ['field' => 'access_type'],
            // 按目标ID精确查询
            ['field' => 'target_id']
        ], [['id', 'desc']]);
        
        return $this->success($data);
    }

    /**
     * 获取单个内容的权限配置
     * 
     * @param string $contentType 内容类型（content/page）
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型（category/content/page）
     * @return \think\Response
     */
    public function get($contentType, $targetId, $targetType = 'content')
    {
        // 查询权限配置
        $control = ContentAccessControl::getAccess($contentType, $targetId, $targetType);
        
        // 如果没有配置，返回默认值
        if (!$control) {
            return $this->success([
                'content_type' => $contentType,
                'target_id' => $targetId,
                'target_type' => $targetType,
                'access_type' => 'free',
                'access_value' => [],
                'allow_guest_preview' => 0,
                'preview_length' => 0,
                'is_configured' => false
            ]);
        }
        
        // 返回配置，并标记为已配置
        $control->is_configured = true;
        
        // 返回更友好的数据格式
        return $this->success([
            'content_type' => $control->content_type,
            'target_id' => $control->target_id,
            'target_type' => $control->target_type,
            'access_type' => $control->access_type,
            'access_value' => $control->access_value_arr,
            'allow_guest_preview' => $control->allow_guest_preview,
            'preview_length' => $control->preview_length,
            'is_configured' => true
        ]);
    }

    /**
     * 创建或更新内容权限配置
     * 
     * @return \think\Response
     */
    public function save()
    {
        // 获取POST数据
        $data = Request::post();

        // 验证必填字段
        if (empty($data['content_type'])) {
            return $this->error('内容类型不能为空');
        }
        if (!isset($data['target_id']) || $data['target_id'] <= 0) {
            return $this->error('目标ID无效');
        }
        if (empty($data['target_type'])) {
            return $this->error('目标类型不能为空');
        }
        if (empty($data['access_type'])) {
            return $this->error('访问类型不能为空');
        }

        // 验证访问类型
        $validAccessTypes = ['free', 'member', 'group', 'user'];
        if (!in_array($data['access_type'], $validAccessTypes)) {
            return $this->error('无效的访问类型');
        }

        // 如果是指定会员组或指定用户，验证access_value
        if (in_array($data['access_type'], ['group', 'user'])) {
            if (empty($data['access_value']) || !is_array($data['access_value'])) {
                return $this->error('请选择会员组或用户');
            }
        }

        // 调用模型的setAccess方法创建或更新配置
        $result = ContentAccessControl::setAccess(
            $data['content_type'],
            (int)$data['target_id'],
            $data['target_type'],
            $data['access_type'],
            $data['access_value'] ?? [],
            $data['allow_guest_preview'] ?? false,
            $data['preview_length'] ?? 0
        );

        if ($result['success']) {
            return $this->success(['id' => $result['id']], $result['message']);
        }
        
        return $this->error($result['message']);
    }

    /**
     * 批量设置内容权限
     * 
     * 用于一次性为多个内容设置相同的权限规则
     * 
     * @return \think\Response
     */
    public function batchSet()
    {
        // 获取POST数据
        $data = Request::post();

        // 验证必填字段
        if (empty($data['content_type'])) {
            return $this->error('内容类型不能为空');
        }
        if (empty($data['target_ids']) || !is_array($data['target_ids'])) {
            return $this->error('请选择要设置权限的内容');
        }
        if (empty($data['target_type'])) {
            return $this->error('目标类型不能为空');
        }
        if (empty($data['access_type'])) {
            return $this->error('访问类型不能为空');
        }

        // 调用批量设置方法
        $result = ContentAccessControl::batchSetAccess(
            $data['content_type'],
            $data['target_ids'],
            $data['target_type'],
            $data['access_type'],
            $data['access_value'] ?? [],
            $data['allow_guest_preview'] ?? false,
            $data['preview_length'] ?? 0
        );

        return $this->success($result, $result['message']);
    }

    /**
     * 删除内容权限配置
     * 
     * @param string $contentType 内容类型
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型
     * @return \think\Response
     */
    public function delete($contentType, $targetId, $targetType = 'content')
    {
        // 调用模型的removeAccess方法
        $success = ContentAccessControl::removeAccess($contentType, $targetId, $targetType);
        
        if ($success) {
            return $this->success(null, '权限配置已删除，内容恢复为公开状态');
        }
        
        return $this->error('权限配置不存在');
    }

    /**
     * 批量删除内容权限配置
     * 
     * @return \think\Response
     */
    public function batchDelete()
    {
        // 获取要删除的配置ID列表
        $ids = Request::post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的权限配置');
        }

        // 批量删除
        $count = ContentAccessControl::whereIn('id', $ids)->delete();
        
        return $this->success(null, "已删除{$count}个权限配置");
    }

    /**
     * 检查用户访问权限
     * 
     * 用于前端API调用，检查当前用户是否有权访问指定内容
     * 
     * @return \think\Response
     */
    public function checkAccess()
    {
        // 获取参数
        $contentType = Request::post('content_type', 'content');
        $targetId = Request::post('target_id', 0);
        $targetType = Request::post('target_type', 'content');
        $userId = Request::post('user_id', 0);

        // 验证参数
        if ($targetId <= 0) {
            return $this->error('目标ID无效');
        }

        // 如果未提供userId，尝试从session获取当前登录用户
        if (!$userId) {
            $userId = session('user_id', 0);
        }

        // 调用权限检查方法
        $result = ContentAccessControl::checkAccess(
            $contentType,
            (int)$targetId,
            $targetType,
            $userId > 0 ? (int)$userId : null
        );

        return $this->success($result);
    }

    /**
     * 获取会员组列表（用于权限配置时选择）
     * 
     * @return \think\Response
     */
    public function getGroups()
    {
        // 获取所有启用的会员组
        $groups = UserGroup::where('status', 1)
            ->order('level', 'asc')
            ->select();
        
        $list = [];
        foreach ($groups as $group) {
            $list[] = [
                'id' => $group->id,
                'name' => $group->name,
                'level' => $group->level,
                'level_text' => $group->level_text,
                'price_format' => $group->price_format,
                'duration_text' => $group->duration_text
            ];
        }
        
        return $this->success($list);
    }

    /**
     * 获取用户列表（用于权限配置时选择指定用户）
     * 
     * @return \think\Response
     */
    public function getUsers()
    {
        // 获取关键词搜索
        $keyword = Request::get('keyword', '');
        
        // 构建查询
        $query = User::where('status', 1);
        
        // 如果有搜索关键词，按用户名/昵称搜索
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->whereLike('username', "%{$keyword}%")
                  ->whereOr('nickname', 'like', "%{$keyword}%");
            });
        }
        
        // 分页查询
        $users = $query->order('id', 'desc')
            ->limit(50)
            ->select();
        
        $list = [];
        foreach ($users as $user) {
            $list[] = [
                'id' => $user->id,
                'username' => $user->username,
                'nickname' => $user->nickname,
                'vip_status' => $user->getVipStatusText()
            ];
        }
        
        return $this->success($list);
    }

    /**
     * 获取权限配置统计信息
     * 
     * @return \think\Response
     */
    public function getStats()
    {
        $stats = [
            'total' => ContentAccessControl::count(),
            'free' => ContentAccessControl::where('access_type', 'free')->count(),
            'member' => ContentAccessControl::where('access_type', 'member')->count(),
            'group' => ContentAccessControl::where('access_type', 'group')->count(),
            'user' => ContentAccessControl::where('access_type', 'user')->count(),
            'content' => ContentAccessControl::where('content_type', 'content')->count(),
            'page' => ContentAccessControl::where('content_type', 'page')->count(),
        ];
        
        return $this->success($stats);
    }
}
