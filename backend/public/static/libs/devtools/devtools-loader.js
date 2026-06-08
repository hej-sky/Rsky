/**
 * H5 DevTools Loader  v1.0
 *
 * 由 4 个 H5 页面（survey/feedback/leveltest/index）和 工具页面（dev-tools.html）共同引用。
 *
 * 职责：
 *   1. 读 localStorage.h5_devtools_enabled 决定是否自动加载 vConsole（默认 false = 关闭）
 *   2. 监听 window 'storage' 事件，跨页面/跨标签页同步开关状态
 *   3. 提供完整的 H5DevTools API：
 *        - enable() / disable() / toggle() / isEnabled()
 *        - clearLocalStorage(prefix?) / listLocalStorage()
 *        - clearCookies(domain?) / listCookies()
 *   4. 自动注入：vConsole 实例、devtools 标志查询接口
 *
 * 注意：
 *   - vConsole 脚本通过动态 <script> 加载，避免关闭时产生无用的网络请求
 *   - 调用 disable() 会销毁当前 vConsole 实例（DOM 节点也移除）
 *   - 页面刷新后开关状态持久（localStorage）
 *   - 跨标签页状态同步通过 'storage' 事件实现（同源页面）
 */
(function (root) {
    'use strict';

    var STORAGE_KEY = 'h5_devtools_enabled';
    var VCONSOLE_PATH = '/static/plugin/vConsole/vconsole.min.js';

    var state = {
        vConsole: null,            // 当前 vConsole 实例
        scriptLoading: null,       // Promise: 脚本加载中
        scriptLoaded: false        // 脚本是否已加载
    };

    /**
     * 工具方法
     */
    function $(id) { return document.getElementById(id); }

    function logInfo()  { console.log.apply(console, ['[H5DevTools]'].concat([].slice.call(arguments))); }
    function logWarn()  { console.warn.apply(console, ['[H5DevTools]'].concat([].slice.call(arguments))); }
    function logError() { console.error.apply(console, ['[H5DevTools]'].concat([].slice.call(arguments))); }

    /**
     * 异步加载 vConsole 脚本（仅一次，后续命中缓存）
     * @returns {Promise<boolean>}
     */
    function loadVConsoleScript() {
        if (state.scriptLoaded) {
            return Promise.resolve(typeof window.VConsole !== 'undefined');
        }
        if (state.scriptLoading) {
            return state.scriptLoading;
        }
        state.scriptLoading = new Promise(function (resolve) {
            // 已存在全局 VConsole（极端情况）
            if (typeof window.VConsole !== 'undefined') {
                state.scriptLoaded = true;
                resolve(true);
                return;
            }
            var s = document.createElement('script');
            s.src = VCONSOLE_PATH;
            s.async = true;
            s.onload = function () {
                state.scriptLoaded = true;
                logInfo('vConsole 脚本已加载');
                resolve(true);
            };
            s.onerror = function () {
                logError('vConsole 脚本加载失败:', VCONSOLE_PATH);
                state.scriptLoading = null;
                resolve(false);
            };
            (document.head || document.documentElement).appendChild(s);
        });
        return state.scriptLoading;
    }

    /**
     * 启用 vConsole
     * 幂等：已启用则不重复创建
     */
    function enable() {
        localStorage.setItem(STORAGE_KEY, '1');
        if (state.vConsole) {
            logInfo('vConsole 已处于启用状态');
            return true;
        }
        return loadVConsoleScript().then(function (ok) {
            if (!ok || typeof window.VConsole === 'undefined') {
                logError('无法加载 vConsole');
                return false;
            }
            try {
                state.vConsole = new window.VConsole({
                    theme: 'light',        // light | dark
                    defaultPlugins: ['system', 'network', 'element', 'storage'],
                    maxLogNumber: 5000
                });
                logInfo('vConsole 已启用 ✓');
                return true;
            } catch (e) {
                logError('vConsole 实例化失败:', e);
                return false;
            }
        });
    }

    /**
     * 停用 vConsole
     * 销毁实例并移除 DOM
     */
    function disable() {
        localStorage.setItem(STORAGE_KEY, '0');
        if (state.vConsole) {
            try {
                // 不同 vConsole 版本可能没有 destroy
                if (typeof state.vConsole.destroy === 'function') {
                    state.vConsole.destroy();
                }
            } catch (e) { /* ignore */ }
            // 兜底：移除 vConsole 注入的 DOM
            var nodes = document.querySelectorAll('#__vconsole, .vc-panel, .vc-toggle');
            for (var i = 0; i < nodes.length; i++) {
                if (nodes[i].parentNode) nodes[i].parentNode.removeChild(nodes[i]);
            }
            state.vConsole = null;
            logInfo('vConsole 已停用 ✓');
        }
        return true;
    }

    /**
     * 切换状态
     */
    function toggle() {
        if (isEnabled()) {
            disable();
            return false;
        } else {
            enable();
            return true;
        }
    }

    /**
     * 当前是否启用
     */
    function isEnabled() {
        return localStorage.getItem(STORAGE_KEY) === '1';
    }

    /**
     * 跨标签页同步（通过 storage 事件）
     * 同一浏览器的多个标签页：标签 A 切换开关 → 标签 B 收到 storage 事件 → 自动同步
     */
    function bindStorageSync() {
        window.addEventListener('storage', function (e) {
            if (!e.key || e.key !== STORAGE_KEY) return;
            var enabled = e.newValue === '1';
            logInfo('检测到跨标签页开关变更:', enabled ? '启用' : '停用');
            if (enabled) {
                if (!state.vConsole) enable();
            } else {
                if (state.vConsole) disable();
            }
        });
    }

    // ============================================================
    // localStorage 工具
    // ============================================================

    /**
     * 列出所有 localStorage 项
     * @returns {Array<{key:string,value:string,bytes:number}>}
     */
    function listLocalStorage() {
        var list = [];
        try {
            for (var i = 0; i < localStorage.length; i++) {
                var k = localStorage.key(i);
                if (k === null) continue;
                var v = localStorage.getItem(k) || '';
                list.push({ key: k, value: v, bytes: v.length });
            }
        } catch (e) {
            logError('listLocalStorage 失败:', e);
        }
        return list;
    }

    /**
     * 清除 localStorage
     * @param {string} [prefix] 只清除 key 以 prefix 开头的项；不传则清空全部
     * @returns {{removed:number, kept:number}}
     */
    function clearLocalStorage(prefix) {
        var removed = 0, kept = 0;
        try {
            var keys = [];
            for (var i = 0; i < localStorage.length; i++) {
                var k = localStorage.key(i);
                if (k !== null) keys.push(k);
            }
            for (var j = 0; j < keys.length; j++) {
                var key = keys[j];
                if (!prefix || key.indexOf(prefix) === 0) {
                    localStorage.removeItem(key);
                    removed++;
                } else {
                    kept++;
                }
            }
        } catch (e) {
            logError('clearLocalStorage 失败:', e);
        }
        logInfo('清除 localStorage', prefix ? '(prefix=' + prefix + ')' : '(all)', '→ 移除', removed, '保留', kept);
        return { removed: removed, kept: kept };
    }

    // ============================================================
    // Cookie 工具
    // ============================================================

    /**
     * 列出所有可读 cookie
     */
    function listCookies() {
        var list = [];
        try {
            var raw = document.cookie || '';
            if (!raw) return list;
            raw.split(';').forEach(function (part) {
                var idx = part.indexOf('=');
                var name = (idx >= 0 ? part.slice(0, idx) : part).trim();
                var value = (idx >= 0 ? part.slice(idx + 1) : '').trim();
                if (name) list.push({ name: name, value: decodeURIComponent(value) });
            });
        } catch (e) {
            logError('listCookies 失败:', e);
        }
        return list;
    }

    /**
     * 清除 cookie
     * 浏览器无法直接枚举 path/domain，只能尝试常见组合
     * @param {string} [name] 指定 cookie 名；不传则清空所有（仅当前域可见的）
     * @returns {{removed:number, attempted:number}}
     */
    function clearCookies(name) {
        var hostname = (location.hostname || '').replace(/^www\./, '');
        var domains = ['', '.' + hostname, '.' + hostname.split('.').slice(-2).join('.')];
        var paths = ['/'];

        var removed = 0, attempted = 0;

        function expireOne(n, d, p) {
            try {
                document.cookie = n + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=' + p + (d ? '; domain=' + d : '');
                attempted++;
            } catch (e) { /* ignore */ }
        }

        if (name) {
            for (var di = 0; di < domains.length; di++) {
                for (var pi = 0; pi < paths.length; pi++) {
                    expireOne(name, domains[di], paths[pi]);
                }
            }
            // 通过 list 推断是否真的清掉了（受 path/domain 影响，可能清不掉 HttpOnly）
            var after = listCookies().filter(function (c) { return c.name === name; }).length;
            removed = after === 0 ? 1 : 0;
        } else {
            var all = listCookies();
            for (var i = 0; i < all.length; i++) {
                for (var dj = 0; dj < domains.length; dj++) {
                    for (var pj = 0; pj < paths.length; pj++) {
                        expireOne(all[i].name, domains[dj], paths[pj]);
                    }
                }
            }
            // 再次检查还剩多少
            var remaining = listCookies();
            removed = all.length - remaining.length;
        }
        logInfo('清除 cookie', name ? '(name=' + name + ')' : '(all)', '→ 移除', removed);
        return { removed: removed, attempted: attempted };
    }

    // ============================================================
    // 暴露 API
    // ============================================================

    var H5DevTools = {
        // 版本
        version: '1.0.0',

        // 配置查询
        STORAGE_KEY: STORAGE_KEY,
        VCONSOLE_PATH: VCONSOLE_PATH,

        // 开关
        enable: enable,
        disable: disable,
        toggle: toggle,
        isEnabled: isEnabled,

        // localStorage
        listLocalStorage: listLocalStorage,
        clearLocalStorage: clearLocalStorage,

        // Cookie
        listCookies: listCookies,
        clearCookies: clearCookies,

        // 当前 vConsole 实例（只读）
        get vConsole() { return state.vConsole; }
    };

    root.H5DevTools = H5DevTools;

    // 绑定跨标签页同步
    bindStorageSync();

    // 如果默认开启（或已开启），自动加载 vConsole
    if (isEnabled()) {
        logInfo('检测到调试模式已开启（localStorage.' + STORAGE_KEY + '=1），自动加载 vConsole');
        // 等 DOMContentLoaded 再加载 vConsole，避免影响首屏
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () { enable(); });
        } else {
            enable();
        }
    } else {
        logInfo('调试模式默认关闭（开启方式：访问 /h5/dev-tools.html）');
    }

})(window);
