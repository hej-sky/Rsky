/**
 * 会员组权限类型定义
 * 
 * 定义前端用于会员组权限管理的类型和接口
 */

/**
 * 访问类型枚举
 */
export enum AccessType {
  FREE = 'free',           // 免费公开
  MEMBER = 'member',       // 所有会员
  GROUP = 'group',         // 指定会员组
  USER = 'user'            // 指定用户
}

/**
 * 权限检查结果
 */
export interface AccessCheckResult {
  allowed: boolean          // 是否允许访问
  reason: string            // 原因说明
  preview: {               // 预览信息
    allowed: boolean        // 是否允许预览
    length: number          // 预览长度
    is_guest?: boolean      // 是否访客预览（未登录时后端返回 true）
  }
  needLogin?: boolean       // 是否需要登录
}

/**
 * 内容访问信息（用于内容列表项）
 */
export interface ContentAccessInfo {
  allowed: boolean          // 是否允许访问
  reason: string            // 原因说明
  preview: {
    allowed: boolean
    length: number
    is_guest?: boolean      // 是否访客预览
  }
}

/**
 * 内容项（带权限信息）
 */
export interface ContentItem {
  id: number
  title: string
  subtitle?: string
  description?: string
  content: string           // 内容正文（无权限时会被替换为占位符）
  preview_content?: string  // 预览内容（无权限但有预览时返回）
  thumb?: string
  slug?: string             // 短链接标识
  catid?: number            // 栏目ID（后端字段名）
  category_id?: number      // 兼容旧前端字段
  category?: { id: number; name: string } | null // 预加载的栏目关联
  author?: string           // 作者/来源
  click?: number            // 浏览量
  inputtime?: number        // 发布时间（时间戳）
  updatetime?: number       // 更新时间（时间戳）
  created_at?: string       // 兼容格式化时间字段
  tags?: Array<{ id: number; name: string }> // 标签
  access_info?: ContentAccessInfo  // 权限信息
  has_full_access?: boolean        // 是否有完整访问权限
}

/**
 * 内容列表响应
 */
export interface ContentListResponse {
  list: ContentItem[]
  total: number
  page: number
  limit: number
  user_id: number
  has_login: boolean
}

/**
 * 会员组信息
 */
export interface UserGroup {
  id: number
  name: string
  description: string
  level: number
  price: number
  duration_days: number
  status: number
}

/**
 * 用户信息
 */
export interface UserInfo {
  id: number
  username: string
  nickname?: string
  status: number
  groups?: UserGroup[]      // 用户所属的会员组列表
  highest_group?: UserGroup // 最高等级会员组
  is_vip: boolean           // 是否是VIP
  vip_status_text: string   // VIP状态文本
}
