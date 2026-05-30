# 标签云展示模块

## 模块介绍

标签云展示模块负责在前台页面展示内容标签，支持按热度排序和标签筛选功能。

## 文件结构

```
tag/
└── TagList.vue    # 标签云页面
```

## 功能特性

1. **标签展示**：以标签云形式展示所有标签
2. **热度排序**：支持按使用次数热度排序
3. **热门标签**：突出显示使用次数最多的标签
4. **多样化样式**：不同热度使用不同大小和颜色的标签
5. **标签筛选**：点击标签跳转到相关内容列表
6. **模块检测**：自动检测模块是否安装，未安装显示友好提示
7. **响应式设计**：适配不同屏幕尺寸

## 路由配置

- **路由路径**：`/tag`
- **路由名称**：`TagList`
- **组件位置**：`frontend/src/views/modules/tag/TagList.vue`

## API 接口

| 接口 | 方法 | 说明 |
|------|------|------|
| `/tag/all` | GET | 获取所有标签 |

## 数据结构

### 标签对象

```typescript
interface Tag {
  id: number;           // 标签ID
  name: string;        // 标签名称
  slug?: string;        // 标签别名（用于URL）
  count?: number;       // 使用次数
  status: number;       // 状态
}
```

## 使用方法

### 路由跳转

```typescript
// 在其他组件中跳转到标签云
this.$router.push('/tag')

// 或使用 router-link
<router-link to="/tag">标签云</router-link>
```

### 标签筛选

点击标签后会跳转到内容列表页面，带上标签参数：

```typescript
// 根据 slug 跳转
this.$router.push(`/content?tag=${tag.slug}`)

// 根据 ID 跳转
this.$router.push(`/content?tag_id=${tag.id}`)
```

### 组件引入

```typescript
import TagList from '@/views/modules/tag/TagList.vue'

// 在路由中使用
{
  path: '/tag',
  name: 'TagList',
  component: () => import('@/views/modules/tag/TagList.vue')
}
```

## 样式说明

- 使用 scoped 样式避免样式污染
- 标签支持多种类型：`'', 'success', 'info', 'warning', 'danger'`
- 标签大小根据热度：`small` < `default` < `large`
- 悬停效果：`transform: scale(1.1)` + 阴影
- 热门标签特殊样式：黄色高亮 + 较大尺寸

## 标签热度计算

```typescript
const getTagSize = (count: number) => {
  if (!count) return 'small'
  if (count > 100) return 'large'   // 高热度
  if (count > 50) return 'default'  // 中热度
  return 'small'                     // 低热度
}
```

## 模块依赖

- 后端插件：`tag`
- API 服务：无需额外依赖

## 更新日志

### v1.0.0 (2026-05)

- 初始版本
- 支持标签云展示
- 支持热度排序和热门标签
- 支持点击标签跳转筛选
- 添加模块卸载检测
