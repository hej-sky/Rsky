/**
 * 用户状态垫片：替代 admin/src/stores/user.ts（pinia + router 依赖）
 *
 * 复用 admin-cdn 的 localStorage 约定（token / userInfo），并把 /auth/info 返回的
 * permissions 同步到 localStorage('admin_permissions')，供 v-permission 指令使用。
 */
import { ref, computed } from 'vue'
import { setPermissions, clearPermissions } from '@/utils/permission'

function readUserInfo() {
  try {
    const raw = localStorage.getItem('userInfo')
    return raw ? JSON.parse(raw) : null
  } catch (e) {
    return null
  }
}

const token = ref(localStorage.getItem('token') || '')
const userInfo = ref(readUserInfo())

function setToken(newToken) {
  token.value = newToken || ''
  if (newToken) localStorage.setItem('token', newToken)
  else localStorage.removeItem('token')
}

function setUserInfo(info) {
  userInfo.value = info || null
  try {
    if (info) localStorage.setItem('userInfo', JSON.stringify(info))
    else localStorage.removeItem('userInfo')
  } catch (e) {
    /* ignore quota */
  }
  if (info && Array.isArray(info.permissions)) {
    setPermissions(info.permissions)
  }
}

function logout() {
  token.value = ''
  userInfo.value = null
  localStorage.removeItem('token')
  localStorage.removeItem('userInfo')
  clearPermissions()
}

export function useUserStore() {
  return {
    get token() {
      return token.value
    },
    get userInfo() {
      return userInfo.value
    },
    get isLoggedIn() {
      return !!token.value
    },
    get isSuperAdmin() {
      return !!(userInfo.value && userInfo.value.permissions && userInfo.value.permissions.indexOf('*') >= 0)
    },
    tokenRef: token,
    userInfoRef: userInfo,
    setToken,
    setUserInfo,
    logout,
  }
}

export { token, userInfo, setToken, setUserInfo, logout, computed }