import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import "../chunks/css-H3InDsRI.js";
import { computed, createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, unref, withCtx, withDirectives } from "vue";
import { Plus } from "@element-plus/icons-vue";
import { ElMessage, ElMessageBox } from "element-plus";
// admin/src/views/modules/wechat/WechatGroupList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
// admin/src/views/modules/wechat/WechatGroupList.vue
var WechatGroupList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatGroupList",
	setup(__props) {
		const tableData = ref([]);
		const dialogVisible = ref(false);
		const isEdit = ref(false);
		const formRef = ref();
		const form = reactive({
			id: null,
			name: "",
			count: 0,
			create_time: ""
		});
		const rules = { name: [{
			required: true,
			message: "请输入分组名称",
			trigger: "blur"
		}] };
		const dialogTitle = computed(() => isEdit.value ? "编辑分组" : "新增分组");
		const loadData = async () => {
			try {
				const res = await request.get("/wechat/group/list");
				tableData.value = res.data.list || res.data;
			} catch (error) {
				console.error(error);
			}
		};
		const handleAdd = () => {
			isEdit.value = false;
			Object.assign(form, {
				id: null,
				name: "",
				count: 0,
				create_time: ""
			});
			dialogVisible.value = true;
		};
		const handleEdit = (row) => {
			isEdit.value = true;
			Object.assign(form, row);
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该分组吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/wechat/group/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/wechat/group/edit/${form.id}`, form);
					else await request.post("/wechat/group/add", form);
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
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_card = ElCard;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[4] || (_cache[4] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "分组管理"), createElementVNode("span", { class: "card-desc" }, "管理微信粉丝分组")], -1)), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[3] || (_cache[3] = createTextVNode("新增分组 ", -1))]),
					_: 1
				})])]),
				default: withCtx(() => [createVNode(_component_el_table, {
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
							label: "分组名称",
							"min-width": "150"
						}),
						createVNode(_component_el_table_column, {
							prop: "count",
							label: "粉丝数量",
							"min-width": "120",
							align: "center"
						}),
						createVNode(_component_el_table_column, {
							prop: "create_time",
							label: "创建时间",
							"min-width": "180"
						}),
						createVNode(_component_el_table_column, {
							label: "操作",
							width: "160",
							align: "center",
							fixed: "right"
						}, {
							default: withCtx(({ row }) => [
								createVNode(_component_el_button, {
									type: "primary",
									size: "small",
									link: "",
									onClick: ($event) => handleEdit(row)
								}, {
									default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "wechat-group:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data"])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "500px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[1] || (_cache[1] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("取消", -1)])]),
					_: 1
				}), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("确定", -1)])]),
					_: 1
				})), [[_directive_permission, "wechat-group:edit"]])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px"
				}, {
					default: withCtx(() => [createVNode(_component_el_form_item, {
						label: "分组名称",
						prop: "name"
					}, {
						default: withCtx(() => [createVNode(_component_el_input, {
							modelValue: form.name,
							"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name = $event),
							placeholder: "请输入分组名称"
						}, null, 8, ["modelValue"])]),
						_: 1
					})]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-41e7504b"]]);
export { WechatGroupList_default as default };
