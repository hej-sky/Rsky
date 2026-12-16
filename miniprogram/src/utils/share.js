/**
 * share.js - 页面级分享元数据工厂
 *
 * 为小程序页面提供 onShareAppMessage 的统一实现：
 * - 根据 pageId 从后端拉取分享元数据
 * - 支持动态 pageId（函数形式，适合 webview 页面）
 * - 黑名单页面不挂载 onShareAppMessage，确保分享按钮不出现
 *
 * 使用方式（在页面 .vue 中）：
 *   import { useShareMessage } from '@/utils/share'
 *   // 方式1：固定 pageId
 *   defineOptions(useShareMessage(123))
 *   // 方式2：动态 pageId
 *   defineOptions(useShareMessage(() => pageId.value))
 */
import { api } from './api'

/**
 * 创建分享消息配置
 *
 * @param {number|Function} getPageId - 页面ID（数字或返回数字的函数）
 * @returns {object} 包含 onShareAppMessage 的选项对象
 */
export function useShareMessage(getPageId) {
  return {
    /**
     * 分享消息回调
     *
     * 小程序用户点击右上角「转发」时触发，
     * 从后端获取当前页面的分享元数据（标题/图片/路径）
     *
     * @returns {Promise<object>} 分享内容
     */
    async onShareAppMessage() {
      const pageId = typeof getPageId === 'function' ? getPageId() : getPageId

      if (!pageId) {
        // 无 pageId 时返回默认分享内容
        return {
          title: 'RskyCMS',
          path: '/pages/index/index'
        }
      }

      try {
        const res = await api.get(`/miniapp/share-config?page_id=${pageId}`)
        return {
          title: res.data.title,
          path: res.data.path,
          imageUrl: res.data.imageUrl
        }
      } catch (e) {
        // 获取分享配置失败时返回默认内容
        console.error('获取分享配置失败:', e)
        return {
          title: 'RskyCMS',
          path: '/pages/index/index'
        }
      }
    }
  }
}
