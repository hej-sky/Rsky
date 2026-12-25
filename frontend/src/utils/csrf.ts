/**
 * CSRF Token 工具函数
 *
 * 提供 CSRF Token 的读取、缓存和刷新功能，
 * 供 admin 和 frontend 的 request.ts 共享使用。
 */

/**
 * CSRF Token 缓存（用于双重提交模式）
 * 从后端响应头 X-CSRF-Token 读取，由响应拦截器更新
 */
let csrfTokenCache: string | null = null

/**
 * 读取 cookie 值
 *
 * @param name cookie 名称
 * @returns cookie 值，不存在时返回 null
 */
export function getCookie(name: string): string | null {
  const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'))
  if (!match) return null
  try {
    return decodeURIComponent(match[2])
  } catch {
    // 非法百分号编码的 Cookie 不应中断请求拦截器
    return match[2]
  }
}

/**
 * 获取 CSRF Token
 *
 * 优先返回缓存的 Token（双重提交模式），否则从 Cookie 读取（cookie_only 模式）。
 *
 * @returns CSRF Token 字符串，不存在时返回 null
 */
export function getCsrfToken(): string | null {
  return csrfTokenCache || getCookie('csrf_token')
}

/**
 * 更新 CSRF Token 缓存
 *
 * 由响应拦截器调用，当后端通过响应头返回新 Token 时更新缓存。
 *
 * @param token 新的 CSRF Token
 */
export function updateCsrfTokenCache(token: string): void {
  csrfTokenCache = token
}

/**
 * 从响应头中提取并缓存 CSRF Token
 *
 * 检查响应头中的 X-CSRF-Token，存在时更新缓存。
 *
 * @param headers 响应头对象（可能为空）
 */
export function extractCsrfFromHeaders(headers?: Record<string, any> | null): void {
  // 容错：部分场景（如 mock 响应、非标准代理）可能没有 headers，避免抛异常打断主流程
  if (!headers) return
  const csrfHeader = headers['x-csrf-token'] || headers['X-CSRF-Token']
  if (csrfHeader) {
    csrfTokenCache = csrfHeader
  }
}

/**
 * 刷新 CSRF Token（419 时自动调用）
 *
 * 调用后端 /csrf-token 接口获取新 Token，后端会同时设置 Cookie。
 * 刷新失败不影响主流程，用户可手动刷新页面。
 *
 * @param baseURL API 基础地址
 * @param getToken 获取当前用户 Token 的函数
 */
export async function refreshCsrfToken(
  baseURL: string,
  getToken: () => string | null
): Promise<void> {
  try {
    const token = getToken()
    const response = await fetch(`${baseURL}/csrf-token`, {
      method: 'GET',
      headers: {
        Authorization: token ? `Bearer ${token}` : '',
      },
      credentials: 'include',
    })
    if (!response.ok) return
    // 后端返回 { code: 200, data: { token } }；必须同步缓存，
    // 否则 getCsrfToken() 会继续优先返回旧 Token，导致后续写操作反复 419
    try {
      const payload = await response.json()
      const freshToken = payload?.data?.token
      if (typeof freshToken === 'string' && freshToken) {
        csrfTokenCache = freshToken
        return
      }
    } catch {
      // 非 JSON 响应时尝试从响应头读取
    }
    const headers = response.headers as any
    const headerToken = typeof headers?.get === 'function'
      ? headers.get('X-CSRF-Token')
      : headers?.['x-csrf-token'] || headers?.['X-CSRF-Token']
    if (headerToken) csrfTokenCache = headerToken
  } catch {
    // 刷新失败不影响主流程
  }
}
