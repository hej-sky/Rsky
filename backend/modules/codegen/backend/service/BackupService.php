<?php

namespace app\modules\codegen\service;

use think\facade\Db;
use think\facade\Log;
use app\modules\codegen\model\Codegen;
use app\modules\codegen\model\CodegenInjection;

class BackupService
{
    public function createBackup(int $generatorId): array
    {
        $generator = Codegen::find($generatorId);
        if (!$generator) {
            return ['success' => false, 'message' => '代码生成器记录不存在'];
        }

        $timestamp = date('YmdHis');
        $backupDir = runtime_path() . 'codegen_backup' . DIRECTORY_SEPARATOR . $generator->name_en . '_' . $timestamp . DIRECTORY_SEPARATOR;
        $filesDir = $backupDir . 'files' . DIRECTORY_SEPARATOR . 'original' . DIRECTORY_SEPARATOR;
        $databaseDir = $backupDir . 'database' . DIRECTORY_SEPARATOR;

        if (!is_dir($filesDir)) {
            mkdir($filesDir, 0755, true);
        }
        if (!is_dir($databaseDir)) {
            mkdir($databaseDir, 0755, true);
        }

        $modifiedFiles = [];
        $createdFiles = [];
        $createdDirectories = [];

        $injections = CodegenInjection::where('generator_id', $generatorId)->select();
        foreach ($injections as $injection) {
            $filePath = $injection->file_path;
            if ($injection->file_type === 'modified' && file_exists($filePath)) {
                $relativePath = ltrim(str_replace(root_path(), '', $filePath), DIRECTORY_SEPARATOR);
                $backupFilePath = $filesDir . $relativePath;
                $backupFileDir = dirname($backupFilePath);
                if (!is_dir($backupFileDir)) {
                    mkdir($backupFileDir, 0755, true);
                }
                copy($filePath, $backupFilePath);
                $modifiedFiles[] = $relativePath;
            }
            if ($injection->file_type === 'created') {
                $relativePath = ltrim(str_replace(root_path(), '', $filePath), DIRECTORY_SEPARATOR);
                $createdFiles[] = $relativePath;
                $dirPath = dirname($relativePath);
                if ($dirPath && !in_array($dirPath, $createdDirectories)) {
                    $createdDirectories[] = $dirPath;
                }
            }
        }

        $menuMaxId = Db::name('menu')->max('id') ?? 0;
        $moduleMaxId = Db::name('module')->max('id') ?? 0;

        $parentMenu = Db::name('menu')->where('parent_id', 0)->where('name', $generator->name_zh)->find();
        $menuIds = [];
        if ($parentMenu) {
            $menuIds = Db::name('menu')->where('parent_id', $parentMenu['id'])->column('id');
            $menuIds[] = $parentMenu['id'];
        }
        $moduleRecord = Db::name('module')->where('code', $generator->name_en)->find();

        $manifest = [
            'module_code' => $generator->name_en,
            'module_name' => $generator->name_zh,
            'backup_time' => date('Y-m-d H:i:s'),
            'version' => '1.0.0',
            'status' => $generator->status,
            'modified_files' => $modifiedFiles,
            'created_files' => $createdFiles,
            'created_directories' => $createdDirectories,
            'database_changes' => [
                'created_tables' => [],
                'menu_ids' => $menuIds,
                'module_id' => $moduleRecord ? $moduleRecord['id'] : null,
            ],
        ];

        file_put_contents($backupDir . 'manifest.json', json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        $generator->backup_path = $backupDir;
        $generator->save();

        return ['success' => true, 'backup_path' => $backupDir];
    }

    public function restoreFromBackup(int $generatorId): array
    {
        $generator = Codegen::find($generatorId);
        if (!$generator) {
            return ['success' => false, 'message' => '代码生成器记录不存在'];
        }

        $backupDir = $generator->backup_path;
        if (!$backupDir || !is_dir($backupDir)) {
            return ['success' => false, 'message' => '备份目录不存在'];
        }

        $manifestPath = $backupDir . 'manifest.json';
        if (!file_exists($manifestPath)) {
            return ['success' => false, 'message' => 'manifest.json 不存在'];
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        $filesDir = $backupDir . 'files' . DIRECTORY_SEPARATOR . 'original' . DIRECTORY_SEPARATOR;

        foreach ($manifest['modified_files'] as $relativePath) {
            $backupFilePath = $filesDir . $relativePath;
            $originalFilePath = root_path() . $relativePath;
            if (file_exists($backupFilePath)) {
                $originalDir = dirname($originalFilePath);
                if (!is_dir($originalDir)) {
                    mkdir($originalDir, 0755, true);
                }
                copy($backupFilePath, $originalFilePath);
            }
        }

        foreach ($manifest['created_files'] as $relativePath) {
            $filePath = root_path() . $relativePath;
            if (file_exists($filePath)) {
                $this->removeInjectionMarkers($filePath, $manifest['module_code']);
                unlink($filePath);
            }
        }

        if (!empty($manifest['created_directories'])) {
            $sortedDirs = $manifest['created_directories'];
            usort($sortedDirs, function ($a, $b) {
                return substr_count($b, DIRECTORY_SEPARATOR) - substr_count($a, DIRECTORY_SEPARATOR);
            });
            foreach ($sortedDirs as $relativePath) {
                $dirPath = root_path() . $relativePath;
                if (is_dir($dirPath) && $this->isDirEmpty($dirPath)) {
                    rmdir($dirPath);
                }
            }
        }

        if (!empty($manifest['database_changes']['menu_ids'])) {
            Db::name('menu')->where('id', 'in', $manifest['database_changes']['menu_ids'])->delete();
        }
        if (!empty($manifest['database_changes']['module_id'])) {
            Db::name('module')->where('id', $manifest['database_changes']['module_id'])->delete();
        }

        if (class_exists('app\common\utils\ModuleCheck')) {
            \app\common\utils\ModuleCheck::clearCache();
        }

        return ['success' => true];
    }

    public function removeInjectionMarkers(string $filePath, string $moduleCode): bool
    {
        if (!file_exists($filePath)) {
            return false;
        }

        $content = file_get_contents($filePath);
        $pattern = '/\s*\[CODEGEN-START:\s*' . preg_quote($moduleCode, '/') . '[^\]]*\].*?\[CODEGEN-END:\s*' . preg_quote($moduleCode, '/') . '[^\]]*\]\s*/s';
        $content = preg_replace($pattern, '', $content);

        $result = file_put_contents($filePath, $content);
        return $result !== false;
    }

    public function getBackupList(int $generatorId): array
    {
        $generator = Codegen::find($generatorId);
        if (!$generator) {
            return [];
        }

        $backupBaseDir = runtime_path() . 'codegen_backup' . DIRECTORY_SEPARATOR;
        if (!is_dir($backupBaseDir)) {
            return [];
        }

        $list = [];
        $prefix = $generator->name_en . '_';
        $dirs = glob($backupBaseDir . $prefix . '*');
        foreach ($dirs as $dir) {
            $manifestPath = $dir . DIRECTORY_SEPARATOR . 'manifest.json';
            if (file_exists($manifestPath)) {
                $manifest = json_decode(file_get_contents($manifestPath), true);
                $list[] = [
                    'path' => $dir,
                    'backup_time' => $manifest['backup_time'] ?? '',
                    'module_code' => $manifest['module_code'] ?? '',
                    'module_name' => $manifest['module_name'] ?? '',
                    'status' => $manifest['status'] ?? '',
                ];
            }
        }

        usort($list, function ($a, $b) {
            return strtotime($b['backup_time']) - strtotime($a['backup_time']);
        });

        return $list;
    }

    public function verifyBackup(int $generatorId): array
    {
        $generator = Codegen::find($generatorId);
        if (!$generator) {
            return ['valid' => false, 'message' => '代码生成器记录不存在'];
        }

        $backupDir = $generator->backup_path;
        if (!$backupDir || !is_dir($backupDir)) {
            return ['valid' => false, 'message' => '备份目录不存在'];
        }

        $manifestPath = $backupDir . 'manifest.json';
        if (!file_exists($manifestPath)) {
            return ['valid' => false, 'message' => 'manifest.json 不存在'];
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);
        $filesDir = $backupDir . 'files' . DIRECTORY_SEPARATOR . 'original' . DIRECTORY_SEPARATOR;

        $missingFiles = [];
        foreach ($manifest['modified_files'] as $relativePath) {
            $backupFilePath = $filesDir . $relativePath;
            if (!file_exists($backupFilePath)) {
                $missingFiles[] = $relativePath;
            }
        }

        if (!empty($missingFiles)) {
            return ['valid' => false, 'message' => '备份文件缺失', 'missing_files' => $missingFiles];
        }

        return ['valid' => true, 'message' => '备份完整'];
    }

    public function deleteCreatedFiles(int $generatorId): array
    {
        $generator = Codegen::find($generatorId);
        if (!$generator) {
            return ['success' => false, 'message' => '代码生成器记录不存在'];
        }

        $injections = CodegenInjection::where('generator_id', $generatorId)
            ->where('file_type', 'created')
            ->select();

        $deletedFiles = [];
        $failedFiles = [];
        $directories = [];

        foreach ($injections as $injection) {
            $filePath = $injection->file_path;
            if (file_exists($filePath)) {
                $this->removeInjectionMarkers($filePath, $generator->name_en);
                if (unlink($filePath)) {
                    $deletedFiles[] = $filePath;
                    $dirPath = dirname($filePath);
                    if (!in_array($dirPath, $directories)) {
                        $directories[] = $dirPath;
                    }
                } else {
                    $failedFiles[] = $filePath;
                }
            }
        }

        usort($directories, function ($a, $b) {
            return substr_count($b, DIRECTORY_SEPARATOR) - substr_count($a, DIRECTORY_SEPARATOR);
        });
        foreach ($directories as $dirPath) {
            if (is_dir($dirPath) && $this->isDirEmpty($dirPath)) {
                rmdir($dirPath);
            }
        }

        return [
            'success' => true,
            'deleted_files' => $deletedFiles,
            'failed_files' => $failedFiles,
        ];
    }

    public function hasBackup(int $generatorId): bool
    {
        $generator = Codegen::find($generatorId);
        if (!$generator || !$generator->backup_path) {
            return false;
        }
        return is_dir($generator->backup_path);
    }

    public function cleanupModule(string $moduleCode): array
    {
        $moduleDir = root_path() . 'modules' . DIRECTORY_SEPARATOR . $moduleCode;
        $adminDir = root_path() . '..' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $moduleCode . DIRECTORY_SEPARATOR;
        $frontendDir = root_path() . '..' . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $moduleCode . DIRECTORY_SEPARATOR;
        
        $deleted = [];
        $failed = [];
        
        if (is_dir($moduleDir)) {
            if ($this->deleteDirectory($moduleDir)) {
                $deleted[] = $moduleDir;
            } else {
                $failed[] = $moduleDir;
            }
        }
        
        if (is_dir($adminDir)) {
            if ($this->deleteDirectory($adminDir)) {
                $deleted[] = $adminDir;
            } else {
                $failed[] = $adminDir;
            }
        }
        
        if (is_dir($frontendDir)) {
            if ($this->deleteDirectory($frontendDir)) {
                $deleted[] = $frontendDir;
            } else {
                $failed[] = $frontendDir;
            }
        }
        
        Db::name('module')->where('code', $moduleCode)->delete();
        
        return [
            'success' => empty($failed),
            'deleted' => $deleted,
            'failed' => $failed,
        ];
    }

    private function deleteDirectory(string $dir): bool
    {
        if (!is_dir($dir)) {
            return false;
        }
        
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($path)) {
                $this->deleteDirectory($path);
            } else {
                unlink($path);
            }
        }
        
        return rmdir($dir);
    }

    private function isDirEmpty(string $dir): bool
    {
        $entries = scandir($dir);
        foreach ($entries as $entry) {
            if ($entry !== '.' && $entry !== '..') {
                return false;
            }
        }
        return true;
    }
}
