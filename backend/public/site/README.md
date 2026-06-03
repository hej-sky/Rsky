# public/site/ 鈥斺€?Think 妯℃澘寮曟搸鐨?闈炲墠鍚庣鍒嗙"椤甸潰

> 鏂规 B锛圱hink 寮曟搸鐗堬級锛氫娇鐢?ThinkPHP 鏍囩璇硶鐨?.html 妯℃澘锛岀敱 Think 妯℃澘寮曟搸娓叉煋杈撳嚭銆?
---

## 涓€銆佽繖鏄粈涔?
`public/site/` 鏄竴涓?*鍙啓 Think 鏍囩鐨?HTML 妯℃澘鐩綍**锛岀敱 Think 寮曟搸缂栬瘧鍚庤緭鍑恒€?涓?page/銆乸age-jquery/ 杩欎簺绾潤鎬佸墠绔笉鍚岋紝杩欓噷鐨勬ā鏉垮彲浠ワ細

- 浣跨敤 `{$var}` 绠€娲佽緭鍑哄彉閲忥紙鑷姩 `htmlentities` 杞箟锛?- 浣跨敤 `{foreach} {if} {switch}` 绛夌被 Smarty 鏍囩
- 浣跨敤 `{include file="..."}` 寮曞叆鐗囨
- 浣跨敤 `{extend name="..."}` + `{block name="..."}` 瀹炵幇妯℃澘缁ф壙
- 淇濈暀 `{php}...{/php}` 鎴?`<?php ?>` 鍧楀鐞嗗鏉傞€昏緫

**鏍稿績鎬濇兂**锛歎RL 鈫?鎺у埗鍣?鈫?Think 寮曟搸缂栬瘧 鈫?HTML 杈撳嚭銆?
---

## 浜屻€佺洰褰曠粨鏋?
```
public/site/
鈹溾攢鈹€ .htaccess                    # 瀹夊叏锛氭嫆缁濈洿鎺ヨ闂?.php / .html
鈹溾攢鈹€ README.md                    # 鏈枃浠?鈹溾攢鈹€ _layout/
鈹?  鈹斺攢鈹€ layout.html              # 鏁寸珯涓诲竷灞€锛坋xtend 鍏ュ彛锛?鈹溾攢鈹€ _partial/                    # 鍙鐢ㄧ墖娈?鈹?  鈹溾攢鈹€ header.html              # 椤堕儴瀵艰埅
鈹?  鈹溾攢鈹€ footer.html              # 搴曢儴鐗堟潈
鈹?  鈹斺攢鈹€ nav.html                 # 瀵艰埅鑿滃崟锛堟暟鎹┍鍔級
鈹溾攢鈹€ index/
鈹?  鈹斺攢鈹€ index.html               # /site/  棣栭〉
鈹溾攢鈹€ about/
鈹?  鈹溾攢鈹€ index.html               # /site/about  鍏充簬
鈹?  鈹斺攢鈹€ team.html                # /site/about/team  鍥㈤槦锛堝惈鎼滅储锛?鈹溾攢鈹€ news/
鈹?  鈹溾攢鈹€ list.html                # /site/news/list  鍒楄〃锛堝惈鍒嗛〉+DB锛?鈹?  鈹斺攢鈹€ detail.html              # /site/news/detail?id=1  璇︽儏
鈹溾攢鈹€ contact/
鈹?  鈹斺攢鈹€ index.html               # /site/contact  鑱旂郴锛堝惈琛ㄥ崟锛?鈹斺攢鈹€ user/
    鈹斺攢鈹€ profile.html             # /site/user/profile  鐢ㄦ埛涓績
```

---

## 涓夈€乁RL 璺敱瑙勫垯

| URL | 鏄犲皠鍒版ā鏉?| 璇存槑 |
|---|---|---|
| `/site/` 鎴?`/view` | `index/index.html` | 榛樿棣栭〉 |
| `/site/about` | `about/index.html` | 鍗曟璺緞鑷姩琛?`/index` |
| `/site/about/team` | `about/team.html` | 澶氭璺緞鐩存帴鏄犲皠 |
| `/site/news/list` | `news/list.html` | 澶氭璺緞 |
| `/site/news/detail?id=1` | `news/detail.html` | GET 鍙傛暟鍦ㄦā鏉夸腑鐢?`$_GET['id']` 鎴?`{$Request.param.id}` 鍙?|

**鏍稿績鎺у埗鍣?*锛歔`app/index/controller/View.php`](../../../app/index/controller/View.php)
**璺敱娉ㄥ唽**锛歔`route/app.php`](../../../route/app.php) 涓?`Route::group('view', ...)` 娈点€?
---

## 鍥涖€乀hink 妯℃澘璇硶閫熸煡

### 1. 鍙橀噺杈撳嚭

```html
{$title}                       鍘熷杈撳嚭锛岃嚜鍔?htmlentities
{$title|raw}                   鍘熷杈撳嚭锛屼笉杩囨护
{$title|default='榛樿'}         鍙橀噺涓虹┖鏃朵娇鐢ㄩ粯璁ゅ€?{$title|md5}                   璋冪敤 PHP 鍑芥暟 / 鑷畾涔夎繃婊ゅ櫒
{$title|substr=0,10}           鎴彇瀛楃涓诧紙鑻辨枃閫傜敤锛?{$title|nl2br}                 \n 杞?<br>锛岄厤鍚堥粯璁よ浆涔夐槻 XSS
{$title|htmlentities}          鏄惧紡杞箟锛堥粯璁ゅ凡寮€鍚級
```

> 榛樿杩囨护鍣ㄤ负 `htmlentities`锛岀瓑浠蜂簬鑷姩 `htmlspecialchars`锛岄槻姝?XSS銆?
### 2. 娴佺▼鎺у埗

```html
{if $user.is_login}
    <p>娆㈣繋锛寋$user.nickname}</p>
{else/}
    <p>璇峰厛鐧诲綍</p>
{/if}

{if condition="$count > 0 && $page <= 10"}
    ...
{/if}

{switch $action}
    {case value="edit"}缂栬緫{/case}
    {case value="delete"}鍒犻櫎{/case}
    {default/}鏌ョ湅{/default}
{/switch}
```

### 3. 寰幆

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

### 4. 妯℃澘缁ф壙

```html
{* 瀛愰〉闈?*}
{extend name="_layout/layout" /}
{block name="title"}瀛愰〉鏍囬{/block}
{block name="content"}
    <p>杩欐槸瀛愰〉鍐呭</p>
{/block}
```

```html
{* 鐖跺竷灞€ _layout/layout.html *}
<html>
<head>
    <title>{block name="title"}榛樿鏍囬{/block}</title>
</head>
<body>
    {block name="content"}榛樿鍐呭锛岃瀛愰〉闈㈣鐩杮/block}
</body>
</html>
```

### 5. 寮曞叆鐗囨

```html
{include file="_partial/header" /}
```

璺緞鐩稿浜?`view_path`锛堥粯璁や负 `../public/site/`锛夈€?
### 6. 鍘熺敓 PHP锛堝繀瑕佹椂浣跨敤锛?
```html
{php}
    // 浠绘剰澶嶆潅閫昏緫
    $team = [...];
    foreach ($team as &$m) {
        $m['initial'] = mb_substr($m['name'], 0, 1);
    }
{/php}

<?php /* 涔熷彲浠ョ敤鍘熺敓 PHP 鍧?*/ ?>
```

### 7. 妯℃澘鍐呯疆鍙橀噺

```html
{$Think.config.site_name}      璇诲彇 config
{$Think.const.APP_PATH}        璇诲彇甯搁噺
{$Think.now}                   褰撳墠鏃堕棿鎴?{$Think.module}                褰撳墠妯″潡
{$Think.controller}            褰撳墠鎺у埗鍣?{$Think.action}                褰撳墠鎿嶄綔
{$Request.ip}                  瀹㈡埛绔?IP
{$Request.method}              HTTP 鏂规硶
{$Request.param.id}            鍙傛暟鍊?{$Request.get.q|default=''}    GET 鍙傛暟
{$Request.post.name|default=''} POST 鍙傛暟
```

---

## 浜斻€佹ā鏉块噷鑳界敤浠€涔堬紙鎺у埗鍣ㄦ敞鍏ワ級

鎺у埗鍣?[`View.php`](../../../app/index/controller/View.php) 鑷姩娉ㄥ叆浠ヤ笅鍏叡鍙橀噺锛?
| 鍙橀噺 | 绫诲瀷 | 璇存槑 |
|---|---|---|
| `$site` | array | 绔欑偣淇℃伅锛坣ame銆乻logan銆亂ear銆乧opyright锛?|
| `$now` | string | 褰撳墠鏃堕棿锛堝凡鏍煎紡鍖栵級 |
| `$nav` | array | 瀵艰埅鑿滃崟鏁版嵁锛堝惈 `active` 瀛楁锛?|
| `$user` | array | 褰撳墠鐢ㄦ埛淇℃伅锛堟紨绀虹敤锛?|
| `$request` | `\think\Request` | 褰撳墠璇锋眰瀵硅薄 |
| `$_GET` / `$_POST` | array | 鎵€鏈夎姹傚弬鏁?|

---

## 鍏€佹柊澧炰竴涓〉闈?
鍙渶涓ゆ锛?*涓嶉渶瑕佹敼浠讳綍鍚庣浠ｇ爜**锛?
### 绗?1 姝ワ細鍒涘缓妯℃澘鏂囦欢

鎸?URL 璺緞鍒涘缓瀵瑰簲鐨?`.html` 鏂囦欢锛?
```bash
# 鎯宠 /site/blog/list 鍙闂?touch public/site/blog/list.html
```

### 绗?2 姝ワ細鍐欐ā鏉?
```html
{extend name="_layout/layout" /}

{block name="title"}鍗氬鍒楄〃{/block}

{block name="content"}
{php}
    $articles = [
        ['id' => 1, 'title' => '鎴戠殑绗竴绡囧崥瀹?],
        ['id' => 2, 'title' => '闈炲墠鍚庣鍒嗙鐨勪紭鍔?],
    ];
{/php}

<div class="card">
    <h1>鍗氬鍒楄〃</h1>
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

璁块棶 `/site/blog/list` 鍗冲彲鐪嬪埌椤甸潰銆?
---

## 涓冦€佸畨鍏ㄦ敞鎰忎簨椤?
1. **`.htaccess` 宸查厤缃?*锛氱姝㈢敤鎴风洿鎺ヨ闂?`.php` / `.html` 鏂囦欢锛屽繀椤荤粡璺敱娓叉煋銆?2. **XSS 闃叉姢**锛氭墍鏈夌敤鎴峰彲鎺х殑杈撳嚭閮介€氳繃 `{$var}` 榛樿杩囨护锛坔tmlentities锛夈€?   - 鐗规畩鍦烘櫙锛堣杈撳嚭 HTML 鏍囩锛夋墠鐢?`{$var|raw}`锛屽惁鍒欎笉瑕佸姞銆?3. **SQL 娉ㄥ叆**锛氫娇鐢?ORM 缁戝畾鍙傛暟锛屾垨鐢?`Db::name('x')->where('id', $id)` 鑰屼笉鏄瓧绗︿覆鎷兼帴銆?4. **CSRF**锛歅OST 琛ㄥ崟搴斿姞 token锛堝弬鑰?`contact/index.html` 鐨勬敞閲婏級銆?5. **璺緞绌胯秺**锛氭帶鍒跺櫒宸叉牎楠岋紝妯℃澘鏃犻渶鍐嶅鐞嗐€?
---

## 鍏€佷笌鐜版湁鍏朵粬妯℃澘鏂规鐨勫尯鍒?
| 鐩綍 | 寮曟搸 | 鍚庣紑 | 鏄惁鑳藉啓 PHP | 鏄惁璧?ThinkPHP |
|---|---|---|---|---|
| `public/page/` | Vue 3 + Element Plus | `.html` | 鉂?绾潤鎬?| 鉂?|
| `public/page-jquery/` | jQuery + Bootstrap 5 | `.html` | 鉂?绾潤鎬?| 鉂?|
| `public/h5/` | 锛堝崰浣嶏級 | 鈥?| 鉂?| 鉂?|
| **`public/site/`** | **Think 鏍囩寮曟搸** | **`.html`** | 鉁?(`{php}...{/php}`) | 鉁?|
| `public/admin/` | Vue 3 (鎵撳寘) | `.html` | 鉂?| 鉂?|
| `public/admin-cdn/` | Vue 3 CDN | `.html` | 鉂?| 鉂?|
| `public/admin-layui/` | Layui | `.html` | 鉂?| 鉂?|
| `view/index/view_example/` | php 寮曟搸 | `.php` | 鉁?| 鉁咃紙婕旂ず锛?|
| `view/admin/view_example/` | php 寮曟搸 | `.php` | 鉁?| 鉁咃紙婕旂ず锛?|

**浣曟椂閫?`public/site/`**锛?- 闇€瑕?SEO銆侀灞忛€熷害
- 鏁版嵁鏌ヨ閫昏緫鍦ㄦ湇鍔＄
- 涓嶉渶瑕佸鏉傜殑鍓嶇浜や簰锛堝脊绐椼€佹嫋鎷姐€佽櫄鎷熸粴鍔ㄧ瓑锛?- 璁捐甯堜篃鑳戒笂鎵嬪啓妯℃澘锛堢被 Smarty 璇硶锛?
**浣曟椂閫?`public/page/` 鎴?`public/app/`**锛?- 闇€瑕佸鏉傚墠绔氦浜?- 鎯宠缁勪欢鍖栥€丼PA 浣撻獙
- 鍚庣鍙彁渚?API

---

## 涔濄€佽繘闃讹細鎵╁睍鎺у埗鍣?
濡傛灉鏌愪簺椤甸潰闇€瑕佺壒娈婂鐞嗭紙濡傞壌鏉冦€丄/B 娴嬭瘯銆佸煁鐐癸級锛屽彲浠ュ湪
[`View.php`](../../../app/index/controller/View.php) 鎺у埗鍣ㄩ噷鍔犳柟娉曪細

```php
// 渚嬶細澧炲姞 /site/dashboard 璧板崟鐙壌鏉?public function dashboard(string $path = 'dashboard/index'): ViewResponse
{
    // 閴存潈
    if (!$this->user->isLogin()) {
        return redirect('/site/login');
    }
    return $this->render($path);
}
```

鐒跺悗鍦?`route/app.php` 娉ㄥ唽锛?
```php
Route::get('view/dashboard/:path', '\\app\\index\\controller\\View@dashboard');
```

---

## 鍗併€佸弬鑰冩枃妗?
- [Think 妯℃澘寮曟搸瀹屽叏鎵嬪唽](https://www.kancloud.cn/manual/think-template/)
- [ThinkPHP 8 瑙嗗浘鏂囨。](https://doc.thinkphp.cn/@think-template/)
