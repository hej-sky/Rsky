# 标签模块 - 前端 Demo 使用说明

## 目录结构

```
tag/
├── TagList.vue         # 旧版标签云页面（保留）
├── README.md           # 旧版文档（保留）
└── demo/
    ├── TagDemo.vue     # 主交互Demo（5个场景）
    ├── api.ts          # API 封装
    ├── types.ts        # TypeScript 类型定义
    └── README.md       # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/tag/tag-demo`

## 可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getAllTags()` | GET | `/tag/all` | 获取所有已启用标签 |
| `getTagDetail(id)` | GET | `/tag/detail/{id}` | 标签详情 |
| `getTagMap()` | GET | `/tag/getTagMap` | 标签字典（slug=>name） |
| `replaceTags(content)` | POST | `/tag/replaceAll` | 替换内容中的标签 |
| `getTagLevel(count)` | 工具方法 | - | 热度等级计算 |
| `getTagType(id)` | 工具方法 | - | 标签颜色类型 |

## 数据结构

```ts
interface Tag {
  id: number
  name: string           // 标签名称
  slug: string           // URL别名（用于SEO）
  description?: string
  count?: number         // 使用次数（关联内容数）
  status: number         // 1=启用, 0=禁用
  sort?: number
}
```

## 5 大演示场景

### 场景① 标签列表（标签云）

```ts
import { getAllTags } from '@/views/modules/tag/demo/api'

const tags = ref<Tag[]>([])
onMounted(async () => {
  const res = await getAllTags()
  tags.value = res.data
})
```

### 场景② 标签详情

```ts
import { getTagDetail } from '@/views/modules/tag/demo/api'
const res = await getTagDetail(1)
```

### 场景③ 标签字典（用于内容渲染）

```ts
import { getTagMap } from '@/views/modules/tag/demo/api'

const tagMap = ref<Record<string, string>>({})
const load = async () => {
  const res = await getTagMap()
  tagMap.value = res.data
  // tagMap = { vue: 'Vue', typescript: 'TypeScript' }
}
```

### 场景④ 标签替换

```ts
import { replaceTags } from '@/views/modules/tag/demo/api'

// 将 [tag:slug] 替换为真实标签名
const raw = '欢迎使用 [tag:vue] 和 [tag:php]'
const res = await replaceTags(raw)
console.log(res.data.content)  // "欢迎使用 Vue 和 PHP"
```

### 场景⑤ 标签云（带热度分级）

```vue
<template>
  <div class="tag-cloud">
    <el-tag
      v-for="tag in tags"
      :key="tag.id"
      :type="getTagType(tag.id)"
      :size="getTagSize(tag.count)"
      @click="goTag(tag)"
    >
      {{ tag.name }} <span class="count">({{ tag.count }})</span>
    </el-tag>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { getAllTags, getTagType, getTagSize } from '@/views/modules/tag/demo/api'

const tags = ref([])
onMounted(async () => {
  const res = await getAllTags()
  tags.value = res.data
})
</script>
```

## 业务场景示例

### 场景 1：内容列表带标签筛选

```vue
<template>
  <div>
    <!-- 标签筛选器 -->
    <div class="tag-filter">
      <el-tag
        v-for="tag in tags"
        :key="tag.id"
        :type="isActive(tag) ? 'primary' : 'info'"
        @click="toggleTag(tag)"
        style="cursor: pointer; margin: 4px;"
      >
        {{ tag.name }}
      </el-tag>
    </div>

    <!-- 内容列表 -->
    <div v-for="item in contents" :key="item.id" class="content-item">
      <h3>{{ item.title }}</h3>
      <div class="tags">
        <el-tag v-for="t in item.tags" :key="t" size="small" @click="goTag(t)">
          {{ t }}
        </el-tag>
      </div>
    </div>
  </div>
</template>
```

### 场景 2：内容详情中的标签替换

```vue
<template>
  <div class="article">
    <h1>{{ article.title }}</h1>
    <!-- 后端已经替换过 [tag:slug] -->
    <div v-html="article.content"></div>

    <!-- 关联的标签（点击筛选同类） -->
    <div class="related-tags">
      <el-tag
        v-for="t in article.tags"
        :key="t"
        @click="goTag(t)"
        style="cursor: pointer; margin-right: 8px;"
      >
        {{ t }}
      </el-tag>
    </div>
  </div>
</template>
```

### 场景 3：标签热度可视化

```ts
// 标签云按热度排序
const popularTags = computed(() => {
  return [...allTags.value]
    .filter((t) => t.count && t.count > 0)
    .sort((a, b) => (b.count || 0) - (a.count || 0))
    .slice(0, 10)
})

// 不同热度使用不同样式
const getTagSize = (count?: number) => {
  if (!count) return 'small'
  if (count > 100) return 'large'   // 高热度
  if (count > 50) return 'default'  // 中热度
  return 'small'                    // 低热度
}
```

## 标签替换机制

### 语法格式

在内容中通过 `[tag:slug]` 占位符引用标签：

```html
欢迎使用 [tag:vue] 和 [tag:typescript] 框架。
```

替换后：

```html
欢迎使用 Vue 和 TypeScript 框架。
```

### 两种替换方式

| 方式 | API | 适用场景 |
|------|-----|----------|
| 后端替换 | `replaceTags(content)` | 单次内容渲染，无需缓存字典 |
| 前端替换 | `getTagMap()` + 字符串替换 | 已加载字典，避免重复请求 |

## 注意事项

1. **slug 唯一性**：slug 是 URL 别名，后台应保证全局唯一
2. **热度数据**：count 字段由后台统计，可能有延迟
3. **跳转方式**：标签点击跳转到内容列表时，URL 参数建议使用 slug 而非 id（SEO友好）
4. **样式分级**：用 size/type 实现标签云的视觉差异
5. **缓存字典**：标签字典一般不常变，可缓存到 sessionStorage 减少请求
