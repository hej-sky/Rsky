/**
 * 内容模块 API 封装
 *
 * 统一封装内容、栏目、API输出规则相关的 HTTP 请求。
 * 包括：内容CRUD、栏目管理、API输出规则访问控制检查等。
 *
 * 使用示例：
 * ```ts
 * import {
 *   getContentList,
 *   getContentDetail,
 *   getContentCategories,
 *   getContentByRule,
 * } from '@/views/modules/content/demo/api'
 * ```
 */
import request from '@/utils/request'
import type {
  Category,
  Content,
  ContentListParams,
  PageListResponse,
  ApiOutputRule,
  AccessCheckResult,
} from './types'

/* ============================================================
 * 内容相关 API
 * ============================================================ */

/**
 * 获取内容列表（前台API，基础版）
 *
 * 支持按栏目ID、关键词、状态、标志位筛选
 *
 * @param params 查询参数
 */
export function getContentList(params?: ContentListParams): Promise<{ data: PageListResponse<Content> }> {
  return request({
    url: '/content/list',
    method: 'get',
    params,
  })
}

/**
 * 获取带访问权限检查的内容列表
 *
 * 返回的数据每条都带 access_info 字段，
 * 根据当前用户会员组判断是否有权限/可预览/无权限。
 *
 * @param params 查询参数
 */
export function getContentListWithAccess(
  params?: ContentListParams,
): Promise<{ data: PageListResponse<Content> }> {
  return request({
    url: '/content/list-with-access',
    method: 'get',
    params,
  })
}

/**
 * 获取内容详情
 *
 * 同时支持数字ID和slug标识查询：
 * - 数字ID：/content/detail/123
 * - slug：/content/detail/about-us
 *
 * @param id 内容ID或slug
 */
export function getContentDetail(id: number | string): Promise<{ data: Content }> {
  return request({
    url: `/content/detail/${id}`,
    method: 'get',
  })
}

/**
 * 检查内容访问权限
 *
 * 返回 access_info 字段，告知是否有访问权限/可预览/无权限。
 *
 * @param id 内容ID
 */
export function checkContentAccess(id: number | string): Promise<{ data: AccessCheckResult }> {
  return request({
    url: `/content/${id}/check-access`,
    method: 'get',
  })
}

/**
 * 获取所有已发布内容（无分页）
 *
 * 适用于导航菜单、全站搜索等需要全量数据的场景。
 */
export function getAllContents(): Promise<{ data: Content[] }> {
  return request({
    url: '/content/all',
    method: 'get',
  })
}

/* ============================================================
 * 栏目相关 API
 * ============================================================ */

/**
 * 获取所有已启用栏目（扁平列表）
 */
export function getContentCategories(): Promise<{ data: Category[] }> {
  return request({
    url: '/content/category/all',
    method: 'get',
  })
}

/**
 * 获取栏目树（带 children 的层级结构）
 */
export function getContentCategoryTree(): Promise<{ data: Category[] }> {
  return request({
    url: '/content/category/tree',
    method: 'get',
  })
}

/* ============================================================
 * API 输出规则（动态数据接口）
 * ============================================================ */

/**
 * 按规则获取内容列表
 *
 * 通过规则标识获取对应的内容列表，支持分页和自定义过滤参数。
 * 不同的 ruleKey 对应不同的内容规则，由后台 ApiOutputRule 配置。
 *
 * @param ruleKey 规则标识
 * @param params 自定义过滤参数
 */
export function getContentByRule(
  ruleKey: string,
  params?: Record<string, any>,
): Promise<{ data: PageListResponse<Record<string, any>> }> {
  return request({
    url: `/api/content/output/${ruleKey}`,
    method: 'get',
    params,
  })
}

/**
 * 按规则获取内容详情
 *
 * @param ruleKey 规则标识
 * @param id 内容ID
 * @param fields 可选，指定输出字段，逗号分隔
 */
export function getContentDetailByRule(
  ruleKey: string,
  id: number | string,
  fields?: string,
): Promise<{ data: Record<string, any> }> {
  return request({
    url: `/api/content/output/${ruleKey}`,
    method: 'get',
    params: { id, fields },
  })
}

/* ============================================================
 * 兼容旧版 - 通过 /api/content/output/{ruleKey}/{id} 风格
 * ============================================================ */
export function getContentByRuleRest(
  ruleKey: string,
  id?: number | string,
  params?: Record<string, any>,
) {
  const url = id !== undefined
    ? `/api/content/output/${ruleKey}/${id}`
    : `/api/content/output/${ruleKey}`
  return request({
    url,
    method: 'get',
    params: id === undefined ? params : undefined,
  })
}
