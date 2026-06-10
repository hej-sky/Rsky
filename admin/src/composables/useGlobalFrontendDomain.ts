/**
 * 全局前端域名 composable
 *
 * 6 个模块配置页（page / content / tag / guestbook / friendlink / advert）
 * 都需要在前端展示"留空时使用全局配置"提示，因此把读取全局 frontend_domain
 * 的逻辑抽到这里复用，避免在 6 个 .vue 文件中重复书写。
 *
 * 全局配置位于后端 cms.frontend_domain（admin 系统配置页"前端访问" tab）。
 * 完整解析逻辑见后端 app\library\FrontendDomain::resolve()。
 *
 * 典型用法（Vue 3 setup）：
 *   const { globalFrontendDomain, loadGlobalFrontendDomain } = useGlobalFrontendDomain()
 *   onMounted(async () => {
 *     await loadGlobalFrontendDomain()
 *   })
 *
 *   // 预览 URL 计算：模块覆盖优先；为空时回退到全局；再否则用浏览器 origin
 *   const previewUrl = computed(() => {
 *     const domain = (form.frontend_domain || '').trim()
 *       || (globalFrontendDomain.value || '').trim()
 *       || (typeof window !== 'undefined' ? window.location.origin : '')
 *     return `${domain}${form.detail_path}123`
 *   })
 */
import { ref } from 'vue'
import request from '@/utils/request'

/**
 * useGlobalFrontendDomain
 *
 * 暴露：
 * - globalFrontendDomain ：响应式字符串，加载后填充，留空表示未配置
 * - loadGlobalFrontendDomain ：拉取并填充；失败时容错为空串
 *
 * 注意：该 composable 内部使用单例 ref（模块级），多个组件共享同一份值。
 * 如果将来出现"多个 tab 同时编辑全局"场景，再升级为工厂函数形式。
 */
const globalFrontendDomain = ref<string>('')

/**
 * 拉取全局 frontend_domain（cms.frontend_domain）
 *
 * 后端 /api/admin/v1/config/getValue?key=frontend_domain&group=cms
 * 返回结构：{ code, message, data: { value, key, group, type, ... } }
 */
async function loadGlobalFrontendDomain(): Promise<void> {
  try {
    const res: any = await request.get('/config/getValue', {
      params: { key: 'frontend_domain', group: 'cms' }
    })
    // 兼容 data 为对象或字符串的两种返回（控制器现状是返回整个模型对象）
    const value = res?.data?.value ?? res?.data ?? ''
    globalFrontendDomain.value = typeof value === 'string' ? value.trim() : ''
  } catch (e) {
    // 静默失败：未配置是正常情况，调用方继续走兜底
    globalFrontendDomain.value = ''
  }
}

export function useGlobalFrontendDomain() {
  return {
    globalFrontendDomain,
    loadGlobalFrontendDomain
  }
}
