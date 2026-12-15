/**
 * 标签模块类型定义
 *
 * 全局自定义标签管理，用于管理站点全局变量
 * 如电话号码、邮箱、公司名称、地址等
 * 支持通过 [tag:slug] 占位符在内容中自动替换
 */

/** 标签对象 */
export interface Tag {
  id: number
  /** 标签名称（如：联系电话、公司名称） */
  name: string
  /** 标签别名（用于 [tag:slug] 替换） */
  slug: string
  /** 标签值（替换后的内容） */
  description?: string
  /** 状态：1=启用, 0=禁用 */
  status: number
  /** 排序权重 */
  sort?: number
  /** 创建时间 */
  inputtime?: number
  /** 使用次数（部分接口返回，用于标签云展示） */
  count?: number
}

/** 标签字典项（slug => 标签值） */
export interface TagMapItem {
  /** 标签slug（key） */
  slug: string
  /** 标签值（value） */
  name: string
}
