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
 * ==========================
 * 解析优先级（从高到低）
 * ==========================
 * 1. 模块级覆盖
 *    指定 moduleCode 时，先读取 modules/{moduleCode}/module.json 中的
 *    config.frontend_domain；非空字符串即返回。
 *    该级别保留是为了支持"少数模块指向不同前台"（如 H5 / PC / App 内嵌页）。
 *
 * 2. 全局配置
 *    读取 cms 配置分组下的 frontend_domain 键值（管理员在「系统配置」中设置）。
 *    这是绝大多数项目应该使用的级别：一次配置，全局生效。
 *
 * 3. 请求头推断（本地开发兜底）
 *    优先读取 Origin 头；缺失时读取 Referer 头；解析出 scheme + host[:port]。
 *    这样开发者在浏览器访问前端时，前端请求带 Origin: http://localhost:5173，
 *    后端就能自动拿到正确的前端域名，零配置。
 *
 * 4. 当前请求 host（最后兜底）
 *    兜底使用当前请求的 host（按 HTTPS 环境变量补协议），用于命令行
 *    / 异步任务 / 单元测试等没有请求头来源的场景。
 *
 * ==========================
 * 典型用法
 * ==========================
 *   // 1) 业务中拼接分享 URL
 *   $url = FrontendDomain::resolve('page') . '/page/' . $slug;
 *
 *   // 2) 业务中不关心模块，只取全局
 *   $base = FrontendDomain::resolve();
 *
 * ==========================
 * 与历史兼容
 * ==========================
 * - 老的 module.json config.frontend_domain 字段仍然存在；非空时会优先使用，
 *   行为完全等价于"模块级覆盖"。
 * - 老的 ShareUrlController 中独立实现的 resolveFrontendDomain() 已废弃，
 *   统一委托本类。
 */
class FrontendDomain
{
    /**
     * 解析前台域名
     *
     * @param string|null $moduleCode 模块唯一标识；传值后会先尝试读该模块的 module.json
     *                                中 config.frontend_domain 作为覆盖。
     * @return string 完整的前台域名，包含协议（http:// 或 https://），不含尾部斜杠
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

        // 3) 请求头推断：Origin > Referer
        $fromHeader = self::resolveFromRequestHeaders();
        if ($fromHeader !== '') {
            return $fromHeader;
        }

        // 4) 最后兜底：当前请求 host
        return self::resolveFromCurrentRequest();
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
     * 之所以选 cms 分组，是因为现有 ConfigList.vue「系统配置」页面
     * 的「基本设置 / 上传设置」 tab 都使用 group=cms，与既有约定保持一致。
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
     * 从请求头推断前台域名
     *
     * 浏览器跨域/同源请求都会携带 Origin 头；非浏览器场景（命令行、异步任务）
     * 不会带请求头，本方法会返回空串，由调用方继续走下一级。
     *
     * 优先使用 Origin，缺失时回退到 Referer，二者都做合法性校验，
     * 只取 scheme + host[:port]，丢弃 path/query/fragment。
     *
     * @return string 非空为命中；空串为未命中
     */
    protected static function resolveFromRequestHeaders(): string
    {
        // 在无 Request 上下文时直接返回空（如 CLI 模式）
        if (!class_exists('\\think\\facade\\Request')) {
            return '';
        }
        try {
            // 优先 Origin，缺失时回退 Referer
            $origin = Request::header('origin', '');
            if (!is_string($origin) || $origin === '') {
                $origin = Request::header('referer', '');
            }
            if (!is_string($origin) || $origin === '') {
                return '';
            }
            $parts = parse_url($origin);
            if (!is_array($parts) || empty($parts['host'])) {
                return '';
            }
            $scheme = $parts['scheme'] ?? 'http';
            $host   = $parts['host'];
            $port   = isset($parts['port']) ? (int) $parts['port'] : 0;
            $defaultPort = ($scheme === 'https') ? 443 : 80;
            $portPart = ($port > 0 && $port !== $defaultPort) ? ':' . $port : '';
            return $scheme . '://' . $host . $portPart;
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * 兜底：基于当前请求的 host 拼接
     *
     * 这是最低优先级，仅在所有配置都未设置、且请求头也没有可用值时使用。
     * 本地开发时通常会命中上一级（请求头推断），生产环境管理员通常会配置
     * 全局 cms.frontend_domain，所以走到这里的概率极低。
     *
     * @return string 形如 http://127.0.0.1:8000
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
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        }
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        );
        $protocol = $isHttps ? 'https://' : 'http://';
        return $protocol . $host;
    }
}
