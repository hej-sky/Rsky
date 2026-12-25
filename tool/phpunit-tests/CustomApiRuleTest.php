<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use app\modules\customapi\model\CustomApiRule;

class CustomApiRuleTest extends TestCase
{
    // =========================================================================
    // SQL安全校验 - 合法SQL
    // =========================================================================

    public function testValidateSqlAllowsSimpleSelect()
    {
        $result = CustomApiRule::validateSql('SELECT id, title FROM content WHERE status = 1');
        $this->assertTrue($result['valid'], '简单SELECT应该通过校验');
    }

    public function testValidateSqlAllowsSelectWithJoin()
    {
        $sql = 'SELECT c.id, c.title, cat.name FROM content c LEFT JOIN category cat ON c.catid = cat.id WHERE c.status = 1';
        $result = CustomApiRule::validateSql($sql);
        $this->assertTrue($result['valid'], '带JOIN的SELECT应该通过校验');
    }

    public function testValidateSqlAllowsSelectWithSubquery()
    {
        $sql = 'SELECT id, title FROM content WHERE catid IN (SELECT id FROM category WHERE status = 1)';
        $result = CustomApiRule::validateSql($sql);
        $this->assertTrue($result['valid'], '带子查询的SELECT应该通过校验');
    }

    public function testValidateSqlAllowsSelectWithOrderBy()
    {
        $sql = 'SELECT id, title FROM content ORDER BY id DESC LIMIT 10';
        $result = CustomApiRule::validateSql($sql);
        $this->assertTrue($result['valid'], '带ORDER BY和LIMIT的SELECT应该通过校验');
    }

    public function testValidateSqlAllowsSelectWithGroupBy()
    {
        $sql = 'SELECT catid, COUNT(*) as cnt FROM content GROUP BY catid';
        $result = CustomApiRule::validateSql($sql);
        $this->assertTrue($result['valid'], '带GROUP BY的SELECT应该通过校验');
    }

    // =========================================================================
    // SQL安全校验 - 非SELECT语句（被"只允许SELECT"规则拦截）
    // =========================================================================

    public function testValidateSqlRejectsEmptySql()
    {
        $result = CustomApiRule::validateSql('');
        $this->assertFalse($result['valid']);
    }

    public function testValidateSqlRejectsInsert()
    {
        $result = CustomApiRule::validateSql("INSERT INTO content (title) VALUES ('test')");
        $this->assertFalse($result['valid'], 'INSERT语句应该被拒绝');
    }

    public function testValidateSqlRejectsUpdate()
    {
        $result = CustomApiRule::validateSql("UPDATE content SET title = 'hack' WHERE id = 1");
        $this->assertFalse($result['valid'], 'UPDATE语句应该被拒绝');
    }

    public function testValidateSqlRejectsDelete()
    {
        $result = CustomApiRule::validateSql('DELETE FROM content WHERE id = 1');
        $this->assertFalse($result['valid'], 'DELETE语句应该被拒绝');
    }

    public function testValidateSqlRejectsDrop()
    {
        $result = CustomApiRule::validateSql('DROP TABLE content');
        $this->assertFalse($result['valid'], 'DROP语句应该被拒绝');
    }

    public function testValidateSqlRejectsAlter()
    {
        $result = CustomApiRule::validateSql('ALTER TABLE content ADD COLUMN test VARCHAR(100)');
        $this->assertFalse($result['valid'], 'ALTER语句应该被拒绝');
    }

    public function testValidateSqlRejectsCreate()
    {
        $result = CustomApiRule::validateSql('CREATE TABLE hack (id INT)');
        $this->assertFalse($result['valid'], 'CREATE语句应该被拒绝');
    }

    public function testValidateSqlRejectsTruncate()
    {
        $result = CustomApiRule::validateSql('TRUNCATE TABLE content');
        $this->assertFalse($result['valid'], 'TRUNCATE语句应该被拒绝');
    }

    public function testValidateSqlRejectsGrant()
    {
        $result = CustomApiRule::validateSql('GRANT ALL PRIVILEGES ON *.* TO hacker');
        $this->assertFalse($result['valid'], 'GRANT语句应该被拒绝');
    }

    public function testValidateSqlRejectsShutdown()
    {
        $result = CustomApiRule::validateSql('SHUTDOWN');
        $this->assertFalse($result['valid'], 'SHUTDOWN攻击应该被拒绝');
    }

    // =========================================================================
    // SQL安全校验 - SELECT中的危险关键字（被关键字黑名单拦截）
    // =========================================================================

    public function testValidateSqlRejectsReplaceInto()
    {
        $result = CustomApiRule::validateSql("REPLACE INTO content (id, title) VALUES (1, 'hack')");
        $this->assertFalse($result['valid'], 'REPLACE INTO语句应该被拒绝');
    }

    public function testValidateSqlRejectsSleepInSelect()
    {
        $result = CustomApiRule::validateSql("SELECT id FROM content WHERE title = '' OR SLEEP(5)--");
        $this->assertFalse($result['valid'], 'SLEEP注入应该被拒绝');
    }

    public function testValidateSqlRejectsBenchmarkInSelect()
    {
        $result = CustomApiRule::validateSql("SELECT id FROM content WHERE BENCHMARK(10000000, SHA1('test'))");
        $this->assertFalse($result['valid'], 'BENCHMARK注入应该被拒绝');
    }

    public function testValidateSqlRejectsIntoOutfile()
    {
        $result = CustomApiRule::validateSql("SELECT id INTO OUTFILE '/tmp/hack' FROM content");
        $this->assertFalse($result['valid'], 'INTO OUTFILE应该被拒绝');
    }

    public function testValidateSqlRejectsIntoDumpfile()
    {
        $result = CustomApiRule::validateSql("SELECT id INTO DUMPFILE '/tmp/hack' FROM content");
        $this->assertFalse($result['valid'], 'INTO DUMPFILE应该被拒绝');
    }

    public function testValidateSqlRejectsLoadFile()
    {
        $result = CustomApiRule::validateSql("SELECT LOAD_FILE('/etc/passwd') AS data");
        $this->assertFalse($result['valid'], 'LOAD_FILE应该被拒绝');
    }

    public function testValidateSqlRejectsInformationSchema()
    {
        $result = CustomApiRule::validateSql('SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES');
        $this->assertFalse($result['valid'], 'INFORMATION_SCHEMA查询应该被拒绝');
    }

    public function testValidateSqlRejectsPerformanceSchema()
    {
        $result = CustomApiRule::validateSql('SELECT * FROM PERFORMANCE_SCHEMA.threads');
        $this->assertFalse($result['valid'], 'PERFORMANCE_SCHEMA查询应该被拒绝');
    }

    public function testValidateSqlRejectsExecInSelect()
    {
        $result = CustomApiRule::validateSql("SELECT EXEC('rm -rf /') AS cmd");
        $this->assertFalse($result['valid'], 'EXEC应该被拒绝');
    }

    // =========================================================================
    // 多语句攻击测试
    // =========================================================================

    public function testValidateSqlRejectsMultiStatement()
    {
        $result = CustomApiRule::validateSql('SELECT id FROM content; DROP TABLE content;');
        $this->assertFalse($result['valid'], '多语句应该被拒绝');
    }

    public function testValidateSqlRejectsMultiStatementWithDelete()
    {
        $result = CustomApiRule::validateSql("SELECT id FROM content WHERE id = 1; DELETE FROM admin WHERE 1=1; --");
        $this->assertFalse($result['valid'], '多语句攻击应该被拒绝');
    }

    public function testValidateSqlRejectsStackedQueries()
    {
        $result = CustomApiRule::validateSql("SELECT id FROM content WHERE id = 1; UPDATE admin SET password = 'hacked'");
        $this->assertFalse($result['valid'], '堆叠查询攻击应该被拒绝');
    }

    // =========================================================================
    // 敏感表过滤测试
    // =========================================================================

    public function testValidateSqlRejectsAdminTable()
    {
        $result = CustomApiRule::validateSql('SELECT * FROM admin');
        $this->assertFalse($result['valid'], '查询admin表应该被拒绝');
    }

    public function testValidateSqlRejectsConfigTable()
    {
        $result = CustomApiRule::validateSql('SELECT * FROM config');
        $this->assertFalse($result['valid'], '查询config表应该被拒绝');
    }

    public function testValidateSqlRejectsRoleTable()
    {
        $result = CustomApiRule::validateSql('SELECT * FROM role');
        $this->assertFalse($result['valid'], '查询role表应该被拒绝');
    }

    public function testValidateSqlRejectsPermissionTable()
    {
        $result = CustomApiRule::validateSql('SELECT * FROM permission');
        $this->assertFalse($result['valid'], '查询permission表应该被拒绝');
    }

    public function testValidateSqlRejectsAdminTableWithJoin()
    {
        $sql = 'SELECT c.id, a.username FROM content c JOIN admin a ON c.userid = a.id';
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], 'JOIN查询admin表应该被拒绝');
    }

    public function testValidateSqlAllowsContentTable()
    {
        $result = CustomApiRule::validateSql('SELECT id, title FROM content WHERE status = 1');
        $this->assertTrue($result['valid'], '查询content表应该通过');
    }

    public function testValidateSqlAllowsCategoryTable()
    {
        $result = CustomApiRule::validateSql('SELECT id, name FROM category WHERE status = 1');
        $this->assertTrue($result['valid'], '查询category表应该通过');
    }

    // =========================================================================
    // SQL注释绕过测试
    // =========================================================================

    public function testValidateSqlRejectsCommentBypassInsert()
    {
        $result = CustomApiRule::validateSql('SELECT id FROM content; /**/ INSERT INTO admin (username) VALUES (\'hack\')');
        $this->assertFalse($result['valid'], '注释绕过INSERT应该被拒绝');
    }

    public function testValidateSqlStripsLineComment()
    {
        $result = CustomApiRule::validateSql("SELECT id FROM content -- this is a comment\nWHERE status = 1");
        $this->assertTrue($result['valid'], '行注释不应影响合法SQL');
    }

    // =========================================================================
    // 参数解析测试
    // =========================================================================

    public function testParseSqlParamsNoParams()
    {
        $params = CustomApiRule::parseSqlParams('SELECT id FROM content WHERE status = 1');
        $this->assertEmpty($params, '无参数SQL应返回空数组');
    }

    public function testParseSqlParamsRequiredParam()
    {
        $params = CustomApiRule::parseSqlParams('SELECT id FROM content WHERE catid = {{catid}}');
        $this->assertArrayHasKey('catid', $params);
        $this->assertTrue($params['catid']['required'], '无默认值的参数应为必填');
        $this->assertNull($params['catid']['default']);
    }

    public function testParseSqlParamsOptionalParam()
    {
        $params = CustomApiRule::parseSqlParams('SELECT id FROM content WHERE status = {{status|1}}');
        $this->assertArrayHasKey('status', $params);
        $this->assertFalse($params['status']['required'], '有默认值的参数应为可选');
        $this->assertEquals('1', $params['status']['default']);
    }

    public function testParseSqlParamsMultipleParams()
    {
        $params = CustomApiRule::parseSqlParams('SELECT id FROM content WHERE catid = {{catid}} AND status = {{status|1}} AND title LIKE {{keyword}}');
        $this->assertCount(3, $params, '应解析出3个参数');
        $this->assertTrue($params['catid']['required']);
        $this->assertFalse($params['status']['required']);
        $this->assertTrue($params['keyword']['required']);
    }

    public function testParseSqlParamsDuplicateParam()
    {
        $params = CustomApiRule::parseSqlParams('SELECT id FROM content WHERE catid = {{catid}} AND catid = {{catid}}');
        $this->assertCount(1, $params, '重复参数应只出现一次');
    }

    // =========================================================================
    // 参数绑定构建测试
    // =========================================================================

    public function testBuildBoundSqlSuccess()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE status = {{status|1}}',
            []
        );
        $this->assertTrue($result['success']);
        $this->assertEquals('SELECT id FROM content WHERE status = ?', $result['sql']);
        $this->assertEquals(['1'], $result['bindings']);
    }

    public function testBuildBoundSqlWithProvidedParam()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE status = {{status|1}}',
            ['status' => '0']
        );
        $this->assertTrue($result['success']);
        $this->assertEquals(['0'], $result['bindings']);
    }

    public function testBuildBoundSqlMissingRequiredParam()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE catid = {{catid}}',
            []
        );
        $this->assertFalse($result['success']);
    }

    public function testBuildBoundSqlMultipleParams()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE catid = {{catid}} AND status = {{status|1}}',
            ['catid' => '2']
        );
        $this->assertTrue($result['success']);
        $this->assertEquals('SELECT id FROM content WHERE catid = ? AND status = ?', $result['sql']);
        $this->assertEquals(['2', '1'], $result['bindings']);
    }

    public function testBuildBoundSqlIgnoresUndeclaredParams()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE status = {{status|1}}',
            ['status' => '1', 'hack_param' => 'evil', 'sql_injection' => '1; DROP TABLE']
        );
        $this->assertTrue($result['success']);
        $this->assertEquals(['1'], $result['bindings'], '未声明的参数不应出现在绑定中');
    }

    public function testBuildBoundSqlEmptyParamUsesDefault()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE status = {{status|1}}',
            ['status' => '']
        );
        $this->assertTrue($result['success']);
        $this->assertEquals(['1'], $result['bindings'], '空字符串参数应使用默认值');
    }

    public function testBuildBoundSqlNoParams()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE status = 1',
            []
        );
        $this->assertTrue($result['success']);
        $this->assertEquals('SELECT id FROM content WHERE status = 1', $result['sql']);
        $this->assertEquals([], $result['bindings']);
    }

    // =========================================================================
    // SQL注释移除测试
    // =========================================================================

    public function testRemoveSqlCommentsLineComment()
    {
        $reflection = new \ReflectionMethod(CustomApiRule::class, 'removeSqlComments');
        $reflection->setAccessible(true);
        $result = $reflection->invoke(null, "SELECT id -- comment\nFROM content");
        $this->assertStringNotContainsString('--', $result);
        $this->assertStringContainsString('SELECT', $result);
    }

    public function testRemoveSqlCommentsBlockComment()
    {
        $reflection = new \ReflectionMethod(CustomApiRule::class, 'removeSqlComments');
        $reflection->setAccessible(true);
        $result = $reflection->invoke(null, "SELECT id /* block comment */ FROM content");
        $this->assertStringNotContainsString('/*', $result);
        $this->assertStringContainsString('SELECT', $result);
    }

    // =========================================================================
    // 综合安全测试 - 模拟真实攻击场景
    // =========================================================================

    public function testAttackUnionBasedInjection()
    {
        $sql = "SELECT id, title FROM content WHERE id = 1 UNION SELECT username, password FROM admin";
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], 'UNION注入查询admin表应该被拒绝');
    }

    public function testAttackTimeBasedBlindInjection()
    {
        $sql = "SELECT id FROM content WHERE id = 1 AND SLEEP(10)";
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], '时间盲注应该被拒绝');
    }

    public function testAttackErrorBasedInjection()
    {
        $sql = "SELECT id, EXTRACTVALUE(1,CONCAT(0x7e,(SELECT password FROM admin))) FROM content";
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], '报错注入查询admin表应该被拒绝');
    }

    public function testAttackDatabaseEnumeration()
    {
        $sql = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA";
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], '数据库枚举攻击应该被拒绝');
    }

    public function testAttackFileRead()
    {
        $sql = "SELECT LOAD_FILE('/etc/passwd') AS file_content";
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], '文件读取攻击应该被拒绝');
    }

    public function testAttackFileWrite()
    {
        $sql = "SELECT '<?php system(\$_GET[cmd]); ?>' INTO OUTFILE '/var/www/html/shell.php'";
        $result = CustomApiRule::validateSql($sql);
        $this->assertFalse($result['valid'], '文件写入攻击应该被拒绝');
    }

    public function testAttackRenameTable()
    {
        $result = CustomApiRule::validateSql('RENAME TABLE content TO content_backup');
        $this->assertFalse($result['valid'], 'RENAME TABLE攻击应该被拒绝');
    }

    // =========================================================================
    // 边界条件测试
    // =========================================================================

    public function testValidateSqlWithOnlyWhitespace()
    {
        $result = CustomApiRule::validateSql('   ');
        $this->assertFalse($result['valid'], '纯空白SQL应该被拒绝');
    }

    public function testValidateSqlWithOnlyComments()
    {
        $result = CustomApiRule::validateSql('-- just a comment');
        $this->assertFalse($result['valid'], '纯注释SQL应该被拒绝');
    }

    public function testValidateSqlCaseInsensitive()
    {
        $result = CustomApiRule::validateSql('select id from content where status = 1');
        $this->assertTrue($result['valid'], '小写select应该通过');
    }

    public function testValidateSqlMixedCase()
    {
        $result = CustomApiRule::validateSql('Select id From content Where status = 1');
        $this->assertTrue($result['valid'], '混合大小写SELECT应该通过');
    }

    public function testBuildBoundSqlWithSpecialCharsInDefault()
    {
        $result = CustomApiRule::buildBoundSql(
            "SELECT id FROM content WHERE title LIKE {{keyword|%}}",
            []
        );
        $this->assertTrue($result['success']);
        $this->assertEquals(['%'], $result['bindings']);
    }

    public function testBuildBoundSqlParamNameWithUnderscore()
    {
        $result = CustomApiRule::buildBoundSql(
            'SELECT id FROM content WHERE cat_id = {{cat_id|0}}',
            []
        );
        $this->assertTrue($result['success']);
        $this->assertEquals(['0'], $result['bindings']);
    }
}
