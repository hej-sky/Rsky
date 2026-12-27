window.RskyCMSAdmin = window.RskyCMSAdmin || {};

// 统一的页面路径映射配置
RskyCMSAdmin.PATH_FILE_MAP = {
  '/dashboard': 'dashboard.html',
  '/admin/list': 'admin-list.html',
  '/admin/profile': 'admin-profile.html',
  '/role/list': 'role-list.html',
  '/menu/list': 'menu-list.html',
  '/config/list': 'config-list.html',
  '/module/list': 'module-list.html',
  '/page/list': 'page-list.html',
  '/module/page/list': 'page-list.html',      /* 菜单路径别名 */
  '/category/list': 'category-list.html',
  '/nav/list': 'nav-list.html',
  '/content/list': 'content-list.html',
  '/module/content/list': 'content-list.html', /* 菜单路径别名 */
  '/user/list': 'user-list.html',
  '/system/user': 'user-list.html',           /* 菜单路径别名 */
  '/operation-log/list': 'operation-log.html', /* 操作日志 */
  '/module/advert/position/list': 'advert-position-list.html',
  '/module/advert/list': 'advert-list.html',
  '/module/advert/config': 'advert-config.html',
  '/module/friendlink/category/list': 'friendlink-category-list.html',
  '/module/friendlink/list': 'friendlink-list.html',
  '/module/friendlink/config': 'friendlink-config.html',
  '/module/guestbook/list': 'guestbook-list.html',
  '/module/guestbook/config': 'guestbook-config.html',
  '/module/tag/list': 'tag-list.html',
  '/module/wechat/config': 'wechat-config.html',
  '/module/wechat/config-base': 'wechat-config-base.html',
  '/module/wechat/auto-reply': 'wechat-auto-reply-list.html',
  '/module/wechat/users': 'wechat-user-list.html',
  '/module/wechat/mass-send': 'wechat-mass-send-list.html',
  '/module/wechat/groups': 'wechat-group-list.html',
  '/module/wechat/diagnostics': 'wechat-diagnostics.html',
  '/module/wechat/menu': 'wechat-menu.html',
  '/module/wechat/messages': 'wechat-message-list.html',
  '/module/wechat/scenes': 'wechat-scene-list.html',
  '/module/wechat/material': 'wechat-material-list.html',
  '/module/wechat/tags': 'wechat-tags.html',       /* 微信标签管理 */
  '/module/wechat/stats': 'wechat-stats.html',     /* 微信数据统计 */
  '/module/wechat/drafts': 'wechat-drafts.html',   /* 微信草稿箱 */
  '/module/wechat/publishes': 'wechat-publishes.html', /* 微信发布记录 */
  '/module/wechat/template': 'wechat-template.html',   /* 微信模板消息 */
  '/module/wechat/custom': 'wechat-custom.html',       /* 微信客服消息 */
  '/module/wechat/helper': 'wechat-helper.html',       /* 微信助手 */
  // --- 新增模块页面映射 ---
  '/module/content/config': 'content-config.html',               // 内容模块配置
  '/module/content/category/list': 'content-category-list.html', // 内容分类管理
  '/module/content/api-rules': 'content-api-rules.html',         // API输出规则列表
  '/module/content/api-rules/form': 'content-api-rule-form.html',// API输出规则表单
  '/module/page/config': 'page-config.html',                     // 单页模块配置
  '/module/tag/config': 'tag-config.html',                       // 标签模块配置
  '/module/codegen/list': 'codegen-list.html',                   // 代码生成器列表
  '/module/codegen/add': 'codegen-add.html',                     // 代码生成器添加/编辑
  '/module/customapi/list': 'customapi-list.html',               // 万能API规则列表
  '/module/customapi/form': 'customapi-form.html',               // 万能API规则表单
  '/module/user/groups': 'user-group-list.html',                 // 会员组管理
  '/module/user/group/list': 'user-group-list.html',             // 菜单数据库路径别名
  '/module/config-base': 'module-config-base.html',               // 通用模块配置页（通过URL参数code区分模块）
  // --- 订单模块 ---
  '/module/order/product/list': 'order-product-list.html',         // 商品管理
  '/module/order/list': 'order-list.html',                         // 订单管理
  '/module/order/payment/config': 'order-payment-config.html',     // 支付配置
  // --- 小程序模块 ---
  '/module/miniapp/config': 'miniapp-config.html',                 // 小程序配置
  '/module/miniapp/page/list': 'miniapp-page-list.html',           // 小程序页面管理
  '/module/miniapp/pages': 'miniapp-page-list.html',               // 菜单路径别名
  // --- 治理模块 ---
  '/module/governance/standard/list': 'governance-standard-list.html',     // 规范标准管理
  '/module/governance/defect/list': 'governance-defect-list.html',         // 缺陷清单管理
  '/module/governance/vulnerability/list': 'governance-vulnerability-list.html', // 漏洞清单管理
  '/module/governance/delivery/list': 'governance-delivery-list.html',   // 交付报告管理
  '/module/governance/report/list': 'governance-delivery-list.html'      // 交付报告菜单路径别名（对齐 /admin/）
};

(function() {
  const { store, request } = RskyCMSAdmin;
  const { createApp, ref, computed, onMounted, nextTick } = Vue;
  
  const PATH_FILE_MAP = RskyCMSAdmin.PATH_FILE_MAP;

  // 反向映射: 文件名 -> 路径
  const FILE_PATH_MAP = {};
  Object.keys(PATH_FILE_MAP).forEach(path => {
    FILE_PATH_MAP[PATH_FILE_MAP[path]] = path;
  });

  const registeredIcons = {};
  
  function registerGlobalIcons(app) {
    const icons = window.ElementPlusIconsVue || {};
    const iconNames = ['Search', 'Plus', 'Edit', 'Delete', 'Refresh', 'Back', 'Check', 'Upload'];
    iconNames.forEach(name => {
      if (icons[name]) {
        app.component(name, icons[name]);
        registeredIcons[name] = icons[name];
      }
    });
    return app;
  }

  const BREADCRUMB_MAP = {
    'dashboard.html': ['首页'],
    'index.html': ['首页'],
    'admin-list.html': ['系统管理', '管理员管理'],
    'admin-profile.html': ['系统管理', '管理员资料'],
    'role-list.html': ['权限管理', '角色管理'],
    'menu-list.html': ['权限管理', '菜单管理'],
    'config-list.html': ['系统管理', '系统配置'],
    'module-list.html': ['系统管理', '模块管理'],
    'page-list.html': ['内容管理', '单页面管理'],
    'category-list.html': ['内容管理', '分类管理'],
    'nav-list.html': ['内容管理', '前台栏目管理'],
    'content-list.html': ['内容管理', '内容列表'],
    'user-list.html': ['用户管理', '用户列表'],
    'advert-position-list.html': ['模块', '广告', '广告位管理'],
    'advert-list.html': ['模块', '广告', '广告管理'],
    'friendlink-category-list.html': ['模块', '友情链接', '分类管理'],
    'friendlink-list.html': ['模块', '友情链接', '友情链接'],
    'guestbook-list.html': ['模块', '留言管理'],
    'feedback-list.html': ['模块', '信息反馈', '列表'],
    'feedback-add.html': ['模块', '信息反馈', '添加'],
    'feedback-questionnaire.html': ['模块', '信息反馈', '问卷查看'],
    'feedback-config.html': ['模块', '信息反馈', '模块配置'],
    'tag-list.html': ['模块', '标签管理', '标签列表'],
    'wechat-config.html': ['模块', '微信管理', '微信配置'],
    'wechat-config-base.html': ['模块', '微信管理', '微信基础配置'],
    'wechat-auto-reply-list.html': ['模块', '微信管理', '自动回复'],
    'wechat-user-list.html': ['模块', '微信管理', '微信用户'],
    'wechat-mass-send.html': ['模块', '微信管理', '群发消息'],
    'wechat-mass-send-list.html': ['模块', '微信管理', '群发记录'],
    'wechat-group-list.html': ['模块', '微信管理', '微信群组'],
    'wechat-diagnostics.html': ['模块', '微信管理', '诊断工具'],
    'wechat-menu.html': ['模块', '微信管理', '微信菜单'],
    'wechat-message-list.html': ['模块', '微信管理', '微信消息'],
    'wechat-scene-list.html': ['模块', '微信管理', '场景二维码'],
    'wechat-material-list.html': ['模块', '微信管理', '素材管理'],
    'friendlink-config.html': ['模块', '友情链接', '模块配置'],
    'guestbook-config.html': ['模块', '留言管理', '模块配置'],
    'advert-config.html': ['模块', '广告', '模块配置'],
    // --- 新增模块面包屑映射 ---
    'content-config.html': ['模块', '内容管理', '模块配置'],
    'content-category-list.html': ['模块', '内容管理', '分类管理'],
    'content-api-rules.html': ['模块', '内容管理', 'API输出规则'],
    'content-api-rule-form.html': ['模块', '内容管理', 'API输出规则表单'],
    'page-config.html': ['模块', '单页管理', '模块配置'],
    'tag-config.html': ['模块', '标签管理', '模块配置'],
    'codegen-list.html': ['模块', '代码生成器', '列表'],
    'codegen-add.html': ['模块', '代码生成器', '添加/编辑'],
    'customapi-list.html': ['模块', '万能API', '接口列表'],
    'customapi-form.html': ['模块', '万能API', '接口表单'],
    'user-group-list.html': ['用户管理', '会员组管理'],
    'module-config-base.html': ['模块', '模块配置'],
    // --- 订单模块 ---
    'order-product-list.html': ['模块', '订单管理', '商品管理'],
    'order-list.html': ['模块', '订单管理', '订单列表'],
    'order-payment-config.html': ['模块', '订单管理', '支付配置'],
    // --- 小程序模块 ---
    'miniapp-config.html': ['模块', '小程序管理', '小程序配置'],
    'miniapp-page-list.html': ['模块', '小程序管理', '页面管理'],
    // --- 治理模块 ---
    'governance-standard-list.html': ['模块', '规范治理', '规范标准'],
    'governance-defect-list.html': ['模块', '规范治理', '缺陷清单'],
    'governance-vulnerability-list.html': ['模块', '规范治理', '漏洞清单'],
    'governance-delivery-list.html': ['模块', '规范治理', '交付报告']
  };

  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  const currentBreadcrumb = BREADCRUMB_MAP[currentPage] || ['首页'];
  const currentMenuPath = FILE_PATH_MAP[currentPage] || '/dashboard';

  function getIconComponent(iconName) {
    if (iconName && window.ElementPlusIconsVue && window.ElementPlusIconsVue[iconName]) {
      return window.ElementPlusIconsVue[iconName];
    }
    return null;
  }

  async function fetchMenuTree() {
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
  }

  async function injectLayout(customBreadcrumb) {
    const container = document.getElementById('layout-container');
    if (!container) {
      console.error('找不到 #layout-container 元素');
      return Promise.reject(new Error('找不到 #layout-container'));
    }

    /* iframe 内容模式：子页面被主框架(index.html)以 iframe 加载时，
     * 不再注入侧栏/顶栏（主框架已有），只提供纯内容容器；
     * 业务脚本照常 mount 到 #content-area，因此 63 个子页面无需改动。 */
    const inFrame = window.self !== window.top;
    if (inFrame) {
      container.innerHTML = '<div id="content-area" class="frame-content-area"></div>';
      const splash = document.getElementById('boot-splash');
      if (splash) { splash.style.opacity = '0'; setTimeout(() => splash.remove(), 180); }
      return Promise.resolve({ contentContainer: container.querySelector('#content-area') });
    }

    container.innerHTML = `
      <div id="admin-layout-root"></div>
    `;

    const rootEl = document.getElementById('admin-layout-root');
    let menuList = [];

    try {
      menuList = await fetchMenuTree();
    } catch (error) {
      console.error('加载菜单失败:', error);
    }

    const isCollapse = ref(localStorage.getItem('admin_sidebar_collapse') === 'true');

    const breadcrumb = ref(customBreadcrumb || currentBreadcrumb);

    const activeMenuPath = ref(currentMenuPath);

    // 自动展开当前页面对应的分组（手风琴：仅当前页所在分组链）
    const initialExpandedMenus = expandedForPath(menuList, currentMenuPath);

    const layoutApp = createApp({
      setup() {
        const menuTree = ref(menuList);
        /* 菜单 id → 父 id 索引（手风琴展开用） */
        const menuParentMap = {};
        buildMenuParentIndex(menuList, 0, menuParentMap);
        const getMenuAncestors = (menuId) => getMenuAncestorIds(menuParentMap, menuId);
        const getMenuSubtree = (menuId) => getMenuSubtreeIds(menuTree.value, menuId);
        const isFrame = window.RSKY_FRAME === true;
        const username = ref(store.userInfo?.username || '管理员');
        const expandedMenus = ref(initialExpandedMenus);

        const getIcon = (iconName) => {
          return getIconComponent(iconName) || window.ElementPlusIconsVue?.Document || null;
        };

        const handleToggleCollapse = () => {
          isCollapse.value = !isCollapse.value;
          localStorage.setItem('admin_sidebar_collapse', isCollapse.value ? 'true' : 'false');
          hideGroupFlyout(true);
        };

        const handleClearCache = async () => {
          try {
            await request.post('/system/clearCache');
            localStorage.clear();
            sessionStorage.clear();
            ElementPlus.ElMessage.success('缓存已清除');
          } catch (error) {
            localStorage.clear();
            sessionStorage.clear();
            ElementPlus.ElMessage.success('本地缓存已清除');
          }
        };

        const handleUserCommand = (command) => {
          if (command === 'logout') {
            ElementPlus.ElMessageBox.confirm('确定要退出登录吗？', '提示', {
              confirmButtonText: '确定',
              cancelButtonText: '取消',
              type: 'warning'
            }).then(() => {
              store.logout();
              ElementPlus.ElMessage.success('退出成功');
              window.location.href = '/admin-cdn/login.html';
            }).catch(() => {});
          } else if (command === 'profile') {
            window.location.href = 'admin-profile.html';
          }
        };

        const pathToFileMap = PATH_FILE_MAP;

        /* 点击菜单后的整页跳转过渡：立即全屏淡入遮罩，
         * 避免点击后到新页面首屏渲染之间的空白感 */
        const showPageTransition = () => {
          let t = document.getElementById('page-transition');
          if (!t) {
            t = document.createElement('div');
            t.id = 'page-transition';
            t.style.cssText = 'position:fixed;inset:0;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;background:rgba(245,246,249,0.94);opacity:0;transition:opacity .18s;';
            t.innerHTML = '<style>@keyframes ptSpin{to{transform:rotate(360deg)}}</style>'
              + '<div style="width:36px;height:36px;border:3px solid #e2e6ef;border-top-color:#667eea;border-radius:50%;animation:ptSpin .8s linear infinite;"></div>'
              + '<div style="font-size:13px;color:#8a93a6;">页面跳转中…</div>';
            document.body.appendChild(t);
          }
          requestAnimationFrame(() => { t.style.opacity = '1'; });
        };

        /* 悬停菜单时预取目标页面，缩短跳转后的加载时间 */
        const prefetchPage = (index) => {
          const htmlFile = pathToFileMap[index];
          if (!htmlFile || document.querySelector('link[rel="prefetch"][href="' + htmlFile + '"]')) return;
          const link = document.createElement('link');
          link.rel = 'prefetch';
          link.href = htmlFile;
          document.head.appendChild(link);
        };

        const toggleSubMenu = (menuId) => {
          /* 折叠态下点击分组：先展开侧栏，再展开该分组（折叠态用悬停浮层展示子菜单） */
          if (isCollapse.value) {
            isCollapse.value = false;
            try { localStorage.setItem('admin_sidebar_collapse', 'false'); } catch (e) {}
            hideGroupFlyout(true);
            expandedMenus.value = Array.from(new Set(getMenuAncestors(menuId).concat([menuId])));
            return;
          }
          if (expandedMenus.value.includes(menuId)) {
            /* 已展开 → 收起该分组及其全部子孙分组 */
            const gone = new Set([menuId].concat(getMenuSubtree(menuId)));
            expandedMenus.value = expandedMenus.value.filter((id) => !gone.has(id));
          } else {
            /* 手风琴：同屏只展开一个子菜单——保留当前分组的祖先链，收起其余全部分组 */
            expandedMenus.value = Array.from(new Set(getMenuAncestors(menuId).concat([menuId])));
          }
        };

        const handleMenuSelect = (index) => {
          if (index && !index.startsWith('sub-') && index !== '#') {
            const htmlFile = pathToFileMap[index];
            if (htmlFile) {
              /* 框架模式：主框架 index.html 已加载，通知它开页签（不整页跳转） */
              if (window.RSKY_FRAME === true && typeof window.openFrameTab === 'function') {
                window.openFrameTab(htmlFile, index);
                return;
              }
              showPageTransition();
              window.location.href = htmlFile;
            } else {
              ElementPlus.ElMessage.error(`无法找到页面: ${index}`);
            }
          }
        };

        const avatarText = computed(() => {
          const u = store.userInfo?.username || 'A';
          return u.charAt(0).toUpperCase();
        });

        /* ================= 折叠态悬停子菜单（flyout） =================
         * 侧栏折叠成 64px 后，分组的子菜单不再内联展示（挤不下），
         * 改为悬停在分组图标上时在右侧弹出浮层（Teleport 到 body，避免被侧栏裁剪）。 */
        const menuFlyout = ref({ visible: false, ready: false, title: '', items: [], top: 0, left: 0, maxHeight: 0 });
        let flyoutShowTimer = null;
        let flyoutHideTimer = null;
        const FLYOUT_SHOW_DELAY = 100;
        const FLYOUT_HIDE_DELAY = 160;

        /* 将分组下所有层级拍平为浮层条目：子分组作分组标题，叶子项可点击打开 */
        const collectFlyoutItems = (children, depth = 1) => {
          const out = [];
          (children || []).forEach((node) => {
            if (node.children && node.children.length > 0) {
              out.push({ type: 'label', id: 'label-' + node.id, name: node.name, depth });
              out.push(...collectFlyoutItems(node.children, depth + 1));
            } else {
              out.push({ type: 'item', id: node.id, name: node.name, path: node.path || '', icon: node.icon || '', depth });
            }
          });
          return out;
        };

        /* 浮层定位：
         * 1. 默认浮层顶部与分组对齐（往下展开）；
         * 2. 底部空间不够时，改为底部与视口底部对齐（向上展开，不靠滚动条）；
         * 3. 浮层比视口还高时，贴顶并限制最大高度内部滚动。 */
        const showGroupFlyout = (evt, item) => {
          if (!isCollapse.value) return;
          clearTimeout(flyoutHideTimer);
          const rect = evt.currentTarget.getBoundingClientRect();
          clearTimeout(flyoutShowTimer);
          flyoutShowTimer = setTimeout(() => {
            if (!isCollapse.value) return;
            const items = collectFlyoutItems(item.children);
            if (!items.length) return;
            menuFlyout.value = {
              visible: true, ready: false, title: item.name, items,
              top: Math.round(rect.top - 6), left: Math.round(rect.right + 8), maxHeight: 0
            };
            /* 先以不可见状态渲染，量到真实高度后再定最终位置，避免一帧错位 */
            nextTick(() => {
              if (!menuFlyout.value.visible) return;
              const el = document.querySelector('.menu-flyout');
              const vh = window.innerHeight;
              const MARGIN = 8;
              const top0 = Math.round(rect.top - 6);
              if (!el) {
                menuFlyout.value.ready = true;
                return;
              }
              const h = el.offsetHeight;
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
              menuFlyout.value.top = Math.max(MARGIN, top);
              menuFlyout.value.maxHeight = maxHeight;
              menuFlyout.value.ready = true;
            });
          }, FLYOUT_SHOW_DELAY);
        };

        const hideGroupFlyout = (instant) => {
          clearTimeout(flyoutShowTimer);
          clearTimeout(flyoutHideTimer);
          if (instant) {
            menuFlyout.value.visible = false;
            return;
          }
          flyoutHideTimer = setTimeout(() => { menuFlyout.value.visible = false; }, FLYOUT_HIDE_DELAY);
        };

        const keepGroupFlyout = () => clearTimeout(flyoutHideTimer);

        const pickFlyoutItem = (it) => {
          if (!it || !it.path) return;
          hideGroupFlyout(true);
          prefetchPage(it.path);
          handleMenuSelect(it.path);
        };

        /* ---- 顶栏工具组函数（对齐 layui 版 / Vue 版功能） ---- */
        const openFrontendHome = () => window.open('/page/index.html', '_blank', 'noopener,noreferrer');

        const toggleFullscreen = () => {
          if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.();
          } else {
            document.exitFullscreen?.();
          }
        };

        const isDark = ref(document.documentElement.classList.contains('admin-dark'));
        const applyDark = (dark, silent) => {
          document.documentElement.classList.toggle('admin-dark', dark);
          isDark.value = !!dark;
          try { localStorage.setItem('admin_dark', dark ? '1' : '0'); } catch (e) {}
          /* 同步 iframe 内页面主题 */
          document.querySelectorAll('iframe').forEach(f => {
            try { f.contentDocument.documentElement.classList.toggle('admin-dark', dark); } catch (e) {}
          });
          if (!silent) ElementPlus.ElMessage.success(dark ? '已切换到深色模式' : '已切换到浅色模式');
        };
        const toggleDark = () => applyDark(!document.documentElement.classList.contains('admin-dark'));

        const settingsVisible = ref(false);
        const refreshCurrent = () => {
          const frame = document.querySelector('iframe.frame-page');
          if (frame) { frame.contentWindow.location.reload(); }
          else { window.location.reload(); }
        };

        /* 全局菜单搜索弹层：输入关键字过滤菜单叶子项，选中开页签 */
        const searchVisible = ref(false);
        const searchKeyword = ref('');
        const searchLeaves = ref([]);
        const activeSearchIdx = ref(0);
        const searchInputRef = ref(null);

        /* 构建搜索项：带上父级分组、完整层级路径和图标，
         * 这样多个“模块配置”可按所属模块区分，而不是一堆同名项 */
        const buildSearchLeaves = () => {
          const out = [];
          const walk = (items, ancestors) => (items || []).forEach(it => {
            const chain = [...ancestors, it.name];
            if (it.children && it.children.length) {
              walk(it.children, chain);
            } else if (it.path) {
              out.push({
                name: it.name,
                path: it.path,
                icon: it.icon || 'Document',
                group: ancestors.length ? ancestors[0] : '常用功能',
                crumb: ancestors.length ? ancestors.join(' / ') : ''
              });
            }
          });
          walk(menuTree.value, []);
          return out;
        };

        const openSearch = () => {
          searchLeaves.value = buildSearchLeaves();
          searchKeyword.value = '';
          activeSearchIdx.value = 0;
          searchVisible.value = true;
          nextTick(() => searchInputRef.value?.focus?.());
        };

        const filteredLeaves = computed(() => {
          const kw = searchKeyword.value.trim().toLowerCase();
          const list = kw
            ? searchLeaves.value.filter(l => l.name.toLowerCase().includes(kw) || l.crumb.toLowerCase().includes(kw))
            : searchLeaves.value;
          return list.map((l, i) => ({ ...l, idx: i }));
        });

        /* 按父级分组，用于弹窗内分组展示 */
        const groupedLeaves = computed(() => {
          const groups = [];
          const map = {};
          filteredLeaves.value.forEach(l => {
            if (!map[l.group]) {
              map[l.group] = { group: l.group, items: [] };
              groups.push(map[l.group]);
            }
            map[l.group].items.push(l);
          });
          return groups;
        });

        /* 关键词高亮（先转义再包裹 mark，避免菜单名里的特殊字符） */
        const highlight = (name) => {
          const safe = String(name).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
          const kw = searchKeyword.value.trim();
          if (!kw) return safe;
          const escaped = kw.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
          return safe.replace(new RegExp('(' + escaped + ')', 'ig'), '<mark>$1</mark>');
        };

        const moveSearch = (delta) => {
          const len = filteredLeaves.value.length;
          if (!len) return;
          activeSearchIdx.value = (activeSearchIdx.value + delta + len) % len;
        };

        const enterSearch = () => {
          const item = filteredLeaves.value[activeSearchIdx.value];
          if (item) pickSearchItem(item);
        };

        const pickSearchItem = (item) => { searchVisible.value = false; handleMenuSelect(item.path); };
        const handleBreadcrumbHome = () => {
          if (window.RSKY_FRAME === true && typeof window.goFrameHome === 'function') window.goFrameHome();
          else window.location.href = 'index.html';
        };

        /* 框架切换页签时同步面包屑 + 菜单选中态 + 展开对应父菜单 */
        const setFrameContext = (path, file) => {
          const p = path || FILE_PATH_MAP[file] || '/dashboard';
          activeMenuPath.value = p;
          let crumb = (file && RskyCMSAdmin.layout.BREADCRUMB_MAP[file]) || ['首页'];
          /* 首页页签只显示一个“首页”，避免出现“首页/首页” */
          if (crumb.length === 1 && crumb[0] === '首页') crumb = [];
          breadcrumb.value = crumb;
          /* 手风琴：切换页面时展开态重置为「仅当前页所在分组」，与 /admin-layui/ 的
           * syncMenuActive（先全部收起、再展开当前页父级）保持一致 */
          expandedMenus.value = expandedForPath(menuTree.value, p);
        };
        if (window.RSKY_FRAME === true) window.setFrameContext = setFrameContext;

        return {
          isCollapse,
          isFrame,
          menuTree,
          breadcrumb,
          activeMenuPath,
          username,
          avatarText,
          expandedMenus,
          getIcon,
          handleToggleCollapse,
          handleClearCache,
          handleUserCommand,
          handleMenuSelect,
          prefetchPage,
          toggleSubMenu,
          menuFlyout,
          showGroupFlyout,
          hideGroupFlyout,
          keepGroupFlyout,
          pickFlyoutItem,
          openFrontendHome,
          toggleFullscreen,
          toggleDark,
          applyDark,
          isDark,
          settingsVisible,
          refreshCurrent,
          openSearch,
          searchVisible,
          searchKeyword,
          searchInputRef,
          filteredLeaves,
          groupedLeaves,
          highlight,
          activeSearchIdx,
          moveSearch,
          enterSearch,
          pickSearchItem,
          handleBreadcrumbHome
        };
      },
      template: `
        <el-container class="admin-layout" style="height: 100vh;">
          <el-aside :class="['admin-aside', { collapsed: isCollapse }]">
            <div class="admin-logo">
              <div class="logo-icon" v-show="!isCollapse">R</div>
              <span class="logo-text" v-show="!isCollapse">RskyCMS</span>
              <span class="logo-text-mini" v-show="isCollapse">R</span>
            </div>
            <div class="custom-menu">
              <div v-for="item in menuTree" :key="item.id" class="menu-item">
                <el-tooltip
                  v-if="item.path && (!item.children || item.children.length === 0)"
                  :content="item.name" placement="right" :disabled="!isCollapse"
                  :show-after="120" :offset="12" popper-class="menu-collapse-tip"
                >
                  <div
                    class="menu-link"
                    :class="{ active: activeMenuPath === item.path }"
                    @click="handleMenuSelect(item.path)"
                  >
                    <span class="menu-icon" v-if="getIcon(item.icon)"><component :is="getIcon(item.icon)" /></span>
                    <span class="menu-text">{{ item.name }}</span>
                  </div>
                </el-tooltip>
                <div v-else-if="item.children && item.children.length > 0" class="menu-group">
                  <div class="menu-group-header" @click="toggleSubMenu(item.id)"
                    @mouseenter="showGroupFlyout($event, item); prefetchPage(item.path)"
                    @mouseleave="hideGroupFlyout()">
                    <span class="menu-icon" v-if="getIcon(item.icon)"><component :is="getIcon(item.icon)" /></span>
                    <span class="menu-text">{{ item.name }}</span>
                    <span class="menu-arrow" :class="{ expanded: expandedMenus.includes(item.id) }">›</span>
                  </div>
                  <div v-show="expandedMenus.includes(item.id)" class="menu-group-items">
                    <div v-for="child in item.children" :key="child.id" class="menu-child">
                      <div
                        v-if="child.path && (!child.children || child.children.length === 0)"
                        class="menu-link child-link"
                        :class="{ active: activeMenuPath === child.path }"
                        @click="handleMenuSelect(child.path)"
                        @mouseenter="prefetchPage(child.path)"
                      >
                        <span class="menu-icon" v-if="getIcon(child.icon)"><component :is="getIcon(child.icon)" /></span>
                        <span class="menu-text">{{ child.name }}</span>
                      </div>
                      <div v-else-if="child.children && child.children.length > 0" class="menu-subgroup">
                        <div class="menu-group-header" @click="toggleSubMenu(child.id)">
                          <span class="menu-icon" v-if="child.icon"><component :is="getIcon(child.icon)" /></span>
                          <span class="menu-text">{{ child.name }}</span>
                          <span class="menu-arrow" :class="{ expanded: expandedMenus.includes(child.id) }">›</span>
                        </div>
                        <div v-show="expandedMenus.includes(child.id)" class="menu-group-items">
                          <div
                            v-for="grand in child.children"
                            :key="grand.id"
                            class="menu-link grandchild-link"
                            :class="{ active: activeMenuPath === grand.path }"
                            @click="handleMenuSelect(grand.path || '#')"
                          >
                            <span class="menu-text">{{ grand.name }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </el-aside>
          <el-container class="admin-main">
            <el-header class="admin-header">
              <div class="header-left">
                <el-icon class="collapse-btn" @click="handleToggleCollapse">
                  <component :is="isCollapse ? getIcon('Expand') : getIcon('Fold')" />
                </el-icon>
                <el-tooltip content="刷新当前页" placement="bottom">
                  <el-icon class="collapse-btn" @click="refreshCurrent">
                    <component :is="getIcon('Refresh')" />
                  </el-icon>
                </el-tooltip>
                <el-breadcrumb separator="/">
                  <el-breadcrumb-item>
                    <a href="javascript:;" @click="handleBreadcrumbHome" class="crumb-home">首页</a>
                  </el-breadcrumb-item>
                  <el-breadcrumb-item v-for="(item, idx) in breadcrumb" :key="idx"
                    v-show="!(breadcrumb.length === 1 && item === '首页')">{{ item }}</el-breadcrumb-item>
                </el-breadcrumb>
              </div>
              <div class="header-right">
                <el-tooltip content="前端首页" placement="bottom">
                  <div class="header-icon-btn" @click="openFrontendHome">
                    <el-icon class="header-icon"><component :is="getIcon('HomeFilled')" /></el-icon>
                    <span class="header-icon-text">前端首页</span>
                  </div>
                </el-tooltip>
                <el-tooltip content="菜单搜索" placement="bottom">
                  <div class="header-icon-btn" @click="openSearch">
                    <el-icon class="header-icon"><component :is="getIcon('Search')" /></el-icon>
                  </div>
                </el-tooltip>
                <el-tooltip content="全屏" placement="bottom">
                  <div class="header-icon-btn" @click="toggleFullscreen">
                    <el-icon class="header-icon"><component :is="getIcon('FullScreen')" /></el-icon>
                  </div>
                </el-tooltip>
                <el-tooltip content="深色模式" placement="bottom">
                  <div class="header-icon-btn" @click="toggleDark">
                    <el-icon class="header-icon"><component :is="getIcon('Moon')" /></el-icon>
                  </div>
                </el-tooltip>
                <el-tooltip content="偏好设置" placement="bottom">
                  <div class="header-icon-btn" @click="settingsVisible = true">
                    <el-icon class="header-icon"><component :is="getIcon('Setting')" /></el-icon>
                  </div>
                </el-tooltip>
                <el-tooltip content="清除缓存" placement="bottom">
                  <div class="header-icon-btn" @click="handleClearCache">
                    <el-icon class="header-icon"><component :is="getIcon('Delete')" /></el-icon>
                  </div>
                </el-tooltip>
                <el-dropdown trigger="click" @command="handleUserCommand">
                  <div class="user-dropdown">
                    <el-avatar :size="32" class="user-avatar">{{ avatarText }}</el-avatar>
                    <span class="user-name">{{ username }}</span>
                    <el-icon class="el-icon--right"><component :is="getIcon('ArrowDown')" /></el-icon>
                  </div>
                  <template #dropdown>
                    <el-dropdown-menu>
                      <el-dropdown-item command="profile">
                        <el-icon><component :is="getIcon('User')" /></el-icon>个人信息
                      </el-dropdown-item>
                      <el-dropdown-item divided command="logout">
                        <el-icon><component :is="getIcon('SwitchButton')" /></el-icon>退出登录
                      </el-dropdown-item>
                    </el-dropdown-menu>
                  </template>
                </el-dropdown>
              </div>
            </el-header>
            <el-main class="admin-content" :class="{ 'frame-mode': isFrame }">
              <div id="content-area"></div>
            </el-main>
          </el-container>
        </el-container>

        <!-- 折叠态悬停子菜单浮层（Teleport 到 body，避免被侧栏 overflow / contain 裁剪） -->
        <Teleport to="body">
          <div v-if="menuFlyout.visible" class="menu-flyout" :class="{ 'is-ready': menuFlyout.ready }"
            :style="{ left: menuFlyout.left + 'px', top: menuFlyout.top + 'px', maxHeight: menuFlyout.maxHeight ? menuFlyout.maxHeight + 'px' : '' }"
            @mouseenter="keepGroupFlyout()" @mouseleave="hideGroupFlyout()">
            <div class="menu-flyout-title">{{ menuFlyout.title }}</div>
            <div class="menu-flyout-list">
              <template v-for="it in menuFlyout.items" :key="it.id">
                <div v-if="it.type === 'label'" class="menu-flyout-label"
                  :style="{ paddingLeft: (10 + (it.depth - 1) * 14) + 'px' }">{{ it.name }}</div>
                <div v-else class="menu-flyout-item"
                  :class="{ active: activeMenuPath === it.path }"
                  :style="{ paddingLeft: (10 + (it.depth - 1) * 14) + 'px' }"
                  @click="pickFlyoutItem(it)">
                  <span class="menu-flyout-icon" v-if="getIcon(it.icon)"><component :is="getIcon(it.icon)" /></span>
                  <span class="menu-flyout-name">{{ it.name }}</span>
                </div>
              </template>
            </div>
          </div>
        </Teleport>

        <!-- 菜单搜索弹层 -->
        <el-dialog v-model="searchVisible" width="560px" top="10vh" class="frame-search-dialog"
          :show-close="false" append-to-body destroy-on-close>
          <template #header>
            <div class="fsd-header">
              <div class="fsd-title"><el-icon><component :is="getIcon('Search')" /></el-icon><span>菜单搜索</span></div>
              <span class="fsd-subtitle">快速定位并打开功能页面</span>
            </div>
          </template>
          <div class="fsd-body">
            <el-input ref="searchInputRef" v-model="searchKeyword" size="large" class="fsd-input"
              placeholder="输入菜单名称或所属模块…" clearable :prefix-icon="getIcon('Search')"
              @input="activeSearchIdx = 0" @keydown.down.prevent="moveSearch(1)"
              @keydown.up.prevent="moveSearch(-1)" @keydown.enter.prevent="enterSearch" />
            <div class="fsd-result" v-if="filteredLeaves.length > 0">
              <div v-for="grp in groupedLeaves" :key="grp.group" class="fsd-group">
                <div class="fsd-group-title">{{ grp.group }}<span class="fsd-group-count">{{ grp.items.length }}</span></div>
                <div v-for="leaf in grp.items" :key="leaf.path" class="fsd-item"
                  :class="{ active: leaf.idx === activeSearchIdx }"
                  @mouseenter="activeSearchIdx = leaf.idx" @click="pickSearchItem(leaf)">
                  <span class="fsd-item-icon"><el-icon><component :is="getIcon(leaf.icon)" /></el-icon></span>
                  <span class="fsd-item-main">
                    <span class="fsd-item-name" v-html="highlight(leaf.name)"></span>
                    <span class="fsd-item-crumb" v-if="leaf.crumb">{{ leaf.crumb }}</span>
                  </span>
                  <el-icon class="fsd-item-arrow"><component :is="getIcon('ArrowRight')" /></el-icon>
                </div>
              </div>
            </div>
            <div class="fsd-empty" v-else>
              <el-icon><component :is="getIcon('Search')" /></el-icon>
              <p>没有找到匹配的菜单</p>
              <span>换个关键词试试吧</span>
            </div>
          </div>
          <template #footer>
            <div class="fsd-footer">
              <span><kbd>↑</kbd><kbd>↓</kbd> 选择</span>
              <span><kbd>Enter</kbd> 打开</span>
              <span><kbd>Esc</kbd> 关闭</span>
            </div>
          </template>
        </el-dialog>

        <!-- 偏好设置抽屉 -->
        <el-drawer v-model="settingsVisible" :with-header="false" size="360px"
          class="frame-settings-drawer">
          <div class="frame-settings">
            <div class="frame-settings-head">
              <div class="frame-settings-head-main">
                <span class="frame-settings-head-icon"><component :is="getIcon('Setting')" /></span>
                <div>
                  <div class="frame-settings-title">偏好设置</div>
                  <div class="frame-settings-sub">调整界面外观，设置自动保存在本地</div>
                </div>
              </div>
              <button type="button" class="frame-settings-close" title="关闭" @click="settingsVisible = false">
                <component :is="getIcon('Close')" />
              </button>
            </div>
            <div class="frame-settings-body">
              <div class="frame-settings-section-title">界面显示</div>
              <div class="frame-settings-card">
                <div class="frame-setting-item">
                  <span class="frame-setting-icon"><component :is="getIcon('Moon')" /></span>
                  <div class="frame-setting-text">
                    <span class="frame-setting-label">深色模式</span>
                    <span class="frame-setting-desc">切换后台深色主题</span>
                  </div>
                  <el-switch :model-value="isDark" @change="applyDark" />
                </div>
                <div class="frame-setting-item">
                  <span class="frame-setting-icon"><component :is="getIcon('Fold')" /></span>
                  <div class="frame-setting-text">
                    <span class="frame-setting-label">侧边栏折叠</span>
                    <span class="frame-setting-desc">收起左侧菜单，扩大内容区</span>
                  </div>
                  <el-switch v-model="isCollapse" />
                </div>
              </div>
            </div>
          </div>
        </el-drawer>
      `
    });

    layoutApp.use(ElementPlus, {
      locale: RskyCMSAdmin.locale
    });
    registerGlobalIcons(layoutApp);
    layoutApp.mount(rootEl);

    /* 首屏骨架：布局挂载完成后淡出移除（每页 html 自带 #boot-splash，
     * 消除整页跳转后到内容渲染之间的空白期） */
    const splash = document.getElementById('boot-splash');
    if (splash) {
      splash.style.opacity = '0';
      setTimeout(() => splash.remove(), 180);
    }

    return new Promise((resolve) => {
      nextTick(() => {
        const contentContainer = document.getElementById('content-area');
        resolve({ menuList, contentContainer });
      });
    });
  }

  /**
   * 根据当前活动路径，计算需要展开的父菜单ID列表
   */
  function computeExpandedMenus(menuList, activePath) {
    const expanded = [];
    function findPath(items, parentIds) {
      for (const item of items) {
        if (item.path === activePath) {
          expanded.push(...parentIds);
          return true;
        }
        if (item.children && item.children.length > 0) {
          if (findPath(item.children, [...parentIds, item.id])) {
            return true;
          }
        }
      }
      return false;
    }
    findPath(menuList, []);
    return expanded;
  }

  /**
   * 手风琴辅助（与 /admin-layui/ 左侧菜单 lay-shrink="all" 行为一致）：
   * 同屏只展开一个子菜单——点击分组时保留其祖先链并收起其他全部分组。
   */

  /* 菜单 id → 父 id 索引 */
  function buildMenuParentIndex(items, parentId, map) {
    (items || []).forEach(function (item) {
      map[item.id] = parentId;
      buildMenuParentIndex(item.children || [], item.id, map);
    });
  }

  /* 菜单 id 的祖先链（不含自身） */
  function getMenuAncestorIds(parentMap, menuId) {
    var chain = [];
    var pid = parentMap[menuId];
    while (pid) {
      chain.push(pid);
      pid = parentMap[pid];
    }
    return chain;
  }

  /* 菜单 id 的全部子孙 id（不含自身） */
  function getMenuSubtreeIds(tree, menuId) {
    var out = [];
    var walk = function (items) {
      for (var i = 0; i < items.length; i++) {
        if (items[i].id === menuId) {
          var collect = function (nodes) {
            (nodes || []).forEach(function (n) {
              out.push(n.id);
              collect(n.children);
            });
          };
          collect(items[i].children);
          return true;
        }
        if (items[i].children && walk(items[i].children)) return true;
      }
      return false;
    };
    walk(tree || []);
    return out;
  }

  /* 当前路径应展开的分组：祖先链 + 命中的带子级分组自身（命中顶级分组时也展开它） */
  function expandedForPath(tree, activePath) {
    var result = [];
    var find = function (items, chain) {
      for (var i = 0; i < items.length; i++) {
        if (items[i].path === activePath) {
          result.push.apply(result, chain);
          if (items[i].children && items[i].children.length > 0) result.push(items[i].id);
          return true;
        }
        if (items[i].children && items[i].children.length > 0) {
          if (find(items[i].children, chain.concat([items[i].id]))) return true;
        }
      }
      return false;
    };
    find(tree || [], []);
    return result;
  }

  RskyCMSAdmin.layout = {
    injectLayout,
    BREADCRUMB_MAP,
    PATH_FILE_MAP,
    FILE_PATH_MAP,
    registerGlobalIcons,
    computeExpandedMenus
  };
})();
