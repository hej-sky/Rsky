<?php
declare(strict_types=1);

namespace app\library\cache;

use think\cache\Driver;
use think\cache\driver\File;
use think\cache\driver\Redis;
use Throwable;

/**
 * 智能缓存驱动：Redis 优先，故障时自动降级 File，恢复后自动切回
 *
 * 设计要点：
 * - 对应用完全透明：应用仍调用 Cache::get/set/...，无需感知底层驱动
 * - 健康探测带冷却期：Redis 失败后标记降级，冷却期内直接用 File，
 *   避免每次请求都去连已故障的 Redis 造成超时堆积；冷却期到后探测 Redis，
 *   成功则自动切回。
 * - 降级瞬间当前操作用 File 重试一次，保证本次读写不丢失。
 * - File 驱动使用独立前缀（rskycms_fallback:），与 Redis 数据隔离。
 *
 * 配置（config/cache.php 的 auto_redis store）：
 * - connect_timeout：探测/连接超时秒数（传给 Redis 驱动的 timeout）
 * - fallback_retry：降级冷却期秒数（默认 60），期间不再重试 Redis
 */
class AutoRedis extends Driver
{
    /** @var Redis|null */
    protected $redis = null;

    /** @var File|null */
    protected $file = null;

    /** Redis 是否处于降级状态 */
    protected bool $degraded = false;

    /** 降级开始时间戳（用于冷却期判断） */
    protected int $degradedAt = 0;

    /** 探测超时（秒） */
    protected int $connectTimeout = 2;

    /** 降级冷却期（秒） */
    protected int $retryCooldown = 60;

    /** 最近一次降级原因（便于日志/排错，避免静默失败） */
    protected string $lastError = '';

    public function __construct(array $options = [])
    {
        // 注意：驱动由容器 newInstanceArgs 实例化，勿调用 parent::__construct()
        $this->options = array_merge($this->options, $options);
        $this->connectTimeout = max(1, (int) ($options['connect_timeout'] ?? 2));
        $this->retryCooldown  = max(1, (int) ($options['fallback_retry'] ?? 60));

        // Redis 驱动配置：把探测超时映射为框架真实支持的 timeout 参数
        $redisOptions = $options;
        $redisOptions['timeout'] = $this->connectTimeout;
        // 移除框架不认识的参数，避免 Predis 收到非法选项
        unset($redisOptions['connect_timeout'], $redisOptions['fallback_retry'], $redisOptions['type']);

        $this->redis = new Redis($redisOptions);

        // 修复：使用 Predis 时，think 的 Redis 驱动首次操作会先用 $options['prefix'] 生成 key，
        // 而第一次 handler() 后会把 prefix 移入 Predis 的 prefix 参数并置空 $options['prefix']，
        // 导致“进程内第一次操作”的 key 被打上双前缀（rskycms:rskycms:xxx）而读不到。
        // 这里提前调用一次 handler() 完成 prefix 归一化（Predis 客户端构造不发起实际连接，开销可忽略）。
        try {
            $this->redis->handler();
        } catch (Throwable $e) {
            $this->markDegraded($e);
        }

        // 降级用的 File 驱动：独立前缀 + 独立目录，避免与正常 file store 混淆
        // 注意：File 驱动把 prefix 当作子目录名，不能含 ':'（Windows 下为非法字符，降级会写失败）
        $fileOptions = $options;
        $fileOptions['prefix'] = 'rskycms_fallback';
        $fileOptions['path']   = runtime_path() . 'cache' . DIRECTORY_SEPARATOR . 'fallback';
        unset($fileOptions['connect_timeout'], $fileOptions['fallback_retry'], $fileOptions['type']);
        // File 构造需要 App 注入，交给容器 make（按参数名 options 传入）
        $this->file = \think\Container::getInstance()->make(File::class, ['options' => $fileOptions]);
    }

    /**
     * 选择当前应使用的驱动。
     * 降级冷却期内直接用 File；冷却期到则探测 Redis，恢复则切回。
     */
    protected function driver(): Driver
    {
        if (!$this->degraded) {
            return $this->redis;
        }
        // 冷却期内不再重试
        if (time() - $this->degradedAt < $this->retryCooldown) {
            return $this->file;
        }
        // 冷却期到：探测 Redis 是否恢复
        try {
            $this->redis->handler()->ping();
            $this->degraded   = false;
            $this->lastError  = '';
            return $this->redis;
        } catch (Throwable $e) {
            $this->degradedAt = time();
            $this->lastError  = $e->getMessage();
            return $this->file;
        }
    }

    /**
     * 执行操作：主驱动失败时标记降级并用 File 重试一次。
     */
    protected function call(string $method, array $args = [], bool $retry = true)
    {
        $driver = $this->driver();
        try {
            return $driver->{$method}(...$args);
        } catch (Throwable $e) {
            // 只有 Redis 故障才降级；File 自身故障不再重试
            if ($driver === $this->redis) {
                $this->markDegraded($e);
                if ($retry) {
                    return $this->file->{$method}(...$args);
                }
            }
            throw $e;
        }
    }

    protected function markDegraded(Throwable $e): void
    {
        $this->degraded   = true;
        $this->degradedAt = time();
        $this->lastError  = $e->getMessage();
        // 记录一条 warning 日志，避免 Redis 故障完全静默（排错关键）
        try {
            \think\facade\Log::warning('[AutoRedis] Redis 不可用，已降级到 File 缓存: ' . $e->getMessage());
        } catch (Throwable $ignore) {
        }
    }

    public function has($name): bool
    {
        return (bool) $this->call('has', [$name]);
    }

    public function get($name, $default = null): mixed
    {
        return $this->call('get', [$name, $default]);
    }

    public function set($name, $value, $expire = null): bool
    {
        return (bool) $this->call('set', [$name, $value, $expire]);
    }

    public function delete($name): bool
    {
        return (bool) $this->call('delete', [$name]);
    }

    public function clear(): bool
    {
        return (bool) $this->call('clear');
    }

    public function inc($name, $step = 1)
    {
        return $this->call('inc', [$name, $step]);
    }

    public function dec($name, $step = 1)
    {
        return $this->call('dec', [$name, $step]);
    }

    public function clearTag($keys): void
    {
        $this->call('clearTag', [$keys]);
    }

    public function getTagItems(string $tag): array
    {
        return (array) $this->call('getTagItems', [$tag]);
    }

    public function handler()
    {
        return $this->driver()->handler();
    }

    /** 供诊断使用：当前是否处于降级状态 */
    public function isDegraded(): bool
    {
        return $this->degraded;
    }

    /** 供诊断使用：最近一次降级原因 */
    public function getLastError(): string
    {
        return $this->lastError;
    }
}
