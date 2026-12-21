<?php

namespace app\modules\customapi\backend\controller;

use app\modules\customapi\model\CustomApiRule as CustomApiRuleModel;
use app\controller\admin\BaseController;
use app\library\QueryHelper;
use think\facade\Request;

class CustomApiRuleController extends BaseController
{
    protected string $notFoundMessage = '接口规则不存在';

    public function list()
    {
        $page = (int)Request::get('page', 1);
        $limit = (int)Request::get('limit', 10);
        $keyword = Request::get('keyword', '');
        $status = Request::get('status', '');

        $query = CustomApiRuleModel::order('sort', 'asc')
            ->order('id', 'desc');

        if ($keyword !== '') {
            $escapedKeyword = QueryHelper::escapeLike($keyword);
            $query = $query->where(function ($q) use ($escapedKeyword) {
                $q->where('name', 'like', '%' . $escapedKeyword . '%')
                  ->whereOr('rule_key', 'like', '%' . $escapedKeyword . '%');
            });
        }

        if ($status !== '' && $status !== null) {
            $query = $query->where('status', $status);
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        return $this->success([
            'list'  => $list,
            'total' => $total,
            'page'  => $page,
            'limit' => $limit,
        ]);
    }

    public function detail($id)
    {
        $rule = $this->findModelOrFail(CustomApiRuleModel::class, $id, $this->notFoundMessage);
        return $this->success($rule);
    }

    public function add()
    {
        $data = Request::only([
            'name',
            'rule_key',
            'sql_template',
            'cache_enabled',
            'cache_ttl',
            'max_rows',
            'status',
            'sort',
            'description',
        ]);

        if (empty($data['name'])) {
            return $this->error('接口名称不能为空');
        }

        if (empty($data['rule_key'])) {
            return $this->error('接口标识不能为空');
        }

        if (!preg_match('/^[a-zA-Z0-9\-]+$/', $data['rule_key'])) {
            return $this->error('接口标识只允许英文、数字和中划线');
        }

        $exists = CustomApiRuleModel::where('rule_key', $data['rule_key'])->find();
        if ($exists) {
            return $this->error('接口标识已存在');
        }

        if (empty($data['sql_template'])) {
            return $this->error('SQL模板不能为空');
        }

        $validation = CustomApiRuleModel::validateSql($data['sql_template']);
        if (!$validation['valid']) {
            return $this->error('SQL安全校验失败: ' . $validation['message']);
        }

        if (!isset($data['max_rows']) || $data['max_rows'] <= 0) {
            $data['max_rows'] = 1000;
        }
        if ($data['max_rows'] > 5000) {
            $data['max_rows'] = 5000;
        }

        $rule = CustomApiRuleModel::create($data);

        CustomApiRuleModel::clearRuleCache($data['rule_key']);

        return $this->success($rule, '创建成功');
    }

    public function edit($id)
    {
        $rule = $this->findModelOrFail(CustomApiRuleModel::class, $id, $this->notFoundMessage);

        $data = Request::only([
            'name',
            'rule_key',
            'sql_template',
            'cache_enabled',
            'cache_ttl',
            'max_rows',
            'status',
            'sort',
            'description',
        ]);

        unset($data['rule_key']);

        if (isset($data['sql_template']) && !empty($data['sql_template'])) {
            $validation = CustomApiRuleModel::validateSql($data['sql_template']);
            if (!$validation['valid']) {
                return $this->error('SQL安全校验失败: ' . $validation['message']);
            }
        }

        if (isset($data['max_rows'])) {
            if ($data['max_rows'] <= 0) {
                $data['max_rows'] = 1000;
            }
            if ($data['max_rows'] > 5000) {
                $data['max_rows'] = 5000;
            }
        }

        $rule->save($data);

        CustomApiRuleModel::clearRuleCache($rule->rule_key);

        return $this->success($rule, '更新成功');
    }

    public function delete($id)
    {
        $rule = $this->findModelOrFail(CustomApiRuleModel::class, $id, $this->notFoundMessage);
        $ruleKey = $rule->rule_key;
        $rule->delete();
        CustomApiRuleModel::clearRuleCache($ruleKey);

        return $this->success(null, '删除成功');
    }

    public function toggleStatus($id)
    {
        $rule = $this->findModelOrFail(CustomApiRuleModel::class, $id, $this->notFoundMessage);
        $rule->status = $rule->status == 1 ? 0 : 1;
        $rule->save();
        CustomApiRuleModel::clearRuleCache($rule->rule_key);

        return $this->success($rule, '状态切换成功');
    }

    public function copy($id)
    {
        $rule = $this->findModelOrFail(CustomApiRuleModel::class, $id, $this->notFoundMessage);
        $data = $rule->toArray();
        unset($data['id']);
        $data['name'] = $data['name'] . '（副本）';

        // 修复（2026-12-21）：原实现固定拼 '-copy'，重复复制同一规则会撞 rule_key 唯一索引报错；
        // 这里循环递增后缀直到找到未占用的 rule_key。
        $baseKey = $data['rule_key'];
        $newKey = $baseKey . '-copy';
        $seq = 2;
        while (CustomApiRuleModel::where('rule_key', $newKey)->find()) {
            $newKey = $baseKey . '-copy' . $seq;
            $seq++;
            if ($seq > 100) {
                $newKey = $baseKey . '-copy' . uniqid();
                break;
            }
        }
        $data['rule_key'] = $newKey;
        $data['status'] = 0;

        $newRule = CustomApiRuleModel::create($data);

        return $this->success($newRule, '复制成功');
    }

    public function testSql()
    {
        // 从 POST 请求体获取参数（前端发送的是 POST 请求）
        $sql = Request::post('sql_template', '');
        if (empty($sql)) {
            // 兼容 GET 参数（向后兼容）
            $sql = Request::get('sql', '');
        }
        if (empty($sql)) {
            return $this->error('SQL语句不能为空');
        }

        $validation = CustomApiRuleModel::validateSql($sql);
        if (!$validation['valid']) {
            return $this->error('SQL安全校验失败: ' . $validation['message']);
        }

        // 获取额外参数用于 SQL 模板绑定
        $requestParams = Request::except(['s', 'sql', 'sql_template']);
        $buildResult = CustomApiRuleModel::buildBoundSql($sql, $requestParams);
        if (!$buildResult['success']) {
            return $this->error($buildResult['message']);
        }

        $result = CustomApiRuleModel::executeSql($buildResult['sql'], $buildResult['bindings'], 10);

        if (!$result['success']) {
            return $this->error($result['message'] ?? 'SQL执行失败');
        }

        return $this->success([
            'data' => $result['data'],
            'total' => $result['total'],
            'test_limit' => 10,
        ]);
    }

    public function getTableList()
    {
        $tables = CustomApiRuleModel::getTableList();
        return $this->success($tables);
    }

    public function getTableFields()
    {
        $tableName = Request::get('table_name', '');
        if (empty($tableName)) {
            return $this->error('表名不能为空');
        }

        $fields = CustomApiRuleModel::getTableFields($tableName);
        return $this->success($fields);
    }
}
