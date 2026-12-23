import { i as EVENT_CODE, n as getEventCode } from "./event-BGLU6Opj.js";
import { d as useIntersectionObserver, u as useEventListener } from "./raf-C16XFPqs.js";
import { A as useZIndex, C as withInstall, Dn as isString, F as useLocale, J as clamp, P as useNamespace, St as isNumber, Tt as isWindow, X as isClient, _ as ElIcon, bt as isElement, ct as useThrottleFn, ht as definePropType, kt as fromPairs, ln as isObject, mt as buildProps, vt as keysOf, xn as isArray } from "./_plugin-vue_export-helper-CkwRyMb-.js";
import { o as debounce } from "./css-BGORkg9Z.js";
import { t as useAttrs$1 } from "./use-attrs-Y0ZLRb43.js";
import { n as getScrollContainer } from "./scroll-CSnaRYCy.js";
import { t as useLockscreen } from "./use-lockscreen-_pCxKo_9.js";
import { i as focus_trap_default$1 } from "./tooltip-Cv38GJ6g.js";
import { t as mutable } from "./typescript-Uxumxbdf.js";
import { Fragment, Teleport, Transition, computed, createBlock, createCommentVNode, createElementBlock, createElementVNode, createSlots, createTextVNode, createVNode, defineComponent, effectScope, guardReactiveProps, markRaw, mergeProps, nextTick, normalizeClass, normalizeProps, normalizeStyle, onMounted, openBlock, ref, renderSlot, resolveDynamicComponent, shallowRef, toDisplayString, unref, useAttrs, watch, withCtx, withModifiers } from "vue";
import { ArrowLeft, ArrowRight, Close, FullScreen, RefreshLeft, RefreshRight, ScaleToOriginal, ZoomIn, ZoomOut } from "@element-plus/icons-vue";
// admin/node_modules/lodash-es/throttle.js
/** Error message constants. */
var FUNC_ERROR_TEXT = "Expected a function";
/**
* Creates a throttled function that only invokes `func` at most once per
* every `wait` milliseconds. The throttled function comes with a `cancel`
* method to cancel delayed `func` invocations and a `flush` method to
* immediately invoke them. Provide `options` to indicate whether `func`
* should be invoked on the leading and/or trailing edge of the `wait`
* timeout. The `func` is invoked with the last arguments provided to the
* throttled function. Subsequent calls to the throttled function return the
* result of the last `func` invocation.
*
* **Note:** If `leading` and `trailing` options are `true`, `func` is
* invoked on the trailing edge of the timeout only if the throttled function
* is invoked more than once during the `wait` timeout.
*
* If `wait` is `0` and `leading` is `false`, `func` invocation is deferred
* until to the next tick, similar to `setTimeout` with a timeout of `0`.
*
* See [David Corbacho's article](https://css-tricks.com/debouncing-throttling-explained-examples/)
* for details over the differences between `_.throttle` and `_.debounce`.
*
* @static
* @memberOf _
* @since 0.1.0
* @category Function
* @param {Function} func The function to throttle.
* @param {number} [wait=0] The number of milliseconds to throttle invocations to.
* @param {Object} [options={}] The options object.
* @param {boolean} [options.leading=true]
*  Specify invoking on the leading edge of the timeout.
* @param {boolean} [options.trailing=true]
*  Specify invoking on the trailing edge of the timeout.
* @returns {Function} Returns the new throttled function.
* @example
*
* // Avoid excessively updating the position while scrolling.
* jQuery(window).on('scroll', _.throttle(updatePosition, 100));
*
* // Invoke `renewToken` when the click event is fired, but not more than once every 5 minutes.
* var throttled = _.throttle(renewToken, 300000, { 'trailing': false });
* jQuery(element).on('click', throttled);
*
* // Cancel the trailing throttled invocation.
* jQuery(window).on('popstate', throttled.cancel);
*/
function throttle(func, wait, options) {
	var leading = true, trailing = true;
	if (typeof func != "function") throw new TypeError(FUNC_ERROR_TEXT);
	if (isObject(options)) {
		leading = "leading" in options ? !!options.leading : leading;
		trailing = "trailing" in options ? !!options.trailing : trailing;
	}
	return debounce(func, wait, {
		"leading": leading,
		"maxWait": wait,
		"trailing": trailing
	});
}
// admin/node_modules/element-plus/es/components/image/src/image.mjs
/**
* @deprecated Removed after 3.0.0, Use `ImageProps` instead.
*/
var imageProps = buildProps({
	/**
	* @description when enabling preview, use this flag to control whether clicking on backdrop can exit preview mode.
	*/
	hideOnClickModal: Boolean,
	/**
	* @description image source, same as native.
	*/
	src: {
		type: String,
		default: ""
	},
	/**
	* @description indicate how the image should be resized to fit its container, same as [object-fit](https://developer.mozilla.org/en-US/docs/Web/CSS/object-fit).
	*/
	fit: {
		type: String,
		values: [
			"",
			"contain",
			"cover",
			"fill",
			"none",
			"scale-down"
		],
		default: ""
	},
	/**
	* @description Indicates how the browser should load the image, same as [native](https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img#loading)
	*/
	loading: {
		type: String,
		values: ["eager", "lazy"]
	},
	/**
	* @description whether to use lazy load.
	*/
	lazy: Boolean,
	/**
	* @description the container to add scroll listener when using lazy load.
	*/
	scrollContainer: { type: definePropType([String, Object]) },
	/**
	* @description allow big image preview.
	*/
	previewSrcList: {
		type: definePropType(Array),
		default: () => mutable([])
	},
	/**
	* @description whether to append image-viewer to body. A nested parent element attribute transform should have this attribute set to `true`.
	*/
	previewTeleported: Boolean,
	/**
	* @description set image preview z-index.
	*/
	zIndex: { type: Number },
	/**
	* @description initial preview image index, less than the length of `url-list`.
	*/
	initialIndex: {
		type: Number,
		default: 0
	},
	/**
	* @description whether the viewer preview is infinite.
	*/
	infinite: {
		type: Boolean,
		default: true
	},
	/**
	* @description whether the image-viewer can be closed by pressing ESC.
	*/
	closeOnPressEscape: {
		type: Boolean,
		default: true
	},
	/**
	* @description the zoom rate of the image viewer zoom event
	*/
	zoomRate: {
		type: Number,
		default: 1.2
	},
	/**
	* @description preview image scale.
	*/
	scale: {
		type: Number,
		default: 1
	},
	/**
	* @description the min scale of the image viewer zoom event.
	*/
	minScale: {
		type: Number,
		default: .2
	},
	/**
	* @description the max scale of the image viewer zoom event.
	*/
	maxScale: {
		type: Number,
		default: 7
	},
	/**
	* @description show preview image progress content.
	*/
	showProgress: Boolean,
	/**
	* @description set HTML attribute: crossorigin.
	*/
	crossorigin: { type: definePropType(String) }
});
var imageEmits = {
	load: (evt) => evt instanceof Event,
	error: (evt) => evt instanceof Event,
	switch: (val) => isNumber(val),
	close: () => true,
	show: () => true
};
// admin/node_modules/element-plus/es/components/image-viewer/src/image-viewer.mjs
/**
* @deprecated Removed after 3.0.0, Use `ImageViewerProps` instead.
*/
var imageViewerProps = buildProps({
	/**
	* @description preview link list.
	*/
	urlList: {
		type: definePropType(Array),
		default: () => mutable([])
	},
	/**
	* @description preview backdrop z-index.
	*/
	zIndex: { type: Number },
	/**
	* @description the initial preview image index, less than or equal to the length of `url-list`.
	*/
	initialIndex: {
		type: Number,
		default: 0
	},
	/**
	* @description whether preview is infinite.
	*/
	infinite: {
		type: Boolean,
		default: true
	},
	/**
	* @description whether user can emit close event when clicking backdrop.
	*/
	hideOnClickModal: Boolean,
	/**
	* @description whether to append image itself to body. A nested parent element attribute transform should have this attribute set to `true`.
	*/
	teleported: Boolean,
	/**
	* @description whether the image-viewer can be closed by pressing ESC.
	*/
	closeOnPressEscape: {
		type: Boolean,
		default: true
	},
	/**
	* @description the zoom rate of the image viewer zoom event.
	*/
	zoomRate: {
		type: Number,
		default: 1.2
	},
	/**
	* @description preview image scale.
	*/
	scale: {
		type: Number,
		default: 1
	},
	/**
	* @description the min scale of the image viewer zoom event.
	*/
	minScale: {
		type: Number,
		default: .2
	},
	/**
	* @description the max scale of the image viewer zoom event.
	*/
	maxScale: {
		type: Number,
		default: 7
	},
	/**
	* @description show preview image progress content.
	*/
	showProgress: Boolean,
	/**
	* @description set HTML attribute: crossorigin.
	*/
	crossorigin: { type: definePropType(String) }
});
var imageViewerEmits = {
	close: () => true,
	error: (evt) => evt instanceof Event,
	switch: (index) => isNumber(index),
	rotate: (deg) => isNumber(deg)
};
// admin/node_modules/element-plus/es/components/image-viewer/src/image-viewer.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1$1 = ["src", "crossorigin"];
// admin/node_modules/element-plus/es/components/image-viewer/index.mjs
var ElImageViewer = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElImageViewer",
	__name: "image-viewer",
	props: imageViewerProps,
	emits: imageViewerEmits,
	setup(__props, { expose: __expose, emit: __emit }) {
		const modes = {
			CONTAIN: {
				name: "contain",
				icon: markRaw(FullScreen)
			},
			ORIGINAL: {
				name: "original",
				icon: markRaw(ScaleToOriginal)
			}
		};
		const props = __props;
		const emit = __emit;
		let stopWheelListener;
		const { t } = useLocale();
		const ns = useNamespace("image-viewer");
		const { nextZIndex } = useZIndex();
		const wrapper = ref();
		const imgRef = ref();
		const scopeEventListener = effectScope();
		const scaleClamped = computed(() => {
			const { scale, minScale, maxScale } = props;
			return clamp(scale, minScale, maxScale);
		});
		const loading = ref(true);
		const loadError = ref(false);
		const visible = ref(false);
		const activeIndex = ref(props.initialIndex);
		const mode = shallowRef(modes.CONTAIN);
		const transform = ref({
			scale: scaleClamped.value,
			deg: 0,
			offsetX: 0,
			offsetY: 0,
			enableTransition: false
		});
		const zIndex = ref(props.zIndex ?? nextZIndex());
		useLockscreen(visible, { ns });
		const isSingle = computed(() => {
			const { urlList } = props;
			return urlList.length <= 1;
		});
		const isFirst = computed(() => activeIndex.value === 0);
		const isLast = computed(() => activeIndex.value === props.urlList.length - 1);
		const currentImg = computed(() => props.urlList[activeIndex.value]);
		const arrowPrevKls = computed(() => [
			ns.e("btn"),
			ns.e("prev"),
			ns.is("disabled", !props.infinite && isFirst.value)
		]);
		const arrowNextKls = computed(() => [
			ns.e("btn"),
			ns.e("next"),
			ns.is("disabled", !props.infinite && isLast.value)
		]);
		const imgStyle = computed(() => {
			const { scale, deg, offsetX, offsetY, enableTransition } = transform.value;
			let translateX = offsetX / scale;
			let translateY = offsetY / scale;
			const radian = deg * Math.PI / 180;
			const cosRadian = Math.cos(radian);
			const sinRadian = Math.sin(radian);
			translateX = translateX * cosRadian + translateY * sinRadian;
			translateY = translateY * cosRadian - offsetX / scale * sinRadian;
			const style = {
				transform: `scale(${scale}) rotate(${deg}deg) translate(${translateX}px, ${translateY}px)`,
				transition: enableTransition ? "transform .3s" : ""
			};
			if (mode.value.name === modes.CONTAIN.name) style.maxWidth = style.maxHeight = "100%";
			return style;
		});
		const progress = computed(() => `${activeIndex.value + 1} / ${props.urlList.length}`);
		function hide() {
			unregisterEventListener();
			stopWheelListener?.();
			visible.value = false;
			emit("close");
		}
		function registerEventListener() {
			const keydownHandler = throttle((e) => {
				switch (getEventCode(e)) {
					case EVENT_CODE.esc:
						props.closeOnPressEscape && hide();
						break;
					case EVENT_CODE.space:
						toggleMode();
						break;
					case EVENT_CODE.left:
						prev();
						break;
					case EVENT_CODE.up:
						handleActions("zoomIn");
						break;
					case EVENT_CODE.right:
						next();
						break;
					case EVENT_CODE.down: handleActions("zoomOut");
				}
			});
			const mousewheelHandler = throttle((e) => {
				handleActions((e.deltaY || e.deltaX) < 0 ? "zoomIn" : "zoomOut", {
					zoomRate: props.zoomRate,
					enableTransition: false
				});
			});
			scopeEventListener.run(() => {
				useEventListener(document, "keydown", keydownHandler);
				useEventListener(wrapper, "wheel", mousewheelHandler);
			});
		}
		function unregisterEventListener() {
			scopeEventListener.stop();
		}
		function handleImgLoad() {
			loading.value = false;
		}
		function handleImgError(e) {
			loadError.value = true;
			loading.value = false;
			emit("error", e);
			e.target.alt = t("el.image.error");
		}
		function handleMouseDown(e) {
			if (loading.value || e.button !== 0 || !wrapper.value) return;
			transform.value.enableTransition = false;
			const { offsetX, offsetY } = transform.value;
			const startX = e.pageX;
			const startY = e.pageY;
			const dragHandler = throttle((ev) => {
				transform.value = {
					...transform.value,
					offsetX: offsetX + ev.pageX - startX,
					offsetY: offsetY + ev.pageY - startY
				};
			});
			const removeMousemove = useEventListener(document, "mousemove", dragHandler);
			const removeMouseup = useEventListener(document, "mouseup", () => {
				removeMousemove();
				removeMouseup();
			});
			e.preventDefault();
		}
		function handleTouchStart(e) {
			if (loading.value || !wrapper.value || e.touches.length !== 1) return;
			transform.value.enableTransition = false;
			const { offsetX, offsetY } = transform.value;
			const { pageX: startX, pageY: startY } = e.touches[0];
			const dragHandler = throttle((ev) => {
				const targetTouch = ev.touches[0];
				transform.value = {
					...transform.value,
					offsetX: offsetX + targetTouch.pageX - startX,
					offsetY: offsetY + targetTouch.pageY - startY
				};
			});
			const removeTouchmove = useEventListener(document, "touchmove", dragHandler);
			const removeTouchend = useEventListener(document, "touchend", () => {
				removeTouchmove();
				removeTouchend();
			});
			e.preventDefault();
		}
		function reset() {
			transform.value = {
				scale: scaleClamped.value,
				deg: 0,
				offsetX: 0,
				offsetY: 0,
				enableTransition: false
			};
		}
		function toggleMode() {
			if (loading.value || loadError.value) return;
			const modeNames = keysOf(modes);
			const modeValues = Object.values(modes);
			const currentMode = mode.value.name;
			const nextIndex = (modeValues.findIndex((i) => i.name === currentMode) + 1) % modeNames.length;
			mode.value = modes[modeNames[nextIndex]];
			reset();
		}
		function setActiveItem(index) {
			loadError.value = false;
			const len = props.urlList.length;
			activeIndex.value = (index + len) % len;
		}
		function prev() {
			if (isFirst.value && !props.infinite) return;
			setActiveItem(activeIndex.value - 1);
		}
		function next() {
			if (isLast.value && !props.infinite) return;
			setActiveItem(activeIndex.value + 1);
		}
		function handleActions(action, options = {}) {
			if (loading.value || loadError.value) return;
			const { minScale, maxScale } = props;
			const { zoomRate, rotateDeg, enableTransition } = {
				zoomRate: props.zoomRate,
				rotateDeg: 90,
				enableTransition: true,
				...options
			};
			switch (action) {
				case "zoomOut":
					if (transform.value.scale > minScale) transform.value.scale = Number.parseFloat((transform.value.scale / zoomRate).toFixed(3));
					break;
				case "zoomIn":
					if (transform.value.scale < maxScale) transform.value.scale = Number.parseFloat((transform.value.scale * zoomRate).toFixed(3));
					break;
				case "clockwise":
					transform.value.deg += rotateDeg;
					emit("rotate", transform.value.deg);
					break;
				case "anticlockwise":
					transform.value.deg -= rotateDeg;
					emit("rotate", transform.value.deg);
			}
			transform.value.enableTransition = enableTransition;
		}
		function onFocusoutPrevented(event) {
			if (event.detail?.focusReason === "pointer") event.preventDefault();
		}
		function onCloseRequested() {
			if (props.closeOnPressEscape) hide();
		}
		function wheelHandler(e) {
			if (!e.ctrlKey) return;
			if (e.deltaY < 0) {
				e.preventDefault();
				return false;
			} else if (e.deltaY > 0) {
				e.preventDefault();
				return false;
			}
		}
		watch(() => scaleClamped.value, (val) => {
			transform.value.scale = val;
		});
		watch(currentImg, () => {
			nextTick(() => {
				if (!imgRef.value?.complete) loading.value = true;
			});
		});
		watch(activeIndex, (val) => {
			reset();
			emit("switch", val);
		});
		onMounted(() => {
			visible.value = true;
			registerEventListener();
			stopWheelListener = useEventListener("wheel", wheelHandler, { passive: false });
		});
		__expose({ 
		/**
		* @description manually switch image
		*/
setActiveItem });
		return (_ctx, _cache) => {
			return openBlock(), createBlock(Teleport, {
				to: "body",
				disabled: !__props.teleported
			}, [createVNode(Transition, {
				name: "viewer-fade",
				appear: ""
			}, {
				default: withCtx(() => [createElementVNode("div", {
					ref_key: "wrapper",
					ref: wrapper,
					tabindex: -1,
					class: normalizeClass(unref(ns).e("wrapper")),
					style: normalizeStyle({ zIndex: zIndex.value })
				}, [createVNode(unref(focus_trap_default$1), {
					loop: "",
					trapped: "",
					"focus-trap-el": wrapper.value,
					"focus-start-el": "container",
					onFocusoutPrevented,
					onReleaseRequested: onCloseRequested
				}, {
					default: withCtx(() => [
						createElementVNode("div", {
							class: normalizeClass(unref(ns).e("mask")),
							onClick: _cache[0] || (_cache[0] = withModifiers(($event) => __props.hideOnClickModal && hide(), ["self"]))
						}, null, 2),
						createCommentVNode(" CLOSE "),
						createElementVNode("span", {
							class: normalizeClass([unref(ns).e("btn"), unref(ns).e("close")]),
							onClick: hide
						}, [createVNode(unref(ElIcon), null, {
							default: withCtx(() => [createVNode(unref(Close))]),
							_: 1
						})], 2),
						createCommentVNode(" ARROW "),
						!isSingle.value ? (openBlock(), createElementBlock(Fragment, { key: 0 }, [createElementVNode("span", {
							class: normalizeClass(arrowPrevKls.value),
							onClick: prev
						}, [createVNode(unref(ElIcon), null, {
							default: withCtx(() => [createVNode(unref(ArrowLeft))]),
							_: 1
						})], 2), createElementVNode("span", {
							class: normalizeClass(arrowNextKls.value),
							onClick: next
						}, [createVNode(unref(ElIcon), null, {
							default: withCtx(() => [createVNode(unref(ArrowRight))]),
							_: 1
						})], 2)], 64)) : createCommentVNode("v-if", true),
						_ctx.$slots.progress || __props.showProgress ? (openBlock(), createElementBlock("div", {
							key: 1,
							class: normalizeClass([unref(ns).e("btn"), unref(ns).e("progress")])
						}, [renderSlot(_ctx.$slots, "progress", {
							activeIndex: activeIndex.value,
							total: __props.urlList.length
						}, () => [createTextVNode(toDisplayString(progress.value), 1)])], 2)) : createCommentVNode("v-if", true),
						createCommentVNode(" ACTIONS "),
						createElementVNode("div", { class: normalizeClass([unref(ns).e("btn"), unref(ns).e("actions")]) }, [createElementVNode("div", { class: normalizeClass(unref(ns).e("actions__inner")) }, [renderSlot(_ctx.$slots, "toolbar", {
							actions: handleActions,
							prev,
							next,
							reset: toggleMode,
							activeIndex: activeIndex.value,
							setActiveItem
						}, () => [
							createVNode(unref(ElIcon), { onClick: _cache[1] || (_cache[1] = ($event) => handleActions("zoomOut")) }, {
								default: withCtx(() => [createVNode(unref(ZoomOut))]),
								_: 1
							}),
							createVNode(unref(ElIcon), { onClick: _cache[2] || (_cache[2] = ($event) => handleActions("zoomIn")) }, {
								default: withCtx(() => [createVNode(unref(ZoomIn))]),
								_: 1
							}),
							createElementVNode("i", { class: normalizeClass(unref(ns).e("actions__divider")) }, null, 2),
							createVNode(unref(ElIcon), { onClick: toggleMode }, {
								default: withCtx(() => [(openBlock(), createBlock(resolveDynamicComponent(mode.value.icon)))]),
								_: 1
							}),
							createElementVNode("i", { class: normalizeClass(unref(ns).e("actions__divider")) }, null, 2),
							createVNode(unref(ElIcon), { onClick: _cache[3] || (_cache[3] = ($event) => handleActions("anticlockwise")) }, {
								default: withCtx(() => [createVNode(unref(RefreshLeft))]),
								_: 1
							}),
							createVNode(unref(ElIcon), { onClick: _cache[4] || (_cache[4] = ($event) => handleActions("clockwise")) }, {
								default: withCtx(() => [createVNode(unref(RefreshRight))]),
								_: 1
							})
						])], 2)], 2),
						createCommentVNode(" CANVAS "),
						createElementVNode("div", { class: normalizeClass(unref(ns).e("canvas")) }, [loadError.value && _ctx.$slots["viewer-error"] ? renderSlot(_ctx.$slots, "viewer-error", {
							key: 0,
							activeIndex: activeIndex.value,
							src: currentImg.value
						}) : (openBlock(), createElementBlock("img", {
							ref_key: "imgRef",
							ref: imgRef,
							key: currentImg.value,
							src: currentImg.value,
							style: normalizeStyle(imgStyle.value),
							class: normalizeClass([unref(ns).e("img"), unref(ns).is("loading", loading.value && !!_ctx.$slots["viewer-placeholder"])]),
							crossorigin: __props.crossorigin,
							onLoad: handleImgLoad,
							onError: handleImgError,
							onMousedown: handleMouseDown,
							onTouchstart: handleTouchStart
						}, null, 46, _hoisted_1$1)), loading.value && _ctx.$slots["viewer-placeholder"] ? (openBlock(), createElementBlock("div", {
							key: 2,
							class: normalizeClass(unref(ns).e("placeholder"))
						}, [renderSlot(_ctx.$slots, "viewer-placeholder", {
							activeIndex: activeIndex.value,
							src: currentImg.value
						})], 2)) : createCommentVNode("v-if", true)], 2),
						renderSlot(_ctx.$slots, "default")
					]),
					_: 3
				}, 8, ["focus-trap-el"])], 6)]),
				_: 3
			})], 8, ["disabled"]);
		};
	}
}));
// admin/node_modules/element-plus/es/components/image/src/image.vue_vue_type_script_setup_true_lang.mjs
var _hoisted_1 = [
	"src",
	"loading",
	"crossorigin"
];
var _hoisted_2 = { key: 0 };
// admin/node_modules/element-plus/es/components/image/index.mjs
var ElImage = withInstall(/* @__PURE__ */ defineComponent({
	name: "ElImage",
	inheritAttrs: false,
	__name: "image",
	props: imageProps,
	emits: imageEmits,
	setup(__props, { expose: __expose, emit: __emit }) {
		const props = __props;
		const emit = __emit;
		const { t } = useLocale();
		const ns = useNamespace("image");
		const rawAttrs = useAttrs();
		const containerAttrs = computed(() => {
			return fromPairs(Object.entries(rawAttrs).filter(([key]) => /^(data-|on[A-Z])/i.test(key) || ["id", "style"].includes(key)));
		});
		const imgAttrs = useAttrs$1({
			excludeListeners: true,
			excludeKeys: computed(() => {
				return Object.keys(containerAttrs.value);
			})
		});
		const imageSrc = ref();
		const hasLoadError = ref(false);
		const isLoading = ref(true);
		const showViewer = ref(false);
		const container = ref();
		const _scrollContainer = ref();
		const supportLoading = isClient && "loading" in HTMLImageElement.prototype;
		let stopScrollListener;
		const imageKls = computed(() => [
			ns.e("inner"),
			preview.value && ns.e("preview"),
			isLoading.value && ns.is("loading")
		]);
		const imageStyle = computed(() => {
			const { fit } = props;
			if (isClient && fit) return { objectFit: fit };
			return {};
		});
		const preview = computed(() => {
			const { previewSrcList } = props;
			return isArray(previewSrcList) && previewSrcList.length > 0;
		});
		const imageIndex = computed(() => {
			const { previewSrcList, initialIndex } = props;
			let previewIndex = initialIndex;
			if (initialIndex > previewSrcList.length - 1) previewIndex = 0;
			return previewIndex;
		});
		const isManual = computed(() => {
			if (props.loading === "eager") return false;
			return !supportLoading && props.loading === "lazy" || props.lazy;
		});
		const loadImage = () => {
			if (!isClient) return;
			isLoading.value = true;
			hasLoadError.value = false;
			imageSrc.value = props.src;
		};
		function handleLoad(event) {
			isLoading.value = false;
			hasLoadError.value = false;
			emit("load", event);
		}
		function handleError(event) {
			isLoading.value = false;
			hasLoadError.value = true;
			emit("error", event);
		}
		function handleLazyLoad(isIntersecting) {
			if (isIntersecting) {
				loadImage();
				removeLazyLoadListener();
			}
		}
		const lazyLoadHandler = useThrottleFn(handleLazyLoad, 200, true);
		async function addLazyLoadListener() {
			if (!isClient) return;
			await nextTick();
			const { scrollContainer } = props;
			if (isElement(scrollContainer)) _scrollContainer.value = scrollContainer;
			else if (isString(scrollContainer) && scrollContainer !== "") _scrollContainer.value = document.querySelector(scrollContainer) ?? void 0;
			else if (container.value) {
				const scrollContainer = getScrollContainer(container.value);
				_scrollContainer.value = isWindow(scrollContainer) ? void 0 : scrollContainer;
			}
			const { stop } = useIntersectionObserver(container, ([entry]) => {
				lazyLoadHandler(entry.isIntersecting);
			}, { root: _scrollContainer });
			stopScrollListener = stop;
		}
		function removeLazyLoadListener() {
			if (!isClient || !lazyLoadHandler) return;
			stopScrollListener?.();
			_scrollContainer.value = void 0;
			stopScrollListener = void 0;
		}
		function clickHandler() {
			if (!preview.value) return;
			showViewer.value = true;
			emit("show");
		}
		function closeViewer() {
			showViewer.value = false;
			emit("close");
		}
		function switchViewer(val) {
			emit("switch", val);
		}
		watch(() => props.src, () => {
			if (isManual.value) {
				isLoading.value = true;
				hasLoadError.value = false;
				removeLazyLoadListener();
				addLazyLoadListener();
			} else loadImage();
		});
		onMounted(() => {
			if (isManual.value) addLazyLoadListener();
			else loadImage();
		});
		__expose({ 
		/** @description manually open preview */
showPreview: clickHandler });
		return (_ctx, _cache) => {
			return openBlock(), createElementBlock("div", mergeProps({
				ref_key: "container",
				ref: container
			}, containerAttrs.value, { class: [unref(ns).b(), _ctx.$attrs.class] }), [hasLoadError.value ? renderSlot(_ctx.$slots, "error", { key: 0 }, () => [createElementVNode("div", { class: normalizeClass(unref(ns).e("error")) }, toDisplayString(unref(t)("el.image.error")), 3)]) : (openBlock(), createElementBlock(Fragment, { key: 1 }, [imageSrc.value !== void 0 ? (openBlock(), createElementBlock("img", mergeProps({ key: 0 }, unref(imgAttrs), {
				src: imageSrc.value,
				loading: __props.loading,
				style: imageStyle.value,
				class: imageKls.value,
				crossorigin: __props.crossorigin,
				onClick: clickHandler,
				onLoad: handleLoad,
				onError: handleError
			}), null, 16, _hoisted_1)) : createCommentVNode("v-if", true), isLoading.value ? (openBlock(), createElementBlock("div", {
				key: 1,
				class: normalizeClass(unref(ns).e("wrapper"))
			}, [renderSlot(_ctx.$slots, "placeholder", {}, () => [createElementVNode("div", { class: normalizeClass(unref(ns).e("placeholder")) }, null, 2)])], 2)) : createCommentVNode("v-if", true)], 64)), preview.value ? (openBlock(), createElementBlock(Fragment, { key: 2 }, [showViewer.value ? (openBlock(), createBlock(unref(ElImageViewer), {
				key: 0,
				"z-index": __props.zIndex,
				"initial-index": imageIndex.value,
				infinite: __props.infinite,
				"zoom-rate": __props.zoomRate,
				"min-scale": __props.minScale,
				"max-scale": __props.maxScale,
				"show-progress": __props.showProgress,
				"url-list": __props.previewSrcList,
				scale: __props.scale,
				crossorigin: __props.crossorigin,
				"hide-on-click-modal": __props.hideOnClickModal,
				teleported: __props.previewTeleported,
				"close-on-press-escape": __props.closeOnPressEscape,
				onClose: closeViewer,
				onSwitch: switchViewer
			}, createSlots({
				toolbar: withCtx((toolbar) => [renderSlot(_ctx.$slots, "toolbar", normalizeProps(guardReactiveProps(toolbar)))]),
				default: withCtx(() => [_ctx.$slots.viewer ? (openBlock(), createElementBlock("div", _hoisted_2, [renderSlot(_ctx.$slots, "viewer")])) : createCommentVNode("v-if", true)]),
				_: 2
			}, [
				_ctx.$slots.progress ? {
					name: "progress",
					fn: withCtx((progress) => [renderSlot(_ctx.$slots, "progress", normalizeProps(guardReactiveProps(progress)))]),
					key: "0"
				} : void 0,
				_ctx.$slots["viewer-placeholder"] ? {
					name: "viewer-placeholder",
					fn: withCtx((viewerPlaceholder) => [renderSlot(_ctx.$slots, "viewer-placeholder", normalizeProps(guardReactiveProps(viewerPlaceholder)))]),
					key: "1"
				} : void 0,
				_ctx.$slots["viewer-error"] ? {
					name: "viewer-error",
					fn: withCtx((viewerError) => [renderSlot(_ctx.$slots, "viewer-error", normalizeProps(guardReactiveProps(viewerError)))]),
					key: "2"
				} : void 0
			]), 1032, [
				"z-index",
				"initial-index",
				"infinite",
				"zoom-rate",
				"min-scale",
				"max-scale",
				"show-progress",
				"url-list",
				"scale",
				"crossorigin",
				"hide-on-click-modal",
				"teleported",
				"close-on-press-escape"
			])) : createCommentVNode("v-if", true)], 64)) : createCommentVNode("v-if", true)], 16);
		};
	}
}));
export { ElImage as t };
