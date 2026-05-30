/**
 * 用户偏好设置 Store
 * 管理后台的主题、布局、侧边栏等用户偏好设置
 * 所有设置自动持久化到 localStorage，刷新页面后恢复
 */
import { defineStore } from 'pinia'
import { ref, watch } from 'vue'
import { getThemePreset, applyThemeToDocument, themePresets } from '../theme'
import type { ThemePreset } from '../theme'

/** 布局模式类型：侧边栏 / 顶部导航 / 混合导航 */
export type LayoutMode = 'side' | 'top' | 'mix'

/** 用户偏好设置接口 */
export interface AppSettings {
  themeName: string              // 当前主题名
  layoutMode: LayoutMode         // 布局模式
  sidebarCollapsed: boolean      // 侧边栏是否折叠
  showTagsView: boolean          // 是否显示标签页
  fixedHeader: boolean           // 是否固定头部
  showBreadcrumb: boolean        // 是否显示面包屑
  showLogo: boolean              // 是否显示 Logo
  fontSize: number               // 字体大小
  animationEnabled: boolean      // 是否启用动画
}

/** localStorage 存储键名 */
const SETTINGS_KEY = 'rskycms_settings'

/**
 * 从 localStorage 加载用户设置
 * 与默认设置合并，确保新增字段有默认值
 */
function loadSettings(): AppSettings {
  try {
    const raw = localStorage.getItem(SETTINGS_KEY)
    if (raw) {
      return { ...getDefaultSettings(), ...JSON.parse(raw) }
    }
  } catch {}
  return getDefaultSettings()
}

/** 获取默认设置 */
function getDefaultSettings(): AppSettings {
  return {
    themeName: 'default',
    layoutMode: 'side',
    sidebarCollapsed: false,
    showTagsView: true,
    fixedHeader: true,
    showBreadcrumb: true,
    showLogo: true,
    fontSize: 14,
    animationEnabled: true,
  }
}

export const useSettingsStore = defineStore('settings', () => {
  // 从 localStorage 恢复保存的设置
  const saved = loadSettings()

  // 响应式设置项
  const themeName = ref(saved.themeName)
  const layoutMode = ref<LayoutMode>(saved.layoutMode)
  const sidebarCollapsed = ref(saved.sidebarCollapsed)
  const showTagsView = ref(saved.showTagsView)
  const fixedHeader = ref(saved.fixedHeader)
  const showBreadcrumb = ref(saved.showBreadcrumb)
  const showLogo = ref(saved.showLogo)
  const fontSize = ref(saved.fontSize)
  const animationEnabled = ref(saved.animationEnabled)

  // 主题相关状态
  const currentTheme = ref<ThemePreset>(getThemePreset(themeName.value))
  const isDark = ref(currentTheme.value.mode === 'dark')

  /** 所有可用主题列表 */
  const availableThemes = themePresets

  /**
   * 切换主题
   * 更新主题名、当前主题对象、暗黑模式标记，并应用到 DOM
   * @param name 主题标识名
   */
  function setTheme(name: string) {
    const preset = getThemePreset(name)
    themeName.value = name
    currentTheme.value = preset
    isDark.value = preset.mode === 'dark'
    applyThemeToDocument(preset)
  }

  /** 切换明暗模式（亮色切暗色，暗色切亮色） */
  function toggleDarkMode() {
    if (isDark.value) {
      setTheme('default')
    } else {
      setTheme('dark')
    }
  }

  /** 切换侧边栏展开/折叠 */
  function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value
  }

  /** 重置所有设置为默认值 */
  function resetSettings() {
    const defaults = getDefaultSettings()
    themeName.value = defaults.themeName
    layoutMode.value = defaults.layoutMode
    sidebarCollapsed.value = defaults.sidebarCollapsed
    showTagsView.value = defaults.showTagsView
    fixedHeader.value = defaults.fixedHeader
    showBreadcrumb.value = defaults.showBreadcrumb
    showLogo.value = defaults.showLogo
    fontSize.value = defaults.fontSize
    animationEnabled.value = defaults.animationEnabled
    setTheme(defaults.themeName)
  }

  // 监听所有设置项变化，自动持久化到 localStorage
  watch(
    [
      themeName,
      layoutMode,
      sidebarCollapsed,
      showTagsView,
      fixedHeader,
      showBreadcrumb,
      showLogo,
      fontSize,
      animationEnabled,
    ],
    () => {
      const settings: AppSettings = {
        themeName: themeName.value,
        layoutMode: layoutMode.value,
        sidebarCollapsed: sidebarCollapsed.value,
        showTagsView: showTagsView.value,
        fixedHeader: fixedHeader.value,
        showBreadcrumb: showBreadcrumb.value,
        showLogo: showLogo.value,
        fontSize: fontSize.value,
        animationEnabled: animationEnabled.value,
      }
      localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings))
    },
    { deep: true }
  )

  return {
    themeName,
    layoutMode,
    sidebarCollapsed,
    showTagsView,
    fixedHeader,
    showBreadcrumb,
    showLogo,
    fontSize,
    animationEnabled,
    currentTheme,
    isDark,
    availableThemes,
    setTheme,
    toggleDarkMode,
    toggleSidebar,
    resetSettings,
  }
})
