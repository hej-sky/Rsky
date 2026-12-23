/**
 * admin-cdn 移植版 vue-router 垫片
 *
 * admin-cdn 是多页 iframe 架构（同一份代码同时用于 /admin/ 的 Vue SPA），
 * 这里把 useRouter/useRoute 映射到「按页面路径映射表切页面」：
 * - useRoute().path 返回该 html 对应的后台菜单路径（如 /module/tag/list）
 * - useRoute().query 读取当前 URL 查询串
 * - router.push('/xxx') 按 RskyCMSAdmin.PATH_FILE_MAP 找到目标 html；在多页签框架内
 *   通过 window.openFrameTab 打开新页签，独立访问时直接跳转
 */
import { reactive } from 'vue'

function pathFileMap() {
  return (window.RskyCMSAdmin && window.RskyCMSAdmin.PATH_FILE_MAP) || {}
}

function reverseMap() {
  const map = pathFileMap()
  const rev = {}
  Object.keys(map).forEach((p) => {
    const f = map[p]
    if (f && !rev[f]) rev[f] = p
  })
  return rev
}

function currentFile() {
  return (window.location.pathname.split('/').pop() || 'index.html')
}

function parseQuery(search) {
  const q = {}
  try {
    new URLSearchParams(search || '').forEach((v, k) => { q[k] = v })
  } catch (e) { /* ignore */ }
  return q
}

const routeState = reactive({
  path: '',
  fullPath: '',
  query: {},
  params: {},
  hash: '',
  name: '',
})

function syncRouteFromLocation() {
  const file = currentFile()
  const rev = reverseMap()
  routeState.path = rev[file] || '/' + file.replace(/\.html$/, '')
  routeState.query = parseQuery(window.location.search)
  routeState.params = {}
  routeState.hash = window.location.hash || ''
  routeState.fullPath = routeState.path + (window.location.search || '')
}

syncRouteFromLocation()

function resolveTarget(target) {
  if (!target) return null
  if (typeof target === 'object') {
    const path = target.path || ''
    const q = target.query || {}
    const qs = Object.keys(q)
      .filter((k) => q[k] !== undefined && q[k] !== null)
      .map((k) => encodeURIComponent(k) + '=' + encodeURIComponent(q[k]))
      .join('&')
    return resolveTarget(path + (qs ? '?' + qs : ''))
  }
  const str = String(target)
  const idx = str.indexOf('?')
  const path = idx >= 0 ? str.slice(0, idx) : str
  const query = idx >= 0 ? str.slice(idx + 1) : ''
  const map = pathFileMap()
  let file = map[path] || null
  if (!file) {
    // 允许 /module/xxx/detail/123 这类带动态段的路径：退化到最后一段静态前缀
    const cleaned = path.replace(/\/[^/]+\/?$/, '')
    if (cleaned && map[cleaned + '/list']) file = map[cleaned + '/list']
  }
  if (!file) return { path, file: null, query }
  return { path, file, query }
}

function navigate(target, replace) {
  const resolved = resolveTarget(target)
  if (!resolved || !resolved.file) {
    console.warn('[admin-port] 未找到页面映射:', target)
    return
  }
  const query = resolved.query ? ('?' + resolved.query) : ''
  const isFrame = window.RSKY_FRAME === true && typeof window.openFrameTab === 'function'
  if (query) {
    // 带查询串（如 codegen 编辑 id）：在当前 iframe 内跳转，保留原页签
    const url = resolved.file + query
    if (isFrame) window.location.href = url
    else if (replace) window.location.replace(url)
    else window.location.href = url
    return
  }
  if (isFrame) {
    window.openFrameTab(resolved.file, resolved.path)
  } else if (replace) {
    window.location.replace(resolved.file)
  } else {
    window.location.href = resolved.file
  }
}

const router = {
  push(target) { navigate(target, false) },
  replace(target) { navigate(target, true) },
  back() { window.history.back() },
  go(n) { window.history.go(n || -1) },
  currentRoute: routeState,
}

export function useRouter() {
  return router
}

export function useRoute() {
  return routeState
}

export function onBeforeRouteLeave() { return () => {} }
export function onBeforeRouteUpdate() { return () => {} }
export function onBeforeRouteEnter() { return () => {} }

export function createRouter() {
  return router
}
export const createWebHistory = () => ({})
export const createWebHashHistory = () => ({})
export const RouterLink = {
  name: 'RouterLink',
  props: { to: { type: [String, Object], default: '' } },
  setup(props, { slots }) {
    return () => {
      const resolved = resolveTarget(props.to)
      const href = resolved && resolved.file ? resolved.file : '#'
      return window.Vue.h('a', { href }, slots.default ? slots.default() : [])
    }
  },
}
export const RouterView = {
  name: 'RouterView',
  setup() {
    return () => null
  },
}

export default router