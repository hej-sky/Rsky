<?php

namespace app\modules\content\controller;

use app\modules\content\model\Content as ContentModel;
use app\controller\admin\BaseController;
class AdminController extends BaseController
{
    protected $modelName = ContentModel::class;
    protected $notFoundMessage = '内容不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'catid'],
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|subtitle'],
            ['field' => 'status'],
            ['field' => 'flag', 'type' => 'like']
        ], [['listorder', 'asc'], ['id', 'desc']], ['category']);
        return $this->success($data);
    }

    /**
     * 获取用户有权限访问的内容列表（前台API使用）
     * 
     * 根据当前登录用户的会员组权限，过滤并返回用户有权访问的内容列表
     * 对于无权限的内容，返回预览信息
     * 
     * @return \think\Response
     */
    public function listWithAccess()
    {
        // 获取请求参数
        $categoryId = request()->get('catid', 0);
        $keyword = request()->get('keyword', '');
        $page = request()->get('page', 1);
        $limit = request()->get('limit', 10);
        
        // 获取当前登录用户ID（由认证中间件注入或从session获取）
        $userId = request()->header('X-User-Id', 0);
        if (!$userId) {
            $userId = session('user_id', 0);
        }
        
        // 构建查询
        $query = ContentModel::where('status', 1);
        
        // 按分类筛选
        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }
        
        // 按关键词搜索
        if ($keyword) {
            $query->whereLike('title|subtitle', "%{$keyword}%");
        }
        
        // 获取总数
        $total = $query->count();
        
        // 获取内容列表
        $contents = $query->order('listorder', 'asc')
            ->order('id', 'desc')
            ->page($page, $limit)
            ->select();
        
        // 处理每个内容的权限信息
        $list = [];
        foreach ($contents as $content) {
            $item = $content->toArray();
            
            // 检查访问权限
            $accessResult = \app\model\ContentAccessControl::checkAccess(
                'content',
                $content->id,
                'content',
                $userId > 0 ? (int)$userId : null
            );
            
            // 添加权限信息
            $item['access_info'] = [
                'allowed' => $accessResult['allowed'],
                'reason' => $accessResult['reason'],
                'preview' => $accessResult['preview']
            ];
            
            // 如果无权限但有预览，返回预览内容
            if (!$accessResult['allowed'] && $accessResult['preview']['allowed']) {
                // 截取内容作为预览
                $item['preview_content'] = \app\model\ContentAccessControl::getPreviewText(
                    $content->content,
                    $accessResult['preview']['length']
                );
                // 清除完整内容，防止前端直接访问
                $item['content'] = '【需要权限才能查看完整内容】';
            } elseif (!$accessResult['allowed']) {
                // 完全无权限，清除内容
                $item['content'] = '【无访问权限】';
            }
            
            // 移除敏感的HTML内容（如果有权限则保留）
            if ($accessResult['allowed']) {
                $item['has_full_access'] = true;
            }
            
            $list[] = $item;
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
     * 检查单个内容的访问权限
     * 
     * @param int $id 内容ID
     * @return \think\Response
     */
    public function checkAccess($slug)
    {
        $userId = request()->header('X-User-Id', 0);
        if (!$userId) {
            $userId = session('user_id', 0);
        }

        // 兼容数字id和字符串slug
        if (is_numeric($slug)) {
            $content = ContentModel::find((int)$slug);
        } else {
            $content = ContentModel::where('slug', $slug)->find();
        }
        if (!$content) {
            throw new \think\exception\HttpException(404, $this->notFoundMessage);
        }

        $contentId = (int)$content->id;

        $result = \app\model\ContentAccessControl::checkAccess(
            'content',
            $contentId,
            'content',
            $userId > 0 ? (int)$userId : null
        );

        if ($result['allowed']) {
            $result['content'] = $content;
        } else {
            if ($result['preview']['allowed']) {
                $result['preview_content'] = \app\model\ContentAccessControl::getPreviewText(
                    $content->content,
                    $result['preview']['length']
                );
            }
        }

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

        if (empty($data['title'])) {
            return $this->error('标题不能为空');
        }

        if (!isset($data['catid'])) {
            $data['catid'] = 0;
        }
        if (!isset($data['status'])) {
            $data['status'] = 1;
        }
        if (!isset($data['listorder'])) {
            $data['listorder'] = 0;
        }

        $data['inputtime'] = time();
        $data['updatetime'] = time();

        if (isset($data['flag']) && is_array($data['flag'])) {
            $data['flag'] = implode(',', $data['flag']);
        }

        $content = ContentModel::create($data);
        return $this->success($content, '添加成功');
    }

    public function edit($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['title', 'subtitle', 'catid', 'thumb', 'description', 'content', 'seo_title', 'seo_keywords', 'seo_description', 'flag', 'status', 'listorder', 'author', 'source']);

        if (isset($data['flag']) && is_array($data['flag'])) {
            $data['flag'] = implode(',', $data['flag']);
        }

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
        if (empty($ids)) {
            return $this->error('请选择要删除的内容');
        }
        ContentModel::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

    public function batchMoveCategory()
    {
        $ids = request()->post('ids', []);
        $catid = request()->post('catid', 0);
        if (empty($ids)) {
            return $this->error('请选择要移动的内容');
        }
        ContentModel::where('id', 'in', $ids)->update(['catid' => $catid]);
        return $this->success(null, '批量移动成功');
    }

    public function batchAddFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) {
            return $this->error('参数错误');
        }
        foreach ($ids as $id) {
            $content = ContentModel::find($id);
            if ($content) {
                $flags = array_filter(explode(',', $content->flag ?? ''));
                if (!in_array($flag, $flags)) {
                    $flags[] = $flag;
                    $content->flag = implode(',', $flags);
                    $content->save();
                }
            }
        }
        return $this->success(null, '操作成功');
    }

    public function batchRemoveFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) {
            return $this->error('参数错误');
        }
        foreach ($ids as $id) {
            $content = ContentModel::find($id);
            if ($content) {
                $flags = array_filter(explode(',', $content->flag ?? ''));
                $flags = array_diff($flags, [$flag]);
                $content->flag = implode(',', $flags);
                $content->save();
            }
        }
        return $this->success(null, '操作成功');
    }

    /**
     * 获取模块配置
     * 
     * @return \think\Response
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/content/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'content',
            'name' => '内容管理',
            'description' => '内容管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Document',
            'sort' => 10,
            'config' => [
                'frontend_domain' => 'http://localhost',
                'detail_path' => '/content/show/',
                'list_path' => '/content/list/'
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
        
        $moduleJsonPath = root_path() . 'modules/content/module.json';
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
            if (isset($data['list_path'])) {
                $moduleData['config']['list_path'] = $data['list_path'];
            }
            
            if (file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return $this->success(null, '配置保存成功');
            }
            return $this->error('配置保存失败');
        }
        return $this->error('模块配置文件不存在');
    }
}
