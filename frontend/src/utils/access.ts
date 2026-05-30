/**
 * 会员组权限工具函数
 * 
 * 提供前端端用于检查内容权限、处理预览、格式化权限信息等工具方法
 */
import type { AccessType, AccessCheckResult, ContentAccessInfo, ContentItem, UserGroup } from '@/types/access'

/**
 * 获取访问类型标签类型（用于Element Plus标签颜色）
 * 
 * @param accessType 访问类型
 * @returns Element Plus标签类型
 */
export function getAccessTypeTagType(accessType: string): string {
  const typeMap: Record<string, string> = {
    free: 'success',
    member: 'primary',
    group: 'warning',
    user: 'info'
  }
  return typeMap[accessType] || 'info'
}

/**
 * 获取访问类型文本
 * 
 * @param accessType 访问类型
 * @returns 中文描述
 */
export function getAccessTypeText(accessType: string): string {
  const textMap: Record<string, string> = {
    free: '免费公开',
    member: '会员内容',
    group: '指定会员组',
    user: '指定用户'
  }
  return textMap[accessType] || '未知'
}

/**
 * 获取会员组标签类型（根据等级）
 * 
 * @param level 会员等级
 * @returns Element Plus标签类型
 */
export function getGroupLevelTagType(level: number): string {
  if (level === 0) return 'info'
  if (level < 10) return ''
  if (level < 20) return 'primary'
  if (level < 30) return 'success'
  return 'warning'
}

/**
 * 获取会员组等级文本
 * 
 * @param level 会员等级
 * @returns 等级描述
 */
export function getGroupLevelText(level: number): string {
  if (level === 0) return '免费'
  if (level < 10) return '初级'
  if (level < 20) return '普通'
  if (level < 30) return '高级'
  return 'VIP'
}

/**
 * 检查内容是否有权限访问
 * 
 * @param content 内容项
 * @returns 是否有完整访问权限
 */
export function hasContentAccess(content: ContentItem): boolean {
  return content.access_info?.allowed ?? true
}

/**
 * 检查内容是否允许预览
 * 
 * @param content 内容项
 * @returns 是否允许预览
 */
export function canPreviewContent(content: ContentItem): boolean {
  return content.access_info?.preview?.allowed ?? false
}

/**
 * 获取内容显示文本
 * 
 * 根据权限返回不同的内容：
 * - 有权限：返回完整内容
 * - 无权限但有预览：返回预览内容
 * - 无权限且无预览：返回占位符
 * 
 * @param content 内容项
 * @param maxLength 最大显示长度（可选）
 * @returns 显示内容
 */
export function getContentDisplayText(content: ContentItem, maxLength?: number): string {
  // 有完整权限，返回完整内容
  if (hasContentAccess(content)) {
    const text = content.content || ''
    if (maxLength && text.length > maxLength) {
      return text.substring(0, maxLength) + '...'
    }
    return text
  }
  
  // 无权限但有预览
  if (canPreviewContent(content) && content.preview_content) {
    return content.preview_content
  }
  
  // 无权限且无预览
  return '🔒 需要' + getAccessTypeText(content.access_info?.reason || 'member') + '权限才能查看完整内容'
}

/**
 * 格式化权限提示消息
 * 
 * @param accessInfo 权限信息
 * @returns 提示消息
 */
export function getAccessPromptMessage(accessInfo: ContentAccessInfo): string {
  if (accessInfo.allowed) {
    return '您可以查看此内容'
  }
  
  if (accessInfo.preview.allowed) {
    return `🔓 预览模式（${accessInfo.preview.length}字符）- 登录后即可查看完整内容`
  }
  
  return `🔒 ${accessInfo.reason} - 需要登录或相应权限才能访问`
}

/**
 * 判断用户是否满足指定会员组的访问要求
 * 
 * @param userGroups 用户的会员组列表
 * @param requiredGroupIds 需要的会员组ID列表
 * @returns 是否满足
 */
export function isUserInRequiredGroups(userGroups: UserGroup[], requiredGroupIds: number[]): boolean {
  if (!userGroups || userGroups.length === 0) {
    return false
  }
  
  // 检查用户是否在任何一个需要的会员组中
  return userGroups.some(group => requiredGroupIds.includes(group.id))
}

/**
 * 获取用户最高会员等级
 * 
 * @param userGroups 用户的会员组列表
 * @returns 最高等级，无组返回0
 */
export function getUserHighestGroupLevel(userGroups: UserGroup[]): number {
  if (!userGroups || userGroups.length === 0) {
    return 0
  }
  
  return Math.max(...userGroups.map(g => g.level))
}

/**
 * 检查用户是否有指定等级或更高级别的会员组
 * 
 * @param userGroups 用户的会员组列表
 * @param requiredLevel 需要的最低等级
 * @returns 是否满足
 */
export function hasRequiredGroupLevel(userGroups: UserGroup[], requiredLevel: number): boolean {
  return getUserHighestGroupLevel(userGroups) >= requiredLevel
}
