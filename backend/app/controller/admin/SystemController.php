<?php

namespace app\controller\admin;

use think\facade\Cache;

class SystemController extends BaseController
{
    protected $excludeCachePrefixes = [
        'wechat_',
    ];

    public function clearCache()
    {
        $result = [
            'runtime_cache' => $this->clearRuntimeCache(),
            'login_cache' => $this->clearLoginCache(),
            'system_cache' => $this->clearSystemCache(),
        ];

        return $this->success($result, '缓存清理完成');
    }

    protected function clearRuntimeCache(): string
    {
        $runtimePath = runtime_path();
        $dirs = ['cache', 'session'];
        $count = 0;

        foreach ($dirs as $dir) {
            $path = $runtimePath . $dir;
            if (is_dir($path)) {
                $count += $this->deleteDirectoryFiles($path);
            }
        }

        return $count > 0 ? "已清理 {$count} 个运行时缓存文件" : '无运行时缓存需要清理';
    }

    protected function clearLoginCache(): string
    {
        $count = 0;
        $prefix = config('cache.stores.' . config('cache.default') . '.prefix', 'rskycms:');

        try {
            $redis = Cache::store()->handler();
            if ($redis && method_exists($redis, 'keys')) {
                $keys = $redis->keys($prefix . 'login_attempts:*');
                foreach ($keys as $key) {
                    $shortKey = $this->stripPrefix($key, $prefix);
                    if (!$this->isExcludedKey($shortKey)) {
                        Cache::delete($shortKey);
                        $count++;
                    }
                }

                $keys = $redis->keys($prefix . 'captcha:*');
                foreach ($keys as $key) {
                    $shortKey = $this->stripPrefix($key, $prefix);
                    if (!$this->isExcludedKey($shortKey)) {
                        Cache::delete($shortKey);
                        $count++;
                    }
                }

                $keys = $redis->keys($prefix . 'token_blacklist:*');
                foreach ($keys as $key) {
                    $shortKey = $this->stripPrefix($key, $prefix);
                    if (!$this->isExcludedKey($shortKey)) {
                        Cache::delete($shortKey);
                        $count++;
                    }
                }
            }
        } catch (\Exception $e) {
            return '清理失败: ' . $e->getMessage();
        }

        return $count > 0 ? "已清理 {$count} 个登录/验证缓存" : '无登录缓存需要清理';
    }

    protected function clearSystemCache(): string
    {
        $count = 0;
        $prefix = config('cache.stores.' . config('cache.default') . '.prefix', 'rskycms:');

        $systemKeys = [
            'permission_api_prefixes:*',
            'module_check_routes',
            'module_check_special_mappings',
            'autoroute_admin',
            'autoroute_frontend',
            'tag_map:*',
            'api_output:*',
        ];

        try {
            $redis = Cache::store()->handler();
            if ($redis && method_exists($redis, 'keys')) {
                foreach ($systemKeys as $pattern) {
                    $keys = $redis->keys($prefix . $pattern);
                    foreach ($keys as $key) {
                        $shortKey = $this->stripPrefix($key, $prefix);
                        if (!$this->isExcludedKey($shortKey)) {
                            Cache::delete($shortKey);
                            $count++;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return '清理失败: ' . $e->getMessage();
        }

        return $count > 0 ? "已清理 {$count} 个系统缓存" : '无系统缓存需要清理';
    }

    protected function isExcludedKey(string $key): bool
    {
        foreach ($this->excludeCachePrefixes as $prefix) {
            if (strpos($key, $prefix) === 0) {
                return true;
            }
        }
        return false;
    }

    protected function stripPrefix(string $key, string $prefix): string
    {
        if (strpos($key, $prefix) === 0) {
            return substr($key, strlen($prefix));
        }
        return $key;
    }

    protected function deleteDirectoryFiles(string $dir): int
    {
        $count = 0;
        $items = glob($dir . DIRECTORY_SEPARATOR . '*');

        foreach ($items as $item) {
            if (is_dir($item)) {
                $count += $this->deleteDirectoryFiles($item);
            } elseif (is_file($item)) {
                if (@unlink($item)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function getSystemInfo()
    {
        $info = [
            'php_version' => PHP_VERSION,
            'thinkphp_version' => app()->version(),
            'os' => PHP_OS,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
            'upload_max_size' => ini_get('upload_max_filesize'),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time') . 's',
        ];

        return $this->success($info);
    }
}
