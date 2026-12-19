<template>
  <div class="friendlink-list-page">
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
          <el-breadcrumb-item>合作伙伴</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      <div v-loading="loading">
        <el-result v-if="moduleUninstalled" icon="warning" title="模块已卸载" sub-title="友情链接模块已被管理员卸载，此功能暂时不可用。">
          <template #extra>
            <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
          </template>
        </el-result>
        <template v-else>
          <div class="friendlink-header">
            <h2>合作伙伴</h2>
            <p class="friendlink-desc">以下是我们的合作伙伴，感谢他们的支持与合作</p>
          </div>
          <el-card class="friendlink-card">
            <template #header>
              <span class="card-title">
                <el-icon><Link /></el-icon>
                合作伙伴列表
              </span>
            </template>
            <div class="friendlink-grid">
              <a
                v-for="link in friendlinkList"
                :key="link.id"
                :href="link.url"
                target="_blank"
                rel="noopener noreferrer"
                class="friendlink-item"
              >
                <div class="friendlink-logo" v-if="link.logo">
                  <img :src="link.logo" :alt="link.name" />
                </div>
                <div class="friendlink-logo-placeholder" v-else>
                  <el-icon :size="32"><Link /></el-icon>
                </div>
                <div class="friendlink-info">
                  <h4>{{ link.name }}</h4>
                  <p v-if="link.description">{{ link.description }}</p>
                </div>
              </a>
              <el-empty v-if="!loading && friendlinkList.length === 0" description="暂无合作伙伴" />
            </div>
          </el-card>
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

const friendlinkList = ref<any[]>([])
const loading = ref(false)
const siteName = ref('RskyCMS')
const moduleUninstalled = ref(false)

const loadData = async () => {
  loading.value = true
  moduleUninstalled.value = false
  try {
    const res = await request.get('/friendlink/all')
    friendlinkList.value = res.data || []
  } catch (error: any) {
    if (error?.response?.status === 403) {
      moduleUninstalled.value = true
    }
    friendlinkList.value = []
  }
  loading.value = false
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.friendlink-list-page {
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

.friendlink-header {
  text-align: center;
  margin-bottom: 30px;
}

.friendlink-header h2 {
  font-size: 28px;
  font-weight: 700;
  color: #303133;
  margin-bottom: 10px;
}

.friendlink-desc {
  font-size: 16px;
  color: #909399;
  margin: 0;
}

.friendlink-card {
  margin-bottom: 30px;
}

.card-title {
  font-weight: 600;
  font-size: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.friendlink-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}

.friendlink-item {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px;
  background: #f9fafb;
  border-radius: 8px;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.friendlink-item:hover {
  background: #fff;
  border-color: #667eea;
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.friendlink-logo {
  width: 60px;
  height: 60px;
  flex-shrink: 0;
  border-radius: 8px;
  overflow: hidden;
}

.friendlink-logo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.friendlink-logo-placeholder {
  width: 60px;
  height: 60px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #e4e8f0;
  border-radius: 8px;
  color: #909399;
}

.friendlink-info {
  flex: 1;
  min-width: 0;
}

.friendlink-info h4 {
  margin: 0 0 8px 0;
  font-size: 16px;
  font-weight: 600;
  color: #303133;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.friendlink-info p {
  margin: 0;
  font-size: 13px;
  color: #909399;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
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
