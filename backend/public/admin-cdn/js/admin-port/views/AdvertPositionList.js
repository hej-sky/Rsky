import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/modules/advert/AdvertPositionList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "pagination-container" };
// admin/src/views/modules/advert/AdvertPositionList.vue
var AdvertPositionList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "AdvertPositionList",
	setup(__props) {
		const tableData = ref([]);
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增广告位");
		const formRef = ref();
		const loading = ref(false);
		const page = ref(1);
		const limit = ref(10);
		const total = ref(0);
		const form = reactive({
			id: null,
			name: "",
			slug: "",
			width: 0,
			height: 0,
			description: "",
			sort: 0,
			status: 1
		});
		const rules = {
			name: [{
				required: true,
				message: "请输入广告位名称",
				trigger: "blur"
			}],
			slug: [{
				required: true,
				message: "请输入广告位标识",
				trigger: "blur"
			}]
		};
		const loadData = async () => {
			loading.value = true;
			try {
				const res = await request.get("/advertposition/list", { params: {
					page: page.value,
					limit: limit.value
				} });
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		};
		const handleAdd = () => {
			dialogTitle.value = "新增广告位";
			Object.assign(form, {
				id: null,
				name: "",
				slug: "",
				width: 0,
				height: 0,
				description: "",
				sort: 0,
				status: 1
			});
			dialogVisible.value = true;
		};
		const handleEdit = (row) => {
			dialogTitle.value = "编辑广告位";
			Object.assign(form, {
				id: row.id,
				name: row.name,
				slug: row.slug,
				width: row.width,
				height: row.height,
				description: row.description,
				sort: row.sort,
				status: row.status
			});
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该广告位吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/advertposition/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/advertposition/edit/${form.id}`, form);
					else await request.post("/advertposition/add", form);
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
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[12] || (_cache[12] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "广告位管理"), createElementVNode("span", { class: "card-desc" }, "管理网站广告位")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[11] || (_cache[11] = createTextVNode("新增广告位 ", -1))]),
					_: 1
				})), [[_directive_permission, "advert-position:add"]])])]),
				default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
					data: tableData.value,
					style: { "width": "100%" },
					stripe: ""
				}, {
					default: withCtx(() => [
						createVNode(_component_el_table_column, {
							prop: "id",
							label: "ID",
							width: "80",
							align: "center"
						}),
						createVNode(_component_el_table_column, {
							prop: "name",
							label: "广告位名称",
							width: "150"
						}),
						createVNode(_component_el_table_column, {
							prop: "slug",
							label: "标识",
							width: "150"
						}),
						createVNode(_component_el_table_column, {
							label: "尺寸",
							width: "120",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createTextVNode(toDisplayString(row.width) + "x" + toDisplayString(row.height), 1)]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "description",
							label: "描述",
							"min-width": "200",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							prop: "sort",
							label: "排序",
							width: "100",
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
								default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "启用" : "禁用"), 1)]),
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
								}, 8, ["onClick"])), [[_directive_permission, "advert-position:edit"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "advert-position:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data"])), [[_directive_loading, loading.value]]), createElementVNode("div", _hoisted_3, [createVNode(_component_el_pagination, {
					"current-page": page.value,
					"onUpdate:currentPage": _cache[0] || (_cache[0] = ($event) => page.value = $event),
					"page-size": limit.value,
					"onUpdate:pageSize": _cache[1] || (_cache[1] = ($event) => limit.value = $event),
					"page-sizes": [
						10,
						20,
						50,
						100
					],
					total: total.value,
					layout: "total, sizes, prev, pager, next, jumper",
					onSizeChange: loadData,
					onCurrentChange: loadData
				}, null, 8, [
					"current-page",
					"page-size",
					"total"
				])])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "600px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[9] || (_cache[9] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("确定", -1)])]),
					_: 1
				})]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "广告位名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.name = $event),
								placeholder: "请输入广告位名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "广告位标识",
							prop: "slug"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.slug,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.slug = $event),
								placeholder: "请输入广告位标识，用于模板调用"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "宽度",
							prop: "width"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.width,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.width = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "高度",
							prop: "height"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.height,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.height = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.description = $event),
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
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.sort = $event),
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
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.status = $event),
								"active-value": 1,
								"inactive-value": 0
							}, null, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-cb769ae4"]]);
export { AdvertPositionList_default as default };
