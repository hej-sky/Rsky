import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElEmpty } from "../chunks/css-txG5awG-.js";
import { t as ElAvatar } from "../chunks/css-B_o-SSao.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, normalizeClass, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { ChatDotRound, CopyDocument, Edit, Plus, Search } from "@element-plus/icons-vue";
// admin/src/composables/useWechatPlugin.ts
/**
* 微信插件状态检查 Composable
*
* 用于检查微信插件是否已安装、是否启用、接口是否可用
*
* 修复 P1-12: 之前嵌套 try/catch 全部静默吞错，排查问题时无法定位
* 改为单层 try/catch + 显式日志记录（开发模式 console，生产模式可对接 Sentry）
*/
var logger = { warn(msg, err) {} };
var wechatPluginStatus = ref(null);
function useWechatPlugin() {
	/**
	* 检查微信插件完整状态
	*
	* @returns Promise<{ installed: boolean, enabled: boolean, apiAvailable: boolean }>
	*/
	const checkWechatPlugin = async () => {
		try {
			let installed = false;
			try {
				const moduleRes = await request.get("/module/list");
				installed = !!(moduleRes.data?.list || moduleRes.data || []).find((m) => m.code === "wechat");
			} catch (err) {
				logger.warn("检查模块列表失败，回退到 wechat/config 接口探测", err);
				try {
					await request.get("/wechat/config");
					installed = true;
				} catch (err2) {
					logger.warn("微信插件未安装或不可访问", err2);
				}
			}
			if (!installed) {
				wechatPluginStatus.value = {
					installed: false,
					enabled: false,
					apiAvailable: false
				};
				return wechatPluginStatus.value;
			}
			try {
				const serviceEnabled = (await request.get("/wechat/config")).data?.wechat_service_enabled;
				wechatPluginStatus.value = {
					installed: true,
					enabled: !!serviceEnabled,
					apiAvailable: !!serviceEnabled
				};
				return wechatPluginStatus.value;
			} catch (err) {
				logger.warn("获取微信配置失败", err);
				wechatPluginStatus.value = {
					installed: true,
					enabled: true,
					apiAvailable: false
				};
				return wechatPluginStatus.value;
			}
		} catch (err) {
			logger.warn("checkWechatPlugin 顶层异常", err);
			wechatPluginStatus.value = {
				installed: false,
				enabled: false,
				apiAvailable: false
			};
			return wechatPluginStatus.value;
		}
	};
	/**
	* 检查是否可以显示微信相关功能按钮
	*
	* @returns boolean - 是否显示
	*/
	const shouldShowWechatFeatures = async () => {
		const status = await checkWechatPlugin();
		return status.installed && status.enabled && status.apiAvailable;
	};
	/**
	* 获取完整的插件状态描述
	*
	* @returns string - 状态描述
	*/
	const getWechatPluginStatusMessage = async () => {
		const status = await checkWechatPlugin();
		if (!status.installed) return "微信插件未安装，请先在模块管理中安装微信插件";
		if (!status.enabled) return "微信插件已安装但未启用，请在模块配置中启用微信插件";
		if (!status.apiAvailable) return "微信插件已启用但接口未配置，请在微信配置中填写AppID和AppSecret";
		return "微信插件正常";
	};
	return {
		wechatPluginStatus,
		checkWechatPlugin,
		shouldShowWechatFeatures,
		getWechatPluginStatusMessage
	};
}
// admin/src/views/UserList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = { class: "pagination-area" };
var _hoisted_5 = { class: "view-toolbar" };
var _hoisted_6 = {
	key: 0,
	class: "wechat-fan-detail"
};
var _hoisted_7 = { class: "wechat-fan-header" };
var _hoisted_8 = { class: "wechat-fan-info" };
var _hoisted_9 = { class: "detail-grid" };
var _hoisted_10 = { class: "detail-row" };
var _hoisted_11 = {
	key: 0,
	class: "detail-row"
};
var _hoisted_12 = { class: "detail-value" };
var _hoisted_13 = { class: "detail-row" };
var _hoisted_14 = { class: "detail-value" };
var _hoisted_15 = {
	key: 1,
	class: "detail-row"
};
var _hoisted_16 = { class: "detail-value" };
var _hoisted_17 = { class: "detail-row" };
var _hoisted_18 = { class: "detail-value" };
var _hoisted_19 = {
	key: 1,
	class: "wechat-fan-empty"
};
var _hoisted_20 = { class: "bind-fan-dialog-content" };
var _hoisted_21 = { class: "bind-fan-tip" };
var _hoisted_22 = { class: "fan-cell" };
var _hoisted_23 = {
	key: 0,
	class: "empty-tip"
};
// admin/src/views/UserList.vue
var UserList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "UserList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			keyword: ""
		});
		const wechatModuleInstalled = ref(false);
		const wechatServiceEnabled = ref(false);
		const bindingRow = ref(null);
		const addDialogVisible = ref(false);
		const addFormRef = ref();
		const addForm = reactive({
			username: "",
			password: "",
			nickname: "",
			email: "",
			mobile: "",
			status: 1
		});
		const addRules = {
			username: [{
				required: true,
				message: "请输入用户名",
				trigger: "blur"
			}],
			password: [{
				required: true,
				message: "请输入密码",
				trigger: "blur"
			}, {
				min: 6,
				message: "密码长度不能少于6位",
				trigger: "blur"
			}]
		};
		const viewDialogVisible = ref(false);
		const isEditing = ref(false);
		const editLoading = ref(false);
		const editFormRef = ref();
		const editBackup = ref({});
		const editForm = reactive({
			id: null,
			username: "",
			nickname: "",
			realname: "",
			email: "",
			mobile: "",
			phone: "",
			tel: "",
			gender: 0,
			birthyear: "",
			birthmonth: "",
			birthday: "",
			idcard: "",
			studentid: "",
			grade: "",
			address: "",
			zipcode: "",
			nationality: "",
			resideprovince: "",
			residecity: "",
			residedist: "",
			status: 1,
			create_time: "",
			update_time: ""
		});
		const changePasswordVisible = ref(false);
		const changePasswordLoading = ref(false);
		const currentUser = ref(null);
		const passwordFormRef = ref();
		const passwordForm = reactive({
			new_password: "",
			confirm_password: ""
		});
		const wechatFanDetailVisible = ref(false);
		const currentUserWechatFan = ref(null);
		const bindFanDialogVisible = ref(false);
		const fanSearchKeyword = ref("");
		const fanSearchResults = ref([]);
		const validateConfirmPassword = (rule, value, callback) => {
			if (value !== passwordForm.new_password) callback(/* @__PURE__ */ new Error("两次输入的密码不一致"));
			else callback();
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
				const res = await request.get("/user/list", { params: queryForm });
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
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
			Object.assign(addForm, {
				username: "",
				password: "",
				nickname: "",
				email: "",
				mobile: "",
				status: 1
			});
			addDialogVisible.value = true;
		};
		const submitAdd = async () => {
			await addFormRef.value?.validate(async (valid) => {
				if (valid) try {
					await request.post("/user/add", addForm);
					ElMessage.success("添加成功");
					addDialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const handleView = async (row) => {
			isEditing.value = false;
			try {
				const d = (await request.get(`/user/detail/${row.id}`)).data;
				Object.assign(editForm, {
					id: d.id,
					username: d.username || "",
					nickname: d.nickname || "",
					realname: d.realname || "",
					email: d.email || "",
					mobile: d.mobile || "",
					phone: d.phone || "",
					tel: d.tel || "",
					gender: d.gender ?? d.sex ?? 0,
					birthyear: d.birthyear || "",
					birthmonth: d.birthmonth || "",
					birthday: d.birthday || "",
					idcard: d.idcard || "",
					studentid: d.studentid || "",
					grade: d.grade || "",
					address: d.address || "",
					zipcode: d.zipcode || "",
					nationality: d.nationality || "",
					resideprovince: d.resideprovince || "",
					residecity: d.residecity || "",
					residedist: d.residedist || "",
					status: d.status ?? 1,
					create_time: d.create_time || "",
					update_time: d.update_time || ""
				});
				editBackup.value = { ...editForm };
				viewDialogVisible.value = true;
			} catch (error) {
				console.error(error);
			}
		};
		const startEdit = () => {
			editBackup.value = { ...editForm };
			isEditing.value = true;
		};
		const cancelEdit = () => {
			Object.assign(editForm, editBackup.value);
			isEditing.value = false;
		};
		const submitEdit = async () => {
			editLoading.value = true;
			try {
				await request.post(`/user/edit/${editForm.id}`, editForm);
				ElMessage.success("保存成功");
				isEditing.value = false;
				loadData();
			} catch (error) {
				console.error(error);
			} finally {
				editLoading.value = false;
			}
		};
		const onViewDialogClosed = () => {
			isEditing.value = false;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/user/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleChangePassword = (row) => {
			currentUser.value = row;
			passwordForm.new_password = "";
			passwordForm.confirm_password = "";
			changePasswordVisible.value = true;
		};
		const submitChangePassword = async () => {
			await passwordFormRef.value?.validate(async (valid) => {
				if (valid) {
					changePasswordLoading.value = true;
					try {
						await request.post(`/user/changePassword/${currentUser.value.id}`, { new_password: passwordForm.new_password });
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
		const checkWechatModule = async () => {
			const { shouldShowWechatFeatures } = useWechatPlugin();
			const available = await shouldShowWechatFeatures();
			wechatModuleInstalled.value = available;
			wechatServiceEnabled.value = available;
		};
		const copyText = async (text) => {
			try {
				await navigator.clipboard.writeText(text);
				ElMessage.success("已复制到剪贴板");
			} catch {
				ElMessage.warning("复制失败，请手动选择复制");
			}
		};
		const loadUserWechatFan = async (userId) => {
			try {
				const res = await request.get(`/user/${userId}/wechat-fan`);
				if (res.data?.bound) currentUserWechatFan.value = res.data.wechat_user;
				else currentUserWechatFan.value = null;
			} catch (error) {
				currentUserWechatFan.value = null;
			}
		};
		const handleBindWechat = async (row) => {
			currentUser.value = row;
			await loadUserWechatFan(row.id);
			if (currentUserWechatFan.value) wechatFanDetailVisible.value = true;
			else openBindFanDialog();
		};
		const openBindFanDialog = () => {
			wechatFanDetailVisible.value = false;
			fanSearchKeyword.value = "";
			fanSearchResults.value = [];
			bindFanDialogVisible.value = true;
		};
		const handleSearchFans = async () => {
			if (!fanSearchKeyword.value) {
				fanSearchResults.value = [];
				return;
			}
			try {
				const res = await request.get("/user/search-fans", { params: {
					keyword: fanSearchKeyword.value,
					limit: 20
				} });
				fanSearchResults.value = res.data.list || [];
			} catch (error) {
				console.error(error);
			}
		};
		const handleSelectFan = async (fan) => {
			if (!currentUser.value) return;
			try {
				await ElMessageBox.confirm(`确定要将用户 "${currentUser.value.nickname || currentUser.value.username}" 关联到粉丝 "${fan.nickname || fan.openid}" 吗？`, "确认关联", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				bindingRow.value = currentUser.value.id;
				const res = await request.post(`/user/${currentUser.value.id}/bind-fan`, { wechat_user_id: fan.id });
				ElMessage.success(res.message || "关联成功");
				bindFanDialogVisible.value = false;
				loadData();
				await loadUserWechatFan(currentUser.value.id);
				wechatFanDetailVisible.value = true;
			} catch (error) {
				if (error !== "cancel") console.error(error);
			} finally {
				bindingRow.value = null;
			}
		};
		const handleUnbindFan = async () => {
			if (!currentUser.value || !currentUserWechatFan.value) return;
			try {
				await ElMessageBox.confirm(`确定要解除用户 "${currentUser.value.nickname || currentUser.value.username}" 与微信粉丝 "${currentUserWechatFan.value.nickname}" 的关联吗？`, "确认解绑", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const res = await request.post(`/user/${currentUser.value.id}/unbind-fan`);
				ElMessage.success(res.message || "解绑成功");
				wechatFanDetailVisible.value = false;
				currentUserWechatFan.value = null;
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		onMounted(() => {
			loadData();
			checkWechatModule();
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
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_dialog = ElDialog;
			const _component_el_col = ElCol;
			const _component_el_row = ElRow;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_switch = ElSwitch;
			const _component_el_avatar = ElAvatar;
			const _component_el_empty = ElEmpty;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[44] || (_cache[44] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "用户管理"), createElementVNode("span", { class: "card-desc" }, "管理前台注册用户信息")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[43] || (_cache[43] = createTextVNode("新增 ", -1))]),
						_: 1
					})), [[_directive_permission, "user:add"]])])]),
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
									placeholder: "搜索用户名、邮箱或手机号",
									clearable: "",
									"prefix-icon": unref(Search),
									style: { "width": "260px" }
								}, null, 8, ["modelValue", "prefix-icon"])]),
								_: 1
							}), createVNode(_component_el_form_item, null, {
								default: withCtx(() => [createVNode(_component_el_button, {
									type: "primary",
									onClick: loadData
								}, {
									default: withCtx(() => [..._cache[45] || (_cache[45] = [createTextVNode("搜索", -1)])]),
									_: 1
								}), createVNode(_component_el_button, { onClick: resetQuery }, {
									default: withCtx(() => [..._cache[46] || (_cache[46] = [createTextVNode("重置", -1)])]),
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
									"min-width": "100"
								}),
								createVNode(_component_el_table_column, {
									prop: "email",
									label: "邮箱",
									"min-width": "160",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "mobile",
									label: "手机号",
									width: "130"
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "80",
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
									"min-width": "170"
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "320",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [
										createVNode(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleView(row)
										}, {
											default: withCtx(() => [..._cache[47] || (_cache[47] = [createTextVNode("查看", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "warning",
											size: "small",
											link: "",
											onClick: ($event) => handleChangePassword(row)
										}, {
											default: withCtx(() => [..._cache[48] || (_cache[48] = [createTextVNode("改密", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "user:password"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										wechatModuleInstalled.value && wechatServiceEnabled.value ? (openBlock(), createBlock(_component_el_button, {
											key: 0,
											type: "success",
											size: "small",
											link: "",
											onClick: ($event) => handleBindWechat(row),
											loading: bindingRow.value === row.id
										}, {
											default: withCtx(() => [createVNode(_component_el_icon, null, {
												default: withCtx(() => [createVNode(unref(ChatDotRound))]),
												_: 1
											}), createTextVNode(toDisplayString(row.wechat_fan ? "查看" : "关联") + "微信 ", 1)]),
											_: 2
										}, 1032, ["onClick", "loading"])) : createCommentVNode("v-if", true),
										wechatModuleInstalled.value && wechatServiceEnabled.value ? (openBlock(), createBlock(_component_el_divider, {
											key: 1,
											direction: "vertical"
										})) : createCommentVNode("v-if", true),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[49] || (_cache[49] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "user:delete"]])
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
				createCommentVNode(" 新增用户对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: addDialogVisible.value,
					"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => addDialogVisible.value = $event),
					title: "新增用户",
					width: "500px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[9] || (_cache[9] = ($event) => addDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[52] || (_cache[52] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: submitAdd
					}, {
						default: withCtx(() => [..._cache[53] || (_cache[53] = [createTextVNode("确定", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: addForm,
						rules: addRules,
						ref_key: "addFormRef",
						ref: addFormRef,
						"label-width": "80px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, {
								label: "用户名",
								prop: "username"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: addForm.username,
									"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => addForm.username = $event),
									placeholder: "请输入用户名"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "密码",
								prop: "password"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: addForm.password,
									"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => addForm.password = $event),
									type: "password",
									placeholder: "请输入密码",
									"show-password": ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "昵称",
								prop: "nickname"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: addForm.nickname,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => addForm.nickname = $event),
									placeholder: "请输入昵称"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "邮箱",
								prop: "email"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: addForm.email,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => addForm.email = $event),
									placeholder: "请输入邮箱"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "手机号",
								prop: "mobile"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: addForm.mobile,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => addForm.mobile = $event),
									placeholder: "请输入手机号"
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "状态",
								prop: "status"
							}, {
								default: withCtx(() => [createVNode(_component_el_radio_group, {
									modelValue: addForm.status,
									"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => addForm.status = $event)
								}, {
									default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
										default: withCtx(() => [..._cache[50] || (_cache[50] = [createTextVNode("启用", -1)])]),
										_: 1
									}), createVNode(_component_el_radio, { value: 0 }, {
										default: withCtx(() => [..._cache[51] || (_cache[51] = [createTextVNode("禁用", -1)])]),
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
				}, 8, ["modelValue"]),
				createCommentVNode(" 查看/编辑用户对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: viewDialogVisible.value,
					"onUpdate:modelValue": _cache[32] || (_cache[32] = ($event) => viewDialogVisible.value = $event),
					title: "用户详情",
					width: "720px",
					"destroy-on-close": "",
					onClosed: onViewDialogClosed
				}, {
					default: withCtx(() => [createElementVNode("div", _hoisted_5, [!isEditing.value ? withDirectives((openBlock(), createBlock(_component_el_button, {
						key: 0,
						type: "primary",
						onClick: startEdit
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Edit))]),
							_: 1
						}), _cache[54] || (_cache[54] = createTextVNode("编辑 ", -1))]),
						_: 1
					})), [[_directive_permission, "user:edit"]]) : (openBlock(), createElementBlock(Fragment, { key: 1 }, [withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: submitEdit,
						loading: editLoading.value
					}, {
						default: withCtx(() => [..._cache[55] || (_cache[55] = [createTextVNode("保存", -1)])]),
						_: 1
					}, 8, ["loading"])), [[_directive_permission, "user:edit"]]), createVNode(_component_el_button, { onClick: cancelEdit }, {
						default: withCtx(() => [..._cache[56] || (_cache[56] = [createTextVNode("取消", -1)])]),
						_: 1
					})], 64))]), createVNode(_component_el_form, {
						model: editForm,
						ref_key: "editFormRef",
						ref: editFormRef,
						"label-width": "90px",
						class: normalizeClass({ "is-readonly": !isEditing.value })
					}, {
						default: withCtx(() => [
							createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[57] || (_cache[57] = [createTextVNode("基本信息", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "用户名" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.username,
											"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => editForm.username = $event),
											disabled: true
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "昵称",
										prop: "nickname"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.nickname,
											"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => editForm.nickname = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "真实姓名",
										prop: "realname"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.realname,
											"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => editForm.realname = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "邮箱",
										prop: "email"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.email,
											"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => editForm.email = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "手机号",
										prop: "mobile"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.mobile,
											"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => editForm.mobile = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "电话",
										prop: "phone"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.phone,
											"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => editForm.phone = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "座机",
										prop: "tel"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.tel,
											"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => editForm.tel = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "性别",
										prop: "gender"
									}, {
										default: withCtx(() => [createVNode(_component_el_select, {
											modelValue: editForm.gender,
											"onUpdate:modelValue": _cache[18] || (_cache[18] = ($event) => editForm.gender = $event),
											disabled: !isEditing.value,
											placeholder: "请选择",
											style: { "width": "100%" }
										}, {
											default: withCtx(() => [
												createVNode(_component_el_option, {
													label: "未知",
													value: 0
												}),
												createVNode(_component_el_option, {
													label: "男",
													value: 1
												}),
												createVNode(_component_el_option, {
													label: "女",
													value: 2
												})
											]),
											_: 1
										}, 8, ["modelValue", "disabled"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[58] || (_cache[58] = [createTextVNode("出生日期", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [
									createVNode(_component_el_col, { span: 8 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "年",
											prop: "birthyear"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: editForm.birthyear,
												"onUpdate:modelValue": _cache[19] || (_cache[19] = ($event) => editForm.birthyear = $event),
												readonly: !isEditing.value,
												placeholder: "如：2000"
											}, null, 8, ["modelValue", "readonly"])]),
											_: 1
										})]),
										_: 1
									}),
									createVNode(_component_el_col, { span: 8 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "月",
											prop: "birthmonth"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: editForm.birthmonth,
												"onUpdate:modelValue": _cache[20] || (_cache[20] = ($event) => editForm.birthmonth = $event),
												readonly: !isEditing.value,
												placeholder: "1-12"
											}, null, 8, ["modelValue", "readonly"])]),
											_: 1
										})]),
										_: 1
									}),
									createVNode(_component_el_col, { span: 8 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "日",
											prop: "birthday"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: editForm.birthday,
												"onUpdate:modelValue": _cache[21] || (_cache[21] = ($event) => editForm.birthday = $event),
												readonly: !isEditing.value,
												placeholder: "1-31"
											}, null, 8, ["modelValue", "readonly"])]),
											_: 1
										})]),
										_: 1
									})
								]),
								_: 1
							}),
							createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[59] || (_cache[59] = [createTextVNode("证件与学籍", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "身份证号",
										prop: "idcard"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.idcard,
											"onUpdate:modelValue": _cache[22] || (_cache[22] = ($event) => editForm.idcard = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "学号",
										prop: "studentid"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.studentid,
											"onUpdate:modelValue": _cache[23] || (_cache[23] = ($event) => editForm.studentid = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "年级",
										prop: "grade"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.grade,
											"onUpdate:modelValue": _cache[24] || (_cache[24] = ($event) => editForm.grade = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[60] || (_cache[60] = [createTextVNode("地址信息", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "地址",
										prop: "address"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.address,
											"onUpdate:modelValue": _cache[25] || (_cache[25] = ($event) => editForm.address = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "邮编",
										prop: "zipcode"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.zipcode,
											"onUpdate:modelValue": _cache[26] || (_cache[26] = ($event) => editForm.zipcode = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [
									createVNode(_component_el_col, { span: 8 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "国籍",
											prop: "nationality"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: editForm.nationality,
												"onUpdate:modelValue": _cache[27] || (_cache[27] = ($event) => editForm.nationality = $event),
												readonly: !isEditing.value
											}, null, 8, ["modelValue", "readonly"])]),
											_: 1
										})]),
										_: 1
									}),
									createVNode(_component_el_col, { span: 8 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "省份",
											prop: "resideprovince"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: editForm.resideprovince,
												"onUpdate:modelValue": _cache[28] || (_cache[28] = ($event) => editForm.resideprovince = $event),
												readonly: !isEditing.value
											}, null, 8, ["modelValue", "readonly"])]),
											_: 1
										})]),
										_: 1
									}),
									createVNode(_component_el_col, { span: 8 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "城市",
											prop: "residecity"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: editForm.residecity,
												"onUpdate:modelValue": _cache[29] || (_cache[29] = ($event) => editForm.residecity = $event),
												readonly: !isEditing.value
											}, null, 8, ["modelValue", "readonly"])]),
											_: 1
										})]),
										_: 1
									})
								]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 8 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "区/县",
										prop: "residedist"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: editForm.residedist,
											"onUpdate:modelValue": _cache[30] || (_cache[30] = ($event) => editForm.residedist = $event),
											readonly: !isEditing.value
										}, null, 8, ["modelValue", "readonly"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_divider, { "content-position": "left" }, {
								default: withCtx(() => [..._cache[61] || (_cache[61] = [createTextVNode("系统信息", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "状态" }, {
										default: withCtx(() => [createVNode(_component_el_tag, {
											type: editForm.status === 1 ? "success" : "danger",
											effect: "dark",
											round: ""
										}, {
											default: withCtx(() => [createTextVNode(toDisplayString(editForm.status === 1 ? "启用" : "禁用"), 1)]),
											_: 1
										}, 8, ["type"]), isEditing.value ? (openBlock(), createBlock(_component_el_switch, {
											key: 0,
											modelValue: editForm.status,
											"onUpdate:modelValue": _cache[31] || (_cache[31] = ($event) => editForm.status = $event),
											"active-value": 1,
											"inactive-value": 0,
											style: { "margin-left": "12px" }
										}, null, 8, ["modelValue"])) : createCommentVNode("v-if", true)]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "创建时间" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											"model-value": editForm.create_time || "-",
											readonly: true
										}, null, 8, ["model-value"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "更新时间" }, {
										default: withCtx(() => [createVNode(_component_el_input, {
											"model-value": editForm.update_time || "-",
											readonly: true
										}, null, 8, ["model-value"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model", "class"])]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 修改密码对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: changePasswordVisible.value,
					"onUpdate:modelValue": _cache[36] || (_cache[36] = ($event) => changePasswordVisible.value = $event),
					title: "修改会员密码",
					width: "450px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[35] || (_cache[35] = ($event) => changePasswordVisible.value = false) }, {
						default: withCtx(() => [..._cache[62] || (_cache[62] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: submitChangePassword,
						loading: changePasswordLoading.value
					}, {
						default: withCtx(() => [..._cache[63] || (_cache[63] = [createTextVNode("确定", -1)])]),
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
							createVNode(_component_el_form_item, { label: "会员" }, {
								default: withCtx(() => [createElementVNode("span", null, toDisplayString(currentUser.value?.username) + " (" + toDisplayString(currentUser.value?.nickname || "-") + ")", 1)]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "新密码",
								prop: "new_password"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: passwordForm.new_password,
									"onUpdate:modelValue": _cache[33] || (_cache[33] = ($event) => passwordForm.new_password = $event),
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
									"onUpdate:modelValue": _cache[34] || (_cache[34] = ($event) => passwordForm.confirm_password = $event),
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
				}, 8, ["modelValue"]),
				createCommentVNode(" 微信粉丝详情对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: wechatFanDetailVisible.value,
					"onUpdate:modelValue": _cache[39] || (_cache[39] = ($event) => wechatFanDetailVisible.value = $event),
					title: "微信粉丝信息",
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[38] || (_cache[38] = ($event) => wechatFanDetailVisible.value = false) }, {
						default: withCtx(() => [..._cache[69] || (_cache[69] = [createTextVNode("关闭", -1)])]),
						_: 1
					}), !currentUserWechatFan.value ? (openBlock(), createBlock(_component_el_button, {
						key: 0,
						type: "primary",
						onClick: openBindFanDialog
					}, {
						default: withCtx(() => [..._cache[70] || (_cache[70] = [createTextVNode("关联粉丝", -1)])]),
						_: 1
					})) : (openBlock(), createBlock(_component_el_button, {
						key: 1,
						type: "danger",
						onClick: handleUnbindFan
					}, {
						default: withCtx(() => [..._cache[71] || (_cache[71] = [createTextVNode("解除关联", -1)])]),
						_: 1
					}))]),
					default: withCtx(() => [currentUserWechatFan.value ? (openBlock(), createElementBlock("div", _hoisted_6, [
						createElementVNode("div", _hoisted_7, [createVNode(_component_el_avatar, {
							size: 64,
							src: currentUserWechatFan.value.headimgurl,
							class: "wechat-fan-avatar"
						}, {
							default: withCtx(() => [createTextVNode(toDisplayString(currentUserWechatFan.value.nickname?.charAt(0)), 1)]),
							_: 1
						}, 8, ["src"]), createElementVNode("div", _hoisted_8, [createElementVNode("h3", null, toDisplayString(currentUserWechatFan.value.nickname || "-"), 1), createVNode(_component_el_tag, {
							type: currentUserWechatFan.value.status === 1 ? "success" : "info",
							effect: "dark",
							round: "",
							size: "small"
						}, {
							default: withCtx(() => [createTextVNode(toDisplayString(currentUserWechatFan.value.status_text), 1)]),
							_: 1
						}, 8, ["type"])])]),
						createVNode(_component_el_divider),
						createElementVNode("div", _hoisted_9, [
							createElementVNode("div", _hoisted_10, [_cache[64] || (_cache[64] = createElementVNode("span", { class: "detail-label" }, "OpenID：", -1)), createElementVNode("span", {
								class: "detail-value detail-value-copy",
								onClick: _cache[37] || (_cache[37] = ($event) => copyText(currentUserWechatFan.value.openid))
							}, [createTextVNode(toDisplayString(currentUserWechatFan.value.openid) + " ", 1), createVNode(_component_el_icon, null, {
								default: withCtx(() => [createVNode(unref(CopyDocument))]),
								_: 1
							})])]),
							currentUserWechatFan.value.unionid ? (openBlock(), createElementBlock("div", _hoisted_11, [_cache[65] || (_cache[65] = createElementVNode("span", { class: "detail-label" }, "UnionID：", -1)), createElementVNode("span", _hoisted_12, toDisplayString(currentUserWechatFan.value.unionid), 1)])) : createCommentVNode("v-if", true),
							createElementVNode("div", _hoisted_13, [_cache[66] || (_cache[66] = createElementVNode("span", { class: "detail-label" }, "性别：", -1)), createElementVNode("span", _hoisted_14, toDisplayString(currentUserWechatFan.value.sex_text), 1)]),
							currentUserWechatFan.value.province || currentUserWechatFan.value.city ? (openBlock(), createElementBlock("div", _hoisted_15, [_cache[67] || (_cache[67] = createElementVNode("span", { class: "detail-label" }, "地区：", -1)), createElementVNode("span", _hoisted_16, toDisplayString(currentUserWechatFan.value.country || "") + " " + toDisplayString(currentUserWechatFan.value.province || "") + " " + toDisplayString(currentUserWechatFan.value.city || ""), 1)])) : createCommentVNode("v-if", true),
							createElementVNode("div", _hoisted_17, [_cache[68] || (_cache[68] = createElementVNode("span", { class: "detail-label" }, "关注时间：", -1)), createElementVNode("span", _hoisted_18, toDisplayString(currentUserWechatFan.value.subscribe_time), 1)])
						])
					])) : (openBlock(), createElementBlock("div", _hoisted_19, [createVNode(_component_el_empty, { description: "该用户暂未关联微信粉丝" })]))]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 关联粉丝对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: bindFanDialogVisible.value,
					"onUpdate:modelValue": _cache[42] || (_cache[42] = ($event) => bindFanDialogVisible.value = $event),
					title: currentUser.value ? "为用户关联微信粉丝" : "",
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[41] || (_cache[41] = ($event) => bindFanDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[76] || (_cache[76] = [createTextVNode("取消", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createElementVNode("div", _hoisted_20, [
						createElementVNode("p", _hoisted_21, [
							_cache[72] || (_cache[72] = createTextVNode("为用户 ", -1)),
							createElementVNode("strong", null, toDisplayString(currentUser.value?.nickname || currentUser.value?.username), 1),
							_cache[73] || (_cache[73] = createTextVNode(" 关联微信粉丝", -1))
						]),
						createVNode(_component_el_input, {
							modelValue: fanSearchKeyword.value,
							"onUpdate:modelValue": _cache[40] || (_cache[40] = ($event) => fanSearchKeyword.value = $event),
							placeholder: "搜索粉丝昵称 / OpenID / UnionID",
							clearable: "",
							"prefix-icon": unref(Search),
							onInput: handleSearchFans
						}, null, 8, ["modelValue", "prefix-icon"]),
						createVNode(_component_el_table, {
							data: fanSearchResults.value,
							style: {
								"width": "100%",
								"margin-top": "12px"
							},
							stripe: "",
							"max-height": "300",
							onRowClick: handleSelectFan,
							"highlight-current-row": ""
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									prop: "id",
									label: "ID",
									width: "60",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "openid",
									label: "OpenID",
									width: "180",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "nickname",
									label: "昵称",
									"min-width": "120"
								}, {
									default: withCtx(({ row }) => [createElementVNode("div", _hoisted_22, [createVNode(_component_el_avatar, {
										size: 24,
										src: row.headimgurl,
										class: "fan-avatar"
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.nickname?.charAt(0)), 1)]),
										_: 2
									}, 1032, ["src"]), createElementVNode("span", null, toDisplayString(row.nickname || "-"), 1)])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "状态",
									width: "80",
									align: "center"
								}, {
									default: withCtx(({ row }) => [row.is_bound ? (openBlock(), createBlock(_component_el_tag, {
										key: 0,
										type: "warning",
										size: "small"
									}, {
										default: withCtx(() => [..._cache[74] || (_cache[74] = [createTextVNode("已关联", -1)])]),
										_: 1
									})) : (openBlock(), createBlock(_component_el_tag, {
										key: 1,
										type: "success",
										size: "small"
									}, {
										default: withCtx(() => [..._cache[75] || (_cache[75] = [createTextVNode("可用", -1)])]),
										_: 1
									}))]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						fanSearchResults.value.length === 0 && fanSearchKeyword.value ? (openBlock(), createElementBlock("div", _hoisted_23, " 未找到匹配的微信粉丝 ")) : createCommentVNode("v-if", true)
					])]),
					_: 1
				}, 8, ["modelValue", "title"])
			]);
		};
	}
}), [["__scopeId", "data-v-23d79785"]]);
export { UserList_default as default };
