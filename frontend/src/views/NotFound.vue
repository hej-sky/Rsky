<template>
  <div class="not-found-page">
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
          <router-link to="/guestbook">留言板</router-link>
        </nav>
      </div>
    </header>
    <main class="main">
      <el-result
        icon="warning"
        title="404"
        sub-title="抱歉，您访问的页面不存在或已被移除。"
      >
        <template #extra>
          <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
          <el-button @click="$router.back()">返回上一页</el-button>
        </template>
      </el-result>
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import BrandLogo from '@/components/BrandLogo.vue'
import { ref, onMounted } from 'vue'
import request from '@/utils/request'

const siteName = ref('RskyCMS')

const loadSiteConfig = async () => {
  try {
    const res = await request.get('/config/list?group=cms')
    const configs = res.data || []
    configs.forEach((item: any) => {
      if (item.key === 'site_name') {
        siteName.value = item.value || 'RskyCMS'
      }
    })
  } catch (error) {
    console.error('加载网站配置失败:', error)
  }
}

onMounted(() => {
  loadSiteConfig()
})
</script>

<style scoped>
.not-found-page {
  min-height: 100vh;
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
  letter-spacing: 1px;
}

.nav {
  display: flex;
  align-items: center;
  gap: 4px;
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

.nav a.router-link-active {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.2);
  font-weight: 500;
}

.main {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 60px 20px;
}

.footer {
  background: #1a1a2e;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 24px;
  margin-top: auto;
}

.footer p {
  margin: 0;
  font-size: 14px;
}

@media (max-width: 768px) {
  .header-content {
    flex-direction: column;
    height: auto;
    padding: 12px 0;
    gap: 12px;
  }

  .nav {
    flex-wrap: wrap;
    justify-content: center;
  }

  .nav a {
    padding: 6px 10px;
    font-size: 14px;
  }
}
</style>
