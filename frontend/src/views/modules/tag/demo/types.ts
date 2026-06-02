/**
 * 标签模块类型定义
 */

/** 标签对象 */
export interface Tag {
  id: number
  /** 标签名称 */
  name: string
  /** 标签别名（用于URL） */
  slug: string
  /** 标签描述 */
  description?: string
  /** 使用次数（关联内容数） */
  count?: number
  /** 状态：1=启用, 0=禁用 */
  status: number
  /** 排序权重 */
  sort?: number
  /** 创建时间 */
  inputtime?: number
}

/** 标签字典项（key=>value） */
export interface TagMapItem {
  /** 标签slug（key） */
  slug: string
  /** 标签名（value） */
  name: string
}
