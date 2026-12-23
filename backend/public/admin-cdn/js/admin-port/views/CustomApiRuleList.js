import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { C as withInstall, Dn as isString, En as isPromise, M as useIdInjection, P as useNamespace, S as iconPropType, St as isNumber, T as withNoopInstall, _ as ElIcon, a as ElButton, dt as debugWarn, ft as throwError, ht as definePropType, i as ElCard, mt as buildProps, n as request, t as _plugin_vue_export_helper_default, xn as isArray, yt as isBoolean } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, inject, normalizeClass, onMounted, openBlock, provide, reactive, ref, renderList, renderSlot, resolveDirective, resolveDynamicComponent, toDisplayString, unref, vShow, watch, withCtx, withDirectives, withKeys, withModifiers } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { ArrowRight, Plus, Search, VideoPlay } from "@element-plus/icons-vue";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { S as CHANGE_EVENT, w as UPDATE_MODEL_EVENT } from "../chunks/raf-C16XFPqs.js";
import { t as mutable } from "../chunks/typescript-Uxumxbdf.js";
import { t as castArray } from "../chunks/castArray-CaZMO5n0.js";
import { t as ElCollapseTransition } from "../chunks/collapse-transition-CJLyYqA8.js";
// admin/node_modules/element-plus/es/components/collapse/src/collapse.mjs
var emitChangeFn = (value) => isNumber(value) || isString(value) || isArray(value);
/**
* @deprecated Removed after 3.0.0, Use `CollapseProps` instead.
*/
var collapseProps = buildProps({
	/**
	* @description whether to activate accordion mode
	*/
	accordion: Boolean,
	/**
	* @description currently active panel, the type is `string` in accordion mode, otherwise it is `array`
	*/
	modelValue: {
		type: definePropType([
			Array,
			String,
			Number
		]),
		default: () => mutable([])
	},
	/**
	* @description set expand icon position
	*/
	expandIconPosition: {
		type: definePropType([String]),
		default: "right"
	},
	/**
	* @description before-collapse hook before the collapse state changes. If `false` is returned or a `Promise` is returned and then is rejected, will stop collapsing
	*/
	beforeCollapse: { type: definePropType(Function) }
});
var collapseEmits = {
	[UPDATE_MODEL_EVENT]: emitChangeFn,
	[CHANGE_EVENT]: emitChangeFn
};
// admin/node_modules/element-plus/es/components/collapse/src/constants.mjs
var collapseContextKey = Symbol("collapseContextKey");
// admin/node_modules/element-plus/es/components/collapse/src/collapse-item.mjs
/**
* @deprecated Removed after 3.0.0, Use `CollapseItemProps` instead.
*/
var collapseItemProps = buildProps({
	/**
	* @description title of the panel
	*/
	title: {
		type: String,
		default: ""
	},
	/**
	* @description unique identification of the panel
	*/
	name: {
		type: definePropType([String, Number]),
		default: void 0
	},
	/**
	* @description icon of the collapse item
	*/
	icon: {
		type: iconPropType,
		default: ArrowRight
	},
	/**
	* @description disable the collapse item
	*/
	disabled: Boolean
});
// admin/node_modules/element-plus/es/components/collapse/src/use-collapse.mjs
var SCOPE = "ElCollapse";
var useCollapse = (props, emit) => {
	const activeNames = ref(castArray(props.modelValue));
	const setActiveNames = (_activeNames) => {
		activeNames.value = _activeNames;
		const value = props.accordion ? activeNames.value[0] : activeNames.value;
		emit(UPDATE_MODEL_EVENT, value);
		emit(CHANGE_EVENT, value);
	};
	const handleChange = (name) => {
		if (props.accordion) setActiveNames([activeNames.value[0] === name ? "" : name]);
		else {
			const _activeNames = [...activeNames.value];
			const index = _activeNames.indexOf(name);
			if (index > -1) _activeNames.splice(index, 1);
			else _activeNames.push(name);
			setActiveNames(_activeNames);
		}
	};
	const handleItemClick = async (name) => {
		const { beforeCollapse } = props;
		if (!beforeCollapse) {
			handleChange(name);
			return;
		}
		const shouldChange = beforeCollapse(name);
		if (![isPromise(shouldChange), isBoolean(shouldChange)].includes(true)) throwError(SCOPE, "beforeCollapse must return type `Promise<boolean>` or `boolean`");
		if (isPromise(shouldChange)) shouldChange.then((result) => {
			if (result !== false) handleChange(name);
		}).catch((e) => {
			debugWarn(SCOPE, `some error occurred: ${e}`);
		});
		else if (shouldChange) handleChange(name);
	};
	watch(() => props.modelValue, () => activeNames.value = castArray(props.modelValue), { deep: true });
	provide(collapseContextKey, {
		activeNames,
		handleItemClick
	});
	return {
		activeNames,
		setActiveNames
	};
};
var useCollapseDOM = (props) => {
	const ns = useNamespace("collapse");
	return { rootKls: computed(() => [ns.b(), ns.b(`icon-position-${props.expandIconPosition}`)]) };
};
// admin/node_modules/element-plus/es/components/collapse/src/collapse2.mjs
var collapse_default = /* @__PURE__ */ defineComponent({
	name: "ElCollapse",
	__name: "collapse",
	props: collapseProps,
	emits: collapseEmits,
	setup(__props, { expose: __expose, emit: __emit }) {
		const props = __props;
		const { activeNames, setActiveNames } = useCollapse(props, __emit);
		const { rootKls } = useCollapseDOM(props);
		__expose({
			/** @description active names */
			activeNames,
			/** @description set active names */
			setActiveNames
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", { class: normalizeClass(unref(rootKls)) }, [renderSlot(_ctx.$slots, "default")], 2);
		};
	}
});
// admin/node_modules/element-plus/es/components/collapse/src/use-collapse-item.mjs
var useCollapseItem = (props) => {
	const collapse = inject(collapseContextKey);
	const { namespace } = useNamespace("collapse");
	const focusing = ref(false);
	const isClick = ref(false);
	const idInjection = useIdInjection();
	const id = computed(() => idInjection.current++);
	const name = computed(() => {
		return props.name ?? `${namespace.value}-id-${idInjection.prefix}-${unref(id)}`;
	});
	const isActive = computed(() => collapse?.activeNames.value.includes(unref(name)));
	const handleFocus = () => {
		setTimeout(() => {
			if (!isClick.value) focusing.value = true;
			else isClick.value = false;
		}, 50);
	};
	const handleHeaderClick = (e) => {
		if (props.disabled) return;
		if (e.target?.closest("input, textarea, select")) return;
		collapse?.handleItemClick(unref(name));
		focusing.value = false;
		isClick.value = true;
	};
	const handleEnterClick = (e) => {
		if (e.target?.closest("input, textarea, select")) return;
		e.preventDefault();
		collapse?.handleItemClick(unref(name));
	};
	return {
		focusing,
		id,
		isActive,
		handleFocus,
		handleHeaderClick,
		handleEnterClick
	};
};
var useCollapseItemDOM = (props, { focusing, isActive, id }) => {
	const ns = useNamespace("collapse");
	const rootKls = computed(() => [
		ns.b("item"),
		ns.is("active", unref(isActive)),
		ns.is("disabled", props.disabled)
	]);
	const headKls = computed(() => [
		ns.be("item", "header"),
		ns.is("active", unref(isActive)),
		{ focusing: unref(focusing) && !props.disabled }
	]);
	const arrowKls = computed(() => [ns.be("item", "arrow"), ns.is("active", unref(isActive))]);
	return {
		itemTitleKls: computed(() => [ns.be("item", "title")]),
		arrowKls,
		headKls,
		rootKls,
		itemWrapperKls: computed(() => ns.be("item", "wrap")),
		itemContentKls: computed(() => ns.be("item", "content")),
		scopedContentId: computed(() => ns.b(`content-${unref(id)}`)),
		scopedHeadId: computed(() => ns.b(`head-${unref(id)}`))
	};
};
// admin/node_modules/element-plus/es/components/collapse/src/collapse-item.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$2 = [
	"id",
	"aria-expanded",
	"aria-controls",
	"aria-describedby",
	"tabindex",
	"aria-disabled"
];
var _hoisted_2$2 = [
	"id",
	"aria-hidden",
	"aria-labelledby"
];
// admin/node_modules/element-plus/es/components/collapse/src/collapse-item2.mjs
var collapse_item_default = /* @__PURE__ */ defineComponent({
	name: "ElCollapseItem",
	__name: "collapse-item",
	props: collapseItemProps,
	setup(__props, { expose: __expose }) {
		const props = __props;
		const { focusing, id, isActive, handleFocus, handleHeaderClick, handleEnterClick } = useCollapseItem(props);
		const { arrowKls, headKls, rootKls, itemTitleKls, itemWrapperKls, itemContentKls, scopedContentId, scopedHeadId } = useCollapseItemDOM(props, {
			focusing,
			isActive,
			id
		});
		__expose({ 
		/** @description current collapse-item whether active */
isActive });
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", { class: normalizeClass(unref(rootKls)) }, [createElementVNode("div", {
				id: unref(scopedHeadId),
				class: normalizeClass(unref(headKls)),
				"aria-expanded": unref(isActive),
				"aria-controls": unref(scopedContentId),
				"aria-describedby": unref(scopedContentId),
				tabindex: __props.disabled ? void 0 : 0,
				"aria-disabled": __props.disabled,
				role: "button",
				onClick: _cache[0] || (_cache[0] = (...args) => unref(handleHeaderClick) && unref(handleHeaderClick)(...args)),
				onKeydown: _cache[1] || (_cache[1] = withKeys(withModifiers((...args) => unref(handleEnterClick) && unref(handleEnterClick)(...args), ["stop"]), ["space", "enter"])),
				onFocus: _cache[2] || (_cache[2] = (...args) => unref(handleFocus) && unref(handleFocus)(...args)),
				onBlur: _cache[3] || (_cache[3] = ($event) => focusing.value = false)
			}, [createElementVNode("span", { class: normalizeClass(unref(itemTitleKls)) }, [renderSlot(_ctx.$slots, "title", { isActive: unref(isActive) }, () => [createTextVNode(toDisplayString(__props.title), 1)])], 2), renderSlot(_ctx.$slots, "icon", { isActive: unref(isActive) }, () => [createVNode(unref(ElIcon), { class: normalizeClass(unref(arrowKls)) }, {
				default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(__props.icon)))]),
				_: 1
			}, 8, ["class"])])], 42, _hoisted_1$2), createVNode(unref(ElCollapseTransition), null, {
				default: withCtx(() => [withDirectives(createElementVNode("div", {
					id: unref(scopedContentId),
					role: "region",
					class: normalizeClass(unref(itemWrapperKls)),
					"aria-hidden": !unref(isActive),
					"aria-labelledby": unref(scopedHeadId)
				}, [createElementVNode("div", { class: normalizeClass(unref(itemContentKls)) }, [renderSlot(_ctx.$slots, "default")], 2)], 10, _hoisted_2$2), [[vShow, unref(isActive)]])]),
				_: 3
			})], 2);
		};
	}
});
// admin/node_modules/element-plus/es/components/collapse/index.mjs
var ElCollapse = withInstall(collapse_default, { CollapseItem: collapse_item_default });
var ElCollapseItem = withNoopInstall(collapse_item_default);
// admin/src/views/modules/customapi/CustomApiRuleForm.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1$1 = {
	key: 0,
	class: "form-tip"
};
var _hoisted_2$1 = { class: "sql-editor-wrapper" };
var _hoisted_3$1 = { class: "sql-actions" };
var _hoisted_4$1 = { class: "table-ref-area" };
var _hoisted_5$1 = {
	key: 0,
	class: "field-list"
};
var _hoisted_6 = {
	key: 0,
	class: "field-comment"
};
var _hoisted_7 = {
	key: 0,
	class: "test-error"
};
var _hoisted_8 = { key: 1 };
var _hoisted_9 = { class: "test-info" };
var _hoisted_10 = { class: "test-count" };
var paramExample = "{{param}}";
var paramWithDefaultExample = "{{param|default}}";
// admin/src/views/modules/customapi/CustomApiRuleForm.vue
var CustomApiRuleForm_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "CustomApiRuleForm",
	props: {
		visible: { type: Boolean },
		ruleId: {}
	},
	emits: ["update:visible", "success"],
	setup(__props, { emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const formRef = ref();
		const submitLoading = ref(false);
		const detailLoading = ref(false);
		const testLoading = ref(false);
		const testResultVisible = ref(false);
		const testResult = ref({
			data: [],
			columns: [],
			error: ""
		});
		const tableList = ref([]);
		const tableFields = ref([]);
		const selectedTable = ref("");
		const form = reactive({
			name: "",
			rule_key: "",
			sql_template: "",
			cache_enabled: 0,
			cache_ttl: 300,
			max_rows: 1e3,
			status: 1,
			sort: 0,
			description: ""
		});
		const rules = {
			name: [{
				required: true,
				message: "请输入接口名称",
				trigger: "blur"
			}],
			rule_key: [{
				required: true,
				message: "请输入接口标识",
				trigger: "blur"
			}],
			sql_template: [{
				required: true,
				message: "请输入SQL模板",
				trigger: "blur"
			}]
		};
		const resetForm = () => {
			Object.assign(form, {
				name: "",
				rule_key: "",
				sql_template: "",
				cache_enabled: 0,
				cache_ttl: 300,
				max_rows: 1e3,
				status: 1,
				sort: 0,
				description: ""
			});
			tableFields.value = [];
			selectedTable.value = "";
		};
		const loadDetail = async (id) => {
			detailLoading.value = true;
			try {
				const data = (await request.get(`/custom-api-rule/detail/${id}`)).data;
				if (data) Object.assign(form, {
					name: data.name || "",
					rule_key: data.rule_key || "",
					sql_template: data.sql_template || "",
					cache_enabled: data.cache_enabled ?? 0,
					cache_ttl: data.cache_ttl ?? 300,
					max_rows: data.max_rows ?? 1e3,
					status: data.status ?? 1,
					sort: data.sort ?? 0,
					description: data.description || ""
				});
			} catch (error) {
				console.error(error);
			} finally {
				detailLoading.value = false;
			}
		};
		const loadTableList = async () => {
			try {
				const res = await request.get("/custom-api-rule/getTableList");
				tableList.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const handleTableSelect = async (tableName) => {
			if (!tableName) {
				tableFields.value = [];
				return;
			}
			try {
				const res = await request.get("/custom-api-rule/getTableFields", { params: { table_name: tableName } });
				tableFields.value = res.data || [];
			} catch (error) {
				console.error(error);
				tableFields.value = [];
			}
		};
		const insertFieldName = (fieldName) => {
			const textarea = document.querySelector(".sql-textarea textarea");
			if (textarea) {
				const start = textarea.selectionStart;
				const end = textarea.selectionEnd;
				const text = form.sql_template;
				form.sql_template = text.substring(0, start) + fieldName + text.substring(end);
			} else form.sql_template += fieldName;
		};
		const handleTestSql = async () => {
			if (!form.sql_template) {
				ElMessage.warning("请先输入SQL语句");
				return;
			}
			testLoading.value = true;
			try {
				const data = (await request.get("/custom-api-rule/testSql", { params: { sql: form.sql_template } })).data;
				testResult.value = {
					data: data.data || [],
					columns: data.data && data.data.length > 0 ? Object.keys(data.data[0]) : [],
					error: ""
				};
				testResultVisible.value = true;
			} catch (error) {
				testResult.value = {
					data: [],
					columns: [],
					error: error?.response?.data?.message || error?.message || "SQL测试失败"
				};
				testResultVisible.value = true;
			} finally {
				testLoading.value = false;
			}
		};
		watch(() => props.ruleId, (newId) => {
			if (newId && props.visible) loadDetail(newId);
		}, { immediate: true });
		watch(() => props.visible, (val) => {
			if (val && !props.ruleId) resetForm();
			if (val) loadTableList();
		});
		const handleClose = () => {
			emit("update:visible", false);
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (!valid) return;
				submitLoading.value = true;
				try {
					if (props.ruleId) await request.post(`/custom-api-rule/edit/${props.ruleId}`, form);
					else await request.post("/custom-api-rule/add", form);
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
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_collapse_item = ElCollapseItem;
			const _component_el_collapse = ElCollapse;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_tag = ElTag;
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _component_el_alert = ElAlert;
			const _component_el_table_column = ElTableColumn;
			const _component_el_table = ElTable;
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock(Fragment, null, [createVNode(_component_el_dialog, {
				"model-value": __props.visible,
				title: __props.ruleId ? "编辑接口" : "新增接口",
				width: "900px",
				"destroy-on-close": "",
				onClose: handleClose
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: handleClose }, {
					default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit,
					loading: submitLoading.value
				}, {
					default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("确定", -1)])]),
					_: 1
				}, 8, ["loading"])]),
				default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "130px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("基本信息", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "接口名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name = $event),
								placeholder: "请输入接口名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "接口标识",
							prop: "rule_key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.rule_key,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.rule_key = $event),
								placeholder: "请输入接口标识，如：hot_articles",
								disabled: !!__props.ruleId
							}, null, 8, ["modelValue", "disabled"]), __props.ruleId ? (openBlock(), createElementBlock("div", _hoisted_1$1, "编辑时接口标识不可修改")) : createCommentVNode("v-if", true)]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "接口描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.description = $event),
								type: "textarea",
								rows: 2,
								placeholder: "请输入接口描述"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("SQL配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "SQL模板",
							prop: "sql_template"
						}, {
							default: withCtx(() => [
								createElementVNode("div", _hoisted_2$1, [createVNode(_component_el_input, {
									modelValue: form.sql_template,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.sql_template = $event),
									type: "textarea",
									rows: 8,
									placeholder: "请输入SQL查询语句，支持 {{param}} 动态参数\n\n示例：\nSELECT id, title, thumb FROM content WHERE status = {{status|1}} ORDER BY id DESC\nSELECT id, title FROM content WHERE catid = {{catid}} AND title LIKE {{keyword}}",
									class: "sql-textarea"
								}, null, 8, ["modelValue"]), createElementVNode("div", _hoisted_3$1, [createVNode(_component_el_button, {
									type: "success",
									size: "small",
									onClick: handleTestSql,
									loading: testLoading.value
								}, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(VideoPlay))]),
										_: 1
									}), _cache[13] || (_cache[13] = createTextVNode("测试SQL ", -1))]),
									_: 1
								}, 8, ["loading"])])]),
								createElementVNode("div", { class: "form-tip" }, [
									_cache[14] || (_cache[14] = createTextVNode(" 支持动态参数：", -1)),
									createElementVNode("code", null, toDisplayString(paramExample)),
									_cache[15] || (_cache[15] = createTextVNode(" 必填参数，", -1)),
									createElementVNode("code", null, toDisplayString(paramWithDefaultExample)),
									_cache[16] || (_cache[16] = createTextVNode(" 可选参数（带默认值） ", -1))
								]),
								createVNode(_component_el_collapse, { class: "sql-examples-collapse" }, {
									default: withCtx(() => [createVNode(_component_el_collapse_item, {
										title: "SQL模板示例",
										name: "examples"
									}, {
										default: withCtx(() => [..._cache[17] || (_cache[17] = [
											createElementVNode("div", { class: "sql-example-item" }, [createElementVNode("code", null, "SELECT content FROM content WHERE id= {{id|1}}")], -1),
											createElementVNode("div", { class: "sql-example-item" }, [createElementVNode("code", null, "SELECT id, title, click FROM content WHERE status= {{status|1}} ORDER BY click DESC LIMIT 10")], -1),
											createElementVNode("div", { class: "sql-example-item" }, [createElementVNode("code", null, "SELECT id, title, description FROM content WHERE catid= {{catid|0}} AND status= {{status|1}} ORDER BY inputtime DESC")], -1),
											createElementVNode("div", { class: "sql-example-note" }, [
												createTextVNode("参数格式："),
												createElementVNode("code", null, "{{参数名|默认值}}"),
												createTextVNode("，如 "),
												createElementVNode("code", null, "{{id|1}}"),
												createTextVNode(" 表示参数名id，默认值1")
											], -1)
										])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "数据库表参考" }, {
							default: withCtx(() => [createElementVNode("div", _hoisted_4$1, [createVNode(_component_el_select, {
								modelValue: selectedTable.value,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => selectedTable.value = $event),
								placeholder: "选择表查看字段",
								clearable: "",
								style: { "width": "200px" },
								onChange: handleTableSelect
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(tableList.value, (t) => {
									return openBlock(), createBlock(_component_el_option, {
										key: t.table,
										label: t.sensitive ? `${t.table} (敏感)` : t.table,
										value: t.table,
										disabled: t.sensitive
									}, null, 8, [
										"label",
										"value",
										"disabled"
									]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"]), tableFields.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_5$1, [(openBlock(true), createElementBlock(Fragment, null, renderList(tableFields.value, (f) => {
								return openBlock(), createBlock(_component_el_tag, {
									key: f.field,
									size: "small",
									class: "field-tag",
									onClick: ($event) => insertFieldName(f.field)
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(f.field) + " ", 1), f.comment ? (openBlock(), createElementBlock("span", _hoisted_6, toDisplayString(f.comment), 1)) : createCommentVNode("v-if", true)]),
									_: 2
								}, 1032, ["onClick"]);
							}), 128))])) : createCommentVNode("v-if", true)])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("高级配置", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "最大返回行数",
							prop: "max_rows"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.max_rows,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.max_rows = $event),
								min: 1,
								max: 5e3
							}, null, 8, ["modelValue"]), _cache[19] || (_cache[19] = createElementVNode("div", { class: "form-tip" }, "限制接口返回的最大数据行数，防止查询过多数据", -1))]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "启用缓存",
							prop: "cache_enabled"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.cache_enabled,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.cache_enabled = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						form.cache_enabled === 1 ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "缓存时间（秒）",
							prop: "cache_ttl"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.cache_ttl,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.cache_ttl = $event),
								min: 0,
								max: 86400
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createVNode(_component_el_form_item, {
							label: "排序值",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.sort = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "状态",
							prop: "status"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.status,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.status = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])), [[_directive_loading, detailLoading.value]])]),
				_: 1
			}, 8, ["model-value", "title"]), createVNode(_component_el_dialog, {
				modelValue: testResultVisible.value,
				"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => testResultVisible.value = $event),
				title: "SQL测试结果",
				width: "800px",
				"append-to-body": ""
			}, {
				default: withCtx(() => [testResult.value.error ? (openBlock(), createElementBlock("div", _hoisted_7, [createVNode(_component_el_alert, {
					title: testResult.value.error,
					type: "error",
					"show-icon": "",
					closable: false
				}, null, 8, ["title"])])) : (openBlock(), createElementBlock("div", _hoisted_8, [createElementVNode("div", _hoisted_9, [createVNode(_component_el_tag, { type: "success" }, {
					default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("查询成功", -1)])]),
					_: 1
				}), createElementVNode("span", _hoisted_10, "返回 " + toDisplayString(testResult.value.data?.length || 0) + " 条数据（测试限制10条）", 1)]), createVNode(_component_el_table, {
					data: testResult.value.data,
					style: { "width": "100%" },
					"max-height": "400",
					stripe: "",
					size: "small"
				}, {
					default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(testResult.value.columns, (col) => {
						return openBlock(), createBlock(_component_el_table_column, {
							key: col,
							prop: col,
							label: col,
							"min-width": "120",
							"show-overflow-tooltip": ""
						}, null, 8, ["prop", "label"]);
					}), 128))]),
					_: 1
				}, 8, ["data"])]))]),
				_: 1
			}, 8, ["modelValue"])], 64);
		};
	}
}), [["__scopeId", "data-v-60787511"]]);
// admin/src/views/modules/customapi/CustomApiRuleList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = { class: "api-url" };
var _hoisted_5 = { class: "pagination-area" };
// admin/src/views/modules/customapi/CustomApiRuleList.vue
var CustomApiRuleList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "CustomApiRuleList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const loading = ref(false);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: "",
			status: ""
		});
		const formVisible = ref(false);
		const currentRuleId = ref(0);
		const loadData = async () => {
			loading.value = true;
			try {
				const res = await request.get("/custom-api-rule/list", { params: {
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
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.page = 1;
			loadData();
		};
		const handleAdd = () => {
			currentRuleId.value = 0;
			formVisible.value = true;
		};
		const handleEdit = (row) => {
			currentRuleId.value = row.id;
			formVisible.value = true;
		};
		const handleToggleStatus = async (row) => {
			try {
				await request.post(`/custom-api-rule/toggleStatus/${row.id}`);
				ElMessage.success("状态切换成功");
			} catch (error) {
				row.status = row.status === 1 ? 0 : 1;
				console.error(error);
			}
		};
		const handleCopy = async (row) => {
			try {
				await ElMessageBox.confirm(`确定要复制接口「${row.name}」吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/custom-api-rule/copy/${row.id}`);
				ElMessage.success("复制成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm(`确定要删除接口「${row.name}」吗？删除后不可恢复。`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/custom-api-rule/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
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
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[6] || (_cache[6] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "万能API接口管理"), createElementVNode("span", { class: "card-desc" }, "自定义SQL查询接口，通过配置SQL模板动态返回数据库数据")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[5] || (_cache[5] = createTextVNode("新增接口 ", -1))]),
					_: 1
				})), [[_directive_permission, "custom-api-rule:add"]])])]),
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
									placeholder: "搜索接口名称/标识",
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
								label: "接口名称",
								"min-width": "150",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "rule_key",
								label: "接口标识",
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
								label: "API地址",
								"min-width": "220",
								"show-overflow-tooltip": ""
							}, {
								default: withCtx(({ row }) => [createElementVNode("code", _hoisted_4, "/api/v1/custom-api/" + toDisplayString(row.rule_key), 1)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "max_rows",
								label: "最大行数",
								width: "100",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "cache_enabled",
								label: "缓存",
								width: "80",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: row.cache_enabled ? "success" : "info",
									size: "small"
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.cache_enabled ? "开" : "关"), 1)]),
									_: 2
								}, 1032, ["type"])]),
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
								]), [[_directive_permission, "custom-api-rule:toggleStatus"]])]),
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
								width: "240",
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
									}, 8, ["onClick"])), [[_directive_permission, "custom-api-rule:edit"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "success",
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
									}, 8, ["onClick"])), [[_directive_permission, "custom-api-rule:delete"]])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, loading.value]]),
					createElementVNode("div", _hoisted_5, [createVNode(_component_el_pagination, {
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
			}), createVNode(CustomApiRuleForm_default, {
				visible: formVisible.value,
				"onUpdate:visible": _cache[4] || (_cache[4] = ($event) => formVisible.value = $event),
				"rule-id": currentRuleId.value,
				onSuccess: loadData
			}, null, 8, ["visible", "rule-id"])]);
		};
	}
}), [["__scopeId", "data-v-1c3b6779"]]);
export { CustomApiRuleList_default as default };
