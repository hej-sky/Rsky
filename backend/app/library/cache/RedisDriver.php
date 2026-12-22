<?php
declare(strict_types=1);

namespace app\library\cache;

use think\cache\driver\Redis as ThinkRedis;

/**
 * Redis 直连缓存驱动（在框架 Redis 驱动基础上修复 Predis 首次操作双前缀问题）
 *
 * 背景：think 的 Redis 驱动在使用 Predis 客户端时，
 *  - 首次操作会先用 $options['prefix'] 生成 key（getCacheKey），
 *  - 而第一次 handler() 后会把 prefix 移入 Predis 的 prefix 参数并把 $options['prefix'] 置空，
 * 导致「进程内第一次操作」的 key 被打上双前缀（rskycms:rskycms:xxx）读不到；
 * 若第一次操作是写入，该写入在后续读取时也会落空。
 *
 * 处理：构造时提前调用一次 handler() 完成 prefix 归一化。
 * Predis 客户端构造本身不发起实际连接（懒连接），开销可忽略。
 * 使用 phpredis 扩展时该问题不存在，提前调用 handler() 也无副作用。
 */
class RedisDriver extends ThinkRedis
{
    public function __construct(array $options = [])
    {
        parent::__construct($options);

        // 提前归一化 prefix（Predis 分支会在此把 prefix 迁入客户端参数）
        $this->handler();
    }
}