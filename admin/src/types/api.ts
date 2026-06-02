/**
 * API 响应类型定义
 */

export interface ApiResponse<T = any> {
  code: number
  message: string
  data: T
  type?: string
}

export interface ApiData<T = any> extends ApiResponse<T> {
  code: 200 | 0
}

export interface PaginatedData<T> {
  list: T[]
  total: number
  page: number
  limit: number
}

export interface ListQueryParams {
  page?: number
  limit?: number
  keyword?: string
  sort?: string
  [key: string]: any
}