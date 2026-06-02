/**
 * 友情链接模块 API 封装
 *
 * 提供友情链接和分类的查询接口。
 *
 * 使用示例：
 * ```ts
 * import { getAllFriendlinks, getFriendlinkByCategory, getFriendlinkCategories } from '@/views/modules/friendlink/demo/api'
 * ```
 */
import request from '@/utils/request'
import type {
  Friendlink,
  FriendlinkCategory,
  GroupedFriendlinks,
} from './types'

/**
 * 获取所有已启用友情链接（无分页）
 *
 * 按 sort 升序、id 降序排列
 */
export function getAllFriendlinks(): Promise<{ data: Friendlink[] }> {
  return request({
    url: '/friendlink/all',
    method: 'get',
  })
}

/**
 * 获取友情链接详情
 *
 * @param id 友链ID
 */
export function getFriendlinkDetail(id: number): Promise<{ data: Friendlink }> {
  return request({
    url: `/friendlink/detail/${id}`,
    method: 'get',
  })
}

/**
 * 获取所有友情链接分类
 *
 * @returns 友链分类列表
 */
export function getFriendlinkCategories(): Promise<{ data: FriendlinkCategory[] }> {
  return request({
    url: '/friendlink/category/all',
    method: 'get',
  })
}

/**
 * 按分类ID获取友情链接
 *
 * @param categoryId 分类ID
 */
export function getFriendlinkByCategory(
  categoryId: number,
): Promise<{ data: Friendlink[] }> {
  return request({
    url: '/friendlink/getByCategory',
    method: 'get',
    params: { category_id: categoryId },
  })
}

/**
 * 工具方法：将友链列表按分类分组
 *
 * 前台展示时常用：每个分类下的友链放在一起
 *
 * @param links 友链列表
 * @param categories 分类列表
 */
export function groupFriendlinksByCategory(
  links: Friendlink[],
  categories: FriendlinkCategory[] = [],
): GroupedFriendlinks[] {
  const groups: GroupedFriendlinks[] = []

  // 1. 先按分类ID分组
  const map = new Map<number, Friendlink[]>()
  const uncategorized: Friendlink[] = []

  links.forEach((link) => {
    if (link.category_id) {
      if (!map.has(link.category_id)) map.set(link.category_id, [])
      map.get(link.category_id)!.push(link)
    } else {
      uncategorized.push(link)
    }
  })

  // 2. 按分类顺序生成组
  categories.forEach((cat) => {
    if (map.has(cat.id)) {
      groups.push({ category: cat, links: map.get(cat.id)! })
      map.delete(cat.id)
    }
  })

  // 3. 未匹配到分类的归到"未分类"
  if (uncategorized.length || map.size > 0) {
    const remaining = [...uncategorized, ...Array.from(map.values()).flat()]
    if (remaining.length) {
      groups.push({ category: null, links: remaining })
    }
  }

  return groups
}
