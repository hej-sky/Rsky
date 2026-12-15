<?php

namespace app\modules\content\backend\controller;

use app\modules\content\model\ApiOutputRule as ApiOutputRuleModel;
use app\controller\admin\BaseController;
use app\library\QueryHelper;
/**
 * API输出规则后台管理控制器
 * 提供规则的增删改查、状态切换、复制等管理功能
 */
class ApiOutputRuleController extends BaseController
{
    /**
     * 规则不存在时的提示信息
     * @var string
     */
    protected string $notFoundMessage = '规则不存在';

    /**
     * 规则列表
     * 支持分页、按名称/规则键搜索、按状态筛选
     * 排序方式：sort升序、id降序
     *
     * @return \think\response\Json
     */
    public function list()
    {
        // 获取分页参数，默认第1页，每页10条
        $page = (int)request()->get('page', 1);
        $limit = (int)request()->get('limit', 10);

        // 获取搜索关键词和状态筛选参数
        $keyword = request()->get('keyword', '');
        $status = request()->get('status', '');

        // 构建查询：按sort升序、id降序排列
        $query = ApiOutputRuleModel::order('sort', 'asc')
            ->order('id', 'desc');

        // 关键词搜索：同时匹配name和rule_key字段
        if ($keyword !== '') {
            // 转义SQL like通配符，防止特殊字符导致非预期查询
            $escapedKeyword = QueryHelper::escapeLike($keyword);
            $query = $query->where(function ($q) use ($escapedKeyword) {
                $q->where('name', 'like', '%' . $escapedKeyword . '%')
                  ->whereOr('rule_key', 'like', '%' . $escapedKeyword . '%');
            });
        }

        // 状态筛选：按status字段精确匹配
        if ($status !== '' && $status !== null) {
            $query = $query->where('status', $status);
        }

        // 执行分页查询
        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        // 返回分页数据
        return $this->success([
            'list'  => $list,
            'total' => $total,
            'page'  => $page,
            'limit' => $limit,
        ]);
    }

    /**
     * 规则详情
     * 根据ID查找规则，不存在时抛出404异常
     *
     * @param int $id 规则ID
     * @return \think\response\Json
     * @throws \think\exception\HttpException
     */
    public function detail($id)
    {
        // 根据ID查找规则，不存在则抛出404异常
        $rule = $this->findModelOrFail(ApiOutputRuleModel::class, $id, $this->notFoundMessage);

        return $this->success($rule);
    }

    /**
     * 创建规则
     * 接收规则参数并创建新规则，验证rule_key唯一性和格式
     * 创建成功后清除相关缓存
     *
     * @return \think\response\Json
     */
    public function add()
    {
        // 接收所有允许的字段参数
        $data = request()->only([
            'name',
            'rule_key',
            'table_name',
            'output_fields',
            'detail_fields',
            'filter_conditions',
            'order_rule',
            'page_size',
            'max_page_size',
            'allow_detail',
            'enable_cache',
            'cache_ttl',
            'status',
            'sort',
            'description',
        ]);

        // 验证必填字段：name
        if (empty($data['name'])) {
            return $this->error('规则名称不能为空');
        }

        // 验证必填字段：rule_key
        if (empty($data['rule_key'])) {
            return $this->error('规则标识不能为空');
        }

        // 验证rule_key格式：只允许英文、数字、中划线
        if (!preg_match('/^[a-zA-Z0-9\-]+$/', $data['rule_key'])) {
            return $this->error('规则标识只允许英文、数字和中划线');
        }

        // 验证rule_key唯一性：确保不会重复
        $exists = ApiOutputRuleModel::where('rule_key', $data['rule_key'])->find();
        if ($exists) {
            return $this->error('规则标识已存在');
        }

        // output_fields如果是数组则JSON编码存储
        if (isset($data['output_fields']) && is_array($data['output_fields'])) {
            $data['output_fields'] = json_encode($data['output_fields'], JSON_UNESCAPED_UNICODE);
        }

        // detail_fields如果是数组则JSON编码存储
        if (isset($data['detail_fields']) && is_array($data['detail_fields'])) {
            $data['detail_fields'] = json_encode($data['detail_fields'], JSON_UNESCAPED_UNICODE);
        }

        // filter_conditions如果是数组则JSON编码存储
        if (isset($data['filter_conditions']) && is_array($data['filter_conditions'])) {
            $data['filter_conditions'] = json_encode($data['filter_conditions'], JSON_UNESCAPED_UNICODE);
        }

        // 创建规则记录
        $rule = ApiOutputRuleModel::create($data);

        // 清除该规则标识对应的缓存
        ApiOutputRuleModel::clearRuleCache($data['rule_key']);

        return $this->success($rule, '创建成功');
    }

    /**
     * 更新规则
     * 接收规则参数并更新已有规则，不允许修改rule_key
     * 更新成功后清除相关缓存
     *
     * @param int $id 规则ID
     * @return \think\response\Json
     */
    public function edit($id)
    {
        // 根据ID查找规则，不存在则抛出404异常
        $rule = $this->findModelOrFail(ApiOutputRuleModel::class, $id, $this->notFoundMessage);

        // 接收所有允许更新的字段参数（均为可选）
        $data = request()->only([
            'name',
            'rule_key',
            'table_name',
            'output_fields',
            'detail_fields',
            'filter_conditions',
            'order_rule',
            'page_size',
            'max_page_size',
            'allow_detail',
            'enable_cache',
            'cache_ttl',
            'status',
            'sort',
            'description',
        ]);

        // 不允许修改rule_key，保持唯一性
        unset($data['rule_key']);

        // output_fields如果是数组则JSON编码存储
        if (isset($data['output_fields']) && is_array($data['output_fields'])) {
            $data['output_fields'] = json_encode($data['output_fields'], JSON_UNESCAPED_UNICODE);
        }

        // detail_fields如果是数组则JSON编码存储
        if (isset($data['detail_fields']) && is_array($data['detail_fields'])) {
            $data['detail_fields'] = json_encode($data['detail_fields'], JSON_UNESCAPED_UNICODE);
        }

        // filter_conditions如果是数组则JSON编码存储
        if (isset($data['filter_conditions']) && is_array($data['filter_conditions'])) {
            $data['filter_conditions'] = json_encode($data['filter_conditions'], JSON_UNESCAPED_UNICODE);
        }

        // 保存更新数据
        $rule->save($data);

        // 清除该规则标识对应的缓存
        ApiOutputRuleModel::clearRuleCache($rule->rule_key);

        return $this->success($rule, '更新成功');
    }

    /**
     * 删除规则
     * 根据ID删除规则，删除成功后清除相关缓存
     *
     * @param int $id 规则ID
     * @return \think\response\Json
     */
    public function delete($id)
    {
        // 根据ID查找规则，不存在则抛出404异常
        $rule = $this->findModelOrFail(ApiOutputRuleModel::class, $id, $this->notFoundMessage);

        // 保存rule_key用于清除缓存
        $ruleKey = $rule->rule_key;

        // 删除规则记录
        $rule->delete();

        // 清除该规则标识对应的缓存
        ApiOutputRuleModel::clearRuleCache($ruleKey);

        return $this->success(null, '删除成功');
    }

    /**
     * 切换规则状态
     * 将status字段在1和0之间切换，切换后清除相关缓存
     *
     * @param int $id 规则ID
     * @return \think\response\Json
     */
    public function toggleStatus($id)
    {
        // 根据ID查找规则，不存在则抛出404异常
        $rule = $this->findModelOrFail(ApiOutputRuleModel::class, $id, $this->notFoundMessage);

        // 切换状态：1变0，0变1
        $rule->status = $rule->status == 1 ? 0 : 1;

        // 保存状态变更
        $rule->save();

        // 清除该规则标识对应的缓存
        ApiOutputRuleModel::clearRuleCache($rule->rule_key);

        return $this->success($rule, '状态切换成功');
    }

    /**
     * 复制规则
     * 根据ID复制一条规则，新规则名称加"（副本）"后缀，
     * rule_key加"-copy"后缀，status默认设为0（禁用）
     *
     * @param int $id 规则ID
     * @return \think\response\Json
     */
    public function copy($id)
    {
        // 根据ID查找规则，不存在则抛出404异常
        $rule = $this->findModelOrFail(ApiOutputRuleModel::class, $id, $this->notFoundMessage);

        // 将原规则转为数组用于复制
        $data = $rule->toArray();

        // 移除主键ID，让数据库自动生成新ID
        unset($data['id']);

        // 新规则名称加"（副本）"后缀
        $data['name'] = $data['name'] . '（副本）';

        // 新规则rule_key加"-copy"后缀
        $data['rule_key'] = $data['rule_key'] . '-copy';

        // 新规则状态默认设为0（禁用）
        $data['status'] = 0;

        // 创建复制的新规则记录
        $newRule = ApiOutputRuleModel::create($data);

        return $this->success($newRule, '复制成功');
    }

    /**
     * 获取数据表字段列表
     * 接收table_name参数，调用模型方法获取字段名和类型信息
     *
     * @return \think\response\Json
     */
    public function getTableFields()
    {
        // 获取表名参数，默认为content
        $tableName = request()->get('table_name', 'content');

        // 调用模型方法获取字段列表
        $fields = ApiOutputRuleModel::getTableFields($tableName);

        return $this->success($fields);
    }
}
