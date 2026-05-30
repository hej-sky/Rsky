<?php

namespace app\modules\tag\controller;

use app\modules\tag\model\Tag as TagModel;
use app\modules\tag\service\TagService;
use think\facade\Request;

/**
 * 标签管理控制器
 * 
 * 提供标签的增删改查、标签替换等功能
 * 
 * @package app\modules\tag\controller
 */
class TagController extends \app\controller\BaseController
{
    /**
     * 模型类名
     * @var string
     */
    protected $modelName = TagModel::class;
    
    /**
     * 资源不存在时的提示消息
     * @var string
     */
    protected $notFoundMessage = '标签不存在';

    /**
     * 获取标签列表
     * 
     * 支持按关键词、状态筛选，支持分页
     * 
     * @return \think\Response
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'name'],
            ['field' => 'status']
        ], [['sort', 'asc'], ['id', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取所有启用的标签（不分页）
     * 
     * @return \think\Response
     */
    public function all()
    {
        $list = TagModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    /**
     * 获取标签详情
     * 
     * @param int $id 标签ID
     * @return \think\Response
     */
    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    /**
     * 添加标签
     * 
     * @return \think\Response
     */
    public function add()
    {
        $data = Request::post();

        if (empty($data['name']) || empty($data['slug'])) {
            return $this->error('名称和别名不能为空');
        }

        $exists = TagModel::where('slug', $data['slug'])->find();
        if ($exists) {
            return $this->error('别名已存在');
        }

        $model = TagModel::create($data);
        TagModel::clearCache();
        return $this->success($model, '添加成功');
    }

    /**
     * 编辑标签
     * 
     * @param int $id 标签ID
     * @return \think\Response
     */
    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        $data = Request::post();

        if (empty($data['name']) || empty($data['slug'])) {
            return $this->error('名称和别名不能为空');
        }

        $exists = TagModel::where('slug', $data['slug'])->where('id', '<>', $id)->find();
        if ($exists) {
            return $this->error('别名已存在');
        }

        $model->save($data);
        TagModel::clearCache();
        return $this->success($model, '编辑成功');
    }

    /**
     * 删除标签
     * 
     * @param int $id 标签ID
     * @return \think\Response
     */
    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        $model->delete();
        TagModel::clearCache();
        return $this->success(null, '删除成功');
    }

    /**
     * 替换内容中的标签
     * 
     * @return \think\Response
     */
    public function replaceAll()
    {
        $content = Request::param('content', '');
        
        if (empty($content)) {
            return $this->success(['content' => $content]);
        }
        
        $result = TagService::replaceTags($content);
        return $this->success(['content' => $result]);
    }

    /**
     * 获取标签映射
     * 
     * @return \think\Response
     */
    public function getTagMap()
    {
        $map = TagService::getTagMap();
        return $this->success($map);
    }

    /**
     * 获取模块配置
     * 
     * @return \think\Response
     */
    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/tag/module.json';
        if (file_exists($moduleJsonPath)) {
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        return $this->success([
            'code' => 'tag',
            'name' => '标签管理',
            'description' => '标签管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'PriceTag',
            'sort' => 30,
            'config' => [
                'frontend_domain' => 'http://localhost',
                'list_path' => '/tag/list/'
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
        $data = Request::post();
        
        $moduleJsonPath = root_path() . 'modules/tag/module.json';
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
