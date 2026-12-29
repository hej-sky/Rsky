/**
 * CSRF Token 工具函数（与 /admin/ 的后端双重提交机制保持一致）
 */
let csrfTokenCache: string | null = null;

function getCookie(name: string): string | null {
  const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
  if (!match) return null;
  try {
    return decodeURIComponent(match[2]);
  } catch {
    return match[2];
  }
}

export function getCsrfToken(): string | null {
  return csrfTokenCache || getCookie('csrf_token');
}

export function extractCsrfFromHeaders(headers?: Record<string, any> | null): void {
  if (!headers) return;
  const token = headers['x-csrf-token'] || headers['X-CSRF-Token'];
  if (token) csrfTokenCache = token;
}

export function setCsrfToken(token: string | null): void {
  csrfTokenCache = token;
}

export async function refreshCsrfToken(
  baseURL: string,
  getToken: () => string | null,
): Promise<void> {
  try {
    const token = getToken();
    const response = await fetch(`${baseURL}/csrf-token`, {
      credentials: 'include',
      headers: { Authorization: token ? `Bearer ${token}` : '' },
      method: 'GET',
    });
    if (!response.ok) return;
    try {
      const payload = await response.json();
      if (typeof payload?.data?.token === 'string' && payload.data.token) {
        csrfTokenCache = payload.data.token;
        return;
      }
    } catch {
      // 忽略非 JSON 响应，回退读取响应头
    }
    const headerToken = response.headers.get('X-CSRF-Token');
    if (headerToken) csrfTokenCache = headerToken;
  } catch {
    // 刷新失败不阻断主流程
  }
}
