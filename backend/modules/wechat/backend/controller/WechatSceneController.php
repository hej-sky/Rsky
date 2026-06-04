<?php

namespace app\modules\wechat\backend\controller;

use think\facade\Db;

/**
 * 微信场景二维码管理控制器
 *
 * 功能说明：
 * 支持创建带参数的二维码（场景二维码），用于渠道追踪、活动推广等场景。
 * 用户扫描场景二维码关注时，会触发 subscribe 事件并携带场景值（EventKey）。
 *
 * 场景表结构（wechat_scene）：
 * - id: 主键ID
 * - name: 场景名称
 * - scene_id: 场景值（唯一）
 * - description: 场景描述
 * - qr_code: 二维码图片URL
 * - scan_count: 扫码次数
 * - status: 状态 1启用 0禁用
 *
 * 接口说明：
 * - GET  /api/admin/v1/wechatscene/list        场景列表（分页）
 * - GET  /api/admin/v1/wechatscene/detail/:id   场景详情
 * - POST /api/admin/v1/wechatscene/add          新增场景
 * - POST /api/admin/v1/wechatscene/edit/:id     编辑场景
 * - POST /api/admin/v1/wechatscene/delete/:id   删除场景
 * - POST /api/admin/v1/wechatscene/generate/:id 生成二维码（临时，7天有效期）
 *
 * 注意事项：
 * 1. scene_id 必须唯一
 * 2. 当前仅支持临时二维码（QR_SCENE），有效期7天（604800秒）
 * 3. 扫码统计通过 scan_count 字段记录，实际计数需在消息处理中手动累加
 * 4. 微信服务器推送的 scan 事件需配合自动回复规则使用
 *
 * @package app\modules\wechat\backend\controller
 */
class WechatSceneController extends \app\BaseController
{
    /**
     * 获取场景列表（分页）
     *
     * 请求参数：
     * - page: 页码，默认1
     * - limit: 每页数量，默认10
     *
     * @return \think\Response
     */
    public function list()
    {
        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 10);

            $total = Db::name('wechat_scene')->count();
            $list = Db::name('wechat_scene')->order('id', 'desc')->page($page, $limit)->select();

            return $this->success([
                'list' => $list,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取场景详情
     *
     * 路径参数：
     * - id: 场景记录ID
     *
     * @param mixed $id 场景记录ID
     * @return \think\Response
     */
    public function detail($id)
    {
        try {
            $data = Db::name('wechat_scene')->find($id);
            return $this->success($data);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 新增场景
     *
     * 请求参数（POST）：
     * - name: 场景名称（必填）
     * - scene_id: 场景值，必须唯一（必填）
     * - description: 场景描述（可选）
     *
     * @return \think\Response
     */
    public function add()
    {
        try {
            $data = request()->post();
            $data['create_time'] = date('Y-m-d H:i:s');
            $id = Db::name('wechat_scene')->insertGetId($data);
            return $this->success(['id' => $id], '添加成功');
        } catch (\Exception $e) {
            return $this->error('添加失败: ' . $e->getMessage());
        }
    }

    /**
     * 编辑场景
     *
     * 路径参数：
     * - id: 场景记录ID
     *
     * 请求参数（POST）：
     * - name: 场景名称（可选）
     * - scene_id: 场景值（可选，需保持唯一）
     * - description: 场景描述（可选）
     *
     * @param mixed $id 场景记录ID
     * @return \think\Response
     */
    public function edit($id)
    {
        try {
            $data = request()->post();
            Db::name('wechat_scene')->where('id', $id)->update($data);
            return $this->success(null, '编辑成功');
        } catch (\Exception $e) {
            return $this->error('编辑失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除场景
     *
     * 路径参数：
     * - id: 场景记录ID
     *
     * @param mixed $id 场景记录ID
     * @return \think\Response
     */
    public function delete($id)
    {
        try {
            Db::name('wechat_scene')->where('id', $id)->delete();
            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成场景二维码
     *
     * 调用微信API创建临时二维码（QR_SCENE类型），有效期7天（604800秒）。
     * 生成成功后，自动将二维码图片URL保存到场景记录的 qr_code 字段。
     *
     * 微信API：
     * POST https://api.weixin.qq.com/cgi-bin/qrcode/create?access_token=TOKEN
     *
     * 请求参数：
     * - action_name: QR_SCENE（临时二维码）
     * - expire_seconds: 604800（7天）
     * - action_info.scene.scene_id: 场景值
     *
     * 路径参数：
     * - id: 场景记录ID
     *
     * @param mixed $id 场景记录ID
     * @return \think\Response
     */
    public function generate($id)
    {
        try {
            $config = $this->getWechatConfig();
            if (empty($config['appid']) || empty($config['appsecret'])) {
                return $this->error('请先配置微信公众号参数');
            }

            $accessToken = $this->getAccessToken($config);
            if (!$accessToken) {
                return $this->error('获取微信access_token失败，请检查配置');
            }

            $scene = Db::name('wechat_scene')->find($id);
            if (!$scene) {
                return $this->error('场景不存在');
            }

            $url = sprintf(
                'https://api.weixin.qq.com/cgi-bin/qrcode/create?access_token=%s',
                $accessToken
            );

            $postData = json_encode([
                'action_name' => 'QR_SCENE',
                'expire_seconds' => 604800,
                'action_info' => [
                    'scene' => ['scene_id' => $scene['scene_id']]
                ]
            ]);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response ?: '', true);
            if (isset($result['ticket'])) {
                // 通过ticket拼接二维码图片URL
                $qrCodeUrl = 'https://mp.weixin.qq.com/cgi-bin/showqrcode?ticket=' . urlencode($result['ticket']);
                // 自动保存二维码URL到场景记录
                Db::name('wechat_scene')->where('id', $id)->update(['qr_code' => $qrCodeUrl]);
                return $this->success(['qr_code' => $qrCodeUrl], '二维码生成成功');
            }

            return $this->error('生成二维码失败: ' . ($result['errmsg'] ?? '未知错误'));
        } catch (\Exception $e) {
            return $this->error('生成失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取微信公众号配置
     *
     * @return array ['appid' => string, 'appsecret' => string, 'token' => string]
     */
    protected function getWechatConfig(): array
    {
        return [
            'appid' => \app\model\Config::getValue('wechat_appid', ''),
            'appsecret' => \app\model\Config::getValue('wechat_appsecret', ''),
            'token' => \app\model\Config::getValue('wechat_token', ''),
        ];
    }

    /**
     * 获取微信Access Token
     *
     * 优先从缓存获取，缓存未命中则调用微信API获取并缓存。
     * 缓存时间为 expires_in - 300 秒（提前5分钟过期，避免边界问题）。
     *
     * 微信API：
     * POST https://api.weixin.qq.com/cgi-bin/stable_token
     *
     * @param array $config 微信公众号配置（含appid、appsecret）
     * @return string|null Access Token，获取失败返回null
     */
    protected function getAccessToken(array $config): ?string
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
            'appid' => $config['appid'],
            'secret' => $config['appsecret'],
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
}
