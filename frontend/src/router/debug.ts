/**
 * 路由调试工具
 * 
 * 此脚本会在浏览器控制台提供路由调试功能
 * 在开发模式下自动加载
 * 
 * 使用方法：
 * 1. 打开浏览器控制台 (F12)
 * 2. 输入以下命令：
 *    - debugRoutes()           - 显示所有路由详情
 *    - findRoute('关键词')     - 搜索包含关键词的路由
 *    - testRoute('路径')       - 测试导航到指定路径
 *    - showRouteHistory()      - 显示路由跳转历史
 */

import type { Router } from 'vue-router'

let routeHistory: Array<{
  from: string
  to: string
  timestamp: number
}> = []

/**
 * 初始化路由调试工具
 */
export function initRouteDebugger(router: Router) {
  if (import.meta.env.VITE_ENABLE_DEBUG_TOOL !== 'true') {
    return
  }

  console.log('%c[RouteDebugger] 🛠️ 路由调试工具已加载', 'color: #3498db; font-weight: bold')
  console.log('[RouteDebugger] 💡 可用命令:')
  console.log('  - debugRoutes()            - 显示所有路由详情')
  console.log('  - findRoute("关键词")       - 搜索路由')
  console.log('  - testRoute("路径")         - 测试导航')
  console.log('  - showRouteHistory()       - 显示跳转历史')
  console.log('  - getRouteStats()          - 显示路由统计')

  // 将函数挂载到 window
  ;(window as any).debugRoutes = () => debugRoutes(router)
  ;(window as any).findRoute = (keyword: string) => findRoute(router, keyword)
  ;(window as any).testRoute = (path: string) => testRoute(router, path)
  ;(window as any).showRouteHistory = () => showRouteHistory()
  ;(window as any).getRouteStats = () => getRouteStats(router)

  // 监听路由跳转并记录历史
  router.afterEach((to, from) => {
    routeHistory.push({
      from: from.fullPath,
      to: to.fullPath,
      timestamp: Date.now()
    })
    
    // 只保留最近 50 条记录
    if (routeHistory.length > 50) {
      routeHistory = routeHistory.slice(-50)
    }
  })
}

/**
 * 显示所有路由详情
 */
function debugRoutes(router: Router) {
  console.group('%c📋 路由详情', 'color: #2c3e50; font-weight: bold; font-size: 14px')
  
  const routes = router.getRoutes()
  console.log(`总计: ${routes.length} 条路由\n`)

  routes.forEach((route, index) => {
    const icon = route.path.includes('pathMatch') ? '🚫' : 
                 (route.meta as any)?.public ? '🔓' : '🔒'
    
    console.log(`${index + 1}. ${icon} ${route.path}`)
    console.log(`   Name: ${route.name || '(匿名)'}`)
    console.log(`   Meta:`, route.meta)
    console.log(`   Components:`, route.components ? Object.keys(route.components) : [])
    console.log('')
  })

  console.groupEnd()
}

/**
 * 搜索包含关键词的路由
 */
function findRoute(router: Router, keyword: string) {
  const routes = router.getRoutes()
  const keywordLower = keyword.toLowerCase()

  const matched = routes.filter(route => {
    const pathMatch = route.path.toLowerCase().includes(keywordLower)
    const nameMatch = String(route.name).toLowerCase().includes(keywordLower)
    return pathMatch || nameMatch
  })

  console.group(`%c🔍 搜索路由: "${keyword}"`, 'color: #e74c3c; font-weight: bold')
  console.log(`找到 ${matched.length} 条匹配的路由\n`)

  if (matched.length === 0) {
    console.log('❌ 未找到匹配的路由')
  } else {
    matched.forEach((route, index) => {
      console.log(`${index + 1}. ${route.path.padEnd(40)} -> ${route.name}`)
    })
  }

  console.groupEnd()
  return matched
}

/**
 * 测试导航到指定路径
 */
function testRoute(router: Router, path: string) {
  console.group(`%c🧪 测试导航: ${path}`, 'color: #27ae60; font-weight: bold')
  
  const routes = router.getRoutes()
  const matched = router.resolve(path)

  console.log('目标路径:', path)
  console.log('匹配结果:', matched)
  console.log('匹配的路由:', matched.matched.map(r => r.name))

  if (matched.matched.length === 0) {
    console.error('❌ 未找到匹配的路由！')
    console.log('💡 提示: 使用 findRoute() 搜索可用路由')
  } else {
    console.log('✅ 路由匹配成功')
    console.log('正在导航...')
    router.push(path)
  }

  console.groupEnd()
}

/**
 * 显示路由跳转历史
 */
function showRouteHistory() {
  console.group('%c📜 路由跳转历史', 'color: #9b59b6; font-weight: bold')
  
  if (routeHistory.length === 0) {
    console.log('暂无跳转记录')
  } else {
    console.log(`最近 ${routeHistory.length} 条跳转记录:\n`)
    routeHistory.forEach((record, index) => {
      const time = new Date(record.timestamp).toLocaleTimeString()
      console.log(`${index + 1}. [${time}] ${record.from} → ${record.to}`)
    })
  }

  console.groupEnd()
  return routeHistory
}

/**
 * 显示路由统计信息
 */
function getRouteStats(router: Router) {
  const routes = router.getRoutes()
  const publicRoutes = routes.filter(r => (r.meta as any)?.public)
  const authRoutes = routes.filter(r => (r.meta as any)?.requiresAuth)
  const moduleRoutes = routes.filter(r => (r.meta as any)?.module)

  console.group('%c📊 路由统计', 'color: #f39c12; font-weight: bold')
  console.log('总计:', routes.length)
  console.log('公开路由:', publicRoutes.length)
  console.log('需要登录:', authRoutes.length)
  console.log('模块路由:', moduleRoutes.length)
  
  // 按模块分组统计
  const moduleCount: Record<string, number> = {}
  moduleRoutes.forEach(route => {
    const module = (route.meta as any)?.module
    if (module) {
      moduleCount[module] = (moduleCount[module] || 0) + 1
    }
  })

  console.log('\n模块路由分布:')
  Object.entries(moduleCount).forEach(([module, count]) => {
    console.log(`  - ${module}: ${count} 条`)
  })

  console.groupEnd()
}
