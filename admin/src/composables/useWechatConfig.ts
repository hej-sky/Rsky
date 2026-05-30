/**
 * 微信配置检查 Composable
 * 
 * 用于检查微信公众号配置状态，确保操作前微信接口已正确配置
 */
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

// 微信配置状态缓存
const wechatConfigured = ref<boolean | null>(null)

export function useWechatConfig() {
  /**
   * 检查微信配置是否已完成
   * 
   * @param showWarning - 是否显示警告提示
   * @returns boolean - 配置是否完成
   */
  const checkWechatConfig = async (showWarning = true): Promise<boolean> => {
    try {
      const res = await request.get('/wechat/config')
      const configured = res.data?.enabled && res.data?.appid
      wechatConfigured.value = configured

      // 如果未配置且需要显示警告
      if (!configured && showWarning) {
        ElMessage.warning('微信接口未配置，请先在微信配置中填写AppID和AppSecret')
      }

      return !!configured
    } catch {
      wechatConfigured.value = false
      return false
    }
  }

  /**
   * 要求微信API配置完成后执行回调
   * 
   * @param callback - 配置完成后执行的回调函数
   * @param showWarning - 是否显示警告提示
   */
  const requireWechatApi = async (callback: () => void | Promise<void>, showWarning = true): Promise<void> => {
    const configured = await checkWechatConfig(showWarning)
    if (configured) {
      await callback()
    }
  }

  return {
    wechatConfigured,
    checkWechatConfig,
    requireWechatApi
  }
}
