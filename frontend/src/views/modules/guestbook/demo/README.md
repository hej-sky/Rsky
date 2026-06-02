# 留言模块 - 前端 Demo 使用说明

## 目录结构

```
guestbook/
├── Guestbook.vue        # 旧版留言页（保留）
└── demo/
    ├── GuestbookDemo.vue   # 主交互Demo（4个场景）
    ├── api.ts              # API 封装
    ├── types.ts            # TypeScript 类型定义
    └── README.md           # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/guestbook/guestbook-demo`

## 可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `submitGuestbook(params)` | POST | `/guestbook/add` | 提交留言 |
| `getGuestbookList(params)` | GET | `/guestbook/frontList` | 已审核留言列表（前台） |
| `getGuestbookDetail(id)` | GET | `/guestbook/detail/{id}` | 留言详情 |

## 数据结构

```ts
// 留言对象
interface Guestbook {
  id: number
  name: string                // 留言人姓名
  title?: string              // 留言主题
  bookmsg: string             // 留言内容
  contact?: string            // 联系方式
  booktime?: number           // 提交时间（Unix时间戳）
  ischeck?: number            // 0=未审核, 1=已审核
  ischeck_text?: string       // '已审核' / '未审核'
  reply?: string              // 管理员回复
}

// 提交参数（白名单）
interface GuestbookSubmitParams {
  name: string                // 必填
  title?: string
  bookmsg: string             // 必填
  contact?: string
}
```

## 4 大演示场景

### 场景① 提交留言（含表单校验）

```ts
import { submitGuestbook } from '@/views/modules/guestbook/demo/api'

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (!valid) return
    try {
      const res = await submitGuestbook({
        name: form.name,
        title: form.title,
        bookmsg: form.bookmsg,
        contact: form.contact,
      })
      ElMessage.success('提交成功')
    } catch (err) {
      // 错误已由拦截器处理
    }
  })
}
```

### 场景② 留言列表（分页）

```ts
import { getGuestbookList } from '@/views/modules/guestbook/demo/api'

const list = ref([])
const total = ref(0)
const page = ref(1)
const limit = ref(10)

const load = async () => {
  const res = await getGuestbookList({ page: page.value, limit: limit.value })
  list.value = res.data.list
  total.value = res.data.total
}
```

### 场景③ 留言详情

```ts
import { getGuestbookDetail } from '@/views/modules/guestbook/demo/api'
const res = await getGuestbookDetail(1)
```

### 场景④ 完整业务（防重复提交）

```ts
const submitting = ref(false)

const handleSubmit = async () => {
  if (submitting.value) return  // 防止重复提交
  submitting.value = true
  try {
    await submitGuestbook(form)
    await loadList()  // 提交后立即刷新列表
  } finally {
    submitting.value = false
  }
}
```

## 业务场景示例

### 留言板完整页面

```vue
<template>
  <div class="guestbook">
    <!-- 提交表单 -->
    <el-card title="提交留言">
      <el-form :model="form" :rules="rules" ref="formRef">
        <el-form-item label="姓名" prop="name">
          <el-input v-model="form.name" />
        </el-form-item>
        <el-form-item label="内容" prop="bookmsg">
          <el-input v-model="form.bookmsg" type="textarea" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" :loading="submitting" @click="onSubmit">
            提交
          </el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <!-- 留言列表 -->
    <el-card title="留言列表">
      <div v-for="item in list" :key="item.id" class="message">
        <div class="meta">
          <strong>{{ item.name }}</strong>
          <span>{{ formatTime(item.booktime) }}</span>
        </div>
        <p>{{ item.bookmsg }}</p>
        <div v-if="item.reply" class="reply">
          💬 {{ item.reply }}
        </div>
      </div>
      <el-pagination v-model:current-page="page" :total="total" :page-size="limit" />
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, type FormInstance } from 'element-plus'
import {
  submitGuestbook,
  getGuestbookList,
} from '@/views/modules/guestbook/demo/api'

const formRef = ref<FormInstance>()
const form = reactive({ name: '', bookmsg: '' })
const list = ref([])
const total = ref(0)
const page = ref(1)
const limit = ref(10)
const submitting = ref(false)

const onSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (!valid) return
    submitting.value = true
    try {
      await submitGuestbook(form)
      ElMessage.success('提交成功')
      formRef.value?.resetFields()
      loadList()
    } finally {
      submitting.value = false
    }
  })
}

const loadList = async () => {
  const res = await getGuestbookList({ page: page.value, limit: limit.value })
  list.value = res.data.list
  total.value = res.data.total
}

onMounted(loadList)
</script>
```

## 重要安全说明

### 1. 字段白名单

后端 `add()` 接口使用 `request()->only(['name', 'title', 'bookmsg', 'contact'])` 接收字段，
**ischeck/isread 等状态字段**由服务端控制，客户端无法伪造。

### 2. 默认未审核

新留言提交后 `ischeck=0`，需管理员审核后才会在前台列表展示。

### 3. IP 记录

后端会自动记录提交者 IP（`$data['ip'] = request()->ip()`），用于：
- 安全审计
- 防刷机制
- 异常排查

## 错误处理

| 场景 | HTTP 状态 | 处理建议 |
|------|----------|----------|
| 模块未安装 | 403 | 显示"留言功能暂不可用" |
| 内容为空 | 200 + code !== 200 | 提示"请输入留言内容" |
| 提交成功 | 200 | 提示"提交成功，等待审核" |

## 性能与体验建议

1. **防重复提交**：使用 `submitting` 状态标志位
2. **提交后自动清空**：调用 `formRef.value?.resetFields()`
3. **实时刷新**：提交成功后立即调用 `loadList()` 而非让用户手动刷新
4. **字符限制**：前端用 `maxlength` + `show-word-limit` 提前限制
5. **必填校验**：用 ElementPlus 的 `rules` 配合 `prop` 实现
