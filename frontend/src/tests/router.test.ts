/**
 * 路由配置测试
 * 
 * 验证所有路由是否正确配置
 */
import { describe, it, expect } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'
import { routes } from '../router'

describe('Router Configuration', () => {
  it('should have correct number of routes', () => {
    expect(routes.length).toBe(14)
  })

  it('should have all required plugin routes', () => {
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

  it('should have core routes', () => {
    const coreRoutes = ['/', '/login', '/register', '/user']
    
    coreRoutes.forEach(path => {
      const route = routes.find(r => r.path === path)
      expect(route).toBeDefined()
    })
  })

  it('should have 404 fallback route', () => {
    const notFoundRoute = routes.find(r => r.path === '/:pathMatch(.*)*')
    expect(notFoundRoute).toBeDefined()
    expect(notFoundRoute?.name).toBe('NotFound')
  })

  it('should create router instance without errors', () => {
    expect(() => {
      createRouter({
        history: createWebHistory(),
        routes
      })
    }).not.toThrow()
  })
})
