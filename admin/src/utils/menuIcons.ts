/**
 * 菜单图标注册表
 *
 * 背景：后台菜单的图标名来自数据库（menu.icon），需要运行时动态解析。
 * 早期实现使用 `import * as ElementPlusIconsVue from '@element-plus/icons-vue'`
 * 全量引入图标库（约 320KB 源码，打包后占据首屏 JS 的大头）。
 *
 * 这里改为「白名单」：只引入菜单/模块实际会配置到的图标，
 * 未命中时回退 Document。新增菜单图标时在下方补充即可。
 */
import {
  Cellphone,
  Connection,
  DataAnalysis,
  Document,
  Goods,
  Grid,
  Guide,
  House,
  Link,
  MagicStick,
  Promotion,
  Setting,
  ShoppingCart,
  Tickets,
  User,
  UserFilled,
} from '@element-plus/icons-vue'
import type { Component } from 'vue'

/**
 * 兼容别名：历史菜单里存在非 Element Plus 标准图标名，映射到语义相近的图标
 * - Ad         -> Promotion（推广/广告）
 * - Navigation -> Guide（导航/引导）
 */
const iconAliases: Record<string, string> = {
  Ad: 'Promotion',
  Navigation: 'Guide',
}

/**
 * 菜单图标白名单
 *
 * key 与数据库 menu.icon / module.json icon 字段的取值保持一致。
 */
const menuIconMap: Record<string, Component> = {
  Cellphone,
  Connection,
  DataAnalysis,
  Document,
  Goods,
  Grid,
  Guide,
  House,
  Link,
  MagicStick,
  Promotion,
  Setting,
  ShoppingCart,
  Tickets,
  User,
  UserFilled,
}

/** 默认图标（菜单未配置或配置了未登记的图标名时使用） */
export const DEFAULT_MENU_ICON: Component = Document

// 解析结果缓存，避免同一图标名重复查找
const iconCache = new Map<string, Component>()

/**
 * 根据图标名解析图标组件
 *
 * @param name 图标名（如 "Setting"）
 * @returns 图标组件；未命中时返回 Document
 */
export function resolveMenuIcon(name?: string | null): Component {
  if (!name) return DEFAULT_MENU_ICON

  const cached = iconCache.get(name)
  if (cached) return cached

  const resolvedName = iconAliases[name] || name
  const icon = menuIconMap[resolvedName] || DEFAULT_MENU_ICON
  iconCache.set(name, icon)
  return icon
}