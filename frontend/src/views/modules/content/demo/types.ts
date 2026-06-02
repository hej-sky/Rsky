/**
 * 内容模块类型定义
 *
 * 内容模块是 RskyCMS 的核心插件，提供文章/新闻的增删改查、
 * 栏目管理、API 输出规则、访问权限控制等完整能力。
 */

/** 内容状态枚举 */
export enum ContentStatus {
  DRAFT = 0,        // 草稿
  PUBLISHED = 1,    // 已发布
  TRASH = -1,       // 已删除/回收站
}

/** 栏目对象 */
export interface Category {
  id: number
  name: string
  slug?: string
  parent_id?: number
  description?: string
  listorder?: number
  status: number
  /** 子栏目（树形结构中） */
  children?: Category[]
}

/** 内容对象 */
export interface Content {
  id: number
  /** 标题 */
  title: string
  /** 副标题 */
  subtitle?: string
  /** 简介 */
  description?: string
  /** 内容正文（HTML格式） */
  content: string
  /** 缩略图 */
  thumb?: string
  /** 作者 */
  author?: string
  /** 来源 */
  source?: string
  /** 所属栏目ID */
  catid: number
  /** 栏目对象（预加载） */
  category?: Category
  /** 状态：1=发布, 0=草稿 */
  status: number
  /** 浏览量 */
  click?: number
  /** 排序权重 */
  listorder?: number
  /** 标志位，如 h=头条, r=推荐 */
  flag?: string
  /** slug别名（SEO友好URL） */
  slug?: string
  /** 标签，逗号分隔 */
  tags?: string
  /** 发布时间（Unix时间戳） */
  inputtime?: number
  /** 更新时间（Unix时间戳） */
  updatetime?: number
  /** SEO 关键字 */
  keywords?: string
  /** SEO 描述 */
  meta_description?: string
  /** 访问权限信息（带权限检查的列表会返回） */
  access_info?: ContentAccessInfo
}

/** 内容访问权限信息 */
export interface ContentAccessInfo {
  allowed: boolean
  reason: string
  preview: {
    allowed: boolean
    length: number
  }
}

/** 列表分页响应 */
export interface PageListResponse<T = Content> {
  list: T[]
  total: number
  page: number
  limit: number
}

/** 列表查询参数 */
export interface ContentListParams {
  page?: number
  limit?: number
  catid?: number | string
  keyword?: string
  status?: number
  flag?: string
}

/** API 输出规则对象 */
export interface ApiOutputRule {
  id: number
  /** 规则标识（前端调用的 key） */
  rule_key: string
  /** 规则名称 */
  rule_name: string
  /** 数据表名（content/category） */
  table_name: string
  /** 字段白名单/黑名单 */
  output_fields?: string
  /** 过滤条件JSON */
  filter_conditions?: string
  /** 排序规则 */
  sort_rules?: string
  /** 是否允许详情 */
  allow_detail?: number
  /** 是否启用缓存 */
  cache_enabled?: number
  /** 缓存时长（秒） */
  cache_ttl?: number
  /** 关联数据 */
  relations?: string
  status: number
}

/** 访问权限检查响应 */
export interface AccessCheckResult {
  allowed: boolean
  reason: string
  preview: {
    allowed: boolean
    length: number
  }
  need_login?: boolean
  content?: Content
  preview_content?: string
}
