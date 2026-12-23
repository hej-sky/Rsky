import "../chunks/rolldown-runtime-nwr4M8im.js";
import { t as ElAlert } from "../chunks/css-CJCPp9p7.js";
import { t as ElDialog } from "../chunks/css-CFG-xiJi.js";
import { t as ElSwitch } from "../chunks/css-CGeAnd-t.js";
import { i as ElCheckboxGroup, n as ElTableColumn, o as debounce, r as ElCheckbox, t as ElTable } from "../chunks/css-BGORkg9Z.js";
import { t as ElProgress } from "../chunks/css-C0G2dcaa.js";
import { t as ElUpload } from "../chunks/css-BNGOZQXh.js";
import { t as ElInputNumber } from "../chunks/css-B8L_9iwD.js";
import { n as ElRadioGroup, t as ElRadio } from "../chunks/css--1Z8ra_e.js";
import { n as ElRow, t as ElCol } from "../chunks/css-mYgF55VR.js";
import { C as withInstall, D as useEmptyValuesProps, Dn as isString, Dt as isNil, E as useEmptyValues, F as useLocale, L as addUnit, P as useNamespace, X as isClient, _ as ElIcon, a as ElButton, d as useFormItem, f as useFormItemInputId, gn as NOOP, ht as definePropType, i as ElCard, k as useSizeProp, m as useFormSize, mt as buildProps, n as request, nt as reactiveComputed, o as TinyColor, p as useFormDisabled, t as _plugin_vue_export_helper_default, yn as hasOwn } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { i as EVENT_CODE, n as getEventCode } from "../chunks/event-BGLU6Opj.js";
import { S as CHANGE_EVENT, w as UPDATE_MODEL_EVENT } from "../chunks/raf-C16XFPqs.js";
import { r as useFocusController, t as ElInput } from "../chunks/css-CXZO1euf.js";
import { r as useTooltipContentProps, t as ElTooltip } from "../chunks/tooltip-Cv38GJ6g.js";
import { t as ClickOutside } from "../chunks/click-outside-CQp6V9aZ.js";
import { Fragment, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, getCurrentInstance, inject, mergeProps, nextTick, normalizeClass, normalizeStyle, onMounted, onUnmounted, openBlock, provide, reactive, ref, renderList, renderSlot, resolveDirective, shallowRef, toDisplayString, unref, vShow, watch, watchEffect, withCtx, withDirectives, withKeys, withModifiers } from "vue";
import { t as getClientXY } from "../chunks/position-Ct5I2Jk0.js";
import { n as pick, t as useAriaProps } from "../chunks/use-aria-CAd4VxIP.js";
import { ArrowDown, Close, Plus, Search } from "@element-plus/icons-vue";
import { t as ElPagination } from "../chunks/css-BWjWL6UL.js";
import { t as ElDivider } from "../chunks/css-B2aQGSKd.js";
import { t as ElTag } from "../chunks/tag-Cfuw81nm.js";
import { t as ElImage } from "../chunks/css-CgPelp5q.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElDatePicker } from "../chunks/css-CDdjnZEa.js";
import { n as ElSelect, t as ElOption } from "../chunks/css-xvOuPgwp.js";
import "../chunks/css-FXxytrhA.js";
import "../chunks/css-H3InDsRI.js";
import { ElMessage, ElMessageBox } from "element-plus";
import { t as QuillEditor } from "../chunks/vue-quill.snow-jsHpNTvX.js";
import { n as appUrl } from "../chunks/publicUrl-CHeVMCg4.js";
import { t as ShareQrcodeDialog_default } from "../chunks/ShareQrcodeDialog-CcmeDRZ7.js";
// admin/node_modules/element-plus/es/components/color-picker-panel/src/color-picker-panel.mjs
/**
* @deprecated Removed after 3.0.0, Use `ColorPickerPanelProps` instead.
*/
var colorPickerPanelProps = buildProps({
	/**
	* @description binding value
	*/
	modelValue: {
		type: definePropType(String),
		default: void 0
	},
	/**
	* @description whether the color picker is bordered
	*/
	border: {
		type: Boolean,
		default: true
	},
	/**
	* @description whether to display the alpha slider
	*/
	showAlpha: Boolean,
	/**
	* @description color format of v-model
	*/
	colorFormat: { type: definePropType(String) },
	/**
	* @description whether to disable the color picker
	*/
	disabled: Boolean,
	/**
	* @description predefined color options
	*/
	predefine: { type: definePropType(Array) },
	/**
	* @description whether to trigger form validation
	*/
	validateEvent: {
		type: Boolean,
		default: true
	},
	/**
	* @description class names will be passed to <hue-slider />
	*/
	hueSliderClass: {
		type: definePropType([
			String,
			Array,
			Object,
			Boolean
		]),
		default: void 0
	},
	/**
	* @description styles will be passed to <hue-slider />
	*/
	hueSliderStyle: {
		type: definePropType([
			String,
			Array,
			Object,
			Boolean
		]),
		default: void 0
	}
});
var colorPickerPanelEmits = { [UPDATE_MODEL_EVENT]: (val) => isString(val) || isNil(val) };
var ROOT_COMMON_COLOR_INJECTION_KEY = Symbol("colorCommonPickerKey");
var colorPickerPanelContextKey = Symbol("colorPickerPanelContextKey");
// admin/node_modules/element-plus/es/components/color-picker-panel/src/props/slider.mjs
/**
* @deprecated Removed after 3.0.0, Use `AlphaSliderProps` instead.
*/
var alphaSliderProps = buildProps({
	color: {
		type: definePropType(Object),
		required: true
	},
	vertical: Boolean,
	disabled: Boolean
});
/**
* @deprecated Removed after 3.0.0, Use `HueSliderProps` instead.
*/
var hueSliderProps = alphaSliderProps;
// admin/node_modules/element-plus/es/components/color-picker-panel/src/utils/draggable.mjs
var isDragging = false;
function draggable(element, options) {
	if (!isClient) return;
	const moveFn = function(event) {
		options.drag?.(event);
	};
	const upFn = function(event) {
		document.removeEventListener("mousemove", moveFn);
		document.removeEventListener("mouseup", upFn);
		document.removeEventListener("touchmove", moveFn);
		document.removeEventListener("touchend", upFn);
		document.onselectstart = null;
		document.ondragstart = null;
		isDragging = false;
		options.end?.(event);
	};
	const downFn = function(event) {
		if (isDragging) return;
		document.onselectstart = () => false;
		document.ondragstart = () => false;
		document.addEventListener("mousemove", moveFn);
		document.addEventListener("mouseup", upFn);
		document.addEventListener("touchmove", moveFn);
		document.addEventListener("touchend", upFn);
		isDragging = true;
		options.start?.(event);
	};
	element.addEventListener("mousedown", downFn);
	element.addEventListener("touchstart", downFn, { passive: false });
}
// admin/node_modules/element-plus/es/components/color-picker-panel/src/composables/use-slider.mjs
var useSlider = (props, { key, minValue, maxValue }) => {
	const instance = getCurrentInstance();
	const thumb = shallowRef();
	const bar = shallowRef();
	const currentValue = computed(() => props.color.get(key));
	function handleClick(event) {
		if (props.disabled) return;
		if (event.target !== thumb.value) handleDrag(event);
		thumb.value?.focus();
	}
	function handleDrag(event) {
		if (!bar.value || !thumb.value || props.disabled) return;
		const rect = instance.vnode.el.getBoundingClientRect();
		const { clientX, clientY } = getClientXY(event);
		let value;
		if (!props.vertical) {
			let left = clientX - rect.left;
			left = Math.max(thumb.value.offsetWidth / 2, left);
			left = Math.min(left, rect.width - thumb.value.offsetWidth / 2);
			value = Math.round((left - thumb.value.offsetWidth / 2) / (rect.width - thumb.value.offsetWidth) * maxValue);
		} else {
			let top = clientY - rect.top;
			top = Math.max(thumb.value.offsetHeight / 2, top);
			top = Math.min(top, rect.height - thumb.value.offsetHeight / 2);
			value = Math.round((top - thumb.value.offsetHeight / 2) / (rect.height - thumb.value.offsetHeight) * maxValue);
		}
		props.color.set(key, value);
	}
	function handleKeydown(event) {
		if (props.disabled) return;
		const { shiftKey } = event;
		const code = getEventCode(event);
		const step = shiftKey ? 10 : 1;
		const reverse = key === "hue" ? -1 : 1;
		let isPreventDefault = true;
		switch (code) {
			case EVENT_CODE.left:
			case EVENT_CODE.down:
				incrementPosition(-step * reverse);
				break;
			case EVENT_CODE.right:
			case EVENT_CODE.up:
				incrementPosition(step * reverse);
				break;
			case EVENT_CODE.home:
				props.color.set(key, key === "hue" ? maxValue : minValue);
				break;
			case EVENT_CODE.end:
				props.color.set(key, key === "hue" ? minValue : maxValue);
				break;
			case EVENT_CODE.pageDown:
				incrementPosition(-4 * reverse);
				break;
			case EVENT_CODE.pageUp:
				incrementPosition(4 * reverse);
				break;
			default: isPreventDefault = false;
		}
		isPreventDefault && event.preventDefault();
	}
	function incrementPosition(step) {
		let next = currentValue.value + step;
		next = next < minValue ? minValue : next > maxValue ? maxValue : next;
		props.color.set(key, next);
	}
	return {
		thumb,
		bar,
		currentValue,
		handleDrag,
		handleClick,
		handleKeydown
	};
};
var useSliderDOM = (props, { namespace, maxValue, bar, thumb, currentValue, handleDrag, getBackground }) => {
	const instance = getCurrentInstance();
	const ns = useNamespace(namespace);
	const thumbLeft = ref(0);
	const thumbTop = ref(0);
	const background = ref();
	function getThumbLeft() {
		if (!thumb.value) return 0;
		if (props.vertical) return 0;
		const el = instance.vnode.el;
		const value = currentValue.value;
		if (!el) return 0;
		return Math.round(value * (el.offsetWidth - thumb.value.offsetWidth / 2) / maxValue);
	}
	function getThumbTop() {
		if (!thumb.value) return 0;
		const el = instance.vnode.el;
		if (!props.vertical) return 0;
		const value = currentValue.value;
		if (!el) return 0;
		return Math.round(value * (el.offsetHeight - thumb.value.offsetHeight / 2) / maxValue);
	}
	function update() {
		thumbLeft.value = getThumbLeft();
		thumbTop.value = getThumbTop();
		background.value = getBackground?.();
	}
	onMounted(() => {
		if (!bar.value || !thumb.value) return;
		const dragConfig = {
			drag: (event) => {
				handleDrag(event);
			},
			end: (event) => {
				handleDrag(event);
			}
		};
		draggable(bar.value, dragConfig);
		draggable(thumb.value, dragConfig);
		update();
	});
	watch(currentValue, () => update());
	watch(() => props.color.value, () => update());
	const rootKls = computed(() => [
		ns.b(),
		ns.is("vertical", props.vertical),
		ns.is("disabled", props.disabled)
	]);
	const barKls = computed(() => ns.e("bar"));
	const thumbKls = computed(() => ns.e("thumb"));
	return {
		rootKls,
		barKls,
		barStyle: computed(() => ({ background: background.value })),
		thumbKls,
		thumbStyle: computed(() => ({
			left: addUnit(thumbLeft.value),
			top: addUnit(thumbTop.value)
		})),
		thumbLeft,
		thumbTop,
		update
	};
};
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/alpha-slider.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$5 = [
	"aria-label",
	"aria-valuenow",
	"aria-valuetext",
	"aria-orientation",
	"tabindex",
	"aria-disabled"
];
var minValue$1 = 0;
var maxValue$1 = 100;
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/alpha-slider.mjs
var alpha_slider_default = /* @__PURE__ */ defineComponent({
	name: "ElColorAlphaSlider",
	__name: "alpha-slider",
	props: alphaSliderProps,
	setup(__props, { expose: __expose }) {
		const props = __props;
		const { currentValue, bar, thumb, handleDrag, handleClick, handleKeydown } = useSlider(props, {
			key: "alpha",
			minValue: minValue$1,
			maxValue: maxValue$1
		});
		const { rootKls, barKls, barStyle, thumbKls, thumbStyle, update } = useSliderDOM(props, {
			namespace: "color-alpha-slider",
			maxValue: maxValue$1,
			currentValue,
			bar,
			thumb,
			handleDrag,
			getBackground
		});
		const { t } = useLocale();
		const ariaLabel = computed(() => t("el.colorpicker.alphaLabel"));
		const ariaValuetext = computed(() => {
			return t("el.colorpicker.alphaDescription", {
				alpha: currentValue.value,
				color: props.color.value
			});
		});
		function getBackground() {
			if (props.color && props.color.value) {
				const { r, g, b } = props.color.toRgb();
				return `linear-gradient(to right, rgba(${r}, ${g}, ${b}, 0) 0%, rgba(${r}, ${g}, ${b}, 1) 100%)`;
			}
			return "";
		}
		__expose({
			/**
			* @description update alpha slider manually
			* @type {Function}
			*/
			update,
			/**
			* @description bar element ref
			* @type {HTMLElement}
			*/
			bar,
			/**
			* @description thumb element ref
			* @type {HTMLElement}
			*/
			thumb
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", { class: normalizeClass(unref(rootKls)) }, [createElementVNode("div", {
				ref_key: "bar",
				ref: bar,
				class: normalizeClass(unref(barKls)),
				style: normalizeStyle(unref(barStyle)),
				onClick: _cache[0] || (_cache[0] = (...args) => unref(handleClick) && unref(handleClick)(...args))
			}, null, 6), createElementVNode("div", {
				ref_key: "thumb",
				ref: thumb,
				class: normalizeClass(unref(thumbKls)),
				style: normalizeStyle(unref(thumbStyle)),
				"aria-label": ariaLabel.value,
				"aria-valuenow": unref(currentValue),
				"aria-valuetext": ariaValuetext.value,
				"aria-orientation": __props.vertical ? "vertical" : "horizontal",
				"aria-valuemin": minValue$1,
				"aria-valuemax": maxValue$1,
				role: "slider",
				tabindex: __props.disabled ? void 0 : 0,
				"aria-disabled": __props.disabled,
				onKeydown: _cache[1] || (_cache[1] = (...args) => unref(handleKeydown) && unref(handleKeydown)(...args))
			}, null, 46, _hoisted_1$5)], 2);
		};
	}
});
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/hue-slider.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$4 = [
	"aria-label",
	"aria-valuenow",
	"aria-valuetext",
	"aria-orientation",
	"tabindex",
	"aria-disabled"
];
var minValue = 0;
var maxValue = 360;
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/hue-slider.mjs
var hue_slider_default = /* @__PURE__ */ defineComponent({
	name: "ElColorHueSlider",
	__name: "hue-slider",
	props: hueSliderProps,
	setup(__props, { expose: __expose }) {
		const props = __props;
		const { currentValue, bar, thumb, handleDrag, handleClick, handleKeydown } = useSlider(props, {
			key: "hue",
			minValue,
			maxValue
		});
		const { rootKls, barKls, thumbKls, thumbStyle, thumbTop, update } = useSliderDOM(props, {
			namespace: "color-hue-slider",
			maxValue,
			currentValue,
			bar,
			thumb,
			handleDrag
		});
		const { t } = useLocale();
		const ariaLabel = computed(() => t("el.colorpicker.hueLabel"));
		const ariaValuetext = computed(() => {
			return t("el.colorpicker.hueDescription", {
				hue: currentValue.value,
				color: props.color.value
			});
		});
		__expose({
			/**
			* @description bar element ref
			*/
			bar,
			/**
			* @description thumb element ref
			*/
			thumb,
			/**
			* @description thumb top position, only for vertical slider
			*/
			thumbTop,
			/**
			* @description update hue slider manually
			*/
			update
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", { class: normalizeClass(unref(rootKls)) }, [createElementVNode("div", {
				ref_key: "bar",
				ref: bar,
				class: normalizeClass(unref(barKls)),
				onClick: _cache[0] || (_cache[0] = (...args) => unref(handleClick) && unref(handleClick)(...args))
			}, null, 2), createElementVNode("div", {
				ref_key: "thumb",
				ref: thumb,
				class: normalizeClass(unref(thumbKls)),
				style: normalizeStyle(unref(thumbStyle)),
				"aria-label": ariaLabel.value,
				"aria-valuenow": unref(currentValue),
				"aria-valuetext": ariaValuetext.value,
				"aria-orientation": __props.vertical ? "vertical" : "horizontal",
				"aria-valuemin": minValue,
				"aria-valuemax": maxValue,
				role: "slider",
				tabindex: __props.disabled ? void 0 : 0,
				"aria-disabled": __props.disabled,
				onKeydown: _cache[1] || (_cache[1] = (...args) => unref(handleKeydown) && unref(handleKeydown)(...args))
			}, null, 46, _hoisted_1$4)], 2);
		};
	}
});
// admin/node_modules/element-plus/es/components/color-picker-panel/src/props/predefine.mjs
/**
* @deprecated Removed after 3.0.0, Use `PredefineProps` instead.
*/
var predefineProps = buildProps({
	colors: {
		type: definePropType(Array),
		required: true
	},
	color: {
		type: definePropType(Object),
		required: true
	},
	enableAlpha: {
		type: Boolean,
		required: true
	},
	disabled: Boolean
});
// admin/node_modules/element-plus/es/components/color-picker-panel/src/utils/color.mjs
var Color = class {
	constructor(options = {}) {
		this._hue = 0;
		this._saturation = 100;
		this._value = 100;
		this._alpha = 100;
		this._tiny = new TinyColor();
		this._isValid = false;
		this.enableAlpha = false;
		this.format = "";
		this.value = "";
		for (const option in options) if (hasOwn(options, option)) this[option] = options[option];
		if (options.value) this.fromString(options.value);
		else this.doOnChange();
	}
	set(prop, value) {
		if (arguments.length === 1 && typeof prop === "object") {
			for (const p in prop) if (hasOwn(prop, p)) this.set(p, prop[p]);
			return;
		}
		this[`_${prop}`] = value;
		this._isValid = true;
		this.doOnChange();
	}
	get(prop) {
		if ([
			"hue",
			"saturation",
			"value",
			"alpha"
		].includes(prop)) return Math.round(this[`_${prop}`]);
		return this[`_${prop}`];
	}
	toRgb() {
		return this._isValid ? this._tiny.toRgb() : {
			r: 255,
			g: 255,
			b: 255,
			a: 0
		};
	}
	fromString(value) {
		const color = new TinyColor(value);
		this._isValid = color.isValid;
		if (color.isValid) {
			const { h, s, v, a } = color.toHsv();
			this._hue = h;
			this._saturation = s * 100;
			this._value = v * 100;
			this._alpha = a * 100;
		} else {
			this._hue = 0;
			this._saturation = 100;
			this._value = 100;
			this._alpha = 100;
		}
		this.doOnChange();
	}
	clear() {
		this._isValid = false;
		this.value = "";
		this._hue = 0;
		this._saturation = 100;
		this._value = 100;
		this._alpha = 100;
	}
	compare(color) {
		const compareColor = new TinyColor({
			h: color._hue,
			s: color._saturation / 100,
			v: color._value / 100,
			a: color._alpha / 100
		});
		return this._tiny.equals(compareColor);
	}
	doOnChange() {
		const { _hue, _saturation, _value, _alpha, format, enableAlpha } = this;
		let _format = format || (enableAlpha ? "rgb" : "hex");
		if (format === "hex" && enableAlpha) _format = "hex8";
		this._tiny = new TinyColor({
			h: _hue,
			s: _saturation / 100,
			v: _value / 100,
			a: _alpha / 100
		});
		this.value = this._isValid ? this._tiny.toString(_format) : "";
	}
};
// admin/node_modules/element-plus/es/components/color-picker-panel/src/composables/use-predefine.mjs
var usePredefine = (props) => {
	const { currentColor } = inject(colorPickerPanelContextKey);
	const rgbaColors = ref(parseColors(props.colors, props.color));
	watch(() => currentColor.value, (val) => {
		const color = new Color({
			value: val,
			enableAlpha: props.enableAlpha
		});
		rgbaColors.value.forEach((item) => {
			item.selected = color.compare(item);
		});
	});
	watchEffect(() => {
		rgbaColors.value = parseColors(props.colors, props.color);
	});
	function handleSelect(index) {
		props.color.fromString(props.colors[index]);
	}
	function parseColors(colors, color) {
		return colors.map((value) => {
			const c = new Color({
				value,
				enableAlpha: props.enableAlpha
			});
			c.selected = c.compare(color);
			return c;
		});
	}
	return {
		rgbaColors,
		handleSelect
	};
};
var usePredefineDOM = (props) => {
	const ns = useNamespace("color-predefine");
	function colorSelectorKls(item) {
		return [
			ns.e("color-selector"),
			ns.is("alpha", item.get("alpha") < 100),
			{ selected: item.selected }
		];
	}
	return {
		rootKls: computed(() => [ns.b(), ns.is("disabled", props.disabled)]),
		colorsKls: computed(() => ns.e("colors")),
		colorSelectorKls
	};
};
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/predefine.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$3 = [
	"disabled",
	"aria-label",
	"onClick"
];
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/predefine.mjs
var predefine_default = /* @__PURE__ */ defineComponent({
	name: "ElColorPredefine",
	__name: "predefine",
	props: predefineProps,
	setup(__props) {
		const props = __props;
		const { rgbaColors, handleSelect } = usePredefine(props);
		const { rootKls, colorsKls, colorSelectorKls } = usePredefineDOM(props);
		const { t } = useLocale();
		const ariaLabel = (value) => {
			return t("el.colorpicker.predefineDescription", { value });
		};
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", { class: normalizeClass(unref(rootKls)) }, [createElementVNode("div", { class: normalizeClass(unref(colorsKls)) }, [(openBlock(true), createElementBlock(Fragment, null, renderList(unref(rgbaColors), (item, index) => {
				return openBlock(), createElementBlock("button", {
					key: __props.colors[index],
					type: "button",
					disabled: __props.disabled,
					"aria-label": ariaLabel(item.value),
					class: normalizeClass(unref(colorSelectorKls)(item)),
					onClick: ($event) => unref(handleSelect)(index)
				}, [createElementVNode("div", { style: normalizeStyle({ backgroundColor: item.value }) }, null, 4)], 10, _hoisted_1$3);
			}), 128))], 2)], 2);
		};
	}
});
// admin/node_modules/element-plus/es/components/color-picker-panel/src/props/sv-panel.mjs
/**
* @deprecated Removed after 3.0.0, Use `SvPanelProps` instead.
*/
var svPanelProps = buildProps({
	color: {
		type: definePropType(Object),
		required: true
	},
	disabled: Boolean
});
// admin/node_modules/element-plus/es/components/color-picker-panel/src/composables/use-sv-panel.mjs
var useSvPanel = (props) => {
	const instance = getCurrentInstance();
	const cursorRef = ref();
	const cursorTop = ref(0);
	const cursorLeft = ref(0);
	const background = ref("hsl(0, 100%, 50%)");
	const saturation = computed(() => props.color.get("saturation"));
	const brightness = computed(() => props.color.get("value"));
	function handleClick(event) {
		if (props.disabled) return;
		if (event.target !== cursorRef.value) handleDrag(event);
		cursorRef.value?.focus({ preventScroll: true });
	}
	function handleDrag(event) {
		if (props.disabled) return;
		const rect = instance.vnode.el.getBoundingClientRect();
		const { clientX, clientY } = getClientXY(event);
		let left = clientX - rect.left;
		let top = clientY - rect.top;
		left = Math.max(0, left);
		left = Math.min(left, rect.width);
		top = Math.max(0, top);
		top = Math.min(top, rect.height);
		cursorLeft.value = left;
		cursorTop.value = top;
		props.color.set({
			saturation: left / rect.width * 100,
			value: 100 - top / rect.height * 100
		});
	}
	function handleKeydown(event) {
		if (props.disabled) return;
		const { shiftKey } = event;
		const code = getEventCode(event);
		const step = shiftKey ? 10 : 1;
		let isPreventDefault = true;
		switch (code) {
			case EVENT_CODE.left:
				incrementSaturation(-step);
				break;
			case EVENT_CODE.right:
				incrementSaturation(step);
				break;
			case EVENT_CODE.up:
				incrementBrightness(step);
				break;
			case EVENT_CODE.down:
				incrementBrightness(-step);
				break;
			default: isPreventDefault = false;
		}
		isPreventDefault && event.preventDefault();
	}
	function incrementSaturation(step) {
		let next = saturation.value + step;
		next = next < 0 ? 0 : next > 100 ? 100 : next;
		props.color.set("saturation", next);
	}
	function incrementBrightness(step) {
		let next = brightness.value + step;
		next = next < 0 ? 0 : next > 100 ? 100 : next;
		props.color.set("value", next);
	}
	return {
		cursorRef,
		cursorTop,
		cursorLeft,
		background,
		saturation,
		brightness,
		hue: computed(() => props.color.get("hue")),
		handleClick,
		handleDrag,
		handleKeydown
	};
};
var useSvPanelDOM = (props, { cursorTop, cursorLeft, background, handleDrag }) => {
	const instance = getCurrentInstance();
	const ns = useNamespace("color-svpanel");
	function update() {
		const saturation = props.color.get("saturation");
		const brightness = props.color.get("value");
		const { clientWidth: width, clientHeight: height } = instance.vnode.el;
		cursorLeft.value = saturation * width / 100;
		cursorTop.value = (100 - brightness) * height / 100;
		background.value = `hsl(${props.color.get("hue")}, 100%, 50%)`;
	}
	onMounted(() => {
		draggable(instance.vnode.el, {
			drag: (event) => {
				handleDrag(event);
			},
			end: (event) => {
				handleDrag(event);
			}
		});
		update();
	});
	watch([
		() => props.color.get("hue"),
		() => props.color.get("value"),
		() => props.color.value
	], () => update());
	return {
		rootKls: computed(() => ns.b()),
		cursorKls: computed(() => ns.e("cursor")),
		rootStyle: computed(() => ({ backgroundColor: background.value })),
		cursorStyle: computed(() => ({
			top: addUnit(cursorTop.value),
			left: addUnit(cursorLeft.value)
		})),
		update
	};
};
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/sv-panel.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$2 = [
	"tabindex",
	"aria-disabled",
	"aria-label",
	"aria-valuenow",
	"aria-valuetext"
];
// admin/node_modules/element-plus/es/components/color-picker-panel/src/components/sv-panel.mjs
var sv_panel_default = /* @__PURE__ */ defineComponent({
	name: "ElSvPanel",
	__name: "sv-panel",
	props: svPanelProps,
	setup(__props, { expose: __expose }) {
		const props = __props;
		const { cursorRef, cursorTop, cursorLeft, background, saturation, brightness, handleClick, handleDrag, handleKeydown } = useSvPanel(props);
		const { rootKls, cursorKls, rootStyle, cursorStyle, update } = useSvPanelDOM(props, {
			cursorTop,
			cursorLeft,
			background,
			handleDrag
		});
		const { t } = useLocale();
		const ariaLabel = computed(() => t("el.colorpicker.svLabel"));
		const ariaValuetext = computed(() => {
			return t("el.colorpicker.svDescription", {
				saturation: saturation.value,
				brightness: brightness.value,
				color: props.color.value
			});
		});
		__expose({ 
		/**
		* @description update sv panel manually
		*/
update });
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", {
				class: normalizeClass(unref(rootKls)),
				style: normalizeStyle(unref(rootStyle)),
				onClick: _cache[1] || (_cache[1] = (...args) => unref(handleClick) && unref(handleClick)(...args))
			}, [createElementVNode("div", {
				ref_key: "cursorRef",
				ref: cursorRef,
				class: normalizeClass(unref(cursorKls)),
				style: normalizeStyle(unref(cursorStyle)),
				tabindex: __props.disabled ? void 0 : 0,
				"aria-disabled": __props.disabled,
				role: "slider",
				"aria-valuemin": "0,0",
				"aria-valuemax": "100,100",
				"aria-label": ariaLabel.value,
				"aria-valuenow": `${unref(saturation)},${unref(brightness)}`,
				"aria-valuetext": ariaValuetext.value,
				onKeydown: _cache[0] || (_cache[0] = (...args) => unref(handleKeydown) && unref(handleKeydown)(...args))
			}, null, 46, _hoisted_1$2)], 6);
		};
	}
});
// admin/node_modules/element-plus/es/components/color-picker-panel/src/composables/use-common-color.mjs
var useCommonColor = (props, emit) => {
	const color = reactive(new Color({
		enableAlpha: props.showAlpha,
		format: props.colorFormat || "",
		value: props.modelValue
	}));
	watch(() => [props.colorFormat, props.showAlpha], () => {
		color.enableAlpha = props.showAlpha;
		color.format = props.colorFormat || color.format;
		color.doOnChange();
		emit(UPDATE_MODEL_EVENT, color.value);
	});
	return { color };
};
// admin/node_modules/element-plus/es/components/color-picker-panel/index.mjs
var ElColorPickerPanel = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElColorPickerPanel",
	__name: "color-picker-panel",
	props: colorPickerPanelProps,
	emits: colorPickerPanelEmits,
	setup(__props, { expose: __expose, emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const ns = useNamespace("color-picker-panel");
		const { formItem } = useFormItem();
		const disabled = useFormDisabled();
		const hueRef = ref();
		const svRef = ref();
		const alphaRef = ref();
		const inputRef = ref();
		const customInput = ref("");
		const { color } = inject(ROOT_COMMON_COLOR_INJECTION_KEY, () => useCommonColor(props, emit), true);
		function handleConfirm() {
			color.fromString(customInput.value);
			if (color.value !== customInput.value) customInput.value = color.value;
		}
		function handleFocusout() {
			if (props.validateEvent) formItem?.validate?.("blur").catch(NOOP);
		}
		function update() {
			hueRef.value?.update();
			svRef.value?.update();
			alphaRef.value?.update();
		}
		onMounted(() => {
			if (props.modelValue) customInput.value = color.value;
			nextTick(update);
		});
		watch(() => props.modelValue, (newVal) => {
			if (newVal !== color.value) newVal ? color.fromString(newVal) : color.clear();
		});
		watch(() => color.value, (val) => {
			emit(UPDATE_MODEL_EVENT, val);
			customInput.value = val;
			if (props.validateEvent) formItem?.validate("change").catch(NOOP);
		});
		provide(colorPickerPanelContextKey, { currentColor: computed(() => color.value) });
		__expose({
			/**
			* @description current color object
			*/
			color,
			/**
			* @description custom input ref
			*/
			inputRef,
			/**
			* @description update sub components
			*/
			update
		});
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", {
				class: normalizeClass([
					unref(ns).b(),
					unref(ns).is("disabled", unref(disabled)),
					unref(ns).is("border", __props.border)
				]),
				onFocusout: handleFocusout
			}, [
				createElementVNode("div", { class: normalizeClass(unref(ns).e("wrapper")) }, [createVNode(hue_slider_default, {
					ref_key: "hueRef",
					ref: hueRef,
					color: unref(color),
					vertical: "",
					disabled: unref(disabled),
					class: normalizeClass(["hue-slider", __props.hueSliderClass]),
					style: normalizeStyle(__props.hueSliderStyle)
				}, null, 8, [
					"color",
					"disabled",
					"class",
					"style"
				]), createVNode(sv_panel_default, {
					ref_key: "svRef",
					ref: svRef,
					color: unref(color),
					disabled: unref(disabled)
				}, null, 8, ["color", "disabled"])], 2),
				__props.showAlpha ? (openBlock(), createBlock(alpha_slider_default, {
					key: 0,
					ref_key: "alphaRef",
					ref: alphaRef,
					color: unref(color),
					disabled: unref(disabled)
				}, null, 8, ["color", "disabled"])) : createCommentVNode("v-if", true),
				__props.predefine ? (openBlock(), createBlock(predefine_default, {
					key: 1,
					ref: "predefine",
					"enable-alpha": __props.showAlpha,
					color: unref(color),
					colors: __props.predefine,
					disabled: unref(disabled)
				}, null, 8, [
					"enable-alpha",
					"color",
					"colors",
					"disabled"
				])) : createCommentVNode("v-if", true),
				createElementVNode("div", { class: normalizeClass(unref(ns).e("footer")) }, [createVNode(unref(ElInput), {
					ref_key: "inputRef",
					ref: inputRef,
					modelValue: customInput.value,
					"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => customInput.value = $event),
					"validate-event": false,
					size: "small",
					disabled: unref(disabled),
					onChange: handleConfirm
				}, null, 8, ["modelValue", "disabled"]), renderSlot(_ctx.$slots, "footer")], 2)
			], 34);
		};
	}
}));
// admin/node_modules/element-plus/es/components/color-picker/src/color-picker.mjs
/**
* @deprecated Removed after 3.0.0, Use `ColorPickerProps` instead.
*/
var colorPickerProps = buildProps({
	/**
	* @description when color-picker inactive and persistent is false, the color panel will be destroyed
	*/
	persistent: {
		type: Boolean,
		default: true
	},
	/**
	* @description binding value
	*/
	modelValue: {
		type: definePropType(String),
		default: void 0
	},
	/**
	* @description ColorPicker id
	*/
	id: String,
	/**
	* @description whether to display the alpha slider
	*/
	showAlpha: Boolean,
	/**
	* @description color format of v-model
	*/
	colorFormat: { type: definePropType(String) },
	/**
	* @description whether to disable the ColorPicker
	*/
	disabled: {
		type: Boolean,
		default: void 0
	},
	/**
	* @description whether to show clear button
	*/
	clearable: {
		type: Boolean,
		default: true
	},
	/**
	* @description size of ColorPicker
	*/
	size: useSizeProp,
	/**
	* @description custom class name for ColorPicker's dropdown
	*/
	popperClass: useTooltipContentProps.popperClass,
	/**
	* @description custom style for ColorPicker's dropdown
	*/
	popperStyle: useTooltipContentProps.popperStyle,
	/**
	* @description ColorPicker tabindex
	*/
	tabindex: {
		type: [String, Number],
		default: 0
	},
	/**
	* @description whether color-picker popper is teleported to the body
	*/
	teleported: useTooltipContentProps.teleported,
	/**
	* @description which color-picker panel appends to
	*/
	appendTo: useTooltipContentProps.appendTo,
	/**
	* @description predefined color options
	*/
	predefine: { type: definePropType(Array) },
	/**
	* @description whether to trigger form validation
	*/
	validateEvent: {
		type: Boolean,
		default: true
	},
	...useEmptyValuesProps,
	...useAriaProps(["ariaLabel"])
});
var colorPickerEmits = {
	[UPDATE_MODEL_EVENT]: (val) => isString(val) || isNil(val),
	[CHANGE_EVENT]: (val) => isString(val) || isNil(val),
	activeChange: (val) => isString(val) || isNil(val),
	focus: (evt) => evt instanceof FocusEvent,
	blur: (evt) => evt instanceof FocusEvent,
	clear: () => true
};
// admin/node_modules/element-plus/es/components/color-picker/src/color-picker.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$1 = [
	"id",
	"aria-label",
	"aria-labelledby",
	"aria-description",
	"aria-disabled",
	"tabindex"
];
// admin/node_modules/element-plus/es/components/color-picker/index.mjs
var ElColorPicker = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElColorPicker",
	__name: "color-picker",
	props: colorPickerProps,
	emits: colorPickerEmits,
	setup(__props, { expose: __expose, emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const { t } = useLocale();
		const ns = useNamespace("color");
		const { formItem } = useFormItem();
		const colorSize = useFormSize();
		const colorDisabled = useFormDisabled();
		const { valueOnClear, isEmptyValue } = useEmptyValues(props, null);
		const commonColor = useCommonColor(props, emit);
		const { inputId: buttonId, isLabeledByFormItem } = useFormItemInputId(props, { formItemContext: formItem });
		const popper = ref();
		const triggerRef = ref();
		const pickerPanelRef = ref();
		const showPicker = ref(false);
		const showPanelColor = ref(false);
		let shouldActiveChange = true;
		const { isFocused, handleFocus, handleBlur } = useFocusController(triggerRef, {
			disabled: colorDisabled,
			beforeBlur(event) {
				return popper.value?.isFocusInsideContent(event);
			},
			afterBlur() {
				setShowPicker(false);
				resetColor();
				if (props.validateEvent) formItem?.validate?.("blur").catch(NOOP);
			}
		});
		const color = reactiveComputed(() => pickerPanelRef.value?.color ?? commonColor.color);
		const panelProps = computed(() => pick(props, Object.keys(colorPickerPanelProps)));
		const displayedColor = computed(() => {
			if (!props.modelValue && !showPanelColor.value) return "transparent";
			return displayedRgb(color, props.showAlpha);
		});
		const currentColor = computed(() => {
			return !props.modelValue && !showPanelColor.value ? "" : color.value;
		});
		const buttonAriaLabel = computed(() => {
			return !isLabeledByFormItem.value ? props.ariaLabel || t("el.colorpicker.defaultLabel") : void 0;
		});
		const buttonAriaLabelledby = computed(() => {
			return isLabeledByFormItem.value ? formItem?.labelId : void 0;
		});
		const btnKls = computed(() => {
			return [
				ns.b("picker"),
				ns.is("disabled", colorDisabled.value),
				ns.bm("picker", colorSize.value),
				ns.is("focused", isFocused.value)
			];
		});
		function displayedRgb(color, showAlpha) {
			const { r, g, b, a } = color.toRgb();
			return showAlpha ? `rgba(${r}, ${g}, ${b}, ${a})` : `rgb(${r}, ${g}, ${b})`;
		}
		function setShowPicker(value) {
			showPicker.value = value;
		}
		const debounceSetShowPicker = debounce(setShowPicker, 100, { leading: true });
		function show() {
			if (colorDisabled.value) return;
			setShowPicker(true);
		}
		function hide() {
			debounceSetShowPicker(false);
			resetColor();
		}
		function resetColor() {
			nextTick(() => {
				if (props.modelValue) color.fromString(props.modelValue);
				else {
					color.value = "";
					nextTick(() => {
						showPanelColor.value = false;
					});
				}
			});
		}
		function handleTrigger() {
			if (colorDisabled.value) return;
			if (showPicker.value) resetColor();
			debounceSetShowPicker(!showPicker.value);
		}
		function confirmValue() {
			const value = isEmptyValue(color.value) ? valueOnClear.value : color.value;
			emit(UPDATE_MODEL_EVENT, value);
			emit(CHANGE_EVENT, value);
			if (props.validateEvent) formItem?.validate("change").catch(NOOP);
			debounceSetShowPicker(false);
			nextTick(() => {
				const newColor = new Color({
					enableAlpha: props.showAlpha,
					format: props.colorFormat || "",
					value: props.modelValue
				});
				if (!color.compare(newColor)) resetColor();
			});
		}
		function clear() {
			debounceSetShowPicker(false);
			emit(UPDATE_MODEL_EVENT, valueOnClear.value);
			emit(CHANGE_EVENT, valueOnClear.value);
			if (props.modelValue !== valueOnClear.value && props.validateEvent) formItem?.validate("change").catch(NOOP);
			resetColor();
			emit("clear");
		}
		function handleShowTooltip() {
			pickerPanelRef?.value?.inputRef?.focus();
		}
		function handleClickOutside() {
			if (!showPicker.value) return;
			hide();
			isFocused.value && focus();
		}
		function handleEsc(event) {
			event.preventDefault();
			event.stopPropagation();
			setShowPicker(false);
			resetColor();
		}
		function handleKeyDown(event) {
			switch (getEventCode(event)) {
				case EVENT_CODE.enter:
				case EVENT_CODE.numpadEnter:
				case EVENT_CODE.space:
					event.preventDefault();
					event.stopPropagation();
					show();
					break;
				case EVENT_CODE.esc: handleEsc(event);
			}
		}
		function focus() {
			triggerRef.value.focus();
		}
		function blur() {
			triggerRef.value.blur();
		}
		watch(() => currentColor.value, (val) => {
			shouldActiveChange && emit("activeChange", val);
			shouldActiveChange = true;
		});
		watch(() => color.value, () => {
			if (!props.modelValue && !showPanelColor.value) showPanelColor.value = true;
		});
		watch(() => props.modelValue, (newVal) => {
			if (!newVal) showPanelColor.value = false;
			else if (newVal && newVal !== color.value) {
				shouldActiveChange = false;
				color.fromString(newVal);
			}
		});
		watch(() => showPicker.value, () => {
			pickerPanelRef.value && nextTick(pickerPanelRef.value.update);
		});
		provide(ROOT_COMMON_COLOR_INJECTION_KEY, commonColor);
		__expose({
			/**
			* @description current color object
			*/
			color,
			/**
			* @description manually show ColorPicker
			*/
			show,
			/**
			* @description manually hide ColorPicker
			*/
			hide,
			/**
			* @description focus the input element
			*/
			focus,
			/**
			* @description blur the input element
			*/
			blur
		});
		return (_ctx, _cache) => {
			return openBlock(), createBlock(unref(ElTooltip), {
				ref_key: "popper",
				ref: popper,
				visible: showPicker.value,
				"show-arrow": false,
				"fallback-placements": [
					"bottom",
					"top",
					"right",
					"left"
				],
				offset: 0,
				"gpu-acceleration": false,
				"popper-class": [unref(ns).be("picker", "panel"), __props.popperClass],
				"popper-style": __props.popperStyle,
				"stop-popper-mouse-event": false,
				pure: "",
				loop: "",
				role: "dialog",
				effect: "light",
				trigger: "click",
				teleported: __props.teleported,
				transition: `${unref(ns).namespace.value}-zoom-in-top`,
				persistent: __props.persistent,
				"append-to": __props.appendTo,
				onShow: handleShowTooltip,
				onHide: _cache[2] || (_cache[2] = ($event) => setShowPicker(false))
			}, {
				content: withCtx(() => [withDirectives((openBlock(), createBlock(unref(ElColorPickerPanel), mergeProps({
					ref_key: "pickerPanelRef",
					ref: pickerPanelRef
				}, panelProps.value, {
					border: false,
					"validate-event": false,
					onKeydown: withKeys(handleEsc, ["esc"])
				}), {
					footer: withCtx(() => [createElementVNode("div", null, [__props.clearable ? (openBlock(), createBlock(unref(ElButton), {
						key: 0,
						class: normalizeClass(unref(ns).be("footer", "link-btn")),
						text: "",
						size: "small",
						onClick: clear
					}, {
						default: withCtx(() => [createTextVNode(toDisplayString(unref(t)("el.colorpicker.clear")), 1)]),
						_: 1
					}, 8, ["class"])) : createCommentVNode("v-if", true), createVNode(unref(ElButton), {
						plain: "",
						size: "small",
						class: normalizeClass(unref(ns).be("footer", "btn")),
						onClick: confirmValue
					}, {
						default: withCtx(() => [createTextVNode(toDisplayString(unref(t)("el.colorpicker.confirm")), 1)]),
						_: 1
					}, 8, ["class"])])]),
					_: 1
				}, 16)), [[
					unref(ClickOutside),
					handleClickOutside,
					triggerRef.value
				]])]),
				default: withCtx(() => [createElementVNode("div", mergeProps({
					id: unref(buttonId),
					ref_key: "triggerRef",
					ref: triggerRef
				}, _ctx.$attrs, {
					class: btnKls.value,
					role: "button",
					"aria-label": buttonAriaLabel.value,
					"aria-labelledby": buttonAriaLabelledby.value,
					"aria-description": unref(t)("el.colorpicker.description", { color: __props.modelValue || "" }),
					"aria-disabled": unref(colorDisabled),
					tabindex: unref(colorDisabled) ? void 0 : __props.tabindex,
					onKeydown: handleKeyDown,
					onFocus: _cache[0] || (_cache[0] = (...args) => unref(handleFocus) && unref(handleFocus)(...args)),
					onBlur: _cache[1] || (_cache[1] = (...args) => unref(handleBlur) && unref(handleBlur)(...args))
				}), [createElementVNode("div", {
					class: normalizeClass(unref(ns).be("picker", "trigger")),
					onClick: handleTrigger
				}, [createElementVNode("span", { class: normalizeClass([unref(ns).be("picker", "color"), unref(ns).is("alpha", __props.showAlpha)]) }, [createElementVNode("span", {
					class: normalizeClass(unref(ns).be("picker", "color-inner")),
					style: normalizeStyle({ backgroundColor: displayedColor.value })
				}, [withDirectives(createVNode(unref(ElIcon), { class: normalizeClass([unref(ns).be("picker", "icon"), unref(ns).is("icon-arrow-down")]) }, {
					default: withCtx(() => [createVNode(unref(ArrowDown))]),
					_: 1
				}, 8, ["class"]), [[vShow, __props.modelValue || showPanelColor.value]]), withDirectives(createVNode(unref(ElIcon), { class: normalizeClass([unref(ns).be("picker", "empty"), unref(ns).is("icon-close")]) }, {
					default: withCtx(() => [createVNode(unref(Close))]),
					_: 1
				}, 8, ["class"]), [[vShow, !__props.modelValue && !showPanelColor.value]])], 6)], 2)], 2)], 16, _hoisted_1$1)]),
				_: 1
			}, 8, [
				"visible",
				"popper-class",
				"popper-style",
				"teleported",
				"transition",
				"persistent",
				"append-to"
			]);
		};
	}
}));
// admin/src/views/modules/content/ContentList.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "card-header" };
var _hoisted_3 = { class: "query-area" };
var _hoisted_4 = {
	key: 0,
	class: "batch-action-bar"
};
var _hoisted_5 = { class: "batch-tip" };
var _hoisted_6 = {
	key: 1,
	class: "text-muted"
};
var _hoisted_7 = {
	key: 7,
	class: "text-muted"
};
var _hoisted_8 = { class: "pagination-area" };
var _hoisted_9 = { class: "thumb-upload-container" };
var _hoisted_10 = {
	key: 0,
	class: "thumb-preview"
};
var _hoisted_11 = { class: "thumb-actions" };
var _hoisted_12 = {
	key: 1,
	class: "thumb-placeholder"
};
var _hoisted_13 = {
	key: 0,
	class: "upload-progress"
};
var _hoisted_14 = { class: "editor-container" };
// admin/src/views/modules/content/ContentList.vue
var ContentList_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "ContentList",
	setup(__props) {
		const tableData = ref([]);
		const total = ref(0);
		const categoryList = ref([]);
		const queryForm = reactive({
			page: 1,
			limit: 10,
			catid: "",
			keyword: "",
			status: "",
			start_date: "",
			end_date: ""
		});
		const dateRange = ref(null);
		const dialogVisible = ref(false);
		const dialogTitle = ref("新增内容");
		const formRef = ref();
		ref(false);
		const uploadProgress = ref(0);
		const selectedRows = ref([]);
		const batchLoading = ref(false);
		const moveCategoryDialogVisible = ref(false);
		const addFlagDialogVisible = ref(false);
		const removeFlagDialogVisible = ref(false);
		const accessDialogVisible = ref(false);
		const submitting = ref(false);
		const shareDialogVisible = ref(false);
		const shareInfo = reactive({
			url: "",
			title: ""
		});
		const batchForm = reactive({
			ids: [],
			catid: "",
			addFlags: [],
			removeFlags: []
		});
		const accessForm = reactive({
			access_type: "free",
			group_ids: [],
			user_ids: "",
			allow_preview: true
		});
		const groupList = ref([]);
		const form = reactive({
			id: null,
			catid: 0,
			title: "",
			seo_title: "",
			color: "",
			inputtime: 0,
			updatetime: 0,
			keywords: "",
			description: "",
			click: 0,
			content: "",
			copyfrom: "",
			thumb: "",
			url: "",
			flag: "",
			status: 1,
			system: 0,
			listorder: 1,
			access_type: "free",
			access_group_ids: [],
			access_user_ids: "",
			allow_guest_preview: true,
			preview_length: 200
		});
		const flagChecks = ref([]);
		watch(flagChecks, (newVal) => {
			form.flag = newVal.join(",");
		});
		const rules = {
			title: [{
				required: true,
				message: "请输入标题",
				trigger: "blur"
			}],
			content: [{
				required: true,
				message: "请输入内容",
				trigger: "blur"
			}]
		};
		const hasFlag = (flagStr, flag) => {
			if (!flagStr) return false;
			return flagStr.split(",").includes(flag);
		};
		const getCategoryName = (catid) => {
			if (!catid) return "-";
			return categoryList.value.find((item) => item.id === catid)?.name || "-";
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
			if (dateRange.value && dateRange.value.length === 2) {
				queryForm.start_date = dateRange.value[0];
				queryForm.end_date = dateRange.value[1];
			} else {
				queryForm.start_date = "";
				queryForm.end_date = "";
			}
			try {
				const res = await request.get("/content/list", { params: queryForm });
				tableData.value = res.data.list;
				total.value = res.data.total;
			} catch (error) {
				console.error(error);
			}
		};
		const loadCategories = async () => {
			try {
				const res = await request.get("/category/all");
				categoryList.value = res.data;
			} catch (error) {
				console.error(error);
			}
		};
		const resetQuery = () => {
			queryForm.catid = "";
			queryForm.keyword = "";
			queryForm.status = "";
			queryForm.start_date = "";
			queryForm.end_date = "";
			dateRange.value = null;
			queryForm.page = 1;
			loadData();
		};
		const resetForm = () => {
			Object.assign(form, {
				id: null,
				catid: 0,
				title: "",
				seo_title: "",
				color: "",
				inputtime: 0,
				updatetime: 0,
				keywords: "",
				description: "",
				click: 0,
				content: "",
				copyfrom: "",
				thumb: "",
				url: "",
				flag: "",
				status: 1,
				system: 0,
				listorder: 1,
				access_type: "free",
				access_group_ids: [],
				access_user_ids: "",
				allow_guest_preview: true,
				preview_length: 200
			});
			flagChecks.value = [];
		};
		const handleAdd = () => {
			dialogTitle.value = "新增内容";
			resetForm();
			dialogVisible.value = true;
		};
		const handleEdit = async (row) => {
			dialogTitle.value = "编辑内容";
			Object.assign(form, row);
			flagChecks.value = row.flag ? row.flag.split(",") : [];
			try {
				const res = await request.get(`/content-access/get/content/${row.id}/content`);
				if (res.data && res.data.access_type) {
					form.access_type = res.data.access_type || "free";
					const accessValue = res.data.access_value || [];
					if (res.data.access_type === "group") form.access_group_ids = Array.isArray(accessValue) ? accessValue : typeof accessValue === "string" ? accessValue.split(",").map((id) => parseInt(id.trim())).filter((id) => !isNaN(id)) : [];
					else if (res.data.access_type === "user") form.access_user_ids = Array.isArray(accessValue) ? accessValue.join(",") : accessValue || "";
					form.allow_guest_preview = Boolean(res.data.allow_guest_preview ?? true);
					form.preview_length = Number(res.data.preview_length) || 200;
				}
			} catch (error) {
				console.log("加载权限配置失败，使用默认值", error);
			}
			dialogVisible.value = true;
		};
		const handleFormAccessTypeChange = () => {
			if (form.access_type === "group") form.access_group_ids = [];
			else if (form.access_type === "user") form.access_user_ids = "";
		};
		const handleDelete = async (row) => {
			try {
				await ElMessageBox.confirm("确定要删除吗？", "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				await request.post(`/content/delete/${row.id}`);
				ElMessage.success("删除成功");
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const beforeThumbUpload = (file) => {
			const isImage = file.type.startsWith("image/");
			const isLt10M = file.size / 1024 / 1024 < 10;
			if (!isImage) {
				ElMessage.error("只能上传图片文件！");
				return false;
			}
			if (!isLt10M) {
				ElMessage.error("图片大小不能超过 10MB！");
				return false;
			}
			return true;
		};
		const handleThumbChange = async (file) => {
			const rawFile = file.raw;
			if (!beforeThumbUpload(rawFile)) return;
			uploadProgress.value = 0;
			try {
				const formData = new FormData();
				formData.append("file", rawFile);
				const res = await request.post("/upload/image", formData, {
					headers: { "Content-Type": "multipart/form-data" },
					onUploadProgress: (progressEvent) => {
						if (progressEvent.total) uploadProgress.value = Math.round(progressEvent.loaded * 100 / progressEvent.total);
					}
				});
				if (res.code === 200 || res.code === 0) {
					form.thumb = res.data.url;
					ElMessage.success("缩略图上传成功");
				} else ElMessage.error(res.message || "上传失败");
			} catch (error) {
				ElMessage.error(error.message || "上传失败，请重试");
			} finally {
				uploadProgress.value = 0;
			}
		};
		const handleRemoveThumb = () => {
			form.thumb = "";
		};
		const handleSelectionChange = (rows) => {
			selectedRows.value = rows;
		};
		const clearSelection = () => {
			selectedRows.value = [];
		};
		const handleBatchDelete = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要删除的内容");
				return;
			}
			try {
				await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项内容吗？`, "提示", {
					confirmButtonText: "确定",
					cancelButtonText: "取消",
					type: "warning"
				});
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/content/batchDelete", { ids });
				ElMessage.success("批量删除成功");
				clearSelection();
				loadData();
			} catch (error) {
				if (error !== "cancel") console.error(error);
			}
		};
		const handleBatchMoveCategory = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要移动的内容");
				return;
			}
			if (!batchForm.catid) {
				ElMessage.warning("请选择目标分类");
				return;
			}
			batchLoading.value = true;
			try {
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/content/batchMoveCategory", {
					ids,
					catid: batchForm.catid
				});
				ElMessage.success("移动分类成功");
				moveCategoryDialogVisible.value = false;
				batchForm.catid = "";
				clearSelection();
				loadData();
			} catch (error) {
				console.error(error);
			} finally {
				batchLoading.value = false;
			}
		};
		const handleBatchAddFlag = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要增加属性的内容");
				return;
			}
			if (batchForm.addFlags.length === 0) {
				ElMessage.warning("请选择要增加的属性");
				return;
			}
			batchLoading.value = true;
			try {
				const ids = selectedRows.value.map((row) => row.id);
				for (const flag of batchForm.addFlags) await request.post("/content/batchAddFlag", {
					ids,
					flag
				});
				ElMessage.success("增加属性成功");
				addFlagDialogVisible.value = false;
				batchForm.addFlags = [];
				clearSelection();
				loadData();
			} catch (error) {
				console.error(error);
			} finally {
				batchLoading.value = false;
			}
		};
		const handleBatchRemoveFlag = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要删除属性的内容");
				return;
			}
			if (batchForm.removeFlags.length === 0) {
				ElMessage.warning("请选择要删除的属性");
				return;
			}
			batchLoading.value = true;
			try {
				const ids = selectedRows.value.map((row) => row.id);
				for (const flag of batchForm.removeFlags) await request.post("/content/batchRemoveFlag", {
					ids,
					flag
				});
				ElMessage.success("删除属性成功");
				removeFlagDialogVisible.value = false;
				batchForm.removeFlags = [];
				clearSelection();
				loadData();
			} catch (error) {
				console.error(error);
			} finally {
				batchLoading.value = false;
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) {
					submitting.value = true;
					try {
						if (form.id) await request.post(`/content/edit/${form.id}`, form);
						else await request.post("/content/add", form);
						if (form.id) await request.post("/content-access/save", {
							content_type: "content",
							target_id: form.id,
							target_type: "content",
							access_type: form.access_type || "free",
							access_value: form.access_type === "group" ? form.access_group_ids : form.access_type === "user" ? (form.access_user_ids || "").split(",").map((id) => parseInt(id.trim())).filter((id) => !isNaN(id)) : [],
							allow_guest_preview: form.access_type !== "free" ? form.allow_guest_preview : false,
							preview_length: form.access_type !== "free" ? form.preview_length : 0
						});
						ElMessage.success("操作成功");
						dialogVisible.value = false;
						loadData();
					} catch (error) {
						console.error(error);
					} finally {
						submitting.value = false;
					}
				}
			});
		};
		const handleAccessTypeChange = () => {
			if (accessForm.access_type === "group") accessForm.group_ids = [];
			else if (accessForm.access_type === "user") accessForm.user_ids = "";
		};
		const loadGroups = async () => {
			try {
				const res = await request.get("/user-group/list", { params: {
					page: 1,
					limit: 100
				} });
				groupList.value = res.data.list || [];
			} catch (error) {
				console.error("加载会员组失败", error);
			}
		};
		const handleBatchSetAccess = async () => {
			if (selectedRows.value.length === 0) {
				ElMessage.warning("请先选择要设置权限的内容");
				return;
			}
			if (accessForm.access_type === "group" && accessForm.group_ids.length === 0) {
				ElMessage.warning("请选择至少一个会员组");
				return;
			}
			if (accessForm.access_type === "user" && !accessForm.user_ids.trim()) {
				ElMessage.warning("请输入用户ID");
				return;
			}
			batchLoading.value = true;
			try {
				const ids = selectedRows.value.map((row) => row.id);
				await request.post("/content-access/batch-set", {
					content_type: "content",
					target_ids: ids,
					target_type: "content",
					access_type: accessForm.access_type,
					access_value: accessForm.access_type === "group" ? accessForm.group_ids : accessForm.access_type === "user" ? accessForm.user_ids.split(",").map((id) => parseInt(id.trim())).filter((id) => !isNaN(id)) : [],
					allow_guest_preview: accessForm.allow_preview,
					preview_length: 200
				});
				ElMessage.success("权限设置成功");
				accessDialogVisible.value = false;
				accessForm.access_type = "free";
				accessForm.group_ids = [];
				accessForm.user_ids = "";
				accessForm.allow_preview = true;
				clearSelection();
				loadData();
			} catch (error) {
				console.error(error);
			} finally {
				batchLoading.value = false;
			}
		};
		const getContentPreviewUrl = (row) => {
			return appUrl(`module/content/content-detail/${row.slug}`);
		};
		const handlePreview = (row) => {
			const url = getContentPreviewUrl(row);
			window.open(url, "_blank");
		};
		const handleCopyLink = async (row) => {
			const url = getContentPreviewUrl(row);
			try {
				await navigator.clipboard.writeText(url);
				ElMessage.success("链接已复制到剪贴板");
			} catch (error) {
				const textarea = document.createElement("textarea");
				textarea.value = url;
				textarea.style.position = "fixed";
				textarea.style.opacity = "0";
				document.body.appendChild(textarea);
				textarea.select();
				document.execCommand("copy");
				document.body.removeChild(textarea);
				ElMessage.success("链接已复制到剪贴板");
			}
		};
		/**
		* 打开分享二维码弹窗
		*
		* 调用后端 /share-url/content/{id} 获取完整的前台访问链接（域名从模块配置读取），
		* 拿到 URL 后传递给 ShareQrcodeDialog 渲染二维码。
		*/
		const handleShare = async (row) => {
			try {
				const url = (await request.get(`/share-url/content/${row.id}`)).data?.url;
				if (!url) {
					ElMessage.error("未获取到分享链接，请稍后重试");
					return;
				}
				shareInfo.url = url;
				shareInfo.title = row.title || "未命名内容";
				shareDialogVisible.value = true;
			} catch (error) {
				console.error("[ContentList] 获取分享链接失败:", error);
				ElMessage.error("生成分享链接失败，请重试");
			}
		};
		onMounted(() => {
			loadData();
			loadCategories();
			loadGroups();
		});
		onUnmounted(() => {
			dialogVisible.value = false;
		});
		return (_ctx, _cache) => {
			const _component_el_icon = ElIcon;
			const _component_el_button = ElButton;
			const _component_el_option = ElOption;
			const _component_el_select = ElSelect;
			const _component_el_form_item = ElFormItem;
			const _component_el_input = ElInput;
			const _component_el_date_picker = ElDatePicker;
			const _component_el_form = ElForm;
			const _component_el_table_column = ElTableColumn;
			const _component_el_image = ElImage;
			const _component_el_tag = ElTag;
			const _component_el_divider = ElDivider;
			const _component_el_table = ElTable;
			const _component_el_pagination = ElPagination;
			const _component_el_card = ElCard;
			const _component_el_col = ElCol;
			const _component_el_color_picker = ElColorPicker;
			const _component_el_row = ElRow;
			const _component_el_radio = ElRadio;
			const _component_el_radio_group = ElRadioGroup;
			const _component_el_input_number = ElInputNumber;
			const _component_el_upload = ElUpload;
			const _component_el_progress = ElProgress;
			const _component_el_checkbox = ElCheckbox;
			const _component_el_checkbox_group = ElCheckboxGroup;
			const _component_el_switch = ElSwitch;
			const _component_el_dialog = ElDialog;
			const _component_el_alert = ElAlert;
			const _directive_permission = resolveDirective("permission");
			return openBlock(), createElementBlock("div", _hoisted_1, [
				createVNode(_component_el_card, null, {
					header: withCtx(() => [createElementVNode("div", _hoisted_2, [_cache[46] || (_cache[46] = createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "内容管理"), createElementVNode("span", { class: "card-desc" }, "管理文章、新闻等内容发布")], -1)), withDirectives((openBlock(), createBlock(_component_el_button, {
						type: "primary",
						onClick: handleAdd
					}, {
						default: withCtx(() => [createVNode(_component_el_icon, null, {
							default: withCtx(() => [createVNode(unref(Plus))]),
							_: 1
						}), _cache[45] || (_cache[45] = createTextVNode("新增 ", -1))]),
						_: 1
					})), [[_directive_permission, "content:add"]])])]),
					default: withCtx(() => [
						createElementVNode("div", _hoisted_3, [createVNode(_component_el_form, {
							inline: true,
							model: queryForm,
							class: "query-form"
						}, {
							default: withCtx(() => [
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.catid,
										"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => queryForm.catid = $event),
										placeholder: "选择分类",
										clearable: "",
										style: { "width": "150px" }
									}, {
										default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(categoryList.value, (item) => {
											return openBlock(), createBlock(_component_el_option, {
												key: item.id,
												label: item.name,
												value: item.id
											}, null, 8, ["label", "value"]);
										}), 128))]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_input, {
										modelValue: queryForm.keyword,
										"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => queryForm.keyword = $event),
										placeholder: "搜索标题、SEO标题或关键词",
										clearable: "",
										"prefix-icon": unref(Search),
										style: { "width": "240px" }
									}, null, 8, ["modelValue", "prefix-icon"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, null, {
									default: withCtx(() => [createVNode(_component_el_select, {
										modelValue: queryForm.status,
										"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => queryForm.status = $event),
										placeholder: "状态",
										clearable: "",
										style: { "width": "110px" }
									}, {
										default: withCtx(() => [
											createVNode(_component_el_option, {
												label: "全部",
												value: ""
											}),
											createVNode(_component_el_option, {
												label: "发布",
												value: 1
											}),
											createVNode(_component_el_option, {
												label: "草稿",
												value: 0
											})
										]),
										_: 1
									}, 8, ["modelValue"])]),
									_: 1
								}),
								createVNode(_component_el_form_item, { label: "添加日期" }, {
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
										onClick: loadData
									}, {
										default: withCtx(() => [..._cache[47] || (_cache[47] = [createTextVNode("搜索", -1)])]),
										_: 1
									}), createVNode(_component_el_button, { onClick: resetQuery }, {
										default: withCtx(() => [..._cache[48] || (_cache[48] = [createTextVNode("重置", -1)])]),
										_: 1
									})]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["model"])]),
						selectedRows.value.length > 0 ? (openBlock(), createElementBlock("div", _hoisted_4, [
							createElementVNode("span", _hoisted_5, "已选择 " + toDisplayString(selectedRows.value.length) + " 项", 1),
							withDirectives((openBlock(), createBlock(_component_el_button, {
								type: "danger",
								size: "small",
								onClick: handleBatchDelete
							}, {
								default: withCtx(() => [..._cache[49] || (_cache[49] = [createTextVNode("批量删除", -1)])]),
								_: 1
							})), [[_directive_permission, "content:batchDelete"]]),
							createVNode(_component_el_button, {
								type: "primary",
								size: "small",
								onClick: _cache[4] || (_cache[4] = ($event) => moveCategoryDialogVisible.value = true)
							}, {
								default: withCtx(() => [..._cache[50] || (_cache[50] = [createTextVNode("移动分类", -1)])]),
								_: 1
							}),
							createVNode(_component_el_button, {
								type: "success",
								size: "small",
								onClick: _cache[5] || (_cache[5] = ($event) => addFlagDialogVisible.value = true)
							}, {
								default: withCtx(() => [..._cache[51] || (_cache[51] = [createTextVNode("增加属性", -1)])]),
								_: 1
							}),
							createVNode(_component_el_button, {
								type: "warning",
								size: "small",
								onClick: _cache[6] || (_cache[6] = ($event) => removeFlagDialogVisible.value = true)
							}, {
								default: withCtx(() => [..._cache[52] || (_cache[52] = [createTextVNode("删除属性", -1)])]),
								_: 1
							}),
							createVNode(_component_el_button, {
								type: "info",
								size: "small",
								onClick: _cache[7] || (_cache[7] = ($event) => accessDialogVisible.value = true)
							}, {
								default: withCtx(() => [..._cache[53] || (_cache[53] = [createTextVNode("设置权限", -1)])]),
								_: 1
							}),
							createVNode(_component_el_button, {
								size: "small",
								onClick: clearSelection
							}, {
								default: withCtx(() => [..._cache[54] || (_cache[54] = [createTextVNode("取消选择", -1)])]),
								_: 1
							})
						])) : createCommentVNode("v-if", true),
						createVNode(_component_el_table, {
							data: tableData.value,
							style: { "width": "100%" },
							stripe: "",
							onSelectionChange: handleSelectionChange
						}, {
							default: withCtx(() => [
								createVNode(_component_el_table_column, {
									type: "selection",
									width: "50",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "id",
									label: "ID",
									width: "70",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									prop: "thumb",
									label: "缩略图",
									width: "80",
									align: "center"
								}, {
									default: withCtx(({ row }) => [row.thumb ? (openBlock(), createBlock(_component_el_image, {
										key: 0,
										src: row.thumb,
										fit: "cover",
										class: "thumb-thumb",
										"preview-src-list": [row.thumb],
										"preview-teleported": ""
									}, null, 8, ["src", "preview-src-list"])) : (openBlock(), createElementBlock("span", _hoisted_6, "-"))]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "title",
									label: "标题",
									"min-width": "200",
									"show-overflow-tooltip": ""
								}, {
									default: withCtx(({ row }) => [createElementVNode("span", { style: normalizeStyle({ color: row.color || "" }) }, toDisplayString(row.title), 5)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "分类",
									width: "120"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										effect: "plain",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(getCategoryName(row.catid)), 1)]),
										_: 2
									}, 1024)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "click",
									label: "点击",
									width: "70",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									label: "标记",
									width: "180",
									align: "center"
								}, {
									default: withCtx(({ row }) => [
										hasFlag(row.flag, "1") ? (openBlock(), createBlock(_component_el_tag, {
											key: 0,
											type: "danger",
											effect: "dark",
											size: "small",
											round: "",
											style: { "margin-right": "4px" }
										}, {
											default: withCtx(() => [..._cache[55] || (_cache[55] = [createTextVNode("置顶", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										hasFlag(row.flag, "2") ? (openBlock(), createBlock(_component_el_tag, {
											key: 1,
											type: "warning",
											effect: "dark",
											size: "small",
											round: "",
											style: { "margin-right": "4px" }
										}, {
											default: withCtx(() => [..._cache[56] || (_cache[56] = [createTextVNode("头条", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										hasFlag(row.flag, "3") ? (openBlock(), createBlock(_component_el_tag, {
											key: 2,
											type: "primary",
											effect: "dark",
											size: "small",
											round: "",
											style: { "margin-right": "4px" }
										}, {
											default: withCtx(() => [..._cache[57] || (_cache[57] = [createTextVNode("特荐", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										hasFlag(row.flag, "4") ? (openBlock(), createBlock(_component_el_tag, {
											key: 3,
											type: "success",
											effect: "dark",
											size: "small",
											round: "",
											style: { "margin-right": "4px" }
										}, {
											default: withCtx(() => [..._cache[58] || (_cache[58] = [createTextVNode("推荐", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										hasFlag(row.flag, "5") ? (openBlock(), createBlock(_component_el_tag, {
											key: 4,
											type: "info",
											effect: "dark",
											size: "small",
											round: "",
											style: { "margin-right": "4px" }
										}, {
											default: withCtx(() => [..._cache[59] || (_cache[59] = [createTextVNode("热点", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										hasFlag(row.flag, "6") ? (openBlock(), createBlock(_component_el_tag, {
											key: 5,
											type: "info",
											effect: "plain",
											size: "small",
											round: "",
											style: { "margin-right": "4px" }
										}, {
											default: withCtx(() => [..._cache[60] || (_cache[60] = [createTextVNode("幻灯", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										hasFlag(row.flag, "7") ? (openBlock(), createBlock(_component_el_tag, {
											key: 6,
											type: "warning",
											effect: "plain",
											size: "small",
											round: ""
										}, {
											default: withCtx(() => [..._cache[61] || (_cache[61] = [createTextVNode("跳转", -1)])]),
											_: 1
										})) : createCommentVNode("v-if", true),
										!row.flag ? (openBlock(), createElementBlock("span", _hoisted_7, "-")) : createCommentVNode("v-if", true)
									]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "status",
									label: "状态",
									width: "90",
									align: "center"
								}, {
									default: withCtx(({ row }) => [createVNode(_component_el_tag, {
										type: row.status === 1 ? "success" : "info",
										effect: "dark",
										round: ""
									}, {
										default: withCtx(() => [createTextVNode(toDisplayString(row.status === 1 ? "发布" : "草稿"), 1)]),
										_: 2
									}, 1032, ["type"])]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									prop: "listorder",
									label: "排序",
									width: "80",
									align: "center"
								}),
								createVNode(_component_el_table_column, {
									label: "添加时间",
									width: "170"
								}, {
									default: withCtx(({ row }) => [createTextVNode(toDisplayString(formatTimestamp(row.inputtime)), 1)]),
									_: 1
								}),
								createVNode(_component_el_table_column, {
									label: "操作",
									width: "320",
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
											default: withCtx(() => [..._cache[62] || (_cache[62] = [createTextVNode("编辑", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "content:edit"]]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "success",
											size: "small",
											link: "",
											onClick: ($event) => handlePreview(row)
										}, {
											default: withCtx(() => [..._cache[63] || (_cache[63] = [createTextVNode("预览", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "warning",
											size: "small",
											link: "",
											onClick: ($event) => handleCopyLink(row)
										}, {
											default: withCtx(() => [..._cache[64] || (_cache[64] = [createTextVNode("复制链接", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										createVNode(_component_el_button, {
											type: "info",
											size: "small",
											link: "",
											onClick: ($event) => handleShare(row)
										}, {
											default: withCtx(() => [..._cache[65] || (_cache[65] = [createTextVNode("分享", -1)])]),
											_: 1
										}, 8, ["onClick"]),
										createVNode(_component_el_divider, { direction: "vertical" }),
										withDirectives((openBlock(), createBlock(_component_el_button, {
											type: "danger",
											size: "small",
											link: "",
											onClick: ($event) => handleDelete(row)
										}, {
											default: withCtx(() => [..._cache[66] || (_cache[66] = [createTextVNode("删除", -1)])]),
											_: 1
										}, 8, ["onClick"])), [[_directive_permission, "content:delete"]])
									]),
									_: 1
								})
							]),
							_: 1
						}, 8, ["data"]),
						createElementVNode("div", _hoisted_8, [createVNode(_component_el_pagination, {
							"current-page": queryForm.page,
							"onUpdate:currentPage": _cache[8] || (_cache[8] = ($event) => queryForm.page = $event),
							"page-size": queryForm.limit,
							"onUpdate:pageSize": _cache[9] || (_cache[9] = ($event) => queryForm.limit = $event),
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
				createVNode(_component_el_dialog, {
					modelValue: dialogVisible.value,
					"onUpdate:modelValue": _cache[28] || (_cache[28] = ($event) => dialogVisible.value = $event),
					title: dialogTitle.value,
					width: "1000px",
					"destroy-on-close": ""
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[27] || (_cache[27] = ($event) => dialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[82] || (_cache[82] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleSubmit,
						loading: submitting.value
					}, {
						default: withCtx(() => [..._cache[83] || (_cache[83] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: form,
						rules,
						ref_key: "formRef",
						ref: formRef,
						"label-width": "100px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [
									createVNode(_component_el_col, { span: 12 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "标题",
											prop: "title"
										}, {
											default: withCtx(() => [createVNode(_component_el_input, {
												modelValue: form.title,
												"onUpdate:modelValue": _cache[10] || (_cache[10] = ($event) => form.title = $event),
												placeholder: "请输入标题"
											}, null, 8, ["modelValue"])]),
											_: 1
										})]),
										_: 1
									}),
									createVNode(_component_el_col, { span: 6 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "标题颜色",
											prop: "color"
										}, {
											default: withCtx(() => [createVNode(_component_el_color_picker, {
												modelValue: form.color,
												"onUpdate:modelValue": _cache[11] || (_cache[11] = ($event) => form.color = $event),
												"show-alpha": ""
											}, null, 8, ["modelValue"])]),
											_: 1
										})]),
										_: 1
									}),
									createVNode(_component_el_col, { span: 6 }, {
										default: withCtx(() => [createVNode(_component_el_form_item, {
											label: "分类",
											prop: "catid"
										}, {
											default: withCtx(() => [createVNode(_component_el_select, {
												modelValue: form.catid,
												"onUpdate:modelValue": _cache[12] || (_cache[12] = ($event) => form.catid = $event),
												placeholder: "请选择分类",
												style: { "width": "100%" }
											}, {
												default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(categoryList.value, (item) => {
													return openBlock(), createBlock(_component_el_option, {
														key: item.id,
														label: item.name,
														value: item.id
													}, null, 8, ["label", "value"]);
												}), 128))]),
												_: 1
											}, 8, ["modelValue"])]),
											_: 1
										})]),
										_: 1
									})
								]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "SEO标题",
										prop: "seo_title"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.seo_title,
											"onUpdate:modelValue": _cache[13] || (_cache[13] = ($event) => form.seo_title = $event),
											placeholder: "请输入SEO标题"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "关键词",
										prop: "keywords"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.keywords,
											"onUpdate:modelValue": _cache[14] || (_cache[14] = ($event) => form.keywords = $event),
											placeholder: "请输入关键词"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "来源",
										prop: "copyfrom"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.copyfrom,
											"onUpdate:modelValue": _cache[15] || (_cache[15] = ($event) => form.copyfrom = $event),
											placeholder: "请输入来源"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 24 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "描述",
										prop: "description"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.description,
											"onUpdate:modelValue": _cache[16] || (_cache[16] = ($event) => form.description = $event),
											type: "textarea",
											rows: 3,
											placeholder: "请输入描述"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "状态",
										prop: "status"
									}, {
										default: withCtx(() => [createVNode(_component_el_radio_group, {
											modelValue: form.status,
											"onUpdate:modelValue": _cache[17] || (_cache[17] = ($event) => form.status = $event)
										}, {
											default: withCtx(() => [createVNode(_component_el_radio, { value: 1 }, {
												default: withCtx(() => [..._cache[67] || (_cache[67] = [createTextVNode("发布", -1)])]),
												_: 1
											}), createVNode(_component_el_radio, { value: 0 }, {
												default: withCtx(() => [..._cache[68] || (_cache[68] = [createTextVNode("草稿", -1)])]),
												_: 1
											})]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "排序",
										prop: "listorder"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.listorder,
											"onUpdate:modelValue": _cache[18] || (_cache[18] = ($event) => form.listorder = $event),
											min: 0,
											max: 255,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "缩略图",
								prop: "thumb"
							}, {
								default: withCtx(() => [createElementVNode("div", _hoisted_9, [createVNode(_component_el_upload, {
									class: "thumb-uploader",
									action: "#",
									"auto-upload": false,
									"show-file-list": false,
									"on-change": handleThumbChange,
									"before-upload": beforeThumbUpload,
									drag: ""
								}, {
									default: withCtx(() => [form.thumb ? (openBlock(), createElementBlock("div", _hoisted_10, [createVNode(_component_el_image, {
										src: form.thumb,
										fit: "cover",
										class: "thumb-image",
										"preview-src-list": [form.thumb]
									}, null, 8, ["src", "preview-src-list"]), createElementVNode("div", _hoisted_11, [createVNode(_component_el_button, {
										type: "primary",
										size: "small",
										onClick: withModifiers(handleRemoveThumb, ["stop"])
									}, {
										default: withCtx(() => [..._cache[69] || (_cache[69] = [createTextVNode("移除", -1)])]),
										_: 1
									})])])) : (openBlock(), createElementBlock("div", _hoisted_12, [
										createVNode(_component_el_icon, { class: "thumb-icon" }, {
											default: withCtx(() => [createVNode(unref(Plus))]),
											_: 1
										}),
										_cache[70] || (_cache[70] = createElementVNode("div", { class: "thumb-text" }, "点击或拖拽上传缩略图", -1)),
										_cache[71] || (_cache[71] = createElementVNode("div", { class: "thumb-hint" }, "支持 jpg, png, gif, webp 格式，最大 10MB", -1))
									]))]),
									_: 1
								})]), uploadProgress.value > 0 && uploadProgress.value < 100 ? (openBlock(), createElementBlock("div", _hoisted_13, [createVNode(_component_el_progress, {
									percentage: uploadProgress.value,
									"stroke-width": 6
								}, null, 8, ["percentage"])])) : createCommentVNode("v-if", true)]),
								_: 1
							}),
							createVNode(_component_el_form_item, {
								label: "内容",
								prop: "content"
							}, {
								default: withCtx(() => [createElementVNode("div", _hoisted_14, [createVNode(unref(QuillEditor), {
									content: form.content,
									"onUpdate:content": _cache[19] || (_cache[19] = ($event) => form.content = $event),
									contentType: "html",
									theme: "snow",
									toolbar: "full",
									placeholder: "请输入内容"
								}, null, 8, ["content"])])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 24 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "属性标记",
										prop: "flag"
									}, {
										default: withCtx(() => [createVNode(_component_el_checkbox_group, {
											modelValue: flagChecks.value,
											"onUpdate:modelValue": _cache[20] || (_cache[20] = ($event) => flagChecks.value = $event)
										}, {
											default: withCtx(() => [
												createVNode(_component_el_checkbox, { value: "1" }, {
													default: withCtx(() => [..._cache[72] || (_cache[72] = [createTextVNode("置顶", -1)])]),
													_: 1
												}),
												createVNode(_component_el_checkbox, { value: "2" }, {
													default: withCtx(() => [..._cache[73] || (_cache[73] = [createTextVNode("头条", -1)])]),
													_: 1
												}),
												createVNode(_component_el_checkbox, { value: "3" }, {
													default: withCtx(() => [..._cache[74] || (_cache[74] = [createTextVNode("特荐", -1)])]),
													_: 1
												}),
												createVNode(_component_el_checkbox, { value: "4" }, {
													default: withCtx(() => [..._cache[75] || (_cache[75] = [createTextVNode("推荐", -1)])]),
													_: 1
												}),
												createVNode(_component_el_checkbox, { value: "5" }, {
													default: withCtx(() => [..._cache[76] || (_cache[76] = [createTextVNode("热点", -1)])]),
													_: 1
												}),
												createVNode(_component_el_checkbox, { value: "6" }, {
													default: withCtx(() => [..._cache[77] || (_cache[77] = [createTextVNode("幻灯", -1)])]),
													_: 1
												}),
												createVNode(_component_el_checkbox, { value: "7" }, {
													default: withCtx(() => [..._cache[78] || (_cache[78] = [createTextVNode("跳转", -1)])]),
													_: 1
												})
											]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							}),
							flagChecks.value.includes("7") ? (openBlock(), createBlock(_component_el_row, {
								key: 0,
								gutter: 20
							}, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, {
										label: "跳转链接",
										prop: "url"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.url,
											"onUpdate:modelValue": _cache[21] || (_cache[21] = ($event) => form.url = $event),
											placeholder: "请输入跳转链接"
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								})]),
								_: 1
							})) : createCommentVNode("v-if", true),
							createVNode(_component_el_divider, null, {
								default: withCtx(() => [..._cache[79] || (_cache[79] = [createTextVNode("访问权限设置", -1)])]),
								_: 1
							}),
							createVNode(_component_el_row, { gutter: 20 }, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "访问类型" }, {
										default: withCtx(() => [createVNode(_component_el_select, {
											modelValue: form.access_type,
											"onUpdate:modelValue": _cache[22] || (_cache[22] = ($event) => form.access_type = $event),
											placeholder: "请选择访问类型",
											style: { "width": "100%" },
											onChange: handleFormAccessTypeChange
										}, {
											default: withCtx(() => [
												createVNode(_component_el_option, {
													label: "公开（所有人可访问）",
													value: "free"
												}),
												createVNode(_component_el_option, {
													label: "登录（需要登录）",
													value: "member"
												}),
												createVNode(_component_el_option, {
													label: "会员组（指定会员组）",
													value: "group"
												}),
												createVNode(_component_el_option, {
													label: "指定用户（指定用户ID）",
													value: "user"
												})
											]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [form.access_type === "group" ? (openBlock(), createBlock(_component_el_form_item, {
										key: 0,
										label: "会员组"
									}, {
										default: withCtx(() => [createVNode(_component_el_select, {
											modelValue: form.access_group_ids,
											"onUpdate:modelValue": _cache[23] || (_cache[23] = ($event) => form.access_group_ids = $event),
											multiple: "",
											placeholder: "请选择会员组",
											style: { "width": "100%" }
										}, {
											default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(groupList.value, (group) => {
												return openBlock(), createBlock(_component_el_option, {
													key: group.id,
													label: group.name,
													value: group.id
												}, null, 8, ["label", "value"]);
											}), 128))]),
											_: 1
										}, 8, ["modelValue"])]),
										_: 1
									})) : form.access_type === "user" ? (openBlock(), createBlock(_component_el_form_item, {
										key: 1,
										label: "用户ID"
									}, {
										default: withCtx(() => [createVNode(_component_el_input, {
											modelValue: form.access_user_ids,
											"onUpdate:modelValue": _cache[24] || (_cache[24] = ($event) => form.access_user_ids = $event),
											placeholder: "多个用逗号分隔"
										}, null, 8, ["modelValue"])]),
										_: 1
									})) : (openBlock(), createBlock(_component_el_form_item, {
										key: 2,
										label: " "
									}, {
										default: withCtx(() => [..._cache[80] || (_cache[80] = [createElementVNode("span", { style: { "color": "#909399" } }, "所有人可访问", -1)])]),
										_: 1
									}))]),
									_: 1
								})]),
								_: 1
							}),
							form.access_type !== "free" ? (openBlock(), createBlock(_component_el_row, {
								key: 1,
								gutter: 20
							}, {
								default: withCtx(() => [createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [createVNode(_component_el_form_item, { label: "允许预览" }, {
										default: withCtx(() => [createVNode(_component_el_switch, {
											modelValue: form.allow_guest_preview,
											"onUpdate:modelValue": _cache[25] || (_cache[25] = ($event) => form.allow_guest_preview = $event)
										}, null, 8, ["modelValue"])]),
										_: 1
									})]),
									_: 1
								}), createVNode(_component_el_col, { span: 12 }, {
									default: withCtx(() => [form.allow_guest_preview ? (openBlock(), createBlock(_component_el_form_item, {
										key: 0,
										label: "预览长度"
									}, {
										default: withCtx(() => [createVNode(_component_el_input_number, {
											modelValue: form.preview_length,
											"onUpdate:modelValue": _cache[26] || (_cache[26] = ($event) => form.preview_length = $event),
											min: 0,
											max: 1e3,
											style: { "width": "100%" }
										}, null, 8, ["modelValue"]), _cache[81] || (_cache[81] = createElementVNode("span", { style: {
											"margin-left": "10px",
											"color": "#909399",
											"font-size": "12px"
										} }, "字符", -1))]),
										_: 1
									})) : createCommentVNode("v-if", true)]),
									_: 1
								})]),
								_: 1
							})) : createCommentVNode("v-if", true)
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue", "title"]),
				createVNode(_component_el_dialog, {
					modelValue: moveCategoryDialogVisible.value,
					"onUpdate:modelValue": _cache[31] || (_cache[31] = ($event) => moveCategoryDialogVisible.value = $event),
					title: "移动分类",
					width: "400px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[30] || (_cache[30] = ($event) => moveCategoryDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[84] || (_cache[84] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleBatchMoveCategory,
						loading: batchLoading.value
					}, {
						default: withCtx(() => [..._cache[85] || (_cache[85] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: batchForm,
						"label-width": "80px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, { label: "目标分类" }, {
							default: withCtx(() => [createVNode(_component_el_select, {
								modelValue: batchForm.catid,
								"onUpdate:modelValue": _cache[29] || (_cache[29] = ($event) => batchForm.catid = $event),
								placeholder: "请选择分类",
								style: { "width": "100%" }
							}, {
								default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(categoryList.value, (item) => {
									return openBlock(), createBlock(_component_el_option, {
										key: item.id,
										label: item.name,
										value: item.id
									}, null, 8, ["label", "value"]);
								}), 128))]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createVNode(_component_el_dialog, {
					modelValue: addFlagDialogVisible.value,
					"onUpdate:modelValue": _cache[34] || (_cache[34] = ($event) => addFlagDialogVisible.value = $event),
					title: "增加属性",
					width: "400px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[33] || (_cache[33] = ($event) => addFlagDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[93] || (_cache[93] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleBatchAddFlag,
						loading: batchLoading.value
					}, {
						default: withCtx(() => [..._cache[94] || (_cache[94] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: batchForm,
						"label-width": "80px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, { label: "属性" }, {
							default: withCtx(() => [createVNode(_component_el_checkbox_group, {
								modelValue: batchForm.addFlags,
								"onUpdate:modelValue": _cache[32] || (_cache[32] = ($event) => batchForm.addFlags = $event)
							}, {
								default: withCtx(() => [
									createVNode(_component_el_checkbox, { value: "1" }, {
										default: withCtx(() => [..._cache[86] || (_cache[86] = [createTextVNode("置顶", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "2" }, {
										default: withCtx(() => [..._cache[87] || (_cache[87] = [createTextVNode("头条", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "3" }, {
										default: withCtx(() => [..._cache[88] || (_cache[88] = [createTextVNode("特荐", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "4" }, {
										default: withCtx(() => [..._cache[89] || (_cache[89] = [createTextVNode("推荐", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "5" }, {
										default: withCtx(() => [..._cache[90] || (_cache[90] = [createTextVNode("热点", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "6" }, {
										default: withCtx(() => [..._cache[91] || (_cache[91] = [createTextVNode("幻灯", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "7" }, {
										default: withCtx(() => [..._cache[92] || (_cache[92] = [createTextVNode("跳转", -1)])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createVNode(_component_el_dialog, {
					modelValue: removeFlagDialogVisible.value,
					"onUpdate:modelValue": _cache[37] || (_cache[37] = ($event) => removeFlagDialogVisible.value = $event),
					title: "删除属性",
					width: "400px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[36] || (_cache[36] = ($event) => removeFlagDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[102] || (_cache[102] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleBatchRemoveFlag,
						loading: batchLoading.value
					}, {
						default: withCtx(() => [..._cache[103] || (_cache[103] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_form, {
						model: batchForm,
						"label-width": "80px"
					}, {
						default: withCtx(() => [createVNode(_component_el_form_item, { label: "属性" }, {
							default: withCtx(() => [createVNode(_component_el_checkbox_group, {
								modelValue: batchForm.removeFlags,
								"onUpdate:modelValue": _cache[35] || (_cache[35] = ($event) => batchForm.removeFlags = $event)
							}, {
								default: withCtx(() => [
									createVNode(_component_el_checkbox, { value: "1" }, {
										default: withCtx(() => [..._cache[95] || (_cache[95] = [createTextVNode("置顶", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "2" }, {
										default: withCtx(() => [..._cache[96] || (_cache[96] = [createTextVNode("头条", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "3" }, {
										default: withCtx(() => [..._cache[97] || (_cache[97] = [createTextVNode("特荐", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "4" }, {
										default: withCtx(() => [..._cache[98] || (_cache[98] = [createTextVNode("推荐", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "5" }, {
										default: withCtx(() => [..._cache[99] || (_cache[99] = [createTextVNode("热点", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "6" }, {
										default: withCtx(() => [..._cache[100] || (_cache[100] = [createTextVNode("幻灯", -1)])]),
										_: 1
									}),
									createVNode(_component_el_checkbox, { value: "7" }, {
										default: withCtx(() => [..._cache[101] || (_cache[101] = [createTextVNode("跳转", -1)])]),
										_: 1
									})
								]),
								_: 1
							}, 8, ["modelValue"])]),
							_: 1
						})]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createVNode(_component_el_dialog, {
					modelValue: accessDialogVisible.value,
					"onUpdate:modelValue": _cache[43] || (_cache[43] = ($event) => accessDialogVisible.value = $event),
					title: "设置访问权限",
					width: "500px"
				}, {
					footer: withCtx(() => [createVNode(_component_el_button, { onClick: _cache[42] || (_cache[42] = ($event) => accessDialogVisible.value = false) }, {
						default: withCtx(() => [..._cache[105] || (_cache[105] = [createTextVNode("取消", -1)])]),
						_: 1
					}), createVNode(_component_el_button, {
						type: "primary",
						onClick: handleBatchSetAccess,
						loading: batchLoading.value
					}, {
						default: withCtx(() => [..._cache[106] || (_cache[106] = [createTextVNode("确定", -1)])]),
						_: 1
					}, 8, ["loading"])]),
					default: withCtx(() => [createVNode(_component_el_alert, {
						title: "为选中的内容批量设置访问权限",
						type: "info",
						closable: false,
						style: { "margin-bottom": "20px" }
					}), createVNode(_component_el_form, {
						model: accessForm,
						"label-width": "120px"
					}, {
						default: withCtx(() => [
							createVNode(_component_el_form_item, { label: "访问类型" }, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: accessForm.access_type,
									"onUpdate:modelValue": _cache[38] || (_cache[38] = ($event) => accessForm.access_type = $event),
									placeholder: "请选择访问类型",
									style: { "width": "100%" },
									onChange: handleAccessTypeChange
								}, {
									default: withCtx(() => [
										createVNode(_component_el_option, {
											label: "公开（所有人可访问）",
											value: "free"
										}),
										createVNode(_component_el_option, {
											label: "登录（需要登录）",
											value: "member"
										}),
										createVNode(_component_el_option, {
											label: "会员组（指定会员组）",
											value: "group"
										}),
										createVNode(_component_el_option, {
											label: "指定用户（指定用户ID）",
											value: "user"
										})
									]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							}),
							accessForm.access_type === "group" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 0,
								label: "会员组"
							}, {
								default: withCtx(() => [createVNode(_component_el_select, {
									modelValue: accessForm.group_ids,
									"onUpdate:modelValue": _cache[39] || (_cache[39] = ($event) => accessForm.group_ids = $event),
									multiple: "",
									placeholder: "请选择会员组",
									style: { "width": "100%" }
								}, {
									default: withCtx(() => [(openBlock(true), createElementBlock(Fragment, null, renderList(groupList.value, (group) => {
										return openBlock(), createBlock(_component_el_option, {
											key: group.id,
											label: group.name,
											value: group.id
										}, null, 8, ["label", "value"]);
									}), 128))]),
									_: 1
								}, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							accessForm.access_type === "user" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 1,
								label: "用户ID"
							}, {
								default: withCtx(() => [createVNode(_component_el_input, {
									modelValue: accessForm.user_ids,
									"onUpdate:modelValue": _cache[40] || (_cache[40] = ($event) => accessForm.user_ids = $event),
									placeholder: "请输入用户ID，多个用逗号分隔"
								}, null, 8, ["modelValue"])]),
								_: 1
							})) : createCommentVNode("v-if", true),
							accessForm.access_type !== "free" ? (openBlock(), createBlock(_component_el_form_item, {
								key: 2,
								label: "允许预览"
							}, {
								default: withCtx(() => [createVNode(_component_el_switch, {
									modelValue: accessForm.allow_preview,
									"onUpdate:modelValue": _cache[41] || (_cache[41] = ($event) => accessForm.allow_preview = $event)
								}, null, 8, ["modelValue"]), _cache[104] || (_cache[104] = createElementVNode("span", { style: {
									"margin-left": "10px",
									"color": "#909399",
									"font-size": "12px"
								} }, "开启后未登录或无权限用户可看到部分内容", -1))]),
								_: 1
							})) : createCommentVNode("v-if", true)
						]),
						_: 1
					}, 8, ["model"])]),
					_: 1
				}, 8, ["modelValue"]),
				createCommentVNode(" 分享二维码弹窗：内容分享链接通过后端 /share-url/content/{id} 动态生成 "),
				createVNode(ShareQrcodeDialog_default, {
					modelValue: shareDialogVisible.value,
					"onUpdate:modelValue": _cache[44] || (_cache[44] = ($event) => shareDialogVisible.value = $event),
					url: shareInfo.url,
					title: shareInfo.title,
					type: "content"
				}, null, 8, [
					"modelValue",
					"url",
					"title"
				])
			]);
		};
	}
}), [["__scopeId", "data-v-73cae3ee"]]);
export { ContentList_default as default };
