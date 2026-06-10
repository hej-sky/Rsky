/**
 * 微信插件状态检查 Composable
 *
 * 用于检查微信插件是否已安装、是否启用、接口是否可用
 *
 * 修复 P1-12: 之前嵌套 try/catch 全部静默吞错，排查问题时无法定位
 * 改为单层 try/catch + 显式日志记录（开发模式 console，生产模式可对接 Sentry）
 */
import { ref } from 'vue'
import request from '@/utils/request'

// 简单的日志记录器（避免直接 console.log 散落各处）
const logger = {
  warn(msg: string, err?: unknown): void {
    // 修复 P1-20: 仅在开发环境打印，避免生产 console 噪音
    if (import.meta.env.DEV) {
      // eslint-disable-next-line no-console
      console.warn(`[useWechatPlugin] ${msg}`, err)
    }
    // 实际生产环境可在此接入 Sentry / 自建日志服务
  }
}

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
    // 修复 P1-12: 单一 try/catch 顶层，明确错误处理逻辑
    try {
      // 1. 通过 module/list 检查是否安装
      let installed = false
      try {
        const moduleRes = await request.get('/module/list')
        const installedModules = moduleRes.data?.list || moduleRes.data || []
        const wechatModule = installedModules.find((m: { code: string }) => m.code === 'wechat')
        installed = !!wechatModule
      } catch (err) {
        // 修复 P1-12: 不再静默吞错，记录到日志
        logger.warn('检查模块列表失败，回退到 wechat/config 接口探测', err)
        // 失败时尝试 /wechat/config 接口做兜底探测
        try {
          await request.get('/wechat/config')
          installed = true
        } catch (err2) {
          logger.warn('微信插件未安装或不可访问', err2)
        }
      }

      if (!installed) {
        wechatPluginStatus.value = { installed: false, enabled: false, apiAvailable: false }
        return wechatPluginStatus.value
      }

      // 2. 通过 wechat/config 检查是否启用 + 接口可用
      try {
        const wechatConfigRes = await request.get('/wechat/config')
        const serviceEnabled = wechatConfigRes.data?.wechat_service_enabled
        wechatPluginStatus.value = {
          installed: true,
          enabled: !!serviceEnabled,
          apiAvailable: !!serviceEnabled
        }
        return wechatPluginStatus.value
      } catch (err) {
        logger.warn('获取微信配置失败', err)
        // 接口不可用但插件已安装
        wechatPluginStatus.value = { installed: true, enabled: true, apiAvailable: false }
        return wechatPluginStatus.value
      }
    } catch (err) {
      // 修复 P1-12: 顶层兜底，记录但返回稳定状态
      logger.warn('checkWechatPlugin 顶层异常', err)
      wechatPluginStatus.value = { installed: false, enabled: false, apiAvailable: false }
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
