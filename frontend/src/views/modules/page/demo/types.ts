/**
 * 单页模块类型定义
 *
 * 单页（Page）通常用于"关于我们"、"联系方式"、"服务条款"
 * 等不需要频繁更新的内容页面。
 */

/** 单页对象 */
export interface Page {
  id: number
  /** 单页标题 */
  title: string
  /** 单页内容（HTML） */
  content: string
  /** 页面目录（用于URL） */
  pagedir?: string
  /** SEO友好的URL别名 */
  slug?: string
  /** 所属栏目ID */
  catid: number
  /** 关键字（SEO） */
  keywords?: string
  /** 描述（SEO） */
  description?: string
  /** 状态：1=启用, 0=禁用 */
  status: number
  /** 浏览量 */
  click?: number
  /** 排序权重 */
  listorder?: number
  /** 创建时间 */
  inputtime?: number
  /** 更新时间 */
  updatetime?: number
  /** 模板文件 */
  template?: string
  /** 缩略图 */
  thumb?: string
}
