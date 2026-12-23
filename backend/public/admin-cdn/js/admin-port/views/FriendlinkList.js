import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { useRouter } from "vue-router";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus, Setting } from "@element-plus/icons-vue";
import { t as useListPage } from "../chunks/useListPage-4jcoDJOv.js";
// admin/src/views/modules/friendlink/FriendlinkList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "card-actions" };
var _hoisted_4 = { class: "search-area" };
var _hoisted_5 = { class: "pagination-container" };
// admin/src/views/modules/friendlink/FriendlinkList.vue
var FriendlinkList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "FriendlinkList",
	setup(__props) {
		/**
		* 友情链接管理列表页
		*
		* 已使用 useListPage 组合式函数抽取：
		* - 列表加载、loading 状态、分页（loadData / queryForm.page / queryForm.limit）
		* - 重置筛选（resetFilter）
		*
		* 暂未抽取：
		* - 删除：当前控制器 delete 接口路径为 /friendlink/delete/{id}（id 放路径），
		*   与 useListPage 默认的 /delete + body 形式不兼容，保留独立实现
		* - 表单弹窗：useFormPage 适合简单表单，复杂字段（分类下拉联动等）暂保留
		*/
		const router = useRouter();
		const categoryList = ref([]);
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增链接");
		const formRef = ref();
		/**
		* 列表页通用逻辑
		*
		* 显式声明的 searchCategoryId / searchStatus 会通过 useListPage 的
		* queryForm 自动作为额外参数随请求发送
		*/
		const { tableData, total, loading, queryForm, loadData, resetFilter } = useListPage({ apiUrl: "/friendlink/list" });
		queryForm.searchCategoryId = "";
		queryForm.searchStatus = "";
		const form = reactive({
			id: null,
			category_id: null,
			name: "",
			url: "",
			logo: "",
			target: "_blank",
			sort: 0,
			status: 1
		});
		const rules = {
			category_id: [{
				required: true,
				message: "请选择分类",
				trigger: "change"
			}],
			name: [{
				required: true,
				message: "请输入链接名称",
				trigger: "blur"
			}],
			url: [{
				required: true,
				message: "请输入链接地址",
				trigger: "blur"
			}]
		};
		/**
		* 加载分类下拉
		*
		* 端点对应后端 FriendlinkCategoryController::all()，
		* 仅在页面挂载时调用一次
		*/
		const loadCategoryList = async () => {
			try {
				const res = await request.get("/friendlinkcategory/all");
				categoryList.value = res.data || [];
			} catch (error) {
				console.error(error);
			}
		};
		/**
		* 跳转到分类管理页
		*/
		const handleCategoryManage = () => {
			router.push("/module/friendlink/category/list");
		};
		/**
		* 搜索按钮
		*
		* 重置到第 1 页再加载，避免停留在已过期的页码
		*/
		const onSearch = () => {
			queryForm.page = 1;
			loadData();
		};
		/**
		* 打开新增弹窗
		*
		* 重置表单到初始默认值，确保每次打开都是空白表单
		*/
		const handleAdd = () => {
			dialogTitle.value = "新增链接";
			Object.assign(form, {
				id: null,
				category_id: null,
				name: "",
				url: "",
				logo: "",
				target: "_blank",
				sort: 0,
				status: 1
			});
			dialogVisible.value = true;
		};
		/**
		* 打开编辑弹窗
		*
		* 将表格行数据回填到表单对象中
		*/
		const handleEdit = (row) => {
			dialogTitle.value = "编辑链接";
			Object.assign(form, {
				id: row.id,
				category_id: row.category_id,
				name: row.name,
				url: row.url,
				logo: row.logo,
				target: row.target || "_blank",
				sort: row.sort,
				status: row.status
			});
			dialogVisible.value = true;
		};
		/**
		* 删除单条友情链接
		*
		* 路径参数式删除（与 useListPage 默认 body 式不兼容），
		* 保留独立实现
		*/
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该链接吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/friendlink/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		/**
		* 提交表单（新增或更新）
		*
		* 根据 form.id 是否存在决定走新增接口还是编辑接口
		*/
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) try {
					if (form.id) await request.post(`/friendlink/edit/${form.id}`, form);
					else await request.post("/friendlink/add", form);
					ElMessage.success("操作成功");
					dialogVisible.value = false;
					loadData();
				} catch (error) {
					console.error(error);
				}
			});
		};
		onMounted(() => {
			Promise.all([loadCategoryList(), loadData()]);
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_input = ElInput;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_form_item = ElFormItem;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_input_number = ElInputNumber;
			const _component_el_switch = ElSwitch;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[16] || (_cache[16] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "链接管理"), createElementVNode("span", { class: "card-desc" }, "管理友情链接")], -1)), createElementVNode("div", _hoisted_3, [createVNode(_component_el_button, {
					type: "default",
					onClick: handleCategoryManage
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Setting))]),
						_: 1
					}), _cache[14] || (_cache[14] = createTextVNode("分类管理 ", -1))]),
					_: 1
				}), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[15] || (_cache[15] = createTextVNode("新增链接 ", -1))]),
					_: 1
				})), [[_directive_permission, "friendlink:add"]])])])]),
				default: withCtx(() => [
					createElementVNode("div", _hoisted_4, [
						createVNode(_component_el_select, {
							modelValue: unref(queryForm).searchCategoryId,
							"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(queryForm).searchCategoryId = $event),
							placeholder: "分类",
							clearable: ""
						}, {
							default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(categoryList.value, (item) => {
								return openBlock(), createBlock(_component_el_option, {
									key: item.id,
									label: item.name,
									value: String(item.id)
								}, null, 8, ["label", "value"]);
							}), 128))]),
							_: 1
						}, 8, ["modelValue"]),
						createVNode(_component_el_input, {
							modelValue: unref(queryForm).keyword,
							"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => unref(queryForm).keyword = $event),
							placeholder: "关键词",
							clearable: "",
							style: { "width": "200px" }
						}, null, 8, ["modelValue"]),
						createVNode(_component_el_select, {
							modelValue: unref(queryForm).searchStatus,
							"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => unref(queryForm).searchStatus = $event),
							placeholder: "状态",
							clearable: ""
						}, {
							default: withCtx(() => [createVNode(_component_el_option, {
								label: "启用",
								value: "1"
							}), createVNode(_component_el_option, {
								label: "禁用",
								value: "0"
							})]),
							_: 1
						}, 8, ["modelValue"]),
						createVNode(_component_el_button, {
							type: "primary",
							onClick: onSearch
						}, {
							default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("搜索", -1)])]),
							_: 1
						}),
						createVNode(_component_el_button, { onClick: unref(resetFilter) }, {
							default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("重置", -1)])]),
							_: 1
						}, 8, ["onClick"])
					]),
					withDirectives((openBlock(), createBlock(_component_el_table, {
						data: unref(tableData),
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
								label: "链接名称",
								width: "150"
							}),
							createVNode(_component_el_table_column, {
								prop: "url",
								label: "链接地址",
								"min-width": "250",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								label: "分类",
								width: "120",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createTextVNode(toDisplayString(row.category?.name || "-"), 1)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "target",
								label: "打开方式",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createTextVNode(toDisplayString(row.target === "_blank" ? "新窗口" : "当前窗口"), 1)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "sort",
								label: "排序",
								width: "80",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "status",
								label: "状态",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: row.status === 1 ? "success" : "info",
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "启用" : "禁用"), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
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
										default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "friendlink:edit"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleDelete(row)
									}, {
										default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "friendlink:delete"]])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, unref(loading)]]),
					createElementVNode("div", _hoisted_5, [createVNode(_component_el_pagination, {
						"current-page": unref(queryForm).page,
						"onUpdate:currentPage": _cache[3] || (_cache[3] = ($event) => unref(queryForm).page = $event),
						"page-size": unref(queryForm).limit,
						"onUpdate:pageSize": _cache[4] || (_cache[4] = ($event) => unref(queryForm).limit = $event),
						"page-sizes": [
							10,
							20,
							50,
							100
						],
						total: unref(total),
						layout: "total, sizes, prev, pager, next, jumper"
					}, null, 8, [
						"current-page",
						"page-size",
						"total"
					])])
				]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: dialogVisible.value,
				"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => dialogVisible.value = $event),
				title: dialogTitle.value,
				width: "600px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[12] || (_cache[12] = ($event) => dialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("取消", -1)])]),
					_: 1
				}), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleSubmit
				}, {
					default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode("确定", -1)])]),
					_: 1
				})]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px"
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "分类",
							prop: "category_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: form.category_id,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.category_id = $event),
								placeholder: "请选择分类"
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(categoryList.value, (item) => {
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
							label: "链接名称",
							prop: "name"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.name,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.name = $event),
								placeholder: "请输入链接名称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "链接地址",
							prop: "url"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.url,
								"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.url = $event),
								placeholder: "请输入链接地址，如 https://example.com"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "链接LOGO",
							prop: "logo"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.logo,
								"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.logo = $event),
								placeholder: "请输入LOGO图片地址"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "打开方式",
							prop: "target"
						}, {
							default: withCtx(() => [createVNode(_component_el_radio_group, {
								modelValue: form.target,
								"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.target = $event)
							}, {
								default: withCtx(() => [createVNode(_component_el_radio, { value: "_blank" }, {
									default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("新窗口", -1)])]),
									_: 1
								}), createVNode(_component_el_radio, { value: "_self" }, {
									default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("当前窗口", -1)])]),
									_: 1
								})]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "排序",
							prop: "sort"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: form.sort,
								"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.sort = $event),
								min: 0,
								max: 9999
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "状态",
							prop: "status"
						}, {
							default: withCtx(() => [createVNode(_component_el_switch, {
								modelValue: form.status,
								"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.status = $event),
								"active-value": 1,
								"inactive-value": 0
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
}), [["__scopeId", "data-v-af9bb0f2"]]);
export { FriendlinkList_default as default };
