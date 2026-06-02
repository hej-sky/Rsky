<template>
  <div class="app-layout">
    <header class="header">
      <div class="header-content">
        <div class="header-left">
          <h1 class="logo" @click="$router.push('/')">{{ siteName }}</h1>
          <span class="mobile-toggle" @click="mobileOpen = !mobileOpen">
            <el-icon v-if="!mobileOpen"><Expand /></el-icon>
            <el-icon v-else><Close /></el-icon>
          </span>
        </div>
        <nav class="nav" :class="{ 'nav-mobile-open': mobileOpen }">
          <router-link to="/" :class="{ active: $route.path === '/' }">首页</router-link>
          <template v-for="item in navList" :key="item?.catid || Math.random()">
            <el-dropdown v-if="item?.children && item.children.length && item.type !== 2" trigger="hover" class="nav-dropdown-wrap">
              <span class="nav-dropdown-link">
                {{ item?.catname || '' }} <el-icon><ArrowDown /></el-icon>
              </span>
              <template #dropdown>
                <el-dropdown-menu class="nav-dropdown-menu">
                  <NavSubMenu :items="item.children" :level="1" :get-nav-route="getNavRoute" :is-active="isActive" />
                </el-dropdown-menu>
              </template>
            </el-dropdown>
            <template v-else>
              <router-link
                v-if="item?.type !== 2"
                :to="getNavRoute(item)"
                :class="{ active: isActive(item) }"
              >
                {{ item?.catname || '' }}
              </router-link>
              <a v-else :href="item?.pclink || '#'" :target="item?.target === 1 ? '_blank' : '_self'" rel="noopener">{{ item?.catname || '' }}</a>
            </template>
          </template>
          <el-dropdown trigger="hover" class="nav-dropdown-wrap">
            <span class="nav-dropdown-link">
              <el-icon style="margin-right: 4px"><Collection /></el-icon>
              Demo中心 <el-icon><ArrowDown /></el-icon>
            </span>
            <template #dropdown>
              <el-dropdown-menu class="nav-dropdown-menu">
                <el-dropdown-item>
                  <a href="/#/module/advert/advert-demo" target="_blank" rel="noopener" class="nav-dropdown-item">📢 广告模块</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/content/content-demo" target="_blank" rel="noopener" class="nav-dropdown-item">📄 内容模块</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/customapi/custom-api-advanced-demo" target="_blank" rel="noopener" class="nav-dropdown-item">🔌 万能 API</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/friendlink/friendlink-demo" target="_blank" rel="noopener" class="nav-dropdown-item">🔗 友情链接</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/guestbook/guestbook-demo" target="_blank" rel="noopener" class="nav-dropdown-item">💬 留言模块</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/page/page-demo" target="_blank" rel="noopener" class="nav-dropdown-item">📃 单页模块</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/tag/tag-demo" target="_blank" rel="noopener" class="nav-dropdown-item">🏷️ 标签模块</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/wechat/wechat-demo" target="_blank" rel="noopener" class="nav-dropdown-item">💚 微信插件</a>
                </el-dropdown-item>
                <el-dropdown-item>
                  <a href="/#/module/codegen/codegen-demo" target="_blank" rel="noopener" class="nav-dropdown-item">⚙️ 代码生成器</a>
                </el-dropdown-item>
                <el-dropdown-item divided>
                  <a href="/#/module/demo/demo-index" target="_blank" rel="noopener" class="nav-dropdown-item">📚 全部Demo</a>
                </el-dropdown-item>
              </el-dropdown-menu>
            </template>
          </el-dropdown>
          <div class="nav-right">
            <template v-if="userStore.isLoggedIn">
              <router-link to="/user" :class="{ active: $route.path === '/user' }">用户中心</router-link>
              <span class="user-info" @click="handleLogout">退出</span>
            </template>
            <template v-else>
              <router-link to="/login" :class="{ active: $route.path === '/login' }">登录</router-link>
              <router-link to="/register" :class="{ active: $route.path === '/register' }">注册</router-link>
            </template>
          </div>
        </nav>
      </div>
    </header>
    <main class="main">
      <slot />
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}. {{ siteCopyright }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import { ArrowDown, Expand, Close, Collection } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import NavSubMenu from '@/views/components/NavSubMenu.vue'

const router = useRouter()
const route = useRoute()
const userStore = useUserStore()

const navList = ref<any[]>([])
const mobileOpen = ref(false)
const siteName = ref('RskyCMS')
const siteCopyright = ref('All rights reserved.')

const getNavRoute = (item: any) => {
  if (item.pagedir) {
    const slug = item.slug || item.pagedir
    if (!slug || /^\d+$/.test(slug)) {
      console.warn(`[AppLayout] 单页缺失有效slug:`, item)
    }
    return `/page/${slug}`
  }
  return `/module/content/content-list?catid=${item.id || item.catid}`
}

const isActive = (item: any) => {
  if (item.pagedir) {
    const slug = item.slug || item.pagedir
    return route.path === `/page/${slug}`
  }
  return route.query.catid == item?.catid
}

const handleLogout = async () => {
  try {
    await ElMessageBox.confirm('确定要退出登录吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post('/auth/logout')
    userStore.clearUser()
    ElMessage.success('已退出登录')
    router.push('/')
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const loadNavList = async () => {
  try {
    const res = await request.get('/nav/tree')
    navList.value = res.data || []
  } catch (error) {
    navList.value = []
  }
}

const loadSiteConfig = async () => {
  try {
    const res = await request.get('/config/list?group=cms')
    const configs = res.data || []
    configs.forEach((item: any) => {
      if (item.key === 'site_name') siteName.value = item.value || 'RskyCMS'
      if (item.key === 'site_copyright') siteCopyright.value = item.value || ''
    })
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => {
  loadNavList()
  loadSiteConfig()
})
</script>

<style scoped>
.app-layout {
  min-height: 100%;
  display: flex;
  flex-direction: column;
  background-color: #f5f7fa;
}

.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 0 20px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo {
  font-size: 20px;
  font-weight: 700;
  cursor: pointer;
  margin: 0;
}

.mobile-toggle {
  display: none;
  color: #fff;
  cursor: pointer;
  font-size: 22px;
  padding: 4px;
}

.nav {
  display: flex;
  align-items: center;
  gap: 4px;
}

.nav-right {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-left: auto;
}

.nav a, .nav span, .nav-dropdown-link {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.2s ease;
  white-space: nowrap;
}

.nav a:hover, .nav span:hover, .nav-dropdown-link:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.nav a.active {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.2);
  font-weight: 500;
}

.nav-dropdown-link {
  color: rgba(255, 255, 255, 0.85);
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
}

.nav-dropdown-link .el-icon {
  transition: transform 0.2s;
}

.nav-dropdown-wrap:hover .el-icon {
  transform: rotate(180deg);
}

.nav-dropdown-menu {
  padding: 8px 0;
}

.nav-dropdown-menu .el-dropdown-menu__item {
  padding: 0 !important;
}

.nav-dropdown-menu .el-dropdown-menu__item a {
  text-decoration: none;
}

.nav-dropdown-menu .nav-dropdown-link {
  color: #333;
  padding: 6px 16px;
  border-radius: 4px;
  font-size: 14px;
  text-decoration: none;
  display: block;
  width: 100%;
}

.nav-dropdown-menu .nav-dropdown-link:hover {
  background-color: #f0f0f0;
  color: #333;
}

.nav-dropdown-menu .nav-dropdown-link.active {
  color: #667eea;
  background-color: rgba(102, 126, 234, 0.1);
  font-weight: 500;
}

.nav-dropdown-item {
  display: block;
  padding: 6px 16px;
  color: #333;
  text-decoration: none;
  font-size: 14px;
  white-space: nowrap;
  transition: all 0.2s ease;
}

.nav-dropdown-item:hover {
  background-color: #f0f0f0;
  color: #333;
}

/* 修复 hover 时的黑边问题 */
.nav-dropdown-wrap {
  outline: none !important;
}

.nav-dropdown-wrap *,
.nav-dropdown-wrap *:hover,
.nav-dropdown-wrap *:focus,
.nav-dropdown-wrap *:focus-visible {
  outline: none !important;
  border: none !important;
  box-shadow: none !important;
  background: transparent !important;
}

.nav-dropdown-wrap :deep(.el-dropdown__trigger) {
  outline: none !important;
  border: none !important;
  box-shadow: none !important;
  background: transparent !important;
}

.nav-dropdown-wrap :deep(.el-dropdown__trigger:hover),
.nav-dropdown-wrap :deep(.el-dropdown__trigger:focus),
.nav-dropdown-wrap :deep(.el-dropdown__trigger:focus-visible),
.nav-dropdown-wrap :deep(.el-dropdown__trigger:active) {
  outline: none !important;
  border: none !important;
  box-shadow: none !important;
  background: transparent !important;
}

.nav-dropdown-wrap :deep(.el-dropdown-link),
.nav-dropdown-wrap :deep(.el-dropdown-link:hover),
.nav-dropdown-wrap :deep(.el-dropdown-link:focus),
.nav-dropdown-wrap :deep(.el-dropdown-link:focus-visible),
.nav-dropdown-wrap :deep(.el-dropdown-link:active) {
  border: none !important;
  outline: none !important;
  box-shadow: none !important;
  background: transparent !important;
}

.nav-dropdown-wrap :deep(button),
.nav-dropdown-wrap :deep(button:hover),
.nav-dropdown-wrap :deep(button:focus),
.nav-dropdown-wrap :deep(button:focus-visible),
.nav-dropdown-wrap :deep(button:active) {
  border: none !important;
  outline: none !important;
  box-shadow: none !important;
  background: transparent !important;
}

.user-info {
  color: rgba(255, 255, 255, 0.85);
  cursor: pointer;
  padding: 8px 14px;
  border-radius: 6px;
  transition: all 0.2s ease;
  white-space: nowrap;
}

.user-info:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.main {
  flex: 1;
  max-width: 1200px;
  margin: 0 auto;
  padding: 30px 20px;
  width: 100%;
}

.footer {
  background-color: #303133;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 20px;
  font-size: 14px;
}

@media (max-width: 768px) {
  .mobile-toggle {
    display: block;
  }

  .nav {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 64px;
    left: 0;
    right: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 16px;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 99;
  }

  .nav.nav-mobile-open {
    display: flex;
  }

  .nav a, .nav span, .nav-dropdown-link {
    display: block;
    width: 100%;
    text-align: left;
  }

  .nav-right {
    margin-left: 0;
    flex-direction: column;
    align-items: flex-start;
  }

  .nav-dropdown-menu {
    position: static !important;
    box-shadow: none;
    margin: 8px 0;
  }
}
</style>
