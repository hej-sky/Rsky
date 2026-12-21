/**
 * 公开访问地址工具（后台 admin）
 *
 * 约定：代码里不写死任何域名 / 端口，统一从构建期环境变量读取：
 * - VITE_PUBLIC_ORIGIN       站点对外访问基址（例如 https://cms.example.com）
 *                             留空时：生产环境用根相对路径（与后端同源），开发环境回退到
 *                             VITE_PROXY_TARGET（Vite 代理的后端地址）
 * - VITE_FRONTEND_BASE_PATH  前台展示站基础路径（与 frontend/.env 的 VITE_BASE_PATH 保持一致）
 */

/** 对外访问基址（无尾部斜杠；生产同源部署时为空串） */
export const PUBLIC_ORIGIN = (
  import.meta.env.VITE_PUBLIC_ORIGIN ||
  (import.meta.env.DEV ? import.meta.env.VITE_PROXY_TARGET || '' : '')
).replace(/\/+$/, '')

/** 前台展示站基础路径（无尾部斜杠；未配置时为空串 = 站点根） */
export const FRONTEND_BASE_PATH = (import.meta.env.VITE_FRONTEND_BASE_PATH || '/').replace(/\/+$/, '')

/**
 * 拼接可直接访问的地址（根相对路径或完整 URL）
 *
 * 已是绝对地址（http(s)://、//）或 mailto:/tel: 链接时原样返回。
 */
export function publicUrl(path: string): string {
  if (!path) return path
  if (/^(https?:)?\/\//i.test(path) || /^(mailto:|tel:)/i.test(path)) return path
  return PUBLIC_ORIGIN + (path.startsWith('/') ? path : `/${path}`)
}

/**
 * 前台展示站页面地址（自动带上前台基础路径，如 /app）
 *
 * @param routePath 前台 SPA 内部路由路径，例如 module/content/content-detail/abc
 * @param origin    可选：显式指定域名（如模块级 frontend_domain 覆盖值）；不传用 PUBLIC_ORIGIN
 */
export function appUrl(routePath: string, origin?: string): string {
  const base = (origin === undefined ? PUBLIC_ORIGIN : origin).replace(/\/+$/, '')
  return `${base}${FRONTEND_BASE_PATH}/${routePath.replace(/^\//, '')}`
}