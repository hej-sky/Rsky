import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, r as useUserStore, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Search } from "@element-plus/icons-vue";
// admin/src/views/AdminList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = { class: "pagination-area" };
// admin/src/views/AdminList.vue
var AdminList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "AdminList",
	setup(__props) {
		const userStore = useUserStore();
		const isSuperAdmin = computed(() => userStore.userInfo?.id === 1);
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: ""
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增管理员");
		const formRef = ref();
		const form = reactive({
			id: null,
			username: "",
			password: "",
			nickname: "",
			role_id: null,
			status: 1
		});
		const roleList = ref([]);
		const changePasswordVisible = ref(false);
		const changePasswordLoading = ref(false);
		const currentAdmin = ref(null);
		const passwordFormRef = ref();
		const passwordForm = reactive({
			new_password: "",
			confirm_password: ""
		});
		const validateConfirmPassword = (rule, value, callback) => {
			if (value !== passwordForm.new_password) callback(/* @__PURE__ */ new Error("两次输入的密码不一致"));
			else callback();
		};
		const rules = {
			username: [{
				required: true,
				message: "请输入用户名",
				trigger: "blur"
			}],
			nickname: [{
				required: true,
				message: "请输入昵称",
				trigger: "blur"
			}]
		};
		const passwordRules = {
			new_password: [{
				required: true,
				message: "请输入新密码",
				trigger: "blur"
			}, {
				min: 6,
				message: "密码长度不能少于6位",
				trigger: "blur"
			}],
			confirm_password: [{
				required: true,
				message: "请再次输入新密码",
				trigger: "blur"
			}, {
				validator: validateConfirmPassword,
				trigger: "blur"
			}]
		};
		const loadData = async () => {
			try {
				const res = await request.get("/admin/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		const loadRoles = async () => {
			try {
				const res = await request.get("/role/all");
				roleList.value = res.data;
			} catch (error) {
				console.error(error);
			}
		};
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.page = 1;
			loadData();
		};
		const handleAdd = () => {
			dialogTitle.value = "新增管理员";
			Object.assign(form, {
				id: null,
				username: "",
				password: "",
				nickname: "",
				role_id: null,
				status: 1
			});
			dialogVisible.value = true;
		};
		const handleEdit = (row) => {
			dialogTitle.value = "编辑管理员";
			Object.assign(form, {
				id: row.id,
				username: row.username,
				password: "",
				nickname: row.nickname,
				role_id: row.role_id,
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
				await request.post(`/admin/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleChangePassword = (row) => {
			currentAdmin.value = row;
			passwordForm.new_password = "";
			passwordForm.confirm_password = "";
			changePasswordVisible.value = true;
		};
		const submitChangePassword = async () => {
			await passwordFormRef.value?.validate(async (valid) => {
				if (valid) {
					changePasswordLoading.value = true;
					try {
						await request.post(`/admin/changePassword/${currentAdmin.value.id}`, { new_password: passwordForm.new_password });
						ElMessage.success("密码修改成功");
						changePasswordVisible.value = false;
					} catch (error) {
						console.error(error);
					} finally {
						changePasswordLoading.value = false;
					}
				}
			});
		};
		const handleResetPassword = async (row) => {
			try {
				await ElMessageBox.confirm(`确定要将管理员 "${row.nickname || row.username}" 的密码重置为默认密码(rsky@123)吗？`, "重置密码", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/admin/resetPassword/${row.id}`);
				ElMessage.success("密码已重置为默认密码(rsky@123)");
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/admin/edit/${form.id}`, form);
					else await request.post("/admin/add", form);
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
			loadRoles();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[15] || (_cache[15] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "管理员管理"), createElementVNode("span", { class: "card-desc" }, "管理系统管理员账号及权限分配")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[14] || (_cache[14] = createTextVNode("新增 ", -1))]),
						_: 1
					})), [[_directive_permission, "admin:add"]])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_3, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: queryForm.keyword,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.keyword = $event),
									placeholder: "搜索用户名或昵称",
									clearable: "",
									"prefix-icon": unref(Search),
									style: { "width": "240px" }
								}, null, 8, ["modelValue", "prefix-icon"])]),
								_: 1
							}), createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: loadData
								}, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("搜索", -1)])]),
									_: 1
								}), createVNode(_component_el_button, { onClick: resetQuery }, {
									default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}, 8, ["model"])]),
						createVNode(_component_el_table, {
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
									prop: "username",
									label: "用户名",
									"min-width": "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "nickname",
									label: "昵称",
									"min-width": "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "role_name",
									label: "角色",
									"min-width": "120"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										effect: "plain",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.role?.name || "-"), 1)]),
										_: 2
									}, 1024)]),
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
									width: "280",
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
											default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "admin:edit"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										isSuperAdmin.value && row.id !== 1 ? withDirectives((openBlock(), createBlock(_component_el_button, {
											key: 0,
											type: "warning",
											size: "small",
											link: "",
											onClick: ($event) => handleChangePassword(row)
										}, {
											default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("改密", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "admin:password"]]) : createCommentVNode("v-if", true),
										isSuperAdmin.value && row.id !== 1 ? (openBlock(), createBlock(_component_el_divider, {
											key: 1,
											direction: "vertical"
										})) : createCommentVNode("v-if", true),
										isSuperAdmin.value && row.id !== 1 ? withDirectives((openBlock(), createBlock(_component_el_button, {
											key: 2,
											type: "info",
											size: "small",
											link: "",
											onClick: ($event) => handleResetPassword(row)
										}, {
											default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("重置密码", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "admin:resetPassword"]]) : createCommentVNode("v-if", true),
										isSuperAdmin.value && row.id !== 1 ? (openBlock(), createBlock(_component_el_divider, {
											key: 3,
											direction: "vertical"
										})) : createCommentVNode("v-if", true),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "admin:delete"]])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_4, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[1] || (_cache[1] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[2] || (_cache[2] = ($event) => queryForm.limit = $event),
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
				}),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "500px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[8] || (_cache[8] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleSubmit
					}, {
						default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("确定", -1)])]),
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
								label: "用户名",
								prop: "username"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.username,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.username = $event),
									disabled: !!form.id,
									placeholder: "请输入用户名"
								}, null, 8, ["modelValue", "disabled"])]),
								_: 1
							}),
							!form.id ? (openBlock(), createBlock(_component_el_form_item, {
								key: 0,
								label: "密码",
								prop: "password"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.password,
									"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.password = $event),
									type: "password",
									placeholder: "请输入密码",
									"show-password": ""
								}, null, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							createVNode(_component_el_form_item, {
								label: "昵称",
								prop: "nickname"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.nickname,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.nickname = $event),
									placeholder: "请输入昵称"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "角色",
								prop: "role_id"
							}, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: form.role_id,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.role_id = $event),
									placeholder: "请选择角色",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(roleList.value, (item) => {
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
								label: "状态",
								prop: "status"
							}, {
								default: withCtx(() => [createVNode(_component_el_radio_group, {
									modelValue: form.status,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.status = $event)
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
							})
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"]),
				createVNode(_component_el_dialog, {
					modelValue: changePasswordVisible.value,
					"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => changePasswordVisible.value = $event),
					title: "修改管理员密码",
					width: "450px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[12] || (_cache[12] = ($event) => changePasswordVisible.value = false) }, {
						default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: submitChangePassword,
						loading: changePasswordLoading.value
					}, {
						default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: passwordForm,
						rules: passwordRules,
						ref_key: "passwordFormRef",
						ref: passwordFormRef,
						"label-width": "80px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, { label: "管理员" }, {
								default: withCtx(() => [createElementVNode("span", null, toDisplayString(currentAdmin.value?.username) + " (" + toDisplayString(currentAdmin.value?.nickname) + ")", 1)]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "新密码",
								prop: "new_password"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: passwordForm.new_password,
									"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => passwordForm.new_password = $event),
									type: "password",
									placeholder: "请输入新密码",
									"show-password": ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "确认密码",
								prop: "confirm_password"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: passwordForm.confirm_password,
									"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => passwordForm.confirm_password = $event),
									type: "password",
									placeholder: "请再次输入新密码",
									"show-password": ""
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
}), [["__scopeId", "data-v-b450cda0"]]);
export { AdminList_default as default };
