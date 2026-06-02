# 万能 API 插件 - 前端 Demo 使用说明

## 目录结构

```
customapi/
├── CustomApiDemo.vue                # 简易版 Demo（保留）
├── README.md                         # 旧版文档（保留）
└── demo/
    ├── CustomApiAdvancedDemo.vue    # 进阶版 Demo（5个场景）
    ├── api.ts                        # API 封装
    ├── types.ts                      # TypeScript 类型定义
    └── README.md                     # 本文档
```

## Demo 访问路径

- 简易版：`/module/customapi/custom-api-demo`
- 进阶版：`/module/customapi/custom-api-advanced-demo`

## 核心概念

万能 API 插件允许后台管理员通过 SQL 模板 + 规则标识（rule_key）暴露一个数据接口，
前端通过统一的 URL 调用，无需后端开发新接口。

### 工作流程

```
后台：编写 SQL 模板 → 设置 rule_key → 启用规则
         ↓
前端：调用 /custom-api/{rule_key} → 后台执行 SQL → 返回数据
```

### SQL 模板示例

```sql
-- 规则标识: latest-content
-- 模板:
SELECT id, title, inputtime
FROM rs_content
WHERE status = {{status|1}}
ORDER BY inputtime DESC
LIMIT {{limit|10}}
```

- `{{status|1}}` 表示参数 status 默认值为 1
- `{{limit|10}}` 表示参数 limit 默认值为 10

## 可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getCustomApiData(ruleKey, params)` | GET | `/custom-api/{ruleKey}` | 基础调用，返回完整响应 |
| `getCustomApiList(ruleKey, params)` | GET | `/custom-api/{ruleKey}` | 仅返回 data 字段 |
| `getCustomApiWithRetry(ruleKey, params, maxRetries)` | GET | `/custom-api/{ruleKey}` | 带重试机制 |

## 响应结构

```ts
interface CustomApiResponse {
  list: Record<string, any>[]    // 数据数组，字段由 SQL 决定
  total: number                  // 总条数
  truncated?: boolean            // 是否被截断
  max_rows?: number              // 最大行数限制
}
```

```json
{
  "code": 200,
  "data": {
    "list": [
      { "id": 1, "title": "...", "inputtime": 1700000000 }
    ],
    "total": 1,
    "truncated": false
  },
  "message": "success"
}
```

## 5 大演示场景

### 场景① 基础调用

```ts
import { getCustomApiData, getCustomApiList } from '@/views/modules/customapi/demo/api'

// 方式1：返回完整响应
const res = await getCustomApiData('latest-content')
console.log(res.data.list, res.data.total)

// 方式2：只取 data
const { list, total } = await getCustomApiList('latest-content')
```

### 场景② 动态参数

```ts
// 后台 SQL: WHERE catid = {{catid}}
const { list } = await getCustomApiList('category-content', {
  catid: 1,
  status: 1,
})
```

### 场景③ 防抖搜索

```ts
import { ref, watch, onUnmounted } from 'vue'

const keyword = ref('')
const results = ref([])
let timer: any = null

watch(keyword, (val) => {
  if (timer) clearTimeout(timer)
  timer = setTimeout(async () => {
    if (!val) return
    const { list } = await getCustomApiList('search-content', {
      keyword: `%${val}%`,
    })
    results.value = list
  }, 300)  // 300ms 防抖
})

onUnmounted(() => {
  if (timer) clearTimeout(timer)
})
```

### 场景④ 错误处理

```ts
import { ElMessage } from 'element-plus'

try {
  const res = await getCustomApiData('some-rule')
} catch (err: any) {
  const msg = err?.response?.data?.message || err?.message || ''
  const status = err?.response?.status

  if (status === 404) ElMessage.error('接口规则不存在或已禁用')
  else if (status === 429) ElMessage.warning('请求过于频繁，请稍后再试')
  else if (status === 403) ElMessage.error('无访问权限')
  else ElMessage.error(msg)
}
```

### 场景⑤ 自动重试

```ts
import { getCustomApiWithRetry } from '@/views/modules/customapi/demo/api'

// 遇到 429 自动等待 2 秒后重试，最多 2 次
const res = await getCustomApiWithRetry('latest-content', { limit: 10 }, 2)
```

## 注意事项

1. **接口标识由后台配置**：前端不写 SQL，只负责调用
2. **参数白名单**：只有 SQL 模板中声明的参数才会被处理
3. **速率限制**：同一 IP 同一接口 60 秒内最多 60 次请求
4. **数据行数限制**：默认 1000，最大 5000
5. **字段脱敏**：password/salt/token/secret 等敏感字段会被自动移除
6. **缓存**：后台可配置缓存，命中缓存的接口速度极快

## 最佳实践

| 场景 | 推荐 API |
|------|----------|
| 简单列表展示 | `getCustomApiList` |
| 搜索 + 防抖 | `getCustomApiList` + watch debounce |
| 高频调用 | `getCustomApiWithRetry`（带重试） |
| 需要完整响应 | `getCustomApiData`（带 code/message） |
