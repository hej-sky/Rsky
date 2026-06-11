<script setup lang="ts" generic="T">
/**
 * 通用虚拟列表组件
 *
 * 修复 P1-25: 长列表渲染性能优化
 * - 仅渲染可视区域 + buffer 范围内的 DOM
 * - 1 万行数据下保持 60fps 滚动
 *
 * 使用：
 *   <VirtualList :items="list" :item-height="60" :buffer-size="5">
 *     <template #default="{ item, index }">
 *       <div>{{ item.name }}</div>
 *     </template>
 *   </VirtualList>
 */
import { computed, ref, onMounted, onBeforeUnmount } from 'vue'

interface Props {
  items: T[]
  itemHeight: number
  bufferSize?: number
  height?: string
}

const props = withDefaults(defineProps<Props>(), {
  bufferSize: 5,
  height: '600px'
})

const scrollTop = ref(0)
const containerRef = ref<HTMLElement | null>(null)
let rafId: number | null = null

const totalHeight = computed(() => props.items.length * props.itemHeight)

const visibleRange = computed(() => {
  const containerH = containerRef.value?.clientHeight || 0
  const start = Math.max(0, Math.floor(scrollTop.value / props.itemHeight) - props.bufferSize)
  const end = Math.min(
    props.items.length,
    Math.ceil((scrollTop.value + containerH) / props.itemHeight) + props.bufferSize
  )
  return { start, end }
})

const visibleItems = computed(() => {
  const { start, end } = visibleRange.value
  return props.items.slice(start, end).map((item, idx) => ({
    item,
    index: start + idx,
    offsetY: (start + idx) * props.itemHeight
  }))
})

const offsetY = computed(() => visibleRange.value.start * props.itemHeight)

function onScroll(e: Event): void {
  if (rafId !== null) return
  rafId = requestAnimationFrame(() => {
    scrollTop.value = (e.target as HTMLElement).scrollTop
    rafId = null
  })
}

onMounted(() => {
  // 初始检查
  if (containerRef.value) {
    scrollTop.value = containerRef.value.scrollTop
  }
})

onBeforeUnmount(() => {
  if (rafId !== null) cancelAnimationFrame(rafId)
})
</script>

<template>
  <div
    ref="containerRef"
    class="virtual-list"
    :style="{ height, overflowY: 'auto' }"
    @scroll="onScroll"
  >
    <div class="virtual-list__phantom" :style="{ height: `${totalHeight}px` }">
      <div class="virtual-list__content" :style="{ transform: `translateY(${offsetY}px)` }">
        <div
          v-for="row in visibleItems"
          :key="row.index"
          class="virtual-list__row"
          :style="{ height: `${itemHeight}px` }"
        >
          <slot :item="row.item" :index="row.index" />
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.virtual-list {
  position: relative;
  width: 100%;
}
.virtual-list__phantom {
  position: relative;
  width: 100%;
}
.virtual-list__content {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
}
.virtual-list__row {
  width: 100%;
}
</style>
