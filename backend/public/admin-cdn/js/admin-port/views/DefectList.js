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
import { computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, toDisplayString, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
// admin/src/api/governance/defect.ts
/**
* 缺陷清单 API
*/
/**
* 获取缺陷清单列表
*/
function getDefectList(params) {
	return request({
		url: "/governance/defects/list",
		method: "get",
		params
	});
}
/**
* 添加缺陷
*/
function addDefect(data) {
	return request({
		url: "/governance/defects/add",
		method: "post",
		data
	});
}
/**
* 编辑缺陷
*/
function editDefect(id, data) {
	return request({
		url: `/governance/defects/edit/${id}`,
		method: "post",
		data
	});
}
/**
* 删除缺陷
*/
function deleteDefect(id) {
	return request({
		url: `/governance/defects/delete/${id}`,
		method: "post"
	});
}
/**
* 校验缺陷编号唯一性
*/
function checkDefectCodeUnique(code) {
	return request({
		url: "/governance/defects/check-code-unique",
		method: "get",
		params: { code }
	});
}
/**
* 执行修复验证
*/
function verifyDefect(id, data) {
	return request({
		url: `/governance/defects/${id}/verify`,
		method: "post",
		data
	});
}
// admin/src/views/modules/governance/DefectList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "governance-defect-list" };
var _hoisted_2 = { class: "card-header" };
// admin/src/views/modules/governance/DefectList.vue
var DefectList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "DefectList",
	setup(__props) {
		const loading = ref(false);
		const dialogVisible = ref(false);
		const verifyDialogVisible = ref(false);
		const isEdit = ref(false);
		const formRef = ref();
		const verifyFormRef = ref();
		const searchForm = reactive({
			keyword: "",
			status: "",
			severity: "",
			module: ""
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
			module: "",
			location: "",
			severity: 1,
			phenomenon: "",
			impact: "",
			suggestion: "",
			status: 0
		});
		const verifyForm = reactive({
			before_result: "",
			after_result: "",
			verify_steps: ""
		});
		const currentDefectId = ref(0);
		const rules = {
			code: [{
				required: true,
				message: "请输入缺陷编号",
				trigger: "blur"
			}, {
				validator: validateCode,
				trigger: "blur"
			}],
			title: [{
				required: true,
				message: "请输入缺陷标题",
				trigger: "blur"
			}],
			module: [{
				required: true,
				message: "请输入所属模块",
				trigger: "blur"
			}],
			location: [{
				required: true,
				message: "请输入代码位置",
				trigger: "blur"
			}],
			phenomenon: [{
				required: true,
				message: "请输入现象描述",
				trigger: "blur"
			}]
		};
		const verifyRules = {
			before_result: [{
				required: true,
				message: "请输入修复前结果",
				trigger: "blur"
			}],
			after_result: [{
				required: true,
				message: "请输入修复后结果",
				trigger: "blur"
			}],
			verify_steps: [{
				required: true,
				message: "请输入验证步骤",
				trigger: "blur"
			}]
		};
		const dialogTitle = computed(() => isEdit.value ? "编辑缺陷" : "添加缺陷");
		function getSeverityType(severity) {
			return {
				0: "info",
				1: "warning",
				2: "danger",
				3: "danger"
			}[severity] || "info";
		}
		function getSeverityLabel(severity) {
			return {
				0: "低",
				1: "中",
				2: "高",
				3: "紧急"
			}[severity] || "未知";
		}
		function getStatusType(status) {
			return {
				0: "info",
				1: "primary",
				2: "warning",
				3: "success",
				4: "success",
				5: "danger",
				6: "info"
			}[status] || "info";
		}
		function getStatusLabel(status) {
			return {
				0: "待确认",
				1: "已确认",
				2: "修复中",
				3: "待验证",
				4: "已修复",
				5: "已回退",
				6: "关闭"
			}[status] || "未知";
		}
		async function validateCode(_rule, value, callback) {
			if (!value) return callback(/* @__PURE__ */ new Error("请输入缺陷编号"));
			if (isEdit.value && value === form.code) return callback();
			try {
				if (!(await checkDefectCodeUnique(value)).data.is_unique) callback(/* @__PURE__ */ new Error("缺陷编号已存在"));
				else callback();
			} catch {
				callback(/* @__PURE__ */ new Error("校验失败"));
			}
		}
		async function fetchData() {
			loading.value = true;
			try {
				const res = await getDefectList({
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
			searchForm.severity = "";
			searchForm.module = "";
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
				module: "",
				location: "",
				severity: 1,
				phenomenon: "",
				impact: "",
				suggestion: "",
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
		function handleVerify(row) {
			currentDefectId.value = row.id;
			Object.assign(verifyForm, {
				before_result: "",
				after_result: "",
				verify_steps: ""
			});
			verifyDialogVisible.value = true;
		}
		async function handleVerifySubmit() {
			try {
				await verifyFormRef.value.validate();
				await verifyDefect(currentDefectId.value, verifyForm);
				ElMessage.success("验证通过");
				verifyDialogVisible.value = false;
				fetchData();
			} catch {
				console.error("验证失败");
			}
		}
		async function handleDelete(row) {
			try {
				await ElMessageBox.confirm("确定要删除该缺陷记录吗？", "提示", { type: "warning" });
				await deleteDefect(row.id);
				ElMessage.success("删除成功");
				fetchData();
			} catch {}
		}
		async function handleSubmit() {
			try {
				await formRef.value.validate();
				if (isEdit.value) {
					await editDefect(form.id, form);
					ElMessage.success("编辑成功");
				} else {
					await addDefect(form);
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
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[23] || (_cache[23] = createElementVNode("span", null, "缺陷清单管理", -1)), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleAdd,
						size: "small"
					}, {
						default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("添加缺陷", -1)])]),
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
										placeholder: "标题/编号/位置",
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
												label: "已确认",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "修复中",
												value: 2
											}),
											createVNode(_component_el_option, {
												label: "待验证",
												value: 3
											}),
											createVNode(_component_el_option, {
												label: "已修复",
												value: 4
											}),
											createVNode(_component_el_option, {
												label: "已回退",
												value: 5
											}),
											createVNode(_component_el_option, {
												label: "关闭",
												value: 6
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "严重程度" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: searchForm.severity,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => searchForm.severity = $event),
										placeholder: "全部",
										clearable: ""
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "低",
												value: 0
											}),
											createVNode(_component_el_option, {
												label: "中",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "高",
												value: 2
											}),
											createVNode(_component_el_option, {
												label: "紧急",
												value: 3
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "所属模块" }, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: searchForm.module,
										"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => searchForm.module = $event),
										placeholder: "模块名",
										clearable: ""
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: handleSearch,
										size: "small"
									}, {
										default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("查询", -1)])]),
										_: 1
									}), createVNode(_component_el_button, {
										onClick: handleReset,
										size: "small"
									}, {
										default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("重置", -1)])]),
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
									label: "缺陷编号",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "title",
									label: "缺陷标题",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "module",
									label: "所属模块",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "severity",
									label: "严重程度",
									width: "100"
								}, {
									default: withCtx((scope) => [createVNode(_component_el_tag, {
										size: "small",
										type: getSeverityType(scope.row.severity)
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getSeverityLabel(scope.row.severity)), 1)]),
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
									prop: "create_time",
									label: "创建时间",
									width: "160"
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "250",
									fixed: "right"
								}, {
									default: withCtx((scope) => [
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleDetail(scope.row)
										}, {
											default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("详情", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleEdit(scope.row),
											type: "primary"
										}, {
											default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleVerify(scope.row),
											type: "success"
										}, {
											default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("验证", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_button, {
											size: "small",
											onClick: ($event) => handleDelete(scope.row),
											type: "danger"
										}, {
											default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("删除", -1)])]),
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
							"onUpdate:currentPage": _cache[4] || (_cache[4] = ($event) => pagination.page = $event),
							"page-size": pagination.pageSize,
							"onUpdate:pageSize": _cache[5] || (_cache[5] = ($event) => pagination.pageSize = $event),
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
					"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "800px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, {
						size: "small",
						onClick: _cache[15] || (_cache[15] = ($event) => dialogVisible.value = false)
					}, {
						default: withCtx(() => [..._cache[37] || (_cache[37] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						size: "small",
						type: "primary",
						onClick: handleSubmit
					}, {
						default: withCtx(() => [..._cache[38] || (_cache[38] = [createTextVNode("确定", -1)])]),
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
								label: "缺陷编号",
								prop: "code"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.code,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.code = $event),
									placeholder: "如：DEF-001",
									clearable: "",
									disabled: isEdit.value
								}, null, 8, ["modelValue", "disabled"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "缺陷标题",
								prop: "title"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.title,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.title = $event),
									placeholder: "请输入缺陷标题",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "所属模块",
								prop: "module"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.module,
									"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.module = $event),
									placeholder: "请输入所属模块",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "代码位置",
								prop: "location"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.location,
									"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.location = $event),
									placeholder: "如：backend/app/controller/admin/UserController.php:123",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "严重程度",
								prop: "severity"
							}, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: form.severity,
									"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.severity = $event),
									placeholder: "请选择严重程度"
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "低",
											value: 0
										}),
										createVNode(_component_el_option, {
											label: "中",
											value: 1
										}),
										createVNode(_component_el_option, {
											label: "高",
											value: 2
										}),
										createVNode(_component_el_option, {
											label: "紧急",
											value: 3
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "现象描述",
								prop: "phenomenon"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.phenomenon,
									"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.phenomenon = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入现象描述"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "影响范围" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.impact,
									"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.impact = $event),
									type: "textarea",
									rows: 2,
									placeholder: "请输入影响范围"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "修复建议" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.suggestion,
									"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.suggestion = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入修复建议"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "状态" }, {
								default: withCtx(() => [createVNode(_component_el_radio_group, {
									modelValue: form.status,
									"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => form.status = $event)
								}, {
									default: withCtx(() => [
										createVNode(_component_el_radio, { value: 0 }, {
											default: withCtx(() => [..._cache[30] || (_cache[30] = [createTextVNode("待确认", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 1 }, {
											default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("已确认", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 2 }, {
											default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("修复中", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 3 }, {
											default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode("待验证", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 4 }, {
											default: withCtx(() => [..._cache[34] || (_cache[34] = [createTextVNode("已修复", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 5 }, {
											default: withCtx(() => [..._cache[35] || (_cache[35] = [createTextVNode("已回退", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: 6 }, {
											default: withCtx(() => [..._cache[36] || (_cache[36] = [createTextVNode("关闭", -1)])]),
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
				}, 8, ["modelValue", "title"]),
				createCommentVNode(" 验证弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: verifyDialogVisible.value,
					"onUpdate:modelValue": _cache[21] || (_cache[21] = ($event) => verifyDialogVisible.value = $event),
					title: "修复验证",
					width: "600px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, {
						size: "small",
						onClick: _cache[20] || (_cache[20] = ($event) => verifyDialogVisible.value = false)
					}, {
						default: withCtx(() => [..._cache[39] || (_cache[39] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						size: "small",
						type: "success",
						onClick: handleVerifySubmit
					}, {
						default: withCtx(() => [..._cache[40] || (_cache[40] = [createTextVNode("确定验证", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: verifyForm,
						"label-width": "120px",
						size: "small",
						rules: verifyRules,
						ref_key: "verifyFormRef",
						ref: verifyFormRef
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, {
								label: "修复前结果",
								prop: "before_result"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: verifyForm.before_result,
									"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => verifyForm.before_result = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入修复前的结果"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "修复后结果",
								prop: "after_result"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: verifyForm.after_result,
									"onUpdate:modelValue": _cache[18] || (_cache[18] = ($event) => verifyForm.after_result = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入修复后的结果"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "验证步骤",
								prop: "verify_steps"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: verifyForm.verify_steps,
									"onUpdate:modelValue": _cache[19] || (_cache[19] = ($event) => verifyForm.verify_steps = $event),
									type: "textarea",
									rows: 3,
									placeholder: "请输入验证步骤"
								}, null, 8, ["modelValue"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-630cb7cd"]]);
export { DefectList_default as default };
