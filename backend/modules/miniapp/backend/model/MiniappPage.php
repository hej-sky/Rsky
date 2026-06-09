<?php

namespace app\modules\miniapp\backend\model;

use think\Model;

/**
 * 小程序页面配置模型
 *
 * 管理小程序中展示的页面列表，支持两种页面类型：
 * 1. 纯原生页：webview_type 为 null，使用 native_path 跳转
 * 2. H5 webview 页：webview_type 为 page/content/custom，
 *    通过 <web-view>（小程序端）或无界微前端（H5端）嵌入 RskyCMS 前台页面
 *
 * webview_url_cached 字段缓存了完整的 URL（含域名），
 * 新增/编辑时由控制器自动拼接，避免每次请求都查询 Page/Content 模型
 */
class MiniappPage extends Model
{
    protected $name = 'miniapp_page';

    // 自动写入时间戳
    protected $autoWriteTimestamp = true;

    /**
     * 获取状态文本
     */
    public function getStatusTextAttr($value, $data)
    {
        $status = [0 => '禁用', 1 => '启用'];
        return $status[$data['status']] ?? '未知';
    }

    /**
     * 获取 webview 类型文本
     */
    public function getWebviewTypeTextAttr($value, $data)
    {
        $types = [
            null      => '纯原生页',
            'page'    => '单页',
            'content' => '内容',
            'custom'  => '自定义URL',
        ];
        return $types[$data['webview_type'] ?? null] ?? '未知';
    }
}
