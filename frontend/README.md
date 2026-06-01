# RskyCMS Frontend

RskyCMS 内容管理系统前台项目，基于 Vue 3 + TypeScript + Element Plus 构建的现代化前端界面。

## 主要功能

### 用户功能
- **用户注册/登录**：账号注册、登录认证、密码找回
- **用户中心**：个人资料管理、密码修改
- **内容浏览**：文章列表、文章详情、分类筛选
- **会员组管理**：查看会员状态、升级会员组

### 交互功能
- **留言板**：在线留言、留言列表查看
- **评论系统**：文章评论、评论展示

### 万能API接口
- **自定义数据查询**：通过后台配置的SQL接口直接获取数据，无需额外开发后端API
- **动态参数**：支持 `{{param}}` 模板参数，运行时自动绑定
- **安全拦截**：SQL注入防护、参数白名单、速率限制、结果脱敏
- 详细使用说明见：[src/views/modules/customapi/README.md](./src/views/modules/customapi/README.md)

### 内容管理
- **文章列表**：分页浏览、分类筛选、搜索、权限过滤
- **文章详情**：内容展示、标签展示、权限检查
- **单页面**：关于我们、联系我们等、权限控制

## 技术栈

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 框架 | Vue | ^3.4.0 |
| 语言 | TypeScript | ^5.3.0 |
| UI 组件 | Element Plus | ^2.14.0 |
| 状态管理 | zustand-vue | 最新 |
| 路由 | Vue Router | ^4.2.0 |
| HTTP 客户端 | Axios | ^1.6.0 |
| 构建工具 | Vite | ^5.0.0 |

## 快速开始

### 环境要求

- Node.js >= 18.0.0
- npm >= 9.0.0

### 安装依赖

```bash
cd frontend
npm install
```

### 开发模式

```bash
npm run dev
```

访问 http://localhost:5173 查看效果。

### 生产构建

```bash
npm run build:prod
```

### 预览构建结果

```bash
npm run preview:prod
```

## 会员组权限控制

### 功能说明

前台已完整集成会员组权限控制系统，支持根据用户的会员组等级和内容权限配置，控制用户对内容和单页的访问。

### 权限验证组件

| 组件 | 文件 | 功能 |
|------|------|------|
| 权限类型定义 | `src/types/access.ts` | AccessType枚举、接口定义 |
| 权限工具函数 | `src/utils/access.ts` | 12个权限检查和格式化方法 |
| 权限守卫中间件 | `src/utils/accessGuard.ts` | 路由跳转前权限检查 |
| 用户状态管理 | `src/stores/user.ts` | 会员组信息、权限检查方法 |
| 导航子菜单 | `src/views/components/NavSubMenu.vue` | 权限过滤和🔒标记 |
| 导航下拉菜单 | `src/views/components/NavDropdown.vue` | 权限感知下拉导航 |

### 访问类型

| 类型 | 说明 | 前端效果 |
|------|------|----------|
| free | 免费公开 | 所有用户可访问 |
| member | 所有会员 | 登录用户可访问，未登录可预览 |
| group | 指定会员组 | 仅指定会员组可访问，无权限显示🔒 |
| user | 指定用户 | 仅指定用户ID可访问 |

### 前端组件权限表现

| 场景 | 有权限 | 可预览 | 无权限 |
|------|--------|--------|--------|
| 内容列表 | ✓ 正常显示 | ⚠ 显示预览 | 🔒 标记+提示 |
| 内容详情 | ✓ 完整内容 | ⚠ 预览+登录按钮 | 🔒 错误提示 |
| 单页详情 | ✓ 完整页面 | ⚠ 预览+升级按钮 | 🔒 错误提示 |
| 导航菜单 | ✓ 正常显示 | ⚠ 🔒标记80%透明度 | 🔒 🔒标记60%透明度 |

### 路由守卫

前端路由守卫 `accessGuard` 实现了以下权限检查：

1. **内容详情页跳转前**：调用 `/content/:id/check-access` 检查权限
2. **单页详情页跳转前**：调用 `/page/:id/check-access` 检查权限
3. **需要登录的页面**：未登录时重定向到登录页
4. **需要会员组的页面**：检查会员等级和组权限

### 权限缓存

权限检查结果会缓存在内存中（5分钟TTL），避免重复请求相同的权限检查。

### API 接口

| 接口 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/content-access/check` | GET/POST | 检查内容/单页访问权限 |
| `/api/front/v1/content-access/check` | GET/POST | 前台权限检查接口 |

**注意**：前台用户访问权限由后端中间件 `ContentAccessCheck` 统一处理，前端通过路由守卫 `accessGuard` 进行前置权限验证。

## 自动路由系统

前端采用**混合路由模式**：手动路由 + 自动路由。

### 自动路由生成器

前端使用 Vite 的 `import.meta.glob` 扫描 `src/views/modules/` 目录下的 `.vue` 文件，基于文件命名约定自动生成路由。

**文件命名规范**：

| 文件路径 | 自动生成路由路径 | 说明 |
|---------|----------------|------|
| `views/modules/{code}/{Code}List.vue` | `/module/{code}/list` | 列表页 |
| `views/modules/{code}/{Code}Detail.vue` | `/module/{code}/detail/:id` | 详情页（自动添加 `:id`） |
| `views/modules/{code}/{Code}View.vue` | `/module/{code}/view/:id` | 查看页（自动添加 `:id`） |

**文件位置**：
- `src/router/auto-routes.ts` - 自动路由生成器
- `src/router/index.ts` - 路由配置入口（含手动路由）

**新增模块页面步骤**：
1. 在 `src/views/modules/` 目录下创建模块文件夹（如 `views/modules/exam/`）
2. 在模块文件夹中新建 `.vue` 页面组件（如 `ExamList.vue`, `ExamDetail.vue`）
3. 遵循命名规范：`{模块名Pascal}{功能}.vue`
4. 路由自动生成并注册

## 目录结构

```
frontend/
├── src/                     # 源码目录
│   ├── config/              # 配置文件
│   │   └── index.ts        # 全局配置
│   ├── router/              # 路由配置
│   │   └── index.ts        # 路由定义
│   ├── stores/              # 状态管理
│   │   ├── index.ts        # Pinia 初始化
│   │   └── user.ts         # 用户状态
│   ├── types/               # 类型定义
│   │   └── access.ts        # 权限类型定义
│   ├── utils/               # 工具函数
│   │   ├── request.ts      # HTTP 请求封装
│   │   ├── access.ts       # 权限工具函数
│   │   ├── accessGuard.ts  # 权限守卫中间件
│   │   └── tag.ts          # 标签相关工具
│   ├── views/               # 视图页面
│   │   ├── components/      # 公共组件
│   │   │   ├── NavSubMenu.vue  # 权限感知导航子菜单
│   │   │   └── NavDropdown.vue # 权限感知导航下拉菜单
│   │   ├── modules/         # 业务模块视图
│   │   │   ├── content/     # 内容模块
│   │   │   │   ├── ContentList.vue    # 权限过滤列表
│   │   │   │   └── ContentDetail.vue  # 权限检查详情
│   │   │   ├── page/        # 单页模块
│   │   │   │   └── PageDetail.vue     # 权限检查单页
│   │   │   └── ...          # 其他模块
│   │   ├── Home.vue            # 首页
│   │   ├── Login.vue           # 登录页面
│   │   ├── NotFound.vue        # 404页面
│   │   ├── Register.vue        # 注册页面
│   │   └── UserCenter.vue      # 用户中心
│   ├── App.vue              # 根组件
│   ├── main.ts              # 入口文件
│   └── vite-env.d.ts       # Vite 类型声明
├── .env.development         # 开发环境配置
├── .env.production          # 生产环境配置
├── .env.test               # 测试环境配置
├── index.html              # HTML 模板
├── package.json            # 项目配置
├── tsconfig.json           # TypeScript 配置
├── vite.config.ts          # Vite 配置
└── README.md               # 项目说明
```

## 配置说明

### 环境变量

在项目根目录创建 `.env` 文件配置以下变量：

```env
# API 基础 URL
VITE_API_BASE_URL=/api

# 应用基础路径
VITE_BASE_PATH=/
```

### 多环境配置

| 文件 | 环境 |
| :--- | :--- |
| `.env.development` | 开发环境 |
| `.env.test` | 测试环境 |
| `.env.production` | 生产环境 |

## API 接口约定

### 响应格式

```typescript
interface ApiResponse<T = any> {
  code: number        // 状态码，200/0 表示成功
  message: string     // 提示信息
  data: T            // 数据
  type?: string      // 错误类型（可选）
}
```

### 认证方式

前端项目支持两种认证方式：
- **游客模式**：无需登录即可浏览公开内容
- **用户登录**：登录后可访问个人中心、会员组内容等功能

登录后使用 JWT Token 认证，请求头格式：

```
Authorization: Bearer <token>
```

## 页面路由

| 路径 | 组件 | 说明 |
| :--- | :--- | :--- |
| `/` | Home.vue | 首页 |
| `/login` | Login.vue | 登录页面 |
| `/register` | Register.vue | 注册页面 |
| `/user` | UserCenter.vue | 用户中心 |
| `/module/content/content-list` | ContentList.vue | 文章列表（带权限过滤） |
| `/module/content/content-detail/:id` | ContentDetail.vue | 文章详情（带权限检查） |
| `/page/show/:id` | PageDetail.vue | 单页面（带权限检查） |
| `/*` | NotFound.vue | 404页面 |

## 开发规范

### 组件命名

- 组件文件名使用 PascalCase 命名
- 组件内部变量使用 camelCase 命名
- 常量使用 UPPER_CASE 命名

### 代码风格

- 使用 TypeScript 严格模式
- 使用 Composition API
- 避免使用 `any` 类型，定义明确的接口
- 函数和方法添加 JSDoc 注释

## 常见问题

### 1. 页面无法访问

检查路由配置是否正确，确保目标组件路径无误。

### 2. 样式不生效

确认 Element Plus 样式已正确引入，检查 `main.ts` 中的样式导入。

### 3. API 请求失败

检查后端服务是否正常启动，API 地址配置是否正确。

### 4. 权限检查失败

检查后端权限API是否正常，用户Token是否有效。

### 5. 构建失败

检查 TypeScript 语法错误，运行 `npm run build` 查看详细错误信息。

## License

MIT License

---

**RskyCMS** - 现代化内容管理系统
