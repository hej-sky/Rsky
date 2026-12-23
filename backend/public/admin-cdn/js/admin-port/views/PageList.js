import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, onUnmounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Search } from "@element-plus/icons-vue";
import { t as QuillEditor } from "../chunks/vue-quill.snow-jsHpNTvX.js";
import { n as appUrl } from "../chunks/publicUrl-CHeVMCg4.js";
import { t as ShareQrcodeDialog_default } from "../chunks/ShareQrcodeDialog-CcmeDRZ7.js";
// admin/src/views/modules/page/PageList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = {
	key: 0,
	class: "batch-action-bar"
};
var _hoisted_5 = { class: "batch-tip" };
var _hoisted_6 = { class: "pagination-area" };
var _hoisted_7 = { class: "editor-container" };
// admin/src/views/modules/page/PageList.vue
var PageList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "PageList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const selectedRows = ref([]);
		const batchLoading = ref(false);
		const accessDialogVisible = ref(false);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: ""
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增页面");
		const formRef = ref();
		const shareDialogVisible = ref(false);
		const shareInfo = reactive({
			url: "",
			title: ""
		});
		const form = reactive({
			id: 0,
			catid: 0,
			title: "",
			pagedir: "",
			keywords: "",
			description: "",
			content: "",
			updatetime: 0,
			access_type: "free",
			access_group_ids: [],
			access_user_ids: "",
			allow_guest_preview: true,
			preview_length: 200
		});
		const accessForm = reactive({
			access_type: "free",
			group_ids: [],
			user_ids: "",
			allow_preview: true
		});
		const groupList = ref([]);
		const rules = { title: [{
			required: true,
			message: "请输入页面标题",
			trigger: "blur"
		}] };
		const formatTimestamp = (timestamp) => {
			if (!timestamp) return "-";
			let ts;
			if (typeof timestamp === "string") {
				const trimmed = timestamp.trim();
				if (/^\d+$/.test(trimmed)) ts = parseInt(trimmed, 10);
				else {
					const parsed = Date.parse(timestamp);
					if (!isNaN(parsed)) return new Date(parsed).toLocaleString("zh-CN");
					return "-";
				}
			} else if (typeof timestamp === "number") ts = timestamp;
			else return "-";
			if (isNaN(ts)) return "-";
			let date;
			const tsStr = ts.toString();
			if (tsStr.length === 10) date = /* @__PURE__ */ new Date(ts * 1e3);
			else if (tsStr.length === 13) date = new Date(ts);
			else if (ts >= 1e12) date = new Date(ts);
			else date = /* @__PURE__ */ new Date(ts * 1e3);
			if (isNaN(date.getTime())) return "-";
			const pad = (n) => n.toString().padStart(2, "0");
			return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
		};
		const loadData = async () => {
			try {
				const res = await request.get("/page/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.page = 1;
			loadData();
		};
		const handleAdd = () => {
			dialogTitle.value = "新增页面";
			Object.assign(form, {
				id: 0,
				catid: 0,
				title: "",
				pagedir: "",
				keywords: "",
				description: "",
				content: "",
				updatetime: 0
			});
			dialogVisible.value = true;
		};
		const handleEdit = async (row) => {
			dialogTitle.value = "编辑页面";
			Object.assign(form, row);
			try {
				const res = await request.get(`/content-access/get/page/${row.id}/page`);
				if (res.data && res.data.access_type) {
					form.access_type = res.data.access_type || "free";
					const accessValue = res.data.access_value || [];
					if (res.data.access_type === "group") form.access_group_ids = Array.isArray(accessValue) ? accessValue : [];
					else if (res.data.access_type === "user") form.access_user_ids = Array.isArray(accessValue) ? accessValue.join(",") : accessValue || "";
					form.allow_guest_preview = Boolean(res.data.allow_guest_preview ?? true);
					form.preview_length = Number(res.data.preview_length) || 200;
				}
			} catch (error) {
				console.log("加载权限配置失败，使用默认值", error);
			}
			dialogVisible.value = true;
		};
		const handleFormAccessTypeChange = () => {
			if (form.access_type === "group") form.access_group_ids = [];
			else if (form.access_type === "user") form.access_user_ids = "";
		};
		const handleAccessTypeChange = () => {
			if (accessForm.access_type === "group") accessForm.group_ids = [];
			else if (accessForm.access_type === "user") accessForm.user_ids = "";
		};
		const handleSelectionChange = (rows) => {
			selectedRows.value = rows;
		};
		const clearSelection = () => {
			selectedRows.value = [];
		};
		const handleBatchDelete = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要删除的单页");
				return;
			}
			try {
				await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项单页吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/page/batchDelete", { ids });
				ElMessage.success("批量删除成功");
				clearSelection();
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm(`确定要删除单页「${row.title || row.id}」吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/page/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const loadGroups = async () => {
			try {
				const res = await request.get("/user-group/list", { params: {
					page: 1,
					limit: 100
				} });
				groupList.value = res.data.list || [];
			} catch (error) {
				console.error("加载会员组失败", error);
			}
		};
		const handleBatchSetAccess = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要设置权限的单页");
				return;
			}
			if (accessForm.access_type === "group" && accessForm.group_ids.length === 0) {
				ElMessage.warning("请选择至少一个会员组");
				return;
			}
			if (accessForm.access_type === "user" && !accessForm.user_ids.trim()) {
				ElMessage.warning("请输入用户ID");
				return;
			}
			batchLoading.value = true;
			try {
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/content-access/batch-set", {
					content_type: "page",
					target_ids: ids,
					target_type: "page",
					access_type: accessForm.access_type,
					access_value: accessForm.access_type === "group" ? accessForm.group_ids : accessForm.access_type === "user" ? accessForm.user_ids.split(",").map((id) => parseInt(id.trim())).filter((id) => !isNaN(id)) : [],
					allow_guest_preview: accessForm.allow_preview,
					preview_length: 200
				});
				ElMessage.success("权限设置成功");
				accessDialogVisible.value = false;
				accessForm.access_type = "free";
				accessForm.group_ids = [];
				accessForm.user_ids = "";
				accessForm.allow_preview = true;
				clearSelection();
				loadData();
			} catch (error) {
				console.error(error);
			} finally {
				batchLoading.value = false;
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) {
						await request.post(`/page/edit/${form.id}`, form);
						if (form.access_type) await request.post("/content-access/save", {
							content_type: "page",
							target_id: form.id,
							target_type: "page",
							access_type: form.access_type,
							access_value: form.access_type === "group" ? form.access_group_ids : form.access_type === "user" ? (form.access_user_ids || "").split(",").map((id) => parseInt(id.trim())).filter((id) => !isNaN(id)) : [],
							allow_guest_preview: form.allow_guest_preview,
							preview_length: form.preview_length
						});
					} else await request.post("/page/add", form);
					ElMessage.success("操作成功");
					dialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const getPagePreviewUrl = (row) => {
			return appUrl(`module/page/page-detail/${row.slug}`);
		};
		const handlePreview = (row) => {
			const url = getPagePreviewUrl(row);
			window.open(url, "_blank");
		};
		const handleCopyLink = async (row) => {
			const url = getPagePreviewUrl(row);
			try {
				await navigator.clipboard.writeText(url);
				ElMessage.success("链接已复制到剪贴板");
			} catch (error) {
				const textarea = document.createElement("textarea");
				textarea.value = url;
				textarea.style.position = "fixed";
				textarea.style.opacity = "0";
				document.body.appendChild(textarea);
				textarea.select();
				document.execCommand("copy");
				document.body.removeChild(textarea);
				ElMessage.success("链接已复制到剪贴板");
			}
		};
		/**
		* 打开分享二维码弹窗
		*
		* 调用后端 /share-url/page/{id} 获取完整的前台访问链接（域名从模块配置读取），
		* 拿到 URL 后传递给 ShareQrcodeDialog 渲染二维码。
		*/
		const handleShare = async (row) => {
			try {
				const url = (await request.get(`/share-url/page/${row.id}`)).data?.url;
				if (!url) {
					ElMessage.error("未获取到分享链接，请稍后重试");
					return;
				}
				shareInfo.url = url;
				shareInfo.title = row.title || "未命名页面";
				shareDialogVisible.value = true;
			} catch (error) {
				console.error("[PageList] 获取分享链接失败:", error);
				ElMessage.error("生成分享链接失败，请重试");
			}
		};
		onMounted(() => {
			loadData();
			loadGroups();
		});
		onUnmounted(() => {
			dialogVisible.value = false;
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_input_number = ElInputNumber;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_switch = ElSwitch;
			const _component_el_dialog = ElDialog;
			const _component_el_alert = ElAlert;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[25] || (_cache[25] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "单页面管理"), createElementVNode("span", { class: "card-desc" }, "管理独立页面内容，如关于我们、联系方式等")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[24] || (_cache[24] = createTextVNode("新增 ", -1))]),
						_: 1
					})), [[_directive_permission, "page:add"]])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_3, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: queryForm.keyword,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.keyword = $event),
									placeholder: "搜索标题、目录或关键词",
									clearable: "",
									"prefix-icon": unref(Search),
									style: { "width": "240px" }
								}, null, 8, ["modelValue", "prefix-icon"])]),
								_: 1
							}), createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: loadData
								}, {
									default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("搜索", -1)])]),
									_: 1
								}), createVNode(_component_el_button, { onClick: resetQuery }, {
									default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}, 8, ["model"])]),
						selectedRows.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_4, [
							createElementVNode("span", _hoisted_5, "已选择 " + toDisplayString(selectedRows.value.length) + " 项", 1),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "danger",
								size: "small",
								onClick: handleBatchDelete
							}, {
								default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("批量删除", -1)])]),
								_: 1
							})), [[_directive_permission, "page:batchDelete"]]),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "info",
								size: "small",
								onClick: _cache[1] || (_cache[1] = ($event) => accessDialogVisible.value = true)
							}, {
								default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("设置权限", -1)])]),
								_: 1
							})), [[_directive_permission, "page:setAccess"]]),
							createVNode(_component_el_button, {
								size: "small",
								onClick: clearSelection
							}, {
								default: withCtx(() => [..._cache[30] || (_cache[30] = [createTextVNode("取消选择", -1)])]),
								_: 1
							})
						])) : createCommentVNode("v-if", true),
						createVNode(_component_el_table, {
							data: tableData.value,
							style: { "width": "100%" },
							stripe: "",
							onSelectionChange: handleSelectionChange
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									type: "selection",
									width: "50",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "id",
									label: "ID",
									width: "80",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "title",
									label: "页面标题",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "pagedir",
									label: "页面目录",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "keywords",
									label: "关键词",
									"min-width": "150",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "description",
									label: "描述",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									label: "更新时间",
									width: "170"
								}, {
									default: withCtx(({ row }) => [createTextVNode(toDisplayString(formatTimestamp(row.updatetime)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "320",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [
										createVNode(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleEdit(row)
										}, {
											default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "success",
											size: "small",
											link: "",
											onClick: ($event) => handlePreview(row)
										}, {
											default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("预览", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "warning",
											size: "small",
											link: "",
											onClick: ($event) => handleCopyLink(row)
										}, {
											default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode("复制链接", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "info",
											size: "small",
											link: "",
											onClick: ($event) => handleShare(row)
										}, {
											default: withCtx(() => [..._cache[34] || (_cache[34] = [createTextVNode("分享", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[35] || (_cache[35] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_6, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[2] || (_cache[2] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[3] || (_cache[3] = ($event) => queryForm.limit = $event),
							total: total.value,
							layout: "total, sizes, prev, pager, next, jumper",
							"page-sizes": [
								10,
								20,
								50
							],
							onCurrentChange: loadData,
							onSizeChange: loadData,
							background: ""
						}, null, 8, [
							"current-page",
							"page-size",
							"total"
						])])
					]),
					_: 1
				}),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "800px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[15] || (_cache[15] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[39] || (_cache[39] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleSubmit
					}, {
						default: withCtx(() => [..._cache[40] || (_cache[40] = [createTextVNode("确定", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: form,
						rules,
						ref_key: "formRef",
						ref: formRef,
						"label-width": "100px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "栏目ID",
										prop: "catid"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.catid,
											"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.catid = $event),
											min: 0,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "页面目录",
										prop: "pagedir"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.pagedir,
											"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.pagedir = $event),
											placeholder: "请输入页面目录"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "页面标题",
								prop: "title"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.title,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.title = $event),
									placeholder: "请输入页面标题"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "关键词",
								prop: "keywords"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.keywords,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.keywords = $event),
									placeholder: "请输入关键词，多个用逗号分隔"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "描述",
								prop: "description"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.description,
									"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.description = $event),
									type: "textarea",
									rows: 2,
									placeholder: "请输入描述"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "页面内容",
								prop: "content"
							}, {
								default: withCtx(() => [createElementVNode("div", _hoisted_7, [createVNode(unref(QuillEditor), {
									content: form.content,
									"onUpdate:content": _cache[9] || (_cache[9] = ($event) => form.content = $event),
									contentType: "html",
									theme: "snow",
									toolbar: "full",
									placeholder: "请输入页面内容"
								}, null, 8, ["content"])])]),
								_: 1
							}),
							createVNode(_component_el_divider, null, {
								default: withCtx(() => [..._cache[36] || (_cache[36] = [createTextVNode("访问权限设置", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "访问类型" }, {
										default: withCtx(() => [createVNode(_component_el_select, {
											modelValue: form.access_type,
											"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.access_type = $event),
											placeholder: "请选择访问类型",
											style: { "width": "100%" },
											onChange: handleFormAccessTypeChange
										}, {
											default: withCtx(() => [
												createVNode(_component_el_option, {
													label: "公开（所有人可访问）",
													value: "free"
												}),
												createVNode(_component_el_option, {
													label: "登录（需要登录）",
													value: "member"
												}),
												createVNode(_component_el_option, {
													label: "会员组（指定会员组）",
													value: "group"
												}),
												createVNode(_component_el_option, {
													label: "指定用户（指定用户ID）",
													value: "user"
												})
											]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [form.access_type === "group" ? (openBlock(), createBlock(_component_el_form_item, {
										key: 0,
										label: "会员组"
									}, {
										default: withCtx(() => [createVNode(_component_el_select, {
											modelValue: form.access_group_ids,
											"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.access_group_ids = $event),
											multiple: "",
											placeholder: "请选择会员组",
											style: { "width": "100%" }
										}, {
											default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(groupList.value, (group) => {
												return openBlock(), createBlock(_component_el_option, {
													key: group.id,
													label: group.name,
													value: group.id
												}, null, 8, ["label", "value"]);
											}), 128))]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})) : form.access_type === "user" ? (openBlock(), createBlock(_component_el_form_item, {
										key: 1,
										label: "用户ID"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.access_user_ids,
											"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.access_user_ids = $event),
											placeholder: "多个用逗号分隔"
										}, null, 8, ["modelValue"])]),
										_: 1
									})) : (openBlock(), createBlock(_component_el_form_item, {
										key: 2,
										label: " "
									}, {
										default: withCtx(() => [..._cache[37] || (_cache[37] = [createElementVNode("span", { style: { "color": "#909399" } }, "所有人可访问", -1)])]),
										_: 1
									}))]),
									_: 1
								})]),
								_: 1
							}),
							form.access_type !== "free" ? (openBlock(), createBlock(_component_el_row, {
								key: 0,
								gutter: 20
							}, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "允许预览" }, {
										default: withCtx(() => [createVNode(_component_el_switch, {
											modelValue: form.allow_guest_preview,
											"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.allow_guest_preview = $event)
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [form.allow_guest_preview ? (openBlock(), createBlock(_component_el_form_item, {
										key: 0,
										label: "预览长度"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.preview_length,
											"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => form.preview_length = $event),
											min: 0,
											max: 1e3,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"]), _cache[38] || (_cache[38] = createElementVNode("span", { style: {
											"margin-left": "10px",
											"color": "#909399",
											"font-size": "12px"
										} }, "字符", -1))]),
										_: 1
									})) : createCommentVNode("v-if", true)]),
									_: 1
								})]),
								_: 1
							})) : createCommentVNode("v-if", true)
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"]),
				createVNode(_component_el_dialog, {
					modelValue: accessDialogVisible.value,
					"onUpdate:modelValue": _cache[22] || (_cache[22] = ($event) => accessDialogVisible.value = $event),
					title: "设置访问权限",
					width: "500px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[21] || (_cache[21] = ($event) => accessDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[42] || (_cache[42] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleBatchSetAccess,
						loading: batchLoading.value
					}, {
						default: withCtx(() => [..._cache[43] || (_cache[43] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_alert, {
						title: "为选中的单页批量设置访问权限",
						type: "info",
						closable: false,
						style: { "margin-bottom": "20px" }
					}), createVNode(_component_el_form, {
						model: accessForm,
						"label-width": "120px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, { label: "访问类型" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: accessForm.access_type,
									"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => accessForm.access_type = $event),
									placeholder: "请选择访问类型",
									style: { "width": "100%" },
									onChange: handleAccessTypeChange
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "公开（所有人可访问）",
											value: "free"
										}),
										createVNode(_component_el_option, {
											label: "登录（需要登录）",
											value: "member"
										}),
										createVNode(_component_el_option, {
											label: "会员组（指定会员组）",
											value: "group"
										}),
										createVNode(_component_el_option, {
											label: "指定用户（指定用户ID）",
											value: "user"
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							accessForm.access_type === "group" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 0,
								label: "会员组"
							}, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: accessForm.group_ids,
									"onUpdate:modelValue": _cache[18] || (_cache[18] = ($event) => accessForm.group_ids = $event),
									multiple: "",
									placeholder: "请选择会员组",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(groupList.value, (group) => {
										return openBlock(), createBlock(_component_el_option, {
											key: group.id,
											label: group.name,
											value: group.id
										}, null, 8, ["label", "value"]);
									}), 128))]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							accessForm.access_type === "user" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 1,
								label: "用户ID"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: accessForm.user_ids,
									"onUpdate:modelValue": _cache[19] || (_cache[19] = ($event) => accessForm.user_ids = $event),
									placeholder: "请输入用户ID，多个用逗号分隔"
								}, null, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							accessForm.access_type !== "free" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 2,
								label: "允许预览"
							}, {
								default: withCtx(() => [createVNode(_component_el_switch, {
									modelValue: accessForm.allow_preview,
									"onUpdate:modelValue": _cache[20] || (_cache[20] = ($event) => accessForm.allow_preview = $event)
								}, null, 8, ["modelValue"]), _cache[41] || (_cache[41] = createElementVNode("span", { style: {
									"margin-left": "10px",
									"color": "#909399",
									"font-size": "12px"
								} }, "开启后未登录或无权限用户可看到部分内容", -1))]),
								_: 1
							})) : createCommentVNode("v-if", true)
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 分享二维码弹窗：单页分享链接通过后端 /share-url/page/{id} 动态生成 "),
				createVNode(ShareQrcodeDialog_default, {
					modelValue: shareDialogVisible.value,
					"onUpdate:modelValue": _cache[23] || (_cache[23] = ($event) => shareDialogVisible.value = $event),
					url: shareInfo.url,
					title: shareInfo.title,
					type: "page"
				}, null, 8, [
					"modelValue",
					"url",
					"title"
				])
			]);
		};
	}
}), [["__scopeId", "data-v-022bfebb"]]);
export { PageList_default as default };
