import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, r as ElCheckbox, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, watch, withCtx, withDirectives, withKeys } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Delete, Plus, Search } from "@element-plus/icons-vue";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
// admin/src/views/modules/content/components/FieldConfigEditor.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$3 = { class: "field-config-editor" };
var _hoisted_2$2 = { class: "editor-toolbar" };
var _hoisted_3$2 = {
	key: 0,
	class: "field-list"
};
var _hoisted_4$2 = { class: "field-row" };
var _hoisted_5$1 = { class: "field-name" };
var _hoisted_6$1 = {
	key: 0,
	class: "field-config"
};
var _hoisted_7 = { class: "json-preview" };
// admin/src/views/modules/content/components/FieldConfigEditor.vue
var FieldConfigEditor_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "FieldConfigEditor",
	props: {
		modelValue: {},
		tableName: {}
	},
	emits: ["update:modelValue"],
	setup(__props, { emit: __emit }) {
		const props = __props;
		/** 组件事件定义 */
		const emit = __emit;
		/** 字段列表 */
		const fieldList = ref([]);
		/** 字段加载状态 */
		const fieldsLoading = ref(false);
		/** JSON 预览弹窗是否可见 */
		const showJsonPreview = ref(false);
		/** 计算预览数据：仅输出勾选字段的配置 */
		const previewData = computed(() => {
			const result = {};
			fieldList.value.filter((f) => f.checked).forEach((f) => {
				const config = { type: f.type || "string" };
				if (f.alias) config.alias = f.alias;
				if (f.format) config.format = f.format;
				if (f.default_value) config.default_value = f.default_value;
				result[f.name] = config;
			});
			return result;
		});
		/** 格式化 JSON 输出 */
		const formatJson = (data) => {
			return JSON.stringify(data, null, 2);
		};
		/** 解析外部传入的 modelValue，初始化字段列表 */
		const parseModelValue = (val) => {
			let configObj = {};
			if (typeof val === "string") {
				if (val.trim()) try {
					configObj = JSON.parse(val);
				} catch {
					configObj = {};
				}
			} else if (val && typeof val === "object") configObj = val;
			if (fieldList.value.length > 0) fieldList.value.forEach((field) => {
				if (configObj[field.name]) {
					const cfg = configObj[field.name];
					field.checked = true;
					field.alias = cfg.alias || "";
					field.type = cfg.type || "string";
					field.format = cfg.format || "";
					field.default_value = cfg.default_value || "";
				} else field.checked = false;
			});
			else if (Object.keys(configObj).length > 0) fieldList.value = Object.entries(configObj).map(([name, cfg]) => ({
				name,
				checked: true,
				alias: cfg.alias || "",
				type: cfg.type || "string",
				format: cfg.format || "",
				default_value: cfg.default_value || "",
				custom: false
			}));
		};
		/** 监听 modelValue 变化，初始化字段配置 */
		watch(() => props.modelValue, (newVal) => {
			if (newVal) parseModelValue(newVal);
		}, { immediate: true });
		/** 字段变更时向外 emit 更新 */
		const handleFieldChange = () => {
			emit("update:modelValue", JSON.stringify(previewData.value));
		};
		/** 获取数据表字段列表 */
		const loadTableFields = async () => {
			if (!props.tableName) {
				ElMessage.warning("请先选择关联数据表");
				return;
			}
			fieldsLoading.value = true;
			try {
				const fields = (await request.get("/content/api-rules/tableFields", { params: { table_name: props.tableName } })).data || [];
				const existingMap = /* @__PURE__ */ new Map();
				fieldList.value.forEach((f) => existingMap.set(f.name, f));
				const newList = fields.map((name) => {
					const existing = existingMap.get(name);
					if (existing) {
						existingMap.delete(name);
						return existing;
					}
					return {
						name,
						checked: false,
						alias: "",
						type: "string",
						format: "",
						default_value: "",
						custom: false
					};
				});
				existingMap.forEach((f) => {
					if (f.custom) newList.push(f);
				});
				fieldList.value = newList;
				ElMessage.success(`已获取 ${fields.length} 个字段`);
			} catch (error) {
				console.error(error);
				ElMessage.error("获取表字段失败");
			} finally {
				fieldsLoading.value = false;
			}
		};
		/** 添加自定义字段 */
		const addCustomField = () => {
			fieldList.value.push({
				name: "",
				checked: true,
				alias: "",
				type: "string",
				format: "",
				default_value: "",
				custom: true
			});
		};
		/** 删除字段 */
		const removeField = (index) => {
			fieldList.value.splice(index, 1);
			handleFieldChange();
		};
		/** 监听 tableName 变化时清空字段列表 */
		watch(() => props.tableName, () => {
			fieldList.value = [];
			handleFieldChange();
		});
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_checkbox = ElCheckbox;
			const _component_el_icon = ElIcon;
			const _component_el_input = ElInput;
			const _component_el_col = ElCol;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_row = ElRow;
			const _component_el_dialog = ElDialog;
			return openBlock(), createElementBlock("div", _hoisted_1$3, [
				createCommentVNode(" 顶部操作栏 "),
				createElementVNode("div", _hoisted_2$2, [
					createVNode(_component_el_button, {
						type: "primary",
						size: "small",
						onClick: loadTableFields,
						loading: fieldsLoading.value
					}, {
						default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode(" 获取表字段 ", -1)])]),
						_: 1
					}, 8, ["loading"]),
					createVNode(_component_el_button, {
						size: "small",
						onClick: addCustomField
					}, {
						default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode(" 添加自定义字段 ", -1)])]),
						_: 1
					}),
					createVNode(_component_el_button, {
						size: "small",
						onClick: _cache[0] || (_cache[0] = ($event) => showJsonPreview.value = true)
					}, {
						default: withCtx(() => [..._cache[4] || (_cache[4] = [createTextVNode(" 预览JSON ", -1)])]),
						_: 1
					})
				]),
				createCommentVNode(" 字段列表 "),
				fieldList.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_3$2, [(openBlock(true), createElementBlock(Fragment, null, renderList(fieldList.value, (field, index) => {
					return openBlock(), createElementBlock("div", {
						key: index,
						class: "field-item"
					}, [
						createCommentVNode(" 字段勾选行 "),
						createElementVNode("div", _hoisted_4$2, [createVNode(_component_el_checkbox, {
							modelValue: field.checked,
							"onUpdate:modelValue": ($event) => field.checked = $event,
							onChange: handleFieldChange
						}, {
							default: withCtx(() => [createElementVNode("span", _hoisted_5$1, toDisplayString(field.name), 1)]),
							_: 2
						}, 1032, ["modelValue", "onUpdate:modelValue"]), createVNode(_component_el_button, {
							type: "danger",
							size: "small",
							link: "",
							onClick: ($event) => removeField(index),
							title: "删除字段"
						}, {
							default: withCtx(() => [createVNode(_component_el_icon, null, {
								default: withCtx(() => [createVNode(unref(Delete))]),
								_: 1
							})]),
							_: 1
						}, 8, ["onClick"])]),
						createCommentVNode(" 勾选后展开的配置项 "),
						field.checked ? (openBlock(), createElementBlock("div", _hoisted_6$1, [createVNode(_component_el_row, { gutter: 12 }, {
							default: withCtx(() => [
								createVNode(_component_el_col, { span: 6 }, {
									default: withCtx(() => [_cache[5] || (_cache[5] = createElementVNode("div", { class: "config-label" }, "别名", -1)), createVNode(_component_el_input, {
										modelValue: field.alias,
										"onUpdate:modelValue": ($event) => field.alias = $event,
										placeholder: "字段别名",
										size: "small",
										onInput: handleFieldChange
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024),
								createVNode(_component_el_col, { span: 6 }, {
									default: withCtx(() => [_cache[6] || (_cache[6] = createElementVNode("div", { class: "config-label" }, "类型", -1)), createVNode(_component_el_select, {
										modelValue: field.type,
										"onUpdate:modelValue": ($event) => field.type = $event,
										placeholder: "字段类型",
										size: "small",
										style: { "width": "100%" },
										onChange: handleFieldChange
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "string（字符串）",
												value: "string"
											}),
											createVNode(_component_el_option, {
												label: "number（数字）",
												value: "number"
											}),
											createVNode(_component_el_option, {
												label: "boolean（布尔）",
												value: "boolean"
											}),
											createVNode(_component_el_option, {
												label: "date（日期）",
												value: "date"
											})
										]),
										_: 1
									}, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024),
								createVNode(_component_el_col, { span: 6 }, {
									default: withCtx(() => [_cache[7] || (_cache[7] = createElementVNode("div", { class: "config-label" }, "格式化", -1)), createVNode(_component_el_input, {
										modelValue: field.format,
										"onUpdate:modelValue": ($event) => field.format = $event,
										placeholder: "如：YYYY-MM-DD",
										size: "small",
										onInput: handleFieldChange
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024),
								createVNode(_component_el_col, { span: 6 }, {
									default: withCtx(() => [_cache[8] || (_cache[8] = createElementVNode("div", { class: "config-label" }, "默认值", -1)), createVNode(_component_el_input, {
										modelValue: field.default_value,
										"onUpdate:modelValue": ($event) => field.default_value = $event,
										placeholder: "默认值",
										size: "small",
										onInput: handleFieldChange
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024)
							]),
							_: 2
						}, 1024)])) : createCommentVNode("v-if", true)
					]);
				}), 128))])) : (openBlock(), createElementBlock(Fragment, { key: 1 }, [createCommentVNode(" 空状态提示 "), _cache[9] || (_cache[9] = createElementVNode("div", { class: "empty-tip" }, " 暂无字段，请点击「获取表字段」或「添加自定义字段」 ", -1))], 2112)),
				createCommentVNode(" JSON 预览弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: showJsonPreview.value,
					"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => showJsonPreview.value = $event),
					title: "JSON 预览",
					width: "600px",
					"append-to-body": ""
				}, {
					default: withCtx(() => [createElementVNode("pre", _hoisted_7, toDisplayString(formatJson(previewData.value)), 1)]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-7956e5f7"]]);
// admin/src/views/modules/content/components/FilterConfigEditor.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$2 = { class: "filter-config-editor" };
var _hoisted_2$1 = { class: "editor-toolbar" };
var _hoisted_3$1 = {
	key: 0,
	class: "visual-editor"
};
var _hoisted_4$1 = {
	key: 0,
	class: "condition-list"
};
var _hoisted_5 = { class: "json-editor" };
var _hoisted_6 = { class: "json-preview" };
// admin/src/views/modules/content/components/FilterConfigEditor.vue
var FilterConfigEditor_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "FilterConfigEditor",
	props: { modelValue: {} },
	emits: ["update:modelValue"],
	setup(__props, { emit: __emit }) {
		const props = __props;
		/** 组件事件定义 */
		const emit = __emit;
		/** 条件列表 */
		const conditions = ref([]);
		/** 是否为 JSON 编辑模式 */
		const isJsonMode = ref(false);
		/** JSON 编辑文本 */
		const jsonText = ref("");
		/** JSON 预览弹窗是否可见 */
		const showJsonPreview = ref(false);
		/** 计算预览数据 */
		const previewData = computed(() => {
			return conditions.value.map((c) => ({
				field: c.field,
				operator: c.operator,
				value: c.value
			}));
		});
		/** 格式化 JSON 输出 */
		const formatJson = (data) => {
			return JSON.stringify(data, null, 2);
		};
		/** 解析外部传入的 modelValue，初始化条件列表 */
		const parseModelValue = (val) => {
			let configArr = [];
			if (typeof val === "string") {
				if (val.trim()) try {
					const parsed = JSON.parse(val);
					configArr = Array.isArray(parsed) ? parsed : [];
				} catch {
					configArr = [];
				}
			} else if (val && typeof val === "object") configArr = Array.isArray(val) ? val : [];
			if (configArr.length > 0) conditions.value = configArr.map((item) => ({
				field: item.field || "",
				operator: item.operator || "eq",
				value: item.value || ""
			}));
		};
		/** 监听 modelValue 变化，初始化条件配置 */
		watch(() => props.modelValue, (newVal) => {
			if (newVal) parseModelValue(newVal);
		}, { immediate: true });
		/** 条件变更时向外 emit 更新 */
		const handleConditionChange = () => {
			emit("update:modelValue", JSON.stringify(previewData.value));
		};
		/** 添加条件 */
		const addCondition = () => {
			conditions.value.push({
				field: "",
				operator: "eq",
				value: ""
			});
			handleConditionChange();
		};
		/** 删除条件 */
		const removeCondition = (index) => {
			conditions.value.splice(index, 1);
			handleConditionChange();
		};
		/** 切换编辑模式 */
		const toggleEditMode = () => {
			if (!isJsonMode.value) jsonText.value = formatJson(previewData.value);
			else try {
				const parsed = JSON.parse(jsonText.value);
				if (Array.isArray(parsed)) conditions.value = parsed.map((item) => ({
					field: item.field || "",
					operator: item.operator || "eq",
					value: item.value || ""
				}));
				else {
					ElMessage.warning("JSON 格式不正确，应为数组格式");
					return;
				}
			} catch {
				ElMessage.warning("JSON 格式不合法，请检查后重试");
				return;
			}
			isJsonMode.value = !isJsonMode.value;
		};
		/** JSON 文本编辑时向外 emit 更新 */
		const handleJsonChange = () => {
			emit("update:modelValue", jsonText.value);
		};
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_col = ElCol;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_icon = ElIcon;
			const _component_el_row = ElRow;
			const _component_el_dialog = ElDialog;
			return openBlock(), createElementBlock("div", _hoisted_1$2, [
				createCommentVNode(" 顶部操作栏 "),
				createElementVNode("div", _hoisted_2$1, [
					createVNode(_component_el_button, {
						type: "primary",
						size: "small",
						onClick: addCondition
					}, {
						default: withCtx(() => [..._cache[3] || (_cache[3] = [createTextVNode(" 添加条件 ", -1)])]),
						_: 1
					}),
					createVNode(_component_el_button, {
						size: "small",
						onClick: toggleEditMode
					}, {
						default: withCtx(() => [createTextVNode(toDisplayString(isJsonMode.value ? "切换到可视化编辑" : "切换到JSON编辑"), 1)]),
						_: 1
					}),
					createVNode(_component_el_button, {
						size: "small",
						onClick: _cache[0] || (_cache[0] = ($event) => showJsonPreview.value = true)
					}, {
						default: withCtx(() => [..._cache[4] || (_cache[4] = [createTextVNode(" 预览JSON ", -1)])]),
						_: 1
					})
				]),
				createCommentVNode(" 可视化编辑模式 "),
				!isJsonMode.value ? (openBlock(), createElementBlock("div", _hoisted_3$1, [
					createCommentVNode(" 条件列表 "),
					conditions.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_4$1, [(openBlock(true), createElementBlock(Fragment, null, renderList(conditions.value, (cond, index) => {
						return openBlock(), createElementBlock("div", {
							key: index,
							class: "condition-item"
						}, [createVNode(_component_el_row, {
							gutter: 8,
							align: "middle"
						}, {
							default: withCtx(() => [
								createCommentVNode(" 字段名 "),
								createVNode(_component_el_col, { span: 7 }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: cond.field,
										"onUpdate:modelValue": ($event) => cond.field = $event,
										placeholder: "字段名",
										size: "small",
										onInput: handleConditionChange
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024),
								createCommentVNode(" 操作类型 "),
								createVNode(_component_el_col, { span: 6 }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: cond.operator,
										"onUpdate:modelValue": ($event) => cond.operator = $event,
										placeholder: "操作类型",
										size: "small",
										style: { "width": "100%" },
										onChange: handleConditionChange
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "等于 (=)",
												value: "eq"
											}),
											createVNode(_component_el_option, {
												label: "like",
												value: "like"
											}),
											createVNode(_component_el_option, {
												label: "in",
												value: "in"
											}),
											createVNode(_component_el_option, {
												label: "大于 (>)",
												value: "gt"
											}),
											createVNode(_component_el_option, {
												label: "小于 (<)",
												value: "lt"
											}),
											createVNode(_component_el_option, {
												label: "大于等于 (>=)",
												value: "gte"
											}),
											createVNode(_component_el_option, {
												label: "小于等于 (<=)",
												value: "lte"
											})
										]),
										_: 1
									}, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024),
								createCommentVNode(" 值 "),
								createVNode(_component_el_col, { span: 8 }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: cond.value,
										"onUpdate:modelValue": ($event) => cond.value = $event,
										placeholder: "值，动态参数用 {{param}}",
										size: "small",
										onInput: handleConditionChange
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 2
								}, 1024),
								createCommentVNode(" 删除按钮 "),
								createVNode(_component_el_col, {
									span: 3,
									class: "condition-action"
								}, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => removeCondition(index),
										title: "删除条件"
									}, {
										default: withCtx(() => [createVNode(_component_el_icon, null, {
											default: withCtx(() => [createVNode(unref(Delete))]),
											_: 1
										})]),
										_: 1
									}, 8, ["onClick"])]),
									_: 2
								}, 1024)
							]),
							_: 2
						}, 1024)]);
					}), 128))])) : (openBlock(), createElementBlock(Fragment, { key: 1 }, [createCommentVNode(" 空状态提示 "), _cache[5] || (_cache[5] = createElementVNode("div", { class: "empty-tip" }, " 暂无条件，请点击「添加条件」 ", -1))], 2112)),
					createCommentVNode(" 使用提示 "),
					_cache[6] || (_cache[6] = createElementVNode("div", { class: "editor-hint" }, [
						createTextVNode(" 动态参数使用 "),
						createElementVNode("code", { textContent: "{{param}}" }),
						createTextVNode(" 格式输入，如 "),
						createElementVNode("code", { textContent: "{{category_id}}" })
					], -1))
				])) : (openBlock(), createElementBlock(Fragment, { key: 1 }, [createCommentVNode(" JSON 编辑模式 "), createElementVNode("div", _hoisted_5, [createVNode(_component_el_input, {
					modelValue: jsonText.value,
					"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => jsonText.value = $event),
					type: "textarea",
					rows: 8,
					placeholder: "请输入 JSON 格式的过滤条件配置",
					onInput: handleJsonChange
				}, null, 8, ["modelValue"]), _cache[7] || (_cache[7] = createElementVNode("div", { class: "editor-hint" }, " 请确保输入合法的 JSON 格式，格式为数组：[{\"field\": \"字段名\", \"operator\": \"eq\", \"value\": \"值\"}] ", -1))])], 2112)),
				createCommentVNode(" JSON 预览弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: showJsonPreview.value,
					"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => showJsonPreview.value = $event),
					title: "JSON 预览",
					width: "600px",
					"append-to-body": ""
				}, {
					default: withCtx(() => [createElementVNode("pre", _hoisted_6, toDisplayString(formatJson(previewData.value)), 1)]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-8e668f9a"]]);
// admin/src/views/modules/content/ApiRuleForm.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$1 = {
	key: 0,
	class: "form-tip"
};
// admin/src/views/modules/content/ApiRuleForm.vue
var ApiRuleForm_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ApiRuleForm",
	props: {
		visible: { type: Boolean },
		ruleId: {}
	},
	emits: ["update:visible", "success"],
	setup(__props, { emit: __emit }) {
		const props = __props;
		/** 组件事件定义 */
		const emit = __emit;
		/** 表单引用 */
		const formRef = ref();
		/** 提交加载状态 */
		const submitLoading = ref(false);
		/** 详情加载状态 */
		const detailLoading = ref(false);
		/** 表单数据 */
		const form = reactive({
			name: "",
			rule_key: "",
			table_name: "content",
			description: "",
			field_mode: "whitelist",
			output_fields: "",
			filter_conditions: "",
			order_rule: "id DESC",
			page_size: 10,
			max_page_size: 100,
			allow_detail: 1,
			use_detail_fields: 0,
			detail_fields: "",
			enable_cache: 0,
			cache_ttl: 300,
			sort: 0,
			status: 1
		});
		/** 表单校验规则 */
		const rules = {
			name: [{
				required: true,
				message: "请输入规则名称",
				trigger: "blur"
			}],
			rule_key: [{
				required: true,
				message: "请输入规则标识",
				trigger: "blur"
			}],
			table_name: [{
				required: true,
				message: "请选择关联数据表",
				trigger: "change"
			}]
		};
		/** 重置表单为默认值 */
		const resetForm = () => {
			Object.assign(form, {
				name: "",
				rule_key: "",
				table_name: "content",
				description: "",
				field_mode: "whitelist",
				output_fields: "",
				filter_conditions: "",
				order_rule: "id DESC",
				page_size: 10,
				max_page_size: 100,
				allow_detail: 1,
				use_detail_fields: 0,
				detail_fields: "",
				enable_cache: 0,
				cache_ttl: 300,
				sort: 0,
				status: 1
			});
		};
		/** 加载规则详情（编辑模式） */
		const loadDetail = async (id) => {
			detailLoading.value = true;
			try {
				const data = (await request.get(`/content/api-rules/detail/${id}`)).data;
				if (data) Object.assign(form, {
					name: data.name || "",
					rule_key: data.rule_key || "",
					table_name: data.table_name || "content",
					description: data.description || "",
					field_mode: data.field_mode || "whitelist",
					output_fields: data.output_fields || "",
					filter_conditions: data.filter_conditions || "",
					order_rule: data.order_rule || "id DESC",
					page_size: data.page_size || 10,
					max_page_size: data.max_page_size || 100,
					allow_detail: data.allow_detail ?? 1,
					use_detail_fields: data.detail_fields ? 1 : 0,
					detail_fields: data.detail_fields || "",
					enable_cache: data.enable_cache ?? 0,
					cache_ttl: data.cache_ttl ?? 300,
					sort: data.sort ?? 0,
					status: data.status ?? 1
				});
			} catch (error) {
				console.error(error);
			} finally {
				detailLoading.value = false;
			}
		};
		/** 监听 ruleId 变化，编辑时加载详情 */
		watch(() => props.ruleId, (newId) => {
			if (newId && props.visible) loadDetail(newId);
		}, { immediate: true });
		/** 监听弹窗打开，新增时重置表单 */
		watch(() => props.visible, (val) => {
			if (val && !props.ruleId) resetForm();
		});
		/** 关闭弹窗 */
		const handleClose = () => {
			emit("update:visible", false);
		};
		/** 提交表单 */
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (!valid) return;
				submitLoading.value = true;
				try {
					if (props.ruleId) await request.post(`/content/api-rules/edit/${props.ruleId}`, form);
					else await request.post("/content/api-rules/add", form);
					ElMessage.success(props.ruleId ? "编辑成功" : "新增成功");
					handleClose();
					emit("success");
				} catch (error) {
					console.error(error);
				} finally {
					submitLoading.value = false;
				}
			});
		};
		return (_ctx, _cache) => {
			const _component_el_divider = ElDivider;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_form = ElForm;
			const _component_el_button = ElButton;
			const _component_el_dialog = ElDialog;
			const _directive_loading = vLoading;
			return openBlock(), createBlock(_component_el_dialog, {
				"model-value": __props.visible,
				title: __props.ruleId ? "编辑规则" : "新增规则",
				width: "800px",
				"destroy-on-close": "",
				onClose: handleClose
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: handleClose }, {
					default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit,
					loading: submitLoading.value
				}, {
					default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("确定", -1)])]),
					_: 1
				}, 8, ["loading"])]),
				default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "140px"
				}, {
					default: withCtx(() => [
						createCommentVNode(" ==================== 基本信息 ==================== "),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("基本信息", -1)])]),
							_: 1
						}),
						createCommentVNode(" 规则名称 "),
						createVNode(_component_el_form_item, {
							label: "规则名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name = $event),
								placeholder: "请输入规则名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 规则标识 "),
						createVNode(_component_el_form_item, {
							label: "规则标识",
							prop: "rule_key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.rule_key,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.rule_key = $event),
								placeholder: "请输入规则标识，如：article_list",
								disabled: !!__props.ruleId
							}, null, 8, ["modelValue", "disabled"]), __props.ruleId ? (openBlock(), createElementBlock("div", _hoisted_1$1, "编辑时规则标识不可修改")) : createCommentVNode("v-if", true)]),
							_: 1
						}),
						createCommentVNode(" 关联数据表 "),
						createVNode(_component_el_form_item, {
							label: "关联数据表",
							prop: "table_name"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.table_name,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.table_name = $event),
								placeholder: "请选择数据表",
								style: { "width": "100%" }
							}, {
								default: withCtx(() => [createVNode(_component_el_option, {
									label: "content（内容表）",
									value: "content"
								}), createVNode(_component_el_option, {
									label: "category（分类表）",
									value: "category"
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 规则描述 "),
						createVNode(_component_el_form_item, {
							label: "规则描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.description = $event),
								type: "textarea",
								rows: 3,
								placeholder: "请输入规则描述"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" ==================== 列表接口配置 ==================== "),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("列表接口配置", -1)])]),
							_: 1
						}),
						createCommentVNode(" 字段选择模式 "),
						createVNode(_component_el_form_item, {
							label: "字段选择模式",
							prop: "field_mode"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.field_mode,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.field_mode = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: "whitelist" }, {
									default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("白名单（仅返回勾选字段）", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: "blacklist" }, {
									default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("黑名单（排除勾选字段）", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 字段配置编辑器 "),
						createVNode(_component_el_form_item, { label: "字段配置" }, {
							default: withCtx(() => [createVNode(FieldConfigEditor_default, {
								modelValue: form.output_fields,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.output_fields = $event),
								"table-name": form.table_name
							}, null, 8, ["modelValue", "table-name"])]),
							_: 1
						}),
						createCommentVNode(" 查询条件配置编辑器 "),
						createVNode(_component_el_form_item, { label: "查询条件配置" }, {
							default: withCtx(() => [createVNode(FilterConfigEditor_default, {
								modelValue: form.filter_conditions,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.filter_conditions = $event)
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 排序规则 "),
						createVNode(_component_el_form_item, {
							label: "排序规则",
							prop: "order_rule"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.order_rule,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.order_rule = $event),
								placeholder: "默认：id DESC"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 默认每页数量 "),
						createVNode(_component_el_form_item, {
							label: "默认每页数量",
							prop: "page_size"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.page_size,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.page_size = $event),
								min: 1,
								max: 200
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 最大每页数量 "),
						createVNode(_component_el_form_item, {
							label: "最大每页数量",
							prop: "max_page_size"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.max_page_size,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.max_page_size = $event),
								min: 1,
								max: 500
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" ==================== 详情接口配置 ==================== "),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("详情接口配置", -1)])]),
							_: 1
						}),
						createCommentVNode(" 是否允许详情查询 "),
						createVNode(_component_el_form_item, {
							label: "允许详情查询",
							prop: "allow_detail"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.allow_detail,
								"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.allow_detail = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 使用独立详情字段配置 "),
						createVNode(_component_el_form_item, {
							label: "独立详情字段",
							prop: "use_detail_fields"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.use_detail_fields,
								"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.use_detail_fields = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"]), _cache[22] || (_cache[22] = createElementVNode("div", { class: "form-tip" }, "关闭时详情接口复用列表字段配置", -1))]),
							_: 1
						}),
						createCommentVNode(" 独立详情字段编辑器（条件显示） "),
						form.use_detail_fields === 1 ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "详情字段配置"
						}, {
							default: withCtx(() => [createVNode(FieldConfigEditor_default, {
								modelValue: form.detail_fields,
								"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.detail_fields = $event),
								"table-name": form.table_name
							}, null, 8, ["modelValue", "table-name"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createCommentVNode(" ==================== 高级配置 ==================== "),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("高级配置", -1)])]),
							_: 1
						}),
						createCommentVNode(" 是否启用缓存 "),
						createVNode(_component_el_form_item, {
							label: "启用缓存",
							prop: "enable_cache"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.enable_cache,
								"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.enable_cache = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 缓存时间 "),
						form.enable_cache === 1 ? (openBlock(), createBlock(_component_el_form_item, {
							key: 1,
							label: "缓存时间（秒）",
							prop: "cache_ttl"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.cache_ttl,
								"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => form.cache_ttl = $event),
								min: 0,
								max: 86400
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createCommentVNode(" 排序值 "),
						createVNode(_component_el_form_item, {
							label: "排序值",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => form.sort = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createCommentVNode(" 状态 "),
						createVNode(_component_el_form_item, {
							label: "状态",
							prop: "status"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.status,
								"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => form.status = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])), [[_directive_loading, detailLoading.value]])]),
				_: 1
			}, 8, ["model-value", "title"]);
		};
	}
}), [["__scopeId", "data-v-9ccfb54d"]]);
// admin/src/views/modules/content/ApiRuleList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = { class: "pagination-area" };
// admin/src/views/modules/content/ApiRuleList.vue
var ApiRuleList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ApiRuleList",
	setup(__props) {
		const tableData = ref([]);
		/** 数据总条数 */
		const total = ref(0);
		/** 加载状态 */
		const loading = ref(false);
		/** 查询表单参数 */
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: "",
			status: ""
		});
		/** 表单弹窗是否可见 */
		const formVisible = ref(false);
		/** 当前编辑的规则ID，0表示新增 */
		const currentRuleId = ref(0);
		/** 加载列表数据 */
		const loadData = async () => {
			loading.value = true;
			try {
				const res = await request.get("/content/api-rules", { params: {
					page: queryForm.page,
					limit: queryForm.limit,
					keyword: queryForm.keyword,
					status: queryForm.status
				} });
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		};
		/** 重置查询条件 */
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.page = 1;
			loadData();
		};
		/** 新增规则 */
		const handleAdd = () => {
			currentRuleId.value = 0;
			formVisible.value = true;
		};
		/** 编辑规则 */
		const handleEdit = (row) => {
			currentRuleId.value = row.id;
			formVisible.value = true;
		};
		/** 切换规则状态 */
		const handleToggleStatus = async (row) => {
			try {
				await request.post(`/content/api-rules/toggleStatus/${row.id}`);
				ElMessage.success("状态切换成功");
			} catch (error) {
				row.status = row.status === 1 ? 0 : 1;
				console.error(error);
			}
		};
		/** 复制规则 */
		const handleCopy = async (row) => {
			try {
				await ElMessageBox.confirm(`确定要复制规则「${row.name}」吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/content/api-rules/copy/${row.id}`);
				ElMessage.success("复制成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/** 删除规则 */
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm(`确定要删除规则「${row.name}」吗？删除后不可恢复。`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/content/api-rules/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/** 页面挂载时加载数据 */
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_switch = ElSwitch;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[6] || (_cache[6] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "API规则管理"), createElementVNode("span", { class: "card-desc" }, "管理内容API接口规则，配置字段、查询条件与缓存策略")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[5] || (_cache[5] = createTextVNode("新增规则 ", -1))]),
						_: 1
					})), [[_directive_permission, "content-api-rules:add"]])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_3, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.keyword,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.keyword = $event),
										placeholder: "搜索规则名称/规则标识",
										clearable: "",
										"prefix-icon": unref(Search),
										style: { "width": "240px" },
										onKeyup: withKeys(loadData, ["enter"])
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.status = $event),
										placeholder: "状态",
										clearable: "",
										style: { "width": "110px" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: ""
											}),
											createVNode(_component_el_option, {
												label: "启用",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "禁用",
												value: 0
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: loadData
									}, {
										default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: resetQuery }, {
										default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"])]),
						withDirectives((openBlock(), createBlock(_component_el_table, {
							data: tableData.value,
							style: { "width": "100%" },
							stripe: ""
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									prop: "id",
									label: "ID",
									width: "70",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "name",
									label: "规则名称",
									"min-width": "150",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "rule_key",
									label: "规则标识",
									"min-width": "150",
									"show-overflow-tooltip": ""
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: "info",
										effect: "plain"
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.rule_key), 1)]),
										_: 2
									}, 1024)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "table_name",
									label: "数据表",
									width: "120",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, { effect: "plain" }, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.table_name), 1)]),
										_: 2
									}, 1024)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [withDirectives(createVNode(_component_el_switch, {
										modelValue: row.status,
										"onUpdate:modelValue": ($event) => row.status = $event,
										"active-value": 1,
										"inactive-value": 0,
										onChange: ($event) => handleToggleStatus(row)
									}, null, 8, [
										"modelValue",
										"onUpdate:modelValue",
										"onChange"
									]), [[_directive_permission, "content-api-rules:toggleStatus"]])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "sort",
									label: "排序",
									width: "80",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "update_time",
									label: "更新时间",
									"min-width": "170"
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "200",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleEdit(row)
										}, {
											default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "content-api-rules:edit"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "warning",
											size: "small",
											link: "",
											onClick: ($event) => handleCopy(row)
										}, {
											default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("复制", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "content-api-rules:delete"]])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"])), [[_directive_loading, loading.value]]),
						createElementVNode("div", _hoisted_4, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[2] || (_cache[2] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[3] || (_cache[3] = ($event) => queryForm.limit = $event),
							total: total.value,
							layout: "total, sizes, prev, pager, next, jumper",
							"page-sizes": [
								10,
								20,
								50,
								100
							],
							onCurrentChange: loadData,
							onSizeChange: loadData,
							background: ""
						}, null, 8, [
							"current-page",
							"page-size",
							"total"
						])])
					]),
					_: 1
				}),
				createCommentVNode(" 新增/编辑规则弹窗 "),
				createVNode(ApiRuleForm_default, {
					visible: formVisible.value,
					"onUpdate:visible": _cache[4] || (_cache[4] = ($event) => formVisible.value = $event),
					"rule-id": currentRuleId.value,
					onSuccess: loadData
				}, null, 8, ["visible", "rule-id"])
			]);
		};
	}
}), [["__scopeId", "data-v-ee368e2f"]]);
export { ApiRuleList_default as default };
