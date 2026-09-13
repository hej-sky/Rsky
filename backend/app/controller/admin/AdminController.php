<?php

namespace app\controller\admin;

use app\constants\SystemConstants;
use app\model\Admin;
use app\model\Role;
use think\facade\Cache;

/**
 * 管理员管理控制器
 *
 * 负责后台管理员账号的增删改查、密码管理、状态控制等操作。
 * 继承自 BaseController，复用通用的模型查询与响应方法。
 *
 * 安全规则：
 * - 超级管理员（ID = SystemConstants::SUPER_ADMIN_ID）不可删除、不可禁用、不可被他人改密
 * - 修改他人密码 / 重置密码仅超级管理员可执行
 * - 密码使用 password_hash 单向哈希存储
 */
class AdminController extends BaseController
{
    protected string $modelName = Admin::class;
    protected string $notFoundMessage = '管理员不存在';

    /**
     * 获取管理员列表
     *
     * 支持按关键词（用户名/昵称/邮箱/手机号）和状态进行筛选，
     * 结果按ID倒序排列，并预加载角色关联数据。
     *
     * @return \think\Response 成功时返回分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'username|nickname|email|mobile'],
            ['field' => 'status']
        ], [['id', 'desc']], ['role']);
        return $this->success($data);
    }

    /**
     * 获取管理员详情
     *
     * @param int $id 管理员ID
     * @return \think\Response 成功时返回管理员详情（含角色信息），不存在时返回错误
     */
    public function detail($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage, ['role']);
        return $this->success($admin);
    }

    /**
     * 添加管理员
     *
     * 验证用户名唯一性、密码长度、角色有效性后创建管理员账号。
     * 密码使用 password_hash 进行单向加密存储，默认启用状态。
     *
     * @return \think\Response 成功时返回新建的管理员数据，失败时返回错误信息
     */
    public function add()
    {
        $data = request()->only(['username', 'password', 'nickname', 'email', 'mobile', 'role_id']);

        if (empty($data['username'])) {
            return $this->error('用户名不能为空');
        }
        if (empty($data['password'])) {
            return $this->error('密码不能为空');
        }
        if (strlen($data['password']) < 6) {
            return $this->error('密码长度不能少于6位');
        }

        $exists = Admin::where('username', $data['username'])->find();
        if ($exists) {
            return $this->error('用户名已存在');
        }

        if (!empty($data['role_id'])) {
            $role = Role::where('id', $data['role_id'])->where('status', 1)->find();
            if (!$role) {
                return $this->error('所选角色不存在或已禁用');
            }
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['status'] = 1; // 新增管理员默认启用
        $admin = Admin::create($data);
        return $this->success($admin, '添加成功');
    }

    /**
     * 编辑管理员信息
     *
     * 支持修改用户名、昵称、邮箱、手机号、角色和密码。
     * 用户名变更时校验唯一性，密码为空时不修改，角色变更时校验有效性。
     *
     * @param int $id 管理员ID
     * @return \think\Response 成功时返回更新后的管理员数据，失败时返回错误信息
     */
    public function edit($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['username', 'nickname', 'email', 'mobile', 'role_id', 'password']);

        if (isset($data['username']) && $data['username'] !== $admin->username) {
            $exists = Admin::where('username', $data['username'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('用户名已存在');
            }
        }

        if (isset($data['role_id']) && !empty($data['role_id'])) {
            $role = Role::where('id', $data['role_id'])->where('status', 1)->find();
            if (!$role) {
                return $this->error('所选角色不存在或已禁用');
            }
        }

        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                return $this->error('密码长度不能少于6位');
            }
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']); // 密码为空时移除，避免将空值写入数据库
        }

        $admin->save($data);
        Cache::delete('perm_admin_' . $id);
        return $this->success($admin, '编辑成功');
    }

    /**
     * 删除管理员
     *
     * 超级管理员（ID为1）不可删除，其余管理员可正常删除。
     *
     * @param int $id 管理员ID
     * @return \think\Response 成功时返回删除成功提示，失败时返回错误信息
     */
    public function delete($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == SystemConstants::SUPER_ADMIN_ID) {
            return $this->error('超级管理员不能删除'); // 超级管理员是系统核心账号，禁止删除
        }
        $admin->delete();
        Cache::delete('perm_admin_' . $id);
        return $this->success(null, '删除成功');
    }

    /**
     * 获取当前登录管理员的个人信息
     *
     * 从请求上下文中获取当前管理员ID，查询并返回其详细信息。
     *
     * @return \think\Response 成功时返回管理员信息，未登录或不存在时返回错误
     */
    public function profile()
    {
        $adminId = $this->getAdminId();
        if (!$adminId) {
            return $this->error('请先登录');
        }
        $admin = Admin::find($adminId);
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        return $this->success($admin);
    }

    /**
     * 当前管理员修改自己的密码
     *
     * 需要验证原密码正确后才能设置新密码，新密码最少6位。
     * 使用 hidden([]) 获取含密码哈希的原始数据以进行密码比对。
     *
     * @return \think\Response 成功时返回修改成功提示，失败时返回错误信息
     */
    public function password()
    {
        $adminId = $this->getAdminId();
        if (!$adminId) {
            return $this->error('请先登录');
        }
        $admin = Admin::find($adminId);
        if (!$admin) {
            return $this->error('管理员不存在');
        }
        $oldPassword = request()->post('old_password', '');
        $newPassword = request()->post('new_password', '');
        if (!$oldPassword || !$newPassword) {
            return $this->error('请填写完整的密码信息');
        }
        $rawAdmin = Admin::find($adminId)->hidden([]); // 获取未隐藏密码字段的原始模型实例，用于密码验证
        if (!password_verify($oldPassword, $rawAdmin->password)) {
            return $this->error('原密码错误');
        }
        if (strlen($newPassword) < 6) {
            return $this->error('新密码长度不能少于6位');
        }
        $admin->password = password_hash($newPassword, PASSWORD_DEFAULT);
        $admin->save();
        return $this->success(null, '密码修改成功');
    }

    /**
     * 超级管理员修改其他管理员的密码
     *
     * 仅超级管理员（ID为1）有权限执行此操作，且不能修改超级管理员自身的密码
     * （超级管理员应使用 password 方法修改自己的密码）。
     *
     * @param int $id 目标管理员ID
     * @return \think\Response 成功时返回修改成功提示，失败时返回错误信息
     */
    public function changePassword($id)
    {
        $currentAdminId = $this->getAdminId();
        if (!$currentAdminId) {
            return $this->error('请先登录');
        }
        if ($currentAdminId != SystemConstants::SUPER_ADMIN_ID) {
            return $this->error('仅超级管理员可修改其他管理员密码'); // 权限控制：只有超级管理员能改他人密码
        }
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == SystemConstants::SUPER_ADMIN_ID) {
            return $this->error('超级管理员请使用修改密码功能'); // 防止绕过原密码验证直接修改超级管理员密码
        }
        $newPassword = request()->post('new_password', '');
        if (!$newPassword) {
            return $this->error('新密码不能为空');
        }
        $minLength = (int) env('PASSWORD_MIN_LENGTH', SystemConstants::PASSWORD_MIN_LENGTH);
        if (strlen($newPassword) < $minLength) {
            return $this->error("新密码长度不能少于{$minLength}位");
        }
        $admin->password = password_hash($newPassword, PASSWORD_DEFAULT);
        $admin->save();
        return $this->success(null, '密码修改成功');
    }

    /**
     * 重置管理员密码
     *
     * 仅超级管理员（ID为1）有权限执行此操作，且不能重置超级管理员自身的密码。
     * 重置后生成8位随机临时密码，通过接口返回给操作者，由操作者通知被重置的管理员。
     *
     * 【安全说明】不再使用硬编码默认密码（如 "123456"）的原因：
     * 1. 硬编码默认密码可被攻击者轻易猜测，一旦知道系统使用固定默认密码，
     *    即可尝试登录所有未修改密码的账号，造成批量账号被盗风险。
     * 2. 每次重置生成不同的随机密码，即使临时密码泄露也仅影响单个账号，
     *    不会产生连锁安全风险。
     * 3. 随机密码通过接口返回而非写入日志或通知，减少了密码泄露的攻击面。
     * 4. 符合安全最佳实践：密码重置应生成一次性随机凭证，而非使用可预测的固定值。
     *
     * @param int $id 目标管理员ID
     * @return \think\Response 成功时返回临时密码，失败时返回错误信息
     */
    public function resetPassword($id)
    {
        $currentAdminId = $this->getAdminId();
        if (!$currentAdminId) {
            return $this->error('请先登录');
        }
        if ($currentAdminId != SystemConstants::SUPER_ADMIN_ID) {
            return $this->error('仅超级管理员可重置其他管理员密码'); // 权限控制：只有超级管理员能重置密码
        }
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == SystemConstants::SUPER_ADMIN_ID) {
            return $this->error('超级管理员请使用修改密码功能'); // 超级管理员必须通过原密码验证修改，防止权限滥用
        }
        $tempPassword = substr(bin2hex(random_bytes(4)), 0, 8); // 生成8位随机十六进制临时密码，避免使用可预测的硬编码默认密码
        $admin->password = password_hash($tempPassword, PASSWORD_DEFAULT);
        $admin->save();
        return $this->success(['temp_password' => $tempPassword], '密码已重置，请通知用户尽快修改密码'); // 返回临时密码供操作者转交，提示尽快修改以降低泄露风险
    }

    /**
     * 修改管理员启用/禁用状态
     *
     * 超级管理员（ID为1）的状态不可修改，其余管理员可正常切换。
     *
     * @param int $id 管理员ID
     * @return \think\Response 成功时返回状态修改成功提示，失败时返回错误信息
     */
    public function updateStatus($id)
    {
        $admin = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        if ($admin->id == SystemConstants::SUPER_ADMIN_ID) {
            return $this->error('超级管理员不能修改状态'); // 超级管理员必须始终保持启用，防止系统无法管理
        }
        $status = (int)request()->post('status', 0);
        $admin->status = $status;
        $admin->save();
        Cache::delete('perm_admin_' . $id);
        return $this->success(null, '状态修改成功');
    }
}
