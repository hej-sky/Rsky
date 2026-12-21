<?php

namespace app\modules\codegen\service;

use app\modules\codegen\model\Codegen;
use app\modules\codegen\model\CodegenField;
use app\modules\codegen\model\CodegenInjection;
use app\modules\codegen\service\BackupService;
use app\modules\codegen\generator\SqlGenerator;
use app\modules\codegen\generator\BackendGenerator;
use app\modules\codegen\generator\FrontendGenerator;
use app\middleware\ModuleCheck;
use think\facade\Db;
use think\facade\Log;

/**
 * 代码生成服务
 *
 * 协调 SQL、Backend、Frontend 三类生成器，并负责：
 * - 生成前的清理与备份
 * - 写入文件（Controller、Model、SQL、Vue）
 * - 执行安装 SQL（建表、菜单注册等）
 * - 写入 codegen_injection 记录，便于后续卸载
 * - 生成后清理模块缓存
 *
 * 状态机（与 Codegen.status 字段对应）：
 * - 0=未生成：初始状态
 * - 1=已生成：generate() 执行后置位
 * - 2=已卸载：uninstall() 执行后置位
 *
 * 关键设计：
 * - 安装/卸载 SQL 使用 Db::execute()（而非 PDO 原生事务），
 *   避免 DDL 语句在事务中触发 "no active transaction" 错误
 * - 所有文件路径均通过 root_path() / '..' 拼接，
 *   不依赖 chdir，保证 CLI 与 HTTP 入口下行为一致
 *
 * @package app\modules\codegen\service
 */
class CodegenService
{
    /**
     * 执行代码生成
     *
     * 完整流程：
     * 1. 校验模块标识唯一性
     * 2. 清理同名历史模块目录（如有）
     * 3. 创建备份（写入 runtime/codegen_backup/）
     * 4. 调用三类生成器得到代码字符串
     * 5. 写入文件到 modules/{name}/ 与 admin/frontend 对应目录
     * 6. 执行 install.sql（建表 + 菜单注册）
     * 7. 写入 module 表与 codegen_injection 追踪记录
     * 8. 标记 status=1、清理模块缓存
     *
     * @param int $id Codegen 配置主键
     * @return array 统一返回格式：['success' => bool, 'message' => string]
     */
    public function generate(int $id): array
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return ['success' => false, 'message' => '代码生成配置不存在'];
        }

        $fields = CodegenField::where('generator_id', $id)->order('sort', 'asc')->select()->toArray();

        $nameEn = $codegen->name_en;
        $tableName = $codegen->table_name;

        $existingModule = Db::name('module')->where('code', $nameEn)->find();
        if ($existingModule) {
            return ['success' => false, 'message' => '模块标识已存在，表名冲突'];
        }

        $moduleDir = root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn;
        if (is_dir($moduleDir)) {
            // 对于同一个代码生成器配置，直接清理旧目录
            $backupService = new BackupService();
            $cleanupResult = $backupService->cleanupModule($nameEn);
            if (!$cleanupResult['success']) {
                Log::warning('清理旧模块目录失败：' . json_encode($cleanupResult));
            }
            
            // 再次检查目录
            if (is_dir($moduleDir)) {
                return ['success' => false, 'message' => "模块目录已存在，请先手动删除目录: {$moduleDir} 或使用清理工具"];
            }
        }

        $backupService = new BackupService();
        $backupResult = $backupService->createBackup($id);
        if (!$backupResult['success']) {
            return ['success' => false, 'message' => '备份创建失败：' . ($backupResult['message'] ?? '')];
        }

        $config = [
            'name_en' => $codegen->name_en,
            'name_zh' => $codegen->name_zh,
            'table_name' => $codegen->table_name,
            'table_comment' => $codegen->table_comment,
            'icon' => $codegen->icon,
            'search_fields' => $codegen->search_fields,
        ];

        try {
            $sqlGenerator = new SqlGenerator();
            $sqlResult = $sqlGenerator->generate($config, $fields);
        } catch (\InvalidArgumentException $e) {
            return ['success' => false, 'message' => '代码生成配置非法：' . $e->getMessage()];
        }

        $backendGenerator = new BackendGenerator();
        $backendResult = $backendGenerator->generate($config, $fields);

        $frontendGenerator = new FrontendGenerator();
        $frontendResult = $frontendGenerator->generate($config, $fields);

        try {
            $this->writeGeneratedFiles($nameEn, $backendResult, $frontendResult, $sqlResult);
        } catch (\Exception $e) {
            Log::error('代码生成写入文件失败：' . $e->getMessage());
            return ['success' => false, 'message' => '写入文件失败：' . $e->getMessage()];
        }

        try {
            Log::info('准备执行的 SQL:' . PHP_EOL . $sqlResult['install_sql']);
            Db::execute($sqlResult['install_sql']);
        } catch (\Exception $e) {
            Log::error('执行install.sql失败：' . $e->getMessage());
            Log::error('失败的 SQL:' . PHP_EOL . $sqlResult['install_sql']);
            return ['success' => false, 'message' => '执行安装SQL失败：' . $e->getMessage()];
        }

        $moduleJson = json_decode($backendResult['module_json'], true);
        if (!$moduleJson) {
            $moduleJson = [
                'code' => $nameEn,
                'name' => $codegen->name_zh,
                'description' => $codegen->table_comment,
                'version' => '1.0.0',
                'author' => 'RskyCMS',
                'icon' => $codegen->icon,
                'sort' => 100,
            ];
        }

        Db::name('module')->insert([
            'code' => $nameEn,
            'name' => $moduleJson['name'] ?? $codegen->name_zh,
            'description' => $moduleJson['description'] ?? $codegen->table_comment,
            'version' => $moduleJson['version'] ?? '1.0.0',
            'author' => $moduleJson['author'] ?? 'RskyCMS',
            'icon' => $moduleJson['icon'] ?? $codegen->icon,
            'is_installed' => 1,
            'status' => 1,
            'sort' => $moduleJson['sort'] ?? 100,
            'is_system' => 0,
            'create_time' => date('Y-m-d H:i:s'),
        ]);

        $injectionFiles = [
            ['file_path' => root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'controller' . DIRECTORY_SEPARATOR . $this->toPascalCase($nameEn) . 'Controller.php', 'file_type' => 'created'],
            ['file_path' => root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'model' . DIRECTORY_SEPARATOR . $this->toPascalCase($nameEn) . '.php', 'file_type' => 'created'],
            ['file_path' => root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'sql' . DIRECTORY_SEPARATOR . 'install.sql', 'file_type' => 'created'],
            ['file_path' => root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'sql' . DIRECTORY_SEPARATOR . 'uninstall.sql', 'file_type' => 'created'],
            ['file_path' => root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR . 'module.json', 'file_type' => 'created'],
        ];

        $adminBasePath = root_path() . '..' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR;
        $injectionFiles[] = ['file_path' => $adminBasePath . 'List.vue', 'file_type' => 'created'];
        $injectionFiles[] = ['file_path' => $adminBasePath . 'Add.vue', 'file_type' => 'created'];

        $frontendBasePath = root_path() . '..' . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR;
        $injectionFiles[] = ['file_path' => $frontendBasePath . $this->toPascalCase($nameEn) . 'List.vue', 'file_type' => 'created'];
        $injectionFiles[] = ['file_path' => $frontendBasePath . $this->toPascalCase($nameEn) . 'Detail.vue', 'file_type' => 'created'];

        foreach ($injectionFiles as $injection) {
            CodegenInjection::create([
                'generator_id' => $id,
                'file_path' => $injection['file_path'],
                'file_type' => $injection['file_type'],
            ]);
        }

        $codegen->status = 1;
        $codegen->save();

        ModuleCheck::clearCache();

        return ['success' => true, 'message' => '代码生成成功'];
    }

    /**
     * 卸载已生成的模块
     *
     * 流程：
     * 1. 尝试从备份还原原文件（若有备份且还原成功，跳过物理删除）
     * 2. 若无备份或还原失败，调用 deleteCreatedFiles 物理删除
     * 3. keepData=false 时执行 uninstall.sql 删表
     * 4. 清理模块目录（modules/{name}/、admin/、frontend/）
     * 5. 删除 module/menu/injection 记录
     * 6. 标记 status=2、清理模块缓存
     *
     * @param int  $id       Codegen 配置主键
     * @param bool $keepData 是否保留数据库表（true 时跳过 uninstall.sql）
     * @return array 统一返回格式：['success' => bool, 'message' => string]
     */
    public function uninstall(int $id, bool $keepData = false): array
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return ['success' => false, 'message' => '代码生成配置不存在'];
        }

        $nameEn = $codegen->name_en;

        $backupService = new BackupService();
        $restoreResult = $backupService->restoreFromBackup($id);
        if (!$restoreResult['success']) {
            Log::warning('还原备份失败：' . ($restoreResult['message'] ?? ''));
            $deleteResult = $backupService->deleteCreatedFiles($id);
            if (!$deleteResult['success']) {
                Log::warning('删除生成文件失败：' . json_encode($deleteResult['failed_files']));
            }
        }

        if (!$keepData) {
            $uninstallSqlPath = root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'sql' . DIRECTORY_SEPARATOR . 'uninstall.sql';
            if (file_exists($uninstallSqlPath)) {
                $uninstallSql = file_get_contents($uninstallSqlPath);
                try {
                    Db::execute($uninstallSql);
                } catch (\Exception $e) {
                    Log::error('执行uninstall.sql失败：' . $e->getMessage());
                }
            }
        }

        $cleanupResult = $backupService->cleanupModule($nameEn);
        if (!$cleanupResult['success']) {
            Log::warning('清理模块目录失败：' . json_encode($cleanupResult['failed']));
        }

        // 清理后台菜单：
        // 修复（2026-12-21）：原实现先 delete module 记录、再按 code 去查 module 记录，
        // 永远查不到 → 菜单清理从不执行，卸载后菜单残留。改为先查记录（或回退到 name_zh）再删。
        $moduleRecord = Db::name('module')->where('code', $nameEn)->find();
        $menuName = $moduleRecord['name'] ?? ($codegen->name_zh ?? '');
        if ($menuName !== '') {
            $menu = Db::name('menu')->where('parent_id', 0)->where('name', $menuName)->find();
            if ($menu) {
                Db::name('menu')->where('parent_id', $menu['id'])->delete();
                Db::name('menu')->where('id', $menu['id'])->delete();
            }
        }

        Db::name('module')->where('code', $nameEn)->delete();

        CodegenInjection::where('generator_id', $id)->delete();

        $codegen->status = 2;
        $codegen->save();

        ModuleCheck::clearCache();

        return ['success' => true, 'message' => '卸载成功'];
    }

    /**
     * 预览代码生成结果
     *
     * 不写入任何文件，仅返回三类生成器的输出，
     * 供前端在"生成"按钮前展示给用户确认。
     *
     * @param int $id Codegen 配置主键
     * @return array 包含 success 与 data.data 键，
     *               data.data 是 ['sql' => ..., 'backend' => ..., 'frontend' => ...]
     */
    public function preview(int $id): array
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return ['success' => false, 'message' => '代码生成配置不存在'];
        }

        $fields = CodegenField::where('generator_id', $id)->order('sort', 'asc')->select()->toArray();

        $config = [
            'name_en' => $codegen->name_en,
            'name_zh' => $codegen->name_zh,
            'table_name' => $codegen->table_name,
            'table_comment' => $codegen->table_comment,
            'icon' => $codegen->icon,
            'search_fields' => $codegen->search_fields,
        ];

        try {
            $sqlGenerator = new SqlGenerator();
            $sqlResult = $sqlGenerator->generate($config, $fields);
        } catch (\InvalidArgumentException $e) {
            return ['success' => false, 'message' => '代码生成配置非法：' . $e->getMessage()];
        }

        $backendGenerator = new BackendGenerator();
        $backendResult = $backendGenerator->generate($config, $fields);

        $frontendGenerator = new FrontendGenerator();
        $frontendResult = $frontendGenerator->generate($config, $fields);

        return [
            'success' => true,
            'data' => [
                'sql' => $sqlResult,
                'backend' => $backendResult,
                'frontend' => $frontendResult,
            ],
        ];
    }

    /**
     * 写入生成的文件到磁盘
     *
     * 自动创建所需的子目录（controller、model、sql、admin/frontend 模块目录），
     * 文件权限统一 0755。所有写入失败会向上抛异常由调用方处理。
     *
     * @param string $nameEn         模块英文标识（决定目录名）
     * @param array  $backendResult  BackendGenerator 的输出
     * @param array  $frontendResult FrontendGenerator 的输出
     * @param array  $sqlResult      SqlGenerator 的输出
     * @return void
     * @throws \Exception 文件写入失败时抛出
     */
    private function writeGeneratedFiles(string $nameEn, array $backendResult, array $frontendResult, array $sqlResult): void
    {
        $moduleBaseDir = root_path() . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR;
        $backendDir = $moduleBaseDir . 'backend' . DIRECTORY_SEPARATOR;
        $controllerDir = $backendDir . 'controller' . DIRECTORY_SEPARATOR;
        $modelDir = $backendDir . 'model' . DIRECTORY_SEPARATOR;
        $sqlDir = $backendDir . 'sql' . DIRECTORY_SEPARATOR;

        if (!is_dir($controllerDir)) {
            mkdir($controllerDir, 0755, true);
        }
        if (!is_dir($modelDir)) {
            mkdir($modelDir, 0755, true);
        }
        if (!is_dir($sqlDir)) {
            mkdir($sqlDir, 0755, true);
        }

        file_put_contents($controllerDir . $this->toPascalCase($nameEn) . 'Controller.php', $backendResult['controller']);
        file_put_contents($modelDir . $this->toPascalCase($nameEn) . '.php', $backendResult['model']);
        file_put_contents($sqlDir . 'install.sql', $sqlResult['install_sql']);
        file_put_contents($sqlDir . 'uninstall.sql', $sqlResult['uninstall_sql']);
        file_put_contents($moduleBaseDir . 'module.json', $backendResult['module_json']);

        $adminDir = root_path() . '..' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR;
        if (!is_dir($adminDir)) {
            mkdir($adminDir, 0755, true);
        }

        file_put_contents($adminDir . 'List.vue', $frontendResult['list_vue']);
        file_put_contents($adminDir . 'Add.vue', $frontendResult['add_vue']);

        $frontendSiteDir = root_path() . '..' . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $nameEn . DIRECTORY_SEPARATOR;
        if (!is_dir($frontendSiteDir)) {
            mkdir($frontendSiteDir, 0755, true);
        }

        $pascalName = $this->toPascalCase($nameEn);
        file_put_contents($frontendSiteDir . $pascalName . 'List.vue', $frontendResult['site_list_vue']);
        file_put_contents($frontendSiteDir . $pascalName . 'Detail.vue', $frontendResult['site_detail_vue']);
    }

    /**
     * 字符串转 PascalCase
     *
     * 将下划线或短横线分隔的字符串转为 PascalCase，
     * 例如 "user_profile" -> "UserProfile"，"tag-list" -> "TagList"。
     *
     * @param string $name 源字符串
     * @return string PascalCase 形式
     */
    private function toPascalCase(string $name): string
    {
        return str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $name)));
    }
}
