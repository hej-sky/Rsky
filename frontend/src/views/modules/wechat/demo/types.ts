/**
 * 微信插件类型定义
 *
 * 微信插件主要用于后台管理（菜单、素材、用户、自动回复），
 * 前台主要使用 OAuth 授权登录相关接口。
 */

/** 微信用户对象 */
export interface WechatUser {
  id: number
  /** 微信 OpenID */
  openid: string
  /** 微信 UnionID（多应用统一） */
  unionid?: string
  /** 昵称 */
  nickname: string
  /** 头像 */
  headimgurl?: string
  /** 性别：1=男, 2=女, 0=未知 */
  sex?: number
  /** 国家 */
  country?: string
  /** 省份 */
  province?: string
  /** 城市 */
  city?: string
  /** 是否关注公众号 */
  subscribe?: number
  /** 关注时间 */
  subscribe_time?: number
  /** 关联的本系统用户ID */
  user_id?: number
  /** 状态 */
  status: number
  /** 创建时间 */
  inputtime?: number
}

/** 微信自定义菜单 */
export interface WechatMenu {
  id: number
  /** 菜单名称 */
  name: string
  /** 父级ID，0=顶级 */
  parent_id: number
  /** 父级名称 */
  parent_name?: string
  /** 菜单类型：click/view/miniprogram/... */
  type: string
  /** 事件key（click等类型） */
  key?: string
  /** 跳转URL（view类型） */
  url?: string
  /** 排序 */
  sort: number
  /** 状态 */
  status: number
}

/** 微信素材 */
export interface WechatMaterial {
  id: number
  /** 类型：image/voice/video/news */
  type: string
  /** 标题 */
  title?: string
  /** 媒体ID（微信返回） */
  media_id?: string
  /** 本地URL */
  url: string
  /** 描述 */
  description?: string
  /** 内容（图文的正文） */
  content?: string
  /** 图文列表（type=news时） */
  articles?: WechatMaterial[]
  /** 创建时间 */
  inputtime?: number
}

/** 微信配置 */
export interface WechatConfig {
  appid: string
  /** 后端公开接口仅返回 appid 是否已配置（布尔），不返回明文 */
  appid_configured: boolean
  appsecret: string
  token: string
  /** 服务是否启用 */
  service_enabled: boolean
  /** 微信快捷登录是否启用 */
  login_enabled: boolean
  /** 网页授权是否启用 */
  web_auth_enabled: boolean
  /** 授权作用域 */
  auth_scope: 'snsapi_base' | 'snsapi_userinfo'
}

/** 授权回调返回的登录结果 */
export interface WechatLoginResult {
  token?: string
  user?: {
    id: number
    username: string
    nickname: string
    avatar?: string
  }
  is_new?: boolean
  need_bind?: boolean
  openid?: string
}
