<?php

namespace app\controller\index;

use app\model\Config;

/**
 * 前台配置读取控制器（公开接口）
 *
 * 安全说明：本控制器暴露给未登录访客，因此**不能**返回敏感配置项。
 * 敏感判定规则：
 * 1. 配置类型为 password（如各类 SecretKey）
 * 2. 配置键命中敏感关键字（secret / appsecret / password / token / access_key / aes_key 等）
 * 需要读取完整配置时请使用后台接口 /api/admin/v1/config/*（需登录 + 权限校验）。
 */
class ConfigController extends BaseController
{
    /**
     * 敏感配置键匹配规则（不区分大小写）
     */
    private const SENSITIVE_KEY_PATTERN = '/(secret|passwd|password|token|access_key|aes_key)/i';

    /**
     * 判断单个配置项是否敏感（不应返回给前台）
     *
     * @param mixed $config 配置模型实例
     * @return bool 敏感返回 true
     */
    private function isSensitive($config): bool
    {
        if (($config->type ?? '') === 'password') {
            return true;
        }
        return preg_match(self::SENSITIVE_KEY_PATTERN, (string) ($config->key ?? '')) === 1;
    }

    /**
     * 过滤掉敏感配置项
     *
     * @param iterable $configs 配置集合
     * @return array 过滤后的配置数组（保持原顺序）
     */
    private function filterSensitive(iterable $configs): array
    {
        $result = [];
        foreach ($configs as $config) {
            if (!$this->isSensitive($config)) {
                $result[] = $config;
            }
        }
        return $result;
    }

    public function list()
    {
        $group = request()->get('group', '');
        $query = Config::order('sort', 'asc')->order('id', 'asc');

        if ($group) {
            $query->where('group', $group);
        }

        $configs = $query->select();
        return $this->success($this->filterSensitive($configs));
    }

    public function all()
    {
        $configs = Config::order('sort', 'asc')->order('id', 'asc')->select();
        $result = [];
        foreach ($this->filterSensitive($configs) as $config) {
            if (!isset($result[$config->group])) {
                $result[$config->group] = [];
            }
            $result[$config->group][] = $config;
        }
        return $this->success($result);
    }

    public function getValue()
    {
        $key = request()->get('key', '');
        $group = request()->get('group', '');

        if (empty($key)) {
            return $this->error('参数错误');
        }

        $query = Config::where('key', $key);
        if ($group) {
            $query->where('group', $group);
        }

        $config = $query->find();
        if (!$config) {
            return $this->error('配置不存在');
        }

        // 敏感配置不允许通过公开接口读取
        if ($this->isSensitive($config)) {
            return $this->error('该配置项不可公开读取', 403);
        }

        return $this->success($config);
    }
}
