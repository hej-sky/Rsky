import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import "../chunks/css-FXxytrhA.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, toDisplayString, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { a as getReportList, i as getReportDetail, n as deleteReport, t as compareReport } from "../chunks/delivery-DXHGLVKu.js";
import { useRouter } from "vue-router";
// admin/src/views/modules/governance/ReportList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "governance-report-list" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = {
	key: 0,
	class: "detail-items"
};
var _hoisted_4 = { class: "item-header" };
var _hoisted_5 = {
	key: 0,
	class: "item-evidence"
};
// admin/src/views/modules/governance/ReportList.vue
var ReportList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ReportList",
	setup(__props) {
		const router = useRouter();
		const loading = ref(false);
		const detailDialogVisible = ref(false);
		const searchForm = reactive({ overall_result: "" });
		const pagination = reactive({
			page: 1,
			pageSize: 10,
			total: 0
		});
		/** 交付检查报告（与后端 governance_reports 表对应） */
		const tableData = ref([]);
		const detailForm = ref({});
		const detailItems = ref([]);
		function getResultType(result) {
			if (result === void 0) return "info";
			return {
				0: "success",
				1: "warning",
				2: "danger"
			}[result] || "info";
		}
		function getResultLabel(result) {
			if (result === void 0) return "未知";
			return {
				0: "通过",
				1: "有条件通过",
				2: "失败"
			}[result] || "未知";
		}
		async function fetchData() {
			loading.value = true;
			try {
				const res = await getReportList({
					page: pagination.page,
					limit: pagination.pageSize,
					overall_result: searchForm.overall_result || void 0
				});
				tableData.value = res.data.list || [];
				pagination.total = res.data.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		}
		function handleSearch() {
			pagination.page = 1;
			fetchData();
		}
		function handleReset() {
			searchForm.overall_result = "";
			pagination.page = 1;
			fetchData();
		}
		function handleSizeChange() {
			fetchData();
		}
		function handleCurrentChange() {
			fetchData();
		}
		async function handleDetail(row) {
			try {
				const res = await getReportDetail(row.id);
				detailForm.value = res.data.report || {};
				detailItems.value = res.data.items || [];
				detailDialogVisible.value = true;
			} catch (error) {
				console.error(error);
			}
		}
		async function handleCompare(row) {
			try {
				const res = await compareReport(row.id);
				ElMessage.success("对比完成");
				console.log("对比结果:", res.data);
			} catch (error) {
				console.error(error);
			}
		}
		async function handleDelete(row) {
			try {
				await ElMessageBox.confirm("确定要删除该报告吗？", "提示", { type: "warning" });
				await deleteReport(row.id);
				ElMessage.success("删除成功");
				fetchData();
			} catch {}
		}
		function handleQualityGate() {
			router.push("/module/governance/quality-gate");
		}
		onMounted(() => {
			fetchData();
		});
		return (_ctx, _cache) => {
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
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_descriptions = ElDescriptions;
			const _component_el_dialog = ElDialog;
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, { class: "box-card" }, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[6] || (_cache[6] = createElementVNode("span", null, "交付检查报告", -1)), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleQualityGate,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("执行质量门禁", -1)])]),
						_: 1
					})])]),
					default: withCtx(() => [
						createVNode(_component_el_form, {
							model: searchForm,
							inline: "",
							size: "small"
						}, {
							default: withCtx(() => [createVNode(_component_el_form_item, { label: "总体结论" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: searchForm.overall_result,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => searchForm.overall_result = $event),
									placeholder: "全部",
									clearable: ""
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "通过",
											value: 0
										}),
										createVNode(_component_el_option, {
											label: "有条件通过",
											value: 1
										}),
										createVNode(_component_el_option, {
											label: "失败",
											value: 2
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}), createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: handleSearch,
									size: "small"
								}, {
									default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("查询", -1)])]),
									_: 1
								}), createVNode(_component_el_button, {
									onClick: handleReset,
									size: "small"
								}, {
									default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}, 8, ["model"]),
						withDirectives((openBlock(), createBlock(_component_el_table, {
							data: tableData.value,
							style: { "width": "100%" }
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									prop: "code",
									label: "报告编号",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "scope",
									label: "检查范围",
									width: "100"
								}),
								createVNode(_component_el_table_column, {
									prop: "check_time",
									label: "检查时间",
									width: "160"
								}),
								createVNode(_component_el_table_column, {
									prop: "overall_result",
									label: "总体结论",
									width: "100"
								}, {
									default: withCtx((scope) => [createVNode(_component_el_tag, {
										size: "small",
										type: getResultType(scope.row.overall_result)
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getResultLabel(scope.row.overall_result)), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "200",
									fixed: "right"
								}, {
									default: withCtx((scope) => [
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleDetail(scope.row)
										}, {
											default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("详情", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleCompare(scope.row),
											type: "primary"
										}, {
											default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("对比", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleDelete(scope.row),
											type: "danger"
										}, {
											default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"])), [[_directive_loading, loading.value]]),
						createVNode(_component_el_pagination, {
							currentPage: pagination.page,
							"onUpdate:currentPage": _cache[1] || (_cache[1] = ($event) => pagination.page = $event),
							"page-size": pagination.pageSize,
							"onUpdate:pageSize": _cache[2] || (_cache[2] = ($event) => pagination.pageSize = $event),
							total: pagination.total,
							layout: "total, prev, pager, next, jumper",
							onSizeChange: handleSizeChange,
							onCurrentChange: handleCurrentChange,
							style: {
								"margin-top": "20px",
								"text-align": "right"
							}
						}, null, 8, [
							"currentPage",
							"page-size",
							"total"
						])
					]),
					_: 1
				}),
				createCommentVNode(" 详情弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: detailDialogVisible.value,
					"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => detailDialogVisible.value = $event),
					title: "报告详情",
					width: "800px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, {
						size: "small",
						onClick: _cache[3] || (_cache[3] = ($event) => detailDialogVisible.value = false)
					}, {
						default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("关闭", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_descriptions, {
						column: 2,
						border: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_descriptions_item, { label: "报告编号" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailForm.value.code), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "检查范围" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailForm.value.scope), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "检查时间" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(detailForm.value.check_time), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "总体结论" }, {
								default: withCtx(() => [createVNode(_component_el_tag, { type: getResultType(detailForm.value.overall_result) }, {
									default: withCtx(() => [createTextVNode(toDisplayString(getResultLabel(detailForm.value.overall_result)), 1)]),
									_: 1
								}, 8, ["type"])]),
								_: 1
							})
						]),
						_: 1
					}), detailItems.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_3, [_cache[12] || (_cache[12] = createElementVNode("h4", null, "检查项详情", -1)), (openBlock(true), createElementBlock(Fragment, null, renderList(detailItems.value, (item) => {
						return openBlock(), createElementBlock("div", {
							key: item.id,
							class: "detail-item"
						}, [createElementVNode("div", _hoisted_4, [createElementVNode("span", null, toDisplayString(item.item_name), 1), createVNode(_component_el_tag, { type: item.result === 0 ? "success" : "danger" }, {
							default: withCtx(() => [createTextVNode(toDisplayString(item.result === 0 ? "通过" : "不通过"), 1)]),
							_: 2
						}, 1032, ["type"])]), item.evidence ? (openBlock(), createElementBlock("div", _hoisted_5, " 证据：" + toDisplayString(item.evidence), 1)) : createCommentVNode("v-if", true)]);
					}), 128))])) : createCommentVNode("v-if", true)]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-b2f0f3f3"]]);
export { ReportList_default as default };
