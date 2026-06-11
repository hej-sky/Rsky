<?php

namespace app\tests;

use PHPUnit\Framework\TestCase;
use think\App;
use think\facade\Db;
use app\service\ModuleLoader;
use app\service\ModuleService;
use app\model\Module as ModuleModel;

/**
 * 模块卸载备份功能集成测试
 *
 * 模拟点击"备份数据库并卸载"按钮，验证：
 * 1. backup=true 时，备份表按预期创建
 * 2. backup=false 时，不创建备份表
 * 3. 备份表结构与原表一致
 * 4. 备份表数据与原表一致
 * 5. 卸载后原表被删除
 */
class ModuleUninstallBackupTest extends TestCase
{
    private static string $testModuleCode = 'guestbook';
    private static string $testTableName = 'guestbook';
    private static array $testData = [
        [
            'title' => '测试留言1',
            'name' => '张三',
            'grade' => '三年级',
            'mobile' => '13800138001',
            'bookmsg' => '这是第一条测试留言',
            'ischeck' => 1,
            'isread' => 0,
        ],
        [
            'title' => '测试留言2',
            'name' => '李四',
            'grade' => '四年级',
            'mobile' => '13800138002',
            'bookmsg' => '这是第二条测试留言',
            'ischeck' => 0,
            'isread' => 1,
        ],
    ];

    public static function setUpBeforeClass(): void
    {
        // 引导 ThinkPHP 应用
        $appPath = dirname(__DIR__);
        require_once $appPath . '/vendor/autoload.php';

        $app = new App($appPath);
        $app->initialize();

        // 确保测试模块表存在并有测试数据
        self::ensureTestTableExists();
        self::insertTestData();
        self::ensureModuleInstalled();
    }

    public static function tearDownAfterClass(): void
    {
        // 清理所有备份表
        self::cleanupBackupTables();
        // 恢复测试模块为已安装状态
        self::ensureTestTableExists();
        self::ensureModuleInstalled();
    }

    /**
     * 测试1：backup=true 时备份表被创建
     */
    public function testBackupCreatesBackupTable()
    {
        ModuleLoader::init();
        $backupResult = ModuleLoader::backupModuleTables(self::$testModuleCode);

        $this->assertTrue($backupResult['success'], '备份应成功');
        $this->assertNotEmpty($backupResult['backup_tables'], '应创建备份表');
        $this->assertCount(1, $backupResult['backup_tables'], 'guestbook 模块应有1个备份表');

        $backupTableName = $backupResult['backup_tables'][0];
        $this->assertStringStartsWith(self::$testTableName . '_', $backupTableName, '备份表名应以原表名+下划线开头');

        // 验证备份表确实存在于数据库中
        $tables = Db::query("SHOW TABLES LIKE '" . $backupTableName . "'");
        $this->assertNotEmpty($tables, "备份表 {$backupTableName} 应存在于数据库中");

        // 清理本次测试创建的备份表
        Db::execute("DROP TABLE IF EXISTS `{$backupTableName}`");
    }

    /**
     * 测试2：备份表结构与原表一致
     */
    public function testBackupTableStructureMatchesOriginal()
    {
        ModuleLoader::init();
        $backupResult = ModuleLoader::backupModuleTables(self::$testModuleCode);
        $this->assertNotEmpty($backupResult['backup_tables']);

        $backupTableName = $backupResult['backup_tables'][0];

        // 比较原表和备份表的列数
        $originalColumns = Db::query("SHOW COLUMNS FROM `" . self::$testTableName . "`");
        $backupColumns = Db::query("SHOW COLUMNS FROM `{$backupTableName}`");

        $this->assertCount(count($originalColumns), $backupColumns, '备份表列数应与原表一致');

        // 比较列名
        $originalColumnNames = array_column($originalColumns, 'Field');
        $backupColumnNames = array_column($backupColumns, 'Field');
        $this->assertEquals($originalColumnNames, $backupColumnNames, '备份表列名应与原表一致');

        // 清理
        Db::execute("DROP TABLE IF EXISTS `{$backupTableName}`");
    }

    /**
     * 测试3：备份表数据与原表一致
     */
    public function testBackupTableDataMatchesOriginal()
    {
        // 先插入测试数据
        self::insertTestData();

        ModuleLoader::init();
        $backupResult = ModuleLoader::backupModuleTables(self::$testModuleCode);
        $this->assertNotEmpty($backupResult['backup_tables']);

        $backupTableName = $backupResult['backup_tables'][0];

        // 比较行数
        $originalCount = Db::name(self::$testTableName)->count();
        $backupCount = Db::table($backupTableName)->count();
        $this->assertEquals($originalCount, $backupCount, '备份表行数应与原表一致');

        // 比较数据内容（取第一条的 title 和 name）
        $originalFirst = Db::name(self::$testTableName)
            ->where('mobile', '13800138001')
            ->find();
        $backupFirst = Db::table($backupTableName)
            ->where('mobile', '13800138001')
            ->find();

        $this->assertNotNull($originalFirst, '原表应有测试数据');
        $this->assertNotNull($backupFirst, '备份表应有测试数据');
        $this->assertEquals($originalFirst['title'], $backupFirst['title'], '备份表 title 应一致');
        $this->assertEquals($originalFirst['name'], $backupFirst['name'], '备份表 name 应一致');
        $this->assertEquals($originalFirst['bookmsg'], $backupFirst['bookmsg'], '备份表 bookmsg 应一致');

        // 清理
        Db::execute("DROP TABLE IF EXISTS `{$backupTableName}`");
    }

    /**
     * 测试4：完整流程 - backup=true 卸载后备份表存在、原表被删除
     */
    public function testFullUninstallWithBackup()
    {
        // 确保表和数据存在
        self::ensureTestTableExists();
        self::insertTestData();
        self::ensureModuleInstalled();

        // 执行 backup=true 卸载
        $result = ModuleService::uninstall(self::$testModuleCode, false, true);
        $this->assertTrue($result, '备份数据库并卸载应成功');

        // 验证原表已被删除
        $originalTables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "'");
        $this->assertEmpty($originalTables, '卸载后原表应被删除');

        // 验证备份表存在
        $backupTables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "_%'");
        $found = false;
        foreach ($backupTables as $row) {
            $tableName = array_values($row)[0];
            if (preg_match('/^' . self::$testTableName . '_\d{14}/', $tableName)) {
                $found = true;
                // 验证备份数据完整
                $count = Db::table($tableName)->count();
                $this->assertGreaterThan(0, $count, '备份表应有数据');
                break;
            }
        }
        $this->assertTrue($found, '应存在备份表');

        // 恢复环境：从备份恢复
        self::restoreFromBackup();
    }

    /**
     * 测试5：backup=false 卸载时不创建备份表
     */
    public function testUninstallWithoutBackup()
    {
        // 确保表和数据存在
        self::ensureTestTableExists();
        self::insertTestData();
        self::ensureModuleInstalled();

        // 记录卸载前的备份表数量
        $backupTablesBefore = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "_%'");
        $backupCountBefore = count($backupTablesBefore);

        // 执行 backup=false 卸载
        $result = ModuleService::uninstall(self::$testModuleCode, false, false);
        $this->assertTrue($result, '直接卸载应成功');

        // 验证原表已被删除
        $originalTables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "'");
        $this->assertEmpty($originalTables, '卸载后原表应被删除');

        // 验证没有新增备份表
        $backupTablesAfter = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "_%'");
        $this->assertCount($backupCountBefore, $backupTablesAfter, '直接卸载不应创建新备份表');

        // 恢复环境
        self::ensureTestTableExists();
        self::ensureModuleInstalled();
    }

    /**
     * 测试6：备份失败时卸载被中止，抛出 RuntimeException
     */
    public function testUninstallAbortedWhenBackupFails()
    {
        // 确保表和数据存在
        self::ensureTestTableExists();
        self::insertTestData();
        self::ensureModuleInstalled();

        // 先删除表，模拟备份时表不存在但 getModuleTableNames 能从 SQL 解析出表名的场景
        // 这种情况下 backupTable 返回 skipped_，backup_tables 为空，但 tables 非空
        Db::execute("DROP TABLE IF EXISTS `" . self::$testTableName . "`");

        // 执行 backup=true 卸载，应抛出 RuntimeException
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('数据库备份失败');
        ModuleService::uninstall(self::$testModuleCode, false, true);
    }

    // ========== 辅助方法 ==========

    private static function ensureTestTableExists(): void
    {
        $tables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "'");
        if (empty($tables)) {
            $sqlFile = root_path() . 'modules/' . self::$testModuleCode . '/backend/sql/install.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                $statements = array_filter(
                    array_map('trim', explode(';', $sql)),
                    fn($s) => !empty($s) && !str_starts_with(strtoupper(ltrim($s)), '--')
                );
                foreach ($statements as $stmt) {
                    if (!empty(trim($stmt))) {
                        Db::execute($stmt);
                    }
                }
            }
        }
    }

    private static function insertTestData(): void
    {
        $tables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "'");
        if (!empty($tables)) {
            Db::name(self::$testTableName)->where('mobile', 'like', '138001380%')->delete();

            foreach (self::$testData as $data) {
                $data['booktime'] = time();
                $data['ip'] = '127.0.0.1';
                $data['ispc'] = 1;
                $data['replyid'] = 0;
                Db::name(self::$testTableName)->insert($data);
            }
        }
    }

    private static function ensureModuleInstalled(): void
    {
        $module = ModuleModel::where('code', self::$testModuleCode)->find();
        if ($module) {
            if (!$module->is_installed) {
                $module->is_installed = 1;
                $module->save();
            }
        } else {
            Db::name('module')->insert([
                'code' => self::$testModuleCode,
                'name' => '留言管理',
                'description' => '留言管理模块',
                'version' => '1.0.0',
                'author' => 'RskyCMS',
                'icon' => 'Setting',
                'is_system' => 0,
                'is_installed' => 1,
                'sort' => 16,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private static function cleanupBackupTables(): void
    {
        $backupTables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "_%'");
        foreach ($backupTables as $row) {
            $tableName = array_values($row)[0];
            if (preg_match('/^' . self::$testTableName . '_\d{14}/', $tableName)) {
                Db::execute("DROP TABLE IF EXISTS `{$tableName}`");
            }
        }
    }

    private static function restoreFromBackup(): void
    {
        $backupTables = Db::query("SHOW TABLES LIKE '" . self::$testTableName . "_%'");
        foreach ($backupTables as $row) {
            $tableName = array_values($row)[0];
            if (preg_match('/^' . self::$testTableName . '_\d{14}/', $tableName)) {
                Db::execute("RENAME TABLE `{$tableName}` TO `" . self::$testTableName . "`");
                break;
            }
        }

        self::ensureTestTableExists();
        self::ensureModuleInstalled();
    }
}
