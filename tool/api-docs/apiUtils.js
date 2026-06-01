/**
 * RSky CMS 前台API调用工具库
 * 支持五种调用方式：Fetch / Axios / jQuery Ajax / XMLHttpRequest / 原生封装
 *
 * CDN引入方式（在HTML的<head>中添加）：
 * <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
 * <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
 * <script src="./apiUtils.js"></script>
 *
 * 使用示例：
 *   const api = new RskyApi({ baseUrl: 'http://localhost:8000' });
 *   api.get('/api/v1/content/list', { catid: 1, limit: 10 }).then(data => console.log(data));
 *   api.post('/api/v1/user/login', { username: 'admin', password: '123456' }).then(data => console.log(data));
 
// 创建实例，选择调用方式
var api = new RskyApi({
    baseUrl: 'http://localhost:8000',  // 可选，默认 http://localhost:8000
    driver: 'fetch'                    // fetch / axios / jquery / xhr / native
});

// 切换调用方式（随时可切换，无需改其他代码）
api.setDriver('axios');
api.setDriver('jquery');
api.setDriver('xhr');
api.setDriver('native');  // 无任何依赖

// GET请求
api.get('/api/v1/content/list', { catid: 1, limit: 10 })
    .then(function(res) { console.log(res.data.list); });

// POST请求
api.post('/api/v1/guestbook/add', { bookmsg: '你好', name: '张三' })
    .then(function(res) { console.log(res.message); });

    // 用户相关
api.login('admin', '123456', 'captcha_id', '1234');
api.getUserInfo();
api.updateUser({ nickname: '新昵称' });
api.changePassword('旧密码', '新密码', '确认密码');

// 内容相关
api.getContentList({ catid: 1, limit: 10 });
api.getContentDetail('article-slug');
api.getCustomApi('latest-content', { status: 1 });

// 分类/导航
api.getCategories();
api.getCategoryTree();
api.getNavs();

// 单页/标签/广告/友链/留言
api.getPages();
api.getPageDetail('about-us');
api.getTags();
api.getAdvertByPosition('home-banner');
api.getFriendlinks();
api.getGuestbookList(1, 10);
api.submitGuestbook({ bookmsg: '留言内容' });

// 验证码
api.getCaptcha();

*/

(function (global) {
    'use strict';

    var BASE_URL = 'http://localhost:8000';
    var TOKEN_KEY = 'rsky_token';

    function RskyApi(options) {
        this.baseUrl = (options && options.baseUrl) || BASE_URL;
        this.token = (options && options.token) || RskyApi.getToken();
        this.driver = (options && options.driver) || 'fetch';
    }

    RskyApi.getToken = function () {
        try {
            return localStorage.getItem(TOKEN_KEY) || '';
        } catch (e) {
            return '';
        }
    };

    RskyApi.setToken = function (token) {
        try {
            localStorage.setItem(TOKEN_KEY, token);
        } catch (e) {}
    };

    RskyApi.removeToken = function () {
        try {
            localStorage.removeItem(TOKEN_KEY);
        } catch (e) {}
    };

    RskyApi.prototype.setDriver = function (driver) {
        this.driver = driver;
    };

    RskyApi.prototype.setToken = function (token) {
        this.token = token;
        RskyApi.setToken(token);
    };

    RskyApi.prototype.get = function (url, params) {
        return this._request('GET', url, params);
    };

    RskyApi.prototype.post = function (url, data) {
        return this._request('POST', url, null, data);
    };

    RskyApi.prototype._buildUrl = function (url, params) {
        var fullUrl = url.indexOf('http') === 0 ? url : this.baseUrl + url;
        if (params && Object.keys(params).length > 0) {
            var qs = Object.keys(params)
                .filter(function (k) { return params[k] !== undefined && params[k] !== null; })
                .map(function (k) { return encodeURIComponent(k) + '=' + encodeURIComponent(params[k]); })
                .join('&');
            fullUrl += (fullUrl.indexOf('?') === -1 ? '?' : '&') + qs;
        }
        return fullUrl;
    };

    RskyApi.prototype._getHeaders = function () {
        var headers = { 'Content-Type': 'application/json' };
        if (this.token) {
            headers['Authorization'] = 'Bearer ' + this.token;
        }
        return headers;
    };

    RskyApi.prototype._request = function (method, url, params, data) {
        switch (this.driver) {
            case 'axios':
                return this._axios(method, url, params, data);
            case 'jquery':
                return this._jquery(method, url, params, data);
            case 'xhr':
                return this._xhr(method, url, params, data);
            case 'native':
                return this._native(method, url, params, data);
            case 'fetch':
            default:
                return this._fetch(method, url, params, data);
        }
    };

    // =========================================================================
    // 方式1：Fetch API（现代浏览器原生）
    // =========================================================================
    RskyApi.prototype._fetch = function (method, url, params, data) {
        var fullUrl = this._buildUrl(method === 'GET' ? url : url, method === 'GET' ? params : null);
        var options = {
            method: method,
            headers: this._getHeaders(),
        };
        if (method === 'POST' && data) {
            options.body = JSON.stringify(data);
        }

        return fetch(fullUrl, options)
            .then(function (res) {
                return res.json();
            })
            .then(function (res) {
                if (res.code === 200) return res;
                throw new Error(res.message || '请求失败');
            });
    };

    // =========================================================================
    // 方式2：Axios（需CDN引入）
    // =========================================================================
    RskyApi.prototype._axios = function (method, url, params, data) {
        if (typeof axios === 'undefined') {
            throw new Error('Axios未加载，请先引入CDN: https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js');
        }

        var fullUrl = this._buildUrl(url);
        var config = {
            method: method,
            url: fullUrl,
            headers: this._getHeaders(),
        };
        if (method === 'GET' && params) {
            config.params = params;
        }
        if (method === 'POST' && data) {
            config.data = data;
        }

        return axios(config).then(function (res) {
            var d = res.data;
            if (d.code === 200) return d;
            throw new Error(d.message || '请求失败');
        });
    };

    // =========================================================================
    // 方式3：jQuery Ajax（需CDN引入）
    // =========================================================================
    RskyApi.prototype._jquery = function (method, url, params, data) {
        if (typeof $ === 'undefined' || !$.ajax) {
            throw new Error('jQuery未加载，请先引入CDN: https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js');
        }

        var fullUrl = this._buildUrl(url);
        var options = {
            url: fullUrl,
            method: method,
            headers: this._getHeaders(),
            dataType: 'json',
        };
        if (method === 'GET' && params) {
            options.data = params;
        }
        if (method === 'POST' && data) {
            options.data = JSON.stringify(data);
            options.contentType = 'application/json';
        }

        return new Promise(function (resolve, reject) {
            $.ajax(options)
                .done(function (res) {
                    if (res.code === 200) {
                        resolve(res);
                    } else {
                        reject(new Error(res.message || '请求失败'));
                    }
                })
                .fail(function (xhr) {
                    var msg = '请求失败';
                    try {
                        var errData = JSON.parse(xhr.responseText);
                        msg = errData.message || msg;
                    } catch (e) {}
                    reject(new Error(msg));
                });
        });
    };

    // =========================================================================
    // 方式4：XMLHttpRequest（最底层原生）
    // =========================================================================
    RskyApi.prototype._xhr = function (method, url, params, data) {
        var fullUrl = this._buildUrl(method === 'GET' ? url : url, method === 'GET' ? params : null);
        var headers = this._getHeaders();
        var self = this;

        return new Promise(function (resolve, reject) {
            var xhr = new XMLHttpRequest();
            xhr.open(method, fullUrl, true);

            Object.keys(headers).forEach(function (key) {
                xhr.setRequestHeader(key, headers[key]);
            });

            xhr.onreadystatechange = function () {
                if (xhr.readyState !== 4) return;
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.code === 200) {
                        resolve(res);
                    } else {
                        reject(new Error(res.message || '请求失败'));
                    }
                } catch (e) {
                    reject(new Error('响应解析失败'));
                }
            };

            xhr.onerror = function () {
                reject(new Error('网络请求失败'));
            };

            if (method === 'POST' && data) {
                xhr.send(JSON.stringify(data));
            } else {
                xhr.send();
            }
        });
    };

    // =========================================================================
    // 方式5：原生JavaScript封装（无任何依赖）
    // =========================================================================
    RskyApi.prototype._native = function (method, url, params, data) {
        return this._xhr(method, url, params, data);
    };

    // =========================================================================
    // 便捷方法
    // =========================================================================

    RskyApi.prototype.login = function (username, password, captchaId, captchaCode) {
        var self = this;
        return this.post('/api/v1/user/login', {
            username: username,
            password: password,
            captcha_id: captchaId,
            captcha_code: captchaCode,
        }).then(function (res) {
            if (res.data && res.data.token) {
                self.setToken(res.data.token);
            }
            return res;
        });
    };

    RskyApi.prototype.register = function (data) {
        return this.post('/api/v1/user/register', data);
    };

    RskyApi.prototype.getUserInfo = function () {
        return this.get('/api/v1/user/info');
    };

    RskyApi.prototype.updateUser = function (data) {
        return this.post('/api/v1/user/update', data);
    };

    RskyApi.prototype.changePassword = function (oldPassword, newPassword, confirmPassword) {
        return this.post('/api/v1/user/changePassword', {
            old_password: oldPassword,
            new_password: newPassword,
            confirm_password: confirmPassword,
        });
    };

    RskyApi.prototype.getConfig = function (name) {
        return this.get('/api/v1/config/getValue', { name: name });
    };

    RskyApi.prototype.getCategories = function () {
        return this.get('/api/v1/category/all');
    };

    RskyApi.prototype.getCategoryTree = function () {
        return this.get('/api/v1/category/tree');
    };

    RskyApi.prototype.getNavs = function () {
        return this.get('/api/v1/nav/all');
    };

    RskyApi.prototype.getNavTree = function () {
        return this.get('/api/v1/nav/tree');
    };

    RskyApi.prototype.getContentList = function (params) {
        return this.get('/api/v1/content/list', params);
    };

    RskyApi.prototype.getContentDetail = function (slug) {
        return this.get('/api/v1/content/detail/' + slug);
    };

    RskyApi.prototype.getContentAll = function () {
        return this.get('/api/v1/content/all');
    };

    RskyApi.prototype.getContentOutput = function (ruleKey, params) {
        return this.get('/api/v1/content/output/' + ruleKey, params);
    };

    RskyApi.prototype.getCustomApi = function (ruleKey, params) {
        return this.get('/api/v1/custom-api/' + ruleKey, params);
    };

    RskyApi.prototype.getPages = function () {
        return this.get('/api/v1/page/all');
    };

    RskyApi.prototype.getPageDetail = function (slug) {
        return this.get('/api/v1/page/detail/' + slug);
    };

    RskyApi.prototype.getTags = function () {
        return this.get('/api/v1/tag/all');
    };

    RskyApi.prototype.getTagMap = function () {
        return this.get('/api/v1/tag/map');
    };

    RskyApi.prototype.getAdvertByPosition = function (position) {
        return this.get('/api/v1/advert/byPosition', { position: position });
    };

    RskyApi.prototype.getFriendlinks = function () {
        return this.get('/api/v1/friendlink/all');
    };

    RskyApi.prototype.getGuestbookList = function (page, limit) {
        return this.get('/api/v1/guestbook/frontList', { page: page || 1, limit: limit || 10 });
    };

    RskyApi.prototype.submitGuestbook = function (data) {
        return this.post('/api/v1/guestbook/add', data);
    };

    RskyApi.prototype.getCaptcha = function () {
        return this.get('/api/v1/captcha');
    };

    RskyApi.prototype.getWechatJssdkConfig = function (url) {
        return this.get('/api/v1/wechat/jssdk-config', { url: url });
    };

    // =========================================================================
    // 导出
    // =========================================================================
    global.RskyApi = RskyApi;

})(typeof window !== 'undefined' ? window : this);
