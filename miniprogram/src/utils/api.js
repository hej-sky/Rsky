/**
 * api.js - 统一网络请求封装
 *
 * 基于 uni.request 封装，提供：
 * - 统一 baseURL 配置
 * - 自动携带 JWT token
 * - 统一错误处理和提示
 * - Promise 化接口
 */

// API 基础路径，需根据实际部署修改
const BASE_URL = 'https://your-domain.com/api/v1'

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
          if (responseData.code === 0 || responseData.code === 200) {
            resolve(responseData)
          } else {
            uni.showToast({ title: responseData.message || responseData.msg || '请求失败', icon: 'none' })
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
