/**
 * 留言模块 API 封装
 *
 * 提供前台用户提交留言、查询已审核留言列表的能力。
 *
 * 使用示例：
 * ```ts
 * import { submitGuestbook, getGuestbookList } from '@/views/modules/guestbook/demo/api'
 * ```
 */
import request from '@/utils/request'
import type {
  Guestbook,
  GuestbookListParams,
  GuestbookListResponse,
  GuestbookSubmitParams,
} from './types'

/**
 * 提交留言（前台API）
 *
 * 后端使用白名单过滤，仅接受 name/title/bookmsg/contact 四个字段，
 * ischeck/isread 等状态字段由服务端控制，防止伪造。
 *
 * @param params 留言内容
 */
export function submitGuestbook(
  params: GuestbookSubmitParams,
): Promise<{ data: Guestbook }> {
  return request({
    url: '/guestbook/add',
    method: 'post',
    data: params,
  })
}

/**
 * 获取已审核留言列表（前台API）
 *
 * 仅返回 ischeck=1 的留言，按ID降序排列。
 *
 * @param params 分页参数
 */
export function getGuestbookList(
  params?: GuestbookListParams,
): Promise<{ data: GuestbookListResponse }> {
  return request({
    url: '/guestbook/frontList',
    method: 'get',
    params,
  })
}

/**
 * 获取留言详情
 *
 * @param id 留言ID
 */
export function getGuestbookDetail(id: number): Promise<{ data: Guestbook }> {
  return request({
    url: `/guestbook/detail/${id}`,
    method: 'get',
  })
}
