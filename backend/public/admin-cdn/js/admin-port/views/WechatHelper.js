import "../chunks/rolldown-runtime-nwr4M8im.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { C as withInstall, P as useNamespace, _ as ElIcon, a as ElButton, i as ElCard, mt as buildProps, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElEmpty } from "../chunks/css-txG5awG-.js";
import { CircleCheckFilled, CircleCloseFilled, CopyDocument, Delete, InfoFilled, Link, List, Monitor, WarningFilled } from "@element-plus/icons-vue";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, normalizeClass, openBlock, ref, renderList, renderSlot, resolveDynamicComponent, toDisplayString, unref, withCtx } from "vue";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-H3InDsRI.js";
import "../chunks/css-FXxytrhA.js";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as wechatApi } from "../chunks/wechat-BtXDzntT.js";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/node_modules/element-plus/es/components/result/src/result.mjs
var IconMap = {
	primary: "icon-primary",
	success: "icon-success",
	warning: "icon-warning",
	error: "icon-error",
	info: "icon-info"
};
var IconComponentMap = {
	[IconMap.primary]: InfoFilled,
	[IconMap.success]: CircleCheckFilled,
	[IconMap.warning]: WarningFilled,
	[IconMap.error]: CircleCloseFilled,
	[IconMap.info]: InfoFilled
};
/**
* @deprecated Removed after 3.0.0, Use `ResultProps` instead.
*/
var resultProps = buildProps({
	/**
	* @description title of result
	*/
	title: {
		type: String,
		default: ""
	},
	/**
	* @description sub title of result
	*/
	subTitle: {
		type: String,
		default: ""
	},
	/**
	* @description icon type of result
	*/
	icon: {
		type: String,
		values: [
			"primary",
			"success",
			"warning",
			"info",
			"error"
		],
		default: "info"
	}
});
// admin/node_modules/element-plus/es/components/result/index.mjs
var ElResult = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElResult",
	__name: "result",
	props: resultProps,
	setup(__props) {
		const props = __props;
		const ns = useNamespace("result");
		const resultIcon = computed(() => {
			const icon = props.icon;
			const iconClass = icon && IconMap[icon] ? IconMap[icon] : "icon-info";
			return {
				class: iconClass,
				component: IconComponentMap[iconClass] || IconComponentMap["icon-info"]
			};
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", { class: normalizeClass(unref(ns).b()) }, [
				createElementVNode("div", { class: normalizeClass(unref(ns).e("icon")) }, [renderSlot(_ctx.$slots, "icon", {}, () => [resultIcon.value.component ? (openBlock(), createBlock(resolveDynamicComponent(resultIcon.value.component), {
					key: 0,
					class: normalizeClass(resultIcon.value.class)
				}, null, 8, ["class"])) : createCommentVNode("v-if", true)])], 2),
				__props.title || _ctx.$slots.title ? (openBlock(), createElementBlock("div", {
					key: 0,
					class: normalizeClass(unref(ns).e("title"))
				}, [renderSlot(_ctx.$slots, "title", {}, () => [createElementVNode("p", null, toDisplayString(__props.title), 1)])], 2)) : createCommentVNode("v-if", true),
				__props.subTitle || _ctx.$slots["sub-title"] ? (openBlock(), createElementBlock("div", {
					key: 1,
					class: normalizeClass(unref(ns).e("subtitle"))
				}, [renderSlot(_ctx.$slots, "sub-title", {}, () => [createElementVNode("p", null, toDisplayString(__props.subTitle), 1)])], 2)) : createCommentVNode("v-if", true),
				_ctx.$slots.extra ? (openBlock(), createElementBlock("div", {
					key: 2,
					class: normalizeClass(unref(ns).e("extra"))
				}, [renderSlot(_ctx.$slots, "extra")], 2)) : createCommentVNode("v-if", true)
			], 2);
		};
	}
}));
// admin/src/views/modules/wechat/WechatHelper.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-content" };
var _hoisted_3 = { class: "card-footer" };
var _hoisted_4 = { class: "card-content" };
var _hoisted_5 = { class: "card-footer" };
var _hoisted_6 = { class: "card-content" };
var _hoisted_7 = {
	key: 0,
	class: "ip-list-area"
};
var _hoisted_8 = { class: "ip-actions" };
var _hoisted_9 = { class: "ip-count" };
var _hoisted_10 = { class: "ip-tags" };
var _hoisted_11 = { class: "card-footer" };
var _hoisted_12 = { class: "card-content" };
var _hoisted_13 = { class: "url-input-area" };
var _hoisted_14 = {
	key: 0,
	class: "url-result-area"
};
var _hoisted_15 = { class: "short-url-display" };
var _hoisted_16 = { class: "card-footer" };
// admin/src/views/modules/wechat/WechatHelper.vue
var WechatHelper_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatHelper",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		/** 健康检查加载状态 */
		const healthLoading = ref(false);
		/** 健康检查结果 */
		const healthResult = ref(null);
		/**
		* 执行健康检查
		*/
		const handleCheckHealth = async () => {
			await requireWechatApi(async () => {
				healthLoading.value = true;
				try {
					const data = (await wechatApi.helper.checkHealth()).data || {};
					const checks = data.checks || {};
					healthResult.value = {
						success: data.status === "healthy",
						configOk: checks.config?.status === "ok",
						tokenOk: checks.access_token?.status === "ok",
						quotaOk: checks.quota?.status === "ok"
					};
					if (healthResult.value.success) ElMessage.success("微信API健康检查通过");
					else ElMessage.warning("微信API存在异常，请检查配置");
				} catch (error) {
					ElMessage.error(error.message || "健康检查失败");
				} finally {
					healthLoading.value = false;
				}
			});
		};
		/** 清除配额加载状态 */
		const clearQuotaLoading = ref(false);
		/**
		* 清除API配额
		*/
		const handleClearQuota = async () => {
			await requireWechatApi(async () => {
				try {
					await ElMessageBox.confirm("确定要清除公众号的API调用配额吗？清除后本月无法再次清除。", "确认清除配额", {
						confirmButtonText: "确定清除",
						cancelButtonText: "取消",
						type: "warning"
					});
					clearQuotaLoading.value = true;
					const res = await wechatApi.helper.clearQuota();
					ElMessage.success(res.message || "API配额清除成功");
				} catch (error) {
					if (error !== "cancel") ElMessage.error(error.message || "清除配额失败");
				} finally {
					clearQuotaLoading.value = false;
				}
			});
		};
		/** 获取IP加载状态 */
		const getIpLoading = ref(false);
		/** 微信服务器IP列表 */
		const ipList = ref([]);
		/**
		* 获取微信服务器IP列表
		*/
		const handleGetCallbackIp = async () => {
			await requireWechatApi(async () => {
				getIpLoading.value = true;
				try {
					const res = await wechatApi.helper.getCallbackIp();
					ipList.value = res.data?.ip_list || [];
					if (ipList.value.length > 0) ElMessage.success(`获取到 ${ipList.value.length} 个服务器IP`);
					else ElMessage.warning("未获取到IP列表");
				} catch (error) {
					ElMessage.error(error.message || "获取IP列表失败");
				} finally {
					getIpLoading.value = false;
				}
			});
		};
		/**
		* 复制单个IP
		*/
		const handleCopyIp = (ip) => {
			navigator.clipboard.writeText(ip).then(() => {
				ElMessage.success(`IP ${ip} 已复制到剪贴板`);
			}).catch(() => {
				ElMessage.error("复制失败，请手动复制");
			});
		};
		/**
		* 一键复制所有IP
		*/
		const handleCopyIps = () => {
			const ipText = ipList.value.join("\n");
			navigator.clipboard.writeText(ipText).then(() => {
				ElMessage.success("所有IP已复制到剪贴板，可直接粘贴到防火墙配置中");
			}).catch(() => {
				ElMessage.error("复制失败，请手动复制");
			});
		};
		/** 长链接输入 */
		const longUrl = ref("");
		/** 转换后的短链接 */
		const shortUrl = ref("");
		/** 转换加载状态 */
		const createShortUrlLoading = ref(false);
		/**
		* 执行长链接转短链接
		*/
		const handleCreateShortUrl = async () => {
			await requireWechatApi(async () => {
				if (!longUrl.value) {
					ElMessage.warning("请输入需要转换的长链接");
					return;
				}
				createShortUrlLoading.value = true;
				try {
					const res = await wechatApi.helper.createShortUrl({ long_url: longUrl.value });
					shortUrl.value = res.data?.short_url || "";
					if (shortUrl.value) ElMessage.success("长链接转换成功");
					else ElMessage.warning("转换结果为空");
				} catch (error) {
					ElMessage.error(error.message || "长链接转换失败");
				} finally {
					createShortUrlLoading.value = false;
				}
			});
		};
		/**
		* 复制短链接
		*/
		const handleCopyShortUrl = () => {
			if (!shortUrl.value) {
				ElMessage.warning("没有可复制的短链接");
				return;
			}
			navigator.clipboard.writeText(shortUrl.value).then(() => {
				ElMessage.success("短链接已复制到剪贴板");
			}).catch(() => {
				ElMessage.error("复制失败，请手动复制");
			});
		};
		return (_ctx, _cache) => {
			const _component_el_tag = ElTag;
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_descriptions = ElDescriptions;
			const _component_el_result = ElResult;
			const _component_el_empty = ElEmpty;
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_card = ElCard;
			const _component_el_col = ElCol;
			const _component_el_alert = ElAlert;
			const _component_el_input = ElInput;
			const _component_el_divider = ElDivider;
			const _component_el_row = ElRow;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_row, { gutter: 20 }, {
				default: withCtx(() => [
					createCommentVNode(" 功能1：健康检查 "),
					createVNode(_component_el_col, {
						xs: 24,
						sm: 12,
						md: 12,
						lg: 12
					}, {
						default: withCtx(() => [createVNode(_component_el_card, { class: "helper-card" }, {
							header: withCtx(() => [..._cache[2] || (_cache[2] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "健康检查"), createElementVNode("span", { class: "card-desc" }, "检测微信API各项服务状态")])], -1)])]),
							default: withCtx(() => [createElementVNode("div", _hoisted_2, [healthResult.value ? (openBlock(), createBlock(_component_el_result, {
								key: 0,
								icon: healthResult.value.success ? "success" : "error",
								title: healthResult.value.success ? "健康状态正常" : "检测到异常"
							}, {
								"sub-title": withCtx(() => [createVNode(_component_el_descriptions, {
									column: 1,
									border: "",
									size: "small",
									class: "health-descriptions"
								}, {
									default: withCtx(() => [
										createVNode(_component_el_descriptions_item, { label: "配置状态" }, {
											default: withCtx(() => [createVNode(_component_el_tag, {
												type: healthResult.value.configOk ? "success" : "danger",
												effect: "dark",
												round: ""
											}, {
												default: withCtx(() => [createTextVNode(toDisplayString(healthResult.value.configOk ? "已配置" : "未配置"), 1)]),
												_: 1
											}, 8, ["type"])]),
											_: 1
										}),
										createVNode(_component_el_descriptions_item, { label: "access_token" }, {
											default: withCtx(() => [createVNode(_component_el_tag, {
												type: healthResult.value.tokenOk ? "success" : "warning",
												effect: "dark",
												round: ""
											}, {
												default: withCtx(() => [createTextVNode(toDisplayString(healthResult.value.tokenOk ? "有效" : "无效/过期"), 1)]),
												_: 1
											}, 8, ["type"])]),
											_: 1
										}),
										createVNode(_component_el_descriptions_item, { label: "API配额" }, {
											default: withCtx(() => [createVNode(_component_el_tag, {
												type: healthResult.value.quotaOk ? "success" : "warning",
												effect: "dark",
												round: ""
											}, {
												default: withCtx(() => [createTextVNode(toDisplayString(healthResult.value.quotaOk ? "充足" : "已达上限"), 1)]),
												_: 1
											}, 8, ["type"])]),
											_: 1
										})
									]),
									_: 1
								})]),
								_: 1
							}, 8, ["icon", "title"])) : (openBlock(), createBlock(_component_el_empty, {
								key: 1,
								description: "点击上方按钮执行检查",
								"image-size": 80
							}))]), createElementVNode("div", _hoisted_3, [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleCheckHealth,
								loading: healthLoading.value
							}, {
								default: withCtx(() => [createVNode(_component_el_icon, null, {
									default: withCtx(() => [createVNode(unref(Monitor))]),
									_: 1
								}), _cache[3] || (_cache[3] = createTextVNode("执行检查 ", -1))]),
								_: 1
							}, 8, ["loading"])])]),
							_: 1
						})]),
						_: 1
					}),
					createCommentVNode(" 功能2：清除API配额 "),
					createVNode(_component_el_col, {
						xs: 24,
						sm: 12,
						md: 12,
						lg: 12
					}, {
						default: withCtx(() => [createVNode(_component_el_card, { class: "helper-card" }, {
							header: withCtx(() => [..._cache[4] || (_cache[4] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "清除API配额"), createElementVNode("span", { class: "card-desc" }, "清除公众号的API调用次数限制")])], -1)])]),
							default: withCtx(() => [createElementVNode("div", _hoisted_4, [createVNode(_component_el_alert, {
								title: "注意：清除配额后，公众号的API调用次数将重新计算。每个自然月可清除一次，请谨慎操作。",
								type: "warning",
								closable: false,
								"show-icon": ""
							})]), createElementVNode("div", _hoisted_5, [createVNode(_component_el_button, {
								type: "warning",
								onClick: handleClearQuota,
								loading: clearQuotaLoading.value
							}, {
								default: withCtx(() => [createVNode(_component_el_icon, null, {
									default: withCtx(() => [createVNode(unref(Delete))]),
									_: 1
								}), _cache[5] || (_cache[5] = createTextVNode("清除配额 ", -1))]),
								_: 1
							}, 8, ["loading"])])]),
							_: 1
						})]),
						_: 1
					}),
					createCommentVNode(" 功能3：获取服务器IP "),
					createVNode(_component_el_col, {
						xs: 24,
						sm: 12,
						md: 12,
						lg: 12
					}, {
						default: withCtx(() => [createVNode(_component_el_card, { class: "helper-card" }, {
							header: withCtx(() => [..._cache[6] || (_cache[6] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "获取服务器IP"), createElementVNode("span", { class: "card-desc" }, "用于配置防火墙白名单")])], -1)])]),
							default: withCtx(() => [createElementVNode("div", _hoisted_6, [ipList.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_7, [createElementVNode("div", _hoisted_8, [createVNode(_component_el_button, {
								size: "small",
								onClick: handleCopyIps
							}, {
								default: withCtx(() => [createVNode(_component_el_icon, null, {
									default: withCtx(() => [createVNode(unref(CopyDocument))]),
									_: 1
								}), _cache[7] || (_cache[7] = createTextVNode("一键复制所有IP ", -1))]),
								_: 1
							}), createElementVNode("span", _hoisted_9, "共 " + toDisplayString(ipList.value.length) + " 个IP", 1)]), createElementVNode("div", _hoisted_10, [(openBlock(true), createElementBlock(Fragment, null, renderList(ipList.value, (ip) => {
								return openBlock(), createBlock(_component_el_tag, {
									key: ip,
									class: "ip-tag",
									size: "small",
									effect: "plain",
									onClick: ($event) => handleCopyIp(ip)
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(ip), 1)]),
									_: 2
								}, 1032, ["onClick"]);
							}), 128))])])) : (openBlock(), createBlock(_component_el_empty, {
								key: 1,
								description: "点击上方按钮获取IP列表",
								"image-size": 80
							}))]), createElementVNode("div", _hoisted_11, [createVNode(_component_el_button, {
								type: "success",
								onClick: handleGetCallbackIp,
								loading: getIpLoading.value
							}, {
								default: withCtx(() => [createVNode(_component_el_icon, null, {
									default: withCtx(() => [createVNode(unref(List))]),
									_: 1
								}), _cache[8] || (_cache[8] = createTextVNode("获取IP列表 ", -1))]),
								_: 1
							}, 8, ["loading"])])]),
							_: 1
						})]),
						_: 1
					}),
					createCommentVNode(" 功能4：长链接转短链接 "),
					createVNode(_component_el_col, {
						xs: 24,
						sm: 12,
						md: 12,
						lg: 12
					}, {
						default: withCtx(() => [createVNode(_component_el_card, { class: "helper-card" }, {
							header: withCtx(() => [..._cache[9] || (_cache[9] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "长链接转短链接"), createElementVNode("span", { class: "card-desc" }, "将长URL转换为微信短链接")])], -1)])]),
							default: withCtx(() => [createElementVNode("div", _hoisted_12, [createElementVNode("div", _hoisted_13, [createVNode(_component_el_input, {
								modelValue: longUrl.value,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => longUrl.value = $event),
								placeholder: "请输入需要转换的长链接，以 http:// 或 https:// 开头",
								clearable: "",
								type: "textarea",
								rows: 3
							}, null, 8, ["modelValue"])]), shortUrl.value ? (openBlock(), createElementBlock("div", _hoisted_14, [createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("转换结果", -1)])]),
								_: 1
							}), createElementVNode("div", _hoisted_15, [createVNode(_component_el_input, {
								modelValue: shortUrl.value,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => shortUrl.value = $event),
								readonly: ""
							}, {
								append: withCtx(() => [createVNode(_component_el_button, { onClick: handleCopyShortUrl }, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(CopyDocument))]),
										_: 1
									}), _cache[11] || (_cache[11] = createTextVNode("复制 ", -1))]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])])])) : createCommentVNode("v-if", true)]), createElementVNode("div", _hoisted_16, [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleCreateShortUrl,
								loading: createShortUrlLoading.value,
								disabled: !longUrl.value
							}, {
								default: withCtx(() => [createVNode(_component_el_icon, null, {
									default: withCtx(() => [createVNode(unref(Link))]),
									_: 1
								}), _cache[12] || (_cache[12] = createTextVNode("转换 ", -1))]),
								_: 1
							}, 8, ["loading", "disabled"])])]),
							_: 1
						})]),
						_: 1
					})
				]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-1dff8be8"]]);
export { WechatHelper_default as default };
