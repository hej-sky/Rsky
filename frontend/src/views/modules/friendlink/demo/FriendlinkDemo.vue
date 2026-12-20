<!--
  友情链接模块 Demo - 演示如何调用友链插件的所有 API

  包含以下演示场景：
  1. 获取所有友链（无分页）
  2. 获取友链详情
  3. 获取分类列表
  4. 按分类获取友链
  5. 工具方法：按分类自动分组
  6. 综合渲染：分类 + 友链卡片
-->
<template>
  <AppLayout>
  <div class="friendlink-demo">
    <h2>🔗 友情链接模块 Demo</h2>
    <p class="desc">展示如何调用友情链接插件的各种 API，代码可直接复用</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：所有友链 -->
      <el-tab-pane label="① 全部友链" name="all">
        <p class="api-info">GET /friendlink/all</p>
        <el-button type="primary" @click="loadAll" :loading="loading1">获取所有友链</el-button>
        <el-button @click="clearData('1')">清空</el-button>
        <pre class="code">{{ codeAll }}</pre>
        <div v-if="allLinks.length" class="result">
          <h4>共 {{ allLinks.length }} 条友链</h4>
          <div class="link-grid">
            <a
              v-for="link in allLinks"
              :key="link.id"
              :href="link.url"
              target="_blank"
              rel="noopener"
              class="link-card"
            >
              <div class="link-logo">
                <img v-if="link.logo" :src="link.logo" :alt="link.name" @error="onImgError($event)" />
                <el-icon v-else><Link /></el-icon>
              </div>
              <div class="link-info">
                <h4>{{ link.name }}</h4>
                <p v-if="link.description">{{ link.description }}</p>
                <el-tag v-if="link.category" size="small">{{ link.category.name }}</el-tag>
              </div>
            </a>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景2：详情 -->
      <el-tab-pane label="② 友链详情" name="detail">
        <p class="api-info">GET /friendlink/detail/{id}</p>
        <el-input-number v-model="detailId" :min="1" style="width: 160px" />
        <el-button type="primary" @click="loadDetail" :loading="loading2">获取详情</el-button>
        <pre class="code">{{ codeDetail }}</pre>
        <div v-if="detailData" class="result">
          <el-descriptions :column="2" border size="small">
            <el-descriptions-item label="ID">{{ detailData.id }}</el-descriptions-item>
            <el-descriptions-item label="名称">{{ detailData.name }}</el-descriptions-item>
            <el-descriptions-item label="链接" :span="2">
              <a :href="detailData.url" target="_blank">{{ detailData.url }}</a>
            </el-descriptions-item>
            <el-descriptions-item label="分类" v-if="detailData.category">
              <el-tag>{{ detailData.category.name }}</el-tag>
            </el-descriptions-item>
            <el-descriptions-item label="排序">{{ detailData.sort }}</el-descriptions-item>
            <el-descriptions-item label="LOGO" :span="2">
              <img v-if="detailData.logo" :src="detailData.logo" style="max-height: 60px" />
              <span v-else class="text-muted">无</span>
            </el-descriptions-item>
            <el-descriptions-item label="描述" :span="2">{{ detailData.description || '-' }}</el-descriptions-item>
          </el-descriptions>
        </div>
      </el-tab-pane>

      <!-- 场景3：分类 -->
      <el-tab-pane label="③ 友链分类" name="category">
        <p class="api-info">GET /friendlink/category/all</p>
        <el-button type="primary" @click="loadCategories" :loading="loading3">获取分类</el-button>
        <el-button type="success" @click="loadLinksByCategoryId" :loading="loading3">按第一个分类查询友链</el-button>
        <pre class="code">{{ codeCategory }}</pre>
        <div v-if="categories.length" class="result">
          <h4>分类列表（{{ categories.length }} 个）</h4>
          <el-table :data="categories" stripe size="small" border>
            <el-table-column prop="id" label="ID" width="60" />
            <el-table-column prop="name" label="名称" />
            <el-table-column prop="description" label="描述" show-overflow-tooltip />
            <el-table-column prop="sort" label="排序" width="80" />
          </el-table>
        </div>
        <div v-if="categoryLinks.length" class="result" style="margin-top: 16px">
          <h4>分类 {{ selectedCategoryId }} 下的友链（{{ categoryLinks.length }} 条）</h4>
          <el-table :data="categoryLinks" stripe size="small" border>
            <el-table-column prop="id" label="ID" width="60" />
            <el-table-column prop="name" label="名称" />
            <el-table-column prop="url" label="链接" show-overflow-tooltip>
              <template #default="{ row }">
                <a :href="row.url" target="_blank">{{ row.url }}</a>
              </template>
            </el-table-column>
          </el-table>
        </div>
      </el-tab-pane>

      <!-- 场景4：按分类分组渲染 -->
      <el-tab-pane label="④ 分组渲染" name="grouped">
        <p class="desc">自动按分类分组渲染，适合"合作伙伴"页面</p>
        <el-button type="primary" @click="loadGrouped" :loading="loading4">加载并分组</el-button>
        <pre class="code">{{ codeGrouped }}</pre>
        <div v-if="groupedData.length" class="result">
          <div v-for="group in groupedData" :key="group.category?.id || 'ungrouped'" class="group-block">
            <h3 class="group-title">
              {{ group.category?.name || '未分类' }}
              <span class="group-count">({{ group.links.length }})</span>
            </h3>
            <div class="link-grid">
              <a
                v-for="link in group.links"
                :key="link.id"
                :href="link.url"
                target="_blank"
                rel="noopener"
                class="link-card"
              >
                <div class="link-logo">
                  <img v-if="link.logo" :src="link.logo" :alt="link.name" @error="onImgError($event)" />
                  <el-icon v-else><Link /></el-icon>
                </div>
                <div class="link-info">
                  <h4>{{ link.name }}</h4>
                  <p v-if="link.description">{{ link.description }}</p>
                </div>
              </a>
            </div>
          </div>
        </div>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 友情链接 Demo 主组件
 *
 * 演示友链模块所有 API 调用方式。
 * 重点演示：按分类自动分组渲染（业务中常用）。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import { Link } from '@element-plus/icons-vue'
import {
  getAllFriendlinks,
  getFriendlinkDetail,
  getFriendlinkCategories,
  getFriendlinkByCategory,
  groupFriendlinksByCategory,
} from './api'
import type { Friendlink, FriendlinkCategory, GroupedFriendlinks } from './types'

const activeTab = ref('all')

/* ---------- 场景1：所有友链 ---------- */
const allLinks = ref<Friendlink[]>([])
const loading1 = ref(false)

const loadAll = async () => {
  loading1.value = true
  try {
    const res = await getAllFriendlinks()
    allLinks.value = res.data
    ElMessage.success(`获取成功，共 ${res.data.length} 条`)
  } catch (e) {
    allLinks.value = []
  } finally {
    loading1.value = false
  }
}

/* ---------- 场景2：详情 ---------- */
const detailId = ref(1)
const detailData = ref<Friendlink | null>(null)
const loading2 = ref(false)

const loadDetail = async () => {
  loading2.value = true
  try {
    const res = await getFriendlinkDetail(detailId.value)
    detailData.value = res.data
  } catch (e) {
    detailData.value = null
  } finally {
    loading2.value = false
  }
}

/* ---------- 场景3：分类 ---------- */
const categories = ref<FriendlinkCategory[]>([])
const categoryLinks = ref<Friendlink[]>([])
const selectedCategoryId = ref<number>(0)
const loading3 = ref(false)

const loadCategories = async () => {
  loading3.value = true
  try {
    const res = await getFriendlinkCategories()
    categories.value = res.data
  } catch (e) {
    categories.value = []
  } finally {
    loading3.value = false
  }
}

const loadLinksByCategoryId = async () => {
  if (!categories.value.length) {
    await loadCategories()
  }
  if (!categories.value.length) {
    ElMessage.warning('请先获取分类')
    return
  }
  selectedCategoryId.value = categories.value[0].id
  loading3.value = true
  try {
    const res = await getFriendlinkByCategory(selectedCategoryId.value)
    categoryLinks.value = res.data
  } catch (e) {
    categoryLinks.value = []
  } finally {
    loading3.value = false
  }
}

/* ---------- 场景4：分组渲染 ---------- */
const groupedData = ref<GroupedFriendlinks[]>([])
const loading4 = ref(false)

const loadGrouped = async () => {
  loading4.value = true
  try {
    // 并行请求友链和分类
    const [linksRes, catsRes] = await Promise.all([
      getAllFriendlinks(),
      getFriendlinkCategories(),
    ])
    // 使用工具方法分组
    groupedData.value = groupFriendlinksByCategory(linksRes.data, catsRes.data)
  } catch (e) {
    groupedData.value = []
  } finally {
    loading4.value = false
  }
}

/* ---------- 通用 ---------- */
const clearData = (key: string) => {
  if (key === '1') allLinks.value = []
}

const onImgError = (e: Event) => {
  // 图片加载失败时隐藏，避免破图
  const img = e.target as HTMLImageElement
  img.style.display = 'none'
}

/* ---------- 代码片段 ---------- */
const codeAll = `// 1. 获取所有友链
import { getAllFriendlinks } from '@/views/modules/friendlink/demo/api'

const links = ref<Friendlink[]>([])
const load = async () => {
  const res = await getAllFriendlinks()
  links.value = res.data
}`

const codeDetail = `// 2. 获取友链详情
import { getFriendlinkDetail } from '@/views/modules/friendlink/demo/api'

const res = await getFriendlinkDetail(1)
console.log(res.data)`

const codeCategory = `// 3. 获取分类 + 按分类查询
import {
  getFriendlinkCategories,
  getFriendlinkByCategory,
} from '@/views/modules/friendlink/demo/api'

// 3.1 获取所有分类
const cats = await getFriendlinkCategories()

// 3.2 按分类ID获取该分类下的友链
const links = await getFriendlinkByCategory(cats.data[0].id)`

const codeGrouped = `// 4. 一次性按分类分组（推荐用于"合作伙伴"页）
import {
  getAllFriendlinks,
  getFriendlinkCategories,
  groupFriendlinksByCategory,
} from '@/views/modules/friendlink/demo/api'

// 并行请求
const [linksRes, catsRes] = await Promise.all([
  getAllFriendlinks(),
  getFriendlinkCategories(),
])

// 自动按分类分组
const groups = groupFriendlinksByCategory(linksRes.data, catsRes.data)
// groups = [
//   { category: { id: 1, name: '合作伙伴' }, links: [...] },
//   { category: { id: 2, name: '客户案例' }, links: [...] },
//   { category: null, links: [...] },  // 未分类
// ]`
</script>

<style scoped>
.friendlink-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.friendlink-demo h2 {
  margin: 0 0 8px;
  color: #2c3e50;
}
.desc {
  color: #909399;
  margin-bottom: 16px;
}
.api-info {
  background: #ecf5ff;
  color: #409eff;
  padding: 8px 12px;
  border-left: 3px solid #409eff;
  font-family: 'Consolas', monospace;
  font-size: 13px;
  margin-bottom: 12px;
}
.code {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 14px;
  border-radius: 6px;
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.6;
  overflow-x: auto;
  margin: 12px 0;
}
.result {
  margin-top: 16px;
  padding: 12px;
  background: #f8f9fb;
  border-radius: 6px;
}
.result h4 {
  margin: 0 0 12px;
  font-size: 14px;
  color: #303133;
}
.link-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 12px;
}
.link-card {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: #fff;
  border: 1px solid #ebeef5;
  border-radius: 6px;
  text-decoration: none;
  color: inherit;
  transition: all 0.2s;
}
.link-card:hover {
  border-color: #409eff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(64, 158, 255, 0.15);
}
.link-logo {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f7fa;
  border-radius: 6px;
  overflow: hidden;
  font-size: 24px;
  color: #909399;
}
.link-logo img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
.link-info {
  flex: 1;
  min-width: 0;
}
.link-info h4 {
  margin: 0 0 4px;
  font-size: 14px;
  color: #303133;
}
.link-info p {
  margin: 0 0 4px;
  font-size: 12px;
  color: #909399;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.group-block {
  margin-bottom: 24px;
}
.group-title {
  font-size: 16px;
  color: #303133;
  margin: 0 0 12px;
  padding-bottom: 8px;
  border-bottom: 2px solid #409eff;
}
.group-count {
  font-size: 12px;
  color: #909399;
  font-weight: normal;
  margin-left: 6px;
}
.text-muted {
  color: #c0c4cc;
  font-size: 12px;
}
</style>
