import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Delete } from "@element-plus/icons-vue";
// admin/src/views/OperationLogList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "stats-area" };
var _hoisted_4 = { class: "stat-card" };
var _hoisted_5 = { class: "stat-value" };
var _hoisted_6 = { class: "stat-card" };
var _hoisted_7 = { class: "stat-value" };
var _hoisted_8 = { class: "stat-card" };
var _hoisted_9 = { class: "stat-value" };
var _hoisted_10 = { class: "stat-card success" };
var _hoisted_11 = { class: "stat-value" };
var _hoisted_12 = { class: "stat-card danger" };
var _hoisted_13 = { class: "stat-value" };
var _hoisted_14 = { class: "query-area" };
var _hoisted_15 = { class: "pagination-area" };
var _hoisted_16 = {
	key: 0,
	class: "detail-info"
};
var _hoisted_17 = { class: "error-message" };
var _hoisted_18 = {
	key: 0,
	class: "request-data-section"
};
var _hoisted_19 = { class: "request-data" };
var _hoisted_20 = { class: "form-tip" };
// admin/src/views/OperationLogList.vue
var OperationLogList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "OperationLogList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const loading = ref(false);
		const dateRange = ref(null);
		const queryForm = reactive({
			page: 1,
			limit: 20,
			admin_name: "",
			operation_type: "",
			module: "",
			status: null,
			start_time: "",
			end_time: ""
		});
		const stats = ref({
			total: 0,
			today: 0,
			yesterday: 0,
			success: 0,
			failed: 0
		});
		const operationTypes = ref({});
		const modules = ref([]);
		const detailDialogVisible = ref(false);
		const detailRow = ref(null);
		const cleanDialogVisible = ref(false);
		const cleanLoading = ref(false);
		const cleanForm = reactive({ days: 30 });
		const loadData = async () => {
			loading.value = true;
			try {
				if (dateRange.value) {
					queryForm.start_time = dateRange.value[0];
					queryForm.end_time = dateRange.value[1];
				} else {
					queryForm.start_time = "";
					queryForm.end_time = "";
				}
				const res = await request.get("/operation-log/list", { params: queryForm });
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		};
		const loadStats = async () => {
			try {
				const res = await request.get("/operation-log/stats");
				stats.value = res.data || {};
			} catch (error) {
				console.error(error);
			}
		};
		const loadOperationTypes = async () => {
			try {
				const res = await request.get("/operation-log/operationTypes");
				operationTypes.value = res.data || {};
			} catch (error) {
				console.error(error);
			}
		};
		const loadModules = async () => {
			try {
				const res = await request.get("/operation-log/modules");
				modules.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const resetQuery = () => {
			queryForm.admin_name = "";
			queryForm.operation_type = "";
			queryForm.module = "";
			queryForm.status = null;
			dateRange.value = null;
			queryForm.page = 1;
			loadData();
		};
		const handleDetail = async (row) => {
			try {
				const res = await request.get(`/operation-log/detail/${row.id}`);
				detailRow.value = res.data;
				detailDialogVisible.value = true;
			} catch (error) {
				console.error(error);
			}
		};
		const handleClean = () => {
			cleanForm.days = 30;
			cleanDialogVisible.value = true;
		};
		const submitClean = async () => {
			try {
				await ElMessageBox.confirm(`确定要删除 ${cleanForm.days} 天前的日志吗？此操作不可恢复！`, "确认清理", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				cleanLoading.value = true;
				const res = await request.post("/operation-log/clean", { days: cleanForm.days });
				ElMessage.success(res.message || "清理成功");
				cleanDialogVisible.value = false;
				loadData();
				loadStats();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			} finally {
				cleanLoading.value = false;
			}
		};
		const getOperationTypeTagType = (type) => {
			return {
				login: "primary",
				logout: "info",
				add: "success",
				edit: "warning",
				delete: "danger",
				config: "info",
				other: "info"
			}[type] || "info";
		};
		const formatJson = (str) => {
			try {
				const obj = JSON.parse(str);
				return JSON.stringify(obj, null, 2);
			} catch {
				return str;
			}
		};
		onMounted(() => {
			loadData();
			loadStats();
			loadOperationTypes();
			loadModules();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_date_picker = ElDatePicker;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_descriptions = ElDescriptions;
			const _component_el_dialog = ElDialog;
			const _component_el_input_number = ElInputNumber;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[13] || (_cache[13] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "操作日志"), createElementVNode("span", { class: "card-desc" }, "记录后台管理人员的所有操作")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "danger",
						onClick: handleClean
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Delete))]),
							_: 1
						}), _cache[12] || (_cache[12] = createTextVNode("清理日志 ", -1))]),
						_: 1
					})), [[_directive_permission, "operation-log:clean"]])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_3, [createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [
								createVNode(_component_el_col, { span: 4 }, {
									default: withCtx(() => [createElementVNode("div", _hoisted_4, [_cache[14] || (_cache[14] = createElementVNode("div", { class: "stat-label" }, "总日志数", -1)), createElementVNode("div", _hoisted_5, toDisplayString(stats.value.total || 0), 1)])]),
									_: 1
								}),
								createVNode(_component_el_col, { span: 5 }, {
									default: withCtx(() => [createElementVNode("div", _hoisted_6, [_cache[15] || (_cache[15] = createElementVNode("div", { class: "stat-label" }, "今日操作", -1)), createElementVNode("div", _hoisted_7, toDisplayString(stats.value.today || 0), 1)])]),
									_: 1
								}),
								createVNode(_component_el_col, { span: 5 }, {
									default: withCtx(() => [createElementVNode("div", _hoisted_8, [_cache[16] || (_cache[16] = createElementVNode("div", { class: "stat-label" }, "昨日操作", -1)), createElementVNode("div", _hoisted_9, toDisplayString(stats.value.yesterday || 0), 1)])]),
									_: 1
								}),
								createVNode(_component_el_col, { span: 5 }, {
									default: withCtx(() => [createElementVNode("div", _hoisted_10, [_cache[17] || (_cache[17] = createElementVNode("div", { class: "stat-label" }, "成功操作", -1)), createElementVNode("div", _hoisted_11, toDisplayString(stats.value.success || 0), 1)])]),
									_: 1
								}),
								createVNode(_component_el_col, { span: 5 }, {
									default: withCtx(() => [createElementVNode("div", _hoisted_12, [_cache[18] || (_cache[18] = createElementVNode("div", { class: "stat-label" }, "失败操作", -1)), createElementVNode("div", _hoisted_13, toDisplayString(stats.value.failed || 0), 1)])]),
									_: 1
								})
							]),
							_: 1
						})]),
						createElementVNode("div", _hoisted_14, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, { label: "操作人" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.admin_name,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.admin_name = $event),
										placeholder: "搜索操作人",
										clearable: "",
										style: { "width": "150px" }
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "操作类型" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.operation_type,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.operation_type = $event),
										placeholder: "全部",
										clearable: "",
										style: { "width": "120px" }
									}, {
										default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(operationTypes.value, (label, key) => {
											return openBlock(), createBlock(_component_el_option, {
												key,
												label,
												value: key
											}, null, 8, ["label", "value"]);
										}), 128))]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "模块" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.module,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => queryForm.module = $event),
										placeholder: "全部",
										clearable: "",
										style: { "width": "120px" }
									}, {
										default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(modules.value, (module) => {
											return openBlock(), createBlock(_component_el_option, {
												key: module,
												label: module,
												value: module
											}, null, 8, ["label", "value"]);
										}), 128))]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "状态" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => queryForm.status = $event),
										placeholder: "全部",
										clearable: "",
										style: { "width": "100px" }
									}, {
										default: withCtx(() => [createVNode(_component_el_option, {
											label: "成功",
											value: 1
										}), createVNode(_component_el_option, {
											label: "失败",
											value: 0
										})]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "操作时间" }, {
									default: withCtx(() => [createVNode(_component_el_date_picker, {
										modelValue: dateRange.value,
										"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => dateRange.value = $event),
										type: "daterange",
										"range-separator": "至",
										"start-placeholder": "开始日期",
										"end-placeholder": "结束日期",
										"value-format": "YYYY-MM-DD",
										style: { "width": "240px" }
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: loadData
									}, {
										default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: resetQuery }, {
										default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"])]),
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
									prop: "admin_name",
									label: "操作人",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "operation_type_text",
									label: "操作类型",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: getOperationTypeTagType(row.operation_type),
										effect: "dark",
										round: "",
										size: "small"
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.operation_type_text), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "module",
									label: "模块",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "action",
									label: "动作",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "request_url",
									label: "请求URL",
									"min-width": "250",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "ip",
									label: "IP地址",
									width: "140"
								}),
								createVNode(_component_el_table_column, {
									prop: "status_text",
									label: "状态",
									width: "80",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: row.status === 1 ? "success" : "danger",
										effect: "dark",
										round: "",
										size: "small"
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.status_text), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "create_time",
									label: "操作时间",
									width: "180"
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "100",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_button, {
										type: "primary",
										size: "small",
										link: "",
										onClick: ($event) => handleDetail(row)
									}, {
										default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("详情", -1)])]),
										_: 1
									}, 8, ["onClick"])]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"])), [[_directive_loading, loading.value]]),
						createElementVNode("div", _hoisted_15, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[5] || (_cache[5] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[6] || (_cache[6] = ($event) => queryForm.limit = $event),
							total: total.value,
							layout: "total, sizes, prev, pager, next, jumper",
							"page-sizes": [
								10,
								20,
								50,
								100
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
				createCommentVNode(" 详情对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: detailDialogVisible.value,
					"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => detailDialogVisible.value = $event),
					title: "日志详情",
					width: "700px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[7] || (_cache[7] = ($event) => detailDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("关闭", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [detailRow.value ? (openBlock(), createElementBlock("div", _hoisted_16, [createVNode(_component_el_descriptions, {
						column: 2,
						border: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_descriptions_item, { label: "日志ID" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.id), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "操作人" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.admin_name), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "操作类型" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.operation_type_text), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "模块" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.module), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "动作" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.action), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "状态" }, {
								default: withCtx(() => [createVNode(_component_el_tag, {
									type: detailRow.value.status === 1 ? "success" : "danger",
									effect: "dark",
									round: "",
									size: "small"
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.status_text), 1)]),
									_: 1
								}, 8, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, {
								label: "请求URL",
								span: 2
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.request_url), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "请求方法" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.request_method), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "IP地址" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.ip), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, {
								label: "操作时间",
								span: 2
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.create_time), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, {
								label: "用户代理",
								span: 2
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.user_agent || "-"), 1)]),
								_: 1
							}),
							detailRow.value.error_message ? (openBlock(), createBlock(_component_el_descriptions_item, {
								key: 0,
								label: "错误信息",
								span: 2
							}, {
								default: withCtx(() => [createElementVNode("span", _hoisted_17, toDisplayString(detailRow.value.error_message), 1)]),
								_: 1
							})) : createCommentVNode("v-if", true)
						]),
						_: 1
					}), detailRow.value.request_data ? (openBlock(), createElementBlock("div", _hoisted_18, [_cache[22] || (_cache[22] = createElementVNode("h4", null, "请求数据", -1)), createElementVNode("pre", _hoisted_19, toDisplayString(formatJson(detailRow.value.request_data)), 1)])) : createCommentVNode("v-if", true)])) : createCommentVNode("v-if", true)]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 清理日志对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: cleanDialogVisible.value,
					"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => cleanDialogVisible.value = $event),
					title: "清理日志",
					width: "400px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[10] || (_cache[10] = ($event) => cleanDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "danger",
						onClick: submitClean,
						loading: cleanLoading.value
					}, {
						default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("确定清理", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: cleanForm,
						"label-width": "100px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, { label: "保留天数" }, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: cleanForm.days,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => cleanForm.days = $event),
								min: 1,
								max: 365,
								style: { "width": "100%" }
							}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_20, "将删除 " + toDisplayString(cleanForm.days) + " 天前的日志记录", 1)]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-be0955d3"]]);
export { OperationLogList_default as default };
