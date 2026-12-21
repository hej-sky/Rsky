<?php

namespace app\modules\guestbook\backend\controller;

use app\modules\guestbook\model\Guestbook;
use app\library\ModuleConfigTrait;

/**
 * 留言管理控制器
 *
 * 提供留言的完整管理功能，包括：
 * - 留言的增删改查（后台管理）
 * - 前台留言列表（仅显示已审核通过的留言）
 * - 前台留言提交（使用白名单过滤，防止字段注入）
 * - 留言审核（单个审核、批量审核、批量设置审核状态）
 * - 批量删除
 * - 通过 ModuleConfigTrait 提供模块配置的读取和保存
 */
class GuestbookController extends \app\BaseController
{
    use ModuleConfigTrait;

    protected string $modelName = Guestbook::class;
    protected string $notFoundMessage = '留言不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->moduleCode = 'guestbook';
        $this->defaultConfig = [
            'name' => '留言管理',
            'description' => '留言管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'ChatDotRound',
            'sort' => 70,
            'config' => [
                'list_path' => '/guestbook/'
            ]
        ];
    }

    /**
     * 获取留言列表（后台管理使用）
     *
     * 支持按关键词（姓名|标题|留言内容）和审核状态筛选，
     * 按ID降序排列
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'name|title|bookmsg'],
            ['field' => 'ischeck']
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    /**
     * 获取前台留言列表（前台API使用）
     *
     * 仅返回已审核通过的留言，按ID降序排列，支持分页
     *
     * @return \think\response\Json 分页列表数据
     */
    public function frontList()
    {
        $page = max((int) request()->get('page', 1), 1);
        // 限制每页条数，防护异常大的 limit 参数
        $limit = min(max((int) request()->get('limit', 10), 1), 100);

        // 仅查询已审核通过的留言，前台不展示未审核内容
        $list = Guestbook::where('ischeck', 1)
            ->order('id', 'desc')
            ->paginate(['page' => $page, 'list_rows' => $limit]);

        return $this->success(['list' => $list->items(), 'total' => $list->total()]);
    }

    /**
     * 获取留言详情
     *
     * @param int $id 留言ID
     * @return \think\response\Json 留言详情数据
     */
    public function detail($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($guestbook);
    }

    /**
     * 提交留言（前台API使用）
     *
     * 使用白名单方式（request()->only()）接收字段，仅允许
     * name、title、bookmsg、email、mobile 五个字段写入，
     * 防止客户端传入 ischeck、isread 等非预期字段。
     * （注：2026-12-21 修正：原白名单里的 contact 在 guestbook 表不存在，
     *   而前台表单实际提交的 email、mobile 列存在却被过滤掉，导致邮箱/电话始终无法存入）
     *
     * 为什么使用白名单过滤而非 request()->post()：
     * 1. 安全性：白名单明确限定可写入的字段，客户端无法通过
     *    伪造 ischeck=1 来绕过审核流程；
     * 2. 数据完整性：ischeck、isread 等状态字段由服务端控制，
     *    不应允许客户端随意设置；
     * 3. 防止批量赋值漏洞，避免客户端注入非预期数据。
     *
     * @return \think\response\Json 新增的留言数据
     */
    public function add()
    {
        // 白名单过滤，仅允许以下字段由客户端提交（与 guestbook 表实际存在的列、前台表单字段一致）
        $data = request()->only(['name', 'title', 'bookmsg', 'email', 'mobile']);
        if (empty($data['bookmsg'])) {
            return $this->error('留言内容不能为空');
        }
        $data['booktime'] = time();
        // 记录提交者IP，用于安全审计和防刷
        $data['ip'] = request()->ip();
        // 新提交的留言默认未审核，防止客户端伪造 ischeck 绕过审核
        $data['ischeck'] = 0;
        // 新提交的留言默认未读
        $data['isread'] = 0;
        $guestbook = Guestbook::create($data);
        return $this->success($guestbook, '留言提交成功，等待审核');
    }

    /**
     * 编辑留言（后台管理使用）
     *
     * @param int $id 留言ID
     * @return \think\response\Json 更新后的留言数据
     */
    public function edit($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->post();
        $guestbook->save($data);
        return $this->success($guestbook, '编辑成功');
    }

    /**
     * 删除留言
     *
     * @param int $id 留言ID
     * @return \think\response\Json 删除成功提示
     */
    public function delete($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $guestbook->delete();
        return $this->success(null, '删除成功');
    }

    /**
     * 审核留言（单个）
     *
     * 切换留言的审核状态，1=审核通过，0=取消审核
     *
     * @param int $id 留言ID
     * @return \think\response\Json 审核操作结果
     */
    public function check($id)
    {
        $guestbook = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        // 审核状态统一为 0/1 整型，防止传入字符串/数组造成异常值
        $ischeck = (int) request()->post('ischeck', 1) ? 1 : 0;
        $guestbook->ischeck = $ischeck;
        $guestbook->save();
        return $this->success(null, $ischeck ? '审核通过' : '取消审核');
    }

    /**
     * 批量审核留言
     *
     * 将指定ID的留言全部设为审核通过状态
     *
     * @return \think\response\Json 批量审核成功提示
     */
    public function batchCheck()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要操作的留言');
        }
        // 批量更新审核状态为通过
        Guestbook::where('id', 'in', $ids)->update(['ischeck' => 1]);
        return $this->success(null, '批量审核成功');
    }

    /**
     * 批量设置审核状态
     *
     * 将指定ID的留言设置为指定的审核状态（通过或取消）
     *
     * @return \think\response\Json 操作成功提示
     */
    public function batchSetStatus()
    {
        $ids = request()->post('ids', []);
        $ischeck = (int) request()->post('ischeck', 0) ? 1 : 0;
        if (empty($ids)) {
            return $this->error('请选择要操作的留言');
        }
        // 批量更新为指定的审核状态
        Guestbook::where('id', 'in', $ids)->update(['ischeck' => $ischeck]);
        return $this->success(null, '操作成功');
    }

    /**
     * 批量删除留言
     *
     * @return \think\response\Json 批量删除成功提示
     */
    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的留言');
        }
        Guestbook::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

}
