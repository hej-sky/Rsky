window.RskyCMSAdmin = window.RskyCMSAdmin || {};

(function() {
  const { config, store } = RskyCMSAdmin;

  let csrfTokenCache = null;

  function getCsrfTokenFromCookie() {
    const match = document.cookie.match(/(?:^|;\s*)csrf_token=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : null;
  }

  async function fetchCsrfToken() {
    try {
      const opts = {
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include'
      };
      if (store._token) {
        opts.headers['Authorization'] = 'Bearer ' + store._token;
      }
      const resp = await fetch(config.apiBaseURL + '/csrf-token', opts);
      if (resp.ok) {
        const res = await resp.json();
        if (res.code === 200 && res.data && res.data.token) {
          csrfTokenCache = res.data.token;
          return csrfTokenCache;
        }
      }
      const headerToken = resp.headers.get('X-CSRF-Token');
      if (headerToken) {
        csrfTokenCache = headerToken;
        return csrfTokenCache;
      }
    } catch (e) {
      console.error('获取CSRF Token失败:', e);
    }
    return getCsrfTokenFromCookie();
  }

  function getCsrfToken() {
    return csrfTokenCache || getCsrfTokenFromCookie();
  }

  const isWriteMethod = (method) => method === 'POST' || method === 'PUT' || method === 'DELETE' || method === 'PATCH';

  async function request(method, url, data, _retryCount) {
    const fullUrl = config.apiBaseURL + url;
    const options = {
      method: method,
      headers: {
        'Content-Type': 'application/json'
      },
      credentials: 'include'
    };

    if (store._token) {
      options.headers['Authorization'] = 'Bearer ' + store._token;
    }

    if (isWriteMethod(method)) {
      const csrfToken = getCsrfToken();
      if (csrfToken) {
        options.headers['X-CSRF-Token'] = csrfToken;
      }
    }

    if (data && (method === 'POST' || method === 'PUT')) {
      options.body = JSON.stringify(data);
    }

    try {
      const controller = new AbortController();
      const timeoutId = setTimeout(() => controller.abort(), 15000);
      options.signal = controller.signal;

      const response = await fetch(fullUrl, options);
      clearTimeout(timeoutId);

      const respCsrfToken = response.headers.get('X-CSRF-Token');
      if (respCsrfToken) {
        csrfTokenCache = respCsrfToken;
      }

      if (response.status === 419) {
        if (_retryCount && _retryCount >= 1) {
          layer.msg('CSRF Token 验证失败，请刷新页面重试', { icon: 2 });
          return Promise.reject(new Error('CSRF Token 验证失败'));
        }
        csrfTokenCache = null;
        await fetchCsrfToken();
        return request(method, url, data, 1);
      }

      if (!response.ok) {
        let errorData = null;
        try {
          errorData = await response.json();
        } catch (_) {}

        if (errorData && (errorData.type === 'wechat_service_disabled' || errorData.type === 'wechat_config_missing')) {
          layer.alert(errorData.message || '微信公众号服务未配置', {
            btn: ['前往配置'],
            yes: function() {
              parent.layui.admin.openTab('微信配置', 'wechat-config.html');
            }
          });
          return Promise.reject(new Error(errorData.message || '请求失败'));
        }

        if (response.status === 401) {
          store.logout();
          layer.msg('登录已过期，请重新登录', { icon: 2 });
          setTimeout(function() {
            parent.location.href = '/admin-layui/login.html';
          }, 1000);
          return Promise.reject(new Error('未登录'));
        }
        if (response.status === 500) {
          layer.msg('服务器内部错误，请联系管理员', { icon: 2 });
        } else if (response.status === 404) {
          layer.msg('接口不存在: ' + url, { icon: 2 });
        } else if (response.status === 403) {
          layer.msg('没有权限执行此操作', { icon: 2 });
        } else {
          layer.msg(errorData?.message || '请求失败 (' + response.status + ')', { icon: 2 });
        }
        return Promise.reject(new Error(errorData?.message || 'HTTP ' + response.status));
      }

      const res = await response.json();

      if (typeof res !== 'object' || res === null) {
        layer.msg('服务器返回了无效的数据格式', { icon: 2 });
        return Promise.reject(new Error('服务器返回了无效的数据格式'));
      }

      if (res.code !== 200 && res.code !== 0) {
        if (res.code === 401 || res.type === 'unauthorized' || res.type === 'login_required') {
          store.logout();
          layer.msg('登录已过期，请重新登录', { icon: 2 });
          setTimeout(function() {
            parent.location.href = '/admin-layui/login.html';
          }, 1000);
          return Promise.reject(new Error('未登录'));
        }
        if (res.type === 'wechat_service_disabled' || res.type === 'wechat_config_missing') {
          layer.alert(res.message || '微信公众号服务未配置', {
            btn: ['前往配置'],
            yes: function() {
              parent.layui.admin.openTab('微信配置', 'wechat-config.html');
            }
          });
          return Promise.reject(new Error(res.message || '请求失败'));
        }
        return Promise.reject(new Error(res.message || res.msg || '请求失败'));
      }

      return res;
    } catch (error) {
      if (error.name === 'AbortError') {
        layer.msg('请求超时，请稍后重试', { icon: 2 });
        return Promise.reject(new Error('请求超时'));
      }
      if (!error.response) {
        layer.msg('网络连接失败，请检查网络或服务器状态', { icon: 2 });
      }
      return Promise.reject(error);
    }
  }

  RskyCMSAdmin.request = {
    get(url, params) {
      if (params) {
        const actualParams = params.params || params;
        const qs = new URLSearchParams();
        Object.keys(actualParams).forEach(k => {
          if (actualParams[k] !== undefined && actualParams[k] !== null && actualParams[k] !== '') {
            qs.append(k, actualParams[k]);
          }
        });
        const query = qs.toString();
        if (query) url += '?' + query;
      }
      return request('GET', url);
    },
    post(url, data) {
      return request('POST', url, data);
    },
    put(url, data) {
      return request('PUT', url, data);
    },
    del(url) {
      return request('DELETE', url);
    },
    fetchCsrfToken: fetchCsrfToken
  };
})();
