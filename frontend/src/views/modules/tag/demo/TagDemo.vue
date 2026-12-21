<!--
  标签模块 Demo - 演示如何调用标签插件的所有 API

  包含以下演示场景：
  1. 获取所有标签（标签云/侧边栏）
  2. 标签详情
  3. 标签字典（slug=>name）
  4. 标签替换（[tag:slug] => 标签名）
  5. 完整业务：标签云 + 热度排序 + 点击跳转
-->
<template>
  <AppLayout>
  <div class="tag-demo">
    <h2>🏷️ 标签模块 Demo</h2>
    <p class="desc">演示标签云、标签字典、标签替换等所有调用方式</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：所有标签 -->
      <el-tab-pane label="① 标签列表" name="all">
        <p class="api-info">GET /tag/all</p>
        <el-button type="primary" @click="loadAll" :loading="loading1">获取所有标签</el-button>
        <el-button @click="clearData('1')">清空</el-button>
        <pre class="code">{{ codeAll }}</pre>
        <div v-if="allTags.length" class="result">
          <h4>共 {{ allTags.length }} 个标签</h4>
          <el-table :data="allTags" stripe size="small" border>
            <el-table-column prop="id" label="ID" width="60" />
            <el-table-column prop="name" label="名称" min-width="120" />
            <el-table-column prop="slug" label="slug" min-width="120" />
            <el-table-column prop="description" label="描述" min-width="160" show-overflow-tooltip />
            <el-table-column prop="count" label="使用次数" width="100">
              <template #default="{ row }">
                <el-tag :type="getTagLevel(row.count) === 'hot' ? 'danger' : 'info'" size="small">
                  {{ row.count || 0 }}
                </el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="sort" label="排序" width="80" />
          </el-table>
        </div>
      </el-tab-pane>

      <!-- 场景2：标签详情 -->
      <el-tab-pane label="② 标签详情" name="detail">
        <p class="api-info">GET /tag/detail/{id}</p>
        <el-input-number v-model="detailId" :min="1" style="width: 160px" />
        <el-button type="primary" @click="loadDetail" :loading="loading2">获取详情</el-button>
        <pre class="code">{{ codeDetail }}</pre>
        <div v-if="detailData" class="result">
          <el-descriptions :column="2" border size="small">
            <el-descriptions-item label="ID">{{ detailData.id }}</el-descriptions-item>
            <el-descriptions-item label="名称">{{ detailData.name }}</el-descriptions-item>
            <el-descriptions-item label="slug">{{ detailData.slug }}</el-descriptions-item>
            <el-descriptions-item label="使用次数">{{ detailData.count || 0 }}</el-descriptions-item>
            <el-descriptions-item label="描述" :span="2">{{ detailData.description || '-' }}</el-descriptions-item>
          </el-descriptions>
        </div>
      </el-tab-pane>

      <!-- 场景3：标签字典 -->
      <el-tab-pane label="③ 标签字典" name="map">
        <p class="api-info">GET /tag/getTagMap</p>
        <p class="desc">返回 slug=>name 的键值对，用于将内容中的 [tag:slug] 替换为真实名称</p>
        <el-button type="primary" @click="loadMap" :loading="loading3">获取标签字典</el-button>
        <pre class="code">{{ codeMap }}</pre>
        <div v-if="Object.keys(tagMap).length" class="result">
          <h4>标签字典（{{ Object.keys(tagMap).length }} 项）</h4>
          <el-table :data="mapList" stripe size="small" border>
            <el-table-column prop="slug" label="slug (key)" />
            <el-table-column prop="name" label="name (value)" />
            <el-table-column label="预览">
              <template #default="{ row }">
                <code>[tag:{{ row.slug }}]</code> → {{ row.name }}
              </template>
            </el-table-column>
          </el-table>
        </div>
      </el-tab-pane>

      <!-- 场景4：标签替换 -->
      <el-tab-pane label="④ 标签替换" name="replace">
        <p class="api-info">POST /tag/replaceAll</p>
        <p class="desc">将内容中的 [tag:slug] 替换为真实标签名</p>
        <el-input
          v-model="rawContent"
          type="textarea"
          :rows="6"
          placeholder='输入含 [tag:slug] 的内容，如：欢迎使用 [tag:vue] 和 [tag:typescript]'
        />
        <el-button type="primary" :loading="loading4" @click="doReplace" style="margin-top: 8px">调用后端替换</el-button>
        <el-button @click="clientReplace" :loading="false" style="margin-top: 8px">前端替换（基于字典）</el-button>
        <pre class="code">{{ codeReplace }}</pre>
        <div v-if="replacedContent" class="result">
          <h4>替换后内容：</h4>
          <div class="replaced-text">{{ replacedContent }}</div>
        </div>
      </el-tab-pane>

      <!-- 场景5：标签云 -->
      <el-tab-pane label="⑤ 标签云" name="cloud">
        <p class="desc">完整业务：标签云 + 热度分级 + 点击跳转</p>
        <el-button type="primary" @click="loadAll" :loading="loading5">加载标签云</el-button>
        <pre class="code">{{ codeCloud }}</pre>
        <div v-if="popularTags.length" class="result">
          <h3 class="cloud-title">热门标签 Top 10</h3>
          <div class="tag-cloud">
            <el-tag
              v-for="tag in popularTags"
              :key="tag.id"
              :type="getTagType(tag.id)"
              :size="getTagSize(tag.count)"
              class="cloud-item"
              @click="goTag(tag)"
            >
              {{ tag.name }}
              <span class="cloud-count">{{ tag.count || 0 }}</span>
            </el-tag>
          </div>
        </div>
        <div v-if="allTags.length" class="result" style="margin-top: 16px">
          <h3 class="cloud-title">所有标签</h3>
          <div class="tag-cloud">
            <el-tag
              v-for="tag in allTags"
              :key="tag.id"
              :type="getTagType(tag.id)"
              :size="getTagSize(tag.count)"
              class="cloud-item"
              @click="goTag(tag)"
            >
              {{ tag.name }}
              <span class="cloud-count">{{ tag.count || 0 }}</span>
            </el-tag>
          </div>
        </div>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 标签 Demo 主组件
 *
 * 演示标签模块所有 API 调用方式。
 * 重点演示：标签云（热度分级）、标签替换、标签字典。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import {
  getAllTags,
  getTagDetail,
  getTagMap,
  replaceTags,
  getTagType,
  getTagLevel,
} from './api'
import type { Tag } from './types'

const router = useRouter()
const activeTab = ref('all')

/* ---------- 场景1：所有标签 ---------- */
const allTags = ref<Tag[]>([])
const loading1 = ref(false)
const loading5 = ref(false)

const loadAll = async () => {
  loading1.value = true
  try {
    const res = await getAllTags()
    allTags.value = res.data
    ElMessage.success(`获取成功，共 ${res.data.length} 个标签`)
  } catch (e) {
    allTags.value = []
  } finally {
    loading1.value = false
  }
}

/* ---------- 场景2：详情 ---------- */
const detailId = ref(1)
const detailData = ref<Tag | null>(null)
const loading2 = ref(false)

const loadDetail = async () => {
  loading2.value = true
  try {
    const res = await getTagDetail(detailId.value)
    detailData.value = res.data
  } catch (e) {
    detailData.value = null
  } finally {
    loading2.value = false
  }
}

/* ---------- 场景3：标签字典 ---------- */
const tagMap = ref<Record<string, string>>({})
const loading3 = ref(false)

const mapList = computed(() => {
  return Object.entries(tagMap.value).map(([slug, name]) => ({ slug, name }))
})

const loadMap = async () => {
  loading3.value = true
  try {
    const res = await getTagMap()
    tagMap.value = res.data
  } catch (e) {
    tagMap.value = {}
  } finally {
    loading3.value = false
  }
}

/* ---------- 场景4：标签替换 ---------- */
const rawContent = ref('欢迎使用 [tag:vue] 和 [tag:typescript] 框架开发。推荐 [tag:php]。')
const replacedContent = ref('')
const loading4 = ref(false)

const doReplace = async () => {
  if (!rawContent.value) {
    ElMessage.warning('请输入内容')
    return
  }
  loading4.value = true
  try {
    const res = await replaceTags(rawContent.value)
    replacedContent.value = res.data.content
  } catch (e) {
    replacedContent.value = ''
  } finally {
    loading4.value = false
  }
}

/**
 * 前端替换：基于本地字典（适合已有字典缓存的场景）
 */
const clientReplace = () => {
  if (!rawContent.value) return
  if (!Object.keys(tagMap.value).length) {
    ElMessage.warning('请先获取标签字典')
    return
  }
  let result = rawContent.value
  Object.entries(tagMap.value).forEach(([slug, name]) => {
    result = result.replace(new RegExp(`\\[tag:${slug}\\]`, 'g'), name)
  })
  replacedContent.value = result
}

/* ---------- 场景5：标签云 ---------- */
const popularTags = computed(() => {
  return [...allTags.value]
    .filter((t) => t.count && t.count > 0)
    .sort((a, b) => (b.count || 0) - (a.count || 0))
    .slice(0, 10)
})

const getTagSize = (count?: number) => {
  if (!count) return 'small'
  if (count > 100) return 'large'
  if (count > 50) return 'default'
  return 'small'
}

const goTag = (tag: Tag) => {
  // 跳转到标签筛选的内容列表
  ElMessage.info(`跳转到标签筛选页：${tag.name} (slug=${tag.slug})`)
  router.push(`/content?tag=${tag.slug}`)
}

/* ---------- 通用 ---------- */
const clearData = (key: string) => {
  if (key === '1') allTags.value = []
}

/* ---------- 代码片段 ---------- */
const codeAll = `// 1. 获取所有标签
import { getAllTags } from '@/views/modules/tag/demo/api'

const tags = ref<Tag[]>([])
const load = async () => {
  const res = await getAllTags()
  tags.value = res.data
}`

const codeDetail = `// 2. 获取标签详情
import { getTagDetail } from '@/views/modules/tag/demo/api'
const res = await getTagDetail(1)`

const codeMap = `// 3. 获取标签字典（slug=>name）
import { getTagMap } from '@/views/modules/tag/demo/api'

const tagMap = ref<Record<string, string>>({})
const load = async () => {
  const res = await getTagMap()
  tagMap.value = res.data
}
// 返回示例：{ vue: 'Vue', typescript: 'TypeScript', php: 'PHP' }`

const codeReplace = `// 4. 标签替换
import { replaceTags, getTagMap } from '@/views/modules/tag/demo/api'

// 4.1 方式1：调用后端替换
const raw = '欢迎使用 [tag:vue] 和 [tag:php]'
const res = await replaceTags(raw)
console.log(res.data.content)  // "欢迎使用 Vue 和 PHP"

// 4.2 方式2：前端基于字典替换（无需网络）
const tagMap = await getTagMap()
let result = raw
Object.entries(tagMap.data).forEach(([slug, name]) => {
  result = result.replace(new RegExp('\\\\[tag:' + slug + '\\\\]', 'g'), name)
})`

const codeCloud = `<!-- 5. 标签云（带热度分级） -->
&lt;template&gt;
  &lt;div class="tag-cloud"&gt;
    &lt;el-tag
      v-for="tag in tags"
      :key="tag.id"
      :type="getTagType(tag.id)"
      :size="getTagSize(tag.count)"
      @click="goTag(tag)"
    &gt;
      {{ tag.name }}
      &lt;span class="count"&gt;{{ tag.count }}&lt;/span&gt;
    &lt;/el-tag&gt;
  &lt;/div&gt;
&lt;/template&gt;

&lt;script setup lang="ts"&gt;
import { onMounted } from 'vue'
import { getAllTags, getTagType, getTagSize } from '@/views/modules/tag/demo/api'

const tags = ref([])

onMounted(async () => {
  const res = await getAllTags()
  tags.value = res.data
})

const goTag = (tag: any) => {
  router.push('/content?tag=' + tag.slug)
}
&lt;/script&gt;

&lt;style&gt;
.cloud-item { cursor: pointer; margin: 4px; transition: all 0.2s; }
.cloud-item:hover { transform: scale(1.1); }
.count { margin-left: 4px; font-size: 12px; opacity: 0.8; }
&lt;/style&gt;`
</script>

<style scoped>
.tag-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.tag-demo h2 {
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
.cloud-title {
  margin: 0 0 12px;
  font-size: 16px;
  color: #303133;
}
.tag-cloud {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 12px;
  background: #fff;
  border-radius: 6px;
}
.cloud-item {
  cursor: pointer;
  transition: all 0.3s;
}
.cloud-item:hover {
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}
.cloud-count {
  margin-left: 4px;
  font-size: 12px;
  opacity: 0.8;
}
.replaced-text {
  padding: 12px;
  background: #fff;
  border-radius: 4px;
  color: #303133;
  line-height: 1.8;
}
</style>
