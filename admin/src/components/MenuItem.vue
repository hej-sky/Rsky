<template>
  <!-- 叶子菜单项：有路径且无子菜单 -->
  <el-menu-item v-if="isLeaf" :index="String(item.path)" @mouseenter="handleHover">
    <el-icon v-if="showIcon" class="menu-icon">
      <component :is="iconComponent" />
    </el-icon>
    <span>{{ item.name }}</span>
  </el-menu-item>

  <!-- 子菜单：递归渲染任意层级（原 Layout.vue 中侧栏/顶栏两处模板已合并到此） -->
  <el-sub-menu v-else-if="hasChildren" :index="subIndex">
    <template #title>
      <el-icon v-if="showIcon" class="menu-icon">
        <component :is="iconComponent" />
      </el-icon>
      <span>{{ item.name }}</span>
    </template>

    <!-- 注意：v-if 不能与 v-for 写在同一个元素上，由本组件根节点自行分支处理 -->
    <MenuItem
      v-for="child in item.children"
      :key="child.id"
      :item="child"
      :depth="depth + 1"
      :index-prefix="indexPrefix"
      @prefetch="(path: string) => emit('prefetch', path)"
    />
  </el-sub-menu>
</template>

<script setup lang="ts">
/**
 * 后台菜单递归项组件
 *
 * 把 Layout.vue 中「侧边菜单」「顶部菜单」两处重复的 el-menu-item / el-sub-menu 模板
 * 收敛为单个递归组件，支持任意层级菜单渲染。
 *
 * Props：
 * - item: 菜单节点（{ id, name, icon, path, children }）
 * - depth: 当前层级（0 = 一级菜单），用于控制图标显示
 * - indexPrefix: 子菜单 index 前缀；传入后使用 `{prefix}{id}`（顶部菜单用 `top-sub-`），
 *   否则沿用侧栏规则 `item.path || 'sub-' + id`
 *
 * Emits：
 * - prefetch(path)：鼠标悬停叶子菜单时通知父组件预加载对应路由
 */
import { computed } from 'vue'
import { resolveMenuIcon } from '@/utils/menuIcons'
import type { Component } from 'vue'

defineOptions({ name: 'MenuItem' })

interface MenuNode {
  id: number | string
  name: string
  icon?: string | null
  path?: string | null
  children?: MenuNode[]
}

const props = withDefaults(
  defineProps<{
    item: MenuNode
    depth?: number
    indexPrefix?: string
  }>(),
  { depth: 0, indexPrefix: '' }
)

const emit = defineEmits<{
  (e: 'prefetch', path: string): void
}>()

/** 是否存在子菜单 */
const hasChildren = computed(() => Array.isArray(props.item.children) && props.item.children.length > 0)
/** 是否叶子节点（必须有可跳转路径） */
const isLeaf = computed(() => !hasChildren.value && !!props.item.path)
/** 一级菜单或配置了图标的子菜单才显示图标（与原有模板一致） */
const showIcon = computed(() => !!props.item.icon || props.depth === 0)
/** 图标解析：走白名单映射，未登记时回退 Document */
const iconComponent = computed<Component>(() => resolveMenuIcon(props.item.icon))
/** 子菜单 index：顶部菜单用前缀+id，侧边菜单优先用 path */
const subIndex = computed(() => {
  if (props.indexPrefix) return `${props.indexPrefix}${props.item.id}`
  return props.item.path || `sub-${props.item.id}`
})

/** 鼠标悬停叶子菜单时通知父组件预加载路由 */
const handleHover = () => {
  if (props.item.path) emit('prefetch', String(props.item.path))
}
</script>

<style scoped>
/* 菜单图标基础样式（原 Layout.vue 的 .menu-icon 规则，随组件迁移以适配子组件作用域） */
.menu-icon {
  font-size: 17px;
  transition: transform 0.16s ease;
}
</style>