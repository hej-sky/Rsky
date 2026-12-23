import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { _ as ElIcon, a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, toDisplayString, unref, withCtx } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Promotion, Refresh } from "@element-plus/icons-vue";
import { t as wechatApi } from "../chunks/wechat-BtXDzntT.js";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatTemplate.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "tab-actions" };
var _hoisted_3 = { class: "pagination-area" };
var _hoisted_4 = { class: "pagination-area" };
// admin/src/views/modules/wechat/WechatTemplate.vue
var WechatTemplate_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatTemplate",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const activeTab = ref("list");
		const templateData = ref([]);
		const templateTotal = ref(0);
		const templateOptions = ref([]);
		const templateQuery = reactive({
			page: 1,
			limit: 20
		});
		/**
		* 加载模板列表
		*/
		const loadTemplates = async () => {
			try {
				const res = await wechatApi.template.list({
					page: templateQuery.page,
					limit: templateQuery.limit
				});
				templateData.value = res.data?.list || [];
				templateTotal.value = res.data?.total || 0;
				templateOptions.value = templateData.value;
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 打开添加模板对话框
		*/
		const handleAddTemplate = () => {
			isEditTemplate.value = false;
			Object.assign(templateForm, {
				id: null,
				template_id: "",
				title: "",
				content: "",
				example: ""
			});
			templateDialogVisible.value = true;
		};
		/**
		* 打开编辑模板对话框
		*/
		const handleEditTemplate = (row) => {
			isEditTemplate.value = true;
			Object.assign(templateForm, row);
			templateDialogVisible.value = true;
		};
		/**
		* 删除模板
		*/
		const handleDeleteTemplate = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该模板吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await wechatApi.template.delete(row.id);
				ElMessage.success("删除成功");
				loadTemplates();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 使用模板（跳转到发送Tab）
		*/
		const handleUseTemplate = (row) => {
			activeTab.value = "send";
			sendForm.template_id = row.template_id;
		};
		const templateDialogVisible = ref(false);
		const isEditTemplate = ref(false);
		const templateFormRef = ref();
		const templateForm = reactive({
			id: null,
			template_id: "",
			title: "",
			content: "",
			example: ""
		});
		const templateRules = {
			template_id: [{
				required: true,
				message: "请输入模板ID",
				trigger: "blur"
			}],
			title: [{
				required: true,
				message: "请输入模板标题",
				trigger: "blur"
			}]
		};
		const templateDialogTitle = computed(() => isEditTemplate.value ? "编辑模板" : "添加模板");
		/**
		* 提交模板表单
		*/
		const handleTemplateSubmit = async () => {
			await templateFormRef.value?.validate(async (valid) => {
				if (!valid) return;
				try {
					if (isEditTemplate.value && templateForm.id) await wechatApi.template.edit(templateForm.id, {
						template_id: templateForm.template_id,
						title: templateForm.title,
						content: templateForm.content,
						example: templateForm.example
					});
					else await wechatApi.template.add({
						template_id: templateForm.template_id,
						title: templateForm.title,
						content: templateForm.content,
						example: templateForm.example
					});
					ElMessage.success("操作成功");
					templateDialogVisible.value = false;
					loadTemplates();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const logData = ref([]);
		const logTotal = ref(0);
		const logQueryForm = reactive({
			page: 1,
			limit: 20,
			openid: "",
			template_id: ""
		});
		/**
		* 加载发送记录
		*/
		const loadSendLog = async () => {
			try {
				const res = await wechatApi.template.sendLog({
					page: logQueryForm.page,
					limit: logQueryForm.limit,
					openid: logQueryForm.openid,
					template_id: logQueryForm.template_id
				});
				logData.value = res.data?.list || [];
				logTotal.value = res.data?.total || 0;
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 重置发送记录查询
		*/
		const resetLogQuery = () => {
			logQueryForm.openid = "";
			logQueryForm.template_id = "";
			logQueryForm.page = 1;
			loadSendLog();
		};
		const sendForm = reactive({
			openid: "",
			template_id: "",
			data_json: "",
			url: ""
		});
		/**
		* 发送模板消息
		*/
		const handleSendTemplate = async () => {
			if (!sendForm.openid) {
				ElMessage.warning("请输入粉丝OpenID");
				return;
			}
			if (!sendForm.template_id) {
				ElMessage.warning("请选择或输入模板ID");
				return;
			}
			let templateData;
			try {
				templateData = sendForm.data_json ? JSON.parse(sendForm.data_json) : {};
			} catch {
				ElMessage.error("模板数据JSON格式错误");
				return;
			}
			await requireWechatApi(async () => {
				try {
					const res = await wechatApi.template.send({
						openid: sendForm.openid,
						template_id: sendForm.template_id,
						data: templateData,
						url: sendForm.url || void 0
					});
					ElMessage.success(res.message || "发送成功");
					resetSendForm();
					loadSendLog();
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
			sendForm.template_id = "";
			sendForm.data_json = "";
			sendForm.url = "";
		};
		onMounted(() => {
			loadTemplates();
			loadSendLog();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_tab_pane = ElTabPane;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_tabs = ElTabs;
			const _component_el_card = ElCard;
			const _component_el_dialog = ElDialog;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [..._cache[17] || (_cache[17] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "模板消息管理"), createElementVNode("span", { class: "card-desc" }, "管理微信模板消息及发送记录")])], -1)])]),
					default: withCtx(() => [createVNode(_component_el_tabs, {
						modelValue: activeTab.value,
						"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => activeTab.value = $event),
						class: "template-tabs"
					}, {
						default: withCtx(() => [
							createCommentVNode(" 模板列表 "),
							createVNode(_component_el_tab_pane, {
								label: "模板列表",
								name: "list"
							}, {
								default: withCtx(() => [
									createElementVNode("div", _hoisted_2, [createVNode(_component_el_button, {
										type: "primary",
										onClick: handleAddTemplate
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, null, {
											default: withCtx(() => [createVNode(unref(Plus))]),
											_: 1
										}), _cache[18] || (_cache[18] = createTextVNode("添加模板 ", -1))]),
										_: 1
									}), createVNode(_component_el_button, { onClick: loadTemplates }, {
										default: withCtx(() => [createVNode(_component_el_icon, null, {
											default: withCtx(() => [createVNode(unref(Refresh))]),
											_: 1
										}), _cache[19] || (_cache[19] = createTextVNode("刷新列表 ", -1))]),
										_: 1
									})]),
									createVNode(_component_el_table, {
										data: templateData.value,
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
												prop: "template_id",
												label: "模板ID",
												"min-width": "180",
												"show-overflow-tooltip": ""
											}),
											createVNode(_component_el_table_column, {
												prop: "title",
												label: "标题",
												"min-width": "150",
												"show-overflow-tooltip": ""
											}),
											createVNode(_component_el_table_column, {
												prop: "status",
												label: "状态",
												width: "100",
												align: "center"
											}, {
												default: withCtx(({ row }) => [createVNode(_component_el_tag, {
													type: row.status === 1 ? "success" : "info",
													effect: "dark",
													round: ""
												}, {
													default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "启用" : "禁用"), 1)]),
													_: 2
												}, 1032, ["type"])]),
												_: 1
											}),
											createVNode(_component_el_table_column, {
												prop: "create_time",
												label: "创建时间",
												width: "180"
											}),
											createVNode(_component_el_table_column, {
												label: "操作",
												width: "200",
												align: "center",
												fixed: "right"
											}, {
												default: withCtx(({ row }) => [
													createVNode(_component_el_button, {
														type: "primary",
														size: "small",
														link: "",
														onClick: ($event) => handleEditTemplate(row)
													}, {
														default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("编辑", -1)])]),
														_: 1
													}, 8, ["onClick"]),
													createVNode(_component_el_divider, { direction: "vertical" }),
													createVNode(_component_el_button, {
														type: "success",
														size: "small",
														link: "",
														onClick: ($event) => handleUseTemplate(row)
													}, {
														default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("使用", -1)])]),
														_: 1
													}, 8, ["onClick"]),
													createVNode(_component_el_divider, { direction: "vertical" }),
													createVNode(_component_el_button, {
														type: "danger",
														size: "small",
														link: "",
														onClick: ($event) => handleDeleteTemplate(row)
													}, {
														default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("删除", -1)])]),
														_: 1
													}, 8, ["onClick"])
												]),
												_: 1
											})
										]),
										_: 1
									}, 8, ["data"]),
									createElementVNode("div", _hoisted_3, [createVNode(_component_el_pagination, {
										"current-page": templateQuery.page,
										"onUpdate:currentPage": _cache[0] || (_cache[0] = ($event) => templateQuery.page = $event),
										"page-size": templateQuery.limit,
										"onUpdate:pageSize": _cache[1] || (_cache[1] = ($event) => templateQuery.limit = $event),
										total: templateTotal.value,
										layout: "total, sizes, prev, pager, next, jumper",
										"page-sizes": [
											10,
											20,
											50
										],
										onCurrentChange: loadTemplates,
										onSizeChange: loadTemplates,
										background: ""
									}, null, 8, [
										"current-page",
										"page-size",
										"total"
									])])
								]),
								_: 1
							}),
							createCommentVNode(" 发送记录 "),
							createVNode(_component_el_tab_pane, {
								label: "发送记录",
								name: "log"
							}, {
								default: withCtx(() => [
									createVNode(_component_el_form, {
										inline: true,
										model: logQueryForm,
										class: "query-form"
									}, {
										default: withCtx(() => [
											createVNode(_component_el_form_item, null, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: logQueryForm.openid,
													"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => logQueryForm.openid = $event),
													placeholder: "搜索OpenID",
													clearable: "",
													style: { "width": "180px" }
												}, null, 8, ["modelValue"])]),
												_: 1
											}),
											createVNode(_component_el_form_item, null, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: logQueryForm.template_id,
													"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => logQueryForm.template_id = $event),
													placeholder: "搜索模板ID",
													clearable: "",
													style: { "width": "180px" }
												}, null, 8, ["modelValue"])]),
												_: 1
											}),
											createVNode(_component_el_form_item, null, {
												default: withCtx(() => [createVNode(_component_el_button, {
													type: "primary",
													onClick: loadSendLog
												}, {
													default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("搜索", -1)])]),
													_: 1
												}), createVNode(_component_el_button, { onClick: resetLogQuery }, {
													default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("重置", -1)])]),
													_: 1
												})]),
												_: 1
											})
										]),
										_: 1
									}, 8, ["model"]),
									createVNode(_component_el_table, {
										data: logData.value,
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
												prop: "template_id",
												label: "模板ID",
												"min-width": "180",
												"show-overflow-tooltip": ""
											}),
											createVNode(_component_el_table_column, {
												prop: "url",
												label: "跳转链接",
												"min-width": "200",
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
													default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "成功" : "失败"), 1)]),
													_: 2
												}, 1032, ["type"])]),
												_: 1
											}),
											createVNode(_component_el_table_column, {
												prop: "send_time",
												label: "发送时间",
												width: "180"
											})
										]),
										_: 1
									}, 8, ["data"]),
									createElementVNode("div", _hoisted_4, [createVNode(_component_el_pagination, {
										"current-page": logQueryForm.page,
										"onUpdate:currentPage": _cache[4] || (_cache[4] = ($event) => logQueryForm.page = $event),
										"page-size": logQueryForm.limit,
										"onUpdate:pageSize": _cache[5] || (_cache[5] = ($event) => logQueryForm.limit = $event),
										total: logTotal.value,
										layout: "total, sizes, prev, pager, next, jumper",
										"page-sizes": [
											10,
											20,
											50
										],
										onCurrentChange: loadSendLog,
										onSizeChange: loadSendLog,
										background: ""
									}, null, 8, [
										"current-page",
										"page-size",
										"total"
									])])
								]),
								_: 1
							}),
							createCommentVNode(" 发送模板 "),
							createVNode(_component_el_tab_pane, {
								label: "发送模板",
								name: "send"
							}, {
								default: withCtx(() => [createVNode(_component_el_form, {
									model: sendForm,
									"label-width": "120px",
									style: { "max-width": "700px" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_form_item, { label: "粉丝OpenID" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: sendForm.openid,
												"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => sendForm.openid = $event),
												placeholder: "请输入粉丝openid",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "模板ID" }, {
											default: withCtx(() => [createVNode(_component_el_select, {
												modelValue: sendForm.template_id,
												"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => sendForm.template_id = $event),
												placeholder: "请选择模板",
												clearable: "",
												style: { "width": "100%" },
												filterable: ""
											}, {
												default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(templateOptions.value, (tpl) => {
													return openBlock(), createBlock(_component_el_option, {
														key: tpl.id,
														label: `${tpl.title} (${tpl.template_id})`,
														value: tpl.template_id
													}, null, 8, ["label", "value"]);
												}), 128))]),
												_: 1
											}, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "模板数据" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: sendForm.data_json,
												"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => sendForm.data_json = $event),
												type: "textarea",
												rows: 6,
												placeholder: "请输入JSON格式数据，如：{\"keyword1\":{\"value\":\"测试\"},\"keyword2\":{\"value\":\"进行中\"}}"
											}, null, 8, ["modelValue"]), _cache[25] || (_cache[25] = createElementVNode("div", { class: "form-tip" }, "JSON格式：每个字段的value为必填，color可选", -1))]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "跳转链接" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: sendForm.url,
												"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => sendForm.url = $event),
												placeholder: "请输入跳转链接（可选）",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, null, {
											default: withCtx(() => [createVNode(_component_el_button, {
												type: "primary",
												onClick: handleSendTemplate
											}, {
												default: withCtx(() => [createVNode(_component_el_icon, null, {
													default: withCtx(() => [createVNode(unref(Promotion))]),
													_: 1
												}), _cache[26] || (_cache[26] = createTextVNode("发送 ", -1))]),
												_: 1
											}), createVNode(_component_el_button, { onClick: resetSendForm }, {
												default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("重置", -1)])]),
												_: 1
											})]),
											_: 1
										})
									]),
									_: 1
								}, 8, ["model"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["modelValue"])]),
					_: 1
				}),
				createCommentVNode(" 添加/编辑模板对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: templateDialogVisible.value,
					"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => templateDialogVisible.value = $event),
					title: templateDialogTitle.value,
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[15] || (_cache[15] = ($event) => templateDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleTemplateSubmit
					}, {
						default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("确定", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: templateForm,
						rules: templateRules,
						ref_key: "templateFormRef",
						ref: templateFormRef,
						"label-width": "100px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, {
								label: "模板ID",
								prop: "template_id"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: templateForm.template_id,
									"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => templateForm.template_id = $event),
									placeholder: "请输入微信模板ID"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "标题",
								prop: "title"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: templateForm.title,
									"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => templateForm.title = $event),
									placeholder: "请输入模板标题"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "内容",
								prop: "content"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: templateForm.content,
									"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => templateForm.content = $event),
									type: "textarea",
									rows: 4,
									placeholder: "请输入模板内容说明"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "示例",
								prop: "example"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: templateForm.example,
									"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => templateForm.example = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入使用示例"
								}, null, 8, ["modelValue"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"])
			]);
		};
	}
}), [["__scopeId", "data-v-dfb0a957"]]);
export { WechatTemplate_default as default };
