/**
 * admin-cdn 移植页面挂载运行时
 *
 * 用法（页面内 <script type="module">）：
 *   import View from './js/admin-port/views/TagList.js'
 *   import { mountAdminView } from './js/admin-port/runtime.js'
 *   RskyCMSAdmin.store.checkAuth()
 *   RskyCMSAdmin.store.fetchUserInfo()
 *   RskyCMSAdmin.layout.injectLayout().then(({ contentContainer }) => {
 *     mountAdminView(View, contentContainer)
 *   })
 */
;(function () {
  var RskyCMSAdmin = (window.RskyCMSAdmin = window.RskyCMSAdmin || {})

  /* v-permission 指令：与 admin/src/directives/permission.ts 行为一致（CSS 隐藏而非摘 DOM） */
  var originalDisplay = new WeakMap()

  function getPermissions() {
    try {
      return JSON.parse(localStorage.getItem('admin_permissions') || '[]') || []
    } catch (e) {
      return []
    }
  }

  function hasPermission(code) {
    var list = getPermissions()
    if (list.indexOf('*') >= 0) return true
    return list.indexOf(code) >= 0
  }

  function check(binding) {
    var value = binding && binding.value
    if (typeof value === 'string') return hasPermission(value)
    if (Array.isArray(value)) return value.some(function (c) { return hasPermission(c) })
    if (value && typeof value === 'object') {
      var code = value.code
      var type = value.type || 'any'
      if (typeof code === 'string') return hasPermission(code)
      if (Array.isArray(code)) {
        return type === 'all'
          ? code.every(function (c) { return hasPermission(c) })
          : code.some(function (c) { return hasPermission(c) })
      }
    }
    return true
  }

  function apply(el, binding) {
    if (!originalDisplay.has(el)) originalDisplay.set(el, el.style.display || '')
    if (check(binding)) {
      el.style.display = originalDisplay.get(el) || ''
    } else {
      el.style.display = 'none'
    }
  }

  var permissionDirective = {
    mounted: function (el, binding) { apply(el, binding) },
    updated: function (el, binding) { apply(el, binding) },
  }

  function mountAdminView(View, container) {
    var Vue = window.Vue
    var ElementPlus = window.ElementPlus
    var app = Vue.createApp(View)
    app.use(ElementPlus, { locale: RskyCMSAdmin.locale })
    if (RskyCMSAdmin.layout && typeof RskyCMSAdmin.layout.registerGlobalIcons === 'function') {
      app.use(RskyCMSAdmin.layout.registerGlobalIcons)
    }
    app.directive('permission', permissionDirective)
    app.config.errorHandler = function (err) {
      console.error('[admin-port] 页面渲染出错:', err)
    }
    app.mount(container)
    return app
  }

  RskyCMSAdmin.port = {
    mount: mountAdminView,
    permissionDirective: permissionDirective,
  }
})()

export function mountAdminView(View, container) {
  return window.RskyCMSAdmin.port.mount(View, container)
}
export function permissionDirective() {
  return window.RskyCMSAdmin.port.permissionDirective
}