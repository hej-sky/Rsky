<template>
  <div class="app-layout">
    <header class="header">
      <div class="header-content">
        <div class="header-left">
          <h1 class="logo" @click="$router.push('/')">
            <BrandLogo class="logo-icon" :size="32" :alt="siteName" />
            <span class="logo-text">{{ siteName }}</span>
          </h1>
          <span class="mobile-toggle" @click="mobileOpen = !mobileOpen">
            <el-icon v-if="!mobileOpen"><Expand /></el-icon>
            <el-icon v-else><Close /></el-icon>
          </span>
        </div>
        <nav class="nav" :class="{ 'nav-mobile-open': mobileOpen }">
          <router-link to="/" :class="{ active: $route.path === '/' }">首页</router-link>
          <a :href="readmeUrl" target="_blank" rel="noopener">项目介绍</a>
          <template v-for="item in navList" :key="item?.catid || Math.random()">
            <el-dropdown
              v-if="item?.children && item.children.length && item.type !== 2"
              :trigger="isMobile ? 'click' : 'hover'"
              :teleported="!isMobile"
              class="nav-dropdown-wrap"
            >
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
          <el-dropdown
            :trigger="isMobile ? 'click' : 'hover'"
            :teleported="!isMobile"
            class="nav-dropdown-wrap"
          >
            <span class="nav-dropdown-link">
              <el-icon style="margin-right: 4px"><Collection /></el-icon>
              Demo中心 <el-icon><ArrowDown /></el-icon>
            </span>
            <template #dropdown>
              <el-dropdown-menu class="nav-dropdown-menu">
                <el-dropdown-item v-for="demo in demoMenuItems" :key="demo.path" :class="{ 'divided': demo.divided }">
                  <a :href="getModulePath(demo.path)" target="_blank" rel="noopener" class="nav-dropdown-item">{{ demo.icon }} {{ demo.label }}</a>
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
import { ref, watch, onMounted, onUnmounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import { ArrowDown, Expand, Close, Collection } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import NavSubMenu from '@/views/components/NavSubMenu.vue'
import BrandLogo from '@/components/BrandLogo.vue'
import { publicUrl } from '@/utils/publicUrl'

const router = useRouter()
const route = useRoute()
const userStore = useUserStore()

const navList = ref<any[]>([])
const mobileOpen = ref(false)
const isMobile = ref(false)
const siteName = ref('RskyCMS')
const siteCopyright = ref('All rights reserved.')

// 项目介绍（README 文档站）由后端 public/readme 提供：地址统一由 publicUrl 生成
// （来源环境变量 VITE_PUBLIC_ORIGIN / 开发期 VITE_PROXY_TARGET），代码内不写死域名端口
const readmeUrl = publicUrl('/readme/')

const demoMenuItems = [
  { label: '广告模块', path: 'advert/advert-demo', icon: '📢' },
  { label: '内容模块', path: 'content/content-demo', icon: '📄' },
  { label: '万能 API', path: 'customapi/custom-api-advanced-demo', icon: '🔌' },
  { label: '友情链接', path: 'friendlink/friendlink-demo', icon: '🔗' },
  { label: '留言模块', path: 'guestbook/guestbook-demo', icon: '💬' },
  { label: '单页模块', path: 'page/page-demo', icon: '📃' },
  { label: '标签模块', path: 'tag/tag-demo', icon: '🏷️' },
  { label: '微信插件', path: 'wechat/wechat-demo', icon: '💚' },
  { label: '代码生成器', path: 'codegen/codegen-demo', icon: '⚙️' },
  { label: '全部Demo', path: 'demo/demo-index', icon: '📚', divided: true }
]

const getModulePath = (modulePath: string) => {
  const basePath = import.meta.env.VITE_BASE_PATH || '/'
  const prefix = basePath === '/' ? '' : basePath.replace(/\/$/, '')
  return `${prefix}/module/${modulePath}`
}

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
    // 修复 P0-11: 之前调用不存在的 userStore.clearUser()，导致退出登录后端已清但前端状态未清
    // 改为正确的 logout() 方法
    userStore.logout()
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

const syncMobile = () => {
  isMobile.value = window.innerWidth <= 768
  if (!isMobile.value) mobileOpen.value = false
}

// 移动端导航在路由切换后自动收起，避免遮挡内容
watch(() => route.path, () => {
  mobileOpen.value = false
})

onMounted(() => {
  syncMobile()
  window.addEventListener('resize', syncMobile)
  loadNavList()
  loadSiteConfig()
})

onUnmounted(() => {
  window.removeEventListener('resize', syncMobile)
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
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 20px;
  font-weight: 700;
  cursor: pointer;
  margin: 0;
}

.logo-icon {
  border-radius: 8px;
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

.nav-dropdown-menu .el-dropdown-menu__item.divided {
  border-top: 1px solid #ebeef5 !important;
  margin-top: 8px !important;
  padding-top: 8px !important;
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

/* 修复 hover 时的黑边问题：仅清除触发器自身轮廓，保留 .nav-dropdown-link 悬停反馈 */
.nav-dropdown-wrap,
.nav-dropdown-wrap :deep(.el-dropdown__trigger),
.nav-dropdown-wrap :deep(button) {
  outline: none !important;
  border: none !important;
  box-shadow: none !important;
  background: transparent !important;
}

.nav-dropdown-wrap :deep(.el-dropdown__trigger:hover),
.nav-dropdown-wrap :deep(.el-dropdown__trigger:focus),
.nav-dropdown-wrap :deep(.el-dropdown__trigger:focus-visible),
.nav-dropdown-wrap :deep(.el-dropdown__trigger:active),
.nav-dropdown-wrap :deep(button:hover),
.nav-dropdown-wrap :deep(button:focus),
.nav-dropdown-wrap :deep(button:focus-visible),
.nav-dropdown-wrap :deep(button:active) {
  outline: none !important;
  border: none !important;
  box-shadow: none !important;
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

  .nav-dropdown-wrap {
    display: block;
    width: 100%;
  }

  .nav-dropdown-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .nav-right {
    margin-left: 0;
    flex-direction: column;
    align-items: stretch;
    width: 100%;
  }

  .nav-dropdown-menu {
    position: static !important;
    box-shadow: none;
    margin: 4px 0;
    border: none;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 8px;
  }

  .nav-dropdown-menu .el-dropdown-menu__item.divided {
    border-top-color: rgba(255, 255, 255, 0.18) !important;
  }

  .nav-dropdown-menu .nav-dropdown-link,
  .nav-dropdown-menu .nav-dropdown-item {
    color: rgba(255, 255, 255, 0.9);
  }

  .nav-dropdown-menu .nav-dropdown-link:hover,
  .nav-dropdown-menu .nav-dropdown-item:hover {
    background-color: rgba(255, 255, 255, 0.14);
    color: #fff;
  }

  .nav-dropdown-menu .nav-dropdown-link.active {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.2);
  }
}
</style>
