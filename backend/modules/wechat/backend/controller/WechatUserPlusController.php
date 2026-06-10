<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信用户增强控制器
 *
 * 提供用户详细信息查询、备注修改、黑名单管理等增强功能。
 */
class WechatUserPlusController extends \app\BaseController
{
    /**
     * 获取用户详细信息
     *
     * 接收参数: openid - 用户openid
     * 调用微信API获取用户最新信息，同时查询本地 wechat_user 表数据，
     * 合并后返回给前端展示。
     */
    public function getInfo()
    {
        try {
            $openid = request()->get('openid', '');
            if (empty($openid)) {
                return $this->error('openid不能为空');
            }

            // 从微信API获取最新信息
            $wechatApi = WechatApi::getInstance();
            $apiResult = $wechatApi->getUserInfo($openid);

            // 查询本地数据库记录
            $localUser = Db::name('wechat_user')->where('openid', $openid)->find();

            // 合并数据：本地数据为基础，微信API数据覆盖
            $merged = $localUser ?: [];
            if (($apiResult['errcode'] ?? 0) === 0 && !empty($apiResult['data'])) {
                $wxData = $apiResult['data'];
                foreach ($wxData as $key => $value) {
                    $merged[$key] = $value;
                }
            }

            // 补充友好显示字段
            $merged['sex_text'] = [0 => '未知', 1 => '男', 2 => '女'][$merged['sex'] ?? 0] ?? '未知';
            $merged['subscribe_text'] = !empty($merged['subscribe_time'])
                ? (is_numeric($merged['subscribe_time']) ? date('Y-m-d H:i:s', $merged['subscribe_time']) : $merged['subscribe_time'])
                : '-';

            return $this->success($merged);
        } catch (\Exception $e) {
            Log::error('获取用户详细信息异常: ' . $e->getMessage());
            return $this->error('获取用户详细信息失败: ' . $e->getMessage());
        }
    }

    /**
     * 同步单个用户
     *
     * 接收参数: openid - 用户openid
     * 调用微信API获取用户信息，更新本地 wechat_user 表。
     */
    public function syncUser()
    {
        try {
            $openid = request()->post('openid', '');
            if (empty($openid)) {
                return $this->error('openid不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getUserInfo($openid);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取微信用户信息失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $userInfo = $result['data'];
            $this->saveUserToLocal($userInfo);

            return $this->success(null, '同步用户成功');
        } catch (\Exception $e) {
            Log::error('同步用户异常: ' . $e->getMessage());
            return $this->error('同步用户失败: ' . $e->getMessage());
        }
    }

    /**
     * 修改用户备注名
     *
     * 接收参数: openid - 用户openid, remark - 备注名
     * 调用微信API修改备注，成功后更新本地 wechat_user.remark 字段。
     */
    public function updateRemark()
    {
        try {
            $openid = request()->post('openid', '');
            $remark = request()->post('remark', '');

            if (empty($openid) || empty($remark)) {
                return $this->error('参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->updateUserRemark($openid, $remark);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('修改备注失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 更新本地备注
            Db::name('wechat_user')->where('openid', $openid)->update([
                'remark' => $remark,
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success(null, '修改备注成功');
        } catch (\Exception $e) {
            Log::error('修改备注异常: ' . $e->getMessage());
            return $this->error('修改备注失败: ' . $e->getMessage());
        }
    }

    /**
     * 批量修改备注
     *
     * 接收参数: openid_list - openid数组, remark - 备注名
     * 调用微信API批量修改备注，成功后批量更新本地备注。
     */
    public function batchUpdateRemark()
    {
        try {
            $openidList = request()->post('openid_list', []);
            $remark = request()->post('remark', '');

            if (empty($openidList) || !is_array($openidList) || empty($remark)) {
                return $this->error('参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->batchUpdateRemark($openidList, $remark);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('批量修改备注失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 批量更新本地备注
            Db::name('wechat_user')
                ->whereIn('openid', $openidList)
                ->update([
                    'remark' => $remark,
                    'update_time' => date('Y-m-d H:i:s'),
                ]);

            return $this->success(null, '批量修改备注成功');
        } catch (\Exception $e) {
            Log::error('批量修改备注异常: ' . $e->getMessage());
            return $this->error('批量修改备注失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取黑名单列表
     *
     * 接收参数: begin_openid - 起始openid（可选，用于分页）
     * 调用微信API获取黑名单openid列表。
     */
    public function getBlacklist()
    {
        try {
            $beginOpenid = request()->get('begin_openid', '');

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getBlacklist($beginOpenid);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取黑名单失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $data = $result['data'] ?? [];

            return $this->success([
                'total' => $data['total'] ?? 0,
                'openid_list' => $data['openid_list'] ?? [],
                'next_openid' => $data['next_openid'] ?? '',
                'has_more' => !empty($data['next_openid']),
            ]);
        } catch (\Exception $e) {
            Log::error('获取黑名单异常: ' . $e->getMessage());
            return $this->error('获取黑名单失败: ' . $e->getMessage());
        }
    }

    /**
     * 拉黑用户
     *
     * 接收参数: openid_list - 要拉黑的openid数组
     * 调用微信API批量拉黑用户。
     */
    public function addToBlacklist()
    {
        try {
            $openidList = request()->post('openid_list', []);

            if (empty($openidList) || !is_array($openidList)) {
                return $this->error('openid_list不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->batchBlacklist($openidList);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('拉黑用户失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success(null, '拉黑成功');
        } catch (\Exception $e) {
            Log::error('拉黑用户异常: ' . $e->getMessage());
            return $this->error('拉黑用户失败: ' . $e->getMessage());
        }
    }

    /**
     * 取消拉黑
     *
     * 接收参数: openid_list - 要取消拉黑的openid数组
     * 调用微信API批量取消拉黑用户。
     */
    public function removeFromBlacklist()
    {
        try {
            $openidList = request()->post('openid_list', []);

            if (empty($openidList) || !is_array($openidList)) {
                return $this->error('openid_list不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->batchUnblacklist($openidList);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('取消拉黑失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success(null, '取消拉黑成功');
        } catch (\Exception $e) {
            Log::error('取消拉黑异常: ' . $e->getMessage());
            return $this->error('取消拉黑失败: ' . $e->getMessage());
        }
    }

    /**
     * 批量获取用户信息
     *
     * 接收参数: openid_list - openid数组
     * 调用微信API批量获取用户信息，返回批量结果。
     */
    public function batchGetUserInfo()
    {
        try {
            $openidList = request()->post('openid_list', []);

            if (empty($openidList) || !is_array($openidList)) {
                return $this->error('openid_list不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->batchGetUserInfo($openidList);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('批量获取用户信息失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $userList = $result['data']['user_info_list'] ?? [];

            return $this->success([
                'count' => count($userList),
                'list' => $userList,
            ]);
        } catch (\Exception $e) {
            Log::error('批量获取用户信息异常: ' . $e->getMessage());
            return $this->error('批量获取用户信息失败: ' . $e->getMessage());
        }
    }

    /**
     * 保存用户信息到本地表
     *
     * @param array $userInfo 微信返回的用户信息
     */
    protected function saveUserToLocal(array $userInfo): void
    {
        $openid = $userInfo['openid'] ?? '';
        if (empty($openid)) {
            return;
        }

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
            'tagid_list' => is_array($userInfo['tagid_list'] ?? null)
                ? implode(',', $userInfo['tagid_list'])
                : '',
            'subscribe' => $userInfo['subscribe'] ?? 1,
            'status' => 1,
            'update_time' => date('Y-m-d H:i:s'),
        ];

        $exists = Db::name('wechat_user')->where('openid', $openid)->find();
        if ($exists) {
            Db::name('wechat_user')->where('openid', $openid)->update($data);
        } else {
            $data['create_time'] = date('Y-m-d H:i:s');
            Db::name('wechat_user')->insert($data);
        }
    }
}
