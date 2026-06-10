<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信场景二维码增强控制器
 *
 * 扩展原有的 WechatSceneController 功能，支持永久二维码、字符串场景值等。
 * 场景表结构（wechat_scene）新增字段：
 * - is_permanent: 是否永久二维码 0临时 1永久
 * - scene_str: 场景字符串（永久二维码使用）
 */
class WechatScenePlusController extends \app\BaseController
{
    /**
     * 获取场景列表（分页）
     *
     * 接收参数: page(页码，默认1), limit(每页数量，默认10)
     * 读取 wechat_scene 表数据。
     */
    public function list()
    {
        try {
            $page = (int) request()->param('page', 1);
            $limit = (int) request()->param('limit', 10);

            $total = Db::name('wechat_scene')->count();
            $list = Db::name('wechat_scene')
                ->order('id', 'desc')
                ->page($page, $limit)
                ->select()
                ->toArray();

            return $this->success([
                'list' => $list,
                'total' => $total,
            ]);
        } catch (\Exception $e) {
            Log::error('获取场景列表异常: ' . $e->getMessage());
            return $this->error('获取数据失败: ' . $e->getMessage());
        }
    }

    /**
     * 创建场景
     *
     * 接收参数: name(场景名称), scene_id(场景值) 或 scene_str(场景字符串),
     * is_permanent(是否永久，默认0), description(场景描述)
     * 如果是永久二维码，scene_str 必须有值。
     */
    public function create()
    {
        try {
            $name = request()->param('name', '');
            $sceneId = request()->param('scene_id', '');
            $sceneStr = request()->param('scene_str', '');
            $isPermanent = (int) request()->param('is_permanent', 0);
            $description = request()->param('description', '');

            if (empty($name)) {
                return $this->error('场景名称不能为空');
            }

            // 如果是永久二维码，scene_str 必须有值
            if ($isPermanent && empty($sceneStr)) {
                return $this->error('永久二维码必须提供scene_str参数');
            }

            // 检查scene_id唯一性
            if (!empty($sceneId)) {
                $exists = Db::name('wechat_scene')->where('scene_id', $sceneId)->find();
                if ($exists) {
                    return $this->error('scene_id已存在');
                }
            }

            // 检查scene_str唯一性
            if (!empty($sceneStr)) {
                $exists = Db::name('wechat_scene')->where('scene_str', $sceneStr)->find();
                if ($exists) {
                    return $this->error('scene_str已存在');
                }
            }

            $data = [
                'name' => $name,
                'description' => $description,
                'is_permanent' => $isPermanent,
                'scene_str' => $sceneStr,
                'create_time' => date('Y-m-d H:i:s'),
            ];

            if (!empty($sceneId)) {
                $data['scene_id'] = $sceneId;
            }

            $id = Db::name('wechat_scene')->insertGetId($data);

            return $this->success([
                'id' => $id,
            ], '场景创建成功');
        } catch (\Exception $e) {
            Log::error('创建场景异常: ' . $e->getMessage());
            return $this->error('创建场景失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成二维码
     *
     * 接收参数: id(场景记录ID)
     * 查询场景记录，调用微信API创建二维码，保存二维码URL到记录。
     */
    public function generate()
    {
        try {
            $id = (int) request()->param('id', 0);
            if ($id <= 0) {
                return $this->error('请提供场景ID');
            }

            // 查询场景记录
            $scene = Db::name('wechat_scene')->find($id);
            if (!$scene) {
                return $this->error('场景不存在');
            }

            $isPermanent = !empty($scene['is_permanent']);
            $sceneId = $scene['scene_id'] ?? 0;
            $sceneStr = $scene['scene_str'] ?? '';

            // 有效时间，临时二维码默认7天
            $expireSeconds = $isPermanent ? 0 : 604800;

            // 调用微信API创建二维码
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->createQrcode($sceneId, $expireSeconds, $isPermanent, $sceneStr);

            if (!isset($result['ticket'])) {
                return $this->error('生成二维码失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $ticket = $result['ticket'];
            $qrCodeUrl = $wechatApi->getQrcodeUrl($ticket);

            // 更新 wechat_scene 表的 qr_code 字段
            Db::name('wechat_scene')->where('id', $id)->update([
                'qr_code' => $qrCodeUrl,
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'qr_code_url' => $qrCodeUrl,
                'ticket' => $ticket,
                'expire_seconds' => $expireSeconds,
            ], '二维码生成成功');
        } catch (\Exception $e) {
            Log::error('生成二维码异常: ' . $e->getMessage());
            return $this->error('生成二维码失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成永久二维码（快捷方法）
     *
     * 接收参数: id(场景记录ID) 或 scene_str(场景字符串)
     * 优先使用 scene_str 直接生成，否则通过 id 查询场景后生成。
     */
    public function generatePermanent()
    {
        try {
            $id = (int) request()->param('id', 0);
            $sceneStr = request()->param('scene_str', '');

            if (empty($sceneStr) && $id <= 0) {
                return $this->error('请提供id或scene_str参数');
            }

            // 如果提供的是 id，查询场景获取 scene_str
            if (empty($sceneStr) && $id > 0) {
                $scene = Db::name('wechat_scene')->find($id);
                if (!$scene) {
                    return $this->error('场景不存在');
                }
                $sceneStr = $scene['scene_str'] ?? '';
                if (empty($sceneStr)) {
                    return $this->error('该场景未配置scene_str，无法生成永久二维码');
                }
            }

            // 调用微信API创建永久二维码
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->createQrcode('', 0, true, $sceneStr);

            if (!isset($result['ticket'])) {
                return $this->error('生成永久二维码失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $ticket = $result['ticket'];
            $qrCodeUrl = $wechatApi->getQrcodeUrl($ticket);

            // 如果提供了 id，更新记录
            if ($id > 0) {
                Db::name('wechat_scene')->where('id', $id)->update([
                    'qr_code' => $qrCodeUrl,
                    'is_permanent' => 1,
                    'update_time' => date('Y-m-d H:i:s'),
                ]);
            }

            return $this->success([
                'qr_code_url' => $qrCodeUrl,
                'ticket' => $ticket,
                'scene_str' => $sceneStr,
            ], '永久二维码生成成功');
        } catch (\Exception $e) {
            Log::error('生成永久二维码异常: ' . $e->getMessage());
            return $this->error('生成永久二维码失败: ' . $e->getMessage());
        }
    }

    /**
     * 生成临时二维码（快捷方法）
     *
     * 接收参数: scene_id(场景值), expire_seconds(有效期秒数，默认7天604800)
     * 直接通过 scene_id 生成临时二维码。
     */
    public function generateTemp()
    {
        try {
            $sceneId = request()->param('scene_id', '');
            $expireSeconds = (int) request()->param('expire_seconds', 604800);

            if (empty($sceneId)) {
                return $this->error('scene_id不能为空');
            }

            if ($expireSeconds <= 0 || $expireSeconds > 604800) {
                return $this->error('有效期必须在1~604800秒之间（最大7天）');
            }

            // 调用微信API创建临时二维码
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->createQrcode((int) $sceneId, $expireSeconds, false);

            if (!isset($result['ticket'])) {
                return $this->error('生成临时二维码失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $ticket = $result['ticket'];
            $qrCodeUrl = $wechatApi->getQrcodeUrl($ticket);

            return $this->success([
                'qr_code_url' => $qrCodeUrl,
                'ticket' => $ticket,
                'expire_seconds' => $expireSeconds,
            ], '临时二维码生成成功');
        } catch (\Exception $e) {
            Log::error('生成临时二维码异常: ' . $e->getMessage());
            return $this->error('生成临时二维码失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除场景
     *
     * 接收参数: id(场景记录ID)
     * 删除 wechat_scene 表记录。
     */
    public function delete()
    {
        try {
            $id = (int) request()->param('id', 0);
            if ($id <= 0) {
                return $this->error('请提供场景ID');
            }

            // 检查场景是否存在
            $scene = Db::name('wechat_scene')->find($id);
            if (!$scene) {
                return $this->error('场景不存在');
            }

            Db::name('wechat_scene')->where('id', $id)->delete();

            return $this->success(null, '场景删除成功');
        } catch (\Exception $e) {
            Log::error('删除场景异常: ' . $e->getMessage());
            return $this->error('删除场景失败: ' . $e->getMessage());
        }
    }
}
