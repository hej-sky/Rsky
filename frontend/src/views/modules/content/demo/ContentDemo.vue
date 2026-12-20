<!--
  内容模块 Demo - 演示如何调用内容插件的所有 API

  包含以下演示场景：
  1. 内容列表（分页 + 关键词 + 栏目筛选）
  2. 内容详情（ID 和 slug 两种方式）
  3. 带访问权限检查的列表
  4. 栏目列表 + 栏目树
  5. API 输出规则（按规则获取数据）
  6. 综合业务：列表 → 详情 → 权限
-->
<template>
  <AppLayout>
  <div class="content-demo">
    <h2>📄 内容模块 Demo</h2>
    <p class="desc">内容模块是核心插件，演示列表、详情、权限、API输出规则等所有调用方式</p>

    <el-tabs v-model="activeTab" type="border-card" class="demo-tabs">
      <!-- 场景1：内容列表 -->
      <el-tab-pane label="① 内容列表" name="list">
        <div class="section">
          <p class="api-info">GET /content/list?page=&limit=&catid=&keyword=&flag=</p>

          <div class="filter-row">
            <el-input v-model="listKeyword" placeholder="搜索关键词" clearable style="width: 200px" @keyup.enter="loadList" />
            <el-input-number v-model="listCatid" :min="0" placeholder="栏目ID" style="width: 140px" />
            <el-input v-model="listFlag" placeholder="标志位(例:h,r)" clearable style="width: 160px" />
            <el-button type="primary" @click="loadList" :loading="loading1">查询</el-button>
            <el-button @click="loadListWithAccess" :loading="loading1b">查询带权限</el-button>
          </div>

          <pre class="code">{{ codeList }}</pre>

          <div v-if="contentList.length" class="result">
            <h4>结果（{{ contentList.length }} / {{ totalCount }} 条）</h4>
            <el-table :data="contentList" stripe size="small" border>
              <el-table-column prop="id" label="ID" width="60" />
              <el-table-column prop="title" label="标题" min-width="200" show-overflow-tooltip />
              <el-table-column label="栏目" width="120">
                <template #default="{ row }">
                  <el-tag v-if="row.category" size="small">{{ row.category.name }}</el-tag>
                  <span v-else>{{ row.catid }}</span>
                </template>
              </el-table-column>
              <el-table-column label="权限" width="100">
                <template #default="{ row }">
                  <el-tag v-if="!row.access_info" type="info" size="small">公开</el-tag>
                  <el-tag v-else-if="row.access_info.allowed" type="success" size="small">可访问</el-tag>
                  <el-tag v-else-if="row.access_info.preview.allowed" type="warning" size="small">可预览</el-tag>
                  <el-tag v-else type="danger" size="small">需权限</el-tag>
                </template>
              </el-table-column>
              <el-table-column prop="click" label="浏览" width="70" />
              <el-table-column label="时间" width="160">
                <template #default="{ row }">{{ formatTime(row.inputtime) }}</template>
              </el-table-column>
            </el-table>
            <el-pagination
              v-model:current-page="page"
              v-model:page-size="limit"
              :total="totalCount"
              :page-sizes="[10, 20, 50]"
              layout="total, sizes, prev, pager, next"
              @current-change="loadList"
              @size-change="loadList"
              background
              style="margin-top: 12px"
            />
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景2：内容详情 -->
      <el-tab-pane label="② 内容详情" name="detail">
        <div class="section">
          <p class="api-info">GET /content/detail/{id|slug}</p>
          <el-input v-model="detailId" placeholder="输入ID或slug" style="width: 240px" />
          <el-button type="primary" @click="loadDetail" :loading="loading2">获取详情</el-button>
          <el-button @click="checkAccess" :loading="loading2b">检查访问权限</el-button>
          <pre class="code">{{ codeDetail }}</pre>
          <div v-if="contentDetail" class="result">
            <h4>{{ contentDetail.title }}</h4>
            <el-descriptions :column="2" border size="small">
              <el-descriptions-item label="ID">{{ contentDetail.id }}</el-descriptions-item>
              <el-descriptions-item label="slug">{{ contentDetail.slug || '-' }}</el-descriptions-item>
              <el-descriptions-item label="栏目" v-if="contentDetail.category">
                <el-tag>{{ contentDetail.category.name }}</el-tag>
              </el-descriptions-item>
              <el-descriptions-item label="作者">{{ contentDetail.author || '-' }}</el-descriptions-item>
              <el-descriptions-item label="浏览量">{{ contentDetail.click || 0 }}</el-descriptions-item>
              <el-descriptions-item label="发布时间">{{ formatTime(contentDetail.inputtime) }}</el-descriptions-item>
              <el-descriptions-item label="标志位" v-if="contentDetail.flag">
                <el-tag v-for="f in contentDetail.flag.split(',')" :key="f" size="small" style="margin-right: 4px">{{ f }}</el-tag>
              </el-descriptions-item>
              <el-descriptions-item label="标签" v-if="contentDetail.tags">
                <el-tag v-for="t in contentDetail.tags.split(',')" :key="t" size="small" type="info" style="margin-right: 4px">{{ t }}</el-tag>
              </el-descriptions-item>
            </el-descriptions>
            <div v-if="accessResult" class="access-result">
              <el-alert :title="`访问结果：${accessResult.reason}`" :type="accessResult.allowed ? 'success' : 'error'" :closable="false" show-icon />
            </div>
            <div class="content-body" v-html="safeHtml(contentDetail.content)" style="margin-top: 12px"></div>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景3：栏目 -->
      <el-tab-pane label="③ 栏目管理" name="category">
        <div class="section">
          <p class="api-info">GET /content/category/all  +  /content/category/tree</p>
          <el-button type="primary" @click="loadCategories" :loading="loading3">获取所有栏目</el-button>
          <el-button @click="loadCategoryTree" :loading="loading3">获取栏目树</el-button>
          <pre class="code">{{ codeCategory }}</pre>
          <div v-if="categories.length" class="result">
            <h4>扁平列表：</h4>
            <el-table :data="categories" stripe size="small" border>
              <el-table-column prop="id" label="ID" width="60" />
              <el-table-column prop="name" label="名称" />
              <el-table-column prop="parent_id" label="父级ID" width="100" />
              <el-table-column prop="listorder" label="排序" width="80" />
            </el-table>
          </div>
          <div v-if="categoryTree.length" class="result" style="margin-top: 16px">
            <h4>树形结构（递归渲染）：</h4>
            <el-tree :data="categoryTree" :props="{ label: 'name', children: 'children' }" default-expand-all />
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景4：API 输出规则 -->
      <el-tab-pane label="④ API输出规则" name="rule">
        <div class="section">
          <p class="api-info">GET /api/content/output/{ruleKey}</p>
          <p class="desc">通过后台配置的 SQL 规则获取灵活的数据，常用于"最新文章"、"推荐位"等</p>
          <el-input v-model="ruleKey" placeholder="规则标识，如 latest-news" style="width: 240px" />
          <el-input v-model="ruleParams" placeholder="自定义参数JSON" style="width: 320px" />
          <el-button type="primary" @click="loadByRule" :loading="loading4">调用规则</el-button>
          <pre class="code">{{ codeRule }}</pre>
          <div v-if="ruleData.length" class="result">
            <h4>规则结果（{{ ruleData.length }} 条）：</h4>
            <el-table :data="ruleData" stripe size="small" border>
              <el-table-column
                v-for="key in ruleColumns"
                :key="key"
                :prop="key"
                :label="key"
                min-width="120"
                show-overflow-tooltip
              />
            </el-table>
          </div>
        </div>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 内容 Demo 主组件
 *
 * 演示内容模块所有 API 调用方式。
 * 重点演示：
 * - 列表分页 + 关键词/栏目/标志位筛选
 * - 同时支持 ID 和 slug 的详情查询
 * - 访问权限检查与预览模式
 * - 栏目的扁平/树形两种返回结构
 * - API 输出规则（后台配置SQL，前端按规则调用）
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref, computed } from 'vue'
import { ElMessage } from 'element-plus'
import {
  getContentList,
  getContentListWithAccess,
  getContentDetail,
  checkContentAccess,
  getContentCategories,
  getContentCategoryTree,
  getContentByRule,
} from './api'
import type { Content, Category, AccessCheckResult } from './types'
import { sanitizeHtml } from '@/utils/sanitize'

// 安全加固(2026-12-19)：demo 页 v-html 渲染接口返回的富文本，需先净化防止 XSS
const safeHtml = (html?: string): string => sanitizeHtml(html || '')

const activeTab = ref('list')

/* ---------- 场景1：列表 ---------- */
const listKeyword = ref('')
const listCatid = ref<number | undefined>(undefined)
const listFlag = ref('')
const contentList = ref<Content[]>([])
const totalCount = ref(0)
const page = ref(1)
const limit = ref(10)
const loading1 = ref(false)
const loading1b = ref(false)

const loadList = async () => {
  loading1.value = true
  try {
    const res = await getContentList({
      page: page.value,
      limit: limit.value,
      keyword: listKeyword.value,
      catid: listCatid.value,
      flag: listFlag.value,
    })
    contentList.value = res.data.list
    totalCount.value = res.data.total
  } catch (e) {
    contentList.value = []
    totalCount.value = 0
  } finally {
    loading1.value = false
  }
}

const loadListWithAccess = async () => {
  loading1b.value = true
  try {
    const res = await getContentListWithAccess({
      page: page.value,
      limit: limit.value,
      keyword: listKeyword.value,
      catid: listCatid.value,
    })
    contentList.value = res.data.list
    totalCount.value = res.data.total
    ElMessage.success('已加载带访问权限的内容列表')
  } catch (e) {
    contentList.value = []
    totalCount.value = 0
  } finally {
    loading1b.value = false
  }
}

/* ---------- 场景2：详情 ---------- */
const detailId = ref('1')
const contentDetail = ref<Content | null>(null)
const accessResult = ref<AccessCheckResult | null>(null)
const loading2 = ref(false)
const loading2b = ref(false)

const loadDetail = async () => {
  if (!detailId.value) {
    ElMessage.warning('请输入ID或slug')
    return
  }
  loading2.value = true
  accessResult.value = null
  try {
    const res = await getContentDetail(detailId.value)
    contentDetail.value = res.data
  } catch (e) {
    contentDetail.value = null
  } finally {
    loading2.value = false
  }
}

const checkAccess = async () => {
  loading2b.value = true
  try {
    const res = await checkContentAccess(detailId.value)
    accessResult.value = res.data
    ElMessage.info(`访问权限：${res.data.allowed ? '✓ 有' : '✗ 无'}（${res.data.reason}）`)
  } catch (e) {
    accessResult.value = null
  } finally {
    loading2b.value = false
  }
}

/* ---------- 场景3：栏目 ---------- */
const categories = ref<Category[]>([])
const categoryTree = ref<Category[]>([])
const loading3 = ref(false)

const loadCategories = async () => {
  loading3.value = true
  try {
    const res = await getContentCategories()
    categories.value = res.data
  } catch (e) {
    categories.value = []
  } finally {
    loading3.value = false
  }
}

const loadCategoryTree = async () => {
  loading3.value = true
  try {
    const res = await getContentCategoryTree()
    categoryTree.value = res.data
  } catch (e) {
    categoryTree.value = []
  } finally {
    loading3.value = false
  }
}

/* ---------- 场景4：API输出规则 ---------- */
const ruleKey = ref('latest-content')
const ruleParams = ref('{"catid": 0}')
const ruleData = ref<Record<string, any>[]>([])
const loading4 = ref(false)

const ruleColumns = computed(() => {
  if (!ruleData.value.length) return []
  return Object.keys(ruleData.value[0])
})

const loadByRule = async () => {
  if (!ruleKey.value) {
    ElMessage.warning('请输入规则标识')
    return
  }
  loading4.value = true
  try {
    let params = {}
    if (ruleParams.value) {
      try {
        params = JSON.parse(ruleParams.value)
      } catch {
        ElMessage.warning('参数JSON格式错误')
        return
      }
    }
    const res = await getContentByRule(ruleKey.value, params)
    ruleData.value = res.data.list
    ElMessage.success(`调用成功，共 ${res.data.total} 条`)
  } catch (e) {
    ruleData.value = []
  } finally {
    loading4.value = false
  }
}

/* ---------- 通用 ---------- */
const formatTime = (ts?: number) => {
  if (!ts) return '-'
  return new Date(ts * 1000).toLocaleString('zh-CN')
}

/* ---------- 代码片段 ---------- */
const codeList = `// 1. 普通列表查询
import { getContentList } from '@/views/modules/content/demo/api'

const res = await getContentList({
  page: 1,
  limit: 10,
  catid: 2,           // 栏目ID
  keyword: 'Vue',     // 关键词搜索
  flag: 'h',          // 头条标志
})
console.log(res.data.list, res.data.total)

// 2. 带访问权限的列表（自动按当前用户会员组判断）
import { getContentListWithAccess } from '@/views/modules/content/demo/api'
const res2 = await getContentListWithAccess({ page: 1, limit: 10 })
res2.data.list.forEach(item => {
  console.log(item.title, item.access_info?.allowed)
})`

const codeDetail = `// 同时支持数字ID和slug
import { getContentDetail, checkContentAccess } from '@/views/modules/content/demo/api'

// 按数字ID查询
const r1 = await getContentDetail(123)

// 按slug查询（SEO友好）
const r2 = await getContentDetail('about-us')

// 检查访问权限
const r3 = await checkContentAccess(123)
if (!r3.data.allowed) {
  if (r3.data.preview.allowed) {
    // 显示预览内容
    console.log('预览:', r3.data.preview_content)
  } else {
    // 提示登录/升级会员
  }
}`

const codeCategory = `import {
  getContentCategories,
  getContentCategoryTree,
} from '@/views/modules/content/demo/api'

// 扁平列表（适用于下拉选择）
const flat = await getContentCategories()

// 树形结构（适用于导航菜单）
const tree = await getContentCategoryTree()

// 树形数据示例：
// [{ id: 1, name: '新闻', children: [{ id: 2, name: '国内' }] }]`

const codeRule = `// API输出规则 - 通过后台配置的 SQL 灵活获取数据
import { getContentByRule } from '@/views/modules/content/demo/api'

// 不带参数
const res = await getContentByRule('latest-content')

// 带过滤参数（参数由后台规则声明）
const res2 = await getContentByRule('category-content', {
  catid: 2,
  status: 1,
})

// 详情查询
import { getContentDetailByRule } from '@/views/modules/content/demo/api'
const detail = await getContentDetailByRule('article-detail', 123)
// 只输出部分字段
const partial = await getContentDetailByRule('article-detail', 123, 'title,content')`
</script>

<style scoped>
.content-demo {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}
.content-demo h2 {
  margin: 0 0 8px;
  color: #2c3e50;
}
.desc {
  color: #909399;
  margin-bottom: 20px;
}
.demo-tabs {
  background: #fff;
}
.section {
  padding: 16px 0;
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
.filter-row {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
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
.access-result {
  margin-top: 12px;
}
.content-body {
  padding: 16px;
  background: #fff;
  border-radius: 4px;
  line-height: 1.8;
}
</style>
