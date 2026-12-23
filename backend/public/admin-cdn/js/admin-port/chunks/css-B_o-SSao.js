import { C as withInstall, Dn as isString, L as addUnit, On as componentSizes, P as useNamespace, S as iconPropType, St as isNumber, T as withNoopInstall, _ as ElIcon, ht as definePropType, mt as buildProps } from "./_plugin-vue_export-helper-CkwRyMb-.js";
import { r as useTooltipContentProps, t as ElTooltip, u as Ee } from "./tooltip-Cv38GJ6g.js";
import { t as flattedChildren } from "./vnode-_6dQCRog.js";
import { cloneVNode, computed, createBlock, createElementBlock, createTextVNode, createVNode, defineComponent, inject, isVNode, normalizeClass, normalizeStyle, openBlock, provide, reactive, ref, renderSlot, resolveDynamicComponent, toRef, unref, watch, withCtx } from "vue";
// admin/node_modules/element-plus/es/components/avatar/src/avatar.mjs
/**
* @deprecated Removed after 3.0.0, Use `AvatarProps` instead.
*/
var avatarProps = buildProps({
	/**
	* @description avatar size.
	*/
	size: {
		type: [Number, String],
		values: componentSizes,
		validator: (val) => isNumber(val)
	},
	/**
	* @description avatar shape.
	*/
	shape: {
		type: String,
		values: ["circle", "square"]
	},
	/**
	* @description representation type to icon, more info on icon component.
	*/
	icon: { type: iconPropType },
	/**
	* @description the source of the image for an image avatar.
	*/
	src: {
		type: String,
		default: ""
	},
	/**
	* @description native attribute `alt` of image avatar.
	*/
	alt: String,
	/**
	* @description native attribute srcset of image avatar.
	*/
	srcSet: String,
	/**
	* @description set how the image fit its container for an image avatar.
	*/
	fit: {
		type: definePropType(String),
		default: "cover"
	}
});
var avatarEmits = { error: (evt) => evt instanceof Event };
// admin/node_modules/element-plus/es/components/avatar/src/constants.mjs
var avatarGroupContextKey = Symbol("avatarGroupContextKey");
// admin/node_modules/element-plus/es/components/avatar/src/avatar-group-props.mjs
var avatarGroupProps = {
	/**
	* @description control the size of avatars in this avatar-group
	*/
	size: {
		type: definePropType([Number, String]),
		values: componentSizes,
		validator: (val) => isNumber(val)
	},
	/**
	* @description control the shape of avatars in this avatar-group
	*/
	shape: {
		type: definePropType(String),
		values: ["circle", "square"]
	},
	/**
	* @description whether to collapse avatars
	*/
	collapseAvatars: Boolean,
	/**
	* @description whether show all collapsed avatars when mouse hover text of the collapse-avatar. To use this, `collapse-avatars` must be true
	*/
	collapseAvatarsTooltip: Boolean,
	/**
	* @description the max avatars number to be shown. To use this, `collapse-avatars` must be true
	*/
	maxCollapseAvatars: {
		type: Number,
		default: 1
	},
	/**
	* @description tooltip theme, built-in theme: `dark` / `light`
	*/
	effect: {
		type: definePropType(String),
		default: "light"
	},
	/**
	* @description placement of tooltip
	*/
	placement: {
		type: definePropType(String),
		values: Ee,
		default: "top"
	},
	/**
	* @description custom class name for tooltip
	*/
	popperClass: useTooltipContentProps.popperClass,
	/**
	* @description custom style for tooltip
	*/
	popperStyle: useTooltipContentProps.popperStyle,
	/**
	* @description custom class name for the collapse-avatar
	*/
	collapseClass: {
		type: definePropType([
			String,
			Array,
			Object,
			Boolean
		]),
		default: void 0
	},
	/**
	* @description custom style for the collapse-avatar
	*/
	collapseStyle: {
		type: definePropType([
			String,
			Array,
			Object,
			Boolean
		]),
		default: void 0
	}
};
// admin/node_modules/element-plus/es/components/avatar/src/avatar.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1 = [
	"src",
	"alt",
	"srcset"
];
// admin/node_modules/element-plus/es/components/avatar/src/avatar2.mjs
var avatar_default = /* @__PURE__ */ defineComponent({
	name: "ElAvatar",
	__name: "avatar",
	props: avatarProps,
	emits: avatarEmits,
	setup(__props, { emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const avatarGroupContext = inject(avatarGroupContextKey, void 0);
		const ns = useNamespace("avatar");
		const hasLoadError = ref(false);
		const size = computed(() => props.size ?? avatarGroupContext?.size);
		const shape = computed(() => props.shape ?? avatarGroupContext?.shape ?? "circle");
		const avatarClass = computed(() => {
			const { icon } = props;
			const classList = [ns.b()];
			if (isString(size.value)) classList.push(ns.m(size.value));
			if (icon) classList.push(ns.m("icon"));
			if (shape.value) classList.push(ns.m(shape.value));
			return classList;
		});
		const sizeStyle = computed(() => {
			return isNumber(size.value) ? ns.cssVarBlock({ size: addUnit(size.value) }) : void 0;
		});
		const fitStyle = computed(() => ({ objectFit: props.fit }));
		watch(() => [props.src, props.srcSet], () => hasLoadError.value = false);
		function handleError(e) {
			hasLoadError.value = true;
			emit("error", e);
		}
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("span", {
				class: normalizeClass(avatarClass.value),
				style: normalizeStyle(sizeStyle.value)
			}, [(__props.src || __props.srcSet) && !hasLoadError.value ? (openBlock(), createElementBlock("img", {
				key: 0,
				src: __props.src,
				alt: __props.alt,
				srcset: __props.srcSet,
				style: normalizeStyle(fitStyle.value),
				onError: handleError
			}, null, 44, _hoisted_1)) : __props.icon ? (openBlock(), createBlock(unref(ElIcon), { key: 1 }, {
				default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(__props.icon)))]),
				_: 1
			})) : renderSlot(_ctx.$slots, "default", { key: 2 })], 6);
		};
	}
});
// admin/node_modules/element-plus/es/components/avatar/src/avatar-group.mjs
var avatar_group_default = /* @__PURE__ */ defineComponent({
	name: "ElAvatarGroup",
	props: avatarGroupProps,
	setup(props, { slots }) {
		const ns = useNamespace("avatar-group");
		provide(avatarGroupContextKey, reactive({
			size: toRef(props, "size"),
			shape: toRef(props, "shape")
		}));
		return () => {
			const avatars = flattedChildren(slots.default?.() ?? []);
			let visibleAvatars = avatars;
			if (props.collapseAvatars && avatars.length > props.maxCollapseAvatars) {
				visibleAvatars = avatars.slice(0, props.maxCollapseAvatars);
				const hiddenAvatars = avatars.slice(props.maxCollapseAvatars);
				visibleAvatars.push(createVNode(ElTooltip, {
					"popperClass": props.popperClass,
					"popperStyle": props.popperStyle,
					"placement": props.placement,
					"effect": props.effect,
					"disabled": !props.collapseAvatarsTooltip
				}, {
					default: () => createVNode(avatar_default, {
						"size": props.size,
						"shape": props.shape,
						"class": props.collapseClass,
						"style": props.collapseStyle
					}, { default: () => [createTextVNode("+ "), hiddenAvatars.length] }),
					content: () => createVNode("div", { "class": ns.e("collapse-avatars") }, [hiddenAvatars.map((node, idx) => isVNode(node) ? cloneVNode(node, { key: node.key ?? idx }) : node)])
				}));
			}
			return createVNode("div", { "class": ns.b() }, [visibleAvatars]);
		};
	}
});
// admin/node_modules/element-plus/es/components/avatar/index.mjs
var ElAvatar = withInstall(avatar_default, { AvatarGroup: avatar_group_default });
withNoopInstall(avatar_group_default);
export { ElAvatar as t };
