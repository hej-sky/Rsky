<?php

namespace app\modules\miniapp\backend\controller;

use app\modules\miniapp\backend\model\MiniappPage;
use app\controller\index\BaseController;

/**
 * 小程序分享元数据控制器（前台公开）
 *
 * 提供页面级分享元数据接口，供小程序端 onShareAppMessage 调用。
 * 返回分享标题、图片、描述、路径等信息。
 *
 * 分享元数据优先级：
 * 1. 页面配置的 share_title / share_image / share_desc
 * 2. 回退到页面本身的 title / icon
 */
class MiniappShareController extends BaseController
{
    /**
     * 获取页面分享元数据
     *
     * @return \think\response\Json 分享配置数据
     */
    public function config()
    {
        $pageId = request()->param('page_id', 0);
        if ($pageId <= 0) {
            return $this->error('页面ID不能为空');
        }

        $page = MiniappPage::find($pageId);
        if (!$page) {
            return $this->error('页面不存在');
        }

        if ($page->status !== 1) {
            return $this->error('页面已禁用');
        }

        // 关键代码：返回小程序 onShareAppMessage 所需字段
        // 分享元数据优先使用页面配置，回退到页面本身的 title/icon
        return $this->success([
            'title'    => $page->share_title ?: $page->title,
            'imageUrl' => $page->share_image ?: $page->icon,
            'desc'     => $page->share_desc ?: '',
            'path'     => '/pages/webview/webview?id=' . $page->id,
        ]);
    }
}
