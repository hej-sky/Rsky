<?php
declare (strict_types = 1);

namespace app\modules\content\backend\controller;

use app\modules\content\model\Content as ContentModel;
use app\controller\admin\BaseController;
use app\service\ContentAccessService;
use app\dto\CheckAccessDTO;
use app\repository\ContentRepository;
use app\library\ModuleConfigTrait;

/**
 * 内容管理后台控制器
 *
 * 提供内容（文章）的后台管理功能，包括：
 * - 内容的增删改查及批量操作
 * - 带访问权限检查的内容列表和详情查询（前台API使用）
 * - 内容访问权限校验
 * - 通过 ModuleConfigTrait 提供模块配置的读取和保存
 */
class AdminController extends BaseController
{
    use ModuleConfigTrait;

    protected ContentRepository $contentRepository;
    protected ContentAccessService $accessService;
    protected string $modelName = ContentModel::class;
    protected string $notFoundMessage = '内容不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'content';
        $this->defaultConfig = [
            'name' => '内容管理',
            'description' => '内容管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Document',
            'sort' => 10,
            'config' => [
                'detail_path' => '/content/show/',
                'list_path' => '/content/list/'
            ]
        ];
        $this->contentRepository = new ContentRepository();
        $this->accessService = new ContentAccessService();
    }

    /**
     * 获取内容列表（后台管理使用）
     *
     * 支持按栏目ID、关键词、状态、标志位筛选，
     * 按排序权重升序、ID降序排列，并预加载栏目关联
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'catid'],
            // 修正：content 表无 subtitle 列，关键词只搜 title（原 title|subtitle 会报 Unknown column）
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title'],
            ['field' => 'status'],
            ['field' => 'flag', 'type' => 'like'],
        ], [['listorder', 'asc'], ['id', 'desc']], ['category']);
        return $this->success($data);
    }

    /**
     * 获取带访问权限检查的内容列表（前台API使用）
     *
     * 根据当前登录用户的会员组权限，逐条检查内容的访问权限：
     * - 有权限：返回完整内容
     * - 无权限但有预览：返回截断的预览内容
     * - 无权限且无预览：返回"无访问权限"提示
     *
     * @return \think\response\Json 包含权限信息的分页列表
     */
    public function listWithAccess()
    {
        $categoryId = request()->get('catid', 0);
        $keyword = request()->get('keyword', '');
        $page = max(1, (int)request()->get('page', 1));
        $limit = (int)request()->get('limit', 10);
        $limit = min(max($limit, 1), 100);
        $userId = $this->getUserId();

        $query = ContentModel::where('status', 1);
        // 修正：content 表栏目列为 catid（原写 category_id 列不存在，按 catid 筛选时 SQL 直接报错）
        if ($categoryId > 0) $query->where('catid', $categoryId);
        if ($keyword) {
            // 修正：只搜 title（表无 subtitle），并转义 LIKE 通配符
            $escapedKeyword = \app\library\QueryHelper::escapeLike((string)$keyword);
            $query->where('title', 'like', '%' . $escapedKeyword . '%');
        }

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
            // 无权限但允许预览时，截取预览文本并替换正文
            if (!$accessResult['allowed'] && !empty($accessResult['preview']) && ($accessResult['preview']['allowed'] ?? false)) {
                $item['preview_content'] = $this->accessService->getPreviewText($content->content, $accessResult['preview']['length']);
                $item['content'] = '【需要权限才能查看完整内容】';
            } elseif (!$accessResult['allowed']) {
                // 无权限且不允许预览，直接隐藏正文
                $item['content'] = '【无访问权限】';
            }
            if ($accessResult['allowed']) $item['has_full_access'] = true;
            $list[] = $item;
        }

        return $this->success(['list' => $list, 'total' => $total, 'page' => (int)$page, 'limit' => (int)$limit, 'user_id' => $userId, 'has_login' => $userId > 0]);
    }

    /**
     * 检查内容访问权限并返回详情（前台API使用）
     *
     * 支持通过数字ID或slug标识查询内容，
     * 根据用户会员组权限返回完整内容、预览内容或拒绝访问信息
     *
     * @param int|string $slug 内容ID（数字）或slug标识（字符串）
     * @return \think\response\Json 权限检查结果及内容数据
     */
    public function checkAccess($slug)
    {
        $userId = $this->getUserId();
        // 同时支持数字ID和slug查询，兼容不同的前端调用场景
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

    /**
     * 获取内容详情（后台管理使用）
     *
     * 通过ID查找内容，并预加载栏目关联数据
     *
     * @param int $id 内容ID
     * @return \think\response\Json 内容详情数据
     */
    public function detail($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage, ['category']);
        return $this->success($content);
    }

    /**
     * 添加内容
     *
     * 使用白名单方式接收字段，防止客户端传入非预期字段。
     * flag字段为数组时自动转换为逗号分隔字符串存储。
     *
     * @return \think\response\Json 新增的内容数据
     */
    public function add()
    {
        // 白名单过滤，仅允许以下字段写入
        // 修正（2026-12-21）：原白名单里的 subtitle / seo_keywords / seo_description / author / source
        // 在 content 表并不存在（被框架默默丢弃）；而后台表单实际会提交的 keywords / color /
        // copyfrom / url 却没在白名单里，导致这些字段永远存不进去。现按表实际列校正。
        $data = request()->only(['title', 'catid', 'thumb', 'description', 'content', 'seo_title', 'keywords', 'color', 'copyfrom', 'url', 'flag', 'status', 'listorder']);
        if (empty($data['title'])) return $this->error('标题不能为空');
        $data['catid'] = $data['catid'] ?? 0;
        $data['status'] = $data['status'] ?? 1;
        $data['listorder'] = $data['listorder'] ?? 0;
        $data['inputtime'] = time();
        $data['updatetime'] = time();
        // flag为数组时转为逗号分隔字符串，兼容前端多选组件
        if (isset($data['flag']) && is_array($data['flag'])) $data['flag'] = implode(',', $data['flag']);
        $content = ContentModel::create($data);
        return $this->success($content, '添加成功');
    }

    /**
     * 编辑内容
     *
     * 使用白名单方式接收字段，自动更新修改时间。
     * flag字段为数组时自动转换为逗号分隔字符串存储。
     *
     * @param int $id 内容ID
     * @return \think\response\Json 更新后的内容数据
     */
    public function edit($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        // 白名单过滤，仅允许以下字段更新
        $data = request()->only(['title', 'catid', 'thumb', 'description', 'content', 'seo_title', 'keywords', 'color', 'copyfrom', 'url', 'flag', 'status', 'listorder']);
        // flag为数组时转为逗号分隔字符串，兼容前端多选组件
        if (isset($data['flag']) && is_array($data['flag'])) $data['flag'] = implode(',', $data['flag']);
        $data['updatetime'] = time();
        $content->save($data);
        return $this->success($content, '编辑成功');
    }

    /**
     * 删除内容
     *
     * @param int $id 内容ID
     * @return \think\response\Json 删除成功提示
     */
    public function delete($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $content->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 批量删除内容
     *
     * @return \think\response\Json 批量删除成功提示
     */
    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) return $this->error('请选择要删除的内容');
        ContentModel::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

    /**
     * 批量移动内容到指定栏目
     *
     * @return \think\response\Json 批量移动成功提示
     */
    public function batchMoveCategory()
    {
        $ids = request()->post('ids', []);
        $catid = request()->post('catid', 0);
        if (empty($ids)) return $this->error('请选择要移动的内容');
        $this->contentRepository->batchMoveCategory($ids, $catid);
        return $this->success(null, '批量移动成功');
    }

    /**
     * 批量添加标志位
     *
     * 为指定内容添加一个flag标志（如：推荐、置顶等）
     *
     * @return \think\response\Json 操作成功提示
     */
    public function batchAddFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) return $this->error('参数错误');
        $this->contentRepository->batchAddFlag($ids, $flag);
        return $this->success(null, '操作成功');
    }

    /**
     * 批量移除标志位
     *
     * 从指定内容中移除一个flag标志
     *
     * @return \think\response\Json 操作成功提示
     */
    public function batchRemoveFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) return $this->error('参数错误');
        $this->contentRepository->batchRemoveFlag($ids, $flag);
        return $this->success(null, '操作成功');
    }

    /**
     * 获取当前登录用户ID
     *
     * 优先从 JWT Token 中解析用户ID，Token无效时回退到Session。
     *
     * 为什么从 X-User-Id 请求头改为 JWT Token 解析：
     * 1. 安全性：X-User-Id 是客户端直接传递的用户ID，可被任意伪造，
     *    任何知道用户ID的人都可以伪装成该用户访问受保护内容；
     * 2. JWT Token 由服务端签发并携带签名，无法被客户端篡改，
     *    解析出的 user_id 是可信的身份标识；
     * 3. 符合 RESTful API 的无状态认证规范，前后端分离架构下
     *    JWT 是业界标准的身份验证方案。
     *
     * @return int 用户ID，未登录时返回0
     */
    protected function getUserId(): int
    {
        // 优先从 Authorization 请求头中提取 JWT Token
        $token = request()->header('Authorization');
        if ($token) {
            try {
                // 移除 "Bearer " 前缀，获取纯Token字符串
                $token = str_replace('Bearer ', '', $token);
                $jwtSecret = env('JWT_SECRET');
                if (!empty($jwtSecret)) {
                    // 使用 HS256 算法解码 JWT，验证签名有效性
                    $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($jwtSecret, 'HS256'));
                    if (isset($decoded->user_id)) return (int)$decoded->user_id;
                }
            } catch (\Exception $e) {
                // Token 解码失败（过期、签名不匹配等），静默忽略，回退到Session
            }
        }
        // JWT 无效或不存在时，回退到传统 Session 认证
        return (int)session('user_id', 0);
    }
}
