// 路由配置文件：定义应用的路由规则、导航守卫及权限验证逻辑

import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw } from 'vue-router'
import NProgress from 'nprogress'
import 'nprogress/nprogress.css'
import axios from 'axios'
import config from '@/config'
import { generateAdminAutoRoutes } from './auto-routes'

// NProgress 配置
NProgress.configure({ 
  showSpinner: false,
  speed: 800,
  minimum: 0.1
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

// Token 验证结果缓存
// 修复 P0-8: 增加 TTL，避免永久缓存导致后端吊销后用户仍可访问
interface AuthCache {
  valid: boolean
  expireAt: number
}
let authCheckResult: AuthCache | null = null
// 缓存有效期：5 分钟（修复 P0-8）
const AUTH_CACHE_TTL = 5 * 60 * 1000

// 跨标签页同步：监听 storage 事件，当其他标签页修改 token 时清理本标签页缓存
// 修复 P0-8: 多标签页 token 状态保持一致
if (typeof window !== 'undefined') {
  window.addEventListener('storage', (e) => {
    if (e.key === 'token') {
      authCheckResult = null
    }
  })
}

/**
 * 暴露清空缓存的函数给 stores/user.ts 的 logout() 调用
 * 修复 P0-8: 用户主动登出时清理缓存
 */
export function clearAuthCache(): void {
  authCheckResult = null
}

// 验证Token是否有效
async function validateToken(): Promise<boolean> {
  // 修复 P0-8: 检查缓存是否在有效期内
  if (authCheckResult && Date.now() < authCheckResult.expireAt) {
    return authCheckResult.valid
  }

  // 从本地存储获取Token
  const token = localStorage.getItem('token')
  if (!token) {
    authCheckResult = { valid: false, expireAt: Date.now() + AUTH_CACHE_TTL }
    return false
  }

  // 向后端发送请求验证Token有效性
  try {
    const response = await axios.get(config.api.baseURL + '/auth/info', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
    const valid = !!(response.data && response.data.data)
    authCheckResult = { valid, expireAt: Date.now() + AUTH_CACHE_TTL }
    return valid
  } catch (error) {
    // 验证失败，清除Token并标记无效
    authCheckResult = { valid: false, expireAt: Date.now() + AUTH_CACHE_TTL }
    localStorage.removeItem('token')
    return false
  }
}

// 路由加载状态（响应式），供外部组件使用
let routeLoading = ref(false)

// 全局前置守卫：处理权限验证
router.beforeEach(async (to, _from, next) => {
  // 设置路由加载状态
  routeLoading.value = true
  // 启动 NProgress
  NProgress.start()
  
  // 公开页面直接放行，无需认证
  if (to.meta.public) {
    next()
    return
  }
  // 检查本地是否存在Token，不存在则跳转登录页
  const token = localStorage.getItem('token')
  if (!token) {
    authCheckResult = null
    next('/login')
    return
  }
  // 从登录页进入时，重置验证缓存以重新校验
  if (_from.path === '/login') {
    authCheckResult = null
  }
  // 修复 P0-8: 检查缓存有效期，过期则重置
  if (authCheckResult && Date.now() >= authCheckResult.expireAt) {
    authCheckResult = null
  }
  // 有缓存结果时直接使用，避免重复请求
  if (authCheckResult) {
    next(authCheckResult.valid ? undefined : '/login')
    return
  }
  // 无缓存时调用接口验证Token
  try {
    const isValid = await validateToken()
    next(isValid ? undefined : '/login')
  } catch (error) {
    next('/login')
  }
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
