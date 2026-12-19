/**
 * 前台路由配置
 * 
 * 采用混合模式：手动路由 + 自动路由
 * - 手动路由：特殊页面（登录、注册等需要自定义配置）
 * - 自动路由：通过文件系统扫描自动生成（遵循命名规范的页面）
 * 
 * 新增页面：
 * - 根级页面：在 views/ 目录下新建 .vue 文件即可
 * - 模块页面：在 views/modules/{模块名}/ 目录下新建 .vue 文件即可
 * - 路由会自动生成和注册
 * 
 * 调试说明：
 * - 控制台过滤 [Router] 查看路由初始化日志
 * - 控制台过滤 [RouteGuard] 查看路由跳转日志
 * - 在浏览器控制台执行 getAvailableRoutes() 查看所有可用路由
 */
import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw } from 'vue-router'
import { generateAutoRoutes, getAvailableRoutes } from './auto-routes'
import { initRouteDebugger } from './debug'
import { accessGuard } from '@/utils/accessGuard'
import { useWechatShare } from '@/composables/useWechatShare'

const enableRouteLog = import.meta.env.VITE_ENABLE_ROUTE_LOG === 'true'

if (enableRouteLog) {
  console.log('[Router] 🚀 开始初始化路由配置...')
  console.log('[Router] 🌐 当前环境:', import.meta.env.MODE)
  console.log('[Router] 📍 基础路径:', import.meta.env.VITE_BASE_PATH || '/')
}

/**
 * 手动定义的特殊路由
 * 这些路由需要自定义配置(如自定义路径、权限控制等)
 * 按插件名分组,方便集中批量修改和移除
 */
const manualRoutes: RouteRecordRaw[] = [
  // ==========================================================================
  // 【system】- 系统基础路由
  // ==========================================================================
  // 登录页面(公开访问)
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue'),
    meta: { title: '登录', public: true }
  },
  // 注册页面(公开访问)
  {
    path: '/register',
    name: 'Register',
    component: () => import('../views/Register.vue'),
    meta: { title: '注册', public: true }
  },
  // 用户中心(需要登录)
  {
    path: '/user',
    name: 'UserCenter',
    component: () => import('../views/UserCenter.vue'),
    meta: { title: '用户中心', requiresAuth: true }
  },
  // ==========================================================================
  // 【alias】- 插件简写路由别名(指向module下的详情页)
  // ==========================================================================
  {
    path: '/page/:slug',
    name: 'PageAlias',
    redirect: (to) => `/module/page/page-detail/${to.params.slug}`,
    meta: { title: '单页详情' }
  },
  {
    path: '/content/:slug',
    name: 'ContentAlias',
    redirect: (to) => `/module/content/content-detail/${to.params.slug}`,
    meta: { title: '内容详情' }
  }
]

if (enableRouteLog) {
  console.log('[Router] 📝 手动路由数量:', manualRoutes.length)
  console.log('[Router] 📋 手动路由列表:')
  manualRoutes.forEach(route => {
    console.log(`  - ${route.path.padEnd(30)} -> ${String(route.name)}`)
  })
}

/**
 * 自动生成的路由
 * 通过扫描 views 目录下的 .vue 文件自动生成
 * 包括：
 * - views/Home.vue -> /
 * - views/NotFound.vue -> /:pathMatch(.*)*
 * - views/modules 下的所有 .vue 文件 -> /module/{模块代码}/{组件名称}
 */
if (enableRouteLog) {
  console.log('[Router] 🔍 开始生成自动路由...')
}
const autoRoutes = generateAutoRoutes({
  debug: enableRouteLog,
  // 修复(2026-12-17): RouteTest 为开发测试页，不进入生产路由
  excludeFiles: ['Login', 'Register', 'UserCenter', 'RouteTest'],
  modulePrefix: 'module'
})

/**
 * 合并路由配置
 * 顺序：手动路由 -> 自动路由 -> 404路由
 */
const routes: RouteRecordRaw[] = [
  ...manualRoutes,
  ...autoRoutes.filter(route => {
    // 过滤掉已在手动路由中定义的页面
    const manualNames = manualRoutes.map(r => r.name)
    const isDuplicate = manualNames.includes(route.name)
    
    if (enableRouteLog && isDuplicate) {
      console.log(`[Router] ⏭️ 过滤重复路由: ${String(route.name)} (${route.path})`)
    }
    
    return !isDuplicate
  })
]

if (enableRouteLog) {
  console.log('[Router] ✅ 路由配置完成')
  console.log('[Router] 📊 路由统计:')
  console.log(`  - 手动路由: ${manualRoutes.length} 条`)
  console.log(`  - 自动路由: ${autoRoutes.length} 条`)
  console.log(`  - 过滤重复: ${autoRoutes.length - routes.length + manualRoutes.length} 条`)
  console.log(`  - 最终路由: ${routes.length} 条`)

  console.log('[Router] 📋 完整路由列表:')
  routes.forEach((route, index) => {
    const meta = route.meta as any
    const authIcon = meta?.public ? '🔓' : meta?.requiresAuth ? '🔒' : '🔓'
    console.log(`  ${index + 1}. ${authIcon} ${route.path.padEnd(40)} -> ${String(route.name)}${meta?.module ? ` [${meta.module}]` : ''}`)
  })
}

// 将路由列表挂载到 window 方便调试
if (enableRouteLog) {
  ;(window as any).getAvailableRoutes = getAvailableRoutes
  ;(window as any).__routes__ = routes
  console.log('[Router] 💡 调试提示: 在控制台输入 getAvailableRoutes() 查看所有路由')
}

export { routes }

/**
 * 创建路由实例
 */
if (enableRouteLog) {
  console.log('[Router] 🏗️ 创建路由实例...')
}
const router = createRouter({
  history: createWebHistory(import.meta.env.VITE_BASE_PATH || '/'),
  routes,
  scrollBehavior(_to, _from, savedPosition) {
    if (savedPosition) {
      if (enableRouteLog) {
        console.log('[Router] 📜 恢复滚动位置:', savedPosition)
      }
      return savedPosition
    } else {
      return { top: 0 }
    }
  }
})

/**
 * 全局前置导航守卫
 * 实现路由跳转日志、权限控制和会员组验证
 */
router.beforeEach(async (to, from) => {
  if (enableRouteLog) {
    console.group('[RouteGuard][beforeEach] 路由跳转')
    console.log('📍 来源:', {
      name: from.name,
      path: from.path,
      fullPath: from.fullPath
    })
    console.log('🎯 目标:', {
      name: to.name,
      path: to.path,
      fullPath: to.fullPath,
      meta: to.meta
    })

    // 检查路由是否存在
    if (!to.matched.length) {
      console.warn('⚠️ 路由未匹配:', to.path)
    }

    // 路由匹配详情
    console.log('🔍 匹配详情:')
    to.matched.forEach((record, index) => {
      console.log(`  ${index + 1}. ${record.path} (name: ${String(record.name ?? '匿名')})`)
    })
  }

  // 执行权限守卫检查（返回值风格：返回路由地址表示重定向，undefined 表示放行）
  const redirect = await accessGuard(to, from)

  if (redirect) {
    if (enableRouteLog) {
      console.log('↩️ 权限守卫重定向:', redirect)
      console.groupEnd()
    }
    return redirect
  }

  if (enableRouteLog) {
    console.log('✅ 路由守卫放行')
    console.groupEnd()
  }
})

/**
 * 全局后置守卫
 */
router.afterEach((to, from) => {
  // 修复(2026-12-17): 页面标题更新与日志开关解耦，生产环境也必须更新标题
  const title = to.meta?.title
  if (title) {
    document.title = `${title} - RSKY CMS`
  }
  if (enableRouteLog) {
    console.log(`[RouteGuard][afterEach] ✅ 路由跳转完成: ${from.path} → ${to.path}`)
    if (title) {
      console.log(`[RouteGuard][afterEach] 🏷️  页面标题: ${title} - RSKY CMS`)
    }
  }

  // 延迟调用 useWechatShare 避免阻塞路由导航（用 queueMicrotask 让 afterEach 立即返回）
  // 改为静态导入：useWechatShare 已被 App.vue/Home.vue 静态加载，动态 import() 无法分块
  // （Vite 警告），且 ES 模块系统能正确处理 router ↔ request ↔ router 的循环引用
  queueMicrotask(() => {
    try {
      const { onRouteChange } = useWechatShare()
      onRouteChange()
    } catch (e) {
      // 静默忽略加载失败
    }
  })
  
  // 路由匹配诊断信息
  if (import.meta.env.DEV) {
    const matchedRoute = router.getRoutes().find(r => r.name === to.name)
    if (matchedRoute) {
      console.log(`[RouteGuard][afterEach] 🔍 路由组件:`, matchedRoute.components?.default)
    } else {
      console.warn(`[RouteGuard][afterEach] ⚠️ 未找到匹配的路由: ${String(to.name)}`)
    }
  }
})

/**
 * 路由错误处理
 */
router.onError((error) => {
  const enableRequestLog = import.meta.env.VITE_ENABLE_REQUEST_LOG === 'true'
  if (enableRequestLog) {
    console.error('[Router][Error] ❌ 路由加载错误:', error)
    console.error('[Router][Error] 📄 错误详情:', {
      message: error.message,
      stack: error.stack
    })
  }
})

if (enableRouteLog) {
  console.log('[Router] ✅ 路由实例创建完成')
  console.log('[Router] 💡 提示: 刷新页面可查看完整的路由初始化日志')
}

// 初始化路由调试工具（仅日志开启时）
if (enableRouteLog) {
  initRouteDebugger(router)
}

export default router
