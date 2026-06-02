/**
 * 单页模块 API 封装
 *
 * 提供单页（关于我们、联系方式等）的列表、详情查询。
 *
 * 使用示例：
 * ```ts
 * import { getAllPages, getPageDetail, getPageList } from '@/views/modules/page/demo/api'
 * ```
 */
import request from '@/utils/request'
import type { Page } from './types'

/**
 * 获取所有已启用单页（无分页）
 *
 * 适用于底部导航、站点地图等需要全量单页数据的场景。
 */
export function getAllPages(): Promise<{ data: Page[] }> {
  return request({
    url: '/page/all',
    method: 'get',
  })
}

/**
 * 获取单页列表（前台API）
 *
 * 与 all 接口返回相同内容，命名上区分用途。
 */
export function getPageList(): Promise<{ data: Page[] }> {
  return request({
    url: '/page/list',
    method: 'get',
  })
}

/**
 * 获取单页详情
 *
 * 同时支持数字ID和slug标识：
 * - 数字ID：/page/detail/123
 * - slug：/page/detail/about-us
 *
 * @param id 单页ID或slug
 */
export function getPageDetail(id: number | string): Promise<{ data: Page }> {
  return request({
    url: `/page/detail/${id}`,
    method: 'get',
  })
}

/**
 * 增加单页浏览量
 *
 * 单页浏览量在后台通过 click 字段统计，
 * 如需自动增加可调用此接口。
 *
 * @param id 单页ID
 */
export function incrementPageView(id: number): Promise<{ data: null }> {
  return request({
    url: `/page/click/${id}`,
    method: 'post',
  })
}
