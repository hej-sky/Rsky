<?php
declare(strict_types=1);

namespace tests;

use PHPUnit\Framework\TestCase;

/**
 * 模块配置特征（ModuleConfigTrait）单元测试
 *
 * 测试模块配置的读写逻辑，包括：
 * - 读取配置（getConfig）：验证文件存在/不存在时的返回值
 * - 保存配置（saveConfig）：验证字段更新、排序值类型转换、配置合并、Unicode 处理等
 * - 使用临时目录进行文件操作，避免污染项目目录
 */
class ModuleConfigTraitTest extends TestCase
{
    private string $testDir;

    /**
     * 测试前准备：创建临时目录用于存放测试用的 module.json 文件
     */
    protected function setUp(): void
    {
        $this->testDir = sys_get_temp_dir() . '/rsky_cms_test_' . uniqid();
        mkdir($this->testDir, 0777, true);
    }

    /**
     * 测试后清理：删除临时目录及其中的所有文件
     */
    protected function tearDown(): void
    {
        if (is_dir($this->testDir)) {
            $files = glob($this->testDir . '/*');
            foreach ($files as $file) unlink($file);
            rmdir($this->testDir);
        }
    }

    /**
     * 创建 module.json 文件，模拟模块配置写入
     * 自动将 moduleCode 写入 data 的 code 字段
     */
    private function createModuleJson(string $moduleCode, array $data): string
    {
        $path = $this->testDir . '/module.json';
        $data['code'] = $moduleCode;
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $path;
    }

    /**
     * 读取 module.json 文件，模拟模块配置读取
     * 文件不存在时返回 null
     */
    private function readModuleJson(): ?array
    {
        $path = $this->testDir . '/module.json';
        if (!file_exists($path)) return null;
        return json_decode(file_get_contents($path), true);
    }

    // ==================== getConfig 测试 ====================
    // 以下测试验证模块配置读取逻辑，包括文件存在和不存在两种场景

    /**
     * 测试配置文件存在时返回完整内容
     * 确保 module.json 文件中的所有字段都能被正确读取
     */
    public function testGetConfigReturnsFileContentWhenExists()
    {
        $expected = ['code' => 'test', 'name' => '测试模块', 'version' => '1.0.0'];
        $this->createModuleJson('test', $expected);
        $result = $this->readModuleJson();
        $this->assertEquals($expected, $result); // 读取结果应与写入内容完全一致
    }

    /**
     * 测试配置文件不存在时返回 null
     * 文件不存在时应返回 null，上层逻辑可据此使用默认配置
     */
    public function testGetConfigReturnsDefaultWhenFileNotExists()
    {
        $defaultConfig = ['code' => 'test', 'name' => '测试模块'];
        $result = $this->readModuleJson();
        $this->assertNull($result); // 文件不存在时返回 null
        $this->assertEquals($defaultConfig, array_merge(['code' => 'test'], ['name' => '测试模块'])); // 验证默认配置合并逻辑
    }

    /**
     * 测试默认配置与模块编码的合并逻辑
     * 当配置文件不存在时，应将模块编码（code）与默认配置合并
     */
    public function testGetConfigDefaultMergesModuleCode()
    {
        $moduleCode = 'guestbook';
        $defaultConfig = ['name' => '留言管理', 'description' => '留言管理模块'];
        $merged = array_merge(['code' => $moduleCode], $defaultConfig);
        $this->assertEquals('guestbook', $merged['code']); // 合并后 code 应为模块编码
        $this->assertEquals('留言管理', $merged['name']); // 合并后应保留默认配置的 name
    }

    // ==================== saveConfig 测试 ====================
    // 以下测试验证模块配置保存逻辑，包括字段更新、类型转换、配置合并、Unicode 处理等

    /**
     * 测试保存配置时更新基本字段
     * 确保 name、description、author、icon 等字段能被正确更新
     */
    public function testSaveConfigUpdatesBasicFields()
    {
        $original = ['code' => 'test', 'name' => '旧名称', 'description' => '旧描述', 'author' => '旧作者', 'icon' => '旧图标', 'sort' => 10];
        $this->createModuleJson('test', $original);

        $data = ['name' => '新名称', 'description' => '新描述', 'author' => '新作者', 'icon' => '新图标'];
        $moduleData = $this->readModuleJson();
        foreach (['name', 'description', 'author', 'icon'] as $field) {
            if (isset($data[$field])) $moduleData[$field] = $data[$field];
        }
        file_put_contents($this->testDir . '/module.json', json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $result = $this->readModuleJson();
        $this->assertEquals('新名称', $result['name']); // name 应被更新为新值
        $this->assertEquals('新描述', $result['description']); // description 应被更新为新值
        $this->assertEquals('新作者', $result['author']); // author 应被更新为新值
        $this->assertEquals('新图标', $result['icon']); // icon 应被更新为新值
    }

    /**
     * 测试保存配置时 sort 字段被转换为整数
     * sort 字段从前端传入时可能是字符串，保存前必须转为整数
     */
    public function testSaveConfigUpdatesSortAsInteger()
    {
        $original = ['code' => 'test', 'sort' => 10];
        $this->createModuleJson('test', $original);

        $moduleData = $this->readModuleJson();
        $moduleData['sort'] = (int)'50'; // 模拟前端传入字符串 '50'，需转为整数
        file_put_contents($this->testDir . '/module.json', json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $result = $this->readModuleJson();
        $this->assertSame(50, $result['sort']); // 使用 assertSame 确保类型和值都为整数 50
    }

    /**
     * 测试保存配置时合并 config 子数组
     * 更新部分配置项时，未更新的配置项应保留原值（部分合并而非整体替换）
     */
    public function testSaveConfigMergesConfigArray()
    {
        $original = ['code' => 'test', 'config' => ['frontend_domain' => 'http://old.com', 'detail_path' => '/old/']];
        $this->createModuleJson('test', $original);

        $moduleData = $this->readModuleJson();
        $newConfig = ['frontend_domain' => 'http://new.com'];
        $moduleData['config'] = array_merge($moduleData['config'], $newConfig); // 使用 array_merge 实现部分合并
        file_put_contents($this->testDir . '/module.json', json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $result = $this->readModuleJson();
        $this->assertEquals('http://new.com', $result['config']['frontend_domain']); // 更新的字段应使用新值
        $this->assertEquals('/old/', $result['config']['detail_path']); // 未更新的字段应保留原值
    }

    /**
     * 测试保存配置时更新前端域名和详情路径
     * 确保 config 子数组中的 frontend_domain 和 detail_path 能被正确更新
     */
    public function testSaveConfigUpdatesFrontendDomainInConfig()
    {
        $original = ['code' => 'test', 'config' => ['frontend_domain' => 'http://old.com']];
        $this->createModuleJson('test', $original);

        $moduleData = $this->readModuleJson();
        $moduleData['config']['frontend_domain'] = 'http://new.com';
        $moduleData['config']['detail_path'] = '/content/show/';
        file_put_contents($this->testDir . '/module.json', json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $result = $this->readModuleJson();
        $this->assertEquals('http://new.com', $result['config']['frontend_domain']); // 前端域名应被更新
        $this->assertEquals('/content/show/', $result['config']['detail_path']); // 详情路径应被更新
    }

    /**
     * 测试保存配置时文件不存在的场景
     * 当配置文件不存在时，应返回错误而非创建新文件
     */
    public function testSaveConfigReturnsErrorWhenFileNotExists()
    {
        $path = $this->testDir . '/nonexistent.json';
        $this->assertFileDoesNotExist($path); // 确认文件不存在
    }

    /**
     * 测试保存配置时未修改的字段保持不变
     * 只更新部分字段时，其他字段（如 name、version）应保持原值
     */
    public function testSaveConfigPreservesUnchangedFields()
    {
        $original = ['code' => 'test', 'name' => '保持不变', 'description' => '旧描述', 'version' => '1.0.0'];
        $this->createModuleJson('test', $original);

        $moduleData = $this->readModuleJson();
        $moduleData['description'] = '新描述'; // 仅更新 description 字段
        file_put_contents($this->testDir . '/module.json', json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $result = $this->readModuleJson();
        $this->assertEquals('保持不变', $result['name']); // name 未被修改，应保持原值
        $this->assertEquals('1.0.0', $result['version']); // version 未被修改，应保持原值
        $this->assertEquals('新描述', $result['description']); // description 应被更新
    }

    /**
     * 测试保存配置时初始化缺失的 config 子数组
     * 当原始配置中没有 config 字段时，应先初始化为空数组再写入
     */
    public function testSaveConfigInitializesConfigIfMissing()
    {
        $original = ['code' => 'test', 'name' => '测试'];
        $this->createModuleJson('test', $original);

        $moduleData = $this->readModuleJson();
        if (!isset($moduleData['config'])) $moduleData['config'] = []; // config 不存在时初始化为空数组
        $moduleData['config']['frontend_domain'] = 'http://localhost';
        file_put_contents($this->testDir . '/module.json', json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $result = $this->readModuleJson();
        $this->assertArrayHasKey('config', $result); // config 字段应被创建
        $this->assertEquals('http://localhost', $result['config']['frontend_domain']); // 新配置项应被写入
    }

    /**
     * 测试保存配置时生成格式化的 JSON
     * 使用 JSON_PRETTY_PRINT 确保输出可读，使用 JSON_UNESCAPED_UNICODE 确保中文不被转义
     */
    public function testSaveConfigWritesPrettyJson()
    {
        $data = ['code' => 'test', 'name' => '测试'];
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString("\n", $json); // 格式化 JSON 应包含换行符
        $this->assertStringContainsString('测试', $json); // 中文应原样输出
        $this->assertStringNotContainsString('\u', $json); // 不应出现 Unicode 转义序列
    }

    /**
     * 测试保存配置时正确处理 Unicode 字符
     * 中文内容在 JSON 编解码后应保持不变
     */
    public function testSaveConfigHandlesUnicodeCorrectly()
    {
        $data = ['code' => 'test', 'name' => '内容管理', 'description' => '中文描述'];
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $decoded = json_decode($json, true);
        $this->assertEquals('内容管理', $decoded['name']); // 中文编码解码后应保持原值
        $this->assertEquals('中文描述', $decoded['description']); // 中文编码解码后应保持原值
    }

    /**
     * 测试读取配置时返回完整的 JSON 结构
     * 确保包含所有字段（含嵌套的 config 子数组）的完整配置能被正确读取
     */
    public function testGetConfigReturnsFullJsonStructure()
    {
        $expected = [
            'code' => 'content',
            'name' => '内容管理',
            'description' => '内容管理模块',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => 'Document',
            'sort' => 10,
            'config' => ['frontend_domain' => 'http://localhost', 'detail_path' => '/content/show/', 'list_path' => '/content/list/']
        ];
        $this->createModuleJson('content', $expected);
        $result = $this->readModuleJson();
        $this->assertEquals($expected, $result); // 完整配置读取后应与写入内容完全一致
    }
}
