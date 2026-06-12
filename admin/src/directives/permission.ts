/**
 * 权限指令（v-permission）
 * 
 * 用于根据用户权限控制元素的显示/隐藏
 * 
 * 使用示例：
 * <el-button v-permission="'admin:add'">添加</el-button>
 * <el-button v-permission="['admin:add', 'admin:edit']">添加或编辑</el-button>
 * <el-button v-permission="{ code: 'admin:delete', type: 'all' }">删除</el-button>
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

export const permission: Directive = {
  mounted(el, binding) {
    if (!checkPermission(binding)) {
      el.parentNode?.removeChild(el)
    }
  },
  updated(el, binding) {
    if (!checkPermission(binding)) {
      el.parentNode?.removeChild(el)
    }
  }
}

export default permission
