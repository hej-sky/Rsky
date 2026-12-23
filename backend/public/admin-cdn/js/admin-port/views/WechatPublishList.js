import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { n as ElDescriptionsItem, t as ElDescriptions } from "../chunks/css-Bd-VXzC9.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { a as ElButton, i as ElCard, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import "../chunks/css-FXxytrhA.js";
import { createBlock, createCommentVNode, createElementBlock, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, resolveDirective, toDisplayString, withCtx, withDirectives } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as wechatApi } from "../chunks/wechat-BtXDzntT.js";
import { t as useWechatConfig } from "../chunks/useWechatConfig-CGkjFYTD.js";
// admin/src/views/modules/wechat/WechatPublishList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "wechat-publish-container" };
// admin/src/views/modules/wechat/WechatPublishList.vue
var WechatPublishList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "WechatPublishList",
	setup(__props) {
		/**
		* 微信发布管理页面
		*/
		const { requireWechatApi } = useWechatConfig();
		const tableData = ref([]);
		const loading = ref(false);
		const currentPage = ref(1);
		const total = ref(0);
		const queryForm = reactive({
			offset: 0,
			count: 10
		});
		const publishVisible = ref(false);
		const publishForm = reactive({
			draft_id: void 0,
			media_id: ""
		});
		const formRef = ref();
		const rules = { draft_id: [{
			required: true,
			message: "请输入草稿ID",
			trigger: "blur"
		}] };
		const statusVisible = ref(false);
		const statusData = ref({});
		/** 加载发布列表 */
		const loadData = async () => {
			requireWechatApi(async () => {
				loading.value = true;
				try {
					queryForm.offset = (currentPage.value - 1) * queryForm.count;
					const res = await wechatApi.publish.list(queryForm);
					tableData.value = res.data?.list || [];
					total.value = res.data?.total || 0;
				} catch (error) {
					ElMessage.error(error.message || "加载失败");
				} finally {
					loading.value = false;
				}
			});
		};
		/** 分页切换 */
		const handlePageChange = (page) => {
			currentPage.value = page;
			loadData();
		};
		/** 发布草稿 */
		const handlePublish = () => {
			publishForm.draft_id = void 0;
			publishForm.media_id = "";
			publishVisible.value = true;
		};
		/** 提交发布 */
		const submitPublish = async () => {
			if (!formRef.value) return;
			await formRef.value.validate(async (valid) => {
				if (!valid) return;
				requireWechatApi(async () => {
					try {
						const data = {};
						if (publishForm.draft_id) data.draft_id = publishForm.draft_id;
						if (publishForm.media_id) data.media_id = publishForm.media_id;
						await wechatApi.publish.publish(data);
						ElMessage.success("发布成功");
						publishVisible.value = false;
						loadData();
					} catch (error) {
						ElMessage.error(error.message || "发布失败");
					}
				});
			});
		};
		/** 查看状态 */
		const handleViewStatus = async (row) => {
			requireWechatApi(async () => {
				try {
					const res = await wechatApi.publish.getStatus({ publish_id: row.id });
					statusData.value = res.data || {};
					statusVisible.value = true;
				} catch (error) {
					ElMessage.error(error.message || "查询失败");
				}
			});
		};
		/** 删除已发布 */
		const handleDelete = async (row) => {
			if (!row.article_id) {
				ElMessage.warning("该记录缺少 article_id，无法删除");
				return;
			}
			requireWechatApi(async () => {
				try {
					await ElMessageBox.confirm("确定要删除这篇已发布文章吗？", "提示", { type: "warning" });
					await wechatApi.publish.delete({ article_id: row.article_id });
					ElMessage.success("删除成功");
					loadData();
				} catch (error) {
					if (error !== "cancel") ElMessage.error(error.message || "删除失败");
				}
			});
		};
		/** 获取状态类型 */
		const getStatusType = (status) => {
			return {
				0: "info",
				1: "success",
				2: "danger"
			}[status] || "info";
		};
		/** 获取状态文本 */
		const getStatusText = (status) => {
			return {
				0: "待发布",
				1: "已发布",
				2: "发布失败"
			}[status] || "未知";
		};
		onMounted(() => {
			loadData();
		});
		return (_ctx, _cache) => {
			const _component_el_button = ElButton;
			const _component_el_card = ElCard;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_input_number = ElInputNumber;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_form = ElForm;
			const _component_el_dialog = ElDialog;
			const _component_el_descriptions_item = ElDescriptionsItem;
			const _component_el_descriptions = ElDescriptions;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createCommentVNode(" 顶部操作栏 "),
				createVNode(_component_el_card, { class: "mb-4" }, {
					default: withCtx(() => [createVNode(_component_el_button, {
						type: "primary",
						onClick: handlePublish
					}, {
						default: withCtx(() => [..._cache[6] || (_cache[6] = [createTextVNode("发布草稿", -1)])]),
						_: 1
					}), createVNode(_component_el_button, { onClick: loadData }, {
						default: withCtx(() => [..._cache[7] || (_cache[7] = [createTextVNode("刷新列表", -1)])]),
						_: 1
					})]),
					_: 1
				}),
				createCommentVNode(" 发布记录表格 "),
				createVNode(_component_el_card, null, {
					default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
						data: tableData.value,
						stripe: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_table_column, {
								prop: "id",
								label: "ID",
								width: "80"
							}),
							createVNode(_component_el_table_column, {
								prop: "title",
								label: "标题",
								"min-width": "150",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "draft_id",
								label: "草稿ID",
								width: "100"
							}),
							createVNode(_component_el_table_column, {
								prop: "article_id",
								label: "文章ID",
								width: "120",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "media_id",
								label: "素材ID",
								width: "120",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								label: "状态",
								width: "100"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, { type: getStatusType(row.status) }, {
									default: withCtx(() => [createTextVNode(toDisplayString(getStatusText(row.status)), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "publish_time",
								label: "发布时间",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								prop: "create_time",
								label: "创建时间",
								width: "180"
							}),
							createVNode(_component_el_table_column, {
								label: "操作",
								width: "180",
								fixed: "right"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_button, {
									link: "",
									type: "primary",
									onClick: ($event) => handleViewStatus(row)
								}, {
									default: withCtx(() => [..._cache[8] || (_cache[8] = [createTextVNode("查看状态", -1)])]),
									_: 1
								}, 8, ["onClick"]), row.article_id ? withDirectives((openBlock(), createBlock(_component_el_button, {
									key: 0,
									link: "",
									type: "danger",
									onClick: ($event) => handleDelete(row)
								}, {
									default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("删除", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "wechat-publish:delete"]]) : createCommentVNode("v-if", true)]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, loading.value]]), createVNode(_component_el_pagination, {
						"current-page": currentPage.value,
						"onUpdate:currentPage": _cache[0] || (_cache[0] = ($event) => currentPage.value = $event),
						"page-size": queryForm.count,
						total: total.value,
						layout: "total, prev, pager, next, jumper",
						onCurrentChange: handlePageChange,
						class: "mt-4",
						background: ""
					}, null, 8, [
						"current-page",
						"page-size",
						"total"
					])]),
					_: 1
				}),
				createCommentVNode(" 发布草稿对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: publishVisible.value,
					"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => publishVisible.value = $event),
					title: "发布草稿",
					width: "500px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[3] || (_cache[3] = ($event) => publishVisible.value = false) }, {
						default: withCtx(() => [..._cache[10] || (_cache[10] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: submitPublish
					}, {
						default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("确认发布", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: publishForm,
						rules,
						ref_key: "formRef",
						ref: formRef,
						"label-width": "100px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, {
							label: "草稿ID",
							prop: "draft_id"
						}, {
							default: withCtx(() => [createVNode(_component_el_input_number, {
								modelValue: publishForm.draft_id,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => publishForm.draft_id = $event),
								min: 1,
								placeholder: "请输入草稿ID"
							}, null, 8, ["modelValue"])]),
							_: 1
						}), createVNode(_component_el_form_item, { label: "或MediaID" }, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: publishForm.media_id,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => publishForm.media_id = $event),
								placeholder: "或直接输入微信media_id"
							}, null, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 查看状态对话框 "),
				createVNode(_component_el_dialog, {
					modelValue: statusVisible.value,
					"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => statusVisible.value = $event),
					title: "发布状态",
					width: "500px"
				}, {
					default: withCtx(() => [createVNode(_component_el_descriptions, {
						column: 1,
						border: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_descriptions_item, { label: "文章ID" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(statusData.value.article_id), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "发布状态" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(statusData.value.status), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "发布时间" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(statusData.value.publish_time), 1)]),
								_: 1
							}),
							createVNode(_component_el_descriptions_item, { label: "详细信息" }, {
								default: withCtx(() => [createTextVNode(toDisplayString(statusData.value.detail), 1)]),
								_: 1
							})
						]),
						_: 1
					})]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-691364fd"]]);
export { WechatPublishList_default as default };
