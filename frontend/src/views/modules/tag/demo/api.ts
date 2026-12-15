/**
 * 标签模块 API 封装
 *
 * 全局自定义标签管理，用于管理站点全局变量
 * 如电话号码、邮箱、公司名称、地址等
 * 支持通过 [tag:slug] 占位符在内容中自动替换
 *
 * 使用示例：
 * ```ts
 * import { getAllTags, getTagMap, replaceTags } from '@/views/modules/tag/demo/api'
 * ```
 */
import request from '@/utils/request'
import type { Tag } from './types'

/**
 * 获取所有已启用标签（无分页）
 *
 * 按 sort 升序、id 降序排列
 */
export function getAllTags(): Promise<{ data: Tag[] }> {
  return request({
    url: '/tag/all',
    method: 'get',
  })
}

/**
 * 获取标签详情
 *
 * @param id 标签ID
 */
export function getTagDetail(id: number): Promise<{ data: Tag }> {
  return request({
    url: `/tag/detail/${id}`,
    method: 'get',
  })
}

/**
 * 获取标签字典
 *
 * 返回 slug=>值 的键值对，
 * 用于把内容中的 [tag:slug] 占位符替换为真实标签值。
 *
 * 例如：[tag:phone] -> 400-123-4567
 */
export function getTagMap(): Promise<{ data: Record<string, string> }> {
  return request({
    url: '/tag/getTagMap',
    method: 'get',
  })
}

/**
 * 替换内容中的标签
 *
 * 后端会将内容中的 [tag:slug] 替换为对应的标签值。
 *
 * @param content 待替换的内容
 */
export function replaceTags(content: string): Promise<{ data: { content: string } }> {
  return request({
    url: '/tag/replaceAll',
    method: 'post',
    data: { content },
  })
}

/**
 * 获取标签类型（用于标签云显示）
 *
 * 根据标签ID返回对应的Element Plus标签类型
 *
 * @param id 标签ID
 * @returns primary | success | warning | danger | info
 */
export function getTagType(id: number): 'primary' | 'success' | 'warning' | 'danger' | 'info' {
  const types = ['primary', 'success', 'warning', 'danger', 'info'] as const
  return types[id % types.length]
}

/**
 * 获取标签层级/尺寸（用于标签云显示）
 *
 * 根据标签使用次数返回对应的尺寸
 *
 * @param count 使用次数
 * @returns medium | small | large
 */
export function getTagLevel(count: number): string {
  if (count >= 100) return 'large'
  if (count >= 50) return 'medium'
  return 'small'
}
