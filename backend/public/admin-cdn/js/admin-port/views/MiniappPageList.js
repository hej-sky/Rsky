import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, watch, withCtx, withDirectives, withKeys } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Search } from "@element-plus/icons-vue";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
// admin/src/views/modules/miniapp/MiniappPageConfig.vue
var MiniappPageConfig_default = /* @__PURE__ */ defineComponent({
	__name: "MiniappPageConfig",
	props: {
		visible: { type: Boolean },
		editData: {}
	},
	emits: ["close", "saved"],
	setup(__props, { emit: __emit }) {
		/**
		* 小程序页面配置弹窗
		*
		* 核心交互：
		* - H5 来源类型切换时，动态显示对应的配置项
		* - 单页/内容类型从后端拉取列表供选择
		* - 自定义 URL 类型直接输入完整 URL
		* - 分享设置支持独立配置标题/图片/描述
		*/
		const props = __props;
		const emit = __emit;
		const formRef = ref();
		const submitting = ref(false);
		const pageList = ref([]);
		const contentList = ref([]);
		const form = reactive({
			title: "",
			icon: "",
			native_path: "",
			sort: 0,
			require_login: false,
			webview_type: null,
			webview_target_id: null,
			webview_url: "",
			share_title: "",
			share_image: "",
			share_desc: "",
			status: 1
		});
		/**
		* 页面类型双向绑定
		*
		* el-radio-group 的 v-model 不接受 null，而业务上用 null 表示「纯原生页」，
		* 这里用 computed 做一层 '' <-> null 的转换，提交时仍保持 null 语义。
		*/
		const webviewTypeModel = computed({
			get: () => form.webview_type ?? "",
			set: (val) => {
				form.webview_type = val === "" ? null : val;
			}
		});
		const rules = { title: [{
			required: true,
			message: "请输入页面标题",
			trigger: "blur"
		}] };
		async function loadPageList() {
			try {
				const res = await request.get("/page/list", { params: { limit: 200 } });
				pageList.value = res.data?.list || [];
			} catch (e) {}
		}
		async function loadContentList() {
			try {
				const res = await request.get("/content/list", { params: { limit: 200 } });
				contentList.value = res.data?.list || [];
			} catch (e) {}
		}
		async function handleSubmit() {
			try {
				await formRef.value.validate();
				submitting.value = true;
				const data = { ...form };
				if (!data.webview_type) {
					data.webview_target_id = null;
					data.webview_url = "";
				}
				if (props.editData) await request.post(`/miniapppage/edit/${props.editData.id}`, data);
				else await request.post("/miniapppage/add", data);
				ElMessage.success(props.editData ? "编辑成功" : "添加成功");
				emit("saved");
			} catch (e) {
				console.error("保存失败", e);
			} finally {
				submitting.value = false;
			}
		}
		watch(() => props.editData, (val) => {
			if (val) Object.assign(form, {
				title: val.title || "",
				icon: val.icon || "",
				native_path: val.native_path || "",
				sort: val.sort || 0,
				require_login: val.require_login || false,
				webview_type: val.webview_type || null,
				webview_target_id: val.webview_target_id || null,
				webview_url: val.webview_url || "",
				share_title: val.share_title || "",
				share_image: val.share_image || "",
				share_desc: val.share_desc || "",
				status: val.status ?? 1
			});
			else Object.assign(form, {
				title: "",
				icon: "",
				native_path: "",
				sort: 0,
				require_login: false,
				webview_type: null,
				webview_target_id: null,
				webview_url: "",
				share_title: "",
				share_image: "",
				share_desc: "",
				status: 1
			});
		}, { immediate: true });
		watch(() => form.webview_type, (val) => {
			if (val === "page") loadPageList();
			if (val === "content") loadContentList();
		});
		onMounted(() => {
			if (props.editData?.webview_type === "page") loadPageList();
			if (props.editData?.webview_type === "content") loadContentList();
		});
		return (_ctx, _cache) => {
			const _component_el_divider = ElDivider;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_button = ElButton;
			const _component_el_dialog = ElDialog;
			return openBlock(), createBlock(_component_el_dialog, {
				"model-value": __props.visible,
				title: __props.editData ? "编辑页面" : "新增页面",
				width: "700px",
				onClose: _cache[13] || (_cache[13] = ($event) => emit("close"))
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[12] || (_cache[12] = ($event) => emit("close")) }, {
					default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit,
					loading: submitting.value
				}, {
					default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("确定", -1)])]),
					_: 1
				}, 8, ["loading"])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "140px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("基本信息", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "页面标题",
							prop: "title"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.title,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.title = $event),
								placeholder: "请输入小程序端显示标题"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "图标",
							prop: "icon"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.icon,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.icon = $event),
								placeholder: "请输入图标 URL"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "原生页面路径",
							prop: "native_path"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.native_path,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.native_path = $event),
								placeholder: "如 pages/index/index"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.sort = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "需要登录" }, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.require_login,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.require_login = $event)
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("H5 来源配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "页面类型",
							prop: "webview_type"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: webviewTypeModel.value,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => webviewTypeModel.value = $event)
							}, {
								default: withCtx(() => [
									createVNode(_component_el_radio, { value: "" }, {
										default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("纯原生页", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "page" }, {
										default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("单页", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "content" }, {
										default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("内容", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "custom" }, {
										default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("自定义 URL", -1)])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 单页选择 "),
						form.webview_type === "page" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "选择单页",
							prop: "webview_target_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.webview_target_id,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.webview_target_id = $event),
								placeholder: "请选择单页",
								filterable: "",
								style: { "width": "100%" }
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(pageList.value, (p) => {
									return openBlock(), createBlock(_component_el_option, {
										key: p.id,
										label: p.title,
										value: p.id
									}, null, 8, ["label", "value"]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createCommentVNode(" 内容选择 "),
						form.webview_type === "content" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 1,
							label: "选择内容",
							prop: "webview_target_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.webview_target_id,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.webview_target_id = $event),
								placeholder: "请选择内容",
								filterable: "",
								style: { "width": "100%" }
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(contentList.value, (c) => {
									return openBlock(), createBlock(_component_el_option, {
										key: c.id,
										label: c.title,
										value: c.id
									}, null, 8, ["label", "value"]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createCommentVNode(" 自定义 URL "),
						form.webview_type === "custom" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 2,
							label: "自定义 URL",
							prop: "webview_url"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.webview_url,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.webview_url = $event),
								placeholder: "请输入完整的 H5 页面 URL"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("分享设置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "分享标题" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.share_title,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.share_title = $event),
								placeholder: "为空时使用页面标题"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "分享图片" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.share_image,
								"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.share_image = $event),
								placeholder: "为空时使用页面图标"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "分享描述" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.share_desc,
								"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.share_desc = $event),
								placeholder: "请输入分享描述"
							}, null, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["model-value", "title"]);
		};
	}
});
// admin/src/views/modules/miniapp/MiniappPageList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = {
	key: 0,
	class: "batch-actions"
};
var _hoisted_4 = { key: 1 };
var _hoisted_5 = { class: "pagination-wrapper" };
// admin/src/views/modules/miniapp/MiniappPageList.vue
var MiniappPageList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "MiniappPageList",
	setup(__props) {
		/**
		* 小程序页面列表
		*
		* 展示所有小程序页面配置，支持搜索、分页、状态切换、批量删除
		*/
		const loading = ref(false);
		const tableData = ref([]);
		const total = ref(0);
		const selectedIds = ref([]);
		const configVisible = ref(false);
		const editData = ref(null);
		const queryForm = reactive({
			keyword: "",
			status: void 0,
			page: 1,
			limit: 10
		});
		async function loadData() {
			loading.value = true;
			try {
				const params = { ...queryForm };
				if (params.status === void 0) delete params.status;
				const res = await request.get("/miniapppage/list", { params });
				tableData.value = res.data?.list || [];
				total.value = res.data?.total || 0;
			} catch (e) {
				console.error("加载页面列表失败", e);
			} finally {
				loading.value = false;
			}
		}
		function handleSearch() {
			queryForm.page = 1;
			loadData();
		}
		function handleResetSearch() {
			queryForm.keyword = "";
			queryForm.status = void 0;
			queryForm.page = 1;
			loadData();
		}
		function handleSelectionChange(rows) {
			selectedIds.value = rows.map((r) => r.id);
		}
		function handleAdd() {
			editData.value = null;
			configVisible.value = true;
		}
		function handleEdit(row) {
			editData.value = { ...row };
			configVisible.value = true;
		}
		function handleSaved() {
			configVisible.value = false;
			loadData();
		}
		async function handleUpdateStatus(row, val) {
			try {
				await request.post(`/miniapppage/updateStatus/${row.id}`, { status: val ? 1 : 0 });
				ElMessage.success("状态更新成功");
				loadData();
			} catch (e) {
				console.error("状态更新失败", e);
			}
		}
		async function handleDelete(row) {
			try {
				await ElMessageBox.confirm("确定删除该页面？", "提示", { type: "warning" });
				await request.post(`/miniapppage/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (e) {}
		}
		async function handleBatchDelete() {
			try {
				await ElMessageBox.confirm(`确定删除选中的 ${selectedIds.value.length} 个页面？`, "提示", { type: "warning" });
				await request.post("/miniapppage/batchDelete", { ids: selectedIds.value });
				ElMessage.success("批量删除成功");
				loadData();
			} catch (e) {}
		}
		function webviewTypeText(type) {
			return {
				page: "单页",
				content: "内容",
				custom: "自定义"
			}[type] || type;
		}
		function webviewTypeTag(type) {
			return {
				page: "primary",
				content: "success",
				custom: "warning"
			}[type] || "info";
		}
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_image = ElImage;
			const _component_el_tag = ElTag;
			const _component_el_switch = ElSwitch;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[6] || (_cache[6] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "页面列表"), createElementVNode("span", { class: "card-desc" }, "管理小程序中展示的页面，支持原生页和 H5 webview 页")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("新增页面", -1)])]),
						_: 1
					})), [[_directive_permission, "miniapp-page:add"]])])]),
					default: withCtx(() => [
						createVNode(_component_el_form, {
							inline: "",
							class: "query-form",
							model: queryForm
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, { label: "关键词" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.keyword,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.keyword = $event),
										placeholder: "搜索标题",
										clearable: "",
										"prefix-icon": unref(Search),
										onKeyup: withKeys(handleSearch, ["enter"])
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "状态" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.status = $event),
										placeholder: "全部",
										clearable: "",
										style: { "width": "120px" }
									}, {
										default: withCtx(() => [createVNode(_component_el_option, {
											label: "启用",
											value: 1
										}), createVNode(_component_el_option, {
											label: "禁用",
											value: 0
										})]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: handleSearch
									}, {
										default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: handleResetSearch }, {
										default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"]),
						selectedIds.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_3, [withDirectives((openBlock(), createBlock(_component_el_button, {
							type: "danger",
							onClick: handleBatchDelete
						}, {
							default: withCtx(() => [createTextVNode("批量删除（" + toDisplayString(selectedIds.value.length) + "）", 1)]),
							_: 1
						})), [[_directive_permission, "miniapp-page:batchDelete"]])])) : createCommentVNode("v-if", true),
						withDirectives((openBlock(), createBlock(_component_el_table, {
							data: tableData.value,
							border: "",
							stripe: "",
							onSelectionChange: handleSelectionChange
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									type: "selection",
									width: "50"
								}),
								createVNode(_component_el_table_column, {
									prop: "id",
									label: "ID",
									width: "70"
								}),
								createVNode(_component_el_table_column, {
									prop: "title",
									label: "标题",
									"min-width": "150"
								}),
								createVNode(_component_el_table_column, {
									prop: "icon",
									label: "图标",
									width: "80"
								}, {
									default: withCtx(({ row }) => [row.icon ? (openBlock(), createBlock(_component_el_image, {
										key: 0,
										src: row.icon,
										style: {
											"width": "36px",
											"height": "36px"
										},
										fit: "cover"
									}, null, 8, ["src"])) : (openBlock(), createElementBlock("span", _hoisted_4, "-"))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "webview_type",
									label: "H5来源",
									width: "100"
								}, {
									default: withCtx(({ row }) => [row.webview_type ? (openBlock(), createBlock(_component_el_tag, {
										key: 0,
										type: webviewTypeTag(row.webview_type),
										size: "small"
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(webviewTypeText(row.webview_type)), 1)]),
										_: 2
									}, 1032, ["type"])) : (openBlock(), createBlock(_component_el_tag, {
										key: 1,
										type: "info",
										size: "small"
									}, {
										default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("原生页", -1)])]),
										_: 1
									}))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "webview_url_cached",
									label: "webview URL",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "sort",
									label: "排序",
									width: "70"
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "80"
								}, {
									default: withCtx(({ row }) => [withDirectives(createVNode(_component_el_switch, {
										"model-value": row.status === 1,
										onChange: (val) => handleUpdateStatus(row, Boolean(val))
									}, null, 8, ["model-value", "onChange"]), [[_directive_permission, "miniapp-page:updateStatus"]])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "180",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "primary",
										link: "",
										size: "small",
										onClick: ($event) => handleEdit(row)
									}, {
										default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "miniapp-page:edit"]]), withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "danger",
										link: "",
										size: "small",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "miniapp-page:delete"]])]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"])), [[_directive_loading, loading.value]]),
						createElementVNode("div", _hoisted_5, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[2] || (_cache[2] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[3] || (_cache[3] = ($event) => queryForm.limit = $event),
							total: total.value,
							"page-sizes": [
								10,
								20,
								50
							],
							layout: "total, sizes, prev, pager, next, jumper",
							onSizeChange: loadData,
							onCurrentChange: loadData
						}, null, 8, [
							"current-page",
							"page-size",
							"total"
						])])
					]),
					_: 1
				}),
				createCommentVNode(" 新增/编辑弹窗 "),
				configVisible.value ? (openBlock(), createBlock(MiniappPageConfig_default, {
					key: 0,
					visible: configVisible.value,
					"edit-data": editData.value,
					onClose: _cache[4] || (_cache[4] = ($event) => configVisible.value = false),
					onSaved: handleSaved
				}, null, 8, ["visible", "edit-data"])) : createCommentVNode("v-if", true)
			]);
		};
	}
}), [["__scopeId", "data-v-36351a50"]]);
export { MiniappPageList_default as default };
