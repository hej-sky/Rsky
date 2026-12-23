import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElAvatar } from "../chunks/css-B_o-SSao.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Link, Refresh, Search } from "@element-plus/icons-vue";
// admin/src/views/modules/wechat/WechatUserList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-actions" };
var _hoisted_4 = { class: "query-area" };
var _hoisted_5 = { class: "user-cell" };
var _hoisted_6 = {
	key: 0,
	class: "bound-user-cell"
};
var _hoisted_7 = { class: "bound-user-name" };
var _hoisted_8 = { class: "pagination-area" };
var _hoisted_9 = { class: "detail-info" };
var _hoisted_10 = { class: "detail-row" };
var _hoisted_11 = { class: "detail-value" };
var _hoisted_12 = { class: "detail-row" };
var _hoisted_13 = { class: "detail-value" };
var _hoisted_14 = { class: "detail-row" };
var _hoisted_15 = { class: "detail-value" };
var _hoisted_16 = { class: "detail-row" };
var _hoisted_17 = { class: "detail-value" };
var _hoisted_18 = { class: "detail-row" };
var _hoisted_19 = { class: "detail-value" };
var _hoisted_20 = { class: "detail-row" };
var _hoisted_21 = { class: "detail-value" };
var _hoisted_22 = { class: "detail-row" };
var _hoisted_23 = { class: "detail-value" };
var _hoisted_24 = { class: "detail-row" };
var _hoisted_25 = { class: "detail-value" };
var _hoisted_26 = { class: "detail-row" };
var _hoisted_27 = { class: "detail-value" };
var _hoisted_28 = { class: "detail-row" };
var _hoisted_29 = { class: "detail-value" };
var _hoisted_30 = {
	key: 0,
	class: "detail-row"
};
var _hoisted_31 = { class: "detail-value" };
var _hoisted_32 = { class: "bind-dialog-content" };
var _hoisted_33 = { class: "bind-tip" };
var _hoisted_34 = {
	key: 0,
	class: "empty-tip"
};
// admin/src/views/modules/wechat/WechatUserList.vue
var WechatUserList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatUserList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 20,
			keyword: "",
			status: ""
		});
		const detailDialogVisible = ref(false);
		const detailRow = ref({});
		const bindDialogVisible = ref(false);
		const currentWechatUser = ref(null);
		const bindSearchKeyword = ref("");
		const searchUserResults = ref([]);
		const loadData = async () => {
			try {
				const res = await request.get("/wechatuser/list", { params: queryForm });
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
			} catch (error) {
				console.error(error);
			}
		};
		const resetQuery = () => {
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.page = 1;
			loadData();
		};
		const handleView = (row) => {
			detailRow.value = row;
			detailDialogVisible.value = true;
		};
		const handleSync = async () => {
			try {
				await ElMessageBox.confirm("确定要同步微信粉丝吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const res = await request.post("/wechatuser/sync");
				ElMessage.success(res.message || "同步成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 打开关联用户对话框
		*/
		const handleBind = (row) => {
			currentWechatUser.value = row;
			bindSearchKeyword.value = "";
			searchUserResults.value = [];
			bindDialogVisible.value = true;
		};
		/**
		* 搜索可关联的用户
		*/
		const handleSearchUsers = async () => {
			if (!bindSearchKeyword.value) {
				searchUserResults.value = [];
				return;
			}
			try {
				const res = await request.get("/wechatuser/search-users", { params: {
					keyword: bindSearchKeyword.value,
					limit: 20
				} });
				searchUserResults.value = res.data.list || [];
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 选择用户进行关联
		*/
		const handleSelectUser = async (user) => {
			if (!currentWechatUser.value) return;
			try {
				await ElMessageBox.confirm(`确定要将粉丝 "${currentWechatUser.value.nickname}" 关联到用户 "${user.nickname || user.username}" 吗？`, "确认关联", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const res = await request.post("/wechatuser/bind", {
					wechat_user_id: currentWechatUser.value.id,
					user_id: user.id
				});
				ElMessage.success(res.message || "关联成功");
				bindDialogVisible.value = false;
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 解除关联
		*/
		const handleUnbind = async (row) => {
			const userName = row.bound_user?.nickname || row.bound_user?.username || "未知用户";
			try {
				await ElMessageBox.confirm(`确定要解除粉丝 "${row.nickname}" 与用户 "${userName}" 的关联吗？`, "确认解绑", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const res = await request.post("/wechatuser/unbind", { wechat_user_id: row.id });
				ElMessage.success(res.message || "解绑成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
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
			const _component_el_avatar = ElAvatar;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[10] || (_cache[10] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "粉丝管理"), createElementVNode("span", { class: "card-desc" }, "管理微信公众号关注粉丝")], -1)), createElementVNode("div", _hoisted_3, [withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleSync
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Refresh))]),
							_: 1
						}), _cache[9] || (_cache[9] = createTextVNode("同步粉丝 ", -1))]),
						_: 1
					})), [[_directive_permission, "wechatuser:sync"]])])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_4, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.keyword,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.keyword = $event),
										placeholder: "搜索昵称或OpenID",
										clearable: "",
										"prefix-icon": unref(Search),
										style: { "width": "200px" }
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.status = $event),
										placeholder: "关注状态",
										clearable: "",
										style: { "width": "120px" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: ""
											}),
											createVNode(_component_el_option, {
												label: "已关注",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "已取消",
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
										default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: resetQuery }, {
										default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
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
									prop: "openid",
									label: "OpenID",
									"min-width": "180",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "nickname",
									label: "昵称",
									"min-width": "140"
								}, {
									default: withCtx(({ row }) => [createElementVNode("div", _hoisted_5, [createVNode(_component_el_avatar, {
										size: 28,
										src: row.headimgurl,
										class: "user-avatar"
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.nickname?.charAt(0)), 1)]),
										_: 2
									}, 1032, ["src"]), createElementVNode("span", null, toDisplayString(row.nickname || "-"), 1)])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "sex_text",
									label: "性别",
									width: "80",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "subscribe_time",
									label: "关注时间",
									width: "180"
								}),
								createVNode(_component_el_table_column, {
									prop: "status_text",
									label: "状态",
									width: "100",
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
									label: "关联用户",
									"min-width": "180"
								}, {
									default: withCtx(({ row }) => [row.bound_user ? (openBlock(), createElementBlock("div", _hoisted_6, [
										createVNode(_component_el_icon, { color: "#67C23A" }, {
											default: withCtx(() => [createVNode(unref(Link))]),
											_: 1
										}),
										createElementVNode("span", _hoisted_7, toDisplayString(row.bound_user.nickname || row.bound_user.username), 1),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleUnbind(row)
										}, {
											default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("解绑", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "wechatuser:unbind"]])
									])) : (openBlock(), createBlock(_component_el_tag, {
										key: 1,
										type: "info",
										size: "small",
										effect: "plain"
									}, {
										default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("未关联", -1)])]),
										_: 1
									}))]),
									_: 1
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
											onClick: ($event) => handleView(row)
										}, {
											default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("查看", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										!row.bound_user ? withDirectives((openBlock(), createBlock(_component_el_button, {
											key: 0,
											type: "success",
											size: "small",
											link: "",
											onClick: ($event) => handleBind(row)
										}, {
											default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("关联", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "wechatuser:bind"]]) : createCommentVNode("v-if", true)
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_8, [createVNode(_component_el_pagination, {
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
				}),
				createCommentVNode(" 粉丝详情对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: detailDialogVisible.value,
					"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => detailDialogVisible.value = $event),
					title: "粉丝详情",
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[4] || (_cache[4] = ($event) => detailDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[28] || (_cache[28] = [createTextVNode("关闭", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createElementVNode("div", _hoisted_9, [
						createElementVNode("div", _hoisted_10, [_cache[17] || (_cache[17] = createElementVNode("span", { class: "detail-label" }, "昵称：", -1)), createElementVNode("span", _hoisted_11, toDisplayString(detailRow.value.nickname || "-"), 1)]),
						createElementVNode("div", _hoisted_12, [_cache[18] || (_cache[18] = createElementVNode("span", { class: "detail-label" }, "OpenID：", -1)), createElementVNode("span", _hoisted_13, toDisplayString(detailRow.value.openid), 1)]),
						createElementVNode("div", _hoisted_14, [_cache[19] || (_cache[19] = createElementVNode("span", { class: "detail-label" }, "头像：", -1)), createElementVNode("span", _hoisted_15, [createVNode(_component_el_avatar, {
							size: 48,
							src: detailRow.value.headimgurl
						}, null, 8, ["src"])])]),
						createElementVNode("div", _hoisted_16, [_cache[20] || (_cache[20] = createElementVNode("span", { class: "detail-label" }, "性别：", -1)), createElementVNode("span", _hoisted_17, toDisplayString(detailRow.value.sex_text), 1)]),
						createElementVNode("div", _hoisted_18, [_cache[21] || (_cache[21] = createElementVNode("span", { class: "detail-label" }, "省份：", -1)), createElementVNode("span", _hoisted_19, toDisplayString(detailRow.value.province || "-"), 1)]),
						createElementVNode("div", _hoisted_20, [_cache[22] || (_cache[22] = createElementVNode("span", { class: "detail-label" }, "城市：", -1)), createElementVNode("span", _hoisted_21, toDisplayString(detailRow.value.city || "-"), 1)]),
						createElementVNode("div", _hoisted_22, [_cache[23] || (_cache[23] = createElementVNode("span", { class: "detail-label" }, "关注时间：", -1)), createElementVNode("span", _hoisted_23, toDisplayString(detailRow.value.subscribe_time), 1)]),
						createElementVNode("div", _hoisted_24, [_cache[24] || (_cache[24] = createElementVNode("span", { class: "detail-label" }, "状态：", -1)), createElementVNode("span", _hoisted_25, [createVNode(_component_el_tag, {
							type: detailRow.value.status === 1 ? "success" : "info",
							effect: "dark",
							round: ""
						}, {
							default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.status_text), 1)]),
							_: 1
						}, 8, ["type"])])]),
						createElementVNode("div", _hoisted_26, [_cache[25] || (_cache[25] = createElementVNode("span", { class: "detail-label" }, "UnionID：", -1)), createElementVNode("span", _hoisted_27, toDisplayString(detailRow.value.unionid || "-"), 1)]),
						createElementVNode("div", _hoisted_28, [_cache[26] || (_cache[26] = createElementVNode("span", { class: "detail-label" }, "备注：", -1)), createElementVNode("span", _hoisted_29, toDisplayString(detailRow.value.remark || "-"), 1)]),
						detailRow.value.bound_user ? (openBlock(), createElementBlock("div", _hoisted_30, [_cache[27] || (_cache[27] = createElementVNode("span", { class: "detail-label" }, "关联用户：", -1)), createElementVNode("span", _hoisted_31, [createVNode(_component_el_tag, {
							type: "success",
							effect: "plain"
						}, {
							default: withCtx(() => [createVNode(_component_el_icon, null, {
								default: withCtx(() => [createVNode(unref(Link))]),
								_: 1
							}), createTextVNode(" " + toDisplayString(detailRow.value.bound_user.nickname || detailRow.value.bound_user.username), 1)]),
							_: 1
						})])])) : createCommentVNode("v-if", true)
					])]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 关联用户对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: bindDialogVisible.value,
					"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => bindDialogVisible.value = $event),
					title: "关联用户",
					width: "500px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[7] || (_cache[7] = ($event) => bindDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode("取消", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createElementVNode("div", _hoisted_32, [
						createElementVNode("p", _hoisted_33, [
							_cache[29] || (_cache[29] = createTextVNode("为粉丝 ", -1)),
							createElementVNode("strong", null, toDisplayString(currentWechatUser.value?.nickname || currentWechatUser.value?.openid), 1),
							_cache[30] || (_cache[30] = createTextVNode(" 关联系统用户", -1))
						]),
						createVNode(_component_el_input, {
							modelValue: bindSearchKeyword.value,
							"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => bindSearchKeyword.value = $event),
							placeholder: "搜索用户名/昵称/邮箱/手机号",
							clearable: "",
							onInput: handleSearchUsers,
							"prefix-icon": unref(Search)
						}, null, 8, ["modelValue", "prefix-icon"]),
						createVNode(_component_el_table, {
							data: searchUserResults.value,
							style: {
								"width": "100%",
								"margin-top": "12px"
							},
							stripe: "",
							"max-height": "300",
							onRowClick: handleSelectUser,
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
									prop: "username",
									label: "用户名",
									"min-width": "100"
								}),
								createVNode(_component_el_table_column, {
									prop: "nickname",
									label: "昵称",
									"min-width": "100"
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
										default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("已关联", -1)])]),
										_: 1
									})) : (openBlock(), createBlock(_component_el_tag, {
										key: 1,
										type: "success",
										size: "small"
									}, {
										default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("可用", -1)])]),
										_: 1
									}))]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						searchUserResults.value.length === 0 && bindSearchKeyword.value ? (openBlock(), createElementBlock("div", _hoisted_34, " 未找到匹配的用户 ")) : createCommentVNode("v-if", true)
					])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-d4a5c205"]]);
export { WechatUserList_default as default };
