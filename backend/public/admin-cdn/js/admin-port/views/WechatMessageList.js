import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { a as ElButton, i as ElCard, n as request, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-FXxytrhA.js";
import { createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, withCtx, withDirectives } from "vue";
import { ElMessage } from "element-plus";
// admin/src/views/modules/wechat/WechatMessageList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
// admin/src/views/modules/wechat/WechatMessageList.vue
var WechatMessageList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatMessageList",
	setup(__props) {
		const tableData = ref([]);
		const replyDialogVisible = ref(false);
		const replyFormRef = ref();
		const currentRow = ref(null);
		const searchForm = reactive({
			keyword: "",
			type: ""
		});
		const pagination = reactive({
			page: 1,
			limit: 10,
			total: 0
		});
		const replyForm = reactive({ content: "" });
		const replyRules = { content: [{
			required: true,
			message: "请输入回复内容",
			trigger: "blur"
		}] };
		const typeMap = {
			text: "文本消息",
			image: "图片消息",
			voice: "语音消息",
			video: "视频消息",
			news: "图文消息",
			event: "事件消息"
		};
		const getTypeName = (type) => typeMap[type] || type;
		const getTypeTagType = (type) => {
			if (type === "text") return "success";
			if (type === "image") return "warning";
			if (type === "event") return "info";
			return "primary";
		};
		const loadData = async () => {
			try {
				const res = await request.get("/wechat/message/list", { params: {
					page: pagination.page,
					limit: pagination.limit,
					keyword: searchForm.keyword,
					type: searchForm.type
				} });
				tableData.value = res.data.list || res.data;
				pagination.total = res.data.total || 0;
			} catch (error) {
				console.error(error);
			}
		};
		const handleReply = (row) => {
			currentRow.value = row;
			replyForm.content = "";
			replyDialogVisible.value = true;
		};
		const handleSendReply = async () => {
			await replyFormRef.value?.validate(async (valid) => {
				if (valid && currentRow.value) try {
					await request.post("/wechat/message/reply", {
						to_username: currentRow.value.from_username,
						content: replyForm.content
					});
					ElMessage.success("回复成功");
					replyDialogVisible.value = false;
				} catch (error) {
					console.error(error);
				}
			});
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[7] || (_cache[7] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "消息管理"), createElementVNode("span", { class: "card-desc" }, "管理微信消息记录")])], -1)])]),
				default: withCtx(() => [
					createVNode(_component_el_form, {
						inline: true,
						model: searchForm,
						class: "search-form"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, { label: "关键词" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: searchForm.keyword,
									"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => searchForm.keyword = $event),
									placeholder: "请输入关键词",
									clearable: ""
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "消息类型" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: searchForm.type,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => searchForm.type = $event),
									placeholder: "请选择类型",
									clearable: ""
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "文本消息",
											value: "text"
										}),
										createVNode(_component_el_option, {
											label: "图片消息",
											value: "image"
										}),
										createVNode(_component_el_option, {
											label: "语音消息",
											value: "voice"
										}),
										createVNode(_component_el_option, {
											label: "视频消息",
											value: "video"
										}),
										createVNode(_component_el_option, {
											label: "图文消息",
											value: "news"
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
									default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("搜索", -1)])]),
									_: 1
								})]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"]),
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
								prop: "from_username",
								label: "发送者",
								width: "150"
							}),
							createVNode(_component_el_table_column, {
								prop: "type",
								label: "消息类型",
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
								prop: "content",
								label: "消息内容",
								"min-width": "300",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "create_time",
								label: "发送时间",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								label: "操作",
								width: "120",
								align: "center",
								fixed: "right"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_button, {
									type: "primary",
									size: "small",
									link: "",
									onClick: ($event) => handleReply(row)
								}, {
									default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("回复", -1)])]),
									_: 1
								}, 8, ["onClick"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"]),
					createVNode(_component_el_pagination, {
						"current-page": pagination.page,
						"onUpdate:currentPage": _cache[2] || (_cache[2] = ($event) => pagination.page = $event),
						"page-size": pagination.limit,
						"onUpdate:pageSize": _cache[3] || (_cache[3] = ($event) => pagination.limit = $event),
						total: pagination.total,
						"page-sizes": [
							10,
							20,
							50,
							100
						],
						layout: "total, sizes, prev, pager, next, jumper",
						onSizeChange: loadData,
						onCurrentChange: loadData
					}, null, 8, [
						"current-page",
						"page-size",
						"total"
					])
				]),
				_: 1
			}), createVNode(_component_el_dialog, {
				modelValue: replyDialogVisible.value,
				"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => replyDialogVisible.value = $event),
				title: "回复消息",
				width: "500px",
				"destroy-on-close": ""
			}, {
				footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[5] || (_cache[5] = ($event) => replyDialogVisible.value = false) }, {
					default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("取消", -1)])]),
					_: 1
				}), withDirectives((openBlock(), createBlock(_component_el_button, {
					type: "primary",
					onClick: handleSendReply
				}, {
					default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("发送", -1)])]),
					_: 1
				})), [[_directive_permission, "wechat-message:reply"]])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: replyForm,
					rules: replyRules,
					ref_key: "replyFormRef",
					ref: replyFormRef,
					"label-width": "80px"
				}, {
					default: withCtx(() => [createVNode(_component_el_form_item, {
						label: "回复内容",
						prop: "content"
					}, {
						default: withCtx(() => [createVNode(_component_el_input, {
							modelValue: replyForm.content,
							"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => replyForm.content = $event),
							type: "textarea",
							rows: 4,
							placeholder: "请输入回复内容"
						}, null, 8, ["modelValue"])]),
						_: 1
					})]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}, 8, ["modelValue"])]);
		};
	}
}), [["__scopeId", "data-v-b58c2dd7"]]);
export { WechatMessageList_default as default };
