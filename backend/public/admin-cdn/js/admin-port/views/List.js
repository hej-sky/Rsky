import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { _ as ElIcon, a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, unref, withCtx, withDirectives } from "vue";
import { useRouter } from "vue-router";
import { Plus } from "@element-plus/icons-vue";
import { t as useListPage } from "../chunks/useListPage-4jcoDJOv.js";
// admin/src/views/modules/demo/List.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "search-area" };
var _hoisted_4 = { class: "pagination-container" };
// admin/src/views/modules/demo/List.vue
var List_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "List",
	setup(__props) {
		const router = useRouter();
		const { tableData, total, loading, queryForm, loadData, resetFilter, handleDelete, handleSizeChange, handleCurrentChange } = useListPage({
			apiUrl: "/demo",
			searchFields: []
		});
		const handleAdd = () => {
			router.push("/module/demo/add");
		};
		const handleEdit = (row) => {
			router.push("/module/demo/add?id=" + row.id);
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_input = ElInput;
			const _component_el_table_column = ElTableColumn;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[4] || (_cache[4] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "测试管理")], -1)), createVNode(_component_el_button, {
					type: "primary",
					onClick: handleAdd
				}, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(Plus))]),
						_: 1
					}), _cache[3] || (_cache[3] = createTextVNode("新增测试 ", -1))]),
					_: 1
				})])]),
				default: withCtx(() => [
					createElementVNode("div", _hoisted_3, [
						createVNode(_component_el_input, {
							modelValue: unref(queryForm).keyword,
							"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => unref(queryForm).keyword = $event),
							placeholder: "关键词搜索",
							clearable: "",
							style: { "width": "200px" }
						}, null, 8, ["modelValue"]),
						createVNode(_component_el_button, {
							type: "primary",
							onClick: unref(loadData)
						}, {
							default: withCtx(() => [..._cache[5] || (_cache[5] = [createTextVNode("搜索", -1)])]),
							_: 1
						}, 8, ["onClick"]),
						createVNode(_component_el_button, { onClick: unref(resetFilter) }, {
							default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode("重置", -1)])]),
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
								label: "名字",
								"min-width": "150",
								align: "center"
							}),
							createVNode(_component_el_table_column, {
								prop: "create_time",
								label: "创建时间",
								width: "180",
								align: "center"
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
										onClick: ($event) => handleEdit(row)
									}, {
										default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("编辑", -1)])]),
										_: 1
									}, 8, ["onClick"]),
									createVNode(_component_el_divider, { direction: "vertical" }),
									createVNode(_component_el_button, {
										type: "danger",
										size: "small",
										link: "",
										onClick: ($event) => unref(handleDelete)(row)
									}, {
										default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("删除", -1)])]),
										_: 1
									}, 8, ["onClick"])
								]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, unref(loading)]]),
					createElementVNode("div", _hoisted_4, [createVNode(_component_el_pagination, {
						"current-page": unref(queryForm).page,
						"onUpdate:currentPage": _cache[1] || (_cache[1] = ($event) => unref(queryForm).page = $event),
						"page-size": unref(queryForm).limit,
						"onUpdate:pageSize": _cache[2] || (_cache[2] = ($event) => unref(queryForm).limit = $event),
						"page-sizes": [
							10,
							20,
							50,
							100
						],
						total: unref(total),
						layout: "total, sizes, prev, pager, next, jumper",
						onSizeChange: unref(handleSizeChange),
						onCurrentChange: unref(handleCurrentChange)
					}, null, 8, [
						"current-page",
						"page-size",
						"total",
						"onSizeChange",
						"onCurrentChange"
					])])
				]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-946e2092"]]);
export { List_default as default };
