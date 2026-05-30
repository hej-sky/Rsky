<template>
  <template v-for="item in filteredItems" :key="item?.catid || Math.random()">
    <el-dropdown
      v-if="item?.children && item.children.length && level < 2"
      trigger="hover"
      placement="right-start"
      class="nav-sub-dropdown"
    >
      <span class="nav-dropdown-item nav-has-child">
        {{ item?.catname || '' }} <span class="arrow-right">›</span>
      </span>
      <template #dropdown>
        <el-dropdown-menu class="nav-sub-menu">
          <NavSubMenu :items="item.children" :level="level + 1" :get-nav-route="getNavRoute" :is-active="isActive" />
        </el-dropdown-menu>
      </template>
    </el-dropdown>
    <el-dropdown-item v-else>
      <router-link
        v-if="item?.type !== 2"
        :to="getNavRoute(item)"
        class="nav-dropdown-link"
        :class="{ active: isActive(item) }"
      >
        {{ item?.catname || '' }}
        <el-tag v-if="item?.access_info && !item.access_info.allowed" size="small" type="warning" effect="plain" class="nav-lock-tag">
          🔒
        </el-tag>
      </router-link>
      <a
        v-else
        :href="item?.pclink || '#'"
        :target="item?.target === 1 ? '_blank' : '_self'"
        class="nav-dropdown-link"
        rel="noopener"
      >
        {{ item?.catname || '' }}
        <el-tag v-if="item?.access_info && !item.access_info.allowed" size="small" type="warning" effect="plain" class="nav-lock-tag">
          🔒
        </el-tag>
      </a>
    </el-dropdown-item>
  </template>
</template>

<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
  items: any[]
  level: number
  getNavRoute: (item: any) => string
  isActive: (item: any) => boolean
}>()

/**
 * 过滤导航菜单项，根据权限显示/隐藏或标记
 * 
 * 过滤逻辑：
 * - 有权限的项目正常显示
 * - 无权限但有预览的项目显示并标记🔒
 * - 完全无权限且无预览的项目可选择隐藏或显示并标记
 */
const filteredItems = computed(() => {
  if (!props.items || props.items.length === 0) {
    return []
  }

  return props.items.filter(item => {
    if (!item || typeof item !== 'object') {
      return false
    }

    if (!item.access_info) {
      return true
    }

    if (item.access_info.allowed) {
      return true
    }

    if (item.access_info.preview?.allowed) {
      return true
    }

    return true
  })
})
</script>

<style scoped>
.nav-dropdown-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.nav-lock-tag {
  font-size: 10px;
  padding: 0 4px;
  height: 16px;
  line-height: 14px;
}

/* 可访问的导航项 */
.nav-item-accessible {
  color: inherit;
}

/* 可预览的导航项 */
.nav-item-preview {
  opacity: 0.8;
}

/* 需要权限的导航项 */
.nav-item-locked {
  opacity: 0.6;
}
</style>
