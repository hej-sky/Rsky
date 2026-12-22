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
        try {
            $count = $this->deleteCacheByPatterns([
                'login_attempts:*',
                'captcha:*',
                'token_blacklist:*',
            ]);
        } catch (\Throwable $e) {
            return '清理失败: ' . $e->getMessage();
        }

        return $count > 0 ? "已清理 {$count} 个登录/验证缓存" : '无登录缓存需要清理';
    }

    protected function clearSystemCache(): string
    {
        try {
            $count = $this->deleteCacheByPatterns([
                'permission_api_prefixes:*',
                'module_check_routes',
                'module_check_special_mappings',
                'autoroute_admin',
                'autoroute_frontend',
                'tag_map:*',
                'api_output:*',
            ]);
        } catch (\Throwable $e) {
            return '清理失败: ' . $e->getMessage();
        }

        return $count > 0 ? "已清理 {$count} 个系统缓存" : '无系统缓存需要清理';
    }

    /**
     * 按 key 模式删除当前缓存驱动里的缓存键
     *
     * 修复：此前用 method_exists($handler, 'keys') 判断，而 Predis 的命令通过 __call
     * 魔术转发，method_exists 恒为 false → Redis 驱动下清理被静默跳过；
     * 且 Predis 客户端自带 prefix 处理器，keys($prefix . pattern) 会被再拼一次
     * 前缀导致匹配为空。现改用 is_callable 判定，并根据 Predis 是否自带前缀
     * 分别传 pattern。
     *
     * @param string[] $patterns 不含 prefix 的 key 模式（支持 * 通配）
     * @return int 实际删除的键数量
     */
    protected function deleteCacheByPatterns(array $patterns): int
    {
        $storeName = (string) config('cache.default');
        $prefix = (string) config('cache.stores.' . $storeName . '.prefix', 'rskycms:');

        $handler = Cache::store()->handler();
        // File 驱动 / AutoRedis 降级态 handler() 返回 null：当前没有 Redis 键可清
        if (!$handler || !is_callable([$handler, 'keys'])) {
            return 0;
        }

        // Predis 的 prefix 处理器会自动给 pattern 加前缀，不能再手工拼前缀；
        // 返回的 key 仍带前缀，stripPrefix 后交给 Cache::delete（由驱动加前缀删除）
        $useRawPattern = $handler instanceof \Predis\Client;

        $count = 0;
        foreach ($patterns as $pattern) {
            $keys = $handler->keys($useRawPattern ? $pattern : $prefix . $pattern);
            if ($keys instanceof \Traversable) {
                $keys = iterator_to_array($keys);
            }
            foreach ((array) $keys as $key) {
                $shortKey = $this->stripPrefix((string) $key, $prefix);
                if (!$this->isExcludedKey($shortKey)) {
                    Cache::delete($shortKey);
                    $count++;
                }
            }
        }

        return $count;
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
