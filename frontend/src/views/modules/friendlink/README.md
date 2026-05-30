# 友情连接展示模块

## 模块介绍

友情连接展示模块负责在前台页面展示合作伙伴和友情网站，支持 LOGO 展示和链接跳转。

## 文件结构

```
friendlink/
└── FriendlinkList.vue    # 友情连接列表页面
```

## 功能特性

1. **连接展示**：展示所有已启用的友情连接
2. **LOGO 支持**：支持 LOGO 图片展示，无 LOGO 显示占位图标
3. **分类管理**：支持按分类展示友情连接
4. **外部跳转**：点击跳转到外部网站（新窗口打开）
5. **模块检测**：自动检测模块是否安装，未安装显示友好提示
6. **响应式设计**：适配不同屏幕尺寸

## 路由配置

- **路由路径**：`/friendlink`
- **路由名称**：`FriendlinkList`
- **组件位置**：`frontend/src/views/modules/friendlink/FriendlinkList.vue`

## API 接口

| 接口 | 方法 | 说明 |
|------|------|------|
| `/friendlink/all` | GET | 获取所有友情连接 |

## 数据结构

### 友情连接对象

```typescript
interface Friendlink {
  id: number;           // 连接ID
  category_id: number;  // 分类ID
  name: string;        // 网站名称
  url: string;         // 网站地址
  logo?: string;        // LOGO 图片
  description?: string; // 网站描述
  sort: number;        // 排序
  status: number;       // 状态
}
```

## 使用方法

### 路由跳转

```typescript
// 在其他组件中跳转到友情连接列表
this.$router.push('/friendlink')

// 或使用 router-link
<router-link to="/friendlink">合作伙伴</router-link>
```

### 组件引入

```typescript
import FriendlinkList from '@/views/modules/friendlink/FriendlinkList.vue'

// 在路由中使用
{
  path: '/friendlink',
  name: 'FriendlinkList',
  component: () => import('@/views/modules/friendlink/FriendlinkList.vue')
}
```

## 样式说明

- 使用 scoped 样式避免样式污染
- 卡片圆角：`8px`
- LOGO 尺寸：`60px × 60px`
- 网格布局：`repeat(auto-fill, minmax(250px, 1fr))`
- 悬停效果：`translateY(-2px)` + 边框高亮

## 模块依赖

- 后端插件：`friendlink`
- API 服务：无需额外依赖

## 更新日志

### v1.0.0 (2026-05)

- 初始版本
- 支持友情连接列表展示
- 支持 LOGO 和文字展示
- 集成外部链接跳转
- 添加模块卸载检测
