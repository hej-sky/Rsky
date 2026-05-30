<?php

namespace app\modules\codegen\generator;

class SqlGenerator
{
    public function generate(array $config, array $fields): array
    {
        $tableName = $config['table_name'];
        $tableComment = $config['table_comment'] ?? '';

        $hasPrimary = false;
        foreach ($fields as $field) {
            if (!empty($field['is_primary'])) {
                $hasPrimary = true;
                break;
            }
        }

        $lines = [];
        $lines[] = "CREATE TABLE IF NOT EXISTS `{$tableName}` (";

        if (!$hasPrimary) {
            $lines[] = "  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,";
        }

        foreach ($fields as $field) {
            $line = $this->buildFieldLine($field);
            $lines[] = "  {$line},";
        }

        $lines[] = "  `create_time` datetime DEFAULT NULL,";
        $lines[] = "  `update_time` datetime DEFAULT NULL,";

        $primaryKeys = [];
        if (!$hasPrimary) {
            $primaryKeys[] = 'id';
        }
        foreach ($fields as $field) {
            if (!empty($field['is_primary'])) {
                $primaryKeys[] = $field['field_name'];
            }
        }
        if (!empty($primaryKeys)) {
            $pkStr = implode('`, `', $primaryKeys);
            $lines[] = "  PRIMARY KEY (`{$pkStr}`)";
        }

        // 暂时先不加 COMMENT，等找到问题再解决
        $lines[] = ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        $installSql = implode("\n", $lines);

        $uninstallSql = "DROP TABLE IF EXISTS `{$tableName}`;";

        return [
            'install_sql' => $installSql,
            'uninstall_sql' => $uninstallSql,
        ];
    }

    protected function buildFieldLine(array $field): string
    {
        $name = $field['field_name'];
        $type = $field['field_type'];
        $length = $field['field_length'] ?? '';
        $default = $field['field_default'] ?? null;
        $isNull = isset($field['is_null']) ? (bool)$field['is_null'] : true;
        $isPrimary = !empty($field['is_primary']);
        $isAutoIncrement = !empty($field['is_auto_increment']);

        $typeStr = $this->buildTypeStr($type, $length);

        $parts = [];
        
        // 首先设置 NULL/NOT NULL
        if (!$isNull) {
            $parts[] = 'NOT NULL';
        }

        // 只有非自增字段才处理默认值
        if (!$isAutoIncrement) {
            // 然后处理默认值
            // 注意：需要区分默认值是 null、空字符串、还是没有设置
            if (array_key_exists('field_default', $field) && $default !== null && $default !== '') {
                if (is_numeric($default)) {
                    $parts[] = "DEFAULT {$default}";
                } elseif (strtolower($default) === 'null') {
                    if ($isNull) {
                        $parts[] = 'DEFAULT NULL';
                    }
                } else {
                    $escapedDefault = addslashes($default);
                    $parts[] = "DEFAULT '{$escapedDefault}'";
                }
            }
            // 如果允许为空且没有设置默认值，默认就是 NULL，不需要显式声明
        }

        $autoIncStr = ($isPrimary && $isAutoIncrement) ? ' AUTO_INCREMENT' : '';

        $result = "`{$name}` {$typeStr}";
        if (!empty($parts)) {
            $result .= ' ' . implode(' ', $parts);
        }
        $result .= $autoIncStr;

        return $result;
    }

    protected function buildTypeStr(string $type, string $length): string
    {
        $type = strtolower($type);

        $noLengthTypes = [
            'text', 'longtext', 'mediumtext', 'tinytext',
            'blob', 'longblob', 'mediumblob', 'tinyblob',
            'date', 'datetime', 'timestamp', 'time', 'year',
            'boolean', 'json',
        ];

        if (in_array($type, $noLengthTypes)) {
            return strtoupper($type);
        }

        if ($length !== '') {
            return strtoupper($type) . "({$length})";
        }

        $defaultLengths = [
            'int' => '10',
            'tinyint' => '1',
            'smallint' => '5',
            'mediumint' => '7',
            'bigint' => '20',
            'float' => '10,2',
            'double' => '10,2',
            'decimal' => '10,2',
            'char' => '50',
            'varchar' => '255',
        ];

        if (isset($defaultLengths[$type])) {
            return strtoupper($type) . "({$defaultLengths[$type]})";
        }

        return strtoupper($type);
    }
}
