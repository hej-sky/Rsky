<?php

namespace app\modules\content\model;

use think\Model;
use think\facade\Db;

class ApiOutputRule extends Model
{
    /**
     * 模型对应的数据表名
     * @var string
     */
    protected $name = 'api_output_rules';

    /**
     * 关闭自动时间戳，手动管理 create_time/update_time
     * @var bool
     */
    protected $autoWriteTimestamp = false;

    /**
     * 敏感字段黑名单，这些字段不允许在API输出中暴露
     * @var array
     */
    protected static $sensitiveFields = [
        'password',
        'secret',
        'token',
        'api_key',
        'salt',
    ];

    /**
     * 缓存key前缀
     * @var string
     */
    protected static $cachePrefix = 'api_output_rule:';

    /**
     * 默认缓存时间（秒）
     * @var int
     */
    protected static $cacheTtl = 3600;

    /**
     * 根据rule_key查找启用的规则（支持缓存）
     *
     * @param string $ruleKey 规则标识键
     * @return array|null 启用的规则数据，未找到或未启用则返回null
     */
    public static function getRuleByKey(string $ruleKey): ?array
    {
        // 构建缓存key
        $cacheKey = self::$cachePrefix . $ruleKey;

        // 尝试从缓存获取规则数据
        $rule = cache($cacheKey);
        if ($rule !== null) {
            return $rule;
        }

        // 从数据库查询启用的规则
        $rule = self::where('rule_key', $ruleKey)
            ->where('status', 1)
            ->find();

        // 未找到规则则返回null
        if (empty($rule)) {
            return null;
        }

        // 转换为数组并写入缓存
        $ruleData = $rule->toArray();
        cache($cacheKey, $ruleData, self::$cacheTtl);

        return $ruleData;
    }

    /**
     * 解析output_fields JSON配置
     * 将JSON字符串解析为字段配置数组，并过滤掉敏感字段
     *
     * @param string|null $jsonStr output_fields的JSON字符串
     * @return array 解析后的字段配置数组，解析失败返回空数组
     */
    public static function parseOutputFields(?string $jsonStr): array
    {
        // 空值直接返回空数组
        if (empty($jsonStr)) {
            return [];
        }

        // 解析JSON，失败则返回空数组
        $fields = json_decode($jsonStr, true);
        if (!is_array($fields)) {
            return [];
        }

        // 过滤掉敏感字段
        foreach ($fields as $key => $field) {
            // 获取字段名，支持数组格式（field为关联数组含name键）和字符串格式
            $fieldName = is_array($field) ? ($field['name'] ?? '') : $field;

            // 如果字段名在敏感字段黑名单中，则移除
            if (in_array(strtolower($fieldName), self::$sensitiveFields, true)) {
                unset($fields[$key]);
            }
        }

        // 重新索引数组
        return array_values($fields);
    }

    /**
     * 解析filter_conditions JSON配置
     * 将JSON字符串解析为过滤条件数组
     *
     * @param string|null $jsonStr filter_conditions的JSON字符串
     * @return array 解析后的过滤条件数组，解析失败返回空数组
     */
    public static function parseFilterConditions(?string $jsonStr): array
    {
        // 空值直接返回空数组
        if (empty($jsonStr)) {
            return [];
        }

        // 解析JSON，失败则返回空数组
        $conditions = json_decode($jsonStr, true);
        if (!is_array($conditions)) {
            return [];
        }

        return $conditions;
    }

    /**
     * 根据字段配置格式化字段值
     * 支持string/number/boolean/date类型，以及format格式化
     *
     * @param mixed $value 原始字段值
     * @param array $fieldConfig 字段配置数组，包含type、format等键
     * @return mixed 格式化后的字段值
     */
    public static function formatFieldValue($value, array $fieldConfig)
    {
        // 如果值为null，直接返回null
        if ($value === null) {
            return null;
        }

        // 获取字段类型，默认为string
        $type = $fieldConfig['type'] ?? 'string';

        // 根据类型进行格式化处理
        switch ($type) {
            case 'number':
                // 数字类型：转换为浮点数或整数
                $value = is_numeric($value) ? $value + 0 : 0;
                // 如果配置了小数位数format，则进行四舍五入
                if (isset($fieldConfig['format']['decimals'])) {
                    $decimals = (int) $fieldConfig['format']['decimals'];
                    $value = round($value, $decimals);
                }
                break;

            case 'boolean':
                // 布尔类型：转换为真正的布尔值
                // 支持多种常见布尔值表示方式
                if (is_bool($value)) {
                    // 已经是布尔值，直接使用
                    break;
                }
                if (is_string($value)) {
                    // 字符串形式的布尔值判断
                    $value = in_array(strtolower($value), ['true', '1', 'yes'], true);
                } else {
                    // 数值形式的布尔值判断
                    $value = (bool) $value;
                }
                break;

            case 'date':
                // 日期类型：根据format配置格式化日期
                $format = $fieldConfig['format']['pattern'] ?? 'Y-m-d H:i:s';
                // 如果值是时间戳（整数），转换为日期字符串
                if (is_numeric($value)) {
                    $value = date($format, (int) $value);
                } elseif (is_string($value) && strtotime($value) !== false) {
                    // 如果是日期字符串，重新格式化
                    $value = date($format, strtotime($value));
                }
                break;

            case 'string':
            default:
                // 字符串类型：强制转换为字符串
                $value = (string) $value;
                // 如果配置了截断长度format，则进行截断
                if (isset($fieldConfig['format']['truncate']) && $fieldConfig['format']['truncate'] > 0) {
                    $length = (int) $fieldConfig['format']['truncate'];
                    if (mb_strlen($value) > $length) {
                        $value = mb_substr($value, 0, $length) . '...';
                    }
                }
                break;
        }

        return $value;
    }

    /**
     * 获取指定数据表的字段列表
     *
     * 修复（2026-12-21）：原实现调用 think\facade\Schema::getFields()，
     * 但 ThinkPHP 8 / think-orm 3+ 没有 Schema 这个 facade，调用直接报
     * “Class think\facade\Schema not found”（后台规则表单「获取表字段」500）。
     * 现改用连接级 Db::getTableFields()。
     *
     * @param string $tableName 数据表名（不含前缀）
     * @return array 字段名列表
     */
    public static function getTableFields(string $tableName): array
    {
        try {
            // 安全：表名必须为合法标识符，避免注入到元数据查询
            if ($tableName === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $tableName)) {
                return [];
            }

            // 使用当前连接的表字段查询（数据库前缀由连接配置自动处理）
            $fields = Db::getTableFields($tableName);

            // 过滤掉敏感字段后返回
            $result = [];
            foreach ($fields as $field) {
                // 将字段名转换为小写进行敏感字段比对
                if (!in_array(strtolower($field), self::$sensitiveFields, true)) {
                    $result[] = $field;
                }
            }

            return $result;
        } catch (\Throwable $e) {
            // 获取失败时返回空数组
            return [];
        }
    }

    /**
     * 清除规则缓存
     * 根据rule_key删除对应的缓存数据
     *
     * @param string $ruleKey 规则标识键
     * @return bool 是否成功清除缓存
     */
    public static function clearRuleCache(string $ruleKey): bool
    {
        // 构建缓存key
        $cacheKey = self::$cachePrefix . $ruleKey;

        // 删除缓存并返回结果
        return cache($cacheKey, null);
    }
}
