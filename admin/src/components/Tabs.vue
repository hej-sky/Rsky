<!-- 标签页管理组件 -->
<template>
  <!-- 标签页容器 -->
  <div class="tabs-container">
    <!-- 左滚动按钮 -->
    <div v-if="scrollable && !isMobile" class="tabs-nav-btn" @click="scrollLeft">
      <el-icon><ArrowLeft /></el-icon>
    </div>
    <!-- 标签页滚动区域 -->
    <div class="tabs-scroll" ref="scrollRef">
      <!-- 标签页列表 -->
      <div class="tabs-list">
        <!-- 单个标签页项 -->
        <div
          v-for="tab in tabs"
          :key="tab.path"
          class="tab-item"
          :class="{ active: currentPath === tab.path }"
          @click="switchTab(tab.path)"
        >
          <!-- 标签页图标 -->
          <span class="tab-icon">
            <component :is="getIcon(tab.path)" />
          </span>
          <!-- 标签页标题 -->
          <span class="tab-title">{{ getTitle(tab.path) }}</span>
          <!-- 标签页关闭按钮（仪表盘和仅剩一个标签时不显示） -->
          <span
            v-if="tabs.length > 1 && tab.path !== '/dashboard'"
            class="tab-close"
            @click.stop="closeTab(tab.path)"
          >
            <Close />
          </span>
        </div>
      </div>
    </div>
    <!-- 右滚动按钮 -->
    <div v-if="scrollable && !isMobile" class="tabs-nav-btn" @click="scrollRight">
      <el-icon><ArrowRight /></el-icon>
    </div>
    <!-- 标签页操作菜单（关闭其他/关闭全部） -->
    <div v-if="tabs.length > 1" class="tabs-actions">
      <el-dropdown trigger="click">
        <el-button link size="small" class="actions-btn">
          <el-icon><More /></el-icon>
        </el-button>
        <template #dropdown>
          <el-dropdown-menu>
            <!-- 关闭其他标签页 -->
            <el-dropdown-item @click="closeOthers">
              <el-icon><Close /></el-icon>关闭其他
            </el-dropdown-item>
            <!-- 关闭全部标签页 -->
            <el-dropdown-item @click="closeAll">
              <el-icon><Delete /></el-icon>关闭全部
            </el-dropdown-item>
          </el-dropdown-menu>
        </template>
      </el-dropdown>
    </div>
  </div>
</template>

<script setup lang="ts">
// Vue 核心依赖
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue'
// 路由相关
import { useRouter, useRoute } from 'vue-router'
// 图标组件
import { Close, More, Delete, ArrowLeft, ArrowRight } from '@element-plus/icons-vue'
import { resolveMenuIcon } from '@/utils/menuIcons'
// 网络请求工具
import request from '@/utils/request'

const router = useRouter()
const route = useRoute()

// 标签页数据类型
interface Tab {
  path: string
  title: string
}

// 标签页列表
const tabs = ref<Tab[]>([])
// 当前路由路径
const currentPath = computed(() => route.path)
// 是否可滚动（标签页超出容器宽度时）
const scrollable = ref(false)
// 滚动容器引用
const scrollRef = ref<HTMLElement | null>(null)
// 菜单数据映射（路径 -> 标题和图标）
const menuData = ref<Record<string, { title: string; icon: string }>>({})
// 是否移动端
const isMobile = ref(false)

// 检测是否移动端设备
const checkMobile = () => {
  isMobile.value = window.innerWidth < 768
}

// 根据路径获取标签页标题
const getTitle = (path: string) => {
  if (menuData.value[path]?.title) {
    return menuData.value[path].title
  }
  const routeItem = router.getRoutes().find(r => r.path === path)
  if (routeItem?.meta?.title) {
    return routeItem.meta.title as string
  }
  return path.split('/').pop() || '未知页面'
}

// 根据路径获取标签页图标
const getIcon = (path: string) => {
  return resolveMenuIcon(menuData.value[path]?.icon)
}

// 加载菜单数据（优先从缓存读取）
const loadMenuData = async () => {
  try {
    const cached = sessionStorage.getItem('rskycms_menu_tree')
    if (cached) {
      const menus = JSON.parse(cached)
      buildMenuMap(menus)
      updateTabTitles()
      return
    }
    const res = await request.get('/menu/authorizedTree')
    if (res.code === 0 || res.code === 200) {
      const menus = res.data || []
      buildMenuMap(menus)
      updateTabTitles()
    }
  } catch (error) {
    console.error('加载菜单失败:', error)
  }
}

// 递归构建菜单路径映射
const buildMenuMap = (menus: any[]) => {
  menus.forEach(menu => {
    if (menu.path) {
      menuData.value[menu.path] = {
        title: menu.name,
        icon: menu.icon || 'Document'
      }
    }
    if (menu.children?.length) {
      buildMenuMap(menu.children)
    }
  })
}

// 更新所有标签页的标题
const updateTabTitles = () => {
  tabs.value.forEach(tab => {
    tab.title = getTitle(tab.path)
  })
}

// 添加标签页（如不存在则新增）
const addTab = (path: string) => {
  if (!tabs.value.find(t => t.path === path)) {
    const title = getTitle(path)
    tabs.value.push({ path, title })
  }
}

// 向左滚动标签页列表
const scrollLeft = () => {
  if (scrollRef.value) {
    scrollRef.value.scrollLeft -= 200
  }
}

// 向右滚动标签页列表
const scrollRight = () => {
  if (scrollRef.value) {
    scrollRef.value.scrollLeft += 200
  }
}

// 检测标签页是否需要滚动
const checkScrollable = () => {
  nextTick(() => {
    if (scrollRef.value) {
      scrollable.value = scrollRef.value.scrollWidth > scrollRef.value.clientWidth
    }
  })
}

// 切换到指定标签页
const switchTab = (path: string) => {
  if (path !== currentPath.value) {
    router.push(path)
  }
}

// 关闭指定标签页
const closeTab = (path: string) => {
  if (path === '/dashboard') return
  const index = tabs.value.findIndex(t => t.path === path)
  if (index > -1) {
    tabs.value.splice(index, 1)
    if (path === currentPath.value) {
      const newPath = tabs.value[index > 0 ? index - 1 : 0]?.path || '/dashboard'
      router.push(newPath)
    }
  }
}

// 关闭其他标签页（保留当前和仪表盘）
const closeOthers = () => {
  tabs.value = tabs.value.filter(t => t.path === currentPath.value || t.path === '/dashboard')
}

// 关闭所有标签页（跳转回仪表盘）
const closeAll = () => {
  tabs.value = [{ path: '/dashboard', title: getTitle('/dashboard') }]
  if (currentPath.value !== '/dashboard') {
    router.push('/dashboard')
  }
}

// 确保仪表盘标签页始终存在
const ensureDashboardTab = () => {
  const dashboardExists = tabs.value.find(t => t.path === '/dashboard')
  if (!dashboardExists) {
    tabs.value.unshift({ path: '/dashboard', title: '仪表盘' })
  }
}

// 监听路由变化，自动添加标签页
watch(currentPath, (newPath) => {
  if (newPath !== '/login') {
    addTab(newPath)
    checkScrollable()
  }
})

// 监听标签页变化，重新检测滚动状态
watch(tabs, () => {
  checkScrollable()
}, { deep: true })

// 组件挂载时初始化
onMounted(() => {
  loadMenuData()
  checkMobile()
  ensureDashboardTab()
  if (route.path !== '/login') {
    addTab(route.path)
  }
  checkScrollable()
  window.addEventListener('resize', checkMobile)
})

// 修复(2026-12-19)：组件卸载时移除 resize 监听器，避免内存泄漏与重复绑定
onUnmounted(() => {
  window.removeEventListener('resize', checkMobile)
})
</script>

<style scoped>
/* 标签页容器：浅色底 + 细分隔线（44px，与 admin-cdn/admin-layui 页签栏一致） */
.tabs-container {
  display: flex;
  align-items: center;
  height: 44px;
  padding: 0 12px;
  gap: 6px;
  background: var(--rs-header-bg, #fff);
  border-bottom: 1px solid var(--rs-border-light, #eef1f6);
  user-select: none;
}

/* 左右滚动按钮 */
.tabs-nav-btn {
  width: 24px;
  height: 24px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 7px;
  cursor: pointer;
  color: var(--rs-text-secondary, #6b7280);
  background: transparent;
  transition: background-color 0.16s ease, color 0.16s ease;
}

.tabs-nav-btn:hover {
  color: var(--rs-primary, #667eea);
  background: var(--rs-primary-light, rgba(102, 126, 234, 0.1));
}

/* 滚动区域 */
.tabs-scroll {
  flex: 1;
  min-width: 0;
  overflow-x: auto;
  overflow-y: hidden;
  scrollbar-width: none;
}

.tabs-scroll::-webkit-scrollbar {
  height: 0;
}

.tabs-list {
  display: flex;
  align-items: center;
  gap: 6px;
  width: max-content;
  padding: 6px 2px;
}

/* 标签页：默认胶囊 */
.tab-item {
  position: relative;
  display: flex;
  align-items: center;
  gap: 6px;
  height: 32px;
  padding: 0 10px;
  border-radius: 8px;
  border: 1px solid transparent;
  font-size: 12.5px;
  color: var(--rs-text-secondary, #6b7280);
  cursor: pointer;
  white-space: nowrap;
  transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease,
    box-shadow 0.16s ease;
}

.tab-item:hover {
  color: var(--rs-text-primary, #1f2937);
  background: var(--rs-primary-light, rgba(102, 126, 234, 0.07));
}

/* 激活态：主题色渐变底 + 主色文字（与 admin-cdn/admin-layui 激活页签一致） */
.tab-item.active {
  color: var(--rs-primary, #667eea);
  font-weight: 600;
  background: linear-gradient(135deg, var(--rs-primary-light, rgba(102, 126, 234, 0.14)) 0%, rgba(118, 75, 162, 0.09) 100%);
  border-color: var(--rs-primary-light, rgba(102, 126, 234, 0.28));
  box-shadow: var(--rs-shadow-xs, 0 1px 2px rgba(15, 23, 42, 0.05));
}

/* 激活态底部指示条 */
.tab-item.active::after {
  content: '';
  position: absolute;
  left: 12px;
  right: 12px;
  bottom: -1px;
  height: 2px;
  border-radius: 2px;
  background: linear-gradient(90deg, var(--rs-primary, #667eea), var(--rs-primary-dark, #764ba2));
}

.tab-icon {
  display: flex;
  align-items: center;
  font-size: 14px;
  opacity: 0.85;
}

.tab-item.active .tab-icon {
  opacity: 1;
}

.tab-title {
  line-height: 1;
}

/* 关闭按钮 */
.tab-close {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 16px;
  height: 16px;
  margin-left: 1px;
  border-radius: 50%;
  font-size: 11px;
  color: inherit;
  opacity: 0.55;
  transition: background-color 0.16s ease, opacity 0.16s ease;
}

.tab-close:hover {
  opacity: 1;
  background: rgba(0, 0, 0, 0.08);
}

/* 右侧操作 */
.tabs-actions {
  flex-shrink: 0;
  padding-left: 4px;
  border-left: 1px solid var(--rs-border-light, #eef1f6);
}

.actions-btn {
  color: var(--rs-text-secondary, #6b7280);
}

.actions-btn:hover {
  color: var(--rs-primary, #667eea);
}

@media (max-width: 768px) {
  .tabs-container {
    height: 42px;
    padding: 0 8px;
  }
  .tabs-list {
    padding: 4px 0;
  }
}
</style>
