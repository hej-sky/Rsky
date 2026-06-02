# 友情链接模块 - 前端 Demo 使用说明

## 目录结构

```
friendlink/
├── FriendlinkList.vue    # 旧版友链展示页（保留）
├── README.md             # 旧版文档（保留）
└── demo/
    ├── FriendlinkDemo.vue    # 主交互Demo（4个场景）
    ├── api.ts                # API 封装
    ├── types.ts              # TypeScript 类型定义
    └── README.md             # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/friendlink/friendlink-demo`

## 可用 API 一览

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getAllFriendlinks()` | GET | `/friendlink/all` | 获取所有启用友链（无分页） |
| `getFriendlinkDetail(id)` | GET | `/friendlink/detail/{id}` | 获取友链详情 |
| `getFriendlinkCategories()` | GET | `/friendlink/category/all` | 获取所有友链分类 |
| `getFriendlinkByCategory(id)` | GET | `/friendlink/getByCategory?category_id=` | 按分类ID获取友链 |
| `groupFriendlinksByCategory(links, cats)` | 工具方法 | - | 自动按分类分组（推荐） |

## 数据结构

```ts
// 友情链接
interface Friendlink {
  id: number
  name: string         // 网站名称
  url: string          // 网站地址
  logo?: string        // LOGO 图片
  description?: string
  category_id?: number
  category?: FriendlinkCategory  // 预加载
  sort: number
  status: number       // 1=启用, 0=禁用
}

// 友链分类
interface FriendlinkCategory {
  id: number
  name: string
  description?: string
  sort: number
  status: number
}
```

## 4 大演示场景

### 场景① 获取所有友链

```ts
import { getAllFriendlinks } from '@/views/modules/friendlink/demo/api'

const links = ref<Friendlink[]>([])
const load = async () => {
  const res = await getAllFriendlinks()
  links.value = res.data
}
```

### 场景② 获取友链详情

```ts
import { getFriendlinkDetail } from '@/views/modules/friendlink/demo/api'
const res = await getFriendlinkDetail(1)
```

### 场景③ 按分类查询

```ts
import { getFriendlinkByCategory } from '@/views/modules/friendlink/demo/api'

const res = await getFriendlinkByCategory(1)  // 分类ID
```

### 场景④ 按分类自动分组（推荐用于"合作伙伴"页）

```ts
import {
  getAllFriendlinks,
  getFriendlinkCategories,
  groupFriendlinksByCategory,
} from '@/views/modules/friendlink/demo/api'

// 并行请求提升性能
const [linksRes, catsRes] = await Promise.all([
  getAllFriendlinks(),
  getFriendlinkCategories(),
])

// 工具方法自动分组
const groups = groupFriendlinksByCategory(linksRes.data, catsRes.data)

// groups 结构：
// [
//   { category: { id: 1, name: '合作伙伴' }, links: [...] },
//   { category: { id: 2, name: '客户案例' }, links: [...] },
//   { category: null, links: [...] }   // 未分类
// ]
```

## 业务场景示例

### "合作伙伴"页面完整代码

```vue
<template>
  <div class="partners-page">
    <h1>合作伙伴</h1>
    <div v-for="group in groups" :key="group.category?.id || 0" class="group">
      <h2>{{ group.category?.name || '其他' }}</h2>
      <div class="grid">
        <a
          v-for="link in group.links"
          :key="link.id"
          :href="link.url"
          target="_blank"
          rel="noopener"
          class="link-card"
        >
          <img v-if="link.logo" :src="link.logo" :alt="link.name" />
          <div v-else class="placeholder">{{ link.name[0] }}</div>
          <div class="info">
            <h4>{{ link.name }}</h4>
            <p>{{ link.description }}</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import {
  getAllFriendlinks,
  getFriendlinkCategories,
  groupFriendlinksByCategory,
} from '@/views/modules/friendlink/demo/api'

const groups = ref([])

onMounted(async () => {
  const [linksRes, catsRes] = await Promise.all([
    getAllFriendlinks(),
    getFriendlinkCategories(),
  ])
  groups.value = groupFriendlinksByCategory(linksRes.data, catsRes.data)
})
</script>
```

### 友链 Logo 加载失败处理

```vue
<img :src="link.logo" @error="onError" />

<script setup>
const onError = (e: Event) => {
  const img = e.target as HTMLImageElement
  img.style.display = 'none'  // 隐藏破图
  // 或 img.src = '/default-logo.svg'  // 显示默认图
}
</script>
```

## 注意事项

1. **外链安全**：友链跳转时建议加 `rel="noopener"` 防止新页面篡改来源页
2. **LOGO 兜底**：所有友链都应有 logo 加载失败的兜底（默认图/首字母）
3. **性能优化**：友链和分类数据一般不常变，建议加缓存或使用 keepalive
4. **新窗口打开**：友链一律 `target="_blank"`，不占用本站导航
