<?php

namespace app\modules\page\backend\controller;

use app\modules\page\model\Page as PageModel;
use app\controller\admin\BaseController;

class AdminController extends BaseController
{
    protected string $modelName = PageModel::class;
    protected string $notFoundMessage = '页面不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|pagedir'],
            ['field' => 'status']
        ], [['catid', 'desc']]);
        return $this->success($data);
    }

    public function all()
    {
        $pages = PageModel::where('status', 1)->order('catid', 'desc')->select();
        return $this->success($pages);
    }

    public function detail($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($page);
    }

    /**
     * 检查单页访问权限并返回详情
     * 
     * 根据当前用户的会员组权限检查是否有权限访问指定单页
     * - 有权限：返回完整单页内容
     * - 无权限但有预览：返回预览内容和权限信息
     * - 无权限且无预览：返回拒绝访问信息
     * 
     * @param int $id 单页ID
     * @return \think\Response
     */
    public function checkAccess($slug)
    {
        $userId = request()->header('X-User-Id') ?? 0;
        if (!$userId) {
            $userId = session('user_id', 0);
        }

        // 兼容数字id和字符串slug
        if (is_numeric($slug)) {
            $page = PageModel::find((int)$slug);
        } else {
            $page = PageModel::where('slug', $slug)->find();
        }
        if (!$page) {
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
            $accessResult['page'] = $page;
            $accessResult['has_full_access'] = true;
        } else {
            if ($accessResult['preview']['allowed']) {
                $accessResult['preview_content'] = \app\model\ContentAccessControl::getPreviewText(
                    $page->content,
                    $accessResult['preview']['length']
                );
                $page->content = '【需要权限才能查看完整内容】';
            } else {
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
     * 根据当前登录用户的会员组权限，过滤并返回用户有权访问的单页列表
     * 
     * @return \think\Response
     */
    public function listWithAccess()
    {
        // 获取请求参数
        $keyword = request()->get('keyword', '');
        $page = (int)request()->get('page', 1);
        $limit = (int)request()->get('limit', 10);
        
        // 获取当前用户ID
        $userId = request()->header('X-User-Id') ?? 0;
        if (!$userId) {
            $userId = session('user_id', 0);
        }
        
        // 构建查询
        $query = PageModel::where('status', 1);
        
        // 按关键词搜索
        if ($keyword) {
            $query->whereLike('title|pagedir', "%{$keyword}%");
        }
        
        // 获取总数
        $total = $query->count();
        
        // 获取单页列表
        $pages = $query->order('catid', 'desc')
            ->page($page, $limit)
            ->select();
        
        // 处理每个单页的权限信息
        $list = [];
        foreach ($pages as $item) {
            $pageData = $item->toArray();
            
            // 检查访问权限
            $accessResult = \app\model\ContentAccessControl::checkAccess(
                'page',
                $item->id,
                'page',
                $userId > 0 ? (int)$userId : null
            );
            
            // 添加权限信息
            $pageData['access_info'] = [
                'allowed' => $accessResult['allowed'],
                'reason' => $accessResult['reason'],
                'preview' => $accessResult['preview']
            ];
            
            // 如果无权限但有预览，返回预览内容
            if (!$accessResult['allowed'] && $accessResult['preview']['allowed']) {
                $pageData['preview_content'] = \app\model\ContentAccessControl::getPreviewText(
                    $item->content,
                    $accessResult['preview']['length']
                );
                $pageData['content'] = '【需要权限才能查看完整内容】';
            } elseif (!$accessResult['allowed']) {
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

    public function add()
    {
        $data = request()->only(['title', 'pagedir', 'catid', 'content', 'keywords', 'description', 'status', 'template']);

        if (empty($data['title'])) {
            return $this->error('页面标题不能为空');
        }

        if (!isset($data['status'])) {
            $data['status'] = 1;
        }

        $data['updatetime'] = time();

        $page = PageModel::create($data);
        return $this->success($page, '添加成功');
    }

    public function edit($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['title', 'pagedir', 'catid', 'content', 'keywords', 'description', 'status', 'template']);

        $data['updatetime'] = time();

        $page->save($data);
        return $this->success($page, '编辑成功');
    }

    public function delete($id)
    {
        $page = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $page->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 获取模块配置
     * 
     * @return \think\Response
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/page/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'page',
            'name' => '单页管理',
            'description' => '单页内容管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Document',
            'sort' => 20,
            'config' => [
                'frontend_domain' => 'http://localhost',
                'detail_path' => '/page/show/'
            ]
        ]);
    }

    /**
     * 保存模块配置
     * 
     * @return \think\Response
     */
    public function saveConfig()
    {
        $data = request()->post();
        
        $moduleJsonPath = root_path() . 'modules/page/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            
            if (isset($data['name'])) {
                $moduleData['name'] = $data['name'];
            }
            if (isset($data['description'])) {
                $moduleData['description'] = $data['description'];
            }
            if (isset($data['author'])) {
                $moduleData['author'] = $data['author'];
            }
            if (isset($data['icon'])) {
                $moduleData['icon'] = $data['icon'];
            }
            if (isset($data['sort'])) {
                $moduleData['sort'] = (int)$data['sort'];
            }
            if (!isset($moduleData['config'])) {
                $moduleData['config'] = [];
            }
            if (isset($data['frontend_domain'])) {
                $moduleData['config']['frontend_domain'] = $data['frontend_domain'];
            }
            if (isset($data['detail_path'])) {
                $moduleData['config']['detail_path'] = $data['detail_path'];
            }
            
            if (file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return $this->success(null, '配置保存成功');
            }
            return $this->error('配置保存失败');
        }
        return $this->error('模块配置文件不存在');
    }
}
