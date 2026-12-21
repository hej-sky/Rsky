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
  '/module/governance/delivery/list': 'views/governance-delivery-list.html'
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
  'views/governance-delivery-list.html': ['模块', '规范治理', '交付报告']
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

      function buildMenu(items, level) {
        let result = '';
        items.forEach(function(item) {
          const hasChildren = item.children && item.children.length > 0;
          const iconClass = item.icon || 'layui-icon-file';
          const isIconFont = iconClass.indexOf('layui-icon') === 0;
          const iconHtml = isIconFont 
            ? '<i class="layui-icon ' + iconClass + '"></i>' 
            : '<i class="' + iconClass + '"></i>';

          if (hasChildren) {
            result += '<li class="layui-nav-item">';
            result += '<a href="javascript:;">' + iconHtml + '<span>' + item.name + '</span></a>';
            result += '<dl class="layui-nav-child">';
            item.children.forEach(function(child) {
              const childHasChildren = child.children && child.children.length > 0;
              if (childHasChildren) {
                result += '<dd class="layui-nav-itemed">';
                result += '<a href="javascript:;">' + child.name + '</a>';
                result += '<dl class="layui-nav-child">';
                child.children.forEach(function(grand) {
                  const path = grand.path || '#';
                  const file = PATH_FILE_MAP[path];
                  result += '<dd><a href="javascript:;" data-path="' + path + '" data-url="' + (file || '') + '">' + grand.name + '</a></dd>';
                });
                result += '</dl>';
                result += '</dd>';
              } else {
                const path = child.path || '#';
                const file = PATH_FILE_MAP[path];
                result += '<dd><a href="javascript:;" data-path="' + path + '" data-url="' + (file || '') + '">' + child.name + '</a></dd>';
              }
            });
            result += '</dl>';
            result += '</li>';
          } else {
            const path = item.path || '#';
            const file = PATH_FILE_MAP[path];
            result += '<li class="layui-nav-item"><a href="javascript:;" data-path="' + path + '" data-url="' + (file || '') + '">' + iconHtml + '<span>' + item.name + '</span></a></li>';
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

      const exists = this.tabs.find(function(tab) {
        return tab.id === id;
      });

      if (exists) {
        element.tabChange('adminTab', id);
        this.activeTabId = id;
        return;
      }

      this.tabs.push({ id: id, title: title, url: url });
      element.tabAdd('adminTab', {
        title: title,
        content: '<iframe src="' + url + '" frameborder="0" class="admin-iframe"></iframe>',
        id: id
      });
      element.tabChange('adminTab', id);
      this.activeTabId = id;
    },

    closeTab(id) {
      const index = this.tabs.findIndex(function(tab) {
        return tab.id === id;
      });
      if (index > -1) {
        this.tabs.splice(index, 1);
      }
      element.tabDelete('adminTab', id);
    },

    refreshTab(id) {
      const iframe = $('#adminTabContent').find('iframe[data-tab-id="' + id + '"]');
      if (iframe.length) {
        iframe[0].contentWindow.location.reload();
      }
    },

    updateBreadcrumb(path) {
      const breadcrumb = BREADCRUMB_MAP[path] || ['首页'];
      let html = '<a href="javascript:;" onclick="layui.admin.openTab(\'首页\', \'views/dashboard.html\', \'dashboard\')">首页</a>';
      breadcrumb.forEach(function(item, index) {
        html += '<span lay-separator>/</span>';
        if (index === breadcrumb.length - 1) {
          html += '<span><cite>' + item + '</cite></span>';
        } else {
          html += '<a href="javascript:;">' + item + '</a>';
        }
      });
      $('#breadcrumb').html(html);
    },

    init() {
      const self = this;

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
        const id = self.tabs[data.index] ? self.tabs[data.index].id : null;
        if (id) {
          const index = self.tabs.findIndex(function(tab) {
            return tab.id === id;
          });
          if (index > -1) {
            self.tabs.splice(index, 1);
          }
        }
      });

      element.on('tab(adminTab)', function(data) {
        self.activeTabId = $(this).attr('lay-id');
      });

      $('#toggleSidebar').on('click', function() {
        const $body = $('body');
        $body.toggleClass('layui-side-shrink');
        const isShrink = $body.hasClass('layui-side-shrink');
        localStorage.setItem('admin_sidebar_shrink', isShrink ? 'true' : 'false');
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

      const isShrink = localStorage.getItem('admin_sidebar_shrink') === 'true';
      if (isShrink) {
        $('body').addClass('layui-side-shrink');
      }
    }
  };

  RskyCMSAdmin.admin = admin;
  exports('admin', admin);
});
