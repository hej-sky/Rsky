<template>
  <AppLayout>
    <div class="mock-page-list">
      <h2>📄 单页列表 (Mock Data)</h2>
      <p class="subtitle">自动生成路由: /module/page/page-list</p>
      
      <div class="page-grid">
        <div v-for="item in mockPages" :key="item.id" class="page-card">
          <div class="page-header">
            <h3>{{ item.title }}</h3>
            <span :class="['status', item.status]">{{ item.statusText }}</span>
          </div>
          <p class="page-slug">{{ item.slug }}</p>
          <p class="page-desc">{{ item.description }}</p>
          <div class="page-meta">
            <span>📅 {{ item.updatedAt }}</span>
            <span>👁️ {{ item.views }} 次浏览</span>
          </div>
          <router-link :to="`/module/page/page-detail/${item.slug || item.id}`" class="detail-link">
            查看详情 →
          </router-link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import AppLayout from '@/components/AppLayout.vue'

const mockPages = ref([
  {
    id: 1,
    title: '关于我们',
    slug: 'about',
    description: '公司介绍、发展历程、企业文化等信息',
    status: 'published',
    statusText: '已发布',
    views: 2345,
    updatedAt: '2024-01-15'
  },
  {
    id: 2,
    title: '联系方式',
    slug: 'contact',
    description: '公司地址、电话、邮箱、地图等联系信息',
    status: 'published',
    statusText: '已发布',
    views: 1890,
    updatedAt: '2024-01-14'
  },
  {
    id: 3,
    title: '隐私政策',
    slug: 'privacy',
    description: '用户隐私保护政策和数据使用说明',
    status: 'published',
    statusText: '已发布',
    views: 876,
    updatedAt: '2024-01-13'
  },
  {
    id: 4,
    title: '服务条款',
    slug: 'terms',
    description: '用户服务协议和使用条款',
    status: 'draft',
    statusText: '草稿',
    views: 456,
    updatedAt: '2024-01-12'
  }
])
</script>

<style scoped>
.mock-page-list {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

h1 {
  color: #2c3e50;
  margin-bottom: 10px;
}

.subtitle {
  color: #7f8c8d;
  margin-bottom: 30px;
}

.page-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.page-card {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.page-header h3 {
  margin: 0;
  color: #2c3e50;
}

.status {
  padding: 4px 12px;
  border-radius: 4px;
  font-size: 12px;
}

.status.published {
  background: #d4edda;
  color: #155724;
}

.status.draft {
  background: #fff3cd;
  color: #856404;
}

.page-slug {
  font-family: monospace;
  background: #ecf0f1;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  color: #3498db;
  display: inline-block;
  margin-bottom: 10px;
}

.page-desc {
  color: #7f8c8d;
  margin: 10px 0;
}

.page-meta {
  display: flex;
  gap: 20px;
  color: #95a5a6;
  font-size: 14px;
  margin-top: 15px;
}

.detail-link {
  display: inline-block;
  margin-top: 10px;
  color: #3498db;
  text-decoration: none;
}

.detail-link:hover {
  text-decoration: underline;
}
</style>
