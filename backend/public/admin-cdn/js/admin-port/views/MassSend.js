import "../chunks/rolldown-runtime-nwr4M8im.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, openBlock, reactive, ref, unref, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { Promotion } from "@element-plus/icons-vue";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/MassSend.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "tips-area" };
// admin/src/views/modules/wechat/MassSend.vue
var MassSend_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "MassSend",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const sending = ref(false);
		const form = reactive({
			msg_type: "text",
			content: "",
			media_id: ""
		});
		const handleSend = async () => {
			if (form.msg_type === "text" && !form.content) {
				ElMessage.warning("请输入发送内容");
				return;
			}
			if (form.msg_type === "image" && !form.media_id) {
				ElMessage.warning("请输入MediaID");
				return;
			}
			await requireWechatApi(async () => {
				sending.value = true;
				try {
					await request.post("/masssend/send", {
						msg_type: form.msg_type,
						content: form.content,
						media_id: form.media_id
					});
					ElMessage.success("发送成功");
					form.content = "";
					form.media_id = "";
				} catch (error) {
					ElMessage.error(error.message || "发送失败");
				} finally {
					sending.value = false;
				}
			});
		};
		return (_ctx, _cache) => {
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_alert = ElAlert;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[3] || (_cache[3] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "群发消息"), createElementVNode("span", { class: "card-desc" }, "向所有已关注粉丝推送消息")])], -1)])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					"label-width": "100px",
					class: "send-form"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, { label: "消息类型" }, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.msg_type,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.msg_type = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: "text" }, {
									default: withCtx(() => [..._cache[4] || (_cache[4] = [createTextVNode("文本消息", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: "image" }, {
									default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("图片消息", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						form.msg_type === "text" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "发送内容"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.content,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.content = $event),
								type: "textarea",
								rows: 6,
								placeholder: "请输入要发送的文本内容"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						form.msg_type === "image" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 1,
							label: "MediaID"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.media_id,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.media_id = $event),
								placeholder: "请输入素材MediaID"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createVNode(_component_el_form_item, null, {
							default: withCtx(() => [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleSend,
								loading: sending.value,
								size: "large"
							}, {
								default: withCtx(() => [createVNode(_component_el_icon, null, {
									default: withCtx(() => [createVNode(unref(Promotion))]),
									_: 1
								}), _cache[6] || (_cache[6] = createTextVNode("立即发送 ", -1))]),
								_: 1
							}, 8, ["loading"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"]), createElementVNode("div", _hoisted_2, [createVNode(_component_el_alert, {
					title: "发送提示",
					type: "info",
					closable: false,
					"show-icon": ""
				}, {
					default: withCtx(() => [..._cache[7] || (_cache[7] = [
						createElementVNode("p", null, "群发消息将发送给所有已关注的粉丝", -1),
						createElementVNode("p", null, "文本消息直接输入内容即可", -1),
						createElementVNode("p", null, "图片消息需要先上传到微信素材库，获取MediaID后再发送", -1)
					])]),
					_: 1
				})])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-e9416467"]]);
export { MassSend_default as default };
