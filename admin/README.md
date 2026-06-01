# RskyCMS Admin

RskyCMS 管理后台前端项目，基于 Vue 3 + TypeScript + Element Plus 构建的现代化内容管理系统管理界面。

## 主要功能

- **用户认证管理**：登录、权限验证、会话管理
- **系统配置管理**：菜单管理、角色管理、管理员管理
- **内容管理**：文章管理、分类管理、单页面管理
- **业务模块**：广告管理、标签管理、友情链接、留言管理、万能API接口
- **万能API接口**：自定义SQL查询接口管理，支持SQL模板配置、安全校验、接口测试
- **微信管理**：微信用户、自动回复、素材管理、菜单管理

## 技术栈

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 框架 | Vue | ^3.4.0 |
| 语言 | TypeScript | ^5.3.0 |
| UI 组件 | Element Plus | ^2.14.0 |
| 状态管理 | Pinia | ^2.1.0 |
| 路由 | Vue Router | ^4.2.0 |
| HTTP 客户端 | Axios | ^1.6.0 |
| 构建工具 | Vite | ^5.0.0 |

## 快速开始

### 环境要求

- Node.js >= 18.0.0
- npm >= 9.0.0

### 安装依赖

```bash
cd admin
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

## 自动路由系统

前端采用**混合路由模式**：手动路由 + 自动路由。

### 自动路由生成器

前端使用 Vite 的 `import.meta.glob` 扫描 `src/views/modules/` 目录下的 `.vue` 文件，基于文件命名约定自动生成路由。

**文件命名规范**：

| 文件路径 | 自动生成路由路径 | 说明 |
|---------|----------------|------|
| `views/modules/{code}/{Code}List.vue` | `/module/{code}/list` | 列表页 |
| `views/modules/{code}/{Code}Add.vue` | `/module/{code}/add` | 新增页 |
| `views/modules/{code}/{Code}Edit.vue` | `/module/{code}/edit/:id` | 编辑页（自动添加 `:id`） |
| `views/modules/{code}/{Code}Config.vue` | `/module/{code}/config` | 配置页 |
| `views/modules/{code}/{Code}Detail.vue` | `/module/{code}/detail/:id` | 详情页（自动添加 `:id`） |
| `views/modules/{code}/{Code}CategoryList.vue` | `/module/{code}/category/list` | 嵌套列表页 |
| `views/modules/{code}/{Code}View.vue` | `/module/{code}/view/:id` | 查看页（自动添加 `:id`） |

**文件位置**：
- `src/router/auto-routes.ts` - 自动路由生成器
- `src/router/index.ts` - 路由配置入口（含手动路由、共享组件路由）

**特殊路由映射**：
某些组件不符合标准命名规范，需要在 `src/router/auto-routes.ts` 的 `SPECIAL_ROUTE_MAPPINGS` 中配置特殊映射。

**共享组件路由**：
`views/modules/ModuleConfig.vue` 是放在根目录的共享组件，用于所有模块的通用配置。由于自动路由生成器无法识别根目录文件的模块代码，需要在 `src/router/index.ts` 中手动注册。

**新增模块页面步骤**：
1. 在 `src/views/modules/` 目录下创建模块文件夹（如 `views/modules/exam/`）
2. 在模块文件夹中新建 `.vue` 页面组件（如 `ExamList.vue`, `ExamAdd.vue`）
3. 遵循命名规范：`{模块名Pascal}{功能}.vue`
4. 路由自动生成并注册

**详细文档**：
- [自动路由系统使用指南](../.trae/documents/自动路由系统使用指南.md)
- [CMS插件模块开发标准规范](../.trae/documents/CMS插件模块开发标准规范.md)

## 目录结构

```
admin/
├── src/                     # 源码目录
│   ├── components/          # 通用组件
│   │   └── Tabs.vue        # 标签页组件
│   ├── composables/         # 组合式函数
│   │   └── useWechatConfig.ts # 微信配置检查
│   ├── config/              # 配置文件
│   │   └── index.ts        # 全局配置
│   ├── router/              # 路由配置
│   │   └── index.ts        # 路由定义与导航守卫
│   ├── stores/              # 状态管理
│   │   ├── index.ts        # Pinia 初始化
│   │   └── user.ts         # 用户状态
│   ├── types/               # TypeScript 类型定义
│   │   └── axios.d.ts      # Axios 响应类型
│   ├── utils/               # 工具函数
│   │   └── request.ts      # HTTP 请求封装
│   │   ├── views/               # 视图页面
│   │   │   ├── modules/         # 业务模块视图
│   │   │   │   ├── advert/      # 广告管理
│   │   │   │   ├── content/     # 内容管理
│   │   │   │   ├── friendlink/  # 友情链接
│   │   │   │   ├── guestbook/   # 留言管理
│   │   │   │   ├── page/        # 单页管理
│   │   │   │   ├── tag/         # 标签管理
│   │   │   │   └── wechat/      # 微信管理
│   │   ├── AdminList.vue    # 管理员列表
│   │   ├── AdminProfile.vue # 管理员资料
│   │   ├── CategoryList.vue # 分类管理
│   │   ├── ConfigList.vue   # 系统配置
│   │   ├── ContentList.vue  # 内容管理
│   │   ├── Dashboard.vue    # 仪表盘
│   │   ├── Layout.vue       # 主布局
│   │   ├── Login.vue        # 登录页面
│   │   ├── MenuList.vue     # 菜单管理
│   │   ├── ModuleList.vue   # 模块管理
│   │   ├── NavList.vue      # 前台栏目
│   │   ├── PageList.vue     # 单页面管理
│   │   ├── RoleList.vue     # 角色管理
│   │   └── UserList.vue     # 用户管理
│   ├── App.vue              # 根组件
│   ├── main.ts              # 入口文件
│   └── vite-env.d.ts       # Vite 类型声明
├── index.html               # HTML 模板
├── package.json             # 项目配置
├── tsconfig.json            # TypeScript 配置
├── vite.config.ts           # Vite 配置
└── README.md                # 项目说明
```

## 配置说明

### 环境变量

在项目根目录创建 `.env` 文件配置以下变量：

```env
# 路由前缀
VITE_ROUTE_PREFIX=api/admin/v1

# API 基础 URL
VITE_API_BASE_URL=/api/admin/v1

# 应用基础路径
VITE_BASE_PATH=/
```

### 多环境配置

- **开发环境**: `.env`
- **测试环境**: `.env.test`
- **生产环境**: `.env.production`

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

使用 JWT Token 认证，请求头格式：

```
Authorization: Bearer <token>
```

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

### 1. 登录失败

检查后端服务是否正常启动，API 地址配置是否正确。

### 2. 样式不生效

确认 Element Plus 样式已正确引入，检查 `main.ts` 中的样式导入。

### 3. 路由导航失败

检查路由配置是否正确，确保目标组件路径无误。

### 4. 构建失败

检查 TypeScript 语法错误，运行 `npm run build` 查看详细错误信息。

## License

MIT License

---

**RskyCMS** - 现代化内容管理系统