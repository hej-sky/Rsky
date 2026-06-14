<?php
declare(strict_types=1);

namespace app\modules\order\backend\controller;

use app\modules\order\backend\model\Product as ProductModel;
use app\library\ModuleConfigTrait;

/**
 * 商品管理控制器（后台）
 *
 * 提供商品的增删改查、上下架管理等功能
 *
 * @package app\modules\order\backend\controller
 */
class ProductController extends \app\BaseController
{
    use ModuleConfigTrait;

    /**
     * 模型类名
     * @var string
     */
    protected string $modelName = ProductModel::class;

    /**
     * 资源不存在时的提示消息
     * @var string
     */
    protected string $notFoundMessage = '商品不存在';

    /**
     * 构造方法
     *
     * @param \think\App $app 应用实例
     */
    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'order';
        $this->defaultConfig = [
            'name'        => '订单系统',
            'description' => '商品管理、订单管理、微信支付一体化模块',
            'version'     => '1.0.0',
            'author'      => 'RskyCMS',
            'icon'        => 'ShoppingCart',
            'sort'        => 22,
            'config'      => [
                'frontend_domain' => 'http://localhost',
                'detail_path' => '/h5/order/detail.html?id=',
            ]
        ];
    }

    /**
     * 获取商品列表
     *
     * 支持按关键词、分类、状态筛选，支持分页
     *
     * @return \think\Response
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'name'],
            ['field' => 'category'],
            ['field' => 'status']
        ], [['sort', 'asc'], ['id', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取所有上架商品（不分页）
     *
     * @return \think\Response
     */
    public function all()
    {
        $list = ProductModel::where('status', 1)->order('sort', 'asc')->order('id', 'desc')->select();
        return $this->success($list);
    }

    /**
     * 获取商品详情
     *
     * @param int $id 商品ID
     * @return \think\Response
     */
    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    /**
     * 添加商品
     *
     * @return \think\Response
     */
    public function add()
    {
        $data = request()->post();

        if (empty($data['name'])) {
            return $this->error('商品名称不能为空');
        }

        if (!isset($data['price']) || $data['price'] < 0) {
            return $this->error('请输入有效的商品价格');
        }

        if (!isset($data['stock']) || $data['stock'] < 0) {
            $data['stock'] = 0;
        }

        if (!isset($data['sort'])) {
            $data['sort'] = 0;
        }

        if (!isset($data['status'])) {
            $data['status'] = 1;
        }

        // 图片数组转JSON存储
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images'], JSON_UNESCAPED_UNICODE);
        }

        $model = ProductModel::create($data);
        return $this->success($model, '添加成功');
    }

    /**
     * 编辑商品
     *
     * @param int $id 商品ID
     * @return \think\Response
     */
    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);

        $data = request()->post();

        if (isset($data['name']) && empty($data['name'])) {
            return $this->error('商品名称不能为空');
        }

        if (isset($data['price']) && $data['price'] < 0) {
            return $this->error('请输入有效的商品价格');
        }

        // 图片数组转JSON存储
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images'], JSON_UNESCAPED_UNICODE);
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    /**
     * 删除商品
     *
     * @param int $id 商品ID
     * @return \think\Response
     */
    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 上下架切换
     *
     * @param int $id 商品ID
     * @return \think\Response
     */
    public function updateStatus($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->status = $model->status ? 0 : 1;
        $model->save();
        return $this->success($model, $model->status ? '上架成功' : '下架成功');
    }
}
