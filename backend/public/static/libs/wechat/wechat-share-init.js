/**
 * 微信分享便捷初始化脚本
 *
 * 设计目的：让旧版多页面（page-jquery / page / site）通过简单 <script> 引入
 * 即可启用微信 JSSDK 分享，无需在每个页面编写重复的 init + share 逻辑。
 *
 * 使用方式（任选其一）：
 *   方式 A - Meta 标签驱动（推荐）：
 *     <meta name="wechat-share-title" content="文章标题">
 *     <meta name="wechat-share-desc" content="文章描述">
 *     <meta name="wechat-share-link" content="https://example.com/article/1">
 *     <meta name="wechat-share-img" content="https://example.com/cover.png">
 *     <script src="/static/lib/wechat/wechat.js"></script>
 *     <script src="/static/lib/wechat/wechat-share-init.js"></script>
 *
 *   方式 B - JS 动态调用：
 *     <script src="/static/lib/wechat/wechat.js"></script>
 *     <script src="/static/lib/wechat/wechat-share-init.js"></script>
 *     <script>
 *       window.RskyWechatShare.init({apiBase: '/api/v1', debug: false});
 *       // 数据可用后再调用：
 *       window.RskyWechatShare.setData({
 *         title: article.title, desc: article.summary,
 *         link: location.href, imgUrl: article.cover
 *       });
 *     </script>
 *
 * 工作机制：
 * 1. 页面加载时若发现 <meta name="wechat-share-*"> 标签，立即读取并初始化分享。
 * 2. 通过 setData() 传入的数据会被暂存，等 JSSDK 就绪后自动配置分享。
 * 3. 非微信浏览器中所有 API 自动 no-op。
 */
(function () {
    'use strict';

    var pendingData = null;       // 等待 JSSDK 就绪后使用的分享数据
    var initialized = false;      // 防止重复初始化 Wechat 全局

    /**
     * 从 <meta name="wechat-share-{name}"> 标签读取 content
     */
    function readMeta(name) {
        var el = document.querySelector('meta[name="wechat-share-' + name + '"]');
        return el ? el.getAttribute('content') : null;
    }

    /**
     * 兜底默认值
     */
    function getDefaultData() {
        return {
            title: document.title || '',
            desc: '',
            link: window.location.href,
            imgUrl: window.location.origin + '/static/images/share-default.png'
        };
    }

    /**
     * 合并数据：defaults ← metaTags ← runtimeData
     */
    function mergeData(runtimeData) {
        var metaData = {
            title: readMeta('title'),
            desc: readMeta('desc'),
            link: readMeta('link'),
            img: readMeta('img')
        };
        var defaults = getDefaultData();
        var data = {
            title: (runtimeData && runtimeData.title) || metaData.title || defaults.title,
            desc: (runtimeData && runtimeData.desc) || metaData.desc || defaults.desc,
            link: (runtimeData && runtimeData.link) || metaData.link || defaults.link,
            imgUrl: (runtimeData && runtimeData.imgUrl) || metaData.img || defaults.imgUrl
        };
        return data;
    }

    /**
     * 初始化微信分享
     * options.apiBase - API 基础路径（默认 /api/v1）
     * options.debug - 是否开启调试
     *
     * 注意：本方法只初始化 Wechat 全局对象，不会自动应用 meta 标签数据。
     * 页面加载时的 meta 自动应用逻辑在 DOMContentLoaded 触发器中完成（autoInit）。
     * 这样设计是为了避免在 JS 驱动场景下产生多余的 wx.update* 调用。
     */
    function init(options) {
        if (initialized) return;
        if (typeof window.Wechat === 'undefined') {
            console.error('[RskyWechatShare] 依赖 wechat.js 未加载');
            return;
        }
        options = options || {};
        window.Wechat.init({
            apiBase: options.apiBase
                || (window.RskyCMS && window.RskyCMS.config && window.RskyCMS.config.apiBaseURL)
                || '/api/v1',
            debug: !!options.debug
        });
        initialized = true;
    }

    /**
     * 脚本加载时自动初始化：先 init()，再根据 meta 标签触发分享。
     * 该方法仅由 DOMContentLoaded 触发器调用，不暴露给业务方。
     *
     * 注意：meta 自动应用通过调用 Wechat.share（不经过 setData），
     * 这样不会"消耗" setData 的幂等状态，业务方后续 setData 调用不会被误判跳过。
     */
    function autoInit() {
        if (typeof window.Wechat === 'undefined' || initialized) {
            return;
        }
        init();
        // 如果 meta 标签中已有分享数据，立即应用（纯 meta 驱动场景）
        if (readMeta('title') || readMeta('desc') || readMeta('link') || readMeta('img')) {
            var metaMerged = mergeData(null);
            pendingData = metaMerged;
            if (window.Wechat.isInWechatBrowser()) {
                // 直接调 Wechat.share，不走 setData，避免与业务方 setData 的幂等状态耦合
                window.Wechat.share(metaMerged);
            }
        } else if (pendingData) {
            if (window.Wechat.isInWechatBrowser()) {
                window.Wechat.share(pendingData);
            }
        }
    }

    /**
     * 设置分享数据（可在数据异步加载完成后调用）
     *
     * 行为：每次调用都会触发 Wechat.share（非幂等），由 Wechat.share 内部
     * 负责去重与排队。这样设计的原因：
     * 1. setData 是业务方"明确意图"——每次调用都代表"现在用这组数据分享"。
     * 2. 业务方可能用 setData 多次更新分享数据（每次都应该触发分享）。
     * 3. Wechat.share 内部对 JSSDK 未就绪的情况有排队机制，不会丢消息。
     * 4. 幂等检查放在 wechat-share-init 内部会导致 autoInit 提前消耗状态，
     *    业务方后续 setData 相同数据时被误跳过。
     */
    function setData(data) {
        data = mergeData(data || {});
        pendingData = data;

        if (!window.Wechat.isInWechatBrowser()) {
            // 非微信浏览器：保存为 pending，等进入微信环境时使用
            return;
        }

        // 微信环境：直接调用 Wechat.share
        // Wechat.share 内部会确保 JSSDK 已加载，未就绪时排队等待
        window.Wechat.share(data);
    }

    /**
     * 销毁（用于 SPA 切页面时清理）
     */
    function destroy() {
        pendingData = null;
        initialized = false;
    }

    // 暴露到全局
    window.RskyWechatShare = {
        init: init,
        setData: setData,
        destroy: destroy
    };

    // DOM 就绪后自动初始化（若页面已加载 wechat.js）
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            autoInit();
        });
    } else {
        autoInit();
    }
})();
