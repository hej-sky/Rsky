<?php

namespace app\modules\content\backend\controller;

use app\modules\content\model\Content as ContentModel;
use app\model\Module;
use app\controller\index\BaseController;
use app\library\QueryHelper;

/**
 * 内容前台控制器
 *
 * 提供内容（文章）的前台展示功能，包括：
 * - 内容列表查询（分页、按栏目/关键词/标志位筛选）
 * - 内容详情查询（同时支持数字ID和slug标识）
 * - 全部已发布内容查询
 * - 每个操作前检查模块是否已安装
 */
class IndexController extends BaseController
{
    protected string $notFoundMessage = '内容不存在';

    /**
     * 检查模块是否安装
     *
     * 在执行任何操作前验证 content 模块是否已安装且启用，
     * 未安装时抛出 403 异常，防止模块卸载后接口仍可访问
     *
     * @return bool 模块已安装返回 true
     * @throws \think\exception\HttpException 模块未安装时抛出 403
     */
    protected function checkModuleInstalled()
    {
        $module = Module::where('code', 'content')->find();
        if (!$module || !$module->is_installed) {
            throw new \think\exception\HttpException(403, '内容管理模块已卸载，此功能暂时不可用');
        }
        return true;
    }

    /**
     * 获取内容列表（前台API）
     *
     * 支持按栏目ID、关键词、状态、标志位筛选，
     * 按排序权重升序、ID降序排列。
     * 关键词和标志位查询时对特殊字符进行转义，防止 LIKE 注入。
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $this->checkModuleInstalled();
        $page = max(1, (int)request()->get('page', 1));
        $limit = (int)request()->get('limit', 10);
        // 分页上限：防止 limit 传入超大值一次性拉全表
        $limit = min(max($limit, 1), 100);
        $catid = request()->get('catid', '');
        $keyword = request()->get('keyword', '');
        $flag = request()->get('flag', '');

        // 前台仅允许看已发布内容：忽略请求的 status 参数（原实现直接把 status 交给查询，匿名可列草稿）
        $query = ContentModel::where('status', 1)->order('listorder', 'asc')->order('id', 'desc');

        if ($catid !== '') {
            $query->where('catid', $catid);
        }
        if ($keyword) {
            // 转义 LIKE 通配符，防止用户输入的 % 和 _ 被当作通配符
            $escapedKeyword = QueryHelper::escapeLike($keyword);
            $query->where('title', 'like', '%' . $escapedKeyword . '%');
        }
        if ($flag) {
            // 转义 LIKE 通配符，防止用户输入的 % 和 _ 被当作通配符
            $escapedFlag = QueryHelper::escapeLike($flag);
            $query->where('flag', 'like', '%' . $escapedFlag . '%');
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select();
        return $this->success(['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 获取内容详情（前台API）
     *
     * 同时支持数字ID和slug标识查询内容：
     * - 数字ID：直接按主键查找，适用于已知ID的精确查询
     * - slug标识：按URL别名查找，适用于SEO友好的URL访问场景
     *
     * 为什么同时支持两种查询方式：
     * 1. 数字ID查询效率最高，适合后台管理和内部跳转；
     * 2. slug查询对SEO友好，前台页面可使用语义化URL（如 /content/show/about-us），
     *    提升搜索引擎收录效果和用户体验；
     * 3. is_numeric() 判断确保纯数字字符串走ID查询，避免slug为纯数字时
     *    被错误地当作slug处理（修复了之前 is_numeric 逻辑bug）。
     *
     * @param int|string $id 内容ID（数字）或slug标识（字符串）
     * @return \think\response\Json 内容详情数据
     */
    public function detail($id)
    {
        $this->checkModuleInstalled();
        if (is_numeric($id)) {
            // 数字ID查询，预加载栏目关联
            $content = ContentModel::with('category')->find((int)$id);
        } else {
            // slug查询，预加载栏目关联
            $content = ContentModel::with('category')->where('slug', $id)->find();
        }
        if (!$content || (int)$content->status !== 1) {
            // 草稿/下架内容不对前台公开（原实现只查存在性，匿名可凭 ID/slug 读草稿）
            return $this->error($this->notFoundMessage);
        }
        return $this->success($content);
    }

    /**
     * 获取全部已发布内容（无分页）
     *
     * 仅返回状态为已发布的内容，按排序权重升序、ID降序排列
     *
     * @return \think\response\Json 内容列表
     */
    public function all()
    {
        $this->checkModuleInstalled();
        $contents = ContentModel::where('status', 1)->order('listorder', 'asc')->order('id', 'desc')->select();
        return $this->success($contents);
    }
}
