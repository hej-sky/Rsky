<?php

namespace app\modules\wechat\backend\controller;

use think\facade\Db;
use think\facade\Cache;
use app\model\Config as ConfigModel;

class WechatMaterialController extends \app\BaseController
{
    public function list()
    {
        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 10);
            $type = request()->get('type', '');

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

    /**
     * 上传图片到微信素材库
     */
    public function upload()
    {
        try {
            $file = request()->file('file');
            if (!$file) {
                return $this->error('请选择要上传的文件');
            }

            // 验证文件类型
            $ext = strtolower($file->extension());
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];
            if (!in_array($ext, $allowedExts)) {
                return $this->error('不支持的文件类型，仅支持 jpg/png/gif/bmp');
            }

            // move 前先保存文件信息（move 后原临时文件被移走，getSize/getOriginalName 会失败）
            $originalName = $file->getOriginalName();
            $fileSize = $file->getSize();
            $type = request()->post('type', 'image');

            // 验证文件大小（微信限制 10MB）
            if ($fileSize > 10 * 1024 * 1024) {
                return $this->error('文件大小不能超过 10MB');
            }

            // 保存到本地临时目录
            $tempDir = app()->getRootPath() . 'runtime/temp/';
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }
            $localPath = $tempDir . $file->hash('sha256') . '.' . $ext;
            $file->move(dirname($localPath), basename($localPath));

            // 上传到微信永久素材库（永久素材会返回 url，可预览）
            $result = $this->uploadToWechatPermanent($localPath, $type);

            // 清理临时文件
            if (file_exists($localPath)) {
                unlink($localPath);
            }

            if (!$result) {
                return $this->error('上传到微信素材库失败，请检查公众号配置');
            }

            // 保存到素材表
            Db::name('wechat_material')->insert([
                'title' => $originalName,
                'type' => $type,
                'url' => $result['url'] ?? '',
                'media_id' => $result['media_id'] ?? '',
                'thumb_url' => $result['url'] ?? '',
                'file_size' => $fileSize,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'media_id' => $result['media_id'],
                'url' => $result['url']
            ], '上传成功');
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

            $types = ['image', 'voice', 'video'];
            $totalCount = 0;

            foreach ($types as $type) {
                $offset = 0;
                $count = 20;
                $hasMore = true;

                while ($hasMore) {
                    $url = "https://api.weixin.qq.com/cgi-bin/material/batchget_material?access_token={$accessToken}";
                    $postData = json_encode([
                        'type' => $type,
                        'offset' => $offset,
                        'count' => $count,
                    ]);

                    $response = $this->httpPost($url, $postData);
                    $data = json_decode($response, true);

                    if (isset($data['errcode']) && $data['errcode'] !== 0) {
                        break;
                    }

                    $items = $data['item'] ?? [];
                    $itemCount = count($items);

                    foreach ($items as $item) {
                        $exists = Db::name('wechat_material')
                            ->where('media_id', $item['media_id'])
                            ->find();

                        if (!$exists) {
                            $content = $item['content'] ?? [];
                            Db::name('wechat_material')->insert([
                                'title' => $content['title'] ?? $item['name'] ?? '未命名素材',
                                'type' => $type,
                                'url' => $content['url'] ?? ($item['url'] ?? ''),
                                'media_id' => $item['media_id'] ?? '',
                                'thumb_url' => $content['url'] ?? ($item['url'] ?? ''),
                                'create_time' => date('Y-m-d H:i:s'),
                                'update_time' => date('Y-m-d H:i:s'),
                            ]);
                            $totalCount++;
                        } else {
                            // 更新已有记录的 url（微信图片 url 会过期，需刷新）
                            $newUrl = $content['url'] ?? ($item['url'] ?? '');
                            if (!empty($newUrl) && $newUrl !== $exists['url']) {
                                Db::name('wechat_material')
                                    ->where('media_id', $item['media_id'])
                                    ->update([
                                        'url' => $newUrl,
                                        'thumb_url' => $newUrl,
                                        'update_time' => date('Y-m-d H:i:s'),
                                    ]);
                            }
                        }
                    }

                    $offset += $itemCount;
                    $hasMore = $itemCount >= $count;
                }
            }

            return $this->success(['synced' => $totalCount], "同步成功，新增 {$totalCount} 条素材");
        } catch (\Exception $e) {
            return $this->error('同步失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取素材列表（供自动回复选择使用）
     */
    public function getMaterialList()
    {
        try {
            $type = request()->get('type', 'image');
            $limit = (int)request()->get('limit', 100);

            $list = Db::name('wechat_material')
                ->where('type', $type)
                ->order('id', 'desc')
                ->limit($limit)
                ->select();

            $result = [];
            foreach ($list as $item) {
                $result[] = [
                    'id' => $item['id'],
                    'title' => $item['title'] ?? '',
                    'media_id' => $item['media_id'] ?? '',
                    'url' => $item['url'] ?? '',
                    'thumb_url' => $item['thumb_url'] ?? '',
                    'type' => $item['type'] ?? '',
                ];
            }

            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error('获取素材列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 从微信素材库同步图片列表
     */
    public function syncFromWechat()
    {
        try {
            $config = $this->getWechatConfig();
            if (empty($config['appid']) || empty($config['appsecret'])) {
                return $this->error('请先配置微信公众号参数');
            }

            $accessToken = $this->getAccessToken($config);
            if (!$accessToken) {
                return $this->error('获取微信access_token失败');
            }

            $url = "https://api.weixin.qq.com/cgi-bin/material/batchget_material?access_token={$accessToken}";
            $postData = json_encode([
                'type' => 'image',
                'offset' => 0,
                'count' => 20,
            ]);

            $response = $this->httpPost($url, $postData);
            $data = json_decode($response, true);

            if (isset($data['errcode']) && $data['errcode'] !== 0) {
                return $this->error('获取微信素材失败: ' . ($data['errmsg'] ?? '未知错误'));
            }

            $count = 0;
            if (!empty($data['item'])) {
                foreach ($data['item'] as $item) {
                    $exists = Db::name('wechat_material')
                        ->where('media_id', $item['media_id'])
                        ->find();

                    if (!$exists) {
                        $content = $item['content'] ?? [];
                        Db::name('wechat_material')->insert([
                            'title' => $content['title'] ?? $item['name'] ?? '未命名素材',
                            'type' => 'image',
                            'url' => $content['url'] ?? '',
                            'media_id' => $item['media_id'] ?? '',
                            'thumb_url' => $content['url'] ?? '',
                            'create_time' => date('Y-m-d H:i:s'),
                            'update_time' => date('Y-m-d H:i:s'),
                        ]);
                        $count++;
                    }
                }
            }

            return $this->success(['synced' => $count], "同步成功，新增 {$count} 条素材");
        } catch (\Exception $e) {
            return $this->error('同步失败: ' . $e->getMessage());
        }
    }

    /**
     * 上传图片到微信临时素材
     */
    protected function uploadToWechat(string $filePath, string $ext): ?array
    {
        $config = $this->getWechatConfig();
        $accessToken = $this->getAccessToken($config);
        if (!$accessToken) {
            return null;
        }

        $url = "https://api.weixin.qq.com/cgi-bin/media/upload?access_token={$accessToken}&type=image";

        $response = $this->httpUpload($url, $filePath);
        $data = json_decode($response, true);

        if (isset($data['media_id']) && $data['media_id']) {
            return [
                'media_id' => $data['media_id'],
                'url' => $data['url'] ?? '',
            ];
        }

        return null;
    }

    /**
     * 上传素材到微信永久素材库
     */
    protected function uploadToWechatPermanent(string $filePath, string $type = 'image'): ?array
    {
        $config = $this->getWechatConfig();
        $accessToken = $this->getAccessToken($config);
        if (!$accessToken) {
            return null;
        }

        $url = "https://api.weixin.qq.com/cgi-bin/material/add_material?access_token={$accessToken}&type={$type}";

        $response = $this->httpUpload($url, $filePath);
        $data = json_decode($response, true);

        if (isset($data['media_id']) && $data['media_id']) {
            return [
                'media_id' => $data['media_id'],
                'url' => $data['url'] ?? '',
            ];
        }

        return null;
    }

    /**
     * 发送 HTTP POST 请求
     */
    protected function httpPost(string $url, string $data): string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response ?: '';
    }

    /**
     * 发送文件上传请求
     */
    protected function httpUpload(string $url, string $filePath): string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $file = new \CURLFile($filePath);
        curl_setopt($ch, CURLOPT_POSTFIELDS, ['media' => $file]);

        $response = curl_exec($ch);
        curl_close($ch);
        return $response ?: '';
    }

    protected function getWechatConfig(): array
    {
        return [
            'appid' => ConfigModel::getValue('wechat_appid', ''),
            'appsecret' => ConfigModel::getValue('wechat_appsecret', ''),
            'token' => ConfigModel::getValue('wechat_token', ''),
        ];
    }

    protected function getAccessToken(array $config): ?string
    {
        $cacheKey = 'wechat_access_token_stable';
        $token = Cache::get($cacheKey);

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
            Cache::set($cacheKey, $token, $expiresIn - 300);
            return $token;
        }

        return null;
    }
}
