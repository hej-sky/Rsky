<?php

namespace app\modules\miniapp\controller;

use app\modules\miniapp\model\MiniappPage;
use app\controller\index\BaseController;
use app\library\ModuleConfigTrait;

/**
 * 小程序 webview 控制器（前台公开）
 *
 * 提供动态解析 webview URL 的接口，供小程序端加载 H5 页面时调用。
 * 返回完整 URL 和无界微前端配置信息。
 *
 * 两种 H5 容器模式（由编译目标自动选择）：
 * - H5 编译目标：使用无界微前端（wujie）嵌入，支持子应用保活、props 通信
 * - 小程序编译目标：使用原生 <web-view> 组件
 */
class MiniappWebviewController extends BaseController
{
    use ModuleConfigTrait;

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'miniapp';
        $this->defaultConfig = [
            'config' => [
                'use_wujie' => false,
            ]
        ];
    }

    /**
     * 动态解析 webview URL
     *
     * 从后端获取完整 URL 和无界配置，防止前端篡改 URL。
     * 小程序端在进入 webview 页面时调用此接口。
     *
     * @return \think\response\Json URL 和配置信息
     */
    public function resolve()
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

        // 如果是纯原生页，不需要 webview
        if (empty($page->webview_type)) {
            return $this->error('该页面为原生页，无需 webview');
        }

        // 读取模块配置，判断是否启用无界微前端
        $config = $this->getConfigData();
        $useWujie = ($config['use_wujie'] ?? false)
            && in_array($page->webview_type, ['page', 'content']);

        // 关键代码：返回 wujie 加载所需的 URL + 配置
        return $this->success([
            'url'      => $page->webview_url_cached,
            'useWujie' => $useWujie,
            'pageId'   => $page->id,
            'title'    => $page->title,
        ]);
    }

    /**
     * 获取模块配置数据（内部使用）
     *
     * @return array 配置数组
     */
    protected function getConfigData(): array
    {
        $moduleJsonPath = root_path() . 'modules/' . $this->moduleCode . '/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $moduleData['config'] ?? [];
        }
        return $this->defaultConfig['config'] ?? [];
    }
}
