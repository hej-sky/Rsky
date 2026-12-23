import { ref } from "vue";
import { ElMessage } from "element-plus";
import { n as request } from "./_plugin-vue_export-helper-CkwRyMb-.js";
// admin/src/composables/useWechatConfig.ts
/**
* 微信配置检查 Composable
* 
* 用于检查微信公众号配置状态，确保操作前微信接口已正确配置
*/
var wechatConfigured = ref(null);
function useWechatConfig() {
	/**
	* 检查微信配置是否已完成
	* 
	* @param showWarning - 是否显示警告提示
	* @returns boolean - 配置是否完成
	*/
	const checkWechatConfig = async (showWarning = true) => {
		try {
			const res = await request.get("/wechat/config");
			const configured = res.data?.enabled && res.data?.appid;
			wechatConfigured.value = configured;
			if (!configured && showWarning) ElMessage.warning("微信接口未配置，请先在微信配置中填写AppID和AppSecret");
			return !!configured;
		} catch {
			wechatConfigured.value = false;
			return false;
		}
	};
	/**
	* 要求微信API配置完成后执行回调
	* 
	* @param callback - 配置完成后执行的回调函数
	* @param showWarning - 是否显示警告提示
	*/
	const requireWechatApi = async (callback, showWarning = true) => {
		if (await checkWechatConfig(showWarning)) await callback();
	};
	return {
		wechatConfigured,
		checkWechatConfig,
		requireWechatApi
	};
}
export { useWechatConfig as t };
