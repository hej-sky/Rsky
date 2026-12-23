import "../chunks/rolldown-runtime-nwr4M8im.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import { t as ElEmpty } from "../chunks/css-txG5awG-.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, ref, renderList, resolveDirective, resolveDynamicComponent, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Cellphone, Connection, DataAnalysis, Document, Folder, Goods, Grid, Guide, House, Link, MagicStick, Monitor, Promotion, Refresh, Setting, ShoppingCart, Tickets, User, UserFilled } from "@element-plus/icons-vue";
// admin/src/utils/menuIcons.ts
/**
* 菜单图标注册表
*
* 背景：后台菜单的图标名来自数据库（menu.icon），需要运行时动态解析。
* 早期实现使用 `import * as ElementPlusIconsVue from '@element-plus/icons-vue'`
* 全量引入图标库（约 320KB 源码，打包后占据首屏 JS 的大头）。
*
* 这里改为「白名单」：只引入菜单/模块实际会配置到的图标，
* 未命中时回退 Document。新增菜单图标时在下方补充即可。
*/
/**
* 兼容别名：历史菜单里存在非 Element Plus 标准图标名，映射到语义相近的图标
* - Ad         -> Promotion（推广/广告）
* - Navigation -> Guide（导航/引导）
*/
var iconAliases = {
	Ad: "Promotion",
	Navigation: "Guide"
};
/**
* 菜单图标白名单
*
* key 与数据库 menu.icon / module.json icon 字段的取值保持一致。
*/
var menuIconMap = {
	Cellphone,
	Connection,
	DataAnalysis,
	Document,
	Goods,
	Grid,
	Guide,
	House,
	Link,
	MagicStick,
	Promotion,
	Setting,
	ShoppingCart,
	Tickets,
	User,
	UserFilled
};
/** 默认图标（菜单未配置或配置了未登记的图标名时使用） */
var DEFAULT_MENU_ICON = Document;
var iconCache = /* @__PURE__ */ new Map();
/**
* 根据图标名解析图标组件
*
* @param name 图标名（如 "Setting"）
* @returns 图标组件；未命中时返回 Document
*/
function resolveMenuIcon(name) {
	if (!name) return DEFAULT_MENU_ICON;
	const cached = iconCache.get(name);
	if (cached) return cached;
	const icon = menuIconMap[iconAliases[name] || name] || DEFAULT_MENU_ICON;
	iconCache.set(name, icon);
	return icon;
}
// admin/src/views/ModuleList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "module-header" };
var _hoisted_4 = { class: "module-name" };
var _hoisted_5 = { class: "module-desc" };
var _hoisted_6 = { class: "module-meta" };
var _hoisted_7 = { class: "module-actions" };
var _hoisted_8 = { class: "module-header" };
var _hoisted_9 = { class: "module-name" };
var _hoisted_10 = { class: "module-desc" };
var _hoisted_11 = { class: "module-meta" };
var _hoisted_12 = { class: "module-actions" };
var _hoisted_13 = { class: "module-header" };
var _hoisted_14 = { class: "module-name" };
var _hoisted_15 = { class: "module-desc" };
var _hoisted_16 = { class: "module-meta" };
var _hoisted_17 = { class: "module-actions" };
// admin/src/views/ModuleList.vue
var ModuleList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ModuleList",
	setup(__props) {
		const activeTab = ref("all");
		const installedList = ref([]);
		const availableList = ref([]);
		const allList = ref([]);
		const modulePermissions = ref({});
		const canInstall = (code) => {
			const perm = modulePermissions.value[code];
			return perm ? perm.can_install : false;
		};
		const canUninstall = (code) => {
			const perm = modulePermissions.value[code];
			return perm ? perm.can_uninstall : false;
		};
		const iconMap = {
			"ChatDotRound": Tickets,
			"MessageSquare": Setting,
			"Monitor": Monitor,
			"Link": Link,
			"Grid": Grid,
			"Document": Document,
			"Folder": Folder,
			"PriceTag": Goods,
			"Goods": Goods,
			"Tickets": Tickets,
			"Setting": Setting
		};
		const getIcon = (iconName) => {
			if (iconName && iconMap[iconName]) return iconMap[iconName];
			return resolveMenuIcon(iconName);
		};
		const loadAll = async () => {
			try {
				const res = await request.get("/module/all");
				allList.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const loadInstalled = async () => {
			try {
				const res = await request.get("/module/list");
				installedList.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const loadAvailable = async () => {
			try {
				const res = await request.get("/module/available");
				availableList.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const loadPermissions = async () => {
			try {
				const res = await request.get("/module/permissions");
				if (res.code === 0 || res.code === 200) modulePermissions.value = res.data || {};
			} catch (error) {
				console.error(error);
			}
		};
		const loadAllData = async () => {
			await Promise.all([
				loadAll(),
				loadInstalled(),
				loadAvailable(),
				loadPermissions()
			]);
		};
		const handleSync = async () => {
			try {
				await ElMessageBox.confirm("确定要同步模块吗？这将从文件系统读取模块信息到数据库", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "info"
				});
				await request.post("/module/sync");
				ElMessage.success("同步成功");
				loadAllData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleInstall = async (item) => {
			try {
				const msg = item.is_installed ? `模块"${item.name}"已经安装过，再次安装将覆盖原有数据，确定要继续吗？` : `确定要安装"${item.name}"模块吗？`;
				await ElMessageBox.confirm(msg, item.is_installed ? "警告" : "提示", {
					confirmButtonText: item.is_installed ? "继续安装" : "确定",
					cancelButtonText: "取消",
					type: item.is_installed ? "warning" : "info"
				});
				await request.post(`/module/install/${item.code}`);
				await request.post("/module/refreshAfterInstall");
				sessionStorage.removeItem("rskycms_menu_tree");
				ElMessageBox.alert(`模块"${item.name}"安装成功！缓存已清除，请刷新页面查看新添加的菜单。`, "安装成功", {
					confirmButtonText: "立即刷新",
					type: "success",
					callback: () => {
						window.location.reload();
					}
				});
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleUninstall = async (item) => {
			try {
				await ElMessageBox.confirm(`确定要卸载"${item.name}"模块吗？卸载后相关菜单将被删除，数据将被清除！`, "卸载确认", {
					confirmButtonText: "备份数据库并卸载",
					cancelButtonText: "直接卸载",
					distinguishCancelAndClose: true,
					type: "warning"
				});
				await doUninstall(item.code, false, true);
			} catch (action) {
				if (action === "cancel") await doUninstall(item.code, false, false);
				else if (action !== "close") console.error(action);
			}
		};
		const doUninstall = async (code, keepData, backup) => {
			try {
				await request.post(`/module/uninstall/${code}`, {
					keepData,
					backup
				});
				await request.post("/module/refreshAfterInstall");
				sessionStorage.removeItem("rskycms_menu_tree");
				const msg = backup ? `模块卸载成功！数据库已备份，缓存已清除，请刷新页面。` : `模块卸载成功！缓存已清除，请刷新页面。`;
				ElMessageBox.alert(msg, "卸载成功", {
					confirmButtonText: "立即刷新",
					type: "success",
					callback: () => {
						window.location.reload();
					}
				});
			} catch (error) {
				console.error("卸载失败:", error?.message || error);
			}
		};
		onMounted(() => {
			loadAllData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_tag = ElTag;
			const _component_el_card = ElCard;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_empty = ElEmpty;
			const _component_el_tab_pane = ElTabPane;
			const _component_el_tabs = ElTabs;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[2] || (_cache[2] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "模块管理"), createElementVNode("span", { class: "card-desc" }, "管理系统模块，支持安装和卸载插件")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleSync
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Refresh))]),
						_: 1
					}), _cache[1] || (_cache[1] = createTextVNode("同步模块 ", -1))]),
					_: 1
				})), [[_directive_permission, "module:sync"]])])]),
				default: withCtx(() => [createVNode(_component_el_tabs, {
					modelValue: activeTab.value,
					"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => activeTab.value = $event)
				}, {
					default: withCtx(() => [
						createVNode(_component_el_tab_pane, {
							label: "全部模块",
							name: "all"
						}, {
							default: withCtx(() => [createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(allList.value, (item) => {
									return openBlock(), createBlock(_component_el_col, {
										key: item.id,
										span: 6,
										class: "module-col"
									}, {
										default: withCtx(() => [createVNode(_component_el_card, {
											class: "module-card",
											shadow: "hover"
										}, {
											default: withCtx(() => [
												createElementVNode("div", _hoisted_3, [createVNode(_component_el_icon, {
													size: 32,
													class: "module-icon"
												}, {
													default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(getIcon(item.icon))))]),
													_: 2
												}, 1024), item.is_system ? (openBlock(), createBlock(_component_el_tag, {
													key: 0,
													type: "warning",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode("系统", -1)])]),
													_: 1
												})) : item.is_installed ? (openBlock(), createBlock(_component_el_tag, {
													key: 1,
													type: "success",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[4] || (_cache[4] = [createTextVNode("已安装", -1)])]),
													_: 1
												})) : (openBlock(), createBlock(_component_el_tag, {
													key: 2,
													type: "info",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("待安装", -1)])]),
													_: 1
												}))]),
												createElementVNode("h3", _hoisted_4, toDisplayString(item.name), 1),
												createElementVNode("p", _hoisted_5, toDisplayString(item.description), 1),
												createElementVNode("div", _hoisted_6, [createElementVNode("span", null, "v" + toDisplayString(item.version), 1), createElementVNode("span", null, toDisplayString(item.author), 1)]),
												createElementVNode("div", _hoisted_7, [item.is_system ? (openBlock(), createBlock(_component_el_button, {
													key: 0,
													type: "info",
													size: "small",
													disabled: ""
												}, {
													default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode("不可卸载", -1)])]),
													_: 1
												})) : item.is_installed ? withDirectives((openBlock(), createBlock(_component_el_button, {
													key: 1,
													type: "danger",
													size: "small",
													onClick: ($event) => handleUninstall(item),
													disabled: !canUninstall(item.code)
												}, {
													default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode(" 卸载 ", -1)])]),
													_: 1
												}, 8, ["onClick", "disabled"])), [[_directive_permission, "module:uninstall"]]) : withDirectives((openBlock(), createBlock(_component_el_button, {
													key: 2,
													type: "primary",
													size: "small",
													onClick: ($event) => handleInstall(item),
													disabled: !canInstall(item.code)
												}, {
													default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode(" 安装 ", -1)])]),
													_: 1
												}, 8, ["onClick", "disabled"])), [[_directive_permission, "module:install"]])])
											]),
											_: 2
										}, 1024)]),
										_: 2
									}, 1024);
								}), 128))]),
								_: 1
							}), allList.value.length === 0 ? (openBlock(), createBlock(_component_el_empty, {
								key: 0,
								description: "暂无模块"
							})) : createCommentVNode("v-if", true)]),
							_: 1
						}),
						createVNode(_component_el_tab_pane, {
							label: "已安装模块",
							name: "installed"
						}, {
							default: withCtx(() => [createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(installedList.value, (item) => {
									return openBlock(), createBlock(_component_el_col, {
										key: item.id,
										span: 6,
										class: "module-col"
									}, {
										default: withCtx(() => [createVNode(_component_el_card, {
											class: "module-card",
											shadow: "hover"
										}, {
											default: withCtx(() => [
												createElementVNode("div", _hoisted_8, [createVNode(_component_el_icon, {
													size: 32,
													class: "module-icon"
												}, {
													default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(getIcon(item.icon))))]),
													_: 2
												}, 1024), item.is_system ? (openBlock(), createBlock(_component_el_tag, {
													key: 0,
													type: "warning",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("系统", -1)])]),
													_: 1
												})) : createCommentVNode("v-if", true)]),
												createElementVNode("h3", _hoisted_9, toDisplayString(item.name), 1),
												createElementVNode("p", _hoisted_10, toDisplayString(item.description), 1),
												createElementVNode("div", _hoisted_11, [createElementVNode("span", null, "v" + toDisplayString(item.version), 1), createElementVNode("span", null, toDisplayString(item.author), 1)]),
												createElementVNode("div", _hoisted_12, [item.is_system ? (openBlock(), createBlock(_component_el_button, {
													key: 0,
													type: "info",
													size: "small",
													disabled: ""
												}, {
													default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("不可卸载", -1)])]),
													_: 1
												})) : (openBlock(), createBlock(_component_el_button, {
													key: 1,
													type: "danger",
													size: "small",
													onClick: ($event) => handleUninstall(item),
													disabled: !canUninstall(item.code)
												}, {
													default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode(" 卸载 ", -1)])]),
													_: 1
												}, 8, ["onClick", "disabled"]))])
											]),
											_: 2
										}, 1024)]),
										_: 2
									}, 1024);
								}), 128))]),
								_: 1
							}), installedList.value.length === 0 ? (openBlock(), createBlock(_component_el_empty, {
								key: 0,
								description: "暂无已安装模块"
							})) : createCommentVNode("v-if", true)]),
							_: 1
						}),
						createVNode(_component_el_tab_pane, {
							label: "可用模块",
							name: "available"
						}, {
							default: withCtx(() => [createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(availableList.value, (item) => {
									return openBlock(), createBlock(_component_el_col, {
										key: item.id,
										span: 6,
										class: "module-col"
									}, {
										default: withCtx(() => [createVNode(_component_el_card, {
											class: "module-card",
											shadow: "hover"
										}, {
											default: withCtx(() => [
												createElementVNode("div", _hoisted_13, [createVNode(_component_el_icon, {
													size: 32,
													class: "module-icon"
												}, {
													default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(getIcon(item.icon))))]),
													_: 2
												}, 1024), item.is_system ? (openBlock(), createBlock(_component_el_tag, {
													key: 0,
													type: "warning",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("系统", -1)])]),
													_: 1
												})) : item.is_installed ? (openBlock(), createBlock(_component_el_tag, {
													key: 1,
													type: "success",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("已安装", -1)])]),
													_: 1
												})) : (openBlock(), createBlock(_component_el_tag, {
													key: 2,
													type: "info",
													size: "small"
												}, {
													default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("待安装", -1)])]),
													_: 1
												}))]),
												createElementVNode("h3", _hoisted_14, toDisplayString(item.name), 1),
												createElementVNode("p", _hoisted_15, toDisplayString(item.description), 1),
												createElementVNode("div", _hoisted_16, [createElementVNode("span", null, "v" + toDisplayString(item.version), 1), createElementVNode("span", null, toDisplayString(item.author), 1)]),
												createElementVNode("div", _hoisted_17, [item.is_system ? (openBlock(), createBlock(_component_el_button, {
													key: 0,
													type: "info",
													size: "small",
													disabled: ""
												}, {
													default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("系统模块", -1)])]),
													_: 1
												})) : item.is_installed ? (openBlock(), createBlock(_component_el_button, {
													key: 1,
													type: "success",
													size: "small",
													disabled: ""
												}, {
													default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("已安装", -1)])]),
													_: 1
												})) : (openBlock(), createBlock(_component_el_button, {
													key: 2,
													type: "primary",
													size: "small",
													onClick: ($event) => handleInstall(item),
													disabled: !canInstall(item.code)
												}, {
													default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode(" 安装 ", -1)])]),
													_: 1
												}, 8, ["onClick", "disabled"]))])
											]),
											_: 2
										}, 1024)]),
										_: 2
									}, 1024);
								}), 128))]),
								_: 1
							}), availableList.value.length === 0 ? (openBlock(), createBlock(_component_el_empty, {
								key: 0,
								description: "暂无可用模块"
							})) : createCommentVNode("v-if", true)]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["modelValue"])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-d472a20a"]]);
export { ModuleList_default as default };
