<?php

namespace app\modules\content\backend\controller;

use app\modules\content\model\ApiOutputRule;
use app\modules\content\model\Content as ContentModel;
use app\modules\content\model\Category as CategoryModel;
use app\controller\index\BaseController;
use think\facade\Cache;

/**
 * 前台API输出控制器
 *
 * 提供前台公开API接口，根据配置规则输出数据。
 * 支持列表查询和详情查询，支持字段白名单/黑名单模式、
 * 动态参数替换、关联数据加载、缓存等功能。
 */
class ApiOutputController extends BaseController
{
    /**
     * 统一输出接口
     * 路由：GET /api/content/output/{rule_key}
     *
     * 根据 rule_key 查找启用的规则，判断是详情查询还是列表查询，
     * 然后分别调用对应的处理方法。
     *
     * @param string $ruleKey 规则标识键
     * @return \think\response\Json
     */
    public function output($ruleKey)
    {
        // 参数校验：rule_key不能为空
        if (empty($ruleKey)) {
            return $this->error('规则标识不能为空');
        }

        // 根据rule_key查找启用的规则
        $rule = ApiOutputRule::getRuleByKey($ruleKey);
        if (empty($rule)) {
            return $this->error('未找到对应的输出规则或规则已禁用');
        }

        // 判断是否为详情查询（请求中包含id参数）
        $id = request()->param('id');
        if (!empty($id)) {
            // 详情查询
            return $this->detailOutput($rule);
        }

        // 列表查询
        return $this->listOutput($rule);
    }

    /**
     * 列表查询
     *
     * 根据规则配置执行列表数据查询，支持：
     * - 字段白名单/黑名单过滤
     * - 动态参数替换过滤条件
     * - 排序规则
     * - 分页查询
     * - 关联数据加载
     * - 缓存机制
     *
     * @param array $rule 输出规则配置数组
     * @return \think\response\Json
     */
    protected function listOutput($rule)
    {
        // 获取表名对应的模型类
        $modelClass = $this->getTableModel($rule['table_name'] ?? '');
        if ($modelClass === null) {
            return $this->error('不支持的表类型：' . ($rule['table_name'] ?? ''));
        }

        // 解析output_fields配置
        $fieldsConfig = ApiOutputRule::parseOutputFields($rule['output_fields'] ?? null);

        // 解析filter_conditions配置
        $filterConditions = ApiOutputRule::parseFilterConditions($rule['filter_conditions'] ?? null);

        // 获取分页参数
        $page = max(1, (int) request()->param('page', 1));
        // 默认每页条数取规则配置的 page_size（未配置时 10）
        $limit = (int) request()->param('limit', $rule['page_size'] ?? 10);

        // 限制每页最大条数，防止恶意请求大量数据
        $maxPageSize = (int) ($rule['max_page_size'] ?? 100);
        if ($maxPageSize <= 0) {
            $maxPageSize = 100;
        }
        if ($limit <= 0) {
            $limit = 10;
        }
        if ($limit > $maxPageSize) {
            $limit = $maxPageSize;
        }

        // 如果启用缓存，尝试从缓存获取数据
        // 修正（2026-12-21）：表字段为 enable_cache / order_rule，原代码读的是
        // cache_enabled / sort_rules（不存在）——导致缓存永远不生效、排序规则永远不应用。
        // 保留旧键名兼容万一的旧数据。
        $cacheEnabled = !empty($rule['enable_cache'] ?? $rule['cache_enabled'] ?? false);
        $cacheTtl = (int) ($rule['cache_ttl'] ?? 3600);
        if ($cacheEnabled) {
            // 构建缓存key，包含规则标识和请求参数
            $cacheKey = $this->buildListCacheKey($rule['rule_key'], $filterConditions);
            $cachedData = Cache::get($cacheKey);
            if ($cachedData !== null) {
                return $this->success($cachedData);
            }
        }

        // 构建查询条件
        $model = new $modelClass();
        $query = $this->buildQuery($model, $filterConditions);

        // 应用排序规则
        $sortRules = $rule['order_rule'] ?? ($rule['sort_rules'] ?? '');
        if (!empty($sortRules)) {
            $query = $this->applySortRules($query, $sortRules);
        }

        // 执行分页查询
        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        // 处理关联数据配置
        $relations = [];
        if (!empty($rule['relations'])) {
            $relations = json_decode($rule['relations'], true);
            if (!is_array($relations)) {
                $relations = [];
            }
        }

        // 按字段配置格式化输出数据
        $formattedList = [];
        foreach ($list as $item) {
            $formattedItem = $this->formatItem($item->toArray(), $fieldsConfig, $rule);

            // 处理关联数据
            if (!empty($relations)) {
                $formattedItem = $this->processRelations($item, $formattedItem, $relations);
            }

            $formattedList[] = $formattedItem;
        }

        // 构建返回数据
        $data = [
            'list'  => $formattedList,
            'total' => $total,
            'page'  => $page,
            'limit' => $limit,
        ];

        // 如果启用缓存，写入缓存
        if ($cacheEnabled) {
            Cache::set($cacheKey, $data, $cacheTtl);
        }

        return $this->success($data);
    }

    /**
     * 详情查询
     *
     * 根据规则配置执行单条数据查询，支持：
     * - 详情字段配置（detail_fields优先于output_fields）
     * - 临时字段指定（fields参数）
     * - 关联数据加载
     *
     * @param array $rule 输出规则配置数组
     * @return \think\response\Json
     */
    protected function detailOutput($rule)
    {
        // 检查是否允许详情查询
        if (empty($rule['allow_detail'])) {
            return $this->error('当前规则不允许详情查询');
        }

        // 获取id参数
        $id = request()->param('id');
        if (empty($id)) {
            return $this->error('详情查询必须提供id参数');
        }

        // 对id进行安全校验，只允许正整数
        if (!is_numeric($id) || intval($id) <= 0) {
            return $this->error('id参数格式不正确');
        }
        $id = intval($id);

        // 获取表名对应的模型类
        $modelClass = $this->getTableModel($rule['table_name'] ?? '');
        if ($modelClass === null) {
            return $this->error('不支持的表类型：' . ($rule['table_name'] ?? ''));
        }

        // 判断fields参数，决定使用哪些字段配置
        $fieldsParam = request()->param('fields', '');
        $fieldsConfig = [];

        if (empty($fieldsParam)) {
            // 不传fields：优先使用detail_fields，没有则使用output_fields
            $detailFields = $rule['detail_fields'] ?? null;
            if (!empty($detailFields)) {
                $fieldsConfig = ApiOutputRule::parseOutputFields($detailFields);
            } else {
                $fieldsConfig = ApiOutputRule::parseOutputFields($rule['output_fields'] ?? null);
            }
        } elseif ($fieldsParam === '*') {
            // fields=*：使用detail_fields或output_fields（同上逻辑）
            $detailFields = $rule['detail_fields'] ?? null;
            if (!empty($detailFields)) {
                $fieldsConfig = ApiOutputRule::parseOutputFields($detailFields);
            } else {
                $fieldsConfig = ApiOutputRule::parseOutputFields($rule['output_fields'] ?? null);
            }
        } else {
            // fields=field1,field2：临时构建白名单，只输出指定字段
            $specifiedFields = explode(',', $fieldsParam);
            $fieldsConfig = [];
            foreach ($specifiedFields as $field) {
                $field = trim($field);
                if (!empty($field)) {
                    $fieldsConfig[] = [
                        'name' => $field,
                        'alias' => '',
                        'type' => 'string',
                    ];
                }
            }
        }

        // 根据ID查询单条数据
        $item = $modelClass::find($id);
        if (empty($item)) {
            return $this->error('数据不存在');
        }

        // 按字段配置格式化输出
        $formattedItem = $this->formatItem($item->toArray(), $fieldsConfig, $rule);

        // 处理关联数据
        $relations = [];
        if (!empty($rule['relations'])) {
            $relations = json_decode($rule['relations'], true);
            if (!is_array($relations)) {
                $relations = [];
            }
        }
        if (!empty($relations)) {
            $formattedItem = $this->processRelations($item, $formattedItem, $relations);
        }

        return $this->success($formattedItem);
    }

    /**
     * 构建查询条件
     *
     * 解析filter_conditions JSON配置，支持以下查询方式：
     * - 固定条件：{"status": 1}
     * - 动态参数：{"catid": "{{catid}}"} 从请求参数获取值
     * - LIKE查询：{"flag": {"like": "%{{flag}}%"}}
     * - IN查询：{"catid": {"in": "1,2,3"}}
     *
     * 对动态参数进行类型校验和SQL注入防护。
     *
     * @param object $model 模型实例
     * @param array $filterConditions 过滤条件数组
     * @return object 查询构建器实例
     */
    protected function buildQuery($model, $filterConditions)
    {
        $query = $model->newQuery();

        // 遍历过滤条件，逐个应用到查询中
        foreach ($filterConditions as $field => $condition) {
            // 字段名安全校验：只允许字母、数字、下划线
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $field)) {
                continue;
            }

            if (is_array($condition)) {
                // 数组形式的条件，支持 like / in 等操作符
                if (isset($condition['like'])) {
                    // LIKE查询：替换动态参数后进行模糊匹配
                    $likeValue = $this->replaceDynamicParams($condition['like']);
                    if ($likeValue !== null && $likeValue !== '') {
                        // 转义SQL like通配符，防止用户输入的特殊字符导致非预期查询结果
                        $escapedValue = str_replace(['%', '_'], ['\%', '\_'], $likeValue);
                        $query = $query->where($field, 'like', $escapedValue);
                    }
                } elseif (isset($condition['in'])) {
                    // IN查询：支持逗号分隔的值列表
                    $inValue = $this->replaceDynamicParams($condition['in']);
                    if ($inValue !== null && $inValue !== '') {
                        // 解析IN值列表
                        $inValues = $this->parseInValues($inValue);
                        if (!empty($inValues)) {
                            $query = $query->where($field, 'in', $inValues);
                        }
                    }
                } elseif (isset($condition['between'])) {
                    // BETWEEN查询：支持范围查询
                    $betweenValue = $this->replaceDynamicParams($condition['between']);
                    if ($betweenValue !== null && $betweenValue !== '') {
                        $betweenParts = explode(',', $betweenValue);
                        if (count($betweenParts) === 2) {
                            $query = $query->whereBetween($field, [trim($betweenParts[0]), trim($betweenParts[1])]);
                        }
                    }
                } elseif (isset($condition['gt'])) {
                    // 大于查询
                    $gtValue = $this->replaceDynamicParams($condition['gt']);
                    if ($gtValue !== null && $this->isSafeValue($gtValue)) {
                        $query = $query->where($field, '>', $gtValue);
                    }
                } elseif (isset($condition['lt'])) {
                    // 小于查询
                    $ltValue = $this->replaceDynamicParams($condition['lt']);
                    if ($ltValue !== null && $this->isSafeValue($ltValue)) {
                        $query = $query->where($field, '<', $ltValue);
                    }
                } elseif (isset($condition['gte'])) {
                    // 大于等于查询
                    $gteValue = $this->replaceDynamicParams($condition['gte']);
                    if ($gteValue !== null && $this->isSafeValue($gteValue)) {
                        $query = $query->where($field, '>=', $gteValue);
                    }
                } elseif (isset($condition['lte'])) {
                    // 小于等于查询
                    $lteValue = $this->replaceDynamicParams($condition['lte']);
                    if ($lteValue !== null && $this->isSafeValue($lteValue)) {
                        $query = $query->where($field, '<=', $lteValue);
                    }
                }
            } else {
                // 固定值条件或动态参数条件
                $value = $this->replaceDynamicParams($condition);

                // 如果动态参数未提供（替换后为原始占位符格式），跳过此条件
                if ($value === null || $value === '') {
                    continue;
                }

                // 安全校验
                if ($this->isSafeValue($value)) {
                    $query = $query->where($field, $value);
                }
            }
        }

        return $query;
    }

    /**
     * 格式化单条数据
     *
     * 根据字段配置的白名单/黑名单模式过滤字段，
     * 应用字段别名、类型转换和格式化。
     *
     * @param array $item 原始数据数组
     * @param array $fieldsConfig 字段配置数组
     * @param array $rule 输出规则配置（用于获取field_mode等）
     * @return array 格式化后的数据数组
     */
    protected function formatItem($item, $fieldsConfig, $rule = [])
    {
        // 获取字段模式：whitelist（白名单）或blacklist（黑名单）
        $fieldMode = $rule['field_mode'] ?? 'whitelist';

        if ($fieldMode === 'blacklist') {
            // 黑名单模式：排除配置的字段，输出其余字段
            return $this->formatItemBlacklist($item, $fieldsConfig);
        }

        // 白名单模式（默认）：只输出配置的字段，支持别名映射
        return $this->formatItemWhitelist($item, $fieldsConfig);
    }

    /**
     * 获取表对应的模型类
     *
     * 根据表名映射到对应的模型类，目前支持：
     * - content -> ContentModel
     * - category -> CategoryModel
     *
     * @param string $tableName 数据表名称
     * @return string|null 模型类全限定名，不支持的表返回null
     */
    protected function getTableModel($tableName)
    {
        // 表名与模型类的映射关系
        $modelMap = [
            'content'  => ContentModel::class,
            'category' => CategoryModel::class,
        ];

        // 查找并返回对应的模型类
        return $modelMap[$tableName] ?? null;
    }

    /**
     * 替换动态参数
     *
     * 将 {{param}} 格式的占位符替换为请求参数值。
     * 例如：{"catid": "{{catid}}"} 中的 {{catid}} 会被替换为请求中catid参数的值。
     *
     * @param string $value 包含动态参数占位符的字符串
     * @return string|null 替换后的字符串，如果动态参数未提供则返回null
     */
    protected function replaceDynamicParams($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        // 使用正则匹配所有 {{param}} 格式的占位符
        $result = preg_replace_callback('/\{\{(\w+)\}\}/', function ($matches) {
            $paramName = $matches[1];
            // 从请求参数中获取对应的值
            $paramValue = request()->param($paramName, '');
            return $paramValue;
        }, $value);

        // 如果替换后结果为空字符串，说明动态参数未提供
        if ($result === '') {
            return null;
        }

        return $result;
    }

    /**
     * 白名单模式格式化
     *
     * 只输出配置的字段，支持别名映射和字段类型格式化。
     *
     * @param array $item 原始数据数组
     * @param array $fieldsConfig 字段配置数组
     * @return array 格式化后的数据数组
     */
    protected function formatItemWhitelist($item, $fieldsConfig)
    {
        // 如果字段配置为空，返回原始数据
        if (empty($fieldsConfig)) {
            return $item;
        }

        $result = [];

        foreach ($fieldsConfig as $fieldConfig) {
            // 字段配置可能是字符串（简单字段名）或数组（含别名、类型等配置）
            if (is_string($fieldConfig)) {
                // 简单字符串格式：直接作为字段名
                $fieldName = $fieldConfig;
                $alias = '';
                $typeConfig = [];
            } elseif (is_array($fieldConfig)) {
                // 数组格式：包含name、alias、type等配置
                $fieldName = $fieldConfig['name'] ?? '';
                $alias = $fieldConfig['alias'] ?? '';
                $typeConfig = $fieldConfig;
            } else {
                continue;
            }

            // 跳过空字段名
            if (empty($fieldName)) {
                continue;
            }

            // 获取原始字段值
            $value = $item[$fieldName] ?? null;

            // 应用字段类型格式化
            if (!empty($typeConfig)) {
                $value = ApiOutputRule::formatFieldValue($value, $typeConfig);
            }

            // 确定输出键名：有别名则使用别名，否则使用原始字段名
            $outputKey = !empty($alias) ? $alias : $fieldName;
            $result[$outputKey] = $value;
        }

        return $result;
    }

    /**
     * 黑名单模式格式化
     *
     * 排除配置的字段，输出其余所有字段。
     *
     * @param array $item 原始数据数组
     * @param array $fieldsConfig 字段配置数组（黑名单中的字段）
     * @return array 格式化后的数据数组
     */
    protected function formatItemBlacklist($item, $fieldsConfig)
    {
        // 构建黑名单字段集合
        $blacklistFields = [];
        foreach ($fieldsConfig as $fieldConfig) {
            if (is_string($fieldConfig)) {
                $blacklistFields[] = $fieldConfig;
            } elseif (is_array($fieldConfig) && !empty($fieldConfig['name'])) {
                $blacklistFields[] = $fieldConfig['name'];
            }
        }

        // 过滤掉黑名单中的字段
        $result = [];
        foreach ($item as $key => $value) {
            if (!in_array($key, $blacklistFields, true)) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * 处理关联数据
     *
     * 根据规则配置的relations加载关联模型数据并附加到输出中。
     *
     * @param object $model 模型实例（用于获取关联数据）
     * @param array $formattedItem 已格式化的数据数组
     * @param array $relations 关联配置数组
     * @return array 附加关联数据后的数组
     */
    protected function processRelations($model, $formattedItem, $relations)
    {
        foreach ($relations as $relationName => $relationConfig) {
            // 关联名必须是字符串
            if (!is_string($relationName)) {
                continue;
            }

            try {
                // 检查模型是否定义了该关联方法
                if (!method_exists($model, $relationName)) {
                    continue;
                }

                // 获取关联数据
                $relationData = $model->$relationName;

                // 根据关联类型处理数据
                if ($relationData instanceof \think\model\Collection) {
                    // 一对多关联：转换为数组
                    $formattedItem[$relationName] = $relationData->toArray();
                } elseif ($relationData instanceof \think\Model) {
                    // 一对一/从属关联：转换为数组
                    $formattedItem[$relationName] = $relationData->toArray();
                } elseif (is_null($relationData)) {
                    // 关联数据为空
                    $formattedItem[$relationName] = null;
                } else {
                    // 其他类型直接赋值
                    $formattedItem[$relationName] = $relationData;
                }

                // 如果关联配置中指定了字段过滤，对关联数据也进行字段过滤
                if (is_array($relationConfig) && !empty($relationConfig['fields'])) {
                    $relationFields = $relationConfig['fields'];
                    $fieldMode = $relationConfig['field_mode'] ?? 'whitelist';

                    if (isset($formattedItem[$relationName]) && is_array($formattedItem[$relationName])) {
                        // 判断是一对多（列表）还是一对一（单条）
                        if ($this->isAssocArray($formattedItem[$relationName])) {
                            // 单条关联数据
                            $formattedItem[$relationName] = $this->filterRelationFields(
                                $formattedItem[$relationName],
                                $relationFields,
                                $fieldMode
                            );
                        } else {
                            // 列表关联数据
                            foreach ($formattedItem[$relationName] as $idx => $relItem) {
                                if (is_array($relItem)) {
                                    $formattedItem[$relationName][$idx] = $this->filterRelationFields(
                                        $relItem,
                                        $relationFields,
                                        $fieldMode
                                    );
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // 关联数据加载失败时，记录错误但不中断输出
                $formattedItem[$relationName] = null;
            }
        }

        return $formattedItem;
    }

    /**
     * 过滤关联数据的字段
     *
     * @param array $data 关联数据数组
     * @param array $fields 字段配置
     * @param string $fieldMode 字段模式（whitelist/blacklist）
     * @return array 过滤后的数据数组
     */
    protected function filterRelationFields($data, $fields, $fieldMode = 'whitelist')
    {
        if ($fieldMode === 'blacklist') {
            // 黑名单模式：排除指定字段
            foreach ($fields as $field) {
                $fieldName = is_array($field) ? ($field['name'] ?? '') : $field;
                if (!empty($fieldName) && isset($data[$fieldName])) {
                    unset($data[$fieldName]);
                }
            }
            return $data;
        }

        // 白名单模式：只保留指定字段
        $result = [];
        foreach ($fields as $field) {
            if (is_string($field)) {
                // 简单字符串格式
                if (isset($data[$field])) {
                    $result[$field] = $data[$field];
                }
            } elseif (is_array($field) && !empty($field['name'])) {
                $fieldName = $field['name'];
                $alias = $field['alias'] ?? '';
                if (isset($data[$fieldName])) {
                    $outputKey = !empty($alias) ? $alias : $fieldName;
                    $result[$outputKey] = $data[$fieldName];
                }
            }
        }
        return $result;
    }

    /**
     * 应用排序规则
     *
     * 解析排序规则字符串并应用到查询中。
     * 兼容两种写法（可逗号分隔多个）：
     * - field:asc / field:desc（如 title:asc,id:desc）
     * - field asc / field desc（表字段默认值 id DESC 的风格）
     *
     * @param object $query 查询构建器实例
     * @param string $sortRules 排序规则字符串
     * @return object 应用排序后的查询构建器实例
     */
    protected function applySortRules($query, $sortRules)
    {
        // 按逗号分割多个排序规则
        $sortParts = explode(',', $sortRules);
        foreach ($sortParts as $sortPart) {
            $sortPart = trim($sortPart);
            if (empty($sortPart)) {
                continue;
            }

            // 支持 field:asc 与 field asc 两种分隔方式
            $parts = preg_split('/[:\s]+/', $sortPart, 2);
            $field = trim($parts[0]);
            $direction = isset($parts[1]) ? strtolower(trim($parts[1])) : 'asc';

            // 字段名安全校验：只允许字母、数字、下划线
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $field)) {
                continue;
            }

            // 排序方向校验：只允许asc和desc
            if (!in_array($direction, ['asc', 'desc'], true)) {
                $direction = 'asc';
            }

            $query = $query->order($field, $direction);
        }

        return $query;
    }

    /**
     * 构建列表缓存key
     *
     * 根据规则标识和当前请求参数生成唯一的缓存key，
     * 确保不同查询条件对应不同的缓存数据。
     *
     * @param string $ruleKey 规则标识键
     * @param array $filterConditions 过滤条件数组
     * @return string 缓存key
     */
    protected function buildListCacheKey($ruleKey, $filterConditions = [])
    {
        // 收集所有影响查询结果的请求参数
        $params = [
            'page'  => request()->param('page', 1),
            'limit' => request()->param('limit', 10),
        ];

        // 从过滤条件中提取动态参数名，收集对应的请求值
        foreach ($filterConditions as $field => $condition) {
            $this->collectDynamicParamValues($condition, $params);
        }

        // 按键名排序后序列化，确保相同参数生成相同的key
        ksort($params);

        return 'api_output_list:' . $ruleKey . ':' . md5(json_encode($params));
    }

    /**
     * 从条件值中收集动态参数的请求值
     *
     * 递归提取 {{param}} 格式占位符对应的请求参数值，
     * 用于构建缓存key。
     *
     * @param mixed $condition 条件值
     * @param array $params 参数收集数组（引用传递）
     */
    protected function collectDynamicParamValues($condition, &$params)
    {
        if (!is_string($condition)) {
            if (is_array($condition)) {
                foreach ($condition as $key => $value) {
                    $this->collectDynamicParamValues($value, $params);
                }
            }
            return;
        }

        // 匹配所有 {{param}} 格式的占位符
        preg_match_all('/\{\{(\w+)\}\}/', $condition, $matches);
        if (!empty($matches[1])) {
            foreach ($matches[1] as $paramName) {
                $paramValue = request()->param($paramName, '');
                $params['dynamic_' . $paramName] = $paramValue;
            }
        }
    }

    /**
     * 解析IN查询的值列表
     *
     * 将逗号分隔的字符串解析为数组，并进行安全过滤。
     *
     * @param string $value 逗号分隔的值字符串
     * @return array 解析后的值数组
     */
    protected function parseInValues($value)
    {
        $values = explode(',', $value);
        $result = [];

        foreach ($values as $v) {
            $v = trim($v);
            if ($v !== '' && $this->isSafeValue($v)) {
                $result[] = $v;
            }
        }

        return $result;
    }

    /**
     * 值安全校验
     *
     * 对查询条件值进行安全校验，防止SQL注入。
     * 允许数字、纯字母数字下划线值通过。
     *
     * @param mixed $value 待校验的值
     * @return bool 是否安全
     */
    protected function isSafeValue($value)
    {
        // 数字类型直接通过
        if (is_numeric($value)) {
            return true;
        }

        // 字符串类型：检查是否只包含安全字符
        if (is_string($value)) {
            // 允许字母、数字、下划线、短横线、点号、空格
            // 这个规则相对宽松，因为有些字段值可能包含这些字符
            return preg_match('/^[a-zA-Z0-9_\-\.\s]+$/', $value) === 1;
        }

        // 其他类型不允许
        return false;
    }

    /**
     * 判断数组是否为关联数组
     *
     * 用于区分单条数据（关联数组）和列表数据（索引数组）。
     *
     * @param array $arr 待判断的数组
     * @return bool true为关联数组，false为索引数组
     */
    protected function isAssocArray($arr)
    {
        if (empty($arr) || !is_array($arr)) {
            return false;
        }
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}
