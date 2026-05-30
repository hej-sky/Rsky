<?php

namespace app\controller\admin;

use app\model\UserGroup;
use think\facade\Request;

/**
 * 会员组管理控制器
 * 
 * 功能说明:
 * 1. 会员组的增删改查操作
 * 2. 会员组状态管理（启用/禁用）
 * 3. 会员组排序和等级管理
 */
class UserGroupController extends BaseController
{
    /**
     * 设置模型类
     * 
     * @var string
     */
    protected $modelName = UserGroup::class;
    
    /**
     * 设置未找到时的错误提示
     * 
     * @var string
     */
    protected $notFoundMessage = '会员组不存在';

    /**
     * 获取会员组列表
     * 
     * 支持按名称搜索、状态筛选，按等级和排序字段排序
     * 
     * @return \think\Response
     */
    public function list()
    {
        // 使用BaseController提供的listQuery方法进行查询
        $data = $this->listQuery($this->modelName, [
            // 支持按名称模糊搜索
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'name|description'],
            // 支持按状态筛选
            ['field' => 'status'],
            // 支持按等级筛选
            ['field' => 'level']
        ], [
            // 默认按等级升序，再按sort升序
            ['level', 'asc'],
            ['sort', 'asc']
        ]);
        
        return $this->success($data);
    }

    /**
     * 获取会员组详情
     * 
     * @param int $id 会员组ID
     * @return \think\Response
     */
    public function detail($id)
    {
        // 使用BaseController提供的findModelOrFail方法查找记录
        $group = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($group);
    }

    /**
     * 添加会员组
     * 
     * 接收POST数据，验证后创建新会员组
     * 
     * @return \think\Response
     */
    public function add()
    {
        // 获取POST数据
        $data = Request::only([
            'name',              // 会员组名称
            'description',       // 会员组描述
            'level',             // 会员等级
            'price',             // 价格
            'duration_days',     // 有效期天数
            'status',            // 状态
            'sort'               // 排序
        ]);

        // 验证必填字段
        if (empty($data['name'])) {
            return $this->error('会员组名称不能为空');
        }

        // 检查名称是否重复
        $exists = UserGroup::where('name', $data['name'])->find();
        if ($exists) {
            return $this->error('会员组名称已存在');
        }

        // 设置默认值
        if (!isset($data['level'])) {
            $data['level'] = 0;
        }
        if (!isset($data['price'])) {
            $data['price'] = 0.00;
        }
        if (!isset($data['duration_days'])) {
            $data['duration_days'] = 0;
        }
        if (!isset($data['status'])) {
            $data['status'] = 1;
        }
        if (!isset($data['sort'])) {
            $data['sort'] = 0;
        }

        // 创建会员组
        $group = UserGroup::create($data);
        return $this->success($group, '添加成功');
    }

    /**
     * 编辑会员组
     * 
     * @param int $id 会员组ID
     * @return \think\Response
     */
    public function edit($id)
    {
        // 查找会员组
        $group = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        
        // 获取POST数据
        $data = Request::only([
            'name',
            'description',
            'level',
            'price',
            'duration_days',
            'status',
            'sort'
        ]);

        // 如果修改了名称，检查是否与其他组重复
        if (isset($data['name']) && $data['name'] !== $group->name) {
            $exists = UserGroup::where('name', $data['name'])
                ->where('id', '<>', $id)
                ->find();
            if ($exists) {
                return $this->error('会员组名称已存在');
            }
        }

        // 保存修改
        $group->save($data);
        return $this->success($group, '编辑成功');
    }

    /**
     * 删除会员组
     * 
     * 注意：如果会员组下有用户，不允许删除
     * 
     * @param int $id 会员组ID
     * @return \think\Response
     */
    public function delete($id)
    {
        // 查找会员组
        $group = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        
        // 检查是否有用户
        if ($group->hasUsers()) {
            return $this->error('该会员组下有用户，无法删除。请先移除用户或转移用户到其他组。');
        }

        // 删除会员组
        $group->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除会员组
     * 
     * @return \think\Response
     */
    public function batchDelete()
    {
        // 获取要删除的ID列表
        $ids = Request::post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的会员组');
        }

        $successCount = 0;
        $failCount = 0;
        $failReasons = [];

        // 遍历删除
        foreach ($ids as $id) {
            $group = UserGroup::find($id);
            if (!$group) {
                $failCount++;
                continue;
            }

            // 检查是否有用户
            if ($group->hasUsers()) {
                $failCount++;
                $failReasons[] = "会员组[ID:{$id}]下有用户，无法删除";
                continue;
            }

            $group->delete();
            $successCount++;
        }

        return $this->success(null, "批量删除完成，成功{$successCount}个，失败{$failCount}个");
    }

    /**
     * 更新会员组状态
     * 
     * 启用或禁用会员组
     * 
     * @param int $id 会员组ID
     * @return \think\Response
     */
    public function updateStatus($id)
    {
        // 查找会员组
        $group = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        
        // 获取状态值
        $status = Request::post('status', 1);
        
        // 如果禁用会员组，检查是否有用户
        if ($status == 0 && $group->hasUsers()) {
            return $this->warning('该会员组下有用户，禁用后这些用户将失去该组的权限。确认要禁用吗？', [
                'user_count' => $group->getUserCountAttr(null, $group->getData())
            ]);
        }

        // 更新状态
        $group->status = $status;
        $group->save();

        $statusText = $status == 1 ? '启用' : '禁用';
        return $this->success(null, $statusText . '成功');
    }

    /**
     * 更新会员组排序
     * 
     * @param int $id 会员组ID
     * @return \think\Response
     */
    public function updateSort($id)
    {
        // 查找会员组
        $group = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        
        // 获取排序值
        $sort = Request::post('sort', 0);
        
        // 更新排序
        $group->sort = $sort;
        $group->save();

        return $this->success(null, '排序更新成功');
    }

    /**
     * 获取所有启用的会员组列表（下拉选择用）
     * 
     * @return \think\Response
     */
    public function getValidGroups()
    {
        // 获取所有启用的会员组
        $groups = UserGroup::getValidGroups();
        
        // 转换为简单数组格式，方便前端使用
        $list = [];
        foreach ($groups as $group) {
            $list[] = [
                'id' => $group->id,
                'name' => $group->name,
                'level' => $group->level,
                'level_text' => $group->level_text,
                'price' => $group->price,
                'price_format' => $group->price_format,
                'duration_text' => $group->duration_text
            ];
        }
        
        return $this->success($list);
    }

    /**
     * 获取会员组统计信息
     * 
     * @return \think\Response
     */
    public function getStats()
    {
        $stats = [
            'total' => UserGroup::count(),
            'enabled' => UserGroup::where('status', 1)->count(),
            'disabled' => UserGroup::where('status', 0)->count(),
        ];
        
        return $this->success($stats);
    }
}
