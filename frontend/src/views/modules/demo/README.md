# RskyCMS 前端 Demo 中心

## 📚 总览

本目录包含 **9 个插件** 的完整前端 Demo，每个插件都提供了详细的 API 调用示例、TypeScript 类型定义、使用文档。

| # | 插件 | Demo 路径 | 主要功能 |
|---|------|-----------|----------|
| 1 | 📢 广告模块 | [advert/demo](../advert/demo/README.md) | 广告位、广告展示、点击统计 |
| 2 | 📄 内容模块 | [content/demo](../content/demo/README.md) | 文章、栏目、API输出规则、权限 |
| 3 | 🔌 万能 API | [customapi/demo](../customapi/demo/README.md) | SQL 规则、防抖搜索、重试机制 |
| 4 | 🔗 友情链接 | [friendlink/demo](../friendlink/demo/README.md) | 友链列表、按分类分组 |
| 5 | 💬 留言模块 | [guestbook/demo](../guestbook/demo/README.md) | 提交留言、列表、详情 |
| 6 | 📃 单页模块 | [page/demo](../page/demo/README.md) | 关于我们、联系方式 |
| 7 | 🏷️ 标签模块 | [tag/demo](../tag/demo/README.md) | 全局变量、标签字典、占位符替换 |
| 8 | 💚 微信插件 | [wechat/demo](../wechat/demo/README.md) | OAuth 登录、JSSDK |
| 9 | ⚙️ 代码生成器 | [codegen/demo](../codegen/demo/README.md) | 配置管理、代码生成、卸载 |

## 🗂 标准结构

每个 `demo/` 目录都包含 4 个文件：

```
demo/
├── {Plugin}Demo.vue    # 主交互 Demo（多个演示场景）
├── api.ts              # API 封装函数（推荐直接导入）
├── types.ts            # TypeScript 类型定义
└── README.md           # 详细使用文档
```

## 🚀 快速开始

### 1. 启动前端

```bash
cd frontend
npm run dev
```

### 2. 访问 Demo

打开浏览器访问：
- **总入口**：`/module/demo/demo-index`
- **单个插件**：`/module/{plugin-code}/{plugin}-demo`

### 3. 复制代码到业务组件

```ts
// 1. 导入 API 函数
import { getContentList, getContentDetail } from '@/views/modules/content/demo/api'

// 2. 在组件中调用
const load = async () => {
  const res = await getContentList({ page: 1, limit: 10 })
  list.value = res.data.list
}
```

## 📖 使用流程

```
1. 找到对应插件的 README.md
   ↓
2. 找到合适的 API 文档
   ↓
3. 复制 api.ts 中的函数调用代码
   ↓
4. 复制 types.ts 中的类型定义
   ↓
5. 复制 README.md 中的完整业务示例
   ↓
6. 粘贴到业务组件中使用
```

## 💡 优势

- ✅ **完整的代码注释**：所有代码都有中文注释说明用途
- ✅ **可运行的 Demo**：每个 Demo 都是真实的交互页面，可点击操作
- ✅ **类型安全**：TypeScript 类型定义完整
- ✅ **统一规范**：所有插件的 API 封装遵循相同的模式
- ✅ **错误处理最佳实践**：每个 README 都列出常见错误及处理方式
- ✅ **业务场景示例**：每个 README 都提供完整的业务组件代码

## 🔧 添加新插件 Demo

如果将来添加了新插件，可按以下步骤创建 Demo：

1. 在 `frontend/src/views/modules/{new-plugin}/demo/` 目录下创建：
   - `{NewPlugin}Demo.vue`
   - `api.ts`
   - `types.ts`
   - `README.md`

2. 在 `DemoIndex.vue` 中添加新插件的卡片配置

3. 参照 `auto-routes.ts` 注册路由（或自动注册）
