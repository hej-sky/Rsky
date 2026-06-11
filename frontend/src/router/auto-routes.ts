/**
 * 前端自动路由生成器
 * 
 * 基于文件系统的路由自动发现机制
 * 通过 import.meta.glob 扫描 views 目录下的所有 .vue 文件
 * 根据文件路径和命名约定自动生成路由配置
 * 
 * 使用方式：
 * 1. 在 views/ 目录下新增 .vue 文件
 * 2. 遵循命名规范（如 ContentList.vue, ContentDetail.vue）
 * 3. 路由会自动生成并注册
 * 
 * 调试说明：
 * - 开发模式下会自动输出详细的路由生成日志
 * - 日志前缀为 [AutoRoute]，可在浏览器控制台过滤查看
 * - 包含文件扫描、路由生成、过滤、排序等全过程日志
 */
import type { RouteRecordRaw } from 'vue-router'

/**
 * 路由元数据接口
 */
export interface RouteMeta {
  /** 页面标题 */
  title?: string
  /** 是否需要登录 */
  requiresAuth?: boolean
  /** 模块代码 */
  module?: string
  /** 是否公开访问 */
  public?: boolean
  /** 其他自定义元数据 */
  [key: string]: any
}

/**
 * 自动路由配置选项
 */
export interface AutoRouteOptions {
  /** 模块路由前缀，默认为 'module' */
  modulePrefix?: string
  /** 是否启用调试日志 */
  debug?: boolean
  /** 需要排除的文件名列表 */
  excludeFiles?: string[]
  /** 特殊路由映射配置 */
  specialRoutes?: Record<string, Partial<RouteRecordRaw>>
}

/**
 * 默认配置
 */
const defaultOptions: AutoRouteOptions = {
  modulePrefix: 'module',
  debug: import.meta.env.VITE_ENABLE_ROUTE_LOG === 'true',
  excludeFiles: [],
  specialRoutes: {}
}

/**
 * 日志工具函数
 * 根据 debug 配置决定是否输出日志
 */
const logger = {
  log: (enabled: boolean, ...args: any[]) => {
    if (enabled) {
      console.log('[AutoRoute]', ...args)
    }
  },
  warn: (enabled: boolean, ...args: any[]) => {
    if (enabled) {
      console.warn('[AutoRoute][WARN]', ...args)
    }
  },
  error: (enabled: boolean, ...args: any[]) => {
    if (enabled) {
      console.error('[AutoRoute][ERROR]', ...args)
    }
  },
  group: (enabled: boolean, label: string) => {
    if (enabled) {
      console.group(`[AutoRoute] ${label}`)
    }
  },
  groupEnd: (enabled: boolean) => {
    if (enabled) {
      console.groupEnd()
    }
  }
}

/**
 * 将驼峰命名转换为短横线命名
 * ContentList -> content-list
 * UserCenter -> user-center
 */
function toKebabCase(str: string): string {
  return str.replace(/([a-z0-9])([A-Z])/g, '$1-$2').toLowerCase()
}

/**
 * 从文件名提取组件名称（去除 .vue 后缀）
 */
function getComponentName(filePath: string): string {
  const fileName = filePath.split('/').pop() || ''
  return fileName.replace('.vue', '')
}

/**
 * 生成路由标题
 * ContentList -> Content List
 * UserCenter -> User Center
 */
function generateTitle(componentName: string): string {
  return componentName.replace(/([A-Z])/g, ' $1').trim()
}

/**
 * 判断是否为详情页组件
 * ContentDetail, PageDetail, FeedbackView 等
 */
function isDetailComponent(componentName: string): boolean {
  const detailKeywords = ['Detail', 'View', 'Show']
  return detailKeywords.some(keyword => componentName.includes(keyword))
}

/**
 * 判断是否为表单页组件
 * Add, Edit, Config 等
 */
function isFormComponent(componentName: string): boolean {
  const formKeywords = ['Add', 'Edit', 'Config', 'Form']
  return formKeywords.some(keyword => componentName.includes(keyword))
}

/**
 * 生成根级页面路由
 * 例如：views/Home.vue -> path: '/'
 *      views/Login.vue -> path: '/login'
 */
function generateRootRoute(
  filePath: string,
  component: () => Promise<any>,
  options: AutoRouteOptions
): RouteRecordRaw | null {
  const componentName = getComponentName(filePath)
  const debug = options.debug || false
  
  logger.log(debug, `处理根级文件: ${filePath} -> ${componentName}`)
  
  // 跳过排除的文件
  if (options.excludeFiles?.includes(componentName)) {
    logger.log(debug, `  ⏭️ 跳过（在排除列表中）: ${componentName}`)
    return null
  }

  // 特殊路由处理
  if (options.specialRoutes?.[componentName]) {
    logger.log(debug, `  ✨ 应用特殊路由配置: ${componentName}`)
    return {
      path: '/',
      name: componentName,
      component,
      meta: { title: componentName, public: true },
      ...options.specialRoutes[componentName]
    } as RouteRecordRaw
  }

  // Home 页面特殊处理
  if (componentName === 'Home') {
    logger.log(debug, `  🏠 生成首页路由: /`)
    return {
      path: '/',
      name: 'Home',
      component,
      meta: { title: '首页', public: true }
    }
  }

  // 其他根级页面
  const path = componentName === 'NotFound' 
    ? '/:pathMatch(.*)*' 
    : `/${toKebabCase(componentName)}`

  const isPublic = ['Login', 'Register', 'NotFound'].includes(componentName)

  logger.log(debug, `  ✅ 生成路由: ${path} -> ${componentName} (公开: ${isPublic})`)

  return {
    path,
    name: componentName,
    component,
    meta: {
      title: generateTitle(componentName),
      public: isPublic
    }
  }
}

/**
 * 生成模块页面路由
 * 例如：views/modules/content/ContentList.vue 
 *      -> path: '/module/content/content-list'
 */
function generateModuleRoute(
  filePath: string,
  component: () => Promise<any>,
  options: AutoRouteOptions
): RouteRecordRaw | null {
  const componentName = getComponentName(filePath)
  const debug = options.debug || false
  
  logger.log(debug, `处理模块文件: ${filePath}`)
  
  // 跳过排除的文件
  if (options.excludeFiles?.includes(componentName)) {
    logger.log(debug, `  ⏭️ 跳过（在排除列表中）: ${componentName}`)
    return null
  }

  // 解析模块路径
  // filePath 格式：../views/modules/content/ContentList.vue
  const pathParts = filePath.split('/')
  const moduleIndex = pathParts.indexOf('modules')
  
  if (moduleIndex === -1 || moduleIndex >= pathParts.length - 1) {
    logger.warn(debug, `无效的模块路径: ${filePath}`)
    return null
  }

  const moduleCode = pathParts[moduleIndex + 1] // content
  const routePath = toKebabCase(componentName) // content-list

  logger.log(debug, `  📦 模块代码: ${moduleCode}`)
  logger.log(debug, `  🏷️  组件名称: ${componentName}`)
  logger.log(debug, `  🔀 路径转换: ${componentName} -> ${routePath}`)

  // 生成完整路径
  let fullPath = `/${options.modulePrefix}/${moduleCode}/${routePath}`

  // 详情页自动添加 :id 参数
  const isDetail = isDetailComponent(componentName)
  if (isDetail) {
    fullPath += '/:id'
    logger.log(debug, `  📄 详情页，自动添加 :id 参数`)
  }

  // 生成标题
  const title = generateTitle(componentName)
  
  // 组件类型检测
  const isForm = isFormComponent(componentName)
  if (isForm) {
    logger.log(debug, `  📝 检测到表单组件`)
  }

  // 修复 P0-12: 自动注入 requiresAuth 元信息
  // 根据组件命名约定判断：
  // - UserCenter / Profile / Membership / Order / My* 等需要登录
  // - 其他默认 requireAccess = true（权限系统决定）
  const requiresAuth = shouldRequireAuth(componentName, filePath)
  const requiresMembership = shouldRequireMembership(componentName, filePath)

  logger.log(debug, `  ✅ 生成路由: ${fullPath} -> ${componentName} (${title})`)

  return {
    path: fullPath,
    name: componentName,
    component,
    meta: {
      title,
      module: moduleCode,
      // 修复 P0-12: 显式声明鉴权要求，不再依赖 accessGuard 拼接路径判断
      requiresAuth,
      requiresMembership,
    }
  }
}

/**
 * 修复 P0-12: 根据组件命名约定判断是否需要登录
 * 约定规则：
 *  - UserCenter / Profile / Membership / Order / My* / Settings 等个人页面需要登录
 *  - Login / Register / ForgotPassword 等公开页面不需要登录
 */
function shouldRequireAuth(componentName: string, filePath: string): boolean {
  const authRequiredPatterns = [
    /^UserCenter$/, /^UserCenter\w*$/,
    /^Profile/, /^My\w+/,
    /^Membership/, /^Order/, /^Settings/,
  ]
  const publicPatterns = [
    /^Login/, /^Register/, /^Forgot/,
    /^Home$/, /^Index$/, /^NotFound/,
  ]
  if (publicPatterns.some(p => p.test(componentName))) return false
  if (authRequiredPatterns.some(p => p.test(componentName))) return true
  // demo 文件需要登录
  if (filePath.includes('/demo/')) return true
  return false
}

/**
 * 修复 P0-12: 根据组件命名约定判断是否需要会员权限
 */
function shouldRequireMembership(componentName: string, filePath: string): boolean {
  // 修复：ContentDetail/PageDetail 的权限由后端 check-access 接口动态判断，
  // 不应在路由层强制要求会员身份（否则未登录用户永远无法访问公开内容）
  // 这里只对真正需要会员身份才能访问的页面（如会员中心）返回 true
  if (/Membership/.test(componentName)) return true
  return false
}

/**
 * 扫描并生成所有自动路由
 */
export function generateAutoRoutes(options: Partial<AutoRouteOptions> = {}): RouteRecordRaw[] {
  const finalOptions = { ...defaultOptions, ...options }
  const routes: RouteRecordRaw[] = []
  const debug = finalOptions.debug || false

  logger.group(debug, '开始路由扫描')
  logger.log(debug, `🔧 配置选项:`, finalOptions)
  logger.log(debug, `📂 扫描路径: ../views/*.vue, ../views/modules/**/*.vue`)

  // 1. 扫描根级页面 (views/*.vue)
  logger.group(debug, '步骤 1: 扫描根级页面')
  const rootPages = import.meta.glob('../views/*.vue')
  logger.log(debug, `📄 找到 ${Object.keys(rootPages).length} 个根级页面文件`)
  logger.log(debug, `文件列表:`, Object.keys(rootPages))
  
  let rootRouteCount = 0
  for (const [path, importFn] of Object.entries(rootPages)) {
    const route = generateRootRoute(path, importFn as () => Promise<any>, finalOptions)
    if (route) {
      routes.push(route)
      rootRouteCount++
    }
  }
  logger.log(debug, `✅ 根级页面生成 ${rootRouteCount} 条路由`)
  logger.groupEnd(debug)

  // 2. 扫描模块页面 (views/modules/**/*.vue)
  logger.group(debug, '步骤 2: 扫描模块页面')
  const modulePages = import.meta.glob('../views/modules/**/*.vue')
  logger.log(debug, `📄 找到 ${Object.keys(modulePages).length} 个模块页面文件`)
  logger.log(debug, `文件列表:`, Object.keys(modulePages))
  
  let moduleRouteCount = 0
  for (const [path, importFn] of Object.entries(modulePages)) {
    const route = generateModuleRoute(path, importFn as () => Promise<any>, finalOptions)
    if (route) {
      routes.push(route)
      moduleRouteCount++
    }
  }
  logger.log(debug, `✅ 模块页面生成 ${moduleRouteCount} 条路由`)
  logger.groupEnd(debug)

  // 3. 对路由进行排序，确保特殊路由在最后
  logger.group(debug, '步骤 3: 路由排序')
  logger.log(debug, `排序前路由数量: ${routes.length}`)
  
  routes.sort((a, b) => {
    // 404 路由必须放在最后
    if (a.path.includes('pathMatch')) return 1
    if (b.path.includes('pathMatch')) return -1
    // 其他路由按路径字母顺序排序
    return a.path.localeCompare(b.path)
  })

  logger.log(debug, `排序完成，404 路由已移至最后`)
  logger.groupEnd(debug)

  // 4. 输出路由摘要
  logger.group(debug, '路由生成摘要')
  logger.log(debug, `📊 统计信息:`)
  logger.log(debug, `  - 根级页面: ${rootRouteCount} 条`)
  logger.log(debug, `  - 模块页面: ${moduleRouteCount} 条`)
  logger.log(debug, `  - 总计: ${routes.length} 条`)
  
  logger.log(debug, `\n📋 路由列表:`)
  routes.forEach((route, index) => {
    const meta = route.meta as RouteMeta
    const icon = route.path.includes('pathMatch') ? '🚫' : 
                 meta?.public ? '🔓' : '🔒'
    logger.log(debug, `  ${index + 1}. ${icon} ${route.path.padEnd(40)} -> ${route.name}${meta?.module ? ` [${meta.module}]` : ''}`)
  })
  logger.groupEnd(debug)

  return routes
}

/**
 * 获取所有可用路由列表（用于开发调试）
 */
export function getAvailableRoutes(): Array<{ path: string; name: string; module?: string }> {
  const routes = generateAutoRoutes({ debug: false })
  return routes.map(route => ({
    path: route.path,
    name: route.name as string,
    module: (route.meta as RouteMeta)?.module
  }))
}

export default generateAutoRoutes
