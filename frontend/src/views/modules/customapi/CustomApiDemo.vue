<template>
  <AppLayout>
  <div class="custom-api-demo">
    <div class="demo-header">
      <h2>万能API接口插件 - Vue Demo</h2>
      <p class="demo-desc">展示如何在前端项目中调用自定义API插件获取数据</p>
    </div>

    <el-tabs v-model="activeTab">
      <el-tab-pane label="数据展示" name="showcase">
        <div class="showcase-section">
          <div class="section-header">
            <h3>1. 最新内容列表</h3>
            <div class="section-actions">
              <el-select v-model="statusFilter" size="small" style="width: 120px">
                <el-option label="已发布" :value="1" />
                <el-option label="草稿" :value="0" />
              </el-select>
              <el-button
                type="primary"
                size="small"
                @click="fetchLatest"
                :loading="loading1"
              >
                获取数据
              </el-button>
            </div>
          </div>
          <div v-if="latestData" class="data-table">
            <el-table :data="latestData" stripe size="small">
              <el-table-column prop="id" label="ID" width="60" />
              <el-table-column prop="title" label="标题" min-width="200" show-overflow-tooltip />
              <el-table-column prop="inputtime" label="时间" width="160">
                <template #default="{ row }">{{ formatDate(row.inputtime) }}</template>
              </el-table-column>
            </el-table>
          </div>
          <el-empty v-else description="点击上方按钮获取数据" :image-size="60" />
        </div>

        <el-divider />

        <div class="showcase-section">
          <div class="section-header">
            <h3>2. 分类内容（JOIN查询）</h3>
            <div class="section-actions">
              <el-input-number
                v-model="categoryId"
                :min="1"
                size="small"
                style="width: 100px"
              />
              <el-button
                type="primary"
                size="small"
                @click="fetchByCategory"
                :loading="loading2"
              >
                查询
              </el-button>
            </div>
          </div>
          <div v-if="categoryData" class="data-table">
            <el-table :data="categoryData" stripe size="small">
              <el-table-column prop="id" label="ID" width="60" />
              <el-table-column prop="title" label="标题" min-width="160" show-overflow-tooltip />
              <el-table-column prop="category_name" label="分类" width="100" />
              <el-table-column prop="inputtime" label="时间" width="160">
                <template #default="{ row }">{{ formatDate(row.inputtime) }}</template>
              </el-table-column>
            </el-table>
          </div>
          <el-empty v-else description="输入分类ID查询" :image-size="60" />
        </div>

        <el-divider />

        <div class="showcase-section">
          <div class="section-header">
            <h3>3. 关键词搜索</h3>
            <div class="section-actions">
              <el-input
                v-model="searchWord"
                placeholder="输入关键词"
                size="small"
                style="width: 160px"
                clearable
                @keyup.enter="fetchSearch"
              />
              <el-button
                type="primary"
                size="small"
                @click="fetchSearch"
                :loading="loading3"
              >
                搜索
              </el-button>
            </div>
          </div>
          <div v-if="searchData" class="data-table">
            <el-table :data="searchData" stripe size="small">
              <el-table-column prop="id" label="ID" width="60" />
              <el-table-column prop="title" label="标题" min-width="200" show-overflow-tooltip />
              <el-table-column prop="inputtime" label="时间" width="160">
                <template #default="{ row }">{{ formatDate(row.inputtime) }}</template>
              </el-table-column>
            </el-table>
          </div>
          <el-empty v-else description="输入关键词搜索" :image-size="60" />
        </div>
      </el-tab-pane>

      <el-tab-pane label="源码展示" name="source">
        <div class="source-section">
          <h3>基础用法</h3>
          <pre class="code-block"><code>{{ basicCode }}</code></pre>

          <h3>带错误处理</h3>
          <pre class="code-block"><code>{{ errorHandlingCode }}</code></pre>

          <h3>完整组件示例</h3>
          <pre class="code-block"><code>{{ fullComponentCode }}</code></pre>
        </div>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue'
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import { getCustomApiData } from '@/api/customapi'

const activeTab = ref('showcase')

const statusFilter = ref(1)
const loading1 = ref(false)
const latestData = ref<Record<string, any>[]>([])

const categoryId = ref(1)
const loading2 = ref(false)
const categoryData = ref<Record<string, any>[]>([])

const searchWord = ref('')
const loading3 = ref(false)
const searchData = ref<Record<string, any>[]>([])

const formatDate = (ts: number | string): string => {
  if (!ts) return '-'
  const date = new Date(typeof ts === 'string' ? ts : ts * 1000)
  return date.toLocaleString('zh-CN')
}

const fetchLatest = async () => {
  loading1.value = true
  try {
    const res = await getCustomApiData('latest-content', { status: statusFilter.value })
    latestData.value = res.data.list
    ElMessage.success(`获取成功，共 ${res.data.total} 条`)
  } catch (error: any) {
    ElMessage.error(error?.message || '请求失败')
  } finally {
    loading1.value = false
  }
}

const fetchByCategory = async () => {
  loading2.value = true
  try {
    const res = await getCustomApiData('category-content', { catid: categoryId.value })
    categoryData.value = res.data.list
    ElMessage.success(`获取成功，共 ${res.data.total} 条`)
  } catch (error: any) {
    ElMessage.error(error?.message || '请求失败')
  } finally {
    loading2.value = false
  }
}

const fetchSearch = async () => {
  if (!searchWord.value) {
    ElMessage.warning('请输入搜索关键词')
    return
  }
  loading3.value = true
  try {
    const res = await getCustomApiData('search-content', { keyword: `%${searchWord.value}%` })
    searchData.value = res.data.list
    ElMessage.success(`搜索成功，共 ${res.data.total} 条结果`)
  } catch (error: any) {
    ElMessage.error(error?.message || '请求失败')
  } finally {
    loading3.value = false
  }
}

const basicCode = `<template>
  <ul>
    <li v-for="item in articles" :key="item.id">
      {{ item.title }}
    </li>
  </ul>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getCustomApiData } from '@/api/customapi'

const articles = ref([])

const loadData = async () => {
  const res = await getCustomApiData('latest-content', { status: 1 })
  articles.value = res.data.list
}

onMounted(() => loadData())
<\/script>`

const errorHandlingCode = `<template>
  <div>
    <div v-if="error" class="error">{{ error }}</div>
    <el-empty v-if="!loading && articles.length === 0" description="暂无数据" />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getCustomApiData } from '@/api/customapi'

const articles = ref([])
const loading = ref(false)
const error = ref('')

const loadData = async () => {
  loading.value = true
  error.value = ''
  try {
    const res = await getCustomApiData('latest-content', { status: 1 })
    articles.value = res.data.list
  } catch (err: any) {
    error.value = err?.message || '请求失败'
    ElMessage.error(error.value)
  } finally {
    loading.value = false
  }
}

onMounted(() => loadData())
<\/script>`

const fullComponentCode = `<template>
  <div class="article-list">
    <div class="filter-bar">
      <el-select v-model="status" @change="loadData">
        <el-option label="已发布" :value="1" />
        <el-option label="草稿" :value="0" />
      </el-select>
    </div>

    <el-table :data="list" v-loading="loading">
      <el-table-column prop="id" label="ID" width="60" />
      <el-table-column prop="title" label="标题" />
      <el-table-column prop="inputtime" label="时间" width="160">
        <template #default="{ row }">
          {{ formatTime(row.inputtime) }}
        </template>
      </el-table-column>
    </el-table>

    <div v-if="!loading && list.length === 0" class="empty">
      暂无数据
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { ElMessage } from 'element-plus'
import { getCustomApiData } from '@/api/customapi'
import type { CustomApiResponse } from '@/api/customapi'

const status = ref(1)
const list = ref<Record<string, any>[]>([])
const loading = ref(false)

const loadData = async () => {
  loading.value = true
  try {
    const res = await getCustomApiData('latest-content', {
      status: status.value
    })
    list.value = res.data.list

    if (res.data.truncated) {
      ElMessage.warning(\`数据被截断，最多显示 \${res.data.max_rows} 条\`)
    }
  } catch (err: any) {
    ElMessage.error(err?.message || '加载失败')
  } finally {
    loading.value = false
  }
}

const formatTime = (ts: number) => {
  return new Date(ts * 1000).toLocaleString('zh-CN')
}

watch(status, loadData)
onMounted(() => loadData())
<\/script>`
</script>

<style scoped>
.custom-api-demo {
  max-width: 960px;
  margin: 0 auto;
  padding: 20px;
}

.demo-header {
  margin-bottom: 24px;
}

.demo-header h2 {
  margin: 0 0 8px;
  color: #2c3e50;
}

.demo-desc {
  margin: 0;
  color: #909399;
  font-size: 14px;
}

.showcase-section h3 {
  margin: 0;
  font-size: 15px;
  color: #303133;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.section-actions {
  display: flex;
  gap: 8px;
  align-items: center;
}

.data-table {
  margin-bottom: 16px;
}

.source-section h3 {
  margin: 24px 0 12px;
  font-size: 15px;
  color: #303133;
}

.source-section h3:first-child {
  margin-top: 0;
}

.code-block {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 16px;
  border-radius: 8px;
  overflow-x: auto;
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.6;
  margin: 0;
}

.code-block code {
  font-family: inherit;
  color: inherit;
}
</style>
