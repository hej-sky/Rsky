import "../chunks/rolldown-runtime-nwr4M8im.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import "../chunks/css-H3InDsRI.js";
import { computed, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, toDisplayString, unref, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { Check } from "@element-plus/icons-vue";
import { r as publicUrl } from "../chunks/publicUrl-CHeVMCg4.js";
// admin/src/views/modules/wechat/WechatConfig.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "url-notice" };
// admin/src/views/modules/wechat/WechatConfig.vue
var WechatConfig_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatConfig",
	setup(__props) {
		const form = reactive({
			wechat_service_enabled: "0",
			wechat_login_enabled: "0",
			wechat_web_auth_enabled: "0",
			wechat_appid: "",
			wechat_appsecret: "",
			wechat_token: "",
			wechat_encoding_aes_key: "",
			wechat_auth_scope: "snsapi_userinfo"
		});
		const serverUrl = computed(() => publicUrl("/wechat/handle"));
		const copyServerUrl = async () => {
			try {
				await navigator.clipboard.writeText(serverUrl.value);
				ElMessage.success("服务器地址已复制到剪贴板");
			} catch {
				ElMessage.error("复制失败，请手动复制");
			}
		};
		const loadData = async () => {
			try {
				const res = await request.get("/wechat/settings");
				if (res.data) Object.keys(res.data).forEach((key) => {
					if (key in form) form[key] = res.data[key];
				});
			} catch (error) {
				console.error(error);
			}
		};
		const handleSave = async () => {
			try {
				await request.post("/wechat/saveSettings", form);
				ElMessage.success("保存成功");
			} catch (error) {
				console.error(error);
			}
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_switch = ElSwitch;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_divider = ElDivider;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[9] || (_cache[9] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "微信设置"), createElementVNode("span", { class: "card-desc" }, "配置微信公众号参数")], -1)), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleSave
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Check))]),
							_: 1
						}), _cache[8] || (_cache[8] = createTextVNode("保存配置 ", -1))]),
						_: 1
					})])]),
					default: withCtx(() => [
						createVNode(_component_el_form, {
							model: form,
							"label-width": "160px",
							class: "config-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, { label: "启用微信公众号服务" }, {
									default: withCtx(() => [createVNode(_component_el_switch, {
										modelValue: form.wechat_service_enabled,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.wechat_service_enabled = $event),
										"active-value": "1",
										"inactive-value": "0"
									}, null, 8, ["modelValue"]), _cache[10] || (_cache[10] = createElementVNode("span", { style: {
										"margin-left": "10px",
										"color": "#909399"
									} }, "开启后，前端所有微信功能可用", -1))]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "启用微信快捷登录" }, {
									default: withCtx(() => [createVNode(_component_el_switch, {
										modelValue: form.wechat_login_enabled,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.wechat_login_enabled = $event),
										"active-value": "1",
										"inactive-value": "0"
									}, null, 8, ["modelValue"]), _cache[11] || (_cache[11] = createElementVNode("span", { style: {
										"margin-left": "10px",
										"color": "#909399"
									} }, "开启后，前端登录页显示微信快捷登录按钮", -1))]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "启用网页授权" }, {
									default: withCtx(() => [createVNode(_component_el_switch, {
										modelValue: form.wechat_web_auth_enabled,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.wechat_web_auth_enabled = $event),
										"active-value": "1",
										"inactive-value": "0"
									}, null, 8, ["modelValue"]), _cache[12] || (_cache[12] = createElementVNode("span", { style: {
										"margin-left": "10px",
										"color": "#909399"
									} }, "开启后，微信浏览器中自动进行网页授权获取用户信息", -1))]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "AppID" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.wechat_appid,
										"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.wechat_appid = $event),
										placeholder: "请输入微信公众号AppID"
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "AppSecret" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.wechat_appsecret,
										"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.wechat_appsecret = $event),
										placeholder: "请输入微信公众号AppSecret",
										"show-password": ""
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "Token" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.wechat_token,
										"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.wechat_token = $event),
										placeholder: "请输入微信公众号Token"
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "EncodingAESKey" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.wechat_encoding_aes_key,
										"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.wechat_encoding_aes_key = $event),
										placeholder: "请输入EncodingAESKey"
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "网页授权Scope" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: form.wechat_auth_scope,
										"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.wechat_auth_scope = $event),
										style: { "width": "240px" }
									}, {
										default: withCtx(() => [createVNode(_component_el_option, {
											label: "snsapi_userinfo（弹出授权页面，可获取用户基本信息）",
											value: "snsapi_userinfo"
										}), createVNode(_component_el_option, {
											label: "snsapi_base（静默授权，只能获取用户openid）",
											value: "snsapi_base"
										})]),
										_: 1
									}, 8, ["modelValue"]), _cache[13] || (_cache[13] = createElementVNode("span", { style: {
										"margin-left": "10px",
										"color": "#909399"
									} }, "默认使用此scope进行微信授权登录", -1))]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"]),
						createVNode(_component_el_divider),
						createElementVNode("div", _hoisted_3, [
							_cache[19] || (_cache[19] = createElementVNode("h4", null, "微信公众号服务器配置", -1)),
							_cache[20] || (_cache[20] = createElementVNode("p", null, [
								createTextVNode("请在微信公众号后台 "),
								createElementVNode("strong", null, "设置与开发 > 基本配置 > 服务器配置"),
								createTextVNode(" 中填写以下信息：")
							], -1)),
							createElementVNode("ul", null, [
								createElementVNode("li", null, [
									_cache[15] || (_cache[15] = createElementVNode("strong", null, "服务器地址(URL)：", -1)),
									createElementVNode("code", null, toDisplayString(serverUrl.value), 1),
									createVNode(_component_el_button, {
										type: "primary",
										link: "",
										size: "small",
										onClick: copyServerUrl,
										style: { "margin-left": "8px" }
									}, {
										default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode(" 复制 ", -1)])]),
										_: 1
									})
								]),
								_cache[16] || (_cache[16] = createElementVNode("li", null, [createElementVNode("strong", null, "令牌(Token)："), createTextVNode("与上方Token保持一致")], -1)),
								_cache[17] || (_cache[17] = createElementVNode("li", null, [createElementVNode("strong", null, "消息加解密密钥(EncodingAESKey)："), createTextVNode("与上方保持一致")], -1)),
								_cache[18] || (_cache[18] = createElementVNode("li", null, [createElementVNode("strong", null, "消息加密方式："), createTextVNode("兼容模式或安全模式")], -1))
							])
						])
					]),
					_: 1
				}),
				createCommentVNode(" 授权方式说明 "),
				createVNode(_component_el_card, { style: {
					"margin-top": "16px",
					"background": "#fff7ed",
					"border-color": "#f0ad4e"
				} }, {
					header: withCtx(() => [..._cache[21] || (_cache[21] = [createElementVNode("span", { style: { "font-weight": "600" } }, "⚠️ 授权方式说明", -1)])]),
					default: withCtx(() => [_cache[22] || (_cache[22] = createElementVNode("div", { style: {
						"line-height": "1.8",
						"color": "#606266"
					} }, [createElementVNode("ul", { style: {
						"margin": "0",
						"padding-left": "20px"
					} }, [createElementVNode("li", null, [createElementVNode("strong", null, "静默授权(snsapi_base)"), createTextVNode("：用户无感知，只能获取openid，适用于仅需用户身份的场景")]), createElementVNode("li", null, [createElementVNode("strong", null, "确认授权(snsapi_userinfo)"), createTextVNode("：需用户点击同意，可获取用户昵称、头像等详细信息")])]), createElementVNode("p", { style: {
						"margin": "8px 0 0 0",
						"font-size": "12px",
						"color": "#909399"
					} }, " 提示：可在上方\"网页授权Scope\"中切换，或在 .env 文件中配置 WECHAT_AUTH_SCOPE 变量 ")], -1))]),
					_: 1
				})
			]);
		};
	}
}), [["__scopeId", "data-v-b2d67629"]]);
export { WechatConfig_default as default };
