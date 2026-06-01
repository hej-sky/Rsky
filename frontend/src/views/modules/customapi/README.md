# 万能API接口插件 - 前端使用说明

## 简介

万能API接口插件允许前端通过后台配置的自定义SQL接口获取数据，无需额外开发后端API。后台管理员可以编写SQL模板并配置接口标识（rule_key），前端通过调用统一的接口地址即可获取对应的数据。

## 快速开始

### 1. 导入API函数

```ts
import { getCustomApiData } from '@/api/customapi'
import type { CustomApiResponse } from '@/api/customapi'
```

### 2. 基本调用

```ts
const res = await getCustomApiData('latest-content')
const list = res.data.list    // 数据数组
const total = res.data.total  // 总条数
```

### 3. 带参数调用

传入SQL模板中定义的动态参数（`{{param}}` 语法）：

```ts
// 必填参数
const res = await getCustomApiData('category-content', { catid: 1 })

// 可选参数（有默认值）
const res = await getCustomApiData('latest-content', { status: 0 })
```

### 4. 在组件中使用（Composition API）

```vue
<template>
  <div>
    <div v-loading="loading">
      <ul>
        <li v-for="item in articles" :key="item.id">
          <h3>{{ item.title }}</h3>
          <p>{{ formatTime(item.inputtime) }}</p>
        </li>
      </ul>
      <p v-if="!loading && articles.length === 0">暂无数据</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getCustomApiData } from '@/api/customapi'
import type { CustomApiResponse } from '@/api/customapi'

const articles = ref<any[]>([])
const loading = ref(false)

const loadData = async () => {
  loading.value = true
  try {
    const res = await getCustomApiData('latest-content', { status: 1 })
    articles.value = res.data.list
  } catch (error: any) {
    console.error('请求失败:', error.message)
  } finally {
    loading.value = false
  }
}

const formatTime = (ts: number) => {
  return new Date(ts * 1000).toLocaleDateString('zh-CN')
}

onMounted(() => loadData())
</script>
```

## API 说明

### getCustomApiData

```ts
function getCustomApiData(
  ruleKey: string,
  params?: CustomApiParams
): Promise<{ code: number; data: CustomApiResponse; message: string }>
```

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| ruleKey | `string` | 是 | 后台配置的接口标识（rule_key） |
| params | `CustomApiParams` | 否 | SQL模板中定义的动态参数键值对 |

### CustomApiParams

```ts
interface CustomApiParams {
  [key: string]: string | number | undefined
}
```

### CustomApiResponse

```ts
interface CustomApiResponse {
  list: Record<string, any>[]    // 数据数组，字段由SQL决定
  total: number                  // 返回的总条数
  truncated?: boolean            // 数据是否被截断
  max_rows?: number              // 最大行数限制
}
```

### 响应结构

```json
{
  "code": 200,
  "data": {
    "list": [
      { "id": 1, "title": "文章标题", "inputtime": 1700000000 }
    ],
    "total": 1,
    "truncated": false
  },
  "message": "success"
}
```

## 错误处理

### 基础错误处理

```ts
try {
  const res = await getCustomApiData('category-content', { catid: 1 })
  // 成功处理
} catch (error: any) {
  // 常见错误场景：
  // - 接口标识不存在或已禁用
  // - 缺少必填参数
  // - 请求过于频繁（429）
  // - SQL执行失败
  console.error(error.message)
}
```

### Vue组件中的完整错误处理

```vue
<template>
  <div class="data-container">
    <!-- 加载中状态 -->
    <div v-if="loading" class="loading">加载中...</div>

    <!-- 错误状态 -->
    <div v-else-if="error" class="error-banner">
      <p class="error-message">{{ error }}</p>
      <el-button type="primary" size="small" @click="retry">重试</el-button>
    </div>

    <!-- 空数据状态 -->
    <el-empty v-else-if="list.length === 0" description="暂无数据" />

    <!-- 正常数据 -->
    <el-table v-else :data="list">
      <el-table-column prop="id" label="ID" />
      <el-table-column prop="title" label="标题" />
    </el-table>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getCustomApiData } from '@/api/customapi'

const list = ref([])
const loading = ref(false)
const error = ref('')

const loadData = async () => {
  loading.value = true
  error.value = ''

  try {
    const res = await getCustomApiData('latest-content', { status: 1 })
    list.value = res.data.list
  } catch (err: any) {
    const msg = err?.response?.data?.message || err?.message || '请求失败'
    error.value = msg
    ElMessage.error(msg)
  } finally {
    loading.value = false
  }
}

const retry = () => {
  loadData()
}

onMounted(() => loadData())
</script>

<style scoped>
.error-banner {
  padding: 16px;
  background: #fef0f0;
  border: 1px solid #fbc4c4;
  border-radius: 4px;
  text-align: center;
}

.error-message {
  color: #f56c6c;
  margin: 0 0 12px;
}
</style>
```

### 常见错误场景及处理

| 错误场景 | HTTP状态码 | 错误信息示例 | 建议处理 |
|---------|-----------|-------------|---------|
| 接口不存在/已禁用 | 200 | "未找到对应的接口规则或规则已禁用" | 提示用户联系管理员 |
| 缺少必填参数 | 200 | "缺少必填参数: catid" | 检查传入参数是否完整 |
| 请求过于频繁 | 429 | "请求过于频繁，请稍后再试" | 增加请求间隔或使用防抖/节流 |
| SQL执行失败 | 200 | "数据查询失败" | 后台检查SQL配置是否正确 |
| 接口标识格式错误 | 200 | "接口标识格式不合法" | 检查 ruleKey 是否只含字母数字中划线 |

### 请求频率限制处理

```ts
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import { getCustomApiData } from '@/api/customapi'

const retryCount = ref(0)
const maxRetries = 2

const fetchWithRetry = async (ruleKey: string, params?: Record<string, any>) => {
  try {
    const res = await getCustomApiData(ruleKey, params)
    retryCount.value = 0
    return res.data
  } catch (err: any) {
    const msg = err?.response?.data?.message || err?.message || ''

    // 429限流：等待后重试
    if (err?.response?.status === 429 || msg.includes('请求过于频繁')) {
      if (retryCount.value < maxRetries) {
        retryCount.value++
        const delay = retryCount.value * 2000
        ElMessage.warning(`请求过于频繁，${delay / 1000}秒后重试（第${retryCount.value}次）`)
        await new Promise((resolve) => setTimeout(resolve, delay))
        return fetchWithRetry(ruleKey, params)
      }
      ElMessage.error('请求过于频繁，请稍后再试')
      throw err
    }

    throw err
  }
}
```

## 实际使用示例

### 示例1：文章列表页

```vue
<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getCustomApiData } from '@/api/customapi'

const articles = ref([])
const page = ref(1)
const loading = ref(false)

const loadArticles = async (status = 1) => {
  loading.value = true
  try {
    const res = await getCustomApiData('latest-content', { status })
    articles.value = res.data.list
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

onMounted(() => loadArticles())
</script>
```

### 示例2：分类内容页（带路由参数）

```vue
<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { getCustomApiData } from '@/api/customapi'

const route = useRoute()
const items = ref([])

const loadByCategory = async () => {
  const catid = Number(route.params.id)
  try {
    const res = await getCustomApiData('category-content', { catid })
    items.value = res.data.list
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => loadByCategory())
</script>
```

### 示例3：搜索页

```vue
<script setup lang="ts">
import { ref } from 'vue'
import { getCustomApiData } from '@/api/customapi'

const keyword = ref('')
const results = ref([])

const search = async () => {
  if (!keyword.value) return
  try {
    const res = await getCustomApiData('search-content', {
      keyword: `%${keyword.value}%`
    })
    results.value = res.data.list
  } catch (error) {
    console.error(error)
  }
}
</script>
```

## 注意事项

1. **接口标识由后台配置**：前端只负责调用，具体的SQL查询逻辑在后台管理界面配置
2. **参数白名单**：只有SQL模板中声明的参数才会被传递，未声明的参数会被自动过滤
3. **速率限制**：同一IP同一接口60秒内最多60次请求，超限返回429
4. **数据行数限制**：后台可限制每个接口的最大返回行数（默认1000，最大5000）
5. **字段脱敏**：返回结果中的 password/salt/token/secret 等敏感字段会被自动移除
6. **缓存**：后台开启缓存的接口会自动缓存结果，减少数据库压力

## Demo页面

访问 `/module/customapi/custom-api-demo` 可查看实时交互Demo，包含4个示例的在线调用演示和可复制的代码片段。
