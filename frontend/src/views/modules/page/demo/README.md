# 单页模块 - 前端 Demo 使用说明

## 目录结构

```
page/
├── PageDetail.vue         # 旧版单页详情（保留）
├── PageList.vue           # 旧版单页列表（保留）
└── demo/
    ├── PageDemo.vue       # 主交互Demo（4个场景）
    ├── api.ts             # API 封装
    ├── types.ts           # TypeScript 类型定义
    └── README.md          # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/page/page-demo`

## 可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getAllPages()` | GET | `/page/all` | 获取所有已启用单页（无分页） |
| `getPageList()` | GET | `/page/list` | 单页列表（与 all 接口相同） |
| `getPageDetail(id)` | GET | `/page/detail/{id}` | 单页详情（ID或slug） |
| `incrementPageView(id)` | POST | `/page/click/{id}` | 增加浏览量 |

## 数据结构

```ts
interface Page {
  id: number
  title: string                // 标题
  content: string              // HTML内容
  slug?: string                // SEO友好的别名
  catid: number                // 所属栏目
  keywords?: string            // SEO关键字
  description?: string         // SEO描述
  status: number               // 1=启用, 0=禁用
  click?: number               // 浏览量
  inputtime?: number           // 创建时间
  updatetime?: number          // 更新时间
}
```

## 4 大演示场景

### 场景① 获取所有单页（用于底部导航）

```ts
import { getAllPages } from '@/views/modules/page/demo/api'

const pages = ref<Page[]>([])

onMounted(async () => {
  const res = await getAllPages()
  pages.value = res.data
})
```

### 场景② 单页列表

```ts
import { getPageList } from '@/views/modules/page/demo/api'
const res = await getPageList()
```

### 场景③ 单页详情（同时支持ID和slug）

```ts
// 后端自动判断 is_numeric($id) 走ID查询，否则走slug
import { getPageDetail } from '@/views/modules/page/demo/api'

const r1 = await getPageDetail(1)              // 按ID
const r2 = await getPageDetail('about-us')     // 按slug
```

### 场景④ 完整业务：底部链接 + 详情页

```vue
<template>
  <!-- 底部链接 -->
  <footer>
    <router-link
      v-for="p in pages"
      :key="p.id"
      :to="`/page/show/${p.slug || p.id}`"
    >
      {{ p.title }}
    </router-link>
  </footer>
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

onMounted(() => {
  // 加载导航
  getAllPages().then(res => pages.value = res.data)
  // 加载当前页
  loadPage()
})

// 路由变化时重新加载
watch(() => route.params.id, loadPage)
</script>
```

## 业务场景示例

### 关于我们

```vue
<template>
  <div class="about-page">
    <h1>{{ page?.title }}</h1>
    <div v-html="page?.content"></div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { getPageDetail } from '@/views/modules/page/demo/api'

const route = useRoute()
const page = ref(null)

onMounted(async () => {
  // 假设路由为 /page/show/about-us
  const res = await getPageDetail(String(route.params.id))
  page.value = res.data
})
</script>
```

### 单页导航（侧边栏）

```vue
<template>
  <el-menu>
    <el-menu-item
      v-for="p in pages"
      :key="p.id"
      :index="String(p.id)"
      @click="goPage(p)"
    >
      {{ p.title }}
    </el-menu-item>
  </el-menu>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { getAllPages } from '@/views/modules/page/demo/api'

const router = useRouter()
const pages = ref([])

onMounted(async () => {
  const res = await getAllPages()
  pages.value = res.data
})

const goPage = (page: any) => {
  router.push(`/page/show/${page.slug || page.id}`)
}
</script>
```

## URL 设计建议

| 模式 | 示例 | 说明 |
|------|------|------|
| ID 模式 | `/page/show/1` | 简单，但 SEO 一般 |
| slug 模式 | `/page/show/about-us` | SEO 友好，推荐 |
| pagedir 模式 | `/page/about-us` | 更短，需要后端重写 |

## 注意事项

1. **后端自动判断**：详情接口根据 `is_numeric($id)` 自动决定走ID还是slug查询
2. **slug 唯一性**：建议后台对 slug 做唯一性约束，避免冲突
3. **404 处理**：详情不存在时返回错误，前台可跳转回首页或列表
4. **SEO 优化**：单页通常有较高 SEO 权重，建议每个单页都有 `keywords` 和 `description`
