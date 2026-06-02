# 内容模块 - 前端 Demo 使用说明

## 目录结构

```
content/
└── demo/
    ├── ContentDemo.vue    # 主交互Demo（4个场景）
    ├── api.ts             # API 封装（推荐导入使用）
    ├── types.ts           # TypeScript 类型定义
    └── README.md          # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/content/content-demo`

## API 速查

### 内容相关

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getContentList(params)` | GET | `/content/list` | 基础内容列表 |
| `getContentListWithAccess(params)` | GET | `/content/list-with-access` | 带权限检查的列表 |
| `getContentDetail(id)` | GET | `/content/detail/{id}` | 内容详情（ID或slug） |
| `checkContentAccess(id)` | GET | `/content/{id}/check-access` | 检查访问权限 |
| `getAllContents()` | GET | `/content/all` | 全部已发布内容（无分页） |

### 栏目相关

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getContentCategories()` | GET | `/content/category/all` | 全部启用栏目（扁平） |
| `getContentCategoryTree()` | GET | `/content/category/tree` | 栏目树（带children） |

### API 输出规则

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getContentByRule(key, params)` | GET | `/api/content/output/{key}` | 按规则获取列表 |
| `getContentDetailByRule(key, id, fields)` | GET | `/api/content/output/{key}?id=&fields=` | 按规则获取详情 |
| `getContentByRuleRest(key, id?, params)` | GET | `/api/content/output/{key}/{id?}` | RESTful 风格 |

## 核心代码模式

### 模式 1：分页列表 + 筛选

```ts
import { getContentList } from '@/views/modules/content/demo/api'
import type { Content } from '@/views/modules/content/demo/types'

const list = ref<Content[]>([])
const total = ref(0)
const page = ref(1)
const limit = ref(10)
const keyword = ref('')
const catid = ref<number | undefined>()

const load = async () => {
  const res = await getContentList({
    page: page.value,
    limit: limit.value,
    keyword: keyword.value,
    catid: catid.value,
  })
  list.value = res.data.list
  total.value = res.data.total
}

watch([page, limit], load)
```

### 模式 2：同时支持 ID 和 slug 详情

```ts
// 路由参数 :id，可能是数字或字符串
import { useRoute } from 'vue-router'
import { getContentDetail } from '@/views/modules/content/demo/api'

const route = useRoute()
const detail = ref(null)

const load = async () => {
  const id = String(route.params.id)
  // 后端自动识别数字ID或slug
  const res = await getContentDetail(id)
  detail.value = res.data
}
```

### 模式 3：访问权限检查（无权限/预览/完整内容）

```ts
import { checkContentAccess } from '@/views/modules/content/demo/api'
import { useUserStore } from '@/stores/user'
import { ElMessage } from 'element-plus'

const userStore = useUserStore()
const detail = ref(null)
const accessInfo = ref(null)

const load = async () => {
  const res = await checkContentAccess(id)
  accessInfo.value = res.data

  if (res.data.allowed) {
    // 有完整访问权限，正常展示
    detail.value = res.data.content
  } else if (res.data.preview?.allowed) {
    // 有预览权限，展示部分内容 + 引导登录/升级
    detail.value = res.data.preview_content
  } else {
    // 无权限，提示用户
    if (!userStore.isLoggedIn) {
      ElMessage.warning('请先登录')
    } else {
      ElMessage.warning('需要相应会员组权限')
    }
  }
}
```

### 模式 4：栏目树渲染

```ts
import { getContentCategoryTree } from '@/views/modules/content/demo/api'

const tree = ref([])

onMounted(async () => {
  const res = await getContentCategoryTree()
  tree.value = res.data
})
```

```vue
<template>
  <el-tree :data="tree" :props="{ label: 'name', children: 'children' }" />
</template>
```

### 模式 5：API 输出规则（最灵活）

```ts
// 后台配置 SQL 规则：
//   SELECT id, title, inputtime FROM rs_content WHERE status=1 ORDER BY id DESC LIMIT {{limit}}
// 规则标识: latest-content
import { getContentByRule } from '@/views/modules/content/demo/api'

const res = await getContentByRule('latest-content', { limit: 5 })
console.log(res.data.list)
```

## 数据结构

### Content（内容对象）

```ts
interface Content {
  id: number
  title: string
  subtitle?: string
  description?: string
  content: string              // HTML格式正文
  thumb?: string
  catid: number
  category?: Category          // 预加载的栏目
  status: number               // 1=发布, 0=草稿
  click?: number
  flag?: string                // 标志位：h=头条, r=推荐
  slug?: string
  tags?: string                // 逗号分隔
  inputtime?: number           // Unix时间戳
  updatetime?: number
  access_info?: ContentAccessInfo
}
```

### ContentAccessInfo

```ts
interface ContentAccessInfo {
  allowed: boolean             // 是否有完整权限
  reason: string               // 原因说明
  preview: {
    allowed: boolean           // 是否允许预览
    length: number             // 预览长度
  }
}
```

## 业务场景示例

### 场景：文章列表页

```vue
<template>
  <div class="article-list">
    <el-input v-model="keyword" @keyup.enter="reload" placeholder="搜索" />
    <el-button @click="reload">搜索</el-button>

    <div v-for="item in list" :key="item.id" class="article-card">
      <h3>
        <router-link :to="`/content/${item.slug || item.id}`">
          {{ item.title }}
        </router-link>
      </h3>
      <p>{{ item.description }}</p>
      <div class="meta">
        <span v-if="item.category">🏷 {{ item.category.name }}</span>
        <span>📅 {{ formatTime(item.inputtime) }}</span>
        <span>👁 {{ item.click || 0 }}</span>
      </div>
    </div>

    <el-pagination v-model:current-page="page" :total="total" :page-size="limit" />
  </div>
</template>
```

### 场景：带权限的内容详情

```vue
<template>
  <div v-if="hasAccess">
    <h1>{{ content.title }}</h1>
    <div v-html="content.content"></div>
  </div>
  <div v-else-if="canPreview">
    <h1>{{ content.title }}</h1>
    <p>{{ previewContent }}</p>
    <el-alert type="warning" title="登录后可查看完整内容" />
  </div>
  <div v-else>
    <el-alert type="error" title="需要相应权限" />
  </div>
</template>
```

## 错误处理

| 错误 | 场景 | 处理 |
|------|------|------|
| HTTP 403 | 内容模块未安装 | 显示"模块已卸载"提示 |
| HTTP 200 + code !== 200 | 业务错误 | `request` 拦截器自动弹 ElMessage |
| 详情 404 | 内容不存在/已删除 | 跳回列表页 |
| 权限不足 | 内容需要会员组 | 提示登录/升级 |

## 性能优化建议

1. **分页加载**：列表使用分页，避免一次拉取大量数据
2. **带权限列表**：`list-with-access` 接口会逐条检查权限，数据量大时较慢，按需使用
3. **缓存**：API 输出规则支持后台配置缓存，建议对不常变的数据启用
4. **懒加载**：详情页可使用 `defineAsyncComponent` 懒加载
