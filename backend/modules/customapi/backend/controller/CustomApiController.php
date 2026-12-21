<?php

namespace app\modules\customapi\backend\controller;

use app\modules\customapi\model\CustomApiRule;
use app\controller\index\BaseController;
use think\facade\Request;
use think\facade\Cache;

/**
 * 自定义 API 控制器
 *
 * 提供万能 API 接口能力：
 * - 根据规则标识（ruleKey）查询对应的 SQL 模板
 * - 解析模板中的命名参数，与请求参数绑定（防注入）
 * - 执行 SQL 查询并返回结果
 * - 支持结果缓存、限流、敏感字段过滤
 *
 * 安全设计：
 * - 使用命名绑定（:param）方式构建 SQL，从根本上杜绝 SQL 注入
 * - 仅匹配 SQL 模板中声明的参数，未声明的请求参数将被忽略
 * - 可配置敏感字段（如 password、token）从结果中自动剔除
 * - IP + 接口维度的滑动窗口限流，防止接口被恶意刷量
 *
 * @package app\modules\customapi\backend\controller
 */
class CustomApiController extends BaseController
{
    /**
     * 限流缓存 key 前缀
     * 最终 key 格式：custom_api_rate:{ruleKey}:{md5(ip)}
     *
     * @var string
     */
    protected static string $rateLimitPrefix = 'custom_api_rate:';

    /**
     * 模块配置缓存（进程内）
     *
     * 同一请求内 validateRuleKey / output 等多次调用 getConfig 时，
     * 避免重复磁盘 IO 与 include；PHP-FPM 下静态属性随请求结束释放，无跨请求污染。
     *
     * @var array|null
     */
    protected static ?array $cachedConfig = null;

    /**
     * 读取并校验模块配置文件
     *
     * 配置文件位于 modules/customapi/config.php，
     * 配置项包含：rule_key_pattern、max_rows_default、max_rows_limit、
     * rate_limit、result_sensitive_fields 等。
     *
     * @return array 配置数组
     * @throws \RuntimeException 配置文件不存在或格式错误时抛出
     */
    protected function getConfig(): array
    {
        if (self::$cachedConfig !== null) {
            return self::$cachedConfig;
        }

        $configFile = __DIR__ . '/../../config.php';

        if (!file_exists($configFile)) {
            throw new \RuntimeException('CustomApi 配置文件不存在：' . $configFile);
        }

        $config = include $configFile;

        if (!is_array($config) || empty($config)) {
            throw new \RuntimeException('CustomApi 配置文件格式错误或为空：' . $configFile);
        }

        return self::$cachedConfig = $config;
    }

    /**
     * 通用 API 输出入口
     *
     * 处理流程：
     * 1. 校验接口标识格式（白名单正则）
     * 2. IP + 接口限流校验
     * 3. 查找接口规则，校验 SQL 模板合法性
     * 4. 过滤请求参数，提取模板中声明的命名参数
     * 5. 构建参数化 SQL（命名绑定，杜绝注入）
     * 6. 启用缓存时优先返回缓存
     * 7. 执行 SQL 并按 max_rows 限制返回条数
     * 8. 过滤敏感字段后输出
     *
     * @param string $ruleKey 接口标识
     * @return \think\response\Json 统一格式响应
     */
    public function output($ruleKey)
    {
        if (empty($ruleKey)) {
            return $this->error('接口标识不能为空');
        }

        // 接口标识必须符合配置的命名规则
        if (!preg_match($this->getConfig()['rule_key_pattern'], $ruleKey)) {
            return $this->error('接口标识格式不合法');
        }

        // 限流校验，超出阈值直接拒绝
        if (!$this->checkRateLimit($ruleKey)) {
            return $this->error('请求过于频繁，请稍后再试', 429);
        }

        // 查找接口规则（仅查询已启用的规则）
        $rule = CustomApiRule::getRuleByKey($ruleKey);
        if (empty($rule)) {
            return $this->error('未找到对应的接口规则或规则已禁用');
        }

        $sqlTemplate = $rule['sql_template'] ?? '';
        if (empty($sqlTemplate)) {
            return $this->error('接口SQL模板为空');
        }

        // 校验 SQL 模板安全性（禁止多语句、禁止危险关键字）
        $validation = CustomApiRule::validateSql($sqlTemplate);
        if (!$validation['valid']) {
            return $this->error('接口配置校验失败');
        }

        // 过滤请求参数，仅保留 SQL 模板中声明的命名参数
        $requestParams = $this->filterRequestParams($sqlTemplate);

        // 使用命名绑定方式构建最终 SQL，从根本上防止 SQL 注入
        $buildResult = CustomApiRule::buildBoundSql($sqlTemplate, $requestParams);
        if (!$buildResult['success']) {
            return $this->error($buildResult['message']);
        }

        // 启用缓存时尝试命中缓存
        $cacheEnabled = !empty($rule['cache_enabled']);
        $cacheTtl = (int) ($rule['cache_ttl'] ?? 300);

        if ($cacheEnabled) {
            $cacheKey = $this->buildCacheKey($ruleKey, $requestParams);
            $cachedData = Cache::get($cacheKey);
            if ($cachedData !== null) {
                return $this->success($cachedData);
            }
        }

        // 限制返回行数，防止一次性返回大量数据
        $config = $this->getConfig();
        $maxRows = (int) ($rule['max_rows'] ?? $config['max_rows_default']);
        if ($maxRows <= 0) {
            $maxRows = $config['max_rows_default'];
        }
        if ($maxRows > $config['max_rows_limit']) {
            $maxRows = $config['max_rows_limit'];
        }

        $result = CustomApiRule::executeSql($buildResult['sql'], $buildResult['bindings'], $maxRows);

        if (!$result['success']) {
            return $this->error('数据查询失败');
        }

        // 过滤敏感字段，避免泄露密码、Token 等信息
        $result['data'] = $this->sanitizeResultData($result['data']);

        $data = [
            'list'  => $result['data'],
            'total' => $result['total'],
        ];

        // 当结果被截断时告知前端
        if ($result['truncated']) {
            $data['truncated'] = true;
            $data['max_rows'] = $maxRows;
        }

        if ($cacheEnabled) {
            Cache::set($cacheKey, $data, $cacheTtl);
        }

        return $this->success($data);
    }

    /**
     * 过滤请求参数
     *
     * 仅保留 SQL 模板中通过 :param 声明的参数，
     * 其他请求参数（即便客户端伪造）都会被忽略，
     * 配合命名绑定彻底杜绝 SQL 注入。
     *
     * @param string $sqlTemplate SQL 模板
     * @return array 过滤后的参数数组（key=>value）
     */
    protected function filterRequestParams(string $sqlTemplate): array
    {
        // 解析 SQL 模板中声明的命名参数
        $declaredParams = CustomApiRule::parseSqlParams($sqlTemplate);
        $declaredNames = array_keys($declaredParams);

        // 排除 ThinkPHP 自带的路由参数 s
        $allParams = Request::param();
        unset($allParams['s']);

        $filtered = [];
        foreach ($declaredNames as $name) {
            if (isset($allParams[$name])) {
                $filtered[$name] = $allParams[$name];
            }
        }

        return $filtered;
    }

    /**
     * 接口限流校验
     *
     * 基于 IP + 接口标识的滑动窗口限流策略：
     * - 缓存 key 中包含 IP 的 md5 摘要，相同 IP 共享计数
     * - 窗口大小和阈值从配置中读取
     * - 超过阈值直接拒绝，返回 false
     *
     * @param string $ruleKey 接口标识
     * @return bool true=通过，false=被限流
     */
    protected function checkRateLimit(string $ruleKey): bool
    {
        $config = $this->getConfig();
        $rateLimit = $config['rate_limit'];

        // 限流未启用直接放行
        if (empty($rateLimit['enabled'])) {
            return true;
        }

        $ip = Request::ip();
        // IP 通过 md5 摘要后拼接，避免缓存 key 过长
        $cacheKey = self::$rateLimitPrefix . $ruleKey . ':' . md5($ip);

        $current = (int) Cache::get($cacheKey, 0);

        if ($current >= $rateLimit['requests']) {
            return false;
        }

        // 自增计数并设置过期时间为窗口大小
        Cache::set($cacheKey, $current + 1, $rateLimit['window']);

        return true;
    }

    /**
     * 过滤结果中的敏感字段
     *
     * 同时匹配字段名完全相等和字段名包含敏感关键字（不区分大小写），
     * 既能过滤名为 "password" 的字段，也能过滤 "user_password" 之类的衍生字段。
     *
     * @param array $data 原始数据（二维数组）
     * @return array 过滤后的数据
     */
    protected function sanitizeResultData(array $data): array
    {
        $sensitiveFields = $this->getConfig()['result_sensitive_fields'];

        foreach ($data as $idx => $row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($sensitiveFields as $field) {
                // 精确匹配：字段名等于敏感字段名
                if (isset($row[$field])) {
                    unset($data[$idx][$field]);
                }
                // 模糊匹配：字段名包含敏感关键字
                foreach ($row as $key => $val) {
                    if (stripos($key, $field) !== false) {
                        unset($data[$idx][$key]);
                    }
                }
            }
        }

        return $data;
    }

    /**
     * 构造缓存 key
     *
     * 相同的 ruleKey + 参数组合应命中同一份缓存。
     * 通过 ksort 保证参数顺序不影响缓存命中率。
     *
     * @param string $ruleKey 接口标识
     * @param array $params 请求参数
     * @return string 缓存 key
     */
    protected function buildCacheKey(string $ruleKey, array $params = []): string
    {
        ksort($params);
        return 'custom_api:' . $ruleKey . ':' . md5(json_encode($params));
    }
}
