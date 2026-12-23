import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/modules/wechat/MassSendList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "pagination-area" };
// admin/src/views/modules/wechat/MassSendList.vue
var MassSendList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "MassSendList",
	setup(__props) {
		const statusMap = {
			0: {
				text: "待发送",
				type: "info"
			},
			1: {
				text: "发送中",
				type: "warning"
			},
			2: {
				text: "已发送",
				type: "success"
			},
			3: {
				text: "发送失败",
				type: "danger"
			}
		};
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 10
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新建群发");
		const formRef = ref();
		const form = reactive({
			id: null,
			title: "",
			msg_type: "text",
			content: "",
			send_type: 0,
			send_time: ""
		});
		const rules = {
			title: [{
				required: true,
				message: "请输入消息标题",
				trigger: "blur"
			}],
			content: [{
				required: true,
				message: "请输入消息内容",
				trigger: "blur"
			}]
		};
		const loadData = async () => {
			try {
				const res = await request.get("/masssend/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		const handleAdd = () => {
			dialogTitle.value = "新建群发";
			Object.assign(form, {
				id: null,
				title: "",
				msg_type: "text",
				content: "",
				send_type: 0,
				send_time: ""
			});
			dialogVisible.value = true;
		};
		const handleEdit = (row) => {
			dialogTitle.value = "编辑群发";
			Object.assign(form, row);
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/masssend/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/masssend/edit/${form.id}`, form);
					else await request.post("/masssend/add", form);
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
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_date_picker = ElDatePicker;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[10] || (_cache[10] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "群发消息"), createElementVNode("span", { class: "card-desc" }, "管理微信公众号群发消息推送")], -1)), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[9] || (_cache[9] = createTextVNode("新建群发 ", -1))]),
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
							prop: "title",
							label: "消息标题",
							"min-width": "200"
						}),
						createVNode(_component_el_table_column, {
							prop: "msg_type_text",
							label: "消息类型",
							width: "120",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								effect: "plain",
								round: ""
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(row.msg_type_text), 1)]),
								_: 2
							}, 1024)]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "status",
							label: "发送状态",
							width: "120",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								type: statusMap[row.status]?.type || "info",
								effect: "dark",
								round: ""
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(statusMap[row.status]?.text || "未知"), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "send_time",
							label: "发送时间",
							width: "180"
						}),
						createVNode(_component_el_table_column, {
							prop: "create_time",
							label: "创建时间",
							width: "180"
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
									default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "masssend:edit"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "masssend:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data"]), createElementVNode("div", _hoisted_3, [createVNode(_component_el_pagination, {
					"current-page": queryForm.page,
					"onUpdate:currentPage": _cache[0] || (_cache[0] = ($event) => queryForm.page = $event),
					"page-size": queryForm.limit,
					"onUpdate:pageSize": _cache[1] || (_cache[1] = ($event) => queryForm.limit = $event),
					total: total.value,
					layout: "total, sizes, prev, pager, next, jumper",
					"page-sizes": [
						10,
						20,
						50
					],
					onCurrentChange: loadData,
					onSizeChange: loadData,
					background: ""
				}, null, 8, [
					"current-page",
					"page-size",
					"total"
				])])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "600px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[7] || (_cache[7] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("取消", -1)])]),
					_: 1
				}), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("确定", -1)])]),
					_: 1
				})), [[_directive_permission, "masssend:edit"]])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "80px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "标题",
							prop: "title"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.title,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.title = $event),
								placeholder: "请输入消息标题"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "消息类型",
							prop: "msg_type"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.msg_type,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.msg_type = $event)
							}, {
								default: withCtx(() => [
									createVNode(_component_el_radio, { value: "text" }, {
										default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("文本", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "image" }, {
										default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("图片", -1)])]),
										_: 1
									}),
									createVNode(_component_el_radio, { value: "news" }, {
										default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("图文", -1)])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "消息内容",
							prop: "content"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.content,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.content = $event),
								type: "textarea",
								rows: 6,
								placeholder: "请输入消息内容"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "发送方式",
							prop: "send_type"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.send_type,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.send_type = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: 0 }, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("立即发送", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: 1 }, {
									default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("定时发送", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						form.send_type === 1 ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "发送时间",
							prop: "send_time"
						}, {
							default: withCtx(() => [createVNode(_component_el_date_picker, {
								modelValue: form.send_time,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.send_time = $event),
								type: "datetime",
								placeholder: "选择发送时间",
								style: { "width": "100%" }
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true)
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-a13ae658"]]);
export { MassSendList_default as default };
