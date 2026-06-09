<?php

namespace app\modules\wechat\backend\controller;

use app\model\Config as ConfigModel;
use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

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

    /**
     * 获取 WechatApi 服务实例
     */
    protected function getWechatApi(): WechatApi
    {
        return WechatApi::getInstance();
    }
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

            $menuData = $this->buildMenuData();
            if (empty($menuData['button'])) {
                return $this->error('请先在后台添加菜单');
            }

            $menuJson = json_encode($menuData, JSON_UNESCAPED_UNICODE);
            Log::info('Menu Data to Sync: ' . $menuJson);

            // 复用 WechatApi 服务中的 createMenu 方法，
            // 自动处理 access_token 获取、缓存、刷新和统一错误处理
            $result = $this->getWechatApi()->createMenu($menuData);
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

    /**
     * 获取微信配置（appid / appsecret / token）
     *
     * 注意：access_token 已统一由 WechatApi 服务管理，
     * 本方法仅返回公众号基础配置，用于运行前的配置完整性校验。
     */
    protected function getWechatConfig(): array
    {
        return [
            'appid' => ConfigModel::getValue('wechat_appid', ''),
            'appsecret' => ConfigModel::getValue('wechat_appsecret', ''),
            'token' => ConfigModel::getValue('wechat_token', ''),
        ];
    }
}
