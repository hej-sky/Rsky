<?php

namespace app\modules\customapi\backend\controller;

use app\modules\customapi\model\CustomApiRule;
use app\controller\index\BaseController;
use think\facade\Request;
use think\facade\Cache;

class CustomApiController extends BaseController
{
    protected function getConfig(): array
    {
        $configFile = __DIR__ . '/../../config.php';
        if (file_exists($configFile)) {
            return include $configFile;
        }
        return [
            'rate_limit' => ['enabled' => true, 'requests' => 60, 'window' => 60],
            'result_sensitive_fields' => ['password', 'salt', 'token', 'api_key', 'secret', 'private_key', 'access_token', 'refresh_token'],
            'max_rows_default' => 1000,
            'max_rows_limit' => 5000,
            'rule_key_pattern' => '/^[a-zA-Z0-9\-]+$/',
        ];
    }

    protected static $rateLimitPrefix = 'custom_api_rate:';

    public function output($ruleKey)
    {
        if (empty($ruleKey)) {
            return $this->error('接口标识不能为空');
        }

        if (!preg_match($this->getConfig()['rule_key_pattern'], $ruleKey)) {
            return $this->error('接口标识格式不合法');
        }

        if (!$this->checkRateLimit($ruleKey)) {
            return $this->error('请求过于频繁，请稍后再试', 429);
        }

        $rule = CustomApiRule::getRuleByKey($ruleKey);
        if (empty($rule)) {
            return $this->error('未找到对应的接口规则或规则已禁用');
        }

        $sqlTemplate = $rule['sql_template'] ?? '';
        if (empty($sqlTemplate)) {
            return $this->error('接口SQL模板为空');
        }

        $validation = CustomApiRule::validateSql($sqlTemplate);
        if (!$validation['valid']) {
            return $this->error('接口配置校验失败');
        }

        $requestParams = $this->filterRequestParams($sqlTemplate);

        $buildResult = CustomApiRule::buildBoundSql($sqlTemplate, $requestParams);
        if (!$buildResult['success']) {
            return $this->error($buildResult['message']);
        }

        $cacheEnabled = !empty($rule['cache_enabled']);
        $cacheTtl = (int) ($rule['cache_ttl'] ?? 300);

        if ($cacheEnabled) {
            $cacheKey = $this->buildCacheKey($ruleKey, $requestParams);
            $cachedData = Cache::get($cacheKey);
            if ($cachedData !== null) {
                return $this->success($cachedData);
            }
        }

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

        $result['data'] = $this->sanitizeResultData($result['data']);

        $data = [
            'list' => $result['data'],
            'total' => $result['total'],
        ];

        if ($result['truncated']) {
            $data['truncated'] = true;
            $data['max_rows'] = $maxRows;
        }

        if ($cacheEnabled) {
            Cache::set($cacheKey, $data, $cacheTtl);
        }

        return $this->success($data);
    }

    protected function filterRequestParams(string $sqlTemplate): array
    {
        $declaredParams = CustomApiRule::parseSqlParams($sqlTemplate);
        $declaredNames = array_keys($declaredParams);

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

    protected function checkRateLimit(string $ruleKey): bool
    {
        $config = $this->getConfig();
        $rateLimit = $config['rate_limit'];

        if (empty($rateLimit['enabled'])) {
            return true;
        }

        $ip = Request::ip();
        $cacheKey = self::$rateLimitPrefix . $ruleKey . ':' . md5($ip);

        $current = (int) Cache::get($cacheKey, 0);

        if ($current >= $rateLimit['requests']) {
            return false;
        }

        Cache::set($cacheKey, $current + 1, $rateLimit['window']);

        return true;
    }

    protected function sanitizeResultData(array $data): array
    {
        $sensitiveFields = $this->getConfig()['result_sensitive_fields'];

        foreach ($data as $idx => $row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($sensitiveFields as $field) {
                if (isset($row[$field])) {
                    unset($data[$idx][$field]);
                }
                foreach ($row as $key => $val) {
                    if (stripos($key, $field) !== false) {
                        unset($data[$idx][$key]);
                    }
                }
            }
        }

        return $data;
    }

    protected function buildCacheKey(string $ruleKey, array $params = []): string
    {
        ksort($params);
        return 'custom_api:' . $ruleKey . ':' . md5(json_encode($params));
    }
}
