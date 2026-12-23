# admin-port —— admin-cdn 页面移植流水线

把 `/admin/`（`admin/src/views` 下的 Vue 页面）编译成 `/admin-cdn/` 可直接通过
`<script type="module">` 加载的页面组件，让 admin-cdn 的每个菜单页与 /admin/ 使用**同一份模板、样式和功能**。

之前 admin-cdn 是手写维护的第二套页面，长期与 /admin/ 漂移（字段缺列、少弹窗、旧接口名）。
改成移植后，只要 /admin/ 页面改动，重新跑一次本工具即可同步。

## 目录

```
tool/admin-port/
  build.mjs        编译 admin/src/views → backend/public/admin-cdn/js/admin-port/
  shells.mjs       把 admin-cdn 页面重写为「壳」（PAGE_VIEW_MAP: html → Vue 视图名）
  shims/
    request.js     axios 风格请求（fetch 实现，行为对齐 admin/src/utils/request.ts）
    user-store.js  用户状态（token/userInfo/permissions 与 admin-cdn localStorage 约定一致）
```

## 产物（入库，后端 8000 直接静态托管）

```
backend/public/admin-cdn/js/admin-port/
  views/<View>.js      每个菜单页的 Vue 组件（默认导出）
  chunks/*.js          共享代码块（composables / api / 自定义组件 / quill 等）
  style.css            所有页面样式合集（含 SFC scoped 样式）
  admin.css            admin/src/styles/index.css 拷贝（全局设计规范）
  runtime.js           挂载运行时：createApp + ElementPlus + v-permission 指令
  shims/vue.js         自动生成：把 window.Vue 以 ESM 具名导出（importmap 目标）
  shims/element-plus.js
  shims/icons.js
  shims/vue-router.js  多页架构下的 useRouter/useRoute 垫片（router.push → 切 html 页/开页签）
```

页面壳（`backend/public/admin-cdn/*.html`）：加载公共脚本后通过 importmap + module script
挂载对应视图，不再手写业务模板。

## 用法

```bash
# 1) /admin/ 页面有改动后重新编译（依赖 admin/node_modules：vite / @vitejs/plugin-vue / unplugin-*）
node tool/admin-port/build.mjs

# 2) 新增或调整页面映射时重写页面壳（可只重写指定页面）
node tool/admin-port/shells.mjs
node tool/admin-port/shells.mjs tag-list,content-list
```

## 关键约定

- **externals**：`vue`、`element-plus`、`@element-plus/icons-vue`、`vue-router` 不进包，
  运行时由 importmap 指向 `shims/*.js`（再导出页面已加载的 CDN 全局对象）。
- **路径垫片**：构建时把 `@/utils/request` → `shims/request.js`、`@/stores/user` → `shims/user-store.js`；
  其余 `@/...`（composables、api、components、utils）沿用 admin/src 源码直接打包。
  这样 composables/api/自定义组件与 /admin/ 完全同一份实现。
- **权限**：admin-cdn 的 `store.setUserInfo` 会把 `/auth/info` 返回的 `permissions`
  写入 `localStorage.admin_permissions`；壳在挂载前先 await `fetchUserInfo()`，
  保证 `v-permission` 与 /admin/ 判断一致（否则首次加载按钮会全被隐藏）。
- **路由**：`useRoute().path` 取 html 文件在 `PATH_FILE_MAP` 里的反向菜单路径
  （如 `wechat-config-base.html` → `/module/wechat/config-base`，ModuleConfig.vue 靠它解析模块编码）；
  `router.push('/module/xxx/list')` → 查 `PATH_FILE_MAP` 得 html，在多页签框架内调 `openFrameTab`，
  带查询串（如 codegen 编辑 id）则在当前 iframe 内跳转。
- **未纳入移植的页面**：`index.html`（多页签框架）、`login.html`、`module-config-base.html`、
  `content-api-rule-form.html`、`customapi-form.html`（/admin/ 已改为列表页内弹窗，不再有独立表单页）。
- **admin-layui**：仍是 Layui 手写页面（框架不同，不适用本流水线）。