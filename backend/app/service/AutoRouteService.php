<?php
/**
 * 自动路由服务类
 * 
 * 基于 PHP 反射机制的控制器扫描自动路由注册服务
 * 通过扫描模块目录下的所有控制器，根据控制器方法名自动生成路由规则
 * 
 * 核心原理：
 * 1. 使用 glob 扫描模块目录下的所有控制器文件
 * 2. 使用 ReflectionClass 反射获取控制器类的所有公共方法
 * 3. 根据方法名推断 HTTP 方法和路由路径
 * 4. 自动注册路由并应用模块检查中间件
 * 
 * 使用方法：
 * - 在控制器中遵循命名规范（list/add/edit/delete 等）
 * - 路由会自动生成并注册
 * - 特殊路由仍可手动定义（优先使用手动路由）
 * 
 * 命名规范：
 * - list() / all() -> GET /xxx/list
 * - detail($id) -> GET /xxx/detail/:id
 * - add() / save() -> POST /xxx/add
 * - edit($id) / update($id) -> POST /xxx/edit/:id
 * - delete($id) -> POST /xxx/delete/:id
 * - getConfig() -> GET /xxx/config
 * - saveConfig() -> POST /xxx/config
 */

namespace app\service;

use ReflectionClass;
use ReflectionMethod;
use think\facade\Route;
use think\facade\Cache;

class AutoRouteService
{
    /**
     * 路由缓存键名
     */
    // v2: 2026-12-19 安全加固后提升版本号，避免生产环境旧缓存（含未鉴权写路由）继续生效
    // v3: 2026-12-21 修复自动路由路径重复前缀 + 前台自动路由白名单后提升版本号
    const ROUTE_CACHE_KEY = 'auto_routes_cache_v3';

    /**
     * 路由缓存有效期（秒），默认 24 小时
     */
    const ROUTE_CACHE_TTL = 86400;

    /**
     * HTTP 方法映射规则
     * 根据方法名关键词推断 HTTP 方法
     */
    const HTTP_METHOD_RULES = [
        'GET' => ['list', 'all', 'detail', 'get', 'show', 'info', 'view', 'tree', 'count', 'export'],
        'POST' => ['add', 'save', 'create', 'check', 'approve', 'reject', 'submit', 'import', 'sync', 'login'],
        'PUT' => ['edit', 'update', 'modify'],
        'DELETE' => ['delete', 'remove', 'destroy', 'batchdelete'],
    ];

    /**
     * 路由路径映射规则
     * 方法名 -> 路由路径
     */
    const ROUTE_PATH_RULES = [
        'index' => '',
        'list' => 'list',
        'all' => 'all',
        'detail' => 'detail/:id',
        'show' => 'show/:id',
        'view' => 'view/:id',
        'add' => 'add',
        'save' => 'save',
        'create' => 'create',
        'edit' => 'edit/:id',
        'update' => 'update/:id',
        'delete' => 'delete/:id',
        'remove' => 'remove/:id',
        'getconfig' => 'config',
        'saveconfig' => 'config',
        'batchdelete' => 'batch-delete',
        'batchcheck' => 'batch-check',
    ];

    /**
     * 需要跳过的内置方法
     */
    const SKIP_METHODS = ['__construct', '__destruct', '__call', 'initialize', 'middleware'];

    /**
     * 前台公开组（api/v1，无鉴权）允许自动暴露的控制器白名单
     *
     * 前台作用域没有 Auth/CSRF/PermissionCheck 保护，自动路由只允许白名单内的
     * 「前台公开控制器」（控制器类名，区分大小写）注册到公开组；
     * 管理端控制器（如 *UserController、*ConfigController）即使只有 GET 方法（list/detail）
     * 也绝不允许进入公开组，否则会匿名泄露用户列表等数据。
     * 新增前台公开控制器时在此登记。
     */
    const FRONTEND_PUBLIC_CONTROLLERS = [
        'IndexController',
        'MiniappShareController',
        'MiniappWebviewController',
    ];

    /**
     * 注册带缓存的自动路由（生产环境推荐使用）
     * 
     * @param string $scope 作用域：frontend 或 admin
     * @param string|null $modulePath 模块路径，为 null 时自动检测
     * @return void
     */
    public static function registerCachedRoutes(string $scope, ?string $modulePath = null): void
    {
        $cacheKey = self::ROUTE_CACHE_KEY . '_' . $scope;
        
        // 开发环境或调试模式下不读取缓存
        if (app()->isDebug()) {
            self::registerModuleRoutes($scope, $modulePath);
            return;
        }

        // 尝试从缓存读取
        $cachedRoutes = Cache::get($cacheKey);
        if ($cachedRoutes !== null) {
            self::registerFromCache($cachedRoutes);
            trace("[AutoRoute] 从缓存加载 {$scope} 路由，共 " . count($cachedRoutes) . " 条", 'info');
            return;
        }

        // 缓存不存在，生成路由并缓存
        trace("[AutoRoute] 缓存不存在，开始扫描 {$scope} 路由...", 'info');
        self::registerModuleRoutes($scope, $modulePath, true);
    }

    /**
     * 从缓存注册路由
     * 
     * @param array $cachedRoutes 缓存的路由数据
     * @return void
     */
    protected static function registerFromCache(array $cachedRoutes): void
    {
        foreach ($cachedRoutes as $routeData) {
            Route::rule(
                $routeData['path'],
                $routeData['route'],
                $routeData['method']
            )->middleware($routeData['middleware'] ?? []);
        }
    }

    /**
     * 扫描并注册模块路由
     * 
     * @param string $scope 作用域：frontend 或 admin
     * @param string|null $modulePath 模块路径，为 null 时自动检测
     * @param bool $needCache 是否需要缓存
     * @return void
     */
    public static function registerModuleRoutes(string $scope, ?string $modulePath = null, bool $needCache = false): void
    {
        // 自动检测模块路径
        if ($modulePath === null) {
            $modulePath = root_path() . 'modules';
        }

        if (!is_dir($modulePath)) {
            trace("[AutoRoute] 模块目录不存在: {$modulePath}", 'warning');
            return;
        }

        $registeredRoutes = [];
        
        // 获取作用域前缀
        $prefix = self::getScopePrefix($scope);
        
        // 扫描所有模块
        $modules = glob($modulePath . '/*', GLOB_ONLYDIR);
        
        foreach ($modules as $moduleDir) {
            $moduleCode = basename($moduleDir);
            // 控制器位于 backend/controller 子目录下
            $controllerDir = $moduleDir . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'controller';
            
            if (!is_dir($controllerDir)) {
                continue;
            }

            // 扫描控制器文件
            $controllerFiles = glob($controllerDir . '/*.php');
            
            foreach ($controllerFiles as $controllerFile) {
                $routes = self::registerControllerRoutes(
                    $controllerFile,
                    $prefix,
                    $moduleCode,
                    $scope
                );
                $registeredRoutes = array_merge($registeredRoutes, $routes);
            }
        }

        // 缓存路由数据
        if ($needCache && !app()->isDebug()) {
            $cacheKey = self::ROUTE_CACHE_KEY . '_' . $scope;
            Cache::set($cacheKey, $registeredRoutes, self::ROUTE_CACHE_TTL);
            trace("[AutoRoute] 已缓存 {$scope} 路由，共 " . count($registeredRoutes) . " 条", 'info');
        }

        trace("[AutoRoute] {$scope} 路由注册完成，共 " . count($registeredRoutes) . " 条", 'info');
    }

    /**
     * 注册单个控制器的路由
     * 
     * @param string $controllerFile 控制器文件路径
     * @param string $prefix 路由前缀
     * @param string $moduleCode 模块代码
     * @param string $scope 作用域
     * @return array 注册的路由列表
     */
    protected static function registerControllerRoutes(
        string $controllerFile,
        string $prefix,
        string $moduleCode,
        string $scope
    ): array {
        $className = self::fileToClassName($controllerFile);
        
        if (!class_exists($className)) {
            trace("[AutoRoute] 类不存在: {$className}", 'warning');
            return [];
        }

        // 前台公开组(无鉴权)只放行白名单内的公开控制器，管理端控制器一律不自动暴露
        if ($scope === 'frontend' && !self::isFrontendPublicController($className)) {
            trace("[AutoRoute] 跳过非公开控制器(前台组): {$className}", 'info');
            return [];
        }

        $registeredRoutes = [];

        try {
            $reflection = new ReflectionClass($className);
            $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
            
            foreach ($methods as $method) {
                // 跳过不需要注册的方法
                if (in_array($method->getName(), self::SKIP_METHODS)) {
                    continue;
                }

                $route = self::registerMethodRoute(
                    $prefix,
                    $className,
                    $method,
                    $moduleCode,
                    $scope
                );

                if ($route) {
                    $registeredRoutes[] = $route;
                }
            }
        } catch (\Exception $e) {
            trace("[AutoRoute] 注册控制器路由失败: {$className}, 错误: " . $e->getMessage(), 'error');
        }

        return $registeredRoutes;
    }

    /**
     * 根据方法注册路由
     * 
     * @param string $prefix 路由前缀
     * @param string $className 完整类名
     * @param ReflectionMethod $method 方法反射对象
     * @param string $moduleCode 模块代码
     * @param string $scope 作用域
     * @return array|null 注册的路由数据
     */
    protected static function registerMethodRoute(
        string $prefix,
        string $className,
        ReflectionMethod $method,
        string $moduleCode,
        string $scope
    ): ?array {
        $methodName = $method->getName();
        $controllerName = str_replace('Controller', '', class_basename($className));
        
        // 推断 HTTP 方法
        $httpMethod = self::inferHttpMethod($methodName);
        
        // 生成路由路径
        $routePath = self::methodNameToRoutePath($methodName);
        
        // 自动路由是在 Route::group($prefix) 内调用的，分组会自动加上 $prefix；
        // 这里再拼 $prefix 会得到 api/v1/api/v1/... 的重复前缀，路由全部无法命中。
        // 因此注册到分组内的路径必须是相对路径，完整路径只用于日志/展示。
        $relativePath = strtolower($controllerName) . '/' . $routePath;
        $fullPath = $prefix . '/' . $relativePath;

        // 生成路由字符串
        $routeString = "{$className}/{$methodName}";

        // 安全加固(2026-12-19)：frontend 作用域是公开 api/v1 组，无鉴权/CSRF。
        // 禁止把管理端控制器的写方法（POST/PUT/DELETE）与完整配置读写方法暴露到公开组，
        // 否则匿名请求可直接调用 saveConfig/add/edit/delete 篡改数据或读取 appsecret。
        // 前台确需公开的写接口已在 route/app.php 显式注册（guestbook/add、advert/click、miniapp/login 等）。
        if ($scope === 'frontend' && self::isSensitivePublicMethod($methodName, $httpMethod, $className)) {
            trace("[AutoRoute] 已拦截公开组敏感方法: {$httpMethod} {$fullPath} -> {$routeString}", 'warning');
            return null;
        }
        
        // 判断是否需要模块检查
        $needModuleCheck = self::needModuleCheck($className, $scope);
        
        // 注册路由（分组内使用相对路径）
        $route = Route::rule($relativePath, $routeString, $httpMethod);
        
        // 应用中间件
        if ($needModuleCheck) {
            $route->middleware('module_check');
        }

        trace("[AutoRoute] 注册路由: {$httpMethod} {$fullPath} -> {$routeString}", 'info');

        return [
            'path' => $relativePath,
            'full_path' => $fullPath,
            'route' => $routeString,
            'method' => $httpMethod,
            'middleware' => $needModuleCheck ? ['module_check'] : [],
            'module' => $moduleCode,
            'controller' => $controllerName,
            'action' => $methodName
        ];
    }

    /**
     * 判断控制器是否允许注册到前台公开组（白名单）
     *
     * @param string $className 控制器完整类名
     * @return bool
     */
    protected static function isFrontendPublicController(string $className): bool
    {
        return in_array(class_basename($className), self::FRONTEND_PUBLIC_CONTROLLERS, true);
    }

    /**
     * 判断是否需要模块检查中间件
     * 
     * @param string $className 类名
     * @param string $scope 作用域
     * @return bool
     */
    protected static function needModuleCheck(string $className, string $scope): bool
    {
        // IndexController 通常是前台公开接口，不需要模块检查
        if (strpos($className, 'IndexController') !== false && $scope === 'frontend') {
            return false;
        }

        // 以 Get 开头的方法通常是公开查询接口
        if (stripos($className, 'Controller') && 
            in_array(strtolower(substr(array_slice(explode('\\', $className), -1)[0], 0, -10)), ['config'])) {
            return false;
        }

        return true;
    }

    /**
     * 判断某控制器方法是否属于「不得暴露到公开 api/v1 组」的敏感方法
     *
     * frontend 作用域的路由组无任何鉴权（无 Auth / CSRF / PermissionCheck），
     * 因此管理端控制器的写方法与完整配置读取一律不允许通过自动路由泄漏到此处。
     *
     * @param string $methodName 方法名
     * @param string $httpMethod 推断出的 HTTP 方法
     * @param string $className  完整类名
     * @return bool
     */
    protected static function isSensitivePublicMethod(string $methodName, string $httpMethod, string $className): bool
    {
        // 1) 所有写方法（POST/PUT/DELETE）禁止自动暴露到公开组
        if (in_array(strtoupper($httpMethod), ['POST', 'PUT', 'DELETE'], true)) {
            return true;
        }

        $lowerMethod = strtolower($methodName);
        // 2) 配置读写：getConfig 会回传完整 module.json（含 appsecret 等凭据），saveConfig 可写配置
        if (in_array($lowerMethod, ['getconfig', 'saveconfig'], true)) {
            return true;
        }

        // 3) 管理配置控制器（*ConfigController）整体不暴露到公开组
        if (str_ends_with(strtolower(class_basename($className)), 'configcontroller')) {
            return true;
        }

        return false;
    }

    /**
     * 根据方法名推断 HTTP 方法
     * 
     * @param string $methodName 方法名
     * @return string HTTP 方法（GET/POST/PUT/DELETE）
     */
    protected static function inferHttpMethod(string $methodName): string
    {
        $methodNameLower = strtolower($methodName);

        foreach (self::HTTP_METHOD_RULES as $httpMethod => $patterns) {
            foreach ($patterns as $pattern) {
                if (stripos($methodNameLower, strtolower($pattern)) !== false) {
                    return $httpMethod;
                }
            }
        }

        // 默认为 GET
        return 'GET';
    }

    /**
     * 方法名转换为路由路径
     * 
     * @param string $method 方法名
     * @return string 路由路径
     */
    protected static function methodNameToRoutePath(string $method): string
    {
        $methodLower = strtolower($method);

        // 优先使用预定义规则
        if (isset(self::ROUTE_PATH_RULES[$methodLower])) {
            return self::ROUTE_PATH_RULES[$methodLower];
        }

        // 驼峰转短横线
        return strtolower(preg_replace('/([a-z0-9])([A-Z])/', '$1-$2', $method));
    }

    /**
     * 文件路径转换为类名
     *
     * 说明（现状）：模块控制器的类名按 `app\modules\{模块}\controller\{控制器}` 解析，
     * 即只有采用该命名空间的模块（目前为 miniapp，composer psr-4 已映射）会被自动扫描注册；
     * 其余模块控制器使用 `app\modules\{模块}\backend\controller\{控制器}` 命名空间，
     * 它们的接口统一由 route/app.php 中的手动路由注册，不会进入自动路由（避免一次性
     * 新增大量未评估权限的后台路由）。若要把某个模块纳入自动路由，需先在 composer.json
     * 补充 `app\modules\{模块}\controller\` 映射，并评估其公开接口暴露面。
     *
     * @param string $filePath 文件路径
     * @return string 完整类名
     */
    protected static function fileToClassName(string $filePath): string
    {
        // 统一路径分隔符，解决 Windows 下 glob 返回正斜杠而 DIRECTORY_SEPARATOR 为反斜杠的问题；
        // root_path() 在 CLI 与 HTTP（php -S）环境下分隔符可能不一致，也要统一，
        // 否则 str_starts_with 匹配失败，类名会拼成 app\D:\...\modules\... 而不存在。
        $filePath = str_replace('/', DIRECTORY_SEPARATOR, pathinfo($filePath, PATHINFO_DIRNAME) . DIRECTORY_SEPARATOR . pathinfo($filePath, PATHINFO_FILENAME));
        
        $modulesRoot = str_replace('/', DIRECTORY_SEPARATOR, root_path()) . 'modules' . DIRECTORY_SEPARATOR;
        if (str_starts_with($filePath, $modulesRoot)) {
            $relativePath = str_replace($modulesRoot, '', $filePath);
            $parts = explode(DIRECTORY_SEPARATOR, $relativePath);
            if (count($parts) >= 4 && $parts[1] === 'backend' && $parts[2] === 'controller') {
                $moduleCode = $parts[0];
                $controllerName = $parts[3];
                return 'app\\modules\\' . $moduleCode . '\\controller\\' . $controllerName;
            }
        }
        
        $appPath = str_replace('/', DIRECTORY_SEPARATOR, root_path()) . 'app' . DIRECTORY_SEPARATOR;
        $relativePath = str_replace($appPath, '', $filePath);
        $namespace = str_replace(DIRECTORY_SEPARATOR, '\\', $relativePath);
        
        return 'app\\' . $namespace;
    }

    /**
     * 获取作用域路由前缀
     * 
     * @param string $scope 作用域
     * @return string 路由前缀
     */
    protected static function getScopePrefix(string $scope): string
    {
        $prefixes = [
            'frontend' => config('route-prefix.frontend.prefix', 'api/v1'),
            'admin' => config('route-prefix.admin.prefix', 'api/admin/v1'),
        ];

        return $prefixes[$scope] ?? 'api/v1';
    }

    /**
     * 清除路由缓存
     * 
     * @param string|null $scope 作用域，为 null 时清除所有
     * @return void
     */
    public static function clearCache(?string $scope = null): void
    {
        if ($scope) {
            Cache::delete(self::ROUTE_CACHE_KEY . '_' . $scope);
            trace("[AutoRoute] 已清除 {$scope} 路由缓存", 'info');
        } else {
            Cache::delete(self::ROUTE_CACHE_KEY . '_frontend');
            Cache::delete(self::ROUTE_CACHE_KEY . '_admin');
            trace("[AutoRoute] 已清除所有路由缓存", 'info');
        }
    }

    /**
     * 获取已注册的自动路由列表（用于调试和文档生成）
     * 
     * @param string $scope 作用域
     * @return array 路由列表
     */
    public static function getRegisteredRoutes(string $scope = 'all'): array
    {
        $routes = [];
        $modulePath = root_path() . 'modules';
        
        $scopes = $scope === 'all' ? ['frontend', 'admin'] : [$scope];
        
        foreach ($scopes as $currentScope) {
            $prefix = self::getScopePrefix($currentScope);
            $modules = glob($modulePath . '/*', GLOB_ONLYDIR);
            
            foreach ($modules as $moduleDir) {
                $moduleCode = basename($moduleDir);
                $controllerDir = $moduleDir . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'controller';
                
                if (!is_dir($controllerDir)) {
                    continue;
                }

                $controllerFiles = glob($controllerDir . '/*.php');
                
                foreach ($controllerFiles as $controllerFile) {
                    $className = self::fileToClassName($controllerFile);
                    
                    if (!class_exists($className)) {
                        continue;
                    }

                    // 与 registerControllerRoutes 保持一致：前台组只列白名单内的公开控制器
                    if ($currentScope === 'frontend' && !self::isFrontendPublicController($className)) {
                        continue;
                    }

                    try {
                        $reflection = new ReflectionClass($className);
                        $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
                        $controllerName = str_replace('Controller', '', class_basename($className));
                        
                        foreach ($methods as $method) {
                            if (in_array($method->getName(), self::SKIP_METHODS)) {
                                continue;
                            }

                            $httpMethod = self::inferHttpMethod($method->getName());
                            $routePath = self::methodNameToRoutePath($method->getName());
                            $relativePath = strtolower($controllerName) . '/' . $routePath;

                            // 与 registerMethodRoute 保持一致：公开组不列出被拦截的敏感方法
                            if ($currentScope === 'frontend' && self::isSensitivePublicMethod($method->getName(), $httpMethod, $className)) {
                                continue;
                            }

                            $routes[] = [
                                'scope' => $currentScope,
                                'module' => $moduleCode,
                                'controller' => $controllerName,
                                'action' => $method->getName(),
                                'method' => $httpMethod,
                                'path' => $relativePath,
                                'full_path' => $prefix . '/' . $relativePath,
                                'route' => "{$className}/{$method->getName()}"
                            ];
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        }

        return $routes;
    }
}
