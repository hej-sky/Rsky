import { f as useMutationObserver, l as useElementSize, n as rAF, t as cAF } from "./raf-C16XFPqs.js";
import { C as withInstall, On as componentSizes, P as useNamespace, m as useFormSize, mt as buildProps, wt as isUndefined } from "./_plugin-vue_export-helper-CkwRyMb-.js";
import { computed, createBlock, defineComponent, normalizeClass, normalizeStyle, onBeforeUnmount, onMounted, openBlock, ref, renderSlot, resolveDynamicComponent, watch, withCtx } from "vue";
// admin/node_modules/element-plus/es/components/text/src/text.mjs
/**
* @deprecated Removed after 3.0.0, Use `TextProps` instead.
*/
var textProps = buildProps({
	/**
	* @description text type
	*/
	type: {
		type: String,
		values: [
			"primary",
			"success",
			"info",
			"warning",
			"danger",
			""
		],
		default: ""
	},
	/**
	* @description text size
	*/
	size: {
		type: String,
		values: componentSizes,
		default: ""
	},
	/**
	* @description render ellipsis
	*/
	truncated: Boolean,
	/**
	* @description maximum lines
	*/
	lineClamp: { type: [String, Number] },
	/**
	* @description custom element tag
	*/
	tag: {
		type: String,
		default: "span"
	}
});
// admin/node_modules/element-plus/es/components/text/index.mjs
var ElText = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElText",
	__name: "text",
	props: textProps,
	setup(__props, { expose: __expose }) {
		const props = __props;
		const textRef = ref();
		const textSize = useFormSize();
		const ns = useNamespace("text");
		const textKls = computed(() => [
			ns.b(),
			ns.m(props.type),
			ns.m(textSize.value),
			ns.is("truncated", props.truncated),
			ns.is("line-clamp", !isUndefined(props.lineClamp))
		]);
		const { width, height } = useElementSize(textRef);
		const isTruncated = ref(false);
		let rafId;
		const bindTitle = () => {
			if (rafId) cAF(rafId);
			rafId = rAF(() => {
				rafId = void 0;
				isTruncated.value = false;
				if (props.truncated) {
					const width = textRef.value?.offsetWidth;
					const scrollWidth = textRef.value?.scrollWidth;
					if (width && scrollWidth && scrollWidth > width) isTruncated.value = true;
				} else if (!isUndefined(props.lineClamp)) {
					const height = textRef.value?.offsetHeight;
					const scrollHeight = textRef.value?.scrollHeight;
					if (height && scrollHeight && scrollHeight > height) isTruncated.value = true;
				}
			});
		};
		watch(() => [
			width.value,
			height.value,
			props.truncated,
			props.lineClamp
		], bindTitle, { flush: "post" });
		useMutationObserver(textRef, bindTitle, {
			attributes: true,
			attributeFilter: ["class", "style"],
			subtree: true,
			childList: true,
			characterData: true
		});
		onMounted(bindTitle);
		onBeforeUnmount(() => {
			if (rafId) cAF(rafId);
		});
		__expose({ 
		/** @description whether the text is truncated */
isTruncated });
		return (_ctx, _cache) => {
			return openBlock(), createBlock(resolveDynamicComponent(__props.tag), {
				ref_key: "textRef",
				ref: textRef,
				class: normalizeClass(textKls.value),
				title: _ctx.$attrs.title ?? (isTruncated.value ? textRef.value?.textContent : void 0),
				style: normalizeStyle({ "-webkit-line-clamp": __props.lineClamp })
			}, {
				default: withCtx(() => [renderSlot(_ctx.$slots, "default")]),
				_: 3
			}, 8, [
				"class",
				"title",
				"style"
			]);
		};
	}
}));
export { ElText as t };
