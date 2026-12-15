/**
 * 权限指令（v-permission）
 * 
 * 用于根据用户权限控制元素的显示/隐藏
 * 
 * 使用示例：
 * <el-button v-permission="'admin:add'">添加</el-button>
 * <el-button v-permission="['admin:add', 'admin:edit']">添加或编辑</el-button>
 * <el-button v-permission="{ code: 'admin:delete', type: 'all' }">删除</el-button>
 * 
 * 注意：使用 CSS display:none 隐藏而非删除 DOM 节点，
 * 避免与 KeepAlive 缓存冲突导致组件恢复时白屏。
 *
 * 实现说明：Vue 3 的自定义指令只支持 mounted / updated 等钩子，
 * 不存在 `activated` 指令钩子（那是 KeepAlive 的组件钩子），
 * 因此 KeepAlive 激活后重新检查权限依赖 updated 钩子完成。
 */
import type { Directive, DirectiveBinding } from 'vue'
import { hasPermission, hasAnyPermission, hasAllPermissions } from '@/utils/permission'

interface PermissionBinding {
  code: string | string[]
  type?: 'any' | 'all' // any: 拥有任意一个权限即可, all: 需要拥有所有权限
}

function checkPermission(binding: DirectiveBinding): boolean {
  const value = binding.value
  
  // 支持字符串形式：v-permission="'admin:add'"
  if (typeof value === 'string') {
    return hasPermission(value)
  }
  
  // 支持数组形式：v-permission="['admin:add', 'admin:edit']"
  if (Array.isArray(value)) {
    return hasAnyPermission(value)
  }
  
  // 支持对象形式：v-permission="{ code: 'admin:add', type: 'any' }"
  if (typeof value === 'object' && value !== null) {
    const { code, type = 'any' } = value as PermissionBinding
    
    if (typeof code === 'string') {
      return hasPermission(code)
    }
    
    if (Array.isArray(code)) {
      return type === 'all' ? hasAllPermissions(code) : hasAnyPermission(code)
    }
  }
  
  return true
}

// 保存原始 display 值，用于恢复
const originalDisplay = new WeakMap<HTMLElement, string>()

function applyPermission(el: HTMLElement, binding: DirectiveBinding) {
  if (!checkPermission(binding)) {
    // 用 CSS 隐藏代替 DOM 删除，避免与 KeepAlive 冲突
    if (!originalDisplay.has(el)) {
      originalDisplay.set(el, el.style.display)
    }
    el.style.display = 'none'
  } else {
    // 有权限时恢复原始 display
    const saved = originalDisplay.get(el)
    if (saved !== undefined) {
      el.style.display = saved
      originalDisplay.delete(el)
    }
  }
}

export const permission: Directive = {
  mounted(el, binding) {
    applyPermission(el, binding)
  },
  updated(el, binding) {
    // 权限数据异步加载完成、或 KeepAlive 恢复导致重新渲染时，都会触发 updated
    applyPermission(el, binding)
  }
}

export default permission
