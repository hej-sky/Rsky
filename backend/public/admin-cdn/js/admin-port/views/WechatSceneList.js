import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { Plus } from "@element-plus/icons-vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatSceneList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { key: 1 };
var _hoisted_4 = {
	key: 0,
	class: "qr-preview"
};
var _hoisted_5 = ["src"];
// admin/src/views/modules/wechat/WechatSceneList.vue
var WechatSceneList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatSceneList",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const tableData = ref([]);
		const dialogVisible = ref(false);
		const qrDialogVisible = ref(false);
		const isEdit = ref(false);
		const formRef = ref();
		const currentQrCode = ref("");
		const form = reactive({
			id: null,
			name: "",
			scene_id: 0,
			description: "",
			qr_code: "",
			scan_count: 0,
			status: 1
		});
		const rules = {
			name: [{
				required: true,
				message: "请输入场景名称",
				trigger: "blur"
			}],
			scene_id: [{
				required: true,
				message: "请输入场景值",
				trigger: "blur"
			}]
		};
		const dialogTitle = computed(() => isEdit.value ? "编辑场景" : "新增场景");
		const loadData = async () => {
			try {
				const res = await request.get("/wechat/scene/list");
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
				scene_id: 0,
				description: "",
				qr_code: "",
				scan_count: 0,
				status: 1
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
				await ElMessageBox.confirm("确定要删除该场景吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/wechat/scene/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleGenerateQr = async (row) => {
			await requireWechatApi(async () => {
				try {
					await request.post(`/wechat/scene/generate/${row.id}`);
					ElMessage.success("二维码生成成功");
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const handlePreviewQr = (qrCode) => {
			currentQrCode.value = qrCode;
			qrDialogVisible.value = true;
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/wechat/scene/edit/${form.id}`, form);
					else await request.post("/wechat/scene/add", form);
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
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[8] || (_cache[8] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "微信场景"), createElementVNode("span", { class: "card-desc" }, "管理微信场景营销")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[7] || (_cache[7] = createTextVNode("新增场景 ", -1))]),
						_: 1
					})), [[_directive_permission, "wechat-scene:add"]])])]),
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
								label: "场景名称",
								width: "150"
							}),
							createVNode(_component_el_table_column, {
								prop: "scene_id",
								label: "场景值",
								width: "120",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "description",
								label: "场景描述",
								"min-width": "200",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "qr_code",
								label: "二维码",
								width: "150",
								align: "center"
							}, {
								default: withCtx(({ row }) => [row.qr_code ? (openBlock(), createBlock(_component_el_button, {
									key: 0,
									type: "text",
									onClick: ($event) => handlePreviewQr(row.qr_code)
								}, {
									default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("查看二维码", -1)])]),
									_: 1
								}, 8, ["onClick"])) : (openBlock(), createElementBlock("span", _hoisted_3, "未生成"))]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "scan_count",
								label: "扫码次数",
								width: "120",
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
								prop: "create_time",
								label: "创建时间",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								label: "操作",
								width: "200",
								align: "center",
								fixed: "right"
							}, {
								default: withCtx(({ row }) => [
									createVNode(_component_el_button, {
										type: "primary",
										size: "small",
										link: "",
										onClick: ($event) => handleGenerateQr(row)
									}, {
										default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("生成二维码", -1)])]),
										_: 1
									}, 8, ["onClick"]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "primary",
										size: "small",
										link: "",
										onClick: ($event) => handleEdit(row)
									}, {
										default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])]),
					_: 1
				}),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[4] || (_cache[4] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("取消", -1)])]),
						_: 1
					}), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleSubmit
					}, {
						default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("确定", -1)])]),
						_: 1
					})), [[_directive_permission, "wechat-scene:edit"]])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: form,
						rules,
						ref_key: "formRef",
						ref: formRef,
						"label-width": "100px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, {
								label: "场景名称",
								prop: "name"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.name,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.name = $event),
									placeholder: "请输入场景名称"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "场景值",
								prop: "scene_id"
							}, {
								default: withCtx(() => [createVNode(_component_el_input_number, {
									modelValue: form.scene_id,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.scene_id = $event),
									min: 1,
									max: 1e5
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "场景描述",
								prop: "description"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.description,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.description = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入场景描述"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "状态",
								prop: "status"
							}, {
								default: withCtx(() => [createVNode(_component_el_switch, {
									modelValue: form.status,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.status = $event),
									"active-value": 1,
									"inactive-value": 0
								}, null, 8, ["modelValue"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"]),
				createVNode(_component_el_dialog, {
					modelValue: qrDialogVisible.value,
					"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => qrDialogVisible.value = $event),
					title: "二维码预览",
					width: "400px"
				}, {
					default: withCtx(() => [currentQrCode.value ? (openBlock(), createElementBlock("div", _hoisted_4, [createElementVNode("img", {
						src: currentQrCode.value,
						alt: "二维码",
						class: "qr-image"
					}, null, 8, _hoisted_5)])) : createCommentVNode("v-if", true)]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-fff0619c"]]);
export { WechatSceneList_default as default };
