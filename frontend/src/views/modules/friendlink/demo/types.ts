/**
 * 友情链接模块类型定义
 */

/** 友情链接对象 */
export interface Friendlink {
  id: number
  /** 网站名称 */
  name: string
  /** 网站地址 */
  url: string
  /** LOGO 图片地址 */
  logo?: string
  /** 网站描述 */
  description?: string
  /** 所属分类ID */
  category_id?: number
  /** 预加载的分类对象 */
  category?: FriendlinkCategory
  /** 排序权重 */
  sort: number
  /** 状态：1=启用, 0=禁用 */
  status: number
  /** 联系方式 */
  contact?: string
  /** 创建时间（Unix时间戳） */
  inputtime?: number
}

/** 友链分类对象 */
export interface FriendlinkCategory {
  id: number
  /** 分类名称 */
  name: string
  /** 分类描述 */
  description?: string
  /** 排序 */
  sort: number
  /** 状态 */
  status: number
}

/** 按分类分组后的友链数据 */
export interface GroupedFriendlinks {
  category: FriendlinkCategory | null
  links: Friendlink[]
}
