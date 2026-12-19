/**
 * 后台管理自动路由生成器
 * 
 * 基于文件系统的路由自动发现机制（管理后台版本）
 * 通过 import.meta.glob 扫描 views/modules 目录下的所有 .vue 文件
 * 根据文件路径和命名约定自动生成后台路由配置
 * 
 * 命名规范和路径映射：
 * - ContentList.vue -> /module/content/list
 * - ContentAdd.vue -> /module/content/add
 * - ContentConfig.vue -> /module/content/config
 * - CategoryList.vue -> /module/content/category/list
 * - AdvertPositionList.vue -> /module/advert/position/list
 * - WechatGroupList.vue -> /module/wechat/groups
 */
import routeMappings from '@/config/routeMappings.json'
import type { RouteRecordRaw } from 'vue-router'

/**
 * 路由元数据接口
 */
export interface AdminRouteMeta {
  title?: string
  requiresAuth?: boolean
  module?: string
  public?: boolean
  icon?: string
  sort?: number
  [key: string]: any
}

/**
 * 自动路由配置选项
 */
export interface AdminAutoRouteOptions {
  modulePrefix?: string
  debug?: boolean
  excludeModules?: string[]
  excludeFiles?: string[]
}

/**
 * 特殊组件名称到路由路径的映射
 * 
 * key: 组件名称
 * value: 路由路径（相对于模块路径）
 * 
 * 用于处理不符合标准命名规范的组件，或菜单中使用的特殊路径
 */
const SPECIAL_ROUTE_MAPPINGS: Record<string, string> = routeMappings.special_routes

/**
 * 共享组件配置
 * 
 * key: 组件名称
 * value: 路由路径映射模板
 * 
 * 用于处理放在 views/modules/ 根目录下，需要为所有模块生成路由的共享组件
 */
const SHARED_COMPONENTS: Record<string, string> = routeMappings.shared_components

/**
 * 默认配置
 *
 * excludeFiles 用于排除放在 views/modules/ 下、但实际不是页面而是子组件的 .vue 文件。
 * 这些文件仍会被 import.meta.glob 扫描到，但因不是页面，生成路由会导致：
 *   1. 菜单中可能出现"幽灵"页面
 *   2. 直接访问该路径会出现空页面
 * 维护原则：放到 views/modules/ 下的子组件必须加入此列表。
 */
const defaultOptions: AdminAutoRouteOptions = {
  modulePrefix: 'module',
  debug: import.meta.env.VITE_ENABLE_ROUTE_LOG === 'true',
  excludeModules: [],
  // 排除 views/modules/content/components/ 下的子组件（被 ApiRuleForm 引用，非独立页面）
  // 以及 governance/components 下的展示型子组件（GapTable 只被 AnalysisPage 引用）
  // 另排除模块内被引用的表单/弹窗子组件（避免生成幽灵路由）
  excludeFiles: ['FieldConfigEditor', 'FilterConfigEditor', 'GapTable', 'ApiRuleForm', 'CustomApiRuleForm', 'UserGroupAssignDialog']
}

/**
 * 将驼峰命名转换为短横线命名
 */
function toKebabCase(str: string): string {
  return str.replace(/([a-z0-9])([A-Z])/g, '$1-$2').toLowerCase()
}

/**
 * 从文件路径提取组件名称
 */
function getComponentName(filePath: string): string {
  const fileName = filePath.split('/').pop() || ''
  return fileName.replace('.vue', '')
}

/**
 * 从文件路径提取模块代码
 * 
 * @param filePath - 文件路径，例如：../views/modules/wechat/WechatConfig.vue
 * @returns 模块代码，例如：'wechat'；如果是根目录文件（如 ModuleConfig.vue）返回 null
 */
function getModuleCode(filePath: string): string | null {
  const pathParts = filePath.split('/')
  const modulesIndex = pathParts.indexOf('modules')
  
  if (modulesIndex === -1 || modulesIndex + 1 >= pathParts.length) {
    return null
  }
  
  // 如果下一个部分是 .vue 文件，说明是根目录共享组件（如 ModuleConfig.vue）
  const nextPart = pathParts[modulesIndex + 1]
  if (nextPart.endsWith('.vue')) {
    return null
  }
  
  // 返回模块文件夹名称
  return pathParts[modulesIndex + 1]
}

/**
 * 检查是否为共享组件
 * 
 * @param componentName - 组件名称
 * @returns 是否为共享组件
 */
function isSharedComponent(componentName: string): boolean {
  return componentName in SHARED_COMPONENTS
}

/**
 * 生成路由标题
 */
function generateTitle(componentName: string): string {
  const titleMap: Record<string, string> = {
    'List': '列表',
    'Add': '添加',
    'Edit': '编辑',
    'Config': '配置',
    'Detail': '详情',
    'View': '查看'
  }
  
  let title = componentName
  
  for (const [key, value] of Object.entries(titleMap)) {
    if (title.endsWith(key)) {
      const prefix = title.slice(0, -key.length)
      const spacedPrefix = prefix.replace(/([A-Z])/g, ' $1').trim()
      title = `${spacedPrefix}${value}`
      break
    }
  }
  
  return title || componentName.replace(/([A-Z])/g, ' $1').trim()
}

/**
 * 判断是否为详情页组件
 */
function isDetailComponent(componentName: string): boolean {
  return ['Detail', 'View', 'Show'].some(k => componentName.includes(k))
}

/**
 * 生成模块子路由路径
 * 
 * 智能路径生成逻辑：
 * 1. 检查特殊映射（用于不符合命名规范的组件）
 * 2. 去除模块代码前缀（避免重复，如 WechatConfig -> Config）
 * 3. List 后缀转换为嵌套路径（如 CategoryList -> category/list）
 * 4. Config 后缀直接映射为 config
 * 5. Detail/View 后缀转换为嵌套路径（如 ContentDetail -> detail）
 * 6. 其他情况使用驼峰转短横线命名
 * 
 * @param componentName - 组件名称，例如：ContentList, CategoryList
 * @param moduleCode - 模块代码，例如：content, advert
 * @returns 子路由路径，例如：list, category/list, config
 * 
 * 示例：
 * - ContentList (content) -> list
 * - CategoryList (content) -> category/list
 * - AdvertPositionList (advert) -> position/list
 * - ContentConfig (content) -> config
 * - ContentDetail (content) -> detail
 * - ContentView (content) -> view
 * - WechatConfig (wechat) -> config (通过 SPECIAL_ROUTE_MAPPINGS)
 */
function generateSubPath(componentName: string, moduleCode: string): string {
  // 1. 检查特殊映射（处理不符合命名规范的组件或菜单使用的特殊路径）
  if (SPECIAL_ROUTE_MAPPINGS[componentName]) {
    return SPECIAL_ROUTE_MAPPINGS[componentName]
  }

  // 2. 去除模块代码前缀（避免路由路径重复，如 WechatConfig 不应生成 wechat-config）
  let subPath = componentName
  const moduleCodePascal = moduleCode.charAt(0).toUpperCase() + moduleCode.slice(1)
  
  if (subPath.startsWith(moduleCodePascal)) {
    subPath = subPath.slice(moduleCodePascal.length)
  }
  
  // 如果去除前缀后为空，使用 index
  if (!subPath) {
    return 'index'
  }

  // 3. 处理 List 后缀 -> 生成嵌套路径 xxx/list
  if (subPath.endsWith('List')) {
    const prefix = subPath.slice(0, -4) // 去掉 List
    if (prefix) {
      return `${toKebabCase(prefix)}/list`
    }
    return 'list'
  }

  // 4. 处理 Config 后缀 -> 直接映射为 config
  if (subPath.endsWith('Config')) {
    return 'config'
  }

  // 5. 处理 Detail/View 后缀 -> 直接映射为 detail/view
  if (subPath === 'Detail') {
    return 'detail'
  }
  if (subPath === 'View') {
    return 'view'
  }

  // 6. 其他情况：驼峰转短横线命名
  return toKebabCase(subPath)
}

/**
 * 生成模块页面路由
 */
function generateModuleRoute(
  filePath: string,
  component: () => Promise<any>,
  options: AdminAutoRouteOptions
): RouteRecordRaw | null {
  const componentName = getComponentName(filePath)
  const debug = options.debug || false
  
  if (options.excludeFiles?.includes(componentName)) {
    if (debug) console.log(`[AdminAutoRoute] 跳过排除文件: ${componentName}`)
    return null
  }
  
  const moduleCode = getModuleCode(filePath)
  if (!moduleCode) {
    if (debug) console.warn(`[AdminAutoRoute] 跳过无模块代码的文件: ${filePath}`)
    return null
  }
  
  if (options.excludeModules?.includes(moduleCode)) {
    if (debug) console.log(`[AdminAutoRoute] 跳过排除模块: ${moduleCode}`)
    return null
  }
  
  const subPath = generateSubPath(componentName, moduleCode)
  let fullPath = `${options.modulePrefix}/${moduleCode}/${subPath}`
  
  if (isDetailComponent(componentName) && !fullPath.includes(':')) {
    fullPath += '/:id'
  }
  
  const title = generateTitle(componentName)
  
  if (debug) {
    console.log(`[AdminAutoRoute] ${componentName} -> ${fullPath}`)
  }
  
  return {
    path: fullPath,
    name: componentName,
    component,
    meta: { title, module: moduleCode, requiresAuth: true }
  }
}

/**
 * 扫描并生成所有后台自动路由
 */
export function generateAdminAutoRoutes(options: Partial<AdminAutoRouteOptions> = {}): RouteRecordRaw[] {
  const finalOptions = { ...defaultOptions, ...options }
  const routes: RouteRecordRaw[] = []
  const debug = finalOptions.debug || false

  if (debug) {
    console.group('[AdminAutoRoute] 开始扫描后台路由')
  }

  const modulePages = import.meta.glob('../views/modules/**/*.vue')
  
  if (debug) {
    console.log(`找到 ${Object.keys(modulePages).length} 个页面文件`)
  }
  
  let skippedCount = 0
  let generatedCount = 0
  
  // 收集所有模块代码
  const moduleCodes = new Set<string>()
  
  for (const [path, importFn] of Object.entries(modulePages)) {
    const component = importFn as () => Promise<any>
    const componentName = getComponentName(path)
    const moduleCode = getModuleCode(path)
    
    if (!moduleCode) {
      if (debug) console.log(`跳过根目录文件: ${path}`)
      skippedCount++
      continue
    }
    
    moduleCodes.add(moduleCode)
    
    const route = generateModuleRoute(path, component, finalOptions)
    if (route) {
      routes.push(route)
      generatedCount++
    } else {
      skippedCount++
    }
  }

  // 为每个模块自动生成共享组件路由（如 ModuleConfig.vue 的 config-base 路由）
  const sharedComponentModules = import.meta.glob('../views/modules/ModuleConfig.vue')
  if (Object.keys(sharedComponentModules).length > 0) {
    const sharedImportFn = sharedComponentModules['../views/modules/ModuleConfig.vue']
    for (const moduleCode of moduleCodes) {
      const moduleCodePascal = moduleCode.charAt(0).toUpperCase() + moduleCode.slice(1)
      const routeName = `${moduleCodePascal}ModuleConfig`
      const existingRoute = routes.find(r => r.name === routeName)
      if (!existingRoute) {
        routes.push({
          path: `${finalOptions.modulePrefix}/${moduleCode}/config-base`,
          name: routeName,
          component: sharedImportFn as () => Promise<any>,
          meta: { title: `${moduleCodePascal}模块配置`, module: moduleCode, requiresAuth: true }
        })
        if (debug) {
          console.log(`[AdminAutoRoute] 自动生成共享组件路由: ${routeName} -> ${finalOptions.modulePrefix}/${moduleCode}/config-base`)
        }
        generatedCount++
      }
    }
  }

  // 排序
  routes.sort((a, b) => {
    const pathA = a.path || ''
    const pathB = b.path || ''
    const moduleA = pathA.split('/')[1] || ''
    const moduleB = pathB.split('/')[1] || ''
    
    if (moduleA !== moduleB) {
      return moduleA.localeCompare(moduleB)
    }
    return pathA.localeCompare(pathB)
  })

  if (debug) {
    console.log(`扫描完成: 生成 ${generatedCount} 条，跳过 ${skippedCount} 条`)
    console.log('路由列表:')
    routes.forEach(route => {
      const meta = route.meta as AdminRouteMeta
      console.log(`  - ${route.path.padEnd(40)} -> ${String(route.name)} (${meta?.title})`)
    })
    console.groupEnd()
  }

  return routes
}

/**
 * 获取所有可用后台路由列表（用于开发调试）
 */
export function getAvailableAdminRoutes(): Array<{ path: string; name: string; module?: string; title?: string }> {
  const routes = generateAdminAutoRoutes({ debug: false })
  return routes.map(route => ({
    path: route.path,
    name: route.name as string,
    module: (route.meta as AdminRouteMeta)?.module,
    title: (route.meta as AdminRouteMeta)?.title
  }))
}

export default generateAdminAutoRoutes
