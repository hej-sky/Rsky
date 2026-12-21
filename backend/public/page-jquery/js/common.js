window.RskyCMS = window.RskyCMS || {};

(function($) {
  var ajax = RskyCMS.ajax;
  var config = RskyCMS.config;

  RskyCMS.common = {
    getUserInfo: function() {
      var info = localStorage.getItem(config.userInfoKey);
      if (info) {
        try { return JSON.parse(info); } catch (e) { return null; }
      }
      return null;
    },

    setUserInfo: function(info) {
      localStorage.setItem(config.userInfoKey, JSON.stringify(info));
    },

    getWechatUserInfo: function() {
      var info = localStorage.getItem(config.wechatUserInfoKey);
      if (info) {
        try { return JSON.parse(info); } catch (e) { return null; }
      }
      return null;
    },

    setWechatUserInfo: function(info) {
      localStorage.setItem(config.wechatUserInfoKey, JSON.stringify(info));
    },

    logout: function() {
      ajax.clearToken();
      localStorage.removeItem(config.userInfoKey);
      localStorage.removeItem(config.wechatUserInfoKey);
      window.location.href = 'login.html';
    },

    formatTime: function(timestamp) {
      if (!timestamp) return '';
      if (typeof timestamp === 'number') {
        return new Date(timestamp * 1000).toLocaleDateString();
      }
      return timestamp;
    },

    formatDateTime: function(dateStr) {
      if (!dateStr) return '-';
      var date = new Date(dateStr);
      var y = date.getFullYear();
      var m = ('0' + (date.getMonth() + 1)).slice(-2);
      var d = ('0' + date.getDate()).slice(-2);
      var h = ('0' + date.getHours()).slice(-2);
      var min = ('0' + date.getMinutes()).slice(-2);
      var s = ('0' + date.getSeconds()).slice(-2);
      return y + '-' + m + '-' + d + ' ' + h + ':' + min + ':' + s;
    },

    renderPagination: function(container, pagination, callback) {
      var totalPages = Math.ceil(pagination.total / pagination.pageSize);
      if (totalPages <= 1) { container.html(''); return; }

      var html = '<nav><ul class="pagination justify-content-center">';
      html += '<li class="page-item' + (pagination.page <= 1 ? ' disabled' : '') + '">' +
        '<a class="page-link" href="#" data-page="' + (pagination.page - 1) + '">上一页</a></li>';

      var start = Math.max(1, pagination.page - 2);
      var end = Math.min(totalPages, pagination.page + 2);

      if (start > 1) {
        html += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
        if (start > 2) html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
      }

      for (var i = start; i <= end; i++) {
        html += '<li class="page-item' + (i === pagination.page ? ' active' : '') + '">' +
          '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a></li>';
      }

      if (end < totalPages) {
        if (end < totalPages - 1) html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        html += '<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>';
      }

      html += '<li class="page-item' + (pagination.page >= totalPages ? ' disabled' : '') + '">' +
        '<a class="page-link" href="#" data-page="' + (pagination.page + 1) + '">下一页</a></li>';
      html += '</ul></nav>';

      container.html(html);
      container.find('.page-link').on('click', function(e) {
        e.preventDefault();
        var page = parseInt($(this).data('page'));
        if (page && page > 0 && page <= totalPages) callback(page);
      });
    },

    loadSiteConfig: function(callback) {
      ajax.get('/config/list', { group: 'cms' })
        .done(function(res) {
          var configs = res.data || [];
          var siteConfig = { siteName: 'RskyCMS', siteDescription: '', siteCopyright: '' };
          configs.forEach(function(item) {
            if (item.key === 'site_name') siteConfig.siteName = item.value || 'RskyCMS';
            if (item.key === 'site_description') siteConfig.siteDescription = item.value || '';
            if (item.key === 'site_copyright') siteConfig.siteCopyright = item.value || '';
          });
          if (callback) callback(siteConfig);
        })
        .fail(function() {
          if (callback) callback({ siteName: 'RskyCMS', siteDescription: '', siteCopyright: '' });
        });
    },

    renderHeader: function(container, siteName, activeNav) {
      var self = this;
      var loggedIn = ajax.isLoggedIn();

      ajax.get('/nav/tree')
        .done(function(res) {
          var navTree = res.data || [];
          self.buildHeaderHtml(container, siteName, activeNav, loggedIn, navTree);
        })
        .fail(function() {
          self.buildHeaderHtml(container, siteName, activeNav, loggedIn, []);
        });
    },

    getNavUrl: function(item) {
      if (item.type === 2) return item.pclink || '#';
      if (item.type === 1) return 'page-detail.html?slug=' + (item.slug || item.pagedir || item.catid);
      return 'content-list.html?catid=' + item.catid;
    },

    getNavTargetAttr: function(item) {
      return item.target === 1 ? ' target="_blank" rel="noopener"' : '';
    },

    buildNavHtml: function(items, level) {
      var self = this;
      if (!items || items.length === 0 || level > 3) return '';
      var html = '';
      for (var i = 0; i < items.length; i++) {
        var item = items[i];
        var hasChild = item.children && item.children.length > 0;
        var link = self.getNavUrl(item);
        var target = self.getNavTargetAttr(item);
        if (hasChild && level < 3) {
          html += '<div class="nav-dropdown">';
          html += '<a href="javascript:void(0)" class="dropdown-toggle">' + item.catname + ' <span class="arrow-down">▾</span></a>';
          html += '<div class="dropdown-menu">';
          html += self.buildNavHtml(item.children, level + 1);
          html += '</div></div>';
        } else {
          html += '<a href="' + link + '"' + target + '>' + item.catname + '</a>';
        }
      }
      return html;
    },

    buildHeaderHtml: function(container, siteName, activeNav, loggedIn, navTree) {
      var html = '<div class="header-content">';
      html += '<div class="header-left">';
      html += '<h1 class="logo" onclick="location.href=\'index.html\'"><img src="/logo.svg" alt="logo" class="logo-img" />' + siteName + '</h1>';
      html += '<span class="mobile-toggle" id="mobileMenuToggle">☰</span>';
      html += '</div>';
      html += '<nav class="nav" id="mainNav">';
      html += '<a href="index.html" class="' + (activeNav === 'home' ? ' active' : '') + '">首页</a>';
      html += this.buildNavHtml(navTree, 1);

      if (loggedIn) {
        html += '<div class="nav-right">';
        html += '<a href="user.html" class="' + (activeNav === 'user' ? 'active' : '') + '">用户中心</a>';
        html += '<span class="nav-user" id="logoutBtn">退出</span>';
        html += '</div></nav></div>';
      } else {
        html += '<div class="nav-right">';
        html += '<a href="login.html">登录</a>';
        html += '<a href="register.html">注册</a>';
        html += '</div></nav></div>';
      }

      container.html(html);

      container.find('#logoutBtn').on('click', function() {
        if (confirm('确定要退出登录吗？')) {
          RskyCMS.common.logout();
        }
      });

      container.find('#mobileMenuToggle').on('click', function() {
        $('#mainNav').toggleClass('nav-mobile-open');
        $(this).toggleClass('active');
      });

      container.find('.nav-dropdown').on('mouseenter', function() {
        if ($(window).width() > 768) {
          $(this).children('.dropdown-menu').stop(true, true).slideDown(200);
        }
      }).on('mouseleave', function() {
        if ($(window).width() > 768) {
          $(this).children('.dropdown-menu').stop(true, true).slideUp(200);
        }
      });

      container.find('.nav-dropdown > .dropdown-toggle').on('click', function(e) {
        if ($(window).width() <= 768) {
          e.preventDefault();
          $(this).parent().toggleClass('dropdown-open');
          $(this).siblings('.dropdown-menu').slideToggle(200);
        }
      });
    },

    renderFooter: function(container, siteName, copyright) {
      var year = new Date().getFullYear();
      container.html('<p>&copy; ' + year + ' ' + siteName + '. ' + (copyright || '') + '</p>');
    },

    getQueryParam: function(name) {
      var params = new URLSearchParams(window.location.search);
      return params.get(name);
    },

    showLoading: function(container) {
      container.html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">加载中...</p></div>');
    },

    showEmpty: function(container, message) {
      container.html('<div class="empty-state"><div class="empty-icon">📭</div><p>' + (message || '暂无数据') + '</p></div>');
    },

    showError: function(container, message) {
      container.html('<div class="alert alert-danger" role="alert">' + (message || '加载失败') + '</div>');
    }
  };
})(jQuery);
