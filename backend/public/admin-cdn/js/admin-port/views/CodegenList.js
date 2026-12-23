import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives, withKeys } from "vue";
import { useRouter } from "vue-router";
import { ElMessage, ElMessageBox } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/modules/codegen/CodegenList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "search-area" };
var _hoisted_4 = { class: "pagination-container" };
var _hoisted_5 = { class: "code-preview-block" };
// admin/src/views/modules/codegen/CodegenList.vue
var CodegenList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "CodegenList",
	setup(__props) {
		const router = useRouter();
		const tableData = ref([]);
		const loading = ref(false);
		const keyword = ref("");
		const page = ref(1);
		const limit = ref(10);
		const total = ref(0);
		const previewVisible = ref(false);
		const previewFiles = ref([]);
		const previewActiveTab = ref("");
		const loadData = async () => {
			loading.value = true;
			try {
				const res = await request.get("/codegen/list", { params: {
					page: page.value,
					limit: limit.value,
					keyword: keyword.value || void 0
				} });
				tableData.value = res.data?.list || [];
				total.value = res.data?.total || 0;
			} catch (error) {
				console.error(error);
			} finally {
				loading.value = false;
			}
		};
		const handleSearch = () => {
			page.value = 1;
			loadData();
		};
		const handleReset = () => {
			keyword.value = "";
			page.value = 1;
			loadData();
		};
		const handleAdd = () => {
			router.push("/module/codegen/add");
		};
		const handleEdit = (row) => {
			router.push(`/module/codegen/add?id=${row.id}`);
		};
		const handleGenerate = async (row) => {
			try {
				await ElMessageBox.confirm("确定要生成代码吗？生成后将创建对应的模块文件。", "生成确认", {
					confirmButtonText: "确定生成",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/codegen/generate/${row.id}`);
				ElMessage.success("代码生成成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleUninstall = (row) => {
			ElMessageBox.confirm("卸载后模块代码将被移除，是否保留数据表数据？", "卸载确认", {
				confirmButtonText: "保留数据",
				cancelButtonText: "删除数据",
				distinguishCancelAndClose: true,
				type: "warning"
			}).then(async () => {
				await request.post(`/codegen/uninstall/${row.id}`, { keepData: true });
				ElMessage.success("卸载成功（已保留数据）");
				loadData();
			}).catch(async (action) => {
				if (action === "cancel") {
					await request.post(`/codegen/uninstall/${row.id}`, { keepData: false });
					ElMessage.success("卸载成功（已删除数据）");
					loadData();
				}
			});
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该配置吗？删除后不可恢复。", "删除确认", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/codegen/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handlePreview = async (row) => {
			try {
				const res = await request.get(`/codegen/preview/${row.id}`);
				if (res.data) {
					previewFiles.value = [];
					if (res.data.sql) {
						if (res.data.sql.install_sql) previewFiles.value.push({
							name: "install.sql",
							content: res.data.sql.install_sql
						});
						if (res.data.sql.uninstall_sql) previewFiles.value.push({
							name: "uninstall.sql",
							content: res.data.sql.uninstall_sql
						});
					}
					if (res.data.backend) {
						if (res.data.backend.controller) previewFiles.value.push({
							name: "Controller.php",
							content: res.data.backend.controller
						});
						if (res.data.backend.model) previewFiles.value.push({
							name: "Model.php",
							content: res.data.backend.model
						});
						if (res.data.backend.module_json) previewFiles.value.push({
							name: "module.json",
							content: res.data.backend.module_json
						});
					}
					if (res.data.frontend) {
						if (res.data.frontend.list_vue) previewFiles.value.push({
							name: "List.vue",
							content: res.data.frontend.list_vue
						});
						if (res.data.frontend.add_vue) previewFiles.value.push({
							name: "Add.vue",
							content: res.data.frontend.add_vue
						});
					}
					if (previewFiles.value.length > 0) previewActiveTab.value = previewFiles.value[0].name;
					previewVisible.value = true;
				}
			} catch (error) {
				console.error(error);
				ElMessage.error("获取预览失败");
			}
		};
		const handleCleanup = async (row) => {
			if (row.status === 1) {
				ElMessage.warning("请先执行卸载操作后再清理");
				return;
			}
			if (row.status === 2) {
				try {
					await ElMessageBox.confirm("确定要清理该已卸载配置的数据库记录吗？此操作将彻底删除该配置。", "清理确认", {
						confirmButtonText: "确定清理",
						cancelButtonText: "取消",
						type: "warning"
					});
					await request.post(`/codegen/cleanup/${row.id}`);
					ElMessage.success("清理成功！数据库记录已删除");
					loadData();
				} catch (error) {
					if (error !== "cancel") console.error(error);
				}
				return;
			}
			try {
				await ElMessageBox.confirm("确定要清理该配置吗？此操作将删除配置数据。", "清理确认", {
					confirmButtonText: "确定清理",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/codegen/cleanup/${row.id}`);
				ElMessage.success("清理成功！");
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
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_tab_pane = ElTabPane;
			const _component_el_tabs = ElTabs;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[6] || (_cache[6] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "代码生成器"), createElementVNode("span", { class: "card-desc" }, "管理代码生成配置，一键生成模块代码")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[5] || (_cache[5] = createTextVNode("添加配置 ", -1))]),
					_: 1
				})), [[_directive_permission, "codegen:add"]])])]),
				default: withCtx(() => [
					createElementVNode("div", _hoisted_3, [
						createVNode(_component_el_input, {
							modelValue: keyword.value,
							"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => keyword.value = $event),
							placeholder: "搜索中文名/英文名/表名",
							clearable: "",
							style: { "width": "260px" },
							onKeyup: withKeys(handleSearch, ["enter"])
						}, null, 8, ["modelValue"]),
						createVNode(_component_el_button, {
							type: "primary",
							onClick: handleSearch
						}, {
							default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("搜索", -1)])]),
							_: 1
						}),
						createVNode(_component_el_button, { onClick: handleReset }, {
							default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("重置", -1)])]),
							_: 1
						})
					]),
					withDirectives((openBlock(), createBlock(_component_el_table, {
						data: tableData.value,
						style: { "width": "100%" },
						stripe: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_table_column, {
								prop: "id",
								label: "ID",
								width: "70",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "name_zh",
								label: "插件中文名",
								width: "140",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "name_en",
								label: "插件英文名",
								width: "140",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "table_name",
								label: "数据表名",
								width: "160",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "table_comment",
								label: "表注释",
								"min-width": "160",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "status",
								label: "状态",
								width: "100",
								align: "center"
							}, {
								default: withCtx(({ row }) => [row.status === 0 ? (openBlock(), createBlock(_component_el_tag, {
									key: 0,
									type: "info",
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("未生成", -1)])]),
									_: 1
								})) : row.status === 1 ? (openBlock(), createBlock(_component_el_tag, {
									key: 1,
									type: "success",
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("已生成", -1)])]),
									_: 1
								})) : row.status === 2 ? (openBlock(), createBlock(_component_el_tag, {
									key: 2,
									type: "danger",
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("已卸载", -1)])]),
									_: 1
								})) : createCommentVNode("v-if", true)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "generate_time",
								label: "生成时间",
								width: "170",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								label: "操作",
								width: "300",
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
										default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "codegen:edit"]]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "success",
										size: "small",
										link: "",
										onClick: ($event) => handlePreview(row)
									}, {
										default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("预览代码", -1)])]),
										_: 1
									}, 8, ["onClick"]),
									row.status === 0 ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "warning",
											size: "small",
											link: "",
											onClick: ($event) => handleGenerate(row)
										}, {
											default: withCtx(() => [..._cache[14] || (_cache[14] = [createTextVNode("生成代码", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "codegen:generate"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "info",
											size: "small",
											link: "",
											onClick: ($event) => handleCleanup(row)
										}, {
											default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("清理", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "codegen:delete"]])
									], 64)) : createCommentVNode("v-if", true),
									row.status === 1 ? (openBlock(), createElementBlock(Fragment, { key: 1 }, [createVNode(_component_el_divider, { direction: "vertical" }), withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => handleUninstall(row)
									}, {
										default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("卸载", -1)])]),
										_: 1
									}, 8, ["onClick"])), [[_directive_permission, "codegen:uninstall"]])], 64)) : createCommentVNode("v-if", true),
									row.status === 2 ? (openBlock(), createElementBlock(Fragment, { key: 2 }, [
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "codegen:delete"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "info",
											size: "small",
											link: "",
											onClick: ($event) => handleCleanup(row)
										}, {
											default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("清理", -1)])]),
											_: 1
										}, 8, ["onClick"])
									], 64)) : createCommentVNode("v-if", true)
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, loading.value]]),
					createElementVNode("div", _hoisted_4, [createVNode(_component_el_pagination, {
						"current-page": page.value,
						"onUpdate:currentPage": _cache[1] || (_cache[1] = ($event) => page.value = $event),
						"page-size": limit.value,
						"onUpdate:pageSize": _cache[2] || (_cache[2] = ($event) => limit.value = $event),
						"page-sizes": [
							10,
							20,
							50,
							100
						],
						total: total.value,
						layout: "total, sizes, prev, pager, next, jumper",
						onSizeChange: loadData,
						onCurrentChange: loadData
					}, null, 8, [
						"current-page",
						"page-size",
						"total"
					])])
				]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: previewVisible.value,
				"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => previewVisible.value = $event),
				title: "代码预览",
				width: "80%",
				top: "5vh",
				"destroy-on-close": ""
			}, {
				default: withCtx(() => [createVNode(_component_el_tabs, {
					modelValue: previewActiveTab.value,
					"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => previewActiveTab.value = $event),
					type: "border-card"
				}, {
					default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(previewFiles.value, (file) => {
						return openBlock(), createBlock(_component_el_tab_pane, {
							key: file.name,
							label: file.name,
							name: file.name
						}, {
							default: withCtx(() => [createElementVNode("pre", _hoisted_5, [createElementVNode("code", null, toDisplayString(file.content), 1)])]),
							_: 2
						}, 1032, ["label", "name"]);
					}), 128))]),
					_: 1
				}, 8, ["modelValue"])]),
				_: 1
			}, 8, ["modelValue"])]);
		};
	}
}), [["__scopeId", "data-v-96453854"]]);
export { CodegenList_default as default };
