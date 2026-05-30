<?php

namespace app\controller;

use app\BaseController as Base;
use think\facade\Request;

class BaseController extends Base
{
    protected function success($data = null, $message = 'success')
    {
        return json(['code' => 200, 'message' => $message, 'data' => $data]);
    }

    protected function error($message = 'error', $code = 400)
    {
        return json(['code' => $code, 'message' => $message, 'data' => null]);
    }

    protected function paginate($query, $page = 1, $limit = 10)
    {
        $total = $query->count();
        $list = $query->page($page, $limit)->select();
        return ['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit];
    }

    protected function getAdminId()
    {
        return Request::instance()->admin_id ?? 0;
    }

    protected function buildTree($data, $parentId = 0, $childrenKey = 'children')
    {
        $tree = [];
        foreach ($data as $item) {
            $currentParentId = $item['parent_id'] ?? ($item['parentid'] ?? 0);
            $currentId = $item['id'] ?? ($item['catid'] ?? 0);

            if ($currentParentId == $parentId) {
                $children = $this->buildTree($data, $currentId, $childrenKey);
                if ($children) {
                    $item[$childrenKey] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }

    protected function listQuery($modelClass, $conditions = [], $orderBy = [['id', 'desc']], $with = [])
    {
        $page = (int)Request::get('page', 1);
        $limit = (int)Request::get('limit', 10);

        $query = new $modelClass();

        if ($with) {
            foreach ($with as $relation) {
                $query = $query->with($relation);
            }
        }

        if ($orderBy) {
            foreach ($orderBy as $order) {
                $query = $query->order($order[0], $order[1] ?? 'desc');
            }
        }

        foreach ($conditions as $condition) {
            $field = $condition['field'];
            $type = $condition['type'] ?? 'exact';
            $param = Request::get($field);

            if ($param === null || $param === '' || (is_string($param) && trim($param) === '')) {
                continue;
            }

            if ($type === 'keyword') {
                $searchFields = $condition['search_fields'] ?? $field;
                $fields = explode('|', (string)$searchFields);
                $searchValue = (string)$param;
                if ($searchValue === '') {
                    continue;
                }
                $query = $query->where(function ($q) use ($fields, $searchValue) {
                    // 转义 SQL like 通配符，防止用户输入的特殊字符导致非预期查询结果
                    $escapedValue = str_replace(['%', '_'], ['\%', '\_'], $searchValue);
                    foreach ($fields as $i => $f) {
                        if ($i === 0) {
                            $q->where(trim($f), 'like', '%' . $escapedValue . '%');
                        } else {
                            $q->whereOr(trim($f), 'like', '%' . $escapedValue . '%');
                        }
                    }
                });
            } elseif ($type === 'like') {
                $escapedParam = str_replace(['%', '_'], ['\%', '\_'], (string)$param);
                $query = $query->where($field, 'like', '%' . $escapedParam . '%');
            } else {
                $query = $query->where($field, $param);
            }
        }

        return $this->paginate($query, $page, $limit);
    }

    protected function findModelOrFail($modelClass, $id, $notFoundMessage = '记录不存在', $with = [])
    {
        $modelInstance = new $modelClass();
        $pkField = $modelInstance->getPk() ?? 'id';
        
        $query = $modelClass::where($pkField, $id);
        if ($with) {
            $query->with($with);
        }
        $model = $query->find();
        if (!$model) {
            throw new \think\exception\HttpException(404, $notFoundMessage);
        }
        return $model;
    }
}
