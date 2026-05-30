/**
 * 内容输出 API
 *
 * 提供按规则获取内容列表和详情的接口，用于前端内容展示
 */
import request from '@/utils/request'

/**
 * 内容列表查询参数
 *
 * @property page - 页码，从1开始
 * @property limit - 每页条数
 * @property [key: string] - 其他自定义过滤参数，由具体规则决定
 */
export interface ContentListParams {
  /** 页码，从1开始 */
  page?: number
  /** 每页条数 */
  limit?: number
  /** 自定义过滤参数，由具体规则决定 */
  [key: string]: unknown
}

/**
 * 内容详情查询参数
 *
 * @property id - 内容ID，必填
 * @property fields - 指定输出字段，逗号分隔或'*'表示全部
 */
export interface ContentDetailParams {
  /** 内容ID */
  id: number | string
  /** 指定输出字段，逗号分隔或'*'表示全部 */
  fields?: string
}

/**
 * 根据规则获取内容列表
 *
 * 通过规则标识获取对应的内容列表，支持分页和自定义过滤参数。
 * 不同的 ruleKey 对应不同的内容规则，返回的数据结构由规则定义。
 *
 * @param ruleKey - 规则标识，用于确定内容查询规则
 * @param params - 可选的查询参数，包含分页信息和自定义过滤条件
 * @param params.page - 页码，从1开始
 * @param params.limit - 每页条数
 * @returns 返回内容列表数据
 *
 * @example
 * ```ts
 * // 获取规则为 news 的内容列表，第1页，每页10条
 * const list = await getContentByRule('news', { page: 1, limit: 10 })
 *
 * // 带自定义过滤参数
 * const filtered = await getContentByRule('news', { page: 1, categoryId: 5 })
 * ```
 */
export function getContentByRule(ruleKey: string, params?: ContentListParams) {
  return request({
    url: `/api/content/output/${ruleKey}`,
    method: 'get',
    params
  })
}

/**
 * 根据规则和内容ID获取详情
 *
 * 通过规则标识和内容ID获取单条内容的详细信息，
 * 可通过 fields 参数指定需要返回的字段，减少不必要的数据传输。
 *
 * @param ruleKey - 规则标识，用于确定内容查询规则
 * @param id - 内容ID
 * @param fields - 可选，指定输出字段，逗号分隔或'*'表示全部
 * @returns 返回内容详情数据
 *
 * @example
 * ```ts
 * // 获取规则为 news、ID为42的内容详情
 * const detail = await getContentDetailByRule('news', 42)
 *
 * // 只返回 title 和 content 字段
 * const partial = await getContentDetailByRule('news', 42, 'title,content')
 *
 * // 返回全部字段
 * const full = await getContentDetailByRule('news', 42, '*')
 * ```
 */
export function getContentDetailByRule(ruleKey: string, id: number | string, fields?: string) {
  return request({
    url: `/api/content/output/${ruleKey}`,
    method: 'get',
    params: {
      id,
      fields
    }
  })
}

/**
 * RESTful风格获取内容
 *
 * 统一的内容获取接口，根据是否传入ID自动选择列表或详情接口：
 * - 传入 id 时：请求 GET /api/content/output/{ruleKey}/{id}，获取单条内容详情
 * - 不传 id 时：请求 GET /api/content/output/{ruleKey}，获取内容列表
 *
 * @param ruleKey - 规则标识，用于确定内容查询规则
 * @param id - 可选，内容ID；传入时获取详情，不传时获取列表
 * @param params - 可选的查询参数，仅在获取列表时生效（分页、过滤等）
 * @returns 返回内容列表或详情数据
 *
 * @example
 * ```ts
 * // 获取列表
 * const list = await getContent('news', undefined, { page: 1, limit: 10 })
 *
 * // 获取详情
 * const detail = await getContent('news', 42)
 * ```
 */
export function getContent(ruleKey: string, id?: number | string, params?: ContentListParams) {
  // 根据是否传入ID拼接不同的请求路径
  const url = id !== undefined
    ? `/api/content/output/${ruleKey}/${id}`
    : `/api/content/output/${ruleKey}`

  return request({
    url,
    method: 'get',
    // 仅在获取列表时传递查询参数
    params: id === undefined ? params : undefined
  })
}
