import "../chunks/rolldown-runtime-nwr4M8im.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { Fragment, computed, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, toDisplayString, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { useRoute, useRouter } from "vue-router";
// admin/src/views/modules/codegen/CodegenAdd.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-title" };
var _hoisted_4 = { class: "field-actions" };
var _hoisted_5 = { class: "expand-form" };
var _hoisted_6 = {
	key: 0,
	class: "form-options-area"
};
var _hoisted_7 = { class: "form-actions" };
var TABLE_PREFIX = "rsky_";
// admin/src/views/modules/codegen/CodegenAdd.vue
var CodegenAdd_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "CodegenAdd",
	setup(__props) {
		const route = useRoute();
		const router = useRouter();
		const formRef = ref();
		const isEdit = computed(() => !!route.query.id);
		const editId = computed(() => route.query.id ? Number(route.query.id) : null);
		const fieldTypeOptions = [
			"varchar",
			"int",
			"bigint",
			"tinyint",
			"smallint",
			"decimal",
			"text",
			"longtext",
			"datetime",
			"date",
			"timestamp",
			"enum"
		];
		const formTypeOptions = [
			{
				label: "文本框",
				value: "text"
			},
			{
				label: "文本域",
				value: "textarea"
			},
			{
				label: "数字",
				value: "number"
			},
			{
				label: "日期",
				value: "date"
			},
			{
				label: "日期时间",
				value: "datetime"
			},
			{
				label: "下拉选择",
				value: "select"
			},
			{
				label: "单选",
				value: "radio"
			},
			{
				label: "多选",
				value: "checkbox"
			},
			{
				label: "图片",
				value: "image"
			},
			{
				label: "文件",
				value: "file"
			},
			{
				label: "其他",
				value: "other"
			}
		];
		const fieldTypeDefaultLength = {
			varchar: "255",
			int: "11",
			tinyint: "1",
			smallint: "6",
			bigint: "20",
			decimal: "10,2"
		};
		let uidCounter = 0;
		const createField = () => ({
			_uid: ++uidCounter,
			field_name: "",
			field_type: "varchar",
			field_length: "255",
			field_default: "",
			is_null: true,
			field_comment: "",
			is_primary: false,
			is_auto_increment: false,
			is_searchable: false,
			form_type: "text",
			form_options: [],
			is_required: false,
			is_list_column: true,
			list_width: "",
			sort: 0
		});
		const form = reactive({
			name_zh: "",
			name_en: "",
			description: "",
			icon: "",
			table_name: "",
			table_comment: "",
			fields: []
		});
		const rules = {
			name_zh: [{
				required: true,
				message: "请输入插件中文名",
				trigger: "blur"
			}],
			name_en: [{
				required: true,
				message: "请输入插件英文名",
				trigger: "blur"
			}, {
				pattern: /^[a-zA-Z0-9_]+$/,
				message: "只能输入英文、数字和下划线",
				trigger: "blur"
			}]
		};
		const onNameEnInput = (val) => {
			form.name_en = val.replace(/[^a-zA-Z0-9_]/g, "");
			if (!isEdit.value) form.table_name = TABLE_PREFIX + form.name_en;
		};
		const onFieldTypeChange = (row) => {
			const defaultLen = fieldTypeDefaultLength[row.field_type];
			if (defaultLen) row.field_length = defaultLen;
			else row.field_length = "";
		};
		const onFormTypeChange = (row) => {
			if (!showFormOptions(row.form_type)) row.form_options = [];
		};
		const showFormOptions = (formType) => {
			return [
				"select",
				"radio",
				"checkbox"
			].includes(formType);
		};
		const addField = () => {
			form.fields.push(createField());
		};
		const removeField = (index) => {
			form.fields.splice(index, 1);
		};
		const moveField = (index, direction) => {
			const targetIndex = index + direction;
			if (targetIndex < 0 || targetIndex >= form.fields.length) return;
			const temp = form.fields[index];
			form.fields[index] = form.fields[targetIndex];
			form.fields[targetIndex] = temp;
		};
		const addFormOption = (row) => {
			row.form_options.push({
				label: "",
				value: ""
			});
		};
		const removeFormOption = (row, index) => {
			row.form_options.splice(index, 1);
		};
		const loadData = async () => {
			if (!editId.value) return;
			try {
				const data = (await request.get(`/codegen/detail/${editId.value}`)).data;
				form.name_zh = data.name_zh || "";
				form.name_en = data.name_en || "";
				form.description = data.description || "";
				form.icon = data.icon || "";
				form.table_name = data.table_name || "";
				form.table_comment = data.table_comment || "";
				if (Array.isArray(data.fields)) form.fields = data.fields.map((f) => ({
					_uid: ++uidCounter,
					field_name: f.field_name || "",
					field_type: f.field_type || "varchar",
					field_length: f.field_length || "",
					field_default: f.field_default || "",
					is_null: !!f.is_null,
					field_comment: f.field_comment || "",
					is_primary: !!f.is_primary,
					is_auto_increment: !!f.is_auto_increment,
					is_searchable: !!f.is_searchable,
					form_type: f.form_type || "text",
					form_options: Array.isArray(f.form_options) ? f.form_options : [],
					is_required: !!f.is_required,
					is_list_column: f.is_list_column !== false,
					list_width: f.list_width || "",
					sort: f.sort || 0
				}));
			} catch (error) {
				console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (!valid) return;
				if (form.fields.length === 0) {
					ElMessage.warning("请至少添加一个字段");
					return;
				}
				if (form.fields.some((f) => !f.field_name)) {
					ElMessage.warning("字段名不能为空");
					return;
				}
				try {
					const submitData = {
						name_zh: form.name_zh,
						name_en: form.name_en,
						description: form.description,
						icon: form.icon,
						table_name: form.table_name,
						table_comment: form.table_comment,
						fields: form.fields.map((f) => {
							const { _uid, ...rest } = f;
							return rest;
						})
					};
					if (isEdit.value && editId.value) await request.post(`/codegen/edit/${editId.value}`, submitData);
					else await request.post("/codegen/add", submitData);
					ElMessage.success("保存成功");
					router.push("/module/codegen/list");
				} catch (error) {
					console.error(error);
				}
			});
		};
		const handleBack = () => {
			router.push("/module/codegen/list");
		};
		onMounted(() => {
			if (isEdit.value) loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_divider = ElDivider;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_button = ElButton;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_switch = ElSwitch;
			const _component_el_input_number = ElInputNumber;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_table = ElTable;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [createElementVNode("span", _hoisted_3, toDisplayString(isEdit.value ? "编辑代码生成器" : "添加代码生成器"), 1)])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "120px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode("基本信息", -1)])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "插件中文名",
							prop: "name_zh"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name_zh,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name_zh = $event),
								placeholder: "请输入插件中文名",
								maxlength: "50",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "插件英文名",
							prop: "name_en"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name_en,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.name_en = $event),
								placeholder: "请输入插件英文名",
								maxlength: "50",
								disabled: isEdit.value,
								style: { "width": "400px" },
								onInput: onNameEnInput
							}, null, 8, ["modelValue", "disabled"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.description = $event),
								type: "textarea",
								rows: 3,
								placeholder: "请输入描述",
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
								placeholder: "请输入 Element Plus 图标名",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "数据表名",
							prop: "table_name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.table_name,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.table_name = $event),
								placeholder: "自动根据英文名生成",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "表注释",
							prop: "table_comment"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.table_comment,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.table_comment = $event),
								placeholder: "请输入表注释",
								style: { "width": "400px" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("字段配置", -1)])]),
							_: 1
						}),
						createElementVNode("div", _hoisted_4, [createVNode(_component_el_button, {
							type: "primary",
							onClick: addField
						}, {
							default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("添加字段", -1)])]),
							_: 1
						})]),
						createVNode(_component_el_table, {
							data: form.fields,
							border: "",
							style: { "width": "100%" },
							"row-key": "_uid"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, { type: "expand" }, {
									default: withCtx(({ row }) => [createElementVNode("div", _hoisted_5, [createVNode(_component_el_form, {
										"label-width": "120px",
										inline: ""
									}, {
										default: withCtx(() => [
											createVNode(_component_el_form_item, { label: "字段名" }, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: row.field_name,
													"onUpdate:modelValue": ($event) => row.field_name = $event,
													placeholder: "field_name",
													style: { "width": "200px" }
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "字段类型" }, {
												default: withCtx(() => [createVNode(_component_el_select, {
													modelValue: row.field_type,
													"onUpdate:modelValue": ($event) => row.field_type = $event,
													placeholder: "请选择",
													style: { "width": "160px" },
													onChange: ($event) => onFieldTypeChange(row)
												}, {
													default: withCtx(() => [(openBlock(), createElementBlock(Fragment, null, renderList(fieldTypeOptions, (t) => {
														return createVNode(_component_el_option, {
															key: t,
															label: t,
															value: t
														}, null, 8, ["label", "value"]);
													}), 64))]),
													_: 1
												}, 8, [
													"modelValue",
													"onUpdate:modelValue",
													"onChange"
												])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "字段长度" }, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: row.field_length,
													"onUpdate:modelValue": ($event) => row.field_length = $event,
													placeholder: "长度",
													style: { "width": "120px" }
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "默认值" }, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: row.field_default,
													"onUpdate:modelValue": ($event) => row.field_default = $event,
													placeholder: "默认值",
													style: { "width": "160px" }
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "允许为空" }, {
												default: withCtx(() => [createVNode(_component_el_switch, {
													modelValue: row.is_null,
													"onUpdate:modelValue": ($event) => row.is_null = $event
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "字段注释" }, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: row.field_comment,
													"onUpdate:modelValue": ($event) => row.field_comment = $event,
													placeholder: "字段注释",
													style: { "width": "200px" }
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "主键" }, {
												default: withCtx(() => [createVNode(_component_el_switch, {
													modelValue: row.is_primary,
													"onUpdate:modelValue": ($event) => row.is_primary = $event
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "自增" }, {
												default: withCtx(() => [createVNode(_component_el_switch, {
													modelValue: row.is_auto_increment,
													"onUpdate:modelValue": ($event) => row.is_auto_increment = $event,
													disabled: !row.is_primary
												}, null, 8, [
													"modelValue",
													"onUpdate:modelValue",
													"disabled"
												])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "是否搜索" }, {
												default: withCtx(() => [createVNode(_component_el_switch, {
													modelValue: row.is_searchable,
													"onUpdate:modelValue": ($event) => row.is_searchable = $event
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "表单类型" }, {
												default: withCtx(() => [createVNode(_component_el_select, {
													modelValue: row.form_type,
													"onUpdate:modelValue": ($event) => row.form_type = $event,
													placeholder: "请选择",
													style: { "width": "160px" },
													onChange: ($event) => onFormTypeChange(row)
												}, {
													default: withCtx(() => [(openBlock(), createElementBlock(Fragment, null, renderList(formTypeOptions, (t) => {
														return createVNode(_component_el_option, {
															key: t.value,
															label: t.label,
															value: t.value
														}, null, 8, ["label", "value"]);
													}), 64))]),
													_: 1
												}, 8, [
													"modelValue",
													"onUpdate:modelValue",
													"onChange"
												])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "是否必填" }, {
												default: withCtx(() => [createVNode(_component_el_switch, {
													modelValue: row.is_required,
													"onUpdate:modelValue": ($event) => row.is_required = $event
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "列表显示" }, {
												default: withCtx(() => [createVNode(_component_el_switch, {
													modelValue: row.is_list_column,
													"onUpdate:modelValue": ($event) => row.is_list_column = $event
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "列表宽度" }, {
												default: withCtx(() => [createVNode(_component_el_input, {
													modelValue: row.list_width,
													"onUpdate:modelValue": ($event) => row.list_width = $event,
													placeholder: "如 120",
													style: { "width": "120px" }
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024),
											createVNode(_component_el_form_item, { label: "排序" }, {
												default: withCtx(() => [createVNode(_component_el_input_number, {
													modelValue: row.sort,
													"onUpdate:modelValue": ($event) => row.sort = $event,
													min: 0,
													style: { "width": "140px" }
												}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
												_: 2
											}, 1024)
										]),
										_: 2
									}, 1024), showFormOptions(row.form_type) ? (openBlock(), createElementBlock("div", _hoisted_6, [
										_cache[11] || (_cache[11] = createElementVNode("div", { class: "form-options-title" }, "选项配置（键值对）", -1)),
										createVNode(_component_el_table, {
											data: row.form_options,
											border: "",
											size: "small",
											style: { "width": "400px" }
										}, {
											default: withCtx(() => [
												createVNode(_component_el_table_column, {
													label: "键(label)",
													prop: "label",
													width: "180"
												}, {
													default: withCtx(({ row: optRow }) => [createVNode(_component_el_input, {
														modelValue: optRow.label,
														"onUpdate:modelValue": ($event) => optRow.label = $event,
														placeholder: "显示值",
														size: "small"
													}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
													_: 1
												}),
												createVNode(_component_el_table_column, {
													label: "值(value)",
													prop: "value",
													width: "180"
												}, {
													default: withCtx(({ row: optRow }) => [createVNode(_component_el_input, {
														modelValue: optRow.value,
														"onUpdate:modelValue": ($event) => optRow.value = $event,
														placeholder: "存储值",
														size: "small"
													}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
													_: 1
												}),
												createVNode(_component_el_table_column, {
													label: "操作",
													width: "60",
													align: "center"
												}, {
													default: withCtx(({ $index }) => [createVNode(_component_el_button, {
														type: "danger",
														link: "",
														size: "small",
														onClick: ($event) => removeFormOption(row, $index)
													}, {
														default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("删除", -1)])]),
														_: 1
													}, 8, ["onClick"])]),
													_: 2
												}, 1024)
											]),
											_: 2
										}, 1032, ["data"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => addFormOption(row),
											style: { "margin-top": "8px" }
										}, {
											default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("添加选项", -1)])]),
											_: 1
										}, 8, ["onClick"])
									])) : createCommentVNode("v-if", true)])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "字段名",
									prop: "field_name",
									"min-width": "140"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_input, {
										modelValue: row.field_name,
										"onUpdate:modelValue": ($event) => row.field_name = $event,
										placeholder: "field_name",
										size: "small"
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "字段类型",
									prop: "field_type",
									width: "120"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_select, {
										modelValue: row.field_type,
										"onUpdate:modelValue": ($event) => row.field_type = $event,
										size: "small",
										style: { "width": "100%" },
										onChange: ($event) => onFieldTypeChange(row)
									}, {
										default: withCtx(() => [(openBlock(), createElementBlock(Fragment, null, renderList(fieldTypeOptions, (t) => {
											return createVNode(_component_el_option, {
												key: t,
												label: t,
												value: t
											}, null, 8, ["label", "value"]);
										}), 64))]),
										_: 1
									}, 8, [
										"modelValue",
										"onUpdate:modelValue",
										"onChange"
									])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "表单类型",
									width: "120"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_select, {
										modelValue: row.form_type,
										"onUpdate:modelValue": ($event) => row.form_type = $event,
										size: "small",
										style: { "width": "100%" },
										onChange: ($event) => onFormTypeChange(row)
									}, {
										default: withCtx(() => [(openBlock(), createElementBlock(Fragment, null, renderList(formTypeOptions, (t) => {
											return createVNode(_component_el_option, {
												key: t.value,
												label: t.label,
												value: t.value
											}, null, 8, ["label", "value"]);
										}), 64))]),
										_: 1
									}, 8, [
										"modelValue",
										"onUpdate:modelValue",
										"onChange"
									])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "字段注释",
									prop: "field_comment",
									"min-width": "140"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_input, {
										modelValue: row.field_comment,
										"onUpdate:modelValue": ($event) => row.field_comment = $event,
										placeholder: "字段注释",
										size: "small"
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "搜索",
									width: "70",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_switch, {
										modelValue: row.is_searchable,
										"onUpdate:modelValue": ($event) => row.is_searchable = $event,
										size: "small"
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "列表显示",
									width: "80",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_switch, {
										modelValue: row.is_list_column,
										"onUpdate:modelValue": ($event) => row.is_list_column = $event,
										size: "small"
									}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "180",
									align: "center"
								}, {
									default: withCtx(({ $index }) => [
										createVNode(_component_el_button, {
											link: "",
											type: "primary",
											size: "small",
											disabled: $index === 0,
											onClick: ($event) => moveField($index, -1)
										}, {
											default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("上移", -1)])]),
											_: 1
										}, 8, ["disabled", "onClick"]),
										createVNode(_component_el_button, {
											link: "",
											type: "primary",
											size: "small",
											disabled: $index === form.fields.length - 1,
											onClick: ($event) => moveField($index, 1)
										}, {
											default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("下移", -1)])]),
											_: 1
										}, 8, ["disabled", "onClick"]),
										createVNode(_component_el_button, {
											link: "",
											type: "danger",
											size: "small",
											onClick: ($event) => removeField($index)
										}, {
											default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_7, [createVNode(_component_el_button, {
							type: "primary",
							onClick: handleSubmit
						}, {
							default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("保存", -1)])]),
							_: 1
						}), createVNode(_component_el_button, { onClick: handleBack }, {
							default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("返回", -1)])]),
							_: 1
						})])
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-01a1e762"]]);
export { CodegenAdd_default as default };
