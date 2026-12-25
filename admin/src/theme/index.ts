/**
 * 主题系统核心模块
 * 提供 CSS 变量驱动的主题定义、预设配置和应用引擎
 * 支持 8 套预设主题（5 亮色 + 3 暗色），通过修改 CSS 变量实现即时切换
 */

/** 主题颜色配置接口，定义所有可主题化的颜色变量 */
export interface ThemeColors {
  primary: string               // 主题色
  primaryLight: string          // 主题色浅色（带透明度）
  primaryDark: string           // 主题色深色（带透明度）
  sidebarBg: string             // 侧边栏背景色
  sidebarText: string           // 侧边栏文字色
  sidebarActiveBg: string       // 侧边栏激活项背景色
  sidebarActiveText: string     // 侧边栏激活项文字色
  sidebarHoverBg: string        // 侧边栏悬停背景色
  headerBg: string              // 顶部导航栏背景色
  headerText: string            // 顶部导航栏文字色
  mainBg: string                // 主内容区背景色
  cardBg: string                // 卡片背景色
  textPrimary: string           // 主要文字色
  textRegular: string           // 常规文字色
  textSecondary: string         // 次要文字色
  textPlaceholder: string       // 占位文字色
  border: string                // 边框色
  borderLight: string           // 浅色边框
  shadow: string                // 阴影色
  dialogHeaderBg: string        // 对话框头部背景（支持渐变）
  dialogHeaderText: string      // 对话框头部文字色
}

/** 主题预设接口，包含主题名称、标签、模式和颜色配置 */
export interface ThemePreset {
  name: string                  // 主题唯一标识名
  label: string                 // 主题显示名称
  mode: 'light' | 'dark'        // 明暗模式
  colors: ThemeColors           // 主题颜色配置
}

/** 亮色模式基础色板，所有亮色主题共享这些通用颜色 */
const lightBase: Partial<ThemeColors> = {
  headerBg: '#ffffff',
  headerText: '#4b5563',
  mainBg: '#f5f7fb',
  cardBg: '#ffffff',
  textPrimary: '#1f2937',
  textRegular: '#4b5563',
  textSecondary: '#6b7280',
  textPlaceholder: '#9ca3af',
  border: '#e5e7eb',
  borderLight: '#eef1f6',
  shadow: 'rgba(15, 23, 42, 0.06)',
  dialogHeaderText: '#ffffff',
}

/** 暗色模式基础色板，所有暗色主题共享这些通用颜色 */
const darkBase: Partial<ThemeColors> = {
  headerBg: '#171a21',
  headerText: '#cfd3dc',
  mainBg: '#0f1115',
  cardBg: '#171a21',
  textPrimary: '#e5eaf3',
  textRegular: '#cfd3dc',
  textSecondary: '#a3a6ad',
  textPlaceholder: '#6c6e72',
  border: '#2b3038',
  borderLight: '#22262e',
  shadow: 'rgba(0, 0, 0, 0.45)',
  dialogHeaderText: '#ffffff',
}

/**
 * 主题构建工厂函数
 * 根据模式自动选择亮色/暗色基础色板，合并主题特有颜色生成完整预设
 * @param name 主题唯一标识名
 * @param label 主题显示名称
 * @param mode 明暗模式
 * @param primary 主题色
 * @param sidebarBg 侧边栏背景色
 * @param sidebarActiveBg 侧边栏激活项背景色
 * @param sidebarHoverBg 侧边栏悬停背景色
 * @param dialogHeaderBg 对话框头部背景
 * @param overrides 可选的颜色覆盖项
 */
function buildTheme(
  name: string,
  label: string,
  mode: 'light' | 'dark',
  primary: string,
  sidebarBg: string,
  sidebarActiveBg: string,
  sidebarHoverBg: string,
  dialogHeaderBg: string,
  overrides?: Partial<ThemeColors>
): ThemePreset {
  // 根据模式选择基础色板
  const base = mode === 'dark' ? darkBase : lightBase
  // 合并基础色板和主题特有颜色
  const colors: ThemeColors = {
    primary,
    primaryLight: primary + '20',     // 主题色 + 20% 透明度
    primaryDark: primary + 'cc',      // 主题色 + 80% 透明度
    sidebarBg,
    sidebarText: 'rgba(255,255,255,0.7)',
    sidebarActiveBg,
    sidebarActiveText: '#ffffff',
    sidebarHoverBg,
    headerBg: base.headerBg!,
    headerText: base.headerText!,
    mainBg: base.mainBg!,
    cardBg: base.cardBg!,
    textPrimary: base.textPrimary!,
    textRegular: base.textRegular!,
    textSecondary: base.textSecondary!,
    textPlaceholder: base.textPlaceholder!,
    border: base.border!,
    borderLight: base.borderLight!,
    shadow: base.shadow!,
    dialogHeaderBg,
    dialogHeaderText: base.dialogHeaderText!,
    ...overrides,
  }
  return { name, label, mode, colors }
}

/** 系统内置的 8 套主题预设（5 亮色 + 3 暗色） */
export const themePresets: ThemePreset[] = [
  // 亮色主题
  buildTheme('default', '默认蓝紫', 'light', '#667eea', '#1a1a2e', '#667eea', 'rgba(255,255,255,0.08)', 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'),
  buildTheme('tech-blue', '科技蓝', 'light', '#409eff', '#001529', '#409eff', 'rgba(255,255,255,0.08)', 'linear-gradient(135deg, #409eff 0%, #337ecc 100%)'),
  buildTheme('fresh-green', '清新绿', 'light', '#67c23a', '#1b2a1b', '#67c23a', 'rgba(255,255,255,0.08)', 'linear-gradient(135deg, #67c23a 0%, #529b2e 100%)'),
  buildTheme('warm-orange', '活力橙', 'light', '#e6a23c', '#2b1d0e', '#e6a23c', 'rgba(255,255,255,0.08)', 'linear-gradient(135deg, #e6a23c 0%, #b88230 100%)'),
  buildTheme('elegant-red', '中国红', 'light', '#f56c6c', '#2b1010', '#f56c6c', 'rgba(255,255,255,0.08)', 'linear-gradient(135deg, #f56c6c 0%, #c45656 100%)'),
  // 暗色主题
  buildTheme('dark', '暗黑模式', 'dark', '#667eea', '#1a1a2e', '#667eea', 'rgba(255,255,255,0.06)', 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'),
  buildTheme('dark-blue', '深蓝暗黑', 'dark', '#409eff', '#0a1628', '#409eff', 'rgba(255,255,255,0.06)', 'linear-gradient(135deg, #409eff 0%, #337ecc 100%)'),
  buildTheme('dark-green', '深绿暗黑', 'dark', '#67c23a', '#0a1a0a', '#67c23a', 'rgba(255,255,255,0.06)', 'linear-gradient(135deg, #67c23a 0%, #529b2e 100%)'),
]

/**
 * 根据主题名获取主题预设
 * @param name 主题标识名，未找到时返回默认蓝紫主题
 */
export function getThemePreset(name: string): ThemePreset {
  return themePresets.find(t => t.name === name) || themePresets[0]
}

/**
 * 按比例混合两个 #RRGGBB 颜色，生成 Element Plus 所需的实心色阶
 * 非 6 位十六进制输入时原样返回，避免破坏自定义主题
 */
function mixColor(hex: string, target: string, ratio: number): string {
  const clean = hex.replace('#', '')
  const dest = target.replace('#', '')
  if (!/^[0-9a-fA-F]{6}$/.test(clean) || !/^[0-9a-fA-F]{6}$/.test(dest)) return hex
  const channels = [0, 2, 4].map((i) => {
    const from = parseInt(clean.slice(i, i + 2), 16)
    const to = parseInt(dest.slice(i, i + 2), 16)
    return Math.round(from + (to - from) * ratio)
  })
  return '#' + channels.map((v) => v.toString(16).padStart(2, '0')).join('')
}

/**
 * 将主题预设应用到 document 根元素
 * 批量设置 --rs-* 自定义 CSS 变量和 --el-* Element Plus 变量
 * 同时根据模式切换 html.dark 类名
 * @param preset 主题预设对象
 */
export function applyThemeToDocument(preset: ThemePreset): void {
  const root = document.documentElement
  const c = preset.colors

  // 覆盖 Element Plus 主题色变量
  // light-3/5/7/9 与 dark-2 需要实心色阶（比例 0.3/0.5/0.7/0.9 与 0.2），
  // 若统一填半透明 primary+'20'，组件悬停/浅色背景会退化为近乎透明
  const lightBase = preset.mode === 'dark' ? '#141414' : '#ffffff'
  root.style.setProperty('--el-color-primary', c.primary)
  root.style.setProperty('--el-color-primary-light-3', mixColor(c.primary, lightBase, 0.3))
  root.style.setProperty('--el-color-primary-light-5', mixColor(c.primary, lightBase, 0.5))
  root.style.setProperty('--el-color-primary-light-7', mixColor(c.primary, lightBase, 0.7))
  root.style.setProperty('--el-color-primary-light-9', mixColor(c.primary, lightBase, 0.9))
  root.style.setProperty('--el-color-primary-dark-2', mixColor(c.primary, '#000000', 0.2))

  // 设置自定义主题 CSS 变量（--rs-* 前缀）
  root.style.setProperty('--rs-primary', c.primary)
  root.style.setProperty('--rs-primary-light', c.primaryLight)
  root.style.setProperty('--rs-primary-dark', c.primaryDark)
  root.style.setProperty('--rs-sidebar-bg', c.sidebarBg)
  root.style.setProperty('--rs-sidebar-text', c.sidebarText)
  root.style.setProperty('--rs-sidebar-active-bg', c.sidebarActiveBg)
  root.style.setProperty('--rs-sidebar-active-text', c.sidebarActiveText)
  root.style.setProperty('--rs-sidebar-hover-bg', c.sidebarHoverBg)
  root.style.setProperty('--rs-header-bg', c.headerBg)
  root.style.setProperty('--rs-header-text', c.headerText)
  root.style.setProperty('--rs-main-bg', c.mainBg)
  root.style.setProperty('--rs-card-bg', c.cardBg)
  root.style.setProperty('--rs-text-primary', c.textPrimary)
  root.style.setProperty('--rs-text-regular', c.textRegular)
  root.style.setProperty('--rs-text-secondary', c.textSecondary)
  root.style.setProperty('--rs-text-placeholder', c.textPlaceholder)
  root.style.setProperty('--rs-border', c.border)
  root.style.setProperty('--rs-border-light', c.borderLight)
  root.style.setProperty('--rs-shadow', c.shadow)
  root.style.setProperty('--rs-dialog-header-bg', c.dialogHeaderBg)
  root.style.setProperty('--rs-dialog-header-text', c.dialogHeaderText)

  // 暗色模式：添加 dark 类名触发 Element Plus 暗黑模式
  if (preset.mode === 'dark') {
    root.classList.add('dark')
  } else {
    root.classList.remove('dark')
  }
}
