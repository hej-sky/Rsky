/**
 * 用户状态管理 Store
 * 
 * 管理用户登录状态、Token、用户信息和会员组权限信息
 */
import { create } from 'zustand-vue'
import request from '@/utils/request'
import { clearAccessCacheByPrefix } from '@/utils/accessGuard'
import type { UserGroup } from '@/types/access'

/**
 * 用户信息接口
 */
interface UserInfo {
  id: number
  username: string
  nickname: string
  realname?: string
  email?: string
  mobile?: string
  phone?: string
  tel?: string
  gender?: number
  birthyear?: string
  birthmonth?: string
  birthday?: string
  idcard?: string
  studentid?: string
  grade?: string
  address?: string
  zipcode?: string
  nationality?: string
  resideprovince?: string
  residecity?: string
  residedist?: string
  avatar?: string
  openid?: string
  create_time?: string
  update_time?: string
  [key: string]: any
}

/**
 * 微信用户信息接口
 */
interface WechatUserInfo {
  id?: number
  user_id?: number
  openid?: string
  unionid?: string
  nickname?: string
  sex?: number
  headimgurl?: string
  [key: string]: any
}

/**
 * 用户会员组权限扩展接口
 */
interface UserMembershipInfo {
  groups: UserGroup[]           // 用户所属的所有会员组
  highest_group: UserGroup | null  // 最高等级会员组
  is_vip: boolean               // 是否是VIP
  vip_status_text: string       // VIP状态文本
}

/**
 * 用户状态接口
 */
interface UserState {
  token: string | null
  userInfo: UserInfo | null
  wechatUserInfo: WechatUserInfo | null
  membershipInfo: UserMembershipInfo | null  // 会员组权限信息
  isLoggedIn: boolean
  login: (username: string, password: string) => Promise<void>
  register: (data: { username: string; password: string; nickname?: string; email?: string }) => Promise<void>
  logout: () => void
  fetchUserInfo: () => Promise<void>
  fetchMembershipInfo: () => Promise<void>  // 获取会员组信息
  updateUserInfo: (data: Record<string, any>) => Promise<void>
  setToken: (token: string) => void
  setUser: (userInfo: UserInfo, wechatUserInfo?: WechatUserInfo) => void
  checkContentAccess: (contentId: number) => Promise<any>  // 检查内容访问权限
}

/**
 * 创建用户状态管理 Store
 *
 * 修复 P0-10: 当前 Token 存于 localStorage，存在 XSS 窃取风险
 * 待后续迁移到 HttpOnly + Secure + SameSite=Strict Cookie 模式
 */
export const useUserStore = create<UserState>((set, get) => ({
  // 从 localStorage 初始化 token
  // 修复 P0-10: 注意 localStorage 可被任意 XSS 读取，敏感数据勿存此处
  token: localStorage.getItem('user_token'),
  userInfo: null,
  wechatUserInfo: null,
  membershipInfo: null,
  // 判断是否已登录
  isLoggedIn: !!localStorage.getItem('user_token'),

  /**
   * 设置用户 Token
   * 
   * @param token - Token 值
   */
  setToken: (token: string) => {
    localStorage.setItem('user_token', token)
    set({ token, isLoggedIn: true })
  },

  /**
   * 设置用户信息
   * 
   * @param userInfo - 用户信息
   * @param wechatUserInfo - 微信用户信息（可选）
   */
  setUser: (userInfo: UserInfo, wechatUserInfo?: WechatUserInfo) => {
    localStorage.setItem('user_info', JSON.stringify(userInfo))
    if (wechatUserInfo) {
      localStorage.setItem('wechat_user_info', JSON.stringify(wechatUserInfo))
    }
    set({ userInfo, wechatUserInfo, isLoggedIn: true })
  },

  /**
   * 用户登录
   * 
   * @param username - 用户名
   * @param password - 密码
   */
  login: async (username: string, password: string) => {
    const res = await request.post('/user/login', { username, password })
    const token = res.data.token
    const userInfo = res.data.user

    localStorage.setItem('user_token', token)
    localStorage.setItem('user_info', JSON.stringify(userInfo))

    set({ token, userInfo, isLoggedIn: true })
  },

  /**
   * 用户注册
   * 
   * @param data - 注册信息
   */
  register: async (data: { username: string; password: string; nickname?: string; email?: string }) => {
    const res = await request.post('/user/register', data)
    const token = res.data.token
    const userInfo = res.data.user

    localStorage.setItem('user_token', token)
    localStorage.setItem('user_info', JSON.stringify(userInfo))

    set({ token, userInfo, isLoggedIn: true })
  },

  /**
   * 用户登出
   *
   * 修复 P1-27: 登出时清空 accessCache（特别是 guest 缓存和当前 user 缓存），
   * 避免下次游客访问时复用旧缓存导致权限判断错误
   */
  logout: () => {
    // 修复 P1-27: 清理路由权限缓存，按前缀分别清空 content/page
    // 改为同步调用：clearAccessCacheByPrefix 已被 router/index.ts 静态加载，
    // 此处再用 import() 反而无法分块（Vite 警告），无任何收益
    clearAccessCacheByPrefix('content_')
    clearAccessCacheByPrefix('page_')
    localStorage.removeItem('user_token')
    localStorage.removeItem('user_info')
    localStorage.removeItem('wechat_user_info')
    localStorage.removeItem('membership_info')
    set({ token: null, userInfo: null, wechatUserInfo: null, membershipInfo: null, isLoggedIn: false })
  },

  /**
   * 获取用户信息
   */
  fetchUserInfo: async () => {
    const token = get().token
    if (!token) return

    try {
      const res = await request.get('/user/info')
      const userInfo = res.data
      localStorage.setItem('user_info', JSON.stringify(userInfo))
      set({ userInfo })
    } catch (error) {
      get().logout()
    }
  },

  /**
   * 获取用户会员组权限信息
   */
  fetchMembershipInfo: async () => {
    const token = get().token
    const userInfo = get().userInfo
    if (!token || !userInfo) return

    try {
      const res = await request.get(`/user/${userInfo.id}/groups`)
      const membershipInfo: UserMembershipInfo = {
        groups: res.data.groups || [],
        highest_group: res.data.highest_group || null,
        is_vip: res.data.is_vip || false,
        vip_status_text: res.data.vip_status_text || '非会员'
      }
      localStorage.setItem('membership_info', JSON.stringify(membershipInfo))
      set({ membershipInfo })
    } catch (error) {
      console.error('获取会员组信息失败:', error)
    }
  },

  /**
   * 更新用户信息
   * 
   * @param data - 更新的用户信息
   */
  updateUserInfo: async (data: Partial<UserInfo>) => {
    const res = await request.post('/user/update', data)
    const userInfo = res.data
    localStorage.setItem('user_info', JSON.stringify(userInfo))
    set({ userInfo })
  },

  /**
   * 检查内容访问权限
   * 
   * @param contentId 内容ID
   * @returns 权限检查结果
   */
  checkContentAccess: async (contentId: string | number) => {
    const slug = String(contentId)
    if (/^\d+$/.test(slug)) {
      return { allowed: false, reason: '无效的内容标识' }
    }
    try {
      const res = await request.get(`/content/${slug}/check-access`)
      return res.data
    } catch (error) {
      console.error('检查内容权限失败:', error)
      return { allowed: false, reason: '权限检查失败' }
    }
  },

  /**
   * 检查单页访问权限
   * 
   * @param pageId 单页ID
   * @returns 权限检查结果
   */
  checkPageAccess: async (pageId: string | number) => {
    const slug = String(pageId)
    if (/^\d+$/.test(slug)) {
      return { allowed: false, reason: '无效的页面标识' }
    }
    try {
      const res = await request.get(`/page/${slug}/check-access`)
      return res.data
    } catch (error) {
      console.error('检查单页权限失败:', error)
      return { allowed: false, reason: '权限检查失败' }
    }
  }
}))
