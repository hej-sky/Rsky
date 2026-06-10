<?php

namespace app\service;

use think\facade\Db;
use think\facade\Log;

/**
 * 模块加载器
 * 负责加载和管理所有模块
 */
class ModuleLoader
{
    /**
     * 模块目录
     */
    protected static $modulePath;

    /**
     * 初始化模块加载器
     */
    public static function init()
    {
        self::$modulePath = root_path() . 'modules' . DIRECTORY_SEPARATOR;
    }

    /**
     * 获取所有模块目录
     */
    public static function getAllModuleDirs()
    {
        $dirs = [];
        $path = self::$modulePath;

        if (!is_dir($path)) {
            return $dirs;
        }

        $iterator = new \DirectoryIterator($path);
        foreach ($iterator as $file) {
            if ($file->isDir() && !$file->isDot()) {
                $dirs[] = $file->getFilename();
            }
        }

        return $dirs;
    }

    /**
     * 扫描模块目录，发现所有可用模块
     */
    public static function discoverModules()
    {
        $modules = [];
        $dirs = self::getAllModuleDirs();

        foreach ($dirs as $code) {
            $module = self::loadModuleConfig($code);
            if ($module) {
                $modules[$code] = $module;
            }
        }

        return $modules;
    }

    /**
     * 加载模块配置
     */
    public static function loadModuleConfig(string $code)
    {
        $path = self::$modulePath . $code . DIRECTORY_SEPARATOR . 'module.json';

        if (!file_exists($path)) {
            return null;
        }

        $content = file_get_contents($path);
        if (!$content) {
            return null;
        }

        return json_decode($content, true);
    }

    /**
     * 获取模块后端控制器路径
     */
    public static function getBackendControllerPath(string $code, string $controller = '')
    {
        $path = self::$modulePath . $code . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'controller';
        if ($controller) {
            $path .= DIRECTORY_SEPARATOR . $controller;
        }
        return $path;
    }

    /**
     * 获取模块后端模型路径
     */
    public static function getBackendModelPath(string $code, string $model = '')
    {
        $path = self::$modulePath . $code . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'model';
        if ($model) {
            $path .= DIRECTORY_SEPARATOR . $model;
        }
        return $path;
    }

    /**
     * 获取模块后端SQL文件路径
     */
    public static function getSqlPath(string $code, string $type = 'install')
    {
        return self::$modulePath . $code . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'sql' . DIRECTORY_SEPARATOR . $type . '.sql';
    }

    /**
     * 执行模块SQL文件
     * 
     * 注意：DDL 语句（如 CREATE TABLE）在 MySQL 中会隐式提交事务
     * 因此这里直接执行 SQL，不使用事务包装
     */
    public static function executeSql(string $code, string $type = 'install')
    {
        $sqlFile = self::getSqlPath($code, $type);

        if (!file_exists($sqlFile)) {
            Log::warning("Module SQL file not found: {$code}/{$type}.sql");
            return true;
        }

        try {
            $sql = file_get_contents($sqlFile);
            $statements = self::parseSql($sql);

            // 直接执行每条 SQL 语句
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if ($statement) {
                    Db::execute($statement);
                }
            }

            Log::info("Execute {$code} {$type} SQL success");
            return true;
        } catch (\Exception $e) {
            Log::error("Execute {$code} {$type} SQL failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * 解析SQL文件
     */
    protected static function parseSql(string $sql)
    {
        $sql = str_replace("\r", "\n", $sql);
        $statements = [];
        $current = '';
        $inComment = false;

        foreach (explode("\n", $sql) as $line) {
            $line = trim($line);

            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, '#')) {
                continue;
            }

            if (str_starts_with($line, '/*')) {
                $inComment = true;
                continue;
            }

            if (str_starts_with($line, '*/')) {
                $inComment = false;
                continue;
            }

            if ($inComment) {
                continue;
            }

            $current .= ' ' . $line;

            if (str_ends_with($line, ';')) {
                $statements[] = trim($current);
                $current = '';
            }
        }

        return $statements;
    }

    /**
     * 同步模块到数据库
     */
    public static function syncModulesToDb()
    {
        try {
            $modules = self::discoverModules();
            $added = 0;
            $updated = 0;

            foreach ($modules as $code => $config) {
                $exist = Db::name('module')->where('code', $code)->find();

                $data = [
                    'code' => $config['code'],
                    'name' => $config['name'],
                    'description' => $config['description'] ?? '',
                    'version' => $config['version'] ?? '1.0.0',
                    'author' => $config['author'] ?? 'RskyCMS',
                    'icon' => $config['icon'] ?? '',
                    'is_system' => $config['is_system'] ?? 0,
                    'sort' => $config['sort'] ?? 0,
                    'update_time' => date('Y-m-d H:i:s'),
                ];

                if ($exist) {
                    Db::name('module')->where('code', $code)->update($data);
                    $updated++;
                } else {
                    $data['is_installed'] = 0;
                    $data['status'] = 1;
                    $data['create_time'] = date('Y-m-d H:i:s');
                    Db::name('module')->insert($data);
                    $added++;
                }
            }

            Log::info("Modules synced to database: added={$added}, updated={$updated}");
            return ['added' => $added, 'updated' => $updated];
        } catch (\Exception $e) {
            Log::error("Failed to sync modules: " . $e->getMessage());
            return ['added' => 0, 'updated' => 0];
        }
    }

    /**
     * 从 install.sql 中提取所有表名
     */
    public static function getModuleTableNames(string $code): array
    {
        $sqlFile = self::getSqlPath($code, 'install');
        if (!file_exists($sqlFile)) {
            return [];
        }

        $sql = file_get_contents($sqlFile);
        if (!$sql) {
            return [];
        }

        $tableNames = [];
        
        // 使用更好的正则匹配表名
        // 匹配模式: CREATE TABLE [IF NOT EXISTS] `table_name` 
        $pattern = '/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?[`\']?([a-zA-Z0-9_]+)[`\']?/i';
        
        if (preg_match_all($pattern, $sql, $matches)) {
            $tableNames = $matches[1];
        }

        return array_unique($tableNames);
    }

    /**
     * 备份单个表
     * 
     * 使用参数化查询检查表是否存在
     * DDL 语句的表名由系统内部生成（模块表名 + 时间戳），非用户输入
     */
    public static function backupTable(string $tableName): ?string
    {
        try {
            // 确保数据库连接已建立
            $pdo = Db::getPdo();
            if (!$pdo) {
                Db::query("SELECT 1");
                $pdo = Db::getPdo();
            }

            // 使用 INFORMATION_SCHEMA 检查表是否存在（支持参数绑定）
            $stmt = $pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
            $stmt->execute([$tableName]);
            $tables = $stmt->fetchAll();
            if (empty($tables)) {
                Log::info("Table not found: {$tableName}, skip backup");
                return 'skipped_' . $tableName;
            }

            $backupTableName = $tableName . '_' . date('YmdHis');
            $stmt = $pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
            $stmt->execute([$backupTableName]);
            $existingBackup = $stmt->fetchAll();
            if (!empty($existingBackup)) $backupTableName .= '_' . mt_rand(1000, 9999);

            // 使用 PDO 执行 DDL，表名由系统生成，非用户输入，不存在注入风险
            $safeTableName = '`' . str_replace('`', '``', $tableName) . '`';
            $safeBackupTableName = '`' . str_replace('`', '``', $backupTableName) . '`';
            $pdo->exec("CREATE TABLE {$safeBackupTableName} LIKE {$safeTableName}");
            try { $pdo->exec("INSERT INTO {$safeBackupTableName} SELECT * FROM {$safeTableName}"); }
            catch (\Exception $e) { Log::warning("Copy data failed for table {$tableName}: " . $e->getMessage()); }

            Log::info("Table backed up: {$tableName} -> {$backupTableName}");
            return $backupTableName;
        } catch (\Exception $e) {
            Log::error("Failed to backup table {$tableName}: " . $e->getMessage());
            return 'error_' . $tableName . ':' . $e->getMessage();
        }
    }

    /**
     * 备份模块所有表
     */
    public static function backupModuleTables(string $code): array
    {
        $result = [
            'success' => true,
            'tables' => [],
            'backup_tables' => [],
            'skipped_tables' => [],
            'errors' => [],
        ];

        $tableNames = self::getModuleTableNames($code);
        if (empty($tableNames)) {
            Log::info("No tables found for module: {$code}");
            return $result;
        }

        $result['tables'] = $tableNames;

        foreach ($tableNames as $tableName) {
            $backupTable = self::backupTable($tableName);
            if ($backupTable) {
                if (str_starts_with($backupTable, 'skipped_')) {
                    $result['skipped_tables'][] = $tableName;
                } elseif (str_starts_with($backupTable, 'error_')) {
                    $result['errors'][] = "备份表 {$tableName} 失败";
                } else {
                    $result['backup_tables'][] = $backupTable;
                }
            } else {
                $result['errors'][] = "备份表 {$tableName} 失败";
            }
        }

        // 只有真正的错误才算失败，跳过的表不算
        if (!empty($result['errors'])) {
            $result['success'] = false;
        } else {
            $result['success'] = true;
        }

        return $result;
    }
}
