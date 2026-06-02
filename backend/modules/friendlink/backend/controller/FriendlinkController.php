<?php

namespace app\modules\friendlink\backend\controller;

use app\modules\friendlink\model\Friendlink as FriendlinkModel;
use app\library\ModuleConfigTrait;

/**
 * 友情链接管理控制器
 *
 * 提供友情链接的增删改查，
 * 通过 ModuleConfigTrait 复用模块配置的读取和保存
 *
 * @package app\modules\friendlink\backend\controller
 */
class FriendlinkController extends \app\BaseController
{
    use ModuleConfigTrait;

    /**
     * 关联模型类名
     * @var string
     */
    protected string $modelName = FriendlinkModel::class;

    /**
     * 资源不存在时的提示消息
     * @var string
     */
    protected string $notFoundMessage = '链接不存在';

    /**
     * 构造方法
     *
     * 初始化模块代码和默认配置，
     * 让 ModuleConfigTrait 能够正确读取/写入 modules/friendlink/module.json
     *
     * @param \think\App $app 应用实例
     */
    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        // 模块唯一标识，对应 modules/friendlink/ 目录
        $this->moduleCode = 'friendlink';
        // module.json 不存在时的兜底配置
        $this->defaultConfig = [
            'name'        => '友情链接管理',
            'description' => '友情链接管理模块',
            'version'     => '1.0.0',
            'author'      => 'RskyCMS',
            'icon'        => 'Link',
            'sort'        => 60,
            'config'      => [
                'frontend_domain' => 'http://localhost'
            ]
        ];
    }

    /**
     * 获取友情链接列表（后台管理使用）
     *
     * 支持按名称、分类ID、状态筛选，按 sort 升序、id 降序排列
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'name', 'type' => 'keyword'],
            ['field' => 'category_id'],
            ['field' => 'status'],
        ], [['sort', 'asc'], ['id', 'desc']]);

        return $this->success($data);
    }

    /**
     * 获取所有已启用的友情链接（无分页）
     *
     * @return \think\response\Json 链接列表
     */
    public function all()
    {
        $list = FriendlinkModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    /**
     * 获取友情链接详情
     *
     * @param int $id 链接ID
     * @return \think\response\Json 详情数据
     */
    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    /**
     * 添加友情链接
     *
     * @return \think\response\Json 新增的链接数据
     */
    public function add()
    {
        $data = request()->post();
        if (empty($data['name']) || empty($data['url'])) {
            return $this->error('名称和链接地址不能为空');
        }
        $model = FriendlinkModel::create($data);
        return $this->success($model, '添加成功');
    }

    /**
     * 编辑友情链接
     *
     * @param int $id 链接ID
     * @return \think\response\Json 更新后的链接数据
     */
    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->post();
        if (empty($data['name']) || empty($data['url'])) {
            return $this->error('名称和链接地址不能为空');
        }
        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    /**
     * 删除友情链接
     *
     * @param int $id 链接ID
     * @return \think\response\Json 删除成功提示
     */
    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->delete();
        return $this->success(null, '删除成功');
    }
}
