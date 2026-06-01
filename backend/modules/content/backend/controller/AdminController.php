<?php
declare (strict_types = 1);

namespace app\modules\content\backend\controller;

use app\modules\content\model\Content as ContentModel;
use app\controller\admin\BaseController;
use app\service\ContentAccessService;
use app\dto\CheckAccessDTO;
use app\repository\ContentRepository;

/**
 * 内容管理后台控制器
 * 
 * 业务逻辑已委托给 ContentRepository 和 ContentAccessService
 */
class AdminController extends BaseController
{
    protected ContentRepository $contentRepository;
    protected ContentAccessService $accessService;
    protected string $modelName = ContentModel::class;
    protected string $notFoundMessage = '内容不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->contentRepository = new ContentRepository();
        $this->accessService = new ContentAccessService();
    }

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'catid'],
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|subtitle'],
            ['field' => 'status'],
            ['field' => 'flag', 'type' => 'like'],
        ], [['listorder', 'asc'], ['id', 'desc']], ['category']);
        return $this->success($data);
    }

    public function listWithAccess()
    {
        $categoryId = request()->get('catid', 0);
        $keyword = request()->get('keyword', '');
        $page = (int)request()->get('page', 1);
        $limit = (int)request()->get('limit', 10);
        $userId = $this->getUserId();
        
        $query = ContentModel::where('status', 1);
        if ($categoryId > 0) $query->where('category_id', $categoryId);
        if ($keyword) $query->whereLike('title|subtitle', "%{$keyword}%");
        
        $total = $query->count();
        $contents = $query->order('listorder', 'asc')->order('id', 'desc')->page($page, $limit)->select();
        
        $list = [];
        foreach ($contents as $content) {
            $item = $content->toArray();
            $checkDTO = new CheckAccessDTO();
            $checkDTO->contentType = 'content';
            $checkDTO->targetId = $content->id;
            $checkDTO->targetType = 'content';
            $checkDTO->userId = $userId > 0 ? (int)$userId : null;
            $accessResult = $this->accessService->checkAccess($checkDTO);
            $item['access_info'] = ['allowed' => $accessResult['allowed'], 'reason' => $accessResult['reason'], 'preview' => $accessResult['preview']];
            if (!$accessResult['allowed'] && $accessResult['preview']['allowed']) {
                $item['preview_content'] = $this->accessService->getPreviewText($content->content, $accessResult['preview']['length']);
                $item['content'] = '【需要权限才能查看完整内容】';
            } elseif (!$accessResult['allowed']) {
                $item['content'] = '【无访问权限】';
            }
            if ($accessResult['allowed']) $item['has_full_access'] = true;
            $list[] = $item;
        }
        
        return $this->success(['list' => $list, 'total' => $total, 'page' => (int)$page, 'limit' => (int)$limit, 'user_id' => $userId, 'has_login' => $userId > 0]);
    }

    public function checkAccess($slug)
    {
        $userId = $this->getUserId();
        $content = is_numeric($slug) ? ContentModel::find((int)$slug) : ContentModel::where('slug', $slug)->find();
        if (!$content) throw new \think\exception\HttpException(404, $this->notFoundMessage);

        $checkDTO = new CheckAccessDTO();
        $checkDTO->contentType = 'content';
        $checkDTO->targetId = (int)$content->id;
        $checkDTO->targetType = 'content';
        $checkDTO->userId = $userId > 0 ? (int)$userId : null;
        $result = $this->accessService->checkAccess($checkDTO);

        if ($result['allowed']) $result['content'] = $content;
        elseif ($result['preview']['allowed']) $result['preview_content'] = $this->accessService->getPreviewText($content->content, $result['preview']['length']);

        return $this->success($result);
    }

    public function detail($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage, ['category']);
        return $this->success($content);
    }

    public function add()
    {
        $data = request()->only(['title', 'subtitle', 'catid', 'thumb', 'description', 'content', 'seo_title', 'seo_keywords', 'seo_description', 'flag', 'status', 'listorder', 'author', 'source']);
        if (empty($data['title'])) return $this->error('标题不能为空');
        $data['catid'] = $data['catid'] ?? 0;
        $data['status'] = $data['status'] ?? 1;
        $data['listorder'] = $data['listorder'] ?? 0;
        $data['inputtime'] = time();
        $data['updatetime'] = time();
        if (isset($data['flag']) && is_array($data['flag'])) $data['flag'] = implode(',', $data['flag']);
        $content = ContentModel::create($data);
        return $this->success($content, '添加成功');
    }

    public function edit($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['title', 'subtitle', 'catid', 'thumb', 'description', 'content', 'seo_title', 'seo_keywords', 'seo_description', 'flag', 'status', 'listorder', 'author', 'source']);
        if (isset($data['flag']) && is_array($data['flag'])) $data['flag'] = implode(',', $data['flag']);
        $data['updatetime'] = time();
        $content->save($data);
        return $this->success($content, '编辑成功');
    }

    public function delete($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $content->delete();
        return $this->success(null, '删除成功');
    }

    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) return $this->error('请选择要删除的内容');
        ContentModel::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

    public function batchMoveCategory()
    {
        $ids = request()->post('ids', []);
        $catid = request()->post('catid', 0);
        if (empty($ids)) return $this->error('请选择要移动的内容');
        $this->contentRepository->batchMoveCategory($ids, $catid);
        return $this->success(null, '批量移动成功');
    }

    public function batchAddFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) return $this->error('参数错误');
        $this->contentRepository->batchAddFlag($ids, $flag);
        return $this->success(null, '操作成功');
    }

    public function batchRemoveFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) return $this->error('参数错误');
        $this->contentRepository->batchRemoveFlag($ids, $flag);
        return $this->success(null, '操作成功');
    }

    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/content/module.json';
        if (file_exists($moduleJsonPath)) return $this->success(json_decode(file_get_contents($moduleJsonPath), true));
        return $this->success(['code' => 'content', 'name' => '内容管理', 'description' => '内容管理模块', 'version' => '1.0.0', 'author' => 'RskyCMS', 'icon' => 'Document', 'sort' => 10]);
    }

    public function saveConfig()
    {
        $data = request()->post();
        $moduleJsonPath = root_path() . 'modules/content/module.json';
        if (!file_exists($moduleJsonPath)) return $this->error('模块配置文件不存在');
        $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
        foreach (['name', 'description', 'author', 'icon', 'sort'] as $field) {
            if (isset($data[$field])) $moduleData[$field] = $field === 'sort' ? (int)$data[$field] : $data[$field];
        }
        if (!isset($moduleData['config'])) $moduleData['config'] = [];
        foreach (['frontend_domain', 'detail_path', 'list_path'] as $field) {
            if (isset($data[$field])) $moduleData['config'][$field] = $data[$field];
        }
        return file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ? $this->success(null, '配置保存成功') : $this->error('配置保存失败');
    }

    protected function getUserId(): int
    {
        $userId = request()->header('X-User-Id') ?? 0;
        return (int)($userId ?: session('user_id', 0));
    }
}
