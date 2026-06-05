/**
 * 微信功能共通JS库
 * 
 * 提供微信JSSDK配置、授权登录、分享等功能
 * 使用方法：
 * 1. 引入本文件：<script src="/static/lib/wechat/wechat.js"></script>
 * 2. 初始化：Wechat.init({apiBase: '/api/v1', showLoginButton: true})
 * 3. 调用功能：
 *    - Wechat.login(callback) // 登录
 *    - Wechat.share(config)   // 分享
 *    - Wechat.getOpenid()     // 获取openid
 * 
 * @author AI Assistant
 * @date 2026-05-23
 */

var Wechat = (function() {
    'use strict';
    
    // 配置
    var config = {
        apiBase: '/api/v1',           // API基础路径
        jssdkUrl: '/wechat/jssdk-config',  // JSSDK配置接口
        authorizeUrl: '/wechat/authorize',  // 授权接口
        callbackUrl: '/wechat/callback',    // 回调接口
        state: 'wechat_h5',            // 状态参数，用于区分不同场景
        storageKey: 'wechat_openid',   // localStorage键名
        debug: false,                   // 是否开启调试模式
        authScope: 'snsapi_userinfo',  // 授权scope，默认snsapi_userinfo
        
        // 登录按钮配置
        showLoginButton: false,         // 是否显示登录按钮
        buttonPosition: 'bottom',      // 按钮位置：top|bottom
        buttonBottom: '20px',          // 底部距离
        buttonRight: '20px',           // 右侧距离
        buttonTop: '20px',             // 顶部距离
        buttonLeft: '20px',            // 左侧距离
        buttonZIndex: 9999,            // z-index
        buttonText: '微信快速登录',    // 按钮文字
        buttonLoginText: '已登录',    // 已登录文字
        buttonColor: '#07c160',        // 按钮颜色
        buttonWidth: '140px',          // 按钮宽度
        buttonHeight: '44px',          // 按钮高度
        buttonTextColor: '#fff',       // 文字颜色
        buttonIcon: true,              // 是否显示图标
        buttonRound: true,             // 是否圆角
        buttonShadow: true             // 是否显示阴影
    };
    
    // 状态
    var state = {
        isInited: false,              // 是否已初始化
        isReady: false,               // JSSDK是否已就绪
        openid: '',                   // 当前用户openid
        userInfo: null,               // 当前用户信息
        jssdkConfig: null,            // JSSDK配置
        buttonCreated: false,         // 登录按钮是否已创建
        buttonElement: null,          // 登录按钮DOM元素
        isWechatBrowser: false,       // 是否微信浏览器
        entryUrl: '',                 // 入口 URL（首次进入页面时记录，用于 JSSDK 签名）
        jssdkLoading: false           // JSSDK 是否正在加载中
    };

    /**
     * 记录入口 URL。
     *
     * 微信 JSSDK 签名校验时使用的是用户首次进入页面时的真实 URL，
     * SPA 内部 history.pushState 切路由不会更新微信记录的 URL，
     * 因此签名 URL 必须始终用 entryUrl（不能用 window.location.href）。
     *
     * 与 frontend/src/composables/useWechatShare.ts 中 recordEntryUrl() 行为一致。
     */
    function recordEntryUrl() {
        if (state.entryUrl) return;
        state.entryUrl = window.location.href.split('#')[0];
    }
    
    /**
     * 判断是否在微信浏览器
     * @returns {boolean}
     */
    function isWechat() {
        var ua = navigator.userAgent.toLowerCase();
        return ua.indexOf('micromessenger') !== -1;
    }
    
    /**
     * 初始化
     * @param {Object} options 配置选项
     * @param {string} options.apiBase API基础路径
     * @param {string} options.state 状态参数
     * @param {boolean} options.debug 是否开启调试
     * @param {boolean} options.showLoginButton 是否显示登录按钮
     * @param {string} options.buttonPosition 按钮位置：top|bottom
     * @param {function} options.onReady JSSDK就绪回调
     * @param {function} options.onLoginSuccess 登录成功回调
     * @param {function} options.onLoginFail 登录失败回调
     * @param {function} options.onButtonClick 按钮点击回调
     */
    function init(options) {
        if (options) {
            Object.assign(config, options);
        }
        
        state.isInited = true;
        state.isWechatBrowser = isWechat();
        
        // 检查URL中是否有授权回调参数
        checkCallback();
        
        // 尝试从本地存储恢复openid
        var savedOpenid = localStorage.getItem(config.storageKey);
        if (savedOpenid) {
            state.openid = savedOpenid;
        }
        
        // 如果配置了显示登录按钮且在微信浏览器中，创建按钮
        if (config.showLoginButton && state.isWechatBrowser) {
            createLoginButton();
        }
        
        // 在微信浏览器中总是加载 JSSDK，便于后续 share() / 其它接口直接可用
        // onReady 回调仅在用户显式传入时附加，避免在纯 JS 驱动场景下产生多余回调链
        if (state.isWechatBrowser) {
            var readyCallback = (options && typeof options.onReady === 'function')
                ? function() {
                    if (state.isReady) {
                        options.onReady();
                    }
                }
                : undefined;
            loadJssdk(readyCallback);
        }
    }
    
    /**
     * 创建微信登录按钮
     */
    function createLoginButton() {
        if (state.buttonCreated) {
            return;
        }
        
        // 创建按钮元素
        var button = document.createElement('div');
        button.id = 'wechat-login-button';
        button.style.cssText = [
            'position: fixed',
            'z-index: ' + config.buttonZIndex,
            config.buttonPosition === 'top' 
                ? 'top: ' + config.buttonTop
                : 'bottom: ' + config.buttonBottom,
            config.buttonPosition === 'top' 
                ? 'left: ' + config.buttonLeft
                : 'right: ' + config.buttonRight,
            'width: ' + config.buttonWidth,
            'height: ' + config.buttonHeight,
            'background: ' + config.buttonColor,
            'color: ' + config.buttonTextColor,
            'display: flex',
            'align-items: center',
            'justify-content: center',
            'cursor: pointer',
            'font-size: 14px',
            'font-weight: 500',
            'transition: all 0.3s ease'
        ].join(';');
        
        if (config.buttonRound) {
            button.style.borderRadius = '22px';
        }
        
        if (config.buttonShadow) {
            button.style.boxShadow = '0 4px 12px rgba(7, 193, 96, 0.3)';
        }
        
        // 按钮内容
        var buttonContent = '';
        
        // 添加图标（如果需要）
        if (config.buttonIcon) {
            buttonContent += '<svg viewBox="0 0 24 24" style="width:20px;height:20px;margin-right:6px;fill:currentColor;"><path d="M8.5 11c1.38 0 2.5-1.12 2.5-2.5S9.88 6 8.5 6 6 7.12 6 8.5 7.12 11 8.5 11zm7 0c1.38 0 2.5-1.12 2.5-2.5S16.88 6 15.5 6 13 7.12 13 8.5s1.12 2.5 2.5 2.5zM12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.98.97 4.29L2 22l5.71-.97A9.96 9.96 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>';
        }
        
        buttonContent += '<span id="wechat-login-text">' + (state.openid ? config.buttonLoginText : config.buttonText) + '</span>';
        button.innerHTML = buttonContent;
        
        // 添加点击事件
        button.onclick = function() {
            if (state.openid) {
                // 已登录
                if (config.onButtonClick && typeof config.onButtonClick === 'function') {
                    config.onButtonClick({
                        isLoggedIn: true,
                        openid: state.openid,
                        userInfo: state.userInfo
                    });
                }
            } else {
                // 未登录，执行登录
                login(
                    function(data) {
                        // 更新按钮状态
                        updateButtonState();
                        if (config.onButtonClick && typeof config.onButtonClick === 'function') {
                            config.onButtonClick({
                                isLoggedIn: true,
                                openid: data.openid,
                                userInfo: data.userInfo
                            });
                        }
                    },
                    function(error) {
                        if (config.onButtonClick && typeof config.onButtonClick === 'function') {
                            config.onButtonClick({
                                isLoggedIn: false,
                                error: error
                            });
                        }
                    }
                );
            }
        };
        
        // 添加到页面
        document.body.appendChild(button);
        state.buttonElement = button;
        state.buttonCreated = true;
    }
    
    /**
     * 更新登录按钮状态
     */
    function updateButtonState() {
        if (!state.buttonCreated || !state.buttonElement) {
            return;
        }
        
        var textElement = document.getElementById('wechat-login-text');
        if (textElement) {
            textElement.textContent = state.openid ? config.buttonLoginText : config.buttonText;
        }
        
        // 更新按钮颜色
        if (state.openid) {
            state.buttonElement.style.background = '#999';
            state.buttonElement.style.boxShadow = '0 4px 12px rgba(153, 153, 153, 0.3)';
        } else {
            state.buttonElement.style.background = config.buttonColor;
            state.buttonElement.style.boxShadow = config.buttonShadow ? '0 4px 12px rgba(7, 193, 96, 0.3)' : 'none';
        }
    }
    
    /**
     * 显示登录按钮
     */
    function showLoginButton() {
        if (state.buttonElement) {
            state.buttonElement.style.display = 'flex';
        } else if (state.isWechatBrowser) {
            config.showLoginButton = true;
            createLoginButton();
        }
    }
    
    /**
     * 隐藏登录按钮
     */
    function hideLoginButton() {
        if (state.buttonElement) {
            state.buttonElement.style.display = 'none';
        }
    }
    
    /**
     * 移除登录按钮
     */
    function removeLoginButton() {
        if (state.buttonElement && state.buttonElement.parentNode) {
            state.buttonElement.parentNode.removeChild(state.buttonElement);
            state.buttonElement = null;
            state.buttonCreated = false;
        }
    }
    
    /**
     * 更新按钮配置
     * @param {Object} options 新的配置选项
     */
    function updateButtonConfig(options) {
        Object.assign(config, options);
        
        if (state.buttonElement) {
            // 更新位置
            if (config.buttonPosition === 'top') {
                state.buttonElement.style.top = config.buttonTop;
                state.buttonElement.style.left = config.buttonLeft;
                state.buttonElement.style.bottom = 'auto';
                state.buttonElement.style.right = 'auto';
            } else {
                state.buttonElement.style.bottom = config.buttonBottom;
                state.buttonElement.style.right = config.buttonRight;
                state.buttonElement.style.top = 'auto';
                state.buttonElement.style.left = 'auto';
            }
            
            // 更新样式
            state.buttonElement.style.width = config.buttonWidth;
            state.buttonElement.style.height = config.buttonHeight;
            state.buttonElement.style.background = state.openid ? '#999' : config.buttonColor;
            state.buttonElement.style.color = config.buttonTextColor;
            state.buttonElement.style.zIndex = config.buttonZIndex;
            
            // 更新文字
            var textElement = document.getElementById('wechat-login-text');
            if (textElement) {
                textElement.textContent = state.openid ? config.buttonLoginText : config.buttonText;
            }
            
            // 更新圆角
            state.buttonElement.style.borderRadius = config.buttonRound ? '22px' : '0';
        }
    }
    
    /**
     * 加载微信JSSDK
     * 支持多个回调：如果正在加载中，后续调用的回调会被暂存，等加载完成后统一执行。
     */
    function loadJssdk(callback) {
        // [DEBUG] trace
        window.__rskyLoadJssdkTrace = (window.__rskyLoadJssdkTrace || []);
        window.__rskyLoadJssdkTrace.push({event: 'loadJssdk-called', hasCallback: !!callback, isReady: state.isReady, jssdkLoading: state.jssdkLoading});

        // 如果已就绪，直接执行回调
        if (window.wx && state.isReady) {
            if (callback) callback();
            return;
        }

        // 如果正在加载中，把回调暂存
        if (state.jssdkLoading) {
            if (callback) {
                // 注册 wx.ready 回调，当 JSSDK 就绪时自动执行 callback
                wx.ready(function() {
                    if (callback) callback();
                });
            }
            return;
        }

        // 标记正在加载
        state.jssdkLoading = true;

        // 动态加载JSSDK
        var script = document.createElement('script');
        script.src = 'https://res.wx.qq.com/open/js/jweixin-1.6.0.js';
        script.onload = function() {
            // 获取JSSDK配置
            getJssdkConfig(function(success) {
                if (success && callback) {
                    callback();
                }
            });
        };
        script.onerror = function() {
            console.error('微信JSSDK加载失败');
            state.jssdkLoading = false;
            if (config.debug) {
                alert('微信JSSDK加载失败，请检查网络连接');
            }
        };
        document.head.appendChild(script);
    }
    
    /**
     * 获取JSSDK配置
     * @param {function} callback 回调函数
     */
    function getJssdkConfig(callback) {
        // 修复：使用 entryUrl 而非 window.location.href，
        // 避免 SPA 切路由后签名 URL 与微信记录不一致导致 invalid signature。
        recordEntryUrl();
        var url = state.entryUrl;
        
        // 使用jQuery
        if (window.$) {
            $.ajax({
                url: config.apiBase + config.jssdkUrl,
                type: 'GET',
                data: { url: url },
                dataType: 'json',
                success: function(res) {
                    handleJssdkConfigSuccess(res, callback);
                },
                error: function(xhr, status, error) {
                    handleJssdkConfigError(error, callback);
                }
            });
        } else {
            // 使用原生fetch
            fetch(config.apiBase + config.jssdkUrl + '?url=' + encodeURIComponent(url))
                .then(function(response) { return response.json(); })
                .then(function(res) {
                    handleJssdkConfigSuccess(res, callback);
                })
                .catch(function(error) {
                    handleJssdkConfigError(error, callback);
                });
        }
    }
    
    function handleJssdkConfigSuccess(res, callback) {
        if (res.code === 0 || res.code === 200) {
            var cfg = res.data;
            cfg.debug = config.debug;

            window.__rskyLoadJssdkTrace = (window.__rskyLoadJssdkTrace || []);
            window.__rskyLoadJssdkTrace.push({event: 'handleJssdkConfigSuccess', hasCallback: !!callback, resCode: res.code});

            wx.config(cfg);

            window.__rskyLoadJssdkTrace.push({event: 'about-to-call-wx-ready'});

            wx.ready(function() {
                state.isReady = true;
                state.jssdkConfig = cfg;
                window.__rskyLoadJssdkTrace.push({event: 'wx.ready-fire', hasCallback: !!callback});
                if (callback) callback(true);
            });
            
            wx.error(function(res) {
                console.error('JSSDK配置失败', res);
                if (config.debug) {
                    alert('JSSDK配置失败: ' + res.errMsg);
                }
                if (callback) callback(false);
            });
        } else {
            console.error('获取JSSDK配置失败', res.message);
            if (callback) callback(false);
        }
    }
    
    function handleJssdkConfigError(error, callback) {
        console.error('获取JSSDK配置失败', error);
        if (callback) callback(false);
    }
    
    /**
     * 检查授权回调
     */
    function checkCallback() {
        var urlParams = new URLSearchParams(window.location.search);
        var code = urlParams.get('code');
        var stateParam = urlParams.get('state');
        
        if (code && stateParam === config.state) {
            // 清除URL中的code和state参数
            var cleanUrl = window.location.origin + window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
            
            // 通过code换取openid
            handleCallback(code);
        }
    }
    
    /**
     * 处理授权回调
     * @param {string} code 授权码
     */
    function handleCallback(code) {
        var handleSuccess = function(res) {
            if (res.code === 0 || res.code === 200) {
                var openid = res.data.wechat_user ? res.data.wechat_user.openid : '';
                if (openid) {
                    // 保存openid
                    state.openid = openid;
                    localStorage.setItem(config.storageKey, openid);
                    
                    // 保存用户信息
                    if (res.data.wechat_user) {
                        state.userInfo = res.data.wechat_user;
                    }
                    
                    // 更新按钮状态
                    updateButtonState();
                    
                    // 触发登录成功回调
                    if (state.onLoginSuccess) {
                        state.onLoginSuccess({
                            openid: openid,
                            userInfo: state.userInfo,
                            token: res.data.token
                        });
                    }
                    
                    showToast('success', '登录成功');
                }
            } else {
                console.error('授权失败', res.message);
                if (state.onLoginFail) {
                    state.onLoginFail(res.message || '授权失败');
                }
                showToast('error', res.message || '登录失败');
            }
        };
        
        var handleError = function(error) {
            console.error('授权请求失败', error);
            if (state.onLoginFail) {
                state.onLoginFail(error);
            }
            showToast('error', '登录失败，请重试');
        };
        
        // 使用jQuery或原生fetch
        if (window.$) {
            $.ajax({
                url: config.apiBase + config.callbackUrl,
                type: 'GET',
                data: { code: code, state: config.state },
                dataType: 'json',
                success: handleSuccess,
                error: handleError
            });
        } else {
            fetch(config.apiBase + config.callbackUrl + '?code=' + code + '&state=' + config.state)
                .then(function(response) { return response.json(); })
                .then(handleSuccess)
                .catch(handleError);
        }
    }
    
    /**
     * 微信登录（静默授权）
     * @param {function} successCallback 成功回调，参数为 {openid, userInfo, token}
     * @param {function} failCallback 失败回调，参数为错误信息
     */
    function login(successCallback, failCallback) {
        // 如果已经登录，直接返回
        if (state.openid) {
            if (successCallback) {
                successCallback({
                    openid: state.openid,
                    userInfo: state.userInfo
                });
            }
            return;
        }
        
        // 保存回调
        state.onLoginSuccess = successCallback;
        state.onLoginFail = failCallback;
        
        // 获取授权URL
        var handleSuccess = function(res) {
            if (res.code === 0 || res.code === 200) {
                // 添加state参数
                var authUrl = res.data.url;
                if (authUrl.indexOf('&state=') === -1) {
                    authUrl += '&state=' + config.state;
                } else {
                    authUrl = authUrl.replace(/state=[^&]*/, 'state=' + config.state);
                }
                window.location.href = authUrl;
            } else {
                console.error('获取授权URL失败', res.message);
                if (failCallback) {
                    failCallback(res.message || '获取授权失败');
                }
                showToast('error', res.message || '获取授权失败');
            }
        };
        
        var handleError = function(error) {
            console.error('获取授权URL失败', error);
            if (failCallback) {
                failCallback(error);
            }
            showToast('error', '网络错误，请稍后重试');
        };
        
        if (window.$) {
            $.ajax({
                url: config.apiBase + config.authorizeUrl,
                type: 'GET',
                data: { 
                    redirect_uri: encodeURIComponent(window.location.href),
                    scope: config.authScope,
                    purpose: 'login'
                },
                dataType: 'json',
                success: handleSuccess,
                error: handleError
            });
        } else {
            var params = '?redirect_uri=' + encodeURIComponent(window.location.href) + '&scope=' + config.authScope + '&purpose=login';
            fetch(config.apiBase + config.authorizeUrl + params)
                .then(function(response) { return response.json(); })
                .then(handleSuccess)
                .catch(handleError);
        }
    }
    
    /**
     * 配置分享
     * @param {Object} shareConfig 分享配置
     * @param {string} shareConfig.title 分享标题
     * @param {string} shareConfig.desc 分享描述
     * @param {string} shareConfig.link 分享链接（可选，默认当前页）
     * @param {string} shareConfig.imgUrl 分享图标（可选）
     * @param {function} shareConfig.success 成功回调
     * @param {function} shareConfig.cancel 取消回调
     */
    function share(shareConfig) {
        // 非微信浏览器中直接返回，避免无意义的 JSSDK 加载与 wx.update* 调用
        if (!state.isWechatBrowser) {
            window.__rskyShareTrace = (window.__rskyShareTrace || []);
            window.__rskyShareTrace.push({event: 'guard-non-wechat', shareConfig});
            return;
        }

        // [DEBUG] 跟踪 share 调用
        window.__rskyShareTrace = (window.__rskyShareTrace || []);
        window.__rskyShareTrace.push({event: 'share-called', isReady: state.isReady, shareConfig: shareConfig ? {title: shareConfig.title, imgUrl: shareConfig.imgUrl} : null});

        // 如果JSSDK未就绪，先加载
        if (!state.isReady) {
            loadJssdk(function() {
                if (state.isReady) {
                    share(shareConfig);
                }
            });
            return;
        }
        
        var defaultConfig = {
            title: document.title,
            desc: '',
            link: window.location.href,
            imgUrl: window.location.origin + '/static/images/logo.png'
        };
        
        var cfg = Object.assign({}, defaultConfig, shareConfig);
        
        // 确保link域名在JSSDK安全域名内
        var linkUrl = new URL(cfg.link, window.location.origin);
        var currentUrl = new URL(window.location.href);
        if (linkUrl.hostname !== currentUrl.hostname) {
            console.warn('分享链接域名与当前页面域名不一致，可能导致分享失败');
        }
        
        // 分享给朋友
        wx.updateAppMessageShareData({
            title: cfg.title,
            desc: cfg.desc,
            link: cfg.link,
            imgUrl: cfg.imgUrl,
            success: function() {
                if (cfg.success) cfg.success();
            },
            cancel: function() {
                if (cfg.cancel) cfg.cancel();
            }
        });
        
        // 分享到朋友圈
        wx.updateTimelineShareData({
            title: cfg.title,
            link: cfg.link,
            imgUrl: cfg.imgUrl,
            success: function() {
                if (cfg.success) cfg.success();
            },
            cancel: function() {
                if (cfg.cancel) cfg.cancel();
            }
        });
        
        // 分享到QQ
        wx.onMenuShareQQ({
            title: cfg.title,
            desc: cfg.desc,
            link: cfg.link,
            imgUrl: cfg.imgUrl,
            success: function() {
                if (cfg.success) cfg.success();
            },
            cancel: function() {
                if (cfg.cancel) cfg.cancel();
            }
        });
        
        // 分享到QQ空间
        wx.onMenuShareQZone({
            title: cfg.title,
            desc: cfg.desc,
            link: cfg.link,
            imgUrl: cfg.imgUrl,
            success: function() {
                if (cfg.success) cfg.success();
            },
            cancel: function() {
                if (cfg.cancel) cfg.cancel();
            }
        });
    }
    
    /**
     * 获取当前openid
     * @returns {string} openid
     */
    function getOpenid() {
        return state.openid;
    }
    
    /**
     * 获取当前用户信息
     * @returns {Object} 用户信息
     */
    function getUserInfo() {
        return state.userInfo;
    }
    
    /**
     * 检查是否已登录
     * @returns {boolean}
     */
    function isLoggedIn() {
        return !!state.openid;
    }
    
    /**
     * 检查是否在微信浏览器
     * @returns {boolean}
     */
    function isInWechatBrowser() {
        return state.isWechatBrowser;
    }
    
    /**
     * 清除登录状态
     */
    function logout() {
        state.openid = '';
        state.userInfo = null;
        localStorage.removeItem(config.storageKey);
        updateButtonState();
    }
    
    /**
     * 显示提示（依赖aui-toast或降级到alert）
     */
    function showToast(type, message) {
        if (window.toast) {
            if (type === 'success') {
                toast.success({
                    title: message,
                    duration: 2000
                });
            } else {
                toast.custom({
                    title: message,
                    html: '<i class="aui-iconfont aui-icon-info"></i>',
                    duration: 2000
                });
            }
        } else if (window.WeChatUI && WeChatUI.showToast) {
            WeChatUI.showToast(type, message);
        } else {
            // 降级处理
            alert(message);
        }
    }
    
    /**
     * 选择图片
     * @param {Object} options 配置
     * @param {number} options.count 选择的图片数量
     * @param {function} options.success 成功回调，参数为本地图片ID数组
     * @param {function} options.fail 失败回调
     */
    function chooseImage(options) {
        if (!state.isReady) {
            console.error('JSSDK未就绪');
            if (options && options.fail) {
                options.fail('JSSDK未就绪');
            }
            return;
        }
        
        wx.chooseImage({
            count: options.count || 9,
            sizeType: ['compressed'],
            sourceType: ['album', 'camera'],
            success: function(res) {
                if (options && options.success) {
                    options.success(res.localIds);
                }
            },
            fail: function(res) {
                if (options && options.fail) {
                    options.fail(res.errMsg);
                }
            }
        });
    }
    
    /**
     * 上传图片
     * @param {Object} options 配置
     * @param {string[]} options.localIds 本地图片ID数组
     * @param {function} options.success 成功回调，参数为服务器图片ID数组
     * @param {function} options.fail 失败回调
     */
    function uploadImage(options) {
        if (!state.isReady) {
            console.error('JSSDK未就绪');
            if (options && options.fail) {
                options.fail('JSSDK未就绪');
            }
            return;
        }
        
        var localIds = options.localIds;
        var serverIds = [];
        var i = 0;
        
        function upload() {
            wx.uploadImage({
                localId: localIds[i],
                isShowProgressTips: 1,
                success: function(res) {
                    serverIds.push(res.serverId);
                    i++;
                    if (i < localIds.length) {
                        upload();
                    } else {
                        if (options && options.success) {
                            options.success(serverIds);
                        }
                    }
                },
                fail: function(res) {
                    if (options && options.fail) {
                        options.fail(res.errMsg);
                    }
                }
            });
        }
        
        upload();
    }
    
    /**
     * 获取地理位置
     * @param {function} success 成功回调，参数为位置信息
     * @param {function} fail 失败回调
     */
    function getLocation(success, fail) {
        if (!state.isReady) {
            console.error('JSSDK未就绪');
            if (fail) fail('JSSDK未就绪');
            return;
        }
        
        wx.getLocation({
            type: 'gcj02',
            success: function(res) {
                if (success) {
                    success({
                        latitude: res.latitude,
                        longitude: res.longitude,
                        speed: res.speed,
                        accuracy: res.accuracy
                    });
                }
            },
            fail: function(res) {
                if (fail) fail(res.errMsg);
            }
        });
    }
    
    /**
     * 扫一扫
     * @param {Object} options 配置
     * @param {function} options.success 成功回调
     * @param {function} options.fail 失败回调
     */
    function scanQRCode(options) {
        if (!state.isReady) {
            console.error('JSSDK未就绪');
            if (options && options.fail) {
                options.fail('JSSDK未就绪');
            }
            return;
        }
        
        wx.scanQRCode({
            needResult: options.needResult || 0,
            scanType: ['qrCode', 'barCode'],
            success: function(res) {
                if (options && options.success) {
                    options.success(res.resultStr);
                }
            },
            fail: function(res) {
                if (options && options.fail) {
                    options.fail(res.errMsg);
                }
            }
        });
    }
    
    /**
     * 从后端加载微信配置（包括scope）
     * @param {function} callback 回调函数
     */
    function loadAuthConfig(callback) {
        var handleSuccess = function(res) {
            if (res.code === 0 || res.code === 200) {
                if (res.data.wechat_auth_scope) {
                    config.authScope = res.data.wechat_auth_scope;
                }
                if (callback) callback(true, res.data);
            } else {
                if (callback) callback(false, res.message);
            }
        };
        var handleError = function() {
            if (callback) callback(false, '加载配置失败');
        };
        if (window.$) {
            $.ajax({
                url: config.apiBase + '/wechat/config',
                type: 'GET',
                dataType: 'json',
                success: handleSuccess,
                error: handleError
            });
        } else {
            fetch(config.apiBase + '/wechat/config')
                .then(function(response) { return response.json(); })
                .then(handleSuccess)
                .catch(handleError);
        }
    }
    
    // 导出公开API
    return {
        init: init,
        login: login,
        share: share,
        getOpenid: getOpenid,
        getUserInfo: getUserInfo,
        isLoggedIn: isLoggedIn,
        isInWechatBrowser: isInWechatBrowser,
        logout: logout,
        showLoginButton: showLoginButton,
        hideLoginButton: hideLoginButton,
        removeLoginButton: removeLoginButton,
        updateButtonConfig: updateButtonConfig,
        loadAuthConfig: loadAuthConfig,
        chooseImage: chooseImage,
        uploadImage: uploadImage,
        getLocation: getLocation,
        scanQRCode: scanQRCode,
        config: config,
        state: state
    };
})();

// 如果是CommonJS环境
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Wechat;
}
