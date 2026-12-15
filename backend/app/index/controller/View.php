<?php
declare(strict_types=1);

namespace app\index\controller;

use app\BaseController;
use app\library\QueryHelper;
use think\exception\HttpException;
use think\response\View as ViewResponse;

/**
 * 公共视图渲染控制器（MVC 规范版）
 *
 * 【方案 B：基于 Think 模板引擎的非前后端分离页面】
 *
 * 设计原则：
 *   - 控制器负责所有业务逻辑（数据查询、分页、搜索、表单处理等）
 *   - 模板只负责展示结果和简单的判断/循环渲染
 *   - 禁止在模板中使用 {php} 块写业务逻辑
 *
 * 模板引擎：
 *   type=Think（来自 topthink/think-template）
 *   模板语法参考：https://www.kancloud.cn/manual/think-template/
 */
class View extends BaseController
{
    // ==========================================================================
    // 公共方法：为所有页面提供基础数据
    // ==========================================================================

    /**
     * 准备公共模板变量
     *
     * 所有模板都能用到的"全局"数据：站点信息、导航、用户、IP 等。
     * 实际项目中建议把数据获取逻辑拆分到 Service 层。
     *
     * @access protected
     * @param  string|null $currentPath 当前路径（用于导航高亮），为空则自动获取
     * @return array 模板变量数组
     */
    protected function prepareCommonData(?string $currentPath = null): array
    {
        // 当前请求路径，用于导航项高亮判断
        if ($currentPath === null) {
            $currentPath = '/' . trim($this->request->pathinfo(), '/');
        }

        // 演示用导航菜单（实际项目可从数据库读取）
        $navData = [
            ['title' => '首页',         'url' => '/site/'],
            ['title' => '关于我们',     'url' => '/site/about'],
            ['title' => '团队介绍',     'url' => '/site/about/team'],
            ['title' => '新闻列表',     'url' => '/site/news/list'],
            ['title' => '联系我们',     'url' => '/site/contact'],
            ['title' => '用户中心',     'url' => '/site/user/profile'],
        ];
        // 给每个导航项附加 active 字段，模板中用 class="{$item.active}" 高亮
        foreach ($navData as &$item) {
            $item['active'] = ($currentPath === rtrim($item['url'], '/')) ? 'active' : '';
        }
        unset($item);

        return [
            // 站点基础信息（演示用，实际可读 site_config 表）
            'site' => [
                'name'      => 'RskyCMS',
                'slogan'    => '简单 · 高效 · 易扩展',
                'url'       => $this->request->domain(),
                'year'      => date('Y'),
                'copyright' => '© ' . date('Y') . ' RskyCMS Powered by ThinkPHP',
            ],

            // 当前渲染时间（演示用）
            'now' => date('Y-m-d H:i:s'),

            // 导航菜单（已附加 active 字段）
            'nav' => $navData,

            // 演示用当前用户信息（实际项目应从 session 或 token 中解析）
            'user' => [
                'id'        => 0,
                'nickname'  => '游客',
                'avatar'    => '/static/images/default-avatar.png',
                'is_login'  => false,
            ],

            // 客户端 IP（预计算，避免模板里写 $Request.ip|default='...' 触发 PHP 8 的 isset() 限制）
            'client_ip' => $this->request->ip() ?: '0.0.0.0',

            // 当前请求的 Request 对象，方便模板中取任意输入
            'request' => $this->request,
        ];
    }

    // ==========================================================================
    // 页面方法：每个页面对应一个控制器方法
    // ==========================================================================

    /**
     * 首页
     *
     * URL: /site/ 或 /site
     * 模板: public/site/index/index.html
     *
     * @access public
     * @return ViewResponse
     */
    public function index(): ViewResponse
    {
        // 根据当前小时生成问候语
        $hour = (int) date('H');
        $greeting = match (true) {
            $hour < 6  => '凌晨好',
            $hour < 12 => '早上好',
            $hour < 18 => '下午好',
            default    => '晚上好',
        };

        // 特性列表
        $features = [
            ['icon' => '🚀', 'title' => '零构建', 'desc' => '修改 .html 模板立即生效，无需 npm run build'],
            ['icon' => '🔒', 'title' => '强安全', 'desc' => '.htaccess 拒绝直接访问，业务逻辑不会泄露'],
            ['icon' => '🧩', 'title' => '易扩展', 'desc' => '控制器、视图、模型分层清晰，可平滑升级到前后端分离'],
            ['icon' => '⚡', 'title' => '高性能', 'desc' => '服务器端渲染，SEO 友好，首屏直出'],
        ];

        $data = $this->prepareCommonData();
        $data['greeting'] = $greeting;
        $data['features'] = $features;

        return view('/index/index', $data);
    }

    /**
     * 关于我们
     *
     * URL: /site/about
     * 模板: public/site/about/index.html
     *
     * @access public
     * @return ViewResponse
     */
    public function aboutIndex(): ViewResponse
    {
        // 发展历程数据（演示用，实际项目可从数据库读取）
        $milestones = [
            ['year' => '2023', 'event' => '项目立项，初版架构设计完成'],
            ['year' => '2024', 'event' => '核心 CMS 功能上线，模块化插件体系建立'],
            ['year' => '2025', 'event' => '微信生态深度整合，多端方案发布'],
            ['year' => '2026', 'event' => 'AI 辅助内容生成与代码生成模块上线'],
        ];

        $data = $this->prepareCommonData();
        $data['milestones'] = $milestones;

        return view('/about/index', $data);
    }

    /**
     * 团队介绍（含搜索）
     *
     * URL: /site/about/team?q=前端
     * 模板: public/site/about/team.html
     *
     * @access public
     * @return ViewResponse
     */
    public function aboutTeam(): ViewResponse
    {
        // 团队成员数据（演示用）
        $team = [
            ['name' => '张三', 'role' => '技术负责人', 'tags' => ['PHP', '架构', '性能优化'], 'intro' => '10 年 PHP 开发经验，主导过多个百万级用户产品。'],
            ['name' => '李四', 'role' => '前端架构师',  'tags' => ['Vue', 'React', '工程化'], 'intro' => '专注前端工程化体系建设，推动组件库与 CI/CD 落地。'],
            ['name' => '王五', 'role' => '产品经理',    'tags' => ['用户研究', '数据分析'],   'intro' => '从用户视角出发，擅长把复杂需求拆解为可落地迭代。'],
            ['name' => '赵六', 'role' => 'UI 设计师',    'tags' => ['设计系统', '品牌'],     'intro' => '统一设计语言，让产品在视觉上保持一致的高级感。'],
            ['name' => '钱七', 'role' => '运维工程师',   'tags' => ['Linux', 'Docker', 'K8s'], 'intro' => '保障生产环境稳定，自动化一切可以自动化的事情。'],
            ['name' => '孙八', 'role' => '测试工程师',   'tags' => ['自动化', '性能测试'],     'intro' => '为产品质量保驾护航，让上线更有底气。'],
        ];

        // 给每个成员预计算头像首字符（避免在模板里调用 mb_substr）
        foreach ($team as &$m) {
            $m['initial'] = mb_substr($m['name'], 0, 1);
        }
        unset($m);

        // 搜索过滤：基于 ?q= 参数模糊匹配姓名/职位/标签
        $q = trim($this->request->get('q', ''));
        if ($q !== '') {
            $team = array_values(array_filter($team, function ($m) use ($q) {
                if (mb_stripos($m['name'], $q) !== false) return true;
                if (mb_stripos($m['role'], $q) !== false) return true;
                foreach ($m['tags'] as $tag) {
                    if (mb_stripos($tag, $q) !== false) return true;
                }
                return false;
            }));
        }

        $data = $this->prepareCommonData();
        $data['q'] = $q;
        $data['team'] = $team;
        $data['count'] = count($team);

        return view('/about/team', $data);
    }

    /**
     * 新闻列表（含分页+搜索）
     *
     * URL: /site/news/list?page=1&q=关键词
     * 模板: public/site/news/list.html
     *
     * 数据来源：
     *   1. 优先查询项目数据库（Content 模块的 ContentModel）
     *   2. 数据库不可用时使用内置演示数据
     *
     * @access public
     * @return ViewResponse
     */
    public function newsList(): ViewResponse
    {
        // 读取分页参数
        $page     = max(1, (int) $this->request->get('page', 1));
        $pageSize = 5;  // 每页条数
        $keyword  = trim($this->request->get('q', ''));

        // 尝试查询项目数据库
        $newsList  = [];
        $total     = 0;
        $useApiData = false;
        $apiError  = '';

        try {
            if (class_exists('\\app\\modules\\content\\model\\Content')) {
                $query = \app\modules\content\model\Content::where('status', 1)
                    ->order('listorder', 'asc')
                    ->order('id', 'desc');

                if ($keyword !== '') {
                    // 转义 LIKE 通配符，防止注入
                    $escapedKeyword = QueryHelper::escapeLike($keyword);
                    $query->where(function ($q) use ($escapedKeyword) {
                        $q->where('title', 'like', "%{$escapedKeyword}%")
                          ->whereOr('description', 'like', "%{$escapedKeyword}%");
                    });
                }

                $total    = $query->count();
                $newsList = $query->page($page, $pageSize)->select()->toArray();
                $useApiData = true;
            }
        } catch (\Throwable $e) {
            $apiError   = $e->getMessage();
            $useApiData = false;
        }

        // 数据库不可用时的演示数据
        if (!$useApiData) {
            $demoAll = [
                ['id' => 1, 'title' => 'ThinkPHP 8.0 正式发布，性能全面提升',   'description' => '新版框架对内核进行了深度优化，路由和视图引擎效率提升 30%。',   'inputtime' => '2026-05-20 10:00:00'],
                ['id' => 2, 'title' => 'RskyCMS 开启公测，模块化架构首次亮相',     'description' => '所有功能均以模块形式提供，开发者可灵活组合、按需启用。',         'inputtime' => '2026-05-18 14:30:00'],
                ['id' => 3, 'title' => 'AI 辅助内容生成模块进入 Beta 测试',         'description' => '结合大模型能力，自动化产出高质量营销内容与配图。',               'inputtime' => '2026-05-15 09:15:00'],
                ['id' => 4, 'title' => '微信生态深度整合：公众号 + 小程序 + 企微',   'description' => '一站式打通微信生态，让私域运营更高效。',                        'inputtime' => '2026-05-10 16:45:00'],
                ['id' => 5, 'title' => '代码生成器上线，5 分钟生成完整 CRUD 模块',   'description' => '只需定义表结构，即可一键生成前后端全套代码。',                  'inputtime' => '2026-05-05 11:20:00'],
                ['id' => 6, 'title' => '性能优化实战：百万级数据查询从 8s 优化到 0.3s', 'description' => '通过索引优化、查询拆分、缓存策略等多维度手段实现飞跃。',  'inputtime' => '2026-04-28 08:00:00'],
                ['id' => 7, 'title' => '插件市场正式开放，欢迎开发者入驻',          'description' => '提供收益分成机制，让生态共建更有动力。',                        'inputtime' => '2026-04-20 13:00:00'],
            ];
            if ($keyword !== '') {
                $demoAll = array_values(array_filter($demoAll, function ($n) use ($keyword) {
                    return mb_stripos($n['title'], $keyword) !== false
                        || mb_stripos($n['description'], $keyword) !== false;
                }));
            }
            $total    = count($demoAll);
            $newsList = array_slice($demoAll, ($page - 1) * $pageSize, $pageSize);
        }

        // 计算总页数
        $totalPage = max(1, (int) ceil($total / $pageSize));
        if ($page > $totalPage) {
            $page = $totalPage;
        }

        // 给每条数据预计算截断后的摘要（避免模板里调 mb_substr）
        foreach ($newsList as &$item) {
            $desc = $item['description'] ?? '';
            $item['summary']    = mb_substr($desc, 0, 120);
            $item['has_more']   = mb_strlen($desc) > 120;
        }
        unset($item);

        // 构造分页链接
        $base = '/site/news/list';
        if ($keyword !== '') {
            $base .= '?q=' . urlencode($keyword) . '&';
        } else {
            $base .= '?';
        }
        $prev = max(1, $page - 1);
        $next = min($totalPage, $page + 1);

        $data = $this->prepareCommonData();
        $data['newsList']  = $newsList;
        $data['total']     = $total;
        $data['page']      = $page;
        $data['totalPage'] = $totalPage;
        $data['keyword']   = $keyword;
        $data['useRealDb'] = $useApiData;  // 复用模板变量名
        $data['dbError']   = $apiError;    // 复用模板变量名
        $data['baseLink']  = $base;
        $data['prevPage']  = $prev;
        $data['nextPage']  = $next;

        return view('/news/list', $data);
    }

    /**
     * 新闻详情
     *
     * URL: /site/news/detail?id=1
     * 模板: public/site/news/detail.html
     *
     * 数据来源：
     *   1. 优先查询项目数据库（Content 模块的 ContentModel）
     *   2. 数据库不可用时使用内置演示数据
     *
     * @access public
     * @return ViewResponse
     */
    public function newsDetail(): ViewResponse
    {
        // 接收并校验参数
        $id = (int) $this->request->get('id', 0);
        $errorParam = ($id <= 0);

        $news = null;
        $useApiData = false;
        $notFound = false;

        if (!$errorParam) {
            // 尝试从项目数据库读取
            try {
                if (class_exists('\\app\\modules\\content\\model\\Content')) {
                    $row = \app\modules\content\model\Content::with('category')
                        ->where('id', $id)
                        ->where('status', 1)
                        ->find();
                    if ($row) {
                        $news = $row->toArray();
                        // 补充栏目名称（如果有 category 关联）
                        if (isset($news['category']) && $news['category']) {
                            $news['catname'] = $news['category']['name'] ?? '';
                        }
                        $useApiData = true;
                    } else {
                        $notFound = true;
                    }
                }
            } catch (\Throwable $e) {
                // 数据库不可用，走演示数据分支
            }

            // 演示数据兜底
            if (!$useApiData && !$notFound) {
                $demoDb = [
                    1 => [
                        'id' => 1, 'title' => 'ThinkPHP 8.0 正式发布，性能全面提升',
                        'description' => '新版框架对内核进行了深度优化，路由和视图引擎效率提升 30%。',
                        'content' => "ThinkPHP 8.0 是一个里程碑式的版本，对框架内核进行了全面重构。\n\n本次更新主要包含：\n1. 路由性能提升 30%，支持更灵活的注解路由\n2. ORM 组件增强，支持更复杂的关联查询\n3. 视图引擎解耦，支持自定义驱动\n4. 中间件机制完善，更易扩展\n\n升级建议：遵循官方升级指南，依次处理 Breaking Changes。",
                        'catid' => 1, 'catname' => '产品动态', 'inputtime' => '2026-05-20 10:00:00',
                    ],
                    2 => [
                        'id' => 2, 'title' => 'RskyCMS 开启公测，模块化架构首次亮相',
                        'description' => '所有功能均以模块形式提供，开发者可灵活组合、按需启用。',
                        'content' => "RskyCMS 是一款基于 ThinkPHP 8 的现代化内容管理系统，最大特色是模块化架构。\n\n每个功能（内容、标签、广告、留言等）都是一个独立模块，可以单独安装、启用、卸载。",
                        'catid' => 1, 'catname' => '产品动态', 'inputtime' => '2026-05-18 14:30:00',
                    ],
                ];
                $news = $demoDb[$id] ?? null;
                if ($news === null) {
                    $notFound = true;
                }
            }
        }

        // 上一篇 / 下一篇
        $prevId = max(1, $id - 1);
        $nextId = $id + 1;

        // 预计算正文文本：优先取 content，否则取 description
        $bodyText = !empty($news['content']) ? $news['content'] : ($news['description'] ?? '');

        $data = $this->prepareCommonData();
        $data['id']         = $id;
        $data['errorParam'] = $errorParam;
        $data['notFound']   = $notFound;
        $data['news']       = $news;
        $data['prevId']     = $prevId;
        $data['nextId']     = $nextId;
        $data['bodyText']   = $bodyText;
        $data['useRealDb']  = $useApiData;  // 复用模板变量名

        return view('/news/detail', $data);
    }

    /**
     * 联系我们（含表单处理）
     *
     * URL: /site/contact
     * 模板: public/site/contact/index.html
     *
     * @access public
     * @return ViewResponse
     */
    public function contact(): ViewResponse
    {
        $form = [
            'name'    => '',
            'email'   => '',
            'phone'   => '',
            'message' => '',
        ];
        $errors  = [];
        $success = false;

        // 处理 POST 表单提交
        if ($this->request->isPost()) {
            // 收集并 trim
            $form['name']    = trim($this->request->post('name', ''));
            $form['email']   = trim($this->request->post('email', ''));
            $form['phone']   = trim($this->request->post('phone', ''));
            $form['message'] = trim($this->request->post('message', ''));

            // 字段校验
            if ($form['name'] === '' || mb_strlen($form['name']) < 2) {
                $errors[] = '姓名至少 2 个字符';
            }
            if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = '邮箱格式不正确';
            }
            if ($form['message'] === '' || mb_strlen($form['message']) < 5) {
                $errors[] = '留言内容至少 5 个字符';
            }

            // 校验通过则保存
            if (empty($errors)) {
                try {
                    // 实际项目可写入 guestbook 表：
                    // \app\modules\guestbook\model\Guestbook::create([...]);
                    //
                    // 这里用 error_log 模拟保存，便于演示
                    error_log(sprintf(
                        '[contact] 新留言: %s <%s> (%s) - %s',
                        $form['name'], $form['email'], $form['phone'], $form['message']
                    ));
                    $success = true;
                    // 清空表单
                    $form = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
                } catch (\Throwable $e) {
                    $errors[] = '提交失败：' . $e->getMessage();
                }
            }
        }

        $data = $this->prepareCommonData();
        $data['form']    = $form;
        $data['errors']  = $errors;
        $data['success'] = $success;

        return view('/contact/index', $data);
    }

    /**
     * 用户中心（含登录状态模拟）
     *
     * URL: /site/user/profile?demo_login=1 或 ?logout=1
     * 模板: public/site/user/profile.html
     *
     * @access public
     * @return ViewResponse
     */
    public function userProfile(): ViewResponse
    {
        // 演示用的"伪登录"逻辑（实际项目应从 session / token 解析用户信息）
        if ((int) $this->request->get('logout', 0) === 1) {
            $user  = [
                'id'        => 0,
                'nickname'  => '游客',
                'avatar'    => '/static/images/default-avatar.png',
                'is_login'  => false,
                'email'     => '',
                'phone'     => '',
                'level'     => '游客',
                'regtime'   => '',
            ];
            $flash = ['type' => 'info', 'msg' => '您已退出登录'];
        } elseif ((int) $this->request->get('demo_login', 0) === 1) {
            $user  = [
                'id'        => 10086,
                'nickname'  => '演示账号',
                'avatar'    => '/static/images/default-avatar.png',
                'is_login'  => true,
                'email'     => 'demo@rsky-cms.com',
                'phone'     => '138****8888',
                'level'     => 'VIP 会员',
                'regtime'   => '2025-12-01 10:00:00',
            ];
            $flash = ['type' => 'success', 'msg' => '演示登录成功！欢迎回来，' . $user['nickname']];
        } else {
            $user  = [
                'id'        => 0,
                'nickname'  => '游客',
                'avatar'    => '/static/images/default-avatar.png',
                'is_login'  => false,
                'email'     => '',
                'phone'     => '',
                'level'     => '游客',
                'regtime'   => '',
            ];
            $flash = null;
        }

        // 预计算头像首字符
        $initial = $user['is_login'] ? mb_substr($user['nickname'], 0, 1) : '';

        $data = $this->prepareCommonData();
        $data['user']    = $user;
        $data['flash']   = $flash;
        $data['initial'] = $initial;

        return view('/user/profile', $data);
    }
}
