import { JSDOM } from 'jsdom';
import vm from 'node:vm';
import { readFileSync } from 'node:fs';

const dom = new JSDOM('<html><body><div id=x></div></body></html>', {
    url: 'https://test.com',
    pretendToBeVisual: true
});
Object.defineProperty(dom.window.navigator, 'userAgent', {
    value: 'Mozilla/5.0 MicroMessenger/8.0',
    configurable: true
});

// 桩 fetch
let fetchCalls = [];
dom.window.fetch = async (url, init) => {
    fetchCalls.push({ url, init });
    console.log('[fetch] called with:', url);
    if (String(url).includes('/wechat/jssdk-config')) {
        return {
            ok: true,
            json: async () => ({ code: 200, data: { appId: 'x', signature: 'y' } })
        };
    }
    return { ok: true, json: async () => ({ code: 200, data: {} }) };
};
dom.window.wx = {
    config: function(c) { console.log('[wx.config]', c); },
    ready: function(cb) { console.log('[wx.ready]'); setTimeout(cb, 0); },
    error: function(cb) { console.log('[wx.error]'); }
};

const ctx = vm.createContext(dom.window);

const source = readFileSync('D:/gitee/rsky-cms/backend/public/static/libs/wechat/wechat.js', 'utf-8');
vm.runInContext(source, ctx);

console.log('Wechat loaded:', typeof dom.window.Wechat);
console.log('Calling init...');
dom.window.Wechat.init({ apiBase: '/api/v1', showLoginButton: false });
await new Promise(r => setTimeout(r, 100));
console.log('Total fetch calls:', fetchCalls.length);
