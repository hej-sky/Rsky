import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onActivated, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { Plus, Refresh } from "@element-plus/icons-vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatMenuList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-actions" };
// admin/src/views/modules/wechat/WechatMenuList.vue
var WechatMenuList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatMenuList",
	setup(__props) {
		const { requireWechatApi } = useWechatConfig();
		const tableData = ref([]);
		const parentMenuList = ref([]);
		const dialogVisible = ref(false);
		const isEdit = ref(false);
		const formRef = ref();
		const form = reactive({
			id: null,
			parent_id: 0,
			name: "",
			type: "click",
			key: "",
			url: "",
			media_id: "",
			appid: "",
			pagepath: "",
			sort: 0
		});
		const typeFieldMap = {
			click: ["key"],
			view: ["url"],
			scancode_push: ["key"],
			scancode_waitmsg: ["key"],
			pic_sysphoto: ["key"],
			pic_photo_or_album: ["key"],
			pic_weixin: ["key"],
			location_select: ["key"],
			miniprogram: [
				"url",
				"appid",
				"pagepath"
			],
			view_limited: ["media_id"]
		};
		const needField = (field) => {
			return (typeFieldMap[form.type] || []).includes(field);
		};
		const handleTypeChange = () => {
			const keepFields = typeFieldMap[form.type] || [];
			if (!keepFields.includes("key")) form.key = "";
			if (!keepFields.includes("url")) form.url = "";
			if (!keepFields.includes("media_id")) form.media_id = "";
			if (!keepFields.includes("appid")) form.appid = "";
			if (!keepFields.includes("pagepath")) form.pagepath = "";
		};
		const rules = {
			name: [{
				required: true,
				message: "请输入菜单名称",
				trigger: "blur"
			}],
			type: [{
				required: true,
				message: "请选择菜单类型",
				trigger: "change"
			}]
		};
		const dialogTitle = computed(() => isEdit.value ? "编辑菜单" : "新增菜单");
		const typeMap = {
			click: "点击事件",
			view: "跳转URL",
			scancode_push: "扫码推事件",
			scancode_waitmsg: "扫码推事件且弹出消息",
			pic_sysphoto: "弹出系统拍照发图",
			pic_photo_or_album: "弹出拍照或者相册发图",
			pic_weixin: "弹出微信相册发图器",
			location_select: "弹出地理位置选择器",
			miniprogram: "跳转小程序",
			view_limited: "跳转图文消息URL"
		};
		const getTypeName = (type) => typeMap[type] || type;
		const getTypeTagType = (type) => {
			if (type === "view") return "success";
			if (type === "click") return "warning";
			return "info";
		};
		const loadData = async () => {
			try {
				const res = await request.get("/wechat/menu/list");
				const list = res.data?.list ?? res.data ?? [];
				tableData.value = Array.isArray(list) ? list : [];
				parentMenuList.value = tableData.value.filter((item) => !item.parent_id);
			} catch (error) {
				console.error("加载微信菜单失败:", error);
				tableData.value = [];
				parentMenuList.value = [];
			}
		};
		const handleAdd = () => {
			isEdit.value = false;
			Object.assign(form, {
				id: null,
				parent_id: 0,
				name: "",
				type: "click",
				key: "",
				url: "",
				media_id: "",
				appid: "",
				pagepath: "",
				sort: 0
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
				await ElMessageBox.confirm("确定要删除该菜单吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/wechat/menu/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSync = async () => {
			await requireWechatApi(async () => {
				try {
					await request.post("/wechat/menu/sync");
					ElMessage.success("同步成功");
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/wechat/menu/edit/${form.id}`, form);
					else await request.post("/wechat/menu/add", form);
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
		onActivated(() => {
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
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_input_number = ElInputNumber;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[13] || (_cache[13] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "微信菜单"), createElementVNode("span", { class: "card-desc" }, "管理微信公众号菜单")], -1)), createElementVNode("div", _hoisted_3, [withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[11] || (_cache[11] = createTextVNode("新增菜单 ", -1))]),
					_: 1
				})), [[_directive_permission, "wechat-menu:add"]]), createVNode(_component_el_button, {
					type: "default",
					onClick: handleSync
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Refresh))]),
						_: 1
					}), _cache[12] || (_cache[12] = createTextVNode("同步菜单 ", -1))]),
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
							prop: "name",
							label: "菜单名称",
							"min-width": "120"
						}),
						createVNode(_component_el_table_column, {
							prop: "parent_name",
							label: "上级菜单",
							"min-width": "120"
						}),
						createVNode(_component_el_table_column, {
							prop: "type",
							label: "菜单类型",
							width: "120",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, { type: getTypeTagType(row.type) }, {
								default: withCtx(() => [createTextVNode(toDisplayString(getTypeName(row.type)), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "key",
							label: "菜单KEY",
							"min-width": "150",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							prop: "url",
							label: "跳转链接",
							"min-width": "200",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							prop: "sort",
							label: "排序",
							width: "100",
							align: "center"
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
									default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "wechat-menu:edit"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "wechat-menu:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data"])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "600px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[9] || (_cache[9] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("取消", -1)])]),
					_: 1
				}), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("确定", -1)])]),
					_: 1
				})), [[_directive_permission, "wechat-menu:edit"]])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "上级菜单",
							prop: "parent_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.parent_id,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.parent_id = $event),
								placeholder: "请选择上级菜单",
								clearable: ""
							}, {
								default: withCtx(() => [createVNode(_component_el_option, {
									label: "顶级菜单",
									value: 0
								}), (openBlock(true), createElementBlock(Fragment, null, renderList(parentMenuList.value, (item) => {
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
							label: "菜单名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.name = $event),
								placeholder: "请输入菜单名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "菜单类型",
							prop: "type"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.type,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.type = $event),
								placeholder: "请选择菜单类型",
								onChange: handleTypeChange
							}, {
								default: withCtx(() => [
									createVNode(_component_el_option, {
										label: "点击事件",
										value: "click"
									}),
									createVNode(_component_el_option, {
										label: "跳转URL",
										value: "view"
									}),
									createVNode(_component_el_option, {
										label: "扫码推事件",
										value: "scancode_push"
									}),
									createVNode(_component_el_option, {
										label: "扫码推事件且弹出消息",
										value: "scancode_waitmsg"
									}),
									createVNode(_component_el_option, {
										label: "弹出系统拍照发图",
										value: "pic_sysphoto"
									}),
									createVNode(_component_el_option, {
										label: "弹出拍照或者相册发图",
										value: "pic_photo_or_album"
									}),
									createVNode(_component_el_option, {
										label: "弹出微信相册发图器",
										value: "pic_weixin"
									}),
									createVNode(_component_el_option, {
										label: "弹出地理位置选择器",
										value: "location_select"
									}),
									createVNode(_component_el_option, {
										label: "跳转小程序",
										value: "miniprogram"
									}),
									createVNode(_component_el_option, {
										label: "跳转图文消息URL",
										value: "view_limited"
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						needField("key") ? (openBlock(), createBlock(_component_el_form_item, {
							key: 0,
							label: "菜单KEY",
							prop: "key"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.key,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.key = $event),
								placeholder: "请输入菜单KEY"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						needField("url") ? (openBlock(), createBlock(_component_el_form_item, {
							key: 1,
							label: "跳转链接",
							prop: "url"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.url,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.url = $event),
								placeholder: "请输入跳转链接"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						needField("media_id") ? (openBlock(), createBlock(_component_el_form_item, {
							key: 2,
							label: "素材ID",
							prop: "media_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.media_id,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.media_id = $event),
								placeholder: "请输入永久素材media_id"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						needField("appid") ? (openBlock(), createBlock(_component_el_form_item, {
							key: 3,
							label: "小程序AppID",
							prop: "appid"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.appid,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.appid = $event),
								placeholder: "请输入小程序AppID"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						needField("pagepath") ? (openBlock(), createBlock(_component_el_form_item, {
							key: 4,
							label: "小程序页面路径",
							prop: "pagepath"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.pagepath,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.pagepath = $event),
								placeholder: "请输入小程序页面路径"
							}, null, 8, ["modelValue"])]),
							_: 1
						})) : createCommentVNode("v-if", true),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.sort = $event),
								min: 0,
								max: 99
							}, null, 8, ["modelValue"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue", "title"])]);
		};
	}
}), [["__scopeId", "data-v-28db80da"]]);
export { WechatMenuList_default as default };
