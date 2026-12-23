import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { _ as ElIcon, a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, toDisplayString, unref, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { Plus, Promotion } from "@element-plus/icons-vue";
import { t as wechatApi } from "../chunks/wechat-BtXDzntT.js";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatCustom.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "article-actions" };
var _hoisted_3 = { class: "pagination-area" };
// admin/src/views/modules/wechat/WechatCustom.vue
var WechatCustom_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatCustom",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const sendForm = reactive({
			openid: "",
			msg_type: "text",
			content: "",
			media_id: "",
			articles: [{
				title: "",
				description: "",
				picurl: "",
				url: ""
			}]
		});
		/**
		* 添加图文消息条目
		*/
		const addArticle = () => {
			sendForm.articles.push({
				title: "",
				description: "",
				picurl: "",
				url: ""
			});
		};
		/**
		* 移除图文消息条目
		*/
		const removeArticle = (index) => {
			sendForm.articles.splice(index, 1);
		};
		/**
		* 发送客服消息
		*/
		const handleSendMessage = async () => {
			if (!sendForm.openid) {
				ElMessage.warning("请输入粉丝OpenID");
				return;
			}
			if (sendForm.msg_type === "text" && !sendForm.content) {
				ElMessage.warning("请输入消息内容");
				return;
			}
			if ([
				"image",
				"voice",
				"video"
			].includes(sendForm.msg_type) && !sendForm.media_id) {
				ElMessage.warning("请输入素材media_id");
				return;
			}
			if (sendForm.msg_type === "news") {
				if (sendForm.articles.filter((a) => a.title && a.url).length === 0) {
					ElMessage.warning("请至少添加一条有效的图文（标题和链接必填）");
					return;
				}
			}
			await requireWechatApi(async () => {
				try {
					let res;
					switch (sendForm.msg_type) {
						case "text":
							res = await wechatApi.custom.sendText({
								openid: sendForm.openid,
								content: sendForm.content
							});
							break;
						case "image":
							res = await wechatApi.custom.sendImage({
								openid: sendForm.openid,
								media_id: sendForm.media_id
							});
							break;
						case "voice":
							res = await wechatApi.custom.sendVoice({
								openid: sendForm.openid,
								media_id: sendForm.media_id
							});
							break;
						case "video":
							res = await wechatApi.custom.sendVideo({
								openid: sendForm.openid,
								media_id: sendForm.media_id
							});
							break;
						case "news":
							const articles = sendForm.articles.filter((a) => a.title && a.url).map((a) => ({
								title: a.title,
								description: a.description,
								picurl: a.picurl,
								url: a.url
							}));
							res = await wechatApi.custom.sendNews({
								openid: sendForm.openid,
								articles
							});
							break;
						default: res = await wechatApi.custom.sendMessage({
							openid: sendForm.openid,
							msg_type: sendForm.msg_type,
							content: sendForm.content,
							media_id: sendForm.media_id
						});
					}
					ElMessage.success(res.message || "发送成功");
					resetSendForm();
					loadMessages();
				} catch (error) {
					ElMessage.error(error?.message || "发送失败");
					console.error(error);
				}
			});
		};
		/**
		* 重置发送表单
		*/
		const resetSendForm = () => {
			sendForm.openid = "";
			sendForm.msg_type = "text";
			sendForm.content = "";
			sendForm.media_id = "";
			sendForm.articles = [{
				title: "",
				description: "",
				picurl: "",
				url: ""
			}];
		};
		const messageData = ref([]);
		const messageTotal = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 20,
			openid: "",
			msg_type: "",
			keyword: ""
		});
		/**
		* 加载客服会话记录
		*/
		const loadMessages = async () => {
			try {
				const res = await wechatApi.custom.getMessages({
					page: queryForm.page,
					limit: queryForm.limit,
					openid: queryForm.openid,
					msg_type: queryForm.msg_type,
					keyword: queryForm.keyword
				});
				messageData.value = res.data?.list || [];
				messageTotal.value = res.data?.total || 0;
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 重置查询条件
		*/
		const resetQuery = () => {
			queryForm.openid = "";
			queryForm.msg_type = "";
			queryForm.keyword = "";
			queryForm.page = 1;
			loadMessages();
		};
		const typeMap = {
			text: "文本",
			image: "图片",
			voice: "语音",
			video: "视频",
			news: "图文"
		};
		const getTypeName = (type) => typeMap[type] || type;
		const getTypeTagType = (type) => {
			return {
				text: "success",
				image: "warning",
				voice: "danger",
				video: "primary",
				news: "info"
			}[type] || "info";
		};
		onMounted(() => {
			loadMessages();
		});
		return (_ctx, _cache) => {
			const _component_el_divider = ElDivider;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_button = ElButton;
			const _component_el_card = ElCard;
			const _component_el_icon = ElIcon;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[9] || (_cache[9] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "客服消息管理"), createElementVNode("span", { class: "card-desc" }, "向粉丝发送客服消息及查看会话记录")])], -1)])]),
				default: withCtx(() => [
					createVNode(_component_el_divider, { "content-position": "left" }, {
						default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("发送客服消息", -1)])]),
						_: 1
					}),
					createVNode(_component_el_form, {
						model: sendForm,
						"label-width": "100px",
						style: {
							"max-width": "700px",
							"margin-bottom": "24px"
						}
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, { label: "粉丝OpenID" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: sendForm.openid,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => sendForm.openid = $event),
									placeholder: "请输入粉丝openid",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "消息类型" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: sendForm.msg_type,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => sendForm.msg_type = $event),
									placeholder: "请选择消息类型",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "文本消息",
											value: "text"
										}),
										createVNode(_component_el_option, {
											label: "图片消息",
											value: "image"
										}),
										createVNode(_component_el_option, {
											label: "语音消息",
											value: "voice"
										}),
										createVNode(_component_el_option, {
											label: "视频消息",
											value: "video"
										}),
										createVNode(_component_el_option, {
											label: "图文消息",
											value: "news"
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							createCommentVNode(" 文本消息：textarea 输入内容 "),
							sendForm.msg_type === "text" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 0,
								label: "消息内容"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: sendForm.content,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => sendForm.content = $event),
									type: "textarea",
									rows: 4,
									placeholder: "请输入消息内容"
								}, null, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							createCommentVNode(" 图片/语音/视频消息：输入 media_id "),
							[
								"image",
								"voice",
								"video"
							].includes(sendForm.msg_type) ? (openBlock(), createBlock(_component_el_form_item, {
								key: 1,
								label: "素材media_id"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: sendForm.media_id,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => sendForm.media_id = $event),
									placeholder: "请输入素材的media_id",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							createCommentVNode(" 图文消息：标题、描述、图片URL、链接 "),
							sendForm.msg_type === "news" ? (openBlock(), createElementBlock(Fragment, { key: 2 }, [(openBlock(true), createElementBlock(Fragment, null, renderList(sendForm.articles, (article, index) => {
								return openBlock(), createBlock(_component_el_form_item, {
									key: index,
									label: `图文 ${index + 1}`
								}, {
									default: withCtx(() => [createVNode(_component_el_card, {
										shadow: "never",
										class: "news-article-card"
									}, {
										default: withCtx(() => [createVNode(_component_el_form, {
											model: article,
											"label-width": "80px",
											"label-position": "top"
										}, {
											default: withCtx(() => [
												createVNode(_component_el_form_item, { label: "标题" }, {
													default: withCtx(() => [createVNode(_component_el_input, {
														modelValue: article.title,
														"onUpdate:modelValue": ($event) => article.title = $event,
														placeholder: "请输入标题"
													}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
													_: 2
												}, 1024),
												createVNode(_component_el_form_item, { label: "描述" }, {
													default: withCtx(() => [createVNode(_component_el_input, {
														modelValue: article.description,
														"onUpdate:modelValue": ($event) => article.description = $event,
														type: "textarea",
														rows: 2,
														placeholder: "请输入描述"
													}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
													_: 2
												}, 1024),
												createVNode(_component_el_form_item, { label: "图片URL" }, {
													default: withCtx(() => [createVNode(_component_el_input, {
														modelValue: article.picurl,
														"onUpdate:modelValue": ($event) => article.picurl = $event,
														placeholder: "请输入图片URL"
													}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
													_: 2
												}, 1024),
												createVNode(_component_el_form_item, { label: "链接" }, {
													default: withCtx(() => [createVNode(_component_el_input, {
														modelValue: article.url,
														"onUpdate:modelValue": ($event) => article.url = $event,
														placeholder: "请输入跳转链接"
													}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
													_: 2
												}, 1024)
											]),
											_: 2
										}, 1032, ["model"]), createElementVNode("div", _hoisted_2, [sendForm.articles.length > 1 ? (openBlock(), createBlock(_component_el_button, {
											key: 0,
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => removeArticle(index)
										}, {
											default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])) : createCommentVNode("v-if", true)])]),
										_: 2
									}, 1024)]),
									_: 2
								}, 1032, ["label"]);
							}), 128)), createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									plain: "",
									onClick: addArticle
								}, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(Plus))]),
										_: 1
									}), _cache[12] || (_cache[12] = createTextVNode("添加图文 ", -1))]),
									_: 1
								})]),
								_: 1
							})], 64)) : createCommentVNode("v-if", true),
							createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: handleSendMessage
								}, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(Promotion))]),
										_: 1
									}), _cache[13] || (_cache[13] = createTextVNode("发送消息 ", -1))]),
									_: 1
								}), createVNode(_component_el_button, { onClick: resetSendForm }, {
									default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"]),
					createVNode(_component_el_divider, { "content-position": "left" }, {
						default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("会话记录", -1)])]),
						_: 1
					}),
					createVNode(_component_el_form, {
						inline: true,
						model: queryForm,
						class: "query-form"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: queryForm.openid,
									"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => queryForm.openid = $event),
									placeholder: "搜索OpenID",
									clearable: "",
									style: { "width": "180px" }
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: queryForm.msg_type,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => queryForm.msg_type = $event),
									placeholder: "消息类型",
									clearable: "",
									style: { "width": "120px" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "全部",
											value: ""
										}),
										createVNode(_component_el_option, {
											label: "文本",
											value: "text"
										}),
										createVNode(_component_el_option, {
											label: "图片",
											value: "image"
										}),
										createVNode(_component_el_option, {
											label: "语音",
											value: "voice"
										}),
										createVNode(_component_el_option, {
											label: "视频",
											value: "video"
										}),
										createVNode(_component_el_option, {
											label: "图文",
											value: "news"
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: queryForm.keyword,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => queryForm.keyword = $event),
									placeholder: "关键词搜索",
									clearable: "",
									style: { "width": "160px" }
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: loadMessages
								}, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("搜索", -1)])]),
									_: 1
								}), createVNode(_component_el_button, { onClick: resetQuery }, {
									default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"]),
					createVNode(_component_el_table, {
						data: messageData.value,
						style: { "width": "100%" },
						stripe: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_table_column, {
								prop: "id",
								label: "ID",
								width: "80",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "openid",
								label: "OpenID",
								"min-width": "180",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "msg_type",
								label: "消息类型",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: getTypeTagType(row.msg_type),
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(getTypeName(row.msg_type)), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "content",
								label: "消息内容",
								"min-width": "300",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "status",
								label: "状态",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: row.status === 1 ? "success" : "danger",
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "已发送" : "发送失败"), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "create_time",
								label: "发送时间",
								width: "180"
							})
						]),
						_: 1
					}, 8, ["data"]),
					createElementVNode("div", _hoisted_3, [createVNode(_component_el_pagination, {
						"current-page": queryForm.page,
						"onUpdate:currentPage": _cache[7] || (_cache[7] = ($event) => queryForm.page = $event),
						"page-size": queryForm.limit,
						"onUpdate:pageSize": _cache[8] || (_cache[8] = ($event) => queryForm.limit = $event),
						total: messageTotal.value,
						layout: "total, sizes, prev, pager, next, jumper",
						"page-sizes": [
							10,
							20,
							50
						],
						onCurrentChange: loadMessages,
						onSizeChange: loadMessages,
						background: ""
					}, null, 8, [
						"current-page",
						"page-size",
						"total"
					])])
				]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-28a10518"]]);
export { WechatCustom_default as default };
