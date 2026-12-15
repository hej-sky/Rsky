/**
 * 路由配置测试
 * 
 * 验证所有路由是否正确配置
 */
import { describe, it, expect, beforeAll } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'

beforeAll(() => {
  const localStorageMock = (() => {
    let store: Record<string, string> = {}
    return {
      getItem: (key: string) => store[key] ?? null,
      setItem: (key: string, value: string) => { store[key] = value },
      removeItem: (key: string) => { delete store[key] },
      clear: () => { store = {} },
      get length() { return Object.keys(store).length },
      key: (index: number) => Object.keys(store)[index] ?? null,
    }
  })()
  Object.defineProperty(globalThis, 'localStorage', { value: localStorageMock })
  Object.defineProperty(globalThis, 'sessionStorage', { value: localStorageMock })
})

describe('Router Configuration', () => {
  let routes: any[]

  it('should import routes without errors', async () => {
    const routerModule = await import('../router')
    routes = routerModule.routes
    expect(routes).toBeDefined()
    expect(Array.isArray(routes)).toBe(true)
  }, 20000)

  it('should have all required plugin routes', async () => {
    if (!routes) {
      const routerModule = await import('../router')
      routes = routerModule.routes
    }
    const pluginRoutes = [
      { path: '/module/content/content-list', name: 'ContentList' },
      { path: '/module/content/content-detail/:id', name: 'ContentDetail' },
      { path: '/module/page/page-list', name: 'PageList' },
      { path: '/module/page/page-detail/:id', name: 'PageDetail' },
      { path: '/module/guestbook/guestbook', name: 'Guestbook' },
      { path: '/module/advert/advert-list', name: 'AdvertList' },
      { path: '/module/friendlink/friendlink-list', name: 'FriendlinkList' },
      { path: '/module/tag/tag-list', name: 'TagList' }
    ]

    pluginRoutes.forEach(expectedRoute => {
      const route = routes.find(r => r.path === expectedRoute.path)
      expect(route).toBeDefined()
      expect(route?.name).toBe(expectedRoute.name)
    })
  })

  it('should have core routes', async () => {
    if (!routes) {
      const routerModule = await import('../router')
      routes = routerModule.routes
    }
    const coreRoutes = ['/', '/login', '/register', '/user']
    
    coreRoutes.forEach(path => {
      const route = routes.find(r => r.path === path)
      expect(route).toBeDefined()
    })
  })

  it('should have 404 fallback route', async () => {
    if (!routes) {
      const routerModule = await import('../router')
      routes = routerModule.routes
    }
    const notFoundRoute = routes.find(r => r.path === '/:pathMatch(.*)*')
    expect(notFoundRoute).toBeDefined()
    expect(notFoundRoute?.name).toBe('NotFound')
  })

  it('should create router instance without errors', async () => {
    if (!routes) {
      const routerModule = await import('../router')
      routes = routerModule.routes
    }
    expect(() => {
      createRouter({
        history: createWebHistory(),
        routes
      })
    }).not.toThrow()
  })
})
