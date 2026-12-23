/**
 * admin-cdn 移植版请求垫片（axios 风格接口，fetch 实现）
 *
 * 行为对齐 admin/src/utils/request.ts：
 * - 自动带 Authorization: Bearer <token>
 * - 写操作带 X-CSRF-Token（双重提交）
 * - 统一成功码 200/0 判断，失败弹 ElMessage
 * - 微信未配置时弹「前往配置」对话框
 * - 401 清登录态并跳回 /admin-cdn/login.html
 *
 * 由 tool/admin-port/build.mjs 通过 vite alias 换掉 '@/utils/request'。
 */
import { ElMessage, ElMessageBox } from 'element-plus'
import { getCsrfToken, updateCsrfTokenCache, refreshCsrfToken } from '@/utils/csrf'
import { useUserStore } from '@/stores/user'
import config from '@/config'

const TIMEOUT = 10000
const WRITE_METHODS = ['post', 'put', 'delete', 'patch']

function handleWechatError(message) {
  ElMessageBox.alert(message || '微信公众号服务未配置', '提示', {
    confirmButtonText: '前往配置',
    callback: () => {
      window.location.href = '/admin-cdn/wechat-config.html'
    },
  })
}

function buildQuery(params) {
  const qs = new URLSearchParams()
  Object.keys(params || {}).forEach((k) => {
    const v = params[k]
    if (v === undefined || v === null) return
    if (Array.isArray(v)) {
      v.forEach((item) => qs.append(k + '[]', item))
    } else {
      qs.append(k, v)
    }
  })
  const s = qs.toString()
  return s
}

async function dispatch(method, url, options = {}) {
  const store = useUserStore()
  const upper = String(method || 'GET').toUpperCase()
  const { params, data, headers: extraHeaders } = options

  let fullUrl = (config.api && config.api.baseURL ? config.api.baseURL : '/api/admin/v1') + url
  if (params) {
    const q = buildQuery(params)
    if (q) fullUrl += (fullUrl.indexOf('?') >= 0 ? '&' : '?') + q
  }

  const headers = Object.assign({}, extraHeaders || {})
  if (store.token) headers['Authorization'] = 'Bearer ' + store.token
  if (WRITE_METHODS.indexOf(String(method).toLowerCase()) >= 0) {
    const csrf = getCsrfToken()
    if (csrf) headers['X-CSRF-Token'] = csrf
  }

  const init = { method: upper, headers, credentials: 'include' }
  if (data !== undefined && data !== null) {
    if (typeof FormData !== 'undefined' && data instanceof FormData) {
      // FormData：交给浏览器自行生成 multipart boundary
      delete headers['Content-Type']
      init.body = data
    } else {
      headers['Content-Type'] = 'application/json'
      init.body = JSON.stringify(data)
    }
  }

  let timer = null
  let controller = null
  if (typeof AbortController !== 'undefined') {
    controller = new AbortController()
    init.signal = controller.signal
    timer = setTimeout(() => controller.abort(), TIMEOUT)
  }

  let response
  try {
    response = await fetch(fullUrl, init)
  } catch (error) {
    if (timer) clearTimeout(timer)
    if (error && error.name === 'AbortError') {
      ElMessage.error('请求超时，请稍后重试')
    } else {
      ElMessage.error('网络连接失败，请检查网络或服务器状态')
    }
    throw error
  }
  if (timer) clearTimeout(timer)

  const respCsrf = response.headers.get('X-CSRF-Token')
  if (respCsrf) updateCsrfTokenCache(respCsrf)

  let payload = null
  try {
    payload = await response.json()
  } catch (e) {
    payload = null
  }

  if (!response.ok) {
    const errData = payload && typeof payload === 'object' ? payload : {}
    const message = errData.message || errData.msg || '网络错误'

    if (errData.type === 'wechat_service_disabled' || errData.type === 'wechat_config_missing') {
      handleWechatError(errData.message)
    } else if (response.status === 403) {
      ElMessage.error(errData.message || '您没有访问该资源的权限')
    } else if (response.status === 419) {
      refreshCsrfToken(config.api.baseURL || '/api/admin/v1', () => store.token)
      ElMessage.warning('页面已过期，请重试操作')
    } else if (response.status === 401) {
      store.logout()
      ElMessage.error('登录已过期，请重新登录')
      window.location.href = '/admin-cdn/login.html'
    } else if (response.status === 500) {
      ElMessage.error('服务器内部错误，请稍后重试')
    } else if (response.status === 404) {
      ElMessage.error('接口不存在: ' + url)
    } else {
      ElMessage.error(message)
    }
    const error = new Error(message)
    error.response = { status: response.status, data: errData }
    throw error
  }

  const res = payload
  if (typeof res !== 'object' || res === null) {
    ElMessage.error('服务器返回了无效的数据格式，请联系管理员')
    throw new Error('服务器返回了无效的数据格式')
  }

  if (res.code !== 200 && res.code !== 0) {
    if (res.type === 'wechat_service_disabled' || res.type === 'wechat_config_missing') {
      handleWechatError(res.message)
    } else if (res.code === 401 || res.type === 'unauthorized' || res.type === 'login_required') {
      store.logout()
      ElMessage.error('登录已过期，请重新登录')
      window.location.href = '/admin-cdn/login.html'
    } else {
      ElMessage.error(res.message || res.msg || '请求失败')
    }
    const error = new Error(res.message || res.msg || '请求失败')
    error.response = { data: res }
    throw error
  }

  return res
}

/**
 * 与 axios 实例兼容的调用方式：
 *   request({ url, method, params, data, headers })
 *   request.get(url, { params })
 *   request.post(url, data, { headers })
 */
function request(configOrUrl, maybeMethod) {
  if (typeof configOrUrl === 'string') {
    return dispatch(maybeMethod || 'GET', configOrUrl)
  }
  const cfg = configOrUrl || {}
  return dispatch(cfg.method || 'GET', cfg.url, cfg)
}

request.get = (url, cfg) => dispatch('get', url, cfg || {})
request.post = (url, data, cfg) => dispatch('post', url, Object.assign({}, cfg || {}, { data }))
request.put = (url, data, cfg) => dispatch('put', url, Object.assign({}, cfg || {}, { data }))
request.patch = (url, data, cfg) => dispatch('patch', url, Object.assign({}, cfg || {}, { data }))
request.delete = (url, cfg) => dispatch('delete', url, cfg || {})
request.request = request

export default request