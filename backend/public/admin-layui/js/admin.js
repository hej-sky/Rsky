window.RskyCMSAdmin = window.RskyCMSAdmin || {};

RskyCMSAdmin.PATH_FILE_MAP = {
  '/dashboard': 'views/dashboard.html',
  '/admin/list': 'views/admin-list.html',
  '/admin/profile': 'views/admin-profile.html',
  '/role/list': 'views/role-list.html',
  '/menu/list': 'views/menu-list.html',
  '/config/list': 'views/config-list.html',
  '/module/list': 'views/module-list.html',
  '/page/list': 'views/page-list.html',
  '/module/page/list': 'views/page-list.html',   // 菜单路径别名
  '/category/list': 'views/category-list.html',
  '/nav/list': 'views/nav-list.html',
  '/content/list': 'views/content-list.html',
  '/module/content/list': 'views/content-list.html', // 菜单路径别名
  '/user/list': 'views/user-list.html',
  '/system/user': 'views/user-list.html',       // 菜单路径别名
  '/operation-log/list': 'views/operation-log.html', // 操作日志
  '/module/advert/position/list': 'views/advert-position-list.html',
  '/module/advert/list': 'views/advert-list.html',
  '/module/advert/config': 'views/advert-config.html',
  '/module/friendlink/category/list': 'views/friendlink-category-list.html',
  '/module/friendlink/list': 'views/friendlink-list.html',
  '/module/friendlink/config': 'views/friendlink-config.html',
  '/module/guestbook/list': 'views/guestbook-list.html',
  '/module/guestbook/config': 'views/guestbook-config.html',
  '/module/feedback/list': 'views/feedback-list.html',
  '/module/feedback/add': 'views/feedback-add.html',
  '/module/feedback/questionnaire': 'views/feedback-questionnaire.html',
  '/module/feedback/config': 'views/feedback-config.html',
  '/module/tag/list': 'views/tag-list.html',
  '/module/wechat/config': 'views/wechat-config.html',
  '/module/wechat/config-base': 'views/wechat-config-base.html',
  '/module/wechat/auto-reply': 'views/wechat-auto-reply-list.html',
  '/module/wechat/users': 'views/wechat-user-list.html',
  '/module/wechat/mass-send': 'views/wechat-mass-send-list.html',
  '/module/wechat/groups': 'views/wechat-group-list.html',
  '/module/wechat/diagnostics': 'views/wechat-diagnostics.html',
  '/module/wechat/menu': 'views/wechat-menu.html',
  '/module/wechat/messages': 'views/wechat-message-list.html',
  '/module/wechat/scenes': 'views/wechat-scene-list.html',
  '/module/wechat/material': 'views/wechat-material-list.html',
  '/module/wechat/tags': 'views/wechat-tags.html',       // 微信标签管理
  '/module/wechat/stats': 'views/wechat-stats.html',     // 微信数据统计
  '/module/wechat/drafts': 'views/wechat-drafts.html',   // 微信草稿箱
  '/module/wechat/publishes': 'views/wechat-publishes.html', // 微信发布记录
  '/module/wechat/template': 'views/wechat-template.html',   // 微信模板消息
  '/module/wechat/custom': 'views/wechat-custom.html',       // 微信客服消息
  '/module/wechat/helper': 'views/wechat-helper.html',       // 微信助手
  // --- 新增模块页面映射 ---
  '/module/content/config': 'views/content-config.html',               // 内容模块配置
  '/module/content/category/list': 'views/content-category-list.html', // 内容分类管理
  '/module/content/api-rules': 'views/content-api-rules.html',         // API输出规则列表
  '/module/content/api-rules/form': 'views/content-api-rule-form.html',// API输出规则表单
  '/module/page/config': 'views/page-config.html',                     // 单页模块配置
  '/module/tag/config': 'views/tag-config.html',                       // 标签模块配置
  '/module/codegen/list': 'views/codegen-list.html',                   // 代码生成器列表
  '/module/codegen/add': 'views/codegen-add.html',                     // 代码生成器添加/编辑
  '/module/customapi/list': 'views/customapi-list.html',               // 万能API规则列表
  '/module/customapi/form': 'views/customapi-form.html',               // 万能API规则表单
  '/module/user/groups': 'views/user-group-list.html',                  // 会员组管理
  '/module/user/group/list': 'views/user-group-list.html',              // 菜单数据库路径别名
  // --- 订单模块 ---
  '/module/order/product/list': 'views/order-product-list.html',
  '/module/order/list': 'views/order-list.html',
  '/module/order/payment/config': 'views/order-payment-config.html',
  // --- 小程序模块 ---
  '/module/miniapp/config': 'views/miniapp-config.html',
  '/module/miniapp/page/list': 'views/miniapp-page-list.html',
  '/module/miniapp/pages': 'views/miniapp-page-list.html',  // 菜单路径别名
  // --- 治理模块 ---
  '/module/governance/standard/list': 'views/governance-standard-list.html',
  '/module/governance/defect/list': 'views/governance-defect-list.html',
  '/module/governance/vulnerability/list': 'views/governance-vulnerability-list.html',
  '/module/governance/delivery/list': 'views/governance-delivery-list.html',
  '/module/governance/quality-gate': 'views/governance-quality-gate.html',   // 质量门禁（交付报告页跳转进入）
  '/module/governance/report/list': 'views/governance-delivery-list.html'     // 质量门禁页「查看历史报告」与 /admin/ 路由别名
};

RskyCMSAdmin.BREADCRUMB_MAP = {
  'views/dashboard.html': ['首页'],
  'views/admin-list.html': ['系统管理', '管理员管理'],
  'views/admin-profile.html': ['系统管理', '管理员资料'],
  'views/role-list.html': ['权限管理', '角色管理'],
  'views/menu-list.html': ['权限管理', '菜单管理'],
  'views/config-list.html': ['系统管理', '系统配置'],
  'views/module-list.html': ['系统管理', '模块管理'],
  'views/page-list.html': ['内容管理', '单页面管理'],
  'views/category-list.html': ['内容管理', '分类管理'],
  'views/nav-list.html': ['内容管理', '前台栏目管理'],
  'views/content-list.html': ['内容管理', '内容列表'],
  'views/user-list.html': ['用户管理', '用户列表'],
  'views/advert-position-list.html': ['模块', '广告', '广告位管理'],
  'views/advert-list.html': ['模块', '广告', '广告管理'],
  'views/friendlink-category-list.html': ['模块', '友情链接', '分类管理'],
  'views/friendlink-list.html': ['模块', '友情链接', '友情链接'],
  'views/guestbook-list.html': ['模块', '留言管理'],
  'views/feedback-list.html': ['模块', '信息反馈', '列表'],
  'views/feedback-add.html': ['模块', '信息反馈', '添加'],
  'views/feedback-questionnaire.html': ['模块', '信息反馈', '问卷查看'],
  'views/feedback-config.html': ['模块', '信息反馈', '模块配置'],
  'views/tag-list.html': ['模块', '标签管理', '标签列表'],
  'views/wechat-config.html': ['模块', '微信管理', '微信配置'],
  'views/wechat-config-base.html': ['模块', '微信管理', '微信基础配置'],
  'views/wechat-auto-reply-list.html': ['模块', '微信管理', '自动回复'],
  'views/wechat-user-list.html': ['模块', '微信管理', '微信用户'],
  'views/wechat-mass-send-list.html': ['模块', '微信管理', '群发记录'],
  'views/wechat-group-list.html': ['模块', '微信管理', '微信群组'],
  'views/wechat-diagnostics.html': ['模块', '微信管理', '诊断工具'],
  'views/wechat-menu.html': ['模块', '微信管理', '微信菜单'],
  'views/wechat-message-list.html': ['模块', '微信管理', '微信消息'],
  'views/wechat-scene-list.html': ['模块', '微信管理', '场景二维码'],
  'views/wechat-material-list.html': ['模块', '微信管理', '素材管理'],
  'views/wechat-tags.html': ['模块', '微信管理', '标签管理'],
  'views/wechat-stats.html': ['模块', '微信管理', '数据统计'],
  'views/wechat-drafts.html': ['模块', '微信管理', '草稿箱'],
  'views/wechat-publishes.html': ['模块', '微信管理', '发布记录'],
  'views/wechat-template.html': ['模块', '微信管理', '模板消息'],
  'views/wechat-custom.html': ['模块', '微信管理', '客服消息'],
  'views/wechat-helper.html': ['模块', '微信管理', '微信助手'],
  'views/operation-log.html': ['系统管理', '操作日志'],
  'views/friendlink-config.html': ['模块', '友情链接', '模块配置'],
  'views/guestbook-config.html': ['模块', '留言管理', '模块配置'],
  'views/advert-config.html': ['模块', '广告', '模块配置'],
  // --- 新增模块面包屑映射 ---
  'views/content-config.html': ['模块', '内容管理', '模块配置'],
  'views/content-category-list.html': ['模块', '内容管理', '分类管理'],
  'views/content-api-rules.html': ['模块', '内容管理', 'API输出规则'],
  'views/content-api-rule-form.html': ['模块', '内容管理', 'API输出规则表单'],
  'views/page-config.html': ['模块', '单页管理', '模块配置'],
  'views/tag-config.html': ['模块', '标签管理', '模块配置'],
  'views/codegen-list.html': ['模块', '代码生成器', '列表'],
  'views/codegen-add.html': ['模块', '代码生成器', '添加/编辑'],
  'views/customapi-list.html': ['模块', '万能API', '接口列表'],
  'views/customapi-form.html': ['模块', '万能API', '接口表单'],
  'views/user-group-list.html': ['用户管理', '会员组管理'],
  // --- 订单模块 ---
  'views/order-product-list.html': ['模块', '订单管理', '商品管理'],
  'views/order-list.html': ['模块', '订单管理', '订单列表'],
  'views/order-payment-config.html': ['模块', '订单管理', '支付配置'],
  // --- 小程序模块 ---
  'views/miniapp-config.html': ['模块', '小程序管理', '小程序配置'],
  'views/miniapp-page-list.html': ['模块', '小程序管理', '页面管理'],
  // --- 治理模块 ---
  'views/governance-standard-list.html': ['模块', '规范治理', '规范标准'],
  'views/governance-defect-list.html': ['模块', '规范治理', '缺陷清单'],
  'views/governance-vulnerability-list.html': ['模块', '规范治理', '漏洞清单'],
  'views/governance-delivery-list.html': ['模块', '规范治理', '交付报告'],
  'views/governance-quality-gate.html': ['模块', '规范治理', '质量门禁']
};

layui.define(['element', 'layer'], function(exports) {
  const element = layui.element;
  const layer = layui.layer;
  const $ = layui.$;
  const { store, request, PATH_FILE_MAP, BREADCRUMB_MAP } = RskyCMSAdmin;

  const admin = {
    tabs: [],
    activeTabId: null,
    menuList: [],

    async fetchMenuTree() {
      const cached = sessionStorage.getItem('admin_menu_tree');
      if (cached) {
        try {
          return JSON.parse(cached);
        } catch (e) {
          console.error('菜单缓存解析失败', e);
        }
      }

      const res = await request.get('/menu/tree');
      const menuList = res.data || [];
      sessionStorage.setItem('admin_menu_tree', JSON.stringify(menuList));
      return menuList;
    },

    renderMenu(menuList) {
      this.menuList = menuList;
      const $menu = $('#sideMenu');
      let html = '';

      /* Element Plus 图标名 → layui 字体图标映射
       * 菜单数据里的 icon 存的是 Vue 版(admin)使用的 Element Plus 图标名，
       * layui 版无法直接渲染，需映射为 layui-icon-*；未命中的用通用图标兜底 */
      const EP_ICON_MAP = {
        House: 'layui-icon-home',
        HomeFilled: 'layui-icon-home',
        Setting: 'layui-icon-set',
        SetUp: 'layui-icon-set',
        Tools: 'layui-icon-set',
        User: 'layui-icon-user',
        UserFilled: 'layui-icon-username',
        Avatar: 'layui-icon-username',
        Grid: 'layui-icon-app',
        Menu: 'layui-icon-align-left',
        Navigation: 'layui-icon-location',
        Location: 'layui-icon-location',
        Guide: 'layui-icon-location',
        Document: 'layui-icon-file',
        Files: 'layui-icon-file',
        Folder: 'layui-icon-template-1',
        FolderOpened: 'layui-icon-template-1',
        Collection: 'layui-icon-template-1',
        Notebook: 'layui-icon-read',
        Picture: 'layui-icon-picture',
        PictureFilled: 'layui-icon-picture',
        Camera: 'layui-icon-camera',
        ChatDotRound: 'layui-icon-dialogue',
        ChatDotSquare: 'layui-icon-dialogue',
        ChatLineRound: 'layui-icon-dialogue',
        Message: 'layui-icon-email',
        Bell: 'layui-icon-notice',
        Star: 'layui-icon-rate',
        StarFilled: 'layui-icon-rate-solid',
        Link: 'layui-icon-link',
        Connection: 'layui-icon-link',
        Share: 'layui-icon-share',
        Goods: 'layui-icon-gift',
        ShoppingCart: 'layui-icon-cart-simple',
        ShoppingBag: 'layui-icon-cart',
        Money: 'layui-icon-rmb',
        Wallet: 'layui-icon-rmb',
        CreditCard: 'layui-icon-rmb',
        DataAnalysis: 'layui-icon-chart',
        TrendCharts: 'layui-icon-chart',
        PieChart: 'layui-icon-chart',
        Histogram: 'layui-icon-chart',
        Monitor: 'layui-icon-console',
        Cpu: 'layui-icon-console',
        Smartphone: 'layui-icon-cellphone',
        Iphone: 'layui-icon-cellphone',
        Mobile: 'layui-icon-cellphone',
        Brush: 'layui-icon-face-smile',
        Decoration: 'layui-icon-face-smile',
        Flag: 'layui-icon-flag',
        Tag: 'layui-icon-note',
        PriceTag: 'layui-icon-note',
        Timer: 'layui-icon-time',
        Clock: 'layui-icon-time',
        Calendar: 'layui-icon-date',
        Key: 'layui-icon-password',
        Lock: 'layui-icon-password',
        Search: 'layui-icon-search',
        Edit: 'layui-icon-edit',
        Delete: 'layui-icon-delete',
        Plus: 'layui-icon-add-1',
        Refresh: 'layui-icon-refresh',
        Download: 'layui-icon-download-circle',
        Upload: 'layui-icon-upload-drag',
        Cloudy: 'layui-icon-util',
        Sunny: 'layui-icon-light',
        Moon: 'layui-icon-moon',
        View: 'layui-icon-eye',
        Component: 'layui-icon-component',
        Box: 'layui-icon-component',
        Suitcase: 'layui-icon-template-1',
        OfficeBuilding: 'layui-icon-template-1',
        School: 'layui-icon-template-1',
        List: 'layui-icon-list',
        Tickets: 'layui-icon-list',
        Sort: 'layui-icon-cols',
        Filter: 'layui-icon-component',
        AlarmClock: 'layui-icon-notice',
        WarnTriangleFilled: 'layui-icon-tips',
        QuestionFilled: 'layui-icon-help'
      };
      const resolveIcon = function(iconClass) {
        if (!iconClass) return 'layui-icon-file';
        if (iconClass.indexOf('layui-icon') === 0) return iconClass;
        return EP_ICON_MAP[iconClass] || 'layui-icon-app';
      };
      /* 供折叠态浮层等外部复用图标映射 */
      this._resolveIcon = resolveIcon;

      function buildMenu(items, level) {
        let result = '';
        items.forEach(function(item, idx) {
          const hasChildren = item.children && item.children.length > 0;
          const iconClass = resolveIcon(item.icon);
          const iconHtml = '<i class="layui-icon ' + iconClass + '"></i>';

          if (hasChildren) {
            /* data-idx：顶层分组在 menuList 中的下标，折叠态悬停浮层据此取子菜单 */
            result += '<li class="layui-nav-item"' + (level === 0 ? ' data-idx="' + idx + '"' : '') + '>';
            result += '<a href="javascript:;" data-name="' + item.name + '">' + iconHtml + '<span>' + item.name + '</span><i class="layui-icon layui-icon-right menu-arrow"></i></a>';
            result += '<dl class="layui-nav-child">';
            item.children.forEach(function(child) {
              const childHasChildren = child.children && child.children.length > 0;
              if (childHasChildren) {
                result += '<dd class="layui-nav-itemed">';
                result += '<a href="javascript:;">' + child.name + '<i class="layui-icon layui-icon-right menu-arrow"></i></a>';
                result += '<dl class="layui-nav-child">';
                child.children.forEach(function(grand) {
                  const path = grand.path || '#';
                  const file = PATH_FILE_MAP[path];
                  result += '<dd><a href="javascript:;" data-name="' + grand.name + '" data-path="' + path + '" data-url="' + (file || '') + '">' + grand.name + '</a></dd>';
                });
                result += '</dl>';
                result += '</dd>';
              } else {
                const path = child.path || '#';
                const file = PATH_FILE_MAP[path];
                result += '<dd><a href="javascript:;" data-name="' + child.name + '" data-path="' + path + '" data-url="' + (file || '') + '">' + child.name + '</a></dd>';
              }
            });
            result += '</dl>';
            result += '</li>';
          } else {
            const path = item.path || '#';
            const file = PATH_FILE_MAP[path];
            result += '<li class="layui-nav-item"><a href="javascript:;" data-name="' + item.name + '" data-path="' + path + '" data-url="' + (file || '') + '">' + iconHtml + '<span>' + item.name + '</span></a></li>';
          }
        });
        return result;
      }

      html = buildMenu(menuList, 0);
      $menu.html(html);
      element.render('nav');
    },

    openTab(title, url, id) {
      if (!id) {
        id = url;
      }

      /* 先与 DOM 实际页签同步：清掉已被删除的僵尸条目，
       * 避免快速“关→开”时去重命中已不存在的旧页签导致切换落空 */
      const $aliveTitles = $('#adminTabContent').siblings('.layui-tab-title').find('li');
      const aliveIds = [];
      $aliveTitles.each(function() {
        const lid = $(this).attr('lay-id');
        if (lid) aliveIds.push(lid);
      });
      this.tabs = this.tabs.filter(function(tab) { return aliveIds.indexOf(tab.id) > -1; });

      /* 按目标文件去重：同一页面（相同 url）只保留一个页签，
       * 避免不同入口标识（如初始首页 dashboard 与菜单路径 /dashboard、
       * 或同一页面的别名路径）重复开签 */
      const exists = this.tabs.find(function(tab) {
        return tab.url === url;
      });

      if (exists) {
        element.tabChange('adminTab', exists.id);
        this.activeTabId = exists.id;
        this.syncMenuActive(exists.id);
        this.renderBreadcrumb(exists.id);
        return;
      }

      this.tabs.push({ id: id, title: title, url: url });
      element.tabAdd('adminTab', {
        /* 页签带页面图标（首页用 home，其余用 file，对齐 cdn 页签图标） */
        title: '<i class="layui-icon ' + (url === 'views/dashboard.html' ? 'layui-icon-home' : 'layui-icon-file') + ' tab-icon"></i>' + title,
        content: '<iframe src="' + url + '" frameborder="0" class="admin-iframe" data-tab-id="' + id + '"></iframe>',
        id: id
      });
      element.tabChange('adminTab', id);
      this.activeTabId = id;
      this.syncMenuActive(id);
      this.renderBreadcrumb(id);
    },

    /**
     * 关闭页签（统一入口）
     * 首页（dashboard）为常驻页签不可关闭；关闭后自动同步侧边栏选中态与面包屑，
     * 全部关闭后回到首页仪表盘。
     */
    closeTab(id) {
      if (id === 'dashboard') {
        layer.msg('首页页签不可关闭', { icon: 0 });
        return;
      }
      element.tabDelete('adminTab', id);
    },

    /** 关闭除指定页签外的所有页签 */
    closeOthers(id) {
      const others = this.tabs.filter(function(tab) { return tab.id !== id && tab.id !== 'dashboard'; });
      others.forEach(function(tab) { element.tabDelete('adminTab', tab.id); });
      element.tabChange('adminTab', id);
      this.activeTabId = id;
      this.syncMenuActive(id);
      this.renderBreadcrumb(id);
      layer.msg('已关闭其他 ' + others.length + ' 个页签', { icon: 1 });
    },

    /** 关闭全部页签并回到首页仪表盘 */
    closeAll() {
      const closable = this.tabs.filter(function(tab) { return tab.id !== 'dashboard'; });
      closable.forEach(function(tab) { element.tabDelete('adminTab', tab.id); });
      element.tabChange('adminTab', 'dashboard');
      this.activeTabId = 'dashboard';
      this.syncMenuActive('dashboard');
      this.renderBreadcrumb('dashboard');
      layer.msg('已关闭全部页签', { icon: 1 });
    },

    /**
     * 同步侧边栏选中态
     * 移除全部 layui-this，给当前 tab 对应的菜单项（a[data-path]）加上，
     * 并展开其父级菜单组（layui-nav-itemed）。
     */
    syncMenuActive(id) {
      const $menu = $('#sideMenu');
      /* 全部重置：选中态 + 展开态（手风琴收缩，避免残留“已选中”视觉） */
      $menu.find('.layui-this').removeClass('layui-this');
      $menu.find('.layui-nav-itemed').removeClass('layui-nav-itemed');
      if (!id) return;
      /* 先按菜单路径匹配；找不到时按目标文件反查（兼容首页 dashboard
       * 与别名路径入口，如 /system/user 与 /user/list 同页） */
      let $link = $menu.find('a[data-path="' + id + '"]').first();
      if (!$link.length) {
        const file = id === 'dashboard' ? 'views/dashboard.html' : PATH_FILE_MAP[id];
        if (file) {
          $link = $menu.find('a[data-url="' + file + '"]').first();
        }
      }
      if (!$link.length) return;
      $link.closest('dd, li').addClass('layui-this');
      /* 仅展开当前页所在组 */
      $link.parents('li.layui-nav-item, dd.layui-nav-item').addClass('layui-nav-itemed');
    },

    /**
     * 渲染顶部面包屑
     * tab id（菜单 path）→ 页面文件 → BREADCRUMB_MAP 面包屑数组
     */
    renderBreadcrumb(id) {
      const $bc = $('#breadcrumb');
      if (!$bc.length) return;
      if (!id || id === 'dashboard') {
        $bc.html('<a href="javascript:;" data-goto="/dashboard">首页</a>');
        return;
      }
      const file = PATH_FILE_MAP[id];
      const trail = (file && BREADCRUMB_MAP[file]) || [this.currentTabTitle(id) || '页面'];
      let html = '<a href="javascript:;" data-goto="/dashboard">首页</a>';
      trail.forEach(function(item, index) {
        html += '<span class="admin-bc-sep">/</span>';
        if (index === trail.length - 1) {
          html += '<cite>' + item + '</cite>';
        } else {
          html += '<span>' + item + '</span>';
        }
      });
      $bc.html(html);
    },

    currentTabTitle(id) {
      const tab = this.tabs.find(function(t) { return t.id === id; });
      return tab ? tab.title : '';
    },

    /** 刷新当前激活页签的 iframe */
    refreshActiveTab() {
      const iframe = $('#adminTabContent .layui-tab-item.layui-show iframe');
      if (iframe.length) {
        try { iframe[0].contentWindow.location.reload(); } catch (e) { /* 忽略跨域 */ }
        layer.msg('已刷新', { icon: 1, time: 800 });
      }
    },

    /** 收集菜单树的所有叶子节点（用于菜单搜索） */
    collectMenuLeaves() {
      const out = [];
      const walk = (items) => (items || []).forEach(function(item) {
        if (item.children && item.children.length) {
          walk(item.children);
        } else if (item.path) {
          out.push({ name: item.name, path: item.path });
        }
      });
      walk(this.menuList);
      return out;
    },

    /** 全局菜单搜索弹层 */
    openSearch() {
      const self = this;
      const leaves = this.collectMenuLeaves();
      layer.open({
        type: 1,
        title: '搜索菜单',
        area: ['440px', '540px'],
        offset: '100px',
        content: '<div class="admin-search-panel">'
          + '<input type="text" id="adminSearchInput" class="layui-input" placeholder="输入菜单名称，如：用户管理" autocomplete="off">'
          + '<div id="adminSearchList" class="admin-search-list"></div>'
          + '</div>',
        success: function(layero) {
          const $input = layero.find('#adminSearchInput');
          const $list = layero.find('#adminSearchList');
          const render = function(kw) {
            const q = (kw || '').trim().toLowerCase();
            const hits = leaves.filter(function(l) { return !q || l.name.toLowerCase().indexOf(q) > -1; });
            if (!hits.length) {
              $list.html('<div class="admin-search-empty">无匹配菜单</div>');
              return;
            }
            $list.html(hits.slice(0, 60).map(function(h) {
              const file = PATH_FILE_MAP[h.path] || '';
              return '<div class="admin-search-item" data-path="' + h.path + '" data-url="' + file + '" data-name="' + h.name + '">'
                + '<i class="layui-icon layui-icon-right"></i>' + h.name + '</div>';
            }).join(''));
          };
          render('');
          $input.on('input', function() { render(this.value); });
          $list.on('click', '.admin-search-item', function() {
            const url = $(this).data('url');
            if (url) {
              self.openTab($(this).data('name'), url, $(this).data('path'));
              layer.closeAll();
            }
          });
          setTimeout(function() { $input.focus(); }, 100);
        }
      });
    },

    /** 全屏切换 */
    toggleFullscreen() {
      const doc = document.documentElement;
      if (document.fullscreenElement) {
        document.exitFullscreen && document.exitFullscreen();
      } else {
        (doc.requestFullscreen || doc.webkitRequestFullscreen || function() {}).call(doc);
      }
    },

    /** 菜单图标解析（复用 renderMenu 里的 Element Plus → layui 映射） */
    resolveMenuIcon(iconClass) {
      return this._resolveIcon ? this._resolveIcon(iconClass) : 'layui-icon-app';
    },

    /** 设置侧边栏折叠态（统一入口：toggle 按钮 / 偏好设置开关 / 折叠态点击分组） */
    setSidebarShrink(on) {
      $('body').toggleClass('layui-side-shrink', !!on);
      localStorage.setItem('admin_sidebar_shrink', on ? 'true' : 'false');
      this.hideMenuFlyout(true);
    },

    /* ================= 折叠态悬停子菜单（flyout） =================
     * 侧栏折叠成 60px 后子菜单不内联展示（layui-nav-child 被隐藏），
     * 悬停分组图标时在侧栏右侧弹出子菜单浮层（挂 body 层，避开侧栏 overflow 裁剪）。
     * 定位规则同 admin-cdn：
     *   1. 默认浮层顶部与分组对齐（往下展开）；
     *   2. 底部空间不够时改为底部与视口底部对齐（向上展开，不靠滚动条）；
     *   3. 浮层比视口还高时贴顶并限制最大高度内部滚动。 */
    collectFlyoutItems(children, depth) {
      const self = this;
      let out = [];
      (children || []).forEach(function(node) {
        if (node.children && node.children.length > 0) {
          out.push({ type: 'label', name: node.name, depth: depth });
          out = out.concat(self.collectFlyoutItems(node.children, depth + 1));
        } else {
          const path = node.path || '';
          out.push({
            type: 'item', name: node.name, path: path,
            url: PATH_FILE_MAP[path] || '', icon: node.icon || '', depth: depth
          });
        }
      });
      return out;
    },

    ensureMenuFlyout() {
      if (this._$flyout) return this._$flyout;
      const self = this;
      const $fly = $('<div class="menu-flyout" id="menuFlyout"></div>').appendTo(document.body);
      $fly.on('mouseenter', function() { clearTimeout(self._flyoutHideTimer); });
      $fly.on('mouseleave', function() { self.hideMenuFlyout(); });
      $fly.on('click', '.menu-flyout-item', function() {
        const $it = $(this);
        const url = $it.attr('data-url');
        const path = $it.attr('data-path');
        const name = $it.attr('data-name');
        self.hideMenuFlyout(true);
        if (url) self.openTab(name, url, path);
      });
      this._$flyout = $fly;
      return $fly;
    },

    showMenuFlyout(anchor) {
      if (!document.body.classList.contains('layui-side-shrink')) return;
      const idx = parseInt($(anchor).closest('li.layui-nav-item').attr('data-idx'), 10);
      const item = this.menuList[idx];
      if (!item || !item.children || !item.children.length) return;

      clearTimeout(this._flyoutHideTimer);
      clearTimeout(this._flyoutShowTimer);
      const self = this;
      this._flyoutAnchor = anchor;

      this._flyoutShowTimer = setTimeout(function() {
        if (!document.body.classList.contains('layui-side-shrink')) return;
        self.renderMenuFlyout(item);
        self.positionMenuFlyout();
      }, 100);
    },

    /* 渲染浮层内容（拍平多级子菜单：子分组作分组标题，叶子项可点击打开） */
    renderMenuFlyout(item) {
      const self = this;
      const items = this.collectFlyoutItems(item.children, 1);
      if (!items.length) return false;
      const $fly = this.ensureMenuFlyout();

      let html = '<div class="menu-flyout-title">' + item.name + '</div><div class="menu-flyout-list">';
      items.forEach(function(it) {
        if (it.type === 'label') {
          html += '<div class="menu-flyout-label" style="padding-left:' + (10 + (it.depth - 1) * 14) + 'px">' + it.name + '</div>';
        } else {
          html += '<div class="menu-flyout-item' + (it.path && self.activeTabId === it.path ? ' active' : '') + '"'
            + ' data-name="' + it.name + '" data-path="' + it.path + '" data-url="' + (it.url || '') + '"'
            + ' style="padding-left:' + (10 + (it.depth - 1) * 14) + 'px">'
            + '<i class="layui-icon ' + self.resolveMenuIcon(it.icon) + ' menu-flyout-icon"></i>'
            + '<span class="menu-flyout-name">' + it.name + '</span></div>';
        }
      });
      html += '</div>';
      $fly.html(html);
      return true;
    },

    /* 按当前锚点定位浮层（show 定时器与侧栏滚动/窗口变化复用同一逻辑）。
     * 规则同 admin-cdn：
     *   1. 默认浮层顶部与分组对齐（往下展开）；
     *   2. 底部空间不够时改为底部与视口底部对齐（向上展开，不靠滚动条）；
     *   3. 浮层比视口还高时贴顶并限制最大高度内部滚动。
     * 锚点滚出视口时直接收起。 */
    positionMenuFlyout() {
      const anchor = this._flyoutAnchor;
      const $fly = this._$flyout;
      if (!$fly || !$fly.length) return;
      if (!anchor || !document.documentElement.contains(anchor)) { this.hideMenuFlyout(true); return; }

      const rect = anchor.getBoundingClientRect();
      const vh = window.innerHeight;
      if (rect.bottom < 0 || rect.top > vh) { this.hideMenuFlyout(true); return; }

      const MARGIN = 8;
      const top0 = Math.round(rect.top - 6);
      const wasReady = $fly.hasClass('is-ready');
      /* 首次显示：先以不可见状态（opacity:0）占位，量到真实高度后再定最终位置，避免一帧错位 */
      if (!wasReady) {
        $fly.removeClass('is-ready').css({
          left: Math.round(rect.right + 8) + 'px', top: top0 + 'px', maxHeight: ''
        });
      }
      const h = $fly.outerHeight();
      let top = top0;
      let maxHeight = 0;
      if (top0 + h > vh - MARGIN) {
        /* 底部不够 → 底部对齐向上展开 */
        top = vh - MARGIN - h;
        if (top < MARGIN) {
          /* 比视口还高 → 贴顶，限制高度内部滚动 */
          top = MARGIN;
          maxHeight = vh - MARGIN * 2;
        }
      }
      $fly.css({
        left: Math.round(rect.right + 8) + 'px',
        top: Math.max(MARGIN, top) + 'px',
        maxHeight: maxHeight ? maxHeight + 'px' : ''
      });
      $fly.addClass('is-ready');
    },

    hideMenuFlyout(instant) {
      clearTimeout(this._flyoutShowTimer);
      clearTimeout(this._flyoutHideTimer);
      this._flyoutAnchor = null;
      if (instant) {
        if (this._$flyout) this._$flyout.removeClass('is-ready');
        return;
      }
      const self = this;
      this._flyoutHideTimer = setTimeout(function() {
        if (self._$flyout) self._$flyout.removeClass('is-ready');
      }, 160);
    },

    /** 页签栏溢出检测：溢出时显示左右滚动箭头 */
    updateTabScroll() {
      const $tab = $('.layui-tab[lay-filter="adminTab"]');
      const el = $tab.children('.layui-tab-title')[0];
      if (!el) return;
      $tab.toggleClass('tab-scrollable', el.scrollWidth - el.clientWidth > 1);
    },

    /** 把当前激活页签滚进可视区 */
    scrollActiveTabIntoView() {
      const li = document.querySelector('.layui-tab-title > li.layui-this');
      if (li && li.scrollIntoView) {
        try { li.scrollIntoView({ inline: 'nearest', block: 'nearest' }); } catch (e) {}
      }
    },

    /** 页签栏滚轮横向滚动 + 左右箭头（layui 自带溢出条已用 lay-unauto 关闭） */
    initTabScroll() {
      const self = this;
      const $tab = $('.layui-tab[lay-filter="adminTab"]');
      const $title = $tab.children('.layui-tab-title');
      const el = $title[0];
      if (!el) return;
      $title.on('wheel', function(e) {
        if (this.scrollWidth <= this.clientWidth) return;
        e.preventDefault();
        const oe = e.originalEvent || {};
        this.scrollLeft += (oe.deltaY || oe.deltaX || 0);
      });
      $tab.on('click', '#tabScrollPrev', function() {
        /* 即时滚动：smooth 动画在后台/隐藏标签页会被浏览器暂停而不生效 */
        el.scrollLeft -= 240;
      });
      $tab.on('click', '#tabScrollNext', function() {
        el.scrollLeft += 240;
      });
      $(window).on('resize', function() { self.updateTabScroll(); });
      this.updateTabScroll();
    },

    /**
     * 暗色模式
     * 框架用 html.admin-dark 类，iframe 内容页用 data-theme 属性（
     * 各 views 页面头部内联脚本会在加载时读取 localStorage 自动应用）。
     */
    applyDark(on, silent) {
      document.documentElement.classList.toggle('admin-dark', !!on);
      document.body && document.body.classList.toggle('admin-dark', !!on);
      localStorage.setItem('admin_dark', on ? '1' : '0');
      /* 同步已打开的 iframe */
      $('#adminTabContent iframe').each(function() {
        try { this.contentDocument.documentElement.setAttribute('data-theme', on ? 'dark' : 'light'); } catch (e) { /* 同源才可操作 */ }
      });
      /* 按钮图标切换：月亮↔太阳 */
      const $icon = $('#darkToggle').find('.layui-icon');
      $icon.attr('class', on ? 'layui-icon layui-icon-light' : 'layui-icon layui-icon-moon');
      $('#darkToggle').attr('title', on ? '切换浅色模式' : '切换暗色模式');
      if (!silent) {
        layer.msg(on ? '已切换到暗色模式' : '已切换到浅色模式', { icon: 1, time: 800 });
      }
    },

    /** 偏好设置抽屉（对齐 admin-cdn 偏好设置抽屉视觉） */
    openSettings() {
      const isDark = localStorage.getItem('admin_dark') === '1';
      const isShrink = $('body').hasClass('layui-side-shrink');
      layer.open({
        type: 1,
        title: false,
        closeBtn: 0,
        shadeClose: true,
        shade: 0.35,
        anim: 'slideLeft',
        offset: 'r',
        area: ['360px', '100%'],
        skin: 'admin-settings-layer',
        content: '<form class="layui-form admin-settings" lay-filter="adminSettingsForm">'
          + '<div class="admin-settings-head">'
          +   '<div class="admin-settings-head-main">'
          +     '<span class="admin-settings-head-icon"><i class="layui-icon layui-icon-set"></i></span>'
          +     '<div>'
          +       '<div class="admin-settings-title">偏好设置</div>'
          +       '<div class="admin-settings-sub">调整界面外观，设置自动保存在本地</div>'
          +     '</div>'
          +   '</div>'
          +   '<button type="button" class="admin-settings-close" title="关闭"><i class="layui-icon layui-icon-close"></i></button>'
          + '</div>'
          + '<div class="admin-settings-body">'
          +   '<div class="admin-settings-section-title">界面显示</div>'
          +   '<div class="admin-settings-card">'
          +     '<div class="admin-settings-item">'
          +       '<span class="admin-settings-icon"><i class="layui-icon layui-icon-moon"></i></span>'
          +       '<div class="admin-settings-text">'
          +         '<span class="admin-settings-label">暗色模式</span>'
          +         '<span class="admin-settings-desc">切换后台深色主题</span>'
          +       '</div>'
          +       '<input type="checkbox" lay-skin="switch" lay-filter="settingsDark"' + (isDark ? ' checked' : '') + '>'
          +     '</div>'
          +     '<div class="admin-settings-item">'
          +       '<span class="admin-settings-icon"><i class="layui-icon layui-icon-shrink-right"></i></span>'
          +       '<div class="admin-settings-text">'
          +         '<span class="admin-settings-label">侧边栏折叠</span>'
          +         '<span class="admin-settings-desc">收起左侧菜单，扩大内容区</span>'
          +       '</div>'
          +       '<input type="checkbox" lay-skin="switch" lay-filter="settingsShrink"' + (isShrink ? ' checked' : '') + '>'
          +     '</div>'
          +   '</div>'
          + '</div>'
          + '</form>',
        success: function(layero, index) {
          layero.find('.admin-settings-close').on('click', function() { layer.close(index); });
          layui.form && layui.form.render('checkbox', 'adminSettingsForm');
        }
      });
    },

    init() {
      const self = this;

      /* 偏好设置开关：全局只注册一次（抽屉每次打开只重建内容） */
      const form = layui.form;
      if (form) {
        form.on('switch(settingsDark)', function(data) {
          self.applyDark(data.elem.checked);
        });
        form.on('switch(settingsShrink)', function(data) {
          self.setSidebarShrink(data.elem.checked);
        });
      }

      /* 登记初始首页页签：index.html 硬编码的 dashboard 页签从未经过 openTab，
       * 不登记进数组的话 url 去重查不到它，点菜单“仪表盘”会再开一个“首页” */
      this.tabs.push({ id: 'dashboard', title: '首页', url: 'views/dashboard.html' });

      $('#sideMenu').on('click', 'a[data-url]', function() {
        const $this = $(this);
        const title = $this.text();
        const url = $this.data('url');
        const path = $this.data('path');
        if (url) {
          self.openTab(title, url, path);
        }
      });

      element.on('tabDelete(adminTab)', function(data) {
        /* layui 删除页签后同步本地数组；dashboard 被异常删除时兜底恢复 */
        setTimeout(function() {
          const $titles = $('#adminTabContent').siblings('.layui-tab-title').find('li');
          const aliveIds = [];
          $titles.each(function() {
            const lid = $(this).attr('lay-id');
            if (lid) aliveIds.push(lid);
          });
          self.tabs = self.tabs.filter(function(tab) { return aliveIds.indexOf(tab.id) > -1; });

          /* dashboard 被删除（异常场景）→ 立即恢复 */
          if (aliveIds.indexOf('dashboard') === -1) {
            element.tabAdd('adminTab', {
              title: '<i class="layui-icon layui-icon-home tab-icon"></i>首页',
              content: '<iframe src="views/dashboard.html" frameborder="0" class="admin-iframe" data-tab-id="dashboard"></iframe>',
              id: 'dashboard'
            });
            self.tabs.push({ id: 'dashboard', title: '首页', url: 'views/dashboard.html' });
            element.tabChange('adminTab', 'dashboard');
          }

          /* 同步激活页签（layui 删除后自动切到相邻页签）→ 更新菜单选中态与面包屑 */
          const $active = $titles.filter('.layui-this').first();
          let activeId = $active.attr('lay-id');
          if (!activeId || aliveIds.indexOf(activeId) === -1) {
            activeId = self.tabs.length ? self.tabs[self.tabs.length - 1].id : 'dashboard';
          }
          self.activeTabId = activeId;
          self.syncMenuActive(activeId);
          self.renderBreadcrumb(activeId);
          self.updateTabScroll();
        }, 60);
      });

      element.on('tab(adminTab)', function(data) {
        const id = $(this).attr('lay-id');
        self.activeTabId = id;
        self.syncMenuActive(id);
        self.renderBreadcrumb(id);
        self.updateTabScroll();
        self.scrollActiveTabIntoView();
      });

      $('#toggleSidebar').on('click', function() {
        self.setSidebarShrink(!$('body').hasClass('layui-side-shrink'));
      });

      /* 折叠态下悬停叶子菜单：浮动气泡显示菜单名称
       * layer.tips 挂在 body 层，不受侧栏 overflow 裁切；
       * 原生事件直接绑在渲染后的每个菜单链接上（真实鼠标与自动化均可靠）
       * 分组菜单不绑气泡，改用右侧子菜单浮层（showMenuFlyout） */
      document.querySelectorAll('#sideMenu a[data-name][data-url]').forEach(function(a) {
        a.addEventListener('mouseenter', function() {
          if (!document.body.classList.contains('layui-side-shrink') || this.__tipIdx) return;
          this.__tipIdx = layer.tips(this.getAttribute('data-name'), this, {
            tips: [2, '#262b38'], time: 0, maxWidth: 240
          });
        });
        a.addEventListener('mouseleave', function() {
          if (this.__tipIdx) { layer.close(this.__tipIdx); this.__tipIdx = null; }
        });
      });
      $('#toggleSidebar').on('click', function() {
        /* 折叠态切换时清理未关闭的气泡 */
        $('#sideMenu a[data-name]').each(function() {
          if (this.__tipIdx) { layer.close(this.__tipIdx); this.__tipIdx = null; }
        });
      });

      /* 折叠态：悬停分组图标弹出子菜单浮层 */
      $('#sideMenu').on('mouseenter', 'li.layui-nav-item[data-idx] > a', function() {
        self.showMenuFlyout(this);
      });
      $('#sideMenu').on('mouseleave', 'li.layui-nav-item[data-idx] > a', function() {
        self.hideMenuFlyout();
      });

      /* 折叠态：点击分组先展开侧栏（捕获阶段先于 layui 的点击展开执行） */
      const sideMenuEl = document.getElementById('sideMenu');
      if (sideMenuEl) {
        sideMenuEl.addEventListener('click', function(e) {
          if (!document.body.classList.contains('layui-side-shrink')) return;
          const a = e.target && e.target.closest ? e.target.closest('a') : null;
          if (!a || a.hasAttribute('data-url')) return;
          if (!a.closest('li.layui-nav-item[data-idx]')) return;
          self.setSidebarShrink(false);
        }, true);
      }

      /* 侧栏滚动 / 窗口尺寸变化时重新定位浮层（锚点滚出视口则收起），
       * 保证「底部对齐向上展开」等定位规则在变化后仍成立 */
      const viewportChanged = function() {
        if (!self._$flyout || !self._$flyout.hasClass('is-ready')) return;
        self.positionMenuFlyout();
      };
      $(window).on('resize', viewportChanged);
      $('.layui-side-scroll').on('scroll', viewportChanged);

      /* 顶栏工具按钮 */
      $('#searchBtn').on('click', function() { self.openSearch(); });
      $('#fullscreenBtn').on('click', function() { self.toggleFullscreen(); });
      $('#darkToggle').on('click', function() {
        self.applyDark(localStorage.getItem('admin_dark') !== '1');
      });
      $('#settingsBtn').on('click', function() { self.openSettings(); });
      $('#refreshTabBtn').on('click', function() { self.refreshActiveTab(); });

      /* 面包屑：点击“首页”回到仪表盘 */
      $('#breadcrumb').on('click', 'a[data-goto="/dashboard"]', function() {
        self.openTab('首页', 'views/dashboard.html', 'dashboard');
      });

      /* 页签“更多”下拉 */
      $('#tabMoreBtn').on('click', function(e) {
        e.stopPropagation();
        $('#tabMoreMenu').toggle();
      });
      $(document).on('click', function() { $('#tabMoreMenu').hide(); });
      $('#tabMoreMenu').on('click', function(e) { e.stopPropagation(); });
      $('#tabMoreMenu').on('click', '.admin-tab-more-item', function() {
        const action = $(this).data('action');
        $('#tabMoreMenu').hide();
        if (action === 'closeCurrent') {
          self.closeTab(self.activeTabId);
        } else if (action === 'closeOthers') {
          self.closeOthers(self.activeTabId || 'dashboard');
        } else if (action === 'closeAll') {
          self.closeAll();
        }
      });

      $('#clearCache').on('click', function() {
        layer.confirm('确定要清除缓存吗？', { icon: 3, title: '提示' }, function(index) {
          localStorage.clear();
          sessionStorage.clear();
          layer.msg('缓存已清除', { icon: 1 });
          layer.close(index);
        });
      });

      $('#logoutBtn').on('click', function() {
        layer.confirm('确定要退出登录吗？', { icon: 3, title: '提示' }, function(index) {
          store.logout();
          layer.msg('退出成功', { icon: 1 });
          setTimeout(function() {
            location.href = '/admin-layui/login.html';
          }, 1000);
          layer.close(index);
        });
      });

      $('#profileBtn').on('click', function() {
        self.openTab('个人资料', 'views/admin-profile.html', '/admin/profile');
      });

      /* 初始状态：同步首页选中态与面包屑 */
      self.syncMenuActive('dashboard');
      self.renderBreadcrumb('dashboard');

      const isShrink = localStorage.getItem('admin_sidebar_shrink') === 'true';
      if (isShrink) {
        $('body').addClass('layui-side-shrink');
      }

      /* 页签栏溢出滚动（左/右箭头 + 滚轮横向） */
      self.initTabScroll();
    }
  };

  RskyCMSAdmin.admin = admin;
  exports('admin', admin);
});
