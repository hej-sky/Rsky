<template>
  <div class="content-list-page">
    <div class="page-header">
      <h1>📄 内容列表</h1>
      <div class="user-status">
        <span v-if="userStore.isLoggedIn" class="logged-in">
          👤 {{ userStore.userInfo?.nickname || userStore.userInfo?.username }}
          <el-tag v-if="userStore.membershipInfo?.is_vip" size="small" type="warning">
            {{ userStore.membershipInfo.vip_status_text }}
          </el-tag>
        </span>
        <span v-else class="guest">👤 游客模式</span>
      </div>
    </div>

    <div class="filter-bar">
      <el-input
        v-model="searchKeyword"
        placeholder="搜索内容..."
        clearable
        prefix-icon="Search"
        style="width: 300px"
        @clear="loadContentList"
        @keyup.enter="loadContentList"
      />
      <el-button type="primary" @click="loadContentList">搜索</el-button>
    </div>

    <div class="content-grid">
      <div v-for="item in contentList" :key="item.id" class="content-card" :class="{ 'no-access': !item.access_info?.allowed }">
        <div class="content-header">
          <h3>
            <router-link :to="`/module/content/content-detail/${item.id}`" class="title-link">
              {{ item.title }}
            </router-link>
          </h3>
          <div class="access-badge">
            <el-tag v-if="item.access_info?.allowed" type="success" size="small" effect="dark">
              ✓ 可访问
            </el-tag>
            <el-tag v-else-if="item.access_info?.preview?.allowed" type="warning" size="small" effect="plain">
              ⚠ 可预览
            </el-tag>
            <el-tag v-else type="danger" size="small" effect="dark">
              🔒 需要权限
            </el-tag>
          </div>
        </div>

        <p class="content-desc">
          {{ getDisplayContent(item) }}
        </p>

        <div class="content-meta">
          <span>📅 {{ formatTime(item.created_at || item.inputtime) }}</span>
          <span v-if="item.category">🏷️ {{ item.category.name }}</span>
          <span v-if="item.author">👤 {{ item.author }}</span>
        </div>

        <div class="content-footer">
          <router-link :to="`/module/content/content-detail/${item.id}`" class="detail-link">
            {{ item.access_info?.allowed ? '查看详情 →' : '查看预览 →' }}
          </router-link>
        </div>

        <div v-if="!item.access_info?.allowed && item.access_info?.preview?.allowed" class="preview-notice">
          <el-alert
            :title="`🔓 预览模式（${item.access_info.preview.length}字符）- 登录后可查看完整内容`"
            type="warning"
            :closable="false"
            show-icon
          />
        </div>
        <div v-else-if="!item.access_info?.allowed" class="no-access-notice">
          <el-alert
            :title="`🔒 需要${item.access_info?.reason || '会员'}权限才能查看完整内容`"
            type="error"
            :closable="false"
            show-icon
          />
        </div>
      </div>
    </div>

    <div v-if="loading" class="loading">
      <el-icon class="is-loading"><Loading /></el-icon>
      <p>加载中...</p>
    </div>

    <div v-if="!loading && contentList.length === 0" class="empty">
      <el-empty description="暂无内容" />
    </div>

    <div v-if="total > limit" class="pagination">
      <el-pagination
        v-model:current-page="page"
        v-model:page-size="limit"
        :total="total"
        :page-sizes="[10, 20, 50]"
        layout="total, sizes, prev, pager, next, jumper"
        @current-change="loadContentList"
        @size-change="loadContentList"
        background
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Loading } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { useUserStore } from '@/stores/user'
import type { ContentItem } from '@/types/access'
import { getContentDisplayText } from '@/utils/access'

const userStore = useUserStore()

const contentList = ref<ContentItem[]>([])
const loading = ref(false)
const searchKeyword = ref('')
const page = ref(1)
const limit = ref(10)
const total = ref(0)

/**
 * 加载内容列表（带权限过滤）
 */
const loadContentList = async () => {
  loading.value = true
  try {
    const res = await request.get('/content/list-with-access', {
      params: {
        page: page.value,
        limit: limit.value,
        keyword: searchKeyword.value
      }
    })
    contentList.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error('加载内容列表失败:', error)
  } finally {
    loading.value = false
  }
}

/**
 * 获取内容显示文本
 */
const getDisplayContent = (item: ContentItem): string => {
  const text = getContentDisplayText(item, 150)
  // 去除HTML标签
  return text.replace(/<[^>]*>/g, '')
}

/**
 * 格式化时间
 */
const formatTime = (time: string | number): string => {
  if (!time) return '-'
  const date = new Date(typeof time === 'string' ? time : time * 1000)
  return date.toLocaleDateString('zh-CN')
}

onMounted(() => {
  loadContentList()
})
</script>

<style scoped>
.content-list-page {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.page-header h1 {
  color: #2c3e50;
  margin: 0;
}

.user-status {
  font-size: 14px;
}

.logged-in {
  display: flex;
  align-items: center;
  gap: 10px;
}

.guest {
  color: #909399;
}

.filter-bar {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  padding: 16px;
  background: #f8f9fb;
  border-radius: 8px;
}

.content-grid {
  display: grid;
  gap: 20px;
}

.content-card {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.content-card.no-access {
  opacity: 0.8;
}

.content-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 10px;
}

.content-header h3 {
  margin: 0;
  color: #2c3e50;
}

.title-link {
  color: inherit;
  text-decoration: none;
}

.title-link:hover {
  color: #409eff;
}

.access-badge {
  margin-left: 10px;
}

.content-desc {
  color: #7f8c8d;
  margin: 10px 0;
  line-height: 1.6;
}

.content-meta {
  display: flex;
  gap: 20px;
  color: #95a5a6;
  font-size: 14px;
  margin-top: 15px;
}

.content-footer {
  margin-top: 15px;
}

.detail-link {
  display: inline-block;
  color: #409eff;
  text-decoration: none;
}

.detail-link:hover {
  text-decoration: underline;
}

.preview-notice,
.no-access-notice {
  margin-top: 15px;
}

.loading,
.empty {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
  color: #909399;
}

.loading {
  flex-direction: column;
  gap: 10px;
}

.pagination {
  display: flex;
  justify-content: center;
  margin-top: 30px;
}
</style>
