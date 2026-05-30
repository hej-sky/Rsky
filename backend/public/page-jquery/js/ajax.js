window.RskyCMS = window.RskyCMS || {};

(function($) {
  var config = RskyCMS.config;

  function getToken() {
    return localStorage.getItem(config.tokenKey) || '';
  }

  function setToken(token) {
    localStorage.setItem(config.tokenKey, token);
  }

  function clearToken() {
    localStorage.removeItem(config.tokenKey);
  }

  function isLoggedIn() {
    return !!getToken();
  }

  function showMessage(message, type) {
    var typeClass = type || 'info';
    var iconMap = {
      success: '✓',
      danger: '✕',
      warning: '!',
      info: 'ℹ'
    };
    var icon = iconMap[typeClass] || iconMap.info;
    var html = '<div class="rsky-toast alert-' + typeClass + '">' +
      '<span class="toast-icon">' + icon + '</span>' +
      '<span class="toast-msg">' + message + '</span>' +
      '</div>';
    var $toast = $(html);
    $('body').append($toast);
    setTimeout(function() {
      $toast.addClass('fade-out');
      setTimeout(function() { $toast.remove(); }, 300);
    }, 3000);
  }

  function request(method, url, data, params) {
    var deferred = $.Deferred();
    var fullUrl = config.apiBaseURL + url;
    var token = getToken();

    if (params) {
      var qs = $.param(params);
      if (qs) fullUrl += '?' + qs;
    }

    var options = {
      url: fullUrl,
      type: method,
      contentType: 'application/json',
      dataType: 'json',
      timeout: config.timeout,
      headers: {}
    };

    if (token) {
      options.headers['Authorization'] = 'Bearer ' + token;
    }

    if (data && (method === 'POST' || method === 'PUT')) {
      options.data = JSON.stringify(data);
    }

    $.ajax(options)
      .done(function(res) {
        if (res.code !== 200 && res.code !== 0) {
          showMessage(res.message || res.msg || '请求失败', 'danger');
          deferred.reject(new Error(res.message || '请求失败'));
          return;
        }
        deferred.resolve(res);
      })
      .fail(function(xhr) {
        if (xhr.status === 403) {
          deferred.reject(new Error('403'));
          return;
        }
        if (xhr.status === 401) {
          clearToken();
          localStorage.removeItem(config.userInfoKey);
          showMessage('登录已过期，请重新登录', 'warning');
          setTimeout(function() {
            window.location.href = 'login.html';
          }, 1500);
          deferred.reject(new Error('未登录'));
          return;
        }
        var msg = '网络错误';
        if (xhr.status === 404) msg = '请求的资源不存在';
        else if (xhr.status === 500) msg = '服务器内部错误';
        else if (xhr.statusText === 'timeout') msg = '请求超时';
        showMessage(msg, 'danger');
        deferred.reject(new Error(msg));
      });

    return deferred.promise();
  }

  RskyCMS.ajax = {
    get: function(url, params) {
      return request('GET', url, null, params);
    },
    post: function(url, data) {
      return request('POST', url, data);
    },
    put: function(url, data) {
      return request('PUT', url, data);
    },
    del: function(url) {
      return request('DELETE', url);
    },
    getToken: getToken,
    setToken: setToken,
    clearToken: clearToken,
    isLoggedIn: isLoggedIn,
    showMessage: showMessage
  };
})(jQuery);
