/**
 * admin-cdn 页面外壳生成器
 *
 * 把映射表里的 admin-cdn 页面重写为「壳」：保留原 <title>/加载骨架/公共脚本，
 * 业务内容改为按模块加载 js/admin-port/views/<View>.js（由 /admin/ 的 Vue 页面编译而来）。
 *
 * 用法： node tool/admin-port/shells.mjs
 */
import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const here = path.dirname(fileURLToPath(import.meta.url))
const repoRoot = path.resolve(here, '..', '..')
const cdnDir = path.join(repoRoot, 'backend', 'public', 'admin-cdn')

/** HTML 文件（不含 .html） → admin/src/views 下编译出的视图名 */
export const PAGE_VIEW_MAP = {
  dashboard: 'Dashboard',
  'admin-list': 'AdminList',
  'admin-profile': 'AdminProfile',
  'role-list': 'RoleList',
  'menu-list': 'MenuList',
  'config-list': 'ConfigList',
  'module-list': 'ModuleList',
  'nav-list': 'NavList',
  'user-list': 'UserList',
  'user-group-list': 'UserGroupList',
  'operation-log': 'OperationLogList',
  'category-list': 'CategoryList',
  'content-category-list': 'CategoryList',
  'content-config': 'ContentConfig',
  'content-list': 'ContentList',
  'content-api-rules': 'ApiRuleList',
  'advert-config': 'AdvertConfig',
  'advert-list': 'AdvertList',
  'advert-position-list': 'AdvertPositionList',
  'friendlink-category-list': 'FriendlinkCategoryList',
  'friendlink-config': 'FriendlinkConfig',
  'friendlink-list': 'FriendlinkList',
  'tag-config': 'TagConfig',
  'tag-list': 'TagList',
  'page-config': 'PageConfig',
  'page-list': 'PageList',
  'guestbook-config': 'GuestbookConfig',
  'guestbook-list': 'GuestbookList',
  'codegen-add': 'CodegenAdd',
  'codegen-list': 'CodegenList',
  'customapi-list': 'CustomApiRuleList',
  'miniapp-config': 'MiniappConfig',
  'miniapp-page-list': 'MiniappPageList',
  'order-list': 'OrderList',
  'order-payment-config': 'PaymentConfig',
  'order-product-list': 'ProductList',
  'governance-defect-list': 'DefectList',
  'governance-delivery-list': 'ReportList',
  'governance-standard-list': 'StandardList',
  'governance-vulnerability-list': 'VulnerabilityList',
  'wechat-config': 'WechatConfig',
  'wechat-config-base': 'ModuleConfig',
  'wechat-auto-reply-list': 'AutoReplyList',
  'wechat-custom': 'WechatCustom',
  'wechat-diagnostics': 'WechatDiagnostics',
  'wechat-drafts': 'WechatDraftList',
  'wechat-group-list': 'WechatGroupList',
  'wechat-helper': 'WechatHelper',
  'wechat-mass-send': 'MassSend',
  'wechat-mass-send-list': 'MassSendList',
  'wechat-material-list': 'WechatMaterialList',
  'wechat-menu': 'WechatMenuList',
  'wechat-message-list': 'WechatMessageList',
  'wechat-publishes': 'WechatPublishList',
  'wechat-scene-list': 'WechatSceneList',
  'wechat-stats': 'WechatStats',
  'wechat-tags': 'WechatTagList',
  'wechat-template': 'WechatTemplate',
  'wechat-user-list': 'WechatUserList',
}

const IMPORT_MAP = JSON.stringify({
  imports: {
    vue: './js/admin-port/shims/vue.js',
    'element-plus': './js/admin-port/shims/element-plus.js',
    '@element-plus/icons-vue': './js/admin-port/shims/icons.js',
    'vue-router': './js/admin-port/shims/vue-router.js',
  },
})

function buildShell({ title, view }) {
  return `<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>${title}</title>
  <!-- 版本参数用于刷新浏览器缓存；admin.css 置于最后，保证主题覆盖不依赖加载顺序 -->
  <link rel="stylesheet" href="/static/libs/element-plus/index.css">
  <link rel="stylesheet" href="css/style.css?v=20261223b">
  <link rel="stylesheet" href="js/admin-port/style.css?v=20261223b">
  <link rel="stylesheet" href="js/admin-port/admin.css?v=20261223">
  <script>try{if(localStorage.getItem("admin_dark")==="1")document.documentElement.classList.add("admin-dark");}catch(e){}</script>
</head>
<body>
  <!-- 首屏加载骨架：布局挂载后由 layout.js 移除 -->
  <div id="boot-splash" style="position:fixed;inset:0;z-index:99998;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;background:#f0f2f5;transition:opacity .15s;">
    <style>@keyframes bootSpin{to{transform:rotate(360deg)}}</style>
    <div style="width:36px;height:36px;border:3px solid #e2e6ef;border-top-color:#667eea;border-radius:50%;animation:bootSpin .8s linear infinite;"></div>
    <div style="font-size:13px;color:#8a93a6;">加载中…</div>
  </div>
  <script>window.addEventListener('load',function(){setTimeout(function(){var s=document.getElementById('boot-splash');if(s){s.style.opacity='0';setTimeout(function(){s.remove()},180);}},3500);});</script>

  <div id="app">
    <div id="layout-container"></div>
  </div>
  <script src="/static/libs/vue/3.5.34/vue.global.prod.js"></script>
  <script src="/static/libs/element-plus/index.full.js"></script>
  <script src="/static/libs/element-plus-icons/index.iife.min.js"></script>
  <script src="js/config.js"></script>
  <script src="js/locale-zh.js"></script>
  <script src="js/store.js"></script>
  <script src="js/request.js"></script>
  <script src="js/layout.js"></script>
  <script type="importmap">${IMPORT_MAP}</script>
  <!-- 页面组件由 admin/src/views 下的 Vue 页面编译而来（tool/admin-port/build.mjs），与 /admin/ 保持同一份模板/样式/功能 -->
  <script type="module">
    import View from './js/admin-port/views/${view}.js';
    import { mountAdminView } from './js/admin-port/runtime.js';
    RskyCMSAdmin.store.checkAuth();
    RskyCMSAdmin.layout.injectLayout().then(function (ctx) {
      /* 先拿到登录信息（含权限编码）再挂载，保证 v-permission 判断与 /admin/ 一致 */
      RskyCMSAdmin.store.fetchUserInfo().catch(function () {}).then(function () {
        mountAdminView(View, ctx.contentContainer);
      });
    });
  </script>
</body>
</html>
`
}

const only = process.argv[2] ? process.argv[2].split(',') : null

for (const [name, view] of Object.entries(PAGE_VIEW_MAP)) {
  if (only && !only.includes(name)) continue
  const htmlFile = path.join(cdnDir, name + '.html')
  if (!fs.existsSync(htmlFile)) {
    console.log('[shells] 跳过（文件不存在）', name + '.html')
    continue
  }
  if (!fs.existsSync(path.join(cdnDir, 'js', 'admin-port', 'views', view + '.js'))) {
    console.log('[shells] 警告：视图产物不存在', view + '.js', '→ 跳过', name + '.html')
    continue
  }
  const old = fs.readFileSync(htmlFile, 'utf8')
  const m = old.match(/<title>([\s\S]*?)<\/title>/)
  const title = m ? m[1] : name
  fs.writeFileSync(htmlFile, buildShell({ title, view }), 'utf8')
  console.log('[shells] 已重写', name + '.html', '→', view)
}