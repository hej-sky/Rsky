import "../chunks/rolldown-runtime-nwr4M8im.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { t as ElText } from "../chunks/css-BD-MaUtp.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, toDisplayString, unref, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { t as useGlobalFrontendDomain } from "../chunks/useGlobalFrontendDomain-D4jxmpLJ.js";
// admin/src/views/modules/miniapp/MiniappConfig.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "form-tip" };
var _hoisted_3 = { class: "form-tip" };
// admin/src/views/modules/miniapp/MiniappConfig.vue
var MiniappConfig_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "MiniappConfig",
	setup(__props) {
		/**
		* 微信小程序模块配置页
		*
		* 配置项说明：
		* - AppID/AppSecret：微信小程序凭证，用于后端 jscode2session 接口
		* - use_wujie：是否启用无界微前端（仅 H5 编译目标生效）
		* - frontend_domain：前端域名覆盖项，留空走全局配置
		*/
		const { globalFrontendDomain, loadGlobalFrontendDomain, frontendDomainPlaceholder } = useGlobalFrontendDomain();
		const formRef = ref();
		const form = reactive({
			name: "",
			description: "",
			author: "",
			sort: 50,
			frontend_domain: "",
			config: {
				miniapp_name: "",
				miniapp_appid: "",
				miniapp_appsecret: "",
				use_wujie: false
			}
		});
		const rules = { name: [{
			required: true,
			message: "请输入模块名称",
			trigger: "blur"
		}] };
		async function loadConfig() {
			try {
				const res = await request.get("/miniappconfig/getConfig");
				if (res.data) {
					form.name = res.data.name || "";
					form.description = res.data.description || "";
					form.author = res.data.author || "";
					form.sort = res.data.sort || 50;
					form.frontend_domain = res.data.config?.frontend_domain || "";
					form.config.miniapp_name = res.data.config?.miniapp_name || "";
					form.config.miniapp_appid = res.data.config?.miniapp_appid || "";
					form.config.miniapp_appsecret = res.data.config?.miniapp_appsecret || "";
					form.config.use_wujie = res.data.config?.use_wujie || false;
				}
			} catch (e) {
				console.error("加载配置失败", e);
			}
		}
		async function handleSubmit() {
			try {
				await formRef.value.validate();
				await request.post("/miniappconfig/saveConfig", {
					name: form.name,
					description: form.description,
					author: form.author,
					sort: form.sort,
					frontend_domain: form.frontend_domain,
					config: form.config
				});
				ElMessage.success("配置保存成功");
			} catch (e) {
				console.error("保存配置失败", e);
			}
		}
		function handleReset() {
			loadConfig();
		}
		onMounted(() => {
			Promise.all([loadGlobalFrontendDomain().catch(() => {}), loadConfig()]);
		});
		return (_ctx, _cache) => {
			const _component_el_divider = ElDivider;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_switch = ElSwitch;
			const _component_el_text = ElText;
			const _component_el_alert = ElAlert;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[9] || (_cache[9] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "模块配置"), createElementVNode("span", { class: "card-desc" }, "配置微信小程序模块的基本信息和微信凭证")])], -1)])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "180px",
					"label-position": "right"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("基本信息", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "模块名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name = $event),
								placeholder: "请输入模块名称",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "模块描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.description = $event),
								placeholder: "请输入模块描述",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "作者",
							prop: "author"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.author,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.author = $event),
								placeholder: "请输入作者名称",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.sort = $event),
								modelModifiers: { number: true },
								type: "number",
								placeholder: "请输入排序数字",
								style: { "width": "200px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("微信小程序凭证", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "小程序名称",
							prop: "config.miniapp_name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.config.miniapp_name,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.config.miniapp_name = $event),
								placeholder: "请输入小程序名称",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "AppID",
							prop: "config.miniapp_appid"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.config.miniapp_appid,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.config.miniapp_appid = $event),
								placeholder: "请输入微信小程序 AppID",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "AppSecret",
							prop: "config.miniapp_appsecret"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.config.miniapp_appsecret,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.config.miniapp_appsecret = $event),
								placeholder: "请输入微信小程序 AppSecret",
								type: "password",
								"show-password": "",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("无界微前端配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "启用无界微前端" }, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.config.use_wujie,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.config.use_wujie = $event)
							}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_2, [createVNode(_component_el_text, {
								size: "small",
								type: "info"
							}, {
								default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode(" 开启后，H5 编译目标下将使用无界微前端嵌入 RskyCMS 前台页面，支持子应用保活和 props 通信；小程序端仍使用原生 web-view ", -1)])]),
								_: 1
							})])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("前端访问配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "前端域名（覆盖项）",
							prop: "frontend_domain"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.frontend_domain,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.frontend_domain = $event),
								placeholder: unref(frontendDomainPlaceholder),
								clearable: "",
								style: { "width": "400px" }
							}, null, 8, ["modelValue", "placeholder"]), createElementVNode("div", _hoisted_3, [createVNode(_component_el_text, {
								size: "small",
								type: "info"
							}, {
								default: withCtx(() => [_cache[15] || (_cache[15] = createTextVNode(" 留空则使用全局配置：", -1)), createElementVNode("b", null, toDisplayString(unref(globalFrontendDomain) || "（未配置）"), 1)]),
								_: 1
							})])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("业务域名配置提示", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "业务域名" }, {
							default: withCtx(() => [createVNode(_component_el_alert, {
								type: "warning",
								closable: false,
								"show-icon": ""
							}, {
								title: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode(" 请在「微信公众平台 → 小程序后台 → 开发设置 → 业务域名」中配置 webview 允许的 H5 域名 ", -1)])]),
								_: 1
							})]),
							_: 1
						}),
						createVNode(_component_el_form_item, null, {
							default: withCtx(() => [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleSubmit
							}, {
								default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("保存配置", -1)])]),
								_: 1
							}), createVNode(_component_el_button, { onClick: handleReset }, {
								default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("重置", -1)])]),
								_: 1
							})]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-c29bbf12"]]);
export { MiniappConfig_default as default };
