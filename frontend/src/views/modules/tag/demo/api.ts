/**
 * 标签模块 API 封装
 *
 * 提供标签的查询和替换能力。
 *
 * 使用示例：
 * ```ts
 * import { getAllTags, getTagMap, replaceTagNames } from '@/views/modules/tag/demo/api'
 * ```
 */
import request from '@/utils/request'
import type { Tag, TagMapItem } from './types'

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
 * 返回 slug=>name 的键值对，
 * 用于把内容中的 [tag:slug] 占位符替换为真实标签名。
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
 * 后端会将内容中的 [tag:slug] 替换为对应的标签名。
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
 * 工具方法：根据 count 计算标签热度等级
 *
 * 用于"标签云"场景的样式分级
 */
export function getTagLevel(count?: number): 'hot' | 'warm' | 'normal' {
  if (!count) return 'normal'
  if (count > 100) return 'hot'
  if (count > 50) return 'warm'
  return 'normal'
}

/**
 * 工具方法：根据 id 计算标签颜色类型
 *
 * 让标签云有更好的视觉差异
 */
export function getTagType(id: number): '' | 'success' | 'info' | 'warning' | 'danger' {
  const types: Array<'' | 'success' | 'info' | 'warning' | 'danger'> = ['', 'success', 'info', 'warning', 'danger']
  return types[id % types.length]
}
