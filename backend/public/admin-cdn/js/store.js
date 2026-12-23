window.RskyCMSAdmin = window.RskyCMSAdmin || {};

(function() {
  // 从 localStorage 恢复持久化的用户信息
  let savedUserInfo = null;
  try {
    const raw = localStorage.getItem('userInfo');
    if (raw) savedUserInfo = JSON.parse(raw);
  } catch (e) {
    localStorage.removeItem('userInfo');
  }

  const store = {
    _token: localStorage.getItem('token') || '',
    _userInfo: savedUserInfo,

    get isLoggedIn() {
      return !!this._token;
    },

    get token() {
      return this._token;
    },

    get userInfo() {
      return this._userInfo;
    },

    setToken(token) {
      this._token = token;
      localStorage.setItem('token', token);
    },

    setUserInfo(info) {
      this._userInfo = info;
      if (info) {
        try {
          localStorage.setItem('userInfo', JSON.stringify(info));
        } catch (e) {
          // 存储空间不足时忽略
        }
        // 同步权限编码到 admin_permissions（与 /admin/ 保持一致，供 v-permission 指令使用）
        try {
          if (Array.isArray(info.permissions)) {
            localStorage.setItem('admin_permissions', JSON.stringify(info.permissions));
          }
        } catch (e) { /* ignore */ }
      } else {
        localStorage.removeItem('userInfo');
        localStorage.removeItem('admin_permissions');
      }
    },

    logout() {
      this._token = '';
      this._userInfo = null;
      localStorage.removeItem('token');
      localStorage.removeItem('userInfo');
      localStorage.removeItem('admin_permissions');
      sessionStorage.removeItem('admin_menu_tree');
    },

    async fetchUserInfo() {
      try {
        const res = await RskyCMSAdmin.request.get('/auth/info');
        this.setUserInfo(res.data);
        return res.data;
      } catch (error) {
        console.error('获取用户信息失败:', error);
        return this._userInfo;
      }
    },

    checkAuth() {
      if (!this._token) {
        window.location.href = '/admin-cdn/login.html';
        throw new Error('未登录');
      }
    }
  };

  RskyCMSAdmin.store = store;

  /* ---- 请求模块兜底 ----
   * 浏览器偶发资源加载失败（如 net::ERR_NO_BUFFER_SPACE）时 request.js 可能没加载成功，
   * 此时直接调 RskyCMSAdmin.request.get 会报 "Cannot read properties of undefined (reading 'get')"。
   * 这里先放一个占位 request：首次调用时自动补载 config.js/request.js 再转发给真实模块。
   * request.js 正常加载时会直接覆盖该占位对象，不影响正常路径。 */
  const CONFIG_FILE = 'js/config.js';
  const REQUEST_FILE = 'js/request.js';
  let lazyRequest = null;
  let depLoading = null;

  function loadScript(src) {
    return new Promise((resolve) => {
      const script = document.createElement('script');
      script.src = src;
      script.onload = () => resolve(true);
      script.onerror = () => {
        if (script.parentNode) script.parentNode.removeChild(script);
        resolve(false);
      };
      (document.head || document.documentElement).appendChild(script);
    });
  }

  function ensureRequestReady() {
    const current = RskyCMSAdmin.request;
    if (current && current !== lazyRequest) {
      return Promise.resolve(current);
    }
    if (depLoading) return depLoading;
    let task;
    task = (async () => {
      if (!RskyCMSAdmin.config) {
        await loadScript(CONFIG_FILE);
      }
      const loaded = await loadScript(REQUEST_FILE);
      const real = RskyCMSAdmin.request;
      if (!loaded || !real || real === lazyRequest) {
        throw new Error('请求模块加载失败，请刷新页面重试');
      }
      return real;
    })();
    depLoading = task;
    task.then(() => { if (depLoading === task) depLoading = null; }, () => { if (depLoading === task) depLoading = null; });
    return task;
  }

  function createLazyRequest() {
    const lazy = {};
    ['get', 'post', 'put', 'del'].forEach((method) => {
      lazy[method] = (...args) => ensureRequestReady().then((real) => real[method](...args));
    });
    lazy.fetchCsrfToken = () => ensureRequestReady().then((real) => (
      typeof real.fetchCsrfToken === 'function' ? real.fetchCsrfToken() : null
    ));
    return lazy;
  }

  if (!RskyCMSAdmin.request) {
    lazyRequest = createLazyRequest();
    RskyCMSAdmin.request = lazyRequest;
  }
})();
