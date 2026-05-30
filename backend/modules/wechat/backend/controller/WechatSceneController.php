<?php

namespace app\modules\wechat\controller;

use think\facade\Db;
use think\facade\Request;

class WechatSceneController extends \app\controller\BaseController
{
    public function list()
    {
        try {
            $page = Request::get('page', 1);
            $limit = Request::get('limit', 10);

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

    public function detail($id)
    {
        try {
            $data = Db::name('wechat_scene')->find($id);
            return $this->success($data);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $data = Request::post();
            $data['create_time'] = date('Y-m-d H:i:s');
            $id = Db::name('wechat_scene')->insertGetId($data);
            return $this->success(['id' => $id], '添加成功');
        } catch (\Exception $e) {
            return $this->error('添加失败: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $data = Request::post();
            Db::name('wechat_scene')->where('id', $id)->update($data);
            return $this->success(null, '编辑成功');
        } catch (\Exception $e) {
            return $this->error('编辑失败: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Db::name('wechat_scene')->where('id', $id)->delete();
            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }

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
                $qrCodeUrl = 'https://mp.weixin.qq.com/cgi-bin/showqrcode?ticket=' . urlencode($result['ticket']);
                Db::name('wechat_scene')->where('id', $id)->update(['qr_code' => $qrCodeUrl]);
                return $this->success(['qr_code' => $qrCodeUrl], '二维码生成成功');
            }

            return $this->error('生成二维码失败: ' . ($result['errmsg'] ?? '未知错误'));
        } catch (\Exception $e) {
            return $this->error('生成失败: ' . $e->getMessage());
        }
    }

    protected function getWechatConfig(): array
    {
        return [
            'appid' => \app\model\Config::getValue('wechat_appid', ''),
            'appsecret' => \app\model\Config::getValue('wechat_appsecret', ''),
            'token' => \app\model\Config::getValue('wechat_token', ''),
        ];
    }

    protected function getAccessToken(array $config): ?string
    {
        $cacheKey = 'wechat_access_token';
        $token = \think\facade\Cache::get($cacheKey);

        if ($token) {
            return $token;
        }

        $url = sprintf(
            'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=%s&secret=%s',
            $config['appid'],
            $config['appsecret']
        );

        $response = @file_get_contents($url);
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
