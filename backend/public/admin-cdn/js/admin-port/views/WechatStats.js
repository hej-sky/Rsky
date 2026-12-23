import { r as __toESM } from "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as require_dayjs_min, t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { createBlock, createCommentVNode, createElementBlock, createTextVNode, createVNode, defineComponent, openBlock, ref, toDisplayString, withCtx, withDirectives } from "vue";
import { ElMessage } from "element-plus";
import { t as wechatApi } from "../chunks/wechat-BtXDzntT.js";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatStats.vue?vue&type=script&setup=true&lang.ts
var import_dayjs_min = /* @__PURE__ */ __toESM(require_dayjs_min(), 1);
var _hoisted_1 = { class: "wechat-stats-container" };
// admin/src/views/modules/wechat/WechatStats.vue
var WechatStats_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatStats",
	setup(__props) {
		/**
		* 微信数据统计页面
		*/
		const { requireWechatApi } = useWechatConfig();
		const dateRange = ref(null);
		const dateShortcuts = [{
			text: "最近7天",
			value: () => [(0, import_dayjs_min.default)().subtract(7, "day").format("YYYY-MM-DD"), (0, import_dayjs_min.default)().subtract(1, "day").format("YYYY-MM-DD")]
		}, {
			text: "最近14天",
			value: () => [(0, import_dayjs_min.default)().subtract(14, "day").format("YYYY-MM-DD"), (0, import_dayjs_min.default)().subtract(1, "day").format("YYYY-MM-DD")]
		}];
		/** 格式化微信返回的发布时间戳（秒） */
		const formatPublishTime = (ts) => {
			if (!ts) return "-";
			const num = Number(ts);
			if (Number.isNaN(num) || num <= 0) return "-";
			return (0, import_dayjs_min.default)(num * 1e3).format("YYYY-MM-DD HH:mm");
		};
		const activeTab = ref("userSummary");
		const loading = ref(false);
		const statsData = ref([]);
		const defaultDates = () => [(0, import_dayjs_min.default)().subtract(7, "day").format("YYYY-MM-DD"), (0, import_dayjs_min.default)().subtract(1, "day").format("YYYY-MM-DD")];
		/** 查询统计数据 */
		const queryStats = async () => {
			const [begin_date, end_date] = dateRange.value || defaultDates();
			(0, import_dayjs_min.default)().format("YYYY-MM-DD");
			if (end_date > (0, import_dayjs_min.default)().subtract(1, "day").format("YYYY-MM-DD")) {
				ElMessage.warning("微信统计数据的结束日期不能超过昨天");
				return;
			}
			if ((0, import_dayjs_min.default)(end_date).diff((0, import_dayjs_min.default)(begin_date), "day") > 7) {
				ElMessage.warning("微信统计数据的时间范围不能超过7天");
				return;
			}
			requireWechatApi(async () => {
				loading.value = true;
				try {
					const params = {
						begin_date,
						end_date
					};
					let res;
					switch (activeTab.value) {
						case "userSummary":
							res = await wechatApi.stats.getUserSummary(params);
							break;
						case "userCumulate":
							res = await wechatApi.stats.getUserCumulate(params);
							break;
						case "articleSummary":
							res = await wechatApi.stats.getArticleSummary(params);
							break;
						case "upstreamMsg":
							res = await wechatApi.stats.getUpstreamMsg(params);
							break;
						case "interfaceSummary":
							res = await wechatApi.stats.getInterfaceSummary(params);
							break;
						case "shareSummary":
							res = await wechatApi.stats.getShareSummary(params);
							break;
						default: res = { data: [] };
					}
					statsData.value = res.data?.list || res.data || [];
				} catch (error) {
					const msg = error?.message || "查询失败";
					if (/quota|daily.*limit|reach.*max/i.test(msg)) ElMessage.warning("今日微信接口调用次数已达上限，请明天再试或联系公众号管理员调整配额");
					else ElMessage.error(msg);
				} finally {
					loading.value = false;
				}
			});
		};
		dateRange.value = defaultDates();
		queryStats();
		return (_ctx, _cache) => {
			const _component_el_date_picker = ElDatePicker;
			const _component_el_button = ElButton;
			const _component_el_card = ElCard;
			const _component_el_table_column = ElTableColumn;
			const _component_el_table = ElTable;
			const _component_el_tab_pane = ElTabPane;
			const _component_el_tabs = ElTabs;
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createCommentVNode(" 顶部操作栏 "),
				createVNode(_component_el_card, { class: "mb-4" }, {
					default: withCtx(() => [createVNode(_component_el_date_picker, {
						modelValue: dateRange.value,
						"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => dateRange.value = $event),
						type: "daterange",
						"range-separator": "至",
						"start-placeholder": "开始日期",
						"end-placeholder": "结束日期",
						format: "YYYY-MM-DD",
						"value-format": "YYYY-MM-DD",
						shortcuts: dateShortcuts
					}, null, 8, ["modelValue"]), createVNode(_component_el_button, {
						type: "primary",
						class: "ml-2",
						onClick: queryStats,
						loading: loading.value
					}, {
						default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode("查询", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					_: 1
				}),
				createCommentVNode(" 统计Tab "),
				createVNode(_component_el_card, null, {
					default: withCtx(() => [createVNode(_component_el_tabs, {
						modelValue: activeTab.value,
						"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => activeTab.value = $event),
						onTabChange: queryStats
					}, {
						default: withCtx(() => [
							createCommentVNode(" 用户增长 "),
							createVNode(_component_el_tab_pane, {
								label: "用户增长",
								name: "userSummary"
							}, {
								default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
									data: statsData.value,
									stripe: "",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_table_column, {
											prop: "ref_date",
											label: "日期",
											"min-width": "160"
										}),
										createVNode(_component_el_table_column, {
											prop: "new_user",
											label: "新增关注",
											"min-width": "160"
										}),
										createVNode(_component_el_table_column, {
											prop: "cancel_user",
											label: "取消关注",
											"min-width": "160"
										}),
										createVNode(_component_el_table_column, {
											prop: "net_increase",
											label: "净增",
											"min-width": "120"
										})
									]),
									_: 1
								}, 8, ["data"])), [[_directive_loading, loading.value]])]),
								_: 1
							}),
							createCommentVNode(" 用户累积 "),
							createVNode(_component_el_tab_pane, {
								label: "用户累积",
								name: "userCumulate"
							}, {
								default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
									data: statsData.value,
									stripe: "",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [createVNode(_component_el_table_column, {
										prop: "ref_date",
										label: "日期",
										"min-width": "200"
									}), createVNode(_component_el_table_column, {
										prop: "cumulate_user",
										label: "累积用户",
										"min-width": "200"
									})]),
									_: 1
								}, 8, ["data"])), [[_directive_loading, loading.value]])]),
								_: 1
							}),
							createCommentVNode(" 图文统计 "),
							createVNode(_component_el_tab_pane, {
								label: "图文统计",
								name: "articleSummary"
							}, {
								default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
									data: statsData.value,
									stripe: "",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_table_column, {
											prop: "title",
											label: "文章标题",
											"min-width": "220",
											"show-overflow-tooltip": ""
										}),
										createVNode(_component_el_table_column, {
											label: "发布时间",
											"min-width": "170"
										}, {
											default: withCtx(({ row }) => [createTextVNode(toDisplayString(formatPublishTime(row.publish_time)), 1)]),
											_: 1
										}),
										createVNode(_component_el_table_column, {
											prop: "read_count",
											label: "阅读次数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "read_user_count",
											label: "阅读人数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "share_count",
											label: "分享次数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "share_user_count",
											label: "分享人数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "favorite_count",
											label: "收藏次数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "comment_count",
											label: "评论次数",
											"min-width": "100"
										})
									]),
									_: 1
								}, 8, ["data"])), [[_directive_loading, loading.value]])]),
								_: 1
							}),
							createCommentVNode(" 消息概况 "),
							createVNode(_component_el_tab_pane, {
								label: "消息概况",
								name: "upstreamMsg"
							}, {
								default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
									data: statsData.value,
									stripe: "",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_table_column, {
											prop: "ref_date",
											label: "日期",
											"min-width": "200"
										}),
										createVNode(_component_el_table_column, {
											prop: "message_count",
											label: "消息人数",
											"min-width": "200"
										}),
										createVNode(_component_el_table_column, {
											prop: "message_total",
											label: "消息条数",
											"min-width": "200"
										})
									]),
									_: 1
								}, 8, ["data"])), [[_directive_loading, loading.value]])]),
								_: 1
							}),
							createCommentVNode(" 接口分析 "),
							createVNode(_component_el_tab_pane, {
								label: "接口分析",
								name: "interfaceSummary"
							}, {
								default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
									data: statsData.value,
									stripe: "",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_table_column, {
											prop: "ref_date",
											label: "日期",
											"min-width": "160"
										}),
										createVNode(_component_el_table_column, {
											prop: "callback_count",
											label: "调用次数",
											"min-width": "120"
										}),
										createVNode(_component_el_table_column, {
											prop: "fail_count",
											label: "失败次数",
											"min-width": "120"
										}),
										createVNode(_component_el_table_column, {
											prop: "total_time_cost",
											label: "总耗时(ms)",
											"min-width": "140"
										}),
										createVNode(_component_el_table_column, {
											prop: "max_time_cost",
											label: "最大耗时(ms)",
											"min-width": "140"
										})
									]),
									_: 1
								}, 8, ["data"])), [[_directive_loading, loading.value]])]),
								_: 1
							}),
							createCommentVNode(" 分享统计 "),
							createVNode(_component_el_tab_pane, {
								label: "分享统计",
								name: "shareSummary"
							}, {
								default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
									data: statsData.value,
									stripe: "",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_table_column, {
											prop: "title",
											label: "文章标题",
											"min-width": "220",
											"show-overflow-tooltip": ""
										}),
										createVNode(_component_el_table_column, {
											label: "发布时间",
											"min-width": "170"
										}, {
											default: withCtx(({ row }) => [createTextVNode(toDisplayString(formatPublishTime(row.publish_time)), 1)]),
											_: 1
										}),
										createVNode(_component_el_table_column, {
											prop: "share_user_count",
											label: "分享人数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "share_count",
											label: "分享次数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "read_user_count",
											label: "阅读人数",
											"min-width": "100"
										}),
										createVNode(_component_el_table_column, {
											prop: "read_count",
											label: "阅读次数",
											"min-width": "100"
										})
									]),
									_: 1
								}, 8, ["data"])), [[_directive_loading, loading.value]])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["modelValue"])]),
					_: 1
				})
			]);
		};
	}
}), [["__scopeId", "data-v-6b1add52"]]);
export { WechatStats_default as default };
