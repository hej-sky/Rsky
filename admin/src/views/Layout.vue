<template>
  <!-- 整体布局容器 -->
  <el-container class="layout-container">
    <!-- 移动端遮罩层：侧边栏展开时显示，点击关闭侧边栏 -->
    <div
      v-if="isMobile"
      class="mobile-overlay"
      :class="{ visible: !settingsStore.sidebarCollapsed }"
      @click="settingsStore.sidebarCollapsed = true"
    ></div>
    <!-- 侧边栏：包含Logo区域和导航菜单 -->
    <el-aside
      :width="asideWidth"
      class="layout-aside"
      :class="{ 'mobile-aside': isMobile, 'mobile-open': isMobile && !settingsStore.sidebarCollapsed }"
    >
      <!-- Logo区域：折叠时只显示首字母，展开时显示完整名称 -->
      <div class="logo-area" v-if="settingsStore.showLogo">
        <div class="logo-icon" v-show="!settingsStore.sidebarCollapsed">R</div>
        <span class="logo-text" v-show="!settingsStore.sidebarCollapsed">RskyCMS</span>
        <span class="logo-text-mini" v-show="settingsStore.sidebarCollapsed">R</span>
      </div>
      <!-- 侧边栏导航菜单：支持多级菜单、路由跳转、折叠模式 -->
      <el-menu
        :default-active="activeMenu"
        :collapse="!isMobile && settingsStore.sidebarCollapsed"
        :collapse-transition="false"
        :unique-opened="true"
        background-color="transparent"
        :text-color="settingsStore.currentTheme.colors.sidebarText"
        :active-text-color="settingsStore.currentTheme.colors.sidebarActiveText"
        class="side-menu"
        @select="handleMenuSelect"
      >
        <!-- 一级菜单遍历：无子菜单渲染为菜单项，有子菜单渲染为子菜单组 -->
        <template v-for="item in menuList" :key="item.id">
          <!-- 叶子节点：直接渲染为可点击的菜单项 -->
          <el-menu-item v-if="item.path && (!item.children || item.children.length === 0)" :index="item.path" @mouseenter="prefetchRoute(item.path)">
            <el-icon><component :is="getIcon(item.icon)" /></el-icon>
            <span>{{ item.name }}</span>
          </el-menu-item>
          <!-- 有子菜单的节点：渲染为可展开的子菜单组 -->
          <el-sub-menu v-else-if="item.children && item.children.length > 0" :index="item.path || ('sub-' + item.id)">
            <template #title>
              <el-icon><component :is="getIcon(item.icon)" /></el-icon>
              <span>{{ item.name }}</span>
            </template>
            <!-- 二级菜单遍历 -->
            <template v-for="child in item.children" :key="child.id">
              <!-- 二级子菜单组：如果二级节点仍有子菜单则继续嵌套 -->
              <el-sub-menu v-if="child.children && child.children.length > 0" :index="child.path || ('sub-' + child.id)">
                <template #title>
                  <el-icon v-if="child.icon"><component :is="getIcon(child.icon)" /></el-icon>
                  <span>{{ child.name }}</span>
                </template>
                <!-- 三级菜单项：最深层级的叶子节点；path 为空时不渲染（避免 hash 锚点导致整页刷新） -->
                <!-- 注意：v-if 不能与 v-for 写在同一个元素上（Vue 3 中 v-if 优先级高于 v-for，
                     会引用到作用域外的变量导致渲染报错 / 后台白屏），必须用 template 包裹 -->
                <template v-for="grandchild in child.children" :key="grandchild.id">
                  <el-menu-item v-if="grandchild.path" :index="grandchild.path" @mouseenter="prefetchRoute(grandchild.path)">
                    <span>{{ grandchild.name }}</span>
                  </el-menu-item>
                </template>
              </el-sub-menu>
              <!-- 二级叶子节点：直接渲染为可点击的菜单项 -->
              <el-menu-item v-else-if="child.path" :index="child.path" @mouseenter="prefetchRoute(child.path)">
                <el-icon v-if="child.icon"><component :is="getIcon(child.icon)" /></el-icon>
                <span>{{ child.name }}</span>
              </el-menu-item>
            </template>
          </el-sub-menu>
        </template>
      </el-menu>
    </el-aside>
    <!-- 主内容区域：包含顶部导航栏和页面内容 -->
    <el-container class="layout-main">
      <!-- 顶部导航栏：折叠按钮、面包屑、功能按钮、用户信息 -->
      <el-header class="layout-header" :class="{ 'header-fixed': settingsStore.fixedHeader }">
        <!-- 顶部左侧：折叠按钮 + 面包屑导航 -->
        <div class="header-left">
          <el-icon class="collapse-btn" @click="handleToggleSidebar">
            <Fold v-if="!settingsStore.sidebarCollapsed" />
            <Expand v-else />
          </el-icon>
          <el-breadcrumb separator="/" v-if="settingsStore.showBreadcrumb && !isMobile">
            <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
            <el-breadcrumb-item v-if="currentMenuName">{{ currentMenuName }}</el-breadcrumb-item>
          </el-breadcrumb>
        </div>
        <!-- 顶部右侧：全局搜索、全屏切换、通知中心、主题切换、清除缓存、用户下拉 -->
        <div class="header-right">
          <a href="/app/" class="frontend-link-btn" target="_blank">
            <el-icon><HomeFilled /></el-icon>
            <span class="hide-on-mobile">前端首页</span>
          </a>
          <GlobalSearch />
          <FullscreenToggle />
          <NotificationCenter />
          <ThemeSwitcher />
          <el-tooltip content="清除缓存" placement="bottom">
            <div class="header-icon-btn" @click="handleClearCache">
              <el-icon class="header-icon"><Refresh /></el-icon>
              <span class="header-icon-text hide-on-mobile">清除缓存</span>
            </div>
          </el-tooltip>
          <!-- 用户下拉菜单：个人信息、退出登录 -->
          <el-dropdown trigger="click" @command="handleCommand">
            <div class="user-dropdown">
              <el-avatar :size="32" class="user-avatar">
                {{ userStore.userInfo?.username?.charAt(0)?.toUpperCase() || 'A' }}
              </el-avatar>
              <span class="user-name hide-on-mobile">{{ userStore.userInfo?.username || '管理员' }}</span>
              <el-icon class="el-icon--right hide-on-mobile"><ArrowDown /></el-icon>
            </div>
            <template #dropdown>
              <el-dropdown-menu>
                <el-dropdown-item command="profile">
                  <el-icon><User /></el-icon>个人信息
                </el-dropdown-item>
                <el-dropdown-item divided command="logout">
                  <el-icon><SwitchButton /></el-icon>退出登录
                </el-dropdown-item>
              </el-dropdown-menu>
            </template>
          </el-dropdown>
        </div>
      </el-header>
      <!-- 标签页导航：多标签页切换 -->
      <Tabs v-if="settingsStore.showTagsView" />
      <!-- 页面主内容区：路由视图
           修复"闪屏白屏"：
           1. 移除 :key="route.path"，让 Vue 复用组件，避免强制销毁重建导致白屏
           2. 添加 KeepAlive 缓存页面，避免重复渲染
           3. 添加 NProgress 进度条，提供视觉反馈
           4. 添加 onErrorCaptured 错误边界，组件渲染出错时显示错误提示而非白屏
           5. 移除 v-if/v-else 切换，避免组件销毁重建导致的闪烁 -->
      <el-main class="layout-content">
        <!-- 路由切换 Loading 条（绝对定位，不影响内容区） -->
        <div v-if="isRouteLoading" class="route-loading-bar"></div>
        
        <!-- 组件渲染错误提示（仅在有错误时显示） -->
        <el-result v-if="componentError" icon="error" title="页面加载失败" :sub-title="componentError.message">
          <template #extra>
            <el-button type="primary" @click="retryComponent">重试</el-button>
            <el-button @click="router.push('/dashboard')">返回首页</el-button>
          </template>
        </el-result>
        
        <!-- 正常路由视图：使用 KeepAlive 缓存所有页面，避免重复渲染和闪烁
             注意：不再使用 v-else，避免与错误状态切换导致的组件销毁 -->
        <router-view v-show="!componentError" v-slot="{ Component }">
          <keep-alive>
            <component :is="Component" />
          </keep-alive>
        </router-view>
      </el-main>
    </el-container>
  </el-container>
</template>

<script setup lang="ts">
// Vue 核心依赖
import { ref, computed, watch, onMounted, onUnmounted, onErrorCaptured } from 'vue'
// 路由相关
import { useRouter, useRoute } from 'vue-router'
// 路由加载状态
import { routeLoading } from '@/router'
// Element Plus 消息提示组件
import { ElMessage, ElMessageBox } from 'element-plus'
// Element Plus 内置图标
import { Fold, Expand, ArrowDown, User, SwitchButton, Document, Refresh, HomeFilled } from '@element-plus/icons-vue'
// Element Plus 图标全集，用于动态图标解析
import * as ElementPlusIconsVue from '@element-plus/icons-vue'
// 用户状态管理
import { useUserStore } from '@/stores/user'
// 设置状态管理
import { useSettingsStore } from '@/stores/settings'
// 标签页导航组件
import Tabs from '../components/Tabs.vue'
// 主题切换组件
import ThemeSwitcher from '../components/ThemeSwitcher.vue'
// 全局搜索组件
import GlobalSearch from '../components/GlobalSearch.vue'
// 全屏切换组件
import FullscreenToggle from '../components/FullscreenToggle.vue'
// 通知中心组件
import NotificationCenter from '../components/NotificationCenter.vue'
// HTTP 请求工具
import request from '@/utils/request'

// 路由实例
const router = useRouter()
// 当前路由信息
const route = useRoute()
// 用户状态仓库
const userStore = useUserStore()
// 设置状态仓库
const settingsStore = useSettingsStore()
// 菜单列表数据
const menuList = ref<any[]>([])
// 移动端检测：窗口宽度小于768px视为移动端
const isMobile = ref(false)

// 路由加载状态（计算属性）
const isRouteLoading = computed(() => routeLoading.value)

// 组件渲染错误状态（用于错误边界，防止白屏）
const componentError = ref<Error | null>(null)

// 捕获子组件渲染错误，阻止错误传播导致整页白屏
// 注意：只捕获真正的渲染错误（如模板编译错误、响应式数据异常），
// 不捕获异步业务错误（如 API 请求失败），后者由各组件自行处理
onErrorCaptured((err) => {
  // 跳过异步业务错误：这些错误由各组件的 try/catch 处理，
  // 不应触发错误边界导致整个路由视图被卸载
  const msg = err?.message || ''
  if (
    msg.includes('请求失败') ||
    msg.includes('网络错误') ||
    msg.includes('加载失败') ||
    msg.includes('timeout') ||
    msg.includes('服务器') ||
    err?.name === 'AxiosError'
  ) {
    return false // 阻止向上传播，但不触发错误边界
  }

  console.error('[Layout] 组件渲染错误:', err)
  componentError.value = err
  return false // 阻止错误继续向上传播
})

// 路由变化时重置错误状态，允许新页面正常渲染
watch(() => route.path, () => {
  componentError.value = null
})

// 重试：清除错误状态并重新导航到当前页面
const retryComponent = () => {
  componentError.value = null
  router.push(route.fullPath)
}

// 侧边栏宽度计算：移动端固定220px，桌面端根据折叠状态切换64px/220px
const asideWidth = computed(() => {
  if (isMobile.value) return '220px'
  return settingsStore.sidebarCollapsed ? '64px' : '220px'
})

// 当前激活的菜单项：根据路由路径自动匹配
const activeMenu = computed(() => route.path)

// 图标缓存，避免重复解析图标组件引用
const iconCache = new Map<string, any>()

// 动态图标解析：根据图标名称从Element Plus图标库中获取对应组件，未找到则使用默认文档图标
const getIcon = (iconName?: string) => {
  if (!iconName) return Document
  if (iconCache.has(iconName)) return iconCache.get(iconName)
  const icon = ElementPlusIconsVue[iconName as keyof typeof ElementPlusIconsVue]
  if (icon) {
    iconCache.set(iconName, icon)
    return icon
  }
  iconCache.set(iconName, Document)
  return Document
}

// 递归查找菜单名称：根据路径在菜单树中查找对应的菜单名称
const getMenuNameByPath = (path: string, menus: any[]): string => {
  for (const menu of menus) {
    if (menu.path === path) return menu.name
    if (menu.children?.length) {
      const found = getMenuNameByPath(path, menu.children)
      if (found) return found
    }
  }
  return ''
}

// 菜单选中事件处理：区分外部链接与内部路由
const handleMenuSelect = (index: string | number) => {
  const path = String(index || '').trim()
  if (!path) return
  if (/^(https?:|mailto:|tel:)/i.test(path)) {
    window.open(path, '_blank', 'noopener,noreferrer')
    return
  }
  router.push(path)
}

// 路由 chunk 预加载：鼠标 hover 菜单时提前下载对应组件 JS，点击时零等待
const prefetchedRoutes = new Set<string>()
const prefetchRoute = (path: string) => {
  if (!path || prefetchedRoutes.has(path)) return
  prefetchedRoutes.add(path)
  const resolved = router.resolve(path)
  for (const record of resolved.matched) {
    const component = record.components?.default
    if (typeof component === 'function') {
      (component as () => Promise<any>)().catch(() => {})
    }
  }
}

// 当前菜单名称：用于面包屑导航显示
const currentMenuName = computed(() => getMenuNameByPath(route.path, menuList.value))

// 移动端检测：窗口宽度小于768px视为移动端，自动收起侧边栏
const checkMobile = () => {
  isMobile.value = window.innerWidth < 768
  if (isMobile.value) {
    settingsStore.sidebarCollapsed = true
  }
}

// 切换侧边栏折叠/展开状态
const handleToggleSidebar = () => {
  settingsStore.toggleSidebar()
}

// 加载菜单数据：优先从sessionStorage读取缓存，否则请求后端接口
const loadMenus = async () => {
  try {
    const cached = sessionStorage.getItem('rskycms_menu_tree')
    if (cached) {
      menuList.value = JSON.parse(cached)
      return
    }
    const res = await request.get('/menu/authorizedTree')
    if (res.code === 0 || res.code === 200) {
      menuList.value = res.data || []
      sessionStorage.setItem('rskycms_menu_tree', JSON.stringify(res.data))
    }
  } catch (error) {
    console.error('加载菜单失败:', error)
  }
}

// 用户下拉菜单命令处理：退出登录或跳转个人信息页
const handleCommand = (command: string) => {
  if (command === 'logout') {
    ElMessageBox.confirm('确定要退出登录吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    }).then(() => {
      userStore.logout()
      sessionStorage.removeItem('rskycms_menu_tree')
      ElMessage.success('退出成功')
      router.push('/login')
    }).catch(() => {})
  } else if (command === 'profile') {
    router.push('/admin/profile')
  }
}

// 清除缓存：调用后端接口清除服务端缓存，同时清除本地存储
const handleClearCache = async () => {
  try {
    const res = await request.post('/system/clearCache')
    if (res.code === 200) {
      // 保留 token 和权限数据，只清除其他缓存
      const token = localStorage.getItem('token')
      const permissions = localStorage.getItem('admin_permissions')
      localStorage.clear()
      sessionStorage.clear()
      if (token) {
        localStorage.setItem('token', token)
      }
      if (permissions) {
        localStorage.setItem('admin_permissions', permissions)
      }
      ElMessage.success('缓存已清除')
    } else {
      ElMessage.error(res.message || '清除缓存失败')
    }
  } catch (error) {
    // 清除失败时也保留权限数据
    const token = localStorage.getItem('token')
    const permissions = localStorage.getItem('admin_permissions')
    localStorage.clear()
    sessionStorage.clear()
    if (token) {
      localStorage.setItem('token', token)
    }
    if (permissions) {
      localStorage.setItem('admin_permissions', permissions)
    }
    ElMessage.success('本地缓存已清除')
  }
}

// 组件挂载：加载菜单、检测移动端、监听窗口resize事件
onMounted(() => {
  loadMenus()
  checkMobile()
  window.addEventListener('resize', checkMobile)
})

// 组件卸载：移除窗口resize事件监听，防止内存泄漏
onUnmounted(() => {
  window.removeEventListener('resize', checkMobile)
})
</script>

<style scoped>
/* 整体布局容器：撑满全屏高度 */
.layout-container {
  height: 100%;
}

/* 侧边栏：主题感知背景色 + 过渡动画优化（启用GPU加速，避免重排卡顿） */
.layout-aside {
  background: var(--rs-sidebar-bg, #1a1a2e);
  color: #fff;
  transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  will-change: width;
  overflow-x: hidden;
  overflow-y: auto;
  flex-shrink: 0;
}

/* 侧边栏滚动条隐藏 */
.layout-aside::-webkit-scrollbar {
  width: 0;
}

/* 移动端侧边栏：固定定位 + 默认隐藏在左侧 */
.layout-aside.mobile-aside {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  z-index: 2001;
  transform: translateX(-100%);
}

/* 移动端侧边栏展开状态：滑入可见 */
.layout-aside.mobile-open {
  transform: translateX(0);
}

/* 移动端遮罩层：半透明黑色背景 + 渐显动画 */
.mobile-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 2000;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s ease;
}

/* 遮罩层可见状态：启用指针事件 */
.mobile-overlay.visible {
  opacity: 1;
  pointer-events: auto;
}

/* Logo区域：居中布局 + 底部分割线 */
.logo-area {
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 0 16px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  overflow: hidden;
  white-space: nowrap;
}

/* Logo图标：渐变背景圆角方块 */
.logo-icon {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: var(--rs-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
  color: #fff;
  font-size: 20px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

/* Logo完整文字：展开时显示（延迟淡入避免与宽度过渡竞争） */
.logo-text {
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  letter-spacing: 1px;
  transition: opacity 0.2s cubic-bezier(0.4, 0, 0.2, 1) 0.15s;
  overflow: hidden;
  white-space: nowrap;
}

/* Logo缩略文字：折叠时显示首字母（延迟淡入避免与宽度过渡竞争） */
.logo-text-mini {
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  transition: opacity 0.2s cubic-bezier(0.4, 0, 0.2, 1) 0.15s;
}

/* 侧边栏菜单：去除默认右边框 */
.side-menu {
  border-right: none !important;
}

/* 菜单项：圆角 + 间距 + 过渡动画 */
.side-menu :deep(.el-menu-item) {
  border-radius: 6px;
  margin: 2px 8px;
  height: 44px;
  line-height: 44px;
  transition: background-color 0.15s ease-out;
  will-change: background-color;
}

/* 菜单项悬停效果：主题感知背景色 */
.side-menu :deep(.el-menu-item:hover) {
  background-color: var(--rs-sidebar-hover-bg, rgba(255, 255, 255, 0.08)) !important;
}

/* 菜单项激活状态：高亮背景 + 白色文字 */
.side-menu :deep(.el-menu-item.is-active) {
  background: var(--rs-sidebar-active-bg, #667eea) !important;
  color: var(--rs-sidebar-active-text, #fff) !important;
}

/* 子菜单标题：圆角 + 间距 */
.side-menu :deep(.el-sub-menu__title) {
  border-radius: 6px;
  margin: 2px 8px;
  height: 44px;
  line-height: 44px;
}

/* 子菜单标题悬停效果 */
.side-menu :deep(.el-sub-menu__title:hover) {
  background-color: var(--rs-sidebar-hover-bg, rgba(255, 255, 255, 0.08)) !important;
}

/* 子菜单内嵌菜单项：增加左侧缩进 */
.side-menu :deep(.el-sub-menu .el-menu-item) {
  padding-left: 52px !important;
  min-width: auto;
}

/* 主内容区域：浅灰背景 */
.layout-main {
  background-color: var(--rs-main-bg, #f0f2f5);
  min-width: 0;
}

/* 顶部导航栏：白色背景 + 底部阴影 + 弹性布局 */
.layout-header {
  background-color: var(--rs-header-bg, #fff);
  border-bottom: 1px solid var(--rs-border-light, #f0f0f0);
  display: flex;
  align-items: center;
  padding: 0 24px;
  height: 56px;
  box-shadow: 0 1px 4px var(--rs-shadow, rgba(0, 0, 0, 0.04));
  z-index: 1;
}

/* 顶部导航栏固定模式：吸顶效果 */
.layout-header.header-fixed {
  position: sticky;
  top: 0;
}

/* 顶部左侧区域：折叠按钮 + 面包屑 */
.header-left {
  display: flex;
  align-items: center;
  gap: 16px;
  flex: 1;
  min-width: 0;
}

/* 前端首页按钮 */
.frontend-link-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s, background-color 0.3s;
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  text-decoration: none;
  white-space: nowrap;
}

/* 前端首页按钮悬停效果 */
.frontend-link-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

/* 侧边栏折叠/展开按钮 */
.collapse-btn {
  font-size: 20px;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s;
  padding: 4px;
  border-radius: 4px;
  flex-shrink: 0;
}

/* 折叠按钮悬停效果：主题色高亮 */
.collapse-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

/* 顶部右侧区域：功能按钮组 */
.header-right {
  display: flex;
  align-items: center;
  gap: 4px;
  flex-shrink: 0;
}

/* 顶部图标按钮：通用样式 */
.header-icon-btn {
  display: flex;
  align-items: center;
  gap: 4px;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s, background-color 0.3s;
  padding: 6px 12px;
  border-radius: 6px;
}

/* 图标按钮悬停效果 */
.header-icon-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.header-icon {
  font-size: 18px;
}

.header-icon-text {
  font-size: 14px;
  font-weight: 500;
}

/* 用户下拉区域：头像 + 用户名 */
.user-dropdown {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  padding: 4px 8px;
  border-radius: 8px;
  transition: background-color 0.3s;
}

/* 用户下拉区域悬停效果 */
.user-dropdown:hover {
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

/* 用户头像：渐变背景 */
.user-avatar {
  background: var(--rs-primary, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
  color: #fff;
  font-weight: 600;
  font-size: 14px;
}

.user-name {
  font-size: 14px;
  color: var(--rs-text-primary, #303133);
  font-weight: 500;
}

/* 页面主内容区：内边距 + 可滚动 + 相对定位（用于 loading bar 定位） */
.layout-content {
  padding: 20px;
  overflow-y: auto;
  background-color: var(--rs-main-bg, #f0f2f5);
  position: relative;
}

/* 响应式：平板端适配（≤992px） */
@media (max-width: 992px) {
  .layout-header {
    padding: 0 16px;
  }
  .layout-content {
    padding: 16px;
  }
}

/* 响应式：移动端适配（≤768px） */
@media (max-width: 768px) {
  .layout-header {
    padding: 0 12px;
  }
  .layout-content {
    padding: 12px;
  }
  .hide-on-mobile {
    display: none !important;
  }
  .header-right {
    gap: 2px;
  }
  .header-icon-btn {
    padding: 6px 8px;
  }
}

/* 响应式：小屏移动端适配（≤480px） */
@media (max-width: 480px) {
  .layout-content {
    padding: 8px;
  }
}

/* 路由切换：无过渡动画，组件直接替换，配合 onErrorCaptured 错误边界防止白屏 */

/* 路由切换 Loading 条 */
.route-loading-bar {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--rs-primary, #667eea), transparent);
  animation: route-loading-slide 1.2s ease-in-out infinite;
  z-index: 10;
}

@keyframes route-loading-slide {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

/* NProgress 进度条样式 */
#nprogress .bar {
  background: var(--rs-primary, #667eea) !important;
  height: 3px !important;
}

#nprogress .peg {
  box-shadow: 0 0 10px var(--rs-primary, #667eea), 0 0 5px var(--rs-primary, #667eea) !important;
}

</style>
