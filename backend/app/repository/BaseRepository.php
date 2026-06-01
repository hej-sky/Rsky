<?php
declare (strict_types = 1);

namespace app\repository;

use think\Model;
use think\db\Query;

/**
 * 基础数据仓储
 * 
 * 封装通用的数据访问操作，作为所有 Repository 的基类
 * Repository 层负责与数据库交互，Model 之上的一层抽象
 */
abstract class BaseRepository
{
    /**
     * 获取模型类名（子类必须实现）
     */
    abstract protected function model(): string;

    protected function modelInstance(): Model
    {
        $modelClass = $this->model();
        return new $modelClass();
    }

    /**
     * 根据主键查找记录
     */
    public function find($id, array $with = []): ?Model
    {
        $query = $this->modelInstance()::where($this->modelInstance()->getPk(), $id);
        foreach ($with as $relation) { $query->with($relation); }
        return $query->find();
    }

    /**
     * 根据条件查找单条记录
     */
    public function findOne(array $where, array $with = []): ?Model
    {
        $query = $this->modelInstance()::where($where);
        foreach ($with as $relation) { $query->with($relation); }
        return $query->find();
    }

    /**
     * 查询多条记录
     */
    public function findMany(array $where = [], array $orderBy = [], array $with = [])
    {
        $query = $this->modelInstance()::where($where);
        foreach ($with as $relation) { $query->with($relation); }
        foreach ($orderBy as $order) { $query->order($order[0], $order[1] ?? 'desc'); }
        return $query->select();
    }

    /**
     * 创建记录
     */
    public function create(array $data): Model
    {
        $modelClass = $this->model();
        return $modelClass::create($data);
    }

    /**
     * 更新记录
     */
    public function update($id, array $data): bool
    {
        $model = $this->find($id);
        if (!$model) return false;
        $model->save($data);
        return true;
    }

    /**
     * 删除记录
     */
    public function delete($id): bool
    {
        $model = $this->find($id);
        if (!$model) return false;
        $model->delete();
        return true;
    }

    /**
     * 批量删除
     */
    public function deleteMany(array $ids): int
    {
        $modelClass = $this->model();
        return $modelClass::destroy($ids);
    }

    /**
     * 获取查询构建器
     */
    public function query(): Query
    {
        return $this->modelInstance()::where([]);
    }

    /**
     * 统计记录数
     */
    public function count(array $where = []): int
    {
        return $this->modelInstance()::where($where)->count();
    }
}
