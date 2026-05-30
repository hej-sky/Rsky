/**
 * HTTP 请求工具封装
 * 
 * 基于 axios 封装，提供统一的请求拦截、响应处理和错误处理
 */
import axios from 'axios'
import { ElMessage, ElMessageBox } from 'element-plus'
import { useUserStore } from '@/stores/user'
import router from '@/router'
import config from '@/config'

/**
 * API 响应接口定义
 */
export interface ApiResponse<T = any> {
  code: number
  message: string
  msg?: string
  data: T
  type?: string
}

/**
 * API 数据响应接口（成功状态）
 */
export interface ApiData<T = any> extends ApiResponse<T> {
  code: 200 | 0
}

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
 * 在发送请求前自动添加 Authorization token
 */
request.interceptors.request.use(
  (config) => {
    const userStore = useUserStore()
    // 如果用户已登录，添加 JWT token 到请求头
    if (userStore.token) {
      config.headers.Authorization = `Bearer ${userStore.token}`
    }
    return config
  },
  (error) => {
    // 请求发送失败时直接 reject
    return Promise.reject(error)
  }
)

/**
 * 响应拦截器
 * 
 * 统一处理响应数据，包括成功响应和错误响应
 */
request.interceptors.response.use(
  (response) => {
    const res = response.data as any;
    
    // 验证响应数据格式是否有效
    if (typeof res !== 'object' || res === null) {
      console.error('请求失败详情:', {
        url: response.config?.url,
        code: undefined,
        message: '服务器返回了无效的数据格式',
        type: undefined,
        rawResponse: typeof res === 'string' ? res.substring(0, 500) : res
      });
      ElMessage.error('服务器返回了无效的数据格式，请联系管理员');
      return Promise.reject(new Error('服务器返回了无效的数据格式'));
    }
    
    // 检查业务状态码
    if (res.code !== 200 && res.code !== 0) {
      console.error('请求失败详情:', {
        url: response.config?.url,
        code: res.code,
        message: res.message,
        type: res.type
      });
      // 微信相关错误处理
      if (res.type === 'wechat_service_disabled' || res.type === 'wechat_config_missing') {
        ElMessageBox.alert(res.message || '微信公众号服务未配置', '提示', {
          confirmButtonText: '前往配置',
          callback: () => {
            router.push('/wechat-config')
          }
        })
      } else {
        ElMessage.error(res.message || res.msg || '请求失败');
      }
      return Promise.reject(new Error(res.message || res.msg || '请求失败'));
    }
    return res;
  },
  (error) => {
    const status = error.response?.status;
    const data = error.response?.data as any;
    let message = '网络错误';
    
    // 提取错误消息
    if (data && typeof data === 'object' && data.message) {
      message = data.message;
    } else if (error.message) {
      message = error.message;
    }
    
    const enableRequestLog = import.meta.env.VITE_ENABLE_REQUEST_LOG === 'true';
    if (enableRequestLog) {
      console.error('请求错误详情:', {
        url: error.config?.url,
        status: status,
        code: data?.code,
        message: message,
        type: data?.type,
        response: error.response
      });
    }
    
    // 根据不同错误类型处理
    if (data && typeof data === 'object' && (data.type === 'wechat_service_disabled' || data.type === 'wechat_config_missing')) {
      // 微信配置错误
      ElMessageBox.alert(data.message || '微信公众号服务未配置', '提示', {
        confirmButtonText: '前往配置',
        callback: () => {
          router.push('/wechat-config')
        }
      })
    } else if (status === 401) {
      // 未授权，重新登录
      const userStore = useUserStore()
      userStore.logout()
      ElMessage.error('登录已过期，请重新登录')
      window.location.href = '/login'
    } else if (status === 500) {
      // 服务器内部错误
      ElMessage.error('服务器内部错误，请联系管理员')
      console.error('服务器错误详情:', error.response)
    } else if (status === 404) {
      // 接口不存在
      ElMessage.error('接口不存在: ' + (error.config?.url || ''))
    } else if (!status && error.code === 'ECONNABORTED') {
      // 请求超时
      ElMessage.error('请求超时，请稍后重试')
    } else if (!status && !error.response) {
      // 网络连接失败
      ElMessage.error('网络连接失败，请检查网络或服务器状态')
    } else {
      // 其他错误
      ElMessage.error(message)
    }
    return Promise.reject(error)
  }
)

/**
 * 导出请求实例
 */
export default request
