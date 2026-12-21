// 路由配置文件：定义应用的路由规则、导航守卫及权限验证逻辑

import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw } from 'vue-router'
import NProgress from 'nprogress'
import 'nprogress/nprogress.css'

import { generateAdminAutoRoutes } from './auto-routes'

// NProgress 配置
NProgress.configure({
  showSpinner: false,
  trickleSpeed: 120,
  speed: 360,
  minimum: 0.12
})

// 手动定义的基础路由
const manualBaseRoutes: RouteRecordRaw[] = [
  // 登录页面（公开访问，无需认证）
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue'),
    meta: { title: '登录', public: true }
  },
  // 主布局路由（含子路由）
  {
    path: '/',
    name: 'Layout',
    component: () => import('../views/Layout.vue'),
    redirect: '/dashboard',
    children: [
      // 仪表盘页面
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('../views/Dashboard.vue'),
        meta: { title: '仪表盘' }
      },
      // 管理员列表页
      {
        path: 'admin/list',
        name: 'AdminList',
        component: () => import('../views/AdminList.vue'),
        meta: { title: '管理员管理' }
      },
      // 管理员个人资料页
      {
        path: 'admin/profile',
        name: 'AdminProfile',
        component: () => import('../views/AdminProfile.vue'),
        meta: { title: '管理员资料' }
      },
      // 角色管理页
      {
        path: 'role/list',
        name: 'RoleList',
        component: () => import('../views/RoleList.vue'),
        meta: { title: '角色管理' }
      },
      // 菜单管理页
      {
        path: 'menu/list',
        name: 'MenuList',
        component: () => import('../views/MenuList.vue'),
        meta: { title: '菜单管理' }
      },
      // 系统配置页
      {
        path: 'config/list',
        name: 'ConfigList',
        component: () => import('../views/ConfigList.vue'),
        meta: { title: '系统配置' }
      },
      // 模块管理页
      {
        path: 'module/list',
        name: 'ModuleList',
        component: () => import('../views/ModuleList.vue'),
        meta: { title: '模块管理' }
      },
      // 前台栏目管理页
      {
        path: 'nav/list',
        name: 'NavList',
        component: () => import('../views/NavList.vue'),
        meta: { title: '前台栏目管理' }
      },
      // 用户管理页
      {
        path: 'user/list',
        name: 'UserList',
        component: () => import('../views/UserList.vue'),
        meta: { title: '用户管理' }
      },
      // 操作日志页
      {
        path: 'operation-log/list',
        name: 'OperationLogList',
        component: () => import('../views/OperationLogList.vue'),
        meta: { title: '操作日志' }
      },
      // 系统用户页（重定向到用户管理）
      {
        path: 'system/user',
        name: 'SystemUser',
        redirect: '/user/list',
        meta: { title: '用户管理' }
      },
    ]
  },
  // 404错误页面
  {
    path: '/404',
    name: 'NotFound',
    component: () => import('../views/ErrorPage.vue'),
    meta: { title: '页面未找到', public: true }
  },
  // 500服务器错误页面
  {
    path: '/500',
    name: 'ServerError',
    component: () => import('../views/ErrorPage.vue'),
    meta: { title: '服务器错误', public: true },
    props: { code: 500, title: '服务器错误', description: '抱歉，服务器遇到了问题，请稍后重试。' }
  },
  // 通配符路由：未匹配的路径重定向到404
  {
    path: '/:pathMatch(.*)*',
    redirect: '/404'
  }
]

// 生成模块自动路由
const autoModuleRoutes = generateAdminAutoRoutes({
  debug: import.meta.env.VITE_ENABLE_ROUTE_LOG === 'true',
  modulePrefix: 'module',
  excludeModules: [],
  excludeFiles: []
})

// 将自动路由合并到 Layout 子路由中
const layoutRoute = manualBaseRoutes.find(route => route.name === 'Layout')
if (layoutRoute && layoutRoute.children) {
  layoutRoute.children.push(...autoModuleRoutes)
}

// 调试模式下输出路由统计信息
if (import.meta.env.VITE_ENABLE_ROUTE_LOG === 'true') {
  console.log(`[AdminRouter] 路由配置完成：基础 ${manualBaseRoutes.length} 条，模块 ${autoModuleRoutes.length} 条`)
}

// 创建路由实例
const router = createRouter({
  history: createWebHistory(import.meta.env.VITE_BASE_PATH || '/'),
  routes: manualBaseRoutes,
  // 路由切换时的滚动行为：优先恢复上次位置，否则回到顶部
  scrollBehavior(_to, _from, savedPosition) {
    if (savedPosition) return savedPosition
    return { top: 0 }
  }
})

/**
 * 暴露清空缓存的函数给 stores/user.ts 的 logout() 调用
 * 兼容保留：本地解码验证无缓存，保留导出避免破坏调用方
 */
export function clearAuthCache(): void {
  // 本地 JWT 解码为无状态验证，无需清理缓存
}

/**
 * 本地解码 JWT 检查是否过期（同步、零网络开销）
 *
 * 性能优化：路由守卫不再调用 /auth/info 接口阻塞导航，
 * 仅解析 JWT payload 的 exp 字段判断过期。
 * 真正的鉴权（验签、黑名单、权限）仍由后端中间件在每个 API 请求中完成，
 * Token 失效时 axios 拦截器捕获 401 并跳转登录页。
 *
 * @returns token 存在且未过期返回 true
 */
function validateToken(): boolean {
  const token = localStorage.getItem('token')
  if (!token) return false
  try {
    const parts = token.split('.')
    if (parts.length !== 3) return false
    // base64url → base64 → JSON（浏览器原生 atob，兼容 - _ 字符）
    const base64 = parts[1].replace(/-/g, '+').replace(/_/g, '/')
    const payload = JSON.parse(decodeURIComponent(
      atob(base64).split('').map(c => '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2)).join('')
    ))
    // exp 为秒级 Unix 时间戳
    if (typeof payload.exp !== 'number' || payload.exp < Math.floor(Date.now() / 1000)) {
      return false
    }
    return true
  } catch {
    return false
  }
}

// 路由加载状态（响应式），供外部组件使用
let routeLoading = ref(false)

// 全局前置守卫：处理权限验证
// 性能优化：本地同步校验 token，不发起网络请求，路由切换零阻塞
// Vue Router 4 返回值风格：next() → return，next('/login') → return '/login'
router.beforeEach((to) => {
  // 设置路由加载状态
  routeLoading.value = true
  // 启动 NProgress
  NProgress.start()

  // 公开页面直接放行，无需认证
  if (to.meta.public) {
    return
  }
  // 本地校验 Token：不存在或已过期则跳转登录页
  if (!validateToken()) {
    localStorage.removeItem('token')
    return '/login'
  }
})

// 导航异常（如 chunk 加载失败）时结束进度条，避免一直转圈
router.onError(() => {
  NProgress.done()
  routeLoading.value = false
})

// 全局后置钩子：更新页面标题
router.afterEach((to, _from) => {
  // 完成 NProgress
  NProgress.done()
  // 重置路由加载状态
  routeLoading.value = false
  
  // 根据路由meta中的title设置浏览器标签页标题
  const title = to.meta?.title
  if (title) {
    document.title = `${title} - RSKY CMS 管理后台`
  }
})

// 导出路由加载状态供外部使用
export { routeLoading }
// 导出路由实例
export default router
