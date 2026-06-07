<?php

namespace app\modules\wechat\backend\controller;

use think\facade\Db;
use think\facade\Log;
use app\model\Config as ConfigModel;

class WechatMenuController extends \app\BaseController
{
    /**
     * 微信支持的菜单类型白名单（10 种）
     */
    protected static $allowedTypes = [
        'click', 'view',
        'scancode_push', 'scancode_waitmsg',
        'pic_sysphoto', 'pic_photo_or_album', 'pic_weixin',
        'location_select',
        'miniprogram', 'view_limited',
    ];
    public function list()
    {
        try {
            $list = Db::name('wechat_menu')->order('sort', 'asc')->select()->toArray();

            foreach ($list as &$item) {
                if ($item['parent_id'] > 0) {
                    $parent = Db::name('wechat_menu')->find($item['parent_id']);
                    $item['parent_name'] = $parent ? $parent['name'] : '';
                } else {
                    $item['parent_name'] = '顶级菜单';
                }
            }

            return $this->success([
                'list' => $list,
                'total' => count($list)
            ]);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        try {
            $data = Db::name('wechat_menu')->find($id);
            return $this->success($data);
        } catch (\Exception $e) {
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $data = request()->post();
            
            $allowedFields = ['parent_id', 'name', 'type', 'key', 'url', 'media_id', 'appid', 'pagepath', 'sort', 'status'];
            $insertData = [];
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $insertData[$field] = $data[$field];
                }
            }

            // 类型白名单校验
            if (isset($insertData['type']) && !in_array($insertData['type'], self::$allowedTypes, true)) {
                $insertData['type'] = 'click';
            }
            
            $insertData['create_time'] = date('Y-m-d H:i:s');
            $insertData['update_time'] = date('Y-m-d H:i:s');
            
            $id = Db::name('wechat_menu')->insertGetId($insertData);
            return $this->success(['id' => $id], '添加成功');
        } catch (\Exception $e) {
            return $this->error('添加失败: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $data = request()->post();
            
            $allowedFields = ['parent_id', 'name', 'type', 'key', 'url', 'media_id', 'appid', 'pagepath', 'sort', 'status'];
            $updateData = [];
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateData[$field] = $data[$field];
                }
            }

            if (!empty($updateData)) {
                if (isset($updateData['type']) && !in_array($updateData['type'], self::$allowedTypes, true)) {
                    $updateData['type'] = 'click';
                }
                $updateData['update_time'] = date('Y-m-d H:i:s');
                Db::name('wechat_menu')->where('id', $id)->update($updateData);
            }
            
            return $this->success(null, '编辑成功');
        } catch (\Exception $e) {
            return $this->error('编辑失败: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Db::name('wechat_menu')->where('id', $id)->delete();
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

            $menuData = $this->buildMenuData();
            if (empty($menuData['button'])) {
                return $this->error('请先在后台添加菜单');
            }

            $menuJson = json_encode($menuData, JSON_UNESCAPED_UNICODE);
            Log::info('Menu Data to Sync: ' . $menuJson);

            $result = $this->createMenu($accessToken, $menuData);
            if ($result['errcode'] != 0) {
                Log::error('Menu Create Failed: ' . json_encode($result) . ', Menu Data: ' . $menuJson);
                return $this->error('菜单创建失败: ' . $result['errmsg'] . ' (详细信息已记录)');
            }

            return $this->success(null, '菜单同步成功');
        } catch (\Exception $e) {
            return $this->error('同步失败: ' . $e->getMessage());
        }
    }

    protected function buildMenuData(): array
    {
        $buttons = [];
        $parentMenus = Db::name('wechat_menu')->where('parent_id', 0)->where('status', 1)->order('sort', 'asc')->select();

        foreach ($parentMenus as $parent) {
            $childMenus = Db::name('wechat_menu')->where('parent_id', $parent['id'])->where('status', 1)->order('sort', 'asc')->select();
            
            $childCount = $childMenus ? count($childMenus) : 0;

            if ($childCount > 0) {
                $subButtons = [];
                foreach ($childMenus as $child) {
                    $subButtons[] = $this->buildMenuItem($child);
                }
                $buttons[] = [
                    'name' => $parent['name'],
                    'sub_button' => $subButtons
                ];
            } else {
                $buttons[] = $this->buildMenuItem($parent);
            }
        }

        return ['button' => $buttons];
    }

    protected function buildMenuItem($menu): array
    {
        $item = [
            'name' => trim($menu['name'] ?? '') ?: '菜单'
        ];

        $type = strtolower(trim($menu['type'] ?? ''));
        // 不在白名单的类型回退为 click
        if (empty($type) || !in_array($type, self::$allowedTypes, true)) {
            $type = 'click';
        }

        // view_limited 缺少 media_id 时回退为 click
        if ($type === 'view_limited') {
            $mediaId = trim($menu['media_id'] ?? '');
            if ($mediaId === '') {
                $type = 'click';
            }
        }

        // miniprogram 缺少 appid 时回退为 view
        if ($type === 'miniprogram') {
            $appid = trim($menu['appid'] ?? '');
            if ($appid === '') {
                $type = 'view';
            }
        }

        $item['type'] = $type;

        switch ($type) {
            case 'click':
            case 'scancode_push':
            case 'scancode_waitmsg':
            case 'pic_sysphoto':
            case 'pic_photo_or_album':
            case 'pic_weixin':
            case 'location_select':
                $item['key'] = trim($menu['key'] ?? '') ?: 'default_key';
                break;
            case 'view':
                $item['url'] = trim($menu['url'] ?? '') ?: '#';
                break;
            case 'miniprogram':
                $item['url'] = trim($menu['url'] ?? '') ?: '#';
                $item['appid'] = trim($menu['appid'] ?? '');
                $item['pagepath'] = trim($menu['pagepath'] ?? '');
                break;
            case 'view_limited':
                $item['media_id'] = trim($menu['media_id'] ?? '');
                break;
        }

        return $item;
    }

    protected function createMenu(string $accessToken, array $menuData): array
    {
        $url = "https://api.weixin.qq.com/cgi-bin/menu/create?access_token={$accessToken}";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($menuData, JSON_UNESCAPED_UNICODE));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true) ?: ['errcode' => -1, 'errmsg' => '请求失败'];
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
