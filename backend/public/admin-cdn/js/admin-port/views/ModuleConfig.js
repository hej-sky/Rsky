import "../chunks/rolldown-runtime-nwr4M8im.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElText } from "../chunks/css-BD-MaUtp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { Fragment, computed, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, toDisplayString, unref, withCtx } from "vue";
import { useRoute } from "vue-router";
import { ElMessage } from "element-plus";
import { t as useGlobalFrontendDomain } from "../chunks/useGlobalFrontendDomain-D4jxmpLJ.js";
import { n as appUrl } from "../chunks/publicUrl-CHeVMCg4.js";
// admin/src/views/modules/ModuleConfig.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-title-area" };
var _hoisted_4 = { class: "card-title" };
var _hoisted_5 = { class: "form-tip" };
// admin/src/views/modules/ModuleConfig.vue
var ModuleConfig_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ModuleConfig",
	setup(__props) {
		/**
		* 通用模块配置页（用于 feedback 等走 /module/config/:code 通用接口的模块）
		*
		* 行为变更（前端域名升级为"高级覆盖项"）：
		* - 模块 module.json 的 config.frontend_domain 字段仍保留；
		*   非空时作为本模块的"覆盖项"使用（适用少数模块指向不同前台）。
		* - 留空时由后端 FrontendDomain::resolve() 走「全局配置 → 请求头推断」兜底。
		*/
		const route = useRoute();
		const moduleCode = computed(() => {
			const match = route.path.match(/\/module\/([^/]+)/);
			if (match) return match[1];
			return route.params.code || route.params.moduleCode || "";
		});
		const showFrontendConfig = computed(() => {
			return moduleCode.value === "feedback";
		});
		const { globalFrontendDomain, frontendDomainPlaceholder, resolveFrontendDomain, loadGlobalFrontendDomain } = useGlobalFrontendDomain();
		const moduleName = ref("");
		const formRef = ref();
		const form = reactive({
			name: "",
			description: "",
			author: "",
			icon: "",
			sort: 0,
			frontend_domain: "",
			detail_path: "/"
		});
		const originalForm = reactive({});
		const previewUrl = computed(() => {
			return appUrl(`${String(form.detail_path || "").replace(/^\//, "")}123`, resolveFrontendDomain(form.frontend_domain));
		});
		const rules = {
			name: [{
				required: true,
				message: "请输入模块名称",
				trigger: "blur"
			}],
			description: [{
				required: true,
				message: "请输入模块描述",
				trigger: "blur"
			}],
			author: [{
				required: true,
				message: "请输入作者",
				trigger: "blur"
			}],
			icon: [{
				required: true,
				message: "请输入图标名称",
				trigger: "blur"
			}],
			sort: [{
				required: true,
				message: "请输入排序",
				trigger: "blur"
			}, {
				type: "number",
				message: "排序必须为数字",
				trigger: "blur"
			}],
			frontend_domain: [{
				type: "url",
				message: "请输入有效的URL地址（留空则使用全局配置）",
				trigger: "blur"
			}],
			detail_path: [{ required: false }]
		};
		const handleSubmit = async () => {
			if (!formRef.value) return;
			formRef.value.validate(async (valid) => {
				if (valid) try {
					await request.post(`/module/config/${moduleCode.value}`, form);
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
				const [, res] = await Promise.all([loadGlobalFrontendDomain().catch(() => {}), request.get(`/module/config/${moduleCode.value}`)]);
				if (res.data) {
					moduleName.value = res.data.name || "";
					form.name = res.data.name || "";
					form.description = res.data.description || "";
					form.author = res.data.author || "";
					form.icon = res.data.icon || "";
					form.sort = res.data.sort || 0;
					if (res.data.config) {
						form.frontend_domain = res.data.config.frontend_domain || "";
						form.detail_path = res.data.config.detail_path || "/";
					} else {
						form.frontend_domain = "";
						form.detail_path = "/";
					}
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
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_text = ElText;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [createElementVNode("div", _hoisted_3, [createElementVNode("span", _hoisted_4, toDisplayString(moduleName.value) + " - 模块配置", 1), _cache[7] || (_cache[7] = createElementVNode("span", { class: "card-desc" }, "配置模块的基本信息", -1))])])]),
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
							default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("基本信息", -1)])]),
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
							label: "图标",
							prop: "icon"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.icon,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.icon = $event),
								placeholder: "请输入图标名称（Element Plus图标）",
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
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.sort = $event),
								modelModifiers: { number: true },
								type: "number",
								placeholder: "请输入排序数字",
								style: { "width": "200px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						showFrontendConfig.value ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [
							createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("前端访问配置", -1)])]),
								_: 1
							}),
							createCommentVNode("\r\n            高级覆盖项：留空时使用「系统配置 → 前端访问」中的全局 frontend_domain。\r\n            解析优先级详见后端 app\\library\\FrontendDomain::resolve()。\r\n          "),
							createVNode(_component_el_form_item, {
								label: "前端域名（覆盖项）",
								prop: "frontend_domain"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.frontend_domain,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.frontend_domain = $event),
									placeholder: unref(frontendDomainPlaceholder),
									clearable: "",
									style: { "width": "400px" }
								}, null, 8, ["modelValue", "placeholder"]), createElementVNode("div", _hoisted_5, [createVNode(_component_el_text, {
									size: "small",
									type: "info"
								}, {
									default: withCtx(() => [_cache[10] || (_cache[10] = createTextVNode(" 留空则使用全局配置：", -1)), createElementVNode("b", null, toDisplayString(unref(globalFrontendDomain) || "（未配置）"), 1)]),
									_: 1
								})])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "详情页路径",
								prop: "detail_path"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.detail_path,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.detail_path = $event),
									placeholder: "请输入详情页路径，如 /feedback/show/",
									style: { "width": "400px" }
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "预览" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									value: previewUrl.value,
									disabled: "",
									style: { "width": "500px" },
									placeholder: "预览生成的完整URL"
								}, null, 8, ["value"])]),
								_: 1
							})
						], 64)) : createCommentVNode("v-if", true),
						createVNode(_component_el_form_item, null, {
							default: withCtx(() => [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleSubmit
							}, {
								default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("保存配置", -1)])]),
								_: 1
							}), createVNode(_component_el_button, { onClick: handleReset }, {
								default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("重置", -1)])]),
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
}), [["__scopeId", "data-v-0b5437f9"]]);
export { ModuleConfig_default as default };
