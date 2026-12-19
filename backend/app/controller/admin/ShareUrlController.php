<?php
declare (strict_types = 1);

namespace app\controller\admin;

use app\BaseController as Base;
use app\library\FrontendDomain;

/**
 * 内容分享链接控制器（后台）
 *
 * 提供单页/内容在前台 H5 站点的可分享 URL 拼接能力，
 * 供后台管理的"分享二维码"功能调用。
 *
 * URL 生成规则：
 * - 单页：{frontend_domain}{FRONTEND_BASE_PATH}/page/{slug}
 * - 内容：{frontend_domain}{FRONTEND_BASE_PATH}/content/{slug}
 * 其中 frontend_domain 解析委托 app\library\FrontendDomain：
 * 1. 模块 module.json 的 config.frontend_domain（非空）
 * 2. 全局配置 cms.frontend_domain（管理员在「系统配置」中设置）
 * 3. 环境变量 APP_URL（backend/.env）
 * 4. 当前请求 host（最后兜底）
 *
 * 前台路由别名说明：
 * - /page/{slug}      已在 frontend/src/router/index.ts 注册为单页详情别名
 * - /content/{slug}   已在 frontend/src/router/index.ts 注册为内容详情别名
 * 两个别名分别重定向到 /module/page/page-detail/{slug} 和
 * /module/content/content-detail/{slug}，所以生成的短链可直接扫码访问。
 */
class ShareUrlController extends Base
{
    /**
     * 生成分享链接
     *
     * 路由：GET api/admin/v1/share-url/:type/:id
     *
     * 路径参数：
     * - type：内容类型，支持 page（单页）/ content（内容）
     * - id  ：记录主键或 slug 标识（数字按主键查找，其他按 slug 查找）
     *
     * @param string $type 内容类型
     * @param int|string $id 记录标识
     * @return \think\response\Json
     */
    public function index(string $type, int|string $id)
    {
        $type = strtolower(trim($type));
        if (!in_array($type, ['page', 'content'], true)) {
            return $this->error('不支持的分享类型，仅支持 page/content');
        }

        // 加载对应模型并按主键或 slug 查找
        $modelClass = '\\app\\modules\\' . $type . '\\model\\' . ucfirst($type);
        if (!class_exists($modelClass)) {
            return $this->error('对应的内容模型不存在');
        }

        $model = is_numeric($id)
            ? $modelClass::find((int) $id)
            : $modelClass::where('slug', $id)->find();

        if (!$model) {
            return $this->error('记录不存在');
        }

        // slug 是模型 onBeforeInsert 自动生成的 8 位唯一标识，前台路由通过它访问
        $slug = (string) ($model->slug ?? '');
        if ($slug === '') {
            return $this->error('该记录缺少 slug 标识，无法生成分享链接');
        }

        $frontendDomain = FrontendDomain::resolve($type);
        // 前台 SPA 的 basePath（FRONTEND_BASE_PATH，默认 /app）由 FrontendDomain 统一拼接
        $url = FrontendDomain::frontendUrl($type . '/' . $slug, $type);

        return $this->success([
            'url'              => $url,
            'title'            => (string) ($model->title ?? ''),
            'type'             => $type,
            'slug'             => $slug,
            'frontend_domain'  => $frontendDomain,
        ]);
    }

    // 前台域名解析已统一封装在 app\library\FrontendDomain，本控制器不再单独实现。
}
