/**
 * 标签工具函数
 * 
 * 提供标签映射获取和内容替换功能
 */
import request from './request'

// 标签映射缓存
let tagMapCache: Record<string, string> | null = null

/**
 * 获取标签映射表
 * 
 * @returns 标签映射对象
 */
export async function getTagMap(): Promise<Record<string, string>> {
  // 如果缓存存在，直接返回
  if (tagMapCache) {
    return tagMapCache
  }
  
  try {
    const res = await request.get<Record<string, string>>('/tag/map')
    const map: Record<string, string> = res.data || {}
    tagMapCache = map
    return map
  } catch (error) {
    console.error('获取标签映射失败:', error)
    return {}
  }
}

/**
 * 替换内容中的标签
 * 
 * @param content - 原始内容
 * @param tagMap - 标签映射表
 * @returns 替换后的内容
 */
export function replaceTags(content: string, tagMap: Record<string, string>): string {
  if (!content || !tagMap) {
    return content || ''
  }
  
  let result = content
  // 遍历标签映射，替换内容中的标签
  for (const [slug, value] of Object.entries(tagMap)) {
    const regex = new RegExp(`\\{${slug}\\}`, 'g')
    result = result.replace(regex, value)
  }
  
  return result
}

/**
 * 异步替换内容中的标签
 * 
 * @param content - 原始内容
 * @returns 替换后的内容
 */
export async function replaceTagsAsync(content: string): Promise<string> {
  if (!content) {
    return content || ''
  }
  
  const tagMap = await getTagMap()
  return replaceTags(content, tagMap)
}

/**
 * 清除标签缓存
 */
export function clearTagCache(): void {
  tagMapCache = null
}
