/**
 * 微信分享集成测试（page 目录 - Vue CDN 环境）
 *
 * 使用 jsdom 模拟 Vue CDN 页面环境，验证 content-detail.html 等 Vue 页面中
 * 的微信分享集成是否正确。
 *
 * 运行：
 *   cd backend/tests/e2e
 *   npm test -- wechat-page-integration.test.mjs
 *   npm test:verbose -- wechat-page-integration.test.mjs
 *
 * 覆盖场景：
 * 1. Vue CDN 页面初始化 → Wechat.init 正确调用
 * 2. 内容详情加载后 → RskyWechatShare.setData 使用内容数据
 * 3. 分享数据合并：内容数据优先于默认值
 * 4. 无封面图时使用默认封面
 * 5. SPA 路由切换后 → 签名 URL 仍为 entryUrl
 * 6. 非微信环境下 setData 不触发 wx.update*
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

const WECHAT_JS_PATH = join(__dirname, '..', '..', 'public', 'static', 'libs', 'wechat', 'wechat.js');
const WECHAT_SHARE_INIT_JS_PATH = join(__dirname, '..', '..', 'public', 'static', 'libs', 'wechat', 'wechat-share-init.js');

const WECHAT_JS_SOURCE = readFileSync(WECHAT_JS_PATH, 'utf-8');
const WECHAT_SHARE_INIT_JS_SOURCE = readFileSync(WECHAT_SHARE_INIT_JS_PATH, 'utf-8');

// ============== 常量 ==============

/**
 * 标准微信浏览器 UA
 */
const WECHAT_UA = 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 MicroMessenger/8.0.45(0x18002d39) NetType/WIFI Language/zh_CN';

/**
 * 非微信浏览器 UA
 */
const CHROME_UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

/**
 * 拦截网络请求，禁止加载外部资源
 */
class BlockingResourceLoader extends ResourceLoader {
    fetch() {
        return Promise.resolve(Buffer.from(''));
    }
}

// ============== 测试夹具 ==============

/**
 * 模拟 Vue CDN 页面环境（对应 page 目录下的页面）
 *
 * @param {Object} options
 * @param {string} options.url - 页面入口 URL
 * @param {string} options.userAgent - 浏览器 UA
 * @param {Object} options.contentData - 模拟的内容详情数据
 * @param {Object} options.jssdkConfig - JSSDK 配置响应
 * @param {boolean} options.withMetaTags - 是否预置 meta 标签
 * @returns {Object} { dom, wxMock, fetchCalls }
 */
function createVuePageFixture({
    url = 'https://test.example.com/content-detail.html?slug=test-article',
    userAgent = WECHAT_UA,
    contentData = null,
    jssdkConfig = {
        code: 200,
        message: 'ok',
        data: {
            appId: 'wx_test_appid',
            timestamp: 1700000000,
            nonceStr: 'test_nonce',
            signature: 'test_signature',
            jsApiList: [
                'updateAppMessageShareData',
                'updateTimelineShareData',
                'onMenuShareQQ',
                'onMenuShareQZone'
            ]
        }
    },
    withMetaTags = false
} = {}) {
    // 构造 meta 标签（可选）
    const metaHtml = withMetaTags ? `
    <meta name="wechat-share-title" content="Meta 预设标题">
    <meta name="wechat-share-desc" content="Meta 预设描述">
    <meta name="wechat-share-link" content="https://meta.example.com/link">
    <meta name="wechat-share-img" content="https://meta.example.com/img.png">
` : '';

    const html = `<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>内容详情 - RskyCMS</title>
    ${metaHtml}
</head>
<body>
    <div id="app">
        <h1 id="article-title">{{ detail.title }}</h1>
        <p id="article-content">{{ detail.content }}</p>
    </div>
</body>
</html>`;

    const dom = new JSDOM(html, {
        url,
        runScripts: 'outside-only',
        resources: new BlockingResourceLoader(),
        pretendToBeVisual: true
    });

    // 手动覆盖 UA
    Object.defineProperty(dom.window.navigator, 'userAgent', {
        value: userAgent,
        writable: true,
        configurable: true
    });

    // 桩 window.wx
    const wxMock = {
        config: null,
        readyCallback: null,
        updateAppMessageShareDataCalls: [],
        updateTimelineShareDataCalls: [],
        onMenuShareQQCalls: [],
        onMenuShareQZoneCalls: [],
        config(cfg) {
            this.config = cfg;
        },
        ready(callback) {
            this.readyCallback = callback;
            this.readyCallCount = (this.readyCallCount || 0) + 1;
            setTimeout(() => callback && callback(), 0);
        },
        error(callback) {
            // no-op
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
        reset() {
            this.config = null;
            this.readyCallback = null;
            this.updateAppMessageShareDataCalls = [];
            this.updateTimelineShareDataCalls = [];
            this.onMenuShareQQCalls = [];
            this.onMenuShareQZoneCalls = [];
            this.readyCallCount = 0;
        }
    };

    // 桩 fetch
    const fetchCalls = [];
    const fetchMock = async (input, init) => {
        const fetchUrl = typeof input === 'string' ? input : input.url;
        fetchCalls.push({ url: fetchUrl, init });

        if (fetchUrl.includes('/wechat/jssdk-config')) {
            return { ok: true, status: 200, json: async () => jssdkConfig };
        }
        if (fetchUrl.includes('/wechat/config')) {
            return { ok: true, status: 200, json: async () => ({ code: 200, data: { wechat_service_enabled: false } }) };
        }
        if (fetchUrl.includes('/content/detail/')) {
            if (contentData) {
                return { ok: true, status: 200, json: async () => ({ code: 200, data: contentData }) };
            }
            return { ok: false, status: 404, json: async () => ({ code: 404, message: 'not found' }) };
        }
        return { ok: true, status: 200, json: async () => ({ code: 200, data: {} }) };
    };

    dom.window.wx = wxMock;
    dom.window.fetch = fetchMock;

    // 桩 localStorage
    const localStorageMock = {
        _store: new Map(),
        getItem(k) { return this._store.has(k) ? this._store.get(k) : null; },
        setItem(k, v) { this._store.set(k, String(v)); },
        removeItem(k) { this._store.delete(k); },
        clear() { this._store.clear(); }
    };
    Object.defineProperty(dom.window, 'localStorage', { value: localStorageMock, writable: true });

    // 桩 console
    dom.window.console.log = () => {};
    dom.window.console.warn = () => {};
    dom.window.console.error = () => {};

    // 拦截 script 加载（jweixin）
    const origCreateElement = dom.window.document.createElement.bind(dom.window.document);
    dom.window.document.createElement = function (tagName) {
        const el = origCreateElement(tagName);
        if (String(tagName).toLowerCase() === 'script') {
            const origAppendChild = dom.window.document.head.appendChild.bind(dom.window.document.head);
            dom.window.document.head.appendChild = function (node) {
                if (node.src && node.src.includes('jweixin')) {
                    setTimeout(() => {
                        if (typeof node.onload === 'function') {
                            node.onload();
                        }
                    }, 0);
                    return node;
                }
                return origAppendChild(node);
            };
        }
        return el;
    };

    // vm context
    dom._vmContext = vm.createContext(dom.window);

    return { dom, wxMock, fetchCalls };
}

/**
 * 加载 wechat.js + wechat-share-init.js
 */
function loadWechatLibs(dom) {
    const ctx = dom._vmContext;
    vm.runInContext(WECHAT_JS_SOURCE, ctx);
    vm.runInContext(WECHAT_SHARE_INIT_JS_SOURCE, ctx);
    // 触发 DOMContentLoaded
    const DOMContentLoaded = new dom.window.Event('DOMContentLoaded', { bubbles: true });
    dom.window.document.dispatchEvent(DOMContentLoaded);
    return {
        Wechat: dom.window.Wechat,
        RskyWechatShare: dom.window.RskyWechatShare
    };
}

/**
 * 等待微任务 + 宏任务
 */
function tick(ms = 10) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

/**
 * 模拟 Vue 页面完整生命周期（对应 content-detail.html 的逻辑）
 */
async function simulateVuePageContentLoad(dom, contentData) {
    // 模拟 onMounted -> loadDetail -> setData
    await tick(50); // 等待 autoInit 完成

    // 模拟 Vue 组件加载内容详情后调用 setData
    if (contentData && dom.window.RskyWechatShare) {
        dom.window.RskyWechatShare.setData({
            title: contentData.title || document.title,
            desc: contentData.description || contentData.subtitle || '阅读完整内容请访问 RskyCMS',
            link: dom.window.location.href,
            imgUrl: contentData.thumb || contentData.cover || (dom.window.location.origin + '/static/images/share-default.png')
        });
    }
    await tick(20);
}

// ============== 测试用例 ==============

test('Vue CDN 页面：初始化时 Wechat.init 正确调用', async () => {
    const { dom } = createVuePageFixture();
    const { Wechat, RskyWechatShare } = loadWechatLibs(dom);

    assert.ok(Wechat, 'Wechat 应被定义');
    assert.ok(RskyWechatShare, 'RskyWechatShare 应被定义');
    assert.equal(typeof Wechat.init, 'function');
    assert.equal(typeof RskyWechatShare.init, 'function');
    assert.equal(typeof RskyWechatShare.setData, 'function');

    // 验证 autoInit 已调用 Wechat.init
    await tick(50);
    assert.ok(Wechat.state.isInited, 'Wechat 应已初始化');
    assert.ok(Wechat.state.isWechatBrowser, '应识别为微信浏览器');
});

test('Vue CDN 页面：内容详情加载后 setData 使用内容数据', async () => {
    const contentData = {
        title: '测试文章标题',
        description: '这是文章的描述信息',
        thumb: 'https://cdn.example.com/article-cover.jpg',
        slug: 'test-article',
        content: '<p>文章内容</p>'
    };

    const { dom, wxMock } = createVuePageFixture({
        url: 'https://test.example.com/content-detail.html?slug=test-article',
        contentData
    });
    loadWechatLibs(dom);

    // 模拟 Vue 页面内容加载流程
    await simulateVuePageContentLoad(dom, contentData);

    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1, '应调用一次 wx.updateAppMessageShareData');
    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, '测试文章标题', 'title 应使用内容标题');
    assert.equal(appCall.desc, '这是文章的描述信息', 'desc 应使用内容描述');
    assert.equal(appCall.imgUrl, 'https://cdn.example.com/article-cover.jpg', 'imgUrl 应使用内容封面');

    // 朋友圈分享也应正确调用
    assert.equal(wxMock.updateTimelineShareDataCalls.length, 1, '应调用一次 wx.updateTimelineShareData');
    const tlCall = wxMock.updateTimelineShareDataCalls[0];
    assert.equal(tlCall.title, '测试文章标题', '朋友圈 title 应使用内容标题');
    assert.equal(tlCall.desc, undefined, '朋友圈不应有 desc 字段');
});

test('Vue CDN 页面：无封面图时使用默认封面', async () => {
    const contentData = {
        title: '无封面文章',
        description: '这篇文章没有封面图',
        slug: 'no-cover-article'
    };

    const { dom, wxMock } = createVuePageFixture({
        url: 'https://test.example.com/content-detail.html?slug=no-cover',
        contentData
    });
    loadWechatLibs(dom);

    await simulateVuePageContentLoad(dom, contentData);

    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(appCall.title, '无封面文章', 'title 应使用内容标题');
    assert.match(appCall.imgUrl, /\/static\/images\/share-default\.png$/, 'imgUrl 应使用默认封面');
});

test('Vue CDN 页面：内容数据优先于 meta 默认值', async () => {
    const contentData = {
        title: '运行时文章标题',
        description: '运行时文章描述',
        thumb: 'https://runtime.example.com/cover.jpg'
    };

    const { dom, wxMock } = createVuePageFixture({
        url: 'https://test.example.com/content-detail.html?slug=priority-test',
        contentData,
        withMetaTags: true
    });
    loadWechatLibs(dom);

    await simulateVuePageContentLoad(dom, contentData);

    const appCall = wxMock.updateAppMessageShareDataCalls[0];
    // 运行时数据应覆盖 meta 数据
    assert.equal(appCall.title, '运行时文章标题', '运行时 title 应覆盖 meta');
    assert.equal(appCall.desc, '运行时文章描述', '运行时 desc 应覆盖 meta');
    assert.equal(appCall.imgUrl, 'https://runtime.example.com/cover.jpg', '运行时 imgUrl 应覆盖 meta');
});

test('Vue CDN 页面：SPA 路由切换后签名 URL 仍为 entryUrl', async () => {
    const entryUrl = 'https://test.example.com/content-detail.html?slug=spa-test';
    const contentData = {
        title: 'SPA 测试文章',
        description: '验证 SPA 路由切换后签名 URL 不变'
    };

    const { dom, wxMock, fetchCalls } = createVuePageFixture({
        url: entryUrl,
        contentData
    });
    loadWechatLibs(dom);

    await tick(50); // 等待初始 JSSDK 配置完成

    // 模拟 SPA 切路由
    dom.window.history.pushState({}, '', '/content-detail.html?slug=other-article');

    // 重置 wxMock，再次 setData 触发新的 JSSDK 配置
    wxMock.reset();

    // 模拟加载另一篇文章
    await simulateVuePageContentLoad(dom, {
        title: '另一篇文章',
        description: '这是另一篇文章'
    });

    // 验证所有 JSSDK 配置请求的签名 URL 都是 entryUrl
    const jssdkCalls = fetchCalls.filter(c => c.url.includes('/wechat/jssdk-config'));
    assert.ok(jssdkCalls.length >= 1, '应至少有一次 JSSDK 配置请求');

    jssdkCalls.forEach((call, idx) => {
        assert.ok(
            call.url.includes(encodeURIComponent(entryUrl)),
            `第 ${idx + 1} 次 JSSDK 配置请求的签名 URL 应为 entryUrl (${entryUrl})`
        );
        assert.ok(
            !call.url.includes(encodeURIComponent('/content-detail.html?slug=other-article')),
            `第 ${idx + 1} 次 JSSDK 配置请求不应使用切换后的 URL`
        );
    });
});

test('Vue CDN 页面：非微信环境下 setData 不触发 wx.update*', async () => {
    const contentData = {
        title: '不应被分享的文章',
        description: '这篇文章不应在微信中分享'
    };

    const { dom, wxMock } = createVuePageFixture({
        url: 'https://test.example.com/content-detail.html',
        contentData,
        userAgent: CHROME_UA
    });
    loadWechatLibs(dom);

    await simulateVuePageContentLoad(dom, contentData);

    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 0, '非微信环境不应调用 updateAppMessageShareData');
    assert.equal(wxMock.updateTimelineShareDataCalls.length, 0, '非微信环境不应调用 updateTimelineShareData');
});

test('Vue CDN 页面：完整分享链路 - 从 init 到 setData 到 wx.update*', async () => {
    const contentData = {
        title: 'Vue 集成测试文章',
        description: '这是完整的微信分享集成测试',
        thumb: 'https://cdn.example.com/integration-test-cover.jpg',
        slug: 'integration-test'
    };

    const { dom, wxMock, fetchCalls } = createVuePageFixture({
        url: 'https://test.example.com/content-detail.html?slug=integration-test',
        contentData
    });
    loadWechatLibs(dom);

    await simulateVuePageContentLoad(dom, contentData);

    // === 验证分享数据 ===
    assert.equal(wxMock.updateAppMessageShareDataCalls.length, 1, '应调用一次分享给朋友');
    assert.equal(wxMock.updateTimelineShareDataCalls.length, 1, '应调用一次分享到朋友圈');

    const finalShare = wxMock.updateAppMessageShareDataCalls[0];
    assert.equal(finalShare.title, 'Vue 集成测试文章');
    assert.equal(finalShare.desc, '这是完整的微信分享集成测试');
    assert.equal(finalShare.link, 'https://test.example.com/content-detail.html?slug=integration-test');
    assert.equal(finalShare.imgUrl, 'https://cdn.example.com/integration-test-cover.jpg');

    // === 验证 JSSDK 配置 ===
    const jssdkCall = fetchCalls.find(c => c.url.includes('/wechat/jssdk-config'));
    assert.ok(jssdkCall, '应调用了 /wechat/jssdk-config');
    assert.ok(
        jssdkCall.url.includes(encodeURIComponent('https://test.example.com/content-detail.html?slug=integration-test')),
        '签名 URL 应为 entryUrl'
    );

    // === 打印最终分享数据 ===
    console.log('\n┌─────────── 微信分享预览（Vue CDN 页面） ───────────┐');
    console.log('│ 标题:   ' + finalShare.title);
    console.log('│ 描述:   ' + finalShare.desc);
    console.log('│ 链接:   ' + finalShare.link);
    console.log('│ 封面:   ' + finalShare.imgUrl);
    console.log('│ 签名URL: ' + decodeURIComponent(jssdkCall.url.split('url=')[1] || ''));
    console.log('└──────────────────────────────────────────────────┘\n');
});
