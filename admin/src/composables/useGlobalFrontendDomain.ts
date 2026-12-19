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
 *   const { globalFrontendDomain, frontendDomainPlaceholder, resolveFrontendDomain, loadGlobalFrontendDomain }
 *     = useGlobalFrontendDomain()
 *   onMounted(async () => {
 *     await loadGlobalFrontendDomain()
 *   })
 *
 *   // 输入框 placeholder：直接使用 frontendDomainPlaceholder（已包含全局值提示）
 *   // 预览 URL 计算：模块覆盖 > 全局 > 浏览器 origin
 *   const previewUrl = computed(() => `${resolveFrontendDomain(form.frontend_domain)}${form.detail_path}123`)
 */
import { computed, ref } from 'vue'
import request from '@/utils/request'
import { PUBLIC_ORIGIN } from '@/utils/publicUrl'

/**
 * useGlobalFrontendDomain
 *
 * 暴露：
 * - globalFrontendDomain ：响应式字符串，加载后填充，留空表示未配置
 * - frontendDomainPlaceholder ：输入框 placeholder 文案（含全局值提示）
 * - resolveFrontendDomain ：计算生效域名（模块覆盖 > 全局 > 环境变量 PUBLIC_ORIGIN）
 * - loadGlobalFrontendDomain ：拉取并填充；失败时容错为空串
 *
 * 注意：该 composable 内部使用单例 ref（模块级），多个组件共享同一份值。
 * 如果将来出现"多个 tab 同时编辑全局"场景，再升级为工厂函数形式。
 */
const globalFrontendDomain = ref<string>('')

/**
 * 输入框 placeholder：让用户看到留空时实际生效的全局值
 */
const frontendDomainPlaceholder = computed(() => {
  return `留空使用全局配置：${globalFrontendDomain.value || '（请到「系统配置 → 前端访问」设置）'}`
})

/**
 * 计算生效的前端域名
 *
 * 优先级：模块覆盖值 > 全局配置 > 环境变量 PUBLIC_ORIGIN（兜底）
 * 公开基址来自构建期环境变量（VITE_PUBLIC_ORIGIN / 开发期 VITE_PROXY_TARGET），
 * 代码内不写死域名与端口；三者皆空时返回空串，预览地址退化为根相对路径。
 *
 * @param override 模块级 frontend_domain（可为空）
 * @returns 去掉首尾空白的域名，可能为空串
 */
function resolveFrontendDomain(override?: string | null): string {
  return (override || '').trim()
    || (globalFrontendDomain.value || '').trim()
    || PUBLIC_ORIGIN
}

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
    frontendDomainPlaceholder,
    resolveFrontendDomain,
    loadGlobalFrontendDomain
  }
}
