<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信菜单增强控制器
 *
 * 在现有 WechatMenuController 基础上增强，支持更多菜单类型：
 * - scancode_push: 扫码推事件
 * - scancode_waitmsg: 扫码推事件且弹出消息接收中
 * - pic_sysphoto: 系统拍照发图
 * - pic_photo_or_album: 拍照或相册发图
 * - pic_weixin: 微信相册发图
 * - location_select: 获取地理位置
 * - miniprogram: 小程序跳转
 * - view_limited: 文章跳转
 *
 * 支持个性化菜单的创建、删除和匹配测试。
 */
class WechatMenuPlusController extends \app\BaseController
{
    /**
     * 从微信服务器拉取菜单
     *
     * 调用 WechatApi::getMenu() 获取当前菜单，
     * 解析微信菜单格式为本地格式，同步到本地 wechat_menu 表。
     */
    public function fetch()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getMenu();

            if ($result['errcode'] !== 0) {
                return $this->error('拉取菜单失败: ' . $result['errmsg']);
            }

            $menuData = $result['data']['selfmenu_info'] ?? [];
            if (empty($menuData['button'])) {
                return $this->success([
                    'list' => [],
                    'total' => 0,
                ], '当前无菜单');
            }

            // 清空本地菜单表，重新同步
            Db::name('wechat_menu')->where('parent_id', 0)->delete();

            $buttons = $menuData['button'];
            $sort = 0;
            foreach ($buttons as $button) {
                $sort++;
                $this->syncMenuItem($button, 0, $sort);
            }

            $list = Db::name('wechat_menu')->order('sort', 'asc')->select()->toArray();

            return $this->success([
                'list' => $list,
                'total' => count($list),
            ]);
        } catch (\Exception $e) {
            Log::error('拉取菜单异常: ' . $e->getMessage());
            return $this->error('拉取菜单失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除所有菜单
     *
     * 调用 WechatApi::deleteMenu() 删除微信服务器菜单，
     * 同时清空本地 wechat_menu 表。
     */
    public function deleteAll()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->deleteMenu();

            if ($result['errcode'] !== 0) {
                return $this->error('删除微信菜单失败: ' . $result['errmsg']);
            }

            // 清空本地菜单表
            Db::name('wechat_menu')->where('id', '>', 0)->delete();

            return $this->success(null, '菜单删除成功');
        } catch (\Exception $e) {
            Log::error('删除菜单异常: ' . $e->getMessage());
            return $this->error('删除菜单失败: ' . $e->getMessage());
        }
    }

    /**
     * 创建个性化菜单
     *
     * 接收参数:
     * - button: 菜单按钮数组
     * - matchrule: 匹配规则数组，支持字段:
     *   - tag_id: 用户标签ID
     *   - sex: 性别 1男 2女 0不限
     *   - country: 国家
     *   - province: 省份
     *   - city: 城市
     *   - client_type: 客户端类型 iphone/android
     *   - language: 语言 zh_CN/en/zh_TW
     *
     * 调用 WechatApi::createConditionalMenu($menuData) 创建个性化菜单，
     * 保存到本地 wechat_menu 表，标记为个性化菜单。
     */
    public function createConditional()
    {
        try {
            $buttons = request()->param('button', []);
            $matchRule = request()->param('matchrule', []);

            if (empty($buttons) || !is_array($buttons)) {
                return $this->error('button参数必须为非空数组');
            }

            if (empty($matchRule) || !is_array($matchRule)) {
                return $this->error('matchrule参数必须为非空数组');
            }

            // 构建微信API请求数据
            $menuData = [
                'button' => $this->buildMenuButtons($buttons),
                'matchrule' => $this->buildMatchRule($matchRule),
            ];

            Log::info('创建个性化菜单请求数据: ' . json_encode($menuData, JSON_UNESCAPED_UNICODE));

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->createConditionalMenu($menuData);

            if ($result['errcode'] !== 0) {
                return $this->error('创建个性化菜单失败: ' . $result['errmsg']);
            }

            $menuId = $result['data']['menuid'] ?? 0;

            // 保存到本地数据库，标记为个性化菜单
            Db::name('wechat_menu')->insert([
                'name' => '个性化菜单-' . $menuId,
                'type' => 'conditional',
                'key' => $menuId,
                'parent_id' => 0,
                'sort' => 0,
                'status' => 1,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'menu_id' => $menuId,
            ], '个性化菜单创建成功');
        } catch (\Exception $e) {
            Log::error('创建个性化菜单异常: ' . $e->getMessage());
            return $this->error('创建失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除个性化菜单
     *
     * 接收参数: menu_id(个性化菜单ID)
     * 调用 WechatApi::deleteConditionalMenu($menuId) 删除微信个性化菜单，
     * 同时删除本地记录。
     */
    public function deleteConditional()
    {
        try {
            $menuId = request()->param('menu_id', '');

            if (empty($menuId)) {
                return $this->error('menu_id参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->deleteConditionalMenu($menuId);

            if ($result['errcode'] !== 0) {
                return $this->error('删除个性化菜单失败: ' . $result['errmsg']);
            }

            // 删除本地记录
            Db::name('wechat_menu')
                ->where('type', 'conditional')
                ->where('key', $menuId)
                ->delete();

            return $this->success(null, '个性化菜单删除成功');
        } catch (\Exception $e) {
            Log::error('删除个性化菜单异常: ' . $e->getMessage());
            return $this->error('删除失败: ' . $e->getMessage());
        }
    }

    /**
     * 测试个性化菜单匹配
     *
     * 接收参数: user_id(可以是openid或userid)
     * 调用 WechatApi::tryMatchMenu($userId) 测试个性化菜单匹配结果。
     */
    public function tryMatch()
    {
        try {
            $userId = request()->param('user_id', '');

            if (empty($userId)) {
                return $this->error('user_id参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->tryMatchMenu($userId);

            if ($result['errcode'] !== 0) {
                return $this->error('测试菜单匹配失败: ' . $result['errmsg']);
            }

            $button = $result['data']['button'] ?? null;

            return $this->success([
                'matched_menu' => $button,
                'user_id' => $userId,
            ]);
        } catch (\Exception $e) {
            Log::error('测试菜单匹配异常: ' . $e->getMessage());
            return $this->error('测试失败: ' . $e->getMessage());
        }
    }

    /**
     * 同步单个菜单项到本地数据库
     *
     * @param array $button 菜单按钮数据
     * @param int $parentId 父菜单ID
     * @param int $sort 排序
     */
    protected function syncMenuItem(array $button, int $parentId, int $sort): void
    {
        $name = $button['name'] ?? '';
        $type = $button['type'] ?? 'click';
        $key = $button['key'] ?? '';
        $url = $button['value'] ?? $button['url'] ?? '';
        $mediaId = $button['media_id'] ?? '';
        $appid = $button['appid'] ?? '';
        $pagepath = $button['pagepath'] ?? '';

        // 子菜单没有 type 和 key/url
        if (isset($button['sub_button']) && is_array($button['sub_button'])) {
            $insertId = Db::name('wechat_menu')->insertGetId([
                'parent_id' => $parentId,
                'name' => $name,
                'type' => '',
                'key' => '',
                'url' => '',
                'media_id' => '',
                'appid' => '',
                'pagepath' => '',
                'sort' => $sort,
                'status' => 1,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            // 递归同步子菜单
            $subSort = 0;
            foreach ($button['sub_button'] as $subButton) {
                $subSort++;
                $this->syncMenuItem($subButton, $insertId, $subSort);
            }
        } else {
            Db::name('wechat_menu')->insert([
                'parent_id' => $parentId,
                'name' => $name,
                'type' => $type,
                'key' => $key,
                'url' => $url,
                'media_id' => $mediaId,
                'appid' => $appid,
                'pagepath' => $pagepath,
                'sort' => $sort,
                'status' => 1,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * 构建菜单按钮数据
     *
     * 支持所有微信菜单类型：click/view/scancode_push/scancode_waitmsg/
     * pic_sysphoto/pic_photo_or_album/pic_weixin/location_select/
     * miniprogram/view_limited
     *
     * @param array $buttons 菜单按钮数组
     * @return array 构建后的按钮数据
     */
    protected function buildMenuButtons(array $buttons): array
    {
        $result = [];
        $allowedTypes = [
            'click', 'view',
            'scancode_push', 'scancode_waitmsg',
            'pic_sysphoto', 'pic_photo_or_album', 'pic_weixin',
            'location_select',
            'miniprogram', 'view_limited',
        ];

        foreach ($buttons as $button) {
            $type = $button['type'] ?? 'click';
            if (!in_array($type, $allowedTypes)) {
                $type = 'click';
            }

            // view_limited 缺少 media_id 时回退为 click
            if ($type === 'view_limited') {
                $mediaId = $button['media_id'] ?? '';
                if ($mediaId === '') {
                    $type = 'click';
                }
            }

            // miniprogram 缺少 appid 时回退为 view
            if ($type === 'miniprogram') {
                $appid = $button['appid'] ?? '';
                if ($appid === '') {
                    $type = 'view';
                }
            }

            $item = ['name' => $button['name'] ?? '菜单', 'type' => $type];

            switch ($type) {
                case 'click':
                    $item['key'] = $button['key'] ?? 'default_key';
                    break;
                case 'view':
                    $item['url'] = $button['url'] ?? '#';
                    break;
                case 'scancode_push':
                case 'scancode_waitmsg':
                    $item['key'] = $button['key'] ?? 'scan_key';
                    break;
                case 'pic_sysphoto':
                case 'pic_photo_or_album':
                case 'pic_weixin':
                    $item['key'] = $button['key'] ?? 'pic_key';
                    break;
                case 'location_select':
                    $item['key'] = $button['key'] ?? 'location_key';
                    break;
                case 'miniprogram':
                    $item['url'] = $button['url'] ?? '#';
                    $item['appid'] = $button['appid'] ?? '';
                    $item['pagepath'] = $button['pagepath'] ?? '';
                    break;
                case 'view_limited':
                    $item['media_id'] = $button['media_id'] ?? '';
                    break;
            }

            // 处理子菜单
            if (isset($button['sub_button']) && is_array($button['sub_button'])) {
                // 父级菜单有 sub_button 时，去掉所有类型相关字段（微信要求）
                unset($item['type'], $item['key'], $item['url'], $item['media_id'], $item['appid'], $item['pagepath']);
                $item['sub_button'] = $this->buildMenuButtons($button['sub_button']);
            }

            $result[] = $item;
        }

        return $result;
    }

    /**
     * 构建匹配规则
     *
     * @param array $matchRule 匹配规则数组
     * @return array 构建后的匹配规则
     */
    protected function buildMatchRule(array $matchRule): array
    {
        $rule = [];
        $allowedFields = ['tag_id', 'sex', 'country', 'province', 'city', 'client_type', 'language'];

        foreach ($allowedFields as $field) {
            if (isset($matchRule[$field]) && $matchRule[$field] !== '') {
                $rule[$field] = (string) $matchRule[$field];
            }
        }

        // 匹配规则不能为空
        if (empty($rule)) {
            $rule['tag_id'] = '0';
        }

        return $rule;
    }
}
