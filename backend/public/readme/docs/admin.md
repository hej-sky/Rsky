# Admin 使用文档

RskyCMS Admin 是基于 **Vue 3** + **TypeScript** + **Vite 5** + **Element Plus** 构建的现代化后台管理系统。

---

## 安装与配置

### 环境要求

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| Node.js | >= 18.0.0 | 推荐使用 LTS 版本 |
| npm | >= 9.0.0 | 或使用 pnpm / yarn |

### 安装依赖

进入 admin 项目目录并安装依赖：

```bash
cd d:\gitee\rsky-cms\admin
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
VITE_ROUTE_PREFIX=api/admin/v1
# 基础路径
VITE_BASE_PATH=/admin/
# API 基础地址
VITE_API_BASE_URL=http://localhost:8000/api/admin/v1
# 代理目标地址
VITE_PROXY_TARGET=http://localhost:8000
# 应用环境
VITE_APP_ENV=development
```

**生产环境配置（`.env.production`）**

```env
# 路由前缀
VITE_ROUTE_PREFIX=api/admin/v1
# 基础路径
VITE_BASE_PATH=/admin/
VITE_API_BASE_URL=https://cms.rsky.cn/api/admin/v1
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

启动成功后，访问 `http://localhost:5173/admin/`（端口可能因占用而自动变化）。

---

## 功能使用手册

### 管理员管理

管理员模块用于管理系统后台的登录用户。

#### 列表页

- 路径：`/admin/list`
- 功能：显示所有管理员，支持搜索、分页、状态筛选
- 表格字段：ID、用户名、昵称、角色、状态、创建时间、操作

#### 添加管理员

- 路径：弹窗表单
- 字段：用户名、密码、确认密码、昵称、角色、状态
- 验证：用户名唯一性校验、密码强度校验

```typescript
// 添加管理员 API 调用示例
import request from '@/utils/request'

interface AdminData {
  username: string
  password: string
  nickname: string
  role_ids: number[]
  status: number
}

export function addAdmin(data: AdminData) {
  return request.post('/admin/add', data)
}
```

#### 编辑管理员

- 路径：弹窗表单
- 支持修改：昵称、角色、状态
- 密码修改需使用独立功能

#### 删除管理员

- 操作：点击列表操作栏的"删除"按钮
- 二次确认：防止误删
- 限制：不能删除当前登录的管理员

#### 状态管理

- 启用/禁用管理员账号
- 禁用后该管理员无法登录

### 角色管理

角色用于控制管理员的权限范围。

#### 角色 CRUD

| 操作 | 说明 |
| :--- | :--- |
| 列表 | 显示所有角色，支持搜索 |
| 添加 | 创建新角色，填写名称、标识、描述 |
| 编辑 | 修改角色信息 |
| 删除 | 删除角色（有关联管理员时不可删除） |

#### 权限分配

- 路径：角色列表操作栏的"分配权限"按钮
- 权限树：按模块分组展示所有权限节点
- 支持勾选/取消勾选权限节点
- 保存后实时生效

```typescript
// 设置角色权限 API 调用示例
export function setRolePermission(roleId: number, permissionIds: number[]) {
  return request.post(`/role/permission/${roleId}`, { permissionIds })
}

// 获取角色权限 API 调用示例
export function getRolePermission(roleId: number) {
  return request.get(`/role/permission/${roleId}`)
}
```

### 菜单管理

菜单管理用于配置后台左侧导航菜单。

#### 菜单树

- 路径：`/menu/list`
- 以树形结构展示所有菜单
- 支持展开/折叠
- 支持拖拽排序

#### 添加菜单

字段说明：

| 字段 | 类型 | 必填 | 说明 |
| :--- | :--- | :--- | :--- |
| 菜单名称 | string | 是 | 菜单显示名称 |
| 父级菜单 | number | 否 | 上级菜单，留空为顶级菜单 |
| 路由路径 | string | 是 | 前端路由路径 |
| 组件路径 | string | 是 | Vue 组件路径 |
| 图标 | string | 否 | Element Plus 图标名称 |
| 排序 | number | 否 | 排序值，越小越靠前 |
| 状态 | number | 是 | 1启用 / 0禁用 |

#### 编辑菜单

支持修改菜单所有属性，保存后刷新菜单树。

#### 图标选择

支持 Element Plus 所有图标，常用图标：

```
Document, Setting, User, Menu, List, Edit, Delete, Plus, Search,
Home, Info, Warning, Success, Error, Star, Goods, Link, Tickets
```

### 内容管理

#### 文章管理

- 路径：`/module/content/list`
- 功能：文章的增删改查、批量操作
- 支持：富文本编辑、分类关联、标签关联、状态管理

```vue
<!-- 内容列表组件示例 -->
<template>
  <div class="content-list">
    <el-table :data="tableData" v-loading="loading">
      <el-table-column prop="id" label="ID" width="80" />
      <el-table-column prop="title" label="标题" />
      <el-table-column prop="category_name" label="分类" width="120" />
      <el-table-column prop="status" label="状态" width="100">
        <template #default="{ row }">
          <el-tag :type="row.status === 1 ? 'success' : 'danger'">
            {{ row.status === 1 ? '已发布' : '草稿' }}
          </el-tag>
        </template>
      </el-table-column>
      <el-table-column label="操作" width="200">
        <template #default="{ row }">
          <el-button size="small" @click="handleEdit(row)">编辑</el-button>
          <el-button size="small" type="danger" @click="handleDelete(row)">删除</el-button>
        </template>
      </el-table-column>
    </el-table>
    
    <el-pagination
      v-model:current-page="page"
      v-model:page-size="size"
      :total="total"
      @current-change="fetchData"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import request from '@/utils/request'

const loading = ref(false)
const tableData = ref([])
const page = ref(1)
const size = ref(10)
const total = ref(0)

async function fetchData() {
  loading.value = true
  try {
    const res = await request.get('/content/list', {
      params: { page: page.value, size: size.value }
    })
    tableData.value = res.data.list
    total.value = res.data.total
  } finally {
    loading.value = false
  }
}

onMounted(fetchData)
</script>
```

#### 分类管理

- 路径：`/module/content/category`
- 树形结构展示分类
- 支持无限级分类
- 支持排序、状态控制

#### 单页面管理

- 路径：`/module/page/list`
- 独立页面管理（如关于我们、联系方式）
- 富文本编辑器支持

### 业务模块

#### 广告管理

- 路径：`/module/advert/list`
- 广告位管理
- 广告内容管理
- 支持图片广告、链接广告等类型

```typescript
// 广告 API 调用示例
import request from '@/utils/request'

// 获取广告列表
export function getAdvertList(params: { page: number; size: number }) {
  return request.get('/advert/list', { params })
}

// 获取广告位列表
export function getAdvertPositionList() {
  return request.get('/advert/position/list')
}

// 添加广告
export function addAdvert(data: any) {
  return request.post('/advert/add', data)
}

// 编辑广告
export function editAdvert(id: number, data: any) {
  return request.post(`/advert/edit/${id}`, data)
}

// 删除广告
export function deleteAdvert(id: number) {
  return request.post(`/advert/delete/${id}`)
}
```

#### 标签管理

- 路径：`/module/tag/list`
- 内容标签增删改查
- 标签关联内容管理
- 支持批量替换标签

#### 友情链接

- 路径：`/module/friendlink/list`
- 友情链接分类管理
- 友情链接增删改查
- 支持链接排序、状态控制

#### 留言管理

- 路径：`/module/guestbook/list`
- 留言审核功能
- 批量审核、批量删除
- 留言状态管理

### 微信管理

#### 微信用户

- 路径：`/module/wechat/user`
- 微信粉丝列表
- 粉丝详情查看
- 粉丝同步（从微信服务器拉取）
- 粉丝与用户绑定/解绑

```vue
<!-- 微信用户列表示例 -->
<template>
  <div class="wechat-user-list">
    <el-form :inline="true" :model="searchForm" @submit.prevent="handleSearch">
      <el-form-item label="昵称">
        <el-input v-model="searchForm.nickname" placeholder="请输入昵称" clearable />
      </el-form-item>
      <el-form-item>
        <el-button type="primary" @click="handleSearch">搜索</el-button>
        <el-button type="success" @click="handleSync">同步粉丝</el-button>
      </el-form-item>
    </el-form>

    <el-table :data="tableData" v-loading="loading">
      <el-table-column prop="openid" label="OpenID" width="280" />
      <el-table-column prop="nickname" label="昵称" width="150" />
      <el-table-column prop="sex" label="性别" width="80">
        <template #default="{ row }">
          {{ row.sex === 1 ? '男' : row.sex === 2 ? '女' : '未知' }}
        </template>
      </el-table-column>
      <el-table-column prop="subscribe_time" label="关注时间" width="180" />
    </el-table>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

const searchForm = ref({ nickname: '' })
const tableData = ref([])
const loading = ref(false)

async function handleSearch() {
  loading.value = true
  try {
    const res = await request.get('/wechatuser/list', { params: searchForm.value })
    tableData.value = res.data.list
  } finally {
    loading.value = false
  }
}

async function handleSync() {
  try {
    await request.post('/wechatuser/sync')
    ElMessage.success('同步任务已提交，请稍后查看结果')
    handleSearch()
  } catch (error) {
    ElMessage.error('同步失败')
  }
}
</script>
```

#### 自动回复

- 路径：`/module/wechat/autoreply`
- Tab分类管理：
  - **关注回复**：用户关注公众号时自动回复（卡片式展示，仅一条规则）
  - **默认回复**：无法匹配关键词时自动回复（卡片式展示，仅一条规则）
  - **关键词回复**：根据关键词匹配回复（表格展示，支持多条规则）
- 支持文本回复和图文回复
- 图文回复通过关联内容（link_type/link_id）自动生成微信图文消息XML

#### 微信配置

- 路径：`/module/wechat/config`
- 三个独立开关：
  - **启用微信公众号服务**：总开关，关闭后所有微信功能不可用
  - **启用微信快捷登录**：关闭或非微信浏览器时，快捷登录按钮不显示
  - **启用网页授权**：关闭或非微信浏览器时，网页授权不跳转
- 网页授权Scope配置：`snsapi_userinfo`（弹出授权页）/ `snsapi_base`（静默授权）

#### 素材管理

- 路径：`/module/wechat/material`
- 永久素材管理
- 临时素材管理
- 支持图片、语音、视频等类型
- 同步素材到微信服务器

#### 菜单管理

- 路径：`/module/wechat/menu`
- 自定义微信菜单
- 支持子菜单、点击事件、跳转链接
- 同步菜单到微信服务器

---

## 开发指南

### 项目结构说明

```
admin/
├── public/                  # 静态资源（不会被 Vite 处理）
├── src/
│   ├── assets/             # 项目资源（会被 Vite 处理）
│   ├── components/         # 全局组件
│   │   └── Tabs.vue        # 标签页组件
│   ├── composables/        # 组合式函数
│   │   ├── useFeedbackDict.ts   # 反馈字典组合函数
│   │   └── useWechatConfig.ts   # 微信配置组合函数
│   │   ├── useWechatPlugin.ts    # 微信插件状态检查组合函数
│   ├── config/             # 配置文件
│   │   └── index.ts        # 全局配置（API地址等）
│   ├── constants/          # 常量定义
│   │   └── feedback-dict.ts    # 反馈字典常量
│   ├── router/             # 路由配置
│   │   ├── auto-routes.ts      # 自动路由生成器
│   │   └── index.ts            # 路由入口
│   ├── stores/             # 状态管理（Pinia）
│   │   ├── index.ts            # Store 入口
│   │   └── user.ts             # 用户状态
│   ├── types/              # TypeScript 类型声明
│   │   └── axios.d.ts          # Axios 类型扩展
│   ├── utils/              # 工具函数
│   │   └── request.ts          # HTTP 请求封装
│   ├── views/              # 页面组件
│   │   ├── modules/            # 模块页面（自动路由）
│   │   │   ├── advert/         # 广告模块
│   │   │   ├── content/        # 内容模块
│   │   │   ├── feedback/       # 反馈模块
│   │   │   ├── friendlink/     # 友情链接模块
│   │   │   ├── guestbook/      # 留言模块
│   │   │   ├── page/           # 单页模块
│   │   │   ├── survey/         # 问卷模块
│   │   │   ├── tag/            # 标签模块
│   │   │   └── wechat/         # 微信模块
│   │   ├── AdminList.vue       # 管理员列表
│   │   ├── AdminProfile.vue    # 管理员资料
│   │   ├── CategoryList.vue    # 分类列表
│   │   ├── ConfigList.vue      # 系统配置
│   │   ├── ContentList.vue     # 内容列表
│   │   ├── Dashboard.vue       # 仪表盘
│   │   ├── Layout.vue          # 主布局
│   │   ├── Login.vue           # 登录页
│   │   ├── MenuList.vue        # 菜单列表
│   │   ├── ModuleList.vue      # 模块管理
│   │   ├── NavList.vue         # 栏目管理
│   │   ├── PageList.vue        # 单页列表
│   │   ├── RoleList.vue        # 角色列表
│   │   └── UserList.vue        # 用户列表（含微信粉丝关联）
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

### 组件开发规范

#### Vue 3 Composition API

使用 `<script setup>` 语法和 TypeScript 类型声明：

```vue
<template>
  <div class="example-component">
    <h3>{{ title }}</h3>
    <el-button @click="handleClick">{{ buttonText }}</el-button>
    <el-table :data="dataList" v-loading="loading">
      <el-table-column prop="id" label="ID" width="80" />
      <el-table-column prop="name" label="名称" />
    </el-table>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { ElMessage } from 'element-plus'

/** 组件属性定义 */
interface Props {
  title?: string
  buttonText?: string
  apiUrl?: string
}

/** 组件事件定义 */
interface Emits {
  (e: 'update', data: Record<string, any>): void
  (e: 'delete', id: number): void
}

/** 数据项类型定义 */
interface DataItem {
  id: number
  name: string
  status: number
  create_time: string
}

/** 接收父组件属性 */
const props = withDefaults(defineProps<Props>(), {
  title: '示例组件',
  buttonText: '点击',
  apiUrl: '/example/list'
})

/** 定义事件 */
const emit = defineEmits<Emits>()

/** 响应式状态 */
const loading = ref(false)
const dataList = ref<DataItem[]>([])
const page = ref(1)
const size = ref(10)
const total = ref(0)

/** 计算属性 */
const isLoaded = computed(() => dataList.value.length > 0)

/** 获取数据 */
async function fetchData() {
  loading.value = true
  try {
    // 使用 request 工具发送请求
    const res = await fetch(props.apiUrl, {
      params: { page: page.value, size: size.value }
    })
    dataList.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    ElMessage.error('数据加载失败')
  } finally {
    loading.value = false
  }
}

/** 处理点击事件 */
function handleClick() {
  emit('update', { page: page.value, size: size.value })
}

/** 处理删除 */
function handleDelete(id: number) {
  emit('delete', id)
}

/** 组件挂载后执行 */
onMounted(fetchData)
</script>

<style scoped lang="scss">
.example-component {
  padding: 20px;
  
  h3 {
    margin-bottom: 16px;
    color: var(--el-text-color-primary);
  }
}
</style>
```

#### TypeScript 类型声明

在 `src/types/` 目录下定义全局类型：

```typescript
// src/types/api.d.ts
/** API 响应结构 */
interface ApiResponse<T = any> {
  code: number
  message: string
  msg?: string
  data: T
  type?: string
}

/** 分页数据结构 */
interface PaginationData<T = any> {
  list: T[]
  total: number
  page: number
  size: number
}

/** 分页请求参数 */
interface PaginationParams {
  page?: number
  size?: number
  keyword?: string
}
```

### API 调用规范

#### Axios 封装

项目使用 Axios 封装的 `request` 实例，位于 `src/utils/request.ts`。

**请求拦截器**

```typescript
// 自动添加 JWT Token 到请求头
request.interceptors.request.use(
  (config) => {
    const userStore = useUserStore()
    if (userStore.token) {
      config.headers.Authorization = `Bearer ${userStore.token}`
    }
    return config
  }
)
```

**响应拦截器**

```typescript
// 统一处理业务状态码和错误
request.interceptors.response.use(
  (response) => {
    const res = response.data
    if (res.code !== 200 && res.code !== 0) {
      // 业务错误处理
      ElMessage.error(res.message || '请求失败')
      return Promise.reject(new Error(res.message || '请求失败'))
    }
    return res
  },
  (error) => {
    const status = error.response?.status
    // HTTP 错误处理
    if (status === 401) {
      // 未授权，重新登录
      const userStore = useUserStore()
      userStore.logout()
      ElMessage.error('登录已过期，请重新登录')
      window.location.href = '/login'
    } else if (status === 500) {
      ElMessage.error('服务器内部错误，请联系管理员')
    } else if (status === 404) {
      ElMessage.error('接口不存在')
    } else if (!status && error.code === 'ECONNABORTED') {
      ElMessage.error('请求超时，请稍后重试')
    }
    return Promise.reject(error)
  }
)
```

#### API 模块调用示例

```typescript
// src/api/admin.ts
import request from '@/utils/request'

/** 管理员数据类型 */
export interface Admin {
  id: number
  username: string
  nickname: string
  status: number
  roles: { id: number; name: string }[]
  create_time: string
}

/** 获取管理员列表 */
export function getAdminList(params: { page: number; size: number }) {
  return request.get<ApiResponse<{ list: Admin[]; total: number }>>('/admin/list', { params })
}

/** 添加管理员 */
export function addAdmin(data: { username: string; password: string; nickname: string }) {
  return request.post('/admin/add', data)
}

/** 编辑管理员 */
export function editAdmin(id: number, data: { nickname: string; status: number }) {
  return request.post(`/admin/edit/${id}`, data)
}

/** 删除管理员 */
export function deleteAdmin(id: number) {
  return request.post(`/admin/delete/${id}`)
}

/** 更新管理员状态 */
export function updateAdminStatus(id: number, status: number) {
  return request.post(`/admin/updateStatus/${id}`, { status })
}

/** 修改密码 */
export function changePassword(data: { old_password: string; new_password: string }) {
  return request.post('/admin/password', data)
}
```

### 路由添加方式

#### 自动路由

模块页面放置在 `src/views/modules/` 目录下，系统会自动扫描并生成路由。

**命名规范**

| 文件命名 | 生成路径 | 示例 |
| :--- | :--- | :--- |
| `{Module}List.vue` | `/module/{module}/list` | `TagList.vue` -> `/module/tag/list` |
| `{Module}Add.vue` | `/module/{module}/add` | `TagAdd.vue` -> `/module/tag/add` |
| `{Module}Edit.vue` | `/module/{module}/edit` | `TagEdit.vue` -> `/module/tag/edit` |
| `{Module}Config.vue` | `/module/{module}/config` | `TagConfig.vue` -> `/module/tag/config` |
| `{Module}Detail.vue` | `/module/{module}/detail` | `TagDetail.vue` -> `/module/tag/detail` |

**添加新模块页面步骤**

1. 在 `src/views/modules/` 下创建模块文件夹
2. 创建符合命名规范的 `.vue` 文件
3. 重启开发服务器（开发环境）或重新构建（生产环境）

```bash
# 示例：创建考试模块
mkdir -p src/views/modules/exam
touch src/views/modules/exam/ExamList.vue
touch src/views/modules/exam/ExamAdd.vue
touch src/views/modules/exam/ExamConfig.vue
```

#### 手动路由

基础页面和特殊页面需要在 `src/router/index.ts` 中手动定义：

```typescript
// src/router/index.ts
const manualBaseRoutes: RouteRecordRaw[] = [
  // 登录页面（公开访问）
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue'),
    meta: { title: '登录', public: true }
  },
  // 主布局
  {
    path: '/',
    name: 'Layout',
    component: () => import('../views/Layout.vue'),
    redirect: '/dashboard',
    children: [
      // 仪表盘
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('../views/Dashboard.vue'),
        meta: { title: '仪表盘' }
      },
      // 管理员管理
      {
        path: 'admin/list',
        name: 'AdminList',
        component: () => import('../views/AdminList.vue'),
        meta: { title: '管理员管理' }
      }
      // ... 更多手动路由
    ]
  }
]
```

**路由 Meta 属性**

| 属性 | 类型 | 说明 |
| :--- | :--- | :--- |
| `title` | string | 页面标题（显示在浏览器标签页和面包屑） |
| `public` | boolean | 是否为公开页面（无需登录） |
| `module` | string | 所属模块代码（用于权限控制） |
| `icon` | string | 菜单图标（Element Plus 图标名） |
| `hidden` | boolean | 是否在菜单中隐藏 |

### 状态管理（Pinia Store 使用）

#### 用户 Store 示例

```typescript
// src/stores/user.ts
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useUserStore = defineStore('user', () => {
  // 用户 Token（从 localStorage 初始化）
  const token = ref(localStorage.getItem('token') || '')
  // 用户信息
  const userInfo = ref<any>(null)

  /** 设置用户 Token */
  const setToken = (newToken: string) => {
    token.value = newToken
    localStorage.setItem('token', newToken)
  }

  /** 设置用户信息 */
  const setUserInfo = (info: any) => {
    userInfo.value = info
  }

  /** 登出用户 */
  const logout = () => {
    token.value = ''
    userInfo.value = null
    localStorage.removeItem('token')
  }

  return { token, userInfo, setToken, setUserInfo, logout }
})
```

#### 使用 Store

```vue
<script setup lang="ts">
import { useUserStore } from '@/stores/user'

const userStore = useUserStore()

// 获取 Token
console.log(userStore.token)

// 获取用户信息
console.log(userStore.userInfo)

// 设置 Token（登录成功后）
userStore.setToken(response.data.token)

// 设置用户信息
userStore.setUserInfo(response.data.user)

// 登出
userStore.logout()
</script>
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

### 部署到 backend/public/admin/

将构建产物部署到后端静态资源目录：

```bash
# 1. 构建项目
npm run build

# 2. 复制构建产物到后端静态目录
rm -rf ../../backend/public/admin/*
cp -r dist/* ../../backend/public/admin/

# 或使用符号链接（开发环境）
ln -sf $(pwd)/dist ../../backend/public/admin
```

### Nginx 配置

```nginx
server {
    listen 80;
    server_name your-domain.com;
    
    # Admin 后台
    location /admin/ {
        alias /path/to/rsky-cms/backend/public/admin/;
        index index.html;
        try_files $uri $uri/ /admin/index.html;
        
        # 静态资源缓存
        location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
            expires 30d;
            add_header Cache-Control "public, immutable";
        }
    }
    
    # API 反向代理（可选）
    location /api/admin/ {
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
        changeOrigin: true,
        rewrite: (path) => path
      }
    }
  }
})
```

检查 `.env.development` 中的 `VITE_API_BASE_URL` 配置是否正确。

### 2. 生产环境路由刷新 404

**问题描述**：生产环境部署后，刷新页面出现 404 错误。

**解决方法**：

确保 Nginx 配置了 `try_files` 指令：

```nginx
location /admin/ {
    try_files $uri $uri/ /admin/index.html;
}
```

这是因为 Vue Router 使用 History 模式，需要服务器端配置所有路由都指向 `index.html`。

### 3. 登录成功后仍然跳转回登录页

**问题描述**：输入正确的账号密码登录后，仍然被重定向到登录页。

**解决方法**：

1. 检查后端 `.env` 中的 `JWT_SECRET` 是否与前端请求一致
2. 检查浏览器控制台是否有 Token 存储
3. 检查后端 API 的 `/auth/info` 接口是否正常返回用户信息
4. 确认 CORS 配置允许前端域名

### 4. 模块页面不显示

**问题描述**：在 `views/modules/` 下新增的页面无法访问。

**解决方法**：

1. 检查文件命名是否符合规范（大驼峰 + 功能词）
2. 重启开发服务器
3. 检查浏览器控制台是否有路由注册日志
4. 检查是否有 TypeScript 编译错误

### 5. 构建后静态资源路径错误

**问题描述**：构建后页面空白，控制台报 404 错误。

**解决方法**：

检查 `.env.production` 中的 `VITE_BASE_PATH` 配置：

```env
VITE_BASE_PATH=/admin/
```

该路径必须与实际部署路径一致，末尾需要包含斜杠。

### 6. Element Plus 图标不显示

**问题描述**：使用 Element Plus 图标名称但图标未渲染。

**解决方法**：

需要单独注册图标组件：

```typescript
// main.ts
import * as ElementPlusIconsVue from '@element-plus/icons-vue'

const app = createApp(App)

// 全局注册所有图标
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
  app.component(key, component)
}
```

或者按需导入：

```vue
<script setup lang="ts">
import { Document, Setting, User } from '@element-plus/icons-vue'
</script>

<template>
  <el-icon><Document /></el-icon>
</template>
```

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
| HTTP 请求 | Axios | ^1.6.0 |
| 富文本编辑器 | @vueup/vue-quill | ^1.2.0 |
| 状态管理（替代） | zustand-vue | ^1.0.0-beta.24 |

---

**RskyCMS Admin** - 现代化内容管理系统后台管理端
