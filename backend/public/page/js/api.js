(function () {
  var baseURL = RskyCMS.config.apiBaseURL;

  function buildURL(url, params) {
    var fullURL = baseURL + url;
    if (params) {
      var qs = Object.keys(params)
        .filter(function (k) { return params[k] !== undefined && params[k] !== null && params[k] !== ''; })
        .map(function (k) { return encodeURIComponent(k) + '=' + encodeURIComponent(params[k]); })
        .join('&');
      if (qs) fullURL += (url.indexOf('?') !== -1 ? '&' : '?') + qs;
    }
    return fullURL;
  }

  function request(method, url, data, params) {
    var fullURL = method === 'GET' ? buildURL(url, data || params) : buildURL(url, params);
    var opts = {
      method: method,
      headers: { 'Content-Type': 'application/json' }
    };

    var token = localStorage.getItem('user_token');
    if (token) opts.headers['Authorization'] = 'Bearer ' + token;

    if (method !== 'GET' && data) opts.body = JSON.stringify(data);

    var timeoutPromise = new Promise(function (_, reject) {
      setTimeout(function () { reject(new Error('请求超时')); }, 10000);
    });

    return Promise.race([fetch(fullURL, opts), timeoutPromise])
      .then(function (response) {
        if (!response.ok) {
          var status = response.status;
          if (status === 403) { var e = new Error('Forbidden'); e.status = 403; return Promise.reject(e); }
          return response.json().then(function (d) {
            var msg = d.message || '请求失败';
            ElementPlus.ElMessage.error(msg);
            var e = new Error(msg); e.status = status; return Promise.reject(e);
          }).catch(function () { ElementPlus.ElMessage.error('网络错误'); return Promise.reject(new Error('网络错误')); });
        }
        return response.json();
      })
      .then(function (res) {
        if (res.code !== 200 && res.code !== 0) { ElementPlus.ElMessage.error(res.message || '请求失败'); return Promise.reject(new Error(res.message || '请求失败')); }
        return res;
      });
  }

  RskyCMS.api = {
    get: function (url, params) { return request('GET', url, null, params); },
    post: function (url, data) { return request('POST', url, data); },
    // 扩展 put / del 方法（向后兼容，新增页面使用）
    put: function (url, data) { return request('PUT', url, data); },
    del: function (url) { return request('DELETE', url); }
  };
})();
