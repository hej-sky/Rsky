/**
 * api.js - 统一网络请求封装
 *
 * 基于 uni.request 封装，提供：
 * - 统一 baseURL 配置
 * - 自动携带 JWT token
 * - 统一错误处理和提示
 * - Promise 化接口
 */

// API 基础路径
// 优先读取环境变量 VITE_API_BASE_URL（见 .env.example）；未配置时按平台取默认值：
// - H5：默认同源 /api/v1（开发模式由 devServer.proxy 转发到后端；生产部署在 backend/public/h5-mini 由后端同域托管）
// - 微信小程序：需完整地址（域名需在微信后台配置合法域名），未配置时为空串，
//   请求时会给出明确提示 —— 代码内不写死任何域名/端口，请在 .env 中配置 VITE_API_BASE_URL
// #ifdef H5
const DEFAULT_BASE_URL = '/api/v1'
// #endif
// #ifndef H5
const DEFAULT_BASE_URL = ''
// #endif
const BASE_URL = (typeof import.meta !== 'undefined' && import.meta.env && import.meta.env.VITE_API_BASE_URL)
  ? String(import.meta.env.VITE_API_BASE_URL).replace(/\/+$/, '')
  : DEFAULT_BASE_URL

/**
 * 统一请求方法
 *
 * @param {string} method - 请求方法 GET/POST/PUT/DELETE
 * @param {string} url - 请求路径（不含 baseURL）
 * @param {object} data - 请求数据
 * @returns {Promise<object>} 响应数据
 */
export function request(method, url, data = {}) {
  const token = uni.getStorageSync('miniapp_token')
  return new Promise((resolve, reject) => {
    if (!BASE_URL) {
      // 非 H5 端未配置 VITE_API_BASE_URL：给出可定位的提示，而不是请求一个占位域名
      const msg = '未配置 VITE_API_BASE_URL（微信小程序需完整 API 地址，见 miniprogram/.env.example）'
      uni.showToast({ title: msg, icon: 'none' })
      reject(new Error(msg))
      return
    }
    uni.request({
      url: BASE_URL + url,
      method,
      timeout: 15000,
      data,
      header: {
        'Content-Type': 'application/json',
        'Authorization': token ? `Bearer ${token}` : ''
      },
      success: (res) => {
        if (res.statusCode === 200) {
          const responseData = res.data
          // 后端统一响应格式：{ code: 200, message: 'success', data: {} }
          // 非 JSON 响应（如网关错误页）为字符串/null，直接读取 .code 会抛 TypeError 导致 Promise 永不结束
          const isObject = responseData && typeof responseData === 'object'
          if (isObject && (responseData.code === 0 || responseData.code === 200)) {
            resolve(responseData)
          } else {
            const message = (isObject && (responseData.message || responseData.msg)) || '响应格式错误'
            uni.showToast({ title: message, icon: 'none' })
            reject(responseData)
          }
        } else if (res.statusCode === 401) {
          // token 过期，清除本地存储并跳转登录
          uni.removeStorageSync('miniapp_token')
          uni.showToast({ title: '登录已过期，请重新登录', icon: 'none' })
          reject(res.data)
        } else {
          uni.showToast({ title: `请求错误(${res.statusCode})`, icon: 'none' })
          reject(res.data)
        }
      },
      fail: (err) => {
        uni.showToast({ title: '网络连接失败', icon: 'none' })
        reject(err)
      }
    })
  })
}

// 便捷方法
export const api = {
  get: (url, data) => request('GET', url, data),
  post: (url, data) => request('POST', url, data),
  put: (url, data) => request('PUT', url, data),
  delete: (url, data) => request('DELETE', url, data),
}

export default api
