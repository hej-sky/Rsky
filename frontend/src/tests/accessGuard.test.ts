/**
 * accessGuard.test.ts - 路由权限守卫模块测试
 * 测试目标：@/utils/accessGuard
 * 覆盖内容：内容详情页权限检查、单页详情页权限检查、登录要求页面拦截、
 *           会员组权限检查、权限缓存清理、内容/页面权限预加载
 */
import { describe, it, expect, vi, beforeEach } from 'vitest'
import type { RouteLocationNormalized, NavigationGuardNext } from 'vue-router'

// 模拟用户状态仓库，避免依赖真实store
vi.mock('@/stores/user', () => ({
  useUserStore: vi.fn()
}))

// 模拟HTTP请求模块，拦截权限检查API调用
vi.mock('@/utils/request', () => ({
  default: {
    get: vi.fn()
  }
}))

// 模拟element-plus的ElMessage，避免真实UI弹窗
vi.mock('element-plus', () => ({
  ElMessage: {
    error: vi.fn(),
    warning: vi.fn(),
    info: vi.fn(),
    success: vi.fn()
  }
}))

import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import { ElMessage } from 'element-plus'
import { accessGuard, clearAccessCache, preloadContentAccess, preloadPageAccess } from '@/utils/accessGuard'

// 工厂函数：创建模拟的路由对象，减少重复代码
function createMockRoute(overrides: Partial<RouteLocationNormalized> = {}): RouteLocationNormalized {
  return {
    path: '/',
    fullPath: '/',
    params: {},
    query: {},
    meta: {},
    hash: '',
    name: undefined,
    matched: [],
    redirectedFrom: undefined,
    ...overrides
  } as RouteLocationNormalized
}

describe('accessGuard.ts - 路由权限守卫', () => {
  let mockNext: NavigationGuardNext

  beforeEach(() => {
    vi.clearAllMocks()
    mockNext = vi.fn()
    // 每个用例前清理权限缓存，确保测试间互不影响
    clearAccessCache()
  })

  describe('accessGuard - 内容详情页权限检查 - 验证/content/content-detail路径的访问控制', () => {
    it('有权限时应放行并保存accessInfo到meta', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 }
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      })

      const to = createMockRoute({
        path: '/module/content/content-detail/my-article',
        params: { id: 'my-article' }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // next()无参数表示放行，允许继续导航
      expect(mockNext).toHaveBeenCalledWith()
      // 权限信息应保存到路由meta中，供页面组件使用
      expect(to.meta.accessInfo).toEqual({ allowed: true, reason: '', preview: { allowed: false, length: 0 } })
    })

    it('无权限且无预览时应放行并提示，保留 URL 由组件展示无权限状态', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: false, reason: '需要会员权限', preview: { allowed: false, length: 0 } }
      })

      const to = createMockRoute({
        path: '/module/content/content-detail/vip-article',
        params: { id: 'vip-article' },
        fullPath: '/module/content/content-detail/vip-article'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 不跳转，放行到详情页由组件展示无权限状态
      expect(mockNext).toHaveBeenCalledWith()
      // 提示用户无权限原因，并引导登录
      expect(ElMessage.warning).toHaveBeenCalledWith({
        message: '需要会员权限，请登录后访问',
        duration: 3000
      })
    })

    it('无权限但有预览且非游客预览时应提示并放行', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 }
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: false, reason: '需要会员权限', preview: { allowed: true, length: 200, is_guest: false } }
      })

      const to = createMockRoute({
        path: '/module/content/content-detail/preview-article',
        params: { id: 'preview-article' }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 已登录用户有预览权限时应放行，让页面展示预览内容
      expect(mockNext).toHaveBeenCalledWith()
      // 提示用户当前为预览模式，引导升级查看完整内容
      expect(ElMessage.info).toHaveBeenCalledWith({
        message: '您可以预览此内容，登录后即可查看完整内容（200字符）',
        duration: 3000
      })
    })

    it('无权限但有游客预览时应放行不提示', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: false, reason: '需要登录', preview: { allowed: true, length: 100, is_guest: true } }
      })

      const to = createMockRoute({
        path: '/module/content/content-detail/guest-article',
        params: { id: 'guest-article' }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 游客预览模式静默放行，不弹提示避免干扰浏览体验
      expect(mockNext).toHaveBeenCalledWith()
      // 确认没有弹出任何提示信息
      expect(ElMessage.info).not.toHaveBeenCalled()
    })

    it('纯数字内容标识应直接返回无效标识不请求API', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)

      const to = createMockRoute({
        path: '/module/content/content-detail/12345',
        params: { id: '12345' },
        fullPath: '/module/content/content-detail/12345'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 纯数字ID为无效slug，不应发起权限检查请求
      expect(request.get).not.toHaveBeenCalled()
      // 放行到详情页，由组件展示「无效的内容标识」
      expect(mockNext).toHaveBeenCalledWith()
      expect(ElMessage.warning).toHaveBeenCalledWith({
        message: '无效的内容标识，请登录后访问',
        duration: 3000
      })
    })
  })

  describe('accessGuard - 单页详情页权限检查 - 验证/page/page-detail和/page/show路径的访问控制', () => {
    it('有权限时应放行', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 }
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      })

      const to = createMockRoute({
        path: '/module/page/page-detail/about',
        params: { id: 'about' }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 单页权限检查通过后正常放行
      expect(mockNext).toHaveBeenCalledWith()
    })

    it('无权限且无预览时应放行并提示，保留 URL 由组件展示无权限状态', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: false, reason: '需要登录', preview: { allowed: false, length: 0 } }
      })

      const to = createMockRoute({
        path: '/module/page/page-detail/private',
        params: { id: 'private' },
        fullPath: '/module/page/page-detail/private'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 不跳转，放行到单页由组件展示无权限状态
      expect(mockNext).toHaveBeenCalledWith()
      expect(ElMessage.warning).toHaveBeenCalledWith({
        message: '需要登录，请登录后访问',
        duration: 3000
      })
    })

    it('/page/show/路径也应检查单页权限', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: false, reason: '需要会员', preview: { allowed: false, length: 0 } }
      })

      const to = createMockRoute({
        path: '/page/show/special',
        params: { id: 'special' },
        fullPath: '/page/show/special'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 确认使用了单页权限检查API路径 /page/{id}/check-access
      expect(request.get).toHaveBeenCalledWith('/page/special/check-access')
      expect(mockNext).toHaveBeenCalledWith()
      expect(ElMessage.warning).toHaveBeenCalledWith({
        message: '需要会员，请登录后访问',
        duration: 3000
      })
    })
  })

  describe('accessGuard - 需要登录的页面 - 验证requiresAuth路由元信息的拦截逻辑', () => {
    it('未登录访问requiresAuth页面应跳转登录页', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)

      const to = createMockRoute({
        path: '/user',
        meta: { requiresAuth: true },
        fullPath: '/user'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 未登录用户访问需认证页面，应跳转登录页并携带回跳地址
      expect(mockNext).toHaveBeenCalledWith({
        path: '/login',
        query: { redirect: '/user' }
      })
      expect(ElMessage.warning).toHaveBeenCalledWith('请先登录')
    })

    it('已登录访问requiresAuth页面应放行', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 }
      } as any)

      const to = createMockRoute({
        path: '/user',
        meta: { requiresAuth: true }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 已登录用户直接放行
      expect(mockNext).toHaveBeenCalledWith()
    })
  })

  describe('accessGuard - 需要会员组权限的页面 - 验证requiresMembership路由元信息的权限判断', () => {
    it('未登录访问requiresMembership页面应跳转登录页', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)

      const to = createMockRoute({
        path: '/vip-content',
        meta: { requiresMembership: true },
        fullPath: '/vip-content'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 未登录用户访问会员页面，先引导登录
      expect(mockNext).toHaveBeenCalledWith({
        path: '/login',
        query: { redirect: '/vip-content' }
      })
      expect(ElMessage.warning).toHaveBeenCalledWith('需要登录后才能访问此页面')
    })

    it('会员等级不足应跳转会员页面', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 },
        membershipInfo: {
          highest_group: { level: 5 },
          groups: [{ id: 1, level: 5 }]
        }
      } as any)

      const to = createMockRoute({
        path: '/premium',
        meta: { requiresMembership: true, requiredGroupLevel: 20 },
        fullPath: '/premium'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 用户等级5 < 要求等级20，跳转到会员升级页面
      expect(mockNext).toHaveBeenCalledWith({
        path: '/profile/membership',
        query: { redirect: '/premium' }
      })
      expect(ElMessage.warning).toHaveBeenCalledWith('需要会员等级 >= 20 才能访问此页面')
    })

    it('会员等级满足应放行', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 },
        membershipInfo: {
          highest_group: { level: 30 },
          groups: [{ id: 1, level: 30 }]
        }
      } as any)

      const to = createMockRoute({
        path: '/premium',
        meta: { requiresMembership: true, requiredGroupLevel: 20 }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 用户等级30 >= 要求等级20，权限满足直接放行
      expect(mockNext).toHaveBeenCalledWith()
    })

    it('用户不在指定会员组应跳转会员页面', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 },
        membershipInfo: {
          highest_group: { level: 10 },
          groups: [{ id: 1, level: 10 }]
        }
      } as any)

      const to = createMockRoute({
        path: '/special',
        meta: { requiresMembership: true, requiredGroups: [5, 6] },
        fullPath: '/special'
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 用户所在组id=1不在要求组[5,6]中，跳转会员页面
      expect(mockNext).toHaveBeenCalledWith({
        path: '/profile/membership',
        query: { redirect: '/special' }
      })
      expect(ElMessage.warning).toHaveBeenCalledWith('您所属的会员组无权访问此页面')
    })

    it('用户在指定会员组应放行', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 },
        membershipInfo: {
          highest_group: { level: 10 },
          groups: [{ id: 5, level: 10 }]
        }
      } as any)

      const to = createMockRoute({
        path: '/special',
        meta: { requiresMembership: true, requiredGroups: [5, 6] }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 用户所在组id=5在要求组[5,6]中，权限满足放行
      expect(mockNext).toHaveBeenCalledWith()
    })

    it('membershipInfo未加载时应调用fetchMembershipInfo', async () => {
      const fetchMembershipInfo = vi.fn().mockResolvedValue(undefined)
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: true,
        userInfo: { id: 1 },
        membershipInfo: null,
        fetchMembershipInfo
      } as any)

      const to = createMockRoute({
        path: '/member',
        meta: { requiresMembership: true }
      })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 会员信息未加载时，守卫应主动触发获取，确保权限判断有数据依据
      expect(fetchMembershipInfo).toHaveBeenCalled()
    })
  })

  describe('accessGuard - 普通页面 - 验证无特殊权限要求的页面直接放行', () => {
    it('无特殊权限要求的页面应直接放行', async () => {
      vi.mocked(useUserStore).mockReturnValue({
        isLoggedIn: false,
        userInfo: null
      } as any)

      const to = createMockRoute({ path: '/' })
      const from = createMockRoute()

      await accessGuard(to, from, mockNext)

      // 公开页面无需任何权限检查，直接放行
      expect(mockNext).toHaveBeenCalledWith()
    })
  })

  describe('clearAccessCache - 验证权限缓存清理功能', () => {
    it('应清除所有权限缓存', () => {
      clearAccessCache()
      // 清理操作不应抛出异常，确保可安全重复调用
      expect(clearAccessCache).not.toThrow()
    })
  })

  describe('preloadContentAccess - 验证内容权限批量预加载', () => {
    it('应为每个slug内容ID调用权限检查API', async () => {
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      })

      await preloadContentAccess(['article-1', 'article-2'] as any)

      // 每个slug应独立调用一次权限检查API
      expect(request.get).toHaveBeenCalledTimes(2)
      expect(request.get).toHaveBeenCalledWith('/content/article-1/check-access')
      expect(request.get).toHaveBeenCalledWith('/content/article-2/check-access')
    })

    it('纯数字ID不应调用API（无效标识）', async () => {
      await preloadContentAccess([123, 456] as any)

      // 纯数字ID为无效slug，预加载时应跳过避免无效请求
      expect(request.get).not.toHaveBeenCalled()
    })
  })

  describe('preloadPageAccess - 验证单页权限批量预加载', () => {
    it('应为每个slug页面ID调用权限检查API', async () => {
      vi.mocked(request.get).mockResolvedValue({
        code: 200,
        message: 'success',
        data: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      })

      await preloadPageAccess(['about', 'contact'] as any)

      // 每个slug应独立调用一次单页权限检查API
      expect(request.get).toHaveBeenCalledTimes(2)
      expect(request.get).toHaveBeenCalledWith('/page/about/check-access')
      expect(request.get).toHaveBeenCalledWith('/page/contact/check-access')
    })

    it('纯数字ID不应调用API（无效标识）', async () => {
      await preloadPageAccess([789] as any)

      // 纯数字ID为无效slug，预加载时应跳过
      expect(request.get).not.toHaveBeenCalled()
    })
  })
})
