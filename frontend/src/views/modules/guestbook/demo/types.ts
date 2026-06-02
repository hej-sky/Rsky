/**
 * 留言模块类型定义
 */

/** 留言对象 */
export interface Guestbook {
  id: number
  /** 留言人姓名 */
  name: string
  /** 留言主题 */
  title?: string
  /** 留言内容 */
  bookmsg: string
  /** 联系方式（邮箱/手机/QQ 等） */
  contact?: string
  /** 提交者IP */
  ip?: string
  /** 提交时间（Unix时间戳） */
  booktime?: number | string
  /** 审核状态：0=未审核, 1=已审核 */
  ischeck?: number
  ischeck_text?: string
  /** 阅读状态：0=未读, 1=已读 */
  isread?: number
  isread_text?: string
  /** 管理员回复 */
  reply?: string
  /** 回复时间（Unix时间戳） */
  replytime?: number
}

/** 提交留言的请求参数（白名单字段） */
export interface GuestbookSubmitParams {
  name: string
  title?: string
  bookmsg: string
  contact?: string
}

/** 留言列表分页响应 */
export interface GuestbookListResponse {
  list: Guestbook[]
  total: number
  page: number
  limit: number
}

/** 列表查询参数 */
export interface GuestbookListParams {
  page?: number
  limit?: number
}
