/**
 * auth.js - 小程序登录与 token 管理
 *
 * 封装 uni.login 流程：
 * 1. 检查本地 token 是否有效
 * 2. 无 token 时调用 uni.login 获取 code（仅小程序环境）
 * 3. 将 code 发送到后端换取 JWT token
 * 4. token 存储到本地，30天有效期
 *
 * 注意：H5 模式下跳过 uni.login（仅小程序环境支持）
 */
import { api } from './api'

const TOKEN_KEY = 'miniapp_token'
const USER_KEY = 'miniapp_user'

/**
 * 判断当前运行环境是否为小程序（非 H5）
 *
 * @returns {boolean} 是否在小程序环境中
 */
function isMiniProgram() {
  // #ifdef MP
  return true
  // #endif
  // #ifdef H5
  return false
  // #endif
  return false
}

/**
 * 确保用户已登录
 *
 * 优先检查本地 token，有效则直接返回；
 * 无效或不存在时调用 uni.login 重新登录（仅小程序环境）；
 * H5 模式下跳过登录，直接返回空 token。
 *
 * @returns {Promise<string>} JWT token
 */
export async function ensureLogin() {
  let token = uni.getStorageSync(TOKEN_KEY)
  if (token) return token

  // H5 模式下跳过 uni.login（不支持）
  if (!isMiniProgram()) {
    console.log('H5 模式：跳过小程序登录')
    return ''
  }

  // 调用 uni.login 获取微信登录凭证 code
  // 编译到 mp-weixin 时自动转为 wx.login
  const [err, loginRes] = await uni.login({ provider: 'weixin' })
  if (err) {
    console.error('uni.login 失败:', err)
    throw new Error('微信登录失败')
  }

  // 将 code 发送到后端，换取 JWT token
  const res = await api.post('/miniappuser/login', { code: loginRes.code })
  token = res.data.token

  // 存储 token 和用户信息到本地
  uni.setStorageSync(TOKEN_KEY, token)
  if (res.data.user) {
    uni.setStorageSync(USER_KEY, JSON.stringify(res.data.user))
  }

  return token
}

/**
 * 获取当前用户信息
 *
 * @returns {object|null} 用户信息对象
 */
export function getCurrentUser() {
  const userStr = uni.getStorageSync(USER_KEY)
  if (!userStr) return null
  try {
    return JSON.parse(userStr)
  } catch {
    return null
  }
}

/**
 * 更新本地用户信息
 *
 * @param {object} userData - 用户信息对象
 */
export function updateLocalUser(userData) {
  uni.setStorageSync(USER_KEY, JSON.stringify(userData))
}

/**
 * 退出登录
 *
 * 清除本地 token 和用户信息
 */
export function logout() {
  uni.removeStorageSync(TOKEN_KEY)
  uni.removeStorageSync(USER_KEY)
}

/**
 * 检查是否已登录
 *
 * @returns {boolean} 是否有本地 token
 */
export function isLoggedIn() {
  return !!uni.getStorageSync(TOKEN_KEY)
}
