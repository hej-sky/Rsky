/**
 * 微信分享 E2E 测试
 *
 * 使用 jsdom 模拟微信浏览器环境，验证 wechat.js + wechat-share-init.js 的分享逻辑。
 *
 * 运行：
 *   cd backend/tests/e2e
 *   npm install
 *   npm test
 *
 * 覆盖场景：
 * 1. UA 模拟 → isInWechatBrowser() 返回正确值
 * 2. Wechat.init 拉取 JSSDK 配置 → 签名 URL 是 entryUrl（P0 #4 修复）
 * 3. SPA 路由切换后 → 签名 URL 仍保持为 entryUrl（P0 #4 修复）
 * 4. Wechat.share 触发 wx.updateAppMessageShareData / updateTimelineShareData
 * 5. Wechat.share 默认值兜底
 * 6. 非微信环境 Wechat.share 不调用 wx.update*
 * 7. wechat-share-init.js 读取 meta 标签
 * 8. wechat-share-init.js setData 数据合并与优先级
 *
 * 不依赖真实微信环境、真实后端、真实数据库。
 */

import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';
import vm from 'node:vm';
import { JSDOM, ResourceLoader } from 'jsdom';

const __dirname = dirname(fileURLToPath(import.meta.url));

// ============== 路径常量 ==============

const WECHAT_JS_PATH = join(__dirname, '..', '..', 'public', 'static', 'lib', 'wechat', 'wechat.js');
const WECHAT_SHARE_INIT_JS_PATH = join(__dirname, '..', '..', 'public', 'static', 'lib', 'wechat', 'wechat-share-init.js');

const WECHAT_JS_SOURCE = readFileSync(WECHAT_JS_PATH, 'utf-8');
const WECHAT_SHARE_INIT_JS_SOURCE = readFileSync(WECHAT_SHARE_INIT_JS_PATH, 'utf-8');

// ============== 常量 ==============

/**
 * 标准微信浏览器 UA
 * 来源：https://mp.weixin.qq.com/wiki?t=resource/res_main&id=mp1455784140
 */
const WECHAT_UA = 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 MicroMessenger/8.0.45(0x18002d39) NetType/WIFI Language/zh_CN';

/**
 * 拦截网络请求，禁止加载外部资源（jweixin 等）
 * 测试只验证 jweixin API 桩行为，不需要真实网络
 */
class BlockingResourceLoader extends ResourceLoader {
    fetch() {
        // 返回空 buffer，让 jsdom 静默"加载"完成
        return Promise.resolve(Buffer.from(''));
    }
}

// ============== 测试夹具 ==============

/**
 * 创建微信浏览器模拟环境
 *
 * @param {Object} options
 * @param {string} options.url - 入口 URL（用于 entryUrl 测试）
 * @param {string} options.userAgent - 默认 WECHAT_UA，传非微信 UA 可测非微信分支
 * @param {Object} options.metaTags - 预置 <meta name="wechat-share-*"> 标签
 * @param {string} options.jssdkConfig - JSSDK 配置响应（JSON 字符串）
 * @returns {Object} { window, wxMock, fetchMock, dom }
 */
function createWechatBrowserFixture({
    url = 'https://test.example.com/article/123',
    userAgent = WECHAT_UA,
    metaTags = {},
    jssdkConfig = {
        code: 200,
        message: 'ok',
        data: {
            appId: 'wx_test_appid_001',
            timestamp: 1700000000,
            nonceStr: 'test_nonce_str_abc',
            signature: 'test_signature_xyz',
            jsApiList: [
                'updateAppMessageShareData',
                'updateTimelineShareData',
                'onMenuShareQQ',
                'onMenuShareQZone'
            ]
        }
    }
} = {}) {
    // 构造 meta 标签 HTML
    const metaHtml = Object.entries(metaTags)
        .map(([name, content]) => `<meta name="wechat-share-${name}" content="${content.replace(/"/g, '&quot;')}">`)
        .join('\n    ');

    const html = `<!DOCTYPE html>
<html>
<head>
    <title>Test Article</title>
    ${metaHtml}
</head>
<body>
    <div id="app">Test Page</div>
</body>
</html>`;

    const dom = new JSDOM(html, {
        url,
        // 注意：jsdom 27 不再支持构造选项中的 userAgent，必须手动覆盖 navigator
        runScripts: 'outside-only',  // 仅执行我们手动注入的脚本
        resources: new BlockingResourceLoader(),
        pretendToBeVisual: true
    });

    // 手动覆盖 window.navigator.userAgent（jsdom 27 移除了 userAgent 选项的支持）
    try {
        Object.defineProperty(dom.window.navigator, 'userAgent', {
            value: userAgent,
            writable: true,
            configurable: true
        });
    } catch (e) {
        // 部分 jsdom 版本 navigator.userAgent 是只读 getter，使用 defineProperty 兜底
        console.warn('无法直接覆盖 navigator.userAgent：', e.message);
    }

    // 桩 window.wx（jweixin 提供的 API）
    const wxMock = {
        config: null,
        readyCallback: null,
        errorCallback: null,
        updateAppMessageShareDataCalls: [],
        updateTimelineShareDataCalls: [],
        onMenuShareQQCalls: [],
        onMenuShareQZoneCalls: [],
        checkJsApiCalls: [],

        config(config) {
            this.config = config;
            // 模拟微信：默认立即 ready
            // 真实场景中 wx.ready() 在 JSSDK 签名验证通过后由微信主动调用
        },
        ready(callback) {
            this.readyCallback = callback;
            this.readyCallCount = (this.readyCallCount || 0) + 1;
            // 自动触发 ready，便于测试同步断言
            setTimeout(() => callback && callback(), 0);
        },
        error(callback) {
            this.errorCallback = callback;
        },
        updateAppMessageShareData(opts) {
            this.updateAppMessageShareDataCalls.push(opts);
        },
        updateTimelineShareData(opts) {
            this.updateTimelineShareDataCalls.push(opts);
        },
        onMenuShareQQ(opts) {
            this.onMenuShareQQCalls.push(opts);
        },
        onMenuShareQZone(opts) {
            this.onMenuShareQZoneCalls.push(opts);
        },
        checkJsApi(opts) {
            this.checkJsApiCalls.push(opts);
        },
        reset() {
            this.config = null;
            this.readyCallback = null;
            this.errorCallback = null;
            this.updateAppMessageShareDataCalls = [];
            this.updateTimelineShareDataCalls = [];
            this.onMenuShareQQCalls = [];
            this.onMenuShareQZoneCalls = [];
            this.checkJsApiCalls = [];
        }
    };

    // 桩 document.createElement 拦截 jweixin <script> 标签
    // wechat.js 内部 loadJssdk() 会创建 <script src="https://res.wx.qq.com/.../jweixin-1.6.0.js">
    // 并在 onload 中调用 getJssdkConfig() → fetch('/wechat/jssdk-config')
    // jsdom 不会真去加载 jweixin，需要劫持 script.onload 让测试同步触发
    const origCreateElement = dom.window.document.createElement.bind(dom.window.document);
    dom.window.document.createElement = function (tagName) {
        const el = origCreateElement(tagName);
        if (String(tagName).toLowerCase() === 'script') {
            // 对 jweixin 脚本：拦截 src，appendChild 时模拟立即加载成功
            const origAppendChild = dom.window.document.head.appendChild.bind(dom.window.document.head);
            dom.window.document.head.appendChild = function (node) {
                if (node.src && node.src.includes('jweixin')) {
                    // 模拟 script 加载完成，触发 onload
                    setTimeout(() => {
                        if (typeof node.onload === 'function') {
                            node.onload();
                        }
                    }, 0);
                    return node;  // 不真插入 DOM
                }
                return origAppendChild(node);
            };
        }
        return el;
    };

    // === 桩 window.fetch（拦截 /wechat/jssdk-config 调用） ===
    const fetchCalls = [];
    const fetchMock = async (input, init) => {
        const fetchUrl = typeof input === 'string' ? input : input.url;
        fetchCalls.push({ url: fetchUrl, init });

        if (fetchUrl.includes('/wechat/jssdk-config')) {
            return {
                ok: true,
                status: 200,
                json: async () => jssdkConfig
            };
        }
        if (fetchUrl.includes('/wechat/config')) {
            return { ok: true, status: 200, json: async () => ({ code: 200, data: { wechat_service_enabled: false } }) };
        }
        if (fetchUrl.includes('/wechat/authorize')) {
            return { ok: true, status: 200, json: async () => ({ code: 200, data: { authorize_url: 'https://example.com/oauth' } }) };
        }
        return { ok: true, status: 200, json: async () => ({ code: 200, data: {} }) };
    };

    // 注入到 window
    dom.window.wx = wxMock;
    dom.window.fetch = fetchMock;

    // 桩 localStorage（wechat.js 内部使用）
    const localStorageMock = {
        _store: new Map(),
        getItem(k) { return this._store.has(k) ? this._store.get(k) : null; },
        setItem(k, v) { this._store.set(k, String(v)); },
        removeItem(k) { this._store.delete(k); },
        clear() { this._store.clear(); }
    };
    Object.defineProperty(dom.window, 'localStorage', { value: localStorageMock, writable: true });

    // 桩 console（避免测试输出噪音）
    dom.window.console.log = () => {};
    dom.window.console.warn = () => {};
    dom.window.console.error = () => {};

    // 关键：为 dom.window 创建一个 vm context，让 runInContext 能正确解析 window/navigator/document
    // 详见 loadWechatLib() 注释
    dom._vmContext = vm.createContext(dom.window);

    return { dom, wxMock, fetchMock, fetchCalls, localStorageMock };
}
/**
 * 加载 wechat.js 到 jsdom 窗口
 *
 * 关键：用 vm.runInContext 而非 dom.window.eval。
 * jsdom 27 的 dom.window.eval() 在执行代码时，this 是 Node 的 globalThis 而不是 jsdom window，
 * 导致 window、navigator、document 等都解析为 Node 的全局（userAgent 是 Node.js/26）。
 * 用 vm.createContext(dom.window) + runInContext 创建一个把 jsdom window 作为 global 的隔离上下文，
 * 即可让 wechat.js 看到正确的 window.navigator.userAgent。
 */
function loadWechatLib(dom) {
    const ctx = dom._vmContext;
    vm.runInContext(WECHAT_JS_SOURCE, ctx);
    return dom.window.Wechat;
}

/**
 * 加载 wechat-share-init.js 到 jsdom 窗口
 *
 * 注意：jsdom 默认 document.readyState === 'loading'，所以脚本内的
 * DOMContentLoaded 监听器不会被自动触发。加载后需手动派发事件以触发 autoInit。
 */
function loadWechatShareInit(dom) {
    const ctx = dom._vmContext;
    vm.runInContext(WECHAT_SHARE_INIT_JS_SOURCE, ctx);
    // 模拟页面加载完成，触发脚本内注册的 DOMContentLoaded 监听器
    const DOMContentLoaded = new dom.window.Event('DOMContentLoaded', { bubbles: true });
    dom.window.document.dispatchEvent(DOMContentLoaded);
    return dom.window.RskyWechatShare;
}

/**
 * 等待微任务 + 宏任务（如 wx.ready 的 setTimeout）
 */
function tick(ms = 10) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

// ============== 测试用例 ==============

test('isInWechatBrowser: UA 含 micromessenger 时返回 true', async () => {
    const { dom } = createWechatBrowserFixture({ userAgent: WECHAT_UA });
    const Wechat = loadWechatLib(dom);

    assert.equal(typeof Wechat, 'object', 'Wechat 全局对象应被定义');

    // 关键：isInWechatBrowser() 依赖 init() 中的 UA 检测，必须先 init 才能拿到正确值
    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });

    assert.equal(Wechat.isInWechatBrowser(), true, 'UA 含 micromessenger 应识别为微信浏览器');
});

test('isInWechatBrowser: UA 不含 micromessenger 时返回 false', async () => {
    const { dom } = createWechatBrowserFixture({
        userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
    });
    const Wechat = loadWechatLib(dom);

    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });

    assert.equal(Wechat.isInWechatBrowser(), false, '非微信 UA 应识别为非微信环境');
});

test('Wechat.init 拉取 JSSDK 配置时使用 entryUrl', async () => {
    const { dom, wxMock, fetchCalls } = createWechatBrowserFixture({
        url: 'https://test.example.com/article/456'
    });
    const Wechat = loadWechatLib(dom);

    // 初始化（不传 showLoginButton，避免触发登录按钮 DOM 操作）
    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });

    // 等待 fetch 异步完成
    await tick(20);

    const jssdkCalls = fetchCalls.filter(c => c.url.includes('/wechat/jssdk-config'));
    assert.ok(jssdkCalls.length > 0, '应至少发起一次 /wechat/jssdk-config 请求');

    const lastCall = jssdkCalls[jssdkCalls.length - 1];
    assert.ok(
        lastCall.url.includes(encodeURIComponent('https://test.example.com/article/456')),
        `签名 URL 应使用 entryUrl（https://test.example.com/article/456），实际：${lastCall.url}`
    );

    // wx.config 应被调用
    assert.ok(wxMock.config, 'wx.config 应被调用');
    assert.equal(wxMock.config.appId, 'wx_test_appid_001', 'wx.config 应收到正确的 appId');
    assert.equal(wxMock.config.signature, 'test_signature_xyz', 'wx.config 应收到正确的 signature');
});

test('P0 #4 修复：SPA 路由切换后签名 URL 仍为 entryUrl', async () => {
    // 关键：用 location.pathname + pushState 来模拟 SPA 路由切换（不修改 location.href，它在 jsdom 中是只读的）
    // 入口 URL 为 /home，模拟 SPA history.pushState 跳转到 /content/123
    const entryUrl = 'https://test.example.com/home';
    const { dom, wxMock, fetchCalls } = createWechatBrowserFixture({ url: entryUrl });
    const Wechat = loadWechatLib(dom);

    // 第一次初始化 - 此时记录 entryUrl
    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });
    await tick(20);

    // 模拟 SPA 切路由（只改 pathname，不改 href，jsdom 中 href 是只读的）
    // 这就是真实 SPA 中发生的事：history.pushState 修改 URL，但用户最初进入的"入口 URL"还是 /home
    try {
        dom.window.history.pushState({}, '', '/content/123');
    } catch (e) {
        // jsdom 中 pushState 可能不完全实现，但核心是 entryUrl 已被记录
    }

    // 第二次调用 init 触发新一次 JSSDK 配置获取
    wxMock.reset();
    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });
    await tick(20);

    // 验证所有 jssdk-config 请求的 url 参数都是 entryUrl，不是新的 /content/123
    const jssdkCalls = fetchCalls.filter(c => c.url.includes('/wechat/jssdk-config'));
    assert.ok(jssdkCalls.length >= 1, '应至少发起一次 jssdk-config 请求');

    jssdkCalls.forEach((call, idx) => {
        assert.ok(
            call.url.includes(encodeURIComponent(entryUrl)),
            `第 ${idx + 1} 次 JSSDK 配置请求的签名 URL 应为 entryUrl (${entryUrl})，实际：${call.url}`
        );
        assert.ok(
            !call.url.includes(encodeURIComponent('/content/123')),
            `第 ${idx + 1} 次 JSSDK 配置请求不应使用切路由后的 URL`
        );
    });
});

test('Wechat.share 触发 wx.updateAppMessageShareData 和 updateTimelineShareData', async () => {
    const { dom, wxMock } = createWechatBrowserFixture();
    const Wechat = loadWechatLib(dom);

    // 初始化
    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });
    await tick(20);

    // 触发分享
    Wechat.share({
        title: '测试文章标题',
        desc: '测试文章描述',
        link: 'https://test.example.com/article/123',
        imgUrl: 'https://test.example.com/cover.png'
    });

    // 等 wx.ready 触发（我们在 wxMock.ready 中已 setTimeout(callback, 0)）
    await tick(50);

    // 验证 wx.updateAppMessageShareData 被调用
    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1, '应调用一次 wx.updateAppMessageShareData');
    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, '测试文章标题');
    assert.equal(appCall.desc, '测试文章描述');
    assert.equal(appCall.link, 'https://test.example.com/article/123');
    assert.equal(appCall.imgUrl, 'https://test.example.com/cover.png');
    assert.equal(typeof appCall.success, 'function', '应提供 success 回调');
    assert.equal(typeof appCall.cancel, 'function', '应提供 cancel 回调');

    // 验证 wx.updateTimelineShareData 被调用（朋友圈没有 desc 字段）
    assert.equal(wxMock.updateTimelineShareDataCalls.length, 1, '应调用一次 wx.updateTimelineShareData');
    const tlCall = wxMock.updateTimelineShareDataCalls[0];
    assert.equal(tlCall.title, '测试文章标题');
    assert.equal(tlCall.link, 'https://test.example.com/article/123');
    assert.equal(tlCall.imgUrl, 'https://test.example.com/cover.png');
    // 朋友圈分享没有 desc 字段
    assert.equal(tlCall.desc, undefined, '朋友圈分享不应有 desc 字段');

    // 验证 onMenuShareQQ 和 onMenuShareQZone 也被调用
    assert.equal(wxMock.onMenuShareQQCalls.length, 1, '应调用一次 wx.onMenuShareQQ');
    assert.equal(wxMock.onMenuShareQZoneCalls.length, 1, '应调用一次 wx.onMenuShareQZone');
});

test('Wechat.share 不传参数时使用 document.title 和 location.href 作为默认值', async () => {
    const { dom, wxMock } = createWechatBrowserFixture({
        url: 'https://test.example.com/default-article'
    });
    // 设置 document.title
    dom.window.document.title = '默认文档标题';
    const Wechat = loadWechatLib(dom);

    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });
    await tick(20);

    Wechat.share();  // 不传任何参数
    await tick(50);

    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1);
    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, '默认文档标题', 'title 默认值应为 document.title');
    assert.equal(appCall.desc, '', 'desc 默认值应为空字符串');
    assert.equal(appCall.link, 'https://test.example.com/default-article', 'link 默认值应为 location.href');
    assert.match(appCall.imgUrl, /\/static\/images\/logo\.png$/, 'imgUrl 默认值应为 logo.png');
});

test('非微信环境下 Wechat.share 不调用 wx.update*', async () => {
    const { dom, wxMock } = createWechatBrowserFixture({
        userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0'
    });
    const Wechat = loadWechatLib(dom);

    Wechat.init({ apiBase: '/api/v1', showLoginButton: false });
    await tick(20);

    Wechat.share({ title: '不应被调用' });
    await tick(50);

    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 0, '非微信环境不应调用 updateAppMessageShareData');
    assert.equal(wxMock.updateTimelineShareDataCalls.length, 0, '非微信环境不应调用 updateTimelineShareData');
    assert.equal(wxMock.onMenuShareQQCalls.length, 0, '非微信环境不应调用 onMenuShareQQ');
});

test('wechat-share-init.js: 读取 meta 标签 wechat-share-*', async () => {
    const { dom } = createWechatBrowserFixture({
        metaTags: {
            title: 'Meta 标题',
            desc: 'Meta 描述',
            link: 'https://meta.example.com/article/1',
            img: 'https://meta.example.com/cover.png'
        }
    });
    loadWechatLib(dom);
    const RskyWechatShare = loadWechatShareInit(dom);

    assert.ok(RskyWechatShare, 'RskyWechatShare 应被定义');
    assert.equal(typeof RskyWechatShare.setData, 'function');

    // [DEBUG] 打印 autoInit 之后的 trace
    await tick(50);
    console.log('[debug-A] loadJssdkTrace=', JSON.stringify(dom.window.__rskyLoadJssdkTrace || []));
    console.log('[debug-A] shareTrace=', JSON.stringify(dom.window.__rskyShareTrace || []));
    console.log('[debug-A] readyCount=', dom.window.wx.readyCallCount);
    console.log('[debug-A] updateCalls (autoInit 阶段) =', dom.window.wx.updateAppMessageShareDataCalls.length);

    // init 应已自动调用（因 readyState !== loading），自动应用了 meta 数据
    // 此处重置 wxMock，专门验证显式 setData() 调用对 meta 的读取行为
    dom.window.wx.reset();
    console.log('[debug-B] 调用 setData() 之前 shareTrace=', JSON.stringify(dom.window.__rskyShareTrace || []));
    RskyWechatShare.setData();
    console.log('[debug-C] 调用 setData() 之后 shareTrace=', JSON.stringify(dom.window.__rskyShareTrace || []));
    await tick(20);
    console.log('[debug-D] tick(20) 之后 shareTrace=', JSON.stringify(dom.window.__rskyShareTrace || []));
    console.log('[debug-D] loadJssdkTrace=', JSON.stringify(dom.window.__rskyLoadJssdkTrace || []));
    console.log('[debug-D] readyCount=', dom.window.wx.readyCallCount);

    // 通过检查 wx.update* 被调用来验证 meta 被正确读取
    const wxMock = dom.window.wx;
    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1);
    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, 'Meta 标题');
    assert.equal(appCall.desc, 'Meta 描述');
    assert.equal(appCall.link, 'https://meta.example.com/article/1');
    assert.equal(appCall.imgUrl, 'https://meta.example.com/cover.png');
});

test('wechat-share-init.js: setData 合并默认值 + meta + 运行时（运行时优先）', async () => {
    const { dom } = createWechatBrowserFixture({
        url: 'https://test.example.com/article/merge-test',
        metaTags: {
            title: 'Meta 中的标题',      // meta 提供 title
            desc: 'Meta 中的描述',       // meta 提供 desc
            link: 'https://meta.com/1'   // meta 提供 link
            // img 未在 meta 中提供
        }
    });
    loadWechatLib(dom);
    const RskyWechatShare = loadWechatShareInit(dom);

    // 重置 wxMock，忽略 auto-init 的自动应用
    dom.window.wx.reset();
    // 运行时只传 imgUrl，其他从 meta 读取
    RskyWechatShare.setData({
        imgUrl: 'https://runtime.com/cover.png'
    });
    await tick(20);

    const wxMock = dom.window.wx;
    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1);
    const appCall = wxMock.updateAppMessageShareDataCalls[0];

    // 验证合并优先级：运行时 > meta > 默认
    assert.equal(appCall.title, 'Meta 中的标题', 'title 应从 meta 读取');
    assert.equal(appCall.desc, 'Meta 中的描述', 'desc 应从 meta 读取');
    assert.equal(appCall.link, 'https://meta.com/1', 'link 应从 meta 读取');
    assert.equal(appCall.imgUrl, 'https://runtime.com/cover.png', 'imgUrl 应使用运行时传入值');
});

test('wechat-share-init.js: 运行时参数优先级高于 meta', async () => {
    const { dom } = createWechatBrowserFixture({
        metaTags: {
            title: 'Meta 标题（应被覆盖）',
            desc: 'Meta 描述（应被覆盖）'
        }
    });
    loadWechatLib(dom);
    const RskyWechatShare = loadWechatShareInit(dom);

    // 重置 wxMock，忽略 auto-init 的自动应用
    dom.window.wx.reset();
    RskyWechatShare.setData({
        title: '运行时标题',
        desc: '运行时描述'
    });
    await tick(20);

    const wxMock = dom.window.wx;
    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, '运行时标题', '运行时 title 应覆盖 meta');
    assert.equal(appCall.desc, '运行时描述', '运行时 desc 应覆盖 meta');
});

test('wechat-share-init.js: 缺省时使用默认值（document.title + location.href + 默认 logo）', async () => {
    const { dom } = createWechatBrowserFixture({
        url: 'https://test.example.com/no-meta-page'
    });
    dom.window.document.title = '页面默认标题';
    loadWechatLib(dom);
    const RskyWechatShare = loadWechatShareInit(dom);
    RskyWechatShare.setData();
    await tick(50);
    console.log('[debug10] readyCount=', dom.window.wx.readyCallCount, 'loadJssdkTrace=', JSON.stringify(dom.window.__rskyLoadJssdkTrace || []));

    const wxMock = dom.window.wx;
    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, '页面默认标题', '缺省 title 应使用 document.title');
    assert.equal(appCall.desc, '', '缺省 desc 应为空');
    assert.equal(appCall.link, 'https://test.example.com/no-meta-page', '缺省 link 应为 location.href');
    assert.match(appCall.imgUrl, /\/static\/images\/share-default\.png$/, '缺省 imgUrl 应为 share-default.png');
});

test('wechat-share-init.js: 非微信环境 setData 不调用 wx.update*', async () => {
    const { dom } = createWechatBrowserFixture({
        userAgent: 'Mozilla/5.0 (Windows NT 10.0) Chrome/120.0.0.0',
        metaTags: { title: '不应被调用' }
    });
    loadWechatLib(dom);
    const RskyWechatShare = loadWechatShareInit(dom);

    RskyWechatShare.setData({ title: '也不会被调用' });
    await tick(20);

    const wxMock = dom.window.wx;
    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 0, '非微信环境 setData 不应触发 wx.update*');
});

test('综合场景：完整分享链路 - 从 init 到 share 的端到端', async () => {
    // 模拟 content-detail 页面
    const { dom, wxMock, fetchCalls } = createWechatBrowserFixture({
        url: 'https://test.example.com/article/abc-123',
        metaTags: {}  // 没有 meta 标签，使用 setData 注入
    });
    const Wechat = loadWechatLib(dom);
    const RskyWechatShare = loadWechatShareInit(dom);

    // 模拟 Vue 组件挂载后调用 RskyWechatShare.init + setData
    RskyWechatShare.setData({
        title: 'Vue 文章标题',
        desc: 'Vue 文章描述',
        link: 'https://test.example.com/article/abc-123',
        imgUrl: 'https://cdn.example.com/vue-cover.png'
    });

    await tick(20);

    // === 验证分享数据 ===
    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1);
    assert.equal(wxMock.updateTimelineShareDataCalls.length, 1);

    const finalShare = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(finalShare.title, 'Vue 文章标题');
    assert.equal(finalShare.desc, 'Vue 文章描述');
    assert.equal(finalShare.link, 'https://test.example.com/article/abc-123');
    assert.equal(finalShare.imgUrl, 'https://cdn.example.com/vue-cover.png');

    // === 验证 JSSDK 配置获取使用 entryUrl ===
    const jssdkCall = fetchCalls.find(c => c.url.includes('/wechat/jssdk-config'));
    assert.ok(jssdkCall, '应调用了 /wechat/jssdk-config');
    assert.ok(
        jssdkCall.url.includes(encodeURIComponent('https://test.example.com/article/abc-123')),
        '签名 URL 应为 entryUrl'
    );

    // === 打印最终分享数据（"用户将看到什么"） ===
    console.log('\n┌─────────── 微信分享预览 ───────────┐');
    console.log('│ 标题:   ' + finalShare.title);
    console.log('│ 描述:   ' + finalShare.desc);
    console.log('│ 链接:   ' + finalShare.link);
    console.log('│ 封面:   ' + finalShare.imgUrl);
    console.log('│ 签名URL: ' + decodeURIComponent(jssdkCall.url.split('url=')[1] || ''));
    console.log('└────────────────────────────────────┘\n');
});
