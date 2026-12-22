<?php

namespace app\service;

use app\model\Module as ModuleModel;
use app\middleware\ModuleCheck;
use think\facade\Db;
use think\facade\Log;

class ModuleService
{
    protected static function getModuleParentMenuId(): int
    {
        $parentMenu = Db::name('menu')->where('name', '模块管理')->find();
        return $parentMenu ? (int) $parentMenu['id'] : 0;
    }

    protected static function getModuleMenuPaths(): array
    {
        $paths = [];
        ModuleLoader::init();
        $modules = ModuleLoader::discoverModules();
        foreach ($modules as $code => $config) {
            if (!empty($config['menus']) && is_array($config['menus'])) {
                $firstMenu = $config['menus'][0];
                $paths[$code] = $firstMenu['path'];
            } else {
                $paths[$code] = '/module/' . $code;
            }
        }
        return $paths;
    }

    protected static function getModuleMenuComponents(): array
    {
        $components = [];
        ModuleLoader::init();
        $modules = ModuleLoader::discoverModules();
        foreach ($modules as $code => $config) {
            if (!empty($config['menus']) && is_array($config['menus'])) {
                $firstMenu = $config['menus'][0];
                $components[$code] = $firstMenu['component'] ?? '';
            }
        }
        return $components;
    }

    public static function getAvailableModules()
    {
        ModuleLoader::init();
        $discovered = ModuleLoader::discoverModules();
        $dbModules = ModuleModel::column('*', 'code');
        
        $available = [];
        foreach ($discovered as $code => $config) {
            $dbModule = $dbModules[$code] ?? null;
            $available[] = [
                'code' => $code,
                'name' => $config['name'],
                'description' => $config['description'] ?? '',
                'version' => $config['version'] ?? '1.0.0',
                'author' => $config['author'] ?? '',
                'icon' => $config['icon'] ?? '',
                'is_system' => $config['is_system'] ?? 0,
                'is_installed' => $dbModule ? $dbModule['is_installed'] : 0,
                'status' => $dbModule ? $dbModule['status'] : 1,
                'sort' => $config['sort'] ?? 0,
            ];
        }
        
        return $available;
    }

    public static function syncModules()
    {
        ModuleLoader::init();
        return ModuleLoader::syncModulesToDb();
    }

    public static function getModuleInfo(string $code)
    {
        ModuleLoader::init();
        $config = ModuleLoader::loadModuleConfig($code);
        if (!$config) {
            return null;
        }
        
        $dbModule = ModuleModel::where('code', $code)->find();
        
        return [
            'code' => $code,
            'name' => $config['name'],
            'description' => $config['description'] ?? '',
            'version' => $config['version'] ?? '1.0.0',
            'author' => $config['author'] ?? '',
            'icon' => $config['icon'] ?? '',
            'is_system' => $config['is_system'] ?? 0,
            'is_installed' => $dbModule ? $dbModule['is_installed'] : 0,
            'status' => $dbModule ? $dbModule['status'] : 1,
            'sort' => $config['sort'] ?? 0,
            'config' => $config,
        ];
    }

    public static function install(string $code): bool
    {
        ModuleLoader::init();
        
        $module = ModuleModel::getByCode($code);
        if (!$module) {
            Log::error("Module not found in database: {$code}. Please sync modules first.");
            throw new \RuntimeException('模块未同步到数据库，请先点击"同步模块"按钮');
        }

        if ($module->is_installed) {
            Log::warning("Module already installed: {$code}");
            return false;
        }

        $config = ModuleLoader::loadModuleConfig($code);
        if (!$config) {
            Log::error("Module config not found: {$code}");
            return false;
        }

        if (!ModuleLoader::executeSql($code, 'install')) {
            Log::error("Failed to execute install SQL for module: {$code}");
            return false;
        }

        self::createModuleMenu($code);

        $updateResult = Db::name('module')
            ->where('code', $code)
            ->update([
                'is_installed' => 1,
                'install_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s')
            ]);

        if ($updateResult === false) {
            Log::error("Failed to update module status after install: {$code}");
            return false;
        }

        if ($updateResult === 0) {
            Log::warning("No rows updated for module {$code}, check if module exists");
        }

        $updatedModule = ModuleModel::getByCode($code);
        if ($updatedModule && $updatedModule->is_installed != 1) {
            Log::error("Module status not updated in database after install: {$code}");
            return false;
        }

        Log::info("Module installed: {$code}");
        ModuleCheck::clearCache();
        AutoRouteService::clearCache();
        return true;
    }

    public static function uninstall(string $code, bool $keepData = false, bool $backup = false): bool
    {
        $module = ModuleModel::getByCode($code);
        if (!$module) {
            Log::error("Module not found: {$code}");
            return false;
        }

        if (!$module->is_installed) {
            Log::warning("Module not installed: {$code}");
            return false;
        }

        if ($module->is_system) {
            Log::warning("System module cannot uninstall: {$code}");
            return false;
        }

        try {
            self::removeModuleMenu($code);

            if (!$keepData) {
                ModuleLoader::init();

                if ($backup) {
                    $backupResult = ModuleLoader::backupModuleTables($code);

                    if (!$backupResult['success']) {
                        $errorDetail = implode('；', $backupResult['errors']);
                        Log::error("Failed to backup tables for module: {$code}, errors: {$errorDetail}");
                        throw new \RuntimeException("数据库备份失败，已中止卸载：{$errorDetail}");
                    }

                    if (!empty($backupResult['skipped_tables'])) {
                        $skippedDetail = implode('、', $backupResult['skipped_tables']);
                        Log::error("Tables not found for module: {$code}, skipped: {$skippedDetail}");
                        throw new \RuntimeException("数据库备份失败：以下表未找到（{$skippedDetail}），已中止卸载");
                    }

                    if (empty($backupResult['backup_tables']) && !empty($backupResult['tables'])) {
                        throw new \RuntimeException('数据库备份失败：所有表均未成功备份，已中止卸载');
                    }

                    if (!empty($backupResult['backup_tables'])) {
                        Log::info("Tables backed up for module {$code}: " . implode(', ', $backupResult['backup_tables']));
                    }
                }

                if (!ModuleLoader::executeSql($code, 'uninstall')) {
                    Log::warning("Failed to execute uninstall SQL for module: {$code}");
                }
            }

            $updateResult = Db::name('module')
                ->where('code', $code)
                ->update([
                    'is_installed' => 0,
                    'uninstall_time' => date('Y-m-d H:i:s'),
                    'update_time' => date('Y-m-d H:i:s')
                ]);

            if ($updateResult === false) {
                Log::error("Failed to update module status after uninstall: {$code}");
                return false;
            }

            if ($updateResult === 0) {
                Log::warning("No rows updated for module {$code}, check if module exists");
            }

            $updatedModule = ModuleModel::getByCode($code);
            if ($updatedModule && $updatedModule->is_installed != 0) {
                Log::error("Module status not updated in database after uninstall: {$code}");
                return false;
            }

            Log::info("Module uninstalled: {$code}, keepData: " . ($keepData ? 'yes' : 'no') . ", backup: " . ($backup ? 'yes' : 'no'));
            ModuleCheck::clearCache();
            AutoRouteService::clearCache();
            return true;
        } catch (\RuntimeException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error("Failed to uninstall module {$code}: " . $e->getMessage());
            return false;
        }
    }

    protected static function createModuleMenu(string $code)
    {
        try {
            $parentId = 0;
            $module = ModuleModel::getByCode($code);
            if (!$module) {
                return;
            }

            ModuleLoader::init();
            $config = ModuleLoader::loadModuleConfig($code);
            if (!$config) {
                return;
            }

            $paths = self::getModuleMenuPaths();
            $components = self::getModuleMenuComponents();
            $mainPath = $paths[$code] ?? '';
            $mainComponent = $components[$code] ?? '';

            $exist = Db::name('menu')
                ->where('parent_id', $parentId)
                ->where('name', $module->name)
                ->find();

            $moduleMenuId = 0;
            if ($exist) {
                Db::name('menu')->where('id', $exist['id'])->update([
                    'path' => $mainPath,
                    'component' => $mainComponent,
                    'icon' => $module->icon,
                    'sort' => $module->sort,
                    'status' => 1,
                    'update_time' => date('Y-m-d H:i:s'),
                ]);
                $moduleMenuId = (int) $exist['id'];
                Log::info("Module menu updated: {$module->name}");
            } else {
                $moduleMenuId = Db::name('menu')->insertGetId([
                    'name' => $module->name,
                    'icon' => $module->icon,
                    'path' => $mainPath,
                    'component' => $mainComponent,
                    'parent_id' => $parentId,
                    'sort' => $module->sort,
                    'status' => 1,
                    'create_time' => date('Y-m-d H:i:s'),
                    'update_time' => date('Y-m-d H:i:s'),
                ]);
                Log::info("Module menu created: {$module->name}");
            }

            if (!empty($config['menus']) && is_array($config['menus'])) {
                foreach ($config['menus'] as $subMenu) {
                    $subPath = $subMenu['path'];
                    if (!str_starts_with($subPath, '/module')) {
                        $subPath = '/module' . $subPath;
                    }
                    $subSort = $subMenu['sort'] ?? 0;
                    $existSub = Db::name('menu')
                        ->where('parent_id', $moduleMenuId)
                        ->where('name', $subMenu['name'])
                        ->find();

                    if ($existSub) {
                        Db::name('menu')->where('id', $existSub['id'])->update([
                            'path' => $subPath,
                            'component' => $subMenu['component'] ?? '',
                            'sort' => $subSort,
                            'status' => 1,
                            'update_time' => date('Y-m-d H:i:s'),
                        ]);
                        Log::info("Module sub-menu updated: {$subMenu['name']}");
                    } else {
                        Db::name('menu')->insert([
                            'name' => $subMenu['name'],
                            'path' => $subPath,
                            'component' => $subMenu['component'] ?? '',
                            'parent_id' => $moduleMenuId,
                            'sort' => $subSort,
                            'status' => 1,
                            'create_time' => date('Y-m-d H:i:s'),
                            'update_time' => date('Y-m-d H:i:s'),
                        ]);
                        Log::info("Module sub-menu created: {$subMenu['name']}");
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("Failed to create module menu: " . $e->getMessage());
        }
    }

    protected static function removeModuleMenu(string $code)
    {
        try {
            $parentId = 0;
            $module = ModuleModel::getByCode($code);
            if (!$module) {
                return;
            }

            $moduleMenu = Db::name('menu')
                ->where('parent_id', $parentId)
                ->where('name', $module->name)
                ->find();

            if ($moduleMenu) {
                $moduleMenuId = (int) $moduleMenu['id'];

                Db::name('menu')
                    ->where('parent_id', $moduleMenuId)
                    ->delete();

                Db::name('menu')
                    ->where('id', $moduleMenuId)
                    ->delete();

                Log::info("Module menu removed: {$module->name}");
            }
        } catch (\Exception $e) {
            Log::error("Failed to remove module menu: " . $e->getMessage());
        }
    }

    public static function getModuleDetail(string $code)
    {
        $module = ModuleModel::getByCode($code);
        if (!$module) {
            return null;
        }

        ModuleLoader::init();
        $config = ModuleLoader::loadModuleConfig($code);

        return [
            'info' => $module->toArray(),
            'config' => $config,
        ];
    }
}
