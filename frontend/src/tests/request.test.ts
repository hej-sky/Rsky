/**
 * request.test.ts - HTTP请求工具模块测试
 * 测试目标：@/utils/request
 * 覆盖内容：axios实例创建、请求拦截器（token注入）、响应拦截器（业务码检查、401/403/其他错误处理）
 */
import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest'
import axios from 'axios'

// 模拟localStorage，用于在测试环境中替代浏览器原生localStorage
const localStorageMock = (() => {
  let store: Record<string, string> = {}
  return {
    getItem: vi.fn((key: string) => store[key] ?? null),
    setItem: vi.fn((key: string, value: string) => { store[key] = value }),
    removeItem: vi.fn((key: string) => { delete store[key] }),
    clear: vi.fn(() => { store = {} })
  }
})()

vi.stubGlobal('localStorage', localStorageMock)

// 模拟axios模块，拦截所有HTTP请求
vi.mock('axios')
// 模拟element-plus的ElMessage，避免真实UI弹窗
vi.mock('element-plus', () => ({
  ElMessage: {
    error: vi.fn(),
    warning: vi.fn(),
    info: vi.fn(),
    success: vi.fn()
  }
}))
// 模拟应用配置，提供测试用的baseURL
vi.mock('@/config', () => ({
  default: {
    api: { baseURL: '/api' }
  }
}))

const mockedAxios = vi.mocked(axios, true)

describe('request.ts - HTTP请求工具', () => {
  let requestInterceptorFn: any
  let requestErrorFn: any
  let responseInterceptorFn: any
  let responseErrorFn: any

  beforeEach(async () => {
    vi.clearAllMocks()
    localStorageMock.clear()

    // 模拟axios.create返回值，捕获拦截器注册回调以便后续直接调用
    mockedAxios.create.mockReturnValue({
      interceptors: {
        request: {
          use: vi.fn((fn, errFn) => {
            requestInterceptorFn = fn
            requestErrorFn = errFn
          })
        },
        response: {
          use: vi.fn((fn, errFn) => {
            responseInterceptorFn = fn
            responseErrorFn = errFn
          })
        }
      },
      get: vi.fn(),
      post: vi.fn(),
      put: vi.fn(),
      delete: vi.fn()
    } as any)

    // 重置模块缓存并重新导入request，确保每个测试用例拿到干净的实例
    vi.resetModules()
    await import('@/utils/request')
  })

  afterEach(() => {
    vi.restoreAllMocks()
  })

  describe('axios实例创建 - 验证实例化参数是否正确', () => {
    it('应使用正确的baseURL和timeout创建实例', () => {
      // 确认axios.create被调用时传入了配置中的baseURL和默认超时时间
      expect(mockedAxios.create).toHaveBeenCalledWith({
        baseURL: '/api',
        timeout: 10000
      })
    })
  })

  describe('请求拦截器 - token注入 - 验证请求发送前自动附加认证信息', () => {
    it('localStorage有token时应注入Authorization头', () => {
      localStorageMock.getItem.mockReturnValueOnce('test-token-123')

      const config = { headers: {} as Record<string, string> }
      const result = requestInterceptorFn(config)

      // 确认从localStorage读取了正确的token键名
      expect(localStorageMock.getItem).toHaveBeenCalledWith('user_token')
      // 确认token以Bearer格式注入到Authorization头
      expect(result.headers.Authorization).toBe('Bearer test-token-123')
    })

    it('localStorage无token时不应设置Authorization头', () => {
      localStorageMock.getItem.mockReturnValueOnce(null)

      const config = { headers: {} as Record<string, string> }
      const result = requestInterceptorFn(config)

      // 无token时Authorization头不应存在，避免发送无效的Bearer头
      expect(result.headers.Authorization).toBeUndefined()
    })

    it('请求拦截器应始终返回config对象', () => {
      localStorageMock.getItem.mockReturnValueOnce(null)

      const config = { headers: {} as Record<string, string> }
      const result = requestInterceptorFn(config)

      // 拦截器必须返回config对象，否则请求无法继续发送
      expect(result).toBe(config)
    })

    it('请求拦截器错误处理应拒绝Promise', async () => {
      const error = new Error('请求配置错误')
      // 请求拦截器错误应向上抛出，由调用方处理
      await expect(requestErrorFn(error)).rejects.toThrow('请求配置错误')
    })
  })

  describe('响应拦截器 - 业务码检查 - 验证后端返回数据的业务状态码处理逻辑', () => {
    it('业务码200时应返回响应数据', () => {
      const response = { data: { code: 200, data: { id: 1 }, message: 'ok' } }
      const result = responseInterceptorFn(response)

      // 200为成功码，应直接解包返回data部分
      expect(result).toEqual({ code: 200, data: { id: 1 }, message: 'ok' })
    })

    it('业务码0时应返回响应数据', () => {
      const response = { data: { code: 0, data: [], message: 'ok' } }
      const result = responseInterceptorFn(response)

      // 0也是合法成功码，与200同等处理
      expect(result).toEqual({ code: 0, data: [], message: 'ok' })
    })

    it('业务码非200/0时应显示错误消息并拒绝Promise', async () => {
      const { ElMessage } = await import('element-plus')

      const response = { data: { code: 500, message: '服务器内部错误' } }
      // 非成功码应抛出异常，阻止后续逻辑执行
      await expect(responseInterceptorFn(response)).rejects.toThrow('服务器内部错误')
      // 同时应弹出错误提示，让用户感知到失败
      expect(ElMessage.error).toHaveBeenCalledWith('服务器内部错误')
    })

    it('业务码异常且无message时应使用默认错误消息', async () => {
      const { ElMessage } = await import('element-plus')

      const response = { data: { code: 403 } }
      // 后端未返回message时，使用兜底文案"请求失败"
      await expect(responseInterceptorFn(response)).rejects.toThrow('请求失败')
      expect(ElMessage.error).toHaveBeenCalledWith('请求失败')
    })
  })

  describe('响应拦截器 - 401处理 - 验证未授权时自动清除登录态并跳转', () => {
    it('401状态应清除localStorage并跳转登录页', async () => {
      const { ElMessage } = await import('element-plus')

      const error = {
        response: { status: 401, data: {} },
        message: 'Unauthorized'
      }

      // 临时替换window.location以捕获跳转行为
      const originalLocation = window.location
      delete (window as any).location
      window.location = { href: '' } as any

      // 401表示登录过期，应拒绝Promise让调用方知道请求失败
      await expect(responseErrorFn(error)).rejects.toBe(error)

      // 确认清除了所有与登录态相关的localStorage键
      expect(localStorageMock.removeItem).toHaveBeenCalledWith('user_token')
      expect(localStorageMock.removeItem).toHaveBeenCalledWith('user_info')
      expect(localStorageMock.removeItem).toHaveBeenCalledWith('wechat_user_info')
      expect(localStorageMock.removeItem).toHaveBeenCalledWith('membership_info')
      // 确认提示用户登录已过期
      expect(ElMessage.warning).toHaveBeenCalledWith('登录已过期，请重新登录')
      // 确认跳转到了登录页
      expect(window.location.href).toBe('/login')

      window.location = originalLocation
    })
  })

  describe('响应拦截器 - 403处理 - 验证无权限时的静默处理', () => {
    it('403状态应静默拒绝Promise不显示提示', async () => {
      const { ElMessage } = await import('element-plus')

      const error = {
        response: { status: 403, data: {} },
        message: 'Forbidden'
      }

      // 403由权限守卫统一处理，此处仅拒绝Promise，不重复弹窗
      await expect(responseErrorFn(error)).rejects.toBe(error)
      // 确认没有弹出任何错误提示，避免与权限守卫的提示重复
      expect(ElMessage.error).not.toHaveBeenCalled()
    })
  })

  describe('响应拦截器 - 其他错误处理 - 验证非特殊HTTP状态码的错误提示逻辑', () => {
    it('其他HTTP错误应显示错误消息并拒绝Promise', async () => {
      const { ElMessage } = await import('element-plus')

      const error = {
        response: { status: 500, data: { message: '服务器异常' } },
        message: 'Internal Server Error'
      }

      // 500等服务器错误应拒绝Promise
      await expect(responseErrorFn(error)).rejects.toBe(error)
      // 优先展示后端返回的具体错误消息
      expect(ElMessage.error).toHaveBeenCalledWith('服务器异常')
    })

    it('无response时应使用error.message作为错误消息', async () => {
      const { ElMessage } = await import('element-plus')

      const error = { message: 'Network Error' }

      // 网络断开等场景无response对象，此时使用axios原始error.message
      await expect(responseErrorFn(error)).rejects.toBe(error)
      expect(ElMessage.error).toHaveBeenCalledWith('Network Error')
    })

    it('无response也无message时应使用默认网络错误消息', async () => {
      const { ElMessage } = await import('element-plus')

      const error = { response: { status: 502, data: {} } }

      // 极端情况：有response但data无message且error.message为空，使用兜底文案
      await expect(responseErrorFn(error)).rejects.toBe(error)
      expect(ElMessage.error).toHaveBeenCalledWith('网络错误')
    })

    it('response.data有message时应优先使用', async () => {
      const { ElMessage } = await import('element-plus')

      const error = {
        response: { status: 422, data: { message: '参数验证失败' } },
        message: 'Unprocessable Entity'
      }

      // 后端返回的message比axios原始message更有业务价值，应优先展示
      await expect(responseErrorFn(error)).rejects.toBe(error)
      expect(ElMessage.error).toHaveBeenCalledWith('参数验证失败')
    })
  })
})
