<?php
declare (strict_types = 1);

namespace app\repository;

use app\model\Module;

/**
 * 模块数据仓储
 */
class ModuleRepository extends BaseRepository
{
    protected function model(): string { return Module::class; }

    /**
     * 根据模块代码查找
     */
    public function findByCode(string $code): ?Module
    {
        return $this->findOne(['code' => $code]);
    }

    /**
     * 获取所有已安装的模块
     */
    public function getInstalledModules()
    {
        return $this->findMany(['is_installed' => 1], [['sort', 'asc']]);
    }

    /**
     * 获取所有模块代码列表
     */
    public function getAllCodes(): array { return Module::column('code'); }
}
