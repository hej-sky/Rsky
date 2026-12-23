import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElProgress } from "../chunks/css-C0G2dcaa.js";
import { t as ElUpload } from "../chunks/css-BNGOZQXh.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives, withModifiers } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Search } from "@element-plus/icons-vue";
import { t as QuillEditor } from "../chunks/vue-quill.snow-jsHpNTvX.js";
// admin/src/views/modules/order/ProductList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = {
	key: 0,
	class: "batch-action-bar"
};
var _hoisted_5 = { class: "batch-tip" };
var _hoisted_6 = {
	key: 1,
	class: "text-muted"
};
var _hoisted_7 = { class: "price-text" };
var _hoisted_8 = { class: "pagination-area" };
var _hoisted_9 = { class: "thumb-upload-container" };
var _hoisted_10 = {
	key: 0,
	class: "thumb-preview"
};
var _hoisted_11 = { class: "thumb-actions" };
var _hoisted_12 = {
	key: 1,
	class: "thumb-placeholder"
};
var _hoisted_13 = {
	key: 0,
	class: "upload-progress"
};
var _hoisted_14 = { class: "editor-container" };
// admin/src/views/modules/order/ProductList.vue
var ProductList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ProductList",
	setup(__props) {
		/**
		* 商品管理列表页
		* 管理订单系统中的商品信息,包括新增、编辑、删除、上下架等操作
		*/
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: "",
			status: ""
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增商品");
		const formRef = ref();
		const submitting = ref(false);
		const uploadProgress = ref(0);
		const selectedRows = ref([]);
		const form = reactive({
			id: null,
			name: "",
			product_no: "",
			price: 0,
			stock: 0,
			thumb: "",
			description: "",
			content: "",
			status: 1,
			listorder: 0,
			sales: 0
		});
		const rules = {
			name: [{
				required: true,
				message: "请输入商品名称",
				trigger: "blur"
			}],
			price: [{
				required: true,
				message: "请输入商品价格",
				trigger: "blur"
			}],
			stock: [{
				required: true,
				message: "请输入库存数量",
				trigger: "blur"
			}]
		};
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
				const res = await request.get("/orderproduct/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.page = 1;
			loadData();
		};
		const resetForm = () => {
			Object.assign(form, {
				id: null,
				name: "",
				product_no: "",
				price: 0,
				stock: 0,
				thumb: "",
				description: "",
				content: "",
				status: 1,
				listorder: 0,
				sales: 0
			});
		};
		const handleAdd = () => {
			dialogTitle.value = "新增商品";
			resetForm();
			dialogVisible.value = true;
		};
		const handleEdit = async (row) => {
			dialogTitle.value = "编辑商品";
			Object.assign(form, row);
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该商品吗?", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/orderproduct/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleBatchDelete = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要删除的商品");
				return;
			}
			try {
				await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项商品吗?`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/orderproduct/batchDelete", { ids });
				ElMessage.success("批量删除成功");
				clearSelection();
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSelectionChange = (rows) => {
			selectedRows.value = rows;
		};
		const clearSelection = () => {
			selectedRows.value = [];
		};
		const beforeThumbUpload = (file) => {
			const isImage = file.type.startsWith("image/");
			const isLt10M = file.size / 1024 / 1024 < 10;
			if (!isImage) {
				ElMessage.error("只能上传图片文件!");
				return false;
			}
			if (!isLt10M) {
				ElMessage.error("图片大小不能超过 10MB!");
				return false;
			}
			return true;
		};
		const handleThumbChange = async (file) => {
			const rawFile = file.raw;
			if (!beforeThumbUpload(rawFile)) return;
			uploadProgress.value = 0;
			try {
				const formData = new FormData();
				formData.append("file", rawFile);
				const res = await request.post("/upload/image", formData, {
					headers: { "Content-Type": "multipart/form-data" },
					onUploadProgress: (progressEvent) => {
						if (progressEvent.total) uploadProgress.value = Math.round(progressEvent.loaded * 100 / progressEvent.total);
					}
				});
				if (res.code === 200 || res.code === 0) {
					form.thumb = res.data.url;
					ElMessage.success("商品图片上传成功");
				} else ElMessage.error(res.message || "上传失败");
			} catch (error) {
				ElMessage.error(error.message || "上传失败,请重试");
			} finally {
				uploadProgress.value = 0;
			}
		};
		const handleRemoveThumb = () => {
			form.thumb = "";
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) {
					submitting.value = true;
					try {
						if (form.id) await request.post(`/orderproduct/edit/${form.id}`, form);
						else await request.post("/orderproduct/add", form);
						ElMessage.success("操作成功");
						dialogVisible.value = false;
						loadData();
					} catch (error) {
						console.error(error);
					} finally {
						submitting.value = false;
					}
				}
			});
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_image = ElImage;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_input_number = ElInputNumber;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_upload = ElUpload;
			const _component_el_progress = ElProgress;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[15] || (_cache[15] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "商品管理"), createElementVNode("span", { class: "card-desc" }, "管理订单系统中的商品信息")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[14] || (_cache[14] = createTextVNode("新增商品 ", -1))]),
						_: 1
					})), [[_directive_permission, "orderproduct:add"]])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_3, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.keyword,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.keyword = $event),
										placeholder: "搜索商品名称、编号",
										clearable: "",
										"prefix-icon": unref(Search),
										style: { "width": "240px" }
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.status = $event),
										placeholder: "商品状态",
										clearable: "",
										style: { "width": "120px" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: ""
											}),
											createVNode(_component_el_option, {
												label: "上架",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "下架",
												value: 0
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: loadData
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
						}, 8, ["model"])]),
						selectedRows.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_4, [
							createElementVNode("span", _hoisted_5, "已选择 " + toDisplayString(selectedRows.value.length) + " 项", 1),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "danger",
								size: "small",
								onClick: handleBatchDelete
							}, {
								default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("批量删除", -1)])]),
								_: 1
							})), [[_directive_permission, "orderproduct:batchDelete"]]),
							createVNode(_component_el_button, {
								size: "small",
								onClick: clearSelection
							}, {
								default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("取消选择", -1)])]),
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
									width: "70",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "thumb",
									label: "商品图片",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [row.thumb ? (openBlock(), createBlock(_component_el_image, {
										key: 0,
										src: row.thumb,
										fit: "cover",
										class: "product-thumb",
										"preview-src-list": [row.thumb],
										"preview-teleported": ""
									}, null, 8, ["src", "preview-src-list"])) : (openBlock(), createElementBlock("span", _hoisted_6, "-"))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "name",
									label: "商品名称",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "product_no",
									label: "商品编号",
									width: "120",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "price",
									label: "价格",
									width: "100",
									align: "right"
								}, {
									default: withCtx(({ row }) => [createElementVNode("span", _hoisted_7, "¥" + toDisplayString(row.price.toFixed(2)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "stock",
									label: "库存",
									width: "90",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "sales",
									label: "销量",
									width: "90",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "90",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: row.status === 1 ? "success" : "info",
										effect: "dark",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "上架" : "下架"), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "listorder",
									label: "排序",
									width: "80",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									label: "创建时间",
									width: "170"
								}, {
									default: withCtx(({ row }) => [createTextVNode(toDisplayString(formatTimestamp(row.create_time)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "200",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleEdit(row)
										}, {
											default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "orderproduct:edit"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "orderproduct:delete"]])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_8, [createVNode(_component_el_pagination, {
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
				createCommentVNode(" 新增/编辑商品弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "800px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[12] || (_cache[12] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleSubmit,
						loading: submitting.value
					}, {
						default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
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
										label: "商品名称",
										prop: "name"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.name,
											"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.name = $event),
											placeholder: "请输入商品名称"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "商品编号",
										prop: "product_no"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.product_no,
											"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.product_no = $event),
											placeholder: "请输入商品编号"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "商品价格",
										prop: "price"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.price,
											"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.price = $event),
											min: 0,
											precision: 2,
											step: .01,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "库存数量",
										prop: "stock"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.stock,
											"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.stock = $event),
											min: 0,
											step: 1,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "商品状态",
										prop: "status"
									}, {
										default: withCtx(() => [createVNode(_component_el_radio_group, {
											modelValue: form.status,
											"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.status = $event)
										}, {
											default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
												default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("上架", -1)])]),
												_: 1
											}), createVNode(_component_el_radio, { value: 0 }, {
												default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("下架", -1)])]),
												_: 1
											})]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "排序",
										prop: "listorder"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.listorder,
											"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.listorder = $event),
											min: 0,
											max: 255,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "商品图片",
								prop: "thumb"
							}, {
								default: withCtx(() => [createElementVNode("div", _hoisted_9, [createVNode(_component_el_upload, {
									class: "thumb-uploader",
									action: "#",
									"auto-upload": false,
									"show-file-list": false,
									"on-change": handleThumbChange,
									"before-upload": beforeThumbUpload,
									drag: ""
								}, {
									default: withCtx(() => [form.thumb ? (openBlock(), createElementBlock("div", _hoisted_10, [createVNode(_component_el_image, {
										src: form.thumb,
										fit: "cover",
										class: "thumb-image",
										"preview-src-list": [form.thumb]
									}, null, 8, ["src", "preview-src-list"]), createElementVNode("div", _hoisted_11, [createVNode(_component_el_button, {
										type: "primary",
										size: "small",
										onClick: withModifiers(handleRemoveThumb, ["stop"])
									}, {
										default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("移除", -1)])]),
										_: 1
									})])])) : (openBlock(), createElementBlock("div", _hoisted_12, [
										createVNode(_component_el_icon, { class: "thumb-icon" }, {
											default: withCtx(() => [createVNode(unref(Plus))]),
											_: 1
										}),
										_cache[25] || (_cache[25] = createElementVNode("div", { class: "thumb-text" }, "点击或拖拽上传商品图片", -1)),
										_cache[26] || (_cache[26] = createElementVNode("div", { class: "thumb-hint" }, "支持 jpg, png, gif, webp 格式,最大 10MB", -1))
									]))]),
									_: 1
								})]), uploadProgress.value > 0 && uploadProgress.value < 100 ? (openBlock(), createElementBlock("div", _hoisted_13, [createVNode(_component_el_progress, {
									percentage: uploadProgress.value,
									"stroke-width": 6
								}, null, 8, ["percentage"])])) : createCommentVNode("v-if", true)]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "商品描述",
								prop: "description"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.description,
									"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.description = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入商品描述"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "商品详情",
								prop: "content"
							}, {
								default: withCtx(() => [createElementVNode("div", _hoisted_14, [createVNode(unref(QuillEditor), {
									content: form.content,
									"onUpdate:content": _cache[11] || (_cache[11] = ($event) => form.content = $event),
									contentType: "html",
									theme: "snow",
									toolbar: "full",
									placeholder: "请输入商品详情"
								}, null, 8, ["content"])])]),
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
}), [["__scopeId", "data-v-9d7f2cf8"]]);
export { ProductList_default as default };
