import "../chunks/rolldown-runtime-nwr4M8im.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { _ as ElIcon, a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Check, Close, CopyDocument, Plus, Refresh } from "@element-plus/icons-vue";
import { t as wechatApi } from "../chunks/wechat-BtXDzntT.js";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatTagList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-actions" };
var _hoisted_4 = { class: "pagination-area" };
var _hoisted_5 = { class: "users-dialog-header" };
var _hoisted_6 = { class: "users-count" };
var _hoisted_7 = { class: "openid-cell" };
var _hoisted_8 = {
	key: 0,
	class: "users-pagination-area"
};
// admin/src/views/modules/wechat/WechatTagList.vue
var WechatTagList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatTagList",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 20
		});
		const tagDialogVisible = ref(false);
		const isEdit = ref(false);
		const tagFormRef = ref();
		const tagForm = reactive({
			id: 0,
			name: ""
		});
		const tagRules = { name: [{
			required: true,
			message: "请输入标签名称",
			trigger: "blur"
		}, {
			max: 30,
			message: "标签名称不能超过30个字符",
			trigger: "blur"
		}] };
		const tagSubmitting = ref(false);
		const usersDialogVisible = ref(false);
		const currentTag = ref(null);
		const tagUsersData = ref([]);
		const usersTotal = ref(0);
		const usersPage = ref(1);
		let nextOpenid = ref("");
		const scanTagDialogVisible = ref(false);
		const scanTagForm = reactive({
			openid: "",
			tag_id: 0
		});
		const scanTagSubmitting = ref(false);
		/**
		* 加载标签列表
		*/
		const loadData = async () => {
			try {
				const res = await wechatApi.tag.list({
					page: queryForm.page,
					limit: queryForm.limit
				});
				tableData.value = res.data.list || [];
				total.value = res.data.total || 0;
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 同步标签
		*/
		const handleSync = async () => {
			requireWechatApi(async () => {
				try {
					await ElMessageBox.confirm("确定要同步微信标签吗？", "提示", {
						confirmButtonText: "确定",
						cancelButtonText: "取消",
						type: "warning"
					});
					const res = await wechatApi.tag.sync();
					ElMessage.success(res.message || "同步成功");
					loadData();
				} catch (error) {
					if (error !== "cancel") console.error(error);
				}
			});
		};
		/**
		* 打开创建标签对话框
		*/
		const handleCreate = () => {
			isEdit.value = false;
			tagForm.id = 0;
			tagForm.name = "";
			tagDialogVisible.value = true;
		};
		/**
		* 打开编辑标签对话框
		*/
		const handleEdit = (row) => {
			isEdit.value = true;
			tagForm.id = row.id;
			tagForm.name = row.name;
			tagDialogVisible.value = true;
		};
		/**
		* 提交标签表单
		*/
		const submitTagForm = async () => {
			if (!tagFormRef.value) return;
			await tagFormRef.value.validate(async (valid) => {
				if (!valid) return;
				requireWechatApi(async () => {
					tagSubmitting.value = true;
					try {
						if (isEdit.value) {
							await wechatApi.tag.update({
								id: tagForm.id,
								name: tagForm.name
							});
							ElMessage.success("更新成功");
						} else {
							await wechatApi.tag.create({ name: tagForm.name });
							ElMessage.success("创建成功");
						}
						tagDialogVisible.value = false;
						loadData();
					} catch (error) {
						console.error(error);
					} finally {
						tagSubmitting.value = false;
					}
				});
			});
		};
		/**
		* 删除标签
		*/
		const handleDelete = async (row) => {
			requireWechatApi(async () => {
				try {
					await ElMessageBox.confirm(`确定要删除标签 "${row.name}" 吗？`, "确认删除", {
						confirmButtonText: "确定",
						cancelButtonText: "取消",
						type: "warning"
					});
					await wechatApi.tag.delete(row.id);
					ElMessage.success("删除成功");
					loadData();
				} catch (error) {
					if (error !== "cancel") console.error(error);
				}
			});
		};
		/**
		* 查看标签粉丝
		*/
		const handleViewUsers = (row) => {
			currentTag.value = row;
			usersPage.value = 1;
			nextOpenid.value = "";
			usersDialogVisible.value = true;
			loadTagUsers();
		};
		/**
		* 加载标签粉丝列表
		*/
		const loadTagUsers = async () => {
			if (!currentTag.value) return;
			try {
				const params = { tag_id: currentTag.value.tag_id };
				if (usersPage.value > 1 && nextOpenid.value) params.next_openid = nextOpenid.value;
				const data = (await wechatApi.tag.getUserByTag(params)).data || {};
				tagUsersData.value = data.openid_list || [];
				usersTotal.value = data.total || 0;
				nextOpenid.value = data.next_openid || "";
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 复制openid
		*/
		const handleCopyOpenid = async (openid) => {
			try {
				await navigator.clipboard.writeText(openid);
				ElMessage.success("已复制到剪贴板");
			} catch {
				const textarea = document.createElement("textarea");
				textarea.value = openid;
				textarea.style.position = "fixed";
				textarea.style.opacity = "0";
				document.body.appendChild(textarea);
				textarea.select();
				document.execCommand("copy");
				document.body.removeChild(textarea);
				ElMessage.success("已复制到剪贴板");
			}
		};
		/**
		* 打开扫码打标对话框
		*/
		const handleScanTag = (row) => {
			scanTagForm.openid = "";
			scanTagForm.tag_id = row?.tag_id || 0;
			scanTagDialogVisible.value = true;
		};
		/**
		* 执行打标
		*/
		const handleTagUser = async () => {
			if (!scanTagForm.openid || !scanTagForm.tag_id) {
				ElMessage.warning("请填写openid并选择标签");
				return;
			}
			requireWechatApi(async () => {
				scanTagSubmitting.value = true;
				try {
					await wechatApi.tag.tagUser({
						openid: scanTagForm.openid,
						tag_id: scanTagForm.tag_id
					});
					ElMessage.success("打标成功");
					scanTagDialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				} finally {
					scanTagSubmitting.value = false;
				}
			});
		};
		/**
		* 执行去标
		*/
		const handleUntagUser = async () => {
			if (!scanTagForm.openid || !scanTagForm.tag_id) {
				ElMessage.warning("请填写openid并选择标签");
				return;
			}
			requireWechatApi(async () => {
				scanTagSubmitting.value = true;
				try {
					await wechatApi.tag.untagUser({
						openid: scanTagForm.openid,
						tag_id: scanTagForm.tag_id
					});
					ElMessage.success("去标成功");
					scanTagDialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				} finally {
					scanTagSubmitting.value = false;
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
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[14] || (_cache[14] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "标签管理"), createElementVNode("span", { class: "card-desc" }, "管理微信公众号粉丝标签")], -1)), createElementVNode("div", _hoisted_3, [withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleSync
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Refresh))]),
							_: 1
						}), _cache[12] || (_cache[12] = createTextVNode("同步标签 ", -1))]),
						_: 1
					})), [[_directive_permission, "wechat-tag:sync"]]), createVNode(_component_el_button, {
						type: "success",
						onClick: handleCreate
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[13] || (_cache[13] = createTextVNode("创建标签 ", -1))]),
						_: 1
					})])])]),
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
								prop: "tag_id",
								label: "标签ID（微信）",
								width: "140",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "name",
								label: "标签名称",
								"min-width": "160"
							}),
							createVNode(_component_el_table_column, {
								prop: "count",
								label: "粉丝数量",
								width: "120",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "created_at",
								label: "创建时间",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								prop: "updated_at",
								label: "更新时间",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								label: "操作",
								width: "260",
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
										default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "wechat-tag:edit"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "warning",
										size: "small",
										link: "",
										onClick: ($event) => handleViewUsers(row)
									}, {
										default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("查看粉丝", -1)])]),
										_: 1
									}, 8, ["onClick"]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "success",
										size: "small",
										link: "",
										onClick: ($event) => handleScanTag(row)
									}, {
										default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("扫码打标", -1)])]),
										_: 1
									}, 8, ["onClick"])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"]), createElementVNode("div", _hoisted_4, [createVNode(_component_el_pagination, {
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
				}),
				createCommentVNode(" 创建/编辑标签对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: tagDialogVisible.value,
					"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => tagDialogVisible.value = $event),
					title: isEdit.value ? "编辑标签" : "创建标签",
					width: "500px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[3] || (_cache[3] = ($event) => tagDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("取消", -1)])]),
						_: 1
					}), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: submitTagForm,
						loading: tagSubmitting.value
					}, {
						default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])), [[_directive_permission, "wechat-tag:edit"]])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						ref_key: "tagFormRef",
						ref: tagFormRef,
						model: tagForm,
						rules: tagRules,
						"label-width": "80px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, {
							label: "标签名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: tagForm.name,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => tagForm.name = $event),
								placeholder: "请输入标签名称",
								maxlength: "30",
								"show-word-limit": "",
								clearable: ""
							}, null, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"]),
				createCommentVNode(" 查看粉丝对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: usersDialogVisible.value,
					"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => usersDialogVisible.value = $event),
					title: "标签粉丝列表",
					width: "700px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[6] || (_cache[6] = ($event) => usersDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("关闭", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_5, [createElementVNode("span", null, [_cache[21] || (_cache[21] = createTextVNode("标签：", -1)), createElementVNode("strong", null, toDisplayString(currentTag.value?.name), 1)]), createElementVNode("span", _hoisted_6, "共 " + toDisplayString(usersTotal.value) + " 位粉丝", 1)]),
						createVNode(_component_el_table, {
							data: tagUsersData.value,
							stripe: "",
							"max-height": "400"
						}, {
							default: withCtx(() => [createVNode(_component_el_table_column, {
								prop: "openid",
								label: "OpenID",
								"min-width": "240",
								"show-overflow-tooltip": ""
							}, {
								default: withCtx(({ row }) => [createElementVNode("div", _hoisted_7, [createElementVNode("span", null, toDisplayString(row), 1), createVNode(_component_el_button, {
									type: "primary",
									size: "small",
									link: "",
									onClick: ($event) => handleCopyOpenid(row)
								}, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(CopyDocument))]),
										_: 1
									}), _cache[22] || (_cache[22] = createTextVNode("复制 ", -1))]),
									_: 1
								}, 8, ["onClick"])])]),
								_: 1
							})]),
							_: 1
						}, 8, ["data"]),
						usersTotal.value > 100 ? (openBlock(), createElementBlock("div", _hoisted_8, [createVNode(_component_el_pagination, {
							"current-page": usersPage.value,
							"onUpdate:currentPage": _cache[5] || (_cache[5] = ($event) => usersPage.value = $event),
							"page-size": 100,
							total: usersTotal.value,
							layout: "prev, pager, next",
							onCurrentChange: loadTagUsers,
							background: ""
						}, null, 8, ["current-page", "total"])])) : createCommentVNode("v-if", true)
					]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 扫码打标对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: scanTagDialogVisible.value,
					"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => scanTagDialogVisible.value = $event),
					title: "扫码打标",
					width: "600px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [
						createVNode(_component_el_button, { onClick: _cache[10] || (_cache[10] = ($event) => scanTagDialogVisible.value = false) }, {
							default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("取消", -1)])]),
							_: 1
						}),
						createVNode(_component_el_button, {
							type: "success",
							onClick: handleTagUser,
							loading: scanTagSubmitting.value
						}, {
							default: withCtx(() => [createVNode(_component_el_icon, null, {
								default: withCtx(() => [createVNode(unref(Check))]),
								_: 1
							}), _cache[25] || (_cache[25] = createTextVNode("打标 ", -1))]),
							_: 1
						}, 8, ["loading"]),
						createVNode(_component_el_button, {
							type: "warning",
							onClick: handleUntagUser,
							loading: scanTagSubmitting.value
						}, {
							default: withCtx(() => [createVNode(_component_el_icon, null, {
								default: withCtx(() => [createVNode(unref(Close))]),
								_: 1
							}), _cache[26] || (_cache[26] = createTextVNode("去标 ", -1))]),
							_: 1
						}, 8, ["loading"])
					]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: scanTagForm,
						"label-width": "80px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, { label: "OpenID" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: scanTagForm.openid,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => scanTagForm.openid = $event),
								placeholder: "请输入用户openid",
								clearable: ""
							}, null, 8, ["modelValue"])]),
							_: 1
						}), createVNode(_component_el_form_item, { label: "选择标签" }, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: scanTagForm.tag_id,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => scanTagForm.tag_id = $event),
								placeholder: "请选择标签",
								style: { "width": "100%" }
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(tableData.value, (tag) => {
									return openBlock(), createBlock(_component_el_option, {
										key: tag.id,
										label: tag.name,
										value: tag.tag_id
									}, null, 8, ["label", "value"]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-947cae66"]]);
export { WechatTagList_default as default };
