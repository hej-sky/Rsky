<?php
declare (strict_types = 1);

namespace app\library;

use think\facade\Request;

/**
 * 前台域名解析器
 *
 * 负责在后台/前台各类业务中解析"前台站点域名"，对外提供统一的解析入口。
 * 解决"前端域名每个模块各填一份"导致的重复配置、默认值写死、扫码不可用等问题。
 *
 * 设计原则：**代码里不写死任何域名或端口**，公开访问基址只来自配置/环境变量。
 *
 * ==========================
 * 解析优先级（从高到低）
 * ==========================
 * 1. 模块级覆盖
 *    指定 moduleCode 时，先读取 modules/{moduleCode}/module.json 中的
 *    config.frontend_domain；非空字符串即返回。
 *    仅用于"少数模块指向不同前台"（如 H5 / PC / App 内嵌页），默认全部留空。
 *
 * 2. 全局配置
 *    读取 cms 配置分组下的 frontend_domain 键值（管理员在「系统配置 → 前端访问」中设置）。
 *
 * 3. 环境变量 APP_URL（backend/.env）
 *    站点对外访问基址，例如 https://cms.example.com 或 http://localhost:8000
 *    （端口/域名由部署环境的 .env 决定，代码内不写死）。
 *    留空则跳过，继续走下一级。
 *
 * 4. 当前请求 host（最后兜底）
 *    使用当前请求的 host（按 HTTPS 环境变量补协议），用于未配置 APP_URL 的
 *    同源部署 / 命令行 / 异步任务。取不到 host 时返回空串，调用方退化为根相对路径。
 *
 * 说明：不再从 Origin / Referer 请求头推断域名（那会让开发期链接带上 Vite 端口、
 * 与生产域名不一致）；如确实需要跨站解析，请在配置里显式设置 APP_URL 或 frontend_domain。
 *
 * ==========================
 * 典型用法
 * ==========================
 *   // 1) 拼接前台页面完整地址（自动带上前台 SPA 的 basePath，如 /app）
 *   $url = FrontendDomain::frontendUrl('content/' . $slug, 'content');
 *
 *   // 2) 只取域名基址
 *   $base = FrontendDomain::resolve();
 *
 * ==========================
 * 与历史兼容
 * ==========================
 * - module.json config.frontend_domain 字段仍然存在；非空时优先使用（模块级覆盖）。
 * - 老的 ShareUrlController 中独立实现的 resolveFrontendDomain() 已废弃，统一委托本类。
 */
class FrontendDomain
{
    /**
     * 解析前台域名
     *
     * @param string|null $moduleCode 模块唯一标识；传值后会先尝试读该模块的 module.json
     *                                中 config.frontend_domain 作为覆盖。
     * @return string 完整的前台域名，包含协议（http:// 或 https://），不含尾部斜杠；
     *                全部未配置且当前请求取不到 host 时返回空串（调用方得到根相对路径）
     */
    public static function resolve(?string $moduleCode = null): string
    {
        // 1) 模块级覆盖：留空走全局
        $moduleOverride = self::resolveModuleOverride($moduleCode);
        if ($moduleOverride !== '') {
            return $moduleOverride;
        }

        // 2) 全局配置：cms.frontend_domain
        $global = self::resolveGlobal();
        if ($global !== '') {
            return $global;
        }

        // 3) 环境变量：APP_URL
        $fromEnv = self::resolveFromEnv();
        if ($fromEnv !== '') {
            return $fromEnv;
        }

        // 4) 最后兜底：当前请求 host（取不到时返回空串）
        return self::resolveFromCurrentRequest();
    }

    /**
     * 前台 SPA 的基础路径（对应 frontend 的 VITE_BASE_PATH）
     *
     * 来源于 backend/.env 的 FRONTEND_BASE_PATH，默认 /app；配置为 / 或空时返回空串。
     * 仅返回路径，不含域名（路径不属于"域名/端口"配置）。
     *
     * @return string 形如 "/app"（无尾部斜杠），或空串
     */
    public static function basePath(): string
    {
        $path = trim((string) env('FRONTEND_BASE_PATH', '/app'));
        $path = trim($path, '/');
        return $path === '' ? '' : '/' . $path;
    }

    /**
     * 生成前台页面完整地址
     *
     * = 公开基址(resolve) + 前台 basePath + 路径
     * 例：dev → http://localhost:8000/app/content/abc ；prod → /app/content/abc（未配置 APP_URL 时）
     *
     * @param string      $path       前台 SPA 内的路由路径，如 content/abc（不要带 basePath）
     * @param string|null $moduleCode 模块级覆盖用的模块标识
     * @return string 完整 URL 或根相对路径
     */
    public static function frontendUrl(string $path = '', ?string $moduleCode = null): string
    {
        $base = self::basePath();
        $path = ltrim($path, '/');
        $domain = rtrim(self::resolve($moduleCode), '/');
        if ($path === '') {
            return $domain . $base . '/';
        }
        return $domain . $base . '/' . $path;
    }

    /**
     * 读取模块级 frontend_domain 覆盖
     *
     * 仅在传入 $moduleCode 且对应 module.json 中 config.frontend_domain
     * 为非空字符串时返回有效值；否则返回空串，由调用方继续走下一级。
     *
     * @param string|null $moduleCode 模块唯一标识
     * @return string 非空为命中；空串为未命中（请勿返回 null，便于调用方统一判断）
     */
    protected static function resolveModuleOverride(?string $moduleCode): string
    {
        if ($moduleCode === null || $moduleCode === '') {
            return '';
        }
        $moduleJsonPath = root_path() . 'modules/' . $moduleCode . '/module.json';
        if (!is_file($moduleJsonPath)) {
            return '';
        }
        $raw = @file_get_contents($moduleJsonPath);
        if ($raw === false || $raw === '') {
            return '';
        }
        $moduleData = json_decode($raw, true);
        if (!is_array($moduleData)) {
            return '';
        }
        $value = $moduleData['config']['frontend_domain'] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    /**
     * 读取全局 frontend_domain 配置（cms.frontend_domain）
     *
     * 通过 Config 模型读取「系统配置」中保存的全局值，缺失时返回空串。
     *
     * @return string 非空为命中；空串为未命中
     */
    protected static function resolveGlobal(): string
    {
        try {
            // 延迟加载 Config 模型，避免在无 DB 环境下（如某些单元测试）触发致命错误
            if (!class_exists('\\app\\model\\Config')) {
                return '';
            }
            $config = \app\model\Config::where('group', 'cms')
                ->where('key', 'frontend_domain')
                ->find();
            if (!$config) {
                return '';
            }
            $value = (string) ($config->value ?? '');
            return trim($value);
        } catch (\Throwable $e) {
            // DB 不可用时静默降级，继续走下一级
            return '';
        }
    }

    /**
     * 读取环境变量 APP_URL（backend/.env）
     *
     * 只接受 http(s):// 开头的地址，去掉尾部斜杠；未配置或格式非法返回空串。
     *
     * @return string 非空为命中；空串为未命中
     */
    protected static function resolveFromEnv(): string
    {
        $value = trim((string) env('APP_URL', ''));
        if ($value === '' || !preg_match('#^https?://#i', $value)) {
            return '';
        }
        return rtrim($value, '/');
    }

    /**
     * 兜底：基于当前请求的 host 拼接
     *
     * 最低优先级，仅在所有配置都未设置时使用（同源部署：admin / frontend / api 同一个域名）。
     * 取不到 host（CLI、无请求上下文）时返回空串，由调用方退化为根相对路径。
     *
     * @return string 形如 http://localhost:8000 的当前请求基址，或空串
     */
    protected static function resolveFromCurrentRequest(): string
    {
        $host = '';
        if (class_exists('\\think\\facade\\Request')) {
            try {
                $host = (string) Request::host();
            } catch (\Throwable $e) {
                $host = '';
            }
        }
        if ($host === '') {
            $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
        }
        if ($host === '') {
            return '';
        }
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        );
        $protocol = $isHttps ? 'https://' : 'http://';
        return $protocol . $host;
    }
}