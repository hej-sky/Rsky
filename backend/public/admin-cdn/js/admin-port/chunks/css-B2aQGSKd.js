import { C as withInstall, P as useNamespace, ht as definePropType, mt as buildProps } from "./_plugin-vue_export-helper-CkwRyMb-.js";
import { computed, createCommentVNode, createElementBlock, defineComponent, normalizeClass, normalizeStyle, openBlock, renderSlot, unref } from "vue";
// admin/node_modules/element-plus/es/components/divider/src/divider.mjs
/**
* @deprecated Removed after 3.0.0, Use `DividerProps` instead.
*/
var dividerProps = buildProps({
	/**
	* @description Set divider's direction
	*/
	direction: {
		type: String,
		values: ["horizontal", "vertical"],
		default: "horizontal"
	},
	/**
	* @description The position of the customized content on the divider line
	*/
	contentPosition: {
		type: String,
		values: [
			"left",
			"center",
			"right"
		],
		default: "center"
	},
	/**
	* @description Set the style of divider
	*/
	borderStyle: {
		type: definePropType(String),
		default: "solid"
	}
});
// admin/node_modules/element-plus/es/components/divider/index.mjs
var ElDivider = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElDivider",
	__name: "divider",
	props: dividerProps,
	setup(__props) {
		const props = __props;
		const ns = useNamespace("divider");
		const dividerStyle = computed(() => {
			return ns.cssVar({ "border-style": props.borderStyle });
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", {
				class: normalizeClass([unref(ns).b(), unref(ns).m(__props.direction)]),
				style: normalizeStyle(dividerStyle.value),
				role: "separator"
			}, [_ctx.$slots.default && __props.direction !== "vertical" ? (openBlock(), createElementBlock("div", {
				key: 0,
				class: normalizeClass([unref(ns).e("text"), unref(ns).is(__props.contentPosition)])
			}, [renderSlot(_ctx.$slots, "default")], 2)) : createCommentVNode("v-if", true)], 6);
		};
	}
}));
export { ElDivider as t };
