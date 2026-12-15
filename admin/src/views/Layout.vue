<template>
  <!-- 整体布局容器 -->
  <el-container class="layout-container">
    <!-- 移动端遮罩层 -->
    <div
      v-if="isMobile"
      class="mobile-overlay"
      :class="{ visible: !settingsStore.sidebarCollapsed }"
      @click="settingsStore.sidebarCollapsed = true"
    ></div>

    <!-- 侧边栏 -->
    <el-aside
      :width="asideWidth"
      class="layout-aside"
      :class="{ 'mobile-aside': isMobile, 'mobile-open': isMobile && !settingsStore.sidebarCollapsed }"
    >
      <div class="sidebar-inner">
        <!-- 品牌区 -->
        <div class="logo-area" v-if="settingsStore.showLogo">
          <div class="logo-mark">R</div>
          <div class="logo-meta" v-show="!settingsStore.sidebarCollapsed">
            <span class="logo-title">RskyCMS</span>
            <span class="logo-sub">内容管理平台</span>
          </div>
        </div>

        <!-- 菜单区 -->
        <div class="menu-scroll">
          <div class="menu-caption" v-show="!settingsStore.sidebarCollapsed">导航菜单</div>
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
            <template v-for="item in menuList" :key="item.id">
              <el-menu-item
                v-if="item.path && (!item.children || item.children.length === 0)"
                :index="item.path"
                @mouseenter="prefetchRoute(item.path)"
              >
                <el-icon class="menu-icon"><component :is="getIcon(item.icon)" /></el-icon>
                <span>{{ item.name }}</span>
              </el-menu-item>

              <el-sub-menu v-else-if="item.children && item.children.length > 0" :index="item.path || ('sub-' + item.id)">
                <template #title>
                  <el-icon class="menu-icon"><component :is="getIcon(item.icon)" /></el-icon>
                  <span>{{ item.name }}</span>
                </template>

                <template v-for="child in item.children" :key="child.id">
                  <el-sub-menu v-if="child.children && child.children.length > 0" :index="child.path || ('sub-' + child.id)">
                    <template #title>
                      <el-icon v-if="child.icon" class="menu-icon"><component :is="getIcon(child.icon)" /></el-icon>
                      <span>{{ child.name }}</span>
                    </template>
                    <!-- 注意：v-if 不能与 v-for 写在同一个元素上，必须用 template 包裹 -->
                    <template v-for="grandchild in child.children" :key="grandchild.id">
                      <el-menu-item
                        v-if="grandchild.path"
                        :index="grandchild.path"
                        @mouseenter="prefetchRoute(grandchild.path)"
                      >
                        <span>{{ grandchild.name }}</span>
                      </el-menu-item>
                    </template>
                  </el-sub-menu>

                  <el-menu-item v-else-if="child.path" :index="child.path" @mouseenter="prefetchRoute(child.path)">
                    <el-icon v-if="child.icon" class="menu-icon"><component :is="getIcon(child.icon)" /></el-icon>
                    <span>{{ child.name }}</span>
                  </el-menu-item>
                </template>
              </el-sub-menu>
            </template>
          </el-menu>
        </div>

        <!-- 侧栏底部：收起/展开 -->
        <div class="sidebar-footer">
          <button class="collapse-action" type="button" @click="handleToggleSidebar">
            <el-icon><Expand v-if="settingsStore.sidebarCollapsed" /><Fold v-else /></el-icon>
            <span v-show="!settingsStore.sidebarCollapsed">收起侧栏</span>
          </button>
        </div>
      </div>
    </el-aside>

    <!-- 主内容区 -->
    <el-container class="layout-main">
      <!-- 顶栏 -->
      <el-header class="layout-header" :class="{ 'header-fixed': settingsStore.fixedHeader }">
        <div class="header-left">
          <div class="header-icon-btn" @click="handleToggleSidebar">
            <el-icon class="header-icon">
              <Fold v-if="!settingsStore.sidebarCollapsed" />
              <Expand v-else />
            </el-icon>
          </div>

          <el-breadcrumb separator="/" v-if="settingsStore.showBreadcrumb && !isMobile" class="header-breadcrumb">
            <el-breadcrumb-item :to="{ path: '/dashboard' }">
              <el-icon class="crumb-home"><HomeFilled /></el-icon>
              <span>首页</span>
            </el-breadcrumb-item>
            <el-breadcrumb-item v-for="(name, index) in breadcrumbTrail" :key="index">{{ name }}</el-breadcrumb-item>
          </el-breadcrumb>
        </div>

        <div class="header-right">
          <a href="/app/" class="frontend-link-btn" target="_blank" rel="noopener">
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
            </div>
          </el-tooltip>

          <el-dropdown trigger="click" @command="handleCommand">
            <div class="user-chip">
              <el-avatar :size="30" class="user-avatar">
                {{ userStore.userInfo?.username?.charAt(0)?.toUpperCase() || 'A' }}
              </el-avatar>
              <div class="user-meta hide-on-mobile">
                <span class="user-name">{{ userStore.userInfo?.username || '管理员' }}</span>
                <span class="user-role">管理员</span>
              </div>
              <el-icon class="user-arrow hide-on-mobile"><ArrowDown /></el-icon>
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

      <!-- 标签页 -->
      <Tabs v-if="settingsStore.showTagsView" />

      <!-- 页面内容 -->
      <el-main class="layout-content">
        <el-result
          v-if="componentError"
          icon="error"
          title="页面加载失败"
          :sub-title="componentError.message"
        >
          <template #extra>
            <el-button type="primary" @click="retryComponent">重试</el-button>
            <el-button @click="router.push('/dashboard')">返回首页</el-button>
          </template>
        </el-result>

        <router-view v-show="!componentError" v-slot="{ Component }">
          <transition name="fade-slide" mode="out-in">
            <keep-alive :max="12">
              <component :is="Component" />
            </keep-alive>
          </transition>
        </router-view>
      </el-main>

      <!-- 全局回到顶部 -->
      <el-backtop target=".layout-content" :right="28" :bottom="28" />
    </el-container>
  </el-container>
</template>

<script setup lang="ts">
// Vue 核心依赖
import { ref, computed, watch, onMounted, onUnmounted, onErrorCaptured } from 'vue'
// 路由相关
import { useRouter, useRoute } from 'vue-router'
// Element Plus 消息提示组件
import { ElMessage, ElMessageBox } from 'element-plus'
// Element Plus 内置图标
import { Fold, Expand, ArrowDown, User, SwitchButton, Refresh, HomeFilled } from '@element-plus/icons-vue'
// 菜单图标白名单解析（避免全量引入图标库）
import { resolveMenuIcon } from '@/utils/menuIcons'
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
  if (isMobile.value) return '232px'
  return settingsStore.sidebarCollapsed ? '68px' : '232px'
})

// 当前激活的菜单项：根据路由路径自动匹配
const activeMenu = computed(() => route.path)

// 动态图标解析：菜单图标名 -> 白名单图标组件（未命中回退 Document）
const getIcon = (iconName?: string) => resolveMenuIcon(iconName)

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

// 空闲时预取前几个菜单对应的路由 chunk，进一步降低首次点击等待
const prefetchCommonRoutes = () => {
  const paths: string[] = []
  const walk = (menus: any[]) => {
    for (const menu of menus) {
      if (menu.path && !/^(https?:|mailto:|tel:)/i.test(menu.path) && (!menu.children || menu.children.length === 0)) {
        paths.push(menu.path)
      }
      if (menu.children?.length) walk(menu.children)
    }
  }
  walk(menuList.value)

  const run = () => paths.slice(0, 6).forEach(prefetchRoute)
  const idle = (window as any).requestIdleCallback
  if (typeof idle === 'function') {
    idle(run, { timeout: 2500 })
  } else {
    setTimeout(run, 1500)
  }
}

// 当前菜单名称（保留给标签页/兼容使用）
const currentMenuName = computed(() => getMenuNameByPath(route.path, menuList.value))

/**
 * 查找菜单层级链路（用于面包屑）
 *
 * @param path 目标路径
 * @param menus 菜单树
 * @param trail 递归过程中已匹配的父级名称
 */
const findMenuTrail = (path: string, menus: any[], trail: string[] = []): string[] | null => {
  for (const menu of menus) {
    if (menu.path === path) return [...trail, menu.name]
    if (menu.children?.length) {
      const found = findMenuTrail(path, menu.children, [...trail, menu.name])
      if (found) return found
    }
  }
  return null
}

// 面包屑层级（首页之后的部分，完整展示父级 / 子级）
const breadcrumbTrail = computed(() => findMenuTrail(route.path, menuList.value) || [])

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
      prefetchCommonRoutes()
      return
    }
    const res = await request.get('/menu/authorizedTree')
    if (res.code === 0 || res.code === 200) {
      menuList.value = res.data || []
      sessionStorage.setItem('rskycms_menu_tree', JSON.stringify(res.data))
      prefetchCommonRoutes()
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
/* ============================== 外壳 ============================== */
.layout-container {
  height: 100%;
}

/* ============================== 侧边栏 ============================== */
.layout-aside {
  position: relative;
  background: var(--rs-sidebar-bg, #1a1a2e);
  color: #fff;
  overflow: hidden;
  flex-shrink: 0;
  transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1), transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
  will-change: width;
  box-shadow: 1px 0 0 rgba(255, 255, 255, 0.04);
}

/* 侧栏顶部一层柔光，避免大面积纯色显得沉闷 */
.layout-aside::before {
  content: '';
  position: absolute;
  inset: 0;
  pointer-events: none;
  background:
    radial-gradient(420px 240px at 0% 0%, rgba(255, 255, 255, 0.1), transparent 65%),
    radial-gradient(360px 220px at 100% 100%, rgba(255, 255, 255, 0.06), transparent 60%);
}

.sidebar-inner {
  position: relative;
  z-index: 1;
  display: flex;
  flex-direction: column;
  height: 100%;
}

/* 品牌区 */
.logo-area {
  height: 64px;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 0 18px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  overflow: hidden;
  white-space: nowrap;
}

.logo-mark {
  width: 36px;
  height: 36px;
  flex-shrink: 0;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 19px;
  font-weight: 800;
  color: #fff;
  background: linear-gradient(135deg, var(--rs-primary, #667eea), var(--rs-primary-dark, #764ba2));
  box-shadow: 0 8px 18px var(--rs-primary-light, rgba(102, 126, 234, 0.45));
}

.logo-meta {
  display: flex;
  flex-direction: column;
  line-height: 1.2;
  min-width: 0;
}

.logo-title {
  font-size: 17px;
  font-weight: 700;
  letter-spacing: 0.4px;
  color: #fff;
}

.logo-sub {
  margin-top: 2px;
  font-size: 11px;
  color: rgba(255, 255, 255, 0.5);
  letter-spacing: 0.6px;
}

/* 菜单滚动区 */
.menu-scroll {
  flex: 1;
  overflow-x: hidden;
  overflow-y: auto;
  padding: 6px 0 10px;
}

.menu-scroll::-webkit-scrollbar {
  width: 0;
}

.menu-caption {
  padding: 8px 22px 6px;
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.14em;
  color: rgba(255, 255, 255, 0.35);
}

.side-menu {
  border-right: none !important;
  background: transparent !important;
}

/* 一级/二级菜单项 */
.side-menu :deep(.el-menu-item),
.side-menu :deep(.el-sub-menu__title) {
  height: 44px;
  line-height: 44px;
  margin: 3px 10px;
  border-radius: 10px;
  transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
  overflow: hidden;
}

.side-menu :deep(.el-menu-item:hover),
.side-menu :deep(.el-sub-menu__title:hover) {
  background-color: var(--rs-sidebar-hover-bg, rgba(255, 255, 255, 0.08)) !important;
}

/* 激活项：主色渐变胶囊 + 阴影 */
.side-menu :deep(.el-menu-item.is-active) {
  color: var(--rs-sidebar-active-text, #fff) !important;
  background: linear-gradient(
    135deg,
    var(--rs-primary, #667eea),
    var(--rs-primary-dark, #764ba2)
  ) !important;
  box-shadow: 0 8px 18px var(--rs-primary-light, rgba(102, 126, 234, 0.4));
}

.side-menu :deep(.el-menu-item.is-active .menu-icon) {
  color: #fff !important;
}

.side-menu :deep(.el-menu-item),
.side-menu :deep(.el-sub-menu__title) {
  font-size: 13.5px;
}

.menu-icon {
  font-size: 17px;
  transition: transform 0.16s ease;
}

.side-menu :deep(.el-menu-item:hover .menu-icon) {
  transform: translateX(2px);
}

/* 子菜单缩进 */
.side-menu :deep(.el-sub-menu .el-menu-item) {
  padding-left: 48px !important;
  min-width: auto;
  font-size: 13px;
}

/* 折叠态：铺满侧栏，图标居中 */
.side-menu.el-menu--collapse {
  width: 100% !important;
}

.side-menu.el-menu--collapse :deep(.el-menu-item),
.side-menu.el-menu--collapse :deep(.el-sub-menu__title) {
  margin-left: 10px;
  margin-right: 10px;
  padding: 0 !important;
  justify-content: center;
}

.side-menu.el-menu--collapse :deep(.menu-icon) {
  margin: 0;
}

/* 侧栏底部收起按钮 */
.sidebar-footer {
  padding: 10px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.collapse-action {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 12px;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-size: 12.5px;
  color: rgba(255, 255, 255, 0.72);
  background: rgba(255, 255, 255, 0.06);
  transition: background-color 0.16s ease, color 0.16s ease;
}

.collapse-action:hover {
  color: #fff;
  background: rgba(255, 255, 255, 0.12);
}

/* ============================== 主区域 ============================== */
.layout-main {
  min-width: 0;
  background-color: var(--rs-main-bg, #f5f7fb);
  background-image: var(--rs-main-gradient, none);
  background-attachment: fixed;
}

/* 顶栏：轻玻璃质感 */
.layout-header {
  height: var(--rs-header-height, 60px);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 0 20px;
  background: var(--rs-header-bg, #fff);
  border-bottom: 1px solid var(--rs-border-light, #eef1f6);
  backdrop-filter: blur(12px);
  z-index: 20;
}

.layout-header.header-fixed {
  position: sticky;
  top: 0;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 12px;
  flex: 1;
  min-width: 0;
}

.header-breadcrumb {
  font-size: 13px;
}

.crumb-home {
  margin-right: 4px;
  vertical-align: -2px;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 4px;
  flex-shrink: 0;
}

/* 顶栏图标按钮 */
.header-icon-btn {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  cursor: pointer;
  color: var(--rs-header-text, #4b5563);
  transition: background-color 0.16s ease, color 0.16s ease;
}

.header-icon-btn:hover {
  color: var(--rs-primary, #667eea);
  background: var(--rs-primary-light, rgba(102, 126, 234, 0.1));
}

.header-icon {
  font-size: 18px;
}

/* 前端首页入口 */
.frontend-link-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  height: 34px;
  padding: 0 12px;
  border-radius: 9px;
  font-size: 13px;
  font-weight: 500;
  color: var(--rs-primary, #667eea);
  background: var(--rs-primary-light, rgba(102, 126, 234, 0.1));
  white-space: nowrap;
  transition: opacity 0.16s ease, transform 0.16s ease;
}

.frontend-link-btn:hover {
  opacity: 0.85;
  transform: translateY(-1px);
}

/* 用户信息胶囊 */
.user-chip {
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 4px 10px 4px 5px;
  margin-left: 4px;
  border-radius: 999px;
  border: 1px solid transparent;
  cursor: pointer;
  transition: background-color 0.16s ease, border-color 0.16s ease;
}

.user-chip:hover {
  background: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
  border-color: var(--rs-primary-light, rgba(102, 126, 234, 0.18));
}

.user-avatar {
  background: linear-gradient(135deg, var(--rs-primary, #667eea), var(--rs-primary-dark, #764ba2));
  color: #fff;
  font-weight: 600;
  font-size: 13px;
  flex-shrink: 0;
}

.user-meta {
  display: flex;
  flex-direction: column;
  line-height: 1.15;
  min-width: 0;
}

.user-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--rs-text-primary, #1f2937);
  max-width: 96px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.user-role {
  font-size: 11px;
  color: var(--rs-text-secondary, #6b7280);
}

.user-arrow {
  font-size: 12px;
  color: var(--rs-text-secondary, #6b7280);
}

/* 内容区 */
.layout-content {
  position: relative;
  padding: 20px;
  overflow-y: auto;
  background: transparent;
}

/* NProgress */
:global(#nprogress .bar) {
  height: 3px !important;
  background: var(--rs-primary, #667eea) !important;
}

:global(#nprogress .peg) {
  box-shadow: 0 0 10px var(--rs-primary, #667eea), 0 0 5px var(--rs-primary, #667eea) !important;
}

/* 回到顶部按钮 */
:global(.el-backtop) {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  background: var(--rs-card-bg, #fff);
  color: var(--rs-primary, #667eea);
  box-shadow: var(--rs-shadow-md, 0 6px 18px rgba(15, 23, 42, 0.12));
  border: 1px solid var(--rs-border-light, #eef1f6);
}

:global(.el-backtop:hover) {
  background: var(--rs-primary, #667eea);
  color: #fff;
}

/* ============================== 移动端 ============================== */
.layout-aside.mobile-aside {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  z-index: 2001;
  transform: translateX(-100%);
}

.layout-aside.mobile-open {
  transform: translateX(0);
}

.mobile-overlay {
  position: fixed;
  inset: 0;
  z-index: 2000;
  background: rgba(15, 23, 42, 0.5);
  backdrop-filter: blur(2px);
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.28s ease;
}

.mobile-overlay.visible {
  opacity: 1;
  pointer-events: auto;
}

@media (max-width: 992px) {
  .layout-header {
    padding: 0 14px;
  }
  .layout-content {
    padding: 16px;
  }
}

@media (max-width: 768px) {
  .layout-header {
    height: 56px;
    padding: 0 10px;
  }
  .layout-content {
    padding: 12px;
  }
  .header-right {
    gap: 0;
  }
  .hide-on-mobile {
    display: none !important;
  }
}

@media (max-width: 480px) {
  .layout-content {
    padding: 10px;
  }
}
</style>
