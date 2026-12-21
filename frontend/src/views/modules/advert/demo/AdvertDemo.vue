<!--
  广告模块 Demo - 演示如何调用广告插件的所有 API

  包含以下演示场景：
  1. 获取所有已启用广告（无分页）
  2. 获取广告详情
  3. 按广告位 slug 获取广告
  4. 按广告位 ID 获取广告
  5. 记录广告点击（点击统计）
  6. 综合展示：根据广告类型渲染不同的 UI
-->
<template>
  <AppLayout>
  <div class="advert-demo">
    <h2>📢 广告模块 Demo</h2>
    <p class="desc">演示广告模块各种调用方式，所有代码可直接复制到业务组件中</p>

    <el-tabs v-model="activeTab" type="border-card" class="demo-tabs">
      <!-- 场景1：获取所有广告 -->
      <el-tab-pane label="① 获取所有广告" name="all">
        <div class="section">
          <p class="api-info">GET /advert/all</p>
          <el-button type="primary" @click="loadAll" :loading="loading1">获取所有广告</el-button>
          <el-button @click="clearData('1')">清空</el-button>
          <pre class="code">{{ codeGetAll }}</pre>
          <div v-if="allAdverts.length" class="result">
            <h4>结果（{{ allAdverts.length }} 条）：</h4>
            <el-table :data="allAdverts" stripe size="small" border>
              <el-table-column prop="id" label="ID" width="60" />
              <el-table-column prop="title" label="标题" min-width="160" show-overflow-tooltip />
              <el-table-column prop="type" label="类型" width="80">
                <template #default="{ row }">
                  <el-tag :type="getTypeTag(row.type)" size="small">{{ row.type }}</el-tag>
                </template>
              </el-table-column>
              <el-table-column prop="click_count" label="点击" width="70" />
              <el-table-column prop="status" label="状态" width="70">
                <template #default="{ row }">
                  <el-tag :type="row.status === 1 ? 'success' : 'info'" size="small">
                    {{ row.status === 1 ? '启用' : '禁用' }}
                  </el-tag>
                </template>
              </el-table-column>
            </el-table>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景2：按广告位 slug 获取 -->
      <el-tab-pane label="② 按广告位查询" name="position">
        <div class="section">
          <p class="api-info">GET /advert/position?slug={slug}&type={type?}</p>
          <el-input v-model="slugInput" placeholder="输入广告位 slug" style="width: 240px" />
          <el-select v-model="typeFilter" placeholder="广告类型" clearable style="width: 140px">
            <el-option label="图片" value="image" />
            <el-option label="文字" value="text" />
            <el-option label="自定义" value="custom" />
          </el-select>
          <el-button type="primary" @click="loadByPosition" :loading="loading2">查询</el-button>
          <el-button @click="clearData('2')">清空</el-button>
          <pre class="code">{{ codeByPosition }}</pre>
          <div v-if="positionData" class="result">
            <h4>广告位信息：{{ positionData.position.name }}（{{ positionData.adverts.length }} 条广告）</h4>
            <div class="adverts-preview">
              <div v-for="ad in positionData.adverts" :key="ad.id" class="advert-card">
                <el-tag size="small">{{ ad.type }}</el-tag>
                <span class="advert-title">{{ ad.title }}</span>
                <span v-if="ad.click_count" class="click-count">点击 {{ ad.click_count }}</span>
              </div>
              <el-empty v-if="positionData.adverts.length === 0" description="该广告位暂无广告" :image-size="60" />
            </div>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景3：广告详情与点击 -->
      <el-tab-pane label="③ 详情与点击" name="detail">
        <div class="section">
          <p class="api-info">GET /advert/detail/{id}  +  POST /advert/click/{id}</p>
          <el-input-number v-model="detailId" :min="1" style="width: 160px" />
          <el-button type="primary" @click="loadDetail" :loading="loading3">获取详情</el-button>
          <el-button @click="clearData('3')">清空</el-button>
          <pre class="code">{{ codeDetailAndClick }}</pre>
          <div v-if="detailData" class="result">
            <h4>广告详情：</h4>
            <el-descriptions :column="1" border size="small">
              <el-descriptions-item label="ID">{{ detailData.id }}</el-descriptions-item>
              <el-descriptions-item label="标题">{{ detailData.title }}</el-descriptions-item>
              <el-descriptions-item label="类型">
                <el-tag>{{ detailData.type }}</el-tag>
              </el-descriptions-item>
              <el-descriptions-item label="链接">{{ detailData.link || '-' }}</el-descriptions-item>
              <el-descriptions-item label="点击数">{{ detailData.click_count || 0 }}</el-descriptions-item>
            </el-descriptions>
            <el-button type="success" @click="handleClick(detailData)" style="margin-top: 12px">
              模拟点击（触发点击统计）
            </el-button>
          </div>
        </div>
      </el-tab-pane>

      <!-- 场景4：综合渲染 -->
      <el-tab-pane label="④ 综合渲染示例" name="render">
        <div class="section">
          <p class="desc">根据广告类型自动选择渲染方式（图片/文字/自定义HTML）</p>
          <el-button type="primary" @click="loadAll" :loading="loading4">加载广告数据</el-button>
          <pre class="code">{{ codeRender }}</pre>
          <div v-if="allAdverts.length" class="render-grid">
            <div v-for="ad in allAdverts" :key="ad.id" class="render-item" @click="handleClick(ad)">
              <!-- 图片广告 -->
              <div v-if="ad.type === 'image'" class="render-image">
                <img :src="ad.content" :alt="ad.title" />
                <div class="render-overlay">
                  <h4>{{ ad.title }}</h4>
                </div>
              </div>
              <!-- 文字广告 -->
              <div v-else-if="ad.type === 'text'" class="render-text">
                <h4>{{ ad.title }}</h4>
                <p v-if="ad.description">{{ ad.description }}</p>
                <el-icon class="arrow"><Right /></el-icon>
              </div>
              <!-- 自定义广告 -->
              <div v-else class="render-custom" v-html="safeHtml(ad.content)"></div>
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
 * 广告 Demo 主组件
 *
 * 展示所有可用的 API 调用方式。
 * 点击"获取数据"按钮会触发对应接口，
 * 代码块展示的是核心实现，可直接复制使用。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import { Right } from '@element-plus/icons-vue'
import {
  getAllAdverts,
  getAdvertBySlug,
  getAdvertDetail,
  recordAdvertClick,
} from './api'
import type { Advert, AdvertByPositionResponse } from './types'
import { sanitizeHtml } from '@/utils/sanitize'

// 安全加固(2026-12-19)：demo 页 v-html 渲染接口返回的富文本，需先净化防止 XSS
const safeHtml = (html?: string): string => sanitizeHtml(html || '')

const activeTab = ref('all')

// ---------- 场景1：所有广告 ----------
const loading1 = ref(false)
const allAdverts = ref<Advert[]>([])

const loadAll = async () => {
  loading1.value = true
  try {
    const res = await getAllAdverts()
    allAdverts.value = res.data || []
    ElMessage.success(`获取成功，共 ${allAdverts.value.length} 条广告`)
  } catch (e: any) {
    // request 拦截器已统一提示错误，此处仅记录
    console.error('获取广告失败', e)
  } finally {
    loading1.value = false
  }
}

// ---------- 场景2：按广告位查询 ----------
const loading2 = ref(false)
const slugInput = ref('home-banner')
const typeFilter = ref('')
const positionData = ref<AdvertByPositionResponse | null>(null)

const loadByPosition = async () => {
  if (!slugInput.value) {
    ElMessage.warning('请输入广告位 slug')
    return
  }
  loading2.value = true
  try {
    const res = await getAdvertBySlug(slugInput.value, typeFilter.value)
    positionData.value = res.data
  } catch (e: any) {
    positionData.value = null
  } finally {
    loading2.value = false
  }
}

// ---------- 场景3：详情与点击 ----------
const loading3 = ref(false)
const detailId = ref(1)
const detailData = ref<Advert | null>(null)

const loadDetail = async () => {
  loading3.value = true
  try {
    const res = await getAdvertDetail(detailId.value)
    detailData.value = res.data
  } catch (e: any) {
    detailData.value = null
  } finally {
    loading3.value = false
  }
}

/**
 * 处理广告点击
 * 1. 异步调用点击统计接口（不阻塞跳转）
 * 2. 打开广告链接
 */
const handleClick = async (ad: Advert) => {
  if (ad.link) {
    // 异步记录点击，无需 await
    recordAdvertClick(ad.id).catch(() => {})
    window.open(ad.link, '_blank')
  }
}

// ---------- 场景4：综合渲染 ----------
const loading4 = ref(false)

const clearData = (key: string) => {
  if (key === '1') allAdverts.value = []
  if (key === '2') positionData.value = null
  if (key === '3') detailData.value = null
}

const getTypeTag = (type: string): 'primary' | 'success' | 'warning' => {
  // '' 为 Element Plus 默认样式，映射为 primary 保持视觉一致
  return type === 'image' ? 'primary' : type === 'text' ? 'success' : 'warning'
}

// ---------- 代码片段（用于"复制"） ----------
const codeGetAll = `// 1. 导入 API 函数
import { getAllAdverts } from '@/views/modules/advert/demo/api'

// 2. 在组件中调用
const loadAdverts = async () => {
  const res = await getAllAdverts()
  advertList.value = res.data
}`

const codeByPosition = `// 按广告位 slug 查询（推荐）
import { getAdvertBySlug } from '@/views/modules/advert/demo/api'

const res = await getAdvertBySlug('home-banner')
console.log(res.data.position)  // 广告位信息
console.log(res.data.adverts)   // 该广告位下的广告列表

// 也可以按 ID 查询
import { getAdvertsByPosition } from '@/views/modules/advert/demo/api'
const res2 = await getAdvertsByPosition(1, 'image')`

const codeDetailAndClick = `// 获取广告详情
import { getAdvertDetail } from '@/views/modules/advert/demo/api'
const res = await getAdvertDetail(1)

// 记录广告点击
import { recordAdvertClick } from '@/views/modules/advert/demo/api'
await recordAdvertClick(1)`

const codeRender = `<!-- 模板：根据 type 字段条件渲染 -->
<template>
  <div v-for="ad in adverts" :key="ad.id" @click="handleClick(ad)">
    <img v-if="ad.type === 'image'" :src="ad.content" :alt="ad.title" />
    <div v-else-if="ad.type === 'text'">
      <h4>{{ ad.title }}</h4>
      <p>{{ ad.description }}</p>
    </div>
    <div v-else v-html="safeHtml(ad.content)"></div>
  </div>
</template>

<script setup lang="ts">
import { recordAdvertClick } from '@/views/modules/advert/demo/api'

const handleClick = async (ad: any) => {
  if (ad.link) {
    recordAdvertClick(ad.id).catch(() => {}) // 不阻塞跳转
    window.open(ad.link, '_blank')
  }
}
<\/script>`
</script>

<style scoped>
.advert-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.advert-demo h2 {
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
.adverts-preview {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.advert-card {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px;
  background: #fff;
  border-radius: 4px;
  border: 1px solid #ebeef5;
}
.advert-title {
  flex: 1;
  font-weight: 500;
}
.click-count {
  font-size: 12px;
  color: #909399;
}
.render-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
  margin-top: 16px;
}
.render-item {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.3s;
  border: 1px solid #ebeef5;
}
.render-item:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
}
.render-image {
  position: relative;
  height: 180px;
  overflow: hidden;
}
.render-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.render-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 12px;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
  color: #fff;
}
.render-overlay h4 {
  margin: 0;
  font-size: 14px;
}
.render-text {
  display: flex;
  align-items: center;
  padding: 16px;
  gap: 12px;
}
.render-text h4 {
  margin: 0 0 4px;
  font-size: 15px;
}
.render-text p {
  margin: 0;
  font-size: 13px;
  color: #909399;
}
.render-text .arrow {
  color: #409eff;
  font-size: 20px;
  margin-left: auto;
}
.render-custom {
  padding: 16px;
}
</style>
