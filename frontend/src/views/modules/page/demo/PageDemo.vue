<!--
  单页模块 Demo - 演示如何调用单页插件的所有 API

  包含以下演示场景：
  1. 获取所有单页（用于导航/页脚）
  2. 单页列表
  3. 单页详情（ID 和 slug 两种方式）
  4. 完整业务：底部链接 + 单页详情路由
-->
<template>
  <AppLayout>
  <div class="page-demo">
    <h2>📃 单页模块 Demo</h2>
    <p class="desc">演示"关于我们"、"联系方式"等单页的调用方式</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：所有单页 -->
      <el-tab-pane label="① 所有单页" name="all">
        <p class="api-info">GET /page/all</p>
        <el-button type="primary" @click="loadAll" :loading="loading1">获取所有单页</el-button>
        <el-button @click="clearData('1')">清空</el-button>
        <pre class="code">{{ codeAll }}</pre>
        <div v-if="allPages.length" class="result">
          <h4>共 {{ allPages.length }} 个单页</h4>
          <div class="page-grid">
            <div
              v-for="page in allPages"
              :key="page.id"
              class="page-card"
              @click="viewPage(page)"
            >
              <h4>{{ page.title }}</h4>
              <p v-if="page.description" class="page-desc">{{ page.description }}</p>
              <div class="page-meta">
                <el-tag v-if="page.slug" size="small">slug: {{ page.slug }}</el-tag>
                <span class="page-click">👁 {{ page.click || 0 }}</span>
              </div>
            </div>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景2：单页列表 -->
      <el-tab-pane label="② 单页列表" name="list">
        <p class="api-info">GET /page/list</p>
        <p class="desc">与 /page/all 返回相同内容，可按需选择调用</p>
        <el-button type="primary" @click="loadList" :loading="loading2">获取列表</el-button>
        <pre class="code">{{ codeList }}</pre>
        <div v-if="pageList.length" class="result">
          <h4>列表数据（{{ pageList.length }} 条）</h4>
          <el-table :data="pageList" stripe size="small" border>
            <el-table-column prop="id" label="ID" width="60" />
            <el-table-column prop="title" label="标题" min-width="180" show-overflow-tooltip />
            <el-table-column prop="slug" label="slug" min-width="120" />
            <el-table-column prop="catid" label="栏目ID" width="80" />
            <el-table-column prop="click" label="浏览" width="70" />
            <el-table-column label="操作" width="100" fixed="right">
              <template #default="{ row }">
                <el-button type="primary" size="small" link @click="viewPage(row)">查看</el-button>
              </template>
            </el-table-column>
          </el-table>
        </div>
      </el-tab-pane>

      <!-- 场景3：单页详情 -->
      <el-tab-pane label="③ 单页详情" name="detail">
        <p class="api-info">GET /page/detail/{id|slug}</p>
        <el-radio-group v-model="detailType" style="margin-bottom: 8px">
          <el-radio-button value="id">按ID</el-radio-button>
          <el-radio-button value="slug">按slug</el-radio-button>
        </el-radio-group>
        <el-input v-model="detailInput" :placeholder="detailType === 'id' ? '输入ID' : '输入slug'" style="width: 240px" />
        <el-button type="primary" @click="loadDetail" :loading="loading3">获取详情</el-button>
        <pre class="code">{{ codeDetail }}</pre>
        <div v-if="detailData" class="result">
          <div class="page-detail">
            <h2 class="detail-title">{{ detailData.title }}</h2>
            <div class="detail-meta">
              <span v-if="detailData.keywords">🔖 {{ detailData.keywords }}</span>
              <span>👁 {{ detailData.click || 0 }} 次浏览</span>
              <span v-if="detailData.inputtime">📅 {{ formatTime(detailData.inputtime) }}</span>
            </div>
            <div class="detail-content" v-html="safeHtml(detailData.content)"></div>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景4：完整业务 -->
      <el-tab-pane label="④ 完整业务" name="complete">
        <p class="desc">单页常见用法：底部链接 + 详情页路由</p>
        <pre class="code">{{ codeComplete }}</pre>
        <el-card>
          <template #header>
            <span>底部链接示例</span>
          </template>
          <div class="footer-links">
            <a
              v-for="page in allPages"
              :key="page.id"
              :href="`/page/show/${page.slug || page.id}`"
              @click.prevent="viewPage(page)"
            >
              {{ page.title }}
            </a>
            <span v-if="!allPages.length" class="empty-tip">请先点击"获取所有单页"加载数据</span>
          </div>
        </el-card>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 单页 Demo 主组件
 *
 * 演示单页模块所有 API 调用方式。
 * 重点演示：单页导航 + 详情页路由的完整业务流。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import {
  getAllPages,
  getPageList,
  getPageDetail,
} from './api'
import type { Page } from './types'
import { sanitizeHtml } from '@/utils/sanitize'

// 安全加固(2026-12-19)：demo 页 v-html 渲染接口返回的富文本，需先净化防止 XSS
const safeHtml = (html?: string): string => sanitizeHtml(html || '')

const activeTab = ref('all')

/* ---------- 场景1：所有单页 ---------- */
const allPages = ref<Page[]>([])
const loading1 = ref(false)

const loadAll = async () => {
  loading1.value = true
  try {
    const res = await getAllPages()
    allPages.value = res.data
    ElMessage.success(`获取成功，共 ${res.data.length} 个单页`)
  } catch (e) {
    allPages.value = []
  } finally {
    loading1.value = false
  }
}

/* ---------- 场景2：列表 ---------- */
const pageList = ref<Page[]>([])
const loading2 = ref(false)

const loadList = async () => {
  loading2.value = true
  try {
    const res = await getPageList()
    pageList.value = res.data
  } catch (e) {
    pageList.value = []
  } finally {
    loading2.value = false
  }
}

/* ---------- 场景3：详情 ---------- */
const detailType = ref<'id' | 'slug'>('id')
const detailInput = ref('1')
const detailData = ref<Page | null>(null)
const loading3 = ref(false)

const loadDetail = async () => {
  if (!detailInput.value) {
    ElMessage.warning('请输入查询值')
    return
  }
  loading3.value = true
  try {
    const res = await getPageDetail(detailInput.value)
    detailData.value = res.data
  } catch (e) {
    detailData.value = null
  } finally {
    loading3.value = false
  }
}

const viewPage = (page: any) => {
  activeTab.value = 'detail'
  detailType.value = page.slug ? 'slug' : 'id'
  detailInput.value = String(page.slug || page.id)
  loadDetail()
}

/* ---------- 通用 ---------- */
const clearData = (key: string) => {
  if (key === '1') allPages.value = []
}

const formatTime = (ts?: number) => {
  if (!ts) return '-'
  return new Date(ts * 1000).toLocaleString('zh-CN')
}

/* ---------- 代码片段 ---------- */
const codeAll = `// 1. 获取所有单页（用于底部导航/站点地图）
import { getAllPages } from '@/views/modules/page/demo/api'

const pages = ref<Page[]>([])
const load = async () => {
  const res = await getAllPages()
  pages.value = res.data
}`

const codeList = `// 2. 获取单页列表
import { getPageList } from '@/views/modules/page/demo/api'

// 与 getAllPages 返回相同数据，可按需选择
const res = await getPageList()
console.log(res.data)`

const codeDetail = `// 3. 单页详情（同时支持ID和slug）
import { getPageDetail } from '@/views/modules/page/demo/api'

// 3.1 按数字ID查询
const r1 = await getPageDetail(1)

// 3.2 按slug查询（SEO友好）
const r2 = await getPageDetail('about-us')

// 3.3 在路由中调用
// 路由：/page/show/:id
const id = String(route.params.id)
const res = await getPageDetail(id)  // 后端自动判断`

const codeComplete = `<!-- 4. 完整业务：底部链接 + 详情页路由 -->
<template>
  <!-- 4.1 底部链接 -->
  <footer>
    <a v-for="p in pages" :key="p.id" :href="\`/page/show/\${p.slug || p.id}\`">
      {{ p.title }}
    </a>
  </footer>

  <!-- 4.2 详情页 -->
  <div v-if="page">
    <h1>{{ page.title }}</h1>
    <div v-html="safeHtml(page.content)"></div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { getAllPages, getPageDetail } from '@/views/modules/page/demo/api'

const pages = ref([])
const page = ref(null)
const route = useRoute()

const loadPage = async () => {
  const id = String(route.params.id)
  const res = await getPageDetail(id)
  page.value = res.data
}

const loadNav = async () => {
  const res = await getAllPages()
  pages.value = res.data
}

onMounted(() => {
  loadNav()
  loadPage()
})

watch(() => route.params.id, loadPage)
<\/script>`
</script>

<style scoped>
.page-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.page-demo h2 {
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
.page-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 12px;
}
.page-card {
  background: #fff;
  padding: 16px;
  border-radius: 6px;
  border: 1px solid #ebeef5;
  cursor: pointer;
  transition: all 0.2s;
}
.page-card:hover {
  border-color: #409eff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(64, 158, 255, 0.15);
}
.page-card h4 {
  margin: 0 0 8px;
  color: #303133;
}
.page-desc {
  margin: 0 0 8px;
  font-size: 13px;
  color: #909399;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}
.page-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  color: #909399;
}
.page-click {
  margin-left: auto;
}
.page-detail {
  background: #fff;
  padding: 24px;
  border-radius: 6px;
}
.detail-title {
  margin: 0 0 12px;
  color: #2c3e50;
  font-size: 24px;
}
.detail-meta {
  display: flex;
  gap: 16px;
  color: #909399;
  font-size: 13px;
  padding-bottom: 12px;
  border-bottom: 1px solid #ebeef5;
  margin-bottom: 20px;
}
.detail-content {
  line-height: 1.8;
  color: #303133;
}
.footer-links {
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
}
.footer-links a {
  color: #409eff;
  text-decoration: none;
  font-size: 14px;
}
.footer-links a:hover {
  text-decoration: underline;
}
.empty-tip {
  color: #c0c4cc;
  font-size: 13px;
}
</style>
