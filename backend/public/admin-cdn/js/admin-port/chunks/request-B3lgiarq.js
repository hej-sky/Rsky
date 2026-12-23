import { ref } from "vue";
import { ElMessage, ElMessageBox } from "element-plus";
// admin/src/utils/permission.ts
/**
* 权限管理工具
* 用于存储和检查用户权限
*/
var PERMISSION_STORAGE_KEY = "admin_permissions";
/**
* 存储用户权限到本地存储
* @param permissions 权限编码数组，如 ['admin:add', 'admin:edit']
*/
function setPermissions(permissions) {
	localStorage.setItem(PERMISSION_STORAGE_KEY, JSON.stringify(permissions));
}
/**
* 清除用户权限（退出登录时调用）
*/
function clearPermissions() {
	localStorage.removeItem(PERMISSION_STORAGE_KEY);
}
// tool/admin-port/shims/user-store.js
/**
* 用户状态垫片：替代 admin/src/stores/user.ts（pinia + router 依赖）
*
* 复用 admin-cdn 的 localStorage 约定（token / userInfo），并把 /auth/info 返回的
* permissions 同步到 localStorage('admin_permissions')，供 v-permission 指令使用。
*/
function readUserInfo() {
	try {
		const raw = localStorage.getItem("userInfo");
		return raw ? JSON.parse(raw) : null;
	} catch (e) {
		return null;
	}
}
var token = ref(localStorage.getItem("token") || "");
var userInfo = ref(readUserInfo());
function setToken(newToken) {
	token.value = newToken || "";
	if (newToken) localStorage.setItem("token", newToken);
	else localStorage.removeItem("token");
}
function setUserInfo(info) {
	userInfo.value = info || null;
	try {
		if (info) localStorage.setItem("userInfo", JSON.stringify(info));
		else localStorage.removeItem("userInfo");
	} catch (e) {}
	if (info && Array.isArray(info.permissions)) setPermissions(info.permissions);
}
function logout() {
	token.value = "";
	userInfo.value = null;
	localStorage.removeItem("token");
	localStorage.removeItem("userInfo");
	clearPermissions();
}
function useUserStore() {
	return {
		get token() {
			return token.value;
		},
		get userInfo() {
			return userInfo.value;
		},
		get isLoggedIn() {
			return !!token.value;
		},
		get isSuperAdmin() {
			return !!(userInfo.value && userInfo.value.permissions && userInfo.value.permissions.indexOf("*") >= 0);
		},
		tokenRef: token,
		userInfoRef: userInfo,
		setToken,
		setUserInfo,
		logout
	};
}
// admin/src/utils/csrf.ts
/**
* CSRF Token 工具函数
*
* 提供 CSRF Token 的读取、缓存和刷新功能，
* 供 admin 和 frontend 的 request.ts 共享使用。
*/
/**
* CSRF Token 缓存（用于双重提交模式）
* 从后端响应头 X-CSRF-Token 读取，由响应拦截器更新
*/
var csrfTokenCache = null;
/**
* 读取 cookie 值
*
* @param name cookie 名称
* @returns cookie 值，不存在时返回 null
*/
function getCookie(name) {
	const match = document.cookie.match(new RegExp("(^| )" + name + "=([^;]+)"));
	return match ? decodeURIComponent(match[2]) : null;
}
/**
* 获取 CSRF Token
*
* 优先返回缓存的 Token（双重提交模式），否则从 Cookie 读取（cookie_only 模式）。
*
* @returns CSRF Token 字符串，不存在时返回 null
*/
function getCsrfToken() {
	return csrfTokenCache || getCookie("csrf_token");
}
/**
* 更新 CSRF Token 缓存
*
* 由响应拦截器调用，当后端通过响应头返回新 Token 时更新缓存。
*
* @param token 新的 CSRF Token
*/
function updateCsrfTokenCache(token) {
	csrfTokenCache = token;
}
/**
* 刷新 CSRF Token（419 时自动调用）
*
* 调用后端 /csrf-token 接口获取新 Token，后端会同时设置 Cookie。
* 刷新失败不影响主流程，用户可手动刷新页面。
*
* @param baseURL API 基础地址
* @param getToken 获取当前用户 Token 的函数
*/
async function refreshCsrfToken(baseURL, getToken) {
	try {
		const token = getToken();
		await fetch(`${baseURL}/csrf-token`, {
			method: "GET",
			headers: { Authorization: token ? `Bearer ${token}` : "" },
			credentials: "include"
		});
	} catch {}
}
// admin/src/config/index.ts
/**
* 管理后台配置文件
* 
* 包含路由前缀和API基础URL等配置项
*/
var config_default = {
	route: { prefix: "api/admin/v1" },
	api: { baseURL: "/api/admin/v1" }
};
// tool/admin-port/shims/request.js
/**
* admin-cdn 移植版请求垫片（axios 风格接口，fetch 实现）
*
* 行为对齐 admin/src/utils/request.ts：
* - 自动带 Authorization: Bearer <token>
* - 写操作带 X-CSRF-Token（双重提交）
* - 统一成功码 200/0 判断，失败弹 ElMessage
* - 微信未配置时弹「前往配置」对话框
* - 401 清登录态并跳回 /admin-cdn/login.html
*
* 由 tool/admin-port/build.mjs 通过 vite alias 换掉 '@/utils/request'。
*/
var TIMEOUT = 1e4;
var WRITE_METHODS = [
	"post",
	"put",
	"delete",
	"patch"
];
function handleWechatError(message) {
	ElMessageBox.alert(message || "微信公众号服务未配置", "提示", {
		confirmButtonText: "前往配置",
		callback: () => {
			window.location.href = "/admin-cdn/wechat-config.html";
		}
	});
}
function buildQuery(params) {
	const qs = new URLSearchParams();
	Object.keys(params || {}).forEach((k) => {
		const v = params[k];
		if (v === void 0 || v === null) return;
		if (Array.isArray(v)) v.forEach((item) => qs.append(k + "[]", item));
		else qs.append(k, v);
	});
	return qs.toString();
}
async function dispatch(method, url, options = {}) {
	const store = useUserStore();
	const upper = String(method || "GET").toUpperCase();
	const { params, data, headers: extraHeaders } = options;
	let fullUrl = (config_default.api && config_default.api.baseURL ? config_default.api.baseURL : "/api/admin/v1") + url;
	if (params) {
		const q = buildQuery(params);
		if (q) fullUrl += (fullUrl.indexOf("?") >= 0 ? "&" : "?") + q;
	}
	const headers = Object.assign({}, extraHeaders || {});
	if (store.token) headers["Authorization"] = "Bearer " + store.token;
	if (WRITE_METHODS.indexOf(String(method).toLowerCase()) >= 0) {
		const csrf = getCsrfToken();
		if (csrf) headers["X-CSRF-Token"] = csrf;
	}
	const init = {
		method: upper,
		headers,
		credentials: "include"
	};
	if (data !== void 0 && data !== null) {
		if (typeof FormData !== "undefined" && data instanceof FormData) {
			delete headers["Content-Type"];
			init.body = data;
		} else {
			headers["Content-Type"] = "application/json";
			init.body = JSON.stringify(data);
		}
	}
	let timer = null;
	let controller = null;
	if (typeof AbortController !== "undefined") {
		controller = new AbortController();
		init.signal = controller.signal;
		timer = setTimeout(() => controller.abort(), TIMEOUT);
	}
	let response;
	try {
		response = await fetch(fullUrl, init);
	} catch (error) {
		if (timer) clearTimeout(timer);
		if (error && error.name === "AbortError") ElMessage.error("请求超时，请稍后重试");
		else ElMessage.error("网络连接失败，请检查网络或服务器状态");
		throw error;
	}
	if (timer) clearTimeout(timer);
	const respCsrf = response.headers.get("X-CSRF-Token");
	if (respCsrf) updateCsrfTokenCache(respCsrf);
	let payload = null;
	try {
		payload = await response.json();
	} catch (e) {
		payload = null;
	}
	if (!response.ok) {
		const errData = payload && typeof payload === "object" ? payload : {};
		const message = errData.message || errData.msg || "网络错误";
		if (errData.type === "wechat_service_disabled" || errData.type === "wechat_config_missing") handleWechatError(errData.message);
		else if (response.status === 403) ElMessage.error(errData.message || "您没有访问该资源的权限");
		else if (response.status === 419) {
			refreshCsrfToken(config_default.api.baseURL || "/api/admin/v1", () => store.token);
			ElMessage.warning("页面已过期，请重试操作");
		} else if (response.status === 401) {
			store.logout();
			ElMessage.error("登录已过期，请重新登录");
			window.location.href = "/admin-cdn/login.html";
		} else if (response.status === 500) ElMessage.error("服务器内部错误，请稍后重试");
		else if (response.status === 404) ElMessage.error("接口不存在: " + url);
		else ElMessage.error(message);
		const error = new Error(message);
		error.response = {
			status: response.status,
			data: errData
		};
		throw error;
	}
	const res = payload;
	if (typeof res !== "object" || res === null) {
		ElMessage.error("服务器返回了无效的数据格式，请联系管理员");
		throw new Error("服务器返回了无效的数据格式");
	}
	if (res.code !== 200 && res.code !== 0) {
		if (res.type === "wechat_service_disabled" || res.type === "wechat_config_missing") handleWechatError(res.message);
		else if (res.code === 401 || res.type === "unauthorized" || res.type === "login_required") {
			store.logout();
			ElMessage.error("登录已过期，请重新登录");
			window.location.href = "/admin-cdn/login.html";
		} else ElMessage.error(res.message || res.msg || "请求失败");
		const error = new Error(res.message || res.msg || "请求失败");
		error.response = { data: res };
		throw error;
	}
	return res;
}
/**
* 与 axios 实例兼容的调用方式：
*   request({ url, method, params, data, headers })
*   request.get(url, { params })
*   request.post(url, data, { headers })
*/
function request(configOrUrl, maybeMethod) {
	if (typeof configOrUrl === "string") return dispatch(maybeMethod || "GET", configOrUrl);
	const cfg = configOrUrl || {};
	return dispatch(cfg.method || "GET", cfg.url, cfg);
}
request.get = (url, cfg) => dispatch("get", url, cfg || {});
request.post = (url, data, cfg) => dispatch("post", url, Object.assign({}, cfg || {}, { data }));
request.put = (url, data, cfg) => dispatch("put", url, Object.assign({}, cfg || {}, { data }));
request.patch = (url, data, cfg) => dispatch("patch", url, Object.assign({}, cfg || {}, { data }));
request.delete = (url, cfg) => dispatch("delete", url, cfg || {});
request.request = request;
