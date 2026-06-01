<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 分页处理 Trait
 * 
 * 提供标准化的分页查询功能
 */
trait PaginatorTrait
{
    /**
     * 执行分页查询
     * 
     * @param \think\db\Query $query ThinkPHP 查询对象
     * @param int|null $page 页码
     * @param int|null $limit 每页条数
     * @return array 分页结果
     */
    protected function paginateQuery($query, ?int $page = null, ?int $limit = null): array
    {
        $page = $page ?? (int)request()->get('page', 1);
        $limit = $limit ?? (int)request()->get('limit', 10);
        $limit = min($limit, 100);
        $limit = max($limit, 1);
        $page = max($page, 1);
        
        $total = $query->count();
        $list = $query->page($page, $limit)->select();
        
        return ['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit];
    }

    /**
     * 执行带关系加载的分页查询
     * 
     * @param \think\Model $model 模型实例
     * @param array $with 需要预加载的关联列表
     * @param int|null $page 页码
     * @param int|null $limit 每页条数
     * @return array 分页结果
     */
    protected function paginateWith($model, array $with = [], ?int $page = null, ?int $limit = null): array
    {
        $query = $model->newQuery();
        foreach ($with as $relation) {
            $query->with($relation);
        }
        return $this->paginateQuery($query, $page, $limit);
    }
}
