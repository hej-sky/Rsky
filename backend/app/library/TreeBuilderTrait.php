<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 树形结构构建 Trait
 * 
 * 提供通用的树形数据构建方法，适用于菜单、栏目等无限级分类场景
 */
trait TreeBuilderTrait
{
    /**
     * 构建树形结构
     * 
     * 将扁平数组转换为树形嵌套结构
     * 
     * @param array $data 扁平数据数组
     * @param int $parentId 根节点父级 ID
     * @param string $childrenKey 子级字段名
     * @param string $parentKey 父级 ID 字段名
     * @param string $idKey 主键字段名
     * @param array $ancestors 当前递归路径上的祖先 ID，用于阻断 parent_id 成环导致的无限递归
     * @return array 树形结构数组
     */
    protected function buildTree(
        array $data,
        int $parentId = 0,
        string $childrenKey = 'children',
        string $parentKey = 'parent_id',
        string $idKey = 'id',
        array $ancestors = []
    ): array {
        $tree = [];
        foreach ($data as $item) {
            $currentParentId = $item[$parentKey] ?? ($item['parentid'] ?? 0);
            $currentId = $item[$idKey] ?? ($item['catid'] ?? 0);

            if ($currentParentId == $parentId) {
                // 数据存在环（如 A->B->A）时跳过已出现在祖先链中的节点，避免栈溢出/内存耗尽
                if (in_array((int)$currentId, $ancestors, true)) {
                    continue;
                }
                $children = $this->buildTree(
                    $data,
                    (int)$currentId,
                    $childrenKey,
                    $parentKey,
                    $idKey,
                    [...$ancestors, (int)$currentId]
                );
                if ($children) {
                    $item[$childrenKey] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }

    /**
     * 将树形结构展平为列表
     * 
     * @param array $tree 树形结构数组
     * @param string $childrenKey 子级字段名
     * @param string $nameField 名称字段
     * @param int $level 当前层级
     * @return array 展平后的数组
     */
    protected function flattenTree(
        array $tree,
        string $childrenKey = 'children',
        string $nameField = 'name',
        int $level = 0
    ): array {
        $result = [];
        foreach ($tree as $item) {
            $item['level'] = $level;
            $item['indent'] = str_repeat('  ', $level);
            $item['name_with_indent'] = $item['indent'] . ($item[$nameField] ?? '');
            $result[] = $item;
            if (isset($item[$childrenKey]) && is_array($item[$childrenKey])) {
                $result = array_merge($result, $this->flattenTree($item[$childrenKey], $childrenKey, $nameField, $level + 1));
            }
        }
        return $result;
    }
}
