/**
 * HTTP 请求工具封装
 *
 * 基于 axios 封装，提供统一的响应处理和错误处理
 */
import axios, { type AxiosRequestConfig } from 'axios'
import { ElMessage } from 'element-plus'
import config from '@/config'
import { redirectToLogin } from './navigation'
import { useUserStore } from '@/stores/user'
import { getCsrfToken, extractCsrfFromHeaders, refreshCsrfToken } from './csrf'

/**
 * 统一响应结构（后端约定）
 */
export interface ApiResponse<T = any> {
  code: number
  message: string
  data: T
  [key: string]: any
}

/**
 * 请求实例类型
 *
 * 响应拦截器已经在运行时把 AxiosResponse 解包为业务体（{ code, message, data }），
 * 但 axios 的静态类型仍然声明为 AxiosResponse，导致业务代码访问 res.code 时类型报错。
 * 这里用显式接口描述真实的运行时行为。
 */
interface RequestInstance {
  <T = any>(config: AxiosRequestConfig): Promise<ApiResponse<T>>
  get<T = any>(url: string, config?: AxiosRequestConfig): Promise<ApiResponse<T>>
  delete<T = any>(url: string, config?: AxiosRequestConfig): Promise<ApiResponse<T>>
  post<T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<ApiResponse<T>>
  put<T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<ApiResponse<T>>
  patch<T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<ApiResponse<T>>
}

/**
 * 创建 axios 实例（内部名 instance，对外导出解包后的 request）
 */
const instance = axios.create({
  baseURL: config.api.baseURL,
  timeout: 10000
})

/**
 * 请求拦截器
 *
 * 自动携带用户 token + CSRF token
 */
instance.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('user_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    // 写操作（POST/PUT/DELETE/PATCH）携带 CSRF Token
    // 优先使用缓存的 Token（双重提交模式），否则从 Cookie 读取（cookie_only 模式）
    const method = (config.method || 'get').toLowerCase()
    if (['post', 'put', 'delete', 'patch'].includes(method)) {
      const csrfToken = getCsrfToken()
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
 * 响应拦截器
 * 
 * 统一处理响应数据和错误
 */
instance.interceptors.response.use(
  (response) => {
    // 双重提交模式：从响应头 X-CSRF-Token 缓存 Token
    extractCsrfFromHeaders(response.headers)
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
      // 保留 redirect 参数，登录后能返回原页面
      // 通过 navigation 模块跳转，避免 request <-> router 的静态循环依赖
      const currentPath = typeof window !== 'undefined' && window.location?.pathname
        ? window.location.pathname + (window.location.search || '')
        : ''
      if (!currentPath.startsWith('/login')) {
        redirectToLogin(currentPath)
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
      refreshCsrfToken(config.api.baseURL, () => localStorage.getItem('user_token'))
      ElMessage.warning('页面已过期，请重试操作')
      return Promise.reject(error)
    }
    
    ElMessage.error(message)
    return Promise.reject(error)
  }
)

/**
 * 导出请求实例（类型按响应拦截器的真实返回声明）
 */
const request = instance as unknown as RequestInstance

export default request
