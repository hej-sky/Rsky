import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import { computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
// admin/src/api/governance/standard.ts
/**
* 规范条款 API
*/
/**
* 获取规范条款列表
*/
function getStandardList(params) {
	return request({
		url: "/governance/standards/list",
		method: "get",
		params
	});
}
/**
* 添加规范条款
*/
function addStandard(data) {
	return request({
		url: "/governance/standards/add",
		method: "post",
		data
	});
}
/**
* 编辑规范条款
*/
function editStandard(id, data) {
	return request({
		url: `/governance/standards/edit/${id}`,
		method: "post",
		data
	});
}
/**
* 删除规范条款
*/
function deleteStandard(id) {
	return request({
		url: `/governance/standards/delete/${id}`,
		method: "post"
	});
}
/**
* 校验条款编号唯一性
*/
function checkCodeUnique(code) {
	return request({
		url: "/governance/standards/check-code-unique",
		method: "get",
		params: { code }
	});
}
// admin/src/views/modules/governance/StandardList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "governance-standard-list" };
var _hoisted_2 = { class: "card-header" };
// admin/src/views/modules/governance/StandardList.vue
var StandardList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "StandardList",
	setup(__props) {
		const loading = ref(false);
		const dialogVisible = ref(false);
		const isEdit = ref(false);
		const formRef = ref();
		const searchForm = reactive({
			keyword: "",
			status: "",
			scope: ""
		});
		const pagination = reactive({
			page: 1,
			pageSize: 10,
			total: 0
		});
		const tableData = ref([]);
		const form = reactive({
			id: 0,
			code: "",
			title: "",
			scope: "all",
			content: "",
			positive_example: "",
			negative_example: "",
			rationale: "",
			status: 0
		});
		const rules = {
			code: [{
				required: true,
				message: "请输入条款编号",
				trigger: "blur"
			}, {
				validator: validateCode,
				trigger: "blur"
			}],
			title: [{
				required: true,
				message: "请输入条款标题",
				trigger: "blur"
			}],
			content: [{
				required: true,
				message: "请输入条款内容",
				trigger: "blur"
			}]
		};
		const dialogTitle = computed(() => isEdit.value ? "编辑规范条款" : "添加规范条款");
		function getScopeType(scope) {
			return {
				all: "info",
				backend: "primary",
				frontend: "success",
				database: "warning"
			}[scope] || "info";
		}
		function getScopeLabel(scope) {
			return {
				all: "全部",
				backend: "后端",
				frontend: "前端",
				database: "数据库"
			}[scope] || scope;
		}
		function getStatusType(status) {
			return {
				0: "info",
				1: "success",
				2: "danger"
			}[status] || "info";
		}
		function getStatusLabel(status) {
			return {
				0: "待确认",
				1: "生效",
				2: "废弃"
			}[status] || "未知";
		}
		async function validateCode(_rule, value, callback) {
			if (!value) return callback(/* @__PURE__ */ new Error("请输入条款编号"));
			if (isEdit.value && value === form.code) return callback();
			try {
				if (!(await checkCodeUnique(value)).data.is_unique) callback(/* @__PURE__ */ new Error("条款编号已存在"));
				else callback();
			} catch {
				callback(/* @__PURE__ */ new Error("校验失败"));
			}
		}
		async function fetchData() {
			loading.value = true;
			try {
				const res = await getStandardList({
					page: pagination.page,
					limit: pagination.pageSize,
					...searchForm
				});
				tableData.value = res.data.list || [];
				pagination.total = res.data.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		}
		function handleSearch() {
			pagination.page = 1;
			fetchData();
		}
		function handleReset() {
			searchForm.keyword = "";
			searchForm.status = "";
			searchForm.scope = "";
			pagination.page = 1;
			fetchData();
		}
		function handleSizeChange() {
			fetchData();
		}
		function handleCurrentChange() {
			fetchData();
		}
		function handleAdd() {
			isEdit.value = false;
			Object.assign(form, {
				id: 0,
				code: "",
				title: "",
				scope: "all",
				content: "",
				positive_example: "",
				negative_example: "",
				rationale: "",
				status: 0
			});
			dialogVisible.value = true;
		}
		function handleEdit(row) {
			isEdit.value = true;
			Object.assign(form, row);
			dialogVisible.value = true;
		}
		function handleDetail(row) {
			isEdit.value = true;
			Object.assign(form, row);
			dialogVisible.value = true;
		}
		async function handleDelete(row) {
			try {
				await ElMessageBox.confirm("确定要删除该条款吗？", "提示", { type: "warning" });
				await deleteStandard(row.id);
				ElMessage.success("删除成功");
				fetchData();
			} catch {}
		}
		async function handleSubmit() {
			try {
				await formRef.value.validate();
				if (isEdit.value) {
					await editStandard(form.id, form);
					ElMessage.success("编辑成功");
				} else {
					await addStandard(form);
					ElMessage.success("添加成功");
				}
				dialogVisible.value = false;
				fetchData();
			} catch {
				console.error("提交失败");
			}
		}
		onMounted(() => {
			fetchData();
		});
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_dialog = ElDialog;
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, { class: "box-card" }, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[16] || (_cache[16] = createElementVNode("span", null, "规范条款管理", -1)), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleAdd,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("添加条款", -1)])]),
						_: 1
					})])]),
					default: withCtx(() => [
						createVNode(_component_el_form, {
							model: searchForm,
							inline: "",
							size: "small"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, { label: "关键词" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: searchForm.keyword,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => searchForm.keyword = $event),
										placeholder: "标题/编号",
										clearable: ""
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "状态" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: searchForm.status,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => searchForm.status = $event),
										placeholder: "全部",
										clearable: ""
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "待确认",
												value: 0
											}),
											createVNode(_component_el_option, {
												label: "生效",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "废弃",
												value: 2
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "适用范围" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: searchForm.scope,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => searchForm.scope = $event),
										placeholder: "全部",
										clearable: ""
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: "all"
											}),
											createVNode(_component_el_option, {
												label: "后端",
												value: "backend"
											}),
											createVNode(_component_el_option, {
												label: "前端",
												value: "frontend"
											}),
											createVNode(_component_el_option, {
												label: "数据库",
												value: "database"
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: handleSearch,
										size: "small"
									}, {
										default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("查询", -1)])]),
										_: 1
									}), createVNode(_component_el_button, {
										onClick: handleReset,
										size: "small"
									}, {
										default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"]),
						withDirectives((openBlock(), createBlock(_component_el_table, {
							data: tableData.value,
							style: { "width": "100%" }
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									prop: "code",
									label: "条款编号",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "title",
									label: "条款标题",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "scope",
									label: "适用范围",
									width: "100"
								}, {
									default: withCtx((scope) => [createVNode(_component_el_tag, {
										size: "small",
										type: getScopeType(scope.row.scope)
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getScopeLabel(scope.row.scope)), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "100"
								}, {
									default: withCtx((scope) => [createVNode(_component_el_tag, {
										size: "small",
										type: getStatusType(scope.row.status)
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getStatusLabel(scope.row.status)), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "creator_id",
									label: "创建人",
									width: "100"
								}),
								createVNode(_component_el_table_column, {
									prop: "create_time",
									label: "创建时间",
									width: "160"
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "200",
									fixed: "right"
								}, {
									default: withCtx((scope) => [
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleDetail(scope.row)
										}, {
											default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("详情", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleEdit(scope.row),
											type: "primary"
										}, {
											default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleDelete(scope.row),
											type: "danger"
										}, {
											default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"])), [[_directive_loading, loading.value]]),
						createVNode(_component_el_pagination, {
							currentPage: pagination.page,
							"onUpdate:currentPage": _cache[3] || (_cache[3] = ($event) => pagination.page = $event),
							"page-size": pagination.pageSize,
							"onUpdate:pageSize": _cache[4] || (_cache[4] = ($event) => pagination.pageSize = $event),
							total: pagination.total,
							layout: "total, prev, pager, next, jumper",
							onSizeChange: handleSizeChange,
							onCurrentChange: handleCurrentChange,
							style: {
								"margin-top": "20px",
								"text-align": "right"
							}
						}, null, 8, [
							"currentPage",
							"page-size",
							"total"
						])
					]),
					_: 1
				}),
				createCommentVNode(" 详情/编辑弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => dialogVisible.value = $event),
					title: unref(dialogTitle),
					width: "800px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, {
						size: "small",
						onClick: _cache[13] || (_cache[13] = ($event) => dialogVisible.value = false)
					}, {
						default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						size: "small",
						type: "primary",
						onClick: handleSubmit
					}, {
						default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("确定", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: form,
						"label-width": "120px",
						size: "small",
						rules,
						ref_key: "formRef",
						ref: formRef
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, {
								label: "条款编号",
								prop: "code"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.code,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.code = $event),
									placeholder: "如：PSR-001",
									clearable: "",
									disabled: isEdit.value
								}, null, 8, ["modelValue", "disabled"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "条款标题",
								prop: "title"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.title,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.title = $event),
									placeholder: "请输入条款标题",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "适用范围",
								prop: "scope"
							}, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: form.scope,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.scope = $event),
									placeholder: "请选择适用范围"
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "全部",
											value: "all"
										}),
										createVNode(_component_el_option, {
											label: "后端",
											value: "backend"
										}),
										createVNode(_component_el_option, {
											label: "前端",
											value: "frontend"
										}),
										createVNode(_component_el_option, {
											label: "数据库",
											value: "database"
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "条款内容",
								prop: "content"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.content,
									"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.content = $event),
									type: "textarea",
									rows: 5,
									placeholder: "请输入条款内容"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "正面示例" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.positive_example,
									"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.positive_example = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入正面示例代码"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "反面示例" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.negative_example,
									"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.negative_example = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入反面示例代码"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "条款依据" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.rationale,
									"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.rationale = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入条款依据"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "状态" }, {
								default: withCtx(() => [createVNode(_component_el_radio_group, {
									modelValue: form.status,
									"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.status = $event)
								}, {
									default: withCtx(() => [
										createVNode(_component_el_radio, { value: 0 }, {
											default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("待确认", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 1 }, {
											default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("生效", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 2 }, {
											default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("废弃", -1)])]),
											_: 1
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"])
			]);
		};
	}
}), [["__scopeId", "data-v-0d07fe58"]]);
export { StandardList_default as default };
