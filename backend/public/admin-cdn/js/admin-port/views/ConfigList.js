import "../chunks/rolldown-runtime-nwr4M8im.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElText } from "../chunks/css-BD-MaUtp.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage } from "element-plus";
import { Check } from "@element-plus/icons-vue";
import { t as PUBLIC_ORIGIN } from "../chunks/publicUrl-CHeVMCg4.js";
// admin/src/views/ConfigList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "form-tip" };
var _hoisted_4 = { class: "form-tip" };
var _hoisted_5 = { class: "form-tip" };
var _hoisted_6 = { class: "form-tip" };
var _hoisted_7 = { class: "form-tip" };
var _hoisted_8 = { class: "form-tip" };
var _hoisted_9 = { class: "form-tip" };
var _hoisted_10 = { class: "form-tip" };
// admin/src/views/ConfigList.vue
var ConfigList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ConfigList",
	setup(__props) {
		/**
		* 系统配置页面
		*
		* 提供 3 个 tab：
		* 1. 基本设置：站点名称/描述/关键词/邮箱/备案号/版权
		* 2. 上传设置：存储驱动 + 大小/类型限制 + 各驱动独立配置面板
		*    - 本地：占位提示
		*    - 阿里 OSS / 腾讯 COS / 标准 S3：共用 S3 协议面板
		*    - 七牛云：独立面板（含区域下拉、CDN 域名必填）
		* 3. 前端访问：全局 frontend_domain，模块配置页留空时使用
		*
		* 所有配置项统一通过 /config/save 写入（group=cms），通过 /config/list 加载。
		* 后端密钥字段以明文存储（仅依赖管理后台登录鉴权），前端可点击「显示」按钮查看。
		*/
		const activeTab = ref("basic");
		const form = reactive({
			site_name: "",
			site_description: "",
			site_keywords: "",
			admin_email: "",
			icp: "",
			site_copyright: "",
			upload_type: "local",
			upload_max_size: 10,
			upload_allow_ext: "",
			storage_access_key: "",
			storage_secret_key: "",
			storage_endpoint: "",
			storage_region: "",
			storage_bucket: "",
			storage_cdn_domain: "",
			storage_prefix: "images/",
			qiniu_access_key: "",
			qiniu_secret_key: "",
			qiniu_bucket: "",
			qiniu_region: "z0",
			qiniu_cdn_domain: "",
			qiniu_prefix: "images/",
			frontend_domain: ""
		});
		const showS3Panel = computed(() => form.upload_type === "oss" || form.upload_type === "cos" || form.upload_type === "s3");
		const showQiniuPanel = computed(() => form.upload_type === "qiniu");
		const s3PanelTitle = computed(() => {
			switch (form.upload_type) {
				case "oss": return "阿里云 OSS（S3 协议）";
				case "cos": return "腾讯云 COS（S3 协议）";
				case "s3": return "标准 S3 / 飞牛 fnOS";
				default: return "";
			}
		});
		const showS3Secret = ref(false);
		const showQiniuSecret = ref(false);
		const qiniuRegionOptions = [
			{
				label: "华东 (z0)",
				value: "z0"
			},
			{
				label: "华北 (z1)",
				value: "z1"
			},
			{
				label: "华南 (z2)",
				value: "z2"
			},
			{
				label: "北美 (na0)",
				value: "na0"
			},
			{
				label: "东南亚 (as0)",
				value: "as0"
			}
		];
		const autoDetectedDomain = computed(() => PUBLIC_ORIGIN);
		const effectiveDomain = computed(() => {
			const global = (form.frontend_domain || "").trim();
			if (global !== "") return global;
			return autoDetectedDomain.value;
		});
		const loadData = async () => {
			try {
				const res = await request.get("/config/list");
				if (res.data && Array.isArray(res.data)) res.data.forEach((config) => {
					if (config.key in form) {
						let value = config.value;
						if (config.key === "upload_max_size") value = parseInt(value) || 10;
						form[config.key] = value;
					}
				});
			} catch (error) {
				console.error(error);
			}
		};
		const handleSave = async () => {
			try {
				const configData = {
					group: "cms",
					configs: Object.keys(form).map((key) => ({
						key,
						value: String(form[key] ?? "")
					}))
				};
				await request.post("/config/save", configData);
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
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_tab_pane = ElTabPane;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_text = ElText;
			const _component_el_input_number = ElInputNumber;
			const _component_el_divider = ElDivider;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_alert = ElAlert;
			const _component_el_tabs = ElTabs;
			const _component_el_card = ElCard;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[27] || (_cache[27] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "系统配置"), createElementVNode("span", { class: "card-desc" }, "管理系统全局配置参数")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleSave
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Check))]),
						_: 1
					}), _cache[26] || (_cache[26] = createTextVNode("保存配置 ", -1))]),
					_: 1
				})), [[_directive_permission, "config:save"]])])]),
				default: withCtx(() => [createVNode(_component_el_tabs, {
					modelValue: activeTab.value,
					"onUpdate:modelValue": _cache[25] || (_cache[25] = ($event) => activeTab.value = $event),
					type: "border-card"
				}, {
					default: withCtx(() => [
						createCommentVNode(" ============== 基本设置 ============== "),
						createVNode(_component_el_tab_pane, {
							label: "基本设置",
							name: "basic"
						}, {
							default: withCtx(() => [createVNode(_component_el_form, {
								model: form,
								"label-width": "140px",
								class: "config-form"
							}, {
								default: withCtx(() => [
									createVNode(_component_el_form_item, { label: "站点名称" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.site_name,
											"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.site_name = $event),
											placeholder: "请输入站点名称"
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "站点描述" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.site_description,
											"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.site_description = $event),
											type: "textarea",
											rows: 3,
											placeholder: "请输入站点描述"
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "站点关键词" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.site_keywords,
											"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.site_keywords = $event),
											placeholder: "请输入站点关键词，多个用逗号分隔"
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "管理员邮箱" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.admin_email,
											"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.admin_email = $event),
											placeholder: "请输入管理员邮箱"
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "备案号" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.icp,
											"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.icp = $event),
											placeholder: "请输入ICP备案号"
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "版权信息" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.site_copyright,
											"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.site_copyright = $event),
											placeholder: "请输入版权信息"
										}, null, 8, ["modelValue"])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["model"])]),
							_: 1
						}),
						createCommentVNode(" ============== 上传设置 ============== "),
						createVNode(_component_el_tab_pane, {
							label: "上传设置",
							name: "upload"
						}, {
							default: withCtx(() => [createVNode(_component_el_form, {
								model: form,
								"label-width": "160px",
								class: "config-form"
							}, {
								default: withCtx(() => [
									createCommentVNode(" 通用：存储驱动选择 "),
									createVNode(_component_el_form_item, {
										label: "存储驱动",
										prop: "upload_type"
									}, {
										default: withCtx(() => [createVNode(_component_el_radio_group, {
											modelValue: form.upload_type,
											"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.upload_type = $event)
										}, {
											default: withCtx(() => [
												createVNode(_component_el_radio, { value: "local" }, {
													default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("本地存储", -1)])]),
													_: 1
												}),
												createVNode(_component_el_radio, { value: "oss" }, {
													default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("阿里云 OSS", -1)])]),
													_: 1
												}),
												createVNode(_component_el_radio, { value: "cos" }, {
													default: withCtx(() => [..._cache[30] || (_cache[30] = [createTextVNode("腾讯云 COS", -1)])]),
													_: 1
												}),
												createVNode(_component_el_radio, { value: "qiniu" }, {
													default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("七牛云", -1)])]),
													_: 1
												}),
												createVNode(_component_el_radio, { value: "s3" }, {
													default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("标准 S3 / 飞牛", -1)])]),
													_: 1
												})
											]),
											_: 1
										}, 8, ["modelValue"]), createElementVNode("div", _hoisted_3, [createVNode(_component_el_text, {
											size: "small",
											type: "info"
										}, {
											default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode(" 切换驱动后，**保存配置**才会生效。保存前上传接口会继续走当前驱动。 ", -1)])]),
											_: 1
										})])]),
										_: 1
									}),
									createCommentVNode(" 通用：大小/类型限制 "),
									createVNode(_component_el_form_item, { label: "最大文件大小(MB)" }, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.upload_max_size,
											"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.upload_max_size = $event),
											min: 1,
											max: 100,
											style: { "width": "200px" }
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "允许的文件类型" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.upload_allow_ext,
											"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.upload_allow_ext = $event),
											placeholder: "如：jpg,jpeg,png,gif,bmp,webp"
										}, null, 8, ["modelValue"])]),
										_: 1
									}),
									createCommentVNode(" ============== S3 协议面板（OSS / COS / S3）============== "),
									showS3Panel.value ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [
										createVNode(_component_el_divider, { "content-position": "left" }, {
											default: withCtx(() => [createTextVNode(toDisplayString(s3PanelTitle.value), 1)]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "AccessKey" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_access_key,
												"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.storage_access_key = $event),
												placeholder: "访问密钥 ID",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "SecretKey" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_secret_key,
												"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.storage_secret_key = $event),
												type: showS3Secret.value ? "text" : "password",
												placeholder: "访问密钥 Secret",
												clearable: ""
											}, {
												append: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[10] || (_cache[10] = ($event) => showS3Secret.value = !showS3Secret.value) }, {
													default: withCtx(() => [createTextVNode(toDisplayString(showS3Secret.value ? "隐藏" : "显示"), 1)]),
													_: 1
												})]),
												_: 1
											}, 8, ["modelValue", "type"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "Endpoint" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_endpoint,
												"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.storage_endpoint = $event),
												placeholder: "如 https://oss-cn-hangzhou.aliyuncs.com",
												clearable: ""
											}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_4, [createVNode(_component_el_text, {
												size: "small",
												type: "info"
											}, {
												default: withCtx(() => [..._cache[34] || (_cache[34] = [createTextVNode(" 阿里/腾讯/飞牛 必填，标准 AWS S3 留空（SDK 会自动按 region 解析）。 ", -1)])]),
												_: 1
											})])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "Region" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_region,
												"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.storage_region = $event),
												placeholder: "如 cn-hangzhou（标准 AWS 必填）",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, {
											label: "Bucket",
											prop: "storage_bucket"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_bucket,
												"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => form.storage_bucket = $event),
												placeholder: "存储桶名称",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "访问域名(CDN)" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_cdn_domain,
												"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => form.storage_cdn_domain = $event),
												placeholder: "选填，如 https://cdn.example.com",
												clearable: ""
											}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_5, [createVNode(_component_el_text, {
												size: "small",
												type: "info"
											}, {
												default: withCtx(() => [..._cache[35] || (_cache[35] = [createTextVNode(" 配置后，URL 优先使用此域名；留空时用 endpoint + bucket + key 拼出。 ", -1)])]),
												_: 1
											})])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "路径前缀" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.storage_prefix,
												"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => form.storage_prefix = $event),
												placeholder: "如 images/，留空默认 images/",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										})
									], 64)) : createCommentVNode("v-if", true),
									createCommentVNode(" ============== 七牛云面板 ============== "),
									showQiniuPanel.value ? (openBlock(), createElementBlock(Fragment, { key: 1 }, [
										createVNode(_component_el_divider, { "content-position": "left" }, {
											default: withCtx(() => [..._cache[36] || (_cache[36] = [createTextVNode("七牛云", -1)])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "AccessKey" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.qiniu_access_key,
												"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => form.qiniu_access_key = $event),
												placeholder: "七牛 AccessKey",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "SecretKey" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.qiniu_secret_key,
												"onUpdate:modelValue": _cache[19] || (_cache[19] = ($event) => form.qiniu_secret_key = $event),
												type: showQiniuSecret.value ? "text" : "password",
												placeholder: "七牛 SecretKey",
												clearable: ""
											}, {
												append: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[18] || (_cache[18] = ($event) => showQiniuSecret.value = !showQiniuSecret.value) }, {
													default: withCtx(() => [createTextVNode(toDisplayString(showQiniuSecret.value ? "隐藏" : "显示"), 1)]),
													_: 1
												})]),
												_: 1
											}, 8, ["modelValue", "type"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, {
											label: "存储桶",
											prop: "qiniu_bucket"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.qiniu_bucket,
												"onUpdate:modelValue": _cache[20] || (_cache[20] = ($event) => form.qiniu_bucket = $event),
												placeholder: "七牛存储桶名称",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										}),
										createVNode(_component_el_form_item, {
											label: "存储区域",
											prop: "qiniu_region"
										}, {
											default: withCtx(() => [createVNode(_component_el_select, {
												modelValue: form.qiniu_region,
												"onUpdate:modelValue": _cache[21] || (_cache[21] = ($event) => form.qiniu_region = $event),
												placeholder: "请选择区域",
												style: { "width": "320px" }
											}, {
												default: withCtx(() => [(openBlock(), createElementBlock(Fragment, null, renderList(qiniuRegionOptions, (opt) => {
													return createVNode(_component_el_option, {
														key: opt.value,
														label: opt.label,
														value: opt.value
													}, null, 8, ["label", "value"]);
												}), 64))]),
												_: 1
											}, 8, ["modelValue"]), createElementVNode("div", _hoisted_6, [createVNode(_component_el_text, {
												size: "small",
												type: "info"
											}, {
												default: withCtx(() => [..._cache[37] || (_cache[37] = [createTextVNode(" 区域对应七牛上传入口域名，错了会 401。 ", -1)])]),
												_: 1
											})])]),
											_: 1
										}),
										createVNode(_component_el_form_item, {
											label: "访问域名(CDN)",
											prop: "qiniu_cdn_domain"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.qiniu_cdn_domain,
												"onUpdate:modelValue": _cache[22] || (_cache[22] = ($event) => form.qiniu_cdn_domain = $event),
												placeholder: "必填，如 http://cdn.example.com（七牛空间绑定的加速域名）",
												clearable: ""
											}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_7, [createVNode(_component_el_text, {
												size: "small",
												type: "warning"
											}, {
												default: withCtx(() => [..._cache[38] || (_cache[38] = [createTextVNode(" 七牛**必须**配置 CDN 域名，否则无法生成可访问的 URL。 ", -1)])]),
												_: 1
											})])]),
											_: 1
										}),
										createVNode(_component_el_form_item, { label: "路径前缀" }, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.qiniu_prefix,
												"onUpdate:modelValue": _cache[23] || (_cache[23] = ($event) => form.qiniu_prefix = $event),
												placeholder: "如 images/，留空默认 images/",
												clearable: ""
											}, null, 8, ["modelValue"])]),
											_: 1
										})
									], 64)) : createCommentVNode("v-if", true),
									createCommentVNode(" ============== 本地面板提示 ============== "),
									form.upload_type === "local" ? (openBlock(), createElementBlock(Fragment, { key: 2 }, [createVNode(_component_el_divider, { "content-position": "left" }, {
										default: withCtx(() => [..._cache[39] || (_cache[39] = [createTextVNode("本地存储", -1)])]),
										_: 1
									}), createVNode(_component_el_alert, {
										type: "info",
										closable: false,
										title: "本地存储无需额外配置，文件写入 public/storage 目录，通过 /storage/xxx 访问"
									})], 64)) : createCommentVNode("v-if", true)
								]),
								_: 1
							}, 8, ["model"])]),
							_: 1
						}),
						createCommentVNode("\r\n          前端访问设置 tab\r\n          存放全局 frontend_domain，模块配置页「前端域名」输入框留空时会自动使用此值。\r\n          解析逻辑见后端 app\\library\\FrontendDomain::resolve()。\r\n        "),
						createVNode(_component_el_tab_pane, {
							label: "前端访问",
							name: "frontend"
						}, {
							default: withCtx(() => [createVNode(_component_el_form, {
								model: form,
								"label-width": "180px",
								class: "config-form"
							}, {
								default: withCtx(() => [
									createVNode(_component_el_form_item, { label: "全局前端域名" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.frontend_domain,
											"onUpdate:modelValue": _cache[24] || (_cache[24] = ($event) => form.frontend_domain = $event),
											placeholder: "如 https://www.example.com；留空时使用环境变量 APP_URL 或当前请求域名",
											clearable: ""
										}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_8, [createVNode(_component_el_text, {
											size: "small",
											type: "info"
										}, {
											default: withCtx(() => [..._cache[40] || (_cache[40] = [
												createTextVNode(" 这是所有模块默认共享的前台站点域名。优先级：", -1),
												createElementVNode("b", null, "模块级覆盖", -1),
												createTextVNode(" > ", -1),
												createElementVNode("b", null, "本项（全局）", -1),
												createTextVNode(" > ", -1),
												createElementVNode("b", null, "环境变量 APP_URL", -1),
												createTextVNode(" > ", -1),
												createElementVNode("b", null, "当前请求域名", -1),
												createTextVNode("。 ", -1)
											])]),
											_: 1
										})])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "环境变量基址" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											value: autoDetectedDomain.value,
											disabled: "",
											placeholder: "由 VITE_PUBLIC_ORIGIN（开发期回退 VITE_PROXY_TARGET）决定"
										}, null, 8, ["value"]), createElementVNode("div", _hoisted_9, [createVNode(_component_el_text, {
											size: "small",
											type: "info"
										}, {
											default: withCtx(() => [..._cache[41] || (_cache[41] = [createTextVNode(" 构建期环境变量提供的公开访问基址；生产同源部署时为空（即根相对路径）。全局域名留空时，后端使用 backend/.env 的 APP_URL。 ", -1)])]),
											_: 1
										})])]),
										_: 1
									}),
									createVNode(_component_el_form_item, { label: "最终生效值" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											value: effectiveDomain.value,
											disabled: "",
											placeholder: "合并优先级后的最终值"
										}, null, 8, ["value"]), createElementVNode("div", _hoisted_10, [createVNode(_component_el_text, {
											size: "small",
											type: "info"
										}, {
											default: withCtx(() => [..._cache[42] || (_cache[42] = [createTextVNode(" 后端实际使用的域名 = 模块 module.json 覆盖值 > 本项全局值 > APP_URL 环境变量 > 当前请求域名。 ", -1)])]),
											_: 1
										})])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["model"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["modelValue"])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-4c8e7107"]]);
export { ConfigList_default as default };
