import { n as request } from "./_plugin-vue_export-helper-CkwRyMb-.js";
// admin/src/api/wechat.ts
/**
* 微信公众号 API 接口封装
*/
var wechatApi = {
	/** 获取微信配置 */
	getConfig: () => request.get("/wechat/config"),
	/** 保存微信配置（后端路由为 wechat/saveSettings，非 wechat/config） */
	saveConfig: (data) => request.post("/wechat/saveSettings", data),
	custom: {
		/** 发送客服消息 */
		sendMessage: (data) => request.post("/wechat/custom/send", data),
		/** 快捷发送文本 */
		sendText: (data) => request.post("/wechat/custom/sendText", data),
		/** 快捷发送图片 */
		sendImage: (data) => request.post("/wechat/custom/sendImage", data),
		/** 快捷发送语音 */
		sendVoice: (data) => request.post("/wechat/custom/sendVoice", data),
		/** 快捷发送视频 */
		sendVideo: (data) => request.post("/wechat/custom/sendVideo", data),
		/** 快捷发送图文 */
		sendNews: (data) => request.post("/wechat/custom/sendNews", data),
		/** 发送正在输入状态 */
		sendTyping: (data) => request.post("/wechat/custom/sendTyping", data),
		/** 获取客服会话记录 */
		getMessages: (params) => request.get("/wechat/custom/messages", { params })
	},
	template: {
		/** 获取模板列表 */
		list: (params) => request.get("/wechat/template/list", { params }),
		/** 发送模板消息 */
		send: (data) => request.post("/wechat/template/send", data),
		/** 获取发送记录 */
		sendLog: (params) => request.get("/wechat/template/sendLog", { params }),
		/** 添加模板配置 */
		add: (data) => request.post("/wechat/template/add", data),
		/** 编辑模板配置 */
		edit: (id, data) => request.post("/wechat/template/edit", {
			id,
			...data
		}),
		/** 删除模板配置 */
		delete: (id) => request.post("/wechat/template/delete", { id }),
		/** 获取行业 */
		getIndustry: () => request.get("/wechat/template/industry"),
		/** 设置行业 */
		setIndustry: (data) => request.post("/wechat/template/setIndustry", data)
	},
	tag: {
		/** 获取标签列表 */
		list: (params) => request.get("/wechat/tag/list", { params }),
		/** 同步标签 */
		sync: () => request.post("/wechat/tag/sync"),
		/** 创建标签 */
		create: (data) => request.post("/wechat/tag/create", data),
		/** 更新标签 */
		update: (data) => request.post("/wechat/tag/update", data),
		/** 删除标签 */
		delete: (id) => request.post("/wechat/tag/delete", { id }),
		/** 给用户打标签 */
		tagUser: (data) => request.post("/wechat/tag/tagUser", data),
		/** 取消用户标签 */
		untagUser: (data) => request.post("/wechat/tag/untagUser", data),
		/** 获取用户标签 */
		getUserTags: (params) => request.get("/wechat/tag/getUserTags", { params }),
		/** 按标签获取用户 */
		getUserByTag: (params) => request.get("/wechat/tag/getUserByTag", { params })
	},
	userPlus: {
		/** 获取用户详细信息 */
		getInfo: (params) => request.get("/wechat/user/info", { params }),
		/** 同步用户 */
		syncUser: (data) => request.post("/wechat/user/syncUser", data),
		/** 修改备注 */
		updateRemark: (data) => request.post("/wechat/user/updateRemark", data),
		/** 批量修改备注 */
		batchUpdateRemark: (data) => request.post("/wechat/user/batchUpdateRemark", data),
		/** 获取黑名单 */
		getBlacklist: (params) => request.get("/wechat/user/blacklist", { params }),
		/** 拉黑用户 */
		addToBlacklist: (data) => request.post("/wechat/user/addToBlacklist", data),
		/** 取消拉黑 */
		removeFromBlacklist: (data) => request.post("/wechat/user/removeFromBlacklist", data),
		/** 批量获取用户信息 */
		batchGetUserInfo: (data) => request.post("/wechat/user/batchGetUserInfo", data)
	},
	materialPlus: {
		/** 获取永久素材列表 */
		list: (params) => request.get("/wechat/material/plus/list", { params }),
		/** 上传永久素材 */
		upload: (formData) => request.post("/wechat/material/plus/upload", formData, { headers: { "Content-Type": "multipart/form-data" } }),
		/** 上传永久视频素材 */
		uploadVideo: (formData) => request.post("/wechat/material/plus/uploadVideo", formData, { headers: { "Content-Type": "multipart/form-data" } }),
		/** 上传永久语音素材 */
		uploadVoice: (formData) => request.post("/wechat/material/plus/uploadVoice", formData, { headers: { "Content-Type": "multipart/form-data" } }),
		/** 删除永久素材 */
		delete: (data) => request.post("/wechat/material/plus/delete", data),
		/** 获取永久素材详情 */
		detail: (params) => request.get("/wechat/material/plus/detail", { params }),
		/** 获取素材数量统计 */
		getCount: () => request.get("/wechat/material/plus/count"),
		/** 下载永久素材 */
		download: (params) => request.get("/wechat/material/plus/download", { params })
	},
	massPlus: {
		/** 按标签群发 */
		sendByTag: (data) => request.post("/wechat/mass/sendByTag", data),
		/** 按OpenID群发 */
		sendByOpenid: (data) => request.post("/wechat/mass/sendByOpenid", data),
		/** 群发图文 */
		sendNews: (data) => request.post("/wechat/mass/sendNews", data),
		/** 群发视频 */
		sendVideo: (data) => request.post("/wechat/mass/sendVideo", data),
		/** 群发语音 */
		sendVoice: (data) => request.post("/wechat/mass/sendVoice", data),
		/** 预览群发 */
		preview: (data) => request.post("/wechat/mass/preview", data),
		/** 查询群发状态 */
		getStatus: (params) => request.get("/wechat/mass/status", { params }),
		/** 撤销群发 */
		cancel: (data) => request.post("/wechat/mass/cancel", data)
	},
	draft: {
		/** 获取草稿列表 */
		list: (params) => request.get("/wechat/draft/list", { params }),
		/** 创建草稿 */
		create: (data) => request.post("/wechat/draft/create", data),
		/** 更新草稿 */
		update: (data) => request.post("/wechat/draft/update", data),
		/** 获取草稿详情 */
		detail: (params) => request.get("/wechat/draft/detail", { params }),
		/** 删除草稿 */
		delete: (data) => request.post("/wechat/draft/delete", data),
		/** 从内容管理创建草稿 */
		createFromContent: (data) => request.post("/wechat/draft/createFromContent", data)
	},
	publish: {
		/** 获取发布列表 */
		list: (params) => request.get("/wechat/publish/list", { params }),
		/** 发布草稿 */
		publish: (data) => request.post("/wechat/publish/publish", data),
		/** 获取发布状态 */
		getStatus: (params) => request.get("/wechat/publish/status", { params }),
		/** 删除已发布文章 */
		delete: (data) => request.post("/wechat/publish/delete", data)
	},
	scenePlus: {
		/** 获取场景列表 */
		list: (params) => request.get("/wechat/scene/plus/list", { params }),
		/** 创建场景 */
		create: (data) => request.post("/wechat/scene/plus/create", data),
		/** 生成二维码 */
		generate: (data) => request.post("/wechat/scene/plus/generate", data),
		/** 生成永久二维码 */
		generatePermanent: (data) => request.post("/wechat/scene/plus/generatePermanent", data),
		/** 生成临时二维码 */
		generateTemp: (data) => request.post("/wechat/scene/plus/generateTemp", data),
		/** 删除场景 */
		delete: (id) => request.post("/wechat/scene/plus/delete", { id })
	},
	stats: {
		/** 用户增长概况 */
		getUserSummary: (params) => request.get("/wechat/stats/userSummary", { params }),
		/** 用户累积数据 */
		getUserCumulate: (params) => request.get("/wechat/stats/userCumulate", { params }),
		/** 图文群发统计 */
		getArticleSummary: (params) => request.get("/wechat/stats/articleSummary", { params }),
		/** 图文总统计 */
		getArticleTotal: (params) => request.get("/wechat/stats/articleTotal", { params }),
		/** 消息发送概况 */
		getUpstreamMsg: (params) => request.get("/wechat/stats/upstreamMsg", { params }),
		/** 消息发送分布 */
		getUpstreamMsgDist: (params) => request.get("/wechat/stats/upstreamMsgDist", { params }),
		/** 消息分时汇总 */
		getUpstreamMsgHour: (params) => request.get("/wechat/stats/upstreamMsgHour", { params }),
		/** 接口分析 */
		getInterfaceSummary: (params) => request.get("/wechat/stats/interfaceSummary", { params }),
		/** 分享转发统计 */
		getShareSummary: (params) => request.get("/wechat/stats/shareSummary", { params })
	},
	helper: {
		/** 清除API配额 */
		clearQuota: () => request.post("/wechat/helper/clearQuota"),
		/** 获取服务器IP */
		getCallbackIp: () => request.get("/wechat/helper/callbackIp"),
		/** 长链接转短链接 */
		createShortUrl: (data) => request.post("/wechat/helper/createShortUrl", data),
		/** 健康检查 */
		checkHealth: () => request.get("/wechat/helper/checkHealth")
	},
	menuPlus: {
		/** 从微信拉取菜单 */
		fetch: () => request.post("/wechat/menu/fetch"),
		/** 删除所有菜单 */
		deleteAll: () => request.post("/wechat/menu/deleteAll"),
		/** 创建个性化菜单 */
		createConditional: (data) => request.post("/wechat/menu/createConditional", data),
		/** 删除个性化菜单 */
		deleteConditional: (data) => request.post("/wechat/menu/deleteConditional", data),
		/** 测试个性化菜单匹配 */
		tryMatch: (data) => request.post("/wechat/menu/tryMatch", data)
	}
};
export { wechatApi as t };
