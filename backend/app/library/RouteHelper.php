<?php
/**
 * 路由配置助手类
 * 
 * 提供路由路径转换、HTTP 方法推断、控制器类名解析等工具方法
 * 供 AutoRouteService 和其他路由相关代码使用
 * 
 * 主要功能：
 * - 命名转换（驼峰/短横线/下划线）
 * - HTTP 方法推断
 * - 路由路径生成
 * - 控制器类名解析
 * - 路由参数解析
 */

namespace app\library;

use ReflectionMethod;

class RouteHelper
{
    /**
     * 将驼峰命名转换为短横线命名
     * 
     * 示例：
     * - ContentList -> content-list
     * - batchDelete -> batch-delete
     * - getConfig -> get-config
     * 
     * @param string $str 输入字符串
     * @return string 转换后的字符串
     */
    public static function camelToKebab(string $str): string
    {
        return strtolower(preg_replace('/([a-z0-9])([A-Z])/', '$1-$2', $str));
    }

    /**
     * 将驼峰命名转换为下划线命名
     * 
     * 示例：
     * - ContentList -> content_list
     * - batchDelete -> batch_delete
     * 
     * @param string $str 输入字符串
     * @return string 转换后的字符串
     */
    public static function camelToSnake(string $str): string
    {
        return strtolower(preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', $str));
    }

    /**
     * 将短横线命名转换为驼峰命名
     * 
     * 示例：
     * - content-list -> ContentList
     * - batch-delete -> BatchDelete
     * 
     * @param string $str 输入字符串
     * @param bool $ucfirst 是否首字母大写
     * @return string 转换后的字符串
     */
    public static function kebabToCamel(string $str, bool $ucfirst = true): string
    {
        $camel = str_replace('-', '', ucwords($str, '-'));
        return $ucfirst ? $camel : lcfirst($camel);
    }

    /**
     * 根据控制器方法名推断 HTTP 方法
     * 
     * 推断规则：
     * - list/all/detail/get/show/info/view -> GET
     * - add/save/create/check/approve/reject/submit/import/sync -> POST
     * - edit/update/modify -> PUT
     * - delete/remove/destroy -> DELETE
     * 
     * @param string $methodName 方法名
     * @return string HTTP 方法（GET/POST/PUT/DELETE）
     */
    public static function inferHttpMethod(string $methodName): string
    {
        $methodLower = strtolower($methodName);

        // GET 方法关键词
        $getKeywords = ['list', 'all', 'detail', 'get', 'show', 'info', 'view', 'tree', 'count', 'export', 'search', 'find'];
        foreach ($getKeywords as $keyword) {
            if (strpos($methodLower, $keyword) !== false) {
                return 'GET';
            }
        }

        // DELETE 方法关键词
        $deleteKeywords = ['delete', 'remove', 'destroy'];
        foreach ($deleteKeywords as $keyword) {
            if (strpos($methodLower, $keyword) !== false) {
                return 'DELETE';
            }
        }

        // PUT 方法关键词
        $putKeywords = ['edit', 'update', 'modify'];
        foreach ($putKeywords as $keyword) {
            if (strpos($methodLower, $keyword) !== false) {
                return 'PUT';
            }
        }

        // POST 方法关键词
        $postKeywords = ['add', 'save', 'create', 'check', 'approve', 'reject', 'submit', 'import', 'sync', 'bind', 'unbind'];
        foreach ($postKeywords as $keyword) {
            if (strpos($methodLower, $keyword) !== false) {
                return 'POST';
            }
        }

        // 默认为 GET
        return 'GET';
    }

    /**
     * 根据方法名生成路由路径
     * 
     * 特殊方法名映射：
     * - index -> ''
     * - list -> list
     * - all -> all
     * - detail -> detail/:id
     * - add -> add
     * - edit -> edit/:id
     * - delete -> delete/:id
     * - getConfig -> config
     * - saveConfig -> config
     * 
     * 其他方法名：驼峰转短横线
     * 
     * @param string $method 方法名
     * @return string 路由路径
     */
    public static function methodToRoutePath(string $method): string
    {
        $methodLower = strtolower($method);

        // 预定义映射
        $routeMap = [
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
            'batchsetstatus' => 'batch-set-status',
            'batchaddflag' => 'batch-add-flag',
            'batchremoveflag' => 'batch-remove-flag',
            'batchmovecategory' => 'batch-move-category',
        ];

        if (isset($routeMap[$methodLower])) {
            return $routeMap[$methodLower];
        }

        // 默认转换
        return self::camelToKebab($method);
    }

    /**
     * 从方法参数判断是否需要 :id 参数
     * 
     * @param ReflectionMethod $method 方法反射对象
     * @return bool
     */
    public static function methodNeedsIdParam(ReflectionMethod $method): bool
    {
        $params = $method->getParameters();
        
        foreach ($params as $param) {
            if ($param->getName() === 'id') {
                return true;
            }
        }

        return false;
    }

    /**
     * 生成完整路由路径
     * 
     * @param string $prefix 路由前缀（如 api/v1）
     * @param string $controller 控制器名（如 Content, Tag）
     * @param string $action 方法名（如 list, detail）
     * @return string 完整路由路径
     */
    public static function buildRoutePath(string $prefix, string $controller, string $action): string
    {
        $controllerLower = strtolower($controller);
        $actionPath = self::methodToRoutePath($action);
        
        if (empty($actionPath)) {
            return $prefix . '/' . $controllerLower;
        }

        return $prefix . '/' . $controllerLower . '/' . $actionPath;
    }

    /**
     * 从文件路径解析控制器类名
     * 
     * 示例：
     * - /path/to/app/modules/content/controller/IndexController.php
     *   -> app\modules\content\controller\IndexController
     * 
     * @param string $filePath 文件绝对路径
     * @return string 完整类名
     */
    public static function fileToClassName(string $filePath): string
    {
        // 获取 app 目录位置
        $appPath = root_path() . 'app' . DIRECTORY_SEPARATOR;
        
        // 如果文件不在 app 目录下，返回 null
        if (strpos($filePath, $appPath) === false) {
            return '';
        }

        // 获取相对于 app 目录的路径
        $relativePath = substr($filePath, strlen($appPath));
        
        // 移除 .php 扩展名
        $relativePath = preg_replace('/\.php$/', '', $relativePath);
        
        // 将目录分隔符转换为命名空间分隔符
        $namespace = str_replace(DIRECTORY_SEPARATOR, '\\', $relativePath);
        
        return 'app\\' . $namespace;
    }

    /**
     * 从类名提取控制器名称（不含 Controller 后缀）
     * 
     * 示例：
     * - IndexController -> Index
     * - AdminController -> Admin
     * 
     * @param string $className 完整类名
     * @return string 控制器名称
     */
    public static function extractControllerName(string $className): string
    {
        $shortName = class_basename($className);
        return str_replace('Controller', '', $shortName);
    }

    /**
     * 获取控制器对应的模块代码
     * 
     * 示例：
     * - app\modules\content\controller\IndexController -> content
     * 
     * @param string $className 完整类名
     * @return string|null 模块代码
     */
    public static function getModuleCode(string $className): ?string
    {
        $parts = explode('\\', $className);
        
        // 查找 modules 后的第一个元素
        $modulesIndex = array_search('modules', $parts);
        
        if ($modulesIndex !== false && isset($parts[$modulesIndex + 1])) {
            return $parts[$modulesIndex + 1];
        }

        return null;
    }

    /**
     * 判断方法是否为公开的查询方法（不需要鉴权）
     * 
     * @param string $methodName 方法名
     * @return bool
     */
    public static function isPublicMethod(string $methodName): bool
    {
        $publicPatterns = ['get', 'list', 'all', 'detail', 'show', 'view', 'tree', 'count'];
        $methodLower = strtolower($methodName);

        foreach ($publicPatterns as $pattern) {
            if (strpos($methodLower, $pattern) === 0 || strpos($methodLower, $pattern) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * 获取路由参数列表
     * 
     * @param ReflectionMethod $method 方法反射对象
     * @return array 参数列表
     */
    public static function getMethodParams(ReflectionMethod $method): array
    {
        $params = [];
        
        foreach ($method->getParameters() as $param) {
            $params[] = [
                'name' => $param->getName(),
                'type' => $param->getType() ? $param->getType()->getName() : 'mixed',
                'default' => $param->isDefaultValueAvailable() ? $param->getDefaultValue() : null,
                'required' => !$param->isOptional()
            ];
        }

        return $params;
    }

    /**
     * 生成路由文档（用于调试和 API 文档）
     *
     * @param string $className 控制器类名
     * @return array 路由文档
     */
    public static function generateRouteDoc(string $className): array
    {
        if (!class_exists($className)) {
            return [];
        }

        $reflection = new ReflectionClass($className);
        $moduleCode = self::getModuleCode($className);
        $controllerName = self::extractControllerName($className);
        // 模块代码为空表示属于 app 核心（非 modules 子目录），统一走前台 api/v1 前缀
        $prefix = $moduleCode ? 'api/v1' : 'api/v1';

        $routes = [];

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (in_array($method->getName(), ['__construct', '__destruct', '__call'])) {
                continue;
            }

            $httpMethod = self::inferHttpMethod($method->getName());
            $routePath = self::buildRoutePath($prefix, $controllerName, $method->getName());
            $params = self::getMethodParams($method);

            $routes[] = [
                'method' => $httpMethod,
                'path' => $routePath,
                'action' => $method->getName(),
                'params' => $params,
                'module' => $moduleCode,
                'controller' => $controllerName
            ];
        }

        return $routes;
    }
}
