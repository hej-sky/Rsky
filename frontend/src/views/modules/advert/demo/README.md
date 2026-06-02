# 广告模块 - 前端 Demo 使用说明

## 目录结构

```
advert/
└── demo/
    ├── AdvertDemo.vue    # 主交互Demo（4个场景）
    ├── api.ts            # API 封装（推荐导入使用）
    ├── types.ts          # TypeScript 类型定义
    └── README.md         # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/advert/advert-demo`

## 可用 API 一览

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getAllAdverts()` | GET | `/advert/all` | 获取所有已启用广告（无分页） |
| `getAdvertDetail(id)` | GET | `/advert/detail/{id}` | 获取广告详情 |
| `getAdvertBySlug(slug, type?)` | GET | `/advert/position?slug=&type=` | 按广告位 slug 获取广告 |
| `getAdvertsByPosition(id, type?)` | GET | `/advert/getByPosition?position_id=&type=` | 按广告位ID获取广告 |
| `recordAdvertClick(id)` | POST | `/advert/click/{id}` | 记录广告点击 |
| `getAllPositions()` | GET | `/advert/getPositions` | 获取所有广告位 |

## 数据结构

```ts
// 广告对象
interface Advert {
  id: number
  title: string
  type: 'image' | 'text' | 'custom'
  content: string          // 图片URL/文字/HTML
  link?: string            // 跳转链接
  description?: string
  position_id?: number
  status: number           // 1=启用, 0=禁用
  click_count?: number
}

// 广告位对象
interface AdvertPosition {
  id: number
  name: string
  slug?: string            // 唯一标识，前台用此查询
  width?: number
  height?: number
  status: number
}
```

## 4 大演示场景

### 场景① 获取所有广告

```ts
import { getAllAdverts } from '@/views/modules/advert/demo/api'

const adverts = ref<Advert[]>([])

const load = async () => {
  const res = await getAllAdverts()
  adverts.value = res.data
}
```

**适用场景**：
- 首页轮播广告展示
- 全站广告列表页面

### 场景② 按广告位查询

```ts
import { getAdvertBySlug } from '@/views/modules/advert/demo/api'

// 推荐：通过语义化 slug 查询
const res = await getAdvertBySlug('home-banner')
console.log(res.data.adverts)  // 该广告位下的所有广告

// 也可按类型过滤
const imageRes = await getAdvertBySlug('home-banner', 'image')
```

**适用场景**：
- 页面不同区块（顶部banner、侧边栏、底部）展示不同广告
- 后台灵活调整广告内容，前台无需改代码

### 场景③ 详情与点击统计

```ts
import { getAdvertDetail, recordAdvertClick } from '@/views/modules/advert/demo/api'

// 1. 获取详情
const res = await getAdvertDetail(1)

// 2. 用户点击时统计
const handleClick = async (ad: Advert) => {
  if (ad.link) {
    recordAdvertClick(ad.id).catch(() => {})  // 异步执行，不阻塞
    window.open(ad.link, '_blank')
  }
}
```

**注意**：
- 点击统计接口失败不应影响广告打开
- 建议用 `.catch(() => {})` 吞掉错误

### 场景④ 综合渲染（推荐使用）

根据 `type` 字段自动选择渲染方式：

```vue
<template>
  <div v-for="ad in adverts" :key="ad.id" @click="handleClick(ad)">
    <!-- 图片广告 -->
    <img v-if="ad.type === 'image'" :src="ad.content" :alt="ad.title" />
    <!-- 文字广告 -->
    <div v-else-if="ad.type === 'text'">
      <h4>{{ ad.title }}</h4>
      <p>{{ ad.description }}</p>
    </div>
    <!-- 自定义HTML -->
    <div v-else v-html="ad.content"></div>
  </div>
</template>
```

## 常见问题

### 1. 接口返回 403？

说明广告模块未安装。前台页面会显示"模块已卸载"提示。

### 2. 如何处理时间范围限制？

`start_time` / `end_time` 字段为 Unix 时间戳：
- `0` 表示不限制
- 否则需要在展示前判断：`Date.now() / 1000` 是否在范围内

### 3. 如何实现"广告无数据时降级"？

```ts
const res = await getAdvertBySlug('home-banner')
if (!res.data?.adverts?.length) {
  // 显示默认占位广告
  showFallbackAdvert()
}
```

## 错误处理

所有错误已被 `request` 拦截器统一处理：
- HTTP 401：自动跳转到登录页
- HTTP 200 + `code !== 200`：弹出错误提示
- 业务错误可通过 `try/catch` 捕获

```ts
try {
  const res = await getAdvertDetail(id)
  // 成功
} catch (e) {
  // 错误已被 ElMessage 提示，此处可加自定义处理
  console.warn('请求失败', e)
}
```
