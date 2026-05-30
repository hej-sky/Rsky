window.RskyCMSAdmin = window.RskyCMSAdmin || {};

(function() {
  const { config, store } = RskyCMSAdmin;

  async function request(method, url, data) {
    const fullUrl = config.apiBaseURL + url;
    const options = {
      method: method,
      headers: {
        'Content-Type': 'application/json'
      }
    };

    if (store._token) {
      options.headers['Authorization'] = 'Bearer ' + store._token;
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

      // 处理 HTTP 状态码错误
      if (!response.ok) {
        let errorData = null;
        try {
          errorData = await response.json();
        } catch (_) {
          // 响应体不是 JSON
        }

        if (errorData && (errorData.type === 'wechat_service_disabled' || errorData.type === 'wechat_config_missing')) {
          ElementPlus.ElMessageBox.alert(errorData.message || '微信公众号服务未配置', '提示', {
            confirmButtonText: '前往配置',
            callback: () => { window.location.href = 'wechat-config.html'; }
          });
          return Promise.reject(new Error(errorData.message || '请求失败'));
        }

        if (response.status === 401) {
          store.logout();
          ElementPlus.ElMessage.error('登录已过期，请重新登录');
          window.location.href = 'login.html';
          return Promise.reject(new Error('未登录'));
        }
        if (response.status === 500) {
          ElementPlus.ElMessage.error('服务器内部错误，请联系管理员');
        } else if (response.status === 404) {
          ElementPlus.ElMessage.error('接口不存在: ' + url);
        } else if (response.status === 403) {
          ElementPlus.ElMessage.error('没有权限执行此操作');
        } else {
          ElementPlus.ElMessage.error(errorData?.message || '请求失败 (' + response.status + ')');
        }
        return Promise.reject(new Error(errorData?.message || 'HTTP ' + response.status));
      }

      const res = await response.json();

      if (typeof res !== 'object' || res === null) {
        ElementPlus.ElMessage.error('服务器返回了无效的数据格式');
        return Promise.reject(new Error('服务器返回了无效的数据格式'));
      }

      if (res.code !== 200 && res.code !== 0) {
        if (res.code === 401 || res.type === 'unauthorized' || res.type === 'login_required') {
          store.logout();
          ElementPlus.ElMessage.error('登录已过期，请重新登录');
          window.location.href = 'login.html';
          return Promise.reject(new Error('未登录'));
        }
        if (res.type === 'wechat_service_disabled' || res.type === 'wechat_config_missing') {
          ElementPlus.ElMessageBox.alert(res.message || '微信公众号服务未配置', '提示', {
            confirmButtonText: '前往配置',
            callback: () => { window.location.href = 'wechat-config.html'; }
          });
          return Promise.reject(new Error(res.message || '请求失败'));
        }
        return Promise.reject(new Error(res.message || res.msg || '请求失败'));
      }

      return res;
    } catch (error) {
      if (error.name === 'AbortError') {
        ElementPlus.ElMessage.error('请求超时，请稍后重试');
        return Promise.reject(new Error('请求超时'));
      }
      // 避免重复处理已在上方处理过的 HTTP 错误
      if (!error.response) {
        ElementPlus.ElMessage.error('网络连接失败，请检查网络或服务器状态');
      }
      return Promise.reject(error);
    }
  }

  RskyCMSAdmin.request = {
    get(url, params) {
      if (params) {
        // 兼容 request.get(url, { params: {...} }) 和 request.get(url, {...}) 两种调用方式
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
    }
  };
})();
