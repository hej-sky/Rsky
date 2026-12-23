import { vn as capitalize$1 } from "./_plugin-vue_export-helper-CkwRyMb-.js";
// admin/node_modules/element-plus/es/utils/strings.mjs
/**
* fork from {@link https://github.com/sindresorhus/escape-string-regexp}
*/
var escapeStringRegexp = (string = "") => string.replace(/[|\\{}()[\]^$+*?.]/g, "\\$&").replace(/-/g, "\\x2d");
var capitalize = (str) => capitalize$1(str);
export { escapeStringRegexp as n, capitalize as t };
