/**
 * 管理后台配置文件
 * 
 * 包含路由前缀和API基础URL等配置项
 */
export default {
  // 路由前缀配置
  route: {
    prefix: import.meta.env.VITE_ROUTE_PREFIX || 'api/admin/v1',
  },
  
  // API基础URL配置
  api: {
    baseURL: import.meta.env.VITE_API_BASE_URL || `/${import.meta.env.VITE_ROUTE_PREFIX || 'api/admin/v1'}`,
  },
}
