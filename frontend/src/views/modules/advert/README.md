# 广告展示模块

## 模块介绍

广告展示模块负责在前台页面展示广告内容，支持多种广告类型（图片广告、文字广告、自定义广告）。

## 文件结构

```
advert/
└── AdvertList.vue    # 广告列表页面
```

## 功能特性

1. **广告展示**：支持图片广告、文字广告、自定义 HTML 广告
2. **分类展示**：按广告位展示不同类型的广告
3. **点击统计**：记录广告点击次数
4. **模块检测**：自动检测模块是否安装，未安装显示友好提示
5. **响应式设计**：适配不同屏幕尺寸

## 路由配置

- **路由路径**：`/advert`
- **路由名称**：`AdvertList`
- **组件位置**：`frontend/src/views/modules/advert/AdvertList.vue`

## API 接口

| 接口 | 方法 | 说明 |
|------|------|------|
| `/advert/all` | GET | 获取所有广告 |
| `/advert/click/:id` | POST | 记录广告点击 |

## 数据结构

### 广告对象

```typescript
interface Advert {
  id: number;           // 广告ID
  title: string;        // 广告标题
  type: 'image' | 'text' | 'custom';  // 广告类型
  content: string;      // 广告内容（图片URL/文字/HTML）
  link?: string;        // 广告链接
  description?: string; // 广告描述
  position_id?: number; // 广告位ID
  status: number;       // 状态
}
```

## 使用方法

### 路由跳转

```typescript
// 在其他组件中跳转到广告列表
this.$router.push('/advert')

// 或使用 router-link
<router-link to="/advert">广告展示</router-link>
```

### 组件引入

```typescript
import AdvertList from '@/views/modules/advert/AdvertList.vue'

// 在路由中使用
{
  path: '/advert',
  name: 'AdvertList',
  component: () => import('@/views/modules/advert/AdvertList.vue')
}
```

## 样式说明

- 使用 scoped 样式避免样式污染
- 卡片圆角：`8px`
- 图片高度：`200px`
- 网格布局：`repeat(auto-fill, minmax(300px, 1fr))`
- 悬停效果：`translateY(-4px)` + `box-shadow`

## 模块依赖

- 后端插件：`advert`
- API 服务：无需额外依赖

## 更新日志

### v1.0.0 (2026-05)

- 初始版本
- 支持广告列表展示
- 支持多种广告类型
- 集成点击统计功能
- 添加模块卸载检测
