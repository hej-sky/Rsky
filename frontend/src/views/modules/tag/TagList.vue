<template>
  <div class="tag-list-page">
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
          <el-breadcrumb-item>标签云</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      <div v-loading="loading">
        <el-result v-if="moduleUninstalled" icon="warning" title="模块已卸载" sub-title="标签管理模块已被管理员卸载，此功能暂时不可用。">
          <template #extra>
            <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
          </template>
        </el-result>
        <template v-else>
          <div class="tag-header">
            <h2>标签云</h2>
            <p class="tag-desc">探索我们所有的标签，发现更多精彩内容</p>
          </div>
          <el-card class="tag-card">
            <template #header>
              <span class="card-title">
                <el-icon><Collection /></el-icon>
                所有标签
              </span>
            </template>
            <div class="tag-cloud">
              <el-tag
                v-for="tag in tagList"
                :key="tag.id"
                :type="getTagType(tag.id)"
                :size="getTagSize(tag.count)"
                class="tag-item"
                @click="handleTagClick(tag)"
              >
                {{ tag.name }}
                <span class="tag-count">({{ tag.count || 0 }})</span>
              </el-tag>
              <el-empty v-if="!loading && tagList.length === 0" description="暂无标签" />
            </div>
          </el-card>
          <el-card class="popular-tags" v-if="popularTags.length > 0">
            <template #header>
              <span class="card-title">
                <el-icon><Star /></el-icon>
                热门标签
              </span>
            </template>
            <div class="popular-tag-list">
              <el-tag
                v-for="tag in popularTags"
                :key="tag.id"
                type="warning"
                size="large"
                class="popular-tag-item"
                @click="handleTagClick(tag)"
              >
                {{ tag.name }}
                <span class="tag-count">({{ tag.count || 0 }})</span>
              </el-tag>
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
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { Collection, Star } from '@element-plus/icons-vue'
import request from '@/utils/request'

const router = useRouter()
const tagList = ref<any[]>([])
const loading = ref(false)
const siteName = ref('RskyCMS')
const moduleUninstalled = ref(false)

const popularTags = computed(() => {
  return tagList.value
    .filter(tag => tag.count && tag.count > 0)
    .sort((a, b) => (b.count || 0) - (a.count || 0))
    .slice(0, 10)
})

const getTagType = (id: number) => {
  // '' 表示 Element Plus 的默认标签样式，这里断言为合法 type 以通过类型检查（运行时行为不变）
  const types = ['', 'success', 'info', 'warning', 'danger'] as const
  return types[id % types.length] as 'primary' | 'success' | 'info' | 'warning' | 'danger'
}

const getTagSize = (count: number) => {
  if (!count) return 'small'
  if (count > 100) return 'large'
  if (count > 50) return 'default'
  return 'small'
}

const handleTagClick = (tag: any) => {
  if (tag.slug) {
    router.push(`/content?tag=${tag.slug}`)
  } else {
    router.push(`/content?tag_id=${tag.id}`)
  }
}

const loadData = async () => {
  loading.value = true
  moduleUninstalled.value = false
  try {
    const res = await request.get('/tag/all')
    tagList.value = res.data || []
  } catch (error: any) {
    if (error?.response?.status === 403) {
      moduleUninstalled.value = true
    }
    tagList.value = []
  }
  loading.value = false
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.tag-list-page {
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

.tag-header {
  text-align: center;
  margin-bottom: 30px;
}

.tag-header h2 {
  font-size: 28px;
  font-weight: 700;
  color: #303133;
  margin-bottom: 10px;
}

.tag-desc {
  font-size: 16px;
  color: #909399;
  margin: 0;
}

.tag-card {
  margin-bottom: 20px;
}

.popular-tags {
  margin-bottom: 30px;
}

.card-title {
  font-weight: 600;
  font-size: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.tag-cloud {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  padding: 10px 0;
}

.tag-item {
  cursor: pointer;
  transition: all 0.3s ease;
  margin: 4px;
}

.tag-item:hover {
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.tag-count {
  margin-left: 4px;
  font-size: 12px;
  opacity: 0.8;
}

.popular-tag-list {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  padding: 10px 0;
}

.popular-tag-item {
  cursor: pointer;
  transition: all 0.3s ease;
  padding: 8px 16px;
  font-size: 14px;
}

.popular-tag-item:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(230, 162, 60, 0.3);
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
