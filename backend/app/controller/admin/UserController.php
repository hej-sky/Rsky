<?php

namespace app\controller\admin;

use app\model\User;
class UserController extends BaseController
{
    public function list()
    {
        $page = request()->get('page', 1);
        $limit = request()->get('limit', 10);
        $keyword = request()->get('keyword', '');
        $status = request()->get('status', '');

        $query = User::order('id', 'desc');

        if ($keyword) {
            $escapedKeyword = str_replace(['%', '_'], ['\%', '\_'], $keyword);
            $query->where('username', 'like', "%{$escapedKeyword}%")
                ->whereOr('email', 'like', "%{$escapedKeyword}%")
                ->whereOr('nickname', 'like', "%{$escapedKeyword}%")
                ->whereOr('mobile', 'like', "%{$escapedKeyword}%");
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $list = $query->paginate([
            'page' => $page,
            'list_rows' => $limit
        ]);

        return $this->success([
            'list' => $list->items(),
            'total' => $list->total()
        ]);
    }

    public function detail($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        return $this->success($user);
    }

    public function add()
    {
        $username = request()->post('username');
        $password = request()->post('password');
        $email = request()->post('email');
        $mobile = request()->post('mobile');
        $status = request()->post('status', 1);

        if (!$username || !$password) {
            return $this->error('用户名和密码不能为空');
        }

        if (strlen($username) < 3 || strlen($username) > 20) {
            return $this->error('用户名长度必须在3-20个字符之间');
        }

        if (strlen($password) < 6) {
            return $this->error('密码长度不能少于6位');
        }

        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->error('邮箱格式不正确');
        }

        $exists = User::where('username', $username)->find();
        if ($exists) {
            return $this->error('用户名已存在');
        }

        if ($email) {
            $emailExists = User::where('email', $email)->find();
            if ($emailExists) {
                return $this->error('邮箱已被注册');
            }
        }

        $user = User::create([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'email' => $email,
            'mobile' => $mobile,
            'status' => $status
        ]);

        return $this->success($user, '添加成功');
    }

    public function edit($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $data = request()->post();

        if (isset($data['username'])) {
            $exists = User::where('username', $data['username'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('用户名已存在');
            }
            $user->username = $data['username'];
        }

        if (isset($data['password']) && $data['password']) {
            if (strlen($data['password']) < 6) {
                return $this->error('密码长度不能少于6位');
            }
            $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (isset($data['email'])) {
            if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return $this->error('邮箱格式不正确');
            }
            $emailExists = User::where('email', $data['email'])->where('id', '<>', $id)->find();
            if ($emailExists) {
                return $this->error('邮箱已被使用');
            }
            $user->email = $data['email'];
        }

        $simpleFields = ['nickname', 'realname', 'mobile', 'phone', 'tel', 'gender', 'birthyear', 'birthmonth', 'birthday', 'idcard', 'studentid', 'grade', 'address', 'zipcode', 'nationality', 'resideprovince', 'residecity', 'residedist', 'avatar', 'sex', 'status'];
        foreach ($simpleFields as $field) {
            if (array_key_exists($field, $data)) {
                $user->$field = $data[$field];
            }
        }

        $user->save();

        return $this->success($user, '编辑成功');
    }

    public function delete($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $user->delete();
        return $this->success(null, '删除成功');
    }

    public function changePassword($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        $newPassword = request()->post('new_password', '');
        if (!$newPassword) {
            return $this->error('新密码不能为空');
        }
        if (strlen($newPassword) < 6) {
            return $this->error('新密码长度不能少于6位');
        }
        $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
        $user->save();
        return $this->success(null, '密码修改成功');
    }

    public function resetPassword($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        $user->password = password_hash('rsky@123', PASSWORD_DEFAULT);
        $user->save();
        return $this->success(null, '密码已重置为默认密码');
    }

    public function bindWechat($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $openid = request()->post('openid', '');
        $unionid = request()->post('unionid', '');

        if (empty($openid)) {
            return $this->error('openid不能为空');
        }

        $exists = User::where('openid', $openid)->where('id', '<>', $id)->find();
        if ($exists) {
            return $this->error('该微信已绑定其他用户');
        }

        $result = User::bindWechat($id, $openid, $unionid);
        if ($result) {
            return $this->success(null, '绑定成功');
        }
        return $this->error('绑定失败');
    }

    public function unbindWechat($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $result = User::unbindWechat($id);
        if ($result) {
            return $this->success(null, '解绑成功');
        }
        return $this->error('解绑失败');
    }

    /**
     * 获取用户关联的微信粉丝信息
     */
    public function getWechatFan($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        if (!$user->wechat_user_id) {
            return $this->success(['bound' => false]);
        }

        $wechatUser = \app\modules\wechat\model\WechatUser::find($user->wechat_user_id);
        if (!$wechatUser) {
            return $this->success(['bound' => false]);
        }

        return $this->success([
            'bound' => true,
            'wechat_user' => [
                'id' => $wechatUser->id,
                'openid' => $wechatUser->openid,
                'unionid' => $wechatUser->unionid,
                'nickname' => $wechatUser->nickname,
                'sex' => $wechatUser->sex,
                'sex_text' => [0 => '未知', 1 => '男', 2 => '女'][$wechatUser->sex] ?? '未知',
                'headimgurl' => $wechatUser->headimgurl,
                'city' => $wechatUser->city,
                'province' => $wechatUser->province,
                'country' => $wechatUser->country,
                'subscribe_time' => $wechatUser->subscribe_time,
                'status' => $wechatUser->status,
                'status_text' => $wechatUser->status == 1 ? '已关注' : '已取消'
            ]
        ]);
    }

    /**
     * 用户关联微信粉丝
     */
    public function bindFan($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $wechatUserId = request()->post('wechat_user_id');
        if (empty($wechatUserId)) {
            return $this->error('粉丝ID不能为空');
        }

        $wechatUser = \app\modules\wechat\model\WechatUser::find($wechatUserId);
        if (!$wechatUser) {
            return $this->error('粉丝记录不存在');
        }

        // 如果用户已关联其他粉丝，先解绑
        if ($user->wechat_user_id && $user->wechat_user_id != $wechatUserId) {
            $oldWechatUser = \app\modules\wechat\model\WechatUser::find($user->wechat_user_id);
            if ($oldWechatUser) {
                $oldWechatUser->user_id = null;
                $oldWechatUser->save();
            }
        }

        // 如果粉丝已关联其他用户，先解绑
        if ($wechatUser->user_id && $wechatUser->user_id != $id) {
            $oldUser = User::find($wechatUser->user_id);
            if ($oldUser) {
                $oldUser->wechat_user_id = null;
                $oldUser->save();
            }
        }

        // 双向关联
        $user->wechat_user_id = $wechatUserId;
        $user->save();

        $wechatUser->user_id = $id;
        // 同步openid和unionid
        if (empty($user->openid)) {
            $user->openid = $wechatUser->openid;
        }
        if (empty($user->unionid) && !empty($wechatUser->unionid)) {
            $user->unionid = $wechatUser->unionid;
        }
        $user->save();
        $wechatUser->save();

        return $this->success([
            'user_id' => $id,
            'wechat_user_id' => $wechatUserId,
            'user_nickname' => $user->nickname,
            'wechat_nickname' => $wechatUser->nickname
        ], '关联成功');
    }

    /**
     * 用户解除微信粉丝关联
     */
    public function unbindFan($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $result = User::unbindWechatFan($id);
        if ($result !== false) {
            return $this->success(null, '解绑成功');
        }
        return $this->error('解绑失败');
    }

    /**
     * 搜索可关联的粉丝
     */
    public function searchFans()
    {
        $keyword = request()->get('keyword', '');
        $limit = request()->get('limit', 20);

        $query = \app\modules\wechat\model\WechatUser::where('status', 1);

        if ($keyword) {
            $query->whereLike('nickname|openid|unionid', '%' . $keyword . '%');
        }

        $total = $query->count();
        $list = $query->order('id', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();

        foreach ($list as &$item) {
            $item['is_bound'] = !empty($item['user_id']);
            if ($item['is_bound']) {
                $boundUser = User::find($item['user_id']);
                $item['bound_user_info'] = $boundUser ? [
                    'id' => $boundUser->id,
                    'username' => $boundUser->username,
                    'nickname' => $boundUser->nickname
                ] : null;
            }
        }

        return $this->success([
            'list' => $list,
            'total' => $total
        ]);
    }

    /**
     * 为用户分配会员组
     * 
     * @param int $id 用户ID
     * @return \think\Response
     */
    public function assignGroup($id)
    {
        // 查找用户
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 获取参数
        $groupId = request()->post('group_id');
        $expireTime = request()->post('expire_time');

        if (empty($groupId)) {
            return $this->error('请选择会员组');
        }

        // 调用用户模型的分配方法
        $result = $user->assignToGroup((int)$groupId, $expireTime);

        if ($result['success']) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    /**
     * 从会员组中移除用户
     * 
     * @param int $id 用户ID
     * @return \think\Response
     */
    public function removeGroup($id)
    {
        // 查找用户
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 获取参数
        $groupId = request()->post('group_id');

        if (empty($groupId)) {
            return $this->error('请选择要移除的会员组');
        }

        // 调用用户模型的移除方法
        $success = $user->removeFromGroup((int)$groupId);

        if ($success) {
            return $this->success(null, '移除成功');
        }
        return $this->error('移除失败，用户可能不属于该会员组');
    }

    /**
     * 获取用户的会员组列表
     * 
     * @param int $id 用户ID
     * @return \think\Response
     */
    public function getUserGroups($id)
    {
        // 查找用户
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 获取所有组关系记录（包括已过期的）
        $relations = $user->groupRelations()->with('group')->select();

        $groups = [];
        foreach ($relations as $relation) {
            $groups[] = [
                'id' => $relation->id,
                'group_id' => $relation->group_id,
                'group_name' => $relation->group ? $relation->group->name : '未知',
                'group_level' => $relation->group ? $relation->group->level : 0,
                'expire_time' => $relation->expire_time,
                'expire_status' => $relation->expire_status,
                'remaining_days' => $relation->remaining_days,
                'is_expired' => $relation->isExpired(),
                'create_time' => $relation->create_time
            ];
        }

        return $this->success([
            'user_id' => $id,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'groups' => $groups,
            'is_vip' => $user->isVip(),
            'vip_status_text' => $user->getVipStatusText()
        ]);
    }

    /**
     * 获取用户VIP状态
     * 
     * @param int $id 用户ID
     * @return \think\Response
     */
    public function getVipStatus($id)
    {
        // 查找用户
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 获取最高等级会员组
        $highestGroup = $user->getHighestGroup();

        return $this->success([
            'user_id' => $id,
            'is_vip' => $user->isVip(),
            'vip_status_text' => $user->getVipStatusText(),
            'highest_group' => $highestGroup ? [
                'id' => $highestGroup->id,
                'name' => $highestGroup->name,
                'level' => $highestGroup->level,
                'level_text' => $highestGroup->level_text,
                'price_format' => $highestGroup->price_format,
                'duration_text' => $highestGroup->duration_text
            ] : null,
            'valid_groups' => $user->getValidGroups()
        ]);
    }
}
