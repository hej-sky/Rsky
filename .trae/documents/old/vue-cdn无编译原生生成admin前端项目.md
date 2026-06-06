# Admin CDN 版本实施计划

## 目标

在项目根目录新建 `admin-cdn/` 目录，使用 Vue 3 + Element Plus CDN 引入方式，每个页面为独立的 `.html` 文件，页面内使用 Vue 语法，以静态页面方式复刻 `admin/` 的全部功能和 UI。

> **与** **`page/`** **方案保持一致**：不使用 Vue Router，无构建工具，每个页面独立运行，通过超链接或 `window.location.href` 跳转。

## 技术方案

### 第三方依赖（下载到本地）

所有第三方库文件下载保存到 `admin-cdn/libs/` 目录。

| 库                  | 本地路径                                        |
| ------------------ | ------------------------------------------- |
| Vue 3              | `/static/libs/vue/3.5.34/vue.global.prod.js`                   |
| Element Plus JS    | `libs/element-plus/index.full.js`           |
| Element Plus CSS   | `libs/element-plus/index.css`               |
| Element Plus Icons | `libs/element-plus-icons/index.iife.min.js` |

> 不需要 Vue Router，页面通过 `window.location.href` 跳转。

### 核心替代方案

| 原项目技术            | CDN 版替代                                     |
| ---------------- | ------------------------------------------- |
| Vite 构建          | 无需构建，直接浏览器加载                                |
| TypeScript       | 纯 JavaScript                                |
| Axios            | 原生 `fetch` API 封装                           |
| Pinia            | Vue 3 `reactive` / `ref` API + localStorage |
| SFC (.vue 文件)    | HTML 内直接写 Vue 模板 + `<script>` 中 setup()     |
| Vue Router       | `window.location.href` + URL 参数传递           |
| ES Module import | `<script>` 标签按顺序加载                          |
| Tabs 标签页         | 降级为面包屑导航（独立 HTML 无法跨页保持 Tabs 状态）            |

### 路由方案

**不使用 Vue Router**，每个页面是独立的 HTML 文件：

* 页面跳转：`window.location.href = 'content-list.html'`

* 带参数跳转：`window.location.href = 'feedback-questionnaire.html?id=' + row.id`

* 获取参数：`const urlParams = new URLSearchParams(window.location.search); const id = urlParams.get('id');`

* 返回上一页：`history.back()`

### 布局方案

**Layout（侧边栏+顶部导航）通过** **`layout.js`** **动态注入**：

* `js/layout.js` 提供 `injectLayout()` 函数

* 页面 HTML 中只需放置 `<div id="layout-container"></div>` 占位符

* `injectLayout()` 在 `onMounted` 时动态创建侧边栏和顶部导航

* 侧边栏菜单从 `/menu/tree` 接口动态加载

* 每个页面都需要在初始化时调用 `injectLayout()`

> **限制**：页面跳转时侧边栏会重新渲染和请求菜单，但视觉上保持一致。

## 目录结构

```
admin-cdn/
├── libs/                              # 第三方库（本地保存）
│   ├── vue.global.prod.js
│   ├── element-plus/
│   │   ├── index.full.js
│   │   └── index.css
│   └── element-plus-icons/
│       └── index.iife.min.js
├── css/
│   └── style.css                      # 全局样式（Layout、表单、表格、通用组件等）
├── js/
│   ├── config.js                      # RskyCMSAdmin.config - API 基础 URL 等配置
│   ├── request.js                     # RskyCMSAdmin.request - fetch 封装
│   ├── store.js                       # RskyCMSAdmin.store - 用户状态管理
│   └── layout.js                      # 动态注入 Layout（侧边栏+顶部导航）的辅助函数
├── login.html                         # 登录页（独立页面，无 Layout）
├── index.html                         # 仪表盘（首页，需 Layout）
├── admin-list.html                    # 管理员管理
├── admin-profile.html                 # 管理员资料
├── role-list.html                     # 角色管理
├── menu-list.html                     # 菜单管理
├── config-list.html                   # 系统配置
├── module-list.html                   # 模块管理
├── page-list.html                     # 单页面管理
├── category-list.html                 # 分类管理
├── nav-list.html                      # 前台栏目管理
├── content-list.html                  # 内容管理
├── user-list.html                     # 用户管理
├── advert-position-list.html          # 广告位管理
├── advert-list.html                   # 广告管理
├── friendlink-category-list.html      # 友情链接分类
├── friendlink-list.html               # 友情链接
├── guestbook-list.html                # 留言管理
├── feedback-list.html                 # 信息反馈
├── feedback-add.html                  # 添加信息反馈
├── feedback-questionnaire.html        # 问卷查看
├── tag-list.html                      # 标签管理
├── wechat-config.html                 # 微信配置
├── wechat-auto-reply-list.html        # 自动回复
├── wechat-user-list.html              # 微信用户
├── wechat-mass-send.html              # 群发消息
├── wechat-mass-send-list.html         # 群发记录
├── wechat-group-list.html             # 微信群组
├── wechat-diagnostics.html            # 微信诊断工具
├── wechat-menu.html                   # 微信菜单
├── wechat-message-list.html           # 微信消息
├── wechat-scene-list.html             # 场景二维码
└── wechat-material-list.html          # 素材管理
```

> **注意**：`feedback-list.html`、`feedback-add.html`、`feedback-questionnaire.html` 属于信息反馈模块的页面，可能不应归入核心管理后台 CDN，建议后续考虑移至模块专属目录。

## 实施步骤

### 步骤 1：创建目录结构、下载第三方库

* 创建 `admin-cdn/`、`admin-cdn/libs/`、`admin-cdn/libs/element-plus/`、`admin-cdn/libs/element-plus-icons/`、`admin-cdn/css/`、`admin-cdn/js/` 目录

* 从 `page/libs/` 复制已下载的第三方库文件

### 步骤 2：编写 css/style.css

* Layout 布局样式：

  * 侧边栏样式（背景渐变、菜单项、折叠状态、Logo 区域）

  * 顶部导航栏样式（折叠按钮、面包屑、用户头像、下拉菜单）

  * 主内容区域样式

  * 清除缓存按钮样式

* 登录页样式：

  * 背景渐变 + 浮动动画

  * 登录卡片样式

  * 验证码样式

* 通用组件样式：

  * 表格操作列样式

  * 搜索表单样式

  * 分页样式

  * 对话框样式

### 步骤 3：编写 js/config.js

* 全局 `RskyCMSAdmin.config` 对象：

  * `apiBaseURL`：默认 `/api/admin/v1`（对应原 `VITE_API_BASE_URL`，管理后台 API 前缀）

  * `routePrefix`：默认 `api/admin/v1`

```javascript
window.RskyCMSAdmin = window.RskyCMSAdmin || {};
RskyCMSAdmin.config = {
  apiBaseURL: '/api/admin/v1',
  routePrefix: 'api/admin/v1'
};
```

### 步骤 4：编写 js/store.js

* 全局 `RskyCMSAdmin.store` 对象（替代 Pinia `useUserStore`）：

  * `state.token`：从 localStorage 初始化

  * `state.userInfo`：用户信息

  * `isLoggedIn`：计算属性（token 是否存在）

  * `setToken(token)`：设置 token 并写入 localStorage

  * `setUserInfo(info)`：设置用户信息

  * `logout()`：清空 token 和用户信息

  * `fetchUserInfo()`：从 `/auth/info` 获取当前用户信息

  * `checkAuth()`：检查登录状态，未登录跳转 `login.html`

### 步骤 5：编写 js/request.js

* 全局 `RskyCMSAdmin.request` 对象（替代 axios 封装）：

  * `get(url, params)`：GET 请求，自动拼接 baseURL 和 query 参数

  * `post(url, data)`：POST 请求，自动添加 JSON body

  * `put(url, data)`：PUT 请求

  * `del(url)`：DELETE 请求

  * 请求拦截：自动添加 `Authorization: Bearer {token}` 请求头

  * 响应拦截：

    * 检查业务状态码 `code === 200 || code === 0`

    * 微信相关错误处理（`wechat_service_disabled`、`wechat_config_missing`）→ 弹窗提示并跳转微信配置页

    * `401` → 清除 token 并跳转 `login.html`

    * `500` → `ElMessage.error('服务器内部错误')`

    * `404` → `ElMessage.error('接口不存在')`

    * 超时 → `ElMessage.error('请求超时')`

    * 网络错误 → `ElMessage.error('网络连接失败')`

  * 超时设置：10 秒

### 步骤 6：编写 js/layout.js

* 提供 `injectLayout(pageTitle, breadcrumb)` 函数：

  * `pageTitle`：当前页面标题（用于面包屑）

  * `breadcrumb`：面包屑路径数组，如 `['系统管理', '管理员管理']`

* 在 `onMounted` 中调用 `injectLayout()`：

  * 动态创建 Layout DOM 结构（侧边栏 + 顶部导航 + 主内容区）

  * 在顶部导航中插入面包屑导航

  * 在侧边栏中渲染菜单树（从 `/menu/tree` 接口获取）

  * 菜单支持三级嵌套，使用 Element Plus `el-menu` 组件

  * 当前页面菜单项高亮

  * 侧边栏折叠/展开功能

  * 顶部导航右侧：清除缓存按钮 + 用户头像下拉菜单

* `injectLayout()` 返回一个 Promise，解析后返回：

  * `menuList`：菜单数据（供当前页面使用）

  * `contentContainer`：主内容区的 DOM 引用（页面组件应挂载到这里）

### 步骤 7：编写 login.html

* 独立页面，**无 Layout**

* 结构：登录表单（用户名 + 密码 + 验证码）

* 功能：

  * 表单验证

  * 登录请求（`POST /auth/login`）

  * 保存 token 和用户信息到 store

  * 登录成功跳转 `index.html`

  * 验证码刷新（点击或登录失败时）

* 验证码 URL：`RskyCMSAdmin.config.apiBaseURL + '/captcha?t=' + timestamp`

### 步骤 8：编写通用 HTML 页面模板

每个业务页面（需 Layout）统一结构：

```html
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>页面标题 - RskyCMS 管理后台</title>
  <link rel="stylesheet" href="libs/element-plus/index.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div id="app">
    <!-- Layout 容器 -->
    <div id="layout-container">
      <!-- 主内容区域 -->
      <div id="content-area">
        <!-- 页面内容：搜索表单、表格、分页、对话框等 -->
        <el-card>
          <!-- 搜索区域 -->
          <div class="search-bar">
            <el-input v-model="search.name" placeholder="名称" clearable />
            <el-button type="primary" @click="loadList">搜索</el-button>
            <el-button type="primary" @click="handleAdd">新增</el-button>
          </div>
          <!-- 数据表格 -->
          <el-table :data="list" v-loading="loading">
            <el-table-column prop="id" label="ID" width="80" />
            <el-table-column prop="name" label="名称" />
            <el-table-column label="操作" width="200">
              <template #default="{ row }">
                <el-button link type="primary" @click="handleEdit(row)">编辑</el-button>
                <el-popconfirm title="确定删除？" @confirm="handleDelete(row.id)">
                  <template #reference>
                    <el-button link type="danger">删除</el-button>
                  </template>
                </el-popconfirm>
              </template>
            </el-table-column>
          </el-table>
          <!-- 分页 -->
          <el-pagination
            v-model:current-page="pagination.page"
            v-model:page-size="pagination.pageSize"
            :total="pagination.total"
            @current-change="loadList"
          />
        </el-card>
        <!-- 新增/编辑对话框 -->
        <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px">
          <el-form :model="formData" label-width="100px">
            <el-form-item label="名称"><el-input v-model="formData.name" /></el-form-item>
          </el-form>
          <template #footer>
            <el-button @click="dialogVisible = false">取消</el-button>
            <el-button type="primary" @click="handleSave">保存</el-button>
          </template>
        </el-dialog>
      </div>
    </div>
  </div>

  <!-- 第三方库 -->
  <script src="/static/libs/vue/3.5.34/vue.global.prod.js"></script>
  <script src="libs/element-plus/index.full.js"></script>
  <script src="libs/element-plus-icons/index.iife.min.js"></script>
  <!-- 核心模块 -->
  <script src="js/config.js"></script>
  <script src="js/store.js"></script>
  <script src="js/request.js"></script>
  <script src="js/layout.js"></script>
  <!-- 页面逻辑 -->
  <script>
    const { createApp, ref, reactive, onMounted } = Vue;
    const { ElMessage, ElMessageBox } = ElementPlus;
    const { store, request } = RskyCMSAdmin;

    createApp({
      setup() {
        // 权限检查
        onMounted(() => {
          store.checkAuth();
        });

        const list = ref([]);
        const loading = ref(false);
        const pagination = reactive({ page: 1, pageSize: 20, total: 0 });
        const search = reactive({ name: '' });
        const dialogVisible = ref(false);
        const dialogTitle = ref('新增');
        const formData = reactive({ id: null, name: '' });

        const loadList = async () => {
          loading.value = true;
          try {
            const res = await request.get('/xxx/list', { page: pagination.page, pageSize: pagination.pageSize, ...search });
            list.value = res.data.list;
            pagination.total = res.data.total;
          } finally {
            loading.value = false;
          }
        };

        const handleAdd = () => {
          dialogTitle.value = '新增';
          Object.assign(formData, { id: null, name: '' });
          dialogVisible.value = true;
        };

        const handleEdit = (row) => {
          dialogTitle.value = '编辑';
          Object.assign(formData, row);
          dialogVisible.value = true;
        };

        const handleSave = async () => {
          await request.post('/xxx/save', formData);
          ElMessage.success('保存成功');
          dialogVisible.value = false;
          loadList();
        };

        const handleDelete = async (id) => {
          await request.post('/xxx/delete', { id });
          ElMessage.success('删除成功');
          loadList();
        };

        onMounted(() => {
          loadList();
        });

        return { list, loading, pagination, search, dialogVisible, dialogTitle, formData, loadList, handleAdd, handleEdit, handleSave, handleDelete };
      }
    }).use(ElementPlus).mount('#content-area');
  </script>
</body>
</html>
```

### 步骤 9：编写各业务 HTML 页面

**页面清单及对应 API 端点：**

| HTML 文件                         | 页面标题   | 面包屑               | 主要 API 端点                                                                                             |
| ------------------------------- | ------ | ----------------- | ----------------------------------------------------------------------------------------------------- |
| `login.html`                    | 登录     | 无                 | `POST /auth/login`, `GET /captcha`                                                                    |
| `index.html`                    | 仪表盘    | 首页                | `GET /dashboard/stats`                                                                                |
| `admin-list.html`               | 管理员管理  | 系统管理 / 管理员管理      | `GET /admin/list`, `POST /admin/save`, `POST /admin/delete`                                           |
| `admin-profile.html`            | 管理员资料  | 系统管理 / 管理员资料      | `GET /auth/info`, `POST /auth/update`                                                                 |
| `role-list.html`                | 角色管理   | 权限管理 / 角色管理       | `GET /role/list`, `POST /role/save`, `POST /role/delete`                                              |
| `menu-list.html`                | 菜单管理   | 权限管理 / 菜单管理       | `GET /menu/list`, `POST /menu/save`, `POST /menu/delete`                                              |
| `config-list.html`              | 系统配置   | 系统管理 / 系统配置       | `GET /config/list`, `POST /config/save`                                                               |
| `module-list.html`              | 模块管理   | 系统管理 / 模块管理       | `GET /module/list`, `POST /module/status`                                                             |
| `page-list.html`                | 单页面管理  | 内容管理 / 单页面管理      | `GET /page/list`, `POST /page/save`, `POST /page/delete`                                              |
| `category-list.html`            | 分类管理   | 内容管理 / 分类管理       | `GET /category/list`, `POST /category/save`, `POST /category/delete`                                  |
| `nav-list.html`                 | 前台栏目管理 | 内容管理 / 前台栏目管理     | `GET /nav/list`, `POST /nav/save`, `POST /nav/delete`                                                 |
| `content-list.html`             | 内容管理   | 内容管理 / 内容列表       | `GET /content/list`, `POST /content/save`, `POST /content/delete`                                     |
| `user-list.html`                | 用户管理   | 用户管理 / 用户列表       | `GET /user/list`, `POST /user/save`, `POST /user/delete`, `POST /user/status`                         |
| `advert-position-list.html`     | 广告位管理  | 模块 / 广告 / 广告位管理   | `GET /advert/position/list`, `POST /advert/position/save`, `POST /advert/position/delete`             |
| `advert-list.html`              | 广告管理   | 模块 / 广告 / 广告管理    | `GET /advert/list`, `POST /advert/save`, `POST /advert/delete`                                        |
| `friendlink-category-list.html` | 友情链接分类 | 模块 / 友情链接 / 分类管理  | `GET /friendlink/category/list`, `POST /friendlink/category/save`, `POST /friendlink/category/delete` |
| `friendlink-list.html`          | 友情链接   | 模块 / 友情链接 / 友情链接  | `GET /friendlink/list`, `POST /friendlink/save`, `POST /friendlink/delete`                            |
| `guestbook-list.html`           | 留言管理   | 模块 / 留言管理         | `GET /guestbook/list`, `POST /guestbook/reply`, `POST /guestbook/delete`                              |
| `feedback-list.html`            | 信息反馈   | 模块 / 信息反馈 / 列表    | `GET /feedback/list`, `POST /feedback/delete`                                                         |
| `feedback-add.html`             | 添加信息反馈 | 模块 / 信息反馈 / 添加    | `POST /feedback/save`                                                                                 |
| `feedback-questionnaire.html`   | 问卷查看   | 模块 / 信息反馈 / 问卷查看  | `GET /feedback/questionnaire/:id`                                                                     |
| `tag-list.html`                 | 标签管理   | 模块 / 标签管理 / 标签列表  | `GET /tag/list`, `POST /tag/save`, `POST /tag/delete`                                                 |
| `wechat-config.html`            | 微信配置   | 模块 / 微信管理 / 微信配置  | `GET /wechat/config`, `POST /wechat/saveConfig`                                                       |
| `wechat-auto-reply-list.html`   | 自动回复   | 模块 / 微信管理 / 自动回复  | `GET /wechat/auto-reply/list`, `POST /wechat/auto-reply/save`, `POST /wechat/auto-reply/delete`       |
| `wechat-user-list.html`         | 微信用户   | 模块 / 微信管理 / 微信用户  | `GET /wechat/users`                                                                                   |
| `wechat-mass-send.html`         | 群发消息   | 模块 / 微信管理 / 群发消息  | `POST /wechat/mass-send/save`                                                                         |
| `wechat-mass-send-list.html`    | 群发记录   | 模块 / 微信管理 / 群发记录  | `GET /wechat/mass-send/list`                                                                          |
| `wechat-group-list.html`        | 微信群组   | 模块 / 微信管理 / 微信群组  | `GET /wechat/groups`, `POST /wechat/group/save`                                                       |
| `wechat-diagnostics.html`       | 微信诊断工具 | 模块 / 微信管理 / 诊断工具  | `GET /wechat/diagnose`                                                                                |
| `wechat-menu.html`              | 微信菜单   | 模块 / 微信管理 / 微信菜单  | `GET /wechat/menu`, `POST /wechat/menu/save`, `POST /wechat/menu/sync`                                |
| `wechat-message-list.html`      | 微信消息   | 模块 / 微信管理 / 微信消息  | `GET /wechat/messages`                                                                                |
| `wechat-scene-list.html`        | 场景二维码  | 模块 / 微信管理 / 场景二维码 | `GET /wechat/scenes`, `POST /wechat/scene/save`, `POST /wechat/scene/delete`                          |
| `wechat-material-list.html`     | 素材管理   | 模块 / 微信管理 / 素材管理  | `GET /wechat/material/list`, `POST /wechat/material/upload`, `POST /wechat/material/delete`           |

### 步骤 10：验证和测试

* 使用 HTTP 服务器启动 `admin-cdn/` 目录

* 验证登录功能（用户名/密码/验证码/错误处理/token 保存）

* 验证 Layout 布局（侧边栏菜单加载/折叠/高亮，顶部导航/面包屑/用户菜单）

* 验证权限控制（未登录自动跳转登录页，401 清除 token）

* 验证各业务模块的增删改查操作

* 验证分页功能

* 验证搜索/筛选功能

* 验证对话框表单提交

* 验证清除缓存功能

* 验证微信相关模块（配置/自动回复/群发/菜单/素材等）

* 验证错误提示（网络错误/服务器错误/接口不存在/超时）

## 关键设计决策

1. **无 Vue Router**：每个 HTML 文件独立运行，通过 `window.location.href` 跳转
2. **URL 参数传递**：`?id=123` 格式，`URLSearchParams` 解析
3. **全局命名空间**：`RskyCMSAdmin.config`、`RskyCMSAdmin.store`、`RskyCMSAdmin.request`、`RskyCMSAdmin.layout`
4. **Layout 复用**：通过 `layout.js` 的 `injectLayout()` 动态注入侧边栏和顶部导航
5. **无 Tabs 标签页**：独立 HTML 无法跨页保持状态，改用面包屑导航
6. **fetch 替代 axios**：原生 fetch 封装，零依赖，保持与原 request.ts 相同的拦截器和错误处理逻辑
7. **Vue Composition API**：直接在 `<script>` 中使用 `createApp`、`setup()`、`ref`、`onMounted` 等
8. **权限检查**：每个页面 `onMounted` 时调用 `store.checkAuth()` 检查登录状态

## API 端点对照表

| 模块     | 端点                                 | 使用页面                          |
| ------ | ---------------------------------- | ----------------------------- |
| 登录认证   | `POST /auth/login`                 | login.html                    |
| 验证码    | `GET /captcha?t={timestamp}`       | login.html                    |
| 用户信息   | `GET /auth/info`                   | admin-profile.html            |
| 更新用户   | `POST /auth/update`                | admin-profile.html            |
| 菜单树    | `GET /menu/tree`                   | layout.js（所有业务页面）             |
| 菜单列表   | `GET /menu/list`                   | menu-list.html                |
| 保存菜单   | `POST /menu/save`                  | menu-list.html                |
| 删除菜单   | `POST /menu/delete`                | menu-list.html                |
| 管理员列表  | `GET /admin/list`                  | admin-list.html               |
| 保存管理员  | `POST /admin/save`                 | admin-list.html               |
| 删除管理员  | `POST /admin/delete`               | admin-list.html               |
| 角色列表   | `GET /role/list`                   | role-list.html                |
| 保存角色   | `POST /role/save`                  | role-list.html                |
| 删除角色   | `POST /role/delete`                | role-list.html                |
| 系统配置   | `GET /config/list`                 | config-list.html              |
| 保存配置   | `POST /config/save`                | config-list.html              |
| 模块列表   | `GET /module/list`                 | module-list.html              |
| 模块状态   | `POST /module/status`              | module-list.html              |
| 单页列表   | `GET /page/list`                   | page-list.html                |
| 保存单页   | `POST /page/save`                  | page-list.html                |
| 删除单页   | `POST /page/delete`                | page-list.html                |
| 分类列表   | `GET /category/list`               | category-list.html            |
| 保存分类   | `POST /category/save`              | category-list.html            |
| 删除分类   | `POST /category/delete`            | category-list.html            |
| 导航列表   | `GET /nav/list`                    | nav-list.html                 |
| 保存导航   | `POST /nav/save`                   | nav-list.html                 |
| 删除导航   | `POST /nav/delete`                 | nav-list.html                 |
| 内容列表   | `GET /content/list`                | content-list.html             |
| 保存内容   | `POST /content/save`               | content-list.html             |
| 删除内容   | `POST /content/delete`             | content-list.html             |
| 用户列表   | `GET /user/list`                   | user-list.html                |
| 保存用户   | `POST /user/save`                  | user-list.html                |
| 删除用户   | `POST /user/delete`                | user-list.html                |
| 用户状态   | `POST /user/status`                | user-list.html                |
| 清除缓存   | `POST /system/clearCache`          | layout.js（所有业务页面）             |
| 广告位列表  | `GET /advert/position/list`        | advert-position-list.html     |
| 保存广告位  | `POST /advert/position/save`       | advert-position-list.html     |
| 删除广告位  | `POST /advert/position/delete`     | advert-position-list.html     |
| 广告列表   | `GET /advert/list`                 | advert-list.html              |
| 保存广告   | `POST /advert/save`                | advert-list.html              |
| 删除广告   | `POST /advert/delete`              | advert-list.html              |
| 友情分类列表 | `GET /friendlink/category/list`    | friendlink-category-list.html |
| 保存友情分类 | `POST /friendlink/category/save`   | friendlink-category-list.html |
| 删除友情分类 | `POST /friendlink/category/delete` | friendlink-category-list.html |
| 友情链接列表 | `GET /friendlink/list`             | friendlink-list.html          |
| 保存友情链接 | `POST /friendlink/save`            | friendlink-list.html          |
| 删除友情链接 | `POST /friendlink/delete`          | friendlink-list.html          |
| 留言列表   | `GET /guestbook/list`              | guestbook-list.html           |
| 回复留言   | `POST /guestbook/reply`            | guestbook-list.html           |
| 删除留言   | `POST /guestbook/delete`           | guestbook-list.html           |
| 反馈列表   | `GET /feedback/list`               | feedback-list.html            |
| 删除反馈   | `POST /feedback/delete`            | feedback-list.html            |
| 保存反馈   | `POST /feedback/save`              | feedback-add.html             |
| 问卷查看   | `GET /feedback/questionnaire/:id`  | feedback-questionnaire.html   |
| 标签列表   | `GET /tag/list`                    | tag-list.html                 |
| 保存标签   | `POST /tag/save`                   | tag-list.html                 |
| 删除标签   | `POST /tag/delete`                 | tag-list.html                 |
| 微信配置   | `GET /wechat/config`               | wechat-config.html            |
| 保存微信配置 | `POST /wechat/saveConfig`          | wechat-config.html            |
| 自动回复列表 | `GET /wechat/auto-reply/list`      | wechat-auto-reply-list.html   |
| 保存自动回复 | `POST /wechat/auto-reply/save`     | wechat-auto-reply-list.html   |
| 删除自动回复 | `POST /wechat/auto-reply/delete`   | wechat-auto-reply-list.html   |
| 微信用户   | `GET /wechat/users`                | wechat-user-list.html         |
| 群发列表   | `GET /wechat/mass-send/list`       | wechat-mass-send-list.html    |
| 保存群发   | `POST /wechat/mass-send/save`      | wechat-mass-send.html         |
| 微信群组   | `GET /wechat/groups`               | wechat-group-list.html        |
| 保存群组   | `POST /wechat/group/save`          | wechat-group-list.html        |
| 微信诊断   | `GET /wechat/diagnose`             | wechat-diagnostics.html       |
| 微信菜单   | `GET /wechat/menu`                 | wechat-menu.html              |
| 保存微信菜单 | `POST /wechat/menu/save`           | wechat-menu.html              |
| 同步菜单   | `POST /wechat/menu/sync`           | wechat-menu.html              |
| 微信消息   | `GET /wechat/messages`             | wechat-message-list.html      |
| 场景列表   | `GET /wechat/scenes`               | wechat-scene-list.html        |
| 保存场景   | `POST /wechat/scene/save`          | wechat-scene-list.html        |
| 删除场景   | `POST /wechat/scene/delete`        | wechat-scene-list.html        |
| 素材列表   | `GET /wechat/material/list`        | wechat-material-list.html     |
| 上传素材   | `POST /wechat/material/upload`     | wechat-material-list.html     |
| 删除素材   | `POST /wechat/material/delete`     | wechat-material-list.html     |
| 仪表盘统计  | `GET /dashboard/stats`             | index.html                    |

