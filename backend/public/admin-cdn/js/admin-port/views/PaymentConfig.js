import "../chunks/rolldown-runtime-nwr4M8im.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElText } from "../chunks/css-BD-MaUtp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { computed, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, toDisplayString, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { r as publicUrl } from "../chunks/publicUrl-CHeVMCg4.js";
// admin/src/views/modules/order/PaymentConfig.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "form-tip" };
// admin/src/views/modules/order/PaymentConfig.vue
var PaymentConfig_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "PaymentConfig",
	setup(__props) {
		/**
		* 支付配置页
		* 配置微信支付、支付宝等支付方式的接口参数
		*/
		const formRef = ref();
		const notifyUrl = computed(() => publicUrl("/order/index/notify"));
		const form = reactive({
			wechat_enabled: false,
			wechat_appid: "",
			wechat_mchid: "",
			wechat_apikey: "",
			wechat_apiv3_key: "",
			wechat_serial_no: "",
			wechat_private_key: "",
			alipay_enabled: false,
			alipay_appid: "",
			alipay_private_key: "",
			alipay_public_key: "",
			alipay_sign_type: "RSA2",
			order_timeout: 30
		});
		const originalForm = reactive({});
		const rules = {
			wechat_appid: [{
				required: true,
				message: "请输入微信 AppID",
				trigger: "blur"
			}],
			wechat_mchid: [{
				required: true,
				message: "请输入商户号",
				trigger: "blur"
			}],
			wechat_apikey: [{
				required: true,
				message: "请输入 API 密钥",
				trigger: "blur"
			}],
			alipay_appid: [{
				required: true,
				message: "请输入支付宝 AppID",
				trigger: "blur"
			}]
		};
		const handleSubmit = async () => {
			if (!formRef.value) return;
			formRef.value.validate(async (valid) => {
				if (valid) try {
					await request.post("/orderpayment/savePayConfig", form);
					ElMessage.success("配置保存成功");
					Object.assign(originalForm, form);
				} catch (error) {
					ElMessage.error("保存失败");
				}
			});
		};
		const handleReset = () => {
			if (!formRef.value) return;
			formRef.value.resetFields();
			Object.assign(form, originalForm);
		};
		const loadConfig = async () => {
			try {
				const res = await request.get("/orderpayment/getPayConfig");
				if (res.data) {
					Object.assign(form, res.data);
					Object.assign(originalForm, form);
				}
			} catch (error) {
				console.error("加载配置失败:", error);
			}
		};
		onMounted(() => {
			loadConfig();
		});
		return (_ctx, _cache) => {
			const _component_el_divider = ElDivider;
			const _component_el_switch = ElSwitch;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_text = ElText;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_input_number = ElInputNumber;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[13] || (_cache[13] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "支付配置"), createElementVNode("span", { class: "card-desc" }, "配置订单系统的支付接口参数")])], -1)])]),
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
							default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("微信支付配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "启用微信支付",
							prop: "wechat_enabled"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.wechat_enabled,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.wechat_enabled = $event)
							}, null, 8, ["modelValue"]), _cache[15] || (_cache[15] = createElementVNode("span", { class: "form-tip" }, "关闭后前台将不显示微信支付选项", -1))]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "AppID",
							prop: "wechat_appid"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.wechat_appid,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.wechat_appid = $event),
								placeholder: "请输入微信公众号/小程序 AppID",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "MchID(商户号)",
							prop: "wechat_mchid"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.wechat_mchid,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.wechat_mchid = $event),
								placeholder: "请输入微信支付商户号",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "API 密钥",
							prop: "wechat_apikey"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.wechat_apikey,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.wechat_apikey = $event),
								type: "password",
								"show-password": "",
								placeholder: "请输入 API 密钥",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "APIv3 密钥",
							prop: "wechat_apiv3_key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.wechat_apiv3_key,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.wechat_apiv3_key = $event),
								type: "password",
								"show-password": "",
								placeholder: "请输入 APIv3 密钥",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "证书序列号",
							prop: "wechat_serial_no"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.wechat_serial_no,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.wechat_serial_no = $event),
								placeholder: "请输入商户证书序列号",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "私钥文件",
							prop: "wechat_private_key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.wechat_private_key,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.wechat_private_key = $event),
								type: "textarea",
								rows: 4,
								placeholder: "请粘贴 apiclient_key.pem 私钥内容",
								style: { "width": "500px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "支付回调地址" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								value: notifyUrl.value,
								disabled: "",
								style: { "width": "500px" }
							}, null, 8, ["value"]), createElementVNode("div", _hoisted_2, [createVNode(_component_el_text, {
								size: "small",
								type: "info"
							}, {
								default: withCtx(() => [_cache[16] || (_cache[16] = createTextVNode(" 请在微信商户后台配置支付回调地址,或直接使用: ", -1)), createElementVNode("b", null, toDisplayString(notifyUrl.value), 1)]),
								_: 1
							})])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("支付宝配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "启用支付宝",
							prop: "alipay_enabled"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.alipay_enabled,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.alipay_enabled = $event)
							}, null, 8, ["modelValue"]), _cache[18] || (_cache[18] = createElementVNode("span", { class: "form-tip" }, "关闭后前台将不显示支付宝支付选项", -1))]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "AppID",
							prop: "alipay_appid"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.alipay_appid,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.alipay_appid = $event),
								placeholder: "请输入支付宝应用 AppID",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "应用私钥",
							prop: "alipay_private_key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.alipay_private_key,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.alipay_private_key = $event),
								type: "password",
								"show-password": "",
								placeholder: "请输入应用私钥",
								style: { "width": "500px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "支付宝公钥",
							prop: "alipay_public_key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.alipay_public_key,
								"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.alipay_public_key = $event),
								type: "password",
								"show-password": "",
								placeholder: "请输入支付宝公钥",
								style: { "width": "500px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "签名类型",
							prop: "alipay_sign_type"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.alipay_sign_type,
								"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.alipay_sign_type = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: "RSA2" }, {
									default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("RSA2(推荐)", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: "RSA" }, {
									default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("RSA", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("通用配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "订单超时时间",
							prop: "order_timeout"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.order_timeout,
								"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.order_timeout = $event),
								min: 5,
								max: 1440,
								style: { "width": "200px" }
							}, null, 8, ["modelValue"]), _cache[22] || (_cache[22] = createElementVNode("span", {
								class: "form-tip",
								style: { "margin-left": "10px" }
							}, "分钟,默认 30 分钟", -1))]),
							_: 1
						}),
						createVNode(_component_el_form_item, null, {
							default: withCtx(() => [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleSubmit
							}, {
								default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("保存配置", -1)])]),
								_: 1
							}), createVNode(_component_el_button, { onClick: handleReset }, {
								default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("重置", -1)])]),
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
}), [["__scopeId", "data-v-ae176741"]]);
export { PaymentConfig_default as default };
