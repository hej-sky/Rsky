/**
 * 导航跳转工具
 *
 * 目的：打破 request.ts 与 router/index.ts 的静态循环依赖。
 *
 * 背景：
 *   request.ts 需要在 401 时跳转登录页，原来直接 import router；
 *   而 router/index.ts 又会经 accessGuard/stores 间接依赖 request，
 *   形成 request <-> router 循环，导致测试环境 import 超时、
 *   以及部分打包器下初始化顺序不确定。
 *
 * 方案：
 *   由入口（main.ts）在 router 创建后调用 setRouter 注入实例；
 *   request.ts 只依赖本模块，不再静态引用 router。
 *   若注入前就触发跳转（理论上只可能发生在极早期的请求），
 *   回退到 window.location 兜底。
 */
import type { Router } from 'vue-router'

let routerRef: Router | null = null

/**
 * 注入 router 实例（在 main.ts 中调用一次）
 */
export function setRouter(router: Router): void {
  routerRef = router
}

/**
 * 跳转登录页，并保留当前路径作为回跳地址
 *
 * @param redirect 登录成功后的回跳路径（通常为当前 fullPath）
 */
export function redirectToLogin(redirect?: string): void {
  const query = redirect ? { redirect } : undefined

  if (routerRef) {
    routerRef.replace({ path: '/login', query })
    return
  }

  // 兜底：router 尚未注入时使用浏览器跳转
  const search = redirect ? `?redirect=${encodeURIComponent(redirect)}` : ''
  if (typeof window !== 'undefined') {
    window.location.href = `/login${search}`
  }
}