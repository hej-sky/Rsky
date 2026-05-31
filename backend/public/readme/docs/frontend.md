# Frontend 使用文档

RskyCMS Frontend 是基于 **Vue 3** + **TypeScript** + **Vite 5** + **Element Plus** 构建的现代化前端展示系统。

---

## 安装与配置

### 环境要求

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| Node.js | >= 18.0.0 | 推荐使用 LTS 版本 |
| npm | >= 9.0.0 | 或使用 pnpm / yarn |

### 安装依赖

进入 frontend 项目目录并安装依赖：

```bash
cd d:\gitee\rsky-cms\frontend
npm install
```

如果使用国内镜像加速安装：

```bash
npm config set registry https://registry.npmmirror.com
npm install
```

### 配置 API 地址

项目通过 `.env` 环境变量文件进行配置。

**开发环境配置（`.env.development`）**

```env
# 路由前缀
VITE_ROUTE_PREFIX=api/v1
# 基础路径
VITE_BASE_PATH=/app/
# API 基础地址
VITE_API_BASE_URL=http://localhost:8000/api/v1
# 代理目标地址
VITE_PROXY_TARGET=http://localhost:8000
# 应用环境
VITE_APP_ENV=development
```

**生产环境配置（`.env.production`）**

```env
# 路由前缀
VITE_ROUTE_PREFIX=api/v1
# 基础路径
VITE_BASE_PATH=/app/
VITE_API_BASE_URL=https://cms.rsky.cn/api/v1
# 代理目标地址
VITE_PROXY_TARGET=https://cms.rsky.cn
# 应用环境
VITE_APP_ENV=production
```

### 启动开发服务器

```bash
# 开发环境
npm run dev

# 测试环境
npm run dev:test

# 预览构建结果
npm run preview
npm run preview:prod
```

启动成功后，访问 `http://localhost:5173/app/`（端口可能因占用而自动变化）。

---

## 功能使用手册

### 用户系统

#### 注册

- 路径：`/register`
- 注册方式：用户名 + 密码注册
- 支持微信授权登录（需配置微信公众号）

```vue
<!-- 注册页面示例 -->
<template>
  <div class="register-page">
    <el-card class="register-card">
      <h2>用户注册</h2>
      <el-form :model="form" :rules="rules" ref="formRef" @submit.prevent="handleRegister">
        <el-form-item prop="username">
          <el-input v-model="form.username" placeholder="请输入用户名" />
        </el-form-item>
        <el-form-item prop="nickname">
          <el-input v-model="form.nickname" placeholder="请输入昵称（可选）" />
        </el-form-item>
        <el-form-item prop="password">
          <el-input v-model="form.password" type="password" placeholder="请输入密码" show-password />
        </el-form-item>
        <el-form-item prop="confirmPassword">
          <el-input v-model="form.confirmPassword" type="password" placeholder="请确认密码" show-password />
        </el-form-item>
        <el-form-item prop="email">
          <el-input v-model="form.email" placeholder="请输入邮箱（可选）" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleRegister" :loading="loading">注册</el-button>
        </el-form-item>
      </el-form>
      <div class="register-links">
        <router-link to="/login">已有账号？立即登录</router-link>
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { useUserStore } from '@/stores/user'

const router = useRouter()
const userStore = useUserStore()
const formRef = ref()
const loading = ref(false)

const form = reactive({
  username: '',
  nickname: '',
  password: '',
  confirmPassword: '',
  email: ''
})

const rules = {
  username: [
    { required: true, message: '请输入用户名', trigger: 'blur' },
    { min: 3, max: 20, message: '用户名长度为3-20个字符', trigger: 'blur' }
  ],
  password: [
    { required: true, message: '请输入密码', trigger: 'blur' },
    { min: 6, message: '密码至少6个字符', trigger: 'blur' }
  ],
  confirmPassword: [
    { required: true, message: '请确认密码', trigger: 'blur' },
    {
      validator: (_rule: any, value: string, callback: any) => {
        if (value !== form.password) {
          callback(new Error('两次输入的密码不一致'))
        } else {
          callback()
        }
      },
      trigger: 'blur'
    }
  ]
}

async function handleRegister() {
  await formRef.value.validate()
  loading.value = true
  try {
    await userStore.register({
      username: form.username,
      password: form.password,
      nickname: form.nickname,
      email: form.email
    })
    ElMessage.success('注册成功')
    router.push('/user')
  } catch (error) {
    ElMessage.error('注册失败')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.register-page {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: #f5f7fa;
}

.register-card {
  width: 400px;
  padding: 20px;

  h2 {
    text-align: center;
    margin-bottom: 24px;
  }
}

.register-links {
  text-align: center;
  margin-top: 16px;
}
</style>
```

#### 登录

- 路径：`/login`
- 登录方式：用户名 + 密码登录
- 支持微信授权登录

**微信登录逻辑说明：**

- 微信快捷登录按钮仅在微信浏览器中显示
- 快捷登录只显示按钮，不自动跳转授权页
- 网页授权开启后，微信浏览器中会自动跳转授权页
- 授权Scope从后端配置获取，不硬编码
- 非微信浏览器不显示任何微信相关按钮

```vue
<!-- 登录页面示例 -->
<template>
  <div class="login-page">
    <el-card class="login-card">
      <h2>用户登录</h2>
      <el-form :model="form" ref="formRef" @submit.prevent="handleLogin">
        <el-form-item>
          <el-input v-model="form.username" placeholder="请输入用户名" prefix-icon="User" />
        </el-form-item>
        <el-form-item>
          <el-input v-model="form.password" type="password" placeholder="请输入密码" prefix-icon="Lock" show-password />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleLogin" :loading="loading" style="width: 100%">登录</el-button>
        </el-form-item>
      </el-form>
      <div class="login-links">
        <router-link to="/register">没有账号？立即注册</router-link>
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { useUserStore } from '@/stores/user'

const router = useRouter()
const userStore = useUserStore()
const formRef = ref()
const loading = ref(false)

const form = reactive({
  username: '',
  password: ''
})

async function handleLogin() {
  loading.value = true
  try {
    await userStore.login(form.username, form.password)
    ElMessage.success('登录成功')
    router.push('/user')
  } catch (error) {
    ElMessage.error('登录失败，请检查用户名和密码')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.login-page {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: #f5f7fa;
}

.login-card {
  width: 400px;
  padding: 20px;

  h2 {
    text-align: center;
    margin-bottom: 24px;
  }
}

.login-links {
  text-align: center;
  margin-top: 16px;
}
</style>
```

#### 用户中心

- 路径：`/user`
- 功能：查看和修改用户信息、修改密码

```typescript
// 修改密码 API 调用示例
import request from '@/utils/request'

export function changePassword(data: { old_password: string; new_password: string }) {
  return request.post('/user/password', data)
}

// 更新用户信息 API 调用示例
export function updateUserInfo(data: { nickname?: string; email?: string; avatar?: string }) {
  return request.post('/user/update', data)
}
```

#### 密码修改

用户中心内置密码修改功能：

```vue
<template>
  <el-dialog v-model="visible" title="修改密码">
    <el-form :model="form" :rules="rules" ref="formRef">
      <el-form-item label="原密码" prop="old_password">
        <el-input v-model="form.old_password" type="password" show-password />
      </el-form-item>
      <el-form-item label="新密码" prop="new_password">
        <el-input v-model="form.new_password" type="password" show-password />
      </el-form-item>
      <el-form-item label="确认新密码" prop="confirm_password">
        <el-input v-model="form.confirm_password" type="password" show-password />
      </el-form-item>
    </el-form>
    <template #footer>
      <el-button @click="visible = false">取消</el-button>
      <el-button type="primary" @click="handleSubmit">确定</el-button>
    </template>
  </el-dialog>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

const visible = ref(false)
const formRef = ref()

const form = reactive({
  old_password: '',
  new_password: '',
  confirm_password: ''
})

const rules = {
  old_password: [{ required: true, message: '请输入原密码', trigger: 'blur' }],
  new_password: [
    { required: true, message: '请输入新密码', trigger: 'blur' },
    { min: 6, message: '密码至少6个字符', trigger: 'blur' }
  ],
  confirm_password: [
    { required: true, message: '请确认新密码', trigger: 'blur' },
    {
      validator: (_rule: any, value: string, callback: any) => {
        if (value !== form.new_password) {
          callback(new Error('两次输入的密码不一致'))
        } else {
          callback()
        }
      },
      trigger: 'blur'
    }
  ]
}

async function handleSubmit() {
  await formRef.value.validate()
  try {
    await request.post('/user/password', {
      old_password: form.old_password,
      new_password: form.new_password
    })
    ElMessage.success('密码修改成功')
    visible.value = false
  } catch (error) {
    ElMessage.error('密码修改失败')
  }
}
</script>
```

### 内容浏览

#### 文章列表

- 路径：`/module/content/list`
- 功能：展示文章列表，支持分页

```vue
<!-- 文章列表示例 -->
<template>
  <div class="content-list-page">
    <div class="list-header">
      <h2>文章列表</h2>
      <el-input v-model="keyword" placeholder="搜索文章" style="width: 300px" clearable @keyup.enter="handleSearch">
        <template #append>
          <el-button @click="handleSearch">搜索</el-button>
        </template>
      </el-input>
    </div>

    <div class="content-grid">
      <el-card v-for="item in list" :key="item.id" class="content-card" @click="goDetail(item.id)">
        <template #header>
          <h3>{{ item.title }}</h3>
        </template>
        <div class="content-meta">
          <span>分类：{{ item.category_name }}</span>
          <span>发布时间：{{ formatTime(item.create_time) }}</span>
        </div>
        <div class="content-summary">{{ item.description }}</div>
      </el-card>
    </div>

    <el-pagination
      v-model:current-page="page"
      v-model:page-size="size"
      :total="total"
      layout="prev, pager, next"
      @current-change="fetchData"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import request from '@/utils/request'

const router = useRouter()
const list = ref([])
const page = ref(1)
const size = ref(10)
const total = ref(0)
const keyword = ref('')

async function fetchData() {
  try {
    const params: any = { page: page.value, size: size.value }
    if (keyword.value) {
      params.keyword = keyword.value
    }
    const res = await request.get('/content/list', { params })
    list.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error('获取文章列表失败', error)
  }
}

function handleSearch() {
  page.value = 1
  fetchData()
}

function goDetail(id: number) {
  router.push(`/module/content/detail/${id}`)
}

function formatTime(time: string) {
  return new Date(time).toLocaleDateString()
}

onMounted(fetchData)
</script>

<style scoped lang="scss">
.content-list-page {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}

.content-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.content-card {
  cursor: pointer;
  transition: transform 0.2s;

  &:hover {
    transform: translateY(-4px);
  }
}

.content-meta {
  display: flex;
  gap: 16px;
  color: #999;
  font-size: 14px;
  margin-bottom: 12px;
}

.content-summary {
  color: #666;
  line-height: 1.6;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
```

#### 分类筛选

- 路径：`/module/content/list?category_id=xxx`
- 支持按分类过滤文章

```vue
<template>
  <div class="category-filter">
    <el-radio-group v-model="categoryId" @change="handleCategoryChange">
      <el-radio-button :label="0">全部</el-radio-button>
      <el-radio-button
        v-for="cat in categories"
        :key="cat.id"
        :label="cat.id"
      >
        {{ cat.name }}
      </el-radio-button>
    </el-radio-group>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import request from '@/utils/request'

const route = useRoute()
const router = useRouter()
const categories = ref([])
const categoryId = ref(Number(route.query.category_id) || 0)

async function fetchCategories() {
  try {
    const res = await request.get('/category/tree')
    categories.value = res.data
  } catch (error) {
    console.error('获取分类失败', error)
  }
}

function handleCategoryChange(id: number) {
  router.push({ query: { category_id: id || undefined } })
}

onMounted(fetchCategories)
</script>
```

#### 搜索

- 支持关键词搜索文章标题和内容
- 搜索框位于文章列表页头部

#### 文章详情

- 路径：`/module/content/detail/:id`
- 展示文章完整内容，包括标题、分类、发布时间、正文

```vue
<!-- 文章详情示例 -->
<template>
  <div class="content-detail-page">
    <el-card v-loading="loading">
      <template #header>
        <div class="detail-header">
          <h1>{{ content.title }}</h1>
          <div class="detail-meta">
            <span>分类：{{ content.category_name }}</span>
            <span>发布时间：{{ formatTime(content.create_time) }}</span>
            <span>浏览：{{ content.view_count }}</span>
          </div>
        </div>
      </template>
      <div class="detail-content" v-html="content.content"></div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import request from '@/utils/request'

const route = useRoute()
const loading = ref(true)
const content = ref<any>({})

async function fetchDetail() {
  loading.value = true
  try {
    const id = route.params.id
    const res = await request.get(`/content/detail/${id}`)
    content.value = res.data
  } finally {
    loading.value = false
  }
}

function formatTime(time: string) {
  return new Date(time).toLocaleString()
}

onMounted(fetchDetail)
</script>

<style scoped lang="scss">
.content-detail-page {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
}

.detail-header {
  h1 {
    margin-bottom: 16px;
    font-size: 28px;
  }
}

.detail-meta {
  display: flex;
  gap: 20px;
  color: #999;
  font-size: 14px;
}

.detail-content {
  line-height: 1.8;
  font-size: 16px;

  :deep(img) {
    max-width: 100%;
    height: auto;
  }
}
</style>
```

### 交互功能

#### 留言板

- 路径：`/module/guestbook/guestbook`
- 功能：用户提交留言，管理员审核后展示

```vue
<!-- 留言板示例 -->
<template>
  <div class="guestbook-page">
    <h2>留言板</h2>
    
    <!-- 留言表单 -->
    <el-card class="guestbook-form">
      <el-form :model="form" :rules="rules" ref="formRef" @submit.prevent="handleSubmit">
        <el-form-item label="昵称" prop="nickname">
          <el-input v-model="form.nickname" placeholder="请输入昵称" />
        </el-form-item>
        <el-form-item label="邮箱" prop="email">
          <el-input v-model="form.email" placeholder="请输入邮箱（选填）" />
        </el-form-item>
        <el-form-item label="留言内容" prop="content">
          <el-input v-model="form.content" type="textarea" :rows="4" placeholder="请输入留言内容" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSubmit" :loading="loading">提交留言</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <!-- 留言列表 -->
    <div class="guestbook-list">
      <el-card v-for="item in list" :key="item.id" class="guestbook-item">
        <div class="item-header">
          <strong>{{ item.nickname }}</strong>
          <span class="item-time">{{ formatTime(item.create_time) }}</span>
        </div>
        <div class="item-content">{{ item.content }}</div>
        <div v-if="item.reply" class="item-reply">
          <strong>回复：</strong>{{ item.reply }}
        </div>
      </el-card>
    </div>

    <el-pagination
      v-model:current-page="page"
      :total="total"
      layout="prev, pager, next"
      @current-change="fetchList"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

const formRef = ref()
const loading = ref(false)
const list = ref([])
const page = ref(1)
const total = ref(0)

const form = reactive({
  nickname: '',
  email: '',
  content: ''
})

const rules = {
  nickname: [{ required: true, message: '请输入昵称', trigger: 'blur' }],
  content: [{ required: true, message: '请输入留言内容', trigger: 'blur' }]
}

async function handleSubmit() {
  await formRef.value.validate()
  loading.value = true
  try {
    await request.post('/guestbook/add', form)
    ElMessage.success('留言提交成功，请等待审核')
    form.nickname = ''
    form.email = ''
    form.content = ''
    fetchList()
  } catch (error) {
    ElMessage.error('留言提交失败')
  } finally {
    loading.value = false
  }
}

async function fetchList() {
  try {
    const res = await request.get('/guestbook/frontList', { params: { page: page.value } })
    list.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error('获取留言列表失败', error)
  }
}

function formatTime(time: string) {
  return new Date(time).toLocaleString()
}

onMounted(fetchList)
</script>

<style scoped lang="scss">
.guestbook-page {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;

  h2 {
    margin-bottom: 24px;
  }
}

.guestbook-form {
  margin-bottom: 24px;
}

.guestbook-item {
  margin-bottom: 16px;
}

.item-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
}

.item-time {
  color: #999;
  font-size: 14px;
}

.item-content {
  line-height: 1.6;
  margin-bottom: 8px;
}

.item-reply {
  background: #f5f7fa;
  padding: 12px;
  border-radius: 4px;
  color: #666;
}
</style>
```

#### 信息反馈

- 路径：`/feedback-list`
- 功能：用户提交反馈，支持问卷类型

```typescript
// 反馈 API 调用示例
import request from '@/utils/request'

/** 提交反馈 */
export function submitFeedback(data: {
  title: string
  content: string
  type?: number
  contact?: string
}) {
  return request.post('/feedback/add', data)
}

/** 获取反馈列表 */
export function getFeedbackList(params: { page: number; size: number }) {
  return request.get('/feedback/frontList', { params })
}
```

#### 评论系统

- 评论内容与文章/页面关联
- 支持用户评论列表查看

### 单页展示

- 路径：`/module/page/detail/:id`
- 展示独立页面内容（关于我们、联系我们等）

```vue
<!-- 单页详情示例 -->
<template>
  <div class="page-detail">
    <el-card v-loading="loading">
      <h1>{{ pageData.title }}</h1>
      <div class="page-content" v-html="pageData.content"></div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import request from '@/utils/request'

const route = useRoute()
const loading = ref(true)
const pageData = ref<any>({})

async function fetchPage() {
  loading.value = true
  try {
    const id = route.params.id
    const res = await request.get(`/page/detail/${id}`)
    pageData.value = res.data
  } finally {
    loading.value = false
  }
}

onMounted(fetchPage)
</script>

<style scoped lang="scss">
.page-detail {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;

  h1 {
    margin-bottom: 24px;
    text-align: center;
  }
}

.page-content {
  line-height: 1.8;
}
</style>
```

---

## 主题定制

### Element Plus 主题定制方法

Element Plus 提供 CSS 变量实现主题定制，可通过覆盖 CSS 变量来修改主题色。

#### 方式一：全局 CSS 变量覆盖

在 `src/assets/styles/variables.scss` 中定义 CSS 变量：

```scss
:root {
  /* 主题色 */
  --el-color-primary: #409EFF;
  --el-color-primary-light-3: #79bbff;
  --el-color-primary-light-5: #a0cfff;
  --el-color-primary-light-7: #c6e2ff;
  --el-color-primary-light-8: #d9ecff;
  --el-color-primary-light-9: #ecf5ff;
  --el-color-primary-dark-2: #337ecc;

  /* 成功色 */
  --el-color-success: #67C23A;
  /* 警告色 */
  --el-color-warning: #E6A23C;
  /* 危险色 */
  --el-color-danger: #F56C6C;
  /* 信息色 */
  --el-color-info: #909399;
}
```

#### 方式二：SCSS 变量覆盖

使用 Element Plus 提供的 SCSS 变量进行深度定制：

```scss
// 在 main.ts 中引入自定义 SCSS
// import './assets/styles/element-variables.scss'

// src/assets/styles/element-variables.scss
@use "element-plus/theme-chalk/src/mixins/config.scss" as *;

// 覆盖 Element Plus 默认变量
$--color-primary: #409EFF !default;
$--color-success: #67C23A !default;
$--color-warning: #E6A23C !default;
$--color-danger: #F56C6C !default;
$--color-info: #909399 !default;

// 字体大小
$--font-size-base: 14px !default;
$--font-size-small: 12px !default;
$--font-size-large: 16px !default;

// 圆角
$--border-radius-base: 4px !default;
$--border-radius-small: 2px !default;
$--border-radius-round: 20px !default;
$--border-radius-circle: 100% !default;
```

在 `vite.config.ts` 中配置 SCSS 变量自动导入：

```typescript
// vite.config.ts
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  css: {
    preprocessorOptions: {
      scss: {
        additionalData: `@use "@/assets/styles/element-variables.scss" as *;`
      }
    }
  }
})
```

#### 方式三：动态主题切换

支持运行时动态切换主题：

```typescript
// src/utils/theme.ts

/** 主题配置接口 */
interface ThemeConfig {
  primaryColor: string
  successColor: string
  warningColor: string
  dangerColor: string
  borderRadius: string
  fontSize: string
}

/** 默认主题配置 */
const defaultTheme: ThemeConfig = {
  primaryColor: '#409EFF',
  successColor: '#67C23A',
  warningColor: '#E6A23C',
  dangerColor: '#F56C6C',
  borderRadius: '4px',
  fontSize: '14px'
}

/** 应用主题 */
export function applyTheme(config: Partial<ThemeConfig>) {
  const theme = { ...defaultTheme, ...config }
  const root = document.documentElement

  // 设置 CSS 变量
  root.style.setProperty('--el-color-primary', theme.primaryColor)
  root.style.setProperty('--el-color-success', theme.successColor)
  root.style.setProperty('--el-color-warning', theme.warningColor)
  root.style.setProperty('--el-color-danger', theme.dangerColor)
  root.style.setProperty('--el-border-radius-base', theme.borderRadius)
  root.style.setProperty('--el-font-size-base', theme.fontSize)

  // 保存到本地存储
  localStorage.setItem('theme', JSON.stringify(theme))
}

/** 获取当前主题 */
export function getCurrentTheme(): ThemeConfig {
  const saved = localStorage.getItem('theme')
  if (saved) {
    return JSON.parse(saved)
  }
  return defaultTheme
}
```

使用示例：

```vue
<template>
  <div class="theme-switcher">
    <el-color-picker v-model="primaryColor" @change="changePrimaryColor" />
    <el-button @click="resetTheme">重置主题</el-button>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { applyTheme, getCurrentTheme } from '@/utils/theme'

const primaryColor = ref(getCurrentTheme().primaryColor)

function changePrimaryColor(color: string) {
  applyTheme({ primaryColor: color })
}

function resetTheme() {
  applyTheme({})
  primaryColor.value = '#409EFF'
}
</script>
```

### CSS 变量覆盖

直接在组件样式中覆盖 CSS 变量：

```vue
<style scoped>
.my-component {
  --el-button-padding-vertical: 10px;
  --el-button-padding-horizontal: 20px;
  --el-border-radius-base: 6px;
}
</style>
```

### 自定义主题示例

```vue
<!-- 自定义卡片主题示例 -->
<template>
  <el-card class="custom-card">
    <template #header>
      <div class="custom-card-header">
        <h3>{{ title }}</h3>
      </div>
    </template>
    <div class="custom-card-body">
      <slot></slot>
    </div>
  </el-card>
</template>

<script setup lang="ts">
defineProps<{ title: string }>()
</script>

<style scoped lang="scss">
.custom-card {
  --el-card-border-color: var(--el-color-primary-light-7);
  --el-card-border-radius: 8px;
  
  border-radius: var(--el-card-border-radius);
  box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.1);
  transition: box-shadow 0.3s;

  &:hover {
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.15);
  }
}

.custom-card-header {
  h3 {
    margin: 0;
    color: var(--el-color-primary);
  }
}

.custom-card-body {
  padding: 16px;
}
</style>
```

---

## 开发指南

### 项目结构

```
frontend/
├── public/                  # 静态资源（不会被 Vite 处理）
├── src/
│   ├── assets/             # 项目资源（会被 Vite 处理）
│   ├── composables/        # 组合式函数
│   │   └── useFeedbackDict.ts   # 反馈字典组合函数
│   ├── config/             # 配置文件
│   │   └── index.ts        # 全局配置（API地址等）
│   ├── constants/          # 常量定义
│   │   └── feedback-dict.ts    # 反馈字典常量
│   ├── router/             # 路由配置
│   │   ├── auto-routes.ts      # 自动路由生成器
│   │   ├── debug.ts            # 路由调试工具
│   │   └── index.ts            # 路由入口
│   ├── stores/             # 状态管理（Zustand-Vue）
│   │   ├── index.ts            # Store 入口
│   │   └── user.ts             # 用户状态
│   ├── utils/              # 工具函数
│   │   ├── request.ts          # HTTP 请求封装
│   │   └── tag.ts              # 标签工具函数
│   ├── views/              # 页面组件
│   │   ├── components/         # 公共组件
│   │   │   └── NavSubMenu.vue  # 导航子菜单组件
│   │   ├── modules/            # 模块页面（自动路由）
│   │   │   ├── advert/         # 广告模块
│   │   │   ├── content/        # 内容模块
│   │   │   ├── feedback/       # 反馈模块
│   │   │   ├── friendlink/     # 友情链接模块
│   │   │   ├── guestbook/      # 留言模块
│   │   │   ├── page/           # 单页模块
│   │   │   ├── survey/         # 问卷模块
│   │   │   └── tag/            # 标签模块
│   │   ├── Home.vue            # 首页
│   │   ├── Login.vue           # 登录页
│   │   ├── Register.vue        # 注册页
│   │   ├── UserCenter.vue      # 用户中心
│   │   ├── NotFound.vue        # 404页面
│   │   └── RouteTest.vue       # 路由测试页（开发环境）
│   ├── App.vue             # 根组件
│   ├── main.ts             # 应用入口
│   └── vite-env.d.ts       # Vite 环境变量类型声明
├── .env.development        # 开发环境变量
├── .env.production         # 生产环境变量
├── index.html              # HTML 入口
├── package.json            # 项目依赖
├── tsconfig.json           # TypeScript 配置
└── vite.config.ts          # Vite 配置
```

### 组件开发

#### 基础组件示例

```vue
<!-- src/views/components/ContentCard.vue -->
<template>
  <el-card class="content-card" @click="handleClick">
    <template #header>
      <div class="card-header">
        <h3>{{ title }}</h3>
        <el-tag v-if="category" size="small">{{ category }}</el-tag>
      </div>
    </template>
    <div class="card-body">
      <p>{{ summary }}</p>
    </div>
    <div class="card-footer">
      <span class="time">{{ formatTime(publishTime) }}</span>
      <span class="views">浏览 {{ viewCount }}</span>
    </div>
  </el-card>
</template>

<script setup lang="ts">
import { computed } from 'vue'

/** 组件属性定义 */
interface Props {
  title: string
  summary: string
  category?: string
  publishTime: string
  viewCount?: number
  id?: number
}

/** 组件事件定义 */
interface Emits {
  (e: 'click', id: number): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()

function formatTime(time: string) {
  return new Date(time).toLocaleDateString()
}

function handleClick() {
  if (props.id) {
    emit('click', props.id)
  }
}
</script>

<style scoped lang="scss">
.content-card {
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;

  &:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;

  h3 {
    margin: 0;
    font-size: 16px;
  }
}

.card-body {
  p {
    color: #666;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
}

.card-footer {
  display: flex;
  justify-content: space-between;
  color: #999;
  font-size: 12px;
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid #eee;
}
</style>
```

#### 使用组合式函数

```typescript
// src/composables/useFeedbackDict.ts
import { feedbackTypes } from '@/constants/feedback-dict'

/** 获取反馈类型字典 */
export function useFeedbackDict() {
  function getTypeLabel(type: number): string {
    return feedbackTypes[type]?.label || '未知'
  }

  function getTypeColor(type: number): string {
    return feedbackTypes[type]?.color || ''
  }

  return {
    feedbackTypes,
    getTypeLabel,
    getTypeColor
  }
}
```

使用示例：

```vue
<script setup lang="ts">
import { useFeedbackDict } from '@/composables/useFeedbackDict'

const { feedbackTypes, getTypeLabel, getTypeColor } = useFeedbackDict()

console.log(getTypeLabel(1)) // 输出：功能建议
console.log(getTypeColor(1)) // 输出：success
</script>
```

### 路由系统（自动路由）

前台路由采用**自动路由**机制，通过文件系统扫描自动生成路由配置。

#### 命名规范

| 文件位置 | 生成路径 | 示例 |
| :--- | :--- | :--- |
| `views/Home.vue` | `/` | 首页 |
| `views/Login.vue` | `/login` | 登录页（手动注册） |
| `views/Register.vue` | `/register` | 注册页（手动注册） |
| `views/UserCenter.vue` | `/user` | 用户中心（手动注册） |
| `views/modules/content/ContentList.vue` | `/module/content/list` | 内容列表 |
| `views/modules/content/ContentDetail.vue` | `/module/content/detail` | 内容详情 |
| `views/modules/page/PageList.vue` | `/module/page/list` | 单页列表 |
| `views/modules/guestbook/Guestbook.vue` | `/module/guestbook/guestbook` | 留言板 |

#### 自动路由生成器

```typescript
// src/router/auto-routes.ts 核心逻辑
import type { RouteRecordRaw } from 'vue-router'

interface AutoRouteOptions {
  debug?: boolean
  modulePrefix?: string
  excludeFiles?: string[]
}

/**
 * 生成自动路由
 * 扫描 views 目录下的 .vue 文件，自动生成路由配置
 */
export function generateAutoRoutes(options: AutoRouteOptions = {}): RouteRecordRaw[] {
  const {
    debug = false,
    modulePrefix = 'module',
    excludeFiles = []
  } = options

  // 使用 Vite 的 import.meta.glob 动态导入
  const modules = import.meta.glob('../views/**/*.vue')
  
  const routes: RouteRecordRaw[] = []

  for (const path in modules) {
    // 解析文件路径
    const match = path.match(/\/views\/(.+)\.vue$/)
    if (!match) continue

    const relativePath = match[1]
    const parts = relativePath.split('/')
    const componentName = parts[parts.length - 1]

    // 过滤排除的文件
    if (excludeFiles.includes(componentName)) continue

    // 生成路由路径
    let routePath: string
    let name: string

    if (parts.includes('modules')) {
      // 模块路由：/module/{模块代码}/{组件名}
      const moduleIndex = parts.indexOf('modules')
      const moduleName = parts[moduleIndex + 1]
      const viewName = componentName.replace(/([A-Z])/g, '-$1').toLowerCase().replace(/^-/, '')
      routePath = `/${modulePrefix}/${moduleName}/${viewName}`
      name = `${moduleName}-${componentName}`
    } else {
      // 根级路由
      routePath = '/' + relativePath.replace(/\/?([A-Z])/g, (_match, letter) => `-${letter.toLowerCase()}`).replace(/^-/, '')
      name = componentName
    }

    routes.push({
      path: routePath,
      name,
      component: modules[path] as any,
      meta: {
        title: componentName,
        module: parts.includes('modules') ? parts[parts.indexOf('modules') + 1] : undefined
      }
    })

    if (debug) {
      console.log(`[AutoRoute] ${path} -> ${routePath}`)
    }
  }

  return routes
}
```

#### 路由 Meta 属性

| 属性 | 类型 | 说明 |
| :--- | :--- | :--- |
| `title` | string | 页面标题 |
| `public` | boolean | 是否为公开页面（无需登录） |
| `requiresAuth` | boolean | 是否需要登录 |
| `module` | string | 所属模块代码 |

### API 调用

#### HTTP 请求封装

项目使用 Axios 封装的 `request` 实例，位于 `src/utils/request.ts`：

```typescript
// src/utils/request.ts
import axios from 'axios'
import { ElMessage } from 'element-plus'
import config from '@/config'

/** 创建 axios 实例 */
const request = axios.create({
  baseURL: config.api.baseURL,
  timeout: 10000
})

/** 响应拦截器 */
request.interceptors.response.use(
  (response) => {
    const res = response.data
    // 检查业务状态码
    if (res.code !== 200 && res.code !== 0) {
      ElMessage.error(res.message || '请求失败')
      return Promise.reject(new Error(res.message || '请求失败'))
    }
    return res
  },
  (error) => {
    const status = error.response?.status
    const message = error.response?.data?.message || error.message || '网络错误'
    
    // 403 错误不显示提示（用于未登录状态）
    if (status === 403) {
      return Promise.reject(error)
    }
    
    ElMessage.error(message)
    return Promise.reject(error)
  }
)

export default request
```

#### API 模块调用示例

```typescript
// src/api/content.ts
import request from '@/utils/request'

/** 获取内容列表 */
export function getContentList(params: { page?: number; size?: number; keyword?: string; category_id?: number }) {
  return request.get('/content/list', { params })
}

/** 获取内容详情 */
export function getContentDetail(id: number | string) {
  return request.get(`/content/detail/${id}`)
}

/** 获取所有分类 */
export function getCategoryTree() {
  return request.get('/category/tree')
}

/** 获取所有配置 */
export function getConfigList() {
  return request.get('/config/list')
}
```

---

## 生产构建与部署

### 构建命令

```bash
# 生产环境构建（默认）
npm run build

# 测试环境构建
npm run build:test

# 显式生产环境构建
npm run build:prod
```

构建输出目录：`dist/`

### 部署

将构建产物部署到后端静态资源目录：

```bash
# 1. 构建项目
npm run build

# 2. 复制构建产物到后端静态目录
rm -rf ../../backend/public/app/*
cp -r dist/* ../../backend/public/app/
```

### Nginx 配置

```nginx
server {
    listen 80;
    server_name your-domain.com;
    
    # Frontend 前台
    location /app/ {
        alias /path/to/rsky-cms/backend/public/app/;
        index index.html;
        try_files $uri $uri/ /app/index.html;
        
        # 静态资源缓存
        location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
            expires 30d;
            add_header Cache-Control "public, immutable";
        }
    }
    
    # API 反向代理（可选）
    location /api/ {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    }
}
```

---

## 常见问题

### 1. 开发环境跨域问题

**问题描述**：开发环境请求后端 API 时出现 CORS 错误。

**解决方法**：

确保 `vite.config.ts` 中配置了代理：

```typescript
// vite.config.ts
export default defineConfig({
  server: {
    proxy: {
      '/api': {
        target: process.env.VITE_PROXY_TARGET || 'http://localhost:8000',
        changeOrigin: true
      }
    }
  }
})
```

### 2. 生产环境路由刷新 404

**问题描述**：生产环境部署后，刷新页面出现 404 错误。

**解决方法**：

确保 Nginx 配置了 `try_files` 指令：

```nginx
location /app/ {
    try_files $uri $uri/ /app/index.html;
}
```

Vue Router 使用 History 模式，需要服务器端配置所有路由都指向 `index.html`。

### 3. 登录后用户信息不显示

**问题描述**：登录成功后，用户中心仍然显示未登录状态。

**解决方法**：

1. 检查浏览器控制台是否有 Token 存储（`user_token`）
2. 检查 `useUserStore` 是否正确初始化
3. 确认 `/user/info` 接口是否正常返回用户信息
4. 检查 localStorage 中的 `user_info` 是否正确存储

### 4. 自动路由不生效

**问题描述**：在 `views/modules/` 下新增的页面无法访问。

**解决方法**：

1. 检查文件命名是否符合大驼峰规范
2. 重启开发服务器
3. 检查浏览器控制台的路由初始化日志
4. 确认没有 TypeScript 编译错误

### 5. 样式不生效

**问题描述**：修改 SCSS/CSS 后样式没有生效。

**解决方法**：

1. 检查 `<style>` 标签是否添加了 `scoped` 属性
2. 检查是否使用了正确的选择器
3. 使用 `:deep()` 穿透 scoped 样式：

```vue
<style scoped>
:deep(.el-table) {
  border-radius: 8px;
}
</style>
```

4. 清除浏览器缓存或使用强制刷新（Ctrl+Shift+R）

### 6. Element Plus 组件不显示

**问题描述**：使用 Element Plus 组件但未渲染。

**解决方法**：

确保在 `main.ts` 中正确注册了 Element Plus：

```typescript
// main.ts
import { createApp } from 'vue'
import ElementPlus from 'element-plus'
import 'element-plus/dist/index.css'
import App from './App.vue'

const app = createApp(App)
app.use(ElementPlus)
app.mount('#app')
```

图标需要单独注册：

```typescript
import * as ElementPlusIconsVue from '@element-plus/icons-vue'

for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
  app.component(key, component)
}
```

### 7. 微信授权登录失败

**问题描述**：微信授权登录时报错。

**解决方法**：

1. 检查后端微信配置是否正确：
   - 启用微信公众号服务（总开关）
   - 启用微信快捷登录或启用网页授权
   - 配置正确的 AppID 和 AppSecret

2. 检查微信公众号后台配置的授权回调域名是否正确

3. 检查网络环境是否支持微信授权（需外网环境或微信开发者工具）

4. 确认当前浏览器是否为微信内置浏览器（非微信浏览器不显示微信登录按钮）

5. 检查网页授权Scope配置：
   - `snsapi_base`：静默授权，只能获取openid
   - `snsapi_userinfo`：弹出授权页，可获取用户昵称头像

---

## 技术栈

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 框架 | Vue 3 | ^3.4.0 |
| 构建工具 | Vite | ^5.0.0 |
| 语言 | TypeScript | ^5.3.0 |
| UI 组件库 | Element Plus | ^2.14.0 |
| 图标库 | @element-plus/icons-vue | ^2.3.1 |
| 路由 | Vue Router | ^4.2.0 |
| 状态管理 | Pinia | ^2.1.0 |
| 状态管理（替代） | zustand-vue | ^1.0.0-beta.24 |
| HTTP 请求 | Axios | ^1.6.0 |
| 测试框架 | Vitest | ^4.1.7 |
| 测试工具 | @vue/test-utils | ^2.4.10 |
| DOM 模拟 | jsdom | ^29.1.1 |

---

**RskyCMS Frontend** - 现代化内容管理系统前端展示端
