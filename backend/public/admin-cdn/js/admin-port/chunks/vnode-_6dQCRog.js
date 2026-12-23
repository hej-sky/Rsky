import { _n as camelize, dt as debugWarn, xn as isArray, yn as hasOwn } from "./_plugin-vue_export-helper-CkwRyMb-.js";
import { Comment, isVNode } from "vue";
// admin/node_modules/element-plus/es/utils/vue/vnode.mjs
var SCOPE = "utils/vue/vnode";
function isComment(node) {
	return isVNode(node) && node.type === Comment;
}
var getNormalizedProps = (node) => {
	if (!isVNode(node)) {
		debugWarn(SCOPE, "[getNormalizedProps] must be a VNode");
		return {};
	}
	const raw = node.props || {};
	const type = (isVNode(node.type) ? node.type.props : void 0) || {};
	const props = {};
	Object.keys(type).forEach((key) => {
		if (hasOwn(type[key], "default")) props[key] = type[key].default;
	});
	Object.keys(raw).forEach((key) => {
		props[camelize(key)] = raw[key];
	});
	return props;
};
var flattedChildren = (children) => {
	const vNodes = isArray(children) ? children : [children];
	const result = [];
	vNodes.forEach((child) => {
		if (isArray(child)) result.push(...flattedChildren(child));
		else if (isVNode(child) && child.component?.subTree) result.push(child, ...flattedChildren(child.component.subTree));
		else if (isVNode(child) && isArray(child.children)) result.push(...flattedChildren(child.children));
		else if (isVNode(child) && child.shapeFlag === 2) result.push(...flattedChildren(child.type()));
		else result.push(child);
	});
	return result;
};
export { getNormalizedProps as n, isComment as r, flattedChildren as t };
