import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElEmpty } from "../chunks/css-txG5awG-.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { Fragment, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, ref, resolveDirective, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { useRoute, useRouter } from "vue-router";
import { ElMessage, ElMessageBox } from "element-plus";
import { ArrowLeft } from "@element-plus/icons-vue";
// admin/src/views/modules/order/OrderDetail.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "price-text" };
var _hoisted_4 = { class: "price-text" };
var _hoisted_5 = {
	key: 1,
	class: "text-muted"
};
var _hoisted_6 = { class: "price-text" };
var _hoisted_7 = { class: "price-text" };
var _hoisted_8 = { class: "order-total" };
var _hoisted_9 = { class: "price-text" };
var _hoisted_10 = {
	key: 0,
	class: "action-buttons"
};
// admin/src/views/modules/order/OrderDetail.vue
var OrderDetail_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "OrderDetail",
	setup(__props) {
		/**
		* 订单详情页
		* 展示订单的详细信息,包括订单信息、商品信息等
		*/
		const route = useRoute();
		const router = useRouter();
		const orderDetail = ref(null);
		const loading = ref(false);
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
		const loadOrderDetail = async () => {
			const orderId = route.params.id;
			if (!orderId) {
				ElMessage.error("订单ID不存在");
				return;
			}
			loading.value = true;
			try {
				const res = await request.get(`/order/detail/${orderId}`);
				orderDetail.value = res.data;
			} catch (error) {
				console.error(error);
				ElMessage.error("加载订单详情失败");
			} finally {
				loading.value = false;
			}
		};
		const goBack = () => {
			router.push("/module/order/list");
		};
		const handleRefund = async () => {
			if (!orderDetail.value) return;
			try {
				await ElMessageBox.confirm("确定要退款吗?退款后将原路返回用户支付金额", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/order/refund/${orderDetail.value.id}`);
				ElMessage.success("退款成功");
				loadOrderDetail();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		onMounted(() => {
			loadOrderDetail();
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_tag = ElTag;
			const _component_el_descriptions = ElDescriptions;
			const _component_el_divider = ElDivider;
			const _component_el_table_column = ElTableColumn;
			const _component_el_image = ElImage;
			const _component_el_table = ElTable;
			const _component_el_empty = ElEmpty;
			const _component_el_card = ElCard;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[1] || (_cache[1] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "订单详情"), createElementVNode("span", { class: "card-desc" }, "查看订单详细信息")], -1)), createVNode(_component_el_button, { onClick: goBack }, {
					default: withCtx(() => [createVNode(_component_el_icon, null, {
						default: withCtx(() => [createVNode(unref(ArrowLeft))]),
						_: 1
					}), _cache[0] || (_cache[0] = createTextVNode("返回 ", -1))]),
					_: 1
				})])]),
				default: withCtx(() => [withDirectives((openBlock(), createElementBlock("div", null, [orderDetail.value ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [
					createCommentVNode(" 订单基本信息 "),
					createVNode(_component_el_descriptions, {
						column: 2,
						border: "",
						class: "order-info-section"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_descriptions_item, { label: "订单号" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(orderDetail.value.order_no), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "订单状态" }, {
								default: withCtx(() => [createVNode(_component_el_tag, {
									type: getStatusType(orderDetail.value.status),
									effect: "dark",
									round: ""
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(getStatusText(orderDetail.value.status)), 1)]),
									_: 1
								}, 8, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "用户姓名" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(orderDetail.value.user_name), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "手机号" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(orderDetail.value.mobile), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, {
								label: "收货地址",
								span: 2
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(orderDetail.value.address), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, {
								label: "订单备注",
								span: 2
							}, {
								default: withCtx(() => [createTextVNode(toDisplayString(orderDetail.value.remark || "-"), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "订单金额" }, {
								default: withCtx(() => [createElementVNode("span", _hoisted_3, "¥" + toDisplayString(orderDetail.value.total_amount.toFixed(2)), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "实付金额" }, {
								default: withCtx(() => [createElementVNode("span", _hoisted_4, "¥" + toDisplayString(orderDetail.value.pay_amount.toFixed(2)), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "支付方式" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(getPayTypeText(orderDetail.value.pay_type)), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "支付时间" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(formatTimestamp(orderDetail.value.pay_time)), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "下单时间" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(formatTimestamp(orderDetail.value.create_time)), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "更新时间" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(formatTimestamp(orderDetail.value.update_time)), 1)]),
								_: 1
							})
						]),
						_: 1
					}),
					createCommentVNode(" 商品信息 "),
					createVNode(_component_el_divider, { "content-position": "left" }, {
						default: withCtx(() => [..._cache[2] || (_cache[2] = [createTextVNode("商品信息", -1)])]),
						_: 1
					}),
					createVNode(_component_el_table, {
						data: orderDetail.value.items,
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
								}, null, 8, ["src"])) : (openBlock(), createElementBlock("span", _hoisted_5, "-"))]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "product_no",
								label: "商品编号",
								width: "120"
							}),
							createVNode(_component_el_table_column, {
								prop: "price",
								label: "单价",
								width: "100",
								align: "right"
							}, {
								default: withCtx(({ row }) => [createElementVNode("span", _hoisted_6, "¥" + toDisplayString(row.price.toFixed(2)), 1)]),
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
								default: withCtx(({ row }) => [createElementVNode("span", _hoisted_7, "¥" + toDisplayString((row.price * row.quantity).toFixed(2)), 1)]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"]),
					createElementVNode("div", _hoisted_8, [_cache[3] || (_cache[3] = createElementVNode("span", null, "商品总额：", -1)), createElementVNode("span", _hoisted_9, "¥" + toDisplayString(orderDetail.value.total_amount.toFixed(2)), 1)]),
					createCommentVNode(" 操作按钮 "),
					orderDetail.value.status === 1 ? (openBlock(), createElementBlock("div", _hoisted_10, [withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "danger",
						onClick: handleRefund
					}, {
						default: withCtx(() => [..._cache[4] || (_cache[4] = [createTextVNode("退款", -1)])]),
						_: 1
					})), [[_directive_permission, "order:refund"]])])) : createCommentVNode("v-if", true)
				], 64)) : (openBlock(), createBlock(_component_el_empty, {
					key: 1,
					description: "订单不存在"
				}))])), [[_directive_loading, loading.value]])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-aeaef743"]]);
export { OrderDetail_default as default };
