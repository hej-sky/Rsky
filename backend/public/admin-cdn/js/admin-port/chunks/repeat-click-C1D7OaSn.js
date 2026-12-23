import { Cn as isFunction } from "./_plugin-vue_export-helper-CkwRyMb-.js";
// admin/node_modules/element-plus/es/directives/repeat-click/index.mjs
var SCOPE = "_RepeatClick";
var vRepeatClick = {
	beforeMount(el, binding) {
		const value = binding.value;
		const { interval = 100, delay = 600 } = isFunction(value) ? {} : value;
		let intervalId;
		let delayId;
		const handler = () => isFunction(value) ? value() : value.handler();
		const clear = () => {
			if (delayId) {
				clearTimeout(delayId);
				delayId = void 0;
			}
			if (intervalId) {
				clearInterval(intervalId);
				intervalId = void 0;
			}
		};
		const start = (evt) => {
			if (evt.button !== 0) return;
			clear();
			handler();
			document.addEventListener("mouseup", clear, {
				once: true,
				capture: true
			});
			delayId = setTimeout(() => {
				intervalId = setInterval(() => {
					handler();
				}, interval);
			}, delay);
		};
		el[SCOPE] = {
			start,
			clear
		};
		el.addEventListener("mousedown", start);
	},
	unmounted(el) {
		if (!el[SCOPE]) return;
		const { start, clear } = el[SCOPE];
		if (start) el.removeEventListener("mousedown", start);
		if (clear) {
			clear();
			document.removeEventListener("mouseup", clear, true);
		}
		el[SCOPE] = null;
	}
};
export { vRepeatClick as t };
