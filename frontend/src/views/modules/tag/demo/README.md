# 标签模块 - 前端 Demo 使用说明

## 目录结构

```
tag/
├── TagList.vue         # 旧版标签展示页（保留）
├── README.md           # 旧版文档（保留）
└── demo/
    ├── TagDemo.vue     # 主交互Demo
    ├── api.ts          # API 封装
    ├── types.ts        # TypeScript 类型定义
    └── README.md       # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/tag/tag-demo`

## 模块定位

**全局自定义标签管理**，用于管理站点全局变量，如：
- 联系电话：`[tag:phone]` → 400-123-4567
- 邮箱：`[tag:email]` → contact@example.com
- 公司名称：`[tag:company]` → XX科技有限公司
- 地址：`[tag:address]` → XX市XX区XX路XX号
- 备案号：`[tag:icp]` → 京ICP备12345678号

## 可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getAllTags()` | GET | `/tag/all` | 获取所有已启用标签 |
| `getTagDetail(id)` | GET | `/tag/detail/{id}` | 标签详情 |
| `getTagMap()` | GET | `/tag/getTagMap` | 标签字典（slug=>值） |
| `replaceTags(content)` | POST | `/tag/replaceAll` | 替换内容中的标签占位符 |

## 数据结构

```ts
interface Tag {
  id: number
  name: string           // 标签名称（如：联系电话、公司名称）
  slug: string           // 标签别名（用于 [tag:slug] 替换）
  description?: string   // 标签值（替换后的内容）
  status: number         // 1=启用, 0=禁用
  sort?: number
}
```

## 核心使用场景

### 场景① 获取所有标签

```ts
import { getAllTags } from '@/views/modules/tag/demo/api'

const tags = ref<Tag[]>([])
onMounted(async () => {
  const res = await getAllTags()
  tags.value = res.data
})
```

### 场景② 标签字典（用于内容渲染）

```ts
import { getTagMap } from '@/views/modules/tag/demo/api'

const tagMap = ref<Record<string, string>>({})
const load = async () => {
  const res = await getTagMap()
  tagMap.value = res.data
  // tagMap = { phone: '400-123-4567', company: 'XX科技有限公司', email: 'contact@example.com' }
}
```

### 场景③ 标签替换

```ts
import { replaceTags } from '@/views/modules/tag/demo/api'

// 将 [tag:slug] 替换为真实标签值
const raw = '联系电话：[tag:phone]，邮箱：[tag:email]'
const res = await replaceTags(raw)
console.log(res.data.content)  // "联系电话：400-123-4567，邮箱：contact@example.com"
```

### 场景④ 内容中自动替换

```vue
<template>
  <!-- 后端已经替换过 [tag:slug] -->
  <div v-html="content"></div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { replaceTags } from '@/views/modules/tag/demo/api'

const content = ref('')

onMounted(async () => {
  // 方式1：后端替换
  const res = await replaceTags('欢迎联系 [tag:phone] 或发送邮件到 [tag:email]')
  content.value = res.data.content
})
</script>
```

## 替换机制

### 语法格式

在内容中通过 `[tag:slug]` 占位符引用标签：

```html
联系电话：[tag:phone]
邮箱地址：[tag:email]
公司名称：[tag:company]
办公地址：[tag:address]
```

替换后：

```html
联系电话：400-123-4567
邮箱地址：contact@example.com
公司名称：XX科技有限公司
办公地址：XX市XX区XX路XX号
```

### 两种替换方式

| 方式 | API | 适用场景 |
|------|-----|----------|
| 后端替换 | `replaceTags(content)` | 单次内容渲染，无需缓存字典 |
| 前端替换 | `getTagMap()` + 字符串替换 | 已加载字典，避免重复请求 |

## 注意事项

1. **slug 唯一性**：slug 是占位符标识，后台应保证全局唯一
2. **替换失败兜底**：不存在的 `[tag:xxx]` 会被保留原样或替换为空
3. **缓存字典**：标签字典一般不常变，可缓存到 sessionStorage 减少请求
4. **敏感信息**：避免在标签中存储敏感信息（如密码、密钥）
