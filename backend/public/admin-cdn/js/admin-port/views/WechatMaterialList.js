import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElUpload } from "../chunks/css-BNGOZQXh.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { Refresh, Upload } from "@element-plus/icons-vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatMaterialList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-actions" };
var _hoisted_4 = { key: 1 };
var _hoisted_5 = {
	key: 0,
	class: "preview-container"
};
var _hoisted_6 = ["src"];
// admin/src/views/modules/wechat/WechatMaterialList.vue
var WechatMaterialList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatMaterialList",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const tableData = ref([]);
		const uploadDialogVisible = ref(false);
		const previewDialogVisible = ref(false);
		const uploadFormRef = ref();
		const currentPreviewUrl = ref("");
		const searchForm = reactive({ type: "" });
		const pagination = reactive({
			page: 1,
			limit: 10,
			total: 0
		});
		const uploadForm = reactive({
			type: "image",
			fileList: []
		});
		const uploadRules = { type: [{
			required: true,
			message: "请选择素材类型",
			trigger: "change"
		}] };
		const typeMap = {
			image: "图片",
			voice: "语音",
			video: "视频",
			news: "图文"
		};
		const getTypeName = (type) => typeMap[type] || type;
		const getTypeTagType = (type) => {
			if (type === "image") return "success";
			if (type === "voice") return "warning";
			if (type === "video") return "info";
			return "primary";
		};
		const loadData = async () => {
			try {
				const res = await request.get("/wechat/material/list", { params: {
					page: pagination.page,
					limit: pagination.limit,
					type: searchForm.type
				} });
				tableData.value = res.data.list || res.data;
				pagination.total = res.data.total || 0;
			} catch (error) {
				console.error(error);
			}
		};
		const handleUpload = () => {
			uploadForm.type = "image";
			uploadForm.fileList = [];
			uploadDialogVisible.value = true;
		};
		const handleFileChange = () => {};
		const handleSubmitUpload = async () => {
			await uploadFormRef.value?.validate(async (valid) => {
				if (valid) await requireWechatApi(async () => {
					try {
						const formData = new FormData();
						formData.append("type", uploadForm.type);
						if (uploadForm.fileList.length > 0) formData.append("file", uploadForm.fileList[0].raw);
						await request.post("/wechat/material/upload", formData, { headers: { "Content-Type": "multipart/form-data" } });
						ElMessage.success("上传成功");
						uploadDialogVisible.value = false;
						loadData();
					} catch (error) {
						console.error(error);
					}
				});
			});
		};
		const handleSync = async () => {
			await requireWechatApi(async () => {
				try {
					await request.post("/wechat/material/sync");
					ElMessage.success("同步成功");
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const handlePreview = (row) => {
			currentPreviewUrl.value = row.url || row.thumb_url || "";
			previewDialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该素材吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/wechat/material/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_upload = ElUpload;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[10] || (_cache[10] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "素材管理"), createElementVNode("span", { class: "card-desc" }, "管理微信公众号素材")], -1)), createElementVNode("div", _hoisted_3, [withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleUpload
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Upload))]),
							_: 1
						}), _cache[8] || (_cache[8] = createTextVNode("上传素材 ", -1))]),
						_: 1
					})), [[_directive_permission, "wechat-material:upload"]]), createVNode(_component_el_button, {
						type: "default",
						onClick: handleSync
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Refresh))]),
							_: 1
						}), _cache[9] || (_cache[9] = createTextVNode("同步素材 ", -1))]),
						_: 1
					})])])]),
					default: withCtx(() => [
						createVNode(_component_el_form, {
							inline: true,
							model: searchForm,
							class: "search-form"
						}, {
							default: withCtx(() => [createVNode(_component_el_form_item, { label: "素材类型" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: searchForm.type,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => searchForm.type = $event),
									placeholder: "请选择类型",
									clearable: ""
								}, {
									default: withCtx(() => [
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
							}), createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: loadData
								}, {
									default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("搜索", -1)])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}, 8, ["model"]),
						createVNode(_component_el_table, {
							data: tableData.value,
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
									prop: "title",
									label: "素材名称",
									"min-width": "150"
								}),
								createVNode(_component_el_table_column, {
									prop: "type",
									label: "素材类型",
									width: "120",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, { type: getTypeTagType(row.type) }, {
										default: withCtx(() => [createTextVNode(toDisplayString(getTypeName(row.type)), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "url",
									label: "素材地址",
									"min-width": "300",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "media_id",
									label: "媒体ID",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "update_time",
									label: "更新时间",
									"min-width": "180"
								}),
								createVNode(_component_el_table_column, {
									label: "预览",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [row.type === "image" && (row.url || row.thumb_url) ? (openBlock(), createBlock(_component_el_button, {
										key: 0,
										type: "primary",
										size: "small",
										link: "",
										onClick: ($event) => handlePreview(row)
									}, {
										default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("预览", -1)])]),
										_: 1
									}, 8, ["onClick"])) : (openBlock(), createElementBlock("span", _hoisted_4, "-"))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "120",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createVNode(_component_el_pagination, {
							"current-page": pagination.page,
							"onUpdate:currentPage": _cache[1] || (_cache[1] = ($event) => pagination.page = $event),
							"page-size": pagination.limit,
							"onUpdate:pageSize": _cache[2] || (_cache[2] = ($event) => pagination.limit = $event),
							total: pagination.total,
							"page-sizes": [
								10,
								20,
								50,
								100
							],
							layout: "total, sizes, prev, pager, next, jumper",
							onSizeChange: loadData,
							onCurrentChange: loadData
						}, null, 8, [
							"current-page",
							"page-size",
							"total"
						])
					]),
					_: 1
				}),
				createVNode(_component_el_dialog, {
					modelValue: uploadDialogVisible.value,
					"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => uploadDialogVisible.value = $event),
					title: "上传素材",
					width: "500px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[5] || (_cache[5] = ($event) => uploadDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("取消", -1)])]),
						_: 1
					}), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleSubmitUpload
					}, {
						default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("上传", -1)])]),
						_: 1
					})), [[_directive_permission, "wechat-material:upload"]])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: uploadForm,
						rules: uploadRules,
						ref_key: "uploadFormRef",
						ref: uploadFormRef,
						"label-width": "100px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, {
							label: "素材类型",
							prop: "type"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: uploadForm.type,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => uploadForm.type = $event),
								placeholder: "请选择素材类型"
							}, {
								default: withCtx(() => [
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
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}), createVNode(_component_el_form_item, {
							label: "素材文件",
							prop: "file"
						}, {
							default: withCtx(() => [createVNode(_component_el_upload, {
								"file-list": uploadForm.fileList,
								"onUpdate:fileList": _cache[4] || (_cache[4] = ($event) => uploadForm.fileList = $event),
								action: "/wechat/material/upload",
								"auto-upload": false,
								"on-change": handleFileChange,
								accept: "image/*,audio/*,video/*"
							}, {
								default: withCtx(() => [createVNode(_component_el_button, { type: "primary" }, {
									default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("选择文件", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["file-list"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createVNode(_component_el_dialog, {
					modelValue: previewDialogVisible.value,
					"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => previewDialogVisible.value = $event),
					title: "图片预览",
					width: "500px"
				}, {
					default: withCtx(() => [currentPreviewUrl.value ? (openBlock(), createElementBlock("div", _hoisted_5, [createElementVNode("img", {
						src: currentPreviewUrl.value,
						alt: "预览图片",
						class: "preview-image",
						referrerpolicy: "no-referrer"
					}, null, 8, _hoisted_6)])) : createCommentVNode("v-if", true)]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-9ca0699d"]]);
export { WechatMaterialList_default as default };
