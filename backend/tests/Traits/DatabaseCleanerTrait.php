<?php

namespace app\tests\Traits;

use think\facade\Db;

/**
 * 数据库测试辅助 Trait
 *
 * 用于在测试前准备数据，测试后自动清理测试数据，保证测试环境干净。
 * 注意：单元测试不应依赖真实数据库，此 Trait 主要用于 Feature 集成测试。
 */
trait DatabaseCleanerTrait
{
    /**
     * 需要清理的测试数据表及条件
     */
    protected array $cleanTables = [];

    /**
     * 插入测试记录（自动清理）
     */
    protected function insertCleanTestRecord(string $table, array $data): void
    {
        $data['create_time'] = date('Y-m-d H:i:s');
        $data['update_time'] = date('Y-m-d H:i:s');
        Db::name($table)->insert($data);
        $this->cleanTables[] = ['table' => $table, 'data' => $data];
    }

    /**
     * 测试后清理
     *
     * 在 tearDown 中调用此方法
     */
    protected function cleanTestDatabase(): void
    {
        foreach ($this->cleanTables as $item) {
            try {
                // 根据插入的条件删除（通过 create_time 和 openid 匹配）
                if (isset($item['data']['openid'])) {
                    Db::name($item['table'])->where('openid', $item['data']['openid'])->delete();
                }
            } catch (\Exception $e) {
                // 忽略清理错误，不影响测试结果
            }
        }
        $this->cleanTables = [];
    }
}
