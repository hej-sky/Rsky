/**
 * 万能 API 插件 API 封装
 *
 * 提供统一的接口调用方法，前端通过 ruleKey 调用后台配置的 SQL 规则。
 *
 * 使用示例：
 * ```ts
 * import { getCustomApiData } from '@/views/modules/customapi/demo/api'
 *
 * // 不带参数
 * const res = await getCustomApiData('latest-content')
 *
 * // 带参数
 * const res2 = await getCustomApiData('category-content', { catid: 1 })
 * ```
 */
import request from '@/utils/request'
import type { CustomApiParams, CustomApiWrappedResponse } from './types'

/**
 * 调用万能 API 规则
 *
 * 后台会查找 ruleKey 对应的启用的 SQL 规则，
 * 执行查询并返回结果。
 *
 * @param ruleKey 规则标识（后台配置）
 * @param params 可选参数，由 SQL 模板中 {{param}} 声明
 * @returns 包含 list、total、truncated 等字段的响应
 */
export function getCustomApiData(
  ruleKey: string,
  params?: CustomApiParams,
): Promise<CustomApiWrappedResponse> {
  return request({
    url: `/custom-api/${ruleKey}`,
    method: 'get',
    params,
  })
}

/**
 * 通用封装：返回 list 数据
 *
 * @param ruleKey 规则标识
 * @param params 参数
 */
export async function getCustomApiList<T = Record<string, any>>(
  ruleKey: string,
  params?: CustomApiParams,
): Promise<{ list: T[]; total: number; truncated?: boolean; max_rows?: number }> {
  const res = await getCustomApiData(ruleKey, params)
  // 泛型 T 用于调用方标注列表元素结构，这里做一次收窄断言
  return res.data as { list: T[]; total: number; truncated?: boolean; max_rows?: number }
}

/**
 * 通用封装：带重试机制
 *
 * 处理 429 限流场景：等待后重试，最多 2 次。
 *
 * @param ruleKey 规则标识
 * @param params 参数
 * @param maxRetries 最大重试次数
 */
export async function getCustomApiWithRetry(
  ruleKey: string,
  params?: CustomApiParams,
  maxRetries = 2,
): Promise<CustomApiWrappedResponse> {
  let retryCount = 0
  const fetch = async (): Promise<CustomApiWrappedResponse> => {
    try {
      return await getCustomApiData(ruleKey, params)
    } catch (err: any) {
      const status = err?.response?.status
      const msg = err?.response?.data?.message || err?.message || ''

      // 429 限流，等待后重试
      if (status === 429 || msg.includes('过于频繁')) {
        if (retryCount < maxRetries) {
          retryCount++
          const delay = retryCount * 2000
          await new Promise((resolve) => setTimeout(resolve, delay))
          return fetch()
        }
      }
      throw err
    }
  }
  return fetch()
}
