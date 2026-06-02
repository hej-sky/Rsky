/**
 * HTTP 请求工具封装
 * 
 * 基于 axios 封装，提供统一的响应处理和错误处理
 */
import axios from 'axios'
import { ElMessage } from 'element-plus'
import config from '@/config'

/**
 * 创建 axios 实例
 */
const request = axios.create({
  baseURL: config.api.baseURL,
  timeout: 10000
})

/**
 * 请求拦截器
 * 
 * 自动携带用户 token
 */
request.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('user_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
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
request.interceptors.response.use(
  (response) => {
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
      localStorage.removeItem('user_token')
      localStorage.removeItem('user_info')
      localStorage.removeItem('wechat_user_info')
      localStorage.removeItem('membership_info')
      ElMessage.warning('登录已过期，请重新登录')
      // 使用 /login 而非 /app/login：
      // 前台登录页路由为 /login（由前端路由定义），/app/login 是旧路径已废弃，
      // 之前错误地使用了 /app/login 导致 401 后跳转到空白页
      window.location.href = '/login'
      return Promise.reject(error)
    }
    
    // 403 错误不显示提示（用于未登录状态）
    if (status === 403) {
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
