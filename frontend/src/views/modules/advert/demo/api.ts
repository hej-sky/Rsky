/**
 * 广告模块 API 封装
 *
 * 统一封装广告相关的 HTTP 请求，
 * 使用 request 实例，自动处理 token、错误提示、响应拦截。
 *
 * 使用示例：
 * ```ts
 * import { getAllAdverts, getAdvertByPosition, recordAdvertClick } from '@/views/modules/advert/demo/api'
 * ```
 */
import request from '@/utils/request'
import type {
  Advert,
  AdvertByPositionResponse,
  AdvertPosition,
  ClickResponse,
} from './types'

/**
 * 获取所有已启用广告（无分页）
 *
 * 用于下拉选择等不需要分页的场景，
 * 仅返回 status=1 的广告。
 *
 * @returns 启用状态的广告列表
 */
export function getAllAdverts(): Promise<{ data: Advert[] }> {
  return request({
    url: '/advert/all',
    method: 'get',
  })
}

/**
 * 获取广告详情
 *
 * @param id 广告ID
 */
export function getAdvertDetail(id: number): Promise<{ data: Advert }> {
  return request({
    url: `/advert/detail/${id}`,
    method: 'get',
  })
}

/**
 * 按广告位 slug 获取广告（推荐使用）
 *
 * 后台为广告位设置唯一 slug，
 * 前台使用语义化标识而非数字ID，提高可读性。
 *
 * @param slug 广告位 slug 标识
 * @param type 可选，按类型过滤（image/text/custom）
 */
export function getAdvertBySlug(
  slug: string,
  type?: string,
): Promise<{ data: AdvertByPositionResponse }> {
  return request({
    url: '/advert/position',
    method: 'get',
    params: { slug, type },
  })
}

/**
 * 按广告位 ID 获取广告
 *
 * 适用于已知广告位数字ID的场景。
 *
 * @param positionId 广告位ID
 * @param type 可选，按类型过滤
 */
export function getAdvertsByPosition(
  positionId: number,
  type?: string,
): Promise<{ data: AdvertByPositionResponse }> {
  return request({
    url: '/advert/getByPosition',
    method: 'get',
    params: { position_id: positionId, type },
  })
}

/**
 * 记录广告点击
 *
 * 用户点击广告时调用，用于统计点击次数。
 * 调用后无论成功与否都应打开跳转链接。
 *
 * @param id 广告ID
 */
export function recordAdvertClick(id: number): Promise<{ data: ClickResponse }> {
  return request({
    url: `/advert/click/${id}`,
    method: 'post',
  })
}

/**
 * 获取所有广告位
 *
 * 用于前台页面展示广告位列表或生成导航。
 * 注意：当前默认接口为 /advert/getPositions（如不存在请使用其他端点）。
 */
export function getAllPositions(): Promise<{ data: AdvertPosition[] }> {
  return request({
    url: '/advert/getPositions',
    method: 'get',
  })
}
