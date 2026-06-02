/**
 * 万能 API 插件类型定义
 *
 * 万能 API 允许后台管理员配置 SQL 规则并设置一个 rule_key，
 * 前端通过统一的接口调用该规则获取数据。
 *
 * 适用场景：最新文章、推荐位、热门排行、自定义列表等
 * 无需开发新接口，后台配置 SQL 即可上线新数据源。
 */

/**
 * 万能 API 规则参数
 *
 * 这些参数由后台 SQL 模板中通过 {{param}} 声明，
 * 前端调用时只传实际需要的参数，未声明的参数会被忽略。
 */
export interface CustomApiParams {
  [key: string]: string | number | boolean | undefined
}

/**
 * 万能 API 响应数据
 */
export interface CustomApiResponse {
  /** 数据数组，字段由 SQL 决定 */
  list: Record<string, any>[]
  /** 返回的总条数 */
  total: number
  /** 数据是否被截断（达到 max_rows 上限） */
  truncated?: boolean
  /** 最大行数限制 */
  max_rows?: number
}

/**
 * 通用 API 响应包装
 */
export interface CustomApiWrappedResponse {
  code: number
  data: CustomApiResponse
  message: string
}

/**
 * 常用规则 Key（仅供参考，实际以后台配置为准）
 */
export const CommonRuleKeys = {
  /** 最新内容 */
  LATEST_CONTENT: 'latest-content',
  /** 推荐内容 */
  RECOMMEND_CONTENT: 'recommend-content',
  /** 热门排行 */
  HOT_CONTENT: 'hot-content',
  /** 分类内容 */
  CATEGORY_CONTENT: 'category-content',
  /** 搜索内容 */
  SEARCH_CONTENT: 'search-content',
  /** 标签关联内容 */
  TAG_CONTENT: 'tag-content',
} as const

export type CommonRuleKey = typeof CommonRuleKeys[keyof typeof CommonRuleKeys]
