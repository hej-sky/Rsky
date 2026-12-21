<?php

namespace app\modules\page\backend\controller;

use app\modules\page\model\Page as PageModel;
use app\controller\admin\BaseController;
use app\library\ModuleConfigTrait;

/**
 * 单页管理后台控制器
 *
 * 提供单页内容的后台管理功能，包括：
 * - 单页的增删改查
 * - 带访问权限检查的单页列表和详情查询（前台API使用）
 * - 单页访问权限校验
 * - 通过 ModuleConfigTrait 提供模块配置的读取和保存
 */
class AdminController extends BaseController
{
    use ModuleConfigTrait;

    protected string $modelName = PageModel::class;
    protected string $notFoundMessage = '页面不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'page';
        $this->defaultConfig = [
            'name' => '单页管理',
            'description' => '单页内容管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Document',
            'sort' => 20,
            'config' => [
                'detail_path' => '/page/show/'
            ]
        ];
    }

    /**
     * 获取单页列表（后台管理使用）
     *
     * 支持按关键词（标题|页面目录）和状态筛选，
     * 按栏目ID降序排列
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|pagedir'],
            ['field' => 'status']
        ], [['catid', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取所有已启用的单页（无分页）
     *
     * 用于下拉选择等不需要分页的场景
     *
     * @return \think\response\Json 单页列表
     */
    public function all()
    {
        $pages = PageModel::where('status', 1)->order('catid', 'desc')->select();
        return $this->success($pages);
    }

    /**
     * 获取单页详情（后台管理使用）
     *
     * @param int $id 单页ID
     * @return \think\response\Json 单页详情数据
     */
    public function detail($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($page);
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

    /**
     * 检查单页访问权限并返回详情（前台API使用）
     *
     * 支持通过数字ID或slug标识查询单页，
     * 根据用户会员组权限返回完整内容、预览内容或拒绝访问信息
     *
     * @param int|string $slug 单页ID（数字）或slug标识（字符串）
     * @return \think\response\Json 权限检查结果及单页数据
     */
    public function checkAccess($slug)
    {
        $userId = $this->getUserId();

        // 同时支持数字ID和slug查询，兼容不同的前端调用场景
        if (is_numeric($slug)) {
            $page = PageModel::find((int)$slug);
        } else {
            $page = PageModel::where('slug', $slug)->find();
        }
        // 已禁用单页不对前台暴露（与前台列表只返 status=1 保持一致）
        if (!$page || (int)$page->status !== 1) {
            throw new \think\exception\HttpException(404, $this->notFoundMessage);
        }

        $pageId = (int)$page->id;

        $accessResult = \app\model\ContentAccessControl::checkAccess(
            'page',
            $pageId,
            'page',
            $userId > 0 ? (int)$userId : null
        );

        if ($accessResult['allowed']) {
            // 有权限，返回完整单页内容
            $accessResult['page'] = $page;
            $accessResult['has_full_access'] = true;
        } else {
            if (!empty($accessResult['preview']) && ($accessResult['preview']['allowed'] ?? false)) {
                // 无权限但允许预览，截取预览文本
                $accessResult['preview_content'] = \app\model\ContentAccessControl::getPreviewText(
                    $page->content,
                    $accessResult['preview']['length']
                );
                $page->content = '【需要权限才能查看完整内容】';
            } else {
                // 无权限且不允许预览，直接隐藏正文
                $page->content = '【无访问权限】';
            }
            $accessResult['page'] = $page;
            $accessResult['has_full_access'] = false;
        }

        return $this->success($accessResult);
    }

    /**
     * 获取用户有权限访问的单页列表（前台API使用）
     *
     * 根据当前登录用户的会员组权限，过滤并返回用户有权访问的单页列表：
     * - 有权限：返回完整内容
     * - 无权限但有预览：返回截断的预览内容
     * - 无权限且无预览：返回"无访问权限"提示
     *
     * @return \think\response\Json 包含权限信息的分页列表
     */
    public function listWithAccess()
    {
        $keyword = request()->get('keyword', '');
        $page = max(1, (int)request()->get('page', 1));
        $limit = (int)request()->get('limit', 10);
        // 分页上限：防止 limit 传超大值一次性拉全表
        $limit = min(max($limit, 1), 100);

        $userId = $this->getUserId();

        $query = PageModel::where('status', 1);

        // 按关键词搜索标题和页面目录
        if ($keyword) {
            // 转义 LIKE 通配符，防止用户输入的 % 和 _ 被当作通配符
            $escapedKeyword = \app\library\QueryHelper::escapeLike((string)$keyword);
            $query->whereLike('title|pagedir', "%{$escapedKeyword}%");
        }

        $total = $query->count();

        // 按栏目ID降序排列
        $pages = $query->order('catid', 'desc')
            ->page($page, $limit)
            ->select();

        // 逐条检查访问权限
        $list = [];
        foreach ($pages as $item) {
            $pageData = $item->toArray();

            $accessResult = \app\model\ContentAccessControl::checkAccess(
                'page',
                $item->id,
                'page',
                $userId > 0 ? (int)$userId : null
            );

            // 附加权限信息
            $pageData['access_info'] = [
                'allowed' => $accessResult['allowed'],
                'reason' => $accessResult['reason'],
                'preview' => $accessResult['preview']
            ];

            // 无权限但允许预览时，截取预览文本并替换正文
            if (!$accessResult['allowed'] && $accessResult['preview']['allowed']) {
                $pageData['preview_content'] = \app\model\ContentAccessControl::getPreviewText(
                    $item->content,
                    $accessResult['preview']['length']
                );
                $pageData['content'] = '【需要权限才能查看完整内容】';
            } elseif (!$accessResult['allowed']) {
                // 无权限且不允许预览，直接隐藏正文
                $pageData['content'] = '【无访问权限】';
            }

            if ($accessResult['allowed']) {
                $pageData['has_full_access'] = true;
            }

            $list[] = $pageData;
        }

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => (int)$page,
            'limit' => (int)$limit,
            'user_id' => $userId,
            'has_login' => $userId > 0
        ]);
    }

    /**
     * 添加单页
     *
     * 使用白名单方式接收字段，防止客户端传入非预期字段。
     * 自动设置更新时间，默认状态为启用。
     *
     * @return \think\response\Json 新增的单页数据
     */
    public function add()
    {
        // 白名单过滤，仅允许以下字段写入
        $data = request()->only(['title', 'pagedir', 'catid', 'content', 'keywords', 'description', 'status', 'template']);

        if (empty($data['title'])) {
            return $this->error('页面标题不能为空');
        }

        if (!isset($data['status'])) {
            // 默认状态为启用
            $data['status'] = 1;
        }

        $data['updatetime'] = time();

        $page = PageModel::create($data);
        return $this->success($page, '添加成功');
    }

    /**
     * 编辑单页
     *
     * 使用白名单方式接收字段，自动更新修改时间
     *
     * @param int $id 单页ID
     * @return \think\response\Json 更新后的单页数据
     */
    public function edit($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        // 白名单过滤，仅允许以下字段更新
        $data = request()->only(['title', 'pagedir', 'catid', 'content', 'keywords', 'description', 'status', 'template']);

        $data['updatetime'] = time();

        $page->save($data);
        return $this->success($page, '编辑成功');
    }

    /**
     * 删除单页
     *
     * @param int $id 单页ID
     * @return \think\response\Json 删除成功提示
     */
    public function delete($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $page->delete();
        return $this->success(null, '删除成功');
    }

}
