/**
 * access.test.ts - 内容访问权限工具模块测试
 * 测试目标：@/utils/access
 * 覆盖内容：访问类型标签/文本映射、会员等级标签/文本映射、内容权限判断、
 *           预览权限判断、内容展示文本获取、权限提示消息生成、会员组归属与等级判断
 */
import { describe, it, expect } from 'vitest'
import {
  getAccessTypeTagType,
  getAccessTypeText,
  getGroupLevelTagType,
  getGroupLevelText,
  hasContentAccess,
  canPreviewContent,
  getContentDisplayText,
  getAccessPromptMessage,
  isUserInRequiredGroups,
  getUserHighestGroupLevel,
  hasRequiredGroupLevel
} from '@/utils/access'
import type { ContentItem, ContentAccessInfo, UserGroup } from '@/types/access'

describe('access.ts - 内容访问权限工具', () => {
  describe('getAccessTypeTagType - 访问类型到Element Plus标签样式的映射', () => {
    it('free应返回success', () => {
      // 免费内容用绿色(success)标签，表示公开可访问
      expect(getAccessTypeTagType('free')).toBe('success')
    })

    it('member应返回primary', () => {
      // 会员内容用蓝色(primary)标签，表示需要会员身份
      expect(getAccessTypeTagType('member')).toBe('primary')
    })

    it('group应返回warning', () => {
      // 指定会员组用橙色(warning)标签，表示有特定组限制
      expect(getAccessTypeTagType('group')).toBe('warning')
    })

    it('user应返回info', () => {
      // 指定用户用灰色(info)标签，表示仅特定用户可访问
      expect(getAccessTypeTagType('user')).toBe('info')
    })

    it('未知类型应返回info', () => {
      // 未知类型降级为info，保证UI不会因异常值崩溃
      expect(getAccessTypeTagType('unknown')).toBe('info')
    })

    it('空字符串应返回info', () => {
      // 空字符串同样降级为info
      expect(getAccessTypeTagType('')).toBe('info')
    })
  })

  describe('getAccessTypeText - 访问类型到中文显示文本的映射', () => {
    it('free应返回"免费公开"', () => {
      expect(getAccessTypeText('free')).toBe('免费公开')
    })

    it('member应返回"会员内容"', () => {
      expect(getAccessTypeText('member')).toBe('会员内容')
    })

    it('group应返回"指定会员组"', () => {
      expect(getAccessTypeText('group')).toBe('指定会员组')
    })

    it('user应返回"指定用户"', () => {
      expect(getAccessTypeText('user')).toBe('指定用户')
    })

    it('未知类型应返回"未知"', () => {
      // 未知类型显示"未知"，避免显示空白或技术性标识
      expect(getAccessTypeText('other')).toBe('未知')
    })
  })

  describe('getGroupLevelTagType - 会员等级到Element Plus标签样式的分段映射', () => {
    it('等级0应返回info', () => {
      // 等级0为免费用户，使用灰色标签
      expect(getGroupLevelTagType(0)).toBe('info')
    })

    it('等级1-9应返回空字符串（默认样式）', () => {
      // 初级会员使用默认样式，无特殊颜色
      expect(getGroupLevelTagType(1)).toBe('')
      expect(getGroupLevelTagType(5)).toBe('')
      expect(getGroupLevelTagType(9)).toBe('')
    })

    it('等级10-19应返回primary', () => {
      // 普通会员使用蓝色标签
      expect(getGroupLevelTagType(10)).toBe('primary')
      expect(getGroupLevelTagType(15)).toBe('primary')
      expect(getGroupLevelTagType(19)).toBe('primary')
    })

    it('等级20-29应返回success', () => {
      // 高级会员使用绿色标签
      expect(getGroupLevelTagType(20)).toBe('success')
      expect(getGroupLevelTagType(25)).toBe('success')
      expect(getGroupLevelTagType(29)).toBe('success')
    })

    it('等级30及以上应返回warning', () => {
      // VIP会员使用橙色标签，突出高级别身份
      expect(getGroupLevelTagType(30)).toBe('warning')
      expect(getGroupLevelTagType(100)).toBe('warning')
    })
  })

  describe('getGroupLevelText - 会员等级到中文显示文本的分段映射', () => {
    it('等级0应返回"免费"', () => {
      expect(getGroupLevelText(0)).toBe('免费')
    })

    it('等级1-9应返回"初级"', () => {
      expect(getGroupLevelText(1)).toBe('初级')
      expect(getGroupLevelText(9)).toBe('初级')
    })

    it('等级10-19应返回"普通"', () => {
      expect(getGroupLevelText(10)).toBe('普通')
      expect(getGroupLevelText(19)).toBe('普通')
    })

    it('等级20-29应返回"高级"', () => {
      expect(getGroupLevelText(20)).toBe('高级')
      expect(getGroupLevelText(29)).toBe('高级')
    })

    it('等级30及以上应返回"VIP"', () => {
      expect(getGroupLevelText(30)).toBe('VIP')
      expect(getGroupLevelText(99)).toBe('VIP')
    })
  })

  describe('hasContentAccess - 判断用户是否有内容访问权限', () => {
    it('access_info.allowed为true时应返回true', () => {
      const content = {
        id: 1,
        title: 'test',
        content: 'hello',
        access_info: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 后端明确返回allowed=true，表示有权限
      expect(hasContentAccess(content)).toBe(true)
    })

    it('access_info.allowed为false时应返回false', () => {
      const content = {
        id: 1,
        title: 'test',
        content: 'hello',
        access_info: { allowed: false, reason: '需要会员', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 后端明确返回allowed=false，表示无权限
      expect(hasContentAccess(content)).toBe(false)
    })

    it('无access_info时默认返回true（公开内容）', () => {
      const content = { id: 1, title: 'test', content: 'hello' } as ContentItem
      // 无权限信息时默认视为公开内容，允许访问
      expect(hasContentAccess(content)).toBe(true)
    })
  })

  describe('canPreviewContent - 判断用户是否可以预览受限内容', () => {
    it('preview.allowed为true时应返回true', () => {
      const content = {
        id: 1,
        title: 'test',
        content: 'hello',
        access_info: { allowed: false, reason: '', preview: { allowed: true, length: 100 } }
      } as ContentItem
      // 虽然无完整权限，但预览权限开启
      expect(canPreviewContent(content)).toBe(true)
    })

    it('preview.allowed为false时应返回false', () => {
      const content = {
        id: 1,
        title: 'test',
        content: 'hello',
        access_info: { allowed: false, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 预览权限也未开启，完全不可见
      expect(canPreviewContent(content)).toBe(false)
    })

    it('无access_info时默认返回false', () => {
      const content = { id: 1, title: 'test', content: 'hello' } as ContentItem
      // 无权限信息时默认不可预览，与hasContentAccess的默认true策略不同
      expect(canPreviewContent(content)).toBe(false)
    })
  })

  describe('getContentDisplayText - 根据权限状态返回内容的展示文本', () => {
    it('有权限时应返回完整内容', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '完整内容在这里',
        access_info: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 有权限时直接返回原始内容
      expect(getContentDisplayText(content)).toBe('完整内容在这里')
    })

    it('有权限且内容超长时应用省略号截断', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '这是一段很长的内容需要被截断处理',
        access_info: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 指定maxLength=5时，截取前5个字符并追加省略号
      expect(getContentDisplayText(content, 5)).toBe('这是一段很...')
    })

    it('有权限但maxLength不超过内容长度时应返回完整内容', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '短内容',
        access_info: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 内容长度3 < maxLength=100，无需截断
      expect(getContentDisplayText(content, 100)).toBe('短内容')
    })

    it('无权限但有预览时应返回预览内容', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '完整内容',
        preview_content: '这是预览内容',
        access_info: { allowed: false, reason: '需要会员', preview: { allowed: true, length: 6 } }
      } as ContentItem
      // 无完整权限但有预览，返回preview_content字段
      expect(getContentDisplayText(content)).toBe('这是预览内容')
    })

    it('无权限且无预览时应返回占位符', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '完整内容',
        access_info: { allowed: false, reason: 'member', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 完全无权限时返回锁定提示，引导用户升级
      expect(getContentDisplayText(content)).toContain('需要会员内容权限才能查看完整内容')
    })

    it('无权限且无预览且reason为空时应使用默认member类型', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '完整内容',
        access_info: { allowed: false, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // reason为空时降级为member类型的默认提示文案
      expect(getContentDisplayText(content)).toContain('需要会员内容权限才能查看完整内容')
    })

    it('内容为空字符串时应返回空字符串（有权限时）', () => {
      const content = {
        id: 1,
        title: 'test',
        content: '',
        access_info: { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      } as ContentItem
      // 有权限但内容本身为空，应返回空字符串而非占位符
      expect(getContentDisplayText(content)).toBe('')
    })
  })

  describe('getAccessPromptMessage - 根据权限信息生成用户提示消息', () => {
    it('有权限时应返回"您可以查看此内容"', () => {
      const info: ContentAccessInfo = { allowed: true, reason: '', preview: { allowed: false, length: 0 } }
      expect(getAccessPromptMessage(info)).toBe('您可以查看此内容')
    })

    it('有预览时应返回预览模式消息', () => {
      const info: ContentAccessInfo = { allowed: false, reason: '需要会员', preview: { allowed: true, length: 200 } }
      const msg = getAccessPromptMessage(info)
      // 预览模式消息应包含"预览模式"标识和可预览字符数
      expect(msg).toContain('预览模式')
      expect(msg).toContain('200字符')
    })

    it('无权限且无预览时应返回锁定消息', () => {
      const info: ContentAccessInfo = { allowed: false, reason: '需要登录', preview: { allowed: false, length: 0 } }
      const msg = getAccessPromptMessage(info)
      // 锁定消息应包含具体原因和通用提示
      expect(msg).toContain('需要登录')
      expect(msg).toContain('需要登录或相应权限才能访问')
    })
  })

  describe('isUserInRequiredGroups - 判断用户是否属于指定的会员组', () => {
    const groups: UserGroup[] = [
      { id: 1, name: '初级会员', description: '', level: 5, price: 0, duration_days: 0, status: 1 },
      { id: 3, name: '高级会员', description: '', level: 20, price: 100, duration_days: 30, status: 1 }
    ]

    it('用户在需要的会员组中应返回true', () => {
      // 用户组id=1在要求组[1,2]中，匹配成功
      expect(isUserInRequiredGroups(groups, [1, 2])).toBe(true)
    })

    it('用户不在需要的会员组中应返回false', () => {
      // 用户组id为1和3，均不在要求组[2,4]中
      expect(isUserInRequiredGroups(groups, [2, 4])).toBe(false)
    })

    it('用户组为空数组应返回false', () => {
      // 无会员组的用户不可能匹配任何要求组
      expect(isUserInRequiredGroups([], [1, 2])).toBe(false)
    })

    it('需要的组为空数组应返回false', () => {
      // 未配置要求组时，不视为满足条件
      expect(isUserInRequiredGroups(groups, [])).toBe(false)
    })

    it('用户组为null/undefined应返回false', () => {
      // 防御性编程：异常输入应返回false而非报错
      expect(isUserInRequiredGroups(null as any, [1])).toBe(false)
      expect(isUserInRequiredGroups(undefined as any, [1])).toBe(false)
    })
  })

  describe('getUserHighestGroupLevel - 获取用户最高会员等级', () => {
    it('应返回用户最高会员等级', () => {
      const groups: UserGroup[] = [
        { id: 1, name: '初级', description: '', level: 5, price: 0, duration_days: 0, status: 1 },
        { id: 2, name: '高级', description: '', level: 25, price: 0, duration_days: 0, status: 1 },
        { id: 3, name: '中级', description: '', level: 15, price: 0, duration_days: 0, status: 1 }
      ]
      // 多个组中应取最高等级25
      expect(getUserHighestGroupLevel(groups)).toBe(25)
    })

    it('空数组应返回0', () => {
      // 无会员组时等级为0
      expect(getUserHighestGroupLevel([])).toBe(0)
    })

    it('null/undefined应返回0', () => {
      // 防御性编程：异常输入返回0等级
      expect(getUserHighestGroupLevel(null as any)).toBe(0)
      expect(getUserHighestGroupLevel(undefined as any)).toBe(0)
    })

    it('只有一个组时应返回该组等级', () => {
      const groups: UserGroup[] = [
        { id: 1, name: 'VIP', description: '', level: 30, price: 0, duration_days: 0, status: 1 }
      ]
      expect(getUserHighestGroupLevel(groups)).toBe(30)
    })
  })

  describe('hasRequiredGroupLevel - 判断用户等级是否满足要求', () => {
    const groups: UserGroup[] = [
      { id: 1, name: '高级', description: '', level: 20, price: 0, duration_days: 0, status: 1 }
    ]

    it('用户等级满足要求应返回true', () => {
      // 等级20 >= 要求20，刚好满足
      expect(hasRequiredGroupLevel(groups, 20)).toBe(true)
      // 等级20 > 要求15，超出满足
      expect(hasRequiredGroupLevel(groups, 15)).toBe(true)
    })

    it('用户等级不满足要求应返回false', () => {
      // 等级20 < 要求25，不满足
      expect(hasRequiredGroupLevel(groups, 25)).toBe(false)
    })

    it('无会员组时应返回false（等级0 < 任何正数）', () => {
      // 无组时最高等级为0，任何正数要求都无法满足
      expect(hasRequiredGroupLevel([], 1)).toBe(false)
    })
  })
})
