<!--
  万能 API 插件 Demo - 进阶版

  在原有 CustomApiDemo.vue 基础上扩展，加入更多场景：
  1. 基础调用（列表/分页/搜索）
  2. 动态参数（必填/可选/默认值）
  3. 防抖搜索
  4. 重试机制
  5. 错误处理最佳实践
  6. 完整业务组件代码示例
-->
<template>
  <AppLayout>
  <div class="customapi-demo-advanced">
    <h2>🔌 万能 API 插件 Demo（进阶版）</h2>
    <p class="desc">通过 SQL 规则灵活获取数据，无需后端开发新接口</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：基础调用 -->
      <el-tab-pane label="① 基础调用" name="basic">
        <p class="api-info">GET /custom-api/{ruleKey}</p>
        <el-input v-model="basicRuleKey" placeholder="规则标识" style="width: 220px" />
        <el-button type="primary" @click="loadBasic" :loading="loading1">调用</el-button>
        <pre class="code">{{ codeBasic }}</pre>
        <div v-if="basicData.length" class="result">
          <h4>返回 {{ basicData.length }} / {{ basicTotal }} 条</h4>
          <pre class="json-block">{{ JSON.stringify(basicData.slice(0, 3), null, 2) }}</pre>
        </div>
      </el-tab-pane>

      <!-- 场景2：动态参数 -->
      <el-tab-pane label="② 动态参数" name="params">
        <p class="api-info">GET /custom-api/{ruleKey}?{params}</p>
        <p class="desc">SQL 模板中通过 <code v-text="'{{param}}'"></code> 声明动态参数</p>
        <el-form :inline="true" :model="paramsForm" class="param-form">
          <el-form-item label="规则">
            <el-input v-model="paramsForm.ruleKey" placeholder="规则标识" />
          </el-form-item>
          <el-form-item label="参数JSON">
            <el-input v-model="paramsForm.paramsJson" placeholder='如 {"catid": 1, "status": 1}' style="width: 280px" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadWithParams" :loading="loading2">调用</el-button>
          </el-form-item>
        </el-form>
        <pre class="code">{{ codeParams }}</pre>
        <div v-if="paramsData.length" class="result">
          <h4>返回 {{ paramsData.length }} / {{ paramsTotal }} 条</h4>
          <el-table :data="paramsData" stripe size="small" border>
            <el-table-column
              v-for="key in paramsColumns"
              :key="key"
              :prop="key"
              :label="key"
              min-width="120"
              show-overflow-tooltip
            />
          </el-table>
        </div>
      </el-tab-pane>

      <!-- 场景3：防抖搜索 -->
      <el-tab-pane label="③ 防抖搜索" name="search">
        <p class="desc">输入时自动触发搜索，使用防抖减少请求</p>
        <el-input
          v-model="searchKeyword"
          placeholder="输入关键词，自动搜索（300ms 防抖）"
          clearable
          style="width: 320px"
        />
        <el-button @click="clearSearch">清空</el-button>
        <pre class="code">{{ codeSearch }}</pre>
        <div v-if="searchData.length" class="result">
          <h4>搜索结果（{{ searchData.length }} 条）</h4>
          <ul class="search-list">
            <li v-for="item in searchData" :key="item.id" class="search-item">
              <strong>{{ item.title }}</strong>
              <span class="time">{{ formatTime(item.inputtime) }}</span>
            </li>
          </ul>
        </div>
      </el-tab-pane>

      <!-- 场景4：错误处理 -->
      <el-tab-pane label="④ 错误处理" name="error">
        <p class="desc">展示常见错误场景及处理方式</p>
        <el-button @click="testError(404)">测试：规则不存在</el-button>
        <el-button @click="testError(429)">测试：429 限流</el-button>
        <el-button @click="testError(500)">测试：网络错误</el-button>
        <pre class="code">{{ codeError }}</pre>
        <div v-if="errorLog.length" class="result">
          <h4>错误日志：</h4>
          <el-timeline>
            <el-timeline-item
              v-for="(log, idx) in errorLog"
              :key="idx"
              :type="log.type"
              :timestamp="log.time"
            >
              {{ log.message }}
            </el-timeline-item>
          </el-timeline>
        </div>
      </el-tab-pane>

      <!-- 场景5：重试机制 -->
      <el-tab-pane label="⑤ 自动重试" name="retry">
        <p class="desc">内置重试机制：遇到 429 自动等待重试</p>
        <el-button type="primary" @click="loadWithRetry" :loading="loading5">触发调用（内置重试）</el-button>
        <pre class="code">{{ codeRetry }}</pre>
        <el-alert
          v-if="retryInfo"
          :title="retryInfo"
          :type="retrySuccess ? 'success' : 'error'"
          :closable="false"
          style="margin-top: 12px"
        />
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 万能 API 进阶 Demo
 *
 * 涵盖所有典型业务场景，代码可直接复制使用。
 * 重点演示：防抖、重试、错误处理等高级用法。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref, watch, onUnmounted } from 'vue'
import { ElMessage } from 'element-plus'
import {
  getCustomApiData,
  getCustomApiList,
  getCustomApiWithRetry,
} from './api'

const activeTab = ref('basic')

/* ---------- 场景1：基础调用 ---------- */
const basicRuleKey = ref('latest-content')
const basicData = ref<any[]>([])
const basicTotal = ref(0)
const loading1 = ref(false)

const loadBasic = async () => {
  if (!basicRuleKey.value) {
    ElMessage.warning('请输入规则标识')
    return
  }
  loading1.value = true
  try {
    const { list, total } = await getCustomApiList(basicRuleKey.value)
    basicData.value = list
    basicTotal.value = total
  } catch (e) {
    basicData.value = []
    basicTotal.value = 0
  } finally {
    loading1.value = false
  }
}

/* ---------- 场景2：动态参数 ---------- */
const paramsForm = ref({
  ruleKey: 'category-content',
  paramsJson: '{"catid": 1}',
})
const paramsData = ref<any[]>([])
const paramsTotal = ref(0)
const paramsColumns = ref<string[]>([])
const loading2 = ref(false)

const loadWithParams = async () => {
  if (!paramsForm.value.ruleKey) {
    ElMessage.warning('请输入规则标识')
    return
  }
  let params: Record<string, any> = {}
  if (paramsForm.value.paramsJson) {
    try {
      params = JSON.parse(paramsForm.value.paramsJson)
    } catch {
      ElMessage.error('参数JSON格式错误')
      return
    }
  }
  loading2.value = true
  try {
    const { list, total } = await getCustomApiList(paramsForm.value.ruleKey, params)
    paramsData.value = list
    paramsTotal.value = total
    if (list.length) paramsColumns.value = Object.keys(list[0])
  } catch (e) {
    paramsData.value = []
    paramsTotal.value = 0
  } finally {
    loading2.value = false
  }
}

/* ---------- 场景3：防抖搜索 ---------- */
const searchKeyword = ref('')
const searchData = ref<any[]>([])
let debounceTimer: any = null

const performSearch = async (keyword: string) => {
  if (!keyword) {
    searchData.value = []
    return
  }
  try {
    const { list } = await getCustomApiList('search-content', {
      keyword: `%${keyword}%`,
    })
    searchData.value = list
  } catch (e) {
    searchData.value = []
  }
}

// 防抖：300ms 后才触发请求
watch(searchKeyword, (val) => {
  if (debounceTimer) clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => performSearch(val), 300)
})

const clearSearch = () => {
  searchKeyword.value = ''
  searchData.value = []
}

onUnmounted(() => {
  if (debounceTimer) clearTimeout(debounceTimer)
})

/* ---------- 场景4：错误处理 ---------- */
type TimelineType = 'primary' | 'success' | 'warning' | 'danger' | 'info'
const errorLog = ref<Array<{ type: TimelineType; time: string; message: string }>>([])

const testError = async (type: number) => {
  const now = new Date().toLocaleTimeString('zh-CN')
  try {
    if (type === 404) {
      // 模拟规则不存在
      await getCustomApiData('non-existent-rule')
    } else if (type === 429) {
      ElMessage.warning('429 测试需要后端配合')
      errorLog.value.unshift({
        type: 'warning',
        time: now,
        message: '请通过快速点击测试按钮模拟 429',
      })
      return
    } else {
      throw new Error('模拟网络错误')
    }
  } catch (e: any) {
    errorLog.value.unshift({
      type: 'danger',
      time: now,
      message: `[${type}] ${e?.message || '未知错误'}`,
    })
  }
}

/* ---------- 场景5：重试机制 ---------- */
const loading5 = ref(false)
const retryInfo = ref('')
const retrySuccess = ref(false)

const loadWithRetry = async () => {
  loading5.value = true
  retryInfo.value = ''
  retrySuccess.value = false
  try {
    const res = await getCustomApiWithRetry('latest-content', undefined, 2)
    retryInfo.value = `调用成功，返回 ${res.data.total} 条数据`
    retrySuccess.value = true
  } catch (e: any) {
    retryInfo.value = `调用失败：${e?.message || '未知错误'}（已用尽重试次数）`
    retrySuccess.value = false
  } finally {
    loading5.value = false
  }
}

/* ---------- 工具 ---------- */
const formatTime = (ts: any) => {
  if (!ts) return '-'
  return new Date(typeof ts === 'string' ? ts : ts * 1000).toLocaleString('zh-CN')
}

/* ---------- 代码片段 ---------- */
const codeBasic = `// 1. 简单调用
import { getCustomApiData, getCustomApiList } from '@/views/modules/customapi/demo/api'

// 方式1：返回完整响应
const res = await getCustomApiData('latest-content')
console.log(res.data.list, res.data.total)

// 方式2：只取 data 字段
const { list, total } = await getCustomApiList('latest-content')`

const codeParams = `// 2. 带参数调用
// 后台 SQL 模板示例：
//   SELECT * FROM rs_content WHERE catid = {{catid}} AND status = {{status}} LIMIT 10
// 规则标识: category-content
import { getCustomApiList } from '@/views/modules/customapi/demo/api'

const { list, total } = await getCustomApiList('category-content', {
  catid: 1,           // 必填参数
  status: 1,          // 可选参数（后台有默认值时可不传）
})`

const codeSearch = `// 3. 防抖搜索（300ms）
import { ref, watch, onUnmounted } from 'vue'
import { getCustomApiList } from '@/views/modules/customapi/demo/api'

const keyword = ref('')
const results = ref([])
let timer: any = null

watch(keyword, (val) => {
  if (timer) clearTimeout(timer)
  timer = setTimeout(async () => {
    if (!val) {
      results.value = []
      return
    }
    const { list } = await getCustomApiList('search-content', {
      keyword: \`%\${val}%\`,
    })
    results.value = list
  }, 300)
})

onUnmounted(() => {
  if (timer) clearTimeout(timer)
})`

const codeError = `// 4. 错误处理最佳实践
import { ElMessage } from 'element-plus'
import { getCustomApiData } from '@/views/modules/customapi/demo/api'

try {
  const res = await getCustomApiData('some-rule')
  // 成功
} catch (err: any) {
  const msg = err?.response?.data?.message || err?.message || '请求失败'
  const status = err?.response?.status

  if (status === 404) {
    ElMessage.error('接口规则不存在或已禁用')
  } else if (status === 429) {
    ElMessage.warning('请求过于频繁，请稍后再试')
  } else if (status === 403) {
    ElMessage.error('无访问权限')
  } else {
    ElMessage.error(msg)
  }
}`

const codeRetry = `// 5. 自动重试（处理 429 限流）
import { getCustomApiWithRetry } from '@/views/modules/customapi/demo/api'

// 默认重试 2 次，每次延迟 2 秒
const res = await getCustomApiWithRetry('latest-content', { limit: 10 }, 2)
console.log(res.data.list)

// 自定义重试次数
await getCustomApiWithRetry('hot-content', undefined, 3)`
</script>

<style scoped>
.customapi-demo-advanced {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.customapi-demo-advanced h2 {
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
.json-block {
  background: #f5f5f5;
  color: #333;
  padding: 12px;
  border-radius: 4px;
  font-size: 12px;
  max-height: 300px;
  overflow: auto;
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
.param-form {
  margin-bottom: 12px;
}
.search-list {
  list-style: none;
  margin: 0;
  padding: 0;
}
.search-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 12px;
  border-bottom: 1px solid #ebeef5;
}
.search-item:last-child {
  border-bottom: none;
}
.search-item .time {
  font-size: 12px;
  color: #909399;
}
</style>
