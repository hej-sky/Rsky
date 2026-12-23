import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElCascader } from "../chunks/css-CtoyGbaH.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { computed, createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives, withKeys } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/modules/content/CategoryList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { key: 0 };
var _hoisted_4 = { key: 1 };
var _hoisted_5 = {
	key: 0,
	class: "sort-editor"
};
var _hoisted_6 = {
	key: 1,
	class: "sort-display"
};
// admin/src/views/modules/content/CategoryList.vue
var CategoryList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "CategoryList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		reactive({
			page: 1,
			limit: 100
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增分类");
		const formRef = ref();
		const expandRowKeys = ref([]);
		const categoryOptions = ref([]);
		const form = reactive({
			id: null,
			parent_id: null,
			name: "",
			description: "",
			sort: 0,
			status: 1
		});
		const editingRow = ref(null);
		const editSortValue = ref(0);
		const rules = { name: [{
			required: true,
			message: "请输入分类名称",
			trigger: "blur"
		}] };
		const flatCategories = computed(() => {
			const result = [];
			const flatten = (items) => {
				items.forEach((item) => {
					result.push(item);
					if (item.children && item.children.length > 0) flatten(item.children);
				});
			};
			flatten(tableData.value);
			return result;
		});
		const loadData = async () => {
			try {
				const res = await request.get("/category/tree");
				tableData.value = res.data || [];
				total.value = flatCategories.value.length;
				expandRowKeys.value = tableData.value.map((item) => String(item.id));
			} catch (error) {
				console.error(error);
			}
		};
		const loadCategoryOptions = async () => {
			try {
				const res = await request.get("/category/tree");
				categoryOptions.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const handleExpandChange = (row) => {
			if (expandRowKeys.value.includes(String(row.id))) expandRowKeys.value = expandRowKeys.value.filter((id) => id !== String(row.id));
			else expandRowKeys.value.push(String(row.id));
		};
		const handleAdd = (parent) => {
			dialogTitle.value = parent ? `新增子分类（${parent.name}）` : "新增分类";
			Object.assign(form, {
				id: null,
				parent_id: parent?.id || null,
				name: "",
				description: "",
				sort: 0,
				status: 1
			});
			loadCategoryOptions();
			dialogVisible.value = true;
		};
		const handleAddChild = (row) => {
			handleAdd(row);
		};
		const handleEdit = (row) => {
			dialogTitle.value = "编辑分类";
			Object.assign(form, {
				id: row.id,
				parent_id: row.parent_id === 0 ? null : row.parent_id,
				name: row.name,
				description: row.description,
				sort: row.sort,
				status: row.status
			});
			loadCategoryOptions();
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？" + (row.children && row.children.length > 0 ? "该分类下有子分类，将一并删除。" : ""), "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/category/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					const submitData = { ...form };
					if (submitData.parent_id === null) submitData.parent_id = 0;
					if (form.id) await request.post(`/category/edit/${form.id}`, submitData);
					else await request.post("/category/add", submitData);
					ElMessage.success("操作成功");
					dialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const startEdit = (row) => {
			editingRow.value = row;
			editSortValue.value = row.sort;
		};
		const saveSort = async (row) => {
			if (editSortValue.value === row.sort) {
				cancelEdit();
				return;
			}
			try {
				await request.post(`/category/edit/${row.id}`, { sort: editSortValue.value });
				row.sort = editSortValue.value;
				ElMessage.success("排序修改成功");
				cancelEdit();
			} catch (error) {
				console.error(error);
				ElMessage.error("修改失败");
			}
		};
		const cancelEdit = () => {
			editingRow.value = null;
			editSortValue.value = 0;
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_table_column = ElTableColumn;
			const _component_el_input_number = ElInputNumber;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_card = ElCard;
			const _component_el_cascader = ElCascader;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[10] || (_cache[10] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "分类管理"), createElementVNode("span", { class: "card-desc" }, "管理内容分类及排序，支持多级分类")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: _cache[0] || (_cache[0] = ($event) => handleAdd(null))
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[9] || (_cache[9] = createTextVNode("新增 ", -1))]),
					_: 1
				})), [[_directive_permission, "category:add"]])])]),
				default: withCtx(() => [createVNode(_component_el_table, {
					data: tableData.value,
					style: { "width": "100%" },
					stripe: "",
					"row-key": "id",
					"tree-props": {
						children: "children",
						hasChildren: "hasChildren"
					},
					"expand-row-keys": expandRowKeys.value,
					onExpandChange: handleExpandChange
				}, {
					default: withCtx(() => [
						createVNode(_component_el_table_column, {
							prop: "name",
							label: "分类名称",
							"min-width": "200"
						}, {
							default: withCtx(({ row }) => [row.parent_id === 0 ? (openBlock(), createElementBlock("span", _hoisted_3, toDisplayString(row.name), 1)) : (openBlock(), createElementBlock("span", _hoisted_4, "├─ " + toDisplayString(row.name), 1))]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "description",
							label: "描述",
							"min-width": "200",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							label: "排序",
							width: "120",
							align: "center"
						}, {
							default: withCtx(({ row }) => [editingRow.value?.id === row.id ? (openBlock(), createElementBlock("div", _hoisted_5, [
								createVNode(_component_el_input_number, {
									modelValue: editSortValue.value,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => editSortValue.value = $event),
									min: 0,
									style: { "width": "80px" },
									onBlur: ($event) => saveSort(row),
									onKeyup: withKeys(($event) => saveSort(row), ["enter"])
								}, null, 8, [
									"modelValue",
									"onBlur",
									"onKeyup"
								]),
								createVNode(_component_el_button, {
									size: "small",
									type: "primary",
									onClick: ($event) => saveSort(row)
								}, {
									default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("保存", -1)])]),
									_: 1
								}, 8, ["onClick"]),
								createVNode(_component_el_button, {
									size: "small",
									onClick: cancelEdit
								}, {
									default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("取消", -1)])]),
									_: 1
								})
							])) : (openBlock(), createElementBlock("div", _hoisted_6, [createElementVNode("span", null, toDisplayString(row.sort), 1), createVNode(_component_el_button, {
								size: "small",
								link: "",
								onClick: ($event) => startEdit(row)
							}, {
								default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("编辑", -1)])]),
								_: 1
							}, 8, ["onClick"])]))]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "status",
							label: "状态",
							width: "100",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								type: row.status === 1 ? "success" : "danger",
								effect: "dark",
								round: ""
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "启用" : "禁用"), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "create_time",
							label: "创建时间",
							"min-width": "180"
						}),
						createVNode(_component_el_table_column, {
							label: "操作",
							width: "240",
							align: "center",
							fixed: "right"
						}, {
							default: withCtx(({ row }) => [
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "success",
									size: "small",
									link: "",
									onClick: ($event) => handleAddChild(row),
									disabled: row.parent_id !== 0
								}, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(Plus))]),
										_: 1
									}), _cache[14] || (_cache[14] = createTextVNode("子类 ", -1))]),
									_: 1
								}, 8, ["onClick", "disabled"])), [[_directive_permission, "category:add"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "primary",
									size: "small",
									link: "",
									onClick: ($event) => handleEdit(row)
								}, {
									default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "category:edit"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "category:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data", "expand-row-keys"])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "500px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[7] || (_cache[7] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("确定", -1)])]),
					_: 1
				})]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "80px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "上级分类",
							prop: "parent_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_cascader, {
								modelValue: form.parent_id,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.parent_id = $event),
								options: categoryOptions.value,
								props: {
									checkStrictly: true,
									emitPath: false,
									value: "id",
									label: "name"
								},
								placeholder: "请选择上级分类（不选则为顶级）",
								clearable: "",
								style: { "width": "100%" }
							}, null, 8, ["modelValue", "options"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "分类名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.name = $event),
								placeholder: "请输入分类名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.description = $event),
								type: "textarea",
								rows: 3,
								placeholder: "请输入描述"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.sort = $event),
								min: 0,
								style: { "width": "100%" }
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "状态",
							prop: "status"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.status,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.status = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
									default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("启用", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: 0 }, {
									default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("禁用", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-158c0f2f"]]);
export { CategoryList_default as default };
