<?php
declare (strict_types = 1);

namespace app\repository;

use app\modules\content\model\Content;
use app\library\QueryHelper;
use think\Collection;

/**
 * 内容数据仓储
 * 
 * 负责内容模块的所有数据库交互操作
 */
class ContentRepository extends BaseRepository
{
    protected function model(): string { return Content::class; }

    /**
     * 按分类查询内容
     */
    public function findByCategory(int $categoryId, int $status = 1): Collection
    {
        return $this->findMany(['catid' => $categoryId, 'status' => $status], [['listorder', 'asc'], ['id', 'desc']], ['category']);
    }

    /**
     * 关键词搜索内容
     */
    public function searchByKeyword(string $keyword, int $status = 1): Collection
    {
        $escapedKeyword = QueryHelper::escapeLike($keyword);
        return Content::where('status', $status)
            ->where(function ($query) use ($escapedKeyword) {
                $query->whereLike('title', "%{$escapedKeyword}%")->whereOr('subtitle', 'like', "%{$escapedKeyword}%");
            })
            ->order('listorder', 'asc')->order('id', 'desc')->select();
    }

    /**
     * 批量更新分类
     */
    public function batchMoveCategory(array $ids, int $categoryId): int
    {
        return Content::where('id', 'in', $ids)->update(['catid' => $categoryId]);
    }

    /**
     * 批量添加标记
     */
    public function batchAddFlag(array $ids, string $flag): int
    {
        $count = 0;
        foreach ($ids as $id) {
            $content = $this->find($id);
            if ($content) {
                $flags = array_filter(explode(',', $content->flag ?? ''));
                if (!in_array($flag, $flags)) {
                    $flags[] = $flag;
                    $content->flag = implode(',', $flags);
                    $content->save();
                    $count++;
                }
            }
        }
        return $count;
    }

    /**
     * 批量移除标记
     */
    public function batchRemoveFlag(array $ids, string $flag): int
    {
        $count = 0;
        foreach ($ids as $id) {
            $content = $this->find($id);
            if ($content) {
                $flags = array_filter(explode(',', $content->flag ?? ''));
                $flags = array_diff($flags, [$flag]);
                $content->flag = implode(',', $flags);
                $content->save();
                $count++;
            }
        }
        return $count;
    }
}
