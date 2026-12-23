import "../chunks/rolldown-runtime-nwr4M8im.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { t as ElProgress } from "../chunks/css-C0G2dcaa.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, openBlock, ref, toDisplayString, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
// admin/src/api/governance/analysis.ts
/**
* 规范分析 API
*/
/**
* 执行规范分析
*/
function analyzeStandards(data) {
	return request({
		url: "/governance/standards/analyze",
		method: "post",
		data
	});
}
/**
* 获取差距清单
*/
function getGaps(params) {
	return request({
		url: "/governance/standards/gaps",
		method: "get",
		params
	});
}
/**
* 同步技能文件
*/
function syncSkills(data) {
	return request({
		url: "/governance/standards/sync-skills",
		method: "post",
		data
	});
}
/**
* 校验文档
*/
function validateDocs() {
	return request({
		url: "/governance/standards/validate-docs",
		method: "post"
	});
}
// admin/src/views/modules/governance/components/GapTable.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$1 = { class: "gap-table" };
// admin/src/views/modules/governance/components/GapTable.vue
var GapTable_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "GapTable",
	props: { gaps: { default: () => [] } },
	setup(__props) {
		const loading = ref(false);
		function handleMarkProcessed(_row) {
			ElMessage.success("已标记为已处理");
		}
		return (_ctx, _cache) => {
			const _component_el_table_column = ElTableColumn;
			const _component_el_button = ElButton;
			const _component_el_table = ElTable;
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1$1, [withDirectives((openBlock(), createBlock(_component_el_table, {
				data: __props.gaps,
				style: { "width": "100%" }
			}, {
				default: withCtx(() => [
					createVNode(_component_el_table_column, {
						prop: "description",
						label: "差距描述",
						"show-overflow-tooltip": ""
					}),
					createVNode(_component_el_table_column, {
						prop: "location",
						label: "代码位置",
						width: "200"
					}),
					createVNode(_component_el_table_column, {
						prop: "evidence",
						label: "证据",
						width: "300",
						"show-overflow-tooltip": ""
					}),
					createVNode(_component_el_table_column, {
						prop: "related_standard",
						label: "相关规范",
						width: "120"
					}),
					createVNode(_component_el_table_column, {
						prop: "create_time",
						label: "发现时间",
						width: "160"
					}),
					createVNode(_component_el_table_column, {
						label: "操作",
						width: "120"
					}, {
						default: withCtx((scope) => [createVNode(_component_el_button, {
							size: "small",
							onClick: ($event) => handleMarkProcessed(scope.row)
						}, {
							default: withCtx(() => [..._cache[0] || (_cache[0] = [createTextVNode("标记处理", -1)])]),
							_: 1
						}, 8, ["onClick"])]),
						_: 1
					})
				]),
				_: 1
			}, 8, ["data"])), [[_directive_loading, loading.value]])]);
		};
	}
}), [["__scopeId", "data-v-16274617"]]);
// admin/src/views/modules/governance/AnalysisPage.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "governance-analysis" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = {
	key: 1,
	class: "analysis-result"
};
// admin/src/views/modules/governance/AnalysisPage.vue
var AnalysisPage_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "AnalysisPage",
	setup(__props) {
		const analyzing = ref(false);
		const progress = ref(0);
		const analysisResult = ref(null);
		const activeTab = ref("existing_conventions");
		const gaps = ref([]);
		/**
		* 按差距类型过滤
		*
		* 注意：这里必须是普通函数，模板里是 filteredGaps(0) 调用；
		* 之前写成 computed 返回数组，模板再当函数调用会直接抛 TypeError 导致页面白屏。
		*/
		function filteredGaps(type) {
			return gaps.value.filter((gap) => gap.type === type);
		}
		async function handleAnalyze() {
			analyzing.value = true;
			progress.value = 0;
			const interval = setInterval(() => {
				if (progress.value < 90) progress.value += 10;
			}, 500);
			try {
				const res = await analyzeStandards({
					scope: "all",
					incremental: false
				});
				progress.value = 100;
				analysisResult.value = res.data;
				const gapsRes = await getGaps({ analysis_id: res.data?.analysis_id });
				gaps.value = gapsRes.data?.items || [];
				ElMessage.success("分析完成");
			} catch (error) {
				console.error(error);
				ElMessage.error("分析失败");
			} finally {
				clearInterval(interval);
				analyzing.value = false;
			}
		}
		async function handleSyncSkills() {
			try {
				await ElMessageBox.confirm("确定要同步技能文件吗？", "提示", { type: "warning" });
				await syncSkills({ dry_run: false });
				ElMessage.success("同步完成");
			} catch {}
		}
		async function handleValidateDocs() {
			try {
				await validateDocs();
				ElMessage.success("校验完成");
			} catch (error) {
				console.error(error);
				ElMessage.error("校验失败");
			}
		}
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_progress = ElProgress;
			const _component_el_alert = ElAlert;
			const _component_el_tab_pane = ElTabPane;
			const _component_el_tabs = ElTabs;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, { class: "box-card" }, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[4] || (_cache[4] = createElementVNode("span", null, "规范分析", -1)), createElementVNode("div", null, [
					createVNode(_component_el_button, {
						type: "primary",
						onClick: handleAnalyze,
						loading: analyzing.value,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[1] || (_cache[1] = [createTextVNode("开始分析", -1)])]),
						_: 1
					}, 8, ["loading"]),
					createVNode(_component_el_button, {
						type: "success",
						onClick: handleSyncSkills,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode("同步技能文件", -1)])]),
						_: 1
					}),
					createVNode(_component_el_button, {
						type: "warning",
						onClick: handleValidateDocs,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode("校验文档", -1)])]),
						_: 1
					})
				])])]),
				default: withCtx(() => [
					analyzing.value ? (openBlock(), createBlock(_component_el_progress, {
						key: 0,
						percentage: progress.value,
						status: "success"
					}, null, 8, ["percentage"])) : createCommentVNode("v-if", true),
					analysisResult.value ? (openBlock(), createElementBlock("div", _hoisted_3, [createVNode(_component_el_alert, {
						title: "分析完成",
						type: "success",
						closable: false,
						"show-icon": ""
					}, {
						default: withCtx(() => [
							createElementVNode("div", null, "分析批次：" + toDisplayString(analysisResult.value.analysis_id), 1),
							createElementVNode("div", null, "分析范围：" + toDisplayString(analysisResult.value.scope), 1),
							createElementVNode("div", null, "发现差距：" + toDisplayString(analysisResult.value.total_gaps) + " 项", 1),
							createElementVNode("div", null, "耗时：" + toDisplayString(analysisResult.value.duration) + " 秒", 1)
						]),
						_: 1
					})])) : createCommentVNode("v-if", true),
					createVNode(_component_el_tabs, {
						modelValue: activeTab.value,
						"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => activeTab.value = $event),
						type: "border-card"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_tab_pane, {
								label: "现有惯例",
								name: "existing_conventions"
							}, {
								default: withCtx(() => [createVNode(GapTable_default, { gaps: filteredGaps(0) }, null, 8, ["gaps"])]),
								_: 1
							}),
							createVNode(_component_el_tab_pane, {
								label: "现有成文",
								name: "existing_documents"
							}, {
								default: withCtx(() => [createVNode(GapTable_default, { gaps: filteredGaps(1) }, null, 8, ["gaps"])]),
								_: 1
							}),
							createVNode(_component_el_tab_pane, {
								label: "缺失项",
								name: "missing_items"
							}, {
								default: withCtx(() => [createVNode(GapTable_default, { gaps: filteredGaps(2) }, null, 8, ["gaps"])]),
								_: 1
							}),
							createVNode(_component_el_tab_pane, {
								label: "冲突项",
								name: "conflicts"
							}, {
								default: withCtx(() => [createVNode(GapTable_default, { gaps: filteredGaps(3) }, null, 8, ["gaps"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["modelValue"])
				]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-220e6a5b"]]);
export { AnalysisPage_default as default };
