<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\model\WechatUser as WechatUserModel;
use app\model\User as UserModel;
use think\facade\Db;
class WechatUserController extends \app\BaseController
{
    public function sync()
    {
        try {
            // 1. 检查模块是否已安装
            $module = \app\model\Module::where('code', 'wechat')->where('is_installed', 1)->find();
            if (!$module) {
                return $this->error('微信插件未安装，请先安装微信插件');
            }

            // 2. 检查微信服务是否启用
            $serviceEnabled = \app\model\Config::getValue('wechat_service_enabled', '0');
            if ($serviceEnabled !== '1') {
                return $this->error('微信公众号服务未启用，请在后台开启');
            }

            $appid = \app\model\Config::getValue('wechat_appid', '');
            $appsecret = \app\model\Config::getValue('wechat_appsecret', '');
            
            // 3. 检查公众号配置
            if (empty($appid) || empty($appsecret)) {
                return $this->error('微信公众号AppID或AppSecret未配置，请先配置公众号信息');
            }

            $accessToken = $this->getAccessToken($appid, $appsecret);
            if (!$accessToken) {
                return $this->error('获取微信access_token失败，请检查公众号配置是否正确');
            }

            $count = $this->syncUsers($accessToken);
            return $this->success(['count' => $count], "成功同步 {$count} 位粉丝");
        } catch (\Exception $e) {
            return $this->error('同步失败: ' . $e->getMessage());
        }
    }

    protected function getAccessToken(string $appid, string $appsecret): ?string
    {
        $cacheKey = 'wechat_access_token_stable';
        $token = \think\facade\Cache::get($cacheKey);

        if ($token) {
            return $token;
        }

        $url = 'https://api.weixin.qq.com/cgi-bin/stable_token';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'grant_type' => 'client_credential',
            'appid' => $appid,
            'secret' => $appsecret,
        ], JSON_UNESCAPED_UNICODE));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json; charset=utf-8']);
        $response = curl_exec($ch);
        curl_close($ch);

        if (!$response) {
            return null;
        }

        $data = json_decode($response, true);
        if (isset($data['access_token'])) {
            $token = $data['access_token'];
            $expiresIn = $data['expires_in'] ?? 7200;
            \think\facade\Cache::set($cacheKey, $token, $expiresIn - 300);
            return $token;
        }

        return null;
    }

    protected function syncUsers(string $accessToken): int
    {
        $count = 0;
        $nextOpenid = '';

        do {
            $url = "https://api.weixin.qq.com/cgi-bin/user/get?access_token={$accessToken}&next_openid={$nextOpenid}";
            $response = @file_get_contents($url);
            
            if (!$response) {
                break;
            }

            $data = json_decode($response, true);
            if (!isset($data['data']['openid']) || empty($data['data']['openid'])) {
                break;
            }

            foreach ($data['data']['openid'] as $openid) {
                $userInfo = $this->getUserInfo($accessToken, $openid);
                if ($userInfo) {
                    $this->saveUser($userInfo);
                    $count++;
                }
            }

            $nextOpenid = $data['next_openid'] ?? '';
        } while (!empty($nextOpenid));

        return $count;
    }

    protected function getUserInfo(string $accessToken, string $openid): ?array
    {
        $url = "https://api.weixin.qq.com/cgi-bin/user/info?access_token={$accessToken}&openid={$openid}&lang=zh_CN";
        $response = @file_get_contents($url);
        
        if (!$response) {
            return null;
        }

        $data = json_decode($response, true);
        
        if (isset($data['errcode']) && $data['errcode'] != 0) {
            return null;
        }

        return $data;
    }

    protected function saveUser(array $userInfo): void
    {
        $openid = $userInfo['openid'];
        $user = Db::name('wechat_user')->where('openid', $openid)->find();

        $nickname = $userInfo['nickname'] ?? '';
        if (empty($nickname)) {
            $nickname = '微信用户_' . substr($openid, 0, 6);
        }

        $data = [
            'openid' => $openid,
            'unionid' => $userInfo['unionid'] ?? '',
            'nickname' => $nickname,
            'sex' => $userInfo['sex'] ?? 0,
            'city' => $userInfo['city'] ?? '',
            'country' => $userInfo['country'] ?? '',
            'province' => $userInfo['province'] ?? '',
            'language' => $userInfo['language'] ?? '',
            'headimgurl' => $userInfo['headimgurl'] ?? '',
            'subscribe_time' => $userInfo['subscribe_time'] ?? '',
            'remark' => $userInfo['remark'] ?? '',
            'tagid_list' => is_array($userInfo['tagid_list']) ? implode(',', $userInfo['tagid_list']) : '',
            'status' => 1,
            'update_time' => date('Y-m-d H:i:s')
        ];

        if ($user) {
            Db::name('wechat_user')->where('openid', $openid)->update($data);
        } else {
            $data['create_time'] = date('Y-m-d H:i:s');
            Db::name('wechat_user')->insert($data);
        }

        // 尝试关联已有用户
        $this->autoBindUser($openid, $userInfo['unionid'] ?? '');
    }

    /**
     * 自动关联粉丝到用户
     */
    protected function autoBindUser(string $openid, string $unionid = ''): void
    {
        // 通过openid查找用户
        $user = UserModel::where('openid', $openid)->find();
        if (!$user && !empty($unionid)) {
            $user = UserModel::findByUnionid($unionid);
        }
        if (!$user) {
            return;
        }

        $wechatUser = WechatUserModel::where('openid', $openid)->find();
        if (!$wechatUser) {
            return;
        }

        // 双向关联
        if (!$wechatUser->user_id) {
            $wechatUser->user_id = $user->id;
            $wechatUser->save();
        }
        if (!$user->wechat_user_id) {
            $user->wechat_user_id = $wechatUser->id;
            $user->save();
        }
    }

    /**
     * 手动关联粉丝到用户
     */
    public function bindUser()
    {
        $wechatUserId = request()->post('wechat_user_id');
        $userId = request()->post('user_id');

        if (empty($wechatUserId) || empty($userId)) {
            return $this->error('参数不能为空');
        }

        $wechatUser = WechatUserModel::find($wechatUserId);
        if (!$wechatUser) {
            return $this->error('粉丝记录不存在');
        }

        // 如果粉丝已关联其他用户，先解绑
        if ($wechatUser->user_id && $wechatUser->user_id != $userId) {
            $oldUser = UserModel::find($wechatUser->user_id);
            if ($oldUser) {
                $oldUser->wechat_user_id = null;
                $oldUser->save();
            }
        }

        $user = UserModel::find($userId);
        if (!$user) {
            return $this->error('用户不存在');
        }

        // 如果用户已关联其他粉丝，先解绑
        if ($user->wechat_user_id && $user->wechat_user_id != $wechatUserId) {
            $oldWechatUser = WechatUserModel::find($user->wechat_user_id);
            if ($oldWechatUser) {
                $oldWechatUser->user_id = null;
                $oldWechatUser->save();
            }
        }

        // 双向关联
        $wechatUser->user_id = $userId;
        $wechatUser->save();

        $user->wechat_user_id = $wechatUserId;
        // 同步openid和unionid
        if (empty($user->openid)) {
            $user->openid = $wechatUser->openid;
        }
        if (empty($user->unionid) && !empty($wechatUser->unionid)) {
            $user->unionid = $wechatUser->unionid;
        }
        $user->save();

        return $this->success([
            'wechat_user_id' => $wechatUserId,
            'user_id' => $userId,
            'user_nickname' => $user->nickname,
            'wechat_nickname' => $wechatUser->nickname
        ], '关联成功');
    }

    /**
     * 解除粉丝与用户的关联
     */
    public function unbindUser()
    {
        $wechatUserId = request()->post('wechat_user_id');

        if (empty($wechatUserId)) {
            return $this->error('参数不能为空');
        }

        $wechatUser = WechatUserModel::find($wechatUserId);
        if (!$wechatUser) {
            return $this->error('粉丝记录不存在');
        }

        if ($wechatUser->user_id) {
            $user = UserModel::find($wechatUser->user_id);
            if ($user) {
                $user->wechat_user_id = null;
                $user->save();
            }
        }

        $wechatUser->user_id = null;
        $wechatUser->save();

        return $this->success(null, '解绑成功');
    }

    /**
     * 搜索可关联的用户（用于下拉选择）
     */
    public function searchUsers()
    {
        $keyword = request()->get('keyword', '');
        $limit = request()->get('limit', 20);

        $query = UserModel::where('status', 1);

        if ($keyword) {
            $query->whereLike('nickname|username|email|mobile', '%' . $keyword . '%');
        }

        $total = $query->count();
        $list = $query->field('id,username,nickname,email,mobile,openid,wechat_user_id')
            ->order('id', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();

        foreach ($list as &$item) {
            $item['is_bound'] = !empty($item['wechat_user_id']);
        }

        return $this->success([
            'list' => $list,
            'total' => $total
        ]);
    }

    public function list()
    {
        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 20);
            $keyword = request()->get('keyword', '');
            $status = request()->get('status', '');

            $query = Db::name('wechat_user');

            if ($keyword) {
                $query->whereLike('nickname|openid', '%' . $keyword . '%');
            }

            if ($status !== '') {
                $query->where('status', $status);
            }

            $total = $query->count();
            $list = $query->order('id', 'desc')->page($page, $limit)->select();

            $list = $list->toArray();
            foreach ($list as &$item) {
                $item['sex_text'] = [0 => '未知', 1 => '男', 2 => '女'][$item['sex']] ?? '未知';
                $item['status_text'] = ($item['status'] ?? 0) == 1 ? '已关注' : '已取消';
                if (!empty($item['subscribe_time'])) {
                    if (is_numeric($item['subscribe_time'])) {
                        $item['subscribe_time'] = date('Y-m-d H:i:s', $item['subscribe_time']);
                    }
                } else {
                    $item['subscribe_time'] = '-';
                }
                // 添加关联用户信息
                if (!empty($item['user_id'])) {
                    $boundUser = UserModel::find($item['user_id']);
                    if ($boundUser) {
                        $item['bound_user'] = [
                            'id' => $boundUser->id,
                            'username' => $boundUser->username,
                            'nickname' => $boundUser->nickname,
                            'email' => $boundUser->email,
                            'mobile' => $boundUser->mobile
                        ];
                    }
                }
            }

            return $this->success(['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit]);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        $model = Db::name('wechat_user')->find($id);
        if (!$model) {
            return $this->error('记录不存在');
        }

        $model['sex_text'] = [0 => '未知', 1 => '男', 2 => '女'][$model['sex']] ?? '未知';
        $model['status_text'] = ($model['status'] ?? 0) == 1 ? '已关注' : '已取消';
        if (!empty($model['subscribe_time'])) {
            if (is_numeric($model['subscribe_time'])) {
                $model['subscribe_time'] = date('Y-m-d H:i:s', $model['subscribe_time']);
            }
        } else {
            $model['subscribe_time'] = '-';
        }

        // 添加关联用户信息
        if (!empty($model['user_id'])) {
            $boundUser = UserModel::find($model['user_id']);
            if ($boundUser) {
                $model['bound_user'] = [
                    'id' => $boundUser->id,
                    'username' => $boundUser->username,
                    'nickname' => $boundUser->nickname,
                    'email' => $boundUser->email,
                    'mobile' => $boundUser->mobile,
                    'avatar' => $boundUser->avatar
                ];
            }
        }

        return $this->success($model);
    }

    /**
     * 搜索可关联的粉丝
     */
    public function searchFans()
    {
        $keyword = request()->get('keyword', '');
        $limit = request()->get('limit', 20);

        $query = WechatUserModel::where('status', 1);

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
                $boundUser = UserModel::find($item['user_id']);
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
}