/**
 * 广告模块类型定义
 *
 * 定义广告模块涉及的所有数据结构和参数类型，
 * 方便在其他组件中导入使用。
 */

/**
 * 广告类型枚举
 * - image: 图片广告
 * - text:  文字广告
 * - custom: 自定义HTML广告
 */
export type AdvertType = 'image' | 'text' | 'custom'

/**
 * 广告对象
 *
 * 后台广告管理存储的广告主数据，
 * 含图片/文字/自定义三种类型，对应不同展示形式
 */
export interface Advert {
  /** 广告ID */
  id: number
  /** 广告标题 */
  title: string
  /** 广告类型 */
  type: AdvertType
  /** 广告内容（图片URL/文字/HTML片段） */
  content: string
  /** 跳转链接 */
  link?: string
  /** 广告描述 */
  description?: string
  /** 所属广告位ID */
  position_id?: number
  /** 状态：1=启用，0=禁用 */
  status: number
  /** 排序权重，数字越小越靠前 */
  sort?: number
  /** 点击次数 */
  click_count?: number
  /** 开始时间（Unix时间戳，0=不限制） */
  start_time?: number
  /** 结束时间（Unix时间戳，0=不限制） */
  end_time?: number
  /** 创建时间（Unix时间戳） */
  inputtime?: number
}

/**
 * 广告位对象
 *
 * 用于按广告位维度组织广告，
 * 前台通过 position_id 或 slug 获取对应广告
 */
export interface AdvertPosition {
  /** 广告位ID */
  id: number
  /** 广告位名称 */
  name: string
  /** 广告位标识（用于URL参数slug查询） */
  slug?: string
  /** 广告位描述 */
  description?: string
  /** 宽度（像素） */
  width?: number
  /** 高度（像素） */
  height?: number
  /** 状态 */
  status: number
  /** 排序 */
  sort?: number
}

/**
 * 按广告位查询广告的响应
 */
export interface AdvertByPositionResponse {
  position: AdvertPosition
  adverts: Advert[]
}

/**
 * 点击统计响应
 */
export interface ClickResponse {
  message: string
}
