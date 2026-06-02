<?php

namespace app\modules\tag\backend\controller;

use app\modules\tag\model\Tag as TagModel;
use app\modules\tag\service\TagService;
use app\library\ModuleConfigTrait;

/**
 * 标签管理控制器
 *
 * 提供标签的增删改查、标签替换等功能，
 * 通过 ModuleConfigTrait 复用模块配置的读取和保存
 *
 * @package app\modules\tag\backend\controller
 */
class TagController extends \app\BaseController
{
    use ModuleConfigTrait;

    /**
     * 关联模型类名
     * @var string
     */
    protected string $modelName = TagModel::class;

    /**
     * 资源不存在时的提示消息
     * @var string
     */
    protected string $notFoundMessage = '标签不存在';

    /**
     * 构造方法
     *
     * 初始化模块代码和默认配置，
     * 让 ModuleConfigTrait 能够正确读取/写入 modules/tag/module.json
     *
     * @param \think\App $app 应用实例
     */
    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        // 模块唯一标识，对应 modules/tag/ 目录
        $this->moduleCode = 'tag';
        // module.json 不存在时的兜底配置
        $this->defaultConfig = [
            'name'        => '标签管理',
            'description' => '全局自定义标签管理模块，用于管理站点全局变量（如电话号码、邮箱、公司名称、地址等），支持通过 [tag:slug] 占位符在内容中自动替换',
            'version'     => '1.0.0',
            'author'      => 'RskyCMS',
            'icon'        => 'PriceTag',
            'sort'        => 30,
            'config'      => [
                'frontend_domain' => 'http://localhost',
                'list_path'       => '/tag/list/'
            ]
        ];
    }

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
        $data = request()->post();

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

        $data = request()->post();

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
        $content = request()->param('content', '');
        
        if (empty($content)) {
            return $this->success(['content' => $content]);
        }
        
        $result = TagService::replaceTags($content);
        return $this->success(['content' => $result]);
    }

    /**
     * 获取标签映射
     *
     * 返回 key=>value 形式的标签字典，方便前端在内容中查找并替换为对应值
     *
     * @return \think\Response
     */
    public function getTagMap()
    {
        $map = TagService::getTagMap();
        return $this->success($map);
    }
}
