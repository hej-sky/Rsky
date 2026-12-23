import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, renderList, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { Search } from "@element-plus/icons-vue";
// admin/src/views/modules/order/OrderList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "query-area" };
var _hoisted_3 = { class: "price-text" };
var _hoisted_4 = { class: "price-text" };
var _hoisted_5 = { class: "pagination-area" };
var _hoisted_6 = { class: "order-detail" };
var _hoisted_7 = { class: "price-text" };
var _hoisted_8 = { class: "price-text" };
var _hoisted_9 = {
	key: 1,
	class: "text-muted"
};
var _hoisted_10 = { class: "price-text" };
var _hoisted_11 = { class: "price-text" };
var _hoisted_12 = { class: "order-total" };
var _hoisted_13 = { class: "price-text" };
// admin/src/views/modules/order/OrderList.vue
var OrderList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "OrderList",
	setup(__props) {
		/**
		* 订单管理列表页
		* 管理用户提交的订单信息,包括查看订单详情、删除订单等操作
		*/
		const tableData = ref([]);
		const total = ref(0);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			order_no: "",
			keyword: "",
			status: "",
			start_date: "",
			end_date: ""
		});
		const dateRange = ref(null);
		const detailDialogVisible = ref(false);
		const detailRow = ref({});
		const getStatusText = (status) => {
			return {
				0: "待支付",
				1: "已支付",
				2: "已取消",
				3: "已退款"
			}[status] || "未知状态";
		};
		const getStatusType = (status) => {
			return {
				0: "warning",
				1: "success",
				2: "info",
				3: "danger"
			}[status] || "info";
		};
		const getPayTypeText = (payType) => {
			return {
				wechat: "微信支付",
				alipay: "支付宝",
				balance: "余额支付"
			}[payType] || payType || "-";
		};
		const formatTimestamp = (timestamp) => {
			if (!timestamp) return "-";
			let ts;
			if (typeof timestamp === "string") {
				const trimmed = timestamp.trim();
				if (/^\d+$/.test(trimmed)) ts = parseInt(trimmed, 10);
				else {
					const parsed = Date.parse(timestamp);
					if (!isNaN(parsed)) return new Date(parsed).toLocaleString("zh-CN");
					return "-";
				}
			} else if (typeof timestamp === "number") ts = timestamp;
			else return "-";
			if (isNaN(ts)) return "-";
			let date;
			const tsStr = ts.toString();
			if (tsStr.length === 10) date = /* @__PURE__ */ new Date(ts * 1e3);
			else if (tsStr.length === 13) date = new Date(ts);
			else if (ts >= 1e12) date = new Date(ts);
			else date = /* @__PURE__ */ new Date(ts * 1e3);
			if (isNaN(date.getTime())) return "-";
			const pad = (n) => n.toString().padStart(2, "0");
			return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
		};
		const loadData = async () => {
			try {
				const res = await request.get("/order/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		const loadDataWithDate = async () => {
			if (dateRange.value && dateRange.value.length === 2) {
				queryForm.start_date = dateRange.value[0];
				queryForm.end_date = dateRange.value[1];
			} else {
				queryForm.start_date = "";
				queryForm.end_date = "";
			}
			await loadData();
		};
		const resetQuery = () => {
			queryForm.order_no = "";
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.start_date = "";
			queryForm.end_date = "";
			dateRange.value = null;
			queryForm.page = 1;
			loadData();
		};
		const handleDetail = async (row) => {
			try {
				const res = await request.get(`/order/detail/${row.id}`);
				detailRow.value = res.data;
				detailDialogVisible.value = true;
			} catch (error) {
				console.error(error);
			}
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除该订单吗?", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/order/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		onMounted(() => {
			loadDataWithDate();
		});
		return (_ctx, _cache) => {
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_date_picker = ElDatePicker;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_descriptions = ElDescriptions;
			const _component_el_image = ElImage;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [..._cache[8] || (_cache[8] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "订单管理"), createElementVNode("span", { class: "card-desc" }, "管理用户提交的订单信息")])], -1)])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_2, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.order_no,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.order_no = $event),
										placeholder: "搜索订单号",
										clearable: "",
										"prefix-icon": unref(Search),
										style: { "width": "200px" }
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.keyword,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.keyword = $event),
										placeholder: "搜索用户姓名、手机号",
										clearable: "",
										style: { "width": "200px" }
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => queryForm.status = $event),
										placeholder: "订单状态",
										clearable: "",
										style: { "width": "120px" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: ""
											}),
											createVNode(_component_el_option, {
												label: "待支付",
												value: 0
											}),
											createVNode(_component_el_option, {
												label: "已支付",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "已取消",
												value: 2
											}),
											createVNode(_component_el_option, {
												label: "已退款",
												value: 3
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "下单日期" }, {
									default: withCtx(() => [createVNode(_component_el_date_picker, {
										modelValue: dateRange.value,
										"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => dateRange.value = $event),
										type: "daterange",
										"range-separator": "至",
										"start-placeholder": "开始日期",
										"end-placeholder": "结束日期",
										"value-format": "YYYY-MM-DD",
										style: { "width": "240px" }
									}, null, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_button, {
										type: "primary",
										onClick: loadDataWithDate
									}, {
										default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: resetQuery }, {
										default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("重置", -1)])]),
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
									width: "70",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "order_no",
									label: "订单号",
									width: "180",
									"show-overflow-tooltip": ""
								}),
								createVNode(_component_el_table_column, {
									prop: "user_name",
									label: "用户姓名",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									prop: "mobile",
									label: "手机号",
									width: "120"
								}),
								createVNode(_component_el_table_column, {
									label: "商品信息",
									"min-width": "250",
									"show-overflow-tooltip": ""
								}, {
									default: withCtx(({ row }) => [(openBlock(true), createElementBlock(Fragment, null, renderList(row.items, (item) => {
										return openBlock(), createElementBlock("div", {
											key: item.id,
											class: "order-item-info"
										}, toDisplayString(item.product_name) + " × " + toDisplayString(item.quantity), 1);
									}), 128))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "total_amount",
									label: "订单金额",
									width: "110",
									align: "right"
								}, {
									default: withCtx(({ row }) => [createElementVNode("span", _hoisted_3, "¥" + toDisplayString(row.total_amount.toFixed(2)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "pay_amount",
									label: "实付金额",
									width: "110",
									align: "right"
								}, {
									default: withCtx(({ row }) => [createElementVNode("span", _hoisted_4, "¥" + toDisplayString(row.pay_amount.toFixed(2)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: getStatusType(row.status),
										effect: "dark",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getStatusText(row.status)), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "pay_type",
									label: "支付方式",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createTextVNode(toDisplayString(getPayTypeText(row.pay_type)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "下单时间",
									width: "170"
								}, {
									default: withCtx(({ row }) => [createTextVNode(toDisplayString(formatTimestamp(row.create_time)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "150",
									align: "center",
									fixed: "right"
								}, {
									default: withCtx(({ row }) => [
										createVNode(_component_el_button, {
											type: "primary",
											size: "small",
											link: "",
											onClick: ($event) => handleDetail(row)
										}, {
											default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("详情", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[12] || (_cache[12] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "order:delete"]])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_5, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[4] || (_cache[4] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[5] || (_cache[5] = ($event) => queryForm.limit = $event),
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
				createCommentVNode(" 订单详情弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: detailDialogVisible.value,
					"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => detailDialogVisible.value = $event),
					title: "订单详情",
					width: "800px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[6] || (_cache[6] = ($event) => detailDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[15] || (_cache[15] = [createTextVNode("关闭", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createElementVNode("div", _hoisted_6, [
						createVNode(_component_el_descriptions, {
							column: 2,
							border: ""
						}, {
							default: withCtx(() => [
								createVNode(_component_el_descriptions_item, { label: "订单号" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.order_no), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "订单状态" }, {
									default: withCtx(() => [createVNode(_component_el_tag, {
										type: getStatusType(detailRow.value.status),
										effect: "dark",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getStatusText(detailRow.value.status)), 1)]),
										_: 1
									}, 8, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "用户姓名" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.user_name), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "手机号" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.mobile), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, {
									label: "收货地址",
									span: 2
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.address), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, {
									label: "订单备注",
									span: 2
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(detailRow.value.remark || "-"), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "订单金额" }, {
									default: withCtx(() => [createElementVNode("span", _hoisted_7, "¥" + toDisplayString(detailRow.value.total_amount.toFixed(2)), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "实付金额" }, {
									default: withCtx(() => [createElementVNode("span", _hoisted_8, "¥" + toDisplayString(detailRow.value.pay_amount.toFixed(2)), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "支付方式" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(getPayTypeText(detailRow.value.pay_type)), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "支付时间" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(formatTimestamp(detailRow.value.pay_time)), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "下单时间" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(formatTimestamp(detailRow.value.create_time)), 1)]),
									_: 1
								}),
								createVNode(_component_el_descriptions_item, { label: "更新时间" }, {
									default: withCtx(() => [createTextVNode(toDisplayString(formatTimestamp(detailRow.value.update_time)), 1)]),
									_: 1
								})
							]),
							_: 1
						}),
						createVNode(_component_el_divider, { "content-position": "left" }, {
							default: withCtx(() => [..._cache[13] || (_cache[13] = [createTextVNode("商品信息", -1)])]),
							_: 1
						}),
						createVNode(_component_el_table, {
							data: detailRow.value.items,
							style: { "width": "100%" }
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									prop: "product_name",
									label: "商品名称",
									"min-width": "200"
								}),
								createVNode(_component_el_table_column, {
									prop: "product_thumb",
									label: "商品图片",
									width: "100",
									align: "center"
								}, {
									default: withCtx(({ row }) => [row.product_thumb ? (openBlock(), createBlock(_component_el_image, {
										key: 0,
										src: row.product_thumb,
										fit: "cover",
										class: "product-thumb"
									}, null, 8, ["src"])) : (openBlock(), createElementBlock("span", _hoisted_9, "-"))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "price",
									label: "单价",
									width: "100",
									align: "right"
								}, {
									default: withCtx(({ row }) => [createElementVNode("span", _hoisted_10, "¥" + toDisplayString(row.price.toFixed(2)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "quantity",
									label: "数量",
									width: "80",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									label: "小计",
									width: "100",
									align: "right"
								}, {
									default: withCtx(({ row }) => [createElementVNode("span", _hoisted_11, "¥" + toDisplayString((row.price * row.quantity).toFixed(2)), 1)]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_12, [_cache[14] || (_cache[14] = createElementVNode("span", null, "商品总额：", -1)), createElementVNode("span", _hoisted_13, "¥" + toDisplayString(detailRow.value.total_amount.toFixed(2)), 1)])
					])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-e542fcf6"]]);
export { OrderList_default as default };
