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

  /* 函数式确认框（ElMessageBox）层级保护：
   * Element Plus 的 ElDialog 每次打开 z-index 递增，而 ElMessageBox 使用独立且偏小的计数；
   * 在弹窗内再弹确认框（如操作日志「清理日志 → 确定清理」）时，确认框会落在 Dialog 下方，
   * 且多次弹窗后层级差距越拉越大。这里在 MessageBox 打开后把它的遮罩提到所有弹窗之上。 */
  function elevateMessageBox() {
    var boxes = document.querySelectorAll('.el-overlay.is-message-box')
    if (!boxes.length) return
    var maxZ = 2000
    var overlays = document.querySelectorAll('.el-overlay')
    for (var i = 0; i < overlays.length; i++) {
      if (overlays[i].classList.contains('is-message-box')) continue
      var z = parseInt(overlays[i].style.zIndex || window.getComputedStyle(overlays[i]).zIndex || 0, 10)
      if (!isNaN(z) && z > maxZ) maxZ = z
    }
    var top = String(maxZ + 10)
    for (var j = 0; j < boxes.length; j++) boxes[j].style.zIndex = top
  }

  function patchMessageBox(ElementPlus) {
    var box = ElementPlus && ElementPlus.ElMessageBox
    if (!box || box.__rskyLayerPatched) return
    box.__rskyLayerPatched = true
    ;['alert', 'confirm', 'prompt'].forEach(function (name) {
      if (typeof box[name] !== 'function') return
      var raw = box[name]
      box[name] = function () {
        var ret = raw.apply(box, arguments)
        /* MessageBox 的 visible watcher 会在 nextTick 用自身计数覆写 zIndex，
         * 因此在微任务、动画帧与短时延时各补一次，确保最终始终置顶 */
        Promise.resolve().then(elevateMessageBox)
        requestAnimationFrame(elevateMessageBox)
        setTimeout(elevateMessageBox, 80)
        return ret
      }
    })
  }

  function mountAdminView(View, container) {
    var Vue = window.Vue
    var ElementPlus = window.ElementPlus
    patchMessageBox(ElementPlus)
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