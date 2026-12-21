/**
 * 微信插件 API 封装
 *
 * 微信插件主要提供：
 * 1. 前台：OAuth 授权登录、JSSDK 配置
 * 2. 后台：菜单管理、素材管理、用户管理、自动回复等（管理端使用）
 *
 * 前台使用示例：
 * ```ts
 * import { getWechatAuthorizeUrl, getWechatJssdkConfig, getWechatConfig } from '@/views/modules/wechat/demo/api'
 * ```
 */
import request from '@/utils/request'
import type { WechatConfig, WechatLoginResult } from './types'

/**
 * 获取微信授权 URL
 *
 * 后端会构造微信 OAuth 授权地址并返回，前台直接 window.location.href 跳转。
 * 微信回调后会执行后端 callback 接口完成登录。
 *
 * @param redirectUri 回调地址（需URL编码）
 * @param scope 授权作用域：snsapi_base（静默）/ snsapi_userinfo（需用户确认）
 * @param state 自定义状态值，回调时原样返回
 */
export function getWechatAuthorizeUrl(
  redirectUri: string,
  scope: 'snsapi_base' | 'snsapi_userinfo' = 'snsapi_userinfo',
  state = 'state',
): Promise<{ data: { url: string } }> {
  return request({
    url: '/wechat/authorize',
    method: 'get',
    params: {
      redirect_uri: redirectUri,
      scope,
      state,
      purpose: 'login',
    },
  })
}

/**
 * 直接拼接 OAuth 授权 URL（备用）
 *
 * 当前端不方便调后端获取 URL 时，可直接用此函数拼接：
 *   https://open.weixin.qq.com/connect/oauth2/authorize?appid=...&redirect_uri=...&response_type=code&scope=...&state=...#wechat_redirect
 *
 * 注意：appid 需要从 /wechat/config 接口获取
 */
export function buildWechatAuthUrl(
  appid: string,
  redirectUri: string,
  scope: 'snsapi_base' | 'snsapi_userinfo' = 'snsapi_userinfo',
  state = 'state',
): string {
  const params = new URLSearchParams({
    appid,
    redirect_uri: redirectUri,
    response_type: 'code',
    scope,
    state,
  })
  return `https://open.weixin.qq.com/connect/oauth2/authorize?${params.toString()}#wechat_redirect`
}

/**
 * 获取 JSSDK 配置
 *
 * 用于在 H5 页面调用微信 JSSDK（分享、支付等）。
 * 后端会计算签名，前台使用 wx.config() 应用。
 *
 * @param url 当前页面 URL（需URL编码）
 */
export function getWechatJssdkConfig(
  url: string,
): Promise<{ data: {
  appId: string
  timestamp: number
  nonceStr: string
  signature: string
} }> {
  return request({
    url: '/wechat/jssdk',
    method: 'get',
    params: { url },
  })
}

/**
 * 获取微信基础配置
 *
 * 用于在登录页判断是否显示"微信登录"按钮。
 * 返回 service_enabled / login_enabled 等开关。
 */
export function getWechatConfig(): Promise<{ data: WechatConfig }> {
  // 修复(2026-12-19)：后端 getConfig 返回 enabled/appid(布尔)/wechat_*_enabled/wechat_auth_scope，
  // 而 demo 组件使用 service_enabled/login_enabled/web_auth_enabled/auth_scope 等字段。
  // 在此统一映射，避免 demo 因字段名不匹配而误判"未配置/未启用"。
  return request({
    url: '/wechat/config',
    method: 'get',
  }).then((res: any) => {
    const raw = res?.data || {}
    const mapped: WechatConfig = {
      appid: '', // 后端公开接口不返回明文 appid，前端拼接 OAuth URL 的备用方案需走 /wechat/authorize
      appid_configured: !!raw.appid,
      appsecret: '', // 后端公开配置不返回 appsecret，仅返回是否已配置的布尔值
      token: '',
      service_enabled: !!(raw.wechat_service_enabled ?? raw.enabled),
      login_enabled: !!(raw.wechat_login_enabled ?? raw.login_enabled),
      web_auth_enabled: !!(raw.wechat_web_auth_enabled ?? raw.web_auth_enabled),
      auth_scope: raw.wechat_auth_scope || 'snsapi_userinfo',
    }
    return { ...res, data: mapped }
  })
}

/**
 * 微信授权回调登录
 *
 * 在微信 OAuth 回调页面调用，传入微信返回的 code，
 * 后端会换取 openid/access_token 并完成登录。
 *
 * @param code 微信返回的授权码
 * @param state 可选，校验 state 防 CSRF
 */
export function wechatCallback(
  code: string,
  state?: string,
): Promise<{ data: WechatLoginResult }> {
  return request({
    url: '/wechat/callback',
    method: 'get',
    params: { code, state },
  })
}

/* ============================================================
 * 下列接口为后台管理使用，前台业务一般用不到
 * 仅作演示，实际调用需在 admin 后台
 * ============================================================ */

/** 微信关注用户列表 */
export function getWechatUserList(params?: any): Promise<{ data: any }> {
  return request({
    url: '/wechat/user/list',
    method: 'get',
    params,
  })
}

/** 微信自定义菜单列表 */
export function getWechatMenuList(): Promise<{ data: { list: any[]; total: number } }> {
  return request({
    url: '/wechat/menu/list',
    method: 'get',
  })
}

/** 微信素材列表 */
export function getWechatMaterialList(params?: any): Promise<{ data: any }> {
  return request({
    url: '/wechat/material/list',
    method: 'get',
    params,
  })
}
