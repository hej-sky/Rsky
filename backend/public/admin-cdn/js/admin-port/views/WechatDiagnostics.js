import "../chunks/rolldown-runtime-nwr4M8im.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, ref, toDisplayString, unref, withCtx } from "vue";
import { Refresh } from "@element-plus/icons-vue";
import { ElMessage } from "element-plus";
// admin/src/views/modules/wechat/WechatDiagnostics.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "diagnostic-container" };
var _hoisted_3 = {
	key: 0,
	class: "results-container"
};
var _hoisted_4 = {
	key: 0,
	class: "result-section"
};
var _hoisted_5 = {
	key: 1,
	class: "result-section"
};
var _hoisted_6 = {
	key: 0,
	class: "error-text"
};
var _hoisted_7 = {
	key: 2,
	class: "result-section"
};
var _hoisted_8 = { class: "result-section" };
// admin/src/views/modules/wechat/WechatDiagnostics.vue
var WechatDiagnostics_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatDiagnostics",
	setup(__props) {
		const loading = ref(false);
		const results = ref(null);
		const tableData = computed(() => {
			if (!results.value?.tables) return [];
			return Object.entries(results.value.tables).map(([name, data]) => ({
				name,
				exists: data.exists,
				count: data.count,
				error: data.error || ""
			}));
		});
		const allTablesExist = computed(() => {
			if (!results.value?.tables) return false;
			return Object.values(results.value.tables).every((table) => table.exists);
		});
		const fixInstructions = computed(() => {
			return `缺少以下表：${tableData.value.filter((t) => !t.exists).map((t) => t.name).join(", ")}`;
		});
		const runDiagnostics = async () => {
			loading.value = true;
			try {
				const [dbCheck, config] = await Promise.all([request.get("/wechat/check-database"), request.get("/wechat/config")]);
				results.value = {
					database: dbCheck.data?.database,
					tables: dbCheck.data?.tables,
					wechatConfig: config.data
				};
				ElMessage.success("诊断完成");
			} catch (error) {
				console.error("诊断失败:", error);
				ElMessage.error("诊断失败：" + (error.message || "请检查网络连接"));
			} finally {
				loading.value = false;
			}
		};
		onMounted(() => {
			runDiagnostics();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_divider = ElDivider;
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_descriptions = ElDescriptions;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_alert = ElAlert;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[0] || (_cache[0] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("span", { class: "card-title" }, "系统诊断工具")], -1)])]),
				default: withCtx(() => [createElementVNode("div", _hoisted_2, [createVNode(_component_el_button, {
					type: "primary",
					onClick: runDiagnostics,
					loading: loading.value
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Refresh))]),
						_: 1
					}), _cache[1] || (_cache[1] = createTextVNode(" 运行诊断 ", -1))]),
					_: 1
				}, 8, ["loading"]), results.value ? (openBlock(), createElementBlock("div", _hoisted_3, [
					createVNode(_component_el_divider, null, {
						default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode("诊断结果", -1)])]),
						_: 1
					}),
					results.value.database ? (openBlock(), createElementBlock("div", _hoisted_4, [_cache[3] || (_cache[3] = createElementVNode("h4", null, "📊 数据库状态", -1)), createVNode(_component_el_descriptions, {
						column: 2,
						border: ""
					}, {
						default: withCtx(() => [createVNode(_component_el_descriptions_item, { label: "数据库名称" }, {
							default: withCtx(() => [createTextVNode(toDisplayString(results.value.database), 1)]),
							_: 1
						})]),
						_: 1
					})])) : createCommentVNode("v-if", true),
					results.value.tables ? (openBlock(), createElementBlock("div", _hoisted_5, [_cache[4] || (_cache[4] = createElementVNode("h4", null, "📋 数据表检查", -1)), createVNode(_component_el_table, {
						data: tableData.value,
						stripe: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_table_column, {
								prop: "name",
								label: "表名",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								prop: "status",
								label: "状态",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: row.exists ? "success" : "danger",
									size: "small"
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.exists ? "存在" : "不存在"), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "count",
								label: "记录数",
								width: "100",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "error",
								label: "错误信息"
							}, {
								default: withCtx(({ row }) => [row.error ? (openBlock(), createElementBlock("span", _hoisted_6, toDisplayString(row.error), 1)) : createCommentVNode("v-if", true)]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])])) : createCommentVNode("v-if", true),
					results.value.wechatConfig ? (openBlock(), createElementBlock("div", _hoisted_7, [_cache[5] || (_cache[5] = createElementVNode("h4", null, "⚙️ 微信配置状态", -1)), createVNode(_component_el_descriptions, {
						column: 2,
						border: ""
					}, {
						default: withCtx(() => [createVNode(_component_el_descriptions_item, { label: "微信服务启用" }, {
							default: withCtx(() => [createVNode(_component_el_tag, {
								type: results.value.wechatConfig.enabled ? "success" : "info",
								size: "small"
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(results.value.wechatConfig.enabled ? "是" : "否"), 1)]),
								_: 1
							}, 8, ["type"])]),
							_: 1
						}), createVNode(_component_el_descriptions_item, { label: "AppID配置" }, {
							default: withCtx(() => [createVNode(_component_el_tag, {
								type: results.value.wechatConfig.appid ? "success" : "warning",
								size: "small"
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(results.value.wechatConfig.appid ? "已配置" : "未配置"), 1)]),
								_: 1
							}, 8, ["type"])]),
							_: 1
						})]),
						_: 1
					})])) : createCommentVNode("v-if", true),
					createElementVNode("div", _hoisted_8, [_cache[7] || (_cache[7] = createElementVNode("h4", null, "🔧 快速修复建议", -1)), !allTablesExist.value ? (openBlock(), createBlock(_component_el_alert, {
						key: 0,
						title: "缺少必要的数据库表",
						type: "warning",
						description: fixInstructions.value,
						"show-icon": "",
						closable: false
					}, {
						default: withCtx(() => [..._cache[6] || (_cache[6] = [createElementVNode("p", null, "检测到缺少微信相关的数据库表。请执行以下操作：", -1), createElementVNode("ol", null, [
							createElementVNode("li", null, "检查是否已安装微信模块"),
							createElementVNode("li", null, [createTextVNode("手动执行安装 SQL："), createElementVNode("code", null, "backend/modules/wechat/backend/sql/install.sql")]),
							createElementVNode("li", null, "或者在后台管理界面找到模块管理，重新安装微信模块")
						], -1)])]),
						_: 1
					}, 8, ["description"])) : (openBlock(), createBlock(_component_el_alert, {
						key: 1,
						title: "数据库表检查通过",
						type: "success",
						description: "所有必要的数据库表都已存在",
						"show-icon": "",
						closable: false
					}))])
				])) : createCommentVNode("v-if", true)])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-eb865fb9"]]);
export { WechatDiagnostics_default as default };
