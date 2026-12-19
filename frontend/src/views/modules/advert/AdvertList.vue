<template>
  <div class="advert-list-page">
    <header class="header">
      <div class="header-content">
        <h1 class="logo" @click="$router.push('/')">
          <BrandLogo class="logo-icon" :size="30" :alt="siteName" />
          <span class="logo-text">{{ siteName }}</span>
        </h1>
        <nav class="nav">
          <router-link to="/">首页</router-link>
          <router-link to="/content">内容列表</router-link>
          <router-link to="/feedback-list">反馈列表</router-link>
        </nav>
      </div>
    </header>
    <main class="main">
      <div class="breadcrumb-bar">
        <el-breadcrumb separator="/">
          <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
          <el-breadcrumb-item>广告展示</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      <div v-loading="loading">
        <el-result v-if="moduleUninstalled" icon="warning" title="模块已卸载" sub-title="广告管理模块已被管理员卸载，此功能暂时不可用。">
          <template #extra>
            <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
          </template>
        </el-result>
        <template v-else>
          <div class="advert-grid">
            <div
              v-for="advert in advertList"
              :key="advert.id"
              class="advert-item"
              @click="handleClick(advert)"
            >
              <div v-if="advert.type === 'image'" class="advert-image">
                <img :src="advert.content" :alt="advert.title" />
                <div class="advert-overlay">
                  <span class="advert-title">{{ advert.title }}</span>
                </div>
              </div>
              <div v-else-if="advert.type === 'text'" class="advert-text">
                <div class="text-content">
                  <h4>{{ advert.title }}</h4>
                  <p v-if="advert.description">{{ advert.description }}</p>
                </div>
                <div class="text-link">
                  <el-icon><Link /></el-icon>
                </div>
              </div>
              <div v-else class="advert-custom">
                <h4>{{ advert.title }}</h4>
                <!-- 修复 P0-9: 使用 DOMPurify 过滤后的安全 HTML，防止 XSS 注入 -->
                <div v-html="sanitizeContent(advert.content)"></div>
              </div>
            </div>
            <el-empty v-if="!loading && advertList.length === 0" description="暂无广告" />
          </div>
        </template>
      </div>
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import BrandLogo from '@/components/BrandLogo.vue'
import { ref, onMounted } from 'vue'
import { Link } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { sanitizeHtml } from '@/utils/sanitize'

const advertList = ref<any[]>([])
const loading = ref(false)
const siteName = ref('RskyCMS')
const moduleUninstalled = ref(false)

const loadData = async () => {
  loading.value = true
  moduleUninstalled.value = false
  try {
    const res = await request.get('/advert/all')
    advertList.value = res.data || []
  } catch (error: any) {
    if (error?.response?.status === 403) {
      moduleUninstalled.value = true
    }
    advertList.value = []
  }
  loading.value = false
}

const handleClick = async (advert: any) => {
  if (advert.link) {
    try {
      await request.post(`/advert/click/${advert.id}`)
    } catch (error) {
      console.error('记录点击失败:', error)
    }
    // 修复 P1-5 (Tab-Nabbing): window.open 添加 noopener,noreferrer 防止钓鱼
    window.open(advert.link, '_blank', 'noopener,noreferrer')
  }
}

/**
 * 修复 P0-9: 对广告自定义内容做 XSS 过滤
 */
const sanitizeContent = (content: string): string => {
  return sanitizeHtml(content || '')
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.advert-list-page {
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
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-icon {
  border-radius: 7px;
}

.logo {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  cursor: pointer;
}

.nav a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.2s ease;
}

.nav a:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.main {
  flex: 1;
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px 20px;
  width: 100%;
}

.breadcrumb-bar {
  margin-bottom: 20px;
}

.advert-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.advert-item {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
}

.advert-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.advert-image {
  position: relative;
  width: 100%;
  height: 200px;
  overflow: hidden;
}

.advert-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.advert-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 16px;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
  color: #fff;
}

.advert-title {
  font-size: 14px;
  font-weight: 600;
}

.advert-text {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px;
}

.text-content {
  flex: 1;
}

.text-content h4 {
  margin: 0 0 8px 0;
  font-size: 16px;
  color: #303133;
}

.text-content p {
  margin: 0;
  font-size: 14px;
  color: #909399;
}

.text-link {
  color: #409eff;
  font-size: 24px;
}

.advert-custom {
  padding: 20px;
}

.advert-custom h4 {
  margin: 0 0 12px 0;
  font-size: 16px;
  color: #303133;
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
</style>
