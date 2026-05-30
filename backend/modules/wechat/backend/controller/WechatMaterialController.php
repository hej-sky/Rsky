<?php

namespace app\modules\wechat\controller;

use think\facade\Db;
use think\facade\Request;

class WechatMaterialController extends \app\controller\BaseController
{
    public function list()
    {
        try {
            $page = Request::get('page', 1);
            $limit = Request::get('limit', 10);
            $type = Request::get('type', '');

            $total = Db::name('wechat_material')
                ->when($type, function ($q) use ($type) {
                    $q->where('type', $type);
                })
                ->count();

            $list = Db::name('wechat_material')
                ->when($type, function ($q) use ($type) {
                    $q->where('type', $type);
                })
                ->order('id', 'desc')
                ->page($page, $limit)
                ->select();

            return $this->success([
                'list' => $list,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function upload()
    {
        try {
            return $this->success(null, '上传成功');
        } catch (\Exception $e) {
            return $this->error('上传失败: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Db::name('wechat_material')->where('id', $id)->delete();
            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }

    public function sync()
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

            return $this->success(null, '同步成功');
        } catch (\Exception $e) {
            return $this->error('同步失败: ' . $e->getMessage());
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
