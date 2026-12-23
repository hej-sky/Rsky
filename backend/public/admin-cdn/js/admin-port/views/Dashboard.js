import "../chunks/rolldown-runtime-nwr4M8im.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, r as useUserStore, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, normalizeClass, onMounted, openBlock, ref, renderList, resolveComponent, resolveDynamicComponent, toDisplayString, unref, withCtx } from "vue";
import { Bell, ChatDotRound, Connection, Document, Folder, Iphone, Link, MagicStick, Male, PriceTag, Setting, Tickets, User, UserFilled } from "@element-plus/icons-vue";
// admin/src/views/Dashboard.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "dashboard" };
var _hoisted_2 = { class: "welcome-banner" };
var _hoisted_3 = { class: "welcome-content" };
var _hoisted_4 = {
	class: "stat-card",
	style: { "--accent": "var(--rs-primary, #667eea)" }
};
var _hoisted_5 = { class: "stat-card-inner" };
var _hoisted_6 = { class: "stat-icon-wrap" };
var _hoisted_7 = { class: "stat-info" };
var _hoisted_8 = { class: "stat-value" };
var _hoisted_9 = { class: "stat-bg-icon" };
var _hoisted_10 = {
	class: "stat-card",
	style: { "--accent": "#43e97b" }
};
var _hoisted_11 = { class: "stat-card-inner" };
var _hoisted_12 = { class: "stat-icon-wrap" };
var _hoisted_13 = { class: "stat-info" };
var _hoisted_14 = { class: "stat-value" };
var _hoisted_15 = { class: "stat-bg-icon" };
var _hoisted_16 = {
	class: "stat-card",
	style: { "--accent": "#43a9ff" }
};
var _hoisted_17 = { class: "stat-card-inner" };
var _hoisted_18 = { class: "stat-icon-wrap" };
var _hoisted_19 = { class: "stat-info" };
var _hoisted_20 = { class: "stat-value" };
var _hoisted_21 = { class: "stat-bg-icon" };
var _hoisted_22 = {
	class: "stat-card",
	style: { "--accent": "#fee140" }
};
var _hoisted_23 = { class: "stat-card-inner" };
var _hoisted_24 = { class: "stat-icon-wrap" };
var _hoisted_25 = { class: "stat-info" };
var _hoisted_26 = { class: "stat-value" };
var _hoisted_27 = { class: "stat-bg-icon" };
var _hoisted_28 = {
	class: "stat-card",
	style: { "--accent": "#fa709a" }
};
var _hoisted_29 = { class: "stat-card-inner" };
var _hoisted_30 = { class: "stat-icon-wrap" };
var _hoisted_31 = { class: "stat-info" };
var _hoisted_32 = { class: "stat-value" };
var _hoisted_33 = { class: "stat-bg-icon" };
var _hoisted_34 = { class: "info-grid" };
var _hoisted_35 = { class: "info-item" };
var _hoisted_36 = { class: "info-value" };
var _hoisted_37 = { class: "info-item" };
var _hoisted_38 = { class: "info-value" };
var _hoisted_39 = { class: "quick-links" };
var _hoisted_40 = { class: "card-header" };
var _hoisted_41 = { class: "module-icon" };
var _hoisted_42 = { class: "module-info" };
var _hoisted_43 = { class: "module-name" };
var _hoisted_44 = { class: "module-count" };
// admin/src/views/Dashboard.vue
var Dashboard_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "Dashboard",
	setup(__props) {
		const userStore = useUserStore();
		const stats = ref({
			adminCount: 0,
			userCount: 0
		});
		const moduleStats = ref({});
		const gutterSize = computed(() => window.innerWidth < 768 ? 12 : 20);
		const installedModulesCount = computed(() => {
			return Object.values(moduleStats.value).filter((m) => m.installed).length;
		});
		const totalModulesCount = computed(() => {
			return Object.keys(moduleStats.value).length;
		});
		const loadStats = async () => {
			try {
				const res = await request.get("/dashboard/stats");
				if (res.code === 0 || res.code === 200) {
					const data = res.data || {};
					stats.value = {
						adminCount: data.adminCount || 0,
						userCount: data.userCount || 0
					};
					const modulesData = data.modules || {};
					moduleStats.value = typeof modulesData === "object" && !Array.isArray(modulesData) ? modulesData : {};
				}
			} catch (error) {
				console.error("Dashboard.vue - 加载统计数据失败:", error);
			}
		};
		const getModuleIcon = (moduleCode) => {
			const iconMap = {
				content: Document,
				page: Tickets,
				category: Folder,
				guestbook: ChatDotRound,
				advert: Bell,
				friendlink: Link,
				tag: PriceTag,
				wechat: Male,
				customapi: Connection,
				codegen: MagicStick,
				miniapp: Iphone,
				default: Document
			};
			return iconMap[moduleCode] || iconMap.default;
		};
		onMounted(() => {
			loadStats();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_card = ElCard;
			const _component_router_link = resolveComponent("router-link");
			const _component_el_button = ElButton;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createCommentVNode(" 欢迎横幅 "),
				createElementVNode("div", _hoisted_2, [
					createElementVNode("div", _hoisted_3, [createElementVNode("h2", null, "欢迎回来，" + toDisplayString(unref(userStore).userInfo?.username || "管理员"), 1), _cache[1] || (_cache[1] = createElementVNode("p", null, "RskyCMS 内容管理系统，祝您工作愉快！", -1))]),
					createCommentVNode(" 欢迎横幅装饰圆圈 "),
					_cache[2] || (_cache[2] = createElementVNode("div", { class: "welcome-decoration" }, [
						createElementVNode("div", { class: "deco-circle c1" }),
						createElementVNode("div", { class: "deco-circle c2" }),
						createElementVNode("div", { class: "deco-circle c3" })
					], -1))
				]),
				createCommentVNode(" 统计卡片行 "),
				createVNode(_component_el_row, {
					gutter: gutterSize.value,
					class: "stat-row"
				}, {
					default: withCtx(() => [
						createCommentVNode(" 管理员数量卡片 "),
						createVNode(_component_el_col, {
							xs: 12,
							sm: 12,
							md: 6
						}, {
							default: withCtx(() => [createElementVNode("div", _hoisted_4, [createElementVNode("div", _hoisted_5, [createElementVNode("div", _hoisted_6, [createVNode(_component_el_icon, { size: 28 }, {
								default: withCtx(() => [createVNode(unref(User))]),
								_: 1
							})]), createElementVNode("div", _hoisted_7, [createElementVNode("div", _hoisted_8, toDisplayString(stats.value.adminCount || 0), 1), _cache[3] || (_cache[3] = createElementVNode("div", { class: "stat-label" }, "管理员", -1))])]), createElementVNode("div", _hoisted_9, [createVNode(_component_el_icon, { size: 60 }, {
								default: withCtx(() => [createVNode(unref(User))]),
								_: 1
							})])])]),
							_: 1
						}),
						createCommentVNode(" 用户数量卡片 "),
						createVNode(_component_el_col, {
							xs: 12,
							sm: 12,
							md: 6
						}, {
							default: withCtx(() => [createElementVNode("div", _hoisted_10, [createElementVNode("div", _hoisted_11, [createElementVNode("div", _hoisted_12, [createVNode(_component_el_icon, { size: 28 }, {
								default: withCtx(() => [createVNode(unref(UserFilled))]),
								_: 1
							})]), createElementVNode("div", _hoisted_13, [createElementVNode("div", _hoisted_14, toDisplayString(stats.value.userCount || 0), 1), _cache[4] || (_cache[4] = createElementVNode("div", { class: "stat-label" }, "用户", -1))])]), createElementVNode("div", _hoisted_15, [createVNode(_component_el_icon, { size: 60 }, {
								default: withCtx(() => [createVNode(unref(UserFilled))]),
								_: 1
							})])])]),
							_: 1
						}),
						createCommentVNode(" 内容模块卡片（条件显示） "),
						moduleStats.value.content && moduleStats.value.content.installed ? (openBlock(), createBlock(_component_el_col, {
							key: 0,
							xs: 12,
							sm: 12,
							md: 6
						}, {
							default: withCtx(() => [createElementVNode("div", _hoisted_16, [createElementVNode("div", _hoisted_17, [createElementVNode("div", _hoisted_18, [createVNode(_component_el_icon, { size: 28 }, {
								default: withCtx(() => [createVNode(unref(Document))]),
								_: 1
							})]), createElementVNode("div", _hoisted_19, [createElementVNode("div", _hoisted_20, toDisplayString(moduleStats.value.content?.count || 0), 1), _cache[5] || (_cache[5] = createElementVNode("div", { class: "stat-label" }, "内容", -1))])]), createElementVNode("div", _hoisted_21, [createVNode(_component_el_icon, { size: 60 }, {
								default: withCtx(() => [createVNode(unref(Document))]),
								_: 1
							})])])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createCommentVNode(" 单页模块卡片（条件显示） "),
						moduleStats.value.page && moduleStats.value.page.installed ? (openBlock(), createBlock(_component_el_col, {
							key: 1,
							xs: 12,
							sm: 12,
							md: 6
						}, {
							default: withCtx(() => [createElementVNode("div", _hoisted_22, [createElementVNode("div", _hoisted_23, [createElementVNode("div", _hoisted_24, [createVNode(_component_el_icon, { size: 28 }, {
								default: withCtx(() => [createVNode(unref(Tickets))]),
								_: 1
							})]), createElementVNode("div", _hoisted_25, [createElementVNode("div", _hoisted_26, toDisplayString(moduleStats.value.page?.count || 0), 1), _cache[6] || (_cache[6] = createElementVNode("div", { class: "stat-label" }, "单页", -1))])]), createElementVNode("div", _hoisted_27, [createVNode(_component_el_icon, { size: 60 }, {
								default: withCtx(() => [createVNode(unref(Tickets))]),
								_: 1
							})])])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createCommentVNode(" 留言模块卡片（条件显示） "),
						moduleStats.value.guestbook && moduleStats.value.guestbook.installed ? (openBlock(), createBlock(_component_el_col, {
							key: 2,
							xs: 12,
							sm: 12,
							md: 6
						}, {
							default: withCtx(() => [createElementVNode("div", _hoisted_28, [createElementVNode("div", _hoisted_29, [createElementVNode("div", _hoisted_30, [createVNode(_component_el_icon, { size: 28 }, {
								default: withCtx(() => [createVNode(unref(ChatDotRound))]),
								_: 1
							})]), createElementVNode("div", _hoisted_31, [createElementVNode("div", _hoisted_32, toDisplayString(moduleStats.value.guestbook?.count || 0), 1), _cache[7] || (_cache[7] = createElementVNode("div", { class: "stat-label" }, "留言", -1))])]), createElementVNode("div", _hoisted_33, [createVNode(_component_el_icon, { size: 60 }, {
								default: withCtx(() => [createVNode(unref(ChatDotRound))]),
								_: 1
							})])])]),
							_: 1
						})) : createCommentVNode("v-if", true)
					]),
					_: 1
				}, 8, ["gutter"]),
				createCommentVNode(" 系统信息 + 快捷操作行 "),
				createVNode(_component_el_row, {
					gutter: gutterSize.value,
					style: { "margin-top": "20px" }
				}, {
					default: withCtx(() => [
						createCommentVNode(" 系统信息卡片 "),
						createVNode(_component_el_col, {
							xs: 24,
							md: 16
						}, {
							default: withCtx(() => [createVNode(_component_el_card, { class: "info-card" }, {
								header: withCtx(() => [..._cache[8] || (_cache[8] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("span", { class: "card-title" }, "系统信息")], -1)])]),
								default: withCtx(() => [createElementVNode("div", _hoisted_34, [
									_cache[11] || (_cache[11] = createElementVNode("div", { class: "info-item" }, [createElementVNode("span", { class: "info-label" }, "系统版本"), createElementVNode("span", { class: "info-value" }, "RskyCMS v1.0.0")], -1)),
									_cache[12] || (_cache[12] = createElementVNode("div", { class: "info-item" }, [createElementVNode("span", { class: "info-label" }, "前端框架"), createElementVNode("span", { class: "info-value" }, "Vue 3 + Element Plus")], -1)),
									_cache[13] || (_cache[13] = createElementVNode("div", { class: "info-item" }, [createElementVNode("span", { class: "info-label" }, "后端框架"), createElementVNode("span", { class: "info-value" }, "ThinkPHP 8")], -1)),
									_cache[14] || (_cache[14] = createElementVNode("div", { class: "info-item" }, [createElementVNode("span", { class: "info-label" }, "服务器环境"), createElementVNode("span", { class: "info-value" }, "PHP 8.x")], -1)),
									createElementVNode("div", _hoisted_35, [_cache[9] || (_cache[9] = createElementVNode("span", { class: "info-label" }, "已安装模块", -1)), createElementVNode("span", _hoisted_36, toDisplayString(installedModulesCount.value) + " 个", 1)]),
									createElementVNode("div", _hoisted_37, [_cache[10] || (_cache[10] = createElementVNode("span", { class: "info-label" }, "模块总数", -1)), createElementVNode("span", _hoisted_38, toDisplayString(totalModulesCount.value) + " 个", 1)])
								])]),
								_: 1
							})]),
							_: 1
						}),
						createCommentVNode(" 快捷操作卡片 "),
						createVNode(_component_el_col, {
							xs: 24,
							md: 8
						}, {
							default: withCtx(() => [createVNode(_component_el_card, { class: "info-card quick-card" }, {
								header: withCtx(() => [..._cache[15] || (_cache[15] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("span", { class: "card-title" }, "快捷操作")], -1)])]),
								default: withCtx(() => [createElementVNode("div", _hoisted_39, [
									moduleStats.value.content && moduleStats.value.content.installed ? (openBlock(), createBlock(_component_router_link, {
										key: 0,
										to: "/module/content/list",
										class: "quick-link-item"
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, { size: 20 }, {
											default: withCtx(() => [createVNode(unref(Document))]),
											_: 1
										}), _cache[16] || (_cache[16] = createElementVNode("span", null, "内容管理", -1))]),
										_: 1
									})) : createCommentVNode("v-if", true),
									moduleStats.value.category && moduleStats.value.category.installed ? (openBlock(), createBlock(_component_router_link, {
										key: 1,
										to: "/module/content/category/list",
										class: "quick-link-item"
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, { size: 20 }, {
											default: withCtx(() => [createVNode(unref(Folder))]),
											_: 1
										}), _cache[17] || (_cache[17] = createElementVNode("span", null, "分类管理", -1))]),
										_: 1
									})) : createCommentVNode("v-if", true),
									moduleStats.value.page && moduleStats.value.page.installed ? (openBlock(), createBlock(_component_router_link, {
										key: 2,
										to: "/module/page/list",
										class: "quick-link-item"
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, { size: 20 }, {
											default: withCtx(() => [createVNode(unref(Tickets))]),
											_: 1
										}), _cache[18] || (_cache[18] = createElementVNode("span", null, "单页面", -1))]),
										_: 1
									})) : createCommentVNode("v-if", true),
									moduleStats.value.guestbook && moduleStats.value.guestbook.installed ? (openBlock(), createBlock(_component_router_link, {
										key: 3,
										to: "/module/guestbook/list",
										class: "quick-link-item"
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, { size: 20 }, {
											default: withCtx(() => [createVNode(unref(ChatDotRound))]),
											_: 1
										}), _cache[19] || (_cache[19] = createElementVNode("span", null, "留言管理", -1))]),
										_: 1
									})) : createCommentVNode("v-if", true),
									createVNode(_component_router_link, {
										to: "/config/list",
										class: "quick-link-item"
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, { size: 20 }, {
											default: withCtx(() => [createVNode(unref(Setting))]),
											_: 1
										}), _cache[20] || (_cache[20] = createElementVNode("span", null, "系统配置", -1))]),
										_: 1
									})
								])]),
								_: 1
							})]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["gutter"]),
				createCommentVNode(" 插件数据统计行（有已安装模块时显示） "),
				installedModulesCount.value > 0 ? (openBlock(), createBlock(_component_el_row, {
					key: 0,
					gutter: gutterSize.value,
					style: { "margin-top": "20px" }
				}, {
					default: withCtx(() => [createVNode(_component_el_col, { span: 24 }, {
						default: withCtx(() => [createVNode(_component_el_card, { class: "info-card" }, {
							header: withCtx(() => [createElementVNode("div", _hoisted_40, [_cache[22] || (_cache[22] = createElementVNode("span", { class: "card-title" }, "插件数据统计", -1)), createVNode(_component_el_button, {
								type: "primary",
								link: "",
								onClick: _cache[0] || (_cache[0] = ($event) => _ctx.$router.push("/module/list"))
							}, {
								default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("管理模块", -1)])]),
								_: 1
							})])]),
							default: withCtx(() => [createVNode(_component_el_row, { gutter: 16 }, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(moduleStats.value, (stat, key) => {
									return openBlock(), createElementBlock(Fragment, { key }, [stat && stat.installed ? (openBlock(), createBlock(_component_el_col, {
										key: 0,
										xs: 12,
										sm: 8,
										md: 6
									}, {
										default: withCtx(() => [createElementVNode("div", { class: normalizeClass(["module-stat-card", "module-" + key]) }, [createElementVNode("div", _hoisted_41, [createVNode(_component_el_icon, { size: 32 }, {
											default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(getModuleIcon(key))))]),
											_: 2
										}, 1024)]), createElementVNode("div", _hoisted_42, [createElementVNode("div", _hoisted_43, toDisplayString(stat.name), 1), createElementVNode("div", _hoisted_44, toDisplayString(stat.count || 0) + " 条", 1)])], 2)]),
										_: 2
									}, 1024)) : createCommentVNode("v-if", true)], 64);
								}), 128))]),
								_: 1
							})]),
							_: 1
						})]),
						_: 1
					})]),
					_: 1
				}, 8, ["gutter"])) : createCommentVNode("v-if", true)
			]);
		};
	}
}), [["__scopeId", "data-v-866dc082"]]);
export { Dashboard_default as default };
