import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, resolveDynamicComponent, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/MenuList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = {
	key: 1,
	class: "text-muted"
};
var _hoisted_4 = { key: 0 };
var _hoisted_5 = { key: 1 };
// admin/src/views/MenuList.vue
var MenuList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "MenuList",
	setup(__props) {
		const tableData = ref([]);
		const menuList = ref([]);
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增菜单");
		const formRef = ref();
		const form = reactive({
			id: null,
			name: "",
			icon: "",
			path: "",
			component: "",
			url: "",
			type: "inner",
			parent_id: 0,
			sort: 0,
			status: 1
		});
		const rules = {
			name: [{
				required: true,
				message: "请输入菜单名称",
				trigger: "blur"
			}],
			type: [{
				required: true,
				message: "请选择链接类型",
				trigger: "change"
			}]
		};
		const loadData = async () => {
			try {
				const res = await request.get("/menu/list");
				tableData.value = buildTree(res.data, 0);
				menuList.value = res.data.filter((item) => item.parent_id === 0);
			} catch (error) {
				console.error(error);
			}
		};
		const buildTree = (data, parentId) => {
			const tree = [];
			for (const item of data) if (item.parent_id === parentId) {
				const children = buildTree(data, item.id);
				if (children.length) item.children = children;
				tree.push(item);
			}
			return tree.sort((a, b) => a.sort - b.sort);
		};
		const handleAdd = () => {
			dialogTitle.value = "新增菜单";
			Object.assign(form, {
				id: null,
				name: "",
				icon: "",
				path: "",
				component: "",
				url: "",
				type: "inner",
				parent_id: 0,
				sort: 0,
				status: 1
			});
			dialogVisible.value = true;
		};
		const handleEdit = (row) => {
			dialogTitle.value = "编辑菜单";
			Object.assign(form, {
				id: row.id,
				name: row.name,
				icon: row.icon,
				path: row.path,
				component: row.component,
				url: row.url || "",
				type: row.type || "inner",
				parent_id: row.parent_id,
				sort: row.sort,
				status: row.status
			});
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/menu/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/menu/edit/${form.id}`, form);
					else await request.post("/menu/add", form);
					ElMessage.success("操作成功");
					dialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_card = ElCard;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_input_number = ElInputNumber;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[12] || (_cache[12] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "菜单管理"), createElementVNode("span", { class: "card-desc" }, "管理系统导航菜单，支持内链/外链、排序、无限子类")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[11] || (_cache[11] = createTextVNode("新增 ", -1))]),
					_: 1
				})), [[_directive_permission, "menu:add"]])])]),
				default: withCtx(() => [createVNode(_component_el_table, {
					data: tableData.value,
					style: { "width": "100%" },
					"row-key": "id",
					"tree-props": { children: "children" },
					stripe: ""
				}, {
					default: withCtx(() => [
						createVNode(_component_el_table_column, {
							prop: "name",
							label: "菜单名称",
							"min-width": "180"
						}),
						createVNode(_component_el_table_column, {
							prop: "icon",
							label: "图标",
							width: "80",
							align: "center"
						}, {
							default: withCtx(({ row }) => [row.icon ? (openBlock(), createBlock(_component_el_icon, {
								key: 0,
								size: 16
							}, {
								default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(row.icon)))]),
								_: 2
							}, 1024)) : (openBlock(), createElementBlock("span", _hoisted_3, "-"))]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "type",
							label: "链接类型",
							width: "100",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								type: row.type === "outer" ? "warning" : "success",
								effect: "dark",
								round: ""
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(row.type === "outer" ? "外链" : "内链"), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							label: "链接",
							"min-width": "160",
							"show-overflow-tooltip": ""
						}, {
							default: withCtx(({ row }) => [row.type === "outer" ? (openBlock(), createElementBlock("span", _hoisted_4, toDisplayString(row.url || "-"), 1)) : (openBlock(), createElementBlock("span", _hoisted_5, toDisplayString(row.path || "-"), 1))]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "sort",
							label: "排序",
							width: "80",
							align: "center"
						}),
						createVNode(_component_el_table_column, {
							prop: "status",
							label: "状态",
							width: "100",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								type: row.status === 1 ? "success" : "info",
								effect: "dark",
								round: ""
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "显示" : "隐藏"), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							label: "操作",
							width: "160",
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
									default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "menu:edit"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "menu:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data"])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "520px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[9] || (_cache[9] = ($event) => dialogVisible.value = false) }, {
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
					"label-width": "90px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "菜单名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name = $event),
								placeholder: "请输入菜单名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "链接类型",
							prop: "type"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.type,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.type = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: "inner" }, {
									default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("内链", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: "outer" }, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("外链", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						form.type === "inner" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "路由路径",
							prop: "path"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.path,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.path = $event),
								placeholder: "请输入路由路径，如 /admin/list"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						form.type === "inner" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 1,
							label: "组件路径",
							prop: "component"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.component,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.component = $event),
								placeholder: "请输入组件路径，如 AdminList"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						form.type === "outer" ? (openBlock(), createBlock(_component_el_form_item, {
							key: 2,
							label: "外链地址",
							prop: "url"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.url,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.url = $event),
								placeholder: "请输入外链地址，如 https://example.com"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createVNode(_component_el_form_item, {
							label: "图标",
							prop: "icon"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.icon,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.icon = $event),
								placeholder: "请输入图标名称，如 Setting"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "父级菜单",
							prop: "parent_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.parent_id,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.parent_id = $event),
								placeholder: "请选择父级菜单",
								style: { "width": "100%" }
							}, {
								default: withCtx(() => [createVNode(_component_el_option, {
									label: "无（顶级菜单）",
									value: 0
								}), (openBlock(true), createElementBlock(Fragment, null, renderList(menuList.value, (item) => {
									return openBlock(), createBlock(_component_el_option, {
										key: item.id,
										label: item.name,
										value: item.id
									}, null, 8, ["label", "value"]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.sort = $event),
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
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.status = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
									default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("显示", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: 0 }, {
									default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("隐藏", -1)])]),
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
}), [["__scopeId", "data-v-64ff5568"]]);
export { MenuList_default as default };
