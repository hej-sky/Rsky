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

    /**
     * 危险关键字黑名单
     * 修复 P0-1: 增加更多绕过向量（CHAR/HEX/CONCAT/UNION/OUTFILE/HEX/BENCHMARK）
     * 这些关键字常见于 SQL 注入绕过手段，必须全部禁止
     */
    protected static $dangerousKeywords = [
        // 写操作关键字
        'INSERT', 'UPDATE', 'DELETE', 'DROP', 'ALTER', 'CREATE',
        'TRUNCATE', 'RENAME', 'GRANT', 'REVOKE',
        'REPLACE', 'INTO', 'SET', 'CALL', 'HANDLER',
        // 元数据查询（移除 DESC，因为 ORDER BY ... DESC 是合法用法，且 SQL 必须以 SELECT 开头）
        'DESCRIBE', 'EXPLAIN', 'USE',
        // 时间盲注
        'SLEEP', 'BENCHMARK', 'WAITFOR', 'DBMS_LOCK',
        // 命令执行
        'EXEC', 'EXECUTE', 'SHUTDOWN', 'LOAD_FILE',
        // 文件读写
        'OUTFILE', 'DUMPFILE',
    ];

    /**
     * 危险正则模式黑名单
     * 修复 P0-1: 覆盖十六进制、字符串拼接、联合查询、注释绕过等向量
     */
    protected static $dangerousPatterns = [
        '/\bREPLACE\s+INTO\b/i' => 'REPLACE INTO',
        '/\bINTO\s+OUTFILE\b/i' => 'INTO OUTFILE',
        '/\bINTO\s+DUMPFILE\b/i' => 'INTO DUMPFILE',
        '/\bLOAD_FILE\s*\(/i' => 'LOAD_FILE',
        '/\bINFORMATION_SCHEMA\b/i' => 'INFORMATION_SCHEMA',
        '/\bPERFORMANCE_SCHEMA\b/i' => 'PERFORMANCE_SCHEMA',
        '/\bMYSQL\s*\./i' => 'MYSQL.',
        '/\bSYS\s*\./i' => 'SYS.',
        // 16 进制绕过：0x...
        '/\b0x[0-9a-f]+/i' => 'HEX Literal',
        // 字符串拼接函数
        '/\bCONCAT\s*\(/i' => 'CONCAT Function',
        '/\bCHAR\s*\(/i' => 'CHAR Function',
        '/\bCHR\s*\(/i' => 'CHR Function',
        // 联合查询
        '/\bUNION\s+(ALL\s+)?SELECT\b/i' => 'UNION SELECT',
        // 条件注入
        '/\bCASE\s+WHEN\b/i' => 'CASE WHEN',
        '/\bIF\s*\(/i' => 'IF Function',
        // 子查询绕过
        '/\bSELECT\s+\(.*?SELECT.*?\)/i' => 'Nested SELECT',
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

        // 安全加固(2026-12-19)：MySQL 版本注释 /*! ... */ 内的语句会被真实执行，
        // 但 removeSqlComments 将其删除后检测不到，可借此绕过 INTO OUTFILE 等黑名单。
        // 直接拒绝任何版本注释。
        if (preg_match('/\/\*!/', $sql)) {
            return ['valid' => false, 'message' => '不允许使用 MySQL 版本注释'];
        }

        foreach (self::$dangerousKeywords as $keyword) {
            $pattern = '/\b' . preg_quote($keyword, '/') . '\b/i';
            if (preg_match($pattern, $upperSql)) {
                return ['valid' => false, 'message' => 'SQL中包含禁止的关键字: ' . $keyword];
            }
        }

        // 安全加固(2026-12-19)：危险模式必须基于「去除注释后的 SQL」检查。
        // 原实现对原始 $sql 匹配，攻击者可用 /**/ 注释拆分关键字（如 UN/**/ION SELECT）绕过。
        // 同时对原始与净化后的 SQL 都检查，双保险防止注释本身携带 payload。
        foreach (self::$dangerousPatterns as $pattern => $label) {
            if (preg_match($pattern, $cleanSql) || preg_match($pattern, $sql)) {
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
        // 安全加固(2026-12-19)：补齐 # 行注释（MySQL 同样支持），防止用 # 拆分关键字绕过检测
        $sql = preg_replace('/#[^\n]*/', '', $sql);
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
        // 修复 P0-1: 在执行前再次校验 SQL，防止 validateSql 之外的入口直接调用
        $validation = self::validateSql($sql);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'data' => [],
                'total' => 0,
                'truncated' => false,
                'message' => 'SQL安全校验未通过: ' . $validation['message'],
            ];
        }

        // 修复 P0-1: 防御性检查 - 拒绝包含 SET 关键字的语句（防止会话变量注入）
        if (preg_match('/\bSET\s+/i', $sql)) {
            return [
                'success' => false,
                'data' => [],
                'total' => 0,
                'truncated' => false,
                'message' => '不允许执行 SET 语句',
            ];
        }

        try {
            $results = Db::query($sql, $bindings);

            // 修复（2026-12-21）：先取行数再截断（原实现截断后才算 total/truncated，
            // 导致 total 永远只报 maxRows、恰好 maxRows 行时也误报 truncated）。
            $fetched = count($results);
            $truncated = $fetched > $maxRows;
            if ($truncated) {
                $results = array_slice($results, 0, $maxRows);
            }

            return [
                'success' => true,
                'data' => $results,
                'total' => count($results),
                'truncated' => $truncated,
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
            // 安全(2026-12-19)：表名来自请求参数，原先直接拼进 SHOW FULL COLUMNS 的反引号中，
            // 未做任何校验（可被反引号/分号构造注入）。现要求表名必须命中真实表清单。
            if ($tableName === '' || !preg_match('/^[A-Za-z0-9_]+$/', $tableName)) {
                return [];
            }
            $fullTable = null;
            foreach (self::getTableList() as $item) {
                if (($item['table'] ?? '') === $tableName || ($item['full_table'] ?? '') === $tableName) {
                    $fullTable = (string)$item['full_table'];
                    break;
                }
            }
            if ($fullTable === null) {
                return [];
            }

            foreach (self::$sensitiveTables as $st) {
                if (strtolower($tableName) === strtolower($st) || strtolower($fullTable) === strtolower(env('DB_PREFIX', '') . $st)) {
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
