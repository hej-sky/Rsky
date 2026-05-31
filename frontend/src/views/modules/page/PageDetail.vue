<template>
  <div class="page-detail-page">
    <header class="header">
      <div class="header-content">
        <h1 class="logo" @click="$router.push('/')">{{ siteName }}</h1>
        <nav class="nav">
          <router-link to="/">首页</router-link>
          <router-link to="/feedback-list">反馈列表</router-link>
        </nav>
      </div>
    </header>
    <main class="main">
      <div v-loading="loading">
        <el-result v-if="moduleUninstalled" icon="warning" title="模块已卸载" sub-title="单页管理模块已被管理员卸载，此功能暂时不可用。">
          <template #extra>
            <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
          </template>
        </el-result>
        <el-result v-else-if="noAccess && !canPreview" icon="error" :title="noAccessTitle" :sub-title="noAccessSubTitle">
          <template #extra>
            <el-button v-if="!userStore.isLoggedIn" type="primary" @click="$router.push('/login')">立即登录</el-button>
            <el-button v-else type="primary" @click="$router.push('/profile/membership')">升级会员组</el-button>
            <el-button @click="$router.push('/')">返回首页</el-button>
          </template>
        </el-result>
        <template v-else>
          <div class="breadcrumb-bar">
            <el-breadcrumb separator="/">
              <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
              <el-breadcrumb-item>{{ detail?.title || '页面详情' }}</el-breadcrumb-item>
            </el-breadcrumb>
          </div>
          <el-card class="page-card">
            <div class="page-header">
              <h1 class="page-title">{{ detail?.title || '页面详情' }}</h1>
              <div class="access-status">
                <el-tag v-if="hasFullAccess" type="success" effect="dark">✓ 完整访问</el-tag>
                <el-tag v-else-if="canPreview" type="warning" effect="plain">⚠ 预览模式</el-tag>
                <el-tag v-else-if="noAccess" type="danger" effect="dark">🔒 无权限</el-tag>
              </div>
            </div>
            <div class="page-keywords" v-if="detail?.keywords">
              <el-tag v-for="kw in detail.keywords.split(',')" :key="kw" size="small" type="info" round>{{ kw }}</el-tag>
            </div>
            <div v-if="canPreview && previewContent" class="preview-notice">
              <el-alert :title="`🔓 预览模式（${accessInfo?.preview?.length || 0}字符）`" type="warning" :closable="false" show-icon />
            </div>
            <div class="page-content" v-html="displayContent"></div>
            <div v-if="canPreview && !hasFullAccess && !isGuestPreview" class="preview-overlay">
              <el-card shadow="hover">
                <template #header>
                  <h4>🔒 需要权限查看完整内容</h4>
                </template>
                <p v-if="!userStore.isLoggedIn">
                  登录后即可查看完整内容
                  <el-button type="primary" size="small" @click="$router.push('/login')">立即登录</el-button>
                </p>
                <p v-else>
                  您当前的会员组无权访问此单页
                  <el-button type="primary" size="small" @click="$router.push('/profile/membership')">升级会员组</el-button>
                </p>
              </el-card>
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
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import request from '@/utils/request'
import { useUserStore } from '@/stores/user'

const route = useRoute()
const userStore = useUserStore()
const detail = ref<any>({})
const accessInfo = ref<any>(null)
const previewContent = ref('')
const loading = ref(false)
const siteName = ref('RskyCMS')
const moduleUninstalled = ref(false)
const noAccess = ref(false)
const noAccessTitle = ref('无访问权限')
const noAccessSubTitle = ref('需要登录或相应会员组权限才能查看此页面。')

const hasFullAccess = computed(() => {
  return accessInfo.value?.allowed ?? true
})

const canPreview = computed(() => {
  return accessInfo.value?.preview?.allowed ?? false
})

const isGuestPreview = computed(() => {
  return accessInfo.value?.preview?.is_guest ?? false
})

const displayContent = computed(() => {
  if (hasFullAccess.value) {
    return detail.value?.content || ''
  }
  if (canPreview.value && previewContent.value) {
    return previewContent.value
  }
  return detail.value?.content || '【无访问权限】'
})

const loadData = async () => {
  const id = route.params.id as string
  if (!id) return
  if (/^\d+$/.test(id)) {
    noAccess.value = true
    noAccessTitle.value = '页面不存在'
    noAccessSubTitle.value = '无效的页面标识。'
    return
  }

  loading.value = true
  moduleUninstalled.value = false
  noAccess.value = false
  
  try {
    const res = await request.get(`/page/${id}/check-access`)
    const data = res?.data
    
    if (!data || typeof data !== 'object') {
      noAccess.value = true
      noAccessTitle.value = '数据异常'
      noAccessSubTitle.value = '服务器返回的数据格式异常，请稍后重试。'
      return
    }
    
    if (data.allowed) {
      detail.value = data?.page || {}
      accessInfo.value = data
      noAccess.value = false
    } else if (data.preview_content) {
      accessInfo.value = data
      previewContent.value = data.preview_content
      detail.value = data?.page || {}
      noAccess.value = false
    } else {
      accessInfo.value = data
      detail.value = data?.page || {}
      noAccess.value = true
      noAccessTitle.value = data?.reason || '无访问权限'
      noAccessSubTitle.value = '需要登录或相应会员组权限才能查看此页面。'
    }
    
    document.title = `${detail.value?.title || '页面'} - ${siteName.value}`
  } catch (error: any) {
    if (error?.response?.status === 403) {
      moduleUninstalled.value = true
    }
    console.error(error)
  }
  loading.value = false
}

onMounted(() => {
  loadData()
})

watch(() => route.params.id, () => {
  loadData()
})
</script>

<style scoped>
.page-detail-page {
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

.logo {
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
  max-width: 900px;
  margin: 0 auto;
  padding: 24px 20px;
  width: 100%;
}

.breadcrumb-bar {
  margin-bottom: 20px;
}

.page-card {
  margin-bottom: 30px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 16px;
}

.page-title {
  font-size: 28px;
  font-weight: 700;
  color: #303133;
  margin: 0;
  line-height: 1.4;
  flex: 1;
}

.access-status {
  margin-left: 16px;
}

.page-keywords {
  display: flex;
  gap: 8px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.preview-notice {
  margin-bottom: 20px;
}

.page-content {
  font-size: 16px;
  line-height: 1.8;
  color: #303133;
}

.page-content :deep(img) {
  max-width: 100%;
  border-radius: 6px;
}

.page-content :deep(p) {
  margin-bottom: 16px;
}

.preview-overlay {
  margin-top: 30px;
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
