import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Search } from "@element-plus/icons-vue";
import { t as useListPage } from "../chunks/useListPage-4jcoDJOv.js";
// admin/src/views/modules/guestbook/GuestbookList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "query-area" };
var _hoisted_3 = {
	key: 0,
	class: "batch-action-bar"
};
var _hoisted_4 = { class: "batch-tip" };
var _hoisted_5 = { class: "pagination-area" };
var _hoisted_6 = { class: "detail-info" };
var _hoisted_7 = { class: "detail-row" };
var _hoisted_8 = { class: "detail-value" };
var _hoisted_9 = { class: "detail-row" };
var _hoisted_10 = { class: "detail-value" };
var _hoisted_11 = { class: "detail-row" };
var _hoisted_12 = { class: "detail-value" };
var _hoisted_13 = { class: "detail-row" };
var _hoisted_14 = { class: "detail-value" };
var _hoisted_15 = { class: "detail-row" };
var _hoisted_16 = { class: "detail-value" };
var _hoisted_17 = { class: "detail-row" };
var _hoisted_18 = { class: "detail-value" };
var _hoisted_19 = { class: "detail-row" };
var _hoisted_20 = { class: "detail-value" };
var _hoisted_21 = { class: "detail-row" };
var _hoisted_22 = { class: "detail-value" };
var _hoisted_23 = { class: "detail-row" };
var _hoisted_24 = { class: "detail-value" };
var _hoisted_25 = { class: "detail-row" };
var _hoisted_26 = { class: "detail-content" };
var _hoisted_27 = { class: "reply-info" };
var _hoisted_28 = { class: "reply-info-item" };
var _hoisted_29 = { class: "reply-info-item" };
// admin/src/views/modules/guestbook/GuestbookList.vue
var GuestbookList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "GuestbookList",
	setup(__props) {
		/**
		* 留言管理列表页
		*
		* 已使用 useListPage 抽取：
		* - 列表加载、loading 状态、分页参数
		* - 关键词、审核状态筛选
		*
		* 暂未抽取（页面特有）：
		* - 日期范围：dateRange -> queryForm.start_date / end_date
		* - 批量删除 / 审核：调用的是专有的 batchDelete / batchSetStatus 接口
		* - 详情、回复弹窗：表单字段较简单，但交互流程独立
		*/
		const dateRange = ref(null);
		const dialogVisible = ref(false);
		const detailDialogVisible = ref(false);
		const currentRow = ref({});
		const detailRow = ref({});
		const form = reactive({ reply: "" });
		const selectedRows = ref([]);
		/**
		* 列表页通用逻辑
		*
		* 注意：queryForm 中会再追加 ischeck、start_date、end_date 三个字段，
		* useListPage 在 loadData 时会自动将非空字段拼装到请求参数里。
		*/
		const { tableData, total, loading, queryForm, loadData, resetFilter } = useListPage({ apiUrl: "/guestbook/list" });
		queryForm.ischeck = "";
		queryForm.start_date = "";
		queryForm.end_date = "";
		/**
		* 重置查询条件
		*
		* 覆盖 useListPage 默认的 resetFilter，额外清理 dateRange
		*/
		const resetQuery = () => {
			resetFilter();
			dateRange.value = null;
		};
		/**
		* 表格多选回调
		*/
		const handleSelectionChange = (rows) => {
			selectedRows.value = rows;
		};
		/**
		* 清除当前多选
		*/
		const clearSelection = () => {
			selectedRows.value = [];
		};
		/**
		* 批量删除
		*/
		const handleBatchDelete = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要删除的留言");
				return;
			}
			try {
				await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项留言吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/guestbook/batchDelete", { ids });
				ElMessage.success("批量删除成功");
				clearSelection();
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 批量审核 / 取消审核
		*
		* @param ischeck 1=通过，0=取消
		*/
		const handleBatchCheck = async (ischeck) => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要设置的留言");
				return;
			}
			try {
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/guestbook/batchSetStatus", {
					ids,
					ischeck
				});
				ElMessage.success(ischeck === 1 ? "批量审核成功" : "批量取消审核成功");
				clearSelection();
				loadData();
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 查看留言详情
		*/
		const handleDetail = (row) => {
			detailRow.value = row;
			detailDialogVisible.value = true;
		};
		/**
		* 打开回复弹窗
		*/
		const handleReply = (row) => {
			currentRow.value = row;
			form.reply = row.reply || "";
			dialogVisible.value = true;
		};
		/**
		* 提交回复
		*/
		const handleSubmit = async () => {
			if (!form.reply) {
				ElMessage.warning("请输入回复内容");
				return;
			}
			try {
				await request.post(`/guestbook/reply/${currentRow.value.id}`, form);
				ElMessage.success("回复成功");
				dialogVisible.value = false;
				loadData();
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 删除单条留言
		*/
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/guestbook/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const loadDataWithDate = async () => {
			if (dateRange.value && dateRange.value.length === 2) {
				queryForm.start_date = dateRange.value[0];
				queryForm.end_date = dateRange.value[1];
			} else {
				queryForm.start_date = "";
				queryForm.end_date = "";
			}
			await loadData();
		};
		onMounted(() => {
			loadDataWithDate();
		});
		return (_ctx, _cache) => {
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_date_picker = ElDatePicker;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [..._cache[12] || (_cache[12] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "留言管理"), createElementVNode("span", { class: "card-desc" }, "查看和管理用户留言反馈")])], -1)])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_2, [createVNode(_component_el_form, {
							inline: true,
							model: unref(queryForm),
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: unref(queryForm).keyword,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(queryForm).keyword = $event),
										placeholder: "搜索标题、姓名或手机号",
										clearable: "",
										"prefix-icon": unref(Search),
										style: { "width": "240px" }
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: unref(queryForm).ischeck,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(queryForm).ischeck = $event),
										placeholder: "审核状态",
										clearable: "",
										style: { "width": "110px" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: ""
											}),
											createVNode(_component_el_option, {
												label: "已审核",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "未审核",
												value: 0
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "留言日期" }, {
									default: withCtx(() => [createVNode(_component_el_date_picker, {
										modelValue: dateRange.value,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => dateRange.value = $event),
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
										onClick: loadDataWithDate
									}, {
										default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: resetQuery }, {
										default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"])]),
						selectedRows.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_3, [
							createElementVNode("span", _hoisted_4, "已选择 " + toDisplayString(selectedRows.value.length) + " 项", 1),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "danger",
								size: "small",
								onClick: handleBatchDelete
							}, {
								default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("批量删除", -1)])]),
								_: 1
							})), [[_directive_permission, "guestbook:batchDelete"]]),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "success",
								size: "small",
								onClick: _cache[3] || (_cache[3] = ($event) => handleBatchCheck(1))
							}, {
								default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("审核通过", -1)])]),
								_: 1
							})), [[_directive_permission, "guestbook:check"]]),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "warning",
								size: "small",
								onClick: _cache[4] || (_cache[4] = ($event) => handleBatchCheck(0))
							}, {
								default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("取消审核", -1)])]),
								_: 1
							})), [[_directive_permission, "guestbook:check"]]),
							createVNode(_component_el_button, {
								size: "small",
								onClick: clearSelection
							}, {
								default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("取消选择", -1)])]),
								_: 1
							})
						])) : createCommentVNode("v-if", true),
						createVNode(_component_el_table, {
							data: unref(tableData),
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
									label: "留言标题",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "mobile",
									label: "手机号",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "site",
									label: "来源",
									"min-width": "200"
								}),
								createVNode(_component_el_table_column, {
									prop: "ischeck",
									label: "状态",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: row.ischeck === 1 ? "success" : "warning",
										effect: "dark",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.ischeck === 1 ? "已审核" : "未审核"), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "booktime",
									label: "留言时间",
									width: "180"
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "180",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [
										createVNode(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleDetail(row)
										}, {
											default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("详情", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "success",
											size: "small",
											link: "",
											onClick: ($event) => handleReply(row)
										}, {
											default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("回复", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "guestbook:reply"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "guestbook:delete"]])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_5, [createVNode(_component_el_pagination, {
							"current-page": unref(queryForm).page,
							"onUpdate:currentPage": _cache[5] || (_cache[5] = ($event) => unref(queryForm).page = $event),
							"page-size": unref(queryForm).limit,
							"onUpdate:pageSize": _cache[6] || (_cache[6] = ($event) => unref(queryForm).limit = $event),
							total: unref(total),
							layout: "total, sizes, prev, pager, next, jumper",
							"page-sizes": [
								10,
								20,
								50
							],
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
					modelValue: detailDialogVisible.value,
					"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => detailDialogVisible.value = $event),
					title: "留言详情",
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[7] || (_cache[7] = ($event) => detailDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("关闭", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createElementVNode("div", _hoisted_6, [
						createElementVNode("div", _hoisted_7, [_cache[22] || (_cache[22] = createElementVNode("span", { class: "detail-label" }, "留言标题：", -1)), createElementVNode("span", _hoisted_8, toDisplayString(detailRow.value.title), 1)]),
						createElementVNode("div", _hoisted_9, [_cache[23] || (_cache[23] = createElementVNode("span", { class: "detail-label" }, "留言人：", -1)), createElementVNode("span", _hoisted_10, toDisplayString(detailRow.value.name), 1)]),
						createElementVNode("div", _hoisted_11, [_cache[24] || (_cache[24] = createElementVNode("span", { class: "detail-label" }, "手机号：", -1)), createElementVNode("span", _hoisted_12, toDisplayString(detailRow.value.mobile || "-"), 1)]),
						createElementVNode("div", _hoisted_13, [_cache[25] || (_cache[25] = createElementVNode("span", { class: "detail-label" }, "邮箱：", -1)), createElementVNode("span", _hoisted_14, toDisplayString(detailRow.value.email || "-"), 1)]),
						createElementVNode("div", _hoisted_15, [_cache[26] || (_cache[26] = createElementVNode("span", { class: "detail-label" }, "QQ：", -1)), createElementVNode("span", _hoisted_16, toDisplayString(detailRow.value.qq || "-"), 1)]),
						createElementVNode("div", _hoisted_17, [_cache[27] || (_cache[27] = createElementVNode("span", { class: "detail-label" }, "地址：", -1)), createElementVNode("span", _hoisted_18, toDisplayString(detailRow.value.address || "-"), 1)]),
						createElementVNode("div", _hoisted_19, [_cache[28] || (_cache[28] = createElementVNode("span", { class: "detail-label" }, "留言时间：", -1)), createElementVNode("span", _hoisted_20, toDisplayString(detailRow.value.booktime), 1)]),
						createElementVNode("div", _hoisted_21, [_cache[29] || (_cache[29] = createElementVNode("span", { class: "detail-label" }, "来源：", -1)), createElementVNode("span", _hoisted_22, toDisplayString(detailRow.value.site || "-"), 1)]),
						createElementVNode("div", _hoisted_23, [_cache[30] || (_cache[30] = createElementVNode("span", { class: "detail-label" }, "审核状态：", -1)), createElementVNode("span", _hoisted_24, [createVNode(_component_el_tag, {
							type: detailRow.value.ischeck === 1 ? "success" : "warning",
							effect: "dark",
							round: ""
						}, {
							default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.ischeck === 1 ? "已审核" : "未审核"), 1)]),
							_: 1
						}, 8, ["type"])])]),
						createElementVNode("div", _hoisted_25, [_cache[31] || (_cache[31] = createElementVNode("span", { class: "detail-label" }, "留言内容：", -1)), createElementVNode("div", _hoisted_26, toDisplayString(detailRow.value.bookmsg), 1)])
					])]),
					_: 1
				}, 8, ["modelValue"]),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => dialogVisible.value = $event),
					title: "回复留言",
					width: "500px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[10] || (_cache[10] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[35] || (_cache[35] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleSubmit
					}, {
						default: withCtx(() => [..._cache[36] || (_cache[36] = [createTextVNode("回复", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createElementVNode("div", _hoisted_27, [createElementVNode("div", _hoisted_28, [_cache[33] || (_cache[33] = createElementVNode("span", { class: "reply-label" }, "留言人：", -1)), createElementVNode("span", null, toDisplayString(currentRow.value.name), 1)]), createElementVNode("div", _hoisted_29, [_cache[34] || (_cache[34] = createElementVNode("span", { class: "reply-label" }, "留言内容：", -1)), createElementVNode("span", null, toDisplayString(currentRow.value.bookmsg), 1)])]), createVNode(_component_el_form, {
						model: form,
						ref: "formRef",
						"label-width": "80px",
						style: { "margin-top": "16px" }
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, {
							label: "回复内容",
							prop: "reply"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.reply,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.reply = $event),
								type: "textarea",
								rows: 4,
								placeholder: "请输入回复内容"
							}, null, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-3590692a"]]);
export { GuestbookList_default as default };
