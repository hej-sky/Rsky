/**
 * 用户状态管理 Store
 * 
 * 管理用户登录状态、Token 和用户信息
 */
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useUserStore = defineStore('user', () => {
  // 用户 Token（从 localStorage 初始化）
  const token = ref(localStorage.getItem('token') || '')
  // 用户信息
  const userInfo = ref<any>(null)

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
  const setUserInfo = (info: any) => {
    userInfo.value = info
  }

  /**
   * 登出用户
   * 
   * 清除 Token 和用户信息
   */
  const logout = () => {
    token.value = ''
    userInfo.value = null
    localStorage.removeItem('token')
  }

  return { token, userInfo, setToken, setUserInfo, logout }
})
