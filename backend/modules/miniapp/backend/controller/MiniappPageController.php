<?php

namespace app\modules\miniapp\backend\controller;

use app\modules\miniapp\backend\model\MiniappPage;
use app\modules\page\model\Page as PageModel;
use app\modules\content\model\Content as ContentModel;
use app\controller\admin\BaseController;
use app\library\FrontendDomain;

/**
 * 小程序页面配置控制器（后台管理）
 *
 * 提供小程序页面配置的 CRUD 功能，核心逻辑：
 * - 新增/编辑时自动拼接 webview_url_cached（含域名的完整 URL）
 * - 支持 4 种页面类型：纯原生 / 单页 / 内容 / 自定义 URL
 * - 单页和内容类型复用现有 Page/Content 模型的 slug 和 FrontendDomain 域名解析
 */
class MiniappPageController extends BaseController
{
    protected string $modelName = MiniappPage::class;
    protected string $notFoundMessage = '页面不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
    }

    /**
     * 获取页面列表（后台管理）
     *
     * 支持按关键词（标题）和状态筛选，按排序字段升序排列
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title'],
            ['field' => 'status']
        ], [['sort', 'asc'], ['id', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取页面详情
     */
    public function detail($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($page);
    }

    /**
     * 新增页面
     *
     * 关键逻辑：根据 webview_type 自动拼接 webview_url_cached
     * - page：从 Page 模型读取 slug，拼接 FrontendDomain + /page/{slug}
     * - content：从 Content 模型读取 slug，拼接 FrontendDomain + /content/{slug}
     * - custom：直接使用用户输入的 webview_url
     * - null（纯原生）：不拼接
     */
    public function add()
    {
        $data = request()->only([
            'title', 'native_path', 'icon',
            'webview_type', 'webview_target_id', 'webview_url',
            'sort', 'status',
            'share_title', 'share_image', 'share_desc',
            'require_login'
        ]);

        if (empty($data['title'])) {
            return $this->error('页面标题不能为空');
        }

        if (!isset($data['status'])) {
            $data['status'] = 1;
        }

        // 关键代码：根据 webview_type 自动拼接 webview_url_cached
        $data['webview_url_cached'] = $this->buildCachedUrl($data);

        $page = MiniappPage::create($data);
        return $this->success($page, '添加成功');
    }

    /**
     * 编辑页面
     *
     * 重新拼接 webview_url_cached，确保域名变更后缓存也能更新
     */
    public function edit($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only([
            'title', 'native_path', 'icon',
            'webview_type', 'webview_target_id', 'webview_url',
            'sort', 'status',
            'share_title', 'share_image', 'share_desc',
            'require_login'
        ]);

        // 关键代码：重新拼接 webview_url_cached
        $mergedData = array_merge($page->toArray(), $data);
        $data['webview_url_cached'] = $this->buildCachedUrl($mergedData);

        $page->save($data);
        return $this->success($page, '编辑成功');
    }

    /**
     * 删除页面
     */
    public function delete($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $page->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除
     */
    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return $this->error('请选择要删除的页面');
        }
        MiniappPage::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

    /**
     * 更新状态（启用/禁用）
     */
    public function updateStatus($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $status = request()->post('status', 0);
        $page->save(['status' => (int)$status]);
        return $this->success(null, '状态更新成功');
    }

    /**
     * 根据 webview_type 拼接完整 URL 并缓存
     *
     * 三种来源策略：
     * - page：读取 Page 模型的 slug，拼接 FrontendDomain::resolve('page') + /page/{slug}
     * - content：读取 Content 模型的 slug，拼接 FrontendDomain::resolve('content') + /content/{slug}
     * - custom：直接使用用户输入的 webview_url
     * - null（纯原生页）：返回 null
     *
     * @param array $data 页面数据
     * @return string|null 完整 URL 或 null
     */
    protected function buildCachedUrl(array $data): ?string
    {
        $webviewType = $data['webview_type'] ?? null;

        return match ($webviewType) {
            'page'    => $this->buildUrlForPage((int)($data['webview_target_id'] ?? 0)),
            'content' => $this->buildUrlForContent((int)($data['webview_target_id'] ?? 0)),
            'custom'  => $data['webview_url'] ?? null,
            default   => null,
        };
    }

    /**
     * 拼接单页类型的完整 URL
     *
     * 复用现有 Page 模型的 slug 和 FrontendDomain 域名解析
     *
     * @param int $targetId 单页主键 ID
     * @return string|null 完整 URL，如 https://example.com/page/abc12345
     */
    protected function buildUrlForPage(int $targetId): ?string
    {
        if ($targetId <= 0) return null;
        $page = PageModel::find($targetId);
        if (!$page || empty($page->slug)) return null;
        $domain = FrontendDomain::resolve('page');
        return rtrim($domain, '/') . '/page/' . $page->slug;
    }

    /**
     * 拼接内容类型的完整 URL
     *
     * 复用现有 Content 模型的 slug 和 FrontendDomain 域名解析
     *
     * @param int $targetId 内容主键 ID
     * @return string|null 完整 URL，如 https://example.com/content/xyz67890
     */
    protected function buildUrlForContent(int $targetId): ?string
    {
        if ($targetId <= 0) return null;
        $content = ContentModel::find($targetId);
        if (!$content || empty($content->slug)) return null;
        $domain = FrontendDomain::resolve('content');
        return rtrim($domain, '/') . '/content/' . $content->slug;
    }
}
