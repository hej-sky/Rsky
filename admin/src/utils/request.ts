/**
 * HTTP 请求工具封装
 */
import axios from 'axios'
import { ElMessage, ElMessageBox } from 'element-plus'
import { useUserStore } from '@/stores/user'
import router from '@/router'
import config from '@/config'
import { HttpStatus, ErrorType, REQUEST_TIMEOUT } from './errorCode'

const request = axios.create({ baseURL: config.api.baseURL, timeout: REQUEST_TIMEOUT })

/**
 * CSRF Token 缓存（用于双重提交模式）
 * 从后端响应头 X-CSRF-Token 读取，由响应拦截器更新
 */
let csrfTokenCache: string | null = null

request.interceptors.request.use(
  (config) => {
    const userStore = useUserStore()
    if (userStore.token) config.headers.Authorization = `Bearer ${userStore.token}`
    // 修复 P1-22: 写操作（POST/PUT/DELETE/PATCH）携带 CSRF Token
    const method = (config.method || 'get').toLowerCase()
    if (['post', 'put', 'delete', 'patch'].includes(method)) {
      // 优先使用缓存的 Token（双重提交模式），否则从 Cookie 读取（cookie_only 模式）
      const csrfToken = csrfTokenCache || getCookie('csrf_token')
      if (csrfToken) {
        config.headers['X-CSRF-Token'] = csrfToken
      }
    }
    return config
  },
  (error) => Promise.reject(error)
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
    const userStore = useUserStore()
    const baseURL = config.api.baseURL
    await fetch(`${baseURL}/csrf-token`, {
      method: 'GET',
      headers: {
        Authorization: userStore.token ? `Bearer ${userStore.token}` : '',
      },
      credentials: 'include',
    })
  } catch {
    // 刷新失败不影响主流程，用户可手动刷新页面
  }
}

/**
 * 处理微信服务错误
 */
function handleWechatError(message: string): void {
  ElMessageBox.alert(message || '微信公众号服务未配置', '提示', {
    confirmButtonText: '前往配置',
    callback: () => router.push('/wechat-config'),
  })
}

/**
 * 记录请求失败详情（开发模式）
 */
function logRequestError(url: string | undefined, details: Record<string, any>): void {
  if (import.meta.env.VITE_ENABLE_REQUEST_LOG === 'true') {
    console.error('请求失败详情:', { url, ...details })
  }
}

request.interceptors.response.use(
  (response) => {
    // 双重提交模式：从响应头 X-CSRF-Token 缓存 Token
    const csrfHeader = response.headers['x-csrf-token'] || response.headers['X-CSRF-Token']
    if (csrfHeader) {
      csrfTokenCache = csrfHeader
    }
    const res = response.data as any
    if (typeof res !== 'object' || res === null) {
      logRequestError(response.config?.url, { message: '服务器返回了无效的数据格式' })
      ElMessage.error('服务器返回了无效的数据格式，请联系管理员')
      return Promise.reject(new Error('服务器返回了无效的数据格式'))
    }
    if (res.code !== 200 && res.code !== 0) {
      logRequestError(response.config?.url, { code: res.code, message: res.message, type: res.type })
      if (res.type === ErrorType.WECHAT_SERVICE_DISABLED || res.type === ErrorType.WECHAT_CONFIG_MISSING) {
        handleWechatError(res.message)
      } else {
        ElMessage.error(res.message || res.msg || '请求失败')
      }
      return Promise.reject(new Error(res.message || res.msg || '请求失败'))
    }
    return res
  },
  (error) => {
    const status = error.response?.status
    const data = error.response?.data as any
    let message = data?.message || error.message || '网络错误'
    logRequestError(error.config?.url, { status, code: data?.code, message, type: data?.type })

    if (data?.type === ErrorType.WECHAT_SERVICE_DISABLED || data?.type === ErrorType.WECHAT_CONFIG_MISSING) {
      handleWechatError(data.message)
    } else if (status === HttpStatus.FORBIDDEN) {
      // 修复 P1-11: 403 表示无权限，不应清空登录态
      // 修复 P1-6: 错误信息不暴露后端原始内容
      ElMessage.error(data?.message || '您没有访问该资源的权限')
    } else if (status === 419) {
      // CSRF Token 过期或缺失，自动刷新 Token 并提示用户重试
      refreshCsrfToken()
      ElMessage.warning('页面已过期，请重试操作')
    } else if (status === HttpStatus.UNAUTHORIZED) {
      const userStore = useUserStore()
      userStore.logout()
      ElMessage.error('登录已过期，请重新登录')
      // 修复 P1-10: 使用 router.push 替代 window.location.href，避免丢失 SPA 状态
      // 同时保留 redirect 参数，用户登录后能返回原页面
      const redirect = router.currentRoute.value.fullPath
      router.replace({ path: '/login', query: { redirect } })
    } else if (status === HttpStatus.SERVER_ERROR) {
      // 修复 P1-6: 5xx 不暴露后端具体错误
      ElMessage.error('服务器内部错误，请稍后重试')
    } else if (status === HttpStatus.NOT_FOUND) {
      ElMessage.error('接口不存在: ' + (error.config?.url || ''))
    } else if (!status && error.code === 'ECONNABORTED') {
      ElMessage.error('请求超时，请稍后重试')
    } else if (!status && !error.response) {
      ElMessage.error('网络连接失败，请检查网络或服务器状态')
    } else {
      ElMessage.error(message)
    }
    return Promise.reject(error)
  }
)

export default request
