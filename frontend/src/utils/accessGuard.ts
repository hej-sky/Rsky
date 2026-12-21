/**
 * 路由权限守卫
 * 
 * 功能说明:
 * 1. 在路由跳转前检查目标页面/内容的访问权限
 * 2. 无权限时拦截跳转并显示提示
 * 3. 支持预览模式，允许用户预览部分内容
 * 
 * 使用场景:
 * - 访问内容详情前检查权限
 * - 访问单页详情前检查权限
 * - 访问会员中心等受保护页面
 */

import type { RouteLocationNormalized, RouteLocationRaw } from 'vue-router'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import { ElMessage } from 'element-plus'

/**
 * 权限检查结果缓存
 * 避免重复请求相同的权限检查
 */
const accessCache = new Map<string, any>()

/**
 * 获取缓存的权限检查结果
 * 
 * @param key 缓存键
 * @param ttl 缓存时间（毫秒），默认5分钟
 * @returns 缓存结果或null
 */
function getCachedAccess(key: string, ttl: number = 30000): any | null {
  const cached = accessCache.get(key)
  if (cached && Date.now() - cached.timestamp < ttl) {
    return cached.data
  }
  // 清除过期缓存
  accessCache.delete(key)
  return null
}

/**
 * 缓存权限检查结果
 * 
 * @param key 缓存键
 * @param data 检查结果
 */
function setCachedAccess(key: string, data: any): void {
  accessCache.set(key, {
    data,
    timestamp: Date.now()
  })
}

/**
 * 检查内容访问权限
 * 
 * @param contentId 内容ID
 * @param userId 用户ID（可选）
 * @returns 权限检查结果
 */
async function checkContentAccess(contentId: string | number, userId?: number): Promise<any> {
  const slug = String(contentId)
  if (/^\d+$/.test(slug)) {
    return { allowed: false, reason: '无效的内容标识' }
  }
  const cacheKey = `content_${slug}_${userId || 'guest'}`
  
  // 检查缓存
  const cached = getCachedAccess(cacheKey)
  if (cached) {
    return cached
  }
  
  try {
    const res = await request.get(`/content/${slug}/check-access`)
    const result = res.data
    
    // 缓存结果
    setCachedAccess(cacheKey, result)
    
    return result
  } catch (error) {
    console.error('检查内容权限失败:', error)
    return { allowed: false, reason: '权限检查失败' }
  }
}

/**
 * 检查单页访问权限
 * 
 * @param pageId 单页ID
 * @param userId 用户ID（可选）
 * @returns 权限检查结果
 */
async function checkPageAccess(pageId: string | number, userId?: number): Promise<any> {
  const slug = String(pageId)
  if (/^\d+$/.test(slug)) {
    return { allowed: false, reason: '无效的页面标识' }
  }
  const cacheKey = `page_${slug}_${userId || 'guest'}`
  
  // 检查缓存
  const cached = getCachedAccess(cacheKey)
  if (cached) {
    return cached
  }
  
  try {
    const res = await request.get(`/page/${slug}/check-access`)
    const result = res.data
    
    // 缓存结果
    setCachedAccess(cacheKey, result)
    
    return result
  } catch (error) {
    console.error('检查单页权限失败:', error)
    return { allowed: false, reason: '权限检查失败' }
  }
}

/**
 * 路由权限守卫函数
 *
 * 用于Vue Router的beforeEach守卫（返回值风格，Vue Router 4 已弃用 next 回调）：
 * 返回 undefined/true 表示放行；返回路由地址对象表示重定向。
 *
 * @param to 目标路由
 * @param from 来源路由
 * @returns 放行返回 undefined，需要重定向时返回 RouteLocationRaw
 */
export async function accessGuard(
  to: RouteLocationNormalized,
  _from: RouteLocationNormalized
): Promise<RouteLocationRaw | undefined> {
  const userStore = useUserStore()
  const userId = userStore.isLoggedIn ? (userStore.userInfo?.id || 0) : 0

  // ==========================================
  // 1. 检查内容详情页权限
  // ==========================================
  if (to.path.startsWith('/module/content/content-detail/')) {
    const contentId = to.params.id as string

    if (contentId) {
      const result = await checkContentAccess(contentId, userId)

      // 无权限且无预览：提示用户，但不跳转，保留 URL 让组件展示无权限状态
      if (!result.allowed && !result.preview?.allowed) {
        const reason = result.reason || '无权限访问此内容'
        if (!userStore.isLoggedIn) {
          ElMessage.warning({ message: `${reason}，请登录后访问`, duration: 3000 })
        } else {
          ElMessage.warning({ message: reason, duration: 3000 })
        }
      }

      // 无权限但有预览（且非游客预览），提示用户
      if (!result.allowed && result.preview?.allowed && !result.preview?.is_guest) {
        ElMessage.info({
          message: `您可以预览此内容，登录后即可查看完整内容（${result.preview.length}字符）`,
          duration: 3000
        })
      }

      // 将权限信息保存到路由元数据，供组件使用
      to.meta.accessInfo = result
    }
  }

  // ==========================================
  // 2. 检查单页详情页权限
  // ==========================================
  if (to.path.startsWith('/module/page/page-detail/') || to.path.startsWith('/page/show/')) {
    const pageId = to.params.id as string

    if (pageId) {
      const result = await checkPageAccess(pageId, userId)

      // 无权限且无预览：提示用户，但不跳转，保留 URL 让组件展示无权限状态
      if (!result.allowed && !result.preview?.allowed) {
        const reason = result.reason || '无权限访问此页面'
        if (!userStore.isLoggedIn) {
          ElMessage.warning({ message: `${reason}，请登录后访问`, duration: 3000 })
        } else {
          ElMessage.warning({ message: reason, duration: 3000 })
        }
      }

      // 无权限但有预览（且非游客预览），提示用户
      if (!result.allowed && result.preview?.allowed && !result.preview?.is_guest) {
        ElMessage.info({
          message: `您可以预览此页面，登录后即可查看完整内容（${result.preview.length}字符）`,
          duration: 3000
        })
      }

      // 将权限信息保存到路由元数据
      to.meta.accessInfo = result
    }
  }

  // ==========================================
  // 3. 检查需要登录的页面
  // ==========================================
  if (to.meta.requiresAuth && !userStore.isLoggedIn) {
    ElMessage.warning('请先登录')
    return {
      path: '/login',
      query: { redirect: to.fullPath }
    }
  }

  // ==========================================
  // 4. 检查需要会员组权限的页面
  // ==========================================
  if (to.meta.requiresMembership) {
    if (!userStore.isLoggedIn) {
      ElMessage.warning('需要登录后才能访问此页面')
      return {
        path: '/login',
        query: { redirect: to.fullPath }
      }
    }
    
    // 加载会员组信息（如果尚未加载）
    if (!userStore.membershipInfo) {
      await userStore.fetchMembershipInfo()
    }
    
    // 检查最低等级要求
    const requiredLevel = to.meta.requiredGroupLevel
    if (requiredLevel) {
      // 未加载到会员组（或 level 缺失）时按 0 处理，避免 undefined 参与比较
      const currentLevel = Number(userStore.membershipInfo?.highest_group?.level ?? 0)
      const hasLevel = currentLevel >= Number(requiredLevel)
      if (!hasLevel) {
        ElMessage.warning(`需要会员等级 >= ${requiredLevel} 才能访问此页面`)
        return {
          path: '/profile/membership',
          query: { redirect: to.fullPath }
        }
      }
    }
    
    // 检查指定会员组
    const requiredGroups = to.meta.requiredGroups
    if (requiredGroups && Array.isArray(requiredGroups)) {
      const userGroups = userStore.membershipInfo?.groups || []
      const hasRequiredGroup = userGroups.some(g => requiredGroups.includes(g.id))
      if (!hasRequiredGroup) {
        ElMessage.warning('您所属的会员组无权访问此页面')
        return {
          path: '/profile/membership',
          query: { redirect: to.fullPath }
        }
      }
    }
  }

  // 所有检查通过，放行（返回 undefined 即继续导航）
}

/**
 * 清除权限缓存
 *
 * 在用户登录/登出或会员组变更时调用
 *
 * 修复 P1-27: 增加返回旧缓存数量 + 单独按前缀清除的能力
 */
export function clearAccessCache(): number {
  const size = accessCache.size
  accessCache.clear()
  return size
}

/**
 * 按前缀清除权限缓存（用于单独刷新某类资源的权限）
 *
 * 修复 P1-27: 解决 content/page 缓存与用户状态不一致问题
 * 例如：用户登录后，'content_x_guest' 与 'content_x_1' 是不同 key，
 * 旧 guest 缓存可能依然有效。需要按 prefix 清掉所有 guest 缓存。
 */
export function clearAccessCacheByPrefix(prefix: string): number {
  let count = 0
  for (const key of accessCache.keys()) {
    if (key.startsWith(prefix)) {
      accessCache.delete(key)
      count++
    }
  }
  return count
}

/**
 * 预加载内容权限
 * 
 * 用于在列表页预加载内容的权限信息，提升详情页打开速度
 * 
 * @param contentIds 内容标识(slug)列表 —— 仅接受非纯数字 slug，纯数字 ID 会被跳过
 * @param userId 用户ID
 */
export async function preloadContentAccess(contentIds: string[], userId?: number): Promise<void> {
  const promises = contentIds.map(id => checkContentAccess(id, userId))
  await Promise.all(promises)
}

/**
 * 预加载单页权限
 * 
 * @param pageIds 单页标识(slug)列表 —— 仅接受非纯数字 slug，纯数字 ID 会被跳过
 * @param userId 用户ID
 */
export async function preloadPageAccess(pageIds: string[], userId?: number): Promise<void> {
  const promises = pageIds.map(id => checkPageAccess(id, userId))
  await Promise.all(promises)
}

export default {
  accessGuard,
  clearAccessCache,
  clearAccessCacheByPrefix,
  preloadContentAccess,
  preloadPageAccess,
  checkContentAccess,
  checkPageAccess
}
