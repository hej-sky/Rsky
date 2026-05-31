/**
 * 微信插件状态检查 Composable
 * 
 * 用于检查微信插件是否已安装、是否启用、接口是否可用
 */
import { ref } from 'vue'
import request from '@/utils/request'

// 状态缓存
const wechatPluginStatus = ref<{
  installed: boolean
  enabled: boolean
  apiAvailable: boolean
} | null>(null)

export function useWechatPlugin() {
  /**
   * 检查微信插件完整状态
   * 
   * @returns Promise<{ installed: boolean, enabled: boolean, apiAvailable: boolean }>
   */
  const checkWechatPlugin = async (): Promise<{
    installed: boolean
    enabled: boolean
    apiAvailable: boolean
  }> => {
    try {
      // 首先检查插件是否已安装
      try {
        const moduleRes = await request.get('/module/list')
        const installedModules = moduleRes.data?.list || moduleRes.data || []
        const wechatModule = installedModules.find((m: any) => m.code === 'wechat')
        const installed = !!wechatModule

        if (!installed) {
          wechatPluginStatus.value = {
            installed: false,
            enabled: false,
            apiAvailable: false
          }
          return wechatPluginStatus.value
        }
      } catch {
        // 如果模块列表接口不存在，尝试直接访问微信配置接口
        try {
          await request.get('/wechat/config')
        } catch {
          wechatPluginStatus.value = {
            installed: false,
            enabled: false,
            apiAvailable: false
          }
          return wechatPluginStatus.value
        }
      }

      // 检查微信接口是否可用
      try {
        const wechatConfigRes = await request.get('/wechat/config')
        const apiAvailable = wechatConfigRes.data?.wechat_service_enabled
        const enabled = wechatConfigRes.data?.wechat_service_enabled

        wechatPluginStatus.value = {
          installed: true,
          enabled: !!enabled,
          apiAvailable: !!apiAvailable
        }
        return wechatPluginStatus.value
      } catch {
        wechatPluginStatus.value = {
          installed: true,
          enabled: true,
          apiAvailable: false
        }
        return wechatPluginStatus.value
      }
    } catch {
      wechatPluginStatus.value = {
        installed: false,
        enabled: false,
        apiAvailable: false
      }
      return wechatPluginStatus.value
    }
  }

  /**
   * 检查是否可以显示微信相关功能按钮
   * 
   * @returns boolean - 是否显示
   */
  const shouldShowWechatFeatures = async (): Promise<boolean> => {
    const status = await checkWechatPlugin()
    return status.installed && status.enabled && status.apiAvailable
  }

  /**
   * 获取完整的插件状态描述
   * 
   * @returns string - 状态描述
   */
  const getWechatPluginStatusMessage = async (): Promise<string> => {
    const status = await checkWechatPlugin()
    if (!status.installed) {
      return '微信插件未安装，请先在模块管理中安装微信插件'
    }
    if (!status.enabled) {
      return '微信插件已安装但未启用，请在模块配置中启用微信插件'
    }
    if (!status.apiAvailable) {
      return '微信插件已启用但接口未配置，请在微信配置中填写AppID和AppSecret'
    }
    return '微信插件正常'
  }

  return {
    wechatPluginStatus,
    checkWechatPlugin,
    shouldShowWechatFeatures,
    getWechatPluginStatusMessage
  }
}
