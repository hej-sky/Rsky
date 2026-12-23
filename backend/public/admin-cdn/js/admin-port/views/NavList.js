import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElCascader } from "../chunks/css-CtoyGbaH.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/NavList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { key: 0 };
var _hoisted_4 = { key: 1 };
// admin/src/views/NavList.vue
var NavList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "NavList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		reactive({
			page: 1,
			limit: 100
		});
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增栏目");
		const formRef = ref();
		const navOptions = ref([]);
		const form = reactive({
			catid: null,
			parentid: null,
			catname: "",
			catdir: "",
			subtitle: "",
			catimg: "",
			type: 0,
			listorder: 0,
			display: 1,
			target: 0,
			pclink: "",
			seo_title: "",
			seo_keywords: "",
			seo_description: ""
		});
		const rules = {
			catname: [{
				required: true,
				message: "请输入栏目名称",
				trigger: "blur"
			}],
			catdir: [{
				required: true,
				message: "请输入栏目目录",
				trigger: "blur"
			}]
		};
		const loadData = async () => {
			try {
				const res = await request.get("/nav/tree");
				tableData.value = res.data || [];
				const flatten = (items) => {
					let count = 0;
					items.forEach((item) => {
						count++;
						if (item.children && item.children.length > 0) count += flatten(item.children);
					});
					return count;
				};
				total.value = flatten(tableData.value);
			} catch (error) {
				console.error(error);
			}
		};
		const loadNavOptions = async () => {
			try {
				const res = await request.get("/nav/tree");
				navOptions.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		const handleAdd = (parent) => {
			dialogTitle.value = parent ? `新增子栏目（${parent.catname}）` : "新增栏目";
			Object.assign(form, {
				catid: null,
				parentid: parent?.catid || null,
				catname: "",
				catdir: "",
				subtitle: "",
				catimg: "",
				type: 0,
				listorder: 0,
				display: 1,
				target: 0,
				pclink: "",
				seo_title: "",
				seo_keywords: "",
				seo_description: ""
			});
			loadNavOptions();
			dialogVisible.value = true;
		};
		const handleAddChild = (row) => {
			handleAdd(row);
		};
		const handleEdit = (row) => {
			dialogTitle.value = "编辑栏目";
			Object.assign(form, {
				catid: row.catid,
				parentid: row.parentid === 0 ? null : row.parentid,
				catname: row.catname || "",
				catdir: row.catdir || "",
				subtitle: row.subtitle || "",
				catimg: row.catimg || "",
				type: row.type ?? 0,
				listorder: row.listorder || 0,
				display: row.display ?? 1,
				target: row.target ?? 0,
				pclink: row.pclink || "",
				seo_title: row.seo_title || "",
				seo_keywords: row.seo_keywords || "",
				seo_description: row.seo_description || ""
			});
			loadNavOptions();
			dialogVisible.value = true;
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？" + (row.children && row.children.length > 0 ? "该栏目下有子栏目，将一并删除。" : ""), "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/nav/delete/${row.catid}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					const submitData = { ...form };
					if (submitData.parentid === null) submitData.parentid = 0;
					if (form.catid) await request.post(`/nav/edit/${form.catid}`, submitData);
					else await request.post("/nav/add", submitData);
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
			const _component_el_alert = ElAlert;
			const _component_el_cascader = ElCascader;
			const _component_el_form_item = ElFormItem;
			const _component_el_col = ElCol;
			const _component_el_input = ElInput;
			const _component_el_row = ElRow;
			const _component_el_input_number = ElInputNumber;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[17] || (_cache[17] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "栏目管理"), createElementVNode("span", { class: "card-desc" }, "管理前端导航栏目结构")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: _cache[0] || (_cache[0] = ($event) => handleAdd(null))
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[16] || (_cache[16] = createTextVNode("新增 ", -1))]),
					_: 1
				})), [[_directive_permission, "nav:add"]])])]),
				default: withCtx(() => [createVNode(_component_el_table, {
					data: tableData.value,
					style: { "width": "100%" },
					stripe: "",
					"row-key": "catid",
					"tree-props": {
						children: "children",
						hasChildren: "hasChildren"
					},
					"default-expand-all": ""
				}, {
					default: withCtx(() => [
						createVNode(_component_el_table_column, {
							prop: "catname",
							label: "栏目名称",
							"min-width": "200"
						}, {
							default: withCtx(({ row }) => [row.parentid === 0 ? (openBlock(), createElementBlock("span", _hoisted_3, toDisplayString(row.catname), 1)) : (openBlock(), createElementBlock("span", _hoisted_4, "├─ " + toDisplayString(row.catname), 1))]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "catdir",
							label: "栏目目录",
							width: "120",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							prop: "subtitle",
							label: "副标题",
							width: "120",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							prop: "listorder",
							label: "排序",
							width: "80",
							align: "center"
						}),
						createVNode(_component_el_table_column, {
							prop: "display",
							label: "显示",
							width: "80",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								type: row.display === 1 ? "success" : "danger",
								effect: "dark",
								round: ""
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(row.display === 1 ? "是" : "否"), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "target",
							label: "打开方式",
							width: "100",
							align: "center"
						}, {
							default: withCtx(({ row }) => [createVNode(_component_el_tag, {
								type: row.target === 1 ? "warning" : "info",
								effect: "dark",
								round: "",
								size: "small"
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(row.target === 1 ? "新窗口" : "当前"), 1)]),
								_: 2
							}, 1032, ["type"])]),
							_: 1
						}),
						createVNode(_component_el_table_column, {
							prop: "pclink",
							label: "PC链接",
							"min-width": "150",
							"show-overflow-tooltip": ""
						}),
						createVNode(_component_el_table_column, {
							label: "操作",
							width: "240",
							align: "center",
							fixed: "right"
						}, {
							default: withCtx(({ row }) => [
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "success",
									size: "small",
									link: "",
									onClick: ($event) => handleAddChild(row),
									disabled: row.parentid !== 0
								}, {
									default: withCtx(() => [createVNode(_component_el_icon, null, {
										default: withCtx(() => [createVNode(unref(Plus))]),
										_: 1
									}), _cache[18] || (_cache[18] = createTextVNode("子类 ", -1))]),
									_: 1
								}, 8, ["onClick", "disabled"])), [[_directive_permission, "nav:add"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "primary",
									size: "small",
									link: "",
									onClick: ($event) => handleEdit(row)
								}, {
									default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "nav:edit"]]),
								createVNode(_component_el_divider, { direction: "vertical" }),
								withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "danger",
									size: "small",
									link: "",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "nav:delete"]])
							]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["data"])]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "750px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[14] || (_cache[14] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("确定", -1)])]),
					_: 1
				})]),
				default: withCtx(() => [createVNode(_component_el_alert, {
					title: "字段使用规则",
					type: "info",
					closable: false,
					"show-icon": "",
					style: { "margin-bottom": "16px" }
				}, {
					default: withCtx(() => [..._cache[21] || (_cache[21] = [createElementVNode("div", { style: {
						"font-size": "13px",
						"line-height": "1.6"
					} }, [
						createElementVNode("strong", null, "1. 类型决定行为："),
						createElementVNode("br"),
						createTextVNode(" • "),
						createElementVNode("strong", null, "列表 (0)"),
						createTextVNode("：跳转至文章列表页（自动根据ID生成链接）。"),
						createElementVNode("br"),
						createTextVNode(" • "),
						createElementVNode("strong", null, "单页 (1)"),
						createTextVNode("：跳转至静态单页（如关于我们）。"),
						createElementVNode("br"),
						createTextVNode(" • "),
						createElementVNode("strong", null, "外链 (2)"),
						createTextVNode("：跳转至 "),
						createElementVNode("strong", null, "PC链接"),
						createTextVNode(" 中填写的网址，此时 "),
						createElementVNode("strong", null, "打开方式"),
						createTextVNode(" 字段生效。"),
						createElementVNode("br"),
						createElementVNode("strong", null, "2. 栏目目录："),
						createTextVNode("用于生成SEO友好的短链接（如 "),
						createElementVNode("code", null, "/news"),
						createTextVNode("），建议使用英文字母。 ")
					], -1)])]),
					_: 1
				}), createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "上级栏目",
									prop: "parentid"
								}, {
									default: withCtx(() => [createVNode(_component_el_cascader, {
										modelValue: form.parentid,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.parentid = $event),
										options: navOptions.value,
										props: {
											checkStrictly: true,
											emitPath: false,
											value: "catid",
											label: "catname"
										},
										placeholder: "请选择上级栏目（不选则为顶级）",
										clearable: "",
										style: { "width": "100%" }
									}, null, 8, ["modelValue", "options"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "栏目名称",
									prop: "catname"
								}, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.catname,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.catname = $event),
										placeholder: "请输入栏目名称"
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "栏目目录",
									prop: "catdir"
								}, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.catdir,
										"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.catdir = $event),
										placeholder: "SEO路径，如 /about"
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "副标题",
									prop: "subtitle"
								}, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.subtitle,
										"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => form.subtitle = $event),
										placeholder: "可选"
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "栏目图片",
									prop: "catimg"
								}, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.catimg,
										"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.catimg = $event),
										placeholder: "请输入栏目图片URL"
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "SEO标题",
									prop: "seo_title"
								}, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.seo_title,
										"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.seo_title = $event),
										placeholder: "请输入SEO标题"
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "排序",
									prop: "listorder"
								}, {
									default: withCtx(() => [createVNode(_component_el_input_number, {
										modelValue: form.listorder,
										"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.listorder = $event),
										min: 0,
										style: { "width": "100%" }
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "显示",
									prop: "display"
								}, {
									default: withCtx(() => [createVNode(_component_el_radio_group, {
										modelValue: form.display,
										"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.display = $event)
									}, {
										default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
											default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("是", -1)])]),
											_: 1
										}), createVNode(_component_el_radio, { value: 0 }, {
											default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("否", -1)])]),
											_: 1
										})]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "打开方式",
									prop: "target"
								}, {
									default: withCtx(() => [createVNode(_component_el_radio_group, {
										modelValue: form.target,
										"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.target = $event)
									}, {
										default: withCtx(() => [createVNode(_component_el_radio, { value: 0 }, {
											default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("当前窗口", -1)])]),
											_: 1
										}), createVNode(_component_el_radio, { value: 1 }, {
											default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode("新窗口", -1)])]),
											_: 1
										})]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "类型",
									prop: "type"
								}, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: form.type,
										"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.type = $event),
										style: { "width": "100%" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												value: 0,
												label: "列表"
											}),
											createVNode(_component_el_option, {
												value: 1,
												label: "单页"
											}),
											createVNode(_component_el_option, {
												value: 2,
												label: "外链"
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							})]),
							_: 1
						}),
						createVNode(_component_el_row, { gutter: 20 }, {
							default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
								default: withCtx(() => [createVNode(_component_el_form_item, {
									label: "PC链接",
									prop: "pclink"
								}, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: form.pclink,
										"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.pclink = $event),
										placeholder: "请输入PC链接"
									}, null, 8, ["modelValue"])]),
									_: 1
								})]),
								_: 1
							}), createVNode(_component_el_col, { span: 12 })]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "SEO关键词",
							prop: "seo_keywords"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.seo_keywords,
								"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.seo_keywords = $event),
								placeholder: "请输入SEO关键词"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "SEO描述",
							prop: "seo_description"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.seo_description,
								"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.seo_description = $event),
								type: "textarea",
								rows: 2,
								placeholder: "请输入SEO描述"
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
}), [["__scopeId", "data-v-fb1f5ad6"]]);
export { NavList_default as default };
