/**
 * 用户状态管理 Store
 *
 * 管理用户登录状态、Token 和用户信息
 *
 * 修复 P0-7: 增强注释说明 Token 存储安全风险（待迁移 HttpOnly Cookie）
 * 修复 P0-8: 登出时清空路由鉴权缓存
 * 修复 P1-19: 用 UserInfo 接口替代 any，提供类型保护
 */
import { defineStore } from 'pinia'
import { ref } from 'vue'
import { clearAuthCache } from '@/router'
import { clearPermissions } from '@/utils/permission'

/**
 * 管理员用户信息结构（与后端 /admin/info 保持一致）
 * 新增字段需同步更新，避免遗漏
 */
export interface UserInfo {
  id: number
  username: string
  nickname: string
  email: string
  mobile: string
  avatar: string
  role_id: number
  role_name?: string
  status: number
  last_login_time?: string
  last_login_ip?: string
  create_time?: string
  update_time?: string
}

export const useUserStore = defineStore('user', () => {
  // 用户 Token（从 localStorage 初始化）
  // 修复 P0-7: 当前存在 XSS 风险——任何 XSS 都可读取 localStorage 窃取 Token
  // 后续应迁移到 HttpOnly + Secure + SameSite=Strict Cookie 模式
  const token = ref(localStorage.getItem('token') || '')
  // 用户信息（强类型）
  const userInfo = ref<UserInfo | null>(null)

  /**
   * 设置用户 Token
   *
   * @param newToken - 新的 Token 值
   */
  const setToken = (newToken: string) => {
    token.value = newToken
    localStorage.setItem('token', newToken)
  }

  /**
   * 设置用户信息
   *
   * @param info - 用户信息对象
   */
  const setUserInfo = (info: UserInfo | null) => {
    userInfo.value = info
  }

  /**
   * 登出用户
   *
   * 修复 P0-8: 同时清空路由鉴权缓存，避免下次进入时仍用旧缓存
   * 修复：登出时清空权限数据
   */
  const logout = () => {
    token.value = ''
    userInfo.value = null
    localStorage.removeItem('token')
    // 清空权限数据
    clearPermissions()
    // 修复 P0-8: 清空路由鉴权缓存
    clearAuthCache()
  }

  return { token, userInfo, setToken, setUserInfo, logout }
})
