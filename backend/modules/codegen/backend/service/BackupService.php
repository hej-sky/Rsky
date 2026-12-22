<?php

namespace app\modules\codegen\service;

use think\facade\Db;
use think\facade\Log;
use app\middleware\ModuleCheck;
use app\service\AutoRouteService;
use app\modules\codegen\model\Codegen;
use app\modules\codegen\model\CodegenInjection;

/**
 * 代码生成备份服务
 *
 * 提供"生成-卸载"流程中的备份、还原、验证、清理能力。
 * 备份目录结构（位于 runtime/codegen_backup/）：
 * ```
 * {moduleCode}_{timestamp}/
 * ├── manifest.json          # 备份清单（JSON）
 * ├── files/original/        # 原始被修改文件的副本
 * └── database/              # 预留：未来支持数据库快照
 * ```
 *
 * 关键设计：
 * - 备份目录带时间戳，多次生成会保留多个历史版本
 * - manifest.json 是还原流程的唯一依据，必须原子写入
 * - 还原时按"先还原原文件、再删除生成文件、再清空目录"的顺序执行
 * - 目录删除按深度倒序（叶子节点先删），避免父目录非空导致失败
 *
 * @package app\modules\codegen\service
 */
class BackupService
{
    /**
     * 创建备份
     *
     * 根据 codegen_injection 记录，将"modified"类型的原文件复制到备份目录，
     * 并将"created"类型的文件路径记录到 manifest.json（不复制内容）。
     * 同时记录 module/menu 表的相关 ID，便于卸载时清理。
     *
     * @param int $generatorId Codegen 配置主键
     * @return array 成功时 ['success' => true, 'backup_path' => string]，
     *               失败时 ['success' => false, 'message' => string]
     */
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

    /**
     * 从备份还原
     *
     * 读取 manifest.json，依次执行：
     * 1. 将 files/original 下的备份文件复制回原路径
     * 2. 删除 codegen_injection 记录中标记为"created"的文件
     *    （先清除注入标记 [CODEGEN-START/END]，再 unlink）
     * 3. 删除空的子目录（按深度倒序）
     * 4. 删除数据库中对应的 menu、module 记录
     * 5. 清理模块缓存
     *
     * @param int $generatorId Codegen 配置主键
     * @return array 成功时 ['success' => true]，
     *               失败时 ['success' => false, 'message' => string]
     */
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

        // 修复：此类实际位于 app\middleware\ModuleCheck，原写法 app\common\utils\ModuleCheck
        // 不存在（class_exists 永远为 false），导致卸载后路由/模块缓存未清理，
        // 最长 1h（module_check）～ 24h（autoroute）内仍命中旧缓存。
        ModuleCheck::clearCache();
        AutoRouteService::clearCache();

        return ['success' => true];
    }

    /**
     * 清除文件中的代码生成注入标记
     *
     * 形如：
     * ```
     * [CODEGEN-START:myModule]
     * ... 自动注入的代码 ...
     * [CODEGEN-END:myModule]
     * ```
     * 卸载时需要将整段标记连同内部内容一起删除，恢复文件原状。
     *
     * @param string $filePath  目标文件绝对路径
     * @param string $moduleCode 模块标识（用于定位对应的标记）
     * @return bool 写入成功返回 true，文件不存在或写入失败返回 false
     */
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

    /**
     * 获取备份列表
     *
     * 扫描 runtime/codegen_backup/ 下以模块名开头的目录，
     * 读取 manifest.json 汇总后按 backup_time 倒序返回。
     *
     * @param int $generatorId Codegen 配置主键
     * @return array 备份摘要列表，每项包含 path、backup_time、module_code、module_name、status
     */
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

    /**
     * 验证备份完整性
     *
     * 检查 manifest 中列出的 modified_files 在备份目录中是否全部存在。
     * 不检查 created_files（创建型文件不在备份中）。
     *
     * @param int $generatorId Codegen 配置主键
     * @return array 完整时 ['valid' => true, 'message' => '备份完整']，
     *               缺失时 ['valid' => false, 'message' => ..., 'missing_files' => array]
     */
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

    /**
     * 删除代码生成器创建的文件
     *
     * 与 restoreFromBackup 不同：本方法不读 manifest，
     * 直接根据 codegen_injection 表中 file_type='created' 的记录物理删除文件。
     * 通常在备份不可用或还原失败时作为兜底手段调用。
     *
     * @param int $generatorId Codegen 配置主键
     * @return array 包含 success、deleted_files、failed_files 三个键
     */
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

    /**
     * 判断是否存在有效备份
     *
     * 依据 codegen.backup_path 字段是否非空且目录存在。
     * 用于在卸载前快速判断是否走"还原"分支还是"硬删"分支。
     *
     * @param int $generatorId Codegen 配置主键
     * @return bool 存在有效备份返回 true
     */
    public function hasBackup(int $generatorId): bool
    {
        $generator = Codegen::find($generatorId);
        if (!$generator || !$generator->backup_path) {
            return false;
        }
        return is_dir($generator->backup_path);
    }

    /**
     * 彻底清理模块相关的所有目录与记录
     *
     * 物理删除三处目录：
     * - backend/modules/{moduleCode}/
     * - admin/src/views/modules/{moduleCode}/
     * - frontend/src/views/modules/{moduleCode}/
     * 同时删除 module 表中对应记录。
     *
     * @param string $moduleCode 模块标识
     * @return array 包含 success、deleted、failed 三个键
     */
    public function cleanupModule(string $moduleCode): array
    {
        // 安全（2026-12-21）：moduleCode 会拼进下面要递归删除的三个目录路径，
        // 必须是合法标识符，防止 path traversal（如 ../xxx）误删其他目录。
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $moduleCode)) {
            return [
                'success' => false,
                'deleted' => [],
                'failed' => [],
                'message' => '模块标识不合法，已拒绝清理',
            ];
        }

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

    /**
     * 递归删除目录
     *
     * 工具方法，先删除目录内所有文件与子目录，
     * 最后调用 rmdir 删除目录本身。
     *
     * @param string $dir 目标目录绝对路径
     * @return bool 成功删除返回 true，目录不存在返回 false
     */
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

    /**
     * 判断目录是否为空
     *
     * 仅含 . 和 .. 时视为空目录，可安全 rmdir。
     * 目录不存在时返回 false（不要错误地将其当作可删除的空目录处理）。
     *
     * @param string $dir 目录绝对路径
     * @return bool 空目录返回 true，目录不存在或扫描失败返回 false
     */
    private function isDirEmpty(string $dir): bool
    {
        // 防御：scandir() 在目录不存在时返回 false（并产生 warning）
        if (!is_dir($dir)) {
            return false;
        }
        $entries = scandir($dir);
        if ($entries === false) {
            // 权限不足或被并发删除等异常场景
            return false;
        }
        foreach ($entries as $entry) {
            if ($entry !== '.' && $entry !== '..') {
                return false;
            }
        }
        return true;
    }
}
