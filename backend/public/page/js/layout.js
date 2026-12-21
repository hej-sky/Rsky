RskyCMS.layout = (function () {
  function getNavUrl(item) {
    if (item.type === 2) return item.pclink || '#';
    if (item.type === 1) return 'page-detail.html?slug=' + (item.slug || item.pagedir || item.catid);
    return 'content-list.html?catid=' + item.catid;
  }

  function getNavTargetAttr(item) {
    return item.target === 1 ? ' target="_blank" rel="noopener"' : '';
  }

  function isCurrentPage(page) {
    if (typeof window === 'undefined') return false;
    var pathname = window.location.pathname;
    var filename = pathname.substring(pathname.lastIndexOf('/') + 1);
    return filename === page || (page === 'index.html' && (filename === '' || filename === 'index.html'));
  }

  function hasChildren(item) {
    return item.children && item.children.length > 0;
  }

  function buildDropdownMenu(items, level) {
    if (!items || items.length === 0 || level > 2) return '';
    var html = '';
    for (var i = 0; i < items.length; i++) {
      var item = items[i];
      var child = hasChildren(item);
      var link = getNavUrl(item);
      var target = getNavTargetAttr(item);
      if (child && level < 2) {
        html += '<el-dropdown trigger="hover" placement="right-start" class="rsky-sub-dropdown">';
        html += '<span class="rsky-dropdown-item rsky-has-child">' + item.catname + ' <span class="rsky-arrow-right">›</span></span>';
        html += '<template #dropdown><el-dropdown-menu class="rsky-sub-menu">';
        html += buildDropdownMenu(item.children, level + 1);
        html += '</el-dropdown-menu></template></el-dropdown>';
      } else {
        html += '<el-dropdown-item>';
        html += '<a href="' + link + '"' + target + ' class="rsky-dropdown-link">' + item.catname + '</a>';
        html += '</el-dropdown-item>';
      }
    }
    return html;
  }

  function buildLevel1Nav(items) {
    if (!items || items.length === 0) return '';
    var html = '';
    for (var i = 0; i < items.length; i++) {
      var item = items[i];
      var child = hasChildren(item);
      var link = getNavUrl(item);
      var target = getNavTargetAttr(item);
      var active = isCurrentPage(link) ? ' rsky-nav-active' : '';
      if (child) {
        html += '<el-dropdown trigger="hover" class="rsky-dropdown-wrap">';
        html += '<span class="rsky-nav-dropdown-link">' + item.catname + ' <el-icon><arrow-down /></el-icon></span>';
        html += '<template #dropdown><el-dropdown-menu class="rsky-main-dropdown">';
        html += buildDropdownMenu(item.children, 1);
        html += '</el-dropdown-menu></template></el-dropdown>';
      } else {
        html += '<a href="' + link + '"' + target + ' class="rsky-nav-link' + active + '">' + item.catname + '</a>';
      }
    }
    return html;
  }

  return {
    getNavUrl: getNavUrl,
    getNavTargetAttr: getNavTargetAttr,
    isCurrentPage: isCurrentPage,
    buildLevel1Nav: buildLevel1Nav,

    HeaderComponent: {
      name: 'RskyHeader',
      template: '\
<header class="rsky-header">\
  <div class="rsky-header-content">\
    <div class="rsky-header-left">\
      <a href="index.html" class="rsky-logo"><img src="/logo.svg" alt="logo" class="rsky-logo-img" />{{ siteName }}</a>\
      <span class="rsky-mobile-toggle" @click="mobileOpen = !mobileOpen">\
        <el-icon v-if="!mobileOpen"><expand /></el-icon>\
        <el-icon v-else><close /></el-icon>\
      </span>\
    </div>\
    <nav class="rsky-nav" :class="{ \'rsky-nav-mobile-open\': mobileOpen }">\
      <a href="index.html" class="rsky-nav-link" :class="{ \'rsky-nav-active\': isCurrentPage(\'index.html\') }">首页</a>\
      <span v-html="navHtml"></span>\
      <div class="rsky-nav-right">\
        <span v-if="isLoggedIn">\
          <a href="user-center.html" class="rsky-nav-link" :class="{ \'rsky-nav-active\': isCurrentPage(\'user-center.html\') }">用户中心</a>\
          <span class="rsky-nav-link rsky-nav-logout" @click="handleLogout">退出</span>\
        </span>\
        <span v-else>\
          <a href="login.html" class="rsky-nav-link" :class="{ \'rsky-nav-active\': isCurrentPage(\'login.html\') }">登录</a>\
          <a href="register.html" class="rsky-nav-link" :class="{ \'rsky-nav-active\': isCurrentPage(\'register.html\') }">注册</a>\
        </span>\
      </div>\
    </nav>\
  </div>\
</header>',
      props: {
        siteName: { type: String, default: 'RskyCMS' },
        navTree: { type: Array, default: function () { return []; } },
        isLoggedIn: { type: Boolean, default: false }
      },
      setup: function (props) {
        var mobileOpen = false;
        var navHtml = buildLevel1Nav(props.navTree);

        function handleLogout() {
          RskyCMS.store.logout();
          ElementPlus.ElMessage.success('已退出登录');
          window.location.href = 'index.html';
        }

        return {
          mobileOpen: mobileOpen,
          navHtml: navHtml,
          isCurrentPage: isCurrentPage,
          handleLogout: handleLogout
        };
      },
      watch: {
        navTree: {
          handler: function (val) {
            this.navHtml = buildLevel1Nav(val);
          },
          deep: true
        }
      }
    },

    FooterComponent: {
      name: 'RskyFooter',
      template: '\
<footer class="rsky-footer">\
  <p>&copy; {{ currentYear }} {{ siteName }}. {{ siteCopyright }}</p>\
</footer>',
      props: {
        siteName: { type: String, default: 'RskyCMS' },
        siteCopyright: { type: String, default: '' }
      },
      setup: function () {
        return { currentYear: new Date().getFullYear() };
      }
    },

    loadConfig: function () {
      return RskyCMS.api.get('/config/list', { group: 'cms' }).then(function (res) {
        var configs = res.data || [];
        var result = { siteName: 'RskyCMS', siteCopyright: '', siteDescription: '' };
        configs.forEach(function (item) {
          if (item.key === 'site_name') result.siteName = item.value || 'RskyCMS';
          if (item.key === 'site_copyright') result.siteCopyright = item.value || '';
          if (item.key === 'site_description') result.siteDescription = item.value || '';
        });
        return result;
      }).catch(function () { return { siteName: 'RskyCMS', siteCopyright: '', siteDescription: '' }; });
    },

    loadNavTree: function () {
      return RskyCMS.api.get('/nav/tree').then(function (res) { return res.data || []; }).catch(function () { return []; });
    }
  };
})();
