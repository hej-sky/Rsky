import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as vLoading } from "../chunks/css-BMKFaTWP.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { n as ElTableColumn, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { C as withInstall, F as useLocale, L as addUnit, P as useNamespace, S as iconPropType, _ as ElIcon, a as ElButton, i as ElCard, mt as buildProps, n as request, t as _plugin_vue_export_helper_default, u as buttonTypes } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as useTooltipTriggerProps, r as useTooltipContentProps, t as ElTooltip } from "../chunks/tooltip-Cv38GJ6g.js";
import { QuestionFilled } from "@element-plus/icons-vue";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, mergeProps, nextTick, normalizeClass, normalizeStyle, onMounted, openBlock, reactive, ref, renderList, renderSlot, resolveDirective, resolveDynamicComponent, toDisplayString, unref, withCtx, withDirectives } from "vue";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import { n as ElTabs, t as ElTabPane } from "../chunks/css-B0Y9WAMJ.js";
import "../chunks/css-Bita4Nas.js";
import "../chunks/css-FXxytrhA.js";
import { ElMessage } from "element-plus";
// admin/node_modules/element-plus/es/components/popconfirm/src/popconfirm.mjs
/**
* @deprecated Removed after 3.0.0, Use `PopconfirmProps` instead.
*/
var popconfirmProps = buildProps({
	/**
	* @description Title
	*/
	title: String,
	/**
	* @description Confirm button text
	*/
	confirmButtonText: String,
	/**
	* @description Cancel button text
	*/
	cancelButtonText: String,
	/**
	* @description Confirm button type
	*/
	confirmButtonType: {
		type: String,
		values: buttonTypes,
		default: "primary"
	},
	/**
	* @description Cancel button type
	*/
	cancelButtonType: {
		type: String,
		values: buttonTypes,
		default: "text"
	},
	/**
	* @description Icon Component
	*/
	icon: {
		type: iconPropType,
		default: () => QuestionFilled
	},
	/**
	* @description Icon color
	*/
	iconColor: {
		type: String,
		default: "#f90"
	},
	/**
	* @description is hide Icon
	*/
	hideIcon: Boolean,
	/**
	* @description delay of disappear, in millisecond
	*/
	hideAfter: {
		type: Number,
		default: 200
	},
	/**
	* @description Tooltip theme, built-in theme: `dark` / `light`
	*/
	effect: {
		...useTooltipContentProps.effect,
		default: "light"
	},
	/**
	* @description whether popconfirm is teleported to the body
	*/
	teleported: useTooltipContentProps.teleported,
	/**
	* @description when popconfirm inactive and `persistent` is `false` , popconfirm will be destroyed
	*/
	persistent: useTooltipContentProps.persistent,
	/**
	* @description popconfirm width, min width 150px
	*/
	width: {
		type: [String, Number],
		default: 150
	},
	virtualTriggering: useTooltipTriggerProps.virtualTriggering,
	virtualRef: useTooltipTriggerProps.virtualRef
});
// admin/node_modules/element-plus/es/components/popconfirm/index.mjs
var ElPopconfirm = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElPopconfirm",
	__name: "popconfirm",
	props: popconfirmProps,
	emits: {
		/**
		* @description triggers when click confirm button
		*/
		confirm: (e) => e instanceof MouseEvent,
		/**
		* @description triggers when click cancel button
		*/
		cancel: (e) => e instanceof MouseEvent
	},
	setup(__props, { expose: __expose, emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const { t } = useLocale();
		const ns = useNamespace("popconfirm");
		const tooltipRef = ref();
		const rootRef = ref();
		const popperRef = computed(() => {
			return unref(tooltipRef)?.popperRef;
		});
		const showPopper = () => {
			rootRef.value?.focus?.();
		};
		const hidePopper = () => {
			tooltipRef.value?.onClose?.();
		};
		const style = computed(() => {
			return { width: addUnit(props.width) };
		});
		const confirm = (e) => {
			emit("confirm", e);
			hidePopper();
		};
		const cancel = (e) => {
			emit("cancel", e);
			hidePopper();
		};
		const finalConfirmButtonText = computed(() => props.confirmButtonText || t("el.popconfirm.confirmButtonText"));
		const finalCancelButtonText = computed(() => props.cancelButtonText || t("el.popconfirm.cancelButtonText"));
		__expose({
			popperRef,
			hide: hidePopper
		});
		return (_ctx, _cache) => {
			return openBlock(), createBlock(unref(ElTooltip), mergeProps({
				ref_key: "tooltipRef",
				ref: tooltipRef,
				trigger: "click",
				effect: __props.effect
			}, _ctx.$attrs, {
				"virtual-triggering": __props.virtualTriggering,
				"virtual-ref": __props.virtualRef,
				"popper-class": `${unref(ns).namespace.value}-popover`,
				"popper-style": style.value,
				teleported: __props.teleported,
				"fallback-placements": [
					"bottom",
					"top",
					"right",
					"left"
				],
				"hide-after": __props.hideAfter,
				persistent: __props.persistent,
				loop: "",
				onShow: showPopper
			}), {
				content: withCtx(() => [createElementVNode("div", {
					ref_key: "rootRef",
					ref: rootRef,
					tabindex: "-1",
					class: normalizeClass(unref(ns).b())
				}, [createElementVNode("div", { class: normalizeClass(unref(ns).e("main")) }, [!__props.hideIcon && __props.icon ? (openBlock(), createBlock(unref(ElIcon), {
					key: 0,
					class: normalizeClass(unref(ns).e("icon")),
					style: normalizeStyle({ color: __props.iconColor })
				}, {
					default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(__props.icon)))]),
					_: 1
				}, 8, ["class", "style"])) : createCommentVNode("v-if", true), createTextVNode(" " + toDisplayString(__props.title), 1)], 2), createElementVNode("div", { class: normalizeClass(unref(ns).e("action")) }, [renderSlot(_ctx.$slots, "actions", {
					confirm,
					cancel
				}, () => [createVNode(unref(ElButton), {
					size: "small",
					type: __props.cancelButtonType === "text" ? "" : __props.cancelButtonType,
					text: __props.cancelButtonType === "text",
					onClick: cancel
				}, {
					default: withCtx(() => [createTextVNode(toDisplayString(finalCancelButtonText.value), 1)]),
					_: 1
				}, 8, ["type", "text"]), createVNode(unref(ElButton), {
					size: "small",
					type: __props.confirmButtonType === "text" ? "" : __props.confirmButtonType,
					text: __props.confirmButtonType === "text",
					onClick: confirm
				}, {
					default: withCtx(() => [createTextVNode(toDisplayString(finalConfirmButtonText.value), 1)]),
					_: 1
				}, 8, ["type", "text"])])], 2)], 2)]),
				default: withCtx(() => [_ctx.$slots.reference ? renderSlot(_ctx.$slots, "reference", { key: 0 }) : createCommentVNode("v-if", true)]),
				_: 3
			}, 16, [
				"effect",
				"virtual-triggering",
				"virtual-ref",
				"popper-class",
				"popper-style",
				"teleported",
				"hide-after",
				"persistent"
			]);
		};
	}
}));
// admin/src/views/modules/wechat/AutoReplyList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { style: {
	"display": "flex",
	"justify-content": "space-between",
	"align-items": "center"
} };
var _hoisted_2 = { style: { "font-weight": "600" } };
var _hoisted_3 = { style: { "width": "100%" } };
var _hoisted_4 = {
	key: 0,
	style: {
		"margin-top": "12px",
		"display": "flex",
		"align-items": "center",
		"gap": "8px"
	}
};
var _hoisted_5 = { style: { "font-size": "13px" } };
var _hoisted_6 = {
	key: 1,
	style: {
		"border": "1px solid var(--el-border-color)",
		"border-radius": "6px",
		"padding": "16px",
		"margin-bottom": "16px"
	}
};
var _hoisted_7 = { style: {
	"display": "flex",
	"justify-content": "space-between",
	"align-items": "center",
	"margin-bottom": "12px"
} };
var _hoisted_8 = { style: {
	"display": "flex",
	"justify-content": "space-between",
	"margin-bottom": "8px"
} };
var _hoisted_9 = { style: {
	"font-size": "13px",
	"color": "var(--el-text-color-secondary)"
} };
var _hoisted_10 = { style: { "min-height": "200px" } };
var _hoisted_11 = {
	key: 0,
	style: {
		"text-align": "center",
		"padding": "40px",
		"color": "var(--el-text-color-secondary)"
	}
};
var _hoisted_12 = { style: {
	"display": "grid",
	"grid-template-columns": "repeat(auto-fill, minmax(120px, 1fr))",
	"gap": "12px"
} };
var _hoisted_13 = ["onClick"];
var _hoisted_14 = { style: {
	"padding": "6px",
	"font-size": "12px",
	"text-align": "center",
	"white-space": "nowrap",
	"overflow": "hidden",
	"text-overflow": "ellipsis"
} };
// admin/src/views/modules/wechat/AutoReplyList.vue
var AutoReplyList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "AutoReplyList",
	setup(__props) {
		const activeTab = ref("subscribe");
		const tableData = ref([]);
		const total = ref(0);
		const loading = ref(false);
		const dialogVisible = ref(false);
		const dialogTitle = ref("");
		const formRef = ref();
		const submitLoading = ref(false);
		const searchForm = reactive({
			keyword: "",
			reply_type: "",
			page: 1,
			limit: 10
		});
		const form = reactive({
			id: 0,
			keyword: "",
			reply_type: "text",
			reply_content: "",
			media_id: "",
			link_type: "",
			link_id: 0,
			match_type: 0,
			status: 1
		});
		const rules = {
			keyword: [{
				required: true,
				message: "请输入关键词",
				trigger: "blur"
			}],
			reply_type: [{
				required: true,
				message: "请选择回复类型",
				trigger: "change"
			}],
			reply_content: [{
				required: true,
				message: "请输入回复内容",
				trigger: "blur"
			}],
			link_id: [{
				required: true,
				message: "请选择关联内容",
				trigger: "change"
			}],
			media_id: [{
				required: true,
				message: "请选择或上传图片",
				trigger: "change"
			}]
		};
		const isSpecialReply = computed(() => form.keyword === "subscribe" || form.keyword === "default");
		const tabTitle = computed(() => {
			return {
				subscribe: "关注回复",
				default: "默认回复",
				keyword: "关键词回复"
			}[activeTab.value] || "自动回复";
		});
		const linkOptions = ref([]);
		const linkLoading = ref(false);
		const materialDialogVisible = ref(false);
		const materialList = ref([]);
		const materialListLoading = ref(false);
		const uploading = ref(false);
		const fileInput = ref();
		const selectedMaterial = ref(null);
		const customNewsItems = ref([]);
		const linkLabel = computed(() => {
			return {
				content: "选择内容",
				page: "选择单页",
				nav: "选择导航"
			}[form.link_type] || "选择";
		});
		const handleTabChange = () => {
			searchForm.page = 1;
			searchForm.keyword = "";
			searchForm.reply_type = "";
			fetchData();
		};
		const fetchData = async () => {
			loading.value = true;
			try {
				const params = { ...searchForm };
				if (activeTab.value === "subscribe") params.keyword = "subscribe";
				else if (activeTab.value === "default") params.keyword = "default";
				const res = await request.get("/wechatautoreply/list", { params });
				if (res.code === 200) {
					tableData.value = res.data.list || [];
					total.value = res.data.total || 0;
				}
			} catch (error) {
				ElMessage.error("获取数据失败");
			} finally {
				loading.value = false;
			}
		};
		const handleSearch = () => {
			searchForm.page = 1;
			fetchData();
		};
		const handleReset = () => {
			searchForm.keyword = "";
			searchForm.reply_type = "";
			searchForm.page = 1;
			fetchData();
		};
		const handleSizeChange = () => {
			searchForm.page = 1;
			fetchData();
		};
		const resetForm = () => {
			form.id = 0;
			form.keyword = "";
			form.reply_type = "text";
			form.reply_content = "";
			form.media_id = "";
			form.link_type = "";
			form.link_id = 0;
			form.match_type = 0;
			form.status = 1;
			customNewsItems.value = [];
			selectedMaterial.value = null;
			nextTick(() => formRef.value?.clearValidate());
		};
		const handleAdd = () => {
			resetForm();
			if (activeTab.value === "subscribe") form.keyword = "subscribe";
			else if (activeTab.value === "default") form.keyword = "default";
			dialogTitle.value = "添加自动回复";
			dialogVisible.value = true;
		};
		const handleEdit = (row) => {
			resetForm();
			Object.assign(form, {
				id: row.id,
				keyword: row.keyword,
				reply_type: row.reply_type,
				reply_content: row.reply_content,
				media_id: row.media_id || "",
				link_type: row.link_type || "",
				link_id: row.link_id || 0,
				match_type: row.match_type,
				status: row.status
			});
			if (row.reply_type === "news" && !row.link_type && row.reply_content) try {
				const parsed = JSON.parse(row.reply_content);
				if (Array.isArray(parsed)) customNewsItems.value = parsed.map((item) => ({
					title: item.title || "",
					description: item.description || "",
					thumb: item.thumb || "",
					url: item.url || ""
				}));
				else if (parsed.title) customNewsItems.value = [{
					title: parsed.title || "",
					description: parsed.description || "",
					thumb: parsed.thumb || "",
					url: parsed.url || ""
				}];
			} catch {}
			if (row.media_id && row.reply_type === "image") loadMaterialInfo(row.media_id);
			dialogTitle.value = "编辑自动回复";
			dialogVisible.value = true;
		};
		const loadMaterialInfo = async (mediaId) => {
			try {
				const res = await request.get("/wechat/material/getMaterialList", { params: { type: "image" } });
				if (res.code === 200) selectedMaterial.value = res.data?.find((m) => m.media_id === mediaId) || null;
			} catch {}
		};
		const handleDelete = async (id) => {
			try {
				const res = await request.post(`/wechatautoreply/delete/${id}`);
				if (res.code === 200) {
					ElMessage.success("删除成功");
					fetchData();
				} else ElMessage.error(res.message || "删除失败");
			} catch (error) {
				ElMessage.error("删除失败");
			}
		};
		const onReplyTypeChange = () => {
			form.reply_content = "";
			form.media_id = "";
			form.link_type = "";
			form.link_id = 0;
			customNewsItems.value = [];
			selectedMaterial.value = null;
		};
		const onLinkTypeChange = () => {
			form.link_id = 0;
			linkOptions.value = [];
			if (form.link_type) loadLinkOptions();
		};
		const onLinkSelectVisibleChange = async (visible) => {
			if (visible && form.link_type && linkOptions.value.length === 0) await loadLinkOptions();
		};
		const loadLinkOptions = async () => {
			if (!form.link_type) return;
			linkLoading.value = true;
			try {
				let apiUrl = "";
				switch (form.link_type) {
					case "content":
						apiUrl = "/content/content/list";
						break;
					case "page":
						apiUrl = "/page/page/list";
						break;
					case "nav": apiUrl = "/nav/list";
				}
				const res = await request.get(apiUrl, { params: {
					page: 1,
					limit: 100
				} });
				if (res.code === 200) {
					const data = res.data.list || res.data || [];
					linkOptions.value = data.map((item) => {
						if (form.link_type === "nav") return {
							id: item.id,
							title: item.name
						};
						return {
							id: item.id,
							title: item.title
						};
					});
				}
			} catch (error) {
				ElMessage.error("加载选项失败");
			} finally {
				linkLoading.value = false;
			}
		};
		const showMaterialDialog = async () => {
			materialDialogVisible.value = true;
			await loadMaterials();
		};
		const loadMaterials = async () => {
			materialListLoading.value = true;
			try {
				const res = await request.get("/wechat/material/getMaterialList", { params: { type: "image" } });
				if (res.code === 200) materialList.value = res.data || [];
			} catch {
				ElMessage.error("加载素材失败");
			} finally {
				materialListLoading.value = false;
			}
		};
		const selectMaterial = (item) => {
			form.media_id = item.media_id;
			selectedMaterial.value = item;
			materialDialogVisible.value = false;
		};
		const clearMaterial = () => {
			form.media_id = "";
			selectedMaterial.value = null;
		};
		const triggerUpload = () => {
			fileInput.value?.click();
		};
		const handleFileUpload = async (event) => {
			const input = event.target;
			const file = input.files?.[0];
			if (!file) return;
			if (![
				"image/jpeg",
				"image/png",
				"image/gif",
				"image/bmp"
			].includes(file.type)) {
				ElMessage.error("仅支持 JPG/PNG/GIF/BMP 格式");
				return;
			}
			if (file.size > 0xa00000) {
				ElMessage.error("文件大小不能超过 10MB");
				return;
			}
			uploading.value = true;
			try {
				const formData = new FormData();
				formData.append("file", file);
				const res = await request.post("/wechat/material/upload", formData, { headers: { "Content-Type": "multipart/form-data" } });
				if (res.code === 200) {
					ElMessage.success("上传成功");
					form.media_id = res.data.media_id;
					selectedMaterial.value = {
						title: file.name,
						url: res.data.url,
						thumb_url: res.data.url,
						media_id: res.data.media_id
					};
				} else ElMessage.error(res.message || "上传失败");
			} catch {
				ElMessage.error("上传失败");
			} finally {
				uploading.value = false;
				input.value = "";
			}
		};
		const addCustomNewsItem = () => {
			customNewsItems.value.push({
				title: "",
				description: "",
				thumb: "",
				url: ""
			});
		};
		const removeCustomNewsItem = (index) => {
			customNewsItems.value.splice(index, 1);
		};
		const handleSubmit = async () => {
			if (!formRef.value) return;
			if (form.reply_type === "image" && !form.media_id) {
				ElMessage.warning("请选择或上传图片");
				return;
			}
			if (form.reply_type === "news") {
				if (!form.link_type && customNewsItems.value.length === 0) {
					ElMessage.warning("请添加自定义图文或选择关联内容");
					return;
				}
			}
			await formRef.value.validate(async (valid) => {
				if (!valid) return;
				if (form.reply_type === "news" && !form.link_type) form.reply_content = JSON.stringify(customNewsItems.value.filter((item) => item.title));
				if (form.reply_type === "image") form.reply_content = "";
				submitLoading.value = true;
				try {
					const api = form.id ? `/wechatautoreply/edit/${form.id}` : "/wechatautoreply/add";
					const res = await request.post(api, form);
					if (res.code === 200) {
						ElMessage.success(form.id ? "编辑成功" : "添加成功");
						dialogVisible.value = false;
						fetchData();
					} else ElMessage.error(res.message || "保存失败");
				} catch (error) {
					ElMessage.error("保存失败");
				} finally {
					submitLoading.value = false;
				}
			});
		};
		onMounted(() => {
			fetchData();
		});
		return (_ctx, _cache) => {
			const _component_el_tab_pane = ElTabPane;
			const _component_el_tabs = ElTabs;
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_card = ElCard;
			const _component_el_table_column = ElTableColumn;
			const _component_el_tag = ElTag;
			const _component_el_popconfirm = ElPopconfirm;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_image = ElImage;
			const _component_el_switch = ElSwitch;
			const _component_el_dialog = ElDialog;
			const _directive_permission = resolveDirective("permission");
			const _directive_loading = vLoading;
			return openBlock(), createElementBlock("div", null, [
				createCommentVNode(" Tab 切换 + 搜索区 "),
				createVNode(_component_el_card, { class: "search-card" }, {
					default: withCtx(() => [createVNode(_component_el_tabs, {
						modelValue: activeTab.value,
						"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => activeTab.value = $event),
						onTabChange: handleTabChange,
						style: { "margin-bottom": "16px" }
					}, {
						default: withCtx(() => [
							createVNode(_component_el_tab_pane, {
								label: "关注回复",
								name: "subscribe"
							}),
							createVNode(_component_el_tab_pane, {
								label: "默认回复",
								name: "default"
							}),
							createVNode(_component_el_tab_pane, {
								label: "关键词回复",
								name: "keyword"
							})
						]),
						_: 1
					}, 8, ["modelValue"]), activeTab.value === "keyword" ? (openBlock(), createBlock(_component_el_form, {
						key: 0,
						model: searchForm,
						inline: ""
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, { label: "关键词" }, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: searchForm.keyword,
									"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => searchForm.keyword = $event),
									placeholder: "输入关键词搜索",
									clearable: "",
									style: { "width": "180px" }
								}, null, 8, ["modelValue"])]),
								_: 1
							}),
							createVNode(_component_el_form_item, { label: "类型" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: searchForm.reply_type,
									"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => searchForm.reply_type = $event),
									placeholder: "回复类型",
									clearable: "",
									style: { "width": "120px" }
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "文本",
											value: "text"
										}),
										createVNode(_component_el_option, {
											label: "图片",
											value: "image"
										}),
										createVNode(_component_el_option, {
											label: "图文",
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
									onClick: handleSearch
								}, {
									default: withCtx(() => [..._cache[16] || (_cache[16] = [createTextVNode("搜索", -1)])]),
									_: 1
								}), createVNode(_component_el_button, { onClick: handleReset }, {
									default: withCtx(() => [..._cache[17] || (_cache[17] = [createTextVNode("重置", -1)])]),
									_: 1
								})]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["model"])) : createCommentVNode("v-if", true)]),
					_: 1
				}),
				createCommentVNode(" 表格区 "),
				createVNode(_component_el_card, { class: "table-card" }, {
					header: withCtx(() => [createElementVNode("div", _hoisted_1, [createElementVNode("span", _hoisted_2, toDisplayString(tabTitle.value), 1), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						size: "small",
						onClick: handleAdd
					}, {
						default: withCtx(() => [..._cache[18] || (_cache[18] = [createTextVNode("添加", -1)])]),
						_: 1
					})), [[_directive_permission, "wechat-autoreply:add"]])])]),
					default: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_table, {
						data: tableData.value,
						border: "",
						style: { "width": "100%" }
					}, {
						default: withCtx(() => [
							createVNode(_component_el_table_column, {
								prop: "keyword",
								label: "关键词",
								"min-width": "140"
							}, {
								default: withCtx(({ row }) => [createElementVNode("span", null, toDisplayString(row.keyword === "subscribe" ? "关注回复" : row.keyword === "default" ? "默认回复" : row.keyword), 1)]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								prop: "reply_type_text",
								label: "回复类型",
								width: "80"
							}),
							createVNode(_component_el_table_column, {
								prop: "reply_content",
								label: "回复内容",
								"min-width": "200",
								"show-overflow-tooltip": ""
							}),
							createVNode(_component_el_table_column, {
								prop: "status",
								label: "状态",
								width: "70"
							}, {
								default: withCtx(({ row }) => [createVNode(_component_el_tag, {
									type: row.status == 1 ? "success" : "danger",
									size: "small"
								}, {
									default: withCtx(() => [createTextVNode(toDisplayString(row.status == 1 ? "启用" : "禁用"), 1)]),
									_: 2
								}, 1032, ["type"])]),
								_: 1
							}),
							createVNode(_component_el_table_column, {
								label: "操作",
								width: "160",
								fixed: "right"
							}, {
								default: withCtx(({ row }) => [withDirectives((openBlock(), createBlock(_component_el_button, {
									type: "primary",
									size: "small",
									onClick: ($event) => handleEdit(row)
								}, {
									default: withCtx(() => [..._cache[19] || (_cache[19] = [createTextVNode("编辑", -1)])]),
									_: 1
								}, 8, ["onClick"])), [[_directive_permission, "wechat-autoreply:edit"]]), createVNode(_component_el_popconfirm, {
									title: "确定要删除吗？",
									onConfirm: ($event) => handleDelete(row.id)
								}, {
									reference: withCtx(() => [withDirectives((openBlock(), createBlock(_component_el_button, {
										type: "danger",
										size: "small"
									}, {
										default: withCtx(() => [..._cache[20] || (_cache[20] = [createTextVNode("删除", -1)])]),
										_: 1
									})), [[_directive_permission, "wechat-autoreply:delete"]])]),
									_: 1
								}, 8, ["onConfirm"])]),
								_: 1
							})
						]),
						_: 1
					}, 8, ["data"])), [[_directive_loading, loading.value]]), createVNode(_component_el_pagination, {
						style: {
							"margin-top": "16px",
							"text-align": "right"
						},
						"current-page": searchForm.page,
						"onUpdate:currentPage": _cache[3] || (_cache[3] = ($event) => searchForm.page = $event),
						"page-size": searchForm.limit,
						"onUpdate:pageSize": _cache[4] || (_cache[4] = ($event) => searchForm.limit = $event),
						"page-sizes": [
							10,
							20,
							50,
							100
						],
						layout: "total, sizes, prev, pager, next",
						total: total.value,
						onCurrentChange: fetchData,
						onSizeChange: handleSizeChange
					}, null, 8, [
						"current-page",
						"page-size",
						"total"
					])]),
					_: 1
				}),
				createCommentVNode(" 表单弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "680px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[12] || (_cache[12] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[32] || (_cache[32] = [createTextVNode("取消", -1)])]),
						_: 1
					}), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleSubmit,
						loading: submitLoading.value
					}, {
						default: withCtx(() => [..._cache[33] || (_cache[33] = [createTextVNode("保存", -1)])]),
						_: 1
					}, 8, ["loading"])), [[_directive_permission, "wechat-autoreply:edit"]])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						ref_key: "formRef",
						ref: formRef,
						model: form,
						rules,
						"label-width": "100px",
						"label-position": "right"
					}, {
						default: withCtx(() => [
							createCommentVNode(" 关键词 "),
							createVNode(_component_el_form_item, {
								label: "关键词",
								prop: "keyword"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.keyword,
									"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => form.keyword = $event),
									disabled: isSpecialReply.value,
									placeholder: "输入关键词，如：hello"
								}, null, 8, ["modelValue", "disabled"])]),
								_: 1
							}),
							createCommentVNode(" 回复类型 "),
							createVNode(_component_el_form_item, {
								label: "回复类型",
								prop: "reply_type"
							}, {
								default: withCtx(() => [createVNode(_component_el_radio_group, {
									modelValue: form.reply_type,
									"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => form.reply_type = $event),
									onChange: onReplyTypeChange
								}, {
									default: withCtx(() => [
										createVNode(_component_el_radio, { value: "text" }, {
											default: withCtx(() => [..._cache[21] || (_cache[21] = [createTextVNode("文本", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: "image" }, {
											default: withCtx(() => [..._cache[22] || (_cache[22] = [createTextVNode("图片", -1)])]),
											_: 1
										}),
										createVNode(_component_el_radio, { value: "news" }, {
											default: withCtx(() => [..._cache[23] || (_cache[23] = [createTextVNode("图文", -1)])]),
											_: 1
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							createCommentVNode(" 文本回复内容 "),
							form.reply_type === "text" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 0,
								label: "回复内容",
								prop: "reply_content"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: form.reply_content,
									"onUpdate:modelValue": _cache[7] || (_cache[7] = ($event) => form.reply_content = $event),
									type: "textarea",
									rows: 4,
									placeholder: "请输入回复文本"
								}, null, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							createCommentVNode(" 图片回复：素材选择器 "),
							form.reply_type === "image" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 1,
								label: "选择图片",
								prop: "media_id"
							}, {
								default: withCtx(() => [createElementVNode("div", _hoisted_3, [
									createVNode(_component_el_button, {
										size: "small",
										onClick: showMaterialDialog,
										disabled: materialListLoading.value
									}, {
										default: withCtx(() => [..._cache[24] || (_cache[24] = [createTextVNode(" 从素材库选择 ", -1)])]),
										_: 1
									}, 8, ["disabled"]),
									createVNode(_component_el_button, {
										size: "small",
										type: "primary",
										onClick: triggerUpload,
										loading: uploading.value
									}, {
										default: withCtx(() => [..._cache[25] || (_cache[25] = [createTextVNode(" 上传图片 ", -1)])]),
										_: 1
									}, 8, ["loading"]),
									createElementVNode("input", {
										ref_key: "fileInput",
										ref: fileInput,
										type: "file",
										accept: "image/*",
										style: { "display": "none" },
										onChange: handleFileUpload
									}, null, 544),
									form.media_id ? (openBlock(), createElementBlock("div", _hoisted_4, [createVNode(_component_el_image, {
										src: selectedMaterial.value?.url || selectedMaterial.value?.thumb_url,
										style: {
											"width": "80px",
											"height": "80px",
											"border-radius": "4px"
										},
										fit: "cover",
										referrerpolicy: "no-referrer"
									}, null, 8, ["src"]), createElementVNode("div", null, [createElementVNode("div", _hoisted_5, toDisplayString(selectedMaterial.value?.title || "已选图片"), 1), createVNode(_component_el_button, {
										type: "danger",
										size: "small",
										text: "",
										onClick: clearMaterial
									}, {
										default: withCtx(() => [..._cache[26] || (_cache[26] = [createTextVNode("移除", -1)])]),
										_: 1
									})])])) : createCommentVNode("v-if", true)
								])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							createCommentVNode(" 图文回复：关联内容 或 自定义图文 "),
							form.reply_type === "news" ? (openBlock(), createElementBlock(Fragment, { key: 2 }, [
								createVNode(_component_el_form_item, { label: "关联内容" }, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: form.link_type,
										"onUpdate:modelValue": _cache[8] || (_cache[8] = ($event) => form.link_type = $event),
										placeholder: "选择关联类型",
										clearable: "",
										style: { "width": "100%" },
										onChange: onLinkTypeChange
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "关联内容",
												value: "content"
											}),
											createVNode(_component_el_option, {
												label: "关联单页",
												value: "page"
											}),
											createVNode(_component_el_option, {
												label: "关联导航",
												value: "nav"
											}),
											createVNode(_component_el_option, {
												label: "自定义图文",
												value: ""
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createCommentVNode(" 关联内容选择 "),
								form.link_type ? (openBlock(), createBlock(_component_el_form_item, {
									key: 0,
									label: linkLabel.value,
									prop: "link_id"
								}, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: form.link_id,
										"onUpdate:modelValue": _cache[9] || (_cache[9] = ($event) => form.link_id = $event),
										filterable: "",
										placeholder: "请选择",
										style: { "width": "100%" },
										loading: linkLoading.value,
										onVisibleChange: onLinkSelectVisibleChange
									}, {
										default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(linkOptions.value, (item) => {
											return openBlock(), createBlock(_component_el_option, {
												key: item.id,
												label: item.title,
												value: item.id
											}, null, 8, ["label", "value"]);
										}), 128))]),
										_: 1
									}, 8, ["modelValue", "loading"])]),
									_: 1
								}, 8, ["label"])) : createCommentVNode("v-if", true),
								createCommentVNode(" 自定义图文编辑器 "),
								!form.link_type ? (openBlock(), createElementBlock("div", _hoisted_6, [createElementVNode("div", _hoisted_7, [_cache[28] || (_cache[28] = createElementVNode("span", { style: { "font-weight": "600" } }, "自定义图文", -1)), createVNode(_component_el_button, {
									size: "small",
									onClick: addCustomNewsItem
								}, {
									default: withCtx(() => [..._cache[27] || (_cache[27] = [createTextVNode("添加", -1)])]),
									_: 1
								})]), (openBlock(true), createElementBlock(Fragment, null, renderList(customNewsItems.value, (item, index) => {
									return openBlock(), createElementBlock("div", {
										key: index,
										style: {
											"border": "1px solid var(--el-border-color-light)",
											"border-radius": "4px",
											"padding": "12px",
											"margin-bottom": "8px"
										}
									}, [
										createElementVNode("div", _hoisted_8, [createElementVNode("span", _hoisted_9, "图文 " + toDisplayString(index + 1), 1), createVNode(_component_el_button, {
											type: "danger",
											size: "small",
											text: "",
											onClick: ($event) => removeCustomNewsItem(index)
										}, {
											default: withCtx(() => [..._cache[29] || (_cache[29] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])]),
										createVNode(_component_el_form_item, {
											label: "标题",
											prop: `customNewsItems.${index}.title`,
											"label-width": "50px",
											style: { "margin-bottom": "8px" }
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: item.title,
												"onUpdate:modelValue": ($event) => item.title = $event,
												placeholder: "请输入标题"
											}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
											_: 2
										}, 1032, ["prop"]),
										createVNode(_component_el_form_item, {
											label: "描述",
											prop: `customNewsItems.${index}.description`,
											"label-width": "50px",
											style: { "margin-bottom": "8px" }
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: item.description,
												"onUpdate:modelValue": ($event) => item.description = $event,
												type: "textarea",
												rows: 2,
												placeholder: "请输入描述"
											}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
											_: 2
										}, 1032, ["prop"]),
										createVNode(_component_el_form_item, {
											label: "封面",
											prop: `customNewsItems.${index}.thumb`,
											"label-width": "50px",
											style: { "margin-bottom": "8px" }
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: item.thumb,
												"onUpdate:modelValue": ($event) => item.thumb = $event,
												placeholder: "请输入封面图片URL"
											}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
											_: 2
										}, 1032, ["prop"]),
										createVNode(_component_el_form_item, {
											label: "链接",
											prop: `customNewsItems.${index}.url`,
											"label-width": "50px"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: item.url,
												"onUpdate:modelValue": ($event) => item.url = $event,
												placeholder: "请输入跳转链接"
											}, null, 8, ["modelValue", "onUpdate:modelValue"])]),
											_: 2
										}, 1032, ["prop"])
									]);
								}), 128))])) : createCommentVNode("v-if", true)
							], 64)) : createCommentVNode("v-if", true),
							createCommentVNode(" 匹配方式 "),
							createVNode(_component_el_form_item, { label: "匹配方式" }, {
								default: withCtx(() => [createVNode(_component_el_radio_group, {
									modelValue: form.match_type,
									"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.match_type = $event)
								}, {
									default: withCtx(() => [createVNode(_component_el_radio, { value: 0 }, {
										default: withCtx(() => [..._cache[30] || (_cache[30] = [createTextVNode("精确匹配", -1)])]),
										_: 1
									}), createVNode(_component_el_radio, { value: 1 }, {
										default: withCtx(() => [..._cache[31] || (_cache[31] = [createTextVNode("模糊匹配", -1)])]),
										_: 1
									})]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							createCommentVNode(" 状态 "),
							createVNode(_component_el_form_item, { label: "状态" }, {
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
				}, 8, ["modelValue", "title"]),
				createCommentVNode(" 素材选择弹窗 "),
				createVNode(_component_el_dialog, {
					modelValue: materialDialogVisible.value,
					"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => materialDialogVisible.value = $event),
					title: "选择图片素材",
					width: "700px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[14] || (_cache[14] = ($event) => materialDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[34] || (_cache[34] = [createTextVNode("取消", -1)])]),
						_: 1
					})]),
					default: withCtx(() => [withDirectives((openBlock(), createElementBlock("div", _hoisted_10, [materialList.value.length === 0 && !materialListLoading.value ? (openBlock(), createElementBlock("div", _hoisted_11, " 暂无图片素材，请先上传或从微信同步 ")) : createCommentVNode("v-if", true), createElementVNode("div", _hoisted_12, [(openBlock(true), createElementBlock(Fragment, null, renderList(materialList.value, (item) => {
						return openBlock(), createElementBlock("div", {
							key: item.id,
							class: normalizeClass(["material-item", { "material-selected": form.media_id === item.media_id }]),
							onClick: ($event) => selectMaterial(item),
							style: {
								"cursor": "pointer",
								"border": "2px solid transparent",
								"border-radius": "6px",
								"overflow": "hidden",
								"transition": "border-color 0.2s"
							}
						}, [createVNode(_component_el_image, {
							src: item.url || item.thumb_url,
							style: {
								"width": "100%",
								"height": "120px"
							},
							fit: "cover",
							referrerpolicy: "no-referrer"
						}, null, 8, ["src"]), createElementVNode("div", _hoisted_14, toDisplayString(item.title || "未命名"), 1)], 10, _hoisted_13);
					}), 128))])])), [[_directive_loading, materialListLoading.value]])]),
					_: 1
				}, 8, ["modelValue"])
			]);
		};
	}
}), [["__scopeId", "data-v-28400188"]]);
export { AutoReplyList_default as default };
