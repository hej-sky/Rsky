/**
 * HTTP 请求工具封装
 *
 * 基于 axios 封装，提供统一的响应处理和错误处理
 */
import axios from 'axios'
import { ElMessage } from 'element-plus'
import router from '@/router'
import config from '@/config'
import { useUserStore } from '@/stores/user'

/**
 * 创建 axios 实例
 */
const request = axios.create({
  baseURL: config.api.baseURL,
  timeout: 10000
})

/**
 * CSRF Token 缓存（用于双重提交模式）
 * 从后端响应头 X-CSRF-Token 读取，由响应拦截器更新
 */
let csrfTokenCache: string | null = null

/**
 * 请求拦截器
 *
 * 自动携带用户 token + CSRF token
 */
request.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('user_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    // 修复 P1-22: 写操作（POST/PUT/DELETE/PATCH）携带 CSRF Token
    // 优先使用缓存的 Token（双重提交模式），否则从 Cookie 读取（cookie_only 模式）
    const method = (config.method || 'get').toLowerCase()
    if (['post', 'put', 'delete', 'patch'].includes(method)) {
      const csrfToken = csrfTokenCache || getCookie('csrf_token')
      if (csrfToken) {
        config.headers['X-CSRF-Token'] = csrfToken
      }
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

/**
 * 读取 cookie 值的辅助函数
 */
function getCookie(name: string): string | null {
  const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'))
  return match ? decodeURIComponent(match[2]) : null
}

/**
 * 刷新 CSRF Token（419 时自动调用）
 * 调用后端 /csrf-token 接口获取新 Token，后端会同时设置 Cookie
 */
async function refreshCsrfToken(): Promise<void> {
  try {
    const token = localStorage.getItem('user_token')
    const baseURL = config.api.baseURL
    await fetch(`${baseURL}/csrf-token`, {
      method: 'GET',
      headers: {
        Authorization: token ? `Bearer ${token}` : '',
      },
      credentials: 'include',
    })
  } catch {
    // 刷新失败不影响主流程，用户可手动刷新页面
  }
}

/**
 * 响应拦截器
 * 
 * 统一处理响应数据和错误
 */
request.interceptors.response.use(
  (response) => {
    // 双重提交模式：从响应头 X-CSRF-Token 缓存 Token
    const csrfHeader = response.headers['x-csrf-token'] || response.headers['X-CSRF-Token']
    if (csrfHeader) {
      csrfTokenCache = csrfHeader
    }
    const res = response.data
    // 检查业务状态码
    if (res.code !== 200 && res.code !== 0) {
      ElMessage.error(res.message || '请求失败')
      return Promise.reject(new Error(res.message || '请求失败'))
    }
    return res
  },
  (error) => {
    const status = error.response?.status
    const message = error.response?.data?.message || error.message || '网络错误'
    
    // 401 未登录或token过期，清除本地状态并跳转登录
    if (status === 401) {
      // 修复 P1-21: 调用 userStore.logout() 统一清空状态，避免在多处直接操作 localStorage
      useUserStore().logout()
      ElMessage.warning('登录已过期，请重新登录')
      // 修复 P1-21: 使用 router.push 替代 window.location.href，避免丢失 SPA 状态
      // 保留 redirect 参数，登录后能返回原页面
      const currentPath = router.currentRoute.value.fullPath
      if (router.currentRoute.value.path !== '/login') {
        router.replace({ path: '/login', query: { redirect: currentPath } })
      }
      return Promise.reject(error)
    }

    // 403 错误：不显示后端原始错误（避免泄露内部信息），提示用户权限不足
    if (status === 403) {
      ElMessage.error('您没有访问该资源的权限')
      return Promise.reject(error)
    }

    // 419 CSRF Token 过期，自动刷新并提示
    if (status === 419) {
      refreshCsrfToken()
      ElMessage.warning('页面已过期，请重试操作')
      return Promise.reject(error)
    }
    
    ElMessage.error(message)
    return Promise.reject(error)
  }
)

/**
 * 导出请求实例
 */
export default request
