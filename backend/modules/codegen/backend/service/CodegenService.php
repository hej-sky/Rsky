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

class CodegenService
{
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

        $sqlGenerator = new SqlGenerator();
        $sqlResult = $sqlGenerator->generate($config, $fields);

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

        Db::name('module')->where('code', $nameEn)->delete();

        $moduleModel = Db::name('module')->where('code', $nameEn)->find();
        if ($moduleModel) {
            $menu = Db::name('menu')->where('parent_id', 0)->where('name', $moduleModel['name'])->find();
            if ($menu) {
                Db::name('menu')->where('parent_id', $menu['id'])->delete();
                Db::name('menu')->where('id', $menu['id'])->delete();
            }
        }

        CodegenInjection::where('generator_id', $id)->delete();

        $codegen->status = 2;
        $codegen->save();

        ModuleCheck::clearCache();

        return ['success' => true, 'message' => '卸载成功'];
    }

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

        $sqlGenerator = new SqlGenerator();
        $sqlResult = $sqlGenerator->generate($config, $fields);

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

    private function toPascalCase(string $name): string
    {
        return str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $name)));
    }
}
