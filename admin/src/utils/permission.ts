/**
 * 权限管理工具
 * 用于存储和检查用户权限
 */

const PERMISSION_STORAGE_KEY = 'admin_permissions'

/**
 * 存储用户权限到本地存储
 * @param permissions 权限编码数组，如 ['admin:add', 'admin:edit']
 */
export function setPermissions(permissions: string[]): void {
  localStorage.setItem(PERMISSION_STORAGE_KEY, JSON.stringify(permissions))
}

/**
 * 获取用户拥有的所有权限
 * @returns 权限编码数组
 */
export function getPermissions(): string[] {
  const permissions = localStorage.getItem(PERMISSION_STORAGE_KEY)
  if (!permissions) return []
  try {
    const parsed = JSON.parse(permissions)
    return Array.isArray(parsed) ? parsed : []
  } catch {
    return []
  }
}

/**
 * 检查用户是否拥有指定权限
 * @param code 权限编码，如 'admin:add'
 * @returns 是否拥有该权限
 */
export function hasPermission(code: string): boolean {
  const permissions = getPermissions()
  // 超级管理员拥有所有权限
  if (permissions.includes('*')) {
    return true
  }
  return permissions.includes(code)
}

/**
 * 检查用户是否拥有任意一个指定权限
 * @param codes 权限编码数组
 * @returns 是否拥有任意一个权限
 */
export function hasAnyPermission(codes: string[]): boolean {
  const permissions = getPermissions()
  // 与 hasPermission 保持一致：超级管理员的 '*' 通配所有权限
  if (permissions.includes('*')) return true
  return codes.some(code => permissions.includes(code))
}

/**
 * 检查用户是否拥有所有指定权限
 * @param codes 权限编码数组
 * @returns 是否拥有所有权限
 */
export function hasAllPermissions(codes: string[]): boolean {
  const permissions = getPermissions()
  if (permissions.includes('*')) return true
  return codes.every(code => permissions.includes(code))
}

/**
 * 清除用户权限（退出登录时调用）
 */
export function clearPermissions(): void {
  localStorage.removeItem(PERMISSION_STORAGE_KEY)
}
