/**
 * 微信公众号 API 接口封装
 */
import request from '@/utils/request'

export const wechatApi = {
  // ==================== 微信配置 ====================
  /** 获取微信配置 */
  getConfig: () => request.get('/wechat/config'),
  /** 保存微信配置（后端路由为 wechat/saveSettings，非 wechat/config） */
  saveConfig: (data: Record<string, any>) => request.post('/wechat/saveSettings', data),

  // ==================== 客服消息 ====================
  custom: {
    /** 发送客服消息 */
    sendMessage: (data: { openid: string; msg_type: string; content?: string; media_id?: string }) =>
      request.post('/wechat/custom/send', data),
    /** 快捷发送文本 */
    sendText: (data: { openid: string; content: string }) =>
      request.post('/wechat/custom/sendText', data),
    /** 快捷发送图片 */
    sendImage: (data: { openid: string; media_id: string }) =>
      request.post('/wechat/custom/sendImage', data),
    /** 快捷发送语音 */
    sendVoice: (data: { openid: string; media_id: string }) =>
      request.post('/wechat/custom/sendVoice', data),
    /** 快捷发送视频 */
    sendVideo: (data: { openid: string; media_id: string }) =>
      request.post('/wechat/custom/sendVideo', data),
    /** 快捷发送图文 */
    sendNews: (data: { openid: string; articles: Array<{ title: string; description?: string; url?: string; picurl?: string }> }) =>
      request.post('/wechat/custom/sendNews', data),
    /** 发送正在输入状态 */
    sendTyping: (data: { openid: string }) =>
      request.post('/wechat/custom/sendTyping', data),
    /** 获取客服会话记录 */
    getMessages: (params: { page?: number; limit?: number; openid?: string; msg_type?: string; keyword?: string }) =>
      request.get('/wechat/custom/messages', { params }),
  },

  // ==================== 模板消息 ====================
  template: {
    /** 获取模板列表 */
    list: (params?: { page?: number; limit?: number }) => request.get('/wechat/template/list', { params }),
    /** 发送模板消息 */
    send: (data: { openid: string; template_id: string; data: Record<string, { value: string; color?: string }>; url?: string; miniprogram_appid?: string; miniprogram_pagepath?: string }) =>
      request.post('/wechat/template/send', data),
    /** 获取发送记录 */
    sendLog: (params: { page?: number; limit?: number; openid?: string; template_id?: string }) =>
      request.get('/wechat/template/sendLog', { params }),
    /** 添加模板配置 */
    add: (data: { template_id: string; title: string; content: string; example: string }) =>
      request.post('/wechat/template/add', data),
    /** 编辑模板配置 */
    edit: (id: number, data: { template_id?: string; title?: string; content?: string; example?: string; status?: number }) =>
      request.post('/wechat/template/edit', { id, ...data }),
    /** 删除模板配置 */
    delete: (id: number) => request.post('/wechat/template/delete', { id }),
    /** 获取行业 */
    getIndustry: () => request.get('/wechat/template/industry'),
    /** 设置行业 */
    setIndustry: (data: { industry_id1: number; industry_id2: number }) =>
      request.post('/wechat/template/setIndustry', data),
  },

  // ==================== 标签管理 ====================
  tag: {
    /** 获取标签列表 */
    list: (params?: { page?: number; limit?: number }) => request.get('/wechat/tag/list', { params }),
    /** 同步标签 */
    sync: () => request.post('/wechat/tag/sync'),
    /** 创建标签 */
    create: (data: { name: string }) => request.post('/wechat/tag/create', data),
    /** 更新标签 */
    update: (data: { id: number; name: string }) => request.post('/wechat/tag/update', data),
    /** 删除标签 */
    delete: (id: number) => request.post('/wechat/tag/delete', { id }),
    /** 给用户打标签 */
    tagUser: (data: { openid: string; tag_id: number }) => request.post('/wechat/tag/tagUser', data),
    /** 取消用户标签 */
    untagUser: (data: { openid: string; tag_id: number }) => request.post('/wechat/tag/untagUser', data),
    /** 获取用户标签 */
    getUserTags: (params: { openid: string }) => request.get('/wechat/tag/getUserTags', { params }),
    /** 按标签获取用户 */
    getUserByTag: (params: { tag_id: number; next_openid?: string }) =>
      request.get('/wechat/tag/getUserByTag', { params }),
  },

  // ==================== 用户增强 ====================
  userPlus: {
    /** 获取用户详细信息 */
    getInfo: (params: { openid: string }) => request.get('/wechat/user/info', { params }),
    /** 同步用户 */
    syncUser: (data: { openid: string }) => request.post('/wechat/user/syncUser', data),
    /** 修改备注 */
    updateRemark: (data: { openid: string; remark: string }) =>
      request.post('/wechat/user/updateRemark', data),
    /** 批量修改备注 */
    batchUpdateRemark: (data: { openid_list: string[]; remark: string }) =>
      request.post('/wechat/user/batchUpdateRemark', data),
    /** 获取黑名单 */
    getBlacklist: (params?: { begin_openid?: string }) =>
      request.get('/wechat/user/blacklist', { params }),
    /** 拉黑用户 */
    addToBlacklist: (data: { openid_list: string[] }) =>
      request.post('/wechat/user/addToBlacklist', data),
    /** 取消拉黑 */
    removeFromBlacklist: (data: { openid_list: string[] }) =>
      request.post('/wechat/user/removeFromBlacklist', data),
    /** 批量获取用户信息 */
    batchGetUserInfo: (data: { openid_list: string[] }) =>
      request.post('/wechat/user/batchGetUserInfo', data),
  },

  // ==================== 永久素材 ====================
  materialPlus: {
    /** 获取永久素材列表 */
    list: (params: { type: string; offset: number; count: number }) =>
      request.get('/wechat/material/plus/list', { params }),
    /** 上传永久素材 */
    upload: (formData: FormData) => request.post('/wechat/material/plus/upload', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }),
    /** 上传永久视频素材 */
    uploadVideo: (formData: FormData) => request.post('/wechat/material/plus/uploadVideo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }),
    /** 上传永久语音素材 */
    uploadVoice: (formData: FormData) => request.post('/wechat/material/plus/uploadVoice', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }),
    /** 删除永久素材 */
    delete: (data: { media_id: string }) => request.post('/wechat/material/plus/delete', data),
    /** 获取永久素材详情 */
    detail: (params: { media_id: string }) => request.get('/wechat/material/plus/detail', { params }),
    /** 获取素材数量统计 */
    getCount: () => request.get('/wechat/material/plus/count'),
    /** 下载永久素材 */
    download: (params: { media_id: string; save_path?: string }) =>
      request.get('/wechat/material/plus/download', { params }),
  },

  // ==================== 高级群发 ====================
  massPlus: {
    /** 按标签群发 */
    sendByTag: (data: { tag_id: number; msg_type: string; content?: string; media_id?: string }) =>
      request.post('/wechat/mass/sendByTag', data),
    /** 按OpenID群发 */
    sendByOpenid: (data: { openid_list: string[] | string; msg_type: string; content?: string; media_id?: string }) =>
      request.post('/wechat/mass/sendByOpenid', data),
    /** 群发图文 */
    sendNews: (data: { tag_id?: number; is_to_all?: boolean; articles: Array<any> }) =>
      request.post('/wechat/mass/sendNews', data),
    /** 群发视频 */
    sendVideo: (data: { tag_id?: number; is_to_all?: boolean; media_id: string }) =>
      request.post('/wechat/mass/sendVideo', data),
    /** 群发语音 */
    sendVoice: (data: { tag_id?: number; is_to_all?: boolean; media_id: string }) =>
      request.post('/wechat/mass/sendVoice', data),
    /** 预览群发 */
    preview: (data: { preview_openid: string; msg_type: string; content?: string; media_id?: string }) =>
      request.post('/wechat/mass/preview', data),
    /** 查询群发状态 */
    getStatus: (params: { msg_id: string }) => request.get('/wechat/mass/status', { params }),
    /** 撤销群发 */
    cancel: (data: { msg_id: string; article_idx?: number }) =>
      request.post('/wechat/mass/cancel', data),
  },

  // ==================== 草稿箱 ====================
  draft: {
    /** 获取草稿列表 */
    list: (params: { offset?: number; count?: number }) => request.get('/wechat/draft/list', { params }),
    /** 创建草稿 */
    create: (data: { articles: Array<{ title: string; author?: string; content: string; thumb_media_id: string; digest?: string; show_cover?: number; content_source_url?: string; need_open_comment?: number; only_fans_can_comment?: number }> }) =>
      request.post('/wechat/draft/create', data),
    /** 更新草稿 */
    update: (data: { media_id: string; index: number; articles: Array<any> }) =>
      request.post('/wechat/draft/update', data),
    /** 获取草稿详情 */
    detail: (params: { media_id?: string; id?: number }) => request.get('/wechat/draft/detail', { params }),
    /** 删除草稿 */
    delete: (data: { media_id?: string; id?: number }) => request.post('/wechat/draft/delete', data),
    /** 从内容管理创建草稿 */
    createFromContent: (data: { content_id: number }) =>
      request.post('/wechat/draft/createFromContent', data),
  },

  // ==================== 发布管理 ====================
  publish: {
    /** 获取发布列表 */
    list: (params: { offset?: number; count?: number }) => request.get('/wechat/publish/list', { params }),
    /** 发布草稿 */
    publish: (data: { draft_id?: number; media_id?: string }) =>
      request.post('/wechat/publish/publish', data),
    /** 获取发布状态 */
    getStatus: (params: { publish_id: string }) => request.get('/wechat/publish/status', { params }),
    /** 删除已发布文章 */
    delete: (data: { article_id: string }) => request.post('/wechat/publish/delete', data),
  },

  // ==================== 场景增强 ====================
  scenePlus: {
    /** 获取场景列表 */
    list: (params: { page?: number; limit?: number }) =>
      request.get('/wechat/scene/plus/list', { params }),
    /** 创建场景 */
    create: (data: { name: string; scene_id?: number; scene_str?: string; is_permanent?: number; description?: string }) =>
      request.post('/wechat/scene/plus/create', data),
    /** 生成二维码 */
    generate: (data: { id: number }) => request.post('/wechat/scene/plus/generate', data),
    /** 生成永久二维码 */
    generatePermanent: (data: { id?: number; scene_str?: string }) =>
      request.post('/wechat/scene/plus/generatePermanent', data),
    /** 生成临时二维码 */
    generateTemp: (data: { scene_id: number; expire_seconds?: number }) =>
      request.post('/wechat/scene/plus/generateTemp', data),
    /** 删除场景 */
    delete: (id: number) => request.post('/wechat/scene/plus/delete', { id }),
  },

  // ==================== 数据统计 ====================
  stats: {
    /** 用户增长概况 */
    getUserSummary: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/userSummary', { params }),
    /** 用户累积数据 */
    getUserCumulate: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/userCumulate', { params }),
    /** 图文群发统计 */
    getArticleSummary: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/articleSummary', { params }),
    /** 图文总统计 */
    getArticleTotal: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/articleTotal', { params }),
    /** 消息发送概况 */
    getUpstreamMsg: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/upstreamMsg', { params }),
    /** 消息发送分布 */
    getUpstreamMsgDist: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/upstreamMsgDist', { params }),
    /** 消息分时汇总 */
    getUpstreamMsgHour: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/upstreamMsgHour', { params }),
    /** 接口分析 */
    getInterfaceSummary: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/interfaceSummary', { params }),
    /** 分享转发统计 */
    getShareSummary: (params: { begin_date: string; end_date: string }) =>
      request.get('/wechat/stats/shareSummary', { params }),
  },

  // ==================== 辅助工具 ====================
  helper: {
    /** 清除API配额 */
    clearQuota: () => request.post('/wechat/helper/clearQuota'),
    /** 获取服务器IP */
    getCallbackIp: () => request.get('/wechat/helper/callbackIp'),
    /** 长链接转短链接 */
    createShortUrl: (data: { long_url: string }) =>
      request.post('/wechat/helper/createShortUrl', data),
    /** 健康检查 */
    checkHealth: () => request.get('/wechat/helper/checkHealth'),
  },

  // ==================== 菜单增强 ====================
  menuPlus: {
    /** 从微信拉取菜单 */
    fetch: () => request.post('/wechat/menu/fetch'),
    /** 删除所有菜单 */
    deleteAll: () => request.post('/wechat/menu/deleteAll'),
    /** 创建个性化菜单 */
    createConditional: (data: { button: Array<any>; matchrule: { tag_id?: string; sex?: string; country?: string; province?: string; city?: string; client_type?: string; language?: string } }) =>
      request.post('/wechat/menu/createConditional', data),
    /** 删除个性化菜单 */
    deleteConditional: (data: { menu_id: string }) =>
      request.post('/wechat/menu/deleteConditional', data),
    /** 测试个性化菜单匹配 */
    tryMatch: (data: { user_id: string }) => request.post('/wechat/menu/tryMatch', data),
  },
}
