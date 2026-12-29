<?php
/**
 * 路由配置文件
 * 
 * 采用混合模式:手动路由 + 自动路由
 * - 手动路由:特殊接口(微信回调、模块配置接口、核心系统接口等)
 * - 自动路由:模块接口(通过 AutoRouteService 控制器扫描自动注册)
 * 
 * 模块配置接口规范:
 * 每个插件模块都应该实现以下两个接口:
 * 1. GET  api/v1/{模块}/getConfig - 获取模块配置
 * 2. POST api/v1/{模块}/saveConfig - 保存模块配置
 * 
 * 后台配置接口(在 admin 路由组内):
 * 1. GET  api/admin/v1/{模块}/getConfig - 获取模块配置
 * 2. POST api/admin/v1/{模块}/saveConfig - 保存模块配置
 * 
 * 通用模块配置接口:
 * - GET  api/admin/v1/module/config/:code - 读取 modules/{code}/module.json
 * - POST api/admin/v1/module/config/:code - 写入 modules/{code}/module.json
 * 该接口用于后台管理界面的"模块配置"功能(ModuleConfig.vue 组件使用)
 * 
 * 新增模块接口:
 * 1. 在 app/modules/{模块名}/controller/ 目录下创建控制器文件
 * 2. 在控制器中遵循命名规范(list/add/edit/delete 等方法名)
 * 3. 添加 getConfig() 和 saveConfig() 方法用于模块配置
 * 4. 在下方手动路由区域添加配置接口路由
 * 
 * 命名规范示例:
 * - list() -> GET api/v1/content/list
 * - detail($id) -> GET api/v1/content/detail/:id
 * - add() -> POST api/v1/content/add
 * - edit($id) -> POST api/v1/content/edit/:id
 * - delete($id) -> POST api/v1/content/delete/:id
 * - getConfig() -> GET api/v1/content/getConfig
 * - saveConfig() -> POST api/v1/content/saveConfig
 * 
 * 路由分组说明:
 * - 按插件名分组,方便集中批量修改和移除
 * - 每个插件分组包含前台路由(api/v1)和后台路由(api/admin/v1)
 * - 分组注释格式:【插件名】- 功能描述
 */
use think\captcha\facade\Captcha;
use think\facade\Route;
use think\facade\Config;
use app\service\AutoRouteService;

// 读取路由前缀配置
$frontendPrefix = Config::get('route-prefix.frontend.prefix', 'api/v1');
$adminPrefix = Config::get('route-prefix.admin.prefix', 'api/admin/v1');

// ============================================================================
// 基础路由
// ============================================================================

// 默认路由 - 重定向到前台首页
Route::get('/', function() {
    return redirect('/app/');
});

// 视图示例路由 - 后台示例(因为admin分配给前端的,所以路由后台路由命名manage)
Route::get('manage/view-example/index', function () {
    return app('\\app\\admin\\controller\\ViewExample')->index();
});

// 视图示例路由 - 前台示例
Route::get('view-example/index', function () {
    return app('\\app\\index\\controller\\ViewExample')->index();
});

// ============================================================================
// 【非前后端分离】公共视图渲染路由（MVC 规范版）
// ----------------------------------------------------------------------------
// 把 public/site/ 目录下的 HTML 模板渲染成页面。
// 控制器：app/index/controller/View.php
// 模板目录：backend/public/site/
//
// 设计原则：
//   - 每个页面对应控制器中的一个独立方法
//   - 控制器负责所有业务逻辑（数据查询、分页、搜索、表单处理等）
//   - 模板只负责展示结果和简单的判断/循环渲染
//
// ⚠️ 路由顺序很重要：具体路由必须放在通用路由之前
//    因为 ThinkPHP 默认使用部分匹配，site/ 会匹配所有以 site/ 开头的 URL
//    如果把 site/ 放在前面，site/news/detail 也会被它匹配
//
// URL 映射：
//   /site                  -> View::index()         -> public/site/index/index.html
//   /site/                 -> View::index()         -> public/site/index/index.html
//   /site/about            -> View::aboutIndex()    -> public/site/about/index.html
//   /site/about/team       -> View::aboutTeam()     -> public/site/about/team.html
//   /site/news/list        -> View::newsList()      -> public/site/news/list.html
//   /site/news/detail      -> View::newsDetail()    -> public/site/news/detail.html
//   /site/contact          -> View::contact()       -> public/site/contact/index.html
//   /site/user/profile     -> View::userProfile()   -> public/site/user/profile.html
// ============================================================================

// ---- 具体路由（必须先注册） ----

// 新闻详情
Route::any('site/news/detail', '\\app\\index\\controller\\View@newsDetail');

// 新闻列表
Route::any('site/news/list', '\\app\\index\\controller\\View@newsList');

// 团队介绍（控制器内导航与模板表单均指向 site/about/team）
Route::any('site/about/team', '\\app\\index\\controller\\View@aboutTeam');
// 兼容旧别名
Route::any('site/about/our-team', '\\app\\index\\controller\\View@aboutTeam');

// 关于我们（用 $ 确保精确匹配，避免拦截 site/about/members）
Route::any('site/about$', '\\app\\index\\controller\\View@aboutIndex');
Route::any('site/about/$', '\\app\\index\\controller\\View@aboutIndex');

// 联系我们
Route::any('site/contact', '\\app\\index\\controller\\View@contact')
    ->method('get|post');

// 用户中心
Route::any('site/user/profile', '\\app\\index\\controller\\View@userProfile');

// ---- 通用路由（最后注册，$ 表示精确匹配） ----

// 首页：/site 和 /site/（用 $ 确保只匹配精确路径）
Route::any('site$', '\\app\\index\\controller\\View@index');
Route::any('site/$', '\\app\\index\\controller\\View@index');

// 前台视图首页路由
Route::get('web/', function () {
    $controller = new \app\index\controller\Index();
    return $controller->index();
});
Route::get('web', function () {
    $controller = new \app\index\controller\Index();
    return $controller->index();
});

// 后台管理首页路由
Route::get('manage/', function () {
    $controller = new \app\admin\controller\Index();
    return $controller->index();
});
Route::get('manage', function () {
    $controller = new \app\admin\controller\Index();
    return $controller->index();
});

// ============================================================================
// 手动定义的特殊路由
// 这些路由需要特殊处理(如微信公众平台回调、无需鉴权的接口等)
// ============================================================================

// ========== 微信相关接口(放在路由组外面,微信公众平台可以直接访问)==========
// 微信消息回调 — 限流保护（配置项：rate_limit.wechat_handle，默认30次/60秒）
$wechatHandleLimit = Config::get('rate_limit.wechat_handle.limit', 30);
$wechatHandleWindow = Config::get('rate_limit.wechat_handle.window', 60);
Route::get('wechat/handle', '\\app\\modules\\wechat\\backend\\controller\\WechatMessageController/index')
    ->middleware(\app\middleware\RateLimit::class, (string)$wechatHandleLimit, (string)$wechatHandleWindow);
Route::post('wechat/handle', '\\app\\modules\\wechat\\backend\\controller\\WechatMessageController/index')
    ->middleware(\app\middleware\RateLimit::class, (string)$wechatHandleLimit, (string)$wechatHandleWindow);
Route::get('wechat/authorize', '\\app\\modules\\wechat\\backend\\controller\\WechatController/authorize');
Route::get('wechat/callback', '\\app\\modules\\wechat\\backend\\controller\\WechatController/callback');
Route::get('wechat/config', '\\app\\modules\\wechat\\backend\\controller\\WechatController/getConfig');

// ========== 订单系统支付回调(微信支付异步通知)==========
// 支付回调不需要前端鉴权，使用 PaymentNotify 中间件验证签名
Route::post('order/index/notify', '\\app\\modules\\order\\backend\\controller\\IndexController/payNotify')
    ->middleware('\\app\\modules\\order\\backend\\middleware\\PaymentNotify');

// ============================================================================
// 模块检查辅助函数(用于需要模块验证的手动路由)
// ============================================================================

if (!function_exists('checkModule')) {
    function checkModule($moduleCode, $controller, $action, ...$args) {
        $routeLogEnabled = env('ROUTE_LOG_ENABLED', true);
        $traceId = uniqid('module_');
        
        if ($routeLogEnabled) {
            // 记录路由日志
            trace("[{$traceId}] [ModuleCheck] 开始检查模块: {$moduleCode}", 'info');
            trace("[{$traceId}] [ModuleCheck] 目标控制器: {$controller}", 'info');
            trace("[{$traceId}] [ModuleCheck] 目标方法: {$action}", 'info');
            trace("[{$traceId}] [ModuleCheck] 传递参数: " . json_encode($args), 'info');
        }
        
        $module = \app\model\Module::where('code', $moduleCode)->find();
        
        if (!$module) {
            trace("[{$traceId}] [ModuleCheck] 模块不存在: {$moduleCode}", 'warning');
            return json([
                'code' => 403,
                'message' => '模块未安装或未启用',
                'data' => [
                    'module' => $moduleCode,
                    'installed' => false,
                    'trace_id' => $traceId,
                    'tip' => '请联系管理员安装该模块'
                ]
            ], 403);
        }
        
        if (!$module->is_installed) {
            trace("[{$traceId}] [ModuleCheck] 模块未安装: {$moduleCode}, 状态: {$module->is_installed}", 'warning');
            return json([
                'code' => 403,
                'message' => '模块未安装或未启用',
                'data' => [
                    'module' => $moduleCode,
                    'installed' => false,
                    'trace_id' => $traceId,
                    'tip' => '请联系管理员安装该模块'
                ]
            ], 403);
        }
        
        trace("[{$traceId}] [ModuleCheck] 模块检查通过: {$moduleCode}, 版本: {$module->version}", 'info');
        
        // 执行控制器方法
        try {
            trace("[{$traceId}] [ModuleCheck] 开始执行控制器: {$controller}", 'info');
            trace("[{$traceId}] [ModuleCheck] 调用方法: {$action}", 'info');
            
            $result = app($controller)->$action(...$args);
            
            trace("[{$traceId}] [ModuleCheck] 执行成功", 'info');
            return $result;
        } catch (\Exception $e) {
            trace("[{$traceId}] [ModuleCheck] 执行失败: " . $e->getMessage(), 'error');
            trace("[{$traceId}] [ModuleCheck] 错误文件: " . $e->getFile() . ":" . $e->getLine(), 'error');
            throw $e;
        }
    }
}

// ============================================================================
// 前台项目使用的接口 (api/v1)
// ============================================================================
// 安全约束(2026-12-17)：前台分组不得注册任何 saveConfig 写路由。
// 模块配置写入仅限后台 api/admin/v1（带 Auth+PermissionCheck+CSRF）。
// 曾在此暴露 7 个未鉴权 saveConfig，匿名可篡改 module.json，已全部移除。
Route::group($frontendPrefix, function () {
    // 公开接口
    Route::get('captcha', '\\app\\controller\\index\\CaptchaController/generate');
    Route::post('user/register', '\\app\\controller\\index\\UserController/register');
    Route::post('user/login', '\\app\\controller\\index\\UserController/login');
    
    // 配置相关接口
    Route::get('config/list', '\\app\\controller\\index\\ConfigController/list');
    Route::get('config/all', '\\app\\controller\\index\\ConfigController/all');
    Route::get('config/getValue', '\\app\\controller\\index\\ConfigController/getValue');
    
    // 分类和导航接口
    Route::get('category/all', '\\app\\controller\\index\\CategoryController/all');
    Route::get('category/tree', '\\app\\controller\\index\\CategoryController/tree');
    Route::get('category/allWithChildren', '\\app\\controller\\index\\CategoryController/allWithChildren');
    Route::get('nav/all', '\\app\\controller\\index\\NavController/all');
    Route::get('nav/allWithChildren', '\\app\\controller\\index\\NavController/allWithChildren');
    Route::get('nav/tree', '\\app\\controller\\index\\NavController/tree');
    
    // 需要登录的接口
    Route::group(function () {
        Route::get('user/info', '\\app\\controller\\index\\UserController/info');
        Route::get('user/groups', '\\app\\controller\\index\\UserController/groups');
        Route::post('user/update', '\\app\\controller\\index\\UserController/update');
        Route::post('user/changePassword', '\\app\\controller\\index\\UserController/changePassword');
    });

    // ==========================================================================
    // 【wechat】- 微信模块(前台)
    // ==========================================================================
    Route::get('wechat/config', '\\app\\modules\\wechat\\backend\\controller\\WechatController/getConfig');
    Route::get('wechat/authorize', '\\app\\modules\\wechat\\backend\\controller\\WechatController/authorize');
    Route::get('wechat/callback', '\\app\\modules\\wechat\\backend\\controller\\WechatController/callback');
    Route::get('wechat/jssdk-config', '\\app\\modules\\wechat\\backend\\controller\\WechatController/getJssdkConfig');
    
    // Mock 微信授权测试接口
    // 修复 P1-37: 三重安全门，防止 Mock 路由意外暴露到生产环境：
    // 1. APP_DEBUG 必须为 true —— 确保仅限开发/调试环境使用
    // 2. MOCK_ENABLED 必须为 true —— 即使在开发环境中，Mock 功能也需要显式开启
    // 3. APP_ENV 不得为 production —— 多重保险，防止 APP_DEBUG=true 的生产误配置
    if (env('APP_DEBUG', false) && env('MOCK_ENABLED', false) && env('APP_ENV', 'production') !== 'production') {
        Route::get('wechat/mock-login', '\\app\\controller\\index\\WechatMockController/mockLogin');
        Route::post('wechat/mock-login', '\\app\\controller\\index\\WechatMockController/mockLogin');
        Route::get('wechat/mock-callback', '\\app\\controller\\index\\WechatMockController/mockCallback');
    }

    // ==========================================================================
    // 【content】- 内容模块(前台)
    // ==========================================================================
    Route::get('content/list', function () {
        return checkModule('content', '\\app\\modules\\content\\backend\\controller\\IndexController', 'list');
    });
    Route::get('content/list-with-access', function () {
        return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'listWithAccess');
    });
    Route::get('content/detail/:id', function ($id) {
        return checkModule('content', '\\app\\modules\\content\\backend\\controller\\IndexController', 'detail', $id);
    });
    Route::get('content/all', function () {
        return checkModule('content', '\\app\\modules\\content\\backend\\controller\\IndexController', 'all');
    });
    Route::get('content/getConfig', '\\app\\modules\\content\\backend\\controller\\AdminController/getConfig');
    Route::get('content/:slug/check-access', '\\app\\modules\\content\\backend\\controller\\AdminController/checkAccess');

    // 【content】- API输出接口(前台公开接口，根据规则配置输出数据)
    // 规则标识允许字母、数字、中划线（与后台校验 ^[a-zA-Z0-9\-]+$ 一致），
    // 需显式指定 pattern，否则默认 [\w\.]+ 匹配不到带中划线的 rule_key（会 404）。
    Route::get('content/output/:rule_key', function ($ruleKey) {
        return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputController', 'output', $ruleKey);
    })->pattern(['rule_key' => '[A-Za-z0-9\-]+']);
    Route::get('content/output/:rule_key/:id', function ($ruleKey, $id) {
        return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputController', 'output', $ruleKey);
    })->pattern(['rule_key' => '[A-Za-z0-9\-]+']);

    // ==========================================================================
    // 【customapi】- 万能API接口(前台公开接口，根据自定义SQL输出数据)
    // ==========================================================================
    Route::get('custom-api/:rule_key', function ($ruleKey) {
        return checkModule('customapi', '\\app\\modules\\customapi\\backend\\controller\\CustomApiController', 'output', $ruleKey);
    })->pattern(['rule_key' => '[A-Za-z0-9\-]+']);

    // ==========================================================================
    // 【page】- 单页模块(前台)
    // ==========================================================================
    Route::get('page/all', function () {
        return checkModule('page', '\\app\\modules\\page\\backend\\controller\\IndexController', 'all');
    });
    Route::get('page/detail/:id', function ($id) {
        return checkModule('page', '\\app\\modules\\page\\backend\\controller\\IndexController', 'detail', $id);
    });
    Route::get('page/list', function () {
        return checkModule('page', '\\app\\modules\\page\\backend\\controller\\IndexController', 'list');
    });
    Route::get('page/getConfig', '\\app\\modules\\page\\backend\\controller\\AdminController/getConfig');
    Route::get('page/:slug/check-access', '\\app\\modules\\page\\backend\\controller\\AdminController/checkAccess');
    Route::get('page/list-with-access', function () {
        return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'listWithAccess');
    });

    // ==========================================================================
    // 【tag】- 标签模块(前台)
    // ==========================================================================
    Route::get('tag/getConfig', '\\app\\modules\\tag\\backend\\controller\\TagController/getConfig');
    Route::get('tag/all', function () {
        return checkModule('tag', '\\app\\modules\\tag\\backend\\controller\\TagController', 'all');
    });
    Route::get('tag/detail/:id', function ($id) {
        return checkModule('tag', '\\app\\modules\\tag\\backend\\controller\\TagController', 'detail', $id);
    });
    Route::get('tag/map', function () {
        return checkModule('tag', '\\app\\modules\\tag\\backend\\controller\\TagController', 'getTagMap');
    });

    // ==========================================================================
    // 【advert】- 广告模块(前台)
    // ==========================================================================
    Route::get('advert/getConfig', '\\app\\modules\\advert\\backend\\controller\\AdvertController/getConfig');
    // 前台公开接口：拉取所有已启用广告，用于首页"精选推荐"区块展示
    Route::get('advert/all', function () {
        return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'all');
    });
    Route::get('advert/detail/:id', function ($id) {
        return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'detail', $id);
    });
    Route::get('advert/position', function () {
        return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'position');
    });
    Route::get('advert/position/:slug', function ($slug) {
        return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'position', $slug);
    });
    Route::get('advert/byPosition', function () {
        return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'getByPosition');
    });
    Route::post('advert/click/:id', function ($id) {
        return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'click', $id);
    })->middleware(\app\middleware\RateLimit::class,
        (string)Config::get('rate_limit.advert_click.limit', 60),
        (string)Config::get('rate_limit.advert_click.window', 60));

    // ==========================================================================
    // 【friendlink】- 友情链接模块(前台)
    // ==========================================================================
    Route::get('friendlink/getConfig', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController/getConfig');
    Route::get('friendlinkcategory/all', function () {
        return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController', 'all');
    });
    Route::get('friendlinkcategory/detail/:id', function ($id) {
        return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController', 'detail', $id);
    });
    Route::get('friendlink/list', function () {
        return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController', 'list');
    });
    Route::get('friendlink/all', function () {
        return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController', 'all');
    });
    Route::get('friendlink/detail/:id', function ($id) {
        return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController', 'detail', $id);
    });

    // ==========================================================================
    // 【guestbook】- 留言模块(前台)
    // ==========================================================================
    Route::get('guestbook/getConfig', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController/getConfig');
    Route::post('guestbook/add', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController/add')
        ->middleware('module_check')
        // 公开写接口限流（防灌水/监刷）
        ->middleware(\app\middleware\RateLimit::class,
            (string)Config::get('rate_limit.guestbook_submit.limit', 10),
            (string)Config::get('rate_limit.guestbook_submit.window', 60));
    Route::get('guestbook/frontList', function () {
        $module = \app\model\Module::where('code', 'guestbook')->find();
        
        if (!$module || !$module->is_installed) {
            return json([
                'code' => 403,
                'message' => '模块未安装或未启用',
                'data' => [
                    'module' => 'guestbook',
                    'installed' => $module ? (bool)$module->is_installed : false,
                    'tip' => '请联系管理员安装该模块'
                ]
            ], 403);
        }
        
        return app('\\app\\modules\\guestbook\\backend\\controller\\GuestbookController')->frontList();
    });

    // ==========================================================================
    // 【miniapp】- 微信小程序模块(前台)
    // ==========================================================================
    Route::get('miniapp/public-config', function () {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'publicConfig');
    });
    Route::get('miniapp/pages', function () {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'pages');
    });
    Route::get('miniapp/page/:id', function ($id) {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'page', $id);
    });
    Route::post('miniapp/login', function () {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'login');
    });
    Route::post('miniapp/update', function () {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'update');
    });
    Route::get('miniapp/share-config', function () {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'shareConfig');
    });
    Route::get('miniapp/webview-resolve', function () {
        return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\IndexController', 'webviewResolve');
    });

    // ==========================================================================
    // 【order】- 订单系统模块(前台)
    // ==========================================================================
    // 说明(2026-12-21)：移除了公开组的 order/getConfig。
    // PaymentController::getConfig() 会回传 modules/order/module.json 全量内容（含 mch_id、
    // mch_key、cert_path、key_path 等支付配置字段），不应在无鉴权的 api/v1 组暴露；
    // 后台配置读取走 api/admin/v1/order/getConfig（鉴权组内），前台无任何调用。
    Route::get('orderindex/products', function () {
        return checkModule('order', '\\app\\modules\\order\\backend\\controller\\IndexController', 'productList');
    });
    Route::get('orderindex/product/:id', function ($id) {
        return checkModule('order', '\\app\\modules\\order\\backend\\controller\\IndexController', 'productDetail', $id);
    });
    Route::post('orderindex/create', function () {
        return checkModule('order', '\\app\\modules\\order\\backend\\controller\\IndexController', 'createOrder');
    })->middleware(\app\middleware\RateLimit::class,
        (string)Config::get('rate_limit.order_create.limit', 10),
        (string)Config::get('rate_limit.order_create.window', 60));
    Route::post('orderindex/pay/:id', function ($id) {
        return checkModule('order', '\\app\\modules\\order\\backend\\controller\\IndexController', 'payOrder', $id);
    });
    Route::get('orderindex/status/:id', function ($id) {
        return checkModule('order', '\\app\\modules\\order\\backend\\controller\\IndexController', 'orderStatus', $id);
    });

    // ==========================================================================
    // 自动注册模块路由(前台)
    // 以下模块接口通过 AutoRouteService 自动扫描控制器并注册
    // ==========================================================================
    
    // 自动路由注册
    AutoRouteService::registerCachedRoutes('frontend');
});

// ============================================================================
// admin项目使用的接口 (api/admin/v1)
// ============================================================================
Route::group($adminPrefix, function () {
    // 公开接口
    // 加固: 登录接口单独限流（防爆破），配置项 rate_limit.login（默认10次/60秒）
    Route::post('auth/login', '\\app\\controller\\admin\\Auth/login')
        ->middleware(\app\middleware\RateLimit::class,
            (string)Config::get('rate_limit.login.limit', 10),
            (string)Config::get('rate_limit.login.window', 60));
    // 加固: 验证码接口限流（防刷图形验证码消耗服务器资源），默认30次/60秒
    Route::get('captcha', '\\app\\controller\\admin\\CaptchaController/generate')
        ->middleware(\app\middleware\RateLimit::class,
            (string)Config::get('rate_limit.captcha.limit', 30),
            (string)Config::get('rate_limit.captcha.window', 60));
    // 滑块验证通过凭证（Vben Admin 登录页拖动验证，一次性、绑定 IP+session）
    Route::post('captcha/slider', '\\app\\controller\\admin\\CaptchaController/slider')
        ->middleware(\app\middleware\RateLimit::class,
            (string)Config::get('rate_limit.captcha.limit', 30),
            (string)Config::get('rate_limit.captcha.window', 60));
    // 需要登录的接口
    Route::group(function () {
        Route::post('auth/logout', '\\app\\controller\\admin\\Auth/logout');
        Route::get('auth/info', '\\app\\controller\\admin\\Auth/info');

        // CSRF Token 获取接口（登录后调用，获取 CSRF Token 用于写操作校验）
        Route::get('csrf-token', function (\think\Request $request) {
            $authHeader = $request->header('Authorization', '');
            $identity = 'ip:' . $request->ip();
            if (str_starts_with($authHeader, 'Bearer ')) {
                $identity = 'jwt:' . md5(substr($authHeader, 7));
            }
            $token = \app\middleware\Csrf::getToken($identity);
            return json([
                'code' => 200,
                'message' => 'success',
                'data' => ['token' => $token],
            ]);
        });
        Route::get('dashboard/stats', '\\app\\controller\\admin\\Dashboard/stats');

        // 文件上传
        Route::post('upload/image', '\\app\\controller\\admin\\Upload/image');
        Route::post('upload/images', '\\app\\controller\\admin\\Upload/images');

        // 菜单（按角色权限过滤，用于侧边栏渲染）
        Route::get('menu/authorizedTree', '\\app\\controller\\admin\\MenuController/authorizedTree');
        // 菜单（完整树，用于菜单管理和角色权限设置）
        Route::get('menu/tree', '\\app\\controller\\admin\\MenuController/tree');

        // 管理员管理
        Route::get('admin/list', '\\app\\controller\\admin\\AdminController/list');
        Route::get('admin/detail/:id', '\\app\\controller\\admin\\AdminController/detail');
        Route::get('admin/profile', '\\app\\controller\\admin\\AdminController/profile');
        Route::post('admin/add', '\\app\\controller\\admin\\AdminController/add');
        Route::post('admin/edit/:id', '\\app\\controller\\admin\\AdminController/edit');
        Route::post('admin/delete/:id', '\\app\\controller\\admin\\AdminController/delete');
        Route::post('admin/password', '\\app\\controller\\admin\\AdminController/password');
        Route::post('admin/changePassword/:id', '\\app\\controller\\admin\\AdminController/changePassword');
        Route::post('admin/resetPassword/:id', '\\app\\controller\\admin\\AdminController/resetPassword');
        Route::post('admin/updateStatus/:id', '\\app\\controller\\admin\\AdminController/updateStatus');

        // 角色管理
        Route::get('role/list', '\\app\\controller\\admin\\RoleController/list');
        Route::get('role/all', '\\app\\controller\\admin\\RoleController/all');
        Route::get('role/detail/:id', '\\app\\controller\\admin\\RoleController/detail');
        Route::get('role/permissionTree', '\\app\\controller\\admin\\RoleController/getPermissionTree');
        Route::post('role/add', '\\app\\controller\\admin\\RoleController/add');
        Route::post('role/edit/:id', '\\app\\controller\\admin\\RoleController/edit');
        Route::post('role/delete/:id', '\\app\\controller\\admin\\RoleController/delete');
        Route::get('role/permission/:id', '\\app\\controller\\admin\\RoleController/getPermission');
        Route::post('role/permission/:id', '\\app\\controller\\admin\\RoleController/setPermission');
        Route::get('role/modulePermission/:id', '\\app\\controller\\admin\\RoleController/getModulePermission');
        Route::post('role/modulePermission/:id', '\\app\\controller\\admin\\RoleController/setModulePermission');

        // 操作日志管理
        Route::get('operation-log/list', '\\app\\controller\\admin\\OperationLogController/list');
        Route::get('operation-log/detail/:id', '\\app\\controller\\admin\\OperationLogController/detail');
        Route::post('operation-log/clean', '\\app\\controller\\admin\\OperationLogController/clean');
        Route::get('operation-log/stats', '\\app\\controller\\admin\\OperationLogController/stats');
        Route::get('operation-log/modules', '\\app\\controller\\admin\\OperationLogController/modules');
        Route::get('operation-log/operationTypes', '\\app\\controller\\admin\\OperationLogController/operationTypes');

        // 菜单管理
        Route::get('menu/list', '\\app\\controller\\admin\\MenuController/list');
        Route::get('menu/detail/:id', '\\app\\controller\\admin\\MenuController/detail');
        Route::post('menu/add', '\\app\\controller\\admin\\MenuController/add');
        Route::post('menu/edit/:id', '\\app\\controller\\admin\\MenuController/edit');
        Route::post('menu/delete/:id', '\\app\\controller\\admin\\MenuController/delete');
        Route::post('menu/updateSort', '\\app\\controller\\admin\\MenuController/updateSort');

        // 系统配置
        Route::get('config/list', '\\app\\controller\\admin\\ConfigController/list');
        Route::get('config/all', '\\app\\controller\\admin\\ConfigController/all');
        Route::get('config/getValue', '\\app\\controller\\admin\\ConfigController/getValue');
        Route::post('config/save', '\\app\\controller\\admin\\ConfigController/save');
        Route::get('config/adminUiType', '\\app\\controller\\admin\\ConfigController/getAdminUiType');

        // 分类管理
        Route::get('category/list', '\\app\\controller\\admin\\CategoryController/list');
        Route::get('category/tree', '\\app\\controller\\admin\\CategoryController/tree');
        Route::get('category/all', '\\app\\controller\\admin\\CategoryController/all');
        Route::get('category/allWithChildren', '\\app\\controller\\admin\\CategoryController/allWithChildren');
        Route::get('category/detail/:id', '\\app\\controller\\admin\\CategoryController/detail');
        Route::post('category/add', '\\app\\controller\\admin\\CategoryController/add');
        Route::post('category/edit/:id', '\\app\\controller\\admin\\CategoryController/edit');
        Route::post('category/delete/:id', '\\app\\controller\\admin\\CategoryController/delete');

        // 导航管理
        Route::get('nav/list', '\\app\\controller\\admin\\NavController/list');
        Route::get('nav/tree', '\\app\\controller\\admin\\NavController/tree');
        Route::get('nav/all', '\\app\\controller\\admin\\NavController/all');
        Route::get('nav/allWithChildren', '\\app\\controller\\admin\\NavController/allWithChildren');
        Route::get('nav/detail/:id', '\\app\\controller\\admin\\NavController/detail');
        Route::post('nav/add', '\\app\\controller\\admin\\NavController/add');
        Route::post('nav/edit/:id', '\\app\\controller\\admin\\NavController/edit');
        Route::post('nav/delete/:id', '\\app\\controller\\admin\\NavController/delete');

        // 用户管理
        Route::get('user/list', '\\app\\controller\\admin\\UserController/list');
        Route::get('user/detail/:id', '\\app\\controller\\admin\\UserController/detail');
        Route::post('user/add', '\\app\\controller\\admin\\UserController/add');
        Route::post('user/edit/:id', '\\app\\controller\\admin\\UserController/edit');
        Route::post('user/delete/:id', '\\app\\controller\\admin\\UserController/delete');
        Route::post('user/changePassword/:id', '\\app\\controller\\admin\\UserController/changePassword');
        Route::post('user/resetPassword/:id', '\\app\\controller\\admin\\UserController/resetPassword');
        Route::post('user/bindWechat/:id', '\\app\\controller\\admin\\UserController/bindWechat');
        Route::post('user/unbindWechat/:id', '\\app\\controller\\admin\\UserController/unbindWechat');
        // 用户关联粉丝管理(注意:search-fans 必须放在 :id 路由之前,否则会被 :id 匹配)
        Route::get('user/search-fans', '\\app\\controller\\admin\\UserController/searchFans');
        Route::get('user/:id/wechat-fan', '\\app\\controller\\admin\\UserController/getWechatFan');
        Route::post('user/:id/bind-fan', '\\app\\controller\\admin\\UserController/bindFan');
        Route::post('user/:id/unbind-fan', '\\app\\controller\\admin\\UserController/unbindFan');
        
        // 用户会员组管理
        Route::post('user/:id/assign-group', '\\app\\controller\\admin\\UserController/assignGroup');
        Route::post('user/:id/remove-group', '\\app\\controller\\admin\\UserController/removeGroup');
        Route::get('user/:id/groups', '\\app\\controller\\admin\\UserController/getUserGroups');
        Route::get('user/:id/vip-status', '\\app\\controller\\admin\\UserController/getVipStatus');

        // ==========================================================================
        // 【user-group】- 会员组管理模块(后台)
        // ==========================================================================
        Route::get('user-group/list', '\\app\\controller\\admin\\UserGroupController/list');
        Route::get('user-group/all', '\\app\\controller\\admin\\UserGroupController/getValidGroups');
        Route::get('user-group/stats', '\\app\\controller\\admin\\UserGroupController/getStats');
        Route::get('user-group/detail/:id', '\\app\\controller\\admin\\UserGroupController/detail');
        Route::post('user-group/add', '\\app\\controller\\admin\\UserGroupController/add');
        Route::post('user-group/edit/:id', '\\app\\controller\\admin\\UserGroupController/edit');
        Route::post('user-group/delete/:id', '\\app\\controller\\admin\\UserGroupController/delete');
        Route::post('user-group/batch-delete', '\\app\\controller\\admin\\UserGroupController/batchDelete');
        Route::post('user-group/update-status/:id', '\\app\\controller\\admin\\UserGroupController/updateStatus');
        Route::post('user-group/update-sort/:id', '\\app\\controller\\admin\\UserGroupController/updateSort');
        
        // ==========================================================================
        // 【content-access】- 内容权限配置模块(后台)
        // ==========================================================================
        Route::get('content-access/list', '\\app\\controller\\admin\\ContentAccessController/list');
        Route::get('content-access/get/:contentType/:targetId/[:targetType]', '\\app\\controller\\admin\\ContentAccessController/get');
        Route::get('content-access/stats', '\\app\\controller\\admin\\ContentAccessController/getStats');
        Route::get('content-access/check', '\\app\\controller\\admin\\ContentAccessController/checkAccess');
        Route::post('content-access/check', '\\app\\controller\\admin\\ContentAccessController/checkAccess');
        Route::get('content-access/groups', '\\app\\controller\\admin\\ContentAccessController/getGroups');
        Route::get('content-access/users', '\\app\\controller\\admin\\ContentAccessController/getUsers');
        Route::post('content-access/delete/:contentType/:targetId/[:targetType]', '\\app\\controller\\admin\\ContentAccessController/delete');
        Route::post('content-access/batch-delete', '\\app\\controller\\admin\\ContentAccessController/batchDelete');
        Route::post('content-access/save', '\\app\\controller\\admin\\ContentAccessController/save');
        Route::post('content-access/batch-set', '\\app\\controller\\admin\\ContentAccessController/batchSet');

        // ==========================================================================
        // 【wechat】- 微信模块(后台)
        // ==========================================================================
        // 微信管理(需鉴权)
        Route::get('wechat/config', '\\app\\modules\\wechat\\backend\\controller\\WechatController/getConfig');
        Route::get('wechat/settings', '\\app\\modules\\wechat\\backend\\controller\\WechatController/getSettings');
        Route::get('wechat/check-database', '\\app\\modules\\wechat\\backend\\controller\\WechatController/checkDatabase');
        Route::post('wechat/saveSettings', '\\app\\modules\\wechat\\backend\\controller\\WechatController/saveSettings');
        
        // 自动回复
        Route::get('wechatautoreply/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'list');
        });
        Route::get('wechatautoreply/all', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'all');
        });
        Route::get('wechatautoreply/detail/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'detail', $id);
        });
        Route::post('wechatautoreply/add', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'add');
        });
        Route::post('wechatautoreply/edit/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'edit', $id);
        });
        Route::post('wechatautoreply/delete/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'delete', $id);
        });
        
        // 自动回复关联内容接口
        Route::get('wechatautoreply/getAvailableModules', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'getAvailableModules');
        });
        Route::get('wechatautoreply/getContentList', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'getContentList');
        });
        Route::get('wechatautoreply/getPageList', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'getPageList');
        });
        Route::get('wechatautoreply/getNavList', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatAutoReplyController', 'getNavList');
        });
        
        // 微信用户
        Route::get('wechatuser/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'list');
        });
        Route::get('wechatuser/detail/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'detail', $id);
        });
        Route::post('wechatuser/sync', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'sync');
        });
        // 用户与粉丝关联管理
        Route::post('wechatuser/bind', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'bindUser');
        });
        Route::post('wechatuser/unbind', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'unbindUser');
        });
        Route::get('wechatuser/search-users', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'searchUsers');
        });
        Route::get('wechatuser/search-fans', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatUserController', 'searchFans');
        });
        
        // 微信分组
        Route::get('wechat/group/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatGroupController', 'list');
        });
        Route::get('wechat/group/detail/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatGroupController', 'detail', $id);
        });
        Route::post('wechat/group/add', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatGroupController', 'add');
        });
        Route::post('wechat/group/edit/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatGroupController', 'edit', $id);
        });
        Route::post('wechat/group/delete/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatGroupController', 'delete', $id);
        });
        
        // 微信菜单
        // 安全(2026-12-17): 已移除 wechat/menu/debug 调试路由（泄露数据库名/表结构/堆栈）
        Route::get('wechat/menu/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuController', 'list');
        });
        Route::get('wechat/menu/detail/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuController', 'detail', $id);
        });
        Route::post('wechat/menu/add', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuController', 'add');
        });
        Route::post('wechat/menu/edit/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuController', 'edit', $id);
        });
        Route::post('wechat/menu/delete/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuController', 'delete', $id);
        });
        Route::post('wechat/menu/sync', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuController/sync')->middleware(\app\modules\wechat\middleware\WechatApiCheck::class);
        
        // 微信消息
        Route::get('wechat/message/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMessageController', 'list');
        });
        Route::post('wechat/message/reply', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMessageController', 'reply');
        });
        
        // 场景码
        Route::get('wechat/scene/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatSceneController', 'list');
        });
        Route::get('wechat/scene/detail/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatSceneController', 'detail', $id);
        });
        Route::post('wechat/scene/add', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatSceneController', 'add');
        });
        Route::post('wechat/scene/edit/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatSceneController', 'edit', $id);
        });
        Route::post('wechat/scene/delete/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatSceneController', 'delete', $id);
        });
        Route::post('wechat/scene/generate/:id', '\\app\\modules\\wechat\\backend\\controller\\WechatSceneController/generate')->middleware(\app\modules\wechat\middleware\WechatApiCheck::class);
        
        // 素材管理
        Route::get('wechat/material/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialController', 'list');
        });
        Route::get('wechat/material/getMaterialList', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialController', 'getMaterialList');
        });
        Route::post('wechat/material/upload', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialController/upload')->middleware(\app\modules\wechat\middleware\WechatApiCheck::class);
        Route::post('wechat/material/delete/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialController', 'delete', $id);
        });
        Route::post('wechat/material/sync', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialController/sync')->middleware(\app\modules\wechat\middleware\WechatApiCheck::class);
        Route::post('wechat/material/syncFromWechat', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialController/syncFromWechat')->middleware(\app\modules\wechat\middleware\WechatApiCheck::class);
        
        // 群发消息
        Route::get('masssend/list', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\MassSendController', 'list');
        });
        Route::post('masssend/add', function () {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\MassSendController', 'add');
        });
        Route::post('masssend/edit/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\MassSendController', 'edit', $id);
        });
        Route::post('masssend/delete/:id', function ($id) {
            return checkModule('wechat', '\\app\\modules\\wechat\\backend\\controller\\MassSendController', 'delete', $id);
        });
        Route::post('masssend/send', '\\app\\modules\\wechat\\backend\\controller\\MassSendController/send')
            ->middleware(\app\modules\wechat\middleware\WechatApiCheck::class)
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send.limit', 5),
                (string)Config::get('rate_limit.mass_send.window', 60));

        // 微信客服消息（限流配置：rate_limit.custom_message，默认20次/60秒）
        Route::post('wechat/custom/send', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendMessage')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::post('wechat/custom/sendText', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendText')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::post('wechat/custom/sendImage', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendImage')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::post('wechat/custom/sendVoice', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendVoice')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::post('wechat/custom/sendVideo', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendVideo')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::post('wechat/custom/sendNews', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendNews')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::post('wechat/custom/sendTyping', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/sendTyping')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.custom_message.limit', 20),
                (string)Config::get('rate_limit.custom_message.window', 60));
        Route::get('wechat/custom/messages', '\\app\\modules\\wechat\\backend\\controller\\WechatCustomController/getMessageList');

        // 微信模板消息（限流配置：rate_limit.template_send，默认10次/60秒）
        Route::get('wechat/template/list', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/list');
        Route::post('wechat/template/send', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/send')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.template_send.limit', 10),
                (string)Config::get('rate_limit.template_send.window', 60));
        Route::get('wechat/template/sendLog', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/sendLog');
        Route::post('wechat/template/add', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/add');
        Route::post('wechat/template/edit', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/edit');
        Route::post('wechat/template/delete', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/delete');
        Route::get('wechat/template/industry', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/getIndustry');
        Route::post('wechat/template/setIndustry', '\\app\\modules\\wechat\\backend\\controller\\WechatTemplateController/setIndustry');

        // 微信标签管理
        Route::get('wechat/tag/list', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/list');
        Route::post('wechat/tag/sync', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/sync');
        Route::post('wechat/tag/create', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/create');
        Route::post('wechat/tag/update', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/update');
        Route::post('wechat/tag/delete', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/delete');
        Route::post('wechat/tag/tagUser', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/tagUser');
        Route::post('wechat/tag/untagUser', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/untagUser');
        Route::get('wechat/tag/getUserTags', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/getUserTags');
        Route::get('wechat/tag/getUserByTag', '\\app\\modules\\wechat\\backend\\controller\\WechatTagController/getUserByTag');

        // 微信用户增强
        Route::get('wechat/user/info', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/getInfo');
        Route::post('wechat/user/syncUser', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/syncUser');
        Route::post('wechat/user/updateRemark', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/updateRemark');
        Route::post('wechat/user/batchUpdateRemark', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/batchUpdateRemark');
        Route::get('wechat/user/blacklist', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/getBlacklist');
        Route::post('wechat/user/addToBlacklist', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/addToBlacklist');
        Route::post('wechat/user/removeFromBlacklist', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/removeFromBlacklist');
        Route::post('wechat/user/batchGetUserInfo', '\\app\\modules\\wechat\\backend\\controller\\WechatUserPlusController/batchGetUserInfo');

        // 微信永久素材
        Route::get('wechat/material/plus/list', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/list');
        Route::post('wechat/material/plus/upload', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/uploadPermanent');
        Route::post('wechat/material/plus/uploadVideo', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/uploadVideoPermanent');
        Route::post('wechat/material/plus/uploadVoice', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/uploadVoicePermanent');
        Route::post('wechat/material/plus/delete', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/delete');
        Route::get('wechat/material/plus/detail', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/getDetail');
        Route::get('wechat/material/plus/count', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/getCount');
        Route::get('wechat/material/plus/download', '\\app\\modules\\wechat\\backend\\controller\\WechatMaterialPlusController/download');

        // 微信高级群发（限流配置：rate_limit.mass_send_plus，默认10次/60秒）
        Route::post('wechat/mass/sendByTag', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/sendByTag')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send_plus.limit', 10),
                (string)Config::get('rate_limit.mass_send_plus.window', 60));
        Route::post('wechat/mass/sendByOpenid', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/sendByOpenid')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send_plus.limit', 10),
                (string)Config::get('rate_limit.mass_send_plus.window', 60));
        Route::post('wechat/mass/sendNews', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/sendNews')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send_plus.limit', 10),
                (string)Config::get('rate_limit.mass_send_plus.window', 60));
        Route::post('wechat/mass/sendVideo', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/sendVideo')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send_plus.limit', 10),
                (string)Config::get('rate_limit.mass_send_plus.window', 60));
        Route::post('wechat/mass/sendVoice', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/sendVoice')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send_plus.limit', 10),
                (string)Config::get('rate_limit.mass_send_plus.window', 60));
        Route::post('wechat/mass/preview', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/preview')
            ->middleware(\app\middleware\RateLimit::class,
                (string)Config::get('rate_limit.mass_send_plus.limit', 10),
                (string)Config::get('rate_limit.mass_send_plus.window', 60));
        Route::get('wechat/mass/status', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/getStatus');
        Route::post('wechat/mass/cancel', '\\app\\modules\\wechat\\backend\\controller\\MassSendPlusController/cancel');

        // 微信草稿箱
        Route::get('wechat/draft/list', '\\app\\modules\\wechat\\backend\\controller\\WechatDraftController/list');
        Route::post('wechat/draft/create', '\\app\\modules\\wechat\\backend\\controller\\WechatDraftController/create');
        Route::post('wechat/draft/update', '\\app\\modules\\wechat\\backend\\controller\\WechatDraftController/update');
        Route::get('wechat/draft/detail', '\\app\\modules\\wechat\\backend\\controller\\WechatDraftController/detail');
        Route::post('wechat/draft/delete', '\\app\\modules\\wechat\\backend\\controller\\WechatDraftController/delete');
        Route::post('wechat/draft/createFromContent', '\\app\\modules\\wechat\\backend\\controller\\WechatDraftController/createFromContent');

        // 微信发布管理
        Route::get('wechat/publish/list', '\\app\\modules\\wechat\\backend\\controller\\WechatPublishController/list');
        Route::post('wechat/publish/publish', '\\app\\modules\\wechat\\backend\\controller\\WechatPublishController/publish');
        Route::get('wechat/publish/status', '\\app\\modules\\wechat\\backend\\controller\\WechatPublishController/getStatus');
        Route::post('wechat/publish/delete', '\\app\\modules\\wechat\\backend\\controller\\WechatPublishController/delete');

        // 微信场景增强
        Route::get('wechat/scene/plus/list', '\\app\\modules\\wechat\\backend\\controller\\WechatScenePlusController/list');
        Route::post('wechat/scene/plus/create', '\\app\\modules\\wechat\\backend\\controller\\WechatScenePlusController/create');
        Route::post('wechat/scene/plus/generate', '\\app\\modules\\wechat\\backend\\controller\\WechatScenePlusController/generate');
        Route::post('wechat/scene/plus/generatePermanent', '\\app\\modules\\wechat\\backend\\controller\\WechatScenePlusController/generatePermanent');
        Route::post('wechat/scene/plus/generateTemp', '\\app\\modules\\wechat\\backend\\controller\\WechatScenePlusController/generateTemp');
        Route::post('wechat/scene/plus/delete', '\\app\\modules\\wechat\\backend\\controller\\WechatScenePlusController/delete');

        // 微信数据统计
        Route::get('wechat/stats/userSummary', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getUserSummary');
        Route::get('wechat/stats/userCumulate', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getUserCumulate');
        Route::get('wechat/stats/articleSummary', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getArticleSummary');
        Route::get('wechat/stats/articleTotal', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getArticleTotal');
        Route::get('wechat/stats/upstreamMsg', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getUpstreamMsg');
        Route::get('wechat/stats/upstreamMsgDist', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getUpstreamMsgDist');
        Route::get('wechat/stats/upstreamMsgHour', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getUpstreamMsgHour');
        Route::get('wechat/stats/interfaceSummary', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getInterfaceSummary');
        Route::get('wechat/stats/shareSummary', '\\app\\modules\\wechat\\backend\\controller\\WechatStatsController/getShareSummary');

        // 微信辅助功能
        Route::post('wechat/helper/clearQuota', '\\app\\modules\\wechat\\backend\\controller\\WechatHelperController/clearQuota');
        Route::get('wechat/helper/callbackIp', '\\app\\modules\\wechat\\backend\\controller\\WechatHelperController/getCallbackIp');
        Route::post('wechat/helper/createShortUrl', '\\app\\modules\\wechat\\backend\\controller\\WechatHelperController/createShortUrl');
        Route::get('wechat/helper/checkHealth', '\\app\\modules\\wechat\\backend\\controller\\WechatHelperController/checkHealth');

        // 微信菜单增强
        Route::post('wechat/menu/fetch', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuPlusController/fetch');
        Route::post('wechat/menu/deleteAll', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuPlusController/deleteAll');
        Route::post('wechat/menu/createConditional', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuPlusController/createConditional');
        Route::post('wechat/menu/deleteConditional', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuPlusController/deleteConditional');
        Route::post('wechat/menu/tryMatch', '\\app\\modules\\wechat\\backend\\controller\\WechatMenuPlusController/tryMatch');

        // ==========================================================================
        // 【page】- 单页模块(后台)
        // ==========================================================================
        Route::get('page/getConfig', '\\app\\modules\\page\\backend\\controller\\AdminController/getConfig');
        Route::post('page/saveConfig', '\\app\\modules\\page\\backend\\controller\\AdminController/saveConfig');
        Route::get('page/list', function () {
            return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'list');
        });
        Route::get('page/all', function () {
            return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'all');
        });
        Route::get('page/detail/:id', function ($id) {
            return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'detail', $id);
        });
        Route::post('page/add', function () {
            return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'add');
        });
        Route::post('page/edit/:id', function ($id) {
            return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'edit', $id);
        });
        Route::post('page/delete/:id', function ($id) {
            return checkModule('page', '\\app\\modules\\page\\backend\\controller\\AdminController', 'delete', $id);
        });
        // 单页权限配置接口
        Route::get('page/:id/access', '\\app\\controller\\admin\\ContentAccessController/get');
        Route::post('page/:id/access', '\\app\\controller\\admin\\ContentAccessController/save');
        Route::post('page/batch-access', '\\app\\controller\\admin\\ContentAccessController/batchSet');
        // 前台权限验证接口
        Route::get('page/list-with-access', '\\app\\modules\\page\\backend\\controller\\AdminController/listWithAccess');
        Route::get('page/:slug/check-access', '\\app\\modules\\page\\backend\\controller\\AdminController/checkAccess');

        // ==========================================================================
        // 【content】- 内容模块(后台)
        // ==========================================================================
        Route::get('content/getConfig', '\\app\\modules\\content\\backend\\controller\\AdminController/getConfig');
        Route::post('content/saveConfig', '\\app\\modules\\content\\backend\\controller\\AdminController/saveConfig');
        Route::get('content/list', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'list');
        });
        Route::get('content/detail/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'detail', $id);
        });
        Route::post('content/add', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'add');
        });
        Route::post('content/edit/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'edit', $id);
        });
        Route::post('content/delete/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'delete', $id);
        });
        Route::post('content/batchDelete', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'batchDelete');
        });
        Route::post('content/batchMoveCategory', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'batchMoveCategory');
        });
        Route::post('content/batchAddFlag', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'batchAddFlag');
        });
        Route::post('content/batchRemoveFlag', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\AdminController', 'batchRemoveFlag');
        });
        // 内容权限配置接口
        Route::get('content/:id/access', '\\app\\controller\\admin\\ContentAccessController/get');
        Route::post('content/:id/access', '\\app\\controller\\admin\\ContentAccessController/save');
        Route::post('content/batch-access', '\\app\\controller\\admin\\ContentAccessController/batchSet');
        // 前台权限验证接口
        Route::get('content/list-with-access', '\\app\\modules\\content\\backend\\controller\\AdminController/listWithAccess');
        Route::get('content/:slug/check-access', '\\app\\modules\\content\\backend\\controller\\AdminController/checkAccess');

        // ==========================================================================
        // 【tag】- 标签模块(后台)
        // ==========================================================================
        Route::get('tag/getConfig', '\\app\\modules\\tag\\backend\\controller\\TagController/getConfig');
        Route::post('tag/saveConfig', '\\app\\modules\\tag\\backend\\controller\\TagController/saveConfig');
        Route::get('tag/list', function () {
            return checkModule('tag', '\\app\\modules\\tag\\backend\\controller\\TagController', 'list');
        });
        Route::post('tag/replaceAll', '\\app\\modules\\tag\\backend\\controller\\TagController/replaceAll');
        Route::post('tag/add', '\\app\\modules\\tag\\backend\\controller\\TagController/add');
        Route::post('tag/edit/:id', '\\app\\modules\\tag\\backend\\controller\\TagController/edit');
        Route::post('tag/delete/:id', '\\app\\modules\\tag\\backend\\controller\\TagController/delete');

        // ==========================================================================
        // 【advert】- 广告模块(后台)
        // ==========================================================================
        Route::get('advert/getConfig', '\\app\\modules\\advert\\backend\\controller\\AdvertController/getConfig');
        Route::post('advert/saveConfig', '\\app\\modules\\advert\\backend\\controller\\AdvertController/saveConfig');
        Route::get('advert/all', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'all');
        });
        Route::get('advert/list', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertController', 'list');
        });
        Route::post('advert/add', '\\app\\modules\\advert\\backend\\controller\\AdvertController/add');
        Route::post('advert/edit/:id', '\\app\\modules\\advert\\backend\\controller\\AdvertController/edit');
        Route::post('advert/delete/:id', '\\app\\modules\\advert\\backend\\controller\\AdvertController/delete');
        Route::get('advert/position/list', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'list');
        });
        Route::get('advert/position/all', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'all');
        });
        Route::get('advert/position/detail/:id', function ($id) {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'detail', $id);
        });
        Route::post('advert/position/add', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'add');
        });
        Route::post('advert/position/edit/:id', function ($id) {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'edit', $id);
        });
        Route::post('advert/position/delete/:id', function ($id) {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'delete', $id);
        });
        Route::get('advertposition/list', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'list');
        });
        Route::get('advertposition/all', function () {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'all');
        });
        Route::get('advertposition/detail/:id', function ($id) {
            return checkModule('advert', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController', 'detail', $id);
        });
        Route::post('advertposition/add', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController/add');
        Route::post('advertposition/edit/:id', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController/edit');
        Route::post('advertposition/delete/:id', '\\app\\modules\\advert\\backend\\controller\\AdvertPositionController/delete');

        // ==========================================================================
        // 【friendlink】- 友情链接模块(后台)
        // ==========================================================================
        Route::get('friendlink/getConfig', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController/getConfig');
        Route::post('friendlink/saveConfig', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController/saveConfig');
        Route::get('friendlinkcategory/list', function () {
            return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController', 'list');
        });
        Route::get('friendlinkcategory/all', function () {
            return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController', 'all');
        });
        Route::post('friendlinkcategory/add', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController/add');
        Route::post('friendlinkcategory/edit/:id', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController/edit');
        Route::post('friendlinkcategory/delete/:id', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkCategoryController/delete');
        Route::get('friendlink/list', function () {
            return checkModule('friendlink', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController', 'list');
        });
        Route::post('friendlink/add', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController/add');
        Route::post('friendlink/edit/:id', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController/edit');
        Route::post('friendlink/delete/:id', '\\app\\modules\\friendlink\\backend\\controller\\FriendlinkController/delete');

        // ==========================================================================
        // 【guestbook】- 留言模块(后台)
        // ==========================================================================
        Route::get('guestbook/getConfig', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController/getConfig');
        Route::post('guestbook/saveConfig', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController/saveConfig');
        Route::get('guestbook/list', function () {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'list');
        });
        Route::get('guestbook/detail/:id', function ($id) {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'detail', $id);
        });
        Route::post('guestbook/edit/:id', function ($id) {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'edit', $id);
        });
        Route::post('guestbook/delete/:id', function ($id) {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'delete', $id);
        });
        Route::post('guestbook/check/:id', function ($id) {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'check', $id);
        });
        Route::post('guestbook/batchCheck', function () {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'batchCheck');
        });
        Route::post('guestbook/batchSetStatus', function () {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'batchSetStatus');
        });
        Route::post('guestbook/batchDelete', function () {
            return checkModule('guestbook', '\\app\\modules\\guestbook\\backend\\controller\\GuestbookController', 'batchDelete');
        });

        // ==========================================================================
        // 【codegen】- 代码生成模块(后台)
        // ==========================================================================
        Route::get('codegen/list', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/list');
        Route::get('codegen/detail/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/detail');
        Route::post('codegen/add', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/add');
        Route::post('codegen/edit/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/edit');
        Route::post('codegen/delete/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/delete');
        Route::post('codegen/generate/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/generate');
        Route::post('codegen/uninstall/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/uninstall');
        Route::get('codegen/preview/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/preview');
        Route::post('codegen/cleanup/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/cleanup');
        Route::get('codegen/backup-list/:id', '\\app\\modules\\codegen\\backend\\controller\\CodegenController/getBackupList');

        // ==========================================================================
        // 【customapi】- 万能API模块(后台)
        // ==========================================================================
        Route::get('custom-api-rule/list', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/list');
        Route::get('custom-api-rule/detail/:id', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/detail');
        Route::post('custom-api-rule/add', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/add');
        Route::post('custom-api-rule/edit/:id', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/edit');
        Route::post('custom-api-rule/delete/:id', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/delete');
        Route::post('custom-api-rule/toggleStatus/:id', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/toggleStatus');
        Route::post('custom-api-rule/copy/:id', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/copy');
        Route::rule('custom-api-rule/testSql', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/testSql', 'GET|POST');
        Route::get('custom-api-rule/getTableList', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/getTableList');
        Route::get('custom-api-rule/getTableFields', '\\app\\modules\\customapi\\backend\\controller\\CustomApiRuleController/getTableFields');

        // 模块管理
        Route::get('module/list', '\\app\\controller\\admin\\ModuleController/list');
        Route::get('module/available', '\\app\\controller\\admin\\ModuleController/available');
        Route::get('module/all', '\\app\\controller\\admin\\ModuleController/all');
        Route::get('module/permissions', '\\app\\controller\\admin\\ModuleController/permissions');
        Route::get('module/detail/:code', '\\app\\controller\\admin\\ModuleController/detail');
        Route::get('module/config/:code', '\\app\\controller\\admin\\ModuleController/getConfig');
        Route::post('module/config/:code', '\\app\\controller\\admin\\ModuleController/saveConfig');
        Route::post('module/install/:code', '\\app\\controller\\admin\\ModuleController/install');
        Route::post('module/uninstall/:code', '\\app\\controller\\admin\\ModuleController/uninstall');
        Route::post('module/sync', '\\app\\controller\\admin\\ModuleController/sync');
        Route::post('module/refreshAfterInstall', '\\app\\controller\\admin\\ModuleController/refreshAfterInstall');

        // 系统管理
        Route::get('system/info', '\\app\\controller\\admin\\SystemController/getSystemInfo');
        Route::post('system/clearCache', '\\app\\controller\\admin\\SystemController/clearCache');

        // ==========================================================================
        // 【share-url】- 内容分享链接生成(供后台"分享二维码"功能调用)
        // 支持 type=page|content,id 接受主键或 slug
        // ==========================================================================
        Route::get('share-url/:type/:id', '\\app\\controller\\admin\\ShareUrlController/index');

        // ==========================================================================
        // 【miniapp】- 微信小程序模块(后台)
        // ==========================================================================
        // 模块配置
        Route::get('miniappconfig/getConfig', '\\app\\modules\\miniapp\\controller\\MiniappConfigController/getConfig');
        Route::post('miniappconfig/saveConfig', '\\app\\modules\\miniapp\\controller\\MiniappConfigController/saveConfig');
        // 页面管理
        Route::get('miniapppage/list', function () {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'list');
        });
        Route::get('miniapppage/detail/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'detail', $id);
        });
        Route::post('miniapppage/add', function () {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'add');
        });
        Route::post('miniapppage/edit/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'edit', $id);
        });
        Route::post('miniapppage/delete/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'delete', $id);
        });
        Route::post('miniapppage/batchDelete', function () {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'batchDelete');
        });
        Route::post('miniapppage/updateStatus/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappPageController', 'updateStatus', $id);
        });
        // 小程序用户管理
        Route::get('miniappuser/list', function () {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappUserController', 'list');
        });
        Route::get('miniappuser/detail/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappUserController', 'detail', $id);
        });
        Route::post('miniappuser/updateStatus/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappUserController', 'updateStatus', $id);
        });
        Route::post('miniappuser/delete/:id', function ($id) {
            return checkModule('miniapp', '\\app\\modules\\miniapp\\controller\\MiniappUserController', 'delete', $id);
        });

        // ==========================================================================
        // 【order】- 订单系统模块(后台)
        // ==========================================================================
        // 模块配置
        Route::get('order/getConfig', '\\app\\modules\\order\\backend\\controller\\PaymentController/getConfig');
        Route::post('order/saveConfig', '\\app\\modules\\order\\backend\\controller\\PaymentController/saveConfig');
        // 商品管理
        Route::get('orderproduct/list', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'list');
        });
        Route::get('orderproduct/all', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'all');
        });
        Route::get('orderproduct/detail/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'detail', $id);
        });
        Route::post('orderproduct/add', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'add');
        });
        Route::post('orderproduct/edit/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'edit', $id);
        });
        Route::post('orderproduct/delete/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'delete', $id);
        });
        Route::post('orderproduct/updateStatus/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\ProductController', 'updateStatus', $id);
        });
        // 订单管理
        Route::get('order/list', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\OrderController', 'list');
        });
        Route::get('order/detail/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\OrderController', 'detail', $id);
        });
        Route::post('order/cancel/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\OrderController', 'cancel', $id);
        });
        Route::post('order/refund/:id', function ($id) {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\OrderController', 'refund', $id);
        });
        Route::get('order/statistics', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\OrderController', 'statistics');
        });
        // 支付记录
        Route::get('orderpayment/list', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\PaymentController', 'paymentList');
        });
        // 支付配置读写
        Route::get('orderpayment/getPayConfig', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\PaymentController', 'getPayConfig');
        });
        Route::post('orderpayment/savePayConfig', function () {
            return checkModule('order', '\\app\\modules\\order\\backend\\controller\\PaymentController', 'savePayConfig');
        });

        // ==========================================================================
        // 自动注册模块路由(后台)
        // 以下模块接口通过 AutoRouteService 自动扫描控制器并注册
        // ==========================================================================
        
        // 自动路由注册
        AutoRouteService::registerCachedRoutes('admin');
        
        // 【content】- API输出规则管理(后台)
        // 注意：这些路由必须在自动路由之后注册，以确保优先匹配
        Route::get('content/api-rules', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'list');
        });
        Route::get('content/api-rules/detail/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'detail', $id);
        });
        Route::post('content/api-rules/add', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'add');
        });
        Route::post('content/api-rules/edit/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'edit', $id);
        });
        Route::post('content/api-rules/delete/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'delete', $id);
        });
        Route::post('content/api-rules/toggleStatus/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'toggleStatus', $id);
        });
        Route::post('content/api-rules/copy/:id', function ($id) {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'copy', $id);
        });
        Route::get('content/api-rules/tableFields', function () {
            return checkModule('content', '\\app\\modules\\content\\backend\\controller\\ApiOutputRuleController', 'getTableFields');
        });

        // ==========================================================================
        // 【governance】- 规范治理模块(后台)
        // ==========================================================================
        // 规范条款管理
        Route::get('governance/standards/list', '\\app\\controller\\admin\\GovernanceStandardController/list');
        Route::get('governance/standards/detail/:id', '\\app\\controller\\admin\\GovernanceStandardController/detail');
        Route::post('governance/standards/add', '\\app\\controller\\admin\\GovernanceStandardController/add');
        Route::post('governance/standards/edit/:id', '\\app\\controller\\admin\\GovernanceStandardController/edit');
        Route::post('governance/standards/delete/:id', '\\app\\controller\\admin\\GovernanceStandardController/delete');
        Route::post('governance/standards/update-status/:id', '\\app\\controller\\admin\\GovernanceStandardController/updateStatus');
        Route::get('governance/standards/check-code-unique', '\\app\\controller\\admin\\GovernanceStandardController/checkCodeUnique');

        // 规范分析器
        Route::post('governance/standards/analyze', '\\app\\controller\\admin\\GovernanceAnalyzerController/analyze');
        Route::get('governance/standards/gaps', '\\app\\controller\\admin\\GovernanceAnalyzerController/gaps');
        Route::post('governance/standards/gaps/save', '\\app\\controller\\admin\\GovernanceAnalyzerController/saveGaps');

        // 技能文件同步服务
        Route::post('governance/standards/sync-skills', '\\app\\controller\\admin\\SkillSyncController/sync');
        Route::get('governance/standards/sync-report', '\\app\\controller\\admin\\SkillSyncController/getReport');

        // 文档校验器
        Route::post('governance/standards/validate-docs', '\\app\\controller\\admin\\DocumentValidatorController/validateDocs');
        Route::get('governance/standards/validation-report', '\\app\\controller\\admin\\DocumentValidatorController/getReport');

        // ==========================================================================
        // 【governance】- 缺陷清单管理(后台)
        // ==========================================================================
        Route::get('governance/defects/list', '\\app\\controller\\admin\\GovernanceDefectController/list');
        Route::get('governance/defects/detail/:id', '\\app\\controller\\admin\\GovernanceDefectController/detail');
        Route::post('governance/defects/add', '\\app\\controller\\admin\\GovernanceDefectController/add');
        Route::post('governance/defects/edit/:id', '\\app\\controller\\admin\\GovernanceDefectController/edit');
        Route::post('governance/defects/delete/:id', '\\app\\controller\\admin\\GovernanceDefectController/delete');
        Route::post('governance/defects/update-status/:id', '\\app\\controller\\admin\\GovernanceDefectController/updateStatus');
        Route::get('governance/defects/check-code-unique', '\\app\\controller\\admin\\GovernanceDefectController/checkCodeUnique');

        // 修复验证
        Route::post('governance/defects/:id/verify', '\\app\\controller\\admin\\DefectVerifyController/verify');
        Route::get('governance/defects/:id/records', '\\app\\controller\\admin\\DefectVerifyController/getRecords');
        Route::post('governance/defects/:id/rollback', '\\app\\controller\\admin\\DefectVerifyController/rollback');

        // 缺陷清单管理（前台）
        Route::get('governance/defects/stats', '\\app\\controller\\admin\\GovernanceDefectController/getStats');

        // ==========================================================================
        // 【governance】- 漏洞清单管理(后台)
        // ==========================================================================
        Route::get('governance/vulnerabilities/list', '\\app\\controller\\admin\\GovernanceVulnerabilityController/list');
        Route::get('governance/vulnerabilities/detail/:id', '\\app\\controller\\admin\\GovernanceVulnerabilityController/detail');
        Route::post('governance/vulnerabilities/add', '\\app\\controller\\admin\\GovernanceVulnerabilityController/add');
        Route::post('governance/vulnerabilities/edit/:id', '\\app\\controller\\admin\\GovernanceVulnerabilityController/edit');
        Route::post('governance/vulnerabilities/delete/:id', '\\app\\controller\\admin\\GovernanceVulnerabilityController/delete');
        Route::post('governance/vulnerabilities/update-status/:id', '\\app\\controller\\admin\\GovernanceVulnerabilityController/updateStatus');
        Route::get('governance/vulnerabilities/check-code-unique', '\\app\\controller\\admin\\GovernanceVulnerabilityController/checkCodeUnique');
        Route::get('governance/vulnerabilities/high-risk-count', '\\app\\controller\\admin\\GovernanceVulnerabilityController/getHighRiskCount');

        // 安全扫描
        Route::post('governance/vulnerabilities/detect-secrets', '\\app\\controller\\admin\\SecurityScanController/detectSecrets');
        Route::get('governance/vulnerabilities/secrets', '\\app\\controller\\admin\\SecurityScanController/getSecretFindings');
        Route::post('governance/vulnerabilities/secrets/save', '\\app\\controller\\admin\\SecurityScanController/saveSecretFindings');
        Route::get('governance/vulnerabilities/detect-sql-injection', '\\app\\controller\\admin\\SecurityScanController/detectSqlInjection');
        Route::get('governance/vulnerabilities/detect-xss', '\\app\\controller\\admin\\SecurityScanController/detectXss');
        Route::get('governance/vulnerabilities/detect-csrf', '\\app\\controller\\admin\\SecurityScanController/detectCsrf');
        Route::post('governance/vulnerabilities/full-scan', '\\app\\controller\\admin\\SecurityScanController/fullScan');

        // ==========================================================================
        // 【governance】- 质量门禁与交付检查(后台)
        // ==========================================================================
        // 质量门禁
        Route::post('governance/delivery/gate', '\\app\\controller\\admin\\QualityGateController/execute');
        Route::get('governance/delivery/gate-result', '\\app\\controller\\admin\\QualityGateController/getResult');
        Route::post('governance/delivery/gate/save', '\\app\\controller\\admin\\QualityGateController/saveReport');

        // 报告管理
        Route::get('governance/delivery/reports', '\\app\\controller\\admin\\DeliveryReportController/list');
        Route::get('governance/delivery/reports/:id', '\\app\\controller\\admin\\DeliveryReportController/detail');
        Route::post('governance/delivery/reports/:id', '\\app\\controller\\admin\\DeliveryReportController/detail');
        Route::post('governance/delivery/reports/delete/:id', '\\app\\controller\\admin\\DeliveryReportController/delete');
        Route::get('governance/delivery/reports/:id/compare', '\\app\\controller\\admin\\DeliveryReportController/compare');
        Route::get('governance/delivery/trend', '\\app\\controller\\admin\\DeliveryReportController/getTrend');
        
    })->middleware([
        \app\middleware\RateLimit::class,  // 限流：默认 60次/60秒
        \app\middleware\Auth::class,
        \app\middleware\Csrf::class,       // CSRF 防护：写操作校验 X-CSRF-Token
        \app\middleware\PermissionCheck::class,
        \app\middleware\OperationLog::class,  // 操作日志记录
    ]);
});

// ============================================================================
// 404 路由 - 处理所有未匹配的请求
// ============================================================================
Route::miss(function() {
    return json([
        'code' => 404,
        'message' => '接口不存在',
        'data' => null
    ], 404);
});
