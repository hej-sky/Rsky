<template>
  <el-dropdown trigger="hover" class="nav-dropdown" @mouseenter="loadNavAccess">
    <span class="nav-link nav-has-child">
      {{ catname }} <span class="arrow-down">▾</span>
    </span>
    <template #dropdown>
      <el-dropdown-menu class="nav-menu">
        <template v-for="item in filteredNavItems" :key="item?.id || item?.catid || Math.random()">
          <el-dropdown-item>
            <router-link
              v-if="item?.type !== 2"
              :to="getNavRoute(item)"
              class="nav-dropdown-link"
              :class="getNavItemClass(item)"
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
      </el-dropdown-menu>
    </template>
  </el-dropdown>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import request from '@/utils/request'
import { useUserStore } from '@/stores/user'

const props = defineProps<{
  catname: string
  catid: number
  type?: number
  items?: any[]
}>()

const userStore = useUserStore()
const navItems = ref<any[]>(props.items || [])
const accessLoaded = ref(false)

/**
 * 过滤导航菜单项
 */
const filteredNavItems = computed(() => {
  if (!navItems.value || navItems.value.length === 0) {
    return []
  }

  return navItems.value.filter(item => {
    if (!item || typeof item !== 'object') {
      return false
    }

    // 没有access_info说明未配置权限，默认公开
    if (!item.access_info) {
      return true
    }

    // 有权限，显示
    if (item.access_info.allowed) {
      return true
    }

    // 无权限但有预览，显示并标记
    if (item.access_info.preview?.allowed) {
      return true
    }

    // 完全无权限，仍然显示但标记
    return true
  })
})

/**
 * 获取导航链接
 */
const getNavRoute = (item: any): string => {
  // 单页类型
  if (item.pagedir) {
    const slug = item.slug || item.pagedir
    if (!slug || /^\d+$/.test(slug)) {
      console.warn(`[NavDropdown] 单页缺失有效slug:`, item)
    }
    return `/page/${slug}`
  }
  // 内容分类（catid为查询参数，非详情页，允许数字）
  return `/module/content/content-list?catid=${item.id || item.catid}`
}

/**
 * 获取导航项CSS类
 */
const getNavItemClass = (item: any): string => {
  if (!item.access_info) {
    return ''
  }

  if (item.access_info.allowed) {
    return 'nav-item-accessible'
  }

  if (item.access_info.preview?.allowed) {
    return 'nav-item-preview'
  }

  return 'nav-item-locked'
}

/**
 * 加载导航项的权限信息
 */
const loadNavAccess = async () => {
  if (accessLoaded.value || !navItems.value.length) {
    return
  }

  accessLoaded.value = true

  // 为每个导航项检查权限
  for (const item of navItems.value) {
    const targetId = item.id || item.catid
    if (!targetId) continue

    try {
      let res
      // 单页类型
      if (item.pagedir) {
        res = await request.get(`/page/${item.slug || targetId}/check-access`)
      } else {
        res = await request.get(`/content/${item.slug || targetId}/check-access`)
      }
      const data = res?.data
      if (data && typeof data === 'object') {
        item.access_info = data
      }
    } catch (error) {
      console.error(`加载导航项权限失败: ${item.catname}`, error)
    }
  }
}

onMounted(() => {
  // 如果用户已登录，加载会员组信息
  if (userStore.isLoggedIn && !userStore.membershipInfo) {
    userStore.fetchMembershipInfo()
  }
})
</script>

<style scoped>
.nav-dropdown {
  display: inline-block;
}

.nav-link {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  transition: all 0.2s ease;
}

.nav-link:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.arrow-down {
  font-size: 10px;
  opacity: 0.7;
}

.nav-menu {
  min-width: 150px;
}

.nav-dropdown-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
  color: #303133;
  width: 100%;
  padding: 4px 0;
}

.nav-dropdown-link:hover {
  color: #409eff;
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
