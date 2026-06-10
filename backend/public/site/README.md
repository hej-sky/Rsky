# public/site/ —— Think 模板引擎的"非前后端分离"页面

> 方案 B（Think 引擎版）：使用 ThinkPHP 标签语法的 .html 模板，由 Think 模板引擎渲染输出。

---

## 一、这是什么
`public/site/` 是一个**可写 Think 标签的 HTML 模板目录**，由 Think 引擎编译后输出。与 page/、page-jquery/ 这些纯静态前端不同，这里的模板可以：

- 使用 `{$var}` 简洁输出变量（自动 `htmlentities` 转义）
- 使用 `{foreach} {if} {switch}` 等类 Smarty 标签
- 使用 `{include file="..."}` 引入片段
- 使用 `{extend name="..."}` + `{block name="..."}` 实现模板继承
- 保留 `{php}...{/php}` 或 `<?php ?>` 块处理复杂逻辑

**核心思想**：URL → 控制器 → Think 引擎编译 → HTML 输出。

---

## 二、目录结构
```
public/site/
├── .htaccess                    # 安全：拒绝直接访问 .php / .html
├── README.md                    # 本文件
├── _layout/
│   └── layout.html              # 整站主布局（extend 入口）
├── _partial/                    # 可复用片段
│   ├── header.html              # 顶部导航
│   ├── footer.html              # 底部版权
│   └── nav.html                 # 导航菜单（数据驱动）
├── index/
│   └── index.html               # /site/  首页
├── about/
│   ├── index.html               # /site/about  关于
│   └── team.html                # /site/about/team  团队（含搜索）
├── news/
│   ├── list.html                # /site/news/list  列表（含分页+DB）
│   └── detail.html              # /site/news/detail?id=1  详情
├── contact/
│   └── index.html               # /site/contact  联系（含表单）
└── user/
    └── profile.html             # /site/user/profile  用户中心
```

---

## 三、URL 路由规则

| URL | 映射到模板 | 说明 |
|---|---|---|
| `/site/` 或 `/view` | `index/index.html` | 默认首页 |
| `/site/about` | `about/index.html` | 单段路径自动补 `/index` |
| `/site/about/team` | `about/team.html` | 多段路径直接映射 |
| `/site/news/list` | `news/list.html` | 多段路径 |
| `/site/news/detail?id=1` | `news/detail.html` | GET 参数在模板中用 `$_GET['id']` 或 `{$Request.param.id}` 取 |

**核心控制器**：[`app/index/controller/View.php`](../../../app/index/controller/View.php)
**路由注册**：[`route/app.php`](../../../route/app.php) 中 `Route::group('view', ...)` 段。

---

## 四、Think 模板语法速查

### 1. 变量输出

```html
{$title}                       原始输出，自动 htmlentities
{$title|raw}                   原始输出，不过滤
{$title|default='默认'}         变量为空时使用默认值
{$title|md5}                   调用 PHP 函数 / 自定义过滤器
{$title|substr=0,10}           截取字符串（英文适用）
{$title|nl2br}                 \n 转 <br>，配合默认转义防 XSS
{$title|htmlentities}          显式转义（默认已开启）
```

> 默认过滤器为 `htmlentities`，等价于自动 `htmlspecialchars`，防止 XSS。

### 2. 流程控制

```html
{if $user.is_login}
    <p>欢迎，{$user.nickname}</p>
{else/}
    <p>请先登录</p>
{/if}

{if condition="$count > 0 && $page <= 10"}
    ...
{/if}

{switch $action}
    {case value="edit"}编辑{/case}
    {case value="delete"}删除{/case}
    {default/}查看{/default}
{/switch}
```

### 3. 循环

```html
{volist name="list" id="item" key="k"}
    <p>{$k}. {$item.title}</p>
{/volist}

{foreach $list as $key => $value}
    <p>{$key}: {$value}</p>
{/foreach}

{for start="1" end="10" step="2"}
    {$i}
{/for}
```

### 4. 模板继承

```html
{* 子页面 *}
{extend name="_layout/layout" /}
{block name="title"}子页标题{/block}
{block name="content"}
    <p>这是子页内容</p>
{/block}
```

```html
{* 父布局 _layout/layout.html *}
<html>
<head>
    <title>{block name="title"}默认标题{/block}</title>
</head>
<body>
    {block name="content"}默认内容，请子页面覆盖{/block}
</body>
</html>
```

### 5. 引入片段

```html
{include file="_partial/header" /}
```

路径相对于 `view_path`（默认为 `../public/site/`）。

### 6. 原生 PHP（必要时使用）
```html
{php}
    // 任意复杂逻辑
    $team = [...];
    foreach ($team as &$m) {
        $m['initial'] = mb_substr($m['name'], 0, 1);
    }
{/php}

<?php /* 也可以用原生 PHP 块 */ ?>
```

### 7. 模板内置变量

```html
{$Think.config.site_name}      读取 config
{$Think.const.APP_PATH}        读取常量
{$Think.now}                   当前时间
{$Think.module}                当前模块
{$Think.controller}            当前控制器
{$Think.action}                当前操作
{$Request.ip}                  客户端 IP
{$Request.method}              HTTP 方法
{$Request.param.id}            参数值
{$Request.get.q|default=''}    GET 参数
{$Request.post.name|default=''} POST 参数
```

---

## 五、模板里能用什么（控制器注入）

控制器 [`View.php`](../../../app/index/controller/View.php) 自动注入以下公共变量：

| 变量 | 类型 | 说明 |
|---|---|---|
| `$site` | array | 站点信息（name、slogan、year、copyright） |
| `$now` | string | 当前时间（已格式化） |
| `$nav` | array | 导航菜单数据（含 `active` 字段） |
| `$user` | array | 当前用户信息（演示用） |
| `$request` | `\think\Request` | 当前请求对象 |
| `$_GET` / `$_POST` | array | 所有请求参数 |

---

## 六、新增一个页面
只需两步：**不需要改任何后端代码**

### 第 1 步：创建模板文件

按 URL 路径创建对应的 `.html` 文件：

```bash
# 想让 /site/blog/list 可访问
touch public/site/blog/list.html
```

### 第 2 步：写模板
```html
{extend name="_layout/layout" /}

{block name="title"}博客列表{/block}

{block name="content"}
{php}
    $articles = [
        ['id' => 1, 'title' => '我的第一篇博客'],
        ['id' => 2, 'title' => '非前后端分离的优势'],
    ];
{/php}

<div class="card">
    <h1>博客列表</h1>
    {volist name="articles" id="a"}
    <p>
        <a href="/site/blog/detail?id={$a.id}">
            {$a.title}
        </a>
    </p>
    {/volist}
</div>
{/block}
```

访问 `/site/blog/list` 即可看到页面。

---

## 七、安全注意事项
1. **`.htaccess` 已配置**：禁止用户直接访问 `.php` / `.html` 文件，必须经路由渲染。
2. **XSS 防护**：所有用户可控的输出都通过 `{$var}` 默认过滤（htmlentities）。
   - 特殊场景（要输出 HTML 标签）才用 `{$var|raw}`，否则不要加。
3. **SQL 注入**：使用 ORM 绑定参数，或用 `Db::name('x')->where('id', $id)` 而不是字符串拼接。
4. **CSRF**：POST 表单应加 token（参考 `contact/index.html` 的注释）。
5. **路径穿越**：控制器已校验，模板无需再处理。

---

## 八、与现有其他模板方案的区别

| 目录 | 引擎 | 后缀 | 是否能写 PHP | 是否走 ThinkPHP |
|---|---|---|---|---|
| `public/page/` | Vue 3 + Element Plus | `.html` | ❌ 纯静态 | ❌ |
| `public/page-jquery/` | jQuery + Bootstrap 5 | `.html` | ❌ 纯静态 | ❌ |
| `public/h5/` | （占位） | — | ❌ | ❌ |
| **`public/site/`** | **Think 标签引擎** | **`.html`** | ✅ (`{php}...{/php}`) | ✅ |
| `public/admin/` | Vue 3 (打包) | `.html` | ❌ | ❌ |
| `public/admin-cdn/` | Vue 3 CDN | `.html` | ❌ | ❌ |
| `public/admin-layui/` | Layui | `.html` | ❌ | ❌ |
| `view/index/view_example/` | php 引擎 | `.php` | ✅ | ✅（演示） |
| `view/admin/view_example/` | php 引擎 | `.php` | ✅ | ✅（演示） |

**何时选 `public/site/`**：
- 需要 SEO、首屏速度
- 数据查询逻辑在服务端
- 不需要复杂的前端交互（弹窗、拖拽、虚拟滚动等）
- 设计师也能上手写模板（类 Smarty 语法）

**何时选 `public/page/` 或 `public/app/`**：
- 需要复杂前端交互
- 想要组件化、SPA 体验
- 后端只提供 API

---

## 九、进阶：扩展控制器
如果某些页面需要特殊处理（如鉴权、A/B 测试、埋点），可以在
[`View.php`](../../../app/index/controller/View.php) 控制器里加方法：

```php
// 例：增加 /site/dashboard 走单独鉴权
public function dashboard(string $path = 'dashboard/index'): ViewResponse
{
    // 鉴权
    if (!$this->user->isLogin()) {
        return redirect('/site/login');
    }
    return $this->render($path);
}
```

然后在 `route/app.php` 注册：
```php
Route::get('view/dashboard/:path', '\\app\\index\\controller\\View@dashboard');
```

---

## 十、参考文档
- [Think 模板引擎完全手册](https://www.kancloud.cn/manual/think-template/)
- [ThinkPHP 8 视图文档](https://doc.thinkphp.cn/@think-template/)
