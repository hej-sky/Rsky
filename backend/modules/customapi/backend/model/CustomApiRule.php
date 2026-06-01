<?php

namespace app\modules\customapi\model;

use think\Model;
use think\facade\Db;
use think\facade\Cache;

class CustomApiRule extends Model
{
    protected $name = 'api_custom_rules';

    protected $autoWriteTimestamp = false;

    protected static $cachePrefix = 'custom_api_rule:';

    protected static $cacheTtl = 3600;

    protected static $dangerousKeywords = [
        'INSERT', 'UPDATE', 'DELETE', 'DROP', 'ALTER', 'CREATE',
        'TRUNCATE', 'RENAME', 'GRANT', 'REVOKE',
        'SLEEP', 'BENCHMARK', 'WAITFOR', 'DBMS_LOCK',
        'EXEC', 'EXECUTE', 'SHUTDOWN',
    ];

    protected static $dangerousPatterns = [
        '/\bREPLACE\s+INTO\b/i' => 'REPLACE INTO',
        '/\bINTO\s+OUTFILE\b/i' => 'INTO OUTFILE',
        '/\bINTO\s+DUMPFILE\b/i' => 'INTO DUMPFILE',
        '/\bLOAD_FILE\s*\(/i' => 'LOAD_FILE',
        '/\bINFORMATION_SCHEMA\b/i' => 'INFORMATION_SCHEMA',
        '/\bPERFORMANCE_SCHEMA\b/i' => 'PERFORMANCE_SCHEMA',
        '/\bMYSQL\s*\./i' => 'MYSQL.',
        '/\bSYS\s*\./i' => 'SYS.',
    ];

    protected static $sensitiveTables = [
        'admin', 'config', 'role', 'permission',
        'menu', 'user_group', 'user_group_relation',
    ];

    public static function getRuleByKey(string $ruleKey): ?array
    {
        $cacheKey = self::$cachePrefix . $ruleKey;
        $rule = cache($cacheKey);
        if ($rule !== null) {
            return $rule;
        }

        $rule = self::where('rule_key', $ruleKey)
            ->where('status', 1)
            ->find();

        if (empty($rule)) {
            return null;
        }

        $ruleData = $rule->toArray();
        cache($cacheKey, $ruleData, self::$cacheTtl);

        return $ruleData;
    }

    public static function clearRuleCache(string $ruleKey): bool
    {
        $cacheKey = self::$cachePrefix . $ruleKey;
        return cache($cacheKey, null);
    }

    public static function validateSql(string $sql): array
    {
        $cleanSql = self::removeSqlComments($sql);
        $upperSql = strtoupper(trim($cleanSql));

        if (empty($upperSql)) {
            return ['valid' => false, 'message' => 'SQL语句不能为空'];
        }

        if (!preg_match('/^\s*SELECT\s/i', $upperSql)) {
            return ['valid' => false, 'message' => '只允许SELECT查询语句'];
        }

        foreach (self::$dangerousKeywords as $keyword) {
            $pattern = '/\b' . preg_quote($keyword, '/') . '\b/i';
            if (preg_match($pattern, $upperSql)) {
                return ['valid' => false, 'message' => 'SQL中包含禁止的关键字: ' . $keyword];
            }
        }

        foreach (self::$dangerousPatterns as $pattern => $label) {
            if (preg_match($pattern, $sql)) {
                return ['valid' => false, 'message' => 'SQL中包含禁止的关键字: ' . $label];
            }
        }

        if (preg_match('/;\s*\w/i', $cleanSql)) {
            return ['valid' => false, 'message' => '不允许执行多条SQL语句'];
        }

        $tableCheck = self::checkSensitiveTables($cleanSql);
        if (!$tableCheck['safe']) {
            return ['valid' => false, 'message' => $tableCheck['message']];
        }

        return ['valid' => true, 'message' => 'SQL校验通过'];
    }

    protected static function removeSqlComments(string $sql): string
    {
        $sql = preg_replace('/--[^\n]*/', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
        return trim($sql);
    }

    protected static function checkSensitiveTables(string $sql): array
    {
        $prefix = '';
        if (function_exists('env')) {
            $prefix = env('DB_PREFIX', '');
        } elseif (function_exists('config')) {
            $prefix = config('database.connections.mysql.prefix', '');
        }

        foreach (self::$sensitiveTables as $table) {
            $fullTable = $prefix . $table;
            $escapedTable = preg_quote($fullTable, '/');
            $patterns = [
                '/\bFROM\s+' . $escapedTable . '\b/i',
                '/\bJOIN\s+' . $escapedTable . '\b/i',
                '/\bINTO\s+' . $escapedTable . '\b/i',
                '/\bUPDATE\s+' . $escapedTable . '\b/i',
            ];

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $sql)) {
                    return ['safe' => false, 'message' => '禁止查询敏感表: ' . $table];
                }
            }
        }

        return ['safe' => true, 'message' => ''];
    }

    public static function parseSqlParams(string $sqlTemplate): array
    {
        $params = [];
        preg_match_all('/\{\{(\w+)(?:\|([^}]*))?\}\}/', $sqlTemplate, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $paramName = $match[1];
            $defaultValue = isset($match[2]) ? $match[2] : null;
            $params[$paramName] = [
                'name' => $paramName,
                'required' => ($defaultValue === null || $defaultValue === ''),
                'default' => $defaultValue,
            ];
        }

        return $params;
    }

    public static function buildBoundSql(string $sqlTemplate, array $requestParams = []): array
    {
        $params = self::parseSqlParams($sqlTemplate);
        $bindings = [];
        $boundSql = $sqlTemplate;

        foreach ($params as $paramName => $paramConfig) {
            $value = $requestParams[$paramName] ?? null;

            if ($value === null || $value === '') {
                if ($paramConfig['required']) {
                    return [
                        'success' => false,
                        'message' => "缺少必填参数: {$paramName}",
                        'sql' => '',
                        'bindings' => [],
                    ];
                }
                $value = $paramConfig['default'];
            }

            $pattern = '/\{\{' . preg_quote($paramName, '/') . '(?:\|[^}]*)?\}\}/';
            $boundSql = preg_replace($pattern, '?', $boundSql);
            $bindings[] = $value;
        }

        return [
            'success' => true,
            'message' => '',
            'sql' => $boundSql,
            'bindings' => $bindings,
        ];
    }

    public static function executeSql(string $sql, array $bindings = [], int $maxRows = 1000): array
    {
        try {
            $results = Db::query($sql, $bindings);

            if (count($results) > $maxRows) {
                $results = array_slice($results, 0, $maxRows);
            }

            return [
                'success' => true,
                'data' => $results,
                'total' => count($results),
                'truncated' => count($results) >= $maxRows,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data' => [],
                'total' => 0,
                'truncated' => false,
                'message' => 'SQL执行失败: ' . $e->getMessage(),
            ];
        }
    }

    public static function getTableList(): array
    {
        try {
            $prefix = env('DB_PREFIX', '');
            $database = env('DB_NAME', '');
            $tables = Db::query("SHOW TABLES");

            $result = [];
            foreach ($tables as $table) {
                $tableName = current($table);
                if ($prefix && strpos($tableName, $prefix) === 0) {
                    $shortName = substr($tableName, strlen($prefix));
                } else {
                    $shortName = $tableName;
                }

                $isSensitive = false;
                foreach (self::$sensitiveTables as $st) {
                    if (strtolower($shortName) === strtolower($st)) {
                        $isSensitive = true;
                        break;
                    }
                }

                $result[] = [
                    'table' => $shortName,
                    'full_table' => $tableName,
                    'sensitive' => $isSensitive,
                ];
            }

            return $result;
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function getTableFields(string $tableName): array
    {
        try {
            $prefix = env('DB_PREFIX', '');
            $fullTable = $prefix . $tableName;

            foreach (self::$sensitiveTables as $st) {
                if (strtolower($tableName) === strtolower($st)) {
                    return [];
                }
            }

            $columns = Db::query("SHOW FULL COLUMNS FROM `{$fullTable}`");

            $result = [];
            foreach ($columns as $column) {
                $result[] = [
                    'field' => $column['Field'],
                    'type' => $column['Type'],
                    'comment' => $column['Comment'] ?? '',
                    'key' => $column['Key'] ?? '',
                    'null' => $column['Null'] ?? '',
                    'default' => $column['Default'] ?? '',
                ];
            }

            return $result;
        } catch (\Exception $e) {
            return [];
        }
    }
}
