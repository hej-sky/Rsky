<template>
  <div class="home">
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
      <div class="banner">
        <h2>{{ siteName }}</h2>
        <p>{{ siteDescription }}</p>
        <div class="banner-actions" v-if="isWechat && wechatEnabled && wechatLoginEnabled && !userStore.isLoggedIn">
          <el-button type="success" size="large" @click="handleWechatLogin">
            微信授权登录
          </el-button>
        </div>
      </div>
      <div class="content-section">
        <h3>最新内容</h3>
        <template v-if="contentModuleUninstalled">
          <el-result icon="warning" title="模块已卸载" sub-title="内容管理模块已被管理员卸载，此功能暂时不可用。">
          </el-result>
        </template>
        <template v-else>
          <el-row :gutter="20">
            <el-col :xs="24" :sm="12" :md="8" v-for="item in contentList" :key="item.id">
              <el-card class="content-card" shadow="hover" @click="goToDetail(item)">
                <img v-if="item.thumb" :src="item.thumb" class="card-cover" />
                <div class="card-cover-placeholder" v-else>
                  <el-icon :size="40"><Document /></el-icon>
                </div>
                <h4>{{ item.title }}</h4>
                <p class="desc">{{ item.description || '暂无描述' }}</p>
                <div class="meta">
                  <span v-if="item.author">{{ item.author }}</span>
                  <span>{{ formatTime(item.inputtime) }}</span>
                </div>
              </el-card>
            </el-col>
          </el-row>
          <el-empty v-if="contentList.length === 0" description="暂无内容" />
        </template>
      </div>
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}. {{ siteCopyright }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { ElMessage } from 'element-plus'
import { ArrowDown, Document, Expand, Close } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import NavSubMenu from './components/NavSubMenu.vue'
import { useWechatShare } from '@/composables/useWechatShare'

const router = useRouter()
const route = useRoute()
const userStore = useUserStore()
const contentList = ref<any[]>([])
const navList = ref<any[]>([])
const mobileOpen = ref(false)
const wechatEnabled = ref(false)
const wechatLoginEnabled = ref(false)
const wechatWebAuthEnabled = ref(false)
const wechatAuthScope = ref('snsapi_userinfo')
const siteName = ref('RskyCMS')
const siteDescription = ref('一个功能完善的内容管理系统')
const siteCopyright = ref('All rights reserved.')
const contentModuleUninstalled = ref(false)

const getNavRoute = (item: any) => {
  if (item?.type === 1) {
    const slug = item?.slug || item?.pagedir
    if (!slug || /^\d+$/.test(slug)) {
      console.warn(`[Home] 单页导航缺失有效slug:`, item)
    }
    return `/page/${slug}`
  }
  return `/content?catid=${item?.catid || ''}`
}

const isActive = (item: any) => {
  if (item?.type === 1) {
    const slug = item?.slug || item?.pagedir
    return route.path === `/page/${slug}`
  }
  return route.query.catid == item?.catid
}

const formatTime = (timestamp: number | string) => {
  if (!timestamp) return ''
  if (typeof timestamp === 'number') {
    return new Date(timestamp * 1000).toLocaleDateString()
  }
  return timestamp
}

const goToDetail = (item: any) => {
  if (!item.slug || /^\d+$/.test(item.slug)) {
    console.warn(`[Home] 内容详情缺失有效slug:`, item)
    return
  }
  router.push(`/content/${item.slug}`)
}

const handleLogout = () => {
  userStore.logout()
  ElMessage.success('已退出登录')
}

const handleWechatLogin = async () => {
  try {
    const currentUrl = window.location.href.split('?')[0]
    const res = await request.get('/wechat/authorize', {
      params: {
        redirect_uri: currentUrl,
        scope: wechatAuthScope.value,
        purpose: 'login'
      }
    })
    if (res.data.url) {
      window.location.href = res.data.url
    }
  } catch (error) {
    ElMessage.error('获取微信授权链接失败')
  }
}

const handleWechatAuth = async () => {
  try {
    const currentUrl = window.location.href.split('?')[0]
    const res = await request.get('/wechat/authorize', {
      params: {
        redirect_uri: currentUrl,
        scope: wechatAuthScope.value,
        purpose: 'auth'
      }
    })
    if (res.data.url) {
      window.location.href = res.data.url
    }
  } catch (error) {
    console.error('微信网页授权失败:', error)
  }
}

const isWechatBrowser = () => {
  const ua = navigator.userAgent.toLowerCase()
  return ua.indexOf('micromessenger') !== -1
}

const isWechat = ref(false)

const tryWechatAutoLogin = async () => {
  if (!isWechat.value || !wechatEnabled.value) return

  const urlParams = new URLSearchParams(window.location.search)
  const code = urlParams.get('code')
  const state = urlParams.get('state')

  if (code && state) {
    try {
      const res = await request.get('/wechat/callback', {
        params: { code, state }
      })
      if (res.code === 200 && res.data.token && res.data.user) {
        userStore.setUser(res.data.user, res.data.wechat_user)
        userStore.setToken(res.data.token)
        ElMessage.success('微信登录成功')
        window.history.replaceState({}, '', window.location.pathname)
      } else if (res.code === 200 && res.data.wechat_user) {
        window.history.replaceState({}, '', window.location.pathname)
      }
    } catch (error) {
      console.error('微信自动登录失败:', error)
    }
  } else {
    if (wechatWebAuthEnabled.value) {
      handleWechatAuth()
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
      if (item.key === 'site_description') siteDescription.value = item.value || ''
      if (item.key === 'site_copyright') siteCopyright.value = item.value || ''
    })
  } catch (error) {
    console.error(error)
  }
}

const checkWechatConfig = async () => {
  try {
    const res = await request.get('/wechat/config')
    wechatEnabled.value = res.data.wechat_service_enabled
    wechatLoginEnabled.value = res.data.wechat_login_enabled
    wechatWebAuthEnabled.value = res.data.wechat_web_auth_enabled
    if (res.data.wechat_auth_scope) {
      wechatAuthScope.value = res.data.wechat_auth_scope
    }
  } catch (error) {
    wechatEnabled.value = false
    wechatLoginEnabled.value = false
    wechatWebAuthEnabled.value = false
  }
}

onMounted(async () => {
  loadNavList()
  loadSiteConfig()
  isWechat.value = isWechatBrowser()

  try {
    const res = await request.get('/content/list', { params: { limit: 6, status: 1 } })
    contentList.value = res.data.list || []
  } catch (error: any) {
    if (error?.response?.status === 403) {
      contentModuleUninstalled.value = true
    }
    contentList.value = []
  }

  await checkWechatConfig()

  if (isWechat.value && wechatEnabled.value && wechatWebAuthEnabled.value) {
    tryWechatAutoLogin()
  }

  if (isWechat.value && wechatEnabled.value) {
    const { setShareData } = useWechatShare()
    setShareData({
      title: siteName.value,
      desc: siteDescription.value
    })
  }
})
</script>

<style scoped>
.home {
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

.nav-dropdown-menu .nav-dropdown-link {
  color: #333;
  padding: 6px 16px;
  border-radius: 4px;
  font-size: 14px;
  text-decoration: none;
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
  color: #333;
  padding: 6px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 14px;
  cursor: pointer;
}

.arrow-right {
  font-size: 12px;
  color: #999;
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

.banner {
  text-align: center;
  padding: 60px 20px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  border-radius: 12px;
  margin-bottom: 40px;
  box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
}

.banner h2 {
  font-size: 36px;
  margin-bottom: 10px;
  font-weight: 700;
}

.banner p {
  font-size: 18px;
  opacity: 0.9;
  margin-bottom: 20px;
}

.banner-actions {
  margin-top: 20px;
}

.content-section h3 {
  font-size: 22px;
  margin-bottom: 24px;
  font-weight: 600;
  color: #303133;
  position: relative;
  padding-left: 16px;
}

.content-section h3::before {
  content: '';
  position: absolute;
  left: 0;
  top: 4px;
  bottom: 4px;
  width: 4px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 2px;
}

.content-card {
  margin-bottom: 20px;
  cursor: pointer;
  border-radius: 8px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.content-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.content-card h4 {
  margin: 12px 0 8px 0;
  font-size: 16px;
  color: #303133;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.card-cover {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 4px;
}

.card-cover-placeholder {
  width: 100%;
  height: 160px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
  color: #c0c4cc;
  border-radius: 4px;
}

.desc {
  color: #909399;
  margin-bottom: 10px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-size: 14px;
}

.meta {
  display: flex;
  justify-content: space-between;
  color: #c0c4cc;
  font-size: 13px;
}

.footer {
  background: #1a1a2e;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 24px;
}

.footer p {
  margin: 0;
  font-size: 14px;
}

.logo {
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  cursor: pointer;
  letter-spacing: 1px;
}

@media (max-width: 768px) {
  .mobile-toggle {
    display: block;
  }

  .nav {
    display: none;
    position: absolute;
    top: 64px;
    left: 0;
    right: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    flex-direction: column;
    align-items: stretch;
    padding: 12px 16px;
    gap: 2px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  .nav.nav-mobile-open {
    display: flex;
  }

  .nav a, .nav span, .nav-dropdown-link {
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 16px;
  }

  .nav-right {
    margin-left: 0;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    flex-wrap: wrap;
  }

  .nav-dropdown-menu .nav-dropdown-link {
    padding: 10px 20px;
    font-size: 15px;
  }

  .nav-dropdown-item {
    padding: 10px 20px;
  }

  .banner h2 {
    font-size: 28px;
  }

  .banner p {
    font-size: 16px;
  }
}
</style>
