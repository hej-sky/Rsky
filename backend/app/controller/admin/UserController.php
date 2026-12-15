<?php

namespace app\controller\admin;

use app\model\User;
use app\library\QueryHelper;

/**
 * 前台用户管理控制器
 *
 * 负责前台用户账号的增删改查、密码管理、微信绑定/解绑、
 * 微信粉丝关联、会员组分配及VIP状态查询等操作。
 */
class UserController extends BaseController
{
    /**
     * 获取前台用户列表
     *
     * 支持按关键词（用户名/邮箱/昵称/手机号）模糊搜索和按状态筛选，
     * 结果按ID倒序排列并分页返回。关键词中的 % 和 _ 会被转义，
     * 防止用户输入干扰 LIKE 查询。
     *
     * @return \think\Response 成功时返回包含 list 和 total 的分页数据
     */
    public function list()
    {
        $page = max((int) request()->get('page', 1), 1);
        // 限制每页条数，避免 ?limit=999999 造成全表扫描与大响应
        $limit = min(max((int) request()->get('limit', 10), 1), 100);
        $keyword = request()->get('keyword', '');
        $status = request()->get('status', '');

        $query = User::order('id', 'desc');

        if ($keyword) {
            $escapedKeyword = QueryHelper::escapeLike($keyword); // 转义 LIKE 通配符，防止用户输入干扰查询
            $query->where('username', 'like', "%{$escapedKeyword}%")
                ->whereOr('email', 'like', "%{$escapedKeyword}%")
                ->whereOr('nickname', 'like', "%{$escapedKeyword}%")
                ->whereOr('mobile', 'like', "%{$escapedKeyword}%");
        }

        if ($status !== '') {
            $query->where('status', $status); // 仅在明确传入状态值时筛选，空字符串表示不筛选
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

    /**
     * 获取前台用户详情
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回用户详情，不存在时返回错误
     */
    public function detail($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        return $this->success($user);
    }

    /**
     * 添加前台用户
     *
     * 验证用户名和密码必填、用户名长度（3-20位）、密码长度（至少6位）、
     * 邮箱格式、用户名唯一性和邮箱唯一性后创建用户。
     * 密码使用 password_hash 单向加密存储。
     *
     * @return \think\Response 成功时返回新建的用户数据，失败时返回错误信息
     */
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

    /**
     * 编辑前台用户信息
     *
     * 支持修改用户名、密码、邮箱、昵称、手机号等字段。
     * 用户名和邮箱变更时校验唯一性，密码为空时不修改。
     * 简单字段通过 $simpleFields 数组批量赋值，避免逐字段硬编码。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回更新后的用户数据，失败时返回错误信息
     */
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
                $user->$field = $data[$field]; // 仅当请求中包含该字段时才赋值，未传的字段保持原值
            }
        }

        $user->save();

        return $this->success($user, '编辑成功');
    }

    /**
     * 删除前台用户
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回删除成功提示，不存在时返回错误
     */
    public function delete($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $user->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 修改前台用户密码
     *
     * 管理员直接为指定用户设置新密码，无需验证原密码。
     * 新密码不能为空且长度至少6位。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回修改成功提示，失败时返回错误信息
     */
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

    /**
     * 重置前台用户密码
     *
     * 为指定用户生成8位随机临时密码并返回，用户需使用该临时密码登录后尽快修改。
     *
     * 【安全说明】不再使用硬编码默认密码（如 "123456"）的原因：
     * 1. 硬编码默认密码可被攻击者轻易猜测，一旦知道系统使用固定默认密码，
     *    即可尝试登录所有未修改密码的账号，造成批量账号被盗风险。
     * 2. 每次重置生成不同的随机密码，即使临时密码泄露也仅影响单个账号，
     *    不会产生连锁安全风险。
     * 3. 随机密码通过接口返回而非写入日志或通知，减少了密码泄露的攻击面。
     * 4. 符合安全最佳实践：密码重置应生成一次性随机凭证，而非使用可预测的固定值。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回临时密码，不存在时返回错误
     */
    public function resetPassword($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }
        $tempPassword = substr(bin2hex(random_bytes(4)), 0, 8); // 生成8位随机十六进制临时密码，避免使用可预测的硬编码默认密码
        $user->password = password_hash($tempPassword, PASSWORD_DEFAULT);
        $user->save();
        return $this->success(['temp_password' => $tempPassword], '密码已重置，请通知用户尽快修改密码'); // 返回临时密码供操作者转交，提示尽快修改以降低泄露风险
    }

    /**
     * 绑定微信账号
     *
     * 将微信 openid/unionid 绑定到指定用户，绑定前校验 openid 未被其他用户占用。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回绑定成功提示，失败时返回错误信息
     */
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
            return $this->error('该微信已绑定其他用户'); // 一个微信 openid 只能绑定一个用户
        }

        $result = User::bindWechat($id, $openid, $unionid);
        if ($result) {
            return $this->success(null, '绑定成功');
        }
        return $this->error('绑定失败');
    }

    /**
     * 解绑微信账号
     *
     * 解除指定用户与微信的绑定关系。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回解绑成功提示，失败时返回错误信息
     */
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
     *
     * 查询用户是否绑定了微信粉丝，若已绑定则返回粉丝的详细信息
     * （openid、昵称、性别、头像、地区、关注状态等）。
     *
     * @param int $id 用户ID
     * @return \think\Response 返回 bound 状态及粉丝详情，未绑定时 bound 为 false
     */
    public function getWechatFan($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        if (!$user->wechat_user_id) {
            return $this->success(['bound' => false]); // 未关联任何粉丝，直接返回未绑定状态
        }

        $wechatUser = \app\modules\wechat\model\WechatUser::find($user->wechat_user_id);
        if (!$wechatUser) {
            return $this->success(['bound' => false]); // 关联的粉丝记录已被删除，视为未绑定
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
     *
     * 将用户与微信粉丝建立双向关联。关联前会处理冲突：
     * - 若用户已关联其他粉丝，先解除旧关联
     * - 若粉丝已关联其他用户，先解除旧关联
     * 关联后同步 openid 和 unionid 到用户表。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回关联信息，失败时返回错误信息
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
            $user->openid = $wechatUser->openid; // 用户表无 openid 时从粉丝记录同步
        }
        if (empty($user->unionid) && !empty($wechatUser->unionid)) {
            $user->unionid = $wechatUser->unionid; // 用户表无 unionid 时从粉丝记录同步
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
     *
     * 解除用户与微信粉丝的双向关联关系。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回解绑成功提示，失败时返回错误信息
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
     * 搜索可关联的微信粉丝
     *
     * 根据关键词搜索已关注的微信粉丝，返回粉丝列表及绑定状态。
     * 每条粉丝记录附带 is_bound 标识和已绑定用户的基本信息，
     * 便于管理员判断该粉丝是否可关联。
     *
     * @return \think\Response 返回粉丝列表和总数
     */
    public function searchFans()
    {
        $keyword = request()->get('keyword', '');
        $limit = request()->get('limit', 20);

        $query = \app\modules\wechat\model\WechatUser::where('status', 1); // 仅搜索已关注的粉丝

        if ($keyword) {
            $query->whereLike('nickname|openid|unionid', '%' . $keyword . '%');
        }

        $total = $query->count();
        $list = $query->order('id', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();

        foreach ($list as &$item) {
            $item['is_bound'] = !empty($item['user_id']); // 通过 user_id 判断粉丝是否已关联用户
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
     * 将指定用户加入某个会员组，可设置过期时间。
     * 委托用户模型的 assignToGroup 方法处理具体逻辑。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回分配成功提示，失败时返回错误信息
     */
    public function assignGroup($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $groupId = request()->post('group_id');
        $expireTime = request()->post('expire_time');

        if (empty($groupId)) {
            return $this->error('请选择会员组');
        }

        $result = $user->assignToGroup((int)$groupId, $expireTime);

        if ($result['success']) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    /**
     * 从会员组中移除用户
     *
     * 将指定用户从某个会员组中移除。
     * 委托用户模型的 removeFromGroup 方法处理具体逻辑。
     *
     * @param int $id 用户ID
     * @return \think\Response 成功时返回移除成功提示，失败时返回错误信息
     */
    public function removeGroup($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $groupId = request()->post('group_id');

        if (empty($groupId)) {
            return $this->error('请选择要移除的会员组');
        }

        $success = $user->removeFromGroup((int)$groupId);

        if ($success) {
            return $this->success(null, '移除成功');
        }
        return $this->error('移除失败，用户可能不属于该会员组');
    }

    /**
     * 获取用户的会员组列表
     *
     * 查询用户所属的所有会员组（含已过期的），返回每个组的详细信息，
     * 包括组名、等级、过期时间、剩余天数、是否已过期等。
     * 同时返回用户整体的 VIP 状态。
     *
     * @param int $id 用户ID
     * @return \think\Response 返回用户会员组列表和VIP状态
     */
    public function getUserGroups($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $relations = $user->groupRelations()->with('group')->select(); // 预加载会员组信息，避免N+1查询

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
     * 查询用户的VIP状态，包括是否为VIP、VIP状态文本、
     * 最高等级会员组详情以及所有有效会员组列表。
     *
     * @param int $id 用户ID
     * @return \think\Response 返回用户VIP状态和会员组信息
     */
    public function getVipStatus($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->error('用户不存在');
        }

        $highestGroup = $user->getHighestGroup(); // 获取用户当前最高等级的会员组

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
