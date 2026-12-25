/**
 * csrf.test.ts - CSRF Token 工具回归测试
 * 覆盖内容：双重提交缓存刷新、419 后自动同步新 Token、Cookie 读取容错
 */
import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest'
import {
  extractCsrfFromHeaders,
  getCsrfToken,
  refreshCsrfToken,
  updateCsrfTokenCache
} from '@/utils/csrf'

describe('csrf.ts - CSRF Token 工具', () => {
  const fetchMock = vi.fn()

  beforeEach(() => {
    vi.stubGlobal('fetch', fetchMock)
    updateCsrfTokenCache('')
    fetchMock.mockReset()
  })

  afterEach(() => {
    vi.unstubAllGlobals()
  })

  it('从响应头提取 Token 后优先返回缓存值', () => {
    extractCsrfFromHeaders({ 'x-csrf-token': 'header-token' })
    expect(getCsrfToken()).toBe('header-token')
  })

  it('419 刷新后应更新缓存为新 Token，避免继续发送过期 Token', async () => {
    updateCsrfTokenCache('stale-token')
    fetchMock.mockResolvedValue({
      ok: true,
      headers: { get: () => null },
      json: async () => ({ code: 200, data: { token: 'fresh-token' } })
    })

    await refreshCsrfToken('/api', () => 'jwt-token')

    expect(getCsrfToken()).toBe('fresh-token')
    expect(fetchMock).toHaveBeenCalledWith(
      '/api/csrf-token',
      expect.objectContaining({ credentials: 'include' })
    )
  })

  it('接口失败且无响应头时刷新不应中断主流程', async () => {
    updateCsrfTokenCache('stale-token')
    fetchMock.mockRejectedValue(new Error('network error'))

    await expect(refreshCsrfToken('/api', () => null)).resolves.toBeUndefined()
  })
})
