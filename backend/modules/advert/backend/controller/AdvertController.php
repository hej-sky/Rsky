<?php

namespace app\modules\advert\backend\controller;

use app\modules\advert\model\Advert as AdvertModel;
use app\modules\advert\model\AdvertPosition;
use app\library\ModuleConfigTrait;

/**
 * 广告管理控制器
 *
 * 提供广告和广告位的完整管理功能：
 * - 广告的增删改查及点击统计
 * - 按广告位、类型获取广告（前台 API 使用）
 * - 通过 ModuleConfigTrait 提供模块配置的读取和保存
 *
 * @package app\modules\advert\backend\controller
 */
class AdvertController extends \app\BaseController
{
    use ModuleConfigTrait;

    /**
     * 关联模型类名
     * @var string
     */
    protected string $modelName = AdvertModel::class;

    /**
     * 资源不存在时的提示消息
     * @var string
     */
    protected string $notFoundMessage = '广告不存在';

    /**
     * 构造方法
     *
     * 初始化模块代码和默认配置，
     * 让 ModuleConfigTrait 能够正确读取/写入 modules/advert/module.json
     *
     * @param \think\App $app 应用实例
     */
    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        // 模块唯一标识，对应 modules/advert/ 目录
        $this->moduleCode = 'advert';
        // module.json 不存在时的兜底配置
        $this->defaultConfig = [
            'name'        => '广告管理',
            'description' => '广告管理模块',
            'version'     => '1.0.0',
            'author'      => 'RskyCMS',
            'icon'        => 'Picture',
            'sort'        => 50,
            'config'      => [
                'frontend_domain' => 'http://localhost'
            ]
        ];
    }

    /**
     * 获取广告列表（后台管理使用）
     *
     * 支持按关键词（标题）、广告位、状态、类型筛选，
     * 按 sort 升序、id 降序排列，并预加载广告位关联
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title'],
            ['field' => 'position_id'],
            ['field' => 'status'],
            ['field' => 'type']
        ], [['sort', 'asc'], ['id', 'desc']], ['position']);
        return $this->success($data);
    }

    /**
     * 获取所有已启用的广告（无分页）
     *
     * 用于下拉选择等不需要分页的场景
     *
     * @return \think\response\Json 广告列表
     */
    public function all()
    {
        $list = AdvertModel::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    /**
     * 获取广告详情
     *
     * @param int $id 广告ID
     * @return \think\response\Json 广告详情数据
     */
    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    /**
     * 添加广告
     *
     * 自动补全默认字段（type、status、sort），
     * 智能处理时间范围与链接 URL，缺少协议头时自动补全 http://
     *
     * @return \think\response\Json 新增的广告数据
     */
    public function add()
    {
        $data = request()->post();

        if (empty($data['title']) || empty($data['position_id'])) {
            return $this->error('标题和广告位不能为空');
        }

        // 补全默认值，避免空字段入库
        if (!isset($data['type'])) $data['type'] = 'image';
        if (!isset($data['status'])) $data['status'] = 1;
        if (!isset($data['sort'])) $data['sort'] = 0;

        // 时间字段统一转为时间戳，未填写时存 0 表示不限制
        if (!empty($data['start_time'])) {
            $data['start_time'] = is_numeric($data['start_time']) ? $data['start_time'] : strtotime($data['start_time']);
        } else {
            $data['start_time'] = 0;
        }
        if (!empty($data['end_time'])) {
            $data['end_time'] = is_numeric($data['end_time']) ? $data['end_time'] : strtotime($data['end_time']);
        } else {
            $data['end_time'] = 0;
        }
        // 链接若未携带协议头，自动补全 http://
        if (!empty($data['link']) && !str_starts_with($data['link'], 'http://') && !str_starts_with($data['link'], 'https://')) {
            $data['link'] = 'http://' . $data['link'];
        }

        $model = AdvertModel::create($data);
        return $this->success($model, '添加成功');
    }

    /**
     * 编辑广告
     *
     * 与 add() 共享相同的时间与链接处理逻辑，保证数据一致性
     *
     * @param int $id 广告ID
     * @return \think\response\Json 更新后的广告数据
     */
    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->post();

        if (empty($data['title']) || empty($data['position_id'])) {
            return $this->error('标题和广告位不能为空');
        }

        // 时间字段统一转为时间戳
        if (!empty($data['start_time'])) {
            $data['start_time'] = is_numeric($data['start_time']) ? $data['start_time'] : strtotime($data['start_time']);
        } else {
            $data['start_time'] = 0;
        }
        if (!empty($data['end_time'])) {
            $data['end_time'] = is_numeric($data['end_time']) ? $data['end_time'] : strtotime($data['end_time']);
        } else {
            $data['end_time'] = 0;
        }
        // 链接补全协议头
        if (!empty($data['link']) && !str_starts_with($data['link'], 'http://') && !str_starts_with($data['link'], 'https://')) {
            $data['link'] = 'http://' . $data['link'];
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    /**
     * 删除广告
     *
     * @param int $id 广告ID
     * @return \think\response\Json 删除成功提示
     */
    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 记录广告点击（前台 API 使用）
     *
     * @param int $id 广告ID
     * @return \think\response\Json 点击操作结果
     */
    public function click($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->incrementClicks();
        return $this->success(null, '点击成功');
    }

    /**
     * 按广告位标识获取广告（前台 API 使用）
     *
     * @return \think\response\Json 包含 position 详情和 adverts 列表
     */
    public function position()
    {
        $slug = request()->param('slug', '');
        $type = request()->param('type', '');
        if (empty($slug)) {
            return $this->error('广告位标识不能为空');
        }
        $result = AdvertModel::getBySlug($slug, $type ?: null);
        if (!$result) {
            return $this->error('广告位不存在或已禁用');
        }
        return $this->success($result);
    }

    /**
     * 按广告位 ID 获取广告列表（前台 API 使用）
     *
     * @return \think\response\Json 包含广告位信息和广告列表
     */
    public function getByPosition()
    {
        $positionId = request()->param('position_id', 0);
        $type = request()->param('type', '');
        if (!$positionId) {
            return $this->error('广告位ID不能为空');
        }
        $position = AdvertPosition::find($positionId);
        if (!$position) {
            return $this->error('广告位不存在');
        }
        $adverts = AdvertModel::getActiveList($positionId, $type ?: null);
        return $this->success(['position' => $position, 'adverts' => $adverts]);
    }
}
