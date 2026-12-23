import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Search } from "@element-plus/icons-vue";
// admin/src/views/modules/user/UserGroupList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = {
	key: 0,
	class: "batch-action-bar"
};
var _hoisted_5 = { class: "batch-tip" };
var _hoisted_6 = { class: "pagination-area" };
// admin/src/views/modules/user/UserGroupList.vue
var UserGroupList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "UserGroupList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: "",
			status: "",
			level: ""
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增会员组");
		const formRef = ref();
		const submitting = ref(false);
		const selectedRows = ref([]);
		const form = reactive({
			id: null,
			name: "",
			description: "",
			level: 0,
			price: 0,
			duration_days: 0,
			status: 1,
			sort: 0
		});
		const rules = { name: [{
			required: true,
			message: "请输入会员组名称",
			trigger: "blur"
		}] };
		/**
		* 获取等级标签类型
		*/
		const getLevelTagType = (level) => {
			if (level === 0) return "info";
			if (level < 10) return "info";
			if (level < 20) return "primary";
			if (level < 30) return "success";
			return "warning";
		};
		/**
		* 加载会员组列表数据
		*/
		const loadData = async () => {
			try {
				const res = await request.get("/user-group/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 重置查询条件
		*/
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.level = "";
			queryForm.page = 1;
			loadData();
		};
		/**
		* 重置表单
		*/
		const resetForm = () => {
			Object.assign(form, {
				id: null,
				name: "",
				description: "",
				level: 0,
				price: 0,
				duration_days: 0,
				status: 1,
				sort: 0
			});
		};
		/**
		* 新增会员组
		*/
		const handleAdd = () => {
			dialogTitle.value = "新增会员组";
			resetForm();
			dialogVisible.value = true;
		};
		/**
		* 编辑会员组
		*/
		const handleEdit = (row) => {
			dialogTitle.value = "编辑会员组";
			Object.assign(form, row);
			dialogVisible.value = true;
		};
		/**
		* 切换会员组状态
		*/
		const handleToggleStatus = async (row) => {
			const newStatus = row.status === 1 ? 0 : 1;
			const actionText = newStatus === 1 ? "启用" : "禁用";
			try {
				await ElMessageBox.confirm(`确定要${actionText}该会员组吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/user-group/update-status/${row.id}`, { status: newStatus });
				ElMessage.success(`${actionText}成功`);
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 删除会员组
		*/
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该会员组吗？删除后无法恢复。", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/user-group/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 处理表格选择变化
		*/
		const handleSelectionChange = (rows) => {
			selectedRows.value = rows;
		};
		/**
		* 清除选择
		*/
		const clearSelection = () => {
			selectedRows.value = [];
		};
		/**
		* 批量删除
		*/
		const handleBatchDelete = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要删除的会员组");
				return;
			}
			try {
				await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 个会员组吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/user-group/batch-delete", { ids });
				ElMessage.success("批量删除成功");
				clearSelection();
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 提交表单
		*/
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) {
					submitting.value = true;
					try {
						if (form.id) await request.post(`/user-group/edit/${form.id}`, form);
						else await request.post("/user-group/add", form);
						ElMessage.success("操作成功");
						dialogVisible.value = false;
						loadData();
					} catch (error) {
						console.error(error);
					} finally {
						submitting.value = false;
					}
				}
			});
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
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_input_number = ElInputNumber;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[14] || (_cache[14] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "会员组管理"), createElementVNode("span", { class: "card-desc" }, "管理会员组、等级和价格配置")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[13] || (_cache[13] = createTextVNode("新增会员组 ", -1))]),
					_: 1
				})), [[_directive_permission, "user-group:add"]])])]),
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
									placeholder: "搜索会员组名称或描述",
									clearable: "",
									"prefix-icon": unref(Search),
									style: { "width": "240px" }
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
									default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("搜索", -1)])]),
									_: 1
								}), createVNode(_component_el_button, { onClick: resetQuery }, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"])]),
					selectedRows.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_4, [
						createElementVNode("span", _hoisted_5, "已选择 " + toDisplayString(selectedRows.value.length) + " 项", 1),
						withDirectives((openBlock(), createBlock(_component_el_button, {
							type: "danger",
							size: "small",
							onClick: handleBatchDelete
						}, {
							default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("批量删除", -1)])]),
							_: 1
						})), [[_directive_permission, "user-group:batchDelete"]]),
						createVNode(_component_el_button, {
							size: "small",
							onClick: clearSelection
						}, {
							default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("取消选择", -1)])]),
							_: 1
						})
					])) : createCommentVNode("v-if", true),
					createVNode(_component_el_table, {
						data: tableData.value,
						style: { "width": "100%" },
						stripe: "",
						onSelectionChange: handleSelectionChange
					}, {
						default: withCtx(() => [
							createVNode(_component_el_table_column, {
								type: "selection",
								width: "50",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "id",
								label: "ID",
								width: "70",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "name",
								label: "会员组名称",
								"min-width": "150"
							}),
							createVNode(_component_el_table_column, {
								label: "等级",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: getLevelTagType(row.level),
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.level_text || "等级" + row.level), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "price_format",
								label: "价格",
								width: "100",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								label: "有效期",
								width: "120",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createTextVNode(toDisplayString(row.duration_text || (row.duration_days > 0 ? row.duration_days + "天" : "永久")), 1)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "description",
								label: "描述",
								"min-width": "200",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								label: "用户数",
								width: "90",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: "info",
									effect: "plain",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.user_count || 0), 1)]),
									_: 2
								}, 1024)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "sort",
								label: "排序",
								width: "80",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								label: "状态",
								width: "90",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: row.status === 1 ? "success" : "info",
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.status_text), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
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
										default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "user-group:edit"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									withDirectives((openBlock(), createBlock(_component_el_button, {
										type: row.status === 1 ? "warning" : "success",
										size: "small",
										link: "",
										onClick: ($event) => handleToggleStatus(row)
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "禁用" : "启用"), 1)]),
										_: 2
									}, 1032, ["type", "onClick"])), [[_directive_permission, "user-group:updateStatus"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "user-group:delete"]])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"]),
					createElementVNode("div", _hoisted_6, [createVNode(_component_el_pagination, {
						"current-page": queryForm.page,
						"onUpdate:currentPage": _cache[2] || (_cache[2] = ($event) => queryForm.page = $event),
						"page-size": queryForm.limit,
						"onUpdate:pageSize": _cache[3] || (_cache[3] = ($event) => queryForm.limit = $event),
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
					])])
				]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "700px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[11] || (_cache[11] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit,
					loading: submitting.value
				}, {
					default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("确定", -1)])]),
					_: 1
				}, 8, ["loading"])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "会员组名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.name = $event),
								placeholder: "请输入会员组名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "会员组描述",
							prop: "description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.description,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.description = $event),
								type: "textarea",
								rows: 3,
								placeholder: "请输入会员组描述"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [
								createVNode(_component_el_col, { span: 8 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "会员等级",
										prop: "level"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.level,
											"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.level = $event),
											min: 0,
											max: 100,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}),
								createVNode(_component_el_col, { span: 8 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "价格(元)",
										prop: "price"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.price,
											"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.price = $event),
											min: 0,
											precision: 2,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}),
								createVNode(_component_el_col, { span: 8 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "有效期(天)",
										prop: "duration_days"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.duration_days,
											"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.duration_days = $event),
											min: 0,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"]), _cache[21] || (_cache[21] = createElementVNode("div", { style: {
											"font-size": "12px",
											"color": "#909399",
											"margin-top": "4px"
										} }, "0表示永久", -1))]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "状态",
									prop: "status"
								}, {
									default: withCtx(() => [createVNode(_component_el_radio_group, {
										modelValue: form.status,
										"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.status = $event)
									}, {
										default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
											default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("启用", -1)])]),
											_: 1
										}), createVNode(_component_el_radio, { value: 0 }, {
											default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("禁用", -1)])]),
											_: 1
										})]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "排序",
									prop: "sort"
								}, {
									default: withCtx(() => [createVNode(_component_el_input_number, {
										modelValue: form.sort,
										"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.sort = $event),
										min: 0,
										max: 999,
										style: { "width": "100%" }
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-c1e48e2a"]]);
export { UserGroupList_default as default };
