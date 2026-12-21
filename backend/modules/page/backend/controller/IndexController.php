<?php

namespace app\modules\page\backend\controller;

use app\modules\page\model\Page as PageModel;
use app\model\Module;
use app\controller\index\BaseController;

/**
 * 单页前台控制器
 *
 * 提供单页内容的前台展示功能，包括：
 * - 单页列表查询
 * - 单页详情查询（同时支持数字ID和slug标识）
 * - 全部已启用单页查询
 * - 每个操作前检查模块是否已安装
 */
class IndexController extends BaseController
{
    protected string $notFoundMessage = '页面不存在';

    /**
     * 检查模块是否安装
     *
     * 在执行任何操作前验证 page 模块是否已安装且启用，
     * 未安装时抛出 403 异常，防止模块卸载后接口仍可访问
     *
     * @return bool 模块已安装返回 true
     * @throws \think\exception\HttpException 模块未安装时抛出 403
     */
    protected function checkModuleInstalled()
    {
        $module = Module::where('code', 'page')->find();
        if (!$module || !$module->is_installed) {
            throw new \think\exception\HttpException(403, '单页模块已卸载，此功能暂时不可用');
        }
        return true;
    }

    /**
     * 获取全部已启用单页（无分页）
     *
     * 仅返回状态为已启用的单页，按栏目ID降序排列
     *
     * @return \think\response\Json 单页列表
     */
    public function all()
    {
        $this->checkModuleInstalled();
        $pages = PageModel::where('status', 1)->order('catid', 'desc')->select();
        return $this->success($pages);
    }

    /**
     * 获取单页详情（前台API）
     *
     * 同时支持数字ID和slug标识查询单页：
     * - 数字ID：直接按主键查找，适用于已知ID的精确查询
     * - slug标识：按URL别名查找，适用于SEO友好的URL访问场景
     *
     * 为什么同时支持两种查询方式：
     * 1. 数字ID查询效率最高，适合后台管理和内部跳转；
     * 2. slug查询对SEO友好，前台页面可使用语义化URL（如 /page/show/about-us），
     *    提升搜索引擎收录效果和用户体验；
     * 3. is_numeric() 判断确保纯数字字符串走ID查询，避免slug为纯数字时
     *    被错误地当作slug处理（修复了之前 is_numeric 逻辑bug）。
     *
     * @param int|string $id 单页ID（数字）或slug标识（字符串）
     * @return \think\response\Json 单页详情数据
     */
    public function detail($id)
    {
        $this->checkModuleInstalled();
        if (is_numeric($id)) {
            // 数字ID查询
            $page = PageModel::find((int)$id);
        } else {
            // slug查询
            $page = PageModel::where('slug', $id)->find();
        }
        if (!$page || (int)$page->status !== 1) {
            // 草稿/禁用单页不对前台公开（原实现只查存在性）
            return $this->error($this->notFoundMessage);
        }
        return $this->success($page);
    }

    /**
     * 获取单页列表（前台API）
     *
     * 返回所有已启用的单页，按栏目ID降序排列
     *
     * @return \think\response\Json 单页列表
     */
    public function list()
    {
        $this->checkModuleInstalled();
        $pages = PageModel::where('status', 1)->order('catid', 'desc')->select();
        return $this->success($pages);
    }
}
