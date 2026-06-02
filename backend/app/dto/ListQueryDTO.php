<?php
declare (strict_types = 1);

namespace app\dto;

use think\Request;

/**
 * 列表查询数据传输对象
 * 
 * 封装列表查询的所有参数，包括分页、筛选、排序等
 */
class ListQueryDTO
{
    public int $page;
    public int $limit;
    public array $filters;
    public array $orderBy;
    public array $with;
    public ?string $keyword;

    /**
     * 从 ThinkPHP Request 对象构建 DTO
     */
    public static function fromRequest(?Request $request = null): self
    {
        $request = $request ?? request();
        $dto = new self();
        $dto->page = max(1, (int)$request->get('page', 1));
        $dto->limit = max(1, min(100, (int)$request->get('limit', 10)));
        $dto->keyword = trim((string)$request->get('keyword', '')) ?: null;
        
        $sortParam = $request->get('sort', '');
        if ($sortParam) {
            $parts = explode(',', $sortParam);
            $dto->orderBy = [['field' => trim($parts[0]), 'direction' => isset($parts[1]) ? strtolower(trim($parts[1])) : 'desc']];
        } else {
            $dto->orderBy = [];
        }
        
        $withParam = $request->get('with', '');
        $dto->with = $withParam ? array_map('trim', explode(',', $withParam)) : [];
        $dto->filters = [];
        
        $allParams = $request->get();
        $excludeKeys = ['page', 'limit', 'keyword', 'sort', 'with'];
        foreach ($allParams as $key => $value) {
            if (in_array($key, $excludeKeys) || $value === null || $value === '') continue;
            $dto->filters[] = ['field' => $key, 'value' => $value];
        }
        return $dto;
    }

    public static function make(int $page = 1, int $limit = 10, array $filters = [], array $orderBy = [], array $with = [], ?string $keyword = null): self
    {
        $dto = new self();
        $dto->page = $page;
        $dto->limit = $limit;
        $dto->filters = $filters;
        $dto->orderBy = $orderBy;
        $dto->with = $with;
        $dto->keyword = $keyword;
        return $dto;
    }
}
