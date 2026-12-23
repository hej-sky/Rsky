import "../chunks/rolldown-runtime-nwr4M8im.js";
import { a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { t as ElProgress } from "../chunks/css-C0G2dcaa.js";
import "../chunks/css-FXxytrhA.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, openBlock, ref, renderList, toDisplayString, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { o as saveQualityGateReport, r as executeQualityGate } from "../chunks/delivery-DXHGLVKu.js";
import { useRouter } from "vue-router";
// admin/src/views/modules/governance/QualityGate.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "governance-quality-gate" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = {
	key: 1,
	class: "result-container"
};
var _hoisted_4 = { class: "check-items" };
var _hoisted_5 = { class: "item-header" };
var _hoisted_6 = { class: "item-name" };
var _hoisted_7 = { class: "item-details" };
var _hoisted_8 = { key: 0 };
var _hoisted_9 = { key: 1 };
var _hoisted_10 = { key: 2 };
var _hoisted_11 = { class: "actions" };
// admin/src/views/modules/governance/QualityGate.vue
var QualityGate_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "QualityGate",
	setup(__props) {
		const router = useRouter();
		/** 单个门禁检查项 */
		const executing = ref(false);
		const progress = ref(0);
		const checkResult = ref(null);
		const RESULT_TITLES = {
			0: "检查通过",
			1: "有条件通过",
			2: "检查失败"
		};
		const RESULT_TYPES = {
			0: "success",
			1: "warning",
			2: "error"
		};
		const getResultTitle = computed(() => {
			if (!checkResult.value) return "";
			return RESULT_TITLES[checkResult.value.overall_result] || "未知";
		});
		const getResultType = computed(() => {
			if (!checkResult.value) return "info";
			return RESULT_TYPES[checkResult.value.overall_result] || "info";
		});
		async function handleExecute() {
			executing.value = true;
			progress.value = 0;
			const interval = setInterval(() => {
				if (progress.value < 90) progress.value += 10;
			}, 500);
			try {
				const res = await executeQualityGate({ scope: "all" });
				progress.value = 100;
				checkResult.value = res.data;
				ElMessage.success("检查完成");
			} catch (error) {
				console.error(error);
				ElMessage.error("检查失败");
			} finally {
				clearInterval(interval);
				executing.value = false;
			}
		}
		async function handleSaveReport() {
			try {
				await saveQualityGateReport({ scope: "all" });
				ElMessage.success("报告已保存");
			} catch (error) {
				console.error(error);
				ElMessage.error("保存失败");
			}
		}
		function handleViewReports() {
			router.push("/module/governance/report/list");
		}
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_progress = ElProgress;
			const _component_el_alert = ElAlert;
			const _component_el_tag = ElTag;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, { class: "box-card" }, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[1] || (_cache[1] = createElementVNode("span", null, "质量门禁", -1)), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleExecute,
					loading: executing.value,
					size: "small"
				}, {
					default: withCtx(() => [..._cache[0] || (_cache[0] = [createTextVNode("执行检查", -1)])]),
					_: 1
				}, 8, ["loading"])])]),
				default: withCtx(() => [executing.value ? (openBlock(), createBlock(_component_el_progress, {
					key: 0,
					percentage: progress.value,
					status: "success"
				}, null, 8, ["percentage"])) : createCommentVNode("v-if", true), checkResult.value ? (openBlock(), createElementBlock("div", _hoisted_3, [
					createVNode(_component_el_alert, {
						title: getResultTitle.value,
						type: getResultType.value,
						closable: false,
						"show-icon": ""
					}, {
						default: withCtx(() => [createElementVNode("div", null, "检查时间：" + toDisplayString(checkResult.value.check_time), 1), createElementVNode("div", null, "检查范围：" + toDisplayString(checkResult.value.scope), 1)]),
						_: 1
					}, 8, ["title", "type"]),
					createCommentVNode(" 检查项 "),
					createElementVNode("div", _hoisted_4, [(openBlock(true), createElementBlock(Fragment, null, renderList(checkResult.value.results, (item, key) => {
						return openBlock(), createElementBlock("div", {
							key,
							class: "check-item"
						}, [createElementVNode("div", _hoisted_5, [createElementVNode("span", _hoisted_6, toDisplayString(item.name), 1), createVNode(_component_el_tag, { type: item.result === 0 ? "success" : "danger" }, {
							default: withCtx(() => [createTextVNode(toDisplayString(item.result === 0 ? "通过" : "不通过"), 1)]),
							_: 2
						}, 1032, ["type"])]), createElementVNode("div", _hoisted_7, [
							item.compliant !== void 0 ? (openBlock(), createElementBlock("div", _hoisted_8, " 规范符合率：" + toDisplayString(item.compliant) + "/" + toDisplayString(item.total) + " (" + toDisplayString(item.pass_rate) + "%) ", 1)) : createCommentVNode("v-if", true),
							item.high_risk_count !== void 0 ? (openBlock(), createElementBlock("div", _hoisted_9, " 高危漏洞：" + toDisplayString(item.high_risk_count) + " 个 ", 1)) : createCommentVNode("v-if", true),
							item.total_issues !== void 0 ? (openBlock(), createElementBlock("div", _hoisted_10, " 问题数量：" + toDisplayString(item.total_issues) + " 个 ", 1)) : createCommentVNode("v-if", true)
						])]);
					}), 128))]),
					createCommentVNode(" 操作按钮 "),
					createElementVNode("div", _hoisted_11, [createVNode(_component_el_button, {
						type: "success",
						onClick: handleSaveReport,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode("保存报告", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleViewReports,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode("查看历史报告", -1)])]),
						_: 1
					})])
				])) : createCommentVNode("v-if", true)]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-c33d88ae"]]);
export { QualityGate_default as default };
