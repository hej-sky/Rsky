import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { useRouter } from "vue-router";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Setting } from "@element-plus/icons-vue";
// admin/src/views/modules/advert/AdvertList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-actions" };
var _hoisted_4 = { class: "search-area" };
var _hoisted_5 = { key: 0 };
var _hoisted_6 = { key: 1 };
var _hoisted_7 = {
	key: 1,
	class: "text-preview"
};
var _hoisted_8 = {
	key: 2,
	class: "code-preview"
};
var _hoisted_9 = { class: "pagination-container" };
var _hoisted_10 = {
	key: 0,
	class: "image-preview"
};
// admin/src/views/modules/advert/AdvertList.vue
var AdvertList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "AdvertList",
	setup(__props) {
		/**
		* 广告管理列表页
		*
		* 功能：
		* - 广告列表展示（带分页、加载状态）
		* - 多条件筛选：广告位、类型、状态、关键词
		* - 新增/编辑广告弹窗（支持图片/文字/代码三种类型，投放时间范围）
		* - 单条删除
		* - 跳转到广告位管理页
		*/
		const router = useRouter();
		const tableData = ref([]);
		const loading = ref(false);
		const positionList = ref([]);
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增广告");
		const formRef = ref();
		const timeRange = ref([]);
		const searchPositionId = ref("");
		const searchKeyword = ref("");
		const searchType = ref("");
		const searchStatus = ref("");
		const page = ref(1);
		const limit = ref(10);
		const total = ref(0);
		const form = reactive({
			id: null,
			position_id: null,
			title: "",
			type: "image",
			content: "",
			link: "",
			target: "_blank",
			sort: 0,
			status: 1,
			description: "",
			start_time: 0,
			end_time: 0
		});
		const rules = {
			position_id: [{
				required: true,
				message: "请选择广告位",
				trigger: "change"
			}],
			title: [{
				required: true,
				message: "请输入广告标题",
				trigger: "blur"
			}],
			type: [{
				required: true,
				message: "请选择广告类型",
				trigger: "change"
			}]
		};
		/**
		* 加载广告位下拉
		*
		* 端点对应后端 AdvertPositionController::all()，
		* 仅在页面挂载时调用一次，结果缓存在前端
		*/
		const loadPositionList = async () => {
			try {
				const res = await request.get("/advertposition/all");
				positionList.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 加载广告列表
		*
		* 根据搜索条件构建 query，支持广告位、关键词、类型、状态组合筛选
		* 通过 query 参数传递分页与筛选条件。
		*/
		const loadData = async () => {
			loading.value = true;
			try {
				const params = {
					page: page.value,
					limit: limit.value
				};
				if (searchPositionId.value) params.position_id = searchPositionId.value;
				if (searchKeyword.value) params.keyword = searchKeyword.value;
				if (searchStatus.value) params.status = searchStatus.value;
				if (searchType.value) params.type = searchType.value;
				const res = await request.get("/advert/list", { params });
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		};
		/**
		* 触发搜索
		*
		* 重置分页到第 1 页，避免停留在已经过期的页码
		*/
		const handleSearch = () => {
			page.value = 1;
			loadData();
		};
		/**
		* 重置搜索条件
		*
		* 清空所有搜索字段并重新加载第一页
		*/
		const handleReset = () => {
			searchPositionId.value = "";
			searchKeyword.value = "";
			searchType.value = "";
			searchStatus.value = "";
			page.value = 1;
			loadData();
		};
		/**
		* 跳转到广告位管理页
		*/
		const handlePositionManage = () => {
			router.push("/module/advert/position/list");
		};
		/**
		* 切换广告类型时清空内容字段
		*
		* 避免图片 URL 误显示在文字广告中，或 HTML 代码误显示在图片广告中
		*/
		const handleTypeChange = () => {
			form.content = "";
		};
		/**
		* 图片上传按钮（占位）
		*
		* 当前版本仅提示信息，图片 URL 仍需手动输入，
		* 后续可接入真实的上传服务
		*/
		const handleImageUpload = () => {
			ElMessage.info("图片上传功能开发中，请手动输入图片URL");
		};
		/**
		* 打开新增弹窗
		*
		* 重置表单到初始默认值，确保每次打开都是空白表单
		*/
		const handleAdd = () => {
			dialogTitle.value = "新增广告";
			timeRange.value = [];
			Object.assign(form, {
				id: null,
				position_id: null,
				title: "",
				type: "image",
				content: "",
				link: "",
				target: "_blank",
				sort: 0,
				status: 1,
				description: "",
				start_time: 0,
				end_time: 0
			});
			dialogVisible.value = true;
		};
		/**
		* 打开编辑弹窗
		*
		* 将表格行数据回填到表单对象中，
		* 同时处理时间范围（数据库 0 或 '0000-00-00 00:00:00' 视为不限制）
		*/
		const handleEdit = (row) => {
			dialogTitle.value = "编辑广告";
			timeRange.value = [];
			if (row.start_time && row.start_time !== "0000-00-00 00:00:00") timeRange.value[0] = row.start_time;
			if (row.end_time && row.end_time !== "0000-00-00 00:00:00") timeRange.value[1] = row.end_time;
			Object.assign(form, {
				id: row.id,
				position_id: row.position_id,
				title: row.title,
				type: row.type,
				content: row.content,
				link: row.link,
				target: row.target || "_blank",
				sort: row.sort,
				status: row.status,
				description: row.description || ""
			});
			dialogVisible.value = true;
		};
		/**
		* 删除单条广告
		*
		* 删除前弹出确认框，避免误操作
		*/
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该广告吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/advert/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 提交表单（新增或更新）
		*
		* 根据 form.id 是否存在决定走新增接口还是编辑接口；
		* 时间范围选择器中的值会被转换为 Unix 时间戳（秒）传给后端。
		*/
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					const submitData = { ...form };
					if (timeRange.value && timeRange.value.length === 2) {
						submitData.start_time = new Date(timeRange.value[0]).getTime() / 1e3;
						submitData.end_time = new Date(timeRange.value[1]).getTime() / 1e3;
					} else {
						submitData.start_time = 0;
						submitData.end_time = 0;
					}
					if (!submitData.description) submitData.description = "";
					if (form.id) await request.post(`/advert/edit/${form.id}`, submitData);
					else await request.post("/advert/add", submitData);
					ElMessage.success("操作成功");
					dialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		onMounted(() => {
			Promise.all([loadPositionList(), loadData()]);
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_input = ElInput;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_image = ElImage;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_form_item = ElFormItem;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_date_picker = ElDatePicker;
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[22] || (_cache[22] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "广告管理"), createElementVNode("span", { class: "card-desc" }, "管理广告内容，支持图片、文字、代码广告")], -1)), createElementVNode("div", _hoisted_3, [withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "default",
					onClick: handlePositionManage
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Setting))]),
						_: 1
					}), _cache[20] || (_cache[20] = createTextVNode("广告位管理 ", -1))]),
					_: 1
				})), [[_directive_permission, "advert-position:list"]]), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[21] || (_cache[21] = createTextVNode("新增广告 ", -1))]),
					_: 1
				})), [[_directive_permission, "advert:add"]])])])]),
				default: withCtx(() => [
					createElementVNode("div", _hoisted_4, [
						createVNode(_component_el_select, {
							modelValue: searchPositionId.value,
							"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => searchPositionId.value = $event),
							placeholder: "广告位",
							clearable: ""
						}, {
							default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(positionList.value, (item) => {
								return openBlock(), createBlock(_component_el_option, {
									key: item.id,
									label: item.name,
									value: String(item.id)
								}, null, 8, ["label", "value"]);
							}), 128))]),
							_: 1
						}, 8, ["modelValue"]),
						createVNode(_component_el_select, {
							modelValue: searchType.value,
							"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => searchType.value = $event),
							placeholder: "广告类型",
							clearable: ""
						}, {
							default: withCtx(() => [
								createVNode(_component_el_option, {
									label: "图片",
									value: "image"
								}),
								createVNode(_component_el_option, {
									label: "文字",
									value: "text"
								}),
								createVNode(_component_el_option, {
									label: "代码",
									value: "code"
								})
							]),
							_: 1
						}, 8, ["modelValue"]),
						createVNode(_component_el_input, {
							modelValue: searchKeyword.value,
							"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => searchKeyword.value = $event),
							placeholder: "关键词",
							clearable: "",
							style: { "width": "200px" }
						}, null, 8, ["modelValue"]),
						createVNode(_component_el_select, {
							modelValue: searchStatus.value,
							"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => searchStatus.value = $event),
							placeholder: "状态",
							clearable: ""
						}, {
							default: withCtx(() => [createVNode(_component_el_option, {
								label: "启用",
								value: "1"
							}), createVNode(_component_el_option, {
								label: "禁用",
								value: "0"
							})]),
							_: 1
						}, 8, ["modelValue"]),
						createVNode(_component_el_button, {
							type: "primary",
							onClick: handleSearch
						}, {
							default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("搜索", -1)])]),
							_: 1
						}),
						createVNode(_component_el_button, { onClick: handleReset }, {
							default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("重置", -1)])]),
							_: 1
						})
					]),
					withDirectives((openBlock(), createBlock(_component_el_table, {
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
								label: "广告标题",
								"min-width": "150",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								label: "广告位",
								width: "120",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createTextVNode(toDisplayString(row.position?.name || "-"), 1)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "type",
								label: "类型",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [row.type === "image" ? (openBlock(), createBlock(_component_el_tag, {
									key: 0,
									type: "success",
									effect: "plain"
								}, {
									default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("图片", -1)])]),
									_: 1
								})) : row.type === "text" ? (openBlock(), createBlock(_component_el_tag, {
									key: 1,
									type: "warning",
									effect: "plain"
								}, {
									default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("文字", -1)])]),
									_: 1
								})) : row.type === "code" ? (openBlock(), createBlock(_component_el_tag, {
									key: 2,
									type: "info",
									effect: "plain"
								}, {
									default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("代码", -1)])]),
									_: 1
								})) : (openBlock(), createBlock(_component_el_tag, {
									key: 3,
									type: "info",
									effect: "plain"
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.type), 1)]),
									_: 2
								}, 1024))]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "content",
								label: "内容预览",
								"min-width": "150"
							}, {
								default: withCtx(({ row }) => [row.type === "image" ? (openBlock(), createElementBlock("span", _hoisted_5, [row.content ? (openBlock(), createBlock(_component_el_image, {
									key: 0,
									src: row.content,
									style: {
										"width": "60px",
										"height": "30px"
									},
									fit: "cover",
									"preview-src-list": [row.content]
								}, null, 8, ["src", "preview-src-list"])) : (openBlock(), createElementBlock("span", _hoisted_6, "-"))])) : row.type === "text" ? (openBlock(), createElementBlock("span", _hoisted_7, toDisplayString(row.content || "-"), 1)) : (openBlock(), createElementBlock("span", _hoisted_8, "代码内容"))]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "link",
								label: "跳转链接",
								"min-width": "150",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "clicks",
								label: "点击",
								width: "80",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "sort",
								label: "排序",
								width: "80",
								align: "center"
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
								label: "操作",
								width: "160",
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
										default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "advert:edit"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "advert:delete"]])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, loading.value]]),
					createElementVNode("div", _hoisted_9, [createVNode(_component_el_pagination, {
						"current-page": page.value,
						"onUpdate:currentPage": _cache[4] || (_cache[4] = ($event) => page.value = $event),
						"page-size": limit.value,
						"onUpdate:pageSize": _cache[5] || (_cache[5] = ($event) => limit.value = $event),
						"page-sizes": [
							10,
							20,
							50,
							100
						],
						total: total.value,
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
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[19] || (_cache[19] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "700px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[18] || (_cache[18] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[36] || (_cache[36] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[37] || (_cache[37] = [createTextVNode("确定", -1)])]),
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
						createVNode(_component_el_form_item, {
							label: "广告位",
							prop: "position_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.position_id,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.position_id = $event),
								placeholder: "请选择广告位"
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(positionList.value, (item) => {
									return openBlock(), createBlock(_component_el_option, {
										key: item.id,
										label: item.name,
										value: item.id
									}, null, 8, ["label", "value"]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "广告标题",
							prop: "title"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.title,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.title = $event),
								placeholder: "请输入广告标题"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "广告类型",
							prop: "type"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.type,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.type = $event),
								onChange: handleTypeChange
							}, {
								default: withCtx(() => [
									createVNode(_component_el_radio, { value: "image" }, {
										default: withCtx(() => [..._cache[30] || (_cache[30] = [createTextVNode("图片", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "text" }, {
										default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("文字", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "code" }, {
										default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("代码", -1)])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						form.type === "image" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "图片URL",
							prop: "content"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.content,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.content = $event),
								placeholder: "请输入图片URL或上传图片"
							}, {
								append: withCtx(() => [createVNode(_component_el_button, { onClick: handleImageUpload }, {
									default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode("上传", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"]), form.content ? (openBlock(), createElementBlock("div", _hoisted_10, [createVNode(_component_el_image, {
								src: form.content,
								style: {
									"width": "100px",
									"height": "60px"
								},
								fit: "cover",
								"preview-src-list": [form.content]
							}, null, 8, ["src", "preview-src-list"])])) : createCommentVNode("v-if", true)]),
							_: 1
						})) : form.type === "text" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 1,
							label: "文字内容",
							prop: "content"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.content,
								"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.content = $event),
								type: "textarea",
								rows: 3,
								placeholder: "请输入文字内容"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : (openBlock(), createBlock(_component_el_form_item, {
							key: 2,
							label: "代码内容",
							prop: "content"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.content,
								"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.content = $event),
								type: "textarea",
								rows: 6,
								placeholder: "请输入HTML或JS代码"
							}, null, 8, ["modelValue"])]),
							_: 1
						})),
						createVNode(_component_el_form_item, {
							label: "跳转链接",
							prop: "link"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.link,
								"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.link = $event),
								placeholder: "请输入跳转链接，如 https://example.com"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "打开方式",
							prop: "target"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.target,
								"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.target = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: "_blank" }, {
									default: withCtx(() => [..._cache[34] || (_cache[34] = [createTextVNode("新窗口", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: "_self" }, {
									default: withCtx(() => [..._cache[35] || (_cache[35] = [createTextVNode("当前窗口", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "投放时间" }, {
							default: withCtx(() => [createVNode(_component_el_date_picker, {
								modelValue: timeRange.value,
								"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => timeRange.value = $event),
								type: "datetimerange",
								"range-separator": "至",
								"start-placeholder": "开始时间",
								"end-placeholder": "结束时间",
								format: "YYYY-MM-DD HH:mm",
								"value-format": "YYYY-MM-DD HH:mm:ss"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "描述" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => form.description = $event),
								type: "textarea",
								rows: 2,
								placeholder: "请输入广告描述"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => form.sort = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "状态",
							prop: "status"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.status,
								"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => form.status = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-9f370193"]]);
export { AdvertList_default as default };
